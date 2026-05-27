<?php

session_start();
include("../php/conexion.php");

  session_destroy();

header("Location: registro.php");

?>