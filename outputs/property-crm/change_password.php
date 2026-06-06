<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/csrf.php';
require_login();

$pageTitle = 'Change Password';
$message = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $stmt = $pdo->prepare('SELECT password_hash FROM users WHERE id = ?');
    $stmt->execute([current_user()['id']]);
    $user = $stmt->fetch();
    if ($user && password_verify($_POST['current_password'] ?? '', $user['password_hash']) && strlen($_POST['new_password'] ?? '') >= 8) {
        $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?')->execute([password_hash($_POST['new_password'], PASSWORD_DEFAULT), current_user()['id']]);
        $message = 'Password updated.';
    } else {
        $message = 'Current password is incorrect or new password is too short.';
    }
}
include __DIR__ . '/includes/header.php';
?>
<form class="card card-pad" method="post">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <?php if ($message): ?><p><?= e($message) ?></p><?php endif; ?>
    <div class="form-grid">
        <div class="field"><label>Current Password</label><input type="password" name="current_password" required></div>
        <div class="field"><label>New Password</label><input type="password" name="new_password" required minlength="8"></div>
    </div>
    <p><button type="submit">Update Password</button></p>
</form>
<?php include __DIR__ . '/includes/footer.php'; ?>
