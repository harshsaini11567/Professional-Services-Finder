<?php

namespace App\Domains\Admin\ReportReason\DataTables;

use App\Domains\Core\ReportReason\Models\ReportUser;
use Yajra\DataTables\Services\DataTable;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;

class ReportUserDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->editColumn('created_at', function($record) {
                return $record->created_at->format(config('constant.date_format.date_time'));
            })
            ->editColumn('blocker.name', function ($record) {
                return ucwords($record->blocker?->name) ?? 'N/A';
            })
            ->editColumn('blocked.name', function ($record) {
                return ucwords($record->blocked?->name) ?? 'N/A';
            })
            ->addColumn('action', function ($record) {
                $actionHtml = '';
                // $user = auth()->user();

                if ($record) {
                    if (Gate::check('report_user_show')) {
                        $actionHtml .= '<a href="javascript:void(0);" data-href="' . route('report-users.show', $record->id) . '" class="btn btn-outline-info btn-sm btnViewReportUser" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Show"><i class="ri-eye-line"></i></a> ';
                    }
                }

                return $actionHtml;
            })
            ->setRowId('id')
            ->filterColumn('created_at', function ($query, $keyword) {
                $searchDateFormat = config('constant.search_date_format.date_time');
                $query->whereRaw("DATE_FORMAT(report_users.created_at,'$searchDateFormat') like ?", ["%$keyword%"]); //date_format when searching using date
            })
            ->filterColumn('translated_title', function ($query, $keyword) {
                $query->where('t.title', 'like', "%{$keyword}%");
            })
            ->rawColumns(['action']);
    }

    public function query(ReportUser $model): QueryBuilder
    {
        return $model->newQuery()->with(['blocker', 'blocked', 'reason']);
    }

    public function html(): HtmlBuilder
    {
        $orderByColumn = 3;   
        return $this->builder()
            ->setTableId('report_user-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy($orderByColumn,'desc') // Order by title_en by default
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
                    var columnCount = $("#report_user-table").find("th").length;
                    // Store state globally
                    $("#report_user-table").data("has_data", hasData);
                    $("#report_user-table").attr("data-has_data", hasData);
 
                    // If there are no records, disable Responsive child rows
                    if (!hasData) {
                       setTimeout(function(){
                                $("#report_user-table").find("th, td").css("display", "table-cell");
                                $("#report_user-table").find(".dt-empty").attr("colspan", columnCount);
                            }, 500);
                    }
 
                    $(window).on("resize", function () {
                        var hasData = $("#report_user-table").data("has_data");
 
                        if (!hasData) {
                            // Ensure all columns remain visible on resize if no data
                           setTimeout(function(){
                                $("#report_user-table").find("th, td").css("display", "table-cell");
                                $("#report_user-table").find(".dt-empty").attr("colspan", columnCount);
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
            Column::make('blocker.name')->title(trans('cruds.report_user.fields.blocked_by')),
            Column::make('blocked.name')->title(trans('cruds.report_user.fields.blocked_user')),
            Column::make('created_at')->title(trans('cruds.report_reason.fields.created_at')),
            Column::computed('action')->orderable(false)->exportable(false)->printable(false)->width(120)->addClass('text-center action-col'),
        ];
    }

    protected function filename(): string
    {
        return 'report_users' . date('YmdHis');
    }
}
