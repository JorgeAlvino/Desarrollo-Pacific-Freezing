<form class="mdl-grid" name="OP_frmAgregarCuentaBancaria" id="OP_frmAgregarCuentaBancaria" action="/programacion/wsg/procesos-registro-orden-pago/agregar-cuenta-debito" method="POST">
	
	<div class="mdl-cell mdl-cell--8-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
    	<input type="hidden" name="OP_iptIdEmpresa" id="OP_iptIdEmpresa" value="<?= $idEmpresaEntornoTrabajo ?>" />
      <input class="mdl-textfield__input" name="OP_iptEmpresa" id="OP_iptEmpresa" type="text" value="<?= $rsEmpresaEntornoTrabajo ?>" disabled>
      <label class="mdl-textfield__label" for="OP_iptEmpresa">Empresa</label>
      <span class="mdl-textfield__error">Ingrese el número</span>
    </div>
  </div>

  <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <select class="mdl-textfield__input" name="OP_iptLocalidad" id="OP_iptLocalidad">
      	<option value="0">Seleccione...</option>
      <?php foreach ($rsLocalidad as $itemLocalidad) { ?>
        <option value="<?= $itemLocalidad['loc_id'] ?>"><?= $itemLocalidad['loc_nombre'] ?></option>
      <?php } ?>
      </select>
      <label class="mdl-textfield__label" for="OP_iptLocalidad">Localidad</label>
      <span class="mdl-textfield__error">Seleccione un tipo</span>
    </div>
  </div>

	<div class="mdl-cell mdl-cell--4-col mdl-cell--8-col-tablet mdl-cell--2-col-phone">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <select class="mdl-textfield__input" name="OP_iptEntidadFinanciera" id="OP_iptEntidadFinanciera">
      	<option value="0">Seleccione...</option>
      <?php foreach ($rsEntidadFinanciera as $itemEntidadFinaciera) { ?>
        <option value="<?= $itemEntidadFinaciera['efi_id'] ?>"><?= $itemEntidadFinaciera['efi_nombre_comercial'] ?></option>
      <?php } ?>
      </select>
      <label class="mdl-textfield__label" for="OP_iptEntidadFinanciera">Entidad financiera</label>
      <span class="mdl-textfield__error">Seleccione una entidad</span>
    </div>
  </div>

  <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <select class="mdl-textfield__input" name="OP_iptTipoCuenta" id="OP_iptTipoCuenta">
      	<option value="0">Seleccione...</option>
      <?php foreach ($rsTipoCuenta as $itemTipoCuenta) { ?>
        <option value="<?= $itemTipoCuenta['tcu_id'] ?>"><?= $itemTipoCuenta['tcu_nombre'] ?></option>
      <?php } ?>
      </select>
      <label class="mdl-textfield__label" for="OP_iptTipoCuenta">Tipo de cuenta</label>
      <span class="mdl-textfield__error">Seleccione un tipo</span>
    </div>
  </div>

  <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <select class="mdl-textfield__input" name="OP_iptTipoMoneda" id="OP_iptTipoMoneda">
      	<option value="0">Seleccione...</option>
      <?php foreach ($rsFctTipoMoneda as $itemTipoMoneda) { ?>
        <option value="<?= $itemTipoMoneda['tim_id'] ?>"><?= $itemTipoMoneda['tim_descripcion'] ?></option>
      <?php } ?>
      </select>
      <label class="mdl-textfield__label" for="OP_iptTipoMoneda">Tipo de moneda</label>
      <span class="mdl-textfield__error">Seleccione un tipo</span>
    </div>
  </div>

  <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <input class="mdl-textfield__input" name="OP_iptNumeroCuenta" id="OP_iptNumeroCuenta" type="text" value="" disabled>
      <label class="mdl-textfield__label" for="OP_iptNumeroCuenta">N° Cuenta / Restante: <span id="restante">?</span></label>
      <span class="mdl-textfield__error">Ingrese el número</span>
    </div>
  </div>

  <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <input class="mdl-textfield__input" name="OP_iptCodigoCuentaInterbancaria" id="OP_iptCodigoCuentaInterbancaria" type="text" value="">
      <label class="mdl-textfield__label" for="OP_iptCodigoCuentaInterbancaria">Cta. Interbancaria / Restante: <span id="restante2">20</span></label>
      <span class="mdl-textfield__error">Ingrese el código</span>
    </div>
  </div>

  <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">            
      <textarea class="mdl-textfield__input" type="text" rows= "2"  name="OP_iptObservacion" id="OP_iptObservacion" ></textarea>
      <label class="mdl-textfield__label" for="OP_iptObservacion">Observaciones</label>
      <span class="mdl-textfield__error">Ingrese la observación</span>
    </div>
  </div>

</form>

<script type="text/javascript">
	
	$(document).ready(function()
	{
		$('#OP_iptEntidadFinanciera').change(function(){

  		var _idEntidadFinanciera = $(this).val();

  		if(_idEntidadFinanciera == 2) // Si es BCP
  		{
  			RtrMDL('#OP_iptNumeroCuenta');
  			SetDsblMDL('#OP_iptNumeroCuenta', false);
  			$("#restante").html('?');

  			$('#OP_iptTipoCuenta').change(function(){

  				var _idTipoCuenta = $(this).val();

  				ClsDsblMDL('#OP_iptNumeroCuenta', false);

  				if(_idTipoCuenta == 1 || _idTipoCuenta == 3) // Tipo de cuenta corriente o maestra
  				{
  					$("#restante").html(13);
  					$("#OP_iptNumeroCuenta").attr('maxlength','13');
  				}
  				else if(_idTipoCuenta == 2) // Tipo de cuenta de ahorros
  				{
  					$("#restante").html(14);
  					$("#OP_iptNumeroCuenta").attr('maxlength','14');
  				}
  				else
  				{
  					$("#restante").html(15);
  				}
  			});
  		}
  		else if(_idEntidadFinanciera == 5) // Si es BBVA Continental
  		{
  			RtrMDL('#OP_iptNumeroCuenta');
  			ClsDsblMDL('#OP_iptNumeroCuenta', false);
  			$("#restante").html(20);
  			$("#OP_iptNumeroCuenta").attr('maxlength','20');
  		}
  		else if(_idEntidadFinanciera == 7) // Si es Interbank
  		{
  			RtrMDL('#OP_iptNumeroCuenta');
  			ClsDsblMDL('#OP_iptNumeroCuenta', false);
  			$("#restante").html(13);
  			$("#OP_iptNumeroCuenta").attr('maxlength','13');
  		}
  		else if(_idEntidadFinanciera == 9) // Si es Scotiabank
  		{
  			RtrMDL('#OP_iptNumeroCuenta');
  			ClsDsblMDL('#OP_iptNumeroCuenta', false);
  			$("#restante").html(10);
  			$("#OP_iptNumeroCuenta").attr('maxlength','10');
  		}
  	});

  	$("#OP_iptCodigoCuentaInterbancaria").attr('maxlength','20');		

		$(document).on('keyup', "[maxlength]", function (e) {
			campoNumeroCuenta = $("#OP_iptNumeroCuenta");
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
			campoCodigoInterbancario = $("#OP_iptCodigoCuentaInterbancaria");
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