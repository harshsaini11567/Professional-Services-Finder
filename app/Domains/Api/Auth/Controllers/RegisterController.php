<?php

namespace App\Domains\Api\Auth\Controllers;

use App\Domains\Admin\User\Resource\UserResource;
use App\Domains\Api\Auth\Requests\RegisterRequest;
use App\Domains\Core\FavoritePlace\Models\FavoritePlace;
use App\Domains\Core\Service\Models\ServiceCategory;
use App\Domains\Core\User\Models\User;
use App\Domains\Core\CityStateCountry\Models\Country;
use App\Domains\Core\CityStateCountry\Models\State;
use App\Domains\Core\CityStateCountry\Models\City;
use App\Http\Controllers\APIController;
use Illuminate\Support\Facades\DB;
use App\Domains\Core\User\Services\UserService;
use Illuminate\Support\Facades\App;
use App\Domains\Core\Scrapped\Models\Scrapped;
use App\Domains\Api\Auth\Emails\NewUserRegisteredMail;
use App\Domains\Api\Auth\Emails\WelcomeUserMail;
use App\Domains\Api\Auth\Emails\WelcomeUserMailMaster;

use Illuminate\Support\Facades\Mail;

class RegisterController extends APIController
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function register(RegisterRequest $request)
    {
        $step = $request->query('step');

        switch ($step) {
            case 1:
                return $this->handleStep1($request);
            case 2:
                return $this->handleStep2($request);
            default:
                return $this->apiError(trans('messages.invalid_registration_step'),'validation_error',[], 422);
                
        }
    }

    private function handleStep1($request)
    {
        App::setLocale($request->header('Accept-Language', config('app.locale')));
        try{
            $country = Country::select('id','name','shortName')->get();
            $genderTranslations = trans('messages.gender');
            $gender = [];
            foreach ($genderTranslations as $key => $value) {
                $gender[] = [
                    'gender_key' => $key,
                    'value' => $value
                ];
            }
            $fieldOptions = [
                'gender' => $gender,
                'country' => $country?? '',
            ];
            if ($request->user_type === 'professional') {
                $fieldOptions = [
                    'gender' => $gender,
                    'country' => $country?? '',
                    'price_type' => trans('messages.price_type')
                ];
            }
            $data = [
                'field_option' => $fieldOptions
            ];
            return $this->apiSuccess(['register_step_1'=>$data]);
        }
        catch(\Exception $e)
        {
            DB::rollBack();
            // dd($e);
            return $this->apiError($e->getMessage());
        }
    }

    private function handleStep2($request)
    {
        DB::beginTransaction();
        
        $locale = request()->header('Accept-Language', config('app.locale'));
        try{
            $input = $request->all();
            $userData = [
                'name'          => $input['name'],
                'email'         => $input['email'],
                'country_code'  => $input['country_code'],
                'phone'         => $input['phone'],
                'gender'        => $input['gender'] ?? null,
                'country_id'    => $input['country_id'],
                'state_id'      => $input['state_id'],
                'city_id'       => $input['city_id'],
                'login_type'    => $input['register_type'],
                'language'      => $input['language'] ?? $locale,
                'email_verified_at'    => now(),
            ];
            if ($request->filled('password')) {
                $userData['password'] = bcrypt($request->password);
            } else {
                $userData['social_user_id'] = $request->social_user_id;
            }

            $userData['email_verified_at'] = now();
            $user = User::create($userData);

            $userType = $input['user_type'] ?? $request->input('user_type');
            $user->roles()->sync([config('constant.roles')[$userType]]);
            $scrapped = Scrapped::where('email', $user->email)->first();
            if ($scrapped) {
                $scrapped->update([
                    'status' => config('constant.scrapped_user_status.registered'),
                    'user_type' => $userType, // professional or customer
                    'is_onboard_user' => true,
                ]);
            }
            if ($request->hasFile('profile_image')) {
                uploadImage($user, $request->file('profile_image'), 'user/profile-images', 'user_profile', 'original');
            }
        
            $superAdmin = User::whereHas('roles', function ($query) {$query->where('name', 'Super Admin'); })->first();
            if ($request->user_type === 'professional') {
                $user->update([
                    'about'         => $input['about'],
                    'experience'    => $input['experience'],
                    'price'         => $input['price'],
                    'price_type'    => $input['price_type'],
                ]);

                $user->serviceCategories()->sync($input['service_category_ids']);
                // $user->favoritePlaces()->sync($input['favorite_place_ids']);

                foreach ($request->file('portfolio_files') as $index => $file) {
                    $description = $request->portfolio_descriptions[$index];
                    uploadImage($user, $file, 'user/portfolios', 'user_portfolio', 'original', description: $description);
                }
                
                DB::commit();
       
                $welcomeSubject = trans('emails.user_register_welcome_mail_professional.subject',[], $user->language);
                Mail::to($user->email)->send(new WelcomeUserMailMaster ($user, $welcomeSubject));   // new user: welcome mail

                
                $newUserRegisterSubject = trans('emails.user_register_mail_super_admin.subject', [], $superAdmin->language);
                Mail::to(getSetting('support_email'))->send(new NewUserRegisteredMail($superAdmin->name, $superAdmin->language, $user->name, $user->email, $userType, $newUserRegisterSubject, $user->phone));   // super admin: new user register
                
                return $this->apiSuccess([], trans('messages.register_success'));
            }

            $welcomeSubject = trans('emails.user_register_welcome_mail_customer.subject', [], $user->language);
            Mail::to($user->email)->send(new WelcomeUserMail($user, $welcomeSubject));   // new user: welcome mail
            
            $newUserRegisterSubject = trans('emails.user_register_mail_super_admin.subject', [], $superAdmin->language);
            Mail::to(getSetting('support_email'))->send(new NewUserRegisteredMail($superAdmin->name, $superAdmin->language, $user->name, $user->email, $userType, $newUserRegisterSubject, $user->phone));   // super admin: new user register

            $user = User::find($user->id);
            $userResource = new UserResource($user);
            $accessToken = $user->createToken('mobile-token')->plainTextToken;
            DB::commit();
            return $this->apiSuccess(['access_token' => $accessToken, 'user' => $userResource],trans('messages.register_messages.success'));
        }
        catch(\Exception $e){
            DB::rollBack();
            // dd($e);
            return $this->apiError($e->getMessage());
        }
    }

    public function getServiceCategory(){
        try {
            $locale = request()->header('Accept-Language', config('app.locale'));
            App::setLocale($locale);
            $servicesCategories = ServiceCategory::where('status', 'active')->with('translation')->get();
            $data = $servicesCategories->map(function ($category)use ($locale) {
                $translation = $category->translations->firstWhere('locale', $locale) ?? $category->translations->firstWhere('locale', 'en');
                return [
                    'id' => $category->id,
                    'name' => optional($translation)->name,
                    'image' => $category->service_category_image_url ?? null,
                    'is_featured' => $category->is_featured ? true : false
                ];
            });
            return $this->apiSuccess(['servicesCategories' => $data]);
        } catch (\Throwable $th) {
            return $this->apiError($th->getMessage());
        }
    }

    /* public function getFavoritePlaces(){
        try {
            $locale = request()->header('Accept-Language', config('app.locale'));
            App::setLocale($locale);
            $favoritePlaces = FavoritePlace::with('translation')->get();
            $data = $favoritePlaces->map(function ($place) use ($locale) {
               $translation = $place->translations->firstWhere('locale', $locale) ?? $place->translations->firstWhere('locale', 'en');
                return [
                    'id' => $place->id,
                    'name' => optional($translation)->name,
                ];
            });
            return $this->apiSuccess(['favoritePlaces' => $data]);
        } catch (\Throwable $th) {
            return $this->apiError($th->getMessage());
        }
    } */

    public function getState($id){
        try {
            $state = State::select('id','title')->where('status', '1')->where('country_id',$id)->get();
            return $this->apiSuccess(['state' => $state]);
        } catch (\Throwable $th) {
            return $this->apiError($th->getMessage());
        }
    }

    public function getCity($id){
        try {
            $city = City::select('id','title')->where('status', '1')->where('state_id',$id)->get();
            return $this->apiSuccess(['city' => $city]);
        } catch (\Throwable $th) {
            return $this->apiError($th->getMessage());
        }
    }
}
