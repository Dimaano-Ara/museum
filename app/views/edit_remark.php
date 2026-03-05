<?php $this->call->view('admin_header', $data); ?>

<div class="admin-topbar" style="margin-bottom: 2rem;">
    <div>
        <a href="<?php echo BASE_URL; ?>admin/remarks" class="btn-secondary" style="margin-bottom: 1rem; display: inline-block;">← Back to Remarks</a>
        <h1 class="h1">Edit Daily Remark</h1>
    </div>
</div>

<div style="background: white; padding: 2.5rem; border-radius: 16px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);">
    <form method="POST" action="<?php echo BASE_URL; ?>admin/edit-remark/<?php echo isset($remark['id']) ? $remark['id'] : ''; ?>" enctype="multipart/form-data">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <div style="grid-column: 1 / -1;">
                <label style="display:block; font-weight:600; margin-bottom:0.5rem;">Select Artifact *</label>
                <select name="artifact_id" disabled style="width:100%; padding:0.875rem 1.25rem; border:2px solid #e9ecef; border-radius:12px;">
                    <option value="">Choose an artifact</option>
                    <?php if (isset($artifacts) && is_array($artifacts)): ?>
                        <?php foreach ($artifacts as $a): ?>
                            <option value="<?php echo $a['id']; ?>" <?php echo (isset($remark['artifact_id']) && $remark['artifact_id'] == $a['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($a['name']); ?></option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>

            <div>
                <label style="display:block; font-weight:600; margin-bottom:0.5rem;">Date</label>
                <input type="date" name="date" value="<?php echo isset($remark['remark_date']) ? $remark['remark_date'] : date('Y-m-d'); ?>" style="width:100%; padding:0.875rem; border:2px solid #e9ecef; border-radius:12px;">
            </div>

            <div>
                <label style="display:block; font-weight:600; margin-bottom:0.5rem;">Author</label>
                <input type="text" name="author" value="<?php echo htmlspecialchars($_SESSION['username'] ?? (isset($remark['checked_by']) ? $remark['checked_by'] : 'Admin')); ?>" readonly style="width:100%; padding:0.875rem; border:2px solid #e9ecef; border-radius:12px; background:#f8f9fa;">
            </div>

            <div>
                <label style="display:block; font-weight:600; margin-bottom:0.5rem;">Status</label>
                <select name="status" style="width:100%; padding:0.875rem; border:2px solid #e9ecef; border-radius:12px;">
                    <option value="Pending" <?php echo (isset($remark['status']) && $remark['status'] === 'Pending') ? 'selected' : ''; ?>>Pending</option>
                    <option value="Completed" <?php echo (isset($remark['status']) && $remark['status'] === 'Completed') ? 'selected' : ''; ?>>Completed</option>
                </select>
            </div>
        </div>

        <div style="margin-top:0.75rem; display:flex; gap:0.5rem; align-items:center;">
            <label style="display:flex; align-items:center; gap:0.25rem;"><input type="checkbox" name="cleaned" <?php echo (!empty($remark['cleaned']) && $remark['cleaned']==1) ? 'checked' : ''; ?>> <span>Cleaned</span></label>
            <label style="display:flex; align-items:center; gap:0.25rem;"><input type="checkbox" id="movedChk" name="moved" <?php echo (!empty($remark['moved_to'])) ? 'checked' : ''; ?>> <span>Moved</span></label>
            <div id="movedToWrapEdit" style="<?php echo (!empty($remark['moved_to'])) ? 'display:block;' : 'display:none;'; ?> margin-left:0.5rem;">
                <input type="text" name="moved_to" id="moved_to_edit" placeholder="Moved to (location)" value="<?php echo htmlspecialchars($remark['moved_to'] ?? ''); ?>" style="padding:0.5rem; border-radius:8px; border:1px solid #e9ecef;">
            </div>
            <label style="display:flex; align-items:center; gap:0.25rem;"><input type="checkbox" id="damagedEdit" name="damaged" <?php echo (!empty($remark['damaged']) && $remark['damaged']==1) ? 'checked' : ''; ?>> <span>Damaged</span></label>
        </div>

        <div id="damagePhotoWrapEdit" style="<?php echo (!empty($remark['damaged']) && $remark['damaged']==1) ? 'display:block;' : 'display:none;'; ?> margin-top:0.5rem;">
            <label style="display:block; font-weight:600; margin-bottom:0.25rem;">Upload Damage Photo</label>
            <div style="display:flex; gap:0.5rem; align-items:center;">
                <button type="button" id="chooseDamageBtnEdit" class="btn-secondary" style="padding:0.5rem 0.75rem; border-radius:8px; background:#f1f3f5; border:1px solid #dfe3e6; cursor:pointer;">Choose Photo</button>
                <span id="damageFileNameEdit" style="color:#495057; font-size:0.95rem;"><?php echo !empty($remark['damage_photo']) ? basename($remark['damage_photo']) : 'No file chosen'; ?></span>
            </div>
            <input type="file" name="damage_photo" id="damage_photo_edit" accept="image/*" capture="environment" style="display:none;">
            <div id="damagePreviewEdit" style="margin-top:0.5rem; <?php echo !empty($remark['damage_photo']) ? 'display:block;' : 'display:none;'; ?>">
                <img id="damagePreviewImgEdit" src="<?php echo !empty($remark['damage_photo']) ? BASE_URL . $remark['damage_photo'] : ''; ?>" alt="Damage preview" style="max-width:160px; max-height:160px; object-fit:cover; border-radius:8px; border:1px solid #e9ecef;">
            </div>
        </div>

        <div style="margin-top:1.25rem;">
            <label style="display:block; font-weight:600; color:#284139; margin-bottom:0.5rem;">Auto Summary</label>
            <textarea id="auto_summary_edit" rows="3" readonly style="width:100%; padding:0.75rem; border:2px solid #e9ecef; border-radius:12px; background:#f8f9fa;"><?php
                // compute simple auto summary for edit view
                $parts = [];
                if (!empty($remark['checked_by']) && !empty($remark['artifact_id'])) {
                    // find artifact name from list
                    $artifactName = 'Artifact';
                    foreach ($artifacts as $a) { if ($a['id'] == $remark['artifact_id']) { $artifactName = $a['name']; break; } }
                    $parts[] = htmlspecialchars($remark['checked_by']) . ' inspected "' . htmlspecialchars($artifactName) . '" on ' . date('F j, Y', strtotime($remark['remark_date'] ?? date('Y-m-d'))) . '.';
                }
                if (!empty($remark['cleaned']) && $remark['cleaned']==1) $parts[] = 'The artifact was cleaned during the inspection.';
                if (!empty($remark['moved_to'])) $parts[] = 'The artifact was relocated to ' . htmlspecialchars($remark['moved_to']) . '.';
                if (!empty($remark['damaged']) && $remark['damaged']==1) $parts[] = 'Damage was observed; a photograph has been attached for documentation.';
                echo implode("\n", $parts);
            ?></textarea>
        </div>

        <div style="margin-top:0.75rem;">
            <label style="display: block; font-weight: 600; color: #284139; margin-bottom: 0.5rem;">Remark *</label>
            <textarea id="remark" name="remark" rows="6" required placeholder="Enter your observation or maintenance note" style="width:100%; padding:0.875rem 1.25rem; border:2px solid #e9ecef; border-radius:12px;"><?php echo htmlspecialchars($remark['remarks'] ?? ''); ?></textarea>
        </div>

        <div style="display:flex; gap:1rem; margin-top:2rem; justify-content:flex-end;">
            <a href="<?php echo BASE_URL; ?>admin/remarks" class="btn-secondary btn-large">Cancel</a>
            <button type="submit" class="btn-primary btn-large">Save Changes</button>
        </div>
    </form>
</div>

<?php $this->call->view('admin_footer'); ?>

<script>
document.addEventListener('DOMContentLoaded', function(){
    const movedChk = document.getElementById('movedChk');
    const movedToWrap = document.getElementById('movedToWrapEdit');
    const damaged = document.getElementById('damagedEdit');
    const damagePhotoWrap = document.getElementById('damagePhotoWrapEdit');

    movedChk && movedChk.addEventListener('change', function(){ movedToWrap.style.display = movedChk.checked ? 'block' : 'none'; });
    damaged && damaged.addEventListener('change', function(){ damagePhotoWrap.style.display = damaged.checked ? 'block' : 'none'; });

    const chooseBtn = document.getElementById('chooseDamageBtnEdit');
    const fileInput = document.getElementById('damage_photo_edit');
    const fileName = document.getElementById('damageFileNameEdit');
    const preview = document.getElementById('damagePreviewEdit');
    const previewImg = document.getElementById('damagePreviewImgEdit');

    if (chooseBtn && fileInput) {
        chooseBtn.addEventListener('click', function(){ fileInput.click(); });
        fileInput.addEventListener('change', function(e){
            const file = (e.target.files && e.target.files[0]) ? e.target.files[0] : null;
            if (!file) { fileName.textContent = 'No file chosen'; preview.style.display = 'none'; previewImg.src = ''; return; }
            fileName.textContent = file.name;
            if (file.type && file.type.indexOf('image') !== -1) {
                const reader = new FileReader();
                reader.onload = function(ev){ previewImg.src = ev.target.result; preview.style.display = 'block'; };
                reader.readAsDataURL(file);
            } else { preview.style.display = 'none'; previewImg.src = ''; }
        });
    }
});
</script>
