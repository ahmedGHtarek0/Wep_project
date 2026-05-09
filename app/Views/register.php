<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Membership | Trendy Elite</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;600;900&family=Playfair+Display:wght@900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
</head>
<body data-theme="midnight">
    <div class="auth-premium">
        <div class="glass-auth animate-reveal">
            <a href="<?php echo BASE_URL; ?>" style="text-decoration:none; color:var(--primary); font-family:'Playfair Display'; font-size:1.5rem; margin-bottom:2rem; display:block;">TRENDY</a>
            <h1>Join Elite</h1>
            <form action="<?php echo BASE_URL; ?>/register" method="POST">
                <input type="text" name="full_name" class="auth-input" placeholder="FULL NAME" required>
                <input type="text" name="username" class="auth-input" placeholder="CHOOSE IDENTIFIER" required>
                <input type="email" name="email" class="auth-input" placeholder="EMAIL ADDRESS" required>
                <input type="password" name="password" class="auth-input" placeholder="CREATE PASSKEY" required>
                <button type="submit" class="btn-elite">REQUEST MEMBERSHIP</button>
            </form>
            <p style="margin-top: 3rem; font-size: 0.8rem; color: var(--text-dim);">
                ALREADY MEMBER? <a href="<?php echo BASE_URL; ?>/login" style="color: var(--primary); text-decoration: none; font-weight: 900;">AUTHENTICATE</a>
            </p>
        </div>
    </div>
</body>
</html>
