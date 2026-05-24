<?php

namespace App\Domains\Admin\Plan\Controllers;

use App\Domains\Admin\Plan\DataTables\PlanDataTable;
use App\Domains\Core\Plan\Models\Plan;
use App\Domains\Core\Plan\Models\PlanTranslation;
use App\Domains\Admin\Plan\Requests\UpdateRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Stripe\Price;
use Stripe\Stripe;

class PlanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(PlanDataTable $dataTable)
    {
        abort_if(Gate::denies('plan_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            return $dataTable->render('Plan::index');
        } catch (\Exception $e) {
            abort(500);
        }
    }

    public function show(Request $request, $id)
    {
        abort_if(Gate::denies('plan_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        try {
            // Load the plan with translation for the current locale
            $plan = Plan::with('translation')->findOrFail($id);

            // Merge translation into plan for easier Blade usage
            $plan->name = $plan->translation->name ?? 'N/A';
            $plan->description = $plan->translation->description ?? 'N/A';

            $viewHTML = view('Plan::show', compact('plan'))->render();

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



    public function edit(Request $request, $id)
    {
        abort_if(Gate::denies('plan_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        try {
            // Eager load translations
            $plan = Plan::with('translations')->findOrFail($id);

            // Make sure translation exists for current locale, else use fallback
            $currentLocale = app()->getLocale();
            if (!$plan->translate($currentLocale)) {
                $plan->translations->push(new PlanTranslation([
                    'locale' => $currentLocale,
                    'name' => '',
                    'description' => ''
                ]));
            }

            $viewHTML = view('Plan::edit', compact('plan'))->render();

            return response()->json([
                'success' => true,
                'htmlView' => $viewHTML
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => __('Plan not found')
            ], 404);
        } catch (\Exception $e) {
            // dd($e);
            return response()->json([
                'success' => false,
                'error' => trans('messages.error_message')
            ], 400);
        }
    }

    public function update(UpdateRequest $request, $id)
    {
        abort_if(Gate::denies('plan_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        DB::beginTransaction();

        try {
            $input = $request->validated();

            Stripe::setApiKey(config('stripe.secret_key'));
            $plan = Plan::findOrFail($id);

            if($plan->price != $request->price){
                $silverPrice = Price::create([
                    'unit_amount' => ($request->price)*100, // 99.00 CHF
                    'currency' => 'CHF',
                    'recurring' => ['interval' => 'month'],
                    'product' => $plan->stripe_product_id,
                ]);
                $input['stripe_price_id'] = $silverPrice->id;
            }

            $planData = collect($input)->except('translations')->toArray();
        
            $plan->update($planData);

            // Handle translations
            if (!empty($input['translations']) && is_array($input['translations'])) {
                foreach ($input['translations'] as $locale => $fields) {
                    $plan->translations()->updateOrCreate(
                        [
                            'plan_id' => $plan->id, // important for correct matching
                            'locale'  => $locale
                        ],
                        [
                            'name'        => $fields['name'] ?? '',
                            'description' => $fields['description'] ?? ''
                        ]
                    );
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => trans('messages.crud.update_record')
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'error_type' => 'something_error',
                'error' => trans('messages.error_message'),
                'debug' => $e->getMessage() // remove in production
            ], 400);
        }
    }


}
