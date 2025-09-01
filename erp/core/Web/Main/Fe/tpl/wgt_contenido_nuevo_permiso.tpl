<form class="mdl-grid" name="OA_frmNuevoPermiso" id="OA_frmNuevoPermiso" method="POST" action="/main/wsg/procesos-listado-permisos/guardar-permiso">
	<div class="mdl-cell mdl-cell--6-col">
		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <select class="mdl-textfield__input" name="RP_iptTipoPermiso" id="RP_iptTipoPermiso">
        {% for rsTipoPermiso in rsTipoPermisos %}
        <option value="{{ rsTipoPermiso['tpe_id'] }}">{{ rsTipoPermiso['tpe_nombre'] }}</option>
        {% endfor %}
      </select>
      <label class="mdl-textfield__label" for="RP_iptTipoPermiso">Tipo de Permiso</label>
      <span class="mdl-textfield__error RP_iptTipoPermiso">Seleccione el tipo de permiso</span>
    </div>
	</div>
	<div class="mdl-cell mdl-cell--6-col">
	</div>
  <div class="mdl-cell mdl-cell--6-col" id="cntLugarOrigen" style="display: none;">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <select class="mdl-textfield__input" name="RP_iptLugarOrigen" id="RP_iptLugarOrigen">
        <option value="0">Seleccione..</option>
        {% for lugarOrigen in rsUbigeo %}
        <option value="{{ lugarOrigen['ubg_id'] }}">{{ lugarOrigen['ubg_nombre'] }}</option>
        {% endfor %}
      </select>
      <label class="mdl-textfield__label" for="RP_iptLugarOrigen">Lugar origen</label>
      <span class="mdl-textfield__error RP_iptLugarOrigen">Seleccione un lugar</span>
    </div>
  </div>
  <div class="mdl-cell mdl-cell--6-col" id="cntLugarDestino" style="display: none;">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <select class="mdl-textfield__input" name="RP_iptLugarDestino" id="RP_iptLugarDestino">
        <option value="0">Seleccione..</option>
        {% for lugarDestino in rsUbigeo %}
        <option value="{{ lugarDestino['ubg_id'] }}">{{ lugarDestino['ubg_nombre'] }}</option>
        {% endfor %}
      </select>
      <label class="mdl-textfield__label" for="RP_iptLugarDestino">Lugar destino</label>
      <span class="mdl-textfield__error RP_iptLugarDestino">Seleccione un lugar</span>
    </div>
  </div>

	<div class="mdl-cell mdl-cell--3-col">
		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label" style="padding: 0;">
      <input class="" name="RP_iptFechaInicio" id="RP_iptFechaInicio" type="text" value="{{ rsRetencion['proveedor'] }}">
      <span class="mdl-textfield__error RP_iptFechaInicio">Ingrese fecha inicio</span>
    </div>
  </div>
	<div class="mdl-cell mdl-cell--3-col">
		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label" style="padding: 0;">
      <input class="" name="RP_iptHoraInicio" id="RP_iptHoraInicio" type="text" value="{{ rsRetencion['proveedor'] }}">
      <span class="mdl-textfield__error RP_iptHoraInicio">Ingrese hora inicio</span>
    </div>
  </div>
  <div class="mdl-cell mdl-cell--3-col">
		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label" style="padding: 0;">
      <input class="" name="RP_iptFechaFin" id="RP_iptFechaFin" type="text" value="{{ rsRetencion['proveedor'] }}">
      <span class="mdl-textfield__error RP_iptFechaFin">Ingrese fecha fin</span>
    </div>
	</div>
	<div class="mdl-cell mdl-cell--3-col">
		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label" style="padding: 0;">
      <input class="" name="RP_iptHoraFin" id="RP_iptHoraFin" type="text" value="{{ rsRetencion['proveedor'] }}">
      <span class="mdl-textfield__error RP_iptHoraFin">Ingrese hora fin</span>
    </div>
  </div>

	<div class="mdl-cell mdl-cell--12-col">
		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <textarea class="mdl-textfield__input" name="RP_iptMotivo" id="RP_iptMotivo" rows="3"></textarea>
      <label class="mdl-textfield__label" for="RP_iptMotivo">Motivo de pedido</label>
      <span class="mdl-textfield__error RP_iptMotivo">Ingrese el motivo del pedido</span>
    </div>
	</div>
</form>