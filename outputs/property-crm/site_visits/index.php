<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
require_login();

$pageTitle = 'Site Visits';
$visits = $pdo->query('SELECT s.*, c.name customer_name, c.phone, p.project_name FROM site_visits s JOIN customers c ON c.id = s.customer_id JOIN properties p ON p.id = s.property_id ORDER BY s.visit_at DESC LIMIT 100')->fetchAll();
include __DIR__ . '/../includes/header.php';
?>
<div class="toolbar"><h2>Site Visit Tracker</h2><a class="button" href="/followups/create.php">Schedule Follow-up</a></div>
<div class="table-wrap">
    <table>
        <thead><tr><th>Customer</th><th>Property</th><th>Date</th><th>Checklist</th><th>Rating</th><th>Feedback</th></tr></thead>
        <tbody>
        <?php foreach ($visits as $visit): ?>
            <tr>
                <td><?= e($visit['customer_name']) ?><br><small><?= e($visit['phone']) ?></small></td>
                <td><?= e($visit['project_name']) ?></td>
                <td><?= e(date('d M Y h:i A', strtotime($visit['visit_at']))) ?></td>
                <td><?= $visit['model_house_visited'] ? 'Model house ' : '' ?><?= $visit['amenities_explained'] ? 'Amenities ' : '' ?><?= $visit['documents_shared'] ? 'Docs ' : '' ?></td>
                <td><?= e((string) $visit['rating']) ?>/5</td>
                <td><?= e($visit['feedback']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
