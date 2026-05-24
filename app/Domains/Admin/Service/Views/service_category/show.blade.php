<div class="modal fade show" id="ViewServiceCategory" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-modal="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel">@lang('global.show') @lang('cruds.service_category.title_singular')</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="card-body">
                    <div class="mb-2 normal_width_table">
                        <table class="table table-striped">
                            <tbody>
                                @php
                                    $translations = $serviceCategory->translations->sortBy(function($t) {
                                        return array_search($t->locale, array_keys(config('constant.languages')));
                                    });
                                @endphp
                                @foreach($translations as $trans)
                                <tr>
                                    <th style="width:150px;">@lang('cruds.service_category.fields.name') ({{ config('constant.languages')[$trans->locale] }})</th>
                                    <td> {{ ucwords($trans->name) ?? 'N/A' }} </td>
                                </tr>
                                @endforeach
                                <tr>
                                    <th> @lang('cruds.service_category.fields.service_category_image')</th>
                                    <td> 
                                        @if($serviceCategory->service_category_image_url)
                                        <a href="{{$serviceCategory->service_category_image_url}}" target="_blank" rel="noopener noreferrer">
                                            <img src="{{$serviceCategory->service_category_image_url}}" alt="@lang('cruds.service_category.fields.service_category_image')" width="100" >
                                        </a>
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th> @lang('cruds.service_category.fields.status')</th>
                                    <td> {{ config('constant.status.' . $serviceCategory->status, 'N/A') }} </td>
                                </tr>
                                <tr>
                                    <th> @lang('cruds.service_category.fields.is_featured')</th>
                                    <td> <span class="badge bg-warning">{{ $serviceCategory->is_featured == 1 ? 'Featured' : '' }}</span> </td>
                                </tr>
                                <tr>
                                    <th> @lang('cruds.service_category.fields.created_at')</th>
                                    <td> {{ $serviceCategory->created_at->format(config('constant.date_format.date_time')) }} </td>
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
