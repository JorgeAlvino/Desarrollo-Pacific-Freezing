<form class="mdl-grid" name="frm" id="MF_frmAdjuntarDocumento" action="/documentos/wsg/procesos-registro-documento/guardar-documento" method="post">

	<div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
		<div class="mdl-grid">

			<input type="hidden" name="RD_iptIdFondo" id="RD_iptIdFondo" value="{{rsFondo['fon_id']}}">
			<input type="hidden" name="RD_iptIdFondoDetalle" id="RD_iptIdFondoDetalle" value="{{ idFondoDetalle }}">
			<input type="hidden" name="RD_iptEmpresaFondo" id="RD_iptEmpresaFondo" value="{{ rsFondo['fon_emp_id'] }}">
			<input type="hidden" name="RD_iptLocalidadFondo" id="RD_iptLocalidadFondo" value="{{ rsFondo['fon_loc_id'] }}">
			<input type="hidden" name="RD_iptEmpresaAreaFondo" id="RD_iptEmpresaAreaFondo" value="{{ rsFondo['fon_ema_id'] }}">
			<input type="hidden" name="RD_iptPeriodoSemanaFondo" id="RD_iptPeriodoSemanaFondo" value="{{ rsFondo['fon_pdi_id'] }}">
			<input type="hidden" name="RD_iptPeriodoSemanaActual" id="RD_iptPeriodoSemanaActual" value="{{ rsPeriodoSemanaIsoActual }}">
			<input type="hidden" name="RD_iptTipoMonedaFondo" id="RD_iptTipoMonedaFondo" value="{{ rsFondo['fon_tim_id'] }}">
			<input type="hidden" name="RD_iptTipoPagoFondo" id="RD_iptTipoPagoFondo" value="{{ rsFondo['fon_ptp_id'] }}">
			<input type="hidden" name="RD_iptFormaPagoFondo" id="RD_iptFormaPagoFondo" value="{{ rsFondo['fon_pfp_id'] }}">

			<div class="mdl-cell mdl-cell--2-col">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
			<select class="mdl-textfield__input" name="RD_iptClaseDocumento" id="RD_iptClaseDocumento">
				<option value="0">Seleccione...</option>
			{% for clase in rsClasesDocumento %}
				<option value="{{ clase['cdo_id'] }}">{{ clase['cdo_nombre'] }}</option>
			{% endfor %}
			</select>
			<label class="mdl-textfield__label" for="RD_iptClaseDocumento">Clasificación</label>
			<span class="mdl-textfield__error">Seleccione clasificacion</span>
			</div>
		</div>

		<div class="mdl-cell mdl-cell--2-col">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
			<select class="mdl-textfield__input" name="RD_iptTipoDocumento" id="RD_iptTipoDocumento" disabled>
				<option value="0">Seleccione...</option>
			{% for tipo in rsDcnTiposDocumento %}
				<option value="{{ tipo['tdo_id'] }}">{{ tipo['tdo_nombre'] }}</option>
			{% endfor %}
			</select>
			<label class="mdl-textfield__label" for="RD_iptTipoDocumento">Tipo de documento</label>
			<span class="mdl-textfield__error">Seleccione un tipo</span>
			</div>
		</div>

		<div class="mdl-cell mdl-cell--2-col">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext" style="padding:0;">
			<input class="" name="RD_iptFechaRecepcion" id="RD_iptFechaRecepcion" type="text" disabled>
			<span class="mdl-textfield__error">Ingrese la fecha</span>
			</div>
		</div>

		<div class="mdl-cell mdl-cell--2-col">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
			<select class="mdl-textfield__input" name="RD_iptEmpresa" id="RD_iptEmpresa" disabled>
				<option value="0">Seleccione...</option>
			{% for empresa in rsEmpresasEntornoTrabajo %}
				<option value="{{ empresa['emp_id'] }}" {% if rsFondo['fon_emp_id'] == empresa['emp_id'] %} selected="selected" {% endif %}>{{ empresa['emp_nombre'] }}</option>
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
			{% for area in rsEmpresaAreas %}
				<option value="{{ area['id'] }}" {% if rsFondo['fon_ema_id'] == area['id'] %} selected="selected" {% endif %}>{{ area['nombre'] }}</option>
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
			{% for rsLocalidad in rsLocalidades %}
				<option value="{{ rsLocalidad['loc_id'] }}" {% if rsFondo['fon_loc_id'] == rsLocalidad['loc_id'] %} selected="selected" {% endif %}>{{ rsLocalidad['loc_nombre'] }}</option>
			{% endfor %}
			</select>
			<label class="mdl-textfield__label" for="RD_iptLocalidad">Localidad</label>
			<span class="mdl-textfield__error">Seleccione una opción</span>
			</div>
		</div>

		</div>
	</div>

	<div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp" id="RD_InfoDocumento" style="display: none;">
		<div class="mdl-grid">

		<div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone" id="RD_InfoImportarXml" style="display: none;">
			<input type="hidden" name="RD_iptNombreDocumento" id="RD_iptNombreDocumento" value="" />
			<input type="hidden" name="RD_iptJsonDocumento" id="RD_iptJsonDocumento" value="" />
			<input name="RD_iptDocumentoXml" id="RD_iptDocumentoXml" type="file" />
		</div>

			<div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone" id="RD_InfoImportarCdr" style="display: none;">
			<input name="RD_iptDocumentoCdr" id="RD_iptDocumentoCdr" type="file" />
		</div>
		
		{# Este campo sirve para hacer espacio #}
		<div class="mdl-cell mdl-cell--6-col" id="RD_InfoEspacio" style="display: none;">
			<input type="hidden" id="RD_iptEspacio" value="" />
		</div>
		
		<div class="mdl-cell mdl-cell--3-col" id="RD_InfoTipoMotivo" style="display: none;">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
			<select class="mdl-textfield__input" name="RD_iptTipoMotivo" id="RD_iptTipoMotivo">
				<option value="0">Seleccione...</option>
			{% for tipomotivo in rsDcnTipoMotivo %}
				<option value="{{ tipomotivo['dtm_id'] }}">{{ tipomotivo['dtm_descripcion'] }}</option>
			{% endfor %}
			</select>
			<label class="mdl-textfield__label" for="RD_iptTipoMotivo">Tipo de motivo</label>
			<span class="mdl-textfield__error">Seleccione una opción</span>
			</div>
		</div>

		<div class="mdl-cell mdl-cell--1-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-typography--text-left mdl-cell--middle" id="RD_InfoBtnBuscarRuc" style="display: none;">
			<button type="submit" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored" id="RD_btnBuscarRuc"><i class="material-icons">search</i></button>
		</div>

		<div class="mdl-cell mdl-cell--3-col" id="RD_InfoNumeroIdentidadRemitente" style="display: none;">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			<input class="mdl-textfield__input" name="RD_iptNumeroIdentidadRemitente" id="RD_iptNumeroIdentidadRemitente" type="text">
			<label class="mdl-textfield__label" for="RD_iptNumeroIdentidadRemitente">DNI/RUC Remitente</label>
			<span class="mdl-textfield__error RD_iptNumeroIdentidadRemitente">Ingrese el número</span>
			</div>
		</div>

		<div class="mdl-cell mdl-cell--8-col" id="RD_InfoNombreRemitente" style="display: none;">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			<input class="mdl-textfield__input" name="RD_iptNombreRemitente" id="RD_iptNombreRemitente" type="text">
			<label class="mdl-textfield__label" for="RD_iptNombreRemitente">Persona/Empresa</label>
			<span class="mdl-textfield__error">Ingrese razón social del remitente</span>
			</div>
		</div>

		<div class="mdl-cell mdl-cell--8-col" id="RD_InfoDireccionRemitente" style="display: none;">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			<input class="mdl-textfield__input" name="RD_iptDireccionRemitente" id="RD_iptDireccionRemitente" type="text">
			<label class="mdl-textfield__label" for="RD_iptDireccionRemitente">Dirección Persona/Empresa</label>
			<span class="mdl-textfield__error">Ingrese dirección del remitente</span>
			</div>
		</div>

		<div class="mdl-cell mdl-cell--2-col" id="RD_InfoEstadoRemitente" style="display: none;">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			<input class="mdl-textfield__input" name="RD_iptEstadoRemitente" id="RD_iptEstadoRemitente" type="text">
			<label class="mdl-textfield__label" for="RD_iptEstadoRemitente">Estado</label>
			<span class="mdl-textfield__error">Ingrese estado del remitente</span>
			</div>
		</div>

		<div class="mdl-cell mdl-cell--2-col" id="RD_InfoCondicionRemitente" style="display: none;">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			<input class="mdl-textfield__input" name="RD_iptCondicionRemitente" id="RD_iptCondicionRemitente" type="text">
			<label class="mdl-textfield__label" for="RD_iptCondicionRemitente">Condición</label>
			<span class="mdl-textfield__error">Ingrese condición del remitente</span>
			</div>
		</div>

		<div class="mdl-cell mdl-cell--3-col" id="RD_InfoSerieDocumento" style="display: none;">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			<input class="mdl-textfield__input" name="RD_iptSerieDocumento" id="RD_iptSerieDocumento" type="text">
			<label class="mdl-textfield__label" for="RD_iptSerieDocumento">Serie</label>
			<span class="mdl-textfield__error">Ingrese la serie</span>
			</div>
		</div>

		<div class="mdl-cell mdl-cell--3-col" id="RD_InfoNumeroDocumento" style="display: none;">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			<input class="mdl-textfield__input" name="RD_iptNumeroDocumento" id="RD_iptNumeroDocumento" type="text">
			<label class="mdl-textfield__label" for="RD_iptNumeroDocumento">Número</label>
			<span class="mdl-textfield__error">Ingrese el número</span>
			</div>
		</div>
		
		<div class="mdl-cell mdl-cell--3-col" id="RD_InfoNumeroSuministroDocumento" style="display: none;">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			<input class="mdl-textfield__input" name="RD_iptNumeroSuministroDocumento" id="RD_iptNumeroSuministroDocumento" type="text">
			<label class="mdl-textfield__label" for="RD_iptNumeroSuministroDocumento">Número Suministro</label>
			<span class="mdl-textfield__error RD_iptNumeroSuministroDocumento">Ingrese el nro. suministro</span>
			</div>
		</div>
		
		<div class="mdl-cell mdl-cell--3-col" id="RD_InfoNumeroReciboDocumento" style="display: none;">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			<input class="mdl-textfield__input" name="RD_iptNumeroReciboDocumento" id="RD_iptNumeroReciboDocumento" type="text">
			<label class="mdl-textfield__label" for="RD_iptNumeroReciboDocumento">Número recibo</label>
			<span class="mdl-textfield__error RD_iptNumeroReciboDocumento">Ingrese el nro. recibo</span>
			</div>
		</div>

		<div class="mdl-cell mdl-cell--3-col" id="RD_InfoFechaEmision" style="display: none;">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext" style="padding:0;">
			<input class="" name="RD_iptFechaEmision" id="RD_iptFechaEmision" type="text">
			<span class="mdl-textfield__error">Ingrese la fecha</span>
			</div>
		</div>

		<div class="mdl-cell mdl-cell--3-col" id="RD_InfoFechaVencimiento" style="display: none;">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label" style="padding:0;">
			<input class="" name="RD_iptFechaVencimiento" id="RD_iptFechaVencimiento" type="text">
			<span class="mdl-textfield__error">Ingrese la fecha</span>
			</div>
		</div>
		
		<div class="mdl-cell mdl-cell--3-col" id="RD_InfPeriodoFacturacionDocumento" style="display: none;">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			<input class="mdl-textfield__input" name="RD_ipPeriodoFacturacionDocumento" id="RD_ipPeriodoFacturacionDocumento" type="text">
			<label class="mdl-textfield__label" for="RD_ipPeriodoFacturacionDocumento">Periodo facturación</label>
			<span class="mdl-textfield__error RD_ipPeriodoFacturacionDocumento">Ingrese el periodo</span>
			</div>
		</div>
		
		<div class="mdl-cell mdl-cell--9-col" id="RD_InfoReferencia" style="display: none;">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			<textarea class="mdl-textfield__input" type="text" rows= "1"  name="RD_iptReferencia" id="RD_iptReferencia" ></textarea>
			<label class="mdl-textfield__label" for="RD_iptReferencia">Referencia</label>
			<span class="mdl-textfield__error">Ingrese la referencia</span>
			</div>
		</div>

		<div class="mdl-cell mdl-cell--3-col" id="RD_InfoTipoMoneda" style="display: none;">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
			<select class="mdl-textfield__input" name="RD_iptTipoMoneda" id="RD_iptTipoMoneda">
				<option value="0">Seleccione...</option>
			{% for moneda in rsFctTiposMoneda %}
				<option value="{{ moneda['tim_id'] }}">{{ moneda['tim_descripcion'] }}</option>
			{% endfor %}
			</select>
			<label class="mdl-textfield__label" for="RD_iptTipoMoneda">Moneda</label>
			<span class="mdl-textfield__error">Seleccione una opción</span>
			</div>
		</div>

		<div class="mdl-cell mdl-cell--3-col" id="RD_InfoImporte" style="display: none;">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			<input class="mdl-textfield__input" name="RD_iptImporte" id="RD_iptImporte" type="text">
			<label class="mdl-textfield__label" for="RD_iptImporte">Importe</label>
			<span class="mdl-textfield__error">Ingrese el monto</span>
			</div>
		</div>
		
		<div class="mdl-cell mdl-cell--3-col" id="RD_InfoPorcentajeIgv" style="display: none;">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			<input class="mdl-textfield__input" name="RD_iptPorcentajeIgv" id="RD_iptPorcentajeIgv" type="text">
			<label class="mdl-textfield__label" for="RD_iptPorcentajeIgv">% IGV</label>
			<span class="mdl-textfield__error">Ingrese el porcentaje</span>
			</div>
		</div>
		
		<div class="mdl-cell mdl-cell--3-col" id="RD_InfoMontoPorcentajeIgv" style="display: none;">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			<input class="mdl-textfield__input" name="RD_iptMontoPorcentajeIgv" id="RD_iptMontoPorcentajeIgv" type="text">
			<label class="mdl-textfield__label" for="RD_iptMontoPorcentajeIgv">Monto % IGV</label>
			<span class="mdl-textfield__error">Ingrese el monto %</span>
			</div>
		</div>

		<div class="mdl-cell mdl-cell--3-col" id="RD_InfoTipoPago" style="display: none;">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
			<select class="mdl-textfield__input" name="RD_iptTipoPago" id="RD_iptTipoPago">
				<option value="0">Seleccione...</option>
			{% for tipopago in rsDcnTipoPago %}
				<option value="{{ tipopago['dtp_id'] }}">{{ tipopago['dtp_nombre'] }}</option>
			{% endfor %}
			</select>
			<label class="mdl-textfield__label" for="RD_iptTipoPago">Tipo pago</label>
			<span class="mdl-textfield__error">Seleccione una opción</span>
			</div>
		</div>

		<div class="mdl-cell mdl-cell--3-col" id="RD_InfoFormaPago" style="display: none;">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
			<select class="mdl-textfield__input" name="RD_iptFormaPago" id="RD_iptFormaPago">
				<option value="0">Seleccione...</option>
			{% for formapago in rsDcnFormaPago %}
				<option value="{{ formapago['dfp_id'] }}">{{ formapago['dfp_nombre'] }}</option>
			{% endfor %}
			</select>
			<label class="mdl-textfield__label" for="RD_iptFormaPago">Forma pago</label>
			<span class="mdl-textfield__error">Seleccione una opción</span>
			</div>
		</div>

			<div class="mdl-cell mdl-cell--2-col" id="RD_InfoEstadoDocumento" style="display: none;">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
					<input type="hidden" name="RD_iptCodigoEstadoDocumento" id="RD_iptCodigoEstadoDocumento">
					<input class="mdl-textfield__input" name="RD_iptEstadoDocumento" id="RD_iptEstadoDocumento" type="text" readonly>
					<label id="label_estadoDocumentoSunatAutomatico" class="mdl-textfield__label" for="RD_iptEstadoDocumento">Estado Sunat</label>
					<label id="label_estadoDocumentoSunatManual">
						<input type="checkbox" value="1" id="codigoEstadoDocumentoManual">
						Validado manualmente
					</label>
					<span class="mdl-textfield__error">Consulte a SUNAT / Se requiere CDR</span>
				</div>
			</div>

		<div class="mdl-cell mdl-cell--1-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-typography--text-left mdl-cell--middle"  id="RD_InfoBtnConsultarSunat" style="display: none;">
			<button type="submit" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored" id="RD_iptConsultarSunat"><i class="material-icons">search</i></button>
		</div>

		{# Este campo sirve para hacer espacio #}
		<div class="mdl-cell mdl-cell--7-col" id="RD_InfoEspacio2" style="display: none;">
			<input type="hidden" id="RD_iptEspacio2" value="" />
		</div>

		<div class="mdl-cell mdl-cell--7-col"  id="RD_InfoExoneracionRetencion" style="display: none;">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			<label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="RD_iptExoneracionRetencion">
				<input type="checkbox" name="RD_iptExoneracionRetencion" id="RD_iptExoneracionRetencion" class="mdl-checkbox__input" value="1">
				<span class="mdl-checkbox__label">¿Este documento presenta una exoneración de la retención?</span>
				<span class="mdl-textfield__error">Seleccione la opción</span> 
				</label>
			</div>
		</div>

		<div class="mdl-cell mdl-cell--9-col" id="RD_InfoEstadoCdr" style="display: none;" >
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
				<input type="hidden" name="RD_iptCodigoEstadoCdr" id="RD_iptCodigoEstadoCdr">
			<input class="mdl-textfield__input" name="RD_iptEstadoCdr" id="RD_iptEstadoCdr" type="text" title="Este campo se llena al cargar un archivo CDR" readonly>
			<label class="mdl-textfield__label" for="RD_iptEstadoCdr">Estado Cdr</label>
			<span class="mdl-textfield__error">Consulte Cdr</span>
			</div>
		</div>

		<div class="mdl-cell mdl-cell--3-col" id="RD_InfoContiene" style="display: none;">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
			<select class="mdl-textfield__input" name="RD_iptContiene" id="RD_iptContiene">
					<!-- Comentado a pedido del Sr Yow -->
					{#<option value="0">Seleccione...</option>#}
					<option value="1">Ninguno</option>
					{#<option value="2">Letra</option>
					<option value="3">Factura negociable</option>#}
			</select>
			<label class="mdl-textfield__label" for="RD_iptContiene">Letra / F. Negociable</label>
			<span class="mdl-textfield__error">Seleccione una opción</span>
			</div>
		</div>
		{#
		<div class="mdl-cell mdl-cell--3-col" id="RD_InfoSemanaProgramacion" style="display: none;">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
			<select class="mdl-textfield__input" name="RD_iptPeriodoSemana" id="RD_iptPeriodoSemana" {% if tipoUsuario == 6 or rsDcnDocumento['dcu_fod_id'] != '' %} disabled {% endif %}>
				<option value="0">Seleccione...</option>
				{% for itemPeriodoSemana in rsPeriodoSemanaIsoRestantes %}
				<option value="{{ itemPeriodoSemana['pdi_id'] }}" {% if rsDcnDocumento['dcu_pdi_id'] == itemPeriodoSemana['pdi_id'] %} selected="selected" {% endif %} {% if rsDcnDocumento['dcu_semana_vencimiento_format'] == itemPeriodoSemana['pdi_numero'] %} style="color: red;" title="Semana de programación según fecha de vencimiento" {% endif %}>Semana {{ itemPeriodoSemana['pdi_numero'] }} ({{ itemPeriodoSemana['pdi_fecha_inicio_format'] }} - {{ itemPeriodoSemana['pdi_fecha_fin_format'] }})</option>
				{% endfor %}
			</select>
			<label class="mdl-textfield__label" for="RD_iptPeriodoSemana">Semana de programación</label>
			<span class="mdl-textfield__error">Seleccione una semana</span>
			</div>
		</div>
		#}
		<div class="mdl-cell mdl-cell--9-col" id="RD_InfoObservacion" style="display: none;">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			<textarea class="mdl-textfield__input" type="text" rows= "1"  name="RD_iptObservacion" id="RD_iptObservacion"></textarea>
			<label class="mdl-textfield__label" for="RD_iptObservacion">Observaciones</label>
			<span class="mdl-textfield__error">Ingrese la observación</span>
			</div>
		</div>

		<div class="mdl-cell mdl-cell--2-col" id="RD_InfoMovilidadFechaGasto" style="display: none;">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			<input class="mdl-textfield__input" name="RD_iptMovilidadFechaGasto" id="RD_iptMovilidadFechaGasto" type="text">
			<label class="mdl-textfield__label" for="RD_iptMovilidadFechaGasto">Fecha de gasto</label>
			<span class="mdl-textfield__error">Ingrese la fecha</span>
			</div>
		</div>

		<div class="mdl-cell mdl-cell--4-col" id="RD_InfoMovilidadMotivo" style="display: none;">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
				<input class="mdl-textfield__input" name="RD_iptMovilidadMotivo" id="RD_iptMovilidadMotivo" type="text">
				<label class="mdl-textfield__label" for="RD_iptMovilidadMotivo">Motivo del desplazamiento</label>
				<span class="mdl-textfield__error">Ingrese el motivo</span>
			</div>
			</div>

		<div class="mdl-cell mdl-cell--4-col" id="RD_InfoMovilidadDestino" style="display: none;">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
				<input class="mdl-textfield__input" name="RD_iptMovilidadDestino" id="RD_iptMovilidadDestino" type="text">
				<label class="mdl-textfield__label" for="RD_iptMovilidadDestino">Destino</label>
				<span class="mdl-textfield__error">Ingrese el destino</span>
			</div>
			</div>

			<div class="mdl-cell mdl-cell--1-col" id="RD_InfoMovilidadImporte" style="display: none;">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
				<input class="mdl-textfield__input" name="RD_iptMovilidadImporte" id="RD_iptMovilidadImporte" type="text">
				<label class="mdl-textfield__label" for="RD_iptMovilidadImporte">Importe</label>
				<span class="mdl-textfield__error">Ingrese el importe</span>
			</div>
			</div>

			<div class="mdl-cell mdl-cell--1-col mdl-typography--text-right mdl-cell--middle" id="RD_InfoBtnAgregarItem" style="display: none;">
				<button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored" id="RD_btnAgregarItem" title="Agregar Item"> <i class="material-icons">add_box</i></button>
				<button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored" id="RD_btnLimpiarItems" title="Limpiar Items"> <i class="material-icons">delete_sweep</i></button>
			</div>

			<div id="gridListadoDocumentoDetalle" style="display: none;"></div>

		</div>
	</div>

	<div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp" id="RD_InfoComplementos" style="display: none;">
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
				<textarea class="mdl-textfield__input" type="text" rows= "1" name="RD_iptComentarioArchivo" id="RD_iptComentarioArchivo"></textarea>
				<label class="mdl-textfield__label" for="RD_iptComentarioArchivo">Comentario</label>
				<span class="mdl-textfield__error">Ingrese un comentario</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--8-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<input name="RD_iptArchivo" id="RD_iptArchivo" type="file"/>
				
				<input type="hidden" name="RD_iptArchivoTmp" id="RD_iptArchivoTmp" value="" />
				<input type="hidden" name="RD_iptArchivoNombreUpload" id="RD_iptArchivoNombreUpload" value="" />
				<input type="hidden" name="RD_iptArchivoExtUpload" id="RD_iptArchivoExtUpload"  value="" />
			</div>

			<div class="mdl-cell mdl-cell--4-col mdl-cell--2-col-tablet mdl-cell--1-col-phone mdl-typography--text-right mdl-cell--middle">
				<button class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--raised" id="RD_btnAgregarArchivo"><i class="material-icons">note_add</i>Agregar archivo</button>
			</div>
		</div>
	</div>

	<div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp" id="RD_InfoArchivos" style="display: none;">
		<div class="mdl-grid">

		<div class="mdl-cell mdl-cell--12-col">
				<table class="mdl-data-table mdl-js-data-table" width="100%" id="cntArchivosCargadosAdjuntarDocumento">
					{{listadoArchivosCargados}}
				</table>
			</div>

		</div>
	</div>

	<div class="mdl-cell mdl-cell--4-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp" id="RD_InfoGlosasFacturaManual" style="display: none;">
		<div class="mdl-grid">

			<div class="mdl-cell mdl-cell--12-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
					<input class="mdl-textfield__input" name="RD_iptDescripcionGlosa" id="RD_iptDescripcionGlosa" type="text">
					<label class="mdl-textfield__label" for="RD_iptDescripcionGlosa">Descripción de la glosa</label>
					<span class="mdl-textfield__error">Ingrese la descripción</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell-8-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
				<input class="mdl-textfield__input" name="RD_iptMontoGlosa" id="RD_iptMontoGlosa" type="text">
				<label class="mdl-textfield__label" for="RD_iptMontoGlosa">Monto</label>
				<span class="mdl-textfield__error">Ingrese el monto de la glosa</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--4-col mdl-cell--2-col-tablet mdl-cell--1-col-phone mdl-typography--text-right mdl-cell--middle">
				<button class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--raised" id="RD_btnAgregarGlosa"><i class="material-icons">note_add</i>Agregar glosa</button>
			</div>

			<div class="mdl-cell mdl-cell--12-col">
				<table class="mdl-data-table mdl-js-data-table" width="100%" id="cntGlosaAdjuntarDocumento">
					{{listadoGlosaCargados}}
				</table>
			</div>

		</div>
	</div>

</form>

<script type="text/javascript" charset="utf-8">
	kendo.culture("es-PE");

	$("#label_estadoDocumentoSunatManual").hide();

	var dataSourceListadoDocumentoDetalle = new kendo.data.DataSource({
		transport: {
			read: {
				url: "/documentos/wsg/procesos-registro-documento/lista-documento-detalle/",
				dataType: "jsonp",
				type: 'post'
			}
		},
		pageSize: 40,
		schema: {
			data: 'data',
			total: 'count',
			model: {
				id: "id",
				fields: {
					motivo_desplazamiento: {
						type: "string",
						editable: false
					},
					destino_desplazamiento: {
						type: "string",
						editable: false
					},
					importe_gastado_viaje: {
						type: "string",
						editable: false
					}
				}
			}
		}
	});

	var grid = $("#gridListadoDocumentoDetalle").kendoGrid({
		dataSource: dataSourceListadoDocumentoDetalle,
		height: 500,
		sortable: true,
		pageable: {
			refresh: true,
			buttonCount: 5
		},
		columns: [{
				field: "&nbsp;",
				width: "50px",
				template: "#= tool #",
				sortable: false
			},
			{
				title: "Fecha del gasto",
				headerAttributes: {
					style: "text-align: center; color: black; font-weight: bold;"
				},
				columns: [{
						field: "fecha_gasto_dia",
						title: 'Día',
						width: '60px',
						filterable: false
					},
					{
						field: "fecha_gasto_mes",
						title: 'Mes',
						width: '60px',
						filterable: false
					},
					{
						field: "fecha_gasto_año",
						title: 'Año',
						width: '60px',
						filterable: false
					}
				]
			},
			{
				title: "Desplazamiento",
				headerAttributes: {
					style: "text-align: center; color: black; font-weight: bold;"
				},
				columns: [{
						field: "motivo_desplazamiento",
						title: 'Motivo',
						width: '250px'
					},
					{
						field: "destino_desplazamiento",
						title: 'Destino',
						width: '250px'
					}
				]
			},
			{
				title: "Monto gastado por:",
				headerAttributes: {
					style: "text-align: center; color: black; font-weight: bold;"
				},
				columns: [{
						field: "importe_gastado_viaje",
						title: 'Viaje',
						width: '80px'
					},
					{
						field: "importe_gastado_dia",
						title: 'Día',
						width: '80px'
					}
				]
			}
		],
		dataBound: function () {
			UpdateMDL();

			$('.RD_linkQuitarItem').click(function (e) {
				e.preventDefault();

				_urlPost = $(this).attr('href');
				_idItem = $(this).data('iditem');
				_dataPost = {
					idItem: _idItem
				};

				MainDialog({
					tipo: 'confirm',
					titulo: 'Advertencia!',
					contenido: '¿Desea quitar este Item?.',
					idDialog: '#BP_DialogConfirm',
					botones: {
						aceptar: {
							idAceptar: '#BP_btnDialogConfirmar',
							visible: true,
							click: function () {
								$.ajax({
									method: 'POST',
									url: _urlPost,
									data: _dataPost
								}).done(function (jsn) {
									var rsp = $.parseJSON(jsn);
									SetValMDL('#RD_iptImporte', rsp.total_importe_gastado);
									dataSourceListadoDocumentoDetalle.read();
								});
							}
						},
						cancelar: {
							idCancelar: '#BP_btnDialogCancelar'
						}
					}
				});
			});

			/*
			$('.RD_linkEditarItem').click(function(e){
				e.preventDefault();

				_idItem = $(this).data('iditem');

				MainDialog({
					tipo: 'prompt',
					titulo: 'Editar item',
					tipoContenido: 'ajax',
					idDialog: '#BP_DialogPromptMedium',
					contenido:
					{
						url: '/documentos/wsg/procesos-registro-documento/contenido-editar-item-documento/',
						datos: {idItem: _idItem},
						frmAjx:
						{
							idFrm: '#RD_frmRegistroDocumentoEditarItem',
							success: function (data)
							{
								if (data.status == 1)
								{
									if(data.error.RD_iptMovilidadDestinoEdit !== undefined && data.error.RD_iptMovilidadDestinoEdit != '')
									{
										SetErrMDL('#RD_iptMovilidadDestinoEdit', false);
									}
									if(data.error.RD_iptMovilidadMotivo !== undefined && data.error.RD_iptMovilidadMotivo != '')
									{
										SetErrMDL('#RD_iptMovilidadMotivo', false);
									}
									if(data.error.RD_iptMovilidadImporte !== undefined && data.error.RD_iptMovilidadImporte != '')
									{
										SetErrMDL('#RD_iptMovilidadImporte', false);
									}
								}

								if(data.status == 2)
								{
									SetValMDL('#RD_iptImporte', data.total_importe_gastado);
									dataSourceListadoDocumentoDetalle.read();
								}
							}
						},
						success: function()
						{
							UpdateMDL();
						}
					},
					botones:
					{
						aceptar:
						{
							idAceptar: '#BP_btnDialogPromptMediumActualizar',
							visible: true
						},
						cancelar:
						{
							idCancelar: '#BP_btnDialogPromptMediumCancelar'
						}
					}
				});
			});
			*/
		}
	}).data("kendoGrid");

	var _idEmpresaFondo = '{{rsFondoDetalle["fod_emp_id"]}}';
	var _fechaRecepcionFormat = '{{fechaRecepcionFormat}}';
	var _idTipoPago = '{{rsFondo["fon_ptp_id"]}}';
	var _idFormaPago = '{{rsFondo["fon_pfp_id"]}}';
	var _idTipoMoneda = '{{rsFondo["fon_tim_id"]}}';

	$('#RD_iptClaseDocumento').change(function () {

		hideForm();

		var _idTipoClasificacion = $(this).val();

		if (_idTipoClasificacion == 1) { // DOCUMENTOS FINANCIEROS
			ClsErrMDL('#RD_iptFechaRecepcion', true, true); // Limpiar errores del campo fecha de recepción
			SetValMDL('#RD_iptFechaRecepcion', _fechaRecepcionFormat, true); // Asignar fecha de recepción
			ClsDsblMDL('#RD_iptFechaRecepcion', false); // Habilitar el campo fecha recepcion
			ClsDsblMDL('#RD_iptTipoDocumento', false); // Habilitar el campo tipo documento

			$('#RD_iptTipoDocumento').change(function () {

				var _idTipoDocumento = $(this).val();

				if (_idTipoDocumento == 1) { // FACTURA ELECTRÓNICA
					clearFrm();
					clearAllErrorFrm();
					showFieldsFacturaElectronica();
				} else if (_idTipoDocumento == 2) { // FACTURA MANUAL
					clearFrm();
					clearAllErrorFrm();
					showFieldsFacturaManual();
				} else if (_idTipoDocumento == 3) { // FACTURA POR REGULARIZAR
					clearFrm();
					clearAllErrorFrm();
					showFieldsFacturaPorRegularizar();
				} else if (_idTipoDocumento == 11) { // RECIBO X HONORARIO ELECTRÓNICO
					clearFrm();
					clearAllErrorFrm();
					showFieldsReciboPorHonorarioElectronico();
				}
			});
		} else if (_idTipoClasificacion == 2) { // DOCUMENTOS INTERNOS
			ClsErrMDL('#RD_iptFechaRecepcion', true, true); // Limpiar errores del campo fecha de recepción
			SetValMDL('#RD_iptFechaRecepcion', _fechaRecepcionFormat, true); // Asignar fecha de recepción
			ClsDsblMDL('#RD_iptFechaRecepcion', false); // Habilitar el campo fecha recepcion
			ClsDsblMDL('#RD_iptTipoDocumento', false); // Habilitar el campo tipo documento

			$('#RD_iptTipoDocumento').change(function () {

				var _idTipoDocumento = $(this).val();

				if (_idTipoDocumento == 4) { // PLANILLA DE MOVILIDAD
					clearFrm();
					clearAllErrorFrm();
					showFieldsPlanillaGastosMovilidad();
				}
			});
		} else if (_idTipoClasificacion == 3) { // DOCUMENTOS DE SERVICIOS PÚBLICOS
			ClsErrMDL('#RD_iptFechaRecepcion', true, true); // Limpiar errores del campo fecha de recepción
			SetValMDL('#RD_iptFechaRecepcion', _fechaRecepcionFormat, true); // Asignar fecha de recepción
			ClsDsblMDL('#RD_iptFechaRecepcion', false); // Habilitar el campo fecha recepcion
			ClsDsblMDL('#RD_iptTipoDocumento', false); // Habilitar el campo tipo documento

			$('#RD_iptTipoDocumento').change(function () {

				var _idTipoDocumento = $(this).val();

				if (_idTipoDocumento == 5 || _idTipoDocumento == 6 || _idTipoDocumento == 7 || _idTipoDocumento == 8 || _idTipoDocumento == 9 || _idTipoDocumento == 10) {
					clearFrm();
					clearAllErrorFrm();
					showFieldsServiciosPublicos();
				}
			});
		} else if (_idTipoClasificacion == 4) { // DOCUMENTOS OTROS
			ClsErrMDL('#RD_iptFechaRecepcion', true, true); // Limpiar errores del campo fecha de recepción
			SetValMDL('#RD_iptFechaRecepcion', _fechaRecepcionFormat, true); // Asignar fecha de recepción
			ClsDsblMDL('#RD_iptFechaRecepcion', false); // Habilitar el campo fecha recepcion
			ClsDsblMDL('#RD_iptTipoDocumento', false); // Habilitar el campo tipo documento

			$('#RD_iptTipoDocumento').change(function () {

				var _idTipoDocumento = $(this).val();

				if (_idTipoDocumento == 13 || _idTipoDocumento == 14) { // FACTURA NO DOMICILIADA U OTROS
					clearFrm();
					clearAllErrorFrm();
					showFieldsFacturaNoDomiciliada();
				} else if (_idTipoDocumento == 19 || _idTipoDocumento == 20) { // PLANILLAS -TRIBUTOS
					clearFrm();
					clearAllErrorFrm();
					showFieldsPlanillasTributos();
				}
			});
		} else {
			hideForm();
		}
	});

	$('#RD_iptClaseDocumento').change(function () {

		var _idClaseDocumento = $(this).val();
		var _idFondoDetalle = {{idFondoDetalle}};

		$('#RD_iptTipoDocumento').load('/documentos/wsg/procesos-registro-documento/lista-tipo-documentos', {
			idClaseDocumento: _idClaseDocumento,
			idFondoDetalle: _idFondoDetalle
		}, function (response, status, xhr) {
			if (status == 'success') {
				SetValMDL('#RD_iptTipoDocumento', 0, false);
			}
		});
	});

	$('#RD_iptTipoDocumento').change(function () {

		var _idTipoDocumento = $(this).val();

		$('#RD_iptTipoMotivo').load('/documentos/wsg/procesos-registro-documento/lista-tipo-motivos', {
			idTipoDocumento: _idTipoDocumento
		}, function (response, status, xhr) {
			if (status == 'success') {
				SetValMDL('#RD_iptTipoMotivo', 0, false);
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
		change: function () {
			SetKdDtMDL('#RD_iptFechaRecepcion');
			ClsErrMDL('#RD_iptFechaRecepcion');
		},
		open: function (e) {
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
		change: function () {
			SetKdDtMDL('#RD_iptFechaEmision');
			ClsErrMDL('#RD_iptFechaEmision');
		},
		open: function (e) {
			ClsErrMDL('#RD_iptFechaEmision', true, true);
		}
	});

	var _RD_iptFechaEmision = $("#RD_iptFechaEmision").data("kendoDatePicker");

	$('#RD_iptFechaVencimiento').kendoDatePicker({
		culture: "es-PE",
		format: "dd/MM/yyyy",
		timeFormat: "HH:mm",
		weekNumber: true,
		label: {
            content: "F. Vencimiento",
            floating: true
        },
		change: function () {
			SetKdDtMDL('#RD_iptFechaVencimiento');
			ClsErrMDL('#RD_iptFechaVencimiento');
		},
		open: function (e) {
			ClsErrMDL('#RD_iptFechaVencimiento', true, true);
		}
	});

	var _RD_iptFechaVencimiento = $("#RD_iptFechaVencimiento").data("kendoDatePicker");

	$('#RD_iptMovilidadFechaGasto').kendoDatePicker({
		culture: "es-PE",
		format: "dd/MM/yyyy",
		timeFormat: "HH:mm",
		weekNumber: true,
		change: function () {
			SetKdDtMDL('#RD_iptMovilidadFechaGasto');
			ClsErrMDL('#RD_iptMovilidadFechaGasto');
		},
		open: function (e) {
			ClsErrMDL('#RD_iptMovilidadFechaGasto', true, true);
		}
	});

	var _RD_iptMovilidadFechaGasto = $("#RD_iptMovilidadFechaGasto").data("kendoDatePicker");

	// Búsqueda ruc;
	$('#RD_btnBuscarRuc').click(function (e) {
		e.preventDefault();
		buscarRuc();
	});

	// Búsqueda sunat;
	$('#RD_iptConsultarSunat').click(function (e) {
		e.preventDefault();
		consultarDocumentoSunat();
	});

	$('#RD_iptNumeroIdentidadRemitente').on('keydown', function (e) {
		if (e.which == 13) {
			buscarRuc();
		}
		if (e.which == 8 || e.which == 46) {
			resetInputsClientes();
		}
	});

	$('#RD_btnAgregarArchivo').click(function (e) {
		e.preventDefault();

		var _RD_iptTipoArchivo = $('#RD_iptTipoArchivo').val();
		var _RD_iptCodigoArchivo = $('#RD_iptCodigoArchivo').val();
		var _RD_iptComentarioArchivo = $('#RD_iptComentarioArchivo').val();
		var _RD_iptArchivoTmp = $("#RD_iptArchivoTmp").val();
		var _RD_iptArchivoNombreUpload = $("#RD_iptArchivoNombreUpload").val();
		var _RD_iptArchivoExtUpload = $("#RD_iptArchivoExtUpload").val();

		$.ajax({
			method: 'POST',
			url: '/documentos/wsg/procesos-registro-documento/agregar-archivo',
			data: {
				RD_iptTipoArchivo: _RD_iptTipoArchivo, 
				RD_iptCodigoArchivo: _RD_iptCodigoArchivo, 
				RD_iptComentarioArchivo: _RD_iptComentarioArchivo,
				RD_iptArchivoTmp : _RD_iptArchivoTmp,
				RD_iptArchivoNombreUpload : _RD_iptArchivoNombreUpload,
				RD_iptArchivoExtUpload : _RD_iptArchivoExtUpload
			}
		}).done(function (jsn) {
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

				$('#cntArchivosCargadosAdjuntarDocumento').load('/documentos/wsg/procesos-registro-documento/cargar-lista-archivos', {}, function (response, status, xhr) {
					if (status == 'success') {
						UpdateMDL();
					}
				});

				ClsErrMDL('#RD_iptTipoArchivo');
				RtrMDL('#RD_iptTipoArchivo');
				ClsErrMDL('#RD_iptCodigoArchivo');
				SetValMDL('#RD_iptCodigoArchivo', '');
				ClsErrMDL('#RD_iptComentarioArchivo');
				SetValMDL('#RD_iptComentarioArchivo', '');
			}
		});
	});

	$('#RD_btnAgregarGlosa').click(function (e) {
		e.preventDefault();

		var _RD_iptDescripcionGlosa = $('#RD_iptDescripcionGlosa').val();
		var _RD_iptMontoGlosa = $('#RD_iptMontoGlosa').val();

		$.ajax({
			method: 'POST',
			url: '/documentos/wsg/procesos-registro-documento/agregar-glosa',
			data: {
				RD_iptDescripcionGlosa: _RD_iptDescripcionGlosa,
				RD_iptMontoGlosa: _RD_iptMontoGlosa,
			}
		}).done(function (jsn) {
			if (jsn.status == 1) {
				console.log(jsn.error);
				if (jsn.error.RD_iptDescripcionGlosa !== undefined && jsn.error.RD_iptDescripcionGlosa != '') {
					SetErrMDL('#RD_iptDescripcionGlosa', false);
				}
				if (jsn.error.RD_iptMontoGlosa !== undefined && jsn.error.RD_iptMontoGlosa != '') {
					SetErrMDL('#RD_iptMontoGlosa', false);
				}
			} else if (jsn.status == 2) {
				$(".k-upload-files > li").remove();

				$('#cntGlosaAdjuntarDocumento').load('/documentos/wsg/procesos-registro-documento/cargar-lista-glosas', {}, function (response, status, xhr) {
					if (status == 'success') {
						UpdateMDL();
					}
				});

				ClsErrMDL('#RD_iptDescripcionGlosa');
				RtrMDL('#RD_iptDescripcionGlosa');
				ClsErrMDL('#RD_iptMontoGlosa');
				RtrMDL('#RD_iptMontoGlosa');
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
		select: function (e) {
			$.each(e.files, function (index, value) {
				if (value.extension != '.pdf' && value.extension != '.PDF' && value.extension != '.png' && value.extension != '.PNG' && value.extension != '.jpg' && value.extension != '.JPG' && value.extension != '.txt' && value.extension != '.TXT') {
					MainDialog({
						tipo: 'alert',
						titulo: 'Advertencia!',
						contenido: 'Solo se pueden adjuntar archivos con extensión .pdf, .png, .jpg o .txt',
						idDialog: '#BP_DialogAlert',
						botones: {
							aceptar: {
								idAceptar: '#BP_btnDialogAceptar',
								click: function () {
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
		success: function (e) {
			//$('#cntArchivosCargadosAdjuntarDocumento').load('/documentos/wsg/procesos-registro-documento/cargar-lista-archivos');
			
			if(e.XMLHttpRequest['response'] != ''){
				
				jsnFileName = JSON.parse(e.XMLHttpRequest['responseText']);
					
				$("#RD_iptArchivoTmp").val(jsnFileName['file']);
				$("#RD_iptArchivoNombreUpload").val(jsnFileName['nombre']);
				$("#RD_iptArchivoExtUpload").val(jsnFileName['extencion']);
				
			}
		}
	});
	
	function onRemove(e) {
        
       	var files = e.files;
        	
			$("#RD_iptArchivoTmp").val('');
			$("#RD_iptArchivoNombreUpload").val('');
			$("#RD_iptArchivoExtUpload").val('');
	    }

	$(document).on('click', '.RD_btnBorrarArchivo', function (e) {
		e.preventDefault();

		var _archivo = $(this).data('nombrearchivo');

		MainDialog({
			tipo: 'confirm',
			titulo: '¡Confirmar!',
			contenido: 'Esta por eliminar el archivo: .¿Desea procesar la acción?',
			idDialog: '#BP_DialogConfirm',
			botones: {
				aceptar: {
					idAceptar: '#BP_btnDialogConfirmar',
					click: function () {
						$.ajax({
							method: 'POST',
							url: '/documentos/wsg/procesos-registro-documento/borrar-archivo',
							data: {
								archivo: _archivo
							}
						}).done(function (jsn) {
							$('#cntArchivosCargadosAdjuntarDocumento').load('/documentos/wsg/procesos-registro-documento/cargar-lista-archivos');
						});
					}
				},
				cancelar: {
					idCancelar: '#BP_btnDialogCancelar'
				}
			}
		});
	});

	$(document).on('click', '.RD_btnBorrarGlosa', function (e) {
		e.preventDefault();

		var _glosa = $(this).data('codigoglosa');

		MainDialog({
			tipo: 'confirm',
			titulo: '¡Confirmar!',
			contenido: 'Esta por eliminar esta descripción. ¿Desea continuar?',
			idDialog: '#BP_DialogConfirm',
			botones: {
				aceptar: {
					idAceptar: '#BP_btnDialogConfirmar',
					click: function () {
						$.ajax({
							method: 'POST',
							url: '/documentos/wsg/procesos-registro-documento/borrar-glosa',
							data: {
								glosa: _glosa
							}
						}).done(function (jsn) {
							$('#cntGlosaAdjuntarDocumento').load('/documentos/wsg/procesos-registro-documento/cargar-lista-glosas');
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
		select: function (e) {
			$.each(e.files, function (index, value) {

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
								click: function () {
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
		success: function (e) {

			if (e.operation == 'upload') {
				$.ajax({
					method: 'POST',
					url: '/documentos/wsg/procesos-registro-documento/procesar-documento-cdr'
				}).done(function (response) {

					if (response.status == 2) {
						clearAllErrorFrm();

						if (response.code == 0) {
							SetValMDL('#RD_iptCodigoEstadoCdr', response.code);
							SetValMDL('#RD_iptEstadoCdr', response.description);
							$('#RD_iptEstadoCdr').css({
								'color': '#2EA40C',
								'font-weight': 'bold'
							});
						} else {
							SetValMDL('#RD_iptCodigoEstadoCdr', response.code);
							SetValMDL('#RD_iptEstadoCdr', response.description);
							$('#RD_iptEstadoCdr').css({
								'color': 'red',
								'font-weight': 'bold'
							});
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
									click: function () {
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

	var _idFondoDetalle = {{idFondoDetalle}};

	$("#RD_iptDocumentoXml").kendoUpload({
		async: {
			datos: {
				idDocumento: 10
			},
			saveUrl: "/documentos/wsg/procesos-registro-documento/cargar-documento-xml/",
			removeUrl: "/documentos/wsg/procesos-registro-documento/remover-documento-xml/",
			autoUpload: true
		},
		multiple: false,
		showFileList: true,
		localization: {
			select: "Seleccione xml"
		},
		select: function (e) {

			$.each(e.files, function (index, value) {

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
								click: function () {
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
		success: function (e) {

			var _idTipoDocumento = $('#RD_iptTipoDocumento').val();

			if (e.operation == 'upload') {
				$.ajax({
					method: 'POST',
					url: '/documentos/wsg/procesos-registro-documento/procesar-documento-xml',
					data: {
						idFondoDetalle: _idFondoDetalle,
						idTipoDocumento: _idTipoDocumento
					}
				}).done(function (jsn) {

					if (jsn.status == 2) {
						clearAllErrorFrm();

						var jsnDoc = jsn.documento;

						if (jsn.tipo_documento == 1) { // FACTURA ELECTRÓNICA
							$('#RD_iptJsonDocumento').val(JSON.stringify(jsnDoc));

							// Asignar valores a los campos
							SetValMDL('#RD_iptEmpresa', jsnDoc.cliente.id);
							SetValMDL('#RD_iptNombreDocumento', jsnDoc.file);
							SetValMDL('#RD_iptNumeroIdentidadRemitente', jsnDoc.emisor.ruc);
							SetValMDL('#RD_iptNombreRemitente', jsnDoc.emisor.razon_social);
							SetValMDL('#RD_iptDireccionRemitente', jsnDoc.emisor.direccion);
							SetValMDL('#RD_iptEstadoRemitente', jsnDoc.emisor.estado);
							SetValMDL('#RD_iptCondicionRemitente', jsnDoc.emisor.condicion);
							SetValMDL('#RD_iptSerieDocumento', jsnDoc.serie);
							SetValMDL('#RD_iptNumeroDocumento', jsnDoc.numero);
							SetValMDL('#RD_iptFechaEmision', jsnDoc.fecha_emision, true);
							_RD_iptFechaEmision.enable(false);
							if (jsnDoc.fecha_vencimiento !== undefined) {
								SetValMDL('#RD_iptFechaVencimiento', jsnDoc.fecha_vencimiento,
									true);
								_RD_iptFechaVencimiento.enable(false);
							} else {
								ClsDsblMDL('#RD_iptFechaVencimiento', false);
								_RD_iptFechaVencimiento.enable(true);
							}
							SetValMDL('#RD_iptTipoMoneda', jsnDoc.tipo_moneda);
							SetValMDL('#RD_iptImporte', jsnDoc.importe);

							// Activa campos
							ClsDsblMDL('#RD_iptDocumentoCdr',
							false); // Para habilitar el importe de CDR
							ClsDsblMDL('#RD_iptConsultarSunat', false);
							ClsDsblMDL('#RD_iptEstadoDocumento', false);
							ClsDsblMDL('#RD_iptEstadoCdr', false);
							ClsDsblMDL('#RD_iptContiene', false);
							ClsDsblMDL('#RD_iptObservacion', false);
							ClsDsblMDL('#RD_iptComplemento', false);
							ClsDsblMDL('#RD_iptComplementoValor', false);
							ClsDsblMDL('#RD_iptComplementoComentario', false);
							ClsDsblMDL('#RD_btnAgregarComplemento', false);
						} else if (jsn.tipo_documento == 11) { // RECIBO POR HONORARIO ELECTRÓNICO{
							$('#RD_iptJsonDocumento').val(JSON.stringify(jsnDoc));

							// Asignar valores a los campos
							SetValMDL('#RD_iptEmpresa', jsnDoc.cliente.id);
							SetValMDL('#RD_iptNombreDocumento', jsnDoc.file);
							SetValMDL('#RD_iptNumeroIdentidadRemitente', jsnDoc.emisor.ruc);
							SetValMDL('#RD_iptNombreRemitente', jsnDoc.emisor.razon_social);
							SetValMDL('#RD_iptDireccionRemitente', jsnDoc.emisor_direccion);
							SetValMDL('#RD_iptEstadoRemitente', jsnDoc.emisor.estado);
							SetValMDL('#RD_iptCondicionRemitente', jsnDoc.emisor.condicion);
							SetValMDL('#RD_iptSerieDocumento', jsnDoc.serie);
							SetValMDL('#RD_iptNumeroDocumento', jsnDoc.numero);
							SetValMDL('#RD_iptFechaEmision', jsnDoc.fecha_emision, true);
							_RD_iptFechaEmision.enable(false);
							ClsDsblMDL('#RD_iptFechaVencimiento', false);
							_RD_iptFechaVencimiento.enable(true);
							SetValMDL('#RD_iptReferencia', jsnDoc.concepto);
							SetValMDL('#RD_iptTipoMoneda', jsnDoc.tipo_moneda);
							SetValMDL('#RD_iptImporte', jsnDoc.sub_total);

							// Activar campos y botones
							ClsDsblMDL('#RD_btnVistaPrevia', false);
							ClsDsblMDL('#RD_iptConsultarSunat', false);
							ClsDsblMDL('#RD_iptEstadoDocumento', false);

							// Mostrar campos
							if (jsnDoc.tipo_moneda == 1) { // SOLES{
								if (jsnDoc.sub_total > 1500) {
									$('#RD_InfoEspacio2').fadeOut();
									$('#RD_InfoExoneracionRetencion').fadeIn();
								}
							} else { // DOLARES
								if (jsnDoc.sub_total_convertido_soles > 1500) {
									$('#RD_InfoEspacio2').fadeOut();
									$('#RD_InfoExoneracionRetencion').fadeIn();
								}
							}
						}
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
									click: function () {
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
				SetDsblMDL('#RD_iptConsultarSunat', false);
				SetDsblMDL('#RD_iptEstadoDocumento', false);
				SetDsblMDL('#RD_iptEstadoCdr', false);
				SetDsblMDL('#RD_iptContiene', false);
				SetDsblMDL('#RD_iptObservacion', false);
			}
		}
	});

	function buscarRuc() {
		var _ruc = $('#RD_iptNumeroIdentidadRemitente').val();

		$.ajax({
			method: 'POST',
			url: '/documentos/wsg/procesos-registro-documento/verificar-empresa',
			data: {
				ruc: _ruc
			}
		}).done(function (jsn) {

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
			data: {
				ruc: _ruc,
				tipoDocumento: _tipoDocumento,
				serie: _serie,
				correlativo: _correlativo,
				fechaEmision: _fechaEmision,
				importe: _importe
			}
		}).done(function (response) {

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
					$('#RD_iptEstadoDocumento').css({
						'color': '#2EA40C',
						'font-weight': 'bold'
					});
				} else {
					SetValMDL('#RD_iptCodigoEstadoDocumento', response.code);
					SetValMDL('#RD_iptEstadoDocumento', response.description);
					$('#RD_iptEstadoDocumento').css({
						'color': 'red',
						'font-weight': 'bold'
					});
				}

			} else if (response.status == 3) {
				$("#label_estadoDocumentoSunatManual").show();
				$("#label_estadoDocumentoSunatAutomatico").hide();
				$("#RD_iptEstadoDocumento").attr("type", "hidden");
				ClsErrMDL('#RD_iptEstadoDocumento', false);
				window.open("https://ww1.sunat.gob.pe/ol-ti-itconsverixml/ConsVeriXml.htm", "Validar XML SUNAT");
			}

		});
	}

	$("#codigoEstadoDocumentoManual").on("click", function () {
		var codigoEstadoDocumento = 1;
		if ($(this).is(":checked")) {
			var codigoEstadoDocumento = 1;
			ClsErrMDL('#RD_iptEstadoDocumento', false);
			SetValMDL('#RD_iptCodigoEstadoDocumento', 1);
			SetValMDL('#RD_iptEstadoDocumento', "ACEPTADO");
		} else {
			var codigoEstadoDocumento = 0;
			ClsErrMDL('#RD_iptEstadoDocumento', false);
			SetValMDL('#RD_iptCodigoEstadoDocumento', 0);
			SetValMDL('#RD_iptEstadoDocumento', "NO ACEPTADO");
		}

		$.ajax({
			method: 'POST',
			url: '/documentos/wsg/procesos-registro-documento/verificar-documento-manual',
			data: {
				codigoEstadoDocumento: codigoEstadoDocumento
			}
		}).done(function (response) {
			if (response.status == 1) {
				if (response.error.codigoEstadoDocumento !== undefined && response.error.codigoEstadoDocumento != '') {
					SetErrMDL('#RD_iptEstadoDocumento', false);
				}
			} else if (response.status == 2) {
				ClsErrMDL('#RD_iptEstadoDocumento', false);
				SetValMDL('#RD_iptCodigoEstadoDocumento', response.code);
				SetValMDL('#RD_iptEstadoDocumento', response.description);
				if (response.code == 1) {
					$('#label_estadoDocumentoSunatManual').css({
						'color': '#2EA40C',
						'font-weight': 'bold'
					});
				} else {
					$('#label_estadoDocumentoSunatManual').css({
						'color': 'red',
						'font-weight': 'bold'
					});
				}
			}
		});
	});

	function resetInputsClientes() {
		ClsErrMDL('#RD_iptNombreRemitente');
		SetValMDL('#RD_iptNombreRemitente', '');
		ClsErrMDL('#RD_iptDireccionRemitente');
		SetValMDL('#RD_iptDireccionRemitente', '');
		ClsErrMDL('#RD_iptEstadoRemitente');
		SetValMDL('#RD_iptEstadoRemitente', '');
		ClsErrMDL('#RD_iptCondicionRemitente');
		SetValMDL('#RD_iptCondicionRemitente', '');
	}

	// Limpia campos
	function clearFrm() {
		RtrMDL('#RD_iptNombreDocumento');
		RtrMDL('#RD_iptJsonDocumento');
		RtrMDL('#RD_iptNumeroIdentidadRemitente');
		RtrMDL('#RD_iptNombreRemitente');
		RtrMDL('#RD_iptDireccionRemitente');
		RtrMDL('#RD_iptEstadoRemitente');
		RtrMDL('#RD_iptCondicionRemitente');
		RtrMDL('#RD_iptSerieDocumento');
		RtrMDL('#RD_iptNumeroDocumento');
		RtrMDL('#RD_iptNumeroSuministroDocumento');
		RtrMDL('#RD_iptNumeroReciboDocumento');
		RtrMDL('#RD_iptFechaEmision', true);
		RtrMDL('#RD_iptFechaVencimiento', true);
		RtrMDL('#RD_ipPeriodoFacturacionDocumento');
		RtrMDL('#RD_iptReferencia');
		RtrMDL('#RD_iptTipoMoneda');
		RtrMDL('#RD_iptImporte');
		RtrMDL('#RD_iptPorcentajeIgv');
		RtrMDL('#RD_iptMontoPorcentajeIgv');
		RtrMDL('#RD_iptEstadoDocumento');
		RtrMDL('#RD_iptExoneracionRetencion');
		RtrMDL('#RD_iptEstadoCdr');
		RtrMDL('#RD_iptContiene');
		RtrMDL('#RD_iptPeriodoSemana');
		RtrMDL('#RD_iptObservacion');
		RtrMDL('#RD_iptComplemento');
		RtrMDL('#RD_iptComplementoValor');
		RtrMDL('#RD_iptComplementoComentario');
	}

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
		ClsErrMDL('#RD_iptNumeroSuministroDocumento', false);
		ClsErrMDL('#RD_iptNumeroReciboDocumento', false);
		ClsErrMDL('#RD_iptFechaEmision', true, true);
		ClsErrMDL('#RD_iptFechaVencimiento', true, true);
		ClsErrMDL('#RD_ipPeriodoFacturacionDocumento', false);
		ClsErrMDL('#RD_iptReferencia', false);
		ClsErrMDL('#RD_iptTipoMoneda', false);
		ClsErrMDL('#RD_iptImporte', false);
		ClsErrMDL('#RD_iptPorcentajeIgv', false);
		ClsErrMDL('#RD_iptMontoPorcentajeIgv', false);
		ClsErrMDL('#RD_iptTipoPago', false);
		ClsErrMDL('#RD_iptFormaPago', false);
		ClsErrMDL('#RD_iptEstadoDocumento', false);
		ClsErrMDL('#RD_iptEstadoCdr', false);
		ClsErrMDL('#RD_iptContiene', false);
		ClsErrMDL('#RD_iptPeriodoSemana', false);
		ClsErrMDL('#RD_iptObservacion', false);
		ClsErrMDL('#RD_iptComplemento', false);
		ClsErrMDL('#RD_iptComplementoValor', false);
		ClsErrMDL('#RD_iptComplementoComentario', false);
	}

	function showFieldsFacturaElectronica() {
		// Asigna valores
		SetValMDL('#RD_iptEmpresa', _idEmpresaFondo);
		SetValMDL('#RD_iptTipoPago', _idTipoPago);
		SetValMDL('#RD_iptFormaPago', _idFormaPago);
		SetValMDL('#RD_iptTipoMoneda', _idTipoMoneda);

		// Oculta espacios adicionales
		$('#RD_InfoEspacio').fadeOut();
		$('#RD_InfoEspacio2').fadeOut();
		$('#RD_InfoExoneracionRetencion').fadeOut();

		// Oculta campos
		$('#RD_InfoNumeroSuministroDocumento').fadeOut();
		$('#RD_InfoNumeroReciboDocumento').fadeOut();
		$('#RD_InfPeriodoFacturacionDocumento').fadeOut();
		$('#RD_InfoReferencia').fadeOut();
		$('#RD_InfoPorcentajeIgv').fadeOut();
		$('#RD_InfoMontoPorcentajeIgv').fadeOut();
		$('#RD_InfoGlosasFacturaManual').fadeOut();

		// Oculta campos detalle
		$('#RD_InfoMovilidadFechaGasto').fadeOut();
		$('#RD_InfoMovilidadDestino').fadeOut();
		$('#RD_InfoMovilidadMotivo').fadeOut();
		$('#RD_InfoMovilidadImporte').fadeOut();
		$('#RD_InfoBtnAgregarItem').fadeOut();
		$('#gridListadoDocumentoDetalle').fadeOut();

		// Muestra campos
		SetDsblMDL('#RD_iptEmpresa');
		$('#RD_InfoDocumento').fadeIn();
		$('#RD_InfoImportarXml').fadeIn();
		$('#RD_InfoImportarCdr').fadeIn();
		SetDsblMDL('#RD_iptDocumentoCdr', false);
		$('#RD_InfoBtnBuscarRuc').fadeIn();
		SetDsblMDL('#RD_btnBuscarRuc', false);
		$('#RD_InfoNumeroIdentidadRemitente').fadeIn();
		SetDsblMDL('#RD_iptNumeroIdentidadRemitente', false);
		$('#RD_InfoNombreRemitente').fadeIn();
		SetDsblMDL('#RD_iptNombreRemitente', false);
		$('#RD_InfoNombreRemitente').removeClass().addClass('mdl-cell mdl-cell--8-col');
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
		SetDsblMDL('#RD_iptConsultarSunat', false);
		$('#RD_InfoEstadoCdr').fadeIn();
		SetDsblMDL('#RD_iptEstadoCdr', false);
		$('#RD_InfoBtnVistaPrevia').fadeIn();
		SetDsblMDL('#RD_btnVistaPrevia', false);
		$('#RD_InfoContiene').fadeIn();
		SetDsblMDL('#RD_iptContiene', false);
		$('#RD_InfoObservacion').fadeIn();
		SetDsblMDL('#RD_iptObservacion', false);
		$('#RD_InfoObservacion').removeClass().addClass('mdl-cell mdl-cell--9-col');
		$('#RD_InfoComplementos').fadeIn();
		$('#RD_InfoArchivos').fadeIn();
		$('#RD_InfoComplementos').removeClass('mdl-cell--4-col').addClass('mdl-cell--6-col');
		$('#RD_InfoArchivos').removeClass('mdl-cell--4-col').addClass('mdl-cell--6-col');
	}

	function showFieldsFacturaManual() {
		// Asigna valores
		SetValMDL('#RD_iptEmpresa', _idEmpresaFondo);
		SetValMDL('#RD_iptTipoPago', _idTipoPago);
		SetValMDL('#RD_iptFormaPago', _idFormaPago);
		SetValMDL('#RD_iptTipoMoneda', _idTipoMoneda);

		// Oculta espacios adicionales
		$('#RD_InfoEspacio').fadeOut();
		$('#RD_InfoEspacio2').fadeOut();
		$('#RD_InfoExoneracionRetencion').fadeOut();

		// Oculta campos
		$('#RD_InfoImportarXml').fadeOut();
		$('#RD_InfoImportarCdr').fadeOut();
		$('#RD_InfoNumeroSuministroDocumento').fadeOut();
		$('#RD_InfoNumeroReciboDocumento').fadeOut();
		$('#RD_InfPeriodoFacturacionDocumento').fadeOut();
		$('#RD_InfoReferencia').fadeOut();
		$('#RD_InfoPorcentajeIgv').fadeOut();
		$('#RD_InfoMontoPorcentajeIgv').fadeOut();
		$('#RD_InfoBtnConsultarSunat').fadeOut();
		$('#RD_InfoEstadoDocumento').fadeOut();
		$('#RD_InfoEstadoCdr').fadeOut();
		$('#RD_InfoBtnVistaPrevia').fadeOut();
		// Oculta campos detalle
		$('#RD_InfoMovilidadFechaGasto').fadeOut();
		$('#RD_InfoMovilidadDestino').fadeOut();
		$('#RD_InfoMovilidadMotivo').fadeOut();
		$('#RD_InfoMovilidadImporte').fadeOut();
		$('#RD_InfoBtnAgregarItem').fadeOut();
		$('#gridListadoDocumentoDetalle').fadeOut();

		// Muestra
		SetDsblMDL('#RD_iptEmpresa');
		$('#RD_InfoDocumento').fadeIn();
		$('#RD_InfoBtnBuscarRuc').fadeIn();
		ClsDsblMDL('#RD_btnBuscarRuc', false);
		$('#RD_InfoNumeroIdentidadRemitente').fadeIn();
		ClsDsblMDL('#RD_iptNumeroIdentidadRemitente', false);
		$('#RD_InfoNombreRemitente').fadeIn();
		ClsDsblMDL('#RD_iptNombreRemitente', false);
		$('#RD_InfoNombreRemitente').removeClass().addClass('mdl-cell mdl-cell--8-col');
		SetReadOnlyMDL('#RD_iptNombreRemitente');
		$('#RD_InfoDireccionRemitente').fadeIn();
		ClsDsblMDL('#RD_iptDireccionRemitente', false);
		SetReadOnlyMDL('#RD_iptDireccionRemitente');
		$('#RD_InfoEstadoRemitente').fadeIn();
		ClsDsblMDL('#RD_iptEstadoRemitente', false);
		SetReadOnlyMDL('#RD_iptEstadoRemitente');
		$('#RD_InfoCondicionRemitente').fadeIn();
		ClsDsblMDL('#RD_iptCondicionRemitente', false);
		SetReadOnlyMDL('#RD_iptCondicionRemitente');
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
		ClsDsblMDL('#RD_iptImporte', false);
		$('#RD_InfoTipoPago').fadeIn();
		SetDsblMDL('#RD_iptTipoPago', false);
		$('#RD_InfoFormaPago').fadeIn();
		SetDsblMDL('#RD_iptFormaPago', false);
		$('#RD_InfoContiene').fadeIn();
		ClsDsblMDL('#RD_iptContiene', false);
		$('#RD_InfoObservacion').fadeIn();
		ClsDsblMDL('#RD_iptObservacion', false);
		$('#RD_InfoObservacion').removeClass().addClass('mdl-cell mdl-cell--9-col');
		$('#RD_InfoComplementos').fadeIn();
		$('#RD_InfoArchivos').fadeIn();
		$('#RD_InfoComplementos').removeClass('mdl-cell--6-col').addClass('mdl-cell--4-col');
		$('#RD_InfoArchivos').removeClass('mdl-cell--6-col').addClass('mdl-cell--4-col');
		$('#RD_InfoGlosasFacturaManual').fadeIn();
	}

	function showFieldsFacturaPorRegularizar() {
		// Asigna valores
		SetValMDL('#RD_iptEmpresa', _idEmpresaFondo);
		SetValMDL('#RD_iptTipoPago', _idTipoPago);
		SetValMDL('#RD_iptFormaPago', _idFormaPago);
		SetValMDL('#RD_iptTipoMoneda', _idTipoMoneda);

		// Oculta espacios adicionales
		$('#RD_InfoEspacio').fadeOut();
		$('#RD_InfoEspacio2').fadeOut();
		$('#RD_InfoExoneracionRetencion').fadeOut();

		// Oculta campos
		$('#RD_InfoImportarXml').fadeOut();
		$('#RD_InfoImportarCdr').fadeOut();
		$('#RD_InfoSerieDocumento').fadeOut();
		$('#RD_InfoNumeroDocumento').fadeOut();
		$('#RD_InfoNumeroSuministroDocumento').fadeOut();
		$('#RD_InfoNumeroReciboDocumento').fadeOut();
		$('#RD_InfoFechaEmision').fadeOut();
		$('#RD_InfoFechaVencimiento').fadeOut();
		$('#RD_InfPeriodoFacturacionDocumento').fadeOut();
		$('#RD_InfoReferencia').fadeOut();
		$('#RD_InfoPorcentajeIgv').fadeOut();
		$('#RD_InfoMontoPorcentajeIgv').fadeOut();
		$('#RD_InfoEstadoDocumento').fadeOut();
		$('#RD_InfoBtnConsultarSunat').fadeOut();
		$('#RD_InfoEstadoCdr').fadeOut();
		// Oculta campos detalle
		$('#RD_InfoMovilidadFechaGasto').fadeOut();
		$('#RD_InfoMovilidadDestino').fadeOut();
		$('#RD_InfoMovilidadMotivo').fadeOut();
		$('#RD_InfoMovilidadImporte').fadeOut();
		$('#RD_InfoBtnAgregarItem').fadeOut();
		$('#gridListadoDocumentoDetalle').fadeOut();
		$('#RD_InfoGlosasFacturaManual').fadeOut();

		// Muestra
		SetDsblMDL('#RD_iptEmpresa');
		$('#RD_InfoDocumento').fadeIn();
		$('#RD_InfoBtnBuscarRuc').fadeIn();
		ClsDsblMDL('#RD_btnBuscarRuc', false);
		$('#RD_InfoNumeroIdentidadRemitente').fadeIn();
		ClsDsblMDL('#RD_iptNumeroIdentidadRemitente', false);
		$('#RD_InfoNombreRemitente').fadeIn();
		ClsDsblMDL('#RD_iptNombreRemitente', false);
		SetReadOnlyMDL('#RD_iptNombreRemitente');
		$('#RD_InfoDireccionRemitente').fadeIn();
		ClsDsblMDL('#RD_iptDireccionRemitente', false);
		SetReadOnlyMDL('#RD_iptDireccionRemitente');
		$('#RD_InfoEstadoRemitente').fadeIn();
		ClsDsblMDL('#RD_iptEstadoRemitente', false);
		SetReadOnlyMDL('#RD_iptEstadoRemitente');
		$('#RD_InfoCondicionRemitente').fadeIn();
		ClsDsblMDL('#RD_iptCondicionRemitente', false);
		SetReadOnlyMDL('#RD_iptCondicionRemitente');
		$('#RD_InfoTipoMoneda').fadeIn();
		SetDsblMDL('#RD_iptTipoMoneda', false);
		$('#RD_InfoImporte').fadeIn();
		ClsDsblMDL('#RD_iptImporte', false);
		$('#RD_InfoTipoPago').fadeIn();
		SetDsblMDL('#RD_iptTipoPago', false);
		$('#RD_InfoFormaPago').fadeIn();
		SetDsblMDL('#RD_iptFormaPago', false);
		$('#RD_InfoContiene').fadeIn();
		ClsDsblMDL('#RD_iptContiene', false);
		$('#RD_InfoObservacion').fadeIn();
		ClsDsblMDL('#RD_iptObservacion', false);
		$('#RD_InfoObservacion').removeClass().addClass('mdl-cell mdl-cell--9-col');
		$('#RD_InfoComplementos').fadeIn();
		$('#RD_InfoArchivos').fadeIn();
		$('#RD_InfoComplementos').removeClass('mdl-cell--4-col').addClass('mdl-cell--6-col');
		$('#RD_InfoArchivos').removeClass('mdl-cell--4-col').addClass('mdl-cell--6-col');
	}

	function showFieldsPlanillaGastosMovilidad() {
		// Asigna valores
		SetValMDL('#RD_iptEmpresa', _idEmpresaFondo);
		SetValMDL('#RD_iptTipoPago', _idTipoPago);
		SetValMDL('#RD_iptFormaPago', _idFormaPago);
		SetValMDL('#RD_iptTipoMoneda', _idTipoMoneda);

		// Oculta espacios adicionales
		$('#RD_InfoEspacio').fadeOut();
		$('#RD_InfoEspacio2').fadeOut();
		$('#RD_InfoExoneracionRetencion').fadeOut();

		// Oculta campos
		$('#RD_InfoImportarXml').fadeOut();
		$('#RD_InfoImportarCdr').fadeOut();
		$('#RD_InfoBtnBuscarRuc').fadeOut();
		$('#RD_InfoNumeroIdentidadRemitente').fadeOut();
		$('#RD_InfoNombreRemitente').fadeOut();
		$('#RD_InfoDireccionRemitente').fadeOut();
		$('#RD_InfoEstadoRemitente').fadeOut();
		$('#RD_InfoCondicionRemitente').fadeOut();
		$('#RD_InfoSerieDocumento').fadeOut();
		$('#RD_InfoNumeroDocumento').fadeOut();
		$('#RD_InfoNumeroSuministroDocumento').fadeOut();
		$('#RD_InfoNumeroReciboDocumento').fadeOut();
		$('#RD_InfoFechaEmision').fadeOut();
		$('#RD_InfoFechaVencimiento').fadeOut();
		$('#RD_InfPeriodoFacturacionDocumento').fadeOut();
		$('#RD_InfoReferencia').fadeOut();
		$('#RD_InfoPorcentajeIgv').fadeOut();
		$('#RD_InfoMontoPorcentajeIgv').fadeOut();
		$('#RD_InfoEstadoDocumento').fadeOut();
		$('#RD_InfoBtnConsultarSunat').fadeOut();
		$('#RD_InfoEstadoCdr').fadeOut();
		$('#RD_InfoContiene').fadeOut();
		$('#RD_InfoObservacion').fadeOut();
		$('#RD_InfoGlosasFacturaManual').fadeOut();

		// Muestra
		SetDsblMDL('#RD_iptEmpresa');
		$('#RD_InfoDocumento').fadeIn();
		$('#RD_InfoTipoMoneda').fadeIn();
		SetDsblMDL('#RD_iptTipoMoneda', false);
		$('#RD_InfoImporte').fadeIn();
		ClsDsblMDL('#RD_iptImporte', false);
		$('#RD_InfoTipoPago').fadeIn();
		SetDsblMDL('#RD_iptTipoPago', false);
		$('#RD_InfoFormaPago').fadeIn();
		SetDsblMDL('#RD_iptFormaPago', false);

		// Muestra Detalle
		$('#RD_InfoMovilidadFechaGasto').fadeIn();
		$('#RD_InfoMovilidadDestino').fadeIn();
		$('#RD_InfoMovilidadMotivo').fadeIn();
		$('#RD_InfoMovilidadImporte').fadeIn();
		$('#RD_InfoBtnAgregarItem').fadeIn();
		$('#gridListadoDocumentoDetalle').fadeIn();

		// Anexos
		$('#RD_InfoComplementos').fadeIn();
		$('#RD_InfoArchivos').fadeIn();
		$('#RD_InfoComplementos').removeClass('mdl-cell--4-col').addClass('mdl-cell--6-col');
		$('#RD_InfoArchivos').removeClass('mdl-cell--4-col').addClass('mdl-cell--6-col');
	}

	function showFieldsServiciosPublicos() {
		// Asigna valores
		SetValMDL('#RD_iptEmpresa', _idEmpresaFondo);
		SetValMDL('#RD_iptTipoPago', _idTipoPago);
		SetValMDL('#RD_iptFormaPago', _idFormaPago);
		SetValMDL('#RD_iptTipoMoneda', _idTipoMoneda);

		// Oculta espacios adicionales
		$('#RD_InfoEspacio').fadeOut();
		$('#RD_InfoEspacio2').fadeOut();
		$('#RD_InfoExoneracionRetencion').fadeOut();

		// Oculta campos
		$('#RD_InfoImportarXml').fadeOut();
		$('#RD_InfoImportarCdr').fadeOut();
		$('#RD_InfoSerieDocumento').fadeOut();
		$('#RD_InfoNumeroDocumento').fadeOut();
		$('#RD_InfoPorcentajeIgv').fadeOut();
		$('#RD_InfoMontoPorcentajeIgv').fadeOut();
		$('#RD_InfoBtnConsultarSunat').fadeOut();
		$('#RD_InfoEstadoDocumento').fadeOut();
		$('#RD_InfoEstadoCdr').fadeOut();
		$('#RD_InfoBtnVistaPrevia').fadeOut();
		$('#RD_InfoContiene').fadeOut();
		$('#RD_InfoGlosasFacturaManual').fadeOut();

		// Oculta campos detalle
		$('#RD_InfoMovilidadFechaGasto').fadeOut();
		$('#RD_InfoMovilidadDestino').fadeOut();
		$('#RD_InfoMovilidadMotivo').fadeOut();
		$('#RD_InfoMovilidadImporte').fadeOut();
		$('#RD_InfoBtnAgregarItem').fadeOut();
		$('#gridListadoDocumentoDetalle').fadeOut();

		// Muestra
		$('#RD_InfoDocumento').fadeIn();
		$('#RD_InfoBtnBuscarRuc').fadeIn();
		ClsDsblMDL('#RD_btnBuscarRuc', false);
		$('#RD_InfoNumeroIdentidadRemitente').fadeIn();
		ClsDsblMDL('#RD_iptNumeroIdentidadRemitente', false);
		$('#RD_InfoNombreRemitente').fadeIn();
		ClsDsblMDL('#RD_iptNombreRemitente', false);
		$('#RD_InfoNombreRemitente').removeClass().addClass('mdl-cell mdl-cell--8-col');
		SetReadOnlyMDL('#RD_iptNombreRemitente');
		$('#RD_InfoDireccionRemitente').fadeIn();
		ClsDsblMDL('#RD_iptDireccionRemitente', false);
		SetReadOnlyMDL('#RD_iptDireccionRemitente');
		$('#RD_InfoEstadoRemitente').fadeIn();
		ClsDsblMDL('#RD_iptEstadoRemitente', false);
		SetReadOnlyMDL('#RD_iptEstadoRemitente');
		$('#RD_InfoCondicionRemitente').fadeIn();
		ClsDsblMDL('#RD_iptCondicionRemitente', false);
		SetReadOnlyMDL('#RD_iptCondicionRemitente');
		$('#RD_InfoNumeroSuministroDocumento').fadeIn();
		ClsDsblMDL('#RD_iptNumeroSuministroDocumento', false);
		$('#RD_InfoNumeroReciboDocumento').fadeIn();
		ClsDsblMDL('#RD_iptNumeroReciboDocumento', false);
		$('#RD_InfPeriodoFacturacionDocumento').fadeIn();
		ClsDsblMDL('#RD_ipPeriodoFacturacionDocumento', false);
		$('#RD_InfoReferencia').fadeIn();
		ClsDsblMDL('#RD_iptReferencia', false);
		$('#RD_InfoReferencia').removeClass().addClass('mdl-cell mdl-cell--9-col');
		$('#RD_InfoFechaEmision').fadeIn();
		ClsDsblMDL('#RD_iptFechaEmision', false);
		_RD_iptFechaEmision.enable(true);
		$('#RD_InfoFechaVencimiento').fadeIn();
		ClsDsblMDL('#RD_iptFechaVencimiento', false);
		_RD_iptFechaVencimiento.enable(true);
		$('#RD_InfoTipoMoneda').fadeIn();
		SetDsblMDL('#RD_iptTipoMoneda', false);
		$('#RD_InfoImporte').fadeIn();
		ClsDsblMDL('#RD_iptImporte', false);
		$('#RD_InfoTipoPago').fadeIn();
		SetDsblMDL('#RD_iptTipoPago', false);
		$('#RD_InfoFormaPago').fadeIn();
		SetDsblMDL('#RD_iptFormaPago', false);
		$('#RD_InfoObservacion').fadeIn();
		ClsDsblMDL('#RD_iptObservacion', false);
		$('#RD_InfoObservacion').removeClass().addClass('mdl-cell mdl-cell--12-col');
		$('#RD_InfoComplementos').fadeIn();
		$('#RD_InfoArchivos').fadeIn();
		$('#RD_InfoComplementos').removeClass('mdl-cell--4-col').addClass('mdl-cell--6-col');
		$('#RD_InfoArchivos').removeClass('mdl-cell--4-col').addClass('mdl-cell--6-col');
	}

	function showFieldsFacturaNoDomiciliada() {
		// Asigna valores
		SetValMDL('#RD_iptEmpresa', _idEmpresaFondo);
		SetValMDL('#RD_iptTipoPago', _idTipoPago);
		SetValMDL('#RD_iptFormaPago', _idFormaPago);
		SetValMDL('#RD_iptTipoMoneda', _idTipoMoneda);

		// Oculta espacios adicionales
		$('#RD_InfoEspacio').fadeOut();
		$('#RD_InfoEspacio2').fadeOut();
		$('#RD_InfoExoneracionRetencion').fadeOut();

		// Oculta campos
		$('#RD_InfoImportarXml').fadeOut();
		$('#RD_InfoImportarCdr').fadeOut();
		$('#RD_InfoSerieDocumento').fadeOut();
		$('#RD_InfoBtnBuscarRuc ').fadeOut();
		$('#RD_InfoDireccionRemitente').fadeOut();
		$('#RD_InfoEstadoRemitente').fadeOut();
		$('#RD_InfoCondicionRemitente').fadeOut();
		$('#RD_InfoNumeroSuministroDocumento').fadeOut();
		$('#RD_InfoNumeroReciboDocumento').fadeOut();
		$('#RD_InfPeriodoFacturacionDocumento').fadeOut();
		$('#RD_InfoBtnConsultarSunat').fadeOut();
		$('#RD_InfoEstadoDocumento').fadeOut();
		$('#RD_InfoEstadoCdr').fadeOut();
		$('#RD_InfoBtnVistaPrevia').fadeOut();
		$('#RD_InfoContiene').fadeOut();
		$('#RD_InfoGlosasFacturaManual').fadeOut();

		// Oculta campos detalle
		$('#RD_InfoMovilidadFechaGasto').fadeOut();
		$('#RD_InfoMovilidadDestino').fadeOut();
		$('#RD_InfoMovilidadMotivo').fadeOut();
		$('#RD_InfoMovilidadImporte').fadeOut();
		$('#RD_InfoBtnAgregarItem').fadeOut();
		$('#gridListadoDocumentoDetalle').fadeOut();

		// Muestra
		$('#RD_InfoDocumento').fadeIn();
		$('#RD_InfoNumeroIdentidadRemitente').fadeIn();
		ClsDsblMDL('#RD_iptNumeroIdentidadRemitente', false);
		$('#RD_InfoNombreRemitente').fadeIn();
		ClsDsblMDL('#RD_iptNombreRemitente', false);
		RemoveReadOnlyMDL('#RD_iptNombreRemitente');
		$('#RD_InfoNumeroDocumento').fadeIn();
		ClsDsblMDL('#RD_iptNumeroDocumento', false);
		$('#RD_InfoNombreRemitente').removeClass().addClass('mdl-cell mdl-cell--9-col');
		$('#RD_InfoReferencia').fadeIn();
		ClsDsblMDL('#RD_iptReferencia', false);
		$('#RD_InfoReferencia').removeClass().addClass('mdl-cell mdl-cell--3-col');
		$('#RD_InfoFechaEmision').fadeIn();
		ClsDsblMDL('#RD_iptFechaEmision', false);
		_RD_iptFechaEmision.enable(true);
		$('#RD_InfoFechaVencimiento').fadeIn();
		ClsDsblMDL('#RD_iptFechaVencimiento', false);
		_RD_iptFechaVencimiento.enable(true);
		$('#RD_InfoTipoMoneda').fadeIn();
		SetDsblMDL('#RD_iptTipoMoneda', false);
		$('#RD_InfoImporte').fadeIn();
		ClsDsblMDL('#RD_iptImporte', false);
		$('#RD_InfoPorcentajeIgv').fadeIn();
		ClsDsblMDL('#RD_iptPorcentajeIgv', false);
		$('#RD_InfoMontoPorcentajeIgv').fadeIn();
		ClsDsblMDL('#RD_iptMontoPorcentajeIgv', false);
		$('#RD_InfoTipoPago').fadeIn();
		SetDsblMDL('#RD_iptTipoPago', false);
		$('#RD_InfoFormaPago').fadeIn();
		SetDsblMDL('#RD_iptFormaPago', false);
		$('#RD_InfoObservacion').fadeIn();
		ClsDsblMDL('#RD_iptObservacion', false);
		$('#RD_InfoObservacion').removeClass().addClass('mdl-cell mdl-cell--6-col');
		$('#RD_InfoComplementos').fadeIn();
		$('#RD_InfoArchivos').fadeIn();
		$('#RD_InfoComplementos').removeClass('mdl-cell--4-col').addClass('mdl-cell--6-col');
		$('#RD_InfoArchivos').removeClass('mdl-cell--4-col').addClass('mdl-cell--6-col');
	}

	function showFieldsReciboPorHonorarioElectronico() {
		// Asigna valores
		SetValMDL('#RD_iptEmpresa', _idEmpresaFondo);
		SetValMDL('#RD_iptTipoPago', _idTipoPago);
		SetValMDL('#RD_iptFormaPago', _idFormaPago);
		SetValMDL('#RD_iptTipoMoneda', _idTipoMoneda);

		// Oculta campos
		$('#RD_InfoImportarCdr').fadeOut();
		$('#RD_InfoNumeroSuministroDocumento').fadeOut();
		$('#RD_InfoNumeroReciboDocumento').fadeOut();
		$('#RD_InfPeriodoFacturacionDocumento').fadeOut();
		$('#RD_InfoPorcentajeIgv').fadeOut();
		$('#RD_InfoMontoPorcentajeIgv').fadeOut();
		$('#RD_InfoEstadoCdr').fadeOut();
		$('#RD_InfoContiene').fadeOut();
		$('#RD_InfoGlosasFacturaManual').fadeOut();

		// Oculta campos detalle
		$('#RD_InfoMovilidadFechaGasto').fadeOut();
		$('#RD_InfoMovilidadDestino').fadeOut();
		$('#RD_InfoMovilidadMotivo').fadeOut();
		$('#RD_InfoMovilidadImporte').fadeOut();
		$('#RD_InfoBtnAgregarItem').fadeOut();
		$('#gridListadoDocumentoDetalle').fadeOut();

		// Muestra espacios adicionales
		$('#RD_InfoEspacio').fadeIn();

		// Muestra campos
		$('#RD_InfoDocumento').fadeIn();
		$('#RD_InfoImportarXml').fadeIn();
		$('#RD_InfoBtnBuscarRuc').fadeIn();
		SetDsblMDL('#RD_btnBuscarRuc', false);
		$('#RD_InfoNumeroIdentidadRemitente').fadeIn();
		SetDsblMDL('#RD_iptNumeroIdentidadRemitente', false);
		$('#RD_InfoNombreRemitente').fadeIn();
		SetDsblMDL('#RD_iptNombreRemitente', false);
		$('#RD_InfoNombreRemitente').removeClass().addClass('mdl-cell mdl-cell--8-col');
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
		$('#RD_InfoReferencia').fadeIn();
		SetDsblMDL('#RD_iptReferencia', false);
		$('#RD_InfoReferencia').removeClass().addClass('mdl-cell mdl-cell--12-col');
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
		SetDsblMDL('#RD_iptConsultarSunat', false);
		$('#RD_InfoBtnVistaPrevia').fadeIn();
		$('#RD_InfoObservacion').fadeIn();
		$('#RD_InfoObservacion').removeClass().addClass('mdl-cell mdl-cell--9-col');
		$('#RD_InfoComplementos').fadeIn();
		$('#RD_InfoArchivos').fadeIn();
		$('#RD_InfoComplementos').removeClass('mdl-cell--4-col').addClass('mdl-cell--6-col');
		$('#RD_InfoArchivos').removeClass('mdl-cell--4-col').addClass('mdl-cell--6-col');
	}

	function showFieldsPlanillasTributos() {
		// Asigna valores
		SetValMDL('#RD_iptEmpresa', _idEmpresaFondo);
		SetValMDL('#RD_iptTipoPago', _idTipoPago);
		SetValMDL('#RD_iptFormaPago', _idFormaPago);
		SetValMDL('#RD_iptTipoMoneda', _idTipoMoneda);

		// Oculta espacios adicionales
		$('#RD_InfoEspacio').fadeOut();
		$('#RD_InfoEspacio2').fadeOut();
		$('#RD_InfoExoneracionRetencion').fadeOut();

		// Oculta campos
		$('#RD_InfoImportarXml').fadeOut();
		$('#RD_InfoImportarCdr').fadeOut();
		$('#RD_InfoTipoNotaCredito').fadeOut();
		$('#RD_InfoSerieDocumento').fadeOut();
		$('#RD_InfoNumeroDocumento').fadeOut();
		$('#RD_InfoBtnBuscarRuc ').fadeOut();
		$('#RD_InfoNumeroIdentidadRemitente').fadeOut();
		$('#RD_InfoNombreRemitente').fadeOut();
		$('#RD_InfoDireccionRemitente').fadeOut();
		$('#RD_InfoEstadoRemitente').fadeOut();
		$('#RD_InfoCondicionRemitente').fadeOut();
		$('#RD_InfoNumeroSuministroDocumento').fadeOut();
		$('#RD_InfoNumeroReciboDocumento').fadeOut();
		$('#RD_InfPeriodoFacturacionDocumento').fadeOut();
		$('#RD_InfoPorcentajeIgv').fadeOut();
		$('#RD_InfoMontoPorcentajeIgv').fadeOut();
		$('#RD_InfoTipoPago').fadeOut();
		$('#RD_InfoBtnConsultarSunat').fadeOut();
		$('#RD_InfoEstadoDocumento').fadeOut();
		$('#RD_InfoEstadoCdr').fadeOut();
		$('#RD_InfoBtnVistaPrevia').fadeOut();
		$('#RD_InfoContiene').fadeOut();
		$('#RD_InfoGlosasFacturaManual').fadeOut();

		// Muestra
		$('#RD_InfoDocumento').fadeIn();
		$('#RD_InfoTipoMotivo').fadeIn();
		ClsDsblMDL('#RD_iptTipoMotivo', false);
		$('#RD_InfoReferencia').fadeIn();
		ClsDsblMDL('#RD_iptReferencia', false);
		$('#RD_InfoReferencia').removeClass().addClass('mdl-cell mdl-cell--3-col');
		$('#RD_InfoFechaEmision').fadeIn();
		ClsDsblMDL('#RD_iptFechaEmision', false);
		_RD_iptFechaEmision.enable(true);
		$('#RD_InfoFechaVencimiento').fadeIn();
		ClsDsblMDL('#RD_iptFechaVencimiento', false);
		_RD_iptFechaVencimiento.enable(true);
		$('#RD_InfoTipoMoneda').fadeIn();
		SetDsblMDL('#RD_iptTipoMoneda', false);
		$('#RD_InfoImporte').fadeIn();
		ClsDsblMDL('#RD_iptImporte', false);
		$('#RD_InfoTipoPago').fadeIn();
		SetDsblMDL('#RD_iptTipoPago', false);
		$('#RD_InfoFormaPago').fadeIn();
		SetDsblMDL('#RD_iptFormaPago', false);
		$('#RD_InfoObservacion').fadeIn();
		ClsDsblMDL('#RD_iptObservacion', false);
		$('#RD_InfoObservacion').removeClass().addClass('mdl-cell mdl-cell--12-col');
		$('#RD_InfoComplementos').fadeIn();
		$('#RD_InfoArchivos').fadeIn();
		$('#RD_InfoComplementos').removeClass('mdl-cell--4-col').addClass('mdl-cell--6-col');
		$('#RD_InfoArchivos').removeClass('mdl-cell--4-col').addClass('mdl-cell--6-col');
	}

	function hideForm() {
		$('#RD_InfoDocumento').fadeOut();
		$('#RD_InfoComplementos').fadeOut();
		$('#RD_InfoArchivos').fadeOut();
	}

	$('#RD_btnAgregarItem').click(function (e) {
		e.preventDefault();

		var _RD_iptMovilidadFechaGasto = $('#RD_iptMovilidadFechaGasto').val();
		var _RD_iptMovilidadMotivo = $('#RD_iptMovilidadMotivo').val();
		var _RD_iptMovilidadDestino = $('#RD_iptMovilidadDestino').val();
		var _RD_iptMovilidadImporte = $('#RD_iptMovilidadImporte').val();

		$.ajax({
			method: 'POST',
			url: '/documentos/wsg/procesos-registro-documento/agregar-item-documento',
			data: {
				RD_iptMovilidadFechaGasto: _RD_iptMovilidadFechaGasto,
				RD_iptMovilidadMotivo: _RD_iptMovilidadMotivo,
				RD_iptMovilidadDestino: _RD_iptMovilidadDestino,
				RD_iptMovilidadImporte: _RD_iptMovilidadImporte
			}
		}).done(function (jsn) {
			var rsp = $.parseJSON(jsn);

			if (rsp.status == 2) {
				var dataMsjAgregarItem = {
					message: 'El item ha sido Agregado correctamente!'
				};
				var mainSnackBarContainer = document.querySelector('#BP_MainSnackBar');

				mainSnackBarContainer.MaterialSnackbar.showSnackbar(dataMsjAgregarItem);

				// Limpia campos
				RtrMDL('#RD_iptMovilidadFechaGasto', false);
				RtrMDL('#RD_iptMovilidadDestino', false);
				RtrMDL('#RD_iptMovilidadMotivo', false);
				RtrMDL('#RD_iptMovilidadImporte', false);

				// Asignar valor
				SetValMDL('#RD_iptImporte', rsp.total_importe_gastado);

				dataSourceListadoDocumentoDetalle.read();
			} else if (rsp.status == 1) {
				if (rsp.error.RD_iptMovilidadFechaGasto !== undefined && rsp.error.RD_iptMovilidadFechaGasto != '') {
					SetErrMDL('#RD_iptMovilidadFechaGasto', false);
				}
				if (rsp.error.RD_iptMovilidadMotivo !== undefined && rsp.error.RD_iptMovilidadMotivo != '') {
					SetErrMDL('#RD_iptMovilidadMotivo', false);
				}
				if (rsp.error.RD_iptMovilidadDestino !== undefined && rsp.error.RD_iptMovilidadDestino != '') {
					SetErrMDL('#RD_iptMovilidadDestino', false);
				}
				if (rsp.error.RD_iptMovilidadImporte !== undefined && rsp.error.RD_iptMovilidadImporte != '') {
					SetErrMDL('#RD_iptMovilidadImporte', false);
				}
				if (rsp.error.RD_iptMovilidadImporteTope !== undefined && rsp.error.RD_iptMovilidadImporteTope != '') {
					alert('El importe total por dia no puede pasar los 37.2 soles');
				}
			}
		});
	});

	$('#RD_btnLimpiarItems').click(function (e) {
		e.preventDefault();

		MainDialog({
			tipo: 'confirm',
			titulo: 'Advertencia!',
			contenido: '¿Desea limpiar todos los items de la planilla?.',
			idDialog: '#BP_DialogConfirm',
			botones: {
				aceptar: {
					idAceptar: '#BP_btnDialogConfirmar',
					visible: true,
					click: function () {
						$.ajax({
							//method: 'POST',
							url: '/documentos/wsg/procesos-registro-documento/quitar-items-documento'
						}).done(function (jsn) {
							dataSourceListadoDocumentoDetalle.read();
						});
					}
				},
				cancelar: {
					idCancelar: '#BP_btnDialogCancelar'
				}
			}
		});
	});
</script>