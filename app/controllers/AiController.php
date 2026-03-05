<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

// AiController disabled.
// The project now uses an external NLP/simplification service. Keeping this
// placeholder controller prevents 404s if routes still reference /ai, but
// always responds with a clear message indicating the endpoint is disabled.

class AiController extends Controller {
    public function __construct() {
        parent::__construct();
    }

    public function index() {
        header('Content-Type: application/json');
        header('Access-Control-Allow-Origin: *');
        http_response_code(410); // Gone
        echo json_encode([
            'error' => 'AI endpoint disabled. Use the external NLP service instead.'
        ]);
        return;
    }
}

?>