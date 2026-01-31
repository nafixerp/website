<!-- Breadcrumb -->
<section class="breadcrumb-section">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/">Home</a></li>
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/collections">Collections</a></li>
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/collections/<?php echo $product['category_slug']; ?>"><?php echo $product['category_name']; ?></a></li>
                <li class="breadcrumb-item active"><?php echo $product['name']; ?></li>
            </ol>
        </nav>
    </div>
</section>

<!-- Product Detail -->
<section class="product-detail-section">
    <div class="container">
        <div class="row">
            <!-- Product Images -->
            <div class="col-lg-6 mb-4">
                <div class="product-gallery">
                    <!-- Main Image -->
                    <div class="main-image">
                        <img id="mainProductImage" src="<?php echo SITE_URL; ?>/public/images/products/<?php echo $product['main_image'] ?: 'placeholder.jpg'; ?>" alt="<?php echo $product['name']; ?>">
                        <button class="zoom-btn" onclick="openLightbox()"><i class="fas fa-search-plus"></i></button>
                    </div>

                    <!-- 360 View Button -->
                    <?php if (!empty($images360)): ?>
                    <button class="btn btn-360" onclick="open360View()">
                        <i class="fas fa-sync"></i> 360° View
                    </button>
                    <?php endif; ?>

                    <!-- Thumbnail Gallery -->
                    <?php if (!empty($galleryImages)): ?>
                    <div class="thumbnail-gallery">
                        <div class="thumb active" onclick="changeMainImage('<?php echo $product['main_image']; ?>')">
                            <img src="<?php echo SITE_URL; ?>/public/images/products/<?php echo $product['main_image']; ?>" alt="Main">
                        </div>
                        <?php foreach ($galleryImages as $img): ?>
                        <div class="thumb" onclick="changeMainImage('<?php echo $img; ?>')">
                            <img src="<?php echo SITE_URL; ?>/public/images/products/<?php echo $img; ?>" alt="Gallery">
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Product Info -->
            <div class="col-lg-6">
                <div class="product-info-detail">
                    <span class="product-category-tag"><?php echo $product['category_name']; ?></span>
                    <h1><?php echo $product['name']; ?></h1>

                    <?php if ($product['sku']): ?>
                    <p class="product-sku">SKU: <?php echo $product['sku']; ?></p>
                    <?php endif; ?>

                    <!-- Product Specs -->
                    <div class="product-specs">
                        <?php if ($product['weight']): ?>
                        <div class="spec-item">
                            <span class="spec-label">Weight</span>
                            <span class="spec-value"><?php echo $product['weight']; ?> grams</span>
                        </div>
                        <?php endif; ?>
                        <div class="spec-item">
                            <span class="spec-label">Metal</span>
                            <span class="spec-value"><?php echo ucfirst(str_replace('_', ' ', $product['metal_type'])); ?></span>
                        </div>
                        <?php if ($product['occasion']): ?>
                        <div class="spec-item">
                            <span class="spec-label">Occasion</span>
                            <span class="spec-value"><?php echo $product['occasion']; ?></span>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Price Info -->
                    <div class="price-info">
                        <p class="price-note">Price varies based on current gold rate and customization</p>
                        <?php if ($product['price']): ?>
                        <div class="estimated-price">
                            <span>Starting at</span>
                            <strong>₹<?php echo number_format($product['price']); ?></strong>
                        </div>
                        <?php endif; ?>
                        <?php if ($product['making_charges']): ?>
                        <p class="making-charges">Making charges: <?php echo $product['making_charges']; ?>%</p>
                        <?php endif; ?>
                    </div>

                    <!-- Trust Badges -->
                    <div class="product-trust-badges">
                        <span><i class="fas fa-certificate"></i> BIS Hallmarked</span>
                        <?php if (strpos($product['metal_type'], 'diamond') !== false): ?>
                        <span><i class="fas fa-gem"></i> Certified Diamonds</span>
                        <?php endif; ?>
                    </div>

                    <!-- WhatsApp Actions -->
                    <div class="product-wa-actions">
                        <button class="btn-wa-inquiry" onclick="inquireProduct('<?php echo addslashes($product['name']); ?>', '<?php echo $product['sku']; ?>')">
                            <i class="fab fa-whatsapp"></i> Enquire on WhatsApp
                        </button>
                        <button class="btn-wa-share" onclick="shareProduct('<?php echo addslashes($product['name']); ?>', window.location.href)" title="Share on WhatsApp">
                            <i class="fas fa-share-alt"></i>
                        </button>
                    </div>

                    <!-- Other Actions -->
                    <div class="product-actions-detail mt-3">
                        <button class="btn btn-enquiry" data-bs-toggle="modal" data-bs-target="#enquiryModal">
                            <i class="fas fa-envelope"></i> Send Email Enquiry
                        </button>
                        <button class="btn btn-outline-gold" onclick="bookAppointmentForProduct()">
                            <i class="fas fa-calendar-check"></i> Book Viewing
                        </button>
                    </div>

                    <script>
                    function bookAppointmentForProduct() {
                        const msg = "Hello! I would like to book an appointment to view:\n\n*<?php echo addslashes($product['name']); ?>*\nSKU: <?php echo $product['sku']; ?>\n\nPlease let me know available slots.";
                        window.open('https://wa.me/' + WA_NUMBER + '?text=' + encodeURIComponent(msg), '_blank');
                    }
                    </script>

                    <!-- Description -->
                    <?php if ($product['description']): ?>
                    <div class="product-description">
                        <h4>Description</h4>
                        <div><?php echo $product['description']; ?></div>
                    </div>
                    <?php endif; ?>

                    <!-- Stock Status -->
                    <div class="stock-status <?php echo $product['stock_status']; ?>">
                        <?php
                        switch ($product['stock_status']) {
                            case 'in_stock': echo '<i class="fas fa-check-circle"></i> In Stock'; break;
                            case 'made_to_order': echo '<i class="fas fa-clock"></i> Made to Order'; break;
                            default: echo '<i class="fas fa-times-circle"></i> Out of Stock';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Products -->
<?php if (!empty($relatedProducts)): ?>
<section class="related-products-section">
    <div class="container">
        <h2>You May Also Like</h2>
        <div class="row">
            <?php foreach ($relatedProducts as $relProduct): ?>
            <div class="col-6 col-md-3 mb-4">
                <div class="product-card">
                    <div class="product-image">
                        <a href="<?php echo SITE_URL; ?>/product/<?php echo $relProduct['slug']; ?>">
                            <img src="<?php echo SITE_URL; ?>/public/images/products/<?php echo $relProduct['main_image'] ?: 'placeholder.jpg'; ?>" alt="<?php echo $relProduct['name']; ?>">
                        </a>
                    </div>
                    <div class="product-info">
                        <h5><a href="<?php echo SITE_URL; ?>/product/<?php echo $relProduct['slug']; ?>"><?php echo $relProduct['name']; ?></a></h5>
                        <span class="weight"><?php echo $relProduct['weight']; ?>g</span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Enquiry Modal -->
<div class="modal fade" id="enquiryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Enquire About This Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="productEnquiryForm">
                    <input type="hidden" name="type" value="product">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <div class="mb-3">
                        <label class="form-label">Name *</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone *</label>
                        <input type="tel" name="phone" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Message</label>
                        <textarea name="message" class="form-control" rows="3" placeholder="Any specific requirements?"></textarea>
                    </div>
                    <button type="submit" class="btn btn-gold w-100">Submit Enquiry</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function changeMainImage(filename) {
    document.getElementById('mainProductImage').src = '<?php echo SITE_URL; ?>/public/images/products/' + filename;
    document.querySelectorAll('.thumb').forEach(t => t.classList.remove('active'));
    event.currentTarget.classList.add('active');
}
</script>
