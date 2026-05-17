# PowerShell Cleanup Script for Elite SaaS Hotel

Write-Host "Starting Cleanup for Elite SaaS Hotel..."

$FilesToDelete = @(
    "auto_translate.php",
    "check_translations.php",
    "create_test_session.php",
    "get_untranslated.php",
    "scan_hardcoded.php",
    "scratch_check_ar.php",
    "scratch_list_bookings.php",
    "translate_ar.php",
    "update_translations.php",
    "hardcoded_report.json",
    "routes_dump.json",
    "temp_translations.json",
    ".env",
    ".phpunit.result.cache"
)

foreach ($file in $FilesToDelete) {
    if (Test-Path $file) {
        Remove-Item -Force $file
        Write-Host "Deleted file: $file"
    }
}

$DirsToDelete = @(
    "node_modules",
    "brain",
    "scratch",
    "vendor",
    "guest-app",
    "modules"
)

foreach ($dir in $DirsToDelete) {
    if (Test-Path $dir) {
        Remove-Item -Force -Recurse $dir
        Write-Host "Deleted directory: $dir"
    }
}

# Clean logs and caches
if (Test-Path "storage/logs") {
    Get-ChildItem -Path "storage/logs" -File | Remove-Item -Force
    Write-Host "Cleared storage/logs"
}
if (Test-Path "storage/framework/cache/data") {
    Get-ChildItem -Path "storage/framework/cache/data" -Recurse | Remove-Item -Force -Recurse
    Write-Host "Cleared storage/framework/cache/data"
}
if (Test-Path "storage/framework/views") {
    Get-ChildItem -Path "storage/framework/views" -File | Remove-Item -Force
    Write-Host "Cleared storage/framework/views"
}

Write-Host "Cleanup completed successfully!"
