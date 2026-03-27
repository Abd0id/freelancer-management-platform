<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Payments – FreelanceHub</title>
  <link rel="stylesheet" href="styles.css" />
  <style>
    .payment-summary-cards { display:grid; grid-template-columns:repeat(4,1fr); gap:16px; margin-bottom:28px; }

    .payment-amount-cell { font-family:'Syne',sans-serif; font-weight:700; font-size:1rem; }

    .validate-btn-group { display:flex; gap:6px; }

    .inline-confirm {
      background: rgba(255,107,107,0.08);
      border: 1px solid rgba(255,107,107,0.2);
      border-radius: var(--radius-sm);
      padding: 10px 14px;
      display: none;
      align-items: center;
      gap: 10px;
      margin-top: 8px;
      font-size: 0.82rem;
      color: var(--text-2);
    }
    .inline-confirm.show { display: flex; }
  </style>
</head>
<body>
<div id="nav-container"></div>

<!-- Modal: Add Payment -->
<div class="modal-overlay" id="addPaymentModal" style="display:none">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title">Add Payment</div>
      <button class="modal-close" onclick="closeModal('addPaymentModal')">✕</button>
    </div>
    <div class="modal-body">
      <div class="form-group">
        <label class="form-label">Freelancer <span class="required">*</span></label>
        <select class="form-select">
          <option value="">Select freelancer</option>
          <option>Jordan Lee</option>
          <option>Alex Turner</option>
          <option>Maria Torres</option>
          <option>Chris Wang</option>
          <option>Ravi Kumar</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Project <span class="required">*</span></label>
        <select class="form-select">
          <option value="">Select project</option>
          <option>E-commerce Platform Redesign</option>
          <option>Mobile App MVP</option>
          <option>Data Analytics Dashboard</option>
          <option>Brand Identity Package</option>
        </select>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Amount ($) <span class="required">*</span></label>
          <input type="number" class="form-input" placeholder="0.00" />
        </div>
        <div class="form-group">
          <label class="form-label">Payment Type</label>
          <select class="form-select">
            <option>Milestone</option>
            <option>Final Payment</option>
            <option>Advance</option>
            <option>Bonus</option>
          </select>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Due Date</label>
          <input type="date" class="form-input" />
        </div>
        <div class="form-group">
          <label class="form-label">Payment Method</label>
          <select class="form-select">
            <option>Bank Transfer</option>
            <option>PayPal</option>
            <option>Stripe</option>
            <option>Wise</option>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Notes</label>
        <textarea class="form-textarea" style="min-height:70px" placeholder="Milestone description or payment notes..."></textarea>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeModal('addPaymentModal')">Cancel</button>
      <button class="btn btn-primary" onclick="showToast('Payment added!','success');closeModal('addPaymentModal')">Add Payment</button>
    </div>
  </div>
</div>

<!-- Modal: Validate Payment Confirm -->
<div class="modal-overlay" id="validateModal" style="display:none">
  <div class="modal" style="max-width:420px">
    <div class="modal-body">
      <div class="confirm-dialog">
        <div class="confirm-icon">✅</div>
        <h3 class="confirm-title">Validate Payment?</h3>
        <p class="confirm-desc">You are about to validate a payment of <strong id="validateAmount">$3,200</strong> to <strong id="validateFreelancer">Jordan Lee</strong>. This action will mark the payment as paid and notify the freelancer.</p>
        <p class="confirm-desc" style="margin-top:10px;font-size:0.78rem;color:var(--text-3)">⚠️ Payment can only be validated if the linked project is marked as completed.</p>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeModal('validateModal')">Cancel</button>
      <button class="btn btn-success" onclick="confirmValidate()">✓ Validate Payment</button>
    </div>
  </div>
</div>

