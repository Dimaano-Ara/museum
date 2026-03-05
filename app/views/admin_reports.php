<?php $this->call->view('admin_header', $data); ?>

<!-- Page Header -->
<div class="admin-topbar" style="margin-bottom: 2rem;">
    <div>
        <h1 class="h1">Reports</h1>
        <p class="body-large" style="color: var(--color-text-secondary); margin-top: var(--space-2);">
            Analytics and insights for the museum collection
        </p>
    </div>
</div>

<h2 class="h2" style="margin-bottom: 1.5rem; font-family: 'Playfair Display', serif; color: #284139;">Available Reports</h2>
<!-- Top Scanned Today (moved above Monthly Activity) -->
<div style="margin-bottom:1rem;">
    <div style="background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%); border-radius: 16px; padding: 1.25rem; box-shadow: 0 2px 8px rgba(0,0,0,0.06); border-left: 4px solid #3b82f6; width:100%;">
        <div style="display:flex; align-items:center; gap:1rem; margin-bottom:0.5rem"><div class="stats-icon">🔥</div><h3 class="h3" style="font-family: 'Playfair Display', serif; color: #284139; margin:0;">Top Scanned Today</h3></div>
        <p class="body" style="color:#6c757d; margin-bottom:0.75rem;">Artifacts with the most QR scans today.</p>
        <div style="width:100%; background:#fff; border-radius:8px; padding:8px;">
            <div id="chartTopScannedWrap" style="width:100%; height:220px;">
                <canvas id="chartTopScanned" style="width:100%; height:100%;"></canvas>
            </div>
            <div id="chartTopScannedEmpty" class="body" style="color:#6c757d; display:none; padding:8px;">No scans recorded today.</div>
        </div>
        <?php if (!empty($data['top_scanned_today'])): ?>
            <ol style="margin:0.5rem 0 0 1rem; padding-left:1rem; color:#344054; max-height:160px; overflow:auto;">
                <?php foreach ($data['top_scanned_today'] as $ts): ?>
                    <li style="padding:0.35rem 0; display:flex; justify-content:space-between; align-items:center;">
                        <div style="flex:1; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                            <?php echo htmlspecialchars($ts['artifact_name'] ?? 'Unknown'); ?>
                        </div>
                        <div style="margin-left:1rem; color:#6c757d;">
                            <?php echo (int)$ts['scans']; ?> scans
                        </div>
                    </li>
                <?php endforeach; ?>
            </ol>
        <?php else: ?>
            <div class="body" style="color:#6c757d;">No scans recorded today.</div>
        <?php endif; ?>
        <div style="margin-top:0.5rem; display:flex; gap:0.5rem; align-items:center;"><a class="btn-secondary" href="<?php echo BASE_URL; ?>admin/reports_csv/top_scanned">Export CSV</a></div>
    </div>
</div>

<!-- Monthly Activity (full-width) -->
<div style="margin-bottom:1.5rem;">
    <div style="background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%); border-radius: 16px; padding: 1.5rem; box-shadow: 0 2px 8px rgba(0,0,0,0.06); border-left: 4px solid #BB6830; width:100%;">
        <div style="display:flex; align-items:center; gap:1rem; margin-bottom:0.5rem"><div class="stats-icon">📈</div><h3 class="h3" style="font-family: 'Playfair Display', serif; color: #284139; margin:0;">Monthly Activity</h3></div>
        <p class="body" style="color:#6c757d; margin-bottom:1rem;">Artifact additions over the past months.</p>
        <div style="width:100%; background:#fff; border-radius:8px; padding:8px;"><canvas id="chartMonthlyActivity" style="width:100%; height:260px;"></canvas></div>
        <div style="margin-top:0.5rem;"><a class="btn-secondary" href="<?php echo BASE_URL; ?>admin/reports_csv/monthly_activity">Export CSV</a></div>
    </div>
</div>


