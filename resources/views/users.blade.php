<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>User Management – FreelanceHub</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
<div id="nav-container"></div>

<!-- Modal: Create User -->
<div class="modal-overlay" id="createUserModal" style="display:none">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title">Create User Account</div>
      <button class="modal-close" onclick="closeModal('createUserModal')">✕</button>
    </div>
    <div class="modal-body">
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">First Name <span class="required">*</span></label>
          <input type="text" class="form-input" placeholder="First name" />
        </div>
        <div class="form-group">
          <label class="form-label">Last Name <span class="required">*</span></label>
          <input type="text" class="form-input" placeholder="Last name" />
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Email Address <span class="required">*</span></label>
        <input type="email" class="form-input" placeholder="user@company.com" />
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Role <span class="required">*</span></label>
          <select class="form-select">
            <option value="">Select role</option>
            <option value="admin">Administrator</option>
            <option value="pm">Project Manager</option>
            <option value="freelancer">Freelancer</option>
            <option value="client">Client</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Status</label>
          <select class="form-select">
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
            <option value="pending">Pending Invite</option>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Temporary Password <span class="required">*</span></label>
        <input type="text" class="form-input" value="TempPass@2025!" />
        <p class="form-hint">User will be prompted to change on first login.</p>
      </div>
      <div class="form-group">
        <div class="checkbox-item">
          <input type="checkbox" checked />
          Send welcome email with login credentials
        </div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeModal('createUserModal')">Cancel</button>
      <button class="btn btn-primary" onclick="showToast('User account created!','success');closeModal('createUserModal')">Create Account</button>
    </div>
  </div>
</div>

<!-- Modal: Edit User -->
<div class="modal-overlay" id="editUserModal" style="display:none">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title">Edit User – Sam Clarke</div>
      <button class="modal-close" onclick="closeModal('editUserModal')">✕</button>
    </div>
    <div class="modal-body">
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">First Name</label>
          <input type="text" class="form-input" value="Sam" />
        </div>
        <div class="form-group">
          <label class="form-label">Last Name</label>
          <input type="text" class="form-input" value="Clarke" />
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Email</label>
        <input type="email" class="form-input" value="sam.clarke@company.com" />
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Role</label>
          <select class="form-select">
            <option value="admin">Administrator</option>
            <option value="pm" selected>Project Manager</option>
            <option value="freelancer">Freelancer</option>
            <option value="client">Client</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Status</label>
          <select class="form-select">
            <option value="active" selected>Active</option>
            <option value="inactive">Inactive</option>
          </select>
        </div>
      </div>
      <div class="divider"></div>
      <div class="form-group">
        <label class="form-label">Permissions</label>
        <div class="checkbox-group">
          <label class="checkbox-item"><input type="checkbox" checked /> Create and edit projects</label>
          <label class="checkbox-item"><input type="checkbox" checked /> Assign freelancers</label>
          <label class="checkbox-item"><input type="checkbox" checked /> View all payments</label>
          <label class="checkbox-item"><input type="checkbox" /> Validate payments</label>
          <label class="checkbox-item"><input type="checkbox" /> Manage users</label>
        </div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeModal('editUserModal')">Cancel</button>
      <button class="btn btn-primary" onclick="showToast('User updated!','success');closeModal('editUserModal')">Save Changes</button>
    </div>
  </div>
</div>

<!-- Modal: Delete User Confirm -->
<div class="modal-overlay" id="deleteUserModal" style="display:none">
  <div class="modal" style="max-width:420px">
    <div class="modal-body">
      <div class="confirm-dialog">
        <div class="confirm-icon">⚠️</div>
        <h3 class="confirm-title">Deactivate Account?</h3>
        <p class="confirm-desc">This will revoke <strong id="deleteUserName">this user's</strong> access to the platform. Their data will be preserved but they won't be able to log in.</p>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeModal('deleteUserModal')">Cancel</button>
      <button class="btn btn-danger" onclick="showToast('User deactivated','danger');closeModal('deleteUserModal')">Deactivate User</button>
    </div>
  </div>
