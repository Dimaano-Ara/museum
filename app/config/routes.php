<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');
/**
 * ------------------------------------------------------------------
 * LavaLust - an opensource lightweight PHP MVC Framework
 * ------------------------------------------------------------------
 *
 * MIT License
 *
 * Copyright (c) 2020 Ronald M. Marasigan
 *
 * Permission is hereby granted, free of charge, to any person obtaining a copy
 * of this software and associated documentation files (the "Software"), to deal
 * in the Software without restriction, including without limitation the rights
 * to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
 * copies of the Software, and to permit persons to whom the Software is
 * furnished to do so, subject to the following conditions:
 *
 * The above copyright notice and this permission notice shall be included in
 * all copies or substantial portions of the Software.
 *
 * THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
 * IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
 * FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
 * AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
 * LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
 * OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN
 * THE SOFTWARE.
 *
 * @package LavaLust
 * @author Ronald M. Marasigan <ronald.marasigan@yahoo.com>
 * @since Version 1
 * @link https://github.com/ronmarasigan/LavaLust
 * @license https://opensource.org/licenses/MIT MIT License
 */

/*
| -------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------
| Here is where you can register web routes for your application.
|
|
*/

// Visitor Routes
$router->get('/', 'Home::index');
$router->get('/artifacts', 'Home::artifacts');
$router->get('/artifact/{id}', 'Home::artifact')->where('id', '[0-9]+');
$router->get('/about', 'Home::about');
$router->get('/contact', 'Home::contact');
$router->post('/contact', 'Home::contact');
$router->get('/scan', 'Home::scan');
// Group reservation (schools / organizations)
// Group Reservation Authentication (Separate from main auth)
$router->get('/group-reservation/login', 'GroupReservation::login');
$router->post('/group-reservation/login', 'GroupReservation::login');
$router->get('/group-reservation/signup', 'GroupReservation::signup');
$router->post('/group-reservation/signup', 'GroupReservation::signup');
$router->get('/group-reservation/logout', 'GroupReservation::logout');

// Group Reservation Pages (Requires group auth)
$router->get('/group-reservation', 'GroupReservation::index');
$router->post('/group-reservation', 'GroupReservation::submit');
$router->get('/group-reservation/check-availability', 'GroupReservation::check_availability');

// User Panel - Reservation Management (Requires authentication)
$router->get('/my-reservations', 'GroupReservation::my_reservations');
$router->get('/group-reservation/cancel/{id}', 'GroupReservation::cancel')->where('id', '[0-9]+');
$router->post('/group-reservation/cancel/{id}', 'GroupReservation::cancel')->where('id', '[0-9]+');

// QR token routes for public scans
$router->get('/qr/info/{token}', 'Home::qr_info');
$router->get('/qr/ar/{token}', 'Home::qr_ar');

// Authentication Routes
$router->get('/auth/login', 'Auth::login');
$router->post('/auth/login', 'Auth::login');
$router->get('/auth/signup', 'Auth::signup');
$router->post('/auth/signup', 'Auth::signup');
$router->get('/auth/logout', 'Auth::logout');

// Google OAuth Routes
$router->get('/auth/google', 'Auth::google');
$router->get('/auth/google/callback', 'Auth::google_callback');

// Password Reset Routes
$router->get('/auth/forgot-password', 'Auth::forgot_password');
$router->post('/auth/forgot-password', 'Auth::forgot_password');
$router->get('/auth/reset-password', 'Auth::reset_password');
$router->post('/auth/reset-password', 'Auth::reset_password');
$router->get('/auth/reset-password/{token}', 'Auth::reset_password');
$router->post('/auth/reset-password/{token}', 'Auth::reset_password');

