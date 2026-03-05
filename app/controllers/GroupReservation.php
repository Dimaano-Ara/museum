<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

class GroupReservation extends Controller {

    public function __construct() {
        parent::__construct();
        $this->call->model('Group_reservation_model');
        $this->call->library('session');
    }

    /**
     * Check if group organizer is logged in
     */
    private function check_login() {
        if (!$this->session->userdata('group_user_logged_in')) {
            // Store intended URL to redirect back after login
            $this->session->set_userdata('redirect_after_login', $_SERVER['REQUEST_URI']);
            header('Location: ' . BASE_URL . 'group-reservation/login');
            exit();
        }
    }

    /**
     * Group reservation login page
     */
    public function login() {
        // If already logged in, redirect to reservations
        if ($this->session->userdata('group_user_logged_in')) {
            header('Location: ' . BASE_URL . 'my-reservations');
            exit();
        }

        $data = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if (empty($email) || empty($password)) {
                $data['error'] = 'Please enter both email and password.';
                $data['email'] = $email;
            } else {
                // Load User_model
                $this->call->model('User_model');
                
                // Find user by email with type 'group_organizer'
                $user = $this->User_model->get_by_email($email);

                if ($user && password_verify($password, $user['password'])) {
                    // Check if user is a group organizer
                    if (isset($user['user_type']) && $user['user_type'] === 'group_organizer') {
                        // Set session variables for group users
                        $this->session->set_userdata('group_user_logged_in', true);
                        $this->session->set_userdata('group_user_id', $user['id']);
                        $this->session->set_userdata('group_user_email', $user['email']);
                        $this->session->set_userdata('group_user_name', $user['full_name']);
                        $this->session->set_userdata('group_user_organization', $user['organization'] ?? '');

                        // Redirect to intended page or my-reservations
                        $redirect = $this->session->userdata('redirect_after_login') ?? BASE_URL . 'my-reservations';
                        $this->session->unset_userdata('redirect_after_login');
                        header('Location: ' . $redirect);
                        exit();
                    } else {
                        $data['error'] = 'This account is not registered for group reservations. Please sign up for a group organizer account.';
                        $data['email'] = $email;
                    }
                } else {
                    $data['error'] = 'Invalid email or password.';
                    $data['email'] = $email;
                }
            }
        }

