<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

class Admin extends Controller {
    
    public function __construct() {
        parent::__construct();
        // Load session library
        $this->call->library('session');
        // Load form validation library
        $this->call->library('form_validation');
        // Load Artifact model for admin pages
        $this->call->model('Artifact_model');
        // Check if user is logged in
        $this->check_login();
    }
    
    /**
     * Check if user is logged in
     */
    private function check_login() {
        if (!$this->session->userdata('admin_logged_in')) {
            header('Location: ' . BASE_URL . 'auth/login');
            exit();
        }
    }
    
    /**
     * Admin Dashboard
     */
    public function index() {
        $data['page_title'] = 'Dashboard - OrMin Heritage Museum Admin';
        // Use Artifact_model to gather runtime statistics and recent artifacts
        $this->call->model('Artifact_model');
        $stats_raw = $this->Artifact_model->get_statistics();

        // Normalize stats keys expected by the view
        $data['stats'] = [];
        $data['stats']['total_artifacts'] = isset($stats_raw['total']) ? (int)$stats_raw['total'] : 0;
        $data['stats']['active_qr'] = isset($stats_raw['qr_active']) ? (int)$stats_raw['qr_active'] : 0;
        // pending remarks may live in daily_remarks table; fall back to model count
        $data['stats']['pending_remarks'] = $this->Artifact_model->count_pending_remarks();

        // Recent artifacts
        $data['artifacts'] = $this->Artifact_model->get_recent_artifacts(6);
        // Top scanned artifacts today (top 3)
        $data['top_scanned_today'] = $this->Artifact_model->get_top_scanned_from_scan_records(1, 3);

        $this->call->view('dashboard', $data);
    }
    
    /**
     * Manage Artifacts - List all artifacts
     */
    public function artifacts() {
        $data['page_title'] = 'Manage Artifacts - OrMin Heritage Museum Admin';

        // Read filter inputs from GET
        $q = isset($_GET['q']) ? trim($_GET['q']) : null;
        $category = isset($_GET['category']) ? trim($_GET['category']) : null;
        $status = isset($_GET['status']) ? trim($_GET['status']) : null;

        // Fetch filtered artifacts from model
        $this->call->model('Artifact_model');
        $artifacts = $this->Artifact_model->get_filtered_artifacts($q, $category, $status);

        $data['artifacts'] = is_array($artifacts) ? $artifacts : [];
        // pass filter values back to view for form persistence
        $data['q'] = $q;
        $data['selected_category'] = $category;
        $data['selected_status'] = $status;
        // categories and statuses for dropdowns
        $data['categories'] = $this->Artifact_model->get_categories();
        $data['statuses'] = $this->Artifact_model->get_statuses();
        // Ensure common admin statuses appear in the dropdown even if not present in DB yet
        $data['statuses'] = array_values(array_unique(array_merge(['Pending','Draft'], (array)$data['statuses'])));

        $this->call->view('admin_artifacts', $data);
    }
    
    /**
     * Add New Artifact
     */
    public function add_artifact() {
        if ($this->form_validation->submitted()) {
            // Handle form submission: basic validation and insert
            $this->call->model('Artifact_model');

            $artifact = [];
            $artifact['code'] = isset($_POST['code']) ? trim($_POST['code']) : '';
            $artifact['name'] = isset($_POST['name']) ? trim($_POST['name']) : '';
            $artifact['category'] = isset($_POST['category']) ? trim($_POST['category']) : '';
            $artifact['period'] = isset($_POST['period']) ? trim($_POST['period']) : '';
            $artifact['material'] = isset($_POST['material']) ? trim($_POST['material']) : '';
            $artifact['origin'] = isset($_POST['origin']) ? trim($_POST['origin']) : '';
            // map form 'condition' to DB column 'condition_status'
            $artifact['condition_status'] = isset($_POST['condition']) ? trim($_POST['condition']) : '';
            // Normalize status to capitalized form to match DB conventions (e.g. 'Complete', 'Incomplete', 'Under Review')
            $rawStatus = isset($_POST['status']) ? trim($_POST['status']) : '';
            $artifact['status'] = $rawStatus !== '' ? ucfirst(strtolower($rawStatus)) : 'Draft';
            $artifact['qr_status'] = isset($_POST['qr_status']) ? trim($_POST['qr_status']) : 'Pending';
            $artifact['additional_message'] = isset($_POST['additional_message']) ? trim($_POST['additional_message']) : '';
            $artifact['description'] = isset($_POST['description']) ? trim($_POST['description']) : '';
            $artifact['historical_context'] = isset($_POST['historical_context']) ? trim($_POST['historical_context']) : '';
            $artifact['date_added'] = date('Y-m-d H:i:s');

            // Minimal required fields check
            if (empty($artifact['name']) || empty($artifact['category'])) {
                $data = ['page_title' => 'Add New Artifact - OrMin Heritage Museum Admin', 'error' => 'Name and category are required.'];
                $this->call->view('add_artifact', $data);
                return;
            }

            $insert_id = $this->Artifact_model->add_artifact($artifact);

            if ($insert_id) {
                // Handle optional 3D model upload (single file: model_file)
                try {
                    if (isset($_FILES['model_file']) && !empty($_FILES['model_file']['tmp_name'])) {
                        $f = $_FILES['model_file'];
                        if (is_uploaded_file($f['tmp_name'])) {
                            $ext = pathinfo($f['name'], PATHINFO_EXTENSION);
                            $allowed = ['glb','gltf','usdz','fbx','obj'];
                            $ext_l = strtolower($ext);
                            if (in_array($ext_l, $allowed)) {
                                $uploadRoot = realpath(__DIR__ . '/../../') . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'models';
                                if (!is_dir($uploadRoot)) @mkdir($uploadRoot, 0755, true);
                                $filename = 'artifact_' . intval($insert_id) . '_' . time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext_l;
                                $dest = $uploadRoot . DIRECTORY_SEPARATOR . $filename;
                                if (@move_uploaded_file($f['tmp_name'], $dest)) {
                                    // store relative web path
                                    $model_rel = 'assets/models/' . $filename;
                                    try { $this->Artifact_model->update_artifact($insert_id, ['model_file' => $model_rel]); } catch (\Throwable $_) {}
                                }
                            }
                        }
                    }
                } catch (\Throwable $_) {}

                header('Location: ' . BASE_URL . 'admin/artifacts');
                exit();
            } else {
                $data = ['page_title' => 'Add New Artifact - OrMin Heritage Museum Admin', 'error' => 'Failed to save artifact. Please try again.'];
                $this->call->view('add_artifact', $data);
                return;
            }
        }

        $data['page_title'] = 'Add New Artifact - OrMin Heritage Museum Admin';
        $this->call->view('add_artifact', $data);
    }
    
    /**
     * Edit Artifact
     */
    public function edit_artifact($id = 1) {
        // If form submitted, process update
        if ($this->form_validation->submitted()) {
            $this->call->model('Artifact_model');

            $artifact = [];
            $artifact['code'] = isset($_POST['code']) ? trim($_POST['code']) : null;
            $artifact['name'] = isset($_POST['name']) ? trim($_POST['name']) : '';
            $artifact['category'] = isset($_POST['category']) ? trim($_POST['category']) : '';
            $artifact['period'] = isset($_POST['period']) ? trim($_POST['period']) : null;
            $artifact['material'] = isset($_POST['material']) ? trim($_POST['material']) : null;
            $artifact['origin'] = isset($_POST['origin']) ? trim($_POST['origin']) : null;
            // map form 'condition' to DB column 'condition_status'
            $artifact['condition_status'] = isset($_POST['condition']) ? trim($_POST['condition']) : null;
            $rawStatus = isset($_POST['status']) ? trim($_POST['status']) : '';
            $artifact['status'] = $rawStatus !== '' ? ucfirst(strtolower($rawStatus)) : null;
            $artifact['qr_status'] = isset($_POST['qr_status']) ? trim($_POST['qr_status']) : null;
            $artifact['additional_message'] = isset($_POST['additional_message']) ? trim($_POST['additional_message']) : null;
            $artifact['description'] = isset($_POST['description']) ? trim($_POST['description']) : null;
            $artifact['historical_context'] = isset($_POST['historical_context']) ? trim($_POST['historical_context']) : null;

            // Basic validation
            if (empty($artifact['name']) || empty($artifact['category'])) {
                $data = ['page_title' => 'Edit Artifact - OrMin Heritage Museum Admin', 'artifact' => $this->Artifact_model->get_artifact_by_id($id), 'error' => 'Name and category are required.'];
                $this->call->view('edit_artifact', $data);
                return;
            }

            // Handle optional 3D model upload (replace existing model if provided)
            try {
                if (isset($_FILES['model_file']) && !empty($_FILES['model_file']['tmp_name'])) {
                    $f = $_FILES['model_file'];
                    if (is_uploaded_file($f['tmp_name'])) {
                        $ext = pathinfo($f['name'], PATHINFO_EXTENSION);
                        $allowed = ['glb','gltf','usdz','fbx','obj'];
                        $ext_l = strtolower($ext);
                        if (in_array($ext_l, $allowed)) {
                            $uploadRoot = realpath(__DIR__ . '/../../') . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'models';
                            if (!is_dir($uploadRoot)) @mkdir($uploadRoot, 0755, true);
                            $filename = 'artifact_' . intval($id) . '_' . time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext_l;
                            $dest = $uploadRoot . DIRECTORY_SEPARATOR . $filename;
                            if (@move_uploaded_file($f['tmp_name'], $dest)) {
                                // remove old model file if it exists locally
                                if (!empty($this->Artifact_model) && ($old = $this->Artifact_model->get_artifact_by_id($id))) {
                                    $oldPath = $old['model_file'] ?? null;
                                    if ($oldPath) {
                                        // try to remove local file if present
                                        $proj = realpath(__DIR__ . '/../../');
                                        $candidate = $proj . DIRECTORY_SEPARATOR . ltrim(str_replace('/', DIRECTORY_SEPARATOR, $oldPath), DIRECTORY_SEPARATOR);
                                        if (file_exists($candidate)) @unlink($candidate);
                                    }
                                }
                                $artifact['model_file'] = 'assets/models/' . $filename;
                            }
                        }
                    }
                }
            } catch (\Throwable $_) {}

            $updated = $this->Artifact_model->update_artifact($id, $artifact);

            // $updated will be an integer rowCount (0 if no changes made) or false on failure.
            // Treat 0 (no rows changed) as success so users don't see a false negative when submitting identical data.
            if ($updated !== false) {
                header('Location: ' . BASE_URL . 'admin/artifacts');
                exit();
            } else {
                $data = ['page_title' => 'Edit Artifact - OrMin Heritage Museum Admin', 'artifact' => $this->Artifact_model->get_artifact_by_id($id), 'error' => 'Failed to update artifact. Please try again.'];
                $this->call->view('edit_artifact', $data);
                return;
            }
        }

        // GET: load artifact from DB
        $data['page_title'] = 'Edit Artifact - OrMin Heritage Museum Admin';
        $data['artifact'] = $this->Artifact_model->get_artifact_by_id($id);
        if (! $data['artifact']) {
            // artifact not found, redirect back
            header('Location: ' . BASE_URL . 'admin/artifacts');
            exit();
        }

        $this->call->view('edit_artifact', $data);
    }
    
