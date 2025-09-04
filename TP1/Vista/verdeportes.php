<?php include("estructura/header.php"); ?>
<p>Deportes seleccionados:</p>
<ul>
  <?php
  $deportes = isset($_POST['deportes']) ? $_POST['deportes'] : [];
  foreach ($deportes as $d) { echo "<li>$d</li>"; }
  ?>
</ul>
<a href="ejercicio6.php">Volver al ejercicio</a><br>
<a href="index.php">Volver al menú principal</a>
<?php include("estructura/footer.php"); ?>