<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/csrf.php';
require_login();

$pageTitle = 'Add Follow-up';
$customers = $pdo->query('SELECT id, name, phone FROM customers ORDER BY name')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $stmt = $pdo->prepare('INSERT INTO followups (customer_id, assigned_agent, title, type, followup_at, notes, status) VALUES (?,?,?,?,?,?,?)');
    $stmt->execute([
        $_POST['customer_id'], current_user()['id'], trim($_POST['title']), $_POST['type'],
        $_POST['followup_at'], trim($_POST['notes']), 'Pending',
    ]);
    redirect('/followups/index.php');
}

include __DIR__ . '/../includes/header.php';
?>
<form class="card card-pad" method="post">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <div class="form-grid">
        <div class="field"><label>Customer</label><select name="customer_id" required><?php foreach ($customers as $customer): ?><option value="<?= (int) $customer['id'] ?>"><?= e($customer['name']) ?> · <?= e($customer['phone']) ?></option><?php endforeach; ?></select></div>
        <div class="field"><label>Type</label><select name="type"><option>Call</option><option>Meeting</option><option>Site Visit</option><option>Document Collection</option><option>Payment Follow-up</option></select></div>
        <div class="field"><label>Title</label><input name="title" required></div>
        <div class="field"><label>Date and Time</label><input type="datetime-local" name="followup_at" required></div>
        <div class="field field-full"><label>Notes</label><textarea name="notes"></textarea></div>
    </div>
    <p><button type="submit">Save Follow-up</button></p>
</form>
<?php include __DIR__ . '/../includes/footer.php'; ?>
