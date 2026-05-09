<?php include 'layout/header.php'; ?>

<!-- HERO SECTION: THE MASTERPIECE -->
<section class="hero-luxury">
    <!-- Cinematic Fashion Video -->
    <video autoplay muted loop playsinline class="hero-video-bg">
        <source src="<?php echo BASE_URL; ?>/assets/videos/hero-bg.mp4" type="video/mp4">
        <source src="https://assets.mixkit.co/videos/preview/mixkit-fashion-model-walking-slowly-on-a-black-background-39878-large.mp4" type="video/mp4">
    </video>

    <!-- Layered Visual Effects -->
    <div class="hero-gradient-overlay"></div>
    
    <div class="hero-content">
        <span class="hero-eyebrow font-tech">SS/2026 ARCHIVE</span>
        <h1 class="hero-title">
            <span>MODE</span>
            <span>ELITE</span>
        </h1>
        <div style="transform: translateY(50px); opacity: 0; animation: slideUp 1s forwards 1.2s;">
            <a href="<?php echo BASE_URL; ?>/shop" class="btn-magnetic">Access Showroom</a>
        </div>
    </div>

    <!-- Parallax Elements -->
    <div class="liquid-glass" style="position: absolute; bottom: 10%; right: 5%; width: 300px; height: 150px; border-radius: 30px; z-index: 5; display: flex; align-items: center; justify-content: center; transform: rotate(5deg);">
        <p class="font-tech" style="font-size: 0.6rem; letter-spacing: 5px;">CRAFTED IN PARIS</p>
    </div>
</section>

<!-- FEATURED COLLECTIONS: THE SHOWCASE -->
<section class="section-p">
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 8rem;">
            <div>
                <span class="font-tech" style="color: var(--primary); margin-bottom: 1rem; display: block;">CURATED SELECTION</span>
                <h2 style="font-size: clamp(3rem, 6vw, 5rem);">MASTERPIECES</h2>
            </div>
            <a href="<?php echo BASE_URL; ?>/shop" class="font-tech" style="color: var(--text); text-decoration: none; border-bottom: 1px solid var(--primary); padding-bottom: 0.5rem; font-size: 0.7rem;">View All Collections</a>
        </div>

        <div class="product-showcase-grid">
            <?php foreach ($featured as $p): ?>
                <div class="premium-card">
                    <a href="<?php echo BASE_URL; ?>/product/<?php echo $p['_id']; ?>">
                        <div class="card-visual">
                            <img src="<?php echo BASE_URL; ?>/assets/images/<?php echo $p['image']; ?>" alt="<?php echo $p['name']; ?>">
                        </div>
                    </a>
                    <div style="padding: 3rem; background: var(--surface);">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <span class="font-tech" style="font-size: 0.6rem; color: var(--primary);"><?php echo strtoupper($p['category_name']); ?></span>
                                <h3 style="font-size: 1.5rem; margin-top: 0.5rem;"><?php echo $p['name']; ?></h3>
                            </div>
                            <p class="font-editorial" style="font-size: 1.8rem; color: var(--text);">$<?php echo $p['price']; ?></p>
                        </div>
                        <div style="margin-top: 2.5rem;">
                            <a href="<?php echo BASE_URL; ?>/cart/add/<?php echo $p['_id']; ?>" class="btn-magnetic" style="padding: 1rem 2rem; width: 100%; font-size: 0.7rem;">Add to Bag</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- BRAND STORY: THE EDITORIAL -->
<section class="section-p" style="background: var(--surface-elevated); position: relative; overflow: hidden;">
    <div class="container" style="display: grid; grid-template-columns: 1fr 1fr; gap: 10%; align-items: center;">
        <div class="liquid-glass" style="padding: 0; border-radius: 40px; overflow: hidden; aspect-ratio: 4/5;">
            <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?q=80&w=2070&auto=format&fit=crop" style="width: 100%; height: 100%; object-fit: cover;">
        </div>
        <div>
            <span class="font-tech" style="color: var(--primary); margin-bottom: 2rem; display: block;">OUR LEGACY</span>
            <h2 style="font-size: clamp(2.5rem, 5vw, 4rem); margin-bottom: 3rem;">THE ART OF <br> SILENT LUXURY</h2>
            <p style="color: var(--text-dim); font-size: 1.2rem; margin-bottom: 4rem; line-height: 1.8;">
                Founded on the principles of architectural precision and textile innovation, Trendy redefined the boundaries of high-fashion technology. Every stitch is a statement of excellence.
            </p>
            <a href="#" class="btn-magnetic">Discover Our Story</a>
        </div>
    </div>
</section>

<!-- LOOKBOOK: THE IMMERSIVE EXPERIENCE -->
<section class="section-p">
    <div class="container">
        <div style="text-align: center; margin-bottom: 10rem;">
            <h2 style="font-size: clamp(4rem, 8vw, 7rem);">LOOKBOOK</h2>
            <p class="font-tech" style="color: var(--primary); margin-top: 2rem;">FALL / WINTER 2026 EDITION</p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem;">
            <div class="premium-card" style="grid-row: span 2; border-radius: 60px;">
                <img src="https://images.unsplash.com/photo-1534030347209-467a5b0ad3e6?q=80&w=2070&auto=format&fit=crop" style="width: 100%; height: 100%; object-fit: cover;">
            </div>
            <div class="premium-card" style="border-radius: 60px; aspect-ratio: 1/1;">
                <img src="https://images.unsplash.com/photo-1552374196-1ab2a1c593e8?q=80&w=2070&auto=format&fit=crop" style="width: 100%; height: 100%; object-fit: cover;">
            </div>
            <div class="premium-card" style="grid-row: span 2; border-radius: 60px;">
                <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?q=80&w=2070&auto=format&fit=crop" style="width: 100%; height: 100%; object-fit: cover;">
            </div>
            <div class="premium-card" style="border-radius: 60px; aspect-ratio: 1/1;">
                <img src="https://images.unsplash.com/photo-1492562080023-ab3db95bfbce?q=80&w=2070&auto=format&fit=crop" style="width: 100%; height: 100%; object-fit: cover;">
            </div>
        </div>
    </div>
</section>

<?php include 'layout/footer.php'; ?>
