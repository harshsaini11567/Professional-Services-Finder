<div class="modal fade show" id="ViewPlan" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-modal="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel">@lang('global.show') @lang('cruds.plan.title_singular')</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div class="card-body">
                    <div class="mb-2 normal_width_table">
                        <table class="table table-striped">
                            <tbody>
                                <tr>
                                    <th>@lang('cruds.plan.fields.name')</th>
                                    <td>{{ $plan->name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>@lang('cruds.plan.fields.description')</th>
                                    <td>{!! $plan->description ?? 'N/A' !!}</td>
                                </tr>
                                <tr>
                                    <th>@lang('cruds.plan.fields.price')</th>
                                    <td>{{ $plan->price !== null ? number_format($plan->price, 2) : 'N/A' }} {{ strtoupper($plan->currency ?? '') }}</td>
                                </tr>
                                <tr>
                                    <th>@lang('cruds.plan.fields.currency')</th>
                                    <td>{{ strtoupper($plan->currency ?? 'N/A') }}</td>
                                </tr>
                                <tr>
                                    <th>@lang('cruds.plan.fields.is_active')</th>
                                    <td>
                                        <span class="badge bg-{{ $plan->is_active ? 'success' : 'danger' }}">
                                            {{ $plan->is_active ? __('Active') : __('Inactive') }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>@lang('cruds.plan.fields.created_at')</th>
                                    <td>{{ optional($plan->created_at)->format(config('constant.date_format.date_time')) ?? 'N/A' }}</td>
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
