<?php

namespace App\Domains\Admin\User\DataTables;

use App\Domains\Core\User\Models\User;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Illuminate\Support\Str;

class ProfessionalDataTable extends DataTable
{
    public $customPageLength = 10;
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query->select('users.*')))
            ->addIndexColumn()

            ->editColumn('created_at', function($record) {
                return $record->created_at->format(config('constant.date_format.date_time'));
            })

            ->editColumn('name', function($record){
                return $record->name ? ucwords($record->name) : '';
            })

            ->editColumn('phone', function($record){
                return $record->phone ?? '';
            })
            ->editColumn('subscription_id', function($record){
                 $subscription = $record->activeSubscription;
                if ($subscription && $subscription->plan) {
                    return $subscription->plan->translation->name ?? 'N/A';
                }
                return 'Free';
            })
            ->editColumn('status', function($record){
                if (!Gate::check('professional_status')) {
                     return $record->status ? ucwords($record->status) : '-';
                } else {
                    $checkedStatus = '';
                    if($record->status == 'active'){
                        $checkedStatus = 'checked';
                    }
                    return '<div class="checkbox switch">
                        <label>
                            <input type="checkbox" class="switch-control professional_status_cb" '.$checkedStatus.' data-professional_id="'.($record->uuid).'" />
                            <span class="switch-label"></span>
                        </label>
                    </div>';
                }
            })

            ->editColumn('is_approved', function($record){
                $is_approved = $record->is_approved;
                if (!Gate::check('professional_approval')) {
                    if (is_null($is_approved)) {
                        return is_null($is_approved) ? '<span class="badge bg-warning">Pending</span>' : '-';
                    } else {
                        $approvedClass = $is_approved === 1 ? 'btn-success' : 'btn-outline-success';
                        $declinedClass = $is_approved === 0 ? 'btn-danger' : 'btn-outline-danger';

                        return $is_approved === 1 ? '<span class="badge bg-success">Approved</span>' : ($is_approved === 0 ? '<span class="badge bg-danger">Declined</span>' : '');
                    }
                } else {
                    $approvedClass = $is_approved === 1 ? 'btn-success' : 'btn-outline-success';
                    $declinedClass = $is_approved === 0 ? 'btn-danger' : 'btn-outline-danger';

                    $statusText = $is_approved === 1 
                        ? '<span class="badge bg-success">Approved</span>' 
                        : ($is_approved === 0 
                            ? '<span class="badge bg-danger">Declined</span>' 
                            : '');

                    $buttonsHtml = '';

                    // Show buttons only if status is null (pending)
                    if (is_null($is_approved)) {
                        $buttonsHtml = '
                            <div class="d-flex gap-1">
                                <button type="button" class="btn btn-sm ' . $approvedClass . ' professional_is_approved" data-status="1" data-professional_id="' . $record->uuid . '" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Approve">
                                    <i class="ri-check-line"></i>
                                </button>
                                <button type="button" class="btn btn-sm ' . $declinedClass . ' professional_is_approved" data-status="0" data-professional_id="' . $record->uuid . '" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Decline">
                                    <i class="ri-close-line"></i>
                                </button>
                            </div>';
                    }

                    return $buttonsHtml . '<div>' . $statusText . '</div>';
                }
            })
            
            ->addColumn('action', function($record){
                $actionHtml = '';
                if (Gate::check('professional_show')) {
                    $actionHtml .= '<a href="javascript:void(0);" data-href="'.route('professionals.show',$record->uuid).'" class="btn btn-outline-info btn-sm btnViewProfessional" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Show"> <i class="ri-eye-line"></i> </a>';
                }
                if($record->is_approved == 1){

                    if (Gate::check('professional_edit')) {
                        $actionHtml .= '<a href="javascript:void(0);" data-href="'.route('professionals.edit',$record->uuid).'" class="btn btn-outline-success btn-sm btnEditProfessional" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Edit"> <i class="ri-edit-2-line"></i> </a>';
                    }
                    
                    if (Gate::check('professional_delete')) {
                        $actionHtml .= '<a href="javascript:void(0);" class="btn btn-outline-danger btn-sm deleteProfessionalBtn" data-href="'.route('professionals.destroy', $record->uuid).'" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Delete"><i class="ri-delete-bin-line"></i></a>';
                    }

                    if (Gate::check('professional_ban')) {
                        $isban = $record->is_ban === 1;
                        $btnClass = $isban ? 'danger' : 'success';
                        $title = $isban ? 'Unban' : 'Ban';
                        $actionHtml .= '<a href="javascript:void(0);" data-is_ban="'.$isban.'" data-professional_id="'.$record->uuid.'" class="btn btn-outline-'. $btnClass .' btn-sm professional_isban" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="'.$title.'"> <i class="ri-prohibited-line"></i> </a>';
                    }
                }
                return $actionHtml;
            })
            ->setRowId('id')

            ->filterColumn('created_at', function ($query, $keyword) {
                $searchDateFormat = config('constant.search_date_format.date_time');
                $query->whereRaw("DATE_FORMAT(created_at,'$searchDateFormat') like ?", ["%$keyword%"]); //date_format when searching using date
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
            ->filterColumn('is_approved', function ($query, $keyword) {
                $approvedSearch  = '2';
                if (Str::contains('approved', strtolower($keyword))) {
                        $approvedSearch = 1;
                } else if (Str::contains('declined', strtolower($keyword))) {
                        $approvedSearch = 0;
                }
                $query->where('is_approved', $approvedSearch);
            })
            ->rawColumns(['action', 'status','is_approved']);
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(User $model): QueryBuilder
    {         
        return $model->whereHas('roles', function($q){
            $q->where('id', config('constant.roles.professional'));
        })->newQuery();
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        $orderByColumn = 7;        
        $pagination = PaginationSettings('user_pagination');
        return $this->builder()
                    ->setTableId('professional-table')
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
                            var columnCount = $("#professional-table").find("th").length;
                            // Store state globally
                            $("#professional-table").data("has_data", hasData);
                            $("#professional-table").attr("data-has_data", hasData);
        
                            // If there are no records, disable Responsive child rows
                            if (!hasData) {
                               setTimeout(function(){
                                    $("#professional-table").find("th, td").css("display", "table-cell");
                                    $("#professional-table").find(".dt-empty").attr("colspan", columnCount);
                                }, 500);
                            }
        
                            $(window).on("resize", function () {
                                var hasData = $("#professional-table").data("has_data");
        
                                if (!hasData) {
                                    // Ensure all columns remain visible on resize if no data
                                    setTimeout(function(){
                                        $("#professional-table").find("th, td").css("display", "table-cell");
                                        $("#professional-table").find(".dt-empty").attr("colspan", columnCount);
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
      
        $columns[] = Column::make('name')->title(trans('cruds.professional.fields.name'));
        $columns[] = Column::make('email')->title(trans('cruds.professional.fields.email'));
        $columns[] = Column::make('phone')->title(trans('cruds.professional.fields.phone'));
        $columns[] = Column::make('subscription_id')->title(trans('cruds.professional.fields.subscription_id'))->orderable(false)->searchable(false);
        $columns[] = Column::make('status')->title(trans('cruds.professional.fields.status'));
        $columns[] = Column::make('is_approved')->title(trans('cruds.professional.fields.is_approved'));
        $columns[] = Column::make('created_at')->title(trans('cruds.professional.fields.created_at'))->addClass('dt-created_at');
       
        $columns[] = Column::computed('action')->orderable(false)->exportable(false)->printable(false)->width(300)->addClass('text-center action-col');

        return $columns;
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'users_' . date('YmdHis');
    }
}
