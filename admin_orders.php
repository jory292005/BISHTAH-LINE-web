
<?php
session_start();
include "db.php";

$custom_result = $conn->query("
    SELECT co.*, u.first_name, u.last_name, u.email
    FROM custom_orders co
    LEFT JOIN users u ON co.user_id = u.id
    ORDER BY co.id DESC
");

$orders_result = $conn->query("
    SELECT o.*, u.first_name, u.last_name, u.email,
           GROUP_CONCAT(a.name SEPARATOR ', ') AS product_names
    FROM orders o
    LEFT JOIN users u ON o.user_id = u.id
    LEFT JOIN order_items oi ON o.id = oi.order_id
    LEFT JOIN abayas a ON oi.product_id = a.id
    GROUP BY o.id
    ORDER BY o.id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Panel - Bishtah Line</title>

<link rel="stylesheet" href="style1.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Alyamama:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

</head>

<body>
<input type="checkbox" id="menu-toggle">

<!-- ===== HEADER ===== -->
<header class="store-header">
    <div class="header-left">
        <a href="cartp.php" class="icon-btn"><i class="fa-solid fa-cart-shopping"></i></a>
        <a href="wishListp.php" class="icon-btn"><i class="fa-solid fa-heart"></i></a>
    </div>
    <div class="header-center">
        <h1>BISHTAH LINE</h1>
        <p>Admin Panel</p>
    </div>
    <div class="header-right">
        <label for="menu-toggle" class="menu-icon"><i class="fa-solid fa-bars"></i></label>
    </div>
</header>

<!-- ===== SIDEBAR ===== -->
<div class="sidebar">
    <label for="menu-toggle" class="close-btn"><i class="fa-solid fa-xmark"></i></label>
    <div class="profile-section">
        <img src="userr.png" class="profile-img">
        <div class="username">Admin</div>
    </div>
    <div class="sidebar-links">
        <hr><a href="homep.php">Home</a>
        <hr><a href="we.php">All Abayas</a>
        <hr><a href="admin_orders.php">Manage Orders</a>
        <hr><a href="managep.php">Manage Products</a><hr>
    </div>
    <div class="logout-section">
        <a href="logout.php" class="logout-btn">Log Out</a>
    </div>
</div>

<label for="menu-toggle" class="overlay"></label>

<!-- ===== TOAST ===== -->
<div class="admin-order-toast" id="adminToast">✅ Saved!</div>

<main class="admin-order-container">

    <!-- ===== WELCOME ===== -->
    <div class="admin-order-card">
        <h1 style="font-family:'Alyamama'; color:#333; margin:0 0 6px 0;">
            <i class="fa-solid fa-shield-halved" style="color:#7c90a5;"></i>
            Admin Dashboard
        </h1>
        <p style="color:#666; margin:0;">Manage all customer orders and custom designs.</p>
    </div>

    <!-- ===== STATS ===== -->
    <div class="admin-order-stats">
        <div class="admin-order-stat-card">
            <span class="admin-order-stat-number"><?php echo $custom_result->num_rows; ?></span>
            <div class="admin-order-stat-label">Custom Orders</div>
        </div>
        <div class="admin-order-stat-card">
            <span class="admin-order-stat-number"><?php echo $orders_result->num_rows; ?></span>
            <div class="admin-order-stat-label">Store Orders</div>
        </div>
        <div class="admin-order-stat-card">
            <?php
                $total_rev = $conn->query("SELECT SUM(total) as rev FROM orders")->fetch_assoc()['rev'] ?? 0;
            ?>
            <span class="admin-order-stat-number"><?php echo number_format($total_rev, 0); ?></span>
            <div class="admin-order-stat-label">Total Revenue (SAR)</div>
        </div>
        <div class="admin-order-stat-card">
            <?php
                $pending_custom = $conn->query("SELECT COUNT(*) as c FROM custom_orders WHERE status='In Progress'")->fetch_assoc()['c'] ?? 0;
                $pending_store  = $conn->query("SELECT COUNT(*) as c FROM orders WHERE status='Processing'")->fetch_assoc()['c'] ?? 0;
                $pending = $pending_custom + $pending_store;
            ?>
            <span class="admin-order-stat-number"><?php echo $pending; ?></span>
            <div class="admin-order-stat-label">Pending Orders</div>
        </div>
    </div>

    <!-- ================================================
         SECTION 1: Custom Orders
    ================================================ -->
    <div class="admin-order-card">
        <div class="admin-order-header-row">
            <h2 style="font-family:'Alyamama'; color:#0c263b; margin:0; font-size:1.4rem;">
                <i class="fa-solid fa-wand-sparkles" style="color:#7c90a5;"></i> Custom Orders
            </h2>
            <input type="text" class="admin-order-search-input" placeholder="🔍 Search customer..." oninput="filterTable('customTable', this.value)">
        </div>
        <div style="overflow:auto;">
            <table class="admin-order-table" id="customTable">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Preview</th>
                        <th>Design</th>
                        <th>Size</th>
                        <th>Color</th>
                        <th>Price</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $custom_result->data_seek(0);
                if ($custom_result->num_rows > 0):
                    while($row = $custom_result->fetch_assoc()):
                        $name = trim(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? ''));
                        if(empty($name)) $name = 'Guest';
                ?>
                    <tr class="admin-order-row">
                        <td style="font-weight:900; color:#7c90a5;">
                            #BISHT-<?php echo 9900 + (int)$row['id']; ?>
                        </td>
                        <td>
                            <div class="admin-order-customer-name"><?php echo htmlspecialchars($name); ?></div>
                            <div class="admin-order-customer-email"><?php echo htmlspecialchars($row['email'] ?? '-'); ?></div>
                        </td>
                        <td>
                            <img src="<?php echo htmlspecialchars($row['image'] ?? ''); ?>"
                                 style="width:50px;height:70px;border-radius:8px;object-fit:cover;"
                                 onerror="this.style.display='none'">
                        </td>
                        <td style="font-weight:700;"><?php echo htmlspecialchars($row['style'] ?? '-'); ?></td>
                        <td><span class="admin-order-size-badge"><?php echo htmlspecialchars($row['size'] ?? '-'); ?></span></td>
                        <td><?php echo htmlspecialchars($row['color'] ?? '-'); ?></td>
                        <td>
                            <form class="admin-order-price-form" onsubmit="savePrice(event, <?php echo $row['id']; ?>, 'custom')">
                                <input type="number" class="admin-order-price-input" name="price"
                                       value="<?php echo htmlspecialchars($row['price'] ?? ''); ?>"
                                       placeholder="SAR">
                                <button type="submit" class="admin-order-btn-save">Save</button>
                            </form>
                        </td>
                        <td>
                            <form onsubmit="saveStatus(event, <?php echo $row['id']; ?>, 'custom')">
                                <select class="admin-order-status-select" name="status">
                                    <option value="In Progress"      <?php echo ($row['status']??'') === 'In Progress'      ? 'selected' : ''; ?>>In Progress</option>
                                    <option value="Completed"        <?php echo ($row['status']??'') === 'Completed'        ? 'selected' : ''; ?>>Completed</option>
                                    <option value="Cash on Delivery" <?php echo ($row['status']??'') === 'Cash on Delivery' ? 'selected' : ''; ?>>Cash on Delivery</option>
                                </select>
                                <br><br>
                                <button type="submit" class="admin-order-btn-save">Update</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; else: ?>
                    <tr>
                        <td colspan="8" style="text-align:center;color:#999;padding:30px;">
                            No custom orders yet.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ================================================
         SECTION 2: Store Orders
    ================================================ -->
    <div class="admin-order-card">
        <div class="admin-order-header-row">
            <h2 style="font-family:'Alyamama'; color:#04101a; margin:0; font-size:1.4rem;">
                <i class="fa-solid fa-bag-shopping" style="color:#7c90a5;"></i> Store Orders
            </h2>
            <input type="text" class="admin-order-search-input" placeholder="🔍 Search customer..." oninput="filterTable('storeTable', this.value)">
        </div>
        <div style="overflow:auto;">
            <table class="admin-order-table" id="storeTable">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Products</th>
                        <th>City</th>
                        <th>District</th>
                        <th>Phone</th>
                        <th>Payment</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $orders_result->data_seek(0);
                if ($orders_result->num_rows > 0):
                    while($row = $orders_result->fetch_assoc()):
                        $name = trim(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? ''));
                        if(empty($name)) $name = 'Guest';
                ?>
                    <tr class="admin-order-row">
                        <td style="font-weight:900; color:#7c90a5;">
                            #ORD-<?php echo str_pad($row['id'], 4, '0', STR_PAD_LEFT); ?>
                        </td>
                        <td>
                            <div class="admin-order-customer-name"><?php echo htmlspecialchars($name); ?></div>
                            <div class="admin-order-customer-email"><?php echo htmlspecialchars($row['email'] ?? '-'); ?></div>
                        </td>
                        <td style="font-weight:600; max-width:180px; font-size:13px;">
                            <?php echo htmlspecialchars($row['product_names'] ?? '-'); ?>
                        </td>
                        <td><?php echo htmlspecialchars($row['city'] ?? '-'); ?></td>
                        <td><?php echo htmlspecialchars($row['district'] ?? '-'); ?></td>
                        <td><?php echo htmlspecialchars($row['phone'] ?? '-'); ?></td>
                        <td><?php echo htmlspecialchars($row['payment_method'] ?? '-'); ?></td>
                        <td style="font-weight:bold; color:#2c3e50;">
                            <?php echo number_format($row['total'], 2); ?> SAR
                        </td>
                        <td>
                            <form onsubmit="saveStatus(event, <?php echo $row['id']; ?>, 'store')">
                                <select class="admin-order-status-select" name="status">
                                    <option value="Processing" <?php echo ($row['status']??'') === 'Processing' ? 'selected' : ''; ?>>Processing</option>
                                    <option value="Completed"  <?php echo ($row['status']??'') === 'Completed'  ? 'selected' : ''; ?>>Completed</option>
                                    <option value="Cancelled"  <?php echo ($row['status']??'') === 'Cancelled'  ? 'selected' : ''; ?>>Cancelled</option>
                                </select>
                                <br><br>
                                <button type="submit" class="admin-order-btn-save">Update</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; else: ?>
                    <tr>
                        <td colspan="9" style="text-align:center;color:#999;padding:30px;">
                            No store orders yet.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</main>

