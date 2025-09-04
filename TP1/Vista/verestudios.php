<?php include("estructura/header.php"); ?>

<?php
$estudios = $_POST['estudios'];
$sexo = $_POST['sexo'];
?>

<p>Usted seleccionó: <?php echo $estudios; ?> como nivel de estudios y sexo <?php echo $sexo; ?>.</p>
<a href="ejercicio5.php">Volver al ejercicio</a><br>
<a href="index.php">Volver al menú principal</a>

<?php include("estructura/footer.php"); ?>
