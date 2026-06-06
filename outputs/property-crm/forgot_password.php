<?php

require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/csrf.php';

$sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $sent = true;
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forgot Password - Property CRM</title>
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body class="auth-page">
    <form class="card auth-card" method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <p class="eyebrow">Account recovery</p>
        <h1>Forgot password</h1>
        <?php if ($sent): ?><p>Recovery instructions will be sent if the email exists.</p><?php endif; ?>
        <div class="field"><label>Email</label><input type="email" name="email" required></div>
        <button type="submit">Send Instructions</button>
    </form>
</body>
</html>