<!-- Reports Grid -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 1.5rem;">
    <!-- Collection Overview -->
    <div style="background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%); border-radius: 16px; padding: 1.5rem; box-shadow: 0 2px 8px rgba(0,0,0,0.06); border-left: 4px solid #284139;">
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1rem;">
            <div style="display:flex; align-items:center; gap:1rem;"><div class="stats-icon">📊</div><h3 class="h3" style="font-family: 'Playfair Display', serif; color: #284139; margin:0;">Collection Overview</h3></div>
        </div>
        <p class="body" style="color:#6c757d; margin-bottom:1rem;">Summary statistics for the artifact collection.</p>
        <div style="display:flex; gap:1rem; flex-wrap:wrap; margin-bottom:1rem;">
            <div style="flex:1; min-width:120px; background:#fff; padding:0.75rem; border-radius:8px; text-align:center; border:1px solid #eef2f5;">
                <div style="font-size:1.25rem; font-weight:700"><?php echo isset($data['stats']['total']) ? (int)$data['stats']['total'] : 0; ?></div>
                <div class="body-small" style="color:#6c757d;">Total Artifacts</div>
            </div>
            <div style="flex:1; min-width:120px; background:#fff; padding:0.75rem; border-radius:8px; text-align:center; border:1px solid #eef2f5;">
                <div style="font-size:1.25rem; font-weight:700"><?php echo isset($data['stats']['qr_active']) ? (int)$data['stats']['qr_active'] : 0; ?></div>
                <div class="body-small" style="color:#6c757d;">Active QR</div>
            </div>
            <div style="flex:1; min-width:120px; background:#fff; padding:0.75rem; border-radius:8px; text-align:center; border:1px solid #eef2f5;">
                <div style="font-size:1.25rem; font-weight:700"><?php echo isset($data['stats']['complete']) ? (int)$data['stats']['complete'] : 0; ?></div>
                <div class="body-small" style="color:#6c757d;">Complete Records</div>
            </div>
        </div>
        <?php if (!empty($data['condition_breakdown'])): ?>
            <table style="width:100%; border-collapse:collapse; font-size:0.95rem;">
                <thead>
                    <tr style="text-align:left; color:#6c757d; font-weight:600;"><th>Condition</th><th style="text-align:right">Count</th></tr>
                </thead>
                <tbody>
                <?php foreach ($data['condition_breakdown'] as $c): ?>
                    <tr style="border-top:1px solid #f1f3f5;"><td style="padding:0.5rem 0"><?php echo htmlspecialchars($c['condition']); ?></td><td style="padding:0.5rem 0; text-align:right"><?php echo (int)$c['cnt']; ?></td></tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <!-- QR Usage -->
    <div style="background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%); border-radius: 16px; padding: 1.5rem; box-shadow: 0 2px 8px rgba(0,0,0,0.06); border-left: 4px solid #BB6830;">
        <div style="display:flex; align-items:center; gap:1rem; margin-bottom:0.5rem"><div class="stats-icon">📱</div><h3 class="h3" style="font-family: 'Playfair Display', serif; color: #284139; margin:0;">QR Code Usage</h3></div>
        <p class="body" style="color:#6c757d; margin-bottom:1rem;">Top scanned artifacts and QR type breakdown.</p>

        <?php
            // Brief summary (top artifacts) from artifact_scan_records provided by controller
            $qrSummary = isset($data['qr_summary']) && is_array($data['qr_summary']) ? $data['qr_summary'] : [];
        ?>
        <?php if (!empty($qrSummary)): ?>
            <ol style="margin:0.5rem 0 0 1rem; padding-left:1rem; color:#344054; max-height:120px; overflow:auto; -webkit-user-select:none; -moz-user-select:none; -ms-user-select:none; user-select:none;">
                <?php foreach ($qrSummary as $qs): ?>
                    <li style="padding:0.35rem 0; display:flex; justify-content:space-between; align-items:center;">
                        <div style="flex:1; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                            <?php echo htmlspecialchars($qs['artifact_name'] ?? 'Unknown'); ?>
                        </div>
                        <div style="margin-left:1rem; color:#6c757d;">
                            <?php echo isset($qs['scans']) ? (int)$qs['scans'] : (isset($qs['scans_count']) ? (int)$qs['scans_count'] : 0); ?> scans
                        </div>
                    </li>
                <?php endforeach; ?>
            </ol>
        <?php else: ?>
            <div class="body" style="color:#6c757d;">No QR summary available.</div>
        <?php endif; ?>

        <?php
            // Full list of scan records from artifact_scan_records provided by controller
            $records = isset($data['qr_usage_records']) && is_array($data['qr_usage_records']) ? $data['qr_usage_records'] : [];
        ?>
       
    </div>
    

    <!-- Remarks Summary -->
    <div style="background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%); border-radius: 16px; padding: 1.5rem; box-shadow: 0 2px 8px rgba(0,0,0,0.06); border-left: 4px solid #F8D794;">
        <div style="display:flex; align-items:center; gap:1rem; margin-bottom:0.5rem"><div class="stats-icon">📝</div><h3 class="h3" style="font-family: 'Playfair Display', serif; color: #284139; margin:0;">Remarks Summary</h3></div>
        <p class="body" style="color:#6c757d; margin-bottom:1rem;">Recent maintenance notes and auto-summaries.</p>
        <?php if (!empty($data['recent_remarks'])): ?>
            <ul style="list-style:none; padding:0; margin:0;">
            <?php foreach ($data['recent_remarks'] as $rm): ?>
                <li style="padding:0.5rem 0; border-top:1px solid #f1f3f5;">
                    <div style="font-weight:600"><?php echo htmlspecialchars($rm['artifact_name'] ?? 'Artifact'); ?> <span style="color:#6c757d; font-weight:400;">— <?php echo htmlspecialchars($rm['date'] ?? ''); ?></span></div>
                    <div style="color:#6c757d; font-size:0.95rem;"><?php echo nl2br(htmlspecialchars(substr($rm['auto_summary'] ?? $rm['remark'],0,180))); ?><?php if (strlen($rm['auto_summary'] ?? $rm['remark'])>180) echo '...'; ?></div>
                </li>
            <?php endforeach; ?>
            </ul>
            <div style="margin-top:0.75rem;"><a class="btn-secondary" href="<?php echo BASE_URL; ?>admin/remarks">View all remarks</a></div>
        <?php else: ?>
            <div class="body" style="color:#6c757d;">No remarks found.</div>
        <?php endif; ?>
    </div>

