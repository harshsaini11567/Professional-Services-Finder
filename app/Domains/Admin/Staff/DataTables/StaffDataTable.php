<?php

namespace App\Domains\Admin\Staff\DataTables;

use App\Domains\Core\User\Models\User;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Illuminate\Support\Str;

class StaffDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query->select('users.*')))
            ->addIndexColumn()

            ->editColumn('users.created_at', function($record) {
                return $record->created_at->format(config('constant.date_format.date_time'));
            })

            ->editColumn('users.name', function($record){
                return $record->name ? ucwords($record->name) : '';
            })

            ->editColumn('users.email', function($record){
                return $record->email ?? '';
            })

            ->editColumn('status', function($record){
                $checkedStatus = '';
                if($record->status == 'active'){
                    $checkedStatus = 'checked';
                }
                return '<div class="checkbox switch">
                    <label>
                        <input type="checkbox" class="switch-control staff_status_cb" '.$checkedStatus.' data-staff_id="'.($record->uuid).'" />
                        <span class="switch-label"></span>
                    </label>
                </div>';
            })
            
            ->addColumn('action', function($record){
                $actionHtml = '';

                if (Gate::check('staff_change_password')) {
                    $actionHtml .= '<a href="javascript:void(0);" data-href="'.route('system-users.change-password',$record->uuid).'" class="btn btn-outline-dark btn-sm btnChangePassword" title="Change Password"> <i class="fa fa-key"></i> </a>';
                }
                if (Gate::check('staff_show')) {
                    $actionHtml .= '<a href="javascript:void(0);" data-href="'.route('system-users.show',$record->uuid).'" class="btn btn-outline-info btn-sm btnViewStaff" title="Show"> <i class="ri-eye-line"></i> </a>';
                }

                if (Gate::check('staff_edit')) {
                    $actionHtml .= '<a href="javascript:void(0);" data-href="'.route('system-users.edit',$record->uuid).'" class="btn btn-outline-success btn-sm btnEditStaff" title="Edit"> <i class="ri-edit-2-line"></i> </a>';
                }
                
                if (Gate::check('staff_delete')) {
                    $actionHtml .= '<a href="javascript:void(0);" class="btn btn-outline-danger btn-sm deleteStaffBtn" data-href="'.route('system-users.destroy', $record->uuid).'" title="Delete"><i class="ri-delete-bin-line"></i></a>';
                }
                return $actionHtml;
            })
            ->setRowId('id')

            ->filterColumn('users.created_at', function ($query, $keyword) {
                $searchDateFormat = config('constant.search_date_format.date_time');
                $query->whereRaw("DATE_FORMAT(users.created_at,'$searchDateFormat') like ?", ["%$keyword%"]); //date_format when searching using date
            })
            ->filterColumn('status', function ($query, $keyword) {
                $statusSearch  = null;
                if (Str::contains('active', strtolower($keyword))) {
                        $statusSearch = 'active';
                } else if (Str::contains('inactive', strtolower($keyword))) {
                        $statusSearch = 'inactive';
                }
                $query->where('status', $statusSearch); 
            })
            ->rawColumns(['action', 'status']);
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(User $model): QueryBuilder
    {
        return $model->newQuery()
        ->select('users.*', 'roles.name as role_name')
        ->leftJoin('role_user', 'role_user.user_id', '=', 'users.id')
        ->leftJoin('roles', 'roles.id', '=', 'role_user.role_id')
        ->whereNotIn('roles.id', config('constant.roles'));
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        $orderByColumn = 4;        
        $pagination = PaginationSettings('user_pagination');
        return $this->builder()
                    ->setTableId('staff-table')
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
                            var columnCount = $("#staff-table").find("th").length;
                            // Store state globally
                            $("#staff-table").data("has_data", hasData);
                            $("#staff-table").attr("data-has_data", hasData);
        
                            // If there are no records, disable Responsive child rows
                            if (!hasData) {
                                setTimeout(function(){
                                    $("#staff-table").find("th, td").css("display", "table-cell");
                                    $("#staff-table").find(".dt-empty").attr("colspan", columnCount);
                                }, 500);
                            }
        
                            $(window).on("resize", function () {
                                var hasData = $("#staff-table").data("has_data");
        
                                if (!hasData) {
                                    // Ensure all columns remain visible on resize if no data
                                    setTimeout(function(){
                                        $("#staff-table").find("th, td").css("display", "table-cell");
                                        $("#staff-table").find(".dt-empty").attr("colspan", columnCount);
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
      
        $columns[] = Column::make('users.name')->title(trans('cruds.staff.fields.name'));
        $columns[] = Column::make('users.email')->title(trans('cruds.staff.fields.email'));
        $columns[] = Column::make('status')->title(trans('cruds.staff.fields.status'));
        $columns[] = Column::make('users.created_at')->title(trans('cruds.staff.fields.created_at'))->addClass('dt-created_at');
       
        $columns[] = Column::computed('action')->orderable(false)->exportable(false)->printable(false)->width(300)->addClass('text-center action-col');

        return $columns;
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'staffs_' . date('YmdHis');
    }
}
