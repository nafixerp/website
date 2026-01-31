<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>Our Collections</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/">Home</a></li>
                <li class="breadcrumb-item active">Collections</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Collections Section -->
<section class="collections-section">
    <div class="container">
        <div class="row">
            <!-- Sidebar Filters -->
            <div class="col-lg-3">
                <div class="filter-sidebar">
                    <div class="filter-header">
                        <h4>Filters</h4>
                        <a href="<?php echo SITE_URL; ?>/collections" class="clear-filters">Clear All</a>
                    </div>

                    <!-- Categories -->
                    <div class="filter-group">
                        <h5>Categories</h5>
                        <ul class="filter-list">
                            <?php foreach ($categories as $category): ?>
                            <li>
                                <a href="<?php echo SITE_URL; ?>/collections/<?php echo $category['slug']; ?>" class="<?php echo ($filters['category_slug'] ?? '') === $category['slug'] ? 'active' : ''; ?>">
                                    <?php echo $category['name']; ?>
                                    <span>(<?php echo $category['product_count']; ?>)</span>
                                </a>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <!-- Metal Type -->
                    <div class="filter-group">
                        <h5>Metal Type</h5>
                        <ul class="filter-list">
                            <li><a href="?metal=gold_22k" class="<?php echo ($filters['metal_type'] ?? '') === 'gold_22k' ? 'active' : ''; ?>">22K Gold</a></li>
                            <li><a href="?metal=gold_24k" class="<?php echo ($filters['metal_type'] ?? '') === 'gold_24k' ? 'active' : ''; ?>">24K Gold</a></li>
                            <li><a href="?metal=gold_18k" class="<?php echo ($filters['metal_type'] ?? '') === 'gold_18k' ? 'active' : ''; ?>">18K Gold</a></li>
                            <li><a href="?metal=diamond" class="<?php echo ($filters['metal_type'] ?? '') === 'diamond' ? 'active' : ''; ?>">Diamond</a></li>
                            <li><a href="?metal=platinum" class="<?php echo ($filters['metal_type'] ?? '') === 'platinum' ? 'active' : ''; ?>">Platinum</a></li>
                        </ul>
                    </div>

                    <!-- Gender -->
                    <div class="filter-group">
                        <h5>For</h5>
                        <ul class="filter-list">
                            <li><a href="?gender=women" class="<?php echo ($filters['gender'] ?? '') === 'women' ? 'active' : ''; ?>">Women</a></li>
                            <li><a href="?gender=men" class="<?php echo ($filters['gender'] ?? '') === 'men' ? 'active' : ''; ?>">Men</a></li>
                            <li><a href="?gender=unisex" class="<?php echo ($filters['gender'] ?? '') === 'unisex' ? 'active' : ''; ?>">Unisex</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="col-lg-9">
                <!-- Sort Bar -->
                <div class="sort-bar">
                    <div class="results-count">
                        Showing <?php echo count($products); ?> of <?php echo $totalProducts; ?> products
                    </div>
                    <div class="sort-options">
                        <label>Sort by:</label>
                        <select id="sortSelect" onchange="window.location.href=this.value">
                            <option value="?sort=newest" <?php echo ($filters['sort'] ?? '') === 'newest' ? 'selected' : ''; ?>>Newest</option>
                            <option value="?sort=popular" <?php echo ($filters['sort'] ?? '') === 'popular' ? 'selected' : ''; ?>>Popularity</option>
                            <option value="?sort=price_low" <?php echo ($filters['sort'] ?? '') === 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                            <option value="?sort=price_high" <?php echo ($filters['sort'] ?? '') === 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                        </select>
                    </div>
                </div>

                <!-- Products Grid -->
                <div class="row products-grid">
                    <?php if (!empty($products)): ?>
                        <?php foreach ($products as $product): ?>
                        <div class="col-6 col-md-4 mb-4">
                            <div class="product-card">
                                <div class="product-image">
                                    <a href="<?php echo SITE_URL; ?>/product/<?php echo $product['slug']; ?>">
                                        <img src="<?php echo SITE_URL; ?>/public/images/products/<?php echo $product['main_image'] ?: 'placeholder.jpg'; ?>" alt="<?php echo $product['name']; ?>">
                                    </a>
                                    <?php if ($product['is_new_arrival']): ?>
                                    <span class="product-badge new">New</span>
                                    <?php elseif ($product['is_bestseller']): ?>
                                    <span class="product-badge bestseller">Bestseller</span>
                                    <?php endif; ?>
                                    <div class="product-actions">
                                        <button class="btn-action" onclick="quickView(<?php echo $product['id']; ?>)"><i class="fas fa-eye"></i></button>
                                        <button class="btn-action" onclick="addToWishlist(<?php echo $product['id']; ?>)"><i class="fas fa-heart"></i></button>
                                        <a href="https://wa.me/?text=I'm interested in <?php echo urlencode($product['name']); ?>" class="btn-action"><i class="fab fa-whatsapp"></i></a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <span class="product-category"><?php echo $product['category_name']; ?></span>
                                    <h5><a href="<?php echo SITE_URL; ?>/product/<?php echo $product['slug']; ?>"><?php echo $product['name']; ?></a></h5>
                                    <div class="product-meta">
                                        <?php if ($product['weight']): ?>
                                        <span class="weight"><?php echo $product['weight']; ?>g</span>
                                        <?php endif; ?>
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
                        <div class="col-12">
                            <div class="no-products-message">
                                <i class="fas fa-gem"></i>
                                <h4>No products found</h4>
                                <p>Try adjusting your filters or browse all collections</p>
                                <a href="<?php echo SITE_URL; ?>/collections" class="btn btn-gold">View All</a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Pagination -->
                <?php if ($totalProducts > 12): ?>
                <nav class="pagination-nav">
                    <ul class="pagination justify-content-center">
                        <?php
                        $totalPages = ceil($totalProducts / 12);
                        for ($i = 1; $i <= $totalPages; $i++):
                        ?>
                        <li class="page-item <?php echo $currentPage === $i ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                        </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
