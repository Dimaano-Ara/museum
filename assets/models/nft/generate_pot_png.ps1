param(
    [string]$Input = "C:\xampp\htdocs\app-dev hihi\pot.jfif",
    [string]$Output = "assets/models/nft/pot_nft.png",
    [int]$Size = 2048
)

function Write-Err($msg) {
    Write-Host "[ERROR] $msg" -ForegroundColor Red
}

function Write-Ok($msg) {
    Write-Host "[OK] $msg" -ForegroundColor Green
}

# Resolve Input path
$inputPath = Resolve-Path -LiteralPath $Input -ErrorAction SilentlyContinue
if (-not $inputPath) {
    Write-Err "Input file not found: $Input"
    exit 1
}

$magickCmd = Get-Command magick -ErrorAction SilentlyContinue
if (-not $magickCmd) {
    # Try to locate magick.exe in common install locations
    $candidates = @()
    $programDirs = @(
        ${env:ProgramFiles},
        ${env:ProgramFiles(x86)}
    ) | Where-Object { $_ }

    foreach ($pd in $programDirs) {
        try {
            $found = Get-ChildItem -Path "$pd\ImageMagick*" -Filter magick.exe -Recurse -ErrorAction SilentlyContinue | Select-Object -First 1
            if ($found) { $candidates += $found.FullName }
        } catch { }
    }

    if ($candidates.Count -gt 0) {
        $magickCmd = $candidates[0]
        Write-Host "Found ImageMagick at: $magickCmd" -ForegroundColor Yellow
    } else {
        Write-Err "ImageMagick 'magick' not found in PATH or common install locations."
        Write-Host "Options:" -ForegroundColor Cyan
        Write-Host " - Install ImageMagick and check 'Add application directory to your PATH' during install." -ForegroundColor Cyan
        Write-Host " - Or run this script with the full path to magick.exe (example):" -ForegroundColor Cyan
        Write-Host "   & 'C:\\Program Files\\ImageMagick-7.1.0-Q16\\magick.exe' convert <input> <output>" -ForegroundColor Cyan
        Write-Host "Download: https://imagemagick.org/script/download.php" -ForegroundColor Cyan
        exit 2
    }
}

$outDir = Split-Path -Path $Output -Parent
if (-not (Test-Path $outDir)) {
    New-Item -ItemType Directory -Path $outDir -Force | Out-Null
}

$absOutput = Resolve-Path -LiteralPath $outDir | ForEach-Object { Join-Path $_ (Split-Path -Leaf $Output) }

Write-Host "Converting:`n  $($inputPath)`n-> $absOutput`nSize: ${Size}x${Size}`n" -ForegroundColor Cyan

try {
    magick convert "$($inputPath)" -resize ${Size}x${Size}^ -gravity center -extent ${Size}x${Size} "$absOutput"
    if ($LASTEXITCODE -eq 0) {
        Write-Ok "Created $absOutput"
        exit 0
    } else {
        Write-Err "ImageMagick convert returned code $LASTEXITCODE"
        exit $LASTEXITCODE
    }
} catch {
    Write-Err "Conversion failed: $($_.Exception.Message)"
    exit 3
}
