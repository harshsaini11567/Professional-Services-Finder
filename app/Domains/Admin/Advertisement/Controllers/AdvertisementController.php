<?php

namespace App\Domains\Admin\Advertisement\Controllers;

use App\Domains\Admin\Advertisement\DataTables\AdvertisementDataTable;
use App\Domains\Core\Advertisement\Models\Advertisement;
use App\Domains\Admin\Advertisement\Requests\Advertisement\StoreRequest;
use App\Domains\Admin\Advertisement\Requests\Advertisement\UpdateRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class AdvertisementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(AdvertisementDataTable $dataTable)
    {
        abort_if(Gate::denies('advertisement_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            return $dataTable->render('Advertisement::advertisement.index');
        } catch (\Exception $e) {
            // dd($e);
            abort(500);
        }
    }

    public function create()
    {
        abort_if(Gate::denies('advertisement_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            
            $viewHTML = view('Advertisement::advertisement.create')->render();
            return response()->json(['success' => true, 'htmlView' => $viewHTML]);
        } catch (\Exception $e) {
            // dd($e);
            return response()->json(['success' => false,  'error' => trans('messages.error_message')], 400 );
        }
    }

    public function store(StoreRequest $request)
    {
        abort_if(Gate::denies('advertisement_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        DB::beginTransaction();
        try {
            $Advertisement = Advertisement::create([
                'uuid' => Str::uuid(),
                'status' => $request->status,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'web_link' => $request->web_link,
            ]);

            foreach ($request->translations as $locale => $translation) {
                $Advertisement->translations()->create([
                    'locale' => $locale,
                    'name'   => $translation['name'],
                ]);
            }

            if($request->hasFile('advertisement_image')){
                $uploadId = null;
                $actionType = 'save';
                uploadImage($Advertisement, $request->advertisement_image, 'advertisement/advertisement_image',"advertisement_image", 'original', $actionType, $uploadId);
            }
            
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => trans('messages.crud.add_record'),
            ], 200);
            
        } catch (\Exception $e) {
            DB::rollBack();
            // dd($e);
            return response()->json(['success' => false,  'error' => trans('messages.error_message')], 400 );
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        abort_if(Gate::denies('advertisement_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        if($request->ajax()) {
            try{
                $advertisement = Advertisement::where('uuid', $id)->firstOrFail();
                $viewHTML = view('Advertisement::advertisement.show', compact('advertisement'))->render();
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
        abort_if(Gate::denies('advertisement_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            $advertisement = Advertisement::where('uuid', $id)->first();
            
            $viewHTML = view('Advertisement::advertisement.edit', compact('advertisement'))->render();
            return response()->json(['success' => true, 'htmlView' => $viewHTML]);
        } catch (\Exception $e) {
            // dd($e);
            return response()->json(['success' => false,  'error' => trans('messages.error_message')], 400 );
        }
    }

    public function update(UpdateRequest $request, $id)
    {
        abort_if(Gate::denies('advertisement_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        DB::beginTransaction();
        try {
            $Advertisement = Advertisement::where('uuid', $id)->first();
            $Advertisement->update([
                'status' => $request->status,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'web_link' => $request->web_link,
            ]);
            foreach ($request->translations as $locale => $translationData) {
                $translation = $Advertisement->translations()
                ->where('locale', $locale)
                ->first();
                if($translation){
                    $translation->update([
                        'name' => $translationData['name'],
                    ]);
                }
                else{
                    $Advertisement->translations()->create([
                        'locale' => $locale,
                        'name'   => $translationData['name'],
                    ]);
                }
            }

            if($request->hasFile('advertisement_image')){
                $uploadId = null;
                $actionType = 'save';

                if($AdvertisementImageRecord = $Advertisement->AdvertisementImage){
                    $uploadId = $AdvertisementImageRecord->id;
                    $actionType = 'update';
                }
                uploadImage($Advertisement, $request->advertisement_image, 'advertisement/advertisement_image',"advertisement_image", 'original', $actionType, $uploadId);
            } else if($AdvertisementImageRecord = $Advertisement->AdvertisementImage){
                if($request->advertisement_image_check == 'true'){
                    deleteFile($AdvertisementImageRecord->id);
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
        abort_if(Gate::denies('advertisement_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            DB::beginTransaction();
            try {
                $Advertisement = Advertisement::where('uuid', $id)->with('translations')->firstOrFail();
                if($AdvertisementImageRecord = $Advertisement->AdvertisementImage){
                    deleteFile($AdvertisementImageRecord->id);
                }
                $Advertisement->delete();
                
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
}
