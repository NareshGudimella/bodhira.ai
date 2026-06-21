@echo off
REM Start the Bodhira dev server using the portable PHP 8.4 (NOT the broken XAMPP 8.0).
REM Usage:  serve.bat        (double-click or run from this folder)
cd /d "%~dp0"
"%~dp0php84\php.exe" artisan serve --host=127.0.0.1 --port=8000
