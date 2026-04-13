<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Freelancer Platform</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @viteReactRefresh
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy: {
                            900: '#0a0f1e',
                            800: '#111827',
                            700: '#1a2540',
                            600: '#243058',
                        },
                        amber: {
                            400: '#fbbf24',
                            500: '#f59e0b',
                        }
                    },
                    fontFamily: {
                        display: ['"Playfair Display"', 'serif'],
                        body: ['"DM Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Playfair+Display:wght@600;700&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'DM Sans', sans-serif;
        }

        .nav-link {
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: #fbbf24;
            transition: width 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .sidebar-item:hover .sidebar-icon {
            transform: translateX(4px);
        }
    </style>
</head>

<body class="bg-[#0a0f1e] text-gray-100 min-h-screen flex flex-col">

    {{-- Top Navigation Bar --}}
    <header class="bg-[#111827] border-b border-white/5 sticky top-0 z-50 backdrop-blur-sm">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            {{-- Logo --}}
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-amber-400 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-navy-900" fill="none" stroke="currentColor" stroke-width="2.5"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0M12 12.75h.008v.008H12v-.008z" />
                    </svg>
                </div>
                <span class="font-display text-lg font-bold text-white tracking-tight">FreelanceHub</span>
            </div>

            {{-- Navigation --}}
            <nav class="hidden md:flex items-center gap-8">
                <a href="{{ route('dashboard.index') }}"
                    class="nav-link text-sm font-medium text-gray-300 hover:text-white transition-colors pb-0.5">Dashboard</a>
                <a href="{{ route('project.index') }}"
                    class="nav-link text-sm font-medium text-gray-300 hover:text-white transition-colors pb-0.5">Projects</a>
                <a href="{{ route('login.index') }}"
                    class="nav-link text-sm font-medium text-gray-300 hover:text-white transition-colors pb-0.5">Users</a>
                <a href=""
                    class="nav-link text-sm font-medium text-gray-300 hover:text-white transition-colors pb-0.5">Payments</a>
            </nav>

            {{-- User Actions --}}
            <div class="flex items-center gap-4">
                <button
                    class="w-8 h-8 rounded-full bg-white/5 hover:bg-white/10 flex items-center justify-center transition-colors">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                    </svg>
                </button>
                @auth
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button
                            class="text-sm font-medium text-gray-400 hover:text-amber-400 transition-colors">Logout</button>
                    </form>
                @endauth
            </div>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="flex-1 max-w-7xl mx-auto w-full px-6 py-10">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="border-t border-white/5 py-6">
        <div class="max-w-7xl mx-auto px-6 flex items-center justify-between text-xs text-gray-600">
            <span>© {{ date('Y') }} FreelanceHub. All rights reserved.</span>
            <span>Freelancer Management Platform</span>
        </div>
    </footer>

</body>

</html>