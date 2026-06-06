<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
require_login();

$pageTitle = 'Properties';
$properties = $pdo->query('SELECT * FROM properties ORDER BY updated_at DESC LIMIT 80')->fetchAll();
include __DIR__ . '/../includes/header.php';
?>
<div class="toolbar">
    <h2>Property Inventory</h2>
    <a class="button" href="/properties/create.php">Add Property</a>
</div>
<div class="table-wrap">
    <table>
        <thead><tr><th>Project</th><th>Builder</th><th>Location</th><th>Type</th><th>Price</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($properties as $property): ?>
            <tr>
                <td><strong><?= e($property['project_name']) ?></strong><br><small><?= e($property['bedrooms']) ?> bedrooms · <?= e($property['area_sqft']) ?> sqft</small></td>
                <td><?= e($property['builder']) ?></td>
                <td><?= e($property['location']) ?></td>
                <td><?= e($property['property_type']) ?></td>
                <td><?= e(number_format((float) $property['price'])) ?></td>
                <td><span class="badge <?= badge_class($property['status']) ?>"><?= e($property['status']) ?></span></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
