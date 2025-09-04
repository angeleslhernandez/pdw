<?php include("estructura/header.php"); ?>
<?php
$edad = $_GET['edad'];
if ($edad >= 18) {
    $mensaje = "Sos mayor de edad";
} else {
    $mensaje = "Sos menor de edad";
}
?>
<p><?php echo $mensaje; ?></p>
<a href="ejercicio4.php">Volver al ejercicio</a><br>
<a href="index.php">Volver al menú principal</a>
<?php include("estructura/footer.php"); ?>


