@echo off
setlocal
cd /d "%~dp0"

where node >nul 2>&1
if errorlevel 1 (
    if exist "%ProgramFiles%\nodejs\node.exe" set "PATH=%ProgramFiles%\nodejs;%PATH%"
    if exist "%ProgramFiles(x86)%\nodejs\node.exe" set "PATH=%ProgramFiles(x86)%\nodejs;%PATH%"
    if exist "%LOCALAPPDATA%\Programs\nodejs\node.exe" set "PATH=%LOCALAPPDATA%\Programs\nodejs;%PATH%"
)

where npm >nul 2>&1
if errorlevel 1 (
    echo.
    echo [ERROR] Node.js ^(node / npm^) is not installed on this Windows PC.
    echo.
    echo Please install Node.js LTS first:
    echo   1. Download and install from: https://nodejs.org/
    echo      ^(Or run: winget install OpenJS.NodeJS.LTS^)
    echo   2. Reopen Command Prompt or double-click start.bat again.
    echo.
    pause
    exit /b 1
)

if not exist "node_modules\.bin\tsx.cmd" (
    echo Installing dependencies ^(npm install^)...
    call npm install
    if errorlevel 1 (
        echo.
        echo [ERROR] npm install failed.
        pause
        exit /b 1
    )
)

echo.
echo Starting REAL CHALLENGER BOYS ^(RCB^) on http://localhost:3000 ...
echo Admin Panel: http://localhost:3000/admin
echo.
call npm run dev
if errorlevel 1 pause
