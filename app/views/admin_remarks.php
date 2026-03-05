<?php $this->call->view('admin_header', $data); ?>

<!-- Page Header -->
<div class="admin-topbar" style="margin-bottom: 2rem;">
    <div>
        <h1 class="h1">Daily Remarks</h1>
        <p class="body-large" style="color: var(--color-text-secondary); margin-top: var(--space-2);">
            View and manage daily observations and maintenance notes
        </p>
    </div>
    <div>
        <a href="<?php echo BASE_URL; ?>admin/add-remark" 
           class="btn-large"
           style="background: linear-gradient(135deg, #284139 0%, #1e322b 100%); color: white; border: none; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; padding: 0.875rem 1.75rem; border-radius: 12px; font-weight: 600; box-shadow: 0 4px 12px rgba(40, 65, 57, 0.3); transition: all 0.3s ease; font-family: 'Outfit', sans-serif;"
           onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 16px rgba(40, 65, 57, 0.4)'"
           onmouseout="this.style.transform=''; this.style.boxShadow='0 4px 12px rgba(40, 65, 57, 0.3)'">
            Add New Remark
        </a>
    </div>
</div>

<!-- Search and Filter Section -->
<div style="background: white; padding: 1.5rem; border-radius: 16px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06); margin-bottom: 2rem;">
    <form method="GET" action="<?php echo BASE_URL; ?>admin/remarks">
        <div style="display: grid; grid-template-columns: 2fr 1fr 1fr 1fr auto; gap: 1rem; align-items: end;">
            <div>
                <input type="text" 
                       id="searchRemarks" 
                       name="q"
                       value="<?php echo isset($filter_q) ? htmlspecialchars($filter_q) : ''; ?>"
                       placeholder="Search remarks by artifact or content..." 
                       style="width: 100%; padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 12px; font-family: 'Outfit', sans-serif; font-size: 0.95rem;">
            </div>
            <div>
                <input type="date" 
                       id="filterDate" 
                       name="date"
                       value="<?php echo isset($filter_date) ? htmlspecialchars($filter_date) : ''; ?>"
                       style="width: 100%; padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 12px; font-family: 'Outfit', sans-serif; font-size: 0.95rem;">
            </div>
            <div>
                <select id="filterAuthor" name="author"
                        style="width: 100%; padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 12px; font-family: 'Outfit', sans-serif; font-size: 0.95rem;">
                    <option value="">All Authors</option>
                    <?php if (!empty($remark_authors) && is_array($remark_authors)): ?>
                        <?php foreach ($remark_authors as $ra): ?>
                            <option value="<?php echo htmlspecialchars($ra); ?>" <?php echo (isset($filter_author) && $filter_author === $ra) ? 'selected' : ''; ?>><?php echo htmlspecialchars($ra); ?></option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>
            <div>
                <select id="filterStatus" name="status"
                        style="width: 100%; padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 12px; font-family: 'Outfit', sans-serif; font-size: 0.95rem;">
                    <option value="">All Status</option>
                    <option value="Pending" <?php echo (isset($filter_status) && $filter_status === 'Pending') ? 'selected' : ''; ?>>Pending</option>
                    <option value="Completed" <?php echo (isset($filter_status) && $filter_status === 'Completed') ? 'selected' : ''; ?>>Completed</option>
                </select>
            </div>
            <div style="display:flex; gap:0.5rem; align-items:center; justify-content:flex-end;">
                <a href="<?php echo BASE_URL; ?>admin/remarks" class="btn-secondary btn-small" style="padding:0.875rem 1.25rem; border-radius:12px; font-size:0.95rem;">Clear</a>
            </div>
        </div>
    </form>
</div>

<h2 class="h2" style="margin-bottom: 1.5rem; font-family: 'Playfair Display', serif; color: #284139;">Remark History</h2>

<?php if (!empty($flash_error)): ?>
    <div style="margin-bottom:1rem; color:#842029; background:#f8d7da; padding:0.75rem; border-radius:8px;"><?php echo $flash_error; ?></div>
