<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>About Sevens Gold</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/">Home</a></li>
                <li class="breadcrumb-item active">About Us</li>
            </ol>
        </nav>
    </div>
</section>

<!-- About Content -->
<section class="about-section">
    <div class="container">
        <div class="row align-items-center mb-5">
            <div class="col-lg-6">
                <div class="about-image">
                    <img src="<?php echo SITE_URL; ?>/public/images/about-showroom.jpg" alt="Sevens Gold Showroom" class="img-fluid rounded">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="about-content">
                    <h2>Our Story</h2>
                    <p class="lead">Rooted in the rich jewelry tradition of Ernakulam, Sevens Gold has been crafting dreams into precious memories for generations.</p>
                    <p>What started as a small family business has grown into one of Kerala's most trusted jewelry destinations. Our commitment to quality, craftsmanship, and customer satisfaction has made us the preferred choice for discerning jewelry lovers.</p>
                    <p>Every piece at Sevens Gold tells a story - of skilled artisans who pour their hearts into creating masterpieces, of traditions passed down through generations, and of the joy we bring to our customers on their special occasions.</p>
                </div>
            </div>
        </div>

        <!-- Mission & Vision -->
        <div class="row mb-5">
            <div class="col-md-6 mb-4">
                <div class="mission-card">
                    <div class="icon"><i class="fas fa-bullseye"></i></div>
                    <h3>Our Mission</h3>
                    <p>To provide exceptional jewelry that celebrates life's precious moments, while maintaining the highest standards of quality, transparency, and customer service.</p>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="mission-card">
                    <div class="icon"><i class="fas fa-eye"></i></div>
                    <h3>Our Vision</h3>
                    <p>To be Kerala's most loved jewelry destination, known for our innovative designs, ethical practices, and the trust we build with every customer.</p>
                </div>
            </div>
        </div>

        <!-- Values -->
        <div class="values-section mb-5">
            <h2 class="text-center mb-4">Our Values</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="value-card">
                        <i class="fas fa-gem"></i>
                        <h4>Quality</h4>
                        <p>Only the finest materials and exceptional craftsmanship in every piece</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="value-card">
                        <i class="fas fa-handshake"></i>
                        <h4>Trust</h4>
                        <p>Transparent pricing, certified products, and honest dealings</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="value-card">
                        <i class="fas fa-heart"></i>
                        <h4>Heritage</h4>
                        <p>Preserving traditional craftsmanship while embracing modern designs</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Showroom Gallery -->
        <?php if (!empty($gallery)): ?>
        <div class="gallery-section">
            <h2 class="text-center mb-4">Our Showroom</h2>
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
        <?php endif; ?>

        <!-- Artisans Section -->
        <div class="artisans-section mt-5">
            <div class="row align-items-center">
                <div class="col-lg-6 order-lg-2">
                    <img src="<?php echo SITE_URL; ?>/public/images/artisan.jpg" alt="Our Artisans" class="img-fluid rounded">
                </div>
                <div class="col-lg-6 order-lg-1">
                    <h2>Master Artisans</h2>
                    <p>Behind every stunning piece of jewelry are our skilled artisans who bring decades of experience and passion to their craft. From intricate traditional designs to contemporary masterpieces, their expertise transforms precious metals and stones into wearable art.</p>
                    <p>Our craftsmen combine time-honored techniques with modern precision to create jewelry that stands the test of time.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container text-center">
        <h2>Visit Our Showroom</h2>
        <p>Experience our collections in person and let our experts help you find the perfect piece</p>
        <a href="<?php echo SITE_URL; ?>/contact" class="btn btn-gold">Book an Appointment</a>
    </div>
</section>
