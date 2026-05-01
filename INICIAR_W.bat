@echo off
setlocal enabledelayedexpansion

:: 1. Buscar la IPv4 activa (ignorando la de Docker y VirtualBox)
set MY_IP=localhost
for /f "tokens=2 delims=:" %%a in ('ipconfig ^| findstr /C:"IPv4"') do (
    set "ip=%%a"
    set "ip=!ip: =!"
    :: Filtrar para asegurar que sea de tu red local (comunmente 192.168...)
    if "!ip:~0,7!"=="192.168" set MY_IP=!ip!
)

echo ========================================
echo   HAUM - Sistema de Domotica
echo   IP Detectada: %MY_IP%
echo ========================================

:: 2. Levantar los contenedores enviando la IP
docker-compose up -d --build

echo.
echo Lanzando interfaz en el navegador...
timeout /t 5 /nobreak > NUL
start http://%MY_IP%/rodrigoreyes10/inicio.php

echo Proceso terminado.
pause