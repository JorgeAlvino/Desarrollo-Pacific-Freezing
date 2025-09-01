<form name="frm" id="RF_frmModificarFondo" action="/fondos/wsg/procesos-modificar-fondo/modificar-fondo" method="post">
    <div class="mdl-grid mdl-grid--no-margin_ext">
        <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
            <h4 class="mdl-typography--text-right">
                {% if rsFondo['fon_nuevo'] == 1 %}
                {% if sustentar %}
                {% if usuarioCreador == 1 %}
                <div class="toolbar" style="float: left;">
                    <button type="button" id="RF_btnAgregarDocumentoSustento"
                        class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
                        <i class="material-icons">add_box</i> Agregar Documento
                    </button>
                    <button type="button" id="RF_btnIngresarDocumentoSustento"
                        class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                        {% if !ingresarDocumentos %} style="display: none;" {% endif %}>
                        <i class="material-icons">check_circle</i> Ingresar documentos
                    </button>
                    <button type="button" id="RF_btnTerminarSustentar"
                        class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                        {% if !termineSustentar %} style="display: none;" {% endif %}>
                        <i class="material-icons">add_box</i> Terminar sustento
                    </button>
                </div>
                {% endif %}
                {% endif %}
                {% endif %}
                <div class="toolbar" style="float: right;">
                    <button type="button" id="RF_btnVolverListadoFondos"
                        class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--raised">
                        <i class="material-icons">arrow_back</i>Volver
                    </button>
                    {% if rsFondo['fon_estado'] == constant("FONDO_ESTADO_ID_REGISTRADA") or rsFondo['fon_estado'] == constant("FONDO_ESTADO_ID_INGRESADO") or rsFondo['fon_estado'] == constant("FONDO_ESTADO_ID_DESAPROBADO") %}
                    &nbsp;&nbsp;<button type="submit"
                        class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent">
                        <i class="material-icons">save</i> Guardar fondo
                    </button>
                    {% endif %}
                </div>
            </h4>
        </div>

        <div
            class="mdl-cell mdl-cell--8-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
            <div class="mdl-grid">
                {% if rsFondo['fon_estado'] == constant("FONDO_ESTADO_ID_REGISTRADA") or rsFondo['fon_estado'] == constant("FONDO_ESTADO_ID_INGRESADO") or rsFondo['fon_estado'] == constant("FONDO_ESTADO_ID_DESAPROBADO") %}
                <div
                    class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
                    <div class="mdl-grid mdl-grid--no-margin_ext">
                        <div class="mdl-cell mdl-cell--6-col">
                            <div class="mdl-textfield mdl-textfield-_ext mdl-content__anchor-_ext">
                                <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext"
                                    for="MF_iptTipoSolicitudFondoEdit-1" {% if esReposicion %} style="display: none;"
                                    {% endif %}>
                                    <input type="radio" id="MF_iptTipoSolicitudFondoEdit-1" class="mdl-radio__button"
                                        name="MF_iptTipoSolicitudFondoEdit" value="1"
                                        {% if rsFondo['fon_fot_id'] == 1 %} checked {% endif %}>
                                    <span class="mdl-radio__label">Programado</span>
                                </label>

                                <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext"
                                    for="MF_iptTipoSolicitudFondoEdit-2" {% if esReposicion %} style="display: none;"
                                    {% endif %}>
                                    <input type="radio" id="MF_iptTipoSolicitudFondoEdit-2" class="mdl-radio__button"
                                        name="MF_iptTipoSolicitudFondoEdit" value="2"
                                        {% if rsFondo['fon_fot_id'] == 2 %} checked {% endif %}>
                                    <span class="mdl-radio__label">No programado</span>
                                </label>

                                <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext"
                                    for="MF_iptTipoSolicitudFondoEdit-3" {% if !esReposicion %} style="display: none;"
                                    {% endif %}>
                                    <input type="radio" id="MF_iptTipoSolicitudFondoEdit-3" class="mdl-radio__button"
                                        name="MF_iptTipoSolicitudFondoEdit" value="3"
                                        {% if rsFondo['fon_fot_id'] == 3 %} checked {% endif %}>
                                    <span class="mdl-radio__label">Reembolso</span>
                                </label>

                                <label class="mdl-textfield__label mdl-textfield__label-static-_ext"
                                    for="MF_iptTipoSolicitudFondoEdit">Tipo de solicitud:</label>
                                <span class="mdl-textfield__error">Seleccione una opción</span>
                            </div>
                        </div>

                        <div class="mdl-cell mdl-cell--6-col">
                            <div class="mdl-textfield mdl-textfield-_ext mdl-content__anchor-_ext">
                                <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext"
                                    for="MF_iptPrioridadEdit-0" {% if !esReposicion %} style="display: none;"
                                    {% endif %}>
                                    <input type="radio" id="MF_iptPrioridadEdit-0" class="mdl-radio__button"
                                        name="MF_iptPrioridadEdit" value="1" {% if rsFondo['fon_pri_id'] == 1 %} checked
                                        {% endif %}>
                                    <span class="mdl-radio__label">Normal</span>
                                </label>

                                <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext"
                                    for="MF_iptPrioridadEdit-1" {% if esReposicion %} style="display: none;"
                                    {% endif %}>
                                    <input type="radio" id="MF_iptPrioridadEdit-1" class="mdl-radio__button"
                                        name="MF_iptPrioridadEdit" value="2" {% if rsFondo['fon_pri_id'] == 2 %} checked
                                        {% endif %}>
                                    <span class="mdl-radio__label">Urgencia</span>
                                </label>

                                <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext"
                                    for="MF_iptPrioridadEdit-2" {% if esReposicion %} style="display: none;"
                                    {% endif %}>
                                    <input type="radio" id="MF_iptPrioridadEdit-2" class="mdl-radio__button"
                                        name="MF_iptPrioridadEdit" value="3" {% if rsFondo['fon_pri_id'] == 3 %} checked
                                        {% endif %}>
                                    <span class="mdl-radio__label">Emergencia</span>
                                </label>

                                <label class="mdl-textfield__label mdl-textfield__label-static-_ext"
                                    for="MF_iptPrioridadEdit">Prioridad de la solicitud:</label>
                                <span class="mdl-textfield__error">Seleccione una opción</span>
                            </div>
                        </div>

                        <div class="mdl-cell mdl-cell--12-col">
                            <div
                                class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                                <textarea class="mdl-textfield__input" type="text" rows="1"
                                    name="MF_iptMotivoCabeceraEdit"
                                    id="MF_iptMotivoCabeceraEdit">{{ rsFondo['fon_motivo'] }}</textarea>
                                <label class="mdl-textfield__label" for="MF_iptMotivoCabeceraEdit">Motivo de la
                                    solicitud / Mínimo 40 caracteres: <span id="contador">0</span></label>
                                <span class="mdl-textfield__error">Ingrese el motivo</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div
                    class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
                    <div class="mdl-grid mdl-grid--no-margin_ext">
                        <input type="hidden" class="mdl-textfield__input" name="MF_iptIdFondo" id="MF_iptIdFondo"
                            value="{{rsFondo['fon_id']}}">

                        <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
                            <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                                <select class="mdl-textfield__input" name="MF_iptLocalidadEdit"
                                    id="MF_iptLocalidadEdit">
                                    <option value="0">Seleccione...</option>
                                    {% for item in rsLocalidad %}
                                    <option value="{{ item['loc_id'] }}"
                                        {% if rsFondo['fon_loc_id'] == item['loc_id'] %} selected="selected"
                                        {% endif %}>{{ item['loc_nombre'] }}</option>
                                    {% endfor %}
                                </select>
                                <label class="mdl-textfield__label" for="MF_iptLocalidadEdit">Localidad</label>
                                <span class="mdl-textfield__error">Seleccione la localidad</span>
                            </div>
                        </div>

                        <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
                            <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                                <select class="mdl-textfield__input" name="MF_iptEmpresaAreaEdit"
                                    id="MF_iptEmpresaAreaEdit">
                                    <option value="0">Seleccione...</option>
                                    {% for item in rsEmpresaArea %}
                                    <option value="{{ item['ema_id'] }}"
                                        {% if rsFondo['fon_ema_id'] == item['ema_id'] %} selected="selected" {% else %}
                                        {% endif %}>{{ item['ema_area'] }}</option>
                                    {% endfor %}
                                </select>
                                <label class="mdl-textfield__label" for="MF_iptEmpresaAreaEdit">Área:</label>
                                <span class="mdl-textfield__error">Seleccione un área</span>
                            </div>
                        </div>

                        <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
                            <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                                <select class="mdl-textfield__input" name="MF_iptPeriodoSemanaEdit"
                                    id="MF_iptPeriodoSemanaEdit" {% if rsFondo['fon_fot_id'] == 2 %} disabled
                                    {% endif %}>
                                    <option value="0">Seleccione...</option>
                                    {% for item in rsPeriodoSemanaPosteriores %}
                                    <option value="{{ item['pdi_id'] }}"
                                        {% if rsFondo['fon_pdi_id'] == item['pdi_id'] %} selected="selected"
                                        {% endif %}>Semana {{ item['pdi_numero'] }}
                                        ({{ item['pdi_fecha_inicio_format'] }} - {{ item['pdi_fecha_fin_format'] }})
                                    </option>
                                    {% endfor %}
                                </select>
                                <label class="mdl-textfield__label" for="MF_iptPeriodoSemanaEdit">Semana</label>
                                <span class="mdl-textfield__error">Seleccione una semana</span>
                            </div>
                        </div>

                        <div class="mdl-cell mdl-cell--4-col">
                            {# Este condicional se quitará cuando ya todos los fondos estén en efectivo #}
                            {% if esReposicion %}
                            <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label is-dirty">
                                {% for item in rsPrpTipoPago %}
                                {% if rsFondo['fon_ptp_id'] == item['ptp_id'] %}
                                {# Todos los fondos serán al contado según el Sr. Yow #}
                                <input type="hidden" name="MF_iptTipoPagoEdit" id="MF_iptTipoPagoEdit"
                                    value="{{item['ptp_id']}}">
                                <input class="mdl-textfield__input" type="text" value="{{item['ptp_nombre']}}" readonly>
                                <label class="mdl-textfield__label active" for="MF_iptTipoPagoEdit">Tipo Pago</label>
                                <span class="mdl-textfield__error">Seleccione una opción</span>
                                {% endif %}
                                {% endfor %}
                            </div>
                            {% else %}
                            <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                                <select class="mdl-textfield__input" name="MF_iptTipoPagoEdit" id="MF_iptTipoPagoEdit">
                                    <option value="0">Seleccione...</option>
                                    {% for item in rsPrpTipoPago %}
                                    <option value="{{ item['ptp_id'] }}"
                                        {% if rsFondo['fon_ptp_id'] == item['ptp_id'] %} selected="selected"
                                        {% endif %}>{{ item['ptp_nombre'] }}</option>
                                    {% endfor %}
                                </select>
                                <label class="mdl-textfield__label" for="MF_iptTipoPagoEdit">Tipo Pago</label>
                                <span class="mdl-textfield__error">Seleccione una opción</span>
                            </div>
                            {% endif %}
                        </div>

                        <div class="mdl-cell mdl-cell--4-col">
                            {# Este condicional se quitará cuando ya todos los fondos estén en efectivo #}
                            {% if esReposicion %}
                            <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label is-dirty">
                                {% for item in rsPrpFormaPago %}
                                {% if rsFondo['fon_pfp_id'] == item['pfp_id'] %}
                                {# Todos los fondos serán al contado según el Sr. Yow #}
                                <input type="hidden" name="MF_iptFormaPagoEdit" id="MF_iptFormaPagoEdit"
                                    value="{{item['pfp_id']}}">
                                <input class="mdl-textfield__input" type="text" value="{{item['pfp_nombre']}}" readonly>
                                <label class="mdl-textfield__label active" for="MF_iptFormaPagoEdit">Forma Pago</label>
                                <span class="mdl-textfield__error">Seleccione una opción</span>
                                {% endif %}
                                {% endfor %}
                            </div>
                            {% else %}
                            <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                                <select class="mdl-textfield__input" name="MF_iptFormaPagoEdit"
                                    id="MF_iptFormaPagoEdit">
                                    <option value="0">Seleccione...</option>
                                    {% for item in rsPrpFormaPago %}
                                    <option value="{{ item['pfp_id'] }}"
                                        {% if rsFondo['fon_pfp_id'] == item['pfp_id'] %} selected="selected"
                                        {% endif %}>{{ item['pfp_nombre'] }}</option>
                                    {% endfor %}
                                </select>
                                <label class="mdl-textfield__label" for="MF_iptFormaPagoEdit">Forma Pago</label>
                                <span class="mdl-textfield__error">Seleccione una opción</span>
                            </div>
                            {% endif %}
                        </div>

                        <div class="mdl-cell mdl-cell--4-col">
                            <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label is-dirty">
                                {% for item in rsFctTipoMoneda %}
                                {% if rsFondo['fon_tim_id'] == item['tim_id'] %}
                                <input type="hidden" name="MF_iptTipoMonedaEdit" id="MF_iptTipoMonedaEdit"
                                    value="{{item['tim_id']}}">
                                <input class="mdl-textfield__input" type="text" value="{{item['tim_descripcion']}}"
                                    readonly>
                                <label class="mdl-textfield__label active" for="MF_iptTipoMonedaEdit">Tipo
                                    Moneda</label>
                                <span class="mdl-textfield__error">Seleccione una opción</span>
                                {% endif %}
                                {% endfor %}
                            </div>
                        </div>
                    </div>
                </div>
                {% elseif rsFondo['fon_estado'] == constant("FONDO_ESTADO_ID_APROBADO") or rsFondo['fon_estado'] == constant("FONDO_ESTADO_ID_EN_PROCESO") %}
                <div class="mdl-cell mdl-cell--12-col">
                    <div class="mdl-grid mdl-grid--no-margin_ext">

                        <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                            <h4 class="mdl-typography--text-left">Solicitud de Fondo N°: {{ rsFondo['fon_codigo'] }}
                            </h4>
                        </div>

                        <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                        </div>

                        <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                            <p><small><strong>Empresa:</strong></small>
                            <h6> {{ rsEmpresaRow['emp_nombre'] }} </h6>
                        </div>

                        <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                            <p><small><strong>Localidad:</strong></small>
                            <h6> {{ rsLocalidadRow['loc_nombre'] }} </h6>
                        </div>

                        <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                            <p><small><strong>Área:</strong></small>
                            <h6> {{ rsEmpresaAreaRow['ema_area'] }} </h6>
                        </div>

                        <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                            <p><small><strong>Tipo de solicitud:</strong></small>
                            <h6> {{ rsFondoTipoRow['fot_nombre'] }} </h6>
                        </div>

                        <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                            <p><small><strong>Prioridad:</strong></small>
                            <h6> {% if rsFondo['fon_pri_id'] != '' %} {{ rsPrioridadRow['pri_nombre'] }} {% else %} No
                                contiene. {% endif %} </h6>
                        </div>

                        <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                            <p><small><strong>Motivo:</strong></small>
                                {% if rsFondo['fon_motivo'] != '' %}
                            <div id="{{ rsFondo['fon_motivo'] }}" class="icon material-icons">mail</div>
                            <div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
                                for="{{ rsFondo['fon_motivo'] }}">
                                {{ rsFondo['fon_motivo'] }}</div>
                            {% else %}
                            <h6>No contiene.</h6>
                            {% endif %}
                        </div>

                        <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                            <p><small><strong>Tipo pago:</strong></small>
                            <h6> {{ rsPrpTipoPagoRow['ptp_nombre'] }} </h6>
                        </div>

                        <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                            <p><small><strong>Forma pago:</strong></small>
                            <h6> {{ rsPrpFormaPagoRow['pfp_nombre'] }} </h6>
                        </div>

                        <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                            <p><small><strong>Tipo moneda:</strong></small>
                            <h6> {{ rsFctTipoMonedaRow['tim_descripcion'] }} </h6>
                        </div>

                        <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                            <p><small><strong>Para semana:</strong></small>
                            <h6> {{ rsPeriodoSemanaIsoRow['pdi_numero'] }} (
                                {{ rsPeriodoSemanaIsoRow['pdi_fecha_inicio_format'] }} -
                                {{ rsPeriodoSemanaIsoRow['pdi_fecha_fin_format'] }} ) </h6>
                        </div>

                        <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                            <p><small><strong>Número items:</strong></small>
                            <h6> {{ rsFondoTotal['numero_items'] }} </h6>
                        </div>

                        <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                            <p><small><strong>Total items:</strong></small>
                            <h6> {{ rsFondoTotal['importe_sumado'] }} </h6>
                        </div>
                    </div>
                </div>
                {% endif %}

                {% if rsFondo['fon_estado'] == constant("FONDO_ESTADO_ID_APROBADO") or rsFondo['fon_estado'] == constant("FONDO_ESTADO_ID_DESAPROBADO") or rsFondo['fon_estado'] == constant("FONDO_ESTADO_ID_EN_PROCESO") %}
                {# Si se quiere registrar un item nuevo a un fondo aprobado, se debe colocar un motivo #}
                {% else %}
                <div class="mdl-cell mdl-cell--12-col">
                    <div class="mdl-grid mdl-grid--no-margin_ext">

                        <div class="mdl-cell mdl-cell--8-col">
                            <div
                                class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                                <input class="mdl-textfield__input" name="MF_iptMotivo" id="MF_iptMotivo" type="text">
                                <label class="mdl-textfield__label" for="MF_iptMotivo">Motivo</label>
                                <span class="mdl-textfield__error">Ingrese el motivo</span>
                            </div>
                        </div>

                        <div class="mdl-cell mdl-cell--2-col" {% if esReposicion %} style="display: none;" {% endif %}>
                            <div
                                class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                                <input class="mdl-textfield__input" name="MF_iptMontoEstimado" id="MF_iptMontoEstimado"
                                    type="text">
                                <label class="mdl-textfield__label" for="MF_iptMontoEstimado">Monto estimado</label>
                                <span class="mdl-textfield__error">Ingrese el monto</span>
                            </div>
                        </div>

                        <div class="mdl-cell mdl-cell--2-col mdl-typography--text-right mdl-cell--middle">
                            {% if esReposicion %}
                            <button type="button"
                                class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored"
                                id="RF_btnAgregarDocumento"> <i class="material-icons">add_box</i> Agregar
                                Documento</button>
                            {% else %}
                            <button type="button"
                                class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored"
                                id="RF_btnAgregarItem"> <i class="material-icons">add_box</i> Agregar Item</button>
                            {% endif %}
                        </div>
                    </div>
                </div>
                {% endif %}

                <div
                    class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext">
                    <div class="mdl-grid">
                        {% if rsFondo['fon_nuevo'] == 1 %}
                        {% if esReposicion %}
                        <!-- Reposicion -->
                        <div id="gridListadoFondoDetalle"></div>
                        <div style="display: none;" id="gridListadoFondoSustento"></div>
                        {% else %}
                        <!-- Programado y no programado -->
                        {% if rsFondo['fon_estado'] == constant("FONDO_ESTADO_ID_REGISTRADA") or rsFondo['fon_estado'] == constant("FONDO_ESTADO_ID_INGRESADO") or rsFondo['fon_estado'] == constant("FONDO_ESTADO_ID_DESAPROBADO") %}
                        <div id="gridListadoFondoDetalle"></div>
                        {% else %}
                        <div id="gridListadoFondoSustento"></div>
                        {% endif %}
                        {% endif %}
                        {% else %}
                        <div id="gridListadoFondoDetalle"></div>
                        {% endif %}
                    </div>
                </div>
            </div>
        </div>

        {% if rsFondo['fon_nuevo'] == 1 %}
        <div
            class="mdl-cell mdl-cell--4-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
            <div class="mdl-grid">
                <!-- Archivos de justificación  -->
                
                <div class="mdl-cell mdl-cell--8-col mdl-cell--4-col-tablet mdl-cell--4-col-phone" id="RF_infoiptArchivoJustificar">
            	
	            	<label for="RF_iptArchivoJustificar" class="ui fluid teal icon button">
						<i class="file icon"></i>
						Seleccione Archivo
					</label>
					<input name="RF_iptArchivoJustificar" id="RF_iptArchivoJustificar" type="file" class="ui invisible error file input" />
					
					<input type="hidden" name="RF_iptArchivoJustificar_File" id="RF_iptArchivoJustificar_File" value="" />
					<input type="hidden" name="RF_iptArchivoJustificar_Name" id="RF_iptArchivoJustificar_Name" value="" />
					<input type="hidden" name="RF_iptArchivoJustificar_Ext" id="RF_iptArchivoJustificar_Ext" value="" />
					
            
            	</div>
					<input type="hidden" name="RD_iptArchivo_Array" id="RF_iptArchivoJustificar_Array" value="" />
                <div
                    class="mdl-cell mdl-cell--4-col mdl-cell--2-col-tablet mdl-cell--1-col-phone mdl-typography--text-right mdl-cell--middle">
                    <button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--raised"
                        id="RF_btnAgregarArchivo"><i class="material-icons">note_add</i>Agregar archivo</button>
                </div>

                <div class="mdl-cell mdl-cell--12-col">
                    <div class="ui relaxed divided list" width="100%" id="cntArchivosCargados">
                        {{listadoArchivosGuardados}}
                    </div>
                </div>
            </div>
        </div>
        {% else %}
        <div
            class="mdl-cell mdl-cell--3-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
            <div class="mdl-grid mdl-grid--no-margin_ext">

                <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>Acciones del fondo:</strong></small></p>

                    {%if listaPersonaAcciones is not empty %}
                    {%for personaAccion in listaPersonaAcciones %}
                    <div class="mdl-list__item mdl-list__item--three-line">
                        <span class="mdl-list__item-primary-content">
                            {% if personaAccion['prs_foto_perfil'] == 1 %}
                            <i class="material-icons mdl-list__item-avatar"
                                style="background: url(/svc/img/x40/fotoperfil_foto-{{ personaAccion['prs_id'] }}.png) center center;"></i>
                            {% else %}
                            <i class="material-icons mdl-list__item-avatar">person</i>
                            {% endif %}
                            <span>{{ personaAccion['prs_nombres_format'] }}
                                {{ personaAccion['prs_apellido_paterno_format'] }}
                                {{ personaAccion['prs_apellido_materno_format'] }}</span>
                            {#<span style="color: #087A9E">/ {{ personaAccion['prs_cargo_format'] }}</span>#}
                        {% if personaAccion['foa_observacion'] != '' %}
                        <div id="{{ personaAccion['foa_observacion'] }}" class="icon material-icons">textsms</div>
                        <div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
                            for="{{ personaAccion['foa_observacion'] }}">
                            {{ personaAccion['foa_observacion'] }}
                        </div>
                        {% endif %}
                        <span class="mdl-list__item-text-body">
                            <small><strong>{{ personaAccion['foa_tipo_format'] }} el</strong></small>
                            {{personaAccion['foa_fecha_registro_format']}} a las
                            {{personaAccion['foa_hora_registro_format']}}
                        </span>
                        </span>
                    </div>
                    {%endfor%}
                    {%endif%}
                </div>
            </div>
        </div>
        {% endif %}
    </div>
</form>

<script type="text/javascript" charset="utf-8">
    kendo.culture("es-PE");

    var dataSourceListadoFondoDetalle = new kendo.data.DataSource({
        transport: {
            read: {
                url: "/fondos/wsg/procesos-modificar-fondo/lista-fondo-detalle/",
                dataType: "jsonp",
                type: 'post',
                data: {
                    idFondo: {{rsFondo['fon_id']}}
                }
            }
        },
        pageSize: 40,
        schema: {
            data: 'data',
            total: 'count',
            model: {
                id: "idfondo",
                fields: {
                    motivo: {type: "string", editable: false},
                    monto: {type: "enums", editable: false}
                }
            }
        }
    });

    var dataSourceListadoFondoSustento = new kendo.data.DataSource({
        transport: {
            read: {
                url: '/fondos/wsg/procesos-modificar-fondo/lista-fondo-sustento/',
                dataType: "jsonp",
                type: 'post',
                data: {
                    idFondo: {{rsFondo['fon_id']}} 
                }
            },
        },
        pageSize: 40,
        schema: {
            data: 'data',
            total: 'count',
            model: {
                id: 'idfondo',
                fields: {

                },
            },
        },
    });

    var grid = $("#gridListadoFondoDetalle").kendoGrid({
        dataSource: dataSourceListadoFondoDetalle,
        height: 400,
        sortable: false,
        pageable: {
            refresh: true,
            buttonCount: 5
        },
        detailInit: listaSubItemsFondoDetalle,
        columns: [
            {% if rsFondo['fon_nuevo'] == 1 %}
            {% if esReposicion %}
            { field: "&nbsp;", width: "30px", template: "#= tool #", sortable: false },
            {#{ title: 'Estado fondo', width:'60px', template: "#= tpl_estado_item_fondo #"},#}
            {#{ title: "Estado rendición",  width:'60px', template: "#= tpl_estado_item_rendicion #"},#}
            { title: "Estado documento", width: '80px', template: "#= tpl_estado_documento #" },
            { field: "motivo", width: "170px", title: "Descripción del item" },
            {#{ field: "monto_estimado", width: "60px", title: "M. Estimado"},#}
            { field: "monto_real", width: "60px", title: "M. Documento" },
            { field: "tipo_documento", width: "60px", title: "Tipo documento" },
            //{ field: "ruc_proveedor", width: "50px", title: "RUC/DNI"},
            //{ field: "nombre_proveedor", width: "120px", title: "Razón Social"},
            //{ field: "serie_numero", width: "90px", title: "Serie-Numero"}
            {% else %}
            { field: "&nbsp;", width: "30px", template: "#= tool #", sortable: false },
            { field: "motivo", width: "170px", title: "Descripción del item" },
            { field: "monto_estimado", width: "60px", title: "Monto Estimado" },
            {% endif %}
            {% else %}
            { field: "&nbsp;", width: "30px", template: "#= tool #", sortable: false },
            { title: 'Estado fondo', width: '60px', template: "#= tpl_estado_item_fondo #" },
            { title: "Estado rendición", width: '60px', template: "#= tpl_estado_item_rendicion #" },
            { field: "motivo", width: "170px", title: "Descripción del item" },
            { field: "monto_estimado", width: "60px", title: "M. Estimado" },
            { field: "monto_real", width: "60px", title: "M. Real" },
            { field: "tipo_documento", width: "60px", title: "Tipo sustento" },
            {
                title: 'M.R.',
                width: '30px',
                template: "#= tpl_motivo_registro #",
                filterable: false,
                headerTemplate: '<span title="Motivo de registro">M.R.</span>'
            },
            {
                title: 'M.C.',
                width: '30px',
                template: "#= tpl_motivo_cancelacion #",
                filterable: false,
                headerTemplate: '<span title="Motivo de cancelación">N.C.</span>'
            },
            {
                title: 'T.S.',
                width: '40px',
                template: "#= tpl_termino_sustentar #",
                filterable: false,
                headerTemplate: '<span title="¿Terminó de sustentar?">T.S.</span>'
            },
            { field: "es_padre", width: "50px", title: "Es padre?" }
            {% endif %}
        ],
        dataBound: function() {
            UpdateMDL();

            var dataSource = this.dataSource;

            this.element.find('tr.k-master-row').each(function() {
                var row = $(this);
                var data = dataSource.getByUid(row.data('uid'));

                if (data.get('es_padre') == 0) {
                    row.find('.k-hierarchy-cell a').css({ display: "none", cursor: 'default' })
                        .click(
                            function(e) { e.stopImmediatePropagation(); return false; });
                } else {
                    grid.expandRow("tr[data-uid='" + data.uid + "']");
                }
            });

            $('.MF_linkQuitarItem').click(function(e) {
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
                                    url: '/fondos/wsg/procesos-modificar-fondo/eliminar-item-fondo',
                                    data: _dataPost
                                }).done(function(jsn) {
                                    dataSourceListadoFondoDetalle.read();
                                });
                            }
                        },
                        cancelar: {
                            idCancelar: '#BP_btnDialogCancelar'
                        }
                    }
                });
            });

            $('.MF_linkEditarItem').click(function(e) {
                e.preventDefault();

                _idItem = $(this).data('iditem');

                MainDialog({
                    tipo: 'prompt',
                    titulo: 'Editar item',
                    tipoContenido: 'ajax',
                    idDialog: '#BP_DialogPromptMedium',
                    contenido: {
                        url: '/fondos/wsg/procesos-modificar-fondo/contenido-editar-item-modificar-fondo/',
                        datos: {idItem: _idItem},
                        frmAjx: {
                            idFrm: '#MF_frmModificarFondoEditarItem',
                            success: function(data) {
                                if (data.status == 1) {
                                    if (data.error.MF_iptMotivoEdit !== undefined &&
                                        data.error
                                        .MF_iptMotivoEdit != '') {
                                        SetErrMDL('#MF_iptMotivoEdit', false);
                                    }
                                    if (data.error.MF_iptMontoEstimadoEdit !==
                                        undefined && data
                                        .error.MF_iptMontoEstimadoEdit != '') {
                                        SetErrMDL('#MF_iptMontoEstimadoEdit', false);
                                    }
                                    if (data.error.error_valor_ingresado !==
                                        undefined && data
                                        .error.error_valor_ingresado != '') {
                                        alert(data.error.error_valor_ingresado);
                                    }
                                }
                                if (data.status == 2) {
                                    dataSourceListadoFondoDetalle.read();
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

            $('.MF_linkEditarDocumentoItem').click(function(e) {
                e.preventDefault();
                var _idItem = $(this).data('iditem');

                MainDialog({
                    tipo: 'prompt',
                    titulo: 'Modificar documento',
                    tipoContenido: 'ajax',
                    idDialog: '#BP_DialogPromptXlarge',
                    contenido: {
                        url: '/fondos/wsg/procesos-modificar-fondo/contenido-modificar-documento-rendicion/',
                        datos: {
                            idFondoDetalle: _idItem,
                        },
                        frmAjx: {
                            idFrm: '#MF_frmModificarDocumentoReposicion',
                            success: function(data) {
                                if (data.status == 1) {
                                    if (data.error.RD_iptEmpresa !== undefined && data
                                        .error
                                        .RD_iptEmpresa != '') {
                                        SetErrMDL('#RD_iptEmpresa', false);
                                    }
                                    if (data.error.RD_iptEmpresaArea !== undefined &&
                                        data.error
                                        .RD_iptEmpresaArea != '') {
                                        SetErrMDL('#RD_iptEmpresaArea', false);
                                    }
                                    if (data.error.RD_iptLocalidad !== undefined && data
                                        .error
                                        .RD_iptLocalidad != '') {
                                        SetErrMDL('#RD_iptLocalidad', false);
                                    }
                                    if (data.error.RD_iptClaseDocumento !== undefined &&
                                        data
                                        .error.RD_iptClaseDocumento != '') {
                                        SetErrMDL('#RD_iptClaseDocumento', false);
                                    }
                                    if (data.error.RD_iptTipoDocumento !== undefined &&
                                        data
                                        .error.RD_iptTipoDocumento != '') {
                                        SetErrMDL('#RD_iptTipoDocumento', false);
                                    }
                                    if (data.error.RD_iptTipoMotivo !== undefined &&
                                        data.error
                                        .RD_iptTipoMotivo != '') {
                                        SetErrMDL('#RD_iptTipoMotivo', false);
                                    }
                                    if (data.error.RD_iptFechaRecepcion !== undefined &&
                                        data
                                        .error.RD_iptFechaRecepcion != '') {
                                        SetErrMDL('#RD_iptFechaRecepcion', true, true);
                                    }
                                    if (data.error.RD_iptNumeroIdentidadRemitente !==
                                        undefined && data.error
                                        .RD_iptNumeroIdentidadRemitente != '') {
                                        SetErrMDL('#RD_iptNumeroIdentidadRemitente',
                                            false);
                                    }
                                    if (data.error.RD_iptSerieDocumento !== undefined &&
                                        data
                                        .error.RD_iptSerieDocumento != '') {
                                        SetErrMDL('#RD_iptSerieDocumento', false);
                                    }
                                    if (data.error.RD_iptNumeroDocumento !==
                                        undefined && data
                                        .error.RD_iptNumeroDocumento != '') {
                                        SetErrMDL('#RD_iptNumeroDocumento', false);
                                    }
                                    if (data.error.RD_iptNumeroSuministroDocumento !==
                                        undefined && data.error
                                        .RD_iptNumeroSuministroDocumento != '') {
                                        SetErrMDL('#RD_iptNumeroSuministroDocumento',
                                            false);
                                    }
                                    if (data.error.RD_iptNumeroReciboDocumento !==
                                        undefined &&
                                        data.error.RD_iptNumeroReciboDocumento != '') {
                                        SetErrMDL('#RD_iptNumeroReciboDocumento',
                                            false);
                                    }
                                    if (data.error.RD_iptFechaEmision !== undefined &&
                                        data
                                        .error.RD_iptFechaEmision != '') {
                                        SetErrMDL('#RD_iptFechaEmision', true, true);
                                    }
                                    if (data.error.RD_iptFechaVencimiento !==
                                        undefined && data
                                        .error.RD_iptFechaVencimiento != '') {
                                        SetErrMDL('#RD_iptFechaVencimiento', true,
                                            true);
                                    }
                                    if (data.error.RD_iptFechaVencimientoOrden !==
                                        undefined &&
                                        data.error.RD_iptFechaVencimientoOrden != '') {
                                        SetErrMDL('#RD_iptFechaVencimientoOrden', true,
                                            true);
                                    }
                                    if (data.error.RD_ipPeriodoFacturacionDocumento !==
                                        undefined && data.error
                                        .RD_ipPeriodoFacturacionDocumento != '') {
                                        SetErrMDL('#RD_ipPeriodoFacturacionDocumento',
                                            false);
                                    }
                                    if (data.error.RD_iptReferencia !== undefined &&
                                        data.error
                                        .RD_iptReferencia != '') {
                                        SetErrMDL('#RD_iptReferencia', false);
                                    }
                                    if (data.error.RD_iptTipoMoneda !== undefined &&
                                        data.error
                                        .RD_iptTipoMoneda != '') {
                                        SetErrMDL('#RD_iptTipoMoneda', false);
                                    }
                                    if (data.error.RD_iptImporte !== undefined && data
                                        .error
                                        .RD_iptImporte != '') {
                                        SetErrMDL('#RD_iptImporte', false);
                                    }
                                    if (data.error.RD_iptTipoPago !== undefined && data
                                        .error
                                        .RD_iptTipoPago != '') {
                                        SetErrMDL('#RD_iptTipoPago', false);
                                    }
                                    if (data.error.RD_iptFormaPago !== undefined && data
                                        .error
                                        .RD_iptFormaPago != '') {
                                        SetErrMDL('#RD_iptFormaPago', false);
                                    }
                                    if (data.error.error_semana_programacion !==
                                        undefined &&
                                        data.error.error_semana_programacion != '') {
                                        alert(data.error.error_semana_programacion);
                                    }
                                    if (data.error.RD_iptEstadoDocumento !==
                                        undefined && data
                                        .error.RD_iptEstadoDocumento != '') {
                                        SetErrMDL('#RD_iptEstadoDocumento', false);
                                    }
                                    if (data.error.RD_iptContiene !== undefined && data
                                        .error
                                        .RD_iptContiene != '') {
                                        SetErrMDL('#RD_iptContiene', false);
                                    }
                                    if (data.error.RD_iptObservacion !== undefined &&
                                        data.error
                                        .RD_iptObservacion != '') {
                                        SetErrMDL('#RD_iptObservacion', false);
                                    }
                                    if (data.error.listaDocumentoDetalle !==
                                        undefined && data
                                        .error.listaDocumentoDetalle != '') {
                                        alert(data.error.listaDocumentoDetalle);
                                    }
                                    if (data.error.error_falta_archivo !== undefined &&
                                        data
                                        .error.error_falta_archivo != '') {
                                        alert(data.error.error_falta_archivo);
                                    }
                                    if (data.error.error_documento_existente !==
                                        undefined &&
                                        data.error.error_documento_existente != '') {
                                        alert(data.error.error_documento_existente);
                                    }
                                } else if (data.status == 2) {
                                    dataSourceListadoFondoDetalle.read();
                                    //dataSourceListadoFondoReposicionDetalle.read();
                                }
                            }
                        },
                        success: function() {
                            UpdateMDL();
                        }
                    },
                    botones: {
                        aceptar: {
                            idAceptar: '#BP_btnDialogPromptXlargeActualizar',
                            texto: 'Registrar',
                            visible: true
                        },
                        cancelar: {
                            idCancelar: '#BP_btnDialogPromptXlargeCancelar',
                            texto: 'Cerrar'
                        }
                    }
                });
            });

            $('.MF_linkCancelarItem').click(function(e) {
                e.preventDefault();

                _idItem = $(this).data('iditem');

                MainDialog({
                    tipo: 'prompt',
                    titulo: 'Cancelar item',
                    tipoContenido: 'ajax',
                    idDialog: '#BP_DialogPromptSmall',
                    contenido: {
                        url: '/fondos/wsg/procesos-modificar-fondo/contenido-cancelar-item-modificar-fondo/',
                        datos: {idItem: _idItem},
                        frmAjx: {
                            idFrm: '#MF_frmModificarFondoCancelarItem',
                            success: function(data) {
                                if (data.status == 1) {
                                    if (data.error.MF_iptMotivoCancelacion !==
                                        undefined && data
                                        .error.MF_iptMotivoCancelacion != '') {
                                        SetErrMDL('#MF_iptMotivoCancelacion', false);
                                    }
                                }
                                if (data.status == 2) {
                                    dataSourceListadoFondoDetalle.read();
                                }
                            }
                        },
                        success: function() {
                            UpdateMDL();
                        }
                    },
                    botones: {
                        aceptar: {
                            idAceptar: '#BP_btnDialogPromptSmallActualizar',
                            visible: true
                        },
                        cancelar: {
                            idCancelar: '#BP_btnDialogPromptSmallCancelar'
                        }
                    }
                });
            });

            $('.MF_linkAgregarSubItem').click(function(e) {
                e.preventDefault();

                _idItem = $(this).data('iditem');

                MainDialog({
                    tipo: 'prompt',
                    titulo: 'Agregar sub item',
                    tipoContenido: 'ajax',
                    idDialog: '#BP_DialogPromptSmall',
                    contenido: {
                        url: '/fondos/wsg/procesos-modificar-fondo/contenido-agregar-sub-item-modificar-fondo/',
                        datos: {idItem: _idItem},
                        frmAjx: {
                            idFrm: '#MF_frmModificarFondoAgregarSubItem',
                            success: function(data) {
                                if (data.status == 1) {
                                    /*if (data.error.MF_iptMotivoCancelacion !== undefined && data.error.MF_iptMotivoCancelacion != '') {
                                        SetErrMDL('#MF_iptMotivoCancelacion', false);
                                    }*/
                                    console.log('error');
                                }
                                if (data.status == 2) {
                                    dataSourceListadoFondoDetalle.read();
                                }
                            }
                        },
                        success: function() {
                            UpdateMDL();
                        }
                    },
                    botones: {
                        aceptar: {
                            idAceptar: '#BP_btnDialogPromptSmallActualizar',
                            visible: true
                        },
                        cancelar: {
                            idCancelar: '#BP_btnDialogPromptSmallCancelar'
                        }
                    }
                });
            });

            $('.MF_linkAdjuntarDocumento').click(function(e) {
                e.preventDefault();

                var _idItem = $(this).data('iditem');
                var _fondoIdSemanaProgramacionItem = $(this).data('fondoidsemanaprogramacionitem');

                MainDialog({
                    tipo: 'prompt',
                    titulo: 'Adjuntar documento',
                    tipoContenido: 'ajax',
                    idDialog: '#BP_DialogPromptXlarge',
                    contenido: {
                        url: '/fondos/wsg/procesos-modificar-fondo/contenido-adjuntar-documento/',
                        datos: {idItem: _idItem, fondoIdSemanaProgramacionItem: _fondoIdSemanaProgramacionItem},
                        frmAjx: {
                            idFrm: '#MF_frmAdjuntarDocumento',
                            success: function(data) {
                                if (data.status == 1) {
                                    if (data.error.RD_iptEmpresa !== undefined && data
                                        .error
                                        .RD_iptEmpresa != '') {
                                        SetErrMDL('#RD_iptEmpresa', false);
                                    }
                                    if (data.error.RD_iptEmpresaArea !== undefined &&
                                        data.error
                                        .RD_iptEmpresaArea != '') {
                                        SetErrMDL('#RD_iptEmpresaArea', false);
                                    }
                                    if (data.error.RD_iptLocalidad !== undefined && data
                                        .error
                                        .RD_iptLocalidad != '') {
                                        SetErrMDL('#RD_iptLocalidad', false);
                                    }
                                    if (data.error.RD_iptClaseDocumento !== undefined &&
                                        data
                                        .error.RD_iptClaseDocumento != '') {
                                        SetErrMDL('#RD_iptClaseDocumento', false);
                                    }
                                    if (data.error.RD_iptTipoDocumento !== undefined &&
                                        data
                                        .error.RD_iptTipoDocumento != '') {
                                        SetErrMDL('#RD_iptTipoDocumento', false);
                                    }
                                    if (data.error.RD_iptTipoMotivo !== undefined &&
                                        data.error
                                        .RD_iptTipoMotivo != '') {
                                        SetErrMDL('#RD_iptTipoMotivo', false);
                                    }
                                    if (data.error.RD_iptFechaRecepcion !== undefined &&
                                        data
                                        .error.RD_iptFechaRecepcion != '') {
                                        SetErrMDL('#RD_iptFechaRecepcion', true, true);
                                    }
                                    if (data.error.RD_iptNumeroIdentidadRemitente !==
                                        undefined && data.error
                                        .RD_iptNumeroIdentidadRemitente != '') {
                                        SetErrMDL('#RD_iptNumeroIdentidadRemitente',
                                            false);
                                    }
                                    if (data.error.RD_iptSerieDocumento !== undefined &&
                                        data
                                        .error.RD_iptSerieDocumento != '') {
                                        SetErrMDL('#RD_iptSerieDocumento', false);
                                    }
                                    if (data.error.RD_iptNumeroDocumento !==
                                        undefined && data
                                        .error.RD_iptNumeroDocumento != '') {
                                        SetErrMDL('#RD_iptNumeroDocumento', false);
                                    }
                                    if (data.error.RD_iptNumeroSuministroDocumento !==
                                        undefined && data.error
                                        .RD_iptNumeroSuministroDocumento != '') {
                                        SetErrMDL('#RD_iptNumeroSuministroDocumento',
                                            false);
                                    }
                                    if (data.error.RD_iptNumeroReciboDocumento !==
                                        undefined &&
                                        data.error.RD_iptNumeroReciboDocumento != '') {
                                        SetErrMDL('#RD_iptNumeroReciboDocumento',
                                            false);
                                    }
                                    if (data.error.RD_iptFechaEmision !== undefined &&
                                        data
                                        .error.RD_iptFechaEmision != '') {
                                        SetErrMDL('#RD_iptFechaEmision', true, true);
                                    }
                                    if (data.error.RD_iptFechaVencimiento !==
                                        undefined && data
                                        .error.RD_iptFechaVencimiento != '') {
                                        SetErrMDL('#RD_iptFechaVencimiento', true,
                                            true);
                                    }
                                    if (data.error.RD_ipPeriodoFacturacionDocumento !==
                                        undefined && data.error
                                        .RD_ipPeriodoFacturacionDocumento != '') {
                                        SetErrMDL('#RD_ipPeriodoFacturacionDocumento',
                                            false);
                                    }
                                    if (data.error.RD_iptReferencia !== undefined &&
                                        data.error
                                        .RD_iptReferencia != '') {
                                        SetErrMDL('#RD_iptReferencia', false);
                                    }
                                    if (data.error.RD_iptTipoMoneda !== undefined &&
                                        data.error
                                        .RD_iptTipoMoneda != '') {
                                        SetErrMDL('#RD_iptTipoMoneda', false);
                                    }
                                    if (data.error.RD_iptImporte !== undefined && data
                                        .error
                                        .RD_iptImporte != '') {
                                        SetErrMDL('#RD_iptImporte', false);
                                    }
                                    if (data.error.RD_iptTipoPago !== undefined && data
                                        .error
                                        .RD_iptTipoPago != '') {
                                        SetErrMDL('#RD_iptTipoPago', false);
                                    }
                                    if (data.error.RD_iptFormaPago !== undefined && data
                                        .error
                                        .RD_iptFormaPago != '') {
                                        SetErrMDL('#RD_iptFormaPago', false);
                                    }
                                    if (data.error.error_semana_programacion !==
                                        undefined &&
                                        data.error.error_semana_programacion != '') {
                                        alert(data.error.error_semana_programacion);
                                    }
                                    if (data.error.RD_iptEstadoDocumento !==
                                        undefined && data
                                        .error.RD_iptEstadoDocumento != '') {
                                        SetErrMDL('#RD_iptEstadoDocumento', false);
                                    }
                                    if (data.error.RD_iptContiene !== undefined && data
                                        .error
                                        .RD_iptContiene != '') {
                                        SetErrMDL('#RD_iptContiene', false);
                                    }
                                    if (data.error.RD_iptObservacion !== undefined &&
                                        data.error
                                        .RD_iptObservacion != '') {
                                        SetErrMDL('#RD_iptObservacion', false);
                                    }
                                    if (data.error.listaDocumentoDetalle !==
                                        undefined && data
                                        .error.listaDocumentoDetalle != '') {
                                        alert(data.error.listaDocumentoDetalle);
                                    }
                                    if (data.error.error_falta_archivo !== undefined &&
                                        data
                                        .error.error_falta_archivo != '') {
                                        alert(data.error.error_falta_archivo);
                                    }
                                    if (data.error.error_documento_existente !==
                                        undefined &&
                                        data.error.error_documento_existente != '') {
                                        alert(data.error.error_documento_existente);
                                    }
                                } else if (data.status == 2) {
                                    dataSourceListadoFondoDetalle.read();
                                }
                            }
                        },
                        success: function() {
                            UpdateMDL();
                        }
                    },
                    botones: {
                        aceptar: {
                            idAceptar: '#BP_btnDialogPromptXlargeActualizar',
                            texto: 'Registrar',
                            visible: true
                        },
                        cancelar: {
                            idCancelar: '#BP_btnDialogPromptXlargeCancelar',
                            texto: 'Cerrar'
                        }
                    }
                });

            });

            $('.MF_linkVistaPreviaXml').click(function(e) {
                e.preventDefault();

                var _idDocumento = $(this).data('iddocumento');

                MainDialog({
                    tipo: 'prompt',
                    titulo: 'Vista previa del documento',
                    tipoContenido: 'ajax',
                    idDialog: '#BP_DialogPromptXlarge',
                    contenido: {
                        url: '/documentos/wsg/procesos-registro-documento/vista-previa-documento-guardado/',
                        datos: {idDocumento: _idDocumento},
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

            $('.MF_linkVerDocumento').click(function(e) {
                e.preventDefault();

                var _idDocumento = $(this).data('iddocumento');

                MainDialog({
                    tipo: 'prompt',
                    titulo: 'Gestionar sustento',
                    tipoContenido: 'ajax',
                    idDialog: '#BP_DialogPromptXlarge',
                    contenido: {
                        url: '/documentos/wsg/procesos-listado-documento/contenido-ver-documento',
                        datos: {idDocumento: _idDocumento},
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
                            idCancelar: '#BP_btnDialogPromptXlargeCancelar',
                            texto: 'Cerrar'
                        }
                    }
                });
            });

            $('.MF_linkTermineSustentar').click(function(e) {
                e.preventDefault();

                var _idItem = $(this).data('iditem');

                MainDialog({
                    tipo: 'confirm',
                    titulo: 'Precaución!',
                    contenido: 'Luego de estar acción ya no podrá hacer mas subdivisiones del item. ¿Desea continuar?',
                    idDialog: '#BP_DialogConfirm',
                    botones: {
                        aceptar: {
                            idAceptar: '#BP_btnDialogConfirmar',
                            visible: true,
                            click: function() {
                                $.ajax({
                                    method: 'POST',
                                    url: '/fondos/wsg/procesos-modificar-fondo/termine-sustentar-item-fondo/',
                                    data: {idItem: _idItem}
                                }).done(function(jsn) {
                                    dataSourceListadoFondoDetalle.read();
                                });
                            }
                        },
                        cancelar: {
                            idCancelar: '#BP_btnDialogCancelar'
                        }
                    }
                });
            });

            $('.MF_linkBuscarSustento').click(function(e) {
                e.preventDefault();
                var _idItem = $(this).data('iditem');

                MainDialog({
                    tipo: 'prompt',
                    titulo: 'Buscar sustento',
                    tipoContenido: 'ajax',
                    idDialog: '#BP_DialogPromptXlarge',
                    contenido: {
                        url: '/fondos/wsg/procesos-modificar-fondo/contenido-buscar-sustento',
                        datos: {idItem: _idItem},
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
                            idCancelar: '#BP_btnDialogPromptXlargeCancelar',
                            texto: 'Cerrar'
                        }
                    }
                });
            });

            $('.MF_linkQuitarSustento').click(function(e) {
                e.preventDefault();
                var _idDocumento = $(this).data('iddocumento');

                MainDialog({
                    tipo: 'confirm',
                    titulo: 'Precaución!',
                    contenido: 'Está por quitar el sustento ¿Desea continuar?',
                    idDialog: '#BP_DialogConfirm',
                    botones: {
                        aceptar: {
                            idAceptar: '#BP_btnDialogConfirmar',
                            visible: true,
                            click: function() {
                                $.ajax({
                                    method: 'POST',
                                    url: '/fondos/wsg/procesos-modificar-fondo/quitar-sustento/',
                                    data: {idDocumento: _idDocumento}
                                }).done(function(jsn) {
                                    dataSourceListadoFondoDetalle.read();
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

    {% if rsFondo['fon_nuevo'] != 1 %}
    grid.hideColumn("es_padre");
    {% endif %}

    var gridNew = $('#gridListadoFondoSustento').kendoGrid({
        dataSource: dataSourceListadoFondoSustento,
        height: 570,
        sortable: false,
        pageable: {
            refresh: true,
            buttonCount: 5
        },
        columns: [
            { field: "&nbsp;", width: "30px", template: "#= tool #", sortable: false },
            { title: '#', width: '50px', field: 'iddocumento' },
            { title: 'Estado documento', width: '60px', template: "#= tpl_estado_documento #" },
            //{ title: "Estado rendición",  width:'60px', template: "#= tpl_estado_item_rendicion #"},
            {% if esReposicion %}
            //{ title: "Estado documento",  width:'80px', template: "#= tpl_estado_documento #"},
            {% endif %}
            //{ field: "motivo", width: "170px", title: "Descripción del item"},
            { field: "serie_numero", width: "60px", title: "Documento" },
            { field: "monto_documento", width: "60px", title: "Importe" },
            //{ field: "monto_real", width: "60px", title: "M. Real"},
            { field: "tipo_documento", width: "60px", title: "Tipo documento" },
            //{ field: "ruc_proveedor", width: "50px", title: "RUC/DNI"},
            //{ field: "nombre_proveedor", width: "120px", title: "Razón Social"},
            //{ field: "serie_numero", width: "90px", title: "Serie-Numero"}
            //{ title: 'M.R.', width:'30px', template: "#= tpl_motivo_registro #", filterable: false, headerTemplate: '<span title="Motivo de registro">M.R.</span>'},
            //{ title: 'M.C.', width:'30px', template: "#= tpl_motivo_cancelacion #", filterable: false, headerTemplate: '<span title="Motivo de cancelación">N.C.</span>'},
            //{ title: 'T.S.', width:'40px', template: "#= tpl_termino_sustentar #", filterable: false, headerTemplate: '<span title="¿Terminó de sustentar?">T.S.</span>'},
            //{ field: "es_padre", width: "50px", title: "Es padre?"}
        ],
        dataBound: function() {
            UpdateMDL();

            $('.LD_linkEliminarDocumento').click(function(e) {
                e.preventDefault();
                var _idDocumento = $(this).data('iddocumento');

                MainDialog({
                    tipo: 'confirm',
                    titulo: 'Precaución!',
                    contenido: 'Está por quitar el sustento ¿Desea continuar?',
                    idDialog: '#BP_DialogConfirm',
                    botones: {
                        aceptar: {
                            idAceptar: '#BP_btnDialogConfirmar',
                            visible: true,
                            click: function() {
                                $.ajax({
                                    method: 'POST',
                                    url: '/documentos/wsg/procesos-listado-documento/eliminar-documento',
                                    data: {idDocumento: _idDocumento}
                                }).done(function(jsn) {
                                    dataSourceListadoFondoSustento.read();
                                });
                            }
                        },
                        cancelar: {
                            idCancelar: '#BP_btnDialogCancelar'
                        }
                    }
                });
            });

            $('.MF_linkIngresarDocumento').click(function(e) {
                e.preventDefault();
                var _idDocumento = $(this).data('iddocumento');

                MainDialog({
                    tipo: 'confirm',
                    titulo: 'Precaución!',
                    contenido: 'Esta por ingresar el documento. ¿Desea continuar?',
                    idDialog: '#BP_DialogConfirm',
                    botones: {
                        aceptar: {
                            idAceptar: '#BP_btnDialogConfirmar',
                            visible: true,
                            click: function() {
                                $.ajax({
                                    method: 'POST',
                                    url: '/documentos/wsg/procesos-listado-documento/ingresar-documento',
                                    data: {
                                        idDocumento: _idDocumento
                                    }
                                }).done(function(jsn) {
                                    location.reload();
                                });
                            }
                        },
                        cancelar: {
                            idCancelar: '#BP_btnDialogCancelar'
                        }
                    }
                });
            });
        },
    }).data('kendoGrid');

    function listaSubItemsFondoDetalle(e) {
        mainDataSourceSubItemsFondoDetalle = new kendo.data.DataSource({
            transport: {
                read: {
                    url: "/fondos/wsg/procesos-modificar-fondo/listado-sub-items-fondo-detalle/",
                    dataType: "jsonp",
                    type: 'post',
                    data: {idFondoDetalle: e.data.idfondodetalle}
                }
            },
            pageSize: 150,
            schema: {
                data: 'data'
            }
        });

        $("<div/>").appendTo(e.detailCell).kendoGrid({
            dataSource: mainDataSourceSubItemsFondoDetalle,
            sortable: false,
            scrollable: false,
            autoBind: true,
            columns: [
                { field: "", width: "50px", template: "#= tool #", sortable: false },
                { title: 'Estado item fondo', width: '60px', template: "#= tpl_estado_item_fondo #" },
                {
                    title: "Estado item rendición",
                    width: '60px',
                    template: "#= tpl_estado_item_rendicion #"
                },
                { field: "motivo", width: "240px", title: "Descripción del item" },
                { field: "monto_estimado", width: "50px", title: "Monto Estimado" },
                { field: "monto_real", width: "50px", title: "Monto Real" },
                { field: "tipo_documento", width: "60px", title: "Sustento item" },
                {
                    title: 'M.R.',
                    width: '30px',
                    template: "#= tpl_motivo_registro #",
                    filterable: false,
                    headerTemplate: '<span title="Motivo de registro">M.R.</span>'
                },
                {
                    title: 'M.C.',
                    width: '30px',
                    template: "#= tpl_motivo_cancelacion #",
                    filterable: false,
                    headerTemplate: '<span title="Motivo de cancelación">N.C.</span>'
                },
            ],
            dataBound: function() {
                UpdateMDL();

                $('.MF_linkQuitarItem').click(function(e) {
                    e.preventDefault();

                    _idItem = $(this).data('iditem');
                    _dataPost = {idItem: _idItem};

                    MainDialog({
                        tipo: 'confirm',
                        titulo: 'Advertencia!',
                        contenido: '¿Desea eliminar el sub item?.',
                        idDialog: '#BP_DialogConfirm',
                        botones: {
                            aceptar: {
                                idAceptar: '#BP_btnDialogConfirmar',
                                visible: true,
                                click: function() {
                                    $.ajax({
                                        method: 'POST',
                                        url: '/fondos/wsg/procesos-modificar-fondo/eliminar-item-fondo',
                                        data: _dataPost
                                    }).done(function(jsn) {
                                        dataSourceListadoFondoDetalle.read();
                                    });
                                }
                            },
                            cancelar: {
                                idCancelar: '#BP_btnDialogCancelar'
                            }
                        }
                    });
                });

                $('.MF_linkAdjuntarDocumento').click(function(e) {
                    e.preventDefault();
                    var _idItem = $(this).data('iditem');
                    var _fondoIdSemanaProgramacionItem = $(this).data(
                        'fondoidsemanaprogramacionitem');

                    MainDialog({
                        tipo: 'prompt',
                        titulo: 'Adjuntar documento',
                        tipoContenido: 'ajax',
                        idDialog: '#BP_DialogPromptXlarge',
                        contenido: {
                            url: '/fondos/wsg/procesos-modificar-fondo/contenido-adjuntar-documento/',
                            datos: {idItem: _idItem, fondoIdSemanaProgramacionItem: _fondoIdSemanaProgramacionItem},
                            frmAjx: {
                                idFrm: '#MF_frmAdjuntarDocumento',
                                success: function(data) {
                                    if (data.status == 1) {
                                        if (data.error.RD_iptEmpresa !== undefined &&
                                            data.error.RD_iptEmpresa != '') {
                                            SetErrMDL('#RD_iptEmpresa', false);
                                        }
                                        if (data.error.RD_iptEmpresaArea !==
                                            undefined && data.error.RD_iptEmpresaArea !=
                                            '') {
                                            SetErrMDL('#RD_iptEmpresaArea', false);
                                        }
                                        if (data.error.RD_iptLocalidad !== undefined &&
                                            data.error.RD_iptLocalidad != '') {
                                            SetErrMDL('#RD_iptLocalidad', false);
                                        }
                                        if (data.error.RD_iptClaseDocumento !==
                                            undefined && data.error
                                            .RD_iptClaseDocumento != '') {
                                            SetErrMDL('#RD_iptClaseDocumento', false);
                                        }
                                        if (data.error.RD_iptTipoDocumento !==
                                            undefined && data.error
                                            .RD_iptTipoDocumento != '') {
                                            SetErrMDL('#RD_iptTipoDocumento', false);
                                        }
                                        if (data.error.RD_iptTipoMotivo !== undefined &&
                                            data.error.RD_iptTipoMotivo != '') {
                                            SetErrMDL('#RD_iptTipoMotivo', false);
                                        }
                                        if (data.error.RD_iptFechaRecepcion !==
                                            undefined && data.error
                                            .RD_iptFechaRecepcion != '') {
                                            SetErrMDL('#RD_iptFechaRecepcion', true,
                                                true);
                                        }
                                        if (data.error
                                            .RD_iptNumeroIdentidadRemitente !==
                                            undefined && data.error
                                            .RD_iptNumeroIdentidadRemitente != '') {
                                            SetErrMDL('#RD_iptNumeroIdentidadRemitente',
                                                false);
                                        }
                                        if (data.error.RD_iptSerieDocumento !==
                                            undefined && data.error
                                            .RD_iptSerieDocumento != '') {
                                            SetErrMDL('#RD_iptSerieDocumento', false);
                                        }
                                        if (data.error.RD_iptNumeroDocumento !==
                                            undefined && data.error
                                            .RD_iptNumeroDocumento != '') {
                                            SetErrMDL('#RD_iptNumeroDocumento', false);
                                        }
                                        if (data.error
                                            .RD_iptNumeroSuministroDocumento !==
                                            undefined && data.error
                                            .RD_iptNumeroSuministroDocumento != '') {
                                            SetErrMDL(
                                                '#RD_iptNumeroSuministroDocumento',
                                                false);
                                        }
                                        if (data.error.RD_iptNumeroReciboDocumento !==
                                            undefined && data.error
                                            .RD_iptNumeroReciboDocumento != '') {
                                            SetErrMDL('#RD_iptNumeroReciboDocumento',
                                                false);
                                        }
                                        if (data.error.RD_iptFechaEmision !==
                                            undefined && data.error
                                            .RD_iptFechaEmision != '') {
                                            SetErrMDL('#RD_iptFechaEmision', true,
                                                true);
                                        }
                                        if (data.error.RD_iptFechaVencimiento !==
                                            undefined && data.error
                                            .RD_iptFechaVencimiento != '') {
                                            SetErrMDL('#RD_iptFechaVencimiento', true,
                                                true);
                                        }
                                        if (data.error
                                            .RD_ipPeriodoFacturacionDocumento !==
                                            undefined && data.error
                                            .RD_ipPeriodoFacturacionDocumento != '') {
                                            SetErrMDL(
                                                '#RD_ipPeriodoFacturacionDocumento',
                                                false);
                                        }
                                        if (data.error.RD_iptReferencia !== undefined &&
                                            data.error.RD_iptReferencia != '') {
                                            SetErrMDL('#RD_iptReferencia', false);
                                        }
                                        if (data.error.RD_iptTipoMoneda !== undefined &&
                                            data.error.RD_iptTipoMoneda != '') {
                                            SetErrMDL('#RD_iptTipoMoneda', false);
                                        }
                                        if (data.error.RD_iptImporte !== undefined &&
                                            data.error.RD_iptImporte != '') {
                                            SetErrMDL('#RD_iptImporte', false);
                                        }
                                        if (data.error.RD_iptTipoPago !== undefined &&
                                            data.error.RD_iptTipoPago != '') {
                                            SetErrMDL('#RD_iptTipoPago', false);
                                        }
                                        if (data.error.RD_iptFormaPago !== undefined &&
                                            data.error.RD_iptFormaPago != '') {
                                            SetErrMDL('#RD_iptFormaPago', false);
                                        }
                                        if (data.error.error_semana_programacion !==
                                            undefined && data.error
                                            .error_semana_programacion != '') {
                                            alert(data.error.error_semana_programacion);
                                        }
                                        if (data.error.RD_iptEstadoDocumento !==
                                            undefined && data.error
                                            .RD_iptEstadoDocumento != '') {
                                            SetErrMDL('#RD_iptEstadoDocumento', false);
                                        }
                                        if (data.error.RD_iptContiene !== undefined &&
                                            data.error.RD_iptContiene != '') {
                                            SetErrMDL('#RD_iptContiene', false);
                                        }
                                        if (data.error.RD_iptObservacion !==
                                            undefined && data.error.RD_iptObservacion !=
                                            '') {
                                            SetErrMDL('#RD_iptObservacion', false);
                                        }
                                        if (data.error.listaDocumentoDetalle !==
                                            undefined && data.error
                                            .listaDocumentoDetalle != '') {
                                            alert(data.error.listaDocumentoDetalle);
                                        }
                                    } else if (data.status == 2) {
                                        dataSourceListadoFondoDetalle.read();
                                    }
                                }
                            },
                            success: function() {
                                UpdateMDL();
                            }
                        },
                        botones: {
                            aceptar: {
                                idAceptar: '#BP_btnDialogPromptXlargeActualizar',
                                texto: 'Registrar',
                                visible: true
                            },
                            cancelar: {
                                idCancelar: '#BP_btnDialogPromptXlargeCancelar',
                                texto: 'Cerrar'
                            }
                        }
                    });
                });

                $('.MF_linkCancelarItem').click(function(e) {
                    e.preventDefault();
                    _idItem = $(this).data('iditem');

                    MainDialog({
                        tipo: 'prompt',
                        titulo: 'Cancelar item',
                        tipoContenido: 'ajax',
                        idDialog: '#BP_DialogPromptMedium',
                        contenido: {
                            url: '/fondos/wsg/procesos-modificar-fondo/contenido-cancelar-item-modificar-fondo/',
                            datos: {idItem: _idItem},
                            frmAjx: {
                                idFrm: '#MF_frmModificarFondoCancelarItem',
                                success: function(data) {
                                    if (data.status == 1) {
                                        if (data.error.MF_iptMotivoCancelacion !==
                                            undefined && data.error
                                            .MF_iptMotivoCancelacion != '') {
                                            SetErrMDL('#MF_iptMotivoCancelacion',
                                                false);
                                        }
                                    } else if (data.status == 2) {
                                        dataSourceListadoFondoDetalle.read();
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

                $('.MF_linkVerDocumento').click(function(e) {
                    e.preventDefault();
                    var _idDocumento = $(this).data('iddocumento');

                    MainDialog({
                        tipo: 'prompt',
                        titulo: 'Ver documento',
                        tipoContenido: 'ajax',
                        idDialog: '#BP_DialogPromptXlarge',
                        contenido: {
                            url: '/documentos/wsg/procesos-listado-documento/contenido-ver-documento',
                            datos: {idDocumento: _idDocumento},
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
                                idCancelar: '#BP_btnDialogPromptXlargeCancelar',
                                texto: 'Cerrar'
                            }
                        }
                    });
                });

                $('.MF_linkVistaPreviaXml').click(function(e) {
                    e.preventDefault();
                    var _idDocumento = $(this).data('iddocumento');

                    MainDialog({
                        tipo: 'prompt',
                        titulo: 'Vista previa del documento',
                        tipoContenido: 'ajax',
                        idDialog: '#BP_DialogPromptXlarge',
                        contenido: {
                            url: '/documentos/wsg/procesos-registro-documento/vista-previa-documento-guardado/',
                            datos: {idDocumento: _idDocumento},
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

                $('.MF_linkBuscarSustento').click(function(e) {
                    e.preventDefault();
                    var _idItem = $(this).data('iditem');

                    MainDialog({
                        tipo: 'prompt',
                        titulo: 'Buscar sustento',
                        tipoContenido: 'ajax',
                        idDialog: '#BP_DialogPromptXlarge',
                        contenido: {
                            url: '/fondos/wsg/procesos-modificar-fondo/contenido-buscar-sustento',
                            datos: {idItem: _idItem},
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
                                idCancelar: '#BP_btnDialogPromptXlargeCancelar',
                                texto: 'Cerrar'
                            }
                        }
                    });
                });

                $('.MF_linkQuitarSustento').click(function(e) {
                    e.preventDefault();
                    var _idDocumento = $(this).data('iddocumento');

                    MainDialog({
                        tipo: 'confirm',
                        titulo: 'Precaución!',
                        contenido: 'Está por quitar el sustento ¿Desea continuar?',
                        idDialog: '#BP_DialogConfirm',
                        botones: {
                            aceptar: {
                                idAceptar: '#BP_btnDialogConfirmar',
                                visible: true,
                                click: function() {
                                    $.ajax({
                                        method: 'POST',
                                        url: '/fondos/wsg/procesos-modificar-fondo/quitar-sustento/',
                                        data: {idDocumento: _idDocumento}
                                    }).done(function(jsn) {
                                        dataSourceListadoFondoDetalle.read();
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
        });
    }

   /* $("#RF_iptArchivoJustificar").kendoUpload({
        async: {
            saveUrl: "/fondos/wsg/procesos-registro-fondo/cargar-justificacion/",
            removeUrl: "/fondos/wsg/procesos-registro-fondo/remover-justificacion/",
            autoUpload: true
        },
        multiple: false,
        showFileList: true,
        localization: {
            select: "Subir justificación"
        },
        dropZone: "#RF_infoiptArchivoJustificar",
        select: function(e) {

        },
        success: function(e) {
            if (e.operation == 'upload') {} else if (e.operation == 'remove') {}
        }
    });
    
    $(".k-dropzone").hide();*/
    
    SubirArchivosTemporales($("#RF_iptArchivoJustificar"), []);

    $('#RF_btnAgregarArchivo').click(function(e) {
        e.preventDefault();
        
      /*  
        let data_file =  $("#RF_iptArchivoJustificar_File").val() + '|' + $("#RF_iptArchivoJustificar_Ext").val() + '|' + $("#RF_iptArchivoJustificar_Name").val();
        
        var _RD_iptArchivo_Array = $('#RF_iptArchivoJustificar_Array').val().split(',');
				
		(_RD_iptArchivo_Array != '') ? _RD_iptArchivo_Array.push(data_file) : _RD_iptArchivo_Array = data_file;
		
		$('#RF_iptArchivoJustificar_Array').val(_RD_iptArchivo_Array);
        
        
        $("#cntArchivosCargados").append('<div class="item"><div class="right floated content"><div class="right floated content"><div class="ui icon buttons"><div class="ui red inverted button" data-tmp="'+$("#RF_iptArchivoJustificar_File").val()+'" onclick="RemoverArchivoTemporal($(this));"><i class="trash icon"></i></div><div class="ui blue inverted button" data-tmp="'+$("#RF_iptArchivoJustificar_File").val()+'" onclick="DescargarArchivoTemporal($(this));"><i class="arrow circle down icon"></i></div></div></div></div><i class="file '+$("#RF_iptArchivoJustificar_Ext").val()+' outline middle aligned icon"></i> <div class="content"><a class="header">'+ $('#RF_iptArchivoJustificar_Name').val() +'</a><div class="description">'+ $("#RF_iptArchivoJustificar_Name").val() +'</div></div></div>');
        
        var _file_input = $("#RF_iptArchivoJustificar").data("kendoUpload");
		
    	_file_input.clearAllFiles();
        */
        	
   
        

      $.ajax({
            method: 'POST',
            url: '/fondos/wsg/procesos-modificar-fondo/agregar-justificacion-modificar',
            data: {
                idFondo: {{rsFondo['fon_id']}},
                file_file: $("#RF_iptArchivoJustificar_File").val(),
                file_name: $("#RF_iptArchivoJustificar_Name").val(),
                file_ext: $("#RF_iptArchivoJustificar_Ext").val()
            }
        }).done(function(jsn) {
            if (jsn.status == 1) {
                console.log(jsn.error);
                if (jsn.error.error_falta_archivo !== undefined && jsn.error.error_falta_archivo !=
                    '') {
                    alert(jsn.error.error_falta_archivo);
                }
            } else if (jsn.status == 2) {
            	$("#RF_iptArchivoJustificar_File").val('');
            	$("#RF_iptArchivoJustificar_Name").val('');
            	$("#RF_iptArchivoJustificar_Ext").val('');
            	
            	
            	$("#cntArchivosCargados").append('<div class="item" id="'+jsn.id+'"><div class="right floated content"><div class="right floated content"><div class="ui icon buttons"><div class="ui red inverted button RD_btnBorrarArchivo" data-idarchivo="'+jsn.id+'"><i class="trash icon"></i></div><a class="ui blue inverted button" href="/svc/get-file/fondos-archivo_'+jsn.id+'.'+jsn.data.far_extension+'" data-nombrearchivo="'+jsn.data.far_nombre+'" target="_blank"><i class="arrow circle down icon"></i></a></div>'+
            	'</div></div><i class="file '+ jsn.data.far_extension+' outline middle aligned icon"></i> <div class="content"><a class="header">'+jsn.data.far_nombre+'</a><div class="description">'+jsn.data.far_nombre+'</div></div></div>');
            	
            	var _file_input = $("#RF_iptArchivoJustificar").data("kendoUpload");
		
    			_file_input.clearAllFiles();
        
                //$("#cntArchivosCargados").empty();

               /* $('#cntArchivosCargados').load(
                    '/fondos/wsg/procesos-registro-fondo/cargar-lista-archivos-guardados', {
                        idfondo: {{rsFondo['fon_id']}}
                    },
                    function(response, status, xhr) {
                        if (status == 'success') {
                            UpdateMDL();
                        }
                    });*/
            }
        });
    });

    $(document).on('click', '.RD_btnBorrarArchivo', function(e) {
        e.preventDefault();
        var _idarchivo = $(this).data('idarchivo');
        MainDialog({
            tipo: 'confirm',
            titulo: '¡Confirmar!',
            contenido: 'Esta por eliminar el archivo. ¿Desea procesar la acción?',
            idDialog: '#BP_DialogConfirm',
            botones: {
                aceptar: {
                    idAceptar: '#BP_btnDialogConfirmar',
                    click: function() {
                        $.ajax({
                            method: 'POST',
                            url: '/fondos/wsg/procesos-registro-fondo/quitar-justificacion',
                            data: {
                                idArchivo: _idarchivo
                            }
                        }).done(function(jsn) {
                            console.log(jsn);
                            if (jsn.status == 1) {
                                if (jsn.error.eliminar_error !== undefined && jsn.error
                                    .eliminar_error != '') {
                                    alert(jsn.error.eliminar_error);
                                }
                            } else if (jsn.status == 2) {
                                console.log("debe cargar el nuevo listado");
                                //$('#cntArchivosCargados').load('/fondos/wsg/procesos-registro-fondo/cargar-lista-archivos-guardados', {idfondo: {{rsFondo['fon_id']}}});
                                
                                $("#cntArchivosCargados #"+_idarchivo).empty();
                            }
                        });
                    }
                },
                cancelar: {
                    idCancelar: '#BP_btnDialogCancelar'
                }
            }
        });
    });

    var startPage = function() {
        {% if esReposicion %}
        SetDsblMDL('#MF_iptPeriodoSemanaEdit', false);
        {% endif %}

        {% if rsFondo['fon_fot_id'] == 1 %}
        SetDsblMDL('#MF_iptMotivoCabeceraEdit', false);
        {% endif %}

        var _idFondo = {{rsFondo['fon_id']}};

        $('input[name="MF_iptTipoSolicitudFondoEdit"]').click(function(e) {
            var _tipoSolicitud = $(this).val();

            if (_tipoSolicitud == 1) { // Programado
                // Resetea el contador a 0
                $("#contador").html(0);
                // Resetea los campos
                RtrMDL('#MF_iptMotivoCabeceraEdit');
                RtrMDL('#MF_iptPrioridadEdit-1');
                RtrMDL('#MF_iptPrioridadEdit-2');
                // Desabilita los campos
                SetDsblMDL('#MF_iptPrioridadEdit-1', false);
                SetDsblMDL('#MF_iptPrioridadEdit-2', false);
                SetDsblMDL('#MF_iptMotivoCabeceraEdit', false);
                // Habilita el campo
                ClsDsblMDL('#MF_iptPeriodoSemanaEdit', false);
            } else { // Inmediato
                // Habilita los campos
                ClsDsblMDL('#MF_iptPrioridadEdit-1', false);
                ClsDsblMDL('#MF_iptPrioridadEdit-2', false);

                $('input[name="MF_iptPrioridadEdit"]').click(function(e) {
                    // Habilita el campo
                    ClsDsblMDL('#MF_iptMotivoCabeceraEdit', false);
                    // Desabilita el campo
                    SetDsblMDL('#MF_iptPeriodoSemanaEdit', false);
                    // Código para el contador de caracteres
                    $(document).on('keyup', function(e) {
                        var contador = $("#MF_iptMotivoCabeceraEdit").val().length;
                        $("#contador").html(contador);
                    });

                });
            }
        });

        $('#RF_btnAgregarDocumento').click(function(e) {
            e.preventDefault();
            var _MF_iptIdFondo = $('#MF_iptIdFondo').val();
            var _MF_iptMotivo = $('#MF_iptMotivo').val();
            MainDialog({
                tipo: 'prompt',
                titulo: 'Adjuntar documento',
                tipoContenido: 'ajax',
                idDialog: '#BP_DialogPromptXlarge',
                contenido: {
                    url: '/fondos/wsg/procesos-modificar-fondo/contenido-modificar-fondo-agregar-documento-reposicion/',
                    datos: {
                        idFondo: _MF_iptIdFondo,
                        motivo: _MF_iptMotivo,
                    },
                    frmAjx: {
                        idFrm: '#MF_frmAgregarDocumentoReposicion',
                        success: function(data) {
                            if (data.status == 1) {
                                /* if (data.error.RD_iptEmpresa !== undefined && data.error.RD_iptEmpresa != '') {
                                    SetErrMDL('#RD_iptEmpresa', false);
                                }
                                if (data.error.RD_iptEmpresaArea !== undefined && data.error.RD_iptEmpresaArea != '') {
                                    SetErrMDL('#RD_iptEmpresaArea', false);
                                }
                                if (data.error.RD_iptLocalidad !== undefined && data.error.RD_iptLocalidad != '') {
                                    SetErrMDL('#RD_iptLocalidad', false);
                                }
                                if (data.error.RD_iptClaseDocumento !== undefined && data.error.RD_iptClaseDocumento != '') {
                                    SetErrMDL('#RD_iptClaseDocumento', false);
                                }
                                if (data.error.RD_iptTipoDocumento !== undefined && data.error.RD_iptTipoDocumento != '') {
                                    SetErrMDL('#RD_iptTipoDocumento', false);
                                }
                                if (data.error.RD_iptTipoMotivo !== undefined && data.error.RD_iptTipoMotivo != '') {
                                    SetErrMDL('#RD_iptTipoMotivo', false);
                                }
                                if (data.error.RD_iptFechaRecepcion !== undefined && data.error.RD_iptFechaRecepcion != '') {
                                    SetErrMDL('#RD_iptFechaRecepcion', true, true);
                                }
                                if (data.error.RD_iptNumeroIdentidadRemitente !== undefined && data.error.RD_iptNumeroIdentidadRemitente != '') {
                                    SetErrMDL('#RD_iptNumeroIdentidadRemitente', false);
                                }
                                if (data.error.RD_iptSerieDocumento !== undefined && data.error.RD_iptSerieDocumento != '') {
                                    SetErrMDL('#RD_iptSerieDocumento', false);
                                }
                                if (data.error.RD_iptNumeroDocumento !== undefined && data.error.RD_iptNumeroDocumento != '') {
                                    SetErrMDL('#RD_iptNumeroDocumento', false);
                                }
                                if (data.error.RD_iptNumeroSuministroDocumento !== undefined && data.error.RD_iptNumeroSuministroDocumento != '') {
                                    SetErrMDL('#RD_iptNumeroSuministroDocumento', false);
                                }
                                if (data.error.RD_iptNumeroReciboDocumento !== undefined && data.error.RD_iptNumeroReciboDocumento != '') {
                                    SetErrMDL('#RD_iptNumeroReciboDocumento', false);
                                }
                                if (data.error.RD_iptFechaEmision !== undefined && data.error.RD_iptFechaEmision != '') {
                                    SetErrMDL('#RD_iptFechaEmision', true, true);
                                }
                                if (data.error.RD_iptFechaVencimiento !== undefined && data.error.RD_iptFechaVencimiento != '') {
                                    SetErrMDL('#RD_iptFechaVencimiento', true, true);
                                }
                                if (data.error.RD_iptFechaVencimientoOrden !== undefined && data.error.RD_iptFechaVencimientoOrden != '') {
                                    SetErrMDL('#RD_iptFechaVencimientoOrden', true, true);
                                }
                                if (data.error.RD_ipPeriodoFacturacionDocumento !== undefined && data.error.RD_ipPeriodoFacturacionDocumento != '') {
                                    SetErrMDL('#RD_ipPeriodoFacturacionDocumento', false);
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
                                if (data.error.error_semana_programacion !== undefined && data.error.error_semana_programacion != '') {
                                    alert(data.error.error_semana_programacion);
                                }
                                if (data.error.RD_iptEstadoDocumento !== undefined && data.error.RD_iptEstadoDocumento != '') {
                                    SetErrMDL('#RD_iptEstadoDocumento', false);
                                }
                                if (data.error.RD_iptContiene !== undefined && data.error.RD_iptContiene != '') {
                                    SetErrMDL('#RD_iptContiene', false);
                                }
                                if (data.error.RD_iptObservacion !== undefined && data.error.RD_iptObservacion != '') {
                                    SetErrMDL('#RD_iptObservacion', false);
                                }
                                if (data.error.listaDocumentoDetalle !== undefined && data.error.listaDocumentoDetalle != '') {
                                    alert(data.error.listaDocumentoDetalle);
                                }
                                if (data.error.error_falta_archivo !== undefined && data.error.error_falta_archivo != '') {
                                    alert(data.error.error_falta_archivo);
                                }
                                if (data.error.error_documento_existente !== undefined && data.error.error_documento_existente != '') {
                                    alert(data.error.error_documento_existente);
                                } */
                            } else if (data.status == 2) {
                                dataSourceListadoFondoDetalle.read();
                                /* dataSourceListadoFondoReposicionDetalle.read(); */
                                RtrMDL('#RF_iptMotivo');
                            }
                        }
                    },
                    success: function() {
                        UpdateMDL();
                    }
                },
                botones: {
                    aceptar: {
                        idAceptar: '#BP_btnDialogPromptXlargeActualizar',
                        texto: 'Registrar',
                        visible: true
                    },
                    cancelar: {
                        idCancelar: '#BP_btnDialogPromptXlargeCancelar',
                        texto: 'Cerrar'
                    }
                }
            });
        });

        $('#RF_btnAgregarItem').click(function(e) {
            e.preventDefault();

            var _MF_iptIdFondo = $('#MF_iptIdFondo').val();
            var _MF_iptMotivo = $('#MF_iptMotivo').val();
            var _MF_iptMotivoRegistro = $('#MF_iptMotivoRegistro').val();
            var _MF_iptMontoEstimado = $('#MF_iptMontoEstimado').val();

            $.ajax({
                method: 'POST',
                url: '/fondos/wsg/procesos-modificar-fondo/agregar-item-fondo-modificar-fondo',
                data: {
                    MF_iptIdFondo: _MF_iptIdFondo,
                    MF_iptMotivo: _MF_iptMotivo,
                    MF_iptMotivoRegistro: _MF_iptMotivoRegistro,
                    MF_iptMontoEstimado: _MF_iptMontoEstimado
                }
            }).done(function(jsn) {
                var rsp = $.parseJSON(jsn);
                if (rsp.status == 1) {
                    if (rsp.error.MF_iptMotivo !== undefined && rsp.error.MF_iptMotivo != '') {
                        SetErrMDL('#MF_iptMotivo', false);
                    }
                    if (rsp.error.MF_iptMontoEstimado !== undefined && rsp.error
                        .MF_iptMontoEstimado != '') {
                        SetErrMDL('#MF_iptMontoEstimado', false);
                    }
                    if (rsp.error.MF_iptMotivoRegistro !== undefined && rsp.error
                        .MF_iptMotivoRegistro != '') {
                        SetErrMDL('#MF_iptMotivoRegistro', false);
                    }
                    if (rsp.error.error_valor_ingresado !== undefined && rsp.error
                        .error_valor_ingresado != '') {
                        alert(rsp.error.error_valor_ingresado);
                    }
                } else if (rsp.status == 2) {
                    var dataMsjAgregarItem = {message: 'El item ha sido Agregado correctamente!'};
                    var mainSnackBarContainer = document.querySelector('#BP_MainSnackBar');

                    mainSnackBarContainer.MaterialSnackbar.showSnackbar(dataMsjAgregarItem);

                    RtrMDL('#MF_iptMotivo', false);
                    RtrMDL('#MF_iptMontoEstimado', false);
                    RtrMDL('#MF_iptMotivoRegistro', false);

                    dataSourceListadoFondoDetalle.read();
                }
            });
        });

        $('#RF_frmModificarFondo').ajaxForm({
            dataType: 'json',
            success: function(data) {
                if (data.status == 1) {
                    if (data.error.MF_iptPrioridadEdit !== undefined && data.error
                        .MF_iptPrioridadEdit != '') {
                        alert('Ingrese una prioridad');
                    }
                    if (data.error.MF_iptMotivoCabeceraEdit !== undefined && data.error
                        .MF_iptMotivoCabeceraEdit != '') {
                        SetErrMDL('#MF_iptMotivoCabeceraEdit', false);
                    }
                    if (data.error.MF_iptMotivoCabeceraEdit_2 !== undefined && data.error
                        .MF_iptMotivoCabeceraEdit_2 != '') {
                        SetErrMDL('#MF_iptMotivoCabeceraEdit', false);
                    }
                    if (data.error.MF_iptLocalidadEdit !== undefined && data.error
                        .MF_iptLocalidadEdit != '') {
                        SetErrMDL('#MF_iptLocalidadEdit', false);
                    }
                    if (data.error.MF_iptEmpresaAreaEdit !== undefined && data.error
                        .MF_iptEmpresaAreaEdit != '') {
                        SetErrMDL('#MF_iptEmpresaAreaEdit', false);
                    }
                    if (data.error.MF_iptPeriodoSemanaEdit !== undefined && data.error
                        .MF_iptPeriodoSemanaEdit != '') {
                        SetErrMDL('#MF_iptPeriodoSemanaEdit', false);
                    }
                    if (data.error.error_semana_programacion !== undefined && data.error
                        .error_semana_programacion != '') {
                        alert(data.error.error_semana_programacion);
                    }
                    if (data.error.MF_iptTipoPagoEdit !== undefined && data.error.MF_iptTipoPagoEdit !=
                        '') {
                        SetErrMDL('#MF_iptTipoPagoEdit', false);
                    }
                    if (data.error.MF_iptFormaPagoEdit !== undefined && data.error
                        .MF_iptFormaPagoEdit != '') {
                        SetErrMDL('#MF_iptFormaPagoEdit', false);
                    }
                    if (data.error.MF_iptTipoMonedaEdit !== undefined && data.error
                        .MF_iptTipoMonedaEdit != '') {
                        SetErrMDL('#MF_iptTipoMonedaEdit', false);
                    }
                }
                if (data.status == 2) {
                    location.href = '/#fondos/ver-fondo/' + _idFondo;
                }
            }
        });

        $('#RF_btnVolverListadoFondos').click(function(e) {
            e.preventDefault();
            //location.href = '/#fondos/listado-fondos';
            location.href = '/#fondos/ver-fondo/{{rsFondo['fon_id']}}';
        });

        $('#RF_btnAgregarDocumentoSustento').click(function(e) {
            e.preventDefault();
            MainDialog({
                tipo: 'prompt',
                titulo: 'Adjuntar documento',
                tipoContenido: 'ajax',
                idDialog: '#BP_DialogPromptXlarge',
                contenido: {
                    url: '/fondos/wsg/procesos-modificar-fondo/contenido-adjuntar-documento/',
                    datos: {
                        idFondo: '{{rsFondo['fon_id']}}',
                    },
                    frmAjx: {
                        idFrm: '#MF_frmAdjuntarDocumento',
                        success: function(data) {
                            if (data.status == 2) {
                                dataSourceListadoFondoSustento.read();
                                $.ajax({
                                    method: 'POST',
                                    url: '/fondos/wsg/procesos-modificar-fondo/cantidad-documentos',
                                    data: {
                                        idFondo: '{{rsFondo['fon_id']}}',
                                    }
                                }).done(function(jsn) {
                                    if (jsn.status == 2) { //Mostrar botones
                                        $('#RF_btnIngresarDocumentoSustento').fadeIn();
                                        $('#RF_btnTerminarSustentar').fadeIn();

                                    } else { //Ocultar botones
                                        $('#RF_btnIngresarDocumentoSustento').fadeOut();
                                        $('#RF_btnTerminarSustentar').fadeOut();
                                    }
                                });
                            } else if (data.status == 1) {
                                if (data.error.RD_iptClaseDocumento !== undefined && data.error
                                    .RD_iptClaseDocumento != '') {
                                    SetErrMDL('#RD_iptClaseDocumento', false);
                                }
                                if (data.error.RD_iptTipoDocumento !== undefined && data.error
                                    .RD_iptTipoDocumento != '') {
                                    SetErrMDL('#RD_iptTipoDocumento', false);
                                }
                                if (data.error.RD_iptFechaRecepcion !== undefined && data.error
                                    .RD_iptFechaRecepcion != '') {
                                    SetErrMDL('#RD_iptFechaRecepcion', true, true);
                                }
                                if (data.error.RD_iptEmpresa !== undefined && data.error
                                    .RD_iptEmpresa != '') {
                                    SetErrMDL('#RD_iptEmpresa', false);
                                }
                                if (data.error.RD_iptEmpresaArea !== undefined && data.error
                                    .RD_iptEmpresaArea != '') {
                                    SetErrMDL('#RD_iptEmpresaArea', false);
                                }
                                if (data.error.RD_iptLocalidad !== undefined && data.error
                                    .RD_iptLocalidad != '') {
                                    SetErrMDL('#RD_iptLocalidad', false);
                                }
                                if (data.error.RD_iptTipoMotivo !== undefined && data.error
                                    .RD_iptTipoMotivo != '') {
                                    SetErrMDL('#RD_iptTipoMotivo', false);
                                }
                                if (data.error.RD_iptNumeroIdentidadRemitente !== undefined &&
                                    data.error.RD_iptNumeroIdentidadRemitente != '') {
                                    SetErrMDL('#RD_iptNumeroIdentidadRemitente', false);
                                }
                                if (data.error.RD_iptNombreRemitente !== undefined && data.error
                                    .RD_iptNombreRemitente != '') {
                                    SetErrMDL('#RD_iptNombreRemitente', false);
                                }
                                if (data.error.RD_iptDireccionRemitente !== undefined && data
                                    .error.RD_iptDireccionRemitente != '') {
                                    SetErrMDL('#RD_iptDireccionRemitente', false);
                                }
                                if (data.error.RD_iptEstadoRemitente !== undefined && data.error
                                    .RD_iptEstadoRemitente != '') {
                                    SetErrMDL('#RD_iptEstadoRemitente', false);
                                }
                                if (data.error.RD_iptCondicionRemitente !== undefined && data
                                    .error.RD_iptCondicionRemitente != '') {
                                    SetErrMDL('#RD_iptCondicionRemitente', false);
                                }
                                if (data.error.RD_iptTipoNotaCredito !== undefined && data.error
                                    .RD_iptTipoNotaCredito != '') {
                                    SetErrMDL('#RD_iptTipoNotaCredito', false);
                                }
                                if (data.error.RD_iptTipoNotaDebito !== undefined && data.error
                                    .RD_iptTipoNotaDebito != '') {
                                    SetErrMDL('#RD_iptTipoNotaDebito', false);
                                }
                                if (data.error.RD_iptSerieDocumento !== undefined && data.error
                                    .RD_iptSerieDocumento != '') {
                                    SetErrMDL('#RD_iptSerieDocumento', false);
                                }
                                if (data.error.RD_iptNumeroDocumento !== undefined && data.error
                                    .RD_iptNumeroDocumento != '') {
                                    SetErrMDL('#RD_iptNumeroDocumento', false);
                                }
                                if (data.error.RD_iptNumeroSuministroDocumento !== undefined &&
                                    data.error.RD_iptNumeroSuministroDocumento != '') {
                                    SetErrMDL('#RD_iptNumeroSuministroDocumento', false);
                                }
                                if (data.error.RD_iptNumeroReciboDocumento !== undefined && data
                                    .error.RD_iptNumeroReciboDocumento != '') {
                                    SetErrMDL('#RD_iptNumeroReciboDocumento', false);
                                }
                                if (data.error.RD_iptCodigoCdaDocumento !== undefined && data
                                    .error.RD_iptCodigoCdaDocumento != '') {
                                    SetErrMDL('#RD_iptCodigoCdaDocumento', false);
                                }
                                if (data.error.RD_iptFechaEmision !== undefined && data.error
                                    .RD_iptFechaEmision != '') {
                                    SetErrMDL('#RD_iptFechaEmision', true, true);
                                }
                                if (data.error.RD_iptFechaVencimiento !== undefined && data
                                    .error.RD_iptFechaVencimiento != '') {
                                    SetErrMDL('#RD_iptFechaVencimiento', true, true);
                                }
                                if (data.error.RD_ipPeriodoFacturacionDocumento !== undefined &&
                                    data.error.RD_ipPeriodoFacturacionDocumento != '') {
                                    SetErrMDL('#RD_ipPeriodoFacturacionDocumento', false);
                                }
                                if (data.error.RD_iptCodigoCdaDocumento !== undefined && data
                                    .error.RD_iptCodigoCdaDocumento != '') {
                                    SetErrMDL('#RD_iptCodigoCdaDocumento', false);
                                }
                                if (data.error.RD_iptReferencia !== undefined && data.error
                                    .RD_iptReferencia != '') {
                                    SetErrMDL('#RD_iptReferencia', false);
                                }
                                if (data.error.RD_iptTipoMoneda !== undefined && data.error
                                    .RD_iptTipoMoneda != '') {
                                    SetErrMDL('#RD_iptTipoMoneda', false);
                                }
                                if (data.error.RD_iptImporte !== undefined && data.error
                                    .RD_iptImporte != '') {
                                    SetErrMDL('#RD_iptImporte', false);
                                }
                                if (data.error.RD_iptTipoPago !== undefined && data.error
                                    .RD_iptTipoPago != '') {
                                    SetErrMDL('#RD_iptTipoPago', false);
                                }
                                if (data.error.RD_iptFormaPago !== undefined && data.error
                                    .RD_iptFormaPago != '') {
                                    SetErrMDL('#RD_iptFormaPago', false);
                                }
                                if (data.error.RD_iptPeriodoSemana !== undefined && data.error
                                    .RD_iptPeriodoSemana != '') {
                                    SetErrMDL('#RD_iptPeriodoSemana', false);
                                }
                                if (data.error.error_semana_programacion !== undefined && data
                                    .error.error_semana_programacion != '') {
                                    alert(data.error.error_semana_programacion);
                                }
                                if (data.error.RD_iptEstadoDocumento !== undefined && data.error
                                    .RD_iptEstadoDocumento != '') {
                                    SetErrMDL('#RD_iptEstadoDocumento', false);
                                }
                                if (data.error.RD_iptContiene !== undefined && data.error
                                    .RD_iptContiene != '') {
                                    SetErrMDL('#RD_iptContiene', false);
                                }
                                if (data.error.RD_iptObservacion !== undefined && data.error
                                    .RD_iptObservacion != '') {
                                    SetErrMDL('#RD_iptObservacion', false);
                                }
                                if (data.error.error_falta_archivo !== undefined && data.error
                                    .error_falta_archivo != '') {
                                    alert(data.error.error_falta_archivo);
                                }
                                if (data.error.error_documento_existente !== undefined && data
                                    .error.error_documento_existente != '') {
                                    alert(data.error.error_documento_existente);
                                }
                            }
                        },
                    },
                    success: function() {
                        UpdateMDL();
                    },
                },
                botones: {
                    aceptar: {
                        idAceptar: '#BP_btnDialogPromptXlargeActualizar',
                        visible: true,
                        texto: 'Registrar',
                    },
                    cancelar: {
                        idCancelar: '#BP_btnDialogPromptXlargeCancelar',
                        texto: 'Cerrar'
                    }
                },
            });
        });

        $('#RF_btnIngresarDocumentoSustento').click(function(e) {
            e.preventDefault();
            MainDialog({
                tipo: 'confirm',
                titulo: 'Precaución!',
                contenido: 'Esta por ingresar todos los documentos. ¿Desea continuar?',
                idDialog: '#BP_DialogConfirm',
                botones: {
                    aceptar: {
                        idAceptar: '#BP_btnDialogConfirmar',
                        visible: true,
                        click: function() {
                            $.ajax({
                                method: 'POST',
                                url: '/fondos/wsg/procesos-modificar-fondo/ingresar-todo-documento-sustento',
                                data: {
                                    idFondo: {{rsFondo['fon_id']}}
                                },
                            }).done(function(jsn) {
                                location.reload();
                            });
                        }
                    },
                    cancelar: {
                        idCancelar: '#BP_btnDialogCancelar'
                    }
                }
            });
        });

        $('#RF_btnTerminarSustentar').click(function(e) {
            e.preventDefault();
            MainDialog({
                tipo: 'confirm',
                titulo: 'Precaución!',
                contenido: 'Está por finalizar su fondo. Ya no podrá adjuntar más documentos. ¿Desea continuar?',
                idDialog: '#BP_DialogConfirm',
                botones: {
                    aceptar: {
                        idAceptar: '#BP_btnDialogConfirmar',
                        visible: true,
                        click: function() {
                            $.ajax({
                                method: 'POST',
                                url: '/fondos/wsg/procesos-modificar-fondo/terminar-sustentar-fondo',
                                data: {
                                    idFondo: {{rsFondo['fon_id']}}
                                },
                            }).done(function(jsn) {
                                location.href = '/#fondos/ver-fondo/' + _idFondo;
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
    }
    
    
    function DescargarArchivoTemporal(input){
	
	let _RD_iptArchivo_Array = $('#RF_iptArchivoJustificar_Array').val().split(',');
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
	
	let _RD_iptArchivo_Array = $('#RF_iptArchivoJustificar_Array').val().split(',');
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
			$('#RF_iptArchivoJustificar_Array').val(_RD_iptArchivo_Array);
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