<?php $this->call->view('admin_header', $data); ?>

<div style="max-width:800px; margin:2rem auto; background:#fff; padding:1.5rem; border-radius:12px;">
    <h1 class="h1">Rebuild QR URLs</h1>
    <p class="body">This utility will rebuild the stored `qr_code_ar` and `qr_code_info` fields for all artifacts using a provided public base URL and each artifact's token.</p>

    <form method="post" action="<?php echo BASE_URL; ?>admin/rebuild-qr-urls">
        <label for="base">Public Base URL</label>
        <input id="base" name="base" type="text" value="<?php echo htmlspecialchars($data['current_base'] ?? BASE_URL); ?>" style="width:100%; padding:0.5rem; margin:0.5rem 0;" />
        <div style="display:flex; gap:0.5rem;">
            <button class="btn-primary" type="submit">Rebuild QR URLs</button>
            <a class="btn-secondary" href="<?php echo BASE_URL; ?>admin/qr-codes">Cancel</a>
        </div>
    </form>

</div>

<?php $this->call->view('admin_footer'); ?>
