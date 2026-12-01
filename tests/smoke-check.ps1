$ErrorActionPreference = "Stop"
$root = Split-Path -Parent $PSScriptRoot
$phpFiles = Get-ChildItem -Path $root -Filter *.php -Recurse
$failed = @()
foreach ($file in $phpFiles) {
    php -l $file.FullName
    if ($LASTEXITCODE -ne 0) { $failed += $file.FullName }
}
$required = @("README.md", "ASSUMPTIONS.md", "AI_LOG.md", "ARCHITECTURE.md", ".env.example", "database/schema.sql", "tests/test-plan.md")
foreach ($rel in $required) {
    if (-not (Test-Path (Join-Path $root $rel))) { $failed += $rel }
}
if ($failed.Count -gt 0) { Write-Error ("Smoke check failed: " + ($failed -join ", ")); exit 1 }
Write-Host "PHP syntax and required-file checks passed. Database/browser tests must still be run manually."
