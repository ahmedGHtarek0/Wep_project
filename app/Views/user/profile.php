<?php include dirname(__DIR__) . '/layout/header.php'; ?>

<div style="padding: 15rem 8% 10rem; max-width: 1400px; margin: 0 auto;">
    <div style="display: grid; grid-template-columns: 350px 1fr; gap: 8rem;">
        
        <!-- Sidebar Navigation -->
        <aside>
            <div style="background: var(--surface); border: 1px solid var(--border); border-radius: 30px; padding: 3rem; text-align: center;">
                <div style="width: 120px; height: 120px; border-radius: 50%; border: 2px solid var(--primary); margin: 0 auto 2rem; overflow: hidden; background: #000;">
                    <img src="<?php echo BASE_URL; ?>/assets/images/<?php echo $user['avatar'] ?? 'sample.jpg'; ?>" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <h2 style="font-size: 1.5rem; font-weight: 800; margin-bottom: 0.5rem;"><?php echo $user['full_name']; ?></h2>
                <p style="color: var(--text-dim); font-size: 0.8rem; letter-spacing: 2px;">ELITE MEMBER</p>
                
                <div style="margin-top: 4rem; text-align: left; display: grid; gap: 1.5rem;">
                    <a href="<?php echo BASE_URL; ?>/orders" style="text-decoration: none; color: var(--primary); font-weight: 800; font-size: 0.8rem; letter-spacing: 1px;">ACQUISITION HISTORY</a>
                    <a href="#settings" style="text-decoration: none; color: var(--text-dim); font-weight: 600; font-size: 0.8rem; letter-spacing: 1px;">PROFILE SETTINGS</a>
                    <a href="<?php echo BASE_URL; ?>/logout" style="text-decoration: none; color: #ff4b2b; font-weight: 800; font-size: 0.8rem; letter-spacing: 1px; margin-top: 2rem;">SIGN OUT</a>
                </div>
            </div>
        </aside>

        <!-- Main Profile Content -->
        <main>
            <!-- Order History with Progress Bar -->
            <section id="orders" style="margin-bottom: 8rem;">
                <h1 style="font-family: 'Playfair Display', serif; font-size: 4rem; font-weight: 900; margin-bottom: 4rem;">Order History</h1>
                
                <?php if (empty($orders)): ?>
                    <div style="background: var(--surface); padding: 5rem; border-radius: 30px; border: 1px solid var(--border); text-align: center;">
                        <p style="color: var(--text-dim);">You haven't acquired any pieces yet.</p>
                        <a href="<?php echo BASE_URL; ?>/shop" style="color: var(--primary); display:block; margin-top:2rem; font-weight:800; text-decoration:none;">BROWSE COLLECTIONS</a>
                    </div>
                <?php else: ?>
                    <?php foreach ($orders as $o): ?>
                        <div style="background: var(--surface); border: 1px solid var(--border); border-radius: 30px; padding: 3rem; margin-bottom: 3rem;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 3rem;">
                                <div>
                                    <span style="color: var(--primary); font-weight: 900; letter-spacing: 2px;">#<?php echo strtoupper(substr($o['_id'], -8)); ?></span>
                                    <p style="color: var(--text-dim); font-size: 0.8rem; margin-top: 0.5rem;"><?php echo date('F d, Y', strtotime($o['created_at'])); ?></p>
                                </div>
                                <div style="text-align: right;">
                                    <p style="font-size: 1.5rem; font-weight: 900;">$<?php echo $o['total']; ?></p>
                                </div>
                            </div>

                            <!-- Apple-style Progress Bar -->
                            <div style="margin-bottom: 2rem;">
                                <div style="height: 6px; background: #222; border-radius: 10px; position: relative;">
                                    <?php 
                                        $progress = 25;
                                        if($o['status'] == 'Shipped') $progress = 75;
                                        if($o['status'] == 'Delivered') $progress = 100;
                                    ?>
                                    <div style="width: <?php echo $progress; ?>%; height: 100%; background: var(--primary); border-radius: 10px; box-shadow: 0 0 15px var(--primary);"></div>
                                </div>
                                <div style="display: flex; justify-content: space-between; margin-top: 1.5rem; font-size: 0.65rem; font-weight: 800; letter-spacing: 1px; color: var(--text-dim);">
                                    <span style="<?php echo $progress >= 25 ? 'color: white;' : ''; ?>">CONFIRMED</span>
                                    <span style="<?php echo $progress >= 50 ? 'color: white;' : ''; ?>">PREPARING</span>
                                    <span style="<?php echo $progress >= 75 ? 'color: white;' : ''; ?>">SHIPPED</span>
                                    <span style="<?php echo $progress >= 100 ? 'color: white;' : ''; ?>">DELIVERED</span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </section>

            <!-- Profile Settings -->
            <section id="settings" style="background: var(--surface); border: 1px solid var(--border); border-radius: 30px; padding: 4rem;">
                <h2 style="font-size: 2rem; font-weight: 800; margin-bottom: 3rem;">Security & Personal</h2>
                <form action="<?php echo BASE_URL; ?>/profile" method="POST" enctype="multipart/form-data">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
                        <input type="text" name="full_name" value="<?php echo $user['full_name']; ?>" placeholder="Full Name" style="width: 100%; padding: 1.2rem; background: #000; border: 1px solid #333; border-radius: 15px; color: white;">
                        <input type="email" name="email" value="<?php echo $user['email']; ?>" placeholder="Email Address" style="width: 100%; padding: 1.2rem; background: #000; border: 1px solid #333; border-radius: 15px; color: white;">
                    </div>
                    <input type="password" name="password" placeholder="New Password (leave blank to keep)" style="width: 100%; padding: 1.2rem; background: #000; border: 1px solid #333; border-radius: 15px; color: white; margin-bottom: 2rem;">
                    <input type="file" name="avatar" style="padding: 1rem; color: var(--text-dim);">
                    <button type="submit" class="btn-elite" style="width: 100%; margin-top: 3rem;">SAVE ELITE PROFILE</button>
                </form>
            </section>
        </main>
    </div>
</div>

<?php include dirname(__DIR__) . '/layout/footer.php'; ?>
