<?php
// login.php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/audit.php';
require_once __DIR__ . '/includes/branding.php';

$BASE_URL = $GLOBALS['BASE_URL'] ?? '';
$recovery = $recovery ?? null;

$error = '';
$notice = isset($_GET['database_emptied'])
    ? 'Database was emptied successfully. Re-run setup or restore a backup before signing in.'
    : '';

if ($recovery === null && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf = $_POST['csrf'] ?? '';
    if (!hash_equals($_SESSION['csrf'] ?? '', $csrf)) {
        $error = "Invalid session. Refresh and try again.";
    } else {
        $username = trim((string)($_POST['username'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        $db = $GLOBALS['db'];
        $wait = login_throttle_wait($db, $username);
        if ($wait > 0) {
            $error = 'Too many failed attempts. Try again in ' . (int)ceil($wait / 60) . ' minute(s).';
        } else {

        $stmt = $db->prepare("
          SELECT u.id, u.role_id, r.name AS role, u.username, u.full_name, u.password_hash, u.is_active
          FROM users u
          JOIN roles r ON r.id = u.role_id
          WHERE u.username = ? OR u.email = ?
          LIMIT 1
        ");
        $stmt->bind_param("ss", $username, $username);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$user || (int)$user['is_active'] !== 1 || !password_verify($password, $user['password_hash'])) {
            $error = "Invalid credentials.";
            login_record_attempt($db, $username, false);
            audit_log('auth.login_failed', 'user', $username, 'Invalid credentials');
        } else {
            login_record_attempt($db, $username, true);
            session_regenerate_id(true);
            unset($_SESSION['csrf']);
            csrf_token();
            $_SESSION['credential_tag'] = auth_credential_tag((string)$user['password_hash']);

             $_SESSION['user'] = [
                 'id'      => (int)$user['id'],
                 'role_id' => (int)$user['role_id'],
                 'role'    => (string)$user['role'],
                 'username'=> (string)$user['username'],
                 'name'    => (string)$user['full_name'],
                 'full_name' => (string)$user['full_name'],
             ];

             if (!empty($_POST['remember'])) {
                 issue_remember_token($db, (int)$user['id']);
             } else {
                 revoke_remember_token($db);
                 clear_remember_cookie();
             }

             // update last login
            $stmt = $db->prepare("UPDATE users SET last_login_at = NOW() WHERE id = ?");
            $uid = (int)$user['id'];
            $stmt->bind_param("i", $uid);
            $stmt->execute();
            $stmt->close();

            audit_log('auth.login_success', 'user', (string)$user['id'], 'Login successful');

            header("Location: {$BASE_URL}/index.php");
            exit;
        }
        } // throttle
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $recovery === null ? 'Login' : 'Password recovery' ?></title>
  <meta name="theme-color" content="#e9eef6">
  <link rel="icon" type="image/svg+xml" href="<?= htmlspecialchars($GLOBALS['BASE_URL'] ?? '') ?>/assets/img/favicon.svg">
  <link rel="stylesheet" href="<?= htmlspecialchars($GLOBALS['BASE_URL'] ?? '') ?>/assets/vendor/bootstrap-icons/bootstrap-icons.min.css">

  <link href="<?= htmlspecialchars($GLOBALS['BASE_URL'] ?? '') ?>/assets/vendor/bootstrap/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= htmlspecialchars($GLOBALS['BASE_URL'] ?? '') ?>/assets/css/themes/themes_bundle.css">
  <link rel="stylesheet" href="<?= htmlspecialchars($GLOBALS['BASE_URL'] ?? '') ?>/assets/css/main.css">
  <link rel="stylesheet" href="<?= htmlspecialchars($GLOBALS['BASE_URL'] ?? '') ?>/assets/css/forms.css">
  <link rel="stylesheet" href="<?= htmlspecialchars($GLOBALS['BASE_URL'] ?? '') ?>/assets/css/icons.css">
  <link rel="stylesheet" href="<?= htmlspecialchars($GLOBALS['BASE_URL'] ?? '') ?>/assets/css/glass.css">
</head>
<body class="bg-light">

<style>
  /* Sign-in: one glass card over the app's own lake-at-dawn ground */
  .auth-wrap { min-height: 100vh; min-height: 100dvh; display: flex; align-items: center; padding: clamp(16px, 5vw, 48px) 0; }
  .auth-wrap > .container { max-width: 980px; }
  .auth-card { border-radius: 28px !important; overflow: hidden; }
  .auth-aside {
    position: relative; overflow: hidden; height: 100%;
    background: var(--bm-grad); color: #fff; padding: clamp(1.5rem, 4vw, 2.5rem);
  }
  .auth-aside::before, .auth-aside::after { content: ""; position: absolute; border-radius: 50%; pointer-events: none; }
  .auth-aside::before { width: 360px; height: 360px; right: -140px; top: -120px; background: radial-gradient(circle, rgba(255, 255, 255, .28), transparent 65%); }
  .auth-aside::after { width: 300px; height: 300px; left: -120px; bottom: -140px; background: radial-gradient(circle, color-mix(in srgb, var(--bm-glow) 60%, transparent), transparent 65%); }
  .auth-aside > * { position: relative; z-index: 1; }
  .auth-aside .bi::before, .auth-aside .bi::after { color: #fff; }
  .auth-badge {
    display: inline-flex; align-items: center; gap: .5rem; padding: .4rem .8rem; border-radius: 999px; font-size: .82rem; font-weight: 600;
    background: rgba(255, 255, 255, .16); border: 1px solid rgba(255, 255, 255, .3); -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px);
  }
  .auth-title { font-family: var(--bm-font-display); font-weight: 800; font-size: clamp(1.8rem, 3vw, 2.4rem); letter-spacing: -.03em; margin: 1rem 0 .35rem; color: #fff; }
  .auth-sub { color: rgba(255, 255, 255, .88); margin: 0; font-size: 1rem; }
  .auth-aside .small > div { gap: .6rem !important; }
  .auth-logo { display: block; width: 72px; height: 72px; margin-top: 1.25rem; border-radius: 20px; overflow: hidden; background: #fff; box-shadow: 0 14px 30px -14px rgba(0, 0, 0, .45); }
  .auth-logo img { width: 100%; height: 100%; object-fit: contain; padding: 6px; }
  .auth-credit { color: var(--bm-text); font-weight: 600; text-decoration: none; border-bottom: 1.5px solid rgba(var(--bm-primary-rgb), .5); }
  .auth-credit:hover { color: var(--bm-primary); }
  .auth-body { padding: clamp(1.5rem, 4vw, 2.75rem); }
  .auth-body h5 { font-family: var(--bm-font-display); font-size: 1.5rem; letter-spacing: -.02em; }
  .input-icon { position: relative; }
  .input-icon i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); font-size: 1.1rem; pointer-events: none; z-index: 2; }
  .input-icon i::before, .input-icon i::after { background-image: var(--bm-grad); -webkit-background-clip: text; background-clip: text; color: transparent; }
  .input-icon .form-control { padding-left: 44px; min-height: 50px; border-radius: 14px; }
  .input-icon .password-toggle { position: absolute; right: 8px; top: 50%; transform: translateY(-50%); width: 36px; height: 36px; border: 0; border-radius: 10px; background: transparent; color: var(--bm-muted); z-index: 3; }
  .input-icon .password-toggle:hover, .input-icon .password-toggle:focus-visible { background: var(--bm-surface-2); color: var(--bm-primary); }
  .input-icon:has(.password-toggle) .form-control { padding-right: 48px; }
  .btn-auth { min-height: 52px; border-radius: 15px; font-size: 1rem; font-weight: 650; }
  .demo-box { border-radius: 16px; background: var(--bm-glass-sunk); border: 1px solid var(--bm-line); padding: .9rem; }
  .demo-row { display: flex; justify-content: space-between; gap: 10px; padding: .45rem .5rem; border-radius: 10px; }
  .demo-row:hover { background: rgba(var(--bm-primary-rgb), .06); }
  .demo-k { font-size: .85rem; color: var(--bm-muted); }
  .demo-v { font-weight: 700; }
  .copy-btn {
    border-radius: 10px; min-width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; position: relative; z-index: 10;
    border: 1px solid var(--bm-line); background: var(--bm-glass-strong); color: var(--bm-primary); transition: all .2s ease;
  }
  .copy-btn:hover { background: var(--bm-grad); border-color: transparent; color: var(--bm-on-primary); transform: translateY(-1px); }
  .copy-btn.copied { background: var(--bm-success); border-color: var(--bm-success); color: #fff; }
  @media (max-width: 991.98px) { .auth-aside .mt-4.small { display: none; } .auth-aside { padding-bottom: 1.5rem; } }
</style>

<div class="auth-wrap">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12">

        <div class="card shadow auth-card">
          <div class="row g-0">

            <!-- Left / Brand -->
            <div class="col-lg-5">
              <div class="auth-aside h-100 d-flex flex-column justify-content-between">
                <div>
                  <div class="auth-badge mb-3">
                    <i class="bi bi-shield-lock"></i>
                    Secure Access
                  </div>

                  <?php $loginLogo = brand_logo_url($BASE_URL); if ($loginLogo): ?>
                    <span class="auth-logo"><img src="<?= htmlspecialchars($loginLogo) ?>" alt=""></span>
                  <?php endif; ?>
                  <h3 class="auth-title"><?= htmlspecialchars(brand_name()) ?></h3>
                   <p class="auth-sub">Access your Business Manager workspace.</p>

                  <div class="mt-4 small" style="opacity:.95;">
                    <div class="d-flex gap-2 align-items-center mb-2">
                      <i class="bi bi-check2-circle"></i> Role-based access
                    </div>
                    <div class="d-flex gap-2 align-items-center mb-2">
                      <i class="bi bi-check2-circle"></i> Audit logs & permissions
                    </div>
                    <div class="d-flex gap-2 align-items-center">
                      <i class="bi bi-check2-circle"></i> POS & Inventory ready
                    </div>
                  </div>
                </div>

                <div class="small mt-4" style="opacity:.85;">
                  <div class="d-flex gap-2 align-items-center">
                    <i class="bi bi-info-circle"></i>
                    Sign in with the account your administrator gave you.
                  </div>
                </div>
              </div>
            </div>

            <!-- Right / Form -->
            <div class="col-lg-7">
              <div class="auth-body">

                <?php if ($recovery === null): ?>
                <div id="signInPanel">
                <div class="d-flex align-items-center justify-content-between mb-3">
                  <div>
                    <h5 class="mb-0 fw-bold">Sign in</h5>
                    <div class="text-muted small">Enter your credentials to continue</div>
                  </div>
                  <span class="badge bg-light text-dark border">v<?= htmlspecialchars(defined("APP_VERSION") ? APP_VERSION : "") ?></span>
                </div>

                <?php if ($error): ?>
                  <div class="alert alert-danger d-flex align-items-start gap-2">
                    <i class="bi bi-exclamation-triangle mt-1"></i>
                    <div><?= htmlspecialchars($error) ?></div>
                  </div>
                <?php endif; ?>

                <?php if ($notice): ?>
                  <div class="alert alert-warning d-flex align-items-start gap-2">
                    <i class="bi bi-info-circle mt-1"></i>
                    <div><?= htmlspecialchars($notice) ?></div>
                  </div>
                <?php endif; ?>

                <form method="post" autocomplete="on">
                  <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'] ?? '') ?>">

                 <div class="mb-3">
  <label class="form-label">Username or Email</label>
  <div class="input-icon">
    <i class="bi bi-person"></i>
     <input class="form-control" name="username" autocomplete="username" required>
  </div>
</div>

<div class="mb-3">
  <label class="form-label">Password</label>
  <div class="input-icon">
    <i class="bi bi-key"></i>
     <input class="form-control" id="loginPassword" name="password" type="password" autocomplete="current-password" required>
     <button class="password-toggle" type="button" id="togglePassword" aria-label="Show password" aria-pressed="false"><i class="bi bi-eye" aria-hidden="true"></i></button>
  </div>
</div>


                  <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" id="rememberMe" name="remember" value="1">
                      <label class="form-check-label small" for="rememberMe">Remember me</label>
                    </div>
                    <a class="small" id="showRecovery" href="<?= htmlspecialchars($BASE_URL) ?>/modules/auth/forgot_password.php">Forgot password?</a>
                  </div>

                  <button class="btn btn-primary w-100 btn-auth">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Login
                  </button>
                </form>

                </div>
                <?php endif; ?>

                <div id="recoveryPanel"<?= $recovery === null ? ' hidden' : '' ?>>
                  <?php require __DIR__ . '/templates/auth_recovery_form.php'; ?>
                </div>

              </div>
            </div>

          </div>
        </div>

        <div class="text-center small text-muted mt-3">
          © <?= date('Y') ?> <?= htmlspecialchars(brand_name()) ?> • Developed by <a class="auth-credit" href="https://almatechconsults.com" target="_blank" rel="noopener">Alma Tech Labs Inc.</a>
        </div>

      </div>
    </div>
  </div>
</div>

<script>
  const signInPanel = document.getElementById('signInPanel');
  const recoveryPanel = document.getElementById('recoveryPanel');
  const showRecovery = document.getElementById('showRecovery');
  if (signInPanel && recoveryPanel && showRecovery) {
    showRecovery.addEventListener('click', (event) => {
      if (event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
      event.preventDefault();
      signInPanel.hidden = true;
      recoveryPanel.hidden = false;
      recoveryPanel.querySelector('#recoveryEmail').focus();
    });
    recoveryPanel.querySelector('#backToSignIn').addEventListener('click', (event) => {
      if (event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
      event.preventDefault();
      recoveryPanel.hidden = true;
      signInPanel.hidden = false;
      showRecovery.focus();
    });
  }

  // Auto-fill demo account on click
  (function(){
    const u = document.querySelector('input[name="username"]');
    const p = document.querySelector('input[name="password"]');
    const toggle = document.getElementById('togglePassword');

    toggle?.addEventListener('click', () => {
      const showing = p.type === 'text';
      p.type = showing ? 'password' : 'text';
      toggle.setAttribute('aria-pressed', String(!showing));
      toggle.setAttribute('aria-label', showing ? 'Show password' : 'Hide password');
      toggle.innerHTML = `<i class="bi bi-eye${showing ? '' : '-slash'}" aria-hidden="true"></i>`;
    });

    document.querySelectorAll('[data-copy-btn]').forEach(btn => {
      btn.addEventListener('click', async () => {
        const user = btn.dataset.u || '';
        const pass = btn.dataset.p || '';
        
        // Fill form fields
        if (u) u.value = user;
        if (p) p.value = pass;

        // Visual feedback
        const originalIcon = btn.innerHTML;
        btn.classList.add('copied');
        btn.innerHTML = '<i class="bi bi-check-lg"></i>';
        
        // Optional clipboard copy
        try {
          await navigator.clipboard.writeText(`Username: ${user}\nPassword: ${pass}`);
        } catch (_) {
          // ignore if clipboard blocked
        }

        // Reset after 2 seconds
        setTimeout(() => {
          btn.classList.remove('copied');
          btn.innerHTML = originalIcon;
        }, 2000);
      });
    });
  })();
</script>

</body>

</html>
