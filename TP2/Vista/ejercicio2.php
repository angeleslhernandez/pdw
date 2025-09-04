<?php 
// vista ejercicio 2 - validar datos de tp1 con jquery
include("estructura/header.php"); 
?>
<h2>ejercicio 2 - validar datos tp1</h2>
<form id="form2" method="post" action="../Control/accionForm.php">
  <div class="mb-3">
    <label for="numero" class="form-label">ingrese un numero</label>
    <input type="number" class="form-control" id="numero" name="numero" required>
  </div>
  <div class="mb-3">
    <label for="edad" class="form-label">edad</label>
    <input type="number" class="form-control" id="edad" name="edad" required min="1" max="120">
  </div>
  <input type="hidden" name="accion" value="ej2">
  <button type="submit" class="btn btn-primary">enviar</button>
</form>
<?php
// Mostrar resultado si viene por GET o POST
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
<script>$(document).ready(function(){ $("#form2").validate(); });</script>
