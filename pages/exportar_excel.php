<?php

include("../php/conexion.php");

header("Content-Type: application/xls");
header("Content-Disposition: attachment; filename=personas.xls");

?>

<table border="1">

<tr>

    <th>Nombre</th>
    <th>Celular</th>
    <th>Dirección</th>
    <th>Zona</th>
    <th>Campaña</th>
    <th>Evangelista</th>

</tr>

<?php

$sql = "SELECT * FROM personas ORDER BY id DESC";
$resultado = $conn->query($sql);

while($fila = $resultado->fetch_assoc()){

?>

<tr>

    <td><?php echo $fila['nombre']; ?></td>
    <td><?php echo $fila['celular']; ?></td>
    <td><?php echo $fila['direccion']; ?></td>
    <td><?php echo $fila['zona']; ?></td>
    <td><?php echo $fila['campana']; ?></td>
    <td><?php echo $fila['evangelista']; ?></td>

</tr>

<?php } ?>

</table>