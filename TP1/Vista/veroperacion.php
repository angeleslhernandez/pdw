<?php
$num1 = $_POST['num1'];
$num2 = $_POST['num2'];
$operacion = $_POST['operacion'];
$resultado = "";

if ($operacion == "suma") {
    $resultado = $num1 + $num2;
} elseif ($operacion == "resta") {
    $resultado = $num1 - $num2;
} elseif ($operacion == "multiplicacion") {
    $resultado = $num1 * $num2;
} elseif ($operacion == "division") {
    if ($num2 != 0) {
        $resultado = $num1 / $num2;
    } else {
        $resultado = "No se puede dividir por cero";
    }
}
?>

<?php include("estructura/header.php"); ?>

<p>El resultado de la <?php echo $operacion; ?> es: <?php echo $resultado; ?></p>
<a href="ejercicio7.php">Volver al ejercicio</a><br>
<a href="index.php">Volver al menú principal</a>

<?php include("estructura/footer.php"); ?>
