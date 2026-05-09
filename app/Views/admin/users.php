<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Directory | Trendy Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;500;700;800&family=Playfair+Display:wght@900&family=Outfit:wght@300;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/admin.css">
    <style>
        .admin-layout { display: flex; min-height: 100vh; background: var(--admin-bg); }
        .sidebar { width: 300px; background: var(--admin-sidebar); border-right: 1px solid var(--admin-border); padding: 3rem 2rem; position: sticky; top: 0; height: 100vh; }
        .brand { font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 900; color: var(--admin-accent); margin-bottom: 5rem; text-decoration: none; display: block; }
        .nav-item { display: flex; align-items: center; padding: 1.2rem 1.5rem; color: var(--admin-text-dim); text-decoration: none; border-radius: 15px; font-size: 0.85rem; font-weight: 600; transition: all 0.2s ease; margin-bottom: 0.5rem; }
        .nav-item:hover, .nav-item.active { background: rgba(212, 175, 55, 0.1); color: var(--admin-accent); }
        .content { flex: 1; padding: 4rem 5%; }
        .table-card { background: var(--admin-surface); border-radius: 30px; border: 1px solid var(--admin-border); padding: 0; overflow: hidden; }
        .btn-action { background: none; border: 1px solid var(--admin-border); color: var(--admin-text); padding: 0.5rem 1rem; border-radius: 10px; cursor: pointer; font-size: 0.7rem; font-weight: 700; transition: 0.3s; }
        .btn-action:hover { border-color: var(--admin-accent); color: var(--admin-accent); }
        .btn-delete { color: #ff4b2b; }
        .btn-delete:hover { border-color: #ff4b2b; color: white; background: #ff4b2b; }
    </style>
</head>
<body class="admin-body">
    <div class="admin-layout">
        <aside class="sidebar">
            <a href="<?php echo BASE_URL; ?>/admin" class="brand">TRENDY</a>
            <nav>
                <a href="<?php echo BASE_URL; ?>/admin" class="nav-item">Dashboard</a>
                <a href="<?php echo BASE_URL; ?>/admin/products" class="nav-item">Inventory</a>
                <a href="<?php echo BASE_URL; ?>/admin/orders" class="nav-item">Operations</a>
                <a href="<?php echo BASE_URL; ?>/admin/users" class="nav-item active">Personnel</a>
                <a href="<?php echo BASE_URL; ?>/admin/profile" class="nav-item">Security</a>
            </nav>
        </aside>

        <main class="content">
            <header class="dashboard-header" style="margin-bottom: 5rem;">
                <div>
                    <h1 class="font-editorial">PERSONNEL DIRECTORY</h1>
                    <p style="color: var(--admin-text-dim); margin-top: 0.5rem;">MANAGING ELITE ACCESS NODES</p>
                </div>
            </header>

            <div class="table-card">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>MEMBER</th>
                            <th>IDENTIFIER</th>
                            <th>ROLE</th>
                            <th>ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                            <tr>
                                <td style="display: flex; align-items: center; gap: 1.5rem;">
                                    <div style="width: 45px; height: 45px; border-radius: 50%; background: linear-gradient(45deg, #222, #444); display: flex; align-items: center; justify-content: center; font-weight: 900; color: var(--admin-accent);">
                                        <?php echo strtoupper(substr($u['full_name'], 0, 1)); ?>
                                    </div>
                                    <div>
                                        <div style="font-weight: 800; font-size: 1rem;"><?php echo $u['full_name']; ?></div>
                                        <div style="color: var(--admin-text-dim); font-size: 0.75rem;"><?php echo $u['email']; ?></div>
                                    </div>
                                </td>
                                <td class="font-tech" style="font-size: 0.7rem;">@<?php echo $u['username']; ?></td>
                                <td>
                                    <span class="status-pill <?php echo $u['role'] == 'admin' || $u['role'] == 'super_admin' ? 'status-completed' : 'status-pending'; ?>">
                                        <?php echo strtoupper($u['role']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div style="display: flex; gap: 1rem;">
                                        <?php if($u['role'] == 'customer'): ?>
                                            <form action="<?php echo BASE_URL; ?>/admin/users" method="POST">
                                                <input type="hidden" name="id" value="<?php echo $u['_id']; ?>">
                                                <input type="hidden" name="action" value="promote">
                                                <button type="submit" class="btn-action">PROMOTE</button>
                                            </form>
                                        <?php endif; ?>
                                        
                                        <?php if($u['role'] != 'super_admin' && $u['_id'] != $_SESSION['user_id']): ?>
                                            <form action="<?php echo BASE_URL; ?>/admin/users" method="POST" onsubmit="return confirm('EXTERMINATE THIS USER DATA?')">
                                                <input type="hidden" name="id" value="<?php echo $u['_id']; ?>">
                                                <input type="hidden" name="action" value="delete">
                                                <button type="submit" class="btn-action btn-delete">TERMINATE</button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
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
