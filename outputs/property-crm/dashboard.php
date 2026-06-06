<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/database.php';
require_login();

$pageTitle = 'Dashboard';

$stats = [
    'New Leads' => $pdo->query("SELECT COUNT(*) FROM customers WHERE status = 'New'")->fetchColumn(),
    "Today's Follow-ups" => $pdo->query("SELECT COUNT(*) FROM followups WHERE DATE(followup_at) = CURDATE()")->fetchColumn(),
    'Site Visits' => $pdo->query("SELECT COUNT(*) FROM site_visits WHERE DATE(visit_at) = CURDATE()")->fetchColumn(),
    'Negotiations' => $pdo->query("SELECT COUNT(*) FROM customers WHERE status = 'Negotiation'")->fetchColumn(),
    'Bookings' => $pdo->query("SELECT COUNT(*) FROM customers WHERE status = 'Booked'")->fetchColumn(),
    'Lost Deals' => $pdo->query("SELECT COUNT(*) FROM customers WHERE status = 'Lost'")->fetchColumn(),
];

$actions = $pdo->query("SELECT f.*, c.name customer_name FROM followups f JOIN customers c ON c.id = f.customer_id WHERE f.status IN ('Pending','Overdue') ORDER BY f.followup_at ASC LIMIT 6")->fetchAll();
$hotLeads = $pdo->query("SELECT c.*, cs.score FROM customers c LEFT JOIN customer_scores cs ON cs.customer_id = c.id ORDER BY COALESCE(cs.score,0) DESC, c.updated_at DESC LIMIT 5")->fetchAll();
$visits = $pdo->query("SELECT s.*, c.name customer_name, p.project_name FROM site_visits s JOIN customers c ON c.id = s.customer_id JOIN properties p ON p.id = s.property_id WHERE DATE(s.visit_at) = CURDATE() ORDER BY s.visit_at LIMIT 5")->fetchAll();
$notifications = $pdo->query("SELECT * FROM notifications ORDER BY created_at DESC LIMIT 5")->fetchAll();
$performance = $pdo->query("SELECT metric, metric_value FROM agent_performance_view WHERE user_id = " . (int) current_user()['id'])->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<div class="grid stats">
    <?php foreach ($stats as $label => $value): ?>
        <article class="card stat"><span><?= e($label) ?></span><strong><?= (int) $value ?></strong></article>
    <?php endforeach; ?>
</div>

<div class="grid dashboard-grid" style="margin-top:18px">
    <div class="grid">
        <section class="card card-pad">
            <div class="section-title"><h2>Today's Action Center</h2><a class="button secondary" href="/followups/index.php">View all</a></div>
            <div class="list">
                <?php foreach ($actions as $action): ?>
                    <div class="list-row">
                        <div><strong><?= e($action['title']) ?></strong><p><?= e($action['customer_name']) ?> · <?= e(date('d M, h:i A', strtotime($action['followup_at']))) ?></p></div>
                        <span class="badge <?= badge_class($action['status']) ?>"><?= e($action['status']) ?></span>
                    </div>
                <?php endforeach; ?>
                <?php if (!$actions): ?><p>No pending actions. Clean desk, clear head.</p><?php endif; ?>
            </div>
        </section>

        <section class="card card-pad">
            <div class="section-title"><h2>Today's Site Visits</h2><a class="button secondary" href="/site_visits/index.php">Manage</a></div>
            <div class="list">
                <?php foreach ($visits as $visit): ?>
                    <div class="list-row">
                        <div><strong><?= e($visit['customer_name']) ?></strong><p><?= e($visit['project_name']) ?> · <?= e(date('h:i A', strtotime($visit['visit_at']))) ?></p></div>
                        <a class="button secondary" href="tel:<?= e($visit['customer_phone'] ?? '') ?>">Call</a>
                    </div>
                <?php endforeach; ?>
                <?php if (!$visits): ?><p>No site visits scheduled today.</p><?php endif; ?>
            </div>
        </section>
    </div>

    <div class="grid">
        <section class="card card-pad">
            <div class="section-title"><h2>Hot Leads</h2><a class="button secondary" href="/customers/index.php">Open</a></div>
            <div class="list">
                <?php foreach ($hotLeads as $lead): ?>
                    <a class="list-row" href="/customers/view.php?id=<?= (int) $lead['id'] ?>">
                        <div><strong><?= e($lead['name']) ?></strong><p><?= e($lead['phone']) ?> · <?= e($lead['status']) ?></p></div>
                        <span class="score-ring" style="--score:<?= (int) ($lead['score'] ?? 0) ?>"><?= (int) ($lead['score'] ?? 0) ?>%</span>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="card card-pad">
            <div class="section-title"><h2>Notifications</h2></div>
            <div class="list">
                <?php foreach ($notifications as $note): ?>
                    <div class="list-row"><div><strong><?= e($note['title']) ?></strong><p><?= e($note['message']) ?></p></div></div>
                <?php endforeach; ?>
                <?php if (!$notifications): ?><p>No new notifications.</p><?php endif; ?>
            </div>
        </section>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
