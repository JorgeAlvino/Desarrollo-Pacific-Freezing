<form class="mdl-grid" name="frm" id="RD_frmDocumento"
	action="/documentos/wsg/procesos-registro-documento/guardar-documento" method="post">

	<div
		class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
		<div class="mdl-grid">

			<div class="mdl-cell mdl-cell--2-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
					<select class="mdl-textfield__input" name="RD_iptClaseDocumento" id="RD_iptClaseDocumento">
						<option value="0">Seleccione...</option>
						{% for clase in rsClasesDocumento %}
						<option value="{{ clase['cdo_id'] }}">{{ clase['cdo_nombre'] }}</option>
						{% endfor %}
					</select>
					<label class="mdl-textfield__label" for="RD_iptClaseDocumento">Clasificación de documento</label>
					<span class="mdl-textfield__error">Seleccione una opción</span>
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
					<span class="mdl-textfield__error">Seleccione una opción</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--2-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label" style="padding: 0;">
					<input class="" name="RD_iptFechaRecepcion" id="RD_iptFechaRecepcion"
						type="text" value="{{ fechaRecepcionFormat }}">
					<span class="mdl-textfield__error">Ingrese la fecha</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--2-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
					<select class="mdl-textfield__input" name="RD_iptEmpresa" id="RD_iptEmpresa" disabled>
						<option value="0">Seleccione...</option>
						{% for empresa in rsEmpresasEntornoTrabajo %}
						<option value="{{ empresa['emp_id'] }}" {% if EmpresaActual[0] == empresa['emp_id'] %} selected="selected" {% endif %}>{{ empresa['emp_nombre'] }}</option>
						{% endfor %}
					</select>
					<label class="mdl-textfield__label" for="RD_iptEmpresa">Empresa</label>
					<span class="mdl-textfield__error">Seleccione una opción</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--2-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
					<select class="mdl-textfield__input" name="RD_iptEmpresaArea" id="RD_iptEmpresaArea">
						<option value="0">Seleccione...</option>
						{% for area in rsEmpresaAreas %}
						<option value="{{ area['id'] }}" {% if personaEmpresaArea['ema_id'] == area['id'] %}
							selected="selected" {% endif %}>{{ area['nombre'] }}</option>
						{% endfor %}
					</select>
					<label class="mdl-textfield__label" for="RD_iptEmpresaArea">Área</label>
					<span class="mdl-textfield__error">Seleccione una opción</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--2-col hidden">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
					<select class="mdl-textfield__input" name="RD_iptLocalidad" id="RD_iptLocalidad">
						<option value="0">Seleccione...</option>
						{% for rsLocalidad in rsLocalidades %}
						<option value="{{ rsLocalidad['loc_id'] }}" {% if LocalidadActual[0] == rsLocalidad['loc_id'] %}
							selected="selected" {% endif %}>{{ rsLocalidad['loc_nombre'] }}</option>
						{% endfor %}
					</select>
					<label class="mdl-textfield__label" for="RD_iptLocalidad">Localidad</label>
					<span class="mdl-textfield__error">Seleccione una opción</span>
				</div>
			</div>

		</div>
	</div>

	<div class="mdl-cell mdl-cell--8-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp"
		id="RD_InfoDocumento" style="display: none;">
		<div class="mdl-grid">

			<div class="mdl-cell mdl-cell--6-col" id="RD_InfoImportarXml" style="display: none;">
				<label for="RD_iptDocumentoXml" class="ui fluid primary icon button looping pulsating transition">
					<i class="file code icon"></i>
					Seleccione Xml
				</label>
				<input name="RD_iptDocumentoXml" id="RD_iptDocumentoXml" type="file" class="ui invisible error file input"/>
				<input type="hidden" name="RD_iptNombreDocumento" id="RD_iptNombreDocumento" value="" />
				<input type="hidden" name="RD_iptJsonDocumento" id="RD_iptJsonDocumento" value="" />
			</div>

			<div class="mdl-cell mdl-cell--6-col" id="RD_InfoImportarCdr" style="display: none;">
				<label for="RD_iptDocumentoCdr" class="ui fluid icon button">
					<i class="file icon"></i>
					Seleccione Cdr
				</label>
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

			<div class="mdl-cell mdl-cell--1-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-typography--text-left mdl-cell--middle"
				id="RD_InfoBtnBuscarRuc" style="display: none;">
				<button type="submit" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored"
					id="RD_btnBuscarRuc"><i class="material-icons">search</i></button>
			</div>

			<div class="mdl-cell mdl-cell--3-col" id="RD_InfoNumeroIdentidadRemitente" style="display: none;">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
					<input class="mdl-textfield__input" name="RD_iptNumeroIdentidadRemitente"
						id="RD_iptNumeroIdentidadRemitente" type="text">
					<label class="mdl-textfield__label" for="RD_iptNumeroIdentidadRemitente">DNI/RUC Remitente</label>
					<span class="mdl-textfield__error">Ingrese el documento de identidad</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--8-col" id="RD_InfoNombreRemitente" style="display: none;">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
					<input class="mdl-textfield__input" name="RD_iptNombreRemitente" id="RD_iptNombreRemitente"
						type="text" readonly>
					<label class="mdl-textfield__label" for="RD_iptNombreRemitente">Persona/Empresa</label>
					<span class="mdl-textfield__error">Ingrese la razón social</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--8-col" id="RD_InfoDireccionRemitente" style="display: none;">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
					<input class="mdl-textfield__input" name="RD_iptDireccionRemitente" id="RD_iptDireccionRemitente"
						type="text" readonly>
					<label class="mdl-textfield__label" for="RD_iptDireccionRemitente">Dirección Persona/Empresa</label>
					<span class="mdl-textfield__error">Ingrese la dirección</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--2-col" id="RD_InfoEstadoRemitente" style="display: none;">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
					<input class="mdl-textfield__input" name="RD_iptEstadoRemitente" id="RD_iptEstadoRemitente"
						type="text" readonly>
					<label class="mdl-textfield__label" for="RD_iptEstadoRemitente">Estado</label>
					<span class="mdl-textfield__error">Ingrese el estado</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--2-col" id="RD_InfoCondicionRemitente" style="display: none;">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
					<input class="mdl-textfield__input" name="RD_iptCondicionRemitente" id="RD_iptCondicionRemitente"
						type="text" readonly>
					<label class="mdl-textfield__label" for="RD_iptCondicionRemitente">Condición</label>
					<span class="mdl-textfield__error">Ingrese la condición</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--3-col" id="RD_InfoTipoNotaCredito" style="display: none;">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
					<select class="mdl-textfield__input" name="RD_iptTipoNotaCredito" id="RD_iptTipoNotaCredito">
						<option value="0">Seleccione...</option>
						{% for tiponotacredito in rsFctTiposNotaCredito %}
						<option value="{{ tiponotacredito['tnc_id'] }}">{{ tiponotacredito['tnc_descripcion'] }}
						</option>
						{% endfor %}
					</select>
					<label class="mdl-textfield__label" for="RD_iptTipoNotaCredito">Tipo nota de crédito</label>
					<span class="mdl-textfield__error">Seleccione una opción</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--3-col" id="RD_InfoTipoNotaDebito" style="display: none;">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
					<select class="mdl-textfield__input" name="RD_iptTipoNotaDebito" id="RD_iptTipoNotaDebito">
						<option value="0">Seleccione...</option>
						{% for tiponotadebito in rsFctTiposNotaDebito %}
						<option value="{{ tiponotadebito['tnd_id'] }}">{{ tiponotadebito['tnd_descripcion'] }}</option>
						{% endfor %}
					</select>
					<label class="mdl-textfield__label" for="RD_iptTipoNotaDebito">Tipo nota de débito</label>
					<span class="mdl-textfield__error">Seleccione una opción</span>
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

			<div class="mdl-cell mdl-cell--3-col" id="RD_InfoNumeroSuministroDocumento" style="display: none;">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
					<input class="mdl-textfield__input" name="RD_iptNumeroSuministroDocumento"
						id="RD_iptNumeroSuministroDocumento" type="text">
					<label class="mdl-textfield__label" for="RD_iptNumeroSuministroDocumento">Número Suministro</label>
					<span class="mdl-textfield__error">Ingrese el nro. suministro</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--3-col" id="RD_InfoNumeroReciboDocumento" style="display: none;">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
					<input class="mdl-textfield__input" name="RD_iptNumeroReciboDocumento"
						id="RD_iptNumeroReciboDocumento" type="text">
					<label class="mdl-textfield__label" for="RD_iptNumeroReciboDocumento">Número
						recibo/solicitud</label>
					<span class="mdl-textfield__error">Ingrese el nro. recibo</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--3-col" id="RD_InfoCodigoCdaDocumento" style="display: none;">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
					<input class="mdl-textfield__input" name="RD_iptCodigoCdaDocumento" id="RD_iptCodigoCdaDocumento"
						type="text">
					<label class="mdl-textfield__label" for="RD_iptCodigoCdaDocumento">Código CDA</label>
					<span class="mdl-textfield__error">Ingrese el codigo CDA</span>
				</div>
			</div>
		
			<div class="mdl-cell mdl-cell--3-col" id="RD_InfoFechaEmision" style="display: none;">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label " style="padding: 0;">
					<input class="" name="RD_iptFechaEmision" id="RD_iptFechaEmision" type="text" />
					<span class="mdl-textfield__error">Ingrese la fecha</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--3-col" id="RD_InfoFechaVencimiento" style="display: none;">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label" style="padding: 0;">
					<input class="" name="RD_iptFechaVencimiento" id="RD_iptFechaVencimiento" type="text">
					<span class="mdl-textfield__error">Ingrese la fecha</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--3-col" id="RD_InfPeriodoFacturacionDocumento" style="display: none;">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
					<input class="mdl-textfield__input" name="RD_ipPeriodoFacturacionDocumento"
						id="RD_ipPeriodoFacturacionDocumento" type="text">
					<label class="mdl-textfield__label" for="RD_ipPeriodoFacturacionDocumento">Periodo
						facturación</label>
					<span class="mdl-textfield__error">Ingrese el periodo</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--3-col" id="RD_InfoNumeroSuceDocumento" style="display: none;">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
					<input class="mdl-textfield__input" name="RD_ipNumeroSuceDocumento" id="RD_ipNumeroSuceDocumento"
						type="text">
					<label class="mdl-textfield__label" for="RD_ipNumeroSuceDocumento">Número Suce</label>
					<span class="mdl-textfield__error">Ingrese el nro. suce</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--9-col" id="RD_InfoReferencia" style="display: none;">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
					<textarea class="mdl-textfield__input" type="text" rows="1" name="RD_iptReferencia"
						id="RD_iptReferencia"></textarea>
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
					<input class="mdl-textfield__input" name="RD_iptImporte" id="RD_iptImporte" type="number" step="any"
						min="0">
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
					<input class="mdl-textfield__input" name="RD_iptMontoPorcentajeIgv" id="RD_iptMontoPorcentajeIgv"
						type="text">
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
						{% for formapago in rsDcnFormaPago %}
						<option value="{{ formapago['dfp_id'] }}" {% if formapago['dfp_id']==2 %} selected {% endif %}>
							{{ formapago['dfp_nombre'] }}
						</option>
						{% endfor %}
					</select>
					<label class="mdl-textfield__label" for="RD_iptFormaPago">Forma pago</label>
					<span class="mdl-textfield__error">Seleccione una opción</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--2-col" id="RD_InfoEstadoDocumento" style="display: none;">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
					<input type="hidden" name="RD_iptCodigoEstadoDocumento" id="RD_iptCodigoEstadoDocumento">
					<input class="mdl-textfield__input" name="RD_iptEstadoDocumento" id="RD_iptEstadoDocumento"
						type="text" readonly>
					<label id="label_estadoDocumentoSunatAutomatico" class="mdl-textfield__label"
						for="RD_iptEstadoDocumento">Estado Sunat</label>
					<label id="label_estadoDocumentoSunatManual">
						<input type="checkbox" value="1" id="codigoEstadoDocumentoManual">
						Validado manualmente
					</label>
					<span class="mdl-textfield__error">Consulte a SUNAT / Se requiere CDR</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--1-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-typography--text-left mdl-cell--middle"
				id="RD_InfoBtnConsultarSunat" style="display: none;">
				<button type="submit" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored"
					id="RD_iptConsultarSunat"><i class="material-icons">search</i></button>
			</div>

			{# Este campo sirve para hacer espacio #}
			<div class="mdl-cell mdl-cell--7-col" id="RD_InfoEspacio2" style="display: none;">
				<input type="hidden" id="RD_iptEspacio2" value="" />
			</div>

			<div class="mdl-cell mdl-cell--7-col" id="RD_InfoExoneracionRetencion" style="display: none;">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
					<label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="RD_iptExoneracionRetencion">
						<input type="checkbox" name="RD_iptExoneracionRetencion" id="RD_iptExoneracionRetencion"
							class="mdl-checkbox__input" value="1">
						<span class="mdl-checkbox__label">¿Este documento presenta una exoneración de la
							retención?</span>
						<span class="mdl-textfield__error">Seleccione la opción</span>
					</label>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--7-col" id="RD_InfoEstadoCdr" style="display: none;">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
					<input type="hidden" name="RD_iptCodigoEstadoCdr" id="RD_iptCodigoEstadoCdr">
					<input class="mdl-textfield__input" name="RD_iptEstadoCdr" id="RD_iptEstadoCdr" type="text"
						readonly>
					<label class="mdl-textfield__label" for="RD_iptEstadoCdr">Estado Cdr</label>
					<span class="mdl-textfield__error">Consulte Cdr</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-typography--text-right mdl-cell--middle"
				id="RD_InfoBtnVistaPrevia" style="display: none;">
				<button id="RD_btnVistaPrevia" type="button"
					class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"
					disabled><i class="material-icons">remove_red_eye</i> Previo</button>
			</div>

			<div class="mdl-cell mdl-cell--3-col" id="RD_InfoContiene" style="display: none;">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
					<select class="mdl-textfield__input" name="RD_iptContiene" id="RD_iptContiene">
						<option value="0">Seleccione...</option>
						<option value="1">Ninguno</option>
						<option value="2">Letra</option>
						<option value="3">Factura negociable</option>
					</select>
					<label class="mdl-textfield__label" for="RD_iptContiene">Es</label>
					<span class="mdl-textfield__error">Seleccione una opción</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--3-col" id="RD_InfoSemanaProgramacion" style="display: none;">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
					<select class="mdl-textfield__input" name="RD_iptPeriodoSemana" id="RD_iptPeriodoSemana"
						{% if tipoUsuario == 6 or rsDcnDocumento['dcu_fod_id'] != '' %} disabled {% endif %}>
						<option value="0">Seleccione...</option>
						{% for itemPeriodoSemana in rsPeriodoSemanaIsoRestantes %}
						<option value="{{ itemPeriodoSemana['pdi_id'] }}"
							{% if rsDcnDocumento['dcu_pdi_id'] == itemPeriodoSemana['pdi_id'] %} selected="selected"
							{% endif %}
							{% if rsDcnDocumento['dcu_semana_vencimiento_format'] == itemPeriodoSemana['pdi_numero'] %}
							style="color: red;" title="Semana de programación según fecha de vencimiento" {% endif %}>
							Semana {{ itemPeriodoSemana['pdi_numero'] }}
							({{ itemPeriodoSemana['pdi_fecha_inicio_format'] }} -
							{{ itemPeriodoSemana['pdi_fecha_fin_format'] }})</option>
						{% endfor %}
					</select>
					<label class="mdl-textfield__label" for="RD_iptPeriodoSemana">Semana de programación</label>
					<span class="mdl-textfield__error">Seleccione una semana</span>
				</div>
			</div>
			<!--Feacha de vencimiento para la orden-->
			<div class="mdl-cell mdl-cell--3-col" id="RD_InfoFechaVencimientoOrden" style="display: none;">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label" style="padding:0;">
					<input class="" name="RD_iptFechaVencimientoOrden"
						id="RD_iptFechaVencimientoOrden" type="text">
					<span class="mdl-textfield__error">Ingrese la fecha de orden</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-typography--text-left mdl-cell--middle"
				id="RD_InfoBtnBuscarSemana" style="display: none;">
				<button type="submit" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored"
					id="RD_btnBuscarSemana"><i class="blue calendar outline icon"></i><i
						class="blue search icon"></i></button>
			</div>

			<div class="mdl-cell mdl-cell--3-col" id="RD_InfoSemPro" style="display: none;">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
					<input class="mdl-textfield__input" name="RD_iptSemPro" id="RD_iptSemPro" type="text">
					<label class="mdl-textfield__label" for="RD_iptSemPro">Semana de Programación</label>
					<span class="mdl-textfield__error">Ingresar fecha para buscar</span>
				</div>
			</div>


			<div class="mdl-cell mdl-cell--6-col" id="RD_InfoObservacion" style="display: none;">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
					<textarea class="mdl-textfield__input" type="text" rows="1" name="RD_iptObservacion"
						id="RD_iptObservacion"></textarea>
					<label class="mdl-textfield__label" for="RD_iptObservacion">Observaciones</label>
					<span class="mdl-textfield__error">Ingrese la observación</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--3-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
					<div class="ui labels">
						<a  id="searchCCSO" class="ui label basic grey icon" data-tooltip="Consultar SSCO con el ruc ingresado" data-inverted="" data-variation="tiny grey"><i class="search icon"></i></a>
						<div id="labelSSCO" class="ui basic grey label"> SSCO <div class="detail">---</div></div>
					</div>
					
				</div>
			</div>
			
			<!-- AGREGADO-->
			{% if validDocNuevo == 1 %}
			<div class="mdl-cell mdl-cell--1-col" id="RD_InfoBloqueo" >
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
					<label class="mdl-checkbox mdl-js-checkbox" for="RD_iptBloqueo" style="width: 150px" id="RD_iptBloqueoTool">
						<input type="checkbox" name="RD_iptBloqueo" id="RD_iptBloqueo" class="mdl-checkbox__input">
            			<span class="mdl-checkbox__label">Bloqueo</span>
        			</label>
        			<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
						for="RD_iptBloqueoTool">
						<b>Bloqueo de Pago</b> <br><br>
						Opción para bloquear los pagos del documento.</div>
				</div>
			</div>
			{% endif %}
			<!--FIN-->
			<!--AGREGADO-->
			<div class="mdl-cell mdl-cell--6-col" id="RD_InfoAlertaSemana" style="display: none;">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
					<div id="RD_iptAlertaSemana" style="color:red;"><strong><i class="bell outline icon"></i>ALERTA! La
							semana de programación se encuentra en la semana actual</strong></div>
				</div>
			</div>
			<!--FIN-->

		</div>
	</div>

	<div class="mdl-cell mdl-cell--4-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp"
		id="RD_InfoArchivos" style="display: none;">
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

			<div class="mdl-cell mdl-cell--12-col">
				<table class="mdl-data-table mdl-js-data-table" width="100%" id="cntArchivosCargados">
					{{ listadoArchivosCargados }}
				</table>
			</div>

		</div>
	</div>

	<div class="mdl-cell mdl-cell--6-col" id="RD_InfoBtnVolver" style="display: none;">
		<button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--raised"
			id="RD_btnVolver"> <i class="material-icons">undo</i>Volver</button>
	</div>

	<div class="mdl-cell mdl-cell--6-col mdl-typography--text-right" id="RD_InfoBtnGuardar" style="display: none;">
		<button type="submit" id="btnValidMsg"
			class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i
				class="material-icons">save</i> Guardar documento</button>
	</div>

</form>

<div class="ui basic modal" id="modalAlert">
	<h1 class="ui huge icon header">
		<i class="check icon green" style="font-size: 400px;"></i>
		<br>
		<div class="content titulo" style="font-size: 40px; font-stretch: expanded;">
			---
		</div>
	</h1>
	<div class="content aligned center detalles">
		<p>...</p>
	</div>
</div>

<link rel="stylesheet" href="https://kendo.cdn.telerik.com/themes/7.0.2/default/default-ocean-blue.css"/>

<script type="text/javascript" charset="utf-8">

	var data_json_documento;

	var startPage = function() {
		
		// -------------- Datos Session - Modulo ---------------------- //
		$("#Session_Permiso").text('{{ SessionPermiso }}');
		$("#Session_SubModulo").text('{{ SessionSubModulo }}');
		$("#Session_Modulo").text('{{ SessionModulo }}');
		
		$('#FechaRecepcion').calendar({
			type: 'date',
			touchReadonly: true,
			formatter: {
				date: 'dddd DD "de" MMMM "del" YYYY'
			},
			text: {
				days: ['D', 'L', 'M', 'M', 'J', 'V', 'S'],
				dayNamesShort: ['Dom', 'Lun', 'Mar', 'Mie', 'Jue', 'Vie', 'Sab'],
				dayNames: ['Domingo', 'Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado'],
				months: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
				monthsShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
				today: 'Today',
				now: 'Now',
				am: 'AM',
				pm: 'PM'
			}
		});

		$("#label_estadoDocumentoSunatManual").hide();

		$('#RD_iptFechaVencimientoOrden').change(function() {
			var _DA_iptFechaVencimiento = $('#RD_iptFechaVencimientoOrden').val();
			var _fecha = $('#RD_iptFechaVencimientoOrden').val();

			$.ajax({
				method: 'POST',
				url: '/documentos/wsg/procesos-datos-adicionales-documento/validar-fecha',
				data: {
					DA_iptFechaVencimiento: _DA_iptFechaVencimiento,
				}
			}).done(function(jsn) {
				if (jsn.status == 2) {
					$('#RD_InfoAlertaSemana').fadeIn();
				} else {
					$('#RD_InfoAlertaSemana').fadeOut();
				}

			});

			$.ajax({
				method: 'POST',
				url: '/documentos/wsg/procesos-registro-documento/ver-semana',
				data: {fecha: _fecha}
			}).done(function(jsn) {
				if (jsn.status == 1) {
					if (jsn.error != '') {
						$('.RD_iptSemPro').html(jsn.error);
						SetErrMDL('#RD_iptSemPro', false);
					}
				}
				if (jsn.status == 2) {
					if (jsn.data != '') {
						SetValMDL('#RD_iptSemPro', jsn.data);
					}
				}
			});

		});

		$('#RD_iptClaseDocumento').change(function() {

			hideForm();

			$("#labelSSCO").addClass('grey');
			$("#labelSSCO").removeClass('green');
			$("#labelSSCO").removeClass('red');
			$("#labelSSCO .detail").text('---');
			
			//data_json_documento = [];

			var _idTipoClasificacion = $(this).val();

			if (_idTipoClasificacion == 1) // DOCUMENTOS FINANCIEROS
			{
				ClsDsblMDL('#RD_iptTipoDocumento', false); // Habilita el campo tipo documento

				$('#RD_iptTipoDocumento').change(function() {

					var _idTipoDocumento = $(this).val();

					if (_idTipoDocumento == 1) // Factura electrónica
					{
						clearFrm();
						clearAllErrorFrm();
						showFieldsFacturaElectronica();
						//----------------------------------
						data_json_documento = null;
						RD_iptDocumentoXml.clearAllFiles();
						//----------------------------------
					} else if (_idTipoDocumento == 2) // Factura manual
					{
						clearFrm();
						clearAllErrorFrm();
						showFieldsFacturaManual();
						//----------------------------------
						data_json_documento = null;
						RD_iptDocumentoXml.clearAllFiles();
						//----------------------------------
					} else if (_idTipoDocumento == 3) // FACTURA POR REGULARIZAR
					{
						clearFrm();
						clearAllErrorFrm();
						showFieldsFacturaPorRegularizar();
						//----------------------------------
						data_json_documento = null;
						RD_iptDocumentoXml.clearAllFiles();
						//----------------------------------
					} else if (_idTipoDocumento == 11) // Recibo por honorario electrónico
					{
						clearFrm();
						clearAllErrorFrm();
						showFieldsReciboPorHonorarioElectronico();
						//----------------------------------
						data_json_documento = null;
						RD_iptDocumentoXml.clearAllFiles();
						//----------------------------------
					} else if (_idTipoDocumento == 12) // Recibo por honorario manual
					{
						clearFrm();
						clearAllErrorFrm();
						showFieldsReciboPorHonorarioManual();
						//----------------------------------
						data_json_documento = null;
						RD_iptDocumentoXml.clearAllFiles();
						//----------------------------------
					}
				});
			} else if (_idTipoClasificacion == 3) // DOCUMENTOS DE SERVICIOS PÚBLICOS
			{
				ClsDsblMDL('#RD_iptTipoDocumento', false); // Habilita el campo tipo documento
				//$('#RD_InfoReferencia').removeClass().addClass('mdl-cell mdl-cell--9-col');

				$('#RD_iptTipoDocumento').change(function() {

					var _idTipoDocumento = $(this).val();

					// 5(INTERNET) - 6(LUZ) - 7(AGUA) - 8(GAS) - 9(TELEFONÍA) - 10(OTROS)
					if (_idTipoDocumento == 5 || _idTipoDocumento == 6 || _idTipoDocumento == 7 ||
						_idTipoDocumento == 8 || _idTipoDocumento == 9 || _idTipoDocumento == 10) {
						clearFrm();
						clearAllErrorFrm();
						showFieldsServiciosPublicos();
						//----------------------------------
						data_json_documento = null;
						RD_iptDocumentoXml.clearAllFiles();
						//----------------------------------
					}
				});
			} else if (_idTipoClasificacion == 4) // DOCUMENTOS OTROS
			{
				ClsDsblMDL('#RD_iptTipoDocumento', false); // Habilita el campo tipo documento

				$('#RD_iptTipoDocumento').change(function() {

					var _idTipoDocumento = $(this).val();

					if (_idTipoDocumento == 13 || _idTipoDocumento ==
						14 || _idTipoDocumento == 22) // Factura no domiciliada / Otros
					{
						clearFrm();
						clearAllErrorFrm();
						showFieldsFacturaNoDomiciliada();
						//----------------------------------
						data_json_documento = null;
						RD_iptDocumentoXml.clearAllFiles();
						//----------------------------------
					} else if (_idTipoDocumento == 19 || _idTipoDocumento ==
						20) // Planillas / Tributos
					{
						clearFrm();
						clearAllErrorFrm();
						showFieldsPlanillasTributos();
						//----------------------------------
						data_json_documento = null;
						RD_iptDocumentoXml.clearAllFiles();
						//----------------------------------
					} else if (_idTipoDocumento == 21) // Comprobante de pago bancario
					{
						clearFrm();
						clearAllErrorFrm();
						showFieldsComprobantePagoBancario();
						//----------------------------------
						data_json_documento = null;
						RD_iptDocumentoXml.clearAllFiles();
						//----------------------------------
					}
				});
			} else if (_idTipoClasificacion == 5) // DOCUMENTOS NOTAS
			{
				ClsDsblMDL('#RD_iptTipoDocumento', false); // Habilita el campo tipo documento

				$('#RD_iptTipoDocumento').change(function() {

					var _idTipoDocumento = $(this).val();

					if (_idTipoDocumento == 15) // Nota de crédito electrónica
					{
						clearFrm();
						clearAllErrorFrm();
						showFieldsNotaCreditoElectronica();
						//----------------------------------
						data_json_documento = null;
						RD_iptDocumentoXml.clearAllFiles();
						//----------------------------------
					} else if (_idTipoDocumento == 16) // Nota de crédito manual
					{
						clearFrm();
						clearAllErrorFrm();
						showFieldsNotaCreditoManual();
						//----------------------------------
						data_json_documento = null;
						RD_iptDocumentoXml.clearAllFiles();
						//----------------------------------
					} else if (_idTipoDocumento == 17) // Nota de débido electrónica
					{
						clearFrm();
						clearAllErrorFrm();
						showFieldsNotaDebitoElectronica();
						//----------------------------------
						data_json_documento = null;
						RD_iptDocumentoXml.clearAllFiles();
						//----------------------------------
					} else if (_idTipoDocumento == 18) // Nota de débido manual
					{
						clearFrm();
						clearAllErrorFrm();
						showFieldsNotaDebitoManual();
						//----------------------------------
						data_json_documento = null;
						RD_iptDocumentoXml.clearAllFiles();
						//----------------------------------
					}
				});
			} else {
				SetDsblMDL('#RD_iptTipoDocumento', false); // Desabilita el campo tipo documento
				hideForm();
			}
		});

		$('#RD_iptClaseDocumento').change(function() {

			var _idClaseDocumento = $(this).val();

			$('#RD_iptTipoDocumento').load(
				'/documentos/wsg/procesos-registro-documento/lista-tipo-documentos', {
					idClaseDocumento: _idClaseDocumento
				},
				function(response, status, xhr) {
					if (status == 'success') {
						SetValMDL('#RD_iptTipoDocumento', 0, false);
					}
				}
			);
		});

		$('#RD_iptTipoDocumento').change(function() {

			$("#labelSSCO").addClass('grey');
			$("#labelSSCO").removeClass('green');
			$("#labelSSCO").removeClass('red');
			$("#labelSSCO .detail").text('---');

			var _idTipoDocumento = $(this).val();

			$('#RD_iptTipoMotivo').load('/documentos/wsg/procesos-registro-documento/lista-tipo-motivos', {
				idTipoDocumento: _idTipoDocumento
			}, function(response, status, xhr) {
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
			
			},
			open: function(e) {
				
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

		//Fechad e vencimiento orden agregado
		$('#RD_iptFechaVencimientoOrden').kendoDatePicker({
			culture: "es-PE",
			format: "dd/MM/yyyy",
			timeFormat: "HH:mm",
			//weekNumber: true,
			label: {
                content: "F. Programación Orden",
                floating: true
            },
			change: function() {
				SetKdDtMDL('#RD_iptFechaVencimientoOrden');
				ClsErrMDL('#RD_iptFechaVencimientoOrden');
			},
			open: function(e) {
				ClsErrMDL('#RD_iptFechaVencimientoOrden', true, true);
			}
		});

		var _RD_iptFechaVencimientoOrden = $("#RD_iptFechaVencimientoOrden").data("kendoDatePicker");
		//termina

		$('#RD_btnBuscarRuc').click(function(e) {
			e.preventDefault();
			buscarRuc();
		});

		$('#RD_btnBuscarSemana').click(function(e) {
			e.preventDefault();
			buscarSemana();
		});

		$('#RD_iptConsultarSunat').click(function(e) {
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

		$("#searchCCSO").click(function(e){

			var _ruc = $('#RD_iptNumeroIdentidadRemitente').val();

			$.ajax({
				method: 'POST',
				url: '/documentos/wsg/procesos-registro-documento/buscar-SSCO',
				data: {ruc: _ruc}
			}).done(function(jsn){

				$("#labelSSCO").addClass('grey');
				$("#labelSSCO").removeClass('red');
				$("#labelSSCO").removeClass('green');
				$("#labelSSCO .detail").text('---');


				if(jsn.status == 1){

					$("#labelSSCO").removeClass('grey');
					$("#labelSSCO").removeClass('green');
					$("#labelSSCO").addClass('red');
					$("#labelSSCO .detail").text('Encontrado');

					modalAlert({type: 1, msg: jsn.error});

				}

				if(jsn.status == 2){

					$("#labelSSCO").removeClass('grey');
					$("#labelSSCO").removeClass('red');
					$("#labelSSCO").addClass('green');
					$("#labelSSCO .detail").text('No Encontrado');

				}

			});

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
				url: '/documentos/wsg/procesos-registro-documento/agregar-archivo',
				data: {
						RD_iptTipoArchivo: _RD_iptTipoArchivo, 
						RD_iptCodigoArchivo: _RD_iptCodigoArchivo, 
						RD_iptComentarioArchivo: _RD_iptComentarioArchivo,
						RD_iptArchivoTmp : _RD_iptArchivoTmp,
						RD_iptArchivoNombreUpload : _RD_iptArchivoNombreUpload,
						RD_iptArchivoExtUpload : _RD_iptArchivoExtUpload
				}
			}).done(function(jsn) {
				if (jsn.status == 1) {
					if (jsn.error.RD_iptTipoArchivo !== undefined && jsn.error.RD_iptTipoArchivo !=
						'') {
						SetErrMDL('#RD_iptTipoArchivo', false);
					}
					if (jsn.error.RD_iptCodigoArchivo !== undefined && jsn.error.RD_iptCodigoArchivo !=
						'') {
						SetErrMDL('#RD_iptCodigoArchivo', false);
					}
					if (jsn.error.error_falta_archivo !== undefined && jsn.error.error_falta_archivo !=
						'') {
						alert(jsn.error.error_falta_archivo);
					}
				} else if (jsn.status == 2) {
					//$(".k-upload-files > li").remove();
					
					var _file_input = $("#RD_iptArchivo").data("kendoUpload");
		
    					_file_input.clearAllFiles();

					$('#cntArchivosCargados').load(
						'/documentos/wsg/procesos-registro-documento/cargar-lista-archivos', {},
						function(response, status, xhr) {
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
			dropZone: "#RD_infoiptArchivo",
			select: function(e) {
				$.each(e.files, function(index, value) {

					if (value.extension != '.pdf' && value.extension != '.PDF' && value
						.extension !=
						'.png' && value.extension != '.PNG' &&
						value.extension != '.jpg' && value.extension != '.JPG' && value
						.extension !=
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
			},
			error: function(e){
				
			}
		});
		
		function onRemove(e) {
        
        	var files = e.files;
        	
			$("#RD_iptArchivoTmp").val('');
			$("#RD_iptArchivoNombreUpload").val('');
			$("#RD_iptArchivoExtUpload").val('');
	    }

		$(document).on('click', '.RD_btnBorrarArchivo', function(e) {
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
						click: function() {
							$.ajax({
								method: 'POST',
								url: '/documentos/wsg/procesos-registro-documento/borrar-archivo',
								data: {archivo: _archivo}
							}).done(function(jsn) {
								$('#cntArchivosCargados').load(
									'/documentos/wsg/procesos-registro-documento/cargar-lista-archivos'
								);
							});
						}
					},
					cancelar: {
						idCancelar: '#BP_btnDialogCancelar'
					}
				}
			});
		});

		$('#RD_frmDocumento').ajaxForm({
			dataType: 'json',
			success: function(data) {

				clearAllErrorFrm();

				if (data.status == 1) {

					if(data.error_ssco){

						$("#labelSSCO").removeClass('grey');
						$("#labelSSCO").removeClass('green');
						$("#labelSSCO").addClass('red');
						$("#labelSSCO .detail").text('Encontrado');

						modalAlert({type: 1, msg: 'La empresa esta observada por SUNAT, se encontro en los registros de SSCO'});

					}
					
					$.each(data.error, function(index, value){
						$.toast({
							class: 'error',
							message: value,
							displayTime: 5000,
						});
						
					});
					
					
					if (data.error.RD_iptClaseDocumento !== undefined && data.error.RD_iptClaseDocumento !=
						'') {
						SetErrMDL('#RD_iptClaseDocumento', false);
					}
					if (data.error.RD_iptTipoDocumento !== undefined && data.error.RD_iptTipoDocumento !=
						'') {
						SetErrMDL('#RD_iptTipoDocumento', false);
					}
					if (data.error.RD_iptFechaRecepcion !== undefined && data.error.RD_iptFechaRecepcion !=
						'') {
						SetErrMDL('#RD_iptFechaRecepcion', true, true);
					}
					if (data.error.RD_iptEmpresa !== undefined && data.error.RD_iptEmpresa != '') {
						SetErrMDL('#RD_iptEmpresa', false);
					}
					if (data.error.RD_iptEmpresaArea !== undefined && data.error.RD_iptEmpresaArea != '') {
						SetErrMDL('#RD_iptEmpresaArea', false);
					}
					if (data.error.RD_iptLocalidad !== undefined && data.error.RD_iptLocalidad != '') {
						SetErrMDL('#RD_iptLocalidad', false);
					}
					if (data.error.RD_iptTipoMotivo !== undefined && data.error.RD_iptTipoMotivo != '') {
						SetErrMDL('#RD_iptTipoMotivo', false);
					}
					if (data.error.RD_iptNumeroIdentidadRemitente !== undefined && data.error
						.RD_iptNumeroIdentidadRemitente != '') {
						SetErrMDL('#RD_iptNumeroIdentidadRemitente', false);
					}
					if (data.error.RD_iptNombreRemitente !== undefined && data.error
						.RD_iptNombreRemitente != '') {
						SetErrMDL('#RD_iptNombreRemitente', false);
					}
					if (data.error.RD_iptDireccionRemitente !== undefined && data.error
						.RD_iptDireccionRemitente !=
						'') {
						SetErrMDL('#RD_iptDireccionRemitente', false);
					}
					if (data.error.RD_iptEstadoRemitente !== undefined && data.error
						.RD_iptEstadoRemitente != '') {
						SetErrMDL('#RD_iptEstadoRemitente', false);
					}
					if (data.error.RD_iptCondicionRemitente !== undefined && data.error
						.RD_iptCondicionRemitente !=
						'') {
						SetErrMDL('#RD_iptCondicionRemitente', false);
					}
					if (data.error.RD_iptTipoNotaCredito !== undefined && data.error
						.RD_iptTipoNotaCredito != '') {
						SetErrMDL('#RD_iptTipoNotaCredito', false);
					}
					if (data.error.RD_iptTipoNotaDebito !== undefined && data.error.RD_iptTipoNotaDebito !=
						'') {
						SetErrMDL('#RD_iptTipoNotaDebito', false);
					}
					if (data.error.RD_iptSerieDocumento !== undefined && data.error.RD_iptSerieDocumento !=
						'') {
						SetErrMDL('#RD_iptSerieDocumento', false);
					}
					if (data.error.RD_iptNumeroDocumento !== undefined && data.error
						.RD_iptNumeroDocumento != '') {
						SetErrMDL('#RD_iptNumeroDocumento', false);
					}
					if (data.error.RD_iptNumeroSuministroDocumento !== undefined && data.error
						.RD_iptNumeroSuministroDocumento != '') {
						SetErrMDL('#RD_iptNumeroSuministroDocumento', false);
					}
					if (data.error.RD_iptNumeroReciboDocumento !== undefined && data.error
						.RD_iptNumeroReciboDocumento != '') {
						SetErrMDL('#RD_iptNumeroReciboDocumento', false);
					}
					if (data.error.RD_iptCodigoCdaDocumento !== undefined && data.error
						.RD_iptCodigoCdaDocumento !=
						'') {
						SetErrMDL('#RD_iptCodigoCdaDocumento', false);
					}
					if (data.error.RD_iptFechaEmision !== undefined && data.error.RD_iptFechaEmision !=
						'') {
						SetErrMDL('#RD_iptFechaEmision', true, true);
					}
					if (data.error.RD_iptFechaVencimiento !== undefined && data.error
						.RD_iptFechaVencimiento !=
						'') {
						SetErrMDL('#RD_iptFechaVencimiento', true, true);
					}
					if (data.error.RD_ipPeriodoFacturacionDocumento !== undefined && data.error
						.RD_ipPeriodoFacturacionDocumento != '') {
						SetErrMDL('#RD_ipPeriodoFacturacionDocumento', false);
					}
					if (data.error.RD_iptCodigoCdaDocumento !== undefined && data.error
						.RD_iptCodigoCdaDocumento !=
						'') {
						SetErrMDL('#RD_iptCodigoCdaDocumento', false);
					}
					if (data.error.RD_iptReferencia !== undefined && data.error.RD_iptReferencia != '') {
						SetErrMDL('#RD_iptReferencia', false);
					}
					if (data.error.RD_iptTipoMoneda !== undefined && data.error.RD_iptTipoMoneda != '') {
						SetErrMDL('#RD_iptTipoMoneda', false);
					}
					if (data.error.RD_iptImporte !== undefined && data.error.RD_iptImporte != '') {
						SetErrMDL('#RD_iptImporte', false);
					}
					if (data.error.RD_iptTipoPago !== undefined && data.error.RD_iptTipoPago != '') {
						SetErrMDL('#RD_iptTipoPago', false);
					}
					if (data.error.RD_iptFormaPago !== undefined && data.error.RD_iptFormaPago != '') {
						SetErrMDL('#RD_iptFormaPago', false);
					}
					if (data.error.RD_iptPeriodoSemana !== undefined && data.error.RD_iptPeriodoSemana !=
						'') {
						SetErrMDL('#RD_iptPeriodoSemana', false);
					}
					if (data.error.error_semana_programacion !== undefined && data.error
						.error_semana_programacion != '') {
						alert(data.error.error_semana_programacion);
					}
					if (data.error.RD_iptEstadoDocumento !== undefined && data.error
						.RD_iptEstadoDocumento != '') {
						SetErrMDL('#RD_iptEstadoDocumento', false);
					}
					if (data.error.RD_iptContiene !== undefined && data.error.RD_iptContiene != '') {
						SetErrMDL('#RD_iptContiene', false);
					}
					if (data.error.RD_iptObservacion !== undefined && data.error.RD_iptObservacion != '') {
						SetErrMDL('#RD_iptObservacion', false);
					}
					//agregago
					if (data.error.RD_iptFechaVencimientoOrden !== undefined && data.error
						.RD_iptFechaVencimientoOrden != '') {
						SetErrMDL('#RD_iptFechaVencimientoOrden', true, true);
					}
					//termina
					if (data.error.error_falta_archivo !== undefined && data.error.error_falta_archivo !=
						'') {
						alert(data.error.error_falta_archivo);
					}
					if (data.error.error_documento_existente !== undefined && data.error
						.error_documento_existente != '') {
						alert(data.error.error_documento_existente);
					}
				}
				if (data.status == 2) {
					location.href = '/#documentos/listado-documentos-nuevos';
				}
			}
		});
		
		
		$('#btnValidMsg').click(function(e) {
			e.preventDefault();
			
			if(data_json_documento){
				
				MainDialog({
					tipo: 'confirm',
					titulo: '¡Avisó!',
					contenido: 'El documento se está registrando. </br></br> '+
							   'Emisor: <b>'+data_json_documento['emisor']['razon_social']+'</b></br>'+
							   'Cliente: <b>'+data_json_documento['cliente']['nombre_empresa']+'</b></br></br>'+
							   'En la empresa: <b>{{ EmpresaActual[1] }}</b></br>'+
							   'En la localidad: '+'<b>{{ LocalidadActual[1] }}</b>. </br></br></br> Es conforme la información?',
					idDialog: '#BP_DialogConfirm',
					botones: {
						aceptar: {
							idAceptar: '#BP_btnDialogConfirmar',
							 texto: 'Si',
							click: function() {
							
								$( "#RD_frmDocumento" ).submit();
							}
						},
						cancelar: {
							idCancelar: '#BP_btnDialogCancelar',
							texto: 'No'
						}
					}
				});
				
			}else{
				
				MainDialog({
					tipo: 'confirm',
					titulo: '¡Avisó!',
					contenido: 'El documento se está registrando. </br></br> '+
							   'En la empresa: <b>{{ EmpresaActual[1] }}</b></br>'+
							   'En la localidad: '+'<b>{{ LocalidadActual[1] }}</b>. </br></br></br> Es conforme la información?',
					idDialog: '#BP_DialogConfirm',
					botones: {
						aceptar: {
							idAceptar: '#BP_btnDialogConfirmar',
							 texto: 'Si',
							click: function() {
							
								$( "#RD_frmDocumento" ).submit();
							}
						},
						cancelar: {
							idCancelar: '#BP_btnDialogCancelar',
							texto: 'No'
						}
					}
				});
			}
					
				
		});


		$('#RD_btnVolver').click(function(e) {
			e.preventDefault();
			location.href = '/#documentos/listado-documentos';
		});

		$('#RD_btnVistaPrevia').click(function(e) {

			MainDialog({
				tipo: 'prompt',
				titulo: 'Vista previa del documento',
				tipoContenido: 'ajax',
				idDialog: '#BP_DialogPromptXlarge',
				contenido: {
					url: '/documentos/wsg/procesos-registro-documento/vista-previa-documento-cargado/',
					datos: {nombreArchivoXml: $('#RD_iptNombreDocumento').val(), idTipoDocumento: $('#RD_iptTipoDocumento').val()},
					success: function() {
						UpdateMDL();
					}
				},
				botones: {
					aceptar: {
						idAceptar: '#BP_btnDialogPromptXlargeActualizar',
						visible: false
					},
					cancelar: {
						idCancelar: '#BP_btnDialogPromptXlargeCancelar'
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
					//$('#RD_btnVistaPrevia').prop('disabled', true);
				}
			}
		});

		$("#RD_iptDocumentoXml").kendoUpload({
			async: {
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
						data: {idTipoDocumento : _idTipoDocumento}
					}).done(function(jsn) {
						if (jsn.status == 2) {
							clearAllErrorFrm();

							$('#labelSSCO').removeClass('red');
							$('#labelSSCO').removeClass('green');
							$('#labelSSCO').addClass('grey');
							$('#labelSSCO .detail').text('---');

							var jsnDoc = jsn.documento;
							
							data_json_documento = jsn.documento;

							if (jsn.tipo_documento == 1) { // FACTURA ELECTRÓNICA

								ClsDsblMDL('#RD_iptDocumentoCdr',
									false); // Para habilitar el importe de CDR

								$('#RD_iptJsonDocumento').val(JSON.stringify(jsnDoc));

								// Asignar valores a los campos
								SetValMDL('#RD_iptEmpresa', jsnDoc.cliente.id);
								SetValMDL('#RD_iptNombreDocumento', jsnDoc.file);
								SetValMDL('#RD_iptNumeroIdentidadRemitente', jsnDoc.emisor?.ruc || '');
								SetValMDL('#RD_iptNombreRemitente', jsnDoc.emisor?.razon_social || '');
								SetValMDL('#RD_iptDireccionRemitente', jsnDoc.emisor?.direccion || '');
								SetValMDL('#RD_iptEstadoRemitente', jsnDoc.emisor?.estado || '');
								SetValMDL('#RD_iptCondicionRemitente', jsnDoc.emisor?.condicion || '');
								SetValMDL('#RD_iptSerieDocumento', jsnDoc.serie);
								SetValMDL('#RD_iptNumeroDocumento', jsnDoc.numero);
								//error verificador sunat factura electrónica
								//SetValMDL('#RD_iptEstadoDocumento', jsonDoc.)
								
								var RD_iptFechaEmision = $("#RD_iptFechaEmision").data("kendoDatePicker");
								RD_iptFechaEmision.value(jsnDoc.fecha_emision);
								//SetValMDL('#RD_iptFechaEmision', jsnDoc.fecha_emision, true);
								//_RD_iptFechaRecepcion.trigger("change");
								
								//_RD_iptFechaEmision.enable(false);
								if (jsnDoc.fecha_vencimiento !== undefined) {
									var RD_iptFechaVencimiento = $("#RD_iptFechaVencimiento").data("kendoDatePicker");
									RD_iptFechaVencimiento.value(jsnDoc.fecha_emision);
									//SetValMDL('#RD_iptFechaVencimiento', jsnDoc.fecha_vencimiento, true);
									//_RD_iptFechaVencimiento.enable(false);
								} else {
									ClsDsblMDL('#RD_iptFechaVencimiento', false);
									_RD_iptFechaVencimiento.enable(true);
								}


								SetValMDL('#RD_iptTipoMoneda', jsnDoc.tipo_moneda);
								SetValMDL('#RD_iptImporte', jsnDoc.importe);

								// Activar campos y botones
								ClsDsblMDL('#RD_iptEmpresaArea', false);
								ClsDsblMDL('#RD_iptLocalidad', false);
								ClsDsblMDL('#RD_iptTipoPago', false);
								ClsDsblMDL('#RD_iptFormaPago', false);
								ClsDsblMDL('#RD_btnVistaPrevia', false);
								ClsDsblMDL('#RD_iptEstadoCdr', false);
								ClsDsblMDL('#RD_iptContiene', false);
								ClsDsblMDL('#RD_iptPeriodoSemana', false);
								//agregado por mi
								ClsDsblMDL('#RD_iptFechaVencimientoOrden', false);
								_RD_iptFechaVencimientoOrden.enable(true);
								ClsDsblMDL('#RD_btnBuscarSemana', false);
								ClsDsblMDL('#RD_iptSemPro', false);
								//fin
								ClsDsblMDL('#RD_iptObservacion', false);
								ClsDsblMDL('#RD_iptTipoArchivo', false);
								ClsDsblMDL('#RD_iptCodigoArchivo', false);
								ClsDsblMDL('#RD_iptComentarioArchivo', false);
								ClsDsblMDL('#RD_btnAgregarArchivo', false);
							} else if (jsn.tipo_documento ==
								11) { // RECIBO POR HONORARIO ELECTRÓNICO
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
								
								//SetValMDL('#RD_iptFechaEmision', jsnDoc.fecha_emision, true);
								//_RD_iptFechaEmision.enable(false);
								
								var RD_iptFechaEmision = $("#RD_iptFechaEmision").data("kendoDatePicker");
								RD_iptFechaEmision.value(jsnDoc.fecha_emision);
								
								ClsDsblMDL('#RD_iptFechaVencimiento', false);
								_RD_iptFechaVencimiento.enable(true);
								SetValMDL('#RD_iptReferencia', jsnDoc.concepto);
								SetValMDL('#RD_iptTipoMoneda', jsnDoc.tipo_moneda);
								SetValMDL('#RD_iptImporte', jsnDoc.total);
								
								$("#RD_iptImporte").data('sub', jsnDoc.sub_total);

								// Activar campos y botones
								ClsDsblMDL('#RD_iptTipoPago', false);
								ClsDsblMDL('#RD_iptFormaPago', false);
								ClsDsblMDL('#RD_btnVistaPrevia', false);
								ClsDsblMDL('#RD_iptPeriodoSemana', false);
								//agregado por mi
								ClsDsblMDL('#RD_iptFechaVencimientoOrden', false);
								_RD_iptFechaVencimientoOrden.enable(true);
								ClsDsblMDL('#RD_btnBuscarSemana', false);
								ClsDsblMDL('#RD_iptSemPro', false);
								//fin
								ClsDsblMDL('#RD_iptObservacion', false);
								ClsDsblMDL('#RD_iptTipoArchivo', false);
								ClsDsblMDL('#RD_iptCodigoArchivo', false);
								ClsDsblMDL('#RD_iptComentarioArchivo', false);
								ClsDsblMDL('#RD_btnAgregarArchivo', false);

								// Mostrar campos
								if (jsnDoc.tipo_moneda == 1) // SOLES
								{
									if (jsnDoc.sub_total > 1500) {
										$('#RD_InfoEspacio2').fadeOut();
										$('#RD_InfoExoneracionRetencion').fadeIn();
									}
								} else // DOLARES
								{
									if (jsnDoc.sub_total_convertido_soles > 1500) {
										$('#RD_InfoEspacio2').fadeOut();
										$('#RD_InfoExoneracionRetencion').fadeIn();
									}
								}
							} else if (jsn.tipo_documento == 15 || jsn.tipo_documento ==
								17) { // NOTA DE CREDITO ELECTRÓNICA O NOTA DE DÉBIDO ELECTRÓNICA

								$('#RD_iptJsonDocumento').val(JSON.stringify(jsnDoc));

								// Asignar valores a los campos
								SetValMDL('#RD_iptEmpresa', jsnDoc.cliente.id);
								SetValMDL('#RD_iptNombreDocumento', jsnDoc.file);
								SetValMDL('#RD_iptNumeroIdentidadRemitente', jsnDoc.emisor.ruc);
								SetValMDL('#RD_iptNombreRemitente', jsnDoc.emisor.razon_social);
								SetValMDL('#RD_iptDireccionRemitente', jsnDoc.emisor.direccion);
								SetValMDL('#RD_iptEstadoRemitente', jsnDoc.emisor.estado);
								SetValMDL('#RD_iptCondicionRemitente', jsnDoc.emisor.condicion);
								if (jsn.tipo_documento == 15) {
									SetValMDL('#RD_iptTipoNotaCredito', jsnDoc
										.tipo_nota_credito_id);
								} else if (jsn.tipo_documento == 17) {
									SetValMDL('#RD_iptTipoNotaDebito', jsnDoc.tipo_nota_debito_id);
								}
								SetValMDL('#RD_iptSerieDocumento', jsnDoc.serie);
								SetValMDL('#RD_iptNumeroDocumento', jsnDoc.numero);
								
								var RD_iptFechaEmision = $("#RD_iptFechaEmision").data("kendoDatePicker");
								RD_iptFechaEmision.value(jsnDoc.fecha_emision);
								
								//SetValMDL('#RD_iptFechaEmision', jsnDoc.fecha_emision, true);
								//_RD_iptFechaEmision.enable(false);
								SetValMDL('#RD_iptTipoMoneda', jsnDoc.tipo_moneda);
								SetValMDL('#RD_iptImporte', jsnDoc.importe);

								// Activar campos y botones
								ClsDsblMDL('#RD_iptEmpresaArea', false);
								ClsDsblMDL('#RD_iptLocalidad', false);
								ClsDsblMDL('#RD_btnVistaPrevia', false);
								ClsDsblMDL('#RD_iptObservacion', false);
								ClsDsblMDL('#RD_iptTipoArchivo', false);
								ClsDsblMDL('#RD_iptCodigoArchivo', false);
								ClsDsblMDL('#RD_iptComentarioArchivo', false);
								ClsDsblMDL('#RD_btnAgregarArchivo', false);
							}

							if(jsnDoc.ssco){

								$('#labelSSCO').removeClass('grey');
								$('#labelSSCO').removeClass('green');
								$('#labelSSCO').addClass('red');
								$('#labelSSCO .detail').text('Encontrado');

								modalAlert({type: 1, msg: 'La empresa esta observada por SUNAT, se encontro en los registros de SSCO'});
								
							}else{

								$('#labelSSCO').removeClass('grey');
								$('#labelSSCO').removeClass('red');
								$('#labelSSCO').addClass('green');
								$('#labelSSCO .detail').text('No encontrado');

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
					SetDsblMDL('#RD_iptConsultarSunat', false);
					SetDsblMDL('#RD_iptEstadoDocumento', false);
					SetDsblMDL('#RD_btnVistaPrevia', false);
					SetDsblMDL('#RD_iptTipoPago', false);
					SetDsblMDL('#RD_iptFormaPago', false);
					SetDsblMDL('#RD_iptObservacion', false);
				}
			}
		});
		$(".k-dropzone").hide();

		var RD_iptDocumentoXml = $("#RD_iptDocumentoXml").data("kendoUpload");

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

		function buscarSemana() {

			var _fecha = $('#RD_iptFechaVencimientoOrden').val();

			$.ajax({
				method: 'POST',
				url: '/documentos/wsg/procesos-registro-documento/ver-semana',
				data: {fecha: _fecha}
			}).done(function(jsn) {
				if (jsn.status == 1) {
					if (jsn.error != '') {
						$('.RD_iptSemPro').html(jsn.error);
						SetErrMDL('#RD_iptSemPro', false);
					}
				}
				if (jsn.status == 2) {
					if (jsn.data != '') {
						SetValMDL('#RD_iptSemPro', jsn.data);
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
			var _importe =($('#RD_iptTipoDocumento').val() == 11) ? $('#RD_iptImporte').data('sub') : $('#RD_iptImporte').val();
			
			console.log(_ruc);
			console.log(_tipoDocumento);
			console.log(_serie);
			console.log(_correlativo);
			console.log(_fechaEmision);
			console.log(_importe);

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
					if (response.code == 1) {
						ClsErrMDL('#RD_iptEstadoDocumento', false);
						SetValMDL('#RD_iptCodigoEstadoDocumento', response.code);
						SetValMDL('#RD_iptEstadoDocumento', response.description);
						$('#RD_iptEstadoDocumento').css({'color':'#2EA40C', 'font-weight':'bold'});
					} else {
						ClsErrMDL('#RD_iptEstadoDocumento', false);
						SetValMDL('#RD_iptCodigoEstadoDocumento', response.code);
						SetValMDL('#RD_iptEstadoDocumento', response.description);
						$('#RD_iptEstadoDocumento').css({'color':'red', 'font-weight':'bold'});
					}
					ClsDsblMDL('#RD_iptConsultarSunat', false);
					ClsDsblMDL('#RD_iptEstadoDocumento', false);
				} else if (response.status == 3) {
					$("#label_estadoDocumentoSunatManual").show();
					$("#label_estadoDocumentoSunatAutomatico").hide();
					$("#RD_iptEstadoDocumento").attr("type", "hidden");
					ClsErrMDL('#RD_iptEstadoDocumento', false);
					window.open("https://ww1.sunat.gob.pe/ol-ti-itconsverixml/ConsVeriXml.htm",
						"Validar XML SUNAT");
				}
			});
		}

		$("#codigoEstadoDocumentoManual").on("click", function() {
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
			}).done(function(response) {
				if (response.status == 1) {
					if (response.error.codigoEstadoDocumento !== undefined && response.error
						.codigoEstadoDocumento != '') {
						SetErrMDL('#RD_iptEstadoDocumento', false);
					}
				} else if (response.status == 2) {
					ClsErrMDL('#RD_iptEstadoDocumento', false);
					SetValMDL('#RD_iptCodigoEstadoDocumento', response.code);
					SetValMDL('#RD_iptEstadoDocumento', response.description);
					if (response.code == 1) {
						$('#label_estadoDocumentoSunatManual').css({'color':'#2EA40C', 'font-weight':'bold'});
					} else {
						$('#label_estadoDocumentoSunatManual').css({'color':'red', 'font-weight':'bold'});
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

		function clearFrm() {
			RtrMDL('#RD_iptNombreDocumento');
			RtrMDL('#RD_iptJsonDocumento');
			RtrMDL('#RD_iptNumeroIdentidadRemitente');
			RtrMDL('#RD_iptNombreRemitente');
			RtrMDL('#RD_iptDireccionRemitente');
			RtrMDL('#RD_iptEstadoRemitente');
			RtrMDL('#RD_iptCondicionRemitente');
			RtrMDL('#RD_iptTipoNotaCredito');
			RtrMDL('#RD_iptSerieDocumento');
			RtrMDL('#RD_iptNumeroDocumento');
			RtrMDL('#RD_iptNumeroSuministroDocumento');
			RtrMDL('#RD_iptNumeroReciboDocumento');
			RtrMDL('#RD_iptCodigoCdaDocumento');
			RtrMDL('#RD_iptFechaEmision', true);
			RtrMDL('#RD_iptFechaVencimiento', true);
			RtrMDL('#RD_ipPeriodoFacturacionDocumento');
			RtrMDL('#RD_ipNumeroSuceDocumento');
			RtrMDL('#RD_iptReferencia');
			RtrMDL('#RD_iptTipoMoneda');
			RtrMDL('#RD_iptImporte');
			RtrMDL('#RD_iptPorcentajeIgv');
			RtrMDL('#RD_iptMontoPorcentajeIgv');
			RtrMDL('#RD_iptTipoPago');
			RtrMDL('#RD_iptFormaPago');
			RtrMDL('#RD_iptEstadoDocumento');
			RtrMDL('#RD_iptExoneracionRetencion');
			RtrMDL('#RD_iptEstadoCdr');
			RtrMDL('#RD_iptContiene');
			RtrMDL('#RD_iptPeriodoSemana');
			RtrMDL('#RD_iptObservacion');
			RtrMDL('#RD_iptSemPro');
			RtrMDL('#RD_iptFechaVencimientoOrden', true);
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
			ClsErrMDL('#RD_iptTipoNotaCredito', false);
			ClsErrMDL('#RD_iptSerieDocumento', false);
			ClsErrMDL('#RD_iptNumeroDocumento', false);
			ClsErrMDL('#RD_iptNumeroSuministroDocumento', false);
			ClsErrMDL('#RD_iptNumeroReciboDocumento', false);
			ClsErrMDL('#RD_iptCodigoCdaDocumento', false);
			ClsErrMDL('#RD_iptFechaEmision', true, true);
			ClsErrMDL('#RD_iptFechaVencimiento', true, true);
			ClsErrMDL('#RD_ipPeriodoFacturacionDocumento', false);
			ClsErrMDL('#RD_ipNumeroSuceDocumento', false);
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
			ClsErrMDL('#RD_iptTipoArchivo', false);
			ClsErrMDL('#RD_iptCodigoArchivo', false);
			ClsErrMDL('#RD_iptComentarioArchivo', false);
			//
			ClsErrMDL('#RD_iptFechaVencimientoOrden', true, true);
		}

		function showFieldsFacturaElectronica() {
			// Oculta espacios adicionales
			$('#RD_InfoEspacio').fadeOut();
			$('#RD_InfoEspacio2').fadeOut();
			$('#RD_InfoExoneracionRetencion').fadeOut();

			// Oculta campos
			$('#RD_InfoTipoMotivo').fadeOut();
			$('#RD_InfoTipoNotaCredito').fadeOut();
			$('#RD_InfoTipoNotaDebito').fadeOut();
			$('#RD_InfoNumeroSuministroDocumento').fadeOut();
			$('#RD_InfoNumeroReciboDocumento').fadeOut();
			$('#RD_InfoCodigoCdaDocumento').fadeOut();
			$('#RD_InfPeriodoFacturacionDocumento').fadeOut();
			$('#RD_InfoNumeroSuceDocumento').fadeOut();
			$('#RD_InfoReferencia').fadeOut();
			$('#RD_InfoPorcentajeIgv').fadeOut();
			$('#RD_InfoMontoPorcentajeIgv').fadeOut();
			//agregado
			$('#RD_InfoSemanaProgramacion').fadeOut();
			$('#RD_InfoAlertaSemana').fadeOut();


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
			// quitado
			/*$('#RD_InfoSemanaProgramacion').fadeIn(); SetDsblMDL('#RD_iptPeriodoSemana', false);*/
			//
			$('#RD_InfoObservacion').fadeIn();
			SetDsblMDL('#RD_iptObservacion', false);
			$('#RD_InfoObservacion').removeClass().addClass('mdl-cell mdl-cell--6-col');
			$('#RD_InfoArchivos').fadeIn();
			$('#RD_InfoBtnVolver').fadeIn();
			$('#RD_InfoBtnGuardar').fadeIn();
			//agregado
			$('#RD_InfoFechaVencimientoOrden').fadeIn();
			SetDsblMDL('#RD_iptFechaVencimientoOrden', false);
			_RD_iptFechaVencimientoOrden.enable(false);
			$('#RD_InfoBtnBuscarSemana').fadeIn();
			SetDsblMDL('#RD_btnBuscarSemana', false);
			$('#RD_InfoSemPro').fadeIn();
			SetDsblMDL('#RD_iptSemPro', false);

		}

		function showFieldsFacturaManual() {
			// Oculta espacios adicionales
			$('#RD_InfoEspacio').fadeOut();
			$('#RD_InfoEspacio2').fadeOut();
			$('#RD_InfoExoneracionRetencion').fadeOut();

			// Oculta
			$('#RD_InfoImportarXml').fadeOut();
			$('#RD_InfoImportarCdr').fadeOut();
			$('#RD_InfoTipoMotivo').fadeOut();
			$('#RD_InfoTipoNotaCredito').fadeOut();
			$('#RD_InfoTipoNotaDebito').fadeOut();
			$('#RD_InfoNumeroSuministroDocumento').fadeOut();
			$('#RD_InfoNumeroReciboDocumento').fadeOut();
			$('#RD_InfoCodigoCdaDocumento').fadeOut();
			$('#RD_InfPeriodoFacturacionDocumento').fadeOut();
			$('#RD_InfoNumeroSuceDocumento').fadeOut();
			$('#RD_InfoReferencia').fadeOut();
			$('#RD_InfoPorcentajeIgv').fadeOut();
			$('#RD_InfoMontoPorcentajeIgv').fadeOut();
			$('#RD_InfoBtnConsultarSunat').fadeOut();
			$('#RD_InfoEstadoDocumento').fadeOut();
			$('#RD_InfoEstadoCdr').fadeOut();
			$('#RD_InfoBtnVistaPrevia').fadeOut();
			//agregado
			$('#RD_InfoSemanaProgramacion').fadeOut();
			$('#RD_InfoAlertaSemana').fadeOut();

			// Muestra
			ClsDsblMDL('#RD_iptEmpresa');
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
			ClsDsblMDL('#RD_iptTipoMoneda', false);
			$('#RD_InfoImporte').fadeIn();
			ClsDsblMDL('#RD_iptImporte', false);
			$('#RD_InfoTipoPago').fadeIn();
			ClsDsblMDL('#RD_iptTipoPago', false);
			$('#RD_InfoFormaPago').fadeIn();
			ClsDsblMDL('#RD_iptFormaPago', false);
			$('#RD_InfoContiene').fadeIn();
			ClsDsblMDL('#RD_iptContiene', false);
			//$('#RD_InfoSemanaProgramacion').fadeIn(); ClsDsblMDL('#RD_iptPeriodoSemana', false);
			$('#RD_InfoObservacion').fadeIn();
			ClsDsblMDL('#RD_iptObservacion', false);
			$('#RD_InfoObservacion').removeClass().addClass('mdl-cell mdl-cell--6-col');
			$('#RD_InfoArchivos').fadeIn();
			$('#RD_InfoBtnVolver').fadeIn();
			$('#RD_InfoBtnGuardar').fadeIn();
			//agregado
			$('#RD_InfoFechaVencimientoOrden').fadeIn();
			ClsDsblMDL('#RD_iptFechaVencimientoOrden', false);
			_RD_iptFechaVencimientoOrden.enable(true);
			$('#RD_InfoBtnBuscarSemana').fadeIn();
			ClsDsblMDL('#RD_btnBuscarSemana', false);
			$('#RD_InfoSemPro').fadeIn();
			ClsDsblMDL('#RD_iptSemPro', false);

		}

		function showFieldsFacturaPorRegularizar() {
			// Oculta espacios adicionales
			$('#RD_InfoEspacio').fadeOut();
			$('#RD_InfoEspacio2').fadeOut();
			$('#RD_InfoExoneracionRetencion').fadeOut();

			// Oculta
			$('#RD_InfoImportarXml').fadeOut();
			$('#RD_InfoImportarCdr').fadeOut();
			$('#RD_InfoTipoMotivo').fadeOut();
			$('#RD_InfoTipoNotaCredito').fadeOut();
			$('#RD_InfoTipoNotaDebito').fadeOut();
			$('#RD_InfoNumeroSuministroDocumento').fadeOut();
			$('#RD_InfoNumeroReciboDocumento').fadeOut();
			$('#RD_InfoCodigoCdaDocumento').fadeOut();
			$('#RD_InfPeriodoFacturacionDocumento').fadeOut();
			$('#RD_InfoNumeroSuceDocumento').fadeOut();
			$('#RD_InfoReferencia').fadeOut();
			$('#RD_InfoPorcentajeIgv').fadeOut();
			$('#RD_InfoMontoPorcentajeIgv').fadeOut();
			$('#RD_InfoBtnConsultarSunat').fadeOut();
			$('#RD_InfoEstadoDocumento').fadeOut();
			$('#RD_InfoEstadoCdr').fadeOut();
			$('#RD_InfoBtnVistaPrevia').fadeOut();
			$('#RD_InfoSemanaProgramacion').fadeOut();
			$('#RD_InfoAlertaSemana').fadeOut();
			$('#RD_InfoFechaEmision').fadeOut();
			$('#RD_InfoFechaVencimiento').fadeOut();
			$('#RD_InfoSerieDocumento').fadeOut();
			$('#RD_InfoNumeroDocumento').fadeOut();


			// Muestra
			ClsDsblMDL('#RD_iptEmpresa');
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
			$('#RD_InfoTipoMoneda').fadeIn();
			ClsDsblMDL('#RD_iptTipoMoneda', false);
			$('#RD_InfoImporte').fadeIn();
			ClsDsblMDL('#RD_iptImporte', false);
			$('#RD_InfoTipoPago').fadeIn();
			ClsDsblMDL('#RD_iptTipoPago', false);
			$('#RD_InfoFormaPago').fadeIn();
			ClsDsblMDL('#RD_iptFormaPago', false);
			$('#RD_InfoContiene').fadeIn();
			ClsDsblMDL('#RD_iptContiene', false);
			$('#RD_InfoObservacion').fadeIn();
			ClsDsblMDL('#RD_iptObservacion', false);
			$('#RD_InfoObservacion').removeClass().addClass('mdl-cell mdl-cell--6-col');
			$('#RD_InfoArchivos').fadeIn();
			$('#RD_InfoBtnVolver').fadeIn();
			$('#RD_InfoBtnGuardar').fadeIn();
			$('#RD_InfoFechaVencimientoOrden').fadeIn();
			ClsDsblMDL('#RD_iptFechaVencimientoOrden', false);
			_RD_iptFechaVencimientoOrden.enable(true);
			$('#RD_InfoBtnBuscarSemana').fadeIn();
			ClsDsblMDL('#RD_btnBuscarSemana', false);
			$('#RD_InfoSemPro').fadeIn();
			ClsDsblMDL('#RD_iptSemPro', false);
		}

		function showFieldsServiciosPublicos() {
			// Oculta espacios adicionales
			$('#RD_InfoEspacio').fadeOut();
			$('#RD_InfoEspacio2').fadeOut();
			$('#RD_InfoExoneracionRetencion').fadeOut();

			// Oculta campos
			$('#RD_InfoImportarXml').fadeOut();
			$('#RD_InfoImportarCdr').fadeOut();
			$('#RD_InfoTipoMotivo').fadeOut();
			$('#RD_InfoTipoNotaCredito').fadeOut();
			$('#RD_InfoTipoNotaDebito').fadeOut();
			$('#RD_InfoCodigoCdaDocumento').fadeOut();
			$('#RD_InfoSerieDocumento').fadeOut();
			$('#RD_InfoNumeroDocumento').fadeOut();
			$('#RD_InfoNumeroSuceDocumento').fadeOut();
			$('#RD_InfoPorcentajeIgv').fadeOut();
			$('#RD_InfoMontoPorcentajeIgv').fadeOut();
			$('#RD_InfoBtnConsultarSunat').fadeOut();
			$('#RD_InfoEstadoDocumento').fadeOut();
			$('#RD_InfoEstadoCdr').fadeOut();
			$('#RD_InfoBtnVistaPrevia').fadeOut();
			$('#RD_InfoContiene').fadeOut();
			//agregado
			$('#RD_InfoSemanaProgramacion').fadeOut();
			$('#RD_InfoAlertaSemana').fadeOut();

			// Muestra
			ClsDsblMDL('#RD_iptEmpresa');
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
			ClsDsblMDL('#RD_iptTipoMoneda', false);
			$('#RD_InfoImporte').fadeIn();
			ClsDsblMDL('#RD_iptImporte', false);
			$('#RD_InfoTipoPago').fadeIn();
			ClsDsblMDL('#RD_iptTipoPago', false);
			$('#RD_InfoFormaPago').fadeIn();
			ClsDsblMDL('#RD_iptFormaPago', false);
			//$('#RD_InfoSemanaProgramacion').fadeIn(); ClsDsblMDL('#RD_iptPeriodoSemana', false);
			$('#RD_InfoObservacion').fadeIn();
			ClsDsblMDL('#RD_iptObservacion', false);
			$('#RD_InfoObservacion').removeClass().addClass('mdl-cell mdl-cell--9-col');
			$('#RD_InfoArchivos').fadeIn();
			$('#RD_InfoBtnVolver').fadeIn();
			$('#RD_InfoBtnGuardar').fadeIn();
			//agregado
			$('#RD_InfoFechaVencimientoOrden').fadeIn();
			ClsDsblMDL('#RD_iptFechaVencimientoOrden', false);
			_RD_iptFechaVencimientoOrden.enable(true);
			$('#RD_InfoBtnBuscarSemana').fadeIn();
			ClsDsblMDL('#RD_btnBuscarSemana', false);
			$('#RD_InfoSemPro').fadeIn();
			ClsDsblMDL('#RD_iptSemPro', false);

		}

		function showFieldsFacturaNoDomiciliada() {
			// Oculta espacios adicionales
			$('#RD_InfoEspacio').fadeOut();
			$('#RD_InfoEspacio2').fadeOut();
			$('#RD_InfoExoneracionRetencion').fadeOut();

			// Oculta campos
			$('#RD_InfoImportarXml').fadeOut();
			$('#RD_InfoImportarCdr').fadeOut();
			$('#RD_InfoTipoMotivo').fadeOut();
			$('#RD_InfoTipoNotaCredito').fadeOut();
			$('#RD_InfoTipoNotaDebito').fadeOut();
			$('#RD_InfoSerieDocumento').fadeOut();
			$('#RD_InfoBtnBuscarRuc ').fadeOut();
			$('#RD_InfoDireccionRemitente').fadeOut();
			$('#RD_InfoEstadoRemitente').fadeOut();
			$('#RD_InfoCondicionRemitente').fadeOut();
			$('#RD_InfoNumeroSuministroDocumento').fadeOut();
			$('#RD_InfoNumeroReciboDocumento').fadeOut();
			$('#RD_InfoCodigoCdaDocumento').fadeOut();
			$('#RD_InfPeriodoFacturacionDocumento').fadeOut();
			$('#RD_InfoNumeroSuceDocumento').fadeOut();
			$('#RD_InfoBtnConsultarSunat').fadeOut();
			$('#RD_InfoEstadoDocumento').fadeOut();
			$('#RD_InfoEstadoCdr').fadeOut();
			$('#RD_InfoBtnVistaPrevia').fadeOut();
			$('#RD_InfoContiene').fadeOut();
			//agregado
			$('#RD_InfoSemanaProgramacion').fadeOut();
			$('#RD_InfoAlertaSemana').fadeOut();

			// Muestra
			ClsDsblMDL('#RD_iptEmpresa');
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
			ClsDsblMDL('#RD_iptTipoMoneda', false);
			$('#RD_InfoImporte').fadeIn();
			ClsDsblMDL('#RD_iptImporte', false);
			$('#RD_InfoPorcentajeIgv').fadeIn();
			ClsDsblMDL('#RD_iptPorcentajeIgv', false);
			$('#RD_InfoMontoPorcentajeIgv').fadeIn();
			ClsDsblMDL('#RD_iptMontoPorcentajeIgv', false);
			$('#RD_InfoTipoPago').fadeIn();
			ClsDsblMDL('#RD_iptTipoPago', false);
			$('#RD_InfoFormaPago').fadeIn();
			ClsDsblMDL('#RD_iptFormaPago', false);
			//$('#RD_InfoSemanaProgramacion').fadeIn(); ClsDsblMDL('#RD_iptPeriodoSemana', false);
			$('#RD_InfoObservacion').fadeIn();
			ClsDsblMDL('#RD_iptObservacion', false);
			$('#RD_InfoObservacion').removeClass().addClass('mdl-cell mdl-cell--12-col');
			$('#RD_InfoArchivos').fadeIn();
			$('#RD_InfoBtnVolver').fadeIn();
			$('#RD_InfoBtnGuardar').fadeIn();
			//agregado
			$('#RD_InfoFechaVencimientoOrden').fadeIn();
			ClsDsblMDL('#RD_iptFechaVencimientoOrden', false);
			_RD_iptFechaVencimientoOrden.enable(true);
			$('#RD_InfoBtnBuscarSemana').fadeIn();
			ClsDsblMDL('#RD_btnBuscarSemana', false);
			$('#RD_InfoSemPro').fadeIn();
			ClsDsblMDL('#RD_iptSemPro', false);
		}

		function showFieldsReciboPorHonorarioElectronico() {
			// Oculta campos
			$('#RD_InfoImportarCdr').fadeOut();
			$('#RD_InfoTipoMotivo').fadeOut();
			$('#RD_InfoTipoNotaCredito').fadeOut();
			$('#RD_InfoTipoNotaDebito').fadeOut();
			$('#RD_InfoNumeroSuministroDocumento').fadeOut();
			$('#RD_InfoNumeroReciboDocumento').fadeOut();
			$('#RD_InfoCodigoCdaDocumento').fadeOut();
			$('#RD_InfPeriodoFacturacionDocumento').fadeOut();
			$('#RD_InfoNumeroSuceDocumento').fadeOut();
			$('#RD_InfoPorcentajeIgv').fadeOut();
			$('#RD_InfoMontoPorcentajeIgv').fadeOut();
			$('#RD_InfoEstadoCdr').fadeOut();
			$('#RD_InfoContiene').fadeOut();
			//agregado
			$('#RD_InfoSemanaProgramacion').fadeOut();
			$('#RD_InfoAlertaSemana').fadeOut();

			// Muestra espacios adicionales
			$('#RD_InfoEspacio').fadeIn();
			$('#RD_InfoEspacio2').fadeIn();

			// Muestra campos
			SetDsblMDL('#RD_iptEmpresa');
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
			SetDsblMDL('#RD_btnVistaPrevia', false);
			//$('#RD_InfoSemanaProgramacion').fadeIn(); SetDsblMDL('#RD_iptPeriodoSemana', false);
			$('#RD_InfoObservacion').fadeIn();
			SetDsblMDL('#RD_iptObservacion', false);
			$('#RD_InfoObservacion').removeClass().addClass('mdl-cell mdl-cell--9-col');
			$('#RD_InfoArchivos').fadeIn();
			$('#RD_InfoBtnVolver').fadeIn();
			$('#RD_InfoBtnGuardar').fadeIn();
			//agregado
			$('#RD_InfoFechaVencimientoOrden').fadeIn();
			SetDsblMDL('#RD_iptFechaVencimientoOrden', false);
			_RD_iptFechaVencimientoOrden.enable(false);
			$('#RD_InfoBtnBuscarSemana').fadeIn();
			SetDsblMDL('#RD_btnBuscarSemana', false);
			$('#RD_InfoSemPro').fadeIn();
			SetDsblMDL('#RD_iptSemPro', false);
		}

		function showFieldsNotaCreditoElectronica() {
			// Oculta espacios adicionales
			$('#RD_InfoEspacio2').fadeOut();

			// Oculta campos
			$('#RD_InfoImportarCdr').fadeOut();
			$('#RD_InfoTipoMotivo').fadeOut();
			$('#RD_InfoNumeroSuministroDocumento').fadeOut();
			$('#RD_InfoNumeroReciboDocumento').fadeOut();
			$('#RD_InfoCodigoCdaDocumento').fadeOut();
			$('#RD_InfoFechaVencimiento').fadeOut();
			$('#RD_InfoTipoNotaDebito').fadeOut();
			$('#RD_InfPeriodoFacturacionDocumento').fadeOut();
			$('#RD_InfoNumeroSuceDocumento').fadeOut();
			$('#RD_InfoReferencia').fadeOut();
			$('#RD_InfoPorcentajeIgv').fadeOut();
			$('#RD_InfoMontoPorcentajeIgv').fadeOut();
			$('#RD_InfoTipoPago').fadeOut();
			$('#RD_InfoFormaPago').fadeOut();
			$('#RD_InfoEstadoCdr').fadeOut();
			$('#RD_InfoContiene').fadeOut();
			$('#RD_InfoSemanaProgramacion').fadeOut();
			//agregado
			$('#RD_InfoFechaVencimientoOrden').fadeOut();
			$('#RD_InfoSemPro').fadeOut();
			$('#RD_InfoBtnBuscarSemana').fadeOut();
			$('#RD_InfoAlertaSemana').fadeOut();

			// Muestra espacios adicionales
			$('#RD_InfoEspacio').fadeIn();

			// Muestra campos
			SetDsblMDL('#RD_iptEmpresa');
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
			$('#RD_InfoTipoNotaCredito').fadeIn();
			SetDsblMDL('#RD_iptTipoNotaCredito', false);
			$('#RD_InfoSerieDocumento').fadeIn();
			SetDsblMDL('#RD_iptSerieDocumento', false);
			$('#RD_InfoNumeroDocumento').fadeIn();
			SetDsblMDL('#RD_iptNumeroDocumento', false);
			$('#RD_InfoFechaEmision').fadeIn();
			SetDsblMDL('#RD_iptFechaEmision', false);
			_RD_iptFechaEmision.enable(false);
			$('#RD_InfoTipoMoneda').fadeIn();
			SetDsblMDL('#RD_iptTipoMoneda', false);
			$('#RD_InfoImporte').fadeIn();
			SetDsblMDL('#RD_iptImporte', false);
			$('#RD_InfoEstadoDocumento').fadeIn();
			SetDsblMDL('#RD_iptEstadoDocumento', false);
			$('#RD_InfoBtnConsultarSunat').fadeIn();
			SetDsblMDL('#RD_iptConsultarSunat', false);
			$('#RD_InfoBtnVistaPrevia').fadeIn();
			SetDsblMDL('#RD_btnVistaPrevia', false);
			$('#RD_InfoObservacion').fadeIn();
			SetDsblMDL('#RD_iptObservacion', false);
			$('#RD_InfoObservacion').removeClass().addClass('mdl-cell mdl-cell--12-col');
			$('#RD_InfoArchivos').fadeIn();
			$('#RD_InfoBtnVolver').fadeIn();
			$('#RD_InfoBtnGuardar').fadeIn();
		}

		function showFieldsNotaCreditoManual() {
			// Oculta espacios adicionales
			$('#RD_InfoEspacio').fadeOut();
			$('#RD_InfoEspacio2').fadeOut();
			$('#RD_InfoExoneracionRetencion').fadeOut();

			// Oculta
			$('#RD_InfoImportarXml').fadeOut();
			$('#RD_InfoImportarCdr').fadeOut();
			$('#RD_InfoTipoMotivo').fadeOut();
			$('#RD_InfoNumeroSuministroDocumento').fadeOut();
			$('#RD_InfoNumeroReciboDocumento').fadeOut();
			$('#RD_InfoCodigoCdaDocumento').fadeOut();
			$('#RD_InfoFechaVencimiento').fadeOut();
			$('#RD_InfoTipoNotaDebito').fadeOut();
			$('#RD_InfPeriodoFacturacionDocumento').fadeOut();
			$('#RD_InfoNumeroSuceDocumento').fadeOut();
			$('#RD_InfoReferencia').fadeOut();
			$('#RD_InfoPorcentajeIgv').fadeOut();
			$('#RD_InfoMontoPorcentajeIgv').fadeOut();
			$('#RD_InfoTipoPago').fadeOut();
			$('#RD_InfoFormaPago').fadeOut();
			$('#RD_InfoBtnConsultarSunat').fadeOut();
			$('#RD_InfoEstadoDocumento').fadeOut();
			$('#RD_InfoEstadoCdr').fadeOut();
			$('#RD_InfoBtnVistaPrevia').fadeOut();
			$('#RD_InfoContiene').fadeOut();
			$('#RD_InfoSemanaProgramacion').fadeOut();
			//agregado
			$('#RD_InfoFechaVencimientoOrden').fadeOut();
			$('#RD_InfoSemPro').fadeOut();
			$('#RD_InfoBtnBuscarSemana').fadeOut();
			$('#RD_InfoAlertaSemana').fadeOut();

			// Muestra
			ClsDsblMDL('#RD_iptEmpresa');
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
			$('#RD_InfoTipoNotaCredito').fadeIn();
			ClsDsblMDL('#RD_iptTipoNotaCredito', false);
			$('#RD_InfoSerieDocumento').fadeIn();
			ClsDsblMDL('#RD_iptSerieDocumento', false);
			$('#RD_InfoNumeroDocumento').fadeIn();
			ClsDsblMDL('#RD_iptNumeroDocumento', false);
			$('#RD_InfoFechaEmision').fadeIn();
			ClsDsblMDL('#RD_iptFechaEmision', false);
			_RD_iptFechaEmision.enable(true);
			$('#RD_InfoTipoMoneda').fadeIn();
			ClsDsblMDL('#RD_iptTipoMoneda', false);
			$('#RD_InfoImporte').fadeIn();
			ClsDsblMDL('#RD_iptImporte', false);
			$('#RD_InfoObservacion').fadeIn();
			ClsDsblMDL('#RD_iptObservacion', false);
			$('#RD_InfoObservacion').removeClass().addClass('mdl-cell mdl-cell--6-col');
			$('#RD_InfoArchivos').fadeIn();
			$('#RD_InfoBtnVolver').fadeIn();
			$('#RD_InfoBtnGuardar').fadeIn();
		}

		function showFieldsNotaDebitoElectronica() {
			// Oculta espacios adicionales
			$('#RD_InfoEspacio2').fadeOut();

			// Oculta campos
			$('#RD_InfoImportarCdr').fadeOut();
			$('#RD_InfoTipoMotivo').fadeOut();
			$('#RD_InfoNumeroSuministroDocumento').fadeOut();
			$('#RD_InfoNumeroReciboDocumento').fadeOut();
			$('#RD_InfoCodigoCdaDocumento').fadeOut();
			$('#RD_InfoFechaVencimiento').fadeOut();
			$('#RD_InfoTipoNotaCredito').fadeOut();
			$('#RD_InfPeriodoFacturacionDocumento').fadeOut();
			$('#RD_InfoNumeroSuceDocumento').fadeOut();
			$('#RD_InfoReferencia').fadeOut();
			$('#RD_InfoPorcentajeIgv').fadeOut();
			$('#RD_InfoMontoPorcentajeIgv').fadeOut();
			$('#RD_InfoTipoPago').fadeOut();
			$('#RD_InfoFormaPago').fadeOut();
			$('#RD_InfoEstadoCdr').fadeOut();
			$('#RD_InfoContiene').fadeOut();
			$('#RD_InfoSemanaProgramacion').fadeOut();
			//agregado
			$('#RD_InfoFechaVencimientoOrden').fadeOut();
			$('#RD_InfoBtnBuscarSemana').fadeOut();
			$('#RD_InfoSemPro').fadeOut();
			$('#RD_InfoAlertaSemana').fadeOut();

			// Muestra espacios adicionales
			$('#RD_InfoEspacio').fadeIn();

			// Muestra campos
			SetDsblMDL('#RD_iptEmpresa');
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
			$('#RD_InfoTipoNotaDebito').fadeIn();
			SetDsblMDL('#RD_iptTipoNotaDebito', false);
			$('#RD_InfoSerieDocumento').fadeIn();
			SetDsblMDL('#RD_iptSerieDocumento', false);
			$('#RD_InfoNumeroDocumento').fadeIn();
			SetDsblMDL('#RD_iptNumeroDocumento', false);
			$('#RD_InfoFechaEmision').fadeIn();
			SetDsblMDL('#RD_iptFechaEmision', false);
			_RD_iptFechaEmision.enable(false);
			$('#RD_InfoTipoMoneda').fadeIn();
			SetDsblMDL('#RD_iptTipoMoneda', false);
			$('#RD_InfoImporte').fadeIn();
			SetDsblMDL('#RD_iptImporte', false);
			$('#RD_InfoEstadoDocumento').fadeIn();
			SetDsblMDL('#RD_iptEstadoDocumento', false);
			$('#RD_InfoBtnConsultarSunat').fadeIn();
			SetDsblMDL('#RD_iptConsultarSunat', false);
			$('#RD_InfoBtnVistaPrevia').fadeIn();
			SetDsblMDL('#RD_btnVistaPrevia', false);
			$('#RD_InfoObservacion').fadeIn();
			SetDsblMDL('#RD_iptObservacion', false);
			$('#RD_InfoObservacion').removeClass().addClass('mdl-cell mdl-cell--12-col');
			$('#RD_InfoArchivos').fadeIn();
			$('#RD_InfoBtnVolver').fadeIn();
			$('#RD_InfoBtnGuardar').fadeIn();
		}

		function showFieldsNotaDebitoManual() {
			// Oculta espacios adicionales
			$('#RD_InfoEspacio').fadeOut();
			$('#RD_InfoEspacio2').fadeOut();
			$('#RD_InfoExoneracionRetencion').fadeOut();

			// Oculta
			$('#RD_InfoImportarXml').fadeOut();
			$('#RD_InfoImportarCdr').fadeOut();
			$('#RD_InfoTipoMotivo').fadeOut();
			$('#RD_InfoNumeroSuministroDocumento').fadeOut();
			$('#RD_InfoNumeroReciboDocumento').fadeOut();
			$('#RD_InfoCodigoCdaDocumento').fadeOut();
			$('#RD_InfoFechaVencimiento').fadeOut();
			$('#RD_InfoTipoNotaCredito').fadeOut();
			$('#RD_InfPeriodoFacturacionDocumento').fadeOut();
			$('#RD_InfoNumeroSuceDocumento').fadeOut();
			$('#RD_InfoReferencia').fadeOut();
			$('#RD_InfoPorcentajeIgv').fadeOut();
			$('#RD_InfoMontoPorcentajeIgv').fadeOut();
			$('#RD_InfoTipoPago').fadeOut();
			$('#RD_InfoFormaPago').fadeOut();
			$('#RD_InfoBtnConsultarSunat').fadeOut();
			$('#RD_InfoEstadoDocumento').fadeOut();
			$('#RD_InfoEstadoCdr').fadeOut();
			$('#RD_InfoBtnVistaPrevia').fadeOut();
			$('#RD_InfoContiene').fadeOut();
			$('#RD_InfoSemanaProgramacion').fadeOut();
			//agregado
			$('#RD_InfoFechaVencimientoOrden').fadeOut();
			$('#RD_InfoSemPro').fadeOut();
			$('#RD_InfoBtnBuscarSemana').fadeOut();
			$('#RD_InfoAlertaSemana').fadeOut();

			// Muestra campos
			ClsDsblMDL('#RD_iptEmpresa');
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
			$('#RD_InfoTipoNotaDebito').fadeIn();
			ClsDsblMDL('#RD_iptTipoNotaDebito', false);
			$('#RD_InfoSerieDocumento').fadeIn();
			ClsDsblMDL('#RD_iptSerieDocumento', false);
			$('#RD_InfoNumeroDocumento').fadeIn();
			ClsDsblMDL('#RD_iptNumeroDocumento', false);
			$('#RD_InfoFechaEmision').fadeIn();
			ClsDsblMDL('#RD_iptFechaEmision', false);
			_RD_iptFechaEmision.enable(true);
			$('#RD_InfoTipoMoneda').fadeIn();
			ClsDsblMDL('#RD_iptTipoMoneda', false);
			$('#RD_InfoImporte').fadeIn();
			ClsDsblMDL('#RD_iptImporte', false);
			$('#RD_InfoObservacion').fadeIn();
			ClsDsblMDL('#RD_iptObservacion', false);
			$('#RD_InfoObservacion').removeClass().addClass('mdl-cell mdl-cell--6-col');
			$('#RD_InfoArchivos').fadeIn();
			$('#RD_InfoBtnVolver').fadeIn();
			$('#RD_InfoBtnGuardar').fadeIn();
		}

		function showFieldsPlanillasTributos() {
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
			$('#RD_InfoCodigoCdaDocumento').fadeOut();
			$('#RD_InfPeriodoFacturacionDocumento').fadeOut();
			$('#RD_InfoNumeroSuceDocumento').fadeOut();
			$('#RD_InfoPorcentajeIgv').fadeOut();
			$('#RD_InfoMontoPorcentajeIgv').fadeOut();
			$('#RD_InfoBtnConsultarSunat').fadeOut();
			$('#RD_InfoEstadoDocumento').fadeOut();
			$('#RD_InfoEstadoCdr').fadeOut();
			$('#RD_InfoBtnVistaPrevia').fadeOut();
			$('#RD_InfoContiene').fadeOut();
			//agregado
			$('#RD_InfoSemanaProgramacion').fadeOut();
			$('#RD_InfoAlertaSemana').fadeOut();

			// Muestra
			ClsDsblMDL('#RD_iptEmpresa');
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
			ClsDsblMDL('#RD_iptTipoMoneda', false);
			$('#RD_InfoImporte').fadeIn();
			ClsDsblMDL('#RD_iptImporte', false);
			$('#RD_InfoTipoPago').fadeIn();
			ClsDsblMDL('#RD_iptTipoPago', false);
			$('#RD_InfoFormaPago').fadeIn();
			ClsDsblMDL('#RD_iptFormaPago', false);
			//$('#RD_InfoSemanaProgramacion').fadeIn(); ClsDsblMDL('#RD_iptPeriodoSemana', false);
			$('#RD_InfoObservacion').fadeIn();
			ClsDsblMDL('#RD_iptObservacion', false);
			$('#RD_InfoObservacion').removeClass().addClass('mdl-cell mdl-cell--9-col');
			$('#RD_InfoArchivos').fadeIn();
			$('#RD_InfoBtnVolver').fadeIn();
			$('#RD_InfoBtnGuardar').fadeIn();
			//agregado
			$('#RD_InfoFechaVencimientoOrden').fadeIn();
			ClsDsblMDL('#RD_iptFechaVencimientoOrden', false);
			_RD_iptFechaVencimientoOrden.enable(true);
			$('#RD_InfoBtnBuscarSemana').fadeIn();
			ClsDsblMDL('#RD_btnBuscarSemana', false);
			$('#RD_InfoSemPro').fadeIn();
			ClsDsblMDL('#RD_iptSemPro', false);
		}

		function showFieldsComprobantePagoBancario() {
			// Oculta espacios adicionales
			$('#RD_InfoEspacio').fadeOut();
			$('#RD_InfoEspacio2').fadeOut();
			$('#RD_InfoExoneracionRetencion').fadeOut();

			// Oculta campos
			$('#RD_InfoImportarXml').fadeOut();
			$('#RD_InfoImportarCdr').fadeOut();
			$('#RD_InfoTipoMotivo').fadeOut();
			$('#RD_InfoTipoNotaCredito').fadeOut();
			$('#RD_InfoTipoNotaDebito').fadeOut();
			$('#RD_InfoSerieDocumento').fadeOut();
			$('#RD_InfoNumeroDocumento').fadeOut();
			$('#RD_InfoBtnBuscarRuc ').fadeOut();
			$('#RD_InfoNumeroIdentidadRemitente').fadeOut();
			$('#RD_InfoNombreRemitente').fadeOut();
			$('#RD_InfoDireccionRemitente').fadeOut();
			$('#RD_InfoEstadoRemitente').fadeOut();
			$('#RD_InfoCondicionRemitente').fadeOut();
			$('#RD_InfoNumeroSuministroDocumento').fadeOut();
			$('#RD_InfPeriodoFacturacionDocumento').fadeOut();
			$('#RD_InfoPorcentajeIgv').fadeOut();
			$('#RD_InfoMontoPorcentajeIgv').fadeOut();
			$('#RD_InfoBtnConsultarSunat').fadeOut();
			$('#RD_InfoEstadoDocumento').fadeOut();
			$('#RD_InfoEstadoCdr').fadeOut();
			$('#RD_InfoBtnVistaPrevia').fadeOut();
			$('#RD_InfoContiene').fadeOut();
			//agregado
			$('#RD_InfoSemanaProgramacion').fadeOut();
			$('#RD_InfoAlertaSemana').fadeOut();

			// Muestra
			ClsDsblMDL('#RD_iptEmpresa');
			$('#RD_InfoDocumento').fadeIn();
			$('#RD_InfoNumeroReciboDocumento').fadeIn();
			ClsDsblMDL('#RD_iptNumeroReciboDocumento', false);
			$('#RD_InfoCodigoCdaDocumento').fadeIn();
			ClsDsblMDL('#RD_iptCodigoCdaDocumento', false);
			$('#RD_InfoFechaEmision').fadeIn();
			ClsDsblMDL('#RD_iptFechaEmision', false);
			_RD_iptFechaEmision.enable(true);
			$('#RD_InfoFechaVencimiento').fadeIn();
			ClsDsblMDL('#RD_iptFechaVencimiento', false);
			_RD_iptFechaVencimiento.enable(true);
			$('#RD_InfoNumeroSuceDocumento').fadeIn();
			ClsDsblMDL('#RD_ipNumeroSuceDocumento', false);
			$('#RD_InfoReferencia').fadeIn();
			ClsDsblMDL('#RD_iptReferencia', false);
			$('#RD_InfoReferencia').removeClass().addClass('mdl-cell mdl-cell--9-col');
			$('#RD_InfoTipoMoneda').fadeIn();
			ClsDsblMDL('#RD_iptTipoMoneda', false);
			$('#RD_InfoImporte').fadeIn();
			ClsDsblMDL('#RD_iptImporte', false);
			$('#RD_InfoTipoPago').fadeIn();
			SetDsblMDL('#RD_iptTipoPago', false);
			$("#RD_iptTipoPago option[value=2]").attr("selected", true);
			$('#RD_InfoFormaPago').fadeIn();
			SetDsblMDL('#RD_iptFormaPago', false);
			$("#RD_iptFormaPago option[value=2]").attr("selected", true);
			//$('#RD_InfoSemanaProgramacion').fadeIn(); ClsDsblMDL('#RD_iptPeriodoSemana', false);
			$('#RD_InfoObservacion').fadeIn();
			ClsDsblMDL('#RD_iptObservacion', false);
			$('#RD_InfoObservacion').removeClass().addClass('mdl-cell mdl-cell--9-col');
			$('#RD_InfoArchivos').fadeIn();
			$('#RD_InfoBtnVolver').fadeIn();
			$('#RD_InfoBtnGuardar').fadeIn();
			//agregado
			$('#RD_InfoFechaVencimientoOrden').fadeIn();
			ClsDsblMDL('#RD_iptFechaVencimientoOrden', false);
			_RD_iptFechaVencimientoOrden.enable(true);
			$('#RD_InfoBtnBuscarSemana').fadeIn();
			ClsDsblMDL('#RD_btnBuscarSemana', false);
			$('#RD_InfoSemPro').fadeIn();
			ClsDsblMDL('#RD_iptSemPro', false);
		}

		function hideForm() {
			$('#RD_InfoDocumento').fadeOut();
			$('#RD_InfoArchivos').fadeOut();
			$('#RD_InfoBtnVolver').fadeOut();
			$('#RD_InfoBtnGuardar').fadeOut();
		}
	}

	function modalAlert(data){
    	
    	$("#modalAlert i").removeClass();
    	
    	(data.type == 1) ? $("#modalAlert i").addClass(' yellow exclamation triangle icon') : '';   // Alerta
    	(data.type == 2) ? $("#modalAlert i").addClass(' red times icon') : ''; // Error
    	(data.type == 3) ? $("#modalAlert i").addClass('green check icon') : ''; // Exito
    	
    	$("#modalAlert .titulo").text(data.msg);
    	$("#modalAlert .detalles p").empty();
    	$("#modalAlert .detalles p").append(data.details);
                
        $('#modalAlert').modal({
            closable: false,
        }).modal('show');
        $("#modalAlert i").transition({
        	animation: 'tada',
        	duration: 3000,
        	onComplete : function() {
        		$('#modalAlert').modal({
        			onHidden: function(){
        				(data.empty) ? cardPersonaEmpty() : '';
        				(data.select) ? $("#"+data.select).select() : '';
        				(data.select) ? $("#"+data.select).val('') : '';
        			}
        		}).modal('hide');
        	}
        });
        
        
    }
</script>