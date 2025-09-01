<script type="text/javascript">
  var startPage = function(){
  	// -------------- Datos Session - Modulo ---------------------- //
		$("#Session_Permiso").text('{{ SessionPermiso }}');
		$("#Session_SubModulo").text('{{ SessionSubModulo }}');
		$("#Session_Modulo").text('{{ SessionModulo }}');
  }
</script>
<div class="mdl-grid">
	
  <div class="mdl-cell mdl-cell--6-col">
    <h4 class="mdl-typography--text-left">
		<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="DA_btnPrevious" {% if previous == '' %} disabled {% endif %}><i class="material-icons">keyboard_arrow_left</i></button>
		<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="DA_btnNext" {% if next == '' %} disabled {% endif %}><i class="material-icons">keyboard_arrow_right</i></button>
		{% if rsDcnDocumento['dcu_cdo_id'] != 5 %}
			<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="DA_btnAdjuntarNotas"><i class="material-icons">remove_red_eye</i> Ver notas</button>
		{% endif %}
	{% if rsDcnDocumento['dcu_estado'] == 2 %} {# Aprobado #}
		{% if rsDcnDocumento['dcu_loc_id'] == 1 %} {# Lima #}
			{% if rsDcnDocumento['dcu_cdo_id'] == 3 %} {# Docs. Servicios Públicos #}
				{% if supervisorContador == 1 and (rsFondo['fon_pfp_id'] == '' or rsFondo['fon_pfp_id'] != 1) %}
					<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="VD_btnProgramarDocumento"><i class="material-icons">check_circle</i> Programar</button>
					<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="VD_btnAnularDocumento"><i class="material-icons">cancel</i> Anular</button>
				{% endif %}
			{% elseif rsDcnDocumento['dcu_cdo_id'] == 1 or rsDcnDocumento['dcu_cdo_id'] == 4  %} {# Docs. Financieros y Otros #}
				{% if tipoUsuario == 3 %} {# Contador #}
					{% if rsDcnDocumento['dcu_tdo_id'] == 13 or rsDcnDocumento['dcu_tdo_id'] == 14 %} {# Factura no domiciliada y Otros #}
						<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="VD_btnDatosAdicionalesDocumento"><i class="material-icons">add_box</i> Datos Ad.</button>
						<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="VD_btnVerificarDocumento"><i class="material-icons">check_circle</i> Verificar</button>
						<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="VD_btnAnularDocumento"><i class="material-icons">cancel</i> Anular</button>
					{% elseif rsDcnDocumento['dcu_tdo_id'] == 19 or rsDcnDocumento['dcu_tdo_id'] == 20 %} {# Planillas y Tributos #}
						{% if supervisorContador == 1 and (rsFondo['fon_pfp_id'] == '' or rsFondo['fon_pfp_id'] != 1) %}
							<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="VD_btnProgramarDocumento"><i class="material-icons">check_circle</i> Programar</button>
							<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="VD_btnAnularDocumento"><i class="material-icons">cancel</i> Anular</button>
						{% endif %}
					{% endif %}
				{% endif %}
			{% endif %}
		{% else %}
			{% if tipoUsuario == 7 %} {# Administrador planta #}
				{% if rsDcnDocumento['dcu_cdo_id'] != 5 %}
					<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="VD_btnAprobarAdmDocumento"><i class="material-icons">check_circle</i> Aprobar-Adm</button>
					<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="VD_btnDesaprobarAdmDocumento"><i class="material-icons">cancel</i> Desaprobar-Adm</button>
				{% endif %}
			{% endif %}
		{% endif%}

	{% elseif rsDcnDocumento['dcu_estado'] == 3 %} {# Desaprobado #}
		{% if supervisorPropietario == 0 %}
     	<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="DA_btnIngresarDocumento"><i class="material-icons">check_circle</i> Ingresar</button>
     	<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="DA_btnEditarDocumento"><i class="material-icons">edit</i> Editar</button>
     	{% endif%}

	{% elseif rsDcnDocumento['dcu_estado'] == 12 %} {# Aprobado-Adm #}
		{% if rsDcnDocumento['dcu_cdo_id'] == 3 %} {# Docs. Servicios Públicos #}
			{% if supervisorContador == 1 and (rsFondo['fon_pfp_id'] == '' or rsFondo['fon_pfp_id'] != 1) %}
				<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="VD_btnProgramarDocumento"><i class="material-icons">check_circle</i> Programar</button>
				<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="VD_btnAnularDocumento"><i class="material-icons">cancel</i> Anular</button>
			{% endif %}
		{% elseif rsDcnDocumento['dcu_cdo_id'] == 1 or rsDcnDocumento['dcu_cdo_id'] == 4  %} {# Docs. Financieros y Otros #}
			{% if tipoUsuario == 3 %} {# Si es usuario contador #}
				{% if rsDcnDocumento['dcu_tdo_id'] == 13 or rsDcnDocumento['dcu_tdo_id'] == 14 %} {# Factura no domiciliada y Otros #}
					<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="VD_btnDatosAdicionalesDocumento"><i class="material-icons">add_box</i> Datos Ad.</button>
					<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="VD_btnVerificarDocumento"><i class="material-icons">check_circle</i> Verificar</button>
					<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="VD_btnAnularDocumento"><i class="material-icons">cancel</i> Anular</button>
				{% elseif rsDcnDocumento['dcu_tdo_id'] == 19 or rsDcnDocumento['dcu_tdo_id'] == 20 %} {# Planillas y Tributos #}
					{% if supervisorContador == 1 and (rsFondo['fon_pfp_id'] == '' or rsFondo['fon_pfp_id'] != 1) %}
						<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="VD_btnProgramarDocumento"><i class="material-icons">check_circle</i> Programar</button>
						<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="VD_btnAnularDocumento"><i class="material-icons">cancel</i> Anular</button>
					{% endif %}
				{% endif %}
			{% endif %}
		{% endif %}

	{% elseif rsDcnDocumento['dcu_estado'] == 13 %} {# Desaprobado-Adm #}
		{% if supervisorPropietario == 1 %}
     	<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="DA_btnAprobarDocumento"><i class="material-icons">check_circle</i> Aprobar</button>
     	<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="DA_btnDesaprobarDocumento"><i class="material-icons">cancel</i> Desaprobar</button>
     	{% endif %}

	{% elseif rsDcnDocumento['dcu_estado'] == 4 %} {# Verificado #}
		{% if supervisorContador == 1 and (rsFondo['fon_pfp_id'] == '' or rsFondo['fon_pfp_id'] != 1) %}
			<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="VD_btnProgramarDocumento"><i class="material-icons">check_circle</i> Programar</button>
			<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="VD_btnCancelarDocumento"><i class="material-icons">cancel</i> Cancelar</button>
		{% endif%}

	{% elseif rsDcnDocumento['dcu_estado'] == 5 %} {# Anulado #}
		{% if rsDcnDocumento['dcu_loc_id'] == 1 %} {# Lima #}
			{% if supervisorPropietario == 1 %}
			<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="DA_btnAprobarDocumento"><i class="material-icons">check_circle</i> Aprobar</button>
			<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="DA_btnDesaprobarDocumento"><i class="material-icons">cancel</i> Desaprobar</button>
			{% endif %}
		{% else %}
			{% if tipoUsuario == 7 %} {# Administrador planta #}
			<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="DA_btnAprobarAdmDocumento"><i class="material-icons">check_circle</i> Aprobar</button>
     		<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="DA_btnDesaprobarAdmDocumento"><i class="material-icons">cancel</i> Desaprobar</button>
			{% endif %}
     	{% endif %}

    {% elseif rsDcnDocumento['dcu_estado'] == 7  %} {# Cancelado #}
	  	{% if tipoUsuario == 3 %} {# Contador #}
     	<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="DA_btnDatosAdicionalesDocumento"><i class="material-icons">add_box</i> Datos Ad.</button>
	    <button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="DA_btnVerificarDocumento"><i class="material-icons">check_circle</i> Verificar</button>
     	<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="DA_btnAnularDocumento"><i class="material-icons">cancel</i> Anular</button>
     	{% endif %}

	  {% endif %}
    </h4>
  </div>

  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
    <h4 class="mdl-typography--text-right">
	  {% if rsDcnDocumento['dcu_estado'] == 9 %}
	  <button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="DA_btnDescargarConstancia"> <i class="material-icons">get_app</i> Constancia de pago</button>
	  {% endif %}
	  <button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="DA_btnDescargarXml"{% if rsDcnDocumentoSunat['dcs_nombre_archivo_xml'] == '' %} disabled{% endif %}><i class="material-icons">get_app</i> Descargar xml</button>
	  <button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="DA_btnVistaPrevia"{% if rsDcnDocumentoSunat['dcs_nombre_archivo_xml'] == '' %} disabled{% endif %}><i class="material-icons">remove_red_eye</i> Vista Previa</button>
	  <button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="DA_btnVolver"> <i class="material-icons">arrow_back</i>Volver</button>
	</h4>
  </div>

  <form class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp" name="frm" id="DA_frmDatosAdicionales" action="/documentos/wsg/procesos-datos-adicionales-documento/guardar-datos-adicionales" method="post">
    
    <input type="hidden" name="DA_iptIdDocumento" id="DA_iptIdDocumento" value="{{ rsDcnDocumento['dcu_id'] }}">
    <input type="hidden" name="DA_iptIdTipoDocumento" id="DA_iptIdTipoDocumento" value="{{ rsDcnDocumento['dcu_tdo_id'] }}">
    
    <div class="mdl-grid mdl-grid--no-margin_ext">
    	<div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
	    	<div class="mdl-textfield mdl-textfield-_ext mdl-content__anchor-_ext">
	        <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="DA_iptTipoRegimen-1">
	          <input type="radio" id="DA_iptTipoRegimen-1" class="mdl-radio__button" name="DA_iptTipoRegimen" value="1" {% if tipoUsuario == 4 or tipoUsuario == 5 %} disabled {% endif %} {% if rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 1 %}checked{% endif %}>
	          <span class="mdl-radio__label">Ninguno</span>
	        </label>
	        <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="DA_iptTipoRegimen-2">
	          <input type="radio" id="DA_iptTipoRegimen-2" class="mdl-radio__button" name="DA_iptTipoRegimen" value="2" {% if tipoUsuario == 4 or tipoUsuario == 5 %} disabled {% endif %} {% if rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 2 %}checked{% endif %}>
	          <span class="mdl-radio__label">Detracción</span>
	        </label>
	        <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="DA_iptTipoRegimen-3">
	          <input type="radio" id="DA_iptTipoRegimen-3" class="mdl-radio__button" name="DA_iptTipoRegimen" value="3" {% if tipoUsuario == 4 or tipoUsuario == 5 %} disabled {% endif %} {% if rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 3 %}checked{% endif %}>
	          <span class="mdl-radio__label">Retención</span>
	        </label>
	        <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="DA_iptTipoRegimen-4">
	          <input type="radio" id="DA_iptTipoRegimen-4" class="mdl-radio__button" name="DA_iptTipoRegimen" value="4" {% if tipoUsuario == 4 or tipoUsuario == 5 %} disabled {% endif %} {% if rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 4 %}checked{% endif %}>
	          <span class="mdl-radio__label">Percepción</span>
	        </label>
	        <label class="mdl-textfield__label mdl-textfield__label-static-_ext" for="DA_iptTipoRegimen">Tipo de régimen:</label>
	        <span class="mdl-textfield__error">Seleccione una opción</span>          
	      </div>
	    </div>
	  </div>
	  
	  <div class="mdl-grid mdl-grid--no-margin_ext" id="DA_contentDetraccion" {% if rsDcnDocumentoRegimen['dcr_tipo_regimen'] != 2 %}style="display:none;"{% endif %}>
     	<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
     		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="DA_iptImporteDet" id="DA_iptImporteDet" type="text" value="{{ rsDcnDocumento['dcu_importe'] }}" readonly="readonly">
          <label class="mdl-textfield__label" for="DA_iptImporteDet">Importe</label>
          <span class="mdl-textfield__error">Ingrese el importe</span>
        </div>
     	</div>
      <div class="mdl-cell mdl-cell--3-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="DA_iptPorcentajeDet" id="DA_iptPorcentajeDet" type="text" {% if tipoUsuario == 4 or tipoUsuario == 5 %} disabled {% endif %}  value="{% if rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 2 %}{{ rsDcnDocumentoRegimen['drc_pct'] }}{% endif %}">
          <label class="mdl-textfield__label" for="DA_iptPorcentajeDet">Porcentaje</label>
          <span class="mdl-textfield__error">Ingrese el porcentaje</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--3-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="DA_iptMontoDet" id="DA_iptMontoDet" type="text" {% if tipoUsuario == 4 or tipoUsuario == 5 %} disabled {% endif %} value="{% if rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 2 %}{{ rsDcnDocumentoRegimen['drc_monto_pct'] }}{% endif %}">
          <label class="mdl-textfield__label" for="DA_iptMontoDet">Monto</label>
          <span class="mdl-textfield__error">Ingrese el monto</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--3-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="DA_iptImporteTotalDet" id="DA_iptImporteTotalDet" type="text" {% if tipoUsuario == 4 or tipoUsuario == 5 %} disabled {% endif %} value="{% if rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 2 %}{{ rsDcnDocumentoRegimen['drc_importe_total'] }}{% endif %}">
          <label class="mdl-textfield__label" for="DA_iptImporteTotalDet">Importe total</label>
          <span class="mdl-textfield__error">Ingrese el monto</span>
        </div>
      </div>

      {% if rsTipoMoneda['tim_id'] != constant("ID_TIPO_MONEDA_POR_DEFECTO") %}
     	<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="DA_iptTipoMonedaDet" id="DA_iptTipoMonedaDet" {% if tipoUsuario == 4 or tipoUsuario == 5 %} disabled {% endif %}>
          {% for tipoMoneda in rsTiposMonedas %}
          	{% if tipoMoneda['tim_id'] != constant("ID_TIPO_MONEDA_POR_DEFECTO") %}
            <option value="{{ tipoMoneda['tim_id'] }}"{% if rsDcnDocumentoRegimen['dcr_tim_id'] == tipoMoneda['tim_id'] %} selected="selected"{% endif %}>{{ tipoMoneda['tim_codigo'] }}</option>
          	{% endif %}
          {% endfor %}
          </select>
          <label class="mdl-textfield__label" for="DA_iptTipoMonedaDet">Tipo Cambio</label>
          <span class="mdl-textfield__error">Seleccione un tipo</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="DA_iptValorCambioDet" id="DA_iptValorCambioDet" type="text" value="{{ valorTipoCambio }}" readonly="readonly">
          <label class="mdl-textfield__label" for="DA_iptValorCambioDet">Valor cambio</label>
          <span class="mdl-textfield__error">Ingrese el valor</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="DA_iptMontoCambioDet" id="DA_iptMontoCambioDet" type="text" {% if tipoUsuario == 4 or tipoUsuario == 5 %} disabled {% endif %} value="{% if rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 2 %}{{ rsDcnDocumentoRegimen['drc_monto_pct_cambio'] }}{% endif %}">
          <label class="mdl-textfield__label" for="DA_iptMontoCambioDet">Monto cambio</label>
          <span class="mdl-textfield__error">Ingrese el importe</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="DA_iptImporteCambioDet" id="DA_iptImporteCambioDet" type="text" {% if tipoUsuario == 4 or tipoUsuario == 5 %} disabled {% endif %} value="{% if rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 2 %}{{ rsDcnDocumentoRegimen['drc_importe_total_cambio'] }}{% endif %}">
          <label class="mdl-textfield__label" for="DA_iptImporteCambioDet">Importe cambio</label>
          <span class="mdl-textfield__error">Ingrese el importe</span>
        </div>
      </div>
      {% endif %}
    </div>

    <div class="mdl-grid mdl-grid--no-margin_ext" id="DA_contentRetencion" {% if rsDcnDocumentoRegimen['dcr_tipo_regimen'] != 3 %}style="display:none;"{% endif %}>
      
      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
     		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="DA_iptImporteRet" id="DA_iptImporteRet" type="text" value="{{ rsDcnDocumento['dcu_importe'] }}" readonly="readonly">
          <label class="mdl-textfield__label" for="DA_iptImporteRet">Importe</label>
          <span class="mdl-textfield__error">Ingrese el importe</span>
        </div>
     	</div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
      	<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="DA_iptNroPagoRet" id="DA_iptNroPagoRet" {% if tipoUsuario == 4 or tipoUsuario == 5 %} disabled {% endif %}>
            <option value="1" {% if rsDcnDocumentoRegimen['drc_nro_pago'] == 1 %}selected="selected"{% endif %}>1</option>
            <option value="2" {% if rsDcnDocumentoRegimen['drc_nro_pago'] == 2 %}selected="selected"{% endif %}>2</option>
            <option value="3" {% if rsDcnDocumentoRegimen['drc_nro_pago'] == 3 %}selected="selected"{% endif %}>3</option>
            <option value="4" {% if rsDcnDocumentoRegimen['drc_nro_pago'] == 4 %}selected="selected"{% endif %}>4</option>
            <option value="5" {% if rsDcnDocumentoRegimen['drc_nro_pago'] == 5 %}selected="selected"{% endif %}>5</option>
            <option value="6" {% if rsDcnDocumentoRegimen['drc_nro_pago'] == 6 %}selected="selected"{% endif %}>6</option>
          </select>
          <label class="mdl-textfield__label" for="DA_iptNroPagoRet">Nro de pago</label>
          <span class="mdl-textfield__error">Seleccione un número</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--2-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="DA_iptMontoPagoRet" id="DA_iptMontoPagoRet" type="text" {% if tipoUsuario == 4 or tipoUsuario == 5 %} disabled {% endif %} value="{% if rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 3 %}{{ rsDcnDocumentoRegimen['drc_monto_pago'] }}{% endif %}">
          <label class="mdl-textfield__label" for="DA_iptMontoPagoRet">Monto pago</label>
          <span class="mdl-textfield__error">Ingrese importe</span>
        </div>
      </div>
      
      <div class="mdl-cell mdl-cell--2-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="DA_iptPorcentajeRet" id="DA_iptPorcentajeRet" type="text" {% if tipoUsuario == 4 or tipoUsuario == 5 %} disabled {% endif %} value="{% if rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 3 %}{{ rsDcnDocumentoRegimen['drc_pct'] }}{% endif %}" {% if rsDcnDocumento['dcu_tdo_id'] != 13 %} readonly {% endif %}>
          <label class="mdl-textfield__label" for="DA_iptPorcentajeRet">% retención</label>
          <span class="mdl-textfield__error">Ingrese %</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--2-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="DA_iptMontoRet" id="DA_iptMontoRet" type="text" {% if tipoUsuario == 4 or tipoUsuario == 5 %} disabled {% endif %} value="{% if rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 3 %}{{ rsDcnDocumentoRegimen['drc_monto_pct'] }}{% endif %}" readonly>
          <label class="mdl-textfield__label" for="DA_iptMontoRet">Retenido</label>
          <span class="mdl-textfield__error">Ingrese retenido</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--2-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="DA_iptImportePagoRet" id="DA_iptImportePagoRet" type="text" {% if tipoUsuario == 4 or tipoUsuario == 5 %} disabled {% endif %} value="{% if rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 3 %}{{ rsDcnDocumentoRegimen['drc_importe_total'] }}{% endif %}" readonly>
          <label class="mdl-textfield__label" for="DA_iptImportePagoRet">Importe neto</label>
          <span class="mdl-textfield__error">Ingrese neto</span>
        </div>
      </div>

      {% if rsTipoMoneda['tim_id'] != constant("ID_TIPO_MONEDA_POR_DEFECTO") %}
      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="DA_iptTipoMonedaRet" id="DA_iptTipoMonedaRet" {% if tipoUsuario == 4 or tipoUsuario == 5 %} disabled {% endif %}>
          {% for tipoMoneda in rsTiposMonedas %}
          	{% if tipoMoneda['tim_id'] != constant("ID_TIPO_MONEDA_POR_DEFECTO") %}
            <option value="{{ tipoMoneda['tim_id'] }}"{% if rsDcnDocumentoRigimen['dcr_tim_id_'] == tipoMoneda['tim_id'] %} selected="selected"{% endif %}>{{ tipoMoneda['tim_codigo'] }}</option>
          	{% endif %}
          {% endfor %}
          </select>
          <label class="mdl-textfield__label" for="DA_iptTipoMonedaRet">Tipo Cambio</label>
          <span class="mdl-textfield__error">Seleccione un tipo</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="DA_iptValorCambioRet" id="DA_iptValorCambioRet" type="text" value="{{ valorTipoCambio }}" readonly="readonly">
          <label class="mdl-textfield__label" for="DA_iptValorCambioRet">Valor cambio</label>
          <span class="mdl-textfield__error">Ingrese el valor</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="DA_iptMontoPagoCambioRet" id="DA_iptMontoPagoCambioRet" type="text" {% if tipoUsuario == 4 or tipoUsuario == 5 %} disabled {% endif %} value="{% if rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 3 %}{{ rsDcnDocumentoRegimen['drc_monto_pago_cambio'] }}{% endif %}">
          <label class="mdl-textfield__label" for="DA_iptMontoPagoCambioRet">Monto pago</label>
          <span class="mdl-textfield__error">Ingrese el importe</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="DA_iptMontoCambioRet" id="DA_iptMontoCambioRet" type="text" {% if tipoUsuario == 4 or tipoUsuario == 5 %} disabled {% endif %} value="{% if rsDcnDocumentoRegimen['dcr_tipo_regimen'] ==3 %}{{ rsDcnDocumentoRegimen['drc_monto_pct_cambio'] }}{% endif %}">
          <label class="mdl-textfield__label" for="DA_iptMontoCambioRet">Retenido</label>
          <span class="mdl-textfield__error">Ingrese el importe</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="DA_iptImportePagoCambioRet" id="DA_iptImportePagoCambioRet" type="text" {% if tipoUsuario == 4 or tipoUsuario == 5 %} disabled {% endif %} value="{% if rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 3 %}{{ rsDcnDocumentoRegimen['drc_importe_total_cambio'] }}{% endif %}">
          <label class="mdl-textfield__label" for="DA_iptImportePagoCambioRet">Importe pago</label>
          <span class="mdl-textfield__error">Ingrese el importe</span>
        </div>
      </div>

      {% endif %}
    </div>

    <div class="mdl-grid mdl-grid--no-margin_ext" id="DA_contentPercepcion" {% if rsDcnDocumentoRegimen['dcr_tipo_regimen'] != 4 %}style="display:none;"{% endif %}>
      
      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
     		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="DA_iptImportePer" id="DA_iptImportePer" type="text" value="{{ rsDcnDocumento['dcu_importe'] }}" readonly="readonly">
          <label class="mdl-textfield__label" for="DA_iptImportePer">Importe</label>
          <span class="mdl-textfield__error">Ingrese el importe</span>
        </div>
     	</div>

      <div class="mdl-cell mdl-cell--3-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="DA_iptPorcentajePer" id="DA_iptPorcentajePer" type="text" {% if tipoUsuario == 4 or tipoUsuario == 5 %} disabled {% endif %} value="{% if rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 4 %}{{ rsDcnDocumentoRegimen['drc_pct'] }}{% endif %}">
          <label class="mdl-textfield__label" for="DA_iptPorcentajePer">% Percepción</label>
          <span class="mdl-textfield__error">Ingrese porcentaje</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--3-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="DA_iptMontoPer" id="DA_iptMontoPer" type="text" {% if tipoUsuario == 4 or tipoUsuario == 5 %} disabled {% endif %} value="{% if rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 4 %}{{ rsDcnDocumentoRegimen['drc_monto_pct'] }}{% endif %}">
          <label class="mdl-textfield__label" for="DA_iptMontoPer">Monto</label>
          <span class="mdl-textfield__error">Ingrese monto</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--3-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="DA_iptImportePagoPer" id="DA_iptImportePagoPer" type="text" {% if tipoUsuario == 4 or tipoUsuario == 5 %} disabled {% endif %} value="{% if rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 4 %}{{ rsDcnDocumentoRegimen['drc_importe_total'] }}{% endif %}">
          <label class="mdl-textfield__label" for="DA_iptImportePagoPer">Importe total</label>
          <span class="mdl-textfield__error">Ingrese importe</span>
        </div>
      </div>

    </div>

    <div class="mdl-grid mdl-grid--no-margin_ext">
      <div class="mdl-cell mdl-cell--12-col mdl-typography--text-right">
    		<button type="submit" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent" {% if tipoUsuario == 4 or tipoUsuario == 5 %} disabled {% endif %}><i class="material-icons">save</i> Guardar datos</button>
    	</div>
    </div>
    
  </form>

  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
    <div class="mdl-grid mdl-grid--no-margin_ext">
    	<div class="mdl-cell mdl-cell--4-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
    		<span>Bancos y cuentas de depósito</span>
    	</div>
    	<div class="mdl-cell mdl-cell--8-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-typography--text-right">
    		<button class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="DA_btnBuscarCuenta" {% if tipoUsuario != 4 and tipoUsuario != 5 %} disabled {% endif %}><i class="material-icons">search</i>Mis cuentas</button>
    		<button class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="DA_btnBuscarOtrasCuentas" {% if tipoUsuario != 4 and tipoUsuario != 5 %} disabled {% endif %}><i class="material-icons">search</i>Otras cuentas</button>
    		<button class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="DA_btnAgregarCuenta" {% if tipoUsuario != 4 and tipoUsuario != 5 %} disabled {% endif %}><i class="material-icons">add</i>Agregar cuenta</button>
    	</div>

    	<div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone" id="DA_contentListaCuentasBancarias">
    	{% if rsDocumentoCuentas != '' %}
				<ul class="demo-list-two mdl-list">
				{% for itemCuenta in rsDocumentoCuentas %}
				  <li class="mdl-list__item mdl-list__item--three-line">
				    <span class="mdl-list__item-primary-content">
				      {% if itemCuenta['efi_id'] == 2 %}
						 	<i class="material-icons mdl-list__item-avatar" style="background: url({{ constant('BASE_WEB_ROOT') }}/img/bcp.ico) center center;"></i>
						 	{% elseif itemCuenta['efi_id'] == 5 %}
						 	<i class="material-icons mdl-list__item-avatar" style="background: url({{ constant('BASE_WEB_ROOT') }}/img/bbva.ico) center center;"></i>
						 	{% elseif itemCuenta['efi_id'] == 7 %}
						 	<i class="material-icons mdl-list__item-avatar" style="background: url({{ constant('BASE_WEB_ROOT') }}/img/interbank.ico) center center;"></i>
						 	{% elseif itemCuenta['efi_id'] == 9 %}
						 	<i class="material-icons mdl-list__item-avatar" style="background: url({{ constant('BASE_WEB_ROOT') }}/img/scotiabank.ico) center center;"></i>
						 	{% endif %}
				      <span>{{ itemCuenta['efi_nombre_comercial'] }} <small>(<strong>{{ itemCuenta['tcu_nombre'] }}</strong> - {{ itemCuenta['tim_terminacion']|lower }})</small></span>
				      <span class="mdl-list__item-text-body">
				      {% if itemCuenta['dre_tipo'] == 2 %}
				        <strong>CCI</strong>: {{ itemCuenta['drc_codigo_cuenta_interbancaria'] }}
				      {% else %}
				        {% if itemCuenta['drc_numero_cuenta'] == '' %} <strong> No tiene número de cuenta </strong> {% else %} <strong>Nro. Cta.</strong>: {{ itemCuenta['drc_numero_cuenta'] }} {% endif %}
				      {% endif %}
				      <br>
				      {% if itemCuenta['drc_observacion'] != '' %}
					    <small><i>{{ itemCuenta['drc_observacion'] }}</i></small>
					    {% endif %}
				      </span>
				    </span>
				    {% if tipoUsuario == 4 or tipoUsuario == 5 %}
				    <span class="mdl-list__item-secondary-content">
				    	<div class="mdl-grid">
								<div class="mdl-cell mdl-cell--4-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				        	<a class="mdl-list__item-secondary-action DA_btnQuitarCuenta" data-id="{{ itemCuenta['dre_id'] }}" href="#"><i class="material-icons">remove_circle_outline</i></a>
						    </div>
						    
						    <div class="mdl-cell mdl-cell--4-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
						    	<a class="mdl-list__item-secondary-action DA_btnEliminarCuenta" data-id="{{ itemCuenta['dre_id'] }}" href="#"><i class="material-icons">delete</i></a>
						    </div>
						    
						    <div class="mdl-cell mdl-cell--4-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
						    	<a class="mdl-list__item-secondary-action DA_btnEditarCuenta" data-id="{{ itemCuenta['dre_id'] }}" href="#"><i class="material-icons">edit</i></a>
						    </div>
					    </div>
				    </span>
				    {% endif %}
				  </li>
				{% endfor %}
				</ul>
			{% else %}
				<p>No hay cuentas agregadas al documento:</p>
			{% endif %}
    	</div>
    </div>
  </div>

  {% if rsDcnDocumento['dcu_cdo_id'] == 1 %} {# DOCUMENTO FINANCIERO #}
  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
    <div class="mdl-grid mdl-grid--no-margin_ext">

    	<div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
		    <h4 class="mdl-typography--text-left">
		    	Documento N° {{ rsDcnDocumento['dcu_id'] }} &boxh; Serie: {{ rsDcnDocumento['dcu_serie_numero'] }}
		    </h4>
		  </div>

		  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
		   	<h4 class="mdl-typography--text-right">
		   		{{ rsDcnClaseDocumento['cdo_nombre'] }}: <span>{{ rsDcnTipoDocumento['tdo_nombre'] }}</span>
		   	</h4>
		  </div>

		  <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMISOR RUC:</strong></small>
        <p>	{{rsDcnDocumento['dcu_rte_numero'] }} </p>
      </div>

      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMISOR NOMBRE:</strong></small>
        <p>	{{rsDcnDocumento['dcu_rte_nombre'] }} </p>
      </div>

      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMISOR DIRECCIÓN:</strong></small></p>
				<p> {{rsDcnDocumento['dcu_rte_direccion'] }} </p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMISOR ESTADO:</strong></small></p>
        <p>{{rsDcnDocumento['dcu_rte_estado'] }} </p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMISOR CONDICIÓN:</strong></small></p>
        <p> {{ rsDcnDocumento['dcu_rte_condicion'] }} </p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CLIENTE RUC:</strong></small></p>
        <p>{{ rsEmpresa['emp_ruc'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CLIENTE NOMBRE:</strong></small></p>
        <p>{{ rsEmpresa['emp_nombre'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CLIENTE DIRECCIÓN:</strong></small></p>
        <p>{{ rsEmpresa['emp_direccion'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CLIENTE AREA:</strong></small></p>
        <p>{{ rsEmpresaArea['ema_area'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CLIENTE LOCALIDAD:</strong></small></p>
        <p>{{ rsLocalidad['loc_nombre'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <hr>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>FECHA RECEPCIÓN:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_fecha_recepcion_format'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>HORA RECEPCIÓN:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_hora_recepcion_format'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>FECHA EMISIÓN:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_fecha_emision_format'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>FECHA VENCIMIENTO:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_fecha_vencimiento_format'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>SEMANA PROGRAMACIÓN:</strong></small></p>
        <p>{% if rsDcnDocumento['dcu_pdi_id'] != '' and rsDcnDocumento['dcu_pdi_id'] != 0 %} {{ rsPeriodoSemanaIsoProgramacion['pdi_numero'] }} ({{ rsPeriodoSemanaIsoProgramacion['pdi_fecha_inicio_programacion_format'] }} - {{ rsPeriodoSemanaIsoProgramacion['pdi_fecha_fin_programacion_format'] }}) {% else %} <p style="color: red;">No contiene.</p> {% endif %} </p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>SEMANA VENCIMIENTO:</strong></small></p>
      	<p>{{ rsPeriodoSemanaIsoVencimiento['pdi_numero'] }} ({{ rsPeriodoSemanaIsoVencimiento['pdi_fecha_inicio_vencimiento_format'] }} - {{ rsPeriodoSemanaIsoVencimiento['pdi_fecha_fin_vencimiento_format'] }})</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>PAGO EN CUOTAS:</strong></small></p>
      	<p>No aplica.</p>
      </div>
      
      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>NOTA CRÉDITO/DÉBITO:</strong></small></p>
      	{% if rsDcnDocumento['dcu_nota_dcu_id'] != '' %} <p style="color: #2EA40C; font-weight: bold;"> CONTIENE {% else %} <p style="color: red; font-weight: bold;"> NO CONTIENE {% endif %}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>TIPO DE PAGO:</strong></small></p>
        <p>{% if rsDcnTipoPago['dtp_nombre'] != '' %} {{ rsDcnTipoPago['dtp_nombre'] }} {% else %} <p style="color: red;">No contiene.</p> {% endif %}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>FORMA DE PAGO:</strong></small></p>
        <p>{% if rsDcnFormaPago['dfp_nombre'] != '' %} {{ rsDcnFormaPago['dfp_nombre'] }} {% else %} <p style="color: red;">No contiene.</p> {% endif %}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>IMPORTE TOTAL:</strong></small></p>
        <p>{{ rsTipoMoneda['tim_simbolo'] }} {{ rsDcnDocumento['dcu_importe'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>LETRA / FACTURA NEGOCIABLE:</strong></small></p>
        <p>{% if rsDcnDocumento['dcu_tdo_id'] == 5 %} No aplica. {% else %} {% if rsDcnDocumento['dcu_contiene'] == 1 %} No contiene. {% elseif rsDcnDocumento['dcu_contiene'] == 2 %} Letra {% elseif rsDcnDocumento['dcu_contiene'] == 3  %} Factura Negociable {% endif %} {% endif %}</p>
      </div>

      {% if rsDcnDocumento['dcu_tdo_id'] == 1 %} {# FACTURA ELECTRÓNICA #}
      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>ESTADO SUNAT:</strong></small></p>
        <p>{% if rsDcnDocumentoSunat['dcs_consulta_xml_description'] != '' %} {% if rsDcnDocumentoSunat['dcs_consulta_xml_code'] == 1 %} <p style="color: #2EA40C; font-weight: bold;"> {% else %} <p style="color: red; font-weight: bold;"> {% endif %} {{ rsDcnDocumentoSunat['dcs_consulta_xml_description'] }}</p> {% else %} No contiene. {% endif %}</p>
      </div>          

      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>ESTADO CDR:</strong></small></p>
        <p>{% if rsDcnDocumentoSunat['dcs_contenido_cdr_description'] != '' %} <p style="color: #2EA40C; font-weight: bold;">{{ rsDcnDocumentoSunat['dcs_contenido_cdr_description'] }}</p> {% else %} No contiene. {% endif %}</p>
      </div>
      {% endif %}
	  
      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>OBSERVACIONES:</strong></small>
        {% if rsDcnDocumento['dcu_observacion'] != '' %} 
        <div id="{{ rsDcnDocumento['dcu_observacion'] }}" class="icon material-icons">mail</div> 
      	<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="{{ rsDcnDocumento['dcu_observacion'] }}">{{ rsDcnDocumento['dcu_observacion'] }}</div> 
      	{% else %} 
      	<h6>No contiene.</h6>
      	{% endif %}
      </div>

      {%if rsFondoDetalle != ''%}
      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CÓDIGO FONDO:</strong></small></p>
        <p><a class="btn-flat VD_btnVerFondo" style="cursor: pointer" data-idfondo="{{ rsFondoDetalle['fod_fon_id'] }}" data-idfondodetalle="{{ rsFondoDetalle['fod_id'] }}">{{ rsFondo['fon_codigo'] }}</a></p> 
      </div>
      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>SEMANA SUSTENTO:</strong></small></p>
        <p>{{ rsPeriodoSemanaIsoSustento['pdi_numero'] }} ({{ rsPeriodoSemanaIsoSustento['pdi_fecha_inicio_sustento_format'] }} - {{ rsPeriodoSemanaIsoSustento['pdi_fecha_fin_sustento_format'] }})</p>
      </div>
      {% else %}
      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone"></div>
      {% endif %}

      {% if rsDcnDocumentoRegimen != '' %}
      <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <hr>
      </div>
  		{% if rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 2 %}
  		<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>RÉGIMEN:</strong></small></p>
        <p>DETRACCIÓN</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>PORCENTAJE:</strong></small></p>
        <p>{{ rsDcnDocumentoRegimen['drc_pct'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>MONTO PORCENTAJE:</strong></small></p>
        <p>{{ rsDcnDocumentoRegimen['drc_monto_pct'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>IMPORTE NETEADO:</strong></small></p>
        <p>{{ rsDcnDocumentoRegimen['drc_importe_total'] }}</p>
      </div>

 			{% elseif rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 3 %}
 			<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
	      <p><small><strong>RÉGIMEN:</strong></small></p>
	      <p>RETENCIÓN</p>
	    </div>

	    <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
	      <p><small><strong>NÚMERO PAGO:</strong></small></p>
	      <p>{{ rsDcnDocumentoRegimen['drc_nro_pago'] }}</p>
	    </div>

	    <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
	      <p><small><strong>IMPORTE:</strong></small></p>
	      <p>{{ rsDcnDocumentoRegimen['drc_monto_pago'] }}</p>
	    </div>

	    <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
	      <p><small><strong>PORCENTAJE:</strong></small></p>
	      <p>{{ rsDcnDocumentoRegimen['drc_pct'] }}</p>
	    </div>

	    <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
	      <p><small><strong>MONTO PORCENTAJE:</strong></small></p>
	      <p>{{ rsDcnDocumentoRegimen['drc_monto_pct'] }}</p>
	    </div>

	    <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
	      <p><small><strong>MONTO NETEADO:</strong></small></p>
	      <p>{{ rsDcnDocumentoRegimen['drc_importe_total'] }}</p>
	    </div>

   		{% elseif rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 4 %}
   		<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>RÉGIMEN:</strong></small></p>
        <p>PERCEPCIÓN</p>
      </div>
   		{% endif %}
    {% endif %}
      
    </div>
  </div>

  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp" {% if rsDcnDocumento['dcu_anexos'] == 1 %} style="background-color: #C5E1A5;" {% endif %}>
    <div class="mdl-grid mdl-grid--no-margin_ext">

    	<div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>Complementos:</strong></small></p>
        {% if rsDocumentoComplementos != '' %}  
          {% for complemento in rsDocumentoComplementos %}
            <span class="mdl-chip">            
              <span class="mdl-chip__text">{{ complemento['cmp_nombre'] }}: <strong>{{ complemento['dcp_valor'] }}</strong> {% if  complemento['dcp_comentario'] != '' %} <a id="tt{{ complemento['dcp_id'] }}" class="">[+]</a>{% endif %} </span>
          	</span>
            {% if  complemento['dcp_comentario'] != '' %}
            <div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="tt{{ complemento['dcp_id'] }}"> {{ complemento['dcp_comentario']}} </div>
            {% endif %}
          {% endfor %}
        {% endif %}
      </div>

      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>Documento adjunto:</strong></small></p>
        <table class="mdl-data-table mdl-js-data-table" width="100%" id="cntArchivosCargados">
          <tbody>
            {% for archivo in rsDocumentoArchivo %}
            <tr>
              <td class="mdl-data-table__cell--non-numeric"><small>{{ archivo['dca_nombre'] }}.{{archivo['dca_extension']}}</small></td>
              <td>
                <a class="mdl-button mdl-js-button mdl-button--icon" href="/svc/get-file/documentos-{{ rsDcnDocumento['dcu_emp_id'] }}-adjunto-archivo_{{ archivo['dca_id'] }}.{{ archivo['dca_extension'] }}" data-nombrearchivo="{{ archivo['file'] }}" target="_blank">
                  <i class="material-icons">get_app</i>
                </a>
                <a class="mdl-button mdl-js-button mdl-button--icon VD_btnVerArchivo" data-idarchivo="{{ archivo['dca_id'] }}">
                  <i class="material-icons">remove_red_eye</i>
                </a>
              </td>
            </tr>
            {%endfor%}
          </tbody>
        </table>
      </div>

    </div>
  </div>

  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
  	<div class="mdl-grid mdl-grid--no-margin_ext">

	   	<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>Acciones:</strong></small></p>

        <div class="mdl-list__item mdl-list__item--three-line">
	        <span class="mdl-list__item-primary-content">
	        	{% if rsPersonaCreador['prs_foto_perfil'] == 1 %}
             <i class="material-icons mdl-list__item-avatar" style="background: url(/svc/img/x40/fotoperfil_foto-{{ rsPersonaCreador['prs_id'] }}.png) center center;"></i>
            {% else %} 
            <i class="material-icons mdl-list__item-avatar">person</i>
            {% endif %}
	          <span>{{ rsPersonaCreador['prs_nombres_format'] }} {{ rsPersonaCreador['prs_apellido_paterno_format'] }} {{ rsPersonaCreador['prs_apellido_materno_format'] }}</span>
	          <span style="color: #087A9E">/ {{ rsPersonaCreador['prs_cargo_format'] }}</span>
	          {% if personaAccion['dca_comentario'] != '' %}
			     	<div id="{{ personaAccion['dca_comentario'] }}" class="icon material-icons">textsms</div>
		      	<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="{{ personaAccion['dca_comentario'] }}">
		      		{{ personaAccion['dca_comentario'] }}
		      	</div>
	      		{% endif %}
	          <span class="mdl-list__item-text-body">
	            <small><strong>{{ rsPersonaCreador['dca_tipo_registrado'] }} el</strong></small>
	            {{rsPersonaCreador['dcu_fecha_registro_format']}} a las {{rsPersonaCreador['dcu_hora_registro_format']}}
	          </span>
	        </span>
	      </div>

      {%if listaPersonaAcciones is not empty %}
        {%for personaAccion in listaPersonaAcciones %}
	      <div class="mdl-list__item mdl-list__item--three-line">
		      <span class="mdl-list__item-primary-content">
		        {% if personaAccion['prs_foto_perfil'] == 1 %}
             <i class="material-icons mdl-list__item-avatar" style="background: url(/svc/img/x40/fotoperfil_foto-{{ personaAccion['prs_id'] }}.png) center center;"></i>
            {% else %} 
            <i class="material-icons mdl-list__item-avatar">person</i>
            {% endif %}
		        <span>{{ personaAccion['prs_nombres_format'] }} {{ personaAccion['prs_apellido_paterno_format'] }} {{ personaAccion['prs_apellido_materno_format'] }}</span>
		        <span style="color: #087A9E">/ {{ personaAccion['prs_cargo_format'] }}</span>
		        {% if personaAccion['dca_comentario'] != '' %}
			    	<div id="{{ personaAccion['dca_comentario'] }}" class="icon material-icons">textsms</div>
			     	<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="{{ personaAccion['dca_comentario'] }}">
			     		{{ personaAccion['dca_comentario'] }}
			     	</div>
			     	{% endif %}
		        <span class="mdl-list__item-text-body">
		          <small><strong>{{ personaAccion['dca_tipo_format'] }} el</strong></small>
		          {{personaAccion['dca_fecha_registro_format']}} a las {{personaAccion['dca_hora_registro_format']}}
		        </span>
		      </span>
		    </div>
	      {%endfor%}
	    {%endif%}
      </div>
	  </div>
  </div>
  {% elseif rsDcnDocumento['dcu_cdo_id'] == 2 %} {# DOCUMENTO INTERNO #}
  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
    <div class="mdl-grid mdl-grid--no-margin_ext">

    	<div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
		    <h4 class="mdl-typography--text-left">
		    	Documento N° {{ rsDcnDocumento['dcu_id'] }}
		    </h4>
		  </div>

		  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
		   	<h4 class="mdl-typography--text-right">
		   		{{ rsDcnClaseDocumento['cdo_nombre'] }}: <span>{{ rsDcnTipoDocumento['tdo_nombre'] }}</span>
		   	</h4>
		  </div>

		  <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMPRESA RUC:</strong></small></p>
        <p>{{ rsEmpresa['emp_ruc'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMPRESA NOMBRE:</strong></small></p>
        <p>{{ rsEmpresa['emp_nombre'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMPRESA DIRECCIÓN:</strong></small></p>
        <p>{{ rsEmpresa['emp_direccion'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMPRESA AREA:</strong></small></p>
        <p>{{ rsEmpresaArea['ema_area'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMPRESA LOCALIDAD:</strong></small></p>
        <p>{{ rsLocalidad['loc_nombre'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <hr>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>FECHA REGISTRO:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_fecha_recepcion_format'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>HORA REGISTRO:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_hora_recepcion_format'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>TIPO DE PAGO:</strong></small></p>
        <p>{% if rsDcnTipoPago['dtp_nombre'] != '' %} {{ rsDcnTipoPago['dtp_nombre'] }} {% else %} <p style="color: red;">No contiene.</p> {% endif %}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>FORMA DE PAGO:</strong></small></p>
        <p>{% if rsDcnFormaPago['dfp_nombre'] != '' %} {{ rsDcnFormaPago['dfp_nombre'] }} {% else %} <p style="color: red;">No contiene.</p> {% endif %}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>IMPORTE TOTAL:</strong></small></p>
        <p>{{ rsTipoMoneda['tim_simbolo'] }} {{ rsDcnDocumento['dcu_importe'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>SEMANA PROGRAMACIÓN:</strong></small></p>
        <p>{% if rsDcnDocumento['dcu_pdi_id'] != '' and rsDcnDocumento['dcu_pdi_id'] != 0 %} {{ rsPeriodoSemanaIsoProgramacion['pdi_numero'] }} ({{ rsPeriodoSemanaIsoProgramacion['pdi_fecha_inicio_programacion_format'] }} - {{ rsPeriodoSemanaIsoProgramacion['pdi_fecha_fin_programacion_format'] }}) {% else %} <p style="color: red;">No contiene.</p> {% endif %} </p>
      </div>

      {%if rsFondoDetalle != ''%}
      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CÓDIGO FONDO:</strong></small></p>
        <p><a class="btn-flat VD_btnVerFondo" style="cursor: pointer" data-idfondo="{{ rsFondoDetalle['fod_fon_id'] }}" data-idfondodetalle="{{ rsFondoDetalle['fod_id'] }}">{{ rsFondo['fon_codigo'] }}</a></p> 
      </div>
      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>SEMANA SUSTENTO:</strong></small></p>
        <p>{{ rsPeriodoSemanaIsoSustento['pdi_numero'] }} ({{ rsPeriodoSemanaIsoSustento['pdi_fecha_inicio_sustento_format'] }} - {{ rsPeriodoSemanaIsoSustento['pdi_fecha_fin_sustento_format'] }})</p>
      </div>
      {% else %}
      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone"></div>
      {% endif %}
      
    </div>
  </div>

  <div class="mdl-cell mdl-cell--8-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
    <div class="mdl-grid mdl-grid--no-margin_ext">

    	<div class="mdl-cell mdl-cell--12-col">
        <table class="mdl-data-table mdl-js-data-table" width="100%">
          <thead>
          	<tr>
            	<th class="mdl-data-table__cell--non-numeric" colspan = "3" style="text-align: center;">FECHA DE GASTO</th>
	            <th class="mdl-data-table__cell--non-numeric" colspan = "2" style="text-align: center;">DESPLAZAMIENTO</th>
	            <th class="mdl-data-table__cell--non-numeric" colspan = "2" style="text-align: center;">MONTO GASTADO POR:</th>
           	</tr>
            <tr>
            	<th class="mdl-data-table__cell--non-numeric" nowrap>DIA</th>
	            <th class="mdl-data-table__cell--non-numeric" nowrap>MES</th>
	            <th class="mdl-data-table__cell--non-numeric" nowrap>AÑO</th>
	            <th class="mdl-data-table__cell--non-numeric" nowrap>MOTIVO</th>
	            <th class="mdl-data-table__cell--non-numeric" nowrap>DESTINO</th>
	            <th class="mdl-data-table__cell--non-numeric" nowrap>VIAJE</th>
	            <th class="mdl-data-table__cell--non-numeric" nowrap>DIA</th>
           	</tr>
          </thead>
          <tbody>
          {% for itemDocumentoDetalle in listaDocumentoDetalle %}
            <tr>
              <td class="mdl-data-table__cell--non-numeric" nowrap>{{ itemDocumentoDetalle['ddd_movilidad_fecha_gasto_dia'] }}</td>
              <td class="mdl-data-table__cell--non-numeric" nowrap>{{ itemDocumentoDetalle['ddd_movilidad_fecha_gasto_mes'] }}</td>
              <td class="mdl-data-table__cell--non-numeric" nowrap>{{ itemDocumentoDetalle['ddd_movilidad_fecha_gasto_año'] }}</td>
              <td class="mdl-data-table__cell--non-numeric">{{ itemDocumentoDetalle['ddd_movilidad_motivo_desplazamiento'] }}</td>
              <td class="mdl-data-table__cell--non-numeric">{{ itemDocumentoDetalle['ddd_movilidad_destino'] }}</td>
              <td class="mdl-data-table__cell--non-numeric" nowrap>{{ rsTipoMoneda['tim_simbolo'] }} {{ itemDocumentoDetalle['ddd_movilidad_importe_gastado'] }}</td>
              <td class="mdl-data-table__cell--non-numeric">{{ itemDocumentoDetalle['ddd_movilidad_importe_gastado_dia'] }}</td>
            </tr>
          {% endfor %}
          </tbody>
        </table>
      </div>
      
    </div>
  </div>

  <div class="mdl-cell mdl-cell--4-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
    <div class="mdl-grid mdl-grid--no-margin_ext">

    	<div class="mdl-list__item mdl-list__item--three-line">
	      <span class="mdl-list__item-primary-content">
	       	{% if rsPersonaCreador['prs_foto_perfil'] == 1 %}
          <i class="material-icons mdl-list__item-avatar" style="background: url(/svc/img/x40/fotoperfil_foto-{{ rsPersonaCreador['prs_id'] }}.png) center center;"></i>
          {% else %} 
          <i class="material-icons mdl-list__item-avatar">person</i>
          {% endif %}
	        <span>{{ rsPersonaCreador['prs_nombres_format'] }} {{ rsPersonaCreador['prs_apellido_paterno_format'] }} {{ rsPersonaCreador['prs_apellido_materno_format'] }}</span>
	        <span style="color: #087A9E">/ {{ rsPersonaCreador['prs_cargo_format'] }}</span>
	        {% if personaAccion['dca_comentario'] != '' %}
			   	<div id="{{ personaAccion['dca_comentario'] }}" class="icon material-icons">textsms</div>
		    	<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="{{ personaAccion['dca_comentario'] }}">
		    		{{ personaAccion['dca_comentario'] }}
		    	</div>
	      	{% endif %}
	        <span class="mdl-list__item-text-body">
	          <small><strong>{{ rsPersonaCreador['dca_tipo_registrado'] }} el</strong></small>
	          {{rsPersonaCreador['dcu_fecha_registro_format']}} a las {{rsPersonaCreador['dcu_hora_registro_format']}}
	        </span>
	      </span>
	    </div>
	    
	  {%if listaPersonaAcciones is not empty %}
        {%for personaAccion in listaPersonaAcciones %}
	    <div class="mdl-list__item mdl-list__item--three-line">
		  <span class="mdl-list__item-primary-content">
		    {% if personaAccion['prs_foto_perfil'] == 1 %}
        	<i class="material-icons mdl-list__item-avatar" style="background: url(/svc/img/x40/fotoperfil_foto-{{ personaAccion['prs_id'] }}.png) center center;"></i>
            {% else %} 
            <i class="material-icons mdl-list__item-avatar">person</i>
            {% endif %}
		    <span>{{ personaAccion['prs_nombres_format'] }} {{ personaAccion['prs_apellido_paterno_format'] }} {{ personaAccion['prs_apellido_materno_format'] }}</span>
		    <span style="color: #087A9E">/ {{ personaAccion['prs_cargo_format'] }}</span>
		    {% if personaAccion['dca_comentario'] != '' %}
			<div id="{{ personaAccion['dca_comentario'] }}" class="icon material-icons">textsms</div>
			<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="{{ personaAccion['dca_comentario'] }}">
			  {{ personaAccion['dca_comentario'] }}
			</div>
			{% endif %}
		    <span class="mdl-list__item-text-body">
		      <small><strong>{{ personaAccion['dca_tipo_format'] }} el</strong></small>
		      {{personaAccion['dca_fecha_registro_format']}} a las {{personaAccion['dca_hora_registro_format']}}
		    </span>
		  </span>
		</div>
	    {%endfor%}
	  {%endif%}
      
    </div>
  </div>
  {% elseif rsDcnDocumento['dcu_cdo_id'] == 3 %} {# DOCUMENTO DE SERVICIOS PUBLICOS #}
  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
    <div class="mdl-grid mdl-grid--no-margin_ext">

    	<div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
		    <h4 class="mdl-typography--text-left">
		    	Documento N° {{ rsDcnDocumento['dcu_id'] }}
		    </h4>
		  </div>

		  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
		   	<h4 class="mdl-typography--text-right">
		   		{{ rsDcnClaseDocumento['cdo_nombre'] }}: <span>{{ rsDcnTipoDocumento['tdo_nombre'] }}</span>
		   	</h4>
		  </div>

		  <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMISOR RUC:</strong></small>
        <p>	{{rsDcnDocumento['dcu_rte_numero'] }} </p>
      </div>

      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMISOR NOMBRE:</strong></small>
        <p>	{{rsDcnDocumento['dcu_rte_nombre'] }} </p>
      </div>

      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMISOR DIRECCIÓN:</strong></small></p>
				<p> {{rsDcnDocumento['dcu_rte_direccion'] }} </p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMISOR ESTADO:</strong></small></p>
        <p>{{rsDcnDocumento['dcu_rte_estado'] }} </p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMISOR CONDICIÓN:</strong></small></p>
        <p> {{ rsDcnDocumento['dcu_rte_condicion'] }} </p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CLIENTE RUC:</strong></small></p>
        <p>{{ rsEmpresa['emp_ruc'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CLIENTE NOMBRE:</strong></small></p>
        <p>{{ rsEmpresa['emp_nombre'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CLIENTE DIRECCIÓN:</strong></small></p>
        <p>{{ rsEmpresa['emp_direccion'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CLIENTE AREA:</strong></small></p>
        <p>{{ rsEmpresaArea['ema_area'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CLIENTE LOCALIDAD:</strong></small></p>
        <p>{{ rsLocalidad['loc_nombre'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <hr>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>FECHA RECEPCIÓN:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_fecha_recepcion_format'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>HORA RECEPCIÓN:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_hora_recepcion_format'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>FECHA EMISIÓN:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_fecha_emision_format'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>FECHA VENCIMIENTO:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_fecha_vencimiento_format'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>SEMANA PROGRAMACIÓN:</strong></small></p>
        <p>{% if rsDcnDocumento['dcu_pdi_id'] != '' and rsDcnDocumento['dcu_pdi_id'] != 0 %} {{ rsPeriodoSemanaIsoProgramacion['pdi_numero'] }} ({{ rsPeriodoSemanaIsoProgramacion['pdi_fecha_inicio_programacion_format'] }} - {{ rsPeriodoSemanaIsoProgramacion['pdi_fecha_fin_programacion_format'] }}) {% else %} <p style="color: red;">No contiene.</p> {% endif %} </p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>SEMANA VENCIMIENTO:</strong></small></p>
      	<p>{{ rsPeriodoSemanaIsoVencimiento['pdi_numero'] }} ({{ rsPeriodoSemanaIsoVencimiento['pdi_fecha_inicio_vencimiento_format'] }} - {{ rsPeriodoSemanaIsoVencimiento['pdi_fecha_fin_vencimiento_format'] }})</p>
      </div>
      
      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>NÚMERO SUMINISTRO:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_numero_suministro'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>NÚMERO RECIBO:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_numero_recibo'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>PERIODO FACTURACIÓN:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_periodo_facturacion'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>TIPO DE PAGO:</strong></small></p>
        <p>{% if rsDcnTipoPago['dtp_nombre'] != '' %} {{ rsDcnTipoPago['dtp_nombre'] }} {% else %} <p style="color: red;">No contiene.</p> {% endif %}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>FORMA DE PAGO:</strong></small></p>
        <p>{% if rsDcnFormaPago['dfp_nombre'] != '' %} {{ rsDcnFormaPago['dfp_nombre'] }} {% else %} <p style="color: red;">No contiene.</p> {% endif %}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>IMPORTE TOTAL:</strong></small></p>
        <p>{{ rsTipoMoneda['tim_simbolo'] }} {{ rsDcnDocumento['dcu_importe'] }}</p>
      </div>
      
      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>REFERENCIA:</strong></small></p>
        <p>{% if rsDcnDocumento['dcu_referencia'] != '' %} {{ rsDcnDocumento['dcu_referencia'] }} {% else %} No contiene. {% endif %}</p>
      </div>

      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>OBSERVACIONES:</strong></small></p>
        <p>{% if rsDcnDocumento['dcu_observacion'] != '' %} {{ rsDcnDocumento['dcu_observacion'] }} {% else %} No contiene. {% endif %}</p>
      </div>

      {%if rsFondoDetalle != ''%}
      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CÓDIGO FONDO:</strong></small></p>
        <p><a class="btn-flat VD_btnVerFondo" style="cursor: pointer" data-idfondo="{{ rsFondoDetalle['fod_fon_id'] }}" data-idfondodetalle="{{ rsFondoDetalle['fod_id'] }}">{{ rsFondo['fon_codigo'] }}</a></p> 
      </div>
      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>SEMANA SUSTENTO:</strong></small></p>
        <p>{{ rsPeriodoSemanaIsoSustento['pdi_numero'] }} ({{ rsPeriodoSemanaIsoSustento['pdi_fecha_inicio_sustento_format'] }} - {{ rsPeriodoSemanaIsoSustento['pdi_fecha_fin_sustento_format'] }})</p>
      </div>
      {% else %}
      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone"></div>
      {% endif %}
    </div>
  </div>

  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp" {% if rsDcnDocumento['dcu_anexos'] == 1 %} style="background-color: #C5E1A5;" {% endif %}>
    <div class="mdl-grid mdl-grid--no-margin_ext">

    	<div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>Complementos:</strong></small></p>
        {% if rsDocumentoComplementos != '' %}  
          {% for complemento in rsDocumentoComplementos %}
            <span class="mdl-chip">            
              <span class="mdl-chip__text">{{ complemento['cmp_nombre'] }}: <strong>{{ complemento['dcp_valor'] }}</strong> {% if  complemento['dcp_comentario'] != '' %} <a id="tt{{ complemento['dcp_id'] }}" class="">[+]</a>{% endif %} </span>
          	</span>
            {% if  complemento['dcp_comentario'] != '' %}
            <div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="tt{{ complemento['dcp_id'] }}"> {{ complemento['dcp_comentario']}} </div>
            {% endif %}
          {% endfor %}
        {% endif %}
      </div>

      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>Documento adjunto:</strong></small></p>
        <table class="mdl-data-table mdl-js-data-table" width="100%" id="cntArchivosCargados">
          <tbody>
            {% for archivo in rsDocumentoArchivo %}
            <tr>
              <td class="mdl-data-table__cell--non-numeric"><small>{{ archivo['dca_nombre'] }}.{{archivo['dca_extension']}}</small></td>
              <td>
                <a class="mdl-button mdl-js-button mdl-button--icon" href="/svc/get-file/documentos-{{ rsDcnDocumento['dcu_emp_id'] }}-adjunto-archivo_{{ archivo['dca_id'] }}.{{ archivo['dca_extension'] }}" data-nombrearchivo="{{archivo['file']}}" target="_blank">
                  <i class="material-icons">get_app</i>
                </a>
                <a class="mdl-button mdl-js-button mdl-button--icon VD_btnVerArchivo" data-idarchivo="{{ archivo['dca_id'] }}">
                  <i class="material-icons">remove_red_eye</i>
                </a>
              </td>
            </tr>
            {%endfor%}
          </tbody>
        </table>
      </div>

    </div>
  </div>

  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
  	<div class="mdl-grid mdl-grid--no-margin_ext">

	   	<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>Acciones:</strong></small></p>

        <div class="mdl-list__item mdl-list__item--three-line">
	        <span class="mdl-list__item-primary-content">
	        	{% if rsPersonaCreador['prs_foto_perfil'] == 1 %}
             <i class="material-icons mdl-list__item-avatar" style="background: url(/svc/img/x40/fotoperfil_foto-{{ rsPersonaCreador['prs_id'] }}.png) center center;"></i>
            {% else %} 
            <i class="material-icons mdl-list__item-avatar">person</i>
            {% endif %}
	          <span>{{ rsPersonaCreador['prs_nombres_format'] }} {{ rsPersonaCreador['prs_apellido_paterno_format'] }} {{ rsPersonaCreador['prs_apellido_materno_format'] }}</span>
	          <span style="color: #087A9E">/ {{ rsPersonaCreador['prs_cargo_format'] }}</span>
	          {% if personaAccion['dca_comentario'] != '' %}
			     	<div id="{{ personaAccion['dca_comentario'] }}" class="icon material-icons">textsms</div>
		      	<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="{{ personaAccion['dca_comentario'] }}">
		      		{{ personaAccion['dca_comentario'] }}
		      	</div>
	      		{% endif %}
	          <span class="mdl-list__item-text-body">
	            <small><strong>{{ rsPersonaCreador['dca_tipo_registrado'] }} el</strong></small>
	            {{rsPersonaCreador['dcu_fecha_registro_format']}} a las {{rsPersonaCreador['dcu_hora_registro_format']}}
	          </span>
	        </span>
	      </div>

      {%if listaPersonaAcciones is not empty %}
        {%for personaAccion in listaPersonaAcciones %}
	      <div class="mdl-list__item mdl-list__item--three-line">
		      <span class="mdl-list__item-primary-content">
		        {% if personaAccion['prs_foto_perfil'] == 1 %}
             <i class="material-icons mdl-list__item-avatar" style="background: url(/svc/img/x40/fotoperfil_foto-{{ personaAccion['prs_id'] }}.png) center center;"></i>
            {% else %} 
            <i class="material-icons mdl-list__item-avatar">person</i>
            {% endif %}
		        <span>{{ personaAccion['prs_nombres_format'] }} {{ personaAccion['prs_apellido_paterno_format'] }} {{ personaAccion['prs_apellido_materno_format'] }}</span>
		        <span style="color: #087A9E">/ {{ personaAccion['prs_cargo_format'] }}</span>
		        {% if personaAccion['dca_comentario'] != '' %}
			    	<div id="{{ personaAccion['dca_comentario'] }}" class="icon material-icons">textsms</div>
			     	<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="{{ personaAccion['dca_comentario'] }}">
			     		{{ personaAccion['dca_comentario'] }}
			     	</div>
			     	{% endif %}
		        <span class="mdl-list__item-text-body">
		          <small><strong>{{ personaAccion['dca_tipo_format'] }} el</strong></small>
		          {{personaAccion['dca_fecha_registro_format']}} a las {{personaAccion['dca_hora_registro_format']}}
		        </span>
		      </span>
		    </div>
	      {%endfor%}
	    {%endif%}
      </div>
	  </div>
  </div>
  
  {% elseif rsDcnDocumento['dcu_cdo_id'] == 4 %} {# DOCUMENTO OTROS #}
  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
    <div class="mdl-grid mdl-grid--no-margin_ext">

    	<div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
		    <h4 class="mdl-typography--text-left">
		    	Documento N° {{ rsDcnDocumento['dcu_id'] }} {% if rsDcnDocumento['dcu_numero'] != '' %} &boxh; Número: {{ rsDcnDocumento['dcu_numero'] }} {% endif %}
		    </h4>
		  </div>

		  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
		   	<h4 class="mdl-typography--text-right">
		   		{{ rsDcnClaseDocumento['cdo_nombre'] }}: <span>{{ rsDcnTipoDocumento['tdo_nombre'] }}</span>
		   	</h4>
		  </div>

		  <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMISOR DOC. IDENTIDAD:</strong></small>
        <p>{% if rsDcnDocumento['dcu_rte_numero'] != '' %} {{ rsDcnDocumento['dcu_rte_numero'] }} {% else %} <p style="color: red;">No contiene.</p> {% endif %}</p>
      </div>

      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMISOR NOMBRE:</strong></small>
        <p>{% if rsDcnDocumento['dcu_rte_nombre'] != '' %} {{ rsDcnDocumento['dcu_rte_nombre'] }} {% else %} <p style="color: red;">No contiene.</p> {% endif %}</p>
      </div>

      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMISOR DIRECCIÓN:</strong></small></p>
		<p>{% if rsDcnDocumento['dcu_rte_direccion'] != '' %} {{ rsDcnDocumento['dcu_rte_direccion'] }} {% else %} <p style="color: red;">No contiene.</p> {% endif %}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMISOR ESTADO:</strong></small></p>
        <p>{% if rsDcnDocumento['dcu_rte_estado'] != '' %} {{ rsDcnDocumento['dcu_rte_estado'] }} {% else %} <p style="color: red;">No contiene.</p> {% endif %}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>EMISOR CONDICIÓN:</strong></small></p>
        <p>{% if rsDcnDocumento['dcu_rte_condicion'] != '' %} {{ rsDcnDocumento['dcu_rte_condicion'] }} {% else %} <p style="color: red;">No contiene.</p> {% endif %}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CLIENTE RUC:</strong></small></p>
        <p>{{ rsEmpresa['emp_ruc'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CLIENTE NOMBRE:</strong></small></p>
        <p>{{ rsEmpresa['emp_nombre'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CLIENTE DIRECCIÓN:</strong></small></p>
        <p>{{ rsEmpresa['emp_direccion'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CLIENTE AREA:</strong></small></p>
        <p>{{ rsEmpresaArea['ema_area'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CLIENTE LOCALIDAD:</strong></small></p>
        <p>{{ rsLocalidad['loc_nombre'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <hr>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>FECHA RECEPCIÓN:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_fecha_recepcion_format'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>HORA RECEPCIÓN:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_hora_recepcion_format'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>FECHA EMISIÓN:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_fecha_emision_format'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>FECHA VENCIMIENTO:</strong></small></p>
        <p>{{ rsDcnDocumento['dcu_fecha_vencimiento_format'] }}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>SEMANA PROGRAMACIÓN:</strong></small></p>
        <p>{% if rsDcnDocumento['dcu_pdi_id'] != '' and rsDcnDocumento['dcu_pdi_id'] != 0 %} {{ rsPeriodoSemanaIsoProgramacion['pdi_numero'] }} ({{ rsPeriodoSemanaIsoProgramacion['pdi_fecha_inicio_programacion_format'] }} - {{ rsPeriodoSemanaIsoProgramacion['pdi_fecha_fin_programacion_format'] }}) {% else %} <p style="color: red;">No contiene.</p> {% endif %} </p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>SEMANA VENCIMIENTO:</strong></small></p>
      	<p>{{ rsPeriodoSemanaIsoVencimiento['pdi_numero'] }} ({{ rsPeriodoSemanaIsoVencimiento['pdi_fecha_inicio_vencimiento_format'] }} - {{ rsPeriodoSemanaIsoVencimiento['pdi_fecha_fin_vencimiento_format'] }})</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>TIPO MOTIVO:</strong></small></p>
      	<p>{% if rsDcnTipoMotivo['dtm_descripcion'] != '' %} {{ rsDcnTipoMotivo['dtm_descripcion'] }} {% else %} <p style="color: red;">No contiene.</p> {% endif %}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>TIPO DE PAGO:</strong></small></p>
        <p>{% if rsDcnTipoPago['dtp_nombre'] != '' %} {{ rsDcnTipoPago['dtp_nombre'] }} {% else %} <p style="color: red;">No contiene.</p> {% endif %}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>FORMA DE PAGO:</strong></small></p>
        <p>{% if rsDcnFormaPago['dfp_nombre'] != '' %} {{ rsDcnFormaPago['dfp_nombre'] }} {% else %} <p style="color: red;">No contiene.</p> {% endif %}</p>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>IMPORTE TOTAL:</strong></small></p>
        <p>{{ rsTipoMoneda['tim_simbolo'] }} {{ rsDcnDocumento['dcu_importe'] }}</p>
      </div>
      
      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>PORCENTAJE IGV:</strong></small></p>
        <p>{% if rsDcnDocumento['dcu_porcentaje_igv'] != '' %} {{ rsDcnDocumento['dcu_porcentaje_igv'] }} {% else %} <p style="color: red;">No contiene.</p> {% endif %}</p>
      </div>
      
      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>MONTO PORCENTAJE IGV:</strong></small></p>
        <p>{% if rsDcnDocumento['dcu_monto_porcentaje_igv'] != '' %} {{ rsDcnDocumento['dcu_monto_porcentaje_igv'] }} {% else %} <p style="color: red;">No contiene.</p> {% endif %}</p>
      </div>
      
      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>REFERENCIA:</strong></small></p>
        <p>{% if rsDcnDocumento['dcu_referencia'] != '' %} {{ rsDcnDocumento['dcu_referencia'] }} {% else %} No contiene. {% endif %}</p>
      </div>

      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>OBSERVACIONES:</strong></small></p>
        <p>{% if rsDcnDocumento['dcu_observacion'] != '' %} {{ rsDcnDocumento['dcu_observacion'] }} {% else %} No contiene. {% endif %}</p>
      </div>

      {%if rsFondoDetalle != ''%}
      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>CÓDIGO FONDO:</strong></small></p>
        <p><a class="btn-flat VD_btnVerFondo" style="cursor: pointer" data-idfondo="{{ rsFondoDetalle['fod_fon_id'] }}" data-idfondodetalle="{{ rsFondoDetalle['fod_id'] }}">{{ rsFondo['fon_codigo'] }}</a></p> 
      </div>
      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>SEMANA SUSTENTO:</strong></small></p>
        <p>{{ rsPeriodoSemanaIsoSustento['pdi_numero'] }} ({{ rsPeriodoSemanaIsoSustento['pdi_fecha_inicio_sustento_format'] }} - {{ rsPeriodoSemanaIsoSustento['pdi_fecha_fin_sustento_format'] }})</p>
      </div>
      {% else %}
      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone"></div>
      {% endif %}
    </div>
  </div>

  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp" {% if rsDcnDocumento['dcu_anexos'] == 1 %} style="background-color: #C5E1A5;" {% endif %}>
    <div class="mdl-grid mdl-grid--no-margin_ext">

    	<div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>Complementos:</strong></small></p>
        {% if rsDocumentoComplementos != '' %}  
          {% for complemento in rsDocumentoComplementos %}
            <span class="mdl-chip">            
              <span class="mdl-chip__text">{{ complemento['cmp_nombre'] }}: <strong>{{ complemento['dcp_valor'] }}</strong> {% if  complemento['dcp_comentario'] != '' %} <a id="tt{{ complemento['dcp_id'] }}" class="">[+]</a>{% endif %} </span>
          	</span>
            {% if  complemento['dcp_comentario'] != '' %}
            <div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="tt{{ complemento['dcp_id'] }}"> {{ complemento['dcp_comentario']}} </div>
            {% endif %}
          {% endfor %}
        {% endif %}
      </div>

      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>Documento adjunto:</strong></small></p>
        <table class="mdl-data-table mdl-js-data-table" width="100%" id="cntArchivosCargados">
          <tbody>
            {% for archivo in rsDocumentoArchivo %}
            <tr>
              <td class="mdl-data-table__cell--non-numeric"><small>{{ archivo['dca_nombre'] }}.{{archivo['dca_extension']}}</small></td>
              <td>
                <a class="mdl-button mdl-js-button mdl-button--icon" href="/svc/get-file/documentos-{{ rsDcnDocumento['dcu_emp_id'] }}-adjunto-archivo_{{ archivo['dca_id'] }}.{{ archivo['dca_extension'] }}" data-nombrearchivo="{{archivo['file']}}" target="_blank">
                  <i class="material-icons">get_app</i>
                </a>
                <a class="mdl-button mdl-js-button mdl-button--icon VD_btnVerArchivo" data-idarchivo="{{ archivo['dca_id'] }}">
                  <i class="material-icons">remove_red_eye</i>
                </a>
              </td>
            </tr>
            {%endfor%}
          </tbody>
        </table>
      </div>

    </div>
  </div>

  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
  	<div class="mdl-grid mdl-grid--no-margin_ext">

	   	<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
        <p><small><strong>Acciones:</strong></small></p>

        <div class="mdl-list__item mdl-list__item--three-line">
	        <span class="mdl-list__item-primary-content">
	        	{% if rsPersonaCreador['prs_foto_perfil'] == 1 %}
             <i class="material-icons mdl-list__item-avatar" style="background: url(/svc/img/x40/fotoperfil_foto-{{ rsPersonaCreador['prs_id'] }}.png) center center;"></i>
            {% else %} 
            <i class="material-icons mdl-list__item-avatar">person</i>
            {% endif %}
	          <span>{{ rsPersonaCreador['prs_nombres_format'] }} {{ rsPersonaCreador['prs_apellido_paterno_format'] }} {{ rsPersonaCreador['prs_apellido_materno_format'] }}</span>
	          <span style="color: #087A9E">/ {{ rsPersonaCreador['prs_cargo_format'] }}</span>
	          {% if personaAccion['dca_comentario'] != '' %}
			     	<div id="{{ personaAccion['dca_comentario'] }}" class="icon material-icons">textsms</div>
		      	<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="{{ personaAccion['dca_comentario'] }}">
		      		{{ personaAccion['dca_comentario'] }}
		      	</div>
	      		{% endif %}
	          <span class="mdl-list__item-text-body">
	            <small><strong>{{ rsPersonaCreador['dca_tipo_registrado'] }} el</strong></small>
	            {{rsPersonaCreador['dcu_fecha_registro_format']}} a las {{rsPersonaCreador['dcu_hora_registro_format']}}
	          </span>
	        </span>
	      </div>

      {%if listaPersonaAcciones is not empty %}
        {%for personaAccion in listaPersonaAcciones %}
	      <div class="mdl-list__item mdl-list__item--three-line">
		      <span class="mdl-list__item-primary-content">
		        {% if personaAccion['prs_foto_perfil'] == 1 %}
             <i class="material-icons mdl-list__item-avatar" style="background: url(/svc/img/x40/fotoperfil_foto-{{ personaAccion['prs_id'] }}.png) center center;"></i>
            {% else %} 
            <i class="material-icons mdl-list__item-avatar">person</i>
            {% endif %}
		        <span>{{ personaAccion['prs_nombres_format'] }} {{ personaAccion['prs_apellido_paterno_format'] }} {{ personaAccion['prs_apellido_materno_format'] }}</span>
		        <span style="color: #087A9E">/ {{ personaAccion['prs_cargo_format'] }}</span>
		        {% if personaAccion['dca_comentario'] != '' %}
			    	<div id="{{ personaAccion['dca_comentario'] }}" class="icon material-icons">textsms</div>
			     	<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="{{ personaAccion['dca_comentario'] }}">
			     		{{ personaAccion['dca_comentario'] }}
			     	</div>
			     	{% endif %}
		        <span class="mdl-list__item-text-body">
		          <small><strong>{{ personaAccion['dca_tipo_format'] }} el</strong></small>
		          {{personaAccion['dca_fecha_registro_format']}} a las {{personaAccion['dca_hora_registro_format']}}
		        </span>
		      </span>
		    </div>
	      {%endfor%}
	    {%endif%}
      </div>
	  </div>
  </div>
  {% endif %}
</div> 

<script type="text/javascript">

	var _ruc = '{{ rsDcnDocumento['dcu_rte_numero'] }}';
	var _idDocumento = {{ rsDcnDocumento['dcu_id'] }};
	var _NombreArchivo = '{{ rsDcnDocumentoSunat['dcs_nombre_archivo_xml'] }}';

  var startPage = function(){
  	
  	// -------------- Datos Session - Modulo ---------------------- //
		$("#Session_Permiso").text('{{ SessionPermiso }}');
		$("#Session_SubModulo").text('{{ SessionSubModulo }}');
		$("#Session_Modulo").text('{{ SessionModulo }}');

	$('#DA_btnPrevious').click(function(e){
      e.preventDefault()

      location.href = '/#documentos/datos-adicionales-documento/{{ previous }}';
    });

    $('#DA_btnNext').click(function(e){
      e.preventDefault()
      
      location.href = '/#documentos/datos-adicionales-documento/{{ next }}';
    });

    $('#DA_btnVolver').click(function(e){
      e.preventDefault();
      location.href = '/#documentos/listado-documentos';
    });
    
    $('.VD_btnVerArchivo').click(function(e){
		
		var _idArchivo = $(this).data('idarchivo');
    	
		MainDialog({
			tipo: 'prompt',
			titulo: 'Ver archivo',
			tipoContenido: 'ajax',
			idDialog: '#BP_DialogPromptXlarge',
			contenido:
			{
				url: '/documentos/wsg/procesos-ver-documento/contenido-ver-archivo/',
				datos: {idArchivo: _idArchivo},          
				success: function(){
					UpdateMDL();
				}
			},
			botones: {
				aceptar: {
					idAceptar: '#BP_btnDialogPromptXlargeActualizar',
					visible: false
				},
				cancelar: {
					idCancelar: '#BP_btnDialogPromptXlargeCancelar'
				}
			}
		});
	});

	$('.VD_btnVerFondo').click(function(e){

		var _idFondoDetalle = $(this).data('idfondodetalle');
		var _idFondo = $(this).data('idfondo');
    	
	  	MainDialog({
	      tipo: 'prompt',
	      titulo: 'Ver fondo',
	      tipoContenido: 'ajax',
	      idDialog: '#BP_DialogPromptXlarge',
	      contenido:{
	        url: '/documentos/wsg/procesos-ver-documento/contenido-ver-fondo/',
	        datos: {idFondo: _idFondo, idFondoDetalle: _idFondoDetalle},          
	      	success: function(){
	          UpdateMDL();
	        }
	      },
	      botones: {
	        aceptar: {
	          idAceptar: '#BP_btnDialogPromptXlargeActualizar',
	          visible: false
	        },
	        cancelar: {
	          idCancelar: '#BP_btnDialogPromptXlargeCancelar'
	        }
	      }
	    });
	});

    $('#DA_btnVistaPrevia').click(function(e){
    	
	  	MainDialog({
	      tipo: 'prompt',
	      titulo: 'Vista previa del documento',
	      tipoContenido: 'ajax',
	      idDialog: '#BP_DialogPromptXlarge',
	      contenido:{
	        url: '/documentos/wsg/procesos-registro-documento/vista-previa-documento-guardado/',
	        datos: {nombreArchivoXml: _NombreArchivo, idDocumento: _idDocumento},          
	      	success: function(){
	          UpdateMDL();
	        }
	      },
	      botones: {
	        aceptar: {
	          idAceptar: '#BP_btnDialogPromptXlargeActualizar',
	          visible: false
	        },
	        cancelar: {
	          idCancelar: '#BP_btnDialogPromptXlargeCancelar'
	        }
	      }
	    });
	  });

	  $('#DA_btnDescargarXml').click(function(e){
	    e.preventDefault();

	    $.fileDownload('/documentos/wsg/procesos-listado-documento/get-documento-xml',{
	      data:{idDocumento: _idDocumento},
	      httpMethod: "POST"
	    });
	  });

	  $('#DA_btnVerificarDocumento').click(function(e){
      e.preventDefault();

      var _urlPost = '/documentos/wsg/procesos-listado-documento/verificar-documento';
      var _dataPost = {idDocumento: _idDocumento};

      MainDialog({
        tipo: 'confirm',
        titulo: 'Precaución!',
        contenido: 'Esta por verificar el documento. Recuerde que tiene que realizar los cálculos de detracción, retención o percepción en caso de que lo amerite. ¿Desea continuar?', 
        idDialog: '#BP_DialogConfirm',
        botones:{
          aceptar: {
            idAceptar: '#BP_btnDialogConfirmar',
            visible: true,
            click: function(){
              $.ajax({
                method: 'POST',
                url: _urlPost,
                data: _dataPost
              })
              .done(function(jsn){
                location.reload();                     
              });
            }
          },
          cancelar: {
            idCancelar: '#BP_btnDialogCancelar'
          }
        }
      });
    });

    $('#DA_btnAnularDocumento').click(function(e){
    	e.preventDefault();

    	var _urlPost = '/documentos/wsg/procesos-listado-documento/contenido-anular-documento';
      var _dataPost = {idDocumento: _idDocumento};

     	MainDialog({
        tipo: 'prompt',
        titulo: 'Anular documento',
        tipoContenido: 'ajax',
        idDialog: '#BP_DialogPromptMedium',
        contenido: {
          url: _urlPost,
          datos: _dataPost,
          frmAjx:{
            idFrm: '#LD_frmAnularDocumento',
            success: function (data){
	            if(data.status == 1)
	            {
	              if(data.error.LD_motivo !== undefined && data.error.LD_motivo != '')
	              {
	                SetErrMDL('#LD_motivo', false);
	              }
	            }
	            else if(data.status == 2)
	            {
	              location.reload();
	            }
            }
          },
          success: function(){
            UpdateMDL();
          }
        },
        botones: {
          aceptar: {
            idAceptar: '#BP_btnDialogPromptMediumActualizar',
            visible: true
          },
          cancelar: {
            idCancelar: '#BP_btnDialogPromptMediumCancelar'
          }
        }
      });

    });

    $('#DA_btnProgramarDocumento').click(function(e){
      e.preventDefault();

      var _urlPost = '/documentos/wsg/procesos-listado-documento/programar-documento';
      var _dataPost = {idDocumento: _idDocumento};

      MainDialog({
        tipo: 'confirm',
        titulo: 'Precaución!',
        contenido: 'Esta por programar el documento. ¿Desea continuar?', 
        idDialog: '#BP_DialogConfirm',
        botones:{
          aceptar: {
            idAceptar: '#BP_btnDialogConfirmar',
            visible: true,
            click: function(){
              $.ajax({
                method: 'POST',
                url: _urlPost,
                data: _dataPost
              })
              .done(function(jsn){
                location.reload();                     
              });
            }
          },
          cancelar: {
            idCancelar: '#BP_btnDialogCancelar'
          }
        }
      });
    });

    $('#DA_btnCancelarDocumento').click(function(e){
    	e.preventDefault();

    	var _urlPost = '/documentos/wsg/procesos-listado-documento/contenido-cancelar-documento';
      var _dataPost = {idDocumento: _idDocumento};

     	MainDialog({
        tipo: 'prompt',
        titulo: 'Cancelar documento',
        tipoContenido: 'ajax',
        idDialog: '#BP_DialogPromptMedium',
        contenido: {
          url: _urlPost,
          datos: _dataPost,
          frmAjx:{
            idFrm: '#LD_frmCancelarDocumento',
            success: function (data){
	            if(data.status == 1)
	            {
	              if(data.error.LD_motivo !== undefined && data.error.LD_motivo != '')
	              {
	                SetErrMDL('#LD_motivo', false);
	              }
	            }
	            else if(data.status == 2)
	            {
	              location.reload();
	            }
            }
          },
          success: function(){
            UpdateMDL();
          }
        },
        botones: {
          aceptar: {
            idAceptar: '#BP_btnDialogPromptMediumActualizar',
            visible: true
          },
          cancelar: {
            idCancelar: '#BP_btnDialogPromptMediumCancelar'
          }
        }
      });

    });

	$('#DA_btnAdjuntarNotas').click(function(e){
			
		e.preventDefault();

		MainDialog({
			tipo: 'prompt',
			titulo: 'Buscar notas crédito / débito',
			tipoContenido: 'ajax',
			idDialog: '#BP_DialogPromptMedium',
			contenido:
			{
				url: '/documentos/wsg/procesos-listado-documento/contenido-buscar-notas/',
				datos: {idDocumento: _idDocumento, ruc: _ruc},          
				success: function(){
					UpdateMDL();

					$('.LD_btnVerDocumento').click(function(e){
						e.preventDefault();
							
						var _idDocumento = $(this).data('idnota');

						MainDialog({
							tipo: 'prompt',
							titulo: 'Ver documento',
							tipoContenido: 'ajax',
							idDialog: '#BP_DialogPromptXlarge',
							contenido:{
								url: '/documentos/wsg/procesos-listado-documento/contenido-ver-documento',
								datos: {idDocumento: _idDocumento},
								success: function(){
									UpdateMDL();
								}
							},
							botones:{
								aceptar:{
									idAceptar: '#BP_btnDialogPromptXlargeActualizar',
									visible: false
								},
								cancelar:{
									idCancelar: '#BP_btnDialogPromptXlargeCancelar',
									texto: 'Cerrar'
								}
							}
						});
					});
						
					$('.LD_btnAsignarNota').click(function(e){
						e.preventDefault();

						var _idNota = $(this).data('idnota');
						var _idDocumento = $(this).data('iddocumento');

						MainDialog({
							tipo: 'prompt',
							titulo: 'Aplicar nota crédito / débito',
							tipoContenido: 'ajax',
							idDialog: '#BP_DialogPromptSmall',
							contenido: {
								url: '/documentos/wsg/procesos-listado-documento/contenido-aplicar-nota',
								datos: {idDocumento: _idDocumento, idNota: _idNota},
								frmAjx:{
									idFrm: '#AN_frmAplicarNota',
									success: function (data){
										if(data.status == 1)
										{
											if(data.error !== undefined && data.error != '')
											{
												alert(data.error);
											}
										}
										else if(data.status == 2)
										{
											location.reload();
											AJS.dialog2("#BP_DialogPromptMedium").hide();
										}
									}
								},
								success: function(){
									UpdateMDL();
								}
							},
							botones: {
								aceptar: {
									idAceptar: '#BP_btnDialogPromptSmallActualizar',
									visible: true
								},
								cancelar: {
									idCancelar: '#BP_btnDialogPromptSmallCancelar',
									texto: 'Cerrar'
								}
							}
						});
					});
						
					$('.LD_btnQuitarNota').click(function(e){
						e.preventDefault();

						var _idNota = $(this).data('idnota');
						var _idDocumento = $(this).data('iddocumento');

						MainDialog({
							tipo: 'prompt',
							titulo: 'Quitar nota crédito / débito',
							tipoContenido: 'ajax',
							idDialog: '#BP_DialogPromptSmall',
							contenido: {
								url: '/documentos/wsg/procesos-listado-documento/contenido-quitar-nota',
								datos: {idDocumento: _idDocumento, idNota: _idNota},
								frmAjx:{
									idFrm: '#QN_frmQuitarNota',
									success: function (data){
										if(data.status == 1)
										{
											if(data.error !== undefined && data.error != '')
											{
												alert(data.error);
											}
										}
										else if(data.status == 2)
										{
											location.reload();
											AJS.dialog2("#BP_DialogPromptMedium").hide();
										}
									}
								},
								success: function(){
									UpdateMDL();
								}
							},
							botones: {
								aceptar: {
									idAceptar: '#BP_btnDialogPromptSmallActualizar',
									visible: true
								},
								cancelar: {
									idCancelar: '#BP_btnDialogPromptSmallCancelar',
									texto: 'Cerrar'
								}
							}
						});
					});
				}
			},
			botones: 
			{
				aceptar:
				{
					idAceptar: '#BP_btnDialogPromptMediumActualizar',
					visible: false
				},
				cancelar:
				{
					idCancelar: '#BP_btnDialogPromptMediumCancelar'
				}
			}
		});
	});

    $('input[name="DA_iptTipoRegimen"]').click(function(e){
    	if ($(this).is(':checked'))
    	{
    		if($(this).val() == 1)  // SI  es ninguno
    		{
    			$('#DA_contentDetraccion').fadeOut();
    			$('#DA_contentRetencion').fadeOut();
    			$('#DA_contentPercepcion').fadeOut();
    		}
    		if($(this).val() == 2)  // SI  es Detracción
    		{
    			$('#DA_contentRetencion').fadeOut();
    			$('#DA_contentPercepcion').fadeOut();
    			$('#DA_contentDetraccion').fadeIn();
    		}
    		if($(this).val() == 3)  // SI  es Retencción
    		{
    			$('#DA_contentDetraccion').fadeOut();
    			$('#DA_contentPercepcion').fadeOut();
    			$('#DA_contentRetencion').fadeIn();
    		}
    		if($(this).val() == 4)  // SI  es Percepción
    		{
    			$('#DA_contentDetraccion').fadeOut();
    			$('#DA_contentRetencion').fadeOut();
    			$('#DA_contentPercepcion').fadeIn();
    		}
    	}	
    });

    $('#DA_btnBuscarCuenta').click(function(e){
    	e.preventDefault();

    	MainDialog({
        tipo: 'prompt',
        titulo: 'Buscar cuenta bancaria',
        tipoContenido: 'ajax',
        idDialog: '#BP_DialogPromptMedium',
        contenido: {
          url: '/documentos/wsg/procesos-datos-adicionales-documento/contenido-buscar-cuenta-bancaria/',
          datos: {ruc: _ruc, idDocumento: _idDocumento},          
          success: function(){
            UpdateMDL();

            $('.AD_btnAdicionarCuenta').click(function(e){
            	e.preventDefault();

            	var _idCuenta = $(this).data('id');

            	var _tipoCuenta = $('input[name="AD_iptTipoCuenta'+_idCuenta+'"]:checked').val();

            	$.ajax({
            		method: 'POST',
            		url: '/documentos/wsg/procesos-datos-adicionales-documento/asignar-cuenta-documento',
            		data: {idDocumento: _idDocumento, idCuenta: _idCuenta, tipoCuenta: _tipoCuenta}
            	})
            	.done(function(data){
            		if(data.status == 1)
            		{
            			alert('Ya esta asignado la cuenta');
            		}
            		if(data.status == 2)
            		{
            			$('#DA_contentListaCuentasBancarias').load('/documentos/wsg/procesos-datos-adicionales-documento/listado-cuenta-bancaria-asignadas',{idDocumento: _idDocumento});
            			AJS.dialog2("#BP_DialogPromptMedium").hide();
            		}
            	});
            });
          }
        },
        botones: {
          aceptar: {
            idAceptar: '#BP_btnDialogPromptMediumActualizar',
            visible: false
          },
          cancelar: {
          	idCancelar: '#BP_btnDialogPromptMediumCancelar'
          }
        }
      });
    });

	var _tipoMoneda = "{{ rsDcnDocumento['dcu_tim_id'] }}";

	$('#DA_btnBuscarOtrasCuentas').click(function(e){
		e.preventDefault();

		MainDialog({
			tipo: 'prompt',
			titulo: 'Buscar cuentas sin RUC',
			tipoContenido: 'ajax',
			idDialog: '#BP_DialogPromptMedium',
			contenido: {
				url: '/documentos/wsg/procesos-datos-adicionales-documento/contenido-buscar-otras-cuentas-bancarias/',
				datos: {tipoMoneda: _tipoMoneda},          
				success: function(){
					UpdateMDL();

					$('.AD_btnAdicionarOtraCuenta').click(function(e){
						e.preventDefault();

						var _idCuenta = $(this).data('id');
						var _tipoCuenta = $('input[name="AD_iptTipoCuenta'+_idCuenta+'"]:checked').val();

						$.ajax({
							method: 'POST',
							url: '/documentos/wsg/procesos-datos-adicionales-documento/asignar-cuenta-documento',
							data: {idDocumento: _idDocumento, idCuenta: _idCuenta, tipoCuenta: _tipoCuenta}
						})
						.done(function(data){
							if(data.status == 1)
							{
								alert('Ya esta asignado la cuenta');
							}
							if(data.status == 2)
							{
								$('#DA_contentListaCuentasBancarias').load('/documentos/wsg/procesos-datos-adicionales-documento/listado-cuenta-bancaria-asignadas',{idDocumento: _idDocumento});
								AJS.dialog2("#BP_DialogPromptMedium").hide();
							}
						});
					});
				}
			},
			botones: {
				aceptar: {
					idAceptar: '#BP_btnDialogPromptMediumActualizar',
					visible: false
				},
				cancelar: {
					idCancelar: '#BP_btnDialogPromptMediumCancelar'
				}
			}
		});
	});

    $('#DA_btnAgregarCuenta').click(function(e){
    	e.preventDefault();

    	MainDialog({
        tipo: 'prompt',
        titulo: 'Agregar cuenta bancaria',
        tipoContenido: 'ajax',
        idDialog: '#BP_DialogPromptMedium',
        contenido: {
          url: '/documentos/wsg/procesos-datos-adicionales-documento/contenido-agregar-cuenta-bancaria/',
          datos: {ruc: _ruc, idDocumento: _idDocumento},
          frmAjx:{
            idFrm: '#DA_frmAgregarCuentaBancaria',
            success: function (data){
              if (data.status == 1)
              {
              	if(data.error.DA_iptEntidadFinanciera !== undefined && data.error.DA_iptEntidadFinanciera != '')
                {
                  SetErrMDL('#DA_iptEntidadFinanciera', false);
                }
              	if(data.error.DA_iptTipoCuenta !== undefined && data.error.DA_iptTipoCuenta != '')
                {
                  SetErrMDL('#DA_iptTipoCuenta', false);
                }
              	if(data.error.DA_iptTipoMonenda !== undefined && data.error.DA_iptTipoMonenda != '')
                {
                  SetErrMDL('#DA_iptTipoMonenda', false);
                }
              	if(data.error.DA_iptNroCuenta !== undefined && data.error.DA_iptNroCuenta != '')
                {
                  SetErrMDL('#DA_iptNroCuenta', false);
                }
              }

              if(data.status == 2)
              {
               // dataSourceDetallePedido.read();

              }
            }
          },
          success: function(){
            UpdateMDL();
          }
        },
        botones: {
          aceptar: {
            idAceptar: '#BP_btnDialogPromptMediumActualizar',
            visible: true
          },
          cancelar: {
          	idCancelar: '#BP_btnDialogPromptMediumCancelar'
          }
        }
      });
    });

    $(document).on('click','.DA_btnQuitarCuenta', function(e){
    	e.preventDefault();

    	var _idDocumentoCuenta = $(this).data('id');

    	MainDialog({
        tipo: 'confirm',
        titulo: 'Advertencia!',
        contenido: 'Esta por eliminar una asignación de cuenta bancaria. ¿Desea continuar con la acción?.',
        idDialog: '#BP_DialogConfirm',
        botones: {
          aceptar: {
            idAceptar: '#BP_btnDialogConfirmar',
            visible: true,
            click: function(){
            	$.ajax({
              	method: 'POST',
                url: '/documentos/wsg/procesos-datos-adicionales-documento/quitar-cuenta-bancaria',
                data: {idDocumentoCuenta: _idDocumentoCuenta}
              })
              .done(function(jsn){              	
               	$('#DA_contentListaCuentasBancarias').load('/documentos/wsg/procesos-datos-adicionales-documento/listado-cuenta-bancaria-asignadas',{idDocumento: _idDocumento});
              });
            }
          },
          cancelar: {
          	idCancelar: '#BP_btnDialogCancelar'
          }
        }
      });
    });

    $(document).on('click','.DA_btnEditarCuenta', function(e){
    	e.preventDefault();

    	var _idDocumentoCuenta = $(this).data('id');

    	MainDialog({
        tipo: 'prompt',
        titulo: 'Editar cuenta bancaria',
        tipoContenido: 'ajax',
        idDialog: '#BP_DialogPromptMedium',
        contenido: {
          url: '/documentos/wsg/procesos-datos-adicionales-documento/contenido-editar-cuenta-bancaria/',
          datos: {ruc: _ruc, idDocumentoCuenta: _idDocumentoCuenta},
          frmAjx:{
            idFrm: '#DA_frmEditarCuentaBancaria',
            success: function (data){
              if (data.status == 1)
              {
              	if(data.error.DA_iptEntidadFinanciera !== undefined && data.error.DA_iptEntidadFinanciera != '')
                {
                  SetErrMDL('#DA_iptEntidadFinanciera', false);
                }
              	if(data.error.DA_iptTipoCuenta !== undefined && data.error.DA_iptTipoCuenta != '')
                {
                  SetErrMDL('#DA_iptTipoCuenta', false);
                }
              	if(data.error.DA_iptTipoMonenda !== undefined && data.error.DA_iptTipoMonenda != '')
                {
                  SetErrMDL('#DA_iptTipoMonenda', false);
                }
              	if(data.error.DA_iptNroCuenta !== undefined && data.error.DA_iptNroCuenta != '')
                {
                  SetErrMDL('#DA_iptNroCuenta', false);
                }
              }
              if(data.status == 2)
              {
              	$('#DA_contentListaCuentasBancarias').load('/documentos/wsg/procesos-datos-adicionales-documento/listado-cuenta-bancaria-asignadas',{idDocumento: _idDocumento});
            		AJS.dialog2("#BP_DialogPromptMedium").hide();
              }
            }
          },
          success: function(){
            UpdateMDL();
          }
        },
        botones: {
          aceptar: {
            idAceptar: '#BP_btnDialogPromptMediumActualizar',
            visible: true
          },
          cancelar: {
          	idCancelar: '#BP_btnDialogPromptMediumCancelar'
          }
        }
      });
    });

    $(document).on('click','.DA_btnEliminarCuenta', function(e){
    	e.preventDefault();

    	var _idDocumentoCuenta = $(this).data('id');

    	MainDialog({
        tipo: 'confirm',
        titulo: 'Advertencia!',
        contenido: 'Esta por eliminar esta cuenta bancaria. ¿Desea continuar?.',
        idDialog: '#BP_DialogConfirm',
        botones: {
          aceptar: {
            idAceptar: '#BP_btnDialogConfirmar',
            visible: true,
            click: function(){
            	$.ajax({
              	method: 'POST',
                url: '/documentos/wsg/procesos-datos-adicionales-documento/eliminar-cuenta-bancaria',
                data: {idDocumentoCuenta: _idDocumentoCuenta}
              })
              .done(function(jsn){
               	$('#DA_contentListaCuentasBancarias').load('/documentos/wsg/procesos-datos-adicionales-documento/listado-cuenta-bancaria-asignadas',{idDocumento: _idDocumento});
              });
            }
          },
          cancelar: {
          	idCancelar: '#BP_btnDialogCancelar'
          }
        }
      });
    });

    $('#DA_frmDatosAdicionales').ajaxForm({
      dataType: 'json',
      success: function (data){
        if(data.status == 1)
        {
          if(data.error.DA_iptImporteDet !== undefined && data.error.DA_iptImporteDet != '')
          {
            SetErrMDL('#DA_iptImporteDet', false);
          }	
          if(data.error.DA_iptPorcentajeDet !== undefined && data.error.DA_iptPorcentajeDet != '')
          {
            SetErrMDL('#DA_iptPorcentajeDet', false);
          }
          if(data.error.DA_iptMontoDet !== undefined && data.error.DA_iptMontoDet != '')
          {
            SetErrMDL('#DA_iptMontoDet', false);
          }
          if(data.error.DA_iptImporteTotalDet !== undefined && data.error.DA_iptImporteTotalDet != '')
          {
            SetErrMDL('#DA_iptImporteTotalDet', false);
          }

        {% if rsTipoMoneda['tim_id'] != constant("ID_TIPO_MONEDA_POR_DEFECTO") %}
					        	
					if(data.error.DA_iptValorCambioDet !== undefined && data.error.DA_iptValorCambioDet != '')
					{
						SetErrMDL('#DA_iptValorCambioDet', false);
					}
					if(data.error.DA_iptMontoCambioDet !== undefined && data.error.DA_iptMontoCambioDet != '')
					{
						SetErrMDL('#DA_iptMontoCambioDet', false);
					}
					if(data.error.DA_iptImporteCambioDet !== undefined && data.error.DA_iptImporteCambioDet != '')
					{
						SetErrMDL('#DA_iptImporteCambioDet', false);
					}

        {% endif %}


          if(data.error.DA_iptNroPagoRet !== undefined && data.error.DA_iptNroPagoRet != '')
          {
            SetErrMDL('#DA_iptNroPagoRet', false);
          }
          if(data.error.DA_iptImportePagoRet !== undefined && data.error.DA_iptImportePagoRet != '')
          {
            SetErrMDL('#DA_iptImportePagoRet', false);
          }
          if(data.error.DA_iptPorcentajeRet !== undefined && data.error.DA_iptPorcentajeRet != '')
          {
            SetErrMDL('#DA_iptPorcentajeRet', false);
          }
          if(data.error.DA_iptImporteRet !== undefined && data.error.DA_iptImporteRet != '')
          {
            SetErrMDL('#DA_iptImporteRet', false);
          }

          if(data.error.DA_iptPorcentajePer !== undefined && data.error.DA_iptPorcentajePer != '')
          {
            SetErrMDL('#DA_iptPorcentajePer', false);
          }
          if(data.error.DA_iptImportePer !== undefined && data.error.DA_iptImportePer != '')
          {
            SetErrMDL('#DA_iptImportePer', false);
          }
        }
        if (data.status == 2){
          //location.href = '/#documentos/listado-documentos';
          location.reload();
          /*var dataMsjAgregarItem = {message: '¡Los cambios se registraron correctamente!'};
	        var mainSnackBarContainer = document.querySelector('#BP_MainSnackBar');
	        mainSnackBarContainer.MaterialSnackbar.showSnackbar(dataMsjAgregarItem);*/
        }
      }
    });

    //cambio datos
    $('#DA_iptPorcentajeDet').change(function(){
    	calcularDetraccion();
    });
    
    $('#DA_iptMontoPagoRet').change(function(){
    	
    	var _DA_iptIdTipoDocumento = $('#DA_iptIdTipoDocumento').val();
    	
    	if(_DA_iptIdTipoDocumento == 1 || _DA_iptIdTipoDocumento == 2 || _DA_iptIdTipoDocumento == 3) // FACTURA ELECTRÓNICA MANUAL O POR REGULARIZAR
    	{
    		calcularRetencion();
    	}
    	else if(_DA_iptIdTipoDocumento == 13) // FACTURA NO DOMICILIADA
    	{
    		$('#DA_iptPorcentajeRet').change(function(){
		    	calcularRetencion();
		    });
    	}
    });

    $('#DA_iptPorcentajePer').change(function(){
    	calcularPercepcion();
    });
  }

  function calcularDetraccion()
  {
  	var _DA_iptTipoMoneda = $('#DA_iptTipoMonedaDet').val();
  	var _DA_iptImporteDet = $('#DA_iptImporteDet').val();
  	var _DA_iptPorcentajeDet = $('#DA_iptPorcentajeDet').val();
  	var _DA_iptValorCambioDet = $('#DA_iptValorCambioDet').val();

  	if((_DA_iptImporteDet !== 'undefined' && _DA_iptImporteDet != '') && (_DA_iptPorcentajeDet !== 'undefined' && _DA_iptPorcentajeDet != ''))
  	{
  		$.ajax({
  			method: 'POST',
  			url: '/documentos/wsg/procesos-datos-adicionales-documento/calculos-detraccion',
  			data: {
  				DA_iptTipoMoneda: _DA_iptTipoMoneda,
  				DA_iptImporteDet: _DA_iptImporteDet,
  				DA_iptPorcentajeDet: _DA_iptPorcentajeDet,
  				DA_iptValorCambioDet: _DA_iptValorCambioDet
  			}
  		})
  		.done(function(jsn){
  			if(jsn.status == 2)
  			{
  				SetValMDL('#DA_iptMontoDet', jsn.data.monto_porcentaje);
  				SetValMDL('#DA_iptImporteTotalDet', jsn.data.importe_pago);

  				if($("#DA_iptValorCambioDet").length > 0)
  				{
					  SetValMDL('#DA_iptMontoCambioDet', jsn.data.monto_porcentaje_cambio);
					  SetValMDL('#DA_iptImporteCambioDet', jsn.data.importe_pago_cambio);
					}
  			}
  			else
  			{
  				SetValMDL('#DA_iptMontoDet', '');
  				SetValMDL('#DA_iptImporteTotalDet', '');

  				if($('#DA_iptValorCambioDet').length > 0)
  				{
					  SetValMDL('#DA_iptMontoCambioDet', '');
					  SetValMDL('#DA_iptImporteCambioDet', '');
					}
  			}
  		});
  	}
  }

  function calcularRetencion()
  {
  	var _DA_iptIdDocumento = $('#DA_iptIdDocumento').val();
  	var _DA_iptImporteRet = $('#DA_iptImporteRet').val();
  	var _DA_iptMontoPagoRet = $('#DA_iptMontoPagoRet').val();
  	var _DA_iptPorcentajeRet = $('#DA_iptPorcentajeRet').val();
  	var _DA_iptValorCambioRet = $('#DA_iptValorCambioRet').val();

  	if((_DA_iptImporteRet !== 'undefined' && _DA_iptImporteRet != '') && (_DA_iptMontoPagoRet !== 'undefined' && _DA_iptMontoPagoRet != ''))
  	{
  		$.ajax({
  			method: 'POST',
  			url: '/documentos/wsg/procesos-datos-adicionales-documento/calculos-retencion',
  			data:{
  				DA_iptIdDocumento: _DA_iptIdDocumento,
  				DA_iptImporteRet: _DA_iptImporteRet,
  				DA_iptMontoPagoRet: _DA_iptMontoPagoRet,
  				DA_iptPorcentajeRet: _DA_iptPorcentajeRet,
  				DA_iptValorCambioRet: _DA_iptValorCambioRet
  			}
  		})
  		.done(function(jsn){
  			if(jsn.status == 2) // FACTURA ELECTRÓNICA, MANUAL O POR REGULARIZAR
  			{
  				SetValMDL('#DA_iptPorcentajeRet', jsn.data.porcentaje_retenido);
	  			SetValMDL('#DA_iptMontoRet', jsn.data.monto_retenido);
	  			SetValMDL('#DA_iptImportePagoRet', jsn.data.importe_pago);
	
	  			if($('#DA_iptValorCambioRet').length > 0)
	  			{
	  				SetValMDL('#DA_iptMontoPagoCambioRet', jsn.data.monto_pago_cambio);
	  				SetValMDL('#DA_iptMontoCambioRet', jsn.data.monto_rentenido_cambio);
	  				SetValMDL('#DA_iptImportePagoCambioRet', jsn.data.importe_pago_cambio);
	  			}
  			}
  			else if(jsn.status == 3)
  			{
	  			SetValMDL('#DA_iptMontoRet', jsn.data.monto_retenido);
	  			SetValMDL('#DA_iptImportePagoRet', jsn.data.importe_pago);
	
	  			if($('#DA_iptValorCambioRet').length > 0)
	  			{
	  				SetValMDL('#DA_iptMontoPagoCambioRet', jsn.data.monto_pago_cambio);
	  				SetValMDL('#DA_iptMontoCambioRet', jsn.data.monto_rentenido_cambio);
	  				SetValMDL('#DA_iptImportePagoCambioRet', jsn.data.importe_pago_cambio);
	  			}
  			}
  			else
  			{
  				SetValMDL('#DA_iptMontoRet', '');
  				SetValMDL('#DA_iptImportePagoRet', '');

  				if($('#DA_iptValorCambioRet').length > 0)
  				{
  					SetValMDL('#DA_iptMontoCambioRet', '');
  					SetValMDL('#DA_iptMontoCambioDet', '');
  				}
  			}
  		});
  	}
  }

  function calcularPercepcion()
  {
  	var _DA_iptImportePer = $('#DA_iptImportePer').val();
  	var _DA_iptPorcentajePer = $('#DA_iptPorcentajePer').val();

  	if((_DA_iptImportePer !== 'undefined' && _DA_iptImportePer != '') && (_DA_iptPorcentajePer !== 'undefined' && _DA_iptPorcentajePer != ''))
  	{
  		$.ajax({
  			method: 'POST',
  			url: '/documentos/wsg/procesos-datos-adicionales-documento/calculos-percepcion',
  			data:{
  				DA_iptImportePer: _DA_iptImportePer,
  				DA_iptPorcentajePer: _DA_iptPorcentajePer
  			}
  		})
  		.done(function(jsn){
  			if(jsn.status == 2)
  			{
  				SetValMDL('#DA_iptMontoPer', jsn.data.monto_porcentaje);
  				SetValMDL('#DA_iptImportePagoPer', jsn.data.importe_pago);
  			}
  			else
  			{
  				SetValMDL('#DA_iptMontoPer', '');
  				SetValMDL('#DA_iptImportePagoPer', '');
  			}
  		});
  	}
  }

</script>