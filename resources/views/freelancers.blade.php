<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Freelancers – FreelanceHub</title>
  <link rel="stylesheet" href="styles.css" />
  <style>
    .freelancer-card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 24px;
      cursor: pointer;
      transition: all 0.2s;
      text-align: center;
    }
    .freelancer-card:hover { border-color: var(--border-light); transform: translateY(-2px); box-shadow: var(--shadow); }

    .fl-avatar {
      width: 64px; height: 64px;
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      font-family: 'Syne', sans-serif;
      font-weight: 800;
      font-size: 1.3rem;
      margin: 0 auto 14px;
      position: relative;
    }

    .fl-online-dot {
      position: absolute;
      bottom: 2px; right: 2px;
      width: 12px; height: 12px;
      border-radius: 50%;
      background: var(--success);
      border: 2px solid var(--surface);
    }

    .fl-name { font-size: 1rem; font-weight: 700; color: var(--text); margin-bottom: 3px; }
    .fl-title { font-size: 0.78rem; color: var(--text-3); margin-bottom: 12px; }

    .fl-skills { display: flex; flex-wrap: wrap; justify-content: center; gap: 5px; margin-bottom: 16px; }
    .skill-chip {
      padding: 3px 9px;
      background: var(--surface-2);
      border: 1px solid var(--border);
      border-radius: 20px;
      font-size: 0.68rem;
      color: var(--text-2);
    }

    .fl-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin-bottom: 16px; }
    .fl-stat { background: var(--surface-2); border-radius: var(--radius-sm); padding: 10px 6px; }
    .fl-stat-val { font-family: 'Syne', sans-serif; font-weight: 700; font-size: 1rem; color: var(--text); }
    .fl-stat-lbl { font-size: 0.65rem; color: var(--text-3); margin-top: 2px; }

    .fl-rate { font-size: 0.85rem; color: var(--text-2); margin-bottom: 14px; }
    .fl-rate strong { color: var(--accent); font-family: 'Syne', sans-serif; }

    .star-rating { color: var(--warning); font-size: 0.75rem; margin-bottom: 14px; }

    .fl-card-footer { display: flex; gap: 8px; justify-content: center; }
  </style>
</head>
<body>
<div id="nav-container"></div>

<!-- Modal: Add Freelancer -->
<div class="modal-overlay" id="addFreelancerModal" style="display:none">
  <div class="modal modal-lg">
    <div class="modal-header">
      <div class="modal-title">Add New Freelancer</div>
      <button class="modal-close" onclick="closeModal('addFreelancerModal')">✕</button>
    </div>
    <div class="modal-body">
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">First Name <span class="required">*</span></label>
          <input type="text" class="form-input" placeholder="John" />
        </div>
        <div class="form-group">
          <label class="form-label">Last Name <span class="required">*</span></label>
          <input type="text" class="form-input" placeholder="Doe" />
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Email <span class="required">*</span></label>
          <input type="email" class="form-input" placeholder="john@example.com" />
        </div>
        <div class="form-group">
          <label class="form-label">Phone</label>
          <input type="tel" class="form-input" placeholder="+1 (555) 000-0000" />
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Professional Title <span class="required">*</span></label>
          <input type="text" class="form-input" placeholder="e.g. UI/UX Designer" />
        </div>
        <div class="form-group">
          <label class="form-label">Hourly Rate ($) <span class="required">*</span></label>
          <input type="number" class="form-input" placeholder="0.00" />
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Specialization</label>
          <select class="form-select">
            <option>Design</option>
            <option>Development</option>
            <option>Content Writing</option>
            <option>Marketing</option>
            <option>QA Testing</option>
            <option>DevOps</option>
            <option>Data Science</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Status</label>
          <select class="form-select">
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Skills (comma-separated)</label>
        <input type="text" class="form-input" placeholder="Figma, Sketch, React, CSS..." />
      </div>
      <div class="form-group">
        <label class="form-label">Bio</label>
        <textarea class="form-textarea" placeholder="Brief description of experience and expertise..."></textarea>
      </div>
      <div class="form-group">
        <label class="form-label">Portfolio URL</label>
        <input type="url" class="form-input" placeholder="https://portfolio.com" />
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeModal('addFreelancerModal')">Cancel</button>
      <button class="btn btn-primary" onclick="showToast('Freelancer added successfully!','success');closeModal('addFreelancerModal')">Add Freelancer</button>
    </div>
  </div>
</div>

