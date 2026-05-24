<?php

namespace App\Domains\Admin\Service\DataTables;

use App\Domains\Core\Service\Models\ServiceCategory;
use Yajra\DataTables\Services\DataTable;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;

class ServiceCategoryDataTable extends DataTable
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
            ->editColumn('is_featured', function ($record) {
                $isFeatured = $record->is_featured;
                $statusText = $isFeatured == 1 ? 'Featured' : '';
                if ($statusText) {
                    return "<span class=\"badge bg-warning\">{$statusText}</span>";
                }
                return '';
            })
            ->addColumn('action', function ($record) {
                $actionHtml = '';
                // $user = auth()->user();

                if ($record) {
                    if (Gate::check('service_category_show')) {
                        $actionHtml .= '<a href="javascript:void(0);" data-href="' . route('service-categories.show', $record->uuid) . '" class="btn btn-outline-info btn-sm btnViewServiceCategory" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Show"><i class="ri-eye-line"></i></a> ';
                    }
                
                    if (Gate::check('service_category_edit')) {
                        $actionHtml .= '<a href="javascript:void(0);" data-href="' . route('service-categories.edit', $record->uuid) . '" class="btn btn-outline-success btn-sm btnEditServiceCategory" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Edit"><i class="ri-edit-2-line"></i></a> ';
                    }
                    if (Gate::check('service_category_delete')) {
                        $actionHtml .= '<a href="javascript:void(0);" data-href="' . route('service-categories.destroy', $record->uuid) . '" class="btn btn-outline-danger btn-sm deleteServiceCategoryBtn" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Delete"><i class="ri-delete-bin-line"></i></a>';
                    }
                }

                return $actionHtml;
            })
            ->setRowId('id')
            ->filterColumn('created_at', function ($query, $keyword) {
                $searchDateFormat = config('constant.search_date_format.date_time');
                $query->whereRaw("DATE_FORMAT(service_categories.created_at,'$searchDateFormat') like ?", ["%$keyword%"]); //date_format when searching using date
            })
            ->filterColumn('translated_name', function ($query, $keyword) {
                $query->where('t.name', 'like', "%{$keyword}%");
            })
            ->rawColumns(['action', 'status', 'is_featured']);
    }

    public function query(ServiceCategory $model): QueryBuilder
    {
        return $model->newQuery()
        ->select('service_categories.*', 't.name as translated_name')
        ->join('service_category_translations as t', function ($j) {
            $j->on('t.service_category_id', '=', 'service_categories.id')
              ->where('t.locale', 'en');
        });
    }

    public function html(): HtmlBuilder
    {
        $orderByColumn = 1;   
        return $this->builder()
            ->setTableId('service_category-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy($orderByColumn,'asc') // Order by name_en by default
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
                    var columnCount = $("#service_category-table").find("th").length;
                    // Store state globally
                    $("#service_category-table").data("has_data", hasData);
                    $("#service_category-table").attr("data-has_data", hasData);
 
                    // If there are no records, disable Responsive child rows
                    if (!hasData) {
                       setTimeout(function(){
                                $("#service_category-table").find("th, td").css("display", "table-cell");
                                $("#service_category-table").find(".dt-empty").attr("colspan", columnCount);
                            }, 500);
                    }
 
                    $(window).on("resize", function () {
                        var hasData = $("#service_category-table").data("has_data");
 
                        if (!hasData) {
                            // Ensure all columns remain visible on resize if no data
                           setTimeout(function(){
                                $("#service_category-table").find("th, td").css("display", "table-cell");
                                $("#service_category-table").find(".dt-empty").attr("colspan", columnCount);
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
            Column::make('translated_name')->name('translated_name')->title(trans('cruds.service_category.fields.name')),
            Column::make('is_featured')->title(trans('cruds.service_category.fields.is_featured')),
            Column::make('status')->title(trans('cruds.service_category.fields.status')),
            Column::make('created_at')->title(trans('cruds.service_category.fields.created_at')),
            Column::computed('action')->orderable(false)->exportable(false)->printable(false)->width(120)->addClass('text-center action-col'),
        ];
    }

    protected function filename(): string
    {
        return 'service_categories' . date('YmdHis');
    }
}
