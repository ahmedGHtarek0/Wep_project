<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Vault | Trendy Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;500;700;800&family=Playfair+Display:wght@900&family=Outfit:wght@300;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/admin.css">
    <style>
        .admin-layout { display: flex; min-height: 100vh; background: var(--admin-bg); }
        .sidebar { width: 300px; background: var(--admin-sidebar); border-right: 1px solid var(--admin-border); padding: 3rem 2rem; position: sticky; top: 0; height: 100vh; }
        .brand { font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 900; color: var(--admin-accent); margin-bottom: 5rem; text-decoration: none; display: block; }
        .nav-item { display: flex; align-items: center; padding: 1.2rem 1.5rem; color: var(--admin-text-dim); text-decoration: none; border-radius: 15px; font-size: 0.85rem; font-weight: 600; transition: all 0.2s ease; margin-bottom: 0.5rem; }
        .nav-item:hover, .nav-item.active { background: rgba(212, 175, 55, 0.1); color: var(--admin-accent); }
        .content { flex: 1; padding: 4rem 5%; }
        .form-card { background: var(--admin-surface); border-radius: 30px; border: 1px solid var(--admin-border); padding: 3rem; margin-bottom: 4rem; }
        input, textarea { width: 100%; padding: 1.2rem; background: rgba(0,0,0,0.3); border: 1px solid var(--admin-border); border-radius: 15px; color: white; margin-bottom: 1.5rem; outline: none; transition: border 0.3s; }
        input:focus { border-color: var(--admin-accent); }
        .table-card { background: var(--admin-surface); border-radius: 30px; border: 1px solid var(--admin-border); padding: 0; overflow: hidden; }
        .btn-add { background: var(--admin-accent); color: #000; border: none; padding: 1rem 3rem; border-radius: 100px; font-weight: 900; cursor: pointer; transition: all 0.3s; }
        .btn-add:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(212, 175, 55, 0.2); }
    </style>
</head>

<body>
    <div class="admin-layout">
        <aside class="sidebar">
            <a href="<?php echo BASE_URL; ?>/admin" class="brand">TRENDY ELITE</a>
            <a href="<?php echo BASE_URL; ?>/admin" class="nav-item">Dashboard</a>
            <a href="<?php echo BASE_URL; ?>/admin/products" class="nav-item active">Inventory</a>
            <a href="<?php echo BASE_URL; ?>/admin/orders" class="nav-item">Orders</a>
            <a href="<?php echo BASE_URL; ?>/admin/users" class="nav-item">Users</a>
            <a href="<?php echo BASE_URL; ?>/admin/profile" class="nav-item">Profile Settings</a>
        </aside>

        <main class="content">
            <div style="margin-bottom: 4rem; display: flex; justify-content: space-between; align-items: center;">
                <h1 style="font-size: 2.5rem; font-weight: 800;">Inventory Vault</h1>
            </div>

            <div class="form-card">
                <h3 style="margin-bottom: 2rem;"><?php echo $editProduct ? 'EDIT ITEM' : 'ADD LUXURY ITEM'; ?></h3>
                <form action="<?php echo BASE_URL; ?>/admin/products" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="<?php echo $editProduct ? 'update' : 'add'; ?>">
                    <?php if ($editProduct): ?>
                        <input type="hidden" name="id" value="<?php echo $editProduct['_id']; ?>">
                        <input type="hidden" name="current_image" value="<?php echo $editProduct['image']; ?>">
                    <?php endif; ?>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                        <input type="text" name="name" value="<?php echo $editProduct['name'] ?? ''; ?>" placeholder="Item Title" required>
                        <input type="text" name="category" value="<?php echo $editProduct['category_name'] ?? ''; ?>" placeholder="Category" required>
                        <input type="number" name="price" value="<?php echo $editProduct['price'] ?? ''; ?>" placeholder="Price ($)" required>
                        <input type="number" name="stock" value="<?php echo $editProduct['stock'] ?? ''; ?>" placeholder="Stock Units" required>
                    </div>
                    <input type="file" name="image" style="padding: 1rem;">
                    <textarea name="description" rows="5" placeholder="Luxury Description"><?php echo $editProduct['description'] ?? ''; ?></textarea>
                    
                    <button type="submit" class="btn-add">
                        <?php echo $editProduct ? 'SAVE CHANGES' : 'DEPLOY PIECE'; ?>
                    </button>
                    <?php if ($editProduct): ?><a href="/admin/products" style="color: grey; margin-left: 20px;">Cancel</a><?php endif; ?>
                </form>
            </div>

            <div class="table-card">
                <table style="width: 100%;">
                    <thead>
                        <tr>
                            <th>ITEM</th>
                            <th>CATEGORY</th>
                            <th>RESERVE</th>
                            <th>PRICE</th>
                            <th>ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $p): ?>
                            <tr>
                                <td style="display: flex; align-items: center; gap: 1.5rem;">
                                    <img src="<?php echo BASE_URL; ?>/assets/images/<?php echo $p['image']; ?>" style="width: 50px; height: 50px; border-radius: 12px; object-fit: cover; border: 1px solid #333;">
                                    <span style="font-weight: 700;"><?php echo $p['name']; ?></span>
                                </td>
                                <td><span style="color: grey; font-size: 0.8rem;"><?php echo strtoupper($p['category_name']); ?></span></td>
                                <td><strong><?php echo $p['stock']; ?></strong> UNITS</td>
                                <td style="color: var(--primary); font-weight: 900;">$<?php echo $p['price']; ?></td>
                                <td>
                                    <a href="<?php echo BASE_URL; ?>/admin/products?edit=<?php echo $p['_id']; ?>" style="color: white; text-decoration: none; margin-right: 1.5rem; font-weight: 700;">EDIT</a>
                                    <form action="<?php echo BASE_URL; ?>/admin/products" method="POST" style="display:inline;">
                                        <input type="hidden" name="id" value="<?php echo $p['_id']; ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <button type="submit" style="color: #ff4b2b; border: none; background: none; cursor: pointer; font-weight: 700;">DELETE</button>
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
