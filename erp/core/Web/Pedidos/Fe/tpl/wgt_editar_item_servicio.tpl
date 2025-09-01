<form class="mdl-grid mdl-form-_ext" name="frm" id="OA_frmOrdenServicioActualizarItem" action="/pedidos/wsg/procesos-orden-servicio/actualizar-item-servicio" method="post">    
    <input type="hidden" name="OS_iptIdItemEdit" value="{{ idItem }}">
    <input type="hidden" name="OS_iptIdCentroCostoEdit" id="OS_iptIdCentroCostoEdit" value="{{ rsCentroCosto['id'] }}">
      <div class="mdl-cell mdl-cell--4-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="OS_iptTipoEdit" id="OS_iptTipoEdit">
            <option value="0">Seleccione...</option>
          {% for rsTipo in rsServicioTipos %}
            <option value="{{ rsTipo['set_id'] }}"{% if rsTipo['set_id'] == itemServicio['tipo'] %} selected="selected"{% endif %}>{{ rsTipo['set_nombre'] }}</option>
          {% endfor %}
          </select>
          <label class="mdl-textfield__label" for="OS_iptTipoEdit">Tipo de servicio</label>
          <span class="mdl-textfield__error">Seleccione un tipo</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--8-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="OS_iptNombreServicioEdit" id="OS_iptNombreServicioEdit" type="text" value="{{ itemServicio['nombre_servicio'] }}">
          <label class="mdl-textfield__label" for="OS_iptNombreServicioEdit">Servicio</label>
          <span class="mdl-textfield__error">Ingrese el servicio</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--8-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="OS_iptCentroCostoEdit" id="OS_iptCentroCostoEdit" type="text" value="{% if rsCentroCosto['codigo'] != '' %}{{ rsCentroCosto['codigo'] }} - {{ rsCentroCosto['descripcion'] }}{% endif %}">
          <label class="mdl-textfield__label" for="OS_iptCentroCostoEdit">Centro de costo</label>
          <span class="mdl-textfield__error">Seleccione un centro de costo</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--4-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="OS_iptCostoEstimadoEdit" id="OS_iptCostoEstimadoEdit" type="text" value="{{ itemServicio['precio_estimado'] }}">
          <label class="mdl-textfield__label" for="OS_iptCostoEstimadoEdit">Costo estimado</label>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--12-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">            
          <textarea class="mdl-textfield__input" type="text" rows= "3"  name="OS_iptComentarioEdit" id="OS_iptComentarioEdit" >{{ itemServicio['comentario'] }}</textarea>
          <label class="mdl-textfield__label" for="OS_iptComentarioEdit">Comentario adicional</label>
          <span class="mdl-textfield__error">Ingrese el comentario</span>
        </div>
      </div>
</form>
