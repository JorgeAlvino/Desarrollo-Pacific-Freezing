<form class="mdl-grid mdl-form-_ext" name="frm" id="SE_frmOrdenSolicitudEfectivoActualizarItem" action="/solicitudes/wsg/procesos-orden-solicitud-efectivo/actualizar-item-solicitud-efectivo" method="post">    
  <input type="hidden" name="SE_iptIdItemEdit" value="{{ idItem }}">
  <input type="hidden" name="SE_iptIdCentroCostoEdit" id="SE_iptIdCentroCostoEdit" value="{{ rsCentroCosto['id'] }}">

  <div class="mdl-cell mdl-cell--4-col">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <select class="mdl-textfield__input" name="SE_iptTipoEdit" id="SE_iptTipoEdit">
        <option value="0">Seleccione...</option>
      {% for rsTipo in rsTipoMoneda %}
        <option value="{{ rsTipo['tim_id'] }}"{% if rsTipo['tim_id'] == itemSolicitudEfectivo['tipo_moneda'] %} selected="selected"{% endif %}>{{ rsTipo['tim_descripcion'] }}</option>
      {% endfor %}
      </select>
      <label class="mdl-textfield__label" for="SE_iptTipoEdit">Tipo de moneda</label>
      <span class="mdl-textfield__error">Seleccione un tipo</span>
    </div>
  </div>

  <div class="mdl-cell mdl-cell--8-col">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <input class="mdl-textfield__input" name="SE_iptMotivoEdit" id="SE_iptMotivoEdit" type="text" value="{{ itemSolicitudEfectivo['motivo'] }}">
      <label class="mdl-textfield__label" for="SE_iptMotivoEdit">Servicio</label>
      <span class="mdl-textfield__error">Ingrese el motivo</span>
    </div>
  </div>

  <div class="mdl-cell mdl-cell--8-col">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <input class="mdl-textfield__input" name="SE_iptCentroCostoEdit" id="SE_iptCentroCostoEdit" type="text" value="{% if rsCentroCosto['codigo'] != '' %}{{ rsCentroCosto['codigo'] }} - {{ rsCentroCosto['descripcion'] }}{% endif %}">
      <label class="mdl-textfield__label" for="SE_iptCentroCostoEdit">Centro de costo</label>
      <span class="mdl-textfield__error">Seleccione un centro de costo</span>
    </div>
  </div>

  <div class="mdl-cell mdl-cell--4-col">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <input class="mdl-textfield__input" name="SE_iptMontoEdit" id="SE_iptMontoEdit" type="text" value="{{ itemSolicitudEfectivo['monto'] }}">
      <label class="mdl-textfield__label" for="SE_iptMontoEdit">Monto</label>
    </div>
  </div>

  <div class="mdl-cell mdl-cell--12-col">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">            
      <textarea class="mdl-textfield__input" type="text" rows= "2"  name="SE_iptComentarioEdit" id="SE_iptComentarioEdit" >{{ itemSolicitudEfectivo['comentario'] }}</textarea>
      <label class="mdl-textfield__label" for="SE_iptComentarioEdit">Comentario adicional</label>
      <span class="mdl-textfield__error">Ingrese el comentario</span>
    </div>
  </div>

</form>
