<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FreelanceHub – Freelancer Management Platform</title>
    @vite('resources/css/app.css')
    <script>
        (function(){var s=localStorage.getItem('fh-theme');if(s){document.documentElement.setAttribute('data-theme',s);}else if(window.matchMedia('(prefers-color-scheme: light)').matches){document.documentElement.setAttribute('data-theme','light');}})();
    </script>
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>

<body class="min-h-screen overflow-x-hidden" style="background-color: var(--bg-base); color: var(--text-primary);">

    {{-- Top Bar --}}
    <header class="fixed top-0 left-0 right-0 z-50 backdrop-blur-md" style="border-bottom: 1px solid var(--border); background-color: var(--bg-base); opacity: 0.92;">
        <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-amber-400 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-[#0a0f1e]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0M12 12.75h.008v.008H12v-.008z"/>
                    </svg>
                </div>
                <span style="font-family:'Playfair Display',serif; color: var(--text-primary);" class="text-lg font-bold">FreelanceHub</span>
            </div>
            <div class="flex items-center gap-3">
                <button data-theme-toggle aria-label="Toggle theme" class="theme-toggle">
                    <svg class="icon-moon w-4 h-4" style="color: var(--text-secondary);" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z"/>
                    </svg>
                    <svg class="icon-sun w-4 h-4" style="color: var(--text-secondary);" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/>
                    </svg>
                </button>
                <a href="/login"    class="btn-secondary px-5 py-2 rounded-xl text-sm font-medium">Login</a>
                <a href="/register" class="btn-primary  px-5 py-2 rounded-xl text-sm font-semibold text-[#0a0f1e]">Get started</a>
            </div>
        </div>
    </header>

    {{-- Hero --}}
    <section class="hero-gradient min-h-screen flex items-center pt-20">
        <div class="max-w-6xl mx-auto px-6 py-24 text-center">

            <div class="inline-flex items-center gap-2 rounded-full px-4 py-1.5 mb-8" style="background: rgba(245,158,11,0.1); border: 1px solid rgba(245,158,11,0.2);">
                <div class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></div>
                <span class="text-xs font-medium text-amber-500 tracking-wide">Freelancer Management Platform</span>
            </div>

            <h1 style="font-family:'Playfair Display',serif; color: var(--text-primary);" class="text-5xl md:text-7xl font-bold leading-tight mb-6">
                Manage freelancers<br>
                <span class="italic text-amber-400">without the chaos</span>
            </h1>

            <p class="text-lg max-w-2xl mx-auto mb-10 leading-relaxed" style="color: var(--text-secondary);">
                Centralize your projects, contracts, payments, and deadlines in one secure platform. Stop juggling spreadsheets — start delivering results.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 mb-16">
                <a href="{{ route('register.index') }}" class="btn-primary px-8 py-4 rounded-2xl text-[#0a0f1e] font-semibold text-base w-full sm:w-auto">
                    Create free account →
                </a>
                <a href="{{ route('login.index') }}" class="btn-secondary px-8 py-4 rounded-2xl font-medium text-base w-full sm:w-auto" style="color: var(--text-primary);">
                    Sign in
                </a>
            </div>

            <div class="glow-line h-px w-full max-w-xs mx-auto mb-16 opacity-60"></div>

            {{-- Features --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 text-left mt-8">

                <div class="feature-card rounded-2xl p-6">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-4" style="background: rgba(59,130,246,0.12);">
                        <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold mb-2" style="color: var(--text-primary);">Project Tracking</h3>
                    <p class="text-sm leading-relaxed" style="color: var(--text-secondary);">Create, assign, and monitor projects with real-time status updates and deadline tracking.</p>
                </div>

                <div class="feature-card rounded-2xl p-6">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-4" style="background: rgba(245,158,11,0.12);">
                        <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold mb-2" style="color: var(--text-primary);">Freelancer Management</h3>
                    <p class="text-sm leading-relaxed" style="color: var(--text-secondary);">Manage freelancer profiles, availability status, and assignments all in one place.</p>
                </div>

                <div class="feature-card rounded-2xl p-6">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-4" style="background: rgba(16,185,129,0.12);">
                        <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold mb-2" style="color: var(--text-primary);">Payment Validation</h3>
                    <p class="text-sm leading-relaxed" style="color: var(--text-secondary);">Track payment history, validate completed deliverables, and maintain a full audit log.</p>
                </div>

            </div>

        </div>
    </section>

    <script src="{{ asset('js/app-ui.js') }}"></script>
</body>
</html>