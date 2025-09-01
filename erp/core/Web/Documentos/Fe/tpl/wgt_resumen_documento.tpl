{% if !verDocumento %}
<div class="mdl-grid">
  <div class="mdl-cell mdl-cell--12-col mdl-cell--middle">
    <h4>El Documento no puede ser mostrado, consulte al administrador del sistema.</h4>
  </div> 
</div>
{% else %}
<div class="mdl-grid mdl-grid--no-margin_ext">
  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
    <h5>Nro Documento N°: {{ rsDcnDocumento['dcu_serie'] }} - {{ rsDcnDocumento['dcu_numero'] }} </h5>
  </div>
  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
    <h5 class="mdl-typography--text-right">
          {{ rsDcnClaseDocumento['cdo_nombre'] }}: <span>{{ rsDcnTipoDocumento['tdo_nombre'] }}</span>
    </h5>
  </div>

  <div class="mdl-cell mdl-cell--7-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
  	<div class="mdl-grid mdl-grid--no-margin_ext">
	  {% if rsDcnDocumentoRegimen %}
	      			{% if rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 1 %}
	      				<div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
			            <p><small><strong>Moneda:</strong></small></p>
			            <p>{{ rsTipoMoneda['tim_codigo'] }}</p>
			          </div>
			          <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
			            <p><small><strong>Monto a pagar:</strong></small></p>
			            <p>{{ rsDcnDocumento['dcu_importe'] }}</p>
			          </div>

	      			{% elseif rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 2 %}
	      				<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
			            <p>Regimen aplicado a este documento: DETRACCIÓN</p>
			          </div>
			          <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				          <p><small><strong>Moneda:</strong></small></p>
				          <p>{{ rsTipoMoneda['tim_codigo'] }}</p>
				        </div>
			          <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
			          	<p><small><strong>Porcentaje:</strong></small></p>
			            <p>{{ rsDcnDocumentoRegimen['drc_pct'] }}</p>
			          </div>
			          <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
			          	<p><small><strong>Monto detracción:</strong></small></p>
			            <p>{{ rsDcnDocumentoRegimen['drc_monto_pct'] }}</p>
			          </div>
			          <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
			          	<p><small><strong>Importe a pagar:</strong></small></p>
			            <p>{{ rsDcnDocumentoRegimen['drc_importe_total'] }}</p>
			          </div>
			          {% if rsDcnDocumentoRegimen['drc_tim_id'] != '' %}
				          <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				          	<p><small><strong>Moneda cambio:</strong></small></p>
				            <p>S/</p>
				          </div>
				          <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				          	<p><small><strong>Cambio:</strong></small></p>
				            <p>{{ rsDcnDocumentoRegimen['drc_valor_cambio'] }}</p>
				          </div>
				          <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				          	<p><small><strong>Monto cambio:</strong></small></p>
				            <p>{{ rsDcnDocumentoRegimen['drc_monto_pct_cambio'] }}</p>
				          </div>
				          <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				          	<p><small><strong>Importe cambio:</strong></small></p>
				            <p>{{ rsDcnDocumentoRegimen['drc_importe_total_cambio'] }}</p>
				          </div>
			          {% endif %}

	      			{% elseif rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 3 %}
	      				<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
			            <p>Regimen aplicado a este documento: RETENCIÓN</p>
			          </div>
			          <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				          <p><small><strong>Moneda:</strong></small></p>
				          <p>{{ rsTipoMoneda['tim_codigo'] }}</p>
				        </div>
			          <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
			          	<p><small><strong>Nro pago:</strong></small></p>
			            <p>{{ rsDcnDocumentoRegimen['drc_nro_pago'] }}</p>
			          </div>
			          <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
			          	<p><small><strong>Monto pago:</strong></small></p>
			            <p>{{ rsDcnDocumentoRegimen['drc_monto_pago'] }}</p>
			          </div>
			          <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
			          	<p><small><strong>Retenido:</strong></small></p>
			            <p>{{ rsDcnDocumentoRegimen['drc_monto_pct'] }}</p>
			          </div>
			          <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
			          	<p><small><strong>Importe a pagar:</strong></small></p>
			            <p>{{ rsDcnDocumentoRegimen['drc_importe_total'] }}</p>
			          </div>
			          {% if rsDcnDocumentoRegimen['drc_tim_id'] != '' %}
				          <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				          	<p><small><strong>Moneda:</strong></small></p>
				            <p>S/</p>
				          </div>
				          <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				          	<p><small><strong>Cambio:</strong></small></p>
				            <p>{{ rsDcnDocumentoRegimen['drc_valor_cambio'] }}</p>
				          </div>
				          <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				          	<p><small><strong>Mto pago c.:</strong></small></p>
				            <p>{{ rsDcnDocumentoRegimen['drc_monto_pago_cambio'] }}</p>
				          </div>
				          <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				          	<p><small><strong>Ret. c.:</strong></small></p>
				            <p>{{ rsDcnDocumentoRegimen['drc_monto_pct_cambio'] }}</p>
				          </div>
				          <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				          	<p><small><strong>Importe cambio:</strong></small></p>
				            <p>{{ rsDcnDocumentoRegimen['drc_importe_total_cambio'] }}</p>
				          </div>
			          {% endif %}

	      			{% elseif rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 4 %}
	      				<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
			            <p>Regimen aplicado a este documento: PERCEPCIÓN</p>
			          </div>
			          <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				          <p><small><strong>Moneda:</strong></small></p>
				          <p>{{ rsTipoMoneda['tim_codigo'] }}</p>
				        </div>
			          <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
			          	<p><small><strong>Porcentaje:</strong></small></p>
			            <p>{{ rsDcnDocumentoRegimen['drc_pct'] }}</p>
			          </div>
			          <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
			          	<p><small><strong>Monto detracción:</strong></small></p>
			            <p>{{ rsDcnDocumentoRegimen['drc_monto_pct'] }}</p>
			          </div>
			          <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
			          	<p><small><strong>Importe a pagar:</strong></small></p>
			            <p>{{ rsDcnDocumentoRegimen['drc_importe_total'] }}</p>
			          </div>
	      			{% endif %}

	  {% else %}
	      			<div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
			          <p><small><strong>Moneda:</strong></small></p>
			          <p>{{ rsTipoMoneda['tim_codigo'] }}</p>
			        </div>
			        <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
			          <p><small><strong>Monto a pagar:</strong></small></p>
			          <p>{{ rsDcnDocumento['dcu_importe'] }}</p>
			        </div>
		{% endif %}

			{% if rsDocumentoCuentas != '' %}
						<ul class="demo-list-two mdl-list">
						{% for itemCuenta in rsDocumentoCuentas %}
						  <li class="mdl-list__item mdl-list__item--three-line">
						    <span class="mdl-list__item-primary-content">
						      <i class="material-icons mdl-list__item-avatar">account_balance</i>
						      <span>{{ itemCuenta['efi_nombre_comercial'] }} <small>(<strong>{{ itemCuenta['tcu_nombre'] }}</strong> - {{ itemCuenta['tim_terminacion']|lower }})</small></span>
						      <span class="mdl-list__item-text-body">
						      {% if itemCuenta['dre_tipo'] == 2 %}
						        <strong>CCI</strong>: {{ itemCuenta['drc_codigo_cuenta_interbancaria'] }}
						      {% else %}
						        <strong>Nro. Cta.</strong>: {{ itemCuenta['drc_numero_cuenta'] }}	      
						      {% endif %}
						      </span>
						    </span>
						  </li>
						{% endfor %}
						</ul>
			{% else %}
				<p>No hay cuentas agregadas al documento:</p>
			{% endif %}

		</div>
  </div>
      		
  <div class="mdl-cell mdl-cell--5-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
   	<p><small><strong>Enviado por:</strong></small></p>
    <p>{{rsDcnDocumento['dcu_rte_nombre'] }}</p>
    <p><small>{{rsDcnDocumento['dcu_rte_direccion'] }}</small></p>
    <p>{{rsDcnDocumento['dcu_rte_estado'] }} - {{ rsDcnDocumento['dcu_rte_condicion'] }}</p>
    <hr />
    <p><small><strong>Para:</strong></small></p>
    <p>{{ rsEmpresa['emp_nombre'] }}</p>
    <p>{{ rsEmpresaArea['ema_area'] }}</p>
    <p>Sede: {{ rsLocalidad['loc_nombre'] }}</p>
  </div>

  <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
    <hr />
  </div>
  <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
  	<div class="mdl-grid mdl-grid--no-margin_ext">
  		<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
            <p><small><strong>Fecha de Emisión:</strong></small></p>
            <p>{{ rsDcnDocumento['dcu_fecha_emision_format'] }}</p>
          </div>
          <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
            <p><small><strong>Fecha de Recepción:</strong></small></p>
            <p>{{ rsDcnDocumento['dcu_fecha_recepcion_format'] }} a las {{ rsDcnDocumento['dcu_hora_recepcion_format'] }}</p>
          </div>

          <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
            <p><small><strong>Moneda:</strong></small></p>
            <p>{{ rsTipoMoneda['tim_terminacion'] }}</p>
          </div>
          <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
            <p><small><strong>Monto:</strong></small></p>
            <p>{{ rsDcnDocumento['dcu_importe'] }}</p>
          </div>

          <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
            <p><small><strong>Forma de pago:</strong></small></p>
            <p>{{ rsFormaPago['dfp_nombre'] }}</p>
          </div>
          <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
            <p><small><strong>Condición de pago:</strong></small></p>
            <p>{{ rsDcnDocumento['dcu_condicion_pago'] }}</p>
          </div>
          <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
            <p><small><strong>Fecha de vencimiento:</strong></small></p>
            <p>{{ rsDcnDocumento['dcu_fecha_vencimiento_format'] }}</p>
          </div>
          <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
            <p><small><strong>Semana de vencimiento:</strong></small></p>
            <p>{{ rsDcnDocumento['dcu_semana_vencimiento_format'] }}</p>
          </div>
  	</div>		
  </div>
</div>
{% endif %}