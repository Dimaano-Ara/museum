<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

class Auth extends Controller {
    
    // Google OAuth credentials (you'll need to set these up)
    private $google_client_id = '74012216862-q77qhv9je6p8fgdeoq37dpj19sfq78rm.apps.googleusercontent.com';
    private $google_client_secret = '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';
    private $google_redirect_uri = '';
    
    public function __construct() {
        parent::__construct();
        $this->call->library('session');
        $this->call->model('User_model');
        $this->google_redirect_uri = str_replace(' ', '%20', BASE_URL . 'auth/google/callback');
    }
    
    /**
     * Login Page
     */
    public function login() {
        // Check if already logged in
        if ($this->session->userdata('admin_logged_in')) {
            header('Location: ' . BASE_URL . 'admin');
            exit();
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $this->io->post('email');
            $password = $this->io->post('password');
            $remember_me = isset($_POST['remember_me']) ? true : false;
            
            // Validate login
            $user = $this->User_model->login($email, $password);
            
            if ($user) {
                // Set session data
                $session_data = [
                    'user_id' => $user['id'],
                    'email' => $user['email'],
                    'username' => $user['username'],
                    'role' => $user['role'],
                    'admin_logged_in' => true
                ];
                $this->session->set_userdata($session_data);
                
                // Handle Remember Me
                if ($remember_me) {
                    $this->create_remember_cookie($user['id']);
                }
                
                header('Location: ' . BASE_URL . 'admin');
                exit();
            } else {
                $data['error'] = 'Invalid email or password';
            }
        }
        
        $data['page_title'] = 'Admin Login - Calapan Heritage';
        $this->call->view('login', $data);
    }
    
    /**
     * Signup Page
     */
    public function signup() {
        // Check if already logged in
        if ($this->session->userdata('admin_logged_in')) {
            header('Location: ' . BASE_URL . 'admin');
            exit();
        }
        
        // Initialize data array
        $data = [];
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $this->io->post('username');
            $email = $this->io->post('email');
            $password = $this->io->post('password');
            $confirm_password = $this->io->post('confirm_password');
            
            // Validate passwords match
            if ($password !== $confirm_password) {
                $data['error'] = 'Passwords do not match';
            } else {
                // Check if email already exists
                if ($this->User_model->email_exists($email)) {
                    $data['error'] = 'Email already registered';
                } else {
                    // Register user
                    $user_data = [
                        'username' => $username,
                        'email' => $email,
                        'password' => password_hash($password, PASSWORD_DEFAULT),
                        'role' => 'Admin'
                    ];
                    
                    if ($this->User_model->create_user($user_data)) {
                        $data['success'] = 'Account created successfully! Please login.';
                        header('Location: ' . BASE_URL . 'auth/login');
                        exit();
                    } else {
                        $data['error'] = 'Registration failed. Please try again.';
                    }
                }
            }
        }
        
