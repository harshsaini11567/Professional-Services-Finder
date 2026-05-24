<?php

namespace App\Domains\Admin\Scrapped\DataTables;

use App\Domains\Core\Scrapped\Models\Scrapped;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;

class ScrappedDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     */

    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query->orderBy('name', 'asc')))
            ->addIndexColumn()

            ->editColumn('created_at', function($record) {
                return $record->created_at->format(config('constant.date_format.date_time'));
            })
            ->editColumn('name', function ($record) {
                $trans = ucwords($record->name);
                return $trans;
            })
            ->editColumn('email', function ($record) {
                $trans = $record->email;
                return $trans;
            })
            ->editColumn('city', function ($record) {
                $trans = $record->city;
                return $trans;
            })

            ->editColumn('category', function ($record) {
                $trans = $record->category?->translation?->name ?? 'N/A';
                return $trans;
            })
            ->editColumn('user_type', function ($record) {
                $user_type = $record->user_type;
                $label = ucfirst($user_type);
                $colors = [
                    'professional'   => 'primary', 
                    'customer'=> 'success',
                ];
                $color = $colors[$user_type] ?? 'secondary';
                return '<span class="badge bg-' . $color . '">' . $label . '</span>';
            })
            ->editColumn('status', function ($record) {
                $status = $record->status;
                $label = ucfirst($status);
                $colors = [
                    'pending'   => 'warning', 
                    'registered'=> 'success',
                ];
                $color = $colors[$status] ?? 'secondary';
                return '<span class="badge bg-' . $color . '">' . $label . '</span>';
            })
            ->addColumn('action', function($record){
                $actionHtml = '';
                if (Gate::check('scrapped_show')) {
                    $actionHtml .= '<a href="javascript:void(0);" data-href="'.route('scrappeds.show',$record->uuid).'" class="btn btn-outline-info btn-sm btnShowScrapped" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Show"> <i class="ri-eye-line"></i> </a>';
                }
                
                if (Gate::check('scrapped_delete')) {
                    $actionHtml .= '<a href="javascript:void(0);" class="btn btn-outline-danger btn-sm deleteScrappedBtn" data-href="'.route('scrappeds.destroy', $record->uuid).'" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Delete"><i class="ri-delete-bin-line"></i></a>';
                }

                if (Gate::check('scrapped_send')) {
                    $actionHtml .= '<a href="javascript:void(0);" class="btn btn-outline-primary btn-sm sendScrappedBtn" data-href="'.route('scrappeds.send', $record->uuid).'" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Resend"><i class="ri-arrow-right-line"></i></a>';
                }
                return $actionHtml;
            })
            ->setRowId('id')
            ->filterColumn('created_at', function ($query, $keyword) {
                $searchDateFormat = config('constant.search_date_format.date_time');
                $query->whereRaw("DATE_FORMAT(scrappeds.created_at,'$searchDateFormat') like ?", ["%$keyword%"]); //date_format when searching using date
            })
            ->rawColumns(['action','status','user_type']);
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(Scrapped $model): QueryBuilder
    {         
        return $model->newQuery();
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        $orderByColumn = 7;       
        return $this->builder()
                    ->setTableId('scrapped-table')
                    ->columns($this->getColumns())
                    ->minifiedAjax()
                    // ->dom('Bfrtip')
                    ->orderBy($orderByColumn)                    
                    ->selectStyleSingle()
                    // ->lengthMenu([
                    //         // [10, 25, 50, 100, /*-1*/],
                    //         // [10, 25, 50, 100, /*'All'*/]
                    //         [50, 100, 150 /*'-1'*/],
                    //         [50, 100, 150 /*'All'*/]
                    //     ])
                    ->parameters([
                        'pageLength'   => 50,
                        'lengthChange' => false,
                        // 'pageLength' => $pagination['pageLength'],
                        'responsive' => true, // keep responsive enabled
                        'pagingType' => 'simple_numbers',
                        'language' => [
                            'emptyTable' => 'No records available',
                        ],
                        'initComplete' => 'function(settings) {
                            var api = this.api();

                            // 🔥 wait until pagination is injected
                            requestAnimationFrame(function () {
                                // applyPagingTooltip(api);
                                var $container = $(api.table().container());

                                $container.find(".dt-paging-button").each(function () {
                                    var idx = this.getAttribute("data-dt-idx");

                                    // only numeric pages (ignore prev/next)
                                    if (idx !== null && !isNaN(idx)) {
                                        this.setAttribute("data-page", Number(idx) + 1);
                                    }
                                });
                            });
                        }',
                        'drawCallback' => 'function(settings) {
                            var api = this.api();
                            // applyPagingTooltip(api);

                            var $container = $(api.table().container());

                            $container.find(".dt-paging-button").each(function () {
                                var idx = this.getAttribute("data-dt-idx");

                                // only numeric pages (ignore prev/next)
                                if (idx !== null && !isNaN(idx)) {
                                    this.setAttribute("data-page", Number(idx) + 1);
                                }
                            });

                            var data = api.rows({ page: "current" }).data();
        
                            var hasData = data.length > 0;
                            var columnCount = $("#scrapped-table").find("th").length;
                            // Store state globally
                            $("#scrapped-table").data("has_data", hasData);
                            $("#scrapped-table").attr("data-has_data", hasData);
        
                            // If there are no records, disable Responsive child rows
                            if (!hasData) {
                                setTimeout(function(){
                                    $("#scrapped-table").find("th, td").css("display", "table-cell");
                                    $("#scrapped-table").find(".dt-empty").attr("colspan", columnCount);
                                }, 500);
                            }
        
                            $(window).on("resize", function () {
                                var hasData = $("#scrapped-table").data("has_data");
        
                                if (!hasData) {
                                    // Ensure all columns remain visible on resize if no data
                                    setTimeout(function(){
                                        $("#scrapped-table").find("th, td").css("display", "table-cell");
                                        $("#scrapped-table").find(".dt-empty").attr("colspan", columnCount);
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

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        $columns = [];

        $columns[] = Column::make('DT_RowIndex')->title(trans('global.sno'))->orderable(false)->searchable(false)->addClass('dt-sno');
      
        $columns[] = Column::make('name')->name('name')->title(trans('cruds.scrapped.fields.name'));
        $columns[] = Column::make('email')->name('email')->title(trans('cruds.scrapped.fields.email'));
        $columns[] = Column::make('city')->name('city')->title(trans('cruds.scrapped.fields.city'));
        $columns[] = Column::make('category')->name('category')->title(trans('cruds.scrapped.fields.category'))->searchable(false);
        $columns[] = Column::make('user_type')->name('user_type')->title(trans('cruds.scrapped.fields.user_type'));
        $columns[] = Column::make('status')->name('status')->title(trans('cruds.scrapped.fields.status'));
        $columns[] = Column::make('created_at')->title(trans('cruds.scrapped.fields.created_at'))->addClass('dt-created_at');
        $columns[] = Column::computed('action')->orderable(false)->exportable(false)->printable(false)->width(200)->addClass('text-center action-col');

        return $columns;
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Scrappeds' . date('YmdHis');
    }
}
