<?php
declare(strict_types=1);

$root = dirname(__DIR__, 2);
require_once $root . '/includes/bootstrap.php';
require_once $root . '/includes/auth.php';
require_once $root . '/includes/notifications.php';

header('Referrer-Policy: no-referrer');
header('Cache-Control: no-store');

$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$action = $isPost ? ($_POST['action'] ?? '') : '';
$token = $isPost ? ($_POST['token'] ?? '') : ($_GET['token'] ?? '');
$validToken = is_string($token) && preg_match('/\A[a-f0-9]{64}\z/', $token) === 1;
$email = trim(is_string($_POST['email'] ?? null) ? $_POST['email'] : '');
$recovery = ['step' => $validToken ? 'reset' : 'request', 'token' => $validToken ? $token : '', 'email' => $email];
$db = $GLOBALS['db'];

if ($isPost && !csrf_is_valid()) {
    $recovery['error'] = 'Invalid request. Please try again.';
} elseif ($isPost && $action === 'request_reset') {
    if (strlen($email) > 190 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $recovery['error'] = 'Please enter a valid email address.';
    } else {
        $identifier = 'reset:' . $email;
        if (login_throttle_wait($db, $identifier) === 0) {
            login_record_attempt($db, $identifier, false);
            $stmt = $db->prepare('SELECT username FROM users WHERE email = ? AND is_active = 1 LIMIT 1');
            if ($stmt) {
                $stmt->bind_param('s', $email);
                $user = $stmt->execute() ? $stmt->get_result()->fetch_assoc() : null;
                $stmt->close();
                if ($user) {
                    $resetToken = bin2hex(random_bytes(32));
                    $hash = hash('sha256', $resetToken);
                    $stmt = $db->prepare('INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 1 HOUR))');
                    if ($stmt) {
                        $stmt->bind_param('ss', $email, $hash);
                        $saved = $stmt->execute();
                        $stmt->close();
                        if ($saved) {
                            $scheme = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http';
                            $base = BM_PUBLIC_URL !== '' ? BM_PUBLIC_URL : $scheme . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . ($GLOBALS['BASE_URL'] ?? '');
                            $link = $base . '/modules/auth/forgot_password.php?token=' . $resetToken;
                            send_email($email, 'Reset your password', "Hello {$user['username']},\n\nUse this link within one hour to choose a new password:\n\n{$link}\n\nIf you did not request this, ignore this email.");
                        }
                    }
                }
            }
        }
        $recovery['step'] = 'sent';
    }
} elseif ($isPost && $action === 'reset_password') {
    $password = is_string($_POST['new_password'] ?? null) ? $_POST['new_password'] : '';
    if (!$validToken) {
        $recovery['error'] = 'Invalid or expired reset link. Request a new one.';
    } elseif (strlen($password) < 6) {
        $recovery['error'] = 'Password must be at least six characters long.';
    } elseif ($password !== ($_POST['confirm_password'] ?? null)) {
        $recovery['error'] = 'Passwords do not match.';
    } else {
        $hash = hash('sha256', $token);
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        // Change the matching account and consume its reset token in one statement.
        $stmt = $db->prepare('UPDATE users u JOIN password_resets pr ON pr.email = u.email
            SET u.password_hash = ?, u.must_change_password = 0, u.updated_at = NOW(), pr.used = 1
            WHERE pr.token = ? AND pr.expires_at > NOW() AND pr.used = 0 AND u.is_active = 1');
        $updated = false;
        if ($stmt) {
            $stmt->bind_param('ss', $passwordHash, $hash);
            $updated = $stmt->execute() && $stmt->affected_rows > 0;
            $stmt->close();
        }
        if ($updated) {
            $recovery['step'] = 'done';
        } else {
            $recovery['step'] = 'request';
            $recovery['error'] = 'The password could not be reset. Request a new link and try again.';
        }
    }
} elseif (!$isPost && $token !== '' && !$validToken) {
    $recovery['error'] = 'Invalid reset link. Request a new one.';
}

require $root . '/login.php';
