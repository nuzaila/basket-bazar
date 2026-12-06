Write-Host "Starting Basket Bazaar Full-Stack Environment..." -ForegroundColor Green

$phpExe = "C:\xampp\php\php.exe"
if (-not (Test-Path $phpExe)) {
    $phpExe = "php"
}

Start-Process powershell -WorkingDirectory "$PSScriptRoot\backend-database" -ArgumentList "-NoExit", "-Command", "& '$phpExe' -S localhost:8080 -t public"
Start-Process powershell -WorkingDirectory "$PSScriptRoot\frontend-customer" -ArgumentList "-NoExit", "-Command", "npm run dev"
Start-Process powershell -WorkingDirectory "$PSScriptRoot\admin-panel" -ArgumentList "-NoExit", "-Command", "npm run dev"

Write-Host "Launched:" -ForegroundColor Cyan
Write-Host "  Backend API:       http://localhost:8080"
Write-Host "  Customer Store:    http://localhost:5173"
Write-Host "  Admin Panel:       http://localhost:5174"
