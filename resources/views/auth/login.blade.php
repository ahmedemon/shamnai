@extends('layouts.auth_layout')
@section('title')
    {{ __('messages.login') }}
@endsection
@section('meta_content')
    - {{ __('messages.login') }} {{ __('messages.to') }} {{ getAppName() }}
@endsection
@section('css')
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
@endsection
@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="p-4 account-container w-100">
                <div class="card-group login-group overflow-hidden">
                    <div class="card p-sm-2 mb-0 login-group__card">
                        <div class="card-body login-group__login-body">
                            @if ($errors->any())
                                <div class="alert alert-danger text-center mt-2">{{ $errors->first() }}</div>
                            @endif
                            @if (Session::has('error'))
                                <div class="alert alert-danger">{{ Session::get('error') }}</div>
                            @endif
                            @if (Session::has('success'))
                                <div class="alert alert-success">{{ Session::get('success') }}</div>
                            @endif
                            <form method="post" action="{{ url('/login') }}" {{-- id="loginForm" --}} class="login-group__form">
                                {{ csrf_field() }}
                                <div class="d-flex justify-content-center">
                                    <img class="navbar-brand-minimized" src="{{ getMainLogoUrl() }}" alt="Infyom Logo" width="200" alt="{{ config('app.name') }}">
                                </div>
                                <h1 class="login-group__title mb-2 text-center text-success">{{ __('লগিন') }}</h1>
                                <div class="d-flex justify-content-center pb-2">
                                    <span class="me-2 login-group__sub-title">এখানে নতুন?</span>
                                    <a class="login-group__sub-title register-link active d-flex justify-content-center" href="{{ url('/register') }}">{{ __('রেজিস্টার করুন') }}</a>
                                </div>
                                <p class="text-muted login-group__sub-title mb-4 text-center">{{ __('আপনার একাউন্টে লগিন করুন') }}</p>
                                <div class="form-group mb-4 login-group__sub-title">
                                    {!! Form::label('login', __('ফোন নম্বর') . ':') !!}<span class="red">*</span>
                                    <input type="text" class="form-control login-group__input" name="login" value="{{ Cookie::get('login') !== null ? Cookie::get('login') : old('login') }}" placeholder="{{ __('ফোন নম্বর') }}" id="login" required>
                                </div>
                                <div class="form-group mb-4 login-group__sub-title position-relative">
                                    {!! Form::label('password', __('পাসওয়ার্ড') . ':') !!}<span class="red">*</span>
                                    <input type="password" class="form-control login-group__input" placeholder="{{ __('পাসওয়ার্ড') }}" name="password" id="password" value="{{ Cookie::get('password') !== null ? Cookie::get('password') : null }}" onkeypress="return avoidSpace(event)" required data-toggle="password">
                                    <span class="position-absolute d-flex align-items-center top-0 bottom-0 end-0 me-4 input-icon input-password-hide cursor-pointer text-gray-600">
                                        <i class="fa fa-eye-slash"></i>
                                    </span>
                                </div>
                                <div class="input-group mb-3 justify-content-between">
                                    <div class="checkbox login-group__checkbox">
                                        <label class="d-flex align-items-center">
                                            <input type="checkbox" name="remember" class="me-2" {{ Cookie::get('remember') !== null ? 'checked' : '' }}> {{ __('আমাকে মনে করুন') }}
                                        </label>
                                    </div>
                                    <div class="text-end d-flex justify-content-end">
                                        <a class="btn btn-link px-0 py-0 login-group__sub-title register-link text-decoration-none" href="{{ url('/password/reset') }}">
                                            {{ __('ফরগট পাসওয়ার্ড?') }}
                                        </a>
                                    </div>
                                </div>
                                <div class="row flex-sm-row flex-column">
                                    <div class="col-12">
                                        <button class="btn btn-success w-100 login-group__btn" type="submit" {{-- id="loginBtn" --}}>{{ __('লগিন') }}</button>
                                    </div>

                                </div>
                            </form>
                            @if ((!empty(config('services.google.client_id')) && !empty(config('services.google.client_secret')) && !empty(config('services.google.redirect'))) || (!empty(config('services.facebook.client_id')) && !empty(config('services.facebook.client_secret')) && !empty(config('services.facebook.redirect'))))
                                <div class="login-group__line my-5 w-100 d-flex justify-content-center">
                                    <span class="d-flex text-muted justify-content-center align-items-center">Sign In With</span>
                                </div>
                                <div class="row mt-2 justify-content-around w-100 mx-auto flex-sm-row flex-column">
                                    @if (!empty(config('services.google.client_id')) && !empty(config('services.google.client_secret')) && !empty(config('services.google.redirect')))
                                        <div class="mb-sm-0 mb-3 col-sm-6 col-12 ps-md-1 ps-0 pe-md-2 pe-sm-1 pe-0">
                                            <div class="login-group__rounded py-2 px-3">
                                                <img src="{{ asset('assets/images/search.png') }}" class="login-group__login-icon">
                                                <a href="{{ url('/login/google') }}" class="text-decoration-none login-group__hover">
                                                    {{ __('messages.login_with_google') }}</a>
                                            </div>
                                        </div>
                                    @endif
                                    @if (!empty(config('services.facebook.client_id')) && !empty(config('services.facebook.client_secret')) && !empty(config('services.facebook.redirect')))
                                        <div class="col-sm-6 col-12 ps-md-2 ps-sm-1 ps-0 pe-md-1 pe-0">
                                            <div class="login-group__rounded py-2 px-3">
                                                <img src="{{ asset('assets/images/facebook.png') }}" class="login-group__login-icon">
                                                <a href="{{ url('/login/facebook') }}" class="text-decoration-none login-group__hover">
                                                    {{ __('messages.login_with_facebook') }}
                                                </a>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="card text-white bg-primary py-5 d-md-down-none text-center d-none">
                        <div class="row card-body text-center h-100">
                            <div class="col-12 sign-up-div">
                                <h1 class="login-group__signup-text">{{ __('messages.sign_up') }}</h1>
                                <p class="login-group__signup-subtext mt-4">{{ __('messages.sign_up_msg') }}</p>
                                <a class="btn btn-primary active mt-3 py-2 mt-4 d-flex justify-content-center" href="{{ url('/register') }}">{{ __('messages.register_now!') }}</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
