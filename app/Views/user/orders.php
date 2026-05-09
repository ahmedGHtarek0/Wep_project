<?php include dirname(__DIR__) . '/layout/header.php'; ?>

<div style="padding: 15rem 8% 10rem; max-width: 1400px; margin: 0 auto;">
    <div style="text-align: center; margin-bottom: 10rem;">
        <span class="font-tech" style="color: var(--primary); letter-spacing: 5px; font-size: 0.7rem; display: block; margin-bottom: 2rem;">ACQUISITION HISTORY</span>
        <h1 style="font-family: 'Playfair Display', serif; font-size: clamp(3rem, 8vw, 6rem); font-weight: 900;">MY ORDERS</h1>
    </div>

    <?php if (empty($orders)): ?>
        <div style="background: var(--surface); padding: 10rem; border-radius: 40px; border: 1px solid var(--border); text-align: center;">
            <p style="color: var(--text-dim); font-size: 1.2rem; letter-spacing: 2px;">YOU HAVE NO PREVIOUS ACQUISITIONS</p>
            <a href="<?php echo BASE_URL; ?>/shop" class="btn-elite" style="margin-top: 4rem; display: inline-block;">Browse Collections</a>
        </div>
    <?php else: ?>
        <div style="display: grid; gap: 3rem;">
            <?php foreach ($orders as $o): ?>
                <div style="background: var(--surface); border: 1px solid var(--border); border-radius: 40px; padding: 4rem; transition: 0.3s;" onmouseover="this.style.borderColor='var(--primary)'" onmouseout="this.style.borderColor='var(--border)'">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4rem;">
                        <div>
                            <span style="color: var(--primary); font-weight: 900; letter-spacing: 3px; font-size: 1.2rem;">#<?php echo strtoupper(substr($o['_id'], -8)); ?></span>
                            <p style="color: var(--text-dim); font-size: 0.8rem; margin-top: 1rem;"><?php echo date('F d, Y | H:i', strtotime($o['created_at'])); ?></p>
                        </div>
                        <div style="text-align: right;">
                            <p style="font-size: 2.5rem; font-weight: 900; color: white;">$<?php echo $o['total']; ?></p>
                            <a href="<?php echo BASE_URL; ?>/order/<?php echo $o['_id']; ?>" style="color: var(--primary); text-decoration: none; font-size: 0.7rem; font-weight: 900; letter-spacing: 2px; margin-top: 1rem; display: block; text-transform: uppercase;">View Details →</a>
                        </div>
                    </div>

                    <!-- Progress Bar -->
                    <div style="margin-bottom: 1rem;">
                        <div style="height: 4px; background: #1a1a1a; border-radius: 10px; position: relative;">
                            <?php 
                                $progress = 25;
                                if($o['status'] == 'Shipped') $progress = 75;
                                elseif($o['status'] == 'Delivered') $progress = 100;
                                elseif($o['status'] == 'Preparing') $progress = 50;
                            ?>
                            <div style="width: <?php echo $progress; ?>%; height: 100%; background: var(--primary); border-radius: 10px; box-shadow: 0 0 15px var(--primary);"></div>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-top: 2rem; font-size: 0.6rem; font-weight: 800; letter-spacing: 2px; color: var(--text-dim);">
                            <span style="<?php echo $progress >= 25 ? 'color: white;' : ''; ?>">CONFIRMED</span>
                            <span style="<?php echo $progress >= 50 ? 'color: white;' : ''; ?>">PREPARING</span>
                            <span style="<?php echo $progress >= 75 ? 'color: white;' : ''; ?>">SHIPPED</span>
                            <span style="<?php echo $progress >= 100 ? 'color: white;' : ''; ?>">DELIVERED</span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include dirname(__DIR__) . '/layout/footer.php'; ?>
