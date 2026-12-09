@echo off
title Toufiq Car Hub BD - Local Web Server
color 0b
cd /d "%~dp0"

echo =======================================================================
echo          TOUFIQ CAR HUB BD - AUTOMOBILE MARKETPLACE
echo =======================================================================
echo.
echo   [1] Initializing PHP 8.2 Development Server...
echo   [2] Database: SQLite (Auto-initialized with 25+ BMW vehicles)
echo   [3] Admin Credentials:
echo       - URL:      http://localhost:8000/admin/login.php
echo       - Username: admin
echo       - Password: admin123
echo.
echo   Opening browser at http://localhost:8000 ...
echo   Press CTRL + C at any time to stop the server.
echo =======================================================================
echo.

start "" "http://localhost:8000"
php -S localhost:8000
pause
