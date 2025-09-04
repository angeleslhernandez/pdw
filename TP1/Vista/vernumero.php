<?php
$numero = $_POST['numero'];

if ($numero > 0) {
    $mensaje = "El número $numero es positivo";
} elseif ($numero < 0) {
    $mensaje = "El número $numero es negativo";
} else {
    $mensaje = "El número ingresado es cero";
}
?>

<?php include("estructura/header.php"); ?>

<p><?php echo $mensaje; ?></p>
<a href="ejercicio1.php">Volver al ejercicio</a><br>
<a href="index.php">Volver al menú principal</a>

<?php include("estructura/footer.php"); ?>
