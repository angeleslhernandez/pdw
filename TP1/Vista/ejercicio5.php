<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Ejercicio 5</title>
</head>
<body>
  <?php include("estructura/header.php"); ?>
  <h2>Ejercicio 5 - Estudios y Sexo</h2>
  <form method="post" action="verestudios.php">
    <label>Seleccione nivel de estudios:</label><br>
    <input type="radio" name="estudios" value="Sin estudios" required> Sin estudios<br>
    <input type="radio" name="estudios" value="Primarios"> Primarios<br>
    <input type="radio" name="estudios" value="Secundarios"> Secundarios<br>
    <input type="radio" name="estudios" value="Universitarios"> Universitarios<br><br>

    <label>Sexo:</label>
    <select name="sexo" required>
      <option value="Masculino">Masculino</option>
      <option value="Femenino">Femenino</option>
      <option value="Otro">Otro</option>
    </select><br><br>

    <button type="submit">Enviar</button>
  </form>
  <?php include("estructura/footer.php"); ?>
</body>
</html>