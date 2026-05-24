<div class="card-body">
    <div class="row">
        <div class="form-group col-md-6">
            <label for="name">@lang('cruds.professional.fields.name') <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="name" name="name" value="{{ isset($professional) ? $professional->name : '' }}" required>
        </div>

        <div class="form-group col-md-6">
            <label for="email">@lang('cruds.professional.fields.email')</label>
            <input type="text" class="form-control" id="email" name="email" value="{{ isset($professional) ? $professional->email : '' }}" readonly>
        </div>
        <div class="form-group col-md-6">
            <label for="phone">@lang('cruds.professional.fields.phone')</label>
            <input type="text" class="form-control" id="phone" name="phone" value="{{ isset($professional) ? $professional->country_code.$professional->phone : '' }}" readonly>
        </div>
        <div class="form-group col-md-6">
            <label for="gender">@lang('cruds.professional.fields.gender') <span class="text-danger">*</span></label>
            <select class="form-control select2" id="gender" name="gender">
                <option value="">Select @lang('cruds.professional.fields.gender')</option>
                @foreach (config('constant.gender') as $key => $gender)
                <option value="{{ $key }}" {{ isset($professional) && $professional->gender == $key ? 'selected' : '' }}>{{ $gender }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group col-md-6">
            <label for="about">@lang('cruds.professional.fields.about') <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="about" name="about" value="{{ isset($professional) ? $professional->about : '' }}" required>
        </div>
        <div class="form-group col-md-6">
            <label for="experience">@lang('cruds.professional.fields.experience') <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="experience" name="experience" value="{{ isset($professional) ? $professional->experience : '' }}" required>
        </div>
        <div class="form-group col-md-6">
            <label for="price_type">@lang('cruds.professional.fields.price_type') <span class="text-danger">*</span></label>
            <select class="form-control select2" id="price_type" name="price_type">
                <option value="">Select @lang('cruds.professional.fields.price_type')</option>
                @foreach (config('constant.price_type') as $key => $price_type)
                <option value="{{ $key }}" {{ isset($professional) && $professional->price_type == $key ? 'selected' : '' }}>{{ $price_type }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group col-md-6">
            <label for="price">@lang('cruds.professional.fields.price') <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="price" name="price" value="{{ isset($professional) ? $professional->price : '' }}" required>
        </div>

        <!-- Service Category -->
         <div class="form-group col-md-6">
            <label for="service_category">@lang('cruds.professional.fields.service_category')<span class="text-danger">*</span></label>
            <select class="form-control select2" id="service_category" name="service_category[]" multiple>
                <option value="">Select @lang('cruds.professional.fields.service_category')</option>
               @foreach ($serviceCategories as $category)
                <option value="{{ $category->id }}" {{ in_array($category->id, $selectedCategories) ? 'selected' : '' }}>{{  optional($category->translation)->name }}</option>
                @endforeach
            </select>
        </div>
     
        <!-- Favorite Place -->
        {{-- <div class="form-group col-md-6">
            <label for="favorite_place">@lang('cruds.professional.fields.favorite_place')<span class="text-danger">*</span></label>
            <select class="form-control select2" id="favorite_place" name="favorite_place[]" multiple>
                <option value="">Select @lang('cruds.professional.fields.favorite_place')</option>
                @foreach ($favoritePlaces as $place)
                <option value="{{ $place->id }}" {{ in_array($place->id, $selectedPlaces) ? 'selected' : '' }}>{{  optional($place->translation)->name }}</option>
                @endforeach
            </select>
        </div> --}}

        <div class="form-group col-md-6">
            <label for="countrt_id">@lang('cruds.professional.fields.country') <span class="text-danger">*</span></label>
            <input type="hidden" name="country_id" value="{{ $countries->id }}">
            <input type="text" class="form-control" value="{{ $countries->name }}" readonly>
        </div>
        <div class="form-group col-md-6">
            <label for="phone">@lang('cruds.professional.fields.state') <span class="text-danger">*</span></label>
            <select name="state_id" class="form-control select2" id="state_id">
                <option value="">Select State</option>
                @foreach ($states as $state)
                    <option value="{{ $state->id }}" {{ $professional->state_id == $state->id ? 'selected' : '' }}>
                        {{ $state->title }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="form-group col-md-6">
            <label for="phone">@lang('cruds.professional.fields.city') <span class="text-danger">*</span></label>
            <select name="city_id" class="form-control select2" id="city_id">
                <option value="">Select City</option>
                @foreach ($cities as $city)
                    <option value="{{ $city->id }}" {{ $professional->city_id == $city->id ? 'selected' : '' }}>
                        {{ $city->title }}
                    </option>
                @endforeach
            </select>
        </div>
         <div class="form-group col-md-12">
            <input type="hidden" id="user_image_check" name="user_image_check" />

            <label class="form-label">@lang('cruds.professional.fields.profile_image')</label>
            <input name="user_image" type="file" class="dropify" id="user_image" data-default-file=" {{ isset($professional) &&  $professional->profile_image_url ? $professional->profile_image_url : '' }}"  data-show-loader="true" data-errors-position="outside" data-allowed-file-extensions="jpeg png jpg PNG JPG" accept="image/jpeg, image/png, image/jpg, image/PNG, image/JPG" />
        </div>
    </div>
</div>
<div class="card-footer">
    <button type="submit" class="btn btn-primary submitBtn">@lang('global.save')</button>
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">@lang('global.close')</button>
</div>