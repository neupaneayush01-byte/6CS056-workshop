
<nav class="bg-gray-900 text-white shadow-md">
    <div class="max-w-7xl mx-auto px-4 py-4 sm:px-6 lg:px-8">

        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

            <a href="{{ url('/') }}"
               class="text-xl font-bold tracking-wide hover:text-blue-300">
                Training Institute
            </a>

            <div class="flex flex-wrap items-center gap-2">

                @guest
                    <a href="{{ route('register') }}"
                       class="px-4 py-2 rounded-md hover:bg-gray-700 transition
                       {{ request()->routeIs('register') ? 'bg-blue-600' : '' }}">
                        Register
                    </a>

                    <a href="{{ route('login') }}"
                       class="px-4 py-2 rounded-md hover:bg-gray-700 transition
                       {{ request()->routeIs('login') ? 'bg-blue-600' : '' }}">
                        Login
                    </a>
                @endguest

                @auth
                    <a href="{{ route('courses.index') }}"
                       class="px-4 py-2 rounded-md hover:bg-gray-700 transition
                       {{ request()->routeIs('courses.*') ? 'bg-blue-600' : '' }}">
                        Courses
                    </a>

                    <a href="{{ route('students.index') }}"
                       class="px-4 py-2 rounded-md hover:bg-gray-700 transition
                       {{ request()->routeIs('students.*') ? 'bg-blue-600' : '' }}">
                        Students
                    </a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit"
                                class="px-4 py-2 rounded-md bg-red-600 hover:bg-red-700 transition">
                            Log Out
                        </button>
                    </form>
                @endauth

            </div>
        </div>
    </div>
</nav>
