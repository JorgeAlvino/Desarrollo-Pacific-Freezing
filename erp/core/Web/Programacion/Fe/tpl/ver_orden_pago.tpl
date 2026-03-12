<script type="text/javascript">
    var startPage = function() {}
</script>
<div class="mdl-grid">
	
    <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
        <h4 class="mdl-typography--text-left">
            {% if estadoOrdenPago == constant("PRP_ORDEN_PAGO_ESTADO_ID_REGISTRADO") %}
            {% if tipoUsuario == constant("ID_USUARIO_FINANCIERO") or tipoUsuario == constant("ID_USUARIO_GERENCIAL") or tipoUsuario == constant("ID_USUARIO_ADMINISTRADOR") or tipoUsuario == constant("ID_USUARIO_ADMINISTRADOR_PLANTA") %}
            {% if creador %}
            <button type="button"
                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                onclick="editarOrdenPago()">
                <i class="material-icons">mode_edit</i>
                Editar orden
            </button>
            <button type="button"
                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                onclick="ingresarOrdenPago()">
                <i class="material-icons">check_circle</i>
                Ingresar
            </button>
            <button type="button"
                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                onclick="eliminarOrdenPago()">
                <i class="material-icons">delete</i>
                Eliminar
            </button>
            {% endif %}
            {% endif %}
            {% elseif estadoOrdenPago == constant("PRP_ORDEN_PAGO_ESTADO_ID_INGRESADO") %}
            {% if tipoUsuario == constant("ID_USUARIO_FINANCIERO") or tipoUsuario == constant("ID_USUARIO_GERENCIAL") or tipoUsuario == constant("ID_USUARIO_ADMINISTRADOR") or tipoUsuario == constant("ID_USUARIO_ADMINISTRADOR_PLANTA") %}
            {% if creador %}
            {% if supervisor %}
            <button type="button"
                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                onclick="editarOrdenPago()">
                <i class="material-icons">mode_edit</i>
                Editar orden
            </button>
            <button type="button"
                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                onclick="aprobarOrdenPago()">
                <i class="material-icons">check_circle</i>
                Aprobar
            </button>
            <button type="button"
                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                onclick="desaprobarOrdenPago()">
                <i class="material-icons">cancel</i>
                Desaprobar
            </button>
            <button type="button"
                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                onclick="eliminarOrdenPago()">
                <i class="material-icons">delete</i>
                Eliminar
            </button>
            {% endif %}
            {% else %}
            {% if supervisor %}
            <button type="button"
                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                onclick="editarOrdenPago()">
                <i class="material-icons">mode_edit</i>
                Editar orden
            </button>
            <button type="button"
                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                onclick="aprobarOrdenPago()">
                <i class="material-icons">check_circle</i>
                Aprobar
            </button>
            <button type="button"
                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                onclick="desaprobarOrdenPago()">
                <i class="material-icons">cancel</i>
                Desaprobar
            </button>
            <button type="button"
                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                onclick="eliminarOrdenPago()">
                <i class="material-icons">delete</i>
                Eliminar
            </button>
            {% endif %}
            {% endif %}
            {% endif %}
            {% elseif estadoOrdenPago == constant("PRP_ORDEN_PAGO_ESTADO_ID_APROBADO") %}
                {% if tipoUsuario == constant("ID_USUARIO_FINANCIERO") or tipoUsuario == constant("ID_USUARIO_ADMINISTRADOR_PLANTA") %}
                    {% if creador %}
                        {% if supervisor %}
                            <button type="button"
                                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                                onclick="generarTxtOrdenPago()">
                                <i class="material-icons">build</i>
                                Generar txt
                            </button>
                        {% endif %}
                    {% endif %}
                {% elseif tipoUsuario == constant("ID_USUARIO_GERENCIAL") or tipoUsuario == constant("ID_USUARIO_ADMINISTRADOR") %}
                    <button type="button"
                        class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                        onclick="generarTxtOrdenPago()">
                        <i class="material-icons">build</i>
                        Generar txt
                    </button>
                    <button type="button"
                        class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                        onclick="ejecutarOrdenPago()">
                        <i class="material-icons">check_circle</i>
                        Ejecutar
                    </button>
                {% endif %}
            {% elseif estadoOrdenPago == constant("PRP_ORDEN_PAGO_ESTADO_ID_DESAPROBADO") %}
            {% if tipoUsuario == constant("ID_USUARIO_FINANCIERO") or tipoUsuario == constant("ID_USUARIO_GERENCIAL") or tipoUsuario == constant("ID_USUARIO_ADMINISTRADOR") or tipoUsuario == constant("ID_USUARIO_ADMINISTRADOR_PLANTA") %}
            {% if creador %}
            <button type="button"
                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                onclick="editarOrdenPago()">
                <i class="material-icons">mode_edit</i>
                Editar orden
            </button>
            <button type="button"
                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                onclick="ingresarOrdenPago()">
                <i class="material-icons">check_circle</i>
                Ingresar
            </button>
            <button type="button"
                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                onclick="eliminarOrdenPago()">
                <i class="material-icons">delete</i>
                Eliminar
            </button>
            {% else %}
            {% if supervisor %}
            <button type="button"
                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                onclick="editarOrdenPago()">
                <i class="material-icons">mode_edit</i>
                Editar orden
            </button>
            <button type="button"
                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                onclick="eliminarOrdenPago()">
                <i class="material-icons">delete</i>
                Eliminar
            </button>
            {% endif %}
            {% endif %}
            {% endif %}
            {% elseif estadoOrdenPago == constant("PRP_ORDEN_PAGO_ESTADO_ID_EJECUTADO") %}
            {% if tipoUsuario == constant("ID_USUARIO_FINANCIERO") or tipoUsuario == constant("ID_USUARIO_ADMINISTRADOR") or tipoUsuario == constant("ID_USUARIO_ADMINISTRADOR_PLANTA") %}
            {% if creador %}
            <button type="button"
                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                onclick="pagarOrdenPago()">
                <i class="material-icons">check_circle</i>
                Pagar
            </button>
            {% endif %}
            {% elseif tipoUsuario == constant("ID_USUARIO_GERENCIAL") %}
            <button type="button"
                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                onclick="pagarOrdenPago()">
                <i class="material-icons">check_circle</i>
                Pagar
            </button>
            {% endif %}
            {% elseif estadoOrdenPago == constant("PRP_ORDEN_PAGO_ESTADO_ID_PAGADO") %}
                {% if tipoUsuario == constant("ID_USUARIO_CONTADOR") or tipoUsuario == constant("ID_USUARIO_FINANCIERO") or tipoUsuario == constant("ID_USUARIO_GERENCIAL") %}
                    {% if archivoConstancia %}
                        <button type="button"
                            class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                            onclick="editarconstanciaOrdenPago()">
                            <i class="material-icons">edit</i>
                            Editar constancia
                        </button>
                    {% endif %}
                    {% if archivoVoucher %}
                        <button type="button"
                            class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                            onclick="editarVoucherOrdenPago()">
                            <i class="material-icons">edit</i>
                            Editar voucher
                        </button>
                    {% else %}
                        <button type="button"
                            class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                            onclick="agregarVoucherOrdenPago()">
                            <i class="material-icons">add_box</i>
                            Agregar voucher
                        </button>
                    {% endif %}
                {% endif %}
            {% endif %}
        </h4>
    </div>

    <div class="mdl-cell mdl-cell--8-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
        <div class="mdl-grid">

            <div class="mdl-cell mdl-cell--6-col">
                <h4>Orden de pago N°: {{ rsPrpOrdenPago['pop_codigo'] }} </h4>
            </div>

            <div class="mdl-cell mdl-cell--6-col">
                <h4 class="mdl-typography--text-right">
                    <span>{{ rsPrpOrdenPago['pop_estado_format'] }}</span>
                </h4>
            </div>

            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <p><small><strong>Empresa:</strong></small>
                <h5> {{ rsEmpresa['emp_nombre'] }} </h5>
            </div>

            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <p><small><strong>Localidad:</strong></small>
                <h5> {{ rsLocalidad['loc_nombre'] }} </h5>
            </div>

            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <p><small><strong>Periodo:</strong></small>
                <h5> {{ rsPeriodo['prd_periodo'] }} </h5>
            </div>

            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <p><small><strong>Semana de pago:</strong></small>
                <h5>
                    {{ rsPeriodoSemanaIso['pdi_numero'] }} ( {{ rsPeriodoSemanaIso['pdi_fecha_inicio_format'] }} -
                    {{ rsPeriodoSemanaIso['pdi_fecha_fin_format'] }} )
                </h5>
            </div>

            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <p><small><strong>Tipo de pago:</strong></small>
                <h5> {{ rsPrpTipoPago['ptp_nombre'] }} </h5>
            </div>

            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <p><small><strong>Forma de pago:</strong></small>
                <h5> {{ rsPrpFormaPago['pfp_nombre'] }} </h5>
            </div>

            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <p><small><strong>Entidad Financiera:</strong></small>
                <h5> {{ rsEntidadFinanciera['efi_nombre_legal'] }} </h5>
            </div>

            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <p><small><strong>Tipo de moneda:</strong></small>
                <h5> {{ rsFctTipoMoneda['tim_terminacion'] }} </h5>
            </div>

            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <p><small><strong>Número de pagos:</strong></small>
                <h5> {{ rsPrpOrdenPagoTotal['numero_pagos'] }} pagos </h5>
            </div>

            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <p><small><strong>Sumatoria de pagos:</strong></small>
                <h5> {{ rsPrpOrdenPagoTotal['importe_sumado'] }} </h5>
            </div>

            <div class="mdl-cell mdl-cell--6-col">
                <small><strong>Cuenta de débito:</strong></small>
                {% if rsDcnDestinatarioCuenta != '' %}
                <ul class="demo-list-two mdl-list">
                    <li class="mdl-list__item mdl-list__item--three-line">
                        <span class="mdl-list__item-primary-content">
                            <i class="material-icons mdl-list__item-avatar">account_balance</i>
                            <span>
                                {{ rsEntidadFinanciera['efi_nombre_comercial'] }}
                                <small>(<strong>{{ rsTipoCuenta['tcu_nombre'] }}</strong> -
                                    {{ rsFctTipoMoneda['tim_codigo'] }})</small>
                            </span>
                            <span class="mdl-list__item-text-body">
                                <strong>Nro. Cuenta</strong>: {{ rsDcnDestinatarioCuenta['ddc_numero_cuenta'] }}
                                <br>
                                {% if rsDcnDestinatarioCuenta['ddc_observacion'] != '' %}
                                <small><i>{{ rsDcnDestinatarioCuenta['ddc_observacion'] }}</i></small>
                                {% endif %}
                            </span>
                        </span>
                        <span class="mdl-list__item-secondary-content">
                        </span>
                    </li>
                </ul>
                {% else %}
                <p>No hay cuenta de débito asignada a esta orden de pago:</p>
                {% endif %}
            </div>

            <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <p><small><strong>Comentario:</strong></small>
                <h5> {{ rsPrpOrdenPago['pop_comentario'] }} </h5>
            </div>

            <div class="mdl-cell mdl-cell--12-col">
                <table class="mdl-data-table mdl-js-data-table" width="100%">
                    <thead>
                        <tr>
                            <th class="mdl-data-table__cell--non-numeric"></th>
                            <th class="mdl-data-table__cell--non-numeric">Remitente</th>
                            <th class="mdl-data-table__cell--non-numeric" nowrap>Documento</th>
                            <th class="mdl-data-table__cell--non-numeric" nowrap>Or. Pago</th>
                            <th class="mdl-data-table__cell--non-numeric" nowrap>Tipo Pago</th>
                            <th class="mdl-data-table__cell--non-numeric" nowrap>Forma Pago</th>
                            <th class="mdl-data-table__cell--non-numeric" nowrap>Importe</th>
                            <th class="mdl-data-table__cell--non-numeric" nowrap>Banco</th>
                            <th class="mdl-data-table__cell--non-numeric" nowrap>Localidad</th>
                            <th class="mdl-data-table__cell--non-numeric" nowrap>Semana</th>
                        </tr>
                    </thead>
                    <tbody>
                        {% for itemOrdenPago in rsPrpOrdenPagoDetalle %}
                        <tr>
                            <td class="mdl-data-table__cell--non-numeric">
                                {% if itemOrdenPago['dcu_version'] == 1 %}
                                <a href="#" target="popup"
                                    onclick="event.preventDefault();window.open('#documentos/ver-documento/{{itemOrdenPago['dcu_id']}}','name','width=1280,height=720')"
                                    class="mdl-button mdl-js-button mdl-button--icon mdl-button--colored">
                                    <i class="material-icons">call_made</i>
                                </a>
                                {% elseif itemOrdenPago['dcu_version'] == 2 %}
                                <a href="#" target="popup"
                                    onclick="event.preventDefault();window.open('#documentos/ver-documento/{{itemOrdenPago['dcu_id']}}-{{itemOrdenPago['op_id']}}','name','width=1280,height=720')"
                                    class="mdl-button mdl-js-button mdl-button--icon mdl-button--colored">
                                    <i class="material-icons">call_made</i>
                                </a>
                                {% endif %}
                            </td>
                            <td class="mdl-data-table__cell--non-numeric">{{ itemOrdenPago['dcu_rte_nombre'] }}</td>
                            <td class="mdl-data-table__cell--non-numeric" nowrap>
                                {{ itemOrdenPago['dcu_serie_numero'] }}
                            </td>
                            <td class="mdl-data-table__cell--non-numeric" nowrap>
                                {% if itemOrdenPago['pgd_op_id'] != '' %}
                                {{ itemOrdenPago['pgd_op_id'] }}
                                {% else %}
                                <p> - - -</p>
                                {% endif %}
                            </td>
                            <td class="mdl-data-table__cell--non-numeric" nowrap>{{ itemOrdenPago['ptp_nombre'] }}</td>
                            <td class="mdl-data-table__cell--non-numeric" nowrap>{{ itemOrdenPago['pfp_nombre'] }}</td>
                            <td class="mdl-data-table__cell--non-numeric" nowrap>
                                <!-- {{ itemOrdenPago['tim_simbolo'] }} {{ itemOrdenPago['pgd_monto_pago'] }} -->
                                {{ itemOrdenPago['tim_simbolo'] }} {{ itemOrdenPago['op_importe'] }}
                            </td>
                            <td class="mdl-data-table__cell--non-numeric" nowrap>
                                {{ itemOrdenPago['efi_abreviacion'] }}
                            </td>
                            <td class="mdl-data-table__cell--non-numeric" nowrap>{{ itemOrdenPago['loc_nombre'] }}</td>
                            <td class="mdl-data-table__cell--non-numeric" nowrap>{{ itemOrdenPago['pdi_numero'] }}</td>
                        </tr>
                        {% endfor %}
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <div class="mdl-cell mdl-cell--4-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
        <div class="mdl-grid">

            <div class="mdl-cell mdl-cell--8-col">
                <h4 class="mdl-typography--text-left">Acciones orden de pago</h4>
            </div>

            <div class="mdl-cell mdl-cell--4-col">
                <h4 class="mdl-typography--text-right">
                    <button type="button" id="VS_btnVolverListado"
                        class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect"> <i
                            class="material-icons">undo</i>Volver</button>
                </h4>
            </div>

            <div class="mdl-cell mdl-cell--12-col">

                <div class="mdl-list">
                    <div class="mdl-list__item mdl-list__item--three-line">
                        <span class="mdl-list__item-primary-content">
                            <i class="material-icons mdl-list__item-avatar">person</i>
                            <span>{{ rsPersonaCreador['prs_nombres_format'] }}
                                {{ rsPersonaCreador['prs_apellido_paterno_format'] }}
                                {{ rsPersonaCreador['prs_apellido_materno_format'] }}</span>
                            <span style="color: #087A9E">/ {{ rsPersonaCreador['prs_cargo_format'] }}</span>
                            <span class="mdl-list__item-text-body">
                                <small><strong>{{ rsPersonaCreador['ppa_tipo_registrado'] }} el:</strong></small>
                                {{rsPersonaCreador['pop_fecha_registro_format']}}
                                {{rsPersonaCreador['pop_hora_registro_format']}}
                            </span>
                        </span>
                    </div>
                </div>

                {%if listaPersonaAcciones is not empty %}
                {%for personaAccion in listaPersonaAcciones %}
                <div class"mdl-list">
                    <div class="mdl-list__item mdl-list__item--three-line">
                        <span class="mdl-list__item-primary-content">
                            <i class="material-icons mdl-list__item-avatar">person</i>
                            <span>{{ personaAccion['prs_nombres_format'] }}
                                {{ personaAccion['prs_apellido_paterno_format'] }}
                                {{ personaAccion['prs_apellido_materno_format'] }}</span>
                            <span style="color: #087A9E">/ {{ personaAccion['prs_cargo_format'] }}</span>
                            {% if personaAccion['ppa_observacion'] != '' %}
                            <div id="{{ personaAccion['ppa_observacion'] }}" class="icon material-icons">textsms</div>
                            <div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
                                for="{{ personaAccion['ppa_observacion'] }}">
                                {{ personaAccion['ppa_observacion'] }}
                            </div>
                            {% endif %}
                            <span class="mdl-list__item-text-body">
                                <small><strong>{{ personaAccion['ppa_tipo_format'] }} el:</strong></small>
                                {{personaAccion['ppa_fecha_registro_format']}} a las
                                {{personaAccion['ppa_hora_registro_format']}}
                            </span>
                        </span>
                    </div>
                </div>
                {%endfor%}
                {%endif%}

            </div>

        </div>
    </div>

