// deliverables-create.js
// Handles the add/remove deliverable cards on the planning page.
// Expects two globals set inline in the blade before this script runs:
//   window.DELIVERABLES_FREELANCERS  — array of { id, name }
//   window.DELIVERABLES_PROJECT_END  — string 'YYYY-MM-DD' or ''

let index = 0;

function addCard() {
    const i    = index++;
    const list = document.getElementById('cards-list');

    const projectEnd = window.DELIVERABLES_PROJECT_END || '';

    const card = document.createElement('div');
    card.className = 'deliverable-card rounded-2xl overflow-hidden';
    card.style.cssText = 'background:var(--bg-surface); border:1px solid var(--border); opacity:0; transform:translateY(8px); transition:opacity 0.2s, transform 0.2s;';

    card.innerHTML = `
        <div class="px-6 py-4 flex items-center gap-3" style="border-bottom:1px solid var(--border);">
            <span class="card-number w-7 h-7 rounded-lg flex items-center justify-center text-xs font-bold text-[#0a0f1e] flex-shrink-0"
                  style="background:linear-gradient(135deg,#f59e0b,#d97706);">
                ${list.children.length + 1}
            </span>
            <input
                type="text"
                name="deliverables[${i}][title]"
                placeholder="e.g. Authentication, CRUD, Frontend…"
                required
                class="flex-1 text-sm font-medium bg-transparent border-0 outline-none"
                style="color:var(--text-primary);"
            />
            <button type="button" class="remove-btn w-7 h-7 rounded-lg flex items-center justify-center flex-shrink-0 transition-colors hover:bg-red-500/10"
                    style="color:var(--text-muted);">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="px-6 py-5 space-y-4">

            <div class="space-y-1.5">
                <label class="block text-xs font-medium uppercase tracking-wider" style="color:var(--text-secondary);">Description</label>
                <textarea
                    name="deliverables[${i}][description]"
                    rows="2"
                    placeholder="What needs to be done…"
                    class="input-field w-full px-4 py-3 rounded-xl text-sm resize-none"
                    style="color:var(--text-primary);"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">



                <div class="space-y-1.5">
                    <label class="block text-xs font-medium uppercase tracking-wider" style="color:var(--text-secondary);">Due Date</label>
                    <input
                        type="date"
                        name="deliverables[${i}][due_date]"
                        max="${projectEnd}"
                        class="input-field w-full px-4 py-3 rounded-xl text-sm"
                        style="color:var(--text-primary); color-scheme:dark;">
                </div>

                              <input type="file" name="file">

            </div>

            <input type="hidden" name="deliverables[${i}][order]" value="${i}">

        </div>
    `;

    // Wire the remove button
    card.querySelector('.remove-btn').addEventListener('click', () => removeCard(card));

    list.appendChild(card);

    requestAnimationFrame(() => {
        card.style.opacity   = '1';
        card.style.transform = 'translateY(0)';
    });

    card.querySelector('input[type="text"]').focus();
    renumber();
}

function removeCard(card) {
    const list = document.getElementById('cards-list');
    if (list.children.length <= 1) return; // keep at least one

    card.style.opacity   = '0';
    card.style.transform = 'translateY(8px)';
    setTimeout(() => { card.remove(); renumber(); }, 200);
}

function renumber() {
    document.querySelectorAll('.deliverable-card').forEach((card, i) => {
        const badge = card.querySelector('.card-number');
        if (badge) badge.textContent = i + 1;
    });
}

document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('add-btn').addEventListener('click', addCard);
    addCard(); // start with one card open
});