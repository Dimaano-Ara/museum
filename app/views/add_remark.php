<?php $this->call->view('admin_header', $data); ?>

<!-- Page Header -->
<div class="admin-topbar" style="margin-bottom: 2rem;">
    <div>
        <a href="<?php echo BASE_URL; ?>admin/remarks" class="btn-secondary" style="margin-bottom: 1rem; display: inline-block;">
            ← Back to Remarks
        </a>
        <h1 class="h1">Add Daily Remark</h1>
        <p class="body-large" style="color: var(--color-text-secondary); margin-top: var(--space-2);">
            Add an observation or maintenance note for an artifact
        </p>
    </div>
</div>

<!-- Add Remark Form -->
<div style="background: white; padding: 2.5rem; border-radius: 16px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);">
    <form method="POST" action="<?php echo BASE_URL; ?>admin/add-remark" enctype="multipart/form-data">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <!-- Artifact Selection -->
            <div style="grid-column: 1 / -1;">
                <label style="display: block; font-weight: 600; color: #284139; margin-bottom: 0.5rem; font-family: 'Outfit', sans-serif;">
                    Select Artifact *
                </label>
                <select id="artifact_id" 
                        name="artifact_id" 
                        required
                        style="width: 100%; padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 12px; font-family: 'Outfit', sans-serif; font-size: 0.95rem; transition: all 0.3s ease;">
                    <option value="">Choose an artifact</option>
                    <?php if (isset($artifacts) && is_array($artifacts)): ?>
                        <?php foreach ($artifacts as $a): ?>
                            <option value="<?php echo $a['id']; ?>" <?php echo (isset($artifact_id) && $artifact_id == $a['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($a['name']); ?></option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option value="">No artifacts available</option>
                    <?php endif; ?>
                </select>
            </div>
            
            <!-- Remark Text (moved below Auto Summary) -->
            
            <!-- Date -->
            <div>
                <label style="display: block; font-weight: 600; color: #284139; margin-bottom: 0.5rem; font-family: 'Outfit', sans-serif;">
                    Date
                </label>
                <input type="date" 
                       id="date" 
                       name="date" 
                       value="<?php echo date('Y-m-d'); ?>"
                       style="width: 100%; padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 12px; font-family: 'Outfit', sans-serif; font-size: 0.95rem; transition: all 0.3s ease;">
            </div>
            
            <!-- Author -->
            <div>
                <label style="display: block; font-weight: 600; color: #284139; margin-bottom: 0.5rem; font-family: 'Outfit', sans-serif;">
                    Author
                </label>
                  <input type="text" 
                      id="author" 
                      name="author" 
                      value="<?php echo htmlspecialchars($_SESSION['username'] ?? 'Admin'); ?>" 
                       placeholder="Your name"
                       readonly
                       style="width: 100%; padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 12px; font-family: 'Outfit', sans-serif; font-size: 0.95rem; transition: all 0.3s ease; background: #f8f9fa;">
            </div>

            <!-- Status -->
            <div>
                <label style="display: block; font-weight: 600; color: #284139; margin-bottom: 0.5rem; font-family: 'Outfit', sans-serif;">
                    Status
                </label>
                <select name="status" style="width: 100%; padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 12px; font-family: 'Outfit', sans-serif; font-size: 0.95rem;">
                    <option value="Pending" selected>Pending</option>
                    <option value="Completed">Completed</option>
                </select>
            </div>
        </div>
        
        <!-- Form Actions -->
        <!-- Options checkboxes (compact inline, no large gaps) -->
        <div style="margin-top: 0.5rem; display:flex; gap:0.5rem; align-items:center; flex-wrap:wrap;">
            <label style="display:flex; align-items:center; gap:0.25rem; margin-right:0.5rem;">
                <input type="checkbox" name="cleaned" id="cleaned"> <span>Cleaned</span>
            </label>
            <label style="display:flex; align-items:center; gap:0.25rem; margin-right:0.5rem;">
                <input type="checkbox" name="moved" id="moved"> <span>Moved</span>
            </label>
            <div id="movedToWrap" style="display:none; margin-right:0.5rem;">
                <input type="text" name="moved_to" id="moved_to" placeholder="Moved to (location)" style="padding:0.5rem; border-radius:8px; border:1px solid #e9ecef;">
            </div>
            <label style="display:flex; align-items:center; gap:0.25rem; margin-right:0.5rem;">
                <input type="checkbox" name="damaged" id="damaged"> <span>Damaged</span>
            </label>
        </div>

        <!-- Damage upload UI: positioned below the checkbox row so it appears under Damaged -->
        <div id="damagePhotoWrap" style="display:none; margin-top:0.5rem;">
            <label style="display:block; font-weight:600; margin-bottom:0.25rem;">Upload Damage Photo</label>
            <div style="display:flex; gap:0.5rem; align-items:center;">
                <button type="button" id="chooseDamageBtn" class="btn-secondary" style="padding:0.5rem 0.75rem; border-radius:8px; background:#f1f3f5; border:1px solid #dfe3e6; cursor:pointer;">Choose Photo</button>
                <span id="damageFileName" style="color:#495057; font-size:0.95rem;">No file chosen</span>
            </div>
            <input type="file" name="damage_photo" id="damage_photo" accept="image/*" capture="environment" style="display:none;">
            <div id="damagePreview" style="margin-top:0.5rem; display:none;">
                <img id="damagePreviewImg" src="" alt="Damage preview" style="max-width:160px; max-height:160px; object-fit:cover; border-radius:8px; border:1px solid #e9ecef;">
            </div>
        </div>
        <!-- Auto Summary (readonly) -->
        <div style="margin-top: 1.25rem;">
            <label style="display:block; font-weight:600; color:#284139; margin-bottom:0.5rem;">Auto Summary</label>
            <textarea id="auto_summary" name="auto_summary" rows="3" readonly style="width:100%; padding:0.75rem; border:2px solid #e9ecef; border-radius:12px; background:#f8f9fa;"></textarea>
        </div>

        <!-- Remark Text (moved below Auto Summary) -->
        <div style="margin-top:0.75rem;">
            <label style="display: block; font-weight: 600; color: #284139; margin-bottom: 0.5rem; font-family: 'Outfit', sans-serif;">
                Remark *
            </label>
            <textarea id="remark" 
                      name="remark" 
                      rows="6" 
                      required 
                      placeholder="Enter your observation or maintenance note"
                      style="width: 100%; padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 12px; font-family: 'Outfit', sans-serif; font-size: 0.95rem; transition: all 0.3s ease; resize: vertical;"></textarea>
        </div>

        <!-- flash messages -->
        <?php if (!empty($flash_error)): ?>
            <div style="margin-top:1rem; color:#842029; background:#f8d7da; padding:0.75rem; border-radius:8px;"><?php echo $flash_error; ?></div>
        <?php endif; ?>
        <?php if (!empty($flash_success)): ?>
            <div style="margin-top:1rem; color:#0f5132; background:#d1e7dd; padding:0.75rem; border-radius:8px;"><?php echo $flash_success; ?></div>
        <?php endif; ?>

        <div style="display: flex; gap: 1rem; margin-top: 2rem; justify-content: flex-end;">
            <a href="<?php echo BASE_URL; ?>admin/remarks" class="btn-secondary btn-large">Cancel</a>
            <button type="submit" class="btn-primary btn-large">Save Remark</button>
        </div>
    </form>
</div>

<?php $this->call->view('admin_footer'); ?>

<script>
document.addEventListener('DOMContentLoaded', function(){
    const cleaned = document.getElementById('cleaned');
    const moved = document.getElementById('moved');
    const movedToWrap = document.getElementById('movedToWrap');
    const damaged = document.getElementById('damaged');
    const damagePhotoWrap = document.getElementById('damagePhotoWrap');
    const autoSummary = document.getElementById('auto_summary');
    const artifactSelect = document.getElementById('artifact_id');
    const author = document.getElementById('author');
    const dateInput = document.getElementById('date');

    function updateSummary(){
        const actions = [];
        if (cleaned && cleaned.checked) actions.push('cleaned');
        if (moved && moved.checked){
            const loc = document.getElementById('moved_to').value || 'another location';
            actions.push('moved to ' + loc);
        }

        const by = author && author.value ? author.value : 'Staff';
        const d = dateInput && dateInput.value ? new Date(dateInput.value).toLocaleDateString() : new Date().toLocaleDateString();

        // Only include the first sentence if an actual artifact is selected (not the placeholder)
        let part1 = '';
        if (artifactSelect && artifactSelect.value && artifactSelect.value !== '') {
            const artifactText = artifactSelect.options[artifactSelect.selectedIndex] ? artifactSelect.options[artifactSelect.selectedIndex].text : '';
            // Avoid the default placeholder label
            if (artifactText && artifactText.toLowerCase().indexOf('choose') === -1) {
                part1 = by + ' inspected "' + artifactText + '" on ' + d + '.';
            }
        }

        // Formal phrasing for actions (cleaned / moved)
        let part2 = '';
        if (actions.length) {
            const didClean = cleaned && cleaned.checked;
            const didMove = moved && moved.checked;
            if (didClean && didMove) {
                const loc = document.getElementById('moved_to').value || 'another location';
                part2 = 'The artifact was cleaned and subsequently relocated to ' + loc + '.';
            } else if (didClean) {
                part2 = 'The artifact was cleaned during the inspection.';
            } else if (didMove) {
                const loc = document.getElementById('moved_to').value || 'another location';
                part2 = 'The artifact was relocated to ' + loc + '.';
            }
        }

        // Formal phrasing for damage status
        const part3 = (damaged && damaged.checked)
            ? 'Damage was observed; a photograph has been attached for documentation.'
            : 'No visible damage was observed during the inspection.';

        // Compose up to three sentences (omit empty parts). Put each sentence on its own line.
        autoSummary.value = [part1, part2, part3].filter(Boolean).slice(0,3).join('\n');
    }

    // Regenerate the auto summary (2-3 sentence form) when checkboxes change
    cleaned && cleaned.addEventListener('change', function(){
        updateSummary();
    });
    moved && moved.addEventListener('change', function(){
        movedToWrap.style.display = moved.checked ? 'block' : 'none';
        updateSummary();
    });
    damaged && damaged.addEventListener('change', function(){
        damagePhotoWrap.style.display = damaged.checked ? 'block' : 'none';
        updateSummary();
    });
    artifactSelect && artifactSelect.addEventListener('change', updateSummary);
    author && author.addEventListener('input', updateSummary);
    dateInput && dateInput.addEventListener('change', updateSummary);
    const movedToInput = document.getElementById('moved_to');
    movedToInput && movedToInput.addEventListener('input', updateSummary);

    // Damage photo chooser UI
    const chooseDamageBtn = document.getElementById('chooseDamageBtn');
    const damageFileInput = document.getElementById('damage_photo');
    const damageFileName = document.getElementById('damageFileName');
    const damagePreview = document.getElementById('damagePreview');
    const damagePreviewImg = document.getElementById('damagePreviewImg');

    if (chooseDamageBtn && damageFileInput) {
        chooseDamageBtn.addEventListener('click', function(){
            damageFileInput.click();
        });

        damageFileInput.addEventListener('change', function(e){
            const file = (e.target.files && e.target.files[0]) ? e.target.files[0] : null;
            if (!file) {
                damageFileName.textContent = 'No file chosen';
                damagePreview.style.display = 'none';
                damagePreviewImg.src = '';
                return;
            }

            damageFileName.textContent = file.name;

            // Show preview if image
            if (file.type && file.type.indexOf('image') !== -1) {
                const reader = new FileReader();
                reader.onload = function(ev){
                    damagePreviewImg.src = ev.target.result;
                    damagePreview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            } else {
                damagePreview.style.display = 'none';
                damagePreviewImg.src = '';
            }
        });
    }

    updateSummary();
});
</script>
