
<nav style="padding:15px; background:#eeeeee;">

    <a href="/students">Students</a> |
    <a href="/courses">Courses</a>

    @guest
        | <a href="/login">Login</a>
        | <a href="/register">Register</a>
    @endguest

    @auth
        <span>Welcome, {{ Auth::user()->name }}</span>

        <form action="/logout" method="POST" style="display:inline;">
            @csrf
            <button type="submit">Logout</button>
        </form>
    @endauth

</nav>
