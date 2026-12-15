<nav class="main-header navbar navbar-expand navbar-white navbar-light ims-navbar">
    <ul class="navbar-nav align-items-center">
        <li class="nav-item">
            <a class="nav-link" id="collapse_id" data-widget="pushmenu" href="#" role="button" aria-label="Toggle menu"><i class="fas fa-bars"></i></a>
        </li>
        <li class="nav-item ims-page-title">@yield('title')</li>
    </ul>
    <ul class="navbar-nav ml-auto">
        <li class="nav-item dropdown">
            <a href="#" data-toggle="dropdown" class="nav-link ims-user-menu" aria-haspopup="true" aria-expanded="false">
                @php
                    $navWords = preg_split('/\s+/', trim(auth()->user()->name));
                    $navInitials = strtoupper(mb_substr($navWords[0] ?? '', 0, 1) . mb_substr($navWords[1] ?? '', 0, 1));
                    $navRole = auth()->user()->roles->pluck('name')->first();
                @endphp
                <span class="ims-avatar">{{ $navInitials }}</span>
                <span class="ims-user-text">
                    <span class="ims-user-name">{{ auth()->user()->name }}</span>
                    @if($navRole)
                        <span class="ims-user-role">{{ $navRole }}</span>
                    @endif
                </span>
                <i class="fas fa-angle-down"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-right ims-user-dropdown">
                <a href="{{route('setting_password')}}" class="dropdown-item">Setting</a>
                <div class="dropdown-divider"></div>
                <a href="{{ route('logout') }}"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="dropdown-item">Log Out</a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>
        </li>
    </ul>
</nav>
