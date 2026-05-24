<?php

namespace App\Domains\Admin\Transaction\DataTables;

use App\Domains\Core\Subscription\Models\Transaction;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Illuminate\Support\Facades\Gate;

class TransactionDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->editColumn('user_name', fn($trx) => ucwords($trx->user_name) ?? '-')
            ->editColumn('plan_name', fn($trx) => $trx->plan_name ?? '-')
            ->editColumn('amount', fn($trx) => number_format($trx->amount, 2) . ' ' . strtoupper($trx->currency))
            ->editColumn('payment_status', function ($trx) {
                $statusColors = [
                    'pending'   => 'warning',
                    'paid'      => 'success',
                    'failed'    => 'danger',
                ];
                $color = $statusColors[$trx->payment_status] ?? 'secondary';
                return '<span class="badge bg-' . $color . '">' . ucfirst($trx->payment_status) . '</span>';
            })
            ->editColumn('payment_method', fn($trx) => ucfirst($trx->payment_method))
            ->editColumn('created_at', fn($trx) => $trx->created_at->format(config('constant.date_format.date_time')))
            ->addColumn('action', function ($trx) {
                $actions = '';
                if (Gate::allows('transaction_show')) {
                    $actions .= '<a href="javascript:void(0);" data-href="' . route('transactions.show', $trx->id) . '" class="btnViewTransaction btn btn-outline-info btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Show"><i class="ri-eye-line"></i></a>';
                }
                return $actions;
            })
            ->filterColumn('user_name', function ($query, $keyword) {
                $query->whereRaw("LOWER(users.name) like ?", ["%" . strtolower($keyword) . "%"]);
            })
            ->filterColumn('plan_name', function ($query, $keyword) {
                $query->whereRaw("LOWER(plan_translations.name) like ?", ["%" . strtolower($keyword) . "%"]);
            })
            ->rawColumns(['payment_status', 'action']);
    }

    public function query(Transaction $model): QueryBuilder
    {
        return $model->newQuery()
            ->join('users', 'transactions.user_id', '=', 'users.id')
            ->join('user_subscriptions', 'transactions.subscription_id', '=', 'user_subscriptions.id')
            ->join('plans', 'user_subscriptions.plan_id', '=', 'plans.id')
            ->leftJoin('plan_translations', function ($join) {
                $join->on('plans.id', '=', 'plan_translations.plan_id')
                    ->where('plan_translations.locale', app()->getLocale());
            })
            ->whereNull('users.deleted_at') 
            ->select(
                'transactions.id',
                'users.name as user_name',
                'plan_translations.name as plan_name',
                'transactions.amount',
                'transactions.currency',
                'transactions.payment_status',
                'transactions.payment_method',
                'transactions.created_at'
            );
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('transaction-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(6, 'desc')
            ->parameters([
                'responsive' => true,
                'language' => ['emptyTable' => 'No transactions available'],
                'pagingType' => 'simple_numbers',
            ]);
    }

    public function getColumns(): array
    {
        return [
            Column::make('DT_RowIndex')
                ->title(trans('global.sno'))
                ->orderable(false)
                ->searchable(false)
                ->width(30)
                ->addClass('dt-sno'),

            Column::make('user_name')->title(trans('cruds.transaction.fields.user')),
            Column::make('plan_name')->title(trans('cruds.transaction.fields.plan')),
            Column::make('amount')->title(trans('cruds.transaction.fields.amount')),
            Column::make('payment_status')->title(trans('cruds.transaction.fields.payment_status')),
            Column::make('payment_method')->title(trans('cruds.transaction.fields.payment_method')),
            Column::make('created_at')->title(trans('cruds.transaction.fields.created_at')),

            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->width(120)
                ->addClass('text-center'),
        ];
    }

    protected function filename(): string
    {
        return 'transactions_' . date('YmdHis');
    }
}
