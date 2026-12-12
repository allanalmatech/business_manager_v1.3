<?php
$recoveryStep = $recovery['step'] ?? 'request';
$recoveryAction = htmlspecialchars($BASE_URL . '/modules/auth/forgot_password.php', ENT_QUOTES, 'UTF-8');
$recoveryHeading = [
    'request' => 'Forgot password?',
    'sent' => 'Check your email',
    'reset' => 'Choose a new password',
    'done' => 'Password updated',
][$recoveryStep];
?>
<h2 class="h5 mb-2"><?= $recoveryHeading ?></h2>
<?php if (!empty($recovery['error'])): ?>
  <div class="alert alert-danger" role="alert"><?= htmlspecialchars($recovery['error']) ?></div>
<?php endif; ?>

<?php if ($recoveryStep === 'request'): ?>
  <p class="text-muted small mb-3">Enter the email address on your account to request a reset link.</p>
  <form method="post" action="<?= $recoveryAction ?>">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
    <input type="hidden" name="action" value="request_reset">
    <label class="form-label" for="recoveryEmail">Email address</label>
    <div class="input-icon mb-3">
      <i class="bi bi-envelope" aria-hidden="true"></i>
      <input class="form-control" id="recoveryEmail" type="email" name="email" autocomplete="email" value="<?= htmlspecialchars($recovery['email'] ?? '') ?>" required>
    </div>
    <button class="btn btn-primary w-100 btn-auth" type="submit">Send reset link</button>
  </form>
<?php elseif ($recoveryStep === 'sent'): ?>
  <p class="text-muted" role="status">If that email belongs to an account, you’ll receive a reset link that expires in one hour.</p>
  <a class="small" href="<?= $recoveryAction ?>">Request another link</a>
<?php elseif ($recoveryStep === 'reset'): ?>
  <p class="text-muted small mb-3">Use at least six characters and enter the same password in both fields.</p>
  <form method="post" action="<?= $recoveryAction ?>">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
    <input type="hidden" name="action" value="reset_password">
    <input type="hidden" name="token" value="<?= htmlspecialchars($recovery['token']) ?>">
    <div class="mb-3">
      <label class="form-label" for="recoveryPassword">New password</label>
      <input class="form-control" type="password" name="new_password" id="recoveryPassword" autocomplete="new-password" minlength="6" required>
    </div>
    <div class="mb-3">
      <label class="form-label" for="recoveryConfirm">Confirm password</label>
      <input class="form-control" type="password" name="confirm_password" id="recoveryConfirm" autocomplete="new-password" minlength="6" required>
    </div>
    <button class="btn btn-primary w-100 btn-auth" type="submit">Reset password</button>
  </form>
<?php else: ?>
  <p class="text-muted" role="status">You can now sign in with your new password.</p>
<?php endif; ?>

<div class="mt-3">
  <a class="small" id="backToSignIn" href="<?= htmlspecialchars($BASE_URL) ?>/login.php">Back to sign in</a>
</div>
