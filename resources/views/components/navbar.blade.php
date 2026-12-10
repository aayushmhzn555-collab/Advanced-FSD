
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <a href="{{ url('/') }}" class="navbar-brand">
            Training Institute
        </a>

        <div class="navbar-nav ms-auto">

            <a href="{{ url('/') }}" class="nav-link">
                Home
            </a>

            @guest
                <a href="{{ route('register') }}" class="nav-link">
                    Register
                </a>

                <a href="{{ route('login') }}" class="nav-link">
                    Login
                </a>
            @endguest

            @auth

                <a href="{{ route('courses.index') }}"
                   class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}">
                    Courses
                </a>

                <a href="{{ route('students.index') }}"
                   class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
                    Students
                </a>

                <form method="POST"
                      action="{{ route('logout') }}"
                      class="d-inline">
                    @csrf

                    <button type="submit" class="btn btn-outline-light btn-sm ms-2">
                        Log Out
                    </button>
                </form>

            @endauth

        </div>
    </div>
</nav>
