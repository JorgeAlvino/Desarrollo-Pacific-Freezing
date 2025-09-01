<form class="mdl-grid" name="frm" id="DA_frmAgregarCuentaBancaria" action="/documentos/wsg/procesos-datos-adicionales-documento/agregar-cuenta" method="POST">

	<input type="hidden" name="DA_iptRucRemitente" id="DA_iptRucRemitente" value="<?= $ruc ?>" />
	<input type="hidden" name="DA_iptIdDocumento" id="DA_iptIdDocumento" value="<?= $idDocumento ?>" />

	<div class="mdl-cell mdl-cell--5-col mdl-cell--8-col-tablet mdl-cell--2-col-phone">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <select class="mdl-textfield__input" name="DA_iptEntidadFinanciera" id="DA_iptEntidadFinanciera">
      	<option value="0">Seleccione...</option>
      <?php foreach ($rsEntidadFinanciera as $itemEntidadFinaciera) { ?>
        <option value="<?= $itemEntidadFinaciera['efi_id'] ?>"><?= $itemEntidadFinaciera['efi_nombre_comercial'] ?></option>
      <?php } ?>
      </select>
      <label class="mdl-textfield__label" for="DA_iptEntidadFinanciera">Entidad financiera</label>
      <span class="mdl-textfield__error">Seleccione una entidad</span>
    </div>
  </div>

  <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <select class="mdl-textfield__input" name="DA_iptTipoCuenta" id="DA_iptTipoCuenta">
      	<option value="0">Seleccione...</option>
      <?php foreach ($rsTipoCuenta as $itemTipoCuenta) { ?>
        <option value="<?= $itemTipoCuenta['tcu_id'] ?>"><?= $itemTipoCuenta['tcu_nombre'] ?></option>
      <?php } ?>
      </select>
      <label class="mdl-textfield__label" for="DA_iptTipoCuenta">Tipo de cuenta</label>
      <span class="mdl-textfield__error">Seleccione un tipo</span>
    </div>
  </div>

  <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <select class="mdl-textfield__input" name="DA_iptTipoMonenda" id="DA_iptTipoMonenda">
      	<option value="0">Seleccione...</option>
      <?php foreach ($rsFctTipoMoneda as $itemTipoMoneda) { ?>
        <option value="<?= $itemTipoMoneda['tim_id'] ?>"><?= $itemTipoMoneda['tim_descripcion'] ?></option>
      <?php } ?>
      </select>
      <label class="mdl-textfield__label" for="DA_iptTipoMonenda">Tipo de moneda</label>
      <span class="mdl-textfield__error">Seleccione un tipo</span>
    </div>
  </div>

  <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--2-col-phone" id="DA_iptInfoNumeroCuenta">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <input class="mdl-textfield__input" name="DA_iptNroCuenta" id="DA_iptNroCuenta" type="text" value="">
      <label class="mdl-textfield__label" for="DA_iptNroCuenta">N° Cuenta / Restante: <span id="restante">?</span></label>
      <span class="mdl-textfield__error">Ingrese el número</span>
    </div>
  </div>

  <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--2-col-phone" id="DA_iptInfoCodCtaInterbancaria">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <input class="mdl-textfield__input" name="DA_iptCodCtaInterbancaria" id="DA_iptCodCtaInterbancaria" type="text" value="">
      <label class="mdl-textfield__label" for="DA_iptCodCtaInterbancaria">Cta. Interbancaria / Restante: <span id="restante2">20</span></label>
      <span class="mdl-textfield__error">Ingrese el código</span>
    </div>
  </div>

  <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <textarea class="mdl-textfield__input" type="text" rows= "2"  name="DA_iptObservacion" id="DA_iptObservacion" ></textarea>
      <label class="mdl-textfield__label" for="DA_iptObservacion">Observaciones</label>
      <span class="mdl-textfield__error">Ingrese la observación</span>
    </div>
  </div>

  <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--2-col-phone" style="display: none;" id="DA_iptInfoCuentaPorDefecto">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="DA_iptCuentaPorDefecto">
	      <input type="checkbox" id="DA_iptCuentaPorDefecto" name="DA_iptCuentaPorDefecto" class="mdl-checkbox__input" value="1">
	      <span class="mdl-checkbox__label" id="texto"></span>
	      <span class="mdl-textfield__error">Seleccione la opción</span>
    	</label>
    </div>
  </div>

