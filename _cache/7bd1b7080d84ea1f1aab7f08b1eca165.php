<div class="mdl-grid mdl-grid--no-spacing">
    <div class="mdl-cell mdl-cell--12-col">
        <div class="mdl-cell mdl-cell--12-col">
            <h4>Listado de pedidos: lista por pedidos</h4>
        </div>
    </div>

    <div
        class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-shadow--2dp">
        <div class="mdl-grid">
            <div class="mdl-cell mdl-cell--12-col">
                <div id="gridListadoPedido" class="k-grid-resizable-_ext"></div>
            </div>
        </div>
    </div>

</div>

<script type="text/x-kendo-template" id="tplToolListaPedido">

<div class="ui stackable grid container" style="width:100%;">
	<div class="six wide tablet four wide computer column">
	<?php if (!$inhabilitar) { ?>
            <button type="button" id="LP_btnRegistroPedido" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i class="material-icons">add</i> Registro pedido</button>  
	<?php } ?>
	</div>
	<div class="six wide tablet four wide computer column">
		<button type="button" id="LP_btnDevoluciones" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i class="material-icons">restore</i> Devolución de Pedidos</button>  
	</div>
	<div class="six wide tablet four wide computer column">
		<label class="category-label" for="tipoLista">Tipo de listado:</label>
        <select id="tipoLista">
			<option value="1"<?php if ($listaTipo == 1) { ?> selected="selected"<?php } ?>>Listar por Pedidos</option>
			<option value="2"<?php if ($listaTipo == 2) { ?> selected="selected"<?php } ?>>Listar por Items</option>
        </select>
	</div>
	<div class="six wide tablet four wide computer right aligned column">
		<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent" id="LP_btnDescargarLista"> <i class="material-icons">file_download</i> Descargar Lista</button>
	</div>
</div>
</script>

