<div class="card-body">
    @php $favoritePlace = $favoritePlace ?? null; @endphp
    @foreach (config('constant.languages') as $locale => $label)
    @php
        $translations = optional($favoritePlace)->translations ?? collect();
        $translation = $translations->firstWhere('locale', $locale);
    @endphp
    <div class="form-group">
        <label for="name_{{ $locale }}">@lang('cruds.favorite_place.fields.name') ({{ $label }})<span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="name_{{ $locale }}" name="translations[{{ $locale }}][name]" value="{{ old("translations.$locale.name", optional($translation)->name) }}" required>
    </div>
    @endforeach
</div>
<div class="card-footer">
    <button type="submit" class="btn btn-primary submitBtn">@lang('global.save')</button>
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">@lang('global.close')</button>
</div>