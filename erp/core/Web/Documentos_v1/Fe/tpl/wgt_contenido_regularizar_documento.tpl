<form class="mdl-grid" name="frm" id="MD_frmRegularizarDocumento"
	action="/documentos/wsg/procesos-modificar-documento/regularizar-documento" method="post">
	<input type="hidden" name="RD_iptIdDocumento" id="RD_iptIdDocumento" value="{{ idDocumento }}" />
	<input type="hidden" name="RD_iptIdFondoDetalle" id="RD_iptIdFondoDetalle"
		value="{{ rsDcnDocumento['dcu_fod_id'] }}" />

	<div
		class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
		<div class="mdl-grid">

			<div class="mdl-cell mdl-cell--2-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
					<select class="mdl-textfield__input" name="RD_iptClaseDocumento" id="RD_iptClaseDocumento" disabled>
						<option value="0">Seleccione...</option>
						{% for clase in rsDcnClaseDocumento %}
						<option value="{{ clase['cdo_id'] }}" {% if rsDcnDocumento['dcu_cdo_id'] == clase['cdo_id'] %}
							selected {% endif %}>{{ clase['cdo_nombre'] }}</option>
						{% endfor %}
					</select>
					<label class="mdl-textfield__label" for="RD_iptClaseDocumento">Clasificación</label>
					<span class="mdl-textfield__error">Seleccione clasificacion</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--2-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
					<select class="mdl-textfield__input" name="RD_iptTipoDocumento" id="RD_iptTipoDocumento">
						<option value="0">Seleccione...</option>
						{% for tipo in rsDcnTipoDocumento %}
						<option value="{{ tipo['tdo_id'] }}" {% if rsDcnDocumento['dcu_tdo_id'] == tipo['tdo_id'] %}
							selected {% endif %}>{{ tipo['tdo_nombre'] }}</option>
						{% endfor %}
					</select>
					<label class="mdl-textfield__label" for="RD_iptTipoDocumento">Tipo de documento</label>
					<span class="mdl-textfield__error">Seleccione un tipo</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--2-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label " style="padding: 0;">
					<input class="" name="RD_iptFechaRecepcion" id="RD_iptFechaRecepcion" type="text" disabled>
					<span class="mdl-textfield__error">Ingrese la fecha</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--2-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
					<select class="mdl-textfield__input" name="RD_iptEmpresa" id="RD_iptEmpresa" disabled>
						<option value="0">Seleccione...</option>
						{% for empresa in rsEmpresa %}
						<option value="{{ empresa['emp_id'] }}"
							{% if rsDcnDocumento['dcu_emp_id'] == empresa['emp_id'] %} selected {% endif %}>
							{{ empresa['emp_nombre'] }}</option>
						{% endfor %}
					</select>
					<label class="mdl-textfield__label" for="RD_iptEmpresa">Empresa</label>
					<span class="mdl-textfield__error">Seleccione una opción</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--2-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
					<select class="mdl-textfield__input" name="RD_iptEmpresaArea" id="RD_iptEmpresaArea" disabled>
						<option value="0">Seleccione...</option>
						{% for area in rsEmpresaArea %}
						<option value="{{ area['id'] }}" {% if rsDcnDocumento['dcu_ema_id'] == area['id'] %} selected
							{% endif %}>{{ area['nombre'] }}</option>
						{% endfor %}
					</select>
					<label class="mdl-textfield__label" for="RD_iptEmpresaArea">Área</label>
					<span class="mdl-textfield__error">Seleccione una opción</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--2-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
					<select class="mdl-textfield__input" name="RD_iptLocalidad" id="RD_iptLocalidad" disabled>
						<option value="0">Seleccione...</option>
						{% for localidad in rsLocalidad %}
						<option value="{{ localidad['loc_id'] }}"
							{% if rsDcnDocumento['dcu_loc_id'] == localidad['loc_id'] %} selected {% endif %}>
							{{ localidad['loc_nombre'] }}</option>
						{% endfor %}
					</select>
					<label class="mdl-textfield__label" for="RD_iptLocalidad">Localidad</label>
					<span class="mdl-textfield__error">Seleccione una opción</span>
				</div>
			</div>

		</div>
	</div>

	<div
		class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
		<div class="mdl-grid">

			<div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone" id="RD_InfoImportarXml" style="display: none;">
				
				<label for="RD_iptDocumentoXml" class="ui fluid primary icon button looping pulsating transition">
					<i class="file code icon"></i>
					Seleccione Xml
				</label>
				<input name="RD_iptDocumentoXml" id="RD_iptDocumentoXml" type="file" class="ui invisible error file input"/>
				<input type="hidden" name="RD_iptNombreDocumento" id="RD_iptNombreDocumento" value="" />
				<input type="hidden" name="RD_iptJsonDocumento" id="RD_iptJsonDocumento" value="" />
				
			</div>

			<div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone" id="RD_InfoImportarCdr" style="display: none;">
				
				<label for="RD_iptDocumentoCdr" class="ui fluid icon button">
					<i class="file icon"></i>
					Seleccione Cdr
				</label>
				<input name="RD_iptDocumentoCdr" id="RD_iptDocumentoCdr" type="file" />
				
			</div>

			<div class="mdl-cell mdl-cell--1-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-typography--text-left mdl-cell--middle"
				id="RD_InfoBtnBuscarRuc">
				<button type="submit" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored"
					id="RD_btnBuscarRuc" disabled><i class="material-icons">search</i></button>
			</div>

			<div class="mdl-cell mdl-cell--3-col" id="RD_InfoNumeroIdentidadRemitente">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
					<input class="mdl-textfield__input" name="RD_iptNumeroIdentidadRemitente"
						id="RD_iptNumeroIdentidadRemitente" type="text" value="{{ rsDcnDocumento['dcu_rte_numero'] }}"
						disabled>
					<label class="mdl-textfield__label" for="RD_iptNumeroIdentidadRemitente">DNI/RUC Remitente</label>
					<span class="mdl-textfield__error RD_iptNumeroIdentidadRemitente">Ingrese el número</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--8-col" id="RD_InfoNombreRemitente">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
					<input class="mdl-textfield__input" name="RD_iptNombreRemitente" id="RD_iptNombreRemitente"
						type="text" value="{{ rsDcnDocumento['dcu_rte_nombre'] }}" disabled>
					<label class="mdl-textfield__label" for="RD_iptNombreRemitente">Persona/Empresa</label>
					<span class="mdl-textfield__error">Ingrese razón social del remitente</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--8-col" id="RD_InfoDireccionRemitente">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
					<input class="mdl-textfield__input" name="RD_iptDireccionRemitente" id="RD_iptDireccionRemitente"
						type="text" value="{{ rsDcnDocumento['dcu_rte_direccion'] }}" disabled>
					<label class="mdl-textfield__label" for="RD_iptDireccionRemitente">Dirección Persona/Empresa</label>
					<span class="mdl-textfield__error">Ingrese dirección del remitente</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--2-col" id="RD_InfoEstadoRemitente">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
					<input class="mdl-textfield__input" name="RD_iptEstadoRemitente" id="RD_iptEstadoRemitente"
						type="text" value="{{ rsDcnDocumento['dcu_rte_estado'] }}" disabled>
					<label class="mdl-textfield__label" for="RD_iptEstadoRemitente">Estado</label>
					<span class="mdl-textfield__error">Ingrese estado del remitente</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--2-col" id="RD_InfoCondicionRemitente">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
					<input class="mdl-textfield__input" name="RD_iptCondicionRemitente" id="RD_iptCondicionRemitente"
						type="text" value="{{ rsDcnDocumento['dcu_rte_condicion'] }}" disabled>
					<label class="mdl-textfield__label" for="RD_iptCondicionRemitente">Condición</label>
					<span class="mdl-textfield__error">Ingrese condición del remitente</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--3-col" id="RD_InfoSerieDocumento" style="display: none;">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
					<input class="mdl-textfield__input" name="RD_iptSerieDocumento" id="RD_iptSerieDocumento"
						type="text">
					<label class="mdl-textfield__label" for="RD_iptSerieDocumento">Serie</label>
					<span class="mdl-textfield__error">Ingrese la serie</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--3-col" id="RD_InfoNumeroDocumento" style="display: none;">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
					<input class="mdl-textfield__input" name="RD_iptNumeroDocumento" id="RD_iptNumeroDocumento"
						type="text">
					<label class="mdl-textfield__label" for="RD_iptNumeroDocumento">Número</label>
					<span class="mdl-textfield__error">Ingrese el número</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--3-col" id="RD_InfoFechaEmision" style="display: none;">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label" style="padding: 0;">
					<input class="" name="RD_iptFechaEmision" id="RD_iptFechaEmision" type="text">
					<span class="mdl-textfield__error">Ingrese la fecha</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--3-col" id="RD_InfoFechaVencimiento" style="display: none;">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label" style="padding: 0;">
					<input class="" name="RD_iptFechaVencimiento" id="RD_iptFechaVencimiento" type="text">
					<span class="mdl-textfield__error">Ingrese la fecha</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--3-col" id="RD_InfoTipoMoneda">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
					<select class="mdl-textfield__input" name="RD_iptTipoMoneda" id="RD_iptTipoMoneda" disabled>
						<option value="0">Seleccione...</option>
						{% for moneda in rsFctTipoMoneda %}
						<option value="{{ moneda['tim_id'] }}" {% if rsDcnDocumento['dcu_tim_id'] == moneda['tim_id'] %}
							selected {% endif %}>{{ moneda['tim_descripcion'] }}</option>
						{% endfor %}
					</select>
					<label class="mdl-textfield__label" for="RD_iptTipoMoneda">Moneda</label>
					<span class="mdl-textfield__error">Seleccione una opción</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--3-col" id="RD_InfoImporte">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
					<input class="mdl-textfield__input" name="RD_iptImporte" id="RD_iptImporte" type="text"
						value="{{ rsDcnDocumento['dcu_importe']}}" disabled>
					<label class="mdl-textfield__label" for="RD_iptImporte">Importe</label>
					<span class="mdl-textfield__error">Ingrese el monto</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--3-col" id="RD_InfoTipoPago">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
					<select class="mdl-textfield__input" name="RD_iptTipoPago" id="RD_iptTipoPago" disabled>
						<option value="0">Seleccione...</option>
						{% for tipopago in rsDcnTipoPago %}
						<option value="{{ tipopago['dtp_id'] }}"
							{% if rsDcnDocumento['dcu_dtp_id'] == tipopago['dtp_id'] %} selected {% endif %}>
							{{ tipopago['dtp_nombre'] }}</option>
						{% endfor %}
					</select>
					<label class="mdl-textfield__label" for="RD_iptTipoPago">Tipo pago</label>
					<span class="mdl-textfield__error">Seleccione una opción</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--3-col" id="RD_InfoFormaPago">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
					<select class="mdl-textfield__input" name="RD_iptFormaPago" id="RD_iptFormaPago" disabled>
						<option value="0">Seleccione...</option>
						{% for formapago in rsDcnFormaPago %}
						<option value="{{ formapago['dfp_id'] }}"
							{% if rsDcnDocumento['dcu_dfp_id'] == formapago['dfp_id'] %} selected {% endif %}>
							{{ formapago['dfp_nombre'] }}</option>
						{% endfor %}
					</select>
					<label class="mdl-textfield__label" for="RD_iptFormaPago">Forma pago</label>
					<span class="mdl-textfield__error">Seleccione una opción</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--1-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-typography--text-left mdl-cell--middle"
				id="RD_InfoBtnConsultarSunat" style="display: none;">
				<button type="submit" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored"
					id="RD_iptBtnConsultarSunat"
					title="Para consultar a Sunat se tienen que llenar los campos 'Tipo Documento', 'Serie', 'Numero', 'Fecha de Emisión', 'Importe' y 'RUC Remitente'. "><i
						class="material-icons">search</i></button>
			</div>

			<div class="mdl-cell mdl-cell--2-col" id="RD_InfoEstadoDocumento" style="display: none;">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
					<input type="hidden" name="RD_iptCodigoEstadoDocumento" id="RD_iptCodigoEstadoDocumento">
					<input class="mdl-textfield__input" name="RD_iptEstadoDocumento" id="RD_iptEstadoDocumento"
						type="text" readonly>
					<label class="mdl-textfield__label" for="RD_iptEstadoDocumento">Estado Sunat</label>
					<span class="mdl-textfield__error">Consulte a SUNAT / Se requiere CDR</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--9-col" id="RD_InfoEstadoCdr" style="display: none;">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
					<input type="hidden" name="RD_iptCodigoEstadoCdr" id="RD_iptCodigoEstadoCdr">
					<input class="mdl-textfield__input" name="RD_iptEstadoCdr" id="RD_iptEstadoCdr" type="text"
						title="Este campo se llena al cargar un archivo CDR" readonly>
					<label class="mdl-textfield__label" for="RD_iptEstadoCdr">Estado Cdr</label>
					<span class="mdl-textfield__error">Consulte Cdr</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--3-col" id="RD_InfoContiene">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
					<select class="mdl-textfield__input" name="RD_iptContiene" id="RD_iptContiene" disabled>
						<option value="0">Seleccione...</option>
						<option value="1" {% if rsDcnDocumento['dcu_contiene'] == 1 %} selected {% endif %}>Ninguno
						</option>
						<option value="2" {% if rsDcnDocumento['dcu_contiene'] == 2 %} selected {% endif %}>Letra
						</option>
						<option value="3" {% if rsDcnDocumento['dcu_contiene'] == 3 %} selected {% endif %}>Factura
							negociable</option>
					</select>
					<label class="mdl-textfield__label" for="RD_iptContiene">Letra / F. Negociable</label>
					<span class="mdl-textfield__error">Seleccione una opción</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--9-col" id="RD_InfoObservacion">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
					<textarea class="mdl-textfield__input" type="text" rows="1" name="RD_iptObservacion"
						id="RD_iptObservacion" disabled>{{ rsDcnDocumento['dcu_observacion'] }}</textarea>
					<label class="mdl-textfield__label" for="RD_iptObservacion">Observaciones</label>
					<span class="mdl-textfield__error">Ingrese la observación</span>
				</div>
			</div>

		</div>
	</div>

	<div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp"
		id="RD_InfoComplementos" style="display: none;">
		<div class="mdl-grid">

			<div class="mdl-cell mdl-cell--6-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
					<select class="mdl-textfield__input" name="RD_iptTipoArchivo" id="RD_iptTipoArchivo">
						<option value="0">Seleccione...</option>
						{% for tipoarchivo in rsDcnTipoArchivo %}
						<option value="{{ tipoarchivo['tia_id'] }}">{{ tipoarchivo['tia_nombre'] }}</option>
						{% endfor %}
					</select>
					<label class="mdl-textfield__label" for="RD_iptTipoArchivo">Tipo de archivo</label>
					<span class="mdl-textfield__error">Seleccione una opción</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--6-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
					<input class="mdl-textfield__input" name="RD_iptCodigoArchivo" id="RD_iptCodigoArchivo" type="text">
					<label class="mdl-textfield__label" for="RD_iptCodigoArchivo">Código / Número</label>
					<span class="mdl-textfield__error">Ingrese la información</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--12-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
					<textarea class="mdl-textfield__input" type="text" rows="1" name="RD_iptComentarioArchivo"
						id="RD_iptComentarioArchivo"></textarea>
					<label class="mdl-textfield__label" for="RD_iptComentarioArchivo">Comentario</label>
					<span class="mdl-textfield__error">Ingrese un comentario</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--8-col mdl-cell--4-col-tablet mdl-cell--4-col-phone" id="RD_infoiptArchivo">
				
				<label for="RD_iptArchivo" class="ui fluid teal icon button">
					<i class="file icon"></i>
					Seleccione Archivo
				</label>
				<input name="RD_iptArchivo" id="RD_iptArchivo" type="file" class="ui invisible error file input" />
				
				<input type="hidden" name="RD_iptArchivoTmp" id="RD_iptArchivoTmp" value="" />
				<input type="hidden" name="RD_iptArchivoNombreUpload" id="RD_iptArchivoNombreUpload" value="" />
				<input type="hidden" name="RD_iptArchivoExtUpload" id="RD_iptArchivoExtUpload"  value="" />
				
			</div>

			<div
				class="mdl-cell mdl-cell--4-col mdl-cell--2-col-tablet mdl-cell--1-col-phone mdl-typography--text-right mdl-cell--middle">
				<button class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--raised"
					id="RD_btnAgregarArchivo"><i class="material-icons">note_add</i>Agregar archivo</button>
			</div>
		</div>
	</div>

	<div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp"
		id="RD_InfoArchivos" style="display: none;">
		<div class="mdl-grid">

			<div class="mdl-cell mdl-cell--12-col">
				<table class="mdl-data-table mdl-js-data-table" width="100%" id="cntArchivosCargados">
					{{ listadoArchivosCargados }}
				</table>
			</div>
		</div>
	</div>

