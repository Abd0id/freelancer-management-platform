@extends('layout')

@section('content')
<div class="max-w-4xl space-y-8">


    {{-- Project context bar --}}
    <div class="rounded-2xl px-6 py-4 flex items-center gap-6 flex-wrap" style="background:var(--bg-surface); border:1px solid var(--border);">
        @php
        $daysLeft = now()->diffInDays($project->end_date, false);
        $urgency  = $daysLeft < 0 ? '#f87171' : ($daysLeft < 7 ? '#fb923c' : '#34d399');
        $statusStyles = ['active'=>'background:rgba(16,185,129,0.1);color:#34d399','completed'=>'background:rgba(59,130,246,0.1);color:#60a5fa','pending'=>'background:rgba(245,158,11,0.1);color:#f59e0b','cancelled'=>'background:rgba(239,68,68,0.1);color:#f87171'];
        $ss = $statusStyles[$project->status] ?? 'background:var(--bg-elevated);color:var(--text-muted)';
        @endphp
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-blue-600 to-blue-800 flex items-center justify-center flex-shrink-0">
                <svg class="w-4.5 h-4.5 text-white" style="width:18px;height:18px" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm font-semibold" style="color:var(--text-primary);">{{ $project->name }}</p>
                <p class="text-xs" style="color:var(--text-muted);">{{ $project->start_date }} → {{ $project->end_date }}</p>
            </div>
        </div>
        <span class="text-xs px-2.5 py-1 rounded-full font-medium" style="{{ $ss }}">{{ ucfirst($project->status) }}</span>
        <span class="text-xs font-medium" style="color:{{ $urgency }};">
            {{ $daysLeft >= 0 ? $daysLeft.' days remaining' : abs($daysLeft).' days overdue' }}
        </span>
        <div class="ml-auto text-xs" style="color:var(--text-muted);">
            {{ $project->freelancers->count() }} freelancer{{ $project->freelancers->count() !== 1 ? 's' : '' }} assigned
        </div>
    </div>

    {{-- Errors --}}
    @if($errors->any())
    <div class="rounded-xl p-4" style="background:rgba(239,68,68,0.1); border:1px solid rgba(239,68,68,0.2);">
        <ul class="space-y-1">
            @foreach($errors->all() as $e)
            <li class="flex items-center gap-2 text-sm text-red-400">
                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/></svg>
                {{ $e }}
            </li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="" id="deliverables-form">
        @csrf

        {{-- Deliverable cards list --}}
        <div id="deliverables-list" class="space-y-4">
            {{-- Populated by JS; one card rendered immediately as starting point --}}
        </div>

        {{-- Add deliverable button --}}
        <button type="button" id="add-btn"
                class="w-full mt-4 py-3.5 rounded-2xl text-sm font-medium flex items-center justify-center gap-2 transition-all border-2 border-dashed"
                style="color:var(--text-secondary); border-color:var(--border);"
                onmouseover="this.style.borderColor='rgba(245,158,11,0.5)';this.style.color='#f59e0b'"
                onmouseout="this.style.borderColor='var(--border)';this.style.color='var(--text-secondary)'">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
            </svg>
            Add another deliverable
        </button>

        {{-- Summary footer --}}
        <div class="mt-8 rounded-2xl p-5 flex items-center justify-between gap-4 flex-wrap" style="background:var(--bg-surface); border:1px solid var(--border);">
            <div class="flex items-center gap-6">
                <div>
                    <p class="text-2xl font-bold" id="summary-count" style="color:var(--text-primary);">0</p>
                    <p class="text-xs" style="color:var(--text-muted);">Deliverables</p>
                </div>
                <div style="width:1px; height:32px; background:var(--border);"></div>
                <div>
                    <p class="text-2xl font-bold" id="summary-assigned" style="color:var(--text-primary);">0</p>
                    <p class="text-xs" style="color:var(--text-muted);">Assigned</p>
                </div>
                <div style="width:1px; height:32px; background:var(--border);"></div>
                <div>
                    <p class="text-2xl font-bold" id="summary-dated" style="color:var(--text-primary);">0</p>
                    <p class="text-xs" style="color:var(--text-muted);">With deadlines</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <a href="/projects/{{ $project->id }}" class="btn-secondary px-5 py-2.5 rounded-xl text-sm font-medium" style="color:var(--text-secondary);">
                    Cancel
                </a>
                <button type="submit"
                        class="btn-primary px-6 py-2.5 rounded-xl text-sm font-semibold text-[#0a0f1e] hover:-translate-y-0.5 transition-all hover:shadow-lg hover:shadow-amber-500/25">
                    Save All Deliverables
                </button>
            </div>
        </div>

    </form>