</div>

<!-- Charts full-width section (Category only) -->
<div style="margin-top:1.5rem; display:flex; flex-direction:column; gap:1.5rem;">
    <div style="background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%); border-radius: 16px; padding: 1.5rem; box-shadow: 0 2px 8px rgba(0,0,0,0.06); border-left: 4px solid #F8D794; width:100%;">
        <div style="display:flex; align-items:center; gap:1rem; margin-bottom:0.5rem"><div class="stats-icon">🏺</div><h3 class="h3" style="font-family: 'Playfair Display', serif; color: #284139; margin:0;">Category Breakdown</h3></div>
        <p class="body" style="color:#6c757d; margin-bottom:1rem;">Distribution of artifacts by category.</p>
        <div style="width:100%; background:#fff; border-radius:8px; padding:8px;"><canvas id="chartCategoryBreakdown" style="width:100%; height:260px;"></canvas></div>
        <div style="margin-top:0.5rem; display:flex; gap:0.5rem; align-items:center;">
            <a class="btn-secondary" href="<?php echo BASE_URL; ?>admin/reports_csv/category_breakdown">Export CSV</a>
            <button id="downloadCategoryPng" class="btn-secondary" type="button">Download PNG</button>
        </div>
    </div>
</div>

<?php $this->call->view('admin_footer'); ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    (function(){
        // Ensure BASE_URL ends with a single slash
        var base = '<?php echo rtrim(BASE_URL, "\\/"); ?>' + '/';

        function fetchJson(path) {
            return fetch(base + path, {credentials: 'same-origin'}).then(function(res){
                if (!res.ok) throw new Error('Network response not ok: ' + res.status);
                return res.json();
            });
        }

        var chartMonthly = null;
        var chartCategory = null;

        function renderMonthly(rows) {
            var ctxEl = document.getElementById('chartMonthlyActivity');
            if (!ctxEl) return;
            var labels = (Array.isArray(rows) ? rows : []).map(function(r){ return r.year_month || ''; });
            var data = (Array.isArray(rows) ? rows : []).map(function(r){ return parseInt(r.added) || 0; });

            if (chartMonthly) { try { chartMonthly.destroy(); } catch(e){} chartMonthly = null; }

            chartMonthly = new Chart(ctxEl.getContext('2d'), {
                type: 'bar',
                data: { labels: labels, datasets: [{ label: 'Artifacts Added', data: data, backgroundColor: 'rgba(40,65,57,0.8)', borderColor: 'rgba(40,65,57,1)', borderWidth: 1}] },
                options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero:true, ticks: { precision: 0 } } }, plugins: { legend: { display: true } } }
            });
        }

        function renderCategory(rows) {
            var ctxEl = document.getElementById('chartCategoryBreakdown');
            if (!ctxEl) return;
            var labels = (Array.isArray(rows) ? rows : []).map(function(r){ return r.category || ''; });
            var data = (Array.isArray(rows) ? rows : []).map(function(r){ return parseInt(r.cnt) || 0; });

            if (chartCategory) { try { chartCategory.destroy(); } catch(e){} chartCategory = null; }

            var colors = ['#284139', '#BB6830', '#F8D794', '#6c757d', '#4a90e2', '#a0aec0', '#84cc16', '#f59e0b', '#ec4899', '#8b5cf6'];
            var bgColors = labels.map(function(_, i) { return colors[i % colors.length]; });

            chartCategory = new Chart(ctxEl.getContext('2d'), {
                type: 'pie',
                data: { labels: labels, datasets: [{ data: data, backgroundColor: bgColors }] },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
            });

            // Attach download handler for PNG export if button exists
            var btn = document.getElementById('downloadCategoryPng');
            if (btn) {
                btn.addEventListener('click', function(){
                    try {
                        var img = chartCategory.toBase64Image();
                        var a = document.createElement('a');
                        a.href = img;
                        a.download = 'category_breakdown_' + (new Date()).toISOString().slice(0,10) + '.png';
                        document.body.appendChild(a);
                        a.click();
                        document.body.removeChild(a);
                    } catch (e) {
                        console.warn('Failed to download category chart image', e);
                    }
                });
            }
        }

        // Load monthly activity (top full-width chart)
        (function(){
            var el = document.getElementById('chartMonthlyActivity');
            if (!el) return;
            fetchJson('admin/reports_json/monthly_activity')
                .then(function(rows){ renderMonthly(rows); })
                .catch(function(err){
                    console.warn('Monthly activity load failed', err);
                    renderMonthly([]);
                });
        })();

        // Load category breakdown (below cards)
        (function(){
            var el = document.getElementById('chartCategoryBreakdown');
            if (!el) return;
            fetchJson('admin/reports_json/category_breakdown')
                .then(function(rows){ renderCategory(rows); })
                .catch(function(err){
                    console.warn('Category load failed', err);
                    renderCategory([]);
                });
        })();

        // Load top scanned today and render bar chart
        var chartTopScanned = null;
        function renderTopScanned(rows) {
            var el = document.getElementById('chartTopScanned');
            var wrap = document.getElementById('chartTopScannedWrap');
            var empty = document.getElementById('chartTopScannedEmpty');
            if (!el) return;
            var arr = Array.isArray(rows) ? rows : [];
            var labels = arr.map(function(r){ return r.artifact_name || 'Unknown'; });
            // handle possible keys from different endpoints: 'scans', 'scans_count', or 'scansCount'
            var data = arr.map(function(r){
                var v = 0;
                if (typeof r.scans !== 'undefined') v = r.scans;
                else if (typeof r.scans_count !== 'undefined') v = r.scans_count;
                else if (typeof r.scansCount !== 'undefined') v = r.scansCount;
                return parseInt(v) || 0;
            });

            // If no non-zero values, show the empty message instead of an empty chart
            var total = data.reduce(function(s,x){ return s + (isNaN(x) ? 0 : x); }, 0);
            if (total === 0) {
                if (chartTopScanned) { try { chartTopScanned.destroy(); } catch(e){} chartTopScanned = null; }
                if (wrap) wrap.style.display = 'none';
                if (empty) empty.style.display = 'block';
                return;
            } else {
                if (wrap) wrap.style.display = 'block';
                if (empty) empty.style.display = 'none';
            }

            if (chartTopScanned) { try { chartTopScanned.destroy(); } catch(e){} chartTopScanned = null; }

            var palette = ['#3b82f6','#06b6d4','#f97316','#a78bfa','#34d399','#f43f5e'];
            var bg = labels.map(function(_,i){ return palette[i % palette.length]; });

            chartTopScanned = new Chart(el.getContext('2d'), {
                type: 'bar',
                data: { labels: labels, datasets: [{ label: 'Scans (today)', data: data, backgroundColor: bg, borderWidth: 1 }] },
                options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero:true, ticks: { precision: 0 }, title: { display: true, text: 'Scans' } }, x: { title: { display:true, text: 'Artifact' }, ticks: { maxRotation: 45, minRotation: 0 } } }, plugins: { legend: { display:false }, tooltip: { callbacks: { label: function(ctx){ return ctx.parsed.y + ' scans'; } } } } }
            });
        }

        (function(){
            var el = document.getElementById('chartTopScanned');
            if (!el) return;
            fetchJson('admin/reports_json/top_scanned')
                .then(function(rows){ renderTopScanned(rows); })
                .catch(function(err){ console.warn('Top scanned load failed', err); renderTopScanned([]); });
        })();

        // Redraw charts on window resize for better responsiveness
        var resizeTimer = null;
        window.addEventListener('resize', function(){
            if (resizeTimer) clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function(){
                if (chartMonthly) chartMonthly.resize();
                if (chartCategory) chartCategory.resize();
                if (chartTopScanned) chartTopScanned.resize();
            }, 200);
        });

    })();

    // Clear any existing user text selection when the page loads so nothing appears highlighted
    document.addEventListener('DOMContentLoaded', function(){
        try { if (window.getSelection) { window.getSelection().removeAllRanges(); } }
        catch (e) { /* ignore */ }
    });
</script>
