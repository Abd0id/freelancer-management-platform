<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register – FreelanceHub</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        (function(){var s=localStorage.getItem('fh-theme');if(s){document.documentElement.setAttribute('data-theme',s);}else if(window.matchMedia('(prefers-color-scheme: light)').matches){document.documentElement.setAttribute('data-theme','light');}})();
    </script>
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>

<body class="bg-pattern min-h-screen flex items-center justify-center px-4 py-12" style="background-color: var(--bg-base);">

    {{-- Theme toggle --}}
    <div class="fixed top-4 right-4 z-50">
        <button data-theme-toggle aria-label="Toggle theme" class="theme-toggle">
            <svg class="icon-moon w-4 h-4" style="color: var(--text-secondary);" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z"/>
            </svg>
            <svg class="icon-sun w-4 h-4" style="color: var(--text-secondary);" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/>
            </svg>
        </button>
    </div>

    <div class="w-full max-w-lg">

        <div class="text-center mb-8">
            <div class="inline-flex items-center gap-3 mb-5">
                <div class="w-9 h-9 bg-amber-400 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-[#0a0f1e]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0M12 12.75h.008v.008H12v-.008z"/>
                    </svg>
                </div>
                <span style="font-family:'Playfair Display',serif; color: var(--text-primary);" class="text-xl font-bold">FreelanceHub</span>
            </div>
            <h1 style="font-family:'Playfair Display',serif; color: var(--text-primary);" class="text-3xl font-bold">Create your account</h1>
            <p class="mt-2 text-sm" style="color: var(--text-secondary);">Join the platform to manage freelance projects</p>
        </div>

        <div class="rounded-3xl p-8" style="background-color: var(--bg-surface); border: 1px solid var(--border); box-shadow: var(--shadow-card);">

            @if ($errors->any())
            <div class="mb-6 rounded-xl p-4" style="background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.2);">
                <ul class="text-sm text-red-400 space-y-1">
                    @foreach ($errors->all() as $error)
                    <li class="flex items-center gap-2">
                        <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                        </svg>
                        {{ $error }}
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="/register" method="POST" class="space-y-5">
                @csrf

                <div class="space-y-1.5">
                    <label class="block text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Full name</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="John Doe" required class="input-field w-full px-4 py-3 rounded-xl text-sm">
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Email address</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required class="input-field w-full px-4 py-3 rounded-xl text-sm">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="block text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Password</label>
                        <input type="password" name="password" placeholder="••••••••" required class="input-field w-full px-4 py-3 rounded-xl text-sm">
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Confirm</label>
                        <input type="password" name="password_confirmation" placeholder="••••••••" required class="input-field w-full px-4 py-3 rounded-xl text-sm">
                    </div>
                </div>

                {{-- Role Selection --}}
                <div class="space-y-2">
                    <label class="block text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Your Role</label>
                    <input type="hidden" name="role" id="roleInput" value="{{ old('role') }}" required>
                    <div class="grid grid-cols-3 gap-3">
                        <div class="role-card rounded-xl p-3 text-center {{ old('role') == 'manager' ? 'selected' : '' }}" onclick="selectRole('manager', this)">
                            <div class="text-xl mb-1">🎯</div>
                            <p class="text-xs font-medium" style="color: var(--text-primary);">Manager</p>
                            <p class="text-xs mt-0.5" style="color: var(--text-muted);">Project Lead</p>
                        </div>
                        <div class="role-card rounded-xl p-3 text-center {{ old('role') == 'freelancer' ? 'selected' : '' }}" onclick="selectRole('freelancer', this)">
                            <div class="text-xl mb-1">💼</div>
                            <p class="text-xs font-medium" style="color: var(--text-primary);">Freelancer</p>
                            <p class="text-xs mt-0.5" style="color: var(--text-muted);">Contributor</p>
                        </div>
                        <div class="role-card rounded-xl p-3 text-center {{ old('role') == 'client' ? 'selected' : '' }}" onclick="selectRole('client', this)">
                            <div class="text-xl mb-1">🤝</div>
                            <p class="text-xs font-medium" style="color: var(--text-primary);">Client</p>
                            <p class="text-xs mt-0.5" style="color: var(--text-muted);">Project owner</p>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-primary w-full py-3 rounded-xl font-semibold text-sm tracking-wide mt-2">
                    Create Account
                </button>

                <p class="text-center text-xs pt-1" style="color: var(--text-muted);">
                    By registering, you agree to our <a href="#" class="text-amber-500 hover:underline">Terms of Service</a>
                </p>
            </form>

        </div>

        <p class="text-center text-sm mt-6" style="color: var(--text-muted);">
            Already have an account?
            <a href="/login" class="text-amber-500 hover:text-amber-400 font-medium transition-colors ml-1">Sign in →</a>
        </p>

    </div>

    <script src="{{ asset('js/app-ui.js') }}"></script>
</body>
</html>