<?php

$accion = "";
if (isset($_POST['accion'])) { $accion = $_POST['accion']; }
if (isset($_GET['accion']))  { $accion = $_GET['accion']; }

$mensaje = "";

// ejercicio 1: numero positivo, negativo o cero
if ($accion == "ej1") {
  $num = $_POST['numero'];
  if ($num > 0) {
    $mensaje = "el numero $num es positivo";
  } else {
    if ($num < 0) {
      $mensaje = "el numero $num es negativo";
    } else {
      $mensaje = "el numero ingresado es cero";
    }
  }
  header("Location: ../Vista/ej1.php?resultado=" . urlencode($mensaje));
}

// ejercicio 2: horas cursada por semana
if ($accion == "ej2") {
  $dias = ["lunes","martes","miercoles","jueves","viernes"];
  $total = 0;
  foreach ($dias as $d) {
    $total += $_GET[$d];
  }
  $mensaje = "las horas totales de cursada son: $total";
  header("Location: ../Vista/ej2.php?resultado=" . urlencode($mensaje));
}

// ejercicio 3: mayor de edad
if ($accion == "ej3") {
  $edad = $_POST['edad'];
  if ($edad >= 18) {
    $mensaje = "sos mayor de edad";
  } else {
    $mensaje = "sos menor de edad";
  }
  header("Location: ../Vista/ej3.php?resultado=" . urlencode($mensaje));
}

// ejercicio 4: persona puede votar
if ($accion == "ej4") {
  $edad = $_POST['edad'];
  if ($edad >= 16) {
    $mensaje = "podes votar";
  } else {
    $mensaje = "no podes votar";
  }
  header("Location: ../Vista/ej4.php?resultado=" . urlencode($mensaje));
}

// ejercicio 5: numero par o impar
if ($accion == "ej5") {
  $num = $_POST['numero'];
  if ($num % 2 == 0) {
    $mensaje = "el numero $num es par";
  } else {
    $mensaje = "el numero $num es impar";
  }
  header("Location: ../Vista/ej5.php?resultado=" . urlencode($mensaje));
}

// ejercicio 6: calculo de sueldo
if ($accion == "ej6") {
  $horas = $_POST['horas'];
  $valor = $_POST['valor'];
  $sueldo = $horas * $valor;
  $mensaje = "el sueldo total es $$sueldo";
  header("Location: ../Vista/ej6.php?resultado=" . urlencode($mensaje));
}

// ejercicio 7: mostrar nombre
if ($accion == "ej7") {
  $nombre = $_POST['nombre'];
  $apellido = $_POST['apellido'];
  $mensaje = "hola $nombre $apellido!";
  header("Location: ../Vista/ej7.php?resultado=" . urlencode($mensaje));
}

// ejercicio 8: promedio de notas
if ($accion == "ej8") {
  $n1 = $_POST['nota1'];
  $n2 = $_POST['nota2'];
  $n3 = $_POST['nota3'];
  $prom = ($n1 + $n2 + $n3) / 3;
  $mensaje = "el promedio de notas es: $prom";
  header("Location: ../Vista/ej8.php?resultado=" . urlencode($mensaje));
}
