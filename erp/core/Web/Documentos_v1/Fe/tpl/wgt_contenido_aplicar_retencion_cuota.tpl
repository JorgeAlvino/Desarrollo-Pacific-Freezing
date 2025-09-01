<form class="mdl-grid mdl-form-_ext" name="LC_frmAplicarRetencionCuota" id="LC_frmAplicarRetencionCuota" action="/documentos/wsg/procesos-listado-documento-cuota/aplicar-retencion-cuota" method="post">    
	<input type="hidden" name="LC_iptIdCuota" id="LC_iptIdCuota" value="{{ idCuota }}">
	<input type="hidden" name="LC_iptIdDocumento" id="LC_iptIdDocumento"  value="{{ rsDcnDocumento['dcu_id'] }}">
	<input type="hidden" name="LC_iptIdTipoDocumento" id="LC_iptIdTipoDocumento" value="{{ rsDcnDocumento['dcu_tdo_id'] }}">

	<div class="mdl-grid mdl-grid--no-margin_ext">
		<div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
			<div class="mdl-textfield mdl-textfield-_ext mdl-content__anchor-_ext">
				<label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="LC_iptTipoRegimen-1">
					<input type="radio" id="LC_iptTipoRegimen-1" class="mdl-radio__button" name="LC_iptTipoRegimen" value="1" {% if rsDcnDocumentoCuota['dcc_aplica_ret'] == 0 %}checked{% endif %}>
					<span class="mdl-radio__label">Ninguno</span>
				</label>
				<label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="LC_iptTipoRegimen-3">
					<input type="radio" id="LC_iptTipoRegimen-3" class="mdl-radio__button" name="LC_iptTipoRegimen" value="3" {% if rsDcnDocumentoCuota['dcc_aplica_ret'] == 1 %}checked{% endif %}>
					<span class="mdl-radio__label">Retención</span>
				</label>
				<label class="mdl-textfield__label mdl-textfield__label-static-_ext" for="LC_iptTipoRegimen">Tipo de régimen:</label>
				<span class="mdl-textfield__error">Seleccione una opción</span>          
			</div>
		</div>
	</div>

	<div class="mdl-grid mdl-grid--no-margin_ext" id="LC_contentRetencion" {% if rsDcnDocumentoRegimen['dcr_tipo_regimen'] != 3 %}style="display:none;"{% endif %}>
		<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
				<input class="mdl-textfield__input" name="LC_iptNumeroPagoRet" id="LC_iptNumeroPagoRet" type="text" value="{{ rsDcnDocumentoCuota['dcc_numero'] }}" readonly="readonly">
				<label class="mdl-textfield__label" for="LC_iptNumeroPagoRet">Nro. Pago</label>
				<span class="mdl-textfield__error">Ingrese el numero de pago</span>
			</div>
		</div>

		<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
				<input class="mdl-textfield__input" name="LC_iptImporteRet" id="LC_iptImporteRet" type="text" value="{{ rsDcnDocumentoCuota['dcc_monto_cuota'] }}" readonly="readonly">
				<label class="mdl-textfield__label" for="LC_iptImporteRet">Importe cuota</label>
				<span class="mdl-textfield__error">Ingrese el importe</span>
			</div>
		</div>

		<div class="mdl-cell mdl-cell--2-col">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
				<input class="mdl-textfield__input" name="LC_iptMontoPagoRet" id="LC_iptMontoPagoRet" type="text" value="{{ rsDcnDocumentoCuota['dcc_monto_cuota'] }}" readonly="readonly">
				<label class="mdl-textfield__label" for="LC_iptMontoPagoRet">Monto pago</label>
				<span class="mdl-textfield__error">Ingrese importe</span>
			</div>
		</div>
      
		<div class="mdl-cell mdl-cell--2-col">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
				<input class="mdl-textfield__input" name="LC_iptPorcentajeRet" id="LC_iptPorcentajeRet" type="text" value="{% if rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 3 %}{{ rsDcnDocumentoRegimen['drc_pct'] }}{% endif %}" {% if rsDcnDocumento['dcu_tdo_id'] != 13 %} readonly {% endif %}>
				<label class="mdl-textfield__label" for="LC_iptPorcentajeRet">% retención</label>
				<span class="mdl-textfield__error">Ingrese %</span>
			</div>
		</div>

		<div class="mdl-cell mdl-cell--2-col">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
				<input class="mdl-textfield__input" name="LC_iptMontoRet" id="LC_iptMontoRet" type="text" value="{% if rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 3 %}{{ rsDcnDocumentoRegimen['drc_monto_pct'] }}{% endif %}" readonly>
				<label class="mdl-textfield__label" for="LC_iptMontoRet">Retenido</label>
				<span class="mdl-textfield__error">Ingrese retenido</span>
			</div>
		</div>

		<div class="mdl-cell mdl-cell--2-col">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
				<input class="mdl-textfield__input" name="LC_iptImportePagoRet" id="LC_iptImportePagoRet" type="text" value="{% if rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 3 %}{{ rsDcnDocumentoRegimen['drc_importe_total'] }}{% endif %}" readonly>
				<label class="mdl-textfield__label" for="LC_iptImportePagoRet">Importe neto</label>
				<span class="mdl-textfield__error">Ingrese neto</span>
			</div>
		</div>

		{% if rsTipoMoneda['tim_id'] != constant("ID_TIPO_MONEDA_POR_DEFECTO") %}
		<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
				<select class="mdl-textfield__input" name="LC_iptTipoMonedaRet" id="LC_iptTipoMonedaRet">
				{% for tipoMoneda in rsTiposMonedas %}
					{% if tipoMoneda['tim_id'] != constant("ID_TIPO_MONEDA_POR_DEFECTO") %}
					<option value="{{ tipoMoneda['tim_id'] }}"{% if rsDcnDocumentoRigimen['dcr_tim_id_'] == tipoMoneda['tim_id'] %} selected="selected"{% endif %}>{{ tipoMoneda['tim_codigo'] }}</option>
					{% endif %}
				{% endfor %}
				</select>
				<label class="mdl-textfield__label" for="LC_iptTipoMonedaRet">Tipo Cambio</label>
				<span class="mdl-textfield__error">Seleccione un tipo</span>
			</div>
		</div>

		<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
				<input class="mdl-textfield__input" name="LC_iptValorCambioRet" id="LC_iptValorCambioRet" type="text" value="{{ valorTipoCambio }}" readonly="readonly">
				<label class="mdl-textfield__label" for="LC_iptValorCambioRet">Valor cambio</label>
				<span class="mdl-textfield__error">Ingrese el valor</span>
			</div>
		</div>

		<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
				<input class="mdl-textfield__input" name="LC_iptMontoPagoCambioRet" id="LC_iptMontoPagoCambioRet" type="text" value="{% if rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 3 %}{{ rsDcnDocumentoRegimen['drc_monto_pago_cambio'] }}{% endif %}">
				<label class="mdl-textfield__label" for="LC_iptMontoPagoCambioRet">Monto pago</label>
				<span class="mdl-textfield__error">Ingrese el importe</span>
			</div>
		</div>

		<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
				<input class="mdl-textfield__input" name="LC_iptMontoCambioRet" id="LC_iptMontoCambioRet" type="text" value="{% if rsDcnDocumentoRegimen['dcr_tipo_regimen'] ==3 %}{{ rsDcnDocumentoRegimen['drc_monto_pct_cambio'] }}{% endif %}">
				<label class="mdl-textfield__label" for="LC_iptMontoCambioRet">Retenido</label>
				<span class="mdl-textfield__error">Ingrese el importe</span>
			</div>
		</div>

		<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
				<input class="mdl-textfield__input" name="LC_iptImportePagoCambioRet" id="LC_iptImportePagoCambioRet" type="text" value="{% if rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 3 %}{{ rsDcnDocumentoRegimen['drc_importe_total_cambio'] }}{% endif %}">
				<label class="mdl-textfield__label" for="LC_iptImportePagoCambioRet">Importe pago</label>
				<span class="mdl-textfield__error">Ingrese el importe</span>
			</div>
		</div>
		{% endif %}
	</div>

