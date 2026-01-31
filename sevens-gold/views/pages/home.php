<!-- Hero Slider -->
<section class="hero-section">
    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <?php if (!empty($banners)): ?>
                <?php foreach ($banners as $index => $banner): ?>
                <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                    <div class="hero-slide" style="background-image: url('<?php echo SITE_URL; ?>/public/images/banners/<?php echo $banner['image']; ?>');">
                        <div class="hero-overlay"></div>
                        <div class="hero-content">
                            <h1><?php echo $banner['title']; ?></h1>
                            <?php if ($banner['subtitle']): ?>
                            <p class="hero-subtitle"><?php echo $banner['subtitle']; ?></p>
                            <?php endif; ?>
                            <?php if ($banner['button_text'] && $banner['link_url']): ?>
                            <a href="<?php echo $banner['link_url']; ?>" class="btn btn-gold"><?php echo $banner['button_text']; ?></a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="carousel-item active">
                    <div class="hero-slide hero-default">
                        <div class="hero-overlay"></div>
                        <div class="hero-content">
                            <h1>Exquisite Jewelry for Every Occasion</h1>
                            <p class="hero-subtitle">Discover our handcrafted collections of gold and diamond jewelry</p>
                            <a href="<?php echo SITE_URL; ?>/collections" class="btn btn-gold">Explore Collections</a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
</section>

<!-- Quick Links -->
<section class="quick-links-section">
    <div class="container">
        <div class="row">
            <div class="col-6 col-md-3">
                <a href="<?php echo SITE_URL; ?>/collections/gold-jewelry" class="quick-link-card">
                    <div class="icon"><i class="fas fa-ring"></i></div>
                    <h4>Gold Jewelry</h4>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="<?php echo SITE_URL; ?>/collections/diamond-jewelry" class="quick-link-card">
                    <div class="icon"><i class="fas fa-gem"></i></div>
                    <h4>Diamonds</h4>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="<?php echo SITE_URL; ?>/bridal" class="quick-link-card">
                    <div class="icon"><i class="fas fa-heart"></i></div>
                    <h4>Bridal</h4>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="<?php echo SITE_URL; ?>/custom-design" class="quick-link-card">
                    <div class="icon"><i class="fas fa-pencil-ruler"></i></div>
                    <h4>Custom Design</h4>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="products-section featured-section">
    <div class="container">
        <div class="section-header">
            <h2>Featured Collections</h2>
            <p>Discover our most loved pieces, handpicked for their exceptional beauty and craftsmanship</p>
        </div>
        <div class="row">
            <?php if (!empty($featuredProducts)): ?>
                <?php foreach ($featuredProducts as $product): ?>
                <div class="col-6 col-md-4 col-lg-3 mb-4">
                    <div class="product-card">
                        <div class="product-image">
                            <a href="<?php echo SITE_URL; ?>/product/<?php echo $product['slug']; ?>">
                                <img src="<?php echo SITE_URL; ?>/public/images/products/<?php echo $product['main_image'] ?: 'placeholder.jpg'; ?>" alt="<?php echo $product['name']; ?>">
                            </a>
                            <?php if ($product['is_new_arrival']): ?>
                            <span class="product-badge new">New</span>
                            <?php endif; ?>
                            <div class="product-actions">
                                <button class="btn-action" onclick="quickView(<?php echo $product['id']; ?>)"><i class="fas fa-eye"></i></button>
                                <button class="btn-action" onclick="addToWishlist(<?php echo $product['id']; ?>)"><i class="fas fa-heart"></i></button>
                            </div>
                        </div>
                        <div class="product-info">
                            <span class="product-category"><?php echo $product['category_name']; ?></span>
                            <h5><a href="<?php echo SITE_URL; ?>/product/<?php echo $product['slug']; ?>"><?php echo $product['name']; ?></a></h5>
                            <div class="product-meta">
                                <span class="weight"><?php echo $product['weight']; ?>g</span>
                                <span class="metal-type"><?php echo ucfirst(str_replace('_', ' ', $product['metal_type'])); ?></span>
                            </div>
                            <?php if ($product['price']): ?>
                            <div class="product-price">Starting at ₹<?php echo number_format($product['price']); ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <p class="no-products">Featured products coming soon!</p>
                </div>
            <?php endif; ?>
        </div>
        <div class="text-center mt-4">
            <a href="<?php echo SITE_URL; ?>/collections" class="btn btn-outline-gold">View All Collections</a>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="categories-section">
    <div class="container">
        <div class="section-header">
            <h2>Shop by Category</h2>
        </div>
        <div class="row">
            <?php if (!empty($categories)): ?>
                <?php foreach (array_slice($categories, 0, 6) as $category): ?>
                <div class="col-6 col-md-4 col-lg-2 mb-4">
                    <a href="<?php echo SITE_URL; ?>/collections/<?php echo $category['slug']; ?>" class="category-card">
                        <div class="category-image">
                            <img src="<?php echo SITE_URL; ?>/public/images/categories/<?php echo $category['image'] ?: 'default-category.jpg'; ?>" alt="<?php echo $category['name']; ?>">
                        </div>
                        <h5><?php echo $category['name']; ?></h5>
                        <span class="product-count"><?php echo $category['product_count']; ?> Items</span>
                    </a>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- New Arrivals -->
