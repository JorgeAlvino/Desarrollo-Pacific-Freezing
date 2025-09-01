<form class="mdl-grid" name="frm" id="RD_frmActualizarVistaDocumento" action="/facturacion/wsg/procesos-modificar-documento/actualizar-documento" method="post">
  <input type="hidden" name="RD_iptIdDocumento" id="RD_iptIdDocumento" value="{{ rsFctDocumento['doc_id'] }}" />
  <input type="hidden" name="RD_iptIdTipoDocumento" id="RD_iptIdTipoDocumento" value="{{ rsFctDocumento['tdd_id'] }}" />
  <input type="hidden" name="RD_iptIdCliente" id="RD_iptIdCliente" value="{{ rsFctDocumento['doc_cli_id'] }}" />
  <input type="hidden" name="RD_iptPlanCuenta" id="RD_iptPlanCuenta" value="{{ rsFctDocumento['pcn_id'] }}" />
  <input type="hidden" name="RD_iptDocumentoAfectado" id="RD_iptDocumentoAfectado" value="{{ rsFctDocumentoAfectado['doc_id'] }}" />
  <div class="mdl-cell mdl-cell--12-col">    
    <h4>
      Modificación de Documento Electrónico | {{ rsFctDocumento['tdd_nombre'] }}
    </h4>
  </div>

  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
    <div class="mdl-grid">
      
      <div class="mdl-cell mdl-cell--4-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="RD_iptNroSerie" id="RD_iptNroSerie" disabled>                          
          {% for serie in rsFctDocumentoSerie %}  
            <option value="{{ serie['dos_id'] }}"{% if rsFctDocumento['doc_dos_id'] == serie['dos_id'] %} selected{% endif %}>{{ serie['dos_serie'] }}</option>
          {% endfor %}
          </select>
          <label class="mdl-textfield__label" for="RD_iptNroSerie">Nro Serie</label>
          <span class="mdl-textfield__error">Seleccione el nro de serie</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--4-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="RD_iptMoneda" id="RD_iptMoneda">                          
          {% for tipoMoneda in rsFctTipoMoneda %}
            <option value="{{ tipoMoneda['tim_id'] }}"{% if rsFctDocumento['doc_tim_id'] == tipoMoneda['tim_id'] %} selected{% endif %}>{{ tipoMoneda['tim_descripcion'] }}</option>
          {% endfor %}
          </select>
          <label class="mdl-textfield__label" for="RD_iptMoneda">Moneda</label>
          <span class="mdl-textfield__error">Seleccione la moneda</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--4-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptTipoCambio" id="RD_iptTipoCambio" type="text" value="{{ rsFctDocumento['doc_tipo_cambio'] }}">
          <label class="mdl-textfield__label" for="RD_iptTipoCambio">Tipo cambio</label>
          <span class="mdl-textfield__error">Ingrese tipo cambio</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--5-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="RD_iptClasificacion" id="RD_iptClasificacion">                          
            <option value="1">Seleccione</option>
          </select>
          <label class="mdl-textfield__label" for="RD_iptClasificacion">Clasificación</label>
          <span class="mdl-textfield__error">Seleccione la clasificación</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--7-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptPlanCuentaNombre" id="RD_iptPlanCuentaNombre" type="text" value="{% if rsFctDocumento['pcn_id'] != '' %}{{ rsFctDocumento['pcn_codigo']}} - {{ rsFctDocumento['pcn_descripcion']}}{% endif %}">
          <label class="mdl-textfield__label" for="RD_iptPlanCuentaNombre">Plan Cuenta</label>
          <span class="mdl-textfield__error">Seleccione el plan cuenta</span>
        </div>
      </div>

    </div>
  </div>
  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
    <div class="mdl-grid">
      
      <div class="mdl-cell mdl-cell--4-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="RD_iptTipoNotaCredito" id="RD_iptTipoNotaCredito">                          
            <option value="0">Seleccione...</option>
          {% for tipoNotaCredito in rsFctTipoNotaCredito %}
            <option value="{{ tipoNotaCredito['tnc_id'] }}" {% if tipoNotaCredito['tnc_id'] == rsFctDocumento['doc_tnc_id'] %} selected{% endif %}>{{ tipoNotaCredito['tnc_descripcion'] }}</option>
          {% endfor %}
          </select>
          <label class="mdl-textfield__label" for="RD_iptTipoNotaCredito">Tipo Nota Crédito*</label>
          <span class="mdl-textfield__error">Seleccione el tipo</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--8-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptDocumentoSerie" id="RD_iptDocumentoSerie" type="text" value="{% if rsFctDocumentoAfectado != '' %}{{ rsFctDocumentoAfectado['doc_serie_codigo'] }}: {{ rsFctDocumentoAfectado['doc_cli_nombre'] }} - {{ rsFctDocumentoAfectado['doc_cli_nro_documento'] }}{% endif %}">
          <label class="mdl-textfield__label" for="RD_iptDocumentoSerie">Documento a modificar*</label>
          <span class="mdl-textfield__error">Seleccione documento a modificar</span>
        </div>
      </div>
      
      <div class="mdl-cell mdl-cell--10-col">
      {% if rsFctDocumento != '' %}      
        <p><strong>Documento:</strong> <span id="RD_cntDocumentoSerie">{{ rsFctDocumentoAfectado['doc_serie_codigo'] }}</span></p>
        <p><strong>Cliente:</strong> <span id="RD_cntDocumentoCliente">{{ rsFctDocumentoAfectado['doc_cli_nombre'] }} - {{ rsFctDocumentoAfectado['doc_cli_nro_documento'] }}</span></p>
        <p><strong>Monto:</strong> <span id="RD_cntDocumentoMonto">{{ rsFctDocumentoAfectado['doc_total'] }}</span></p>
      {% else %}
        <p><strong>Documento:</strong> <span id="RD_cntDocumentoSerie"></span></p>
        <p><strong>Cliente:</strong> <span id="RD_cntDocumentoCliente"></span></p>
        <p><strong>Monto:</strong> <span id="RD_cntDocumentoMonto"></span></p>
      {% endif %}
      </div>
      
      <div class="mdl-cell mdl-cell--2-col mdl-typography--text-right">
        <button class="mdl-button mdl-js-button mdl-button--icon mdl-button--colored" id="RD_btnViewDocumento"><i class="material-icons">pageview</i></button>
      </div>

    </div>
  </div>

	<div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
	  <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--2-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptItemCodigo" id="RD_iptItemCodigo" type="text">
          <label class="mdl-textfield__label" for="RD_iptItemCodigo">Cod. Producto/Servicio</label>
          <span class="mdl-textfield__error">Seleccione el Código del producto/servicio</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--3-col">
        <input type="hidden" name="RD_iptItemIdCodigoSunat" id="RD_iptItemIdCodigoSunat" value="" />
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptItemCodigoSunat" id="RD_iptItemCodigoSunat" type="text">
          <label class="mdl-textfield__label" for="RD_iptItemCodigoSunat">Cod. Producto/Servicio Sunat</label>
          <span class="mdl-textfield__error">Seleccione el Código de Sunat</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--7-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptItemProductoServicio" id="RD_iptItemProductoServicio" type="text">
          <label class="mdl-textfield__label" for="RD_iptItemProductoServicio">Descripción Producto/Servicio*</label>
          <span class="mdl-textfield__error">Seleccione el Producto/Servicio</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--2-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="RD_iptItemUnidadMedida" id="RD_iptItemUnidadMedida">            
          {% for tipoUnidadMedida in rsTipoUnidadMedidaComercial %}
            <option value="{{ tipoUnidadMedida['tun_id'] }}">{{ tipoUnidadMedida['tun_descripcion'] }}</option>
          {% endfor %}
          </select>
          <label class="mdl-textfield__label" for="RD_iptItemUnidadMedida">Unidad de Medida*</label>
          <span class="mdl-textfield__error">Seleccione el tipo de unidad de medida</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--2-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="RD_iptItemTipoAfectacionIgv" id="RD_iptItemTipoAfectacionIgv">                          
            <option value="0">Seleccione...</option>
          {% for tipoAfectacion in rsFctTipoAfectacionIgv %}
            <option value="{{ tipoAfectacion['tai_id'] }}">{{ tipoAfectacion['tai_descripcion'] }}</option>
          {% endfor %}
          </select>
          <label class="mdl-textfield__label" for="RD_iptItemTipoAfectacionIgv">Tipo Afectación IGV*</label>
          <span class="mdl-textfield__error">Seleccione un valor</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--2-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptItemCantidad" id="RD_iptItemCantidad" type="text" value="1">
          <label class="mdl-textfield__label" for="RD_iptItemCantidad">Cantidad*</label>
          <span class="mdl-textfield__error">Ingrese la cantidad</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--2-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptItemValorUnitario" id="RD_iptItemValorUnitario" type="text" placeholder="0.00">
          <label class="mdl-textfield__label" for="RD_iptItemValorUnitario">Valor Unitario*</label>
          <span class="mdl-textfield__error">Ingrese el valor</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--2-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptItemSubTotal" id="RD_iptItemSubTotal" type="text" placeholder="0.00" readonly>
          <label class="mdl-textfield__label" for="RD_iptItemSubTotal">Sub Total*</label>
          <span class="mdl-textfield__error">Ingrese el sub total</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--2-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptItemTotal" id="RD_iptItemTotal" type="text" placeholder="0.00" readonly>
          <label class="mdl-textfield__label" for="RD_iptItemTotal">Total Item*</label>
          <span class="mdl-textfield__error">Ingrese el total del item</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--9-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptItemDetalleAdicional" id="RD_iptItemDetalleAdicional" type="text">
          <label class="mdl-textfield__label" for="RD_iptItemDetalleAdicional">Detalle adicional</label>
          <span class="mdl-textfield__error">Ingrese el detalle adicional</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--3-col mdl-typography--text-right mdl-cell--middle">
        <button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored" id="RD_btnAgregarItem"> <i class="material-icons">add_box</i> Agregar Item</button>
        <input type="hidden" name="RD_iptItemIgv" id="RD_iptItemIgv" value="0">
      </div>

		</div>
	</div>

  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
    <div class="mdl-grid mdl-grid--no-margin_ext">
      <div class="mdl-cell mdl-cell--12-col" id="RD_contentListadoItems">
      </div>
    </div>
  </div>

  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--6-col mdl-typography--text-right">
        <p><strong><small>Gravadas:</small></strong><h5 id="RD_cntTotalGravadas">{% if rsFctDocumento['doc_total_gravadas'] != '' %}{{ rsFctDocumento['doc_total_gravadas'] }}{% else %}0.00{% endif %}</h5></p>
      </div>
      <div class="mdl-cell mdl-cell--6-col mdl-typography--text-right">
        <p><strong><small>Inafectas:</small></strong><h5 id="RD_cntTotalInafectas">{% if rsFctDocumento['doc_total_inafectas'] != '' %}{{ rsFctDocumento['doc_total_inafectas'] }}{% else %}0.00{% endif %}</h5></p>
      </div>
      <div class="mdl-cell mdl-cell--6-col mdl-typography--text-right">
        <p><strong><small>Exoneradas:</small></strong><h5 id="RD_cntTotalExoneradas">{% if rsFctDocumento['doc_total_exoneradas'] != '' %}{{ rsFctDocumento['doc_total_exoneradas'] }}{% else %}0.00{% endif %}</h5></p>
      </div>
      <div class="mdl-cell mdl-cell--6-col mdl-typography--text-right">
        <p><strong><small>Gratuitas:</small></strong><h5 id="RD_cntTotalGratuitas">{% if rsFctDocumento['doc_total_gratuitas'] != '' %}{{ rsFctDocumento['doc_total_gratuitas'] }}{% else %}0.00{% endif %}</h5></p>
      </div>
      
      <div class="mdl-cell mdl-cell--12-col mdl-typography--text-right">
        <p><strong><small>IGV {{ procentajeIGV }}%:</small></strong><h5 id="RD_cntTotalIgv">{% if rsFctDocumento['doc_igv'] != '' %}{{ rsFctDocumento['doc_igv'] }}{% else %}0.00{% endif %}</h5></p>
      </div>
    </div>
  </div>

  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
    <div class="mdl-grid">
      
      <div class="mdl-cell mdl-cell--6-col mdl-typography--text-right">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptDescuento" id="RD_iptDescuento" type="text" value="{{ rsFctDocumento['doc_dscto_procentaje'] }}">
          <label class="mdl-textfield__label" for="RD_iptDescuento">% Descuento</label>
          <span class="mdl-textfield__error">Ingrese procentaje de descuento</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--6-col mdl-typography--text-right">
        <p><strong><small>Total Dscto:</small></strong><h5 id="RD_cntTotalDescuento">{% if rsFctDocumento['doc_dscto_total'] != '' %}{{ rsFctDocumento['doc_dscto_total'] }}{% else %}0.00{% endif %}</h5></p>
      </div>
      
      <div class="mdl-cell mdl-cell--6-col mdl-typography--text-right">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptOtrosCargos" id="RD_iptOtrosCargos" type="text" value="{{ rsFctDocumento['doc_otros_cargos'] }}">
          <label class="mdl-textfield__label" for="RD_iptOtrosCargos">Otros Cargos</label>
          <span class="mdl-textfield__error">Ingrese otros Cargos</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--6-col mdl-typography--text-right">
        <p><strong><small>Total:</small></strong><h4 id="RD_cntTotalDocumento">{% if rsFctDocumento['doc_total'] != '' %}{{ rsFctDocumento['doc_total'] }}{% else %}0.00{% endif %}</h4></p>
      </div>
    </div>
  </div>

  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
    <div class="mdl-grid mdl-grid--no-margin_ext">
      <div class="mdl-cell mdl-cell--6-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <textarea class="mdl-textfield__input" type="text" rows= "3"  name="RD_iptTotalLetras" id="RD_iptTotalLetras" readonly="readonly">{{ rsFctDocumento['doc_total_letra'] }}</textarea>
          <label class="mdl-textfield__label" for="RD_iptTotalLetras">Monto en letras</label>
          <span class="mdl-textfield__error">Ingrese el monto en letras</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--6-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <textarea class="mdl-textfield__input" type="text" rows= "3"  name="RD_iptObservaciones" id="RD_iptObservaciones" >{{ rsFctDocumento['doc_observacion'] }}</textarea>
          <label class="mdl-textfield__label" for="RD_iptObservaciones">Observaciones</label>
          <span class="mdl-textfield__error">Ingrese las observaciones</span>
        </div>
      </div>
      
      <div class="mdl-cell mdl-cell--12-col mdl-typography--text-right mdl-cell--middle">
        <button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--raised" id="RD_btnCancelar"> <i class="material-icons">undo</i> Cancelar edición</button>
        <button type="submit" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--raised mdl-button--accent" id="RD_btnVistaDocumento"> <i class="material-icons">pageview</i> Actualizar y ver documento</button>        
      </div>

    </div>
  </div>

