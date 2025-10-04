@extends('layouts.auth_layout')
@section('title')
    পাসওয়ার্ড ভুলে গেছেন
@endsection
@section('meta_content')
    - পাসওয়ার্ড রিসেট লিঙ্কের জন্য অনুরোধ
@endsection
@section('page_css')
    <link rel="stylesheet" href="{{ mix('assets/css/simple-line-icons.css') }}">
@endsection
@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="p-4 account-container w-100">
                <div class="card p-sm-4 p-3 login-group border-0">
                    <div class="card-body p-1">
                        @include('flash::message')
                        <form method="post" action="{{ url('/password/email') }}" id="forgetPasswordForm">
                            {{ csrf_field() }}
                            <h1 class="login-group__title mb-3">আপনি কি পাসওয়ার্ড ভুলে গেছেন?</h1>
                            <p class="text-muted login-group__sub-title mb-4">পাসওয়ার্ড রিসেট করতে আপনার ইমেইল ঠিকানা লিখুন</p>
                            <div class="input-group mb-4">
                                <input type="email" class="form-control login-group__input {{ $errors->has('email') ? 'is-invalid' : '' }}" name="email" value="{{ old('email') }}" id="email" placeholder="ইমেইল" required>
                                @if ($errors->has('email'))
                                    <span class="invalid-feedback">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </span>
                                @endif
                            </div>
                            <div class="d-flex justify-content-between align-items-center flex-wrap forgot-pw-block">
                                <a href="{{ url('/login') }}" class="text-center back-to-login__btn text-decoration-none">লগইন পেজে ফিরে যান</a>
                                <button type="button" id="forgetPasswordBtn" class="btn btn-primary login-group__register-btn float-end ms-auto">
                                    <i class="fa fa-btn fa-envelope me-2"></i> পাসওয়ার্ড রিসেট করুন
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
