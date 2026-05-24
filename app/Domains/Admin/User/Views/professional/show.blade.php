<div class="modal fade show" id="ViewProfessional" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-modal="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel">@lang('global.show') @lang('cruds.professional.title_singular')</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="card-body">
                    <div class="mb-2 normal_width_table">
                        <table class="table table-striped">
                            <tbody>
                                <tr>
                                    <th style="width:150px;"> @lang('cruds.professional.fields.name') </th>
                                    <td> {{ ucwords($professional->name) ?? 'N/A' }} </td>
                                </tr>
                                <tr>
                                    <th> @lang('cruds.professional.fields.email') </th>
                                    <td> {{ $professional->email ?? 'N/A' }} </td>
                                </tr>
                                <tr>
                                    <th> @lang('cruds.professional.fields.phone')  </th>
                                    <td> {{ $professional->phone ? $professional->country_code.$professional->phone : 'N/A' }} </td>
                                </tr>
                                <tr>
                                    <th> @lang('cruds.professional.fields.profile_image') </th>
                                    <td>
                                        @if(!empty($professional->profile_image_url))
                                            <a href="{{ $professional->profile_image_url }}" target="_blank" rel="noopener noreferrer">
                                                <img src="{{ $professional->profile_image_url }}" alt="Profile Image" width="100px">
                                            </a>
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th> @lang('cruds.professional.fields.gender') </th>
                                    <td> {{ $professional->gender ? config('constant.gender')[$professional->gender] : 'N/A' }} </td>
                                </tr>
                                <tr>
                                    <th> @lang('cruds.professional.fields.country') </th>
                                    <td> {{ $professional->country ? $professional->country->name : 'N/A' }} </td>
                                </tr>
                                <tr>
                                    <th> @lang('cruds.professional.fields.state') </th>
                                    <td> {{ $professional->state ? $professional->state->title : 'N/A' }} </td>
                                </tr>
                                <tr>
                                    <th> @lang('cruds.professional.fields.city') </th>
                                    <td> {{ $professional->city ? $professional->city->title : 'N/A' }} </td>
                                </tr>
                                <tr>
                                    <th> @lang('cruds.professional.fields.about') </th>
                                    <td> {{ $professional->about ? $professional->about : 'N/A' }} </td>
                                </tr>
                                <tr>
                                    <th> @lang('cruds.professional.fields.subscription_id') </th>
                                    <td> {{ optional($professional->activeSubscription?->plan?->translation)->name ?? 'Free' }} </td>
                                </tr>
                                <tr>
                                    <th> @lang('cruds.professional.fields.experience') </th>
                                    <td> {{ $professional->experience ? $professional->experience : 'N/A' }} </td>
                                </tr>
                                 <tr>
                                    <th> @lang('cruds.professional.fields.service_category') </th>
                                    <td>
                                        @if ($professional->serviceCategories->count())
                                            {{ $professional->serviceCategories->map(function($category) {
                                                $locale = app()->getLocale();
                                                $translation = $category->translations->where('locale', $locale)->first();
                                                return $translation ? ucwords($translation->name) : null;
                                            })->filter()->implode(', ') }}
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <!-- <td> {{ $professional->serviceCategories ? $professional->serviceCategories->pluck('name')->implode(', ') : 'N/A' }} </td> -->
                                </tr>
                                <tr>
                                    <th> @lang('cruds.professional.fields.price_type') </th>
                                    <td> {{ $professional->price_type ? __('messages.price_type.' . $professional->price_type) : 'N/A' }} </td>
                                </tr>
                                 <tr>
                                    <th> @lang('cruds.professional.fields.price') </th>
                                    <td> {{ $professional->price ? $professional->price : 'N/A' }} </td>
                                </tr>

                                {{-- <tr>
                                    <th> @lang('cruds.professional.fields.favorite_place') </th>
                                     <td>
                                        @if ($professional->favoritePlaces->count())
                                            {{ $professional->favoritePlaces->map(function($place) {
                                                $locale = app()->getLocale();
                                                $translation = $place->translations->where('locale', $locale)->first();
                                                return $translation ? ucwords($translation->name) : null;
                                            })->filter()->implode(', ') }}
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <!-- <td> {{ $professional->favorite_place ? $professional->favorite_place : 'N/A' }} </td> -->
                                </tr> --}}
                                <tr>
                                    <th> @lang('cruds.professional.fields.status') </th>
                                    <td> {{ $professional->status ? config('constant.status')[$professional->status] : 'N/A' }} </td>
                                </tr>
                                <tr>
                                    <th> @lang('cruds.professional.fields.created_at') </th>
                                    <td> {{ $professional->created_at->format(config('constant.date_format.date_time')) }} </td>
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
