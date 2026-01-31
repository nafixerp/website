<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>Contact Us</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/">Home</a></li>
                <li class="breadcrumb-item active">Contact</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Contact Section -->
<section class="contact-section">
    <div class="container">
        <?php if ($success): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> Thank you for your message! We will get back to you soon.
        </div>
        <?php endif; ?>

        <div class="row">
            <!-- Contact Info -->
            <div class="col-lg-5 mb-4">
                <div class="contact-info-card">
                    <h3>Visit Our Showroom</h3>
                    <p>Experience our exquisite jewelry collection in person</p>

                    <div class="info-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <h5>Address</h5>
                            <p><?php echo $settings['site_address'] ?? 'MG Road, Ernakulam, Kerala 682011'; ?></p>
                        </div>
                    </div>

                    <div class="info-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <h5>Phone</h5>
                            <p><?php echo $settings['site_phone'] ?? '+91 484 123 4567'; ?></p>
                        </div>
                    </div>

                    <div class="info-item">
                        <i class="fab fa-whatsapp"></i>
                        <div>
                            <h5>WhatsApp</h5>
                            <p><a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $settings['site_whatsapp'] ?? ''); ?>"><?php echo $settings['site_whatsapp'] ?? '+91 98765 43210'; ?></a></p>
                        </div>
                    </div>

                    <div class="info-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <h5>Email</h5>
                            <p><?php echo $settings['site_email'] ?? 'info@sevensgold.com'; ?></p>
                        </div>
                    </div>

                    <div class="info-item">
                        <i class="fas fa-clock"></i>
                        <div>
                            <h5>Working Hours</h5>
                            <p><?php echo $settings['working_hours'] ?? 'Mon-Sat: 10:00 AM - 8:00 PM'; ?></p>
                        </div>
                    </div>
                </div>

                <!-- Map -->
                <div class="map-container mt-4">
                    <?php if (!empty($settings['google_maps_embed'])): ?>
                        <?php echo $settings['google_maps_embed']; ?>
                    <?php else: ?>
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3929.0519395789096!2d76.28853837478!3d9.98441899003!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3b080d514abec6bf%3A0xbd582caa5f3f59b!2sErnakulam%2C%20Kerala!5e0!3m2!1sen!2sin!4v1700000000000!5m2!1sen!2sin" width="100%" height="300" style="border:0; border-radius: 10px;" allowfullscreen="" loading="lazy"></iframe>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-7">
                <div class="contact-form-card">
                    <h3>Send us a Message</h3>
                    <p>Have a question or need assistance? Fill out the form below and we'll get back to you.</p>

                    <form action="<?php echo SITE_URL; ?>/contact" method="POST" class="contact-form">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name *</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email *</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone</label>
                                <input type="tel" name="phone" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Subject</label>
                                <select name="subject" class="form-select">
                                    <option value="General Inquiry">General Inquiry</option>
                                    <option value="Product Information">Product Information</option>
                                    <option value="Custom Design">Custom Design</option>
                                    <option value="Appointment Booking">Appointment Booking</option>
                                    <option value="Feedback">Feedback</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Message *</label>
                            <textarea name="message" class="form-control" rows="5" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-gold btn-lg">Send Message</button>
                    </form>
                </div>

                <!-- Appointment Booking -->
                <div class="appointment-card mt-4">
                    <h4><i class="fas fa-calendar-check"></i> Book an Appointment</h4>
                    <p>Prefer a personalized experience? Book an appointment for a private viewing session with our jewelry experts.</p>
                    <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $settings['site_whatsapp'] ?? ''); ?>?text=I would like to book an appointment" class="btn btn-outline-gold" target="_blank">
                        <i class="fab fa-whatsapp"></i> Book via WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
