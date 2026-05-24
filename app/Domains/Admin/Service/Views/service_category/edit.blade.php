<div class="modal fade edit_modal" id="editServiceCategory" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-modal="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel">@lang('global.edit') @lang('cruds.service_category.title_singular')</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editServiceCategoryForm" data-href="{{route('service-categories.update', $serviceCategory->uuid)}}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    @include('Service::service_category.partials.form')
                </form>
            </div>
        </div>
    </div>
</div>