</div>

<div class="layout">
  <div class="main">
    <header class="topbar">
      <div class="topbar-left">
        <div>
          <div class="page-title">User Management</div>
          <div class="breadcrumb">Control system access and permissions</div>
        </div>
      </div>
      <div class="topbar-right">
        <div class="search-bar">
          <span class="search-icon">🔍</span>
          <input type="text" placeholder="Search users..." />
        </div>
        <button class="btn btn-primary" onclick="openModal('createUserModal')">+ Create User</button>
      </div>
    </header>

    <div class="page-content">

      <!-- Stats -->
      <div class="stats-grid animate-in" style="grid-template-columns:repeat(4,1fr);margin-bottom:28px">
        <div class="stat-card purple">
          <div class="stat-icon">👥</div>
          <div class="stat-label">Total Users</div>
          <div class="stat-value">52</div>
          <div class="stat-change">Across all roles</div>
        </div>
        <div class="stat-card green">
          <div class="stat-icon">✅</div>
          <div class="stat-label">Active</div>
          <div class="stat-value">46</div>
          <div class="stat-change">88% of total</div>
        </div>
        <div class="stat-card yellow">
          <div class="stat-icon">⏳</div>
          <div class="stat-label">Pending Invite</div>
          <div class="stat-value">3</div>
          <div class="stat-change">Awaiting signup</div>
        </div>
        <div class="stat-card red">
          <div class="stat-icon">🚫</div>
          <div class="stat-label">Inactive</div>
          <div class="stat-value">3</div>
          <div class="stat-change">Deactivated accounts</div>
        </div>
      </div>

      <!-- Filters + Role Tabs -->
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px" class="animate-in animate-in-delay-1">
        <div class="tabs" style="margin-bottom:0">
          <button class="tab active">All (52)</button>
          <button class="tab">Admins (2)</button>
          <button class="tab">Managers (8)</button>
          <button class="tab">Freelancers (38)</button>
          <button class="tab">Clients (4)</button>
        </div>
        <div style="display:flex;gap:8px">
          <select class="filter-select">
            <option>All Status</option>
            <option>Active</option>
            <option>Inactive</option>
            <option>Pending</option>
          </select>
          <select class="filter-select">
            <option>Sort: Name A–Z</option>
            <option>Sort: Last Login</option>
            <option>Sort: Role</option>
          </select>
        </div>
      </div>

      <!-- Users Table -->
      <div class="table-container animate-in animate-in-delay-2">
        <table>
          <thead>
            <tr>
              <th><input type="checkbox" /></th>
              <th>User</th>
              <th>Email</th>
              <th>Role</th>
              <th>Status</th>
              <th>Projects</th>
              <th>Last Login</th>
              <th>Member Since</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><input type="checkbox" /></td>
              <td>
                <div style="display:flex;align-items:center;gap:9px">
                  <div class="avatar avatar-admin">AM</div>
                  <div>
                    <div class="cell-primary">Alex Morgan</div>
                    <div class="text-xs text-faint">You</div>
                  </div>
                </div>
              </td>
              <td>alex.morgan@company.com</td>
              <td><span class="badge badge-admin">Admin</span></td>
              <td><span class="badge badge-active"><span class="badge-dot"></span>Active</span></td>
              <td>—</td>
              <td>Now</td>
              <td>Jan 2023</td>
              <td><div style="display:flex;gap:5px"><button class="btn btn-secondary btn-sm" onclick="openModal('editUserModal')">Edit</button></div></td>
            </tr>
            <tr>
              <td><input type="checkbox" /></td>
              <td>
                <div style="display:flex;align-items:center;gap:9px">
                  <div class="avatar avatar-pm">SC</div>
                  <div><div class="cell-primary">Sam Clarke</div></div>
                </div>
              </td>
              <td>sam.clarke@company.com</td>
              <td><span class="badge badge-pm">Manager</span></td>
              <td><span class="badge badge-active"><span class="badge-dot"></span>Active</span></td>
              <td>8</td>
              <td>2 hours ago</td>
              <td>Mar 2023</td>
              <td><div style="display:flex;gap:5px"><button class="btn btn-secondary btn-sm" onclick="openModal('editUserModal')">Edit</button><button class="btn btn-danger btn-sm" onclick="openDeleteModal('Sam Clarke')">Deactivate</button></div></td>
            </tr>
            <tr>
              <td><input type="checkbox" /></td>
              <td>
                <div style="display:flex;align-items:center;gap:9px">
                  <div class="avatar avatar-pm" style="background:linear-gradient(135deg,#00d4aa,#00a884)">TR</div>
                  <div><div class="cell-primary">Taylor Ru</div></div>
                </div>
              </td>
              <td>taylor.ru@company.com</td>
              <td><span class="badge badge-pm">Manager</span></td>
              <td><span class="badge badge-active"><span class="badge-dot"></span>Active</span></td>
              <td>4</td>
              <td>1 day ago</td>
              <td>Jun 2023</td>
              <td><div style="display:flex;gap:5px"><button class="btn btn-secondary btn-sm" onclick="openModal('editUserModal')">Edit</button><button class="btn btn-danger btn-sm" onclick="openDeleteModal('Taylor Ru')">Deactivate</button></div></td>
            </tr>
            <tr>
              <td><input type="checkbox" /></td>
              <td>
                <div style="display:flex;align-items:center;gap:9px">
                  <div class="avatar avatar-fl">JL</div>
                  <div><div class="cell-primary">Jordan Lee</div></div>
                </div>
              </td>
              <td>jordan.lee@email.com</td>
              <td><span class="badge badge-freelancer">Freelancer</span></td>
              <td><span class="badge badge-active"><span class="badge-dot"></span>Active</span></td>
              <td>2 active</td>
              <td>5 minutes ago</td>
              <td>Jan 2024</td>
              <td><div style="display:flex;gap:5px"><button class="btn btn-secondary btn-sm" onclick="openModal('editUserModal')">Edit</button><button class="btn btn-danger btn-sm" onclick="openDeleteModal('Jordan Lee')">Deactivate</button></div></td>
            </tr>
            <tr>
              <td><input type="checkbox" /></td>
              <td>
                <div style="display:flex;align-items:center;gap:9px">
                  <div class="avatar avatar-fl" style="background:linear-gradient(135deg,#6c63ff,#9f8fff)">AT</div>
                  <div><div class="cell-primary">Alex Turner</div></div>
                </div>
              </td>
              <td>alex.turner@email.com</td>
              <td><span class="badge badge-freelancer">Freelancer</span></td>
              <td><span class="badge badge-active"><span class="badge-dot"></span>Active</span></td>
              <td>2 active</td>
              <td>3 hours ago</td>
              <td>Apr 2024</td>
              <td><div style="display:flex;gap:5px"><button class="btn btn-secondary btn-sm" onclick="openModal('editUserModal')">Edit</button><button class="btn btn-danger btn-sm" onclick="openDeleteModal('Alex Turner')">Deactivate</button></div></td>
            </tr>
            <tr>
              <td><input type="checkbox" /></td>
              <td>
                <div style="display:flex;align-items:center;gap:9px">
                  <div class="avatar avatar-cl">OC</div>
                  <div><div class="cell-primary">Olivia Chen</div></div>
                </div>
              </td>
              <td>olivia.chen@acmecorp.com</td>
              <td><span class="badge badge-client">Client</span></td>
              <td><span class="badge badge-active"><span class="badge-dot"></span>Active</span></td>
              <td>1</td>
              <td>Yesterday</td>
              <td>Feb 2024</td>
              <td><div style="display:flex;gap:5px"><button class="btn btn-secondary btn-sm" onclick="openModal('editUserModal')">Edit</button><button class="btn btn-danger btn-sm" onclick="openDeleteModal('Olivia Chen')">Deactivate</button></div></td>
            </tr>
            <tr style="opacity:0.6">
              <td><input type="checkbox" /></td>
              <td>
                <div style="display:flex;align-items:center;gap:9px">
                  <div class="avatar" style="background:var(--surface-3)">PS</div>
                  <div><div class="cell-primary">Priya Sharma</div></div>
                </div>
              </td>
              <td>priya.sharma@email.com</td>
              <td><span class="badge badge-freelancer">Freelancer</span></td>
              <td><span class="badge badge-draft"><span class="badge-dot"></span>Inactive</span></td>
              <td>0</td>
              <td>30 days ago</td>
              <td>Sep 2024</td>
              <td><div style="display:flex;gap:5px"><button class="btn btn-secondary btn-sm" onclick="openModal('editUserModal')">Edit</button><button class="btn btn-success btn-sm">Activate</button></div></td>
            </tr>
            <tr style="opacity:0.75">
              <td><input type="checkbox" /></td>
              <td>
                <div style="display:flex;align-items:center;gap:9px">
                  <div class="avatar" style="background:linear-gradient(135deg,#6c63ff,#4444cc)">MK</div>
                  <div>
                    <div class="cell-primary">Morgan Kim</div>
                    <div class="text-xs text-faint" style="color:var(--warning)">Invite pending</div>
                  </div>
                </div>
              </td>
              <td>morgan.kim@company.com</td>
              <td><span class="badge badge-pm">Manager</span></td>
              <td><span class="badge badge-pending"><span class="badge-dot"></span>Pending</span></td>
              <td>—</td>
              <td>Never</td>
              <td>Mar 2025</td>
              <td><div style="display:flex;gap:5px"><button class="btn btn-secondary btn-sm">Resend Invite</button><button class="btn btn-danger btn-sm" onclick="openDeleteModal('Morgan Kim')">Cancel</button></div></td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Bulk Actions & Pagination -->
      <div style="display:flex;align-items:center;justify-content:space-between;margin-top:16px" class="animate-in animate-in-delay-3">
        <div style="display:flex;align-items:center;gap:10px">
          <span class="text-sm text-faint">0 selected</span>
          <button class="btn btn-secondary btn-sm" disabled>Bulk Deactivate</button>
          <button class="btn btn-secondary btn-sm" disabled>Export Selected</button>
        </div>
        <div style="display:flex;gap:4px">
          <button class="btn btn-secondary btn-sm">←</button>
          <button class="btn btn-primary btn-sm">1</button>
          <button class="btn btn-secondary btn-sm">2</button>
          <button class="btn btn-secondary btn-sm">→</button>
        </div>
      </div>

    </div>
  </div>
