<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
require_once __DIR__ . '/comun.php';
exigirEdicion();

// CONTROLADOR

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$usuario = $id ? obtenerUsuario($id) : null;
if (!$usuario) {
    http_response_code(404);
    exit('Usuario no encontrado.');
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmar'])) {
    $db->begin_transaction();
    try {
        $consulta = $db->prepare('UPDATE usuarios SET borrado=1 WHERE cod_usuario=?');
        $consulta->bind_param('i', $id);
        if (!$consulta->execute()) throw new RuntimeException('Error al marcar el usuario como borrado.');
        $codAcl = $acl->getCodUsuario($usuario['nick']);
        if ($codAcl === false || !$acl->setBorrado($codAcl, true)) throw new RuntimeException('No se pudo sincronizar el borrado en la ACL.');
        $db->commit();
        header('Location: index.php');
        exit;
    } catch (Throwable $e) {
        $db->rollback();
        $error = $e->getMessage();
    }
}
$barraUbi = [
    ["TEXTO" => "Inicio", "LINK" => "/index.php"],
    ["TEXTO" => "Usuarios", "LINK" => "/aplicacion/usuarios/index.php"],
    ["TEXTO" => "Borrar usuario", "LINK" => ""],
];

// VISTA

inicioCabecera("Borrar usuario");
finCabecera();
inicioCuerpo("Borrar usuario", $barraUbi);
cuerpo($usuario, (int)$id, $error);
finCuerpo();

function cuerpo(array $usuario, int $id, string $error): void
{
?>
    <p>¿Confirmas el borrado lógico de <strong><?= escapar($usuario['nick']) ?></strong> (<?= escapar($usuario['nombre']) ?>)?</p>
    <?php if ($error !== ''): ?><p style="color:red"><?= escapar($error) ?></p><?php endif; ?>
    <p><img width="120" src="<?= escapar(urlFotoUsuario($usuario)) ?>" alt="Foto de <?= escapar($usuario['nick']) ?>"></p>
    <form method="post">
        <button type="submit" name="confirmar" value="1">Confirmar borrado</button>
        <a href="index.php">Cancelar y volver al listado</a>
    </form>
<?php
}
