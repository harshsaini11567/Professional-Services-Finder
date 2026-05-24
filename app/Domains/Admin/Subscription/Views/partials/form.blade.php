<div class="card-body">
    <div class="row">
        @php
            $plan = $plan ?? null;
        @endphp

        {{-- Loop through each supported language --}}
        @foreach (config('constant.languages') as $locale => $label)
            @php
                $translations = optional($plan)->translations ?? collect();
                $translation = $translations->firstWhere('locale', $locale);
            @endphp

            {{-- Plan Name --}}
            <div class="form-group col-md-6">
                <label for="name_{{ $locale }}">
                    @lang('cruds.plan.fields.name') ({{ $label }}) <span class="text-danger">*</span>
                </label>
                <input type="text"
                       class="form-control"
                       id="name_{{ $locale }}"
                       name="translations[{{ $locale }}][name]"
                       value="{{ old("translations.$locale.name", optional($translation)->name) }}"
                       required>
            </div>
        @endforeach


        {{-- Loop through each supported language --}}
        @foreach (config('constant.languages') as $locale => $label)
            @php
                $translations = optional($plan)->translations ?? collect();
                $translation = $translations->firstWhere('locale', $locale);
            @endphp
            {{-- Plan Description --}}
            <div class="form-group ">
                <label for="description_{{ $locale }}">
                    @lang('cruds.plan.fields.description') ({{ $label }})
                </label>
                <textarea
                    class="form-control tinymce-editor"
                    id="description_{{ $locale }}"
                    name="translations[{{ $locale }}][description]">{{ old("translations.$locale.description", optional($translation)->description) }}</textarea>
            </div>

        @endforeach

        {{-- Monthly Price --}}
        <div class="form-group col-md-6">
            <label for="monthly_price">@lang('cruds.plan.fields.monthly_price')</label>
            <input type="number" step="0.01" class="form-control" id="monthly_price" name="monthly_price"
                   value="{{ old('monthly_price', $plan->monthly_price ?? '') }}">
        </div>

        {{-- Yearly Price --}}
        <div class="form-group col-md-6">
            <label for="yearly_price">@lang('cruds.plan.fields.yearly_price')</label>
            <input type="number" step="0.01" class="form-control" id="yearly_price" name="yearly_price"
                   value="{{ old('yearly_price', $plan->yearly_price ?? '') }}">
        </div>

        {{-- Active Status --}}
        <div class="form-group col-md-6">
            <label for="is_active">@lang('cruds.plan.fields.is_active')</label>
            <select name="is_active" id="is_active" class="form-control">
                <option value="1" {{ old('is_active', $plan->is_active ?? 1) ? 'selected' : '' }}>
                    @lang('global.active')
                </option>
                <option value="0" {{ old('is_active', $plan->is_active ?? 1) == 0 ? 'selected' : '' }}>
                    @lang('global.inactive')
                </option>
            </select>
        </div>
    </div>
</div>

<div class="card-footer">
    <button type="submit" class="btn btn-primary submitBtn">@lang('global.save')</button>
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">@lang('global.close')</button>
</div>
