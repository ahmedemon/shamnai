<!DOCTYPE html>
<html>

<head>
    <base href="./">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>@yield('title') | {{ getAppName() }} - Fun & Secure Chatting App for Friends & Loved Ones</title>

    <link rel="icon" href="{{ getThumbLogoUrl() }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ getThumbLogoUrl() }}" type="image/x-icon">

    <meta name="description" content="Sweet Messaging is a fast, secure, and user-friendly chatting app designed for fun conversations with friends and loved ones. Share messages, emojis, and moments with ease - anytime, anywhere.">
    <meta name="keywords" content="Sweet Messaging, Chat App, Secure Chat, Fun Chat, Messaging, Emojis, Friends, Loved Ones, Real-time, Group Chat, Private Chat, Online Chat, Social, Communication, Mobile Chat, Web Chat">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- PWA  -->
    <meta name="theme-color" content="#009ef7" />
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <!-- Bootstrap 4.1.3 -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.2/css/select2.min.css">
    <link rel="stylesheet" href="{{ mix('assets/css/coreui.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/icheck/skins/all.css') }}">
    <link rel="stylesheet" href="{{ asset('css/datetime-picker.css') }}" />
    <link rel="stylesheet" href="{{ mix('assets/css/jquery.toast.min.css') }}">
    <script src="{{ mix('assets/js/jquery.min.js') }}"></script>
    <script src="https://cdn.onesignal.com/sdks/OneSignalSDK.js" async=""></script>
    @if (getLoggedInUser()->is_subscribed)
        @include('layouts.one_signal')
    @endif
    @livewireStyles
    @routes
    <link rel="stylesheet" href="{{ mix('assets/css/font-awesome.css') }}">
    <link rel="stylesheet" href="{{ asset('css/emojionearea.min.css') }}">
    @yield('page_css')
    <link rel="stylesheet" href="{{ mix('assets/css/style.css') }}">
    @yield('css')
    <link rel="stylesheet" href="{{ mix('assets/css/custom-style.css') }}">
    <link href="https://fonts.maateen.me/solaiman-lipi/font.css" rel="stylesheet">
    <style>
        body, p, h1, h2, h3, h4, h5, h6, label, span {
            font-family: 'SolaimanLipi', sans-serif !important;
        }

        .chat__area-text {
            height: 60px !important;
        }

        .chat__inner {
            height: calc(100vh - 55px) !important;
        }

        .chat__person-box:before {
            background-color: #085485 !important;
        }
        .chat__person-box-msg-time::after {
            background-color: #085485 !important;
        }
        .chat__person-box--active:after {
            border-right: 10px solid #085485 !important;
        }
        .chat__tab-nav .nav-item a.active, .chat__tab-nav .nav-item a.active:focus {
            border-bottom-color: #19b0c3 !important;
        }
        .nav-link.active {
            background-color: #085485 !important;
            color: white !important;
        }
        .nav-link {
            color: #000 !important;
        }

        .chat__area-form .emojionearea.emojionearea-inline>.emojionearea-editor {
            top: 5px !important;
            margin: 3px 12px 3px 10px !important;
        }

        .chat__area-wrapper {
            background-color: transparent !important;
            background-image: url('{{ asset('chat-icon/whatsapp-bg.png') }}') !important;
            backdrop-filter: contrast(0.95);
        }

        .sidebar-nav {
            background-color: #085485;
            border-right: 1px solid #dee2e6;
        }

        .sidebar .sidebar-inner-header {
            background-color: #085485 !important;
        }
        .navbar-brand-minimized {
            filter: drop-shadow(2px 2px 2px #ffffff);
        }
        .nav-link.active {
            background-color: #19b0c3 !important;
            color: white !important;
        }

        .dropdown-header{
            background-color: #19b0c3 !important;
        }

        .sidebar-nav .nav-link span {
            color: white !important;
        }
        .avatar-name {
            color: #085485 !important;
        }
        .emojionearea {
            width: 98.8% !important;
            margin-left: 30px !important;
        }
        @media (max-width: 768px) {
            .emojionearea {
                width: 92.8% !important;
            }
        }
        .emojionearea-button {
            left: -32px !important;
        }
        .emojionearea .emojionearea-picker.emojionearea-picker-position-top {
            right: none !important;
            left: 0px !important;
        }

        .emojionearea .emojionearea-picker.emojionearea-picker-position-top .emojionearea-wrapper:after {
            right: none !important;
            left: 20px !important;
        }

        .media-wrapper audio, .media-wrapper {
            border: 1px solid #d6d6d6 !important;
            border-radius: 100px !important;
            height: 45px;
        }
        .chat-conversation__sender .chat-conversation__bubble, .chat-conversation__receiver .chat-conversation__bubble {
            background-color: #ffffff !important;
            color: white !important;
        }
        .chat-time{
            color: black !important;
        }
        .conversation-reply-text {
            color: black !important;
        }

        .profile__update-label, #btnEditSave, #btnCreateSave, #setUserStatus {
            background-color: #1ab1c4 !important;
        }
    </style>
