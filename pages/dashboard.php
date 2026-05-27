
<?php

session_start();

include("../php/conexion.php");
$totalPersonas = $conn->query("SELECT * FROM personas")->num_rows;

$totalCampanas = $conn->query("SELECT DISTINCT campana FROM personas")->num_rows;

$totalZonas = $conn->query("SELECT DISTINCT zona FROM personas")->num_rows;

$totalEvangelistas = $conn->query("SELECT DISTINCT evangelista FROM personas")->num_rows;

if(!isset($_SESSION['usuario'])){
    header("Location: registro.php");
    exit();
}
if(!isset($_SESSION['rol'])){
    $_SESSION['rol'] = 'usuario';
}

$sqlPersonas = "SELECT COUNT(*) as total FROM personas";
$resultadoPersonas = $conn->query($sqlPersonas);
$totalPersonas = $resultadoPersonas->fetch_assoc()['total'];

$sqlUsuarios = "SELECT COUNT(*) as total FROM usuarios";
$resultadoUsuarios = $conn->query($sqlUsuarios);
$totalUsuarios = $resultadoUsuarios->fetch_assoc()['total'];

$sqlUltima = "SELECT nombre FROM personas ORDER BY id DESC LIMIT 1";
$resultadoUltima = $conn->query($sqlUltima);

