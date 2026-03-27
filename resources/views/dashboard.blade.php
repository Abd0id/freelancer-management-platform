<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard – FreelanceHub</title>
  <link rel="stylesheet" href="styles.css" />
  <style>
    .welcome-banner {
      background: linear-gradient(135deg, var(--surface) 0%, var(--surface-2) 100%);
      border: 1px solid var(--border);
      border-radius: var(--radius-lg);
      padding: 28px 32px;
      margin-bottom: 28px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      position: relative;
      overflow: hidden;
    }
    .welcome-banner::before {
      content: '';
      position: absolute;
      top: 0; left: 0; right: 0;
      height: 3px;
      background: linear-gradient(90deg, var(--accent), var(--success), var(--warning));
    }
    .welcome-glow {
      position: absolute;
      right: -50px; top: -50px;
      width: 300px; height: 300px;
      background: radial-gradient(circle, rgba(108,99,255,0.08) 0%, transparent 70%);
    }
    .welcome-title { font-size: 1.5rem; margin-bottom: 5px; }
    .welcome-sub { font-size: 0.9rem; color: var(--text-2); }
    .welcome-actions { display: flex; gap: 10px; position: relative; }

    .chart-placeholder {
      background: var(--surface-2);
      border-radius: var(--radius-sm);
      height: 180px;
      display: flex; align-items: center; justify-content: center;
      color: var(--text-3);
      font-size: 0.85rem;
      position: relative;
      overflow: hidden;
    }

    /* Simple SVG charts */
    .mini-chart { width: 100%; height: 100%; }

    .project-item {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 12px 0;
      border-bottom: 1px solid var(--border);
    }
    .project-item:last-child { border-bottom: none; }

    .project-color {
      width: 4px; height: 40px;
      border-radius: 2px;
      flex-shrink: 0;
    }

    .project-meta { flex: 1; min-width: 0; }
    .project-name { font-size: 0.88rem; font-weight: 600; color: var(--text); margin-bottom: 3px; }
    .project-info { font-size: 0.75rem; color: var(--text-3); }
    .project-progress-wrap { min-width: 100px; }
    .project-pct { font-size: 0.75rem; color: var(--text-3); text-align: right; margin-bottom: 4px; }

    .activity-item {
      display: flex;
      align-items: flex-start;
      gap: 12px;
      padding: 10px 0;
      border-bottom: 1px solid var(--border);
    }
    .activity-item:last-child { border-bottom: none; }
    .activity-avatar { width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.65rem; font-weight: 700; font-family: 'Syne', sans-serif; flex-shrink: 0; }
    .activity-text { flex: 1; font-size: 0.83rem; color: var(--text-2); line-height: 1.4; }
    .activity-text strong { color: var(--text); font-weight: 600; }
    .activity-time { font-size: 0.72rem; color: var(--text-3); flex-shrink: 0; }

    .deadline-item {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 10px 0;
      border-bottom: 1px solid var(--border);
    }
    .deadline-item:last-child { border-bottom: none; }
    .deadline-date-box {
      width: 42px;
      text-align: center;
      background: var(--surface-2);
      border-radius: var(--radius-sm);
      padding: 6px 4px;
      flex-shrink: 0;
    }
    .deadline-day { font-family: 'Syne', sans-serif; font-size: 1.1rem; font-weight: 800; color: var(--text); line-height: 1; }
    .deadline-month { font-size: 0.62rem; color: var(--text-3); text-transform: uppercase; letter-spacing: 0.05em; }
    .deadline-info { flex: 1; min-width: 0; }
    .deadline-project { font-size: 0.85rem; font-weight: 600; color: var(--text); }
    .deadline-sub { font-size: 0.75rem; color: var(--text-3); }

    .grid-main { display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-bottom: 20px; }
    .grid-secondary { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; }
  </style>
</head>
<body>
<div id="nav-container"></div>

