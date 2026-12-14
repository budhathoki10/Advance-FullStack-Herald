<nav class="flex flex-col gap-3 bg-slate-900 text-white px-4 py-4 md:flex-row md:items-center md:justify-between md:px-8">
    <a href="{{ url('/') }}" class="text-lg font-bold tracking-tight">Training Institute</a>

    <div class="flex flex-wrap items-center gap-2">
        @guest
            <a href="{{ route('register') }}"
        {{-- means if the current route is regoster then highlight it else do nothing --}}
               class="rounded px-3 py-2 hover:bg-slate-700 {{ request()->routeIs('register') ? 'bg-slate-700' : '' }}">
                Register
            </a>
            <a href="{{ route('login') }}"
               class="rounded px-3 py-2 hover:bg-slate-700 {{ request()->routeIs('login') ? 'bg-slate-700' : '' }}">
                Login
            </a>
        @endguest

        @auth
            <a href="{{ route('courses.index') }}"
               class="rounded px-3 py-2 hover:bg-slate-700 {{ request()->routeIs('courses.*') ? 'bg-slate-700' : '' }}">
                Courses
            </a>
            <a href="{{ route('students.index') }}"
               class="rounded px-3 py-2 hover:bg-slate-700 {{ request()->routeIs('students.*') ? 'bg-slate-700' : '' }}">
                Students
            </a>
            <form action="{{ route('logout') }}" method="POST" class="inline-block">
                @csrf
                <button type="submit" class="cursor-pointer rounded px-3 py-2 hover:bg-slate-700">Log out</button>
            </form>
        @endauth
    </div>
</nav>
