<!-- Page Header -->
<section class="page-header offers-header">
    <div class="container">
        <h1>Offers & Promotions</h1>
        <p>Exclusive deals on our finest jewelry collections</p>
    </div>
</section>

<!-- Current Offers -->
<section class="offers-section">
    <div class="container">
        <?php if (!empty($offers)): ?>
        <div class="row">
            <?php foreach ($offers as $offer): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="offer-card">
                    <?php if ($offer['image']): ?>
                    <div class="offer-image">
                        <img src="<?php echo SITE_URL; ?>/public/images/offers/<?php echo $offer['image']; ?>" alt="<?php echo $offer['title']; ?>">
                    </div>
                    <?php endif; ?>
                    <div class="offer-content">
                        <div class="offer-badge">
                            <?php if ($offer['discount_type'] === 'percentage'): ?>
                            <?php echo $offer['discount_value']; ?>% OFF
                            <?php elseif ($offer['discount_type'] === 'making_charges'): ?>
                            <?php echo $offer['discount_value']; ?>% OFF Making
                            <?php else: ?>
                            ₹<?php echo number_format($offer['discount_value']); ?> OFF
                            <?php endif; ?>
                        </div>
                        <h4><?php echo $offer['title']; ?></h4>
                        <p><?php echo $offer['description']; ?></p>
                        <?php if ($offer['coupon_code']): ?>
                        <div class="coupon-code">
                            Use Code: <strong><?php echo $offer['coupon_code']; ?></strong>
                        </div>
                        <?php endif; ?>
                        <div class="offer-validity">
                            <i class="fas fa-calendar"></i>
                            Valid till <?php echo date('d M Y', strtotime($offer['end_date'])); ?>
                        </div>
                        <?php if ($offer['terms_conditions']): ?>
                        <div class="offer-terms">
                            <small><?php echo $offer['terms_conditions']; ?></small>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="no-offers text-center py-5">
            <i class="fas fa-gift fa-4x mb-3" style="color: #d4af37;"></i>
            <h3>No Active Offers</h3>
            <p>Check back soon for exciting offers and promotions!</p>
            <a href="<?php echo SITE_URL; ?>/collections" class="btn btn-gold">Browse Collections</a>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Loyalty Program -->
<section class="loyalty-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2>Sevens Gold Rewards</h2>
                <p class="lead">Join our loyalty program and earn points on every purchase</p>
                <ul class="loyalty-benefits">
                    <li><i class="fas fa-star"></i> Earn 1 point for every ₹100 spent</li>
                    <li><i class="fas fa-gift"></i> Exclusive member-only offers</li>
                    <li><i class="fas fa-birthday-cake"></i> Special birthday discounts</li>
                    <li><i class="fas fa-bell"></i> Early access to new collections</li>
                    <li><i class="fas fa-users"></i> Referral bonuses</li>
                </ul>
                <a href="<?php echo SITE_URL; ?>/contact" class="btn btn-gold">Join Now</a>
            </div>
            <div class="col-lg-6">
                <div class="loyalty-tiers">
                    <div class="tier bronze">
                        <h5>Bronze</h5>
                        <p>0-5000 points</p>
                        <span>5% discount</span>
                    </div>
                    <div class="tier silver">
                        <h5>Silver</h5>
                        <p>5001-15000 points</p>
                        <span>8% discount</span>
                    </div>
                    <div class="tier gold">
                        <h5>Gold</h5>
                        <p>15001-30000 points</p>
                        <span>12% discount</span>
                    </div>
                    <div class="tier platinum">
                        <h5>Platinum</h5>
                        <p>30000+ points</p>
                        <span>15% discount</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Festive Offers Banner -->
<section class="festive-banner">
    <div class="container text-center">
        <h2>Festive Season Offers Coming Soon!</h2>
        <p>Special collections and discounts for Onam, Vishu, and wedding season</p>
        <form class="notify-form" id="notifyForm">
            <input type="email" name="email" placeholder="Enter email to get notified" required>
            <button type="submit" class="btn btn-gold">Notify Me</button>
        </form>
    </div>
</section>
