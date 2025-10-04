@extends('layouts.auth_layout')
@section('title')
    {{ __('messages.register') }}
@endsection
@section('meta_content')
    - {{ __('messages.register') }} {{ __('messages.to') }} {{ getAppName() }}
@endsection
@section('page_css')
    <link rel="stylesheet" href="{{ mix('assets/css/simple-line-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
@endsection
@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="p-4 account-container w-100">
                <div class="card p-sm-4 p-3 login-group border-0">
                    @if ($errors->any())
                        <div class="alert alert-danger text-center mt-2">{{ $errors->first() }}</div>
                    @endif
                    <div class="card-body p-1">
                        <form method="post" action="{{ route('register') }}" {{-- id="registerForm" --}}>
                            {{ csrf_field() }}
                            <div class="d-flex justify-content-center">
                                <img class="navbar-brand-minimized" src="{{ getMainLogoUrl() }}" alt="Infyom Logo" width="200" alt="{{ config('app.name') }}">
                            </div>
                            <h1 class="login-group__title mb-2 text-success text-center">{{ __('রেজিস্টার') }}</h1>
                            <p class="text-muted text-center login-group__sub-title mb-3">{{ __('একাউন্ট তৈরি করুন') }}</p>
                            <div class="form-group mb-4 login-group__sub-title">
                                {!! Form::label('name', __('ফুল নাম') . ':') !!}<span class="red">*</span>
                                <input type="text" class="form-control login-group__input" name="name" value="{{ old('name') }}" placeholder="{{ __('ফুল নাম') }}" id="name" required>
                            </div>
                            <div class="form-group mb-4 login-group__sub-title">
                                {!! Form::label('login', __('ফোন নম্বর') . ':') !!}<span class="red">*</span>
                                <input type="text" class="form-control login-group__input" name="login" value="{{ old('login') }}" placeholder="{{ __('ফোন নম্বর') }}" id="login" required>
                            </div>
                            <div class="form-group mb-4 login-group__sub-title position-relative">
                                {!! Form::label('password', __('পাসওয়ার্ড') . ':') !!}<span class="red">*</span>
                                <i class="fa fa-question-circle ms-2 question-type-open cursor-pointer" data-bs-toggle="tooltip" data-bs-placement="top" title="Minimum 8 character required, White space is not allowed"></i>
                                <input type="password" class="form-control login-group__input" name="password" placeholder="{{ __('পাসওয়ার্ড') }}" id="password" onkeypress="return avoidSpace(event)" required data-toggle="password">
                                <span class="position-absolute d-flex align-items-center top-0 bottom-0 end-0 me-4 input-icon input-password-hide cursor-pointer text-gray-600">
                                    <i class="fa fa-eye-slash"></i>
                                </span>
                            </div>
                            <div class="form-group mb-4 login-group__sub-title position-relative">
                                {!! Form::label('confirm_password', __('কনফার্ম পাসওয়ার্ড') . ':') !!}<span class="red">*</span>
                                <i class="fa fa-question-circle ms-2 question-type-open cursor-pointer" data-bs-toggle="tooltip" data-bs-placement="top" title="Minimum 8 character required, White space is not allowed"></i>
                                <input type="password" name="password_confirmation" class="form-control login-group__input" placeholder="{{ __('কনফার্ম পাসওয়ার্ড') }}" data-toggle="password" id="password_confirmation" onkeypress="return avoidSpace(event)" required>
                                <span class="position-absolute d-flex align-items-center top-0 bottom-0 end-0 me-4 input-icon input-password-hide cursor-pointer text-gray-600">
                                    <i class="fa fa-eye-slash"></i>
                                </span>
                            </div>
                            <button type="submit" {{-- id="registerBtn" --}} class="btn btn-success btn-block btn-flat mb-4 login-group__register-btn">{{ __('রেজিস্টার') }}</button>
                            <div class="text-center">
                                <a href="{{ url('/login') }}" class="text-center back-to-login__btn text-decoration-none">{{ __('আগে থেকেই মেম্বার আছেন?') }}</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('page_js')
    <script>
        let tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        let tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        })
    </script>
@endsection
