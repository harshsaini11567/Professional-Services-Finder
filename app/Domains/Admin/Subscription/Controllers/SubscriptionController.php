<?php

namespace App\Domains\Admin\Subscription\Controllers;

use App\Domains\Admin\Subscription\DataTables\SubscriptionDataTable;
use App\Domains\Core\Plan\Models\Plan;
use App\Domains\Core\Plan\Models\PlanTranslation;
use App\Domains\Core\ReportReason\Models\ReportReason;
use App\Domains\Core\Subscription\Models\UserSubscription;
use App\Domains\Admin\Plan\Requests\StoreRequest;
use App\Domains\Admin\Plan\Requests\UpdateRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class SubscriptionController extends Controller
{
    public function index(SubscriptionDataTable $dataTable)
    {

        abort_if(Gate::denies('subscription_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            return $dataTable->render('Subscription::index');

        } catch (\Exception $e) {
            // dd($e);
            abort(500);
        }
    }

    public function show(Request $request, $id)
    {
        abort_if(Gate::denies('subscription_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        try {
           
            $subscription = UserSubscription::findOrFail($id);

            // Merge translation into subscription for easier Blade usage
            $subscription->name = $subscription->translation->name ?? 'N/A';
            $subscription->description = $subscription->translation->description ?? 'N/A';

            $viewHTML = view('Subscription::show', compact('subscription'))->render();

            return response()->json([
                'success' => true,
                'htmlView' => $viewHTML
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => trans('messages.error_message')
            ], 400);
        }
    }

}
