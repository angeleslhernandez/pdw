<?php 
// vista ejercicio 1 - validacion jquery
include("estructura/header.php"); 
?>
<h2>ejercicio 1 - validacion con jquery</h2>
<form id="form1" method="post" action="../Control/accionForm.php">
  <div class="mb-3">
    <label for="nombre" class="form-label">nombre</label>
    <input type="text" class="form-control" id="nombre" name="nombre" required>
  </div>
  <div class="mb-3">
    <label for="email" class="form-label">email</label>
    <input type="email" class="form-control" id="email" name="email" required>
  </div>
  <input type="hidden" name="accion" value="ej1">
  <button type="submit" class="btn btn-primary">enviar</button>
</form>
<?php
// Si el resultado viene por GET o POST, lo muestro directamente
if (isset($_GET['resultado'])) {
  echo "<p>" . $_GET['resultado'] . "</p>";
}
if (isset($_POST['resultado'])) {
  echo "<p>" . $_POST['resultado'] . "</p>";
}
include("estructura/footer.php");
?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
<script>
$(document).ready(function(){ $("#form1").validate(); });
</script>