<?php endif; ?>
<?php if (!empty($flash_success)): ?>
    <div style="margin-bottom:1rem; color:#0f5132; background:#d1e7dd; padding:0.75rem; border-radius:8px;"><?php echo $flash_success; ?></div>
<?php endif; ?>

<!-- Remarks Table -->
<div class="card">
    <div style="overflow-x: auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Artifact</th>
                    <th>Remark</th>
                    <th>Author</th>
                    <th>Status</th>
                    <th>Photo</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (isset($remarks) && !empty($remarks)): ?>
                    <?php foreach ($remarks as $remark): ?>
                        <tr>
                            <td><?php echo $remark['date']; ?></td>
                            <td>
                                <div style="font-weight: 500;"><?php echo $remark['artifact_name']; ?></div>
                            </td>
                            <td style="max-width:520px; white-space:normal;">
                                <?php
                                    $parts = [];
                                    if (!empty($remark['auto_summary'])) $parts[] = $remark['auto_summary'];
                                    if (!empty($remark['remark'])) $parts[] = $remark['remark'];
                                    echo nl2br(htmlspecialchars(implode("\n\n", $parts)));
                                ?>
                            </td>
                            <td><?php echo $remark['author']; ?></td>
                            <td>
                                <?php 
                                    $status = $remark['status'] ?? 'Pending';
                                    $badge_class = $status === 'Completed' ? 'badge-success' : 'badge-warning';
                                ?>
                                <span class="badge <?php echo $badge_class; ?>"><?php echo $status; ?></span>
                            </td>
                            <td>
                                <?php if (!empty($remark['damage_photo'])): ?>
                                    <a href="<?php echo BASE_URL . $remark['damage_photo']; ?>" target="_blank">
                                        <img src="<?php echo BASE_URL . $remark['damage_photo']; ?>" alt="damage" style="width:64px; height:64px; object-fit:cover; border-radius:8px;">
                                    </a>
                                <?php else: ?>
                                    —
                                <?php endif; ?>
                            </td>
                            <td>
                                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                                    <?php if ($status === 'Pending'): ?>
                                        <button onclick="updateRemarkStatus(<?php echo $remark['id']; ?>, 'Completed')" 
                                                class="btn-small"
                                                style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%); color: white; border: none; min-width: 85px; display: inline-flex; align-items: center; justify-content: center; gap: 0.35rem; padding: 0.5rem 1rem; border-radius: 8px; font-weight: 600; box-shadow: 0 2px 8px rgba(40, 167, 69, 0.3); transition: all 0.3s ease; font-family: 'Outfit', sans-serif; cursor: pointer;"
                                                onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(40, 167, 69, 0.4)'"
                                                onmouseout="this.style.transform=''; this.style.boxShadow='0 2px 8px rgba(40, 167, 69, 0.3)'"
                                                title="Mark as Completed">
                                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                                <polyline points="20 6 9 17 4 12"/>
                                            </svg>
                                            Complete
                                        </button>
                                    <?php else: ?>
                                        <button onclick="updateRemarkStatus(<?php echo $remark['id']; ?>, 'Pending')" 
                                                class="btn-small"
                                                style="background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%); color: white; border: none; min-width: 75px; display: inline-flex; align-items: center; justify-content: center; gap: 0.35rem; padding: 0.5rem 1rem; border-radius: 8px; font-weight: 600; box-shadow: 0 2px 8px rgba(255, 193, 7, 0.3); transition: all 0.3s ease; font-family: 'Outfit', sans-serif; cursor: pointer;"
                                                onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(255, 193, 7, 0.4)'"
                                                onmouseout="this.style.transform=''; this.style.boxShadow='0 2px 8px rgba(255, 193, 7, 0.3)'"
                                                title="Mark as Pending">
                                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                                <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/>
                                                <path d="M3 3v5h5"/>
                                            </svg>
                                            Reopen
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 4rem;">
                            <div style="max-width: 400px; margin: 0 auto;">
                                <div style="font-size: 4rem; margin-bottom: 1rem; opacity: 0.3; filter: sepia(1) saturate(0.8) hue-rotate(330deg) brightness(0.5);">📝</div>
                                <h3 style="font-family: 'Playfair Display', serif; color: #284139; margin-bottom: 0.5rem;">No Pending Remarks Found</h3>
                                <p style="color: #6c757d; margin-bottom: 2rem;">All remarks have been completed. Start documenting new observations.</p>
                                <a href="<?php echo BASE_URL; ?>admin/add-remark" class="btn-primary btn-large">
                                    Add New Remark
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Delete confirmation modal (overlay) - styled with admin theme -->
<div id="deleteModal" style="display:none; position:fixed; inset:0; z-index:1200; align-items:center; justify-content:center;">
    <div style="position:absolute; inset:0; background:rgba(40,65,57,0.45);" onclick="closeDeleteModal()"></div>
    <div class="card" style="position:relative; max-width:560px; width:92%; margin:auto; z-index:1210;">
        <div style="display:flex; gap:1rem; align-items:flex-start;">
            <div style="flex:0 0 56px; height:56px; border-radius:12px; background:linear-gradient(135deg, rgba(187,104,48,0.12) 0%, rgba(40,65,57,0.06) 100%); display:flex; align-items:center; justify-content:center; font-size:1.5rem;">⚠️</div>
            <div style="flex:1;">
                <h3 style="margin:0 0 0.25rem 0; font-family: 'Playfair Display', serif; color:var(--color-emerald-green);">Confirm Delete</h3>
                <p style="color:#6c757d; margin:0 0 1rem 0;">Are you sure you want to delete this remark? This action cannot be undone. The attached photo (if any) will also be removed from the server.</p>
                <div style="display:flex; gap:0.75rem; justify-content:flex-end;">
                    <button type="button" onclick="closeDeleteModal()" class="btn-secondary btn-small">Cancel</button>
                    <a id="confirmDeleteBtn" href="#" class="btn-danger btn-small">Delete</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function openDeleteModal(el) {
        try {
            var url = el.getAttribute('data-delete-url');
            var btn = document.getElementById('confirmDeleteBtn');
            if (btn) btn.setAttribute('href', url);
            var modal = document.getElementById('deleteModal');
            if (modal) modal.style.display = 'flex';
        } catch (e) { console.error(e); }
    }
    function closeDeleteModal() {
        var modal = document.getElementById('deleteModal');
        if (modal) modal.style.display = 'none';
    }
    // close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeDeleteModal();
    });
