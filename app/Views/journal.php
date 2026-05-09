<?php include 'layout/header.php'; ?>

<section class="section-p">
    <div class="container">
        <div style="text-align: center; margin-bottom: 10rem;">
            <span class="font-tech" style="color: var(--primary); letter-spacing: 5px; font-size: 0.7rem; display: block; margin-bottom: 2rem;">THE ARCHIVE</span>
            <h1 style="font-size: clamp(3rem, 8vw, 6rem);">FASHION JOURNAL</h1>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 5rem;">
            <!-- Article 1 -->
            <article class="premium-card" style="border-radius: 40px; overflow: hidden;">
                <div style="aspect-ratio: 16/9; overflow: hidden;">
                    <img src="https://images.unsplash.com/photo-1488161628813-04466f872be2?q=80&w=2070&auto=format&fit=crop" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div style="padding: 4rem;">
                    <span class="font-tech" style="color: var(--primary); font-size: 0.6rem;">CURATED | APRIL 2026</span>
                    <h2 style="font-size: 2rem; margin: 1.5rem 0;">The Future of Minimalist Architecture in Textiles</h2>
                    <p style="color: var(--text-dim); margin-bottom: 3rem; line-height: 1.8;">
                        Exploring how geometric precision and monochromatic palettes are redefining the silhouette of modern high-fashion.
                    </p>
                    <a href="<?php echo BASE_URL; ?>/article?id=1" class="btn-magnetic" style="padding: 1rem 2rem; font-size: 0.7rem;">Read Article</a>
                </div>
            </article>

            <!-- Article 2 -->
            <article class="premium-card" style="border-radius: 40px; overflow: hidden;">
                <div style="aspect-ratio: 16/9; overflow: hidden;">
                    <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?q=80&w=2070&auto=format&fit=crop" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div style="padding: 4rem;">
                    <span class="font-tech" style="color: var(--primary); font-size: 0.6rem;">HOUSE | MARCH 2026</span>
                    <h2 style="font-size: 2rem; margin: 1.5rem 0;">Behind the Silk: Our Artisans in Florence</h2>
                    <p style="color: var(--text-dim); margin-bottom: 3rem; line-height: 1.8;">
                        A deep dive into the historical craftsmanship that powers every single piece in the SS/2026 Collection.
                    </p>
                    <a href="<?php echo BASE_URL; ?>/article?id=2" class="btn-magnetic" style="padding: 1rem 2rem; font-size: 0.7rem;">Read Article</a>
                </div>
            </article>
        </div>
    </div>
</section>

<?php include 'layout/footer.php'; ?>
