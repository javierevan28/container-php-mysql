<?php

echo "<h1>PHP funcionando correctamente</h1>";

$conexion = new mysqli(
    "mysql",
    "usuario",
    "password",
    "mi_proyecto"
);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

echo "<p>Conexión a MySQL correcta.</p>";