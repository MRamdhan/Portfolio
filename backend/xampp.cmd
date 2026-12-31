@echo off
setlocal
cd /d "%~dp0"
set "PHP_INI_SCAN_DIR=%CD%\php-local"
if /i "%~1"=="install" (
    call composer install
    exit /b
)
php artisan %*
