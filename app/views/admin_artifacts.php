<?php $this->call->view('admin_header', $data); ?>

<!-- Top Bar -->
<div class="admin-topbar">
    <div>
        <h1>Manage Artifacts</h1>
        <p>View and manage all artifacts in the collection</p>
    </div>
    <div>
        <a href="<?php echo BASE_URL; ?>admin/add-artifact" class="btn-primary btn-large">
            Add New Artifact
        </a>
    </div>
</div>

<!-- Search and Filter Section -->
<div class="card" style="margin-bottom: 2rem;">
    <form id="artifactFilterForm" method="get" action="" style="margin:0;">
    <div style="display: grid; grid-template-columns: 1fr auto; gap: 1rem; align-items: center;">
        <div>
            <input type="text" id="searchArtifact" name="q" value="<?php echo isset($q) ? htmlspecialchars($q) : ''; ?>" placeholder="Search artifacts by code..." 
                   style="width: 100%; padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 12px; font-size: 0.95rem; transition: all 0.3s ease;">
        </div>
        <div style="display: flex; gap: 0.75rem;">
            <select name="category" style="padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 12px; font-size: 0.95rem; min-width: 170px;">
                <option value="">All Categories</option>
                <?php if (isset($categories) && is_array($categories)): ?>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo (isset($selected_category) && $selected_category === $cat) ? 'selected' : ''; ?>><?php echo htmlspecialchars($cat); ?></option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
            <select name="status" style="padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 12px; font-size: 0.95rem; min-width: 150px;">
                <option value="">All Status</option>
                <?php if (isset($statuses) && is_array($statuses)): ?>
                    <?php foreach ($statuses as $st): ?>
                        <option value="<?php echo htmlspecialchars($st); ?>" <?php echo (isset($selected_status) && $selected_status === $st) ? 'selected' : ''; ?>><?php echo htmlspecialchars($st); ?></option>
                    <?php endforeach; ?>
                <?php else: ?>
                    <option value="">No status available</option>
                <?php endif; ?>
            </select>
        </div>
    </div>
    </form>
</div>

<script>
    (function(){
        const form = document.getElementById('artifactFilterForm');
        if (!form) return;
        const input = document.getElementById('searchArtifact');
        const selects = form.querySelectorAll('select[name="category"], select[name="status"]');
        let debounceTimer = null;

        if (input) {
            input.addEventListener('input', function(){
                if (debounceTimer) clearTimeout(debounceTimer);
                debounceTimer = setTimeout(function(){ form.submit(); }, 350);
            });
        }

        selects.forEach(function(sel){
            sel.addEventListener('change', function(){ form.submit(); });
        });
    })();
</script>

