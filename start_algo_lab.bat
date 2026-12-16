@echo off
title Algo_Trading - One-Click Quant Lab Launcher
setlocal

set "ROOT_DIR=%~dp0"
set "BACKEND_DIR=%ROOT_DIR%backend"
set "APACHE_EXE=C:\xampp\apache\bin\httpd.exe"
set "APACHE_DIR=C:\xampp\apache"

echo ============================================================
echo   Algo_Trading Quant Lab - One-Click Launcher
echo ============================================================
echo.

:CHECK_APACHE
powershell -NoProfile -Command "try { $c = New-Object Net.Sockets.TcpClient('127.0.0.1', 80); $c.Close(); exit 0 } catch { exit 1 }"
if %ERRORLEVEL% EQU 0 goto APACHE_READY

echo [1/3] Starting XAMPP Apache silently in background...
if not exist "%APACHE_EXE%" goto APACHE_MISSING
powershell -NoProfile -Command "Start-Process -FilePath 'C:\xampp\apache\bin\httpd.exe' -WorkingDirectory 'C:\xampp\apache' -WindowStyle Hidden"
ping -n 3 127.0.0.1 >NUL
goto APACHE_DONE

:APACHE_MISSING
echo [WARN] XAMPP Apache not found at %APACHE_EXE%. Start Apache from XAMPP Control Panel.
goto CHECK_BACKEND

:APACHE_READY
echo [1/3] XAMPP Apache (port 80) is already running.

:APACHE_DONE

:CHECK_BACKEND
powershell -NoProfile -Command "try { $c = New-Object Net.Sockets.TcpClient('127.0.0.1', 8001); $c.Close(); exit 0 } catch { exit 1 }"
if %ERRORLEVEL% EQU 0 goto BACKEND_READY

echo [2/3] Starting Python Backtest Backend on http://127.0.0.1:8001 ...
start "Algo_Trading Backend API 8001" /D "%BACKEND_DIR%" cmd /k python main.py

set /a WAIT_TRIES=0
:WAIT_BACKEND
set /a WAIT_TRIES+=1
if %WAIT_TRIES% GTR 20 goto BACKEND_TIMEOUT
ping -n 2 127.0.0.1 >NUL
powershell -NoProfile -Command "try { $c = New-Object Net.Sockets.TcpClient('127.0.0.1', 8001); $c.Close(); exit 0 } catch { exit 1 }"
if %ERRORLEVEL% NEQ 0 goto WAIT_BACKEND
echo       Backend API (127.0.0.1:8001) is READY!
goto OPEN_BROWSER

:BACKEND_TIMEOUT
echo [WARN] Backend is still starting in its terminal window. Opening browser anyway...
goto OPEN_BROWSER

:BACKEND_READY
echo [2/3] Python Backend API (127.0.0.1:8001) is already running.

:OPEN_BROWSER
echo [3/3] Opening Quant Lab UI and Strategy Manual in browser...
start "" "http://localhost/Algo_Trading/frontend/public/"
start "" "http://localhost/Algo_Trading/"

echo.
echo [DONE] Algo_Trading Quant Lab is live!
echo        Frontend UI : http://localhost/Algo_Trading/frontend/public/
echo        Manual      : http://localhost/Algo_Trading/
echo        Backend API : http://127.0.0.1:8001/
echo.
ping -n 3 127.0.0.1 >NUL
endlocal
