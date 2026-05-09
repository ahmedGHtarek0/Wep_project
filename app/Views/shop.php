<?php include 'layout/header.php'; ?>

<!-- SHOP HEADER -->
<section class="section-p" style="padding-bottom: 0;">
    <div class="container">
        <div style="text-align: center; margin-bottom: 5rem;">
            <span class="font-tech" style="color: var(--primary); letter-spacing: 5px; font-weight: 800; font-size: 0.7rem; margin-bottom: 1.5rem; display: block;">SS/2026 CATALOG</span>
            <h1 style="font-size: clamp(3.5rem, 10vw, 8rem);">COLLECTIONS</h1>
        </div>
    </div>
</section>

<!-- SHOP CONTENT -->
<div class="container" style="display: grid; grid-template-columns: minmax(250px, 300px) 1fr; gap: 5vw; padding-bottom: 15rem;">
    <!-- Liquid Glass Sidebar -->
    <aside style="position: sticky; top: 120px; height: fit-content;">
        <div class="liquid-glass" style="padding: 3rem; border-radius: 40px;">
            <h4 class="font-tech" style="font-size: 0.6rem; color: var(--text-dim); margin-bottom: 2.5rem; border-bottom: 1px solid var(--border); padding-bottom: 1rem;">CATEGORIES</h4>
            <ul style="list-style: none;">
                <li style="margin-bottom: 1.5rem;">
                    <a href="<?php echo BASE_URL; ?>/shop" class="font-tech" style="text-decoration: none; color: <?php echo !isset($_GET['category']) ? 'var(--primary)' : 'var(--text-dim)'; ?>; font-size: 0.7rem; font-weight: 800;">ALL PIECES</a>
                </li>
                <?php foreach ($categories as $cat): ?>
                    <li style="margin-bottom: 1.5rem;">
                        <a href="<?php echo BASE_URL; ?>/shop?category=<?php echo urlencode($cat['name']); ?>" 
                           class="font-tech"
                           style="text-decoration: none; color: <?php echo (isset($_GET['category']) && $_GET['category'] == $cat['name']) ? 'var(--primary)' : 'var(--text-dim)'; ?>; font-weight: 600; font-size: 0.7rem;">
                           <?php echo $cat['name']; ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div style="margin-top: 5rem; padding-top: 3rem; border-top: 1px solid var(--border);">
                <h4 class="font-tech" style="font-size: 0.6rem; color: var(--text-dim); margin-bottom: 2rem;">FILTER BY PRICE</h4>
                
                <form id="price-filter-form" action="<?php echo BASE_URL; ?>/shop" method="GET">
                    <?php if(isset($_GET['category'])): ?>
                        <input type="hidden" name="category" value="<?php echo $_GET['category']; ?>">
                    <?php endif; ?>
                    
                    <div style="display: flex; justify-content: space-between; color: var(--text-dim); font-size: 0.7rem; margin-bottom: 1rem;">
                        <span>$0</span>
                        <span id="price-display">$<?php echo $_GET['max_price'] ?? '5000'; ?></span>
                    </div>
                    
                    <input type="range" name="max_price" min="0" max="10000" step="100" 
                           value="<?php echo $_GET['max_price'] ?? '10000'; ?>" 
                           style="width: 100%; cursor: pointer; accent-color: var(--primary);"
                           oninput="document.getElementById('price-display').innerText = '$' + this.value">
                    
                    <button type="submit" class="btn-magnetic" style="width: 100%; margin-top: 2rem; padding: 0.8rem; font-size: 0.6rem;">Apply Filter</button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Product Grid -->
    <div class="product-showcase-grid" style="grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));">
        <?php foreach ($products as $p): ?>
            <div class="premium-card">
                <a href="<?php echo BASE_URL; ?>/product/<?php echo $p['_id']; ?>">
                    <div class="card-visual">
                        <img src="<?php echo BASE_URL; ?>/assets/images/<?php echo $p['image']; ?>" alt="<?php echo $p['name']; ?>">
                        <div class="card-overlay-actions">
                            <button class="btn-magnetic" style="padding: 1rem; border-radius: 50%; width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                            </button>
                        </div>
                    </div>
                </a>
                <div style="padding: 2rem; text-align: center;">
                    <span class="font-tech" style="color: var(--primary); font-size: 0.6rem;"><?php echo strtoupper($p['category_name']); ?></span>
                    <h3 style="font-size: 1.2rem; margin: 0.5rem 0;"><?php echo $p['name']; ?></h3>
                    <p class="font-editorial" style="font-size: 1.5rem;">$<?php echo $p['price']; ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'layout/footer.php'; ?>
