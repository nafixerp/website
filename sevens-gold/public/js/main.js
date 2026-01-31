/**
 * Sevens Gold - Main JavaScript
 */

$(document).ready(function() {
    // Newsletter Form
    $('#newsletterForm').on('submit', function(e) {
        e.preventDefault();
        var email = $(this).find('input[name="email"]').val();
        
        $.ajax({
            url: '/api/newsletter',
            method: 'POST',
            data: { email: email },
            success: function(response) {
                if (response.success) {
                    alert('Thank you for subscribing!');
                    $('#newsletterForm')[0].reset();
                } else {
                    alert(response.error || 'Something went wrong');
                }
            },
            error: function() {
                alert('Failed to subscribe. Please try again.');
            }
        });
    });

    // Product Enquiry Form
    $('#productEnquiryForm').on('submit', function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        
        $.ajax({
            url: '/api/enquiry',
            method: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    alert('Thank you! We will contact you soon.');
                    $('#enquiryModal').modal('hide');
                    $('#productEnquiryForm')[0].reset();
                } else {
                    alert(response.error || 'Something went wrong');
                }
            },
            error: function() {
                alert('Failed to submit enquiry. Please try again.');
            }
        });
    });

    // Smooth scroll
    $('a[href^="#"]').on('click', function(e) {
        var target = $(this.getAttribute('href'));
        if (target.length) {
            e.preventDefault();
            $('html, body').animate({
                scrollTop: target.offset().top - 80
            }, 500);
        }
    });

    // Header scroll effect
    $(window).on('scroll', function() {
        if ($(this).scrollTop() > 50) {
            $('.main-header').addClass('scrolled');
        } else {
            $('.main-header').removeClass('scrolled');
        }
    });

    // Lazy load images
    if ('IntersectionObserver' in window) {
        var lazyImages = document.querySelectorAll('img[data-src]');
        var imageObserver = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    var img = entry.target;
                    img.src = img.dataset.src;
                    img.removeAttribute('data-src');
                    imageObserver.unobserve(img);
                }
            });
        });
        lazyImages.forEach(function(img) {
            imageObserver.observe(img);
        });
    }
});

// Quick View function
function quickView(productId) {
    // Implement quick view modal
    console.log('Quick view:', productId);
}

// Add to Wishlist
function addToWishlist(productId) {
    alert('Added to wishlist!');
}

// Open Lightbox
function openLightbox() {
    // Implement lightbox
    console.log('Opening lightbox');
}

// Open 360 View
function open360View() {
    // Implement 360 view
    console.log('Opening 360 view');
}

// Update Gold Rate (called periodically)
function updateGoldRate() {
    $.get('/api/gold-rate', function(response) {
        if (response.success && response.data) {
            $('.rate-22k').text('₹' + response.data.gold_22k);
            $('.rate-24k').text('₹' + response.data.gold_24k);
        }
    });
}
