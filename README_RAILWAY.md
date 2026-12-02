# Academia Triunfadores - Railway (PHP + MySQL)

## Subir a GitHub
Sube el contenido de la carpeta (no la carpeta misma). `Dockerfile` debe quedar en la raíz.

## Railway
1. Crea un servicio **MySQL** en el proyecto.
2. Agrega el servicio web desde tu repositorio de GitHub.
3. En **Variables** del servicio web agrega:
   - `MYSQLHOST` = `${{MySQL.MYSQLHOST}}`
   - `MYSQLPORT` = `${{MySQL.MYSQLPORT}}`
   - `MYSQLUSER` = `${{MySQL.MYSQLUSER}}`
   - `MYSQLPASSWORD` = `${{MySQL.MYSQLPASSWORD}}`
   - `MYSQLDATABASE` = `${{MySQL.MYSQL_DATABASE}}`
   (Cambia `MySQL` si tu servicio tiene otro nombre.)
4. Espera a que el despliegue esté **Active**.

## Usuario de prueba
En MySQL → Database → Query ejecuta `CREATE_USUARIO.sql` (usuario `alumna`, contraseña `1234`).

## Páginas
- `index.html`, `nosotros.html`, `galeria.html`, `contactos.html`: públicas.
- `login.html` → `login.php` → `pagina.html` si el usuario es correcto.
- `contactos.html` → `envio.php` guarda en la tabla `datos`.
