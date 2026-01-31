<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Sevens Gold - Premium Jewelry'; ?></title>
    
    <?php if (isset($seo)): ?>
    <meta name="description" content="<?php echo $seo['meta_description'] ?? ''; ?>">
    <meta name="keywords" content="<?php echo $seo['meta_keywords'] ?? ''; ?>">
    <meta property="og:title" content="<?php echo $seo['og_title'] ?? $pageTitle; ?>">
    <meta property="og:description" content="<?php echo $seo['og_description'] ?? ''; ?>">
    <?php endif; ?>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="<?php echo SITE_URL; ?>/public/css/style.css" rel="stylesheet">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?php echo SITE_URL; ?>/public/images/favicon.png">
</head>
<body class="<?php echo $settings['festive_theme'] ?? 'default'; ?>-theme">
    
    <!-- Gold Rate Ticker -->
    <div class="gold-rate-ticker">
        <div class="container">
            <div class="ticker-content">
                <span class="ticker-label"><i class="fas fa-coins"></i> Today's Gold Rate:</span>
                <?php if ($goldRate): ?>
                <span class="rate-item">22K: <strong>₹<?php echo number_format($goldRate['gold_22k'], 2); ?>/g</strong></span>
                <span class="rate-item">24K: <strong>₹<?php echo number_format($goldRate['gold_24k'], 2); ?>/g</strong></span>
                <?php if ($goldRate['silver']): ?>
                <span class="rate-item">Silver: <strong>₹<?php echo number_format($goldRate['silver'], 2); ?>/g</strong></span>
                <?php endif; ?>
                <?php endif; ?>
                <span class="ticker-date">(Updated: <?php echo date('d M Y'); ?>)</span>
            </div>
        </div>
    </div>

    <!-- Header -->
    <header class="main-header">
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <!-- Logo -->
                <a class="navbar-brand" href="<?php echo SITE_URL; ?>/">
                    <span class="logo-text">Sevens Gold</span>
                    <span class="logo-tagline"><?php echo $settings['site_tagline'] ?? 'Crafting Elegance'; ?></span>
                </a>
                
                <!-- Mobile Toggle -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <!-- Navigation -->
                <div class="collapse navbar-collapse" id="mainNav">
                    <ul class="navbar-nav mx-auto">
                        <li class="nav-item"><a class="nav-link" href="<?php echo SITE_URL; ?>/">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo SITE_URL; ?>/about">About Us</a></li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Collections</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/collections">All Collections</a></li>
                                <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/collections/gold-jewelry">Gold Jewelry</a></li>
                                <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/collections/diamond-jewelry">Diamond Jewelry</a></li>
                                <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/collections/daily-wear">Daily Wear</a></li>
                                <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/collections/mens-jewelry">Men's Jewelry</a></li>
                            </ul>
                        </li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo SITE_URL; ?>/bridal">Bridal</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo SITE_URL; ?>/custom-design">Custom Design</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo SITE_URL; ?>/offers">Offers</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo SITE_URL; ?>/blog">Blog</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo SITE_URL; ?>/contact">Contact</a></li>
                    </ul>
                    
                    <!-- Search & Actions -->
                    <div class="header-actions">
                        <button class="btn btn-search" data-bs-toggle="modal" data-bs-target="#searchModal">
                            <i class="fas fa-search"></i>
                        </button>
                        <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $settings['site_whatsapp'] ?? ''); ?>" class="btn btn-whatsapp" target="_blank">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <?php echo $content; ?>
    </main>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="footer-top">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="footer-brand">
                            <h3>Sevens Gold</h3>
                            <p><?php echo $settings['site_tagline'] ?? 'Crafting Elegance Since Generations'; ?></p>
                            <p class="footer-desc">Experience the finest jewelry crafted with love and tradition at our Ernakulam showroom. Hallmarked gold, certified diamonds, and bespoke designs.</p>
                        </div>
                        <div class="footer-social">
                            <?php if (!empty($settings['facebook_url'])): ?>
                            <a href="<?php echo $settings['facebook_url']; ?>" target="_blank"><i class="fab fa-facebook-f"></i></a>
                            <?php endif; ?>
                            <?php if (!empty($settings['instagram_url'])): ?>
                            <a href="<?php echo $settings['instagram_url']; ?>" target="_blank"><i class="fab fa-instagram"></i></a>
                            <?php endif; ?>
                            <?php if (!empty($settings['youtube_url'])): ?>
                            <a href="<?php echo $settings['youtube_url']; ?>" target="_blank"><i class="fab fa-youtube"></i></a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-6 mb-4">
                        <h5>Quick Links</h5>
                        <ul class="footer-links">
                            <li><a href="<?php echo SITE_URL; ?>/collections">Collections</a></li>
                            <li><a href="<?php echo SITE_URL; ?>/bridal">Bridal Jewelry</a></li>
                            <li><a href="<?php echo SITE_URL; ?>/custom-design">Custom Design</a></li>
                            <li><a href="<?php echo SITE_URL; ?>/offers">Offers</a></li>
                            <li><a href="<?php echo SITE_URL; ?>/blog">Jewelry Guide</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-4">
                        <h5>Categories</h5>
                        <ul class="footer-links">
                            <li><a href="<?php echo SITE_URL; ?>/collections/gold-jewelry">Gold Jewelry</a></li>
                            <li><a href="<?php echo SITE_URL; ?>/collections/diamond-jewelry">Diamond Jewelry</a></li>
                            <li><a href="<?php echo SITE_URL; ?>/collections/necklaces">Necklaces</a></li>
                            <li><a href="<?php echo SITE_URL; ?>/collections/earrings">Earrings</a></li>
                            <li><a href="<?php echo SITE_URL; ?>/collections/rings">Rings</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-4">
                        <h5>Contact Us</h5>
                        <ul class="footer-contact">
                            <li><i class="fas fa-map-marker-alt"></i> <?php echo $settings['site_address'] ?? 'Ernakulam, Kerala'; ?></li>
                            <li><i class="fas fa-phone"></i> <?php echo $settings['site_phone'] ?? ''; ?></li>
                            <li><i class="fas fa-envelope"></i> <?php echo $settings['site_email'] ?? ''; ?></li>
                            <li><i class="fas fa-clock"></i> <?php echo $settings['working_hours'] ?? 'Mon-Sat: 10AM - 8PM'; ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <p>&copy; <?php echo date('Y'); ?> Sevens Gold. All Rights Reserved.</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <div class="trust-badges">
                            <span><i class="fas fa-certificate"></i> BIS Hallmarked</span>
                            <span><i class="fas fa-gem"></i> Certified Diamonds</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- WhatsApp Integration Widget -->
    <?php
    $whatsappNumber = preg_replace('/[^0-9]/', '', $settings['site_whatsapp'] ?? '919876543210');
    $businessName = $settings['site_name'] ?? 'Sevens Gold';
    ?>

    <!-- WhatsApp Chat Widget -->
    <div class="whatsapp-widget" id="whatsappWidget">
        <div class="whatsapp-widget-header">
            <div class="header-info">
                <div class="header-avatar">
                    <i class="fab fa-whatsapp"></i>
                </div>
                <div class="header-text">
                    <strong><?php echo $businessName; ?></strong>
                    <span><i class="fas fa-circle"></i> Online</span>
                </div>
            </div>
            <button class="widget-close" onclick="closeWhatsAppWidget()">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="whatsapp-widget-body">
            <div class="chat-bubble">
                <p>Hello! 👋</p>
                <p>Welcome to <?php echo $businessName; ?>. How can we assist you today?</p>
                <span class="bubble-time"><?php echo date('h:i A'); ?></span>
            </div>

            <div class="quick-replies">
                <p>Select an option or type your message:</p>
                <button onclick="sendQuickMessage('inquiry')">
                    <i class="fas fa-gem"></i> Product Inquiry
                </button>
                <button onclick="sendQuickMessage('goldrate')">
                    <i class="fas fa-coins"></i> Gold Rate
                </button>
                <button onclick="sendQuickMessage('appointment')">
                    <i class="fas fa-calendar"></i> Book Visit
                </button>
                <button onclick="sendQuickMessage('custom')">
                    <i class="fas fa-magic"></i> Custom Design
                </button>
                <button onclick="sendQuickMessage('bridal')">
                    <i class="fas fa-ring"></i> Bridal Jewelry
                </button>
            </div>
        </div>

        <div class="whatsapp-widget-footer">
            <input type="text" id="waMessage" placeholder="Type a message..." onkeypress="if(event.key==='Enter')sendCustomMessage()">
            <button onclick="sendCustomMessage()">
                <i class="fas fa-paper-plane"></i>
            </button>
        </div>
    </div>

    <!-- WhatsApp Toggle Button -->
    <button class="whatsapp-toggle" id="whatsappToggle" onclick="toggleWhatsAppWidget()">
        <i class="fab fa-whatsapp" id="waIcon"></i>
        <span class="wa-badge">1</span>
    </button>

    <script>
    const WA_NUMBER = '<?php echo $whatsappNumber; ?>';
    const WA_MESSAGES = {
        inquiry: "Hello! I'm interested in your jewelry collection. Could you help me find something special?",
        goldrate: "Hello! What is today's gold rate for 22K and 24K?",
        appointment: "Hello! I'd like to book an appointment to visit your showroom. When would be a good time?",
        custom: "Hello! I'm interested in getting a custom jewelry piece designed. Can you guide me through the process?",
        bridal: "Hello! I'm looking for bridal jewelry. Could you share your bridal collection details?"
    };

    function toggleWhatsAppWidget() {
        const widget = document.getElementById('whatsappWidget');
        const toggle = document.getElementById('whatsappToggle');
        const icon = document.getElementById('waIcon');
        const badge = toggle.querySelector('.wa-badge');

        widget.classList.toggle('active');

        if (widget.classList.contains('active')) {
            icon.className = 'fas fa-times';
            badge.style.display = 'none';
        } else {
            icon.className = 'fab fa-whatsapp';
        }
    }

    function closeWhatsAppWidget() {
        document.getElementById('whatsappWidget').classList.remove('active');
        document.getElementById('waIcon').className = 'fab fa-whatsapp';
    }

    function sendQuickMessage(type) {
        const msg = WA_MESSAGES[type] || WA_MESSAGES.inquiry;
        window.open('https://wa.me/' + WA_NUMBER + '?text=' + encodeURIComponent(msg), '_blank');
    }

    function sendCustomMessage() {
        const input = document.getElementById('waMessage');
        const msg = input.value.trim();
        if (msg) {
            window.open('https://wa.me/' + WA_NUMBER + '?text=' + encodeURIComponent(msg), '_blank');
            input.value = '';
        }
    }

    // Product inquiry helper (used in product pages)
    function inquireProduct(name, sku) {
        const msg = "Hello! I'm interested in:\n\n*" + name + "*\nSKU: " + sku + "\n\nPlease share more details.";
        window.open('https://wa.me/' + WA_NUMBER + '?text=' + encodeURIComponent(msg), '_blank');
    }

    // Share product on WhatsApp
    function shareProduct(name, url) {
        const msg = "Check out this beautiful piece from Sevens Gold!\n\n" + name + "\n" + url;
        window.open('https://wa.me/?text=' + encodeURIComponent(msg), '_blank');
    }
    </script>

    <!-- Search Modal -->
    <div class="modal fade" id="searchModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body">
                    <form action="<?php echo SITE_URL; ?>/search" method="GET">
                        <div class="search-input-group">
                            <input type="text" name="q" placeholder="Search for jewelry..." class="form-control" autofocus>
                            <button type="submit"><i class="fas fa-search"></i></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <!-- Custom JS -->
    <script src="<?php echo SITE_URL; ?>/public/js/main.js"></script>
</body>
</html>
