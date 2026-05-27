  
  <?php

session_start();

if(isset($_POST['ingresar'])){

    $_SESSION['usuario'] = $_POST['usuario'];

    $_SESSION['rol'] = "admin";

    header("Location: dashboard.php");

    exit();

}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro Evangelista</title>

    <style>

       body{

    margin:0;

    min-height:100vh;

    display:flex;

    justify-content:center;

    align-items:center;

    font-family:'Poppins',sans-serif;

    background:
    linear-gradient(
    135deg,
    #020617,
    #0f172a,
    #111827,
    #1e293b
    );

    overflow:hidden;
}

body::before{

    content:'';

    position:absolute;

    width:450px;
    height:450px;

    background:#2563eb;

    border-radius:50%;

    filter:blur(150px);

    top:-150px;
    left:-100px;

    opacity:0.35;
}

body::after{

    content:'';

    position:absolute;

    width:400px;
    height:400px;

    background:#9333ea;

    border-radius:50%;

    filter:blur(150px);

    bottom:-150px;
    right:-100px;

    opacity:0.3;
}

.login-box{

    width:380px;

    padding:40px;

    border-radius:30px;

    background:
    rgba(255,255,255,0.08);

    backdrop-filter:blur(18px);

    border:
    1px solid rgba(255,255,255,0.1);

    box-shadow:
    0px 10px 40px rgba(0,0,0,0.35);

    text-align:center;

    color:white;

    animation:aparecer 0.8s ease;
}

.login-box h1{

    margin-bottom:30px;

    font-size:40px;
}

input{

    width:100%;

    padding:15px;

    margin-bottom:20px;

    border:none;

    border-radius:15px;

    background:
    rgba(255,255,255,0.08);

    color:white;

    outline:none;

    font-size:16px;
}

input::placeholder{

    color:rgba(255,255,255,0.6);
}

button{

    width:100%;

    padding:15px;

    border:none;

    border-radius:15px;

    background:
    linear-gradient(
    135deg,
    #2563eb,
    #9333ea
    );

    color:white;

    font-size:17px;

    font-weight:600;

    cursor:pointer;

    transition:0.3s;
}

button:hover{

    transform:
    translateY(-4px);

    box-shadow:
    0px 10px 25px rgba(37,99,235,0.4);
}

@keyframes aparecer{

    from{

        opacity:0;

        transform:
        translateY(30px);
    }

    to{

        opacity:1;

        transform:
        translateY(0px);
    }
}

@media(max-width:768px){

    .login-box{

        width:90%;

        padding:30px;
    }

    .login-box h1{

        font-size:32px;
    }
}

    </style>

</head>
<body>

<div class="login-box">

    <h1>Tiempo de Cambio</h1>

    <form method="POST">

        <input
        type="text"
        name="usuario"
        placeholder="Usuario"
        required>

        <input
        type="password"
        name="password"
        placeholder="Contraseña"
        required>
        
        <button type="submit" name="ingresar">
            Ingresar
        </button>

    </form>

</div>

</body>
</html>