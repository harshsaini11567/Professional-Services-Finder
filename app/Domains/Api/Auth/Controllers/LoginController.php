<?php

namespace App\Domains\Api\Auth\Controllers;

use App\Domains\Admin\User\Resource\UserResource;
use App\Domains\Api\Auth\Requests\LoginRequest;
use App\Domains\Core\User\Models\User;
use App\Http\Controllers\APIController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends APIController
{
    public function login(LoginRequest $request){
        try {
            $user_login = $request->user_login;
            $loginType = filter_var($user_login, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';

            if(in_array($request->login_type, ['google','apple'])) {
                $loginUser = User::where('login_type', $request->login_type)
                ->where('social_user_id', $request->social_user_id)
                ->first();
                if(!$loginUser){
                    return $this->apiError(trans('messages.socail_user_not_found'),'socail_user_not_found',[], 422);
                }
            } else {
                $credentials = [$loginType => $user_login, 'password' => $request->password];            
                if (!Auth::attempt($credentials)) {
                    return $this->apiError(trans('messages.wrong_credentials'),'wrong_credentials',[], 401);
                }
                $loginUser = Auth::user();
            }

            $role_id = $loginUser->roles->first()->id;

            // Check user is login role
            if($role_id != config('constant.roles')[$request->user_type]){
                // $loginUser->currentAccessToken()->delete();
               
                return $this->apiError(trans('messages.not_allow_login_wrong'),'not_allow_login_wrong',[], 422);
            }

            if ($role_id != config('constant.roles.customer') && $role_id != config('constant.roles.professional')) {
               
                return $this->apiError(trans('messages.access_denied'),'access_denied',[], 403);
            }
 
            if($role_id == config('constant.roles.professional') && !$loginUser->is_approved){
                
                return $this->apiError(trans('messages.account_approval'),'account_approval',[], 422);
            }

            if($loginUser->is_ban){
               
                return $this->apiError(trans('messages.account_ban'),'account_ban',[], 403);
            }

            if($loginUser->status != 'active'){
               
                return $this->apiError(trans('messages.account_deactivate'),'account_deactivate',[], 422);
            }

            $user = User::find($loginUser->id);
            $user->tokens()->delete();
            $user->update([
                'device_token'  => $request->header('Device-Token')
            ]);
            $token = $loginUser->createToken('mobile-token')->plainTextToken;
    
            $userResource = new UserResource($user);
            return $this->apiSuccess(['access_token' => $token, 'user' => $userResource], trans('messages.login_success'));
        } catch (\Throwable $th) {
            return $this->apiError($th->getMessage());
        }
    }

    public function logout(Request $request)
    {
        try {
            $user = $request->user();
            $user->currentAccessToken()->delete();
            if ($user) {
                $user->device_token = null;
                $user->save();
            }
            return $this->apiSuccess([], trans('messages.logout_success'));
        } catch (\Exception $e) {
            return $this->apiError(trans('messages.logout_fail'));
        }
    }
}
