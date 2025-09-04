<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Ejercicio 6</title>
</head>
<body>
  <?php include("estructura/header.php"); ?>
  <h2>Ejercicio 6 - Deportes</h2>
  <form method="post" action="verdeportes.php">
    <label>Seleccione los deportes que practica:</label><br>
    <input type="checkbox" name="deportes[]" value="Fútbol"> Fútbol<br>
    <input type="checkbox" name="deportes[]" value="Básquet"> Básquet<br>
    <input type="checkbox" name="deportes[]" value="Tenis"> Tenis<br>
    <input type="checkbox" name="deportes[]" value="Natación"> Natación<br>
    <input type="checkbox" name="deportes[]" value="Otro"> Otro<br><br>
    <button type="submit">Enviar</button>
  </form>
</body>
</html>