// AI Assistant integration for artifact pages
// Fetches simplified artifact description from the local simplification API

async function fetchSimplifiedArtifact(artifactId, options = {}) {
  const base = options.baseUrl || 'http://localhost:8000';
  const url = `${base}/artifact/${encodeURIComponent(artifactId)}/simplify`;
  try {
    const resp = await fetch(url, { method: 'GET' });
    if (!resp.ok) {
      const text = await resp.text();
      throw new Error(text || resp.statusText);
    }
    const data = await resp.json();
    return data;
  } catch (err) {
    console.error('AI Assistant fetch error', err);
    return { error: String(err) };
  }
}

// Fallback: call /simplify with raw text (used only when artifactId isn't available)
async function fetchSimplifiedText(text, options = {}) {
  const base = options.baseUrl || 'http://localhost:8000';
  try {
    const resp = await fetch(`${base}/simplify`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ text }),
    });
    if (!resp.ok) {
      const t = await resp.text();
      throw new Error(t || resp.statusText);
    }
    const data = await resp.json();
    // normalize to artifact-like shape
    return { id: null, title: null, original: data.original, simplified: data.simplified, model: data.model, time_ms: data.time_ms };
  } catch (err) {
    console.error('AI Assistant fetch error', err);
    return { error: String(err) };
  }
}

function renderAssistantPanel(container, data) {
  if (!container) return;
  if (!data) {
    container.innerHTML = '<div class="assistant-error">No data</div>';
    return;
  }
  if (data.error) {
    container.innerHTML = `<div class="assistant-error">Error: ${data.error}</div>`;
    return;
  }

  // Show simplified text by default; provide a toggle to reveal the original
  const titleHtml = data.title ? `<div class="assistant-title">${escapeHtml(data.title)}</div>` : '';
  const simplifiedHtml = `<div class="assistant-simplified" id="assistant-simplified">${escapeHtml(data.simplified || '')}</div>`;
  const originalSnippet = escapeHtml(truncate(data.original || '', 800));
  const originalHtml = `<div class="assistant-original" id="assistant-original" style="display:none"><em>Original:</em> ${originalSnippet}</div>`;
  const meta = `<div class="assistant-meta">Model: ${escapeHtml(data.model || 'unknown')} · ${escapeHtml(String(data.time_ms || ''))} ms</div>`;

  container.innerHTML = `
    <div class="assistant-header"><strong>AI Assistant (Simplified)</strong></div>
    ${titleHtml}
    ${simplifiedHtml}
    ${originalHtml}
    <div style="margin-top:8px"><button id="assistant-toggle-original">Show original</button></div>
    ${meta}
  `;

  const toggle = container.querySelector('#assistant-toggle-original');
  const orig = container.querySelector('#assistant-original');
  if (toggle && orig) {
    toggle.addEventListener('click', () => {
      if (orig.style.display === 'none') {
        orig.style.display = 'block';
        toggle.textContent = 'Hide original';
      } else {
        orig.style.display = 'none';
        toggle.textContent = 'Show original';
      }
    });
  }
}

function escapeHtml(s) {
  return String(s)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#039;');
}

function truncate(s, n) {
  if (!s) return '';
  return s.length > n ? s.slice(0, n) + '…' : s;
}

// When an artifact page loads, call this with the element that should show the assistant
async function attachAssistantToElement(artifactId, containerEl, opts = {}) {
  containerEl.innerHTML = '<div class="assistant-loading">Loading AI assistant…</div>';
  let data;
  // Prefer numeric artifact id (DB-backed). If artifactId is an object, try to read .id
  let id = artifactId;
  if (artifactId && typeof artifactId === 'object' && artifactId.id) id = artifactId.id;

  if (id) {
    data = await fetchSimplifiedArtifact(id, opts);
  } else if (typeof artifactId === 'string' && artifactId.trim().length > 0) {
    // treat as raw description fallback
    data = await fetchSimplifiedText(artifactId, opts);
  } else {
    data = { error: 'No artifact id or description provided' };
  }

  // Prevent showing noisy debug strings: if the simplified text contains obvious debug markers, trim them
  if (data && data.simplified) {
    // remove lines that start with 'AI debug' or 'AR Debug' or 'Server AR Debug' or similar
    data.simplified = data.simplified.split('\n').filter(line => !/^\s*(AI debug|AR Debug|Server AR Debug|Debug:)/i.test(line)).join('\n').trim();
  }

  renderAssistantPanel(containerEl, data);
}

export { fetchSimplifiedArtifact, attachAssistantToElement };
