



function validarPeli() {
  const anio = document.getElementById('anio').value.trim();
  const dur = document.getElementById('duracion').value.trim();
  const soloNum = /^\d+$/;
  let valido = true;

  if (!soloNum.test(anio) || anio.length > 4) {
    valido = false;
  }
  if (!soloNum.test(dur) || dur.length>3){
    valido=false;
  }
  return valido;
}
function validarLogin() {
  let usuario = document.getElementById("usuario").value;
  let clave = document.getElementById("clave").value;
  let valido = true;

  if (usuario === "" || clave === "") {
    valido = false;
  }
  if (
    clave.length < 8 ||
    clave === usuario ||
    !(/[0-9]/.test(clave) && /[a-zA-Z]/.test(clave))
  ) {
    valido = false;
  }
  return valido;
}