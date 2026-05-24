<?php

namespace App\Domains\Admin\ReportReason\Controllers;

use App\Domains\Admin\ReportReason\DataTables\ReportReasonDataTable;
use App\Domains\Core\ReportReason\Models\ReportReason;
use App\Domains\Admin\ReportReason\Requests\ReportReason\StoreRequest;
use App\Domains\Admin\ReportReason\Requests\ReportReason\UpdateRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class ReportReasonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(ReportReasonDataTable $dataTable)
    {
        abort_if(Gate::denies('report_reason_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            return $dataTable->render('ReportReason::report_reason.index');
        } catch (\Exception $e) {
            // dd($e);
            abort(500);
        }
    }

    public function create()
    {
        abort_if(Gate::denies('report_reason_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            
            $viewHTML = view('ReportReason::report_reason.create')->render();
            return response()->json(['success' => true, 'htmlView' => $viewHTML]);
        } catch (\Exception $e) {
            // dd($e);
            return response()->json(['success' => false,  'error' => trans('messages.error_message')], 400 );
        }
    }

    public function store(StoreRequest $request)
    {
        abort_if(Gate::denies('report_reason_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        DB::beginTransaction();
        try {
            $reportReason = ReportReason::create([
                'uuid' => Str::uuid(),
            ]);

            foreach ($request->translations as $locale => $translation) {
                $reportReason->translations()->create([
                    'locale' => $locale,
                    'title'   => $translation['title'],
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
        abort_if(Gate::denies('report_reason_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        if($request->ajax()) {
            try{
                $reportReason = ReportReason::where('uuid', $id)->firstOrFail();
                $viewHTML = view('ReportReason::report_reason.show', compact('reportReason'))->render();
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
        abort_if(Gate::denies('report_reason_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            $reportReason = ReportReason::where('uuid', $id)->first();
            
            $viewHTML = view('ReportReason::report_reason.edit', compact('reportReason'))->render();
            return response()->json(['success' => true, 'htmlView' => $viewHTML]);
        } catch (\Exception $e) {
            // dd($e);
            return response()->json(['success' => false,  'error' => trans('messages.error_message')], 400 );
        }
    }

    public function update(UpdateRequest $request, $id)
    {
        abort_if(Gate::denies('report_reason_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        DB::beginTransaction();
        try {
            $reportReason = ReportReason::where('uuid', $id)->first();
            $reportReason->update([
                'status' => $request->status
            ]);
            foreach ($request->translations as $locale => $translationData) {
                $translation = $reportReason->translations()
                ->where('locale', $locale)
                ->first();
                if($translation){
                    $translation->update([
                        'title' => $translationData['title'],
                    ]);
                }
                else{
                    $reportReason->translations()->create([
                        'locale' => $locale,
                        'title'   => $translationData['title'],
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
            return response()->json(['success' => false,  'error' => trans('messages.error_message')], 400 );
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        abort_if(Gate::denies('report_reason_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            DB::beginTransaction();
            try {
                $reportReason = ReportReason::where('uuid', $id)->with('translations')->firstOrFail();
                $reportReason->delete();
                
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
