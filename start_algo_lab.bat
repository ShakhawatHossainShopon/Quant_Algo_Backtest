@echo off
title Algo_Trading - One-Click Quant Lab Launcher
setlocal

set "ROOT_DIR=%~dp0"
set "BACKEND_DIR=%ROOT_DIR%backend"
set "APACHE_EXE=C:\xampp\apache\bin\httpd.exe"
set "APACHE_START=C:\xampp\apache_start.bat"

echo ============================================================
echo   Algo_Trading Quant Lab - One-Click Launcher
echo ============================================================
echo.

:: 1. Ensure XAMPP Apache is running (port 80)
tasklist /FI "IMAGENAME eq httpd.exe" 2>NUL | find /I "httpd.exe" >NUL
if %ERRORLEVEL% NEQ 0 (
    echo [1/3] Starting XAMPP Apache...
    if exist "%APACHE_START%" (
        start "XAMPP Apache" /MIN cmd /c ""%APACHE_START%""
    ) else if exist "%APACHE_EXE%" (
        start "XAMPP Apache" /MIN "%APACHE_EXE%"
    ) else (
        echo [WARN] XAMPP Apache not found at C:\xampp\. Please start Apache manually.
    )
    timeout /t 2 /nobreak >NUL
) else (
    echo [1/3] XAMPP Apache is already running.
)

:: 2. Ensure Python FastAPI Backend (127.0.0.1:8001) is running
powershell -NoProfile -Command "try { $c = New-Object Net.Sockets.TcpClient; $c.Connect('127.0.0.1', 8001); $c.Close(); exit 0 } catch { exit 1 }"
if %ERRORLEVEL% NEQ 0 (
    echo [2/3] Starting Python Backtest Backend on 127.0.0.1:8001...
    start "Algo_Trading Backend API (8001)" cmd /k "cd /d "%BACKEND_DIR%" && python main.py"
    echo       Waiting for backend API to initialize...
    powershell -NoProfile -Command "for ($i=0; $i -lt 20; $i++) { try { $c = New-Object Net.Sockets.TcpClient; $c.Connect('127.0.0.1', 8001); $c.Close(); exit 0 } catch { Start-Sleep -Milliseconds 500 } } exit 0"
) else (
    echo [2/3] Python Backend API (127.0.0.1:8001) is already running.
)

:: 3. Open Frontend Quant Lab & Strategy Manual in Browser
echo [3/3] Opening Quant Lab UI and Strategy Manual in browser...
start "" "http://localhost/Algo_Trading/frontend/public/"
start "" "http://localhost/Algo_Trading/"

echo.
echo [DONE] Algo_Trading Quant Lab is live!
echo        Frontend UI : http://localhost/Algo_Trading/frontend/public/
echo        Manual      : http://localhost/Algo_Trading/
echo        Backend API : http://127.0.0.1:8001/
echo.
timeout /t 3 /nobreak >NUL
endlocal
