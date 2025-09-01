<form class="mdl-grid" name="frm" id="OA_frmOrdenAtencion" action="/pedidos/wsg/procesos-orden-atencion/guardar-pedido" method="post">
  <div class="mdl-cell mdl-cell--12-col">    
    <h4>
      Registro de Documento - Factura
    </h4>
  </div>
  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
  	<div class="mdl-grid">
  		<div class="mdl-cell mdl-cell--12-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptCliente" id="RD_iptCliente" type="text">
          <label class="mdl-textfield__label" for="RD_iptCliente">Cliente</label>
          <span class="mdl-textfield__error">Seleccione el cliente</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--3-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="RD_iptMoneda" id="RD_iptMoneda">                          
            <option value="1">Soles</option>
          </select>
          <label class="mdl-textfield__label" for="RD_iptMoneda">Moneda</label>
          <span class="mdl-textfield__error">Seleccione la moneda</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--4-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptTipoCambio" id="RD_iptTipoCambio" type="text">
          <label class="mdl-textfield__label" for="RD_iptTipoCambio">Tipo cambio</label>
          <span class="mdl-textfield__error">Ingrese tipo cambio</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--5-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptFechaVencimiento" id="RD_iptFechaVencimiento" type="text">
          <label class="mdl-textfield__label" for="RD_iptFechaVencimiento">Fecha vencimiento</label>
          <span class="mdl-textfield__error">Seleccione la fecha de vencimiento</span>
        </div>
      </div>
  	</div>
  </div>
  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
  	<div class="mdl-grid">
  	 <!--<div class="mdl-cell mdl-cell--4-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="RD_iptTipoDocumento" id="RD_iptTipoDocumento">                          
            <option value="1">Factura</option>
          </select>
          <label class="mdl-textfield__label" for="RD_iptTipoDocumento">Tipo de documento</label>
          <span class="mdl-textfield__error">Seleccione el tipo de documento</span>
        </div>
      </div>-->
      <div class="mdl-cell mdl-cell--3-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="RD_iptNroSerie" id="RD_iptNroSerie">                          
            <option value="1">FF01</option>
          </select>
          <label class="mdl-textfield__label" for="RD_iptNroSerie">Nro Serie</label>
          <span class="mdl-textfield__error">Seleccione el nro de serie</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--4-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptCorrelativo" id="RD_iptCorrelativo" type="text">
          <label class="mdl-textfield__label" for="RD_iptCorrelativo">Correlativo (ref.)</label>
          <span class="mdl-textfield__error">Ingrese el correlativo</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--5-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptFechaEmision" id="RD_iptFechaEmision" type="text">
          <label class="mdl-textfield__label" for="RD_iptFechaEmision">Fecha emisión</label>
          <span class="mdl-textfield__error">Seleccione la fecha de emisión</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--6-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <label for="RD_iptVentaGratuita" class="mdl-switch mdl-js-switch mdl-js-ripple-effect">
            <input type="checkbox" id="RD_iptVentaGratuita" class="mdl-switch__input">
            <span class="mdl-switch__label">¿Venta Gratuita?</span>
          </label>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--6-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <label for="RD_iptCancelado" class="mdl-switch mdl-js-switch mdl-js-ripple-effect">
            <input type="checkbox" id="RD_iptCancelado" class="mdl-switch__input">
            <span class="mdl-switch__label">¿Cancelado?</span>
          </label>
        </div>
      </div>

  	</div>
  </div>

	<div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
	  <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--6-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptProducto" id="RD_iptProducto" type="text">
          <label class="mdl-textfield__label" for="RD_iptProducto">Producto - Sercicio</label>
          <span class="mdl-textfield__error">Seleccione el Producto - Sercicio</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--4-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptDetalleAdicional" id="RD_iptDetalleAdicional" type="text">
          <label class="mdl-textfield__label" for="RD_iptDetalleAdicional">Detalle adicional</label>
          <span class="mdl-textfield__error">Ingrese el detalle adicional</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--2-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptCantidad" id="RD_iptCantidad" type="text">
          <label class="mdl-textfield__label" for="RD_iptCantidad">Cantidad</label>
          <span class="mdl-textfield__error">Ingrese la cantidad</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--4-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="RD_iptTipoIgv" id="RD_iptTipoIgv">                          
            <option value="1">FF01</option>
          </select>
          <label class="mdl-textfield__label" for="RD_iptTipoIgv">Tipo IGV</label>
          <span class="mdl-textfield__error">Seleccione el tipo IGV</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--2-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptValorUnitario" id="RD_iptValorUnitario" type="text">
          <label class="mdl-textfield__label" for="RD_iptValorUnitario">Valor Unitario</label>
          <span class="mdl-textfield__error">Ingrese el valor</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--2-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptSubTotal" id="RD_iptSubTotal" type="text">
          <label class="mdl-textfield__label" for="RD_iptSubTotal">Sub Total</label>
          <span class="mdl-textfield__error">Ingrese el sub total</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--2-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptTotal" id="RD_iptTotal" type="text">
          <label class="mdl-textfield__label" for="RD_iptTotal">Total</label>
          <span class="mdl-textfield__error">Ingrese el total</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--2-col mdl-typography--text-right mdl-cell--middle">
        <button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored" id="RD_btnAgregarItem"> <i class="material-icons">add_box</i> Agregar Item</button>
      </div>

		</div>
	</div>

  <div class="mdl-cell mdl-cell--9-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
    <div class="mdl-grid">
      <table class="mdl-data-table mdl-js-data-table mdl-data-table-w100p-_ext">
        <thead>
          <tr>
            <th>&nbsp;</th>
            <th class="mdl-data-table__cell--non-numeric">Nro</th>
            <th class="mdl-data-table__cell--non-numeric">Producto - Servicio</th>
            <th class="mdl-data-table__cell--non-numeric">Tipo IGV</th>
            <th class="mdl-data-table__cell--non-numeric">Canitdad</th>
            <th class="mdl-data-table__cell--non-numeric">Valor Unitario</th>
            <th class="mdl-data-table__cell--non-numeric">Sub Total</th>
            <th class="mdl-data-table__cell--non-numeric">Total</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>---</td>
            <td>---</td>
            <td>---</td>
            <td>---</td>
            <td>---</td>
            <td>---</td>
            <td>---</td>
            <td>---</td>
          </tr>
        </tbody>
      </table>

      <div class="mdl-cell mdl-cell--3-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptNroGuia" id="RD_iptNroGuia" type="text">
          <label class="mdl-textfield__label" for="RD_iptNroGuia">Nro Guia</label>
          <span class="mdl-textfield__error">Ingrese el nro de guia</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--3-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptNroContenedor" id="RD_iptNroContenedor" type="text">
          <label class="mdl-textfield__label" for="RD_iptNroContenedor">Nro Contenedor</label>
          <span class="mdl-textfield__error">Ingrese el nro de contenedor</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--3-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptCondicionVenta" id="RD_iptCondicionVenta" type="text">
          <label class="mdl-textfield__label" for="RD_iptCondicionVenta">Condición de Venta</label>
          <span class="mdl-textfield__error">Ingrese la dondición de venta</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--3-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptFechaEmbarque" id="RD_iptFechaEmbarque" type="text">
          <label class="mdl-textfield__label" for="RD_iptFechaEmbarque">Fecha de Embarque</label>
          <span class="mdl-textfield__error">Seleccione la fecha de embarque</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--3-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptPesoNeto" id="RD_iptPesoNeto" type="text">
          <label class="mdl-textfield__label" for="RD_iptPesoNeto">Peso Neto</label>
          <span class="mdl-textfield__error">Ingrese el peso neto</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--3-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptPesoBruto" id="RD_iptPesoBruto" type="text">
          <label class="mdl-textfield__label" for="RD_iptPesoBruto">Peso Bruto</label>
          <span class="mdl-textfield__error">Ingrese el peso bruto</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--3-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptEmpaque" id="RD_iptEmpaque" type="text">
          <label class="mdl-textfield__label" for="RD_iptEmpaque">Empaque</label>
          <span class="mdl-textfield__error">Ingrese el empaque</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--3-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptVapor" id="RD_iptVapor" type="text">
          <label class="mdl-textfield__label" for="RD_iptVapor">Vapor</label>
          <span class="mdl-textfield__error">Ingrese el vapor</span>
        </div>
      </div>

    </div>    
  </div>
  <div class="mdl-cell mdl-cell--3-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--12-col">
        <p><strong><small>Exonedadas:</small></strong><h5 class="mdl-typography--text-right">12365.00</h5></p>
      </div>
      <div class="mdl-cell mdl-cell--12-col">
        <p><strong><small>Inafectas:</small></strong><h5 class="mdl-typography--text-right">0.00</h5></p>
      </div>
      <div class="mdl-cell mdl-cell--12-col">
        <p><strong><small>Gravadas:</small></strong><h5 class="mdl-typography--text-right">0.00</h5></p>
      </div>
      <div class="mdl-cell mdl-cell--12-col">
        <p><strong><small>IGV:</small></strong><h5 class="mdl-typography--text-right">0.00</h5></p>
      </div>
      <div class="mdl-cell mdl-cell--12-col">
        <p><strong><small>Gratuitas:</small></strong><h5 class="mdl-typography--text-right">0.00</h5></p>
      </div>
      <div class="mdl-cell mdl-cell--12-col">
        <p><strong><small>Total Dscto:</small></strong><h5 class="mdl-typography--text-right">0.00</h5></p>
      </div>
      <div class="mdl-cell mdl-cell--12-col">
        <p><strong><small>Total:</small></strong><h4 class="mdl-typography--text-right">0.00</h4></p>
      </div>
    </div>
  </div>

  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--4-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <textarea class="mdl-textfield__input" type="text" rows= "3"  name="RD_iptTotalLetras" id="RD_iptTotalLetras" ></textarea>
          <label class="mdl-textfield__label" for="RD_iptTotalLetras">Son</label>
          <span class="mdl-textfield__error">Ingrese el monto en letras</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--4-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <textarea class="mdl-textfield__input" type="text" rows= "3"  name="RD_iptObservaciones" id="RD_iptObservaciones" ></textarea>
          <label class="mdl-textfield__label" for="RD_iptObservaciones">Observaciones</label>
          <span class="mdl-textfield__error">Ingrese las observaciones</span>
        </div>
      </div>
      
      <div class="mdl-cell mdl-cell--4-col mdl-typography--text-right mdl-cell--middle">
        <button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--raised mdl-button--accent" id="RD_btnCrearDocumento"> <i class="material-icons">save</i> Crear Documento</button>
      </div>



      <div class="mdl-cell mdl-cell--2-col mdl-typography--text-right mdl-cell--middle">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div>
      <div class="mdl-cell mdl-cell--2-col mdl-typography--text-right mdl-cell--middle">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div>
      <div class="mdl-cell mdl-cell--2-col mdl-typography--text-right mdl-cell--middle">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div>
      <div class="mdl-cell mdl-cell--2-col mdl-typography--text-right mdl-cell--middle">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div>
      <div class="mdl-cell mdl-cell--2-col mdl-typography--text-right mdl-cell--middle">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div>
      <div class="mdl-cell mdl-cell--2-col mdl-typography--text-right mdl-cell--middle">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div>
      

    </div>
  </div>

