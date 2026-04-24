/* ============================================================
   FreelanceHub – app-ui.js
   Theme toggle + role card selection
   ============================================================ */

// ── Theme Toggle ──────────────────────────────────────────────
(function () {
  const STORAGE_KEY = 'fh-theme';
  const html = document.documentElement;

  function applyTheme(theme) {
    html.setAttribute('data-theme', theme);
    localStorage.setItem(STORAGE_KEY, theme);
  }

  // Apply saved or system preference immediately (before paint)
  const saved = localStorage.getItem(STORAGE_KEY);
  if (saved) {
    applyTheme(saved);
  } else if (window.matchMedia('(prefers-color-scheme: light)').matches) {
    applyTheme('light');
  }

  // Wire up toggle button(s) after DOM ready
  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        const current = html.getAttribute('data-theme');
        applyTheme(current === 'light' ? 'dark' : 'light');
      });
    });

    // Listen for system preference changes
    window.matchMedia('(prefers-color-scheme: light)').addEventListener('change', function (e) {
      if (!localStorage.getItem(STORAGE_KEY)) {
        applyTheme(e.matches ? 'light' : 'dark');
      }
    });
  });
})();

// ── Role Card Selection ────────────────────────────────────────
window.selectRole = function (value, el) {
  document.querySelectorAll('.role-card').forEach(function (c) {
    c.classList.remove('selected');
  });

  el.classList.add('selected');

  var input = document.getElementById('roleInput');
  if (input) input.value = value;
};