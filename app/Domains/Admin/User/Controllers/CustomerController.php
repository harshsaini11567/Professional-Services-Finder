<?php

namespace App\Domains\Admin\User\Controllers;

use App\Domains\Admin\User\DataTables\CustomerDataTable;
use App\Domains\Core\User\Models\User;
use App\Domains\Core\CityStateCountry\Models\Country;
use App\Domains\Core\CityStateCountry\Models\State;
use App\Domains\Core\CityStateCountry\Models\City;
use App\Domains\Admin\User\Requests\Customer\StoreRequest;
use App\Domains\Admin\User\Requests\Customer\UpdateRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use App\Domains\Admin\User\Mail\Customers\CustomerDeleteMail;


class CustomerController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index(CustomerDataTable $dataTable)
    {
        abort_if(Gate::denies('customer_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            return $dataTable->render('User::customer.index');
        } catch (\Exception $e) {
            return abort(500);
        }
    }

    public function create(Request $request)
    {
        /* abort_if(Gate::denies('customer_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            $roles = Role::whereNotIn('role_type', ['app'])->where('role_status', 'active')->get();
            $viewHTML = view('User::customer.create', compact('roles'))->render();
            return response()->json(['success' => true, 'htmlView' => $viewHTML]);
        } catch (\Exception $e) {
            // dd($e);
            return response()->json(['success' => false,  'error' => trans('messages.error_message')], 400 );
        } */
    }

    public function store(StoreRequest $request)
    {
        /* abort_if(Gate::denies('customer_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');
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
        abort_if(Gate::denies('customer_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        if($request->ajax()) {
            try{
                $customer = User::with('country','state','city')->where('uuid', $id)->first();
                if (!$customer) {
                    return response()->json(['success' => false, 'error' => trans('messages.customer_not_found')], 404);
                }
                $viewHTML = view('User::customer.show', compact('customer'))->render();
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
        abort_if(Gate::denies('customer_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            $customer = User::with('country','state','city')->where('uuid', $id)->first();
            // $countries = Country::orderBy('name')->get();
            $countries = Country::where('name', 'Switzerland')->orderBy('name')->first();
            $states    = State::where('country_id', $countries->id)->orderBy('title')->get();
            $cities    = City::where('state_id', $customer->state_id)->orderBy('title')->get();
            $viewHTML = view('User::customer.edit', compact('customer', 'countries', 'states', 'cities'))->render();
            return response()->json(['success' => true, 'htmlView' => $viewHTML]);
        } catch (\Exception $e) {
            // dd($e);
            return response()->json(['success' => false,  'error' => trans('messages.error_message')], 400 );
        }
    }

    public function update(UpdateRequest $request, $id)
    {
        abort_if(Gate::denies('customer_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        DB::beginTransaction();
        try {
            $customer = User::where('uuid', $id)->first();
            $input = $request->only('name',
                                    'gender',
                                    'country_id',
                                    'state_id',
                                    'city_id');
            $customer->update($input);
            if($request->hasFile('user_image')){
                $uploadId = null;
                $actionType = 'save';

                if($profileImageRecord = $customer->profileImage){
                    $uploadId = $profileImageRecord->id;
                    $actionType = 'update';
                }
                uploadImage($customer, $request->user_image, 'user/profile-images',"user_profile", 'original', $actionType, $uploadId);
            } else if($profileImageRecord = $customer->profileImage){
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
        abort_if(Gate::denies('customer_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            $customer = User::where('uuid', $id)->first();
            DB::beginTransaction();
            try {
                $today = Carbon::today();
                                
                DB::table('bookings')
                    ->where('customer_id', $customer->id)
                    ->whereDate('booking_date', '>=', $today)
                    ->where('status', '!=', 'canceled')
                    ->update(['status' => 'canceled']);

                if ($customer->profile_image_url) {
                    $uploadImageId = $customer->profileImage->id;
                    deleteFile($uploadImageId);
                }

                $customer->delete();
                
                Mail::to($customer->email)->send(new CustomerDeleteMail($customer));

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
                    $customer = User::where('uuid', $request->id)->first();
                    if($customer->status == 'inactive'){
                        $status = 'active';
                    } else {
                        $status = 'inactive';
                    }
                    $customer->update(['status' => $status]);

                    DB::commit();
                    $response = [
                        'status'    => 'true',
                        'message'   => trans('cruds.customer.title_singular').' '.trans('messages.crud.status_update'),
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

    public function getStates(Request $request)
    {
        $states = State::where('country_id', $request->country)
                    ->orderBy('title')->get();

        $options = '<option value="">Select State</option>';
        foreach ($states as $state) {
            $selected = ($state->id == $request->state) ? 'selected' : '';
            $options .= "<option value='{$state->id}' {$selected}>{$state->title}</option>";
        }

        return response()->json(['options' => $options]);
    }

    public function getCities(Request $request)
    {
        $cities = City::where('state_id', $request->state)
                    ->orderBy('title')->get();

        $options = '<option value="">Select City</option>';
        foreach ($cities as $city) {
            $selected = ($city->id == $request->city) ? 'selected' : '';
            $options .= "<option value='{$city->id}' {$selected}>{$city->title}</option>";
        }

        return response()->json(['options' => $options]);
    }
}
