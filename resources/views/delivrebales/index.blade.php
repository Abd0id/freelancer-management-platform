@extends('layout')

@section('content')

    <div class="space-y-8">

        {{-- Header --}}
        <div class="flex items-center justify-between">
            <div>
                <p class="text-amber-400 text-sm font-medium tracking-widest uppercase mb-1">Work</p>
                <h2 style="font-family:'Playfair Display',serif;" class="text-4xl font-bold text-white">Deliverables</h2>
            </div>
            @auth
                    @if(Auth::user()->role === 'freelancer')
                        <a href="/deliverables/create"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-[#0a0f1e] transition-all duration-200 hover:-translate-y-0.5 hover:shadow-lg hover:shadow-amber-500/25"
                            style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                            </svg>
                            Submit Work
                        </a>

                    @elseif (Auth::user()->role === 'manager')

                        <a href="{{ route('delivrables.create',$id)}}"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-[#0a0f1e] transition-all duration-200 hover:-translate-y-0.5 hover:shadow-lg hover:shadow-amber-500/25"
                            style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            New delivrable
                        </a>
                    @endif
                </div>
            @endauth
    </div>

    {{-- Status Filter --}}
    <div class="flex items-center gap-2">
        @foreach(['All', 'submitted', 'under_review', 'approved', 'rejected'] as $s)
            @php $label = ucfirst(str_replace('_', ' ', $s)); @endphp
            <a href="{{ $s === 'All' ? '/deliverables' : '/deliverables?status=' . $s }}" class="px-3.5 py-1.5 rounded-lg text-xs font-medium transition-colors border
                   {{ (request('status', 'All') === ($s === 'All' ? 'All' : $s))
                ? 'bg-amber-400/15 text-amber-400 border-amber-400/30'
                : 'text-gray-500 hover:text-gray-300 border-white/5 hover:border-white/10' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    {{-- Deliverables List --}}
    @forelse($deliverables as $deliverable)
        @php
            $statusConfig = [
                'submitted' => ['style' => 'bg-blue-500/10 text-blue-400 border-blue-500/20', 'label' => 'Submitted'],
                'under_review' => ['style' => 'bg-amber-500/10 text-amber-400 border-amber-500/20', 'label' => 'Under Review'],
                'approved' => ['style' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20', 'label' => 'Approved'],
                'rejected' => ['style' => 'bg-red-500/10 text-red-400 border-red-500/20', 'label' => 'Rejected'],
            ];
            $sc = $statusConfig[strtolower($deliverable->status)] ?? ['style' => 'bg-gray-500/10 text-gray-400 border-gray-500/20', 'label' => ucfirst($deliverable->status)];
        @endphp

        <div class="group bg-[#111827] border border-white/5 rounded-2xl p-6 hover:border-white/10 transition-all duration-200">
            <div class="flex items-start justify-between gap-4">

                {{-- Left: Icon + Info --}}
                <div class="flex items-start gap-4 flex-1 min-w-0">
                    <div class="w-10 h-10 rounded-xl bg-white/5 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                        </svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-3 flex-wrap mb-1">
                            <h3 class="font-semibold text-white text-sm">{{ $deliverable->title }}</h3>
                            <span
                                class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $sc['style'] }}">
                                <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                {{ $sc['label'] }}
                            </span>
                        </div>
                        <p class="text-sm text-gray-500 mb-3">{{ Str::limit($deliverable->description ?? '', 120) }}</p>
                        <div class="flex items-center gap-4 text-xs text-gray-600 flex-wrap">
                            <span class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75" />
                                </svg>
                                {{ $deliverable->project->name ?? 'Unknown Project' }}
                            </span>
                            <span class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0" />
                                </svg>
                                {{ $deliverable->freelancer->name ?? '—' }}
                            </span>
                            <span class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5" />
                                </svg>
                                Submitted {{ $deliverable->created_at?->diffForHumans() ?? '—' }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Right: Actions --}}
                <div class="flex items-center gap-2 flex-shrink-0 opacity-0 group-hover:opacity-100 transition-opacity">
                    @if($deliverable->file_path)
                        <a href="/deliverables/{{ $deliverable->id }}/download"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium text-gray-300 hover:text-white border border-white/10 hover:border-white/20 bg-white/5 hover:bg-white/10 transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                            </svg>
                            Download
                        </a>
                    @endif

                    @can('manager')
                        @if(strtolower($deliverable->status) === 'submitted' || strtolower($deliverable->status) === 'under_review')
                            <form action="/deliverables/{{ $deliverable->id }}/approve" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium text-emerald-400 border border-emerald-500/20 bg-emerald-500/10 hover:bg-emerald-500/20 transition-colors">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                    </svg>
                                    Approve
                                </button>
                            </form>
                            <form action="/deliverables/{{ $deliverable->id }}/reject" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium text-red-400 border border-red-500/20 bg-red-500/10 hover:bg-red-500/20 transition-colors">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                    Reject
                                </button>
                            </form>
                        @endif
                    @endcan
                </div>

            </div>

            {{-- Rejection reason --}}
            @if(strtolower($deliverable->status) === 'rejected' && $deliverable->rejection_reason)
                <div class="mt-4 pt-4 border-t border-white/5">
                    <p class="text-xs text-red-400 flex items-start gap-2">
                        <svg class="w-3.5 h-3.5 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495zM10 5a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0110 5zm0 9a1 1 0 100-2 1 1 0 000 2z"
                                clip-rule="evenodd" />
                        </svg>
                        <span><strong>Rejection reason:</strong> {{ $deliverable->rejection_reason }}</span>
                    </p>
                </div>
            @endif

        </div>
    @empty
        <div class="bg-[#111827] border border-white/5 rounded-2xl flex flex-col items-center justify-center py-20 text-center">
            <div class="w-14 h-14 bg-white/5 rounded-2xl flex items-center justify-center mb-4">
                <svg class="w-7 h-7 text-gray-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                </svg>
            </div>
            <p class="text-gray-500 font-medium">No deliverables yet</p>
            <p class="text-gray-600 text-sm mt-1">Submitted work will appear here</p>
            @auth
                @if(Auth::user()->role === 'freelancer')
                    <a href="/deliverables/create"
                        class="mt-5 text-sm text-amber-400 hover:text-amber-300 font-medium transition-colors">+ Submit Work</a>
                @endif
            @endauth
        </div>
    @endforelse

    @if($deliverables instanceof \Illuminate\Pagination\LengthAwarePaginator && $deliverables->hasPages())
        <div>{{ $deliverables->links() }}</div>
    @endif

    </div>

@endsection