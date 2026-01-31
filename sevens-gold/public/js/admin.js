/**
 * Sevens Gold - Admin JavaScript
 */

$(document).ready(function() {
    // Sidebar Toggle
    $('#sidebarToggle').on('click', function() {
        $('.admin-sidebar').toggleClass('active');
    });

    // Confirm Delete
    $('.btn-delete').on('click', function(e) {
        if (!confirm('Are you sure you want to delete this item?')) {
            e.preventDefault();
        }
    });

    // Image Preview
    $('input[type="file"]').on('change', function(e) {
        var file = e.target.files[0];
        if (file) {
            var reader = new FileReader();
            reader.onload = function(e) {
                var preview = $(this).siblings('.image-preview');
                if (preview.length) {
                    preview.attr('src', e.target.result);
                }
            }.bind(this);
            reader.readAsDataURL(file);
        }
    });

    // Auto-generate slug
    $('input[name="name"]').on('blur', function() {
        var slugField = $('input[name="slug"]');
        if (slugField.length && !slugField.val()) {
            var slug = $(this).val()
                .toLowerCase()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/(^-|-$)/g, '');
            slugField.val(slug);
        }
    });

    // DataTable initialization (if available)
    if ($.fn.DataTable) {
        $('.data-table').DataTable({
            pageLength: 20,
            order: [[0, 'desc']]
        });
    }

    // Alert auto-dismiss
    setTimeout(function() {
        $('.alert-dismissible').fadeOut();
    }, 5000);
});
