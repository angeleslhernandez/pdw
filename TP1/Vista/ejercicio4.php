<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Ejercicio 4</title>
</head>
<body>
  <?php include("estructura/header.php"); ?>
  <h2>Ejercicio 4 - Mayoría de edad</h2>
  <form method="get" action="veredad.php">
    <label>Edad:</label><input type="number" name="edad" required>
    <button type="submit">Verificar</button>
  </form>
</body>
</html>