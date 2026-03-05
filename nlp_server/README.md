# Text Simplification API (local)

This folder provides a small CPU-friendly text simplification REST API suitable for local or LAN deployment for an AR museum app.

Files
- `app.py` - FastAPI app that loads a HuggingFace seq2seq model and exposes `POST /simplify`.
- `infer_example.py` - Simple local inference script demonstrating tokenization and generation.
- `requirements.txt` - Python dependencies.

Goals
- Run fully offline after the model is cached.
- CPU optimized: control torch thread count, single worker uvicorn recommended.
- Return simplified text JSON usable by AR.js or any web frontend.

Quick install (recommended in a virtualenv)

PowerShell (Windows):
```powershell
python -m venv .venv
.\.venv\Scripts\Activate.ps1
pip install -r requirements.txt
```

Notes about `torch` on Windows:
- If you have GPU drivers and want CUDA, follow pytorch.org install instructions.
- For simple CPU-only installs, use the CPU wheel: `pip install --index-url https://download.pytorch.org/whl/cpu torch`

Running the server

Set environment variables optionally and start uvicorn (1 worker so model loads once):

PowerShell example:
```powershell
$env:MODEL_NAME = "t5-small"
$env:TORCH_NUM_THREADS = "2"
python -m uvicorn nlp_server.app:app --host 0.0.0.0 --port 8000 --workers 1
```

API usage

POST /simplify
- JSON body: `{ "text": "..." }`
- Returns: `{ "original_text": "...", "simplified_text": "...", "model": "t5-small", "duration_ms": 1234 }`

Example curl test

```bash
curl -X POST http://localhost:8000/simplify -H "Content-Type: application/json" -d '{"text":"This artifact dates to the 17th century and was used in ritual observances."}'
```

JavaScript integration (AR.js)

```javascript
async function simplifyDescription(originalText) {
  const apiUrl = "http://localhost:8000/simplify"; // or http://<LAN-IP>:8000
  const resp = await fetch(apiUrl, {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ text: originalText })
  });
  if (!resp.ok) throw new Error('Simplify API error');
  const data = await resp.json();
  return data.simplified_text;
}
```

Model notes and selection

- `t5-small`: fastest, smallest memory footprint. Good for local CPU when short descriptions are used.
- `t5-base`: better quality; slower on CPU.
- `distilbart-cnn-12-6`: BART-style summarization variant; often concise.

Offline usage

1. Run the server once on a machine with internet to download the HF model cache.
2. Copy the Hugging Face cache (usually `~/.cache/huggingface`) to the target machine.
3. Optionally set `MODEL_NAME` to a local folder and call `AutoTokenizer.from_pretrained(local_path, local_files_only=True)`.

Tips for production/mobile kiosks

- Keep outputs short (e.g., set `MAX_OUTPUT_LENGTH` env var lower) to fit AR overlays.
- Use the semaphore and `TORCH_NUM_THREADS` to avoid pegging the CPU.
- Consider ONNX Runtime or Intel OpenVINO for faster CPU inference if latency is critical.

License

Follow model licenses from Hugging Face for each model you choose.
