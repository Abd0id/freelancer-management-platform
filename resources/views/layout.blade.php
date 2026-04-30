<!DOCTYPE html>
<html lang="en" data-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Freelancer Platform</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex flex-col" style="background-color: var(--bg-base); color: var(--text-primary);">

    <header class="sticky top-0 z-50 backdrop-blur-sm"
        style="background-color: var(--header-bg); border-bottom: 1px solid var(--border);">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">


            {{-- Logo --}}
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-amber-400 rounded-lg flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-[#0a0f1e]" fill="none" stroke="currentColor" stroke-width="2.5"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0M12 12.75h.008v.008H12v-.008z" />
                    </svg>
                </div>
                <a style="font-family:'Playfair Display',serif; color: var(--text-primary);"
                    href="{{ route('welcome') }}" class="text-lg font-bold">FreelanceHub</a>
            </div>

            {{-- Nav --}}
            <nav class="hidden md:flex items-center gap-8">
                <a href="{{ route(Auth::user()->role . '.index') }}"
                    class="nav-link text-sm font-medium pb-0.5 transition-colors"
                    style="color: var(--text-secondary);">Dashboard</a>
                    @if (Auth::user()->role == 'manager')
                    
                    <a href="{{ route('project.mine') }}" class="nav-link text-sm font-medium pb-0.5 transition-colors"
                    style="color: var(--text-secondary);">My Projects</a>
                    <a href="{{ route('users.index') }}" class="nav-link text-sm font-medium pb-0.5 transition-colors"
                    style="color: var(--text-secondary);">Users</a>
                    <a href="{{ route('payment.index') }}" class="nav-link text-sm font-medium pb-0.5 transition-colors"
                    style="color: var(--text-secondary);">Payments</a>
                    @elseif(Auth::user()->role == 'freelancer')
                                        <a href="{{ route('project.mine') }}" class="nav-link text-sm font-medium pb-0.5 transition-colors"
                    style="color: var(--text-secondary);">My Projects</a>
                    <a href="{{ route('users.index') }}" class="nav-link text-sm font-medium pb-0.5 transition-colors"
                    style="color: var(--text-secondary);">Users</a>
                    <a href="{{ route('payment.index') }}" class="nav-link text-sm font-medium pb-0.5 transition-colors"
                    style="color: var(--text-secondary);">Deliverables</a>
                    @endif

            </nav>

            {{-- Avatar dropdown (single control for everything) --}}
            @auth
                @php
                    $navInitials = collect(explode(' ', Auth::user()->name))->map(fn($w) => strtoupper($w[0] ?? ''))->take(2)->join('');
                @endphp

                <div class="relative" data-dropdown="user">

                    {{-- Trigger button --}}
                    <button onclick="FH.toggle('user')"
                        class="flex items-center gap-2 pl-1 pr-2.5 py-1 rounded-xl transition-all focus:outline-none"
                        style="background:var(--bg-elevated); border:1px solid var(--border);"
                        onmouseover="this.style.borderColor='var(--border-hover)'"
                        onmouseout="this.style.borderColor='var(--border)'">

                        {{-- Avatar circle with gradient set via JS role color --}}
                        <span data-role-avatar="{{ Auth::user()->role }}"
                            class="w-7 h-7 rounded-lg flex items-center justify-center text-xs font-bold text-white flex-shrink-0">
                            {{ $navInitials }}
                        </span>

                        <span class="text-sm font-medium hidden sm:block max-w-[96px] truncate"
                            style="color:var(--text-primary);">
                            {{ Auth::user()->name }}
                        </span>

                        <svg id="user-chevron" data-dropdown-chevron
                            class="w-3.5 h-3.5 transition-transform duration-200 flex-shrink-0"
                            style="color:var(--text-muted);" fill="none" stroke="currentColor" stroke-width="2.5"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                        </svg>
                    </button>

                    {{-- Dropdown panel --}}
                    <div id="user-panel" data-dropdown-panel
                        class="hidden absolute right-0 mt-2 w-60 rounded-2xl z-50 overflow-hidden"
                        style="background:var(--bg-surface); border:1px solid var(--border); box-shadow:0 16px 48px rgba(0,0,0,0.22);">

                        {{-- User info header --}}
                        <div class="px-4 py-3.5" style="border-bottom:1px solid var(--border);">
                            <p class="text-sm font-semibold truncate" style="color:var(--text-primary);">
                                {{ Auth::user()->name }}
                            </p>
                            <p class="text-xs truncate mt-0.5" style="color:var(--text-muted);">{{ Auth::user()->email }}
                            </p>
                            <span data-role-badge="{{ Auth::user()->role }}"
                                class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium border mt-2">
                                {{ ucfirst(Auth::user()->role) }}
                            </span>
                        </div>

                        {{-- Theme toggle row --}}
                        <div class="px-4 py-1.5" style="border-bottom:1px solid var(--border);">
                            <button data-theme-toggle
                                class="w-full flex items-center justify-between py-2.5 text-sm transition-colors rounded-lg px-1 -mx-1"
                                style="color:var(--text-secondary);" onmouseover="this.style.color='var(--text-primary)'"
                                onmouseout="this.style.color='var(--text-secondary)'">
                                <span class="flex items-center gap-3">
                                    {{-- Moon (dark mode) --}}
                                    <svg class="icon-moon w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                                    </svg>
                                    {{-- Sun (light mode) --}}
                                    <svg class="icon-sun w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
                                    </svg>
                                    {{-- Label updates via JS --}}
                                    <span data-theme-label class="text-sm">Light mode</span>
                                </span>
                                {{-- Toggle pill --}}
                                <span class="theme-pill w-9 h-5 rounded-full relative flex-shrink-0 transition-colors"
                                    style="background:var(--bg-elevated); border:1px solid var(--border);">
                                    <span
                                        class="theme-pill-dot absolute top-0.5 w-4 h-4 rounded-full bg-amber-400 transition-all duration-200"
                                        style="left:var(--pill-pos, 0.125rem);">
                                    </span>
                                </span>
                            </button>
                        </div>

                        {{-- Links --}}
                        <div class="py-1.5">

                            {{-- Notifications --}}
                            <a href="" class="flex items-center gap-3 px-4 py-2.5 text-sm transition-colors"
                                style="color:var(--text-secondary);"
                                onmouseover="this.style.background='var(--bg-elevated)';this.style.color='var(--text-primary)'"
                                onmouseout="this.style.background='transparent';this.style.color='var(--text-secondary)'">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                                </svg>
                                Notifications
                                @if(isset($unreadNotifications) && $unreadNotifications > 0)
                                    <span
                                        class="ml-auto text-[10px] font-bold px-1.5 py-0.5 rounded-full bg-amber-400 text-[#0a0f1e] leading-none">
                                        {{ $unreadNotifications > 9 ? '9+' : $unreadNotifications }}
                                    </span>
                                @endif
                            </a>

                            {{-- Profile --}}
                            <a href="" class="flex items-center gap-3 px-4 py-2.5 text-sm transition-colors"
                                style="color:var(--text-secondary);"
                                onmouseover="this.style.background='var(--bg-elevated)';this.style.color='var(--text-primary)'"
                                onmouseout="this.style.background='transparent';this.style.color='var(--text-secondary)'">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                </svg>
                                My Profile
                            </a>

                        </div>

                        {{-- Divider --}}
                        <div style="border-top:1px solid var(--border);"></div>

                        {{-- Sign out --}}
                        <div class="py-1.5">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="w-full flex items-center gap-3 px-4 py-2.5 text-sm text-red-400 transition-colors"
                                    onmouseover="this.style.background='rgba(239,68,68,0.06)'"
                                    onmouseout="this.style.background='transparent'">
                                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                                    </svg>
                                    Sign out
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            @endauth

        </div>

    </header>

    <main class="flex-1 max-w-7xl mx-auto w-full px-6 py-10">
        @if(session('success'))
            <div class="flex items-center gap-3 bg-emerald-500/10 border border-emerald-500/20 rounded-xl px-4 py-3">
                <svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z"
                        clip-rule="evenodd" />
                </svg>
                <p class="text-sm text-emerald-400">{{ session('success') }}</p>
            </div>
        @endif
        @yield('content')
    </main>

    <footer style="border-top: 1px solid var(--border);" class="py-6">
        <div class="max-w-7xl mx-auto px-6 flex items-center justify-between text-xs" style="color: var(--text-muted);">
            <span>© {{ date('Y') }} FreelanceHub. All rights reserved.</span>
            <span>Freelancer Management Platform</span>
        </div>
    </footer>
</body>

</html>