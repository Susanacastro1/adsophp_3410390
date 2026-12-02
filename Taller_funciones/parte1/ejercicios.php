
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parte 1 - Funciones PHP</title>
    <link rel="stylesheet" href="style1.css">
</head>
<body>

<div class="contenedor">

<header class="encabezado">
    <h1>Taller de Funciones PHP</h1>
    <p>Parte 1 - Ejercicios del 1 al 5</p>
</header>

<section class="parte">
    <h2>Ejercicios 1 al 5</h2>

    <?php
        // 1. Fecha y hora
    echo '<div class="ejercicio">';
    echo '<h3>1. Fecha y hora</h3>';
    echo '<div class="resultado">';
    echo date("d/m/Y") . "<br>";
    echo date("Y-m-d H:i:s") . "<br>";
    echo date("l d F Y");
    echo '</div></div>';

    // 2. Tipos de datos 
    echo "<h3>2. Tipos de datos</h3>";
    $a = 5;
    $b = "Hola";
    $c = 5.7;
    $d = true;

    echo '<div class="ejercicio">';
    echo '<h3>2. Tipos de datos</h3>';
    echo '<div class="resultado">';
    echo "a: " . gettype($a) . "<br>";
    echo "b: " . gettype($b) . "<br>";
    echo "c: " . gettype($c) . "<br>";
    echo "d: " . gettype($d);
    echo '</div></div>';

    // 3. isset($b)
    echo '<div class="ejercicio">';
    echo '<h3>3. Verificar isset($b)</h3>';
    echo '<div class="resultado">';
    var_dump(isset($b));
    echo '</div></div>';

    // 4. unset($b)
    echo '<div class="ejercicio">';
    echo '<h3>4. Aplicar unset($b)</h3>';
    unset($b);
    echo '<div class="resultado">';
    var_dump(isset($b));
    echo '</div></div>';

    // 5. Resultado de empty($c)
    echo '<div class="ejercicio">';
    echo '<h3>5. Verificar empty($c)</h3>';
    echo '<div class="resultado">';
    var_dump(empty($c));
    echo '</div></div>';
    ?>

</section>

<footer>
    Taller de funciones PHP - Parte 1
</footer>

</div>
</body>
</html>
