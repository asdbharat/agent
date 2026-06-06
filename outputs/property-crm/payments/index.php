<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
require_login();

$pageTitle = 'Payments';
$payments = $pdo->query('SELECT pay.*, c.name customer_name, p.project_name FROM payments pay JOIN customers c ON c.id = pay.customer_id LEFT JOIN properties p ON p.id = pay.property_id ORDER BY COALESCE(pay.due_date, DATE(pay.created_at)) DESC LIMIT 100')->fetchAll();
include __DIR__ . '/../includes/header.php';
?>
<div class="toolbar"><h2>Payment Management</h2></div>
<div class="table-wrap">
    <table>
        <thead><tr><th>Customer</th><th>Property</th><th>Amount</th><th>Due</th><th>Mode</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($payments as $payment): ?>
            <tr>
                <td><?= e($payment['customer_name']) ?></td>
                <td><?= e($payment['project_name']) ?></td>
                <td><?= e(number_format((float) $payment['amount'])) ?></td>
                <td><?= e($payment['due_date']) ?></td>
                <td><?= e($payment['payment_mode']) ?></td>
                <td><span class="badge <?= badge_class($payment['status']) ?>"><?= e($payment['status']) ?></span></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
