<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Elite Order Control | Trendy Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/admin.css">
    <style>
        :root { --primary: #d4af37; --bg: #050505; --surface: #0f0f0f; --border: rgba(255, 255, 255, 0.08); --text-dim: #888888; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); color: white; margin: 0; }
        .admin-layout { display: grid; grid-template-columns: 280px 1fr; min-height: 100vh; }
        .sidebar { background: var(--surface); border-right: 1px solid var(--border); padding: 2.5rem; }
        .brand { font-size: 1.8rem; font-weight: 800; color: var(--primary); margin-bottom: 4rem; text-decoration: none; display: block; }
        .nav-item { display: block; padding: 1rem; color: var(--text-dim); text-decoration: none; border-radius: 12px; transition: 0.3s; margin-bottom: 0.5rem; }
        .nav-item:hover, .nav-item.active { background: rgba(255,255,255,0.03); color: white; }
        .content { padding: 3rem 5%; }
        .panel { background: var(--surface); border-radius: 24px; border: 1px solid var(--border); padding: 2.5rem; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 1.2rem; color: var(--text-dim); filter: uppercase; font-size: 0.75rem; letter-spacing: 1px; border-bottom: 1px solid var(--border); }
        td { padding: 1.2rem; border-bottom: 1px solid var(--border); font-size: 0.9rem; }
        .status-select { background: #000; color: var(--primary); border: 1px solid #333; padding: 0.5rem; border-radius: 8px; font-weight: 700; font-size: 0.8rem; }
        .btn-delete { background: none; border: none; color: #ff4b2b; cursor: pointer; font-weight: 800; font-size: 0.8rem; }
    </style>
</head>
<body>
    <div class="admin-layout">
        <aside class="sidebar">
            <a href="<?php echo BASE_URL; ?>/admin" class="brand">TRENDY ELITE</a>
            <a href="<?php echo BASE_URL; ?>/admin" class="nav-item">Dashboard</a>
            <a href="<?php echo BASE_URL; ?>/admin/products" class="nav-item">Inventory</a>
            <a href="<?php echo BASE_URL; ?>/admin/orders" class="nav-item active">Orders</a>
        </aside>

        <main class="content">
            <div style="margin-bottom: 4rem;">
                <h1 style="font-size: 2.5rem; font-weight: 800;">Detailed Order Control</h1>
                <p style="color: var(--text-dim);">Manage luxury transactions and shipping status.</p>
            </div>

            <div class="panel">
                <table>
                    <thead>
                        <tr>
                            <th>ORDER ID</th>
                            <th>CUSTOMER</th>
                            <th>ITEMS</th>
                            <th>STATUS</th>
                            <th>TOTAL</th>
                            <th>ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $o): ?>
                            <tr>
                                <td style="font-weight: 800; color: var(--primary);">#<?php echo substr($o['_id'], -6); ?></td>
                                <td>
                                    <div style="font-weight: 700;"><?php echo $o['customer_name']; ?></div>
                                    <div style="font-size: 0.75rem; color: var(--text-dim);"><?php echo count($o['items']); ?> items</div>
                                </td>
                                <td>
                                    <?php foreach ($o['items'] as $it): ?>
                                        <div style="font-size: 0.75rem;"><?php echo $it['name']; ?> (<?php echo $it['size']; ?>)</div>
                                    <?php endforeach; ?>
                                </td>
                                <td>
                                    <form action="<?php echo BASE_URL; ?>/admin/orders" method="POST" style="display: flex; gap: 0.5rem; align-items: center;">
                                        <input type="hidden" name="id" value="<?php echo $o['_id']; ?>">
                                        <input type="hidden" name="action" value="update_status">
                                        <select name="status" class="status-select" onchange="this.form.submit()">
                                            <option value="Pending" <?php echo $o['status'] == 'Pending Confirmation' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="Shipped" <?php echo $o['status'] == 'Shipped' ? 'selected' : ''; ?>>Shipped</option>
                                            <option value="Delivered" <?php echo $o['status'] == 'Delivered' ? 'selected' : ''; ?>>Delivered</option>
                                            <option value="Cancelled" <?php echo $o['status'] == 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                        </select>
                                    </form>
                                </td>
                                <td style="font-weight: 900; font-size: 1.1rem; color: var(--primary);">$<?php echo $o['total']; ?></td>
                                <td>
                                    <form action="<?php echo BASE_URL; ?>/admin/orders" method="POST" onsubmit="return confirm('Erase this order permanently?')">
                                        <input type="hidden" name="id" value="<?php echo $o['_id']; ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <button type="submit" class="btn-delete">DELETE</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
