<div class="sidebar">
    <nav class="sidebar-nav">
        <div class="d-flex align-items-center justify-content-between my-1 overflow-hidden sidebar-inner-header">
            <a class="navbar-brand d-flex align-items-center py-0" href="{{ url('/') }}" target="_blank">
                <img class="navbar-brand-minimized me-4" src="{{ getMainLogoUrl() }}" width="100" alt="Infyom Logo" alt="{{ config('app.name') }}">
                {{-- <span class="d-flex">
                    <span class="brand-name-infy">Infy</span><span class="brand-name-chat">Chat</span>
                </span> --}}
            </a>
            <button class="navbar-toggler sidebar-toggler d-md-down-none" type="button" data-toggle="sidebar-lg-show">
                <img src="{{ asset('chat-icon/toggle.png') }}" class="bg-light rounded-sm p-1" aria-hidden="true" alt="" width="30" class="me-2">
            </button>
        </div>
        <ul class="nav">
            @include('layouts.menu')
        </ul>
    </nav>
</div>
