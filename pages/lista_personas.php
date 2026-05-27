<?php
session_start();
include("../php/conexion.php");

if(!isset($_SESSION['usuario'])){
    header("Location: registro.php");
    exit();
}

$busqueda = "";

if(isset($_GET['buscar'])){
    $busqueda = $_GET['buscar'];

    $sql = "SELECT * FROM personas 
    WHERE nombre LIKE '%$busqueda%'
    OR zona LIKE '%$busqueda%'
    OR campana LIKE '%$busqueda%'
    OR celular LIKE '%$busqueda%'
    ORDER BY id DESC";

}else{

    $sql = "SELECT * FROM personas ORDER BY id DESC";
}
$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lista de Personas</title>

<style>

body{
    font-family:Arial;
    background:#0f172a;
    padding:20px;
    color:white;
}

h2{
    text-align:center;
    margin-bottom:20px;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
    color:black;
    border-radius:10px;
    overflow:hidden;
}

th, td{
    padding:10px;
    border-bottom:1px solid #ddd;
    text-align:center;
    font-size:14px;
}

th{
    background:#2563eb;
    color:white;
}

img{
    border-radius:10px;
}

.badge{
    background:#2563eb;
    color:white;
    padding:5px 10px;
    border-radius:20px;
    font-size:12px;
}

@media(max-width:768px){

    table{
        font-size:12px;
    }

    th, td{
        padding:6px;
    }

    img{
        width:60px;
        height:60px;
    }
}
table{

    width:100%;

    border-collapse:collapse;

    margin-top:30px;

    background:
    rgba(255,255,255,0.06);

    backdrop-filter:blur(14px);

    border-radius:25px;

    overflow:hidden;

    box-shadow:
    0px 10px 35px rgba(0,0,0,0.3);
}

th{

    background:
    rgba(37,99,235,0.85);

    color:white;

    padding:18px;

    font-size:17px;

    text-align:center;
}

td{

    padding:16px;

    text-align:center;

    border-bottom:
    1px solid rgba(255,255,255,0.08);

    color:white;
}

tr:hover{

    background:
    rgba(255,255,255,0.08);
}

img{

    border-radius:15px;

    object-fit:cover;

    box-shadow:
    0px 5px 15px rgba(0,0,0,0.25);
}
.btn{

    padding:10px 15px;

    border:none;

    border-radius:12px;

    color:white;

    text-decoration:none;

    font-weight:600;

    transition:0.3s;

    display:inline-block;
}

.btn:hover{

    transform:
    scale(1.05);
}

.btn-editar{

    background:#2563eb;
}

.btn-eliminar{

    background:#dc2626;
}

.btn-mapa{

    background:#16a34a;
}
@media(max-width:768px){

    table{

        font-size:14px;
    }

    th, td{

        padding:10px;
    }

    .btn{

        padding:8px 10px;

        font-size:13px;
    }

    img{

        width:70px !important;
    }
}

</style>

</head>

<body>

<h2>Lista de Personas Registradas</h2>
<div style="text-align:center; margin-bottom:20px;">

<a href="exportar_excel.php">

<button style="
    padding:12px 20px;
    background:#16a34a;
    color:white;
    border:none;
    border-radius:10px;
    cursor:pointer;
">
    Exportar a Excel
</button>

</a>

</div>

<form method="GET" style="margin-bottom:20px; text-align:center;">

    <input 
        type="text" 
        name="buscar" 
        placeholder="Buscar nombre, zona, campaña..." 
        style="
            padding:12px;
            width:300px;
            border:none;
            border-radius:10px;
        "
    >

    <button 
        type="submit"
        style="
            padding:12px 20px;
            border:none;
            background:#2563eb;
            color:white;
            border-radius:10px;
            cursor:pointer;
        "
    >
        Buscar
    </button>

</form>

<table>

<tr>
    <th>Nombre</th>
    <th>Celular</th>
    <th>Zona</th>
    <th>Campaña</th>
    <th>Foto</th>
    <th>Ubicación</th>
    <th>Acciones</th>
</tr>

<?php while($fila = $resultado->fetch_assoc()){ ?>

<tr>

    <td><?php echo $fila['nombre']; ?></td>

    <td><?php echo $fila['celular']; ?></td>

    <td><?php echo $fila['zona']; ?></td>

    <td>
    <span class="badge">
        <?php echo !empty($fila['campana']) ? $fila['campana'] : 'Sin campaña'; ?>
    </span>
</td>

    <!-- FOTO -->
    <td>
        <?php if(!empty($fila['foto'])){ ?>
            <img src="../uploads/<?php echo $fila['foto']; ?>" width="90" height="90" loading="lazy">
        <?php }else{ ?>
            Sin foto
        <?php } ?>
    </td>

    <!-- MAPA -->
    <td>

        <?php if(!empty($fila['latitud']) && !empty($fila['longitud'])){ ?>

        <iframe
            width="150"
            height="120"
            frameborder="0"
            style="border-radius:10px;"
            src="https://www.google.com/maps?q=<?php echo $fila['latitud']; ?>,<?php echo $fila['longitud']; ?>&output=embed">
        </iframe>

        <?php }else{ ?>
            Sin ubicación
        <?php } ?>

    </td>
    <td>

<a class="btn btn-editar"
href="editar_persona.php?id=<?php echo $fila['id']; ?>">

Editar

</a>

<br>

<a

class="btn btn-eliminar"

onclick="confirmarEliminar(event,this)"

href="eliminar_persona.php?id=<?php echo $fila['id']; ?>">

Eliminar

</a>

<br>
<a class="btn btn-mapa"
target="_blank"

href="https://www.google.com/maps?q=<?php echo $fila['latitud']; ?>,<?php echo $fila['longitud']; ?>">

Mapa

</a>

</td>

</tr>

<?php } ?>

</table>

<script>

function confirmarEliminar(e,elemento){

    e.preventDefault();

    Swal.fire({

        title:'¿Eliminar?',

        text:'No podrás recuperar este registro',

        icon:'warning',

        showCancelButton:true,

        confirmButtonColor:'#dc2626',

        cancelButtonColor:'#2563eb',

        confirmButtonText:'Sí, eliminar',

        background:'#0f172a',

        color:'white'

    }).then((result)=>{

        if(result.isConfirmed){

            window.location =
            elemento.href;
        }

    });

}

</script>

</body>
</html>