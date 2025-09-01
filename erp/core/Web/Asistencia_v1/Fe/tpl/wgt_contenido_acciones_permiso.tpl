<form class="mdl-grid" name="PP_frmAccionesPermiso" id="PP_frmAccionesPermiso" method="POST" action="/asistencia/wsg/procesos-listado-permisos/procesar-permiso">
  <input type="hidden" name="RP_iptIdPermiso" value="{{ rsPersonaPermiso['pep_id'] }}" />
  <div class="mdl-cell mdl-cell--6-col">
    <p>
      <small><strong>Solicitado por:</strong></small>
      <br />
      {{ rsPersona['prs_nombres'] }} {{ rsPersona['prs_apellido_paterno'] }} {{ rsPersona['prs_apellido_materno'] }}
    </p>
  </div>
  <div class="mdl-cell mdl-cell--6-col">
    <p>
      <small><strong>Tipo permiso:</strong></small>
      <br />
      {{ rsTipoPermiso['tpe_nombre'] }}
    </p>
  </div>
{% if rsPersonaPermiso['pep_ubg_id_origen_format'] != '' AND rsPersonaPermiso['pep_ubg_id_destino_format'] != '' %}
  <div class="mdl-cell mdl-cell--6-col">
    <p><small><strong>Lugar origen:</strong></small><br /> {{ rsPersonaPermiso['pep_ubg_id_origen_format'] }}</p>
  </div>
  <div class="mdl-cell mdl-cell--6-col">
    <p><small><strong>Lugar destino:</strong></small><br /> {{ rsPersonaPermiso['pep_ubg_id_destino_format'] }}</p>
  </div>
{% endif %}
  <div class="mdl-cell mdl-cell--6-col">
    <p>
      <small><strong>Fecha de inicio:</strong></small>
      <br />
      {{ rsPersonaPermiso['fecha_inicio_format'] }}
    </p>
  </div>
  <div class="mdl-cell mdl-cell--6-col">
    <p>
      <small><strong>Fecha fin:</strong></small>
      <br />
      {{ rsPersonaPermiso['fecha_fin_format'] }}
    </p>
  </div>
  <div class="mdl-cell mdl-cell--12-col">
  <hr />
  </div>
	<div class="mdl-cell mdl-cell--6-col">
    <div class="mdl-textfield mdl-textfield-_ext mdl-content__anchor-_ext">
      <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="RP_iptAccion-1">
        <input type="radio" id="RP_iptAccion-1" class="mdl-radio__button" name="RP_iptAccion" value="2" checked>
        <span class="mdl-radio__label">Aprobar</span>
      </label>
      <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="RP_iptAccion-2">
        <input type="radio" id="RP_iptAccion-2" class="mdl-radio__button" name="RP_iptAccion" value="3">
        <span class="mdl-radio__label">Rechazar</span>
      </label>
      <label class="mdl-textfield__label mdl-textfield__label-static-_ext" for="RP_iptAccion-1">Seleccione la opción:</label>
      <span class="mdl-textfield__error RP_iptAccion">Seleccione un opción</span>          
    </div>
  </div>
	<div class="mdl-cell mdl-cell--6-col">
		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <textarea class="mdl-textfield__input" name="RP_iptComentario" id="RP_iptComentario" rows="3"></textarea>
      <label class="mdl-textfield__label" for="RP_iptComentario">Comentario</label>
      <span class="mdl-textfield__error RP_iptMotivo">Ingrese el comentario</span>
    </div>
  </div>
</form>