<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
require_once __DIR__ . '/comun.php';

// CONTROLADOR

$nick = trim($_GET['nick'] ?? '');
$provincia = trim($_GET['provincia'] ?? '');
$borrado = $_GET['borrado'] ?? '';
$fechaNac = trim($_GET['fecha_nacimiento'] ?? '');
$orden = $_GET['orden'] ?? 'nick';
$ordenes = ['nick'=>'nick', 'provincia'=>'provincia', 'nombre'=>'nombre'];
$ordenSql = $ordenes[$orden] ?? 'nick';
$sql = 'SELECT * FROM usuarios WHERE nick LIKE ? AND provincia LIKE ?';
$tipos = 'ss';
$argumentos = ['%' . $nick . '%', '%' . $provincia . '%'];
if ($borrado === '0' || $borrado === '1') {
    $sql .= ' AND borrado=?';
    $tipos .= 'i';
    $argumentos[] = (int)$borrado;
}
$sql .= " ORDER BY $ordenSql";
$consulta = $db->prepare($sql);
$parametros = [$tipos];
foreach ($argumentos as &$argumento) $parametros[] = &$argumento;
call_user_func_array([$consulta, 'bind_param'], $parametros);
unset($argumento);
$consulta->execute();
$usuarios = $consulta->get_result();

$barraUbi = [
    ["TEXTO" => "Inicio", "LINK" => "/index.php"],
    ["TEXTO" => "Usuarios", "LINK" => ""],
];

// VISTA

inicioCabecera("Usuarios");
finCabecera();
inicioCuerpo("Usuarios", $barraUbi);
cuerpo($usuarios, $nick, $provincia, $borrado,$fechaNac, $orden, $ordenes);
finCuerpo();

function cuerpo(mysqli_result $usuarios, string $nick, string $provincia, string $borrado,string $fechaNac, string $orden, array $ordenes): void
{
    global $acceso;
?>
    <form method="get">
        <label>Nick <input name="nick" value="<?= escapar($nick) ?>"></label>
        <label>Provincia <input name="provincia" value="<?= escapar($provincia) ?>"></label>
        <label>Borrado <select name="borrado">
            <option value="">Todos</option>
            <option value="0" <?= $borrado === '0' ? 'selected' : '' ?>>No</option>
            <option value="1" <?= $borrado === '1' ? 'selected' : '' ?>>Si</option>
        </select></label>
        <label>Orden <select name="orden">
            <?php foreach ($ordenes as $clave => $columna): ?>
                <option value="<?= escapar($clave) ?>" <?= $orden === $clave ? 'selected' : '' ?>><?= escapar(ucfirst($clave)) ?></option>
            <?php endforeach; ?>
        </select></label>
        <button type="submit">Filtrar</button>
    </form>

    <?php if ($acceso->puedePermiso(3)): ?><p><a href="nuevoUsuario.php">Añadir usuario</a></p><?php endif; ?>
    <div class="tabla-contenedor">
    <table class="tabla tabla-usuarios">
        <thead><tr><th>Foto</th><th>Nick</th><th>Nombre</th><th>Provincia</th><th>Fecha Nacimiento</th><th>Borrado</th><th>Acciones</th></tr></thead>
        <tbody>
        <?php $fila = 0; while ($usuario = $usuarios->fetch_assoc()): $fila++; ?>
            <tr class="<?= $fila % 2 === 0 ? 'par' : 'impar' ?>">
                <td><img src="<?= escapar(urlFotoUsuario($usuario)) ?>" alt="Foto de <?= escapar($usuario['nick']) ?>" width="64" height="64" style="object-fit:cover;border-radius:50%"></td>
                <td><?= escapar($usuario['nick']) ?></td>
                <td><?= escapar($usuario['nombre']) ?></td>
                <td><?= escapar($usuario['provincia']) ?></td>
                <td><?= escapar($usuario['fecha_nacimiento']) ?></td>
                <td><?= $usuario['borrado'] ? 'Si' : 'No' ?></td>
                <td class="acciones-usuario"><a href="verUsuario.php?id=<?= (int)$usuario['cod_usuario'] ?>">Ver</a>
                    <?php if ($acceso->puedePermiso(3)): ?><a href="modificarUsuario.php?id=<?= (int)$usuario['cod_usuario'] ?>">Modificar</a><a href="borrarUsuario.php?id=<?= (int)$usuario['cod_usuario'] ?>">Borrar</a><?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    </div>
<?php
}
