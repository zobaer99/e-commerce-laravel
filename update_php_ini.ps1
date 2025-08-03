# Script to update php.ini with ionCube Loader
$phpIniPath = "C:\xampp\php\php.ini"
$ionCubeLine = 'zend_extension = "C:\xampp\php\ext\ioncube_loader_win_7.4.dll"'

# Read the current php.ini content
$content = Get-Content $phpIniPath

# Check if ionCube line already exists
$ionCubeExists = $content | Where-Object { $_ -match "ioncube_loader" } | Select-Object -First 1

if ($ionCubeExists) {
    Write-Host "ionCube Loader line already exists: $ionCubeExists" -ForegroundColor Yellow
    Write-Host "Updating it..." -ForegroundColor Green
    # Replace the existing line
    $content = $content -replace ".*ioncube_loader.*", $ionCubeLine
} else {
    Write-Host "Adding ionCube Loader to php.ini..." -ForegroundColor Green
    # Add the ionCube line at the beginning (after initial comments)
    $newContent = @()
    $added = $false
    foreach ($line in $content) {
        if (-not $added -and $line -notmatch "^;" -and $line.Trim() -ne "") {
            $newContent += $ionCubeLine
            $newContent += ""
            $added = $true
        }
        $newContent += $line
    }
    $content = $newContent
}

# Write back to php.ini
$content | Set-Content $phpIniPath -Encoding UTF8

Write-Host "php.ini updated successfully!" -ForegroundColor Green
Write-Host "Please restart Apache in XAMPP Control Panel" -ForegroundColor Yellow
