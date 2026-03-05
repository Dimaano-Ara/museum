<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?php echo isset($page_title) ? $page_title : 'AR Experience'; ?></title>

    <!-- A-Frame -->
    <script src="https://aframe.io/releases/1.4.0/aframe.min.js"></script>
    <!-- Local AR.js polyfills: ensure event methods exist on AR.js objects before CDN loads -->
    <script src="/app-dev-hihi/assets/js/ar-polyfills.js?v=<?php echo time(); ?>"></script>
    <!-- Compatibility shim: prevent AR.js from passing marker-specific keys
         (e.g. markersAreaEnabled, minConfidence) into THREE.Material.setValues
         which causes console warnings. This wraps setValues and filters unknown
         keys safely. -->
    <script>
        (function () {
            function safeWrap() {
                if (typeof THREE === 'undefined' || !THREE.Material || !THREE.Material.prototype.setValues) {
                    return;
                }
                var orig = THREE.Material.prototype.setValues;
                THREE.Material.prototype.setValues = function (values) {
                    if (!values || typeof values !== 'object') {
                        return orig.call(this, values);
                    }
                    var filtered = {};
                    for (var k in values) {
                        if (k in this) {
                            filtered[k] = values[k];
                        } else {
                            // quietly ignore known extraneous keys
                            if (k === 'markersAreaEnabled' || k === 'minConfidence') {
                                continue;
                            }
                        }
                    }
                    return orig.call(this, filtered);
                };
            }
            // If THREE is already loaded, wrap immediately, otherwise attempt later.
            if (typeof THREE !== 'undefined') {
                safeWrap();
            } else {
                // try to wrap after a short delay if library loads async
                var tries = 0;
                var t = setInterval(function () {
                    tries += 1;
                    if (typeof THREE !== 'undefined' || tries > 20) {
                        clearInterval(t);
                        safeWrap();
                    }
                }, 100);
            }
        })();
    </script>

    <!-- AR.js (pattern marker build) - avoid NFT worker 403 errors during testing -->
    <script src="https://cdn.jsdelivr.net/gh/AR-js-org/AR.js@3.3.2/aframe/build/aframe-ar.js"></script>
    <!-- animation-mixer for GLTF animations -->
    <script src="https://cdn.jsdelivr.net/npm/aframe-extras@6.1.1/dist/aframe-extras.min.js"></script>

    <link rel="stylesheet" href="/app-dev-hihi/assets/css/ar.css?v=<?php echo time(); ?>">
    <style>
        /* Marker scan overlay: match the app's AR UI colors (floating button gradient, etc.) */
        #marker-overlay {
            position: fixed;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%); /* center both axes */
            width: 360px;
            height: 340px; /* increased further as requested */
            border: 8px dashed rgba(199,114,50,0.95); /* thicker dashed line */
            border-radius: 10px;
            z-index: 3500;
            display: flex;
            align-items: center;
            justify-content: center;
            pointer-events: none;
            background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(163,86,40,0.02));
            box-sizing: border-box;
        }
        #marker-overlay .marker-overlay-text {
            position: absolute;
            top: -16px;
            left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(135deg, #a35628, #c77232); /* match `.floating-btn` */
            color: #fff;
            padding: 8px 16px; /* slightly larger padding */
            border-radius: 16px;
            font-weight: 700;
            font-size: 16px; /* slightly larger text */
            box-shadow: 0 4px 12px rgba(0,0,0,0.18);
            pointer-events: auto;
        }
        /* helper to hide the overlay when marker is found */
        #marker-overlay.hidden { display: none !important; }
        @media (max-width: 480px) {
            #marker-overlay { width: 86%; height: 260px; top: 50%; transform: translate(-50%, -50%); }
            #marker-overlay .marker-overlay-text { font-size: 15px; padding: 6px 10px; }
        }
        /* Bottom-centered Ask AI button styling (keeps display controlled by existing scripts) */
        #ask-ai-btn {
            position: fixed;
            left: 50%;
            bottom: 20px; /* keep near bottom */
            transform: translateX(-50%); /* center horizontally only */
            z-index: 4000;
            padding: 14px 22px;
            font-size: 18px;
            border-radius: 12px;
            background: linear-gradient(135deg, #a35628, #c77232);
            color: #fff;
            box-shadow: 0 8px 20px rgba(0,0,0,0.25);
            border: none;
            cursor: pointer;
            pointer-events: auto;
        }
        /* NLP button: positioned to the right of the main ask button */
        #ask-nlp-btn {
            position: fixed;
            left: 50%;
            bottom: 20px; /* keep near bottom */
            transform: translateX(-50%); /* center horizontally only */
            z-index: 4000;
            padding: 14px 22px;
            font-size: 18px;
            border-radius: 12px;
            background: linear-gradient(135deg, #a35628, #c77232);
            color: #fff;
            box-shadow: 0 8px 20px rgba(0,0,0,0.25);
            border: none;
            cursor: pointer;
            pointer-events: auto;
        }
        @media (max-width: 480px) {
            #ask-nlp-btn { font-size: 16px; padding: 12px 18px; bottom: 18px; }
        }

        /* AI Assistant modal (small, centered box) */
        .ai-panel {
            position: fixed;
            left: 82%;
            top: 50%;
            transform: translate(-50%, -50%);
            width: 420px;
            max-width: calc(100% - 40px);
            max-height: 65vh;
            background: rgba(255, 251, 248, 0.85);
            backdrop-filter: blur(40px) saturate(180%);
            -webkit-backdrop-filter: blur(40px) saturate(180%);
            border-radius: 24px;
            border: 1px solid rgba(199, 114, 50, 0.2);
            box-shadow: 0 20px 60px rgba(163, 86, 40, 0.3),
                        0 0 1px rgba(163, 86, 40, 0.1) inset,
                        0 8px 32px rgba(0, 0, 0, 0.12);
            z-index: 5000;
            overflow: hidden;
            display: none;
            padding: 0;
            opacity: 0;
            transform: translate(-50%, -50%) scale(0.9);
            transition: opacity 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94),
                        transform 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        .ai-panel::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            border-radius: 24px;
            background: linear-gradient(135deg, 
                rgba(163, 86, 40, 0.05) 0%, 
                rgba(199, 114, 50, 0.05) 50%, 
                rgba(216, 137, 74, 0.05) 100%);
            pointer-events: none;
            z-index: 0;
        }
        .ai-panel.open { 
            display: block; 
            opacity: 1;
            transform: translate(-50%, -50%) scale(1);
        }
        .ai-panel .ai-content { 
            padding: 0;
            max-height: calc(65vh - 160px); 
            overflow: auto;
            position: relative;
            z-index: 1;
        }
        .ai-panel .ai-header { 
            padding: 20px 24px 24px;
            background: transparent;
            position: relative;
            overflow: visible;
            border-bottom: 1px solid rgba(163, 86, 40, 0.1);
            z-index: 1;
        }
        .ai-panel .ai-header h3 { 
            margin: 12px 0 0; 
            font-size: 28px;
            font-weight: 600;
            color: rgba(80, 50, 30, 0.9);
            position: relative;
            z-index: 1;
            letter-spacing: -0.5px;
            text-align: center;
        }
        .ai-panel .ai-header .mode-label {
            font-size: 13px;
            font-weight: 500;
            color: rgba(163, 86, 40, 0.7);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 16px 0 4px;
            text-align: center;
            display: block;
        }
        .ai-panel .mode-icons {
            display: flex;
            justify-content: center;
            gap: 16px;
            margin: 8px 0 0;
            padding: 0 24px;
        }
        .mode-icon {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background: rgba(163, 86, 40, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            cursor: pointer;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(163, 86, 40, 0.1);
        }
        .mode-icon:hover {
            background: rgba(163, 86, 40, 0.15);
            transform: scale(1.05);
        }
        .mode-icon.active {
            background: rgba(163, 86, 40, 0.25);
            border-color: rgba(163, 86, 40, 0.3);
        }
        .ai-panel .close-btn {
            position: absolute;
            top: 16px;
            right: 16px;
            border: none;
            background: rgba(163, 86, 40, 0.1);
            color: rgba(80, 50, 30, 0.7);
            font-size: 22px;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            z-index: 3;
            line-height: 1;
            padding: 0;
            backdrop-filter: blur(10px);
        }
        .ai-panel .close-btn:hover {
            background: rgba(163, 86, 40, 0.2);
            transform: scale(1.1);
        }
        .ai-panel .close-btn:active {
            transform: scale(0.95);
        }
        .ai-panel .ai-actions { 
            padding: 12px;
            display: flex;
            gap: 10px;
            align-items: center;
            justify-content: center;
            background: transparent;
            border-top: 1px solid rgba(163, 86, 40, 0.1);
            z-index: 1;
            position: relative;
        }
        .ai-panel .btn {
            background: rgba(163, 86, 40, 0.12);
            color: rgba(163, 86, 40, 0.95);
            border: none;
            padding: 14px 28px;
            border-radius: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            font-size: 15px;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            letter-spacing: -0.2px;
            flex: 1;
            max-width: 200px;
        }
        .ai-panel .btn:hover {
            background: rgba(163, 86, 40, 0.18);
            transform: scale(1.02);
        }
        .ai-panel .btn:active {
            transform: scale(0.98);
            background: rgba(163, 86, 40, 0.22);
        }
        .ai-panel .placeholder {
            color: rgba(80, 50, 30, 0.5);
            font-size: 15px;
            text-align: center;
            padding: 32px 24px;
            line-height: 1.5;
        }
        .ai-panel .ai-content p {
            color: rgba(80, 50, 30, 0.85);
            font-size: 15px;
            line-height: 1.6;
            padding: 20px 24px;
            margin: 0;
        }
        /* Enhanced NLP Content Styling - Capstone Quality */
        #nlp-content .nlp-explanation {
            font-family: 'Georgia', 'Times New Roman', serif;
            font-size: 19px;
            line-height: 1.85;
            color: rgba(40, 30, 20, 0.92);
            padding: 28px 32px;
            margin: 16px;
            background: linear-gradient(135deg, rgba(255, 250, 245, 0.95), rgba(255, 248, 240, 0.9));
            border-radius: 16px;
            border-left: 4px solid rgba(163, 86, 40, 0.6);
            box-shadow: 0 4px 16px rgba(163, 86, 40, 0.08);
            text-align: justify;
            letter-spacing: 0.3px;
            word-spacing: 0.5px;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            position: relative;
        }
        #nlp-content .nlp-explanation::first-letter {
            font-size: 1.4em;
            font-weight: 600;
            color: rgba(163, 86, 40, 0.9);
        }
        /* Narrate button - icon only, positioned on right side */
        #nlp-narrate-icon-btn {
            position: absolute;
            top: 16px;
            right: 16px;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: rgba(163, 86, 40, 0.15);
            border: 2px solid rgba(163, 86, 40, 0.3);
            color: rgba(163, 86, 40, 0.9);
            font-size: 20px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 2px 8px rgba(163, 86, 40, 0.15);
            z-index: 10;
        }
        #nlp-narrate-icon-btn:hover {
            background: rgba(163, 86, 40, 0.25);
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(163, 86, 40, 0.25);
        }
        #nlp-narrate-icon-btn:active {
            transform: scale(0.95);
        }
        @media (max-width: 480px) {
            #nlp-content .nlp-explanation {
                font-size: 17px;
                line-height: 1.75;
                padding: 22px 26px;
                margin: 12px;
            }
            #nlp-narrate-icon-btn {
                width: 38px;
                height: 38px;
                font-size: 18px;
                top: 12px;
                right: 12px;
            }
        }
        .ai-panel .ai-content::-webkit-scrollbar {
            width: 8px;
        }
        .ai-panel .ai-content::-webkit-scrollbar-track {
            background: rgba(163, 86, 40, 0.05);
            border-radius: 4px;
        }
        .ai-panel .ai-content::-webkit-scrollbar-thumb {
            background: rgba(163, 86, 40, 0.2);
            border-radius: 4px;
        }
        .ai-panel .ai-content::-webkit-scrollbar-thumb:hover {
            background: rgba(163, 86, 40, 0.3);
        }
        .nlp-option {
            background: rgba(163, 86, 40, 0.08);
            border: none;
            border-radius: 14px;
            padding: 16px 20px;
            margin: 8px 16px;
            font-size: 16px;
            color: rgba(80, 50, 30, 0.9);
            text-align: left;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            display: block;
            width: calc(100% - 32px);
            position: relative;
            overflow: hidden;
        }
        .nlp-option:hover {
            background: rgba(163, 86, 40, 0.14);
            transform: scale(1.01);
        }
        .nlp-option:active {
            transform: scale(0.99);
            background: rgba(163, 86, 40, 0.18);
        }
        .nlp-option.selected {
            background: rgba(163, 86, 40, 0.2);
        }
        .nlp-option.selected::after {
            content: '✓';
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(163, 86, 40, 0.9);
            font-size: 18px;
            font-weight: 700;
        }

        @media (max-width: 480px) {
            .ai-panel { 
                width: 90%; 
                max-height: 75vh; 
                left: 50%; 
                top: 50%; 
                border-radius: 20px;
            }
            .ai-panel.open {
                transform: translate(-50%, -50%) scale(1);
            }
            .ai-panel .ai-content { 
                max-height: calc(75vh - 160px); 
            }
            .ai-panel .ai-header h3 {
                font-size: 24px;
            }
            .ai-panel .btn {
                padding: 12px 20px;
                font-size: 14px;
            }
            .nlp-option {
                font-size: 15px;
                padding: 14px 18px;
            }
            .mode-icon {
                width: 46px;
                height: 46px;
                font-size: 20px;
            }
            .ai-panel .mode-icons {
                gap: 12px;
            }
        }
    </style>