<!-- Modal: Payment Detail -->
<div class="modal-overlay" id="paymentDetailModal" style="display:none">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title">Payment Details</div>
      <button class="modal-close" onclick="closeModal('paymentDetailModal')">✕</button>
    </div>
    <div class="modal-body">
      <div style="text-align:center;margin-bottom:24px;padding:20px;background:var(--surface-2);border-radius:var(--radius)">
        <div style="font-size:0.75rem;color:var(--text-3);margin-bottom:6px;text-transform:uppercase;letter-spacing:0.06em">Payment Amount</div>
        <div style="font-family:'Syne',sans-serif;font-size:2.5rem;font-weight:800;color:var(--success)">$3,200.00</div>
        <span class="badge badge-paid" style="margin-top:8px"><span class="badge-dot"></span>Paid</span>
      </div>
      <div class="info-row"><div class="info-label">Payment ID</div><div class="info-value cell-mono">PAY-0048</div></div>
      <div class="info-row"><div class="info-label">Freelancer</div><div class="info-value">Jordan Lee</div></div>
      <div class="info-row"><div class="info-label">Project</div><div class="info-value">E-commerce Platform Redesign</div></div>
      <div class="info-row"><div class="info-label">Type</div><div class="info-value">Milestone Payment</div></div>
      <div class="info-row"><div class="info-label">Method</div><div class="info-value">Bank Transfer</div></div>
      <div class="info-row"><div class="info-label">Issue Date</div><div class="info-value">Mar 15, 2025</div></div>
      <div class="info-row"><div class="info-label">Paid Date</div><div class="info-value">Mar 15, 2025</div></div>
      <div class="info-row"><div class="info-label">Validated by</div><div class="info-value">Alex Morgan (Admin)</div></div>
      <div class="info-row"><div class="info-label">Notes</div><div class="info-value text-muted">Phase 1 completion – UI design delivery</div></div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeModal('paymentDetailModal')">Close</button>
      <button class="btn btn-secondary">Export PDF</button>
    </div>
  </div>
</div>

