<?php $this->call->view('admin_header', $data); ?>

<!-- Page Header -->
<div style="margin-bottom: var(--space-6);">
    <a href="<?php echo BASE_URL; ?>admin/qr-codes" class="btn-secondary" style="margin-bottom: var(--space-3); display: inline-block;">
        ← Back to QR Codes
    </a>
    <h1 class="h1">QR Codes for: <?php echo $artifact_name; ?></h1>
    <p class="body-large" style="color: var(--color-text-secondary); margin-top: var(--space-2);">
        Two QR codes for comprehensive artifact access and navigation
    </p>
</div>

<!-- QR Codes Display -->
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-6);">
    <!-- Information QR Code -->
    <?php
        // Prefer stored QR URLs from DB if available (do not overwrite)
        $stored_info_url = isset($artifact['qr_code_info']) ? trim($artifact['qr_code_info']) : '';
        $stored_nav_url = isset($artifact['qr_code_ar']) ? trim($artifact['qr_code_ar']) : '';

        // Use the app's configured base URL for QR targets so links remain
        // correct when deployed or when switching between localhost/ngrok.
        $base_for_qr = rtrim(BASE_URL, '/');

        // Information QR: use the artifact's `qr_token_info` specifically.
        // Do NOT use the stored `qr_code_info` URL here — the left QR must
        // always encode the info token. Fallback to `qr_token_ar` if needed.
        $tokenForInfo = '';
        if (!empty($artifact['qr_token_info'])) {
            $tokenForInfo = $artifact['qr_token_info'];
        } elseif (!empty($artifact['qr_token_ar'])) {
            $tokenForInfo = $artifact['qr_token_ar'];
        }

        if (!empty($tokenForInfo)) {
            $info_qr_target = $base_for_qr . '/ar?token=' . rawurlencode($tokenForInfo);
        } else {
            // last-resort: plain AR page without token
            $info_qr_target = $base_for_qr . '/ar';
        }
        // Use api.qrserver.com to generate QR (more reliable)
        $info_qr_img = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . rawurlencode($info_qr_target);
    ?>

    <div class="card" style="text-align: center; display: flex; flex-direction: column; align-items: center;">
        <h2 class="h2" style="margin-bottom: var(--space-4);">Artifact Information QR</h2>
        <div style="width: 300px; height: 300px; background-color: var(--color-background); border-radius: var(--radius-lg); display: flex; align-items: center; justify-content: center; margin: 0 auto var(--space-4);">
            <img src="<?php echo $info_qr_img; ?>" alt="Information QR" style="width: 280px; height: 280px; border-radius:8px; background: white; padding:8px;" />
        </div>
        <p class="body" style="margin-bottom: var(--space-4);">
            Scan this QR code to view detailed information about the artifact including description, historical context, and images.
        </p>
        <div style="display: flex; gap: var(--space-3); justify-content: center;">
            <a class="btn-primary" href="<?php echo $info_qr_img; ?>" download="artifact_<?php echo $artifact_id; ?>_info_qr.png">Download PNG</a>
            <button class="btn-secondary" onclick="window.print()">Print</button>
        </div>
        <div style="margin-top: var(--space-4); padding: var(--space-3); background-color: var(--color-background); border-radius: var(--radius-md); width:100%; text-align:center;">
            <p class="caption" style="color: var(--color-text-secondary); margin:0 auto;">
                URL: <?php echo htmlspecialchars($info_qr_target, ENT_QUOTES); ?>
            </p>
        </div>
    </div>
    
    <!-- Navigation QR Code -->
    <?php
        // Navigation QR: prefer stored nav URL; otherwise build tokenized AR URL
        if (!empty($stored_nav_url)) {
            // If the stored value is already an absolute URL use it, otherwise
            // treat it as a relative path and prefix the app's BASE_URL.
            if (preg_match('#^https?://#i', $stored_nav_url)) {
                $nav_qr_target = $stored_nav_url;
            } else {
                $nav_qr_target = $base_for_qr . '/' . ltrim($stored_nav_url, '/');
            }
        } else {
            // When no stored nav URL is present, use the AR token specifically
            // intended for AR navigation (`qr_token_ar`). Do NOT fall back to
            // `qr_token_info` here.
            $tokenForNav = '';
            if (!empty($artifact['qr_token_ar'])) {
                $tokenForNav = $artifact['qr_token_ar'];
            }

            if (!empty($tokenForNav)) {
                $nav_qr_target = $base_for_qr . '/ar?token=' . rawurlencode($tokenForNav);
            } else {
                // fallback to locate param if no AR token is present
                $nav_qr_target = $base_for_qr . '/ar?locate=' . urlencode($artifact_id);
            }
        }
        $nav_qr_img = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . rawurlencode($nav_qr_target);
    ?>

    <div class="card" style="text-align: center; display: flex; flex-direction: column; align-items: center;">
        <h2 class="h2" style="margin-bottom: var(--space-4);">AR Navigation QR</h2>
        <div style="width: 300px; height: 300px; background-color: var(--color-background); border-radius: var(--radius-lg); display: flex; align-items: center; justify-content: center; margin: 0 auto var(--space-4);">
            <img src="<?php echo $nav_qr_img; ?>" alt="Navigation QR" style="width: 280px; height: 280px; border-radius:8px; background: white; padding:8px;" />
        </div>
        <p class="body" style="margin-bottom: var(--space-4);">
            Scan this QR code to activate AR navigation that guides visitors to the artifact's location in the museum.
        </p>
        <div style="display: flex; gap: var(--space-3); justify-content: center;">
            <a class="btn-primary" href="<?php echo $nav_qr_img; ?>" download="artifact_<?php echo $artifact_id; ?>_nav_qr.png">Download PNG</a>
            <button class="btn-secondary" onclick="window.print()">Print</button>
        </div>
        <div style="margin-top: var(--space-4); padding: var(--space-3); background-color: var(--color-background); border-radius: var(--radius-md); width:100%; text-align:center;">
            <p class="caption" style="color: var(--color-text-secondary); margin:0 auto;">
                URL: <?php echo htmlspecialchars($nav_qr_target, ENT_QUOTES); ?>
            </p>
        </div>
    </div>
</div>

<!-- Instructions -->
<div class="card" style="margin-top: var(--space-6);">
    <h2 class="h2" style="margin-bottom: var(--space-4);">Printing Instructions</h2>
    <ol style="margin-left: var(--space-4);">
        <li class="body" style="margin-bottom: var(--space-2);">
            <strong>Print both QR codes</strong> - Download or print both codes for complete functionality
        </li>
        <li class="body" style="margin-bottom: var(--space-2);">
            <strong>Label clearly</strong> - Mark each code as "Information" or "Navigation" for visitor clarity
        </li>
        <li class="body" style="margin-bottom: var(--space-2);">
            <strong>Place strategically</strong> - Position codes near the artifact display for easy access
        </li>
        <li class="body" style="margin-bottom: var(--space-2);">
            <strong>Test scanning</strong> - Verify both codes work correctly before final placement
        </li>
        <li class="body">
            <strong>Monitor usage</strong> - Check analytics to see how visitors interact with the codes
        </li>
    </ol>
</div>

<?php $this->call->view('admin_footer'); ?>
