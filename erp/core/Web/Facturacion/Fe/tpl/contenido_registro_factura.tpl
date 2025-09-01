<form class="mdl-grid" name="frm" id="RD_frmVistaDocumento" action="/facturacion/wsg/procesos-registro-documento/guardar-vista-documento" method="post">
  <input type="hidden" name="RD_iptIdTipoDocumento" id="RD_iptIdTipoDocumento" value="{{ rsFctTipoDocumento['tdd_id'] }}" />
  <input type="hidden" name="RD_iptIdCliente" id="RD_iptIdCliente" value="{{ rsCliente['id'] }}" />
  <input type="hidden" name="RD_iptPlanCuenta" id="RD_iptPlanCuenta" value="{{ rsPlanCuentaNacional['pcn_id'] }}" />
  <div class="mdl-cell mdl-cell--12-col">
    <h4>
      Registro de Documento Electrónico | {{ rsFctTipoDocumento['tdd_nombre'] }} <button class="mdl-button mdl-js-button mdl-button--icon mdl-button--colored" id="RD_btnCambiarDocumento"><i class="material-icons">arrow_drop_down_circle</i></button>
    </h4>
  </div>

  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
  	<div class="mdl-grid">
  		<div class="mdl-cell mdl-cell--10-col mdl-cell--6-col-tablet mdl-cell--3-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptCliente" id="RD_iptCliente" type="text" value="{% if rsCliente != '' %}{{ rsCliente['nro_documento_identidad']}} - {{ rsCliente['cliente']}}{% endif %}">
          <label class="mdl-textfield__label" for="RD_iptCliente">Cliente*</label>
          <span class="mdl-textfield__error">Seleccione el cliente</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--2-col mdl-cell--2-col-tablet mdl-cell--1-col-phone mdl-typography--text-right mdl-cell--middle">
        <button class="mdl-button mdl-js-button mdl-button--icon mdl-button--colored" id="RD_btnAddCliente"><i class="material-icons">person_add</i></button>
      </div>
      {#<div class="mdl-cell mdl-cell--5-col mdl-cell--3-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="RD_iptClasificacion" id="RD_iptClasificacion">
            <option value="1">Seleccione</option>
          </select>
          <label class="mdl-textfield__label" for="RD_iptClasificacion">Clasificación</label>
          <span class="mdl-textfield__error">Seleccione la clasificación</span>
        </div>
      </div>#}
      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="RD_iptTipoOperacion" id="RD_iptTipoOperacion">
          	<option value="0">Seleccione...</option>
          {% for tipoOperacion in rsFctCodigoTipoOperacion %}
            <option value="{{ tipoOperacion['cto_id'] }}"{% if rsCabecera['tipo_operacion'] == tipoOperacion['cto_id'] %} selected="selected"{% endif %}>{{ tipoOperacion['cto_descripcion'] }}</option>
          {% endfor %}
          </select>
          <label class="mdl-textfield__label" for="RD_iptTipoOperacion">Tipo de operación</label>
          <span class="mdl-textfield__error">Seleccione el tipo</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptPlanCuentaNombre" id="RD_iptPlanCuentaNombre" type="text" value="{% if rsPlanCuentaNacional != '' %}{{ rsPlanCuentaNacional['pcn_codigo']}} - {{ rsPlanCuentaNacional['pcn_descripcion']}}{% endif %}">
          <label class="mdl-textfield__label" for="RD_iptPlanCuentaNombre">Plan Cuenta</label>
          <span class="mdl-textfield__error">Seleccione el plan cuenta</span>
        </div>
      </div>

  	</div>
  </div>
  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
  	<div class="mdl-grid">
      <div class="mdl-cell mdl-cell--4-col mdl-cell--2-col-tablet mdl-cell--1-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="RD_iptNroSerie" id="RD_iptNroSerie">
          {% for serie in rsFctDocumentoSerie %}
            <option value="{{ serie['dos_id'] }}">{{ serie['frs_serie'] }}</option>
          {% endfor %}
          </select>
          <label class="mdl-textfield__label" for="RD_iptNroSerie">Nro Serie</label>
          <span class="mdl-textfield__error">Seleccione el nro de serie</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--4-col mdl-cell--3-col-tablet mdl-cell--1-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="RD_iptMoneda" id="RD_iptMoneda">
          {% for tipoMoneda in rsFctTipoMoneda %}
            <option value="{{ tipoMoneda['tim_id'] }}"{% if rsCabecera['moneda'] == tipoMoneda['tim_id'] %} selected="selected"{% endif %}>{{ tipoMoneda['tim_descripcion'] }}</option>
          {% endfor %}
          </select>
          <label class="mdl-textfield__label" for="RD_iptMoneda">Moneda</label>
          <span class="mdl-textfield__error">Seleccione la moneda</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--2-col mdl-cell--3-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptTipoCambio" id="RD_iptTipoCambio" type="text" value="{{ rsCabecera['tipo_cambio'] }}">
          <label class="mdl-textfield__label" for="RD_iptTipoCambio">Tipo cambio</label>
          <span class="mdl-textfield__error">Ingrese tipo cambio</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--2-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptCodigoLocal" id="RD_iptCodigoLocal" type="text" value="{{ rsPie['codigo_local'] }}">
          <label class="mdl-textfield__label" for="RD_iptCodigoLocal">Código de Local</label>
          <span class="mdl-textfield__error">Código de local</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
        	<label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect {%if rsCabecera['deduccion_anticipo'] == 1%}is-disabled{%endif%}" for="RD_iptPagoAnticipo">
            <input type="checkbox" id="RD_iptPagoAnticipo" name="RD_iptPagoAnticipo" class="mdl-checkbox__input" value="1" {%if rsCabecera['pago_anticipado'] ==1%}checked{%endif%}  {%if rsCabecera['deduccion_anticipo'] == 1%}disabled{%endif%}>
            <span class="mdl-checkbox__label">Emisión por pago anticipado</span>
          	<span class="mdl-textfield__error">Seleccione la opción</span>
          </label>
        </div>
  		</div>
      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
        	<label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect {%if rsCabecera['pago_anticipado'] == 1%}is-disabled{%endif%}" for="RD_iptAnticipo">
            <input type="checkbox" id="RD_iptAnticipo" name="RD_iptAnticipo" class="mdl-checkbox__input" value="1" {%if rsCabecera['deduccion_anticipo'] == 1%}checked{%endif%} {%if rsCabecera['pago_anticipado'] == 1%}disabled{%endif%}>
            <span class="mdl-checkbox__label">Emisión para deducir anticipo</span>
          	<span class="mdl-textfield__error">Seleccione la opción</span>
          </label>
        </div>
  		</div>
  	</div>
  </div>

  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp" id="cntInfoAnticipo" {%if rsCabecera['deduccion_anticipo'] == ''%}style="display: none;"{%endif%}>
  	<div class="mdl-grid mdl-grid--no-margin_ext">
      <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
  			<div class="mdl-grid mdl-grid--no-margin_ext">
		  		<input type="hidden" name="RD_iptIdDocumentoAnticipo" id="RD_iptIdDocumentoAnticipo" value="" />
		  		<input type="hidden" name="RD_iptSerieDocumentoAnticipo" id="RD_iptSerieDocumentoAnticipo" value="" />
		  		<input type="hidden" name="RD_iptMonedaDocumentoAnticipo" id="RD_iptMonedaDocumentoAnticipo" value="" />
		  		<div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
		        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
		        	<input class="mdl-textfield__input" name="RD_iptDocumentoAnticipoSerie" id="RD_iptDocumentoAnticipoSerie" type="text" value="">
		          <label class="mdl-textfield__label" for="RD_iptDocumentoAnticipoSerie">Serie documento*</label>
		          <span class="mdl-textfield__error">Ingrese la serie</span>
		  			</div>
		  		</div>
		  		<div class="mdl-cell mdl-cell--5-col mdl-cell--2-col-tablet mdl-cell--2-col-phone">
		        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
		        	<input class="mdl-textfield__input" name="RD_iptMontoDocumentoAnticipo" id="RD_iptMontoDocumentoAnticipo" type="text" value="">
		          <label class="mdl-textfield__label" for="RD_iptMontoDocumentoAnticipo">Monto Anticipado*</label>
		          <span class="mdl-textfield__error">Ingrese el monto</span>
		  			</div>
		  		</div>
		      <div class="mdl-cell mdl-cell--1-col mdl-cell--1-col-tablet mdl-cell--1-col-phone mdl-typography--text-left mdl-cell--middle">
		        <button class="mdl-button mdl-js-button mdl-button--icon mdl-button--colored" id="RD_btnAddDocumentoAnticipo"><i class="material-icons">note_add</i></button>
		      </div>
	      </div>
      </div>
      <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-cell--middle" id="RD_cntListaDocumentosAnticipados">

      </div>
  	</div>
  </div>

  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp" id="cntInfoDetraccion" {%if rsCabecera['detraccion'] == ''%}style="display: none;"{%endif%}>
  	<div class="mdl-grid mdl-grid--no-margin_ext">
  		<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="RD_iptCodigoBienesServiciosDetraccion" id="RD_iptCodigoBienesServiciosDetraccion">
            <option value="0">Seleccione...</option>
          {% for bienServicio in rsFctCodigosBienServicio %}
            <option value="{{ bienServicio['cbs_id'] }}"{%if rsDetraccion['id_bienes_servicios_detraccion'] == bienServicio['cbs_id']%} selected="selected"{%endif%}>{{ bienServicio['cbs_descripcion'] }}</option>
          {% endfor %}
          </select>
          <label class="mdl-textfield__label" for="RD_iptCodigoBienesServiciosDetraccion">Código bienes servicios*</label>
          <span class="mdl-textfield__error">Ingrese el monto</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptPorcentajeDetraccion" id="RD_iptPorcentajeDetraccion" type="text" value="{{ rsDetraccion['procentaje_detraccion'] }}">
          <label class="mdl-textfield__label" for="RD_iptPorcentajeDetraccion">Detracción %*</label>
          <span class="mdl-textfield__error">Ingrese el procentaje</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptMontoDetraccion" id="RD_iptMontoDetraccion" type="text" value="{{ rsDetraccion['monto_detraccion'] }}">
          <label class="mdl-textfield__label" for="RD_iptMontoDetraccion">Monto detracción*</label>
          <span class="mdl-textfield__error">Ingrese el monto</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptNroCtaBancoNacion" id="RD_iptNroCtaBancoNacion" type="text" value="{{ rsDetraccion['nro_cta_banco_nacion'] }}">
          <label class="mdl-textfield__label" for="RD_iptNroCtaBancoNacion">Nro cta banco Nación</label>
          <span class="mdl-textfield__error">Ingrese nro de cta</span>
        </div>
      </div>


      <div class="mdl-cell mdl-cell--2-col mdl-cell--2-col-tablet mdl-cell--2-col-phone" id="RD_cntMatriculaEmbarcacion" {%if rsCabecera['tipo_operacion'] != '25'%}style="display: none;"{%endif%}>
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptMatriculaEmbarcacion" id="RD_iptMatriculaEmbarcacion" type="text" value="{{ rsDetraccion['matricula_embarcacion'] }}">
          <label class="mdl-textfield__label" for="RD_iptMatriculaEmbarcacion">Matrícula embarcación</label>
          <span class="mdl-textfield__error">Ingrese el dato</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--2-col mdl-cell--2-col-tablet mdl-cell--2-col-phone" id="RD_cntNombreEmbarcacion" {%if rsCabecera['tipo_operacion'] != '25'%}style="display: none;"{%endif%}>
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptNombreEmbarcacion" id="RD_iptNombreEmbarcacion" type="text" value="{{ rsDetraccion['nombre_embarcacion'] }}">
          <label class="mdl-textfield__label" for="RD_iptNombreEmbarcacion">Nombre embarcación</label>
          <span class="mdl-textfield__error">Ingrese el dato</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--2-col mdl-cell--2-col-tablet mdl-cell--2-col-phone" id="RD_cntDescripcionEspecieVendida" {%if rsCabecera['tipo_operacion'] != '25'%}style="display: none;"{%endif%}>
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptDescripcionEspecieVendida" id="RD_iptDescripcionEspecieVendida" type="text" value="{{ rsDetraccion['decripcion_especie_vendida'] }}">
          <label class="mdl-textfield__label" for="RD_iptDescripcionEspecieVendida">Descripción especie</label>
          <span class="mdl-textfield__error">Ingrese el dato</span>
        </div>
	    </div>
	    <div class="mdl-cell mdl-cell--2-col mdl-cell--2-col-tablet mdl-cell--2-col-phone" id="RD_cntCantidadEspecie" {%if rsCabecera['tipo_operacion'] != '25'%}style="display: none;"{%endif%}>
	      <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
	        <input class="mdl-textfield__input" name="RD_iptCantidadEspecie" id="RD_iptCantidadEspecie" type="text" value="{{ rsDetraccion['cantidad_especie'] }}">
	        <label class="mdl-textfield__label" for="RD_iptCantidadEspecie">Cantidad especie</label>
	        <span class="mdl-textfield__error">Ingrese el dato</span>
	      </div>
	    </div>
	    <div class="mdl-cell mdl-cell--2-col mdl-cell--2-col-tablet mdl-cell--2-col-phone" id="RD_cntFechaDescarga" {%if rsCabecera['tipo_operacion'] != '25'%}style="display: none;"{%endif%}>
	      <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
	        <input class="mdl-textfield__input" name="RD_iptFechaDescarga" id="RD_iptFechaDescarga" type="text" value="{{ rsDetraccion['fecha_descarga'] }}">
	        <label class="mdl-textfield__label" for="RD_iptFechaDescarga">Fecha descarga</label>
	        <span class="mdl-textfield__error">Ingrese el dato</span>
	      </div>
	    </div>
	    <div class="mdl-cell mdl-cell--2-col mdl-cell--2-col-tablet mdl-cell--2-col-phone" id="RD_cntLugarDescargaEspecie" {%if rsCabecera['tipo_operacion'] != '25'%}style="display: none;"{%endif%}>
	      <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
	        <input class="mdl-textfield__input" name="RD_iptLugarDescargaEspecie" id="RD_iptLugarDescargaEspecie" type="text" value="{{ rsDetraccion['lugar_descarga'] }}">
	        <label class="mdl-textfield__label" for="RD_iptLugarDescargaEspecie">lugar de descarga</label>
	        <span class="mdl-textfield__error">Ingrese el dato</span>
	      </div>
	    </div>


      <div class="mdl-cell mdl-cell--2-col mdl-cell--3-col-tablet mdl-cell--2-col-phone" id="RD_cntPuntoOrigenUbigeo" {%if rsCabecera['tipo_operacion'] != '26' and rsCabecera['tipo_operacion'] != '27'%}style="display: none;"{%endif%}>
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptPuntoOrigenUbigeo" id="RD_iptPuntoOrigenUbigeo" type="text" value="{{ rsDetraccion['po_origen_ubigeo'] }}">
          <label class="mdl-textfield__label" for="RD_iptPuntoOrigenUbigeo">P. Origen (Ubigeo)</label>
          <span class="mdl-textfield__error">Ingrese el dato</span>
        </div>
	    </div>
      <div class="mdl-cell mdl-cell--4-col mdl-cell--5-col-tablet mdl-cell--2-col-phone" id="RD_cntPuntoOrigenDireccion" {%if rsCabecera['tipo_operacion'] != '26' and rsCabecera['tipo_operacion'] != '27'%}style="display: none;"{%endif%}>
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptPuntoOrigenDireccion" id="RD_iptPuntoOrigenDireccion" type="text" value="{{ rsDetraccion['po_origen_direccion'] }}">
          <label class="mdl-textfield__label" for="RD_iptPuntoOrigenDireccion">P. Origen (Dirección)</label>
          <span class="mdl-textfield__error">Ingrese el dato</span>
        </div>
	    </div>
      <div class="mdl-cell mdl-cell--2-col mdl-cell--3-col-tablet mdl-cell--2-col-phone" id="RD_cntPuntoDestinoUbigeo" {%if rsCabecera['tipo_operacion'] != '26' and rsCabecera['tipo_operacion'] != '27'%}style="display: none;"{%endif%}>
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptPuntoDestinoUbigeo" id="RD_iptPuntoDestinoUbigeo" type="text" value="{{ rsDetraccion['po_destino_ubigeo'] }}">
          <label class="mdl-textfield__label" for="RD_iptPuntoDestinoUbigeo">P. Destino (Ubigeo)</label>
          <span class="mdl-textfield__error">Ingrese el dato</span>
        </div>
	    </div>
      <div class="mdl-cell mdl-cell--4-col mdl-cell--5-col-tablet mdl-cell--2-col-phone" id="RD_cntPuntoDestinoDireccion" {%if rsCabecera['tipo_operacion'] != '26' and rsCabecera['tipo_operacion'] != '27'%}style="display: none;"{%endif%}>
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptPuntoDestinoDireccion" id="RD_iptPuntoDestinoDireccion" type="text" value="{{ rsDetraccion['po_destino_direccion'] }}">
          <label class="mdl-textfield__label" for="RD_iptPuntoDestinoDireccion">P. Destino (Dirección)</label>
          <span class="mdl-textfield__error">Ingrese el dato</span>
        </div>
	    </div>

      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone" id="RD_cntDetalleViaje" {%if rsCabecera['tipo_operacion'] != '26' and rsCabecera['tipo_operacion'] != '27'%}style="display: none;"{%endif%}>
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptDetalleViaje" id="RD_iptDetalleViaje" type="text" value="{{ rsDetraccion['detalle_viaje'] }}">
          <label class="mdl-textfield__label" for="RD_iptDetalleViaje">Detalle del viaje</label>
          <span class="mdl-textfield__error">Ingrese el dato</span>
        </div>
	    </div>

      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone" id="RD_cntValorReferencialServicioTransporte" {%if rsCabecera['tipo_operacion'] != '26' and rsCabecera['tipo_operacion'] != '27'%}style="display: none;"{%endif%}>
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptValorReferencialServicioTransporte" id="RD_iptValorReferencialServicioTransporte" type="text" value="{{ rsDetraccion['vr_servicio_transporte'] }}">
          <label class="mdl-textfield__label" for="RD_iptValorReferencialServicioTransporte">Val.Ref. Servicio transporte</label>
          <span class="mdl-textfield__error">Ingrese el dato</span>
        </div>
	    </div>
      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone" id="RD_cntValorReferencialCargaEfectiva" {%if rsCabecera['tipo_operacion'] != '26' and rsCabecera['tipo_operacion'] != '27'%}style="display: none;"{%endif%}>
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptValorReferencialCargaEfectiva" id="RD_iptValorReferencialCargaEfectiva" type="text" value="{{ rsDetraccion['vr_carga_efectiva'] }}">
          <label class="mdl-textfield__label" for="RD_iptValorReferencialCargaEfectiva">Val.Ref. Carga efectiva</label>
          <span class="mdl-textfield__error">Ingrese el dato</span>
        </div>
	    </div>
      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone" id="RD_cntValorReferencialCargaUtilNominal" {%if rsCabecera['tipo_operacion'] != '26' and rsCabecera['tipo_operacion'] != '27'%}style="display: none;"{%endif%}>
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptValorReferencialCargaUtilNominal" id="RD_iptValorReferencialCargaUtilNominal" type="text" value="{{ rsDetraccion['vr_carga_util_nominal'] }}">
          <label class="mdl-textfield__label" for="RD_iptValorReferencialCargaUtilNominal">Val.Ref. Carga útil nominal</label>
          <span class="mdl-textfield__error">Ingrese el dato</span>
        </div>
	    </div>


      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone" id="RD_cntConfiguracionVehicular" {%if rsCabecera['tipo_operacion'] != '26' and rsCabecera['tipo_operacion'] != '27'%}style="display: none;"{%endif%}>
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptConfiguracionVehicular" id="RD_iptConfiguracionVehicular" type="text" value="{{ rsDetraccion['configuracion_vehicular'] }}">
          <label class="mdl-textfield__label" for="RD_iptConfiguracionVehicular">Condiguración vehicular</label>
          <span class="mdl-textfield__error">Ingrese el dato</span>
        </div>
	    </div>
      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone" id="RD_cntCargaUtilVehiculo" {%if rsCabecera['tipo_operacion'] != '26' and rsCabecera['tipo_operacion'] != '27'%}style="display: none;"{%endif%}>
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptCargaUtilVehiculo" id="RD_iptCargaUtilVehiculo" type="text" value="{{ rsDetraccion['carga_util_vehiculo'] }}">
          <label class="mdl-textfield__label" for="RD_iptCargaUtilVehiculo">Carga útil en TM del vehiculo</label>
          <span class="mdl-textfield__error">Ingrese el dato</span>
        </div>
	    </div>
      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone" id="RD_cntCargaEfectivaVehiculo" {%if rsCabecera['tipo_operacion'] != '26' and rsCabecera['tipo_operacion'] != '27'%}style="display: none;"{%endif%}>
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptCargaEfectivaVehiculo" id="RD_iptCargaEfectivaVehiculo" type="text" value="{{ rsDetraccion['carga_efectiva_vehiculo'] }}">
          <label class="mdl-textfield__label" for="RD_iptCargaEfectivaVehiculo">Carga efectiva en TM del vehiculo</label>
          <span class="mdl-textfield__error">Ingrese el dato</span>
        </div>
	    </div>
      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone" id="RD_cntValorReferencialTm" {%if rsCabecera['tipo_operacion'] != '26' and rsCabecera['tipo_operacion'] != '27'%}style="display: none;"{%endif%}>
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptValorReferencialTm" id="RD_iptValorReferencialTm" type="text" value="{{ rsDetraccion['carga_efectiva_referencial'] }}">
          <label class="mdl-textfield__label" for="RD_iptValorReferencialTm">Valor referencial por TM</label>
          <span class="mdl-textfield__error">Ingrese el dato</span>
        </div>
	    </div>

  	</div>
  </div>

  {#
  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp" id="cntInfoDetraccionx"  {%if rsCabecera['detraccion'] == 's'%}style="display: none;"{%endif%}>
    <div class="mdl-grid mdl-grid--no-margin_ext">
      <div class="mdl-cell mdl-cell--3-col mdl-cell--3-col-tablet mdl-cell--3-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="RD_iptCodigoBienesServiciosDetraccion" id="RD_iptCodigoBienesServiciosDetraccion">
            <option value="0">Seleccione...</option>
          {% for bienServicio in rsFctCodigosBienServicio %}
            <option value="{{ bienServicio['cbs_id'] }}"{%if rsDetraccion['codigo_bienes_servicios_detraccion'] == bienServicio['cbs_id']%} selected="selected"{%endif%}>{{ bienServicio['cbs_descripcion'] }}</option>
          {% endfor %}
          </select>
          <label class="mdl-textfield__label" for="RD_iptCodigoBienesServiciosDetraccion">Código bienes servicios*</label>
          <span class="mdl-textfield__error">Ingrese el monto</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--2-col mdl-cell--3-col-tablet mdl-cell--3-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptPorcentajeDetraccion" id="RD_iptPorcentajeDetraccion" type="text" value="{{ rsDetraccion['procentaje_detraccion'] }}">
          <label class="mdl-textfield__label" for="RD_iptPorcentajeDetraccion">Detracción %*</label>
          <span class="mdl-textfield__error">Ingrese el procentaje</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--2-col mdl-cell--3-col-tablet mdl-cell--3-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptMontoDetraccion" id="RD_iptMontoDetraccion" type="text" value="{{ rsDetraccion['monto_detraccion'] }}">
          <label class="mdl-textfield__label" for="RD_iptMontoDetraccion">Monto detracción*</label>
          <span class="mdl-textfield__error">Ingrese el monto</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--2-col mdl-cell--3-col-tablet mdl-cell--3-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptValorReferencialDetraccion" id="RD_iptValorReferencialDetraccion" type="text" value="{{ rsDetraccion['valor_referencial_detraccion'] }}">
          <label class="mdl-textfield__label" for="RD_iptValorReferencialDetraccion">Valor referencial</label>
          <span class="mdl-textfield__error">Ingrese el monto</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--3-col mdl-cell--3-col-tablet mdl-cell--3-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptNroCtaBancoNacion" id="RD_iptNroCtaBancoNacion" type="text" value="{{ rsDetraccion['nro_cta_banco_nacion'] }}">
          <label class="mdl-textfield__label" for="RD_iptNroCtaBancoNacion">Nro cta banco Nación*</label>
          <span class="mdl-textfield__error">Ingrese nro de cta</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--3-col mdl-cell--6-col-tablet mdl-cell--3-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptNombreMatriculaEmbarcacion" id="RD_iptNombreMatriculaEmbarcacion" type="text" value="{{ rsDetraccion['nombre_matricula_embarcacion'] }}">
          <label class="mdl-textfield__label" for="RD_iptNombreMatriculaEmbarcacion">Embarcación (nombre y matrícula)</label>
          <span class="mdl-textfield__error">Ingrese el dato</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--3-col mdl-cell--6-col-tablet mdl-cell--3-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptTipoCantidadEspecieVendida" id="RD_iptTipoCantidadEspecieVendida" type="text" value="{{ rsDetraccion['tipo_cantidad_especie_vendida'] }}">
          <label class="mdl-textfield__label" for="RD_iptTipoCantidadEspecieVendida">Especie (tipo y cantidad)</label>
          <span class="mdl-textfield__error">Ingrese el dato</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--3-col mdl-cell--3-col-tablet mdl-cell--3-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptLugarDescarga" id="RD_iptLugarDescarga" type="text" value="{{ rsDetraccion['lugar_descarga'] }}">
          <label class="mdl-textfield__label" for="RD_iptLugarDescarga">Lugar de descarga</label>
          <span class="mdl-textfield__error">Ingrese el lugar</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--3-col mdl-cell--3-col-tablet mdl-cell--3-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptFechaDescarga" id="RD_iptFechaDescarga" type="text" value="{{ rsDetraccion['fecha_descarga'] }}">
          <label class="mdl-textfield__label" for="RD_iptFechaDescarga">Fecha descarga</label>
          <span class="mdl-textfield__error">Ingrese el lugar</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--3-col mdl-cell--3-col-tablet mdl-cell--3-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptNroRegistroMTC" id="RD_iptNroRegistroMTC" type="text" value="{{ rsDetraccion['nro_registro_mtc'] }}">
          <label class="mdl-textfield__label" for="RD_iptNroRegistroMTC">Nro registro MTC</label>
          <span class="mdl-textfield__error">Ingrese el monto</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--3-col mdl-cell--3-col-tablet mdl-cell--3-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptConfiguracionVehicular" id="RD_iptConfiguracionVehicular" type="text" value="{{ rsDetraccion['configuracion_vehicular'] }}">
          <label class="mdl-textfield__label" for="RD_iptConfiguracionVehicular">Configuración vehicular</label>
          <span class="mdl-textfield__error">Ingrese la configuración</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--3-col mdl-cell--3-col-tablet mdl-cell--3-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptPuntoOrigen" id="RD_iptPuntoOrigen" type="text" value="{{ rsDetraccion['punto_origen'] }}">
          <label class="mdl-textfield__label" for="RD_iptPuntoOrigen">Punto origen</label>
          <span class="mdl-textfield__error">Ingrese punto origen</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--3-col mdl-cell--3-col-tablet mdl-cell--3-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptPuntoDestino" id="RD_iptPuntoDestino" type="text" value="{{ rsDetraccion['punto_destino'] }}">
          <label class="mdl-textfield__label" for="RD_iptPuntoDestino">Punto destino</label>
          <span class="mdl-textfield__error">Ingrese punto origen</span>
        </div>
      </div>
    </div>
  </div>#}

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

  <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--5-col mdl-cell--6-col-tablet mdl-cell--3-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptNroGuia" id="RD_iptNroGuia" type="text" value="{{ rsPie['nro_guia'] }}">
          <label class="mdl-textfield__label" for="RD_iptNroGuia">Nro Guía</label>
          <span class="mdl-textfield__error">Ingrese el nro de guía</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--5-col mdl-cell--6-col-tablet mdl-cell--3-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="RD_iptTipoGuia" id="RD_iptTipoGuia">
          {% for tipoGuia in rsTiposGuias %}
            <option value="{{ tipoGuia['id'] }}">{{ tipoGuia['tipo'] }}</option>
          {% endfor %}
          </select>
          <label class="mdl-textfield__label" for="RD_iptTipoGuia">Tipo Guía</label>
          <span class="mdl-textfield__error">Seleccione el tipo</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--2-col mdl-cell--2-col-tablet mdl-cell--1-col-phone mdl-typography--text-right mdl-cell--middle">
        <button class="mdl-button mdl-js-button mdl-button--icon mdl-button--colored" id="RD_btnAddGuia"><i class="material-icons">note_add</i></button>
      </div>
      <div class="mdl-cell mdl-cell--12-col" id="RD_cntNroGuia">
      </div>
    </div>
  </div>

  <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--2-col-phone mdl-typography--text-right">
        <p><strong><small>Gravadas:</small></strong><h5 id="RD_cntTotalGravadas">0.00</h5></p>
      </div>
      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--2-col-phone mdl-typography--text-right">
        <p><strong><small>Inafectas:</small></strong><h5 id="RD_cntTotalInafectas">0.00</h5></p>
      </div>
      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--2-col-phone mdl-typography--text-right">
        <p><strong><small>Exoneradas:</small></strong><h5 id="RD_cntTotalExoneradas">0.00</h5></p>
      </div>
      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--2-col-phone mdl-typography--text-right">
        <p><strong><small>Gratuitas:</small></strong><h5 id="RD_cntTotalGratuitas">0.00</h5></p>
      </div>
      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--2-col-phone mdl-typography--text-right">
        <p><strong><small>Anticipos:</small></strong><h5 id="RD_cntTotalAnticipos">0.00</h5></p>
      </div>

      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--2-col-phone mdl-typography--text-right">
        <p><strong><small>IGV {{ procentajeIGV }}%:</small></strong><h5 id="RD_cntTotalIgv">0.00</h5></p>
      </div>
    </div>
  </div>

  <div class="mdl-cell mdl-cell--4-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
    <div class="mdl-grid">

      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--2-col-phone mdl-typography--text-right">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptDescuento" id="RD_iptDescuento" type="text" value="{{ rsAdicional['porcentaje_dscto_total'] }}">
          <label class="mdl-textfield__label" for="RD_iptDescuento">% Descuento</label>
          <span class="mdl-textfield__error">Ingrese procentaje de descuento</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--2-col-phone mdl-typography--text-right">
        <p><strong><small>Total Dscto:</small></strong><h5 id="RD_cntTotalDescuento">0.00</h5></p>
      </div>

      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--2-col-phone mdl-typography--text-right">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptOtrosCargos" id="RD_iptOtrosCargos" type="text" value="{{ rsAdicional['otros_cargos'] }}">
          <label class="mdl-textfield__label" for="RD_iptOtrosCargos">Otros Cargos</label>
          <span class="mdl-textfield__error">Ingrese otros Cargos</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--2-col-phone mdl-typography--text-right">
        <p><strong><small>Total:</small></strong><h4 id="RD_cntTotalDocumento">0.00</h4></p>
      </div>

    </div>
  </div>

  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptNroOrden" id="RD_iptNroOrden" type="text" value="{{ rsPie['nro_orden'] }}">
          <label class="mdl-textfield__label" for="RD_iptNroOrden">Nro Orden Compra/Servicio</label>
          <span class="mdl-textfield__error">Ingrese el nro de orden</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptFechaOrden" id="RD_iptFechaOrden" type="text" value="{{ rsPie['orden_fecha'] }}">
          <label class="mdl-textfield__label" for="RD_iptFechaOrden">Fecha del Orden</label>
          <span class="mdl-textfield__error">Seleccione la fecha de la orden</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptNroContenedor" id="RD_iptNroContenedor" type="text" value="{{ rsPie['nro_contenedor'] }}">
          <label class="mdl-textfield__label" for="RD_iptNroContenedor">Nro Contenedor</label>
          <span class="mdl-textfield__error">Ingrese el nro de contenedor</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptCondicionVenta" id="RD_iptCondicionVenta" type="text" value="{{ rsPie['condicion_venta'] }}">
          <label class="mdl-textfield__label" for="RD_iptCondicionVenta">Condición de Venta</label>
          <span class="mdl-textfield__error">Ingrese la dondición de venta</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptFechaEmbarque" id="RD_iptFechaEmbarque" type="text" value="{{ rsPie['fecha_embarque'] }}">
          <label class="mdl-textfield__label" for="RD_iptFechaEmbarque">Fecha de Embarque</label>
          <span class="mdl-textfield__error">Seleccione la fecha de embarque</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptPesoNeto" id="RD_iptPesoNeto" type="text" value="{{ rsPie['peso_neto'] }}">
          <label class="mdl-textfield__label" for="RD_iptPesoNeto">Peso Neto</label>
          <span class="mdl-textfield__error">Ingrese el peso neto</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptPesoBruto" id="RD_iptPesoBruto" type="text" value="{{ rsPie['peso_bruto'] }}">
          <label class="mdl-textfield__label" for="RD_iptPesoBruto">Peso Bruto</label>
          <span class="mdl-textfield__error">Ingrese el peso bruto</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptEmpaque" id="RD_iptEmpaque" type="text" value="{{ rsPie['empaque'] }}">
          <label class="mdl-textfield__label" for="RD_iptEmpaque">Empaque</label>
          <span class="mdl-textfield__error">Ingrese el empaque</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptVapor" id="RD_iptVapor" type="text" value="{{ rsPie['vapor'] }}">
          <label class="mdl-textfield__label" for="RD_iptVapor">Vapor</label>
          <span class="mdl-textfield__error">Ingrese el vapor</span>
        </div>
      </div>
    </div>
  </div>

  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
    <div class="mdl-grid mdl-grid--no-margin_ext">
      <div class="mdl-cell mdl-cell--6-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <textarea class="mdl-textfield__input" type="text" rows= "3"  name="RD_iptTotalLetras" id="RD_iptTotalLetras" readonly="readonly">{{ rsPie['total_letras'] }}</textarea>
          <label class="mdl-textfield__label" for="RD_iptTotalLetras">Monto en letras</label>
          <span class="mdl-textfield__error">Ingrese el monto en letras</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--6-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <textarea class="mdl-textfield__input" type="text" rows= "3"  name="RD_iptObservaciones" id="RD_iptObservaciones" >{{ rsPie['observaciones'] }}</textarea>
          <label class="mdl-textfield__label" for="RD_iptObservaciones">Observaciones</label>
          <span class="mdl-textfield__error">Ingrese las observaciones</span>
        </div>
      </div>
    </div>
  </div>

  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
    <div class="mdl-grid mdl-grid--no-margin_ext">
      <div class="mdl-cell mdl-cell--6-col mdl-typography--text-left mdl-cell--middle">
        <button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--raised" id="RD_btnCancelar"> <i class="material-icons">undo</i>Cancelar</button>
      </div>
      <div class="mdl-cell mdl-cell--6-col mdl-typography--text-right mdl-cell--middle">
        <button type="submit" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--raised mdl-button--accent" id="RD_btnVistaDocumento"> <i class="material-icons">pageview</i> Vista previa del Documento</button>
      </div>
    </div>
  </div>

</form>

<script type="text/javascript" charset="utf-8">
  var startPage = function(){

    var montoTipoMonedaCambio = '{{ montoTipoMonedaCambio }}';

    $('#RD_iptMoneda').change(function(e){
      if($(this).val() == 2)
      {
        SetValMDL('#RD_iptTipoCambio',montoTipoMonedaCambio);
      }
      else
      {
        RtrMDL('#RD_iptTipoCambio');
      }

    	$.ajax({
        method: 'POST',
        url: '/facturacion/wsg/procesos-registro-documento/asignar-moneda-tipo-cambio',
        data: {RD_iptMoneda: $('#RD_iptMoneda').val(),
               RD_iptTipoCambio: $('#RD_iptTipoCambio').val()
        }
      })
      .done(function(jsn){
      	if(jsn.status == 2)
      	{
      		obtenerCalculosTotales();
      	}
      });

      dataSourceByDocumento.transport.options.read.url = '/facturacion/ws/lista-documento-identificador/' + $('#RD_iptNroSerie').val() + '/' + $(this).val() + '/';
    });

    var dataSourceByCliente = new kendo.data.DataSource({
      serverFiltering: true,
      transport: {
        read: {
          url: "/facturacion/ws/lista-clientes-identificador/",
          dataType: "jsonp"
        },
        parameterMap: function (op) {
          return { campo: op.filter.filters[0].field, valor: op.filter.filters[0].value };
        }
      }
    });

    var _WGT_RD_iptCliente = $("#RD_iptCliente").kendoAutoComplete({
      dataSource: dataSourceByCliente,
      minLength: 6,
      dataTextField: "ruc_razon_social",
      headerTemplate: '<div class="dropdown-header k-widget k-header">' +
                                '<span>Nro</span>' +
                                '<span>Cliente</span>' +
                            '</div><div class="noDataMessage">No se ha encontrado el cliente</div>',
      template: '<span class="k-state-default"><p>#: data.ruc #</p></span>' +
                  '<span class="k-state-default"><p>#: data.razon_social #</p></span>',
      select: function(e){
        var itemSelected = this.dataItem(e.item.index());
        //enviarID
        $('#RD_iptIdCliente').val(itemSelected['ruc']);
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
        $('#RD_iptIdCliente').val('');
      },
      close: function(e) {
        var widget = e.sender;

        if (!widget.shouldClose && !this.dataSource.view()[0]) {
          e.preventDefault();
        }
      }
    }).data("kendoAutoComplete");

    _WGT_RD_iptCliente.element.on("blur", function() {
      _WGT_RD_iptCliente.shouldClose = true;
      _WGT_RD_iptCliente.close();
      _WGT_RD_iptCliente.shouldClose = false;
    });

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
        $('#RD_iptPlanCuenta').val(itemSelected['id']);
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
        $('#RD_iptPlanCuenta').val('');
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

    //anticipos
    var dataSourceByDocumento = new kendo.data.DataSource({
      serverFiltering: true,
      transport: {
        read: {
          url: "/facturacion/ws/lista-documento-identificador/" + $('#RD_iptNroSerie').val() + '/' + $('#RD_iptMoneda').val() + '/' + $('#RD_iptIdCliente').val() + '/1',
          dataType: "jsonp"
        },
        parameterMap: function (op) {
          return { campo: op.filter.filters[0].field, valor: op.filter.filters[0].value };
        }
      }
    });

    var _WGT_RD_iptDocumento = $("#RD_iptDocumentoAnticipoSerie").kendoAutoComplete({
      dataSource: dataSourceByDocumento,
      minLength: 4,
      dataTextField: "documento_cliente",
      headerTemplate: '<div class="dropdown-header k-widget k-header">' +
                                '<span>Documento</span>' +
                                '<span>Monto</span>' +
                            '</div><div class="noDataMessage">No se ha encontrado el documento</div>',
      template: '<span class="k-state-default"><p>#: data.documento #</p></span>' +
                  '<span class="k-state-default"><p>#: data.total #</p></span>',
      select: function(e){
        var itemSelected = this.dataItem(e.item.index());
        //enviarID
        $('#RD_iptIdDocumentoAnticipo').val(itemSelected['id']);
        $('#RD_iptSerieDocumentoAnticipo').val(itemSelected['documento']);
        $('#RD_iptMonedaDocumentoAnticipo').val(itemSelected['moneda']);
        SetValMDL('#RD_iptMontoDocumentoAnticipo', itemSelected['monto']);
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
        $('#RD_iptIdDocumentoAnticipo').val('');
        $('#RD_iptSerieDocumentoAnticipo').val('');
        RtrMDL('#RD_iptMontoDocumentoAnticipo', false);
      },
      close: function(e) {
        var widget = e.sender;

        if (!widget.shouldClose && !this.dataSource.view()[0]) {
          e.preventDefault();
        }
      }
    }).data("kendoAutoComplete");

    _WGT_RD_iptDocumento.element.on("blur", function() {
      _WGT_RD_iptDocumento.shouldClose = true;
      _WGT_RD_iptDocumento.close();
      _WGT_RD_iptDocumento.shouldClose = false;
    });

    //cambio de serie
    $('#RD_iptNroSerie').change(function(){
    	dataSourceByDocumento.transport.options.read.url = '/facturacion/ws/lista-documento-identificador/' + $(this).val() + '/' + $('#RD_iptMoneda').val() + '/' + $('#RD_iptIdCliente').val() + '/1';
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
    obtenerCalculosTotales();
    loadContentGuias();
    loadContentAnticipos();

    $('#RD_btnCambiarDocumento').click(function(e){
      e.preventDefault();

      MainDialog({
        tipo: 'prompt',
        titulo: 'Cambiar Tipo Documento',
        tipoContenido: 'ajax',
        idDialog: '#BP_DialogPromptSmall',
        contenido: {
          url: '/facturacion/ws/configuracion-cambiar-tipo-documento',
          success: function(){
            UpdateMDL();
          },
          frmAjx: {
            idFrm: '#RD_frmCambiarTipoDocumento',
            success: function (data){
              if(data.status == 1)
              {
                if(data.error.RD_iptTipoDocumento !== undefined && data.error.RD_iptTipoDocumento != '')
                {
                  SetErrMDL('#RD_iptTipoDocumento', false);
                }
              }

              if(data.status == 2)
              {
                if(data.type == 2)
                {
                  /*console.log('asdasd');
                  location.href = '/#facturacion/registro-documento';*/
                  location.reload();
                }
              }
            }
          }
        },
        botones: {
          aceptar: {
            idAceptar: '#BP_btnDialogPromptSmallActualizar',
            texto: 'Cambiar',
            visible: true
          },
          cancelar: {
            idCancelar: '#BP_btnDialogPromptSmallCancelar',
            texto: 'Cerrar'
          }
        }
      });
    });

    $('#RD_iptFechaOrden').kendoDatePicker({
      format: "dd/MM/yyyy",
      culture: "es-PE",
      change: function(){
        //SetValMDL('#NP_iptFechaNacimiento',this.value(),true);
        SetKdDtMDL('#RD_iptFechaOrden');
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

    $('#RD_iptFechaDescarga').kendoDatePicker({
      format: "dd/MM/yyyy",
      culture: "es-PE",
      change: function(){
        //SetValMDL('#NP_iptFechaNacimiento',this.value(),true);
        SetKdDtMDL('#RD_iptFechaDescarga');
      },
      open: function(e) {
        //e.preventDefault(); //prevent popup opening
      }
    });

    //calcular
    $('#RD_iptItemValorUnitario, #RD_iptItemTipoAfectacionIgv, #RD_iptItemCantidad').change(function(){
      //console.log($(this).val());
      obtenerCalculosItem();
    });

    $('#RD_btnAddCliente').click(function (e){
      e.preventDefault();

      MainDialog({
        tipo: 'prompt',
        titulo: 'Agregar Cliente',
        tipoContenido: 'ajax',
        idDialog: '#BP_DialogPromptMedium',
        contenido: {
          url: '/facturacion/ws/configuracion-agregar-cliente',
          datos: {idCliente: $('#RD_iptIdCliente').val()},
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
        url: '/facturacion/wsg/procesos-registro-documento/agregar-item-documento',
        data: {RD_iptItemCodigo: $('#RD_iptItemCodigo').val(),
               RD_iptItemIdCodigoSunat: $('#RD_iptItemIdCodigoSunat').val(),
               RD_iptItemProductoServicio: $('#RD_iptItemProductoServicio').val(),
               RD_iptItemUnidadMedida: $('#RD_iptItemUnidadMedida').val(),
               RD_iptItemTipoAfectacionIgv: $('#RD_iptItemTipoAfectacionIgv').val(),
               RD_iptItemCantidad: $('#RD_iptItemCantidad').val(),
               RD_iptItemValorUnitario: $('#RD_iptItemValorUnitario').val(),
               RD_iptItemSubTotal: $('#RD_iptItemSubTotal').val(),
               RD_iptItemTotal: $('#RD_iptItemTotal').val(),
               RD_iptItemIgv: $('#RD_iptItemIgv').val(),
               RD_iptItemDetalleAdicional: $('#RD_iptItemDetalleAdicional').val(),
               RD_iptMoneda: $('#RD_iptMoneda').val(),
               RD_iptTipoCambio: $('#RD_iptTipoCambio').val()
        }
      })
      .done(function(jsn){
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
        url: '/facturacion/wsg/procesos-registro-documento/agregar-dscto-total',
        data: {
          RD_iptDescuento: $('#RD_iptDescuento').val()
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
        url: '/facturacion/wsg/procesos-registro-documento/agregar-otros-cargos',
        data: {
          RD_iptOtrosCargos: $('#RD_iptOtrosCargos').val()
        }
      })
      .done(function(jsn){

        if(jsn.status == 2)
        {
          obtenerCalculosTotales();
        }

      });
    });

    $(document).on('click', '.RD_btnQuitarItem', function(e){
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
                url: '/facturacion/wsg/procesos-registro-documento/quitar-item',
                data: {idItem: _idItem}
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

    $('#RD_btnAddDocumentoAnticipo').click(function (e){
      e.preventDefault();
      $.ajax({
        method: 'POST',
        url: '/facturacion/wsg/procesos-registro-documento/agregar-documento-anticipo',
        data: {RD_iptIdDocumentoAnticipo: $('#RD_iptIdDocumentoAnticipo').val(), RD_iptMontoDocumentoAnticipo: $('#RD_iptMontoDocumentoAnticipo').val(), RD_iptSerieDocumentoAnticipo: $('#RD_iptSerieDocumentoAnticipo').val(), RD_iptMonedaDocumentoAnticipo: $('#RD_iptMonedaDocumentoAnticipo').val()}
      })
      .done(function(jsn){
        if(jsn.status == 1)
        {
          if(jsn.error.RD_iptIdDocumentoAnticipo !== undefined && jsn.error.RD_iptIdDocumentoAnticipo != '')
          {
            SetErrMDL('#RD_iptDocumentoAnticipoSerie', true);
          }
          if(jsn.error.RD_iptMontoDocumentoAnticipo !== undefined && jsn.error.RD_iptMontoDocumentoAnticipo != '')
          {
          	SetErrMDL('#RD_iptMontoDocumentoAnticipo', false);
          }
        }
        else if(jsn.status == 2)
        {
          RtrMDL('#RD_iptDocumentoAnticipoSerie', true);
          RtrMDL('#RD_iptIdDocumentoAnticipo', false);
          RtrMDL('#RD_iptSerieDocumentoAnticipo', false);
          RtrMDL('#RD_iptMontoDocumentoAnticipo', false);
          RtrMDL('#RD_iptMonedaDocumentoAnticipo', false);
          loadContentAnticipos();
    			obtenerCalculosTotales();
        }
      });
    });

    $(document).on('click', '.RD_btnQuitarDocumentoAnticipo', function(e){
      e.preventDefault();
      var _idDocumentoAnticipo = $(this).data('iddocumentoanticipo');
      $.ajax({
        method: 'POST',
        url: '/facturacion/wsg/procesos-registro-documento/quitar-documento-anticipo',
        data: {idDocumentoAnticipo: _idDocumentoAnticipo}
      })
      .done(function(jsn){
        loadContentAnticipos();
    		obtenerCalculosTotales();
      });
    });

    $('#RD_btnAddGuia').click(function (e){
      e.preventDefault();
      $.ajax({
        method: 'POST',
        url: '/facturacion/wsg/procesos-registro-documento/agregar-guia',
        data: {RD_iptNroGuia: $('#RD_iptNroGuia').val(), RD_iptTipoGuia: $('#RD_iptTipoGuia').val()}
      })
      .done(function(jsn){
        if(jsn.status == 1)
        {
          if(jsn.error.RD_iptNroGuia !== undefined && jsn.error.RD_iptNroGuia != '')
          {
            SetErrMDL('#RD_iptNroGuia', false);
          }
        }
        else if(jsn.status == 2)
        {
          RtrMDL('#RD_iptNroGuia', false);
          loadContentGuias();
        }
      });
    });

    $(document).on('click', '.RD_btnQuitarGuia', function(e){
      e.preventDefault();
      var _idGuia = $(this).data('idguia');
      $.ajax({
        method: 'POST',
        url: '/facturacion/wsg/procesos-registro-documento/quitar-guia',
        data: {idGuia: _idGuia}
      })
      .done(function(jsn){
        loadContentGuias();
      });
    });

    $('#RD_frmVistaDocumento').ajaxForm({
      dataType: 'json',
      success: function (data){
        if(data.status == 1)
        {
          if(data.error.cliente !== undefined && data.error.cliente != '')
          {
            SetErrMDL('#RD_iptCliente', true);
          }
          if(data.error.RD_iptTipoOperacion !== undefined && data.error.RD_iptTipoOperacion != '')
          {
            SetErrMDL('#RD_iptTipoOperacion', false);
          }
          if(data.error.RD_iptCodigoBienesServiciosDetraccion !== undefined && data.error.RD_iptCodigoBienesServiciosDetraccion != '')
          {
            SetErrMDL('#RD_iptCodigoBienesServiciosDetraccion', false);
          }
          if(data.error.RD_iptPorcentajeDetraccion !== undefined && data.error.RD_iptPorcentajeDetraccion != '')
          {
            SetErrMDL('#RD_iptMontoDetraccion', false);
          }
          if(data.error.RD_iptMontoDetraccion !== undefined && data.error.RD_iptMontoDetraccion != '')
          {
            SetErrMDL('#RD_iptPorcentajeDetraccion', false);
          }
          if(data.error.RD_iptValorReferencialDetraccion !== undefined && data.error.RD_iptValorReferencialDetraccion != '')
          {
            SetErrMDL('#RD_iptValorReferencialDetraccion', false);
          }
          if(data.error.RD_iptNroCtaBancoNacion !== undefined && data.error.RD_iptNroCtaBancoNacion != '')
          {
            SetErrMDL('#RD_iptNroCtaBancoNacion', false);
          }
          if(data.error.RD_iptFechaDescarga !== undefined && data.error.RD_iptFechaDescarga != '')
          {
            SetErrMDL('#RD_iptFechaDescarga', true, true);
          }
          if(data.error.RD_iptFechaConsumo !== undefined && data.error.RD_iptFechaConsumo != '')
          {
            SetErrMDL('#RD_iptFechaConsumo', true, true);
          }
          if(data.error.RD_iptFechaOrden !== undefined && data.error.RD_iptFechaOrden != '')
          {
            SetErrMDL('#RD_iptFechaOrden', true, true);
          }
          if(data.error.RD_iptFechaEmbarque !== undefined && data.error.RD_iptFechaEmbarque != '')
          {
            SetErrMDL('#RD_iptFechaEmbarque', true, true);
          }
        }
        if (data.status == 2){
          location.href = '/#facturacion/vista-documento';
        }
      }
    });

    /*$('#RD_iptDetraccion').click(function(e){
      if ($(this).is(':checked'))
      {
        $('#cntInfoDetraccion').fadeIn();
      }
      else
      {
        $('#cntInfoDetraccion').fadeOut();
      }
    });*/

    $('#RD_iptTipoOperacion').change(function(e){

    	var idItem = $(this).val();

    	if(idItem == 24 || idItem == 25 || idItem == 26 || idItem == 27) // cuando es detracción simple
    	{
    		if(idItem == 25) // detracción de productos hidrobiológicos
    		{
    			$('#RD_cntPuntoOrigenUbigeo').fadeOut();
    			$('#RD_cntPuntoOrigenDireccion').fadeOut();
    			$('#RD_cntPuntoDestinoUbigeo').fadeOut();
    			$('#RD_cntPuntoDestinoDireccion').fadeOut();
    			$('#RD_cntDetalleViaje').fadeOut();
    			$('#RD_cntValorReferencialServicioTransporte').fadeOut();
    			$('#RD_cntValorReferencialCargaEfectiva').fadeOut();
    			$('#RD_cntValorReferencialCargaUtilNominal').fadeOut();
    			$('#RD_cntConfiguracionVehicular').fadeOut();
    			$('#RD_cntCargaUtilVehiculo').fadeOut();
    			$('#RD_cntCargaEfectivaVehiculo').fadeOut();
    			$('#RD_cntValorReferencialTm').fadeOut();

    			$('#RD_cntMatriculaEmbarcacion').fadeIn();
    			$('#RD_cntNombreEmbarcacion').fadeIn();
    			$('#RD_cntDescripcionEspecieVendida').fadeIn();
    			$('#RD_cntCantidadEspecie').fadeIn();
    			$('#RD_cntFechaDescarga').fadeIn();
    			$('#RD_cntLugarDescargaEspecie').fadeIn();
    		}
    		else if(idItem == 26 || idItem == 27) // detracción transporte
    		{
    			$('#RD_cntMatriculaEmbarcacion').fadeOut();
    			$('#RD_cntNombreEmbarcacion').fadeOut();
    			$('#RD_cntDescripcionEspecieVendida').fadeOut();
    			$('#RD_cntCantidadEspecie').fadeOut();
    			$('#RD_cntFechaDescarga').fadeOut();
    			$('#RD_cntLugarDescargaEspecie').fadeOut();

    			$('#RD_cntPuntoOrigenUbigeo').fadeIn();
    			$('#RD_cntPuntoOrigenDireccion').fadeIn();
    			$('#RD_cntPuntoDestinoUbigeo').fadeIn();
    			$('#RD_cntPuntoDestinoDireccion').fadeIn();
    			$('#RD_cntDetalleViaje').fadeIn();
    			$('#RD_cntValorReferencialServicioTransporte').fadeIn();
    			$('#RD_cntValorReferencialCargaEfectiva').fadeIn();
    			$('#RD_cntValorReferencialCargaUtilNominal').fadeIn();
    			$('#RD_cntConfiguracionVehicular').fadeIn();
    			$('#RD_cntCargaUtilVehiculo').fadeIn();
    			$('#RD_cntCargaEfectivaVehiculo').fadeIn();
    			$('#RD_cntValorReferencialTm').fadeIn();
    		}
    		else
    		{
    			$('#RD_cntMatriculaEmbarcacion').fadeOut();
    			$('#RD_cntNombreEmbarcacion').fadeOut();
    			$('#RD_cntDescripcionEspecieVendida').fadeOut();
    			$('#RD_cntCantidadEspecie').fadeOut();
    			$('#RD_cntFechaDescarga').fadeOut();
    			$('#RD_cntLugarDescargaEspecie').fadeOut();

    			$('#RD_cntPuntoOrigenUbigeo').fadeOut();
    			$('#RD_cntPuntoOrigenDireccion').fadeOut();
    			$('#RD_cntPuntoDestinoUbigeo').fadeOut();
    			$('#RD_cntPuntoDestinoDireccion').fadeOut();
    			$('#RD_cntDetalleViaje').fadeOut();
    			$('#RD_cntValorReferencialServicioTransporte').fadeOut();
    			$('#RD_cntValorReferencialCargaEfectiva').fadeOut();
    			$('#RD_cntValorReferencialCargaUtilNominal').fadeOut();
    			$('#RD_cntConfiguracionVehicular').fadeOut();
    			$('#RD_cntCargaUtilVehiculo').fadeOut();
    			$('#RD_cntCargaEfectivaVehiculo').fadeOut();
    			$('#RD_cntValorReferencialTm').fadeOut();
    		}

    		$('#cntInfoDetraccion').fadeIn();
    	}
    	else
    	{
    		$('#cntInfoDetraccion').fadeOut();
    	}
    })

    $('#RD_iptPagoAnticipo').click(function(e){
    	if ($(this).is(':checked'))
      {
      	//$('#cntInfoAnticipo').fadeIn();
      	SetDsblMDL('#RD_iptAnticipo', false);
      	RtrMDL('#RD_iptAnticipo', false);
      }
      else
      {
      	//$('#cntInfoAnticipo').fadeOut();
      	ClsDsblMDL('#RD_iptAnticipo', false);
      	RtrMDL('#RD_iptAnticipo', false);
      }
    });

    $('#RD_iptAnticipo').click(function(e){
    	if ($(this).is(':checked'))
      {
      	SetDsblMDL('#RD_iptPagoAnticipo', false);
      	RtrMDL('#RD_iptPagoAnticipo', false);
      	$('#cntInfoAnticipo').fadeIn();
      }
      else
      {
      	ClsDsblMDL('#RD_iptPagoAnticipo', false);
      	RtrMDL('#RD_iptPagoAnticipo', false);
      	$('#cntInfoAnticipo').fadeOut();
      }
    });

    $('#RD_btnCancelar').click(function(e){
      e.preventDefault();
      location.href = '/#facturacion/listado-documento';
    });
  }

  function loadContentDetalle()
  {
    $('#RD_contentListadoItems').load('/facturacion/wsg/procesos-registro-documento/obtener-listado-items/');
  }

  function loadContentGuias()
  {
    $('#RD_cntNroGuia').load('/facturacion/wsg/procesos-registro-documento/obtener-listado-guias/');
  }

  function loadContentAnticipos()
  {
  	$('#RD_cntListaDocumentosAnticipados').load('/facturacion/wsg/procesos-registro-documento/obtener-listado-anticipos/');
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

  function obtenerCalculosTotales()
  {
    $.ajax({
      method: 'POST',
      url: '/facturacion/wsg/procesos-registro-documento/calculos-totales',
      data: {}
    })
    .done(function(jsn){
      if(jsn.status == 2)
      {
        $('#RD_cntTotalExoneradas').html(jsn.data.operaciones_exoneradas);
        $('#RD_cntTotalInafectas').html(jsn.data.operaciones_inafectas);
        $('#RD_cntTotalGravadas').html(jsn.data.operaciones_gravadas);
        $('#RD_cntTotalGratuitas').html(jsn.data.operaciones_gratuitas);
        $('#RD_cntTotalAnticipos').html(jsn.data.operaciones_anticipos);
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
        $('#RD_cntTotalAnticipos').html('0.00');
        $('#RD_cntTotalIgv').html('0.00');
        $('#RD_cntTotalDescuento').html('0.00');
        $('#RD_cntTotalDocumento').html('0.00');
        RtrMDL('#RD_iptTotalLetras', false);
      }
    });
  }
</script>
