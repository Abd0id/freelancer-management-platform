/* ============================================================
   FreelanceHub – app-ui.js (clean version)
   Theme + Role UI + Dropdowns
   ============================================================ */


/* ────────────────────────────────────────────────────────────
   1. CONFIG
──────────────────────────────────────────────────────────── */
const THEME_KEY = 'fh-theme';

const ROLE_COLORS = {
    admin:      { bg: 'rgba(239,68,68,0.10)',  text: '#f87171', border: 'rgba(239,68,68,0.20)',  gradient: 'linear-gradient(135deg,#dc2626,#991b1b)' },
    manager:    { bg: 'rgba(59,130,246,0.10)', text: '#60a5fa', border: 'rgba(59,130,246,0.20)', gradient: 'linear-gradient(135deg,#2563eb,#1e40af)' },
    freelancer: { bg: 'rgba(245,158,11,0.10)', text: '#f59e0b', border: 'rgba(245,158,11,0.20)', gradient: 'linear-gradient(135deg,#d97706,#c2410c)' },
    client:     { bg: 'rgba(139,92,246,0.10)', text: '#a78bfa', border: 'rgba(139,92,246,0.20)', gradient: 'linear-gradient(135deg,#7c3aed,#6d28d9)' },
};

const ROLE_FALLBACK = {
    bg: 'rgba(107,114,128,0.10)',
    text: '#9ca3af',
    border: 'rgba(107,114,128,0.20)',
    gradient: 'linear-gradient(135deg,#4b5563,#374151)'
};


/* ────────────────────────────────────────────────────────────
   2. THEME
──────────────────────────────────────────────────────────── */

// Apply theme
function applyTheme(theme) {
    document.documentElement.setAttribute('data-theme', theme);
    localStorage.setItem(THEME_KEY, theme);

    // Update labels (optional UI)
    document.querySelectorAll('[data-theme-label]').forEach(el => {
        el.textContent = theme === 'light' ? 'Dark mode' : 'Light mode';
    });
}

// Initial theme (runs before DOM ready)
(function initTheme() {
    const saved = localStorage.getItem(THEME_KEY);

    if (saved) {
        document.documentElement.setAttribute('data-theme', saved);
    } else if (window.matchMedia('(prefers-color-scheme: light)').matches) {
        document.documentElement.setAttribute('data-theme', 'light');
    } else {
        document.documentElement.setAttribute('data-theme', 'dark');
    }
})();


/* ────────────────────────────────────────────────────────────
   3. ROLE HELPERS
──────────────────────────────────────────────────────────── */

window.roleColor = function (role) {
    return ROLE_COLORS[role] || ROLE_FALLBACK;
};

window.roleBadgeStyle = function (role) {
    const c = window.roleColor(role);
    return `background:${c.bg};color:${c.text};border-color:${c.border};`;
};

function applyRoleUI() {
    // Badges
    document.querySelectorAll('[data-role-badge]').forEach(el => {
        const c = window.roleColor(el.dataset.roleBadge);
        el.style.background  = c.bg;
        el.style.color       = c.text;
        el.style.borderColor = c.border;
    });

    // Avatar gradients
    document.querySelectorAll('[data-role-avatar]').forEach(el => {
        const c = window.roleColor(el.dataset.roleAvatar);
        el.style.background = c.gradient;
    });
}

// Role card selection
window.selectRole = function (value, el) {
    document.querySelectorAll('.role-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');

    const input = document.getElementById('roleInput');
    if (input) input.value = value;
};


/* ────────────────────────────────────────────────────────────
   4. DROPDOWN SYSTEM
──────────────────────────────────────────────────────────── */

let activeDropdown = null;

const FH = {
    toggle(id) {
        if (activeDropdown === id) {
            this.closeAll();
        } else {
            this.closeAll();
            this.open(id);
        }
    },

    open(id) {
        const panel   = document.getElementById(id + '-panel');
        const chevron = document.getElementById(id + '-chevron');

        if (!panel) return;

        panel.classList.remove('hidden');

        panel.style.opacity = '0';
        panel.style.transform = 'translateY(-6px) scale(0.98)';

        requestAnimationFrame(() => {
            panel.style.transition = 'opacity 0.15s ease, transform 0.15s ease';
            panel.style.opacity = '1';
            panel.style.transform = 'translateY(0) scale(1)';
        });

        if (chevron) chevron.style.transform = 'rotate(180deg)';

        activeDropdown = id;
    },

    closeAll() {
        document.querySelectorAll('[data-dropdown-panel]').forEach(p => {
            p.classList.add('hidden');
        });

        document.querySelectorAll('[data-dropdown-chevron]').forEach(c => {
            c.style.transform = 'rotate(0deg)';
        });

        activeDropdown = null;
    }
};

window.FH = FH;


/* ────────────────────────────────────────────────────────────
   5. INIT (DOM READY)
──────────────────────────────────────────────────────────── */

document.addEventListener('DOMContentLoaded', () => {

    // Apply roles UI
    applyRoleUI();

    // Theme toggle buttons
    document.querySelectorAll('[data-theme-toggle]').forEach(btn => {
        btn.addEventListener('click', () => {
            const current = document.documentElement.getAttribute('data-theme') || 'dark';
            applyTheme(current === 'light' ? 'dark' : 'light');
        });
    });

    // Sync with OS (only if user didn't choose manually)
    window.matchMedia('(prefers-color-scheme: light)').addEventListener('change', e => {
        if (!localStorage.getItem(THEME_KEY)) {
            applyTheme(e.matches ? 'light' : 'dark');
        }
    });

    // Close dropdown on outside click
    document.addEventListener('click', e => {
        if (!activeDropdown) return;

        const wrapper = document.querySelector(`[data-dropdown="${activeDropdown}"]`);
        if (wrapper && !wrapper.contains(e.target)) {
            FH.closeAll();
        }
    });

    // Close on ESC
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') FH.closeAll();
    });

});
