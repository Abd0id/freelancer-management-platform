@extends('layout')

@section('content')
    <div class="max-w-2xl space-y-8">

        <div>
            <a href="" class="inline-flex items-center gap-1.5 text-xs transition-colors mb-4 group hover:text-amber-500"
                style="color:var(--text-muted);">
                <svg class="w-3.5 h-3.5 group-hover:-translate-x-0.5 transition-transform" fill="none" stroke="currentColor"
                    stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                </svg>
                Back to Project
            </a>
            <p class="text-amber-500 text-sm font-medium tracking-widest uppercase mb-1">Edit</p>
            <h2 style="font-family:'Playfair Display',serif; color:var(--text-primary);" class="text-4xl font-bold">Edit
                Project</h2>
            <p class="mt-2 text-sm" style="color:var(--text-secondary);">Updating <span
                    style="color:var(--text-primary);">{{ $project->name }}</span></p>
        </div>

        @if($errors->any())
            <div class="rounded-xl p-4" style="background:rgba(239,68,68,0.1); border:1px solid rgba(239,68,68,0.2);">
                <ul class="space-y-1">@foreach($errors->all() as $e)<li class="flex items-center gap-2 text-sm text-red-400">
                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z"
                            clip-rule="evenodd" />
                </svg>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        <div class="rounded-2xl p-8" style="background:var(--bg-surface); border:1px solid var(--border);">
            <form method="POST" action="{{ route('project.update', $project->id) }}" class="space-y-6">
                @csrf @method('PUT')

                <div class="space-y-1.5">
                    <label class="block text-xs font-medium uppercase tracking-wider"
                        style="color:var(--text-secondary);">Project Name <span class="text-red-400">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $project->name) }}" required
                        class="input-field w-full px-4 py-3 rounded-xl text-sm" style="color:var(--text-primary);">
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-medium uppercase tracking-wider"
                        style="color:var(--text-secondary);">Description</label>
                    <textarea name="description" rows="4"
                        class="input-field w-full px-4 py-3 rounded-xl text-sm resize-none"
                        style="color:var(--text-primary);">{{ old('description', $project->description) }}</textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="block text-xs font-medium uppercase tracking-wider"
                            style="color:var(--text-secondary);">Start Date <span class="text-red-400">*</span></label>
                        <input type="date" name="start_date" value="{{ old('start_date', $project->start_date) }}" required
                            class="input-field w-full px-4 py-3 rounded-xl text-sm"
                            style="color:var(--text-primary); color-scheme:dark;">
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-xs font-medium uppercase tracking-wider"
                            style="color:var(--text-secondary);">End Date <span class="text-red-400">*</span></label>
                        <input type="date" name="end_date" value="{{ old('end_date', $project->end_date) }}" required
                            class="input-field w-full px-4 py-3 rounded-xl text-sm"
                            style="color:var(--text-primary); color-scheme:dark;">
                    </div>
                </div>

                {{-- Status Dropdown (manager/admin only) --}}
                <div class="space-y-1.5">
                    <label for="status" class="block text-xs font-medium uppercase tracking-wider"
                        style="color:var(--text-secondary);">
                        Status
                    </label>

                    <select name="status" id="status"
                        class="w-full px-3 py-2.5 rounded-xl text-sm font-medium transition-all focus:ring-2 focus:outline-none"
                        style="border:2px solid var(--border); background:var(--bg-elevated); color:var(--text-primary);">
                        <option value="pending" {{ old('status', $project->status) === 'pending' ? 'selected' : '' }}>
                            Pending
                        </option>

                        <option value="in progress" {{ old('status', $project->status) === 'in progress' ? 'selected' : '' }}>
                            In Progress
                        </option>

                        <option value="completed" {{ old('status', $project->status) === 'completed' ? 'selected' : '' }}>
                            Completed
                        </option>

                        <option value="cancelled" {{ old('status', $project->status) === 'cancelled' ? 'selected' : '' }}>
                            Cancelled
                        </option>
                    </select>
                </div>

                <div style="border-top:1px solid var(--border);" class="pt-2"></div>

                <div class="flex items-center gap-3">
                    <button type="submit"
                        class="btn-primary px-6 py-2.5 rounded-xl text-sm font-semibold text-[#0a0f1e] hover:-translate-y-0.5 transition-all hover:shadow-lg hover:shadow-amber-500/25">Save
                        Changes</button>
                    <a href="/projects/{{ $project->id }}" class="btn-secondary px-6 py-2.5 rounded-xl text-sm font-medium"
                        style="color:var(--text-secondary);">Cancel</a>
                </div>
            </form>
        </div>

    </div>

    <script>
        // Make radio labels visually toggle
        document.querySelectorAll('input[name="status"]').forEach(function (radio) {
            radio.addEventListener('change', function () {
                var colors = { pending: ['rgba(245,158,11,0.5)', 'rgba(245,158,11,0.08)'], active: ['rgba(16,185,129,0.5)', 'rgba(16,185,129,0.08)'], completed: ['rgba(59,130,246,0.5)', 'rgba(59,130,246,0.08)'], cancelled: ['rgba(239,68,68,0.5)', 'rgba(239,68,68,0.08)'] };
                document.querySelectorAll('input[name="status"]').forEach(function (r) {
                    var lbl = r.closest('label');
                    if (r.checked) { lbl.style.borderColor = colors[r.value][0]; lbl.style.background = colors[r.value][1]; lbl.style.borderWidth = '2px'; }
                    else { lbl.style.borderColor = 'var(--border)'; lbl.style.background = 'var(--bg-elevated)'; lbl.style.borderWidth = '2px'; }
                });
            });
        });
    </script>
@endsection