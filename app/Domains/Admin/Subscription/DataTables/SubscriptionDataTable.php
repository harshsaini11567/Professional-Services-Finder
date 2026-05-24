<?php

namespace App\Domains\Admin\Subscription\DataTables;

use App\Domains\Core\Subscription\Models\UserSubscription;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Illuminate\Support\Facades\Gate;

class SubscriptionDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()

            ->editColumn('user_name', fn($sub) => ucwords($sub->user_name) ?? '-')
            ->editColumn('plan_name', fn($sub) => $sub->plan_name ?? '-')
            ->editColumn('start_date', fn($sub) => \Carbon\Carbon::parse($sub->start_date)->format(config('constant.date_format.date')))
            ->editColumn('end_date', fn($sub) => \Carbon\Carbon::parse($sub->end_date)->format(config('constant.date_format.date')))
            ->editColumn('status', function ($sub) {
                $statusColors = [
                    'active'    => 'success',
                    'expired'   => 'danger',
                    'cancelled' => 'warning',
                ];
                $color = $statusColors[$sub->status] ?? 'secondary';
                return '<span class="badge bg-' . $color . '">' . (config('constant.subscription_status')[$sub->status]) . '</span>';
            })
            // ->editColumn('payment_method', fn($sub) => ucfirst($sub->payment_method))
            
            ->editColumn('created_at', fn($sub) => $sub->created_at->format(config('constant.date_format.date_time')))
            ->addColumn('action', function ($sub) {
                $actions = '';

                if (Gate::allows('subscription_show')) {
                    $actions .= '<a href="javascript:void(0);" data-href="'.route('subscriptions.show', $sub->id).'"   class="btnViewSubscription btn btn-outline-info btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Show"><i class="ri-eye-line"></i></a> ';
                }

                return $actions;
            })


             //  FIX: Added explicit search handling for aliased columns
            ->filterColumn('user_name', function ($query, $keyword) {
                $query->whereRaw("LOWER(users.name) like ?", ["%".strtolower($keyword)."%"]);
            })
            ->filterColumn('plan_name', function ($query, $keyword) {
                $query->whereRaw("LOWER(plan_translations.name) like ?", ["%".strtolower($keyword)."%"]);
            })

            ->rawColumns(['status', 'action']);
    }

    public function query(UserSubscription $model): QueryBuilder
    {
 
        return $model->newQuery()
            ->join('users', 'user_subscriptions.user_id', '=', 'users.id')
            ->join('plans', 'user_subscriptions.plan_id', '=', 'plans.id')
            ->leftJoin('plan_translations', function ($join) {
                $join->on('plans.id', '=', 'plan_translations.plan_id')
                    ->where('plan_translations.locale', app()->getLocale());
            })
            ->whereIn('user_subscriptions.status', ['active', 'active_cancelled', 'in_grace'])
            ->whereNull('users.deleted_at')
            ->select(
                'user_subscriptions.id',
                'users.name as user_name',
                'plan_translations.name as plan_name',
                'user_subscriptions.start_date',
                'user_subscriptions.end_date',
                'user_subscriptions.status',
                // 'user_subscriptions.payment_method',
                'user_subscriptions.created_at'
            );
        
    }

    public function html(): HtmlBuilder
    {
        $orderByColumn = 6;   
        return $this->builder()
            ->setTableId('subscription-table')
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
                    var columnCount = $("#subscription-table").find("th").length;
                    // Store state globally
                    $("#subscription-table").data("has_data", hasData);
                    $("#subscription-table").attr("data-has_data", hasData);
 
                    // If there are no records, disable Responsive child rows
                    if (!hasData) {
                       setTimeout(function(){
                                $("#subscription-table").find("th, td").css("display", "table-cell");
                                $("#subscription-table").find(".dt-empty").attr("colspan", columnCount);
                            }, 500);
                    }
 
                    $(window).on("resize", function () {
                        var hasData = $("#subscription-table").data("has_data");
 
                        if (!hasData) {
                            // Ensure all columns remain visible on resize if no data
                           setTimeout(function(){
                                $("#subscription-table").find("th, td").css("display", "table-cell");
                                $("#subscription-table").find(".dt-empty").attr("colspan", columnCount);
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
            Column::make('DT_RowIndex')
                ->title(trans('global.sno'))
                ->orderable(false)
                ->searchable(false)
                ->width(30)
                ->addClass('dt-sno'),

            Column::make('user_name')->title(trans('cruds.subscription.fields.user')),
            Column::make('plan_name')->title(trans('cruds.subscription.fields.plan')),
            Column::make('start_date')->title(trans('cruds.subscription.fields.start_date')),
            Column::make('end_date')->title(trans('cruds.subscription.fields.end_date')),
            Column::make('status')->title(trans('cruds.subscription.fields.status')),
            // Column::make('payment_method')->title(trans('cruds.subscription.fields.payment_method')),
            Column::make('created_at')->title(trans('cruds.subscription.fields.created_at')),

            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->width(120)
                ->addClass('text-center'),
        ];
    }

    protected function filename(): string
    {
        return 'subscriptions_' . date('YmdHis');
    }
}
