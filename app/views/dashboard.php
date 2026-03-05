<?php $this->call->view('admin_header', $data); ?>

<!-- Top Bar -->
<div class="admin-topbar">
    <div>
        <h1>Dashboard</h1>
        <p>Welcome to OrMin Heritage Museum Management System</p>
    </div>
    <div class="user-info">
        <div class="user-details">
            <div class="user-name"><?php echo isset($_SESSION['username']) ? $_SESSION['username'] : 'Admin'; ?></div>
            <div class="user-role"><?php echo isset($_SESSION['role']) ? $_SESSION['role'] : 'Administrator'; ?></div>
        </div>
        <div class="user-avatar">
            <?php echo isset($_SESSION['username']) ? strtoupper(substr($_SESSION['username'], 0, 1)) : 'A'; ?>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="stats-grid">
    <div class="stats-card">
        <div class="stats-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
        </div>
        <div>
            <div class="stats-value"><?php echo $stats['total_artifacts']; ?></div>
            <div class="stats-label">Total Artifacts</div>
        </div>
    </div>
    
    <div class="stats-card">
        <div class="stats-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="5" height="5" rx="0.5"/><rect x="16" y="3" width="5" height="5" rx="0.5"/><rect x="3" y="16" width="5" height="5" rx="0.5"/><rect x="4.5" y="4.5" width="2" height="2" fill="currentColor" stroke="none"/><rect x="17.5" y="4.5" width="2" height="2" fill="currentColor" stroke="none"/><rect x="4.5" y="17.5" width="2" height="2" fill="currentColor" stroke="none"/><path d="M16 16h2v2h-2z" fill="currentColor" stroke="none"/><path d="M16 20h2"/><path d="M20 16v2"/><path d="M20 20h1"/></svg>
        </div>
        <div>
            <div class="stats-value"><?php echo $stats['active_qr']; ?></div>
            <div class="stats-label">Active QR Codes</div>
        </div>
    </div>
    
    <div class="stats-card">
        <div class="stats-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
        </div>
        <div>
            <div class="stats-value"><?php echo $stats['pending_remarks']; ?></div>
            <div class="stats-label">Pending Remarks</div>
        </div>
    </div>
</div>

<!-- Top Scanned Today -->
<div class="card" style="display:flex; flex-direction:column; gap:1rem;">
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h2 style="margin:0;">Top Scanned Today</h2>
        <a href="<?php echo BASE_URL; ?>admin/reports" class="btn-secondary btn-small">View Reports</a>
    </div>
    <?php if (!empty($top_scanned_today) && is_array($top_scanned_today)): ?>
        <ol style="list-style:none; margin:0; padding:0; display:flex; gap:1rem; flex-wrap:wrap;">
            <?php foreach ($top_scanned_today as $idx => $row): ?>
                <li style="flex:1; min-width:180px; background:#F7F9F8; border:1px solid #E3E7E5; border-radius:10px; padding:1rem; display:flex; align-items:center; gap:0.875rem;">
                    <div style="width:36px; height:36px; border-radius:8px; background:#E8EEE9; display:flex; align-items:center; justify-content:center; flex-shrink:0; color:#284139;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    </div>
                    <div style="flex:1; overflow:hidden;">
                        <div style="font-weight:600; font-size:0.875rem; white-space:nowrap; overflow:hidden; text-overflow:ellipsis"><?php echo htmlspecialchars($row['artifact_name'] ?? 'Unknown'); ?></div>
                        <div style="color:#6B7B78; font-size:0.8rem; margin-top:0.15rem;"><?php echo (int)($row['scans'] ?? 0); ?> scans today</div>
                    </div>
                </li>
            <?php endforeach; ?>
        </ol>
    <?php else: ?>
        <div style="color:#6B7B78; font-size:0.9rem;">No scans recorded today.</div>
    <?php endif; ?>
</div>

<!-- Quick Actions -->
<div class="card">
    <h2>Quick Actions</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 0.875rem;">
        <a href="<?php echo BASE_URL; ?>admin/add-artifact" class="btn-primary btn-large">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Add New Artifact
        </a>
        <a href="<?php echo BASE_URL; ?>admin/add-remark" class="btn-secondary btn-large">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14c0 1.1.9 2 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
            Daily Remarks
        </a>
        <a href="<?php echo BASE_URL; ?>admin/qr-codes" class="btn-secondary btn-large">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="5" height="5"/><rect x="16" y="3" width="5" height="5"/><rect x="3" y="16" width="5" height="5"/><rect x="4.5" y="4.5" width="2" height="2" fill="currentColor" stroke="none"/><rect x="17.5" y="4.5" width="2" height="2" fill="currentColor" stroke="none"/><rect x="4.5" y="17.5" width="2" height="2" fill="currentColor" stroke="none"/></svg>
            Manage QR Codes
        </a>
        <a href="<?php echo BASE_URL; ?>admin/reports" class="btn-secondary btn-large">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
            View Reports
        </a>
    </div>
</div>

<!-- Recent Artifacts -->
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem;">
        <h2 style="margin:0;">Recent Artifacts</h2>
        <a href="<?php echo BASE_URL; ?>admin/artifacts" class="btn-secondary btn-small">View All</a>
    </div>
    
    <div style="overflow-x: auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Artifact Name</th>
                    <th>Category</th>
                    <th>QR Status</th>
                    <th>Date Added</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (isset($artifacts) && !empty($artifacts)): ?>
                    <?php foreach ($artifacts as $artifact): ?>
                        <tr>
                            <td>
                                <div style="font-weight: 500;"><?php echo $artifact['name']; ?></div>
                            </td>
                            <td><?php echo $artifact['category']; ?></td>
                            <td>
                                <span class="badge <?php echo $artifact['qr_status'] == 'Active' ? 'badge-success' : 'badge-warning'; ?>">
                                    <?php echo $artifact['qr_status']; ?>
                                </span>
                            </td>
                            <td><?php echo $artifact['date_added']; ?></td>
                            <td>
                                <span class="badge <?php echo $artifact['status'] == 'Complete' ? 'badge-success' : 'badge-warning'; ?>">
                                    <?php echo $artifact['status']; ?>
                                </span>
                            </td>
                            <td>
                                <div style="display: flex; gap: 0.5rem;">
                                    <a href="<?php echo BASE_URL; ?>admin/edit-artifact/<?php echo $artifact['id']; ?>" class="btn-small btn-secondary">Edit</a>
                                    <a href="<?php echo BASE_URL; ?>admin/add-remark/<?php echo $artifact['id']; ?>" class="btn-small btn-primary">Add Remark</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 3rem;">
                            <p style="color: #6B7B78;">No artifacts found.</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $this->call->view('admin_footer'); ?>
