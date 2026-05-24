<?php

namespace App\Domains\Admin\ContactUs\DataTables;

use App\Domains\Core\ContactUs\Models\ContactUs;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Illuminate\Support\Facades\Gate;

class ContactUsDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()

            ->editColumn('first_name', fn($q) => ucwords($q->first_name))
            ->editColumn('last_name', fn($q) => ucwords($q->last_name) ?? '-')

            ->editColumn('created_at', function ($q) {
                return $q->created_at->format(config('constant.date_format.date_time'));
            })

            ->addColumn('action', function ($q) {

                $actions = '';

                if (Gate::allows('contact_us_show')) {
                    $actions .= '<a href="javascript:void(0);" 
                        data-href="' . route('contact-us.show', $q->id) . '" 
                        class="btnViewContactUs btn btn-outline-info btn-sm"
                        data-bs-toggle="tooltip"
                        data-bs-title="Show">
                        <i class="ri-eye-line"></i>
                    </a>';
                }

                return $actions;
            })

            ->rawColumns(['action']);
    }

    public function query(ContactUs $model): QueryBuilder
    {
        return $model->newQuery()
            ->select(
                'id',
                'first_name',
                'last_name',
                'email',
                'contact_number',
                // 'message',
                'created_at'
            );
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('contact-us-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(5, 'desc')
            ->parameters([
                'responsive' => true,
                'pagingType' => 'simple_numbers',
                'language' => [
                    'emptyTable' => 'No contact requests available'
                ],
            ]);
    }

    public function getColumns(): array
    {
        return [

            Column::make('DT_RowIndex')
                ->title('#')
                ->orderable(false)
                ->searchable(false),

            Column::make('first_name')->title(trans('cruds.contact_us.fields.first_name')),

            Column::make('last_name')->title(trans('cruds.contact_us.fields.last_name')),

            Column::make('email')->title(trans('cruds.contact_us.fields.email')),

            Column::make('contact_number')->title(trans('cruds.contact_us.fields.contact_number')),

            // Column::make('message')->title(trans('cruds.contact_us.fields.message')),

            Column::make('created_at')->title(trans('cruds.contact_us.fields.created_at')),

            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->orderable(false)
                ->searchable(false)
                ->addClass('text-center'),
        ];
    }

    protected function filename(): string
    {
        return 'contact_us_' . date('YmdHis');
    }
}