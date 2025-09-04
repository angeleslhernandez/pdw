<?php include("estructura/header.php"); ?>
<h2>ejercicio 1 - subir archivo doc/pdf</h2>
<form method="post" action="../Control/accionForm.php" enctype="multipart/form-data">
  <input type="file" name="archivo" required>
  <input type="hidden" name="accion" value="ej1">
  <button type="submit" class="btn btn-primary">subir</button>
</form>
<?php
if (isset($_GET['resultado'])) {
  echo $_GET['resultado'];
}
include("estructura/footer.php");
?>