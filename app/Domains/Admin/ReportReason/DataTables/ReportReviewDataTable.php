<?php

namespace App\Domains\Admin\ReportReason\DataTables;

use App\Domains\Core\User\Models\Review;
use Yajra\DataTables\Services\DataTable;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;

class ReportReviewDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->editColumn('created_at', function($record) {
                return $record->created_at->format(config('constant.date_format.date_time'));
            })
            ->editColumn('reviewer.name', function ($record) {
                return $record->reviewer ? ucwords($record->reviewer->name) : 'N/A';
            })
            ->editColumn('reviewed.name', function ($record) {
                return $record->reviewed ? ucwords($record->reviewed->name) : 'N/A';
            })
            // ->editColumn('rating', function ($record) {
            //     return $row->review ?? 'N/A';
            // })
            ->editColumn('rating', function($record){
                $html = '<div class="td_star">';
                for($a=1; $a<=5; $a++) {
                    $html .= '<i class="ri-star-'.($record->rating < $a ? 'line' : 'fill').' rating-star yellow-star"></i>';
                }
                $html .= '</div>';
                return $html;
            })
            ->editColumn('is_reported', function($record){
                $buttonsHtml = '
                    <div class="d-flex gap-1">
                        <button type="button" class="btn btn-sm btn-outline-success btn-delete-report" 
                            data-id="' . $record->id . '" 
                            data-href="' . route('report-reviews.destroy', $record->uuid) . '" 
                            data-bs-toggle="tooltip" 
                            data-bs-title="Accept Request(Delete Review)">
                            <i class="ri-check-line"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-danger btn-decline-report" 
                            data-id="' . $record->id . '" 
                            data-href="' . route('report-reviews.update', $record->uuid) . '" 
                            data-bs-toggle="tooltip" 
                            data-bs-title="Reject Request">
                            <i class="ri-close-line"></i>
                        </button>
                    </div>';
                return $buttonsHtml;
            })
            ->addColumn('action', function ($record) {
                $actionHtml = '';

                if ($record) {
                    if (Gate::check('report_review_show')) {
                        $actionHtml .= '<a href="javascript:void(0);" data-href="' . route('report-reviews.show', $record->id) . '" class="btn btn-outline-info btn-sm btnViewReportReview" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Show"><i class="ri-eye-line"></i></a> ';
                    }
                }

                return $actionHtml;
            })
            ->setRowId('id')
            ->filterColumn('created_at', function ($query, $keyword) {
                $searchDateFormat = config('constant.search_date_format.date_time');
                $query->whereRaw("DATE_FORMAT(report_reviews.created_at,'$searchDateFormat') like ?", ["%$keyword%"]); //date_format when searching using date
            })
            ->filterColumn('translated_title', function ($query, $keyword) {
                $query->where('t.title', 'like', "%{$keyword}%");
            })
            ->rawColumns(['action','is_reported' ,'rating']);
    }

    public function query(Review $model): QueryBuilder
    {
        // return $model->newQuery()->where('is_reported', 1)->with(['reviewer', 'reviewed']);
        return $model->newQuery()
        ->where('is_reported', 1)
        ->whereHas('reviewer', function ($q) {
            $q->whereNull('deleted_at');
        })
        ->whereHas('reviewed', function ($q) {
            $q->whereNull('deleted_at');
        })
        ->with(['reviewer', 'reviewed']);
    }

    public function html(): HtmlBuilder
    {
        $orderByColumn = 5;   
        return $this->builder()
            ->setTableId('report_review-table')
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
                    var columnCount = $("#report_review-table").find("th").length;
                    // Store state globally
                    $("#report_review-table").data("has_data", hasData);
                    $("#report_review-table").attr("data-has_data", hasData);
 
                    // If there are no records, disable Responsive child rows
                    if (!hasData) {
                       setTimeout(function(){
                                $("#report_review-table").find("th, td").css("display", "table-cell");
                                $("#report_review-table").find(".dt-empty").attr("colspan", columnCount);
                            }, 500);
                    }
 
                    $(window).on("resize", function () {
                        var hasData = $("#report_review-table").data("has_data");
 
                        if (!hasData) {
                            // Ensure all columns remain visible on resize if no data
                           setTimeout(function(){
                                $("#report_review-table").find("th, td").css("display", "table-cell");
                                $("#report_review-table").find(".dt-empty").attr("colspan", columnCount);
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
            Column::make('reviewer.name')->title(trans('cruds.report_review.fields.reviewer')),
            Column::make('reviewed.name')->title(trans('cruds.report_review.fields.reviewed')),
            Column::make('rating')->title(trans('cruds.report_review.fields.rating')),
            Column::make('is_reported')->title(trans('cruds.report_review.fields.status')),
            Column::make('created_at')->title(trans('cruds.report_reason.fields.created_at')),
            Column::computed('action')->orderable(false)->exportable(false)->printable(false)->width(120)->addClass('text-center action-col'),
        ];
    }

    protected function filename(): string
    {
        return 'report_reviews' . date('YmdHis');
    }
}
