<nav class="bg-gray-900 text-white">
    <div class="max-w-7xl mx-auto px-4 py-3 sm:px-6 lg:px-8 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <a href="{{ route('courses.index') }}" class="text-lg font-semibold">Training Institute</a>
        <div class="flex flex-wrap items-center gap-2 text-sm">
            @auth
                <a href="{{ route('courses.index') }}" class="px-3 py-2 rounded-md {{ request()->routeIs('courses.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">Courses</a>
                <a href="{{ route('students.index') }}" class="px-3 py-2 rounded-md {{ request()->routeIs('students.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">Students</a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="px-3 py-2 rounded-md text-gray-300 hover:bg-gray-800 hover:text-white cursor-pointer">Logout</button>
                </form>
            @endauth
            @guest
                <a href="{{ route('login') }}" class="px-3 py-2 rounded-md text-gray-300 hover:bg-gray-800 hover:text-white">Login</a>
                <a href="{{ route('register') }}" class="px-3 py-2 rounded-md bg-blue-600 text-white hover:bg-blue-700">Register</a>
            @endguest
        </div>
    </div>
</nav>