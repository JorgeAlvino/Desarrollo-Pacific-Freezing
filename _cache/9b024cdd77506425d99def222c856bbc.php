<div class="mdl-grid mdl-grid--no-spacing">
    <div class="mdl-cell mdl-cell--12-col">
        <div class="mdl-cell mdl-cell--12-col">
            <h4>Listado de Fondos</h4>
        </div>
    </div>

    <div
        class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-shadow--2dp">
        <div class="mdl-grid">
            <div class="mdl-cell mdl-cell--12-col">
                <div id="gridListadoFondos" class="k-grid-resizable-_ext"></div>
            </div>
        </div>
    </div>
</div>

<style>
    .por_ingresar {
        background-color: #ADD7F3;
    }

    .por_aprobar {
        background-color: #4C9ACD;
    }

    .por_sustentar {
        background-color: #B2BABB;
    }
</style>

<script type="text/x-kendo-template" id="tplTools">
	<div class="ui stackable grid container" style="width:100%;">
		<div class="eight wide tablet eight wide computer column">
		 <?php if (!$inhabilitar) { ?>
            <button type="button" id="LF_btnRegistrarFondo" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"><i class="material-icons">add</i> SOLICITAR FONDO</button>  
		<?php } ?>
		</div>
		<div class="eight wide tablet eight wide computer right aligned column">
			<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="LF_btnDescargarFondos"> <i class="material-icons">file_download</i> EXPORTAR A EXCEL</button>
		</div>
	</div>

</script>

