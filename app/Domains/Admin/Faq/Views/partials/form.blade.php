<div class="card-body">
    @php $faq = $faq ?? null; @endphp
    @foreach (config('constant.languages') as $locale => $label)
        @php
            $translations = optional($faq)->translations ?? collect();
            $translation = $translations->firstWhere('locale', $locale);
        @endphp

        <div class="form-group">
            <label for="question_{{ $locale }}">@lang('cruds.faq.fields.question') ({{ $label }}) <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="question_{{ $locale }}"
                   name="translations[{{ $locale }}][question]" value="{{ old("translations.$locale.question", optional($translation)->question) }}"
                   required>
        </div>

        <div class="form-group">
            <label for="answer_{{ $locale }}">
                @lang('cruds.faq.fields.answer') ({{ $label }}) <span class="text-danger">*</span>
            </label>
            <textarea class="form-control" id="answer_{{ $locale }}"  name="translations[{{ $locale }}][answer]" rows="5" required>{{ old("translations.$locale.answer", optional($translation)->answer) }}</textarea>
        </div>
    @endforeach
</div>

<div class="card-footer">
    <button type="submit" class="btn btn-primary submitBtn">@lang('global.save')</button>
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">@lang('global.close')</button>
</div>
