<form class="mdl-grid" name="frm" id="RD_frmActualizarVistaDocumento" action="/facturacion/wsg/procesos-modificar-documento/actualizar-documento" method="post">
  <input type="hidden" name="RD_iptIdDocumento" id="RD_iptIdDocumento" value="{{ rsFctDocumento['doc_id'] }}" />
  <input type="hidden" name="RD_iptIdTipoDocumento" id="RD_iptIdTipoDocumento" value="{{ rsFctDocumento['tdd_id'] }}" />
  <input type="hidden" name="RD_iptIdCliente" id="RD_iptIdCliente" value="{{ rsFctDocumento['doc_cli_id'] }}" />
  <input type="hidden" name="RD_iptPlanCuenta" id="RD_iptPlanCuenta" value="{{ rsFctDocumento['pcn_id'] }}" />
  <div class="mdl-cell mdl-cell--12-col">
    <h4>
      Modificación de Documento Electrónico | {{ rsFctDocumento['tdd_nombre'] }}
    </h4>
  </div>

  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
  	<div class="mdl-grid">
  		<div class="mdl-cell mdl-cell--10-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptCliente" id="RD_iptCliente" type="text" value="{{ rsFctDocumento['doc_cli_nro_documento']}} - {{ rsFctDocumento['doc_cli_nombre']}}">
          <label class="mdl-textfield__label" for="RD_iptCliente">Cliente*</label>
          <span class="mdl-textfield__error">Seleccione el cliente</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--2-col mdl-typography--text-right mdl-cell--middle">
        <button class="mdl-button mdl-js-button mdl-button--icon mdl-button--colored" id="RD_btnEditCliente"><i class="material-icons">person_add</i></button>
      </div>
      {#<div class="mdl-cell mdl-cell--5-col">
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
            <option value="{{ tipoOperacion['cto_id'] }}"{% if rsFctDocumento['doc_cto_id'] == tipoOperacion['cto_id'] %} selected="selected"{% endif %}>{{ tipoOperacion['cto_descripcion'] }}</option>
          {% endfor %}
          </select>
          <label class="mdl-textfield__label" for="RD_iptTipoOperacion">Tipo de operación</label>
          <span class="mdl-textfield__error">Seleccione el tipo</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--6-col">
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
      <div class="mdl-cell mdl-cell--2-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptTipoCambio" id="RD_iptTipoCambio" type="text" value="{{ rsFctDocumento['doc_tipo_cambio'] }}">
          <label class="mdl-textfield__label" for="RD_iptTipoCambio">Tipo cambio</label>
          <span class="mdl-textfield__error">Ingrese tipo cambio</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--2-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptCodigoLocal" id="RD_iptCodigoLocal" type="text" value="{{ rsFctDocumento['doc_codigo_local'] }}">
          <label class="mdl-textfield__label" for="RD_iptCodigoLocal">Código de Local</label>
          <span class="mdl-textfield__error">Código de local</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
        	<label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect {%if rsFctDocumento['doc_deduccion_anticipo'] == 1%}is-disabled{%endif%}" for="RD_iptPagoAnticipo">
            <input type="checkbox" id="RD_iptPagoAnticipo" name="RD_iptPagoAnticipo" class="mdl-checkbox__input" value="1" {%if rsFctDocumento['doc_pago_anticipado'] == 1%}checked{%endif%}  {%if rsFctDocumento['doc_deduccion_anticipo'] == 1%}disabled{%endif%}>
            <span class="mdl-checkbox__label">Emisión por pago anticipado</span>
          	<span class="mdl-textfield__error">Seleccione la opción</span>
          </label>
        </div>
  		</div>
      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
        	<label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect {%if rsFctDocumento['doc_pago_anticipado'] == 1%}is-disabled{%endif%}" for="RD_iptAnticipo">
            <input type="checkbox" id="RD_iptAnticipo" name="RD_iptAnticipo" class="mdl-checkbox__input" value="1" {%if rsFctDocumento['doc_deduccion_anticipo'] == 1%}checked{%endif%} {%if rsFctDocumento['doc_pago_anticipado'] == 1%}disabled{%endif%}>
            <span class="mdl-checkbox__label">Emisión para deducir anticipo</span>
          	<span class="mdl-textfield__error">Seleccione la opción</span>
          </label>
        </div>
  		</div>

  	</div>
  </div>

  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp" id="cntInfoAnticipo" {%if rsFctDocumento['doc_deduccion_anticipo'] == '1'%} {%else%}style="display: none;"{%endif%}>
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
		        <button type="button" class="mdl-button mdl-js-button mdl-button--icon mdl-button--colored" id="RD_btnAddDocumentoAnticipo"><i class="material-icons">note_add</i></button>
		      </div>
	      </div>
      </div>
      <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-cell--middle" id="RD_cntListaDocumentosAnticipados">

      </div>
  	</div>
  </div>

  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp" id="cntInfoDetraccion" {%if rsFctDocumento['doc_detraccion'] == 0 %}style="display: none;"{%endif%}>
  	<div class="mdl-grid mdl-grid--no-margin_ext">
  		<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="RD_iptCodigoBienesServiciosDetraccion" id="RD_iptCodigoBienesServiciosDetraccion">
            <option value="0">Seleccione...</option>
          {% for bienServicio in rsFctCodigosBienServicio %}
            <option value="{{ bienServicio['cbs_id'] }}"{%if rsFctDocumento['doc_detraccion_cbs_id'] == bienServicio['cbs_id']%} selected="selected"{%endif%}>{{ bienServicio['cbs_descripcion'] }}</option>
          {% endfor %}
          </select>
          <label class="mdl-textfield__label" for="RD_iptCodigoBienesServiciosDetraccion">Código bienes servicios*</label>
          <span class="mdl-textfield__error">Ingrese el monto</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptPorcentajeDetraccion" id="RD_iptPorcentajeDetraccion" type="text" value="{{ rsFctDocumento['doc_detraccion_porcentaje'] }}">
          <label class="mdl-textfield__label" for="RD_iptPorcentajeDetraccion">Detracción %*</label>
          <span class="mdl-textfield__error">Ingrese el procentaje</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptMontoDetraccion" id="RD_iptMontoDetraccion" type="text" value="{{ rsFctDocumento['doc_detraccion_monto'] }}">
          <label class="mdl-textfield__label" for="RD_iptMontoDetraccion">Monto detracción*</label>
          <span class="mdl-textfield__error">Ingrese el monto</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptNroCtaBancoNacion" id="RD_iptNroCtaBancoNacion" type="text" value="{{ rsFctDocumento['doc_detraccion_nro_cuenta'] }}">
          <label class="mdl-textfield__label" for="RD_iptNroCtaBancoNacion">Nro cta banco Nación</label>
          <span class="mdl-textfield__error">Ingrese nro de cta</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--2-col-tablet mdl-cell--2-col-phone" id="RD_cntMatriculaEmbarcacion" {%if rsFctDocumento['doc_cto_id'] != '25'%}style="display: none;"{%endif%}>
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptMatriculaEmbarcacion" id="RD_iptMatriculaEmbarcacion" type="text" value="{{ rsFctDocumento['doc_detraccion_matricula_embarcacion'] }}">
          <label class="mdl-textfield__label" for="RD_iptMatriculaEmbarcacion">Matrícula embarcación</label>
          <span class="mdl-textfield__error">Ingrese el dato</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--2-col mdl-cell--2-col-tablet mdl-cell--2-col-phone" id="RD_cntNombreEmbarcacion" {%if rsFctDocumento['doc_cto_id'] != '25'%}style="display: none;"{%endif%}>
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptNombreEmbarcacion" id="RD_iptNombreEmbarcacion" type="text" value="{{ rsFctDocumento['doc_detraccion_nombre_embarcacion'] }}">
          <label class="mdl-textfield__label" for="RD_iptNombreEmbarcacion">Nombre embarcación</label>
          <span class="mdl-textfield__error">Ingrese el dato</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--2-col mdl-cell--2-col-tablet mdl-cell--2-col-phone" id="RD_cntDescripcionEspecieVendida" {%if rsFctDocumento['doc_cto_id'] != '25'%}style="display: none;"{%endif%}>
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptDescripcionEspecieVendida" id="RD_iptDescripcionEspecieVendida" type="text" value="{{ rsFctDocumento['doc_detraccion_descripcion_especie'] }}">
          <label class="mdl-textfield__label" for="RD_iptDescripcionEspecieVendida">Descripción especie</label>
          <span class="mdl-textfield__error">Ingrese el dato</span>
        </div>
	    </div>
	    <div class="mdl-cell mdl-cell--2-col mdl-cell--2-col-tablet mdl-cell--2-col-phone" id="RD_cntCantidadEspecie" {%if rsFctDocumento['doc_cto_id'] != '25'%}style="display: none;"{%endif%}>
	      <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
	        <input class="mdl-textfield__input" name="RD_iptCantidadEspecie" id="RD_iptCantidadEspecie" type="text" value="{{ rsFctDocumento['doc_detraccion_cantidad_especie'] }}">
	        <label class="mdl-textfield__label" for="RD_iptCantidadEspecie">Cantidad especie</label>
	        <span class="mdl-textfield__error">Ingrese el dato</span>
	      </div>
	    </div>
	    <div class="mdl-cell mdl-cell--2-col mdl-cell--2-col-tablet mdl-cell--2-col-phone" id="RD_cntFechaDescarga" {%if rsFctDocumento['doc_cto_id'] != '25'%}style="display: none;"{%endif%}>
	      <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
	        <input class="mdl-textfield__input" name="RD_iptFechaDescarga" id="RD_iptFechaDescarga" type="text" value="{{ rsFctDocumento['doc_detraccion_fecha_descarga_format'] }}">
	        <label class="mdl-textfield__label" for="RD_iptFechaDescarga">Fecha descarga</label>
	        <span class="mdl-textfield__error">Ingrese el dato</span>
	      </div>
	    </div>
	    <div class="mdl-cell mdl-cell--2-col mdl-cell--2-col-tablet mdl-cell--2-col-phone" id="RD_cntLugarDescargaEspecie" {%if rsFctDocumento['doc_cto_id'] != '25'%}style="display: none;"{%endif%}>
	      <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
	        <input class="mdl-textfield__input" name="RD_iptLugarDescargaEspecie" id="RD_iptLugarDescargaEspecie" type="text" value="{{ rsFctDocumento['doc_detraccion_lugar_descarga'] }}">
	        <label class="mdl-textfield__label" for="RD_iptLugarDescargaEspecie">lugar de descarga</label>
	        <span class="mdl-textfield__error">Ingrese el dato</span>
	      </div>
	    </div>


      <div class="mdl-cell mdl-cell--2-col mdl-cell--3-col-tablet mdl-cell--2-col-phone" id="RD_cntPuntoOrigenUbigeo" {%if rsFctDocumento['doc_cto_id'] != '26' and rsFctDocumento['doc_cto_id'] != '27'%}style="display: none;"{%endif%}>
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptPuntoOrigenUbigeo" id="RD_iptPuntoOrigenUbigeo" type="text" value="{{ rsFctDocumento['doc_detraccion_ubigeo_punto_origen'] }}">
          <label class="mdl-textfield__label" for="RD_iptPuntoOrigenUbigeo">P. Origen (Ubigeo)</label>
          <span class="mdl-textfield__error">Ingrese el dato</span>
        </div>
	    </div>
      <div class="mdl-cell mdl-cell--4-col mdl-cell--5-col-tablet mdl-cell--2-col-phone" id="RD_cntPuntoOrigenDireccion" {%if rsFctDocumento['doc_cto_id'] != '26' and rsFctDocumento['doc_cto_id'] != '27'%}style="display: none;"{%endif%}>
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptPuntoOrigenDireccion" id="RD_iptPuntoOrigenDireccion" type="text" value="{{ rsFctDocumento['doc_detraccion_punto_origen'] }}">
          <label class="mdl-textfield__label" for="RD_iptPuntoOrigenDireccion">P. Origen (Dirección)</label>
          <span class="mdl-textfield__error">Ingrese el dato</span>
        </div>
	    </div>
      <div class="mdl-cell mdl-cell--2-col mdl-cell--3-col-tablet mdl-cell--2-col-phone" id="RD_cntPuntoDestinoUbigeo" {%if rsFctDocumento['doc_cto_id'] != '26' and rsFctDocumento['doc_cto_id'] != '27'%}style="display: none;"{%endif%}>
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptPuntoDestinoUbigeo" id="RD_iptPuntoDestinoUbigeo" type="text" value="{{ rsFctDocumento['doc_detraccion_ubigeo_punto_destino'] }}">
          <label class="mdl-textfield__label" for="RD_iptPuntoDestinoUbigeo">P. Destino (Ubigeo)</label>
          <span class="mdl-textfield__error">Ingrese el dato</span>
        </div>
	    </div>
      <div class="mdl-cell mdl-cell--4-col mdl-cell--5-col-tablet mdl-cell--2-col-phone" id="RD_cntPuntoDestinoDireccion" {%if rsFctDocumento['doc_cto_id'] != '26' and rsFctDocumento['doc_cto_id'] != '27'%}style="display: none;"{%endif%}>
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptPuntoDestinoDireccion" id="RD_iptPuntoDestinoDireccion" type="text" value="{{ rsFctDocumento['doc_detraccion_punto_destino'] }}">
          <label class="mdl-textfield__label" for="RD_iptPuntoDestinoDireccion">P. Destino (Dirección)</label>
          <span class="mdl-textfield__error">Ingrese el dato</span>
        </div>
	    </div>

      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone" id="RD_cntDetalleViaje" {%if rsFctDocumento['doc_cto_id'] != '26' and rsFctDocumento['doc_cto_id'] != '27'%}style="display: none;"{%endif%}>
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptDetalleViaje" id="RD_iptDetalleViaje" type="text" value="{{ rsFctDocumento['doc_detraccion_detalle_viaje'] }}">
          <label class="mdl-textfield__label" for="RD_iptDetalleViaje">Detalle del viaje</label>
          <span class="mdl-textfield__error">Ingrese el dato</span>
        </div>
	    </div>
      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone" id="RD_cntValorReferencialServicioTransporte" {%if rsFctDocumento['doc_cto_id'] != '26' and rsFctDocumento['doc_cto_id'] != '27'%}style="display: none;"{%endif%}>
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptValorReferencialServicioTransporte" id="RD_iptValorReferencialServicioTransporte" type="text" value="{{ rsFctDocumento['doc_detraccion_valref_servicio_transporte'] }}">
          <label class="mdl-textfield__label" for="RD_iptValorReferencialServicioTransporte">Val.Ref. Servicio transporte</label>
          <span class="mdl-textfield__error">Ingrese el dato</span>
        </div>
	    </div>
      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone" id="RD_cntValorReferencialCargaEfectiva" {%if rsFctDocumento['doc_cto_id'] != '26' and rsFctDocumento['doc_cto_id'] != '27'%}style="display: none;"{%endif%}>
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptValorReferencialCargaEfectiva" id="RD_iptValorReferencialCargaEfectiva" type="text" value="{{ rsFctDocumento['doc_detraccion_valref_carga_efectiva'] }}">
          <label class="mdl-textfield__label" for="RD_iptValorReferencialCargaEfectiva">Val.Ref. Carga efectiva</label>
          <span class="mdl-textfield__error">Ingrese el dato</span>
        </div>
	    </div>
      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone" id="RD_cntValorReferencialCargaUtilNominal" {%if rsFctDocumento['doc_cto_id'] != '26' and rsFctDocumento['doc_cto_id'] != '27'%}style="display: none;"{%endif%}>
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptValorReferencialCargaUtilNominal" id="RD_iptValorReferencialCargaUtilNominal" type="text" value="{{ rsFctDocumento['doc_detraccion_valref_carga_util_nominal'] }}">
          <label class="mdl-textfield__label" for="RD_iptValorReferencialCargaUtilNominal">Val.Ref. Carga útil nominal</label>
          <span class="mdl-textfield__error">Ingrese el dato</span>
        </div>
	    </div>

      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone" id="RD_cntConfiguracionVehicular" {%if rsFctDocumento['doc_cto_id'] != '26' and rsFctDocumento['doc_cto_id'] != '27'%}style="display: none;"{%endif%}>
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptConfiguracionVehicular" id="RD_iptConfiguracionVehicular" type="text" value="{{ rsFctDocumento['doc_detraccion_configuracion_vehicular'] }}">
          <label class="mdl-textfield__label" for="RD_iptConfiguracionVehicular">Condiguración vehicular</label>
          <span class="mdl-textfield__error">Ingrese el dato</span>
        </div>
	    </div>
      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone" id="RD_cntCargaUtilVehiculo" {%if rsFctDocumento['doc_cto_id'] != '26' and rsFctDocumento['doc_cto_id'] != '27'%}style="display: none;"{%endif%}>
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptCargaUtilVehiculo" id="RD_iptCargaUtilVehiculo" type="text" value="{{ rsFctDocumento['doc_detraccion_carga_util_tm'] }}">
          <label class="mdl-textfield__label" for="RD_iptCargaUtilVehiculo">Carga útil en TM del vehiculo</label>
          <span class="mdl-textfield__error">Ingrese el dato</span>
        </div>
	    </div>
      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone" id="RD_cntCargaEfectivaVehiculo" {%if rsFctDocumento['doc_cto_id'] != '26' and rsFctDocumento['doc_cto_id'] != '27'%}style="display: none;"{%endif%}>
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptCargaEfectivaVehiculo" id="RD_iptCargaEfectivaVehiculo" type="text" value="{{ rsFctDocumento['doc_detraccion_carga_efectiva_tm'] }}">
          <label class="mdl-textfield__label" for="RD_iptCargaEfectivaVehiculo">Carga efectiva en TM del vehiculo</label>
          <span class="mdl-textfield__error">Ingrese el dato</span>
        </div>
	    </div>
      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone" id="RD_cntValorReferencialTm" {%if rsFctDocumento['doc_cto_id'] != '26' and rsFctDocumento['doc_cto_id'] != '27'%}style="display: none;"{%endif%}>
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptValorReferencialTm" id="RD_iptValorReferencialTm" type="text" value="{{ rsFctDocumento['doc_detraccion_valor_referencial_tm'] }}">
          <label class="mdl-textfield__label" for="RD_iptValorReferencialTm">Valor referencial por TM</label>
          <span class="mdl-textfield__error">Ingrese el dato</span>
        </div>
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

  <div class="mdl-cell mdl-cell--4-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--2-col-phone mdl-typography--text-right">
        <p><strong><small>Gravadas:</small></strong><h5 id="RD_cntTotalGravadas">{% if rsFctDocumento['doc_total_gravadas'] != '' %}{{ rsFctDocumento['doc_total_gravadas'] }}{% else %}0.00{% endif %}</h5></p>
      </div>
      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--2-col-phone mdl-typography--text-right">
        <p><strong><small>Inafectas:</small></strong><h5 id="RD_cntTotalInafectas">{% if rsFctDocumento['doc_total_inafectas'] != '' %}{{ rsFctDocumento['doc_total_inafectas'] }}{% else %}0.00{% endif %}</h5></p>
      </div>
      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--2-col-phone mdl-typography--text-right">
        <p><strong><small>Exoneradas:</small></strong><h5 id="RD_cntTotalExoneradas">{% if rsFctDocumento['doc_total_exoneradas'] != '' %}{{ rsFctDocumento['doc_total_exoneradas'] }}{% else %}0.00{% endif %}</h5></p>
      </div>
      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--2-col-phone mdl-typography--text-right">
        <p><strong><small>Gratuitas:</small></strong><h5 id="RD_cntTotalGratuitas">{% if rsFctDocumento['doc_total_gratuitas'] != '' %}{{ rsFctDocumento['doc_total_gratuitas'] }}{% else %}0.00{% endif %}</h5></p>
      </div>
      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--2-col-phone mdl-typography--text-right">
        <p><strong><small>Anticipos:</small></strong><h5 id="RD_cntTotalAnticipos">{% if rsFctDocumento['doc_total_anticipos'] != '' %}{{ rsFctDocumento['doc_total_anticipos'] }}{% else %}0.00{% endif %}</h5></p>
      </div>

      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--2-col-phone mdl-typography--text-right">
        <p><strong><small>IGV {{ procentajeIGV }}%:</small></strong><h5 id="RD_cntTotalIgv">{% if rsFctDocumento['doc_igv'] != '' %}{{ rsFctDocumento['doc_igv'] }}{% else %}0.00{% endif %}</h5></p>
      </div>
    </div>
  </div>

  <div class="mdl-cell mdl-cell--4-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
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

  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptNroOrden" id="RD_iptNroOrden" type="text" value="{{ rsFctDocumento['doc_orden_compra_nro'] }}">
          <label class="mdl-textfield__label" for="RD_iptNroOrden">Nro Orden Compra/Servicio</label>
          <span class="mdl-textfield__error">Ingrese el nro de orden</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptFechaOrden" id="RD_iptFechaOrden" type="text" value="{{ rsFctDocumento['doc_orden_compra_fecha'] }}">
          <label class="mdl-textfield__label" for="RD_iptFechaOrden">Fecha del Orden</label>
          <span class="mdl-textfield__error">Seleccione la fecha de la orden</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptNroContenedor" id="RD_iptNroContenedor" type="text" value="{{ rsFctDocumento['doc_nro_contenedor'] }}">
          <label class="mdl-textfield__label" for="RD_iptNroContenedor">Nro Contenedor</label>
          <span class="mdl-textfield__error">Ingrese el nro de contenedor</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptCondicionVenta" id="RD_iptCondicionVenta" type="text" value="{{ rsFctDocumento['doc_condicion_venta'] }}">
          <label class="mdl-textfield__label" for="RD_iptCondicionVenta">Condición de Venta</label>
          <span class="mdl-textfield__error">Ingrese la dondición de venta</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptFechaEmbarque" id="RD_iptFechaEmbarque" type="text" value="{{ rsFctDocumento['doc_fecha_embarque'] }}">
          <label class="mdl-textfield__label" for="RD_iptFechaEmbarque">Fecha de Embarque</label>
          <span class="mdl-textfield__error">Seleccione la fecha de embarque</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptPesoNeto" id="RD_iptPesoNeto" type="text" value="{{ rsFctDocumento['doc_peso_neto'] }}">
          <label class="mdl-textfield__label" for="RD_iptPesoNeto">Peso Neto</label>
          <span class="mdl-textfield__error">Ingrese el peso neto</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptPesoBruto" id="RD_iptPesoBruto" type="text" value="{{ rsFctDocumento['doc_peso_bruto'] }}">
          <label class="mdl-textfield__label" for="RD_iptPesoBruto">Peso Bruto</label>
          <span class="mdl-textfield__error">Ingrese el peso bruto</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptEmpaque" id="RD_iptEmpaque" type="text" value="{{ rsFctDocumento['doc_empaque'] }}">
          <label class="mdl-textfield__label" for="RD_iptEmpaque">Empaque</label>
          <span class="mdl-textfield__error">Ingrese el empaque</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RD_iptVapor" id="RD_iptVapor" type="text" value="{{ rsFctDocumento['doc_vapor'] }}">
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
      minLength: 4,
      dataTextField: "codigo_cliente",
      headerTemplate: '<div class="dropdown-header k-widget k-header">' +
                                '<span>Nro</span>' +
                                '<span>Cliente</span>' +
                            '</div><div class="noDataMessage">No se ha encontrado el cliente</div>',
      template: '<span class="k-state-default"><p>#: data.codigo #</p></span>' +
                  '<span class="k-state-default"><p>#: data.nombre #</p></span>',
      select: function(e){
        var itemSelected = this.dataItem(e.item.index());
        //enviarID
        $('#RD_iptIdCliente').val(itemSelected['id']);

        $.ajax({
          method: 'POST',
          url: '/facturacion/wsg/procesos-modificar-documento/asignar-cliente',
          data: {RD_iptIdCliente: $('#RD_iptIdCliente').val(),
                 RD_iptIdDocumento: $('#RD_iptIdDocumento').val()
          }
        });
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
        //$('#RD_iptCliente').val('');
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
    //obtenerCalculosTotales();
    loadContentGuias();
    loadContentAnticipos();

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
        SetKdDtMDL('#RD_iptFechaEmbarque');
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
                	$("[for='RD_iptEmpresaPersona']").next().html(data.error.RD_iptEmpresaPersona);
                  SetErrMDL('#RD_iptEmpresaPersona', false);
                }
                if(data.error.RD_iptTipoDocumentoIdentidad !== undefined && data.error.RD_iptTipoDocumentoIdentidad != '')
                {
                	$("[for='RD_iptTipoDocumentoIdentidad']").next().html(data.error.RD_iptTipoDocumentoIdentidad);
                  SetErrMDL('#RD_iptTipoDocumentoIdentidad', false);
                }
                if(data.error.RD_iptNroDocumentoIdentidad !== undefined && data.error.RD_iptNroDocumentoIdentidad != '')
                {
                	$("[for='RD_iptNroDocumentoIdentidad']").next().html(data.error.RD_iptNroDocumentoIdentidad);
                  SetErrMDL('#RD_iptNroDocumentoIdentidad', false);
                }
                if(data.error.RD_iptEmail !== undefined && data.error.RD_iptEmail != '')
                {
                	$("[for='RD_iptEmail']").next().html(data.error.RD_iptEmail);
                  SetErrMDL('#RD_iptEmail', false);
                }
                if(data.error.RD_iptDireccion !== undefined && data.error.RD_iptDireccion != '')
                {
                	$("[for='RD_iptDireccion']").next().html(data.error.RD_iptDireccion);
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

    $('#RD_btnAddDocumentoAnticipo').click(function (e){
      e.preventDefault();
      $.ajax({
        method: 'POST',
        url: '/facturacion/wsg/procesos-modificar-documento/agregar-documento-anticipo',
        //data: {RD_iptIdDocumentoAnticipo: $('#RD_iptIdDocumentoAnticipo').val(), RD_iptMontoDocumentoAnticipo: $('#RD_iptMontoDocumentoAnticipo').val(), RD_iptSerieDocumentoAnticipo: $('#RD_iptSerieDocumentoAnticipo').val(), RD_iptMonedaDocumentoAnticipo: $('#RD_iptMonedaDocumentoAnticipo').val()}
        data: {RD_iptIdDocumentoAnticipo: $('#RD_iptIdDocumentoAnticipo').val(), RD_iptMontoDocumentoAnticipo: $('#RD_iptMontoDocumentoAnticipo').val(), RD_iptIdDocumento: _idDocumento}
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

    $('#RD_btnAddGuia').click(function (e){
      e.preventDefault();
      $.ajax({
        method: 'POST',
        url: '/facturacion/wsg/procesos-modificar-documento/agregar-guia',
        data: {RD_iptIdDocumento: _idDocumento, RD_iptNroGuia: $('#RD_iptNroGuia').val(), RD_iptTipoGuia: $('#RD_iptTipoGuia').val()}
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

    $('#RD_btnCancelar').click(function (e){
      e.preventDefault(e);
      location.href = '/#facturacion/listado-documento';
    });
  }

  function loadContentDetalle()
  {
    $('#RD_contentListadoItems').load('/facturacion/wsg/procesos-modificar-documento/obtener-listado-items/', {idDocumento: _idDocumento}, function( response, status, xhr ){
      if ( status == "success" )
      {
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
    	}
    });
  }

  function loadContentGuias()
  {
    $('#RD_cntNroGuia').load('/facturacion/wsg/procesos-modificar-documento/obtener-listado-guias/', {idDocumento: _idDocumento}, function( response, status, xhr ){
    	if( status == "success" )
    	{
    		//$(document).on('click', '.RD_btnQuitarGuia', function(e){
		    $('.RD_btnQuitarGuia').click(function(e){
		      e.preventDefault();
		      var _idGuia = $(this).data('idguia');

		      MainDialog({
		        tipo: 'confirm',
		        titulo: '¡Confirmar!',
		        contenido: 'Esta por eliminar en Número de Guía: .¿Desea procesar la acción?',
		        idDialog: '#BP_DialogConfirm',
		        botones: {
		          aceptar: {
		            idAceptar: '#BP_btnDialogConfirmar',
		            click: function(){
		              $.ajax({
		                method: 'POST',
		                url: '/facturacion/wsg/procesos-modificar-documento/quitar-guia',
		                data: {idDocumento: _idDocumento, idGuia: _idGuia}
		              })
		              .done(function(jsn){
		                loadContentGuias();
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

  function loadContentAnticipos()
  {
    $('#RD_cntListaDocumentosAnticipados').load('/facturacion/wsg/procesos-modificar-documento/obtener-listado-anticipos/', {idDocumento: _idDocumento}, function( response, status, xhr ){
    	if( status == "success" )
    	{
		    $('.RD_btnQuitarDocumentoAnticipo').click(function(e){
		      e.preventDefault();
		      var _idDocumentoAnticipo = $(this).data('iddocumentoanticipo');

		      MainDialog({
		        tipo: 'confirm',
		        titulo: '¡Confirmar!',
		        contenido: 'Esta por eliminar en Número de documento de anticipo: .¿Desea procesar la acción?',
		        idDialog: '#BP_DialogConfirm',
		        botones: {
		          aceptar: {
		            idAceptar: '#BP_btnDialogConfirmar',
		            click: function(){
		              $.ajax({
		                method: 'POST',
		                url: '/facturacion/wsg/procesos-modificar-documento/quitar-documento-anticipo',
		                data: {idDocumento: _idDocumento, idDocumentoAnticipo: _idDocumentoAnticipo}
		              })
		              .done(function(jsn){
		                loadContentAnticipos();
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
        $('#RD_cntTotalAnticipos').html(jsn.data.operaciones_anticipos);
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
        $('#RD_cntTotalAnticipos').html('0.00');
      }
    });
  }
</script>
