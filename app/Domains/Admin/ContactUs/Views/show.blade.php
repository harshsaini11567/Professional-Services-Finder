<div class="modal fade show" id="ViewContactUs" tabindex="-1" role="dialog" aria-labelledby="contactUsModalLabel" aria-modal="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title" id="contactUsModalLabel">
                    @lang('global.show') @lang('cruds.contact_us.title_singular')
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div class="card-body">
                    <div class="mb-2 normal_width_table">
                        <table class="table table-striped">
                            <tbody>
                                <tr>
                                    <th>@lang('cruds.contact_us.fields.first_name')</th>
                                    <td>{{ $contactUs->first_name }}</td>
                                </tr>

                                <tr>
                                    <th>@lang('cruds.contact_us.fields.last_name')</th>
                                    <td>{{ $contactUs->last_name ?? 'N/A' }}</td>
                                </tr>

                                <tr>
                                    <th>@lang('cruds.contact_us.fields.email')</th>
                                    <td>{{ $contactUs->email }}</td>
                                </tr>

                                <tr>
                                    <th>@lang('cruds.contact_us.fields.contact_number')</th>
                                    <td>{{ $contactUs->contact_number }}</td>
                                </tr>

                                <tr>
                                    <th>@lang('cruds.contact_us.fields.message')</th>
                                    <td>{{ $contactUs->message }}</td>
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