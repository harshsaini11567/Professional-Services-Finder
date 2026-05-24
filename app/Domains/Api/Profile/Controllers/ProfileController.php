<?php

namespace App\Domains\Api\Profile\Controllers;

use App\Domains\Core\User\Models\User;
use App\Domains\Core\User\Models\ProfessionalAvailability;
use App\Http\Controllers\APIController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Domains\Core\CityStateCountry\Models\Country;
use App\Domains\Core\CityStateCountry\Models\State;
use App\Domains\Core\CityStateCountry\Models\City;
use App\Domains\Core\Service\Models\ServiceCategory;
use App\Domains\Core\FavoritePlace\Models\FavoritePlace;
use App\Domains\Core\Upload\Models\Uploads;
use App\Domains\Api\Profile\Requests\StoreRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\App;

class ProfileController extends APIController
{
    public function getProfile(){
        try {
            DB::beginTransaction();
            $authUser = Auth::user()->load(['country:id,name', 'state:id,title', 'city:id,title', 'roles:id,name']);
            $role = ($authUser->roles->first())->name;
            $locale = $authUser->language ?? config('app.locale');
            $userinfo=[
                'id' => $authUser->id,
                'name' => $authUser->name,
                'email' => $authUser->email,
               'gender' => $authUser->gender ? [
                    'key' => $authUser->gender,
                    'value' => trans('messages.gender.' . $authUser->gender, [], $locale)
                ] : null,
                'country_code' => $authUser->country_code,
                'phone' => $authUser->phone,
                'country' => $authUser->country ? [
                    'id' => $authUser->country->id,
                    'name' => $authUser->country->name,
                ] : null,
                'state' => $authUser->state ? [
                    'id' => $authUser->state->id,
                    'name' => $authUser->state->title,
                ] : null,
                'city' => $authUser->city ? [
                    'id' => $authUser->city->id,
                    'name' => $authUser->city->title,
                ] : null,
                'profile_image' => $authUser->profileImageUrl,
                'user_type' => $role,
            ];
            if (strtolower($role) === 'professional') {
                $userinfo['about'] = $authUser->about;
                $userinfo['experience'] = $authUser->experience;
                $userinfo['price'] = $authUser->price;
                $userinfo['contact_reveal'] = $authUser->contact_reveal;
                $userinfo['price_type'] = $authUser->price_type ? [
                    'key' => $authUser->price_type,
                    'value' => trans('messages.price_type.' . $authUser->price_type, [], $locale)
                ] : null;
                $serviceCategories = $authUser->serviceCategories()
                ->with(['translation' => function ($q) use ($locale) {
                    $q->where('locale', $locale);
                }])->get()
                ->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'name' => optional($item->translation)->name ?? 'N/A',
                    ];
                });

                // You can customize these relationships as needed
                $userinfo['service_categories'] = $serviceCategories;

