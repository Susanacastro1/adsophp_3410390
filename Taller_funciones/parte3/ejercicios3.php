
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parte 3 - Funciones PHP</title>
    <link rel="stylesheet" href="style3.css">
</head>
<body>

<div class="contenedor">

<header class="encabezado">
    <h1>Taller de Funciones PHP</h1>
    <p>Parte 3 - Ejercicios del 11 al 15</p>
</header>

<section class="parte">
    <h2>Ejercicios 11 al 15</h2>

    <?php
    // Datos base
    $nombre = "carlos perez";
    $email = "Carlos.Perez@correo.com";
    $peso = 64;
    $listaNombres = array("ana", "juan", "carlos perez", "maria");


    // 11. Vocales a mayúsculas
    $frase2 = "PHP es un lenguaje de programación interpretado, diseñado originalmente para la creación de páginas web dinámicas.";
    $buscar = array("a", "e", "i", "o", "u");
    $reemplazar = array("A", "E", "I", "O", "U");

    echo '<div class="ejercicio">';
    echo '<h3>11. Vocales a mayúsculas</h3>';
    echo '<div class="resultado">';
    echo str_replace($buscar, $reemplazar, $frase2);
    echo '</div></div>';

    // 12. Mayúscula inicial
    echo '<div class="ejercicio">';
    echo '<h3>12. Mayúscula inicial</h3>';
    echo '<div class="resultado">';
    echo ucfirst($nombre);
    echo '</div></div>';

    // 13. Email en minúscula
    echo '<div class="ejercicio">';
    echo '<h3>13. Email en minúscula</h3>';
    echo '<div class="resultado">';
    echo strtolower($email);
    echo '</div></div>';

    // 14. Cantidad de letras del nombre
    echo '<div class="ejercicio">';
    echo '<h3>14. Cantidad de letras del nombre</h3>';
    echo '<div class="resultado">';
    echo strlen($nombre);
    echo '</div></div>';

    // 15. Usuario del correo con strstr
    $dominio = strstr($email, "@");
    $usuario = str_replace($dominio, "", $email);

    echo '<div class="ejercicio">';
    echo '<h3>15. Usuario del correo</h3>';
    echo '<div class="resultado">';
    echo $usuario;
    echo '</div></div>';
    ?>

</section>

<footer>
    Taller de funciones PHP - Parte 3
</footer>

</div>
</body>
</html>
