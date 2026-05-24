<?php

namespace App\Domains\Admin\ReportReason\Controllers;

use App\Domains\Admin\ReportReason\DataTables\ReportReviewDataTable;
use App\Domains\Core\User\Models\Review;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;


class ReportReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(ReportReviewDataTable $dataTable)
    {
        abort_if(Gate::denies('report_review_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            return $dataTable->render('ReportReview::report_review.index');
        } catch (\Exception $e) {
            // dd($e);
            abort(500);
        }
    }

   
    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        abort_if(Gate::denies('report_review_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        if($request->ajax()) {
            try{
                $reportReview = Review::with(['reviewer', 'reviewed'])->where('id', $id)->firstOrFail();
                $viewHTML = view('ReportReason::report_review.show', compact('reportReview'))->render();
                return response()->json(array('success' => true, 'htmlView'=>$viewHTML));
            }
            catch (\Exception $e) {
                // dd($e);
                return response()->json(['success' => false,  'error' => trans('messages.error_message')], 400 );
            }
        }
        return response()->json(['success' => false,  'error' => trans('messages.error_message')], 400 );
    }
    // (when we click on wrong) 
    public function update($id)
    {
        abort_if(Gate::denies('report_review_status'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        DB::beginTransaction();
        try {
            $ReportReview = Review::where('uuid', $id)->firstOrFail();
            $ReportReview->update([
                'is_reported' => 0
            ]);
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => trans('messages.crud.restore_review'),
            ], 200);
            
        } catch (\Exception $e) {
            DB::rollBack();
            // dd($e);
            return response()->json(['success' => false,  'error' => trans('messages.error_message')], 400 );
        }
    }
    // (when we click on right)
    public function destroy(Request $request, $id)
    {
        abort_if(Gate::denies('report_review_status'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            DB::beginTransaction();
            try {
                $reportReason = Review::where('uuid', $id)->firstOrFail();
                $reportReason->delete();
                
                DB::commit();
                $response = [
                    'success'    => true,
                    'message'    => trans('messages.crud.delete_review'),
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
