<?php

namespace App\Domains\Api\Auth\Controllers;

use App\Domains\Core\User\Models\User;
use App\Http\Controllers\APIController;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ForgotPasswordController extends APIController
{
    // forget password
    public function forgotPassword(Request $request)
    {
        $request->validate(['email' => ['required', 'email', 'exists:users,email,deleted_at,NULL']],[],[
            'email' => trans('cruds.api.email')
        ]);

        DB::beginTransaction();
        try {
            $user = User::where('email', $request->email)->firstOrFail();
            $token = rand(100000, 999999);

            DB::table('password_reset_tokens')->where('email', $request->email)->delete();

            DB::table('password_reset_tokens')
                ->updateOrInsert(
                    ['email' => $request->email, 'token' => $token, 'created_at' => Carbon::now()],
                    ['email' => $request->email]
                );

            $subject = "Reset Password OTP";
            $expiretime = config('auth.passwords.users.otp_expire') . ' Minutes';
            $user->sendPasswordResetOtpNotification($user, $token, $subject, $expiretime);

            DB::commit();

            return $this->apiSuccess([], trans('auth.messages.forgot_password.otp_sent'));
        } catch (\Throwable $th) {
            DB::rollBack();
            // dd($th);
            return $this->apiError($th->getMessage());
        }
    }

    // Verify forget password OTP
    public function verifyOtp(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email:dns|exists:password_reset_tokens,email',
                'otp'   => 'required|numeric|min:8'
            ],[],[
                'email' => trans('cruds.api.email'),
                'otp' => trans('cruds.api.otp')
            ]);


            $passwordReset = DB::table('password_reset_tokens')
                ->where('token', $request->otp)
                ->where('email', $request->email)
                ->latest()
                ->first();

            if (!$passwordReset) {
                return $this->apiError(trans('auth.messages.forgot_password.validation.invalid_otp'));
            }

            if (Carbon::parse($passwordReset->created_at)->addMinutes(config('auth.passwords.users.otp_expire'))->isPast()) {
                return $this->apiError(trans('auth.messages.forgot_password.validation.expire_otp'));
            }

            return $this->apiSuccess(['token' => encrypt($request->otp)], trans('auth.messages.forgot_password.validation.verified_otp'));
        } catch (\Throwable $th) {
            // dd($th);
            return $this->apiError($th->getMessage());
        }
    }

    // Reset Password
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token'     => ['required'],
            'email'     => ['required', 'email', 'exists:users,email,deleted_at,NULL'],
            'password'  => ['required', 'string', 'min:8', 'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*#?&])[A-Za-z\d@$!%*#?&]{8,}$/'],
            'confirmed_password' => ['required', 'string', 'same:password']
        ], [
            'password.regex' => trans('validation.password.regex',['attribute'=> trans('cruds.api.password')]),
        ],[
            'token' => trans('cruds.api.token'),
            'email' => trans('cruds.api.email'),
            'password' => trans('cruds.api.password'),
            'confirmed_password' => trans('cruds.api.confirmed_password')
        ]);
        DB::beginTransaction();
        try {
            $token = decrypt($request->token);
            $passwordReset = DB::table('password_reset_tokens')->where('token', $token)
                ->where('email', $request->email)
                ->orderBy('created_at', 'desc')
                ->first();

            if (!$passwordReset) {
                return $this->apiError(trans('auth.messages.forgot_password.validation.invalid_token_email'));
            }

            $user = User::where('email', $passwordReset->email)->first();
            if (!$user) {
                return $this->apiError(trans('auth.messages.forgot_password.validation.email_not_found'));
            }

            $user->password = bcrypt($request->password);
            $user->save();
            DB::table('password_reset_tokens')->where('email', $passwordReset->email)->delete();

            DB::commit();

            return $this->apiSuccess(trans('auth.messages.forgot_password.success_update'));
        } catch (\Throwable $th) {
            DB::rollBack();
            // dd($th);
            return $this->apiError($th->getMessage());
        }
    }
}
