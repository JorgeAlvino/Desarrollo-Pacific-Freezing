<div class="mdl-grid mdl-grid--no-spacing">
    <div class="mdl-cell mdl-cell--12-col">
        <div class="mdl-cell mdl-cell--12-col">
            <h4>Listado de devoluciones: </h4>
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

<form name="frm" id="Evt_FormRegistroDevolucionPedido" action="" method="post">
	
	
	<div class="mdl-grid">
		
		<div class="mdl-cell mdl-cell--6-col">
			
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
    			<input class="mdl-textfield__input" type="text" id="pedido">
    			<label class="mdl-textfield__label" for="pedido">Codigo Pedido</label>
			</div>
			
		</div>
		
		<div class="mdl-cell mdl-cell--6-col">
			
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
    			<input class="mdl-textfield__input" type="text" id="articulo">
    			<label class="mdl-textfield__label" for="articulo">Codigo Articulo</label>
			</div>
			
		</div>
		
		<div class="mdl-cell mdl-cell--12-col">
			
			<div id="gridListadoTareasPersonales" class="k-grid-resizable-_ext"></div>
			
		</div>
		
	</div>
	


</form>


<script type="text/javascript" charset="utf-8">
    kendo.culture("es-PE");
    
    
    

    

    var mainDataSourceListadoPedido = new kendo.data.DataSource({
        transport: {
            read: {
                url: "",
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
        {% if params != '' %}
        {% if params['page'] != '' %}
        page: {{params['page']}},
        {% endif %}
        {% if params['sort'] != '' %}
        sort: {{params['sort']}},
        {% endif %}
        {% if params['filter'] != '' %}
        filter: {{params['filter']}},
        {% endif %}
        {% endif %}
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
                
            }
        });
    }

    var startPage = function() {

          
    	$('#btn_RegistrarDevolucion').click(function(e) {
    		e.preventDefault();
                MainDialog({
                    tipo: 'prompt',
                    titulo: 'Registro Devolucion',
                    tipoContenido: 'ajax',
                    idDialog: '#BP_DialogPromptXlarge',
                    contenido: {
                        url: '/pedidos/wsg/procesos-devolucion-pedido/registro-devolucion-pedido',
                        datos: {},
                        frmAjx: {
                            idFrm: '#Evt_FormRegistroDevolucionPedido',
                            success: function(data) {
                            
                            }
                        },
                        success: function() {
                            UpdateMDL();
                        }
                    },
                    botones: {
                        aceptar: {
                            idAceptar: '#BP_btnDialogPromptXlargeActualizar',
                            visible: true,
                            texto: 'Enviar',
                            click: function(data) {
                            	
                            }
                        },
                        cancelar: {
                            idCancelar: '#BP_btnDialogPromptXlargeCancelar'
                        }
                    }
                });
            });
    }
</script>