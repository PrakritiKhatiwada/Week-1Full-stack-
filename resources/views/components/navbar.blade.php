<nav class="bg-gray-900 text-white">
    <div class="mx-auto flex w-full max-w-6xl flex-col gap-3 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <div class="flex items-center justify-between gap-4">
            <a href="{{ auth()->check() ? url('/students') : url('/login') }}" class="text-lg font-semibold text-white hover:text-gray-200">Training Institute</a>
        </div>

        <div class="flex flex-col gap-2 md:flex-row md:items-center md:gap-3">
            <div class="flex flex-wrap items-center gap-2">
                @auth
                    <a href="{{ url('/students') }}" class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->is('students*') ? 'bg-gray-700' : '' }}">Students</a>
                    <a href="{{ url('/courses') }}" class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->is('courses*') ? 'bg-gray-700' : '' }}">Courses</a>
                @endauth

                @guest
                    <a href="{{ url('/login') }}" class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->is('login') ? 'bg-gray-700' : '' }}">Login</a>
                    <a href="{{ url('/register') }}" class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->is('register') ? 'bg-gray-700' : '' }}">Register</a>
                @endguest
            </div>

            @auth
                <div class="flex flex-wrap items-center gap-3 md:ml-2">
                    <span class="text-sm text-gray-300">Welcome, {{ Auth::user()->name }}</span>
                    <form action="{{ url('/logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="rounded-md px-3 py-2 text-sm font-medium text-white hover:bg-gray-700 cursor-pointer">Logout</button>
                    </form>
                </div>
            @endauth
        </div>
    </div>
</nav>
