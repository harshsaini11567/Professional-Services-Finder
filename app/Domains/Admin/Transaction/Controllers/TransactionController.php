<?php

namespace App\Domains\Admin\Transaction\Controllers;

use App\Domains\Admin\Transaction\DataTables\TransactionDataTable;
use App\Domains\Core\Subscription\Models\Transaction;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

use Illuminate\Support\Facades\Gate;

class TransactionController extends Controller
{
    public function index(TransactionDataTable $dataTable)
    {
        abort_if(Gate::denies('transaction_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            return $dataTable->render('Transaction::index');
        } catch (\Exception $e) {
            // dd($e);
            abort(500);
        }
    }

    public function show(Request $request, $id)
    {
        abort_if(Gate::denies('transaction_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        try {
            $transaction = Transaction::with('user', 'subscription','subscription.plan.translation')->findOrFail($id);

            $viewHTML = view('Transaction::show', compact('transaction'))->render();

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
