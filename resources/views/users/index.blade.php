@extends('layout')

@section('content')

    <div class="space-y-8">

        {{-- Header --}}
        <div class="flex items-center justify-between">
            @if (Auth::user()->role === 'admin')
                <div>
                    <p class="text-amber-400 text-sm font-medium tracking-widest uppercase mb-1">Administration</p>
                    <h2 style="font-family:'Playfair Display',serif;" class="text-4xl font-bold text-white">Users</h2>
                </div>
                <a href="{{ route('users') }}"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-[#0a0f1e] transition-all duration-200 hover:-translate-y-0.5 hover:shadow-lg hover:shadow-amber-500/25"
                    style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Add User
                </a>
            @elseif (Auth::user()->role === 'freelancer')
                <div>
                    <p class="text-amber-400 text-sm font-medium tracking-widest uppercase mb-1">Management</p>
                    <h2 style="font-family:'Playfair Display',serif;" class="text-4xl font-bold text-white">Users</h2>
                </div>
            @endif
        </div>

        {{-- Role Filter Tabs --}}
        <div class="flex items-center gap-2 flex-wrap">
            @php
                $roles = ['All', 'manager', 'freelancer', 'client'];
                $roleColors = [
                    'manager' => 'text-blue-400',
                    'freelancer' => 'text-amber-400',
                    'client' => 'text-purple-400',
                ];
            @endphp
            @foreach($roles as $role)
                <a href="{{ $role === 'All' ? '/users' : '/users?role=' . strtolower($role) }}" class="px-3.5 py-1.5 rounded-lg text-xs font-medium transition-colors
                                   {{ (request('role', 'All') === ($role === 'All' ? 'All' : strtolower($role)))
                ? 'bg-amber-400/15 text-amber-400 border border-amber-400/30'
                : 'text-gray-500 hover:text-gray-300 border border-white/5 hover:border-white/10' }}">
                    {{ ucfirst($role) }}
                </a>
            @endforeach
        </div>

        {{-- Table Card --}}
        <div class="bg-[#111827] border border-white/5 rounded-2xl overflow-hidden">

            {{-- Table Header --}}
            <div class="grid grid-cols-12 px-6 py-3 border-b border-white/5 bg-white/[0.02]">
                <div class="col-span-4 text-xs font-medium text-gray-500 uppercase tracking-wider">User</div>
                <div class="col-span-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Email</div>
                <div class="col-span-2 text-xs font-medium text-gray-500 uppercase tracking-wider">Role</div>
                @if (Auth::user()->role === 'admin')
                    <div class="col-span-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-right">Actions</div>
                @endif
            </div>

            {{-- Rows --}}
            @forelse($users as $user)
                @php
                    $roleBadgeStyle = [
                        'manager' => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
                        'freelancer' => 'bg-amber-500/10 text-amber-400 border-amber-500/20',
                        'client' => 'bg-purple-500/10 text-purple-400 border-purple-500/20',
                    ][$user->role] ?? 'bg-gray-500/10 text-gray-400 border-gray-500/20';

                    $initials = collect(explode(' ', $user->name))->map(fn($w) => strtoupper($w[0] ?? ''))->take(2)->join('');

                    $avatarColors = [
                        'manager' => 'from-blue-600 to-blue-800',
                        'freelancer' => 'from-amber-500 to-orange-700',
                        'client' => 'from-purple-600 to-purple-800',
                    ][$user->role] ?? 'from-gray-600 to-gray-800';
                @endphp
                <div
                    class="grid grid-cols-12 px-6 py-4 border-b border-white/[0.04] hover:bg-white/[0.02] transition-colors items-center group">

                    {{-- Name + Avatar --}}
                    <div class="col-span-4 flex items-center gap-3">
                        <div
                            class="w-9 h-9 rounded-xl bg-gradient-to-br {{ $avatarColors }} flex items-center justify-center text-xs font-bold text-white flex-shrink-0 shadow-sm">
                            {{ $initials }}
                        </div>
                        <div>
                            <p class="font-medium text-white text-sm">{{ $user->name }}</p>
                            <p class="text-xs text-gray-600">Joined {{ $user->created_at?->format('M Y') ?? '—' }}</p>
                        </div>
                    </div>

                    {{-- Email --}}
                    <div class="col-span-4">
                        <p class="text-sm text-gray-400">{{ $user->email }}</p>
                    </div>

                    {{-- Role --}}
                    <div class="col-span-2">
                        <span
                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border {{ $roleBadgeStyle }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </div>

                    {{-- Actions --}}
                    <div class="col-span-2 flex items-center justify-end gap-2">
                        @if (Auth::user()->role === 'admin')
                            <a href="/users/{{ $user->id }}/edit"
                                class="w-8 h-8 rounded-lg bg-white/5 hover:bg-amber-400/10 flex items-center justify-center transition-colors opacity-0 group-hover:opacity-100">
                                <svg class="w-3.5 h-3.5 text-gray-400 hover:text-amber-400" fill="none" stroke="currentColor"
                                    stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125" />
                                </svg>
                            </a>
                            <form action="/users/{{ $user->id }}" method="POST"
                                onsubmit="return confirm('Remove {{ addslashes($user->name) }} from the platform?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="w-8 h-8 rounded-lg bg-white/5 hover:bg-red-500/10 flex items-center justify-center transition-colors opacity-0 group-hover:opacity-100">
                                    <svg class="w-3.5 h-3.5 text-gray-500 hover:text-red-400" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                    </svg>
                                </button>
                            </form>
                        @endif
                    </div>

                </div>
            @empty
                <div class="flex flex-col items-center justify-center py-16 text-center">
                    <div class="w-14 h-14 bg-white/5 rounded-2xl flex items-center justify-center mb-4">
                        <svg class="w-7 h-7 text-gray-600" fill="none" stroke="currentColor" stroke-width="1.5"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                        </svg>
                    </div>
                    <p class="text-gray-500 font-medium">No users found</p>
                    <p class="text-gray-600 text-sm mt-1">Try a different role filter</p>
                </div>
            @endforelse

        </div>

        {{-- Summary footer --}}
        <div class="flex items-center justify-between text-xs text-gray-600">
            <span>{{ $users->count() }} user{{ $users->count() !== 1 ? 's' : '' }} shown</span>
            @if($users instanceof \Illuminate\Pagination\LengthAwarePaginator)
                {{ $users->links() }}
            @endif
        </div>

    </div>

@endsection