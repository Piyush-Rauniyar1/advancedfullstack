<nav class="w-full shrink-0 bg-slate-900 p-5 text-slate-100 md:w-60">
    <a href="{{ route('courses.index') }}" class="block text-xl font-bold tracking-tight text-white">
        Training Institute
    </a>

    <div class="mt-5 space-y-1">
        @auth
            @foreach (['students', 'courses', 'tasks'] as $section)
                <a href="{{ route($section.'.index') }}"
                   @class([
                       'block rounded-lg px-3 py-2 font-medium hover:bg-slate-700',
                       'bg-indigo-600' => request()->routeIs($section.'.*'),
                   ])>
                    {{ ucfirst($section) }}
                </a>
            @endforeach
        @else
            <a class="block rounded-lg px-3 py-2 hover:bg-slate-700" href="{{ route('login') }}">Login</a>
            <a class="block rounded-lg px-3 py-2 hover:bg-slate-700" href="{{ route('register') }}">Register</a>
        @endauth
    </div>

    @auth
        <form action="{{ route('logout') }}" method="POST" class="mt-6 border-t border-slate-700 pt-5">
            @csrf
            <p class="wrap-anywhere text-sm text-slate-300">{{ auth()->user()->name }}</p>
            <button class="mt-3 w-full cursor-pointer rounded-lg bg-slate-800 py-2 hover:bg-slate-700">Logout</button>
        </form>
    @endauth
</nav>
