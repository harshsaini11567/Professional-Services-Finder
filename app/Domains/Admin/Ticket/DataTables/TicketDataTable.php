<?php

namespace App\Domains\Admin\Ticket\DataTables;

use App\Domains\Core\Ticket\Models\Ticket;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;

class TicketDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query->select('tickets.*') ->with(['user' => function ($q) { $q->withTrashed(); }]) ))
            ->addIndexColumn()

            ->editColumn('tickets.created_at', function($record) {
                return $record->created_at->format(config('constant.date_format.date_time'));
            })
            ->editColumn('ticket_number', function($record){
                return $record->ticket_number ? ucwords($record->ticket_number) : '';
            })
            ->editColumn('user.name', function($record){
                return $record->user ? ucwords($record->user->name) : '';
            })
            ->editColumn('status', function ($record) {
                $status = $record->status;
                $label = ucfirst($status);
                $colors = [
                    'open'   => 'success', 
                    'closed'=> 'danger',
                ];
                $color = $colors[$status] ?? 'secondary';
                return '<span class="badge bg-' . $color . '">' . $label . '</span>';
            })
            ->addColumn('action', function($record){
                $actionHtml = '';
                if (Gate::check('ticket_show')) {
                    $actionHtml .= '<a href="'.route('tickets.show', $record->ticket_number).'" class="btn btn-outline-info btn-sm" title="Show"> <i class="ri-eye-line"></i> </a>';
                }
                return $actionHtml;
            })
            ->setRowId('id')

            ->filterColumn('tickets.created_at', function ($query, $keyword) {
                $searchDateFormat = config('constant.search_date_format.date_time');
                $query->whereRaw("DATE_FORMAT(tickets.created_at,'$searchDateFormat') like ?", ["%$keyword%"]); //date_format when searching using date
            })
            ->rawColumns(['action','status']);
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(Ticket $model): QueryBuilder
    {
        return $model->newQuery();
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        $orderByColumn = 4;        
        $pagination = PaginationSettings('user_pagination');
        return $this->builder()
                    ->setTableId('ticket-table')
                    ->columns($this->getColumns())
                    ->minifiedAjax()
                    ->orderBy($orderByColumn)                    
                    ->selectStyleSingle()
                    ->lengthMenu($pagination['lengthMenu'])
                    ->parameters([
                        'pageLength' => $pagination['pageLength'],
                        'responsive' => true, // keep responsive enabled
                        'pagingType' => 'simple_numbers',
                        'language' => [
                            'emptyTable' => 'No records available',
                        ],
                        'drawCallback' => 'function(settings) {
                            var api = this.api();
                            var data = api.rows({ page: "current" }).data();
        
                            var hasData = data.length > 0;
                            var columnCount = $("#ticket-table").find("th").length;
                            // Store state globally
                            $("#ticket-table").data("has_data", hasData);
                            $("#ticket-table").attr("data-has_data", hasData);
        
                            // If there are no records, disable Responsive child rows
                            if (!hasData) {
                                setTimeout(function(){
                                    $("#ticket-table").find("th, td").css("display", "table-cell");
                                    $("#ticket-table").find(".dt-empty").attr("colspan", columnCount);
                                }, 500);
                            }
        
                            $(window).on("resize", function () {
                                var hasData = $("#ticket-table").data("has_data");
        
                                if (!hasData) {
                                    // Ensure all columns remain visible on resize if no data
                                    setTimeout(function(){
                                        $("#ticket-table").find("th, td").css("display", "table-cell");
                                        $("#ticket-table").find(".dt-empty").attr("colspan", columnCount);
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
      
        $columns[] = Column::make('ticket_number')->title(trans('cruds.ticket.fields.ticket_number'));
        $columns[] = Column::make('user.name')->title(trans('cruds.ticket.fields.name'));
        $columns[] = Column::make('status')->title(trans('cruds.ticket.fields.status'));
        $columns[] = Column::make('tickets.created_at')->title(trans('cruds.ticket.fields.created_at'))->addClass('dt-created_at');
        $columns[] = Column::computed('action')->orderable(false)->exportable(false)->printable(false)->width(300)->addClass('text-center action-col');

        return $columns;
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'tickets_' . date('YmdHis');
    }
}
