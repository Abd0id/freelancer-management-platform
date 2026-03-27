<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Projects – FreelanceHub</title>
  <link rel="stylesheet" href="styles.css" />
  <style>
    .project-card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 20px;
      cursor: pointer;
      transition: all 0.2s;
      position: relative;
      overflow: hidden;
    }
    .project-card:hover { border-color: var(--border-light); transform: translateY(-2px); box-shadow: var(--shadow); }
    .project-card::before { content:''; position:absolute; top:0;left:0;right:0;height:3px; }
    .project-card.color-purple::before { background: var(--accent); }
    .project-card.color-green::before { background: var(--success); }
    .project-card.color-yellow::before { background: var(--warning); }
    .project-card.color-red::before { background: var(--danger); }

    .project-card-header { display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:12px; }
    .project-card-title { font-size:0.95rem;font-weight:700;color:var(--text);margin-bottom:4px; }
    .project-card-client { font-size:0.75rem;color:var(--text-3); }

    .project-card-meta { display:flex;align-items:center;gap:16px;margin:14px 0;flex-wrap:wrap; }
    .meta-item { display:flex;align-items:center;gap:5px;font-size:0.75rem;color:var(--text-3); }

    .project-card-footer { display:flex;align-items:center;justify-content:space-between;margin-top:14px;padding-top:14px;border-top:1px solid var(--border); }

    .view-toggle { display:flex;gap:4px;background:var(--surface-2);border-radius:var(--radius-sm);padding:3px; }
    .view-btn { width:32px;height:28px;display:flex;align-items:center;justify-content:center;border-radius:5px;cursor:pointer;color:var(--text-3);font-size:0.9rem;border:none;background:none;transition:all 0.2s; }
    .view-btn.active { background:var(--surface);color:var(--text); }

    .kanban { display:grid;grid-template-columns:repeat(4,1fr);gap:16px;align-items:start; }
    .kanban-col { background:var(--surface-2);border-radius:var(--radius);padding:12px; }
    .kanban-col-header { display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;padding:0 4px; }
    .kanban-col-title { font-size:0.8rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:var(--text-2); }
    .kanban-count { font-size:0.75rem;color:var(--text-3);background:var(--surface-3);padding:2px 8px;border-radius:10px; }

    .kanban-card { background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-sm);padding:14px;margin-bottom:8px;cursor:pointer;transition:all 0.2s; }
    .kanban-card:hover { border-color:var(--border-light); }
    .kanban-card:last-child { margin-bottom:0; }
    .kanban-card-title { font-size:0.85rem;font-weight:600;color:var(--text);margin-bottom:8px; }
    .kanban-card-meta { display:flex;align-items:center;justify-content:space-between; }

    #listView { display:none; }
    #gridView { display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:16px; }
    #kanbanView { display:none; }
  </style>
</head>
<body>
<div id="nav-container"></div>

<!-- Modal: New Project -->
<div class="modal-overlay" id="newProjectModal" style="display:none">
  <div class="modal modal-lg">
    <div class="modal-header">
      <div class="modal-title">Create New Project</div>
      <button class="modal-close" onclick="closeModal('newProjectModal')">✕</button>
    </div>
    <div class="modal-body">
      <div class="form-row">
        <div class="form-group" style="grid-column:span 2">
          <label class="form-label">Project Name <span class="required">*</span></label>
          <input type="text" class="form-input" placeholder="e.g. E-commerce Platform Redesign" />
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Description</label>
        <textarea class="form-textarea" placeholder="Describe the project scope and objectives..."></textarea>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Client</label>
          <select class="form-select">
            <option value="">Select client (optional)</option>
            <option>Acme Corp</option>
            <option>TechStart Inc.</option>
            <option>Brandify Agency</option>
            <option>DataFlow Ltd.</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Project Manager <span class="required">*</span></label>
          <select class="form-select">
            <option value="">Assign a manager</option>
            <option>Sam Clarke</option>
            <option>Taylor Ru</option>
            <option>Morgan Kim</option>
          </select>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Start Date <span class="required">*</span></label>
          <input type="date" class="form-input" value="2025-03-18" />
        </div>
        <div class="form-group">
          <label class="form-label">End Date <span class="required">*</span></label>
          <input type="date" class="form-input" value="2025-04-30" />
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Budget ($)</label>
          <input type="number" class="form-input" placeholder="0.00" />
        </div>
        <div class="form-group">
          <label class="form-label">Priority</label>
          <select class="form-select">
            <option>Low</option>
            <option selected>Medium</option>
            <option>High</option>
            <option>Critical</option>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Assign Freelancers</label>
        <select class="form-select" multiple style="height:90px">
          <option>Jordan Lee – UI/UX Designer</option>
          <option>Alex Turner – Developer</option>
          <option>Maria Torres – Content Writer</option>
          <option>Chris Wang – Developer</option>
          <option>Priya Sharma – QA Engineer</option>
        </select>
        <p class="form-hint">Hold Ctrl/Cmd to select multiple freelancers. Only active freelancers are shown.</p>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeModal('newProjectModal')">Cancel</button>
      <button class="btn btn-primary" onclick="showToast('Project created successfully!','success');closeModal('newProjectModal')">Create Project</button>
    </div>
  </div>
