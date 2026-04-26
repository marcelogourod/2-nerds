@echo off
REM 2 Nerds Portal - Start Script (Windows)
REM Inicia o servidor PHP para desenvolvimento

echo.
echo ================================================
echo   2 Nerds Portal - Starting Development Server
echo ================================================
echo.

cd portal\public

echo [*] Starting PHP server on localhost:8000...
echo [*] Press Ctrl+C to stop
echo.
echo [+] Portal: http://localhost:8000
echo [+] Admin:  http://localhost:8000/admin
echo.

php -S localhost:8000

pause