<section class="products-section new-arrivals-section">
    <div class="container">
        <div class="section-header">
            <h2>New Arrivals</h2>
            <p>The latest additions to our collection</p>
        </div>
        <div class="row">
            <?php if (!empty($newArrivals)): ?>
                <?php foreach ($newArrivals as $product): ?>
                <div class="col-6 col-md-4 col-lg-3 mb-4">
                    <div class="product-card">
                        <div class="product-image">
                            <a href="<?php echo SITE_URL; ?>/product/<?php echo $product['slug']; ?>">
                                <img src="<?php echo SITE_URL; ?>/public/images/products/<?php echo $product['main_image'] ?: 'placeholder.jpg'; ?>" alt="<?php echo $product['name']; ?>">
                            </a>
                            <span class="product-badge new">New</span>
                        </div>
                        <div class="product-info">
                            <span class="product-category"><?php echo $product['category_name']; ?></span>
                            <h5><a href="<?php echo SITE_URL; ?>/product/<?php echo $product['slug']; ?>"><?php echo $product['name']; ?></a></h5>
                            <div class="product-meta">
                                <span class="weight"><?php echo $product['weight']; ?>g</span>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Bridal Section Banner -->
<section class="bridal-banner-section">
    <div class="container-fluid p-0">
        <div class="bridal-banner">
            <div class="bridal-content">
                <h2>Bridal Collections</h2>
                <p>Make your special day unforgettable with our exquisite bridal jewelry</p>
                <a href="<?php echo SITE_URL; ?>/bridal" class="btn btn-gold">Explore Bridal</a>
            </div>
        </div>
    </div>
</section>

<!-- Trust Badges -->
<section class="trust-section">
    <div class="container">
        <div class="row">
            <div class="col-6 col-md-3 mb-4">
                <div class="trust-card">
                    <i class="fas fa-certificate"></i>
                    <h5>BIS Hallmarked</h5>
                    <p>100% certified gold</p>
                </div>
            </div>
            <div class="col-6 col-md-3 mb-4">
                <div class="trust-card">
                    <i class="fas fa-gem"></i>
                    <h5>Certified Diamonds</h5>
                    <p>IGI/GIA certified</p>
                </div>
            </div>
            <div class="col-6 col-md-3 mb-4">
                <div class="trust-card">
                    <i class="fas fa-sync"></i>
                    <h5>Lifetime Exchange</h5>
                    <p>Easy exchange policy</p>
                </div>
            </div>
            <div class="col-6 col-md-3 mb-4">
                <div class="trust-card">
                    <i class="fas fa-shield-alt"></i>
                    <h5>Secure Purchase</h5>
                    <p>Safe & transparent</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="newsletter-section">
    <div class="container">
        <div class="newsletter-content">
            <h3>Stay Updated</h3>
            <p>Subscribe to receive updates on new arrivals and exclusive offers</p>
            <form id="newsletterForm" class="newsletter-form">
                <input type="email" name="email" placeholder="Enter your email" required>
                <button type="submit" class="btn btn-gold">Subscribe</button>
            </form>
        </div>
    </div>
</section>
