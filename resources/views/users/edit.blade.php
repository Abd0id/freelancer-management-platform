@extends('layout')

@section('content')

<div class="max-w-2xl space-y-8">

    {{-- Header --}}
    <div>
        <a href="/users" class="inline-flex items-center gap-1.5 text-xs text-gray-500 hover:text-amber-400 transition-colors mb-4 group">
            <svg class="w-3.5 h-3.5 group-hover:-translate-x-0.5 transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
            </svg>
            Back to Users
        </a>
        <p class="text-amber-400 text-sm font-medium tracking-widest uppercase mb-1">Administration</p>
        <h2 style="font-family:'Playfair Display',serif;" class="text-4xl font-bold text-white">Edit User</h2>
        <p class="text-gray-500 mt-2 text-sm">Update account details for <span class="text-gray-300">{{ $user->name }}</span>.</p>
    </div>

    {{-- Current User Preview --}}
    @php
        $initials = collect(explode(' ', $user->name))->map(fn($w) => strtoupper($w[0] ?? ''))->take(2)->join('');
        $avatarColors = [
            'admin'      => 'from-red-600 to-red-800',
            'manager'    => 'from-blue-600 to-blue-800',
            'freelancer' => 'from-amber-500 to-orange-700',
            'client'     => 'from-purple-600 to-purple-800',
        ][$user->role] ?? 'from-gray-600 to-gray-800';
    @endphp
    <div class="flex items-center gap-4 bg-white/[0.02] border border-white/5 rounded-2xl px-5 py-4">
        <div class="w-12 h-12 rounded-xl bg-gradient-to-br {{ $avatarColors }} flex items-center justify-center text-sm font-bold text-white flex-shrink-0">
            {{ $initials }}
        </div>
        <div>
            <p class="font-semibold text-white text-sm">{{ $user->name }}</p>
            <p class="text-xs text-gray-500">{{ $user->email }} · Joined {{ $user->created_at?->format('M j, Y') ?? '—' }}</p>
        </div>
        <div class="ml-auto">
            @php
                $roleBadge = [
                    'admin'      => 'bg-red-500/10 text-red-400 border-red-500/20',
                    'manager'    => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
                    'freelancer' => 'bg-amber-500/10 text-amber-400 border-amber-500/20',
                    'client'     => 'bg-purple-500/10 text-purple-400 border-purple-500/20',
                ][$user->role] ?? 'bg-gray-500/10 text-gray-400 border-gray-500/20';
            @endphp
            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border {{ $roleBadge }}">
                {{ ucfirst($user->role) }}
            </span>
        </div>
    </div>

    {{-- Errors --}}
    @if ($errors->any())
    <div class="bg-red-500/10 border border-red-500/20 rounded-xl p-4">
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

    {{-- Form Card --}}
    <div class="bg-[#111827] border border-white/5 rounded-2xl p-8">
        <form method="POST" action="/users/{{ $user->id }}" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Full Name --}}
            <div class="space-y-1.5">
                <label class="block text-xs font-medium text-gray-400 uppercase tracking-wider">
                    Full Name <span class="text-red-400">*</span>
                </label>
                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $user->name) }}"
                    placeholder="e.g. Sarah Johnson"
                    required
                    class="w-full px-4 py-3 rounded-xl text-white placeholder-gray-600 text-sm transition-all duration-200"
                    style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08);"
                    onfocus="this.style.borderColor='rgba(251,191,36,0.5)'; this.style.boxShadow='0 0 0 3px rgba(251,191,36,0.08)'"
                    onblur="this.style.borderColor='rgba(255,255,255,0.08)'; this.style.boxShadow='none'"
                >
            </div>

            {{-- Email --}}
            <div class="space-y-1.5">
                <label class="block text-xs font-medium text-gray-400 uppercase tracking-wider">
                    Email Address <span class="text-red-400">*</span>
                </label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email', $user->email) }}"
                    placeholder="sarah@example.com"
                    required
                    class="w-full px-4 py-3 rounded-xl text-white placeholder-gray-600 text-sm transition-all duration-200"
                    style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08);"
                    onfocus="this.style.borderColor='rgba(251,191,36,0.5)'; this.style.boxShadow='0 0 0 3px rgba(251,191,36,0.08)'"
                    onblur="this.style.borderColor='rgba(255,255,255,0.08)'; this.style.boxShadow='none'"
                >
            </div>

            {{-- Password (optional on edit) --}}
            <div class="space-y-2">
                <div class="flex items-center justify-between">
                    <label class="block text-xs font-medium text-gray-400 uppercase tracking-wider">New Password</label>
                    <span class="text-xs text-gray-600">Leave blank to keep current password</span>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <input
                        type="password"
                        name="password"
                        placeholder="••••••••"
                        class="w-full px-4 py-3 rounded-xl text-white placeholder-gray-600 text-sm transition-all duration-200"
                        style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08);"
                        onfocus="this.style.borderColor='rgba(251,191,36,0.5)'; this.style.boxShadow='0 0 0 3px rgba(251,191,36,0.08)'"
                        onblur="this.style.borderColor='rgba(255,255,255,0.08)'; this.style.boxShadow='none'"
                    >
                    <input
                        type="password"
                        name="password_confirmation"
                        placeholder="••••••••"
                        class="w-full px-4 py-3 rounded-xl text-white placeholder-gray-600 text-sm transition-all duration-200"
                        style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08);"
                        onfocus="this.style.borderColor='rgba(251,191,36,0.5)'; this.style.boxShadow='0 0 0 3px rgba(251,191,36,0.08)'"
                        onblur="this.style.borderColor='rgba(255,255,255,0.08)'; this.style.boxShadow='none'"
                    >
                </div>
            </div>

            {{-- Role --}}
            <div class="space-y-2">
                <label class="block text-xs font-medium text-gray-400 uppercase tracking-wider">
                    Role <span class="text-red-400">*</span>
                </label>
                <input type="hidden" name="role" id="roleInput" value="{{ old('role', $user->role) }}" required>
                <div class="grid grid-cols-2 gap-3">

                    @php
                    $roles = [
                        ['value' => 'admin',      'icon' => '🛡️', 'title' => 'Administrator', 'desc' => 'Full system access'],
                        ['value' => 'manager',    'icon' => '🎯', 'title' => 'Manager',       'desc' => 'Project lead'],
                        ['value' => 'freelancer', 'icon' => '💼', 'title' => 'Freelancer',    'desc' => 'Contributor'],
                        ['value' => 'client',     'icon' => '🤝', 'title' => 'Client',        'desc' => 'Project owner'],
                    ];
                    $currentRole = old('role', $user->role);
                    @endphp

                    @foreach($roles as $role)
                    <div
                        class="role-card rounded-xl p-4 cursor-pointer transition-all duration-200 flex items-center gap-3 {{ $currentRole === $role['value'] ? 'selected' : '' }}"
                        style="border: 2px solid rgba(255,255,255,0.06); background: rgba(255,255,255,0.03);"
                        onclick="selectRole('{{ $role['value'] }}', this)"
                    >
                        <span class="text-2xl">{{ $role['icon'] }}</span>
                        <div>
                            <p class="text-sm font-medium text-white">{{ $role['title'] }}</p>
                            <p class="text-xs text-gray-500">{{ $role['desc'] }}</p>
                        </div>
                    </div>
                    @endforeach

                </div>
            </div>

            {{-- Divider --}}
            <div class="border-t border-white/5 pt-2"></div>

            {{-- Actions --}}
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <button
                        type="submit"
                        class="px-6 py-2.5 rounded-xl text-sm font-semibold text-[#0a0f1e] transition-all duration-200 hover:-translate-y-0.5 hover:shadow-lg hover:shadow-amber-500/25"
                        style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                        Save Changes
                    </button>
                    <a href="/users"
                       class="px-6 py-2.5 rounded-xl text-sm font-medium text-gray-400 hover:text-white transition-colors"
                       style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08);">
                        Cancel
                    </a>
                </div>

                {{-- Danger zone --}}
                @if(Auth::id() !== $user->id)
                <form action="/users/{{ $user->id }}" method="POST"
                      onsubmit="return confirm('Permanently delete {{ addslashes($user->name) }}\'s account? This cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="px-4 py-2.5 rounded-xl text-sm font-medium text-red-400 border border-red-500/20 bg-red-500/5 hover:bg-red-500/10 transition-colors">
                        Delete Account
                    </button>
                </form>
                @endif
            </div>

        </form>
    </div>

</div>

<style>
    .role-card:hover {
        border-color: rgba(251,191,36,0.4) !important;
        background: rgba(251,191,36,0.05) !important;
    }
    .role-card.selected {
        border-color: #f59e0b !important;
        background: rgba(245,158,11,0.08) !important;
    }
</style>

<script>
    function selectRole(value, el) {
        document.querySelectorAll('.role-card').forEach(c => c.classList.remove('selected'));
        el.classList.add('selected');
        document.getElementById('roleInput').value = value;
    }
</script>

@endsection
