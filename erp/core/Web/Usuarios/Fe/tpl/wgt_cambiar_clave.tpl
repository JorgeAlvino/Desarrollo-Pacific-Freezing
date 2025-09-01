<form class="mdl-grid" name="frm" id="NU_frmCambiarClave" action="/usuarios/wsg/procesos-listado-usuario/guardar-cambio-clave" method="post">
	<input name="NU_iptIdUsuario" type="hidden" value="{{ rsUsuario['id'] }}" />
	<div class="mdl-cell mdl-cell--6-col">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <input class="mdl-textfield__input" name="NU_iptUsuario" id="NU_iptUsuario" type="text" value="{{ rsUsuario['usuario'] }}" disabled>
      <label class="mdl-textfield__label" for="NU_iptUsuario">Usuario:</label>
      <span class="mdl-textfield__error">Ingrese el usuario</span>
    </div>
  </div>
  <div class="mdl-cell mdl-cell--6-col">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <input class="mdl-textfield__input" name="NU_iptPassword" id="NU_iptPassword" type="password">
      <label class="mdl-textfield__label" for="NU_iptPassword">Contraseña:</label>
      <span class="mdl-textfield__error">Ingrese la contraseña</span>
    </div>
  </div> 
</form>