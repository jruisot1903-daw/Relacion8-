<?php

function paginaError($mensaje)
{
    header("HTTP/1.0 404 $mensaje");
    inicioCabecera("PRACTICA");
    finCabecera();
    inicioCuerpo("ERROR");
    echo "<br />\n";
    echo $mensaje;
    echo "<br />\n";
    echo "<br />\n";
    echo "<br />\n";
    echo "<a href='/index.php'>Ir a la pagina principal</a>\n";

    finCuerpo();
}

function inicioCabecera($titulo)
{
?>
    <!DOCTYPE html>
    <html lang="es">

    <head>
        <meta charset="utf-8">

        <!-- Always force latest IE rendering engine (even in intranet) & Chrome Frame
        Remove this if you use the .htaccess -->
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">

        <title><?php echo $titulo ?></title>
        <meta name="description" content="">
        <meta name="author" content="Administrador">

        <meta name="viewport" content="width=device-width initial-scale=1.0">

        <!-- Replace favicon.ico & apple-touch-icon.png in the root of your domain and delete these references -->
        <link rel="shortcut icon" href="../../imagenes/ImagenRetorno.png">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        <link rel="stylesheet" type="text/css" href="/estilos/base.css">
    <?php
}

function finCabecera()
{
    ?>
    </head>
<?php
}


function inicioCuerpo(string $cabecera, array $barraUbi = [])
{
    global $acceso;


?>

    <body>
        <div id="documento">

            <header>
                <a href="../../index.php">
                    <img src="../../imagenes/ImagenRetorno.png" id="mp" alt="">
                </a>
                <h1 id="titulo"><?php echo $cabecera; ?></h1>
                
            </header>

            <div id="barraLogin">
    <?php if ($acceso->hayUsuario()) { ?>
        Usuario: <strong><?= htmlspecialchars($acceso->getNombre()) ?></strong>
        | <a href="/aplicacion/acceso/loggout.php">Cerrar sesión</a>
    <?php } else { ?>
        <a href="/aplicacion/acceso/login.php">Iniciar sesión</a>
    <?php } ?>
</div>
<div id="barraMenu">
    <ul>
        <li><a href="/index.php">Inicio</a></li>
        <?php if ($acceso->hayUsuario()) { ?>
            <li><a href="/aplicacion/texto/verTexto.php">Textos</a></li>
            <li><a href="/aplicacion/personalizar/index.php">Personalizar</a></li>
            <?php if ($acceso->puedePermiso(2)) { ?><li><a href="/aplicacion/usuarios/index.php">Usuarios</a></li><?php } ?>
            <?php if ($acceso->puedePermiso(1)) { ?>
                <li><a href="/aplicacion/personalizar/personalizar.php">Cambiar colores</a></li>
            <?php } ?>
        <?php } ?>
    </ul>
    <br><br>
</div>
                <br><br>

            </div>
            <div id="barraUbicacion"><?php
    if ($barraUbi) {
        foreach ($barraUbi as $elemento) {
            if (isset($elemento["TEXTO"])) {
                if (!empty($elemento["LINK"])) {
                    echo " <a href=\"{$elemento["LINK"]}\">{$elemento["TEXTO"]}</a>";
                } else {
                    echo " " . $elemento["TEXTO"];
                }
                echo " >> ";
            }
        }
    }
?></div>
            <div>
            <?php
        }

        function barraUbicacion($barraUbi) {}

        function finCuerpo()
        {
            ?>
                <br />
                <br />
            </div>
            <footer>
                <hr width="90%" />
                <div>
                    &copy; Copyright by Javier Ruiz
                </div>
            </footer>
        </div>
    </body>

    </html>
<?php
        }
