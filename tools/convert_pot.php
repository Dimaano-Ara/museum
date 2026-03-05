<?php
// tools/convert_pot.php
// Simple PHP utility to convert and square-crop pot.jfif to pot_nft.png for NFT generation.
// Usage: from project root run: php tools/convert_pot.php
// Requires PHP GD extension enabled (usually enabled in XAMPP). If GD is not available, install or use ImageMagick.

$projectRoot = realpath(__DIR__ . '/../');
$source = $projectRoot . DIRECTORY_SEPARATOR . 'pot.jfif';
$destDir = $projectRoot . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'models' . DIRECTORY_SEPARATOR . 'nft';
$dest = $destDir . DIRECTORY_SEPARATOR . 'pot_nft.png';
$size = 2048; // desired square size

if (!file_exists($source)) {
    echo "Source file not found: $source\n";
    exit(1);
}

if (!extension_loaded('gd')) {
    echo "GD extension not available. Please enable GD in PHP or use ImageMagick.\n";
    exit(1);
}

if (!is_dir($destDir)) {
    mkdir($destDir, 0755, true);
}

// Read source image data and create an image resource
$imgData = @file_get_contents($source);
if ($imgData === false) {
    echo "Failed to read source file.\n";
    exit(1);
}

$srcImg = @imagecreatefromstring($imgData);
if (!$srcImg) {
    echo "Failed to create image from source. The file may be unsupported.\n";
    exit(1);
}

$srcW = imagesx($srcImg);
$srcH = imagesy($srcImg);

// Calculate scale and crop to square
$scale = max($size / $srcW, $size / $srcH);
$newW = (int)($srcW * $scale);
$newH = (int)($srcH * $scale);

// Resize to newW x newH then crop center to $size x $size
$resized = imagecreatetruecolor($newW, $newH);
// Preserve transparency if any
imagealphablending($resized, false);
imagesavealpha($resized, true);
$transparent = imagecolorallocatealpha($resized, 0, 0, 0, 127);
imagefilledrectangle($resized, 0, 0, $newW, $newH, $transparent);

imagecopyresampled($resized, $srcImg, 0, 0, 0, 0, $newW, $newH, $srcW, $srcH);

// Center crop
$cropX = (int)(($newW - $size) / 2);
$cropY = (int)(($newH - $size) / 2);

$final = imagecreatetruecolor($size, $size);
imagealphablending($final, false);
imagesavealpha($final, true);
$transparent2 = imagecolorallocatealpha($final, 0, 0, 0, 127);
imagefilledrectangle($final, 0, 0, $size, $size, $transparent2);

imagecopy($final, $resized, 0, 0, $cropX, $cropY, $size, $size);

// Save PNG
if (imagepng($final, $dest)) {
    echo "Created: $dest\n";
    echo "You can now use $dest as the input image for the AR.js NFT generator.\n";
    echo "Next: run your NFT generator to produce .iset/.fset files and put them in assets/models/nft/.\n";
    exit(0);
} else {
    echo "Failed to save output PNG.\n";
    exit(1);
}

?>