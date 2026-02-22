<?php
if (!isset($active)) $active = '';
?>
<div class="col-md-3 col-lg-2 sidebar">
    <div class="brand">
        <i class="fas fa-cog"></i> Admin Panel
    </div>
    <a href="admin_dashboard.php" class="<?php echo $active === 'dashboard' ? 'active' : ''; ?>"><i class="fas fa-chart-line"></i> Dashboard</a>
    <a href="admin.php" class="<?php echo $active === 'phones' ? 'active' : ''; ?>"><i class="fas fa-mobile-alt"></i> Manage Phones</a>
    <a href="admin_orders.php" class="<?php echo $active === 'orders' ? 'active' : ''; ?>"><i class="fas fa-shopping-cart"></i> Orders</a>
    <a href="admin_customers.php" class="<?php echo $active === 'customers' ? 'active' : ''; ?>"><i class="fas fa-users"></i> Customers</a>
    <hr style="border-color: rgba(255, 255, 255, 0.2); margin: 20px 0;">
    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>