</div>

{{-- Freelancer data for JS --}}
<script>
const PROJECT_FREELANCERS = {{ Illuminate\Support\Js::from($project->freelancers->map(fn($f) => [
    'id' => $f->id, 
    'name' => $f->name, 
    'initials' => mb_strtoupper(mb_substr($f->name, 0, 1))
])) }};

// app/Models/Project.php

protected $casts = [
    'start_date' => 'date',
    'end_date'   => 'date',
    // or 'datetime' if you need hours/minutes
]; 
// ── Deliverable card template ───────────────────────────────
let cardIndex = 0;
 
const PRIORITY_OPTIONS = [
    { value: 'low',      label: 'Low',      color: '#34d399' },
    { value: 'medium',   label: 'Medium',   color: '#f59e0b' },
    { value: 'high',     label: 'High',     color: '#f87171' },
    { value: 'critical', label: 'Critical', color: '#a78bfa' },
];
 
function makeCard(index) {
    const card = document.createElement('div');
    card.className = 'deliverable-card rounded-2xl overflow-hidden transition-all';
    card.style.cssText = 'background:var(--bg-surface);border:1px solid var(--border);';
    card.dataset.index = index;
 
    card.innerHTML = `
        {{-- Card header --}}
        <div class="px-6 py-4 flex items-center gap-4" style="border-bottom:1px solid var(--border);">
 
            {{-- Drag handle --}}
            <div class="drag-handle cursor-grab flex-shrink-0 flex flex-col gap-0.5 opacity-40 hover:opacity-100 transition-opacity" title="Drag to reorder">
                <span style="display:block;width:14px;height:2px;background:var(--text-muted);border-radius:2px;"></span>
                <span style="display:block;width:14px;height:2px;background:var(--text-muted);border-radius:2px;"></span>
                <span style="display:block;width:14px;height:2px;background:var(--text-muted);border-radius:2px;"></span>
            </div>
 
            {{-- Number badge --}}
            <span class="card-number w-7 h-7 rounded-lg flex items-center justify-center text-xs font-bold text-white flex-shrink-0" style="background:linear-gradient(135deg,#f59e0b,#d97706);">${index + 1}</span>
 
            {{-- Title input --}}
            <input type="text"
                   name="deliverables[${index}][title]"
                   placeholder="Deliverable title  e.g. Authentication module"
                   required
                   class="flex-1 text-sm font-medium bg-transparent border-0 outline-none min-w-0"
                   style="color:var(--text-primary);"
                   oninput="updateSummary()"
            />
 
            {{-- Delete --}}
            <button type="button" onclick="removeCard(this)" class="w-7 h-7 rounded-lg flex items-center justify-center flex-shrink-0 transition-colors hover:bg-red-500/10 flex-shrink-0" style="color:var(--text-muted);">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
 
        {{-- Card body --}}
        <div class="px-6 py-5 grid grid-cols-1 md:grid-cols-2 gap-5">
 
            {{-- Description --}}
            <div class="md:col-span-2 space-y-1.5">
                <label class="block text-xs font-medium uppercase tracking-wider" style="color:var(--text-secondary);">Description</label>
                <textarea name="deliverables[${index}][description]"
                          rows="2"
                          placeholder="What needs to be done for this deliverable…"
                          class="input-field w-full px-4 py-3 rounded-xl text-sm resize-none"
                          style="color:var(--text-primary);"></textarea>
            </div>
 
            {{-- Assign freelancer --}}
            <div class="space-y-1.5">
                <label class="block text-xs font-medium uppercase tracking-wider" style="color:var(--text-secondary);">Assign to</label>
                ${PROJECT_FREELANCERS.length > 0 ? `
                <div class="freelancer-selector flex flex-wrap gap-2">
                    <input type="hidden" name="deliverables[${index}][freelancer_id]" class="freelancer-input">
                    ${PROJECT_FREELANCERS.map(f => `
                    <button type="button"
                            class="freelancer-chip flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-medium transition-all"
                            style="background:var(--bg-elevated); border:1px solid var(--border); color:var(--text-secondary);"
                            data-id="${f.id}"
                            data-name="${f.name}"
                            onclick="selectFreelancer(this)">
                        <span class="w-5 h-5 rounded-lg bg-gradient-to-br from-amber-500 to-orange-700 flex items-center justify-center text-[10px] font-bold text-white flex-shrink-0">${f.initials}</span>
                        ${f.name.split(' ')[0]}
                    </button>
                    `).join('')}
                </div>
                ` : `<p class="text-sm py-2" style="color:var(--text-muted);">No freelancers assigned to this project yet. <a href="/projects/{{ $project->id }}/assign" class="text-amber-500 hover:underline">Assign first →</a></p>`}
            </div>
 
            {{-- Priority --}}
            <div class="space-y-1.5">
                <label class="block text-xs font-medium uppercase tracking-wider" style="color:var(--text-secondary);">Priority</label>
                <div class="flex gap-2 flex-wrap">
                    ${PRIORITY_OPTIONS.map((p, pi) => `
                    <label class="priority-chip flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-medium cursor-pointer transition-all"
                           style="background:var(--bg-elevated); border:1px solid var(--border); color:var(--text-secondary);">
                        <input type="radio" name="deliverables[${index}][priority]" value="${p.value}" ${pi === 1 ? 'checked' : ''} class="sr-only priority-radio">
                        <span class="w-2 h-2 rounded-full flex-shrink-0" style="background:${p.color};"></span>
                        ${p.label}
                    </label>
                    `).join('')}
                </div>
            </div>
 
            {{-- Due date --}}
            <div class="space-y-1.5">
                <label class="block text-xs font-medium uppercase tracking-wider" style="color:var(--text-secondary);">Due Date</label>
                <input type="date"
                       name="deliverables[${index}][due_date]"
                       max="${PROJECT_END_DATE}"
                       class="input-field w-full px-4 py-3 rounded-xl text-sm"
                       style="color:var(--text-primary); color-scheme:dark;"
                       onchange="updateSummary()">
            </div>
 
            {{-- Order hint (hidden, set by drag) --}}
            <input type="hidden" name="deliverables[${index}][order]" class="order-input" value="${index}">
 
        </div>
    `;
 
    // Wire priority chip active state
    card.querySelectorAll('.priority-radio').forEach(radio => {
        // Set initial active state
        if (radio.checked) setPriorityActive(radio);
        radio.addEventListener('change', function() {
            card.querySelectorAll('.priority-chip').forEach(c => {
                c.style.background   = 'var(--bg-elevated)';
                c.style.borderColor  = 'var(--border)';
                c.style.color        = 'var(--text-secondary)';
            });
            setPriorityActive(this);
        });
    });
 
    return card;
}
 