// Admin Routes (Protected)
$router->get('/admin', 'Admin::index');
$router->get('/admin/dashboard', 'Admin::index');
$router->get('/admin/artifacts', 'Admin::artifacts');
$router->get('/admin/add-artifact', 'Admin::add_artifact');
$router->post('/admin/add-artifact', 'Admin::add_artifact');
$router->get('/admin/edit-artifact/{id}', 'Admin::edit_artifact')->where('id', '[0-9]+');
$router->post('/admin/edit-artifact/{id}', 'Admin::edit_artifact')->where('id', '[0-9]+');
$router->get('/admin/delete-artifact/{id}', 'Admin::delete_artifact')->where('id', '[0-9]+');
$router->get('/admin/remarks', 'Admin::remarks');
$router->get('/admin/add-remark', 'Admin::add_remark');
$router->get('/admin/add-remark/{id}', 'Admin::add_remark')->where('id', '[0-9]+');
$router->post('/admin/add-remark', 'Admin::add_remark');
// Edit/Delete remarks (CRUD)
$router->get('/admin/edit-remark/{id}', 'Admin::edit_remark')->where('id', '[0-9]+');
$router->post('/admin/edit-remark/{id}', 'Admin::edit_remark')->where('id', '[0-9]+');
$router->get('/admin/delete-remark/{id}', 'Admin::delete_remark')->where('id', '[0-9]+');
$router->post('/admin/update-remark-status/{id}', 'Admin::update_remark_status')->where('id', '[0-9]+');
$router->get('/admin/get-completed-remarks', 'Admin::get_completed_remarks');
$router->get('/admin/qr-codes', 'Admin::qr_codes');
// Admin: send email to reservation contact
$router->get('/admin/group-reservations/email/{id}', 'Admin::email_reservation')->where('id', '[0-9]+');
// Admin: group reservations
$router->get('/admin/group-reservations', 'Admin::group_reservations');
$router->get('/admin/get-archived-reservations', 'Admin::get_archived_reservations');
$router->post('/admin/reservations/approve/{id}', 'Admin::approve_reservation')->where('id', '[0-9]+');
$router->post('/admin/reservations/cancel/{id}', 'Admin::cancel_reservation')->where('id', '[0-9]+');
$router->post('/admin/reservations/no-show/{id}', 'Admin::no_show_reservation')->where('id', '[0-9]+');
$router->post('/admin/reservations/completed/{id}', 'Admin::complete_reservation')->where('id', '[0-9]+');
$router->post('/admin/reservations/mark-arrived/{id}', 'Admin::mark_arrived_reservation')->where('id', '[0-9]+');
$router->post('/admin/reservations/mark-not-arrived/{id}', 'Admin::mark_not_arrived_reservation')->where('id', '[0-9]+');
$router->get('/admin/reservations/view/{id}', 'Admin::view_reservation')->where('id', '[0-9]+');
$router->get('/admin/group-reservations/confirm/{id}', 'Admin::confirm_reservation')->where('id', '[0-9]+');
$router->get('/admin/approve_reservation/{id}', 'Admin::approve_reservation')->where('id', '[0-9]+');
$router->get('/admin/group-reservations/reject/{id}', 'Admin::reject_reservation')->where('id', '[0-9]+');
$router->get('/admin/reject_reservation/{id}', 'Admin::reject_reservation')->where('id', '[0-9]+');
$router->get('/admin/generate-qr/{id}', 'Admin::generate_qr')->where('id', '[0-9]+');
$router->get('/admin/regenerate-qr/{id}', 'Admin::regenerate_qr')->where('id', '[0-9]+');
// Admin utility to ensure/generate QR tokens for all artifacts
$router->get('/admin/generate-qr-all', 'Admin::generate_all_qr');
// Rebuild stored QR URLs from tokens (admin)
// Support both GET (show form) and POST (submit form) explicitly
$router->get('/admin/rebuild-qr-urls', 'Admin::rebuild_qr_urls');
$router->post('/admin/rebuild-qr-urls', 'Admin::rebuild_qr_urls');
// QR image generator/downloader for admin
$router->get('/admin/qr-image/{id}', 'Admin::qr_image')->where('id', '[0-9]+');
$router->get('/admin/reports', 'Admin::reports');

// Admin AJAX endpoints for reports (JSON/CSV)
$router->get('/admin/reports_json/{type}', 'Admin::reports_json');
$router->get('/admin/reports_csv/{type}', 'Admin::reports_csv');

// Admin API: artifact JSON for modal overlays
$router->get('/admin/api/artifact/{id}', 'Admin::artifact_json')->where('id', '[0-9]+');

// AR Experience Routes
$router->get('/ar', 'ArController::index');
// Allow direct artifact id in the AR route: /ar/1
$router->get('/ar/{id}', 'ArController::index')->where('id', '[0-9]+');

// Public API: artifact JSON for AR page (no admin auth)
$router->get('/api/artifact/{id}', 'ArController::artifact_json')->where('id', '[0-9]+');

// AI endpoint used by the AR page
$router->post('/ai', 'AiController::index');