<!-- Modal: Freelancer Profile -->
<div class="modal-overlay" id="freelancerProfileModal" style="display:none">
  <div class="modal modal-lg">
    <div class="modal-header">
      <div style="display:flex;align-items:center;gap:14px">
        <div class="fl-avatar" style="width:48px;height:48px;font-size:1rem;margin:0;background:linear-gradient(135deg,#ff6b6b,#ff4444)">JL</div>
        <div>
          <div class="modal-title">Jordan Lee</div>
          <div style="font-size:0.78rem;color:var(--text-3)">UI/UX Designer · Active</div>
        </div>
      </div>
      <div style="display:flex;gap:8px">
        <button class="btn btn-secondary btn-sm">Edit</button>
        <button class="modal-close" onclick="closeModal('freelancerProfileModal')">✕</button>
      </div>
    </div>
    <div class="modal-body">
      <div class="tabs">
        <button class="tab active">Profile</button>
        <button class="tab">Projects (4)</button>
        <button class="tab">Payments</button>
        <button class="tab">Deliverables</button>
      </div>
      <div class="grid-2">
        <div>
          <div class="info-row"><div class="info-label">Email</div><div class="info-value">jordan.lee@email.com</div></div>
          <div class="info-row"><div class="info-label">Phone</div><div class="info-value">+1 (555) 234-5678</div></div>
          <div class="info-row"><div class="info-label">Hourly Rate</div><div class="info-value" style="color:var(--accent);font-weight:700">$85/hr</div></div>
          <div class="info-row"><div class="info-label">Specialization</div><div class="info-value">UI/UX Design</div></div>
          <div class="info-row"><div class="info-label">Status</div><div class="info-value"><span class="badge badge-active"><span class="badge-dot"></span>Active</span></div></div>
          <div class="info-row"><div class="info-label">Member since</div><div class="info-value">January 2024</div></div>
          <div class="info-row"><div class="info-label">Rating</div><div class="info-value"><span style="color:var(--warning)">★★★★★</span> 4.9/5</div></div>
        </div>
        <div>
          <div class="fl-stats" style="margin-bottom:16px">
            <div class="fl-stat">
              <div class="fl-stat-val">12</div>
              <div class="fl-stat-lbl">Projects done</div>
            </div>
            <div class="fl-stat">
              <div class="fl-stat-val">$48K</div>
              <div class="fl-stat-lbl">Earned total</div>
            </div>
            <div class="fl-stat">
              <div class="fl-stat-val">98%</div>
              <div class="fl-stat-lbl">On-time rate</div>
            </div>
          </div>
          <div style="margin-bottom:14px">
            <div class="text-xs text-faint" style="margin-bottom:8px;text-transform:uppercase;letter-spacing:0.06em;font-weight:600">Skills</div>
            <div class="fl-skills" style="justify-content:flex-start">
              <span class="skill-chip">Figma</span>
              <span class="skill-chip">Sketch</span>
              <span class="skill-chip">Prototyping</span>
              <span class="skill-chip">User Research</span>
              <span class="skill-chip">Design Systems</span>
              <span class="skill-chip">Framer</span>
            </div>
          </div>
          <div>
            <div class="text-xs text-faint" style="margin-bottom:8px;text-transform:uppercase;letter-spacing:0.06em;font-weight:600">Bio</div>
            <p class="text-sm text-muted" style="line-height:1.6">Senior UI/UX Designer with 6+ years of experience creating intuitive digital products for tech startups and enterprise clients. Specialized in design systems and complex information architecture.</p>
          </div>
        </div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-danger btn-sm">Deactivate</button>
      <button class="btn btn-secondary" onclick="closeModal('freelancerProfileModal')">Close</button>
      <button class="btn btn-primary" onclick="location.href='projects.html'">Assign to Project</button>
    </div>
  </div>
</div>