</form>

<script type="text/javascript" charset="utf-8">

  var _idDocumento = {{ rsFctDocumento['doc_id'] }};

  var startPage = function(){

    var dataSourceByPlanCuenta = new kendo.data.DataSource({
      serverFiltering: true,
      transport: {
        read: {
          url: "/facturacion/ws/lista-plan-cuenta-identificador/",
          dataType: "jsonp"
        },
        parameterMap: function (op) {            
          return { campo: op.filter.filters[0].field, valor: op.filter.filters[0].value };
        }
      }
    });

    var _WGT_RD_iptPlanCuenta = $("#RD_iptPlanCuentaNombre").kendoAutoComplete({
      dataSource: dataSourceByPlanCuenta,
      minLength: 4,
      dataTextField: "codigo_cuenta",
      headerTemplate: '<div class="dropdown-header k-widget k-header">' +
                                '<span>Código</span>' +
                                '<span>Cuenta</span>' +
                            '</div><div class="noDataMessage">No se ha encontrado la cuenta</div>',
      template: '<span class="k-state-default"><p>#: data.codigo #</p></span>' +
                  '<span class="k-state-default"><p>#: data.cuenta #</p></span>',
      select: function(e){
        var itemSelected = this.dataItem(e.item.index());          
        //enviarID
        $('#RD_iptPlanCuenta').val(itemSelected['id'])
      },
      dataBound: function() {
        var noItems = this.list.find(".noDataMessage");

        if (!this.dataSource.view()[0]) {
          noItems.show();
          this.popup.open();
        } else {
          noItems.hide();
        }
      },
      open: function(e) {
        //vaciar datos
      },
      close: function(e) {
        var widget = e.sender;

        if (!widget.shouldClose && !this.dataSource.view()[0]) {
          e.preventDefault();
        }
      }
    }).data("kendoAutoComplete");
      
    _WGT_RD_iptPlanCuenta.element.on("blur", function() {
      _WGT_RD_iptPlanCuenta.shouldClose = true;
      _WGT_RD_iptPlanCuenta.close();
      _WGT_RD_iptPlanCuenta.shouldClose = false;
    });

    var dataSourceByDocumento = new kendo.data.DataSource({
      serverFiltering: true,
      transport: {
        read: {
          url: "/facturacion/ws/lista-documento-identificador/" + $('#RD_iptNroSerie').val() + '/' + $('#RD_iptMoneda').val() + '/',
          dataType: "jsonp"
        },
        parameterMap: function (op) {            
          return { campo: op.filter.filters[0].field, valor: op.filter.filters[0].value };
        }
      }
    });

    var _WGT_RD_iptDocumento = $("#RD_iptDocumentoSerie").kendoAutoComplete({
      dataSource: dataSourceByDocumento,
      minLength: 4,
      dataTextField: "documento_cliente",
      headerTemplate: '<div class="dropdown-header k-widget k-header">' +
                                '<span>Documento</span>' +
                                '<span>Cliente</span>' +
                            '</div><div class="noDataMessage">No se ha encontrado el documento</div>',
      template: '<span class="k-state-default"><p>#: data.documento #</p></span>' +
                  '<span class="k-state-default"><p>#: data.cliente #</p></span>',
      select: function(e){
        var itemSelected = this.dataItem(e.item.index());          
        //enviarID
        $('#RD_iptDocumentoAfectado').val(itemSelected['id']);
        $('#RD_cntDocumentoSerie').html(itemSelected['documento']);
        $('#RD_cntDocumentoCliente').html(itemSelected['cliente']);
        $('#RD_cntDocumentoMonto').html(itemSelected['total']);
      },
      dataBound: function() {
        var noItems = this.list.find(".noDataMessage");

        if (!this.dataSource.view()[0]) {
          noItems.show();
          this.popup.open();
        } else {
          noItems.hide();
        }
      },
      open: function(e) {
        //vaciar datos
        $('#RD_iptDocumentoAfectado').val('');
        $('#RD_cntDocumentoSerie').html('');
        $('#RD_cntDocumentoCliente').html('');
        $('#RD_cntDocumentoMonto').html('');
      },
      close: function(e) {
        var widget = e.sender;

        if (!widget.shouldClose && !this.dataSource.view()[0]) {
          e.preventDefault();
        }
      }
    }).data("kendoAutoComplete");
      
    _WGT_RD_iptPlanCuenta.element.on("blur", function() {
      _WGT_RD_iptPlanCuenta.shouldClose = true;
      _WGT_RD_iptPlanCuenta.close();
      _WGT_RD_iptPlanCuenta.shouldClose = false;
    });

    //códigos de productos Sunat
    var dataSourceByCodigoSunat = new kendo.data.DataSource({
      serverFiltering: true,
      transport: {
        read: {
          url: "/facturacion/ws/lista-codigo-sunat-identificador/",
          dataType: "jsonp"
        },
        parameterMap: function (op) {            
          return { campo: op.filter.filters[0].field, valor: op.filter.filters[0].value };
        }
      }
    });

    var _WGT_RD_iptCodigoSunat = $("#RD_iptItemCodigoSunat").kendoAutoComplete({
      dataSource: dataSourceByCodigoSunat,
      minLength: 4,
      dataTextField: "codigo_descripcion",
      headerTemplate: '<div class="dropdown-header k-widget k-header">' +
                                '<span>Código</span>' +
                                '<span>Descripción</span>' +
                            '</div><div class="noDataMessage">No se ha encontrado el código</div>',
      template: '<span class="k-state-default"><p>#: data.codigo #</p></span>' +
                  '<span class="k-state-default"><p>#: data.descripcion #</p></span>',
      select: function(e){
        var itemSelected = this.dataItem(e.item.index());          
        //enviarID
        $('#RD_iptItemIdCodigoSunat').val(itemSelected['id']);
      },
      dataBound: function() {
        var noItems = this.list.find(".noDataMessage");

        if (!this.dataSource.view()[0]) {
          noItems.show();
          this.popup.open();
        } else {
          noItems.hide();
        }
      },
      open: function(e) {
        //vaciar datos
        $('#RD_iptItemIdCodigoSunat').val('');
      },
      close: function(e) {
        var widget = e.sender;

        if (!widget.shouldClose && !this.dataSource.view()[0]) {
          e.preventDefault();
        }
      }
    }).data("kendoAutoComplete");
      
    _WGT_RD_iptCodigoSunat.element.on("blur", function() {
      _WGT_RD_iptCodigoSunat.shouldClose = true;
      _WGT_RD_iptCodigoSunat.close();
      _WGT_RD_iptCodigoSunat.shouldClose = false;
    });
    
    loadContentDetalle();
    //obtenerCalculosTotales();
  
    //calcular
    $('#RD_iptItemValorUnitario, #RD_iptItemTipoAfectacionIgv, #RD_iptItemCantidad').change(function(){
      //console.log($(this).val());
      obtenerCalculosItem();

    });

    //calcular Editar
    $(document).on('change', '#RD_iptItemValorUnitarioEdit, #RD_iptItemTipoAfectacionIgvEdit, #RD_iptItemCantidadEdit', function(){
      obtenerCalculosItemEdit();
    });

    $('#RD_btnEditCliente').click(function (e){
      e.preventDefault();

      MainDialog({
        tipo: 'prompt',
        titulo: 'Agregar Cliente',
        tipoContenido: 'ajax',
        idDialog: '#BP_DialogPromptMedium',
        contenido: {
          url: '/facturacion/ws/configuracion-editar-cliente',
          datos: {idDocumento: $('#RD_iptIdDocumento').val(), idCliente: $('#RD_iptIdCliente').val()},
          success: function(){
            UpdateMDL();              
          },
          frmAjx: {
            idFrm: '#RD_frmAgregarCliente',
            success: function (data){
              if(data.status == 1)
              {
                if(data.error.RD_iptEmpresaPersona !== undefined && data.error.RD_iptEmpresaPersona != '')
                {
                  SetErrMDL('#RD_iptEmpresaPersona', false);
                }
                if(data.error.RD_iptTipoDocumentoIdentidad !== undefined && data.error.RD_iptTipoDocumentoIdentidad != '')                  
                {
                  SetErrMDL('#RD_iptTipoDocumentoIdentidad', false);
                }
                if(data.error.RD_iptNroDocumentoIdentidad !== undefined && data.error.RD_iptNroDocumentoIdentidad != '')
                {
                  SetErrMDL('#RD_iptNroDocumentoIdentidad', false);
                }
                if(data.error.RD_iptEmail !== undefined && data.error.RD_iptEmail != '')
                {
                  SetErrMDL('#RD_iptEmail', false);
                }
                if(data.error.RD_iptDireccion !== undefined && data.error.RD_iptDireccion != '')
                {
                  SetErrMDL('#RD_iptDireccion', false);
                }
              }

              if(data.status == 2)
              {
                if(data.type == 2)
                {
                  SetValMDL('#RD_iptCliente', data.data.cliente, true);
                  SetValMDL('#RD_iptIdCliente', data.data.id, false);
                  console
                }
              }
            }
          }
        },
        botones: {
          aceptar: {
            idAceptar: '#BP_btnDialogPromptMediumActualizar',
            texto: 'Guardar',
            visible: true
          },
          cancelar: {
            idCancelar: '#BP_btnDialogPromptMediumCancelar',
            texto: 'Cerrar'
          }
        }
      });
    });

    $('#RD_btnAgregarItem').click(function (e){
      e.preventDefault();

      $.ajax({
        method: 'POST',
        url: '/facturacion/wsg/procesos-modificar-documento/agregar-item-documento',
        data: {RD_iptIdDocumento: $('#RD_iptIdDocumento').val(),
               RD_iptItemCodigo: $('#RD_iptItemCodigo').val(),
               RD_iptItemIdCodigoSunat: $('#RD_iptItemIdCodigoSunat').val(),
               RD_iptItemProductoServicio: $('#RD_iptItemProductoServicio').val(),
               RD_iptItemUnidadMedida: $('#RD_iptItemUnidadMedida').val(),
               RD_iptItemTipoAfectacionIgv: $('#RD_iptItemTipoAfectacionIgv').val(),
               RD_iptItemCantidad: $('#RD_iptItemCantidad').val(),
               RD_iptItemValorUnitario: $('#RD_iptItemValorUnitario').val(),
               RD_iptItemSubTotal: $('#RD_iptItemSubTotal').val(),
               RD_iptItemTotal: $('#RD_iptItemTotal').val(),
               RD_iptItemIgv: $('#RD_iptItemIgv').val(),
               RD_iptItemDetalleAdicional: $('#RD_iptItemDetalleAdicional').val()
        }
      })
      .done(function(jsn){
        console.log(jsn);
        /*var rsp = $.parseJSON(jsn);
        console.log(rsp);*/
        if(jsn.status == 1)
        {
          if(jsn.error.RD_iptItemCodigoSunat !== undefined && jsn.error.RD_iptItemCodigoSunat != '')
          {
            SetErrMDL('#RD_iptItemCodigoSunat', true);
          }
          if(jsn.error.RD_iptItemProductoServicio !== undefined && jsn.error.RD_iptItemProductoServicio != '')
          {
            SetErrMDL('#RD_iptItemProductoServicio', false);
          }
          if(jsn.error.RD_iptItemTipoAfectacionIgv !== undefined && jsn.error.RD_iptItemTipoAfectacionIgv != '')
          {
            SetErrMDL('#RD_iptItemTipoAfectacionIgv', false);
          }
          if(jsn.error.RD_iptItemUnidadMedida !== undefined && jsn.error.RD_iptItemUnidadMedida != '')
          {
            SetErrMDL('#RD_iptItemUnidadMedida', false);
          }
          if(jsn.error.RD_iptItemCantidad !== undefined && jsn.error.RD_iptItemCantidad != '')
          {
            SetErrMDL('#RD_iptItemCantidad', false);
          }
          if(jsn.error.RD_iptItemValorUnitario !== undefined && jsn.error.RD_iptItemValorUnitario != '')
          {
            SetErrMDL('#RD_iptItemValorUnitario', false);
          }
        }
        else if(jsn.status == 2)
        {
          RtrMDL('#RD_iptItemCodigo', false);
          RtrMDL('#RD_iptItemCodigoSunat', true);
          RtrMDL('#RD_iptItemProductoServicio', false);
          //RtrMDL('#RD_iptItemTipoAfectacionIgv', false);
          RtrMDL('#RD_iptItemUnidadMedida', false);
          RtrMDL('#RD_iptItemCantidad', false);
          RtrMDL('#RD_iptItemValorUnitario', false);
          RtrMDL('#RD_iptItemSubTotal', false);
          RtrMDL('#RD_iptItemTotal', false);
          RtrMDL('#RD_iptItemIgv', false);
          RtrMDL('#RD_iptItemDetalleAdicional', false);
          loadContentDetalle();
          obtenerCalculosTotales();
        }

      });
    });

    $('#RD_iptDescuento').change(function(){
      $.ajax({
        method: 'POST',
        url: '/facturacion/wsg/procesos-modificar-documento/agregar-dscto-total',
        data: {
          RD_iptDescuento: $('#RD_iptDescuento').val(),
          RD_iptIdDocumento: _idDocumento
        }
      })
      .done(function(jsn){

        if(jsn.status == 2)
        {
          obtenerCalculosTotales();
        }

      });
    });

    $('#RD_iptOtrosCargos').change(function(){
      $.ajax({
        method: 'POST',
        url: '/facturacion/wsg/procesos-modificar-documento/agregar-otros-cargos',
        data: {
          RD_iptOtrosCargos: $('#RD_iptOtrosCargos').val(),
          RD_iptIdDocumento: _idDocumento
        }
      })
      .done(function(jsn){

        if(jsn.status == 2)
        {
          obtenerCalculosTotales();
        }

      });
    });

    $('#RD_btnCancelar').click(function (e){
      e.preventDefault(e);
      location.href = '/#facturacion/listado-documento';
    });

    $('#RD_frmActualizarVistaDocumento').ajaxForm({
      dataType: 'json',
      success: function (data){
        if(data.status == 1)
        {

        }
        if (data.status == 2){
          location.href = '/#facturacion/revision-documento/' + _idDocumento;
        }
      }
    });

  }

  function loadContentDetalle()
  {
    $('#RD_contentListadoItems').load('/facturacion/wsg/procesos-modificar-documento/obtener-listado-items/', {idDocumento: _idDocumento}, function( response, status, xhr ){
      if ( status == "success" )
      { 
		    //$(document).on('click', '.RD_btnEditarItem', function(e){
		    $('.RD_btnEditarItem').click(function(e){
		      e.preventDefault();

		      var _idItem = $(this).data('item');

		      MainDialog({
		        tipo: 'prompt',
		        titulo: 'Editar item del documento',
		        tipoContenido: 'ajax',
		        idDialog: '#BP_DialogPromptXlarge',
		        contenido: {
		          url: '/facturacion/wsg/procesos-modificar-documento/editar-item',
		          datos: {RD_iptIdItem: _idItem, RD_iptIdDocumento: _idDocumento},
		          success: function(){
		            UpdateMDL();

						    //códigos de productos Sunat
						    var dataSourceByCodigoSunatEdit = new kendo.data.DataSource({
						      serverFiltering: true,
						      transport: {
						        read: {
						          url: "/facturacion/ws/lista-codigo-sunat-identificador/",
						          dataType: "jsonp"
						        },
						        parameterMap: function (op) {            
						          return { campo: op.filter.filters[0].field, valor: op.filter.filters[0].value };
						        }
						      }
						    });

						    var _WGT_RD_iptCodigoSunatEdit = $("#RD_iptItemCodigoSunatEdit").kendoAutoComplete({
						      dataSource: dataSourceByCodigoSunatEdit,
						      minLength: 4,
						      dataTextField: "codigo_descripcion",
						      headerTemplate: '<div class="dropdown-header k-widget k-header">' +
						                                '<span>Código</span>' +
						                                '<span>Descripción</span>' +
						                            '</div><div class="noDataMessage">No se ha encontrado el código</div>',
						      template: '<span class="k-state-default"><p>#: data.codigo #</p></span>' +
						                  '<span class="k-state-default"><p>#: data.descripcion #</p></span>',
						      select: function(e){
						        var itemSelected = this.dataItem(e.item.index());          
						        //enviarID
						        $('#RD_iptItemIdCodigoSunatEdit').val(itemSelected['id']);
						      },
						      dataBound: function() {
						        var noItems = this.list.find(".noDataMessage");

						        if (!this.dataSource.view()[0]) {
						          noItems.show();
						          this.popup.open();
						        } else {
						          noItems.hide();
						        }
						      },
						      open: function(e) {
						        //vaciar datos
						        $('#RD_iptItemIdCodigoSunatEdit').val('');
						      },
						      close: function(e) {
						        var widget = e.sender;

						        if (!widget.shouldClose && !this.dataSource.view()[0]) {
						          e.preventDefault();
						        }
						      }
						    }).data("kendoAutoComplete");
								      
						    _WGT_RD_iptCodigoSunatEdit.element.on("blur", function() {
						      _WGT_RD_iptCodigoSunatEdit.shouldClose = true;
						      _WGT_RD_iptCodigoSunatEdit.close();
						      _WGT_RD_iptCodigoSunatEdit.shouldClose = false;
						    });
		          },
		          frmAjx: {
		            idFrm: '#RD_frmEditarItemDocumento',
		            success: function (jsn){
		              if(jsn.status == 1)
		              {
					          if(jsn.error.RD_iptItemCodigoSunatEdit !== undefined && jsn.error.RD_iptItemCodigoSunatEdit != '')
					          {
					            SetErrMDL('#RD_iptItemCodigoSunatEdit', true);
					          }
		                if(jsn.error.RD_iptItemProductoServicioEdit !== undefined && jsn.error.RD_iptItemProductoServicioEdit != '')
		                {
		                  SetErrMDL('#RD_iptItemProductoServicioEdit', false);
		                }
		                if(jsn.error.RD_iptItemTipoAfectacionIgvEdit !== undefined && jsn.error.RD_iptItemTipoAfectacionIgvEdit != '')
		                {
		                  SetErrMDL('#RD_iptItemTipoAfectacionIgvEdit', false);
		                }
		                if(jsn.error.RD_iptItemUnidadMedidaEdit !== undefined && jsn.error.RD_iptItemUnidadMedidaEdit != '')
		                {
		                  SetErrMDL('#RD_iptItemUnidadMedidaEdit', false);
		                }
		                if(jsn.error.RD_iptItemCantidadEdit !== undefined && jsn.error.RD_iptItemCantidadEdit != '')
		                {
		                  SetErrMDL('#RD_iptItemCantidadEdit', false);
		                }
		                if(jsn.error.RD_iptItemValorUnitarioEdit !== undefined && jsn.error.RD_iptItemValorUnitarioEdit != '')
		                {
		                  SetErrMDL('#RD_iptItemValorUnitarioEdit', false);
		                }
		              }

		              if(jsn.status == 2)
		              {
		                loadContentDetalle();
		                obtenerCalculosTotales();
		              }
		            }
		          }
		        },
		        botones: {
		          aceptar: {
		            idAceptar: '#BP_btnDialogPromptXlargeActualizar',
		            texto: 'Actualizar',
		            visible: true
		          },
		          cancelar: {
		            idCancelar: '#BP_btnDialogPromptXlargeCancelar',
		            texto: 'Cerrar'
		          }
		        }
		      });
		    });

		    //$(document).on('click', '.RD_btnQuitarItem', function(e){
		    $('.RD_btnQuitarItem').click(function(e){
		      e.preventDefault();

		      var _idItem = $(this).data('item');

		      MainDialog({
		        tipo: 'confirm',
		        titulo: '¡Confirmar!',
		        contenido: 'Esta por eliminar el item: .¿Desea procesar la acción?',
		        idDialog: '#BP_DialogConfirm',
		        botones: {
		          aceptar: {
		            idAceptar: '#BP_btnDialogConfirmar',
		            click: function(){
		              $.ajax({
		                method: 'POST',
		                url: '/facturacion/wsg/procesos-modificar-documento/quitar-item',
		                data: {idItem: _idItem, idDocumento: _idDocumento}
		              })
		              .done(function(jsn){
		                loadContentDetalle();
		                obtenerCalculosTotales();
		              });
		            }
		          },
		          cancelar: {
		            idCancelar: '#BP_btnDialogCancelar'
		          }
		        }
		      });
		    });
    	}
    });
  }

  function obtenerCalculosItem()
  {
    var _RD_iptItemTipoAfectacionIgv = $('#RD_iptItemTipoAfectacionIgv').val();
    var _RD_iptItemCantidad = $('#RD_iptItemCantidad').val();
    var _RD_iptItemValorUnitario = $('#RD_iptItemValorUnitario').val();

    if((typeof _RD_iptItemTipoAfectacionIgv !== 'undefined' && _RD_iptItemTipoAfectacionIgv != '') && (typeof _RD_iptItemCantidad !== 'undefined' && _RD_iptItemCantidad != '') && (typeof _RD_iptItemValorUnitario !== 'undefined' && _RD_iptItemValorUnitario != ''))
    {
      $.ajax({
        method: 'POST',
        url: '/facturacion/wsg/procesos-registro-documento/calculos-item',
        data: {
          RD_iptItemTipoAfectacionIgv: _RD_iptItemTipoAfectacionIgv,
          RD_iptItemCantidad: _RD_iptItemCantidad,
          RD_iptItemValorUnitario: _RD_iptItemValorUnitario
        }
      })
      .done(function(jsn){

        if(jsn.status == 2)
        {
          SetValMDL('#RD_iptItemSubTotal', jsn.data.item_sub_total);
          SetValMDL('#RD_iptItemTotal', jsn.data.item_total);
          SetValMDL('#RD_iptItemIgv', jsn.data.item_igv);
        }
        else if (jsn.status == 1)
        {
          SetValMDL('#RD_iptItemSubTotal', '');
          SetValMDL('#RD_iptItemTotal', '');
          SetValMDL('#RD_iptItemIgv', '');
        }
      });
    }
    else
    {
      SetValMDL('#RD_iptItemSubTotal', '');
      SetValMDL('#RD_iptItemTotal', '');
      SetValMDL('#RD_iptItemIgv', '');
    }
  }

  function obtenerCalculosItemEdit()
  {
    var _RD_iptItemTipoAfectacionIgvEdit = $('#RD_iptItemTipoAfectacionIgvEdit').val();
    var _RD_iptItemCantidadEdit = $('#RD_iptItemCantidadEdit').val();
    var _RD_iptItemValorUnitarioEdit = $('#RD_iptItemValorUnitarioEdit').val();

    if((typeof _RD_iptItemTipoAfectacionIgvEdit !== 'undefined' && _RD_iptItemTipoAfectacionIgvEdit != '') && (typeof _RD_iptItemCantidadEdit !== 'undefined' && _RD_iptItemCantidadEdit != '') && (typeof _RD_iptItemValorUnitarioEdit !== 'undefined' && _RD_iptItemValorUnitarioEdit != ''))
    {
      $.ajax({
        method: 'POST',
        url: '/facturacion/wsg/procesos-modificar-documento/calculos-item-edit',
        data: {
          RD_iptItemTipoAfectacionIgvEdit: _RD_iptItemTipoAfectacionIgvEdit,
          RD_iptItemCantidadEdit: _RD_iptItemCantidadEdit,
          RD_iptItemValorUnitarioEdit: _RD_iptItemValorUnitarioEdit
        }
      })
      .done(function(jsn){

        if(jsn.status == 2)
        {
          SetValMDL('#RD_iptItemSubTotalEdit', jsn.data.item_sub_total);
          SetValMDL('#RD_iptItemTotalEdit', jsn.data.item_total);
          SetValMDL('#RD_iptItemIgvEdit', jsn.data.item_igv);
        }
        else if (jsn.status == 1)
        {
          SetValMDL('#RD_iptItemSubTotalEdit', '');
          SetValMDL('#RD_iptItemTotalEdit', '');
          SetValMDL('#RD_iptItemIgvEdit', '');
        }
      });
    }
    else
    {
      SetValMDL('#RD_iptItemSubTotalEdit', '');
      SetValMDL('#RD_iptItemTotalEdit', '');
      SetValMDL('#RD_iptItemIgvEdit', '');
    }
  }

  function obtenerCalculosTotales()
  {
    $.ajax({
      method: 'POST',
      url: '/facturacion/wsg/procesos-modificar-documento/obtener-calculos-totales',
      data: {idDocumento: _idDocumento}
    })
    .done(function(jsn){
      if(jsn.status == 2)
      {
        $('#RD_cntTotalExoneradas').html(jsn.data.operaciones_exoneradas);
        $('#RD_cntTotalInafectas').html(jsn.data.operaciones_inafectas);
        $('#RD_cntTotalGravadas').html(jsn.data.operaciones_gravadas);
        $('#RD_cntTotalGratuitas').html(jsn.data.operaciones_gratuitas);
        $('#RD_cntTotalIgv').html(jsn.data.operaciones_igv);
        $('#RD_cntTotalDescuento').html(jsn.data.operaciones_dscto_total);
        $('#RD_cntTotalDocumento').html(jsn.data.operaciones_total);
        SetValMDL('#RD_iptTotalLetras', jsn.data.operaciones_total_letras, false);
      }
      else if(jsn.status == 1)
      {
        $('#RD_cntTotalExoneradas').html('0.00');
        $('#RD_cntTotalInafectas').html('0.00');
        $('#RD_cntTotalGravadas').html('0.00');
        $('#RD_cntTotalGratuitas').html('0.00');
        $('#RD_cntTotalIgv').html('0.00');
        $('#RD_cntTotalDescuento').html('0.00');
        $('#RD_cntTotalDocumento').html('0.00');
      }
    });
  }
</script>