<div class="modal fade show" id="ViewCustomer" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-modal="true" data-bs-backdrop="static" data-bs-keyboard="false" >
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel">@lang('global.show') @lang('cruds.customer.title_singular')</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="card-body">
                    <div class="mb-2 normal_width_table">
                        <table class="table table-striped">
                            <tbody>
                                <tr>
                                    <th style="width:150px;"> @lang('cruds.customer.fields.name') </th>
                                    <td> {{ ucwords($customer->name) ?? 'N/A' }} </td>
                                </tr>
                                <tr>
                                    <th> @lang('cruds.customer.fields.email') </th>
                                    <td> {{ $customer->email ?? 'N/A' }} </td>
                                </tr>
                                <tr>
                                    <th> @lang('cruds.customer.fields.phone')  </th>
                                    <td> {{ $customer->phone ? $customer->country_code.$customer->phone : 'N/A' }} </td>
                                </tr>
                                <tr>
                                    <th> @lang('cruds.customer.fields.profile_image') </th>
                                    <td>
                                        @if(!empty($customer->profile_image_url))
                                            <a href="{{ $customer->profile_image_url }}" target="_blank" rel="noopener noreferrer">
                                                <img src="{{ $customer->profile_image_url }}" alt="Profile Image" width="100px">
                                            </a>
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th> @lang('cruds.customer.fields.gender') </th>
                                    <td> {{ $customer->gender ? config('constant.gender')[$customer->gender] : 'N/A' }} </td>
                                </tr>
                                <tr>
                                    <th> @lang('cruds.customer.fields.country') </th>
                                    <td> {{ $customer->country ? $customer->country->name : 'N/A' }} </td>
                                </tr>
                                <tr>
                                    <th> @lang('cruds.customer.fields.state') </th>
                                    <td> {{ $customer->state ? $customer->state->title : 'N/A' }} </td>
                                </tr>
                                <tr>
                                    <th> @lang('cruds.customer.fields.city') </th>
                                    <td> {{ $customer->city ? $customer->city->title : 'N/A' }} </td>
                                </tr>
                                <tr>
                                    <th> @lang('cruds.customer.fields.status') </th>
                                    <td> {{ $customer->status ? config('constant.status')[$customer->status] : 'N/A' }} </td>
                                </tr>
                                <tr>
                                    <th> @lang('cruds.customer.fields.created_at') </th>
                                    <td> {{ $customer->created_at->format(config('constant.date_format.date_time')) }} </td>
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
