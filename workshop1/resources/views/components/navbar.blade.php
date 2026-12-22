<nav class="bg-slate-900 text-white">
    <div class="mx-auto flex max-w-6xl flex-col gap-3 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <a href="{{ route('courses.index') }}" class="flex items-center gap-3 text-lg font-bold tracking-tight">
            <svg class="size-9 rounded-lg bg-blue-600 p-1.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path d="m2 9 10-5 10 5-10 5zM6 11v6q6 5 12 0v-6M22 9v7"/>
            </svg>
            Training Institute
        </a>
        <div class="flex flex-wrap items-center gap-1 text-sm font-medium text-slate-200">
            @auth
                <a href="{{ route('students.index') }}" @class(['rounded-lg px-3 py-2 hover:bg-slate-700', 'bg-slate-700 text-white' => request()->routeIs('students.*')])>Students</a>
                <a href="{{ route('courses.index') }}" @class(['rounded-lg px-3 py-2 hover:bg-slate-700', 'bg-slate-700 text-white' => request()->routeIs('courses.*')])>Courses</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="cursor-pointer rounded-lg px-3 py-2 hover:bg-slate-700">Logout</button>
                </form>
            @endauth
            @guest
                <a href="{{ route('register') }}" @class(['rounded-lg px-3 py-2 hover:bg-slate-700', 'bg-slate-700 text-white' => request()->routeIs('register')])>Register</a>
                <a href="{{ route('login') }}" @class(['rounded-lg px-3 py-2 hover:bg-slate-700', 'bg-slate-700 text-white' => request()->routeIs('login')])>Login</a>
            @endguest
        </div>
    </div>
</nav>
