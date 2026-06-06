<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/csrf.php';
require_role(['Admin', 'Manager', 'Sales Agent']);

$pageTitle = 'Add Property';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $stmt = $pdo->prepare('INSERT INTO properties (project_name, builder, property_type, location, price, area_sqft, bedrooms, amenities, description, brochure_path, status) VALUES (?,?,?,?,?,?,?,?,?,?,?)');
    $stmt->execute([
        trim($_POST['project_name']), trim($_POST['builder']), $_POST['property_type'], trim($_POST['location']),
        $_POST['price'], $_POST['area_sqft'], $_POST['bedrooms'], trim($_POST['amenities']),
        trim($_POST['description']), trim($_POST['brochure_path']), $_POST['status'],
    ]);
    redirect('/properties/index.php');
}
include __DIR__ . '/../includes/header.php';
?>
<form class="card card-pad" method="post">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <div class="form-grid">
        <div class="field"><label>Project Name</label><input name="project_name" required></div>
        <div class="field"><label>Builder</label><input name="builder" required></div>
        <div class="field"><label>Type</label><select name="property_type"><option>Apartment</option><option>Villa</option><option>Plot</option><option>Commercial</option></select></div>
        <div class="field"><label>Location</label><input name="location" required></div>
        <div class="field"><label>Price</label><input type="number" name="price" required></div>
        <div class="field"><label>Area Sqft</label><input type="number" name="area_sqft"></div>
        <div class="field"><label>Bedrooms</label><input type="number" name="bedrooms"></div>
        <div class="field"><label>Status</label><select name="status"><option>Available</option><option>Reserved</option><option>Booked</option><option>Sold</option></select></div>
        <div class="field field-full"><label>Amenities</label><input name="amenities"></div>
        <div class="field field-full"><label>Brochure Path</label><input name="brochure_path" placeholder="/uploads/brochures/file.pdf"></div>
        <div class="field field-full"><label>Description</label><textarea name="description"></textarea></div>
    </div>
    <p><button type="submit">Save Property</button></p>
</form>
<?php include __DIR__ . '/../includes/footer.php'; ?>
