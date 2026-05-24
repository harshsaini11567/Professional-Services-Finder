<div class="card-body">
    @php $serviceCategory = $serviceCategory ?? null; @endphp
    @foreach (config('constant.languages') as $locale => $label)
    @php
        $translations = optional($serviceCategory)->translations ?? collect();
        $translation = $translations->firstWhere('locale', $locale);
    @endphp
    <div class="form-group">
        <label for="name_{{ $locale }}">@lang('cruds.service_category.fields.name') ({{ $label }})<span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="name_{{ $locale }}" name="translations[{{ $locale }}][name]" value="{{ old("translations.$locale.name", optional($translation)->name) }}" required>
    </div>
    @endforeach

    <div class="form-group">
        <label for="status">@lang('cruds.service_category.fields.status')  <span class="text-danger">*</span></label>
        <select name="status" id="status" class="form-control select2" >
            @foreach (config('constant.status') as $key => $status)
                <option value="{{$key}}" {{ isset($serviceCategory) && $serviceCategory->status == $key ? 'selected' : '' }}>{{$status}}</option>
            @endforeach
        </select> 
    </div>

    <div class="form-group">
        <label for="">@lang('cruds.service_category.fields.is_featured')</label>
        <div class="checkbox switch">
            <label class="switch-wrapper">
                <input type="checkbox" name="is_featured" class="switch-control" {{ isset($serviceCategory) && $serviceCategory->is_featured == 1 ? 'checked' : '' }} />
                <span class="switch-slider" data-on="ON" data-off="OFF"></span>
            </label>
        </div>
    </div>

    <div class="form-group col-md-12">
        <input type="hidden" id="service_category_image_check" name="service_image_check" />

        <label class="form-label">@lang('cruds.service_category.fields.service_category_image')</label>
        <input name="service_category_image" type="file" class="dropify" id="service_category_image" data-default-file=" {{ isset($serviceCategory) &&  $serviceCategory->service_category_image_url ? $serviceCategory->service_category_image_url : '' }}"  data-show-loader="true" data-errors-position="outside" data-allowed-file-extensions="jpeg png jpg PNG JPG" accept="image/jpeg, image/png, image/jpg, image/PNG, image/JPG" />
    </div>
</div>
<div class="card-footer">
    <button type="submit" class="btn btn-primary submitBtn">@lang('global.save')</button>
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">@lang('global.close')</button>
</div>