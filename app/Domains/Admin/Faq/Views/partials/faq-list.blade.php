@foreach ($faqs as $key => $faq)    
    <div class="accordion-item faq_inner">
        <div class="row align-items-center mx-0 faq_question_header">
            <div class="col-md-9 col-lg-10">
                <div class="header_question">
                    <h6>@lang('cruds.faq.fields.question'):</h6>
                    <p>{{ ucwords($faq->translation->question) }}</p>
                </div>
            </div>
            <div class="col-md-3 col-lg-2 text-end">
                <div class="faq_btns">
                    <a href="javascript:void(0)" class="btn btn-outline-info btn-sm btnViewFaq" data-href="{{ route('faqs.show', $faq->uuid) }}" data-step="0" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Show"><i class="ri-eye-line"></i></a>
                    <a href="javascript:void(0)" class="btn btn-outline-success btn-sm btnEditFaq" data-href="{{ route('faqs.edit', $faq->uuid) }}" data-step="0" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Edit"><i class="ri-pencil-line"></i></a>
                    <a href="javascript:void(0)" class="btn btn-outline-danger btn-sm deleteFaqBtn" data-href="{{ route('faqs.destroy', $faq->uuid) }}" data-step="0" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Delete"><i class="ri-delete-bin-line"></i></a>
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq_collapse_{{$faq->id}}" aria-expanded="true" aria-controls="faq_collapse_{{$faq->id}}" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Expand"></button>
                </div>
            </div>
        </div>
        <div id="faq_collapse_{{$faq->id}}" class="accordion-collapse collapse {{-- {{ $key == 0 ? 'show' : '' }} --}}" aria-labelledby="faq_header_{{$faq->id}}"
            data-bs-parent="#accordion_faq">
            <div class="accordion-body">
                <div class="body_answer">
                    <h6>@lang('cruds.faq.fields.answer'):</h6>
                    <p>{{ ucwords($faq->translation->answer) }}</p>
                </div>
            </div>
        </div>
    </div>
@endforeach
