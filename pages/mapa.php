<?php

session_start();

include("../php/conexion.php");

$sql = "SELECT * FROM personas
WHERE latitud IS NOT NULL
AND longitud IS NOT NULL";

$resultado = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Mapa</title>

<link
rel="stylesheet"

href="https://unpkg.com/leaflet/dist/leaflet.css"/>

<style>

body{

    margin:0;

    font-family:Poppins;

    background:#0f172a;

    color:white;
}

h1{

    text-align:center;

    padding:20px;
}

#map{

    height:90vh;

    width:100%;
}

</style>

</head>

<body>

<h1>
🗺️ Mapa de Personas
</h1>

<div id="map"></div>

<script
src="https://unpkg.com/leaflet/dist/leaflet.js">
</script>

<script>

var map = L.map('map')
.setView([-17.7833,-63.1821],12);

L.tileLayer(

'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',

{
    attribution:'OpenStreetMap'
}

).addTo(map);

<?php

while($fila = $resultado->fetch_assoc()){

?>

L.marker([
<?php echo $fila['latitud']; ?>,
<?php echo $fila['longitud']; ?>
])

.addTo(map)

.bindPopup(`

<b>
<?php echo $fila['nombre']; ?>
</b>

<br>

📍 <?php echo $fila['zona']; ?>

<br>

📞 <?php echo $fila['celular']; ?>

`);

<?php

}

?>

</script>

</body>
</html>