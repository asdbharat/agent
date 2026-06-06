<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
require_role(['Admin', 'Manager']);

$pageTitle = 'Reports';
$leadSources = $pdo->query('SELECT COALESCE(ls.name, "Unassigned") source, COUNT(c.id) total FROM customers c LEFT JOIN lead_sources ls ON ls.id = c.lead_source_id GROUP BY source ORDER BY total DESC')->fetchAll();
$agentPerformance = $pdo->query('SELECT u.name, COUNT(c.id) leads, SUM(c.status = "Booked") bookings, SUM(c.status = "Lost") lost FROM users u LEFT JOIN customers c ON c.assigned_agent = u.id GROUP BY u.id, u.name ORDER BY bookings DESC')->fetchAll();
include __DIR__ . '/../includes/header.php';
?>
<div class="grid dashboard-grid">
    <section class="card card-pad">
        <div class="section-title"><h2>Lead Source Analysis</h2><button>Export CSV</button></div>
        <div class="table-wrap"><table><thead><tr><th>Source</th><th>Total Leads</th></tr></thead><tbody><?php foreach ($leadSources as $row): ?><tr><td><?= e($row['source']) ?></td><td><?= (int) $row['total'] ?></td></tr><?php endforeach; ?></tbody></table></div>
    </section>
    <section class="card card-pad">
        <div class="section-title"><h2>Agent Performance</h2><button>Export Excel</button></div>
        <div class="table-wrap"><table><thead><tr><th>Agent</th><th>Leads</th><th>Bookings</th><th>Lost</th></tr></thead><tbody><?php foreach ($agentPerformance as $row): ?><tr><td><?= e($row['name']) ?></td><td><?= (int) $row['leads'] ?></td><td><?= (int) $row['bookings'] ?></td><td><?= (int) $row['lost'] ?></td></tr><?php endforeach; ?></tbody></table></div>
    </section>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
