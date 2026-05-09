<?php include dirname(__DIR__) . '/layout/header.php'; ?>

<div style="padding: 15rem 8% 10rem; max-width: 1200px; margin: 0 auto;">
    <a href="<?php echo BASE_URL; ?>/orders" style="color: var(--text-dim); text-decoration: none; font-size: 0.8rem; font-weight: 800; letter-spacing: 2px; margin-bottom: 5rem; display: block;">← BACK TO ACQUISITIONS</a>
    
    <div style="display: grid; grid-template-columns: 1fr 400px; gap: 8rem;">
        <div>
            <h1 style="font-family: 'Playfair Display', serif; font-size: 4rem; font-weight: 900; margin-bottom: 1.5rem;">Order Details</h1>
            <p style="color: var(--primary); font-weight: 900; letter-spacing: 3px; margin-bottom: 6rem;">ORDER #<?php echo strtoupper(substr($order['_id'], -8)); ?></p>

            <div style="display: grid; gap: 4rem;">
                <?php foreach ($order['items'] as $item): ?>
                    <div style="display: flex; gap: 3rem; align-items: center; padding-bottom: 4rem; border-bottom: 1px solid var(--border);">
                        <div style="width: 120px; aspect-ratio: 4/5; border-radius: 15px; overflow: hidden; background: var(--surface);">
                            <img src="<?php echo BASE_URL; ?>/assets/images/<?php echo $item['image']; ?>" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        <div style="flex: 1;">
                            <h3 style="font-size: 1.5rem; margin-bottom: 0.5rem;"><?php echo $item['name']; ?></h3>
                            <p style="color: var(--text-dim); font-size: 0.8rem; letter-spacing: 1px;">SIZE <?php echo $item['size']; ?> | QTY <?php echo $item['quantity']; ?></p>
                        </div>
                        <div style="text-align: right;">
                            <p style="font-size: 1.5rem; font-weight: 900;">$<?php echo $item['price'] * $item['quantity']; ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <aside>
            <div style="background: var(--surface); padding: 4rem; border-radius: 40px; border: 1px solid var(--border); position: sticky; top: 150px;">
                <h4 style="letter-spacing: 4px; color: var(--text-dim); margin-bottom: 3rem; font-size: 0.7rem; font-weight: 800;">ORDER SUMMARY</h4>
                
                <div style="display: grid; gap: 2rem; margin-bottom: 4rem;">
                    <div style="display: flex; justify-content: space-between; font-size: 0.9rem;">
                        <span style="color: var(--text-dim);">Status</span>
                        <span style="color: var(--primary); font-weight: 800;"><?php echo strtoupper($order['status']); ?></span>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-size: 0.9rem;">
                        <span style="color: var(--text-dim);">Date</span>
                        <span style="color: white;"><?php echo date('M d, Y', strtotime($order['created_at'])); ?></span>
                    </div>
                </div>

                <div style="border-top: 1px solid var(--border); padding-top: 3rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-size: 1.2rem; font-weight: 900;">TOTAL</span>
                        <span style="font-size: 2.5rem; font-weight: 900; color: var(--primary);">$<?php echo $order['total']; ?></span>
                    </div>
                </div>

                <div style="margin-top: 5rem; padding-top: 3rem; border-top: 1px solid var(--border); font-size: 0.7rem; color: var(--text-dim); line-height: 1.8;">
                    <p>SHIP TO:</p>
                    <p style="color: white; font-weight: 700; margin-top: 0.5rem;"><?php echo $order['customer_name'] ?? 'Elite Member'; ?></p>
                    <p>Priority Worldwide Shipping</p>
                </div>
            </div>
        </aside>
    </div>
</div>

<?php include dirname(__DIR__) . '/layout/footer.php'; ?>
