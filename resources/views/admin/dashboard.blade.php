@extends('layout')

@section('content')

<div class="space-y-8">

    {{-- Header --}}
    <div class="flex items-start justify-between">
        <div>
            <p class="text-amber-400 text-sm font-medium tracking-widest uppercase mb-1">Overview</p>
            <h2 class="font-display text-4xl font-bold text-white">Dashboard</h2>
            <p class="text-gray-400 mt-2">Welcome back, <span class="text-white font-medium">{{ Auth::user()->name }}</span></p>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-xs text-gray-500">{{ now()->format('D, M j Y') }}</span>
            <div class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></div>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-[#111827] border border-white/5 rounded-2xl p-6 hover:border-amber-400/20 transition-all duration-300 group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 bg-blue-500/10 rounded-xl flex items-center justify-center group-hover:bg-blue-500/20 transition-colors">
                    <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z"/>
                    </svg>
                </div>
                <span class="text-xs font-medium text-emerald-400 bg-emerald-400/10 px-2 py-1 rounded-full">Active</span>
            </div>
            <p class="text-3xl font-bold text-white mb-1">{{ $projects->count() }}</p>
            <p class="text-sm text-gray-500">Active Projects</p>
        </div>

        <div class="bg-[#111827] border border-white/5 rounded-2xl p-6 hover:border-amber-400/20 transition-all duration-300 group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 bg-amber-500/10 rounded-xl flex items-center justify-center group-hover:bg-amber-500/20 transition-colors">
                    <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                    </svg>
                </div>
                <span class="text-xs font-medium text-amber-400 bg-amber-400/10 px-2 py-1 rounded-full">Total</span>
            </div>
            <p class="text-3xl font-bold text-white mb-1">{{ $users->count() }}</p>
            <p class="text-sm text-gray-500">Active Users</p>
        </div>

        <div class="bg-[#111827] border border-white/5 rounded-2xl p-6 hover:border-amber-400/20 transition-all duration-300 group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 bg-purple-500/10 rounded-xl flex items-center justify-center group-hover:bg-purple-500/20 transition-colors">
                    <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75"/>
                    </svg>
                </div>
                <span class="text-xs font-medium text-orange-400 bg-orange-400/10 px-2 py-1 rounded-full">Pending</span>
            </div>
            <p class="text-3xl font-bold text-white mb-1">{{ $payments->count() }}</p>
            <p class="text-sm text-gray-500">Pending Payments</p>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div>
        <h3 class="text-sm font-medium text-gray-500 uppercase tracking-widest mb-4">Quick Access</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <a href="{{ route('project.index') }}" class="group flex items-center gap-4 bg-[#111827] border border-white/5 rounded-2xl p-5 hover:border-amber-400/30 hover:bg-[#1a2540] transition-all duration-300">
                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-700 rounded-xl flex items-center justify-center shadow-lg shadow-blue-900/30 flex-shrink-0">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-semibold text-white group-hover:text-amber-400 transition-colors">Manage Projects</p>
                    <p class="text-xs text-gray-500 mt-0.5">Create, assign & track</p>
                </div>
                <svg class="w-4 h-4 text-gray-600 group-hover:text-amber-400 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                </svg>
            </a>

            <a href="{{ route('users.index') }}" class="group flex items-center gap-4 bg-[#111827] border border-white/5 rounded-2xl p-5 hover:border-amber-400/30 hover:bg-[#1a2540] transition-all duration-300">
                <div class="w-12 h-12 bg-gradient-to-br from-amber-500 to-orange-600 rounded-xl flex items-center justify-center shadow-lg shadow-amber-900/30 flex-shrink-0">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-semibold text-white group-hover:text-amber-400 transition-colors">Manage Users</p>
                    <p class="text-xs text-gray-500 mt-0.5">Roles, access & accounts</p>
                </div>
                <svg class="w-4 h-4 text-gray-600 group-hover:text-amber-400 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                </svg>
            </a>

            <a href="{{ route('payment.index') }}" class="group flex items-center gap-4 bg-[#111827] border border-white/5 rounded-2xl p-5 hover:border-amber-400/30 hover:bg-[#1a2540] transition-all duration-300">
                <div class="w-12 h-12 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-xl flex items-center justify-center shadow-lg shadow-emerald-900/30 flex-shrink-0">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-semibold text-white group-hover:text-amber-400 transition-colors">View Payments</p>
                    <p class="text-xs text-gray-500 mt-0.5">History & validation</p>
                </div>
                <svg class="w-4 h-4 text-gray-600 group-hover:text-amber-400 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                </svg>
            </a>

        </div>
    </div>

</div>

@endsection