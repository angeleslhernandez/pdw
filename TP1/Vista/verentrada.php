<?php include("estructura/header.php"); ?>
<?php
$edad = $_POST['edad'];
$esEstudiante = isset($_POST['estudiante']);
$precio = 300;

if ($edad < 12 || $esEstudiante) {
    $precio = 180;
}
?>
<p>El precio de la entrada es: $<?php echo $precio; ?></p>
<a href="ejercicio8.php">Volver al ejercicio</a><br>
<a href="index.php">Volver al menú principal</a>
<?php include("estructura/footer.php"); ?>