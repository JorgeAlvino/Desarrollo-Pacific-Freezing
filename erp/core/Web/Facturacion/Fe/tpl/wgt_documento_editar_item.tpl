<form class="mdl-grid" name="frm" id="RD_frmEditarItemDocumento" action="/facturacion/wsg/procesos-modificar-documento/actualizar-item" method="POST">
  <input type="hidden" name="RD_iptIdItemEdit" id="RD_iptIdItemEdit" value="{{ rsFctDocumentoDetalle['dod_id'] }}" />
  <input type="hidden" name="RD_iptIdDocumentoEdit" id="RD_iptIdDocumentoEdit" value={{ rsFctDocumentoDetalle['dod_doc_id'] }} />
      <div class="mdl-cell mdl-cell--2-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptItemCodigoEdit" id="RD_iptItemCodigoEdit" type="text" value="{{ rsFctDocumentoDetalle['dod_art_codigo'] }}">
          <label class="mdl-textfield__label" for="RD_iptItemCodigoEdit">Código de Producto/Servicio</label>
          <span class="mdl-textfield__error">Seleccione el Código del producto/servicio</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--3-col">
        <input type="hidden" name="RD_iptItemIdCodigoSunatEdit" id="RD_iptItemIdCodigoSunatEdit" value="{{ rsFctDocumentoDetalle['dod_cps_id'] }}" />
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptItemCodigoSunatEdit" id="RD_iptItemCodigoSunatEdit" type="text" value="{{ rsFctDocumentoDetalle['dod_cps_codigo_producto_sunat'] }}">
          <label class="mdl-textfield__label" for="RD_iptItemCodigoSunatEdit">Cod. Producto/Servicio Sunat</label>
          <span class="mdl-textfield__error">Seleccione el Código de Sunat</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--7-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptItemProductoServicioEdit" id="RD_iptItemProductoServicioEdit" type="text" value="{{ rsFctDocumentoDetalle['dod_art_descripcion'] }}">
          <label class="mdl-textfield__label" for="RD_iptItemProductoServicioEdit">Descripción Producto/Servicio</label>
          <span class="mdl-textfield__error">Seleccione el Producto/Servicio</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--2-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="RD_iptItemUnidadMedidaEdit" id="RD_iptItemUnidadMedidaEdit">            
          {% for tipoUnidadMedida in rsTipoUnidadMedidaComercial %}
            <option value="{{ tipoUnidadMedida['tun_id'] }}" {%if rsFctDocumentoDetalle['dod_tun_id'] == tipoUnidadMedida['tun_id']%} selected="selected"{% endif %}>{{ tipoUnidadMedida['tun_descripcion'] }}</option>
          {% endfor %}
          </select>
          <label class="mdl-textfield__label" for="RD_iptItemUnidadMedidaEdit">Unidad de Medida</label>
          <span class="mdl-textfield__error">Seleccione el tipo de unidad de medida</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--2-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="RD_iptItemTipoAfectacionIgvEdit" id="RD_iptItemTipoAfectacionIgvEdit">                          
            <option value="0">Seleccione...</option>
          {% for tipoAfectacion in rsFctTipoAfectacionIgv %}
            <option value="{{ tipoAfectacion['tai_id'] }}" {% if rsFctDocumentoDetalle['dod_tai_id'] == tipoAfectacion['tai_id'] %} selected="selected"{% endif %}>{{ tipoAfectacion['tai_descripcion'] }}</option>
          {% endfor %}
          </select>
          <label class="mdl-textfield__label" for="RD_iptItemTipoAfectacionIgvEdit">Tipo Afectación IGV</label>
          <span class="mdl-textfield__error">Seleccione un valor</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--2-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptItemCantidadEdit" id="RD_iptItemCantidadEdit" type="text" value="{{ rsFctDocumentoDetalle['dod_cantidad'] }}">
          <label class="mdl-textfield__label" for="RD_iptItemCantidadEdit">Cantidad</label>
          <span class="mdl-textfield__error">Ingrese la cantidad</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--2-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptItemValorUnitarioEdit" id="RD_iptItemValorUnitarioEdit" type="text" placeholder="0.00" value="{{ rsFctDocumentoDetalle['dod_valor_unitario'] }}">
          <label class="mdl-textfield__label" for="RD_iptItemValorUnitarioEdit">Valor Unitario</label>
          <span class="mdl-textfield__error">Ingrese el valor</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--2-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptItemSubTotalEdit" id="RD_iptItemSubTotalEdit" type="text" placeholder="0.00" value="{{ rsFctDocumentoDetalle['dod_sub_total'] }}" readonly>
          <label class="mdl-textfield__label" for="RD_iptItemSubTotalEdit">Sub Total</label>
          <span class="mdl-textfield__error">Ingrese el sub total</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--2-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptItemTotalEdit" id="RD_iptItemTotalEdit" type="text" placeholder="0.00" value="{{ rsFctDocumentoDetalle['dod_total'] }}" readonly>
          <label class="mdl-textfield__label" for="RD_iptItemTotalEdit">Total Item</label>
          <span class="mdl-textfield__error">Ingrese el total del item</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--9-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptItemDetalleAdicionalEdit" id="RD_iptItemDetalleAdicionalEdit" type="text" value="{{ rsFctDocumentoDetalle['dod_adicional'] }}">
          <label class="mdl-textfield__label" for="RD_iptItemDetalleAdicionalEdit">Detalle adicional</label>
          <span class="mdl-textfield__error">Ingrese el detalle adicional</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--3-col mdl-typography--text-right mdl-cell--middle">        
        <input type="hidden" name="RD_iptItemIgvEdit" id="RD_iptItemIgvEdit" value="{{ rsFctDocumentoDetalle['dod_igv'] }}">
      </div>

</form>