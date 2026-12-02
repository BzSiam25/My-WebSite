@echo off
title Portfolio Launcher
cd /d "%~dp0"

where php >nul 2>nul || (echo [ERROR] PHP paoa jayni. PHP install kore PATH e add korun. & pause & exit /b 1)
where npm >nul 2>nul || (echo [ERROR] Node/npm paoa jayni. & pause & exit /b 1)

echo Starting Laravel backend on http://127.0.0.1:8000 ...
if not exist "%~dp0backend\public\storage\uploads" (
  rmdir "%~dp0backend\public\storage" 2>nul
  pushd "%~dp0backend" & php artisan storage:link & popd
)
start "Backend - Laravel" cmd /k "cd /d "%~dp0backend" && php artisan migrate --force && php artisan serve"

echo Starting React frontend on http://localhost:5173 ...
start "Frontend - Vite" cmd /k "cd /d "%~dp0frontend" && npm run dev"

timeout /t 6 >nul
start "" http://localhost:5173
echo Done. Duita window khola thakbe - bondho korle server bondho hoye jabe.