<!-- ===== FOOTER ===== -->
<footer class="footer">
    <div class="footer-content">
        <div class="footer-links">
            <a href="https://www.instagram.com/bishtah_line" target="_blank">
                <i class="fab fa-instagram"></i> Instagram
            </a>
            <a href="contactp.php">Contact us</a>
        </div>
        <p class="copyright">© 2026 All rights reserved</p>
    </div>
</footer>

<script>
/* ===== TOAST ===== */
function showToast(msg){
    const t = document.getElementById('adminToast');
    t.textContent = msg;
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 2500);
}

/* ===== SAVE PRICE ===== */
function savePrice(e, id, type){
    e.preventDefault();
    const form  = e.target;
    const price = form.querySelector('[name="price"]').value;
    fetch('admin_update.php', {
        method: 'POST',
        headers: {'Content-Type':'application/x-www-form-urlencoded'},
        body: `action=update_price&id=${id}&type=${type}&price=${encodeURIComponent(price)}`
    })
    .then(r => r.text())
    .then(() => showToast('✅ Price saved!'))
    .catch(() => showToast('❌ Error saving price'));
}

/* ===== SAVE STATUS ===== */
function saveStatus(e, id, type){
    e.preventDefault();
    const form   = e.target;
    const status = form.querySelector('[name="status"]').value;
    fetch('admin_update.php', {
        method: 'POST',
        headers: {'Content-Type':'application/x-www-form-urlencoded'},
        body: `action=update_status&id=${id}&type=${type}&status=${encodeURIComponent(status)}`
    })
    .then(r => r.text())
    .then(() => showToast('✅ Status updated!'))
    .catch(() => showToast('❌ Error updating status'));
}

/* ===== SEARCH FILTER ===== */
function filterTable(tableId, query){
    const rows = document.querySelectorAll(`#${tableId} tbody tr`);
    const q = query.toLowerCase();
    rows.forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
}
</script>

</body>
</html>
