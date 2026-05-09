<?php include 'layout/header.php'; ?>

<div style="padding: 15rem 8%; max-width: 1400px; margin: 0 auto; text-align: center;">
    <div style="width: 150px; height: 150px; background: rgba(0, 255, 0, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 4rem; border: 1px solid #00ff00;">
        <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#00ff00" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
    </div>
    
    <h1 style="font-family: 'Playfair Display', serif; font-size: 5rem; font-weight: 900; margin-bottom: 2rem;">Acquisition <br> Successful</h1>
    <p style="color: var(--text-dim); font-size: 1.2rem; letter-spacing: 2px; margin-bottom: 5rem;">Order Reference: #<?php echo strtoupper(substr($orderId, -8)); ?></p>
    
    <div style="background: var(--surface); border: 1px solid var(--glass); padding: 4rem; border-radius: 40px; text-align: left; max-width: 600px; margin: 0 auto 5rem;">
        <h4 style="color: var(--primary); font-size: 0.8rem; letter-spacing: 3px; margin-bottom: 2rem;">YOUR NEXT STEPS</h4>
        <ul style="list-style: none; color: var(--text-dim); font-size: 1rem; line-height: 2.5;">
            <li>✓ Order confirmed in Redis Production</li>
            <li>✓ Authentic pieces prepared for inspection</li>
            <li>✓ Shipping carrier assigned for priority delivery</li>
            <li>✓ Email confirmation sent to dashboard</li>
        </ul>
    </div>

    <div style="display: flex; gap: 2rem; justify-content: center;">
        <a href="<?php echo BASE_URL; ?>/shop" class="btn-elite">Return to Gallery</a>
        <a href="<?php echo BASE_URL; ?>/" style="color: white; text-decoration: none; font-weight: 800; padding: 1.2rem 3rem; align-self: center;">Home</a>
    </div>
</div>

<?php include 'layout/footer.php'; ?>
