@extends('layout')

@section('content')

<div class="max-w-2xl space-y-8">

    {{-- Header --}}
    <div>
        <a href="/projects" class="inline-flex items-center gap-1.5 text-xs text-gray-500 hover:text-amber-400 transition-colors mb-4 group">
            <svg class="w-3.5 h-3.5 group-hover:-translate-x-0.5 transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
            </svg>
            Back to Projects
        </a>
        <p class="text-amber-400 text-sm font-medium tracking-widest uppercase mb-1">New</p>
        <h2 style="font-family:'Playfair Display',serif;" class="text-4xl font-bold text-white">Create Project</h2>
        <p class="text-gray-500 mt-2 text-sm">Fill in the details to set up a new project.</p>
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
        <form method="POST" action="{{ route('project.store') }}" class="space-y-6">
            @csrf

            {{-- Project Name --}}
            <div class="space-y-1.5">
                <label class="block text-xs font-medium text-gray-400 uppercase tracking-wider">
                    Project Name <span class="text-red-400">*</span>
                </label>
                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="e.g. E-commerce Redesign"
                    required
                    class="w-full px-4 py-3 rounded-xl text-white placeholder-gray-600 text-sm transition-all duration-200"
                    style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08);"
                    onfocus="this.style.borderColor='rgba(251,191,36,0.5)'; this.style.boxShadow='0 0 0 3px rgba(251,191,36,0.08)'"
                    onblur="this.style.borderColor='rgba(255,255,255,0.08)'; this.style.boxShadow='none'"
                >
            </div>

            {{-- Description --}}
            <div class="space-y-1.5">
                <label class="block text-xs font-medium text-gray-400 uppercase tracking-wider">Description</label>
                <textarea
                    name="description"
                    rows="4"
                    placeholder="Describe the project scope, goals, and deliverables…"
                    class="w-full px-4 py-3 rounded-xl text-white placeholder-gray-600 text-sm resize-none transition-all duration-200"
                    style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08);"
                    onfocus="this.style.borderColor='rgba(251,191,36,0.5)'; this.style.boxShadow='0 0 0 3px rgba(251,191,36,0.08)'"
                    onblur="this.style.borderColor='rgba(255,255,255,0.08)'; this.style.boxShadow='none'"
                >{{ old('description') }}</textarea>
            </div>

            {{-- Date Range --}}
            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label class="block text-xs font-medium text-gray-400 uppercase tracking-wider">
                        Start Date <span class="text-red-400">*</span>
                    </label>
                    <input
                        type="date"
                        name="start_date"
                        value="{{ old('start_date') }}"
                        required
                        class="w-full px-4 py-3 rounded-xl text-white text-sm transition-all duration-200 [color-scheme:dark]"
                        style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08);"
                        onfocus="this.style.borderColor='rgba(251,191,36,0.5)'; this.style.boxShadow='0 0 0 3px rgba(251,191,36,0.08)'"
                        onblur="this.style.borderColor='rgba(255,255,255,0.08)'; this.style.boxShadow='none'"
                    >
                </div>
                <div class="space-y-1.5">
                    <label class="block text-xs font-medium text-gray-400 uppercase tracking-wider">
                        End Date <span class="text-red-400">*</span>
                    </label>
                    <input
                        type="date"
                        name="end_date"
                        value="{{ old('end_date') }}"
                        required
                        class="w-full px-4 py-3 rounded-xl text-white text-sm transition-all duration-200 [color-scheme:dark]"
                        style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08);"
                        onfocus="this.style.borderColor='rgba(251,191,36,0.5)'; this.style.boxShadow='0 0 0 3px rgba(251,191,36,0.08)'"
                        onblur="this.style.borderColor='rgba(255,255,255,0.08)'; this.style.boxShadow='none'"
                    >
                </div>
            </div>

            {{-- Divider --}}
            <div class="border-t border-white/5 pt-2"></div>

            {{-- Actions --}}
            <div class="flex items-center gap-3">
                <button
                    type="submit"
                    class="px-6 py-2.5 rounded-xl text-sm font-semibold text-[#0a0f1e] transition-all duration-200 hover:-translate-y-0.5 hover:shadow-lg hover:shadow-amber-500/25"
                    style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                    Create Project
                </button>
                <a href="{{ url()->previous() }}"
                   class="px-6 py-2.5 rounded-xl text-sm font-medium text-gray-400 hover:text-white transition-colors"
                   style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08);">
                    Cancel
                </a>
            </div>

        </form>
    </div>

</div>

@endsection