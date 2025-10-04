<!DOCTYPE html>
<html>

<head>
    <base href="./">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>@yield('title') | {{ getAppName() }} - Fun & Secure Chatting App for Friends & Loved Ones</title>
    <meta name="description" content="Sweet Messaging is a fast, secure, and user-friendly chatting app designed for fun conversations with friends and loved ones. Share messages, emojis, and moments with ease - anytime, anywhere.">
    <meta name="keywords" content="Sweet Messaging, Chat App, Secure Chat, Fun Chat, Messaging, Emojis, Friends, Loved Ones, Real-time, Group Chat, Private Chat, Online Chat, Social, Communication, Mobile Chat, Web Chat">
    <!-- PWA  -->
    <meta name="theme-color" content="#009ef7" />

    <link rel="icon" href="{{ getThumbLogoUrl() }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ getThumbLogoUrl() }}" type="image/x-icon">
    <link rel="apple-touch-icon" href="{{ getThumbLogoUrl() }}">

    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <!-- Bootstrap-->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ mix('assets/css/coreui.min.css') }}">
    <link rel="stylesheet" href="{{ mix('assets/css/font-awesome.css') }}">
    <link rel="stylesheet" href="{{ mix('assets/css/jquery.toast.min.css') }}">
    <link rel="stylesheet" href="{{ mix('assets/css/custom-style.css') }}">
    <link href="https://fonts.maateen.me/solaiman-lipi/font.css" rel="stylesheet">
    <style>
        body, p, h1, h2, h3, h4, h5, h6, label, span {
            font-family: 'SolaimanLipi', sans-serif !important;
            font-weight: 800 !important;
        }

        .btn-success {
            background-color: #19b0c3 !important;
            border-color: #19b0c3 !important;
        }
        .text-success, .alert-success {
            color: #19b0c3 !important;
        }
        .btn-success:hover, .login-group__register-btn:hover {
            background-color: #138c9c !important;
            border-color: #19b0c3 !important;
        }

        #forgetPasswordBtn {
            background-color: #1ab1c4 !important;
        }
    </style>
    @yield('page_css')
    @yield('css')
</head>

<body class="app flex-row align-items-center" style="background-image: url('{{ asset('assets/images/background-white.jpg') }}'); background-size: cover; background-position: center; backdrop-filter: blur(10px);">
    @yield('content')
    <!-- CoreUI and necessary plugins-->
    <script src="{{ mix('assets/js/jquery.min.js') }}"></script>
    <script src="{{ mix('assets/js/popper.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ mix('assets/js/coreui.min.js') }}"></script>
    <script src="{{ mix('assets/js/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ mix('assets/js/jquery.toast.min.js') }}"></script>
    <script src="{{ mix('assets/js/auth-forms.js') }}"></script>
    <script src="{{ mix('assets/js/custom.js') }}"></script>
    <script src="{{ asset('sw.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('.alert').delay(4000).slideUp(300)
        })
        if (!navigator.serviceWorker.controller) {
            navigator.serviceWorker.register("/sw.js").then(function(reg) {
                console.log("Service worker has been registered for scope: " + reg.scope);
            });
        }
    </script>
    @yield('page_js')
    @yield('scripts')
</body>

</html>
