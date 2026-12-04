@echo off
chcp 65001 >nul
cd /d "%~dp0"
call "%~dp0start-db.bat"
php artisan serve --host=127.0.0.1 --port=8000
