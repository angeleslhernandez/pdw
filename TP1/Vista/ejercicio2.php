<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Ejercicio 2</title>
</head>
<body>
  <?php include("estructura/header.php"); ?>
  <h2>Ejercicio 2 - Horas de cursada</h2>
  <form method="get" action="verhoras.php">
    <label>Lunes:</label><input type="number" name="lunes" required><br>
    <label>Martes:</label><input type="number" name="martes" required><br>
    <label>Miércoles:</label><input type="number" name="miercoles" required><br>
    <label>Jueves:</label><input type="number" name="jueves" required><br>
    <label>Viernes:</label><input type="number" name="viernes" required><br>
    <button type="submit">Calcular</button>
  </form>
  <?php include("estructura/footer.php"); ?>
</body>
</html>