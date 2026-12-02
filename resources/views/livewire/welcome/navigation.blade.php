<nav class="welcome-nav">
    @auth
        <a
            href="{{ url('/dashboard') }}"
            class="welcome-nav__link"
        >
            Dashboard
        </a>
    @else
        <a
            href="{{ route('login') }}"
            class="welcome-nav__link"
        >
            Log in
        </a>

        @if (Route::has('register'))
            <a
                href="{{ route('register') }}"
                class="welcome-nav__link"
            >
                Register
            </a>
        @endif
    @endauth
</nav>
