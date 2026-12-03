<nav class="relative z-10 bg-base-200 shadow-sm" aria-label="Põhinavigatsioon">
    <div class="navbar container mx-auto gap-4 px-4">
        <a class="btn btn-ghost text-xl" href="{{ route('home') }}">{{ config('app.name') }}</a>

        <div id="desktop-navigation" class="ml-auto hidden lg:block">
            <ul class="menu menu-horizontal items-center gap-1">
                @include('partials.nav-links')
            </ul>
        </div>

        <details id="mobile-navigation" class="dropdown dropdown-end ml-auto lg:hidden">
            <summary class="btn btn-ghost">Menüü</summary>
            <ul class="menu dropdown-content z-20 mt-3 w-64 max-w-[calc(100vw-2rem)] rounded-box bg-base-200 p-3 shadow-lg">
                @include('partials.nav-links')
            </ul>
        </details>
    </div>
</nav>
