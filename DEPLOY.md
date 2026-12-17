# Despliegue en Producción con Docker

Este proyecto corre sobre **Laravel 11 + PHP 8.4** dentro de un contenedor Debian Bookworm con Apache, `pdo_pgsql`, `msodbcsql18`, `sqlsrv`, `pdo_sqlsrv`, `gd` y `zip`. Esto permite ejecutarlo incluso en servidores Linux antiguos (como **CentOS 7**) sin modificar el PHP del sistema.

## 1. Clonar y configurar `.env`

```bash
git clone https://github.com/Iedimes/tableropwa.git
cd tableropwa
cp .env.example .env
nano .env
```

Configurá al menos:
- `APP_URL` (URL pública o IP del servidor)
- `APP_PORT` (puerto del host donde responderá el contenedor, por defecto `8080`)
- `APP_KEY` (si aún no tenés una clave, generála en el paso 3)
- Credenciales de PostgreSQL (`DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`)
- Credenciales de SQL Server (`DB_HOST_SECOND`, `DB_DATABASE_SECOND`, `DB_USERNAME_SECOND`, `DB_PASSWORD_SECOND`, y las `*_SECOND2` si aplican)
- `GOOGLE_API_KEY` (si usan mapas)

> **Nota sobre `DB_HOST`:** Si PostgreSQL corre en el mismo servidor Linux donde está Docker, en `.env` usá la IP del host (o `172.17.0.1`) en lugar de `127.0.0.1`, y verificá que PostgreSQL escuche en esa interfaz (`listen_addresses` y `pg_hba.conf`).

## 2. Construir y levantar el contenedor

Con Docker Compose v2:
```bash
docker compose up -d --build
```

O con `docker-compose` v1 (común en CentOS 7):
```bash
docker-compose up -d --build
```

## 3. Generar `APP_KEY` (solo la primera vez, si quedó vacío)

```bash
docker exec tableropwa php artisan key:generate --show
```
Copiá el valor `base64:...` resultante en `APP_KEY=` dentro de tu `.env` y reiniciá el contenedor:

```bash
docker compose restart
# o: docker-compose restart
```

## 4. Verificar funcionamiento y logs

```bash
docker ps
docker logs -f tableropwa
curl -I http://127.0.0.1:8080/login
```

Los logs de Laravel también quedan disponibles directamente en `./storage/logs/`.

## 5. Actualizar a una nueva versión en producción

```bash
git pull origin main
docker compose up -d --build
```
