@echo off
REM 2 Nerds Agent - Run Script (Windows)

echo.
echo ================================================
echo   2 Nerds Agent - Pipeline Execution
echo ================================================
echo.

if not exist "venv\" (
    echo [!] Virtual environment not found!
    echo [*] Creating venv...
    python -m venv venv
    echo [*] Installing dependencies...
    call venv\Scripts\activate.bat
    pip install -r requirements.txt
) else (
    call venv\Scripts\activate.bat
)

echo.
echo Select an option:
echo.
echo 1. Run FULL pipeline (collect, process, generate, publish)
echo 2. Collect news only
echo 3. Process events only
echo 4. Generate content only
echo 5. Publish ready events only
echo.

set /p option="Enter option (1-5): "

if "%option%"=="1" (
    echo.
    echo [*] Running FULL pipeline...
    python pipeline.py full
) else if "%option%"=="2" (
    echo.
    echo [*] Collecting news...
    python pipeline.py collect
) else if "%option%"=="3" (
    echo.
    echo [*] Processing events...
    python pipeline.py process
) else if "%option%"=="4" (
    echo.
    echo [*] Generating content...
    python pipeline.py generate
) else if "%option%"=="5" (
    echo.
    echo [*] Publishing...
    python pipeline.py publish
) else (
    echo [!] Invalid option
)

echo.
echo [+] Done!
echo.

pause
