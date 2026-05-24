<?php

namespace App\Domains\Admin\Service\Controllers;

use App\Domains\Admin\Service\DataTables\ServiceCategoryDataTable;
use App\Domains\Core\Service\Models\ServiceCategory;
use App\Domains\Admin\Service\Requests\ServiceCategory\StoreRequest;
use App\Domains\Admin\Service\Requests\ServiceCategory\UpdateRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class ServiceCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(ServiceCategoryDataTable $dataTable)
    {
        abort_if(Gate::denies('service_category_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            return $dataTable->render('Service::service_category.index');
        } catch (\Exception $e) {
            // dd($e);
            abort(500);
        }
    }

    public function create()
    {
        abort_if(Gate::denies('service_category_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            
            $viewHTML = view('Service::service_category.create')->render();
            return response()->json(['success' => true, 'htmlView' => $viewHTML]);
        } catch (\Exception $e) {
            // dd($e);
            return response()->json(['success' => false,  'error' => trans('messages.error_message')], 400 );
        }
    }

    public function store(StoreRequest $request)
    {
        abort_if(Gate::denies('service_category_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        DB::beginTransaction();
        try {
            if($request->has('is_featured') && $request->is_featured == 'on'){
                $isFeatured = 1;
            } else {
                $isFeatured = 0;
            }

            // check featured category min amx
            [$status, $message] = $this->checkMinMaxFeaturedCategory($isFeatured);
            if(!$status){
                return response()->json(['success' => false,  'error' => $message], 400 );
            }

            $serviceCategory = ServiceCategory::create([
                'status' => $request->status,
                'is_featured' => $isFeatured
            ]);                


            foreach ($request->translations as $locale => $translation) {
                $serviceCategory->translations()->create([
                    'locale' => $locale,
                    'name'   => $translation['name'],
                ]);
            }

            if($request->hasFile('service_category_image')){
                $uploadId = null;
                $actionType = 'save';
                uploadImage($serviceCategory, $request->service_category_image, 'service_category/service_category_image',"service_category_image", 'original', $actionType, $uploadId);
            }
            
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => trans('messages.crud.add_record'),
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false,  'error' => trans('messages.error_message')], 400 );
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        abort_if(Gate::denies('service_category_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        if($request->ajax()) {
            try{
                $serviceCategory = ServiceCategory::where('uuid', $id)->firstOrFail();
                $viewHTML = view('Service::service_category.show', compact('serviceCategory'))->render();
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
        abort_if(Gate::denies('service_category_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            $serviceCategory = ServiceCategory::where('uuid', $id)->first();
            
            $viewHTML = view('Service::service_category.edit', compact('serviceCategory'))->render();
            return response()->json(['success' => true, 'htmlView' => $viewHTML]);
        } catch (\Exception $e) {
            return response()->json(['success' => false,  'error' => trans('messages.error_message')], 400 );
        }
    }

    public function update(UpdateRequest $request, $id)
    {
        abort_if(Gate::denies('service_category_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        DB::beginTransaction();
        try {
            if($request->has('is_featured') && $request->is_featured == 'on'){
                $isFeatured = 1;
            } else {
                $isFeatured = 0;
            }

            // check featured category min amx
            [$status, $message] = $this->checkMinMaxFeaturedCategory($isFeatured);
            if(!$status){
                return response()->json(['success' => false,  'error' => $message], 400 );
            }


            $serviceCategory = ServiceCategory::where('uuid', $id)->first();
       
            $serviceCategory->update([
                'status' => $request->status,
                'is_featured' => $isFeatured
            ]);
            foreach ($request->translations as $locale => $translationData) {
                $translation = $serviceCategory->translations()
                ->where('locale', $locale)
                ->first();
                if($translation){
                    $translation->update([
                        'name' => $translationData['name'],
                    ]);
                }
                else{
                    $serviceCategory->translations()->create([
                        'locale' => $locale,
                        'name'   => $translationData['name'],
                    ]);
                }
            }

            if($request->hasFile('service_category_image')){
                $uploadId = null;
                $actionType = 'save';

                if($serviceCategoryImageRecord = $serviceCategory->serviceCategoryImage){
                    $uploadId = $serviceCategoryImageRecord->id;
                    $actionType = 'update';
                }
                uploadImage($serviceCategory, $request->service_category_image, 'service_category/service_category_image',"service_category_image", 'original', $actionType, $uploadId);
            } else if($serviceCategoryImageRecord = $serviceCategory->serviceCategoryImage){
                if($request->service_image_check == 'true'){
                    deleteFile($serviceCategoryImageRecord->id);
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
        abort_if(Gate::denies('service_category_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            DB::beginTransaction();
            try {
                $serviceCategory = ServiceCategory::where('uuid', $id)->with('translations')->firstOrFail();

                if ($serviceCategory->users()->exists()) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'error' => trans('messages.crud.cannot_delete_attached'),
                    ], 422);
                }

                if($serviceCategoryImageRecord = $serviceCategory->serviceCategoryImage){
                    deleteFile($serviceCategoryImageRecord->id);
                }
                $serviceCategory->delete();
                
                DB::commit();
                $response = [
                    'success'    => true,
                    'message'    => trans('messages.crud.delete_record'),
                ];
                return response()->json($response);
            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json(['success' => false,  'error' => trans('messages.error_message')], 400 );
            }
        }
        return response()->json(['success' => false,  'error' => trans('messages.error_message')], 400 );
    }


    private function checkMinMaxFeaturedCategory($isFeatured){
        $featuredCategoryCount = ServiceCategory::where('is_featured', 1)->count();

        $min = config('constant.min_featured');
        $max = config('constant.max_featured');

        if($isFeatured == 1){
            if($featuredCategoryCount >= $max){
                return [false, trans('validation.featured_category_max', ['max' => $max])];
            }
            return [true, null];
        }            
        if($featuredCategoryCount <= $min){
            return [false, trans('validation.featured_category_min', ['min' => $min])];
        }
        return [true, null];
    }
}
