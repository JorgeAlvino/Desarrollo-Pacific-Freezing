<div class="mdl-grid mdl-grid--no-margin_ext">
    <div class="mdl-cell mdl-cell--6-col">
        <h4 class="mdl-typography--text-left"></h4>
    </div>

    <div class="mdl-cell mdl-cell--6-col">
        <h4 class="mdl-typography--text-right">
            <button type="button" id="VR_btnVolverListadoRendiciones"
                class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--raised">
                <i class="material-icons">arrow_back</i>Volver
            </button>
        </h4>
    </div>

    <div
        class="mdl-cell mdl-cell--8-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
        <form class="mdl-grid" name="frm" id="MR_frmModificarRendicion"
            action="/fondos/wsg/procesos-modificar-rendicion/modificar-rendicion" method="post">
            <div class="mdl-cell mdl-cell--12-col">
                <div class="mdl-grid mdl-grid--no-margin_ext">

                    <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                        <h4 class="mdl-typography--text-left">Rendición N°: {{rsFondoRendicion['fre_codigo']}}</h4>
                    </div>

                    <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                        <h4 class="mdl-typography--text-right">Fondo N°: {{rsFondo['fon_codigo']}}</h4>
                    </div>

                    <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                        <hr>
                    </div>

                    <input type="hidden" class="mdl-textfield__input" name="MF_iptIdFondo" id="MF_iptIdFondo"
                        type="text" value="{{rsFondo['fon_id']}}">

                    <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
                        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                            <select class="mdl-textfield__input" name="MR_iptLocalidadEdit" id="MR_iptLocalidadEdit"
                                disabled>
                                <option value="0">Seleccione...</option>
                                {% for item in rsLocalidad %}
                                <option value="{{ item['loc_id'] }}"
                                    {% if rsFondoRendicion['fre_loc_id'] == item['loc_id'] %} selected="selected"
                                    {% endif %}>{{ item['loc_nombre'] }}</option>
                                {% endfor %}
                            </select>
                            <label class="mdl-textfield__label" for="MR_iptLocalidadEdit">Localidad</label>
                            <span class="mdl-textfield__error">Seleccione la localidad</span>
                        </div>
                    </div>

                    <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
                        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                            <select class="mdl-textfield__input" name="MR_iptEmpresaAreaEdit" id="MR_iptEmpresaAreaEdit"
                                disabled>
                                <option value="0">Seleccione...</option>
                                {% for item in rsEmpresaArea %}
                                <option value="{{ item['ema_id'] }}"
                                    {% if rsFondoRendicion['fre_ema_id'] == item['ema_id'] %} selected="selected"
                                    {% else %} {% endif %}>{{ item['ema_area'] }}</option>
                                {% endfor %}
                            </select>
                            <label class="mdl-textfield__label" for="MR_iptEmpresaAreaEdit">Área:</label>
                            <span class="mdl-textfield__error">Seleccione un área</span>
                        </div>
                    </div>

                    <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
                        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                            <select class="mdl-textfield__input" name="MR_iptPeriodoSemanaIsoEdit"
                                id="MR_iptPeriodoSemanaIsoEdit" disabled>
                                <option value="0">Seleccione...</option>
                                {% for item in rsPeriodoSemanaIso %}
                                <option value="{{ item['pdi_id'] }}"
                                    {% if rsFondoRendicion['fre_pdi_id'] == item['pdi_id'] %} selected="selected"
                                    {% endif %}>Semana {{ item['pdi_numero'] }} ({{ item['pdi_fecha_inicio_format'] }} -
                                    {{ item['pdi_fecha_fin_format'] }})</option>
                                {% endfor %}
                            </select>
                            <label class="mdl-textfield__label" for="MR_iptPeriodoSemanaIsoEdit">Para la semana</label>
                            <span class="mdl-textfield__error">Seleccione una semana</span>
                        </div>
                    </div>

                    <div class="mdl-cell mdl-cell--3-col">
                        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                            <select class="mdl-textfield__input" name="MR_iptTipoMonedaEdit" id="MR_iptTipoMonedaEdit"
                                disabled>
                                <option value="0">Seleccione...</option>
                                {% for item in rsFctTipoMoneda %}
                                <option value="{{ item['tim_id'] }}" {% if rsFondo['fon_tim_id'] == item['tim_id'] %}
                                    selected="selected" {% endif %}>{{ item['tim_descripcion'] }}</option>
                                {% endfor %}
                            </select>
                            <label class="mdl-textfield__label" for="MR_iptTipoMonedaEdit">Tipo Moneda</label>
                            <span class="mdl-textfield__error">Seleccione una opción</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext">
                <div class="mdl-grid">
                    <div id="gridListadoItems" {% if rsFondo['fon_nuevo'] != 1 %} style="display: none;" {% endif %}>
                    </div>
                    <div id="gridListadoRendicionDetalle" {% if rsFondo['fon_nuevo'] == 1 %} style="display: none;"
                        {% endif %}></div>
                </div>
            </div>
        </form>
    </div>

    <div
        class="mdl-cell mdl-cell--4-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
        <div class="mdl-grid">
            {% if esFondoNuevo %}
            <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                <h3 class="mdl-typography--text-left">
                    {% if !esReembolso %}
                    Monto solicitado:
                    {% else %}
                    Monto validado:
                    {% endif %}
                    {{rsFondoTotal['importe_sumado_simbolo']}}
                </h3>
            </div>

            <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                <h4 class="mdl-typography--text-left">Monto entregado: {{rsFondoEntregado['monto_total_simbolo']}}</h4>
            </div>
            {% endif %}

            <input type="hidden" name="MR_iptIsFondoNuevo" id="MR_iptIsFondoNuevo" {% if rsFondo['fon_nuevo'] == 1 %}
                value="1" {% else %} value="0" {% endif %}>

            <div class="mdl-cell mdl-cell--12-col" {% if rsFondo['fon_nuevo'] != 1 %} style="display: none;"
                {% endif %}>
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <input class="mdl-textfield__input" name="MR_iptMonto" id="MR_iptMonto" type="text"
                        {% if rsFondo['fon_nuevo'] != 1 %} value="0" {% endif %}>
                    <label class="mdl-textfield__label" for="MR_iptMonto">Importe a entregar</label>
                    <span class="mdl-textfield__error">Ingrese el importe a entregar</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--6-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <select class="mdl-textfield__input" name="MR_iptTipoArchivo" id="MR_iptTipoArchivo">
                        <option value="0">Seleccione...</option>
                        {% for tipoarchivo in rsDcnTipoArchivo %}
                        <option value="{{ tipoarchivo['tia_id'] }}">{{ tipoarchivo['tia_nombre'] }}</option>
                        {% endfor %}
                    </select>
                    <label class="mdl-textfield__label" for="MR_iptTipoArchivo">Tipo de archivo</label>
                    <span class="mdl-textfield__error">Seleccione una opción</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--6-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
                    <input class="mdl-textfield__input" name="MR_iptCodigoArchivo" id="MR_iptCodigoArchivo" type="text">
                    <label class="mdl-textfield__label" for="MR_iptCodigoArchivo">Código / Número</label>
                    <span class="mdl-textfield__error">Ingrese la información</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--12-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <textarea class="mdl-textfield__input" type="text" rows="1" name="MR_iptComentarioArchivo"
                        id="MR_iptComentarioArchivo"></textarea>
                    <label class="mdl-textfield__label" for="MR_iptComentarioArchivo">Comentario</label>
                    <span class="mdl-textfield__error">Ingrese un comentario</span>
                </div>
            </div>

            <div class="mdl-cell mdl-cell--8-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <input name="MR_iptArchivo" id="MR_iptArchivo" type="file" />
            </div>

            <div
                class="mdl-cell mdl-cell--4-col mdl-cell--2-col-tablet mdl-cell--1-col-phone mdl-typography--text-right mdl-cell--middle">
                <button class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--raised"
                    id="MR_btnAgregarArchivo"><i class="material-icons">note_add</i>Agregar archivo</button>
            </div>

            <div class="mdl-cell mdl-cell--12-col">
                <table class="mdl-data-table mdl-js-data-table" width="100%" id="cntArchivosCargados">
                    {{listadoArchivosGuardados}}
                </table>
            </div>
        </div>
    </div>
    <!--
	<div class="mdl-cell mdl-cell--3-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
		<div class="mdl-grid mdl-grid--no-margin_ext">

			<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<p><small><strong>Acciones del fondo:</strong></small></p>

				{%if listaPersonaAcciones is not empty %}
					{%for personaAccion in listaPersonaAcciones %}
					<div class="mdl-list__item mdl-list__item--three-line">
						<span class="mdl-list__item-primary-content">
							{% if personaAccion['prs_foto_perfil'] == 1 %}
							<i class="material-icons mdl-list__item-avatar" style="background: url(/svc/img/x40/fotoperfil_foto-{{ personaAccion['prs_id'] }}.png) center center;"></i>
							{% else %} 
							<i class="material-icons mdl-list__item-avatar">person</i>
							{% endif %}
							<span>{{ personaAccion['prs_nombres_format'] }} {{ personaAccion['prs_apellido_paterno_format'] }} {{ personaAccion['prs_apellido_materno_format'] }}</span>
							{#<span style="color: #087A9E">/ {{ personaAccion['prs_cargo_format'] }}</span>#}
							{% if personaAccion['foa_observacion'] != '' %}
							<div id="{{ personaAccion['foa_observacion'] }}" class="icon material-icons">textsms</div>
							<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="{{ personaAccion['foa_observacion'] }}">
								{{ personaAccion['foa_observacion'] }}
							</div>
							{% endif %}
							<span class="mdl-list__item-text-body">
								<small><strong>{{ personaAccion['foa_tipo_format'] }} el</strong></small>
								{{personaAccion['foa_fecha_registro_format']}} a las {{personaAccion['foa_hora_registro_format']}}
							</span>
						</span>
					</div>
					{%endfor%}
				{%endif%}
			</div>
		</div>
	</div>
	-->
</div>

<script type="text/javascript" charset="utf-8">
    kendo.culture("es-PE");

    var dataSourceListadoRendicionDetalle = new kendo.data.DataSource({
        transport: {
            read: {
                url: "/fondos/wsg/procesos-modificar-rendicion/lista-rendicion-detalle/",
                dataType: "jsonp",
                type: 'post',
                data: {idRendicion: {{ rsFondoRendicion['fre_id']}} }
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

    var grid = $("#gridListadoRendicionDetalle").kendoGrid({
        dataSource: dataSourceListadoRendicionDetalle,
        height: 580,
        sortable: true,
        pageable: {
            refresh: true,
            buttonCount: 5
        },
        detailInit: listaSubItemsFondoRendicionDetalle,
        columns: [{
                field: "",
                title: '',
                width: "35px",
                template: "#= tpl_opciones #",
                sortable: false,
                filterable: false
            },
            { field: "&nbsp;", width: "30px", template: "#= tool #", sortable: false },
            {
                field: "estado",
                width: '70px',
                title: 'Estado Item',
                template: "#= tpl_estado #",
                sortable: false
            },
            {
                field: "estado_documento",
                width: '80px',
                title: 'Estado Documento',
                template: "#= tpl_estado_documento #",
                sortable: false
            },
            { field: "tipo_documento", width: "70px", title: "Tipo Documento", sortable: false },
            { field: "fondo_motivo", width: "200px", title: "Motivo", sortable: false },
            { field: "fondo_monto_estimado", width: "60px", title: "M. Estimado", sortable: false },
            {
                width: "60px",
                title: "M. Entregado",
                template: "#= tpl_rendicion_monto_entregado #",
                sortable: false
            },
            { field: "fondo_monto_real", width: "60px", title: "M. Real", sortable: false },
            {
                width: "60px",
                title: "M. Devuelto",
                template: "#= tpl_rendicion_monto_devuelto #",
                sortable: false
            },
            { field: "es_padre", width: "50px", title: "Es padre?" } // Oculto
        ],
        dataBound: function() {
            UpdateMDL();

            var dataSource = this.dataSource;

            this.element.find('tr.k-master-row').each(function() {
                var row = $(this);
                var data = dataSource.getByUid(row.data('uid'));

                if (data.get('es_padre') == 0) {
                    row.find('.k-hierarchy-cell a').css({ display: "none", cursor: 'default' })
                        .click(function(e) { e.stopImmediatePropagation(); return false; });
                } else {
                    grid.expandRow("tr[data-uid='" + data.uid + "']");
                }
            });

            $('.MR_linkEntregaItem').click(function(e) {
                e.preventDefault();

                _idItemRendicion = $(this).data('iditemrendicion');

                MainDialog({
                    tipo: 'prompt',
                    titulo: 'Entregar efectivo',
                    tipoContenido: 'ajax',
                    idDialog: '#BP_DialogPromptSmall',
                    contenido: {
                        url: '/fondos/wsg/procesos-modificar-rendicion/contenido-entregar-item-rendicion/',
                        datos: {idItemRendicion: _idItemRendicion},
                        frmAjx: {
                            idFrm: '#MR_frmEntregarItemRendicion',
                            success: function(data) {
                                if (data.status == 1) {
                                    if (data.error.MR_iptMontoEntregado !== undefined &&
                                        data.error.MR_iptMontoEntregado != '') {
                                        SetErrMDL('#MR_iptMontoEntregado', false);
                                    }
                                } else if (data.status == 2) {
                                    dataSourceListadoRendicionDetalle.read();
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

            $('.MR_linkVerDocumento').click(function(e) {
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

            $('.MR_linkDevolverItem').click(function(e) {
                e.preventDefault();

                _idItemRendicion = $(this).data('iditemrendicion');

                MainDialog({
                    tipo: 'prompt',
                    titulo: 'Devolver efectivo',
                    tipoContenido: 'ajax',
                    idDialog: '#BP_DialogPromptSmall',
                    contenido: {
                        url: '/fondos/wsg/procesos-modificar-rendicion/contenido-devolver-item-rendicion/',
                        datos: {idItemRendicion: _idItemRendicion},
                        frmAjx: {
                            idFrm: '#MR_frmDevolverItemRendicion',
                            success: function(data) {
                                if (data.status == 1) {
                                    if (data.error.MR_iptMontoDevuelto !== undefined &&
                                        data.error.MR_iptMontoDevuelto != '') {
                                        SetErrMDL('#MR_iptMontoDevuelto', false);
                                    }
                                } else if (data.status == 2) {
                                    dataSourceListadoRendicionDetalle.read();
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

            $('.MR_linkCompletarItem').click(function(e) {
                e.preventDefault();

                var _idItemRendicion = $(this).data('iditemrendicion');
                var _idDocumento = $(this).data('iddocumento');

                MainDialog({
                    tipo: 'confirm',
                    titulo: 'Precaución!',
                    contenido: 'Esta por completar el item de esta rendición. ¿Desea continuar? ',
                    idDialog: '#BP_DialogConfirm',
                    botones: {
                        aceptar: {
                            idAceptar: '#BP_btnDialogConfirmar',
                            visible: true,
                            click: function() {
                                $.ajax({
                                        method: 'POST',
                                        url: '/fondos/wsg/procesos-modificar-rendicion/completar-item-rendicion',
                                        data: {idItemRendicion: _idItemRendicion, idDocumento: _idDocumento}
                                    })
                                    .done(function(jsn) {
                                        dataSourceListadoRendicionDetalle.read();
                                    });
                            }
                        },
                        cancelar: {
                            idCancelar: '#BP_btnDialogCancelar'
                        }
                    }
                });
            });

            $('.MR_buttonEntregaItem').click(function(e) {
                e.preventDefault();

                var _idItemRendicion = $(this).data('iditemrendicion');
                var _itemMontoEstimado = $(this).data('montosolicitado');

                $.ajax({
                        method: 'POST',
                        url: '/fondos/wsg/procesos-modificar-rendicion/entregar-item-rendicion',
                        data: {MR_iptIdItemRendicion: _idItemRendicion, MR_iptMontoEntregado: _itemMontoEstimado}
                    })
                    .done(function(jsn) {
                        dataSourceListadoRendicionDetalle.read();
                    });
            });

            $('.MR_buttonCompletarItem').click(function(e) {
                e.preventDefault();

                var _idItemRendicion = $(this).data('iditemrendicion');
                var _idDocumento = $(this).data('iddocumento');

                $.ajax({
                        method: 'POST',
                        url: '/fondos/wsg/procesos-modificar-rendicion/completar-item-rendicion',
                        data: {idItemRendicion: _idItemRendicion, idDocumento: _idDocumento}
                    })
                    .done(function(jsn) {
                        dataSourceListadoRendicionDetalle.read();
                    });
            });
        }
    }).data("kendoGrid");

    grid.hideColumn("es_padre");

    var dataSourceListadoItems = new kendo.data.DataSource({
        transport: {
            read: {
                url: "/fondos/wsg/procesos-listado-fondos/listado-fondo-detalle/",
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
        }
    });

    var gridItems = $("#gridListadoItems").kendoGrid({
        dataSource: dataSourceListadoItems,
        height: 580,
        sortable: true,
        pageable: {
            refresh: true,
            buttonCount: 5
        },
        columns: [
            { field: "", width: "5px", title: "" },
            { field: "monto_estimado", width: "30px", title: "Monto Solicitado" },
            { field: "motivo", width: "120px", title: "Descripción del item" },
        ],
        dataBound: function() {
            UpdateMDL();
        }
    }).data("kendoGrid");

    function listaSubItemsFondoRendicionDetalle(e) {

        mainDataSourceSubItemsFondoRendicionDetalle = new kendo.data.DataSource({
            transport: {
                read: {
                    url: "/fondos/wsg/procesos-modificar-rendicion/listado-sub-items-fondo-rendicion-detalle/",
                    dataType: "jsonp",
                    type: 'post',
                    data:{idFondoDetalle: e.data.idfondodetalle}
                }
            },
            pageSize: 150,
            schema: {
                data: 'data'
            }
        });

        $("<div/>").appendTo(e.detailCell).kendoGrid({
            dataSource: mainDataSourceSubItemsFondoRendicionDetalle,
            sortable: false,
            scrollable: false,
            autoBind: true,
            columns: [{
                    field: "",
                    title: '',
                    width: "35px",
                    template: "#= tpl_opciones #",
                    sortable: false,
                    filterable: false
                },
                { field: "&nbsp;", width: "30px", template: "#= tool #", sortable: false },
                {
                    field: "estado",
                    width: '70px',
                    title: 'Estado Item',
                    template: "#= tpl_estado #",
                    sortable: false
                },
                {
                    field: "estado_documento",
                    width: '80px',
                    title: 'Estado Documento',
                    template: "#= tpl_estado_documento #",
                    sortable: false
                },
                { field: "tipo_documento", width: "70px", title: "Tipo Documento", sortable: false },
                { field: "fondo_motivo", width: "200px", title: "Motivo", sortable: false },
                { field: "fondo_monto_estimado", width: "60px", title: "M. Estimado", sortable: false },
                {
                    width: "60px",
                    title: "M. Entregado",
                    template: "#= tpl_rendicion_monto_entregado #",
                    sortable: false
                },
                { field: "fondo_monto_real", width: "60px", title: "M. Real", sortable: false },
                {
                    width: "60px",
                    title: "M. Devuelto",
                    template: "#= tpl_rendicion_monto_devuelto #",
                    sortable: false
                }
            ],
            dataBound: function() {
                UpdateMDL();

                $('.MR_linkVerDocumento').click(function(e) {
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

                $('.MR_linkDevolverItem').click(function(e) {
                    e.preventDefault();

                    var _idItemRendicion = $(this).data('iditemrendicion');

                    MainDialog({
                        tipo: 'prompt',
                        titulo: 'Devolver efectivo',
                        tipoContenido: 'ajax',
                        idDialog: '#BP_DialogPromptSmall',
                        contenido: {
                            url: '/fondos/wsg/procesos-modificar-rendicion/contenido-devolver-item-rendicion/',
                            datos: {idItemRendicion: _idItemRendicion},
                            frmAjx: {
                                idFrm: '#MR_frmDevolverItemRendicion',
                                success: function(data) {
                                    if (data.status == 1) {
                                        if (data.error.MR_iptMontoDevuelto !==
                                            undefined && data.error
                                            .MR_iptMontoDevuelto != '') {
                                            SetErrMDL('#MR_iptMontoDevuelto', false);
                                        }
                                    } else if (data.status == 2) {
                                        dataSourceListadoRendicionDetalle.read();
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

                $('.MR_linkCompletarItem').click(function(e) {
                    e.preventDefault();

                    var _idItemRendicion = $(this).data('iditemrendicion');
                    var _idDocumento = $(this).data('iddocumento');

                    MainDialog({
                        tipo: 'confirm',
                        titulo: 'Precaución!',
                        contenido: 'Esta por completar el item de esta rendición. ¿Desea continuar? ',
                        idDialog: '#BP_DialogConfirm',
                        botones: {
                            aceptar: {
                                idAceptar: '#BP_btnDialogConfirmar',
                                visible: true,
                                click: function() {
                                    $.ajax({
                                            method: 'POST',
                                            url: '/fondos/wsg/procesos-modificar-rendicion/completar-item-rendicion',
                                            data: {idItemRendicion: _idItemRendicion, idDocumento: _idDocumento}
                                        })
                                        .done(function(jsn) {
                                            dataSourceListadoRendicionDetalle
                                                .read();
                                        });
                                }
                            },
                            cancelar: {
                                idCancelar: '#BP_btnDialogCancelar'
                            }
                        }
                    });
                });

                $('.MR_buttonCompletarItem').click(function(e) {
                    e.preventDefault();

                    var _idItemRendicion = $(this).data('iditemrendicion');
                    var _idDocumento = $(this).data('iddocumento');

                    $.ajax({
                            method: 'POST',
                            url: '/fondos/wsg/procesos-modificar-rendicion/completar-item-rendicion',
                            data: {idItemRendicion: _idItemRendicion, idDocumento: _idDocumento}
                        })
                        .done(function(jsn) {
                            dataSourceListadoRendicionDetalle.read();
                        });
                });
            }
        });
    }

    var _idRendicion = "{{ rsFondoRendicion['fre_id'] }}";

    $('#MR_btnAgregarArchivo').click(function(e) {
    e.preventDefault();

    var _MR_iptTipoArchivo = $('#MR_iptTipoArchivo').val();
    var _MR_iptCodigoArchivo = $('#MR_iptCodigoArchivo').val();
    var _MR_iptComentarioArchivo = $('#MR_iptComentarioArchivo').val();
    var _MR_iptMonto = $('#MR_iptMonto').val();
    var _MR_iptIsFondoNuevo = $('#MR_iptIsFondoNuevo').val();

    $.ajax({
        method: 'POST',
        url: '/fondos/wsg/procesos-modificar-rendicion/agregar-archivo',
        data: {
            idRendicion: _idRendicion,
            MR_iptTipoArchivo: _MR_iptTipoArchivo,
            MR_iptCodigoArchivo: _MR_iptCodigoArchivo,
            MR_iptComentarioArchivo: _MR_iptComentarioArchivo,
            MR_iptMonto: _MR_iptMonto,
            MR_iptIsFondoNuevo: _MR_iptIsFondoNuevo,
        }
    }).done(function(jsn) {
            if (jsn.status == 1) {
                console.log(jsn.error);
                if (jsn.error.MR_iptMonto !== undefined && jsn.error.MR_iptMonto != '') {
                    SetErrMDL('#MR_iptMonto', false);
                }
                if (jsn.error.MR_iptTipoArchivo !== undefined && jsn.error.MR_iptTipoArchivo != '') {
                    SetErrMDL('#MR_iptTipoArchivo', false);
                }
                if (jsn.error.MR_iptCodigoArchivo !== undefined && jsn.error.MR_iptCodigoArchivo !=
                    '') {
                    SetErrMDL('#MR_iptCodigoArchivo', false);
                }
                if (jsn.error.error_falta_archivo !== undefined && jsn.error.error_falta_archivo !=
                    '') {
                    alert(jsn.error.error_falta_archivo);
                }
                if (jsn.error.MR_iptMontoExcedido !== undefined && jsn.error.MR_iptMontoExcedido !=
                    '') {
                    alert(jsn.error.MR_iptMontoExcedido);
                }
            } else if (jsn.status == 2) {
                $(".k-upload-files > li").remove();

                $('#cntArchivosCargados').load('/fondos/wsg/procesos-modificar-rendicion/cargar-lista-archivos', {idRendicion: _idRendicion}, function(response, status, xhr){
                if (status == 'success') {
                    UpdateMDL();
                }
            });

        ClsErrMDL('#MR_iptTipoArchivo'); RtrMDL('#MR_iptTipoArchivo'); ClsErrMDL(
            '#MR_iptCodigoArchivo'); RtrMDL('#MR_iptCodigoArchivo'); ClsErrMDL(
            '#MR_iptComentarioArchivo'); RtrMDL('#MR_iptComentarioArchivo'); ClsErrMDL(
            '#MR_iptMonto'); RtrMDL('#MR_iptMonto');
    }
    });
    });

    $("#MR_iptArchivo").kendoUpload({
        async: {
            saveUrl: "/fondos/wsg/procesos-modificar-rendicion/cargar-archivo/",
            removeUrl: "/fondos/wsg/procesos-modificar-rendicion/remover-archivo/",
            autoUpload: true
        },
        multiple: false,
        showFileList: true,
        localization: {
            select: "Seleccione archivo"
        },
        select: function(e) {
            $.each(e.files, function(index, value) {

                if (value.extension != '.pdf' && value.extension != '.PDF' && value.extension !=
                    '.png' && value.extension != '.PNG' &&
                    value.extension != '.jpg' && value.extension != '.JPG') {
                    MainDialog({
                        tipo: 'alert',
                        titulo: 'Advertencia!',
                        contenido: 'Solo se pueden adjuntar archivos con extensión .pdf, .png o .jpg',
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
        }
    });

    $(document).on('click', '.MR_btnBorrarArchivo', function(e) {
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
                                url: '/fondos/wsg/procesos-modificar-rendicion/borrar-archivo',
                                data: {idArchivo: _idArchivo}
                            })
                            .done(function(jsn) {
                                $('#cntArchivosCargados').load('/fondos/wsg/procesos-modificar-rendicion/cargar-lista-archivos', {idRendicion: _idRendicion}, function(response, status, xhr){
                                if (status == 'success') {
                                    UpdateMDL();
                                }
                            });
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

        $('#VR_btnVolverListadoRendiciones').click(function(e) {
            e.preventDefault();
            location.href = '/#fondos/listado-fondos';
        });
    }
</script>