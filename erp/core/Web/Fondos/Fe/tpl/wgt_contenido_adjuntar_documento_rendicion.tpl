<form class="mdl-grid" name="frm" id="MF_frmAdjuntarDocumento"
    action="/documentos/wsg/procesos-registro-documento/guardar-documento-temporal" method="post">
    <input type="hidden" name="RD_iptIdFondoTemporal" id="RD_iptIdFondoTemporal" value="{{_idFondoTemporal}}">
    <input type="hidden" name="RD_iptMotivoSustento" id="RD_iptMotivoSustento" value="{{_motivo}}">
    
    <input type="hidden" name="RD_iptNameEmpresa" id="RD_iptNameEmpresa" value="{{ nameEmpresa }}">
    <input type="hidden" name="RD_iptNameLocalidad" id="RD_iptNameLocalidad" value="{{ nameLocalidad }}">

    <!-- Cabecera -->
    <div
        class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
        <div class="mdl-grid">

            <!-- Clase de documento (Financiero, Interno, Servicios públicos, Otros) -->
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

            <!-- Tipo de documento -->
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

            <!-- Fecha de recepción -->
            <div class="mdl-cell mdl-cell--2-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext" style="padding:0;">
                    <input class="" name="RD_iptFechaRecepcion" id="RD_iptFechaRecepcion"
                        type="text" readonly>
                    <span class="mdl-textfield__error">Ingrese la fecha</span>
                </div>
            </div>

            <!-- Empresa -->
            <div class="mdl-cell mdl-cell--2-col">
                <div
                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext is-upgraded is-dirty">
                    <input type="hidden" name="RD_iptEmpresa" id="RD_iptEmpresa"
                        value="{{rsEmpresaEntornoTrabajo['emp_id']}}">
                    <input class="mdl-textfield__input" type="text" value="{{rsEmpresaEntornoTrabajo['emp_nombre']}}"
                        disabled>
                    <label class="mdl-textfield__label active" for="RD_iptEmpresa">Empresa</label>
                </div>
            </div>

            <!-- Área -->
            <div class="mdl-cell mdl-cell--2-col">
                <div
                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext is-upgraded is-dirty">
                    <input type="hidden" name="RD_iptEmpresaArea" id="RD_iptEmpresaArea"
                        value="{{rsEmpresaArea['id']}}">
                    <input class="mdl-textfield__input" type="text" value="{{rsEmpresaArea['nombre']}}" disabled>
                    <label class="mdl-textfield__label active" for="RD_iptEmpresaArea">Área</label>
                </div>
            </div>

            <!-- Localidad -->
            <div class="mdl-cell mdl-cell--2-col">
                <div
                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext is-upgraded is-dirty">
                    <input type="hidden" name="RD_iptLocalidad" id="RD_iptLocalidad" value="{{rsLocalidad['loc_id']}}">
                    <input class="mdl-textfield__input" type="text" value="{{rsLocalidad['loc_nombre']}}" disabled>
                    <label class="mdl-textfield__label active" for="RD_iptLocalidad">Localidad</label>
                </div>
            </div>

        </div>
    </div>

    <!-- Cuerpo del documento -->
    <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp"
        id="RD_InfoDocumento" style="display: none;">
        <div class="mdl-grid">
            <!-- Seleccione XML -->
            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone" id="RD_InfoImportarXml"
                style="display: none;">
            	
            	<label for="RD_iptDocumentoXml" class="ui fluid primary icon button looping pulsating transition">
					<i class="file code icon"></i>
					Seleccione Xml
				</label>
				<input name="RD_iptDocumentoXml" id="RD_iptDocumentoXml" type="file" class="ui invisible error file input"/>
				<input type="hidden" name="RD_iptNombreDocumento" id="RD_iptNombreDocumento" value="" />
				<input type="hidden" name="RD_iptJsonDocumento" id="RD_iptJsonDocumento" value="" />
            
            </div>

            <!-- Seleccione CDR -->
            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone" id="RD_InfoImportarCdr"
                style="display: none;">
            	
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

            <!-- Tipo de motivo | (Otros | planillas/tributos) -->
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

            <!-- Botón buscar RUC -->
            <div class="mdl-cell mdl-cell--1-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-typography--text-left mdl-cell--middle"
                id="RD_InfoBtnBuscarRuc" style="display: none;">
                <button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored"
                    id="RD_btnBuscarRuc" disabled>
                    <i class="material-icons">search</i>
                </button>
            </div>

            <!-- DNI/RUC cliente | Financiero | Servicios públicos | (Otros | Factura no domiciliada/Otros) -->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoNumeroIdentidadRemitente" style="display: none;">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptNumeroIdentidadRemitente"
                        id="RD_iptNumeroIdentidadRemitente" type="text" disabled>
                    <label class="mdl-textfield__label" for="RD_iptNumeroIdentidadRemitente">DNI/RUC Remitente</label>
                    <span class="mdl-textfield__error RD_iptNumeroIdentidadRemitente">Ingrese el número</span>
                </div>
            </div>

            <!-- Persona/Empresa cliente | Financiero | Servicios públicos | (Otros | Factura no domiciliada/Otros) -->
            <div class="mdl-cell mdl-cell--8-col" id="RD_InfoNombreRemitente" style="display: none;">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptNombreRemitente" id="RD_iptNombreRemitente"
                        type="text" readonly disabled>
                    <label class="mdl-textfield__label" for="RD_iptNombreRemitente">Persona/Empresa</label>
                    <span class="mdl-textfield__error">Ingrese razón social del remitente</span>
                </div>
            </div>

            <!-- Dirección cliente | Financiero | Servicios públicos -->
            <div class="mdl-cell mdl-cell--8-col" id="RD_InfoDireccionRemitente" style="display: none;">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptDireccionRemitente" id="RD_iptDireccionRemitente"
                        type="text" readonly disabled>
                    <label class="mdl-textfield__label" for="RD_iptDireccionRemitente">Dirección Persona/Empresa</label>
                    <span class="mdl-textfield__error">Ingrese dirección del remitente</span>
                </div>
            </div>

            <!-- Estado cliente | Financiero | Servicios públicos -->
            <div class="mdl-cell mdl-cell--2-col" id="RD_InfoEstadoRemitente" style="display: none;">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptEstadoRemitente" id="RD_iptEstadoRemitente"
                        type="text" readonly disabled>
                    <label class="mdl-textfield__label" for="RD_iptEstadoRemitente">Estado</label>
                    <span class="mdl-textfield__error">Ingrese estado del remitente</span>
                </div>
            </div>

            <!-- Condición cliente | Financiero | Servicios públicos -->
            <div class="mdl-cell mdl-cell--2-col" id="RD_InfoCondicionRemitente" style="display: none;">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptCondicionRemitente" id="RD_iptCondicionRemitente"
                        type="text" readonly disabled>
                    <label class="mdl-textfield__label" for="RD_iptCondicionRemitente">Condición</label>
                    <span class="mdl-textfield__error">Ingrese condición del remitente</span>
                </div>
            </div>

            <!-- Serie documento | (Financiero | factura electrónica y manual/ rhe y rh manual) -->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoSerieDocumento" style="display: none;">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptSerieDocumento" id="RD_iptSerieDocumento"
                        type="text" disabled>
                    <label class="mdl-textfield__label" for="RD_iptSerieDocumento">Serie</label>
                    <span class="mdl-textfield__error">Ingrese la serie</span>
                </div>
            </div>

            <!-- Número documento | (Financiero | factura electrónica y manual/ rhe y rh manual) | (Otros | factura no domiciliada) -->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoNumeroDocumento" style="display: none;">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptNumeroDocumento" id="RD_iptNumeroDocumento"
                        type="text" disabled>
                    <label class="mdl-textfield__label" for="RD_iptNumeroDocumento">Número</label>
                    <span class="mdl-textfield__error">Ingrese el número</span>
                </div>
            </div>

            <!-- Número suministro | Servicios públicos -->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoNumeroSuministroDocumento" style="display: none;">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptNumeroSuministroDocumento"
                        id="RD_iptNumeroSuministroDocumento" type="text">
                    <label class="mdl-textfield__label" for="RD_iptNumeroSuministroDocumento">Número Suministro</label>
                    <span class="mdl-textfield__error RD_iptNumeroSuministroDocumento">Ingrese el nro. suministro</span>
                </div>
            </div>

            <!-- Número recibo | Servicios públicos -->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoNumeroReciboDocumento" style="display: none;">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptNumeroReciboDocumento"
                        id="RD_iptNumeroReciboDocumento" type="text">
                    <label class="mdl-textfield__label" for="RD_iptNumeroReciboDocumento">Número recibo</label>
                    <span class="mdl-textfield__error RD_iptNumeroReciboDocumento">Ingrese el nro. recibo</span>
                </div>
            </div>

            <!-- Fecha de emisión | factura electrónica | factura manual | Servicios públicos | Factura no domiciliada | RHE | Planilla | Tributo-->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoFechaEmision" style="display: none;">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label" style="padding: 0;">
                    <input class="" name="RD_iptFechaEmision" id="RD_iptFechaEmision" type="text"
                        disabled>
                    <span class="mdl-textfield__error">Ingrese la fecha</span>
                </div>
            </div>

            <!-- Fecha de vencimiento | factura electrónica | factura manual | servicios públicos | factura no domiciliada | rhe | planillas | tributos -->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoFechaVencimiento" style="display: none;">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label" style="padding: 0;">
                    <input class="" name="RD_iptFechaVencimiento" id="RD_iptFechaVencimiento"
                        type="text" disabled>
                    <span class="mdl-textfield__error">Ingrese la fecha</span>
                </div>
            </div>

            <!-- Período de facturación | Servicios públicos -->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfPeriodoFacturacionDocumento" style="display: none;">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_ipPeriodoFacturacionDocumento"
                        id="RD_ipPeriodoFacturacionDocumento" type="text">
                    <label class="mdl-textfield__label" for="RD_ipPeriodoFacturacionDocumento">Periodo
                        facturación</label>
                    <span class="mdl-textfield__error RD_ipPeriodoFacturacionDocumento">Ingrese el periodo</span>
                </div>
            </div>

            <!-- Referencia | servicios públicos | factura no domiciliada | rhe | planillas | tributos -->
            <div class="mdl-cell mdl-cell--9-col" id="RD_InfoReferencia" style="display: none;">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <textarea class="mdl-textfield__input" type="text" rows="1" name="RD_iptReferencia"
                        id="RD_iptReferencia" disabled></textarea>
                    <label class="mdl-textfield__label" for="RD_iptReferencia">Referencia</label>
                    <span class="mdl-textfield__error">Ingrese la referencia</span>
                </div>
            </div>
            
    		<!-- Correlativo | todo -->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoCorrelativo" style="display: none;">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptCorrelativo" id="RD_iptCorrelativo" type="text" value="{{ correlativo }}" readonly>
                    <label class="mdl-textfield__label" for="RD_iptCorrelativo">Correlativo</label>
                    <span class="mdl-textfield__error">Ingrese el correlativo</span>
                </div>
            </div>

            <!-- Tipo de moneda | todo -->
            <div class="mdl-cell mdl-cell--2-col" id="RD_InfoTipoMoneda" style="display: none;">
                <div
                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext is-upgraded is-dirty">
                    <input type="hidden" name="RD_iptTipoMoneda" id="RD_iptTipoMoneda"
                        value="{{rsTipoMoneda['tim_id']}}">
                    <input class="mdl-textfield__input" type="text" value="{{rsTipoMoneda['tim_descripcion']}}"
                        disabled>
                    <label class="mdl-textfield__label active" for="RD_iptTipoMoneda">Moneda</label>
                </div>
            </div>

            <!-- Importe | todo -->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoImporte" style="display: none;">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptImporte" id="RD_iptImporte" type="text" disabled>
                    <label class="mdl-textfield__label" for="RD_iptImporte">Importe</label>
                    <span class="mdl-textfield__error">Ingrese el monto</span>
                </div>
            </div>

            <!-- Porcentaje IGV | factura no domiciliada -->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoPorcentajeIgv" style="display: none;">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptPorcentajeIgv" id="RD_iptPorcentajeIgv" type="text">
                    <label class="mdl-textfield__label" for="RD_iptPorcentajeIgv">% IGV</label>
                    <span class="mdl-textfield__error">Ingrese el porcentaje</span>
                </div>
            </div>

            <!-- Monto IGV | factura no domiciliada -->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoMontoPorcentajeIgv" style="display: none;">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptMontoPorcentajeIgv" id="RD_iptMontoPorcentajeIgv"
                        type="text">
                    <label class="mdl-textfield__label" for="RD_iptMontoPorcentajeIgv">Monto % IGV</label>
                    <span class="mdl-textfield__error">Ingrese el monto %</span>
                </div>
            </div>

            <!-- Tipo de pago -->
            <div class="mdl-cell mdl-cell--2-col" id="RD_InfoTipoPago" style="display: none;">
                <div
                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext is-upgraded is-dirty">
                    <input type="hidden" name="RD_iptTipoPago" id="RD_iptTipoPago" value="{{rsDcnTipoPago['dtp_id']}}">
                    <input class="mdl-textfield__input" type="text" value="{{rsDcnTipoPago['dtp_nombre']}}" disabled>
                    <label class="mdl-textfield__label active" for="RD_iptTipoPago">Tipo pago</label>
                </div>
            </div>

            <!-- Forma de pago -->
            <div class="mdl-cell mdl-cell--2-col" id="RD_InfoFormaPago" style="display: none;">
                <div
                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext is-upgraded is-dirty">
                    <input type="hidden" name="RD_iptFormaPago" id="RD_iptFormaPago"
                        value="{{rsDcnFormaPago['dfp_id']}}">
                    <input class="mdl-textfield__input" type="text" value="{{rsDcnFormaPago['dfp_nombre']}}" disabled>
                    <label class="mdl-textfield__label active" for="RD_iptFormaPago">Forma pago</label>
                </div>
            </div>

            <!-- Estado SUNAT -->
            <div class="mdl-cell mdl-cell--2-col" id="RD_InfoEstadoDocumento" style="display: none;">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input type="hidden" name="RD_iptCodigoEstadoDocumento" id="RD_iptCodigoEstadoDocumento">
                    <input class="mdl-textfield__input" name="RD_iptEstadoDocumento" id="RD_iptEstadoDocumento"
                        type="text" readonly disabled>
                    <label id="label_estadoDocumentoSunatAutomatico" class="mdl-textfield__label"
                        for="RD_iptEstadoDocumento">Estado Sunat</label>
                    <label id="label_estadoDocumentoSunatManual">
                        <input type="checkbox" value="1" id="codigoEstadoDocumentoManual">
                        Validado manualmente
                    </label>
                    <span class="mdl-textfield__error">Consulte a SUNAT / Se requiere CDR</span>
                </div>
            </div>

            <!-- Botón para consultar el estado en SUNAT -->
            <div class="mdl-cell mdl-cell--1-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-typography--text-left mdl-cell--middle"
                id="RD_InfoBtnConsultarSunat" style="display: none;">
                <button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored"
                    id="RD_iptConsultarSunat" disabled>
                    <i class="material-icons">search</i>
                </button>
            </div>

            {# Este campo sirve para hacer espacio #}
            <div class="mdl-cell mdl-cell--7-col" id="RD_InfoEspacio2" style="display: none;">
                <input type="hidden" id="RD_iptEspacio2" value="" />
            </div>

            <!-- Exoneración de la retención -->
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

            <!-- Estado CDR -->
            <div class="mdl-cell mdl-cell--9-col" id="RD_InfoEstadoCdr" style="display: none;">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input type="hidden" name="RD_iptCodigoEstadoCdr" id="RD_iptCodigoEstadoCdr">
                    <input class="mdl-textfield__input" name="RD_iptEstadoCdr" id="RD_iptEstadoCdr" type="text"
                        title="Este campo se llena al cargar un archivo CDR" readonly disabled>
                    <label class="mdl-textfield__label" for="RD_iptEstadoCdr">Estado Cdr</label>
                    <span class="mdl-textfield__error">Consulte Cdr</span>
                </div>
            </div>

            <!-- Es letra/factura negociable -->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoContiene" style="display: none;">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <select class="mdl-textfield__input" name="RD_iptContiene" id="RD_iptContiene" disabled>
                        {#<option value="0">Seleccione...</option>#}
                        <option value="1">Ninguno</option>
                        {#<option value="2">Letra</option>
                        <option value="3">Factura negociable</option>#}
                    </select>
                    <label class="mdl-textfield__label" for="RD_iptContiene">Letra / F. Negociable</label>
                    <span class="mdl-textfield__error">Seleccione una opción</span>
                </div>
            </div>

            {#<div class="mdl-cell mdl-cell--3-col" id="RD_InfoSemanaProgramacion" style="display: none;">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <select class="mdl-textfield__input" name="RD_iptPeriodoSemana" id="RD_iptPeriodoSemana" {% if tipoUsuario == 6 or rsDcnDocumento['dcu_fod_id'] != '' %}
            disabled {% endif %}>
            <option value="0">Seleccione...</option>
            {% for itemPeriodoSemana in rsPeriodoSemanaIsoRestantes %}
            <option value="{{ itemPeriodoSemana['pdi_id'] }}"
                {% if rsDcnDocumento['dcu_pdi_id'] == itemPeriodoSemana['pdi_id'] %} selected="selected" {% endif %}
                {% if rsDcnDocumento['dcu_semana_vencimiento_format'] == itemPeriodoSemana['pdi_numero'] %}
                style="color: red;" title="Semana de programación según fecha de vencimiento" {% endif %}>Semana
                {{ itemPeriodoSemana['pdi_numero'] }} ({{ itemPeriodoSemana['pdi_fecha_inicio_format'] }} -
                {{ itemPeriodoSemana['pdi_fecha_fin_format'] }})</option>
            {% endfor %}
            </select>
            <label class="mdl-textfield__label" for="RD_iptPeriodoSemana">Semana de programación</label>
            <span class="mdl-textfield__error">Seleccione una semana</span>
        </div>
    </div>#}

    <!-- Fecha de vencimiento para la orden para llevarlo a documentos nuevo -->
    <!--<div class="mdl-cell mdl-cell--3-col" id="RD_InfoFechaVencimientoOrden" style="display: none;">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <input class="mdl-textfield__input" name="RD_iptFechaVencimientoOrden" id="RD_iptFechaVencimientoOrden" type="text" disabled>
                    <label class="mdl-textfield__label" for="RD_iptFechaVencimientoOrden">F. Programación orden</label>
                    <span class="mdl-textfield__error">Ingrese la fecha de orden</span>
                </div>
            </div>
            <div class="mdl-cell mdl-cell--1-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-typography--text-left mdl-cell--middle" id="RD_InfoBtnBuscarSemana" style="display: none;">
                <button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored" id="RD_btnBuscarSemana"><i class="blue calendar outline icon"></i><i class="blue search icon"></i></button>
            </div>-->
    <!-- Semana de programación para llevarlo a documentos nuevo -->
    <div class="mdl-cell mdl-cell--3-col" id="RD_InfoSemanaProgramacion" style="display: none;">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input name="RD_iptPeriodoSemana" id="RD_iptPeriodoSemana" type="hidden" value="{{_idPeriodoSemana}}">
            <input class="mdl-textfield__input" name="RF_iptSemanaProgramacion" id="RF_iptSemanaProgramacion"
                type="text" value="{{_semanaProgramacion}}" readonly>
            <label class="mdl-textfield__label" for="RF_iptSemanaProgramacion">Semana de Programación</label>
            <span class="mdl-textfield__error">Ingresar fecha para buscar</span>
        </div>
    </div>

    <!-- Observaciones -->
    <div class="mdl-cell mdl-cell--9-col" id="RD_InfoObservacion" style="display: none;">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <textarea class="mdl-textfield__input" type="text" rows="1" name="RD_iptObservacion" id="RD_iptObservacion"
                disabled></textarea>
            <label class="mdl-textfield__label" for="RD_iptObservacion">Observaciones</label>
            <span class="mdl-textfield__error">Ingrese la observación</span>
        </div>
    </div>

    <div class="mdl-cell mdl-cell--6-col" id="RD_InfoAlertaSemana" style="display: none;">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <div id="RD_iptAlertaSemana" style="color:red;"><strong><i class="bell outline icon"></i>ALERTA! La semana
                    de programación se encuentra en la semana actual</strong></div>
        </div>
    </div>
    
    <!-- Movilidad fecha de gasto | Documentos internos planilla por gastos de movilidad -->
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--expandable" id="RD_InfoMovilidadDniTrabajador" style="display: none;">
    	<label class="mdl-button mdl-js-button mdl-button--icon" for="RD_iptMovilidadDniTrabajador" id="RD_IconMovilidadDniTrabajador">
    		<i class="material-icons">search</i>
    		<div class="mdl-spinner mdl-js-spinner loadTrabajador"></div>
    	</label>
    	<div class="mdl-textfield__expandable-holder">
    		<input class="mdl-textfield__input" name="RD_iptMovilidadDniTrabajador" id="RD_iptMovilidadDniTrabajador" type="text" placeholder="Ingresar DNI">
        	<label class="mdl-textfield__label" for="RD_iptMovilidadDniTrabajador">Ingresar DNI</label>
        	<input type="hidden" name="RD_iptMovilidadIdTrabajador" id="RD_iptMovilidadIdTrabajador" value="">
    	</div>
	</div>
  
  	<!-- Movilidad motivo del desplazamiento | Documentos internos planilla por gastos de movilidad -->
    <div class="mdl-cell mdl-cell--4-col" id="RD_InfoMovilidadNombreTrabajador" style="display: none;">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="RD_iptMovilidadNombreTrabajador" id="RD_iptMovilidadNombreTrabajador" type="text" readonly>
            <label class="mdl-textfield__label" for="RD_iptMovilidadNombreTrabajador">Nombres/Apellidos Trabajador</label>
            <span class="mdl-textfield__error">Ingrese el Nombre</span>
        </div>
    </div>
  
	<!-- Movilidad motivo del desplazamiento | Documentos internos planilla por gastos de movilidad -->
    <div class="mdl-cell mdl-cell--3-col" id="RD_InfoMovilidadAreaTrabajador" style="display: none;">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="RD_iptMovilidadAreaTrabajador" id="RD_iptMovilidadAreaTrabajador" type="text" readonly>
            <label class="mdl-textfield__label" for="RD_iptMovilidadAreaTrabajador">Area de Trabajador</label>
            <span class="mdl-textfield__error">Ingrese el Area</span>
        </div>
    </div>
    
    <!-- Movilidad motivo del desplazamiento | Documentos internos planilla por gastos de movilidad -->
    <div class="mdl-cell mdl-cell--3-col" id="RD_InfoMovilidadCargoTrabajador" style="display: none;">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="RD_iptMovilidadCargoTrabajador" id="RD_iptMovilidadCargoTrabajador" type="text" readonly>
            <label class="mdl-textfield__label" for="RD_iptMovilidadCargoTrabajador">Cargo de Trabajador</label>
            <span class="mdl-textfield__error">Ingrese el Cargo</span>
        </div>
    </div>

    <!-- Movilidad fecha de gasto | Documentos internos planilla por gastos de movilidad -->
    <div class="mdl-cell mdl-cell--2-col" id="RD_InfoMovilidadFechaGasto" style="display: none;">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext" style="padding: 0;">
            <input class="" name="RD_iptMovilidadFechaGasto" id="RD_iptMovilidadFechaGasto"
                type="text">
            <span class="mdl-textfield__error">Ingrese la fecha</span>
        </div>
    </div>

    <!-- Movilidad motivo del desplazamiento | Documentos internos planilla por gastos de movilidad -->
    <div class="mdl-cell mdl-cell--4-col" id="RD_InfoMovilidadMotivo" style="display: none;">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="RD_iptMovilidadMotivo" id="RD_iptMovilidadMotivo" type="text">
            <label class="mdl-textfield__label" for="RD_iptMovilidadMotivo">Motivo del desplazamiento</label>
            <span class="mdl-textfield__error">Ingrese el motivo</span>
        </div>
    </div>

    <!-- Movilidad destino | Documentos internos planilla por gastos de movilidad -->
    <div class="mdl-cell mdl-cell--4-col" id="RD_InfoMovilidadDestino" style="display: none;">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="RD_iptMovilidadDestino" id="RD_iptMovilidadDestino" type="text">
            <label class="mdl-textfield__label" for="RD_iptMovilidadDestino">Destino</label>
            <span class="mdl-textfield__error">Ingrese el destino</span>
        </div>
    </div>

    <!-- Movilidad importe (se irá sumando al importe total) | Documentos internos planilla por gastos de movilidad -->
    <div class="mdl-cell mdl-cell--1-col" id="RD_InfoMovilidadImporte" style="display: none;">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="RD_iptMovilidadImporte" id="RD_iptMovilidadImporte" type="text">
            <label class="mdl-textfield__label" for="RD_iptMovilidadImporte">Importe</label>
            <span class="mdl-textfield__error">Ingrese el importe</span>
        </div>
    </div>

    <!-- Movilidad Botones de agregar y quitar los desplazamiento | Documentos internos planilla por gastos de movilidad -->
    <div class="mdl-cell mdl-cell--1-col mdl-typography--text-right mdl-cell--middle" id="RD_InfoBtnAgregarItem"
        style="display: none;">
        <button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored"
            id="RD_btnAgregarItem" title="Agregar Item"> <i class="material-icons">add_box</i></button>
        <button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored"
            id="RD_btnLimpiarItems" title="Limpiar Items"> <i class="material-icons">delete_sweep</i></button>
    </div>

    <!-- Movilidad listado de los desplazamiento | Documentos internos planilla por gastos de movilidad -->
    <div id="gridListadoDocumentoDetalle" style="display: none;"></div>
    </div>
    </div>

    <!-- Menú para ingresar archivos adjuntos -->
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
				
				<input type="hidden" name="RD_iptArchivo_File" id="RD_iptArchivo_File" value="" />
				<input type="hidden" name="RD_iptArchivo_Name" id="RD_iptArchivo_Name" value="" />
				<input type="hidden" name="RD_iptArchivo_Ext" id="RD_iptArchivo_Ext"  value="" />
            
            </div>
            
				<input type="hidden" name="RD_iptArchivo_Array" id="RD_iptArchivo_Array" value="" />
            <div
                class="mdl-cell mdl-cell--4-col mdl-cell--2-col-tablet mdl-cell--1-col-phone mdl-typography--text-right mdl-cell--middle">
                <button class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--raised"
                    id="RD_btnAgregarArchivo" type="button"><i class="material-icons">note_add</i>Agregar
                    archivo</button>
            </div>
        </div>
    </div>
    
    <link rel="stylesheet" href="https://kendo.cdn.telerik.com/themes/7.0.2/default/default-ocean-blue.css"/>

    <!-- Listado de los archivos cargados -->
    <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp"
        id="RD_InfoArchivos" style="display: none;">
        
            <div class="mdl-cell mdl-cell--12-col">
                <div class="ui relaxed divided list" width="100%" id="cntArchivosCargadosAdjuntarDocumento">
                    <!--{{listadoArchivosCargados}}-->
                </div>
            </div>

        
    </div>

</form>

<script>

	$('#RD_iptMovilidadDniTrabajador').on('keydown', function(e) {
		if (e.which == 13) {
			$("#RD_IconMovilidadDniTrabajador .loadTrabajador").addClass('is-active');
			buscarTrabajador();
		}
	});
	
	$('#RD_iptMovilidadDniTrabajador').click(function(e) {
		
		if($("#RD_iptMovilidadDniTrabajador").val() != ''){
				
				$("#RD_IconMovilidadDniTrabajador .loadTrabajador").addClass('is-active');
				buscarTrabajador();
		}
	
		console.log('click');
		
	});
	
	function buscarTrabajador(){
		
		$.ajax({
				method: 'POST',
				url: '/documentos/wsg/procesos-registro-documento/buscar-trabajador-movilidad',
				data: {
						RD_iptMovilidadDniTrabajador: $("#RD_iptMovilidadDniTrabajador").val()
				}
			}).done(function(jsn) {
				
				if (jsn.status == 1) {
					
					$.toast({
						class: 'error',
						message: jsn.error
					});
					
					SetValMDL('#RD_iptMovilidadNombreTrabajador', '');
					SetValMDL('#RD_iptMovilidadAreaTrabajador', '');
					SetValMDL('#RD_iptMovilidadCargoTrabajador', '');
					SetValMDL('#RD_iptMovilidadIdTrabajador', '');
					
				} else if (jsn.status == 2) {
					
					SetValMDL('#RD_iptMovilidadNombreTrabajador', jsn.persona.prs_nombres + ' '+ jsn.persona.prs_apellido_paterno + ' ' + jsn.persona.prs_apellido_materno);
					SetValMDL('#RD_iptMovilidadAreaTrabajador', jsn.area.ema_area);
					SetValMDL('#RD_iptMovilidadCargoTrabajador',jsn.cargo.emc_cargo);
					SetValMDL('#RD_iptMovilidadIdTrabajador',jsn.persona.prs_id);
					
					ClsErrMDL('#RD_iptMovilidadIdTrabajador', false);
                    ClsErrMDL('#RD_iptMovilidadNombreTrabajador', false);
                    ClsErrMDL('#RD_iptMovilidadAreaTrabajador', false);
                    ClsErrMDL('#RD_iptMovilidadCargoTrabajador', false);
                    
                    $.toast({
						class: 'success',
						message: 'Datos encontrados.'
					});
					
				}
				
				$("#RD_IconMovilidadDniTrabajador .loadTrabajador").removeClass('is-active');
			});
	}
	
    $('#RD_iptClaseDocumento').change(function() {
        hideForm();
        hideAllFields();

        var _idTipoClasificacion = $(this).val();

        // Habilitar el campo tipo documento
        ClsDsblMDL('#RD_iptTipoDocumento', false);

        //Establece la fecha de recepción y vuelve chiquita la frase "Fecha recepción"
        //SetValMDL('#RD_iptFechaRecepcion','{{ fechaRecepcionFormat }}', true);
        
        var datepicker = $("#RD_iptFechaRecepcion").data("kendoDatePicker");
        datepicker.value(new Date());
        
        $("#label_estadoDocumentoSunatManual").hide();

        if (_idTipoClasificacion == 1) { //Documentos financieros
            $('#RD_iptTipoDocumento').change(function() {
                var _idTipoDocumento = $(this).val();
                clearForm();
                clearAllErrorForm();

                if (_idTipoDocumento == 1) { // FACTURA ELECTRÓNICA
                    showFieldsFacturaElectronica();
                } else if (_idTipoDocumento == 2) { // FACTURA MANUAL
                    showFieldsFacturaManual();
                } else if (_idTipoDocumento == 3) { // FACTURA POR REGULARIZAR
                    showFieldsFacturaPorRegularizar();
                } else if (_idTipoDocumento == 11) { // RECIBO X HONORARIO ELECTRÓNICO
                    showFieldsReciboPorHonorarioElectronico();
                } else if (_idTipoDocumento == 12) { // RECIBO X HONORARIO MANUAL
                    showFieldsReciboPorHonorarioManual();
                }
            });
        } else if (_idTipoClasificacion == 2) { //Documentos internos
            $('#RD_iptTipoDocumento').change(function() {
                var _idTipoDocumento = $(this).val();
                //clearFrm();
                //clearAllErrorFrm();
                if (_idTipoDocumento == 4) { // PLANILLA DE MOVILIDAD
                    showFieldsPlanillaGastosMovilidad();
                }
            });
        } else if (_idTipoClasificacion == 3) { //Documentos de servicios públicos
            $('#RD_iptTipoDocumento').change(function() {
                var _idTipoDocumento = $(this).val();
                if (_idTipoDocumento == 5 || _idTipoDocumento == 6 || _idTipoDocumento == 7 ||
                    _idTipoDocumento == 8 || _idTipoDocumento == 9 || _idTipoDocumento == 10) {
                    showFieldsServiciosPublicos();
                }
            });
        } else if (_idTipoClasificacion == 4) {
            $('#RD_iptTipoDocumento').change(function() {
                var _idTipoDocumento = $(this).val();
                //clearFrm();
                //clearAllErrorFrm();
                if (_idTipoDocumento == 13 || _idTipoDocumento ==
                    14) { // FACTURA NO DOMICILIADA U OTROS
                    showFieldsFacturaNoDomiciliada();
                } else if (_idTipoDocumento == 19 || _idTipoDocumento == 20) { // PLANILLAS -TRIBUTOS
                    showFieldsPlanillasTributos();
                }
            });
        } else {
            SetDsblMDL('#RD_iptTipoDocumento', false);
        }
    });

    $('#RD_iptClaseDocumento').change(function() {
        var _idClaseDocumento = $(this).val();
        //Modifica el tipo de documento según la clase de documento
        $('#RD_iptTipoDocumento').load('/documentos/wsg/procesos-registro-documento/lista-tipo-documentos', {
            idClaseDocumento: _idClaseDocumento,
        }, function(response, status, xhr) {
            if (status == 'success') {
                SetValMDL('#RD_iptTipoDocumento', 0, false);
            }
        });
    });

    $('#RD_iptTipoDocumento').change(function() {
        var _idTipoDocumento = $(this).val();
        $('#RD_iptTipoMotivo').load('/documentos/wsg/procesos-registro-documento/lista-tipo-motivos', {
            idTipoDocumento: _idTipoDocumento
        }, function(response, status, xhr) {
            if (status == 'success') {
                SetValMDL('#RD_iptTipoMotivo', 0, false);
            }
        });
    });

    //Css de la fecha de recepción
    $('#RD_iptFechaRecepcion').kendoDatePicker({
        culture: "es-PE",
        format: "dd/MM/yyyy",
        timeFormat: "HH:mm",
        label: {
            content: "Fecha Recepción",
            floating: true
        }
    });

    //Css de la fecha de emisión
    $('#RD_iptFechaEmision').kendoDatePicker({
        culture: "es-PE",
        format: "dd/MM/yyyy",
        timeFormat: "HH:mm",
        weekNumber: false,
        label: {
            content: "F. Emisión",
            floating: true
        },
        change: function() {
            //SetKdDtMDL('#RD_iptFechaEmision'); //Para hacer chiquita el label de "Fecha emision"
            //ClsErrMDL('#RD_iptFechaEmision');
        },
        open: function(e) {
            //ClsErrMDL('#RD_iptFechaEmision', true, true); //Para limpiar el error que sale cuando no ingresas la fecha de emision
        }
    });
    var _RD_iptFechaEmision = $("#RD_iptFechaEmision").data("kendoDatePicker");

    //Css de la fecha de vencimiento
    $('#RD_iptFechaVencimiento').kendoDatePicker({
        culture: "es-PE",
        format: "dd/MM/yyyy",
        timeFormat: "HH:mm",
        weekNumber: true,
        label: {
            content: "F. Vencimiento",
            floating: true
        },
        change: function() {
            SetKdDtMDL('#RD_iptFechaVencimiento'); //Para hacer chiquita el label de "Fecha vencimiento"
            //ClsErrMDL('#RD_iptFechaVencimiento');
        },
        open: function(e) {
            ClsErrMDL('#RD_iptFechaVencimiento', true,
                true); //Para limpiar el error que sale cuando no ingresas la fecha de vencimiento
        }
    });
    var _RD_iptFechaVencimiento = $("#RD_iptFechaVencimiento").data("kendoDatePicker");

    //Css de la fecha de gasto de movilidad
    $('#RD_iptMovilidadFechaGasto').kendoDatePicker({
        culture: "es-PE",
        format: "dd/MM/yyyy",
        timeFormat: "HH:mm",
        //weekNumber: true,
        label: {
        	content: "Fecha de Gasto",
            floating: true
        },
        change: function() {
            SetKdDtMDL('#RD_iptMovilidadFechaGasto');
            //ClsErrMDL('#RD_iptMovilidadFechaGasto');
        },
        open: function(e) {
            ClsErrMDL('#RD_iptMovilidadFechaGasto', true, true);
        }
    });

    //Css y funcionalidad del botón "Seleccione xml"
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
        dropZone: "#RD_InfoImportarXml",
        select: function(e) {
            $.each(e.files, function(index, value) {
                var _extension = value.extension;
                if (value.extension.toLowerCase() != '.xml') {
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
            console.log(e);
            if (e.operation == 'upload') {
                $.ajax({
                    method: 'POST',
                    url: '/documentos/wsg/procesos-registro-documento/procesar-documento-reposicion-xml',
                    data: {
                        idFondoTemporal: $('#RD_iptIdFondoTemporal').val(),
                        idTipoDocumento: $('#RD_iptTipoDocumento').val(),
                    }
                }).done(function(jsn) {
                    if (jsn.status == 2) {
                        //clearAllErrorFrm();
                        var jsnDoc = jsn.documento;
                        if (jsn.tipo_documento == 1) { // FACTURA ELECTRÓNICA
                            $('#RD_iptJsonDocumento').val(JSON.stringify(jsnDoc));
                            SetValMDL('#RD_iptNombreDocumento', jsnDoc.file);
                            SetValMDL('#RD_iptNumeroIdentidadRemitente', jsnDoc.emisor.ruc);
                            SetValMDL('#RD_iptNombreRemitente', jsnDoc.emisor.razon_social);
                            SetValMDL('#RD_iptDireccionRemitente', jsnDoc.emisor.direccion);
                            SetValMDL('#RD_iptEstadoRemitente', jsnDoc.emisor.estado);
                            SetValMDL('#RD_iptCondicionRemitente', jsnDoc.emisor.condicion);
                            SetValMDL('#RD_iptSerieDocumento', jsnDoc.serie);
                            SetValMDL('#RD_iptNumeroDocumento', jsnDoc.numero);
                            SetValMDL('#RD_iptFechaEmision', jsnDoc.fecha_emision,
                                true); //true para que "Fecha emisión" aparezca en chiquito"
                            if (jsnDoc.fecha_vencimiento !== undefined) {
                                SetValMDL('#RD_iptFechaVencimiento', jsnDoc.fecha_vencimiento,
                                    true); //true para que "Fecha vencimiento" aparezca en chiquito"
                            } else {
                                //ClsDsblMDL('#RD_iptFechaVencimiento', false);
                                _RD_iptFechaVencimiento.enable(true); //Activar el picker de fecha
                            }
                            SetValMDL('#RD_iptImporte', jsnDoc.importe);

                            //Activar campos
                            ClsDsblMDL('#RD_iptContiene', false);
                            ClsDsblMDL('#RD_iptObservacion', false);
                            //ClsDsblMDL('#RD_iptFechaVencimientoOrden', false); _RD_iptFechaVencimientoOrden.enable(true);
                        } else if (jsn.tipo_documento == 11) { // RECIBO POR HONORARIO ELECTRÓNICO
                            $('#RD_iptJsonDocumento').val(JSON.stringify(jsnDoc));
                            SetValMDL('#RD_iptNombreDocumento', jsnDoc.file);
                            SetValMDL('#RD_iptNumeroIdentidadRemitente', jsnDoc.emisor.ruc);
                            SetValMDL('#RD_iptNombreRemitente', jsnDoc.emisor.razon_social);
                            SetValMDL('#RD_iptDireccionRemitente', jsnDoc.emisor.direccion);
                            SetValMDL('#RD_iptEstadoRemitente', jsnDoc.emisor.estado);
                            SetValMDL('#RD_iptCondicionRemitente', jsnDoc.emisor.condicion);
                            SetValMDL('#RD_iptSerieDocumento', jsnDoc.serie);
                            SetValMDL('#RD_iptNumeroDocumento', jsnDoc.numero);
                            SetValMDL('#RD_iptFechaEmision', jsnDoc.fecha_emision,
                                true); //true para que "Fecha emisión" aparezca en chiquito"
                            if (jsnDoc.fecha_vencimiento !== undefined) {
                                SetValMDL('#RD_iptFechaVencimiento', jsnDoc.fecha_vencimiento,
                                    true); //true para que "Fecha vencimiento" aparezca en chiquito"
                            } else {
                                //ClsDsblMDL('#RD_iptFechaVencimiento', false);
                                _RD_iptFechaVencimiento.enable(true); //Activar el picker de fecha
                            }
                            SetValMDL('#RD_iptReferencia', jsnDoc.concepto);
                            SetValMDL('#RD_iptImporte', jsnDoc.sub_total);

                            //Activar campos
                            ClsDsblMDL('#RD_iptObservacion', false);

                            // Mostrar campos
                            if (jsnDoc.tipo_moneda == 1) { // SOLES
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

                        consultarDocumentoSunat();
                    } else if (jsn.status == 1) {
                        MainDialog({
                            tipo: 'alert',
                            titulo: 'Advertencia!',
                            contenido: jsn.error,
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

            }
        }
    });
    //Css y funcionalidad del botón "Seleccione CDR"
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
                if (value.extension.toLowerCase() != '.xml') {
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

    //Css y funcionalidad de gridListadoDocumentoDetalle Interno Planilla por gastos de movilidad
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
                    },
                }
            }
        }
    });
    
    $(".k-dropzone").hide();
    
    
    SubirArchivosTemporales($("#RD_iptArchivo"), ['.pdf', '.png','.jpg','.txt']);

    //Css y funcionalidad del botón "Seleccione archivo"
   /* $("#RD_iptArchivo").kendoUpload({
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
                    '.png' && value.extension != '.PNG' && value.extension != '.jpg' && value
                    .extension != '.JPG' && value.extension != '.txt' && value.extension != '.TXT'
                ) {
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
            //$('#cntArchivosCargadosAdjuntarDocumento').load('/documentos/wsg/procesos-registro-documento/cargar-lista-archivos');
            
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
    	
    }*/
    
    

    //Botón agregar archivo
    $('#RD_btnAgregarArchivo').click(function(e) {
        e.preventDefault();
        
        let archivo = [];
        
        if($('#RD_iptTipoArchivo').val() == 0){
        	
        	$.toast({
        		class: 'error',
        		message: 'Seleccione el Tipo de Archivo'
        	});
        	
        	SetErrMDL('#RD_iptTipoArchivo', false);
        	
        	return false;
        }
        
        if($('#RD_iptCodigoArchivo').val() == ''){
        	
        	$.toast({
        		class: 'error',
        		message: 'Ingrese el Codigo del Archivo'
        	});
        	
        	SetErrMDL('#RD_iptCodigoArchivo', false);
        	
        	return false;
        }
        
        if($("#RD_iptArchivo_File").val() == ''){
        	
        	$.toast({
        		class: 'error',
        		message: 'Subir un archivo'
        	});
        	
        	$("#RD_infoiptArchivo").transition('flash');
        	
        	return false;
        	
        }
        
        let data_file = $("#RD_iptArchivo_File").val() + '|' + $("#RD_iptArchivo_Ext").val() + '|' + $("#RD_iptArchivo_Name").val() + '|' + $('#RD_iptTipoArchivo').val() + '|'+ $('#RD_iptCodigoArchivo').val()  + '|' + $('#RD_iptComentarioArchivo').val();
        
        var _RD_iptArchivo_Array = $('#RD_iptArchivo_Array').val().split(',');
				
		(_RD_iptArchivo_Array != '') ? _RD_iptArchivo_Array.push(data_file) : _RD_iptArchivo_Array = data_file;
		
		$('#RD_iptArchivo_Array').val(_RD_iptArchivo_Array);
        
        
        $("#cntArchivosCargadosAdjuntarDocumento").append('<div class="item"><div class="right floated content"><div class="right floated content"><div class="ui icon buttons"><div class="ui red inverted button" data-tmp="'+$("#RD_iptArchivo_File").val()+'" onclick="RemoverArchivoTemporal($(this));"><i class="trash icon"></i></div><div class="ui blue inverted button" data-tmp="'+$("#RD_iptArchivo_File").val()+'" onclick="DescargarArchivoTemporal($(this));"><i class="arrow circle down icon"></i></div></div></div></div><i class="file '+$("#RD_iptArchivo_Ext").val()+' outline middle aligned icon"></i> <div class="content"><a class="header">'+$('#RD_iptTipoArchivo option:selected').text()+' / '+ $('#RD_iptCodigoArchivo').val() +'</a><div class="description">'+ $("#RD_iptArchivo_Name").val() +'</div></div></div>');
        
        var _file_input = $("#RD_iptArchivo").data("kendoUpload");
		
    	_file_input.clearAllFiles();
    	
    	ClsErrMDL('#RD_iptTipoArchivo');
    	RtrMDL('#RD_iptTipoArchivo');
    	ClsErrMDL('#RD_iptCodigoArchivo');
    	SetValMDL('#RD_iptCodigoArchivo', '');
    	ClsErrMDL('#RD_iptComentarioArchivo');
    	SetValMDL('#RD_iptComentarioArchivo', '');
    	
    	$("#RD_iptArchivo_File").val('');
    	$("#RD_iptArchivo_Name").val('');
        $("#RD_iptArchivo_Ext").val('');
/*
        var _RD_iptTipoArchivo = $('#RD_iptTipoArchivo').val();
        var _RD_iptCodigoArchivo = $('#RD_iptCodigoArchivo').val();
        var _RD_iptComentarioArchivo = $('#RD_iptComentarioArchivo').val();
        var _RD_iptArchivo_Tmp = $("#RD_iptArchivo_Tmp").val();
		var _RD_iptArchivo_Name = $("#RD_iptArchivo_Name").val();
		var _RD_iptArchivo_Ext = $("#RD_iptArchivo_Ext").val();

        $.ajax({
            method: 'POST',
            url: '/documentos/wsg/procesos-registro-documento/agregar-archivo',
            data: {
                RD_iptTipoArchivo: _RD_iptTipoArchivo, 
				RD_iptCodigoArchivo: _RD_iptCodigoArchivo, 
				RD_iptComentarioArchivo: _RD_iptComentarioArchivo,
				RD_iptArchivo_Ext : _RD_iptArchivo_Tmp,
				RD_iptArchivo_Name : _RD_iptArchivo_Name,
				RD_iptArchivo_Ext : _RD_iptArchivo_Ext
            }
        }).done(function(jsn) {
            if (jsn.status == 1) {
                console.log(jsn.error);
                if (jsn.error.RD_iptTipoArchivo !== undefined && jsn.error.RD_iptTipoArchivo != '') {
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
    			
                $('#cntArchivosCargadosAdjuntarDocumento').load(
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
        });*/
    });

    //Botón remover archivo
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
                            $('#cntArchivosCargadosAdjuntarDocumento').load(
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

    //Botón buscar RUC
    $('#RD_btnBuscarRuc').click(function(e) {
        e.preventDefault();
        buscarRuc();
    });

    //Búsqueda SUNAT
    $('#RD_iptConsultarSunat').click(function(e) {
        e.preventDefault();
        consultarDocumentoSunat();
    });


    $('#RD_iptNumeroIdentidadRemitente').on('keydown', function(e) {
        resetInputsClientes();
    });

    $('#RD_btnAgregarItem').click(function(e) {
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
        }).done(function(jsn) {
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
                if (rsp.error.RD_iptMovilidadFechaGasto !== undefined && rsp.error
                    .RD_iptMovilidadFechaGasto != '') {
                    SetErrMDL('#RD_iptMovilidadFechaGasto', false);
                }
                if (rsp.error.RD_iptMovilidadMotivo !== undefined && rsp.error.RD_iptMovilidadMotivo !=
                    '') {
                    SetErrMDL('#RD_iptMovilidadMotivo', false);
                }
                if (rsp.error.RD_iptMovilidadDestino !== undefined && rsp.error
                    .RD_iptMovilidadDestino != '') {
                    SetErrMDL('#RD_iptMovilidadDestino', false);
                }
                if (rsp.error.RD_iptMovilidadImporte !== undefined && rsp.error
                    .RD_iptMovilidadImporte != '') {
                    SetErrMDL('#RD_iptMovilidadImporte', false);
                }
                if (rsp.error.RD_iptMovilidadImporteTope !== undefined && rsp.error
                    .RD_iptMovilidadImporteTope != '') {
                    alert('El importe total por dia no puede pasar los 37.2 soles');
                }
            }
        });
    });

    $('#RD_btnLimpiarItems').click(function(e) {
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
                    click: function() {
                        $.ajax({
                            //method: 'POST',
                            url: '/documentos/wsg/procesos-registro-documento/quitar-items-documento'
                        }).done(function(jsn) {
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
                ClsDsblMDL('#RD_iptConsultarSunat', false);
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

    $("#gridListadoDocumentoDetalle").kendoGrid({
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
        dataBound: function() {
            UpdateMDL();

            $('.RD_linkQuitarItem').click(function(e) {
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
                            click: function() {
                                $.ajax({
                                        method: 'POST',
                                        url: _urlPost,
                                        data: _dataPost
                                    })
                                    .done(function(jsn) {
                                        var rsp = $.parseJSON(jsn);
                                        SetValMDL('#RD_iptImporte', rsp
                                            .total_importe_gastado);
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
        }
    }).data("kendoGrid");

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

    //Funciones para mostrar los campos según la clase de documento y su tipo
    function hideForm() {
        $('#RD_InfoDocumento').fadeOut();
        $('#RD_InfoComplementos').fadeOut();
        $('#RD_InfoArchivos').fadeOut();
    }

    function hideAllFields() {
        $('#RD_InfoImportarXml').fadeOut();
        $('#RD_InfoImportarCdr').fadeOut();
        $('#RD_InfoEspacio').fadeOut();
        $('#RD_InfoTipoMotivo').fadeOut();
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
        $('#RD_InfoTipoMoneda').fadeOut();
        $('#RD_InfoImporte').fadeOut();
        $('#RD_InfoPorcentajeIgv').fadeOut();
        $('#RD_InfoMontoPorcentajeIgv').fadeOut();
        $('#RD_InfoTipoPago').fadeOut();
        $('#RD_InfoFormaPago').fadeOut();
        $('#RD_InfoEstadoDocumento').fadeOut();
        $('#RD_InfoBtnConsultarSunat').fadeOut();
        $('#RD_InfoEspacio2').fadeOut();
        $('#RD_InfoExoneracionRetencion').fadeOut();
        $('#RD_InfoEstadoCdr').fadeOut();
        $('#RD_InfoContiene').fadeOut();
        $('#RD_InfoObservacion').fadeOut();
        $('#RD_InfoMovilidadFechaGasto').fadeOut();
        $('#RD_InfoMovilidadMotivo').fadeOut();
        $('#RD_InfoMovilidadDestino').fadeOut();
        $('#RD_InfoMovilidadImporte').fadeOut();
        $('#RD_InfoBtnAgregarItem').fadeOut();
        $('#gridListadoDocumentoDetalle').fadeOut();
        $("#RD_InfoCorrelativo").fadeOut();
    }

    function clearForm() {
        RtrMDL('#RD_iptNombreDocumento');
        RtrMDL('#RD_iptJsonDocumento');
        RtrMDL('#RD_iptNumeroIdentidadRemitente');
        RtrMDL('#RD_iptNombreRemitente');
        RtrMDL('#RD_iptDireccionRemitente');
        RtrMDL('#RD_iptEstadoRemitente');
        RtrMDL('#RD_iptCondicionRemitente');
        RtrMDL('#RD_iptSerieDocumento');
        RtrMDL('#RD_iptNumeroDocumento');
        RtrMDL('#RD_iptFechaEmision', true);
        RtrMDL('#RD_iptFechaVencimiento', true);
        RtrMDL('#RD_iptReferencia');
        RtrMDL('#RD_iptImporte');
        RtrMDL('#RD_iptEstadoDocumento');
        RtrMDL('#RD_iptEstadoCdr');
        RtrMDL('#RD_iptExoneracionRetencion');
        RtrMDL('#RD_iptContiene');
        RtrMDL('#RD_iptObservacion');
    }

    function clearAllErrorForm() {
        ClsErrMDL('#RD_iptNombreDocumento', false);
        ClsErrMDL('#RD_iptJsonDocumento', false);
        ClsErrMDL('#RD_iptNumeroIdentidadRemitente', false);
        ClsErrMDL('#RD_iptNombreRemitente', false);
        ClsErrMDL('#RD_iptDireccionRemitente', false);
        ClsErrMDL('#RD_iptEstadoRemitente', false);
        ClsErrMDL('#RD_iptCondicionRemitente', false);
        ClsErrMDL('#RD_iptSerieDocumento', false);
        ClsErrMDL('#RD_iptNumeroDocumento', false);
        ClsErrMDL('#RD_iptFechaEmision', true, true);
        ClsErrMDL('#RD_iptFechaVencimiento', true, true);
        ClsErrMDL('#RD_iptReferencia', false);
        ClsErrMDL('#RD_iptImporte', false);
        ClsErrMDL('#RD_iptEstadoDocumento', false);
        ClsErrMDL('#RD_iptEstadoCdr', false);
        ClsErrMDL('#RD_iptExoneracionRetencion', false);
        ClsErrMDL('#RD_iptContiene', false);
        ClsErrMDL('#RD_iptObservacion', false);
    }

    function showFieldsFacturaElectronica() {
        $('#RD_InfoDocumento').fadeIn();
        //Campos de factura electrónica
        $('#RD_InfoImportarXml').fadeIn();
        $('#RD_InfoImportarCdr').fadeIn();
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
        _RD_iptFechaEmision.enable(false)
        $('#RD_InfoFechaVencimiento').fadeIn();
        SetDsblMDL('#RD_iptFechaVencimiento', false);
        _RD_iptFechaVencimiento.enable(false);
        $('#RD_InfoTipoMoneda').fadeIn();
        $('#RD_InfoImporte').fadeIn();
        SetDsblMDL('#RD_iptImporte', false);
        $('#RD_InfoTipoPago').fadeIn();
        $('#RD_InfoFormaPago').fadeIn();
        $('#RD_InfoEstadoDocumento').fadeIn();
        $('#RD_InfoBtnConsultarSunat').fadeIn();
        $('#RD_InfoEstadoCdr').fadeIn();
        $('#RD_InfoContiene').fadeIn();
        $('#RD_InfoSemanaProgramacion').fadeIn();
        $('#RD_InfoObservacion').fadeIn();
        $('#RD_InfoFechaVencimientoOrden').fadeIn();
        $('#RD_InfoBtnBuscarSemana').fadeIn();
        $('#RD_InfoSemPro').fadeIn();

        //Ocultar campos
        $('#RD_InfoEspacio').fadeOut();
        $('#RD_InfoReferencia').fadeOut();
        $("#RD_InfoCorrelativo").fadeOut();

        //Mostrar archivos adjuntos
        $('#RD_InfoComplementos').fadeIn();
        $('#RD_InfoArchivos').fadeIn();
        
        
        $("#RD_InfoMovilidadDniTrabajador").fadeOut();
        $("#RD_InfoMovilidadNombreTrabajador").fadeOut();
        $("#RD_InfoMovilidadAreaTrabajador").fadeOut();
        $("#RD_InfoMovilidadCargoTrabajador").fadeOut();
    }

    function showFieldsFacturaManual() {
        $('#RD_InfoDocumento').fadeIn();
        //Habilitar campos de la factura manual
        $('#RD_InfoBtnBuscarRuc').fadeIn();
        $('#RD_InfoNumeroIdentidadRemitente').fadeIn();
        $('#RD_InfoNombreRemitente').fadeIn();
        $('#RD_InfoDireccionRemitente').fadeIn();
        $('#RD_InfoEstadoRemitente').fadeIn();
        $('#RD_InfoCondicionRemitente').fadeIn();
        $('#RD_InfoSerieDocumento').fadeIn();
        $('#RD_InfoNumeroDocumento').fadeIn();
        $('#RD_InfoFechaEmision').fadeIn();
        $('#RD_InfoFechaVencimiento').fadeIn();
        $('#RD_InfoTipoMoneda').fadeIn();
        $('#RD_InfoImporte').fadeIn();
        $('#RD_InfoTipoPago').fadeIn();
        $('#RD_InfoFormaPago').fadeIn();
        $('#RD_InfoContiene').fadeIn();
        $('#RD_InfoObservacion').fadeIn();

        //Ocultar campos
        $('#RD_InfoImportarXml').fadeOut();
        $('#RD_InfoImportarCdr').fadeOut();
        $('#RD_InfoEstadoDocumento').fadeOut();
        $('#RD_InfoBtnConsultarSunat').fadeOut();
        $('#RD_InfoEstadoCdr').fadeOut();
        $('#RD_InfoEspacio').fadeOut();
        $('#RD_InfoReferencia').fadeOut();
        $("#RD_InfoCorrelativo").fadeOut();

        //Mostrar archivos adjuntos
        $('#RD_InfoComplementos').fadeIn();
        $('#RD_InfoArchivos').fadeIn();
        
        
        
         $("#RD_InfoMovilidadDniTrabajador").fadeOut();
        $("#RD_InfoMovilidadNombreTrabajador").fadeOut();
        $("#RD_InfoMovilidadAreaTrabajador").fadeOut();
        $("#RD_InfoMovilidadCargoTrabajador").fadeOut();

        //Activar campos
        ClsDsblMDL('#RD_btnBuscarRuc', false);
        ClsDsblMDL('#RD_iptNumeroIdentidadRemitente', false);
        ClsDsblMDL('#RD_iptNombreRemitente', false);
        ClsDsblMDL('#RD_iptDireccionRemitente', false);
        ClsDsblMDL('#RD_iptEstadoRemitente', false);
        ClsDsblMDL('#RD_iptCondicionRemitente', false);
        ClsDsblMDL('#RD_iptSerieDocumento', false);
        ClsDsblMDL('#RD_iptNumeroDocumento', false);
        ClsDsblMDL('#RD_iptFechaEmision', false);
        _RD_iptFechaEmision.enable(true);
        ClsDsblMDL('#RD_iptFechaVencimiento', false);
        _RD_iptFechaVencimiento.enable(true);
        ClsDsblMDL('#RD_iptImporte', false);
        ClsDsblMDL('#RD_iptContiene', false);
        ClsDsblMDL('#RD_iptObservacion', false);
    }

    function showFieldsFacturaPorRegularizar() {
        $('#RD_InfoDocumento').fadeIn();
        //Habilitar campos de la factura por regularizar
        $('#RD_InfoBtnBuscarRuc').fadeIn();
        $('#RD_InfoNumeroIdentidadRemitente').fadeIn();
        $('#RD_InfoNombreRemitente').fadeIn();
        $('#RD_InfoDireccionRemitente').fadeIn();
        $('#RD_InfoEstadoRemitente').fadeIn();
        $('#RD_InfoCondicionRemitente').fadeIn();
        $('#RD_InfoTipoMoneda').fadeIn();
        $('#RD_InfoImporte').fadeIn();
        $('#RD_InfoTipoPago').fadeIn();
        $('#RD_InfoFormaPago').fadeIn();
        $('#RD_InfoContiene').fadeIn();
        $('#RD_InfoObservacion').fadeIn();

        //Ocultar campos
        $('#RD_InfoImportarXml').fadeOut();
        $('#RD_InfoImportarCdr').fadeOut();
        $('#RD_InfoSerieDocumento').fadeOut();
        $('#RD_InfoNumeroDocumento').fadeOut();
        $('#RD_InfoFechaEmision').fadeOut();
        $('#RD_InfoFechaVencimiento').fadeOut();
        $('#RD_InfoEstadoDocumento').fadeOut();
        $('#RD_InfoBtnConsultarSunat').fadeOut();
        $('#RD_InfoEstadoCdr').fadeOut();
        $('#RD_InfoEspacio').fadeOut();
        $('#RD_InfoReferencia').fadeOut();
        $("#RD_InfoCorrelativo").fadeOut();

        //Mostrar archivos adjuntos
        $('#RD_InfoComplementos').fadeIn();
        $('#RD_InfoArchivos').fadeIn();
        
        
        
         $("#RD_InfoMovilidadDniTrabajador").fadeOut();
        $("#RD_InfoMovilidadNombreTrabajador").fadeOut();
        $("#RD_InfoMovilidadAreaTrabajador").fadeOut();
        $("#RD_InfoMovilidadCargoTrabajador").fadeOut();

        //Activar campos
        ClsDsblMDL('#RD_btnBuscarRuc', false);
        ClsDsblMDL('#RD_iptNumeroIdentidadRemitente', false);
        ClsDsblMDL('#RD_iptNombreRemitente', false);
        ClsDsblMDL('#RD_iptDireccionRemitente', false);
        ClsDsblMDL('#RD_iptEstadoRemitente', false);
        ClsDsblMDL('#RD_iptCondicionRemitente', false);
        ClsDsblMDL('#RD_iptImporte', false);
        ClsDsblMDL('#RD_iptContiene', false);
        ClsDsblMDL('#RD_iptObservacion', false);
    }

    function showFieldsReciboPorHonorarioElectronico() {
        $('#RD_InfoDocumento').fadeIn();
        //Habilitar campos de la factura por regularizar
        $('#RD_InfoImportarXml').fadeIn();
        $('#RD_InfoEspacio').fadeIn();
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
        $('#RD_InfoReferencia').fadeIn();
        $('#RD_InfoReferencia').removeClass().addClass('mdl-cell mdl-cell--12-col');
        $('#RD_InfoTipoMoneda').fadeIn();
        $('#RD_InfoImporte').fadeIn();
        SetDsblMDL('#RD_iptImporte', false);
        $('#RD_InfoTipoPago').fadeIn();
        $('#RD_InfoFormaPago').fadeIn();
        $('#RD_InfoEstadoDocumento').fadeIn();
        $('#RD_InfoBtnConsultarSunat').fadeIn();
        $('#RD_InfoObservacion').fadeIn();

        //Ocultar campos
        $('#RD_InfoImportarCdr').fadeOut();
        $('#RD_InfoEstadoCdr').fadeOut();
        $('#RD_InfoContiene').fadeOut();
        $("#RD_InfoCorrelativo").fadeOut();

        //Mostrar archivos adjuntos
        $('#RD_InfoComplementos').fadeIn();
        $('#RD_InfoArchivos').fadeIn();
        
        
         $("#RD_InfoMovilidadDniTrabajador").fadeOut();
        $("#RD_InfoMovilidadNombreTrabajador").fadeOut();
        $("#RD_InfoMovilidadAreaTrabajador").fadeOut();
        $("#RD_InfoMovilidadCargoTrabajador").fadeOut();
    }

    function showFieldsReciboPorHonorarioManual() {
        hideAllFields();
    }

    function showFieldsPlanillaGastosMovilidad() {
        $('#RD_InfoDocumento').fadeIn();
        //Habilitar campos
        $('#RD_InfoTipoMoneda').fadeIn();
        $('#RD_InfoImporte').fadeIn();
        $('#RD_InfoTipoPago').fadeIn();
        $('#RD_InfoFormaPago').fadeIn();
        $('#RD_InfoMovilidadFechaGasto').fadeIn();
        $('#RD_InfoMovilidadMotivo').fadeIn();
        $('#RD_InfoMovilidadDestino').fadeIn();
        $('#RD_InfoMovilidadImporte').fadeIn();
        $('#RD_InfoBtnAgregarItem').fadeIn();
        $('#gridListadoDocumentoDetalle').fadeIn();
        
        $("#RD_InfoCorrelativo").fadeIn();

        //Mostrar archivos adjuntos
        $('#RD_InfoComplementos').fadeIn();
        $('#RD_InfoArchivos').fadeIn();
        
        $("#RD_InfoSemanaProgramacion").fadeOut();
        
        $("#RD_InfoMovilidadDniTrabajador").fadeIn();
        $("#RD_InfoMovilidadNombreTrabajador").fadeIn();
        $("#RD_InfoMovilidadAreaTrabajador").fadeIn();
        $("#RD_InfoMovilidadCargoTrabajador").fadeIn();

        //Activar campos
        ClsDsblMDL('#RD_iptImporte', false);
    }

    function showFieldsServiciosPublicos() {
        $('#RD_InfoDocumento').fadeIn();
        //Habilitar campos
        $('#RD_InfoBtnBuscarRuc').fadeIn();
        $('#RD_InfoNumeroIdentidadRemitente').fadeIn();
        $('#RD_InfoNombreRemitente').fadeIn();
        $('#RD_InfoDireccionRemitente').fadeIn();
        $('#RD_InfoEstadoRemitente').fadeIn();
        $('#RD_InfoCondicionRemitente').fadeIn();
        $('#RD_InfoNumeroSuministroDocumento').fadeIn();
        $('#RD_InfoNumeroReciboDocumento').fadeIn();
        $('#RD_InfoFechaEmision').fadeIn();
        $('#RD_InfoFechaVencimiento').fadeIn();
        $('#RD_InfPeriodoFacturacionDocumento').fadeIn();
        $('#RD_InfoReferencia').fadeIn();
        $('#RD_InfoTipoMoneda').fadeIn();
        $('#RD_InfoImporte').fadeIn();
        $('#RD_InfoTipoPago').fadeIn();
        $('#RD_InfoFormaPago').fadeIn();
        $('#RD_InfoObservacion').fadeIn();
        $('#RD_InfoObservacion').removeClass().addClass('mdl-cell mdl-cell--12-col');
        
        $("#RD_InfoCorrelativo").fadeOut();

        //Mostrar archivos adjuntos
        $('#RD_InfoComplementos').fadeIn();
        $('#RD_InfoArchivos').fadeIn();
        
         $("#RD_InfoMovilidadDniTrabajador").fadeOut();
        $("#RD_InfoMovilidadNombreTrabajador").fadeOut();
        $("#RD_InfoMovilidadAreaTrabajador").fadeOut();
        $("#RD_InfoMovilidadCargoTrabajador").fadeOut();

        //Activar campos
        ClsDsblMDL('#RD_btnBuscarRuc', false);
        ClsDsblMDL('#RD_iptNumeroIdentidadRemitente', false);
        ClsDsblMDL('#RD_iptNombreRemitente', false);
        ClsDsblMDL('#RD_iptDireccionRemitente', false);
        ClsDsblMDL('#RD_iptEstadoRemitente', false);
        ClsDsblMDL('#RD_iptCondicionRemitente', false);
        ClsDsblMDL('#RD_iptFechaEmision', false);
        _RD_iptFechaEmision.enable(true);
        ClsDsblMDL('#RD_iptFechaVencimiento', false);
        _RD_iptFechaVencimiento.enable(true);
        ClsDsblMDL('#RD_iptReferencia', false);
        ClsDsblMDL('#RD_iptImporte', false);
        ClsDsblMDL('#RD_iptObservacion', false);
    }

    function showFieldsFacturaNoDomiciliada() {
        $('#RD_InfoDocumento').fadeIn();
        //Habilitar campos
        $('#RD_InfoNumeroIdentidadRemitente').fadeIn();
        $('#RD_InfoNombreRemitente').fadeIn();
        $('#RD_InfoNumeroDocumento').fadeIn();
        $('#RD_InfoFechaEmision').fadeIn();
        $('#RD_InfoFechaVencimiento').fadeIn();
        $('#RD_InfoReferencia').fadeIn();
        $('#RD_InfoReferencia').removeClass().addClass('mdl-cell mdl-cell--3-col');
        $('#RD_InfoTipoMoneda').fadeIn();
        $('#RD_InfoImporte').fadeIn();
        $('#RD_InfoPorcentajeIgv').fadeIn();
        $('#RD_InfoMontoPorcentajeIgv').fadeIn();
        $('#RD_InfoTipoPago').fadeIn();
        $('#RD_InfoFormaPago').fadeIn();
        $('#RD_InfoObservacion').fadeIn();
        $('#RD_InfoObservacion').removeClass().addClass('mdl-cell mdl-cell--6-col');

        //Ocultar campos
        $('#RD_InfoTipoMotivo').fadeOut();
        $("#RD_InfoCorrelativo").fadeOut();

        //Mostrar archivos adjuntos
        $('#RD_InfoComplementos').fadeIn();
        $('#RD_InfoArchivos').fadeIn();
        
        
         $("#RD_InfoMovilidadDniTrabajador").fadeOut();
        $("#RD_InfoMovilidadNombreTrabajador").fadeOut();
        $("#RD_InfoMovilidadAreaTrabajador").fadeOut();
        $("#RD_InfoMovilidadCargoTrabajador").fadeOut();

        //Activar campos
        ClsDsblMDL('#RD_iptNumeroIdentidadRemitente', false);
        ClsDsblMDL('#RD_iptNombreRemitente', false);
        RemoveReadOnlyMDL('#RD_iptNombreRemitente');
        ClsDsblMDL('#RD_iptNumeroDocumento', false);
        ClsDsblMDL('#RD_iptFechaEmision', false);
        _RD_iptFechaEmision.enable(true);
        ClsDsblMDL('#RD_iptFechaVencimiento', false);
        _RD_iptFechaVencimiento.enable(true);
        ClsDsblMDL('#RD_iptReferencia', false);
        ClsDsblMDL('#RD_iptImporte', false);
        ClsDsblMDL('#RD_iptObservacion', false);
    }

    function showFieldsPlanillasTributos() {
        $('#RD_InfoDocumento').fadeIn();
        //Habilitar campos
        $('#RD_InfoTipoMotivo').fadeIn();
        $('#RD_InfoFechaEmision').fadeIn();
        $('#RD_InfoFechaVencimiento').fadeIn();
        $('#RD_InfoReferencia').fadeIn();
        $('#RD_InfoTipoMoneda').fadeIn();
        $('#RD_InfoImporte').fadeIn();
        $('#RD_InfoTipoPago').fadeIn();
        $('#RD_InfoFormaPago').fadeIn();
        $('#RD_InfoObservacion').fadeIn();

        //Ocultar campos
        $('#RD_InfoNumeroIdentidadRemitente').fadeOut();
        $('#RD_InfoNombreRemitente').fadeOut();
        $('#RD_InfoNumeroDocumento').fadeOut();
        $('#RD_InfoPorcentajeIgv').fadeOut();
        $('#RD_InfoMontoPorcentajeIgv').fadeOut();
        $("#RD_InfoCorrelativo").fadeOut();

        //Mostrar archivos adjuntos
        $('#RD_InfoComplementos').fadeIn();
        $('#RD_InfoArchivos').fadeIn();
        
        
         $("#RD_InfoMovilidadDniTrabajador").fadeOut();
        $("#RD_InfoMovilidadNombreTrabajador").fadeOut();
        $("#RD_InfoMovilidadAreaTrabajador").fadeOut();
        $("#RD_InfoMovilidadCargoTrabajador").fadeOut();

        //Activar campos
        ClsDsblMDL('#RD_iptFechaEmision', false);
        _RD_iptFechaEmision.enable(true);
        ClsDsblMDL('#RD_iptFechaVencimiento', false);
        _RD_iptFechaVencimiento.enable(true);
        ClsDsblMDL('#RD_iptReferencia', false);
        ClsDsblMDL('#RD_iptImporte', false);
        ClsDsblMDL('#RD_iptObservacion', false);
    }
    

function DescargarArchivoTemporal(input){
	
	let _RD_iptArchivo_Array = $('#RD_iptArchivo_Array').val().split(',');
	let index;
	
	$.each( _RD_iptArchivo_Array, function( key, value ) {
		
		let explode = value.split('|');
		
		(explode[0] == input.data('tmp')) ? index = key : '';
		
	});
	
	$.fileDownload('/main/wsg/procesos-subir-archivos/descargar-archivo-temporal',{
		data:{archivo: _RD_iptArchivo_Array[index]},
		httpMethod: 'POST'
	});
	
}
    
function RemoverArchivoTemporal(input){
	
	let _RD_iptArchivo_Array = $('#RD_iptArchivo_Array').val().split(',');
	let index;
	
	$.each( _RD_iptArchivo_Array, function( key, value ) {
		
		let explode = value.split('|');
		
		(explode[0] == input.data('tmp')) ? index = key : '';
		
	});
	
	$.ajax({
		method: 'POST',
		url: '/main/wsg/procesos-subir-archivos/borrar-archivo',
		data: {archivo: _RD_iptArchivo_Array[index]}
		
	}).done(function(jsn) {
		
		if(jsn.status == 2){
			
			$.toast({
				class: 'warning',
				showIcon: 'trash',
				message: jsn.file,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			_RD_iptArchivo_Array.splice(index, 1);
			$('#RD_iptArchivo_Array').val(_RD_iptArchivo_Array);
			input.parent().parent().parent().parent().remove();
			
		}
		
	});
	
}
    
       
function SubirArchivosTemporales(input, type){   // Recibe el input file y las filtraciones de archivo
	
	var extensions = [
		[],									// Valor "0" Sin filtros que acepte cualquier tipo de archivos
		[".jpg",".png", ".jpeg"],			// Valor "1" Filtro Extensiones Imagenes
		[".pdf", ".xml", ".doc", ".xlsx"]	// Valor "2" Filtro Extensiones Archivos
	];
	
	const id = input.attr('id');
	
	input.kendoUpload({
		async: {
			saveUrl: "/main/wsg/procesos-subir-archivos/cargar-archivos/",				// Ruta donde se procesa y se carga el archivo
			removeUrl: "/main/wsg/procesos-subir-archivos/remover-archivos/",				// Ruta donde se remueve el archivo
			autoUpload: true                    
		},
		validation: {
			allowedExtensions: type,	// Extensiones permitidos segun el valor de la variable "type"
		},
		multiple: false,
		dropZone: input.parent(),
		localization: {
			select: "Seleccione o arrastre aquí el archivo a actualizar.",
			uploadFail: "Error, No se pudo subir el archivo. Intente de nuevo.",
			invalidFileExtension: "Error, Subir archivos con las siguientes extensiones: "+ type,
			uploadSuccess: "Se cargó con exito."
		},
		clear: function(e){
			console.log('clear');
		},
		error: function(e){
			console.log('error');
		},
		select: function(e){
			console.log('select');
		},
		remove: function(e){

			 let _fileArchivoNombreUpload = $('#'+id+'_Name').val().split(',');
			 let _fileArchivoExtUpload = $('#'+id+'_Ext').val().split(',');
			 let _fileArchivoTmp = $('#'+id+'_File').val().split(',');
			 
			 let indice = _fileArchivoNombreUpload.indexOf(e.files[0].name);
			 
			 _fileArchivoNombreUpload.splice(indice, 1);
			 _fileArchivoExtUpload.splice(indice, 1);
			 _fileArchivoTmp.splice(indice, 1);
			 
			 $('#'+id+'_Name').val(_fileArchivoNombreUpload);
			 $('#'+id+'_Ext').val(_fileArchivoExtUpload);
			 $('#'+id+'_File').val(_fileArchivoTmp);
			 
			 console.log('remove');
			 
		},
		upload: function(e){
			console.log('upload');
		},
		pause: function(e){
			console.log('pause');
		},
		complete: function(e){
			console.log('complete');
		},
		success: function (e){
			
			if(e.operation === 'upload'){
				
				jsnFileName = JSON.parse(e.XMLHttpRequest['responseText']);

				//-------------------------------------------------Nombres----------------------------------------------------------------------------------//
				
				var _fileArchivoNombreUpload = 	$('#'+id+'_Name').val().split(',');
				
				(_fileArchivoNombreUpload != '') ? _fileArchivoNombreUpload.push(jsnFileName['nombre']) : _fileArchivoNombreUpload = jsnFileName['nombre'];
				
				$('#'+id+'_Name').val(_fileArchivoNombreUpload);
				
				//-------------------------------------------------Extensiones-------------------------------------------------------------------------------//
				
				var _fileArchivoExtUpload = $('#'+id+'_Ext').val().split(',');
				
				(_fileArchivoExtUpload != '') ? _fileArchivoExtUpload.push(jsnFileName['extencion']) : _fileArchivoExtUpload = jsnFileName['extencion'];
				
				$('#'+id+'_Ext').val(_fileArchivoExtUpload);
				
				//--------------------------------------------------Archivos--------------------------------------------------------------------------------//
				
				var _fileArchivoTmp = $('#'+id+'_File').val().split(',');
				
				(_fileArchivoTmp != '') ? _fileArchivoTmp.push(jsnFileName['file']) : _fileArchivoTmp = jsnFileName['file'];
				
				$('#'+id+'_File').val(_fileArchivoTmp);
				
				//------------------------------------------------------------------------------------------------------------------------------------------//
				
				$.toast({
					class: 'success',
					showIcon: 'check',
					message: e.files[0].name,
					showProgress: 'bottom',
					classProgress: 'black'
				});
			}
			
			if(e.operation === 'remove'){
				
				$.toast({
					class: 'warning',
					showIcon: 'trash',
					message: e.files[0].name,
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
			}
			
			console.log('success');
			
		}
	});
	
	$(".k-dropzone").hide(); // ocultar la dropzone donde se sube los archivos, esto se usa cuando tenemos el diseño de semantic.
}
    
    
</script>