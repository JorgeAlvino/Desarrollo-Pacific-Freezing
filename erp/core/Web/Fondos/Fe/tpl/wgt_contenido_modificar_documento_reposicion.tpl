<form class="mdl-grid" name="frm" id="MF_frmModificarDocumentoReposicion"
    action="/documentos/wsg/procesos-modificar-documento/actualizar-documento-nuevo" method="post">
    <input type="hidden" name="idFondoDetalle" id="idFondoDetalle" value="{{rsFondoDetalle['fod_id']}}">
    <input type="hidden" name="RD_iptIdDocumento" id="RD_iptIdDocumento" value="{{rsFondoDetalle['dcu_id']}}">

    <!-- Cabecera -->
    <div
        class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
        <div class="mdl-grid">
            <!-- Clase de documento (Financiero, Interno, Servicios públicos, Otros) -->
            <div class="mdl-cell mdl-cell--2-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <input type="hidden" name="RD_iptClaseDocumento" id="RD_iptClaseDocumento"
                        value="{{claseDocumento['cdo_id']}}">
                    <input class="mdl-textfield__input" type="text" value="{{claseDocumento['cdo_nombre']}}" disabled>
                    <label class="mdl-textfield__label" for="RD_iptClaseDocumento">Clasificación</label>
                    <span class="mdl-textfield__error">Seleccione clasificacion</span>
                </div>
            </div>

            <!-- Tipo de documento -->
            <div class="mdl-cell mdl-cell--2-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <input type="hidden" name="RD_iptTipoDocumento" id="RD_iptTipoDocumento"
                        value="{{tipoDocumento['tdo_id']}}">
                    <input class="mdl-textfield__input" type="text" value="{{tipoDocumento['tdo_nombre']}}" disabled>
                    <label class="mdl-textfield__label" for="RD_iptTipoDocumento">Tipo de documento</label>
                    <span class="mdl-textfield__error">Seleccione un tipo</span>
                </div>
            </div>

            <!-- Fecha de recepción -->
            <div class="mdl-cell mdl-cell--2-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label" style="padding: 0;">
                    <input class="" name="RD_iptFechaRecepcion" id="RD_iptFechaRecepcion"
                        type="text" value="{{fechaRecepcion}}" disabled>
                    <span class="mdl-textfield__error">Ingrese la fecha</span>
                </div>
            </div>

            <!-- Empresa -->
            <div class="mdl-cell mdl-cell--2-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <input type="hidden" name="RD_iptEmpresa" id="RD_iptEmpresa" value="{{empresa['emp_id']}}">
                    <input class="mdl-textfield__input" type="text" value="{{empresa['emp_nombre']}}" disabled>
                    <label class="mdl-textfield__label active" for="RD_iptEmpresa">Empresa</label>
                </div>
            </div>

            <!-- Área -->
            <div class="mdl-cell mdl-cell--2-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <input type="hidden" name="RD_iptEmpresaArea" id="RD_iptEmpresaArea" value="{{area['ema_id']}}">
                    <input class="mdl-textfield__input" type="text" value="{{area['ema_area']}}" disabled>
                    <label class="mdl-textfield__label active" for="RD_iptEmpresaArea">Área</label>
                </div>
            </div>

            <!-- Localidad -->
            <div class="mdl-cell mdl-cell--2-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <input type="hidden" name="RD_iptLocalidad" id="RD_iptLocalidad" value="{{localidad['loc_id']}}">
                    <input class="mdl-textfield__input" type="text" value="{{localidad['loc_nombre']}}" disabled>
                    <label class="mdl-textfield__label active" for="RD_iptLocalidad">Localidad</label>
                </div>
            </div>
        </div>
    </div>

    <!-- Cuerpo del documento -->
    <div
        class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
        <div class="mdl-grid">
            {% if claseDocumento['cdo_id'] == constant("ID_CLASIFICACION_FINANCIERO") %}
            <!-- Botón buscar RUC -->
            <div class="mdl-cell mdl-cell--1-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-typography--text-left mdl-cell--middle"
                id="RD_InfoBtnBuscarRuc">
                <button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored"
                    id="RD_btnBuscarRuc"
                    {% if rsFondoDetalle['dcu_tdo_id'] == constant("ID_TIPO_DOC_FACTURA_ELECTRONICA") or rsFondoDetalle['dcu_tdo_id'] == constant("ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO") %}
                    disabled {% endif %}>
                    <i class="material-icons">search</i>
                </button>
            </div>

            <!-- DNI/RUC cliente | Financiero | Servicios públicos | (Otros | Factura no domiciliada/Otros) -->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoNumeroIdentidadRemitente">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptNumeroIdentidadRemitente"
                        id="RD_iptNumeroIdentidadRemitente" type="text" value="{{rsFondoDetalle['dcu_rte_numero']}}"
                        {% if rsFondoDetalle['dcu_tdo_id'] == constant("ID_TIPO_DOC_FACTURA_ELECTRONICA") or rsFondoDetalle['dcu_tdo_id'] == constant("ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO") %}
                        disabled {% endif %}>
                    <label class="mdl-textfield__label" for="RD_iptNumeroIdentidadRemitente">DNI/RUC Remitente</label>
                </div>
            </div>

            <!-- Persona/Empresa cliente | Financiero | Servicios públicos | (Otros | Factura no domiciliada/Otros) -->
            <div class="mdl-cell mdl-cell--8-col" id="RD_InfoNombreRemitente">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptNombreRemitente" id="RD_iptNombreRemitente"
                        type="text" value="{{rsFondoDetalle['dcu_rte_nombre']}}" readonly
                        {% if rsFondoDetalle['dcu_tdo_id'] == constant("ID_TIPO_DOC_FACTURA_ELECTRONICA") or rsFondoDetalle['dcu_tdo_id'] == constant("ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO") %}
                        disabled {% endif %}>
                    <label class="mdl-textfield__label" for="RD_iptNombreRemitente">Persona/Empresa</label>
                </div>
            </div>

            <!-- Dirección cliente | Financiero | Servicios públicos -->
            <div class="mdl-cell mdl-cell--8-col" id="RD_InfoDireccionRemitente">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptDireccionRemitente" id="RD_iptDireccionRemitente"
                        type="text" value="{{rsFondoDetalle['dcu_rte_direccion']}}" readonly
                        {% if rsFondoDetalle['dcu_tdo_id'] == constant("ID_TIPO_DOC_FACTURA_ELECTRONICA") or rsFondoDetalle['dcu_tdo_id'] == constant("ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO") %}
                        disabled {% endif %}>
                    <label class="mdl-textfield__label" for="RD_iptDireccionRemitente">Dirección Persona/Empresa</label>
                </div>
            </div>

            <!-- Estado cliente | Financiero | Servicios públicos -->
            <div class="mdl-cell mdl-cell--2-col" id="RD_InfoEstadoRemitente">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptEstadoRemitente" id="RD_iptEstadoRemitente"
                        type="text" value="{{rsFondoDetalle['dcu_rte_estado']}}" readonly
                        {% if rsFondoDetalle['dcu_tdo_id'] == constant("ID_TIPO_DOC_FACTURA_ELECTRONICA") or rsFondoDetalle['dcu_tdo_id'] == constant("ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO") %}
                        disabled {% endif %}>
                    <label class="mdl-textfield__label" for="RD_iptEstadoRemitente">Estado</label>
                </div>
            </div>

            <!-- Condición cliente | Financiero | Servicios públicos -->
            <div class="mdl-cell mdl-cell--2-col" id="RD_InfoCondicionRemitente">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptCondicionRemitente" id="RD_iptCondicionRemitente"
                        type="text" value="{{rsFondoDetalle['dcu_rte_condicion']}}" readonly
                        {% if rsFondoDetalle['dcu_tdo_id'] == constant("ID_TIPO_DOC_FACTURA_ELECTRONICA") or rsFondoDetalle['dcu_tdo_id'] == constant("ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO") %}
                        disabled {% endif %}>
                    <label class="mdl-textfield__label" for="RD_iptCondicionRemitente">Condición</label>
                </div>
            </div>

            {% if rsFondoDetalle['dcu_tdo_id'] == constant("ID_TIPO_DOC_FACTURA_ELECTRONICA") or rsFondoDetalle['dcu_tdo_id'] == constant("ID_TIPO_DOC_FACTURA_MANUAL") or rsFondoDetalle['dcu_tdo_id'] == constant("ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO") %}
            <!-- Serie documento | (Financiero | factura electrónica y manual/ rhe y rh manual) -->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoSerieDocumento">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptSerieDocumento" id="RD_iptSerieDocumento"
                        type="text" value="{{rsFondoDetalle['dcu_serie']}}"
                        {% if rsFondoDetalle['dcu_tdo_id'] == constant("ID_TIPO_DOC_FACTURA_ELECTRONICA") or rsFondoDetalle['dcu_tdo_id'] == constant("ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO") %}
                        disabled {% endif %}>
                    <label class="mdl-textfield__label" for="RD_iptSerieDocumento">Serie</label>
                </div>
            </div>

            <!-- Número documento | (Financiero | factura electrónica y manual/ rhe y rh manual) | (Otros | factura no domiciliada) -->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoNumeroDocumento">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptNumeroDocumento" id="RD_iptNumeroDocumento"
                        type="text" value="{{rsFondoDetalle['dcu_numero']}}"
                        {% if rsFondoDetalle['dcu_tdo_id'] == constant("ID_TIPO_DOC_FACTURA_ELECTRONICA") or rsFondoDetalle['dcu_tdo_id'] == constant("ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO") %}
                        disabled {% endif %}>
                    <label class="mdl-textfield__label" for="RD_iptNumeroDocumento">Número</label>
                </div>
            </div>

            <!-- Fecha de emisión | factura electrónica | factura manual | Servicios públicos | Factura no domiciliada | RHE | Planilla | Tributo-->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoFechaEmision">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext" style="padding: 0;">
                    <input class="" name="RD_iptFechaEmision" id="RD_iptFechaEmision" type="text"
                        value="{{rsFondoDetalle['dcu_fecha_emision']}}"
                        {% if rsFondoDetalle['dcu_tdo_id'] == constant("ID_TIPO_DOC_FACTURA_ELECTRONICA") or rsFondoDetalle['dcu_tdo_id'] == constant("ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO") %}
                        disabled {% endif %}>
                    <span class="mdl-textfield__error">Ingrese la fecha</span>
                </div>
            </div>

            <!-- Fecha de vencimiento | factura electrónica | factura manual | servicios públicos | factura no domiciliada | rhe | planillas | tributos -->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoFechaVencimiento">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext" style="padding: 0;">
                    <input class="" name="RD_iptFechaVencimiento" id="RD_iptFechaVencimiento"
                        type="text" value="{{rsFondoDetalle['dcu_fecha_vencimiento']}}">
                    <span class="mdl-textfield__error">Ingrese la fecha</span>
                </div>
            </div>
            {% endif %}

            {% if rsFondoDetalle['dcu_tdo_id'] == constant("ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO") %}
            <!-- Referencia | servicios públicos | factura no domiciliada | rhe | planillas | tributos -->
            <div class="mdl-cell mdl-cell--12-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <textarea class="mdl-textfield__input" type="text" rows="1" name="RD_iptReferencia"
                        id="RD_iptReferencia" disabled>{{rsFondoDetalle['dcu_referencia']}}</textarea>
                    <label class="mdl-textfield__label" for="RD_iptReferencia">Referencia</label>
                </div>
            </div>
            {% endif %}

            <!-- Tipo de moneda | todo -->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoTipoMoneda">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input name="RD_iptTipoMoneda" id="RD_iptTipoMoneda" type="hidden"
                        value="{{rsFondoDetalle['tim_id']}}">
                    <input class="mdl-textfield__input" type="text" value="{{rsFondoDetalle['tim_descripcion']}}"
                        disabled>
                    <label class="mdl-textfield__label active" for="RD_iptTipoMoneda">Moneda</label>
                </div>
            </div>

            <!-- Importe | todo -->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoImporte">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptImporte" id="RD_iptImporte" type="text"
                        value="{{rsFondoDetalle['dcu_importe']}}"
                        {% if rsFondoDetalle['dcu_tdo_id'] == constant("ID_TIPO_DOC_FACTURA_ELECTRONICA") or rsFondoDetalle['dcu_tdo_id'] == constant("ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO") %}
                        disabled {% endif %}>
                    <label class="mdl-textfield__label" for="RD_iptImporte">Importe</label>
                </div>
            </div>

            <!-- Tipo de pago -->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoTipoPago">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input name="RD_iptTipoPago" id="RD_iptTipoPago" type="hidden" value="{{rsFondoDetalle['dtp_id']}}">
                    <input class="mdl-textfield__input" type="text" value="{{rsFondoDetalle['dtp_nombre']}}" disabled>
                    <label class="mdl-textfield__label active" for="RD_iptTipoPago">Tipo pago</label>
                </div>
            </div>

            <!-- Forma de pago -->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoFormaPago">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input name="RD_iptFormaPago" id="RD_iptFormaPago" type="hidden"
                        value="{{rsFondoDetalle['dfp_id']}}">
                    <input class="mdl-textfield__input" type="text" value="{{rsFondoDetalle['dfp_nombre']}}" disabled>
                    <label class="mdl-textfield__label active" for="RD_iptFormaPago">Forma pago</label>
                </div>
            </div>

            {% if rsFondoDetalle['dcu_tdo_id'] == constant("ID_TIPO_DOC_FACTURA_ELECTRONICA") or rsFondoDetalle['dcu_tdo_id'] == constant("ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO") %}
            <!-- Estado SUNAT -->
            <div class="mdl-cell mdl-cell--2-col" id="RD_InfoEstadoDocumento">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input type="hidden" name="RD_iptCodigoEstadoDocumento" id="RD_iptCodigoEstadoDocumento"
                        value="{{rsFondoDetalle['dcs_consulta_xml_code']}}">
                    <input class="mdl-textfield__input" name="RD_iptEstadoDocumento" id="RD_iptEstadoDocumento"
                        type="text" value="{{rsFondoDetalle['dcs_consulta_xml_description']}}" readonly
                        {% if rsFondoDetalle['dcs_consulta_xml_code'] == 1 %} style="color: #2EA40C; font-weight: bold;"
                        {% else %} style="color: red; font-weight: bold;" {% endif %}>
                    <label id="label_estadoDocumentoSunatAutomatico" class="mdl-textfield__label"
                        for="RD_iptEstadoDocumento">Estado Sunat</label>
                    <span class="mdl-textfield__error">Consulte a SUNAT / Se requiere CDR</span>
                </div>
            </div>

            <!-- Botón para consultar el estado en SUNAT -->
            <div class="mdl-cell mdl-cell--1-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-typography--text-left mdl-cell--middle"
                id="RD_InfoBtnConsultarSunat">
                <button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored"
                    id="RD_iptConsultarSunat">
                    <i class="material-icons">search</i>
                </button>
            </div>
            {% endif %}

            {% if rsFondoDetalle['dcu_tdo_id'] == constant("ID_TIPO_DOC_FACTURA_ELECTRONICA") %}
            <!-- Estado CDR -->
            <div class="mdl-cell mdl-cell--9-col" id="RD_InfoEstadoCdr">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input type="hidden" name="RD_iptCodigoEstadoCdr" id="RD_iptCodigoEstadoCdr">
                    <input class="mdl-textfield__input" name="RD_iptEstadoCdr" id="RD_iptEstadoCdr" type="text"
                        value="{{rsFondoDetalle['dcs_contenido_cdr_description']}}" readonly
                        {% if rsFondoDetalle['dcs_contenido_cdr_code'] == 0 %}
                        style="color: #2EA40C; font-weight: bold;" {% else %} style="color: red; font-weight: bold;"
                        {% endif %}>
                    <label class="mdl-textfield__label" for="RD_iptEstadoCdr">Estado Cdr</label>
                    <span class="mdl-textfield__error">Consulte Cdr</span>
                </div>
            </div>
            {% endif %}

            {% if rsFondoDetalle['dcu_tdo_id'] == constant("ID_TIPO_DOC_FACTURA_ELECTRONICA") or rsFondoDetalle['dcu_tdo_id'] == constant("ID_TIPO_DOC_FACTURA_MANUAL") %}
            <!-- Es letra/factura negociable -->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoContiene">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <select class="mdl-textfield__input" name="RD_iptContiene" id="RD_iptContiene">
                        <option value="0">Seleccione...</option>
                        <option value="1" {% if rsFondoDetalle['dcu_contiene'] == 1 %} selected {% endif %}>Ninguno
                        </option>
                        <option value="2" {% if rsFondoDetalle['dcu_contiene'] == 2 %} selected {% endif %}>Letra
                        </option>
                        <option value="3" {% if rsFondoDetalle['dcu_contiene'] == 3 %} selected {% endif %}>Factura
                            negociable</option>
                    </select>
                    <label class="mdl-textfield__label" for="RD_iptContiene">Letra / F. Negociable</label>
                    <span class="mdl-textfield__error">Seleccione una opción</span>
                </div>
            </div>
            {% endif %}

            <!-- Observaciones -->
            <div class="mdl-cell mdl-cell--9-col" id="RD_InfoObservacion">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <textarea class="mdl-textfield__input" type="text" rows="1" name="RD_iptObservacion"
                        id="RD_iptObservacion">{{rsFondoDetalle['dcu_observacion']}}</textarea>
                    <label class="mdl-textfield__label" for="RD_iptObservacion">Observaciones</label>
                    <span class="mdl-textfield__error">Ingrese la observación</span>
                </div>
            </div>
            {% elseif claseDocumento['cdo_id'] == constant("ID_CLASIFICACION_INTERNO") %}
            <!-- Tipo de moneda | todo -->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoTipoMoneda">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input name="RD_iptTipoMoneda" id="RD_iptTipoMoneda" type="hidden"
                        value="{{rsFondoDetalle['tim_id']}}">
                    <input class="mdl-textfield__input" type="text" value="{{rsFondoDetalle['tim_descripcion']}}"
                        disabled>
                    <label class="mdl-textfield__label active" for="RD_iptTipoMoneda">Moneda</label>
                </div>
            </div>

            <!-- Importe | todo -->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoImporte">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptImporte" id="RD_iptImporte" type="text"
                        value="{{rsFondoDetalle['dcu_importe']}}">
                    <label class="mdl-textfield__label" for="RD_iptImporte">Importe</label>
                </div>
            </div>

            <!-- Tipo de pago -->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoTipoPago">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input name="RD_iptTipoPago" id="RD_iptTipoPago" type="hidden" value="{{rsFondoDetalle['dtp_id']}}">
                    <input class="mdl-textfield__input" type="text" value="{{rsFondoDetalle['dtp_nombre']}}" disabled>
                    <label class="mdl-textfield__label active" for="RD_iptTipoPago">Tipo pago</label>
                </div>
            </div>

            <!-- Forma de pago -->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoFormaPago">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input name="RD_iptFormaPago" id="RD_iptFormaPago" type="hidden"
                        value="{{rsFondoDetalle['dfp_id']}}">
                    <input class="mdl-textfield__input" type="text" value="{{rsFondoDetalle['dfp_nombre']}}" disabled>
                    <label class="mdl-textfield__label active" for="RD_iptFormaPago">Forma pago</label>
                </div>
            </div>

            <!-- Movilidad listado de los desplazamiento | Documentos internos planilla por gastos de movilidad -->
            <div id="gridListadoDocumentoDetalle"></div>
            {% elseif claseDocumento['cdo_id'] == constant("ID_CLASIFICACION_SERVICIOS_PUBLICOS") %}
            <!-- Botón buscar RUC -->
            <div class="mdl-cell mdl-cell--1-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-typography--text-left mdl-cell--middle"
                id="RD_InfoBtnBuscarRuc">
                <button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored"
                    id="RD_btnBuscarRuc" disabled>
                    <i class="material-icons">search</i>
                </button>
            </div>
            <!-- DNI/RUC cliente | Financiero | Servicios públicos | (Otros | Factura no domiciliada/Otros) -->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoNumeroIdentidadRemitente">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptNumeroIdentidadRemitente"
                        id="RD_iptNumeroIdentidadRemitente" value="{{rsFondoDetalle['dcu_rte_numero']}}" type="text">
                    <label class="mdl-textfield__label" for="RD_iptNumeroIdentidadRemitente">DNI/RUC Remitente</label>
                    <span class="mdl-textfield__error RD_iptNumeroIdentidadRemitente">Ingrese el número</span>
                </div>
            </div>

            <!-- Persona/Empresa cliente | Financiero | Servicios públicos | (Otros | Factura no domiciliada/Otros) -->
            <div class="mdl-cell mdl-cell--8-col" id="RD_InfoNombreRemitente">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptNombreRemitente" id="RD_iptNombreRemitente"
                        value="{{rsFondoDetalle['dcu_rte_nombre']}}" type="text" readonly>
                    <label class="mdl-textfield__label" for="RD_iptNombreRemitente">Persona/Empresa</label>
                    <span class="mdl-textfield__error">Ingrese razón social del remitente</span>
                </div>
            </div>

            <!-- Dirección cliente | Financiero | Servicios públicos -->
            <div class="mdl-cell mdl-cell--8-col" id="RD_InfoDireccionRemitente">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptDireccionRemitente" id="RD_iptDireccionRemitente"
                        value="{{rsFondoDetalle['dcu_rte_direccion']}}" type="text" readonly>
                    <label class="mdl-textfield__label" for="RD_iptDireccionRemitente">Dirección Persona/Empresa</label>
                    <span class="mdl-textfield__error">Ingrese dirección del remitente</span>
                </div>
            </div>

            <!-- Estado cliente | Financiero | Servicios públicos -->
            <div class="mdl-cell mdl-cell--2-col" id="RD_InfoEstadoRemitente">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptEstadoRemitente" id="RD_iptEstadoRemitente"
                        value="{{rsFondoDetalle['dcu_rte_estado']}}" type="text" readonly>
                    <label class="mdl-textfield__label" for="RD_iptEstadoRemitente">Estado</label>
                    <span class="mdl-textfield__error">Ingrese estado del remitente</span>
                </div>
            </div>

            <!-- Condición cliente | Financiero | Servicios públicos -->
            <div class="mdl-cell mdl-cell--2-col" id="RD_InfoCondicionRemitente">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptCondicionRemitente" id="RD_iptCondicionRemitente"
                        value="{{rsFondoDetalle['dcu_rte_condicion']}}" type="text" readonly>
                    <label class="mdl-textfield__label" for="RD_iptCondicionRemitente">Condición</label>
                    <span class="mdl-textfield__error">Ingrese condición del remitente</span>
                </div>
            </div>

            <!-- Número suministro | Servicios públicos -->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoNumeroSuministroDocumento">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptNumeroSuministroDocumento"
                        id="RD_iptNumeroSuministroDocumento" value="{{rsFondoDetalle['dcu_numero_suministro']}}"
                        type="text">
                    <label class="mdl-textfield__label" for="RD_iptNumeroSuministroDocumento">Número Suministro</label>
                    <span class="mdl-textfield__error RD_iptNumeroSuministroDocumento">Ingrese el nro. suministro</span>
                </div>
            </div>

            <!-- Número recibo | Servicios públicos -->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoNumeroReciboDocumento">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptNumeroReciboDocumento"
                        id="RD_iptNumeroReciboDocumento" value="{{rsFondoDetalle['dcu_numero_recibo']}}" type="text">
                    <label class="mdl-textfield__label" for="RD_iptNumeroReciboDocumento">Número recibo</label>
                    <span class="mdl-textfield__error RD_iptNumeroReciboDocumento">Ingrese el nro. recibo</span>
                </div>
            </div>

            <!-- Fecha de emisión | factura electrónica | factura manual | Servicios públicos | Factura no domiciliada | RHE | Planilla | Tributo-->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoFechaEmision">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext" style="padding: 0;">
                    <input class="" name="RD_iptFechaEmision" id="RD_iptFechaEmision" type="text"
                        value="{{rsFondoDetalle['dcu_fecha_emision']}}"
                        {% if rsFondoDetalle['dcu_tdo_id'] == constant("ID_TIPO_DOC_FACTURA_ELECTRONICA") or rsFondoDetalle['dcu_tdo_id'] == constant("ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO") %}
                        disabled {% endif %}>
                </div>
            </div>

            <!-- Fecha de vencimiento | factura electrónica | factura manual | servicios públicos | factura no domiciliada | rhe | planillas | tributos -->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoFechaVencimiento">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext" style="padding: 0;">
                    <input class="" name="RD_iptFechaVencimiento" id="RD_iptFechaVencimiento"
                        type="text" value="{{rsFondoDetalle['dcu_fecha_vencimiento']}}">
                    
                </div>
            </div>

            <!-- Período de facturación | Servicios públicos -->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfPeriodoFacturacionDocumento">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_ipPeriodoFacturacionDocumento"
                        id="RD_ipPeriodoFacturacionDocumento" value="{{rsFondoDetalle['dcu_periodo_facturacion']}}"
                        type="text">
                    <label class="mdl-textfield__label" for="RD_ipPeriodoFacturacionDocumento">Periodo
                        facturación</label>
                    <span class="mdl-textfield__error RD_ipPeriodoFacturacionDocumento">Ingrese el periodo</span>
                </div>
            </div>

            <!-- Referencia | servicios públicos | factura no domiciliada | rhe | planillas | tributos -->
            <div class="mdl-cell mdl-cell--9-col" id="RD_InfoReferencia">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <textarea class="mdl-textfield__input" type="text" rows="1" name="RD_iptReferencia"
                        id="RD_iptReferencia">{{rsFondoDetalle['dcu_referencia']}}</textarea>
                    <label class="mdl-textfield__label" for="RD_iptReferencia">Referencia</label>
                    <span class="mdl-textfield__error">Ingrese la referencia</span>
                </div>
            </div>

            <!-- Tipo de moneda | todo -->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoTipoMoneda">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input name="RD_iptTipoMoneda" id="RD_iptTipoMoneda" type="hidden"
                        value="{{rsFondoDetalle['tim_id']}}">
                    <input class="mdl-textfield__input" type="text" value="{{rsFondoDetalle['tim_descripcion']}}"
                        disabled>
                    <label class="mdl-textfield__label active" for="RD_iptTipoMoneda">Moneda</label>
                </div>
            </div>

            <!-- Importe | todo -->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoImporte">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptImporte" id="RD_iptImporte" type="text"
                        value="{{rsFondoDetalle['dcu_importe']}}">
                    <label class="mdl-textfield__label" for="RD_iptImporte">Importe</label>
                </div>
            </div>

            <!-- Tipo de pago -->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoTipoPago">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input name="RD_iptTipoPago" id="RD_iptTipoPago" type="hidden" value="{{rsFondoDetalle['dtp_id']}}">
                    <input class="mdl-textfield__input" type="text" value="{{rsFondoDetalle['dtp_nombre']}}" disabled>
                    <label class="mdl-textfield__label active" for="RD_iptTipoPago">Tipo pago</label>
                </div>
            </div>

            <!-- Forma de pago -->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoFormaPago">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input name="RD_iptFormaPago" id="RD_iptFormaPago" type="hidden"
                        value="{{rsFondoDetalle['dfp_id']}}">
                    <input class="mdl-textfield__input" type="text" value="{{rsFondoDetalle['dfp_nombre']}}" disabled>
                    <label class="mdl-textfield__label active" for="RD_iptFormaPago">Forma pago</label>
                </div>
            </div>

            <!-- Observaciones -->
            <div class="mdl-cell mdl-cell--9-col" id="RD_InfoObservacion">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <textarea class="mdl-textfield__input" type="text" rows="1" name="RD_iptObservacion"
                        id="RD_iptObservacion">{{rsFondoDetalle['dcu_observacion']}}</textarea>
                    <label class="mdl-textfield__label" for="RD_iptObservacion">Observaciones</label>
                    <span class="mdl-textfield__error">Ingrese la observación</span>
                </div>
            </div>
            {% elseif claseDocumento['cdo_id'] == constant("ID_CLASIFICACION_OTROS") %}
            {% if rsFondoDetalle['dcu_tdo_id'] == constant("ID_TIPO_DOC_FACTURA_NO_DOMICILIADA") or rsFondoDetalle['dcu_tdo_id'] == constant("ID_TIPO_DOC_OTRO_DOCUMENTO") %}
            <!-- DNI/RUC cliente | Financiero | Servicios públicos | (Otros | Factura no domiciliada/Otros) -->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoNumeroIdentidadRemitente">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptNumeroIdentidadRemitente"
                        id="RD_iptNumeroIdentidadRemitente" type="text" value="{{rsFondoDetalle['dcu_rte_numero']}}">
                    <label class="mdl-textfield__label" for="RD_iptNumeroIdentidadRemitente">DNI/RUC Remitente</label>
                </div>
            </div>

            <!-- Persona/Empresa cliente | Financiero | Servicios públicos | (Otros | Factura no domiciliada/Otros) -->
            <div class="mdl-cell mdl-cell--8-col" id="RD_InfoNombreRemitente">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptNombreRemitente" id="RD_iptNombreRemitente"
                        type="text" value="{{rsFondoDetalle['dcu_rte_nombre']}}">
                    <label class="mdl-textfield__label" for="RD_iptNombreRemitente">Persona/Empresa</label>
                </div>
            </div>

            <!-- Número documento | (Financiero | factura electrónica y manual/ rhe y rh manual) | (Otros | factura no domiciliada) -->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoNumeroDocumento">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptNumeroDocumento" id="RD_iptNumeroDocumento"
                        type="text" value="{{rsFondoDetalle['dcu_numero']}}">
                    <label class="mdl-textfield__label" for="RD_iptNumeroDocumento">Número</label>
                </div>
            </div>
            {% endif %}

            {% if rsFondoDetalle['dcu_tdo_id'] == constant("ID_TIPO_DOC_PLANILLA") or rsFondoDetalle['dcu_tdo_id'] == constant("ID_TIPO_DOC_TRIBUTO") %}
            <!-- Tipo de motivo | (Otros | planillas/tributos) -->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoTipoMotivo">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <select class="mdl-textfield__input" name="RD_iptTipoMotivo" id="RD_iptTipoMotivo">
                        <option value="0">Seleccione...</option>
                        {% for tipomotivo in rsDcnTipoMotivo %}
                        <option value="{{tipomotivo['dtm_id']}}"
                            {% if tipomotivo['dtm_id'] == rsFondoDetalle['dcu_dtm_id'] %} selected {% endif %}>
                            {{ tipomotivo['dtm_descripcion'] }}</option>
                        {% endfor %}
                    </select>
                    <label class="mdl-textfield__label" for="RD_iptTipoMotivo">Tipo de motivo</label>
                    <span class="mdl-textfield__error">Seleccione una opción</span>
                </div>
            </div>
            {% endif %}

            <!-- Fecha de emisión | factura electrónica | factura manual | Servicios públicos | Factura no domiciliada | RHE | Planilla | Tributo-->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoFechaEmision">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext" style="padding: 0;">
                    <input class="" name="RD_iptFechaEmision" id="RD_iptFechaEmision" type="text"
                        value="{{rsFondoDetalle['dcu_fecha_emision']}}"
                        {% if rsFondoDetalle['dcu_tdo_id'] == constant("ID_TIPO_DOC_FACTURA_ELECTRONICA") or rsFondoDetalle['dcu_tdo_id'] == constant("ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO") %}
                        disabled {% endif %}>
                </div>
            </div>

            <!-- Fecha de vencimiento | factura electrónica | factura manual | servicios públicos | factura no domiciliada | rhe | planillas | tributos -->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoFechaVencimiento">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext" style="padding: 0;">
                    <input class="" name="RD_iptFechaVencimiento" id="RD_iptFechaVencimiento"
                        type="text" value="{{rsFondoDetalle['dcu_fecha_vencimiento']}}">
                </div>
            </div>

            <!-- Referencia | servicios públicos | factura no domiciliada | rhe | planillas | tributos -->
            <div class="mdl-cell mdl-cell--12-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <textarea class="mdl-textfield__input" type="text" rows="1" name="RD_iptReferencia"
                        id="RD_iptReferencia">{{rsFondoDetalle['dcu_referencia']}}</textarea>
                    <label class="mdl-textfield__label" for="RD_iptReferencia">Referencia</label>
                </div>
            </div>

            <!-- Tipo de moneda | todo -->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoTipoMoneda">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input name="RD_iptTipoMoneda" id="RD_iptTipoMoneda" type="hidden"
                        value="{{rsFondoDetalle['tim_id']}}">
                    <input class="mdl-textfield__input" type="text" value="{{rsFondoDetalle['tim_descripcion']}}"
                        disabled>
                    <label class="mdl-textfield__label active" for="RD_iptTipoMoneda">Moneda</label>
                </div>
            </div>

            <!-- Importe | todo -->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoImporte">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptImporte" id="RD_iptImporte" type="text"
                        value="{{rsFondoDetalle['dcu_importe']}}"
                        {% if rsFondoDetalle['dcu_tdo_id'] == constant("ID_TIPO_DOC_FACTURA_ELECTRONICA") or rsFondoDetalle['dcu_tdo_id'] == constant("ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO") %}
                        disabled {% endif %}>
                    <label class="mdl-textfield__label" for="RD_iptImporte">Importe</label>
                </div>
            </div>

            <!-- Tipo de pago -->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoTipoPago">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input name="RD_iptTipoPago" id="RD_iptTipoPago" type="hidden" value="{{rsFondoDetalle['dtp_id']}}">
                    <input class="mdl-textfield__input" type="text" value="{{rsFondoDetalle['dtp_nombre']}}" disabled>
                    <label class="mdl-textfield__label active" for="RD_iptTipoPago">Tipo pago</label>
                </div>
            </div>

            <!-- Forma de pago -->
            <div class="mdl-cell mdl-cell--3-col" id="RD_InfoFormaPago">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input name="RD_iptFormaPago" id="RD_iptFormaPago" type="hidden"
                        value="{{rsFondoDetalle['dfp_id']}}">
                    <input class="mdl-textfield__input" type="text" value="{{rsFondoDetalle['dfp_nombre']}}" disabled>
                    <label class="mdl-textfield__label active" for="RD_iptFormaPago">Forma pago</label>
                </div>
            </div>

            <!-- Observaciones -->
            <div class="mdl-cell mdl-cell--9-col" id="RD_InfoObservacion">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <textarea class="mdl-textfield__input" type="text" rows="1" name="RD_iptObservacion"
                        id="RD_iptObservacion">{{rsFondoDetalle['dcu_observacion']}}</textarea>
                    <label class="mdl-textfield__label" for="RD_iptObservacion">Observaciones</label>
                    <span class="mdl-textfield__error">Ingrese la observación</span>
                </div>
            </div>
            {% endif %}
        </div>
    </div>

    <!-- Menú para ingresar archivos adjuntos -->
    <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp"
        id="RD_InfoComplementos">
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
                    id="RD_btnAgregarArchivo" type="button"><i class="material-icons">note_add</i>Agregar
                    archivo</button>
            </div>
        </div>
    </div>

    <!-- Listado de los archivos cargados -->
    <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp"
        id="RD_InfoArchivos">
        <div class="mdl-grid">
            <div class="mdl-cell mdl-cell--12-col">
                <table class="mdl-data-table mdl-js-data-table" width="100%" id="cntArchivosCargadosmod">
                    {{listadoArchivosGuardados}}
                </table>
            </div>
        </div>
    </div>

    <button id="myButton" type="button"></button>
