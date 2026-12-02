
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parte 4 - Funciones PHP</title>
    <link rel="stylesheet" href="style4.css">
</head>
<body>

<div class="contenedor">

<header class="encabezado">
    <h1>Taller de Funciones PHP</h1>
    <p>Parte 4 - Ejercicios del 16 al 20</p>
</header>

<section class="parte">
    <h2>Ejercicios 16 al 20</h2>

    <?php
    // Datos base
    $nombre = "carlos perez";
    $email = "Carlos.Perez@correo.com";
    $peso = 64;
    $listaNombres = array("ana", "juan", "carlos perez", "maria");

    // 16. Reemplazar letras
    $cambio = str_replace(
        array("a", "e", "i"),
        array("@", "3", "1"),
        $nombre
    );

    echo '<div class="ejercicio">';
    echo '<h3>16. Reemplazar letras</h3>';
    echo '<div class="resultado">';
    echo $cambio;
    echo '</div></div>';

    // 17. Posición de @
    echo '<div class="ejercicio">';
    echo '<h3>17. Posición de @</h3>';
    echo '<div class="resultado">';
    echo strpos($email, "@");
    echo '</div></div>';

    // 18. Raíz cuadrada del peso
    echo '<div class="ejercicio">';
    echo '<h3>18. Raíz cuadrada del peso</h3>';
    echo '<div class="resultado">';
    echo sqrt($peso);
    echo '</div></div>';

    // 19. Últimos 4 caracteres
    echo '<div class="ejercicio">';
    echo '<h3>19. Últimos 4 caracteres</h3>';
    echo '<div class="resultado">';
    echo substr($nombre, -4);
    echo '</div></div>';

    // 20. Buscar nombre en vector
    echo '<div class="ejercicio">';
    echo '<h3>20. Buscar nombre en vector</h3>';
    echo '<div class="resultado">';

    if (in_array($nombre, $listaNombres)) {
        echo "El nombre ya existe";
    } else {
        echo "El nombre no existe";
    }

    echo '</div></div>';
    ?>

</section>

<footer>
    Taller de funciones PHP - Parte 4
</footer>

</div>
</body>
</html>
