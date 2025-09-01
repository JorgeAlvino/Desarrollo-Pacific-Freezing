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
                <div id="gridListadoDevolucion" class="k-grid-resizable-_ext"></div>
            </div>
        </div>
    </div>

</div>

<script type="text/x-kendo-template" id="tplToolListaPedido">
<div class="toolbar" style="float:left;">
    <button type="button" id="btn_RegistrarDevolucion" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i class="material-icons">add</i> Registrar Devolucion</button>  
</div>
<div class="toolbar" style="float:right;">
    <button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent" id="LP_btnDescargarLista"> <i class="material-icons">file_download</i> Descargar Lista</button>
</div>
    
</script>

<script type="text/javascript" charset="utf-8">


    kendo.culture("es-PE");
    

    var mainDataSourceListadoPedido = new kendo.data.DataSource({
        transport: {
            read: {
                url: "/pedidos/wsg/procesos-devolucion-pedido/listado-pedido-devolucion/",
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
                    f_created_: {type: "date", editable: false},
                    f_updated_: {type: "date", editable: false}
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

    var grid = $("#gridListadoDevolucion").kendoGrid({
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
                    //eq: "Es igual a",
                    //neq: "No es igual a",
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
        detailInit: detailDevolucionDetalle,
        columns: [
        	{ field: "", title:"Archivos", template: "#= archivos #", sortable: false , attributes: { style: 'text-align: center;' }},
            { field: "id_pe", title: 'ID'},
            { field: "periodo", title: 'Periodo'},
            { field: "correlativo", title: 'Correlativo' },
            { field: "codigo", title: 'Código'},
            { field: "f_created_", title: 'F. Registro', format:"{0:dd MMM - h:mm:ss tt}", filterable: {
            	ui:function(element){
            		element.kendoDateTimePicker({
            			culture: "es-PE",
						format: "dd/MM/yyyy hh:mm:ss tt",
						timeFormat: "hh:mm:ss tt",
						size: "lg"
            		})
            	}
            }},
            { field: "f_updated_", title: 'F. Actualización', format:"{0:dd MMM - h:mm:ss tt}", filterable: {
            	ui:function(element){
            		element.kendoDateTimePicker({
            			culture: "es-PE",
						format: "dd/MM/yyyy hh:mm:ss tt",
						timeFormat: "hh:mm:ss tt",
						size: "lg"
            		})
            	}
            }},
        ],
        editable: true,
        dataBound: function() {
            UpdateMDL();
			console.log(_parameterMap);
        }
    }).data("kendoGrid");

    function detailDevolucionDetalle(e) {

        detailDataSourceListadoPedidoDetalle = new kendo.data.DataSource({
            transport: {
                read: {
                    url: "/pedidos/wsg/procesos-devolucion-pedido/listado-pedido-devolucion-detalle/",
                    dataType: "jsonp",
                    type: 'post',
                    data:{idDevolucion: e.data.id_de, idPedido: e.data.id_pe}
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
                //{ field: "&nbsp;", width: "80px", template: "#= tool #", sortable: false },
                { field: "codigo", title: 'Código' },
                { field: "nombre", title: 'Producto'},
                { field: "atendido", title: 'Atendido'},
                { field: "devolucion", title: 'Devolucion'},
                { field: "fecha_devolucion", title: 'Fecha Devolucion'},
                //{ field: "cc_codigo", title: 'C. Costo' },
                /*{ field: "cantidad", title: 'Cantidad' },*/
                //{ field: "medida", title: 'U. Med.' },
                //{ field: "descuento", title: 'Descontar' },
                //{ field: "nro_cuota", title: 'Nro Cuota' },
                //{ field: "tipoItem", title: 'Para' },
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
                            	
                            	
                            	var error = data.error;
                            	var ok = data.ok;
                            	
                            	if(data.status == 1){
                            		
                            		if(data.error.vacio){
                            			
                            			$("#error").attr('hidden',false);
                            			$("#error").text(data.error.vacio);
                            		}else{
                            			$("#error").attr('hidden',true);
                            		}
                            		
	                            	if(data.error != null){
	                            		$.each(error, function(index, value){
	                            		
	                            			$("#error-"+index).text(value);
	                            			SetErrMDL('#'+index, false);
	                            		});
	                            	}	
	                            	
	                            	if(data.ok != null){
	                            		$.each(ok, function(index, value){
	                            		
	                            			$("#error-"+index).text(value);
	                            			SetErrMDL('#'+index, true);
	                            			ClsErrMDL('#'+index);
						
											SetValMDL('#'+index, $('#'+index).val());
						
						
	                            		});
	                            	}
                            		
                            	}
                            	
                            	if(data.status == 2){
                            		mainDataSourceListadoPedido.read();
                            	}
                            
                            }
                        },
                        success: function() {
                            UpdateMDL();
                            
                            $("#BP_btnDialogPromptXlargeActualizar").attr('disabled',true);
                            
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
                            idCancelar: '#BP_btnDialogPromptXlargeCancelar',
                            click: function(data) {
                            	
                            }
                        }
                    }
                });
            });
            
            $("#LP_btnDescargarLista").click(function(e) {
            e.preventDefault();

            var _linkDescargaXls = '/pedidos/wsg/procesos-devolucion-pedido/descargar-excel-devoluciones?params='+Object.values(_parameterMap)+'';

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
    
    function descargarAdjuntoItem(id){
	
	
	$.fileDownload('/pedidos/wsg/procesos-devolucion-pedido/descargar-adjunto-item',{
		data:{idAdjunto: id},
		httpMethod: 'POST'
		
	});
	
}
</script>