        $data['page_title'] = 'Admin Signup - Calapan Heritage';
        $this->call->view('signup', $data);
    }
    
    /**
     * Google OAuth - Redirect to Google
     */
    public function google() {
        $auth_url = "https://accounts.google.com/o/oauth2/v2/auth?" . http_build_query([
            'client_id' => $this->google_client_id,
            'redirect_uri' => $this->google_redirect_uri,
            'response_type' => 'code',
            'scope' => 'email profile',
            'access_type' => 'online'
        ]);
        
        header('Location: ' . $auth_url);
        exit();
    }
    
    /**
     * Google OAuth Callback
     */
    public function google_callback() {
        if (isset($_GET['code'])) {
            $code = $_GET['code'];
            
            // Exchange code for access token
            $token_data = $this->get_google_token($code);
            
            if (isset($token_data['access_token'])) {
                // Get user info from Google
                $user_info = $this->get_google_user_info($token_data['access_token']);
                
                if ($user_info) {
                    // Check if user exists
                    $user = $this->User_model->get_by_email($user_info['email']);
                    
                    if (!$user) {
                        // Create new user
                        $user_data = [
                            'username' => $user_info['name'],
                            'email' => $user_info['email'],
                            'password' => password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT), // Random password
                            'role' => 'Admin',
                            'google_id' => $user_info['id']
                        ];
                        $this->User_model->create_user($user_data);
                        $user = $this->User_model->get_by_email($user_info['email']);
                    }
                    
                    // Set session
                    $session_data = [
                        'user_id' => $user['id'],
                        'email' => $user['email'],
                        'username' => $user['username'],
                        'role' => $user['role'],
                        'admin_logged_in' => true
                    ];
                    $this->session->set_userdata($session_data);
                    
                    header('Location: ' . BASE_URL . 'admin');
                    exit();
                }
            }
        }
        
        header('Location: ' . BASE_URL . 'auth/login?error=google_auth_failed');
        exit();
    }
    
    /**
     * Forgot Password Page
     */
    public function forgot_password() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $this->io->post('email');
            
            // Check if email exists
            $user = $this->User_model->get_by_email($email);
            
            if ($user) {
                // Generate 6-digit reset code
                $code = sprintf("%06d", mt_rand(100000, 999999));
                $expires = date('Y-m-d H:i:s', strtotime('+15 minutes'));
                
                // Save code to database
                $this->User_model->save_reset_token($user['id'], $code, $expires);
                
                // Send email with code
                $sent = $this->send_reset_code_email($email, $user['username'], $code);
                
                if ($sent) {
                    $data['success'] = 'A 6-digit reset code has been sent to your email address. Please check your inbox and enter the code below. Code expires in 15 minutes.';
                    $data['show_code_input'] = true;
                    $data['user_email'] = $email;
                } else {
                    $data['error'] = 'Failed to send email. Please contact administrator or try again later. (For testing: Code is ' . $code . ')';
                }
            } else {
                $data['error'] = 'Email address not found';
            }
        }
        
        $data['page_title'] = 'Forgot Password - Calapan Heritage';
        $this->call->view('forgot_password', $data);
    }
    
    /**
     * Send Reset Code Email
     */
    private function send_reset_code_email($to_email, $username, $code) {
        // Email config
        $email_config = [
            'use_smtp' => true,
            'smtp_host' => 'smtp.gmail.com',
            'smtp_port' => 587,
            'smtp_user' => 'kevinsison612@gmail.com',
            'smtp_pass' => 'lwdbfggbenrprwmh',
            'smtp_crypto' => 'tls',
            'from_email' => 'kevinsison612@gmail.com',
            'from_name' => 'Calapan Heritage'
        ];
        
        // Email subject
        $subject = 'Password Reset Code - Calapan Heritage';
        
        // Email message
        $message = '
        <!DOCTYPE html>
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #284139, #BB6830); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
                .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
                .code-box { background: white; border: 2px dashed #284139; padding: 20px; text-align: center; margin: 20px 0; border-radius: 8px; }
                .code { font-size: 32px; font-weight: bold; letter-spacing: 8px; color: #BB6830; }
                .footer { text-align: center; margin-top: 20px; color: #666; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h1>🏛️ Calapan Heritage</h1>
                    <p>Password Reset Request</p>
                </div>
                <div class="content">
                    <p>Hello <strong>' . htmlspecialchars($username) . '</strong>,</p>
                    
                    <p>We received a request to reset your password. Use the code below to reset your password:</p>
                    
                    <div class="code-box">
                        <div class="code">' . $code . '</div>
                    </div>
                    
                    <p><strong>Important:</strong></p>
                    <ul>
                        <li>This code expires in <strong>15 minutes</strong></li>
                        <li>Enter this code on the password reset page</li>
                        <li>If you didn\'t request this, please ignore this email</li>
                    </ul>
                    
                    <p>For security reasons, never share this code with anyone.</p>
                </div>
                <div class="footer">
                    <p>© ' . date('Y') . ' Calapan Heritage Museum Information System</p>
                    <p>This is an automated email. Please do not reply.</p>
                </div>
            </div>
        </body>
        </html>
        ';
        
        // Check if SMTP is configured
        if (isset($email_config['use_smtp']) && $email_config['use_smtp'] && !empty($email_config['smtp_pass'])) {
            // Use SMTP
            return $this->send_smtp_email($to_email, $subject, $message, $email_config);
        } else {
            // Fallback to PHP mail()
            $headers = "MIME-Version: 1.0" . "\r\n";
            $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
            $headers .= "From: " . $email_config['from_name'] . " <" . $email_config['from_email'] . ">" . "\r\n";
            
            return mail($to_email, $subject, $message, $headers);
        }
    }
    
    /**
     * Send Email via SMTP
     */
    private function send_smtp_email($to_email, $subject, $message, $config) {
        try {
            // Create socket connection with SSL/TLS context
            $context = stream_context_create([
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                ]
            ]);
            
            // Connect to SMTP server — suppress warnings when the host/port is unreachable
            $prevHandler = set_error_handler(function(){});
            $smtp = stream_socket_client(
                'tcp://' . $config['smtp_host'] . ':' . $config['smtp_port'],
                $errno,
                $errstr,
                30,
                STREAM_CLIENT_CONNECT,
                $context
            );
            restore_error_handler();
            
            if (!$smtp) {
                return false;
            }
            
            // Read welcome message
            $response = fgets($smtp, 515);
            
            // Send EHLO
            fputs($smtp, "EHLO " . $config['smtp_host'] . "\r\n");
            $response = '';
            while ($line = fgets($smtp, 515)) {
                $response .= $line;
                if (substr($line, 3, 1) == ' ') break;
            }
            
            // Start TLS
            fputs($smtp, "STARTTLS\r\n");
            $response = fgets($smtp, 515);
            
            // Enable crypto
            if (!stream_socket_enable_crypto($smtp, true, STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT)) {
                fclose($smtp);
                return false;
            }
            
            // Send EHLO again after TLS
            fputs($smtp, "EHLO " . $config['smtp_host'] . "\r\n");
            $response = '';
            while ($line = fgets($smtp, 515)) {
                $response .= $line;
                if (substr($line, 3, 1) == ' ') break;
            }
            
            // Authenticate
            fputs($smtp, "AUTH LOGIN\r\n");
            fgets($smtp, 515);
            
            fputs($smtp, base64_encode($config['smtp_user']) . "\r\n");
            fgets($smtp, 515);
            
            fputs($smtp, base64_encode($config['smtp_pass']) . "\r\n");
            $auth_response = fgets($smtp, 515);
            
            if (strpos($auth_response, '235') === false) {
                fclose($smtp);
                return false;
            }
            
            // Send email
            fputs($smtp, "MAIL FROM: <" . $config['from_email'] . ">\r\n");
            fgets($smtp, 515);
            
            fputs($smtp, "RCPT TO: <" . $to_email . ">\r\n");
            fgets($smtp, 515);
            
            fputs($smtp, "DATA\r\n");
            fgets($smtp, 515);
            
            $headers = "From: " . $config['from_name'] . " <" . $config['from_email'] . ">\r\n";
            $headers .= "To: <" . $to_email . ">\r\n";
            $headers .= "Subject: " . $subject . "\r\n";
            $headers .= "MIME-Version: 1.0\r\n";
            $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
            
            fputs($smtp, $headers . "\r\n" . $message . "\r\n.\r\n");
            fgets($smtp, 515);
            
            fputs($smtp, "QUIT\r\n");
            fclose($smtp);
            
            return true;
            
        } catch (Exception $e) {
            return false;
        }
    }
    
    /**
     * Verify Reset Code and Reset Password
     */
    public function verify_reset_code() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $this->io->post('email');
            $code = $this->io->post('code');
            
            // Get user
            $user = $this->User_model->get_by_email($email);
            
            if ($user) {
                // Verify code
                $valid = $this->User_model->verify_reset_token($code);
                
                if ($valid && $valid['id'] === $user['id']) {
                    // Code is valid, show password reset form
                    $data['verified'] = true;
                    $data['user_id'] = $user['id'];
                    $data['code'] = $code;
                } else {
                    $data['error'] = 'Invalid or expired code';
                }
            } else {
                $data['error'] = 'Invalid request';
            }
        }
        
        $data['page_title'] = 'Reset Password - Calapan Heritage';
        $this->call->view('verify_reset_code', $data);
    }
    
    /**
     * Reset Password Page
     */
    public function reset_password($code = null) {
        // If code provided in URL, verify it
        if ($code) {
            $user = $this->User_model->verify_reset_token($code);
            
            if (!$user) {
                header('Location: ' . BASE_URL . 'auth/login?error=invalid_code');
                exit();
            }
            
            $data['code'] = $code;
            $data['user_id'] = $user['id'];
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $code = $this->io->post('code');
            $password = $this->io->post('password');
            $confirm_password = $this->io->post('confirm_password');
            
            // Verify code again
            $user = $this->User_model->verify_reset_token($code);
            
            if (!$user) {
                $data['error'] = 'Invalid or expired code';
            } else if ($password !== $confirm_password) {
                $data['error'] = 'Passwords do not match';
                $data['code'] = $code;
                $data['user_id'] = $user['id'];
            } else if (strlen($password) < 8) {
                $data['error'] = 'Password must be at least 8 characters';
                $data['code'] = $code;
                $data['user_id'] = $user['id'];
            } else {
                // Update password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $this->User_model->update_password($user['id'], $hashed_password);
                
                // Delete reset code
                $this->User_model->delete_reset_token($user['id']);
                
                header('Location: ' . BASE_URL . 'auth/login?success=password_reset');
                exit();
            }
        }
        
        $data['page_title'] = 'Reset Password - Calapan Heritage';
        $this->call->view('reset_password', $data);
    }
    
    /**
     * Create Remember Me Cookie
     */
    private function create_remember_cookie($user_id) {
        $token = bin2hex(random_bytes(32));
        $expires = time() + (30 * 24 * 60 * 60); // 30 days
        
        // Save token to database
        $this->User_model->save_remember_token($user_id, $token, date('Y-m-d H:i:s', $expires));
        
        // Set cookie
        setcookie('remember_token', $token, $expires, '/', '', false, true); // HttpOnly flag
    }
    
    /**
     * Get Google Access Token
     */
    private function get_google_token($code) {
        $url = 'https://oauth2.googleapis.com/token';
        
        $data = [
            'code' => $code,
            'client_id' => $this->google_client_id,
            'client_secret' => $this->google_client_secret,
            'redirect_uri' => $this->google_redirect_uri,
            'grant_type' => 'authorization_code'
        ];
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        curl_close($ch);
        
        return json_decode($response, true);
    }
    
    /**
     * Get Google User Info
     */
    private function get_google_user_info($access_token) {
        $url = 'https://www.googleapis.com/oauth2/v2/userinfo';
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $access_token]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        curl_close($ch);
        
        return json_decode($response, true);
    }
    
    /**
     * Logout
     */
    public function logout() {
        // Delete remember me cookie
        if (isset($_COOKIE['remember_token'])) {
            setcookie('remember_token', '', time() - 3600, '/');
        }
        
        $this->session->sess_destroy();
        header('Location: ' . BASE_URL . 'auth/login');
        exit();
    }
}
?>
