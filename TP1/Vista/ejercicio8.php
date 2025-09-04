<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Ejercicio 8</title>
</head>
<body>
  <?php include("estructura/header.php"); ?>
  <h2>Ejercicio 8 - Entrada de cine</h2>
  <form method="post" action="verentrada.php">
    <label>Edad:</label><input type="number" name="edad" required><br>
    <label>¿Es estudiante?</label>
    <input type="checkbox" name="estudiante" value="si"><br><br>
    <button type="submit">Calcular precio</button>
  </form>
  <?php include("estructura/footer.php"); ?>
</body>
</html>