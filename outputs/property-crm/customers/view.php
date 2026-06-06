<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../services/LeadScoringService.php';
require_once __DIR__ . '/../services/PropertyMatchingService.php';
require_login();

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT c.*, u.name agent_name, COALESCE(l.approval_status, "") loan_approval_status, (SELECT COUNT(*) FROM site_visits WHERE customer_id = c.id) site_visit_count, (SELECT COUNT(*) FROM documents WHERE customer_id = c.id) document_count FROM customers c LEFT JOIN users u ON u.id = c.assigned_agent LEFT JOIN loan_tracking l ON l.customer_id = c.id WHERE c.id = ?');
$stmt->execute([$id]);
$customer = $stmt->fetch();
if (!$customer) {
    http_response_code(404);
    exit('Customer not found');
}

$score = LeadScoringService::score($customer);
$pdo->prepare('INSERT INTO customer_scores (customer_id, score, label, priority, reasons) VALUES (?,?,?,?,?) ON DUPLICATE KEY UPDATE score = VALUES(score), label = VALUES(label), priority = VALUES(priority), reasons = VALUES(reasons)')
    ->execute([$id, $score['score'], $score['label'], $score['priority'], json_encode($score['reasons'])]);

$timeline = $pdo->prepare('SELECT * FROM communications WHERE customer_id = ? ORDER BY communicated_at DESC LIMIT 10');
$timeline->execute([$id]);
$communications = $timeline->fetchAll();

$properties = $pdo->query("SELECT * FROM properties WHERE status = 'Available' LIMIT 12")->fetchAll();
$matches = [];
foreach ($properties as $property) {
    $property['match'] = PropertyMatchingService::calculate($customer, $property);
    $matches[] = $property;
}
usort($matches, fn($a, $b) => $b['match'] <=> $a['match']);

$pageTitle = 'Customer 360';
include __DIR__ . '/../includes/header.php';
?>
<div class="grid dashboard-grid">
    <section class="card card-pad">
        <div class="section-title">
            <div><h2><?= e($customer['name']) ?></h2><p><?= e($customer['phone']) ?> · <?= e($customer['email']) ?></p></div>
            <span class="badge <?= badge_class($customer['status']) ?>"><?= e($customer['status']) ?></span>
        </div>
        <div class="grid stats">
            <article class="stat"><span>Budget</span><strong><?= e(money_range($customer['budget_min'], $customer['budget_max'])) ?></strong></article>
            <article class="stat"><span>Purpose</span><strong><?= e($customer['buying_purpose']) ?></strong></article>
            <article class="stat"><span>Preference</span><strong><?= e($customer['property_type']) ?> <?= e($customer['bedrooms']) ?>BHK</strong></article>
            <article class="stat"><span>Agent</span><strong><?= e($customer['agent_name']) ?></strong></article>
        </div>
        <h2>Private Notes</h2>
        <p><?= nl2br(e($customer['private_notes'])) ?: 'No private notes yet.' ?></p>
    </section>

    <aside class="card card-pad">
        <div class="section-title"><h2>Lead Intelligence</h2><span class="score-ring" style="--score:<?= $score['score'] ?>"><?= $score['score'] ?>%</span></div>
        <p><strong><?= e($score['label']) ?></strong> · <?= e($score['priority']) ?> priority</p>
        <div class="list">
            <?php foreach ($score['reasons'] as $reason): ?><span class="badge status-green"><?= e($reason) ?></span><?php endforeach; ?>
        </div>
    </aside>
</div>

<div class="grid dashboard-grid" style="margin-top:18px">
    <section class="card card-pad">
        <div class="section-title"><h2>Communication Timeline</h2></div>
        <div class="list">
            <?php foreach ($communications as $item): ?>
                <div class="list-row"><div><strong><?= e($item['type']) ?></strong><p><?= e($item['notes']) ?> · <?= e(date('d M Y h:i A', strtotime($item['communicated_at']))) ?></p></div></div>
            <?php endforeach; ?>
            <?php if (!$communications): ?><p>No communication logged yet.</p><?php endif; ?>
        </div>
    </section>
    <section class="card card-pad">
        <div class="section-title"><h2>Property Matches</h2></div>
        <div class="list">
            <?php foreach (array_slice($matches, 0, 5) as $match): ?>
                <div class="list-row"><div><strong><?= e($match['project_name']) ?></strong><p><?= e($match['location']) ?> · <?= e(number_format((float) $match['price'])) ?></p></div><span class="badge status-green"><?= (int) $match['match'] ?>%</span></div>
            <?php endforeach; ?>
        </div>
    </section>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
