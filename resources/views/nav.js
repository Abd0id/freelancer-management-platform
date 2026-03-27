// Shared navigation component for FreelanceHub
// Usage: include nav.js then call renderNav('activePage')

function renderNav(activePage, userRole = 'admin') {
  const navConfigs = {
    admin: [
      { section: 'Main', items: [
        { id: 'dashboard', icon: '⊞', label: 'Dashboard', href: 'dashboard.html' },
        { id: 'projects', icon: '📁', label: 'Projects', href: 'projects.html', badge: '8', badgeType: '' },
        { id: 'freelancers', icon: '👥', label: 'Freelancers', href: 'freelancers.html' },
        { id: 'payments', icon: '💳', label: 'Payments', href: 'payments.html', badge: '3', badgeType: 'warning' },
        { id: 'deliverables', icon: '📦', label: 'Deliverables', href: 'deliverables.html', badge: '5', badgeType: '' },
      ]},
      { section: 'Management', items: [
        { id: 'users', icon: '🛡️', label: 'User Management', href: 'users.html' },
        { id: 'contracts', icon: '📄', label: 'Contracts', href: 'contracts.html' },
        { id: 'reports', icon: '📊', label: 'Reports & Stats', href: 'reports.html' },
        { id: 'audit', icon: '🔍', label: 'Activity Log', href: 'audit.html' },
      ]},
      { section: 'Account', items: [
        { id: 'settings', icon: '⚙️', label: 'Settings', href: 'settings.html' },
      ]}
    ],
    pm: [
      { section: 'Main', items: [
        { id: 'dashboard', icon: '⊞', label: 'Dashboard', href: 'dashboard.html' },
        { id: 'projects', icon: '📁', label: 'My Projects', href: 'projects.html', badge: '4', badgeType: '' },
        { id: 'freelancers', icon: '👥', label: 'Freelancers', href: 'freelancers.html' },
        { id: 'deliverables', icon: '📦', label: 'Deliverables', href: 'deliverables.html', badge: '3', badgeType: 'warning' },
        { id: 'payments', icon: '💳', label: 'Payments', href: 'payments.html' },
      ]},
      { section: 'Account', items: [
        { id: 'settings', icon: '⚙️', label: 'Settings', href: 'settings.html' },
      ]}
    ],
    freelancer: [
      { section: 'Main', items: [
        { id: 'dashboard', icon: '⊞', label: 'My Dashboard', href: 'dashboard.html' },
        { id: 'projects', icon: '📁', label: 'My Projects', href: 'projects.html' },
        { id: 'deliverables', icon: '📦', label: 'Deliverables', href: 'deliverables.html' },
        { id: 'payments', icon: '💳', label: 'My Payments', href: 'payments.html', badge: '2', badgeType: 'warning' },
      ]},
      { section: 'Account', items: [
        { id: 'settings', icon: '⚙️', label: 'Settings', href: 'settings.html' },
      ]}
    ],
    client: [
      { section: 'Main', items: [
        { id: 'dashboard', icon: '⊞', label: 'Overview', href: 'dashboard.html' },
        { id: 'projects', icon: '📁', label: 'My Projects', href: 'projects.html' },
        { id: 'deliverables', icon: '📦', label: 'Deliverables', href: 'deliverables.html' },
      ]},
      { section: 'Account', items: [
        { id: 'settings', icon: '⚙️', label: 'Settings', href: 'settings.html' },
      ]}
    ]
  };

  const users = {
    admin: { name: 'Alex Morgan', role: 'Administrator', avatarClass: 'avatar-admin', initials: 'AM' },
    pm: { name: 'Sam Clarke', role: 'Project Manager', avatarClass: 'avatar-pm', initials: 'SC' },
    freelancer: { name: 'Jordan Lee', role: 'Freelancer', avatarClass: 'avatar-fl', initials: 'JL' },
    client: { name: 'Olivia Chen', role: 'Client', avatarClass: 'avatar-cl', initials: 'OC' }
  };

  const config = navConfigs[userRole] || navConfigs.admin;
  const user = users[userRole] || users.admin;

  let navHTML = '';
  config.forEach(section => {
    navHTML += `<div class="nav-section-label">${section.section}</div>`;
    section.items.forEach(item => {
      const badgeHTML = item.badge ? `<span class="nav-badge ${item.badgeType}">${item.badge}</span>` : '';
      navHTML += `
        <a href="${item.href}" class="nav-item ${item.id === activePage ? 'active' : ''}">
          <span class="nav-icon">${item.icon}</span>
          ${item.label}
          ${badgeHTML}
        </a>`;
    });
  });

  const sidebarHTML = `
    <aside class="sidebar">
      <div class="sidebar-logo">
        <a href="dashboard.html" class="logo-mark">
          <div class="logo-icon">🚀</div>
          <div>
            <div class="logo-text">FreelanceHub</div>
            <div class="logo-sub">Management Platform</div>
          </div>
        </a>
      </div>
      <nav class="sidebar-nav">${navHTML}</nav>
      <div class="sidebar-footer">
        <div class="user-card">
          <div class="avatar ${user.avatarClass}">${user.initials}</div>
          <div class="user-info">
            <div class="user-name">${user.name}</div>
            <div class="user-role">${user.role}</div>
          </div>
          <span style="color:var(--text-3);font-size:0.9rem">⋯</span>
        </div>
        <a href="login.html" style="display:flex;align-items:center;gap:8px;padding:8px 12px;margin-top:6px;border-radius:var(--radius-sm);color:var(--text-3);font-size:0.82rem;transition:all 0.2s;" onmouseover="this.style.background='var(--surface-2)';this.style.color='var(--text)'" onmouseout="this.style.background='';this.style.color='var(--text-3)'">
          <span>🚪</span> Sign out
        </a>
      </div>
    </aside>`;

  document.getElementById('nav-container').innerHTML = sidebarHTML;
}
