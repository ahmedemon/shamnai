@extends('layouts.app')
@section('title')
    প্রোফাইল সম্পাদনা করুন
@endsection
@section('content')
    <div class="page-container">
        <div class="profile bg-white">
            <h1 class="page__heading text-center mb-4">প্রোফাইল সম্পাদনা করুন</h1>
            {!! Form::open(['id' => 'editProfileForm', 'files' => true]) !!}
            <div class="profile__inner m-auto">
                <div class="edit-profile-card w-100 mb-5 position-relative">
                    <div class="profile__img-wrapper mb-4 border">
                        <img src="{{ getLoggedInUser()->photo_url }}" alt="" id="upload-photo-img">
                    </div>
                    <div class="text-center mb-4 edit-profile-card__btn">
                        <label class="btn profile__update-label">ছবি আপলোড করুন
                            <input id="upload-photo" class="d-none" name="photo" type="file" accept="image/*">
                        </label>
                        @if (!Str::contains(getLoggedInUser()->getOriginal('photo_url'), 'ui-avatars.com') && !Str::contains(getLoggedInUser()->getOriginal('photo_url'), 'assets'))
                            <label>
                                <button class="btn btn-danger mb-2 remove-profile-img ms-1">প্রোফাইল ছবি সরান</button>
                            </label>
                        @endif
                    </div>
                </div>
                <div class="alert alert-danger w-100" style="display: none" id="editProfileValidationErrorsBox"></div>
                <div class="form-group bordered-input w-100">
                    <label for="user-name" class="mb-2 login-group__sub-title">নাম:<span class="profile__required">*</span></label>
                    <input type="text" class="profile__name login-group__input form-control" id="user-name" aria-describedby="User name" placeholder="নাম" value="{{ htmlspecialchars_decode(getLoggedInUser()->name) ?? '' }}" name="name" required>
                </div>
                <div class="form-group bordered-input w-100">
                    <label for="email" class="mb-2 login-group__sub-title">ইমেইল:<span class="profile__required">*</span></label>
                    <input type="email" class="profile__email login-group__input form-control" id="email" aria-describedby="User email" placeholder="ইমেইল" value="{{ getLoggedInUser()->email }}" name="email" required>
                </div>
                <div class="form-group bordered-input w-100">
                    <label for="about" class="mb-2 login-group__sub-title">জীবনী:</label>
                    <textarea class="profile__email login-group__input form-control" id="about" rows="3" name="about" placeholder="জীবনী">{{ htmlspecialchars_decode(Auth::user()->about) ?? '' }}</textarea>
                </div>
                <div class="form-group bordered-input w-100">
                    <label for="phone" class="mb-2 login-group__sub-title">
                        ফোন:</label>
                    <input type="tel" class="profile__phone form-control login-group__input" id="phone" aria-describedby="User phone no" placeholder="ফোন নম্বর" name="phone" value="{{ getLoggedInUser()->phone }}">
                </div>
                @php
                    $isSubscribed = getLoggedInUser()->is_subscribed;
                @endphp
                <div class="form-group w-100">
                    <div class="form-group w-100">
                        <label class="mb-2 login-group__sub-title">গোপনীয়তা:</label>
                        <div class="d-flex login-group__input align-items-center">
                            <div class="custom-control custom-radio mx-2">
                                <input type="radio" class="custom-control-input" id="privacyPrivate" name="privacy" value="0" @if (getLoggedInUser()->privacy == 0) checked @endif> <label class="custom-control-label" for="privacyPrivate">
                                    ব্যক্তিগত
                                    <i class="fa fa-question-circle ms-2 question-type-open cursor-pointer" data-bs-toggle="tooltip" data-bs-placement="top" title="শুধুমাত্র আমার পরিচিতরা চ্যাট করতে পারবে"></i>
                                </label>
                            </div>
                            <div class="custom-control custom-radio mx-2">
                                <input type="radio" class="custom-control-input" id="privacyPublic" name="privacy" value="1" @if (getLoggedInUser()->privacy == 1) checked @endif> <label class="custom-control-label" for="privacyPublic">
                                    সর্বজনীন
                                    <i class="fa fa-question-circle ms-2 question-type-open cursor-pointer" data-bs-toggle="tooltip" data-bs-placement="top" title="যে কেউ আমার সাথে চ্যাট করতে পারবে"></i>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="form-group w-100">
                        <label class="mb-2 login-group__sub-title">লিঙ্গ:</label>
                        <div class="d-flex login-group__input align-items-center">
                            <div class="custom-control custom-radio mx-2">
                                <input type="radio" class="custom-control-input" id="male" name="gender" value="{{ \App\Models\User::MALE }}" @if (getLoggedInUser()->gender == \App\Models\User::MALE) checked @endif>
                                <label class="custom-control-label" for="male">পুরুষ</label>
                            </div>
                            <div class="custom-control custom-radio mx-2">
                                <input type="radio" class="custom-control-input" id="female" name="gender" value="{{ \App\Models\User::FEMALE }}" @if (getLoggedInUser()->gender == \App\Models\User::FEMALE) checked @endif>
                                <label class="custom-control-label" for="female">নারী</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group bordered-input w-100">
                    <div class="form-group ps-0 d-flex align-items-center">
                        {!! Form::checkbox('is_subscribed', 1, $isSubscribed, ['id' => 'webNotification', 'class' => 'not-checkbox custom-checked mr-1']) !!}
                        &nbsp;<lable for="is_subscribed" class="mb-0">ওয়েব অ্যাপ্লিকেশন বিজ্ঞপ্তি সক্রিয় করুন</lable>
                    </div>
                </div>
                <div class="d-flex w-100">
                    {!! Form::button('সংরক্ষণ করুন', ['type' => 'submit', 'class' => 'btn btn-primary me-2 primary-btn', 'id' => 'btnEditSave', 'data-loading-text' => "<span class='spinner-border spinner-border-sm'></span> প্রক্রিয়াকরণ"]) !!}
                    <a class="btn btn-secondary" id="cancelGroupModal" href="{{ url('conversations') }}">বাতিল করুন</a>
                </div>
            </div>
            {!! Form::close() !!}
        </div>
    </div>
@endsection
