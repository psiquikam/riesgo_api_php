API y servicio web en PHP para registro e inicio de sesión
Archivos incluidos:
- api/register.php  -> registra un usuario (recibe JSON { "username": "...", "password": "..." })
- api/login.php     -> inicia sesión (recibe JSON { "username": "...", "password": "..." })
- api/config.php    -> configuración PDO (host, db, user, pass)
- public/.htaccess  -> Reglas para permitir acceso a /api
- sql/init.sql      -> script SQL para crear la base de datos y tabla users
- README.md         -> este archivo

Respuestas: JSON con estructura { "success": true/false, "message": "...", "data": {...} }

Seguridad:
- Las contraseñas se guardan con password_hash (BCRYPT).
- Se usan sentencias preparadas (PDO) para prevenir inyección SQL.

Instrucciones rápidas:
1. se Copia la carpeta `api` a el servidor web (por ejemplo, /var/www/html/riesgo_api_php/api)
2. se edita `api/config.php` con las credenciales de MySQL.
3. se ejecuta el SQL en `sql/init.sql` para crear la base de datos y tabla.
   mysql -u root -p < sql/init.sql
4. Prueba:
   curl -X POST -H "Content-Type: application/json" -d '{"username":"test","password":"12345"}' http://tu-servidor/api/register.php
   curl -X POST -H "Content-Type: application/json" -d '{"username":"test","password":"12345"}' http://tu-servidor/api/login.php
