<?php

namespace App\Domains\Admin\User\Controllers;

use App\Domains\Admin\User\DataTables\ProfessionalDataTable;
use App\Domains\Core\User\Models\User;
use App\Domains\Admin\User\Requests\Professional\StoreRequest;
use App\Domains\Admin\User\Requests\Professional\UpdateRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use App\Domains\Core\CityStateCountry\Models\Country;
use App\Domains\Core\CityStateCountry\Models\State;
use App\Domains\Core\CityStateCountry\Models\City;
use App\Domains\Core\FavoritePlace\Models\FavoritePlace;
use App\Domains\Core\Service\Models\ServiceCategory;
use Carbon\Carbon;
use App\Domains\Admin\User\Mail\Professionals\ProfessionalDeleteMail;
use App\Domains\Admin\User\Mail\Professionals\ProfessionalBanMail;
use App\Domains\Admin\User\Mail\Professionals\ProfessionalStatusMail;
use Illuminate\Support\Facades\Mail;


class ProfessionalController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index(ProfessionalDataTable $dataTable)
    {
        abort_if(Gate::denies('professional_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            return $dataTable->render('User::professional.index');
        } catch (\Exception $e) {
            return abort(500);
        }
    }

    public function create(Request $request)
    {
        /* abort_if(Gate::denies('professional_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            $roles = Role::whereNotIn('role_type', ['app'])->where('role_status', 'active')->get();
            $viewHTML = view('User::professional.create', compact('roles'))->render();
            return response()->json(['success' => true, 'htmlView' => $viewHTML]);
        } catch (\Exception $e) {
            // dd($e);
            return response()->json(['success' => false,  'error' => trans('messages.error_message')], 400 );
        } */
    }

    public function store(StoreRequest $request)
    {
        /* abort_if(Gate::denies('professional_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        DB::beginTransaction();
        try {

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => trans('messages.crud.add_record'),
            ], 200);
            
        } catch (\Exception $e) {
            DB::rollBack();
            // dd($e);
            return response()->json(['success' => false,  'error' => trans('messages.error_message')], 400 );
        } */
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, string $id)
    {
        abort_if(Gate::denies('professional_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        if($request->ajax()) {
            try{
                $professional = User::with('country','state','city',/* 'favoritePlaces.translations', */ 'serviceCategories.translations')->where('uuid', $id)->first();
             
                $viewHTML = view('User::professional.show', compact('professional'))->render();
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
        abort_if(Gate::denies('professional_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            $professional = User::with('country','state','city',/* 'favoritePlaces.translations', */ 'serviceCategories.translations')->where('uuid', $id)->first();
            // $countries = Country::orderBy('name')->get();
            // $states    = State::where('country_id', $professional->country_id)->orderBy('title')->get();
            $countries = Country::where('name', 'Switzerland')->orderBy('name')->first();
            $states    = State::where('country_id', $countries->id)->orderBy('title')->get();
          
            $cities    = City::where('state_id', $professional->state_id)->orderBy('title')->get();
            $serviceCategories = ServiceCategory::with('translations')->where('status', 1)->get();
            $selectedCategories = $professional->serviceCategories()->pluck('service_category_id')->toArray();
            // $favoritePlaces = FavoritePlace::with('translations')->get();
            // $selectedPlaces = $professional->favoritePlaces()->pluck('favorite_place_id')->toArray();
            $viewHTML = view('User::professional.edit', compact('professional','countries', 'states', 'cities', 'serviceCategories', 'selectedCategories', /* 'favoritePlaces', 'selectedPlaces' */))->render();
            return response()->json(['success' => true, 'htmlView' => $viewHTML]);
        } catch (\Exception $e) {
            // dd($e);
            return response()->json(['success' => false,  'error' => trans('messages.error_message')], 400 );
        }
    }

    public function update(UpdateRequest $request, $id)
    {
        abort_if(Gate::denies('professional_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        DB::beginTransaction();
        try {
            $professional = User::where('uuid', $id)->first();
            $input = $request->only('name','gender',
                                    'country_id',
                                    'state_id',
                                    'city_id',
                                    'about',
                                    'experience',
                                    'price',
                                    'price_type');
            $professional->update($input);
            $serviceCategories = $request->input('service_category', []);
            $professional->serviceCategories()->sync($serviceCategories);

            /* $favoritePlaces = $request->input('favorite_place', []);
            $professional->favoritePlaces()->sync($favoritePlaces); */

            if($request->hasFile('user_image')){
                $uploadId = null;
                $actionType = 'save';

                if($profileImageRecord = $professional->profileImage){
                    $uploadId = $profileImageRecord->id;
                    $actionType = 'update';
                }
                uploadImage($professional, $request->user_image, 'user/profile-images',"user_profile", 'original', $actionType, $uploadId);
            } else if($profileImageRecord = $professional->profileImage){
                if($request->user_image_check == 'true'){
                    deleteFile($profileImageRecord->id);
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => trans('messages.crud.update_record'),
            ], 200);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false,  'error' => trans('messages.error_message')], 400 );
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        abort_if(Gate::denies('professional_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        if ($request->ajax()) {
            $professional = User::where('uuid', $id)->first();
            DB::beginTransaction();
            try {
                $today = Carbon::today();

                DB::table('bookings')
                    ->where('professional_id', $professional->id)
                    ->whereDate('booking_date', '>=', $today)
                    ->where('status', '!=', 'canceled')
                    ->update(['status' => 'canceled']);
                
                if ($professional->profile_image_url) {
                    $uploadImageId = $professional->profileImage->id;
                    deleteFile($uploadImageId);
                }

                $professional->delete();
                
                Mail::to($professional->email)->send(new ProfessionalDeleteMail($professional));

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

    public function changeStatus(Request $request){
        if ($request->ajax()) {
            $validator = Validator::make($request->all(), [
                'id'     => [
                    'required',
                    'exists:users,uuid',
                ],
            ]);
            if (!$validator->passes()) {
                return response()->json(['success'=>false,'errors'=>$validator->getMessageBag()->toArray(),'message'=>'Error Occured!'],400);
            }else{
                DB::beginTransaction();
                try{
                    $professional = User::where('uuid', $request->id)->first();
                    if($professional->status == 'inactive'){
                        $status = 'active';
                    } else {
                        $status = 'inactive';
                    }
                    $professional->update(['status' => $status]);

                    DB::commit();
                    $response = [
                        'status'    => 'true',
                        'message'   => trans('cruds.professional.title_singular').' '.trans('messages.crud.status_update'),
                    ];
                    return response()->json($response);
                } catch (\Exception $e) {
                    DB::rollBack();
                    // dd($e);
                    return response()->json(['success' => false,  'error' => trans('messages.error_message')], 400 );
                }
            }
        }
    }

    public function isBan(Request $request){
        if ($request->ajax()) {
            $validator = Validator::make($request->all(), [
                'id'     => [
                    'required',
                    'exists:users,uuid',
                ],
            ]);
            if (!$validator->passes()) {
                return response()->json(['success'=>false,'errors'=>$validator->getMessageBag()->toArray(),'message'=>'Error Occured!'],400);
            }else{
                DB::beginTransaction();
                try{
                    $admin = User::where('uuid', $request->id)->first();
                    if($admin->is_ban == 0){
                        $is_ban = 1;
                    } else {
                        $is_ban = 0;
                    }
                    $admin->update(['is_ban' => $is_ban]);

                    Mail::to($admin->email)->send(new ProfessionalBanMail($admin, $is_ban != 0));
                    
                    DB::commit();
                    $response = [
                        'status'    => 'true',
                        'message'   => trans('cruds.professional.title_singular').' '.trans('messages.crud.status_update'),
                    ];
                    return response()->json($response);
                } catch (\Exception $e) {
                    DB::rollBack();
                    // dd($e);
                    return response()->json(['success' => false,  'error' => trans('messages.error_message')], 400 );
                }
            }
        }
    }

    public function isProfessionalApproved(Request $request){
        if ($request->ajax()) {
            $validator = Validator::make($request->all(), [
                'id'     => [
                    'required',
                    'exists:users,uuid',
                ],
            ]);
            if (!$validator->passes()) {
                return response()->json(['success'=>false,'errors'=>$validator->getMessageBag()->toArray(),'message'=>'Error Occured!'],400);
            }else{
                DB::beginTransaction();
                try{
                    $admin = User::where('uuid', $request->id)->first();
                    $admin->update(['is_approved' => $request->isApproved]);

                    Mail::to($admin->email)->send(new ProfessionalStatusMail($admin, $admin->is_approved));

                    DB::commit();
                    $response = [
                        'status'    => 'true',
                        'message'   => trans('cruds.professional.title_singular').' '.trans('messages.crud.status_update'),
                    ];
                    return response()->json($response);
                } catch (\Exception $e) {
                    DB::rollBack();
                    // dd($e);
                    return response()->json(['success' => false,  'error' => trans('messages.error_message')], 400 );
                }
            }
        }
    }
}
