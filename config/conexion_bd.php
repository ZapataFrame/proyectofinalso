<?php
require_once("./constantes.php");
$conexion = new mysqli("localhost", "$USERNAME_DB", "$PASS_DB", "$NAME_DB");
$conexion->set_charset("utf8");
?>