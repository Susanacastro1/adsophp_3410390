
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parte 2 - Funciones PHP</title>
    <link rel="stylesheet" href="style2.css">
</head>
<body>

<div class="contenedor">

<header class="encabezado">
    <h1>Taller de Funciones PHP</h1>
    <p>Parte 2 - Ejercicios del 6 al 10</p>
</header>

<section class="parte">
    <h2>Ejercicios 6 al 10</h2>

    <?php
    // 6. Arreglo escalar
    $nombres = array("Ana", "Juan", "Pedro", "Maria",
                     "Esteban", "Luis", "Jose", "Alejandro");

    echo '<div class="ejercicio">';
    echo '<h3>6. Arreglo escalar</h3>';
    echo '<div class="resultado">';
    echo "Original:<br>";
    print_r($nombres);

    sort($nombres);
    echo "<br><br>Ordenado con sort():<br>";
    print_r($nombres);

    rsort($nombres);
    echo "<br><br>Ordenado con rsort():<br>";
    print_r($nombres);
    echo '</div></div>';

    // 7. Arreglo asociativo
    $ropa = array(
        "Camisa" => 48,
        "Pantalon" => 75,
        "Chaqueta" => 26,
        "Gorra" => 35,
        "Camiseta" => 45,
        "Medias" => 22,
        "Correa" => 17,
        "Zapatos" => 15
    );

    echo '<div class="ejercicio">';
    echo '<h3>7. Arreglo asociativo</h3>';
    echo '<div class="resultado">';
    echo "Original:<br>";
    print_r($ropa);

    ksort($ropa);
    echo "<br><br>Ordenado con ksort():<br>";
    print_r($ropa);

    krsort($ropa);
    echo "<br><br>Ordenado con krsort():<br>";
    print_r($ropa);
    echo '</div></div>';

    // 8. Obtener subcadena
    $cadena = "Devuelve una parte del string definida por los parametros start y length.";
    $subcadena = substr($cadena, 40, 18);

    echo '<div class="ejercicio">';
    echo '<h3>8. Obtener subcadena</h3>';
    echo '<div class="resultado">';
    echo $subcadena;
    echo '</div></div>';

    // 9. Cantidad de caracteres
    $frase = "El formulario de inscripción podrá imprimirse descargándose de la página institucional del SENA.";

    echo '<div class="ejercicio">';
    echo '<h3>9. Cantidad de caracteres</h3>';
    echo '<div class="resultado">';
    echo strlen($frase);
    echo '</div></div>';

    // 10. String a arreglo
    $texto = "Rosa*Juan*Pedro*Jose";
    $arreglo = explode("*", $texto);

    echo '<div class="ejercicio">';
    echo '<h3>10. Convertir string en arreglo</h3>';
    echo '<div class="resultado">';
    print_r($arreglo);
    echo '</div></div>';
    ?>

</section>

<footer>
    Taller de funciones PHP - Parte 2
</footer>

</div>
</body>
</html>
