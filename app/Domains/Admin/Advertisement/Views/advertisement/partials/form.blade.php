<div class="card-body">
    <div class="row">
    @php $advertisement = $advertisement ?? null; @endphp
    @foreach (config('constant.languages') as $locale => $label)
    @php
        $translations = optional($advertisement)->translations ?? collect();
        $translation = $translations->firstWhere('locale', $locale);
    @endphp
        <div class="col-6">
            <div class="form-group">
                <label for="name_{{ $locale }}">@lang('cruds.advertisement.fields.name') ({{ $label }})<span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="name_{{ $locale }}" name="translations[{{ $locale }}][name]" value="{{ old("translations.$locale.name", optional($translation)->name) }}" required>
            </div>
        </div>
    @endforeach
    </div>

  
    <div class="row">
        <div class="col-6">
            <div class="form-group">
                <label for="start_date">@lang('cruds.advertisement.fields.start_date')<span class="text-danger">*</span></label>
                <!-- <input type="date" class="form-control" id="start_date" name="start_date" value="{{ old("start_date", optional($translation)->start_date) }}" required> -->
                <input type="text" id="start_date" class="form-control" value="{{ isset($advertisement) ? optional($advertisement->start_date)->format(config('constant.date_format.date')) : '' }}" readonly>
                <input type="hidden" id="start_date_hidden" name="start_date" value="{{ isset($advertisement) ? optional($advertisement->start_date)->format('Y-m-d') : '' }}">
            </div>
        </div>
        <div class="col-6">
            <div class="form-group">
                <label for="end_date">@lang('cruds.advertisement.fields.end_date')<span class="text-danger">*</span></label>
                <!-- <input type="date" class="form-control" id="end_date" name="end_date" value="{{ old("end_date", optional($translation)->end_date) }}" required> -->
                <input type="text" id="end_date" class="form-control" value="{{ isset($advertisement) ? optional($advertisement->end_date)->format(config('constant.date_format.date')) : '' }}" readonly>
                <input type="hidden" id="end_date_hidden" name="end_date" value="{{ isset($advertisement) ? optional($advertisement->end_date)->format('Y-m-d') : '' }}">
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-6">
            <div class="form-group">
                <label for="web_link">@lang('cruds.advertisement.fields.web_link')<span class="text-danger">*</span></label>
                <input type="url" class="form-control" id="web_link" name="web_link" value="{{ isset($advertisement) ? old("web_link", $advertisement->web_link) : '' }}" required>
            </div>
        </div>
        <div class="col-6">
            <div class="form-group">
                <label for="status">@lang('cruds.advertisement.fields.status')  <span class="text-danger">*</span></label>
                <select name="status" id="status" class="form-control select2" >
                    @foreach (config('constant.status') as $key => $status)
                        <option value="{{$key}}" {{ isset($advertisement) && $advertisement->status == $key ? 'selected' : '' }}>{{$status}}</option>
                    @endforeach
                </select> 
            </div>
        </div>
    </div>

    <div class="form-group col-md-12">
        <label class="form-label">@lang('cruds.advertisement.fields.advertisement_image')<span class="text-danger">*</span></label>
        <input name="advertisement_image" type="file" class="dropify" id="advertisement_image" data-default-file=" {{ isset($advertisement) &&  $advertisement->advertisement_image_url ? $advertisement->advertisement_image_url : '' }}"  data-show-loader="true" data-errors-position="outside" data-allowed-file-extensions="jpeg png jpg PNG JPG" accept="image/jpeg, image/png, image/jpg, image/PNG, image/JPG" />
    </div>
</div>
<div class="card-footer">
    <button type="submit" class="btn btn-primary submitBtn">@lang('global.save')</button>
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">@lang('global.close')</button>
</div>