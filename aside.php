<?php
$current_page = basename($_SERVER['PHP_SELF']);

$menu_items = [
    'dashboard.php' => ['icon' => 'fas fa-house', 'label' => 'Dashboard'],
    'add_transaction.php' => ['icon' => 'fas fa-plus-circle', 'label' => 'Add Transaction'],
    'history.php' => ['icon' => 'fas fa-clock-rotate-left', 'label' => 'Transaction History'],
    'income.php' => ['icon' => 'fas fa-arrow-trend-up', 'label' => 'Income'],
    'expense.php' => ['icon' => 'fas fa-arrow-trend-down', 'label' => 'Expense'],
];
?>

<!-- Mobile Toggle -->
<button class="menu-toggle" onclick="toggleSidebar()">
    <i class="fas fa-bars"></i>
</button>

<aside class="sidebar" id="sidebar">

    <div>
        <div class="brand-box">
            <div class="brand-icon">
                <i class="fas fa-wallet"></i>
            </div>
            <div>
                <h4>Budget Manager</h4>
                <p>Track your money</p>
            </div>
        </div>

        <div class="profile-card">
            <div class="profile-avatar">
                <?php echo strtoupper(substr($username, 0, 1)); ?>
            </div>
            <h5><?php echo htmlspecialchars($username); ?></h5>
            <p>Welcome back</p>
        </div>

        <div class="menu-links">
            <?php foreach ($menu_items as $file => $item): ?>
                <a href="<?php echo $file; ?>" class="<?php echo ($current_page == $file) ? 'active' : ''; ?>">
                    <i class="<?php echo $item['icon']; ?>"></i>
                    <?php echo $item['label']; ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <a href="logout.php" class="logout-btn">
        <i class="fas fa-sign-out-alt"></i> Logout
    </a>

</aside>