<?php

namespace App\Domains\Admin\Dashboard\Controllers;

use App\Domains\Core\Subscription\Models\Transaction;
use App\Domains\Core\Subscription\Models\UserSubscription;
use App\Domains\Core\User\Models\User;
use App\Http\Controllers\Controller;
use App\Rules\MatchOldPassword;
use App\Rules\NoMultipleSpacesRule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class DashboardController extends Controller
{
    public function dashboard()
    {
        abort_if(Gate::denies('dashboard_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $customerCount = User::whereHas('roles', function($q){
            $q->where('id', config('constant.roles.customer'));
        })->count();

        $professionalCount = User::whereHas('roles', function($q){
            $q->where('id', config('constant.roles.professional'));
        })->count();

        $transactionCount = Transaction::where('payment_status', 'paid')
         ->whereHas('user', function ($query) {
            $query->whereNull('deleted_at');
        })
        ->sum('amount');
        // $subscriptionCount = UserSubscription::where('status', config('constant.status.active'))->count();
        $subscriptionCount = UserSubscription::where('status', config('constant.status.active'))
        ->whereHas('user', function ($query) {
            $query->whereNull('deleted_at');
        })
        ->count();

        return view('Dashboard::dashboard',compact('professionalCount', 'customerCount','transactionCount','subscriptionCount'));
    }


    public function showprofile(){
        $user = auth('web')->user();
        return view('Dashboard::profile', compact('user'));
    }

    public function updateprofile(Request $request){

        $user = auth('web')->user();
        $updateRecords = [
            'name'  => ['required', 'regex:/^[a-zA-Z\s]+$/', 'string', 'max:255', new NoMultipleSpacesRule],
            'profile_image'  =>['nullable', 'image', 'max:'.config('constant.profile_max_size'), 'mimes:jpeg,png,jpg'],
        ];

        $request->validate($updateRecords,[
            'phone.required'=>'The phone number field is required',
            'phone.regex' =>'The phone number length must be 7 to 15 digits.',
            'phone.unique' =>'The phone number already exists.',
            'profile_image.image' =>'Please upload image.',
            'profile_image.mimes' =>'Please upload image with extentions: jpeg,png,jpg.',
            'profile_image.max' =>'The image size must equal or less than '.config('constant.profile_max_size_in_mb'),
        ]);
        
        if($request->ajax()){
            DB::beginTransaction();
            try {
                $user->update($request->all());

                if($request->has('profile_image')){
                    $uploadId = null;
                    $actionType = 'save';
                    if($profileImageRecord = $user->profileImage){
                        $uploadId = $profileImageRecord->id;
                        $actionType = 'update';
                    }
                    uploadImage($user, $request->profile_image, 'user/profile-images',"user_profile", 'original', $actionType, $uploadId);
                }
                DB::commit();

                $user = User::where('id', $user->id)->first();
                
                $data = [
                    'success' => true,
                    'profile_image' => $user->profile_image_url,
                    'auth_name' => $user->name,
                    'message' => __('messages.crud.update_record'),
                ];
                return response()->json($data, 200);
            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json(['success' => false,  'error' => __('messages.error_message')], 400 );
            }
        }
        return response()->json(['success' => false,  'error' => __('messages.error_message')], 400 );
    }

    public function updateChangePassword(Request $request){
        $user = auth('web')->user();
        $request->validate([
            'current_password'  => ['required', 'string','min:8', new MatchOldPassword],
            'password'   => ['required', 'string', 'min:8', 'different:current_password', 'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*#?&])[A-Za-z\d@$!%*#?&]{8,}$/'],
            'password_confirmation' => ['required','min:8','same:password'],

        ], getCommonValidationRuleMsgs());
        if($request->ajax()){
            DB::beginTransaction();
            try {
                $user->update(['password'=> Hash::make($request->password)]);
                DB::commit();
                $data = [
                    'success' => true,
                    'message' => __('passwords.reset'),
                ];
                return response()->json($data, 200);
            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json(['success' => false,  'error' => __('messages.error_message')], 400 );
            }
        }
        return response()->json(['success' => false,  'error' => __('messages.error_message')], 400 );
    }

    public function removeProfileImage(Request $request){
        if($request->ajax()){
            DB::beginTransaction();
            try {
                $user = auth('web')->user();
                
                $profileImage = $user->profileImage;
                if($profileImage && isset($profileImage->id)){
                    deleteFile($profileImage->id);

                    DB::commit();
                    $data = [
                        'success' => true,
                        'profile_image' => asset(config('constant.default.user_icon')),
                        'auth_name' => $user->name,
                        'message' => __('messages.crud.profile.remove_image'),
                    ];
                    return response()->json($data);
                } else {
                    return response()->json(['success' => false, 'error' => __('messages.crud.profile.remove_image_not_found')], 400 );
                }
            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json(['success' => false,  'error' => __('messages.error_message')], 400 );
            }
        } 
    
    }
}
