// assets/js/ar.js
// Handles model clicks, AI fetch, and narration animation

document.addEventListener('DOMContentLoaded', function () {
    const askBtn = document.getElementById('ask-ai-btn');
    const aiPanel = document.getElementById('ai-panel');
    const aiContent = document.getElementById('ai-content');
    const closeAi = document.getElementById('close-ai');
    const narrateBtn = document.getElementById('narrate-btn');

    // Ensure the AI panel is hidden initially to avoid being visible off-screen
    try { if (aiPanel) aiPanel.style.display = 'none'; } catch (e) {}

    // Create a small debug banner within `#ui-root` to show fetched historical_context
    var debugBanner = null;
    try {
        var uiRoot = document.getElementById('ui-root');
        if (uiRoot) {
            debugBanner = document.createElement('div');
            debugBanner.id = 'ai-prompt-debug';
            debugBanner.style.position = 'fixed';
            debugBanner.style.right = '12px';
            debugBanner.style.bottom = '12px';
            debugBanner.style.zIndex = 12000;
            debugBanner.style.maxWidth = '320px';
            debugBanner.style.background = 'rgba(0,0,0,0.7)';
            debugBanner.style.color = '#fff';
            debugBanner.style.padding = '8px 10px';
            debugBanner.style.borderRadius = '6px';
            debugBanner.style.fontSize = '12px';
            debugBanner.style.fontFamily = 'Arial, sans-serif';
            debugBanner.innerText = 'AI debug: idle';
            debugBanner.style.whiteSpace = 'pre-wrap';
            uiRoot.appendChild(debugBanner);
        }
    } catch (e) {
        console.warn('Failed to create debug banner', e);
    }

    // Find A-Frame model entity — support NFT (`#ar-model`) or marker fallback (`#ar-model-marker`)
    const scene = document.querySelector('a-scene');
    let modelEl = document.querySelector('#ar-model') || document.querySelector('#ar-model-marker');

    if (!modelEl) {
        console.warn('AR model element not found (looked for #ar-model and #ar-model-marker)');
        // still continue; marker events should still control the floating button
    }

    // If there is a fallback primitive inside the model entity, hide it when GLTF finishes loading
    (function handleFallback() {
        var fallbacks = modelEl.querySelectorAll('.avocado-fallback');
        if (!fallbacks || !fallbacks.length) return;

        function hideFallback() {
            fallbacks.forEach(function(f){ f.setAttribute('visible', 'false'); });
        }

        function showFallback() {
            fallbacks.forEach(function(f){ f.setAttribute('visible', 'true'); });
        }

        // Initially ensure fallbacks are visible
        showFallback();

        // When the model is loaded, hide the fallback geometry
        modelEl.addEventListener('model-loaded', function () {
            hideFallback();
        });

        // If model fails to load within a few seconds, keep fallback visible (nothing to do)
        // If model emits an error event, leave fallback visible and log URL for debugging
        modelEl.addEventListener('model-error', function (evt) {
            try {
                const src = modelEl.getAttribute('gltf-model') || modelEl.getAttribute('src');
                console.warn('GLTF model failed to load; keeping fallback visible. model src=', src, ' event=', evt);
            } catch (e) {
                console.warn('GLTF model failed to load; keeping fallback visible');
            }
        });
    })();

    // Rotation will be started when the marker is found and stopped when lost.

    // Ensure model is clickable via raycaster (touch friendly)
    modelEl.classList.add('interactable');

    // When model is clicked/tapped
    if (modelEl) {
        modelEl.addEventListener('click', function (evt) {
            if (askBtn) {
                // Show Ask AI button
                askBtn.style.display = 'block';
                askBtn.classList.add('show');
                // Build and store a prompt using the artifact description when available
                askBtn.dataset.prompt = buildPrompt();
            }
        });
    }

    // Also ensure any individual fallback or primitive marked `.interactable` shows the Ask AI button
    const interactableEls = document.querySelectorAll('.interactable');
    interactableEls.forEach(function (el) {
        // Avoid attaching twice if listener is on the parent modelEl
        if (el === modelEl) return;
        el.addEventListener('click', function () {
            if (!askBtn) return;
            askBtn.style.display = 'block';
            askBtn.classList.add('show');
            askBtn.dataset.prompt = buildPrompt();
        });
    });

    // In-scene UI: panel, text and button that appear above the green ball
    const ballUi = modelEl.querySelector('#ball-ui') || document.querySelector('#ball-ui');
    const ballBtn = modelEl.querySelector('#ball-btn') || document.querySelector('#ball-btn');
    const ballText = modelEl.querySelector('#ball-text') || document.querySelector('#ball-text');
    const greenBall = document.querySelector('#green-ball');

    // Helper to show in-scene UI near the ball
    function showBallUi() {
        if (!ballUi) return;
        // make visible
        ballUi.setAttribute('visible', 'true');
        // small scale pulse for feedback
        ballUi.setAttribute('animation__pop', {
            property: 'scale',
            to: '1.05 1.05 1.05',
            dur: 200,
            dir: 'alternate',
            easing: 'easeInOutQuad',
            loop: 1
        });
        // also show the overlay Ask AI button for accessibility
        if (askBtn) {
            askBtn.style.display = 'block';
            askBtn.classList.add('show');
        }
    }

    function hideBallUi() {
        if (!ballUi) return;
        ballUi.setAttribute('visible', 'false');
    }

    // When green ball itself is clicked, show in-scene UI
    if (greenBall) {
        greenBall.addEventListener('click', function () {
            showBallUi();
        });
    }

    // Clicking the in-scene button opens the AI panel and triggers the same fetch
    if (ballBtn) {
        ballBtn.addEventListener('click', function () {
            // mirror Ask AI click behavior
            if (askBtn) {
                askBtn.style.display = 'block';
                askBtn.classList.add('show');
                askBtn.dataset.prompt = buildPrompt();

                // Open panel and trigger fetch (reuse existing logic)
                askBtn.click();
            } else {
                // fallback: directly open the panel
                openAiPanelAndFetch(buildPrompt());
            }

            // Provide immediate feedback in the in-scene text
            if (ballText) ballText.setAttribute('value', 'Loading...');
        });
    }

    // Helper to build a user-friendly prompt for the AI using the artifact description
    function buildPrompt() {
        var desc = (window && window.ARTIFACT_DESCRIPTION) ? window.ARTIFACT_DESCRIPTION : '';
        if (desc && desc.trim().length) {
            // Ask the AI to transform the artifact description into a simple, understandable explanation
            return 'Please read the following artifact description and explain it in simple, easy-to-understand language for a general audience. Keep it concise (2-3 short paragraphs) and highlight the most important facts.\n\n"' + desc.replace(/\n+/g, ' ') + '"';
        }
        return 'Describe the object.';
    }

    // When AI answer arrives, populate in-scene text as well
    // Hook into the place where fetch resolves by wrapping the fetch call path: modify the Ask AI click handler to set window.__onAiAnswer if present
    // We set a watcher that updates the in-scene text when window.__lastAiAnswer changes via the Ask AI fetch
    (function watchAiAnswer() {
        let last = window.__lastAiAnswer;
        setInterval(function () {
            if (window.__lastAiAnswer && window.__lastAiAnswer !== last) {
                last = window.__lastAiAnswer;
                if (ballText) {
                    // Keep the in-scene text short — trim to ~120 chars and preserve words
                    let t = window.__lastAiAnswer.replace(/\n+/g, ' ');
                    if (t.length > 120) {
                        t = t.slice(0, 117).replace(/\s+\S*$/, '') + '...';
                    }
                    ballText.setAttribute('value', t);
                }
            }
        }, 300);
    })();

    // Centralized open + fetch for AI content. Call this to open the panel and request an explanation.
    function openAiPanelAndFetch(prompt) {
        // If caller provided a prompt, use it. Otherwise prefer any dataset prompt
        // set earlier; if neither is present, leave prompt empty so the
        // artifact-fetch logic can populate it from the DB (artifact id=1 by default).
        prompt = (typeof prompt !== 'undefined' && prompt !== null && prompt !== '') ? prompt : (askBtn && askBtn.dataset && askBtn.dataset.prompt) || '';

        // Helper to build a reliable base URL for API calls.
        // Prefer server-provided `BASE_URL` if available, otherwise derive from origin + app folder.
        function getAppBase() {
            try {
                if (typeof BASE_URL !== 'undefined' && BASE_URL) {
                    return BASE_URL.replace(/\/+$/,'') + '/';
                }
            } catch (e) {}
            var origin = (window.location.origin || '').replace(/\/+$/,'');
            if (!origin) return '/app-dev-hihi/';
            return origin + '/app-dev-hihi/';
        }

        // ensure the overlay is visible and slide it in
        if (aiPanel) {
            try { aiPanel.style.display = 'flex'; } catch (e) {}
            // force reflow to ensure transition reliably plays
            void aiPanel.offsetWidth;
            aiPanel.classList.add('open');
        }

        if (aiContent) {
            try {
                if (window && window.ARTIFACT_DESCRIPTION && window.ARTIFACT_DESCRIPTION.trim().length) {
                    aiContent.innerHTML = '<p><strong>Artifact description:</strong><br>' + escapeHtml(window.ARTIFACT_DESCRIPTION).replace(/\n+/g, '<br>') + '</p>';
                } else if (window && window.ARTIFACT_ID) {
                    // If the page didn't embed the description, fetch it from the public API
                    aiContent.innerHTML = '<p>Loading artifact description...</p>';
                    // Build a robust base URL: prefer server-provided `BASE_URL`,
                    // otherwise fall back to a derived origin + app folder.
                    function getAppBase() {
                        try {
                            if (typeof BASE_URL !== 'undefined' && BASE_URL) {
                                return BASE_URL.replace(/\/+$/,'') + '/';
                            }
                        } catch (e) {}
                        var origin = (window.location.origin || '').replace(/\/+$/,'');
                        if (!origin) return '/app-dev-hihi/';
                        return origin + '/app-dev-hihi/';
                    }
                    var apiUrl = getAppBase() + 'api/artifact/' + window.ARTIFACT_ID;
                    fetch(apiUrl).then(function (r) {
                        if (!r.ok) return r.json().then(function (j) { throw j; });
                        return r.json();
                    }).then(function (data) {
                        var desc = (data && data.historical_context) ? data.historical_context : '';
                        if (desc && desc.trim().length) {
                            aiContent.innerHTML = '<p><strong>Artifact description:</strong><br>' + escapeHtml(desc).replace(/\n+/g, '<br>') + '</p>';
                            // also set global so subsequent calls reuse it
                            window.ARTIFACT_DESCRIPTION = desc;
                        } else {
                            aiContent.innerHTML = '<p>No artifact description available.</p>';
                        }
                    }).catch(function (err) {
                        try { console.warn('Failed to fetch artifact JSON', err); } catch (e) {}
                        aiContent.innerHTML = '<p>Loading...</p>';
                    });
                } else {
                    aiContent.innerHTML = '<p>Loading...</p>';
                }
            } catch (e) {
                aiContent.innerHTML = '<p>Loading...</p>';
            }
        }

        // Determine which artifact id to prefer. Allow overriding via:
        //  - `window.FORCED_ARTIFACT_ID` (number/string)
        //  - `data-forced-artifact-id` attribute on <body>
        // Default to id=1 for backward compatibility.
        var forcedArtifactId = parseInt(
            (typeof window !== 'undefined' && window.FORCED_ARTIFACT_ID) ||
            (document && document.body && document.body.dataset && document.body.dataset.forcedArtifactId) ||
            1,
            10
        );
        if (!isFinite(forcedArtifactId) || forcedArtifactId <= 0) forcedArtifactId = 1;
        var artifactApi = getAppBase() + 'api/artifact/' + forcedArtifactId;
        if (debugBanner) debugBanner.innerText = 'AI debug: fetching artifact id=' + forcedArtifactId + '...';

        // helper to perform the actual AI POST request once we have the prompt
        function performAiFetch(finalPrompt) {
            var aiEndpoint = getAppBase() + 'ai';
            console.log('[ar.js] AI endpoint ->', aiEndpoint);

            var body = { prompt: finalPrompt };
            try {
                if (window && window.ARTIFACT_ID) body.artifact_id = window.ARTIFACT_ID;
            } catch (e) {}

            // Attach the short-lived signed token headers if provided by the page
            var headers = { 'Content-Type': 'application/json' };
            try {
                if (window && window.AI_REQ_TOKEN) headers['X-AI-TOKEN'] = window.AI_REQ_TOKEN;
                if (window && window.AI_REQ_TS) headers['X-AI-TS'] = window.AI_REQ_TS;
            } catch (e) {}

            fetch(aiEndpoint, {
                method: 'POST',
                headers: headers,
                body: JSON.stringify(body)
            }).then(async (r) => {
                // Prefer JSON when server returns it; otherwise fall back to plain text
                const ctype = r.headers.get('content-type') || '';
                if (ctype.indexOf('application/json') !== -1) {
                    const j = await r.json();
                    return { ok: r.ok, status: r.status, body: j };
                }
                // not JSON: return text so we can surface HTML/error pages safely
                const text = await r.text();
                return { ok: r.ok, status: r.status, body: text, textResponse: true };
            }).then(resp => {
                if (!resp.ok) {
                    // If JSON error payload
                    if (resp.textResponse) {
                        if (aiContent) aiContent.innerHTML = '<pre style="white-space:pre-wrap;">' + escapeHtml(resp.body) + '</pre>';
                    } else {
                        const msg = (resp.body && resp.body.error) ? resp.body.error : ('Server error: ' + resp.status);
                        if (aiContent) aiContent.innerHTML = '<p>' + escapeHtml(msg) + '</p>';
                    }
                    return;
                }

                if (resp.textResponse) {
                    // server returned non-JSON success; show the content
                    if (aiContent) aiContent.innerHTML = '<pre style="white-space:pre-wrap;">' + escapeHtml(resp.body) + '</pre>';
                    return;
                }

                const data = resp.body;
                if (data && data.answer) {
                    window.__lastAiAnswer = data.answer;
                    if (aiContent) aiContent.innerHTML = '<p>' + escapeHtml(data.answer).replace(/\n/g, '<br>') + '</p>';
                } else if (data && data.error) {
                    if (aiContent) aiContent.innerHTML = '<p>' + escapeHtml(data.error) + '</p>';
                } else {
                    if (aiContent) aiContent.innerHTML = '<p>No answer returned.</p>';
                }
            }).catch(err => {
                if (aiContent) aiContent.innerHTML = '<p>Error fetching AI: ' + (err && err.message ? escapeHtml(err.message) : 'Request failed') + '</p>';
            });
        }

        // Fetch the forced artifact content first; if available, display it and use
        // it as the prompt. If the fetch fails (404/other), retry using an
        // `index.php` prefixed path (for setups where mod_rewrite/.htaccess isn't enabled).
        function tryFetchArtifact(url, triedIndexPhp) {
            return fetch(url).then(function (r) {
                if (!r.ok) return r.json().then(function (j) { throw j; });
                return r.json();
            }).catch(function (err) {
                // If we haven't tried the index.php variant yet, try it now
                if (!triedIndexPhp) {
                    var alt = getAppBase() + 'index.php/api/artifact/' + forcedArtifactId;
                    if (debugBanner) debugBanner.innerText = 'AI debug: primary fetch failed, retrying ' + alt;
                    return tryFetchArtifact(alt, true);
                }
                throw err;
            });
        }

        tryFetchArtifact(artifactApi, false).then(function (data) {
            var desc = (data && data.historical_context) ? data.historical_context : '';
            if (desc && desc.trim().length) {
                if (aiContent) aiContent.innerHTML = '<p>' + escapeHtml(desc).replace(/\n+/g, '<br>') + '</p>';
                // Update debug banner
                if (debugBanner) {
                    var short = desc.replace(/\n+/g, ' ');
                    if (short.length > 180) short = short.slice(0, 177).replace(/\s+\S*$/, '') + '...';
                    debugBanner.innerText = 'AI debug: fetched artifact id=' + forcedArtifactId + '\n' + short;
                }
                // Use the DB text as the AI prompt (explicit instruction so it isn't the generic fallback)
                var finalPrompt = desc;
                if (askBtn) askBtn.dataset.prompt = finalPrompt;
                performAiFetch(finalPrompt);
                return;
            }
            // no desc: fall back to existing prompt behavior
            if (debugBanner) debugBanner.innerText = 'AI debug: artifact id=' + forcedArtifactId + ' returned no historical_context; using fallback prompt';
            // If the preferred artifact id is 1, use its known historical_context
            var fallbackPrompt = '';
            try {
                if (typeof preferredArtifactId !== 'undefined' && parseInt(preferredArtifactId,10) === 1) {
                    fallbackPrompt = 'This collection represents the sophisticated ceramic traditions of pre-colonial Calapan communities. The pottery pieces demonstrate advanced knowledge of clay preparation, firing techniques, and decorative artistry that was typical of early Filipino settlements.';
                } else {
                    fallbackPrompt = prompt || 'Describe the object.';
                }
            } catch (e) { fallbackPrompt = prompt || 'Describe the object.'; }
            performAiFetch(fallbackPrompt);
        }).catch(function (err) {
            // on any error, proceed with the original prompt
            console.warn('Failed to fetch artifact id=' + forcedArtifactId + '; using original prompt', err);
            if (debugBanner) debugBanner.innerText = 'AI debug: failed to fetch artifact id=' + forcedArtifactId + '; using fallback';
            // On fetch failure, if id=1 use the known historical_context as fallback prompt
            var fallbackPromptOnError = '';
            try {
                if (typeof preferredArtifactId !== 'undefined' && parseInt(preferredArtifactId,10) === 1) {
                    fallbackPromptOnError = 'This collection represents the sophisticated ceramic traditions of pre-colonial Calapan communities. The pottery pieces demonstrate advanced knowledge of clay preparation, firing techniques, and decorative artistry that was typical of early Filipino settlements.';
                } else {
                    fallbackPromptOnError = prompt || 'Describe the object.';
                }
            } catch (e) { fallbackPromptOnError = prompt || 'Describe the object.'; }
            performAiFetch(fallbackPromptOnError);
        });
    }

    // Ensure the Ask AI overlay button opens the panel
    if (askBtn) {
        // Hide by default (in case inline style was not set)
        try { askBtn.style.display = askBtn.style.display || 'none'; } catch (e) {}

        // Open the panel without providing a fallback prompt so the fetch
        // from the DB (artifact id=1 by default) is used instead of the
        // generic "Describe the object." text.
        askBtn.addEventListener('click', function () {
            openAiPanelAndFetch();
        });
    }

    // Auto-open AI panel when marker is found (optional UX enhancement)
    // This will trigger the same behavior as clicking the Ask button, but only once per marker session
    (function autoOpenOnMarker() {
        var marker = document.querySelector('#pattern-marker');
        if (!marker) return;

        // track state so we don't repeatedly open while marker is continuously visible
        var opened = false;

        marker.addEventListener('markerFound', function () {
            // show only the floating button when marker appears
            opened = true;

            // prepare prompt for later (on click)
            if (askBtn) askBtn.dataset.prompt = buildPrompt();

            try { if (askBtn) askBtn.style.display = 'block'; } catch (e) {}
            if (askBtn) askBtn.classList.add('show');

            // also reveal in-scene UI hint if available
            try {
                if (ballUi) ballUi.setAttribute('visible', 'true');
            } catch (e) {}

            // start a gentle rotation on the model when marker is present
            try {
                if (modelEl) modelEl.setAttribute('animation', {
                    property: 'rotation',
                    to: '0 360 0',
                    loop: true,
                    dur: 8000,
                    easing: 'linear'
                });
            } catch (e) {}
        });

        marker.addEventListener('markerLost', function () {
            // hide overlay UI when marker disappears
            opened = false;
            try { if (askBtn) askBtn.style.display = 'none'; } catch (e) {}
            if (askBtn) askBtn.classList.remove('show');

            if (aiPanel) {
                aiPanel.classList.remove('open');
                // hide after transition completes
                setTimeout(function () { try { aiPanel.style.display = 'none'; } catch (e) {} }, 350);
            }

            // hide any in-scene UI (ball UI)
            try {
                if (ballUi) ballUi.setAttribute('visible', 'false');
            } catch (e) {}
            // stop rotation when marker is lost
            try { if (modelEl) modelEl.removeAttribute('animation'); } catch (e) {}
        });
    })();

    closeAi.addEventListener('click', function () {
        if (aiPanel) {
            aiPanel.classList.remove('open');
            // hide after transition completes to avoid snap
            setTimeout(function () {
                try { aiPanel.style.display = 'none'; } catch (e) {}
            }, 350);
        }
    });

    // Narrate - simple animation trigger (also uses SpeechSynthesis TTS)
    narrateBtn.addEventListener('click', function () {
        // play a short 'talk' animation: scale up and down
        if (!modelEl) return;

        // Temporarily stop the idle rotation
        modelEl.removeAttribute('animation');

        modelEl.setAttribute('animation__narrate', {
            property: 'scale',
            to: '1.1 1.1 1.1',
            dur: 300,
            dir: 'alternate',
            loop: 4
        });

        // Use SpeechSynthesis to narrate the latest AI answer if available
        const textToSpeak = window.__lastAiAnswer || aiContent.innerText || 'Playing narration.';
        speakText(textToSpeak);

        // After narration, restore idle rotation
        setTimeout(function () {
            modelEl.removeAttribute('animation__narrate');
            modelEl.setAttribute('animation', {
                property: 'rotation',
                to: '0 360 0',
                loop: true,
                dur: 8000,
                easing: 'linear'
            });
        }, 1400);
    });

    // Speak text using Web Speech API
    function speakText(text) {
        if (!('speechSynthesis' in window)) {
            console.warn('SpeechSynthesis not supported');
            return;
        }

        // Cancel any existing speech
        window.speechSynthesis.cancel();

        const utter = new SpeechSynthesisUtterance(text);
        // Optional: adjust voice, rate, pitch, volume
        utter.rate = 1.0;
        utter.pitch = 1.0;
        utter.volume = 1.0;

        // Choose a voice that matches the user's language (best-effort)
        const preferLang = (navigator.language || 'en-US');
        const voices = window.speechSynthesis.getVoices();
        if (voices && voices.length) {
            // prefer a voice that matches language
            const match = voices.find(v => v.lang && v.lang.indexOf(preferLang.split('-')[0]) === 0);
            if (match) utter.voice = match;
            else utter.voice = voices[0];
        }

        utter.onend = function () {
            // restore idle rotation if speech ends earlier
            if (modelEl && !modelEl.getAttribute('animation')) {
                modelEl.setAttribute('animation', {
                    property: 'rotation',
                    to: '0 360 0',
                    loop: true,
                    dur: 8000,
                    easing: 'linear'
                });
            }
        };

        window.speechSynthesis.speak(utter);
    }

    // Minimal escape for HTML insertion
    function escapeHtml(unsafe) {
        return unsafe
             .replace(/&/g, '&amp;')
             .replace(/</g, '&lt;')
             .replace(/>/g, '&gt;')
             .replace(/"/g, '&quot;')
             .replace(/\'/g, '&#039;');
    }
});
