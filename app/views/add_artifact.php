<?php $this->call->view('admin_header', $data); ?>

<!-- Page Header -->
<div class="admin-topbar" style="margin-bottom: 2rem;">
    <div>
        <a href="<?php echo BASE_URL; ?>admin/artifacts" class="btn-secondary" style="margin-bottom: 1rem; display: inline-block;">
            ← Back to Artifacts
        </a>
        <h1 class="h1">Add New Artifact</h1>
        <p class="body-large" style="color: var(--color-text-secondary); margin-top: var(--space-2);">
            Enter the details of the new artifact
        </p>
    </div>
</div>

<!-- Add Artifact Form -->
<div style="background: white; padding: 2.5rem; border-radius: 16px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);">
    <?php if (isset($error) && !empty($error)): ?>
        <div style="background:#ffdddd;border:1px solid #ffb3b3;color:#611; padding:12px;border-radius:8px;margin-bottom:1rem;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>
    <form method="POST" action="<?php echo BASE_URL; ?>admin/add-artifact" enctype="multipart/form-data">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <!-- Code -->
            <div style="grid-column: 1 / -1;">
                <label style="display: block; font-weight: 600; color: #284139; margin-bottom: 0.5rem; font-family: 'Outfit', sans-serif;">
                    Code
                </label>
                <input type="text" 
                       id="code" 
                       name="code" 
                       placeholder="Enter artifact code"
                       style="width: 100%; padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 12px; font-family: 'Outfit', sans-serif; font-size: 0.95rem; transition: all 0.3s ease;">
            </div>
            
            <!-- Artifact Name -->
            <div style="grid-column: 1 / -1;">
                <label style="display: block; font-weight: 600; color: #284139; margin-bottom: 0.5rem; font-family: 'Outfit', sans-serif;">
                    Artifact Name *
                </label>
                <input type="text" 
                       id="name" 
                       name="name" 
                       required 
                       placeholder="Enter artifact name"
                       style="width: 100%; padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 12px; font-family: 'Outfit', sans-serif; font-size: 0.95rem; transition: all 0.3s ease;">
            </div>
            
            <!-- Category -->
            <div>
                <label style="display: block; font-weight: 600; color: #284139; margin-bottom: 0.5rem; font-family: 'Outfit', sans-serif;">
                    Category *
                </label>
                <select id="category" 
                        name="category" 
                        required
                        style="width: 100%; padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 12px; font-family: 'Outfit', sans-serif; font-size: 0.95rem; transition: all 0.3s ease;">
                    <option value="">Select category</option>
                    <option value="Mangyan Tribe">Mangyan Tribe</option>
                    <option value="National History">National History</option>
                </select>
            </div>
            
            <!-- Material -->
            <div>
                <label style="display: block; font-weight: 600; color: #284139; margin-bottom: 0.5rem; font-family: 'Outfit', sans-serif;">
                    Material
                </label>
                <input type="text" 
                       id="material" 
                       name="material" 
                       placeholder="e.g., Terracotta Clay"
                       style="width: 100%; padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 12px; font-family: 'Outfit', sans-serif; font-size: 0.95rem; transition: all 0.3s ease;">
            </div>
            
            <!-- Origin -->
            <div>
                <label style="display: block; font-weight: 600; color: #284139; margin-bottom: 0.5rem; font-family: 'Outfit', sans-serif;">
                    Origin
                </label>
                <input type="text" 
                       id="origin" 
                       name="origin" 
                       placeholder="e.g., Calapan City"
                       style="width: 100%; padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 12px; font-family: 'Outfit', sans-serif; font-size: 0.95rem; transition: all 0.3s ease;">
            </div>
            
            <!-- Condition -->
            <div>
                <label style="display: block; font-weight: 600; color: #284139; margin-bottom: 0.5rem; font-family: 'Outfit', sans-serif;">
                    Condition
                </label>
                <select id="condition" 
                        name="condition"
                        style="width: 100%; padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 12px; font-family: 'Outfit', sans-serif; font-size: 0.95rem; transition: all 0.3s ease;">
                    <option value="">Select condition</option>
                    <option value="Excellent">Excellent</option>
                    <option value="Good">Good</option>
                    <option value="Fair">Fair</option>
                    <option value="Poor">Poor</option>
                    <option value="Restoration Needed">Restoration Needed</option>
                </select>
            </div>
            
            <!-- Status -->
            <div>
                <label style="display: block; font-weight: 600; color: #284139; margin-bottom: 0.5rem; font-family: 'Outfit', sans-serif;">
                    Status
                </label>
                <select id="status" 
                        name="status"
                        style="width: 100%; padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 12px; font-family: 'Outfit', sans-serif; font-size: 0.95rem; transition: all 0.3s ease;">
                    <option value="complete">Complete</option>
                    <option value="pending">Pending Review</option>
                    <option value="draft">Draft</option>
                </select>
            </div>
            
            <!-- Additional Message -->
            <div>
                <label style="display: block; font-weight: 600; color: #284139; margin-bottom: 0.5rem; font-family: 'Outfit', sans-serif;">
                    Additional Message (optional)
                </label>
                <input type="text" 
                       id="additional_message" 
                       name="additional_message" 
                       placeholder="Any additional notes or comments"
                       style="width: 100%; padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 12px; font-family: 'Outfit', sans-serif; font-size: 0.95rem; transition: all 0.3s ease;">
            </div>
            
            <!-- QR Status -->
            <div>
                <label style="display: block; font-weight: 600; color: #284139; margin-bottom: 0.5rem; font-family: 'Outfit', sans-serif;">
                    QR Status
                </label>
                <select id="qr_status" 
                        name="qr_status"
                        style="width: 100%; padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 12px; font-family: 'Outfit', sans-serif; font-size: 0.95rem; transition: all 0.3s ease;">
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                    <option value="Pending">Pending</option>
                </select>
            </div>
            
            <!-- Description -->
            <div style="grid-column: 1 / -1;">
                <label style="display: block; font-weight: 600; color: #284139; margin-bottom: 0.5rem; font-family: 'Outfit', sans-serif;">
                    Description
                </label>
                <textarea id="description" 
                          name="description" 
                          rows="4" 
                          placeholder="Brief description of the artifact"
                          style="width: 100%; padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 12px; font-family: 'Outfit', sans-serif; font-size: 0.95rem; transition: all 0.3s ease; resize: vertical;"></textarea>
            </div>
            
            <!-- Image Upload -->
            <div style="grid-column: 1 / -1;">
                <label style="display: block; font-weight: 600; color: #284139; margin-bottom: 0.5rem; font-family: 'Outfit', sans-serif;">
                    Artifact Images
                </label>
                <input type="file" 
                       id="image" 
                       name="image[]" 
                       multiple 
                       accept="image/*"
                       style="width: 100%; padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 12px; font-family: 'Outfit', sans-serif; font-size: 0.95rem; transition: all 0.3s ease;">
                <p style="margin-top: 0.5rem; color: #6c757d; font-size: 0.875rem;">
                    Upload multiple images (JPG, PNG, GIF). First image will be the primary image.
                </p>
            </div>
            <!-- 3D Model Upload -->
            <div style="grid-column: 1 / -1;">
                <label style="display: block; font-weight: 600; color: #284139; margin-bottom: 0.5rem; font-family: 'Outfit', sans-serif;">
                    3D Model (optional)
                </label>
                <input type="file"
                       id="model_file"
                       name="model_file"
                       accept=".glb,.gltf,.usdz,.fbx,.obj"
                       style="width: 100%; padding: 0.6rem 0.8rem; border: 2px solid #e9ecef; border-radius: 12px; font-family: 'Outfit', sans-serif; font-size: 0.95rem;">
                <p style="margin-top: 0.5rem; color: #6c757d; font-size: 0.875rem;">
                    Upload a single 3D model file (GLB preferred). Accepted: <code>.glb</code>, <code>.gltf</code>, <code>.usdz</code>, <code>.fbx</code>, <code>.obj</code>.
                </p>
            </div>
        </div>
        
        <!-- Form Actions -->
        <div style="display: flex; gap: 1rem; margin-top: 2rem; justify-content: flex-end;">
            <a href="<?php echo BASE_URL; ?>admin/artifacts" class="btn-secondary btn-large">Cancel</a>
            <button type="submit" class="btn-primary btn-large">Save Artifact</button>
        </div>
    </form>
</div>

<?php $this->call->view('admin_footer'); ?>
