<aside class="sidebar" data-sidebar>
    <a class="brand" href="/dashboard.php">
        <span class="brand-mark">PS</span>
        <span>Property CRM</span>
    </a>
    <nav class="nav">
        <a class="<?= active_nav('dashboard') ?>" href="/dashboard.php">Dashboard</a>
        <a class="<?= active_nav('customers') ?>" href="/customers/index.php">Customers</a>
        <a class="<?= active_nav('properties') ?>" href="/properties/index.php">Properties</a>
        <a class="<?= active_nav('followups') ?>" href="/followups/index.php">Follow-ups</a>
        <a class="<?= active_nav('reports') ?>" href="/reports/index.php">Reports</a>
    </nav>
    <div class="sidebar-footer">
        <a href="/logout.php">Logout</a>
    </div>
</aside>
