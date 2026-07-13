@echo off
REM ============================================================
REM  Mebel Maaff - Dev Server Starter
REM  Double-click file ini, atau jalankan dari cmd.exe.
REM ============================================================

title Mebel Maaff - Dev Server
cd /d "%~dp0"

REM ---- 1. Cek PHP tersedia ----
where php >nul 2>&1
if errorlevel 1 (
    echo.
    echo [ERROR] PHP tidak ditemukan di PATH.
    echo Install PHP 8.4 lalu tambahkan ke environment variable PATH.
    echo Download: https://windows.php.net/download/
    echo.
    pause
    exit /b 1
)

REM ---- 2. Install dependencies jika vendor/ belum ada ----
if not exist "vendor\autoload.php" (
    echo.
    echo [SETUP] vendor/ belum ada. Menjalankan composer install...
    echo.
    call composer install --no-interaction
    if errorlevel 1 (
        echo.
        echo [ERROR] composer install gagal. Pastikan Composer terinstall.
        echo Download: https://getcomposer.org/Composer-Setup.exe
        echo.
        pause
        exit /b 1
    )
)

REM ---- 3. Setup .env jika belum ada ----
if not exist ".env" (
    echo.
    echo [SETUP] .env belum ada. Membuat dari .env.example...
    copy /y .env.example .env >nul
    if errorlevel 1 (
        echo [ERROR] gagal menyalin .env.example
        pause
        exit /b 1
    )
    call php artisan key:generate
)

REM ---- 4. Cari port kosong (mulai dari 8000) ----
set PORT=8000
for /L %%P in (8000,1,8099) do (
    netstat -ano | findstr /R "TCP.*:%%P .*LISTENING" >nul 2>&1
    if errorlevel 1 (
        set PORT=%%P
        goto :port_found
    )
)
echo.
echo [ERROR] Port 8000-8099 semua terpakai. Tutup server lain, atau edit PORT di file ini.
echo.
pause
exit /b 1

:port_found

REM ---- 5. Build Vite assets jika belum ----
if not exist "public\build\manifest.json" (
    echo.
    echo [SETUP] public/build/ belum ada. Menjalankan npm install + build...
    echo.
    call npm install
    if errorlevel 1 (
        echo [ERROR] npm install gagal. Pastikan Node.js terinstall.
        pause
        exit /b 1
    )
    call npm run build
    if errorlevel 1 (
        echo [WARN] npm run build gagal, lanjut tanpa build.
    )
)

REM ---- 6. Tampilkan info ----
echo.
echo  ========================================
echo    MEBEL MAAFF - DEV SERVER
echo  ========================================
echo    URL      : http://127.0.0.1:%PORT%
echo    Stop     : CTRL+C di window ini
echo  ========================================
echo.

REM ---- 7. Buka browser otomatis setelah 2 detik ----
start "" /min cmd /c "timeout /t 2 /nobreak >nul & start http://127.0.0.1:%PORT%"
echo Browser akan terbuka otomatis...
echo.

REM ---- 8. Jalankan server (foreground) ----
php artisan serve --port=%PORT%

echo.
echo Server dihentikan.
pause
