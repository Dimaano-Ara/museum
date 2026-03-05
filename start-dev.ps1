# Development Server Startup Script
# Starts both PHP and NLP servers

Write-Host "Starting Development Servers..." -ForegroundColor Green

# Activate virtual environment
& "c:\xampp\htdocs\app-dev-hihi\.venv\Scripts\Activate.ps1"

# Set NLP environment variables (optional)
$env:MODEL_NAME = "t5-small"
$env:TORCH_NUM_THREADS = "2"

# Start NLP server in background
Write-Host "Starting NLP server on port 8000..." -ForegroundColor Cyan
Start-Process powershell -ArgumentList "-NoExit", "-Command", "cd 'c:\xampp\htdocs\app-dev-hihi'; & '.venv\Scripts\Activate.ps1'; python -m uvicorn nlp_server.app:app --host 0.0.0.0 --port 8000 --workers 1"

# Wait a moment for NLP server to initialize
Start-Sleep -Seconds 2

# Start PHP server in foreground
Write-Host "Starting PHP server on port 3000..." -ForegroundColor Cyan
Write-Host "Press Ctrl+C to stop both servers" -ForegroundColor Yellow
php -S localhost:3000
