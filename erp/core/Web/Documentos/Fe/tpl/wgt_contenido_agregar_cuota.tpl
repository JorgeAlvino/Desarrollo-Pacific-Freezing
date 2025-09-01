<form class="mdl-grid" name="AC_frmAgregarCuota" id="AC_frmAgregarCuota" action="/documentos/wsg/procesos-listado-documento-cuota/agregar-cuota" method="POST">
	
	<input type="hidden" name="AC_iptIdDocumento" value="{{ rsDcnDocumento['dcu_id'] }}">

	<div class="mdl-cell mdl-cell--6-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			<input class="mdl-textfield__input" name="AC_iptMontoAplicable" id="AC_iptMontoAplicable" type="text" value="{{ rsDcnDocumento['dcu_importe_aplicable'] }}" readonly>
			<label class="mdl-textfield__label" for="AC_iptMontoAplicable">Monto aplicable</label>
			<span class="mdl-textfield__error">Ingrese el saldo aplicable</span>
		</div>
	</div>

	<div class="mdl-cell mdl-cell--6-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			<input class="mdl-textfield__input" name="AC_iptNumeroCuota" id="AC_iptNumeroCuota" oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" type="number" maxlength = "2"  value="{{ numeroCuota }}" readonly>
			<label class="mdl-textfield__label" for="AC_iptNumeroCuota">Nro. Cuota</label>
			<span class="mdl-textfield__error">Ingrese el numero</span>
		</div>
	</div>

	<div class="mdl-cell mdl-cell--12-col">
		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
			<select class="mdl-textfield__input" name="RD_iptPeriodoSemana" id="RD_iptPeriodoSemana">
				<option value="0">Seleccione...</option>
				{% for itemPeriodoSemana in rsPeriodoSemanaIsoRestantes %}
				<option value="{{ itemPeriodoSemana['pdi_id'] }}" {% if rsDcnDocumento['dcu_pdi_id'] == itemPeriodoSemana['pdi_id'] %} selected="selected" {% endif %} {% if rsDcnDocumento['dcu_semana_vencimiento_format'] == itemPeriodoSemana['pdi_numero'] %} style="color: red;" title="Semana de programación según fecha de vencimiento" {% endif %}>Semana {{ itemPeriodoSemana['pdi_numero'] }} ({{ itemPeriodoSemana['pdi_fecha_inicio_format'] }} - {{ itemPeriodoSemana['pdi_fecha_fin_format'] }})</option>
				{% endfor %}
			</select>
			<label class="mdl-textfield__label" for="RD_iptPeriodoSemana">Semana de programación</label>
			<span class="mdl-textfield__error">Seleccione una semana</span>
		</div>
	</div>

	<div class="mdl-cell mdl-cell--12-col">
		<div class="mdl-textfield mdl-textfield-_ext mdl-content__anchor-_ext">
			<label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="AC_iptTipoFraccionamiento-1">
				<input type="radio" id="AC_iptTipoFraccionamiento-1" class="mdl-radio__button" name="AC_iptTipoFraccionamiento" value="1">
				<span class="mdl-radio__label">En porcentaje</span>
			</label>
			<label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="AC_iptTipoFraccionamiento-2">
				<input type="radio" id="AC_iptTipoFraccionamiento-2" class="mdl-radio__button" name="AC_iptTipoFraccionamiento" value="2">
				<span class="mdl-radio__label">En monto</span>
			</label>
			<label class="mdl-textfield__label mdl-textfield__label-static-_ext" for="AC_iptTipoFraccionamiento">Tipo fraccionamiento:</label>
			<span class="mdl-textfield__error">Seleccione una opción</span>          
		</div>
	</div>

	<div class="mdl-cell mdl-cell--6-col" style="display: none;" id="AC_infoPorcentaje">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			<input class="mdl-textfield__input" name="AC_iptPorcentaje" id="AC_iptPorcentaje" type="text" maxlength="2">
			<label class="mdl-textfield__label" for="AC_iptPorcentaje">Porcentaje</label>
			<span class="mdl-textfield__error">Ingrese el porcentaje</span>
		</div>
	</div>

	<div class="mdl-cell mdl-cell--6-col" style="display: none;" id="AC_infoMontoCuota">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			<input class="mdl-textfield__input" name="AC_iptMontoCuota" id="AC_iptMontoCuota" type="text" readonly>
			<label class="mdl-textfield__label" for="AC_iptMontoCuota">Monto cuota</label>
			<span class="mdl-textfield__error">Ingrese el monto cuota</span>
		</div>
	</div>
