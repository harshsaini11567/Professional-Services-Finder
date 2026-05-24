<?php

namespace App\Domains\Admin\Plan\DataTables;

use App\Domains\Core\Plan\Models\Plan;
use Yajra\DataTables\Services\DataTable;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Illuminate\Support\Facades\Gate;

class PlanDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->editColumn('name', function ($plan) {
                return $plan->translation?->name ?? '-';
            })
            ->editColumn('price', fn($plan) => number_format($plan->price, 2) . ' ' . strtoupper($plan->currency))
            ->editColumn('is_active', function ($plan) {

            $statusLabel = $plan->is_active ? 'Active' : 'Inactive';

                $colors = [
                    'Active'   => 'success', // green
                    'Inactive' => 'danger',  // red
                ];

                $color = $colors[$statusLabel] ?? 'secondary';

                return '<span class="badge bg-' . $color . '" >' . $statusLabel . '</span>';
            })


            ->editColumn('created_at', fn($plan) => $plan->created_at->format(config('constant.date_format.date_time')))
            ->addColumn('action', function ($plan) {
                $actions = '';

                if (Gate::allows('plan_show')) {
                    $actions .= '<a href="javascript:void(0);" data-href="'.route('plans.show', $plan->id).'" class="btnViewPlan btn btn-outline-info btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Show"><i class="ri-eye-line"></i></a> ';
                }

                if (Gate::allows('plan_edit')) {
                    $actions .= '<a href="javascript:void(0);" data-href="'.route('plans.edit', $plan->id).'" class="btnEditPlan btn btn-outline-success btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Edit"><i class="ri-edit-2-line"></i></a> ';
                }

                return $actions;
            })
            ->filterColumn('is_active', function ($query, $keyword) {
                $keyword = strtolower($keyword);
                if (str_contains('active', $keyword)) {
                    $query->where('plans.is_active', 1);
                } elseif (str_contains('inactive', $keyword)) {
                    $query->where('plans.is_active', 0);
                }
            })

            ->rawColumns(['is_active','action']);
    }

    public function query(Plan $model): QueryBuilder
    {
        return $model->newQuery()
            ->leftJoin('plan_translations', function ($join) {
                $join->on('plans.id', '=', 'plan_translations.plan_id')
                    ->where('plan_translations.locale', app()->getLocale());
            })
            ->select(
                'plans.id',
                'plan_translations.name',
                'plans.price',
                'plans.currency',
                'plans.is_active',
                'plans.created_at'
            );
    }


    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('plan-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(6, 'desc')
            ->parameters([
                'responsive' => true,
                'language' => ['emptyTable' => 'No plans available'],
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

            Column::make('name')
                ->name('plan_translations.name') // fixes search
                ->title(trans('cruds.plan.fields.name')),

            Column::make('price')->title(trans('cruds.plan.fields.price')),
            Column::make('currency')->title(trans('cruds.plan.fields.currency')),
            Column::make('is_active')->title(trans('cruds.plan.fields.status')),
            Column::make('created_at')->title(trans('cruds.plan.fields.created_at')),

            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->width(120)
                ->addClass('text-center'),
        ];
    }

    protected function filename(): string
    {
        return 'plans_' . date('YmdHis');
    }

}
