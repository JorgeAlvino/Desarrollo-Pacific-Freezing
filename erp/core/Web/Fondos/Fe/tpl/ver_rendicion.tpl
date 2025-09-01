<div class="mdl-grid mdl-grid--no-margin_ext">
    <div class="mdl-cell mdl-cell--6-col">
        <h4 class="mdl-typography--text-left">
            {% if rsFondoRendicion['fre_nuevo_fondo'] != 1 %}
            <button type="button" id="VR_btnVerArchivos"
                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                {% if totalArchivosAdjuntos == '' %} disabled {% endif %}>
                <i class="material-icons">folder</i>
                Archivos adjuntos:
                {% if totalArchivosAdjuntos != '' %}
                {{totalArchivosAdjuntos}}
                {% else %}
                0
                {% endif %}
            </button>
            {% endif %}
            <button type="button" id="VR_btnImprimirRendicion"
                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
                <i class="material-icons">picture_as_pdf</i>
                Generar PDF
            </button>
            <button type="button" id="VR_btnImprimirRendicionExcel"
                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
                <i class="material-icons">file_download</i>
                Generar Excel
            </button>
        </h4>
    </div>
    <div class="mdl-cell mdl-cell--6-col">
        <h4 class="mdl-typography--text-right">
            <button type="button" id="VR_btnVolverListadoRendiciones"
                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
                <i class="material-icons">arrow_back</i>
                Volver
            </button>
        </h4>
    </div>

    <div
        class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
        <div class="mdl-grid mdl-grid--no-margin_ext">
            <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                <h4 class="mdl-typography--text-left">Rendicion N°: {{ rsFondoRendicion['fre_codigo'] }}</h4>
            </div>

            <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                <h4 class="mdl-typography--text-right"><span></span></h4>
            </div>

            <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                <hr>
            </div>

            <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <p><small><strong>EMPRESA:</strong></small></p>
                <p>{{ rsEmpresa['emp_nombre'] }}</p>
            </div>

            <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <p><small><strong>LOCALIDAD:</strong></small></p>
                <p>{{ rsLocalidad['loc_nombre'] }}</p>
            </div>

            <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <p><small><strong>ÁREA:</strong></small></p>
                <p>{{ rsEmpresaArea['ema_area'] }}</p>
            </div>

            <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <p><small><strong>USUARIO:</strong></small></p>
                <p>{{ nombrePersonaFormat }}</p>
            </div>

            <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <p><small><strong>SEMANA:</strong></small></p>
                <p>{{ rsPeriodoSemanaIso['pdi_numero'] }} ({{ rsPeriodoSemanaIso['pdi_fecha_inicio_format'] }} -
                    {{ rsPeriodoSemanaIso['pdi_fecha_fin_format'] }})</p>
            </div>

            <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <p><small><strong>MONEDA:</strong></small></p>
                <p>{{ rsFctTipoMoneda['tim_terminacion'] }}</p>
            </div>

            {% if rsFondoRendicion['fre_nuevo_fondo'] == 1 %}
            <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                <hr>
            </div>

            <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <p><small><strong>TOTAL INGRESOS:</strong></small></p>
                <p>{{rsFctTipoMoneda['tim_simbolo']}} {{totalEntregado}}</p>
            </div>

            <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <p><small><strong>TOTAL EGRESOS:</strong></small></p>
                <p>{{rsFctTipoMoneda['tim_simbolo']}} {{totalSustentos}}</p>
            </div>

            {% if totalSustentos == totalEntregado %}
            {% elseif totalSustentos > totalEntregado %}
            <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone" style="color: #2ECC71;">
                <p>
                    <small><strong>REEMBOLSO:</strong></small>
                </p>
                <p>
                    {{rsFctTipoMoneda['tim_simbolo']}} {{totalSustentos-totalEntregado}}
                </p>
            </div>
            {% elseif totalSustentos < totalEntregado %}
            <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone" style="color: #fa8e8e;">
                <p>
                    <small><strong>DEVOLVER:</strong></small>
                </p>
                <p>
                    {{rsFctTipoMoneda['tim_simbolo']}} {{totalEntregado-totalSustentos}}
                </p>
            </div>
            {% endif %}
            {% endif %}

            {% if rsFondoRendicion['fre_nuevo_fondo'] == 1 %}
            <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                <hr>
            </div>

            <div class="mdl-cell mdl-cell--12-col">
                <table class="mdl-data-table mdl-js-data-table mdl-data-table-w100p-_ext" width="100%" border="1">
                    <thead>
                        <tr>
                            <th class="mdl-data-table__cell--non-numeric" style="text-align: center;" colspan="8">
                                CONSTANCIA DE ENTREGA DE FONDOS
                            </th>
                        </tr>
                        <tr>
                            <th style="text-align: center; width: 2%;"></th>
                            <th style="text-align: center; width: 2%;"></th>
                            <th class="mdl-data-table__cell--non-numeric" style="text-align: center;">
                                FECHA
                            </th>
                            <th class="mdl-data-table__cell--non-numeric" style="text-align: center;">
                                HORA
                            </th>
                            <th class="mdl-data-table__cell--non-numeric" style="text-align: center;">
                                USUARIO
                            </th>
                            <th class="mdl-data-table__cell--non-numeric" style="text-align: center;">
                                TIPO DE ARCHIVO
                            </th>
                            <th class="mdl-data-table__cell--non-numeric" style="text-align: center;">
                                CÓDIGO
                            </th>
                            <th class="mdl-data-table__cell--non-numeric" style="text-align: center;">
                                MONTO
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        {% for pago in rsFondoRendicionArchivo %}
                        <tr>
                            <td class="mdl-data-table__cell--non-numeric" style="text-align: center;">
                                <a class="mdl-list__item-secondary-action"
                                    href="/svc/get-file/rendiciones-{{rsFondoRendicion['fre_emp_id']}}-adjunto-archivo_{{pago['rar_id']}}.{{pago['rar_extension']}}"
                                    target="_blank">
                                    <i class="material-icons">get_app</i>
                                </a>
                            </td>
                            <td class="mdl-data-table__cell--non-numeric" style="text-align: center;">
                                <a class="mdl-list__item-secondary-action VA_btnVerArchivo" style="cursor: pointer;"
                                    data-idarchivo="{{pago['rar_id']}}">
                                    <i class="material-icons">remove_red_eye</i>
                                </a>
                            </td>
                            <td class="mdl-data-table__cell--non-numeric" style="text-align: center;">
                                {{pago['fecha_registro_format']}}</td>
                            <td class="mdl-data-table__cell--non-numeric" style="text-align: center;">
                                {{pago['fecha_registro_format']}}</td>
                            <td class="mdl-data-table__cell--non-numeric" style="text-align: center;">
                                {{pago['persona_creador']}}</td>
                            <td class="mdl-data-table__cell--non-numeric" style="text-align: center;">
                                {{pago['tia_nombre']}}</td>
                            <td class="mdl-data-table__cell--non-numeric" style="text-align: center;">
                                {{pago['rar_codigo']}}</td>
                            <td class="mdl-data-table__cell--non-numeric" style="text-align: center;">
                                {{rsFctTipoMoneda['tim_simbolo']}} {{pago['rar_importe_entregado']}}
                            </td>
                        </tr>
                        {% endfor %}
                        <tr>
                            <td class="mdl-data-table__cell--non-numeric" colspan="7" style="text-align: right;">
                                TOTAL INGRESOS:
                            </td>
                            <td class="mdl-data-table__cell--non-numeric" style="text-align: center;">
                                {{rsFctTipoMoneda['tim_simbolo']}} {{totalEntregado}}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            {% endif %}

            <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                <hr>
            </div>

            {% if rsFondoRendicion['fre_nuevo_fondo'] != 1 %}
            <div class="mdl-cell mdl-cell--12-col">
                <table class="mdl-data-table mdl-js-data-table mdl-data-table-w100p-_ext" width="100%" border="1">
                    <thead>
                        <tr>
                            <th rowspan="3">&nbsp;</th>
                            <th rowspan="3">&nbsp;</th>
                            <th class="mdl-data-table__cell--non-numeric" nowrap rowspan="3">
                                <center>FECHA</center>
                            </th>
                            <th class="mdl-data-table__cell--non-numeric" nowrap rowspan="3">
                                <center>TIPO DOCUMENTO/SUSTENTO</center>
                            </th>
                            <th class="mdl-data-table__cell--non-numeric" nowrap rowspan="3">
                                <center>NRO. DOCUMENTO</center>
                            </th>
                            <th class="mdl-data-table__cell--non-numeric" nowrap rowspan="3">
                                <center>EMISOR NOMBRE</center>
                            </th>
                            <th class="mdl-data-table__cell--non-numeric" nowrap rowspan="3">
                                <center>DESCRIPCION</center>
                            </th>
                            <th class="mdl-data-table__cell--non-numeric" nowrap colspan="2">
                                <center>PRECIO TOTAL CON IGV</center>
                            </th>
                        </tr>
                        <tr>
                            <th class="mdl-data-table__cell--non-numeric" nowrap>
                                <center>INGRESOS</center>
                            </th>
                            <th class="mdl-data-table__cell--non-numeric" nowrap>
                                <center>EGRESOS</center>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        {% for itemFondo in rsFondoDetalle %}
                        <tr>
                            {% if itemFondo['es_padre'] == 1 %}
                            <td class="td-cnt-button-_ext">
                                <center><i class="material-icons"
                                        title="Este ícono significa que este item tiene subdivisiones">expand_more</i>
                                    <center>
                            </td>
                            {% else %}
                            <td class="mdl-data-table__cell--non-numeric">&nbsp;</td>
                            {% endif %}
                            <td class="mdl-data-table__cell--non-numeric" nowrap>
                                {% if itemFondo['dcu_id'] != '' %}
                                <a class="mdl-list__item-secondary-action VR_btnVerDocumento"
                                    data-iddocumento="{{ itemFondo['dcu_id'] }}" href="#" title="Ver detalle"><i
                                        class="material-icons">assignment</i></a>
                                {% else %}
                                - - -
                                {% endif %}
                            </td>
                            <td class="mdl-data-table__cell--non-numeric">
                                {% if itemFondo['fecha_registro_format'] != '' %}
                                {{ itemFondo['fecha_registro_format'] }} {% else %}- - -{% endif %}</td>
                            <td class="mdl-data-table__cell--non-numeric">{{ itemFondo['tdo_nombre'] }}</td>
                            <td class="mdl-data-table__cell--non-numeric">{% if itemFondo['dcu_serie_numero'] != '' %}
                                {{ itemFondo['dcu_serie_numero'] }} {% else %}- - -{% endif %}</td>
                            <td class="mdl-data-table__cell--non-numeric">{% if itemFondo['dcu_rte_nombre'] != '' %}
                                {{ itemFondo['dcu_rte_nombre'] }} {% else %}- - -{% endif %}</td>
                            <td class="mdl-data-table__cell--non-numeric">{{ itemFondo['fod_motivo'] }}</td>
                            <td class="mdl-data-table__cell--non-numeric" nowrap>{{ itemFondo['frd_monto_entregado'] }}
                            </td>
                            <td class="mdl-data-table__cell--non-numeric" nowrap>{{ itemFondo['dcu_importe'] }}</td>
                        </tr>
                        {% if itemFondo['es_padre'] == 1 %}
                        {% for subItem in itemFondo['sub_items'] %}
                        <tr style="background-color: #EAEAE9;">
                            <td class="mdl-data-table__cell--non-numeric">&nbsp;</td>
                            <td class="mdl-data-table__cell--non-numeric" nowrap>
                                {% if subItem['dcu_id'] != '' %}
                                <a class="mdl-list__item-secondary-action VR_btnVerDocumento"
                                    data-iddocumento="{{ subItem['dcu_id'] }}" href="#" title="Ver detalle"><i
                                        class="material-icons">assignment</i></a>
                                {% else %}
                                - - -
                                {% endif %}
                            </td>
                            <td class="mdl-data-table__cell--non-numeric">{{ subItem['fecha_registro_format'] }}</td>
                            <td class="mdl-data-table__cell--non-numeric">{{ subItem['tdo_nombre'] }}</td>
                            <td class="mdl-data-table__cell--non-numeric">{{ subItem['dcu_serie_numero'] }}</td>
                            <td class="mdl-data-table__cell--non-numeric">{{ subItem['dcu_rte_nombre'] }}</td>
                            <td class="mdl-data-table__cell--non-numeric">{{ subItem['fod_motivo'] }}</td>
                            <td class="mdl-data-table__cell--non-numeric" nowrap>{{ subItem['frd_monto_entregado'] }}
                            </td>
                            <td class="mdl-data-table__cell--non-numeric" nowrap>{{ subItem['dcu_importe'] }}</td>
                        </tr>
                        {% endfor %}
                        {% endif %}
                        {% endfor %}
                        <tr>
                            <th class="mdl-data-table__cell--non-numeric" style="text-align: right" nowrap colspan="7">
                                TOTAL:</th>
                            <td class="mdl-data-table__cell--non-numeric" nowrap>{{ rsFctTipoMoneda['tim_simbolo'] }}
                                {{ totalEntregado }}</td>
                            <td class="mdl-data-table__cell--non-numeric" nowrap>{{ rsFctTipoMoneda['tim_simbolo'] }}
                                {{ totalSustentos }}</td>
                        </tr>
                        {% if totalPorDevolver > 0 %}
                        <tr style="background-color: #FA8E8E;">
                            <th class="mdl-data-table__cell--non-numeric" style="text-align: right" nowrap colspan="7">
                                POR DEVOLVER:</th>
                            <td class="mdl-data-table__cell--non-numeric" nowrap colspan="2">
                                {{ rsFctTipoMoneda['tim_simbolo'] }} {{ totalPorDevolver }}</td>
                        </tr>
                        {% endif %}
                    </tbody>
                </table>
            </div>
            {% else %}
            <div class="mdl-cell mdl-cell--12-col">
                <table class="mdl-data-table mdl-js-data-table mdl-data-table-w100p-_ext" width="100%" border="1">
                    <thead>
                        <tr>
                            <th class="mdl-data-table__cell--non-numeric" nowrap style="text-align: center;"
                                {% if rsFondo['fon_fot_id'] == 3 %} colspan="8" {% else %} colspan="7" {% endif %}>
                                LISTADO DE DOCUMENTOS SUSTENTADOS
                            </th>
                        </tr>
                        <tr>
                            <th rowspan="3">&nbsp;</th>
                            <th rowspan="3">&nbsp;</th>
                            <th class="mdl-data-table__cell--non-numeric" style="text-align: center;">
                                FECHA
                            </th>
                            <th class="mdl-data-table__cell--non-numeric" style="text-align: center;">
                                TIPO DOCUMENTO/SUSTENTO
                            </th>
                            <th class="mdl-data-table__cell--non-numeric" style="text-align: center;">
                                NRO. DOCUMENTO
                            </th>
                            <th class="mdl-data-table__cell--non-numeric" style="text-align: center;">
                                EMISOR NOMBRE
                            </th>
                            {% if rsFondo['fon_fot_id'] == 3 %}
                            <th class="mdl-data-table__cell--non-numeric" style="text-align: center;">
                                DESCRIPCION
                            </th>
                            {% endif %}
                            <th class="mdl-data-table__cell--non-numeric" style="text-align: center;">
                                MONTO TOTAL
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        {% for itemFondo in rsFondoDetalle %}
                        <tr>
                            <td class="td-cnt-button-_ext" style="text-align: center; width: 2%;">
                                {% if itemFondo['dcu_tdo_id'] == constant("ID_TIPO_DOC_FACTURA_ELECTRONICA") %}
                                <a class="mdl-list__item-secondary-action VR_btnMostrarItems" style="cursor: pointer;"
                                    data-iddocumento="{{itemFondo['dcu_id']}}">
                                    <i class="material-icons" title="Ítems del documento {{itemFondo['dcu_id']}}">
                                        expand_more
                                    </i>
                                </a>
                                {% endif %}
                            </td>
                            <td class="mdl-data-table__cell--non-numeric" nowrap style="text-align: center; width: 2%;">
                                <a class="mdl-list__item-secondary-action VR_btnVerDocumento"
                                    data-iddocumento="{{itemFondo['dcu_id']}}" href="#" title="Ver detalle">
                                    <i class="material-icons">assignment</i>
                                </a>
                            </td>
                            <td class="mdl-data-table__cell--non-numeric" style="text-align: center;">
                                {{itemFondo['dcu_fecha_recepcion']}}
                            </td>
                            <td class="mdl-data-table__cell--non-numeric" style="text-align: center;">
                                {{itemFondo['tdo_nombre']}}</td>
                            <td class="mdl-data-table__cell--non-numeric" style="text-align: center;">
                                {% if itemFondo['dcu_serie_numero'] != '' %}
                                {{ itemFondo['dcu_serie_numero'] }}
                                {% else %}
                                - - -
                                {% endif %}
                            </td>
                            <td class="mdl-data-table__cell--non-numeric">
                                {% if itemFondo['dcu_rte_nombre'] != '' %}
                                {{ itemFondo['dcu_rte_nombre'] }}
                                {% else %}
                                - - -
                                {% endif %}
                            </td>
                            {% if rsFondo['fon_fot_id'] == 3 %}
                            <th class="mdl-data-table__cell--non-numeric">
                                {{itemFondo['fod_motivo']}}
                            </th>
                            {% endif %}
                            <td class="mdl-data-table__cell--non-numeric" nowrap style="text-align: center;">
                                {{itemFondo['dcu_importe']}}
                            </td>
                        </tr>
                        {% if itemFondo['dcu_tdo_id'] == constant("ID_TIPO_DOC_FACTURA_ELECTRONICA") %}
                        {% if itemFondo['items'] == null %}
                        <tr id="listadoItems{{itemFondo['dcu_id']}}" style="display: none;">
                            <td class="mdl-data-table__cell--non-numeric"
                                style="text-align: center; color: red; font-weight: bold;"
                                {% if rsFondo['fon_fot_id'] == 3 %} colspan="8" {% else %} colspan="7" {% endif %}>
                                ERROR AL TRAER EL DETALLE DEL COMPROBANTE
                            </td>
                        </tr>
                        {% else %}
                        <tr id="listadoItems{{itemFondo['dcu_id']}}" style="display: none;">
                            <td class="mdl-data-table__cell--non-numeric" nowrap style="text-align: center;"
                                {% if rsFondo['fon_fot_id'] == 3 %} colspan="8" {% else %} colspan="7" {% endif %}>
                                <table>
                                    <thead>
                                        <tr>
                                            <th class="mdl-data-table__cell--non-numeric">DESCRIPCION</th>
                                            <th class="mdl-data-table__cell--non-numeric">U. MEDIDA</th>
                                            <th class="mdl-data-table__cell--non-numeric">CANTIDAD</th>
                                            <th class="mdl-data-table__cell--non-numeric">P. UNITARIO</th>
                                            <th class="mdl-data-table__cell--non-numeric">IGV UNITARIO</th>
                                            <th class="mdl-data-table__cell--non-numeric">TOTAL ITEM</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {% for item in itemFondo['items'] %}
                                        <tr>
                                            <td class="mdl-data-table__cell--non-numeric">
                                                {{item['descripcion']}}
                                            </td>
                                            <td class="mdl-data-table__cell--non-numeric">
                                                {{item['unidad_medida']}}
                                            </td>
                                            <td class="mdl-data-table__cell--non-numeric">
                                                {{item['cantidad']}}
                                            </td>
                                            <td class="mdl-data-table__cell--non-numeric">
                                                {{rsDocumento['simbolo_moneda']}} {{item['valor_unitario']}}
                                            </td>
                                            <td class="mdl-data-table__cell--non-numeric">
                                                {{rsDocumento['simbolo_moneda']}} {{item['igv_unitario']}}
                                            </td>
                                            <td class="mdl-data-table__cell--non-numeric">
                                                {{rsDocumento['simbolo_moneda']}} {{item['total_item']}}
                                            </td>
                                        </tr>
                                        {% endfor %}
                                        <tr></tr>
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                        {% endif %}
                        {% endif %}
                        {% endfor %}
                        <tr>

                            <th class="mdl-data-table__cell--non-numeric" style="text-align: right"
                                {% if rsFondo['fon_fot_id'] == 3 %} colspan="7" {% else %} colspan="6" {% endif %}>
                                TOTAL EGRESOS:
                            </th>
                            <td class="mdl-data-table__cell--non-numeric" nowrap style="text-align: center;">
                                {{rsFctTipoMoneda['tim_simbolo']}} {{totalSustentos}}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            {% endif %}
        </div>
    </div>
