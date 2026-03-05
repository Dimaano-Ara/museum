# Generating NFT / Image-Tracker Assets for `pot.jfif`

This document explains how to prepare `pot.jfif` and generate tracker files so `a-nft` (AR.js) or MindAR can detect the image.

Files in this folder:
- `pot.jfif` (source image at project root)
- `pot_nft.png` (generated - *you will create this locally*)
- other generated tracker files (`pot.fset`, `pot.iset`, `pot.hash`, etc.)

1) Create a square, high-resolution PNG
--------------------------------------

AR.js NFT works best with a square, high-resolution PNG (2048x2048 recommended).

If you have ImageMagick installed on Windows (PowerShell), run the helper script included here:

```powershell
.
\assets\models\nft\generate_pot_png.ps1 -Input "C:\xampp\htdocs\app-dev hihi\pot.jfif" -Output ".\assets\models\nft\pot_nft.png" -Size 2048
```

Or run the equivalent `magick` command manually.

Troubleshooting note: on Windows you may see an error like "The term 'magick' is not recognized" if ImageMagick isn't installed or not on your PATH. If that happens either install ImageMagick and enable adding the program directory to your PATH, or run `magick.exe` by its full path. Example:

```powershell
# Example using full path to magick.exe (adjust for your installed version)
& 'C:\Program Files\ImageMagick-7.1.0-Q16\magick.exe' convert "C:\xampp\htdocs\app-dev hihi\pot.jfif" -resize 2048x2048^ -gravity center -extent 2048x2048 ".\assets\models\nft\pot_nft.png"

# Or the short form if magick is available in PATH:
magick convert "C:\xampp\htdocs\app-dev hihi\pot.jfif" -resize 2048x2048^ -gravity center -extent 2048x2048 ".\assets\models\nft\pot_nft.png"
```

Tip: the included PowerShell helper `generate_pot_png.ps1` attempts to detect ImageMagick if it's not on PATH and will print a helpful message showing the expected full-path usage if it can't find it.

Verify `pot_nft.png` looks sharp and contains the pot filling most of the frame.

2) Generate AR.js (a-nft) tracker files (OpenCV required)
------------------------------------------------------

The AR.js NFT generator depends on OpenCV and usually runs on Linux/macOS or WSL. The generator produces several files with the same basename (e.g., `pot.fset`, `pot.iset`, `pot.hash`, ...). Place all those generated files into `assets/models/nft/`.

High-level options:
- Run the AR.js NFT generator on a Linux machine or WSL following the AR.js repo instructions: https://github.com/AR-js-org/AR.js
- Use a Docker image that includes OpenCV + the NFT generator (if you find one). The exact commands depend on the generator you pick.

Notes:
- After generation, `a-nft url=".../assets/models/nft/"` should point to the folder containing the generated files.
- If you cannot run the OpenCV generator locally, consider the MindAR option below for quicker testing.

3) MindAR alternative (recommended for quick tests)
-------------------------------------------------

MindAR offers an easier dev loop. You can use the MindAR image-target generator (Node-based) or MindAR online tools to create the tracker files. See: https://hiukim.github.io/mind-ar-js/

Typical flow:
- Create `pot_nft.png` as above.
- Use the MindAR image target generator (Node or online) to produce `target.mind` or the appropriate files.
- Update a MindAR scene to reference the generated target files.

4) Quick test without generating trackers
----------------------------------------

If you want to test the 3D model and the client UI immediately, I can patch a temporary fallback to use the `hiro` marker (standard marker) so you can verify model rendering, `Ask AI`, and narration without generating NFT files.

5) Need help?
--------------
If you want I can:
- Add the temporary `hiro` marker fallback scene for quick local verification.
- Add a MindAR test page and a sample `package.json`/instructions for generating MindAR targets with Node.
- Provide a WSL/Docker command snippet tailored to a specific NFT generator if you tell me which generator you prefer.

Tell me which option you want and I’ll proceed.