    /**
     * Delete Artifact
     */
    public function delete_artifact($id = null) {
        if (is_null($id) || ! is_numeric($id)) {
            header('Location: ' . BASE_URL . 'admin/artifacts');
            exit();
        }

        $this->call->model('Artifact_model');

        // Load artifact to find any associated images (so we can attempt to remove local files)
        $artifact = $this->Artifact_model->get_artifact_by_id($id);

        if ($artifact) {
            $images = [];
            if (isset($artifact['images']) && is_array($artifact['images'])) {
                foreach ($artifact['images'] as $img) {
                    if (is_array($img)) {
                        $images[] = isset($img['image_url']) ? $img['image_url'] : (isset($img['image']) ? $img['image'] : null);
                    } else {
                        $images[] = $img;
                    }
                }
            } elseif (! empty($artifact['image'])) {
                $images[] = $artifact['image'];
            }

            // Attempt to remove local files if any image URL points to a local path
            foreach ($images as $imgUrl) {
                if (empty($imgUrl)) continue;

                $localPath = null;

                // If image URL contains BASE_URL, convert to project path
                if (defined('BASE_URL') && strpos($imgUrl, BASE_URL) === 0) {
                    $relative = substr($imgUrl, strlen(BASE_URL));
                    $localPath = realpath(__DIR__ . '/../../') . DIRECTORY_SEPARATOR . ltrim($relative, '/\\');
                } elseif (strpos($imgUrl, 'assets/') === 0 || strpos($imgUrl, 'uploads/') === 0) {
                    $localPath = realpath(__DIR__ . '/../../') . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $imgUrl);
                } elseif (file_exists($imgUrl)) {
                    // absolute file path
                    $localPath = $imgUrl;
                }

                if ($localPath && file_exists($localPath)) {
                    @unlink($localPath);
                }
            }
        }

        // Delete artifact (artifact_images rows will be removed by FK ON DELETE CASCADE if configured)
        $this->Artifact_model->delete_artifact($id);

