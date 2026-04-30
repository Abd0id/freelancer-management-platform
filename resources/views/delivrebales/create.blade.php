@extends('layout')

@section('content')
    <div class="max-w-2xl space-y-8">

        {{-- Header --}}
        <div>
            <a href="" class="inline-flex items-center gap-1.5 text-xs transition-colors mb-4 group hover:text-amber-500"
                style="color:var(--text-muted);">
                <svg class="w-3.5 h-3.5 group-hover:-translate-x-0.5 transition-transform" fill="none" stroke="currentColor"
                    stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                </svg>
                Back to {{ $project->name }}
            </a>
            <p class="text-amber-500 text-sm font-medium tracking-widest uppercase mb-1">Planning</p>
            <h2 style="font-family:'Playfair Display',serif; color:var(--text-primary);" class="text-4xl font-bold">Plan
                Deliverables</h2>
            <p class="mt-2 text-sm" style="color:var(--text-secondary);">
                Split <span class="font-medium" style="color:var(--text-primary);">{{ $project->name }}</span> into parts.
                Add as many as you need.
            </p>
        </div>

        {{-- Errors --}}
        @if($errors->any())
            <div class="rounded-xl p-4" style="background:rgba(239,68,68,0.1); border:1px solid rgba(239,68,68,0.2);">
                <ul class="space-y-1">
                    @foreach($errors->all() as $e)
                        <li class="text-sm text-red-400 flex items-center gap-2">
                            <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z"
                                    clip-rule="evenodd" />
                            </svg>
                            {{ $e }}
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('delivrables.store', $project->id) }}" enctype="multipart/form-data">
            @csrf
            <div class="space-y-1.5 m-5">
                <label class="block text-xs font-medium uppercase tracking-wider"
                    style="color:var(--text-secondary);">Assigned to</label>

                <select name="freelancer_id" class="input-field w-full px-4 py-3 rounded-xl text-sm"
                    style="color:var(--text-primary);">

                    <option value="">Unassigned</option>

                    @foreach($project->freelancers as $freelancer)
                        <option value="{{ $freelancer->id }}">
                            {{ $freelancer->name }}
                        </option>
                    @endforeach

                </select>
            </div>

            {{-- Cards container --}}
            <div id="cards-list" class="space-y-4"></div>

            {{-- Add button --}}
            <button type="button" id="add-btn"
                class="w-full mt-4 py-4 rounded-2xl text-sm font-medium flex items-center justify-center gap-2 transition-all border-2 border-dashed"
                style="color:var(--text-secondary); border-color:var(--border);"
                onmouseover="this.style.borderColor='rgba(245,158,11,0.5)'; this.style.color='#f59e0b';"
                onmouseout="this.style.borderColor='var(--border)'; this.style.color='var(--text-secondary)';">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Add deliverable
            </button>


            {{-- Submit --}}
            <div class="flex items-center gap-3 mt-8">
                <button type="submit"
                    class="btn-primary px-6 py-2.5 rounded-xl text-sm font-semibold text-[#0a0f1e] hover:-translate-y-0.5 transition-all hover:shadow-lg hover:shadow-amber-500/25">
                    Save All Deliverables
                </button>
                <a href="/projects/{{ $project->id }}" class="btn-secondary px-6 py-2.5 rounded-xl text-sm font-medium"
                    style="color:var(--text-secondary);">
                    Cancel
                </a>
            </div>

        </form>

    </div>

    @vite(['resources/js/deliverable.js'])


@endsection