<?php include("estructura/header.php"); ?>
<h2>ejercicio 3 - pelicula con imagen</h2>
<form method="post" action="../Control/accionForm.php" enctype="multipart/form-data">
  <div class="mb-3">
    <label class="form-label">titulo</label>
    <input type="text" class="form-control" name="titulo" required>
  </div>
  <div class="mb-3">
    <label class="form-label">director</label>
    <input type="text" class="form-control" name="director" required>
  </div>
  <div class="mb-3">
    <label class="form-label">imagen</label>
    <input type="file" class="form-control" name="imagen" accept="image/*" required>
  </div>
  <input type="hidden" name="accion" value="ej3">
  <button type="submit" class="btn btn-primary">guardar</button>
</form>
<?php
if (isset($_GET['resultado'])) {
  echo $_GET['resultado'];
}
include("estructura/footer.php");
?>