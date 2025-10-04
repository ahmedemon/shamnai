<div class="row">
    <div class="col-sm-12">
        <div class="alert alert-danger" style="display: none" id="validationErrorsBox"></div>
    </div>
    <div class="col-sm-12 d-flex flex-sm-row flex-column align-items-center">
        <div class="form-group">
            <div class="profile__inner m-auto">
                <div class="text-center profile__img-wrapper">
                    <img src="{{ isset($user->photo_url) ? $user->photo_url : getDefaultAvatar() }}" alt="" id="upload-photo-img">
                </div>
                <div class="text-center mt-2 user__upload-btn">
                    <label class="btn profile__update-label">
                        ছবি আপলোড করুন
                        <input id="upload-photo" class="d-none" name="photo" type="file" accept="image/*">
                    </label>
                </div>
            </div>
        </div>
        <div class="row">
            <!-- Name Field -->
            <div class="form-group col-lg-6 login-group__sub-title">
                {!! Form::label('name', 'পূর্ণ নাম:') !!}<span class="red">*</span>
                {!! Form::text('name', null, ['class' => 'form-control login-group__input', 'id' => 'name', 'required', 'placeholder' => 'পূর্ণ নাম']) !!}
            </div>
            <!-- Phone Field -->
            <div class="form-group col-lg-6 login-group__sub-title">
                {!! Form::label('phone', 'ফোন:') !!}
                {!! Form::text('phone', null, ['class' => 'form-control login-group__input', 'id' => 'phone', 'placeholder' => 'ফোন']) !!}
            </div>
            <!-- Email Field -->
            <div class="form-group col-12 login-group__sub-title">
                {!! Form::label('email', 'ইমেইল:') !!}<span class="red">*</span>
                {!! Form::email('email', null, ['class' => 'form-control login-group__input', 'id' => 'email', 'required', 'placeholder' => 'ইমেইল']) !!}
            </div>
        </div>
    </div>
    <div class="col-sm-12">
        <!-- Bio Field -->
        <div class="form-group login-group__sub-title">
            {!! Form::label('bio', 'জীবনী:') !!}
            {!! Form::textarea('about', null, ['class' => 'form-control user__bio login-group__input', 'rows' => 3, 'id' => 'about', 'placeholder' => 'জীবনী']) !!}
        </div>
        <div class="row">
            <div class="form-group col-sm-6">
                <label class="login-group__sub-title">লিঙ্গ:</label><span class="red">*</span>
                <div class="d-flex login-group__input align-items-center">
                    <div class="custom-control custom-radio mx-2">
                        <input type="radio" class="custom-control-input" id="male" name="gender" value="{{ \App\Models\User::MALE }}" required> <label class="custom-control-label" for="male">
                            পুরুষ
                        </label>
                    </div>
                    <div class="custom-control custom-radio mx-2">
                        <input type="radio" class="custom-control-input" id="female" name="gender" value="{{ \App\Models\User::FEMALE }}" required> <label class="custom-control-label" for="female">
                            মহিলা
                        </label>
                    </div>
                </div>
            </div>
            <div class="form-group col-sm-6">
                <label class="login-group__sub-title">গ্রুপের গোপনীয়তা:</label><span class="red">*</span>
                <div class="d-flex login-group__input align-items-center">
                    <div class="custom-control custom-radio mx-2">
                        <input type="radio" class="custom-control-input" id="privacyPrivate" name="privacy" value="0" required>
                        <label class="custom-control-label" for="privacyPrivate">
                            ব্যক্তিগত:
                            <i class="fa fa-question-circle ms-2 question-type-open cursor-pointer" data-bs-toggle="tooltip" data-bs-placement="top" title='সব সদস্য গ্রুপে বার্তা পাঠাতে পারবেন'></i>
                        </label>
                    </div>
                    <div class="custom-control custom-radio mx-2">
                        <input type="radio" class="custom-control-input" id="privacyPublic" name="privacy" value="1" required> <label class="custom-control-label" for="privacyPublic">
                            সর্বজনীন:
                            <i class="fa fa-question-circle ms-2 question-type-open cursor-pointer" data-bs-toggle="tooltip" data-bs-placement="top" title='সব সদস্য গ্রুপে বার্তা পাঠাতে পারবেন'></i>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Is Active Field -->
            <div class="form-group col-sm-6 login-group__sub-title">
                {!! Form::label('is_active', 'সক্রিয় কি:') !!}<span class="red">*</span>
                {!! Form::select('is_active', [1 => 'সক্রিয়', 0 => 'নিষ্ক্রিয়'], isset($user->is_active) ? $user->is_active : [], ['class' => 'form-select form-control login-group__input', 'id' => 'is_active', 'required']) !!}
            </div>
            <!-- Role Field -->
            <div class="form-group col-sm-6 login-group__sub-title">
                {!! Form::label('role', 'ভূমিকা:') !!}<span class="red">*</span>
                {!! Form::select('role_id', $roles, isset($user->role_id) ? $user->role_id : [], ['class' => 'form-select form-control login-group__input', 'placeholder' => 'ভূমিকা নির্বাচন করুন', 'id' => 'role_id', 'required']) !!}
            </div>
        </div>
        <div class="row">
            <div class="form-group col-sm-6 login-group__sub-title">
                <div class="">
                    {!! Form::label('password', 'পাসওয়ার্ড:') !!}<span class="red">*</span>
                    <i class="fa fa-question-circle ms-2 question-type-open cursor-pointer" data-bs-toggle="tooltip" data-bs-placement="top" title="পাসওয়ার্ড অবশ্যই বৈধ হতে হবে"></i>
                </div>
                <input type="password" name="password" class="form-control login-group__input" onkeypress="return avoidSpace(event)" required placeholder="পাসওয়ার্ড">
            </div>
            <div class="form-group col-sm-6 login-group__sub-title">
                <div class="">
                    {!! Form::label('password', 'পাসওয়ার্ড নিশ্চিত করুন:') !!}<span class="red">*</span>
                    <i class="fa fa-question-circle ms-2 question-type-open cursor-pointer" data-bs-toggle="tooltip" data-bs-placement="top" title="পাসওয়ার্ড অবশ্যই বৈধ হতে হবে"></i>
                </div>
                <input type="password" name="password_confirmation" class="form-control login-group__input" onkeypress="return avoidSpace(event)" required placeholder="পাসওয়ার্ড নিশ্চিত করুন">
            </div>
        </div>
    </div>
    <!-- Submit Field -->
    <div class="text-start form-group col-sm-12">
        {{ Form::button('সংরক্ষণ করুন', ['type' => 'submit', 'class' => 'btn btn-primary', 'id' => 'createBtnSave', 'data-loading-text' => "<span class='spinner-border spinner-border-sm'></span> প্রক্রিয়াকরণ..."]) }}
        <button type="button" class="btn btn-secondary ms-1" data-bs-dismiss="modal">বাতিল</button>
    </div>
</div>
