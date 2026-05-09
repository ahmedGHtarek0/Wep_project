<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Enter Archive | Trendy Elite</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;600;900&family=Playfair+Display:wght@900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
</head>
<body data-theme="midnight">
    <div class="auth-premium">
        <div class="glass-auth animate-reveal">
            <a href="<?php echo BASE_URL; ?>" style="text-decoration:none; color:var(--primary); font-family:'Playfair Display'; font-size:1.5rem; margin-bottom:2rem; display:block;">TRENDY</a>
            <h1>Authentication</h1>
            <form action="<?php echo BASE_URL; ?>/login" method="POST">
                <input type="text" name="username" class="auth-input" placeholder="ACCESS IDENTIFIER" required>
                <input type="password" name="password" class="auth-input" placeholder="PASSKEY" required>
                <button type="submit" class="btn-elite">VALIDATE ACCESS</button>
            </form>
            <p style="margin-top: 3rem; font-size: 0.8rem; color: var(--text-dim);">
                FIRST TIME? <a href="<?php echo BASE_URL; ?>/register" style="color: var(--primary); text-decoration: none; font-weight: 900;">REQUEST MEMBERSHIP</a>
            </p>
        </div>
    </div>
</body>
</html>