</div>

<div class="toast-container" id="toastContainer"></div>

<script src="nav.js"></script>
<script>
  renderNav('users', 'admin');

  function openModal(id) { document.getElementById(id).style.display = 'flex'; }
  function closeModal(id) { document.getElementById(id).style.display = 'none'; }

  function openDeleteModal(name) {
    document.getElementById('deleteUserName').textContent = name + "'s account";
    openModal('deleteUserModal');
  }

  function showToast(msg, type = 'success') {
    const tc = document.getElementById('toastContainer');
    const t = document.createElement('div');
    t.className = `toast ${type}`;
    t.innerHTML = `<span>${type==='success'?'✅':type==='danger'?'🚫':'ℹ️'}</span> ${msg}`;
    tc.appendChild(t);
    setTimeout(() => t.remove(), 3500);
  }

  document.querySelectorAll('.modal-overlay').forEach(o => o.addEventListener('click', e => { if(e.target===o) o.style.display='none'; }));

  document.querySelectorAll('.tab').forEach(tab => {
    tab.addEventListener('click', function() {
      this.closest('.tabs').querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
      this.classList.add('active');
    });
  });

  // Checkboxes bulk select
  document.querySelector('thead input[type=checkbox]').addEventListener('change', function() {
    document.querySelectorAll('tbody input[type=checkbox]').forEach(cb => cb.checked = this.checked);
  });
</script>
</body>
</html>