</div>

<!-- Modal: Confirm Delete -->
<div class="modal-overlay" id="deleteModal" style="display:none">
  <div class="modal" style="max-width:420px">
    <div class="modal-body">
      <div class="confirm-dialog">
        <div class="confirm-icon">🗑️</div>
        <h3 class="confirm-title">Delete Project?</h3>
        <p class="confirm-desc">Are you sure you want to delete <strong id="deleteProjectName">this project</strong>? This action cannot be undone and will remove all associated data.</p>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeModal('deleteModal')">Cancel</button>
      <button class="btn btn-danger" onclick="showToast('Project deleted','danger');closeModal('deleteModal')">Delete Project</button>
    </div>
  </div>
</div>

<!-- Modal: Project Detail -->
<div class="modal-overlay" id="projectDetailModal" style="display:none">
  <div class="modal modal-lg">
    <div class="modal-header">
      <div>
        <div class="modal-title">E-commerce Platform Redesign</div>
        <div style="font-size:0.78rem;color:var(--text-3);margin-top:3px">Project ID: PRJ-0012 · Created Mar 1, 2025</div>
      </div>
      <div style="display:flex;gap:8px">
        <button class="btn btn-secondary btn-sm">Edit</button>
        <button class="modal-close" onclick="closeModal('projectDetailModal')">✕</button>
      </div>
    </div>
    <div class="modal-body">
      <div class="tabs">
        <button class="tab active">Overview</button>
        <button class="tab">Freelancers</button>
        <button class="tab">Deliverables</button>
        <button class="tab">Payments</button>
        <button class="tab">Timeline</button>
      </div>
      <div class="grid-2">
        <div>
          <div class="info-row"><div class="info-label">Status</div><div class="info-value"><span class="badge badge-active"><span class="badge-dot"></span>Active</span></div></div>
          <div class="info-row"><div class="info-label">Client</div><div class="info-value">Acme Corp</div></div>
          <div class="info-row"><div class="info-label">Manager</div><div class="info-value">Sam Clarke</div></div>
          <div class="info-row"><div class="info-label">Start Date</div><div class="info-value">March 1, 2025</div></div>
          <div class="info-row"><div class="info-label">End Date</div><div class="info-value">March 28, 2025</div></div>
          <div class="info-row"><div class="info-label">Budget</div><div class="info-value">$24,000</div></div>
          <div class="info-row"><div class="info-label">Priority</div><div class="info-value"><span class="badge badge-review"><span class="badge-dot"></span>High</span></div></div>
        </div>
        <div>
          <div style="margin-bottom:16px">
            <div style="display:flex;justify-content:space-between;margin-bottom:6px">
              <span class="text-sm text-muted">Progress</span>
              <span class="text-sm font-bold">78%</span>
            </div>
            <div class="progress-bar" style="height:10px"><div class="progress-fill" style="width:78%"></div></div>
          </div>
          <div style="margin-bottom:12px">
            <div class="text-xs text-faint" style="margin-bottom:8px;text-transform:uppercase;letter-spacing:0.06em;font-weight:600">Assigned Freelancers</div>
            <div style="display:flex;flex-direction:column;gap:7px">
              <div style="display:flex;align-items:center;gap:8px">
                <div class="avatar avatar-fl" style="width:26px;height:26px;font-size:0.6rem">JL</div>
                <span class="text-sm">Jordan Lee</span>
                <span class="badge badge-active" style="margin-left:auto;font-size:0.6rem">Active</span>
              </div>
              <div style="display:flex;align-items:center;gap:8px">
                <div class="avatar avatar-pm" style="width:26px;height:26px;font-size:0.6rem;background:linear-gradient(135deg,#6c63ff,#9f8fff)">AT</div>
                <span class="text-sm">Alex Turner</span>
                <span class="badge badge-active" style="margin-left:auto;font-size:0.6rem">Active</span>
              </div>
            </div>
          </div>
          <div>
            <div class="text-xs text-faint" style="margin-bottom:8px;text-transform:uppercase;letter-spacing:0.06em;font-weight:600">Description</div>
            <p class="text-sm text-muted" style="line-height:1.6">Complete overhaul of the Acme Corp e-commerce platform including UX redesign, performance optimization, and mobile responsiveness.</p>
          </div>
        </div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-danger btn-sm" onclick="openModal('deleteModal');closeModal('projectDetailModal')">Delete</button>
      <button class="btn btn-secondary" onclick="closeModal('projectDetailModal')">Close</button>
      <button class="btn btn-primary">Edit Project</button>
    </div>
  </div>
