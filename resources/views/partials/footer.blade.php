<footer class="bg-dark text-white-50 pt-5 pb-3 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <a href="{{ route('home') }}"><img src="{{ asset('images/logo-white.png') }}" alt="Kongkow" height="56"></a>
                <p class="small mt-2">{{ __('The all-in-one platform to rent a mahjong table and find friends to play together. Playing mahjong is now easier and more fun!') }}</p>
            </div>

            <div class="col-6 col-lg-2">
                <h6 class="text-white">{{ __('Explore') }}</h6>
                <ul class="list-unstyled small">
                    <li class="mb-1"><a href="{{ route('home') }}" class="text-white-50">{{ __('Home') }}</a></li>
                    <li class="mb-1"><a href="{{ route('venues.index') }}" class="text-white-50">{{ __('Find a venue') }}</a></li>
                    @if (auth()->guest() || auth()->user()->isPlayer())
                        <li class="mb-1"><a href="{{ route('open-plays.index') }}" class="text-white-50">{{ __('Play Together') }}</a></li>
                    @endif
                </ul>
            </div>

            <div class="col-6 col-lg-2">
                <h6 class="text-white">{{ __('Account') }}</h6>
                <ul class="list-unstyled small">
                    @guest
                        <li class="mb-1"><a href="{{ route('login') }}" class="text-white-50">{{ __('Login') }}</a></li>
                        <li class="mb-1"><a href="{{ route('register') }}" class="text-white-50">{{ __('Register') }}</a></li>
                    @else
                        <li class="mb-1"><a href="{{ route('dashboard') }}" class="text-white-50">{{ __('Dashboard') }}</a></li>
                        @if (auth()->user()->isPlayer())
                            <li class="mb-1"><a href="{{ route('bookings.index') }}" class="text-white-50">{{ __('My Bookings') }}</a></li>
                        @endif
                        <li class="mb-1"><a href="{{ route('profile.edit') }}" class="text-white-50">{{ __('Profile') }}</a></li>
                    @endguest
                </ul>
            </div>

            <div class="col-6 col-lg-2">
                <h6 class="text-white">{{ __('Venue owners') }}</h6>
                <ul class="list-unstyled small">
                    @if (auth()->check() && auth()->user()->isHost())
                        <li class="mb-1"><a href="{{ route('host.venues.index') }}" class="text-white-50">{{ __('My Venues') }}</a></li>
                        <li class="mb-1"><a href="{{ route('host.bookings.index') }}" class="text-white-50">{{ __('Bookings') }}</a></li>
                    @else
                        <li class="mb-1"><a href="{{ route('register', ['role' => 'host']) }}" class="text-white-50">{{ __('List your venue') }}</a></li>
                    @endif
                </ul>
            </div>

            <div class="col-6 col-lg-2">
                <h6 class="text-white">{{ __('Language') }}</h6>
                <ul class="list-unstyled small">
                    <li class="mb-1"><a href="{{ route('lang.switch', 'id') }}" class="text-white-50">Bahasa Indonesia</a></li>
                    <li class="mb-1"><a href="{{ route('lang.switch', 'en') }}" class="text-white-50">English</a></li>
                </ul>
            </div>
        </div>

        <hr class="border-secondary">
        <div class="small">© {{ date('Y') }} Kongkow</div>
    </div>
</footer>
