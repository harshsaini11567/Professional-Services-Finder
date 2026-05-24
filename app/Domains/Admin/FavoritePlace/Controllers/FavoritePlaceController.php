<?php

namespace App\Domains\Admin\FavoritePlace\Controllers;

use App\Domains\Admin\FavoritePlace\DataTables\FavoritePlaceDataTable;
use App\Domains\Core\FavoritePlace\Models\FavoritePlace;
use App\Domains\Admin\FavoritePlace\Requests\StoreRequest;
use App\Domains\Admin\FavoritePlace\Requests\UpdateRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class FavoritePlaceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(FavoritePlaceDataTable $dataTable)
    {
        abort_if(Gate::denies('favorite_place_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            return $dataTable->render('FavoritePlace::index');
        } catch (\Exception $e) {
            // dd($e);
            abort(500);
        }
    }

    public function create()
    {
        abort_if(Gate::denies('favorite_place_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            $viewHTML = view('FavoritePlace::create')->render();
            return response()->json(['success' => true, 'htmlView' => $viewHTML]);
        } catch (\Exception $e) {
            // dd($e);
            return response()->json(['success' => false,  'error' => trans('messages.error_message')], 400 );
        }
    }

    public function store(StoreRequest $request) 
    {
        abort_if(Gate::denies('favorite_place_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        DB::beginTransaction();
        try {
            // $input = $request->only('name');
            $favoritePlace = FavoritePlace::create([
                'uuid' => Str::uuid(),
            ]);

            foreach ($request->translations as $locale => $translation) {
                $favoritePlace->translations()->create([
                    'locale' => $locale,
                    'name'   => $translation['name'],
                ]);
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
        abort_if(Gate::denies('favorite_place_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        if($request->ajax()) {
            try{
                $favoritePlace = FavoritePlace::where('uuid', $id)->with('translations')->firstOrFail();
                $viewHTML = view('FavoritePlace::show', compact('favoritePlace'))->render();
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
        abort_if(Gate::denies('favorite_place_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            $favoritePlace = FavoritePlace::where('uuid', $id)->with('translations')->first();
            $viewHTML = view('FavoritePlace::edit', compact('favoritePlace'))->render();
            return response()->json(['success' => true, 'htmlView' => $viewHTML]);
        } catch (\Exception $e) {
            // dd($e);
            return response()->json(['success' => false,  'error' => trans('messages.error_message')], 400 );
        }
    }

    public function update(UpdateRequest $request, FavoritePlace $favoritePlace)
    {
        abort_if(Gate::denies('favorite_place_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        DB::beginTransaction();
        try {
            foreach ($request->translations as $locale => $translationData) {
                $translation = $favoritePlace->translations()
                ->where('locale', $locale)
                ->first();
                if($translation){
                    $translation->update([
                        'name' => $translationData['name'],
                    ]);
                }
                else{
                    $favoritePlace->translations()->create([
                        'locale' => $locale,
                        'name'   => $translationData['name'],
                    ]);
                }
            }
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => trans('messages.crud.update_record'),
            ], 200);
            
        } catch (\Exception $e) {
            DB::rollBack();
            // dd($e);
            return response()->json(['success' => false,  'error' => trans('messages.error_message')], 400 );
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        abort_if(Gate::denies('favorite_place_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            DB::beginTransaction();
            try {
                $favoritePlace = FavoritePlace::where('uuid', $id)->with('translations')->firstOrFail();
                if ($favoritePlace->users()->exists()) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'error' => trans('messages.crud.cannot_delete_attached'),
                    ], 422);
                }
                $favoritePlace->delete();
                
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
}
