Preparing your pot photo for AR.js NFT (quick guide)

Is this image OK as a marker?
- Short answer: Yes. The pot photo you attached looks like a good candidate because it contains lots of texture, tonal variation and fine details — those are exactly the features NFT trackers use.
- Caveats:
  - The pot is a curved object. NFT tracking is best with a flat/static image (printed or displayed flat). If you use the photo printed on paper or displayed flat on a screen, tracking will be reliable. If you try to use the live 3D pot (curved) the results will be inconsistent.
  - Avoid strong reflections, motion blur, or changing lighting between generation and use.

Step A — Create a square, high-resolution PNG (recommended sizes)
- Use `2048x2048` for best results (slower generation, more robust). For quick tests use `1024x1024`.
- Keep the pot filling most of the frame. Crop tightly so the pot and its texture are prominent.

ImageMagick commands (Windows PowerShell / macOS / Linux):

# Resize & square-crop to 2048x2048 (recommended)
magick convert input.jpg -resize 2048x2048^ -gravity center -extent 2048x2048 pot_nft.png

# Or for quick tests (1024x1024)
magick convert input.jpg -resize 1024x1024^ -gravity center -extent 1024x1024 pot_nft.png

Make sure the result `pot_nft.png` looks sharp and contains the pot with visible details.

Step B — Generate NFT files for AR.js (a-nft)
Option 1 — AR.js NFT generator (recommended when you can run OpenCV tooling)
- This usually requires a Linux/macOS environment or Windows WSL because the generator uses native OpenCV.
- Typical outputs: `pot.iset`, `pot.iset3`, `pot.fset`, `pot.fset3`, `pot.hash` (and sometimes `.dat`).
- Place all resulting files in `assets/models/nft/` and ensure `a-nft url` in your scene points to that folder.

Quick pointers (high level):
1. Prepare `pot_nft.png` (square PNG, high-res).
2. Use the AR.js NFT generator script from the AR.js repo (see https://github.com/AR-js-org/AR.js). The exact commands depend on the generator you use — some repos include a `generate` script or Docker image.
3. After generation, you should have several files with the same basename (e.g., `pot.*`). Put them in `assets/models/nft/`.

Option 2 — MindAR (quicker dev loop, easier generator)
- MindAR (https://hiukim.github.io/mind-ar-js/) offers an easier path: it has an online/Node-based generator that produces tracker files and works well for prototyping.
- If you want a quick demo without native OpenCV setup, I can switch the scene to MindAR for testing.

Step C — Testing in the app
1. Put generated files in `assets/models/nft/`.
2. Start XAMPP (Apache + MySQL).
3. Open the AR page in Chrome (or a modern browser):
   http://localhost/app-dev%20hihi/ar
4. Show the prepared image flat in front of the camera (printed paper or on a second screen). The model should appear when the tracker recognizes the image.

Troubleshooting tips
- If recognition fails: print the image on matte paper and keep lighting diffuse.
- If you have only the live physical pot (curved) and cannot use a flat printed image, tracking may be unreliable.

Want me to do it for you?
- I cannot run the OpenCV NFT generator here, but I can:
  - Prepare the optimized `pot_nft.png` from your uploaded image (if you upload a high-res source) and place it in the project.
  - Add a MindAR fallback scene so you can test quickly without generating NFT files.
  - Create a README with step-by-step WSL/PowerShell commands for generating AR.js NFT assets on your machine.

Pick one and I’ll proceed:
- [A] Create `pot_nft.png` from a high-res image you upload and put it in `assets/models/nft/`.
- [B] Add a MindAR test scene so you can test with an online/Node generator quickly.
- [C] Add a detailed `GENERATION.md` with step-by-step commands for Windows (PowerShell + WSL) to generate AR.js NFT files.