<!-- Artifacts Table -->
<div class="card">
    <div style="margin-bottom: 1.5rem;">
        <h2 style="font-family: 'Playfair Display', serif; color: #284139; font-size: 1.5rem; margin: 0;">Artifact Collection</h2>
    </div>
    <div style="overflow-x: auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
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
                            <td><?php echo $artifact['id']; ?></td>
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
                                <?php
                                    $statusClass = 'badge-warning';
                                    if (isset($artifact['status'])) {
                                        if ($artifact['status'] === 'Complete') {
                                            $statusClass = 'badge-success';
                                        } elseif ($artifact['status'] === 'Pending') {
                                            $statusClass = 'badge-pending';
                                        } elseif ($artifact['status'] === 'Draft') {
                                            $statusClass = 'badge-draft';
                                        } else {
                                            $statusClass = 'badge-warning';
                                        }
                                    }
                                ?>
                                <span class="badge <?php echo $statusClass; ?>">
                                    <?php echo htmlspecialchars($artifact['status']); ?>
                                </span>
                            </td>
                            <td>
                                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                                                            <button type="button" class="btn-small btn-secondary view-artifact-btn" data-id="<?php echo $artifact['id']; ?>" title="View Artifact">View</button>
                                    <a href="<?php echo BASE_URL; ?>admin/edit-artifact/<?php echo $artifact['id']; ?>" 
                                       class="btn-small btn-primary"
                                       title="Edit Artifact">
                                        Edit
                                    </a>
                                    <a href="<?php echo BASE_URL; ?>admin/generate-qr/<?php echo $artifact['id']; ?>" 
                                       class="btn-small btn-secondary"
                                       title="Generate QR Code">
                                        QR Code
                                    </a>
                                    <a href="<?php echo BASE_URL; ?>admin/add-remark/<?php echo $artifact['id']; ?>" 
                                       class="btn-small btn-primary"
                                       title="Add Remark">
                                        Remark
                                    </a>
                                    <a href="<?php echo BASE_URL; ?>admin/delete-artifact/<?php echo $artifact['id']; ?>" 
                                       class="btn-small btn-danger" 
                                       onclick="return confirm('Are you sure you want to delete this artifact? This action cannot be undone.')"
                                       title="Delete Artifact">
                                        Delete
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 4rem;">
                            <div style="max-width: 400px; margin: 0 auto;">
                                <div style="font-size: 4rem; margin-bottom: 1rem; opacity: 0.3; filter: sepia(1) saturate(0.8) hue-rotate(330deg) brightness(0.5);">🏺</div>
                                <h3 style="font-family: 'Playfair Display', serif; color: #284139; margin-bottom: 0.5rem;">No Artifacts Found</h3>
                                <p style="color: #6c757d; margin-bottom: 2rem;">Start building your collection by adding your first artifact.</p>
                                <a href="<?php echo BASE_URL; ?>admin/add-artifact" class="btn-primary btn-large">
                                    Add Your First Artifact
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $this->call->view('admin_footer'); ?>