</script>

<script>
    // Auto-submit filter form with debounce to match other admin pages
    (function(){
        var searchInput = document.getElementById('searchRemarks');
        var dateInput = document.getElementById('filterDate');
        var authorSelect = document.getElementById('filterAuthor');
        var statusSelect = document.getElementById('filterStatus');
        var form = document.querySelector('form[action="<?php echo BASE_URL; ?>admin/remarks"]');
        if (!form) return;

        var debounceTimer = null;
        if (searchInput) {
            searchInput.addEventListener('input', function(){
                if (debounceTimer) clearTimeout(debounceTimer);
                debounceTimer = setTimeout(function(){ form.submit(); }, 350);
            });
            searchInput.addEventListener('keydown', function(e){ if (e.key === 'Enter') { e.preventDefault(); form.submit(); } });
        }

        if (dateInput) dateInput.addEventListener('change', function(){ form.submit(); });
        if (authorSelect) authorSelect.addEventListener('change', function(){ form.submit(); });
        if (statusSelect) statusSelect.addEventListener('change', function(){ form.submit(); });
    })();
</script>

<script>
// Update remark status
function updateRemarkStatus(remarkId, newStatus) {
    fetch('<?php echo BASE_URL; ?>admin/update-remark-status/' + remarkId, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ status: newStatus })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            console.error('Error:', data.message || 'Failed to update status');
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
}
</script>

<?php $this->call->view('admin_footer'); ?>
