@extends('layout')

@section('content')
<div class="max-w-4xl space-y-8">

    {{-- Back + Header --}}
    <div>
        <a href="/users" class="inline-flex items-center gap-1.5 text-xs transition-colors mb-4 group hover:text-amber-500" style="color:var(--text-muted);">
            <svg class="w-3.5 h-3.5 group-hover:-translate-x-0.5 transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
            Back to Users
        </a>
        <p class="text-amber-500 text-sm font-medium tracking-widest uppercase mb-1">User Profile</p>
        <h2 style="font-family:'Playfair Display',serif; color:var(--text-primary);" class="text-4xl font-bold">{{ $user->name }}</h2>
    </div>

    @php
    $initials = collect(explode(' ', $user->name))->map(fn($w) => strtoupper($w[0] ?? ''))->take(2)->join('');
    $avatarGrad = ['admin'=>'from-red-600 to-red-800','manager'=>'from-blue-600 to-blue-800','freelancer'=>'from-amber-500 to-orange-700','client'=>'from-purple-600 to-purple-800'][$user->role] ?? 'from-gray-600 to-gray-800';
    $roleBadge = ['admin'=>'background:rgba(239,68,68,0.1);color:#f87171;border-color:rgba(239,68,68,0.2)','manager'=>'background:rgba(59,130,246,0.1);color:#60a5fa;border-color:rgba(59,130,246,0.2)','freelancer'=>'background:rgba(245,158,11,0.1);color:#f59e0b;border-color:rgba(245,158,11,0.2)','client'=>'background:rgba(139,92,246,0.1);color:#a78bfa;border-color:rgba(139,92,246,0.2)'][$user->role] ?? 'background:var(--bg-elevated);color:var(--text-muted);border-color:var(--border)';
    @endphp

    {{-- Profile Card --}}
    <div class="rounded-2xl p-6 flex items-start justify-between gap-6" style="background:var(--bg-surface); border:1px solid var(--border);">
        <div class="flex items-center gap-5">
            <div class="w-20 h-20 rounded-2xl bg-gradient-to-br {{ $avatarGrad }} flex items-center justify-center text-2xl font-bold text-white flex-shrink-0">
                {{ $initials }}
            </div>
            <div>
                <h3 class="text-xl font-bold" style="color:var(--text-primary);">{{ $user->name }}</h3>
                <p class="text-sm mt-0.5" style="color:var(--text-secondary);">{{ $user->email }}</p>
                <div class="flex items-center gap-3 mt-3 flex-wrap">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border" style="{{ $roleBadge }}">
                        {{ ucfirst($user->role) }}
                    </span>
                    @php $isActive = strtolower($user->status ?? 'active') === 'active'; @endphp
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium border"
                        style="{{ $isActive ? 'background:rgba(16,185,129,0.1);color:#34d399;border-color:rgba(16,185,129,0.2)' : 'background:var(--bg-elevated);color:var(--text-muted);border-color:var(--border)' }}">
                        <span class="w-1.5 h-1.5 rounded-full bg-current {{ $isActive ? 'animate-pulse' : '' }}"></span>
                        {{ $isActive ? 'Active' : 'Inactive' }}
                    </span>
                    <span class="text-xs" style="color:var(--text-muted);">Joined {{ $user->created_at?->format('M j, Y') }}</span>
                </div>
            </div>
        </div>
        @can('admin')
        <a href="/users/{{ $user->id }}/edit" class="btn-primary inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold text-[#0a0f1e] flex-shrink-0">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
            Edit
        </a>
        @endcan
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="rounded-2xl p-5 text-center" style="background:var(--bg-surface); border:1px solid var(--border);">
            <p class="text-3xl font-bold" style="color:var(--text-primary);">{{ $user->projects_count ?? 0 }}</p>
            <p class="text-xs mt-1" style="color:var(--text-muted);">Projects</p>
        </div>
        <div class="rounded-2xl p-5 text-center" style="background:var(--bg-surface); border:1px solid var(--border);">
            <p class="text-3xl font-bold" style="color:var(--text-primary);">{{ $user->deliverables_count ?? 0 }}</p>
            <p class="text-xs mt-1" style="color:var(--text-muted);">Deliverables</p>
        </div>
        <div class="rounded-2xl p-5 text-center" style="background:var(--bg-surface); border:1px solid var(--border);">
            <p class="text-3xl font-bold text-emerald-400">${{ number_format($user->total_paid ?? 0, 0) }}</p>
            <p class="text-xs mt-1" style="color:var(--text-muted);">Total Earned</p>
        </div>
    </div>

    @if(!empty($user->skills))
    <div class="rounded-2xl p-6" style="background:var(--bg-surface); border:1px solid var(--border);">
        <h3 class="text-sm font-semibold mb-4" style="color:var(--text-primary);">Skills</h3>
        <div class="flex flex-wrap gap-2">
            @foreach(explode(',', $user->skills) as $skill)
            <span class="px-3 py-1.5 rounded-xl text-xs font-medium" style="background:var(--bg-elevated); color:var(--text-secondary); border:1px solid var(--border);">{{ trim($skill) }}</span>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Recent Projects --}}
    @if(isset($recentProjects) && $recentProjects->count())
    <div class="rounded-2xl overflow-hidden" style="background:var(--bg-surface); border:1px solid var(--border);">
        <div class="px-6 py-4 flex items-center justify-between" style="border-bottom:1px solid var(--border);">
            <h3 class="text-sm font-semibold" style="color:var(--text-primary);">Recent Projects</h3>
            <a href="/projects?user={{ $user->id }}" class="text-xs text-amber-500 hover:text-amber-400 transition-colors">View all →</a>
        </div>
        @foreach($recentProjects as $project)
        @php
        $ss = ['active'=>'background:rgba(16,185,129,0.1);color:#34d399','completed'=>'background:rgba(59,130,246,0.1);color:#60a5fa','pending'=>'background:rgba(245,158,11,0.1);color:#f59e0b'][$project->status] ?? 'background:var(--bg-elevated);color:var(--text-muted)';
        @endphp
        <div class="px-6 py-4 flex items-center justify-between" style="border-bottom:1px solid var(--border);">
            <div>
                <p class="text-sm font-medium" style="color:var(--text-primary);">{{ $project->name }}</p>
                <p class="text-xs mt-0.5" style="color:var(--text-muted);">Due {{ $project->end_date?->format('M j, Y') ?? '—' }}</p>
            </div>
            <span class="text-xs px-2.5 py-1 rounded-full font-medium" style="{{ $ss }}">{{ ucfirst($project->status) }}</span>
        </div>
        @endforeach
    </div>
    @endif

</div>
@endsection
