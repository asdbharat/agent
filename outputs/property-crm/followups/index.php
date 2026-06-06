<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
require_login();

$pageTitle = 'Follow-ups';
$followups = $pdo->query("SELECT f.*, c.name customer_name, c.phone FROM followups f JOIN customers c ON c.id = f.customer_id ORDER BY CASE WHEN f.status = 'Overdue' THEN 0 WHEN f.followup_at < NOW() AND f.status = 'Pending' THEN 1 ELSE 2 END, f.followup_at ASC LIMIT 100")->fetchAll();
include __DIR__ . '/../includes/header.php';
?>
<div class="toolbar">
    <h2>Pending and Upcoming Work</h2>
    <a class="button" href="/followups/create.php">Add Follow-up</a>
</div>
<div class="table-wrap">
    <table>
        <thead><tr><th>Task</th><th>Customer</th><th>Type</th><th>Due</th><th>Status</th><th>Call</th></tr></thead>
        <tbody>
        <?php foreach ($followups as $item): ?>
            <tr>
                <td><strong><?= e($item['title']) ?></strong><br><small><?= e($item['notes']) ?></small></td>
                <td><?= e($item['customer_name']) ?></td>
                <td><?= e($item['type']) ?></td>
                <td><?= e(date('d M Y h:i A', strtotime($item['followup_at']))) ?></td>
                <td><span class="badge <?= badge_class($item['status']) ?>"><?= e($item['status']) ?></span></td>
                <td><a class="button secondary" href="tel:<?= e($item['phone']) ?>">Call</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