<div class="layout">
  <div class="main">
    <header class="topbar">
      <div class="topbar-left">
        <div>
          <div class="page-title">Payments</div>
          <div class="breadcrumb">Track and validate all payments</div>
        </div>
      </div>
      <div class="topbar-right">
        <div class="search-bar">
          <span class="search-icon">🔍</span>
          <input type="text" placeholder="Search payments..." />
        </div>
        <button class="btn btn-secondary">Export CSV</button>
        <button class="btn btn-primary" onclick="openModal('addPaymentModal')">+ Add Payment</button>
      </div>
    </header>

    <div class="page-content">

      <!-- Summary Cards -->
      <div class="payment-summary-cards animate-in">
        <div class="stat-card green">
          <div class="stat-icon">✅</div>
          <div class="stat-label">Total Paid (March)</div>
          <div class="stat-value">$28.4K</div>
          <div class="stat-change">14 payments processed</div>
        </div>
        <div class="stat-card yellow">
          <div class="stat-icon">⏳</div>
          <div class="stat-label">Pending Validation</div>
          <div class="stat-value">$12.6K</div>
          <div class="stat-change">3 awaiting approval</div>
        </div>
        <div class="stat-card red">
          <div class="stat-icon">⚠️</div>
          <div class="stat-label">Overdue</div>
          <div class="stat-value">$1.2K</div>
          <div class="stat-change">1 payment overdue</div>
        </div>
        <div class="stat-card purple">
          <div class="stat-icon">💰</div>
          <div class="stat-label">Total Volume (YTD)</div>
          <div class="stat-value">$94K</div>
          <div class="stat-change"><span class="up">↑ 22%</span> vs last year</div>
        </div>
      </div>

      <!-- Filters -->
      <div class="filters-bar animate-in animate-in-delay-1">
        <span class="filter-chip active">All (42)</span>
        <span class="filter-chip">Pending (3)</span>
        <span class="filter-chip">Paid (36)</span>
        <span class="filter-chip">Overdue (1)</span>
        <span class="filter-chip">Cancelled (2)</span>
        <div style="margin-left:auto;display:flex;gap:8px">
          <select class="filter-select">
            <option>All Freelancers</option>
            <option>Jordan Lee</option>
            <option>Alex Turner</option>
            <option>Maria Torres</option>
          </select>
          <select class="filter-select">
            <option>All Projects</option>
            <option>E-commerce Redesign</option>
            <option>Mobile App MVP</option>
          </select>
          <select class="filter-select">
            <option>March 2025</option>
            <option>February 2025</option>
            <option>January 2025</option>
          </select>
        </div>
      </div>

      <!-- Payments Table -->
      <div class="table-container animate-in animate-in-delay-2">
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Freelancer</th>
              <th>Project</th>
              <th>Type</th>
              <th>Amount</th>
              <th>Due Date</th>
              <th>Method</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <!-- Pending: can validate -->
            <tr>
              <td class="cell-mono">PAY-0052</td>
              <td>
                <div style="display:flex;align-items:center;gap:8px">
                  <div class="avatar avatar-fl" style="width:26px;height:26px;font-size:0.6rem">JL</div>
                  <span class="cell-primary">Jordan Lee</span>
                </div>
              </td>
              <td>E-commerce Platform Redesign</td>
              <td>Milestone</td>
              <td><span class="payment-amount-cell" style="color:var(--warning)">$4,800</span></td>
              <td>Mar 20, 2025</td>
              <td>Bank Transfer</td>
              <td><span class="badge badge-pending"><span class="badge-dot"></span>Pending</span></td>
              <td>
                <div class="validate-btn-group">
                  <button class="btn btn-success btn-sm" onclick="openValidateModal('$4,800','Jordan Lee')">✓ Validate</button>
                  <button class="btn btn-secondary btn-sm" onclick="openModal('paymentDetailModal')">View</button>
                </div>
              </td>
            </tr>
            <tr>
              <td class="cell-mono">PAY-0051</td>
              <td>
                <div style="display:flex;align-items:center;gap:8px">
                  <div class="avatar avatar-pm" style="width:26px;height:26px;font-size:0.6rem;background:linear-gradient(135deg,#6c63ff,#9f8fff)">AT</div>
                  <span class="cell-primary">Alex Turner</span>
                </div>
              </td>
              <td>Brand Identity Package</td>
              <td>Milestone</td>
              <td><span class="payment-amount-cell" style="color:var(--warning)">$5,500</span></td>
              <td>Mar 22, 2025</td>
              <td>Stripe</td>
              <td><span class="badge badge-pending"><span class="badge-dot"></span>Pending</span></td>
              <td>
                <div class="validate-btn-group">
                  <button class="btn btn-success btn-sm" onclick="openValidateModal('$5,500','Alex Turner')">✓ Validate</button>
                  <button class="btn btn-secondary btn-sm" onclick="openModal('paymentDetailModal')">View</button>
                </div>
              </td>
            </tr>
            <!-- Overdue -->
            <tr style="background:rgba(255,107,107,0.03)">
              <td class="cell-mono">PAY-0049</td>
              <td>
                <div style="display:flex;align-items:center;gap:8px">
                  <div class="avatar" style="width:26px;height:26px;font-size:0.6rem;background:linear-gradient(135deg,#00d4aa,#00a884)">MT</div>
                  <span class="cell-primary">Maria Torres</span>
                </div>
              </td>
              <td>SEO Optimization Campaign</td>
              <td>Final Payment</td>
              <td><span class="payment-amount-cell" style="color:var(--danger)">$1,200</span></td>
              <td style="color:var(--danger)">Mar 10, 2025 ⚠️</td>
              <td>PayPal</td>
              <td><span class="badge badge-cancelled"><span class="badge-dot"></span>Overdue</span></td>
              <td>
                <div class="validate-btn-group">
                  <button class="btn btn-success btn-sm" onclick="openValidateModal('$1,200','Maria Torres')">✓ Validate</button>
                  <button class="btn btn-secondary btn-sm" onclick="openModal('paymentDetailModal')">View</button>
                </div>
              </td>
            </tr>
            <!-- Paid payments -->
            <tr>
              <td class="cell-mono">PAY-0048</td>
              <td>
                <div style="display:flex;align-items:center;gap:8px">
                  <div class="avatar avatar-fl" style="width:26px;height:26px;font-size:0.6rem">JL</div>
                  <span class="cell-primary">Jordan Lee</span>
                </div>
              </td>
              <td>E-commerce Platform Redesign</td>
              <td>Milestone</td>
              <td><span class="payment-amount-cell" style="color:var(--success)">$3,200</span></td>
              <td>Mar 15, 2025</td>
              <td>Bank Transfer</td>
              <td><span class="badge badge-paid"><span class="badge-dot"></span>Paid</span></td>
              <td>
                <button class="btn btn-secondary btn-sm" onclick="openModal('paymentDetailModal')">View</button>
              </td>
            </tr>
            <tr>
              <td class="cell-mono">PAY-0047</td>
              <td>
                <div style="display:flex;align-items:center;gap:8px">
                  <div class="avatar" style="width:26px;height:26px;font-size:0.6rem;background:linear-gradient(135deg,#ffd166,#ffb833);color:#000">CW</div>
                  <span class="cell-primary">Chris Wang</span>
                </div>
              </td>
              <td>Mobile App MVP</td>
              <td>Advance</td>
              <td><span class="payment-amount-cell" style="color:var(--success)">$6,000</span></td>
              <td>Mar 12, 2025</td>
              <td>Wise</td>
              <td><span class="badge badge-paid"><span class="badge-dot"></span>Paid</span></td>
              <td>
                <button class="btn btn-secondary btn-sm" onclick="openModal('paymentDetailModal')">View</button>
              </td>
            </tr>
            <tr>
              <td class="cell-mono">PAY-0046</td>
              <td>
                <div style="display:flex;align-items:center;gap:8px">
                  <div class="avatar" style="width:26px;height:26px;font-size:0.6rem;background:linear-gradient(135deg,#ff6b9d,#c33)">RK</div>
                  <span class="cell-primary">Ravi Kumar</span>
                </div>
              </td>
              <td>Data Analytics Dashboard</td>
              <td>Final Payment</td>
              <td><span class="payment-amount-cell" style="color:var(--success)">$9,800</span></td>
              <td>Mar 10, 2025</td>
              <td>Bank Transfer</td>
              <td><span class="badge badge-paid"><span class="badge-dot"></span>Paid</span></td>
              <td>
                <button class="btn btn-secondary btn-sm" onclick="openModal('paymentDetailModal')">View</button>
              </td>
            </tr>
            <tr>
              <td class="cell-mono">PAY-0045</td>
              <td>
                <div style="display:flex;align-items:center;gap:8px">
                  <div class="avatar avatar-pm" style="width:26px;height:26px;font-size:0.6rem;background:linear-gradient(135deg,#6c63ff,#9f8fff)">AT</div>
                  <span class="cell-primary">Alex Turner</span>
                </div>
              </td>
              <td>API Integration Suite</td>
              <td>Final Payment</td>
              <td><span class="payment-amount-cell" style="color:var(--success)">$8,000</span></td>
              <td>Mar 8, 2025</td>
              <td>Stripe</td>
              <td><span class="badge badge-paid"><span class="badge-dot"></span>Paid</span></td>
              <td>
                <button class="btn btn-secondary btn-sm" onclick="openModal('paymentDetailModal')">View</button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div style="display:flex;align-items:center;justify-content:space-between;margin-top:16px" class="animate-in animate-in-delay-3">
        <div class="text-sm text-faint">Showing 7 of 42 payments</div>
        <div style="display:flex;gap:4px">
          <button class="btn btn-secondary btn-sm">←</button>
          <button class="btn btn-primary btn-sm">1</button>
          <button class="btn btn-secondary btn-sm">2</button>
          <button class="btn btn-secondary btn-sm">3</button>
          <button class="btn btn-secondary btn-sm">…</button>
          <button class="btn btn-secondary btn-sm">6</button>
          <button class="btn btn-secondary btn-sm">→</button>
        </div>
      </div>

    </div>
  </div>
