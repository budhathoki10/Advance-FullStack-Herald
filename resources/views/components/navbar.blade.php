<nav class="flex flex-col gap-2 bg-gray-800 px-4 py-3.5 text-white md:flex-row md:items-center md:justify-between md:px-6">
    <a href="{{ url('/') }}" class="text-lg font-bold tracking-tight">Training Institute</a>

    <div class="flex flex-wrap items-center gap-5">
        @guest
            <a href="{{ route('register') }}"
        {{-- means if the current route is regoster then highlight it else do nothing --}}
               class="border-b-2 border-transparent text-white hover:border-white {{ request()->routeIs('register') ? 'border-white' : '' }}">
                Register
            </a>
            <a href="{{ route('login') }}"
               class="border-b-2 border-transparent text-white hover:border-white {{ request()->routeIs('login') ? 'border-white' : '' }}">
                Login
            </a>
        @endguest

        @auth
            <a href="{{ route('courses.index') }}"
               class="border-b-2 border-transparent text-white hover:border-white {{ request()->routeIs('courses.*') ? 'border-white' : '' }}">
                Courses
            </a>
            <a href="{{ route('students.index') }}"
               class="border-b-2 border-transparent text-white hover:border-white {{ request()->routeIs('students.*') ? 'border-white' : '' }}">
                Students
            </a>
            <form action="{{ route('logout') }}" method="POST" class="inline-block">
                @csrf
                <button type="submit" class="cursor-pointer border-b-2 border-transparent text-white hover:border-white">Log out</button>
            </form>
        @endauth
    </div>
</nav>