</form>

<script type="text/javascript">
	$(document).ready(function() {

		$('input[name="AC_iptTipoFraccionamiento"]').click(function(e){

			var _tipoFraccionamiento = $(this).val();

			if(_tipoFraccionamiento == 1) // PORCENTAJE
			{
				// Resetea campos
				RtrMDL('#AC_iptPorcentaje');
				RtrMDL('#AC_iptMontoCuota');
				// Muestra campos
				$('#AC_infoPorcentaje').fadeIn();
				$('#AC_infoMontoCuota').fadeIn();
				// Asigna propiedad readonly
				SetReadOnlyMDL('#AC_iptMontoCuota');
			}
			else // MONTO
			{
				// Resetea campos
				RtrMDL('#AC_iptPorcentaje');
				RtrMDL('#AC_iptMontoCuota');
				// Oculta campos
				$('#AC_infoPorcentaje').fadeOut();
				// Muestra campos
				$('#AC_infoMontoCuota').fadeIn();
				// Quita propiedad readonly
				RemoveReadOnlyMDL('#AC_iptMontoCuota');
			}
		});

		$('#AC_iptPorcentaje').change(function(){
			var _AC_iptPorcentaje = parseFloat($('#AC_iptPorcentaje').val());

			if(_AC_iptPorcentaje == 0)
			{
				alert("El porcentaje de la cuota no puede ser 0.");
				clearInputs();
			}
			else
			{
				calcularPorcentajeCuota();
			}
		});

		$('#AC_iptMontoCuota').change(function(){
			var _AC_iptMontoCuota = parseFloat($('#AC_iptMontoCuota').val());
			var _AC_iptMontoAplicable = parseFloat($('#AC_iptMontoAplicable').val());

			if(_AC_iptMontoCuota == 0)
			{
				alert("El monto de la cuota no puede ser 0.");
				clearInputs();
			}
			else
			{
				if(_AC_iptMontoCuota > _AC_iptMontoAplicable)
				{
					alert("El monto de la cuota debe ser menor al monto aplicable.");
					clearInputs();
				}
			}
		});

		function calcularPorcentajeCuota()
		{
			var _AC_iptMontoAplicable = $('#AC_iptMontoAplicable').val();
			var _AC_iptPorcentaje = $('#AC_iptPorcentaje').val();

			if((_AC_iptMontoAplicable !== 'undefined' && _AC_iptMontoAplicable != '') && (_AC_iptPorcentaje !== 'undefined' && _AC_iptPorcentaje != ''))
			{
				$.ajax({
					method: 'POST',
					url: '/documentos/wsg/procesos-listado-documento/calculos-porcentaje-cuota',
					data: {
						AC_iptMontoAplicable: _AC_iptMontoAplicable,
						AC_iptPorcentaje: _AC_iptPorcentaje
					}
				})
				.done(function(jsn){
					if(jsn.status == 2)
					{
						SetValMDL('#AC_iptMontoCuota', jsn.data.monto_cuota);
					}
					else
					{
						alert("Ocurrió un error.");
					}
				});
			}
		}

		function clearInputs()
		{
			RtrMDL('#AC_iptMontoCuota');
			RtrMDL('#AC_iptPorcentaje');
		}

		$('#AC_iptPorcentaje').keypress(function(tecla) {
			if(tecla.charCode < 48 || tecla.charCode > 57) return false;
		});

		$('#AC_iptMontoCuota').keypress(function(tecla) {
			if(tecla.charCode < 48 || tecla.charCode > 57) return false;
		});
	});
</script>