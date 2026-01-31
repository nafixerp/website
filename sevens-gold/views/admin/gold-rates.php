<h2>Gold Rate Management</h2>

<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="admin-card">
            <div class="card-header">
                <h4>Update Today's Rate</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    
                    <div class="form-group">
                        <label class="form-label">22K Gold (₹/gram) *</label>
                        <input type="number" name="gold_22k" class="form-control" step="0.01" value="<?php echo $currentRate['gold_22k'] ?? ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">24K Gold (₹/gram) *</label>
                        <input type="number" name="gold_24k" class="form-control" step="0.01" value="<?php echo $currentRate['gold_24k'] ?? ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">18K Gold (₹/gram)</label>
                        <input type="number" name="gold_18k" class="form-control" step="0.01" value="<?php echo $currentRate['gold_18k'] ?? ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Silver (₹/gram)</label>
                        <input type="number" name="silver" class="form-control" step="0.01" value="<?php echo $currentRate['silver'] ?? ''; ?>">
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Update Rates</button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6 mb-4">
        <div class="admin-card">
            <div class="card-header">
                <h4>Rate History</h4>
            </div>
            <div class="card-body" style="overflow-x: auto;">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>22K</th>
                            <th>24K</th>
                            <th>18K</th>
                            <th>Silver</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rateHistory as $rate): ?>
                        <tr>
                            <td><?php echo date('d M Y', strtotime($rate['rate_date'])); ?></td>
                            <td>₹<?php echo number_format($rate['gold_22k'], 2); ?></td>
                            <td>₹<?php echo number_format($rate['gold_24k'], 2); ?></td>
                            <td><?php echo $rate['gold_18k'] ? '₹' . number_format($rate['gold_18k'], 2) : '-'; ?></td>
                            <td><?php echo $rate['silver'] ? '₹' . number_format($rate['silver'], 2) : '-'; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
