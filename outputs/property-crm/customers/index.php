<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
require_login();

$pageTitle = 'Customers';
$q = trim($_GET['q'] ?? '');
$sql = "SELECT c.*, cs.score FROM customers c LEFT JOIN customer_scores cs ON cs.customer_id = c.id";
$params = [];
if ($q !== '') {
    $sql .= " WHERE c.name LIKE ? OR c.phone LIKE ? OR c.email LIKE ?";
    $params = ["%$q%", "%$q%", "%$q%"];
}
$sql .= " ORDER BY c.updated_at DESC LIMIT 50";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$customers = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<div class="toolbar">
    <form class="global-search" method="get"><input type="search" name="q" value="<?= e($q) ?>" placeholder="Search by name, phone, email"></form>
    <a class="button" href="/customers/create.php">Add Customer</a>
</div>
<div class="table-wrap">
    <table>
        <thead><tr><th>Name</th><th>Contact</th><th>Budget</th><th>Purpose</th><th>Status</th><th>Score</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($customers as $customer): ?>
            <tr>
                <td><strong><?= e($customer['name']) ?></strong><br><small><?= e($customer['occupation']) ?></small></td>
                <td><?= e($customer['phone']) ?><br><small><?= e($customer['email']) ?></small></td>
                <td><?= e(money_range($customer['budget_min'], $customer['budget_max'])) ?></td>
                <td><?= e($customer['buying_purpose']) ?></td>
                <td><span class="badge <?= badge_class($customer['status']) ?>"><?= e($customer['status']) ?></span></td>
                <td><span class="score-ring" style="--score:<?= (int) ($customer['score'] ?? 0) ?>"><?= (int) ($customer['score'] ?? 0) ?>%</span></td>
                <td><a class="button secondary" href="/customers/view.php?id=<?= (int) $customer['id'] ?>">Open</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
