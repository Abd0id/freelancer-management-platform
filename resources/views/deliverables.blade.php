<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Deliverables – FreelanceHub</title>
  <link rel="stylesheet" href="styles.css" />
  <style>
    .deliverable-row-detail {
      background: var(--surface-2);
      padding: 16px 20px;
      border-top: 1px solid var(--border);
      display: none;
    }
    .deliverable-row-detail.open { display: block; }

    .file-attachment {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      padding: 7px 12px;
      background: var(--surface-3);
      border: 1px solid var(--border);
      border-radius: var(--radius-sm);
      font-size: 0.78rem;
      color: var(--text-2);
      cursor: pointer;
      transition: all 0.2s;
      text-decoration: none;
    }
    .file-attachment:hover { border-color: var(--accent); color: var(--accent); }
  </style>
</head>
<body>
<div id="nav-container"></div>

<!-- Modal: Submit Deliverable (Freelancer view) -->
<div class="modal-overlay" id="submitDeliverableModal" style="display:none">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title">Submit Deliverable</div>
      <button class="modal-close" onclick="closeModal('submitDeliverableModal')">✕</button>
    </div>
    <div class="modal-body">
      <div class="form-group">
        <label class="form-label">Project <span class="required">*</span></label>
        <select class="form-select">
          <option value="">Select your project</option>
          <option>E-commerce Platform Redesign</option>
          <option>Data Analytics Dashboard</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Deliverable Title <span class="required">*</span></label>
        <input type="text" class="form-input" placeholder="e.g. Homepage Design – Final Version" />
      </div>
      <div class="form-group">
        <label class="form-label">Description</label>
        <textarea class="form-textarea" placeholder="Describe what you've completed and any important notes for the reviewer..."></textarea>
      </div>
      <div class="form-group">
        <label class="form-label">Milestone / Version</label>
        <input type="text" class="form-input" placeholder="e.g. v1.0, Phase 2, Milestone 3" />
      </div>
      <div class="form-group">
        <label class="form-label">File Attachments</label>
        <div style="border:2px dashed var(--border);border-radius:var(--radius-sm);padding:24px;text-align:center;cursor:pointer;transition:border-color 0.2s" onmouseover="this.style.borderColor='var(--accent)'" onmouseout="this.style.borderColor='var(--border)'">
          <div style="font-size:2rem;margin-bottom:8px">📁</div>
          <div style="font-size:0.85rem;color:var(--text-2)">Drag & drop files here, or <span style="color:var(--accent);cursor:pointer">browse</span></div>
          <div style="font-size:0.72rem;color:var(--text-3);margin-top:4px">PDF, ZIP, PNG, Figma links – Max 50MB</div>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">External Link (optional)</label>
        <input type="url" class="form-input" placeholder="https://figma.com/file/..." />
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeModal('submitDeliverableModal')">Cancel</button>
      <button class="btn btn-primary" onclick="showToast('Deliverable submitted for review!','success');closeModal('submitDeliverableModal')">Submit Deliverable</button>
    </div>
  </div>
</div>

<!-- Modal: Review & Approve -->
<div class="modal-overlay" id="reviewModal" style="display:none">
  <div class="modal modal-lg">
    <div class="modal-header">
      <div>
        <div class="modal-title">Review Deliverable</div>
        <div style="font-size:0.75rem;color:var(--text-3);margin-top:3px">Submitted Mar 15, 2025 · Jordan Lee</div>
      </div>
      <button class="modal-close" onclick="closeModal('reviewModal')">✕</button>
    </div>
    <div class="modal-body">
      <div class="card" style="margin-bottom:16px;background:var(--surface-2)">
        <div class="card-title" style="margin-bottom:8px">Homepage & Product Pages – Final Designs</div>
        <p class="text-sm text-muted" style="line-height:1.6;margin-bottom:14px">Completed all homepage sections including hero, features, pricing, and FAQ. Product pages include 6 variants with mobile-responsive layouts. All components are added to the design system.</p>
        <div style="display:flex;flex-wrap:wrap;gap:8px">
          <a class="file-attachment">📄 homepage-designs-v3.fig</a>
          <a class="file-attachment">🖼️ mockups-export.zip</a>
          <a class="file-attachment">🔗 Figma Prototype Link</a>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Review Decision <span class="required">*</span></label>
        <div class="radio-group" style="flex-direction:row;gap:16px">
          <label class="radio-item"><input type="radio" name="decision" value="approve" checked /> <span style="color:var(--success)">✅ Approve</span></label>
          <label class="radio-item"><input type="radio" name="decision" value="revision" /> <span style="color:var(--warning)">🔄 Request Revision</span></label>
          <label class="radio-item"><input type="radio" name="decision" value="reject" /> <span style="color:var(--danger)">❌ Reject</span></label>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Feedback / Comments</label>
        <textarea class="form-textarea" placeholder="Provide feedback for the freelancer...">Great work! The designs align perfectly with our brand guidelines. Approve for final delivery.</textarea>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeModal('reviewModal')">Cancel</button>
      <button class="btn btn-primary" onclick="showToast('Deliverable approved!','success');closeModal('reviewModal')">Submit Review</button>
    </div>
  </div>
