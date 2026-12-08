<nav>
    <a href="{{route('courses.index')}}" class="brand">🎓 Training Institute</a>
    @auth
        <a href="{{route('students.index')}}">Students</a>
        <a href="{{route('courses.index')}}">Courses</a>
        <form action="{{route('logout')}}" method="POST" style="margin:0;">
            @csrf
            <button type="submit" class="btn" style="background:rgba(255,255,255,.18);color:#fff;font-size:.9rem;">Logout</button>
        </form>
    @endauth
    @guest
        <a href="{{route('register')}}">Register</a>
        <a href="{{route('login')}}">Login</a>
    @endguest
</nav>
