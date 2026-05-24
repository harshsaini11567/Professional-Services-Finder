<?php

namespace App\Domains\Admin\Advertisement\DataTables;

use App\Domains\Core\Advertisement\Models\Advertisement;
use Yajra\DataTables\Services\DataTable;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;

class AdvertisementDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->editColumn('created_at', function($record) {
                return $record->created_at->format(config('constant.date_format.date_time'));
            })
             ->editColumn('translated_name', function ($record) {
                $trans = ucwords($record->translated_name);
                return $trans;
            })
            ->editColumn('status', function ($record) {
                $status = $record->status;
                $statusText = $status ? config('constant.status.' . $status, '') : '';
                if ($statusText) {
                    $colorClass = match ($status) {
                        'active' => 'badge bg-success',
                        'inactive' => 'badge bg-danger',
                        default => 'badge bg-secondary',
                    };
                    return "<span class=\"{$colorClass}\">{$statusText}</span>";
                }
                return '-';
            })
            ->addColumn('action', function ($record) {
                $actionHtml = '';
                // $user = auth()->user();

                if ($record) {
                    if (Gate::check('advertisement_show')) {
                        $actionHtml .= '<a href="javascript:void(0);" data-href="' . route('advertisements.show', $record->uuid) . '" class="btn btn-outline-info btn-sm btnViewAdvertisement" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Show"><i class="ri-eye-line"></i></a> ';
                    }
                
                    if (Gate::check('advertisement_edit')) {
                        $actionHtml .= '<a href="javascript:void(0);" data-href="' . route('advertisements.edit', $record->uuid) . '" class="btn btn-outline-success btn-sm btnEditAdvertisement" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Edit"><i class="ri-edit-2-line"></i></a> ';
                    }
                    if (Gate::check('advertisement_delete')) {
                        $actionHtml .= '<a href="javascript:void(0);" data-href="' . route('advertisements.destroy', $record->uuid) . '" class="btn btn-outline-danger btn-sm deleteAdvertisementBtn" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Delete"><i class="ri-delete-bin-line"></i></a>';
                    }
                }

                return $actionHtml;
            })
            ->setRowId('id')
            ->filterColumn('created_at', function ($query, $keyword) {
                $searchDateFormat = config('constant.search_date_format.date_time');
                $query->whereRaw("DATE_FORMAT(advertisements.created_at,'$searchDateFormat') like ?", ["%$keyword%"]); //date_format when searching using date
            })
            ->filterColumn('translated_name', function ($query, $keyword) {
                $query->where('t.name', 'like', "%{$keyword}%");
            })
            ->rawColumns(['action', 'status']);
    }

    public function query(Advertisement $model): QueryBuilder
    {
        return $model->newQuery()
        ->select('advertisements.*', 't.name as translated_name')
        ->join('advertisement_translations as t', function ($j) {
            $j->on('t.advertisement_id', '=', 'advertisements.id')
              ->where('t.locale', 'en');
        });
    }

    public function html(): HtmlBuilder
    {
        $orderByColumn = 3;   
        return $this->builder()
            ->setTableId('advertisement-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy($orderByColumn,'desc') // Order by name_en by default
            ->selectStyleSingle()
            ->lengthMenu([ 
                    [10, 25, 50, 100, /*-1*/],
                    [10, 25, 50, 100, /*'All'*/]
                ])
            ->parameters([
                // 'pageLength' => $pagination['pageLength'],
                'responsive' => true, // keep responsive enabled
                'pagingType' => 'simple_numbers',
                'language' => [
                    'emptyTable' => 'No records available',
                ],
                'drawCallback' => 'function(settings) {
                    var api = this.api();
                    var data = api.rows({ page: "current" }).data();
 
                    var hasData = data.length > 0;
                    var columnCount = $("#advertisement-table").find("th").length;
                    // Store state globally
                    $("#advertisement-table").data("has_data", hasData);
                    $("#advertisement-table").attr("data-has_data", hasData);
 
                    // If there are no records, disable Responsive child rows
                    if (!hasData) {
                       setTimeout(function(){
                                $("#advertisement-table").find("th, td").css("display", "table-cell");
                                $("#advertisement-table").find(".dt-empty").attr("colspan", columnCount);
                            }, 500);
                    }
 
                    $(window).on("resize", function () {
                        var hasData = $("#advertisement-table").data("has_data");
 
                        if (!hasData) {
                            // Ensure all columns remain visible on resize if no data
                           setTimeout(function(){
                                $("#advertisement-table").find("th, td").css("display", "table-cell");
                                $("#advertisement-table").find(".dt-empty").attr("colspan", columnCount);
                            }, 500);
                        }
                    });
 
                    var rows = data.length;
                    var pageLength = api.page.len();
                    var recordsTotal = api.page.info().recordsTotal;
                    if (recordsTotal > pageLength) {
                        $(this).closest(".dt-container").find(".dt-paging.paging_simple_numbers").show();
                    } else {
                        $(this).closest(".dt-container").find(".dt-paging.paging_simple_numbers").hide();
                    }
                }'
            ]);
    }

    public function getColumns(): array
    {
        return [
            Column::make('DT_RowIndex')->title(trans('global.sno'))->orderable(false)->searchable(false)->width(30)->addClass('dt-sno'),
            Column::make('translated_name')->name('translated_name')->title(trans('cruds.advertisement.fields.name')),
            Column::make('status')->title(trans('cruds.advertisement.fields.status')),
            Column::make('created_at')->title(trans('cruds.advertisement.fields.created_at')),
            Column::computed('action')->orderable(false)->exportable(false)->printable(false)->width(120)->addClass('text-center action-col'),
        ];
    }

    protected function filename(): string
    {
        return 'advertisements' . date('YmdHis');
    }
}