                /* $favoritePlaces = $authUser->favoritePlaces()
                ->with(['translation' => function ($q) use ($locale) {
                    $q->where('locale', $locale);
                }])->get()
                ->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'name' => optional($item->translation)->name ?? 'N/A',
                    ];
                });
                $userinfo['favorite_places'] = $favoritePlaces; */
            }

            $genderTranslations = trans('messages.gender');
            $gender = [];

            foreach ($genderTranslations as $key => $value) {
                $gender[] = [
                    'key' => $key,
                    'value' => $value
                ];
            }
            $country = Country::select('id','name','shortName')->get();
            $state = State::select('id','title')->where('country_id',$authUser->country_id)->get();
            $city = City::select('id','title')->where('state_id',$authUser->state_id)->get();
            $data = [
                'user_info' => $userinfo,
            ];
            if (strtolower($role) === 'customer') {
                $data['field_option'] = [
                    'gender' => $gender,
                    'country' => $country,
                    'state' => $state,
                    'city' => $city,
                ];
            }
            else{
                $serviceCategory = ServiceCategory::where('status', 'active')
                ->with(['translation' => function ($q) use ($locale) {
                    $q->where('locale', $locale);
                }])->get()
                ->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'name' => optional($item->translation)->name ?? 'N/A',
                    ];
                });
                /* $favoritePlace = FavoritePlace::with(['translation' => function ($q) use ($locale) {
                    $q->where('locale', $locale);
                }])->get()
                ->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'name' => optional($item->translation)->name ?? 'N/A',
                    ];
                }); */
                $priceTypeTranslations = trans('messages.price_type');
                $priceType = [];

                foreach ($priceTypeTranslations as $key => $value) {
                    $priceType[] = [
                        'key' => $key,
                        'value' => $value
                    ];
                }
                $data['field_option'] = [
                    'gender' => $gender,
                    'country' => $country,
                    'state'    => $state,
                    'city'      => $city,
                    'price_type' => $priceType,
                    'service_category' => $serviceCategory,
                    // 'favorite_place' => $favoritePlace,

                ];
            }

            DB::commit();
            return $this->apiSuccess(['get_profile' => $data]);
        } catch (\Throwable $th) {
            DB::rollBack();
            // throw $th;
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function updateProfile(Request $request){
        try {
            DB::beginTransaction();
            $authUser = Auth::user();
            $role = ($authUser->roles->first())->name;
            $rules = [
                'name' => 'sometimes|required|string|max:255',
                'email' => 'sometimes|required|email:dns|unique:users,email,'. $authUser->id.',id,deleted_at,NULL',
                'phone' => 'sometimes|required|string|unique:users,phone,'. $authUser->id.',id,deleted_at,NULL',
                'country_code' => 'sometimes|required|string',
                'gender' => 'sometimes|in:male,female,other',
                'country_id' => 'sometimes|exists:countries,id',
                'state_id' => 'sometimes|exists:states,id',
                'city_id' => 'sometimes|exists:cities,id',
                'profile_image' => 'nullable|image|max:2048',
            ];
            if (strtolower($role) === 'professional') {
                $rules = array_merge($rules, [
                    'about' => 'sometimes|string|min:10',
                    'experience' => 'sometimes|string|max:255',
                    'price' => 'sometimes|numeric|min:0',
                    'price_type' => 'sometimes|in:hourly,daily',
                    'service_category_ids' => 'nullable|array',
                    // 'favorite_place_ids' => 'nullable|array',
                    'contact_reveal' => 'nullable|boolean',
                ]);
            }
            $attributes = [
                'name' => trans('cruds.api.name'),
                'email' => trans('cruds.api.email'),
                'phone' => trans('cruds.api.phone'),
                'country_code' => trans('cruds.api.country_code'),
                'gender' => trans('cruds.api.gender'),
                'country_id' => trans('cruds.api.country'),
                'state_id' => trans('cruds.api.state'),
                'city_id' => trans('cruds.api.city'),
                'profile_image' => trans('cruds.api.profile_image'),

                // professional
                'about' => trans('cruds.api.about'),
                'experience' => trans('cruds.api.experience'),
                'price' => trans('cruds.api.price'),
                'price_type' => trans('cruds.api.price_type'),
                'service_category_ids' => trans('cruds.api.service_categories'),
                'service_category_ids.*' => trans('cruds.api.service_category'),
                'favorite_place_ids' => trans('cruds.api.favorite_places'),
                'favorite_place_ids.*' => trans('cruds.api.favorite_place'),
                'contact_reveal' => trans('cruds.api.contact_reveal'),
            ];
            $validated = $request->validate($rules,[], $attributes);
            $authUser->update($validated);
            if($request->has('profile_image')){
                $uploadId = null;
                $actionType = 'save';
                if($profileImageRecord = $authUser->profileImage){
                    $uploadId = $profileImageRecord->id;
                    $actionType = 'update';
                }
                uploadImage($authUser, $request->profile_image, 'user/profile-images',"user_profile", 'original', $actionType, $uploadId);
            }
             if (strtolower($role) === 'professional') {
                if ($request->filled('service_category_ids')) {
                    $authUser->serviceCategories()->sync($validated['service_category_ids']);
                }

                /* if ($request->filled('favorite_place_ids')) {
                    $authUser->favoritePlaces()->sync($validated['favorite_place_ids']);
                } */
            }
            DB::commit();
            return $this->apiSuccess([], trans('messages.profile_updated_successfully'));
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function getPortfolio()
    {
        try{
            $authUser = Auth::user();
            $role = strtolower(optional($authUser->roles->first())->name);
            if ($role === 'professional') {
                $portfolios = $authUser->portfolios->map(function ($item) {
                return [
                        'id' => $item->id,
                        'file_url' => asset('storage/' . $item->file_path),
                        'original_file_name' => $item->original_file_name,
                        'uploads_description' => $item->uploads_description,
                        'extension' => $item->extension,
                        'file_path' => $item->file_path,
                        'created_at' => $item->created_at,
                    ];
                });

                return $this->apiSuccess(['get_portfolios' => $portfolios]);
            }

            return $this->apiSuccess([], trans('messages.professional_have_portfolio'), 403);
        }
         catch (\Throwable $th) {
            DB::rollBack();
            // throw $th;
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function updatePortfolio(Request $request){
        $validator = Validator::make($request->all(), [
            'portfolio' => ['required', 'array', 'min:1'],
            'portfolio.*.id' => ['nullable', 'integer'],
            'portfolio.*.description' => ['required', 'string'],
            'portfolio.*.file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120']
        ],[
            'portfolio.*.file.required' => 'The file field is required for new portfolios'
        ],[
            'portfolio.*.id' => trans('cruds.api.id'),
            'portfolio.*.description' => trans('cruds.api.description'),
            'portfolio.*.file' => trans('cruds.api.file'),
        ]);

        // Add conditional rule: file is required when id is empty or 0
        $portfolioItems = $request->input('portfolio', []);
        foreach ($portfolioItems as $index => $item) {
            $validator->sometimes("portfolio.$index.file", 'required', function () use ($item) {
                return empty($item['id']) || $item['id'] == 0;
            });
        }

        $validator->validate();
        try{
            $authUser = Auth::user();
            $role = strtolower(optional($authUser->roles->first())->name);
            if ($role === 'professional') {
               foreach ($request->portfolio as $entry) {
                    $id = $entry['id'] ?? 0;
                    $file = $entry['file'] ?? null;
                    $description = $entry['description'];

                    // New upload or update
                    if ($id && $file) {
                        uploadImage($authUser, $file, 'user/portfolios', 'user_portfolio', 'image', 'update', $id, description: $description);
                    } else if ($id && !$file) {
                        // Update description only for existing portfolio entry
                        $uploadPortfolio = Uploads::find($id);
                        $uploadPortfolio->update([
                            'uploads_description' => $description
                        ]);
                    } else {
                        uploadImage($authUser, $file, 'user/portfolios', 'user_portfolio', description: $description);
                    }
                }
                // Handle deletions
                if ($request->filled('deleted_portfolio_file_ids')) {
                    $idsToDelete = explode(',', $request->deleted_portfolio_file_ids);
                    foreach ($idsToDelete as $id) {
                        deleteFile($id);
                    }
                }
                return $this->apiSuccess(trans('messages.portfolio_updated'));
            }
            return  $this->apiSuccess([trans('messages.professional_have_portfolio')], 403);
        }
        catch (\Throwable $th) {
                DB::rollBack();
                return $this->apiError(trans('messages.error_message'));
        }
    }

    public function changePassword(Request $request){
        try{
            $request->validate([
                'old_password' => 'required',
                'new_password' => 'required|min:6|confirmed',
            ],[],[
                'old_password' => trans('cruds.api.old_password'),
                'new_password' => trans('cruds.api.old_password')
            ]);

            $user = Auth::user();
            if (!Hash::check($request->old_password, $user->password)) {
                return $this->apiError(trans('messages.old_password_incorrect'),'old_password_incorrect',[], 422);
            }

            $user->update([
                'password' => bcrypt($request->new_password),
            ]);

            return $this->apiSuccess([], trans('messages.password_updated_successfully'));
        }
        catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
            return $this->apiError(trans('messages.error_message'));
        }
    }

     public function changeUserLanguage(Request $request){
        $request->validate([
            'language' => ['required', 'in:en,fr,de,it']
        ],[],[
            'language' =>trans('cruds.api.language')
        ]);

        try {
            DB::beginTransaction();
            $authUser = Auth::user();
            $authUser->update(['language' => $request->language]);
            App::setLocale($request->language);

            DB::commit();
            return $this->apiSuccess([], trans('messages.language_update'));
        } catch (\Throwable $th) {
            DB::rollBack();
            App::setLocale($request->language ?? 'en');
            throw $th;
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function createProfessionalAvailability(StoreRequest $request)
    {
        
        try {
        $authUser = $request->user();

        // $validated = $request->validate([
        //     'available_days_slot.*.status' => 'required|string|in:on,off',
        //     'available_days_slot.*.start_time' => 'nullable|string',
        //     'available_days_slot.*.end_time' => 'nullable|string',
        // ]);

        $availability = ProfessionalAvailability::updateOrCreate(
            ['user_id' => $authUser->id],
            ['available_days_slot' => $request->input('available_days_slot')]
        );

        return $this->apiSuccess([], trans('messages.availability_saved_successfully'));

        } catch (\Throwable $th) {
            return $this->apiError(trans('messages.error_message'));
        }
    }
    
    public function getProfessionalAvailability(Request $request)
    {
        try {

            $authUser = $request->user();

            // Check if authenticated user is a professional
            $isProfessional = User::where('id', $authUser->id)
                ->whereHas('roles', function ($query) {
                    $query->where('name', 'professional');
                })
                ->exists();

            if (! $isProfessional) {
                return $this->apiError(trans('messages.professional_availability_see'),'only_professionals_can_see_their_availability_in_the_profile',[], 403);
            }

            $availability = ProfessionalAvailability::select('available_days_slot')->where('user_id', $authUser->id)->first();

            if (!$availability) {

                $defaultAvailibility = config('constant.default_time_slot');
                return $this->apiSuccess(['available_days_slot' => $defaultAvailibility]);
            }

            return $this->apiSuccess($availability);
        } catch (\Throwable $th) {
            return $this->apiError(trans('messages.error_message'));
        }
    }


}