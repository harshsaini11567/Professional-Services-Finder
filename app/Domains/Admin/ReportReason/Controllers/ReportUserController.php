<?php

namespace App\Domains\Admin\ReportReason\Controllers;

use App\Domains\Admin\ReportReason\DataTables\ReportUserDataTable;
use App\Domains\Core\ReportReason\Models\ReportUser;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

use Illuminate\Support\Facades\Gate;


class ReportUserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(ReportUserDataTable $dataTable)
    {
        abort_if(Gate::denies('report_user_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            return $dataTable->render('ReportReason::report_user.index');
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
        abort_if(Gate::denies('report_user_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        if($request->ajax()) {
            try{
                $reportUser = ReportUser::with(['reason.translation', 'blocker', 'blocked'])->where('id', $id)->firstOrFail();
                $viewHTML = view('ReportReason::report_user.show', compact('reportUser'))->render();
                return response()->json(array('success' => true, 'htmlView'=>$viewHTML));
            }
            catch (\Exception $e) {
                // dd($e);
                return response()->json(['success' => false,  'error' => trans('messages.error_message')], 400 );
            }
        }
        return response()->json(['success' => false,  'error' => trans('messages.error_message')], 400 );
    }
}
