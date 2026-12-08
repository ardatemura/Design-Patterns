@echo off
chcp 65001 >nul
set PROJE=C:\Users\adrie\magaza

if not exist "%PROJE%\artisan" (
  echo Laravel projesi bulunamadi: %PROJE%
  pause
  exit /b 1
)

echo Dosyalar kopyalaniyor...
for %%D in (app database resources routes tests) do xcopy "%~dp0%%D" "%PROJE%\%%D" /E /I /Y >nul

cd /d "%PROJE%"
echo.
echo Veritabani sifirlansin mi? Sifirlarsan girdigin tum veriler silinir, ornek urunler yeniden yuklenir.
set /p CEVAP=Sifirla (E/H):
if /i "%CEVAP%"=="E" (
  php artisan migrate:fresh --seed --force
) else (
  php artisan migrate --force
)

echo.
echo Site aciliyor: http://127.0.0.1:8000  (Yonetim: /orders)
echo Kapatmak icin bu pencerede Ctrl+C tuslarina bas.
start "" cmd /c "timeout /t 4 >nul & start http://127.0.0.1:8000"
php artisan serve
