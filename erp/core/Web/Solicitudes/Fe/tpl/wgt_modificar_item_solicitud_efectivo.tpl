<form class="mdl-grid mdl-form-_ext" name="frm" id="MS_frmOrdenServicioActualizarItem" action="/solicitudes/wsg/procesos-modificar-orden-solicitud-efectivo/actualizar-item-solicitud-efectivo" method="post">
  <input type="hidden" name="MS_iptIdItemEdit" value="{{ idItem }}">
  <input type="hidden" name="MS_iptIdCentroCostoEdit" id="MS_iptIdCentroCostoEdit" value="{{ rsCentroCosto['id'] }}">
 
  <div class="mdl-cell mdl-cell--4-col">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <select class="mdl-textfield__input" name="MS_iptTipoEdit" id="MS_iptTipoEdit">
        <option value="0">Seleccione...</option>
      {% for rsTipo in rsTipoMoneda %}
        <option value="{{ rsTipo['tim_id'] }}"{% if rsTipo['selected'] == 1 %} selected="selected"{% endif %}>{{ rsTipo['tim_descripcion'] }}</option>
      {% endfor %}
      </select>
      <label class="mdl-textfield__label" for="MS_iptTipoEdit">Tipo de moneda</label>
      <span class="mdl-textfield__error">Seleccione un tipo</span>
    </div>
  </div>

  <div class="mdl-cell mdl-cell--8-col">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <input class="mdl-textfield__input" name="MS_iptMotivoEdit" id="MS_iptMotivoEdit" type="text" value="{{ itemSolicitudEfectivo['sod_motivo'] }}">
      <label class="mdl-textfield__label" for="MS_iptMotivoEdit">Motivo de la solicitud</label>
      <span class="mdl-textfield__error">Ingrese el motivo</span>
    </div>
  </div>

  <div class="mdl-cell mdl-cell--8-col">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <input class="mdl-textfield__input" name="MS_iptCentroCostoEdit" id="MS_iptCentroCostoEdit" type="text" value="{% if rsCentroCosto['codigo'] != '' %}{{ rsCentroCosto['codigo'] }} - {{ rsCentroCosto['descripcion'] }}{% endif %}">
      <label class="mdl-textfield__label" for="MS_iptCentroCostoEdit">Centro de costo</label>
      <span class="mdl-textfield__error">Seleccione un centro de costo</span>
    </div>
  </div>

  <div class="mdl-cell mdl-cell--4-col">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <input class="mdl-textfield__input" name="MS_iptMontoEdit" id="MS_iptMontoEdit" type="text" value="{{ itemSolicitudEfectivo['sod_item_precio'] }}">
      <label class="mdl-textfield__label" for="MS_iptMontoEdit">Monto de la solicitud</label>
      <span class="mdl-textfield__error">Ingrese el monto</span>
    </div>
  </div>

  <div class="mdl-cell mdl-cell--12-col">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">            
      <textarea class="mdl-textfield__input" type="text" rows= "3"  name="MS_iptComentarioEdit" id="MS_iptComentarioEdit" >{{ itemSolicitudEfectivo['sod_comentario'] }}</textarea>
      <label class="mdl-textfield__label" for="MS_iptComentarioEdit">Comentario adicional</label>
      <span class="mdl-textfield__error">Ingrese el comentario</span>
    </div>
  </div>
</form>
