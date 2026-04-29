@extends('layout')

@section('content')

    <div class="space-y-8">

        <div class="flex items-center justify-between">
            <div>
                <p class="text-amber-400 text-sm font-medium tracking-widest uppercase mb-1">Management</p>
                <h2 style="font-family:'Playfair Display',serif;" class="text-4xl font-bold text-white">Projects</h2>
            </div>
            @if (Auth::user()->role === 'manager')

                <a href="{{ route('project.create')}}"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-[#0a0f1e] transition-all duration-200 hover:-translate-y-0.5 hover:shadow-lg hover:shadow-amber-500/25"
                    style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    New Project
                </a>
            @endif
            
        </div>
            <div class="bg-[#111827] border border-white/5 rounded-2xl overflow-hidden">
        <div class="p-6 border-b border-white/5 flex items-center justify-between">
            <h3 class="text-white font-bold text-lg">My Projects</h3>
            <a href="{{ route('project.index') }}" class="text-amber-400 text-xs hover:underline">View All Projects</a>
        </div>

        @if(session('success'))
            <div class="flex items-center gap-3 bg-emerald-500/10 border border-emerald-500/20 rounded-xl px-4 py-3">
                <svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z"
                        clip-rule="evenodd" />
                </svg>
                <p class="text-sm text-emerald-400">{{ session('success') }}</p>
            </div>
        @endif

        <div class="bg-[#111827] border border-white/5 rounded-2xl overflow-hidden">

            <div class="grid grid-cols-12 px-6 py-3 border-b border-white/5 bg-white/[0.02]">
                <div class="col-span-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Project Name</div>
                <div class="col-span-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Status</div>
                <div class="col-span-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Manager</div>
                <div class="col-span-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-right">Actions</div>
            </div>

            @forelse($projects as $project)
                <div
                    class="grid grid-cols-12 px-6 py-4 border-b border-white/[0.04] hover:bg-white/[0.02] transition-colors items-center group">

                    <div class="col-span-4">
                        <p class="font-medium text-white text-sm">{{ $project->name }}</p>
                        @if($project->description)
                            <p class="text-xs text-gray-600 mt-0.5 truncate max-w-xs">{{ $project->description }}</p>
                        @endif
                    </div>

                    <div class="col-span-3">
                        @php
                            $statusStyles = [
                                'active' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
                                'completed' => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
                                'pending' => 'bg-amber-500/10 text-amber-400 border-amber-500/20',
                                'cancelled' => 'bg-red-500/10 text-red-400 border-red-500/20',
                            ];
                            $style = $statusStyles[strtolower($project->status)] ?? 'bg-gray-500/10 text-gray-400 border-gray-500/20';
                        @endphp
                        <span
                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium border {{ $style }}">
                            <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                            {{ ($project->status) }}
                        </span>
                    </div>

                    <div class="col-span-3 flex items-center gap-2">
                        <div
                            class="w-7 h-7 rounded-full bg-white/5 flex items-center justify-center text-xs font-medium text-gray-400 flex-shrink-0">
                            {{substr($project->manager->name ?? 'N', 0, 1) }}
                        </div>
                        <span class="text-sm text-gray-400">{{ $project->manager->name ?? 'Unassigned' }}</span>
                    </div>

                    <div class="col-span-2 flex items-center justify-end gap-2">
                        <a href="{{ route('project.show', $project->id)}}"
                            class="w-8 h-8 rounded-lg bg-white/5 hover:bg-white/10 flex items-center justify-center transition-colors opacity-0 group-hover:opacity-100">
                            <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </a>

                        @if (Auth::user()->role === 'manager')

                            <a href="{{ route('project.edit', $project->id) }}"
                                class="w-8 h-8 rounded-lg bg-white/5 hover:bg-amber-400/10 hover:text-amber-400 flex items-center justify-center transition-colors opacity-0 group-hover:opacity-100">
                                <svg class="w-3.5 h-3.5 text-gray-400 hover:text-amber-400" fill="none" stroke="currentColor"
                                    stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125" />
                                </svg>
                            </a>
                            <form action="{{ route('project.destroy', $project->id) }}" method="POST"
                                onsubmit="return confirm('Delete project \'{{ addslashes($project->name) }}\'? This action cannot be undone.')">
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
                                d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z" />
                        </svg>
                    </div>
                    <p class="text-gray-500 font-medium">No projects yet</p>
                    <p class="text-gray-600 text-sm mt-1">Create your first project to get started</p>
                    <a href="{{ route('project.create') }}"
                        class="mt-5 text-sm text-amber-400 hover:text-amber-300 font-medium transition-colors">+ Create
                        Project</a>
                </div>
            @endforelse

        </div>

    </div>

@endsection