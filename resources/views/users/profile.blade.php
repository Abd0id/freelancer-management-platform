@extends('layout')

@section('content')
<div class="max-w-3xl space-y-8">

    {{-- Header --}}
    <div>
        <p class="text-amber-500 text-sm font-medium tracking-widest uppercase mb-1">Account</p>
        <h2 style="font-family:'Playfair Display',serif; color:var(--text-primary);" class="text-4xl font-bold">My Profile</h2>
        <p class="mt-2 text-sm" style="color:var(--text-secondary);">Manage your account details and preferences.</p>
    </div>

    {{-- Profile Card --}}
    @php
    $initials = collect(explode(' ', Auth::user()->name))->map(fn($w) => strtoupper($w[0] ?? ''))->take(2)->join('');
    $avatarGrad = ['admin'=>'from-red-600 to-red-800','manager'=>'from-blue-600 to-blue-800','freelancer'=>'from-amber-500 to-orange-700','client'=>'from-purple-600 to-purple-800'][Auth::user()->role] ?? 'from-gray-600 to-gray-800';
    $roleBadge = ['admin'=>'background:rgba(239,68,68,0.1);color:#f87171;border-color:rgba(239,68,68,0.2)','manager'=>'background:rgba(59,130,246,0.1);color:#60a5fa;border-color:rgba(59,130,246,0.2)','freelancer'=>'background:rgba(245,158,11,0.1);color:#f59e0b;border-color:rgba(245,158,11,0.2)','client'=>'background:rgba(139,92,246,0.1);color:#a78bfa;border-color:rgba(139,92,246,0.2)'][Auth::user()->role] ?? 'background:var(--bg-elevated);color:var(--text-muted);border-color:var(--border)';
    @endphp

    <div class="rounded-2xl p-6 flex items-center gap-6" style="background:var(--bg-surface); border:1px solid var(--border);">
        <div class="w-20 h-20 rounded-2xl bg-gradient-to-br {{ $avatarGrad }} flex items-center justify-center text-2xl font-bold text-white flex-shrink-0 shadow-lg">
            {{ $initials }}
        </div>
        <div class="flex-1 min-w-0">
            <h3 class="text-xl font-bold" style="color:var(--text-primary);">{{ Auth::user()->name }}</h3>
            <p class="text-sm mt-0.5" style="color:var(--text-secondary);">{{ Auth::user()->email }}</p>
            <div class="flex items-center gap-3 mt-3">
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border" style="{{ $roleBadge }}">
                    {{ ucfirst(Auth::user()->role) }}
                </span>
                <span class="text-xs" style="color:var(--text-muted);">Joined {{ Auth::user()->created_at?->format('M j, Y') }}</span>
            </div>
        </div>
    </div>

    {{-- Tabs --}}
    <div class="flex gap-1 p-1 rounded-xl w-fit" style="background:var(--bg-elevated);">
        <button onclick="switchTab('info')" id="tab-info" class="tab-btn px-5 py-2 rounded-lg text-sm font-medium transition-all active-tab">
            Personal Info
        </button>
        <button onclick="switchTab('password')" id="tab-password" class="tab-btn px-5 py-2 rounded-lg text-sm font-medium transition-all">
            Change Password
        </button>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
    <div class="flex items-center gap-3 rounded-xl px-4 py-3" style="background:rgba(16,185,129,0.1); border:1px solid rgba(16,185,129,0.2);">
        <svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"/></svg>
        <p class="text-sm text-emerald-400">{{ session('success') }}</p>
    </div>
    @endif
    @if($errors->any())
    <div class="rounded-xl p-4" style="background:rgba(239,68,68,0.1); border:1px solid rgba(239,68,68,0.2);">
        <ul class="space-y-1">@foreach($errors->all() as $e)<li class="text-sm text-red-400">{{ $e }}</li>@endforeach</ul>
    </div>
    @endif

    {{-- Personal Info Tab --}}
    <div id="panel-info">
        <div class="rounded-2xl p-8" style="background:var(--bg-surface); border:1px solid var(--border);">
            <form method="POST" action="{{ route('profile.update') }}" class="space-y-6">
                @csrf @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-1.5">
                        <label class="block text-xs font-medium uppercase tracking-wider" style="color:var(--text-secondary);">Full Name <span class="text-red-400">*</span></label>
                        <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}" required
                            class="input-field w-full px-4 py-3 rounded-xl text-sm" style="color:var(--text-primary);">
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-xs font-medium uppercase tracking-wider" style="color:var(--text-secondary);">Email Address <span class="text-red-400">*</span></label>
                        <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}" required
                            class="input-field w-full px-4 py-3 rounded-xl text-sm" style="color:var(--text-primary);">
                    </div>
                </div>

                @if(Auth::user()->role === 'freelancer')
                <div class="space-y-1.5">
                    <label class="block text-xs font-medium uppercase tracking-wider" style="color:var(--text-secondary);">Skills <span class="text-xs font-normal normal-case ml-1" style="color:var(--text-muted);">(comma-separated)</span></label>
                    <input type="text" name="skills" value="{{ old('skills', Auth::user()->skills ?? '') }}" placeholder="e.g. Laravel, Vue.js, UI Design"
                        class="input-field w-full px-4 py-3 rounded-xl text-sm" style="color:var(--text-primary);">
                </div>
                @endif

                <div class="space-y-1.5">
                    <label class="block text-xs font-medium uppercase tracking-wider" style="color:var(--text-secondary);">Bio <span class="text-xs font-normal normal-case ml-1" style="color:var(--text-muted);">(optional)</span></label>
                    <textarea name="bio" rows="3" placeholder="A short bio about yourself…"
                        class="input-field w-full px-4 py-3 rounded-xl text-sm resize-none" style="color:var(--text-primary);">{{ old('bio', Auth::user()->bio ?? '') }}</textarea>
                </div>

                <div style="border-top:1px solid var(--border);" class="pt-2"></div>

                <div class="flex items-center gap-3">
                    <button type="submit" class="btn-primary px-6 py-2.5 rounded-xl text-sm font-semibold text-[#0a0f1e] hover:-translate-y-0.5 transition-all hover:shadow-lg hover:shadow-amber-500/25">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Password Tab --}}
    <div id="panel-password" class="hidden">
        <div class="rounded-2xl p-8" style="background:var(--bg-surface); border:1px solid var(--border);">
            <form method="POST" action="{{ route('profile.password') }}" class="space-y-6">
                @csrf @method('PUT')

                <div class="space-y-1.5">
                    <label class="block text-xs font-medium uppercase tracking-wider" style="color:var(--text-secondary);">Current Password <span class="text-red-400">*</span></label>
                    <input type="password" name="current_password" placeholder="••••••••" required
                        class="input-field w-full px-4 py-3 rounded-xl text-sm" style="color:var(--text-primary);">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-1.5">
                        <label class="block text-xs font-medium uppercase tracking-wider" style="color:var(--text-secondary);">New Password <span class="text-red-400">*</span></label>
                        <input type="password" name="password" placeholder="••••••••" required
                            class="input-field w-full px-4 py-3 rounded-xl text-sm" style="color:var(--text-primary);">
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-xs font-medium uppercase tracking-wider" style="color:var(--text-secondary);">Confirm New Password <span class="text-red-400">*</span></label>
                        <input type="password" name="password_confirmation" placeholder="••••••••" required
                            class="input-field w-full px-4 py-3 rounded-xl text-sm" style="color:var(--text-primary);">
                    </div>
                </div>

                <div style="border-top:1px solid var(--border);" class="pt-2"></div>

                <button type="submit" class="btn-primary px-6 py-2.5 rounded-xl text-sm font-semibold text-[#0a0f1e] hover:-translate-y-0.5 transition-all hover:shadow-lg hover:shadow-amber-500/25">
                    Update Password
                </button>
            </form>
        </div>
    </div>

    {{-- Danger Zone --}}
    <div class="rounded-2xl p-6" style="background:rgba(239,68,68,0.04); border:1px solid rgba(239,68,68,0.15);">
        <h3 class="text-sm font-semibold text-red-400 mb-1">Danger Zone</h3>
        <p class="text-xs mb-4" style="color:var(--text-secondary);">Once you delete your account, there is no going back.</p>
        <form action="{{ route('profile.destroy') }}" method="POST" onsubmit="return confirm('Delete your account permanently? This cannot be undone.')">
            @csrf @method('DELETE')
            <button type="submit" class="px-4 py-2 rounded-xl text-sm font-medium text-red-400 transition-colors" style="border:1px solid rgba(239,68,68,0.2); background:rgba(239,68,68,0.05);" onmouseover="this.style.background='rgba(239,68,68,0.1)'" onmouseout="this.style.background='rgba(239,68,68,0.05)'">
                Delete My Account
            </button>
        </form>
    </div>

</div>

<style>
.tab-btn { color: var(--text-secondary); }
.tab-btn.active-tab { background: var(--bg-surface); color: var(--text-primary); box-shadow: 0 1px 4px rgba(0,0,0,0.15); }
</style>

<script>
function switchTab(name) {
    ['info','password'].forEach(function(t) {
        document.getElementById('panel-'+t).classList.toggle('hidden', t !== name);
        document.getElementById('tab-'+t).classList.toggle('active-tab', t === name);
    });
}
</script>
@endsection