        header('Location: ' . BASE_URL . 'admin/artifacts');
        exit();
    }
    
    /**
     * Manage Remarks
     */
    public function remarks() {
        $data['page_title'] = 'Daily Remarks - OrMin Heritage Museum Admin';
        // Load real remarks from DB with optional filters
        $this->call->model('Artifact_model');
        $q = isset($_GET['q']) ? trim($_GET['q']) : null;
        $filter_date = isset($_GET['date']) ? trim($_GET['date']) : null;
        $filter_author = isset($_GET['author']) ? trim($_GET['author']) : null;
        $filter_status = isset($_GET['status']) ? trim($_GET['status']) : null;

        $rows = $this->Artifact_model->get_daily_remarks(null, $q, $filter_date, $filter_author, $filter_status);
        // Normalize date and author keys for view
        $data['remarks'] = [];
        // Pass current filter values to view
        $data['filter_q'] = $q;
        $data['filter_date'] = $filter_date;
        $data['filter_author'] = $filter_author;
        $data['filter_status'] = $filter_status;
        // load authors for dropdown: prefer registered users list
        $this->call->model('User_model');
        $data['remark_authors'] = $this->User_model->get_all_usernames();
        foreach ($rows as $r) {
            // Compute auto-summary on the fly for display (do not store in DB)
            $artifact_name = isset($r['artifact_name']) ? $r['artifact_name'] : 'Artifact';
            $checked_by = isset($r['checked_by']) ? $r['checked_by'] : '';
            $remark_date_raw = isset($r['remark_date']) ? $r['remark_date'] : null;
            $remark_date = $remark_date_raw ? date('F j, Y', strtotime($remark_date_raw)) : '';

            $parts = [];
            if (!empty($checked_by) && !empty($artifact_name) && stripos($artifact_name, 'choose') === false) {
                $parts[] = sprintf('%s inspected "%s" on %s.', $checked_by, $artifact_name, $remark_date);
            }

            $didClean = isset($r['cleaned']) && ($r['cleaned'] == 1 || $r['cleaned'] === '1');
            $didMove = isset($r['moved_to']) && trim($r['moved_to']) !== '';
            if ($didClean && $didMove) {
                $parts[] = 'The artifact was cleaned and subsequently relocated to ' . trim($r['moved_to']) . '.';
            } elseif ($didClean) {
                $parts[] = 'The artifact was cleaned during the inspection.';
            } elseif ($didMove) {
                $parts[] = 'The artifact was relocated to ' . trim($r['moved_to']) . '.';
            }

            $didDamage = isset($r['damaged']) && ($r['damaged'] == 1 || $r['damaged'] === '1');
            if ($didDamage) {
                $parts[] = 'Damage was observed; a photograph has been attached for documentation.';
            } else {
                $parts[] = 'No visible damage was observed during the inspection.';
            }

            $auto_summary = implode("\n", array_filter($parts));

            $data['remarks'][] = [
                'id' => isset($r['id']) ? $r['id'] : null,
                'artifact_name' => $artifact_name,
                'remark' => isset($r['remarks']) ? $r['remarks'] : '',
                'auto_summary' => $auto_summary,
                'damage_photo' => isset($r['damage_photo']) ? $r['damage_photo'] : null,
                'date' => $remark_date,
                'author' => isset($r['checked_by']) ? $r['checked_by'] : '',
                'status' => isset($r['status']) ? $r['status'] : 'Pending'
            ];
        }

        // Flash messages
        $data['flash_success'] = $this->session->flashdata('success');
        $data['flash_error'] = $this->session->flashdata('error');

        $this->call->view('admin_remarks', $data);
    }

    /**
     * Delete a daily remark
     */
    public function delete_remark($id = null) {
        if (is_null($id) || !is_numeric($id)) {
            $this->session->set_flashdata('error', 'Invalid remark id.');
            header('Location: ' . BASE_URL . 'admin/remarks');
            exit();
        }

        $this->call->model('Artifact_model');
        $row = $this->Artifact_model->get_daily_remark($id);
        if (! $row) {
            $this->session->set_flashdata('error', 'Remark not found.');
            header('Location: ' . BASE_URL . 'admin/remarks');
            exit();
        }

        // attempt to remove associated damage photo if local
        if (!empty($row['damage_photo'])) {
            $localPath = null;
            if (defined('BASE_URL') && strpos($row['damage_photo'], BASE_URL) === 0) {
                $relative = substr($row['damage_photo'], strlen(BASE_URL));
                $localPath = realpath(__DIR__ . '/../../') . DIRECTORY_SEPARATOR . ltrim($relative, '/\\');
            } elseif (strpos($row['damage_photo'], 'uploads/') === 0) {
                $localPath = realpath(__DIR__ . '/../../') . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $row['damage_photo']);
            } elseif (file_exists($row['damage_photo'])) {
                $localPath = $row['damage_photo'];
            }
            if ($localPath && file_exists($localPath)) {
                @unlink($localPath);
            }
        }

        $this->Artifact_model->delete_daily_remark($id);
        $this->session->set_flashdata('success', 'Remark deleted successfully.');
        header('Location: ' . BASE_URL . 'admin/remarks');
        exit();
    }

    /**
     * Update remark status (Complete/Pending)
     */
    public function update_remark_status($id = null) {
        header('Content-Type: application/json');
        
        if (is_null($id) || !is_numeric($id)) {
            echo json_encode(['success' => false, 'message' => 'Invalid remark ID']);
            exit();
        }

        $this->call->model('Artifact_model');
        
        // Get JSON body
        $input = json_decode(file_get_contents('php://input'), true);
        $status = isset($input['status']) ? $input['status'] : null;
        
        if (!in_array($status, ['Pending', 'Completed'])) {
            echo json_encode(['success' => false, 'message' => 'Invalid status value']);
            exit();
        }
        
        $result = $this->Artifact_model->update_remark_status($id, $status);
        
        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Status updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update status']);
        }
        exit();
    }

    /**
     * Get completed remarks for archive modal
     */
    public function get_completed_remarks() {
        header('Content-Type: application/json');
        
        $this->call->model('Artifact_model');
        
        // Get completed remarks
        $remarks = $this->Artifact_model->get_daily_remarks('Completed');
        
        if (!$remarks) {
            $remarks = [];
        }
        
        echo json_encode(['success' => true, 'remarks' => $remarks]);
        exit();
    }

    /**
     * Edit a daily remark
     */
    public function edit_remark($id = null) {
        $this->call->model('Artifact_model');

        if (is_null($id) || !is_numeric($id)) {
            header('Location: ' . BASE_URL . 'admin/remarks');
            exit();
        }

        $remark = $this->Artifact_model->get_daily_remark($id);
        if (! $remark) {
            $this->session->set_flashdata('error', 'Remark not found.');
            header('Location: ' . BASE_URL . 'admin/remarks');
            exit();
        }

        if ($this->form_validation->submitted()) {
            $remark_text = isset($_POST['remark']) ? trim($_POST['remark']) : '';
            $remark_date = isset($_POST['date']) ? $_POST['date'] : $remark['remark_date'];
            $checked_by = isset($_POST['author']) ? trim($_POST['author']) : $remark['checked_by'];

            // checkboxes
            $cleaned = isset($_POST['cleaned']) ? 1 : 0;
            $moved_to = isset($_POST['moved_to']) && trim($_POST['moved_to']) !== '' ? trim($_POST['moved_to']) : null;
            $damaged = isset($_POST['damaged']) ? 1 : 0;

            // handle new damage photo
            $damage_photo_path = $remark['damage_photo'] ?? null;
            if ($damaged && isset($_FILES['damage_photo']) && !empty($_FILES['damage_photo']['tmp_name'])) {
                $uploadRoot = realpath(__DIR__ . '/../../') . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'damage_photos';
                if (!is_dir($uploadRoot)) {
                    @mkdir($uploadRoot, 0755, true);
                }
                $f = $_FILES['damage_photo'];
                if (is_uploaded_file($f['tmp_name'])) {
                    $ext = pathinfo($f['name'], PATHINFO_EXTENSION);
                    $filename = 'damage_' . time() . '_' . bin2hex(random_bytes(6)) . ($ext ? '.' . $ext : '.jpg');
                    $dest = $uploadRoot . DIRECTORY_SEPARATOR . $filename;
                    if (@move_uploaded_file($f['tmp_name'], $dest)) {
                        // remove old photo if any
                        if (!empty($damage_photo_path)) {
                            $localOld = realpath(__DIR__ . '/../../') . DIRECTORY_SEPARATOR . ltrim($damage_photo_path, '/\\');
                            if (file_exists($localOld)) @unlink($localOld);
                        }
                        $damage_photo_path = 'uploads/damage_photos/' . $filename;
                    }
                }
            }

            $update = [
                'remark_date' => $remark_date,
                'remarks' => $remark_text,
                'checked_by' => $checked_by,
                'status' => isset($_POST['status']) ? trim($_POST['status']) : 'Pending',
                'cleaned' => $cleaned,
                'moved_to' => $moved_to,
                'damaged' => $damaged,
                'damage_photo' => $damage_photo_path
            ];

            $res = $this->Artifact_model->update_daily_remark($id, $update);
            if ($res !== false) {
                $this->session->set_flashdata('success', 'Remark updated successfully.');
                header('Location: ' . BASE_URL . 'admin/remarks');
                exit();
            } else {
                $this->session->set_flashdata('error', 'Failed to update remark.');
                header('Location: ' . BASE_URL . 'admin/edit-remark/' . $id);
                exit();
            }
        }

        // GET: show edit form
        $data['page_title'] = 'Edit Remark - OrMin Heritage Museum Admin';
        $data['remark'] = $remark;
        $data['artifacts'] = $this->Artifact_model->get_artifact_list();
        $this->call->view('edit_remark', $data);
    }
    
    /**
     * Add Remark to Artifact
     */
    public function add_remark($artifact_id = null) {
        $this->call->model('Artifact_model');

        if ($this->form_validation->submitted()) {
            // Basic server-side validation
            $artifact_id_post = isset($_POST['artifact_id']) ? intval($_POST['artifact_id']) : 0;
            $remark_text = isset($_POST['remark']) ? trim($_POST['remark']) : '';
            $remark_date = isset($_POST['date']) ? $_POST['date'] : date('Y-m-d');
            $checked_by = isset($_POST['author']) ? trim($_POST['author']) : ($this->session->userdata('admin_name') ?? 'Admin');

            if ($artifact_id_post <= 0 || empty($remark_text)) {
                $this->session->set_flashdata('error', 'Please select an artifact and enter a remark.');
                header('Location: ' . BASE_URL . 'admin/add-remark');
                exit();
            }

            // Checkboxes and extra fields
            $cleaned = isset($_POST['cleaned']) ? 1 : 0;
            $moved_to = isset($_POST['moved_to']) && trim($_POST['moved_to']) !== '' ? trim($_POST['moved_to']) : null;
            $damaged = isset($_POST['damaged']) ? 1 : 0;

            // Handle damage photo upload if present
            $damage_photo_path = null;
            if ($damaged && isset($_FILES['damage_photo']) && !empty($_FILES['damage_photo']['tmp_name'])) {
                $uploadRoot = realpath(__DIR__ . '/../../') . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'damage_photos';
                if (!is_dir($uploadRoot)) {
                    @mkdir($uploadRoot, 0755, true);
                }
                $f = $_FILES['damage_photo'];
                if (is_uploaded_file($f['tmp_name'])) {
                    $ext = pathinfo($f['name'], PATHINFO_EXTENSION);
                    $filename = 'damage_' . time() . '_' . bin2hex(random_bytes(6)) . ($ext ? '.' . $ext : '.jpg');
                    $dest = $uploadRoot . DIRECTORY_SEPARATOR . $filename;
                    if (@move_uploaded_file($f['tmp_name'], $dest)) {
                        // store relative path for serving
                        $damage_photo_path = 'uploads/damage_photos/' . $filename;
                    }
                }
            }

            // Generate auto-summary (2-3 sentences)
            $artifact = $this->Artifact_model->get_artifact_by_id($artifact_id_post);
            $artifact_name = $artifact ? ($artifact['name'] ?? 'Artifact') : 'Artifact';
            $summaryParts = [];
            $summaryParts[] = sprintf('%s checked "%s" on %s.', $checked_by, $artifact_name, date('F j, Y', strtotime($remark_date)));
            $actions = [];
            if ($cleaned) $actions[] = 'cleaned';
            if ($moved_to) $actions[] = 'moved to ' . $moved_to;
            if (!empty($actions)) {
                $summaryParts[] = 'The artifact was ' . implode(' and ', $actions) . '.';
            }
            if ($damaged) {
                $summaryParts[] = 'Damage detected; photo attached for reference.';
            } else {
                $summaryParts[] = 'No obvious damage observed during inspection.';
            }
            $auto_summary = implode(' ', array_slice($summaryParts, 0, 3));

            // Prepare DB row
            // Store only the user's remark in the `remarks` column; the auto-summary is generated for display only.
            $row = [
                'artifact_id' => $artifact_id_post,
                'remark_date' => $remark_date,
                'condition_check' => isset($_POST['condition_check']) ? trim($_POST['condition_check']) : 'Good',
                'remarks' => $remark_text,
                'maintenance_required' => $damaged ? 1 : 0,
                'checked_by' => $checked_by,
                'status' => isset($_POST['status']) ? trim($_POST['status']) : 'Pending',
                'cleaned' => $cleaned,
                'moved_to' => $moved_to,
                'damaged' => $damaged,
                'damage_photo' => $damage_photo_path
            ];

            $insert_id = $this->Artifact_model->add_daily_remark($row);
            if ($insert_id) {
                $this->session->set_flashdata('success', 'Remark saved successfully.');
                header('Location: ' . BASE_URL . 'admin/remarks');
                exit();
            } else {
                $this->session->set_flashdata('error', 'Failed to save remark. Please try again.');
                header('Location: ' . BASE_URL . 'admin/add-remark');
                exit();
            }
        }

        // GET: show form with artifact list
        $data['page_title'] = 'Add Remark - OrMin Heritage Museum Admin';
        $data['artifact_id'] = $artifact_id;
        $this->call->model('Artifact_model');
        $data['artifacts'] = $this->Artifact_model->get_artifact_list();
        $data['flash_success'] = $this->session->flashdata('success');
        $data['flash_error'] = $this->session->flashdata('error');
        $this->call->view('add_remark', $data);
    }
    
    /**
     * QR Code Management
     */
    public function qr_codes() {
        $data['page_title'] = 'QR Code Management - OrMin Heritage Museum Admin';
        $this->call->model('Artifact_model');
        // Support optional search/filter via GET ?q=... to match Manage Artifacts
        $q = isset($_GET['q']) ? trim($_GET['q']) : null;
        if (!empty($q)) {
            // Use same filtered artifacts method as Manage Artifacts
            $rows = $this->Artifact_model->get_filtered_artifacts($q, null, null);
        } else {
            // Load all artifacts and ensure each has QR codes assigned
            $rows = $this->Artifact_model->get_all_artifacts();
        }
        $out = [];
        foreach ($rows as $r) {
            // ensure persistence of QR urls
            $artifact = $this->Artifact_model->ensure_qr_codes($r['id']);
            if (! $artifact) $artifact = $r;

            // determine status flags
            $artifact['qr_info_status'] = !empty($artifact['qr_code_info']) ? 'Active' : 'Inactive';
            $artifact['qr_nav_status'] = !empty($artifact['qr_code_ar']) ? 'Active' : 'Inactive';

            // last scan
            $last = $this->Artifact_model->get_last_scan_timestamp($artifact['id']);
            if ($last) {
                $t = strtotime($last);
                $diff = time() - $t;
                if ($diff < 60) $artifact['last_scan'] = intval($diff) . ' seconds ago';
                elseif ($diff < 3600) $artifact['last_scan'] = intval($diff/60) . ' minutes ago';
                elseif ($diff < 86400) $artifact['last_scan'] = intval($diff/3600) . ' hours ago';
                else $artifact['last_scan'] = date('M j, Y', $t);
            } else {
                $artifact['last_scan'] = 'Never';
            }

            $out[] = $artifact;
        }

        $data['artifacts'] = $out;
        $this->call->view('admin_qr_codes', $data);
    }

    /**
     * Manage Group Reservations
     */
    /**
     * Group Reservations Management - Enhanced
     */
    public function group_reservations() {
        $this->call->model('Group_reservation_model');
        
        // Get filter parameters
        $status = isset($_GET['status']) ? $_GET['status'] : null;
        $date_from = isset($_GET['date_from']) ? $_GET['date_from'] : null;
        $date_to = isset($_GET['date_to']) ? $_GET['date_to'] : null;
        
        // Get all reservations with optional status filter
        $rows = $this->Group_reservation_model->get_all(null, null, $status);
        
        // Apply date filters if provided
        if ($date_from || $date_to) {
            $rows = array_filter($rows, function($row) use ($date_from, $date_to) {
                $visit_date = $row['visit_date'];
                if ($date_from && $visit_date < $date_from) return false;
                if ($date_to && $visit_date > $date_to) return false;
                return true;
            });
        }
        
        // Filter to show only pending and approved if no status filter is applied
        if (empty($status)) {
            $rows = array_filter($rows, function($row) {
                return in_array($row['status'], ['pending', 'approved']);
            });
        }
        
        $data['page_title'] = 'Group Reservations - Admin';
        $data['reservations'] = is_array($rows) ? $rows : [];
        
        // Get statistics
        $data['stats'] = $this->Group_reservation_model->get_statistics();
        
        // Flash messages
        $data['flash_success'] = $this->session->flashdata('success');
        $data['flash_error'] = $this->session->flashdata('error');
        
        $this->call->view('admin_group_reservations', $data);
    }

    /**
     * Get archived reservations (all except pending and approved)
     */
    public function get_archived_reservations() {
        header('Content-Type: application/json');
        
        $this->call->model('Group_reservation_model');
        
        // Get all reservations
        $rows = $this->Group_reservation_model->get_all();
        
        // Filter for archived statuses (not pending or approved)
        $archived = array_filter($rows, function($row) {
            return !in_array($row['status'], ['pending', 'approved']);
        });
        
        // Re-index array
        $archived = array_values($archived);
        
        echo json_encode(['success' => true, 'reservations' => $archived]);
        exit();
    }

    /**
     * Approve reservation (replaces confirm_reservation)
     */
    public function approve_reservation($id = null) {
        if (is_null($id) || !is_numeric($id)) {
            $this->session->set_flashdata('error', 'Invalid reservation ID.');
            header('Location: ' . BASE_URL . 'admin/group-reservations');
            exit();
        }

        $this->call->model('Group_reservation_model');
        
        // Get admin username from session
        $admin_username = $this->session->userdata('admin_username') ?? 'admin';
        $admin_notes = isset($_POST['notes']) ? $_POST['notes'] : null;
        
        $result = $this->Group_reservation_model->approve($id, $admin_username, $admin_notes);
        
        if ($result) {
            // Send approval email
            $reservation = $this->Group_reservation_model->get_by_id($id);
            if ($reservation && !empty($reservation['contact_email'])) {
                $this->send_approval_email($reservation);
            }
            
            $this->session->set_flashdata('success', 'Reservation approved and notification sent.');
        } else {
            $this->session->set_flashdata('error', 'Failed to approve reservation. Time slot may already be taken.');
        }
        header('Location: ' . BASE_URL . 'admin/group-reservations');
        exit();
    }

    /**
     * Cancel reservation with reason
     */
    public function cancel_reservation($id = null) {
        header('Content-Type: application/json');
        
        if (is_null($id) || !is_numeric($id)) {
            echo json_encode(['success' => false, 'message' => 'Invalid reservation ID']);
            exit();
        }

        $this->call->model('Group_reservation_model');
        
        $admin_username = $this->session->userdata('admin_username') ?? 'admin';
        $reason = isset($_POST['reason']) ? $_POST['reason'] : 'Cancelled by administrator';
        $is_emergency = isset($_POST['emergency_override']) ? true : false;
        
        $result = $this->Group_reservation_model->cancel($id, $admin_username, $reason, $is_emergency);
        
        if ($result['success']) {
            // Send cancellation email
            $reservation = $this->Group_reservation_model->get_by_id($id);
            if ($reservation && !empty($reservation['contact_email'])) {
                $this->send_cancellation_email($reservation, $reason, $result);
            }
            
            echo json_encode([
                'success' => true, 
                'message' => 'Reservation cancelled',
                'is_early' => $result['is_early'],
                'penalty' => $result['penalty'] ?? 0
            ]);
        } else {
            echo json_encode($result);
        }
        exit();
    }

    /**
     * Mark reservation as no-show
     */
    public function no_show_reservation($id = null) {
        header('Content-Type: application/json');
        
        if (is_null($id) || !is_numeric($id)) {
            echo json_encode(['success' => false, 'message' => 'Invalid reservation ID']);
            exit();
        }

        $this->call->model('Group_reservation_model');
        
        $admin_username = $this->session->userdata('admin_username') ?? 'admin';
        $notes = isset($_POST['notes']) ? $_POST['notes'] : 'Group did not show up';
        
        $result = $this->Group_reservation_model->mark_no_show($id, $admin_username, $notes);
        
        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Marked as no-show']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update reservation']);
        }
        exit();
    }

    /**
     * Mark reservation as completed
     */
    public function complete_reservation($id = null) {
        header('Content-Type: application/json');
        
        if (is_null($id) || !is_numeric($id)) {
            echo json_encode(['success' => false, 'message' => 'Invalid reservation ID']);
            exit();
        }

        $this->call->model('Group_reservation_model');
        
        $admin_username = $this->session->userdata('admin_username') ?? 'admin';
        $notes = isset($_POST['notes']) ? $_POST['notes'] : 'Visit completed successfully';
        
        $result = $this->Group_reservation_model->mark_completed($id, $admin_username, $notes);
        
        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Marked as completed']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update reservation']);
        }
        exit();
    }

    /**
     * Mark group as arrived - completes the reservation
     */
    public function mark_arrived_reservation($id = null) {
        header('Content-Type: application/json');
        
        if (is_null($id) || !is_numeric($id)) {
            echo json_encode(['success' => false, 'message' => 'Invalid reservation ID']);
            exit();
        }

        $this->call->model('Group_reservation_model');
        
        // Get reservation to verify it's approved
        $reservation = $this->Group_reservation_model->get_by_id($id);
        if (!$reservation) {
            echo json_encode(['success' => false, 'message' => 'Reservation not found']);
            exit();
        }
        
        if ($reservation['status'] !== 'approved') {
            echo json_encode(['success' => false, 'message' => 'Only approved reservations can be marked as arrived']);
            exit();
        }
        
        $admin_username = $this->session->userdata('admin_username') ?? 'admin';
        $notes = 'Group arrived on time';
        
        // Mark as completed since they arrived
        $result = $this->Group_reservation_model->mark_completed($id, $admin_username, $notes);
        
        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Group marked as arrived and reservation completed']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update reservation']);
        }
        exit();
    }

    /**
     * Mark group as not arrived - applies 30-day ban penalty
     */
    public function mark_not_arrived_reservation($id = null) {
        // Start output buffering to catch any unexpected output
        ob_start();
        
        header('Content-Type: application/json');
        
        if (is_null($id) || !is_numeric($id)) {
            ob_clean();
            echo json_encode(['success' => false, 'message' => 'Invalid reservation ID']);
            exit();
        }

        try {
            $this->call->model('Group_reservation_model');
            
            // Get reservation
            $reservation = $this->Group_reservation_model->get_by_id($id);
            if (!$reservation) {
                ob_clean();
                echo json_encode(['success' => false, 'message' => 'Reservation not found']);
                exit();
            }
            
            if ($reservation['status'] !== 'approved') {
                ob_clean();
                echo json_encode(['success' => false, 'message' => 'Only approved reservations can be marked as not arrived']);
                exit();
            }
            
            // Get user_id from reservation
            $user_id = $reservation['user_id'];
            if (!$user_id) {
                ob_clean();
                echo json_encode(['success' => false, 'message' => 'User not found for this reservation']);
                exit();
            }
            
            $admin_username = $this->session->userdata('admin_username') ?? 'admin';
            
            // Calculate ban end date (30 days from now)
            $ban_until = date('Y-m-d H:i:s', strtotime('+30 days'));
            
            // Update user with ban directly via database
            $ban_result = $this->db->table('users')
                ->where('id', intval($user_id))
                ->update(['banned_until' => $ban_until]);
            
            // Mark reservation as no show - UPDATE DIRECTLY
            $notes = 'Group did not arrive - 30-day ban applied to user account';
            
            $update_data = [
                'status' => 'no_show',
                'admin_notes' => $notes,
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            $no_show_result = $this->db->table('group_reservations')
                ->where('id', intval($id))
                ->update($update_data);
            
            // Log the audit (suppress any errors from this)
            try {
                $this->Group_reservation_model->log_audit($id, 'penalty_applied', 
                    $reservation['status'], 'no_show', 
                    $admin_username, '30-day ban applied for not arriving');
            } catch (Exception $e) {
                // Continue even if logging fails
            }
            
            ob_clean();
            echo json_encode([
                'success' => true, 
                'message' => 'User banned for 30 days and reservation marked as no show',
                'ban_until' => $ban_until,
                'status_updated' => true
            ]);
            exit();
            
        } catch (Exception $e) {
            ob_clean();
            echo json_encode([
                'success' => false, 
                'message' => 'Error: ' . $e->getMessage()
            ]);
            exit();
        }
    }

    /**
     * View reservation details
     */
    public function view_reservation($id = null) {
        if (is_null($id) || !is_numeric($id)) {
            $this->session->set_flashdata('error', 'Invalid reservation ID');
            header('Location: ' . BASE_URL . 'admin/group-reservations');
            exit();
        }

        $this->call->model('Group_reservation_model');
        $reservation = $this->Group_reservation_model->get_by_id($id);
        
        if (!$reservation) {
            $this->session->set_flashdata('error', 'Reservation not found');
            header('Location: ' . BASE_URL . 'admin/group-reservations');
            exit();
        }
        
        $data['page_title'] = 'Reservation Details - Admin';
        $data['reservation'] = $reservation;
        $data['audit_log'] = $this->Group_reservation_model->get_audit_log($id);
        
        $this->call->view('admin_reservation_details', $data);
    }

    /**
     * Send approval email
     */
    private function send_approval_email($reservation) {
        $email_config = $this->load_email_config();
        
        $to_email = $reservation['contact_email'];
        $subject = 'Group Reservation Approved - OrMin Heritage Museum';
        
        $time_display = date('g:i A', strtotime($reservation['visit_time']));
        $date_display = date('F j, Y', strtotime($reservation['visit_date']));
        $cancellation_hours = $this->Group_reservation_model->get_setting('cancellation_hours_threshold', 48);
        
        $message = $this->build_email_template(
            'Reservation Approved!',
            '<p>Dear ' . htmlspecialchars($reservation['contact_person']) . ',</p>
            <p>Great news! Your group reservation has been <strong style="color: #27ae60;">approved</strong>.</p>
            <div style="background: #f9f9f9; padding: 20px; border-left: 4px solid #27ae60; margin: 20px 0;">
                <h3 style="margin-top: 0; color: #284139;">Reservation Details</h3>
                <ul style="list-style: none; padding: 0;">
                    <li><strong>Organization:</strong> ' . htmlspecialchars($reservation['organization_name']) . '</li>
                    <li><strong>Visit Date:</strong> ' . $date_display . '</li>
                    <li><strong>Time Slot:</strong> ' . $time_display . '</li>
                    <li><strong>Number of Visitors:</strong> ' . intval($reservation['visitors_count']) . '</li>
                    <li><strong>Reservation ID:</strong> #' . $reservation['id'] . '</li>
                </ul>
            </div>
            <h4 style="color: #284139;">Important Reminders:</h4>
            <ul>
                <li>Please arrive 10-15 minutes before your scheduled time</li>
                <li>If you need to cancel, please do so at least <strong>' . $cancellation_hours . ' hours</strong> in advance</li>
                <li>Late cancellations may incur penalties</li>
                <li>For any changes or questions, please contact us immediately</li>
            </ul>
            <p>We look forward to welcoming your group to OrMin Heritage Museum!</p>'
        );
        
        $this->send_email($to_email, $subject, $message, $email_config);
    }

    /**
     * Send rejection email
     */
    private function send_rejection_email($reservation) {
        $email_config = $this->load_email_config();
        
        $to_email = $reservation['contact_email'];
        $subject = 'Group Reservation Update - OrMin Heritage Museum';
        
        $time_display = date('g:i A', strtotime($reservation['visit_time']));
        $date_display = date('F j, Y', strtotime($reservation['visit_date']));
        
        $message = $this->build_email_template(
            'Reservation Update',
            '<p>Dear ' . htmlspecialchars($reservation['contact_person']) . ',</p>
            <p>We regret to inform you that your group reservation has been <strong style="color: #c0392b;">declined</strong>.</p>
            <div style="background: #fdecea; padding: 20px; border-left: 4px solid #c0392b; margin: 20px 0;">
                <h3 style="margin-top: 0; color: #284139;">Reservation Details</h3>
                <ul style="list-style: none; padding: 0;">
                    <li><strong>Organization:</strong> ' . htmlspecialchars($reservation['organization_name']) . '</li>
                    <li><strong>Requested Date:</strong> ' . $date_display . '</li>
                    <li><strong>Requested Time:</strong> ' . $time_display . '</li>
                    <li><strong>Number of Visitors:</strong> ' . intval($reservation['visitors_count']) . '</li>
                    <li><strong>Reservation ID:</strong> #' . $reservation['id'] . '</li>
                </ul>
            </div>
            <h4 style="color: #284139;">Next Steps:</h4>
            <ul>
                <li>This may be due to scheduling conflicts or capacity limitations on your requested date</li>
                <li>We encourage you to submit a new reservation request for an alternative date</li>
                <li>Please contact us if you would like assistance finding an available time slot</li>
                <li>We apologize for any inconvenience this may cause</li>
            </ul>
            <p>Thank you for your interest in OrMin Heritage Museum. We hope to welcome your group soon!</p>'
        );
        
        $this->send_email($to_email, $subject, $message, $email_config);
    }

    /**
     * Send cancellation email
     */
    private function send_cancellation_email($reservation, $reason, $cancel_info) {
        $email_config = $this->load_email_config();
        
        $to_email = $reservation['contact_email'];
        $subject = 'Group Reservation Cancelled - OrMin Heritage Museum';
        
        $penalty_msg = '';
        if (!$cancel_info['is_early'] && $cancel_info['penalty'] > 0) {
            $penalty_msg = '<div style="background: #fdecea; padding: 15px; border-left: 4px solid #c0392b; margin: 20px 0;">
                <strong>Late Cancellation Penalty:</strong> A penalty of ₱' . number_format($cancel_info['penalty'], 2) . ' applies as this cancellation was made within the restricted period.
            </div>';
        }
        
        $message = $this->build_email_template(
            'Reservation Cancelled',
            '<p>Dear ' . htmlspecialchars($reservation['contact_person']) . ',</p>
            <p>Your group reservation has been <strong>cancelled</strong>.</p>
            <div style="background: #f9f9f9; padding: 20px; border-left: 4px solid #95a5a6; margin: 20px 0;">
                <ul style="list-style: none; padding: 0;">
                    <li><strong>Reservation ID:</strong> #' . $reservation['id'] . '</li>
                    <li><strong>Reason:</strong> ' . htmlspecialchars($reason) . '</li>
                </ul>
            </div>
            ' . $penalty_msg . '
            <p>If you have any questions or wish to make a new reservation, please contact us.</p>'
        );
        
        $this->send_email($to_email, $subject, $message, $email_config);
    }

    /**
     * Build email template
     */
    private function build_email_template($title, $content) {
        return '<html><body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
            <div style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e0e0e0; border-radius: 8px;">
                <h2 style="color: #284139; border-bottom: 2px solid #284139; padding-bottom: 10px;">' . $title . '</h2>
                ' . $content . '
                <p style="margin-top: 30px; color: #555;">Warm regards,<br/><strong>OrMin Heritage Museum Team</strong></p>
                <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #e0e0e0; text-align: center; color: #95a5a6; font-size: 0.85rem;">
                    <p>OrMin Heritage Museum | Calapan City, Oriental Mindoro</p>
                </div>
            </div>
        </body></html>';
    }

    /**
     * Load email configuration
     */
    private function load_email_config() {
        $email_config = [];
        $emailConfigPath = realpath(__DIR__ . '/../config/email.php');
        if ($emailConfigPath && file_exists($emailConfigPath)) {
            include $emailConfigPath;
            if (isset($config) && is_array($config)) {
                $email_config = $config;
            }
        }
        return $email_config;
    }

    /**
     * Send email helper
     */
    private function send_email($to, $subject, $message, $config) {
        $libPath = realpath(__DIR__ . '/../libraries/Email_sender.php');
        if ($libPath && file_exists($libPath)) {
            require_once $libPath;
            $emailer = new Email_sender($config);
            return $emailer->send($to, $subject, $message, 
                                 $config['from_name'] ?? 'OrMin Heritage Museum', 
                                 $config['from_email'] ?? 'no-reply@calapanheritage.ph');
        }
        return false;
    }

    /**
     * Keep old methods for backwards compatibility
     */
    public function confirm_reservation($id = null) {
        // Redirect to approve_reservation
        return $this->approve_reservation($id);
    }

    /**
     * Reject reservation
     */
    public function reject_reservation($id = null) {
        if (is_null($id) || !is_numeric($id)) {
            $this->session->set_flashdata('error', 'Invalid reservation id.');
            header('Location: ' . BASE_URL . 'admin/group-reservations');
            exit();
        }

        $this->call->model('Group_reservation_model');
        $row = $this->Group_reservation_model->get_by_id($id);
        if (! $row) {
            $this->session->set_flashdata('error', 'Reservation not found.');
            header('Location: ' . BASE_URL . 'admin/group-reservations');
            exit();
        }

        $update = ['status' => 'rejected'];
        $res = $this->Group_reservation_model->update($id, $update);
        if ($res !== false) {
            // Send rejection email notification
            $this->send_rejection_email($row);
            $this->session->set_flashdata('success', 'Reservation rejected and notification sent.');
        } else {
            $this->session->set_flashdata('error', 'Failed to reject reservation.');
        }
        header('Location: ' . BASE_URL . 'admin/group-reservations');
        exit();
    }

    /**
     * Send an email to the reservation contact (admin action)
     */
    public function email_reservation($id = null) {
        if (is_null($id) || !is_numeric($id)) {
            $this->session->set_flashdata('error', 'Invalid reservation id.');
            header('Location: ' . BASE_URL . 'admin/group-reservations');
            exit();
        }

        $this->call->model('Group_reservation_model');
        $row = $this->Group_reservation_model->get_by_id($id);
        if (! $row) {
            $this->session->set_flashdata('error', 'Reservation not found.');
            header('Location: ' . BASE_URL . 'admin/group-reservations');
            exit();
        }

        if (empty($row['contact_email'])) {
            $this->session->set_flashdata('error', 'Reservation has no contact email.');
            header('Location: ' . BASE_URL . 'admin/group-reservations');
            exit();
        }

        // Load email configuration (if present)
        $email_config = [];
        $emailConfigPath = realpath(__DIR__ . '/../config/email.php');
        if ($emailConfigPath && file_exists($emailConfigPath)) {
            // include sets $config[] entries
            include $emailConfigPath;
            if (isset($config) && is_array($config)) {
                $email_config = $config;
            }
        }

        // Compose a formal, styled HTML message to contact reflecting reservation status
        $to_email = $row['contact_email'];
        $contact_name = !empty($row['contact_person']) ? $row['contact_person'] : $row['organization_name'];
        $safe = function($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); };

        $status = isset($row['status']) ? strtolower($row['status']) : 'pending';
        if ($status === 'confirmed') {
            $subject = 'OrMin Heritage Museum — Your group reservation has been confirmed';
            $intro = 'We are pleased to inform you that your group reservation has been <strong>confirmed</strong>.';
        } elseif ($status === 'rejected') {
            $subject = 'OrMin Heritage Museum — Update on your group reservation request';
            $intro = 'We regret to inform you that your group reservation request has been <strong>declined</strong>.';
        } else {
            $subject = 'OrMin Heritage Museum — Update regarding your group reservation request';
            $intro = 'This is an update regarding your group reservation request. Please find the current status and details below.';
        }

        $brandColor = '#284139';
        $brandColor = '#284139';
        $accent = '#BB6830';

        // More formal email template with reservation reference and professional closing
        $reservation_ref = isset($row['id']) ? 'GR-' . intval($row['id']) : 'N/A';

        $message = '<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">';
        $message .= '<style>body{font-family:Arial,Helvetica,sans-serif;background:#f7f8fa;margin:0;padding:28px} .email-card{max-width:720px;margin:0 auto;background:#ffffff;border-radius:10px;overflow:hidden;box-shadow:0 10px 30px rgba(0,0,0,0.06)} .email-hero{background:' . $brandColor . ';color:#f6e8d6;padding:22px 26px} .email-hero h1{font-family:Playfair Display,serif;margin:0;font-size:22px} .email-body{padding:26px;color:#111827;line-height:1.6;font-size:15px} .details{width:100%;border-collapse:collapse;margin-top:16px} .details td{padding:10px;border:1px solid #eef2f2} .details th{padding:10px;text-align:left;background:#fbfbfc;border:1px solid #eef2f2} .muted{color:#6b7280;font-size:13px} .signature{margin-top:20px;color:#111827} .small{font-size:13px;color:#6b7280}</style>';
        $message .= '</head><body>';
        $message .= '<div class="email-card">';
        $message .= '<div class="email-hero"><h1>OrMin Heritage Museum</h1></div>';
        $message .= '<div class="email-body">';
        $message .= '<p>Dear ' . $safe($contact_name) . ',</p>';
        $message .= '<p>' . $intro . '</p>';

        $message .= '<p><strong>Reservation Reference:</strong> ' . $reservation_ref . '</p>';

        $message .= '<table class="details">';
        $message .= '<tr><th style="width:40%">Field</th><th>Details</th></tr>';
        $message .= '<tr><td>Organization</td><td>' . $safe($row['organization_name']) . '</td></tr>';
        $message .= '<tr><td>Contact person</td><td>' . $safe($row['contact_person']) . '</td></tr>';
        $message .= '<tr><td>Contact phone</td><td>' . $safe($row['contact_phone']) . '</td></tr>';
        $message .= '<tr><td>Estimated visitors</td><td>' . intval($row['visitors_count']) . '</td></tr>';
        $message .= '<tr><td>Preferred date / time</td><td>' . $safe($row['visit_date']) . ' ' . $safe($row['visit_time']) . '</td></tr>';
        $message .= '<tr><td>Reservation status</td><td>' . ucfirst($safe($row['status'] ?? 'pending')) . '</td></tr>';
        $message .= '</table>';

        if ($status === 'confirmed') {
            $message .= '<p style="margin-top:16px">We respectfully request that your party arrive at the museum entrance no later than fifteen (15) minutes prior to the scheduled time. Kindly present a printed or electronic copy of this email and provide the reservation reference at the reception desk. Should you require a guided tour, special accommodations, or have changes to your schedule, please inform our reservations office as soon as practicable.</p>';
            $message .= '<p class="small">Cancellation policy: Please notify us at least seventy-two (72) hours prior to the scheduled visit to avoid inconvenience to other parties.</p>';
        } elseif ($status === 'rejected') {
            $message .= '<p style="margin-top:16px">We regret to advise that we are unable to accommodate your reservation request for the proposed date or group size. We apologise for any inconvenience this may cause. If you wish, our reservations team can assist you in identifying alternative dates or adjusting the group composition; please reply to this message to initiate that process.</p>';
        } else {
            $message .= '<p style="margin-top:16px">Your reservation request is currently under review. Our reservations team will contact you with a formal decision or if any additional information is required. If you have supporting documents or further details to provide, kindly reply to this email.</p>';
        }

        // Professional signature
        $from_name = !empty($email_config['from_name']) ? $email_config['from_name'] : 'OrMin Heritage Museum';
        $from_email = !empty($email_config['from_email']) ? $email_config['from_email'] : 'no-reply@calapanheritage.ph';

        $message .= '<div class="signature">Yours faithfully,<br/><strong>' . $safe($from_name) . '</strong><br/>Reservations Office<br/>' . $safe($from_email) . '</div>';
        $message .= '<p class="muted">OrMin Heritage Museum &middot; Preserving our cultural legacy</p>';
        $message .= '</div></div></body></html>';
        // track send status
        $sent = false;
        $saved_file = '';

        if (!empty($email_config) && isset($email_config['use_smtp']) && $email_config['use_smtp'] && !empty($email_config['smtp_pass'])) {
            try {
                $cfg = [
                    'smtp_host' => $email_config['smtp_host'] ?? 'localhost',
                    'smtp_port' => $email_config['smtp_port'] ?? 25,
                    'smtp_user' => $email_config['smtp_user'] ?? '',
                    'smtp_pass' => $email_config['smtp_pass'] ?? '',
                    'from_email' => $email_config['from_email'] ?? ($email_config['smtp_user'] ?? ''),
                    'from_name' => $email_config['from_name'] ?? 'OrMin Heritage Museum'
                ];

                $context = stream_context_create(['ssl' => ['verify_peer' => false, 'verify_peer_name' => false, 'allow_self_signed' => true]]);
                $prevHandler = set_error_handler(function(){});
                $smtp = stream_socket_client('tcp://' . $cfg['smtp_host'] . ':' . $cfg['smtp_port'], $errno, $errstr, 30, STREAM_CLIENT_CONNECT, $context);
                restore_error_handler();
                if ($smtp) {
                    fgets($smtp, 515);
                    fputs($smtp, "EHLO " . $cfg['smtp_host'] . "\r\n");
                    while ($line = fgets($smtp, 515)) { if (substr($line,3,1) == ' ') break; }
                    fputs($smtp, "STARTTLS\r\n");
                    fgets($smtp, 515);
                    stream_socket_enable_crypto($smtp, true, STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT);
                    fputs($smtp, "EHLO " . $cfg['smtp_host'] . "\r\n");
                    while ($line = fgets($smtp, 515)) { if (substr($line,3,1) == ' ') break; }
                    fputs($smtp, "AUTH LOGIN\r\n");
                    fgets($smtp, 515);
                    fputs($smtp, base64_encode($cfg['smtp_user']) . "\r\n");
                    fgets($smtp, 515);
                    fputs($smtp, base64_encode($cfg['smtp_pass']) . "\r\n");
                    $auth_response = fgets($smtp, 515);
                    if (strpos($auth_response, '235') !== false) {
                        fputs($smtp, "MAIL FROM: <" . $cfg['from_email'] . ">\r\n");
                        fgets($smtp, 515);
                        fputs($smtp, "RCPT TO: <" . $to_email . ">\r\n");
                        fgets($smtp, 515);
                        fputs($smtp, "DATA\r\n");
                        fgets($smtp, 515);
                        $headers = "From: " . $cfg['from_name'] . " <" . $cfg['from_email'] . ">\r\n";
                        $headers .= "To: <" . $to_email . ">\r\n";
                        $headers .= "Subject: " . $subject . "\r\n";
                        $headers .= "MIME-Version: 1.0\r\n";
                        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
                        fputs($smtp, $headers . "\r\n" . $message . "\r\n.\r\n");
                        fgets($smtp, 515);
                        $sent = true;
                    }
                    fputs($smtp, "QUIT\r\n");
                    fclose($smtp);
                }
            } catch (Exception $e) {
                $sent = false;
            }
        }

        if (!$sent) {
            // Determine whether PHP mail() is likely available (Windows: SMTP ini, *nix: sendmail_path)
            $php_smtp = trim(ini_get('SMTP'));
            $sendmail_path = trim(ini_get('sendmail_path'));

            // If PHP mail is available or we want to attempt it as a last resort, try it.
            $attempt_mail = false;
            if (!empty($php_smtp) || !empty($sendmail_path)) {
                $attempt_mail = true;
            }

            // Also allow mail() attempt if email.php is not configured for SMTP but admin explicitly wants fallback.
            if (empty($email_config) || empty($email_config['use_smtp'])) {
                // only attempt mail() when PHP is configured (php.ini) — otherwise skip to saving the message
                $attempt_mail = $attempt_mail;
            }

            if ($attempt_mail) {
                // Check SMTP connectivity before attempting mail() to avoid warnings when localhost:25 is not listening
                $can_connect = false;
                if (!empty($php_smtp)) {
                    $smtp_port_ini = intval(ini_get('smtp_port') ?: 25);
                    $remote = 'tcp://' . $php_smtp . ':' . $smtp_port_ini;
                    $prevHandler2 = set_error_handler(function(){});
                    $fp = stream_socket_client($remote, $errno, $errstr, 2);
                    restore_error_handler();
                    if ($fp) { $can_connect = true; fclose($fp); }
                } elseif (!empty($sendmail_path)) {
                    // If sendmail_path is set, assume local sendmail is available
                    $can_connect = true;
                }

                if ($can_connect) {
                    // fallback to PHP mail()
                    $headers = "MIME-Version: 1.0" . "\r\n";
                    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
                    $from = (!empty($email_config['from_name']) ? $email_config['from_name'] : 'OrMin Heritage Museum') . ' <' . (!empty($email_config['from_email']) ? $email_config['from_email'] : 'no-reply@calapanheritage.ph') . '>';
                    $headers .= "From: " . $from . "\r\n";
                    $sent = @mail($to_email, $subject, $message, $headers);
                } else {
                    // No mailserver listening — save the message to runtime logs so admin can inspect and send manually
                    $runtimeLogs = realpath(__DIR__ . '/../../runtime/logs');
                    if (! $runtimeLogs) {
                        $runtimeRoot = realpath(__DIR__ . '/../../runtime');
                        $runtimeLogs = $runtimeRoot . DIRECTORY_SEPARATOR . 'logs';
                        if (!is_dir($runtimeLogs)) @mkdir($runtimeLogs, 0755, true);
                    }
                    $outDir = $runtimeLogs . DIRECTORY_SEPARATOR . 'outgoing_emails';
                    if (!is_dir($outDir)) @mkdir($outDir, 0755, true);
                    $safeRef = preg_replace('/[^A-Za-z0-9_\-]/', '', $reservation_ref);
                    $filePath = $outDir . DIRECTORY_SEPARATOR . 'reservation_' . $safeRef . '_' . time() . '.html';
                    @file_put_contents($filePath, $message);
                    $saved_file = $filePath;
                    $this->session->set_flashdata('error', 'No reachable mail server. The email content was saved to: ' . str_replace('\\','/',$saved_file));
                }
            } else {
                // No mailer available — save the message to runtime logs so admin can inspect and send manually
                $runtimeLogs = realpath(__DIR__ . '/../../runtime/logs');
                if (! $runtimeLogs) {
                    $runtimeRoot = realpath(__DIR__ . '/../../runtime');
                    $runtimeLogs = $runtimeRoot . DIRECTORY_SEPARATOR . 'logs';
                    if (!is_dir($runtimeLogs)) @mkdir($runtimeLogs, 0755, true);
                }
                $outDir = $runtimeLogs . DIRECTORY_SEPARATOR . 'outgoing_emails';
                if (!is_dir($outDir)) @mkdir($outDir, 0755, true);
                $safeRef = preg_replace('/[^A-Za-z0-9_\-]/', '', $reservation_ref);
                $filePath = $outDir . DIRECTORY_SEPARATOR . 'reservation_' . $safeRef . '_' . time() . '.html';
                @file_put_contents($filePath, $message);
                    $saved_file = $filePath;
                    $this->session->set_flashdata('error', 'No mail server configured. The email content was saved to: ' . str_replace('\\','/',$saved_file));
            }
        }

        if ($sent) {
            $this->session->set_flashdata('success', 'Email sent to reservation contact.');
        } else if (!empty($saved_file)) {
            $this->session->set_flashdata('success', 'Email could not be delivered but was saved to: ' . str_replace('\\','/',$saved_file));
        } else {
            $this->session->set_flashdata('error', 'Failed to send email.');
        }

        header('Location: ' . BASE_URL . 'admin/group-reservations');
        exit();
    }

    /**
     * Admin SMTP diagnostic tool (admin-only)
     * Visit: /admin/smtp-test
     */
    public function smtp_test() {
        $this->call->library('session');
        // simple admin check (constructor should already guard, but double-check)
        if (! $this->session->userdata('admin_logged_in')) {
            header('Location: ' . BASE_URL . 'auth/login');
            exit();
        }

        $email_config = [];
        $emailConfigPath = realpath(__DIR__ . '/../config/email.php');
        if ($emailConfigPath && file_exists($emailConfigPath)) {
            include $emailConfigPath;
            if (isset($config) && is_array($config)) $email_config = $config;
        }

        header('Content-Type: text/plain');
        echo "SMTP Diagnostic\n=================\n";
        if (empty($email_config) || empty($email_config['smtp_host'])) {
            echo "No SMTP configuration found in app/config/email.php\n";
            return;
        }

        $host = $email_config['smtp_host'];
        $port = isset($email_config['smtp_port']) ? intval($email_config['smtp_port']) : 587;
        $user = $email_config['smtp_user'] ?? '';
        $pass = $email_config['smtp_pass'] ?? '';

        echo "Host: {$host}:{$port}\n";

        $remote = 'tcp://' . $host . ':' . $port;
        $errno = 0; $errstr = '';
        $prev = set_error_handler(function(){});
        $fp = @stream_socket_client($remote, $errno, $errstr, 10);
        restore_error_handler();

        if (! $fp) {
            echo "Connection failed: ({$errno}) {$errstr}\n";
            return;
        }

        // read banner
        $banner = fgets($fp, 515);
        echo "Banner: " . trim($banner) . "\n";

        // EHLO
        fputs($fp, "EHLO local\r\n");
        $resp = '';
        while ($line = fgets($fp, 515)) { $resp .= $line; if (substr($line,3,1) == ' ') break; }
        echo "EHLO response:\n" . $resp . "\n";

        // Try STARTTLS if supported
        if (stripos($resp, 'STARTTLS') !== false) {
            fputs($fp, "STARTTLS\r\n");
            $r = fgets($fp, 515);
            echo "STARTTLS resp: " . trim($r) . "\n";
            $ok = @stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT);
            echo "Enable crypto: " . ($ok ? 'OK' : 'FAILED') . "\n";
            if ($ok) {
                fputs($fp, "EHLO local\r\n");
                $resp2 = '';
                while ($line = fgets($fp, 515)) { $resp2 .= $line; if (substr($line,3,1) == ' ') break; }
                echo "EHLO after TLS:\n" . $resp2 . "\n";
            }
        }

        // Attempt AUTH LOGIN
        fputs($fp, "AUTH LOGIN\r\n");
        $r = fgets($fp, 515);
        echo "AUTH resp: " . trim($r) . "\n";
        fputs($fp, base64_encode($user) . "\r\n");
        $r = fgets($fp, 515);
        echo "User resp: " . trim($r) . "\n";
        fputs($fp, base64_encode($pass) . "\r\n");
        $r = fgets($fp, 515);
        echo "Pass resp: " . trim($r) . "\n";

        fputs($fp, "QUIT\r\n");
        fclose($fp);
        echo "Done.\n";
        return;
    }
    
    /**
     * Generate QR Codes for Artifact
     */
    public function generate_qr($id) {
        $this->call->model('Artifact_model');
        $artifact = $this->Artifact_model->get_artifact_by_id($id);

        if (! $artifact) {
            header('Location: ' . BASE_URL . 'admin/qr-codes');
            exit();
        }

        $data['page_title'] = 'Generate QR Codes - OrMin Heritage Museum Admin';
        $data['artifact_id'] = $id;
        $data['artifact_name'] = isset($artifact['name']) ? $artifact['name'] : 'Artifact';
        // Pass full artifact row so the view can use stored qr_code_info/qr_code_ar
        $data['artifact'] = $artifact;
        $this->call->view('generate_qr', $data);
    }

    /**
     * Regenerate QR tokens for an artifact and persist them.
     */
    public function regenerate_qr($id = null) {
        if (is_null($id) || !is_numeric($id)) {
            $this->session->set_flashdata('error', 'Invalid artifact id.');
            header('Location: ' . BASE_URL . 'admin/qr-codes');
            exit();
        }

        $this->call->model('Artifact_model');
        $artifact = $this->Artifact_model->get_artifact_by_id($id);
        if (! $artifact) {
            $this->session->set_flashdata('error', 'Artifact not found.');
            header('Location: ' . BASE_URL . 'admin/qr-codes');
            exit();
        }

        $new = $this->Artifact_model->regenerate_qr_tokens($id);
        if ($new) {
            $this->session->set_flashdata('success', 'QR codes regenerated successfully.');
        } else {
            $this->session->set_flashdata('error', 'Failed to regenerate QR codes.');
        }

        header('Location: ' . BASE_URL . 'admin/qr-codes');
        exit();
    }

    /**
     * Generate QR tokens for all artifacts (admin-only action)
     */
    public function generate_all_qr() {
        $this->call->model('Artifact_model');
        $res = $this->Artifact_model->ensure_all_qr_codes();
        if ($res) {
            $this->session->set_flashdata('success', 'QR tokens generated/ensured for ' . intval($res['checked']) . ' artifacts. Created: ' . intval($res['created']) . '.');
        } else {
            $this->session->set_flashdata('error', 'Failed to generate QR tokens.');
        }
        header('Location: ' . BASE_URL . 'admin/qr-codes');
        exit();
    }

    /**
     * Rebuild stored QR URLs from tokens using a provided base URL.
     * GET: shows a simple confirmation form (base prefilled).
     * POST: performs the update and redirects back to `admin/qr-codes` with a flash message.
     */
    public function rebuild_qr_urls() {
        $this->call->model('Artifact_model');

        // Only allow admin (constructor already checks login)
        $currentBase = rtrim(config_item('base_url') ?: BASE_URL, '/');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $base = isset($_POST['base']) ? trim($_POST['base']) : $currentBase;
            if (empty($base)) $base = $currentBase;
            // remove trailing slash
            $base = rtrim($base, '/');

            $rows = $this->Artifact_model->get_all_artifacts();
            $count = 0;
            foreach ($rows as $r) {
                $token = !empty($r['qr_token_ar']) ? $r['qr_token_ar'] : (!empty($r['qr_token_info']) ? $r['qr_token_info'] : null);
                if (empty($token)) continue;
                $arUrl = $base . '/ar?token=' . $token;
                $this->Artifact_model->update_artifact($r['id'], ['qr_code_ar' => $arUrl, 'qr_code_info' => $arUrl]);
                $count++;
            }

            $this->session->set_flashdata('success', 'Rebuilt QR URLs for ' . intval($count) . ' artifacts using base: ' . $base);
            header('Location: ' . BASE_URL . 'admin/qr-codes');
            exit();
        }

        // GET: show a minimal form. We'll render a simple view in-place.
        $data['page_title'] = 'Rebuild QR URLs';
        $data['current_base'] = $currentBase;
        $this->call->view('admin_rebuild_qr', $data);
    }

    /**
     * Serve or redirect to a QR image for an artifact's stored URL.
     * type: 'ar' or 'info' via GET param. This endpoint redirects to a public
     * QR generator (qrserver) which returns a PNG for the given URL.
     */
    public function qr_image($id = null) {
        if (is_null($id) || !is_numeric($id)) {
            header('Location: ' . BASE_URL . 'admin/qr-codes');
            exit();
        }
        $type = isset($_GET['type']) && $_GET['type'] === 'info' ? 'info' : 'ar';
        $this->call->model('Artifact_model');
        $artifact = $this->Artifact_model->get_artifact_by_id($id);
        if (! $artifact) {
            header('Location: ' . BASE_URL . 'admin/qr-codes');
            exit();
        }
        $url = $type === 'info' ? ($artifact['qr_code_info'] ?? '') : ($artifact['qr_code_ar'] ?? '');
        if (empty($url)) {
            $this->session->set_flashdata('error', 'No QR URL available for this artifact.');
            header('Location: ' . BASE_URL . 'admin/qr-codes');
            exit();
        }

        // Use qrserver's create-qr-code API to produce a PNG for the target URL.
        $qrApi = 'https://api.qrserver.com/v1/create-qr-code/?size=400x400&data=' . rawurlencode($url);
        header('Location: ' . $qrApi);
        exit();
    }
    
    /**
     * Reports
     */
    public function reports() {
        $data['page_title'] = 'Reports - OrMin Heritage Museum Admin';

        // Load model and gather report data
        $this->call->model('Artifact_model');
        $data['stats'] = $this->Artifact_model->get_statistics();
        $data['condition_breakdown'] = $this->Artifact_model->get_condition_breakdown();
        $data['category_breakdown'] = $this->Artifact_model->get_category_breakdown();
        // QR Usage section: summaries and full records from artifact_scan_records
        $rawSummary = $this->Artifact_model->get_scan_records_summary(50);
        // Normalize summary entries and limit to top 5 for the compact summary display
        $normalized = [];
        if (is_array($rawSummary)) {
            foreach ($rawSummary as $row) {
                $normalized[] = [
                    'artifact_id' => isset($row['artifact_id']) ? $row['artifact_id'] : (isset($row['id']) ? $row['id'] : null),
                    'artifact_name' => isset($row['artifact_name']) ? $row['artifact_name'] : (isset($row['name']) ? $row['name'] : 'Unknown'),
                    'scans' => isset($row['scans']) ? (int)$row['scans'] : (isset($row['scans_count']) ? (int)$row['scans_count'] : 0)
                ];
            }
        }
        $data['qr_summary'] = array_slice($normalized, 0, 5);
        // Full list of scan records for detailed QR Usage table
        $data['qr_usage_records'] = $this->Artifact_model->get_all_scan_records();
        $data['monthly_activity'] = $this->Artifact_model->get_monthly_activity(6);
        // Normalize recent remarks for the reports view (match shape used elsewhere)
        $rows = $this->Artifact_model->get_daily_remarks(10);
        $data['recent_remarks'] = [];
        foreach ($rows as $r) {
            $artifact_name = isset($r['artifact_name']) ? $r['artifact_name'] : 'Artifact';
            $remark_date_raw = isset($r['remark_date']) ? $r['remark_date'] : null;
            $remark_date = $remark_date_raw ? date('F j, Y', strtotime($remark_date_raw)) : '';

            $checked_by = isset($r['checked_by']) ? $r['checked_by'] : '';

            $parts = [];
            if (!empty($checked_by) && !empty($artifact_name) && stripos($artifact_name, 'choose') === false) {
                $parts[] = sprintf('%s inspected "%s" on %s.', $checked_by, $artifact_name, $remark_date);
            }

            $didClean = isset($r['cleaned']) && ($r['cleaned'] == 1 || $r['cleaned'] === '1');
            $didMove = isset($r['moved_to']) && trim($r['moved_to']) !== '';
            if ($didClean && $didMove) {
                $parts[] = 'The artifact was cleaned and subsequently relocated to ' . trim($r['moved_to']) . '.';
            } elseif ($didClean) {
                $parts[] = 'The artifact was cleaned during the inspection.';
            } elseif ($didMove) {
                $parts[] = 'The artifact was relocated to ' . trim($r['moved_to']) . '.';
            }

            $didDamage = isset($r['damaged']) && ($r['damaged'] == 1 || $r['damaged'] === '1');
            if ($didDamage) {
                $parts[] = 'Damage was observed; a photograph has been attached for documentation.';
            } else {
                $parts[] = 'No visible damage was observed during the inspection.';
            }

            $auto_summary = implode("\n", array_filter($parts));

            $data['recent_remarks'][] = [
                'id' => isset($r['id']) ? $r['id'] : null,
                'artifact_name' => $artifact_name,
                'remark' => isset($r['remarks']) ? $r['remarks'] : '',
                'auto_summary' => $auto_summary,
                'damage_photo' => isset($r['damage_photo']) ? $r['damage_photo'] : null,
                'date' => $remark_date,
                'author' => $checked_by
            ];
        }
        // Top scanned artifacts today (use artifact_scan_records)
        $data['top_scanned_today'] = $this->Artifact_model->get_top_scanned_from_scan_records(1, 10);

        $this->call->view('admin_reports', $data);
    }

    /**
     * JSON endpoints for reports
     * Usage: admin/reports_json/<type>
     * Supported types: monthly_activity, category_breakdown, qr_summary, recent_remarks
     */
    public function reports_json($type = '') {
        $this->call->model('Artifact_model');
        $type = strtolower(trim($type));
        header('Content-Type: application/json');

        switch ($type) {
            case 'monthly_activity':
                $data = $this->Artifact_model->get_monthly_activity(12);
                echo json_encode($data);
                return;
            case 'category_breakdown':
                $data = $this->Artifact_model->get_category_breakdown();
                echo json_encode($data);
                return;
            case 'qr_summary':
                $data = $this->Artifact_model->get_scan_records_summary(100);
                echo json_encode($data);
                return;
            case 'recent_remarks':
                $rows = $this->Artifact_model->get_daily_remarks(20);
                // normalize same as reports view
                $out = [];
                foreach ($rows as $r) {
                    $artifact_name = isset($r['artifact_name']) ? $r['artifact_name'] : 'Artifact';
                    $remark_date_raw = isset($r['remark_date']) ? $r['remark_date'] : null;
                    $remark_date = $remark_date_raw ? date('F j, Y', strtotime($remark_date_raw)) : '';
                    $checked_by = isset($r['checked_by']) ? $r['checked_by'] : '';
                    $parts = [];
                    if (!empty($checked_by) && !empty($artifact_name) && stripos($artifact_name, 'choose') === false) {
                        $parts[] = sprintf('%s inspected "%s" on %s.', $checked_by, $artifact_name, $remark_date);
                    }
                    $didClean = isset($r['cleaned']) && ($r['cleaned'] == 1 || $r['cleaned'] === '1');
                    $didMove = isset($r['moved_to']) && trim($r['moved_to']) !== '';
                    if ($didClean && $didMove) {
                        $parts[] = 'The artifact was cleaned and subsequently relocated to ' . trim($r['moved_to']) . '.';
                    } elseif ($didClean) {
                        $parts[] = 'The artifact was cleaned during the inspection.';
                    } elseif ($didMove) {
                        $parts[] = 'The artifact was relocated to ' . trim($r['moved_to']) . '.';
                    }
                    $didDamage = isset($r['damaged']) && ($r['damaged'] == 1 || $r['damaged'] === '1');
                    if ($didDamage) {
                        $parts[] = 'Damage was observed; a photograph has been attached for documentation.';
                    } else {
                        $parts[] = 'No visible damage was observed during the inspection.';
                    }
                    $auto_summary = implode("\n", array_filter($parts));
                    $out[] = [
                        'id' => isset($r['id']) ? $r['id'] : null,
                        'artifact_name' => $artifact_name,
                        'remark' => isset($r['remarks']) ? $r['remarks'] : '',
                        'auto_summary' => $auto_summary,
                        'damage_photo' => isset($r['damage_photo']) ? $r['damage_photo'] : null,
                        'date' => $remark_date,
                        'author' => $checked_by
                    ];
                }
                echo json_encode($out);
                return;
            case 'top_scanned':
                $out = $this->Artifact_model->get_top_scanned_from_scan_records(1, 100);
                echo json_encode($out);
                return;
            default:
                echo json_encode(['error' => 'Unknown report type']);
                return;
        }
    }

    /**
     * CSV export endpoints for reports
            case 'top_scanned_csv':
                // legacy: not used
                echo json_encode([]);
                return;
     * Usage: admin/reports_csv/<type>
     */
    public function reports_csv($type = '') {
        $this->call->model('Artifact_model');
        $type = strtolower(trim($type));

        $filename = 'report_' . ($type ?: 'unknown') . '_' . date('Ymd') . '.csv';
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $out = fopen('php://output', 'w');

        switch ($type) {
            case 'monthly_activity':
                fputcsv($out, ['year_month', 'added']);
                $rows = $this->Artifact_model->get_monthly_activity(12);
                foreach ($rows as $r) fputcsv($out, [$r['year_month'], $r['added']]);
                fclose($out);
                return;
            case 'category_breakdown':
                fputcsv($out, ['category', 'count']);
                $rows = $this->Artifact_model->get_category_breakdown();
                foreach ($rows as $r) fputcsv($out, [$r['category'], $r['cnt']]);
                fclose($out);
                return;
            case 'qr_summary':
                fputcsv($out, ['artifact_id', 'artifact_name', 'scans']);
                $rows = $this->Artifact_model->get_scan_records_summary(1000);
                foreach ($rows as $r) fputcsv($out, [isset($r['artifact_id']) ? $r['artifact_id'] : '', isset($r['artifact_name']) ? $r['artifact_name'] : '', isset($r['scans']) ? $r['scans'] : 0]);
                fclose($out);
                return;
            case 'recent_remarks':
                fputcsv($out, ['id', 'artifact_name', 'date', 'author', 'remarks', 'auto_summary']);
                $rows = $this->Artifact_model->get_daily_remarks(1000);
                foreach ($rows as $r) {
                    $artifact_name = isset($r['artifact_name']) ? $r['artifact_name'] : 'Artifact';
                    $remark_date_raw = isset($r['remark_date']) ? $r['remark_date'] : null;
                    $remark_date = $remark_date_raw ? date('F j, Y', strtotime($remark_date_raw)) : '';
                    $checked_by = isset($r['checked_by']) ? $r['checked_by'] : '';
                    $parts = [];
                    if (!empty($checked_by) && !empty($artifact_name) && stripos($artifact_name, 'choose') === false) {
                        $parts[] = sprintf('%s inspected "%s" on %s.', $checked_by, $artifact_name, $remark_date);
                    }
                    $didClean = isset($r['cleaned']) && ($r['cleaned'] == 1 || $r['cleaned'] === '1');
                    $didMove = isset($r['moved_to']) && trim($r['moved_to']) !== '';
                    if ($didClean && $didMove) {
                        $parts[] = 'The artifact was cleaned and subsequently relocated to ' . trim($r['moved_to']) . '.';
                    } elseif ($didClean) {
                        $parts[] = 'The artifact was cleaned during the inspection.';
                    } elseif ($didMove) {
                        $parts[] = 'The artifact was relocated to ' . trim($r['moved_to']) . '.';
                    }
                    $didDamage = isset($r['damaged']) && ($r['damaged'] == 1 || $r['damaged'] === '1');
                    if ($didDamage) {
                        $parts[] = 'Damage was observed; a photograph has been attached for documentation.';
                    } else {
                        $parts[] = 'No visible damage was observed during the inspection.';
                    }
                    $auto_summary = implode("\n", array_filter($parts));
                    fputcsv($out, [isset($r['id']) ? $r['id'] : '', $artifact_name, $remark_date, $checked_by, isset($r['remarks']) ? $r['remarks'] : '', $auto_summary]);
                }
                fclose($out);
                return;
            case 'top_scanned':
                fputcsv($out, ['artifact_id','artifact_name','scans']);
                $rows = $this->Artifact_model->get_top_scanned_from_scan_records(30, 1000);
                foreach ($rows as $r) fputcsv($out, [isset($r['artifact_id']) ? $r['artifact_id'] : '', isset($r['artifact_name']) ? $r['artifact_name'] : '', isset($r['scans']) ? $r['scans'] : 0]);
                fclose($out);
                return;
            default:
                fputcsv($out, ['error']);
                fputcsv($out, ['Unknown report type']);
                fclose($out);
                return;
        }
    }

    /**
     * Return artifact data as JSON for admin overlays
     */
    public function artifact_json($id = null) {
        if (is_null($id)) {
            header('Content-Type: application/json', true, 400);
            echo json_encode(['error' => 'Missing artifact id']);
            return;
        }

        $this->call->model('Artifact_model');
        $artifact = $this->Artifact_model->get_artifact_by_id($id);

        if (! $artifact) {
            header('Content-Type: application/json', true, 404);
            echo json_encode(['error' => 'Artifact not found']);
            return;
        }

        // Normalize images to simple URL array
        if (isset($artifact['images']) && is_array($artifact['images'])) {
            $images = array_map(function($img) {
                return isset($img['image_url']) ? $img['image_url'] : null;
            }, $artifact['images']);
            $artifact['images'] = array_values(array_filter($images));
        } else {
            $artifact['images'] = isset($artifact['image']) ? [$artifact['image']] : [];
        }

        header('Content-Type: application/json');
        echo json_encode($artifact);
    }
}
?>
