<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Freelancer Platform</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- Inline theme init before paint to avoid flash of wrong theme --}}
    <script>
        (function(){var s=localStorage.getItem('fh-theme');if(s){document.documentElement.setAttribute('data-theme',s);}else if(window.matchMedia('(prefers-color-scheme: light)').matches){document.documentElement.setAttribute('data-theme','light');}})();
    </script>
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>

<body class="min-h-screen flex flex-col" style="background-color: var(--bg-base); color: var(--text-primary);">

    <header class="sticky top-0 z-50 backdrop-blur-sm" style="background-color: var(--header-bg); border-bottom: 1px solid var(--border);">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

            {{-- Logo --}}
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-amber-400 rounded-lg flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-[#0a0f1e]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0M12 12.75h.008v.008H12v-.008z"/>
                    </svg>
                </div>
                <span style="font-family:'Playfair Display',serif; color: var(--text-primary);" class="text-lg font-bold tracking-tight">FreelanceHub</span>
            </div>

            {{-- Nav --}}
            <nav class="hidden md:flex items-center gap-8">
                <a href="{{ route(Auth::user()->role.'.index') }}" class="nav-link text-sm font-medium pb-0.5 transition-colors" style="color: var(--text-secondary);">Dashboard</a>
                <a href="{{ route('project.index') }}"            class="nav-link text-sm font-medium pb-0.5 transition-colors" style="color: var(--text-secondary);">Projects</a>
                <a href="{{ route('users.index') }}"              class="nav-link text-sm font-medium pb-0.5 transition-colors" style="color: var(--text-secondary);">Users</a>
                <a href="{{ route('payment.index') }}"            class="nav-link text-sm font-medium pb-0.5 transition-colors" style="color: var(--text-secondary);">Payments</a>
            </nav>

            {{-- Actions --}}
            <div class="flex items-center gap-3">
                <button data-theme-toggle aria-label="Toggle theme" class="theme-toggle">
                    <svg class="icon-moon w-4 h-4" style="color: var(--text-secondary);" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z"/>
                    </svg>
                    <svg class="icon-sun w-4 h-4" style="color: var(--text-secondary);" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/>
                    </svg>
                </button>
                <button class="theme-toggle" aria-label="Notifications">
                    <svg class="w-4 h-4" style="color: var(--text-secondary);" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/>
                    </svg>
                </button>
                @auth
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button class="text-sm font-medium transition-colors hover:text-amber-400" style="color: var(--text-secondary);">Logout</button>
                </form>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-7xl mx-auto w-full px-6 py-10">
        @yield('content')
    </main>

    <footer style="border-top: 1px solid var(--border);" class="py-6">
        <div class="max-w-7xl mx-auto px-6 flex items-center justify-between text-xs" style="color: var(--text-muted);">
            <span>© {{ date('Y') }} FreelanceHub. All rights reserved.</span>
            <span>Freelancer Management Platform</span>
        </div>
    </footer>

    <script src="{{ asset('js/app-ui.js') }}"></script>
</body>
</html>