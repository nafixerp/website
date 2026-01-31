<!-- Page Header -->
<section class="page-header bridal-header">
    <div class="container">
        <h1>Bridal Collections</h1>
        <p>Make your special day unforgettable with our exquisite bridal jewelry</p>
    </div>
</section>

<!-- Bridal Intro -->
<section class="bridal-intro">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2>Crafted for Your Perfect Day</h2>
                <p class="lead">Every bride deserves jewelry as unique as her love story. Our bridal collections feature handcrafted pieces that blend traditional elegance with contemporary sophistication.</p>
                <p>From timeless traditional sets to modern minimalist designs, discover jewelry that will make you shine on your special day.</p>
                <a href="<?php echo SITE_URL; ?>/custom-design" class="btn btn-gold">Design Your Own</a>
            </div>
            <div class="col-lg-6">
                <img src="<?php echo SITE_URL; ?>/public/images/bridal-hero.jpg" alt="Bridal Jewelry" class="img-fluid rounded">
            </div>
        </div>
    </div>
</section>

<!-- Bridal Products -->
<section class="products-section">
    <div class="container">
        <div class="section-header">
            <h2>Bridal Sets</h2>
            <p>Complete your bridal look with our curated sets</p>
        </div>
        <div class="row">
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $product): ?>
                <div class="col-6 col-md-4 col-lg-3 mb-4">
                    <div class="product-card">
                        <div class="product-image">
                            <a href="<?php echo SITE_URL; ?>/product/<?php echo $product['slug']; ?>">
                                <img src="<?php echo SITE_URL; ?>/public/images/products/<?php echo $product['main_image'] ?: 'placeholder.jpg'; ?>" alt="<?php echo $product['name']; ?>">
                            </a>
                        </div>
                        <div class="product-info">
                            <h5><a href="<?php echo SITE_URL; ?>/product/<?php echo $product['slug']; ?>"><?php echo $product['name']; ?></a></h5>
                            <div class="product-meta">
                                <span class="weight"><?php echo $product['weight']; ?>g</span>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <p>Bridal collection coming soon!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Wedding Lookbook -->
<section class="lookbook-section">
    <div class="container">
        <div class="section-header">
            <h2>Wedding Lookbook</h2>
            <p>Get inspired by our bridal styling ideas</p>
        </div>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="lookbook-card">
                    <img src="<?php echo SITE_URL; ?>/public/images/lookbook/traditional.jpg" alt="Traditional Bride" class="img-fluid">
                    <div class="lookbook-content">
                        <h4>Traditional Kerala Bride</h4>
                        <p>Classic gold jewelry for the traditional ceremony</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="lookbook-card">
                    <img src="<?php echo SITE_URL; ?>/public/images/lookbook/contemporary.jpg" alt="Contemporary Bride" class="img-fluid">
                    <div class="lookbook-content">
                        <h4>Contemporary Elegance</h4>
                        <p>Modern designs for the contemporary bride</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="lookbook-card">
                    <img src="<?php echo SITE_URL; ?>/public/images/lookbook/fusion.jpg" alt="Fusion Bride" class="img-fluid">
                    <div class="lookbook-content">
                        <h4>Fusion Styles</h4>
                        <p>Best of both worlds</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -->
<?php if (!empty($testimonials)): ?>
<section class="testimonials-section">
    <div class="container">
        <div class="section-header">
            <h2>Happy Brides</h2>
            <p>Hear from our beautiful brides</p>
        </div>
        <div class="row">
            <?php foreach ($testimonials as $testimonial): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="testimonial-card">
                    <div class="rating">
                        <?php for ($i = 0; $i < $testimonial['rating']; $i++): ?>
                        <i class="fas fa-star"></i>
                        <?php endfor; ?>
                    </div>
                    <p class="testimonial-content">"<?php echo $testimonial['content']; ?>"</p>
                    <div class="testimonial-author">
                        <strong><?php echo $testimonial['name']; ?></strong>
                        <span><?php echo $testimonial['location']; ?></span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- CTA -->
<section class="cta-section bridal-cta">
    <div class="container text-center">
        <h2>Planning Your Wedding?</h2>
        <p>Book a private bridal consultation with our experts</p>
        <a href="<?php echo SITE_URL; ?>/contact" class="btn btn-gold btn-lg">Book Consultation</a>
    </div>
</section>
