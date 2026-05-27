<?php

include("../php/conexion.php");

$id = $_GET['id'];

$sql = "DELETE FROM personas WHERE id='$id'";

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

    header("Location: lista_personas.php");

}else{

    echo "Error al eliminar";

}

?>