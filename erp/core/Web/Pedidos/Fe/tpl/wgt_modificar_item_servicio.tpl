<form class="mdl-grid mdl-form-_ext" name="frm" id="MS_frmOrdenServicioActualizarItem" action="/pedidos/wsg/procesos-modificar-orden-servicio/actualizar-item-servicio" method="post">
    <input type="hidden" name="MS_iptIdItemEdit" value="{{ idItem }}">
    <input type="hidden" name="MS_iptIdCentroCostoEdit" id="MS_iptIdCentroCostoEdit" value="{{ rsCentroCosto['id'] }}">
 
      <div class="mdl-cell mdl-cell--12-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="MS_iptNombreServicioEdit" id="MS_iptNombreServicioEdit" type="text" value="{{ itemServicio['sed_itm_nombre'] }}">
          <label class="mdl-textfield__label" for="MS_iptNombreServicioEdit">Servicio</label>
          <span class="mdl-textfield__error">Ingrese el servicio</span>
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
          <input class="mdl-textfield__input" name="MS_iptCostoEstimadoEdit" id="MS_iptCostoEstimadoEdit" type="text" value="{{ itemServicio['sed_itm_precio_estimado'] }}">
          <label class="mdl-textfield__label" for="MS_iptCostoEstimadoEdit">Costo estimado</label>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--12-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">            
          <textarea class="mdl-textfield__input" type="text" rows= "3"  name="MS_iptComentarioEdit" id="MS_iptComentarioEdit" >{{ itemServicio['sed_comentario'] }}</textarea>
          <label class="mdl-textfield__label" for="MS_iptComentarioEdit">Comentario adicional</label>
          <span class="mdl-textfield__error">Ingrese el comentario</span>
        </div>
      </div>
</form>
