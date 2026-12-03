<nav class="navbar">

    <div>
        <a href="/" class="brand">
            Training Institute
        </a>
    </div>

    <div class="navbar-links">

        @guest
            <a href="/register">Register</a>
            <a href="/login">Login</a>
        @endguest

        @auth
            <a href="/courses">Courses</a>
            <a href="/students">Students</a>

            <form action="{{ route('logout') }}"
                  method="POST"
                  class="inline-form">
                @csrf

                <button type="submit" class="logout-btn">
                    Log Out
                </button>
            </form>
        @endauth

    </div>

</nav>
