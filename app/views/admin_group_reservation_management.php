<?php $this->call->view('admin_header', $data); ?>

<!-- Page Title -->
<div style="background: white; padding: 2rem 2.5rem; margin-bottom: 2rem; border-left: 4px solid #f8d794;">
    <h1 style="font-family: 'Playfair Display', serif; font-size: 2rem; color: #284139; margin: 0 0 0.5rem 0;">Group Reservation Management</h1>
    <p style="color: #6c757d; margin: 0; font-size: 0.95rem;">Manage and approve group reservations, handle cancellations, and track visitor schedules</p>
</div>

<!-- Search and Filter Section -->
<div style="background: white; padding: 1.5rem 2rem; margin-bottom: 2rem;">
    <form id="filterForm" method="GET" action="" style="margin: 0;">
        <div style="display: grid; grid-template-columns: 1fr auto; gap: 1rem; align-items: center;">
            <input type="text" id="searchInput" name="q" value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>" 
                   placeholder="Search by organization name, contact person, or email..." 
                   style="width: 100%; padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 8px; font-size: 0.95rem; transition: border-color 0.3s ease; font-family: 'Outfit', sans-serif;">
            
            <select id="statusFilter" name="status" style="padding: 0.875rem 1.25rem; border: 2px solid #e9ecef; border-radius: 8px; font-size: 0.95rem; min-width: 180px; font-family: 'Outfit', sans-serif; cursor: pointer; transition: border-color 0.3s ease;">
                <option value="">All Statuses</option>
                <option value="pending" <?php echo (isset($_GET['status']) && $_GET['status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                <option value="approved" <?php echo (isset($_GET['status']) && $_GET['status'] == 'approved') ? 'selected' : ''; ?>>Approved</option>
                <option value="cancelled_early" <?php echo (isset($_GET['status']) && $_GET['status'] == 'cancelled_early') ? 'selected' : ''; ?>>Cancelled Early</option>
                <option value="cancelled_late" <?php echo (isset($_GET['status']) && $_GET['status'] == 'cancelled_late') ? 'selected' : ''; ?>>Cancelled Late</option>
                <option value="no_show" <?php echo (isset($_GET['status']) && $_GET['status'] == 'no_show') ? 'selected' : ''; ?>>No Show</option>
                <option value="completed" <?php echo (isset($_GET['status']) && $_GET['status'] == 'completed') ? 'selected' : ''; ?>>Completed</option>
            </select>
        </div>
    </form>
</div>

<script>
(function(){
    const form = document.getElementById('filterForm');
    if (!form) return;
    
    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    let debounceTimer = null;

    if (searchInput) {
        searchInput.addEventListener('input', function(){
            if (debounceTimer) clearTimeout(debounceTimer);
            debounceTimer = setTimeout(function(){ form.submit(); }, 350);
        });
        
        searchInput.addEventListener('focus', function(){
            this.style.borderColor = '#284139';
        });
        searchInput.addEventListener('blur', function(){
            this.style.borderColor = '#e9ecef';
        });
    }

    if (statusFilter) {
        statusFilter.addEventListener('change', function(){ form.submit(); });
        
        statusFilter.addEventListener('focus', function(){
            this.style.borderColor = '#284139';
        });
        statusFilter.addEventListener('blur', function(){
            this.style.borderColor = '#e9ecef';
        });
    }
})();
</script>

<!-- Reservation Collection Section -->
<div style="background: white; padding: 2rem; margin-bottom: 2rem;">
    <h2 style="font-family: 'Playfair Display', serif; color: #284139; font-size: 1.5rem; margin: 0 0 1.5rem 0;">Reservation Collection</h2>
    
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #284139; color: #f8d794;">
                    <th style="padding: 1rem; text-align: left; font-weight: 600; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.05em;">ID</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 600; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.05em;">Organization</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 600; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.05em;">Contact Person</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 600; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.05em;">Visit Date</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 600; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.05em;">Time Slot</th>
                    <th style="padding: 1rem; text-align: center; font-weight: 600; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.05em;">Visitors</th>
                    <th style="padding: 1rem; text-align: center; font-weight: 600; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.05em;">Status</th>
                    <th style="padding: 1rem; text-align: center; font-weight: 600; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.05em;">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!empty($reservations)): ?>
                <?php foreach ($reservations as $reservation): ?>
                    <tr style="border-bottom: 1px solid #e9ecef;">
                        <td style="padding: 1.25rem 1rem; color: #6c757d;">
                            <?php echo htmlspecialchars($reservation['id']); ?>
                        </td>
                        <td style="padding: 1.25rem 1rem; color: #284139; font-weight: 500;">
                            <?php echo htmlspecialchars($reservation['organization_name']); ?>
                        </td>
                        <td style="padding: 1.25rem 1rem;">
                            <div style="font-weight: 600; color: #284139; margin-bottom: 0.25rem;">
                                <?php echo htmlspecialchars($reservation['contact_person']); ?>
                            </div>
                            <div style="font-size: 0.85rem; color: #6c757d;">
                                <?php echo htmlspecialchars($reservation['contact_email']); ?>
                            </div>
                        </td>
                        <td style="padding: 1.25rem 1rem; color: #284139;">
                            <?php echo date('M j, Y', strtotime($reservation['visit_date'])); ?>
                        </td>
                        <td style="padding: 1.25rem 1rem; color: #6c757d;">
                            <?php echo date('g:i A', strtotime($reservation['visit_time'])); ?>
                        </td>
                        <td style="padding: 1.25rem 1rem; text-align: center; color: #284139; font-weight: 600;">
                            <?php echo htmlspecialchars($reservation['visitors_count']); ?>
                        </td>
                        <td style="padding: 1.25rem 1rem; text-align: center;">
                            <?php 
                            $statusBadges = [
                                'pending' => ['class' => 'badge-pending', 'label' => 'PENDING'],
                                'approved' => ['class' => 'badge-success', 'label' => 'APPROVED'],
                                'cancelled_early' => ['class' => 'badge-secondary', 'label' => 'CANCELLED'],
                                'cancelled_late' => ['class' => 'badge-danger', 'label' => 'CANCELLED LATE'],
                                'no_show' => ['class' => 'badge-warning', 'label' => 'NO SHOW'],
                                'completed' => ['class' => 'badge-success', 'label' => 'COMPLETED']
                            ];
                            $status = $reservation['status'];
                            $badgeInfo = $statusBadges[$status] ?? ['class' => 'badge-pending', 'label' => strtoupper($status)];
                            ?>
                            <span class="badge <?php echo $badgeInfo['class']; ?>" style="font-size: 0.75rem; padding: 0.35rem 0.85rem; text-transform: uppercase; letter-spacing: 0.05em;">
                                <?php echo $badgeInfo['label']; ?>
                            </span>
                        </td>
                        <td style="padding: 1.25rem 1rem;">
                            <div style="display: flex; gap: 0.5rem; flex-wrap: wrap; justify-content: center;">
                                <button type="button" onclick="viewDetails(<?php echo $reservation['id']; ?>)"
                                       style="background: #284139; color: white; border: none; padding: 0.5rem 1rem; border-radius: 6px; cursor: pointer; font-size: 0.875rem; font-weight: 500; transition: all 0.2s ease;"
                                       onmouseover="this.style.opacity='0.85'" onmouseout="this.style.opacity='1'"
                                       title="View Details">
                                    View
                                </button>
                                
                                <?php if ($reservation['status'] == 'pending'): ?>
                                    <button type="button" onclick="approveReservation(<?php echo $reservation['id']; ?>)"
                                           style="background: #27ae60; color: white; border: none; padding: 0.5rem 1rem; border-radius: 6px; cursor: pointer; font-size: 0.875rem; font-weight: 500; transition: all 0.2s ease;"
                                           onmouseover="this.style.opacity='0.85'" onmouseout="this.style.opacity='1'"
                                           title="Approve Reservation">
                                        Approve
                                    </button>
                                    <button type="button" onclick="rejectReservation(<?php echo $reservation['id']; ?>)"
                                           style="background: #c0392b; color: white; border: none; padding: 0.5rem 1rem; border-radius: 6px; cursor: pointer; font-size: 0.875rem; font-weight: 500; transition: all 0.2s ease;"
                                           onmouseover="this.style.opacity='0.85'" onmouseout="this.style.opacity='1'"
                                           title="Reject Reservation">
                                        Reject
                                    </button>
                                <?php endif; ?>
                                
                                <?php if ($reservation['status'] == 'approved'): ?>
                                    <button type="button" onclick="markArrived(<?php echo $reservation['id']; ?>)"
                                           style="background: #27ae60; color: white; border: none; padding: 0.5rem 1rem; border-radius: 6px; cursor: pointer; font-size: 0.875rem; font-weight: 500; transition: all 0.2s ease;"
                                           onmouseover="this.style.opacity='0.85'" onmouseout="this.style.opacity='1'"
                                           title="Mark as Arrived">
                                        Arrived
                                    </button>
                                    <button type="button" onclick="markNotArrived(<?php echo $reservation['id']; ?>)"
                                           style="background: #e74c3c; color: white; border: none; padding: 0.5rem 1rem; border-radius: 6px; cursor: pointer; font-size: 0.875rem; font-weight: 500; transition: all 0.2s ease;"
                                           onmouseover="this.style.opacity='0.85'" onmouseout="this.style.opacity='1'"
                                           title="Mark as Not Arrived (30-day ban)">
                                        Not Arrived
                                    </button>
                                <?php endif; ?>
                                
                                <?php if (in_array($reservation['status'], ['pending', 'approved'])): ?>
                                    <button type="button" onclick="cancelReservation(<?php echo $reservation['id']; ?>)"
                                           style="background: #95a5a6; color: white; border: none; padding: 0.5rem 1rem; border-radius: 6px; cursor: pointer; font-size: 0.875rem; font-weight: 500; transition: all 0.2s ease;"
                                           onmouseover="this.style.opacity='0.85'" onmouseout="this.style.opacity='1'"
                                           title="Cancel Reservation">
                                        Cancel
                                    </button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" style="text-align: center; padding: 3rem 2rem; border-bottom: 1px solid #e9ecef;">
                        <div style="color: #6c757d;">No reservations found</div>
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- View Details Modal -->
<div id="viewModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 0, 0, 0.5); z-index: 10000; align-items: center; justify-content: center;">
    <div style="background: white; border-radius: 8px; max-width: 700px; width: 90%; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15); max-height: 90vh; overflow-y: auto;">
        <div style="padding: 1.5rem; border-bottom: 1px solid #e9ecef; display: flex; justify-content: space-between; align-items: center;">
            <h2 style="font-family: 'Playfair Display', serif; color: #284139; font-size: 1.5rem; margin: 0;">Reservation Details</h2>
            <button onclick="closeViewModal()" style="background: none; border: none; font-size: 1.75rem; color: #6c757d; cursor: pointer; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border-radius: 4px; transition: background 0.2s ease;" onmouseover="this.style.background='#f8f9fa'" onmouseout="this.style.background='none'">×</button>
        </div>
        <div id="viewModalContent" style="padding: 1.5rem;">
            <!-- Content populated by JavaScript -->
        </div>
    </div>
</div>

<!-- Cancel Modal -->
<div id="cancelModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 0, 0, 0.5); z-index: 10000; align-items: center; justify-content: center;">
    <div style="background: white; border-radius: 8px; max-width: 600px; width: 90%; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);">
        <div style="padding: 1.5rem; border-bottom: 1px solid #e9ecef; display: flex; justify-content: space-between; align-items: center;">
            <h2 style="font-family: 'Playfair Display', serif; color: #284139; font-size: 1.5rem; margin: 0;">Cancel Reservation</h2>
            <button onclick="closeCancelModal()" style="background: none; border: none; font-size: 1.75rem; color: #6c757d; cursor: pointer; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border-radius: 4px; transition: background 0.2s ease;" onmouseover="this.style.background='#f8f9fa'" onmouseout="this.style.background='none'">×</button>
        </div>
        <div style="padding: 1.5rem;">
            <form id="cancelForm">
                <input type="hidden" id="cancel_reservation_id" name="reservation_id">
                <div style="margin-bottom: 1.25rem;">
                    <label style="display: block; font-weight: 600; color: #284139; margin-bottom: 0.5rem; font-size: 0.95rem;">Cancellation Reason</label>
                    <textarea name="reason" required placeholder="Enter reason for cancellation..." 
                              style="width: 100%; padding: 0.75rem; border: 2px solid #e9ecef; border-radius: 8px; font-family: 'Outfit', sans-serif; min-height: 100px; resize: vertical;"></textarea>
                </div>
                <div style="margin-bottom: 1.25rem;">
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                        <input type="checkbox" name="emergency_override" value="1" style="cursor: pointer;">
                        <span style="font-size: 0.95rem;">Emergency Override (bypass late cancellation penalty)</span>
                    </label>
                </div>
            </form>
        </div>
        <div style="padding: 1.5rem; border-top: 1px solid #e9ecef; display: flex; gap: 0.75rem; justify-content: flex-end;">
            <button onclick="closeCancelModal()" style="background: #95a5a6; color: white; border: none; padding: 0.625rem 1.25rem; border-radius: 6px; cursor: pointer; font-size: 0.875rem; font-weight: 500; transition: all 0.2s ease;" onmouseover="this.style.opacity='0.85'" onmouseout="this.style.opacity='1'">
                Close
            </button>
            <button onclick="submitCancel()" style="background: #c0392b; color: white; border: none; padding: 0.625rem 1.25rem; border-radius: 6px; cursor: pointer; font-size: 0.875rem; font-weight: 500; transition: all 0.2s ease;" onmouseover="this.style.opacity='0.85'" onmouseout="this.style.opacity='1'">
                Cancel Reservation
            </button>
        </div>
    </div>
</div>

<script>
    // View Details Modal
    function viewDetails(id) {
        const reservationData = <?php echo json_encode($reservations ?? []); ?>;
        const reservation = reservationData.find(r => r.id == id);
        
        if (!reservation) {
            alert('Reservation not found');
            return;
        }
        
        const statusLabels = {
            'pending': 'Pending',
            'approved': 'Approved',
            'cancelled_early': 'Cancelled Early',
            'cancelled_late': 'Cancelled Late',
            'no_show': 'No Show',
            'completed': 'Completed'
        };
        
        const content = `
            <div style="display: grid; gap: 1.5rem;">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                    <div>
                        <div style="font-size: 0.75rem; color: #6c757d; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.5rem;">Reservation ID</div>
                        <div style="font-size: 1.15rem; font-weight: 600; color: #284139;">#${reservation.id}</div>
                    </div>
                    <div>
                        <div style="font-size: 0.75rem; color: #6c757d; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.5rem;">Status</div>
                        <div style="font-size: 1.15rem; font-weight: 600; color: #284139;">${statusLabels[reservation.status] || reservation.status}</div>
                    </div>
                </div>
                
                <div style="border-top: 1px solid #e9ecef; padding-top: 1.25rem;">
                    <div style="font-size: 0.75rem; color: #6c757d; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.75rem;">Organization</div>
                    <div style="font-size: 1.1rem; font-weight: 600; color: #284139;">${reservation.organization_name}</div>
                </div>
                
                <div style="border-top: 1px solid #e9ecef; padding-top: 1.25rem;">
                    <div style="font-size: 0.75rem; color: #6c757d; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.75rem;">Contact Person</div>
                    <div style="display: grid; gap: 0.5rem; font-size: 0.95rem; color: #495057;">
                        <div><strong style="color: #284139;">Name:</strong> ${reservation.contact_person}</div>
                        <div><strong style="color: #284139;">Email:</strong> <a href="mailto:${reservation.contact_email}" style="color: #284139; text-decoration: underline;">${reservation.contact_email}</a></div>
                        <div><strong style="color: #284139;">Phone:</strong> ${reservation.contact_phone || 'N/A'}</div>
                    </div>
                </div>
                
                <div style="border-top: 1px solid #e9ecef; padding-top: 1.25rem;">
                    <div style="font-size: 0.75rem; color: #6c757d; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.75rem;">Visit Details</div>
                    <div style="display: grid; gap: 0.5rem; font-size: 0.95rem; color: #495057;">
                        <div><strong style="color: #284139;">Date:</strong> ${new Date(reservation.visit_date).toLocaleDateString('en-US', {year: 'numeric', month: 'long', day: 'numeric'})}</div>
                        <div><strong style="color: #284139;">Time:</strong> ${reservation.visit_time}</div>
                        <div><strong style="color: #284139;">Number of Visitors:</strong> ${reservation.visitors_count} people</div>
                    </div>
                </div>
                
                ${reservation.note ? `
                <div style="border-top: 1px solid #e9ecef; padding-top: 1.25rem;">
                    <div style="font-size: 0.75rem; color: #6c757d; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.5rem;">Additional Notes</div>
                    <div style="padding: 0.875rem; background: #f8f9fa; border-radius: 6px; font-size: 0.95rem; color: #495057; line-height: 1.6;">${reservation.note}</div>
                </div>
                ` : ''}
            </div>
        `;
        
        document.getElementById('viewModalContent').innerHTML = content;
        document.getElementById('viewModal').style.display = 'flex';
    }
    
    function closeViewModal() {
        document.getElementById('viewModal').style.display = 'none';
    }

    // Approve Reservation
    function approveReservation(id) {
        if (!confirm('Are you sure you want to approve this reservation?')) return;
        
        fetch('<?php echo BASE_URL; ?>admin/group-reservations/approve/' + id, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Reservation approved successfully!');
                location.reload();
            } else {
                alert('Error: ' + (data.message || 'Failed to approve reservation'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while approving the reservation');
        });
    }
    
    // Reject Reservation
    function rejectReservation(id) {
        if (!confirm('Are you sure you want to reject this reservation?')) return;
        
        fetch('<?php echo BASE_URL; ?>admin/group-reservations/reject/' + id, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Reservation rejected successfully!');
                location.reload();
            } else {
                alert('Error: ' + (data.message || 'Failed to reject reservation'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while rejecting the reservation');
        });
    }

    // Cancel Reservation
    function cancelReservation(id) {
        document.getElementById('cancel_reservation_id').value = id;
        document.getElementById('cancelModal').style.display = 'flex';
    }

    function closeCancelModal() {
        document.getElementById('cancelModal').style.display = 'none';
    }

    function submitCancel() {
        const form = document.getElementById('cancelForm');
        const formData = new FormData(form);
        const id = document.getElementById('cancel_reservation_id').value;
        
        fetch('<?php echo BASE_URL; ?>admin/group-reservations/cancel/' + id, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Reservation cancelled successfully!');
                location.reload();
            } else {
                alert('Error: ' + (data.message || 'Failed to cancel reservation'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while cancelling the reservation');
        });
    }

    // Mark No Show
    function markNoShow(id) {
        if (!confirm('Mark this reservation as No Show?')) return;
        
        fetch('<?php echo BASE_URL; ?>admin/group-reservations/mark-no-show/' + id, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Marked as No Show');
                location.reload();
            } else {
                alert('Error: ' + (data.message || 'Failed to mark as no show'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred');
        });
    }

    // Mark Completed
    function markCompleted(id) {
        if (!confirm('Mark this reservation as Completed?')) return;
        
        fetch('<?php echo BASE_URL; ?>admin/group-reservations/mark-completed/' + id, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Marked as Completed');
                location.reload();
            } else {
                alert('Error: ' + (data.message || 'Failed to mark as completed'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred');
        });
    }

    // Mark Arrived
    function markArrived(id) {
        if (!confirm('Mark this group as ARRIVED and complete the reservation?')) return;
        
        fetch('<?php echo BASE_URL; ?>admin/group-reservations/mark-arrived/' + id, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Group marked as arrived and reservation completed!');
                location.reload();
            } else {
                alert('Error: ' + (data.message || 'Failed to mark as arrived'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred');
        });
    }

    // Mark Not Arrived - applies 30-day ban
    function markNotArrived(id) {
        if (!confirm('WARNING: Mark this group as NOT ARRIVED?\n\nThis will:\n- Apply a 30-DAY BAN to the user account\n- Prevent them from making any reservations during the ban period\n- Mark this reservation as No Show\n\nAre you sure you want to proceed?')) return;
        
        fetch('<?php echo BASE_URL; ?>admin/group-reservations/mark-not-arrived/' + id, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('User has been banned for 30 days and reservation marked as No Show.');
                location.reload();
            } else {
                alert('Error: ' + (data.message || 'Failed to apply penalty'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred');
        });
    }

    // Modal Event Listeners
    document.getElementById('viewModal').addEventListener('click', function(e) {
        if (e.target === this) closeViewModal();
    });

    document.getElementById('cancelModal').addEventListener('click', function(e) {
        if (e.target === this) closeCancelModal();
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            if (document.getElementById('viewModal').style.display === 'flex') {
                closeViewModal();
            }
            if (document.getElementById('cancelModal').style.display === 'flex') {
                closeCancelModal();
            }
        }
    });
</script>

<?php $this->call->view('admin_footer'); ?>
