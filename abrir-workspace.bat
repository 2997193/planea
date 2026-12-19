@echo off
rem ============================================================
rem  Abre la terminal del workspace de Laradock (proyecto Planea).
rem  Doble clic y listo. Tiene que estar en la raiz del repo,
rem  al lado de las carpetas laradock\ y planea\.
rem ============================================================

rem %~dp0 = la carpeta donde esta este .bat, este donde este el repo
cd /d "%~dp0laradock" || (echo No encuentro la carpeta laradock al lado de este .bat & pause & exit /b 1)

rem La primera vez crea laradock\.env a partir de la plantilla
if not exist .env copy .env.example .env >nul

rem Si Docker Desktop esta apagado, lo enciende y espera hasta 3 minutos
docker info >nul 2>&1 || (
  echo Encendiendo Docker Desktop...
  docker desktop start --timeout 180 >nul 2>&1
)
docker info >nul 2>&1 || (echo Docker Desktop no arranca. Abrelo a mano y vuelve a intentarlo. & pause & exit /b 1)

echo Levantando nginx, php-fpm y workspace. La primera vez tarda 10-20 minutos...
docker compose up -d nginx php-fpm workspace || (echo Fallo al levantar los contenedores, mira el error de arriba. & pause & exit /b 1)

rem Terminal Linux dentro del workspace, en la carpeta de Laravel. Escribe exit para salir.
docker compose exec --user=laradock --workdir /var/www/planea workspace bash