<div class="layout">
  <div class="main">
    <!-- Topbar -->
    <header class="topbar">
      <div class="topbar-left">
        <div>
          <div class="page-title">Dashboard</div>
          <div class="breadcrumb">Overview of your platform</div>
        </div>
      </div>
      <div class="topbar-right">
        <div class="search-bar">
          <span class="search-icon">🔍</span>
          <input type="text" placeholder="Search anything..." />
        </div>
        <div class="icon-btn">🔔<span class="dot"></span></div>
        <div class="icon-btn">📬</div>
        <div class="avatar avatar-admin" style="width:34px;height:34px;cursor:pointer">AM</div>
      </div>
    </header>

    <div class="page-content">

      <!-- Welcome Banner -->
      <div class="welcome-banner animate-in">
        <div class="welcome-glow"></div>
        <div>
          <div class="welcome-title">Good morning, Alex 👋</div>
          <div class="welcome-sub">You have <strong>3 payments</strong> awaiting validation and <strong>5 deliverables</strong> to review today.</div>
        </div>
        <div class="welcome-actions">
          <button class="btn btn-secondary" onclick="location.href='payments.html'">Review Payments</button>
          <button class="btn btn-primary" onclick="location.href='projects.html'">+ New Project</button>
        </div>
      </div>

      <!-- Stats Grid -->
      <div class="stats-grid animate-in animate-in-delay-1">
        <div class="stat-card purple">
          <div class="stat-icon">📁</div>
          <div class="stat-label">Active Projects</div>
          <div class="stat-value">24</div>
          <div class="stat-change"><span class="up">↑ 3</span> from last month</div>
        </div>
        <div class="stat-card green">
          <div class="stat-icon">👥</div>
          <div class="stat-label">Active Freelancers</div>
          <div class="stat-value">38</div>
          <div class="stat-change"><span class="up">↑ 5</span> new this month</div>
        </div>
        <div class="stat-card yellow">
          <div class="stat-icon">💳</div>
          <div class="stat-label">Pending Payments</div>
          <div class="stat-value">$42K</div>
          <div class="stat-change"><span class="down">↑ 12%</span> vs last month</div>
        </div>
        <div class="stat-card red">
          <div class="stat-icon">📦</div>
          <div class="stat-label">Pending Deliverables</div>
          <div class="stat-value">17</div>
          <div class="stat-change"><span class="up">5</span> due this week</div>
        </div>
      </div>

      <!-- Main Grid -->
      <div class="grid-main animate-in animate-in-delay-2">
        <!-- Projects Overview -->
        <div class="card">
          <div class="card-header">
            <div>
              <div class="card-title">Projects Overview</div>
              <div class="card-subtitle">Active and recent projects</div>
            </div>
            <a href="projects.html" class="btn btn-secondary btn-sm">View All</a>
          </div>

          <!-- SVG Bar Chart -->
          <div class="chart-placeholder" style="margin-bottom:20px">
            <svg class="mini-chart" viewBox="0 0 500 160" preserveAspectRatio="none">
              <!-- Grid lines -->
              <line x1="0" y1="40" x2="500" y2="40" stroke="#2a2a3d" stroke-width="1"/>
              <line x1="0" y1="80" x2="500" y2="80" stroke="#2a2a3d" stroke-width="1"/>
              <line x1="0" y1="120" x2="500" y2="120" stroke="#2a2a3d" stroke-width="1"/>
              <!-- Bars -->
              <rect x="20" y="60" width="40" height="100" rx="4" fill="#6c63ff" opacity="0.8"/>
              <rect x="80" y="30" width="40" height="130" rx="4" fill="#6c63ff" opacity="0.8"/>
              <rect x="140" y="50" width="40" height="110" rx="4" fill="#6c63ff" opacity="0.8"/>
              <rect x="200" y="20" width="40" height="140" rx="4" fill="#6c63ff"/>
              <rect x="260" y="45" width="40" height="115" rx="4" fill="#6c63ff" opacity="0.8"/>
              <rect x="320" y="35" width="40" height="125" rx="4" fill="#6c63ff" opacity="0.8"/>
              <rect x="380" y="55" width="40" height="105" rx="4" fill="#6c63ff" opacity="0.8"/>
              <rect x="440" y="25" width="40" height="135" rx="4" fill="#00d4aa"/>
              <!-- Labels -->
              <text x="40" y="155" text-anchor="middle" fill="#5a5a78" font-size="10">Jan</text>
              <text x="100" y="155" text-anchor="middle" fill="#5a5a78" font-size="10">Feb</text>
              <text x="160" y="155" text-anchor="middle" fill="#5a5a78" font-size="10">Mar</text>
              <text x="220" y="155" text-anchor="middle" fill="#5a5a78" font-size="10">Apr</text>
              <text x="280" y="155" text-anchor="middle" fill="#5a5a78" font-size="10">May</text>
              <text x="340" y="155" text-anchor="middle" fill="#5a5a78" font-size="10">Jun</text>
              <text x="400" y="155" text-anchor="middle" fill="#5a5a78" font-size="10">Jul</text>
              <text x="460" y="155" text-anchor="middle" fill="#9090b0" font-size="10" font-weight="bold">Aug</text>
            </svg>
          </div>

          <div class="project-item">
            <div class="project-color" style="background:var(--accent)"></div>
            <div class="project-meta">
              <div class="project-name">E-commerce Platform Redesign</div>
              <div class="project-info">PM: Sam Clarke · Due Mar 28</div>
            </div>
            <span class="badge badge-active"><span class="badge-dot"></span>Active</span>
            <div class="project-progress-wrap">
              <div class="project-pct">78%</div>
              <div class="progress-bar" style="width:100px"><div class="progress-fill" style="width:78%"></div></div>
            </div>
          </div>
          <div class="project-item">
            <div class="project-color" style="background:var(--warning)"></div>
            <div class="project-meta">
              <div class="project-name">Mobile App MVP</div>
              <div class="project-info">PM: Taylor Ru · Due Apr 10</div>
            </div>
            <span class="badge badge-review"><span class="badge-dot"></span>Review</span>
            <div class="project-progress-wrap">
              <div class="project-pct">45%</div>
              <div class="progress-bar" style="width:100px"><div class="progress-fill yellow" style="width:45%"></div></div>
            </div>
          </div>
          <div class="project-item">
            <div class="project-color" style="background:var(--success)"></div>
            <div class="project-meta">
              <div class="project-name">Data Analytics Dashboard</div>
              <div class="project-info">PM: Sam Clarke · Due Mar 20</div>
            </div>
            <span class="badge badge-active"><span class="badge-dot"></span>Active</span>
            <div class="project-progress-wrap">
              <div class="project-pct">92%</div>
              <div class="progress-bar" style="width:100px"><div class="progress-fill green" style="width:92%"></div></div>
            </div>
          </div>
          <div class="project-item">
            <div class="project-color" style="background:var(--danger)"></div>
            <div class="project-meta">
              <div class="project-name">Brand Identity Package</div>
              <div class="project-info">PM: Sam Clarke · Due Mar 22</div>
            </div>
            <span class="badge badge-cancelled"><span class="badge-dot"></span>Delayed</span>
            <div class="project-progress-wrap">
              <div class="project-pct">30%</div>
              <div class="progress-bar" style="width:100px"><div class="progress-fill red" style="width:30%"></div></div>
            </div>
          </div>
        </div>

        <!-- Right sidebar cards -->
        <div style="display:flex;flex-direction:column;gap:20px">
          <!-- Upcoming Deadlines -->
          <div class="card">
            <div class="card-header">
              <div class="card-title">Upcoming Deadlines</div>
            </div>
            <div class="deadline-item">
              <div class="deadline-date-box">
                <div class="deadline-day">20</div>
                <div class="deadline-month">Mar</div>
              </div>
              <div class="deadline-info">
                <div class="deadline-project">Analytics Dashboard</div>
                <div class="deadline-sub">Jordan Lee · 2 days</div>
              </div>
              <span class="badge badge-cancelled" style="font-size:0.65rem">Urgent</span>
            </div>
            <div class="deadline-item">
              <div class="deadline-date-box">
                <div class="deadline-day">22</div>
                <div class="deadline-month">Mar</div>
              </div>
              <div class="deadline-info">
                <div class="deadline-project">Brand Identity</div>
                <div class="deadline-sub">Alex Turner · 4 days</div>
              </div>
              <span class="badge badge-pending" style="font-size:0.65rem">Soon</span>
            </div>
            <div class="deadline-item">
              <div class="deadline-date-box">
                <div class="deadline-day">28</div>
                <div class="deadline-month">Mar</div>
              </div>
              <div class="deadline-info">
                <div class="deadline-project">E-commerce Redesign</div>
                <div class="deadline-sub">Team · 10 days</div>
              </div>
              <span class="badge badge-active" style="font-size:0.65rem">OK</span>
            </div>
          </div>

          <!-- Payment Summary -->
          <div class="card">
            <div class="card-header">
              <div class="card-title">Payment Summary</div>
              <a href="payments.html" class="text-accent text-xs">View all →</a>
            </div>
            <div style="display:flex;flex-direction:column;gap:10px">
              <div style="display:flex;justify-content:space-between;align-items:center">
                <div class="text-sm text-muted">Paid this month</div>
                <div style="font-weight:700;color:var(--success)">$28,400</div>
              </div>
              <div class="progress-bar"><div class="progress-fill green" style="width:68%"></div></div>
              <div style="display:flex;justify-content:space-between;align-items:center">
                <div class="text-sm text-muted">Pending validation</div>
                <div style="font-weight:700;color:var(--warning)">$12,600</div>
              </div>
              <div class="progress-bar"><div class="progress-fill yellow" style="width:30%"></div></div>
              <div style="display:flex;justify-content:space-between;align-items:center">
                <div class="text-sm text-muted">Overdue</div>
                <div style="font-weight:700;color:var(--danger)">$1,200</div>
              </div>
              <div class="progress-bar"><div class="progress-fill red" style="width:3%"></div></div>
            </div>
          </div>
        </div>
      </div>

      <!-- Bottom Grid -->
      <div class="grid-secondary animate-in animate-in-delay-3">
        <!-- Recent Activity -->
        <div class="card" style="grid-column:span 2">
          <div class="card-header">
            <div>
              <div class="card-title">Recent Activity</div>
              <div class="card-subtitle">Latest actions across the platform</div>
            </div>
            <a href="audit.html" class="btn btn-secondary btn-sm">Full Log</a>
          </div>
          <div class="activity-item">
            <div class="activity-avatar avatar-fl">JL</div>
            <div class="activity-text"><strong>Jordan Lee</strong> submitted a deliverable for <strong>Analytics Dashboard</strong></div>
            <div class="activity-time">5m ago</div>
          </div>
          <div class="activity-item">
            <div class="activity-avatar avatar-pm">SC</div>
            <div class="activity-text"><strong>Sam Clarke</strong> assigned <strong>Alex Turner</strong> to <strong>Brand Identity Package</strong></div>
            <div class="activity-time">1h ago</div>
          </div>
          <div class="activity-item">
            <div class="activity-avatar avatar-admin">AM</div>
            <div class="activity-text"><strong>You</strong> validated payment of <strong>$3,200</strong> for the E-commerce project</div>
            <div class="activity-time">2h ago</div>
          </div>
          <div class="activity-item">
            <div class="activity-avatar avatar-fl">MT</div>
            <div class="activity-text"><strong>Maria Torres</strong> marked deliverable as complete for <strong>Mobile App MVP</strong></div>
            <div class="activity-time">4h ago</div>
          </div>
          <div class="activity-item">
            <div class="activity-avatar avatar-pm">TR</div>
            <div class="activity-text"><strong>Taylor Ru</strong> created a new project: <strong>Mobile App MVP</strong></div>
            <div class="activity-time">Yesterday</div>
          </div>
        </div>

        <!-- Quick Actions -->
        <div class="card">
          <div class="card-header">
            <div class="card-title">Quick Actions</div>
          </div>
          <div style="display:flex;flex-direction:column;gap:10px">
            <button class="btn btn-secondary" style="width:100%;justify-content:flex-start;gap:10px" onclick="location.href='projects.html'">
              <span>📁</span> Create New Project
            </button>
            <button class="btn btn-secondary" style="width:100%;justify-content:flex-start;gap:10px" onclick="location.href='users.html'">
              <span>👤</span> Add User Account
            </button>
            <button class="btn btn-secondary" style="width:100%;justify-content:flex-start;gap:10px" onclick="location.href='payments.html'">
              <span>💳</span> Validate Payments
            </button>
            <button class="btn btn-secondary" style="width:100%;justify-content:flex-start;gap:10px" onclick="location.href='deliverables.html'">
              <span>📦</span> Review Deliverables
            </button>
            <button class="btn btn-secondary" style="width:100%;justify-content:flex-start;gap:10px" onclick="location.href='reports.html'">
              <span>📊</span> Generate Report
            </button>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<script src="nav.js"></script>
<script>
  renderNav('dashboard', 'admin');
  // Fix layout - main needs left padding
  document.querySelector('.main').style.marginLeft = 'var(--sidebar-w)';
</script>
</body>
</html>
