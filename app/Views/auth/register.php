<?php include 'layout/header.php'; ?>

<div style="display: flex; align-items: center; justify-content: center; min-height: 80vh; background: #fafafa;">
    <div style="background: white; padding: 4rem; border-radius: var(--radius); box-shadow: var(--shadow); width: 100%; max-width: 500px;">
        <h1 style="font-size: 2rem; font-weight: 800; margin-bottom: 1rem; text-align: center;">Join Trendy</h1>
        <p style="text-align: center; color: var(--muted); margin-bottom: 3rem;">Create your account today.</p>

        <?php if (isset($_SESSION['error'])): ?>
            <div style="background: #ffebee; color: #c62828; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; font-size: 0.9rem;">
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <form action="<?php echo BASE_URL; ?>/register" method="POST">
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Full Name</label>
                <input type="text" name="full_name" required style="width: 100%; padding: 1rem; border: 1px solid #ddd; border-radius: 8px; outline: none;">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Email Address</label>
                <input type="email" name="email" required style="width: 100%; padding: 1rem; border: 1px solid #ddd; border-radius: 8px; outline: none;">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Username</label>
                <input type="text" name="username" required style="width: 100%; padding: 1rem; border: 1px solid #ddd; border-radius: 8px; outline: none;">
            </div>
            <div style="margin-bottom: 2rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Password</label>
                <input type="password" name="password" required style="width: 100%; padding: 1rem; border: 1px solid #ddd; border-radius: 8px; outline: none;">
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1.2rem;">Create Account</button>
        </form>

        <div style="margin-top: 2rem; text-align: center; font-size: 0.9rem; color: var(--muted);">
            Already have an account? <a href="<?php echo BASE_URL; ?>/login" style="color: var(--primary); font-weight: 700;">Sign in</a>
        </div>
    </div>
</div>

<?php include 'layout/footer.php'; ?>
