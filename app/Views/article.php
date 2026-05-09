<?php include 'layout/header.php'; ?>

<article style="padding: 15rem 8% 10rem; max-width: 1200px; margin: 0 auto;">
    <div style="text-align: center; margin-bottom: 8rem;">
        <span class="font-tech" style="color: var(--primary); letter-spacing: 5px; font-size: 0.7rem; display: block; margin-bottom: 3rem;">FEATURED JOURNAL</span>
        <h1 style="font-size: clamp(3rem, 10vw, 8rem); line-height: 0.9; margin-bottom: 5rem;">
            <?php echo $id == 1 ? 'The Future of Minimalist Architecture' : 'Behind the Silk: Our Artisans'; ?>
        </h1>
        <div style="display: flex; align-items: center; justify-content: center; gap: 3rem; color: var(--text-dim); font-size: 0.8rem; letter-spacing: 2px; font-weight: 700;">
            <span>BY ELITE EDITORIAL</span>
            <span style="width: 50px; height: 1px; background: var(--border);"></span>
            <span><?php echo $id == 1 ? 'APRIL 2026' : 'MARCH 2026'; ?></span>
        </div>
    </div>

    <div style="width: 100%; aspect-ratio: 21/9; border-radius: 50px; overflow: hidden; margin-bottom: 8rem; border: 1px solid var(--border);">
        <img src="<?php echo $id == 1 ? 'https://images.unsplash.com/photo-1488161628813-04466f872be2?q=80&w=2070&auto=format&fit=crop' : 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?q=80&w=2070&auto=format&fit=crop'; ?>" style="width: 100%; height: 100%; object-fit: cover;">
    </div>

    <div style="display: grid; grid-template-columns: 300px 1fr; gap: 10rem;">
        <aside style="position: sticky; top: 150px; height: fit-content;">
            <div style="border-left: 2px solid var(--primary); padding-left: 3rem;">
                <p style="font-size: 0.8rem; font-weight: 800; color: var(--text-dim); margin-bottom: 2rem;">SUMMARY</p>
                <p style="font-family: 'Playfair Display', serif; font-size: 1.5rem; italic; line-height: 1.4;">
                    "We believe that fashion is the architecture of the soul, rendered in silk and leather."
                </p>
            </div>
        </aside>

        <div style="font-size: 1.2rem; line-height: 2; color: var(--text-dim);">
            <p style="margin-bottom: 4rem;">
                In the ever-evolving landscape of high fashion, the intersection of architectural precision and textile innovation has reached a new zenith. Our latest exploration into the minimalist movement reveals a profound shift towards silhouettes that prioritize structural integrity over ornamental excess.
            </p>
            <p style="margin-bottom: 4rem; color: white; font-weight: 600;">
                The SS/2026 collection embodies this philosophy, utilizing Japanese technical silks and Italian top-grain leathers to create pieces that are not merely garments, but wearable environments.
            </p>
            <p style="margin-bottom: 4rem;">
                Florence remains our creative heartbeat. In the hidden ateliers of the Oltrarno district, our master artisans continue to practice techniques passed down through generations, now infused with contemporary CAD modeling and laser-cutting precision. This hybrid approach ensures that every piece bearing the TRENDY hallmark is a masterpiece of both tradition and technology.
            </p>
            
            <div style="background: var(--surface); padding: 5rem; border-radius: 40px; margin: 8rem 0; border: 1px solid var(--border);">
                <h3 style="color: white; margin-bottom: 2rem;">Key Technical Specs</h3>
                <ul style="list-style: none; display: grid; gap: 1.5rem; font-size: 0.9rem;">
                    <li><span style="color: var(--primary);">✦</span> 100% Biodegradable Technical Fibers</li>
                    <li><span style="color: var(--primary);">✦</span> Zero-Waste Cutting Methodology</li>
                    <li><span style="color: var(--primary);">✦</span> Integrated RFID Authenticity Tags</li>
                </ul>
            </div>
        </div>
    </div>
</article>

<?php include 'layout/footer.php'; ?>
