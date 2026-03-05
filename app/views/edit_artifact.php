<?php $this->call->view('admin_header', $data); ?>

<!-- Page Header -->
<div class="admin-topbar" style="margin-bottom: 2rem;">
    <div>
        <a href="<?php echo BASE_URL; ?>admin/artifacts" class="btn-secondary" style="margin-bottom: 1rem; display: inline-block;">← Back to Artifacts</a>
        <h1 class="h1">Edit Artifact</h1>
        <p class="body-large" style="color: var(--color-text-secondary); margin-top: var(--space-2);">Update the details of the artifact</p>
    </div>
</div>

<!-- Edit Artifact Form -->
<div style="background: white; padding: 2.5rem; border-radius: 16px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);">
    <?php if (isset($error) && !empty($error)): ?>
        <div style="background:#ffdddd;border:1px solid #ffb3b3;color:#611; padding:12px;border-radius:8px;margin-bottom:1rem;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo BASE_URL; ?>admin/edit-artifact/<?php echo isset($artifact['id']) ? $artifact['id'] : ''; ?>" enctype="multipart/form-data">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <!-- Code -->
            <div style="grid-column: 1 / -1;">
                <label style="display: block; font-weight: 600; color: #284139; margin-bottom: 0.5rem; font-family: 'Outfit', sans-serif;">Code</label>
                <input type="text" id="code" name="code" placeholder="Enter artifact code" value="<?php echo isset($artifact['code']) ? htmlspecialchars($artifact['code'], ENT_QUOTES) : ''; ?>" style="width: 100%; padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 12px; font-family: 'Outfit', sans-serif; font-size: 0.95rem; transition: all 0.3s ease;">
            </div>
            
            <!-- Artifact Name -->
            <div style="grid-column: 1 / -1;">
                <label style="display: block; font-weight: 600; color: #284139; margin-bottom: 0.5rem; font-family: 'Outfit', sans-serif;">Artifact Name *</label>
                <input type="text" id="name" name="name" required placeholder="Enter artifact name" value="<?php echo isset($artifact['name']) ? htmlspecialchars($artifact['name'], ENT_QUOTES) : ''; ?>" style="width: 100%; padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 12px; font-family: 'Outfit', sans-serif; font-size: 0.95rem; transition: all 0.3s ease;">
            </div>

            <!-- Category -->
            <div>
                <label style="display: block; font-weight: 600; color: #284139; margin-bottom: 0.5rem; font-family: 'Outfit', sans-serif;">Category *</label>
                <select id="category" name="category" required style="width: 100%; padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 12px; font-family: 'Outfit', sans-serif; font-size: 0.95rem; transition: all 0.3s ease;">
                    <option value="">Select category</option>
                    <option value="Mangyan Tribe" <?php echo (isset($artifact['category']) && $artifact['category'] == 'Mangyan Tribe') ? 'selected' : ''; ?>>Mangyan Tribe</option>
                    <option value="National History" <?php echo (isset($artifact['category']) && $artifact['category'] == 'National History') ? 'selected' : ''; ?>>National History</option>
                </select>
            </div>

            <!-- Material -->
            <div>
                <label style="display: block; font-weight: 600; color: #284139; margin-bottom: 0.5rem; font-family: 'Outfit', sans-serif;">Material</label>
                <input type="text" id="material" name="material" placeholder="e.g., Terracotta Clay" value="<?php echo isset($artifact['material']) ? htmlspecialchars($artifact['material'], ENT_QUOTES) : ''; ?>" style="width: 100%; padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 12px; font-family: 'Outfit', sans-serif; font-size: 0.95rem; transition: all 0.3s ease;">
            </div>

            <!-- Origin -->
            <div>
                <label style="display: block; font-weight: 600; color: #284139; margin-bottom: 0.5rem; font-family: 'Outfit', sans-serif;">Origin</label>
                <input type="text" id="origin" name="origin" placeholder="e.g., Calapan City" value="<?php echo isset($artifact['origin']) ? htmlspecialchars($artifact['origin'], ENT_QUOTES) : ''; ?>" style="width: 100%; padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 12px; font-family: 'Outfit', sans-serif; font-size: 0.95rem; transition: all 0.3s ease;">
            </div>

            <!-- Condition -->
            <div>
                <label style="display: block; font-weight: 600; color: #284139; margin-bottom: 0.5rem; font-family: 'Outfit', sans-serif;">Condition</label>
                <select id="condition" name="condition" style="width: 100%; padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 12px; font-family: 'Outfit', sans-serif; font-size: 0.95rem; transition: all 0.3s ease;">
                    <option value="">Select condition</option>
                    <option value="Excellent" <?php echo (isset($artifact['condition_status']) && $artifact['condition_status'] == 'Excellent') ? 'selected' : ''; ?>>Excellent</option>
                    <option value="Good" <?php echo (isset($artifact['condition_status']) && $artifact['condition_status'] == 'Good') ? 'selected' : ''; ?>>Good</option>
                    <option value="Fair" <?php echo (isset($artifact['condition_status']) && $artifact['condition_status'] == 'Fair') ? 'selected' : ''; ?>>Fair</option>
                    <option value="Poor" <?php echo (isset($artifact['condition_status']) && $artifact['condition_status'] == 'Poor') ? 'selected' : ''; ?>>Poor</option>
                    <option value="Restoration Needed" <?php echo (isset($artifact['condition_status']) && $artifact['condition_status'] == 'Restoration Needed') ? 'selected' : ''; ?>>Restoration Needed</option>
                </select>
            </div>

            <!-- Status -->
            <div>
                <label style="display: block; font-weight: 600; color: #284139; margin-bottom: 0.5rem; font-family: 'Outfit', sans-serif;">Status</label>
                <select id="status" name="status" style="width: 100%; padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 12px; font-family: 'Outfit', sans-serif; font-size: 0.95rem; transition: all 0.3s ease;">
                    <option value="Complete" <?php echo (isset($artifact['status']) && $artifact['status'] == 'Complete') ? 'selected' : ''; ?>>Complete</option>
                    <option value="Pending" <?php echo (isset($artifact['status']) && $artifact['status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                    <option value="Draft" <?php echo (isset($artifact['status']) && $artifact['status'] == 'Draft') ? 'selected' : ''; ?>>Draft</option>
                </select>
            </div>

            <!-- Additional Message -->
            <div>
                <label style="display: block; font-weight: 600; color: #284139; margin-bottom: 0.5rem; font-family: 'Outfit', sans-serif;">Additional Message (optional)</label>
                <input type="text" id="additional_message" name="additional_message" placeholder="Any additional notes or comments" value="<?php echo isset($artifact['additional_message']) ? htmlspecialchars($artifact['additional_message'], ENT_QUOTES) : ''; ?>" style="width: 100%; padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 12px; font-family: 'Outfit', sans-serif; font-size: 0.95rem; transition: all 0.3s ease;">
            </div>

            <!-- QR Status -->
            <div>
                <label style="display: block; font-weight: 600; color: #284139; margin-bottom: 0.5rem; font-family: 'Outfit', sans-serif;">QR Status</label>
                <select id="qr_status" name="qr_status" style="width: 100%; padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 12px; font-family: 'Outfit', sans-serif; font-size: 0.95rem; transition: all 0.3s ease;">
                    <option value="Active" <?php echo (isset($artifact['qr_status']) && $artifact['qr_status'] == 'Active') ? 'selected' : ''; ?>>Active</option>
                    <option value="Inactive" <?php echo (isset($artifact['qr_status']) && $artifact['qr_status'] == 'Inactive') ? 'selected' : ''; ?>>Inactive</option>
                    <option value="Pending" <?php echo (isset($artifact['qr_status']) && $artifact['qr_status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                </select>
            </div>

            <!-- Description -->
            <div style="grid-column: 1 / -1;">
                <label style="display: block; font-weight: 600; color: #284139; margin-bottom: 0.5rem; font-family: 'Outfit', sans-serif;">Description</label>
                <textarea id="description" name="description" rows="4" placeholder="Brief description of the artifact" style="width: 100%; padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 12px; font-family: 'Outfit', sans-serif; font-size: 0.95rem; transition: all 0.3s ease; resize: vertical;"><?php echo isset($artifact['description']) ? htmlspecialchars($artifact['description'], ENT_QUOTES) : ''; ?></textarea>
            </div>

            <!-- Image Upload -->
            <div style="grid-column: 1 / -1;">
                <label style="display: block; font-weight: 600; color: #284139; margin-bottom: 0.5rem; font-family: 'Outfit', sans-serif;">Artifact Images</label>
                <input type="file" id="image" name="image[]" multiple accept="image/*" style="width: 100%; padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 12px; font-family: 'Outfit', sans-serif; font-size: 0.95rem; transition: all 0.3s ease;">
                <p style="margin-top: 0.5rem; color: #6c757d; font-size: 0.875rem;">Upload multiple images (JPG, PNG, GIF). First image will be the primary image. Leave empty to keep current images.</p>
            </div>
            <!-- 3D Model Upload -->
            <div style="grid-column: 1 / -1;">
                <label style="display: block; font-weight: 600; color: #284139; margin-bottom: 0.5rem; font-family: 'Outfit', sans-serif;">3D Model (optional)</label>
                <?php if (!empty($artifact['model_file'])): ?>
                    <div style="margin-bottom:8px;font-size:13px;color:#444;">Current model: <a href="<?php echo htmlspecialchars((strpos($artifact['model_file'],'http')===0?$artifact['model_file']:(BASE_URL . ltrim($artifact['model_file'],'/'))), ENT_QUOTES); ?>" target="_blank"><?php echo htmlspecialchars(basename($artifact['model_file']), ENT_QUOTES); ?></a></div>
                <?php endif; ?>
                <input type="file" id="model_file" name="model_file" accept=".glb,.gltf,.usdz,.fbx,.obj" style="width: 100%; padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 12px; font-family: 'Outfit', sans-serif; font-size: 0.95rem;">
                <p style="margin-top: 0.5rem; color: #6c757d; font-size: 0.875rem;">Upload to replace the current 3D model. Leave empty to keep the existing model.</p>
            </div>
        </div>

        <!-- Form Actions -->
        <div style="display: flex; gap: 1rem; margin-top: 2rem; justify-content: flex-end;">
            <a href="<?php echo BASE_URL; ?>admin/artifacts" class="btn-secondary btn-large">Cancel</a>
            <button type="submit" class="btn-primary btn-large">Update Artifact</button>
        </div>
    </form>
</div>

<?php $this->call->view('admin_footer'); ?>
