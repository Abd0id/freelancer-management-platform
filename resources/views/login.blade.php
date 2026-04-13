<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – FreelanceHub</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Playfair+Display:wght@600;700&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'DM Sans', sans-serif;
        }

        .input-field {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
            transition: all 0.2s ease;
        }

        .input-field:focus {
            background: rgba(255, 255, 255, 0.07);
            border-color: rgba(251, 191, 36, 0.5);
            outline: none;
            box-shadow: 0 0 0 3px rgba(251, 191, 36, 0.08);
        }

        .btn-primary {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            transition: all 0.2s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
            transform: translateY(-1px);
            box-shadow: 0 8px 24px rgba(245, 158, 11, 0.3);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .bg-pattern {
            background-image: radial-gradient(circle at 20% 80%, rgba(251, 191, 36, 0.06) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(59, 130, 246, 0.06) 0%, transparent 50%);
        }
    </style>
</head>

<body class="bg-[#0a0f1e] bg-pattern min-h-screen flex items-center justify-center px-4">

    <div class="w-full max-w-md">

        {{-- Logo --}}
        <div class="text-center mb-10">
            <div class="inline-flex items-center gap-3 mb-6">
                <div class="w-10 h-10 bg-amber-400 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-[#0a0f1e]" fill="none" stroke="currentColor" stroke-width="2.5"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0M12 12.75h.008v.008H12v-.008z" />
                    </svg>
                </div>
                <span style="font-family:'Playfair Display',serif;"
                    class="text-2xl font-bold text-white">FreelanceHub</span>
            </div>
            <h1 style="font-family:'Playfair Display',serif;" class="text-3xl font-bold text-white">Welcome back</h1>
            <p class="text-gray-500 mt-2 text-sm">Sign in to your account to continue</p>
        </div>

        {{-- Card --}}
        <div class="bg-[#111827] border border-white/5 rounded-3xl p-8 shadow-2xl shadow-black/40">

            @if ($errors->any())
                <div class="mb-6 bg-red-500/10 border border-red-500/20 rounded-xl p-4">
                    <ul class="text-sm text-red-400 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li class="flex items-center gap-2">
                                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z"
                                        clip-rule="evenodd" />
                                </svg>
                                {{ $error }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="/login" method="POST" class="space-y-5">
                @csrf

                <div class="space-y-1.5">
                    <label class="block text-xs font-medium text-gray-400 uppercase tracking-wider">Email
                        address</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required
                        class="input-field w-full px-4 py-3 rounded-xl text-white placeholder-gray-600 text-sm">
                </div>

                <div class="space-y-1.5">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-medium text-gray-400 uppercase tracking-wider">Password</label>
                        <a href="/forgot-password"
                            class="text-xs text-amber-400 hover:text-amber-300 transition-colors">Forgot password?</a>
                    </div>
                    <input type="password" name="password" placeholder="••••••••" required
                        class="input-field w-full px-4 py-3 rounded-xl text-white placeholder-gray-600 text-sm">
                </div>

                <div class="flex items-center gap-3 pt-1">
                    <input type="checkbox" name="remember" id="remember"
                        class="w-4 h-4 rounded border-gray-700 bg-white/5 text-amber-400 focus:ring-amber-400/30">
                    <label for="remember" class="text-sm text-gray-400">Remember me for 30 days</label>
                </div>

                <button type="submit"
                    class="btn-primary w-full py-3 rounded-xl text-[#0a0f1e] font-semibold text-sm tracking-wide mt-2">
                    Sign in to Dashboard
                </button>
            </form>

        </div>

        {{-- Footer link --}}
        <p class="text-center text-sm text-gray-600 mt-6">
            Don't have an account?
            <a href="/register" class="text-amber-400 hover:text-amber-300 font-medium transition-colors ml-1">Create
                one →</a>
        </p>

    </div>

</body>

</html>