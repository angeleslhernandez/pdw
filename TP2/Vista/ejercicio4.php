<?php 
// vista ejercicio 4 - formulario de peliculas cinematograficas
include("estructura/header.php"); 
?>
<div class="panel">
  <div class="panel-heading">Cinem@s</div>
  <div class="panel-body">
    <form class="row g-3" method="post" action="../Control/accionForm.php" onsubmit="return validarPeli()">
      <div class="col-md-6">
        <label class="form-label">titulo</label>
        <input type="text" class="form-control" name="titulo" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">actores</label>
        <input type="text" class="form-control" name="actores" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">director</label>
        <input type="text" class="form-control" name="director" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">guion</label>
        <input type="text" class="form-control" name="guion" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">produccion</label>
        <input type="text" class="form-control" name="produccion" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">año</label>
        <input type="text" class="form-control" id="anio" name="anio" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">duracion</label>
        <input type="text" class="form-control" id="duracion" name="duracion" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">nacionalidad</label>
        <input type="text" class="form-control" name="nacionalidad" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">genero</label>
        <input type="text" class="form-control" name="genero" required>
      </div>
      <div class="col-md-6">
        <label class="form-label d-block">restricciones de edad</label>
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="restriccion" value="todo publico" checked>
          <label class="form-check-label">todo publico</label>
        </div>
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="restriccion" value="mayores de 7 años">
          <label class="form-check-label">mayores de 7 años</label>
        </div>
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="restriccion" value="mayores de 18 años">
          <label class="form-check-label">mayores de 18 años</label>
        </div>
      </div>
      <div class="col-12">
        <label class="form-label">sinopsis</label>
        <textarea class="form-control" name="sinopsis" rows="3" required></textarea>
      </div>
      <input type="hidden" name="accion" value="ej4">
      <div class="col-12 text-end">
        <button type="submit" class="btn btn-primary">enviar</button>
        <button type="reset" class="btn btn-secondary">borrar</button>
      </div>
    </form>
  </div>
</div>
<?php
// Mostrar resultado si viene por GET o POST
if (isset($_GET['resultado'])) {
  echo '<div class="alert alert-success mt-3"><h4 class="alert-heading">La pelicula introducida es</h4>' . $_GET['resultado'] . '</div>';
}
if (isset($_POST['resultado'])) {
  echo '<div class="alert alert-success mt-3"><h4 class="alert-heading">La pelicula introducida es</h4>' . $_POST['resultado'] . '</div>';
}
include("estructura/footer.php");
?>
<script src="JS/validaciones.js"></script>
