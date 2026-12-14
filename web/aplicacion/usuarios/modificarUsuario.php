<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
require_once __DIR__ . '/comun.php';
exigirEdicion();

// CONTROLADOR

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$actual = $id ? obtenerUsuario($id) : null;
if (!$actual) {
    http_response_code(404);
    exit('Usuario no encontrado.');
}
$datos = $_SERVER['REQUEST_METHOD'] === 'POST' ? datosPost() : $actual;
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos['nick'] = $actual['nick'];
    validarDatos($datos, $errores, false);
    if (!isset($_POST['rol']) || !$acl->existeRole((int)$_POST['rol'])) $errores[] = 'Selecciona un rol válido.';
    $foto = guardarFoto($errores, $actual['nick']);
    if (!empty($_POST['password']) && $_POST['password'] !== ($_POST['confirmar'] ?? '')) $errores[] = 'Las contraseñas no coinciden.';

    if (!$errores) {
        $db->begin_transaction();
        try {
            $consulta = $db->prepare("UPDATE usuarios SET nombre=?,nif=?,direccion=?,poblacion=?,provincia=?,cp=?,fecha_nacimiento=?,foto=IF(?<>'',?,foto) WHERE cod_usuario=?");
            $consulta->bind_param('sssssssssi', $datos['nombre'], $datos['nif'], $datos['direccion'], $datos['poblacion'], $datos['provincia'], $datos['cp'], $datos['fecha_nacimiento'], $foto, $foto, $id);
            if (!$consulta->execute()) throw new RuntimeException('Error al modificar el usuario.');

            $codAcl = $acl->getCodUsuario($actual['nick']);
            if ($codAcl === false || !$acl->setNombre($codAcl, $datos['nombre']) || !$acl->setUsuarioRole($codAcl, (int)$_POST['rol'])) {
                throw new RuntimeException('No se pudo sincronizar la ACL.');
            }
            if (!empty($_POST['password']) && !$acl->setContrasenia($codAcl, $_POST['password'])) {
                throw new RuntimeException('No se pudo cambiar la contraseña.');
            }
            $db->commit();
            header("Location: verUsuario.php?id=$id");
            exit;
        } catch (Throwable $e) {
            $db->rollback();
            $errores[] = $e->getMessage();
        }
    }
}

$barraUbi = [
    ["TEXTO" => "Inicio", "LINK" => "/index.php"],
    ["TEXTO" => "Usuarios", "LINK" => "/aplicacion/usuarios/index.php"],
    ["TEXTO" => "Modificar usuario", "LINK" => ""],
];

// VISTA

inicioCabecera("Modificar usuario");
finCabecera();
inicioCuerpo("Modificar usuario", $barraUbi);
cuerpo($datos, $errores, (int)$id);
finCuerpo();

function cuerpo(array $datos, array $errores, int $id): void
{
?>
    <form method="post" enctype="multipart/form-data">
        <?php foreach ($errores as $error): ?><p style="color:red"><?= escapar($error) ?></p><?php endforeach; ?>
        <?php formularioUsuario($datos); ?>
        <p>Contraseña nueva (opcional) <input type="password" name="password">
            <input type="password" name="confirmar" placeholder="Confirmar contraseña"></p>
        <button type="submit">Guardar cambios</button>
        <a href="verUsuario.php?id=<?= $id ?>">Cancelar</a> |
        <a href="index.php">Listado</a>
    </form>
<?php
}