<script type="text/javascript" charset="utf-8">
    kendo.culture("es-PE");

    var mainDataSourceListadoFondos = new kendo.data.DataSource({
        transport: {
            read: {
                url: "/fondos/wsg/procesos-listado-fondos/listado-fondos/",
                dataType: "jsonp",
                type: 'post'
            },
            parameterMap: function(options) {
                var object = {};
                object.params = JSON.stringify($.makeArray(options));
                return object;
            }
        },
        pageSize: 100,
        serverPaging: true,
        serverFiltering: true,
        serverSorting: true,
        schema: {
            data: 'data',
            total: 'count',
            model: {
                id: "idfondo",
                fields: {
                    estado: {type: "enums", editable: false},
                    periodo: {type: "enums", editable: false},
                    semana: {type: "string", editable: false},
                    codigo: {type: "string", editable: false},
                    empresa: {type: "enums", editable: false},
                    localidad: {type: "enums", editable: false},
                    area: {type: "string", editable: false},
                    tipo_pago: {type: "enums", editable: false},
                    forma_pago: {type: "enums", editable: false},
                    tipo_moneda: {type: "enums", editable: false},
                    f_registro: {type: "date", editable: false},
                    h_registro: {type: "date", editable: false},
                    motivo_fondo: {type: "string", editable: false},
                    creador: { type: "string", editable: false }
                }
            }
        },
        <?php if ($params != '') { ?>
        <?php if ($params['page'] != '') { ?>
        page: <?= $params['page'] ?>,
        <?php } ?>
        <?php if ($params['sort'] != '') { ?>
        sort: <?= $params['sort'] ?>,
        <?php } ?>
        <?php if ($params['filter'] != '') { ?>
        filter: <?= $params['filter'] ?>,
        <?php } ?>
        <?php } ?>
    });

    var grid = $("#gridListadoFondos").kendoGrid({
        toolbar: kendo.template($("#tplTools").html()),
        dataSource: mainDataSourceListadoFondos,
        height: 550,
        filterable: {
            messages: {
                info: "Filtrar Lista:",
                filter: "Filtrar",
                clear: "Limpiar",
                isTrue: "custom is true",
                isFalse: "custom is false",
                and: "Y",
                or: "O"
            },
            operators: {
                string: {
                    eq: "Igual a",
                    neq: "No es igual a",
                    startswith: "Empieza con",
                    contains: "Contiene",
                    endswith: "Termina con"
                },
                number: {
                    eq: "Igual a",
                    neq: "No es igual a",
                    gte: "Es mayor o igual a",
                    gt: "Es mayor que",
                    lte: "Es menor o igual que",
                    lt: "Es menor que"
                },
                date: {
                    eq: "Es igual a",
                    neq: "No es igual a",
                    gte: "Es después o igual a",
                    gt: "Es después",
                    lte: "Es anterior o igual a",
                    lt: "Es anterior a"
                },
                enums: {
                    eq: "Es igual a",
                    neq: "No es igual a"
                },
            }
        },
        scrollable: true,
        sortable: false,
        pageable: {
            refresh: true,
            buttonCount: 5,
            messages: {
                display: "Listando {0}-{1} de {2} registros"
            }
        },
        autoBind: true,
        detailInit: listaFondoDetalle,
        columns: [
            { field: "", width: "100px", template: "#= tool #", sortable: false },
            { field: "idfondo", title: 'Nro.', width: '150px', filterable: false },
            { field: "estado", title: 'Estado', width:'150px', template: "#= tpl_estado #", filterable: {ui: estadoFiltro}},
            { field: "tipo_fondo", title: 'Tipo Fondo', width: '150px', filterable: {ui: estadoTipoFondo} },
            { field: "prioridad", title: 'Prioridad', width:'150px', template: "#= tpl_prioridad #", filterable: {ui: prioridadFiltro}},
            { field: "codigo", title: 'Código', width: '150px', filterable: true },
            { field: "creador", title: 'Creador', width: '200px', filterable: true },
            { field: "tipo_pago", title: 'T. Pago', width: '150px', filterable: false },
            { field: "forma_pago", title: 'F. Pago', width:'150px', filterable: {ui: formaPagoFiltro}},
            {
                field: "motivo_fondo",
                title: 'Motivo',
                width: '150px',
                filterable: true,
                template: "#= tpl_motivo_fondo #",
            },
            {
                title: "Resumen del fondo",
                headerAttributes: { style: "text-align: center; color: #B89B53; font-weight: bold;" },
                columns: [{
                        field: "numero_items",
                        title: 'N. Items',
                        width: '150px',
                        filterable: false,
                        attributes: { style: 'color: darkblue;' }
                    },
                    {
                        field: "sumatoria_estimado",
                        title: 'Σ Solicitado',
                        width: '150px',
                        filterable: false,
                        attributes: { style: 'color: darkviolet;' }
                    },
                    {
                        field: "sumatoria_entregado",
                        title: 'Σ Entregado',
                        width: '150px',
                        filterable: false,
                        attributes: { style: 'color: darkviolet;' }
                    },
                    {
                        field: "sumatoria_sustentado",
                        title: 'Σ Sustentado',
                        width: '150px',
                        filterable: false,
                        attributes: { style: 'color: darkgreen;' }
                    }, {
                        field: "sumatoria_real",
                        title: 'Σ Real',
                        width: '150px',
                        filterable: false,
                        attributes: { style: 'color: darkgreen;' }
                    }
                ]
            },
            { field: "localidad", title: 'Localidad', width: '150px', filterable: true },
            { field: "area", title: 'Área', width: '150px', filterable: true },
            { field: "periodo", title: 'Año', width: '150px', filterable: true },
            { field: "semana", title: 'Sem.', width: '150px', filterable: true },
            { field: "f_registro", title: 'F. Registro', width:'150px', format:"{0:dd/MM/yyyy}", filterable: true}
            //{ field: "h_registro", title: 'H. Registro',width:'100px', format:"{0:t}", filterable: false}
        ],
        editable: false,
        dataBound: function(e) {
            UpdateMDL();

            var _listadoFondosPendientes = JSON.parse('<?= $listadoFondosPendientes ?>');
            var dataView = this.dataSource.view();

            for (var i = 0; i < dataView.length; i++) {
                for (f_estado in _listadoFondosPendientes) {
                    for (enumeracion in _listadoFondosPendientes[f_estado]) {
                        //console.log(f_estado);
                        if (f_estado == 'FONDOS_POR_INGRESAR') {
                            if (dataView[i].idfondo == _listadoFondosPendientes[f_estado][enumeracion]) {
                                var uid = dataView[i].uid;
                                $("#gridListadoFondos tbody").find("tr[data-uid=" + uid + "]").removeClass(
                                    "k-alt");
                                $("#gridListadoFondos tbody").find("tr[data-uid=" + uid + "]").addClass(
                                    "por_ingresar");
                            }
                        } else if (f_estado == 'FONDOS_POR_APROBAR' || f_estado ==
                            'FONDOS_PENDIENTES_POR_APROBAR') {
                            if (dataView[i].idfondo == _listadoFondosPendientes[f_estado][enumeracion]) {
                                var uid = dataView[i].uid;
                                $("#gridListadoFondos tbody").find("tr[data-uid=" + uid + "]").removeClass(
                                    "k-alt");
                                $("#gridListadoFondos tbody").find("tr[data-uid=" + uid + "]").addClass(
                                    "por_aprobar");
                            }
                        } else if (f_estado == 'FONDOS_POR_SUSTENTAR') {
                            if (dataView[i].idfondo == _listadoFondosPendientes[f_estado][enumeracion]) {
                                var uid = dataView[i].uid;
                                $("#gridListadoFondos tbody").find("tr[data-uid=" + uid + "]").removeClass(
                                    "k-alt");
                                $("#gridListadoFondos tbody").find("tr[data-uid=" + uid + "]").addClass(
                                    "por_sustentar");
                            }
                        }
                    }
                }
            }

            $('.LF_linkIngresarFondo').click(function(e) {
                e.preventDefault();

                var _idFondo = $(this).data('idfondo');
                var _dataPost = {idFondo: _idFondo};

                MainDialog({
                    tipo: 'confirm',
                    titulo: 'Precaución!',
                    contenido: 'Está por ingresar el fondo. ¿Desea continuar?',
                    idDialog: '#BP_DialogConfirm',
                    botones: {
                        aceptar: {
                            idAceptar: '#BP_btnDialogConfirmar',
                            visible: true,
                            click: function() {
                                $.ajax({
                                    method: 'POST',
                                    url: '/fondos/wsg/procesos-listado-fondos/ingresar-fondo',
                                    data: _dataPost
                                }).done(function(jsn) {
                                    mainDataSourceListadoFondos.read();
                                });
                            }
                        },
                        cancelar: {
                            idCancelar: '#BP_btnDialogCancelar'
                        }
                    }
                });
            });

            $('.LF_linkAprobarFondo').click(function(e) {
                e.preventDefault();

                var _idFondo = $(this).data('idfondo');
                var _dataPost = {idFondo: _idFondo};

                MainDialog({
                    tipo: 'confirm',
                    titulo: 'Precaución!',
                    contenido: 'Está por aprobar el fondo. Recuerde que si es un fondo en efectivo, se genera una rendición. ¿Desea continuar?',
                    idDialog: '#BP_DialogConfirm',
                    botones: {
                        aceptar: {
                            idAceptar: '#BP_btnDialogConfirmar',
                            visible: true,
                            click: function() {
                                $.ajax({
                                    method: 'POST',
                                    url: '/fondos/wsg/procesos-listado-fondos/aprobar-fondo',
                                    data: _dataPost
                                }).done(function(jsn) {
                                    mainDataSourceListadoFondos.read();
                                });
                            }
                        },
                        cancelar: {
                            idCancelar: '#BP_btnDialogCancelar'
                        }
                    }
                });
            });

            $('.LF_linkDesaprobarFondo').click(function(e) {
                e.preventDefault();

                var _idFondo = $(this).data('idfondo');

                MainDialog({
                    tipo: 'prompt',
                    titulo: 'Desaprobar fondo',
                    tipoContenido: 'ajax',
                    idDialog: '#BP_DialogPromptMedium',
                    contenido: {
                        url: '/fondos/wsg/procesos-listado-fondos/contenido-desaprobar-fondo',
                        datos: {idFondo: _idFondo},
                        frmAjx: {
                            idFrm: '#LF_frmDesaprobarFondo',
                            success: function(data) {
                                if (data.status == 1) {
                                    if (data.error.LF_motivo !== undefined && data.error
                                        .LF_motivo != '') {
                                        SetErrMDL('#LF_motivo', false);
                                    }
                                } else if (data.status == 2) {
                                    mainDataSourceListadoFondos.read();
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

            $('.LF_linkCancelarFondo').click(function(e) {
                e.preventDefault();

                var _idFondo = $(this).data('idfondo');

                MainDialog({
                    tipo: 'prompt',
                    titulo: 'Cancelar fondo',
                    tipoContenido: 'ajax',
                    idDialog: '#BP_DialogPromptMedium',
                    contenido: {
                        url: '/fondos/wsg/procesos-listado-fondos/contenido-cancelar-fondo',
                        datos: {idFondo: _idFondo},
                        frmAjx: {
                            idFrm: '#LF_frmCancelarFondo',
                            success: function(data) {
                                if (data.status == 1) {
                                    if (data.error.LF_motivo !== undefined && data.error
                                        .LF_motivo != '') {
                                        SetErrMDL('#LF_motivo', false);
                                    }
                                    if (data.error.error_items_en_proceso !==
                                        undefined && data.error
                                        .error_items_en_proceso != '') {
                                        alert(data.error.error_items_en_proceso);
                                    }
                                } else if (data.status == 2) {
                                    mainDataSourceListadoFondos.read();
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

            $('.LF_linkEliminarFondo').click(function(e) {
                e.preventDefault();

                var _idFondo = $(this).data('idfondo');

                MainDialog({
                    tipo: 'confirm',
                    titulo: 'Advertencia!',
                    contenido: '¿Desea eliminar la solicitud de fondo junto a los items que estan en petición?.',
                    idDialog: '#BP_DialogConfirm',
                    botones: {
                        aceptar: {
                            idAceptar: '#BP_btnDialogConfirmar',
                            visible: true,
                            click: function() {
                                $.ajax({
                                    method: 'POST',
                                    url: '/fondos/wsg/procesos-listado-fondos/eliminar-fondo',
                                    data: {idFondo: _idFondo}
                                }).done(function(jsn) {
                                    mainDataSourceListadoFondos.read();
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

    function listaFondoDetalle(e) {
        mainDataSourceFondoDetalle = new kendo.data.DataSource({
            transport: {
                read: {
                    url: "/fondos/wsg/procesos-listado-fondos/listado-fondo-detalle/",
                    dataType: "jsonp",
                    type: 'post',
                    data: {
                        idFondo: e.data.idfondo
                    }
                }
            },
            pageSize: 40,
            schema: {
                data: 'data',
                total: 'count',
            }
        });

        $.ajax({
            method: 'POST',
            url: '/fondos/wsg/procesos-listado-fondos/listado-fondo-detalle/',
            data: {
                idFondo: e.data.idfondo
            }
        }).done(function(jsn) {
            var result = jsn.substring(1, jsn.length - 1);
            var rsp = $.parseJSON(result);

            if (rsp.nuevo == 1) {
                $("<div/>").appendTo(e.detailCell).kendoGrid({
                    dataSource: mainDataSourceFondoDetalle,
                    sortable: false,
                    scrollable: false,
                    autoBind: true,
                    columns: [
                        { field: "monto_estimado", width: "30px", title: "Monto Solicitado" },
                        { field: "motivo", width: "120px", title: "Descripción del item" },
                    ]
                });
            } else if (rsp.nuevo == 0) {
                $("<div/>").appendTo(e.detailCell).kendoGrid({
                    dataSource: mainDataSourceFondoDetalle,
                    sortable: false,
                    scrollable: false,
                    autoBind: true,
                    columns: [{
                            title: 'Estado item fondo',
                            width: '60px',
                            template: "#= tpl_estado_item_fondo #"
                        },
                        {
                            title: "Estado item rendición",
                            width: '60px',
                            template: "#= tpl_estado_item_rendicion #"
                        },
                        { field: "motivo", width: "240px", title: "Descripción del item" },
                        { field: "monto_estimado", width: "50px", title: "Monto Estimado" },
                        { field: "monto_real", width: "50px", title: "Monto Real" },
                        { field: "tipo_documento", width: "60px", title: "Sustento item" },
                        //{ field: "ruc_proveedor", width: "50px", title: "RUC/DNI"},
                        //{ field: "nombre_proveedor", width: "120px", title: "Razón Social"},
                        //{ field: "serie_numero", width: "90px", title: "Serie-Numero"}
                        { title: 'Nota R.', width: '30px', template: "#= tpl_motivo_registro #" },
                        { title: 'Nota C.', width: '30px', template: "#= tpl_motivo_cancelacion #" }
                    ]
                });
            }
        });
    }

    function estadoFiltro(element) {
        element.kendoDropDownList({
            dataSource: {
                transport: {
                    read: {
                        dataType: "json",
                        url: "/fondos/wsg/procesos-listado-fondos/json-estados/"
                    }
                }
            },
            dataTextField: "name",
            dataValueField: "id",
            optionLabel: "-- Seleccione --"
        });
    }

    function estadoTipoFondo(element) {
        element.kendoDropDownList({
            dataSource: {
                transport: {
                    read: {
                        dataType: "json",
                        url: "/fondos/wsg/procesos-listado-fondos/json-tipo-fondo/"
                    }
                }
            },
            dataTextField: "name",
            dataValueField: "id",
            optionLabel: "-- Seleccione --"
        });
    }

    function prioridadFiltro(element) {
        element.kendoDropDownList({
            dataSource: {
                transport: {
                    read: {
                        dataType: "json",
                        url: "/fondos/wsg/procesos-listado-fondos/json-prioridades/"
                    }
                }
            },
            dataTextField: "name",
            dataValueField: "id",
            optionLabel: "-- Seleccione --"
        });
    }

    function formaPagoFiltro(element) {
        element.kendoDropDownList({
            dataSource: {
                transport: {
                    read: {
                        dataType: "json",
                        url: "/fondos/wsg/procesos-listado-fondos/json-formas-pago/"
                    }
                }
            },
            dataTextField: "name",
            dataValueField: "id",
            optionLabel: "-- Seleccione --"
        });
    }

    var startPage = function() {

        $('#LF_btnRegistrarFondo').click(function(e) {
            e.preventDefault();
            location.href = '/#fondos/registro-fondo';
        });

        $("#LF_btnDescargarFondos").click(function(e) {
            e.preventDefault();

            var _linkDescargaXls = '/fondos/wsg/procesos-listado-fondos/descargar-excel-fondos/';

            if (_linkDescargaXls !== undefined || _linkDescargaXls != '') {
                newWindow = window.open(_linkDescargaXls, '_blank');

                if (newWindow == null || typeof(newWindow) == 'undefined') {
                    MainDialog({
                        tipo: 'alert',
                        titulo: 'Advertencia!',
                        contenido: 'Al parecer su navegador tiene bloqueado las ventanas emergentes.<br/><br/> Pruebe abriendo el siguiente link para la descarga: <a href="' +
                            _linkDescargaXls + '" target="_blank"></a>',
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

    }
</script>