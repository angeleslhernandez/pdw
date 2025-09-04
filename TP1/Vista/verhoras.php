<?php
$dias = ["lunes","martes","miercoles","jueves","viernes"];
$horas = [];
$total = 0;

foreach ($dias as $d) {
    $horas[$d] = $_GET[$d];
    $total += $horas[$d];
}
?>

<?php include("estructura/header.php"); ?>

<p>Las horas totales de cursada en la semana son: <?php echo $total; ?></p>
<a href="ejercicio2.php">Volver al ejercicio</a><br>
<a href="index.php">Volver al menú principal</a>

<?php include("estructura/footer.php"); ?>
