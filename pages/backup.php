<?php

$servidor = "localhost";
$usuario = "root";
$password = "";
$basedatos = "tiempo_cambio";

$fecha = date("Y-m-d_H-i-s");

$nombreArchivo = "../backup/respaldo_" . $fecha . ".sql";

$comando = "C:/xampp/mysql/bin/mysqldump --user=$usuario $basedatos > $nombreArchivo";

system($comando);

header("Location: ../backup/" . basename($nombreArchivo));

?>