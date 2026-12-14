<?php
// Inicialización inicial, exclusivamente desde la terminal del contenedor.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require_once dirname(__DIR__) . '/aplicacion/config/acceso_bd.php';
require_once dirname(__DIR__) . '/scripts/clases/curso2026/ACLBase.php';
require_once dirname(__DIR__) . '/scripts/clases/curso2026/ACLBD.php';
if ($argc < 3) { fwrite(STDERR, "Uso: php crear_admin.php <nick> <contraseña>\n"); exit(2); }
$nick=mb_strtolower(trim($argv[1])); $password=$argv[2];
$acl=new ACLBD($servidor,$usuario,$contrasena,$baseDatos);
if (!$acl->hayConexion()) { fwrite(STDERR,"No hay conexión con MySQL.\n"); exit(1); }
$acl->crearRolesIniciales(); $role=$acl->getCodRole('administrador'); $db=$acl->conexion();
if (!$role || $acl->existeUsuario($nick)) { fwrite(STDERR,"El rol no existe o el nick ya está ocupado.\n"); exit(1); }
$db->begin_transaction();
try {
    $q=$db->prepare('INSERT INTO usuarios(nick,nombre) VALUES (?,?)');
    $nombre='Administrador'; $q->bind_param('ss',$nick,$nombre); $q->execute();
    if (!$acl->anadirUsuario($nombre,$nick,$password,$role)) throw new RuntimeException('No se pudo crear el usuario ACL.');
    $db->commit(); fwrite(STDOUT,"Administrador creado. Inicia sesión y cambia la contraseña cuando corresponda.\n");
} catch (Throwable $e) { $db->rollback(); fwrite(STDERR,$e->getMessage()."\n"); exit(1); }
