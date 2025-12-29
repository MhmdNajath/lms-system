# PowerShell script to replace all onsubmit confirm dialogs with SweetAlert data attributes

Write-Host "Replacing confirm dialogs with SweetAlert..." -ForegroundColor Cyan

$files = Get-ChildItem -Path "resources\views" -Filter "*.blade.php" -Recurse
$totalChanges = 0

foreach ($file in $files) {
    $content = Get-Content $file.FullName -Raw
    $originalContent = $content

    # Replace onsubmit confirm with data-confirm-delete attribute
    $content = $content -replace 'onsubmit="return confirm\(''([^'']+)''\)"', 'data-confirm-delete="$1"'
    $content = $content -replace 'onsubmit="return confirm\(\"([^\"]+)\"\)"', 'data-confirm-delete="$1"'
    $content = $content -replace "onsubmit='return confirm\(""([^""]+)""\)'", 'data-confirm-delete="$1"'
    $content = $content -replace "onsubmit='return confirm\('([^']+)'\)'", 'data-confirm-delete="$1"'

    if ($content -ne $originalContent) {
        Set-Content -Path $file.FullName -Value $content -NoNewline
        Write-Host "  Updated: $($file.FullName)" -ForegroundColor Green
        $totalChanges++
    }
}

Write-Host ""
Write-Host "Completed! Total files changed: $totalChanges" -ForegroundColor Cyan
Write-Host "All confirm dialogs now use SweetAlert2." -ForegroundColor Green
