<?php

namespace App\Domains\Admin\Scrapped\Controllers;

use App\Domains\Admin\Scrapped\DataTables\ScrappedDataTable;
use App\Domains\Core\Scrapped\Models\Scrapped;
use App\Domains\Admin\Scrapped\Requests\StoreRequest;
use App\Domains\Admin\Scrapped\Requests\UpdateRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Domains\Core\Service\Models\ServiceCategory;
use Illuminate\Support\Facades\Mail;
use App\Domains\Admin\Scrapped\Mail\ScrappedUserMail;
use App\Domains\Core\Scrapped\Models\ImportProgress;
use App\Domains\Core\User\Models\User;
use App\Domains\Core\CityStateCountry\Models\City;
use Illuminate\Support\Facades\Hash;

class ScrappedController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(ScrappedDataTable $dataTable)
    {
        abort_if(Gate::denies('scrapped_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            // $statusCounts = Scrapped::select('status', DB::raw('count(*) as total'))
            // ->groupBy('status')
            // ->pluck('total', 'status');
            $stats = Scrapped::selectRaw("
                COUNT(*) as total_users,
                SUM(is_mail_sent = 1) as mail_sent,
                SUM(is_mail_opened = 1) as mail_opened,
                SUM(is_clicked_on_ios_link = 1) as ios_clicked,
                SUM(is_clicked_on_android_link = 1) as android_clicked,
                SUM(is_onboard_user = 1) as onboarded
            ")->first();

            $stats->active_users = Scrapped::whereHas('user', function ($q) {
                $q->whereNotNull('password');
            })
            ->distinct('user_id')
            ->count('user_id');


            // $pendingCount = $statusCounts['pending'] ?? 0;
            // $registeredCount = $statusCounts['registered'] ?? 0;
            return $dataTable->render('Scrapped::index', [
                // 'pendingCount' => $pendingCount,
                // 'registeredCount' => $registeredCount,
                'stats' => $stats
            ]);
        } catch (\Exception $e) {
            // dd($e);
            abort(500);
        }
    }

    public function create()
    {
    }

    public function store() 
    {
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        abort_if(Gate::denies('scrapped_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        if($request->ajax()) {
            try{
                $scrapped = Scrapped::where('uuid', $id)->with('category.translation')->firstOrFail();
                $viewHTML = view('Scrapped::show', compact('scrapped'))->render();
                return response()->json(array('success' => true, 'htmlView'=>$viewHTML));
            }
            catch (\Exception $e) {
                // dd($e);
                return response()->json(['success' => false,  'error' => trans('messages.error_message')], 400 );
            }
        }
        return response()->json(['success' => false,  'error' => trans('messages.error_message')], 400 );
    }

    public function edit(Request $request, $id)
    {
    }

    public function update()
    {
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        abort_if(Gate::denies('scrapped_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            DB::beginTransaction();
            try {
                $scrapped = Scrapped::where('uuid', $id)->firstOrFail();
                $scrapped->delete();
                
                DB::commit();
                $response = [
                    'success'    => true,
                    'message'    => trans('messages.crud.delete_record'),
                ];
                return response()->json($response);
            } catch (\Exception $e) {
                DB::rollBack();
                // dd($e);
                return response()->json(['success' => false,  'error' => trans('messages.error_message')], 400 );
            }
        }
        return response()->json(['success' => false,  'error' => trans('messages.error_message')], 400 );
    }   

    public function importScrapped(){
        try {
            DB::beginTransaction();
            $folderPath = public_path('scrapped-users');
            $files = glob($folderPath . '/*.json');
            if (empty($files)) {
                return response()->json(['success' => false, 'message' => 'No JSON files found']);
            }
            foreach ($files as $filePath) {
                // Read the uploaded file
                $fileName = basename($filePath);
                $recordsAdded = 0;
                $json = file_get_contents($filePath);
                $data = json_decode($json, true);
                if (!isset($data['categories'])) {
                    return back()->with('error', 'Invalid JSON format.');
                }

                foreach ($data['categories'] as $cat) {
                    $categoryEnName = $cat['name_en'] ?? null;
                    $existingCategory = ServiceCategory::whereHas('translations', function ($q) use ($categoryEnName) {
                        $q->where('locale', 'en')->where('name', $categoryEnName);
                    })->first();

                    if ($existingCategory) {
                        $serviceCategory = $existingCategory; // reuse existing category
                    } else {
                        $serviceCategory = ServiceCategory::create([
                            'uuid' => Str::uuid()
                        ]);
                        $translations = [
                            'en' => $cat['name_en'] ?? null,
                            'de' => $cat['name_de'] ?? null,
                            'fr' => $cat['name_fr'] ?? null,
                            'it' => $cat['name_it'] ?? null,
                        ];
                        foreach ($translations as $locale => $translation) {
                            $serviceCategory->translations()->create([
                                'locale' => $locale,
                                'name'   => $translation,
                            ]);
                        }
                    }

                    foreach ($cat['cities'] as $cityData) {
                        foreach ($cityData['professionals'] as $pro) {
                            if (!empty($pro['email'])) {
                                $exists = Scrapped::where('email', $pro['email'])->exists();

                                // if ($exists) {
                                //     continue; // skip duplicate
                                // }
                            }
                            $newScrapped = Scrapped::create([
                                'uuid'     => Str::uuid(),
                                'name'    => $pro['title'],
                                'address'  => $pro['address'],
                                'rating'  => $pro['rating'],
                                'email'    => $pro['email'] ?? null,
                                'phone'  => $pro['contact'] ?? null,
                                'city'     => $cityData['name'],
                                'category_id' => $serviceCategory->id,
                            ]);

                            // if (!empty($newScrapped->email)) {
                            //     $juste_ios_url = 'abc';
                            //     $juste_android_url = 'def';
                            //     Mail::to($newScrapped->email)->queue(new ScrappedUserMail($newScrapped, $juste_ios_url, $juste_android_url));
                            // }
                            $recordsAdded++;
                        }
                    }
                }
                Log::info("Scrapped file imported: {$fileName}, Records added: {$recordsAdded}");
            }
            DB::commit();
            return response()->json(['success'=> true, 'message' => 'Scrapped users imported successfully']);
        } 
        catch (\Exception $e) {
            DB::rollBack();
            // dd($e);
            return response()->json('error', $e->getMessage());
        }
    }

    public function resendMail(Request $request, $uuid){
        try {
            // Find scrapped user
            $scrappedUser = Scrapped::where('uuid', $uuid)->firstOrFail();
            // $juste_ios_url = config('constant.default.ios_app_link_here');
            // $juste_android_url = config('constant.default.android_app_link_here');

            $juste_ios_url     = route('track.ios', $scrappedUser->uuid); 
            $juste_android_url = route('track.android', $scrappedUser->uuid); 

            $languages = ['fr', 'de', 'it'];
            // Send mail again
            // foreach ($languages as $lang) {
            //     app()->setLocale($lang);
                Mail::to($scrappedUser->email)->send(new ScrappedUserMail($scrappedUser, $juste_ios_url, $juste_android_url));
            // }
            $scrappedUser->update(['is_mail_sent' => true]);
            $response = [
                'success'    => true,
                'message'    => trans('global.resend_mail_success'),
            ];
            return response()->json($response);

        } catch (\Exception $e) {
            return response()->json(['success' => false,  'error' => trans('messages.error_message')], 400 );
        }
    }

    public function emailOpened($uuid){
        $user = Scrapped::where('uuid', $uuid)->first();
        if ($user) {
            $user->update(['is_mail_opened' => true]);
        }

        // Return a 1x1 transparent pixel
        $transparentPixel = base64_decode(
            'R0lGODlhAQABAIABAP///wAAACwAAAAAAQABAAACAkQBADs='
        );
        return response($transparentPixel)->header('Content-Type', 'image/gif');
    }

    public function isClickonIOSLink($uuid){
        Log::info('iOS link clicked: ' . $uuid);
        $user = Scrapped::where('uuid', $uuid)->first();
        if ($user) {
            $user->update(['is_clicked_on_ios_link' => true,'is_mail_opened' => true]);
        }
        return redirect(config('constant.default.ios_app_link_here'));
    }
            
    public function isClickonAndroidLink($uuid){
        Log::info('Andoid link clicked: ' . $uuid);
        $user = Scrapped::where('uuid', $uuid)->first();
        if ($user) {
            $user->update(['is_clicked_on_android_link' => true,'is_mail_opened' => true]);
        }
        return redirect(config('constant.default.android_app_link_here'));
    }

    public function isDownloadedApp($uuid){
        $user = Scrapped::where('uuid', $uuid)->first();
        if ($user) {
            $user->update(['is_downloaded_app' => true]);
        }
    }

    public function importScrappedUsers()
    {
        try {
            set_time_limit(0);
            ini_set('memory_limit', '1024M');

            $chunkSize = 500;
            $switzerlandCountryId = 212;

            $cities = City::select('id', 'state_id', 'title')
                ->get()
                ->keyBy(fn ($city) => mb_strtolower(trim($city->title)));

            $cityLanguages = array_change_key_case(config('city_languages'), CASE_LOWER);

            Scrapped::where('is_onboard_user', false)
                ->orderBy('id')
                ->chunk($chunkSize, function ($scrappeds) use (
                    $cities,
                    $cityLanguages,
                    $switzerlandCountryId
                ) {

                    $emails = $scrappeds->pluck('email')->filter();
                    $phones = $scrappeds->pluck('phone')->filter();

                    $existingEmails = User::whereIn('email', $emails)->pluck('email')->flip();
                    $existingPhones = User::whereIn('phone', $phones)->pluck('phone')->flip();

                    foreach ($scrappeds as $scrapped) {
  
                        if (
                            ($scrapped->email && isset($existingEmails[$scrapped->email])) ||
                            ($scrapped->phone && isset($existingPhones[$scrapped->phone]))
                        ) {
                            continue;
                        }

                        $cityKey  = mb_strtolower(trim($scrapped->city));
                        $city     = $cities[$cityKey] ?? null;
                        $language = $cityLanguages[$cityKey] ?? 'de';

                        $user = null;

                        DB::transaction(function () use (
                            $scrapped,
                            $city,
                            $language,
                            $switzerlandCountryId,
                            &$user
                        ) {
                            $user = User::create([
                                'uuid'              => Str::uuid(),
                                'name'              => $scrapped->name,
                                'email'             => $scrapped->email,
                                'email_verified_at' => now(),
                                // 'password'          => Hash::make(Str::random(10)),
                                'country_code'      => '+41',
                                'phone'             => $scrapped->phone,
                                'phone_verified'    => $scrapped->phone ? true : null,
                                'price_type'        => 'daily',
                                'country_id'        => $switzerlandCountryId,
                                'city_id'           => $city?->id,
                                'state_id'          => $city?->state_id,
                                'login_type'        => 'normal',
                                'is_approved'       => 1,
                                'status'            => 'active',
                                'is_ban'            => 0,
                                'language'          => $language,
                                'contact_reveal'    => 1,
                            ]);



                            if (!$user) {
                                Log::error('User creation failed', ['scrapped_id' => $scrapped->id]);
                                return;
                            }

                            $user->serviceCategories()->attach($scrapped->category_id);

                            // Assign Professional role
                            // $user->assignRole('Professional');
                            $user->roles()->sync([
                                    config('constant.roles')['professional']
                            ]);

                            $scrapped->update([
                                'is_onboard_user' => true,
                                'user_id'         => $user->id,
                            ]);


                        });

                        if ($user?->email) {
                            $existingEmails[$user->email] = true;
                        }
                        if ($user?->phone) {
                            $existingPhones[$user->phone] = true;
                        }

                        // if ($user && $user->email) {
                        //     try {
                        //         Mail::to($scrapped->email)->queue(
                        //             new ScrappedUserMail(
                        //                 $scrapped,
                        //                 route('track.ios', $scrapped->uuid),
                        //                 route('track.android', $scrapped->uuid)
                        //             )
                        //         );
                        //     } catch (\Exception $e) {
                        //         Log::error(
                        //             "Failed to send mail to {$user->email}: {$e->getMessage()}"
                        //         );
                        //     }
                        // }
                        // dd('Done');
                    }
                });

            return response()->json([
                'status'  => true,
                'message' => 'Scrapped users imported successfully'
            ]);

        } catch (\Throwable $e) {
            Log::error('Scrapped import failed', ['error' => $e]);
            return response()->json([
                'status'  => false,
                'message' => 'Import failed',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    
    public function declineInvitation($uuid)
    {
        $language = 'de';
        DB::beginTransaction();
        try {
            $scrappedProfessional = Scrapped::where('uuid', $uuid)->first();

            if (!$scrappedProfessional) {
                return redirect()
                    ->route('scrapped.invitation-status')
                    // ->with('error', $this->getMessageByCity('scrapped_professional_not_found', null))
                    ->with('error', trans('messages.scrapped_professional_not_found', [], $language))
                    ->with('lang', $language);
            }

            $city = $scrappedProfessional->city;
            $language = config('city_languages.' . $city, 'de');

            if ($scrappedProfessional->user) {
                $scrappedProfessional->user->delete();
            }

            $scrappedProfessional->delete();
            DB::commit();

            return redirect()
                ->route('scrapped.invitation-status')
                // ->with('success', $this->getMessageByCity('scrapped_professional_removed', $city))
                ->with('success', trans('messages.scrapped_professional_removed', [], $language))
                ->with('lang', $language);

        } catch (\Throwable $th) {
            DB::rollBack();

            return redirect()
                ->route('scrapped.invitation-status')
                ->with('error', trans('messages.error_message', [], $language))
                ->with('lang', $language);
        }
    }

}
