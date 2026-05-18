<?php

$mensaje = "";
$imagen = "";
$info = "";

if(isset($_POST['pieza'])){

    $pieza = $_POST['pieza'];

    $mensaje = "Instalaste correctamente: " . $pieza;

    if($pieza == "Fuente"){
        $imagen = "https://images.unsplash.com/photo-1587202372775-e229f172b9d7";
        $info = "La fuente de poder suministra energía a todos los componentes de la computadora.";
    }

    elseif($pieza == "Placa Base"){
        $imagen = "https://images.unsplash.com/photo-1518770660439-4636190af475";
        $info = "La placa base conecta todos los componentes del computador para que funcionen juntos.";
    }

    elseif($pieza == "RAM"){
        $imagen = "https://images.unsplash.com/photo-1562976540-1502c2145186";
        $info = "La memoria RAM almacena datos temporales para que la computadora trabaje más rápido.";
    }

    elseif($pieza == "CPU"){
        $imagen = "https://images.unsplash.com/photo-1591799265444-d66432b91588";
        $info = "El CPU es el cerebro de la computadora y procesa toda la información.";
    }

    elseif($pieza == "Disco Duro"){
        $imagen = "https://images.unsplash.com/photo-1531492746076-161ca9bcad58";
        $info = "El disco duro almacena archivos, programas y el sistema operativo.";
    }

    elseif($pieza == "Cable SATA"){
        $imagen = "https://images.unsplash.com/photo-1580894908361-967195033215";
        $info = "El cable SATA conecta el disco duro o SSD con la placa base.";
    }

    elseif($pieza == "Monitor"){
        $imagen = "https://images.unsplash.com/photo-1527443224154-c4a3942d3acf";
        $info = "El monitor muestra toda la información visual de la computadora.";
    }

    elseif($pieza == "Tornillos"){
        $imagen = "https://images.unsplash.com/photo-1504148455328-c376907d081c";
        $info = "Los tornillos sirven para sujetar y asegurar las piezas dentro del gabinete.";
    }

}
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Simulador Ensamblador de PC</title>

<link rel="stylesheet" href="style.css">

<style>

body{
    font-family: Arial;
    background: #111;
    color: white;
    margin: 0;
}

header{
    background: #000;
    padding: 20px;
    text-align: center;
}

.contenedor{
    display: flex;
}

.menu{
    width: 30%;
    background: #1e1e1e;
    padding: 20px;
}

.menu h2{
    text-align: center;
}

.menu button{
    width: 100%;
    padding: 15px;
    margin-top: 10px;
    background: #0d6efd;
    color: white;
    border: none;
    cursor: pointer;
    font-size: 16px;
}

.menu button:hover{
    background: #084298;
}

.simulador{
    width: 70%;
    padding: 20px;
    text-align: center;
}

.pc{
    margin-top: 20px;
}

.componente{
    width: 400px;
    height: 250px;
    object-fit: cover;
    border-radius: 10px;
    border: 3px solid white;
}

.mensaje{
    margin-top: 20px;
    background: green;
    padding: 15px;
    font-size: 20px;
    border-radius: 10px;
}

.info{
    margin-top: 20px;
    background: #222;
    padding: 15px;
    border-radius: 10px;
    font-size: 18px;
}

</style>

</head>

<body>

<header>

    <h1>SIMULADOR ENSAMBLADOR DE PC</h1>

</header>

<div class="contenedor">

    <div class="menu">

        <h2>COMPONENTES</h2>

        <form method="POST">

            <button name="pieza" value="Fuente">
                Fuente
            </button>

            <button name="pieza" value="Placa Base">
                Placa Base
            </button>

            <button name="pieza" value="RAM">
                Memoria RAM
            </button>

            <button name="pieza" value="CPU">
                CPU
            </button>

            <button name="pieza" value="Disco Duro">
                Disco Duro
            </button>

            <button name="pieza" value="Cable SATA">
                Cable SATA
            </button>

            <button name="pieza" value="Monitor">
                Monitor
            </button>

            <button name="pieza" value="Tornillos">
                Tornillos
            </button>

        </form>

    </div>

    <div class="simulador">

        <h2>COMPUTADORA</h2>

        <div class="pc">

            <?php

                if($imagen != ""){

                    echo "<img src='$imagen' class='componente'>";

                }

            ?>

        </div>

        <?php

            if($mensaje != ""){

                echo "<div class='mensaje'>$mensaje</div>";

            }

            if($info != ""){

                echo "<div class='info'>$info</div>";

            }

        ?>

    </div>

</div>

</body>

</html>