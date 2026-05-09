<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Profile | Trendy Elite</title>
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
        .content { padding: 3rem 10%; }
        .profile-card { background: var(--surface); border-radius: 32px; border: 1px solid var(--border); padding: 4rem; text-align: center; }
        .avatar-container { position: relative; width: 140px; height: 140px; margin: 0 auto 3rem; }
        .avatar { width: 100%; height: 100%; border-radius: 50%; object-fit: cover; border: 3px solid var(--primary); padding: 5px; }
        .badge { background: var(--primary); color: #000; padding: 0.4rem 1rem; border-radius: 12px; font-weight: 900; font-size: 0.7rem; position: absolute; bottom: -10px; left: 50%; transform: translateX(-50%); }
        input { width: 100%; padding: 1.2rem; background: #000; border: 1px solid #222; border-radius: 15px; color: white; margin-bottom: 1.5rem; outline: none; }
        input:focus { border-color: var(--primary); }
    </style>
</head>
<body>
    <div class="admin-layout">
        <aside class="sidebar">
            <a href="<?php echo BASE_URL; ?>/admin" class="brand">TRENDY ELITE</a>
            <a href="<?php echo BASE_URL; ?>/admin" class="nav-item">Dashboard</a>
            <a href="<?php echo BASE_URL; ?>/admin/products" class="nav-item">Inventory</a>
            <a href="<?php echo BASE_URL; ?>/admin/orders" class="nav-item">Orders</a>
            <a href="<?php echo BASE_URL; ?>/admin/profile" class="nav-item active">Profile Settings</a>
        </aside>

        <main class="content">
            <div class="profile-card">
                <form action="<?php echo BASE_URL; ?>/admin/profile" method="POST" enctype="multipart/form-data">
                    <div class="avatar-container">
                        <img src="<?php echo BASE_URL; ?>/assets/images/<?php echo $admin['avatar'] ?? 'sample.jpg'; ?>" class="avatar">
                        <span class="badge">SUPER ADMIN</span>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; text-align: left;">
                        <div>
                            <label style="color: var(--text-dim); font-size: 0.8rem; margin-bottom: 0.8rem; display: block;">FULL NAME</label>
                            <input type="text" name="full_name" value="<?php echo $admin['full_name']; ?>">
                        </div>
                        <div>
                            <label style="color: var(--text-dim); font-size: 0.8rem; margin-bottom: 0.8rem; display: block;">CONTACT EMAIL</label>
                            <input type="email" name="email" value="<?php echo $admin['email']; ?>">
                        </div>
                        <div>
                            <label style="color: var(--text-dim); font-size: 0.8rem; margin-bottom: 0.8rem; display: block;">CHANGE PASSWORD</label>
                            <input type="password" name="password" placeholder="Leave blank to keep current">
                        </div>
                        <div>
                            <label style="color: var(--text-dim); font-size: 0.8rem; margin-bottom: 0.8rem; display: block;">AVATAR UPLOAD</label>
                            <input type="file" name="avatar" style="padding: 1rem;">
                        </div>
                    </div>

                    <button type="submit" style="background: var(--primary); color: black; font-weight: 900; border: none; padding: 1.5rem 4rem; border-radius: 50px; cursor: pointer; margin-top: 3rem; box-shadow: 0 10px 30px rgba(212, 175, 55, 0.4);">
                        SAVE ELITE SETTINGS
                    </button>
                </form>

                <div style="margin-top: 5rem; border-top: 1px solid #222; padding-top: 3rem; text-align: left;">
                    <h3 style="margin-bottom: 2rem;">Activity Security Log</h3>
                    <p style="color: grey; font-size: 0.8rem;">Last Login: <?php echo date('F j, Y, g:i a'); ?></p>
                    <p style="color: grey; font-size: 0.8rem;">IP Bound: <?php echo $_SERVER['REMOTE_ADDR']; ?></p>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
