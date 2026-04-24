@extends('layout')

@section('content')

<div class="space-y-8">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <p class="text-amber-400 text-sm font-medium tracking-widest uppercase mb-1">Relationships</p>
            <h2 style="font-family:'Playfair Display',serif;" class="text-4xl font-bold text-white">Clients</h2>
        </div>
        @can('admin')
        <a href="/clients/create"
           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-[#0a0f1e] transition-all duration-200 hover:-translate-y-0.5 hover:shadow-lg hover:shadow-amber-500/25"
           style="background: linear-gradient(135deg, #f59e0b, #d97706);">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
            </svg>
            Add Client
        </a>
        @endcan
    </div>

    {{-- Table Card --}}
    <div class="bg-[#111827] border border-white/5 rounded-2xl overflow-hidden">

        {{-- Table Header --}}
        <div class="grid grid-cols-12 px-6 py-3 border-b border-white/5 bg-white/[0.02]">
            <div class="col-span-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Client</div>
            <div class="col-span-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Email</div>
            <div class="col-span-2 text-xs font-medium text-gray-500 uppercase tracking-wider">Projects</div>
            <div class="col-span-2 text-xs font-medium text-gray-500 uppercase tracking-wider">Since</div>
            <div class="col-span-1 text-xs font-medium text-gray-500 uppercase tracking-wider text-right">Actions</div>
        </div>

        @forelse($clients as $client)
        @php
            $initials = collect(explode(' ', $client->name))->map(fn($w) => strtoupper($w[0] ?? ''))->take(2)->join('');
        @endphp
        <div class="grid grid-cols-12 px-6 py-4 border-b border-white/[0.04] hover:bg-white/[0.02] transition-colors items-center group">

            {{-- Name + Avatar --}}
            <div class="col-span-4 flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-purple-600 to-purple-900 flex items-center justify-center text-xs font-bold text-white flex-shrink-0">
                    {{ $initials }}
                </div>
                <div>
                    <p class="font-medium text-white text-sm">{{ $client->name }}</p>
                    @if($client->company)
                    <p class="text-xs text-gray-600">{{ $client->company }}</p>
                    @endif
                </div>
            </div>

            {{-- Email --}}
            <div class="col-span-3">
                <p class="text-sm text-gray-400">{{ $client->email }}</p>
            </div>

            {{-- Projects Count --}}
            <div class="col-span-2">
                <div class="flex items-center gap-2">
                    <span class="text-sm font-semibold text-white">{{ $client->projects_count ?? 0 }}</span>
                    <span class="text-xs text-gray-600">project{{ ($client->projects_count ?? 0) !== 1 ? 's' : '' }}</span>
                </div>
            </div>

            {{-- Since --}}
            <div class="col-span-2">
                <p class="text-sm text-gray-500">{{ $client->created_at?->format('M j, Y') ?? '—' }}</p>
            </div>

            {{-- Actions --}}
            <div class="col-span-1 flex items-center justify-end gap-1">
                <a href="/clients/{{ $client->id }}"
                   class="w-8 h-8 rounded-lg bg-white/5 hover:bg-white/10 flex items-center justify-center transition-colors opacity-0 group-hover:opacity-100">
                    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                    </svg>
                </a>
            </div>

        </div>
        @empty
        <div class="flex flex-col items-center justify-center py-16 text-center">
            <div class="w-14 h-14 bg-white/5 rounded-2xl flex items-center justify-center mb-4">
                <svg class="w-7 h-7 text-gray-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/>
                </svg>
            </div>
            <p class="text-gray-500 font-medium">No clients yet</p>
            <p class="text-gray-600 text-sm mt-1">Add your first client to the platform</p>
            @can('admin')
            <a href="/clients/create" class="mt-5 text-sm text-amber-400 hover:text-amber-300 font-medium transition-colors">+ Add Client</a>
            @endcan
        </div>
        @endforelse

    </div>

    {{-- Footer / Pagination --}}
    <div class="flex items-center justify-between text-xs text-gray-600">
        <span>{{ $clients->count() }} client{{ $clients->count() !== 1 ? 's' : '' }}</span>
        @if($clients instanceof \Illuminate\Pagination\LengthAwarePaginator && $clients->hasPages())
            {{ $clients->links() }}
        @endif
    </div>

</div>

@endsection