</div>

<script type="text/javascript">

    // {% if id_root != 1 %}

    //     $('body').dimmer({
    //         displayLoader: true,
    //         loaderVariation: 'slow orange medium elastic',
    //         loaderText: 'En mantenimiento...',
    //         closable: false
    //     })
    //     .dimmer('show')
    //     ;
        
    // {% endif %}

    var _idOrdenPago = {{rsPrpOrdenPago['pop_id']}};

    function editarOrdenPago() {
        location.href = '/#programacion/modificar-orden-pago/' + _idOrdenPago;
    }

    function ingresarOrdenPago() {
        MainDialog({
            tipo: 'confirm',
            titulo: 'Precaución!',
            contenido: 'Esta por ingresar la orden de pago. ¿Desea continuar?',
            idDialog: '#BP_DialogConfirm',
            botones: {
                aceptar: {
                    idAceptar: '#BP_btnDialogConfirmar',
                    visible: true,
                    click: function() {
                        $.ajax({
                            method: 'POST',
                            url: '/programacion/wsg/procesos-listado-ordenes-pago/ingresar-orden-pago',
                            data: {
                                idOrdenPago: _idOrdenPago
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
    }

    function eliminarOrdenPago() {
        MainDialog({
            tipo: 'confirm',
            titulo: 'Advertencia!',
            contenido: '¿Desea eliminar la orden de pago?',
            idDialog: '#BP_DialogConfirm',
            botones: {
                aceptar: {
                    idAceptar: '#BP_btnDialogConfirmar',
                    visible: true,
                    click: function() {
                        $.ajax({
                            method: 'POST',
                            url: '/programacion/wsg/procesos-listado-ordenes-pago/eliminar-orden-pago',
                            data: {
                                idOrdenPago: _idOrdenPago
                            }
                        }).done(function(jsn) {
                            location.href = '/#programacion/listado-ordenes-pago';
                        });
                    }
                },
                cancelar: {
                    idCancelar: '#BP_btnDialogCancelar'
                }
            }
        });
    }

    function aprobarOrdenPago() {
        MainDialog({
            tipo: 'confirm',
            titulo: 'Precaución!',
            contenido: 'Esta por aprobar la orden de pago. ¿Desea continuar?',
            idDialog: '#BP_DialogConfirm',
            botones: {
                aceptar: {
                    idAceptar: '#BP_btnDialogConfirmar',
                    visible: true,
                    click: function() {
                        $.ajax({
                            method: 'POST',
                            url: '/programacion/wsg/procesos-listado-ordenes-pago/aprobar-orden-pago',
                            data: {
                                idOrdenPago: _idOrdenPago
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
    }

    function desaprobarOrdenPago() {
        MainDialog({
            tipo: 'prompt',
            titulo: 'Desaprobar orden de pago',
            tipoContenido: 'ajax',
            idDialog: '#BP_DialogPromptMedium',
            contenido: {
                url: '/programacion/wsg/procesos-listado-ordenes-pago/contenido-desaprobar-orden-pago',
                datos: {
                    idOrdenPago: _idOrdenPago
                },
                frmAjx: {
                    idFrm: '#LO_frmDesaprobarOrdenPago',
                    success: function(data) {
                        if (data.status == 1) {
                            if (data.error.LO_motivo !== undefined && data.error.LO_motivo != '') {
                                SetErrMDL('#LO_motivo', false);
                            }
                        } else if (data.status == 2) {
                            location.reload();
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
    }

    function generarTxtOrdenPago() {
        MainDialog({
            tipo: 'prompt',
            titulo: 'Generar archivo txt',
            tipoContenido: 'ajax',
            idDialog: '#BP_DialogPromptMedium',
            contenido: {
                url: '/programacion/wsg/procesos-listado-ordenes-pago/contenido-generar-txt-orden-pago',
                datos: {
                    idOrdenPago: _idOrdenPago
                },
                success: function() {
                    UpdateMDL();
                },
                frmAjx: {
                    idFrm: '#LO_frmGenerarTxtOrdenPago'
                }
            },
            botones: {
                aceptar: {
                    idAceptar: '#BP_btnDialogPromptMediumActualizar',
                    texto: 'Actualizar',
                    visible: false
                },
                cancelar: {
                    idCancelar: '#BP_btnDialogPromptMediumCancelar',
                    texto: 'Cerrar',
                }
            }
        });
    }

    function ejecutarOrdenPago() {
        MainDialog({
            tipo: 'prompt',
            titulo: 'Ejecutar orden de pago',
            tipoContenido: 'ajax',
            idDialog: '#BP_DialogPromptSmall',
            contenido: {
                url: '/programacion/wsg/procesos-listado-ordenes-pago/contenido-ejecutar-orden-pago',
                datos: {
                    idOrdenPago: _idOrdenPago
                },
                frmAjx: {
                    idFrm: '#LO_frmEjecutarOrdenPago',
                    success: function(data) {
                        if (data.status == 1) {
                            console.log('Error');
                        } else if (data.status == 2) {
                            location.reload();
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
                    texto: 'Ejecutar',
                    visible: true
                },
                cancelar: {
                    idCancelar: '#BP_btnDialogPromptSmallCancelar',
                    texto: 'Cerrar'
                }
            }
        });
    }

    function pagarOrdenPago() {
        MainDialog({
            tipo: 'confirm',
            titulo: 'Precaución!',
            contenido: 'Esta por dar conformidad a la orden de pago. ¿Desea continuar?',
            idDialog: '#BP_DialogConfirm',
            botones: {
                aceptar: {
                    idAceptar: '#BP_btnDialogConfirmar',
                    visible: true,
                    click: function() {
                        $.ajax({
                            method: 'POST',
                            url: '/programacion/wsg/procesos-listado-ordenes-pago/pagar-orden-pago',
                            data: {
                                idOrdenPago: _idOrdenPago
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
    }

    function editarconstanciaOrdenPago() {
        MainDialog({
            tipo: 'prompt',
            titulo: 'Editar voucher',
            tipoContenido: 'ajax',
            idDialog: '#BP_DialogPromptSmall',
            contenido: {
                url: '/programacion/wsg/procesos-listado-ordenes-pago/contenido-editar-constancia-pago',
                datos: {
                    idArchivo: {{archivoConstanciaId}}
                },
                frmAjx: {
                    idFrm: '#LO_frmEditarConstanciaPago',
                    success: function(data) {
                        if (data.status == 1) {
                            if (data.error.LO_iptIdVoucher !== undefined && data.error.LO_iptIdVoucher !=
                                '') {
                                alert(data.error.LO_iptIdVoucher);
                            }
                        } else if (data.status == 2) {
                            location.reload();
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
                    texto: 'Guardar cambios',
                    visible: true
                },
                cancelar: {
                    idCancelar: '#BP_btnDialogPromptSmallCancelar',
                    texto: 'Cerrar'
                }
            }
        });
    }

    function editarVoucherOrdenPago() {
        MainDialog({
            tipo: 'prompt',
            titulo: 'Editar voucher',
            tipoContenido: 'ajax',
            idDialog: '#BP_DialogPromptSmall',
            contenido: {
                url: '/programacion/wsg/procesos-listado-ordenes-pago/contenido-editar-voucher-orden-pago',
                datos: {
                    idVoucher: {{archivoVoucherId}}
                },
                frmAjx: {
                    idFrm: '#LO_frmEditarVoucherOrdenPago',
                    success: function(data) {
                        if (data.status == 1) {
                            if (data.error.LO_iptIdVoucher !== undefined && data.error.LO_iptIdVoucher !=
                                '') {
                                alert(data.error.LO_iptIdVoucher);
                            }
                            if (data.error.LO_iptEditCodigoVoucher !== undefined && data.error
                                .LO_iptEditCodigoVoucher != '') {
                                SetErrMDL('#LO_iptEditCodigoVoucher', false);
                            }
                        } else if (data.status == 2) {
                            location.reload();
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
                    texto: 'Guardar cambios',
                    visible: true
                },
                cancelar: {
                    idCancelar: '#BP_btnDialogPromptSmallCancelar',
                    texto: 'Cerrar'
                }
            }
        });
    }

    function agregarVoucherOrdenPago() {
        MainDialog({
            tipo: 'prompt',
            titulo: 'Agregar voucher',
            tipoContenido: 'ajax',
            idDialog: '#BP_DialogPromptSmall',
            contenido: {
                url: '/programacion/wsg/procesos-listado-ordenes-pago/contenido-agregar-voucher-orden-pago',
                datos: {
                    idOrdenPago: _idOrdenPago
                },
                frmAjx: {
                    idFrm: '#LO_frmAgregarVoucherOrdenPago',
                    success: function(data) {
                        if (data.status == 1) {
                            if (data.error.LO_iptIdOrdenPago !== undefined && data.error
                                .LO_iptIdOrdenPago != '') {
                                alert(data.error.LO_iptIdOrdenPago);
                            }
                            if (data.error.LO_iptCodigoVoucher !== undefined && data.error
                                .LO_iptCodigoVoucher != '') {
                                SetErrMDL('#LO_iptCodigoVoucher', false);
                            }
                            if (data.error.error_falta_archivo !== undefined && data.error
                                .error_falta_archivo != '') {
                                alert(data.error.error_falta_archivo);
                            }
                        } else if (data.status == 2) {
                            location.reload();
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
                    texto: 'Ejecutar',
                    visible: true
                },
                cancelar: {
                    idCancelar: '#BP_btnDialogPromptSmallCancelar',
                    texto: 'Cerrar'
                }
            }
        });
    }

    var startPage = function() {
        $('#VS_btnVolverListado').click(function(e) {
            e.preventDefault();
            location.href = '/#programacion/listado-ordenes-pago';
        });

        $('#VS_btnEditarServicio').click(function(e) {
            e.preventDefault();
            location.href = '/#solicitudes/modificar-solicitud-efectivo/' + _idServicio;
        });
    }
</script>