</div>

<script type="text/javascript" charset="utf-8">
    var startPage = function() {

        var _idEmpresa = '{{ rsFondoRendicion["fre_emp_id"] }}';

        $('#VR_btnVolverListadoRendiciones').click(function(e) {
            e.preventDefault();
            location.href = '/#fondos/listado-rendiciones';
        });

        $('.VR_btnVerDocumento').click(function(e) {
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

        $('#VR_btnVerArchivos').click(function(e) {
            e.preventDefault();

            var _idRendicion = '{{ rsFondoRendicion["fre_id"] }}';

            MainDialog({
                tipo: 'prompt',
                titulo: 'Archivos adjuntos',
                tipoContenido: 'ajax',
                idDialog: '#BP_DialogPromptMedium',
                contenido: {
                    url: '/fondos/wsg/procesos-listado-rendiciones/contenido-ver-archivos-adjuntos',
                    datos: {idRendicion: _idRendicion},
                    success: function() {
                        UpdateMDL();

                        $('.VA_btnVerArchivo').click(function(e) {
                            e.preventDefault();

                            var _idArchivo = $(this).data('idarchivo');

                            MainDialog({
                                tipo: 'prompt',
                                titulo: 'Ver archivo',
                                tipoContenido: 'ajax',
                                idDialog: '#BP_DialogPromptXlarge',
                                contenido: {
                                    url: '/fondos/wsg/procesos-listado-rendiciones/contenido-ver-archivo',
                                    datos: {idArchivo: _idArchivo},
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
                    }
                },
                botones: {
                    aceptar: {
                        idAceptar: '#BP_btnDialogPromptMediumActualizar',
                        visible: false
                    },
                    cancelar: {
                        idCancelar: '#BP_btnDialogPromptMediumCancelar',
                        texto: 'Cerrar'
                    }
                }
            });
        });

        $('.VA_btnVerArchivo').click(function(e) {
            e.preventDefault();

            var _idArchivo = $(this).data('idarchivo');

            MainDialog({
                tipo: 'prompt',
                titulo: 'Ver archivo',
                tipoContenido: 'ajax',
                idDialog: '#BP_DialogPromptXlarge',
                contenido: {
                    url: '/fondos/wsg/procesos-listado-rendiciones/contenido-ver-archivo',
                    datos: {idArchivo: _idArchivo},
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

        $('#VR_btnImprimirRendicion').click(function(e) {
            e.preventDefault();

            var _idRendicion = '{{ rsFondoRendicion["fre_id"] }}';

            $.ajax({
                method: 'POST',
                url: '/fondos/wsg/procesos-listado-rendiciones/generar-pdf-rendicion',
                data: {idRendicion: _idRendicion}
            }).done(function(jsn) {
                if (jsn.status == 1) {
                    console.log('fallo!!');
                } else if (jsn.status == 2) {
                    _linkDescargaPdf = jsn.link_pdf;

                    newWindow = window.open(_linkDescargaPdf, '_blank');

                    if (newWindow == null || typeof(newWindow) == 'undefined') {
                        MainDialog({
                            tipo: 'alert',
                            titulo: 'Advertencia!',
                            contenido: 'Al parecer su navegador tiene bloqueado las ventanas emergentes.<br/><br/> Pruebe abriendo el siguiente link para la impresión: <a href="' +
                                _linkDescargaPdf + '" target="_blank"></a>',
                            idDialog: '#BP_DialogAlert',
                            botones: {
                                aceptar: {
                                    idAceptar: '#BP_btnDialogAceptar'
                                }
                            }
                        });
                    } else {
                        newWindow.focus();
                    }
                }
            });
        });

        $('#VR_btnImprimirRendicionExcel').click(function(e) {
            e.preventDefault();

            $.fileDownload('/fondos/wsg/procesos-listado-rendiciones/generar-excel-rendicion', {
                data: {
                    idRendicion: '{{rsFondoRendicion["fre_id"]}}'
                },
                httpMethod: "POST"
            });
        });

        $('.VR_btnMostrarItems').click(function(e) {
            e.preventDefault();
            var idDocumento = $(this).data('iddocumento');

            if ($("#listadoItems" + idDocumento).css("display") == "none") {
                $("#listadoItems" + idDocumento).show();
            } else {
                $("#listadoItems" + idDocumento).hide();
            }
        });
    }
</script>