        $this->call->view('group_reservation_login', $data);
    }

    /**
     * Group reservation signup page
     */
    public function signup() {
        // If already logged in, redirect to reservations
        if ($this->session->userdata('group_user_logged_in')) {
            header('Location: ' . BASE_URL . 'my-reservations');
            exit();
        }

        $data = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $first_name = trim($_POST['first_name'] ?? '');
            $last_name = trim($_POST['last_name'] ?? '');
            $full_name = $first_name . ' ' . $last_name;
            $organization = trim($_POST['organization'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';

            // Validation
            if (empty($first_name) || empty($last_name) || empty($organization) || empty($email) || empty($phone) || empty($password)) {
                $data['error'] = 'All fields are required.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $data['error'] = 'Invalid email address.';
            } elseif (strlen($password) < 8) {
                $data['error'] = 'Password must be at least 8 characters long.';
            } elseif ($password !== $confirm_password) {
                $data['error'] = 'Passwords do not match.';
            } else {
                // Load User_model
                $this->call->model('User_model');
                
                // Check if email already exists
                $existing_user = $this->User_model->get_by_email($email);
                
                if ($existing_user) {
                    $data['error'] = 'Email address already registered. Please login instead.';
                } else {
                    // Create new group organizer user
                    $user_data = [
                        'username' => explode('@', $email)[0], // Use email prefix as username
                        'full_name' => $full_name,
                        'email' => $email,
                        'password' => password_hash($password, PASSWORD_DEFAULT),
                        'organization' => $organization,
                        'phone' => $phone,
                        'user_type' => 'group_organizer',
                        'date_created' => date('Y-m-d H:i:s')
                    ];

                    $user_id = $this->User_model->create_user($user_data);

                    if ($user_id) {
                        // Auto-login after signup
                        $this->session->set_userdata('group_user_logged_in', true);
                        $this->session->set_userdata('group_user_id', $user_id);
                        $this->session->set_userdata('group_user_email', $email);
                        $this->session->set_userdata('group_user_name', $full_name);
                        $this->session->set_userdata('group_user_organization', $organization);

                        // Redirect to group reservation form
                        header('Location: ' . BASE_URL . 'group-reservation');
                        exit();
                    } else {
                        $data['error'] = 'Registration failed. Please try again.';
                    }
                }
            }

            // Preserve form data on error
            $data['first_name'] = $first_name;
            $data['last_name'] = $last_name;
            $data['organization'] = $organization;
            $data['email'] = $email;
            $data['phone'] = $phone;
        }

        $this->call->view('group_reservation_signup', $data);
    }

    /**
     * Logout group user
     */
    public function logout() {
        // Clear group user session
        $this->session->unset_userdata('group_user_logged_in');
        $this->session->unset_userdata('group_user_id');
        $this->session->unset_userdata('group_user_email');
        $this->session->unset_userdata('group_user_name');
        $this->session->unset_userdata('group_user_organization');

        // Redirect to login with message
        header('Location: ' . BASE_URL . 'group-reservation/login?success=You have been logged out successfully.');
        exit();
    }

    /**
     * Show reservation form with available time slots (requires login)
     */
    public function index() {
        // Require authentication
        $this->check_login();
        
        $data['page_title'] = 'Group Reservation - Calapan Heritage';
        $data['success'] = isset($_GET['success']) ? true : false;
        
        // Get user info
        $user_id = $this->session->userdata('group_user_id');
        $data['user_email'] = $this->session->userdata('group_user_email');
        $data['user_name'] = $this->session->userdata('group_user_name');
        
        // Check if user is banned
        $ban_until = $this->Group_reservation_model->is_user_banned($user_id);
        if ($ban_until) {
            $data['banned'] = true;
            $data['ban_until'] = $ban_until;
            $data['error'] = "Your account is currently banned from making reservations until " . 
                            date('F j, Y g:i A', strtotime($ban_until)) . 
                            ". This ban was applied due to a no-show on a previous reservation.";
        }
        
        // Get available time slots for display
        $data['time_slots'] = $this->get_time_slots();
        $data['cancellation_hours'] = $this->Group_reservation_model->get_setting('cancellation_hours_threshold', 48);
        $data['max_visitors'] = $this->Group_reservation_model->get_setting('max_visitors_per_group', 60);
        
        $this->call->view('group_reservation', $data);
    }

    /**
     * Get default time slots
     */
    private function get_time_slots() {
        return [
            '09:00' => '9:00 AM - 11:00 AM',
            '11:00' => '11:00 AM - 1:00 PM',
            '13:00' => '1:00 PM - 3:00 PM',
            '15:00' => '3:00 PM - 5:00 PM'
        ];
    }

    /**
     * Check available slots for a date (AJAX)
     */
    public function check_availability() {
        header('Content-Type: application/json');
        
        $date = $_GET['date'] ?? null;
        
        if (!$date) {
            echo json_encode(['error' => 'Date required']);
            exit();
        }
        
        $time_slots = array_keys($this->get_time_slots());
        $available = [];
        
        foreach ($time_slots as $slot) {
            $slot_time = $slot . ':00';
            
            // Debug: Log what we're checking
            error_log("Checking availability for date: $date, time: $slot_time");
            
            if ($this->Group_reservation_model->is_slot_available($date, $slot_time)) {
                $available[] = $slot;
                error_log("Slot $slot is AVAILABLE");
            } else {
                error_log("Slot $slot is BOOKED");
            }
        }
        
        echo json_encode([
            'available' => $available,
            'date' => $date,
            'debug' => true
        ]);
        exit();
    }

    /**
     * Handle form submission
     */
    public function submit() {

        // Get authenticated user ID
        $user_id = $this->session->userdata('group_user_id');
        if (!$user_id) {
            // Redirect to login if not authenticated
            redirect('group-reservation/login');
            return;
        }

        // Check if user is banned
        $ban_until = $this->Group_reservation_model->is_user_banned($user_id);
        if ($ban_until) {
            $ban_date = date('F j, Y g:i A', strtotime($ban_until));
            $data['page_title'] = 'Group Reservation - Calapan Heritage';
            $data['error'] = "Your account is currently banned from making reservations until {$ban_date}. This ban was applied due to a no-show on a previous reservation.";
            $data['banned'] = true;
            $data['ban_until'] = $ban_until;
            $data['time_slots'] = $this->get_time_slots();
            $data['cancellation_hours'] = $this->Group_reservation_model->get_setting('cancellation_hours_threshold', 48);
            $data['max_visitors'] = $this->Group_reservation_model->get_setting('max_visitors_per_group', 60);
            $this->call->view('group_reservation', $data);
            return;
        }

        // Collect and validate inputs
        $organization_name = trim($_POST['organization_name'] ?? '');
        $contact_person = trim($_POST['contact_person'] ?? '');
        $contact_email = trim($_POST['contact_email'] ?? '');
        $contact_phone = trim($_POST['contact_phone'] ?? '');
        $visitors_count = intval($_POST['visitors_count'] ?? 0);
        $visit_date = $_POST['visit_date'] ?? null;
        $visit_time = $_POST['visit_time'] ?? null;
        $note = trim($_POST['note'] ?? '');

        // Get settings
        $max_visitors = $this->Group_reservation_model->get_setting('max_visitors_per_group', 60);
        $advance_days = $this->Group_reservation_model->get_setting('advance_booking_days', 3);

        // Validate minimum advance booking
        $min_date = date('Y-m-d', strtotime("+{$advance_days} days"));
        if (empty($visit_date) || strtotime($visit_date) < strtotime($min_date)) {
            $data['page_title'] = 'Group Reservation - Calapan Heritage';
            $data['error'] = "Reservations must be made at least {$advance_days} days in advance.";
            $data['field_errors'] = ['visit_date' => "Please select a date at least {$advance_days} days from today."];
            $data['old'] = $this->collect_old_data($_POST);
            $data['time_slots'] = $this->get_time_slots();
            $data['cancellation_hours'] = $this->Group_reservation_model->get_setting('cancellation_hours_threshold', 48);
            $data['max_visitors'] = $max_visitors;
            $this->call->view('group_reservation', $data);
            return;
        }

        // Validate visitors count
        if ($visitors_count < 1 || $visitors_count > $max_visitors) {
            $data['page_title'] = 'Group Reservation - Calapan Heritage';
            $data['error'] = "Estimated number of visitors must be between 1 and {$max_visitors}.";
            $data['exceed'] = true;
            $data['field_errors'] = ['visitors_count' => "Estimated number of visitors must be between 1 and {$max_visitors}."];
            $data['old'] = $this->collect_old_data($_POST);
            $data['time_slots'] = $this->get_time_slots();
            $data['cancellation_hours'] = $this->Group_reservation_model->get_setting('cancellation_hours_threshold', 48);
            $data['max_visitors'] = $max_visitors;
            $this->call->view('group_reservation', $data);
            return;
        }

        // Validate time slot
        if (empty($visit_time)) {
            $data['page_title'] = 'Group Reservation - Calapan Heritage';
            $data['error'] = 'Please select a time slot.';
            $data['field_errors'] = ['visit_time' => 'Time slot is required.'];
            $data['old'] = $this->collect_old_data($_POST);
            $data['time_slots'] = $this->get_time_slots();
            $data['cancellation_hours'] = $this->Group_reservation_model->get_setting('cancellation_hours_threshold', 48);
            $data['max_visitors'] = $max_visitors;
            $this->call->view('group_reservation', $data);
            return;
        }

        // Format time to include seconds
        $visit_time_full = $visit_time . ':00';

        // Check if slot is available
        if (!$this->Group_reservation_model->is_slot_available($visit_date, $visit_time_full)) {
            $data['page_title'] = 'Group Reservation - Calapan Heritage';
            $data['error'] = 'Selected date and time slot are no longer available. Please choose another slot.';
            $data['field_errors'] = ['visit_time' => 'This time slot is already booked.'];
            $data['old'] = $this->collect_old_data($_POST);
            $data['time_slots'] = $this->get_time_slots();
            $data['cancellation_hours'] = $this->Group_reservation_model->get_setting('cancellation_hours_threshold', 48);
            $data['max_visitors'] = $max_visitors;
            $this->call->view('group_reservation', $data);
            return;
        }

        $payload = [
            'user_id' => $user_id,
            'organization_name' => $organization_name,
            'contact_person' => $contact_person,
            'contact_email' => $contact_email,
            'contact_phone' => $contact_phone,
            'visitors_count' => $visitors_count,
            'visit_date' => $visit_date,
            'visit_time' => $visit_time_full,
            'note' => $note
        ];

        $reservation_id = $this->Group_reservation_model->create($payload);

        if ($reservation_id) {
            // Send confirmation email (best-effort)
            if (!empty($contact_email)) {
                $this->send_notification_email($contact_email, $organization_name, $visitors_count, $visit_date, $visit_time);
            }

            header('Location: ' . BASE_URL . 'my-reservations?success=1');
            exit();
        } else {
            $data['page_title'] = 'Group Reservation - Calapan Heritage';
            $data['error'] = 'Unable to save reservation. Please try again.';
            $data['time_slots'] = $this->get_time_slots();
            $data['cancellation_hours'] = $this->Group_reservation_model->get_setting('cancellation_hours_threshold', 48);
            $data['max_visitors'] = $max_visitors;
            $this->call->view('group_reservation', $data);
        }
    }

    /**
     * Collect old form data for re-display
     */
    private function collect_old_data($post) {
        return [
            'organization_name' => $post['organization_name'] ?? '',
            'contact_person' => $post['contact_person'] ?? '',
            'contact_email' => $post['contact_email'] ?? '',
            'contact_phone' => $post['contact_phone'] ?? '',
            'visitors_count' => $post['visitors_count'] ?? '',
            'visit_date' => $post['visit_date'] ?? '',
            'visit_time' => $post['visit_time'] ?? '',
            'note' => $post['note'] ?? ''
        ];
    }

    /**
     * Send notification email to contact person after reservation created
     */
    private function send_notification_email($to_email, $organization_name, $visitors_count, $date, $time = null) {
        // Load email config
        $cfgFile = realpath(__DIR__ . '/../../') . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'email.php';
        $email_config = [];
        if (file_exists($cfgFile)) {
            $config = [];
            include $cfgFile;
            $email_config = isset($config) ? $config : [];
        }

        $cancellation_hours = $this->Group_reservation_model->get_setting('cancellation_hours_threshold', 48);

        $subject = 'Group Reservation Request Received - OrMin Heritage Museum';
        $message = '<html><body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">';
        $message .= '<div style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e0e0e0; border-radius: 8px;">';
        $message .= '<h2 style="color: #284139; border-bottom: 2px solid #284139; padding-bottom: 10px;">OrMin Heritage Museum</h2>';
        $message .= '<h3 style="color: #555;">Group Reservation Request</h3>';
        $message .= '<p>Dear ' . htmlspecialchars($organization_name) . ',</p>';
        $message .= '<p>Thank you for your interest in visiting OrMin Heritage Museum. We have received your group reservation request with the following details:</p>';
        $message .= '<div style="background: #f9f9f9; padding: 15px; border-left: 4px solid #284139; margin: 20px 0;">';
        $message .= '<ul style="list-style: none; padding: 0;">';
        $message .= '<li><strong>Organization:</strong> ' . htmlspecialchars($organization_name) . '</li>';
        $message .= '<li><strong>Estimated visitors:</strong> ' . intval($visitors_count) . '</li>';
        $message .= '<li><strong>Preferred date:</strong> ' . htmlspecialchars($date) . '</li>';
        if (!empty($time)) {
            $time_display = date('g:i A', strtotime($time));
            $message .= '<li><strong>Preferred time:</strong> ' . htmlspecialchars($time_display) . '</li>';
        }
        $message .= '<li><strong>Status:</strong> <span style="color: #e67e22;">Pending Approval</span></li>';
        $message .= '</ul>';
        $message .= '</div>';
        $message .= '<h4 style="color: #284139;">What Happens Next?</h4>';
        $message .= '<ol>';
        $message .= '<li>Our team will review your request within 24-48 hours</li>';
        $message .= '<li>You will receive a confirmation email once approved</li>';
        $message .= '<li>Your time slot will be reserved exclusively for your group</li>';
        $message .= '</ol>';
        $message .= '<h4 style="color: #284139;">Cancellation Policy</h4>';
        $message .= '<p>Please note our cancellation policy:</p>';
        $message .= '<ul>';
        $message .= '<li>Cancellations must be made at least <strong>' . $cancellation_hours . ' hours</strong> before your scheduled visit</li>';
        $message .= '<li>Late cancellations may incur penalties</li>';
        $message .= '<li>Emergency situations will be handled on a case-by-case basis</li>';
        $message .= '</ul>';
        $message .= '<p style="margin-top: 30px;">If you have any questions, please feel free to contact us.</p>';
        $message .= '<p style="color: #555;">Warm regards,<br/><strong>OrMin Heritage Museum Team</strong></p>';
        $message .= '</div>';
        $message .= '</body></html>';

        // Use centralized Email_sender library to attempt delivery
        $libPath = realpath(__DIR__ . '/../libraries/Email_sender.php');
        if ($libPath && file_exists($libPath)) {
            require_once $libPath;
            $libConfig = [];
            if (!empty($email_config) && is_array($email_config)) {
                $libConfig = $email_config;
            }
            $emailer = new Email_sender($libConfig);
            $res = $emailer->send($to_email, $subject, $message, $email_config['from_name'] ?? 'OrMin Heritage Museum', $email_config['from_email'] ?? 'no-reply@calapanheritage.ph');
        } else {
            // fallback: try PHP mail
            $headers = "MIME-Version: 1.0" . "\r\n";
            $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
            $from = (!empty($email_config['from_name']) ? $email_config['from_name'] : 'OrMin Heritage Museum') . ' <' . (!empty($email_config['from_email']) ? $email_config['from_email'] : 'no-reply@calapanheritage.ph') . '>';
            $headers .= "From: " . $from . "\r\n";
            @mail($to_email, $subject, $message, $headers);
        }
    }

    /**
     * User dashboard - My Reservations
     */
    public function my_reservations() {
        // Require authentication
        $this->check_login();
        
        $user_id = $this->session->userdata('group_user_id');
        $data['page_title'] = 'My Reservations - OrMin Heritage Museum';
        $data['success'] = isset($_GET['success']) ? true : false;
        $data['flash_success'] = $this->session->flashdata('success');
        $data['flash_error'] = $this->session->flashdata('error');
        
        // Get user's reservations
        $data['reservations'] = $this->Group_reservation_model->get_by_user($user_id);
        $data['cancellation_hours'] = $this->Group_reservation_model->get_setting('cancellation_hours_threshold', 48);
        
        $this->call->view('user_reservations', $data);
    }

    /**
     * User cancels their own reservation
     */
    public function cancel($id = null) {
        // Require authentication
        $this->check_login();
        
        if (!$id) {
            header('Location: ' . BASE_URL . 'my-reservations');
            exit();
        }
        
        $user_id = $this->session->userdata('group_user_id');
        $user_email = $this->session->userdata('group_user_email');
        
        // Get reservation and verify ownership
        $reservation = $this->Group_reservation_model->get_by_id($id);
        
        if (!$reservation || $reservation['user_id'] != $user_id) {
            $this->session->set_flashdata('error', 'Reservation not found or you do not have permission to cancel it.');
            header('Location: ' . BASE_URL . 'my-reservations');
            exit();
        }
        
        // Check if reservation can be cancelled
        if (!in_array($reservation['status'], ['pending', 'approved'])) {
            $this->session->set_flashdata('error', 'This reservation cannot be cancelled.');
            header('Location: ' . BASE_URL . 'my-reservations');
            exit();
        }
        
        // Handle POST request with reason
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $reason = trim($_POST['reason'] ?? 'Cancelled by user');
            
            $result = $this->Group_reservation_model->cancel($id, $user_email, $reason, false);
            
            if ($result['success']) {
                $message = $result['is_early'] 
                    ? 'Reservation cancelled successfully. The time slot has been released.'
                    : 'Reservation cancelled. Please note that a late cancellation penalty of ₱' . number_format($result['penalty'], 2) . ' applies.';
                    
                $this->session->set_flashdata('success', $message);
            } else {
                $this->session->set_flashdata('error', $result['message']);
            }
            
            header('Location: ' . BASE_URL . 'my-reservations');
            exit();
        }
        
        // Show cancellation confirmation form
        $data['page_title'] = 'Cancel Reservation - OrMin Heritage Museum';
        $data['reservation'] = $reservation;
        $data['cancellation_hours'] = $this->Group_reservation_model->get_setting('cancellation_hours_threshold', 48);
        
        // Calculate if it's early or late
        $visit_datetime = strtotime($reservation['visit_date'] . ' ' . $reservation['visit_time']);
        $hours_until_visit = ($visit_datetime - time()) / 3600;
        $threshold = $data['cancellation_hours'];
        
        $data['is_late'] = $hours_until_visit < $threshold;
        $data['hours_until_visit'] = round($hours_until_visit, 1);
        
        if ($data['is_late']) {
            $data['penalty'] = $this->Group_reservation_model->get_setting('late_cancellation_penalty', 500.00);
        }
        
        $this->call->view('user_cancel_reservation', $data);
    }

    /**
     * Debug endpoint to check reservations in database
     */
    public function debug_slots() {
        header('Content-Type: application/json');
        
        $date = $_GET['date'] ?? '2026-01-31';
        
        // Get all reservations for this date
        $sql = "SELECT id, organization_name, visit_date, visit_time, status, created_at 
                FROM group_reservations 
                WHERE visit_date = ? 
                ORDER BY visit_time";
        
        $stmt = $this->Group_reservation_model->db->raw($sql, [$date]);
        $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode([
            'date' => $date,
            'total_reservations' => count($reservations),
            'reservations' => $reservations
        ], JSON_PRETTY_PRINT);
        exit();
    }
}
?>
