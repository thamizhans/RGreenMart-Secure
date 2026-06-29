# ISO 27001 Security Audit Script
Write-Host "Running ISO 27001 Security Audit..." -ForegroundColor Cyan

# 1. Dependency Scanning (composer audit)
if (Test-Path "composer.json") {
    Write-Host "`n[+] Checking for Composer vulnerabilities..." -ForegroundColor Yellow
    composer audit
} else {
    Write-Host "`n[-] No composer.json found. Skipping dependency audit." -ForegroundColor Gray
}

# 2. Raw SQL Query Scanning
Write-Host "`n[+] Scanning for raw SQL queries (SQL Injection Risks)..." -ForegroundColor Yellow
$rawQueries = Select-String -Path ".\*.php", ".\admin\*.php", ".\includes\*.php" -Pattern "\->query\(" -ErrorAction SilentlyContinue

if ($rawQueries) {
    Write-Host "WARNING: Found potential raw SQL queries that need PDO Prepared Statements!" -ForegroundColor Red
    $rawQueries | ForEach-Object { Write-Host $_.Line -ForegroundColor DarkYellow }
} else {
    Write-Host "SUCCESS: No raw ->query() calls found." -ForegroundColor Green
}

Write-Host "`nSecurity Audit Complete." -ForegroundColor Cyan
