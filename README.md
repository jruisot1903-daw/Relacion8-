## PRACTICAS PRIMER TRIMESTRE ##
Este proyecto contiene la estructura para las prácticas que se irán realizando a lo largo del primer trimestre del módulo de DWS  
Para el desarrollo/depuración de las mismas se usará un contenedor docker preconfigurado con Apache-PHP-xDebug para el que acompaño un fichero para la carga  
La estructura inicial del repositorio es:  
* ./web: Raíz del sitio
* docker-compose.yml: Fichero para la generación del contenedor (solo PHP).
* docker-compose-bd.yml: Fichero para la generación del contenedor (PHP-MySql- phpmyadmin)

### PASOS A SEGUIR PARA LA PUESTA EN MARCHA Y DEPURACIÓN ###
1. Crear en nuestro github propio un Fork de este repositorio
2. Clonar el repositorio localmente en nuestro ordenador.  
```git clone ruta_vuestro_repositorio```  
  
3. Añadir una configuración de depuración para PHP  
Se debe configurar para que enlace xDebug con el contenedor.  
Para ello, modificar el archivo para que quede:  
```

    {
            "name": "Listen for Xdebug",
            "type": "php",
            "request": "launch",
            "port": 9003,
            "pathMappings":{
                "/var/www/html":"${workspaceRoot}/web"
            }
        },
```
OJO: Para que funcione la depuración, debemos abrir en Visual Studio la carpeta base. ${workspaceRoot} hace referencia a la carpeta que hemos abierto en Visual Studio. Si vamos a usar otra estructura, debemos cambiar la línea para que haga correctamente el enlace.  
  
4. Depurar el código.
He creado dos ficheros Docker-compose. Uno solo con PHP (docker-compose.yml) y otro con PHP-mysql-phpmyadmin(docker-compose-bd).
Desde una terminal ejecutar el siguiente comando que activa el contenedor con el docker-compose deseeado.    
```docker compose -f docker-compose.yml up```  
A partir de aquí se activará la depuración en visual basic y procedemos a depurar.

### Relación 9 (MySQL y CRUD de usuarios)

El contenedor PHP se conecta al servicio Compose `bd`; phpMyAdmin está disponible en `http://localhost:8086` y la aplicación PHP en `http://localhost:8085`. `.env` se excluye de Git y debe contener `MYSQL_DATABASE=practica9` y las credenciales de MySQL.

1. Arranca los servicios: `docker compose -f docker-compose-bd.yml up -d`.
2. En phpMyAdmin, entra como `root` y ejecuta/importa `sql/practica9.sql`. Esto crea el esquema y tablas y concede acceso a `2daw` sobre `practica9`.
3. Crea el primer administrador desde PowerShell: `docker compose -f docker-compose-bd.yml exec php php /var/www/html/scripts/crear_admin.php admin "cambia-esta-clave"`.
4. Inicia sesión en `http://localhost:8085` con esas credenciales. El rol administrador incluye permisos 2 y 3; la gestión de usuarios aparece en el menú.

Las altas, cambios y borrados lógicos actualizan usuarios y ACL en una transacción. No ejecutes `docker compose down -v` salvo que quieras borrar el volumen MySQL persistente.