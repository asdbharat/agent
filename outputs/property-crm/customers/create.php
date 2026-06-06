<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/csrf.php';
require_login();

$pageTitle = 'Add Customer';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $stmt = $pdo->prepare('INSERT INTO customers (name, phone, whatsapp, email, address, occupation, company, buying_purpose, budget_min, budget_max, stretch_budget, down_payment_ready, loan_required, monthly_income, existing_emi, property_type, bedrooms, preferred_locations, amenities, private_notes, status, assigned_agent) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
    $stmt->execute([
        trim($_POST['name']), trim($_POST['phone']), trim($_POST['whatsapp']), trim($_POST['email']), trim($_POST['address']),
        trim($_POST['occupation']), trim($_POST['company']), $_POST['buying_purpose'], $_POST['budget_min'] ?: null, $_POST['budget_max'] ?: null,
        $_POST['stretch_budget'] ?: null, isset($_POST['down_payment_ready']) ? 1 : 0, isset($_POST['loan_required']) ? 1 : 0,
        $_POST['monthly_income'] ?: null, $_POST['existing_emi'] ?: null, $_POST['property_type'], $_POST['bedrooms'] ?: null,
        trim($_POST['preferred_locations']), trim($_POST['amenities']), trim($_POST['private_notes']), 'New', current_user()['id'],
    ]);
    redirect('/customers/view.php?id=' . $pdo->lastInsertId());
}

include __DIR__ . '/../includes/header.php';
?>
<form class="card card-pad" method="post">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <div class="form-grid">
        <div class="field"><label>Name</label><input name="name" required></div>
        <div class="field"><label>Phone</label><input name="phone" required></div>
        <div class="field"><label>WhatsApp</label><input name="whatsapp"></div>
        <div class="field"><label>Email</label><input type="email" name="email"></div>
        <div class="field field-full"><label>Address</label><textarea name="address"></textarea></div>
        <div class="field"><label>Occupation</label><input name="occupation"></div>
        <div class="field"><label>Company</label><input name="company"></div>
        <div class="field"><label>Buying Purpose</label><select name="buying_purpose"><option>Self Living</option><option>Investment</option><option>Rental Income</option><option>Future Construction</option><option>Gift</option></select></div>
        <div class="field"><label>Property Type</label><select name="property_type"><option>Apartment</option><option>Villa</option><option>Plot</option><option>Commercial</option></select></div>
        <div class="field"><label>Budget Minimum</label><input type="number" name="budget_min"></div>
        <div class="field"><label>Budget Maximum</label><input type="number" name="budget_max"></div>
        <div class="field"><label>Stretch Budget</label><input type="number" name="stretch_budget"></div>
        <div class="field"><label>Bedrooms</label><input type="number" name="bedrooms" min="0"></div>
        <div class="field"><label>Monthly Income</label><input type="number" name="monthly_income"></div>
        <div class="field"><label>Existing EMI</label><input type="number" name="existing_emi"></div>
        <div class="field field-full"><label>Preferred Locations</label><input name="preferred_locations" placeholder="Madhapur, Gachibowli"></div>
        <div class="field field-full"><label>Amenities</label><input name="amenities" placeholder="School nearby, gated community, garden"></div>
        <div class="field"><label><input type="checkbox" name="down_payment_ready"> Down Payment Ready</label></div>
        <div class="field"><label><input type="checkbox" name="loan_required"> Loan Required</label></div>
        <div class="field field-full"><label>Agent Private Notes</label><textarea name="private_notes"></textarea></div>
    </div>
    <p><button type="submit">Save Customer</button></p>
</form>
<?php include __DIR__ . '/../includes/footer.php'; ?>
