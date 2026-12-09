@echo off
cd /d "%~dp0"
echo Site:  http://127.0.0.1:8000
echo Admin: http://127.0.0.1:8000/admin/login.php
php -S 127.0.0.1:8000 router.php
pause
