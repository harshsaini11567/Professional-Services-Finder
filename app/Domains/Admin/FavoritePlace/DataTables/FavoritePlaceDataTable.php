<?php

namespace App\Domains\Admin\FavoritePlace\DataTables;

use App\Domains\Core\FavoritePlace\Models\FavoritePlace;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;

class FavoritePlaceDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     */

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

            ->addColumn('action', function($record){
                $actionHtml = '';
                if (Gate::check('favorite_place_show')) {
                    $actionHtml .= '<a href="javascript:void(0);" data-href="'.route('favorite-place.show',$record->uuid).'" class="btn btn-outline-info btn-sm btnShowFavoritePlace" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Show"> <i class="ri-eye-line"></i> </a>';
                }

                if (Gate::check('favorite_place_edit')) {
                    $actionHtml .= '<a href="javascript:void(0);" data-href="'.route('favorite-place.edit',$record->uuid).'" class="btn btn-outline-success btn-sm btnEditFavoritePlace" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Edit"> <i class="ri-edit-2-line"></i> </a>';
                }
                
                if (Gate::check('favorite_place_delete')) {
                    $actionHtml .= '<a href="javascript:void(0);" class="btn btn-outline-danger btn-sm deleteFavoritePlaceBtn" data-href="'.route('favorite-place.destroy', $record->uuid).'" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Delete"><i class="ri-delete-bin-line"></i></a>';
                }
                return $actionHtml;
            })
            ->setRowId('id')
            ->filterColumn('created_at', function ($query, $keyword) {
                $searchDateFormat = config('constant.search_date_format.date_time');
                $query->whereRaw("DATE_FORMAT(favorite_places.created_at,'$searchDateFormat') like ?", ["%$keyword%"]); //date_format when searching using date
            })
            ->filterColumn('translated_name', function ($query, $keyword) {
                $query->where('t.name', 'like', "%{$keyword}%");
            })
            ->rawColumns(['action']);
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(FavoritePlace $model): QueryBuilder
    {         
        // return $model->newQuery()->with('translations');
        return $model->newQuery()
        ->select('favorite_places.*', 't.name as translated_name')
        ->join('favorite_place_translations as t', function ($j) {
            $j->on('t.favorite_place_id', '=', 'favorite_places.id')
              ->where('t.locale', 'en');
        });
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        $orderByColumn = 2;       
        return $this->builder()
                    ->setTableId('favorite-place-table')
                    ->columns($this->getColumns())
                    ->minifiedAjax()
                    // ->dom('Bfrtip')
                    ->orderBy($orderByColumn)                    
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
                            var columnCount = $("#favorite-place-table").find("th").length;
                            // Store state globally
                            $("#favorite-place-table").data("has_data", hasData);
                            $("#favorite-place-table").attr("data-has_data", hasData);
        
                            // If there are no records, disable Responsive child rows
                            if (!hasData) {
                                setTimeout(function(){
                                    $("#favorite-place-table").find("th, td").css("display", "table-cell");
                                    $("#favorite-place-table").find(".dt-empty").attr("colspan", columnCount);
                                }, 500);
                            }
        
                            $(window).on("resize", function () {
                                var hasData = $("#favorite-place-table").data("has_data");
        
                                if (!hasData) {
                                    // Ensure all columns remain visible on resize if no data
                                    setTimeout(function(){
                                        $("#favorite-place-table").find("th, td").css("display", "table-cell");
                                        $("#favorite-place-table").find(".dt-empty").attr("colspan", columnCount);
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
      
        $columns[] = Column::make('translated_name')->name('translated_name')->title(trans('cruds.favorite_place.fields.name'));
        $columns[] = Column::make('created_at')->title(trans('cruds.favorite_place.fields.created_at'))->addClass('dt-created_at');
        $columns[] = Column::computed('action')->orderable(false)->exportable(false)->printable(false)->width(200)->addClass('text-center action-col');

        return $columns;
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'FavoritePlaces' . date('YmdHis');
    }
}
