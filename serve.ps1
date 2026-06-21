# Start the Bodhira dev server using the portable PHP 8.4 (NOT the broken XAMPP 8.0).
# Usage:  .\serve.ps1
$php = Join-Path $PSScriptRoot 'php84\php.exe'
& $php artisan serve --host=127.0.0.1 --port=8000