</form>

<script>
    _idDocumento = "{{rsFondoDetalle['dcu_id']}}";

    //Css y funcionalidad de gridListadoDocumentoDetalle Interno Planilla por gastos de movilidad
    var dataSourceListadoDocumentoDetalle = new kendo.data.DataSource({
        transport: {
            read: {
                url: "/documentos/wsg/procesos-modificar-documento/lista-documento-detalle/",
                dataType: "jsonp",
                type: 'post',
                data: {
                    idDocumento: _idDocumento,
                }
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

            $('.MD_linkEditarItem').click(function(e) {
                e.preventDefault();
                _idItem = $(this).data('iditem');

                MainDialog({
                    tipo: 'prompt',
                    titulo: 'Editar item',
                    tipoContenido: 'ajax',
                    idDialog: '#BP_DialogPromptMedium',
                    contenido: {
                        url: '/documentos/wsg/procesos-modificar-documento/contenido-editar-item-modificar-documento/',
                        datos: {
                            idItem: _idItem
                        },
                        frmAjx: {
                            idFrm: '#MD_frmModificarDocumentoEditarItem',
                            success: function(data) {
                                if (data.status == 1) {
                                    /* if (data.error.MF_iptMotivoEdit !== undefined && data.error.MF_iptMotivoEdit != '') {
                                        SetErrMDL('#MF_iptMotivoEdit', false);
                                    }
                                    if (data.error.MF_iptMontoEstimadoEdit !== undefined && data.error.MF_iptMontoEstimadoEdit != '') {
                                        SetErrMDL('#MF_iptMontoEstimadoEdit', false);
                                    }
                                    if (data.error.error_valor_ingresado !== undefined && data.error.error_valor_ingresado != '') {
                                        alert(data.error.error_valor_ingresado);
                                    } */
                                }
                                if (data.status == 2) {
                                    dataSourceListadoDocumentoDetalle.read();
                                }
                            }
                        },
                        success: function() {
                            UpdateMDL();
                        }
                    },
                    botones: {
                        aceptar: {
                            idAceptar: '#BP_btnDialogPromptMediumActualizar',
                            visible: true
                        },
                        cancelar: {
                            idCancelar: '#BP_btnDialogPromptMediumCancelar'
                        }
                    }
                });
            });

            $('.MD_linkQuitarItem').click(function(e) {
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
                                }).done(function(jsn) {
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

    //Botón buscar RUC
    $('#RD_btnBuscarRuc').click(function(e) {
        e.preventDefault();
        buscarRuc();
    });

    $('#RD_iptNumeroIdentidadRemitente').on('keydown', function(e) {
        resetInputsClientes();
    });

    //Css de la fecha de emisión
    $('#RD_iptFechaEmision').kendoDatePicker({
        culture: "es-PE",
        format: "dd/MM/yyyy",
        timeFormat: "HH:mm",
        label: {
            content: "Fecha Emisión",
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

    //Css de la fecha de vencimiento
    $('#RD_iptFechaVencimiento').kendoDatePicker({
        culture: "es-PE",
        format: "dd/MM/yyyy",
        timeFormat: "HH:mm",
        label: {
            content: "Fecha Vencimiento",
            floating: true
        },
        change: function() {
            SetKdDtMDL(
                '#RD_iptFechaVencimiento'); //Para hacer chiquita el label de "Fecha vencimiento"
            ClsErrMDL('#RD_iptFechaVencimiento');
        },
        open: function(e) {
            ClsErrMDL('#RD_iptFechaVencimiento', true,
                true); //Para limpiar el error que sale cuando no ingresas la fecha de vencimiento
        }
    });
    
    $('#RD_iptFechaRecepcion').kendoDatePicker({
        culture: "es-PE",
        format: "dd/MM/yyyy",
        timeFormat: "HH:mm",
        label: {
            content: "Fecha Recepción",
            floating: true
        }
    });
    
    //Css y funcionalidad del botón "Seleccione archivo"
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
                if (value.extension != '.pdf' && value.extension != '.PDF' && value
                    .extension !=
                    '.png' && value.extension != '.PNG' && value.extension != '.jpg' &&
                    value
                    .extension != '.JPG' && value.extension != '.txt' && value.extension !=
                    '.TXT'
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
    
    
    //Botón agregar archivo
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
                if (jsn.error.RD_iptTipoArchivo !== undefined && jsn.error.RD_iptTipoArchivo !=
                    '') {
                    SetErrMDL('#RD_iptTipoArchivo', false);
                }
                if (jsn.error.RD_iptCodigoArchivo !== undefined && jsn.error
                    .RD_iptCodigoArchivo !=
                    '') {
                    SetErrMDL('#RD_iptCodigoArchivo', false);
                }
                if (jsn.error.error_falta_archivo !== undefined && jsn.error
                    .error_falta_archivo !=
                    '') {
                    alert(jsn.error.error_falta_archivo);
                }
            } else if (jsn.status == 2) {
                //$(".k-upload-files > li").remove();
                
                var _file_input = $("#RD_iptArchivo").data("kendoUpload");
		
    			_file_input.clearAllFiles();

                $('#cntArchivosCargadosmod').load(
                    '/documentos/wsg/procesos-modificar-documento/cargar-lista-archivos', {
                        idDocumento: _idDocumento
                    },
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

    //Botón eliminar archivo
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
                            $('#cntArchivosCargadosmod').load('/documentos/wsg/procesos-modificar-documento/cargar-lista-archivos', {idDocumento: _idDocumento});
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
</script>