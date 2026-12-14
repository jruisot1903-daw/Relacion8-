<?php
if (!$acceso->hayUsuario() || !$acceso->puedePermiso(2)) {
    header('Location: /aplicacion/acceso/login.php');
    exit;
}
$db = $acl->conexion();
if (!$db) {
    http_response_code(500);
    exit('No se pudo conectar con MySQL. Comprueba .env y que exista la base practica9.');
}

function exigirEdicion(): void
{
    global $acceso;
    if (!$acceso->puedePermiso(3)) {
        http_response_code(403);
        exit('No tienes permiso para editar usuarios.');
    }
}

function obtenerUsuario(int $id): ?array
{
    global $db;
    $q = $db->prepare('SELECT * FROM usuarios WHERE cod_usuario=?');
    $q->bind_param('i', $id);
    $q->execute();
    return $q->get_result()->fetch_assoc() ?: null;
}

function escapar($valor): string
{
    return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
}

function urlFotoUsuario(array $usuario): string
{
    $nombre = trim((string)($usuario['foto'] ?? ''));
    if ($nombre === '' || $nombre === 'error_320x320.png' || !is_file(dirname(__DIR__, 2) . '/imagenes/fotos/' . basename($nombre))) {
        $nombre = 'SinFoto.png';
    }
    return '/imagenes/fotos/' . rawurlencode($nombre);
}

function campo(string $name, string $label, array $usuario = [], string $type = 'text'): void
{
    $maximos = ['nick'=>50, 'nombre'=>50, 'nif'=>10, 'direccion'=>50, 'poblacion'=>30, 'provincia'=>30, 'cp'=>5];
    $value = $usuario[$name] ?? '';
    $readonly = $name === 'nick' && isset($usuario['cod_usuario']) ? ' readonly' : '';
    echo '<p><label>' . escapar($label) . ' <input name="' . escapar($name) . '" type="' . escapar($type) . '" value="' . escapar($value) . '" maxlength="' . ($maximos[$name] ?? 50) . '"' . $readonly . '></label></p>';
}

function rolesSelect(?int $selected = null): void
{
    global $acl;
    echo '<p><label>Rol <select name="rol" required>';
    foreach ($acl->dameRoles() as $id => $nombre) {
        echo '<option value="' . (int)$id . '"' . ($id === $selected ? ' selected' : '') . '>' . escapar($nombre) . '</option>';
    }
    echo '</select></label></p>';
}

function formularioUsuario(array $usuario = [], bool $nuevo = false): void
{
    global $acl;
    foreach (['nick'=>'Nick', 'nombre'=>'Nombre', 'nif'=>'NIF', 'direccion'=>'Direccion', 'poblacion'=>'Poblacion', 'provincia'=>'Provincia', 'cp'=>'CP'] as $name => $label) {
        campo($name, $label, $usuario);
    }
    echo '<p><label>Fecha de nacimiento <input name="fecha_nacimiento" type="date" value="' . escapar($usuario['fecha_nacimiento'] ?? '') . '"></label></p>';
    $cod = isset($usuario['nick']) ? $acl->getCodUsuario($usuario['nick']) : false;
    rolesSelect($cod !== false ? $acl->getUsuarioRole($cod) : null);
    if ($nuevo) {
        echo '<p><label>Contrasena <input type="password" name="password" required minlength="1"></label></p>';
        echo '<p><label>Confirmar contrasena <input type="password" name="confirmar" required></label></p>';
    }
    echo '<p>Foto actual:<br><img src="' . escapar(urlFotoUsuario($usuario)) . '" alt="Foto de usuario" width="120"></p>';
    echo '<p><label>Nueva foto (PNG) <input type="file" name="foto" accept="image/png"></label></p>';
}

function guardarFoto(array &$errores, string $nick): string
{
    if (empty($_FILES['foto']['name'])) return '';
    if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
        $errores[] = 'No se pudo subir la foto.';
        return '';
    }
    $info = getimagesize($_FILES['foto']['tmp_name']);
    if (!$info || $info[2] !== IMAGETYPE_PNG) {
        $errores[] = 'La foto debe estar en formato PNG.';
        return '';
    }
    if (!preg_match('/^[A-Za-z0-9_-]{1,50}$/', $nick)) {
        $errores[] = 'El Nick solo puede contener letras, numeros, guion y guion bajo para usarlo como nombre de archivo.';
        return '';
    }
    $directorio = dirname(__DIR__, 2) . '/imagenes/fotos';
    if (!is_dir($directorio) && !mkdir($directorio, 0775, true) && !is_dir($directorio)) {
        $errores[] = 'No se pudo crear la carpeta de fotos.';
        return '';
    }
    $nombre = $nick . '.png';
    if (!move_uploaded_file($_FILES['foto']['tmp_name'], $directorio . '/' . $nombre)) {
        $errores[] = 'No se pudo guardar la foto.';
        return '';
    }
    return $nombre;
}

function validarDatos(array $datos, array &$errores, bool $nuevo): void
{
    $maximos = ['nick'=>50, 'nombre'=>50, 'nif'=>10, 'direccion'=>50, 'poblacion'=>30, 'provincia'=>30, 'cp'=>5];
    foreach ($maximos as $campo => $maximo) {
        $valor = trim($datos[$campo] ?? '');
        if (mb_strlen($valor) > $maximo || ($nuevo && $campo === 'nick' && ($valor === '' || !preg_match('/^[A-Za-z0-9_-]{1,50}$/', $valor)))) {
            $errores[] = "Revisa el campo $campo. Para Nick usa letras, numeros, guion o guion bajo.";
        }
    }
    if ($datos['cp'] !== '' && !preg_match('/^[0-9]{5}$/', trim($datos['cp']))) {
        $errores[] = 'El codigo postal debe tener cinco cifras.';
    }
    if (!empty($datos['fecha_nacimiento'])) {
        $fecha = DateTime::createFromFormat('!Y-m-d', $datos['fecha_nacimiento']);
        $erroresFecha = DateTime::getLastErrors();
        if (!$fecha || ($erroresFecha !== false && ($erroresFecha['warning_count'] > 0 || $erroresFecha['error_count'] > 0)) || $fecha->format('Y-m-d') !== $datos['fecha_nacimiento']) {
            $errores[] = 'Fecha de nacimiento no valida.';
        }
    }
}

function datosPost(): array
{
    $datos = [];
    foreach (['nick', 'nombre', 'nif', 'direccion', 'poblacion', 'provincia', 'cp', 'fecha_nacimiento'] as $campo) {
        $datos[$campo] = trim($_POST[$campo] ?? '');
    }
    $datos['nick'] = mb_strtolower($datos['nick']);
    $datos['cp'] = $datos['cp'] ?: '00000';
    $datos['fecha_nacimiento'] = $datos['fecha_nacimiento'] ?: null;
    return $datos;
}