if($resultadoUltima->num_rows > 0){
    $ultimaPersona = $resultadoUltima->fetch_assoc()['nombre'];
}else{
    $ultimaPersona = "Sin registros";
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta
http-equiv="Cache-Control"
content="max-age=3600">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link
rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
/>
    <link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard</title>
    <link rel="manifest" href="../manifest.json">
    <meta name="theme-color" content="#2563eb">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <button id="toggleTema">

🌙

</button>

    <style>

       
        .navbar{
    background:#111827;
    padding:15px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    border-radius:15px;
    margin:20px;
    flex-wrap:wrap;
}

.logo{
    font-size:38px;

    font-weight:700;

    background:
    linear-gradient(
    135deg,
    #60a5fa,
    #2563eb,
    #9333ea
    );

    -webkit-background-clip:text;

    -webkit-text-fill-color:transparent;
}

.menu{
    display:flex;
    gap:15px;
    flex-wrap:wrap;
}

.menu a{

    text-decoration:none;

    color:white;

    background:
    rgba(255,255,255,0.08);

    padding:12px 20px;

    border-radius:15px;

    transition:0.3s;

    border:1px solid rgba(255,255,255,0.1);

    backdrop-filter:blur(10px);

    font-weight:600;
    -webkit-tap-highlight-color:transparent;
}

.menu a:hover{

    transform:
    translateY(-4px);

    background:#2563eb;

    box-shadow:
    0px 10px 25px rgba(37,99,235,0.5);
}

@media(max-width:768px){

    .navbar{

    background:rgba(255,255,255,0.08);

    backdrop-filter:blur(18px);

    border:1px solid rgba(255,255,255,0.1);

    padding:18px 35px;

    margin:20px;

    border-radius:25px;

    display:flex;

    justify-content:space-between;

    align-items:center;

    box-shadow:
    0px 10px 40px rgba(0,0,0,0.35);
    animation:aparecer 0.7s ease;
}
    .menu{
        justify-content:center;
    }

}
        .estadisticas{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
    margin:20px;
}

.card{

    background:
    rgba(255,255,255,0.08);

    backdrop-filter:blur(18px);

    border:
    1px solid rgba(255,255,255,0.1);

    border-radius:28px;

    padding:35px;

    text-align:center;

    transition:0.4s;

    box-shadow:
    0px 10px 35px rgba(0,0,0,0.25);

    overflow:hidden;

    position:relative;
    min-height:220px;
    animation:aparecer 0.8s ease;
}

.card:hover{

    transform:
    translateY(-10px)
    scale(1.03);

    box-shadow:
    0px 20px 50px rgba(0,0,0,0.45);
}

.card::before{

    content:'';

    position:absolute;

    width:200px;
    height:200px;

    background:
    rgba(255,255,255,0.08);

    border-radius:50%;

    top:-80px;
    right:-80px;
}

.card h2{
    font-size:55px;
    margin:10px 0;
    font-weight:700;
}

.card p{
    font-size:20px;
    opacity:0.9;
    font-weight:500;
}

@media(max-width:768px){

    .estadisticas{
        grid-template-columns:1fr;
    }

}
        @media (max-width: 768px){

    .card{
        margin-bottom:15px;
    }

    table{
        font-size:12px;
    }

    .btn{
        width:100%;
        margin-bottom:5px;
    }

    img{
        max-width:100%;
        height:auto;
    }
    h1{
    font-size:65px;
    font-weight:700;
    margin:40px 30px;
    color:white;
    text-shadow:0px 5px 15px rgba(255,255,255,0.25);
}
}

       body{
    font-family:'Poppins', sans-serif;

    background:
    linear-gradient(
    135deg,
    #020617,
    #0f172a,
    #111827,
    #1e293b
    );

    min-height:100vh;

    margin:0;
    padding:0;

    overflow-x:hidden;

    color:white;
    overflow-x:hidden;
}


        .sidebar{
            background:#111827;
            min-height:100vh;
        }

        .logo{
            font-weight:700;
            font-size:28px;
        }

        .card-custom{
            border:none;
            border-radius:20px;
            overflow:hidden;
            transition:0.3s;
        }

        .card-custom:hover{
            transform:translateY(-5px);
        }

        .btn-custom{
            border-radius:12px;
            padding:12px;
            font-weight:500;
        }
        .icono{
    font-size:50px;
    margin-bottom:20px;

    background:linear-gradient(135deg,#60a5fa,#2563eb);

    -webkit-background-clip:text;

    -webkit-text-fill-color:transparent;

    text-shadow:0px 5px 20px rgba(37,99,235,0.4);
}
.cards{
    display:grid;

    grid-template-columns:
    repeat(auto-fit,minmax(280px,1fr));

    gap:30px;

    padding:30px;
}
    body::before{
    content:'';

    position:fixed;

    width:500px;
    height:500px;

    background:#2563eb;

    border-radius:50%;

    filter:blur(150px);

    top:-200px;
    left:-150px;

    opacity:0.3;

    z-index:-1;
}

body::after{
    content:'';

    position:fixed;

    width:400px;
    height:400px;

    background:#9333ea;

    border-radius:50%;

    filter:blur(150px);

    bottom:-150px;
    right:-100px;

    opacity:0.25;

    z-index:-1;
}

@media(max-width:768px){

    .menu-toggle{

    display:block;
}

.menu{

    display:none;

    width:100%;

    flex-direction:column;

    margin-top:15px;
}

.menu.active{

    display:flex;
}

    .navbar{

        flex-direction:column;

        gap:20px;

        padding:20px;
    }

    .logo{

        font-size:28px;

        text-align:center;
    }

    .menu{

        width:100%;

        display:grid;

        grid-template-columns:
        repeat(2,1fr);

        gap:12px;
    }

    .menu a{

        text-align:center;

        padding:14px;
    }

    .cards{

        grid-template-columns:1fr;

        padding:20px;
    }

    .card{

        padding:28px;
    }

    .card h2{

        font-size:45px;
    }

    .card p{

        font-size:18px;
    }

    h1{

        font-size:42px;

        text-align:center;

        margin:30px 15px;
    }
    .menu-toggle{

    display:none;

    font-size:35px;

    cursor:pointer;

    color:white;
}

.grafico-container{

    background:
    rgba(255,255,255,0.08);

    backdrop-filter:blur(18px);

    border:
    1px solid rgba(255,255,255,0.1);

    border-radius:30px;

    padding:30px;

    margin:30px;

    box-shadow:
    0px 10px 40px rgba(0,0,0,0.3);
    animation:aparecer 1s ease;
transition:0.3s;
}
.grafico-container:hover{

    transform:
    translateY(-6px);

    box-shadow:
    0px 20px 50px rgba(0,0,0,0.4);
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
*{
    transition:0.2s;
}

  #loader{

    position:fixed;

    width:100%;
    height:100vh;

    background:
    linear-gradient(
    135deg,
    #020617,
    #0f172a,
    #111827
    );

    display:flex;

    justify-content:center;

    align-items:center;

    z-index:99999;

    top:0;
    left:0;

    transition:0.5s;
}

.loader-content{

    text-align:center;

    color:white;
}

.loader-logo{

    font-size:90px;

    margin-bottom:20px;

    animation:
    flotar 2s infinite ease-in-out;
}

.spinner{

    width:70px;
    height:70px;

    border:
    6px solid rgba(255,255,255,0.15);

    border-top:
    6px solid #2563eb;

    border-radius:50%;

    margin:auto;

    margin-top:25px;

    animation:
    girar 1s linear infinite;
}

@keyframes girar{

    100%{
        transform:rotate(360deg);
    }
}

@keyframes flotar{

    0%{
        transform:translateY(0px);
    }

    50%{
        transform:translateY(-12px);
    }

    100%{
        transform:translateY(0px);
    }
}
table{

    overflow-x:auto;

    display:block;
}
#toggleTema{

    position:fixed;

    top:20px;

    right:20px;

    width:55px;

    height:55px;

    border:none;

    border-radius:50%;

    background:
    linear-gradient(
    135deg,
    #2563eb,
    #9333ea
    );

    color:white;

    font-size:22px;

    cursor:pointer;

    z-index:9999;

    box-shadow:
    0px 5px 20px rgba(0,0,0,0.3);
}
.light-mode{

    background:#f1f5f9 !important;

    color:#0f172a !important;
}

.light-mode .card{

    background:white !important;

    color:#0f172a !important;
}

.light-mode table{

    background:white !important;

    color:#0f172a !important;
}

.light-mode td{

    color:#0f172a !important;
}

.light-mode th{

    background:#2563eb !important;
}

}

    </style>

</head>

<body class="text-white">
    <div id="loader">

    <div class="loader-content">

        <div class="loader-logo">
            ⛪
        </div>

        <h1>Tiempo de Cambio</h1>

        <div class="spinner"></div>

    </div>

</div>
    <div class="navbar">
        <div class="menu-toggle" onclick="toggleMenu()">

☰

</div>

    <div class="logo">
        Tiempo de Cambio
    </div>

    <div class="menu">

        <a href="dashboard.php">Inicio</a>

        <a href="personas.php">
            Registrar
        </a>

        <a href="lista_personas.php">
            Personas
        </a>

        <a href="exportar_excel.php">
            Excel
        </a>
        <a href="mapa.php">
            🗺️ Mapa
         </a>

    </div>

</div>
    <div class="estadisticas">

    <div class="cards">

    <div class="card">

       <i class="fa-solid fa-users icono"></i>

          <h2><?php echo $totalPersonas; ?></h2>

          <p>Personas Registradas</p>

    </div>
    
    <div class="card">

<i class="fa-solid fa-bullhorn icono"></i>

<h2><?php echo $totalCampanas; ?></h2>

<p>Campañas</p>

</div>
      

    <div class="card">

<i class="fa-solid fa-location-dot icono"></i>

<h2><?php echo $totalZonas; ?></h2>

<p>Zonas Visitadas</p>

</div>
    
<div class="card">

<i class="fa-solid fa-user-group icono"></i>

<h2><?php echo $totalEvangelistas; ?></h2>

<p>Evangelistas</p>

</div>
<div class="grafico-container">

    <canvas id="miGrafico"></canvas>

</div>
</div>

</div>
   
<script>

function toggleMenu(){

    document.querySelector(".menu")
    .classList.toggle("active");

}

</script>
<script>

const ctx = document
.getElementById('miGrafico');

new Chart(ctx, {

    type:'bar',

    data:{

        labels:[
            'Personas',
            'Campañas',
            'Zonas',
            'Evangelistas'
        ],

        datasets:[{

            label:'Estadísticas',

            data:[
                <?php echo $totalPersonas; ?>,
                <?php echo $totalCampanas; ?>,
                <?php echo $totalZonas; ?>,
                <?php echo $totalEvangelistas; ?>
            ],

            borderWidth:1,

            borderRadius:15,

            backgroundColor:[
                '#2563eb',
                '#9333ea',
                '#16a34a',
                '#f59e0b'
            ]

        }]
    },

    options:{

        responsive:true,

        plugins:{

            legend:{
                labels:{
                    color:'white'
                }
            }
        },

        scales:{

            y:{
                ticks:{
                    color:'white'
                },

                grid:{
                    color:'rgba(255,255,255,0.1)'
                }
            },

            x:{
                ticks:{
                    color:'white'
                },

                grid:{
                    color:'rgba(255,255,255,0.05)'
                }
            }

        }

    }

});

</script>

<script>

if('serviceWorker' in navigator){

    navigator.serviceWorker.register(
    '../service-worker.js'
    );

}

</script>

<script>

window.addEventListener('load', () => {

    setTimeout(() => {

        document.getElementById('loader')
        .style.opacity='0';

        setTimeout(() => {

            document.getElementById('loader')
            .style.display='none';

        },500);

    },1500);

});

</script>

<script>

const botonTema =
document.getElementById(
'toggleTema'
);

botonTema.onclick = () => {

    document.body.classList.toggle(
    'light-mode'
    );

    if(
        document.body.classList.contains(
        'light-mode'
        )
    ){

        localStorage.setItem(
        'tema',
        'claro'
        );

        botonTema.innerHTML='☀️';

    }else{

        localStorage.setItem(
        'tema',
        'oscuro'
        );

        botonTema.innerHTML='🌙';
    }

};

if(localStorage.getItem('tema')
=== 'claro'){

    document.body.classList.add(
    'light-mode'
    );

    botonTema.innerHTML='☀️';
}

</script>


</body>
</html>