<form class="mdl-grid" name="frm" id="NU_frmCambiarPerfil" action="/usuarios/wsg/procesos-listado-usuario/guardar-cambio-perfil" method="post">
	<input name="NU_iptIdUsuario" type="hidden" value="{{ rsUsuario['id'] }}" />
	<div class="mdl-cell mdl-cell--12-col">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
      <select class="mdl-textfield__input" name="NP_iptPerfil" id="NP_iptPerfil">
        <option value="0">Seleccione...</option>
      {% for rsPerfil in rsPerfiles %}
        <option value="{{ rsPerfil['id'] }}" {% if rsUsuarioPerfil['idPerfil'] == rsPerfil['id'] %}selected{% endif %}>{{ rsPerfil['nombre'] }}</option>
      {% endfor %}
      </select>
      <label class="mdl-textfield__label" for="NP_iptPerfil">Perfil</label>
      <span class="mdl-textfield__error">Seleccione su perfil</span>
    </div>
  </div>
</form>