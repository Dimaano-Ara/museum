<?php $this->call->view('admin_header', $data); ?>

<style>
/* Custom Alert Modal */
.custom-alert-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.65);
    z-index: 9999;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(8px);
    animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.custom-alert-content {
    background: white;
    padding: 2.5rem;
    border-radius: 20px;
    max-width: 500px;
    width: 90%;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.4);
    animation: slideUp 0.3s ease;
    border: 1px solid rgba(40, 65, 57, 0.1);
}

.custom-alert-icon {
    width: 60px;
    height: 60px;
    margin: 0 auto 1.5rem;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    font-size: 2rem;
}

.custom-alert-icon.success {
    background: linear-gradient(135deg, #e6f6ef 0%, #d4edda 100%);
    color: #27ae60;
}

.custom-alert-icon.error {
    background: linear-gradient(135deg, #ffe5e5 0%, #f8d7da 100%);
    color: #e74c3c;
}

.custom-alert-icon.warning {
    background: linear-gradient(135deg, #fff9e6 0%, #fff3cd 100%);
    color: #f39c12;
}

.custom-alert-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.75rem;
    color: #284139;
    text-align: center;
    margin-bottom: 1rem;
    font-weight: 700;
}

.custom-alert-message {
    color: #6c757d;
    text-align: center;
    line-height: 1.7;
    margin-bottom: 2rem;
    font-size: 1rem;
}

.custom-alert-actions {
    display: flex;
    gap: 1rem;
    justify-content: center;
}

.custom-alert-btn {
    padding: 0.875rem 2rem;
    border-radius: 12px;
    border: none;
    cursor: pointer;
    font-weight: 600;
    font-size: 1rem;
    font-family: 'Outfit', sans-serif;
    transition: all 0.3s ease;
    min-width: 120px;
}

.custom-alert-btn.primary {
    background: linear-gradient(135deg, #284139 0%, #1e3a32 100%);
    color: white;
    box-shadow: 0 4px 12px rgba(40, 65, 57, 0.2);
}

.custom-alert-btn.primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(40, 65, 57, 0.3);
}

.custom-alert-btn.secondary {
    background: #f8f9fa;
    color: #2c3e50;
    border: 2px solid #e9ecef;
}

.custom-alert-btn.secondary:hover {
    background: #e9ecef;
    transform: translateY(-2px);
}
</style>

<!-- Custom Alert Modal -->
<div id="customAlertOverlay" class="custom-alert-overlay">
    <div class="custom-alert-content">
        <div id="customAlertIcon" class="custom-alert-icon">
            <!-- Icon will be injected here -->
        </div>
        <h3 id="customAlertTitle" class="custom-alert-title"></h3>
        <p id="customAlertMessage" class="custom-alert-message"></p>
        <div class="custom-alert-actions" id="customAlertActions">
            <!-- Buttons will be injected here -->
        </div>
    </div>
</div>

<!-- Top Bar -->
<div class="admin-topbar">
    <div>
        <h1>Group Reservations</h1>
        <p>Manage visitor group bookings and schedules</p>
    </div>
  
</div>

<!-- Flash Messages -->
<?php if (!empty($flash_success)): ?>
    <div style="margin-bottom: 2rem; padding: 1.25rem 1.75rem; background: linear-gradient(135deg, rgba(39, 174, 96, 0.15) 0%, rgba(39, 174, 96, 0.08) 100%); border: 2px solid rgba(39, 174, 96, 0.3); border-radius: 16px; color: #1e7e34; display: flex; align-items: center; gap: 1rem; box-shadow: 0 4px 12px rgba(39, 174, 96, 0.15);">
        <svg width="24" height="24" fill="currentColor" viewBox="0 0 24 24" style="flex-shrink: 0;">
            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <span style="font-weight: 600;"><?php echo htmlspecialchars($flash_success); ?></span>
    </div>
<?php endif; ?>

<?php if (!empty($flash_error)): ?>
    <div style="margin-bottom: 2rem; padding: 1.25rem 1.75rem; background: linear-gradient(135deg, rgba(192, 57, 43, 0.15) 0%, rgba(192, 57, 43, 0.08) 100%); border: 2px solid rgba(192, 57, 43, 0.3); border-radius: 16px; color: #a93226; display: flex; align-items: center; gap: 1rem; box-shadow: 0 4px 12px rgba(192, 57, 43, 0.15);">
        <svg width="24" height="24" fill="currentColor" viewBox="0 0 24 24" style="flex-shrink: 0;">
            <path d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <span style="font-weight: 600;"><?php echo htmlspecialchars($flash_error); ?></span>
    </div>
<?php endif; ?>

<!-- Search and Filter Section -->
<div class="card" style="margin-bottom: 2rem;">
    <form id="reservationFilterForm" method="get" action="" style="margin: 0;">
        <div style="display: grid; grid-template-columns: 1fr auto auto auto; gap: 1rem; align-items: center;">
            <div>
                <input type="text" 
                       id="searchReservation" 
                       name="q" 
                       value="<?php echo isset($q) ? htmlspecialchars($q) : ''; ?>" 
                       placeholder="Search by organization, contact person, or email..." 
                       style="width: 100%; padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 12px; font-size: 0.95rem; transition: all 0.3s ease; font-family: 'Outfit', sans-serif;">
            </div>
            <select name="status" style="padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 12px; font-size: 0.95rem; min-width: 170px; font-family: 'Outfit', sans-serif; cursor: pointer; font-weight: 500;">
                <option value="">All Statuses</option>
                <option value="pending" <?php echo (isset($filter_status) && $filter_status === 'pending') ? 'selected' : ''; ?>> Pending</option>
                <option value="approved" <?php echo (isset($filter_status) && $filter_status === 'approved') ? 'selected' : ''; ?>> Approved</option>
                <option value="cancelled_early" <?php echo (isset($filter_status) && $filter_status === 'cancelled_early') ? 'selected' : ''; ?>> Cancelled (Early)</option>
                <option value="cancelled_late" <?php echo (isset($filter_status) && $filter_status === 'cancelled_late') ? 'selected' : ''; ?>> Cancelled (Late)</option>
                <option value="no_show" <?php echo (isset($filter_status) && $filter_status === 'no_show') ? 'selected' : ''; ?>> No Show</option>
                <option value="completed" <?php echo (isset($filter_status) && $filter_status === 'completed') ? 'selected' : ''; ?>> Completed</option>
            </select>
            <input type="date" 
                   name="date_from" 
                   value="<?php echo isset($date_from) ? htmlspecialchars($date_from) : ''; ?>"
                   placeholder="From Date"
                   style="padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 12px; font-size: 0.95rem; font-family: 'Outfit', sans-serif; cursor: pointer; font-weight: 500;">
            <input type="date" 
                   name="date_to" 
                   value="<?php echo isset($date_to) ? htmlspecialchars($date_to) : ''; ?>"
                   placeholder="To Date"
                   style="padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 12px; font-size: 0.95rem; font-family: 'Outfit', sans-serif; cursor: pointer; font-weight: 500;">
        </div>
    </form>
</div>

<script>
    (function(){
        const form = document.getElementById('reservationFilterForm');
        if (!form) return;
        const input = document.getElementById('searchReservation');
        const selects = form.querySelectorAll('select, input[type="date"]');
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

<!-- Reservations Table -->
<div class="card">
    <div style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h2 style="font-family: 'Playfair Display', serif; color: #284139; font-size: 1.75rem; margin: 0 0 0.5rem 0; font-weight: 700;">Reservation Collection</h2>
            <p style="color: #6c757d; font-size: 0.95rem; margin: 0;">
                <?php 
                $total = !empty($reservations) ? count($reservations) : 0;
                echo $total . ' ' . ($total == 1 ? 'reservation' : 'reservations') . ' found';
                ?>
            </p>
        </div>
        <div style="display: flex; gap: 0.75rem; align-items: center;">
            <button onclick="openArchiveModal()" class="btn-secondary btn-small" title="View Archived Reservations">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" style="display: inline-block; vertical-align: middle; margin-right: 0.5rem;">
                    <path d="M3 3h18v4H3zM5 7h14v13a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V7zM9 11h6"/>
                </svg>
                Archive
            </button>
            <button onclick="location.reload()" class="btn-secondary btn-small" title="Refresh Data">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" style="display: inline-block; vertical-align: middle; margin-right: 0.5rem;">
                    <path d="M21.5 2v6h-6M2.5 22v-6h6M2 11.5a10 10 0 0 1 18.8-4.3M22 12.5a10 10 0 0 1-18.8 4.2"/>
                </svg>
                Refresh
            </button>
            <a href="<?php echo BASE_URL; ?>admin/group-reservations/export" class="btn-primary btn-small" title="Export to CSV">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" style="display: inline-block; vertical-align: middle; margin-right: 0.5rem;">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/>
                </svg>
                Export
            </a>
        </div>
    </div>
    
    <div style="overflow-x: auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 60px;">ID</th>
                    <th>Organization</th>
                    <th>Contact Person</th>
                    <th>Visit Schedule</th>
                    <th style="text-align: center; width: 100px;">Visitors</th>
                    <th style="text-align: center; width: 140px;">Status</th>
                    <th style="text-align: center; width: 240px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($reservations) && is_array($reservations)): ?>
                    <?php foreach ($reservations as $r): ?>
                        <tr>
                            <td style="font-weight: 700; color: #284139;">
                                #<?php echo intval($r['id']); ?>
                            </td>
                            <td>
                                <div style="font-weight: 600; color: #284139; margin-bottom: 0.25rem; font-size: 1rem;">
                                    <?php echo htmlspecialchars($r['organization_name']); ?>
                                </div>
                                <?php if (!empty($r['note'])): ?>
                                    <div style="font-size: 0.8rem; color: #6c757d; font-style: italic;">
                                         <?php echo htmlspecialchars(substr($r['note'], 0, 60)) . (strlen($r['note']) > 60 ? '...' : ''); ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div style="font-weight: 600; color: #284139; margin-bottom: 0.35rem;">
                                    <?php echo htmlspecialchars($r['contact_person']); ?>
                                </div>
                                <div style="font-size: 0.85rem; color: #6c757d; margin-bottom: 0.15rem;">
                                     <?php echo htmlspecialchars($r['contact_email']); ?>
                                </div>
                                <div style="font-size: 0.85rem; color: #6c757d;">
                                     <?php echo htmlspecialchars($r['contact_phone']); ?>
                                </div>
                            </td>
                            <td>
                                <div style="font-weight: 600; color: #284139; margin-bottom: 0.35rem; font-size: 0.95rem;">
                                     <?php echo date('M j, Y', strtotime($r['visit_date'])); ?>
                                </div>
                                <div style="font-size: 0.85rem; color: #6c757d;">
                                    🕐 <?php echo date('g:i A', strtotime($r['visit_time'])); ?>
                                </div>
                                <div style="font-size: 0.75rem; color: #95a5a6; margin-top: 0.25rem;">
                                    Submitted: <?php echo date('M j, g:i A', strtotime($r['created_at'])); ?>
                                </div>
                            </td>
                            <td style="text-align: center;">
                                <div style="font-weight: 700; color: #284139; font-size: 1.5rem; font-family: 'Playfair Display', serif;">
                                    <?php echo intval($r['visitors_count']); ?>
                                </div>
                                <div style="font-size: 0.75rem; color: #6c757d; text-transform: uppercase; letter-spacing: 0.5px;">
                                    visitors
                                </div>
                            </td>
                            <td style="text-align: center;">
                                <?php
                                $statusConfig = [
                                    'pending' => ['icon' => '⏳', 'label' => 'PENDING', 'class' => 'badge-pending', 'bg' => '#fff3cd', 'color' => '#856404'],
                                    'approved' => ['icon' => '✅', 'label' => 'APPROVED', 'class' => 'badge-success', 'bg' => '#d4edda', 'color' => '#155724'],
                                    'cancelled_early' => ['icon' => '🔄', 'label' => 'CANCELLED', 'class' => 'badge-secondary', 'bg' => '#e2e3e5', 'color' => '#383d41'],
                                    'cancelled_late' => ['icon' => '⚠️', 'label' => 'LATE CANCEL', 'class' => 'badge-danger', 'bg' => '#f8d7da', 'color' => '#721c24'],
                                    'no_show' => ['icon' => '❌', 'label' => 'NO SHOW', 'class' => 'badge-warning', 'bg' => '#fff3cd', 'color' => '#856404'],
                                    'completed' => ['icon' => '✔️', 'label' => 'COMPLETED', 'class' => 'badge-success', 'bg' => '#d1f2eb', 'color' => '#0c5460']
                                ];
                                $status = $r['status'] ?? 'pending';
                                $config = $statusConfig[$status] ?? ['icon' => '❔', 'label' => strtoupper($status), 'class' => 'badge-pending', 'bg' => '#f8f9fa', 'color' => '#6c757d'];
                                ?>
                                <span style="display: inline-block; padding: 0.5rem 1rem; border-radius: 20px; font-size: 0.7rem; font-weight: 700; letter-spacing: 0.5px; background: <?php echo $config['bg']; ?>; color: <?php echo $config['color']; ?>; border: 2px solid <?php echo $config['color']; ?>33;">
                                    <?php echo $config['icon']; ?> <?php echo $config['label']; ?>
                                </span>
                            </td>
                            <td>
                                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap; justify-content: center; align-items: center;">
                                    <button type="button" 
                                            class="btn-small btn-secondary view-details-btn" 
                                            data-id="<?php echo $r['id']; ?>"
                                            data-org="<?php echo htmlspecialchars($r['organization_name']); ?>"
                                            data-contact="<?php echo htmlspecialchars($r['contact_person']); ?>"
                                            data-email="<?php echo htmlspecialchars($r['contact_email']); ?>"
                                            data-phone="<?php echo htmlspecialchars($r['contact_phone']); ?>"
                                            data-visitors="<?php echo intval($r['visitors_count']); ?>"
                                            data-date="<?php echo htmlspecialchars($r['visit_date']); ?>"
                                            data-time="<?php echo htmlspecialchars($r['visit_time']); ?>"
                                            data-note="<?php echo htmlspecialchars($r['note'] ?? ''); ?>"
                                            data-status="<?php echo htmlspecialchars($r['status']); ?>"
                                            data-created="<?php echo htmlspecialchars($r['created_at']); ?>"
                                            title="View Full Details"
                                            style="min-width: 65px; display: inline-flex; align-items: center; justify-content: center; gap: 0.35rem;">
                                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                            <circle cx="12" cy="12" r="3"/>
                                        </svg>
                                        View
                                    </button>
                                    <?php if ($r['status'] === 'pending'): ?>
                                        <a href="javascript:void(0)" 
                                           class="btn-small"
                                           style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%); color: white; border: none; min-width: 85px; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; gap: 0.35rem; text-align: center; padding: 0.5rem 1rem; border-radius: 8px; font-weight: 600; box-shadow: 0 2px 8px rgba(40, 167, 69, 0.3); transition: all 0.3s ease; font-family: 'Outfit', sans-serif;"
                                           onclick="showCustomAlert('Approve this reservation?', 'Organization: <?php echo htmlspecialchars($r['organization_name']); ?><br>Visit Date: <?php echo date('M j, Y', strtotime($r['visit_date'])); ?>', 'success', [{text: 'Cancel', type: 'secondary'}, {text: 'Approve', type: 'primary', onClick: () => window.location.href='<?php echo BASE_URL; ?>admin/approve_reservation/<?php echo $r['id']; ?>'}])"
                                           onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(40, 167, 69, 0.4)'"
                                           onmouseout="this.style.transform=''; this.style.boxShadow='0 2px 8px rgba(40, 167, 69, 0.3)'"
                                           title="Approve Reservation">
                                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                                <polyline points="20 6 9 17 4 12"/>
                                            </svg>
                                            Approve
                                        </a>
                                        <a href="javascript:void(0)" 
                                           class="btn-small btn-danger"
                                           style="min-width: 70px; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; gap: 0.35rem; text-align: center; font-family: 'Outfit', sans-serif;"
                                           onclick="showCustomAlert('Reject this reservation?', 'This action cannot be undone.', 'error', [{text: 'Cancel', type: 'secondary'}, {text: 'Reject', type: 'primary', onClick: () => window.location.href='<?php echo BASE_URL; ?>admin/reject_reservation/<?php echo $r['id']; ?>'}])"
                                           title="Reject Reservation">
                                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                                <line x1="18" y1="6" x2="6" y2="18"/>
                                                <line x1="6" y1="6" x2="18" y2="18"/>
                                            </svg>
                                            Reject
                                        </a>
                                    <?php elseif ($r['status'] === 'approved'): ?>
                                        <button type="button" onclick="markArrived(<?php echo $r['id']; ?>)"
                                                class="btn-small"
                                                style="background: linear-gradient(135deg, #27ae60 0%, #229954 100%); color: white; border: none; min-width: 80px; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 0.35rem; font-family: 'Outfit', sans-serif; box-shadow: 0 2px 8px rgba(39, 174, 96, 0.3); transition: all 0.3s ease;"
                                                onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(39, 174, 96, 0.4)'"
                                                onmouseout="this.style.transform=''; this.style.boxShadow='0 2px 8px rgba(39, 174, 96, 0.3)'"
                                                title="Mark as Arrived - Complete Reservation">
                                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                                <polyline points="20 6 9 17 4 12"/>
                                            </svg>
                                            Arrived
                                        </button>
                                        <button type="button" onclick="markNotArrived(<?php echo $r['id']; ?>)"
                                                class="btn-small"
                                                style="background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%); color: white; border: none; min-width: 100px; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 0.35rem; font-family: 'Outfit', sans-serif; box-shadow: 0 2px 8px rgba(231, 76, 60, 0.3); transition: all 0.3s ease;"
                                                onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(231, 76, 60, 0.4)'"
                                                onmouseout="this.style.transform=''; this.style.boxShadow='0 2px 8px rgba(231, 76, 60, 0.3)'"
                                                title="Mark as Not Arrived - Apply 30-day Ban">
                                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                                <line x1="18" y1="6" x2="6" y2="18"/>
                                                <line x1="6" y1="6" x2="18" y2="18"/>
                                            </svg>
                                            Not Arrived
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 5rem 2rem;">
                            <div style="max-width: 520px; margin: 0 auto;">
                                <div style="font-size: 5rem; margin-bottom: 1.5rem; opacity: 0.3; filter: grayscale(1);"></div>
                                <h3 style="font-family: 'Playfair Display', serif; color: #284139; margin-bottom: 1rem; font-size: 2rem; font-weight: 700;">No Pending Reservations Found</h3>
                                <p style="color: #6c757d; font-size: 1.05rem; line-height: 1.6;">
                                    There are currently no pending group reservation requests matching your criteria.
                                </p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- View Details Modal -->
<div id="viewDetailsModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 0, 0, 0.65); z-index: 10000; backdrop-filter: blur(8px); align-items: center; justify-content: center; animation: fadeIn 0.3s ease;">
    <div style="background: white; border-radius: 24px; max-width: 680px; width: 92%; max-height: 92vh; overflow-y: auto; box-shadow: 0 25px 50px rgba(0, 0, 0, 0.4); animation: slideUp 0.4s ease; border: 1px solid rgba(248, 215, 148, 0.2);">
        <!-- Modal Header -->
        <div style="padding: 2.5rem 2.5rem 1.5rem; border-bottom: 2px solid #f8f9fa; background: linear-gradient(135deg, rgba(40, 65, 57, 0.05) 0%, rgba(248, 215, 148, 0.05) 100%); border-radius: 24px 24px 0 0;">
            <div style="display: flex; justify-content: space-between; align-items: start;">
                <div style="flex: 1;">
                    <h3 style="font-family: 'Playfair Display', serif; color: #284139; font-size: 2rem; margin-bottom: 0.5rem; font-weight: 700;">📋 Reservation Details</h3>
                    <p style="color: #6c757d; font-size: 0.95rem; margin: 0;">Complete information and booking summary</p>
                </div>
                <button onclick="document.getElementById('viewDetailsModal').style.display='none'" 
                        style="background: rgba(220, 53, 69, 0.1); border: none; font-size: 1.75rem; cursor: pointer; color: #dc3545; padding: 0; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border-radius: 12px; transition: all 0.3s ease; font-weight: 700;"
                        onmouseover="this.style.background='rgba(220, 53, 69, 0.2)'; this.style.transform='rotate(90deg)'"
                        onmouseout="this.style.background='rgba(220, 53, 69, 0.1)'; this.style.transform='rotate(0deg)'">
                    ×
                </button>
            </div>
        </div>
        
        <!-- Modal Content -->
        <div id="modalContent" style="padding: 2.5rem;">
            <!-- Content will be populated by JavaScript -->
        </div>
        
        <!-- Modal Actions -->
        <div id="modalActions" style="padding: 1.5rem 2.5rem 2.5rem; border-top: 2px solid #f8f9fa; display: flex; gap: 0.75rem; justify-content: flex-end; background: #f8f9fa; border-radius: 0 0 24px 24px;">
            <!-- Action buttons will be populated by JavaScript -->
            <button onclick="document.getElementById('viewDetailsModal').style.display='none'" class="btn-secondary btn-small">
                Close
            </button>
        </div>
    </div>
</div>

<style>
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}
@keyframes slideUp {
    from { transform: translateY(50px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}
</style>

<script>
(function(){
    const modal = document.getElementById('viewDetailsModal');
    const modalContent = document.getElementById('modalContent');
    const modalActions = document.getElementById('modalActions');
    const viewBtns = document.querySelectorAll('.view-details-btn');
    
    viewBtns.forEach(function(btn){
        btn.addEventListener('click', function(){
            const data = {
                id: this.getAttribute('data-id'),
                org: this.getAttribute('data-org'),
                contact: this.getAttribute('data-contact'),
                email: this.getAttribute('data-email'),
                phone: this.getAttribute('data-phone'),
                visitors: this.getAttribute('data-visitors'),
                date: this.getAttribute('data-date'),
                time: this.getAttribute('data-time'),
                note: this.getAttribute('data-note'),
                status: this.getAttribute('data-status'),
                created: this.getAttribute('data-created')
            };
            
            const statusConfig = {
                'pending': { icon: '⏳', label: 'Pending Approval', color: '#856404', bg: '#fff3cd' },
                'approved': { icon: '✅', label: 'Approved & Confirmed', color: '#155724', bg: '#d4edda' },
                'cancelled_early': { icon: '🔄', label: 'Cancelled (Early)', color: '#383d41', bg: '#e2e3e5' },
                'cancelled_late': { icon: '⚠️', label: 'Cancelled (Late)', color: '#721c24', bg: '#f8d7da' },
                'no_show': { icon: '❌', label: 'No Show', color: '#856404', bg: '#fff3cd' },
                'completed': { icon: '✔️', label: 'Completed', color: '#0c5460', bg: '#d1f2eb' }
            };
            const statusInfo = statusConfig[data.status] || { icon: '❔', label: data.status, color: '#6c757d', bg: '#f8f9fa' };
            
            modalContent.innerHTML = `
                <div style="display: grid; gap: 2rem;">
                    <!-- Status Badge -->
                    <div style="text-align: center; padding: 1.5rem; background: ${statusInfo.bg}; border-radius: 16px; border: 2px solid ${statusInfo.color}33;">
                        <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">${statusInfo.icon}</div>
                        <div style="font-size: 1.1rem; font-weight: 700; color: ${statusInfo.color}; text-transform: uppercase; letter-spacing: 1px;">
                            ${statusInfo.label}
                        </div>
                    </div>
                    
                    <!-- Quick Info Grid -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; padding: 1.5rem; background: linear-gradient(135deg, rgba(40, 65, 57, 0.03) 0%, rgba(248, 215, 148, 0.05) 100%); border-radius: 16px; border: 1px solid #e9ecef;">
                        <div style="text-align: center; padding: 1rem;">
                            <div style="font-size: 0.7rem; color: #6c757d; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.5rem; font-weight: 700;">Reservation ID</div>
                            <div style="font-size: 1.75rem; font-weight: 700; color: #284139; font-family: 'Playfair Display', serif;">#${data.id}</div>
                        </div>
                        <div style="text-align: center; padding: 1rem;">
                            <div style="font-size: 0.7rem; color: #6c757d; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.5rem; font-weight: 700;">Total Visitors</div>
                            <div style="font-size: 1.75rem; font-weight: 700; color: #BB6830; font-family: 'Playfair Display', serif;">${data.visitors} </div>
                        </div>
                    </div>
                    
                    <!-- Organization Details -->
                    <div style="padding: 1.5rem; background: white; border-radius: 16px; border: 2px solid #e9ecef;">
                        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem;">
                            <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #284139 0%, #1e3a32 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;"></div>
                            <div style="font-size: 0.7rem; color: #6c757d; text-transform: uppercase; letter-spacing: 1px; font-weight: 700;">Organization</div>
                        </div>
                        <div style="font-size: 1.35rem; font-weight: 700; color: #284139; font-family: 'Playfair Display', serif;">${data.org}</div>
                    </div>
                    
                    <!-- Contact Information -->
                    <div style="padding: 1.5rem; background: white; border-radius: 16px; border: 2px solid #e9ecef;">
                        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.25rem;">
                            <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #BB6830 0%, #a35628 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;"></div>
                            <div style="font-size: 0.7rem; color: #6c757d; text-transform: uppercase; letter-spacing: 1px; font-weight: 700;">Contact Person</div>
                        </div>
                        <div style="display: grid; gap: 0.85rem; font-size: 0.95rem;">
                            <div style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; background: #f8f9fa; border-radius: 8px;">
                                <span style="font-weight: 700; color: #495057; min-width: 80px;">Name:</span>
                                <span style="color: #284139; font-weight: 600;">${data.contact}</span>
                            </div>
                            <div style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; background: #f8f9fa; border-radius: 8px;">
                                <span style="font-weight: 700; color: #495057; min-width: 80px;">Email:</span>
                                <a href="mailto:${data.email}" style="color: #284139; text-decoration: none; font-weight: 600;">${data.email}</a>
                            </div>
                            <div style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; background: #f8f9fa; border-radius: 8px;">
                                <span style="font-weight: 700; color: #495057; min-width: 80px;">Phone:</span>
                                <a href="tel:${data.phone}" style="color: #284139; text-decoration: none; font-weight: 600;">${data.phone}</a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Visit Schedule -->
                    <div style="padding: 1.5rem; background: linear-gradient(135deg, #fff9e6 0%, #fef5e7 100%); border-radius: 16px; border: 2px solid #f39c12;">
                        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.25rem;">
                            <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;"></div>
                            <div style="font-size: 0.7rem; color: #856404; text-transform: uppercase; letter-spacing: 1px; font-weight: 700;">Visit Schedule</div>
                        </div>
                        <div style="display: grid; gap: 0.85rem; font-size: 0.95rem;">
                            <div style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; background: white; border-radius: 8px;">
                                <span style="font-weight: 700; color: #856404; min-width: 80px;">Date:</span>
                                <span style="color: #284139; font-weight: 600; font-size: 1.05rem;">${new Date(data.date).toLocaleDateString('en-US', {year: 'numeric', month: 'long', day: 'numeric', weekday: 'short'})}</span>
                            </div>
                            <div style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; background: white; border-radius: 8px;">
                                <span style="font-weight: 700; color: #856404; min-width: 80px;">Time:</span>
                                <span style="color: #284139; font-weight: 600; font-size: 1.05rem;">${data.time}</span>
                            </div>
                            <div style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; background: white; border-radius: 8px;">
                                <span style="font-weight: 700; color: #856404; min-width: 80px;">Submitted:</span>
                                <span style="color: #6c757d; font-size: 0.9rem;">${new Date(data.created).toLocaleString('en-US', {year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit'})}</span>
                            </div>
                        </div>
                    </div>
                    
                    ${data.note ? `
                    <div style="padding: 1.5rem; background: linear-gradient(135deg, rgba(187, 104, 48, 0.08) 0%, rgba(248, 215, 148, 0.12) 100%); border-radius: 16px; border: 2px dashed #BB6830;">
                        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem;">
                            <div style="font-size: 1.5rem;"></div>
                            <div style="font-size: 0.7rem; color: #6c757d; text-transform: uppercase; letter-spacing: 1px; font-weight: 700;">Additional Notes</div>
                        </div>
                        <div style="padding: 1rem; background: white; border-radius: 10px; font-size: 0.95rem; color: #495057; line-height: 1.6; font-style: italic; border-left: 4px solid #BB6830;">
                            "${data.note}"
                        </div>
                    </div>
                    ` : ''}
                </div>
            `;
            
            // Populate action buttons based on status
            let actionHTML = `
                <button onclick="document.getElementById('viewDetailsModal').style.display='none'" class="btn-secondary btn-small">
                    Close
                </button>
            `;
            
            if (data.status === 'pending') {
                actionHTML = `
                    <button onclick="document.getElementById('viewDetailsModal').style.display='none'" class="btn-secondary btn-small">
                        Close
                    </button>
                    <a href="javascript:void(0)" 
                       class="btn-primary btn-small"
                       style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%); text-decoration: none; display: inline-block;"
                       onclick="showCustomAlert('Approve this reservation?', 'This action will approve the reservation request.', 'success', [{text: 'Cancel', type: 'secondary'}, {text: 'Approve', type: 'primary', onClick: () => window.location.href='<?php echo BASE_URL; ?>admin/approve_reservation/${data.id}'}])">
                        ✅ Approve Reservation
                    </a>
                    <a href="javascript:void(0)" 
                       class="btn-danger btn-small"
                       style="text-decoration: none; display: inline-block;"
                       onclick="showCustomAlert('Reject this reservation?', 'This action cannot be undone.', 'error', [{text: 'Cancel', type: 'secondary'}, {text: 'Reject', type: 'primary', onClick: () => window.location.href='<?php echo BASE_URL; ?>admin/reject_reservation/${data.id}'}])">
                        ❌ Reject
                    </a>
                `;
            }
            
            modalActions.innerHTML = actionHTML;
            modal.style.display = 'flex';
        });
    });
    
    // Close modal on background click
    modal.addEventListener('click', function(e){
        if (e.target === modal) {
            modal.style.display = 'none';
        }
    });
    
    // Close modal on Escape key
    document.addEventListener('keydown', function(e){
        if (e.key === 'Escape' && modal.style.display === 'flex') {
            modal.style.display = 'none';
        }
    });
})();

// Custom Alert System
function showCustomAlert(title, message, type = 'success', buttons = null) {
    const overlay = document.getElementById('customAlertOverlay');
    const icon = document.getElementById('customAlertIcon');
    const titleEl = document.getElementById('customAlertTitle');
    const messageEl = document.getElementById('customAlertMessage');
    const actionsEl = document.getElementById('customAlertActions');

    // Set content
    titleEl.textContent = title;
    messageEl.innerHTML = message.replace(/\n/g, '<br>');

    // Set icon
    icon.className = 'custom-alert-icon ' + type;
    if (type === 'success') {
        icon.innerHTML = '✓';
    } else if (type === 'error') {
        icon.innerHTML = '✕';
    } else if (type === 'warning') {
        icon.innerHTML = '⚠';
    }

    // Set buttons
    actionsEl.innerHTML = '';
    if (buttons && buttons.length > 0) {
        buttons.forEach(btn => {
            const button = document.createElement('button');
            button.className = 'custom-alert-btn ' + (btn.type || 'primary');
            button.textContent = btn.text;
            button.onclick = () => {
                hideCustomAlert();
                if (btn.onClick) btn.onClick();
            };
            actionsEl.appendChild(button);
        });
    } else {
        const button = document.createElement('button');
        button.className = 'custom-alert-btn primary';
        button.textContent = 'OK';
        button.onclick = hideCustomAlert;
        actionsEl.appendChild(button);
    }

    // Show modal
    overlay.style.display = 'flex';
}

function hideCustomAlert() {
    const overlay = document.getElementById('customAlertOverlay');
    overlay.style.display = 'none';
}

// Close on overlay click
document.addEventListener('click', function(e) {
    if (e.target.id === 'customAlertOverlay') {
        hideCustomAlert();
    }
});

// Mark Arrived - completes the reservation
function markArrived(id) {
    showCustomAlert(
        'Mark this group as ARRIVED?',
        'This will mark the reservation as successfully completed.',
        'success',
        [
            { text: 'Cancel', type: 'secondary' },
            { 
                text: 'Confirm', 
                type: 'primary',
                onClick: () => {
                    fetch('<?php echo BASE_URL; ?>admin/reservations/mark-arrived/' + id, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        credentials: 'same-origin'
                    })
                    .then(response => response.text())
                    .then(text => {
                        // Check if response is HTML (login page) instead of JSON
                        if (text.trim().startsWith('<!DOCTYPE') || text.trim().startsWith('<html')) {
                            throw new Error('SESSION_EXPIRED');
                        }
                        try {
                            return JSON.parse(text);
                        } catch (e) {
                            console.error('Parse error:', e);
                            console.error('Response text:', text.substring(0, 500));
                            throw new Error('Invalid response from server');
                        }
                    })
                    .then(data => {
                        if (data.success) {
                            showCustomAlert(
                                'Success!',
                                'Group marked as arrived and reservation completed!',
                                'success',
                                [{ text: 'OK', type: 'primary', onClick: () => location.reload() }]
                            );
                        } else {
                            showCustomAlert(
                                'Error',
                                data.message || 'Failed to mark as arrived',
                                'error'
                            );
                        }
                    })
                    .catch(error => {
                        console.error('Full error details:', error);
                        if (error.message === 'SESSION_EXPIRED' || error.message.includes('Session expired') || error.message.includes('logged in')) {
                            showCustomAlert(
                                '🔒 Session Expired',
                                'Your admin session has expired. Please log in again to continue.',
                                'error',
                                [{ 
                                    text: 'Go to Login', 
                                    type: 'primary', 
                                    onClick: () => {
                                        // Redirect to login with return URL
                                        window.location.href = '<?php echo BASE_URL; ?>auth/login?return=' + encodeURIComponent(window.location.pathname);
                                    }
                                }]
                            );
                        } else {
                            showCustomAlert(
                                'Error',
                                error.message || 'An error occurred while processing your request',
                                'error'
                            );
                        }
                    });
                }
            }
        ]
    );
}

// Mark Not Arrived - applies 30-day ban penalty
function markNotArrived(id) {
    showCustomAlert(
        '⚠️ WARNING: Mark this group as NOT ARRIVED?',
        '⛔ This will:<br>' +
        '• Apply a 30-DAY BAN to the user account<br>' +
        '• Prevent them from making ANY reservations during the ban period<br>' +
        '• Mark this reservation as No Show<br><br>' +
        '❓ Are you absolutely sure you want to proceed?',
        'warning',
        [
            { text: 'Cancel', type: 'secondary' },
            { 
                text: 'OK', 
                type: 'primary',
                onClick: () => {
                    fetch('<?php echo BASE_URL; ?>admin/reservations/mark-not-arrived/' + id, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        credentials: 'same-origin'
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('HTTP error! status: ' + response.status);
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            showCustomAlert(
                                'Penalty Applied',
                                'User has been banned for 30 days and reservation marked as No Show.<br><br>' +
                                '📅 Ban expires: ' + (data.ban_until ? new Date(data.ban_until).toLocaleString() : 'N/A'),
                                'success',
                                [{ text: 'OK', type: 'primary', onClick: () => location.reload() }]
                            );
                        } else {
                            showCustomAlert(
                                'Error',
                                data.message || 'Failed to apply penalty',
                                'error'
                            );
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showCustomAlert(
                            'Error',
                            'An error occurred: ' + error.message,
                            'error'
                        );
                    });
                }
            }
        ]
    );
}

function openArchiveModal() {
    // Create overlay
    const overlay = document.createElement('div');
    overlay.id = 'archiveOverlay';
    overlay.style.cssText = 'display: flex; position: fixed; inset: 0; background: rgba(0, 0, 0, 0.65); z-index: 10000; align-items: center; justify-content: center; backdrop-filter: blur(8px);';
    
    // Create modal content
    const modal = document.createElement('div');
    modal.style.cssText = 'background: white; border-radius: 20px; max-width: 95%; max-height: 90vh; width: 1200px; box-shadow: 0 25px 50px rgba(0, 0, 0, 0.4); overflow: hidden; display: flex; flex-direction: column;';
    
    // Modal header
    const header = document.createElement('div');
    header.style.cssText = 'padding: 2rem; border-bottom: 2px solid #e9ecef; display: flex; justify-content: space-between; align-items: center; background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);';
    header.innerHTML = `
        <div>
            <h2 style="font-family: 'Playfair Display', serif; color: #284139; font-size: 1.75rem; margin: 0 0 0.5rem 0;">Archived Reservations</h2>
            <p style="color: #6c757d; margin: 0; font-size: 0.95rem;">Cancelled, Completed, and No-Show Reservations</p>
        </div>
        <button onclick="closeArchiveModal()" style="background: none; border: none; cursor: pointer; font-size: 2rem; color: #6c757d; line-height: 1; padding: 0; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border-radius: 8px; transition: all 0.3s;" onmouseover="this.style.background='#f8f9fa'" onmouseout="this.style.background='none'">&times;</button>
    `;
    
    // Modal body with loading
    const body = document.createElement('div');
    body.id = 'archiveBody';
    body.style.cssText = 'padding: 2rem; overflow-y: auto; flex: 1;';
    body.innerHTML = '<div style="text-align: center; padding: 4rem;"><div style="font-size: 3rem; margin-bottom: 1rem;">⏳</div><p style="color: #6c757d;">Loading archived reservations...</p></div>';
    
    modal.appendChild(header);
    modal.appendChild(body);
    overlay.appendChild(modal);
    document.body.appendChild(overlay);
    
    // Close on overlay click
    overlay.addEventListener('click', function(e) {
        if (e.target === overlay) closeArchiveModal();
    });
    
    // Fetch archived reservations
    fetch('<?php echo BASE_URL; ?>admin/get-archived-reservations')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.reservations) {
                displayArchivedReservations(data.reservations);
            } else {
                body.innerHTML = '<div style="text-align: center; padding: 4rem;"><div style="font-size: 3rem; margin-bottom: 1rem;">📦</div><p style="color: #6c757d;">No archived reservations found.</p></div>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            body.innerHTML = '<div style="text-align: center; padding: 4rem;"><div style="font-size: 3rem; margin-bottom: 1rem;">❌</div><p style="color: #dc3545;">Error loading archived reservations.</p></div>';
        });
}

