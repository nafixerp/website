<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>Custom Design</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/">Home</a></li>
                <li class="breadcrumb-item active">Custom Design</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Custom Design Intro -->
<section class="custom-intro">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2>Create Your Dream Jewelry</h2>
                <p class="lead">Have a unique design in mind? Our master artisans can bring your vision to life with bespoke jewelry crafted just for you.</p>
                <ul class="custom-features">
                    <li><i class="fas fa-check"></i> One-on-one design consultation</li>
                    <li><i class="fas fa-check"></i> 3D design visualization</li>
                    <li><i class="fas fa-check"></i> Finest quality materials</li>
                    <li><i class="fas fa-check"></i> Expert craftsmanship</li>
                    <li><i class="fas fa-check"></i> Complete transparency in pricing</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <img src="<?php echo SITE_URL; ?>/public/images/custom-design.jpg" alt="Custom Jewelry Design" class="img-fluid rounded">
            </div>
        </div>
    </div>
</section>

<!-- Custom Design Form -->
<section class="custom-form-section">
    <div class="container">
        <?php if ($success): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> Thank you for your custom design request! Our team will contact you within 24 hours.
        </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="custom-form-card">
                    <h3>Submit Your Design Request</h3>
                    <p>Fill in the details below and our design team will get in touch with you</p>

                    <form action="<?php echo SITE_URL; ?>/custom-design" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name *</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone *</label>
                                <input type="tel" name="phone" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jewelry Type *</label>
                                <select name="jewelry_type" class="form-select" required>
                                    <option value="">Select Type</option>
                                    <option value="Necklace">Necklace</option>
                                    <option value="Earrings">Earrings</option>
                                    <option value="Ring">Ring</option>
                                    <option value="Bracelet">Bracelet</option>
                                    <option value="Bangles">Bangles</option>
                                    <option value="Pendant">Pendant</option>
                                    <option value="Complete Set">Complete Set</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Metal Preference</label>
                                <select name="metal_preference" class="form-select">
                                    <option value="">Select Metal</option>
                                    <option value="22K Gold">22K Gold</option>
                                    <option value="24K Gold">24K Gold</option>
                                    <option value="18K Gold">18K Gold</option>
                                    <option value="Platinum">Platinum</option>
                                    <option value="White Gold">White Gold</option>
                                    <option value="Rose Gold">Rose Gold</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Budget Range</label>
                                <select name="budget_range" class="form-select">
                                    <option value="">Select Budget</option>
                                    <option value="Under 50000">Under ₹50,000</option>
                                    <option value="50000-100000">₹50,000 - ₹1,00,000</option>
                                    <option value="100000-200000">₹1,00,000 - ₹2,00,000</option>
                                    <option value="200000-500000">₹2,00,000 - ₹5,00,000</option>
                                    <option value="Above 500000">Above ₹5,00,000</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Occasion</label>
                                <select name="occasion" class="form-select">
                                    <option value="">Select Occasion</option>
                                    <option value="Wedding">Wedding</option>
                                    <option value="Engagement">Engagement</option>
                                    <option value="Anniversary">Anniversary</option>
                                    <option value="Birthday">Birthday</option>
                                    <option value="Festival">Festival</option>
                                    <option value="Daily Wear">Daily Wear</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Describe Your Design *</label>
                            <textarea name="description" class="form-control" rows="5" placeholder="Describe your dream jewelry in detail..." required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Reference Images (Optional)</label>
                            <input type="file" name="reference_images[]" class="form-control" multiple accept="image/*">
                            <small class="text-muted">Upload any reference images that might help us understand your vision</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Required By (Optional)</label>
                            <input type="date" name="deadline" class="form-control">
                        </div>

                        <button type="submit" class="btn btn-gold btn-lg w-100">Submit Design Request</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Past Creations Gallery -->
<?php if (!empty($gallery)): ?>
<section class="gallery-section">
    <div class="container">
        <div class="section-header">
            <h2>Our Custom Creations</h2>
            <p>A glimpse of bespoke pieces we've crafted for our clients</p>
        </div>
        <div class="row">
            <?php foreach ($gallery as $item): ?>
            <div class="col-6 col-md-4 col-lg-3 mb-4">
                <div class="gallery-item">
                    <img src="<?php echo SITE_URL; ?>/public/images/gallery/<?php echo $item['image']; ?>" alt="<?php echo $item['title']; ?>" class="img-fluid">
                    <div class="gallery-overlay">
                        <span><?php echo $item['title']; ?></span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Process Section -->
<section class="process-section">
    <div class="container">
        <div class="section-header">
            <h2>Our Custom Design Process</h2>
        </div>
        <div class="row">
            <div class="col-md-3 mb-4">
                <div class="process-step">
                    <div class="step-number">1</div>
                    <h4>Consultation</h4>
                    <p>Share your vision and ideas with our design experts</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="process-step">
                    <div class="step-number">2</div>
                    <h4>Design</h4>
                    <p>We create detailed sketches and 3D renders</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="process-step">
                    <div class="step-number">3</div>
                    <h4>Crafting</h4>
                    <p>Master artisans bring your design to life</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="process-step">
                    <div class="step-number">4</div>
                    <h4>Delivery</h4>
                    <p>Your unique piece is ready to cherish</p>
                </div>
            </div>
        </div>
    </div>
</section>
