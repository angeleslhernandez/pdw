<?php
// control que recibe los datos de todas las vistas y arma el resultado


$accion=""; // aca vamos a guardar que ejercicio se envio

if(isset($_POST['accion'])){ $accion=$_POST['accion']; } // obtenemos la accion del formulario

$mensaje=""; // aca guardamos el mensaje para mostrar en la vista

if($accion==="ej1"){
  // procesamos el formulario del ejercicio 1
  $nombre=$_POST['nombre'];
  $email=$_POST['email'];
  if($nombre!="" && filter_var($email,FILTER_VALIDATE_EMAIL)){
    $mensaje="datos validos: $nombre - $email";
  } else {
    $mensaje="datos invalidos";
  }
  header("Location: ../Vista/ejercicio1.php?resultado=" . urlencode($mensaje));
}

if($accion==="ej2"){
  // procesamos el formulario del ejercicio 2
  $numero=$_POST['numero'];
  $edad=$_POST['edad'];
  if(is_numeric($numero)&&$edad>0){
    $mensaje="numero ingresado: $numero, edad: $edad";
  } else {
    $mensaje="datos invalidos";
  }
  header("Location: ../Vista/ejercicio2.php?resultado=" . urlencode($mensaje));
}

if($accion==="ej3"){
  // procesamos el login del ejercicio 3
  $usuarios=[["usuario"=>"ana","clave"=>"ana12345"],["usuario"=>"juan","clave"=>"juan1234"],["usuario"=>"lucia","clave"=>"lucia2024"]];
  $u=$_POST['usuario']; $c=$_POST['clave'];
  $ok=false;
  foreach($usuarios as $usr){
    if($usr["usuario"]==$u && $usr["clave"]==$c){ $ok=true; }
  }
  if($ok){ $mensaje="bienvenido, $u"; } else { $mensaje="usuario o clave incorrectos"; }
  header("Location: ../Vista/ejercicio3.php?resultado=" . urlencode($mensaje));
}

if($accion==="ej4"){
  // procesamos el formulario de peliculas del ejercicio 4
  $titulo=htmlspecialchars($_POST['titulo']);
  $actores=htmlspecialchars($_POST['actores']);
  $director=htmlspecialchars($_POST['director']);
  $guion=htmlspecialchars($_POST['guion']);
  $produccion=htmlspecialchars($_POST['produccion']);
  $anio=htmlspecialchars($_POST['anio']);
  $duracion=htmlspecialchars($_POST['duracion']);
  $nacionalidad=htmlspecialchars($_POST['nacionalidad']);
  $genero=htmlspecialchars($_POST['genero']);
  $restriccion=htmlspecialchars($_POST['restriccion']);
  $sinopsis=htmlspecialchars($_POST['sinopsis']);
  $mensaje="<p><b>titulo:</b> $titulo</p>";
  $mensaje.="<p><b>actores:</b> $actores</p>";
  $mensaje.="<p><b>director:</b> $director</p>";
  $mensaje.="<p><b>guion:</b> $guion</p>";
  $mensaje.="<p><b>produccion:</b> $produccion</p>";
  $mensaje.="<p><b>año:</b> $anio</p>";
  $mensaje.="<p><b>nacionalidad:</b> $nacionalidad</p>";
  $mensaje.="<p><b>genero:</b> $genero</p>";
  $mensaje.="<p><b>duracion:</b> $duracion</p>";
  $mensaje.="<p><b>restriccion:</b> $restriccion</p>";
  $mensaje.="<p><b>sinopsis:</b> $sinopsis</p>";
  header("Location: ../Vista/ejercicio4.php?resultado=" . urlencode($mensaje));
}