</form>

<script type="text/javascript" charset="utf-8">
	$('input[name="LC_iptTipoRegimen"]').click(function(e){
		if ($(this).is(':checked'))
		{
			if($(this).val() == 1)  // SI  es ninguno
			{
				$('#LC_contentRetencion').fadeOut();
				$('#LC_contentPercepcion').fadeOut();
			}
			else if($(this).val() == 3)  // SI  es Retencción
			{
				var _LC_iptIdTipoDocumento = $('#LC_iptIdTipoDocumento').val();
   
				if(_LC_iptIdTipoDocumento == 1 || _LC_iptIdTipoDocumento == 2) // FACTURA ELECTRÓNICA O MANUAL
				{
					calcularRetencion();
				}
				else if(_LC_iptIdTipoDocumento == 13) // FACTURA NO DOMICILIADA
				{
					$('#LC_iptPorcentajeRet').change(function(){
						calcularRetencion();
				    });
				}

				$('#LC_contentPercepcion').fadeOut();
				$('#LC_contentRetencion').fadeIn();
			}
		}
	});

	function calcularRetencion()
	{
		var _LC_iptIdCuota = $('#LC_iptIdCuota').val();
		var _LC_iptIdDocumento = $('#LC_iptIdDocumento').val();
		var _LC_iptImporteRet = $('#LC_iptImporteRet').val();
		var _LC_iptMontoPagoRet = $('#LC_iptMontoPagoRet').val();
		var _LC_iptPorcentajeRet = $('#LC_iptPorcentajeRet').val();
		var _LC_iptValorCambioRet = $('#LC_iptValorCambioRet').val();

		if((_LC_iptImporteRet !== 'undefined' && _LC_iptImporteRet != '') && (_LC_iptMontoPagoRet !== 'undefined' && _LC_iptMontoPagoRet != ''))
		{
			$.ajax({
				method: 'POST',
				url: '/documentos/wsg/procesos-listado-documento-cuota/calcular-retencion-cuota',
				data:{
					LC_iptIdCuota: _LC_iptIdCuota,
					LC_iptIdDocumento: _LC_iptIdDocumento,
					LC_iptImporteRet: _LC_iptImporteRet,
					LC_iptMontoPagoRet: _LC_iptMontoPagoRet,
					LC_iptPorcentajeRet: _LC_iptPorcentajeRet,
					LC_iptValorCambioRet: _LC_iptValorCambioRet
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
					SetValMDL('#LC_iptPorcentajeRet', jsn.data.porcentaje_retenido);
					SetValMDL('#LC_iptMontoRet', jsn.data.monto_retenido);
					SetValMDL('#LC_iptImportePagoRet', jsn.data.importe_pago);
	
					if($('#DA_iptValorCambioRet').length > 0)
					{
						SetValMDL('#LC_iptMontoPagoCambioRet', jsn.data.monto_pago_cambio);
						SetValMDL('#LC_iptMontoCambioRet', jsn.data.monto_rentenido_cambio);
						SetValMDL('#LC_iptImportePagoCambioRet', jsn.data.importe_pago_cambio);
					}
				}
				else if(jsn.status == 3)
				{
					SetValMDL('#LC_iptMontoRet', jsn.data.monto_retenido);
					SetValMDL('#LC_iptImportePagoRet', jsn.data.importe_pago);
	
					if($('#LC_iptValorCambioRet').length > 0)
					{
						SetValMDL('#LC_iptMontoPagoCambioRet', jsn.data.monto_pago_cambio);
						SetValMDL('#LC_iptMontoCambioRet', jsn.data.monto_rentenido_cambio);
						SetValMDL('#LC_iptImportePagoCambioRet', jsn.data.importe_pago_cambio);
					}
				}
				else
				{
					SetValMDL('#LC_iptMontoRet', '');
					SetValMDL('#LC_iptImportePagoRet', '');

					if($('#LC_iptValorCambioRet').length > 0)
					{
						SetValMDL('#LC_iptMontoCambioRet', '');
						SetValMDL('#LC_iptMontoCambioDet', '');
					}
				}
			});
		}
	}

	function clearInputs()
	{
		RtrMDL('#LC_iptNroPagoRet');
		RtrMDL('#LC_iptMontoPagoRet');
		RtrMDL('#LC_iptPorcentajeRet');
		RtrMDL('#LC_iptMontoRet');
		RtrMDL('#LC_iptImportePagoRet');
		RtrMDL('#LC_iptMontoPagoCambioRet');
		RtrMDL('#LC_iptMontoCambioRet');
		RtrMDL('#LC_iptImportePagoCambioRet');
	}

	$(document).ready(function() 
	{
	});

</script>