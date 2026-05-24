<div class="modal fade show" id="ViewSubscription" tabindex="-1" role="dialog" aria-labelledby="subscriptionModalLabel" aria-modal="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title" id="subscriptionModalLabel">
                    @lang('global.show') @lang('cruds.subscription.title_singular')
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div class="card-body">
                    <div class="mb-2 normal_width_table">
                        <table class="table table-striped">
                            <tbody>
                                <tr>
                                    <th>@lang('cruds.subscription.fields.user')</th>
                                    <td>{{ ucwords($subscription->user->name) ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>@lang('cruds.subscription.fields.plan')</th>
                                    <td>{{ $subscription->plan->translation->name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>@lang('cruds.subscription.fields.start_date')</th>
                                    <td>{{ optional($subscription->start_date)->format(config('constant.date_format.date')) ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>@lang('cruds.subscription.fields.end_date')</th>
                                    <td>{{ optional($subscription->end_date)->format(config('constant.date_format.date')) ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>@lang('cruds.subscription.fields.status')</th>
                                    <td>
                                        @php
                                            $statusColors = [
                                                'active'    => 'success',
                                                'expired'   => 'danger',
                                                'cancelled' => 'warning',
                                            ];
                                        @endphp
                                        <span class="badge bg-{{ $statusColors[$subscription->status] ?? 'secondary' }}">
                                            {{ config('constant.subscription_status')[$subscription->status] }}
                                        </span>
                                    </td>
                                </tr>
                                
                                <tr>
                                    <th>@lang('cruds.subscription.fields.created_at')</th>
                                    <td>{{ optional($subscription->created_at)->format(config('constant.date_format.date_time')) ?? 'N/A' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">@lang('global.close')</button>
            </div>

        </div>
    </div>
</div>