</div>

<div class="layout">
  <div class="main">
    <header class="topbar">
      <div class="topbar-left">
        <div>
          <div class="page-title">Deliverables</div>
          <div class="breadcrumb">Track submissions and approvals</div>
        </div>
      </div>
      <div class="topbar-right">
        <div class="search-bar">
          <span class="search-icon">🔍</span>
          <input type="text" placeholder="Search deliverables..." />
        </div>
        <button class="btn btn-primary" onclick="openModal('submitDeliverableModal')">+ Submit Deliverable</button>
      </div>
    </header>

    <div class="page-content">

      <!-- Stats -->
      <div class="stats-grid animate-in" style="grid-template-columns:repeat(4,1fr)">
        <div class="stat-card yellow">
          <div class="stat-icon">⏳</div>
          <div class="stat-label">Awaiting Review</div>
          <div class="stat-value">5</div>
          <div class="stat-change">3 submitted today</div>
        </div>
        <div class="stat-card green">
          <div class="stat-icon">✅</div>
          <div class="stat-label">Approved</div>
          <div class="stat-value">28</div>
          <div class="stat-change">This month</div>
        </div>
        <div class="stat-card purple">
          <div class="stat-icon">🔄</div>
          <div class="stat-label">Needs Revision</div>
          <div class="stat-value">4</div>
          <div class="stat-change">Across 3 projects</div>
        </div>
        <div class="stat-card red">
          <div class="stat-icon">❌</div>
          <div class="stat-label">Rejected</div>
          <div class="stat-value">1</div>
          <div class="stat-change">This month</div>
        </div>
      </div>

      <!-- Filters -->
      <div class="filters-bar animate-in animate-in-delay-1">
        <span class="filter-chip active">All (38)</span>
        <span class="filter-chip">Pending Review (5)</span>
        <span class="filter-chip">Approved (28)</span>
        <span class="filter-chip">Needs Revision (4)</span>
        <span class="filter-chip">Rejected (1)</span>
        <div style="margin-left:auto;display:flex;gap:8px">
          <select class="filter-select">
            <option>All Projects</option>
            <option>E-commerce Redesign</option>
            <option>Mobile App MVP</option>
            <option>Analytics Dashboard</option>
          </select>
          <select class="filter-select">
            <option>All Freelancers</option>
            <option>Jordan Lee</option>
            <option>Alex Turner</option>
          </select>
        </div>
      </div>

      <!-- Deliverables Table -->
      <div class="table-container animate-in animate-in-delay-2">
        <table>
          <thead>
            <tr>
              <th></th>
              <th>Deliverable</th>
              <th>Freelancer</th>
              <th>Project</th>
              <th>Milestone</th>
              <th>Submitted</th>
              <th>Files</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <!-- Pending review rows -->
            <tr id="row-1">
              <td>
                <button onclick="toggleDetail('detail-1')" style="background:none;border:none;cursor:pointer;color:var(--text-3);font-size:0.9rem;padding:4px">▶</button>
              </td>
              <td class="cell-primary">Homepage & Product Pages – Final</td>
              <td>
                <div style="display:flex;align-items:center;gap:7px">
                  <div class="avatar avatar-fl" style="width:24px;height:24px;font-size:0.6rem">JL</div>
                  Jordan Lee
                </div>
              </td>
              <td>E-commerce Redesign</td>
              <td>Phase 2</td>
              <td>Mar 15, 2025</td>
              <td><span style="font-size:0.78rem;color:var(--text-2)">📄 2 files</span></td>
              <td><span class="badge badge-pending"><span class="badge-dot"></span>Pending Review</span></td>
              <td>
                <div style="display:flex;gap:6px">
                  <button class="btn btn-success btn-sm" onclick="openModal('reviewModal')">Review</button>
                </div>
              </td>
            </tr>
            <tr>
              <td colspan="9" style="padding:0">
                <div class="deliverable-row-detail" id="detail-1">
                  <p class="text-sm text-muted" style="line-height:1.6;margin-bottom:10px">Completed all homepage sections including hero, features, pricing, and FAQ. Product pages include 6 variants with mobile-responsive layouts.</p>
                  <div style="display:flex;gap:8px">
                    <a class="file-attachment">📄 homepage-designs-v3.fig</a>
                    <a class="file-attachment">🖼️ mockups-export.zip</a>
                    <a class="file-attachment">🔗 Figma Prototype</a>
                  </div>
                </div>
              </td>
            </tr>

            <tr>
              <td><button onclick="toggleDetail('detail-2')" style="background:none;border:none;cursor:pointer;color:var(--text-3);font-size:0.9rem;padding:4px">▶</button></td>
              <td class="cell-primary">API Endpoints Documentation</td>
              <td>
                <div style="display:flex;align-items:center;gap:7px">
                  <div class="avatar" style="width:24px;height:24px;font-size:0.6rem;background:linear-gradient(135deg,#6c63ff,#9f8fff)">AT</div>
                  Alex Turner
                </div>
              </td>
              <td>Mobile App MVP</td>
              <td>Sprint 3</td>
              <td>Mar 17, 2025</td>
              <td><span style="font-size:0.78rem;color:var(--text-2)">📄 1 file</span></td>
              <td><span class="badge badge-pending"><span class="badge-dot"></span>Pending Review</span></td>
              <td>
                <button class="btn btn-success btn-sm" onclick="openModal('reviewModal')">Review</button>
              </td>
            </tr>
            <tr>
              <td colspan="9" style="padding:0">
                <div class="deliverable-row-detail" id="detail-2">
                  <p class="text-sm text-muted" style="line-height:1.6;margin-bottom:10px">Complete API documentation for all 42 endpoints with request/response examples, authentication guide, and error codes reference.</p>
                  <div style="display:flex;gap:8px">
                    <a class="file-attachment">📄 api-docs-v2.pdf</a>
                  </div>
                </div>
              </td>
            </tr>

            <tr>
              <td><button onclick="toggleDetail('detail-3')" style="background:none;border:none;cursor:pointer;color:var(--text-3);font-size:0.9rem;padding:4px">▶</button></td>
              <td class="cell-primary">Brand Colors & Typography Guide</td>
              <td>
                <div style="display:flex;align-items:center;gap:7px">
                  <div class="avatar avatar-fl" style="width:24px;height:24px;font-size:0.6rem">JL</div>
                  Jordan Lee
                </div>
              </td>
              <td>Brand Identity Package</td>
              <td>Phase 1</td>
              <td>Mar 14, 2025</td>
              <td><span style="font-size:0.78rem;color:var(--text-2)">📄 3 files</span></td>
              <td><span class="badge badge-review"><span class="badge-dot"></span>Needs Revision</span></td>
              <td>
                <button class="btn btn-secondary btn-sm" onclick="openModal('reviewModal')">Re-review</button>
              </td>
            </tr>
            <tr>
              <td colspan="9" style="padding:0">
                <div class="deliverable-row-detail" id="detail-3">
                  <p class="text-sm text-muted" style="line-height:1.6;margin-bottom:10px">Brand style guide including primary and secondary color palettes, typography hierarchy, usage examples, and dos/don'ts.</p>
                  <div style="display:flex;gap:8px;margin-bottom:10px">
                    <a class="file-attachment">📄 brand-guide-v1.pdf</a>
                    <a class="file-attachment">🖼️ logo-variants.zip</a>
                  </div>
                  <div style="background:rgba(255,209,102,0.08);border:1px solid rgba(255,209,102,0.2);border-radius:var(--radius-sm);padding:10px 14px">
                    <div style="font-size:0.72rem;font-weight:700;color:var(--warning);margin-bottom:4px">REVISION REQUESTED</div>
                    <p class="text-sm text-muted">Please adjust the secondary color palette to ensure better contrast ratios (WCAG AA compliance). Also, add dark mode variants for the primary colors.</p>
                  </div>
                </div>
              </td>
            </tr>

            <!-- Approved rows -->
            <tr>
              <td><button onclick="toggleDetail('detail-4')" style="background:none;border:none;cursor:pointer;color:var(--text-3);font-size:0.9rem;padding:4px">▶</button></td>
              <td class="cell-primary">Database Schema & ERD</td>
              <td>
                <div style="display:flex;align-items:center;gap:7px">
                  <div class="avatar" style="width:24px;height:24px;font-size:0.6rem;background:linear-gradient(135deg,#ff6b9d,#c33)">RK</div>
                  Ravi Kumar
                </div>
              </td>
              <td>Analytics Dashboard</td>
              <td>Phase 1</td>
              <td>Mar 10, 2025</td>
              <td><span style="font-size:0.78rem;color:var(--text-2)">📄 2 files</span></td>
              <td><span class="badge badge-completed"><span class="badge-dot"></span>Approved</span></td>
              <td><button class="btn btn-secondary btn-sm" onclick="toggleDetail('detail-4')">View</button></td>
            </tr>
            <tr>
              <td colspan="9" style="padding:0">
                <div class="deliverable-row-detail" id="detail-4">
                  <p class="text-sm text-muted" style="line-height:1.6;margin-bottom:10px">Complete entity-relationship diagram and PostgreSQL schema with all tables, relationships, indexes, and sample queries.</p>
                  <div style="display:flex;gap:8px;margin-bottom:10px">
                    <a class="file-attachment">📄 db-schema.sql</a>
                    <a class="file-attachment">📊 erd-diagram.png</a>
                  </div>
                  <div style="background:rgba(0,212,170,0.08);border:1px solid rgba(0,212,170,0.2);border-radius:var(--radius-sm);padding:10px 14px">
                    <div style="font-size:0.72rem;font-weight:700;color:var(--success);margin-bottom:4px">✅ APPROVED — Mar 12, 2025</div>
                    <p class="text-sm text-muted">Excellent schema design. Well-normalized with proper indexing strategy. Approved for implementation.</p>
                  </div>
                </div>
              </td>
            </tr>

            <tr>
              <td></td>
              <td class="cell-primary">Mobile UI Kit – iOS Components</td>
              <td>
                <div style="display:flex;align-items:center;gap:7px">
                  <div class="avatar avatar-fl" style="width:24px;height:24px;font-size:0.6rem">JL</div>
                  Jordan Lee
                </div>
              </td>
              <td>Mobile App MVP</td>
              <td>Phase 1</td>
              <td>Mar 5, 2025</td>
              <td><span style="font-size:0.78rem;color:var(--text-2)">📄 1 file</span></td>
              <td><span class="badge badge-completed"><span class="badge-dot"></span>Approved</span></td>
              <td><button class="btn btn-secondary btn-sm">View</button></td>
            </tr>

            <tr>
              <td></td>
              <td class="cell-primary">Content Audit Report</td>
              <td>
                <div style="display:flex;align-items:center;gap:7px">
                  <div class="avatar" style="width:24px;height:24px;font-size:0.6rem;background:linear-gradient(135deg,#00d4aa,#00a884)">MT</div>
                  Maria Torres
                </div>
              </td>
              <td>SEO Campaign</td>
              <td>Initial</td>
              <td>Mar 3, 2025</td>
              <td><span style="font-size:0.78rem;color:var(--text-2)">📄 1 file</span></td>
              <td><span class="badge badge-cancelled"><span class="badge-dot"></span>Rejected</span></td>
              <td><button class="btn btn-secondary btn-sm">View</button></td>
            </tr>

          </tbody>
        </table>
      </div>

    </div>
  </div>
</div>

<div class="toast-container" id="toastContainer"></div>

<script src="nav.js"></script>
<script>
  renderNav('deliverables', 'admin');

  function openModal(id) { document.getElementById(id).style.display = 'flex'; }
  function closeModal(id) { document.getElementById(id).style.display = 'none'; }

  function toggleDetail(id) {
    const el = document.getElementById(id);
    el.classList.toggle('open');
  }

  function showToast(msg, type = 'success') {
    const tc = document.getElementById('toastContainer');
    const t = document.createElement('div');
    t.className = `toast ${type}`;
    t.innerHTML = `<span>${type==='success'?'✅':'ℹ️'}</span> ${msg}`;
    tc.appendChild(t);
    setTimeout(() => t.remove(), 3500);
  }

  document.querySelectorAll('.modal-overlay').forEach(o => o.addEventListener('click', e => { if(e.target===o) o.style.display='none'; }));
  document.querySelectorAll('.filter-chip').forEach(chip => chip.addEventListener('click', function() { document.querySelectorAll('.filter-chip').forEach(c => c.classList.remove('active')); this.classList.add('active'); }));
</script>
</body>
</html>
