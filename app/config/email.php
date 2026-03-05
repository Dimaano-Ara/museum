<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

/**
 * Email Configuration
 * Using Gmail SMTP for sending emails
 * 
 * SETUP INSTRUCTIONS:
 * 1. Go to your Google Account: https://myaccount.google.com/
 * 2. Enable 2-Step Verification
 * 3. Go to App Passwords: https://myaccount.google.com/apppasswords
 * 4. Generate an app password for "Mail"
 * 5. Copy the 16-character password and paste below
 */

$config['use_smtp'] = true; // Set to false to use PHP mail() instead
$config['smtp_host'] = 'smtp.gmail.com';
$config['smtp_port'] = 587;
$config['smtp_user'] = 'kevinsison612@gmail.com'; // Change to your Gmail address
$config['smtp_pass'] = 'lwdbfggbenrprwmh'; // Paste your Gmail App Password here (16 characters)
$config['smtp_crypto'] = 'tls';
$config['from_email'] = 'kevinsison612@gmail.com'; // Same as smtp_user
$config['from_name'] = 'Calapan Heritage';
$config['mailtype'] = 'html';
$config['charset'] = 'utf-8';
