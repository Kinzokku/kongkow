<nav class="navbar navbar-expand-lg navbar-dark bg-primary py-2 sticky-top" id="navbar">
    <div class="container">
        <a class="navbar-brand me-lg-5" href="{{ route('home') }}"><img src="{{ asset('images/logo-white.png') }}" alt="Kongkow" height="40"></a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            @php
                // Menu navbar sesuai role
                if (auth()->guest()) {
                    $menu = ['venues.index' => __('Find a venue')];
                } elseif (auth()->user()->isPlayer()) {
                    $menu = ['player.dashboard' => __('Home'), 'venues.index' => __('Find a venue'), 'bookings.index' => __('My Bookings'), 'open-plays.index' => __('Play Together')];
                } elseif (auth()->user()->isHost()) {
                    $menu = ['host.dashboard' => __('Dashboard'), 'host.venues.index' => __('My Venues'), 'host.bookings.index' => __('Bookings')];
                } else {
                    $menu = ['admin.dashboard' => __('Dashboard'), 'admin.venues.index' => __('Venues'), 'admin.users.index' => __('Users'), 'admin.amenities.index' => __('Amenities'), 'admin.bookings.index' => __('Bookings')];
                }
            @endphp
            <ul class="navbar-nav me-auto gap-lg-3">
                @foreach ($menu as $route => $label)
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs($route) ? 'active' : '' }}" href="{{ route($route) }}">{{ $label }}</a></li>
                @endforeach
            </ul>

            <ul class="navbar-nav align-items-lg-center gap-lg-3">
                {{-- Pilih bahasa --}}
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-label="{{ __('Language') }}">
                        <i class="bi bi-globe2"></i> {{ strtoupper(app()->getLocale()) }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        @foreach (['id' => 'Bahasa Indonesia', 'en' => 'English'] as $code => $label)
                            <li>
                                <a class="dropdown-item d-flex justify-content-between gap-3 {{ app()->getLocale() === $code ? 'active' : '' }}" href="{{ route('lang.switch', $code) }}">
                                    {{ $label }} <span class="text-muted small">{{ strtoupper($code) }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </li>

                @guest
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a></li>
                    <li class="nav-item"><a class="btn btn-light btn-sm fw-semibold" href="{{ route('register') }}">{{ __('Register') }}</a></li>
                @else
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
                            @include('partials.avatar', ['user' => auth()->user(), 'size' => 28])
                            <span class="d-lg-none d-xl-inline">{{ auth()->user()->name }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>{{ __('Profile') }}</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item"><i class="bi bi-box-arrow-right me-2"></i>{{ __('Logout') }}</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>