</head>
<body <?php echo isset($artifact['id']) ? 'data-artifact-id="'.intval($artifact['id']).'"' : ''; ?> >

    <a-scene
        vr-mode-ui="enabled: false"
        embedded
        arjs='trackingMethod: best; sourceType: webcam; debugUIEnabled: false;'
        renderer="logarithmicDepthBuffer: true;"
    >

        <!-- Preload the GLB via <a-assets> so A-Frame can manage CORS and caching -->
        <?php
            // If the controller did not provide an artifact but the request contains a token,
            // attempt a best-effort lookup here so the view can still pick the correct model.
            if ((empty($artifact) || !is_array($artifact)) && isset($_GET['token']) && trim($_GET['token']) !== '') {
                try {
                    $token = trim($_GET['token']);
                    $db = null;
                    try { $db = lava_instance()->db; } catch (\Throwable $_) { $db = null; }
                    if ($db) {
                        $stmt = $db->raw("SELECT * FROM artifacts WHERE qr_token_ar = ? OR qr_token_info = ? LIMIT 1", [$token, $token]);
                        $row = $stmt->fetch(PDO::FETCH_ASSOC);
                        if ($row) {
                            // fetch associated images if any
                            try {
                                $images = $db->table('artifact_images')->where('artifact_id', intval($row['id']))->order_by('display_order', 'ASC')->get_all();
                                $row['images'] = $images;
                            } catch (\Throwable $_) { $row['images'] = []; }
                            $artifact = $row;
                            // record a small trace so we can see this branch in logs
                            try {
                                $runtimeBase = realpath(__DIR__ . '/../../runtime');
                                if (! $runtimeBase) {
                                    // fallback to path string if realpath fails (development environment)
                                    $runtimeBase = __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'runtime';
                                    $runtimeBase = str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $runtimeBase);
                                }
                                $logDir = $runtimeBase . DIRECTORY_SEPARATOR . 'logs';
                                if (!is_dir($logDir)) {
                                    @mkdir($logDir, 0777, true);
                                }
                                if (is_dir($logDir) && is_writable($logDir)) {
                                    $line = sprintf("%s\tVIEW_TOKEN_LOOKUP\ttoken=%s\tfound_artifact=%s\n", date('Y-m-d H:i:s'), $token, isset($row['id']) ? $row['id'] : 'null');
                                    @file_put_contents($logDir . DIRECTORY_SEPARATOR . 'log.txt', $line, FILE_APPEND | LOCK_EX);
                                }
                            } catch (\Throwable $_) {}
                        }
                    }
                } catch (\Throwable $_) {
                    // do not let view code break
                }
            }
        ?>
        <a-assets>
                <?php
                    // Force selection logic for artifact 3D model
                    $fallback_model = '/app-dev-hihi/assets/models/artifact_7_1764075731_9d3fe4953d31.glb';
                    $model_src = $fallback_model;
                    $local_path = null;
                    $selected_file = null;

                    // Prepare server document root and project base path for reliable resolution
                    $docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? rtrim(realpath($_SERVER['DOCUMENT_ROOT']), '\\/') : null;
                    // Project root (three levels up -> repository root)
                    $projectRoot = realpath(__DIR__ . '/../../../');

                    // Helper: resolve DB value or search assets folder
                    if (isset($artifact) && !empty($artifact['model_file'])) {
                        $mf = $artifact['model_file'];
                        // Clean common double-prefix issues
                        if (defined('BASE_URL') && $mf && stripos($mf, BASE_URL) === 0) {
                            $mf = substr($mf, strlen(rtrim(BASE_URL, '/')));
                            $mf = ltrim($mf, '/\\');
                        }
                        if (preg_match('#^https?://#i', $mf)) {
                            $model_src = $mf;
                            $selected_file = $mf;
                        } else {
                            $candidate_rel = ltrim($mf, '/\\');
                            // Try resolving relative to project root first
                            $candidate_local = $projectRoot . DIRECTORY_SEPARATOR . str_replace(array('/', '\\'), DIRECTORY_SEPARATOR, $candidate_rel);
                            if ($candidate_local && file_exists($candidate_local)) {
                                $local_path = $candidate_local;
                                $model_src = (defined('BASE_URL') ? rtrim(BASE_URL, '/') : '') . '/' . $candidate_rel;
                                $selected_file = $model_src;
                            } else {
                                // If document root is available, try resolving relative to document root
                                if ($docRoot) {
                                    // If candidate_rel already starts with the project folder name, strip leading slash
                                    $doc_candidate = $docRoot . DIRECTORY_SEPARATOR . ltrim(str_replace(array('/', '\\'), DIRECTORY_SEPARATOR, $candidate_rel), DIRECTORY_SEPARATOR);
                                    if (file_exists($doc_candidate)) {
                                        $local_path = $doc_candidate;
                                        // Build URL relative to web root
                                        $web_rel = str_replace('\\', '/', substr($doc_candidate, strlen($docRoot)));
                                        $web_rel = ltrim($web_rel, '/');
                                        $model_src = '/' . $web_rel;
                                        $selected_file = $model_src;
                                    }
                                }
                                // Not found via DB path; try searching assets/models for artifact_<id> patterns
                                if (isset($artifact['id'])) {
                                    $aid = intval($artifact['id']);
                                    $searchDir = $projectRoot . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'models';
                                    if ($searchDir && is_dir($searchDir)) {
                                        $patterns = ['artifact_' . $aid . '_*.glb', 'artifact_' . $aid . '_*.gltf', 'artifact_' . $aid . '_*.usdz', 'artifact_' . $aid . '_*.fbx', 'artifact_' . $aid . '_*.obj'];
                                        foreach ($patterns as $pat) {
                                            $matches = glob($searchDir . DIRECTORY_SEPARATOR . $pat);
                                            if (!empty($matches)) {
                                                // pick the most recent
                                                usort($matches, function($a,$b){return filemtime($b)-filemtime($a);});
                                                $found = $matches[0];
                                                $local_path = $found;
                                                // Prefer to build a web URL relative to document root if possible
                                                if ($docRoot && strpos($found, $docRoot) === 0) {
                                                    $web_rel = str_replace('\\', '/', substr($found, strlen($docRoot)));
                                                    $web_rel = ltrim($web_rel, '/');
                                                    $model_src = '/' . $web_rel;
                                                } else {
                                                    $rel = str_replace($projectRoot . DIRECTORY_SEPARATOR, '', $found);
                                                    $rel = str_replace('\\','/',$rel);
                                                    $model_src = (defined('BASE_URL') ? rtrim(BASE_URL, '/') : '') . '/' . ltrim($rel, '/');
                                                }
                                                $selected_file = $model_src;
                                                break;
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    } else {
                        // DB empty — attempt search by artifact id
                        if (isset($artifact['id'])) {
                            $aid = intval($artifact['id']);
                            $searchDir = $projectRoot . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'models';
                            if ($searchDir && is_dir($searchDir)) {
                                $patterns = ['artifact_' . $aid . '_*.glb', 'artifact_' . $aid . '_*.gltf', 'artifact_' . $aid . '_*.usdz', 'artifact_' . $aid . '_*.fbx', 'artifact_' . $aid . '_*.obj'];
                                foreach ($patterns as $pat) {
                                    $matches = glob($searchDir . DIRECTORY_SEPARATOR . $pat);
                                    if (!empty($matches)) {
                                        usort($matches, function($a,$b){return filemtime($b)-filemtime($a);});
                                        $found = $matches[0];
                                        $local_path = $found;
                                        // Prefer to build a web URL relative to document root if possible
                                        if ($docRoot && strpos($found, $docRoot) === 0) {
                                            $web_rel = str_replace('\\', '/', substr($found, strlen($docRoot)));
                                            $web_rel = ltrim($web_rel, '/');
                                            $model_src = '/' . $web_rel;
                                        } else {
                                            $rel = str_replace($projectRoot . DIRECTORY_SEPARATOR, '', $found);
                                            $rel = str_replace('\\','/',$rel);
                                            $model_src = (defined('BASE_URL') ? rtrim(BASE_URL, '/') : '') . '/' . ltrim($rel, '/');
                                        }
                                        $selected_file = $model_src;
                                        break;
                                    }
                                }
                            }
                        }
                    }

                    // Final fallback remains the bundled model
                    if (empty($selected_file)) {
                        $model_src = $fallback_model;
                    }

                    // Attempt to resolve $model_src to a server-local path so file_exists checks work
                    if (empty($local_path) && !empty($model_src)) {
                        $resolved_candidate = null;
                        // Absolute HTTP(S) URL -> map path component to document root
                        if (preg_match('#^https?://#i', $model_src)) {
                            $parts = parse_url($model_src);
                            if (!empty($parts['path']) && !empty($docRoot)) {
                                $resolved_candidate = $docRoot . $parts['path'];
                            }
                        } else {
                            // model_src may be a web-root absolute path (/app-dev-hihi/...) or a BASE_URL-prefixed path
                            if (strpos($model_src, '/') === 0 && !empty($docRoot)) {
                                $resolved_candidate = $docRoot . $model_src;
                            } else {
                                // Try mapping relative to BASE_URL if defined
                                if (defined('BASE_URL') && BASE_URL) {
                                    $b = rtrim(BASE_URL, '/');
                                    if (stripos($model_src, $b) === 0) {
                                        $rel = substr($model_src, strlen($b));
                                        $rel = '/' . ltrim($rel, '/');
                                        if (!empty($docRoot)) {
                                            $resolved_candidate = $docRoot . $rel;
                                        }
                                    }
                                }
                                // fallback: relative to project root
                                if (empty($resolved_candidate) && !empty($projectRoot)) {
                                    $resolved_candidate = $projectRoot . DIRECTORY_SEPARATOR . ltrim(str_replace('/', DIRECTORY_SEPARATOR, $model_src), DIRECTORY_SEPARATOR);
                                }
                            }
                        }

                        if (!empty($resolved_candidate) && file_exists($resolved_candidate)) {
                            $local_path = $resolved_candidate;
                        }
                    }

                    // Use file mtime in asset id to bust A-Frame cache when file changes
                    $asset_suffix = '';
                    if (!empty($local_path) && file_exists($local_path)) {
                        $asset_suffix = '_' . filemtime($local_path);
                    } else {
                        $asset_suffix = '_' . time();
                    }
                    $asset_id = 'artifactModel_' . (isset($artifact['id']) ? intval($artifact['id']) : 'na') . $asset_suffix;
                ?>
                <a-asset-item id="<?php echo htmlspecialchars($asset_id, ENT_QUOTES); ?>" src="<?php echo htmlspecialchars($model_src, ENT_QUOTES); ?>?v=<?php echo time(); ?>" crossorigin="anonymous"></a-asset-item>
                <a-asset-item id="studentModel" src="/app-dev-hihi/uniformed+student+3d+model.glb?v=<?php echo time(); ?>" crossorigin="anonymous"></a-asset-item>
                <a-asset-item id="womanFashionModel" src="/app-dev-hihi/woman+fashion+outfit+3d+model.glb?v=<?php echo time(); ?>" crossorigin="anonymous"></a-asset-item>
        </a-assets>
        <!-- (Removed NFT block for now) Use pattern marker below for reliable testing. -->

        <!-- Marker fallback for quick testing using a pattern file (pattern-hiro.patt) -->
        <a-marker id="pattern-marker" type="pattern" url="/app-dev-hihi/pattern-hiro.patt" min-confidence="0.5">
                <a-entity id="ar-model-marker"
                    gltf-model="#<?php echo htmlspecialchars($asset_id, ENT_QUOTES); ?>"
                      crossorigin="anonymous"
                      visible="false"
                      scale="1 1 1"
                      position="0 0 0"
                      animation-mixer
                      shadow
                      class="clickable"
                      >
                </a-entity>
                
                <!-- Additional models: student uniform and woman fashion outfit -->
                <a-entity id="student-model"
                    gltf-model="#studentModel"
                    crossorigin="anonymous"
                    visible="false"
                    scale="2 2 2"
                    position="-2.5 0 0"
                    rotation="0 300 0"
                    animation-mixer
                    shadow
                    class="clickable interactable"
                    >
                </a-entity> 
                <a-entity id="woman-fashion-model"
                    gltf-model="#womanFashionModel"
                    crossorigin="anonymous"
                    visible="false"
                    scale="2 2 2"
                    position="-2 0 0"
                    rotation="0 300 0"
                    animation-mixer
                    shadow
                    class="clickable interactable"
                    >
                </a-entity>
                
                <!-- Green fallback ball (hidden until marker is found) -->
                <a-sphere id="green-ball" class="avocado-fallback interactable" radius="0.6" color="#4CAF50" position="0 0.6 0" scale="1 1 1" visible="false"></a-sphere>
                <a-cylinder class="avocado-fallback interactable" radius="0.28" height="0.4" color="#2E7D32" position="0 0.25 0" rotation="0 0 0" visible="false"></a-cylinder>

                <!-- In-scene UI placed above the ball: a simple panel with text and a clickable button -->
                <a-entity id="ball-ui" position="0 1.1 0" visible="false">
                    <a-plane id="ball-panel" width="1.2" height="0.6" color="#ffffff" opacity="0" position="0 0 0"></a-plane>
                    <a-text id="ball-text" value="Explain this artifact" color="#000" align="center" width="1.0" position="0 0.12 0.01"></a-text>
                    <a-plane id="ball-btn" class="interactable" width="0.8" height="0.2" color="#1976D2" opacity="0" position="0 -0.18 0.01" radius="0.02"></a-plane>
                    <a-text id="ball-btn-text" value="Ask AI" color="#fff" align="center" width="0.8" position="0 -0.18 0.02"></a-text>
                </a-entity>
        </a-marker>

        <a-entity camera></a-entity>

        <!-- Mouse/touch cursor that targets elements with `.interactable` class -->
        <a-entity cursor="rayOrigin: mouse" raycaster="objects: .interactable; showLine: false"></a-entity>

    </a-scene>

    <script>
        // Debug helpers: log asset/model load and errors to the console
        (function () {
            var asset = document.querySelector('#<?php echo htmlspecialchars($asset_id, ENT_QUOTES); ?>');
            var entity = document.querySelector('#ar-model-marker');

            if (asset) {
                asset.addEventListener('loaded', function () {
                    console.log('Asset loaded: #' + '<?php echo htmlspecialchars($asset_id, ENT_QUOTES); ?>');
                });
                asset.addEventListener('error', function (e) {
                    console.error('Asset load error for #' + '<?php echo htmlspecialchars($asset_id, ENT_QUOTES); ?>', e);
                });
            }

            if (entity) {
                entity.addEventListener('model-loaded', function (e) {
                    console.log('Model entity loaded:', e);
                });
                entity.addEventListener('model-error', function (e) {
                    console.error('Model entity error:', e);
                });
            }

            // Also log when the underlying THREE object is attached (timeout to allow async)
            setTimeout(function () {
                var ent = document.querySelector('#ar-model-marker');
                if (ent && ent.getObject3D) {
                    var obj = ent.getObject3D('mesh') || ent.getObject3D('gltf');
                    console.log('getObject3D at startup:', !!obj, obj || '(none yet)');
                }
            }, 2000);
        })();
    </script>

    <!-- On-screen debug banner -->
    <div id="debug-banner" style="position:fixed;left:8px;bottom:8px;z-index:2000;background:rgba(0,0,0,0.7);color:#fff;padding:8px 12px;border-radius:6px;font-size:13px;max-width:320px;">
        <div><strong>AR Debug</strong></div>
        <div id="dbg-asset">Asset: waiting...</div>
        <div id="dbg-model">Model: waiting...</div>
        <div id="dbg-marker">Marker: unknown</div>
    </div>

    <?php
        // Server-side debug helper to diagnose why fallback is used
        $dbg_artifact_id = isset($artifact['id']) ? intval($artifact['id']) : null;
        $dbg_model_file_db = isset($artifact['model_file']) ? $artifact['model_file'] : null;
        $dbg_model_src = isset($model_src) ? $model_src : null;
        $dbg_local_path = isset($local_path) ? $local_path : null;
        $dbg_file_exists = ($dbg_local_path && file_exists($dbg_local_path));
        // list available model files in assets/models
        $dbg_assets_dir = (isset($projectRoot) ? $projectRoot : realpath(__DIR__ . '/../../../')) . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'models';
        $dbg_assets_list = [];
        if ($dbg_assets_dir && is_dir($dbg_assets_dir)) {
            $entries = scandir($dbg_assets_dir);
            foreach ($entries as $e) {
                if ($e === '.' || $e === '..') continue;
                $dbg_assets_list[] = $e;
            }
        }
    ?>

    <div id="server-ar-debug" style="position:fixed; left:8px; bottom:200px; z-index:3000; background:rgba(255,255,255,0.95); color:#111; padding:10px; border-radius:8px; box-shadow:0 6px 20px rgba(0,0,0,0.15); max-width:520px; font-size:12px;">
        <div style="font-weight:700; margin-bottom:6px;">Server AR Debug (detailed)</div>
        <div><strong>Artifact id:</strong> <?php echo $dbg_artifact_id !== null ? $dbg_artifact_id : '<em>NULL</em>'; ?></div>
        <div><strong>DB model_file:</strong> <?php echo $dbg_model_file_db ? htmlspecialchars($dbg_model_file_db, ENT_QUOTES) : '<em>NULL</em>'; ?></div>
        <div><strong>Resolved model_src:</strong> <?php echo $dbg_model_src ? htmlspecialchars($dbg_model_src, ENT_QUOTES) : '<em>NULL</em>'; ?></div>
        <div><strong>Local path resolved:</strong> <?php echo $dbg_local_path ? htmlspecialchars($dbg_local_path, ENT_QUOTES) : '<em>NULL</em>'; ?></div>
        <div><strong>Local file exists:</strong> <?php echo $dbg_file_exists ? '<span style="color:green">yes</span>' : '<span style="color:red">no</span>'; ?></div>
        <div style="margin-top:8px;"><strong>assets/models files:</strong></div>
        <div style="max-height:120px; overflow:auto; border:1px solid #eee; padding:6px; border-radius:6px; background:#fafafa;">
            <?php if (!empty($dbg_assets_list)): ?>
                <?php foreach ($dbg_assets_list as $f): ?>
                    <div style="font-family:monospace; font-size:11px;">- <?php echo htmlspecialchars($f, ENT_QUOTES); ?></div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="color:#666;">(no files found)</div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Update the on-screen debug banner from existing listeners
        (function () {
            var asset = document.querySelector('#<?php echo htmlspecialchars($asset_id, ENT_QUOTES); ?>');
            var entity = document.querySelector('#ar-model-marker');
            var dbgAsset = document.querySelector('#dbg-asset');
            var dbgModel = document.querySelector('#dbg-model');
            var dbgMarker = document.querySelector('#dbg-marker');

            if (asset) {
                asset.addEventListener('loaded', function () {
                    console.log('Asset loaded: #' + '<?php echo htmlspecialchars($asset_id, ENT_QUOTES); ?>');
                    dbgAsset.textContent = 'Asset: loaded';
                });
                asset.addEventListener('error', function (e) {
                    console.error('Asset load error for #' + '<?php echo htmlspecialchars($asset_id, ENT_QUOTES); ?>', e);
                    dbgAsset.textContent = 'Asset: load error';
                });
            }

            if (entity) {
                entity.addEventListener('model-loaded', function (e) {
                    console.log('Model entity loaded:', e);
                    dbgModel.textContent = 'Model: loaded';
                });
                entity.addEventListener('model-error', function (e) {
                    console.error('Model entity error:', e);
                    dbgModel.textContent = 'Model: error';
                });
            }

            // Marker found/lost (update banner)
            var marker = document.querySelector('#pattern-marker');
            var markerOverlay = document.querySelector('#marker-overlay');
            if (marker) {
                marker.addEventListener('markerFound', function () {
                    dbgMarker.textContent = 'Marker: FOUND';
                    // hide the overlay when marker is detected
                    if (markerOverlay) markerOverlay.style.display = 'none';
                });
                marker.addEventListener('markerLost', function () {
                    dbgMarker.textContent = 'Marker: LOST';
                    // show the overlay when marker is lost
                    if (markerOverlay) markerOverlay.style.display = 'flex';
                });
            }

            // Also update debug-model visibility state
            var dbgEnt = document.querySelector('#debug-model');
            if (dbgEnt) {
                dbgEnt.addEventListener('model-loaded', function () {
                    // make sure it's visible
                    dbgEnt.setAttribute('visible', 'true');
                });
            }
        })();
    </script>

    <!-- DEBUG: Show model file as image to verify path and CORS -->
    <div style="position:relative;z-index:1000;background:#fff;">
        <p style="font-size:14px;color:#333;">Model file test (should show a broken image icon if not accessible):</p>
        <img src="<?php echo htmlspecialchars($model_src, ENT_QUOTES); ?>?v=<?php echo time(); ?>" style="width:200px;height:auto;border:1px solid #ccc;" onerror="this.style.border='2px solid red'" />
        <p style="font-size:12px;color:#666;word-break:break-all;">URL: <?php echo htmlspecialchars($model_src . '?v=' . time(), ENT_QUOTES); ?></p>
    </div>

    <!-- UI overlay (above AR canvas) -->
    <div id="ui-root">
        <!-- Dashed overlay prompting user to "Scan the marker"; hidden when marker is detected -->
        <div id="marker-overlay" role="status" aria-live="polite">
            <div class="marker-overlay-text">Scan the marker</div>
        </div>
        <button id="ask-ai-btn" class="floating-btn" style="display:none;">Explain this artifact to me</button>
        <button id="ask-nlp-btn" class="floating-btn" style="display:none;margin-left:8px;">Explain this artifact to me (NLP)</button>

        <div id="ai-panel" class="ai-panel" aria-hidden="true">
            <div class="ai-header">
                <button id="close-ai" class="close-btn">×</button>
                <div class="mode-icons">
                    <div class="mode-icon">🤖</div>
                    <div class="mode-icon">📖</div>
                    <div class="mode-icon">🔊</div>
                    <div class="mode-icon active">💬</div>
                </div>
                <span class="mode-label">Mode</span>
                <h3>AI Assistant</h3>
            </div>
            <div id="ai-content" class="ai-content">
                <p class="placeholder">Ask the AI about the object.</p>
            </div>
            <div class="ai-actions">
                <button id="narrate-btn" class="btn">🔊 Narrate</button>
            </div>
        </div>
        <div id="nlp-panel" class="ai-panel" aria-hidden="true">
            <div class="ai-header">
                <button id="close-nlp" class="close-btn">×</button>
            </div>
            <div id="nlp-content" class="ai-content">
                <p class="placeholder">Press the NLP button to fetch an explanation from your local NLP service.</p>
            </div>
        </div>
    </div>

    <script>
        // Expose base url to JS
        const BASE_URL = '<?php echo BASE_URL; ?>';
    </script>
    <script>
        // AI Assistant: fetch simplified artifact description and render into the AI panel
        (function () {
            const simplifierBase = (typeof window.SIMPLIFIER_BASE_URL !== 'undefined' && window.SIMPLIFIER_BASE_URL) ? window.SIMPLIFIER_BASE_URL : 'http://127.0.0.1:8000';

            function hideServerDebug() {
                try {
                    const el = document.getElementById('server-ar-debug');
                    if (el) el.style.display = 'none';
                } catch (e) {}
            }

            function renderAIContent(data) {
                const container = document.getElementById('ai-content');
                if (!container) return;
                const title = data.title || 'Artifact';
                const simplified = data.simplified || '';
                const original = data.original || '';
                const source = data._source || data.source || 'unknown';

                function sanitizeSimplifiedText(s) {
                    if (!s) return '';
                    s = s.replace(/\r/g, '\n');
                    const lines = s.split('\n').map(l => (l || '').trim());
                    const instrRe = /^(?:prompt|instructions?|paraphrase|rewrite|summari?z|simplify|explain|use simple|use plain|assistant|you are|be concise|translate|preserve the meaning|keep the meaning|write in|use bullet|format)\b[:\-–—]?/i;
                    let i = 0;
                    while (i < lines.length) {
                        const L = lines[i];
                        if (!L) { i++; continue; }
                        if (instrRe.test(L)) { i++; continue; }
                        if (/^[\:\-–—\u2013\u2014]+$/.test(L)) { i++; continue; }
                        if (L.length < 80 && L.endsWith(':')) { i++; continue; }
                        // line looks like content -> stop
                        break;
                    }
                    const remaining = lines.slice(i).join('\n').trim();
                    return remaining.replace(/^[\:\-–—\s]+/, '').trim();
                }

                container.innerHTML = '';

                const titleEl = document.createElement('div');
                titleEl.style.fontWeight = '700';
                titleEl.style.marginBottom = '8px';
                titleEl.textContent = title;

                const simpEl = document.createElement('div');
                simpEl.id = 'ai-simplified';
                simpEl.style.marginBottom = '12px';
                const sanitizedSimplified = sanitizeSimplifiedText(simplified || original || '');
                simpEl.innerHTML = '<div style="color:#222;">' + escapeHtml(sanitizedSimplified) + '</div>';

                const origEl = document.createElement('div');
                origEl.id = 'ai-original';
                origEl.style.display = 'none';
                origEl.style.marginBottom = '12px';
                origEl.innerHTML = '<div style="color:#444;font-size:13px">' + escapeHtml(original) + '</div>';

                const actions = document.querySelector('.ai-actions');
                // add toggle button
                let toggleBtn = document.getElementById('toggle-original-btn');
                if (!toggleBtn) {
                    toggleBtn = document.createElement('button');
                    toggleBtn.id = 'toggle-original-btn';
                    toggleBtn.className = 'btn';
                    toggleBtn.style.padding = '6px 8px';
                    toggleBtn.textContent = 'Show original';
                    toggleBtn.onclick = function () {
                        if (origEl.style.display === 'none') {
                            origEl.style.display = 'block';
                            toggleBtn.textContent = 'Hide original';
                        } else {
                            origEl.style.display = 'none';
                            toggleBtn.textContent = 'Show original';
                        }
                    };
                    actions.insertBefore(toggleBtn, actions.firstChild);
                }

                // hook narrate button
                const narrateBtn = document.getElementById('narrate-btn');
                if (narrateBtn) {
                    narrateBtn.onclick = function () {
                            try {
                                if ('speechSynthesis' in window) {
                                    window.speechSynthesis.cancel();
                                    const u = new SpeechSynthesisUtterance(sanitizedSimplified || original || 'No description available');
                                    window.speechSynthesis.speak(u);
                                } else {
                                    alert('Speech synthesis not supported in this browser');
                                }
                            } catch (e) { console.warn(e); }
                        };
                }

                container.appendChild(titleEl);
                container.appendChild(simpEl);
                container.appendChild(origEl);
                // show small source badge and debug JSON toggle
                const meta = document.createElement('div');
                meta.style.marginTop = '8px';
                meta.style.fontSize = '12px';
                meta.style.color = '#666';
                meta.innerHTML = `<div>Source: <strong>${escapeHtml(String(source))}</strong></div>`;

                const dbgToggle = document.createElement('button');
                dbgToggle.style.marginLeft = '8px';
                dbgToggle.className = 'btn';
                dbgToggle.textContent = 'Show response JSON';
                const dbgPre = document.createElement('pre');
                dbgPre.style.display = 'none';
                dbgPre.style.maxHeight = '180px';
                dbgPre.style.overflow = 'auto';
                dbgPre.style.background = '#f6f6f6';
                dbgPre.style.padding = '8px';
                dbgPre.style.borderRadius = '6px';
                dbgPre.textContent = JSON.stringify(data, null, 2);
                dbgToggle.onclick = function () {
                    if (dbgPre.style.display === 'none') {
                        dbgPre.style.display = 'block';
                        dbgToggle.textContent = 'Hide response JSON';
                    } else {
                        dbgPre.style.display = 'none';
                        dbgToggle.textContent = 'Show response JSON';
                    }
                };
                meta.appendChild(dbgToggle);
                container.appendChild(meta);
                container.appendChild(dbgPre);

                // open the panel
                const panel = document.getElementById('ai-panel');
                if (panel) panel.classList.add('open');
                // ensure aria-hidden toggled
                if (panel) panel.setAttribute('aria-hidden', 'false');
            }

            function escapeHtml(s) {
                if (!s) return '';
                return s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
            }

            async function fetchArtifactSimplifiedById(id) {
                try {
                    const url = `${simplifierBase}/artifact/${encodeURIComponent(id)}/simplify`;
                    const resp = await fetch(url, { method: 'GET' });
                    if (!resp.ok) {
                        const txt = await resp.text();
                        console.warn('Simplifier returned error', txt);
                        return null;
                    }
                    return await resp.json();
                } catch (e) {
                    console.warn('Error calling simplifier', e);
                    return null;
                }
            }

            async function fetchSimplifiedFallback(text) {
                try {
                    const url = `${simplifierBase}/simplify`;
                    const resp = await fetch(url, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ text: text }) });
                    if (!resp.ok) return null;
                    return await resp.json();
                } catch (e) { return null; }
            }

            // orchestrator: hide verbose debug and fetch simplified text
            async function initAssistant() {
                hideServerDebug();
                // prefer dataset on body if available
                const bodyAid = document.body ? document.body.dataset.artifactId : undefined;
                const aid = (typeof bodyAid !== 'undefined' && bodyAid !== '') ? bodyAid : ((typeof window.ARTIFACT_ID !== 'undefined') ? window.ARTIFACT_ID : null);
                if (aid) {
                    const data = await fetchArtifactSimplifiedById(aid);
                    if (data) {
                        renderAIContent(data);
                        return;
                    }
                }

                // fallback: extract description from page DOM (preferred) then window variable
                let desc = '';
                try {
                    const el = document.querySelector('.description-section');
                    if (el) {
                        desc = (el.innerText || el.textContent || '').trim();
                    }
                } catch (e) { desc = ''; }
                if ((!desc || desc.length < 10) && typeof window.ARTIFACT_DESCRIPTION !== 'undefined') {
                    desc = window.ARTIFACT_DESCRIPTION || '';
                }

                if (desc && desc.length > 10) {
                    const r = await fetchSimplifiedFallback(desc);
                    if (r && (r.simplified || r.original)) {
                        renderAIContent({ title: (window.ARTIFACT_TITLE || 'Artifact'), original: desc, simplified: r.simplified || r.original, model: r.model, time_ms: r.time_ms });
                        return;
                    }
                }

                // Nothing found: show placeholder
                const container = document.getElementById('ai-content');
                if (container) container.innerHTML = '<p class="placeholder">No artifact description available to simplify.</p>';
            }

            // wire up close button
            document.addEventListener('DOMContentLoaded', () => {
                const closeBtn = document.getElementById('close-ai');
                if (closeBtn) closeBtn.onclick = function () {
                    const panel = document.getElementById('ai-panel');
                    if (panel) {
                        panel.classList.remove('open');
                        panel.setAttribute('aria-hidden', 'true');
                    }
                };

                // initialize assistant (non-blocking)
                initAssistant();
            });
        })();
    </script>
    <script>
        // If the server-side view provides an artifact historical_context, expose it to the page
        // so the client-side AI prompt can use it. If not present, the value will be an empty string.
        window.ARTIFACT_DESCRIPTION = <?php echo isset($artifact['historical_context']) ? json_encode($artifact['historical_context']) : '""'; ?>;
        // Artifact id (optional) passed from server via ?id=123
        window.ARTIFACT_ID = <?php echo isset($artifact_id) ? json_encode($artifact_id) : 'null'; ?>;
    </script>
    <script>
        // Create a short-lived signed token server-side to authorize AI requests from this page.
        // This uses the APP_API_SECRET environment variable (set on the server) to generate
        // an HMAC signature. The signature is valid for a short window (2 minutes).
        <?php
            $aiReqToken = null;
            $aiReqTs = time();
            $appSecret = getenv('APP_API_SECRET');
            if ($appSecret) {
                $payload = (isset($artifact_id) ? $artifact_id : '') . '|' . $aiReqTs;
                $aiReqToken = hash_hmac('sha256', $payload, $appSecret);
            }
        ?>
        window.AI_REQ_TOKEN = <?php echo $aiReqToken ? json_encode($aiReqToken) : 'null'; ?>;
        window.AI_REQ_TS = <?php echo json_encode($aiReqTs); ?>;
    </script>
    <script>
        // Toggle model/fallback visibility when the pattern marker is found/lost
        document.addEventListener('DOMContentLoaded', () => {
            const marker = document.querySelector('#pattern-marker');
            const ball = document.querySelector('#green-ball');
            const model = document.querySelector('#ar-model-marker');
            const overlay = document.querySelector('#marker-overlay');
            const dbgModel = document.querySelector('#dbg-model');
            // ensure overlay is visible initially (in case script runs after render)
            if (overlay) overlay.style.display = 'flex';

            // helper to wait until the underlying three.js object is attached
            function waitForModelObject(entity, startTs, timeoutMs = 10000) {
                return new Promise((resolve, reject) => {
                    const start = startTs || performance.now();
                    const interval = 100; // ms
                    let elapsed = 0;
                    const t = setInterval(() => {
                        // check common object names used by GLTF loader
                        const obj = (entity && entity.getObject3D) ? (entity.getObject3D('mesh') || entity.getObject3D('gltf') || entity.getObject3D('scene')) : null;
                        if (obj) {
                            clearInterval(t);
                            resolve((performance.now() - start) / 1000);
                            return;
                        }
                        elapsed += interval;
                        if (elapsed >= timeoutMs) {
                            clearInterval(t);
                            reject(new Error('timeout waiting for model object'));
                        }
                    }, interval);
                });
            }

            if (marker && model) {
                marker.addEventListener('markerFound', () => {
                    // record time when marker is found
                    const foundTs = performance.now();
                    // show the GLB model, hide the fallback ball and overlay
                    try {
                        model.setAttribute('visible', 'true');
                    } catch (e) { /* ignore if attribute fails */ }
                    
                    // Show additional models
                    try {
                        const studentModel = document.getElementById('student-model');
                        const womanModel = document.getElementById('woman-fashion-model');
                        if (studentModel) studentModel.setAttribute('visible', 'true');
                        if (womanModel) womanModel.setAttribute('visible', 'true');
                    } catch (e) { /* ignore */ }
                    
                    if (ball) ball.setAttribute('visible', 'false');
                    if (overlay) overlay.style.display = 'none';

                    // Show NLP and AI buttons when marker is visible
                    try {
                        const nlpBtn = document.getElementById('ask-nlp-btn');
                        const aiBtn = document.getElementById('ask-ai-btn');
                        if (nlpBtn) nlpBtn.style.display = '';
                        if (aiBtn) aiBtn.style.display = '';
                    } catch (e) {}

                    // show immediate status in the on-screen debug banner
                    if (dbgModel) dbgModel.textContent = 'Model: loading...';

                    // wait until the model's three.js mesh is attached and log elapsed time
                    waitForModelObject(model, foundTs, 10000).then((seconds) => {
                        console.log('AR: model appeared ', seconds.toFixed(3), 's after markerFound');
                        if (dbgModel) dbgModel.textContent = 'Model: attached after ' + seconds.toFixed(3) + 's';
                    }).catch((err) => {
                        console.warn('AR: model did not attach within timeout after markerFound');
                        if (dbgModel) dbgModel.textContent = 'Model: attach timeout';
                    });
                });

                marker.addEventListener('markerLost', () => {
                    // hide the GLB model when marker is lost and show overlay
                    try {
                        model.setAttribute('visible', 'false');
                    } catch (e) { /* ignore */ }
                    
                    // Hide additional models
                    try {
                        const studentModel = document.getElementById('student-model');
                        const womanModel = document.getElementById('woman-fashion-model');
                        if (studentModel) studentModel.setAttribute('visible', 'false');
                        if (womanModel) womanModel.setAttribute('visible', 'false');
                    } catch (e) { /* ignore */ }
                    
                    if (ball) ball.setAttribute('visible', 'false');
                    if (overlay) overlay.style.display = 'flex';

                    // Hide NLP and AI buttons and close any open panels when marker is lost
                    try {
                        const nlpBtn = document.getElementById('ask-nlp-btn');
                        const aiBtn = document.getElementById('ask-ai-btn');
                        if (nlpBtn) nlpBtn.style.display = 'none';
                        if (aiBtn) aiBtn.style.display = 'none';
                        const nlpPanel = document.getElementById('nlp-panel');
                        const aiPanel = document.getElementById('ai-panel');
                        if (nlpPanel) { nlpPanel.classList.remove('open'); nlpPanel.setAttribute('aria-hidden','true'); }
                        if (aiPanel) { aiPanel.classList.remove('open'); aiPanel.setAttribute('aria-hidden','true'); }
                    } catch (e) {}

                    if (dbgModel) dbgModel.textContent = 'Model: hidden';
                });
            }
        });
    </script>
    <script>
        // NLP button/panel: fetch simplified explanation from local NLP service
        (function () {
            const simplifierBase = (typeof window.SIMPLIFIER_BASE_URL !== 'undefined' && window.SIMPLIFIER_BASE_URL) ? window.SIMPLIFIER_BASE_URL : 'http://127.0.0.1:8000';

            function sanitizeSimplified(s) {
                if (!s) return '';
                try {
                    const prefixRe = /^(?:\s*[:\-–—]\s*)?(?:Paraphrase(?: the following)?|Rewrite(?: the following)?|Summarize(?: the following)?|Explain(?: the following)?|Simplify(?: the following)?)[\s\S]*?[\.\:\n]\s*/i;
                    s = s.replace(prefixRe, '');
                } catch (e) { }
                s = s.replace(/^[:\-–—\s]+/, '').trim();
                return s;
            }

            async function fetchNlpForArtifact(id) {
                try {
                    const url = `${simplifierBase}/artifact/${encodeURIComponent(id)}/simplify`;
                    const resp = await fetch(url, { method: 'GET' });
                    if (!resp.ok) return null;
                    return await resp.json();
                } catch (e) { console.warn('NLP fetch error', e); return null; }
            }

            async function showNlpPanel() {
                const aid = (document.body && document.body.dataset && document.body.dataset.artifactId) ? document.body.dataset.artifactId : (typeof window.ARTIFACT_ID !== 'undefined' ? window.ARTIFACT_ID : null);
                const panel = document.getElementById('nlp-panel');
                const content = document.getElementById('nlp-content');
                if (!panel || !content) return;
                content.innerHTML = '<p class="placeholder">Loading…</p>';
                panel.classList.add('open');
                panel.setAttribute('aria-hidden', 'false');

                let data = null;
                if (aid) data = await fetchNlpForArtifact(aid);
                if (!data) {
                    // fallback to page description or artifact description variable
                    let desc = '';
                    try { const el = document.querySelector('.description-section'); if (el) desc = (el.innerText || el.textContent || '').trim(); } catch (e) { desc = ''; }
                    if ((!desc || desc.length < 10) && typeof window.ARTIFACT_DESCRIPTION !== 'undefined') desc = window.ARTIFACT_DESCRIPTION || '';
                    if (desc && desc.length > 10) {
                        try {
                            const resp = await fetch(`${simplifierBase}/simplify`, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ text: desc }) });
                            if (resp.ok) data = await resp.json();
                        } catch (e) { }
                    }
                }

                if (!data) {
                    content.innerHTML = '<p class="placeholder">NLP service unreachable or no description available.</p>';
                    return;
                }

                const simplified = (data.simplified || data.text || data.result || '') + '';
                const original = (data.original || data.text_original || '') + '';

                function sanitizeSimplifiedText(s) {
                    if (!s) return '';
                    s = s.replace(/\r/g, '\n');
                    const lines = s.split('\n').map(l => (l || '').trim());
                    const instrRe = /^(?:prompt|instructions?|paraphrase|rewrite|summari?z|simplify|explain|use simple|use plain|assistant|you are|be concise|translate|preserve the meaning|keep the meaning|write in|use bullet|format)\b[:\-–—]?/i;
                    let i = 0;
                    while (i < lines.length) {
                        const L = lines[i];
                        if (!L) { i++; continue; }
                        if (instrRe.test(L)) { i++; continue; }
                        if (/^[\:\-–—\u2013\u2014]+$/.test(L)) { i++; continue; }
                        if (L.length < 80 && L.endsWith(':')) { i++; continue; }
                        break;
                    }
                    const remaining = lines.slice(i).join('\n').trim();
                    return remaining.replace(/^[\:\-–—\s]+/, '').trim();
                }

                const sanitized = sanitizeSimplifiedText(simplified || original || '');

                content.innerHTML = '';
                
                // Create wrapper for explanation with narrate button
                const wrapper = document.createElement('div');
                wrapper.style.position = 'relative';
                
                const simpEl = document.createElement('div');
                simpEl.className = 'nlp-explanation';
                simpEl.textContent = sanitized || 'No simplified text returned.';
                
                // Create narrate button with icon only
                const narrBtn = document.createElement('button');
                narrBtn.id = 'nlp-narrate-icon-btn';
                narrBtn.innerHTML = '🔊';
                narrBtn.title = 'Narrate';
                narrBtn.onclick = function() {
                    try {
                        if ('speechSynthesis' in window) {
                            window.speechSynthesis.cancel();
                            const utterance = new SpeechSynthesisUtterance(sanitized || original || 'No text available');
                            window.speechSynthesis.speak(utterance);
                            console.log('🔊 Narration started');
                        } else {
                            alert('Speech synthesis not supported');
                        }
                    } catch (e) { console.warn('Narration error:', e); }
                };
                
                simpEl.appendChild(narrBtn);
                wrapper.appendChild(simpEl);
                content.appendChild(wrapper);
            }

            document.addEventListener('DOMContentLoaded', () => {
                const btn = document.getElementById('ask-nlp-btn');
                const close = document.getElementById('close-nlp');
                if (btn) {
                    // Do not show the NLP button until a marker is detected.
                    btn.addEventListener('click', showNlpPanel);
                }
                if (close) close.addEventListener('click', function () {
                    const p = document.getElementById('nlp-panel');
                    if (p) { p.classList.remove('open'); p.setAttribute('aria-hidden','true'); }
                });
            });
        })();
    </script>
    <script src="/app-dev-hihi/assets/js/ar.js?v=<?php echo time(); ?>"></script>
</body>
</html>