function setPriorityActive(radio) {
    const chip  = radio.closest('.priority-chip');
    const value = radio.value;
    const colors = { low:'rgba(52,211,153,0.15)', medium:'rgba(245,158,11,0.15)', high:'rgba(248,113,113,0.15)', critical:'rgba(167,139,250,0.15)' };
    const borders= { low:'rgba(52,211,153,0.4)', medium:'rgba(245,158,11,0.4)', high:'rgba(248,113,113,0.4)', critical:'rgba(167,139,250,0.4)' };
    const texts  = { low:'#34d399', medium:'#f59e0b', high:'#f87171', critical:'#a78bfa' };
    if (chip) {
        chip.style.background  = colors[value] || 'var(--bg-elevated)';
        chip.style.borderColor = borders[value] || 'var(--border)';
        chip.style.color       = texts[value] || 'var(--text-secondary)';
    }
}
 
function selectFreelancer(btn) {
    const selector = btn.closest('.freelancer-selector');
    const input    = selector.querySelector('.freelancer-input');
    const chips    = selector.querySelectorAll('.freelancer-chip');
    const isActive = btn.dataset.id === input.value;
 
    chips.forEach(c => {
        c.style.background  = 'var(--bg-elevated)';
        c.style.borderColor = 'var(--border)';
        c.style.color       = 'var(--text-secondary)';
    });
 
    if (!isActive) {
        input.value         = btn.dataset.id;
        btn.style.background  = 'rgba(245,158,11,0.12)';
        btn.style.borderColor = 'rgba(245,158,11,0.4)';
        btn.style.color       = '#f59e0b';
    } else {
        input.value = '';
    }
    updateSummary();
}
 
