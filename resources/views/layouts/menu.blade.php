@can('manage_conversations')
<li class="nav-item {{ Request::is('conversations*') ? 'active' : '' }}">
    <a class="nav-link {{ Request::is('conversations*') ? 'active' : '' }}" href="{{ url('conversations')  }}">
        <img src="{{ asset('chat-icon/conversation.png') }}" alt="" width="25" class="me-2">
        <span>আলাপ</span>
    </a>
</li>
@endcan
@can('manage_users')
    <li class="nav-item {{ Request::is('users*') ? 'active' : '' }}">
        <a class="nav-link {{ Request::is('users*') ? 'active' : '' }}" href="{{ route('users.index') }}">
            <img src="{{ asset('chat-icon/users.png') }}" alt="" width="25" class="me-2">
            <span>ব্যবহারকারী</span>
        </a>
    </li>
@endcan
@can('manage_roles')
    <li class="nav-item {{ Request::is('roles*') ? 'active' : '' }}">
        <a class="nav-link {{ Request::is('roles*') ? 'active' : '' }}" href="{{ route('roles.index') }}">
            <img src="{{ asset('chat-icon/role.png') }}" alt="" width="25" class="me-2">
            <span>ভূমিকা</span>
        </a>
    </li>
@endcan
@can('manage_reported_users')
    <li class="nav-item {{ Request::is('reported-users*') ? 'active' : '' }}">
        <a class="nav-link {{ Request::is('reported-users*') ? 'active' : '' }}"
           href="{{ route('reported-users.index') }}">
            <img src="{{ asset('chat-icon/flag.png') }}" alt="" width="25" class="me-2">
            <span>রিপোর্টকৃত ব্যবহারকারী</span>
        </a>
    </li>
@endcan
@if(!Auth::user()->hasRole('Member') && (Auth::user()->hasRole('Admin') || Auth::user()->hasPermissionTo('manage_meetings')))
    <li class="nav-item {{ Request::is('meetings*') ? 'active' : '' }}">
        <a class="nav-link {{ Request::is('meetings*') ? 'active' : '' }}" href="{{ route('meetings.index') }}">
            <img src="{{ asset('chat-icon/zoom.png') }}" alt="" width="25" class="me-2">
            <span>মিটিং</span>
        </a>
    </li>
@endif
@role('Member')
    <li class="nav-item {{ Request::is('meetings*') ? 'active' : '' }}">
        <a class="nav-link {{ Request::is('meetings*') ? 'active' : '' }}" href="{{ route('meetings.member_index') }}">
            <img src="{{ asset('chat-icon/zoom.png') }}" alt="" width="25" class="me-2">
            <span>মিটিং</span>
        </a>
    </li>
@endrole
@can('manage_front_cms')
<li class="nav-item {{ Request::is('front-cms*') ? 'active' : '' }}">
    <a class="nav-link {{ Request::is('front-cms*') ? 'active' : '' }}" href="{{ route('front.cms') }}">
        <img src="{{ asset('chat-icon/home.png') }}" alt="" width="25" class="me-2">
        <span>ফ্রন্ট সিএমএস</span>
    </a>
</li>
@endcan
@can('manage_settings')
    <li class="nav-item {{ Request::is('settings*') ? 'active' : '' }}">
        <a class="nav-link {{ Request::is('settings*') ? 'active' : '' }}" href="{{ route('settings.index') }}">
            <img src="{{ asset('chat-icon/setting.png') }}" alt="" width="25" class="me-2">
            <span>সেটিংস</span>
        </a>
    </li>
@endcan
