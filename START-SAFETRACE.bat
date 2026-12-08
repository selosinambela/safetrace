@echo off
cd /d "%~dp0"
where docker >nul 2>&1 || (echo Install Docker Desktop terlebih dahulu. & pause & exit /b 1)
docker compose up --build -d
if errorlevel 1 (echo Instalasi gagal. Periksa Docker Desktop dan koneksi internet. & pause & exit /b 1)
echo SafeTrace: http://localhost:8000
echo Jika halaman belum siap, cek: docker compose logs app
start "" "http://localhost:8000"
pause
