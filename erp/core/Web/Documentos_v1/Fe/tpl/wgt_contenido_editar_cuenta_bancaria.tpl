<form class="mdl-grid" name="frm" id="DA_frmEditarCuentaBancaria" action="/documentos/wsg/procesos-datos-adicionales-documento/editar-cuenta-bancaria" method="POST">
	
	<input type="hidden" name="DA_iptIdRemitenteCuentaEdit" id="DA_iptIdRemitenteCuentaEdit" value="{{ rsDcnRemitenteCuenta['drc_id'] }}" />
	
	<div class="mdl-cell mdl-cell--4-col mdl-cell--8-col-tablet mdl-cell--2-col-phone">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <select class="mdl-textfield__input" name="DA_iptEntidadFinancieraEdit" id="DA_iptEntidadFinancieraEdit" disabled>
      	<option value="0">Seleccione...</option>
      {% for itemEntidadFinanciera in rsEntidadFinanciera %}
        <option value="{{ itemEntidadFinanciera['efi_id'] }}" {% if rsDcnRemitenteCuenta['drc_efi_id'] == itemEntidadFinanciera['efi_id'] %} selected="selected" {% endif %}>{{ itemEntidadFinanciera['efi_nombre_comercial'] }}</option>
      {% endfor %}
      </select>
      <label class="mdl-textfield__label" for="DA_iptEntidadFinancieraEdit">Entidad financiera</label>
      <span class="mdl-textfield__error">Seleccione una entidad</span>
    </div>
  </div>

  <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <select class="mdl-textfield__input" name="DA_iptTipoCuentaEdit" id="DA_iptTipoCuentaEdit" disabled>
      	<option value="0">Seleccione...</option>
      {% for itemTipoCuenta in rsTipoCuenta %}
        <option value="{{ itemTipoCuenta['tcu_id'] }}" {% if rsDcnRemitenteCuenta['drc_tcu_id'] == itemTipoCuenta['tcu_id'] %} selected="selected" {% endif %}>{{ itemTipoCuenta['tcu_nombre'] }}</option>
      {% endfor %}
      </select>
      <label class="mdl-textfield__label" for="DA_iptTipoCuentaEdit">Tipo de cuenta</label>
      <span class="mdl-textfield__error">Seleccione un tipo</span>
    </div>
  </div>

  <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <select class="mdl-textfield__input" name="DA_iptTipoMonendaEdit" id="DA_iptTipoMonendaEdit" disabled>
      	<option value="0">Seleccione...</option>
      {% for itemTipoMoneda in rsFctTipoMoneda %}
        <option value="{{ itemTipoMoneda['tim_id'] }}" {% if rsDcnRemitenteCuenta['drc_tim_id'] == itemTipoMoneda['tim_id'] %} selected="selected" {% endif %}>{{ itemTipoMoneda['tim_descripcion'] }}</option>
      {% endfor %}
      </select>
      <label class="mdl-textfield__label" for="DA_iptTipoMonendaEdit">Tipo de moneda</label>
      <span class="mdl-textfield__error">Seleccione un tipo</span>
    </div>
  </div>

  <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--2-col-phone" id="DA_iptInfoNumeroCuenta">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <input class="mdl-textfield__input" name="DA_iptNroCuentaEdit" id="DA_iptNroCuentaEdit" type="text" value="{{ rsDcnRemitenteCuenta['drc_numero_cuenta'] }}">
      <label class="mdl-textfield__label" for="DA_iptNroCuentaEdit">N° Cuenta / Restante: <span id="restante">?</span></label>
      <span class="mdl-textfield__error">Ingrese el número</span>
    </div>
  </div>

  <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--2-col-phone" id="DA_iptInfoCodCtaInterbancaria">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <input class="mdl-textfield__input" name="DA_iptCodCtaInterbancariaEdit" id="DA_iptCodCtaInterbancariaEdit" type="text" value="{{ rsDcnRemitenteCuenta['drc_codigo_cuenta_interbancaria'] }}">
      <label class="mdl-textfield__label" for="DA_iptCodCtaInterbancariaEdit">Cta. Interbancaria / Restante: <span id="restante2">20</span></label>
      <span class="mdl-textfield__error">Ingrese el código</span>
    </div>
  </div>

  <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">            
      <textarea class="mdl-textfield__input" type="text" rows= "2"  name="DA_iptObservacionEdit" id="DA_iptObservacionEdit">{{ rsDcnRemitenteCuenta['drc_observacion'] }}</textarea>
      <label class="mdl-textfield__label" for="DA_iptObservacionEdit">Observaciones</label>
      <span class="mdl-textfield__error">Ingrese la observación</span>
    </div>
  </div>

