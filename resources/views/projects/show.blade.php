@extends('layout')

@section('content')
<div class="space-y-8">

    {{-- Back --}}
    <div>
        <a href="/projects" class="inline-flex items-center gap-1.5 text-xs transition-colors mb-4 group hover:text-amber-500" style="color:var(--text-muted);">
            <svg class="w-3.5 h-3.5 group-hover:-translate-x-0.5 transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
            Back to Projects
        </a>

        {{-- Header row --}}
        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="text-amber-500 text-sm font-medium tracking-widest uppercase mb-1">Project</p>
                <h2 style="font-family:'Playfair Display',serif; color:var(--text-primary);" class="text-4xl font-bold">{{ $project->name }}</h2>
                @if($project->description)
                <p class="mt-2 text-sm max-w-xl" style="color:var(--text-secondary);">{{ $project->description }}</p>
                @endif
            </div>
            <div class="flex items-center gap-2 flex-shrink-0">
                @can('manager')
                <a href="/projects/{{ $project->id }}/assign" class="btn-secondary inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-medium" style="color:var(--text-secondary);">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z"/></svg>
                    Assign
                </a>
                <a href="/projects/{{ $project->id }}/edit" class="btn-primary inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold text-[#0a0f1e]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                    Edit
                </a>
                @endcan
            </div>
        </div>
    </div>

    {{-- Meta Cards --}}
    @php
    $statusStyles = ['active'=>'background:rgba(16,185,129,0.1);color:#34d399;border-color:rgba(16,185,129,0.2)','completed'=>'background:rgba(59,130,246,0.1);color:#60a5fa;border-color:rgba(59,130,246,0.2)','pending'=>'background:rgba(245,158,11,0.1);color:#f59e0b;border-color:rgba(245,158,11,0.2)','cancelled'=>'background:rgba(239,68,68,0.1);color:#f87171;border-color:rgba(239,68,68,0.2)'];
    $ss = $statusStyles[strtolower($project->status)] ?? 'background:var(--bg-elevated);color:var(--text-muted);border-color:var(--border)';
    $daysLeft = now()->diffInDays($project->end_date, false);
    $urgency = $daysLeft < 0 ? 'text-red-400' : ($daysLeft < 7 ? 'text-orange-400' : 'text-emerald-400');
    @endphp

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="rounded-2xl p-5" style="background:var(--bg-surface); border:1px solid var(--border);">
            <p class="text-xs uppercase tracking-wider mb-2" style="color:var(--text-muted);">Status</p>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium border" style="{{ $ss }}">
                <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                {{ ucfirst($project->status) }}
            </span>
        </div>
        <div class="rounded-2xl p-5" style="background:var(--bg-surface); border:1px solid var(--border);">
            <p class="text-xs uppercase tracking-wider mb-2" style="color:var(--text-muted);">Manager</p>
            <p class="text-sm font-semibold" style="color:var(--text-primary);">{{ $project->manager->name ?? 'Unassigned' }}</p>
        </div>
        <div class="rounded-2xl p-5" style="background:var(--bg-surface); border:1px solid var(--border);">
            <p class="text-xs uppercase tracking-wider mb-2" style="color:var(--text-muted);">Start Date</p>
            <p class="text-sm font-semibold" style="color:var(--text-primary);">{{ $project->start_date }}</p>
        </div>
        <div class="rounded-2xl p-5" style="background:var(--bg-surface); border:1px solid var(--border);">
            <p class="text-xs uppercase tracking-wider mb-2" style="color:var(--text-muted);">Deadline</p>
            <p class="text-sm font-semibold {{ $urgency }}">{{ $project->end_date }}</p>
            @if($project->end_date)
            <p class="text-xs mt-0.5 {{ $urgency }}">
                {{ $daysLeft >= 0 ? $daysLeft.' days left' : abs($daysLeft).' days overdue' }}
            </p>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Assigned Freelancers --}}
        <div class="lg:col-span-1 rounded-2xl overflow-hidden" style="background:var(--bg-surface); border:1px solid var(--border);">
            <div class="px-6 py-4 flex items-center justify-between" style="border-bottom:1px solid var(--border);">
                <h3 class="text-sm font-semibold" style="color:var(--text-primary);">Freelancers</h3>
                @can('manager')
                <a href="/projects/{{ $project->id }}/assign" class="text-xs text-amber-500 hover:text-amber-400 transition-colors">Assign →</a>
                @endcan
            </div>
            <div>
                @forelse($project->freelancers ?? [] as $f)
                <div class="px-5 py-3.5 flex items-center gap-3" style="border-bottom:1px solid var(--border);">
                    <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-amber-500 to-orange-700 flex items-center justify-center text-xs font-bold text-white flex-shrink-0">
                        {{ strtoupper(substr($f->name, 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium truncate" style="color:var(--text-primary);">{{ $f->name }}</p>
                        <p class="text-xs" style="color:var(--text-muted);">{{ $f->email }}</p>
                    </div>
                    @php $fActive = strtolower($f->status ?? 'active') === 'active'; @endphp
                    <span class="w-2 h-2 rounded-full flex-shrink-0" style="background:{{ $fActive ? '#34d399' : 'var(--text-muted)' }};"></span>
                </div>
                @empty
                <div class="px-6 py-8 text-center text-sm" style="color:var(--text-muted);">No freelancers assigned yet</div>
                @endforelse
            </div>
        </div>

        {{-- Deliverables --}}
        <div class="lg:col-span-2 rounded-2xl overflow-hidden" style="background:var(--bg-surface); border:1px solid var(--border);">
            <div class="px-6 py-4 flex items-center justify-between" style="border-bottom:1px solid var(--border);">
                <h3 class="text-sm font-semibold" style="color:var(--text-primary);">Deliverables</h3>
                <a href="{{ route('delivrables.index',$project->id) }}" class="text-xs text-amber-500 hover:text-amber-400 transition-colors">View all →</a>
            </div>
            @forelse($project->deliverables ?? [] as $d)
            @php
            $dsc = ['submitted'=>['bg'=>'rgba(59,130,246,0.1)','color'=>'#60a5fa','label'=>'Submitted'],'under_review'=>['bg'=>'rgba(245,158,11,0.1)','color'=>'#f59e0b','label'=>'In Review'],'approved'=>['bg'=>'rgba(16,185,129,0.1)','color'=>'#34d399','label'=>'Approved'],'rejected'=>['bg'=>'rgba(239,68,68,0.1)','color'=>'#f87171','label'=>'Rejected']][strtolower($d->status)] ?? ['bg'=>'var(--bg-elevated)','color'=>'var(--text-muted)','label'=>ucfirst($d->status)];
            @endphp
            <div class="px-6 py-4 flex items-center justify-between gap-4" style="border-bottom:1px solid var(--border);">
                <div class="flex items-start gap-3 flex-1 min-w-0">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5" style="background:var(--bg-elevated);">
                        <svg class="w-4 h-4" style="color:var(--text-secondary);" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-medium truncate" style="color:var(--text-primary);">{{ $d->title }}</p>
                        <p class="text-xs mt-0.5" style="color:var(--text-muted);">{{ $d->freelancer->name ?? '—' }} · {{ $d->created_at?->diffForHumans() }}</p>
                    </div>
                </div>
                <span class="text-xs px-2.5 py-1 rounded-full font-medium flex-shrink-0" style="background:{{ $dsc['bg'] }};color:{{ $dsc['color'] }};">{{ $dsc['label'] }}</span>
            </div>
            @empty
            <div class="px-6 py-8 text-center text-sm" style="color:var(--text-muted);">No deliverables submitted yet</div>
            @endforelse
        </div>

    </div>

    {{-- Payments summary --}}
    @if(isset($project->payments) && $project->payments->count())
    <div class="rounded-2xl overflow-hidden" style="background:var(--bg-surface); border:1px solid var(--border);">
        <div class="px-6 py-4 flex items-center justify-between" style="border-bottom:1px solid var(--border);">
            <h3 class="text-sm font-semibold" style="color:var(--text-primary);">Payments</h3>
            <span class="text-xs" style="color:var(--text-muted);">Total: <strong style="color:var(--text-primary);">${{ number_format($project->payments->sum('amount'), 2) }}</strong></span>
        </div>
        @foreach($project->payments as $pay)
        @php $ps = ['paid'=>'#34d399','pending'=>'#f59e0b','cancelled'=>'#f87171'][$pay->status] ?? 'var(--text-muted)'; @endphp
        <div class="px-6 py-4 flex items-center justify-between" style="border-bottom:1px solid var(--border);">
            <div>
                <p class="text-sm font-medium" style="color:var(--text-primary);">{{ $pay->freelancer->name ?? '—' }}</p>
                <p class="text-xs mt-0.5" style="color:var(--text-muted);">{{ $pay->created_at?->format('M j, Y') }}</p>
            </div>
            <div class="text-right">
                <p class="text-sm font-semibold" style="color:var(--text-primary);">${{ number_format($pay->amount, 2) }}</p>
                <p class="text-xs" style="color:{{ $ps }};">{{ ucfirst($pay->status) }}</p>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    {{-- Danger zone for admin/manager --}}
    @can('manager')
    <div class="flex justify-end">
        <form action="/projects/{{ $project->id }}" method="POST" onsubmit="return confirm('Delete project \'{{ addslashes($project->name) }}\'? This cannot be undone.')">
            @csrf @method('DELETE')
            <button type="submit" class="px-4 py-2.5 rounded-xl text-sm font-medium text-red-400 transition-colors" style="border:1px solid rgba(239,68,68,0.2); background:rgba(239,68,68,0.05);" onmouseover="this.style.background='rgba(239,68,68,0.1)'" onmouseout="this.style.background='rgba(239,68,68,0.05)'">
                Delete Project
            </button>
        </form>
    </div>
    @endcan

</div>
@endsection
