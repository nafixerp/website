<h2>Dashboard</h2>

<!-- Stats Cards -->
<div class="stats-grid">
    <div class="stat-card primary">
        <h3><?php echo $stats['total_products']; ?></h3>
        <p>Total Products</p>
    </div>
    <div class="stat-card success">
        <h3><?php echo $stats['new_enquiries']; ?></h3>
        <p>New Enquiries</p>
    </div>
    <div class="stat-card warning">
        <h3><?php echo $stats['total_enquiries']; ?></h3>
        <p>Total Enquiries</p>
    </div>
    <div class="stat-card info">
        <h3><?php echo $stats['pending_appointments']; ?></h3>
        <p>Pending Appointments</p>
    </div>
</div>

<div class="row">
    <!-- Gold Rate Card -->
    <div class="col-lg-4 mb-4">
        <div class="admin-card">
            <div class="card-header">
                <h4>Today's Gold Rate</h4>
                <a href="<?php echo SITE_URL; ?>/admin/gold-rates" class="btn btn-sm btn-primary">Update</a>
            </div>
            <div class="card-body">
                <?php if ($goldRate): ?>
                <table class="admin-table">
                    <tr>
                        <td>22K Gold</td>
                        <td><strong>₹<?php echo number_format($goldRate['gold_22k'], 2); ?>/g</strong></td>
                    </tr>
                    <tr>
                        <td>24K Gold</td>
                        <td><strong>₹<?php echo number_format($goldRate['gold_24k'], 2); ?>/g</strong></td>
                    </tr>
                    <?php if ($goldRate['gold_18k']): ?>
                    <tr>
                        <td>18K Gold</td>
                        <td><strong>₹<?php echo number_format($goldRate['gold_18k'], 2); ?>/g</strong></td>
                    </tr>
                    <?php endif; ?>
                    <?php if ($goldRate['silver']): ?>
                    <tr>
                        <td>Silver</td>
                        <td><strong>₹<?php echo number_format($goldRate['silver'], 2); ?>/g</strong></td>
                    </tr>
                    <?php endif; ?>
                </table>
                <p class="text-muted mt-2 mb-0">Last updated: <?php echo date('d M Y', strtotime($goldRate['rate_date'])); ?></p>
                <?php else: ?>
                <p class="text-warning">No gold rate set. Please update.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Recent Enquiries -->
    <div class="col-lg-8 mb-4">
        <div class="admin-card">
            <div class="card-header">
                <h4>Recent Enquiries</h4>
                <a href="<?php echo SITE_URL; ?>/admin/enquiries" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body" style="overflow-x: auto;">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($recentEnquiries)): ?>
                            <?php foreach ($recentEnquiries as $enquiry): ?>
                            <tr>
                                <td><?php echo $enquiry['name']; ?></td>
                                <td><?php echo ucfirst($enquiry['type']); ?></td>
                                <td><?php echo $enquiry['phone']; ?></td>
                                <td>
                                    <span class="badge badge-<?php echo $enquiry['status'] === 'new' ? 'warning' : ($enquiry['status'] === 'completed' ? 'success' : 'info'); ?>">
                                        <?php echo ucfirst($enquiry['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('d M Y', strtotime($enquiry['created_at'])); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="text-center">No enquiries yet</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="admin-card">
    <div class="card-header">
        <h4>Quick Actions</h4>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3 mb-3">
                <a href="<?php echo SITE_URL; ?>/admin/products/add" class="btn btn-primary w-100">
                    <i class="fas fa-plus"></i> Add Product
                </a>
            </div>
            <div class="col-md-3 mb-3">
                <a href="<?php echo SITE_URL; ?>/admin/banners/add" class="btn btn-primary w-100">
                    <i class="fas fa-image"></i> Add Banner
                </a>
            </div>
            <div class="col-md-3 mb-3">
                <a href="<?php echo SITE_URL; ?>/admin/gold-rates" class="btn btn-primary w-100">
                    <i class="fas fa-coins"></i> Update Gold Rate
                </a>
            </div>
            <div class="col-md-3 mb-3">
                <a href="<?php echo SITE_URL; ?>/admin/enquiries/export" class="btn btn-outline-primary w-100">
                    <i class="fas fa-download"></i> Export Enquiries
                </a>
            </div>
        </div>
    </div>
</div>
