<form class="mdl-grid" name="frm" id="LC_frmAgregarCuentaBancaria"
	action="/programacion/wsg/procesos-listado-cuentas-bancarias/agregar-cuenta" method="POST">

	<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--2-col-phone" id="LC_iptInfoTieneRuc">
		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			<label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="LC_iptCuentaTieneRuc">
				<input type="checkbox" id="LC_iptCuentaTieneRuc" name="LC_iptCuentaTieneRuc" class="mdl-checkbox__input"
					value="1">
				<span class="mdl-checkbox__label">¿La cuenta que va a registrar tiene RUC?</span>
				<span class="mdl-textfield__error">Seleccione la opción</span>
			</label>
		</div>
	</div>

	<div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--2-col-phone" style="display: none;"
		id="LC_iptInfoRuc">
		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			<input class="mdl-textfield__input" name="LC_iptRuc" id="LC_iptRuc" type="number">
			<label class="mdl-textfield__label" for="LC_iptRuc">RUC titular cuenta</label>
			<span class="mdl-textfield__error">Ingrese el ruc</span>
		</div>
	</div>

	<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--2-col-phone" id="LC_iptInfoNombreCuenta">
		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			<input class="mdl-textfield__input" name="LC_iptNombreCuenta" id="LC_iptNombreCuenta" type="text">
			<label class="mdl-textfield__label" for="LC_iptNombreCuenta">Nombre de la cuenta</label>
			<span class="mdl-textfield__error">Ingrese el nombre</span>
		</div>
	</div>

	<div class="mdl-cell mdl-cell--4-col mdl-cell--8-col-tablet mdl-cell--2-col-phone">
		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			<select class="mdl-textfield__input" name="LC_iptEntidadFinanciera" id="LC_iptEntidadFinanciera">
				<option value="0">Seleccione...</option>
				{% for itemEntidadFinaciera in rsEntidadFinanciera %}
				<option value="{{ itemEntidadFinaciera['efi_id'] }}">{{ itemEntidadFinaciera['efi_nombre_comercial'] }}
				</option>
				{% endfor %}
			</select>
			<label class="mdl-textfield__label" for="LC_iptEntidadFinanciera">Entidad financiera</label>
			<span class="mdl-textfield__error">Seleccione una entidad</span>
		</div>
	</div>

	<div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			<select class="mdl-textfield__input" name="LC_iptTipoCuenta" id="LC_iptTipoCuenta">
				<option value="0">Seleccione...</option>
				{% for itemTipoCuenta in rsTipoCuenta %}
				<option value="{{ itemTipoCuenta['tcu_id'] }}">{{ itemTipoCuenta['tcu_nombre'] }}</option>
				{% endfor %}
			</select>
			<label class="mdl-textfield__label" for="LC_iptTipoCuenta">Tipo de cuenta</label>
			<span class="mdl-textfield__error">Seleccione un tipo</span>
		</div>
	</div>

	<div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			<select class="mdl-textfield__input" name="LC_iptTipoMonenda" id="LC_iptTipoMonenda">
				<option value="0">Seleccione...</option>
				{% for itemTipoMoneda in rsFctTipoMoneda %}
				<option value="{{ itemTipoMoneda['tim_id'] }}">{{ itemTipoMoneda['tim_descripcion'] }}</option>
				{% endfor %}
			</select>
			<label class="mdl-textfield__label" for="LC_iptTipoMonenda">Tipo de moneda</label>
			<span class="mdl-textfield__error">Seleccione un tipo</span>
		</div>
	</div>

	<div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--2-col-phone" id="LC_iptInfoNumeroCuenta">
		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			<input class="mdl-textfield__input" name="LC_iptNroCuenta" id="LC_iptNroCuenta" type="text" value="">
			<label class="mdl-textfield__label" for="LC_iptNroCuenta">N° Cuenta / Restante: <span
					id="restante">?</span></label>
			<span class="mdl-textfield__error">Ingrese el número</span>
		</div>
	</div>

	<div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--2-col-phone"
		id="LC_iptInfoCodCtaInterbancaria">
		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			<input class="mdl-textfield__input" name="LC_iptCodCtaInterbancaria" id="LC_iptCodCtaInterbancaria"
				type="text" value="">
			<label class="mdl-textfield__label" for="LC_iptCodCtaInterbancaria">Cta. Interbancaria / Restante: <span
					id="restante2">20</span></label>
			<span class="mdl-textfield__error">Ingrese el código</span>
		</div>
	</div>

	<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			<textarea class="mdl-textfield__input" type="text" rows="2" name="LC_iptObservacion"
				id="LC_iptObservacion"></textarea>
			<label class="mdl-textfield__label" for="LC_iptObservacion">Observaciones</label>
			<span class="mdl-textfield__error">Ingrese la observación</span>
		</div>
	</div>

	<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--2-col-phone" style="display: none;"
		id="LC_iptInfoCuentaPorDefecto">
		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			<label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="LC_iptCuentaPorDefecto">
				<input type="checkbox" id="LC_iptCuentaPorDefecto" name="LC_iptCuentaPorDefecto"
					class="mdl-checkbox__input" value="1">
				<span class="mdl-checkbox__label" id="texto"></span>
				<span class="mdl-textfield__error">Seleccione la opción</span>
			</label>
		</div>
	</div>
