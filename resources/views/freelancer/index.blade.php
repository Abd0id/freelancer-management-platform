@extends('layout')

@section('content')

<div class="space-y-8">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <p class="text-amber-400 text-sm font-medium tracking-widest uppercase mb-1">Talent</p>
            <h2 style="font-family:'Playfair Display',serif;" class="text-4xl font-bold text-white">Freelancers</h2>
        </div>
        @can('admin')
        <a href="/freelancers/create"
           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-[#0a0f1e] transition-all duration-200 hover:-translate-y-0.5 hover:shadow-lg hover:shadow-amber-500/25"
           style="background: linear-gradient(135deg, #f59e0b, #d97706);">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
            </svg>
            Add Freelancer
        </a>
        @endcan
    </div>

    {{-- Status Filter Tabs --}}
    <div class="flex items-center gap-2 flex-wrap">
        @foreach(['All', 'active', 'inactive'] as $s)
        <a href="{{ $s === 'All' ? '/freelancers' : '/freelancers?status='.$s }}"
           class="px-3.5 py-1.5 rounded-lg text-xs font-medium transition-colors border
           {{ (request('status', 'All') === ($s === 'All' ? 'All' : $s))
               ? 'bg-amber-400/15 text-amber-400 border-amber-400/30'
               : 'text-gray-500 hover:text-gray-300 border-white/5 hover:border-white/10' }}">
            {{ ucfirst($s) }}
        </a>
        @endforeach
    </div>

    {{-- Cards Grid --}}
    @if($freelancers->count())
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($freelancers as $freelancer)
        @php
            $initials = collect(explode(' ', $freelancer->name))->map(fn($w) => strtoupper($w[0] ?? ''))->take(2)->join('');
            $isActive = strtolower($freelancer->status ?? 'active') === 'active';
        @endphp
        <div class="group bg-[#111827] border border-white/5 rounded-2xl p-6 hover:border-amber-400/20 transition-all duration-300 hover:-translate-y-0.5">

            {{-- Top row --}}
            <div class="flex items-start justify-between mb-4">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-amber-500 to-orange-700 flex items-center justify-center text-sm font-bold text-white shadow-sm flex-shrink-0">
                        {{ $initials }}
                    </div>
                    <div>
                        <p class="font-semibold text-white text-sm">{{ $freelancer->name }}</p>
                        <p class="text-xs text-gray-500">{{ $freelancer->email }}</p>
                    </div>
                </div>
                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-medium border
                    {{ $isActive
                        ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20'
                        : 'bg-gray-500/10 text-gray-400 border-gray-500/20' }}">
                    <span class="w-1.5 h-1.5 rounded-full bg-current {{ $isActive ? 'animate-pulse' : '' }}"></span>
                    {{ $isActive ? 'Active' : 'Inactive' }}
                </span>
            </div>

            {{-- Skills --}}
            @if(!empty($freelancer->skills))
            <div class="flex flex-wrap gap-1.5 mb-4">
                @foreach(array_slice(explode(',', $freelancer->skills), 0, 4) as $skill)
                <span class="px-2 py-0.5 rounded-md text-xs font-medium bg-white/5 text-gray-400 border border-white/5">
                    {{ trim($skill) }}
                </span>
                @endforeach
            </div>
            @endif

            {{-- Stats --}}
            <div class="grid grid-cols-2 gap-3 pt-4 border-t border-white/5">
                <div>
                    <p class="text-xs text-gray-600 mb-0.5">Projects</p>
                    <p class="text-sm font-semibold text-white">{{ $freelancer->projects_count ?? '—' }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-600 mb-0.5">Joined</p>
                    <p class="text-sm font-semibold text-white">{{ $freelancer->created_at?->format('M Y') ?? '—' }}</p>
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-2 mt-4 opacity-0 group-hover:opacity-100 transition-opacity">
                <a href="/freelancers/{{ $freelancer->id }}"
                   class="flex-1 py-2 rounded-lg text-xs font-medium text-center text-gray-300 hover:text-white transition-colors"
                   style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08);">
                    View Profile
                </a>
                @can('admin')
                <a href="/freelancers/{{ $freelancer->id }}/edit"
                   class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-amber-400/10 transition-colors"
                   style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08);">
                    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/>
                    </svg>
                </a>
                @endcan
            </div>

        </div>
        @endforeach
    </div>
    @else
    <div class="bg-[#111827] border border-white/5 rounded-2xl flex flex-col items-center justify-center py-20 text-center">
        <div class="w-14 h-14 bg-white/5 rounded-2xl flex items-center justify-center mb-4">
            <svg class="w-7 h-7 text-gray-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
            </svg>
        </div>
        <p class="text-gray-500 font-medium">No freelancers found</p>
        <p class="text-gray-600 text-sm mt-1">Add your first freelancer to get started</p>
        @can('admin')
        <a href="/freelancers/create" class="mt-5 text-sm text-amber-400 hover:text-amber-300 font-medium transition-colors">+ Add Freelancer</a>
        @endcan
    </div>
    @endif

    {{-- Pagination --}}
    @if($freelancers instanceof \Illuminate\Pagination\LengthAwarePaginator && $freelancers->hasPages())
    <div>{{ $freelancers->links() }}</div>
    @endif

</div>

@endsection
