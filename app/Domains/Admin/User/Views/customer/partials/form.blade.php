<div class="card-body">
    <div class="row">
        <div class="form-group col-md-6">
            <label for="name">@lang('cruds.customer.fields.name') <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="name" name="name" value="{{ isset($customer) ? $customer->name : '' }}" required>
        </div>

        <div class="form-group col-md-6">
            <label for="email">@lang('cruds.customer.fields.email') </label>
            <input type="text" class="form-control" id="email" name="email" value="{{ isset($customer) ? $customer->email : '' }}" readonly>
        </div>
        <div class="form-group col-md-6">
            <label for="phone">@lang('cruds.customer.fields.phone') </label>
            <input type="text" class="form-control" id="phone" name="phone" value="{{ isset($customer) ? $customer->country_code.$customer->phone : '' }}" readonly>
        </div>
        <div class="form-group col-md-6">
            <label for="phone">@lang('cruds.customer.fields.gender') <span class="text-danger">*</span></label>
            <select class="form-control select2" id="gender" name="gender">
                <option value="">Select @lang('cruds.customer.fields.gender')</option>
                @foreach (config('constant.gender') as $key => $gender)
                    <option value="{{ $key }}" {{ isset($customer) && $customer->gender == $key ? 'selected' : '' }}>{{ $gender }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group col-md-6">
            <label for="phone">@lang('cruds.customer.fields.country') <span class="text-danger">*</span></label>
            <input type="hidden" name="country_id" value="{{ $countries->id }}">
            <input type="text" class="form-control" value="{{ $countries->name }}" readonly>


        </div>
        <div class="form-group col-md-6">
            <label for="phone">@lang('cruds.customer.fields.state') <span class="text-danger">*</span></label>
            <select name="state_id" class="form-control select2" id="state_id">
                <option value="">Select State</option>
                @foreach ($states as $state)
                    <option value="{{ $state->id }}" {{ $customer->state_id == $state->id ? 'selected' : '' }}>
                        {{ $state->title }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="form-group col-md-6">
            <label for="phone">@lang('cruds.customer.fields.city') <span class="text-danger">*</span></label>
            <select name="city_id" class="form-control select2" id="city_id">
                <option value="">Select City</option>
                @foreach ($cities as $city)
                    <option value="{{ $city->id }}" {{ $customer->city_id == $city->id ? 'selected' : '' }}>
                        {{ $city->title }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group col-md-12">
            <input type="hidden" id="user_image_check" name="user_image_check" />

            <label class="form-label">@lang('cruds.customer.fields.profile_image')</label>
            <input name="user_image" type="file" class="dropify" id="user_image" data-default-file=" {{ isset($customer) &&  $customer->profile_image_url ? $customer->profile_image_url : '' }}"  data-show-loader="true" data-errors-position="outside" data-allowed-file-extensions="jpeg png jpg PNG JPG" accept="image/jpeg, image/png, image/jpg, image/PNG, image/JPG" />
        </div>
    </div>
</div>
<div class="card-footer">
    <button type="submit" class="btn btn-primary submitBtn">@lang('global.save')</button>
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">@lang('global.close')</button>
</div>