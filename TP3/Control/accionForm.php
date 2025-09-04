<?php
// control central tp3 - maneja subida de archivos
// no usar echo directo ni break ni return multiples
// no usamos session, pasamos el resultado por GET

$accion="";
if(isset($_POST['accion'])){ $accion=$_POST['accion']; }
$mensaje="";
if($accion==="ej1"){
  // procesamos la subida de archivo pdf o doc
  $archivo=$_FILES['archivo'];
  $permitidos=["application/pdf","application/msword","application/vnd.openxmlformats-officedocument.wordprocessingml.document"];
  $max=2*1024*1024;
  if($archivo['error']===0 && in_array($archivo['type'],$permitidos) && $archivo['size']<=$max){
    $destino="../uploads/".$archivo['name'];
    move_uploaded_file($archivo['tmp_name'],$destino);
    $mensaje="<p>archivo subido: <a href='$destino'>".$archivo['name']."</a></p>";
  } else {
    $mensaje="<p>error: solo pdf o doc de max 2mb</p>";
  }
  header("Location: ../Vista/ejercicio1.php?resultado=" . urlencode($mensaje));
}
if($accion==="ej2"){
  // procesamos la subida de archivo txt y mostramos contenido
  $archivo=$_FILES['archivo'];
  if($archivo['error']===0 && $archivo['type']==="text/plain"){
    $contenido=file_get_contents($archivo['tmp_name']);
    $mensaje="<textarea rows='10' cols='60'>".$contenido."</textarea>";
  } else {
    $mensaje="<p>error: solo txt permitido</p>";
  }
  header("Location: ../Vista/ejercicio2.php?resultado=" . urlencode($mensaje));
}
if($accion==="ej3"){
  // procesamos la subida de imagen y mostramos datos
  $titulo=htmlspecialchars($_POST['titulo']);
  $director=htmlspecialchars($_POST['director']);
  $imagen=$_FILES['imagen'];
  if($imagen['error']===0){
    $destino="../uploads/".$imagen['name'];
    move_uploaded_file($imagen['tmp_name'],$destino);
    $mensaje="<p><b>titulo:</b> $titulo<br><b>director:</b> $director</p>";
    $mensaje.="<img src='$destino' width='200'>";
  } else {
    $mensaje="<p>error al subir imagen</p>";
  }
  header("Location: ../Vista/ejercicio3.php?resultado=".urlencode($mensaje));
}
