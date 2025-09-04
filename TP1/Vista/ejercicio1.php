<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Ejercicio 1</title>
</head>
<body>
  <?php include("estructura/header.php"); ?>
  <h2>Ejercicio 1 - Número positivo, negativo o cero</h2>
  <form method="post" action="vernumero.php">
    <label>Ingrese un número:</label>
    <input type="number" name="numero" required>
    <button type="submit">Enviar</button>
  </form>
  <?php include("estructura/footer.php"); ?>
</body>
</html>
