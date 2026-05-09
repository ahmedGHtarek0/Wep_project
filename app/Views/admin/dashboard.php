<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enterprise Analytics | Trendy Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;500;700;800&family=Playfair+Display:wght@900&family=Outfit:wght@300;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/admin.css">
    <style>
        .admin-layout { display: flex; min-height: 100vh; background: var(--admin-bg); }
        .sidebar { width: 300px; background: var(--admin-sidebar); border-right: 1px solid var(--admin-border); padding: 3rem 2rem; position: sticky; top: 0; height: 100vh; }
        .brand { font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 900; color: var(--admin-accent); margin-bottom: 5rem; text-decoration: none; display: block; }
        .nav-item { display: flex; align-items: center; padding: 1.2rem 1.5rem; color: var(--admin-text-dim); text-decoration: none; border-radius: 15px; font-size: 0.85rem; font-weight: 600; transition: all 0.2s ease; margin-bottom: 0.5rem; }
        .nav-item:hover, .nav-item.active { background: rgba(212, 175, 55, 0.1); color: var(--admin-accent); }
        .content { flex: 1; padding: 4rem 5%; }
        
        .hero-widget { 
            background: linear-gradient(135deg, rgba(212, 175, 55, 0.2) 0%, rgba(0,0,0,0) 100%);
            border: 1px solid var(--admin-border); border-radius: 40px; padding: 4rem; margin-bottom: 4rem;
            display: flex; justify-content: space-between; align-items: center;
        }
    </style>
</head>
<body class="admin-body">
    <div class="admin-layout">
        <aside class="sidebar">
            <a href="<?php echo BASE_URL; ?>/admin" class="brand">TRENDY</a>
            <nav>
                <a href="<?php echo BASE_URL; ?>/admin" class="nav-item active">Dashboard</a>
                <a href="<?php echo BASE_URL; ?>/admin/products" class="nav-item">Inventory</a>
                <a href="<?php echo BASE_URL; ?>/admin/orders" class="nav-item">Operations</a>
                <a href="<?php echo BASE_URL; ?>/admin/users" class="nav-item">Personnel</a>
                <a href="<?php echo BASE_URL; ?>/admin/profile" class="nav-item">Security</a>
                <a href="<?php echo BASE_URL; ?>/logout" class="nav-item" style="margin-top: 5rem; color: #ff4b2b;">Terminal Exit</a>
            </nav>
        </aside>

        <main class="content">
            <header class="dashboard-header">
                <div>
                    <h1 class="font-editorial">SYSTEM OVERVIEW</h1>
                    <p style="color: var(--admin-text-dim); margin-top: 0.5rem;">REAL-TIME ENTERPRISE FEED</p>
                </div>
                <div class="liquid-glass" style="padding: 1rem 2rem; border-radius: 100px; display: flex; align-items: center; gap: 1rem;">
                    <div style="width: 8px; height: 8px; background: #00ff88; border-radius: 50%; box-shadow: 0 0 10px #00ff88;"></div>
                    <span class="font-tech" style="font-size: 0.6rem;">NODE STATUS: OPTIMAL</span>
                </div>
            </header>

            <div class="hero-widget">
                <div>
                    <h2 style="font-size: 3rem; margin-bottom: 1rem;">Command Center</h2>
                    <p style="color: var(--admin-text-dim);">Real-time system analytics and operational control.</p>
                </div>
                <a href="<?php echo BASE_URL; ?>/admin/products" class="btn-magnetic" style="background: white; color: black; padding: 1rem 2.5rem;">New Deployment</a>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <h4>TOTAL REVENUE</h4>
                    <div class="value">$<?php echo number_format($stats['revenue'] ?? 0, 2); ?></div>
                    <span class="trend">+14.2% from last month</span>
                </div>
                <div class="stat-card">
                    <h4>ACTIVE ORDERS</h4>
                    <div class="value"><?php echo $stats['total_orders'] ?? 0; ?></div>
                    <span class="trend">SYSTEM LOGS</span>
                </div>
                <div class="stat-card">
                    <h4>PENDING FULFILLMENT</h4>
                    <div class="value"><?php echo $stats['pending_orders'] ?? 0; ?></div>
                    <span class="trend" style="color: var(--admin-accent);">NEEDS ATTENTION</span>
                </div>
                <div class="stat-card">
                    <h4>SYSTEM NODES</h4>
                    <div class="value">ACTIVE</div>
                    <span class="trend">SECURE</span>
                </div>
            </div>
        </main>
    </div>
</body>
</html>