</div>

<div class="layout">
  <div class="main">
    <header class="topbar">
      <div class="topbar-left">
        <div>
          <div class="page-title">Projects</div>
          <div class="breadcrumb">Manage and track all projects</div>
        </div>
      </div>
      <div class="topbar-right">
        <div class="search-bar">
          <span class="search-icon">🔍</span>
          <input type="text" placeholder="Search projects..." />
        </div>
        <div class="view-toggle">
          <button class="view-btn" onclick="switchView('list', this)" title="List view">☰</button>
          <button class="view-btn active" onclick="switchView('grid', this)" title="Grid view">⊞</button>
          <button class="view-btn" onclick="switchView('kanban', this)" title="Kanban view">▤</button>
        </div>
        <button class="btn btn-primary" onclick="openModal('newProjectModal')">+ New Project</button>
      </div>
    </header>

    <div class="page-content">
      <!-- Filters -->
      <div class="filters-bar animate-in">
        <span class="filter-chip active">All (24)</span>
        <span class="filter-chip">Active (18)</span>
        <span class="filter-chip">Review (3)</span>
        <span class="filter-chip">Completed (2)</span>
        <span class="filter-chip">Delayed (1)</span>
        <div style="margin-left:auto;display:flex;gap:8px">
          <select class="filter-select">
            <option>All Managers</option>
            <option>Sam Clarke</option>
            <option>Taylor Ru</option>
          </select>
          <select class="filter-select">
            <option>Sort: Newest</option>
            <option>Sort: Due Date</option>
            <option>Sort: Priority</option>
            <option>Sort: Progress</option>
          </select>
        </div>
      </div>

      <!-- Grid View -->
      <div id="gridView" class="animate-in animate-in-delay-1">
        <div class="project-card color-purple" onclick="openModal('projectDetailModal')">
          <div class="project-card-header">
            <div>
              <div class="project-card-title">E-commerce Platform Redesign</div>
              <div class="project-card-client">📍 Acme Corp</div>
            </div>
            <span class="badge badge-active"><span class="badge-dot"></span>Active</span>
          </div>
          <div class="project-card-meta">
            <div class="meta-item">📅 Due Mar 28</div>
            <div class="meta-item">💰 $24,000</div>
            <div class="meta-item">🔴 High</div>
          </div>
          <div style="margin-bottom:10px">
            <div style="display:flex;justify-content:space-between;margin-bottom:5px"><span class="text-xs text-faint">Progress</span><span class="text-xs font-bold">78%</span></div>
            <div class="progress-bar"><div class="progress-fill" style="width:78%"></div></div>
          </div>
          <div class="project-card-footer">
            <div class="avatar-group">
              <div class="avatar avatar-fl">JL</div>
              <div class="avatar avatar-pm" style="background:linear-gradient(135deg,#6c63ff,#9f8fff)">AT</div>
            </div>
            <div style="display:flex;gap:6px">
              <button class="btn btn-secondary btn-sm" onclick="event.stopPropagation()">Edit</button>
              <button class="btn btn-danger btn-sm" onclick="event.stopPropagation();openDeleteModal('E-commerce Platform Redesign')">Delete</button>
            </div>
          </div>
        </div>

        <div class="project-card color-yellow">
          <div class="project-card-header">
            <div>
              <div class="project-card-title">Mobile App MVP</div>
              <div class="project-card-client">📍 TechStart Inc.</div>
            </div>
            <span class="badge badge-review"><span class="badge-dot"></span>Review</span>
          </div>
          <div class="project-card-meta">
            <div class="meta-item">📅 Due Apr 10</div>
            <div class="meta-item">💰 $18,500</div>
            <div class="meta-item">🟡 Medium</div>
          </div>
          <div style="margin-bottom:10px">
            <div style="display:flex;justify-content:space-between;margin-bottom:5px"><span class="text-xs text-faint">Progress</span><span class="text-xs font-bold">45%</span></div>
            <div class="progress-bar"><div class="progress-fill yellow" style="width:45%"></div></div>
          </div>
          <div class="project-card-footer">
            <div class="avatar-group">
              <div class="avatar avatar-fl">MT</div>
              <div class="avatar avatar-fl" style="background:linear-gradient(135deg,#6c63ff,#9f8fff)">CW</div>
            </div>
            <div style="display:flex;gap:6px">
              <button class="btn btn-secondary btn-sm" onclick="event.stopPropagation()">Edit</button>
              <button class="btn btn-danger btn-sm" onclick="event.stopPropagation();openDeleteModal('Mobile App MVP')">Delete</button>
            </div>
          </div>
        </div>

        <div class="project-card color-green">
          <div class="project-card-header">
            <div>
              <div class="project-card-title">Data Analytics Dashboard</div>
              <div class="project-card-client">📍 DataFlow Ltd.</div>
            </div>
            <span class="badge badge-active"><span class="badge-dot"></span>Active</span>
          </div>
          <div class="project-card-meta">
            <div class="meta-item">📅 Due Mar 20</div>
            <div class="meta-item">💰 $9,800</div>
            <div class="meta-item">🔴 Critical</div>
          </div>
          <div style="margin-bottom:10px">
            <div style="display:flex;justify-content:space-between;margin-bottom:5px"><span class="text-xs text-faint">Progress</span><span class="text-xs font-bold">92%</span></div>
            <div class="progress-bar"><div class="progress-fill green" style="width:92%"></div></div>
          </div>
          <div class="project-card-footer">
            <div class="avatar-group">
              <div class="avatar avatar-fl">JL</div>
            </div>
            <div style="display:flex;gap:6px">
              <button class="btn btn-secondary btn-sm" onclick="event.stopPropagation()">Edit</button>
              <button class="btn btn-danger btn-sm" onclick="event.stopPropagation();openDeleteModal('Data Analytics Dashboard')">Delete</button>
            </div>
          </div>
        </div>

        <div class="project-card color-red">
          <div class="project-card-header">
            <div>
              <div class="project-card-title">Brand Identity Package</div>
              <div class="project-card-client">📍 Brandify Agency</div>
            </div>
            <span class="badge badge-cancelled"><span class="badge-dot"></span>Delayed</span>
          </div>
          <div class="project-card-meta">
            <div class="meta-item">📅 Due Mar 22</div>
            <div class="meta-item">💰 $6,200</div>
            <div class="meta-item">🟡 Medium</div>
          </div>
          <div style="margin-bottom:10px">
            <div style="display:flex;justify-content:space-between;margin-bottom:5px"><span class="text-xs text-faint">Progress</span><span class="text-xs font-bold">30%</span></div>
            <div class="progress-bar"><div class="progress-fill red" style="width:30%"></div></div>
          </div>
          <div class="project-card-footer">
            <div class="avatar-group">
              <div class="avatar avatar-fl">AT</div>
            </div>
            <div style="display:flex;gap:6px">
              <button class="btn btn-secondary btn-sm" onclick="event.stopPropagation()">Edit</button>
              <button class="btn btn-danger btn-sm" onclick="event.stopPropagation();openDeleteModal('Brand Identity Package')">Delete</button>
            </div>
          </div>
        </div>

        <div class="project-card color-purple">
          <div class="project-card-header">
            <div>
              <div class="project-card-title">SEO Optimization Campaign</div>
              <div class="project-card-client">📍 GrowthHQ</div>
            </div>
            <span class="badge badge-active"><span class="badge-dot"></span>Active</span>
          </div>
          <div class="project-card-meta">
            <div class="meta-item">📅 Due Apr 15</div>
            <div class="meta-item">💰 $5,500</div>
            <div class="meta-item">🟢 Low</div>
          </div>
          <div style="margin-bottom:10px">
            <div style="display:flex;justify-content:space-between;margin-bottom:5px"><span class="text-xs text-faint">Progress</span><span class="text-xs font-bold">55%</span></div>
            <div class="progress-bar"><div class="progress-fill" style="width:55%"></div></div>
          </div>
          <div class="project-card-footer">
            <div class="avatar-group">
              <div class="avatar avatar-fl">PS</div>
            </div>
            <div style="display:flex;gap:6px">
              <button class="btn btn-secondary btn-sm" onclick="event.stopPropagation()">Edit</button>
              <button class="btn btn-danger btn-sm" onclick="event.stopPropagation();openDeleteModal('SEO Optimization Campaign')">Delete</button>
            </div>
          </div>
        </div>

        <div class="project-card color-green">
          <div class="project-card-header">
            <div>
              <div class="project-card-title">API Integration Suite</div>
              <div class="project-card-client">📍 CloudOps Ltd.</div>
            </div>
            <span class="badge badge-completed"><span class="badge-dot"></span>Completed</span>
          </div>
          <div class="project-card-meta">
            <div class="meta-item">📅 Finished Mar 10</div>
            <div class="meta-item">💰 $12,000</div>
            <div class="meta-item">🟡 Medium</div>
          </div>
          <div style="margin-bottom:10px">
            <div style="display:flex;justify-content:space-between;margin-bottom:5px"><span class="text-xs text-faint">Progress</span><span class="text-xs font-bold">100%</span></div>
            <div class="progress-bar"><div class="progress-fill green" style="width:100%"></div></div>
          </div>
          <div class="project-card-footer">
            <div class="avatar-group">
              <div class="avatar avatar-fl">CW</div>
              <div class="avatar avatar-fl" style="background:linear-gradient(135deg,#6c63ff,#9f8fff)">AT</div>
            </div>
            <div style="display:flex;gap:6px">
              <button class="btn btn-secondary btn-sm" onclick="event.stopPropagation()">View</button>
            </div>
          </div>
        </div>
      </div>

      <!-- List View -->
      <div id="listView">
        <div class="table-container">
          <table>
            <thead>
              <tr>
                <th>Project</th>
                <th>Client</th>
                <th>Manager</th>
                <th>Freelancers</th>
                <th>Progress</th>
                <th>Due Date</th>
                <th>Budget</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr onclick="openModal('projectDetailModal')" style="cursor:pointer">
                <td class="cell-primary">E-commerce Platform Redesign</td>
                <td>Acme Corp</td>
                <td>Sam Clarke</td>
                <td><div class="avatar-group"><div class="avatar avatar-fl">JL</div><div class="avatar avatar-pm" style="background:linear-gradient(135deg,#6c63ff,#9f8fff)">AT</div></div></td>
                <td><div class="progress-bar" style="width:100px;display:inline-block"><div class="progress-fill" style="width:78%"></div></div> <span class="text-xs text-faint" style="margin-left:5px">78%</span></td>
                <td>Mar 28, 2025</td>
                <td>$24,000</td>
                <td><span class="badge badge-active"><span class="badge-dot"></span>Active</span></td>
                <td><div style="display:flex;gap:6px"><button class="btn btn-secondary btn-sm">Edit</button><button class="btn btn-danger btn-sm" onclick="event.stopPropagation();openDeleteModal('E-commerce Platform Redesign')">Delete</button></div></td>
              </tr>
              <tr>
                <td class="cell-primary">Mobile App MVP</td>
                <td>TechStart Inc.</td>
                <td>Taylor Ru</td>
                <td><div class="avatar-group"><div class="avatar avatar-fl">MT</div></div></td>
                <td><div class="progress-bar" style="width:100px;display:inline-block"><div class="progress-fill yellow" style="width:45%"></div></div> <span class="text-xs text-faint" style="margin-left:5px">45%</span></td>
                <td>Apr 10, 2025</td>
                <td>$18,500</td>
                <td><span class="badge badge-review"><span class="badge-dot"></span>Review</span></td>
                <td><div style="display:flex;gap:6px"><button class="btn btn-secondary btn-sm">Edit</button><button class="btn btn-danger btn-sm" onclick="event.stopPropagation();openDeleteModal('Mobile App MVP')">Delete</button></div></td>
              </tr>
              <tr>
                <td class="cell-primary">Data Analytics Dashboard</td>
                <td>DataFlow Ltd.</td>
                <td>Sam Clarke</td>
                <td><div class="avatar-group"><div class="avatar avatar-fl">JL</div></div></td>
                <td><div class="progress-bar" style="width:100px;display:inline-block"><div class="progress-fill green" style="width:92%"></div></div> <span class="text-xs text-faint" style="margin-left:5px">92%</span></td>
                <td>Mar 20, 2025</td>
                <td>$9,800</td>
                <td><span class="badge badge-active"><span class="badge-dot"></span>Active</span></td>
                <td><div style="display:flex;gap:6px"><button class="btn btn-secondary btn-sm">Edit</button><button class="btn btn-danger btn-sm" onclick="event.stopPropagation();openDeleteModal('Data Analytics Dashboard')">Delete</button></div></td>
              </tr>
              <tr>
                <td class="cell-primary">Brand Identity Package</td>
                <td>Brandify Agency</td>
                <td>Sam Clarke</td>
                <td><div class="avatar-group"><div class="avatar avatar-fl">AT</div></div></td>
                <td><div class="progress-bar" style="width:100px;display:inline-block"><div class="progress-fill red" style="width:30%"></div></div> <span class="text-xs text-faint" style="margin-left:5px">30%</span></td>
                <td>Mar 22, 2025</td>
                <td>$6,200</td>
                <td><span class="badge badge-cancelled"><span class="badge-dot"></span>Delayed</span></td>
                <td><div style="display:flex;gap:6px"><button class="btn btn-secondary btn-sm">Edit</button><button class="btn btn-danger btn-sm" onclick="event.stopPropagation();openDeleteModal('Brand Identity Package')">Delete</button></div></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Kanban View -->
      <div id="kanbanView">
        <div class="kanban">
          <div class="kanban-col">
            <div class="kanban-col-header">
              <span class="kanban-col-title">Draft</span>
              <span class="kanban-count">2</span>
            </div>
            <div class="kanban-card">
              <div class="kanban-card-title">Content Strategy Q2</div>
              <div class="kanban-card-meta">
                <span class="text-xs text-faint">Due Apr 30</span>
                <span class="badge badge-draft" style="font-size:0.6rem">Draft</span>
              </div>
            </div>
            <div class="kanban-card">
              <div class="kanban-card-title">Rebranding Initiative</div>
              <div class="kanban-card-meta">
                <span class="text-xs text-faint">TBD</span>
                <span class="badge badge-draft" style="font-size:0.6rem">Draft</span>
              </div>
            </div>
          </div>
          <div class="kanban-col">
            <div class="kanban-col-header">
              <span class="kanban-col-title">Active</span>
              <span class="kanban-count">18</span>
            </div>
            <div class="kanban-card" onclick="openModal('projectDetailModal')">
              <div class="kanban-card-title">E-commerce Platform Redesign</div>
              <div style="margin:6px 0"><div class="progress-bar"><div class="progress-fill" style="width:78%"></div></div></div>
              <div class="kanban-card-meta">
                <span class="text-xs text-faint">Mar 28</span>
                <div class="avatar-group"><div class="avatar avatar-fl">JL</div><div class="avatar avatar-pm" style="background:linear-gradient(135deg,#6c63ff,#9f8fff)">AT</div></div>
              </div>
            </div>
            <div class="kanban-card">
              <div class="kanban-card-title">Data Analytics Dashboard</div>
              <div style="margin:6px 0"><div class="progress-bar"><div class="progress-fill green" style="width:92%"></div></div></div>
              <div class="kanban-card-meta">
                <span class="text-xs text-faint">Mar 20</span>
                <div class="avatar-group"><div class="avatar avatar-fl">JL</div></div>
              </div>
            </div>
            <div class="kanban-card">
              <div class="kanban-card-title">SEO Campaign</div>
              <div style="margin:6px 0"><div class="progress-bar"><div class="progress-fill" style="width:55%"></div></div></div>
              <div class="kanban-card-meta">
                <span class="text-xs text-faint">Apr 15</span>
                <div class="avatar-group"><div class="avatar avatar-fl">PS</div></div>
              </div>
            </div>
          </div>
          <div class="kanban-col">
            <div class="kanban-col-header">
              <span class="kanban-col-title" style="color:var(--warning)">Review</span>
              <span class="kanban-count">3</span>
            </div>
            <div class="kanban-card">
              <div class="kanban-card-title">Mobile App MVP</div>
              <div style="margin:6px 0"><div class="progress-bar"><div class="progress-fill yellow" style="width:45%"></div></div></div>
              <div class="kanban-card-meta">
                <span class="text-xs text-faint">Apr 10</span>
                <div class="avatar-group"><div class="avatar avatar-fl">MT</div></div>
              </div>
            </div>
            <div class="kanban-card">
              <div class="kanban-card-title">Brand Identity Package</div>
              <div style="margin:6px 0"><div class="progress-bar"><div class="progress-fill red" style="width:30%"></div></div></div>
              <div class="kanban-card-meta">
                <span class="text-xs text-faint" style="color:var(--danger)">Delayed!</span>
                <div class="avatar-group"><div class="avatar avatar-fl">AT</div></div>
              </div>
            </div>
          </div>
          <div class="kanban-col">
            <div class="kanban-col-header">
              <span class="kanban-col-title" style="color:var(--success)">Completed</span>
              <span class="kanban-count">2</span>
            </div>
            <div class="kanban-card">
              <div class="kanban-card-title">API Integration Suite</div>
              <div style="margin:6px 0"><div class="progress-bar"><div class="progress-fill green" style="width:100%"></div></div></div>
              <div class="kanban-card-meta">
                <span class="text-xs text-faint">Finished Mar 10</span>
                <div class="avatar-group"><div class="avatar avatar-fl">CW</div></div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- Toast Container -->
