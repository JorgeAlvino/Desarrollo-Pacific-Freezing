
<div class="mdl-grid mdl-grid--no-spacing">
    <div class="mdl-cell mdl-cell--12-col">
        <div class="mdl-cell mdl-cell--12-col">
            <h4>Listado de asistencia</h4>
        </div>
    </div>

    <div
        class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-shadow--2dp">
        <div class="mdl-grid">
            <div class="mdl-cell mdl-cell--12-col">
                <div id="gridListadoAsistencia" class="k-grid-resizable-_ext"></div>
            </div>
        </div>
    </div>

</div>

<script type="text/x-kendo-template" id="tplTools">

	<div class="ui stackable grid container" style="width:100%;">
	
		<div class="six wide tablet eight wide computer column">
		
			<button class="ui teal labeled icon button" id="LA_btnDescargarLista">
				<i class="cloud download alternate icon"></i> Descargar lista
			</button>
		</div>
			
	</div>

    
    
    <div id="loading" class="mdl-progress mdl-js-progress mdl-progress__indeterminate" style="width:100%; margin-top:-5px;"></div>
</script>


  

<script type="text/javascript" charset="utf-8">
    kendo.culture("es-PE");
  
    
    //clearInterval(intervalcont);
    
    var _parameterMap = '';

    var mainDataSourceListadoAsistencia = new kendo.data.DataSource({
        transport: {
            read: {
                url: '/asistencia/wsg/procesos-listado-asistencia/listado-asistencia',
                dataType: 'jsonp',
                type: 'post'
            },
            parameterMap: function(options) {
            	
            	$("#loading").addClass('mdl-progress');	
            	
                var object = {};
             
                object.params = JSON.stringify($.makeArray(options));

                _parameterMap = object;
                
              

                return object;
            }
        },
        pageSize: 50,
        serverPaging: true,
        serverFiltering: true,
        serverSorting: true,
        schema: {
            data: 'data',
            total: 'count',
            model: {
                id: 'persona_id',
                fields: {
                    documento_identidad: {type: "string"},
                    persona_id: {type: "number"},
                    apellido_paterno: {type: "string"},
                    apellido_materno: {type: "string"},
                    nombres: {type: "string"},
                    f_ingreso: {type: "date"},
                    h_ingreso: {type: "date"},          
                    f_salida: {type: "date"},
                    h_salida: {type: "date"},
                    h_refrigerio_inicio: {type: "date"},
                    h_refrigerio_fin: {type: "date"},
                    empresa: {type: "string"},
                    personal: {type: "string"},
                    localidad: {type: "string"},
                    total_comision: {type: "number"}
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

    var grid = $("#gridListadoAsistencia").kendoGrid({
        toolbar: kendo.template($("#tplTools").html()),
        dataSource: mainDataSourceListadoAsistencia,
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
                    gte: "Es Mayor o Igual",
                    //gt: "Es después",
                    lte: "Es Menor o Igual",
                    //lt: "Es anterior a"
                },
                //filter menu for foreign key values
                enums: {
                    eq: "Es igual a",
                    neq: "No es igual a"
                }
            }
        },
        //sortable: true,
        //scrollable:true,
        sortable: {
            mode: "multiple",
            allowUnsort: true
        },
        loaderType: "skeleton",
        scrollable: true,
        pageable: {
            refresh: true,
            buttonCount: 5,
            messages: {
                display: "Listando {0}-{1} de {2} registros"
            }
        },
        autoBind: true,
        detailInit: asistenciaDetalle,
        columns: [
            { field: "documento_identidad", title: 'DNI', width: '150px' },
            { field: "apellido_paterno", title: 'A. Paterno', width: '150px' },
            { field: "apellido_materno", title: 'A. Materno', width: '150px' },
            { field: "nombres", title: 'Nombre', width: '150px' },
            { field: "total_comision", title: 'Comisión', width: '150px', filterable: false },
            {
                title: "Ingreso",
                headerAttributes: {
                    style: "text-align: center;"
                },
                columns: [
                    { field: "f_ingreso", title: 'Fecha',width:'150px',format: "{0:dd/MM/yyyy}"},
                    { field: "h_ingreso", title: 'Hora',width:'150px',format:"{0:t}", filterable: false}
                ]
            },
            {
                title: "Almuerzo",
                headerAttributes: {
                    style: "text-align: center;"
                },
                columns: [
                    { field: "h_refrigerio_inicio", title: 'Inicio',width:'150px',format:"{0:t}", filterable: false},
                    { field: "h_refrigerio_fin", title: 'Fin',width:'150px',format:"{0:t}", filterable: false}
                ]
            },
            {
                title: "Salida",
                headerAttributes: {
                    style: "text-align: center;"
                },
                columns: [
                    { field: "f_salida", title: 'Fecha',width:'150px',format: "{0:dd/MM/yyyy}"},
                    { field: "h_salida", title: 'Hora',width:'150px',format:"{0:t}", filterable: false}
                ]
            },
            { field: "empresa", title: 'Empresa', width: '150px', filterable: false },
            { field: "personal", title: 'T. Personal', width: '150px', filterable: {ui: colaboradorFiltro}},
            { field: "localidad", title: 'Localidad', width: '150px', filterable: false/*{ui: localidadFiltro}*/}
        ],
        dataBound: function() {
            UpdateMDL();
            
            $('#ListResFechaDesde').calendar({
            	type: 'date',
            	endCalendar: $('#ListResFechaHasta')
            	
            });
            
            $('#ListResFechaHasta').calendar({
            	type: 'date',
            	startCalendar: $('#ListResFechaDesde')
            	
            });
            
            
            $("#loading").removeClass('mdl-progress');	
        }
    }).data('kendoGrid');

    function asistenciaDetalle(e) {
        asistenciaDataSourceDetalle = new kendo.data.DataSource({
            transport: {
                read: {
                    url: '/asistencia/wsg/procesos-listado-asistencia/listado-asistencia-detalle',
                    dataType: 'jsonp',
                    type: 'post',
                    data: {
                        idAsistencia: e.data.asistencia_id
                    }
                }
            },
            pageSize: 40,
            schema: {
                data: 'data',
                total: 'count',
                model: {
                    id: 'detalle_id',
                    fields: {
                        f_registro: {type: "date"},
                        h_inicio: {type: "date"},          
                        h_fin: {type: "date"},
                        contenido: {type: "string"}
                    }
                }
            }
        });

        $("<div/>").appendTo(e.detailCell).kendoGrid({
            dataSource: asistenciaDataSourceDetalle,
            scrollable: false,
            autoBind: true,
            columns: [
                { field: "f_registro", title: 'F. Registro', width:'100px', format: "{0:dd/MM/yyyy}"},
                { field: "h_inicio", title: 'H. Inicio', width:'100px', format: "{0:t}"},
                { field: "h_fin", title: 'H. Fin', width:'100px', format: "{0:t}"},
                { field: "contendio", title: 'Anotaciones' }
            ],
            dataBound: function() {}
        });
    }



    function empresaFiltro(element) {
        element.kendoDropDownList({
            dataSource: {
                transport: {
                    read: {
                        dataType: "json",
                        url: "/main/ws/json-listado-empresas/"
                    }
                }
            },
            dataTextField: "name",
            dataValueField: "id",
            optionLabel: "-- Seleccione --"
        });
    }

    function localidadFiltro(element) {
        element.kendoDropDownList({
            dataSource: {
                transport: {
                    read: {
                        dataType: "json",
                        url: "/main/ws/json-listado-localidades/"
                    }
                }
            },
            dataTextField: "name",
            dataValueField: "id",
            optionLabel: "-- Seleccione --"
        });
    }

    function colaboradorFiltro(element) {
        element.kendoDropDownList({
            filter: "startswith",
            dataSource: {
                transport: {
                    read: {
                        dataType: "json",
                        url: "/main/ws/json-listado-tipo-colaborador/"
                    }
                }
            },
            dataTextField: "name",
            dataValueField: "id",
            optionLabel: "-- Seleccione --"
        });
    }

    var startPage = function() {
    	
    	// -------------- Datos Session - Modulo ---------------------- //
  		$("#Session_Permiso").text('<?= $SessionPermiso ?>');
  		$("#Session_SubModulo").text('<?= $SessionSubModulo ?>');
  		$("#Session_Modulo").text('<?= $SessionModulo ?>');
  		
  		
        $("#LA_btnDescargarLista").click(function(e) {
            e.preventDefault();

            var _linkDescargaXls =
                '/asistencia/wsg/procesos-listado-asistencia/descargar-excel-asistencia/';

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