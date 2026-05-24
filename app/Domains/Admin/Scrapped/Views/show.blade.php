<div class="modal fade show" id="ViewScrapped" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-modal="true" >
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel">@lang('global.show') @lang('cruds.scrapped.title_singular')</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="card-body">
                    <div class="mb-2 normal_width_table">
                        <table class="table table-striped">
                            <tbody>
                                <tr>
                                    <th style="width:150px;"> @lang('cruds.scrapped.fields.name') </th>
                                    <td> {{ ucwords($scrapped->name) ?? 'N/A' }} </td>
                                </tr>
                                <tr>
                                    <th> @lang('cruds.scrapped.fields.email') </th>
                                    <td> {{ $scrapped->email ?? 'N/A' }} </td>
                                </tr>
                                <tr>
                                    <th> @lang('cruds.scrapped.fields.phone')  </th>
                                    <td> {{ $scrapped->phone ? $scrapped->phone : 'N/A' }} </td>
                                </tr>
                                <tr>
                                    <th> @lang('cruds.scrapped.fields.city') </th>
                                    <td> {{ $scrapped->city ? $scrapped->city : 'N/A' }} </td>
                                </tr>
                                <tr>
                                    <th> @lang('cruds.scrapped.fields.category') </th>
                                    <td>{{ $scrapped->category?->translation?->name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th> @lang('cruds.scrapped.fields.user_type') </th>
                                    <td> {{ $scrapped->user_type ? config('constant.user_type')[$scrapped->user_type] : 'N/A' }} </td>
                                </tr>
                                <tr>
                                    <th> @lang('cruds.scrapped.fields.status') </th>
                                    <td> {{ $scrapped->status ? config('constant.scrapped_user_status')[$scrapped->status] : 'N/A' }} </td>
                                </tr>
                                <tr>
                                    <th> @lang('cruds.scrapped.fields.is_mail_sent') </th>
                                    <td> {{ config('constant.mail_status')[(string) $scrapped->is_mail_sent] ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th> @lang('cruds.scrapped.fields.is_mail_opened') </th>
                                    <td> {{ config('constant.mail_status')[(string) $scrapped->is_mail_opened] ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th> @lang('cruds.scrapped.fields.is_mail_skipped') </th>
                                    @php
                                        $mailStatusKey = max(0, $scrapped->is_mail_sent - $scrapped->is_mail_opened);
                                    @endphp
                                    <td> {{ config('constant.mail_status')[(string) $mailStatusKey] ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th> @lang('cruds.scrapped.fields.is_clicked_on_ios_link') </th>
                                    <td> {{ config('constant.mail_status')[(string) $scrapped->is_clicked_on_ios_link] ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th> @lang('cruds.scrapped.fields.is_clicked_on_android_link') </th>
                                    <td> {{ config('constant.mail_status')[(string) $scrapped->is_clicked_on_android_link] ?? 'N/A' }}</td>
                                </tr>
                                {{-- <tr>
                                    <th> @lang('cruds.scrapped.fields.is_downloaded_app') </th>
                                    <td> {{ config('constant.mail_status')[(string) $scrapped->is_downloaded_app] ?? 'N/A' }}</td>
                                </tr> --}}
                                <tr>
                                    <th> @lang('cruds.scrapped.fields.is_onboard_user') </th>
                                    <td> {{ config('constant.mail_status')[(string) $scrapped->is_onboard_user] ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th> @lang('cruds.scrapped.fields.created_at') </th>
                                    <td> {{ $scrapped->created_at->format(config('constant.date_format.date_time')) }} </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