<div class="toast-container" id="toastContainer"></div>

<script src="nav.js"></script>
<script>
  renderNav('projects', 'admin');

  function switchView(view, btn) {
    document.querySelectorAll('.view-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('listView').style.display = 'none';
    document.getElementById('gridView').style.display = 'none';
    document.getElementById('kanbanView').style.display = 'none';
    if (view === 'list') document.getElementById('listView').style.display = 'block';
    else if (view === 'grid') document.getElementById('gridView').style.display = 'grid';
    else document.getElementById('kanbanView').style.display = 'block';
  }

  function openModal(id) { document.getElementById(id).style.display = 'flex'; }
  function closeModal(id) { document.getElementById(id).style.display = 'none'; }

  function openDeleteModal(name) {
    document.getElementById('deleteProjectName').textContent = name;
    openModal('deleteModal');
  }

  function showToast(msg, type = 'success') {
    const tc = document.getElementById('toastContainer');
    const t = document.createElement('div');
    t.className = `toast ${type}`;
    t.innerHTML = `<span>${type === 'success' ? '✅' : type === 'danger' ? '🗑️' : 'ℹ️'}</span> ${msg}`;
    tc.appendChild(t);
    setTimeout(() => t.remove(), 3500);
  }

  document.querySelectorAll('.modal-overlay').forEach(o => {
    o.addEventListener('click', e => { if (e.target === o) o.style.display = 'none'; });
  });

  document.querySelectorAll('.filter-chip').forEach(chip => {
    chip.addEventListener('click', function() {
      document.querySelectorAll('.filter-chip').forEach(c => c.classList.remove('active'));
      this.classList.add('active');
    });
  });
</script>
</body>
</html>
