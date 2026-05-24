<?php

namespace App\Domains\Admin\Auth\Controllers;

use App\Domains\Admin\Auth\Requests\LoginRequest;
use App\Domains\Core\User\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LoginController extends Controller
{
    public function login(){
        return view('Auth::login');
    }

    public function submitLogin(LoginRequest $request){
        $remember_me = !is_null($request->remember_me) ? true : false;

        $credentialsOnly = $request->only('email', 'password');
        if (Auth::attempt($credentialsOnly, $remember_me))
        {
            $user = Auth::user();         
            // restrict to do login to client admin when no active subscription and no trial subscription
            if($user->is_customer || $user->is_professional){ 
                Auth::guard('web')->logout();
                return response()->json([
                    'success' => false,
                    'message' => __('auth.unauthorize')
                ], 400);
            }
            // Flash messages after login
            session()->flash('success', __('messages.login_success'));

            return response()->json([
                'success' => true,
                'redirect_url' => route('dashboard')
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => __('messages.wrong_credentials')
        ], 400);
    }

    public function logout()
    {
        Auth::guard('web')->logout();
        return response()->json([
                'success' => true,
                'redirect_url' => route('login'),
        ]);
    }

    /*
    public function showDeletePage($uuid)
    {

        $user = User::where('uuid', $uuid)->first();
        $language = $user->language ?? 'de';
        $language  = 'it';
        return view('User::deleteUser', compact('user','language'));
    }
 
    public function deleteUser($uuid)
    {
        DB::beginTransaction();
    
        try {
            throw new \Exception('Something went wrong');
            $user = User::where('uuid', $uuid)->firstOrFail();
            $language = $user->language ?? 'de';
            $today = Carbon::today();
    
            DB::table('bookings')
                ->where('customer_id', $user->id)
                ->whereDate('booking_date', '>=', $today)
                ->where('status', '!=', 'canceled')
                ->update(['status' => 'canceled']);
    
            if ($user->profile_image_url && $user->profileImage) {
                deleteFile($user->profileImage->id);
            }
    
            DB::table('scrappeds') ->where('user_id', $user->id) ->update(['deleted_at' => now()]);

            $user->delete();
    
            DB::commit();
    
            return response()->json([
                'success' => true,
                'message' => trans('messages.crud.delete_record', [], $language),
            ]);
    
        } catch (\Exception $e) {
            DB::rollBack();
    
            return response()->json([
                'success' => false,
                'message' => trans('messages.error_message'),
            ], 500);
        }
    }
    */
}