<script type="text/javascript" charset="utf-8">
    kendo.culture("es-PE");

    var mainDataSourceListadoPedido = new kendo.data.DataSource({
        transport: {
            read: {
                url: "/pedidos/wsg/procesos-listado-pedido/listado-pedido/",
                dataType: "jsonp",
                type: 'post'
            },
            parameterMap: function(options) {
                var object = {};
                object.params = JSON.stringify($.makeArray(options));
                _parameterMap = object;
                return object;
            }
        },
        pageSize: 100, //100
        serverPaging: true,
        serverFiltering: true,
        serverSorting: true,
        schema: {
            data: 'data',
            total: 'count',
            model: {
                id: "ped_id",
                fields: {
                    estado: {type: "enums", editable: false},
                    codigo: {editable: false, type: "string"},
                    tipo: {type: "enums", defaultValue: {tipoId: 1, tipoNombre: 'Normal'}},
                    empresa: {type: "enums", editable: false},
                    area: {editable: false},
                    persona: {type: "string", editable: false},
                    f_registro: {type: "date", editable: false},
                    h_registro: {type: "date", editable: false},
                    aprobado: {type: "string", editable: false},
                    f_aprobado: {type: "date", editable: false},
                    h_aprobado: {type: "date", editable: false}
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

    var grid = $("#gridListadoPedido").kendoGrid({
        dataSource: mainDataSourceListadoPedido,
        toolbar: kendo.template($("#tplToolListaPedido").html()),
        height: 550,
        filterable: {
            messages: {
                info: "Filtrar Lista:", // sets the text on top of the Filter menu
                filter: "Filtrar", // sets the text for the "Filter" button
                clear: "Limpiar", // sets the text for the "Clear" button

                // when filtering boolean numbers
                isTrue: "custom is true", // sets the text for "isTrue" radio button
                isFalse: "custom is false", // sets the text for "isFalse" radio button

                //changes the text of the "And" and "Or" of the Filter menu
                and: "Y",
                or: "O"
            },
            operators: {
                //filter menu for "string" type columns
                string: {
                    eq: "Igual a",
                    neq: "No es igual a",
                    startswith: "Empieza con",
                    contains: "Contiene",
                    endswith: "Termina con"
                },
                //filter menu for "number" type columns
                number: {
                    eq: "Igual a",
                    neq: "No es igual a",
                    gte: "Es mayor o igual a",
                    gt: "Es mayor que",
                    lte: "Es menor o igual que",
                    lt: "Es menor que"
                },
                //filter menu for "date" type columns
                date: {
                    eq: "Es igual a",
                    neq: "No es igual a",
                    gte: "Es después o igual a",
                    gt: "Es después",
                    lte: "Es anterior o igual a",
                    lt: "Es anterior a"
                },
                //filter menu for foreign key values
                enums: {
                    eq: "Es igual a",
                    neq: "No es igual a"
                }
            }
        },
        //resizable: true,
        //scrollable:true,    
        sortable: {
            mode: "multiple",
            allowUnsort: true
        },
        scrollable: true,
        /*scrollable: {
          virtual: true
        }, */
        pageable: {
            refresh: true,
            buttonCount: 5,
            messages: {
                display: "Listando {0}-{1} de {2} registros"
            }
        },
        autoBind: true,
        detailInit: detailPedidoDetalle,
        columns: [
            { field: "", width: "45px", template: "#= tool #", sortable: false },
            { field: "estado", title: 'Estado', width:'100px', template: "#= tpl_estado #", filterable: {ui: estadoFiltro}},
            { field: "codigo", title: 'Código', width: '100px' },
            { field: "tipo", title: 'Tipo', width:'80px', editor: tipoDropDownEditor, template: "#= tipo.tipoNombre #", filterable: {ui: tipoFiltro}},      
            { field: "empresa", title: 'Empresa', width: '50px', filterable: false },
            { field: "area", title: 'Área', width: '100px' },
            { field: "persona", title: 'Hecho por', width: '150px' },
            { field: "f_registro", title: 'F. Registro', width:'90px', format:"{0:dd/MM/yyyy}"},
            { field: "h_registro", title: 'H. Registro', width:'80px', format:"{0:t}", filterable: false},    
            { field: "aprobado", title: 'Aprobado por', width: '150px' },
            { field: "f_aprobado", title: 'F. Aprobado', width:'90px', format:"{0:dd/MM/yyyy}"},
            { field: "h_aprobado", title: 'H. Aprobado', width:'80px', format:"{0:t}", filterable: false}       
        ],
        editable: true,
        dataBound: function() {
            UpdateMDL();
            $('.LP_lnkVerPedido').click(function(e) {
                e.preventDefault();
                var _idPedido = $(this).data('idpedido');
                var _urlPedido = $(this).attr('href');

                $('#BP_DialogMainXlarge').load(_urlPedido, {idPedido: _idPedido});
                AJS.dialog2("#BP_DialogMainXlarge").show();
            });

            $('.LP_lnkEliminarPedido').click(function(e) {
                e.preventDefault();
                _urlPost = $(this).attr('href');
                _idPedido = $(this).data('idpedido');
                _dataPost = {idPedido: _idPedido};
                //MainDialogConfirm('Advertencia!', '¿Desea eliminar el Pedido junto a los artículos que estan en petición?.', _urlPost, _dataPost, mainDataSourceListadoPedido, 'grid');
                MainDialog({
                    tipo: 'confirm',
                    titulo: 'Advertencia!',
                    contenido: '¿Desea eliminar el Pedido junto a los artículos que estan en petición?.',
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
                                    mainDataSourceListadoPedido.read();
                                });
                            }
                        },
                        cancelar: {
                            idCancelar: '#BP_btnDialogCancelar'
                        }
                    }
                });
            });

            $('.OA_lnkEnAprobacionPedido').click(function(e) {
                e.preventDefault();
                _urlPost = $(this).attr('href');
                _idPedido = $(this).data('idpedido');
                _dataPost = {idPedido: _idPedido};
                MainDialog({
                    tipo: 'confirm',
                    titulo: 'Precaución!',
                    contenido: 'Esta por autorizar el pedido. ¿Desea continuar?',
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
                                    mainDataSourceListadoPedido.read();
                                });
                            }
                        },
                        cancelar: {
                            idCancelar: '#BP_btnDialogCancelar'
                        }
                    }
                });
            });

            $('.OA_lnkAprobarPedido').click(function(e) {
                e.preventDefault();
                _urlPost = $(this).attr('href');
                _idPedido = $(this).data('idpedido');
                _dataPost = {idPedido: _idPedido};
                MainDialog({
                    tipo: 'confirm',
                    titulo: 'Precaución!',
                    contenido: 'Esta por autorizar el pedido. ¿Desea continuar?',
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
                                    mainDataSourceListadoPedido.read();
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

    function estadoFiltro(element) {
        element.kendoDropDownList({
            dataSource: {
                transport: {
                    read: {
                        dataType: "json",
                        url: "/pedidos/wsg/procesos-listado-pedido/json-estados/"
                    }
                }
            },
            dataTextField: "name",
            dataValueField: "id",
            optionLabel: "-- Seleccione --"
        });
    }

    function tipoFiltro(element) {
        element.kendoDropDownList({
            dataSource: {
                transport: {
                    read: {
                        dataType: "json",
                        url: "/pedidos/wsg/procesos-listado-pedido/json-tipo-atencion/"
                    }
                }
            },
            dataTextField: "name",
            dataValueField: "id",
            optionLabel: "-- Seleccione --"
        });
    }

    function empresaFiltro(element) {
        element.kendoDropDownList({
            dataSource: {
                transport: {
                    read: {
                        dataType: "json",
                        url: "/pedidos/wsg/procesos-listado-pedido/json-empresas/"
                    }
                }
            },
            dataTextField: "name",
            dataValueField: "id",
            optionLabel: "-- Seleccione --"
        });
    }

    function tipoDropDownEditor(container, options) {
        if (options.model.id_estado < 2) {
            $('<input required name="' + options.field + '" />')
                .appendTo(container)
                .kendoDropDownList({
                    autoBind: false,
                    dataTextField: "tipoNombre",
                    dataValueField: "tipoId",
                    dataSource: {
                        type: "odata",
                        transport: {
                            read: "/pedidos/ws/lista-tipo-atencion",
                            dataType: "json",
                        }
                    },
                    change: function(e) {
                        //console.log(this.value());
                        //console.log(options.model.id_pedido);
                        _urlPost = '/pedidos/ws/cambiar-tipo-pedido/';
                        _idPedido = options.model.id_pedido;
                        _idTipo = this.value();
                        _dataPost = {idPedido: _idPedido, idTipo: _idTipo};

                        MainDialog({
                            tipo: 'prompt',
                            titulo: 'Advertencia!',
                            tipoContenido: 'ajax',
                            idDialog: '#BP_DialogPromptMedium',
                            contenido: {
                                url: '/pedidos/wsg/procesos-listado-pedido/cambiar-tipo-pedido',
                                datos: _dataPost,
                                frmAjx: {
                                    idFrm: '#LP_frmActualizarTipoPedido',
                                    success: function(data) {
                                        if (data.status == 1) {
                                            if (data.error.LP_iptMotivoPedido !== undefined && data
                                                .error.LP_iptMotivoPedido !=
                                                '') {
                                                SetErrMDL('#LP_iptMotivoPedido', false);
                                            }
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
                                    visible: true,
                                    texto: 'Actualizar',
                                    click: function(data) {
                                        console.log(data);
                                        if (data.status == 2) {
                                            mainDataSourceListadoPedido.read();
                                        }
                                    }
                                },
                                cancelar: {
                                    idCancelar: '#BP_btnDialogPromptMediumCancelar',
                                    click: function() {
                                        mainDataSourceListadoPedido.read();
                                    }
                                }
                            }
                        });
                    }
                });
        } else {
            container.removeClass('k-edit-cell');
            $('<span>' + options.model.tipoPedido + '</span>').appendTo(container);
        }
    }

    function detailPedidoDetalle(e) {

        detailDataSourceListadoPedidoDetalle = new kendo.data.DataSource({
            transport: {
                read: {
                    url: "/pedidos/wsg/procesos-listado-pedido/listado-pedido-detalle/",
                    dataType: "jsonp",
                    type: 'post',
                    data:{idPedido: e.data.id_pedido}
                }
            },
            pageSize: 40,
            group: {
                field: "colaborador",
                aggregates: [{
                    field: "colaborador",
                    aggregate: "count"
                }]
            },
            schema: {
                data: 'data'
            }
        });

        $("<div/>").appendTo(e.detailCell).kendoGrid({
            dataSource: detailDataSourceListadoPedidoDetalle,
            scrollable: false,
            autoBind: true,
            columns: [
                { field: "&nbsp;", width: "80px", template: "#= tool #", sortable: false },
                { field: "codigo", title: 'Código' },
                { field: "nombre", title: 'Producto', width: "380px" },
                { field: "cc_codigo", title: 'C. Costo' },
                { field: "cantidad", title: 'Cantidad' },
                { field: "medida", title: 'U. Med.' },
                { field: "descuento", title: 'Descontar' },
                { field: "nro_cuota", title: 'Nro Cuota' },
                { field: "tipoItem", title: 'Para' },
                //{ field: "colaborador", title: 'Colaborador', groupHeaderTemplate: '<span class="mdl-list__item-primary-content"><i class="material-icons mdl-list__item-avatar">person</i><span>#= value # <br/></span></span>', hidden:true} 
                {
                    field: "colaborador",
                    title: 'Colaborador',
                    groupHeaderTemplate: '<div class="mdl-list mdl-list--grid-_ext"><div class="mdl-list__item"><span class="mdl-list__item-primary-content"><i class="material-icons mdl-list__item-avatar">person</i><span>#= value #</span></span></div></div>',
                    hidden: true
                }
            ],
            dataBound: function() {
                UpdateMDL();
                $('.LP_lnkModificarItem').click(function(e) {
                    e.preventDefault();

                    var idEmpresaDestino = $(this).data('idempresa');

                    MainDialog({
                        tipo: 'prompt',
                        titulo: 'Modificar item pedido',
                        tipoContenido: 'ajax',
                        idDialog: '#BP_DialogPromptMedium',
                        contenido: {
                            url: '/pedidos/wsg/procesos-listado-pedido/modificar-item-pedido',
                            datos: {idPedidoDetalle: $(this).data('iddetalle')},
                            frmAjx: {
                                idFrm: '#LP_frmModificarItemPedido',
                                success: function(data) {
                                    if (data.status == 1) {
                                        if (data.error.LP_iptNombreProductoEdit !==
                                            undefined && data.error
                                            .LP_iptNombreProductoEdit != '') {
                                            SetErrMDL('#LP_iptNombreProductoEdit',
                                                false);
                                        }
                                        if (data.error.LP_iptCantidadEdit !==
                                            undefined && data.error
                                            .LP_iptCantidadEdit !=
                                            '') {
                                            SetErrMDL('#LP_iptCantidadEdit', false);
                                        }
                                        if (data.error.LP_iptNroCuotaEdit !==
                                            undefined && data.error
                                            .LP_iptNroCuotaEdit !=
                                            '') {
                                            SetErrMDL('#LP_iptNroCuotaEdit', false);
                                        }
                                    }
                                }
                            },
                            success: function() {
                                UpdateMDL();

                                // centro de costos
                                var dataSourceByCentroCostoEdit = new kendo.data
                                    .DataSource({
                                        serverFiltering: true,
                                        transport: {
                                            read: {
                                                url: "/pedidos/ws/lista-centro-costos/",
                                                dataType: "jsonp"
                                            },
                                            parameterMap: function(op) {
                                                return {valor: op.filter.filters[0].value, empresa: idEmpresaDestino };
                                            }
                                        }
                                    });

                                var _WGT_OA_iptCentroCostoEdit = $(
                                    "#LP_iptCentroCostoEdit").kendoAutoComplete({
                                    dataSource: dataSourceByCentroCostoEdit,
                                    minLength: 4,
                                    dataTextField: "codigo_nombre",
                                    headerTemplate: '<div class="dropdown-header k-widget k-header">' +
                                        '<span>Código</span>' +
                                        '<span>Centro costo</span>' +
                                        '</div><div class="noDataMessage">No se ha encontrado el centro de costo</div>',
                                    template: '<span class="k-state-default"><p>#: data.codigo #</p></span>' +
                                        '<span class="k-state-default"><p>#: data.nombre #</p></span>',
                                    select: function(e) {
                                        var itemSelected = this.dataItem(e
                                            .item.index());
                                        $('#LP_iptIdCentroCostoEdit').val(
                                            itemSelected['id']);
                                    },
                                    dataBound: function() {
                                        var noItems = this.list.find(
                                            ".noDataMessage");

                                        if (!this.dataSource.view()[0]) {
                                            noItems.show();
                                            this.popup.open();
                                        } else {
                                            noItems.hide();
                                        }
                                    },
                                    open: function(e) {
                                        $('#LP_iptIdCentroCostoEdit').val(
                                            '');
                                    },
                                    close: function(e) {
                                        var widget = e.sender;

                                        if (!widget.shouldClose && !this
                                            .dataSource.view()[0]) {
                                            e.preventDefault();
                                        }
                                    }
                                }).data("kendoAutoComplete");

                                _WGT_OA_iptCentroCostoEdit.element.on("blur",
                                    function() {
                                        _WGT_OA_iptCentroCostoEdit.shouldClose =
                                            true;
                                        _WGT_OA_iptCentroCostoEdit.close();
                                        _WGT_OA_iptCentroCostoEdit.shouldClose =
                                            false;
                                    });
                            }
                        },
                        botones: {
                            aceptar: {
                                idAceptar: '#BP_btnDialogPromptMediumActualizar',
                                visible: true,
                                texto: 'Actualizar',
                                click: function(data) {
                                    //console.log(data);
                                    if (data.status == 2) {
                                        detailDataSourceListadoPedidoDetalle.read();
                                    }
                                }
                            },
                            cancelar: {
                                idCancelar: '#BP_btnDialogPromptMediumCancelar',
                                click: function() {
                                    //mainDataSourceListadoPedido.read();
                                }
                            }
                        }
                    });
                });

                $('.LP_lnkEliminarItem').click(function(e) {
                    e.preventDefault();
                    _urlPost = $(this).attr('href');
                    _idPedidoDetalle = $(this).data('iddetalle');
                    _dataPost = {idPedidoDetalle: _idPedidoDetalle};
                    MainDialog({
                        tipo: 'confirm',
                        titulo: 'Advertencia!',
                        contenido: '¿Desea eliminar el item de este pedido?.',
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
                                        detailDataSourceListadoPedidoDetalle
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
            }
        });
    }

    var startPage = function() {

        $("#tipoLista").kendoDropDownList();

        $('#tipoLista').change(function(e) {
            var _idTipoLista = $(this).val();
            $.ajax({
                    method: 'POST',
                    url: '/pedidos/wsg/procesos-listado-pedido/asignar-tipo-listado',
                    data:{idTipoLista: _idTipoLista}
                })
                .done(function(jsn) {
                    location.href = '#pedidos/listado-pedido/tipo-lista-' + _idTipoLista;
                });

        });

        $('#LP_btnRegistroPedido').click(function(e) {
            e.preventDefault();
            location.href = '#pedidos/registro-pedido';
        });
        
         $('#LP_btnDevoluciones').click(function(e) {
            e.preventDefault();
            location.href = '#pedidos/devolucion-pedido';
        });

        $("#LP_btnDescargarLista").click(function(e) {
            e.preventDefault();

            var _linkDescargaXls = '/pedidos/wsg/procesos-listado-pedido/descargar-excel-pedido/';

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