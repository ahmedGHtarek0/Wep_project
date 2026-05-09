<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Trendy | Elite Fashion'; ?></title>
    
    <!-- Design System -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
    
    <!-- Smooth Scroll & Preloader Logic -->
    <script>
        window.addEventListener('load', () => {
            const preloader = document.getElementById('preloader');
            setTimeout(() => {
                preloader.style.opacity = '0';
                setTimeout(() => preloader.style.display = 'none', 1000);
            }, 1500);
        });

        window.addEventListener('scroll', () => {
            const nav = document.querySelector('.nav-ultra');
            if (window.scrollY > 50) nav.classList.add('scrolled');
            else nav.classList.remove('scrolled');
        });
    </script>
</head>
<body data-theme="midnight">
    <!-- Preloader -->
    <div id="preloader">
        <div class="loader-logo">TRENDY</div>
    </div>

    <!-- Custom Cursor -->
    <div class="custom-cursor"></div>

    <!-- Ultra Premium Navbar -->
    <nav class="nav-ultra">
        <a href="<?php echo BASE_URL; ?>" class="logo">TRENDY</a>
        
        <ul class="nav-links-elite">
            <li><a href="<?php echo BASE_URL; ?>/shop">Collections</a></li>
            <li><a href="<?php echo BASE_URL; ?>/orders">My Orders</a></li>
            <li><a href="<?php echo BASE_URL; ?>/journal">Journal</a></li>
        </ul>

        <div style="display: flex; align-items: center; gap: 2rem;">
            <!-- Theme Control -->
            <div class="mode-control" onclick="toggleTheme()" style="width: 40px; height: 40px; border-radius: 50%; border: 1px solid var(--border); cursor: pointer; display: flex; align-items: center; justify-content: center;">
                <div style="width: 10px; height: 10px; background: var(--primary); border-radius: 50%; box-shadow: 0 0 10px var(--primary);"></div>
            </div>

            <!-- Bag -->
            <a href="<?php echo BASE_URL; ?>/cart" style="text-decoration: none; display: flex; align-items: center; gap: 0.8rem;">
                <span class="font-tech" style="font-size: 0.7rem; color: var(--primary);">Bag</span>
                <span style="background: var(--primary); color: #000; font-size: 0.6rem; font-weight: 900; width: 18px; height: 18px; display: flex; align-items: center; justify-content: center; border-radius: 50%;"><?php echo count($_SESSION['cart'] ?? []); ?></span>
            </a>

            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="<?php echo BASE_URL; ?>/profile" class="font-tech" style="font-size: 0.7rem; text-decoration: none; color: var(--text);">Profile</a>
            <?php else: ?>
                <a href="<?php echo BASE_URL; ?>/login" class="btn-magnetic" style="padding: 0.8rem 2rem; font-size: 0.6rem;">Sign In</a>
            <?php endif; ?>
        </div>
    </nav>

    <script>
        // Custom Cursor Logic
        const cursor = document.querySelector('.custom-cursor');
        document.addEventListener('mousemove', (e) => {
            cursor.style.left = e.clientX + 'px';
            cursor.style.top = e.clientY + 'px';
        });

        function toggleTheme() {
            const body = document.body;
            const themes = ['midnight', 'ivory', 'aurelian'];
            let current = body.getAttribute('data-theme');
            let next = themes[(themes.indexOf(current) + 1) % themes.length];
            body.setAttribute('data-theme', next);
            localStorage.setItem('theme', next);
        }
        if(localStorage.getItem('theme')) document.body.setAttribute('data-theme', localStorage.getItem('theme'));
    </script>
    
    <main>

