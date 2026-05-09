<?php include 'layout/header.php'; ?>

<div style="display: flex; align-items: center; justify-content: center; min-height: 80vh; background: #fafafa;">
    <div style="background: white; padding: 4rem; border-radius: var(--radius); box-shadow: var(--shadow); width: 100%; max-width: 500px;">
        <h1 style="font-size: 2rem; font-weight: 800; margin-bottom: 1rem; text-align: center;">Welcome Back</h1>
        <p style="text-align: center; color: var(--muted); margin-bottom: 3rem;">Sign in to your Trendy account.</p>

        <?php if (isset($_SESSION['error'])): ?>
            <div style="background: #ffebee; color: #c62828; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; font-size: 0.9rem;">
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['success'])): ?>
            <div style="background: #e8f5e9; color: #2e7d32; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; font-size: 0.9rem;">
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <form action="<?php echo BASE_URL; ?>/login" method="POST">
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Username</label>
                <input type="text" name="username" required style="width: 100%; padding: 1rem; border: 1px solid #ddd; border-radius: 8px; outline: none;">
            </div>
            <div style="margin-bottom: 2rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Password</label>
                <input type="password" name="password" required style="width: 100%; padding: 1rem; border: 1px solid #ddd; border-radius: 8px; outline: none;">
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1.2rem;">Sign In</button>
        </form>

        <div style="margin-top: 2rem; text-align: center; font-size: 0.9rem; color: var(--muted);">
            Don't have an account? <a href="<?php echo BASE_URL; ?>/register" style="color: var(--primary); font-weight: 700;">Create one</a>
        </div>

        <div style="margin-top: 3rem; border-top: 1px solid #eee; padding-top: 2rem;">
            <p style="text-align: center; font-weight: 600; margin-bottom: 1rem; font-size: 0.8rem; color: var(--muted); text-transform: uppercase; letter-spacing: 1px;">Demo Credentials</p>
            <div style="display: flex; gap: 1rem;">
                <button onclick="fillLogin('admin', '12345')" class="btn" style="flex: 1; border: 1px solid #ddd; font-size: 0.8rem;">Login as Admin</button>
                <button onclick="fillLogin('user', '12345')" class="btn" style="flex: 1; border: 1px solid #ddd; font-size: 0.8rem;">Login as User</button>
            </div>
        </div>
    </div>
</div>

<script>
function fillLogin(u, p) {
    document.querySelector('input[name="username"]').value = u;
    document.querySelector('input[name="password"]').value = p;
}
</script>

<?php include 'layout/footer.php'; ?>
