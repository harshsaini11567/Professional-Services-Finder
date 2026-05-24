<div class="modal fade show" id="ViewAdvertisement" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-modal="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel">@lang('global.show') @lang('cruds.advertisement.title_singular')</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="card-body">
                    <div class="mb-2 normal_width_table">
                        <table class="table table-striped">
                            <tbody>
                                @php
                                    $translations = $advertisement->translations->sortBy(function($t) {
                                        return array_search($t->locale, array_keys(config('constant.languages')));
                                    });
                                @endphp
                                @foreach($translations as $trans)
                                <tr>
                                    <th style="width:150px;">@lang('cruds.advertisement.fields.name') ({{ config('constant.languages')[$trans->locale] }})</th>
                                    <td> {{ ucwords($trans->name) ?? 'N/A' }} </td>
                                </tr>
                                @endforeach
                                <tr>
                                    <th style="width:150px;">@lang('cruds.advertisement.fields.web_link')</th>
                                    <td><a href="{{ $advertisement->web_link ?? '' }}" target="_blank" rel="noopener noreferrer">{{ $advertisement->web_link ?? 'N/A' }} </td>
                                </tr>
                                <tr>
                                    <th style="width:150px;">@lang('cruds.advertisement.fields.start_date')</th>
                                    <td> {{ optional($advertisement->start_date)->format(config('constant.date_format.date')) ?? 'N/A' }} </td>
                                </tr>
                                <tr>
                                    <th style="width:150px;">@lang('cruds.advertisement.fields.end_date')</th>
                                    <td> {{ optional($advertisement->end_date)->format(config('constant.date_format.date')) ?? 'N/A' }} </td>
                                </tr>
                                <tr>
                                    <th> @lang('cruds.advertisement.fields.advertisement_image')</th>
                                    <td> 
                                        @if($advertisement->advertisement_image_url)
                                        <a href="{{$advertisement->advertisement_image_url}}" target="_blank" rel="noopener noreferrer">
                                            <img src="{{$advertisement->advertisement_image_url}}" alt="@lang('cruds.advertisement.fields.advertisement_image')" width="100" >
                                        </a>
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th> @lang('cruds.advertisement.fields.status')</th>
                                    <td> {{ config('constant.status.' . $advertisement->status, 'N/A') }} </td>
                                </tr>
                                <tr>
                                    <th> @lang('cruds.advertisement.fields.created_at')</th>
                                    <td> {{ $advertisement->created_at->format(config('constant.date_format.date_time')) }} </td>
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
