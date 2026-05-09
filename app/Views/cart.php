<?php include 'layout/header.php'; ?>

<div style="padding: 15rem 8%; max-width: 1400px; margin: 0 auto;">
    <h1 style="font-family: 'Playfair Display', serif; font-size: 5rem; font-weight: 900; margin-bottom: 5rem;">YOUR BAG</h1>

    <?php if (empty($cart)): ?>
        <div style="text-align: center; padding: 10rem 0; border-top: 1px solid var(--glass);">
            <p style="color: var(--text-dim); font-size: 1.2rem; margin-bottom: 4rem; letter-spacing: 2px;">YOUR BAG IS CURRENTLY EMPTY</p>
            <a href="<?php echo BASE_URL; ?>/shop" class="btn-elite">Explore Gallery</a>
        </div>
    <?php else: ?>
        <div style="display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 10rem; border-top: 1px solid var(--glass); padding-top: 5rem;">
            <div class="cart-items">
                <?php $total = 0; foreach ($cart as $key => $item): $total += $item['price'] * $item['quantity']; ?>
                    <div style="display: grid; grid-template-columns: 150px 1fr 150px; gap: 4rem; padding-bottom: 4rem; border-bottom: 1px solid var(--glass); margin-bottom: 4rem; align-items: center;">
                        <div style="width: 100%; aspect-ratio: 4/5; border-radius: 20px; overflow: hidden; background: var(--surface);">
                             <img src="<?php echo BASE_URL; ?>/assets/images/<?php echo $item['image']; ?>" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        <div>
                            <h3 style="font-size: 1.8rem; margin-bottom: 0.5rem;"><?php echo $item['name']; ?></h3>
                            <p style="color: var(--primary); font-weight: 900; letter-spacing: 2px; font-size: 0.8rem; margin-bottom: 1.5rem;">SIZE <?php echo $item['size']; ?></p>
                            <div class="qty-control">
                                <button class="qty-btn" onclick="updateQty('<?php echo $key; ?>', -1)">-</button>
                                <span style="font-weight: 900; font-size: 1.2rem; min-width: 30px; text-align: center;"><?php echo $item['quantity']; ?></span>
                                <button class="qty-btn" onclick="updateQty('<?php echo $key; ?>', 1)">+</button>
                            </div>
                        </div>

                        <script>
                            function updateQty(key, delta) {
                                window.location.href = '<?php echo BASE_URL; ?>/cart/update?key=' + key + '&delta=' + delta;
                            }
                        </script>
                        <div style="text-align: right;">
                             <p style="font-size: 2rem; font-weight: 900; color: white;">$<?php echo $item['price'] * $item['quantity']; ?></p>
                             <a href="<?php echo BASE_URL; ?>/cart/remove?key=<?php echo $key; ?>" style="color: #ff4b2b; text-decoration: none; font-size: 0.7rem; font-weight: 900; letter-spacing: 2px; display: block; margin-top: 2rem; text-transform: uppercase;">Remove From Bag</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div style="background: var(--surface); padding: 4rem; border-radius: 40px; height: fit-content; border: 1px solid var(--glass); position: sticky; top: 150px;">
                <h4 style="letter-spacing: 5px; color: var(--text-dim); margin-bottom: 3rem; font-size: 0.7rem;">ACQUISITION SUMMARY</h4>
                
                <div style="display: flex; justify-content: space-between; margin-bottom: 2rem; color: var(--text-dim);">
                    <span>Subtotal</span>
                    <span>$<?php echo $total; ?></span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 3rem; color: var(--text-dim);">
                    <span>Shipping</span>
                    <span style="color: #00ff00;">Gratis</span>
                </div>

                <div style="display: flex; justify-content: space-between; margin-bottom: 4rem; font-size: 2.5rem; font-weight: 900; border-top: 1px solid var(--glass); padding-top: 3rem;">
                    <span>TOTAL</span>
                    <span style="color: var(--primary);">$<?php echo $total; ?></span>
                </div>

                <a href="<?php echo BASE_URL; ?>/checkout" class="btn-elite" style="width: 100%; text-align: center; padding: 2rem; font-size: 1rem;">SECURE ACQUISITION</a>
                
                <p style="text-align: center; color: grey; font-size: 0.7rem; margin-top: 2rem; letter-spacing: 1px;">ENCRYPTED & AUTHENTIC TRANSACTION</p>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'layout/footer.php'; ?>