function removeCard(btn) {
    const card  = btn.closest('.deliverable-card');
    const list  = document.getElementById('deliverables-list');
    if (list.children.length <= 1) return; // keep at least one
    card.style.transition = 'opacity 0.15s, transform 0.15s';
    card.style.opacity    = '0';
    card.style.transform  = 'scale(0.97)';
    setTimeout(() => { card.remove(); renumberCards(); updateSummary(); }, 150);
}
 
function renumberCards() {
    document.querySelectorAll('.deliverable-card').forEach((card, i) => {
        card.dataset.index = i;
        const badge = card.querySelector('.card-number');
        if (badge) badge.textContent = i + 1;
        card.querySelector('.order-input').value = i;
        // Update input names
        card.querySelectorAll('[name]').forEach(el => {
            el.name = el.name.replace(/deliverables\[\d+\]/, `deliverables[${i}]`);
        });
    });
}
 
function updateSummary() {
    const cards    = document.querySelectorAll('.deliverable-card');
    let assigned   = 0;
    let dated      = 0;
    cards.forEach(card => {
        if (card.querySelector('.freelancer-input')?.value) assigned++;
        if (card.querySelector('input[type="date"]')?.value) dated++;
    });
    document.getElementById('summary-count').textContent    = cards.length;
    document.getElementById('summary-assigned').textContent = assigned;
    document.getElementById('summary-dated').textContent    = dated;
}
 
// ── Init: add first card ────────────────────────────────────
function addCard() {
    const list = document.getElementById('deliverables-list');
    const card = makeCard(cardIndex++);
 
    // Animate in
    card.style.opacity   = '0';
    card.style.transform = 'translateY(8px)';
    list.appendChild(card);
    requestAnimationFrame(() => {
        card.style.transition = 'opacity 0.2s ease, transform 0.2s ease';
        card.style.opacity    = '1';
        card.style.transform  = 'translateY(0)';
    });
 
    // Set initial priority chip style
    card.querySelectorAll('.priority-radio').forEach(r => {
        if (r.checked) setPriorityActive(r);
    });
 
    updateSummary();
    card.querySelector('input[type="text"]')?.focus();
}
 
document.getElementById('add-btn').addEventListener('click', addCard);
 
// Start with 3 cards to give a good starting point
addCard();
addCard();
addCard();
 
// ── Simple drag-to-reorder ──────────────────────────────────
(function initDrag() {
    const list = document.getElementById('deliverables-list');
    let dragging = null;
    let placeholder = null;
 
    list.addEventListener('mousedown', e => {
        const handle = e.target.closest('.drag-handle');
        if (!handle) return;
 
        dragging = handle.closest('.deliverable-card');
        const rect = dragging.getBoundingClientRect();
        const offsetY = e.clientY - rect.top;
 
        placeholder = document.createElement('div');
        placeholder.style.cssText = `height:${dragging.offsetHeight}px;border-radius:16px;border:2px dashed rgba(245,158,11,0.3);background:rgba(245,158,11,0.04);`;
        dragging.style.cssText += ';opacity:0.5;pointer-events:none;position:fixed;z-index:100;width:' + dragging.offsetWidth + 'px;left:' + rect.left + 'px;';
        list.insertBefore(placeholder, dragging);
 
        function onMove(ev) {
            dragging.style.top = (ev.clientY - offsetY) + 'px';
            const els = [...list.querySelectorAll('.deliverable-card:not([style*="position:fixed"])')];
            const after = els.find(el => {
                const r = el.getBoundingClientRect();
                return ev.clientY < r.top + r.height / 2;
            });
            list.insertBefore(placeholder, after || null);
        }
 
        function onUp() {
            dragging.style.cssText = dragging.style.cssText.replace(/opacity:[^;]+;pointer-events:[^;]+;position:[^;]+;z-index:[^;]+;width:[^;]+;left:[^;]+;top:[^;]+;/g, '');
            dragging.style.opacity = '';
            list.insertBefore(dragging, placeholder);
            placeholder.remove();
            dragging = null;
            placeholder = null;
            renumberCards();
            updateSummary();
            document.removeEventListener('mousemove', onMove);
            document.removeEventListener('mouseup', onUp);
        }
 
        document.addEventListener('mousemove', onMove);
        document.addEventListener('mouseup', onUp);
    });
})();
</script>

@endsection
