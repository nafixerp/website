<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Enquiries</h2>
    <a href="<?php echo SITE_URL; ?>/admin/enquiries/export" class="btn btn-primary">
        <i class="fas fa-download"></i> Export CSV
    </a>
</div>

<!-- Filters -->
<div class="admin-card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <select name="type" class="form-select">
                    <option value="">All Types</option>
                    <option value="general" <?php echo ($filters['type'] ?? '') === 'general' ? 'selected' : ''; ?>>General</option>
                    <option value="product" <?php echo ($filters['type'] ?? '') === 'product' ? 'selected' : ''; ?>>Product</option>
                    <option value="custom_design" <?php echo ($filters['type'] ?? '') === 'custom_design' ? 'selected' : ''; ?>>Custom Design</option>
                    <option value="appointment" <?php echo ($filters['type'] ?? '') === 'appointment' ? 'selected' : ''; ?>>Appointment</option>
                </select>
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="new" <?php echo ($filters['status'] ?? '') === 'new' ? 'selected' : ''; ?>>New</option>
                    <option value="contacted" <?php echo ($filters['status'] ?? '') === 'contacted' ? 'selected' : ''; ?>>Contacted</option>
                    <option value="in_progress" <?php echo ($filters['status'] ?? '') === 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                    <option value="completed" <?php echo ($filters['status'] ?? '') === 'completed' ? 'selected' : ''; ?>>Completed</option>
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="<?php echo SITE_URL; ?>/admin/enquiries" class="btn btn-outline-primary">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Enquiries Table -->
<div class="admin-card">
    <div class="card-body" style="overflow-x: auto;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Contact</th>
                    <th>Type</th>
                    <th>Message</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($enquiries)): ?>
                    <?php foreach ($enquiries as $enquiry): ?>
                    <tr>
                        <td>#<?php echo $enquiry['id']; ?></td>
                        <td>
                            <strong><?php echo $enquiry['name']; ?></strong>
                            <?php if ($enquiry['product_name']): ?>
                            <br><small class="text-muted">Product: <?php echo $enquiry['product_name']; ?></small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php echo $enquiry['email']; ?><br>
                            <a href="tel:<?php echo $enquiry['phone']; ?>"><?php echo $enquiry['phone']; ?></a>
                        </td>
                        <td><?php echo ucfirst(str_replace('_', ' ', $enquiry['type'])); ?></td>
                        <td><?php echo substr($enquiry['message'] ?? '', 0, 50); ?>...</td>
                        <td>
                            <span class="badge badge-<?php 
                                echo $enquiry['status'] === 'new' ? 'warning' : 
                                    ($enquiry['status'] === 'completed' ? 'success' : 
                                    ($enquiry['status'] === 'closed' ? 'danger' : 'info')); 
                            ?>">
                                <?php echo ucfirst($enquiry['status']); ?>
                            </span>
                        </td>
                        <td><?php echo date('d M Y H:i', strtotime($enquiry['created_at'])); ?></td>
                        <td>
                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#updateModal<?php echo $enquiry['id']; ?>">
                                Update
                            </button>
                        </td>
                    </tr>
                    
                    <!-- Update Modal -->
                    <div class="modal fade" id="updateModal<?php echo $enquiry['id']; ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form method="POST" action="<?php echo SITE_URL; ?>/admin/enquiries/update/<?php echo $enquiry['id']; ?>">
                                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Update Enquiry #<?php echo $enquiry['id']; ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label class="form-label">Status</label>
                                            <select name="status" class="form-select">
                                                <option value="new" <?php echo $enquiry['status'] === 'new' ? 'selected' : ''; ?>>New</option>
                                                <option value="contacted" <?php echo $enquiry['status'] === 'contacted' ? 'selected' : ''; ?>>Contacted</option>
                                                <option value="in_progress" <?php echo $enquiry['status'] === 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                                                <option value="completed" <?php echo $enquiry['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                                <option value="closed" <?php echo $enquiry['status'] === 'closed' ? 'selected' : ''; ?>>Closed</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">Admin Notes</label>
                                            <textarea name="admin_notes" class="form-control" rows="3"><?php echo $enquiry['admin_notes']; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Save</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="8" class="text-center">No enquiries found</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
