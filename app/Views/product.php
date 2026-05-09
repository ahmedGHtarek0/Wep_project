<?php include 'layout/header.php'; ?>

<section style="padding: 15rem 8% 10rem; display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 10rem;">
    <div class="product-gallery">
        <div style="width: 100%; aspect-ratio: 4/5; background: var(--surface); border-radius: 50px; overflow: hidden; border: 1px solid var(--border);">
            <img src="<?php echo BASE_URL; ?>/assets/images/<?php echo $product['image']; ?>" style="width: 100%; height: 100%; object-fit: cover;">
        </div>
    </div>

    <div class="product-details" style="padding-top: 5rem;">
        <p style="color: var(--primary); letter-spacing: 5px; font-weight: 800; font-size: 0.75rem; margin-bottom: 2rem;"><?php echo strtoupper($product['category_name']); ?></p>
        <h1 style="font-family: 'Playfair Display', serif; font-size: 5rem; font-weight: 900; line-height: 0.9; margin-bottom: 3rem;"><?php echo $product['name']; ?></h1>
        <p style="font-size: 3rem; font-weight: 900; color: var(--primary); margin-bottom: 4rem;">$<?php echo $product['price']; ?></p>
        
        <p style="color: var(--text-dim); font-size: 1.1rem; line-height: 1.8; margin-bottom: 5rem; max-width: 450px;">
            <?php echo $product['description']; ?>
        </p>

        <form action="<?php echo BASE_URL; ?>/cart/add" method="POST">
            <input type="hidden" name="product_id" value="<?php echo (string)$product['_id']; ?>">
            
            <div style="margin-bottom: 5rem;">
                <h4 style="font-size: 0.7rem; letter-spacing: 3px; color: var(--text-dim); margin-bottom: 2rem;">RESERVE SIZE</h4>
                <div style="display: flex; gap: 1.5rem;">
                    <?php if (isset($product['sizes'])): foreach ($product['sizes'] as $index => $size): ?>
                        <label style="cursor: pointer;">
                            <input type="radio" name="size" value="<?php echo $size; ?>" class="size-option-input" style="display: none;" <?php echo $index === 0 ? 'checked' : ''; ?>>
                            <div class="size-box" style="width: 80px; height: 80px; border: 1px solid var(--border); border-radius: 20px; display: flex; align-items: center; justify-content: center; font-weight: 900; transition: 0.3s;">
                                <?php echo $size; ?>
                            </div>
                        </label>
                    <?php endforeach; else: ?>
                        <span style="color: grey;">Universal Fit</span>
                    <?php endif; ?>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr; gap: 1rem;">
                <button type="submit" class="btn-elite" style="width: 100%; padding: 2.2rem; font-size: 1rem; letter-spacing: 4px;">SECURE PIECE</button>
            </div>
        </form>

        <div style="margin-top: 10rem; border-top: 1px solid var(--border); padding-top: 5rem; display: grid; gap: 2rem; font-size: 0.8rem; font-weight: 700; color: var(--text-dim);">
            <div style="display: flex; align-items: center; gap: 2rem;">
                <span style="color: var(--primary); font-size: 1.5rem;">✦</span> EXPERT CRAFTSMANSHIP GUARANTEE
            </div>
            <div style="display: flex; align-items: center; gap: 2rem;">
                <span style="color: var(--primary); font-size: 1.5rem;">✈</span> WORLDWIDE PRIORITY SHIPPING
            </div>
        </div>
    </div>
</section>

<?php include 'layout/footer.php'; ?>
