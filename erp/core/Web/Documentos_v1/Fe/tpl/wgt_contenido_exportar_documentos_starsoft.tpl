<div class="" style="">
    <div class="">
        <label for="LD_periodo">Periodo de inicio:</label>
        <input id="LD_periodo" value="/" title="monthpicker" />
    </div>
    <div class="">
        <label for="LD_periodo">Periodo de fin:</label>
        <input id="LD_periodo_fin" value="/" title="monthpicker" />
    </div>
    <div>
    	<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
			<select class="mdl-textfield__input" name="LD_tipo" id="LD_tipo">
				<option value="0">Seleccione...</option>
				<option value="1">Bienes</option>
				<option value="2">Servicios</option>
			</select>
			<label class="mdl-textfield__label" for="LD_tipo">Tipo de documento</label>
			<span class="mdl-textfield__error">Seleccione una opción</span>
		</div>
    </div>
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
			<select class="mdl-textfield__input" name="LD_estado" id="LD_estado">
				<option value="0">Todos</option>
				<option value="1">Registrado</option>
				<option value="2">Ingresado</option>
			</select>
			<label class="mdl-textfield__label" for="LD_tipo">Estado del documento</label>
			<span class="mdl-textfield__error">Seleccione una opción</span>
		</div>
		
		<div class="mdl-textfield">
			<span class="k-d-inline-block">Cuentas</span>
		</div>
        <input id="D_iptCuenta" name="D_iptCuenta" />
        <br>
        <br>

    <button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
        id="LD_btnDescargar">
        <i class="material-icons">file_download</i> Descargar
    </button>
</div>

<script>
    $(document).ready(function() {
        $("#LD_periodo").kendoDatePicker({
            // defines the start view
            start: "year",

            // defines when the calendar should return date
            depth: "year",

            // display month and year in the input
            format: "MM/yyyy",

            // specifies that DateInput is used for masking the input element
            dateInput: true
        });
        $("#LD_periodo_fin").kendoDatePicker({
            // defines the start view
            start: "year",

            // defines when the calendar should return date
            depth: "year",

            // display month and year in the input
            format: "MM/yyyy",

            // specifies that DateInput is used for masking the input element
            dateInput: true
        });

        $('#LD_btnDescargar').click(function(e) {
            e.preventDefault();
            
            _periodoInicio = $("#LD_periodo").val();
            _periodoFinal = $("#LD_periodo_fin").val();
            _tipoDocumento = $("#LD_tipo").val();
            _estadoDocumento = $("#LD_estado").val();
            _selectCuenta = $("#D_iptCuenta").val();

            $.fileDownload('/documentos/wsg/procesos-listado-documento/exportar-documentos-starsoft',{
                httpMethod: 'POST',
                data: {
                    periodoInicio: _periodoInicio,
                    periodoFinal: _periodoFinal,
                    tipoDocumento: _tipoDocumento,
                    estadoDocumento: _estadoDocumento,
                    selectCuenta: _selectCuenta
                }
            }).done(function(jsn) {
				console.log(jsn)
            });
        });
        
        
        	$("#D_iptCuenta").kendoDropDownList({
			
			
			template: '<ul class="demo-list-two mdl-list"><li class="mdl-list__item mdl-list__item--two-line"><span class="mdl-list__item-primary-content"><span class="material-icons-outlined"> </span><span>#= cnt_descripcion #</span><span class="mdl-list__item-sub-title">Cuenta: #= cnt_codigo #</span></span></li></ul>',
			filter: "contains",
			optionLabel: '-Todos-',
			dataTextField: "cnt_descripcion",
			dataValueField: "cnt_id",
			height: 520,
			dataSource: {
				transport: {
					read: {
						dataType: "json",
						url: "/documentos/wsg/procesos-datos-adicionales-documento/listado-cuentas",
					}
				}
			}
		});

		function convertValues(value) {
            var data = {};

            value = $.isArray(value) ? value : [value];

            for (var idx = 0; idx < value.length; idx++) {
                data["values[" + idx + "]"] = value[idx];
            }

            return data;
        }
        
        
    });
</script>
<style>
	.k-widget{
		width: 100%;
	}
</style>