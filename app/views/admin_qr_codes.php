<?php $this->call->view('admin_header', $data); ?>

<!-- Page Header with Search and Filters -->
<div class="admin-topbar" style="margin-bottom: 2rem;">
    <div>
        <h1 class="h1">QR Code Management</h1>
        <p class="body-large" style="color: var(--color-text-secondary); margin-top: var(--space-2);">
            Manage QR codes for artifacts - both Information and AR Navigation codes
        </p>
    </div>
</div>

<!-- Search and Filter Section -->
<div style="background: white; padding: 1.5rem; border-radius: 16px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06); margin-bottom: 2rem;">
    <form id="qrFilterForm" method="get" action="<?php echo BASE_URL; ?>admin/qr-codes">
    <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 1rem; align-items: end;">
        <div>
            <input type="text" 
                   id="searchQR" name="q"
                   value="<?php echo isset($q) ? htmlspecialchars($q) : ''; ?>"
                   placeholder="Search QR codes by artifact name..." 
                   style="width: 100%; padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 12px; font-family: 'Outfit', sans-serif; font-size: 0.95rem;">
        </div>
        <div>
            <select id="filterInfoStatus" name="info_status"
                    style="width: 100%; padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 12px; font-family: 'Outfit', sans-serif; font-size: 0.95rem;">
                <option value="">Info QR Status</option>
                <option value="Active">Active</option>
                <option value="Inactive">Inactive</option>
            </select>
        </div>
        <div>
            <select id="filterNavStatus" name="nav_status"
                    style="width: 100%; padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 12px; font-family: 'Outfit', sans-serif; font-size: 0.95rem;">
                <option value="">Nav QR Status</option>
                <option value="Active">Active</option>
                <option value="Inactive">Inactive</option>
            </select>
        </div>
    </div>
    </form>
</div>

<h2 class="h2" style="margin-bottom: 1.5rem; font-family: 'Playfair Display', serif; color: #284139;">QR Code Collection</h2>

<div style="display:flex; gap:0.5rem; align-items:center; margin-bottom:1rem;">
    <a class="btn-secondary" href="<?php echo BASE_URL; ?>admin/generate-qr-all">Ensure Tokens</a>
    <a class="btn-secondary" href="<?php echo BASE_URL; ?>admin/rebuild-qr-urls">Rebuild QR URLs</a>
</div>

<!-- QR Codes Table -->
<div class="card">
    <div style="overflow-x: auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Artifact Name</th>
                    <th>Info QR Status</th>
                    <th>Nav QR Status</th>
                    <th>Last Scan</th>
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
                            <td>
                                <span class="badge <?php echo $artifact['qr_info_status'] == 'Active' ? 'badge-success' : 'badge-warning'; ?>">
                                    <?php echo $artifact['qr_info_status']; ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge <?php echo $artifact['qr_nav_status'] == 'Active' ? 'badge-success' : 'badge-warning'; ?>">
                                    <?php echo $artifact['qr_nav_status']; ?>
                                </span>
                            </td>
                            <td><?php echo $artifact['last_scan']; ?></td>
                            <td>
                                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                                    <a href="<?php echo BASE_URL; ?>admin/generate-qr/<?php echo $artifact['id']; ?>" 
                                       class="btn-small btn-primary"
                                       title="View QR Codes">
                                        View QR Codes
                                    </a>
                                    <a href="<?php echo BASE_URL; ?>admin/qr-image/<?php echo $artifact['id']; ?>?type=ar" class="btn-small btn-secondary" title="Download AR QR">AR QR</a>
                                    <a href="<?php echo BASE_URL; ?>admin/qr-image/<?php echo $artifact['id']; ?>?type=info" class="btn-small btn-secondary" title="Download Info QR">Info QR</a>
                                    <a href="<?php echo BASE_URL; ?>admin/regenerate-qr/<?php echo $artifact['id']; ?>" 
                                       class="btn-small btn-secondary"
                                       title="Regenerate QR Codes">
                                        Regenerate
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 4rem;">
                            <div style="max-width: 400px; margin: 0 auto;">
                                <div style="font-size: 4rem; margin-bottom: 1rem; opacity: 0.3; filter: sepia(1) saturate(0.8) hue-rotate(330deg) brightness(0.5);">📱</div>
                                <h3 style="font-family: 'Playfair Display', serif; color: #284139; margin-bottom: 0.5rem;">No QR Codes Found</h3>
                                <p style="color: #6c757d; margin-bottom: 2rem;">QR codes will appear here once artifacts are added to the collection.</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- QR Code Info -->
<div style="background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%); padding: 2.5rem; border-radius: 20px; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08); margin-top: 3rem; border-left: 6px solid #BB6830;">
    <h2 class="h2" style="margin-bottom: 2rem; font-family: 'Playfair Display', serif; color: #284139;">
        About Our Two QR Code System
    </h2>
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2.5rem;">
        <div style="background: white; padding: 2rem; border-radius: 16px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06); transition: transform 0.3s ease;">
            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
                <div style="font-size: 3rem; filter: sepia(1) saturate(0.8) hue-rotate(330deg) brightness(0.5);">📱</div>
                <h3 class="h3" style="font-family: 'Playfair Display', serif; color: #284139;">Artifact Information QR</h3>
            </div>
            <p class="body" style="color: #6c757d; line-height: 1.8;">
                Provides comprehensive details about the artifact including description, historical context, images, and metadata. Visitors scan this code to learn about the item.
            </p>
        </div>
        
        <div style="background: white; padding: 2rem; border-radius: 16px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06); transition: transform 0.3s ease;">
            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
                <div style="font-size: 3rem; filter: sepia(1) saturate(0.8) hue-rotate(330deg) brightness(0.5);">🗺️</div>
                <h3 class="h3" style="font-family: 'Playfair Display', serif; color: #284139;">AR Navigation QR</h3>
            </div>
            <p class="body" style="color: #6c757d; line-height: 1.8;">
                Activates augmented reality navigation to guide visitors to the artifact's physical location within the museum. Uses AR technology for intuitive wayfinding.
            </p>
        </div>
    </div>
</div>

<?php $this->call->view('admin_footer'); ?>

<script>
    // Debounced auto-submit to match Manage Artifacts UX
    (function(){
        var form = document.getElementById('qrFilterForm');
        if (!form) return;
        var input = document.getElementById('searchQR');
        var timer = null;
        if (input) {
            input.addEventListener('input', function(){
                if (timer) clearTimeout(timer);
                timer = setTimeout(function(){ form.submit(); }, 350);
            });
            input.addEventListener('keydown', function(e){ if (e.key === 'Enter') { e.preventDefault(); form.submit(); } });
        }
        // Submit when selects change
        var info = document.getElementById('filterInfoStatus');
        var nav = document.getElementById('filterNavStatus');
        if (info) info.addEventListener('change', function(){ form.submit(); });
        if (nav) nav.addEventListener('change', function(){ form.submit(); });
    })();
</script>