</form>

<script type="text/javascript">
	function clearInputs() {
		RtrMDL('#LC_iptRuc');
		RtrMDL('#LC_iptNombreCuenta');
		RtrMDL('#LC_iptEntidadFinanciera');
		RtrMDL('#LC_iptTipoCuenta');
		RtrMDL('#LC_iptTipoMonenda');
		RtrMDL('#LC_iptNroCuenta');
		RtrMDL('#LC_iptCodCtaInterbancaria');
		RtrMDL('#LC_iptObservacion');
		RtrMDL('#LC_iptCuentaPorDefecto');
		$('#LC_iptInfoCuentaPorDefecto').fadeOut();
	}

	function clearAllError() {
		ClsErrMDL('#LC_iptRuc', false);
		ClsErrMDL('#LC_iptNombreCuenta', false);
		ClsErrMDL('#LC_iptEntidadFinanciera', false);
		ClsErrMDL('#LC_iptTipoCuenta', false);
		ClsErrMDL('#LC_iptTipoMonenda', false);
		ClsErrMDL('#LC_iptNroCuenta', false);
		ClsErrMDL('#LC_iptCodCtaInterbancaria', false);
		ClsErrMDL('#LC_iptObservacion', false);
		ClsErrMDL('#LC_iptCuentaPorDefecto', false);
	}

	$(document).ready(function() {
		var _cuentaDefectoSoles = '{{ validarCuentaDefectoSoles }}';
		var _cuentaDefectoDolares = '{{ validarCuentaDefectoDolares }}';

		$('input[name="LC_iptCuentaTieneRuc"]').click(function(e) {
			if ($(this).is(':checked')) {
				if ($(this).val() == 1) // SI TIENE RUC
				{
					clearInputs();
					$('#LC_iptInfoTieneRuc').removeClass().addClass('mdl-cell mdl-cell--6-col');
					$("#LC_iptInfoRuc").fadeIn();
					$("#LC_iptInfoNombreCuenta").fadeOut();

					$('#LC_iptTipoMonenda').change(function() {
						var _idTipoMonenda = $(this).val();

						if (_idTipoMonenda == 1 && _cuentaDefectoSoles == 0) {
							$("#texto").html(
								'¿Desea asignar asignar la cuenta soles del proveedor por defecto?'
							);
							$('#LC_iptInfoCuentaPorDefecto').fadeIn();
						} else if (_idTipoMonenda == 2 && _cuentaDefectoDolares == 0) {
							$("#texto").html(
								'¿Desea asignar asignar la cuenta dólares del proveedor por defecto?'
							);
							$('#LC_iptInfoCuentaPorDefecto').fadeIn();
						} else {
							$('#LC_iptInfoCuentaPorDefecto').fadeOut();
						}
					});
				}
			} else {
				clearInputs();
				$("#LC_iptInfoRuc").fadeOut();
				$("#LC_iptInfoNombreCuenta").fadeIn();
				$('#LC_iptInfoTieneRuc').removeClass().addClass('mdl-cell mdl-cell--12-col');
			}
		});

		$('#LC_iptEntidadFinanciera').change(function() {
			var _idEntidadFinanciera = $(this).val();

			clearAllError();

			if (_idEntidadFinanciera == 2) { // Si es BCP
				RtrMDL('#LC_iptNroCuenta');
				ClsDsblMDL('#LC_iptTipoCuenta', false);
				$("#restante").html('?');

				$('#LC_iptTipoCuenta').change(function() {
					var _idTipoCuenta = $(this).val();

					if (_idTipoCuenta == 1 || _idTipoCuenta ==
						3) { // Tipo de cuenta corriente o maestra
						$('#LC_iptInfoNumeroCuenta').fadeIn();
						$('#LC_iptInfoCodCtaInterbancaria').fadeIn();

						$("#restante").html(13);
						$("#LC_iptNroCuenta").attr('maxlength', '13');
					} else if (_idTipoCuenta == 2) { // Tipo de cuenta de ahorros
						$('#LC_iptInfoNumeroCuenta').fadeIn();
						$('#LC_iptInfoCodCtaInterbancaria').fadeIn();

						$("#restante").html(14);
						$("#LC_iptNroCuenta").attr('maxlength', '14');
					} else { // Tipo de cuenta recaudadora
						$('#LC_iptInfoNumeroCuenta').fadeOut();
						$('#LC_iptInfoCodCtaInterbancaria').fadeOut();
					}
				});
			} else if (_idEntidadFinanciera == 5) // Si es BBVA Continental
			{
				ClsDsblMDL('#LC_iptTipoCuenta', false);

				$('#LC_iptTipoCuenta').change(function() {
					var _idTipoCuenta = $(this).val();

					if (_idTipoCuenta == 1 || _idTipoCuenta == 2 || _idTipoCuenta ==
						3) // Tipo de cuenta corriente, ahorros o maestra
					{
						$('#LC_iptInfoNumeroCuenta').fadeIn();
						$('#LC_iptInfoCodCtaInterbancaria').fadeIn();

						RtrMDL('#LC_iptNroCuenta');
						$("#restante").html(20);
						$("#LC_iptNroCuenta").attr('maxlength', '20');
					} else // Tipo de cuenta recaudadora
					{
						$('#LC_iptInfoNumeroCuenta').fadeOut();
						$('#LC_iptInfoCodCtaInterbancaria').fadeOut();
					}
				});
			} else if (_idEntidadFinanciera == 6) // Si es Citibank
			{
				ClsDsblMDL('#LC_iptTipoCuenta', false);

				$('#LC_iptTipoCuenta').change(function() {
					var _idTipoCuenta = $(this).val();

					if (_idTipoCuenta == 1 || _idTipoCuenta == 2 || _idTipoCuenta ==
						3) // Tipo de cuenta corriente, ahorros o maestra
					{
						$('#LC_iptInfoNumeroCuenta').fadeIn();
						$('#LC_iptInfoCodCtaInterbancaria').fadeIn();

						RtrMDL('#LC_iptNroCuenta');
						$("#restante").html(10);
						$("#LC_iptNroCuenta").attr('maxlength', '10');
					} else // Tipo de cuenta recaudadora
					{
						$('#LC_iptInfoNumeroCuenta').fadeOut();
						$('#LC_iptInfoCodCtaInterbancaria').fadeOut();
					}
				});
			} else if (_idEntidadFinanciera == 7) // Si es Interbank
			{
				ClsDsblMDL('#LC_iptTipoCuenta', false);

				$('#LC_iptTipoCuenta').change(function() {
					var _idTipoCuenta = $(this).val();

					if (_idTipoCuenta == 1 || _idTipoCuenta == 2 || _idTipoCuenta ==
						3) // Tipo de cuenta corriente, ahorros o maestra
					{
						$('#LC_iptInfoNumeroCuenta').fadeIn();
						$('#LC_iptInfoCodCtaInterbancaria').fadeIn();

						RtrMDL('#LC_iptNroCuenta');
						$("#restante").html(13);
						$("#LC_iptNroCuenta").attr('maxlength', '13');
					} else // Tipo de cuenta recaudadora
					{
						$('#LC_iptInfoNumeroCuenta').fadeOut();
						$('#LC_iptInfoCodCtaInterbancaria').fadeOut();
					}
				});
			} else if (_idEntidadFinanciera == 9) // Si es Scotiabank
			{
				ClsDsblMDL('#LC_iptTipoCuenta', false);

				$('#LC_iptTipoCuenta').change(function() {
					var _idTipoCuenta = $(this).val();

					if (_idTipoCuenta == 1 || _idTipoCuenta == 2 || _idTipoCuenta ==
						3) // Tipo de cuenta corriente, ahorros o maestra
					{
						$('#LC_iptInfoNumeroCuenta').fadeIn();
						$('#LC_iptInfoCodCtaInterbancaria').fadeIn();

						RtrMDL('#LC_iptNroCuenta');
						$("#restante").html(10);
						$("#LC_iptNroCuenta").attr('maxlength', '10');
					} else // Tipo de cuenta recaudadora
					{
						$('#LC_iptInfoNumeroCuenta').fadeOut();
						$('#LC_iptInfoCodCtaInterbancaria').fadeOut();
					}
				});
			}
		});

		$("#LC_iptCodCtaInterbancaria").attr('maxlength', '20');

		$(document).on('keyup', "[maxlength]", function(e) {
			campoNumeroCuenta = $("#LC_iptNroCuenta");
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

		$(document).on('keyup', "[maxlength]", function(e) {
			campoCodigoInterbancario = $("#LC_iptCodCtaInterbancaria");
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

		$('#LC_iptRuc').keypress(function(tecla) {
			if (tecla.charCode < 48 || tecla.charCode > 57) return false;
		});

		$('#LC_iptNroCuenta').keypress(function(tecla) {
			if (tecla.charCode < 48 || tecla.charCode > 57) return false;
		});

		$('#LC_iptCodCtaInterbancaria').keypress(function(tecla) {
			if (tecla.charCode < 48 || tecla.charCode > 57) return false;
		});
	});
</script>