</div>

<div class="toast-container" id="toastContainer"></div>

<script src="nav.js"></script>
<script>
  renderNav('payments', 'admin');

  function openModal(id) { document.getElementById(id).style.display = 'flex'; }
  function closeModal(id) { document.getElementById(id).style.display = 'none'; }

  function openValidateModal(amount, name) {
    document.getElementById('validateAmount').textContent = amount;
    document.getElementById('validateFreelancer').textContent = name;
    openModal('validateModal');
  }

  function confirmValidate() {
    closeModal('validateModal');
    showToast('Payment validated and freelancer notified!', 'success');
  }

  function showToast(msg, type = 'success') {
    const tc = document.getElementById('toastContainer');
    const t = document.createElement('div');
    t.className = `toast ${type}`;
    t.innerHTML = `<span>${type==='success'?'✅':type==='danger'?'❌':'ℹ️'}</span> ${msg}`;
    tc.appendChild(t);
    setTimeout(() => t.remove(), 3500);
  }

  document.querySelectorAll('.modal-overlay').forEach(o => o.addEventListener('click', e => { if(e.target===o) o.style.display='none'; }));
  document.querySelectorAll('.filter-chip').forEach(chip => chip.addEventListener('click', function() { document.querySelectorAll('.filter-chip').forEach(c => c.classList.remove('active')); this.classList.add('active'); }));
</script>
</body>
</html>