<div class="layout">
  <div class="main">
    <header class="topbar">
      <div class="topbar-left">
        <div>
          <div class="page-title">Freelancers</div>
          <div class="breadcrumb">38 active · 6 inactive</div>
        </div>
      </div>
      <div class="topbar-right">
        <div class="search-bar">
          <span class="search-icon">🔍</span>
          <input type="text" placeholder="Search by name, skill..." />
        </div>
        <button class="btn btn-primary" onclick="openModal('addFreelancerModal')">+ Add Freelancer</button>
      </div>
    </header>

    <div class="page-content">
      <div class="filters-bar animate-in">
        <span class="filter-chip active">All (44)</span>
        <span class="filter-chip">Active (38)</span>
        <span class="filter-chip">Inactive (6)</span>
        <div style="margin-left:auto;display:flex;gap:8px">
          <select class="filter-select">
            <option>All Specializations</option>
            <option>Design</option>
            <option>Development</option>
            <option>Content Writing</option>
            <option>Marketing</option>
            <option>QA Testing</option>
          </select>
          <select class="filter-select">
            <option>Sort: Name A–Z</option>
            <option>Sort: Rating</option>
            <option>Sort: Rate ↑</option>
            <option>Sort: Rate ↓</option>
            <option>Sort: Projects</option>
          </select>
        </div>
      </div>

      <div class="grid-auto animate-in animate-in-delay-1">

        <!-- Freelancer Card 1 -->
        <div class="freelancer-card" onclick="openModal('freelancerProfileModal')">
          <div class="fl-avatar" style="background:linear-gradient(135deg,#ff6b6b,#ff4444)">
            JL
            <div class="fl-online-dot"></div>
          </div>
          <div class="fl-name">Jordan Lee</div>
          <div class="fl-title">UI/UX Designer</div>
          <div class="star-rating">★★★★★ <span style="color:var(--text-3)">4.9</span></div>
          <div class="fl-skills">
            <span class="skill-chip">Figma</span>
            <span class="skill-chip">Sketch</span>
            <span class="skill-chip">Framer</span>
            <span class="skill-chip">+3</span>
          </div>
          <div class="fl-stats">
            <div class="fl-stat"><div class="fl-stat-val">12</div><div class="fl-stat-lbl">Projects</div></div>
            <div class="fl-stat"><div class="fl-stat-val">$48K</div><div class="fl-stat-lbl">Earned</div></div>
            <div class="fl-stat"><div class="fl-stat-val">98%</div><div class="fl-stat-lbl">On-time</div></div>
          </div>
          <div class="fl-rate"><strong>$85</strong>/hr</div>
          <span class="badge badge-active"><span class="badge-dot"></span>Active</span>
          <div class="fl-card-footer" style="margin-top:14px">
            <button class="btn btn-secondary btn-sm" style="flex:1" onclick="event.stopPropagation()">Edit</button>
            <button class="btn btn-primary btn-sm" style="flex:1" onclick="event.stopPropagation()">Assign</button>
          </div>
        </div>

        <!-- Freelancer Card 2 -->
        <div class="freelancer-card">
          <div class="fl-avatar" style="background:linear-gradient(135deg,#6c63ff,#9f8fff)">
            AT
            <div class="fl-online-dot"></div>
          </div>
          <div class="fl-name">Alex Turner</div>
          <div class="fl-title">Full-Stack Developer</div>
          <div class="star-rating">★★★★★ <span style="color:var(--text-3)">4.7</span></div>
          <div class="fl-skills">
            <span class="skill-chip">React</span>
            <span class="skill-chip">Node.js</span>
            <span class="skill-chip">PostgreSQL</span>
            <span class="skill-chip">+5</span>
          </div>
          <div class="fl-stats">
            <div class="fl-stat"><div class="fl-stat-val">9</div><div class="fl-stat-lbl">Projects</div></div>
            <div class="fl-stat"><div class="fl-stat-val">$62K</div><div class="fl-stat-lbl">Earned</div></div>
            <div class="fl-stat"><div class="fl-stat-val">95%</div><div class="fl-stat-lbl">On-time</div></div>
          </div>
          <div class="fl-rate"><strong>$110</strong>/hr</div>
          <span class="badge badge-active"><span class="badge-dot"></span>Active</span>
          <div class="fl-card-footer" style="margin-top:14px">
            <button class="btn btn-secondary btn-sm" style="flex:1">Edit</button>
            <button class="btn btn-primary btn-sm" style="flex:1">Assign</button>
          </div>
        </div>

        <!-- Freelancer Card 3 -->
        <div class="freelancer-card">
          <div class="fl-avatar" style="background:linear-gradient(135deg,#00d4aa,#00a884)">
            MT
          </div>
          <div class="fl-name">Maria Torres</div>
          <div class="fl-title">Content Strategist</div>
          <div class="star-rating">★★★★☆ <span style="color:var(--text-3)">4.5</span></div>
          <div class="fl-skills">
            <span class="skill-chip">SEO</span>
            <span class="skill-chip">Copywriting</span>
            <span class="skill-chip">Content Marketing</span>
          </div>
          <div class="fl-stats">
            <div class="fl-stat"><div class="fl-stat-val">7</div><div class="fl-stat-lbl">Projects</div></div>
            <div class="fl-stat"><div class="fl-stat-val">$22K</div><div class="fl-stat-lbl">Earned</div></div>
            <div class="fl-stat"><div class="fl-stat-val">100%</div><div class="fl-stat-lbl">On-time</div></div>
          </div>
          <div class="fl-rate"><strong>$65</strong>/hr</div>
          <span class="badge badge-active"><span class="badge-dot"></span>Active</span>
          <div class="fl-card-footer" style="margin-top:14px">
            <button class="btn btn-secondary btn-sm" style="flex:1">Edit</button>
            <button class="btn btn-primary btn-sm" style="flex:1">Assign</button>
          </div>
        </div>

        <!-- Freelancer Card 4 -->
        <div class="freelancer-card">
          <div class="fl-avatar" style="background:linear-gradient(135deg,#ffd166,#ffb833);color:#000">
            CW
            <div class="fl-online-dot"></div>
          </div>
          <div class="fl-name">Chris Wang</div>
          <div class="fl-title">Mobile Developer</div>
          <div class="star-rating">★★★★★ <span style="color:var(--text-3)">4.8</span></div>
          <div class="fl-skills">
            <span class="skill-chip">React Native</span>
            <span class="skill-chip">Swift</span>
            <span class="skill-chip">Kotlin</span>
            <span class="skill-chip">+2</span>
          </div>
          <div class="fl-stats">
            <div class="fl-stat"><div class="fl-stat-val">15</div><div class="fl-stat-lbl">Projects</div></div>
            <div class="fl-stat"><div class="fl-stat-val">$78K</div><div class="fl-stat-lbl">Earned</div></div>
            <div class="fl-stat"><div class="fl-stat-val">97%</div><div class="fl-stat-lbl">On-time</div></div>
          </div>
          <div class="fl-rate"><strong>$95</strong>/hr</div>
          <span class="badge badge-active"><span class="badge-dot"></span>Active</span>
          <div class="fl-card-footer" style="margin-top:14px">
            <button class="btn btn-secondary btn-sm" style="flex:1">Edit</button>
            <button class="btn btn-primary btn-sm" style="flex:1">Assign</button>
          </div>
        </div>

        <!-- Freelancer Card 5 – Inactive -->
        <div class="freelancer-card" style="opacity:0.7">
          <div class="fl-avatar" style="background:linear-gradient(135deg,#5a5a78,#3a3a55)">
            PS
          </div>
          <div class="fl-name">Priya Sharma</div>
          <div class="fl-title">QA Engineer</div>
          <div class="star-rating">★★★★☆ <span style="color:var(--text-3)">4.3</span></div>
          <div class="fl-skills">
            <span class="skill-chip">Selenium</span>
            <span class="skill-chip">Jest</span>
            <span class="skill-chip">Cypress</span>
          </div>
          <div class="fl-stats">
            <div class="fl-stat"><div class="fl-stat-val">5</div><div class="fl-stat-lbl">Projects</div></div>
            <div class="fl-stat"><div class="fl-stat-val">$18K</div><div class="fl-stat-lbl">Earned</div></div>
            <div class="fl-stat"><div class="fl-stat-val">90%</div><div class="fl-stat-lbl">On-time</div></div>
          </div>
          <div class="fl-rate"><strong>$70</strong>/hr</div>
          <span class="badge badge-draft"><span class="badge-dot"></span>Inactive</span>
          <div class="fl-card-footer" style="margin-top:14px">
            <button class="btn btn-secondary btn-sm" style="flex:1">Edit</button>
            <button class="btn btn-success btn-sm" style="flex:1">Activate</button>
          </div>
        </div>

        <!-- Freelancer Card 6 -->
        <div class="freelancer-card">
          <div class="fl-avatar" style="background:linear-gradient(135deg,#ff6b9d,#c33)">
            RK
            <div class="fl-online-dot"></div>
          </div>
          <div class="fl-name">Ravi Kumar</div>
          <div class="fl-title">Data Scientist</div>
          <div class="star-rating">★★★★★ <span style="color:var(--text-3)">5.0</span></div>
          <div class="fl-skills">
            <span class="skill-chip">Python</span>
            <span class="skill-chip">TensorFlow</span>
            <span class="skill-chip">SQL</span>
            <span class="skill-chip">+4</span>
          </div>
          <div class="fl-stats">
            <div class="fl-stat"><div class="fl-stat-val">6</div><div class="fl-stat-lbl">Projects</div></div>
            <div class="fl-stat"><div class="fl-stat-val">$55K</div><div class="fl-stat-lbl">Earned</div></div>
            <div class="fl-stat"><div class="fl-stat-val">100%</div><div class="fl-stat-lbl">On-time</div></div>
          </div>
          <div class="fl-rate"><strong>$120</strong>/hr</div>
          <span class="badge badge-active"><span class="badge-dot"></span>Active</span>
          <div class="fl-card-footer" style="margin-top:14px">
            <button class="btn btn-secondary btn-sm" style="flex:1">Edit</button>
            <button class="btn btn-primary btn-sm" style="flex:1">Assign</button>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>

<div class="toast-container" id="toastContainer"></div>

<script src="nav.js"></script>
<script>
  renderNav('freelancers', 'admin');
  function openModal(id) { document.getElementById(id).style.display = 'flex'; }
  function closeModal(id) { document.getElementById(id).style.display = 'none'; }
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