</form>

<script type="text/javascript">

	$(document).ready(function()
	{
		var _cuentaDefectoSoles = '<?= $validarCuentaDefectoSoles ?>';
		var _cuentaDefectoDolares = '<?= $validarCuentaDefectoDolares ?>';

		$('#DA_iptTipoMonenda').change(function(){

  		var _idTipoMonenda = $(this).val();

  		if(_idTipoMonenda == 1 && _cuentaDefectoSoles == 0)
  		{
  			$("#texto").html('¿Desea asignar asignar la cuenta soles del proveedor por defecto?');
  			$('#DA_iptInfoCuentaPorDefecto').fadeIn();
  		}
  		else if(_idTipoMonenda == 2 && _cuentaDefectoDolares == 0)
  		{
  			$("#texto").html('¿Desea asignar asignar la cuenta dólares del proveedor por defecto?');
  			$('#DA_iptInfoCuentaPorDefecto').fadeIn();
  		}
  		else
  		{
  			$('#DA_iptInfoCuentaPorDefecto').fadeOut();
  		}
  	});

		$('#DA_iptEntidadFinanciera').change(function(){

  		var _idEntidadFinanciera = $(this).val();

  		if(_idEntidadFinanciera == 2) // Si es BCP
  		{
  			RtrMDL('#DA_iptNroCuenta');
  			SetDsblMDL('#DA_iptNroCuenta', false);
  			$("#restante").html('?');

  			$('#DA_iptTipoCuenta').change(function(){

  				var _idTipoCuenta = $(this).val();

  				ClsDsblMDL('#DA_iptNroCuenta', false);

  				if(_idTipoCuenta == 1 || _idTipoCuenta == 3) // Tipo de cuenta corriente o maestra
  				{
  					$('#DA_iptInfoNumeroCuenta').fadeIn();
    				$('#DA_iptInfoCodCtaInterbancaria').fadeIn();

  					$("#restante").html(13);
  					$("#DA_iptNroCuenta").attr('maxlength','13');
  				}
  				else if(_idTipoCuenta == 2) // Tipo de cuenta de ahorros
  				{
  					$('#DA_iptInfoNumeroCuenta').fadeIn();
    				$('#DA_iptInfoCodCtaInterbancaria').fadeIn();

  					$("#restante").html(14);
  					$("#DA_iptNroCuenta").attr('maxlength','14');
  				}
  				else // Tipo de cuenta recaudadora
  				{
  					$('#DA_iptInfoNumeroCuenta').fadeOut();
    				$('#DA_iptInfoCodCtaInterbancaria').fadeOut();
  				}
  			});
  		}
  		else if(_idEntidadFinanciera == 5) // Si es BBVA Continental
  		{
  			$('#DA_iptTipoCuenta').change(function(){

  				var _idTipoCuenta = $(this).val();

  				ClsDsblMDL('#DA_iptNroCuenta', false);

  				if(_idTipoCuenta == 1 || _idTipoCuenta == 2 || _idTipoCuenta == 3) // Tipo de cuenta corriente, ahorros o maestra
  				{
  					$('#DA_iptInfoNumeroCuenta').fadeIn();
    				$('#DA_iptInfoCodCtaInterbancaria').fadeIn();

  					RtrMDL('#DA_iptNroCuenta');
		  			ClsDsblMDL('#DA_iptNroCuenta', false);
		  			$("#restante").html(20);
		  			$("#DA_iptNroCuenta").attr('maxlength','20');
  				}
  				else // Tipo de cuenta recaudadora
  				{
  					$('#DA_iptInfoNumeroCuenta').fadeOut();
    				$('#DA_iptInfoCodCtaInterbancaria').fadeOut();
  				}
  			});
  		}
  		else if(_idEntidadFinanciera == 6) // Si es Citibank
  		{
  			$('#DA_iptTipoCuenta').change(function(){

  				var _idTipoCuenta = $(this).val();

  				ClsDsblMDL('#DA_iptNroCuenta', false);

  				if(_idTipoCuenta == 1 || _idTipoCuenta == 2 || _idTipoCuenta == 3) // Tipo de cuenta corriente, ahorros o maestra
  				{
  					$('#DA_iptInfoNumeroCuenta').fadeIn();
    				$('#DA_iptInfoCodCtaInterbancaria').fadeIn();

  					RtrMDL('#DA_iptNroCuenta');
		  			ClsDsblMDL('#DA_iptNroCuenta', false);
		  			$("#restante").html(10);
		  			$("#DA_iptNroCuenta").attr('maxlength','10');
  				}
  				else // Tipo de cuenta recaudadora
  				{
  					$('#DA_iptInfoNumeroCuenta').fadeOut();
    				$('#DA_iptInfoCodCtaInterbancaria').fadeOut();
  				}
  			});
  		}
  		else if(_idEntidadFinanciera == 7) // Si es Interbank
  		{
  			$('#DA_iptTipoCuenta').change(function(){

  				var _idTipoCuenta = $(this).val();

  				ClsDsblMDL('#DA_iptNroCuenta', false);

  				if(_idTipoCuenta == 1 || _idTipoCuenta == 2 || _idTipoCuenta == 3) // Tipo de cuenta corriente, ahorros o maestra
  				{
  					$('#DA_iptInfoNumeroCuenta').fadeIn();
    				$('#DA_iptInfoCodCtaInterbancaria').fadeIn();

  					RtrMDL('#DA_iptNroCuenta');
		  			ClsDsblMDL('#DA_iptNroCuenta', false);
		  			$("#restante").html(13);
		  			$("#DA_iptNroCuenta").attr('maxlength','13');
  				}
  				else // Tipo de cuenta recaudadora
  				{
  					$('#DA_iptInfoNumeroCuenta').fadeOut();
    				$('#DA_iptInfoCodCtaInterbancaria').fadeOut();
  				}
  			});
  		}
  		else if(_idEntidadFinanciera == 9) // Si es Scotiabank
  		{
  			$('#DA_iptTipoCuenta').change(function(){

  				var _idTipoCuenta = $(this).val();

  				ClsDsblMDL('#DA_iptNroCuenta', false);

  				if(_idTipoCuenta == 1 || _idTipoCuenta == 2 || _idTipoCuenta == 3) // Tipo de cuenta corriente, ahorros o maestra
  				{
  					$('#DA_iptInfoNumeroCuenta').fadeIn();
    				$('#DA_iptInfoCodCtaInterbancaria').fadeIn();

  					RtrMDL('#DA_iptNroCuenta');
		  			ClsDsblMDL('#DA_iptNroCuenta', false);
		  			$("#restante").html(10);
		  			$("#DA_iptNroCuenta").attr('maxlength','10');
  				}
  				else // Tipo de cuenta recaudadora
  				{
  					$('#DA_iptInfoNumeroCuenta').fadeOut();
    				$('#DA_iptInfoCodCtaInterbancaria').fadeOut();
  				}
  			});
  		}
  	});

  	$("#DA_iptCodCtaInterbancaria").attr('maxlength','20');

		$(document).on('keyup', "[maxlength]", function (e) {
			campoNumeroCuenta = $("#DA_iptNroCuenta");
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
			campoCodigoInterbancario = $("#DA_iptCodCtaInterbancaria");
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
