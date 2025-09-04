<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Ejercicio 3</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
  <?php include("estructura/header.php"); ?>
  <h2>Ejercicio 3 - Datos personales</h2>
  <form method="post" action="verpersona.php">
    <label>Nombre:</label><input type="text" name="nombre" required><br>
    <label>Apellido:</label><input type="text" name="apellido" required><br>
    <label>Edad:</label><input type="number" name="edad" required><br>
    <label>Dirección:</label><input type="text" name="direccion" required><br>
    <button type="submit">Enviar</button>
  </form>
</body>
</html>