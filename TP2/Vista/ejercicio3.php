<?php 
// vista ejercicio 3 - login
include("estructura/header.php"); 
?>
<h2>ejercicio 3 - login</h2>
<form method="post" action="../Control/accionForm.php" onsubmit="return validarLogin()" class="card p-4">
  <div class="mb-3">
    <label for="usuario" class="form-label">usuario</label>
    <input type="text" class="form-control" id="usuario" name="usuario" required>
  </div>
  <div class="mb-3">
    <label for="clave" class="form-label">contraseña</label>
    <input type="password" class="form-control" id="clave" name="clave" required>
  </div>
  <input type="hidden" name="accion" value="ej3">
  <button type="submit" class="btn btn-success">ingresar</button>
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
<script src="JS/validaciones.js"></script>