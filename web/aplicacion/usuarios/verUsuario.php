<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
require_once __DIR__ . '/comun.php';

// CONTROLADOR

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$usuario = $id ? obtenerUsuario($id) : null;
if (!$usuario) {
    http_response_code(404);
    exit('Usuario no encontrado.');
}
$barraUbi = [
    ["TEXTO" => "Inicio", "LINK" => "/index.php"],
    ["TEXTO" => "Usuarios", "LINK" => "/aplicacion/usuarios/index.php"],
    ["TEXTO" => "Ver usuario", "LINK" => ""],
];

// VISTA

inicioCabecera("Ver usuario");
finCabecera();
inicioCuerpo("Ver usuario", $barraUbi);
cuerpo($usuario, (int)$id);
finCuerpo();

function cuerpo(array $usuario, int $id): void
{
    global $acceso;
?>
    <dl>
        <?php foreach (['nick'=>'Nick', 'nombre'=>'Nombre', 'nif'=>'NIF', 'direccion'=>'Direccion', 'poblacion'=>'Poblacion', 'provincia'=>'Provincia', 'cp'=>'CP', 'fecha_nacimiento'=>'Fecha de nacimiento'] as $campo => $etiqueta): ?>
            <dt><?= escapar($etiqueta) ?></dt><dd><?= escapar($usuario[$campo] ?? '') ?></dd>
        <?php endforeach; ?>
        <dt>Borrado</dt><dd><?= $usuario['borrado'] ? 'Si' : 'No' ?></dd>
        <dt>Foto</dt><dd><img width="160" src="<?= escapar(urlFotoUsuario($usuario)) ?>" alt="Foto de <?= escapar($usuario['nick']) ?>"></dd>
    </dl>
    <p>
        <?php if ($acceso->puedePermiso(3)): ?>
            <a href="modificarUsuario.php?id=<?= $id ?>">Modificar</a> |
            <a href="borrarUsuario.php?id=<?= $id ?>">Borrar</a> |
        <?php endif; ?>
        <a href="index.php">Volver</a>
    </p>
<?php
}
