@echo off
setlocal
title ZAZA SCM Launcher

set "PHP_EXE=C:\xampp\php\php.exe"
set "APP_URL=http://127.0.0.1:8001/login"

if not exist "%PHP_EXE%" (
    echo PHP was not found at: %PHP_EXE%
    echo Install XAMPP or update PHP_EXE in this file.
    pause
    exit /b 1
)

netstat -ano | findstr /r /c:":8001 .*LISTENING" >nul
if errorlevel 1 (
    start "ZAZA SCM Server" /B "%PHP_EXE%" artisan serve --host=127.0.0.1 --port=8001
    timeout /t 2 /nobreak >nul
)

start "" "%APP_URL%"
endlocal
