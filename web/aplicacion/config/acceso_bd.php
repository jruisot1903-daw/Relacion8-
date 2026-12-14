<?php
// Estas variables se proporcionan al contenedor PHP mediante env_file (.env).
$servidor = getenv('MYSQL_HOST') ?: 'bd';
$usuario = getenv('MYSQL_USER') ?: '';
$contrasena = getenv('MYSQL_PASSWORD') ?: '';
$baseDatos = getenv('MYSQL_DATABASE') ?: 'practica9';
