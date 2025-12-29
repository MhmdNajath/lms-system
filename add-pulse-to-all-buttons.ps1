# PowerShell script to add btn-pulse animations to all buttons consistently

Write-Host "Adding pulse animations to all buttons..." -ForegroundColor Cyan

# Define button patterns and their corresponding pulse classes
$patterns = @(
    # Primary blue/indigo buttons should get btn-pulse
    @{
        Find = 'class="([^"]*)(bg-indigo-600|bg-blue-600)([^"]*)"'
        Test = '(?<!btn-pulse)(?<!btn-pulse-red)(?<!btn-pulse-green)'
        Replace = 'class="btn-pulse $1$2$3"'
    },
    # Red/danger buttons should get btn-pulse-red
    @{
        Find = 'class="([^"]*)(bg-red-600|text-red-600)([^"]*)"'
        Test = '(?<!btn-pulse)(?<!btn-pulse-red)(?<!btn-pulse-green)'
        Replace = 'class="btn-pulse-red $1$2$3"'
    },
    # Green/success buttons should get btn-pulse-green
    @{
        Find = 'class="([^"]*)(bg-green-600)([^"]*)"'
        Test = '(?<!btn-pulse)(?<!btn-pulse-red)(?<!btn-pulse-green)'
        Replace = 'class="btn-pulse-green $1$2$3"'
    }
)

# Get all blade files
$files = Get-ChildItem -Path "resources\views" -Filter "*.blade.php" -Recurse

$totalChanges = 0

foreach ($file in $files) {
    $content = Get-Content $file.FullName -Raw
    $originalContent = $content
    $fileChanges = 0

    # Check for buttons with bg-indigo-600 or bg-blue-600 (primary actions)
    if ($content -match '<button[^>]*class="[^"]*bg-(indigo|blue)-600[^"]*"' -or
        $content -match '<a[^>]*class="[^"]*bg-(indigo|blue)-600[^"]*"') {

        # Add btn-pulse to primary buttons that don't have it
        $content = $content -replace '(<button[^>]*class=")(?!.*btn-pulse)([^"]*bg-(indigo|blue)-600[^"]*")', '$1btn-pulse $2'
        $content = $content -replace '(<a[^>]*class=")(?!.*btn-pulse)([^"]*bg-(indigo|blue)-600[^"]*")', '$1btn-pulse $2'
    }

    # Check for buttons with bg-red-600 or text-red-600 (danger actions)
    if ($content -match '<button[^>]*class="[^"]*bg-red-600[^"]*"' -or
        $content -match '<button[^>]*class="[^"]*text-red-600[^"]*"' -or
        $content -match '<button[^>]*class="[^"]*text-red-500[^"]*"') {

        # Add btn-pulse-red to red buttons that don't have it
        $content = $content -replace '(<button[^>]*class=")(?!.*btn-pulse)([^"]*bg-red-600[^"]*")', '$1btn-pulse-red $2'
        $content = $content -replace '(<button[^>]*class=")(?!.*btn-pulse)([^"]*text-red-600[^"]*")', '$1btn-pulse-red $2'
        $content = $content -replace '(<button[^>]*class=")(?!.*btn-pulse)([^"]*text-red-500[^"]*")', '$1btn-pulse-red $2'
    }    # Check for buttons with bg-green-600 (success actions)
    if ($content -match '<button[^>]*class="[^"]*bg-green-600[^"]*"' -or
        $content -match '<a[^>]*class="[^"]*bg-green-600[^"]*"') {

        # Add btn-pulse-green to green buttons that don't have it
        $content = $content -replace '(<button[^>]*class=")(?!.*btn-pulse)([^"]*bg-green-600[^"]*")', '$1btn-pulse-green $2'
        $content = $content -replace '(<a[^>]*class=")(?!.*btn-pulse)([^"]*bg-green-600[^"]*")', '$1btn-pulse-green $2'
    }

    # Remove conflicting transform classes from buttons that have btn-pulse
    $content = $content -replace '(class="[^"]*btn-pulse[^"]*)\s+transform\s+hover:scale-\d+([^"]*")', '$1$2'
    $content = $content -replace '(class="[^"]*btn-pulse[^"]*)\s+transform\s+hover:-translate-y-[\d.]+([^"]*")', '$1$2'

    if ($content -ne $originalContent) {
        $fileChanges = 1
        Set-Content -Path $file.FullName -Value $content -NoNewline
        Write-Host "  Updated: $($file.FullName)" -ForegroundColor Green
        $totalChanges += $fileChanges
    }
}

Write-Host ""
Write-Host "Completed! Total files changed: $totalChanges" -ForegroundColor Cyan
Write-Host "All action buttons now have consistent pulse animations." -ForegroundColor Green