</head>

<body class="app header-fixed sidebar-fixed aside-menu-fixed sidebar-lg-show">
    <header class="app-header navbar">
        <button class="navbar-toggler sidebar-toggler d-lg-none me-auto {{ Auth::user()->is_super_admin ? '' : 'd-none' }}" type="button" data-toggle="sidebar-show">
            <img src="{{ asset('chat-icon/toggle.png') }}" class="bg-secondary rounded-sm p-1" aria-hidden="true" alt="" width="30" class="me-2">
        </button>
        <button class="navbar-toggler sidebar-toggler d-md-down-none {{ Auth::user()->is_super_admin ? '' : 'd-none' }}" type="button" data-toggle="sidebar-lg-show">
            <img src="{{ asset('chat-icon/toggle.png') }}" class="bg-secondary rounded-sm p-1" aria-hidden="true" alt="" width="30" class="me-2">
        </button>
        <ul class="nav navbar-nav ms-auto">
            <li class="nav-item dropdown notification">
                <a class="nav-link notification__icon" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-bell"></i>
                    <span class="totalNotificationCount" data-total_count="0"></span>
                </a>
                <div class="dropdown-menu dropdown-menu-right notification__popup">
                    <div class="dropdown-header text-center">
                        <div class="header-heading">
                            <strong>বিজ্ঞপ্তি</strong>
                            <span class="totalNotificationCount" data-total_count="0" style="display: none"></span>
                        </div>
                        <div class="header-button">
                            <a href="#" class="read-all-notification">সবগুলো পড়ুন</a>
                        </div>
                    </div>
                    <a class="dropdown-item read" id="noNewNotification">
                        এখনও কোনো বিজ্ঞপ্তি নেই
                    </a>
                </div>
            </li>
            {{-- <li class="dropdown language-menu no-hover me-3">
                <a href="#" class="dropdown-toggle text-success text-decoration-none" data-bs-toggle="dropdown" role="button">
                    {{ strtoupper(getCurrentLanguageName()) }}&nbsp;
                    <span class="caret"></span>
                </a>
                <div class="dropdown-menu dropdown-menu-right dropdown-right" role="menu">
                    @foreach (getUserLanguages() as $key => $value)
                        <span class="language-item"><a href="javascript:void(0)" class="changeLanguage dropdown-item" data-prefix-value="{{ $key }}">{{ $value }}</a></span>
                    @endforeach
                </div>
            </li> --}}
            <li class="nav-item dropdown">
                <a class="nav-link avatar-name" style="margin-right: 10px" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">
                    <span class="profile-name">{{ htmlspecialchars_decode(getLoggedInUser()->name) ?? '' }}</span>
                    <img class="img-avatar" src="{{ getLoggedInUser()->photo_url }}" alt="InfyOm">
                </a>
                <div class="dropdown-menu dropdown-menu-right">
                    <div class="dropdown-header text-center dropdown-text">
                        <strong>অ্যাকাউন্ট</strong>
                    </div>
                    <a class="dropdown-item" href="{{ url('/profile') }}">
                        <i class="fa fa-user"></i>প্রোফাইল সম্পাদনা</a>
                    <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#changePasswordModal"><i class="fa fa-lock"></i>পাসওয়ার্ড পরিবর্তন করুন</a>
                    @if (session('impersonated_by'))
                        <a class="dropdown-item" href="{{ route('impersonate.userLogout') }}">
                            <i class="fa fa-external-link"></i>অ্যাডমিনে ফিরে যান</a>
                    @endif
                    <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#setCustomStatusModal"><i class="fa fa-smile-o"></i>কাস্টম স্ট্যাটাস সেট করুন</a>
                    <a class="dropdown-item" href="{{ route('logout') }}" class="btn btn-default btn-flat" onclick="event.preventDefault(); localStorage.clear();  document.getElementById('logout-form').submit();">
                        <i class="fa fa-sign-out"></i> লগআউট
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        {{ csrf_field() }}
                    </form>
                </div>
            </li>
        </ul>
    </header>
    <div class="app-body">
        @if (Auth::user()->is_super_admin)
            @include('layouts.sidebar')
        @endif

        @include('layouts.change_password')
        <main class="main" style="margin-left: {{ Auth::user()->is_super_admin ? '' : '0 !important;' }};">
            <audio id="notificationSound">
                <source src="{{ getNotificationSound() ? getNotificationSound() : '' }}" type="audio/mp3">
            </audio>
            @yield('content')
        </main>
    </div>
    @include('chat.templates.notification')
    @include('partials.file-upload')
    @include('partials.set_custom_status_modal')
    {{-- <footer class="app-footer" style="margin-left: {{ Auth::user()->is_super_admin ? '' : '0 !important;' }};">
        <div class="d-flex justify-content-between w-100">
            <div>
                <a href="https://chat.infyom.com/">{{ getAppName() }}</a>
                <span>&copy;{{ date('Y') }} {{ getCompanyName() }}.</span>
            </div>
            @if (config('app.show_version'))
                <span class="text-right">v{{ version() }}</span>
            @endif
        </div>
    </footer> --}}