function closeArchiveModal() {
    const overlay = document.getElementById('archiveOverlay');
    if (overlay) {
        overlay.remove();
    }
}

function displayArchivedReservations(reservations) {
    const body = document.getElementById('archiveBody');
    
    if (!reservations || reservations.length === 0) {
        body.innerHTML = '<div style="text-align: center; padding: 4rem;"><div style="font-size: 3rem; margin-bottom: 1rem;">📦</div><p style="color: #6c757d;">No archived reservations found.</p></div>';
        return;
    }
    
    // Group reservations by status
    const groupedReservations = {
        'completed': [],
        'cancelled_early': [],
        'cancelled_late': [],
        'no_show': [],
        'rejected': []
    };
    
    reservations.forEach(function(res) {
        const status = res.status || 'other';
        if (groupedReservations[status]) {
            groupedReservations[status].push(res);
        } else {
            if (!groupedReservations['other']) groupedReservations['other'] = [];
            groupedReservations['other'].push(res);
        }
    });
    
    let html = '<div style="margin-bottom: 1.5rem; display: flex; gap: 0.75rem; flex-wrap: wrap; border-bottom: 2px solid #e9ecef; padding-bottom: 1rem;">';
    
    // Status filter buttons
    const statusButtons = [
        { key: 'all', label: 'All', icon: '📋', color: '#284139' },
        { key: 'completed', label: 'Completed', icon: '✅', color: '#27ae60' },
        { key: 'cancelled_early', label: 'Cancelled (Early)', icon: '⚠️', color: '#f39c12' },
        { key: 'cancelled_late', label: 'Cancelled (Late)', icon: '🚫', color: '#e74c3c' },
        { key: 'no_show', label: 'No Show', icon: '❌', color: '#c0392b' },
        { key: 'rejected', label: 'Rejected', icon: '⛔', color: '#95a5a6' }
    ];
    
    statusButtons.forEach(function(btn) {
        const count = btn.key === 'all' ? reservations.length : (groupedReservations[btn.key] || []).length;
        html += `
            <button onclick="filterArchiveByStatus('${btn.key}')" 
                    data-status-filter="${btn.key}"
                    style="padding: 0.75rem 1.25rem; border: 2px solid ${btn.color}; background: white; color: ${btn.color}; border-radius: 12px; cursor: pointer; font-weight: 600; font-family: 'Outfit', sans-serif; transition: all 0.3s; display: flex; align-items: center; gap: 0.5rem;"
                    onmouseover="this.style.background='${btn.color}'; this.style.color='white';"
                    onmouseout="if(!this.classList.contains('active')) { this.style.background='white'; this.style.color='${btn.color}'; }">
                <span>${btn.icon}</span>
                <span>${btn.label}</span>
                <span style="background: rgba(0,0,0,0.1); padding: 0.25rem 0.5rem; border-radius: 8px; font-size: 0.85rem;">${count}</span>
            </button>
        `;
    });
    
    html += '</div>';
    
    html += '<div id="archiveTableContainer" style="overflow-x: auto;"><table class="data-table" style="width: 100%;"><thead><tr><th>Date</th><th>Organization</th><th>Contact Person</th><th>Visitors</th><th>Time Slot</th><th>Status</th></tr></thead><tbody id="archiveTableBody">';
    
    reservations.forEach(function(res) {
        const statusBadgeClass = {
            'cancelled_early': 'badge-warning',
            'cancelled_late': 'badge-danger',
            'no_show': 'badge-danger',
            'completed': 'badge-success',
            'rejected': 'badge-secondary'
        }[res.status] || 'badge-secondary';
        
        const statusText = {
            'cancelled_early': 'Cancelled (Early)',
            'cancelled_late': 'Cancelled (Late)',
            'no_show': 'No Show',
            'completed': 'Completed',
            'rejected': 'Rejected'
        }[res.status] || res.status;
        
        const visitors = res.visitor_count || res.visitors_count || res.number_of_visitors || 'N/A';
        const timeSlot = res.time_slot || res.visit_time || res.preferred_time || 'N/A';
        
        html += `
            <tr data-status="${res.status}">
                <td>${res.visit_date || 'N/A'}</td>
                <td><strong>${res.organization_name || 'N/A'}</strong></td>
                <td>${res.contact_person || 'N/A'}</td>
                <td>${visitors}</td>
                <td>${timeSlot}</td>
                <td><span class="badge ${statusBadgeClass}">${statusText}</span></td>
            </tr>
        `;
    });
    
    html += '</tbody></table></div>';
    
    body.innerHTML = html;
    
    // Activate "All" button by default
    const allBtn = body.querySelector('[data-status-filter="all"]');
    if (allBtn) {
        allBtn.classList.add('active');
        allBtn.style.background = '#284139';
        allBtn.style.color = 'white';
    }
}

function filterArchiveByStatus(status) {
    const rows = document.querySelectorAll('#archiveTableBody tr');
    const buttons = document.querySelectorAll('[data-status-filter]');
    
    // Update button states
    buttons.forEach(function(btn) {
        const btnStatus = btn.getAttribute('data-status-filter');
        const color = {
            'all': '#284139',
            'completed': '#27ae60',
            'cancelled_early': '#f39c12',
            'cancelled_late': '#e74c3c',
            'no_show': '#c0392b',
            'rejected': '#95a5a6'
        }[btnStatus] || '#284139';
        
        if (btnStatus === status) {
            btn.classList.add('active');
            btn.style.background = color;
            btn.style.color = 'white';
        } else {
            btn.classList.remove('active');
            btn.style.background = 'white';
            btn.style.color = color;
        }
    });
    
    // Filter rows
    rows.forEach(function(row) {
        const rowStatus = row.getAttribute('data-status');
        if (status === 'all' || rowStatus === status) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

// Close modal with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeArchiveModal();
    }
});

</script>

<?php $this->call->view('admin_footer'); ?>
