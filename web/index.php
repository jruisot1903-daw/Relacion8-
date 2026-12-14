<?php
include_once(dirname(__FILE__) . "/cabecera.php");

// CONTROLADOR

// El login es la primera pagina para las visitas sin una sesion validada.
if (!$acceso->hayUsuario()) {
    header("Location: /aplicacion/acceso/login.php");
    exit;
}

$barraUbi = [
    ["TEXTO" => "Inicio", "LINK" => ""],
];

// VISTA

inicioCabecera("Inicio");
finCabecera();
inicioCuerpo("Inicio", $barraUbi);
cuerpo($acceso);
finCuerpo();

function cuerpo(Acceso $acceso): void
{
?>
    <h2>Bienvenido</h2>
    <p>Hola, <strong><?= htmlspecialchars($acceso->getNombre(), ENT_QUOTES, 'UTF-8') ?></strong>. Ya puedes usar las opciones del menu.</p>
<?php
}
