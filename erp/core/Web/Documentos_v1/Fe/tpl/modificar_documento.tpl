{% if rsDcnDocumento['dcu_cdo_id'] == constant("ID_CLASIFICACION_FINANCIERO") AND rsDcnDocumento['dcu_version'] == 2 %}
<div class="mdl-grid">
    <div class="mdl-cell mdl-cell--12-col mdl-cell--middle">
        <h4>El Documento no puede ser modificado, porque no pertenece a su modulo.</h4>
    </div>
</div>
<script type="text/javascript">
    var startPage = function() {
    	// -------------- Datos Session - Modulo ---------------------- //
		$("#Session_Permiso").text('{{ SessionPermiso }}');
		$("#Session_SubModulo").text('{{ SessionSubModulo }}');
		$("#Session_Modulo").text('{{ SessionModulo }}');
		
    }
</script>
{% else %}
<form class="mdl-grid" name="frm" id="RD_frmDocumento"
    action="/documentos/wsg/procesos-modificar-documento/actualizar-documento" method="post">
    <input type="hidden" name="RD_iptIdDocumento" id="RD_iptIdDocumento" value="{{ rsDcnDocumento['dcu_id'] }}" />
    <input type="hidden" name="RD_iptIdFondoDetalle" id="RD_iptIdFondoDetalle"
        value="{{ rsDcnDocumento['dcu_fod_id'] }}" />
    <input type="hidden" name="RD_iptNombreArchivoXml" id="RD_iptNombreArchivoXml"
        value="{{ rsDcnDocumentoSunat['dcs_nombre_archivo_xml'] }}" />

    <div
        class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
        <div class="mdl-grid">

            <div class="mdl-cell mdl-cell--2-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <select class="mdl-textfield__input" name="RD_iptClaseDocumento" id="RD_iptClaseDocumento" disabled>
                        <option value="0">Seleccione...</option>
                        {% for clase in rsClasesDocumento %}
                        <option value="{{ clase['cdo_id'] }}" {% if rsDcnDocumento['dcu_cdo_id'] == clase['cdo_id'] %}
                            selected="selected" {% endif %}>{{ clase['cdo_nombre'] }}</option>
                        {% endfor %}
                    </select>
                    <label class="mdl-textfield__label" for="RD_iptClaseDocumento">Clasificación de documento</label>
                    <span class="mdl-textfield__error">Seleccione una clase</span>
                </div>
            </div>
            <div class="mdl-cell mdl-cell--2-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <select class="mdl-textfield__input" name="RD_iptTipoDocumento" id="RD_iptTipoDocumento">
                        <option value="0">Seleccione...</option>
                        {% for tipo in rsDcnTiposDocumento %}
                        <option value="{{ tipo['tdo_id'] }}" {% if rsDcnDocumento['dcu_tdo_id'] == tipo['tdo_id'] %}
                            selected="selected" {% endif %}>{{ tipo['tdo_nombre'] }}</option>
                        {% endfor %}
                    </select>
                    <label class="mdl-textfield__label" for="RD_iptTipoDocumento">Tipo de documento</label>
                    <span class="mdl-textfield__error">Seleccione un tipo</span>
                </div>
            </div>
            <div class="mdl-cell mdl-cell--2-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext" style="padding: 0;">
                    <input class="" name="RD_iptFechaRecepcion" id="RD_iptFechaRecepcion"
                        type="text" value="{{ rsDcnDocumento['dcu_fecha_recepcion'] }}" disabled>
                    <span class="mdl-textfield__error">Ingrese la fecha</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--2-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <select class="mdl-textfield__input" name="RD_iptEmpresa" id="RD_iptEmpresa"
                        {% if rsDcnDocumento['dcu_tdo_id'] == 1 or rsDcnDocumento['dcu_tdo_id'] == 11 or tipoUsuario == 6 %}
                        disabled {% endif %}>
                        <option value="0">Seleccione...</option>
                        {% for empresa in rsEmpresasEntornoTrabajo %}
                        <option value="{{ empresa['emp_id'] }}"
                            {% if rsDcnDocumento['dcu_emp_id'] == empresa['emp_id'] %} selected="selected" {% endif %}>
                            {{ empresa['emp_nombre'] }}</option>
                        {% endfor %}
                    </select>
                    <label class="mdl-textfield__label" for="RD_iptEmpresa">Empresa</label>
                    <span class="mdl-textfield__error">Seleccione una empresa</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--2-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <select class="mdl-textfield__input" name="RD_iptEmpresaArea" id="RD_iptEmpresaArea"
                        {% if tipoUsuario == 6 or rsDcnDocumento['dcu_fod_id'] != '' %} disabled {% endif %}>
                        <option value="0">Seleccione...</option>
                        {% for area in rsEmpresaAreas %}
                        <option value="{{ area['id'] }}" {% if rsDcnDocumento['dcu_ema_id'] == area['id'] %}
                            selected="selected" {% endif %}>{{ area['nombre'] }}</option>
                        {% endfor %}
                    </select>
                    <label class="mdl-textfield__label" for="RD_iptEmpresaArea">Área</label>
                    <span class="mdl-textfield__error">Seleccione un área</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--2-col hidden">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <select class="mdl-textfield__input" name="RD_iptLocalidad" id="RD_iptLocalidad"
                        {% if tipoUsuario == 6 or rsDcnDocumento['dcu_fod_id'] != '' %} disabled {% endif %}>
                        <option value="0">Seleccione...</option>
                        {% for rsLocalidad in rsLocalidades %}
                        <option value="{{ rsLocalidad['loc_id'] }}"
                            {% if rsDcnDocumento['dcu_loc_id'] == rsLocalidad['loc_id'] %} selected="selected"
                            {% endif %}>{{ rsLocalidad['loc_nombre'] }}</option>
                        {% endfor %}
                    </select>
                    <label class="mdl-textfield__label" for="RD_iptLocalidad">Localidad</label>
                    <span class="mdl-textfield__error">Seleccione una localidad</span>
                </div>
            </div>

        </div>
    </div>

    {% if rsDcnDocumento['dcu_cdo_id'] == constant("ID_CLASIFICACION_FINANCIERO") %}
    <div
        class="mdl-cell mdl-cell--8-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
        <div class="mdl-grid">

            {% if rsDcnDocumento['dcu_tdo_id'] == constant("ID_TIPO_DOC_FACTURA_ELECTRONICA") or rsDcnDocumento['dcu_tdo_id'] == constant("ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO") %}
            <div class="mdl-cell mdl-cell--8-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-cell--middle">
                {% if rsDcnDocumentoSunat['dcs_nombre_archivo_xml'] != '' %}
                <p>Archivo XML: {{ rsDcnDocumentoSunat['dcs_nombre_archivo_xml'] }}</p>
                {% else %}
                <p>No hay archivo XML cargado</p>
                {% endif %}
            </div>

            <div
                class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-typography--text-right mdl-cell--middle">
                <input type="hidden" name="RD_iptNombreDocumento" id="RD_iptNombreDocumento"
                    value="{{ rsDcnDocumentoSunat['dcs_nombre_archivo_xml'] }}" />
                <button id="RD_btnVistaPrevia" type="button"
                    class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"
                    {% if rsDcnDocumentoSunat['dcs_nombre_archivo_xml'] == '' %} disabled {% endif %}><i
                        class="material-icons">remove_red_eye</i> Vista previa</button>
            </div>
            {% endif %}

            <div
                class="mdl-cell mdl-cell--1-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-typography--text-left mdl-cell--middle">
                <button type="submit" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored"
                    id="RD_btnBuscarRuc"
                    {% if rsDcnDocumento['dcu_tdo_id'] == 1 or rsDcnDocumento['dcu_tdo_id'] == 11 %} disabled
                    {% endif %}><i class="material-icons">search</i></button>
            </div>

            <div class="mdl-cell mdl-cell--3-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptNumeroIdentidadRemitente"
                        id="RD_iptNumeroIdentidadRemitente" type="text" value="{{ rsDcnDocumento['dcu_rte_numero'] }}"
                        {% if rsDcnDocumento['dcu_tdo_id'] == 1 or rsDcnDocumento['dcu_tdo_id'] == 11 %} disabled
                        {% endif %}>
                    <label class="mdl-textfield__label" for="RD_iptNumeroIdentidadRemitente">DNI/RUC Remitente</label>
                    <span class="mdl-textfield__error RD_iptNumeroIdentidadRemitente">Ingrese el documento de
                        identidad</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--8-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptNombreRemitente" id="RD_iptNombreRemitente"
                        type="text" readonly value="{{ rsDcnDocumento['dcu_rte_nombre'] }}"
                        {% if rsDcnDocumento['dcu_tdo_id'] == 1 or rsDcnDocumento['dcu_tdo_id'] == 11 %} disabled
                        {% endif %}>
                    <label class="mdl-textfield__label" for="RD_iptNombreRemitente">Persona/Empresa</label>
                    <span class="mdl-textfield__error">Ingrese la razón social</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--8-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptDireccionRemitente" id="RD_iptDireccionRemitente"
                        type="text" readonly value="{{ rsDcnDocumento['dcu_rte_direccion'] }}"
                        {% if rsDcnDocumento['dcu_tdo_id'] == 1 or rsDcnDocumento['dcu_tdo_id'] == 11 %} disabled
                        {% endif %}>
                    <label class="mdl-textfield__label" for="RD_iptDireccionRemitente">Dirección Persona/Empresa</label>
                    <span class="mdl-textfield__error">Ingrese la dirección</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--2-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptEstadoRemitente" id="RD_iptEstadoRemitente"
                        type="text" readonly value="{{ rsDcnDocumento['dcu_rte_estado'] }}"
                        {% if rsDcnDocumento['dcu_tdo_id'] == 1 or rsDcnDocumento['dcu_tdo_id'] == 11 %} disabled
                        {% endif %}>
                    <label class="mdl-textfield__label" for="RD_iptEstadoRemitente">Estado</label>
                    <span class="mdl-textfield__error">Ingrese el estado</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--2-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptCondicionRemitente" id="RD_iptCondicionRemitente"
                        type="text" readonly value="{{ rsDcnDocumento['dcu_rte_condicion'] }}"
                        {% if rsDcnDocumento['dcu_tdo_id'] == 1 or rsDcnDocumento['dcu_tdo_id'] == 11 %} disabled
                        {% endif %}>
                    <label class="mdl-textfield__label" for="RD_iptCondicionRemitente">Condición</label>
                    <span class="mdl-textfield__error">Ingrese la condición</span>
                </div>
            </div>

            {% if rsDcnDocumento['dcu_tdo_id'] == constant("ID_TIPO_DOC_FACTURA_ELECTRONICA") or rsDcnDocumento['dcu_tdo_id'] == constant("ID_TIPO_DOC_FACTURA_MANUAL") or
			rsDcnDocumento['dcu_tdo_id'] == constant("ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO") %}
            <div class="mdl-cell mdl-cell--3-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptSerieDocumento" id="RD_iptSerieDocumento"
                        type="text" value="{{ rsDcnDocumento['dcu_serie'] }}"
                        {% if rsDcnDocumento['dcu_tdo_id'] == 1 or rsDcnDocumento['dcu_tdo_id'] == 11 %} disabled
                        {% endif %}>
                    <label class="mdl-textfield__label" for="RD_iptSerieDocumento">Serie</label>
                    <span class="mdl-textfield__error">Ingrese la serie</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--3-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptNumeroDocumento" id="RD_iptNumeroDocumento"
                        type="text" value="{{ rsDcnDocumento['dcu_numero'] }}"
                        {% if rsDcnDocumento['dcu_tdo_id'] == 1 or rsDcnDocumento['dcu_tdo_id'] == 11 %} disabled
                        {% endif %}>
                    <label class="mdl-textfield__label" for="RD_iptNumeroDocumento">Número</label>
                    <span class="mdl-textfield__error">Ingrese el número</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--3-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext" style="padding: 0;">
                    <input class="" name="RD_iptFechaEmision" id="RD_iptFechaEmision" type="text"
                        value="{{ rsDcnDocumento['dcu_fecha_emision'] }}"
                        {% if rsDcnDocumento['dcu_tdo_id'] == 1 or rsDcnDocumento['dcu_tdo_id'] == 11 %} disabled
                        {% endif %}>
                    <span class="mdl-textfield__error">Ingrese la fecha</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--3-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label" style="padding: 0;">
                    <input class="" name="RD_iptFechaVencimiento" id="RD_iptFechaVencimiento"
                        type="text" value="{{ rsDcnDocumento['dcu_fecha_vencimiento'] }}" {% if tipoUsuario == 6 %}
                        disabled {% endif %}>
                    <span class="mdl-textfield__error">Ingrese la fecha</span>
                </div>
            </div>
            {% endif %}

            {% if rsDcnDocumento['dcu_tdo_id'] == constant("ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO") %}
            <div class="mdl-cell mdl-cell--12-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <textarea class="mdl-textfield__input" type="text" rows="1" name="RD_iptReferencia"
                        id="RD_iptReferencia" disabled>{{ rsDcnDocumento['dcu_referencia'] }}</textarea>
                    <label class="mdl-textfield__label" for="RD_iptReferencia">Referencia</label>
                    <span class="mdl-textfield__error">Ingrese la referencia</span>
                </div>
            </div>
            {% endif %}

            <div class="mdl-cell mdl-cell--3-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <select class="mdl-textfield__input" name="RD_iptTipoMoneda" id="RD_iptTipoMoneda"
                        {% if rsDcnDocumento['dcu_tdo_id'] == 1 or rsDcnDocumento['dcu_tdo_id'] == 11 or rsDcnDocumento['dcu_fod_id'] != '' %}
                        disabled {% endif %}>
                        <option value="0">Seleccione...</option>
                        {% for moneda in rsFctTiposMoneda %}
                        <option value="{{ moneda['tim_id'] }}" {% if rsDcnDocumento['dcu_tim_id'] == moneda['tim_id'] %}
                            selected="selected" {% endif %}>{{ moneda['tim_descripcion'] }}</option>
                        {% endfor %}
                    </select>
                    <label class="mdl-textfield__label" for="RD_iptTipoMoneda">Moneda</label>
                    <span class="mdl-textfield__error">Seleccione una moneda</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--3-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptImporte" id="RD_iptImporte" type="text"
                        value="{{ rsDcnDocumento['dcu_importe'] }}"
                        {% if rsDcnDocumento['dcu_tdo_id'] == 1 or rsDcnDocumento['dcu_tdo_id'] == 11 %} disabled
                        {% endif %}>
                    <label class="mdl-textfield__label" for="RD_iptImporte">Importe</label>
                    <span class="mdl-textfield__error">Ingrese el importe</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--3-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <select class="mdl-textfield__input" name="RD_iptTipoPago" id="RD_iptTipoPago"
                        {% if tipoUsuario == 6 or rsDcnDocumento['dcu_fod_id'] != '' %} disabled {% endif %}>
                        <option value="0">Seleccione...</option>
                        {% for tipopago in rsDcnTipoPago %}
                        <option value="{{ tipopago['dtp_id'] }}"
                            {% if rsDcnDocumento['dcu_dtp_id'] == tipopago['dtp_id'] %} selected="selected" {% endif %}>
                            {{ tipopago['dtp_nombre'] }}</option>
                        {% endfor %}
                    </select>
                    <label class="mdl-textfield__label" for="RD_iptTipoPago">Tipo pago</label>
                    <span class="mdl-textfield__error">Seleccione tipo pago</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--3-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <select class="mdl-textfield__input" name="RD_iptFormaPago" id="RD_iptFormaPago"
                        {% if tipoUsuario == 6 or rsDcnDocumento['dcu_fod_id'] != '' %} disabled {% endif %}>
                        <option value="0">Seleccione...</option>
                        {% for formapago in rsDcnFormaPago %}
                        <option value="{{ formapago['dfp_id'] }}"
                            {% if rsDcnDocumento['dcu_dfp_id'] == formapago['dfp_id'] %} selected="selected"
                            {% endif %}>{{ formapago['dfp_nombre'] }}</option>
                        {% endfor %}
                    </select>
                    <label class="mdl-textfield__label" for="RD_iptFormaPago">Forma pago</label>
                    <span class="mdl-textfield__error">Seleccione forma pago</span>
                </div>
            </div>

            {% if rsDcnDocumento['dcu_tdo_id'] == constant("ID_TIPO_DOC_FACTURA_ELECTRONICA") or rsDcnDocumento['dcu_tdo_id'] == constant("ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO") %}
            <div class="mdl-cell mdl-cell--2-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input type="hidden" name="RD_iptCodigoEstadoDocumento" id="RD_iptCodigoEstadoDocumento"
                        value="{{ rsDcnDocumentoSunat['dcs_consulta_xml_code'] }}">
                    <input class="mdl-textfield__input" name="RD_iptEstadoDocumento" id="RD_iptEstadoDocumento"
                        type="text" value="{{ rsDcnDocumentoSunat['dcs_consulta_xml_description'] }}"
                        {% if rsDcnDocumentoSunat['dcs_consulta_xml_code'] == 1 %}
                        style="color: #2EA40C; font-weight: bold;" {% else %} style="color: red; font-weight: bold;"
                        {% endif %} readonly>
                    <label class="mdl-textfield__label" for="RD_iptEstadoDocumento">Estado Sunat</label>
                    <span class="mdl-textfield__error">Consulte Sunat</span>
                </div>
            </div>

            <div
                class="mdl-cell mdl-cell--1-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-typography--text-left mdl-cell--middle">
                <button type="submit" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored"
                    id="RD_iptConsultarSunat"
                    {% if rsDcnDocumento['dcu_tdo_id'] == 2 or rsDcnDocumento['dcu_tdo_id'] == 3 %} disabled
                    {% endif %}><i class="material-icons">search</i></button>
            </div>
            {% endif %}

            {% if rsDcnDocumento['dcu_tdo_id'] == constant("ID_TIPO_DOC_FACTURA_ELECTRONICA") %}
            <div class="mdl-cell mdl-cell--6-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptEstadoCdr" id="RD_iptEstadoCdr" type="text"
                        value="{{ rsDcnDocumentoSunat['dcs_contenido_cdr_description'] }}"
                        {% if rsDcnDocumentoSunat['dcs_contenido_cdr_code'] == 0 %}
                        style="color: #2EA40C; font-weight: bold;" {% else %} style="color: red; font-weight: bold;"
                        {% endif %} readonly>
                    <label class="mdl-textfield__label" for="RD_iptEstadoCdr">Estado Cdr</label>
                    <span class="mdl-textfield__error">Consulte Cdr</span>
                </div>
            </div>
            {% endif %}

            <div class="mdl-cell mdl-cell--3-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <select class="mdl-textfield__input" name="RD_iptPeriodoSemana" id="RD_iptPeriodoSemana"
                        {% if tipoUsuario == 6 or rsDcnDocumento['dcu_fod_id'] != '' %} disabled {% endif %}>
                        {% if rsDcnDocumento['dcu_fod_id'] == '' %}
                        <option value="0">Seleccione...</option>
                        {% for itemPeriodoSemana in rsPeriodoSemanaIsoRestantes %}
                        <option value="{{ itemPeriodoSemana['pdi_id'] }}"
                            {% if rsDcnDocumento['dcu_pdi_id'] == itemPeriodoSemana['pdi_id'] %} selected="selected"
                            {% endif %}
                            {% if rsDcnDocumento['dcu_semana_vencimiento_format'] == itemPeriodoSemana['pdi_numero'] %}
                            style="color: red;" title="Semana de programación según fecha de vencimiento" {% endif %}>
                            Semana
                            {{ itemPeriodoSemana['pdi_numero'] }} ({{ itemPeriodoSemana['pdi_fecha_inicio_format'] }} -
                            {{ itemPeriodoSemana['pdi_fecha_fin_format'] }})</option>
                        {% endfor %}
                        {% else %}
                        <option>Semana {{ rsPeriodoSemanaIso['pdi_numero'] }}
                            ({{ rsPeriodoSemanaIso['pdi_fecha_inicio_format'] }} -
                            {{ rsPeriodoSemanaIso['pdi_fecha_fin_format'] }})</option>
                        {% endif %}
                    </select>
                    <label class="mdl-textfield__label" for="RD_iptPeriodoSemana">Semana de programación</label>
                    <span class="mdl-textfield__error">Seleccione una semana</span>
                </div>
            </div>

            {% if rsDcnDocumento['dcu_tdo_id'] == constant("ID_TIPO_DOC_FACTURA_ELECTRONICA") or rsDcnDocumento['dcu_tdo_id'] == constant("ID_TIPO_DOC_FACTURA_MANUAL") %}
            <div class="mdl-cell mdl-cell--3-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <select class="mdl-textfield__input" name="RD_iptContiene" id="RD_iptContiene"
                        {% if tipoUsuario == 6 %} disabled {% endif %}>
                        <option value="0">Seleccione...</option>
                        <option value="1" {% if rsDcnDocumento['dcu_contiene'] == 1 %} selected {% endif %}>Ninguno
                        </option>
                        <option value="2" {% if rsDcnDocumento['dcu_contiene'] == 2 %} selected {% endif %}>Letra
                        </option>
                        <option value="3" {% if rsDcnDocumento['dcu_contiene'] == 3 %} selected {% endif %}>Factura
                            negociable
                        </option>
                    </select>
                    <label class="mdl-textfield__label" for="RD_iptContiene">Es</label>
                    <span class="mdl-textfield__error">Seleccione una opción</span>
                </div>
            </div>
            {% endif %}

            <div class="mdl-cell mdl-cell--6-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <textarea class="mdl-textfield__input" type="text" rows="1" name="RD_iptObservacion"
                        id="RD_iptObservacion">{{ rsDcnDocumento['dcu_observacion'] }}</textarea>
                    <label class="mdl-textfield__label" for="RD_iptObservacion">Observaciones</label>
                    <span class="mdl-textfield__error">Ingrese la observación</span>
                </div>
            </div>

        </div>
    </div>

    {% elseif rsDcnDocumento['dcu_cdo_id'] == constant("ID_CLASIFICACION_INTERNO") %}
    <div
        class="mdl-cell mdl-cell--8-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
        <div class="mdl-grid">

            <div class="mdl-cell mdl-cell--3-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <select class="mdl-textfield__input" name="RD_iptTipoMoneda" id="RD_iptTipoMoneda" disabled>
                        <option value="0">Seleccione...</option>
                        {% for moneda in rsFctTiposMoneda %}
                        <option value="{{ moneda['tim_id'] }}" {% if rsDcnDocumento['dcu_tim_id'] == moneda['tim_id'] %}
                            selected="selected" {% endif %}>{{ moneda['tim_descripcion'] }}</option>
                        {% endfor %}
                    </select>
                    <label class="mdl-textfield__label" for="RD_iptTipoMoneda">Moneda</label>
                    <span class="mdl-textfield__error">Seleccione una moneda</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--3-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptImporte" id="RD_iptImporte" type="text"
                        value="{{ rsDcnDocumento['dcu_importe'] }}" readonly>
                    <label class="mdl-textfield__label" for="RD_iptImporte">Importe</label>
                    <span class="mdl-textfield__error">Ingrese el importe</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--3-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <select class="mdl-textfield__input" name="RD_iptTipoPago" id="RD_iptTipoPago" disabled>
                        <option value="0">Seleccione...</option>
                        {% for tipopago in rsDcnTipoPago %}
                        <option value="{{ tipopago['dtp_id'] }}"
                            {% if rsDcnDocumento['dcu_dtp_id'] == tipopago['dtp_id'] %} selected="selected" {% endif %}>
                            {{ tipopago['dtp_nombre'] }}</option>
                        {% endfor %}
                    </select>
                    <label class="mdl-textfield__label" for="RD_iptTipoPago">Tipo pago</label>
                    <span class="mdl-textfield__error">Seleccione tipo pago</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--3-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <select class="mdl-textfield__input" name="RD_iptFormaPago" id="RD_iptFormaPago" disabled>
                        <option value="0">Seleccione...</option>
                        {% for formapago in rsDcnFormaPago %}
                        <option value="{{ formapago['dfp_id'] }}"
                            {% if rsDcnDocumento['dcu_dfp_id'] == formapago['dfp_id'] %} selected="selected"
                            {% endif %}>{{ formapago['dfp_nombre'] }}</option>
                        {% endfor %}
                    </select>
                    <label class="mdl-textfield__label" for="RD_iptFormaPago">Forma pago</label>
                    <span class="mdl-textfield__error">Seleccione forma pago</span>
                </div>
            </div>

            <div id="gridListadoDcumentoDetalle"></div>


        </div>
    </div>

    {% elseif rsDcnDocumento['dcu_cdo_id'] == constant("ID_CLASIFICACION_SERVICIOS_PUBLICOS") %}
    <div
        class="mdl-cell mdl-cell--8-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
        <div class="mdl-grid">

            <div class="mdl-cell mdl-cell--4-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptNumeroIdentidadRemitente"
                        id="RD_iptNumeroIdentidadRemitente" type="text" readonly
                        value="{{ rsDcnDocumento['dcu_rte_numero'] }}" {% if rsDcnDocumento['dcu_fod_id'] != '' %}
                        disabled {% endif %}>
                    <label class="mdl-textfield__label" for="RD_iptNumeroIdentidadRemitente">DNI/RUC Remitente</label>
                    <span class="mdl-textfield__error RD_iptNumeroIdentidadRemitente">Ingrese el documento de
                        identidad</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--8-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptNombreRemitente" id="RD_iptNombreRemitente"
                        type="text" readonly value="{{ rsDcnDocumento['dcu_rte_nombre'] }}"
                        {% if rsDcnDocumento['dcu_fod_id'] != '' %} disabled {% endif %}>
                    <label class="mdl-textfield__label" for="RD_iptNombreRemitente">Persona/Empresa</label>
                    <span class="mdl-textfield__error">Ingrese la razón social</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--8-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptDireccionRemitente" id="RD_iptDireccionRemitente"
                        type="text" readonly value="{{ rsDcnDocumento['dcu_rte_direccion'] }}"
                        {% if rsDcnDocumento['dcu_fod_id'] != '' %} disabled {% endif %}>
                    <label class="mdl-textfield__label" for="RD_iptDireccionRemitente">Dirección Persona/Empresa</label>
                    <span class="mdl-textfield__error">Ingrese la dirección</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--2-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptEstadoRemitente" id="RD_iptEstadoRemitente"
                        type="text" readonly value="{{ rsDcnDocumento['dcu_rte_estado'] }}"
                        {% if rsDcnDocumento['dcu_fod_id'] != '' %} disabled {% endif %}>
                    <label class="mdl-textfield__label" for="RD_iptEstadoRemitente">Estado</label>
                    <span class="mdl-textfield__error">Ingrese el estado</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--2-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptCondicionRemitente" id="RD_iptCondicionRemitente"
                        type="text" readonly value="{{ rsDcnDocumento['dcu_rte_condicion'] }}"
                        {% if rsDcnDocumento['dcu_fod_id'] != '' %} disabled {% endif %}>
                    <label class="mdl-textfield__label" for="RD_iptCondicionRemitente">Condición</label>
                    <span class="mdl-textfield__error">Ingrese la condición</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--3-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptNumeroSuministroDocumento"
                        id="RD_iptNumeroSuministroDocumento" type="text"
                        value="{{ rsDcnDocumento['dcu_numero_suministro'] }}">
                    <label class="mdl-textfield__label" for="RD_iptNumeroSuministroDocumento">Número Suministro</label>
                    <span class="mdl-textfield__error RD_iptNumeroSuministroDocumento">Ingrese el nro. suministro</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--3-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptNumeroReciboDocumento"
                        id="RD_iptNumeroReciboDocumento" type="text" value="{{ rsDcnDocumento['dcu_numero_recibo'] }}">
                    <label class="mdl-textfield__label" for="RD_iptNumeroReciboDocumento">Número recibo</label>
                    <span class="mdl-textfield__error RD_iptNumeroReciboDocumento">Ingrese el nro. recibo</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--3-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptFechaEmision" id="RD_iptFechaEmision" type="text"
                        value="{{ rsDcnDocumento['dcu_fecha_emision'] }}" {% if rsDcnDocumento['dcu_fod_id'] != '' %}
                        disabled {% endif %}>
                    <label class="mdl-textfield__label" for="RD_iptFechaEmision">Fecha emisión</label>
                    <span class="mdl-textfield__error">Ingrese la fecha</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--3-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <input class="mdl-textfield__input" name="RD_iptFechaVencimiento" id="RD_iptFechaVencimiento"
                        type="text" value="{{ rsDcnDocumento['dcu_fecha_vencimiento'] }}" {% if tipoUsuario == 6 %}
                        disabled {% endif %}>
                    <label class="mdl-textfield__label" for="RD_iptFechaVencimiento">Fecha Vencimiento</label>
                    <span class="mdl-textfield__error">Ingrese la fecha</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--3-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_ipPeriodoFacturacionDocumento"
                        id="RD_ipPeriodoFacturacionDocumento" type="text"
                        value="{{ rsDcnDocumento['dcu_periodo_facturacion'] }}">
                    <label class="mdl-textfield__label" for="RD_ipPeriodoFacturacionDocumento">Periodo
                        facturación</label>
                    <span class="mdl-textfield__error">Ingrese periodo de facturacion</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--9-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptReferencia" id="RD_iptReferencia" type="text"
                        value="{{ rsDcnDocumento['dcu_referencia'] }}">
                    <label class="mdl-textfield__label" for="RD_iptReferencia">Referencia</label>
                    <span class="mdl-textfield__error">Ingrese la referencia</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--3-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <select class="mdl-textfield__input" name="RD_iptTipoMoneda" id="RD_iptTipoMoneda"
                        {% if rsDcnDocumento['dcu_fod_id'] != '' %} disabled {% endif %}>
                        <option value="0">Seleccione...</option>
                        {% for moneda in rsFctTiposMoneda %}
                        <option value="{{ moneda['tim_id'] }}" {% if rsDcnDocumento['dcu_tim_id'] == moneda['tim_id'] %}
                            selected="selected" {% endif %}>{{ moneda['tim_descripcion'] }}</option>
                        {% endfor %}
                    </select>
                    <label class="mdl-textfield__label" for="RD_iptTipoMoneda">Moneda</label>
                    <span class="mdl-textfield__error">Seleccione una moneda</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--3-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptImporte" id="RD_iptImporte" type="text"
                        value="{{ rsDcnDocumento['dcu_importe'] }}" {% if rsDcnDocumento['dcu_fod_id'] != '' %} disabled
                        {% endif %}>
                    <label class="mdl-textfield__label" for="RD_iptImporte">Importe</label>
                    <span class="mdl-textfield__error">Ingrese el importe</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--3-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <select class="mdl-textfield__input" name="RD_iptTipoPago" id="RD_iptTipoPago"
                        {% if tipoUsuario == 6 or rsDcnDocumento['dcu_fod_id'] != '' %} disabled {% endif %}>
                        <option value="0">Seleccione...</option>
                        {% for tipopago in rsDcnTipoPago %}
                        <option value="{{ tipopago['dtp_id'] }}"
                            {% if rsDcnDocumento['dcu_dtp_id'] == tipopago['dtp_id'] %} selected="selected" {% endif %}>
                            {{ tipopago['dtp_nombre'] }}</option>
                        {% endfor %}
                    </select>
                    <label class="mdl-textfield__label" for="RD_iptTipoPago">Tipo pago</label>
                    <span class="mdl-textfield__error">Seleccione tipo pago</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--3-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <select class="mdl-textfield__input" name="RD_iptFormaPago" id="RD_iptFormaPago"
                        {% if tipoUsuario == 6 or rsDcnDocumento['dcu_fod_id'] != '' %} disabled {% endif %}>
                        <option value="0">Seleccione...</option>
                        {% for formapago in rsDcnFormaPago %}
                        <option value="{{ formapago['dfp_id'] }}"
                            {% if rsDcnDocumento['dcu_dfp_id'] == formapago['dfp_id'] %} selected="selected"
                            {% endif %}>{{ formapago['dfp_nombre'] }}</option>
                        {% endfor %}
                    </select>
                    <label class="mdl-textfield__label" for="RD_iptFormaPago">Forma pago</label>
                    <span class="mdl-textfield__error">Seleccione forma pago</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--3-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <select class="mdl-textfield__input" name="RD_iptPeriodoSemana" id="RD_iptPeriodoSemana"
                        {% if tipoUsuario == 6 or rsDcnDocumento['dcu_fod_id'] != '' %} disabled {% endif %}>
                        {% if rsDcnDocumento['dcu_fod_id'] == '' %}
                        <option value="0">Seleccione...</option>
                        {% for itemPeriodoSemana in rsPeriodoSemanaIsoRestantes %}
                        <option value="{{ itemPeriodoSemana['pdi_id'] }}"
                            {% if rsDcnDocumento['dcu_pdi_id'] == itemPeriodoSemana['pdi_id'] %} selected="selected"
                            {% endif %}
                            {% if rsDcnDocumento['dcu_semana_vencimiento_format'] == itemPeriodoSemana['pdi_numero'] %}
                            style="color: red;" title="Semana de programación según fecha de vencimiento" {% endif %}>
                            Semana
                            {{ itemPeriodoSemana['pdi_numero'] }} ({{ itemPeriodoSemana['pdi_fecha_inicio_format'] }} -
                            {{ itemPeriodoSemana['pdi_fecha_fin_format'] }})</option>
                        {% endfor %}
                        {% else %}
                        <option>Semana {{ rsPeriodoSemanaIso['pdi_numero'] }}
                            ({{ rsPeriodoSemanaIso['pdi_fecha_inicio_format'] }} -
                            {{ rsPeriodoSemanaIso['pdi_fecha_fin_format'] }})</option>
                        {% endif %}
                    </select>
                    <label class="mdl-textfield__label" for="RD_iptPeriodoSemana">Semana de programación</label>
                    <span class="mdl-textfield__error">Seleccione una semana</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--9-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <textarea class="mdl-textfield__input" type="text" rows="1" name="RD_iptObservacion"
                        id="RD_iptObservacion">{{ rsDcnDocumento['dcu_observacion'] }}</textarea>
                    <label class="mdl-textfield__label" for="RD_iptObservacion">Observaciones</label>
                    <span class="mdl-textfield__error">Ingrese la observación</span>
                </div>
            </div>

        </div>
    </div>

    {% elseif rsDcnDocumento['dcu_cdo_id'] == constant("ID_CLASIFICACION_OTROS") %}
    <div
        class="mdl-cell mdl-cell--8-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
        <div class="mdl-grid">

            {% if rsDcnDocumento['dcu_tdo_id'] == constant("ID_TIPO_DOC_FACTURA_NO_DOMICILIADA") or rsDcnDocumento['dcu_tdo_id'] == constant("ID_TIPO_DOC_OTRO_DOCUMENTO") %}
            <div class="mdl-cell mdl-cell--4-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input type="text" name="RD_iptNumeroIdentidadRemitente" id="RD_iptNumeroIdentidadRemitente"
                        value="{{rsDcnDocumento['dcu_rte_numero']}}" class="mdl-textfield__input">
                    <label class="mdl-textfield__label" for="RD_iptNumeroIdentidadRemitente">DNI/RUC Remitente</label>
                    <span class="mdl-textfield__error RD_iptNumeroIdentidadRemitente">Ingrese el documento de
                        identidad</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--8-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input type="text" name="RD_iptNombreRemitente" id="RD_iptNombreRemitente"
                        value="{{rsDcnDocumento['dcu_rte_nombre']}}" class="mdl-textfield__input">
                    <label class="mdl-textfield__label" for="RD_iptNombreRemitente">Persona/Empresa</label>
                    <span class="mdl-textfield__error">Ingrese la razón social</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--3-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input type="text" name="RD_iptNumeroDocumento" id="RD_iptNumeroDocumento"
                        value="{{rsDcnDocumento['dcu_numero']}}" class="mdl-textfield__input">
                    <label class="mdl-textfield__label" for="RD_iptNumeroDocumento">Número</label>
                    <span class="mdl-textfield__error">Ingrese el número</span>
                </div>
            </div>
            {% endif %}

            {% if rsDcnDocumento['dcu_tdo_id'] == constant("ID_TIPO_DOC_COMPROBANTE_PAGO_BANCARIO") %}
            <div class="mdl-cell mdl-cell--3-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptNumeroReciboDocumento"
                        id="RD_iptNumeroReciboDocumento" type="text" value="{{ rsDcnDocumento['dcu_numero_recibo'] }}">
                    <label class="mdl-textfield__label" for="RD_iptNumeroReciboDocumento">Número
                        recibo/solicitud</label>
                    <span class="mdl-textfield__error">Ingrese el nro. recibo</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--3-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptCodigoCdaDocumento" id="RD_iptCodigoCdaDocumento"
                        type="text" value="{{ rsDcnDocumento['dcu_codigo_cda'] }}">
                    <label class="mdl-textfield__label" for="RD_iptCodigoCdaDocumento">Código CDA</label>
                    <span class="mdl-textfield__error">Ingrese el codigo CDA</span>
                </div>
            </div>
            {% endif %}

            {% if rsDcnDocumento['dcu_tdo_id'] == constant("ID_TIPO_DOC_PLANILLA") or rsDcnDocumento['dcu_tdo_id'] == constant("ID_TIPO_DOC_TRIBUTO") %}
            <div class="mdl-cell mdl-cell--3-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <select class="mdl-textfield__input" name="RD_iptTipoMotivo" id="RD_iptTipoMotivo">
                        <option value="0">Seleccione...</option>
                        {% for tipomotivo in rsDcnTiposMotivo %}
                        <option value="{{ tipomotivo['dtm_id'] }}"
                            {% if rsDcnDocumento['dcu_dtm_id'] == tipomotivo['dtm_id'] %} selected="selected"
                            {% endif %}>{{ tipomotivo['dtm_descripcion'] }}</option>
                        {% endfor %}
                    </select>
                    <label class="mdl-textfield__label" for="RD_iptTipoMotivo">Tipo de motivo</label>
                    <span class="mdl-textfield__error">Seleccione una opción</span>
                </div>
            </div>
            {% endif %}

            <div class="mdl-cell mdl-cell--3-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_iptFechaEmision" id="RD_iptFechaEmision" type="text"
                        value="{{ rsDcnDocumento['dcu_fecha_emision'] }}">
                    <label class="mdl-textfield__label" for="RD_iptFechaEmision">Fecha emisión</label>
                    <span class="mdl-textfield__error">Ingrese la fecha</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--3-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <input class="mdl-textfield__input" name="RD_iptFechaVencimiento" id="RD_iptFechaVencimiento"
                        type="text" value="{{ rsDcnDocumento['dcu_fecha_vencimiento'] }}">
                    <label class="mdl-textfield__label" for="RD_iptFechaVencimiento">Fecha Vencimiento</label>
                    <span class="mdl-textfield__error">Ingrese la fecha</span>
                </div>
            </div>

            {% if rsDcnDocumento['dcu_tdo_id'] == constant("ID_TIPO_DOC_COMPROBANTE_PAGO_BANCARIO") %}
            <div class="mdl-cell mdl-cell--3-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="RD_ipNumeroSuceDocumento" id="RD_ipNumeroSuceDocumento"
                        type="text" value="{{ rsDcnDocumento['dcu_numero_suce'] }}">
                    <label class="mdl-textfield__label" for="RD_ipNumeroSuceDocumento">Número Suce</label>
                    <span class="mdl-textfield__error">Ingrese el nro. suce</span>
                </div>
            </div>
            {% endif %}

            {% if rsDcnDocumento['dcu_tdo_id'] == constant("ID_TIPO_DOC_COMPROBANTE_PAGO_BANCARIO") %}
            <div class="mdl-cell mdl-cell--9-col">
                {% else %}
                <div class="mdl-cell mdl-cell--3-col">
                    {% endif %}
                    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                        <textarea class="mdl-textfield__input" rows="1" name="RD_iptReferencia" id="RD_iptReferencia"
                            type="text">{{ rsDcnDocumento['dcu_referencia'] }}</textarea>
                        <label class="mdl-textfield__label" for="RD_iptReferencia">Referencia</label>
                        <span class="mdl-textfield__error">Ingrese la referencia</span>
                    </div>
                </div>

                <div class="mdl-cell mdl-cell--3-col">
                    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                        <select class="mdl-textfield__input" name="RD_iptTipoMoneda" id="RD_iptTipoMoneda"
                            {% if rsDcnDocumento['dcu_fod_id'] != '' %} disabled {% endif %}>
                            <option value="0">Seleccione...</option>
                            {% for moneda in rsFctTiposMoneda %}
                            <option value="{{ moneda['tim_id'] }}"
                                {% if rsDcnDocumento['dcu_tim_id'] == moneda['tim_id'] %} selected="selected"
                                {% endif %}>{{ moneda['tim_descripcion'] }}</option>
                            {% endfor %}
                        </select>
                        <label class="mdl-textfield__label" for="RD_iptTipoMoneda">Moneda</label>
                        <span class="mdl-textfield__error">Seleccione una moneda</span>
                    </div>
                </div>

                <div class="mdl-cell mdl-cell--3-col">
                    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                        <input class="mdl-textfield__input" name="RD_iptImporte" id="RD_iptImporte" type="text"
                            value="{{ rsDcnDocumento['dcu_importe'] }}">
                        <label class="mdl-textfield__label" for="RD_iptImporte">Importe</label>
                        <span class="mdl-textfield__error">Ingrese el importe</span>
                    </div>
                </div>

                {% if rsDcnDocumento['dcu_tdo_id'] == constant("ID_TIPO_DOC_FACTURA_NO_DOMICILIADA") or rsDcnDocumento['dcu_tdo_id'] == constant("ID_TIPO_DOC_OTRO_DOCUMENTO") %}
                <div class="mdl-cell mdl-cell--3-col">
                    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                        <input class="mdl-textfield__input" name="RD_iptPorcentajeIgv" id="RD_iptPorcentajeIgv"
                            type="text" value="{{ rsDcnDocumento['dcu_porcentaje_igv'] }}"
                            {% if rsDcnDocumento['dcu_fod_id'] != '' %} disabled {% endif %}>
                        <label class="mdl-textfield__label" for="RD_iptPorcentajeIgv">% IGV</label>
                        <span class="mdl-textfield__error">Ingrese el % IGV</span>
                    </div>
                </div>

                <div class="mdl-cell mdl-cell--3-col">
                    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                        <input class="mdl-textfield__input" name="RD_InfoMontoPorcentajeIgv"
                            id="RD_InfoMontoPorcentajeIgv" type="text"
                            value="{{ rsDcnDocumento['dcu_monto_porcentaje_igv'] }}"
                            {% if rsDcnDocumento['dcu_fod_id'] != '' %} disabled {% endif %}>
                        <label class="mdl-textfield__label" for="RD_InfoMontoPorcentajeIgv">Monto % IGV</label>
                        <span class="mdl-textfield__error">Ingrese el monto % IGV</span>
                    </div>
                </div>
                {% endif %}

                <div class="mdl-cell mdl-cell--3-col">
                    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                        <select class="mdl-textfield__input" name="RD_iptTipoPago" id="RD_iptTipoPago"
                            {% if rsDcnDocumento['dcu_fod_id'] != '' or rsDcnDocumento['dcu_tdo_id'] == constant("ID_TIPO_DOC_COMPROBANTE_PAGO_BANCARIO") %}
                            disabled {% endif %}>
                            <option value="0">Seleccione...</option>
                            {% for tipopago in rsDcnTipoPago %}
                            <option value="{{ tipopago['dtp_id'] }}"
                                {% if rsDcnDocumento['dcu_dtp_id'] == tipopago['dtp_id'] %} selected="selected"
                                {% endif %}>{{ tipopago['dtp_nombre'] }}</option>
                            {% endfor %}
                        </select>
                        <label class="mdl-textfield__label" for="RD_iptTipoPago">Tipo pago</label>
                        <span class="mdl-textfield__error">Seleccione tipo pago</span>
                    </div>
                </div>

                <div class="mdl-cell mdl-cell--3-col">
                    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                        <select class="mdl-textfield__input" name="RD_iptFormaPago" id="RD_iptFormaPago"
                            {% if rsDcnDocumento['dcu_fod_id'] != '' or rsDcnDocumento['dcu_tdo_id'] == constant("ID_TIPO_DOC_COMPROBANTE_PAGO_BANCARIO") %}
                            disabled {% endif %}>
                            <option value="0">Seleccione...</option>
                            {% for formapago in rsDcnFormaPago %}
                            <option value="{{ formapago['dfp_id'] }}"
                                {% if rsDcnDocumento['dcu_dfp_id'] == formapago['dfp_id'] %} selected="selected"
                                {% endif %}>{{ formapago['dfp_nombre'] }}</option>
                            {% endfor %}
                        </select>
                        <label class="mdl-textfield__label" for="RD_iptFormaPago">Forma pago</label>
                        <span class="mdl-textfield__error">Seleccione forma pago</span>
                    </div>
                </div>

                <div class="mdl-cell mdl-cell--3-col">
                    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                        <select class="mdl-textfield__input" name="RD_iptPeriodoSemana" id="RD_iptPeriodoSemana"
                            {% if rsDcnDocumento['dcu_fod_id'] != '' %} disabled {% endif %}>
                            {% if rsDcnDocumento['dcu_fod_id'] == '' %}
                            <option value="0">Seleccione...</option>
                            {% for itemPeriodoSemana in rsPeriodoSemanaIsoRestantes %}
                            <option value="{{ itemPeriodoSemana['pdi_id'] }}"
                                {% if rsDcnDocumento['dcu_pdi_id'] == itemPeriodoSemana['pdi_id'] %} selected="selected"
                                {% endif %}
                                {% if rsDcnDocumento['dcu_semana_vencimiento_format'] == itemPeriodoSemana['pdi_numero'] %}
                                style="color: red;" title="Semana de programación según fecha de vencimiento"
                                {% endif %}>Semana
                                {{ itemPeriodoSemana['pdi_numero'] }}
                                ({{ itemPeriodoSemana['pdi_fecha_inicio_format'] }} -
                                {{ itemPeriodoSemana['pdi_fecha_fin_format'] }})</option>
                            {% endfor %}
                            {% else %}
                            <option>Semana {{ rsPeriodoSemanaIso['pdi_numero'] }}
                                ({{ rsPeriodoSemanaIso['pdi_fecha_inicio_format'] }}
                                - {{ rsPeriodoSemanaIso['pdi_fecha_fin_format'] }})</option>
                            {% endif %}
                        </select>
                        <label class="mdl-textfield__label" for="RD_iptPeriodoSemana">Semana de programación</label>
                        <span class="mdl-textfield__error">Seleccione una semana</span>
                    </div>
                </div>

                {% if rsDcnDocumento['dcu_tdo_id'] == constant("ID_TIPO_DOC_FACTURA_NO_DOMICILIADA") or rsDcnDocumento['dcu_tdo_id'] == constant("ID_TIPO_DOC_OTRO_DOCUMENTO") %}
                <div class="mdl-cell mdl-cell--12-col">
                    {% elseif rsDcnDocumento['dcu_tdo_id'] == constant("ID_TIPO_DOC_PLANILLA") or rsDcnDocumento['dcu_tdo_id'] == constant("ID_TIPO_DOC_TRIBUTO") or
    			rsDcnDocumento['dcu_tdo_id'] == constant("ID_TIPO_DOC_COMPROBANTE_PAGO_BANCARIO") %}
                    <div class="mdl-cell mdl-cell--9-col">
                        {% endif %}
                        <div
                            class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                            <textarea class="mdl-textfield__input" type="text" rows="1" name="RD_iptObservacion"
                                id="RD_iptObservacion">{{ rsDcnDocumento['dcu_observacion'] }}</textarea>
                            <label class="mdl-textfield__label" for="RD_iptObservacion">Observaciones</label>
                            <span class="mdl-textfield__error">Ingrese la observación</span>
                        </div>
                    </div>

                </div>
            </div>

            {% elseif rsDcnDocumento['dcu_cdo_id'] == 5 %} {# DOCUMENTO NOTAS #}
            <div
                class="mdl-cell mdl-cell--8-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
                <div class="mdl-grid">

                    <div
                        class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-cell--middle">
                        {% if rsDcnDocumentoSunat['dcs_nombre_archivo_xml'] != '' %}
                        <p>Archivo XML: {{ rsDcnDocumentoSunat['dcs_nombre_archivo_xml'] }}</p>
                        {% else %}
                        <p>No hay archivo XML cargado</p>
                        {% endif %}
                    </div>

                    <div class="mdl-cell mdl-cell--4-col">
                        <div
                            class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                            <input class="mdl-textfield__input" name="RD_iptNumeroIdentidadRemitente"
                                id="RD_iptNumeroIdentidadRemitente" type="text" readonly
                                value="{{ rsDcnDocumento['dcu_rte_numero'] }}"
                                {% if rsDcnDocumento['dcu_tdo_id'] == 15 or rsDcnDocumento['dcu_tdo_id'] == 17 %}
                                disabled {% endif %}>
                            <label class="mdl-textfield__label" for="RD_iptNumeroIdentidadRemitente">DNI/RUC
                                Remitente</label>
                            <span class="mdl-textfield__error RD_iptNumeroIdentidadRemitente">Ingrese el documento de
                                identidad</span>
                        </div>
                    </div>

                    <div class="mdl-cell mdl-cell--8-col">
                        <div
                            class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                            <input class="mdl-textfield__input" name="RD_iptNombreRemitente" id="RD_iptNombreRemitente"
                                type="text" readonly value="{{ rsDcnDocumento['dcu_rte_nombre'] }}"
                                {% if rsDcnDocumento['dcu_tdo_id'] == 15 or rsDcnDocumento['dcu_tdo_id'] == 17 %}
                                disabled {% endif %}>
                            <label class="mdl-textfield__label" for="RD_iptNombreRemitente">Persona/Empresa</label>
                            <span class="mdl-textfield__error">Ingrese la razón social</span>
                        </div>
                    </div>

                    <div class="mdl-cell mdl-cell--8-col">
                        <div
                            class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                            <input class="mdl-textfield__input" name="RD_iptDireccionRemitente"
                                id="RD_iptDireccionRemitente" type="text" readonly
                                value="{{ rsDcnDocumento['dcu_rte_direccion'] }}"
                                {% if rsDcnDocumento['dcu_tdo_id'] == 15 or rsDcnDocumento['dcu_tdo_id'] == 17 %}
                                disabled {% endif %}>
                            <label class="mdl-textfield__label" for="RD_iptDireccionRemitente">Dirección
                                Persona/Empresa</label>
                            <span class="mdl-textfield__error">Ingrese la dirección</span>
                        </div>
                    </div>

                    <div class="mdl-cell mdl-cell--2-col">
                        <div
                            class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                            <input class="mdl-textfield__input" name="RD_iptEstadoRemitente" id="RD_iptEstadoRemitente"
                                type="text" readonly value="{{ rsDcnDocumento['dcu_rte_estado'] }}"
                                {% if rsDcnDocumento['dcu_tdo_id'] == 15 or rsDcnDocumento['dcu_tdo_id'] == 17 %}
                                disabled {% endif %}>
                            <label class="mdl-textfield__label" for="RD_iptEstadoRemitente">Estado</label>
                            <span class="mdl-textfield__error">Ingrese el estado</span>
                        </div>
                    </div>

                    <div class="mdl-cell mdl-cell--2-col">
                        <div
                            class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                            <input class="mdl-textfield__input" name="RD_iptCondicionRemitente"
                                id="RD_iptCondicionRemitente" type="text" readonly
                                value="{{ rsDcnDocumento['dcu_rte_condicion'] }}"
                                {% if rsDcnDocumento['dcu_tdo_id'] == 15 or rsDcnDocumento['dcu_tdo_id'] == 17 %}
                                disabled {% endif %}>
                            <label class="mdl-textfield__label" for="RD_iptCondicionRemitente">Condición</label>
                            <span class="mdl-textfield__error">Ingrese la condición</span>
                        </div>
                    </div>

                    <div class="mdl-cell mdl-cell--3-col">
                        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                            <select class="mdl-textfield__input" name="RD_iptTipoNotaCredito" id="RD_iptTipoNotaCredito"
                                {% if rsDcnDocumento['dcu_tdo_id'] == 15 or rsDcnDocumento['dcu_tdo_id'] == 17 %}
                                disabled {% endif %}>
                                <option value="0">Seleccione...</option>
                                {% for tiponotacredito in rsFctTiposNotaCredito %}
                                <option value="{{ tiponotacredito['tnc_id'] }}"
                                    {% if rsDcnDocumento['dcu_tnc_id'] == tiponotacredito['tnc_id'] %}
                                    selected="selected" {% endif %}>
                                    {{ tiponotacredito['tnc_descripcion'] }}</option>
                                {% endfor %}
                            </select>
                            <label class="mdl-textfield__label" for="RD_iptTipoNotaCredito">Tipo nota de crédito</label>
                            <span class="mdl-textfield__error">Seleccione una opción</span>
                        </div>
                    </div>

                    <div class="mdl-cell mdl-cell--3-col">
                        <div
                            class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                            <input class="mdl-textfield__input" name="RD_iptSerieDocumento" id="RD_iptSerieDocumento"
                                type="text" value="{{ rsDcnDocumento['dcu_serie'] }}"
                                {% if rsDcnDocumento['dcu_tdo_id'] == 15 or rsDcnDocumento['dcu_tdo_id'] == 17 %}
                                disabled {% endif %}>
                            <label class="mdl-textfield__label" for="RD_iptSerieDocumento">Serie</label>
                            <span class="mdl-textfield__error">Ingrese la serie</span>
                        </div>
                    </div>

                    <div class="mdl-cell mdl-cell--3-col">
                        <div
                            class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                            <input class="mdl-textfield__input" name="RD_iptNumeroDocumento" id="RD_iptNumeroDocumento"
                                type="text" value="{{ rsDcnDocumento['dcu_numero'] }}"
                                {% if rsDcnDocumento['dcu_tdo_id'] == 15 or rsDcnDocumento['dcu_tdo_id'] == 17 %}
                                disabled {% endif %}>
                            <label class="mdl-textfield__label" for="RD_iptNumeroDocumento">Número</label>
                            <span class="mdl-textfield__error">Ingrese el número</span>
                        </div>
                    </div>

                    <div class="mdl-cell mdl-cell--3-col">
                        <div
                            class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                            <input class="mdl-textfield__input" name="RD_iptFechaEmision" id="RD_iptFechaEmision"
                                type="text" value="{{ rsDcnDocumento['dcu_fecha_emision'] }}"
                                {% if rsDcnDocumento['dcu_tdo_id'] == 15 or rsDcnDocumento['dcu_tdo_id'] == 17 %}
                                disabled {% endif %}>
                            <label class="mdl-textfield__label" for="RD_iptFechaEmision">Fecha emisión</label>
                            <span class="mdl-textfield__error">Ingrese la fecha</span>
                        </div>
                    </div>

                    <div class="mdl-cell mdl-cell--3-col">
                        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                            <select class="mdl-textfield__input" name="RD_iptTipoMoneda" id="RD_iptTipoMoneda"
                                {% if rsDcnDocumento['dcu_tdo_id'] == 15 or rsDcnDocumento['dcu_tdo_id'] == 17 %}
                                disabled {% endif %}>
                                <option value="0">Seleccione...</option>
                                {% for moneda in rsFctTiposMoneda %}
                                <option value="{{ moneda['tim_id'] }}"
                                    {% if rsDcnDocumento['dcu_tim_id'] == moneda['tim_id'] %} selected="selected"
                                    {% endif %}>{{ moneda['tim_descripcion'] }}</option>
                                {% endfor %}
                            </select>
                            <label class="mdl-textfield__label" for="RD_iptTipoMoneda">Moneda</label>
                            <span class="mdl-textfield__error">Seleccione una moneda</span>
                        </div>
                    </div>

                    <div class="mdl-cell mdl-cell--3-col">
                        <div
                            class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                            <input class="mdl-textfield__input" name="RD_iptImporte" id="RD_iptImporte" type="text"
                                value="{{ rsDcnDocumento['dcu_importe'] }}"
                                {% if rsDcnDocumento['dcu_tdo_id'] == 15 or rsDcnDocumento['dcu_tdo_id'] == 17 %}
                                disabled {% endif %}>
                            <label class="mdl-textfield__label" for="RD_iptImporte">Importe</label>
                            <span class="mdl-textfield__error">Ingrese el importe</span>
                        </div>
                    </div>

                    {# SI ES NOTA DE CRÉDITO ELECTRÓNICA O NOTA DE DÉBITO ELECTRÓNICA #}
                    {% if rsDcnDocumento['dcu_tdo_id'] == 15 or rsDcnDocumento['dcu_tdo_id'] == 17 %}
                    <div class="mdl-cell mdl-cell--2-col">
                        <div
                            class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                            <input type="hidden" name="RD_iptCodigoEstadoDocumento" id="RD_iptCodigoEstadoDocumento"
                                value="{{ rsDcnDocumentoSunat['dcs_consulta_xml_code'] }}">
                            <input class="mdl-textfield__input" name="RD_iptEstadoDocumento" id="RD_iptEstadoDocumento"
                                type="text" value="{{ rsDcnDocumentoSunat['dcs_consulta_xml_description'] }}"
                                {% if rsDcnDocumentoSunat['dcs_consulta_xml_code'] == 1 %}
                                style="color: #2EA40C; font-weight: bold;" {% else %}
                                style="color: red; font-weight: bold;" {% endif %} readonly>
                            <label class="mdl-textfield__label" for="RD_iptEstadoDocumento">Estado Sunat</label>
                            <span class="mdl-textfield__error">Consulte Sunat</span>
                        </div>
                    </div>

                    <div
                        class="mdl-cell mdl-cell--1-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-typography--text-left mdl-cell--middle">
                        <button type="submit" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored"
                            id="RD_iptConsultarSunat" disabled><i class="material-icons">search</i></button>
                    </div>

                    <div
                        class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-typography--text-right mdl-cell--middle">
                        <input type="hidden" name="RD_iptNombreDocumento" id="RD_iptNombreDocumento"
                            value="{{ rsDcnDocumentoSunat['dcs_nombre_archivo_xml'] }}" />
                        <button id="RD_btnVistaPrevia" type="button"
                            class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"
                            {% if rsDcnDocumentoSunat['dcs_nombre_archivo_xml'] == '' %} disabled {% endif %}><i
                                class="material-icons">remove_red_eye</i> Previo</button>
                    </div>
                    {% endif %}

                    <div class="mdl-cell mdl-cell--12-col">
                        <div
                            class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                            <textarea class="mdl-textfield__input" type="text" rows="1" name="RD_iptObservacion"
                                id="RD_iptObservacion">{{ rsDcnDocumento['dcu_observacion'] }}</textarea>
                            <label class="mdl-textfield__label" for="RD_iptObservacion">Observaciones</label>
                            <span class="mdl-textfield__error">Ingrese la observación</span>
                        </div>
                    </div>

                </div>
            </div>
            {% endif %}

            <div
                class="mdl-cell mdl-cell--4-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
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
                            <input class="mdl-textfield__input" name="RD_iptCodigoArchivo" id="RD_iptCodigoArchivo"
                                type="text">
                            <label class="mdl-textfield__label" for="RD_iptCodigoArchivo">Código / Número</label>
                            <span class="mdl-textfield__error">Ingrese la información</span>
                        </div>
                    </div>

                    <div class="mdl-cell mdl-cell--12-col">
                        <div
                            class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                            <textarea class="mdl-textfield__input" type="text" rows="1" name="RD_iptComentarioArchivo"
                                id="RD_iptComentarioArchivo"></textarea>
                            <label class="mdl-textfield__label" for="RD_iptComentarioArchivo">Comentario</label>
                            <span class="mdl-textfield__error">Ingrese un comentario</span>
                        </div>
                    </div>

                    <div class="mdl-cell mdl-cell--8-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                        <input name="RD_iptArchivo" id="RD_iptArchivo" type="file" />
                        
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
                            {{listadoArchivosGuardados}}
                        </table>
                    </div>

                </div>
            </div>

            <div class="mdl-cell mdl-cell--6-col">
                <button id="RD_btnVolver" type="button"
                    class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--raised">
                    <i class="material-icons">undo</i> Volver
                </button>
            </div>

            <div class="mdl-cell mdl-cell--6-col mdl-typography--text-right">
                <button type="submit"
                    class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent">
                    <i class="material-icons">save</i> Guardar documento
                </button>
            </div>
        </div>
    </div>
</form>

<script type="text/javascript" charset="utf-8">
    kendo.culture("es-PE");

    var dataSourceListadoDocumentoDetalle = new kendo.data.DataSource({
        transport: {
            read: {
                url: "/documentos/wsg/procesos-modificar-documento/lista-documento-detalle/",
                dataType: "jsonp",
                type: 'post',
                data: {idDocumento: {{ rsDcnDocumento['dcu_id']}} }
            }
        },
        pageSize: 40,
        schema: {
            data: 'data',
            total: 'count',
            model: {
                id: "iddocumento",
                fields: {
                    motivo: {type: "string", editable: false},
                    monto: {type: "enums", editable: false}
                }
            }
        }
    });

    var grid = $("#gridListadoDcumentoDetalle").kendoGrid({
        dataSource: dataSourceListadoDocumentoDetalle,
        height: 450,
        sortable: true,
        pageable: {
            refresh: true,
            buttonCount: 5
        },
        columns: [
            { field: "&nbsp;", width: "50px", template: "#= tool #", sortable: false },
            {
                title: "Fecha del gasto",
                headerAttributes: { style: "text-align: center; color: black; font-weight: bold;" },
                columns: [
                    { field: "fecha_gasto_dia", title: 'Día', width: '60px', filterable: false },
                    { field: "fecha_gasto_mes", title: 'Mes', width: '60px', filterable: false },
                    { field: "fecha_gasto_año", title: 'Año', width: '60px', filterable: false }
                ]
            },
            {
                title: "Desplazamiento",
                headerAttributes: { style: "text-align: center; color: black; font-weight: bold;" },
                columns: [
                    { field: "motivo_desplazamiento", title: 'Motivo', width: '250px' },
                    { field: "destino_desplazamiento", title: 'Destino', width: '250px' }
                ]
            },
            {
                title: "Monto gastado por:",
                headerAttributes: { style: "text-align: center; color: black; font-weight: bold;" },
                columns: [
                    { field: "importe_gastado_viaje", title: 'Viaje', width: '80px' },
                    { field: "importe_gastado_dia", title: 'Día', width: '80px' }
                ]
            }
        ],
        dataBound: function() {
            UpdateMDL();

            $('.MD_linkQuitarItem').click(function(e) {
                e.preventDefault();

                _idItem = $(this).data('iditem');
                _dataPost = {idItem: _idItem};

                MainDialog({
                    tipo: 'confirm',
                    titulo: 'Advertencia!',
                    contenido: '¿Desea eliminar el item?.',
                    idDialog: '#BP_DialogConfirm',
                    botones: {
                        aceptar: {
                            idAceptar: '#BP_btnDialogConfirmar',
                            visible: true,
                            click: function() {
                                $.ajax({
                                        method: 'POST',
                                        url: '/documentos/wsg/procesos-modificar-documento/eliminar-item-documento',
                                        data: _dataPost
                                    })
                                    .done(function(jsn) {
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
                        datos: {idItem: _idItem},
                        frmAjx: {
                            idFrm: '#MD_frmModificarDocumentoEditarItem',
                            success: function(data) {
                                if (data.status == 1) {
                                    if (data.error.MD_iptMovilidadDestinoEdit !==
                                        undefined && data.error
                                        .MD_iptMovilidadDestinoEdit != '') {
                                        SetErrMDL('#MD_iptMovilidadDestinoEdit', false);
                                    }
                                    if (data.error.MD_iptMovilidadMotivoEdit !==
                                        undefined && data.error
                                        .MD_iptMovilidadMotivoEdit != '') {
                                        SetErrMDL('#MD_iptMovilidadMotivoEdit', false);
                                    }
                                    if (data.error.MD_iptMovilidadImporteEdit !==
                                        undefined && data.error
                                        .MD_iptMovilidadImporteEdit != '') {
                                        SetErrMDL('#MD_iptMovilidadImporteEdit', false);
                                    }
                                    if (data.error.MD_iptValidarEntero !== undefined &&
                                        data.error.MD_iptValidarEntero !=
                                        '') {
                                        alert(
                                            'Debe ingresar un valor entero o decimal.'
                                        );
                                    }
                                }

                                if (data.status == 2) {
                                    dataSourceListadoDocumentoDetalle.read();
                                    SetValMDL('#RD_iptImporte', data
                                        .total_importe_gastado);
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

        }
    }).data("kendoGrid");

    var startPage = function() {
    	
    	// -------------- Datos Session - Modulo ---------------------- //
		$("#Session_Permiso").text('{{ SessionPermiso }}');
		$("#Session_SubModulo").text('{{ SessionSubModulo }}');
		$("#Session_Modulo").text('{{ SessionModulo }}');

    var _idDocumento = {{ rsDcnDocumento['dcu_id'] }};

    $('#RD_iptClaseDocumento').change(function() {
        var _idClaseDocumento = $(this).val();
        $('#RD_iptTipoDocumento').load('/documentos/wsg/procesos-modificar-documento/lista-tipo-documentos', {idClaseDocumento: _idClaseDocumento}, function(response, status, xhr){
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

    $('#RD_iptFechaVencimiento').kendoDatePicker({
        culture: "es-PE",
        format: "dd/MM/yyyy",
        timeFormat: "HH:mm",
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

    //busqueda ruc;
    $('#RD_btnBuscarRuc').click(function(e) {
        e.preventDefault();

        var _ruc = $('#RD_iptNumeroIdentidadRemitente').val();

        $.ajax({
                method: 'POST',
                //url: '/documentos/ws/verificar-empresa',
                url: '/documentos/wsg/procesos-registro-documento/verificar-empresa',
                data: {ruc: _ruc}
            })
            .done(function(jsn) {
                if (jsn.status == 1) {
                    if (jsn.error != '') {
                        $('.RD_iptNumeroIdentidadRemitente').html(jsn.error);
                        SetErrMDL('#RD_iptNumeroIdentidadRemitente', false);
                    }
                } else if (jsn.status == 2) {
                    if (jsn.data != '') {
                        SetValMDL('#RD_iptNombreRemitente', jsn.data.razon_social);
                        SetValMDL('#RD_iptDireccionRemitente', jsn.data.direccion);
                        SetValMDL('#RD_iptEstadoRemitente', jsn.data.estado);
                        SetValMDL('#RD_iptCondicionRemitente', jsn.data.condicion);
                    }
                }
            });
    });

    // Búsqueda sunat;
    $('#RD_iptConsultarSunat').click(function(e) {
        e.preventDefault();
        consultarDocumentoSunat();
    });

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
            })
            .done(function(response) {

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
        })
        .done(function(jsn) {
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

                    $('#cntArchivosCargados').load('/documentos/wsg/procesos-modificar-documento/cargar-lista-archivos', {idDocumento: _idDocumento}, function(response, status, xhr){
                    if (status == 'success') {
                        UpdateMDL();
                    }
                });

            ClsErrMDL('#RD_iptTipoArchivo'); RtrMDL('#RD_iptTipoArchivo'); ClsErrMDL(
                '#RD_iptCodigoArchivo'); SetValMDL(
                '#RD_iptCodigoArchivo', ''); ClsErrMDL('#RD_iptComentarioArchivo'); SetValMDL(
                '#RD_iptComentarioArchivo',
                '');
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
        select: function(e) {
            $.each(e.files, function(index, value) {

                if (value.extension != '.pdf' && value.extension != '.PDF' && value.extension !=
                    '.png' && value
                    .extension != '.PNG' &&
                    value.extension != '.jpg' && value.extension != '.JPG' && value.extension !=
                    '.txt' && value
                    .extension != '.TXT') {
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
                            })
                            .done(function(jsn) {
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

    $('#RD_frmDocumento').ajaxForm({
        dataType: 'json',
        success: function(data) {
            if (data.status == 1) {
                if (data.error.RD_iptEmpresa !== undefined && data.error.RD_iptEmpresa != '') {
                    SetErrMDL('#RD_iptEmpresa', false);
                }
                if (data.error.RD_iptEmpresaArea !== undefined && data.error.RD_iptEmpresaArea != '') {
                    SetErrMDL('#RD_iptEmpresaArea', false);
                }
                if (data.error.RD_iptLocalidad !== undefined && data.error.RD_iptLocalidad != '') {
                    SetErrMDL('#RD_iptLocalidad', false);
                }
                if (data.error.RD_iptClaseDocumento !== undefined && data.error.RD_iptClaseDocumento !=
                    '') {
                    SetErrMDL('#RD_iptClaseDocumento', false);
                }
                if (data.error.RD_iptTipoDocumento !== undefined && data.error.RD_iptTipoDocumento != '') {
                    SetErrMDL('#RD_iptTipoDocumento', false);
                }
                if (data.error.RD_iptFechaRecepcion !== undefined && data.error.RD_iptFechaRecepcion !=
                    '') {
                    SetErrMDL('#RD_iptFechaRecepcion', true, true);
                }
                if (data.error.RD_iptNumeroIdentidadRemitente !== undefined && data.error
                    .RD_iptNumeroIdentidadRemitente != '') {
                    SetErrMDL('#RD_iptNumeroIdentidadRemitente', false);
                }
                if (data.error.RD_ipSerieDocumento !== undefined && data.error.RD_ipSerieDocumento != '') {
                    SetErrMDL('#RD_ipSerieDocumento', false);
                }
                if (data.error.RD_iptNumeroDocumento !== undefined && data.error.RD_iptNumeroDocumento !=
                    '') {
                    SetErrMDL('#RD_iptNumeroDocumento', false);
                }
                if (data.error.RD_iptNumeroSuministroDocumento !== undefined && data.error
                    .RD_iptNumeroSuministroDocumento != '') {
                    SetErrMDL('#RD_iptNumeroSuministroDocumento', false);
                }
                if (data.error.RD_iptNumeroReciboDocumento !== undefined && data.error
                    .RD_iptNumeroReciboDocumento !=
                    '') {
                    SetErrMDL('#RD_iptNumeroReciboDocumento', false);
                }
                if (data.error.RD_iptFechaEmision !== undefined && data.error.RD_iptFechaEmision != '') {
                    SetErrMDL('#RD_iptFechaEmision', true, true);
                }
                if (data.error.RD_iptFechaVencimiento !== undefined && data.error.RD_iptFechaVencimiento !=
                    '') {
                    SetErrMDL('#RD_iptFechaVencimiento', true, true);
                }
                if (data.error.RD_ipPeriodoFacturacionDocumento !== undefined && data.error
                    .RD_ipPeriodoFacturacionDocumento != '') {
                    SetErrMDL('#RD_ipPeriodoFacturacionDocumento', false);
                }
                if (data.error.RD_iptReferencia !== undefined && data.error.RD_iptReferencia != '') {
                    SetErrMDL('#RD_iptReferencia', false);
                }
                if (data.error.RD_iptTipoPago !== undefined && data.error.RD_iptTipoPago != '') {
                    SetErrMDL('#RD_iptTipoPago', false);
                }
                if (data.error.RD_iptFormaPago !== undefined && data.error.RD_iptFormaPago != '') {
                    SetErrMDL('#RD_iptFormaPago', false);
                }
                if (data.error.RD_iptTipoMoneda !== undefined && data.error.RD_iptTipoMoneda != '') {
                    SetErrMDL('#RD_iptTipoMoneda', false);
                }
                if (data.error.RD_iptImporte !== undefined && data.error.RD_iptImporte != '') {
                    SetErrMDL('#RD_iptImporte', false);
                }
                if (data.error.RD_iptPeriodoSemana !== undefined && data.error.RD_iptPeriodoSemana != '') {
                    SetErrMDL('#RD_iptPeriodoSemana', false);
                }
                if (data.error.error_semana_programacion !== undefined && data.error
                    .error_semana_programacion != '') {
                    alert(data.error.error_semana_programacion);
                }
                if (data.error.RD_iptPagoEnCuotas != 0) {
                    if (data.error.RD_iptPeriodoSemanaCuota !== undefined && data.error
                        .RD_iptPeriodoSemanaCuota != '') {
                        SetErrMDL('#RD_iptPeriodoSemanaCuota', false);
                    } else if (data.error.RD_iptImporteCuota !== undefined && data.error
                        .RD_iptImporteCuota != '') {
                        SetErrMDL('#RD_iptImporteCuota', false);
                    } else if (data.error.RD_iptPorcentaje !== undefined && data.error.RD_iptPorcentaje !=
                        '') {
                        SetErrMDL('#RD_iptPorcentaje', false);
                    }
                }
                if (data.error.RD_iptObservacion !== undefined && data.error.RD_iptObservacion != '') {
                    SetErrMDL('#RD_iptObservacion', false);
                }
            }
            if (data.status == 2) {
                location.href = '/#documentos/ver-documento/' + _idDocumento;
            }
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
                url: '/documentos/wsg/procesos-registro-documento/vista-previa-documento-guardado/',
                datos: {nombreArchivoXml: $('#RD_iptNombreDocumento').val(), idDocumento: $('#RD_iptIdDocumento').val()},          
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
    }
</script>
{% endif %}