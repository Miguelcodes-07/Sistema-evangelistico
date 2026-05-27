<?php

include("../php/conexion.php");

$id = $_GET['id'];

$sql = "SELECT * FROM personas WHERE id='$id'";
$resultado = $conn->query($sql);

$fila = $resultado->fetch_assoc();

if(isset($_POST['actualizar'])){

    $nombre = $_POST['nombre'];
    $celular = $_POST['celular'];
    $direccion = $_POST['direccion'];
    $zona = $_POST['zona'];
    $campana = $_POST['campana'];

    $update = "UPDATE personas SET

    nombre='$nombre',
    celular='$celular',
    direccion='$direccion',
    zona='$zona',
    campana='$campana'

    WHERE id='$id'
    ";

    if($conn->query($update) === TRUE){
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

        header("Location: lista_personas.php");

    }

}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Editar Persona</title>

<style>

body{
    font-family:Arial;
    background:#0f172a;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
}

.contenedor{
    background:white;
    padding:30px;
    border-radius:15px;
    width:400px;
}

input{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:8px;
}

button{
    width:100%;
    padding:12px;
    border:none;
    background:#2563eb;
    color:white;
    border-radius:8px;
    cursor:pointer;
}

</style>

</head>

<body>

<div class="contenedor">

<h2>Editar Persona</h2>

<form method="POST">

<input type="text" name="nombre" value="<?php echo $fila['nombre']; ?>">

<input type="text" name="celular" value="<?php echo $fila['celular']; ?>">

<input type="text" name="direccion" value="<?php echo $fila['direccion']; ?>">

<input type="text" name="zona" value="<?php echo $fila['zona']; ?>">

<input type="text" name="campana" value="<?php echo isset($fila['campana']) ? $fila['campana'] : ''; ?>">
<button type="submit" name="actualizar">
Actualizar Persona
</button>

</form>

</div>

</body>
</html>