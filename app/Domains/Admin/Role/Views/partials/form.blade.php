<div class="card-body">
     <div class="form-group">
        <label for="name">@lang('cruds.role.fields.name') <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="name" name="name" value="{{ isset($role) ? $role->name : '' }}" required>
    </div>
    
    <div class="form-group in_label_style">
        <label for="permissions">@lang('cruds.role.fields.permission') <span class="text-danger">*</span></label>
        <div>
        @foreach($groupedPermissions as $module => $permissions)
            <div class="mb-3 border p-2">
                <!-- <h5 class="text-capitalize">{{ $module }}</h5> -->
                 {{ $module === 'faq' ? 'FAQ' : ucwords(str_replace('_', ' ', $module)) }}
                <div class="row">
                    @foreach($permissions as $permission)
                        <div class="col-md-3">
                            <div class="form-check">
                                <input
                                    type="checkbox"
                                    class="form-check-input"
                                    id="perm_{{ $permission->id }}"
                                    name="permissions[]"
                                    value="{{ $permission->id }}"
                                    {{ isset($role) && $role->permissions->contains($permission->id) ? 'checked' : '' }}
                                >
                                <label class="form-check-label" for="perm_{{ $permission->id }}">
                                    {{ str_replace( '_', ' ', ucfirst(str_replace($module . '_', '', $permission->title))) }}
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
        </div>
    </div>

</div>
<div class="card-footer">
    <button type="submit" class="btn btn-primary submitBtn">@lang('global.save')</button>
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">@lang('global.close')</button>
</div>