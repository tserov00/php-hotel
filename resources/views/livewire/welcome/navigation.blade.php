<nav class="-mx-3 flex flex-1 justify-end">
    @auth
        <a
            href="{{ url('/dashboard') }}"
            class="
                rounded-md px-3 py-2 text-black transition-colors hover:text-black/70 focus-visible:outline
                focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#FF2D20]
                dark:text-white dark:hover:text-white/80 dark:focus-visible:outline-white
            "
        >
            Dashboard
        </a>
    @else
        <a
            href="{{ route('login') }}"
            class="
                rounded-md px-3 py-2 text-black transition-colors hover:text-black/70 focus-visible:outline
                focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#FF2D20]
                dark:text-white dark:hover:text-white/80 dark:focus-visible:outline-white
            "
        >
            Log in
        </a>

        @if (Route::has('register'))
            <a
                href="{{ route('register') }}"
                class="
                    rounded-md px-3 py-2 text-black transition-colors hover:text-black/70 focus-visible:outline
                    focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#FF2D20]
                    dark:text-white dark:hover:text-white/80 dark:focus-visible:outline-white
                "
            >
                Register
            </a>
        @endif
    @endauth
</nav>
