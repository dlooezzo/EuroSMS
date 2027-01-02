param(
    [string]$SourceRoot = $PSScriptRoot,
    [string]$DistRoot = (Join-Path $PSScriptRoot 'dist')
)

$ErrorActionPreference = 'Stop'
$PackageRoot = Join-Path $DistRoot 'eurosms-production'
$ArchivePath = Join-Path $DistRoot 'eurosms-production.zip'

$required = @(
    'artisan',
    'composer.json',
    'composer.lock',
    'package.json',
    'package-lock.json',
    '.env.production.example',
    'app',
    'bootstrap',
    'config',
    'database',
    'public',
    'resources',
    'routes',
    'storage'
)

foreach ($item in $required) {
    if (-not (Test-Path (Join-Path $SourceRoot $item))) {
        throw "Required project item missing: $item"
    }
}

Push-Location $SourceRoot
try {
    npm run build
}
finally {
    Pop-Location
}

if (Test-Path $DistRoot) {
    Remove-Item $DistRoot -Recurse -Force
}
New-Item -ItemType Directory -Path $PackageRoot -Force | Out-Null

$exclude = @(
    '.git', '.github', '.idea', '.vscode', 'node_modules', 'tests',
    'dist', '.env', '.env.backup', '.env.production', 'database/database.sqlite', 'vendor',
    'storage/logs', 'storage/framework/cache', 'storage/framework/sessions',
    'storage/framework/views', 'public/hot'
)

Get-ChildItem -Force $SourceRoot | ForEach-Object {
    if ($exclude -notcontains $_.Name) {
        Copy-Item $_.FullName (Join-Path $PackageRoot $_.Name) -Recurse -Force
    }

    Get-ChildItem -Path (Join-Path $PackageRoot 'database') -Filter '*.sqlite' -File -ErrorAction SilentlyContinue |
        Remove-Item -Force
    Remove-Item (Join-Path $PackageRoot '.phpunit.result.cache') -Force -ErrorAction SilentlyContinue
}

$storageDirs = @(
    'storage/app/private/backups',
    'storage/framework/cache/data',
    'storage/framework/sessions',
    'storage/framework/views',
    'storage/logs'
)
foreach ($directory in $storageDirs) {
    New-Item -ItemType Directory -Path (Join-Path $PackageRoot $directory) -Force | Out-Null
}

Copy-Item (Join-Path $SourceRoot 'DEPLOYMENT.md') (Join-Path $PackageRoot 'DEPLOYMENT.md') -Force
Copy-Item (Join-Path $SourceRoot 'public_html.htaccess.example') (Join-Path $PackageRoot 'public_html.htaccess.example') -Force

Push-Location $PackageRoot
try {
    composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction
}
finally {
    Pop-Location
}

if (-not (Test-Path (Join-Path $PackageRoot 'public/build'))) {
    throw 'Compiled frontend assets are missing.'
}
if (-not (Test-Path (Join-Path $PackageRoot 'vendor/autoload.php'))) {
    throw 'Production Composer dependencies are missing.'
}

Compress-Archive -Path (Join-Path $PackageRoot '*') -DestinationPath $ArchivePath -Force

Write-Host "Deployment package created: $PackageRoot"
Write-Host "Deployment archive created: $ArchivePath"