<!-- Modal styles scoped for admin artifact overlay (adapted from artifact_detail) -->
<style>
    #artifact-modal { display:none; position:fixed; inset:0; background:rgba(0,0,0,0.6); z-index:4000; align-items:center; justify-content:center; padding:24px; }
    #artifact-modal-card { background:#fff; border-radius:16px; max-width:1200px; width:100%; max-height:92vh; overflow:auto; padding:24px; position:relative; box-shadow:0 30px 60px rgba(0,0,0,0.35); }
    .artifact-detail-grid { display:grid; grid-template-columns: 1.2fr 1fr; gap: 2rem; align-items:start; }
    .gallery-section .main-image-container { position:relative; background:#fff; border-radius:20px; overflow:hidden; box-shadow:0 20px 60px rgba(0,0,0,0.08); margin-bottom:1.25rem; }
    .gallery-section .main-image-container img { width:100%; height:420px; object-fit:cover; transition:transform .6s ease; }
    .status-badge { position:absolute; top:16px; right:16px; padding:8px 12px; background:rgba(40,65,57,0.95); color:#f6e8d6; font-size:12px; font-weight:700; border-radius:20px; text-transform:uppercase; }
    .thumbnail-gallery { display:grid; grid-template-columns: repeat(4, 1fr); gap:0.75rem; margin-bottom:1rem; }
    .thumbnail { height:100px; border-radius:12px; overflow:hidden; cursor:pointer; border:3px solid transparent; transition:all .25s ease; }
    .thumbnail img { width:100%; height:100%; object-fit:cover; }
    .thumbnail:hover { transform:translateY(-4px); border-color:#e6efe7; box-shadow:0 8px 20px rgba(0,0,0,0.08); }
    .qr-card { background:#fff; padding:18px; border-radius:16px; box-shadow:0 12px 40px rgba(0,0,0,0.06); margin-top:1rem; }
    .category-badge { display:inline-block; padding:8px 14px; background:linear-gradient(135deg,#2b5f4f,#163a33); color:#f6e8d6; font-weight:700; border-radius:20px; margin-bottom:12px; }
    .artifact-title { font-family: 'Playfair Display', serif; font-size:28px; color:#163a33; margin:8px 0; }
    .artifact-description { color:#495057; margin-bottom:14px; }
    .info-card { background:#fff; padding:16px; border-radius:12px; box-shadow:0 12px 30px rgba(0,0,0,0.06); margin-bottom:12px; border-left:4px solid #2b5f4f; }
    .detail-row { display:grid; grid-template-columns:140px 1fr; gap:10px; padding:10px 0; border-bottom:1px solid rgba(40,65,57,0.06); }
    .detail-label { font-weight:700; color:#6c757d; }
    .detail-value { color:#223; }
    .action-buttons { display:flex; gap:8px; margin-top:12px; }
    .action-buttons .btn-primary { padding:10px 14px; background:linear-gradient(135deg,#2b5f4f,#163a33); color:#fff; border-radius:10px; border:none; cursor:pointer; }
    .action-buttons .btn-secondary { padding:10px 14px; background:#fff; color:#163a33; border:2px solid #163a33; border-radius:10px; cursor:pointer; }
    @media (max-width: 1024px) { .artifact-detail-grid { grid-template-columns: 1fr; } .gallery-section .main-image-container img { height:320px; } .thumbnail-gallery { grid-template-columns: repeat(4,1fr); } }
    @media (max-width: 600px) { .thumbnail-gallery { grid-template-columns: repeat(3,1fr); } }
</style>

<!-- Enhanced artifact modal using artifact_detail layout (no header/footer) -->
<div id="artifact-modal">
    <div id="artifact-modal-card">
        <button id="artifact-modal-close" aria-label="Close" style="position:absolute;top:10px;right:12px;background:transparent;border:none;font-size:26px;cursor:pointer;">×</button>
        <div class="detail-container" style="padding:0;">
            <div class="artifact-detail-grid">
                <div class="gallery-section">
                    <div class="main-image-container">
                        <img id="modalMainImage" src="" alt="" />
                        <span id="modalStatus" class="status-badge"></span>
                    </div>
                    <div id="modal-thumbnails" class="thumbnail-gallery"></div>

                    <div class="qr-card">
                        <h3 style="margin:0 0 12px 0;color:#2b5f4f;font-family:'Playfair Display',serif;">QR Codes</h3>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                            <div style="text-align:center;padding:10px;border-radius:10px;background:linear-gradient(135deg,rgba(40,65,57,0.03),rgba(187,104,48,0.03));">
                                <div style="width:110px;height:110px;background:#fff;border-radius:12px;display:inline-flex;align-items:center;justify-content:center;font-size:36px;">📱</div>
                                <p style="margin:8px 0 0 0;font-weight:700;color:#2b5f4f;">Artifact Information</p>
                                <p style="margin:4px 0 0 0;color:#6c757d;font-size:13px;">Scan for details</p>
                            </div>
                            <div style="text-align:center;padding:10px;border-radius:10px;background:linear-gradient(135deg,rgba(40,65,57,0.03),rgba(187,104,48,0.03));">
                                <div style="width:110px;height:110px;background:#fff;border-radius:12px;display:inline-flex;align-items:center;justify-content:center;font-size:36px;">🗺️</div>
                                <p style="margin:8px 0 0 0;font-weight:700;color:#2b5f4f;">AR Navigation</p>
                                <p style="margin:4px 0 0 0;color:#6c757d;font-size:13px;">Scan to locate</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="info-section">
                    <span id="modalCategory" class="category-badge"></span>
                    <h2 id="modalTitle" class="artifact-title"></h2>
                    <p id="modalDescription" class="artifact-description"></p>

                    <div class="info-card">
                        <h3 style="margin:0 0 8px 0;color:#2b5f4f;">Artifact Details</h3>
                        <div class="detail-row"><span class="detail-label">Period:</span><span id="detail-period" class="detail-value"></span></div>
                        <div class="detail-row"><span class="detail-label">Material:</span><span id="detail-material" class="detail-value"></span></div>
                        <div class="detail-row"><span class="detail-label">Origin:</span><span id="detail-origin" class="detail-value"></span></div>
                        <div class="detail-row"><span class="detail-label">Condition:</span><span id="detail-condition" class="detail-value"></span></div>
                        <div class="detail-row"><span class="detail-label">Date Added:</span><span id="detail-date" class="detail-value"></span></div>
                    </div>

                    <div class="info-card">
                        <h3 style="margin:0 0 8px 0;color:#2b5f4f;">Historical Context</h3>
                        <div id="detail-historical" style="color:#495057"></div>
                    </div>

                    <div class="action-buttons">
                        <button class="btn-primary" id="modalLocateBtn">📍 Locate Me (AR Navigation)</button>
                        <button class="btn-secondary" id="modalPrintBtn">🖨️ Print Info</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    (function(){
        const BASE_URL = '<?php echo BASE_URL; ?>';
        const modal = document.getElementById('artifact-modal');
        const closeBtn = document.getElementById('artifact-modal-close');
        const mainImg = document.getElementById('modalMainImage');
        const thumbnails = document.getElementById('modal-thumbnails');

        function showModal(){ modal.style.display='flex'; document.body.style.overflow='hidden'; }
        function hideModal(){ modal.style.display='none'; document.body.style.overflow=''; }

        closeBtn.addEventListener('click', hideModal);
        modal.addEventListener('click', function(e){ if (e.target === modal) hideModal(); });
        document.addEventListener('keydown', function(e){ if (e.key === 'Escape') hideModal(); });

        function formatDate(d){ if(!d) return ''; try{ const dt = new Date(d); return dt.toLocaleDateString(); }catch(e){ return d; } }

        function changeImage(src){ mainImg.style.opacity='0'; setTimeout(()=>{ mainImg.src = src; mainImg.style.opacity='1'; },120); }

        function populateArtifact(data){
            document.getElementById('modalTitle').textContent = data.name || '';
            document.getElementById('modalCategory').textContent = data.category || '';
            document.getElementById('modalDescription').innerHTML = data.description ? data.description.replace(/\n/g,'<br>') : '';
            document.getElementById('detail-period').textContent = data.period || '';
            document.getElementById('detail-material').textContent = data.material || '';
            document.getElementById('detail-origin').textContent = data.origin || '';
            document.getElementById('detail-condition').textContent = data.condition_status || '';
            document.getElementById('detail-date').textContent = formatDate(data.date_added || data.date_added);
            document.getElementById('detail-historical').innerHTML = data.historical_context ? data.historical_context.replace(/\n/g,'<br>') : '';
            document.getElementById('modalStatus').textContent = data.status || '';

            thumbnails.innerHTML = '';
            if (Array.isArray(data.images) && data.images.length){
                mainImg.src = data.images[0];
                data.images.forEach(function(src){
                    const t = document.createElement('div'); t.className='thumbnail';
                    const img = document.createElement('img'); img.src = src; img.alt='';
                    img.addEventListener('click', function(){ changeImage(src); });
                    t.appendChild(img); thumbnails.appendChild(t);
                });
            } else if (data.image){
                mainImg.src = data.image; thumbnails.innerHTML = '';
            } else {
                mainImg.src = '';
                thumbnails.innerHTML = '<div style="padding:20px;color:#777;">No images available</div>';
            }

            document.getElementById('modalLocateBtn').onclick = function(){ alert('AR Navigation coming soon!'); };
            document.getElementById('modalPrintBtn').onclick = function(){ window.print(); };
        }

        document.querySelectorAll('.view-artifact-btn').forEach(function(btn){
            btn.addEventListener('click', function(){
                const id = this.dataset.id;
                fetch(BASE_URL + 'admin/api/artifact/' + id)
                    .then(function(res){ if(!res.ok) throw res; return res.json(); })
                    .then(function(data){ populateArtifact(data); showModal(); })
                    .catch(function(err){ console.error('Failed to load artifact', err); alert('Failed to load artifact details'); });
            });
        });
    })();
</script>
