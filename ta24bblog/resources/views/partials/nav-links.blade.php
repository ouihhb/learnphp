<li>
    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'menu-active' : '' }}">Avaleht</a>
</li>
<li>
    <a href="{{ route('buttons') }}" class="{{ request()->routeIs('buttons') ? 'menu-active' : '' }}">Buttons</a>
</li>

@auth
    <li>
        <details>
            <summary class="{{ request()->routeIs('admin.posts.*') ? 'menu-active' : '' }}">Haldus</summary>
            <ul class="z-20 min-w-48 rounded-box bg-base-200 p-2">
                <li>
                    <a href="{{ route('admin.posts.index') }}" class="{{ request()->routeIs('admin.posts.index', 'admin.posts.show', 'admin.posts.edit') ? 'menu-active' : '' }}">Postitused</a>
                </li>
                <li>
                    <a href="{{ route('admin.posts.create') }}" class="{{ request()->routeIs('admin.posts.create') ? 'menu-active' : '' }}">Uus postitus</a>
                </li>
            </ul>
        </details>
    </li>
    <li>
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'menu-active' : '' }}">Dashboard</a>
    </li>
    <li>
        <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? 'menu-active' : '' }}">Profiil</a>
    </li>
    <li>
        <form method="POST" action="{{ route('logout') }}" class="p-0">
            @csrf
            <button type="submit" class="w-full cursor-pointer px-3 py-2 text-left">Logi välja</button>
        </form>
    </li>
@endauth

@guest
    <li>
        <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'menu-active' : '' }}">Logi sisse</a>
    </li>
    <li>
        <a href="{{ route('register') }}" class="{{ request()->routeIs('register') ? 'menu-active' : '' }}">Registreeru</a>
    </li>
@endguest