</form>


<script type="text/javascript" charset="utf-8">
	var startPage = function(){

    $('#RD_iptFechaVencimiento').kendoDatePicker({
      format: "dd/MM/yyyy",
      culture: "es-PE",
      change: function(){
        //SetValMDL('#NP_iptFechaNacimiento',this.value(),true);
        SetKdDtMDL('#RD_iptFechaVencimiento');
      },
      open: function(e) {
        //e.preventDefault(); //prevent popup opening
      }
    });

    $('#RD_iptFechaEmision').kendoDatePicker({
      format: "dd/MM/yyyy",
      culture: "es-PE",
      change: function(){
        //SetValMDL('#NP_iptFechaNacimiento',this.value(),true);
        SetKdDtMDL('#RD_iptFechaEmision');
      },
      open: function(e) {
        //e.preventDefault(); //prevent popup opening
      }
    });

    $('#RD_iptFechaEmbarque').kendoDatePicker({
      format: "dd/MM/yyyy",
      culture: "es-PE",
      change: function(){
        //SetValMDL('#NP_iptFechaNacimiento',this.value(),true);
        SetKdDtMDL('#RD_iptFechaEmbarque');
      },
      open: function(e) {
        //e.preventDefault(); //prevent popup opening
      }
    });

  }
</script>