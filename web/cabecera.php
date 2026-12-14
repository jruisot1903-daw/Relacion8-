<?php 
define("RUTABASE", dirname(__FILE__));
//define("MODO_TRABAJO","produccion"); //en "produccion o en desarrollo
define("MODO_TRABAJO","desarrollo"); //en "produccion o en desarrollo

if (MODO_TRABAJO=="produccion")
    error_reporting(0);
    else 
        error_reporting(E_ALL);  

date_default_timezone_set("Europe/Berlin");

spl_autoload_register(function ($clase){
    $ruta=RUTABASE."/scripts/clases/curso2026/";
    $fichero=$ruta."$clase.php";
    
    if (file_exists($fichero))
        {
            require_once($fichero);
        }
      else
        {
            throw new Exception("La clase $clase no se ha encontrado.");
        }
});

// Colores: clave => valor CSS
const COLORESFONDO = [
    "blanco"   => "white",
    "rojo"     => "red",
    "verde"    => "green",
    "amarillo" => "yellow",
    "gris"     => "lightgray",
];
const COLORESTEXTO = [
    "negro"  => "black",
    "azul"   => "blue",
    "blanco" => "white",
    "rojo"   => "red",
];

include(RUTABASE."/aplicacion/plantilla/plantilla.php");
include(RUTABASE."/scripts/libreria/validacion.php");
session_start();
require_once(RUTABASE . "/aplicacion/config/acceso_bd.php");
$acl    = new ACLBD($servidor, $usuario, $contrasena, $baseDatos);
if ($acl->hayConexion()) {
    $acl->crearRolesIniciales();
}
$acceso = new Acceso();
//creo todos los objetos que necesita mi aplicación
