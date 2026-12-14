<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
require_once __DIR__ . '/comun.php';
exigirEdicion();

// CONTROLADOR

$datos = datosPost();
$errores = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarDatos($datos, $errores, true);
    if (($_POST['password'] ?? '') !== ($_POST['confirmar'] ?? '')) $errores[] = 'Las contraseñas no coinciden.';
    if (!isset($_POST['rol']) || !$acl->existeRole((int)$_POST['rol'])) $errores[] = 'Selecciona un rol válido.';
    if ($acl->existeUsuario($datos['nick'])) $errores[] = 'Ese Nick ya existe en la ACL.';
    $foto = guardarFoto($errores, $datos['nick']);

    if (!$errores) {
        $db->begin_transaction();
        try {
            $consulta = $db->prepare('INSERT INTO usuarios (nick,nombre,nif,direccion,poblacion,provincia,cp,fecha_nacimiento,foto) VALUES (?,?,?,?,?,?,?,?,?)');
            $fotoGuardada = $foto ?: 'SinFoto.png';
            $consulta->bind_param('sssssssss', $datos['nick'], $datos['nombre'], $datos['nif'], $datos['direccion'], $datos['poblacion'], $datos['provincia'], $datos['cp'], $datos['fecha_nacimiento'], $fotoGuardada);
            if (!$consulta->execute()) throw new RuntimeException('No se pudo guardar el usuario.');
            $id = (int)$db->insert_id;
            if (!$acl->anadirUsuario($datos['nombre'], $datos['nick'], $_POST['password'], (int)$_POST['rol'])) throw new RuntimeException('No se pudo guardar el usuario en la ACL.');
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
    ["TEXTO" => "Nuevo usuario", "LINK" => ""],
];

// VISTA

inicioCabecera("Nuevo usuario");
finCabecera();
inicioCuerpo("Nuevo usuario", $barraUbi);
cuerpo($datos, $errores);
finCuerpo();

function cuerpo(array $datos, array $errores): void
{
?>
    <form method="post" enctype="multipart/form-data">
        <?php foreach ($errores as $error): ?><p style="color:red"><?= escapar($error) ?></p><?php endforeach; ?>
        <?php formularioUsuario($datos, true); ?>
        <button type="submit">Guardar</button>
        <a href="index.php">Cancelar</a>
    </form>
<?php
}