</form>

<script type="text/javascript" charset="utf-8">
	var _fechaRecepcionFormat = '{{ fechaRecepcionFormat }}';
	var _idDocumento = {{ idDocumento }};

	$('#RD_iptTipoDocumento').change(function() {

		SetValMDL('#RD_iptFechaRecepcion', _fechaRecepcionFormat, true);

		var _idTipoDocumento = $(this).val();

		if (_idTipoDocumento == 1) // Si es factura electrónica
		{
			clearFrm();
			clearAllErrorFrm()
			hideAllFrm();
			showFieldsFacturaElectronica();
			SetDsblMDL('#RD_iptDocumentoCdr', false);
		} else if (_idTipoDocumento == 2) // Si es factura manual
		{
			clearFrm();
			clearAllErrorFrm() // Limpia errores
			hideAllFrm(); //
			showFieldsFacturaManual();
		} else if (_idTipoDocumento == 3) // Si es factura por regularizar
		{
			clearFrm();
			clearAllErrorFrm()
			hideAllFrm();
			showFieldsFacturaPorRegularizar();
		} else {
			hideAllFrm();
		}
	});

	$('#RD_iptTipoPago').change(function() {

	var _idTipoPago = $(this).val();

	$('#RD_iptFormaPago').load('/documentos/wsg/procesos-registro-documento/lista-forma-pagos', {idTipoPago: _idTipoPago}, function(response, status, xhr){
	if (status == 'success') {
		SetValMDL('#RD_iptFormaPago', 0, false);
	}
	});
	});

	$('#RD_iptClaseDocumento').change(function() {

	var _idClaseDocumento = $(this).val();

	$('#RD_iptTipoDocumento').load('/documentos/wsg/procesos-registro-documento/lista-tipo-documentos', {idClaseDocumento: _idClaseDocumento}, function(response, status, xhr){

	if (status == 'success') {
		SetValMDL('#RD_iptTipoDocumento', 0, false);
	}
	});
	});

	$('#RD_iptFechaRecepcion').kendoDatePicker({
		culture: "es-PE",
		format: "dd/MM/yyyy",
		timeFormat: "HH:mm",
		label: {
			content: "Fecha Recepción",
			floating: true
        },
		change: function() {
			SetKdDtMDL('#RD_iptFechaRecepcion');
			ClsErrMDL('#RD_iptFechaRecepcion');
		},
		open: function(e) {
			ClsErrMDL('#RD_iptFechaRecepcion', true, true);
		}
	});

	var _RD_iptFechaRecepcion = $("#RD_iptFechaRecepcion").data("kendoDatePicker");

	$('#RD_iptFechaEmision').kendoDatePicker({
		culture: "es-PE",
		format: "dd/MM/yyyy",
		timeFormat: "HH:mm",
		label: {
			content: "F. Emisión",
            floating: true
		},
		change: function() {
			SetKdDtMDL('#RD_iptFechaEmision');
			ClsErrMDL('#RD_iptFechaEmision');
		},
		open: function(e) {
			ClsErrMDL('#RD_iptFechaEmision', true, true);
		}
	});

	var _RD_iptFechaEmision = $("#RD_iptFechaEmision").data("kendoDatePicker");

	$('#RD_iptFechaVencimiento').kendoDatePicker({
		culture: "es-PE",
		format: "dd/MM/yyyy",
		timeFormat: "HH:mm",
		//weekNumber: true,
		label: {
			content: "F. Vencimiento",
			floating: true
		},
		change: function() {
			SetKdDtMDL('#RD_iptFechaVencimiento');
			ClsErrMDL('#RD_iptFechaVencimiento');
		},
		open: function(e) {
			ClsErrMDL('#RD_iptFechaVencimiento', true, true);
		}
	});

	var _RD_iptFechaVencimiento = $("#RD_iptFechaVencimiento").data("kendoDatePicker");

	// Búsqueda ruc;
	$('#RD_btnBuscarRuc').click(function(e) {
		e.preventDefault();
		buscarRuc();
	});

	// Búsqueda sunat;
	$('#RD_iptBtnConsultarSunat').click(function(e) {
		e.preventDefault();
		consultarDocumentoSunat();
	});

	$('#RD_iptNumeroIdentidadRemitente').on('keydown', function(e) {
		if (e.which == 13) {
			buscarRuc();
		}
		if (e.which == 8 || e.which == 46) {
			resetInputsClientes();
		}
	});

	$('#RD_btnAgregarArchivo').click(function(e) {
	e.preventDefault();

	var _RD_iptTipoArchivo = $('#RD_iptTipoArchivo').val();
	var _RD_iptCodigoArchivo = $('#RD_iptCodigoArchivo').val();
	var _RD_iptComentarioArchivo = $('#RD_iptComentarioArchivo').val();
	var _RD_iptArchivoTmp = $("#RD_iptArchivoTmp").val();
	var _RD_iptArchivoNombreUpload = $("#RD_iptArchivoNombreUpload").val();
	var _RD_iptArchivoExtUpload = $("#RD_iptArchivoExtUpload").val();

	$.ajax({
		method: 'POST',
		url: '/documentos/wsg/procesos-modificar-documento/agregar-archivo',
		data: {
			idDocumento: _idDocumento, 
			RD_iptTipoArchivo: _RD_iptTipoArchivo, 
			RD_iptCodigoArchivo: _RD_iptCodigoArchivo, 
			RD_iptComentarioArchivo: _RD_iptComentarioArchivo,
			RD_iptArchivoTmp : _RD_iptArchivoTmp,
			RD_iptArchivoNombreUpload : _RD_iptArchivoNombreUpload,
			RD_iptArchivoExtUpload : _RD_iptArchivoExtUpload
		}
	}).done(function(jsn) {
			if (jsn.status == 1) {
				console.log(jsn.error);
				if (jsn.error.RD_iptTipoArchivo !== undefined && jsn.error.RD_iptTipoArchivo != '') {
					SetErrMDL('#RD_iptTipoArchivo', false);
				}
				if (jsn.error.RD_iptCodigoArchivo !== undefined && jsn.error.RD_iptCodigoArchivo != '') {
					SetErrMDL('#RD_iptCodigoArchivo', false);
				}
				if (jsn.error.error_falta_archivo !== undefined && jsn.error.error_falta_archivo != '') {
					alert(jsn.error.error_falta_archivo);
				}
			} else if (jsn.status == 2) {
				//$(".k-upload-files > li").remove();
				
				var _file_input = $("#RD_iptArchivo").data("kendoUpload");
		
    			_file_input.clearAllFiles();

				$('#cntArchivosCargados').load('/documentos/wsg/procesos-modificar-documento/cargar-lista-archivos', {idDocumento: _idDocumento}, function(response, status, xhr){
				if (status == 'success') {
					UpdateMDL();
				}
			});

		ClsErrMDL('#RD_iptTipoArchivo'); RtrMDL('#RD_iptTipoArchivo'); ClsErrMDL(
			'#RD_iptCodigoArchivo'); SetValMDL('#RD_iptCodigoArchivo', ''); ClsErrMDL(
			'#RD_iptComentarioArchivo'); SetValMDL('#RD_iptComentarioArchivo', '');
	}
	});
	});

	$("#RD_iptArchivo").kendoUpload({
		async: {
			saveUrl: "/documentos/wsg/procesos-registro-documento/cargar-archivo/",
			removeUrl: "/documentos/wsg/procesos-registro-documento/remover-archivo/",
			autoUpload: true
		},
		multiple: false,
		showFileList: true,
		remove: onRemove,
		localization: {
			select: "Seleccione archivo"
		},
		dropZone:"#RD_infoiptArchivo",
		select: function(e) {
			$.each(e.files, function(index, value) {

				if (value.extension != '.pdf' && value.extension != '.PDF' && value.extension !=
					'.png' && value.extension != '.PNG' &&
					value.extension != '.jpg' && value.extension != '.JPG' && value.extension !=
					'.txt' && value.extension != '.TXT') {
					MainDialog({
						tipo: 'alert',
						titulo: 'Advertencia!',
						contenido: 'Solo se pueden adjuntar archivos con extensión .pdf, .png, .jpg o .txt',
						idDialog: '#BP_DialogAlert',
						botones: {
							aceptar: {
								idAceptar: '#BP_btnDialogAceptar',
								click: function() {
									console.log('hizo click en aceptar');
								}
							}
						}
					});
					e.preventDefault();
					return false;
				}
			});
		},
		success: function(e) {
			//$('#cntArchivosCargados').load('/documentos/wsg/procesos-registro-documento/cargar-lista-archivos');
			
			if(e.XMLHttpRequest['response'] != ''){
				
					jsnFileName = JSON.parse(e.XMLHttpRequest['responseText']);
					
					$("#RD_iptArchivoTmp").val(jsnFileName['file']);
					$("#RD_iptArchivoNombreUpload").val(jsnFileName['nombre']);
					$("#RD_iptArchivoExtUpload").val(jsnFileName['extencion']);
				
				}
		}
	});
	
	$(".k-dropzone").hide();
	
	function onRemove(e) {
        
        	var files = e.files;
        	
			$("#RD_iptArchivoTmp").val('');
			$("#RD_iptArchivoNombreUpload").val('');
			$("#RD_iptArchivoExtUpload").val('');
	    }

	$(document).on('click', '.MD_btnBorrarArchivo', function(e) {
		e.preventDefault();

		var _idArchivo = $(this).data('idarchivo');

		MainDialog({
			tipo: 'confirm',
			titulo: '¡Confirmar!',
			contenido: 'Esta por eliminar el archivo: .¿Desea procesar la acción?',
			idDialog: '#BP_DialogConfirm',
			botones: {
				aceptar: {
					idAceptar: '#BP_btnDialogConfirmar',
					click: function() {
						$.ajax({
							method: 'POST',
							url: '/documentos/wsg/procesos-modificar-documento/borrar-archivo',
							data: {idArchivo: _idArchivo}
						}).done(function(jsn) {
							$('#cntArchivosCargados').load('/documentos/wsg/procesos-modificar-documento/cargar-lista-archivos', {idDocumento: _idDocumento});
						});
					}
				},
				cancelar: {
					idCancelar: '#BP_btnDialogCancelar'
				}
			}
		});
	});

	$("#RD_iptDocumentoCdr").kendoUpload({
		async: {
			saveUrl: "/documentos/wsg/procesos-registro-documento/cargar-documento-cdr/",
			removeUrl: "/documentos/wsg/procesos-registro-documento/remover-documento-cdr/",
			autoUpload: true
		},
		multiple: false,
		showFileList: true,
		localization: {
			select: "Seleccione CDR"
		},
		dropZone: "#RD_InfoImportarCdr",
		select: function(e) {
			$.each(e.files, function(index, value) {

				var _extension = value.extension;

				if (_extension.toLowerCase() != '.xml') {
					MainDialog({
						tipo: 'alert',
						titulo: 'Advertencia!',
						contenido: 'Solo se pueden adjuntar archivos con extensión .xml',
						idDialog: '#BP_DialogAlert',
						botones: {
							aceptar: {
								idAceptar: '#BP_btnDialogAceptar',
								click: function() {
									console.log('hizo click en aceptar');
								}
							}
						}
					});
					e.preventDefault();
					return false;
				}
			});
		},
		success: function(e) {

			if (e.operation == 'upload') {
				$.ajax({
					method: 'POST',
					url: '/documentos/wsg/procesos-registro-documento/procesar-documento-cdr'
				}).done(function(response) {

					if (response.status == 2) {
						clearAllErrorFrm();

						if (response.code == 0) {
							SetValMDL('#RD_iptCodigoEstadoCdr', response.code);
							SetValMDL('#RD_iptEstadoCdr', response.description);
							$('#RD_iptEstadoCdr').css({'color':'#2EA40C', 'font-weight':'bold'});
						} else {
							SetValMDL('#RD_iptCodigoEstadoCdr', response.code);
							SetValMDL('#RD_iptEstadoCdr', response.description);
							$('#RD_iptEstadoCdr').css({'color':'red', 'font-weight':'bold'});
						}
					} else if (response.status == 1) {
						var _errorText = response.error;

						MainDialog({
							tipo: 'alert',
							titulo: 'Advertencia!',
							contenido: _errorText,
							idDialog: '#BP_DialogAlert',
							botones: {
								aceptar: {
									idAceptar: '#BP_btnDialogAceptar',
									click: function() {
										console.log('hizo click en aceptar');
									}
								}
							}
						});
					}
				});
			} else if (e.operation == 'remove') {
				RtrMDL('#RD_iptEstadoCdr');
			}
		}
	});
	
	$(".k-dropzone").hide();

	$("#RD_iptDocumentoXml").kendoUpload({

		async: {
			datos: {idDocumento: 10},
			saveUrl: "/documentos/wsg/procesos-registro-documento/cargar-documento-xml/",
			removeUrl: "/documentos/wsg/procesos-registro-documento/remover-documento-xml/",
			autoUpload: true
		},
		multiple: false,
		showFileList: true,
		localization: {
			select: "Seleccione xml"
		},
		dropZone: "#RD_InfoImportarXml",
		select: function(e) {
			$.each(e.files, function(index, value) {

				var _extension = value.extension;

				if (_extension.toLowerCase() != '.xml') {
					MainDialog({
						tipo: 'alert',
						titulo: 'Advertencia!',
						contenido: 'Solo se pueden adjuntar imagenes con extensión .xml',
						idDialog: '#BP_DialogAlert',
						botones: {
							aceptar: {
								idAceptar: '#BP_btnDialogAceptar',
								click: function() {
									console.log('hizo click en aceptar');
								}
							}
						}
					});
					e.preventDefault();
					return false;
				}
			});
		},
		success: function(e) {

			var _idTipoDocumento = $('#RD_iptTipoDocumento').val();

			if (e.operation == 'upload') {
				$.ajax({
					method: 'POST',
					url: '/documentos/wsg/procesos-registro-documento/procesar-documento-xml',
					data: {idDocumento : _idDocumento, idTipoDocumento: _idTipoDocumento}
				}).done(function(jsn) {

					if (jsn.status == 2) {
						clearAllErrorFrm();

						var jsnDoc = jsn.documento;

						if (jsn.tipo_documento == 1) { // FACTURA ELECTRÓNICA
							ClsDsblMDL('#RD_iptDocumentoCdr',
								false); // Para habilitar el importe de CDR

							$('#RD_iptJsonDocumento').val(JSON.stringify(jsnDoc));

							// Asignar valores a los campos
							SetValMDL('#RD_iptNombreDocumento', jsnDoc.file);
							SetValMDL('#RD_iptEmpresa', jsnDoc.cliente.id);
							SetValMDL('#RD_iptNumeroIdentidadRemitente', jsnDoc.emisor.ruc);
							SetValMDL('#RD_iptNombreRemitente', jsnDoc.emisor.razon_social);
							SetValMDL('#RD_iptDireccionRemitente', jsnDoc.emisor.direccion);
							SetValMDL('#RD_iptEstadoRemitente', jsnDoc.emisor.estado);
							SetValMDL('#RD_iptCondicionRemitente', jsnDoc.emisor.condicion);
							SetValMDL('#RD_iptSerieDocumento', jsnDoc.serie);
							SetValMDL('#RD_iptNumeroDocumento', jsnDoc.numero);
							SetValMDL('#RD_iptImporte', jsnDoc.importe);
							SetValMDL('#RD_iptFechaEmision', jsnDoc.fecha_emision, true);
							if (jsnDoc.fecha_vencimiento !== undefined) {
								SetValMDL('#RD_iptFechaVencimiento', jsnDoc.fecha_vencimiento, true);
								_RD_iptFechaVencimiento.enable(false);
							} else {
								ClsDsblMDL('#RD_iptFechaVencimiento', false);
								_RD_iptFechaVencimiento.enable(true);
							}

							// Activar campos y botones
							ClsDsblMDL('#RD_iptBtnConsultarSunat', false);
							ClsDsblMDL('#RD_iptEstadoDocumento', false);
							ClsDsblMDL('#RD_iptEstadoCdr', false);
							ClsDsblMDL('#RD_iptContiene', false);
							ClsDsblMDL('#RD_iptObservacion', false);
						}

						consultarDocumentoSunat();
					} else if (jsn.status == 1) {
						var _errorText = jsn.error;

						MainDialog({
							tipo: 'alert',
							titulo: 'Advertencia!',
							contenido: _errorText,
							idDialog: '#BP_DialogAlert',
							botones: {
								aceptar: {
									idAceptar: '#BP_btnDialogAceptar',
									click: function() {
										console.log('hizo click en aceptar');
									}
								}
							}
						});
					}
				});
			} else if (e.operation == 'remove') {
				clearFrm();
				clearAllErrorFrm();
				SetDsblMDL('#RD_iptFechaVencimiento', false);
				_RD_iptFechaVencimiento.enable(false);
				SetDsblMDL('#RD_iptEstadoDocumento', false);
				SetDsblMDL('#RD_iptBtnConsultarSunat', false);
				SetDsblMDL('#RD_iptEstadoCdr', false);
				SetDsblMDL('#RD_iptContiene', false);
				SetDsblMDL('#RD_iptObservacion', false);
			}
		}
	});
	
	$(".k-dropzone").hide();

	function buscarRuc() {
		var _ruc = $('#RD_iptNumeroIdentidadRemitente').val();

		$.ajax({
			method: 'POST',
			url: '/documentos/wsg/procesos-registro-documento/verificar-empresa',
			data: {ruc: _ruc}
		}).done(function(jsn) {

			if (jsn.status == 1) {
				if (jsn.error != '') {
					$('.RD_iptNumeroIdentidadRemitente').html(jsn.error);
					SetErrMDL('#RD_iptNumeroIdentidadRemitente', false);
				}
			}

			if (jsn.status == 2) {
				if (jsn.data != '') {
					SetValMDL('#RD_iptNombreRemitente', jsn.data.razon_social);
					SetValMDL('#RD_iptDireccionRemitente', jsn.data.direccion);
					SetValMDL('#RD_iptEstadoRemitente', jsn.data.estado);
					SetValMDL('#RD_iptCondicionRemitente', jsn.data.condicion);
				}
			}
		});
	}

	function consultarDocumentoSunat() {
		var _ruc = $('#RD_iptNumeroIdentidadRemitente').val();
		var _tipoDocumento = $('#RD_iptTipoDocumento').val();
		var _serie = $('#RD_iptSerieDocumento').val();
		var _correlativo = $('#RD_iptNumeroDocumento').val();
		var _fechaEmision = $('#RD_iptFechaEmision').val();
		var _importe = $('#RD_iptImporte').val();

		$.ajax({
			method: 'POST',
			url: '/documentos/wsg/procesos-registro-documento/verificar-documento',
			data: {ruc: _ruc, tipoDocumento: _tipoDocumento, serie: _serie, correlativo: _correlativo, fechaEmision: _fechaEmision, importe: _importe}
		}).done(function(response) {

			if (response.status == 1) {
				if (response.error.ruc !== undefined && response.error.ruc != '') {
					SetErrMDL('#RD_iptNumeroIdentidadRemitente', false);
				}
				if (response.error.tipoDocumento !== undefined && response.error.tipoDocumento != '') {
					SetErrMDL('#RD_iptTipoDocumento', false);
				}
				if (response.error.serie !== undefined && response.error.serie != '') {
					SetErrMDL('#RD_iptSerieDocumento', false);
				}
				if (response.error.correlativo !== undefined && response.error.correlativo != '') {
					SetErrMDL('#RD_iptNumeroDocumento', false);
				}
				if (response.error.fechaEmision !== undefined && response.error.fechaEmision != '') {
					SetErrMDL('#RD_iptFechaEmision', true, true);
				}
				if (response.error.importe !== undefined && response.error.importe != '') {
					SetErrMDL('#RD_iptImporte', false);
				}
			} else if (response.status == 2) {
				ClsErrMDL('#RD_iptEstadoDocumento', false); // Elimina el mensaje de error en el campo

				if (response.code == 1) {
					SetValMDL('#RD_iptCodigoEstadoDocumento', response.code);
					SetValMDL('#RD_iptEstadoDocumento', response.description);
					$('#RD_iptEstadoDocumento').css({'color':'#2EA40C', 'font-weight':'bold'});
				} else {
					SetValMDL('#RD_iptCodigoEstadoDocumento', response.code);
					SetValMDL('#RD_iptEstadoDocumento', response.description);
					$('#RD_iptEstadoDocumento').css({'color':'red', 'font-weight':'bold'});
				}
			}
		});
	}

	function resetInputsClientes() {
		ClsErrMDL('#RD_iptNombreRemitente');
		SetValMDL('#RD_iptNombreRemitente', '');
		ClsErrMDL('#RD_iptDireccionRemitente');
		SetValMDL('#RD_ipt		eccionRemitente', '');
		ClsErrMDL('#RD_iptEstadoRemitente');
		SetValMDL('#RD_iptEstadoRemitente', '');
		ClsErrMDL('#RD_iptCondicionRemitente');
		SetValMDL('#RD_iptCondicionRemitente', '');
	}

	// Limpia campos
	function clearFrm() {
		RtrMDL('#RD_iptNombreDocumento');
		RtrMDL('#RD_iptJsonDocumento');
		RtrMDL('#RD_iptSerieDocumento');
		RtrMDL('#RD_iptNumeroDocumento');
		RtrMDL('#RD_iptFechaEmision', true);
		RtrMDL('#RD_iptFechaVencimiento', true);
		RtrMDL('#RD_iptEstadoDocumento');
		RtrMDL('#RD_iptEstadoCdr');
		RtrMDL('#RD_iptComplemento');
		RtrMDL('#RD_iptComplementoValor');
		RtrMDL('#RD_iptComplementoComentario');
	}

	// Limpia errores
	function clearAllErrorFrm() {
		ClsErrMDL('#RD_iptClaseDocumento', false);
		ClsErrMDL('#RD_iptTipoDocumento', false);
		ClsErrMDL('#RD_iptFechaRecepcion', false);
		ClsErrMDL('#RD_iptEmpresa', false);
		ClsErrMDL('#RD_iptEmpresaArea', false);
		ClsErrMDL('#RD_iptLocalidad', false);
		ClsErrMDL('#RD_iptNumeroIdentidadRemitente', false);
		ClsErrMDL('#RD_iptNombreRemitente', false);
		ClsErrMDL('#RD_iptDireccionRemitente', false);
		ClsErrMDL('#RD_iptEstadoRemitente', false);
		ClsErrMDL('#RD_iptCondicionRemitente', false);
		ClsErrMDL('#RD_iptSerieDocumento', false);
		ClsErrMDL('#RD_iptNumeroDocumento', false);
		ClsErrMDL('#RD_iptFechaEmision', true, true);
		ClsErrMDL('#RD_iptFechaVencimiento', true, true);
		ClsErrMDL('#RD_iptTipoMoneda', false);
		ClsErrMDL('#RD_iptImporte', false);
		ClsErrMDL('#RD_iptEstadoDocumento', false);
		ClsErrMDL('#RD_iptContiene', false);
		ClsErrMDL('#RD_iptComplemento', false);
		ClsErrMDL('#RD_iptComplementoValor', false);
	}

	function showFieldsFacturaElectronica() {
		$('#RD_InfoImportarXml').fadeIn();
		$('#RD_InfoImportarCdr').fadeIn();
		SetDsblMDL('#RD_iptDocumentoCdr', false);
		$('#RD_InfoBtnBuscarRuc').fadeIn();
		SetDsblMDL('#RD_btnBuscarRuc', false);
		$('#RD_InfoNumeroIdentidadRemitente').fadeIn();
		SetDsblMDL('#RD_iptNumeroIdentidadRemitente', false);
		$('#RD_InfoNombreRemitente').fadeIn();
		SetDsblMDL('#RD_iptNombreRemitente', false);
		$('#RD_InfoDireccionRemitente').fadeIn();
		SetDsblMDL('#RD_iptDireccionRemitente', false);
		$('#RD_InfoEstadoRemitente').fadeIn();
		SetDsblMDL('#RD_iptEstadoRemitente', false);
		$('#RD_InfoCondicionRemitente').fadeIn();
		SetDsblMDL('#RD_iptCondicionRemitente', false);
		$('#RD_InfoSerieDocumento').fadeIn();
		SetDsblMDL('#RD_iptSerieDocumento', false);
		$('#RD_InfoNumeroDocumento').fadeIn();
		SetDsblMDL('#RD_iptNumeroDocumento', false);
		$('#RD_InfoFechaEmision').fadeIn();
		SetDsblMDL('#RD_iptFechaEmision', false);
		_RD_iptFechaEmision.enable(false);
		$('#RD_InfoFechaVencimiento').fadeIn();
		SetDsblMDL('#RD_iptFechaVencimiento', false);
		_RD_iptFechaVencimiento.enable(false);
		$('#RD_InfoTipoMoneda').fadeIn();
		SetDsblMDL('#RD_iptTipoMoneda', false);
		$('#RD_InfoImporte').fadeIn();
		SetDsblMDL('#RD_iptImporte', false);
		$('#RD_InfoTipoPago').fadeIn();
		SetDsblMDL('#RD_iptTipoPago', false);
		$('#RD_InfoFormaPago').fadeIn();
		SetDsblMDL('#RD_iptFormaPago', false);
		$('#RD_InfoEstadoDocumento').fadeIn();
		SetDsblMDL('#RD_iptEstadoDocumento', false);
		$('#RD_InfoBtnConsultarSunat').fadeIn();
		SetDsblMDL('#RD_iptBtnConsultarSunat', false);
		$('#RD_InfoEstadoCdr').fadeIn();
		SetDsblMDL('#RD_iptEstadoCdr', false);
		$('#RD_InfoContiene').fadeIn();
		SetDsblMDL('#RD_iptContiene', false);
		$('#RD_InfoObservacion').fadeIn();
		SetDsblMDL('#RD_iptObservacion', false);
		$('#RD_InfoComplementos').fadeIn();
		$('#RD_InfoArchivos').fadeIn();
	}

	function showFieldsFacturaManual() {
		$('#RD_InfoBtnBuscarRuc').fadeIn();
		SetDsblMDL('#RD_btnBuscarRuc', false);
		$('#RD_InfoNumeroIdentidadRemitente').fadeIn();
		SetDsblMDL('#RD_iptNumeroIdentidadRemitente', false);
		$('#RD_InfoNombreRemitente').fadeIn();
		SetDsblMDL('#RD_iptNombreRemitente', false);
		$('#RD_InfoDireccionRemitente').fadeIn();
		SetDsblMDL('#RD_iptDireccionRemitente', false);
		$('#RD_InfoEstadoRemitente').fadeIn();
		SetDsblMDL('#RD_iptEstadoRemitente', false);
		$('#RD_InfoCondicionRemitente').fadeIn();
		SetDsblMDL('#RD_iptCondicionRemitente', false);
		$('#RD_InfoSerieDocumento').fadeIn();
		ClsDsblMDL('#RD_iptSerieDocumento', false);
		$('#RD_InfoNumeroDocumento').fadeIn();
		ClsDsblMDL('#RD_iptNumeroDocumento', false);
		$('#RD_InfoFechaEmision').fadeIn();
		ClsDsblMDL('#RD_iptFechaEmision', false);
		_RD_iptFechaEmision.enable(true);
		$('#RD_InfoFechaVencimiento').fadeIn();
		ClsDsblMDL('#RD_iptFechaVencimiento', false);
		_RD_iptFechaVencimiento.enable(true);
		$('#RD_InfoTipoMoneda').fadeIn();
		SetDsblMDL('#RD_iptTipoMoneda', false);
		$('#RD_InfoImporte').fadeIn();
		SetDsblMDL('#RD_iptImporte', false);
		$('#RD_InfoTipoPago').fadeIn();
		SetDsblMDL('#RD_iptTipoPago', false);
		$('#RD_InfoFormaPago').fadeIn();
		SetDsblMDL('#RD_iptFormaPago', false);
		$('#RD_InfoContiene').fadeIn();
		ClsDsblMDL('#RD_iptContiene', false);
		$('#RD_InfoObservacion').fadeIn();
		ClsDsblMDL('#RD_iptObservacion', false);
		$('#RD_InfoComplementos').fadeIn();
		$('#RD_InfoArchivos').fadeIn();
	}

	function showFieldsFacturaPorRegularizar() {
		$('#RD_InfoBtnBuscarRuc').fadeIn();
		SetDsblMDL('#RD_btnBuscarRuc', false);
		$('#RD_InfoNumeroIdentidadRemitente').fadeIn();
		SetDsblMDL('#RD_iptNumeroIdentidadRemitente', false);
		$('#RD_InfoNombreRemitente').fadeIn();
		SetDsblMDL('#RD_iptNombreRemitente', false);
		$('#RD_InfoDireccionRemitente').fadeIn();
		SetDsblMDL('#RD_iptDireccionRemitente', false);
		$('#RD_InfoEstadoRemitente').fadeIn();
		SetDsblMDL('#RD_iptEstadoRemitente', false);
		$('#RD_InfoCondicionRemitente').fadeIn();
		SetDsblMDL('#RD_iptCondicionRemitente', false);
		$('#RD_InfoTipoMoneda').fadeIn();
		SetDsblMDL('#RD_iptTipoMoneda', false);
		$('#RD_InfoImporte').fadeIn();
		SetDsblMDL('#RD_iptImporte', false);
		$('#RD_InfoTipoPago').fadeIn();
		SetDsblMDL('#RD_iptTipoPago', false);
		$('#RD_InfoFormaPago').fadeIn();
		SetDsblMDL('#RD_iptFormaPago', false);
		$('#RD_InfoContiene').fadeIn();
		SetDsblMDL('#RD_iptContiene', false);
		$('#RD_InfoObservacion').fadeIn();
		SetDsblMDL('#RD_iptObservacion', false);
		$('#RD_InfoComplementos').fadeIn();
		$('#RD_InfoArchivos').fadeIn();
	}

	function hideAllFrm() {
		$('#RD_InfoImportarCdr').fadeOut();
		$('#RD_InfoImportarXml').fadeOut();
		$('#RD_InfoBtnBuscarRuc').fadeOut();
		$('#RD_InfoNumeroIdentidadRemitente').fadeOut();
		$('#RD_InfoNombreRemitente').fadeOut();
		$('#RD_InfoDireccionRemitente').fadeOut();
		$('#RD_InfoEstadoRemitente').fadeOut();
		$('#RD_InfoCondicionRemitente').fadeOut();
		$('#RD_InfoSerieDocumento').fadeOut();
		$('#RD_InfoNumeroDocumento').fadeOut();
		$('#RD_InfoFechaEmision').fadeOut();
		$('#RD_InfoFechaVencimiento').fadeOut();
		$('#RD_InfoTipoMoneda').fadeOut();
		$('#RD_InfoImporte').fadeOut();
		$('#RD_InfoTipoPago').fadeOut();
		$('#RD_InfoFormaPago').fadeOut();
		$('#RD_InfoEstadoDocumento').fadeOut();
		$('#RD_InfoBtnConsultarSunat').fadeOut();
		$('#RD_InfoEstadoCdr').fadeOut();
		$('#RD_InfoContiene').fadeOut();
		$('#RD_InfoObservacion').fadeOut();
		$('#RD_InfoComplementos').fadeOut();
		$('#RD_InfoArchivos').fadeOut();
	}
</script>