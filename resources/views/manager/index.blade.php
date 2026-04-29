@extends('layout')

@section('content')
    <div class="space-y-10 pb-12">

        {{-- 1. DASHBOARD HEADER --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <p class="text-amber-400 text-sm font-medium tracking-widest uppercase mb-1">Management Overview</p>
                <h2 style="font-family:'Playfair Display',serif;" class="text-4xl font-bold text-white">Project Dashboard
                </h2>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('project.create')}}"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-[#0a0f1e] transition-all duration-200 hover:-translate-y-0.5 hover:shadow-lg hover:shadow-amber-500/25"
                    style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    New Project
                </a>
            </div>
        </div>

        {{-- 2. KEY PERFORMANCE INDICATORS (KPIs) --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            {{-- Active Projects --}}
            <div class="bg-[#111827] border border-white/5 p-6 rounded-2xl relative overflow-hidden group">
                <div class="absolute top-0 right-0 p-3 opacity-10 group-hover:opacity-20 transition-opacity">
                    <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Active Projects</p>
                <h3 class="text-3xl font-bold text-white mt-2">{{ $projects->where('status', 'in_progress')->count() }}</h3>
                <p class="text-emerald-400 text-xs mt-2 flex items-center gap-1">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    Live Progress
                </p>
            </div>

            {{-- Pending Deliverables --}}
            <div class="bg-[#111827] border border-white/5 p-6 rounded-2xl relative overflow-hidden group">
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Review Required</p>
                <h3 class="text-3xl font-bold text-white mt-2">{{ $pendingDeliverablesCount ?? 0 }}</h3>
                <p class="text-amber-400 text-xs mt-2 italic">Awaiting Approval</p>
            </div>

            {{-- Total Revenue/Payments --}}
            <div class="bg-[#111827] border border-white/5 p-6 rounded-2xl relative overflow-hidden group">
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Capital Deployed</p>
                <h3 class="text-3xl font-bold text-white mt-2">${{ number_format($totalPayments ?? 0, 2) }}</h3>
                <p class="text-gray-400 text-xs mt-2">Across all contracts</p>
            </div>

            {{-- Total Freelancers --}}
            <div class="bg-[#111827] border border-white/5 p-6 rounded-2xl relative overflow-hidden group">
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Active Talent</p>
                <h3 class="text-3xl font-bold text-white mt-2">{{ $freelancers->where('is_active', 1)->count() }}</h3>
                <p class="text-gray-400 text-xs mt-2">Verified Experts</p>
            </div>
        </div>

        {{-- 3. PROJECT PROGRESS MONITOR --}}
        <div class="bg-[#111827] border border-white/5 rounded-2xl overflow-hidden">
            <div class="p-6 border-b border-white/5 flex items-center justify-between">
                <h3 class="text-white font-bold text-lg">Ongoing Projects</h3>
                <a href="{{ route('project.index') }}" class="text-amber-400 text-xs hover:underline">View All Projects</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-white/[0.02] text-gray-400 text-[10px] uppercase tracking-widest font-bold">
                        <tr>
                            <th class="px-6 py-4">Project Name</th>
                            <th class="px-6 py-4">Timeline</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @foreach($projects->take(5) as $project)
                            <tr class="hover:bg-white/[0.01] transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex flex-col">
                                        <span class="text-white font-medium text-sm">{{ $project->name }}</span>
                                        <span class="text-gray-500 text-xs">Manager ID: {{ $project->manager_id }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-xs text-gray-300">
                                        {{ $project->start_date }} -
                                        {{ $project->end_date }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span @php
                                        $statusStyles = [
                                            'active' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
                                            'completed' => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
                                            'pending' => 'bg-amber-500/10 text-amber-400 border-amber-500/20',
                                            'cancelled' => 'bg-red-500/10 text-red-400 border-red-500/20',
                                        ];
                                        $style = $statusStyles[strtolower($project->status)] ?? 'bg-gray-500/10 text-gray-400 border-gray-500/20';
                                    @endphp
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium border {{ $style }}">
                                        <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                        {{ ($project->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{   route('project.show', $project->id) }}"
                                        class="text-gray-500 hover:text-white transition">
                                        <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 5l7 7-7 7" />
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- 4. FREELANCER TALENT POOL --}}
        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-white font-bold text-lg">Freelancer Talent Pool</h3>
                <div class="flex items-center gap-2">
                    @foreach(['All', 'active', 'inactive'] as $s)
                                <a href="{{ $s === 'All' ? '/freelancers' : '/freelancers?status=' . $s }}" class="px-3.5 py-1.5 rounded-lg text-xs font-medium transition-colors
                                                   {{ (request('status', 'All') === ($s === 'All' ? 'All' : $s))
                        ? 'bg-amber-400/15 text-amber-400 border border-amber-400/30'
                        : 'text-gray-500 hover:text-gray-300 border border-white/5 hover:border-white/10' }}">
                                    {{ $s }}
                                </a>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($freelancers as $freelancer)
                    <div class="bg-[#111827] border border-white/5 rounded-2xl p-5 hover:border-amber-400/30 transition-all">
                        <div class="flex items-center gap-4 mb-4">
                            <div
                                class="w-12 h-12 rounded-full bg-gradient-to-tr from-amber-500 to-orange-600 flex items-center justify-center text-white font-bold">
                                {{ substr($freelancer->name, 0, 1) }}
                            </div>
                            <div>
                                <h4 class="text-white font-bold text-sm">{{ $freelancer->name }}</h4>
                                <p class="text-gray-500 text-xs">{{ $freelancer->email }}</p>
                            </div>
                        </div>

                        <div class="flex justify-between items-center pt-4 border-t border-white/5">
                            <span class="text-[10px] text-gray-500 uppercase font-bold tracking-widest">Account Status</span>
                            <span class="{{ $freelancer->is_active ? 'text-emerald-400' : 'text-gray-600' }} text-xs font-bold">
                                {{ $freelancer->is_active ? '● ACTIVE' : '○ INACTIVE' }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
@endsection