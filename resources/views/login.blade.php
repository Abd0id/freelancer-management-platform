<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sign In – FreelanceHub</title>
  <link rel="stylesheet" href="styles.css" />
  <style>
    body { background: var(--bg); display: flex; align-items: center; justify-content: center; min-height: 100vh; }

    .auth-container {
      display: grid;
      grid-template-columns: 1fr 1fr;
      min-height: 100vh;
      width: 100%;
    }

    /* Left Panel */
    .auth-panel {
      background: var(--surface);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 60px 64px;
    }

    .auth-logo {
      display: flex; align-items: center; gap: 12px;
      margin-bottom: 48px;
      align-self: flex-start;
    }

    .auth-logo-icon {
      width: 42px; height: 42px;
      background: linear-gradient(135deg, var(--accent), #9f8fff);
      border-radius: 12px;
      display: flex; align-items: center; justify-content: center;
      font-size: 22px;
    }

    .auth-logo-text { font-family: 'Syne', sans-serif; font-weight: 800; font-size: 1.2rem; }
    .auth-logo-sub { font-size: 0.7rem; color: var(--text-3); font-family: 'DM Sans'; letter-spacing: 0.06em; text-transform: uppercase; }

    .auth-form { width: 100%; max-width: 380px; }
    .auth-heading { font-size: 1.9rem; margin-bottom: 8px; }
    .auth-subheading { font-size: 0.9rem; color: var(--text-2); margin-bottom: 36px; line-height: 1.5; }

    /* Role Selector */
    .role-tabs {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 6px;
      background: var(--surface-2);
      border-radius: var(--radius-sm);
      padding: 4px;
      margin-bottom: 28px;
    }

    .role-tab {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 3px;
      padding: 8px 4px;
      border-radius: 6px;
      cursor: pointer;
      color: var(--text-3);
      font-size: 0.68rem;
      font-weight: 600;
      transition: all 0.2s;
      border: none;
      background: none;
      font-family: 'DM Sans', sans-serif;
      text-transform: uppercase;
      letter-spacing: 0.04em;
    }

    .role-tab:hover { color: var(--text); }
    .role-tab.active { background: var(--surface); color: var(--text); box-shadow: 0 1px 6px rgba(0,0,0,0.25); }
    .role-tab-icon { font-size: 1.1rem; }

    .form-divider {
      display: flex;
      align-items: center;
      gap: 12px;
      margin: 20px 0;
      color: var(--text-3);
      font-size: 0.78rem;
    }
    .form-divider::before, .form-divider::after {
      content: '';
      flex: 1;
      height: 1px;
      background: var(--border);
    }

    .auth-footer {
      margin-top: 24px;
      font-size: 0.85rem;
      color: var(--text-3);
      text-align: center;
    }
    .auth-footer a { color: var(--accent); font-weight: 500; cursor: pointer; }

    .forgot-link {
      font-size: 0.78rem;
      color: var(--accent);
      cursor: pointer;
      margin-top: -4px;
      margin-bottom: 20px;
      display: block;
      text-align: right;
    }

    .password-field { position: relative; }
    .password-toggle {
      position: absolute;
      right: 12px; top: 50%; transform: translateY(-50%);
      cursor: pointer;
      color: var(--text-3);
      font-size: 0.9rem;
      user-select: none;
    }
    .password-toggle:hover { color: var(--text-2); }

    /* Right Panel */
    .auth-hero {
      background: linear-gradient(135deg, #0d0d1a 0%, #111130 50%, #0a0a1a 100%);
      position: relative;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 60px;
      overflow: hidden;
    }

    .hero-grid {
      position: absolute;
      inset: 0;
      background-image: 
        linear-gradient(var(--border) 1px, transparent 1px),
        linear-gradient(90deg, var(--border) 1px, transparent 1px);
      background-size: 40px 40px;
      opacity: 0.4;
    }

    .hero-glow {
      position: absolute;
      width: 500px; height: 500px;
      background: radial-gradient(circle, rgba(108,99,255,0.15) 0%, transparent 70%);
      top: 50%; left: 50%;
      transform: translate(-50%, -50%);
    }

    .hero-content {
      position: relative;
      text-align: center;
      max-width: 420px;
    }

    .hero-icon {
      width: 80px; height: 80px;
      background: linear-gradient(135deg, var(--accent), #9f8fff);
      border-radius: 24px;
      display: flex; align-items: center; justify-content: center;
      font-size: 36px;
      margin: 0 auto 28px;
      box-shadow: 0 20px 60px rgba(108,99,255,0.35);
    }

    .hero-title { font-size: 2.1rem; line-height: 1.2; margin-bottom: 16px; }
    .hero-desc { font-size: 0.95rem; color: var(--text-2); line-height: 1.7; margin-bottom: 36px; }

    .hero-stats {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 16px;
    }

    .hero-stat {
      background: rgba(255,255,255,0.04);
      border: 1px solid rgba(255,255,255,0.08);
      border-radius: var(--radius);
      padding: 16px 12px;
      text-align: center;
    }

    .hero-stat-value { font-family: 'Syne', sans-serif; font-size: 1.4rem; font-weight: 800; color: var(--text); }
    .hero-stat-label { font-size: 0.7rem; color: var(--text-3); margin-top: 3px; text-transform: uppercase; letter-spacing: 0.06em; }

    .floating-cards {
      position: absolute;
      inset: 0;
      pointer-events: none;
    }

    .float-card {
      position: absolute;
      background: rgba(255,255,255,0.04);
      border: 1px solid rgba(255,255,255,0.08);
      border-radius: var(--radius);
      padding: 12px 16px;
      font-size: 0.78rem;
      color: var(--text-2);
      backdrop-filter: blur(8px);
    }

    .float-card-1 { top: 12%; left: 8%; animation: float 4s ease-in-out infinite; }
    .float-card-2 { top: 20%; right: 6%; animation: float 4s ease-in-out infinite 1.5s; }
    .float-card-3 { bottom: 18%; left: 5%; animation: float 4s ease-in-out infinite 0.8s; }
    .float-card-4 { bottom: 25%; right: 8%; animation: float 4s ease-in-out infinite 2.2s; }

    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-8px); }
    }

    .float-card-header { display: flex; align-items: center; gap: 7px; margin-bottom: 6px; }
    .float-dot { width: 7px; height: 7px; border-radius: 50%; }
    .float-label { font-size: 0.68rem; color: var(--text-3); text-transform: uppercase; letter-spacing: 0.05em; font-weight: 600; }
    .float-value { font-family: 'Syne', sans-serif; font-weight: 700; font-size: 1rem; color: var(--text); }

    /* Signup form */
    .signup-form { display: none; }
    .signup-form.active { display: block; }
    .signin-form.hidden { display: none; }

    .auth-switch-link { cursor: pointer; }
  </style>
