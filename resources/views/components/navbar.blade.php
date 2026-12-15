<nav class="w-full bg-gray-900 text-white shadow-md">

    <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">

        <!-- Brand -->
        <div>
            <a href="/"
               class="text-xl font-bold tracking-wide text-white hover:text-blue-300 transition-colors">
                Training Institute
            </a>
        </div>

        <!-- Navigation Links -->
        <div class="flex flex-col gap-3 text-sm font-medium sm:flex-row sm:items-center sm:gap-6">

            @guest
                <a href="/register"
                   class="text-gray-200 hover:text-blue-300 transition-colors">
                    Register
                </a>

                <a href="/login"
                   class="text-gray-200 hover:text-blue-300 transition-colors">
                    Login
                </a>
            @endguest

            @auth
                <a href="/courses"
                   class="text-gray-200 hover:text-blue-300 transition-colors {{ request()->is('courses*') ? 'text-blue-300' : '' }}">
                    Courses
                </a>

                <a href="/students"
                   class="text-gray-200 hover:text-blue-300 transition-colors {{ request()->is('students*') ? 'text-blue-300' : '' }}">
                    Students
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit"
                            class="rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700 transition-colors">
                        Log Out
                    </button>
                </form>
            @endauth

        </div>

    </div>

</nav>
