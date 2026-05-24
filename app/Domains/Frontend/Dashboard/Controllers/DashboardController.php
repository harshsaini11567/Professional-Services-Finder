<?php

namespace App\Domains\Frontend\Dashboard\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Domains\Core\User\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function showprofile(){
        $user = auth('web')->user();
        return view('FrontendDashboard::profile', compact('user'));
    }

    public function deleteUser($uuid)
    {
        DB::beginTransaction();
    
        try {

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
                'redirect_url' => route('user.user_login'),
            ]);
    
        } catch (\Exception $e) {
            DB::rollBack();
    
            return response()->json([
                'success' => false,
                'message' => trans('messages.error_message'),
            ], 500);
        }
    }
}
