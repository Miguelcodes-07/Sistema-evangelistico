<?php

session_start();
include("../php/conexion.php");

if(!isset($_SESSION['usuario'])){
    header("Location: registro.php");
    exit();
}

if(isset($_POST['guardar'])){

    $nombre = $_POST['nombre'];
    $celular = $_POST['celular'];
    $direccion = $_POST['direccion'];
    $zona = $_POST['zona'];
    $campana = $_POST['campana'];
    $observaciones = $_POST['observaciones'];
    $latitud = $_POST['latitud'];
    $longitud = $_POST['longitud'];

    $evangelista = $_SESSION['usuario'];

    // VALIDACIÓN
    if(empty($nombre) || empty($celular)){
        die("Faltan datos obligatorios");
    }

    // FOTO SEGURA
    $foto = "";

    if(!empty($_FILES['foto']['name'])){

        $foto = time() . "_" . $_FILES['foto']['name'];
        $rutaTemporal = $_FILES['foto']['tmp_name'];

        move_uploaded_file($rutaTemporal, "../uploads/" . $foto);
    }

    // INSERT EN BASE DE DATOS
    $sql = "INSERT INTO personas(
        nombre,
        celular,
        direccion,
        zona,
        campana,
        observaciones,
        evangelista,
        foto,
        latitud,
        longitud
    ) VALUES(
        '$nombre',
        '$celular',
        '$direccion',
        '$zona',
        '$campana',
        '$observaciones',
        '$evangelista',
        '$foto',
        '$latitud',
        '$longitud'
    )";

    if($conn->query($sql) === TRUE){
        

        echo "

<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>

<script>

Swal.fire({

    icon:'success',

    title:'Persona Registrada',

    text:'Los datos fueron guardados correctamente',

    background:'#0f172a',

    color:'white',

    confirmButtonColor:'#2563eb',

    confirmButtonText:'Continuar',

    timer:2500,

    timerProgressBar:true

}).then(() => {

    window.location='lista_personas.php';

});

</script>

";

    }else{

        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'No se pudo guardar',
                confirmButtonColor: '#dc2626'
            });
        </script>
        ";
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registrar Persona</title>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>

body{
    font-family:Arial;
    background:#0f172a;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
    padding:20px;
}

.contenedor{
    background:white;
    padding:30px;
    border-radius:15px;
    width:400px;
}

h2{
    text-align:center;
    margin-bottom:20px;
}

input, textarea{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:8px;
}

textarea{
    height:100px;
}

button{
    width:100%;
    padding:12px;
    border:none;
    background:#2563eb;
    color:white;
    border-radius:8px;
    font-size:16px;
    cursor:pointer;
}

@media(max-width:768px){
    .contenedor{
        width:100%;
    }
}

</style>

</head>

<body>

<div class="contenedor">

    <h2>Registrar Persona</h2>

    <form method="POST" enctype="multipart/form-data">

        <input type="text" name="nombre" placeholder="Nombre persona" required>

        <input type="text" name="celular" placeholder="Celular">

        <input type="text" name="direccion" placeholder="Dirección">

        <input type="text" name="zona" placeholder="Zona o barrio">

        <input type="text" name="campana" placeholder="Nombre de la campaña">

        <textarea name="observaciones" placeholder="Observaciones"></textarea>

        <input type="file" name="foto" accept="image/*" capture="environment" required>

        <input type="hidden" name="latitud" id="latitud">
        <input type="hidden" name="longitud" id="longitud">

        <button type="submit" name="guardar">Guardar Persona</button>

    </form>

</div>

<script>

// GPS automático
navigator.geolocation.getCurrentPosition(function(pos){

    document.getElementById("latitud").value = pos.coords.latitude;
    document.getElementById("longitud").value = pos.coords.longitude;

});

</script>

</body>
</html>