</head>
<body>

<div class="auth-container">
  <!-- LEFT: Form -->
  <div class="auth-panel">
    <div class="auth-logo">
      <div class="auth-logo-icon">🚀</div>
      <div>
        <div class="auth-logo-text">FreelanceHub</div>
        <div class="auth-logo-sub">Management Platform</div>
      </div>
    </div>

    <!-- Sign In Form -->
    <div class="auth-form signin-form" id="signinForm">
      <h1 class="auth-heading">Welcome back</h1>
      <p class="auth-subheading">Sign in to your account to continue managing your projects and team.</p>

      <!-- Role Selector -->
      <div class="role-tabs">
        <button class="role-tab active" onclick="selectRole(this, 'admin')">
          <span class="role-tab-icon">🛡️</span>
          Admin
        </button>
        <button class="role-tab" onclick="selectRole(this, 'pm')">
          <span class="role-tab-icon">📋</span>
          Manager
        </button>
        <button class="role-tab" onclick="selectRole(this, 'fl')">
          <span class="role-tab-icon">💼</span>
          Freelancer
        </button>
        <button class="role-tab" onclick="selectRole(this, 'cl')">
          <span class="role-tab-icon">👤</span>
          Client
        </button>
      </div>

      <div class="form-group">
        <label class="form-label">Email address <span class="required">*</span></label>
        <input type="email" class="form-input" placeholder="you@company.com" id="loginEmail" />
      </div>

      <div class="form-group">
        <label class="form-label">Password <span class="required">*</span></label>
        <div class="password-field">
          <input type="password" class="form-input" placeholder="Your password" id="loginPassword" />
          <span class="password-toggle" onclick="togglePassword('loginPassword', this)">👁</span>
        </div>
      </div>

      <a class="forgot-link">Forgot your password?</a>

      <button class="btn btn-primary btn-lg" style="width:100%" onclick="handleLogin()">
        Sign In →
      </button>

      <div class="auth-footer">
        Don't have an account? <a onclick="switchToSignup()">Create one</a>
      </div>
    </div>

    <!-- Sign Up Form -->
    <div class="auth-form signup-form" id="signupForm">
      <h1 class="auth-heading">Get started</h1>
      <p class="auth-subheading">Create your account and start managing projects efficiently.</p>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label">First name <span class="required">*</span></label>
          <input type="text" class="form-input" placeholder="John" />
        </div>
        <div class="form-group">
          <label class="form-label">Last name <span class="required">*</span></label>
          <input type="text" class="form-input" placeholder="Doe" />
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Email address <span class="required">*</span></label>
        <input type="email" class="form-input" placeholder="you@company.com" />
      </div>

      <div class="form-group">
        <label class="form-label">Role <span class="required">*</span></label>
        <select class="form-select">
          <option value="">Select your role</option>
          <option value="admin">Administrator</option>
          <option value="pm">Project Manager</option>
          <option value="freelancer">Freelancer</option>
          <option value="client">Client</option>
        </select>
      </div>

      <div class="form-group">
        <label class="form-label">Password <span class="required">*</span></label>
        <div class="password-field">
          <input type="password" class="form-input" placeholder="Min. 8 characters" id="signupPassword" />
          <span class="password-toggle" onclick="togglePassword('signupPassword', this)">👁</span>
        </div>
        <p class="form-hint">Must contain at least 8 characters, one uppercase, one number.</p>
      </div>

      <div class="form-group">
        <label class="form-label">Confirm password <span class="required">*</span></label>
        <input type="password" class="form-input" placeholder="Repeat your password" />
      </div>

      <div class="form-group" style="margin-bottom:24px">
        <label class="checkbox-item">
          <input type="checkbox" />
          I agree to the <a style="color:var(--accent);margin-left:4px">Terms of Service</a> and <a style="color:var(--accent);margin-left:4px">Privacy Policy</a>
        </label>
      </div>

      <button class="btn btn-primary btn-lg" style="width:100%">Create Account →</button>

      <div class="auth-footer">
        Already have an account? <a onclick="switchToSignin()">Sign in</a>
      </div>
    </div>
  </div>

  <!-- RIGHT: Hero -->
  <div class="auth-hero">
    <div class="hero-grid"></div>
    <div class="hero-glow"></div>

    <!-- Floating cards -->
    <div class="floating-cards">
      <div class="float-card float-card-1">
        <div class="float-card-header">
          <div class="float-dot" style="background:var(--success)"></div>
          <span class="float-label">Active Projects</span>
        </div>
        <div class="float-value">24</div>
      </div>
      <div class="float-card float-card-2">
        <div class="float-card-header">
          <div class="float-dot" style="background:var(--warning)"></div>
          <span class="float-label">Pending Payments</span>
        </div>
        <div class="float-value">$12,400</div>
      </div>
      <div class="float-card float-card-3">
        <div class="float-card-header">
          <div class="float-dot" style="background:var(--accent)"></div>
          <span class="float-label">Freelancers</span>
        </div>
        <div class="float-value">38</div>
      </div>
      <div class="float-card float-card-4">
        <div class="float-card-header">
          <div class="float-dot" style="background:var(--danger)"></div>
          <span class="float-label">Due This Week</span>
        </div>
        <div class="float-value">5</div>
      </div>
    </div>

    <div class="hero-content">
      <div class="hero-icon">🚀</div>
      <h2 class="hero-title">Centralize your freelance operations</h2>
      <p class="hero-desc">Manage projects, contracts, deliverables, and payments from a single powerful platform designed for modern teams.</p>
      <div class="hero-stats">
        <div class="hero-stat">
          <div class="hero-stat-value">95%</div>
          <div class="hero-stat-label">On-time delivery</div>
        </div>
        <div class="hero-stat">
          <div class="hero-stat-value">2.4×</div>
          <div class="hero-stat-label">Faster payments</div>
        </div>
        <div class="hero-stat">
          <div class="hero-stat-value">500+</div>
          <div class="hero-stat-label">Teams trust us</div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  function selectRole(btn, role) {
    document.querySelectorAll('.role-tab').forEach(t => t.classList.remove('active'));
    btn.classList.add('active');
  }

  function togglePassword(id, icon) {
    const input = document.getElementById(id);
    if (input.type === 'password') { input.type = 'text'; icon.textContent = '🙈'; }
    else { input.type = 'password'; icon.textContent = '👁'; }
  }

  function switchToSignup() {
    document.getElementById('signinForm').classList.add('hidden');
    document.getElementById('signupForm').classList.add('active');
  }

  function switchToSignin() {
    document.getElementById('signinForm').classList.remove('hidden');
    document.getElementById('signupForm').classList.remove('active');
  }

  function handleLogin() {
    const email = document.getElementById('loginEmail').value;
    const pass = document.getElementById('loginPassword').value;
    if (!email || !pass) {
      alert('Please fill in all required fields.');
      return;
    }
    window.location.href = 'dashboard.html';
  }
</script>
</body>
</html>
