<form class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card" name="frm" id="LC_frmCalculosContables" action="/documentos/wsg/procesos-datos-adicionales-documento/guardar-datos-adicionales-percepcion" method="post">

	<input type="hidden" name="DA_iptIdDocumento" id="DA_iptIdDocumento" value="{{ rsDcnDocumento['dcu_id'] }}">
	<input type="hidden" name="DA_iptIdTipoDocumento" id="DA_iptIdTipoDocumento" value="{{ rsDcnDocumento['dcu_tdo_id'] }}">
	<input type="hidden" name="DA_iptIdOrdenPago" id="DA_iptIdOrdenPago" value="{{ idOrden }}">
    
	<div class="mdl-grid mdl-grid--no-margin_ext">
		<div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
			<div class="mdl-textfield mdl-textfield-_ext mdl-content__anchor-_ext">
				<label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="DA_iptTipoRegimen-1">
					<input type="radio" id="DA_iptTipoRegimen-1" class="mdl-radio__button" name="DA_iptTipoRegimen" value="1" {% if tipoUsuario == 4 or tipoUsuario == 5 %} disabled {% endif %} {% if rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 1 %}checked{% endif %}>
					<span class="mdl-radio__label">Ninguno</span>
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
	
	<div class="mdl-grid mdl-grid--no-margin_ext" id="DA_contentPercepcion" {% if rsDcnDocumentoRegimen['dcr_tipo_regimen'] != 4 %}style="display:none;"{% endif %}>
		<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
				<input class="mdl-textfield__input" name="DA_iptImporteDet" id="DA_iptImporteDet" type="text" value="{{ rsDcnDocumento['dcu_importe'] }}" readonly="readonly">
				<label class="mdl-textfield__label" for="DA_iptImporteDet">Importe</label>
				<span class="mdl-textfield__error">Ingrese el importe</span>
			</div>
		</div>
		<div class="mdl-cell mdl-cell--3-col">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
				<input class="mdl-textfield__input" name="DA_iptMontoDet" id="DA_iptMontoDet" type="text"  {% if tipoUsuario == 4 or tipoUsuario == 5 %} disabled {% endif %} value="{% if rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 2 %}{{ rsDcnDocumentoRegimen['drc_monto_pct'] }}{% endif %}">
				<label class="mdl-textfield__label" for="DA_iptMontoDet">Monto</label>
				<span class="mdl-textfield__error">Ingrese el monto</span>
			</div>
		</div>
		<div class="mdl-cell mdl-cell--3-col">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
				<input class="mdl-textfield__input" name="DA_iptImporteTotalDet" id="DA_iptImporteTotalDet" type="text" readonly {% if tipoUsuario == 4 or tipoUsuario == 5 %} disabled {% endif %} value="{% if rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 2 %}{{ rsDcnDocumentoRegimen['drc_importe_total'] }}{% endif %}">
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
</form>

<script type="text/javascript">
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

	$('#DA_iptMontoDet').change(function(){
		//clearInputs();
		calcularPercepcion();
	});
    
	$('#DA_iptMontoPagoRet').change(function(){
		var _DA_iptIdTipoDocumento = $('#DA_iptIdTipoDocumento').val();
    	
		if(_DA_iptIdTipoDocumento == 1 || _DA_iptIdTipoDocumento == 2) // FACTURA ELECTRÓNICA O MANUAL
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

	function calcularPercepcion()
	{
		var _DA_iptTipoMoneda = $('#DA_iptTipoMonedaDet').val();
		var _DA_iptImporteDet = $('#DA_iptImporteDet').val();
		var _DA_iptMontoDet = $('#DA_iptMontoDet').val();
		var _DA_iptValorCambioDet = $('#DA_iptValorCambioDet').val();

		if((_DA_iptImporteDet != '') && (_DA_iptMontoDet != ''))
		{
			$.ajax({
				method: 'POST',
				url: '/documentos/wsg/procesos-datos-adicionales-documento/calculos-percepcion',
				data: {

					DA_iptTipoMoneda: _DA_iptTipoMoneda,
					DA_iptImporteDet: _DA_iptImporteDet,
					DA_iptMontoDet: _DA_iptMontoDet,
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
				if(jsn.status == 1)
				{
					if(jsn.error.error_monto !== undefined && jsn.error.error_monto != '')
					{
						alert(jsn.error.error_monto);
						clearInputs();
					}
				}
				else if(jsn.status == 2) // FACTURA MANUAL Y ELECTRÓNICA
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

	function clearInputs()
	{
		RtrMDL('#DA_iptMontoDet');
		RtrMDL('#DA_iptImporteTotalDet');
		RtrMDL('#DA_iptMontoCambioDet');
		RtrMDL('#DA_iptImporteCambioDet');
		RtrMDL('#DA_iptNroPagoRet');
		RtrMDL('#DA_iptMontoPagoRet');
		RtrMDL('#DA_iptPorcentajeRet');
		RtrMDL('#DA_iptMontoRet');
		RtrMDL('#DA_iptImportePagoRet');
		RtrMDL('#DA_iptMontoPagoCambioRet');
		RtrMDL('#DA_iptMontoCambioRet');
		RtrMDL('#DA_iptImportePagoCambioRet');
	}

	$('#DA_iptPorcentajeDet').keypress(function(tecla) {
		if(tecla.charCode == 46 || tecla.charCode == 48 || tecla.charCode == 49 || tecla.charCode == 50 || tecla.charCode == 51 || tecla.charCode == 52 ||
			tecla.charCode == 53 ||	tecla.charCode == 54 || tecla.charCode == 55 || tecla.charCode == 56 || tecla.charCode == 57)
		{
			return true;
		}
		else
		{
			return false;
		}
	});

	var startPage = function(){
		
	}
</script>