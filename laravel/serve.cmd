@echo off
setlocal
cd /d "%~dp0"
set "PKG=%LOCALAPPDATA%\Microsoft\WinGet\Packages"
for /d %%D in ("%PKG%\PHP.PHP.8.3*") do set "PHP_DIR=%%D"
if defined PHP_DIR set "PATH=%PHP_DIR%;%PATH%"
where php >nul 2>&1
if errorlevel 1 (
  echo PHP was not found. Run: winget install PHP.PHP.8.3
  echo Then open a new Command Prompt or use serve.cmd again.
  exit /b 127
)
php artisan serve --host=127.0.0.1 --port=8000 %*