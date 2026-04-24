@extends('layout')

@section('content')
<div class="max-w-2xl space-y-8">

    <div>
        <a href="/users" class="inline-flex items-center gap-1.5 text-xs transition-colors mb-4 group hover:text-amber-500" style="color: var(--text-muted);">
            <svg class="w-3.5 h-3.5 group-hover:-translate-x-0.5 transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
            </svg>
            Back to Users
        </a>
        <p class="text-amber-500 text-sm font-medium tracking-widest uppercase mb-1">Administration</p>
        <h2 style="font-family:'Playfair Display',serif; color: var(--text-primary);" class="text-4xl font-bold">Create User</h2>
        <p class="mt-2 text-sm" style="color: var(--text-secondary);">Add a new user account to the platform.</p>
    </div>

    @if ($errors->any())
    <div class="rounded-xl p-4" style="background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.2);">
        <ul class="space-y-1">
            @foreach ($errors->all() as $error)
            <li class="flex items-center gap-2 text-sm text-red-400">
                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                </svg>
                {{ $error }}
            </li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="rounded-2xl p-8" style="background: var(--bg-surface); border: 1px solid var(--border);">
        <form method="POST" action="/users" class="space-y-6">
            @csrf

            <div class="space-y-1.5">
                <label class="block text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Full Name <span class="text-red-400">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Sarah Johnson" required class="input-field w-full px-4 py-3 rounded-xl text-sm" style="color: var(--text-primary);">
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Email Address <span class="text-red-400">*</span></label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="sarah@example.com" required class="input-field w-full px-4 py-3 rounded-xl text-sm" style="color: var(--text-primary);">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label class="block text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Password <span class="text-red-400">*</span></label>
                    <input type="password" name="password" placeholder="••••••••" required class="input-field w-full px-4 py-3 rounded-xl text-sm" style="color: var(--text-primary);">
                </div>
                <div class="space-y-1.5">
                    <label class="block text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Confirm Password <span class="text-red-400">*</span></label>
                    <input type="password" name="password_confirmation" placeholder="••••••••" required class="input-field w-full px-4 py-3 rounded-xl text-sm" style="color: var(--text-primary);">
                </div>
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Role <span class="text-red-400">*</span></label>
                <input type="hidden" name="role" id="roleInput" value="{{ old('role') }}" required>
                <div class="grid grid-cols-2 gap-3">
                    @php
                    $roles = [
                        ['value'=>'admin',      'icon'=>'🛡️', 'title'=>'Administrator', 'desc'=>'Full system access'],
                        ['value'=>'manager',    'icon'=>'🎯', 'title'=>'Manager',       'desc'=>'Project lead'],
                        ['value'=>'freelancer', 'icon'=>'💼', 'title'=>'Freelancer',    'desc'=>'Contributor'],
                        ['value'=>'client',     'icon'=>'🤝', 'title'=>'Client',        'desc'=>'Project owner'],
                    ];
                    @endphp
                    @foreach($roles as $role)
                    <div class="role-card rounded-xl p-4 flex items-center gap-3 {{ old('role') === $role['value'] ? 'selected' : '' }}" onclick="selectRole('{{ $role['value'] }}', this)">
                        <span class="text-2xl">{{ $role['icon'] }}</span>
                        <div>
                            <p class="text-sm font-medium" style="color: var(--text-primary);">{{ $role['title'] }}</p>
                            <p class="text-xs" style="color: var(--text-muted);">{{ $role['desc'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div style="border-top: 1px solid var(--border);" class="pt-2"></div>

            <div class="flex items-center gap-3">
                <button type="submit" class="btn-primary px-6 py-2.5 rounded-xl text-sm font-semibold text-[#0a0f1e] hover:-translate-y-0.5 transition-all hover:shadow-lg hover:shadow-amber-500/25">Create User</button>
                <a href="/users" class="btn-secondary px-6 py-2.5 rounded-xl text-sm font-medium" style="color: var(--text-secondary);">Cancel</a>
            </div>
        </form>
    </div>

</div>
@endsection