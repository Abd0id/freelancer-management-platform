@extends('layout')

@section('content')
    <div class="space-y-10 pb-12">

        {{-- 1. DASHBOARD HEADER --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <p class="text-amber-400 text-sm font-medium tracking-widest uppercase mb-1">Freelancer Workspace</p>
                <h2 style="font-family:'Playfair Display',serif;" class="text-4xl font-bold text-white">My Dashboard
                </h2>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('project.index') }}"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-[#0a0f1e] transition-all duration-200 hover:-translate-y-0.5 hover:shadow-lg hover:shadow-amber-500/25"
                    style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                    </svg>
                    Browse Projects
                </a>
            </div>
        </div>

        {{-- 2. KEY PERFORMANCE INDICATORS (KPIs) --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            {{-- Active Projects --}}
            <div class="bg-[#111827] border border-white/5 p-6 rounded-2xl relative overflow-hidden group hover:border-white/10 transition-colors">
                <div class="absolute top-0 right-0 p-3 opacity-10 group-hover:opacity-20 transition-opacity">
                    <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Active Projects</p>
                <h3 class="text-3xl font-bold text-white mt-2">{{ $activeProjectsCount }}</h3>
                <p class="text-emerald-400 text-xs mt-2 flex items-center gap-1">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    Currently working on
                </p>
            </div>

            {{-- Pending Deliverables --}}
            <div class="bg-[#111827] border border-white/5 p-6 rounded-2xl relative overflow-hidden group hover:border-white/10 transition-colors">
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Pending Deliverables</p>
                <h3 class="text-3xl font-bold text-white mt-2">{{ $pendingDeliverablesCount }}</h3>
                <p class="text-amber-400 text-xs mt-2 italic">Awaiting submission</p>
            </div>

            {{-- Total Earned --}}
            <div class="bg-[#111827] border border-white/5 p-6 rounded-2xl relative overflow-hidden group hover:border-white/10 transition-colors">
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Total Earned</p>
                <h3 class="text-3xl font-bold text-white mt-2">${{ number_format($totalEarned, 2) }}</h3>
                <p class="text-gray-400 text-xs mt-2">Lifetime earnings</p>
            </div>

            {{-- Total Projects --}}
            <div class="bg-[#111827] border border-white/5 p-6 rounded-2xl relative overflow-hidden group hover:border-white/10 transition-colors">
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Total Projects</p>
                <h3 class="text-3xl font-bold text-white mt-2">{{ $projects->count() }}</h3>
                <p class="text-gray-400 text-xs mt-2">Assigned to you</p>
            </div>
        </div>

        {{-- 3. MY PROJECTS --}}
        <div class="bg-[#111827] border border-white/5 rounded-2xl overflow-hidden">
            <div class="p-6 border-b border-white/5 flex items-center justify-between">
                <h3 class="text-white font-bold text-lg">My Projects</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-white/[0.02] text-gray-400 text-[10px] uppercase tracking-widest font-bold">
                        <tr>
                            <th class="px-6 py-4">Project Name</th>
                            <th class="px-6 py-4">Manager</th>
                            <th class="px-6 py-4">Timeline</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @forelse($projects->take(5) as $project)
                            <tr class="hover:bg-white/[0.01] transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex flex-col">
                                        <span class="text-white font-medium text-sm">{{ $project->name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-gray-400 text-sm">{{ $project->manager->name ?? 'Unassigned' }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-xs text-gray-300">
                                        {{ $project->start_date }} - {{ $project->end_date }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span @php
                                        $statusStyles = [
                                            'active' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
                                            'in_progress' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
                                            'completed' => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
                                            'pending' => 'bg-amber-500/10 text-amber-400 border-amber-500/20',
                                            'cancelled' => 'bg-red-500/10 text-red-400 border-red-500/20',
                                        ];
                                        $style = $statusStyles[strtolower($project->status)] ?? 'bg-gray-500/10 text-gray-400 border-gray-500/20';
                                    @endphp
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium border {{ $style }}">
                                        <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                        {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('project.show', $project->id) }}"
                                        class="text-gray-500 hover:text-white transition">
                                        <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 5l7 7-7 7" />
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500 text-sm">
                                    You have not been assigned to any projects yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- 4. RECENT PAYMENTS --}}
        <div class="bg-[#111827] border border-white/5 rounded-2xl overflow-hidden mt-8">
            <div class="p-6 border-b border-white/5 flex items-center justify-between">
                <h3 class="text-white font-bold text-lg">Recent Payments</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-white/[0.02] text-gray-400 text-[10px] uppercase tracking-widest font-bold">
                        <tr>
                            <th class="px-6 py-4">Project Name</th>
                            <th class="px-6 py-4">Amount</th>
                            <th class="px-6 py-4">Date</th>
                            <th class="px-6 py-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @forelse($recentPayments as $payment)
                            <tr class="hover:bg-white/[0.01] transition-colors">
                                <td class="px-6 py-4">
                                    <span class="text-white font-medium text-sm">{{ $payment->project->name ?? 'N/A' }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-emerald-400 font-bold">${{ number_format($payment->amount, 2) }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-gray-400 text-sm">{{ $payment->created_at->format('M d, Y') }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span @php
                                        $statusStyles = [
                                            'completed' => 'text-emerald-400',
                                            'pending' => 'text-amber-400',
                                            'failed' => 'text-red-400',
                                        ];
                                        $style = $statusStyles[strtolower($payment->status)] ?? 'text-gray-400';
                                    @endphp
                                        class="text-sm font-medium {{ $style }}">
                                        {{ ucfirst($payment->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-gray-500 text-sm">
                                    No payment history found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection
