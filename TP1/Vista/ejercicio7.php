<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Ejercicio 7</title>
</head>
<body>
  <?php include("estructura/header.php"); ?>
  <h2>Ejercicio 7 - Operaciones matemáticas</h2>
  <form method="post" action="veroperacion.php">
    <label>Primer número:</label><input type="number" name="num1" required><br>
    <label>Segundo número:</label><input type="number" name="num2" required><br>
    <label>Operación:</label>
    <select name="operacion" required>
      <option value="suma">Suma</option>
      <option value="resta">Resta</option>
      <option value="multiplicacion">Multiplicación</option>
      <option value="division">División</option>
    </select><br><br>
    <button type="submit">Calcular</button>
  </form>
  <?php include("estructura/footer.php"); ?>
</body>
</html>