<form class="mdl-grid" name="PP_frmEditarPermiso" id="PP_frmEditarPermiso" method="POST" action="/main/wsg/procesos-listado-permisos/actualizar-permiso">
  <input type="hidden" name="RP_iptIdPermisoEdit" value="{{ rsPersonaPermiso['pep_id'] }}" />
  <input type="hidden" name="RP_iptTipoPermisoEdit" value="{{ rsPersonaPermiso['pep_tpe_id'] }}" />
	<div class="mdl-cell mdl-cell--6-col">
		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <select class="mdl-textfield__input" name="RP_iptTipoPermiso" id="RP_iptTipoPermiso" disabled="disabled">
        {% for rsTipoPermiso in rsTipoPermisos %}
        <option value="{{ rsTipoPermiso['tpe_id'] }}"{% if rsTipoPermiso['tpe_id'] == rsPersonaPermiso['pep_tpe_id'] %} selected="selected"{% endif %}>{{ rsTipoPermiso['tpe_nombre'] }}</option>
        {% endfor %}
      </select>
      <label class="mdl-textfield__label" for="RP_iptTipoPermiso">Tipo de Permiso</label>
      <span class="mdl-textfield__error RP_iptTipoPermiso">Seleccione el tipo de permiso</span>
    </div>
	</div>
	<div class="mdl-cell mdl-cell--6-col">
	</div>
  <div class="mdl-cell mdl-cell--6-col" id="cntLugarOrigenEdit" {% if rsPersonaPermiso['pep_tpe_id'] != 6 %}style="display: none;"{% endif %}>
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <select class="mdl-textfield__input" name="RP_iptLugarOrigenEdit" id="RP_iptLugarOrigenEdit">
        <option value="0">Seleccione..</option>
        {% for lugarOrigen in rsUbigeo %}
        <option value="{{ lugarOrigen['ubg_id'] }}"{%if rsPersonaPermiso['pep_ubg_id_origen'] == lugarOrigen['ubg_id'] %} selected="selected"{%endif%}>{{ lugarOrigen['ubg_nombre'] }}</option>
        {% endfor %}
      </select>
      <label class="mdl-textfield__label" for="RP_iptLugarOrigenEdit">Lugar origen</label>
      <span class="mdl-textfield__error RP_iptLugarOrigenEdit">Seleccione un lugar</span>
    </div>
  </div>
  <div class="mdl-cell mdl-cell--6-col" id="cntLugarDestinoEdit" {% if rsPersonaPermiso['pep_tpe_id'] != 6 %}style="display: none;"{% endif %}>
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <select class="mdl-textfield__input" name="RP_iptLugarDestinoEdit" id="RP_iptLugarDestinoEdit">
        <option value="0">Seleccione..</option>
        {% for lugarDestino in rsUbigeo %}
        <option value="{{ lugarDestino['ubg_id'] }}"{%if rsPersonaPermiso['pep_ubg_id_destino'] == lugarDestino['ubg_id'] %} selected="selected"{%endif%}>{{ lugarDestino['ubg_nombre'] }}</option>
        {% endfor %}
      </select>
      <label class="mdl-textfield__label" for="RP_iptLugarDestinoEdit">Lugar destino</label>
      <span class="mdl-textfield__error RP_iptLugarDestinoEdit">Seleccione un lugar</span>
    </div>
  </div>
	<div class="mdl-cell mdl-cell--3-col">
		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <input class="mdl-textfield__input" name="RP_iptFechaInicioEdit" id="RP_iptFechaInicioEdit" type="text" value="{{ rsPersonaPermiso['fecha_inicio_format'] }}">
      <label class="mdl-textfield__label" for="RP_iptFechaInicio">Fecha inicio</label>
      <span class="mdl-textfield__error RP_iptFechaInicioEdit">Ingrese fecha inicio</span>
    </div>
  </div>
	<div class="mdl-cell mdl-cell--3-col">
		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <input class="mdl-textfield__input" name="RP_iptHoraInicioEdit" id="RP_iptHoraInicioEdit" type="text" {% if rsPersonaPermiso['pep_tpe_id'] == 4 %} value="{{ rsPersonaPermiso['hora_inicio_format'] }}" {% else %} disabled="disabled"{% endif %}>
      <label class="mdl-textfield__label" for="RP_iptHoraInicioEdit">Hora inicio</label>
      <span class="mdl-textfield__error RP_iptHoraInicioEdit">Ingrese hora inicio</span>
    </div>
  </div>
  <div class="mdl-cell mdl-cell--3-col">
		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <input class="mdl-textfield__input" name="RP_iptFechaFinEdit" id="RP_iptFechaFinEdit" type="text" value="{{ rsPersonaPermiso['fecha_fin_format'] }}">
      <label class="mdl-textfield__label" for="RP_iptFechaFinEdit">Fecha Fin</label>
      <span class="mdl-textfield__error RP_iptFechaFin">Ingrese fecha fin</span>
    </div>
	</div>
	<div class="mdl-cell mdl-cell--3-col">
		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <input class="mdl-textfield__input" name="RP_iptHoraFinEdit" id="RP_iptHoraFinEdit" type="text" {% if rsPersonaPermiso['pep_tpe_id'] == 4 %} value="{{ rsPersonaPermiso['hora_fin_format'] }}" {% else %} disabled="disabled"{% endif %}>
      <label class="mdl-textfield__label" for="RP_iptHoraFinEdit">Hora inicio</label>
      <span class="mdl-textfield__error RP_iptHoraFinEdit">Ingrese hora inicio</span>
    </div>
  </div>

	<div class="mdl-cell mdl-cell--12-col">
		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <textarea class="mdl-textfield__input" name="RP_iptMotivoEdit" id="RP_iptMotivoEdit" rows="3">{{ rsPersonaPermiso['pep_motivo'] }}</textarea>
      <label class="mdl-textfield__label" for="RP_iptMotivoEdit">Motivo de pedido</label>
      <span class="mdl-textfield__error RP_iptMotivo">Ingrese el motivo del pedido</span>
    </div>
	</div>
</form>