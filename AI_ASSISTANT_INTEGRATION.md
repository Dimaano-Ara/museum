Integration: AI Assistant (Artifact Simplification)
===============================================

This project includes an integration that displays a simplified artifact description inside the AI Assistant panel on artifact pages.

How it works
- The backend simplifier (FastAPI) exposes `/artifact/{id}/simplify` which:
  - reads the artifact `title` and `description` from a SQLite DB (`artifacts.db` by default or `ARTIFACTS_DB` env var)
  - runs the description through the local HF model
  - returns JSON with `original`, `simplified`, `title`, `model`, and `time_ms`.
- The front-end page `public/design-system/examples/artifact-info.html` includes a small AI Assistant panel and calls the local API via the module `public/js/ai_assistant_integration.js`.

Quick local setup (development)
1. Create the sample DB used by the backend (run from the `nlp` project):

   ```powershell
   cd C:\Users\user\OneDrive\Desktop\nlp
   .\.venv\Scripts\Activate.ps1
   python scripts/create_sample_db.py --out ../artifacts.db
   ```

   This writes `artifacts.db` in `C:\Users\user\OneDrive\Desktop\nlp\..` (project root). Adjust `--out` if you want it elsewhere.

2. Start the simplifier backend (from the `nlp` project):

   ```powershell
   cd C:\Users\user\OneDrive\Desktop\nlp
   .\.venv\Scripts\Activate.ps1
   uvicorn app.main:app --reload --host 0.0.0.0 --port 8000
   ```

   If your DB is not at `C:\Users\user\OneDrive\Desktop\nlp\artifacts.db`, set `ARTIFACTS_DB` before launching the backend:

   ```powershell
   $env:ARTIFACTS_DB = 'C:\path\to\your\artifacts.db'
   uvicorn app.main:app --reload --host 0.0.0.0 --port 8000
   ```

3. Open the artifact page in the app-dev-hihi site (example):

   - The example page at `public/design-system/examples/artifact-info.html` includes `data-artifact-id="1"` by default. That ID maps to the sample DB entry.
   - The page will call `http://localhost:8000/artifact/1/simplify` and render the simplified text.

CORS / Network notes
- The simplifier backend allows local development requests; if your front-end is served from a different host/port, ensure the backend CORS settings include that origin or use a proxy.

Customization
- To change which artifact page uses the assistant, set the `data-artifact-id` attribute on the page `body` element or modify the inline script to pull the ID from your server-side templating.
- Edit `public/js/ai_assistant_integration.js` to change `baseUrl` if the backend runs on a different host or port.

If you want, I can:
- Add server-side template examples to inject the artifact id dynamically.
- Add a POST endpoint that accepts an artifact id and returns simplified text (if you prefer POST-based flow).
- Add caching per-artifact on the backend to reduce repeated model inference.
