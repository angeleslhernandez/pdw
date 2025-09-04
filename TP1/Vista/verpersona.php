<?php
$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$edad = $_POST['edad'];
$direccion = $_POST['direccion'];
?>

<?php include("estructura/header.php"); ?>

<p>Hola, yo soy <?php echo $nombre . " " . $apellido; ?>, 
   tengo <?php echo $edad; ?> años 
   y vivo en <?php echo $direccion; ?>.</p>
<a href="ejercicio3.php">Volver al ejercicio</a><br>
<a href="index.php">Volver al menú principal</a>

<?php include("estructura/footer.php"); ?>