</body>
<!-- jQuery 3.1.1 -->
<script src="{{ asset('messages.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ mix('assets/js/coreui.min.js') }}"></script>
<script src="{{ mix('assets/js/jquery.toast.min.js') }}"></script>
<script src="{{ mix('assets/js/sweetalert2.all.min.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.2/js/select2.min.js"></script>
<script src="{{ asset('js/moment.min.js') }}"></script>
<script src="{{ asset('assets/js/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('js/moment-timezone.min.js') }}"></script>
<script src="{{ asset('assets/icheck/icheck.min.js') }}"></script>
<script src="https://www.jsviews.com/download/jsviews.min.js"></script>
<script src="{{ asset('js/emojionearea.js') }}"></script>
<script src="{{ mix('assets/js/emojione.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('js/datetime-picker.js') }}"></script>
<script src="{{ asset('js/bootstrap-datetimepicker.min.js') }}"></script>
<script src="{{ asset('sw.js') }}"></script>
<script>
    $(document).ready(function() {
        let tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        })
    })
    if (!navigator.serviceWorker.controller) {
        navigator.serviceWorker.register('sw.js').then(function(reg) {
            console.log('Service worker has been registered for scope: ' + reg.scope)
        })
    }
</script>
@yield('page_js')
<script>
    let currentLocale = "{{ Config::get('app.locale') }}"
    if (currentLocale == '') {
        currentLocale = 'en'
    }
    Lang.setLocale(currentLocale)
    let pusherKey = '{{ config('broadcasting.connections.pusher.key') }}'
    let pusherCluster = '{{ config('broadcasting.connections.pusher.options.cluster') }}'
    let messageDeleteTime = '{{ config('configurable.delete_message_time') }}'
    let baseURL = '{{ url('/') }}'
    let conversationsURL = '{{ route('conversations') }}'
    let notifications = JSON.parse(JSON.stringify({!! json_encode(getNotifications()) !!}))
    let loggedInUserId = '{{ getLoggedInUserId() }}'
    let loggedInUserStatus = '{!! getLoggedInUser()->userStatus !!}'
    if (loggedInUserStatus != '') {
        loggedInUserStatus = JSON.parse(JSON.stringify({!! getLoggedInUser()->userStatus !!}))
    }
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
        },
    });
    (function($) {
        $.fn.button = function(action) {
            if (action === 'loading' && this.data('loading-text')) {
                this.data('original-text', this.html()).html(this.data('loading-text')).prop('disabled', true)
            }
            if (action === 'reset' && this.data('original-text')) {
                this.html(this.data('original-text')).prop('disabled', false);
            }
        };
    }(jQuery));
    $(document).ready(function() {
        $('.alert').delay(4000).slideUp(300);
    });
</script>
<script src="{{ mix('assets/js/app.js') }}"></script>
<script src="{{ mix('assets/js/custom.js') }}"></script>
<script src="{{ mix('assets/js/notification.js') }}"></script>
<script src="{{ mix('assets/js/set_user_status.js') }}"></script>
<script src="{{ mix('assets/js/set-user-on-off.js') }}"></script>
<script src="{{ mix('assets/js/profile.js') }}"></script>
@livewireScripts
@stack('scripts')
@yield('scripts')

</html>