{% if rsDcnRemitenteCuenta['drc_tim_id'] == 1 %} {# SI LA CUENTA ES SOLES #}
  {% if validarCuentaDefectoSoles['cuentas'] == 1 %} {# SI EXISTEN CUENTAS POR DEFECTO EN SOLES #}
	  {% if rsDcnRemitenteCuenta['drc_id'] == validarCuentaDefectoSoles['drc_id'] %} {# SI ES LA CUENTA POR DEFECTO #}
	  <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--2-col-phone" id="DA_iptInfoCuentaPorDefecto">
	    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
	      <label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="DA_iptCuentaPorDefectoEdit">
		      <input type="checkbox" id="DA_iptCuentaPorDefectoEdit" name="DA_iptCuentaPorDefectoEdit" class="mdl-checkbox__input" value="1" {% if rsDcnRemitenteCuenta['drc_por_defecto'] == 1 %} checked {% endif %}>
		      <span class="mdl-checkbox__label" id="texto">¿Desea asignar asignar la cuenta soles por defecto?</span>
		      <span class="mdl-textfield__error">Seleccione la opción</span> 
	    	</label>
	    </div>
	  </div>
	  {% else %}
	  <p align="justify">Ya existe una cuenta en soles por defecto. Si desea asignar esta cuenta por defecto, deberá editar la cuenta por defecto a cuenta normal. </p>
	  {% endif %}
  {% else %}
  <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--2-col-phone" id="DA_iptInfoCuentaPorDefecto">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="DA_iptCuentaPorDefectoEdit">
	      <input type="checkbox" id="DA_iptCuentaPorDefectoEdit" name="DA_iptCuentaPorDefectoEdit" class="mdl-checkbox__input" value="1">
	      <span class="mdl-checkbox__label" id="texto">¿Desea asignar asignar la cuenta soles por defecto?</span>
	      <span class="mdl-textfield__error">Seleccione la opción</span> 
    	</label>
    </div>
  </div>
  {% endif %}
{% elseif rsDcnRemitenteCuenta['drc_tim_id'] == 2 %} {# SI LA CUENTA ES DOLARES #}
	{% if validarCuentaDefectoDolares['cuentas'] == 1 %} {# SI EXISTEN CUENTAS POR DEFECTO EN DÓLARES #}
		{% if rsDcnRemitenteCuenta['drc_id'] == validarCuentaDefectoDolares['drc_id'] %} {# SI ES LA CUENTA POR DEFECTO #}
	  <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--2-col-phone" id="DA_iptInfoCuentaPorDefecto">
	    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
	      <label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="DA_iptCuentaPorDefectoEdit">
		      <input type="checkbox" id="DA_iptCuentaPorDefectoEdit" name="DA_iptCuentaPorDefectoEdit" class="mdl-checkbox__input" value="1" {% if rsDcnRemitenteCuenta['drc_por_defecto'] == 1 %} checked {% endif %}>
		      <span class="mdl-checkbox__label" id="texto">¿Desea asignar asignar la cuenta dólares por defecto?</span>
		      <span class="mdl-textfield__error">Seleccione la opción</span> 
	    	</label>
	    </div>
	  </div>
	  {% else %}
	  <p align="justify">Ya existe una cuenta en dólares por defecto. Si desea asignar esta cuenta por defecto, deberá editar la cuenta por defecto a cuenta normal. </p>
	  {% endif %}
  {% else %}
  <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--2-col-phone" id="DA_iptInfoCuentaPorDefecto">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="DA_iptCuentaPorDefectoEdit">
	      <input type="checkbox" id="DA_iptCuentaPorDefectoEdit" name="DA_iptCuentaPorDefectoEdit" class="mdl-checkbox__input" value="1">
	      <span class="mdl-checkbox__label" id="texto">¿Desea asignar asignar la cuenta dólares por defecto?</span>
	      <span class="mdl-textfield__error">Seleccione la opción</span> 
    	</label>
    </div>
  </div>
  {% endif %}
{% endif %}
</form>

<script type="text/javascript">
	
	$(document).ready(function()
	{
		var _cuentaDefectoSoles = '{{ validarCuentaDefectoSoles["cuentas"] }}';
		var _cuentaDefectoDolares = '{{ validarCuentaDefectoDolares["cuentas"] }}';
		var _idEntidadFinanciera = '{{ rsDcnRemitenteCuenta["drc_efi_id"] }}';
		var _idTipoCuenta = '{{ rsDcnRemitenteCuenta["drc_tcu_id"] }}';

		if(_idEntidadFinanciera == 2) // Si es BCP
  	{
  		if(_idTipoCuenta == 1 || _idTipoCuenta == 3) // Tipo de cuenta corriente o maestra
 			{
 				$("#restante").html(13);
 				$("#DA_iptNroCuentaEdit").attr('maxlength','13');
 			}
 			else if(_idTipoCuenta == 2) // Tipo de cuenta de ahorros
 			{
 				$("#restante").html(14);
 				$("#DA_iptNroCuenta").attr('maxlength','14');
 			}
 			else // Tipo de cuenta recaudadora
 			{
 				console.log('Error');
 			}
 		}
 		else if(_idEntidadFinanciera == 5) // Si es BBVA Continental
 		{
 			if(_idTipoCuenta == 1 || _idTipoCuenta == 2 || _idTipoCuenta == 3) // Tipo de cuenta corriente, ahorros o maestra
 			{
 				$("#restante").html(20);
	  		$("#DA_iptNroCuentaEdit").attr('maxlength','20');
 			}
 			else // Tipo de cuenta recaudadora
 			{
 				console.log('Error');
 			}
 		}
 		else if(_idEntidadFinanciera == 7) // Si es Interbank
 		{
 			if(_idTipoCuenta == 1 || _idTipoCuenta == 2 || _idTipoCuenta == 3) // Tipo de cuenta corriente, ahorros o maestra
 			{
 				$("#restante").html(13);
	  		$("#DA_iptNroCuentaEdit").attr('maxlength','13');
 			}
 			else // Tipo de cuenta recaudadora
 			{
 				console.log('Error');
 			}
 		}
 		else if(_idEntidadFinanciera == 9) // Si es Scotiabank
 		{
 			if(_idTipoCuenta == 1 || _idTipoCuenta == 2 || _idTipoCuenta == 3) // Tipo de cuenta corriente, ahorros o maestra
 			{
 				$("#restante").html(10);
	  		$("#DA_iptNroCuentaEdit").attr('maxlength','10');
 			}
 			else // Tipo de cuenta recaudadora
 			{
 				console.log('Error');
 			}
 		}

  	$("#DA_iptCodCtaInterbancariaEdit").attr('maxlength','20');		

		$(document).on('keyup', "[maxlength]", function (e) {
			campoNumeroCuenta = $("#DA_iptNroCuentaEdit");
			maxlength = campoNumeroCuenta.attr('maxlength');
			maxlengthint = parseInt(maxlength);
			caracteresActuales = campoNumeroCuenta.val().length;
			caracteresRestantes = maxlengthint - caracteresActuales;

			$("#restante").html(caracteresRestantes);
			if (!!maxlength) {
				var texto = campoNumeroCuenta.val();	
				if (texto.length >= maxlength) {
					campoNumeroCuenta.val(texto.substring(0, maxlength));
					e.preventDefault();
				}
			}	
		});

		$(document).on('keyup', "[maxlength]", function (e) {
			campoCodigoInterbancario = $("#DA_iptCodCtaInterbancariaEdit");
			maxlength = campoCodigoInterbancario.attr('maxlength');
			maxlengthint = parseInt(maxlength);
			caracteresActuales = campoCodigoInterbancario.val().length;
			caracteresRestantes = maxlengthint - caracteresActuales;

			$("#restante2").html(caracteresRestantes);
			if (!!maxlength) {
				var texto = campoCodigoInterbancario.val();	
				if (texto.length >= maxlength) {
					campoCodigoInterbancario.val(texto.substring(0, maxlength));
					e.preventDefault();
				}
			}	
		});

	});

</script>