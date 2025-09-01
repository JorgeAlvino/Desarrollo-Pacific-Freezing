<div class="mdl-grid mdl-grid--no-spacing">
    <div class="mdl-cell mdl-cell--12-col">
        <div class="mdl-cell mdl-cell--12-col">
            <h4>Listado de colaboradores</h4>
        </div>
    </div>

    <div
        class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-shadow--2dp">
        <div class="mdl-grid">
            <div class="mdl-cell mdl-cell--12-col">
                <div id="gridListadoPersona" class="k-grid-resizable-_ext"></div>
            </div>
        </div>
    </div>
</div>

<script type="text/x-kendo-template" id="tplTools">

	<div class="ui stackable grid container" style="width:100%;">
		<div class="eight wide tablet eight wide computer column">
			<button type="button" id="LU_btnFotocheck" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i class="material-icons">contacts</i> Fotochecks</button>
		</div>
		<div class="eight wide tablet eight wide computer right aligned column">
		
			<?php if ($usuario == 1) { ?>
			
				<button id="btnGestorTarjetas" class="ui teal labeled icon button"> <i class="loading spinner icon"></i> Gestor de Tarjetas </button>
			
			<?php } ?>
			
			<button type="button" id="LU_btnTarjetaAsistencia" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i class="material-icons">confirmation_number</i> Tarjeta asistencia</button>
		</div>
	</div>
</script>


<div class="ui basic fullscreen modal" id="modalGestorTarjetas">
	
	<h3 class="ui icon header">
		<i class="settings icon"></i>
		<div class="content">
			Gestor de Tarjetas
		</div>
	</h3>
	
	
	<div class="content">
		
		<div class="ui horizontal two doubling cards">
		
			<div class="ui card">
				<div class="content">
					<div class="ui small fluid vertical menu">
						<a class="item">
							<div class="ui label" id="label_total_lima">-</div>
							<h5><b>Lima</b></h5>
						</a>
						<a class="item">
							<div class="ui green label looping pulsating transition" id="label_activos_lima">-</div>
							Activos
						</a>
						<a class="item">
							<div class="ui red label looping pulsating transition" id="label_eliminados_lima">-</div>
							Eliminados
						</a>
						<a class="item">
							<div class="ui teal label looping pulsating transition" id="label_en_uso_lima">-</div>
							En Uso
						</a>
						<a class="item">
							<div class="ui blue label looping pulsating transition" id="label_disponibles_lima">-</div>
							Disponible
						</a>
						<div class="item">
							
							<div class="three ui buttons">
								<button class="ui teal labeled icon button btnLiberarTarjetas" data-loc="1">
									<i class="check icon"></i>
									Liberar
								</button>
								<button class="ui red button btnEliminarTarjetas" data-loc="1">Eliminar</button>
								<button class="ui blue right labeled icon button btnGenerarTarjetas" data-loc="1">
									<i class="sync icon"></i>
									Generar
								</button>
							</div>
							
						</div>
					</div>
				</div>
			</div>
			
			<div class="ui card">
				<div class="content">
					<div class="ui small fluid vertical menu">
						<div class="item">
							<div class="ui label" id="label_total_paita">-</div>
							<h5><b>Paita</b></h5>
						</div>
						<div class="item">
							<div class="ui green label looping pulsating transition" id="label_activos_paita">-</div>
							Activos
						</div>
						<div class="item">
							<div class="ui red label looping pulsating transition" id="label_eliminados_paita">-</div>
							Eliminados
						</div>
						<div class="item">
							<div class="ui teal label looping pulsating transition" id="label_en_uso_paita">-</div>
							En Uso
						</div>
						<div class="item">
							<div class="ui blue label looping pulsating transition" id="label_disponibles_paita">-</div>
							Disponibles
						</div>
						<div class="item">
							
							<div class="three ui buttons">
								<button class="ui teal labeled icon button  btnLiberarTarjetas" data-loc="2">
									<i class="check icon"></i>
									Liberar
								</button>
								<button class="ui red button btnEliminarTarjetas" data-loc="2">Eliminar</button>
								<button class="ui blue right labeled icon button btnGenerarTarjetas" data-loc="2">
									<i class="sync icon"></i>
									Generar
								</button>
							</div>
							
						</div>
					</div>
				</div>
			</div>
			
			<div class="ui card">
				<div class="content">
					<div class="ui small fluid vertical menu">
						<a class="item">
							<div class="ui label" id="label_total_sullana">Normal</div>
							<h5><b>Sullana</b></h5>
						</a>
						<a class="item">
							<div class="ui green label looping pulsating transition" id="label_activos_sullana">-</div>
							Activos
						</a>
						<a class="item">
							<div class="ui red label looping pulsating transition" id="label_eliminados_sullana">-</div>
							Eliminados
						</a>
						<a class="item">
							<div class="ui teal label looping pulsating transition" id="label_en_uso_sullana">-</div>
							En Uso
						</a>
						<a class="item">
							<div class="ui blue label looping pulsating transition" id="label_disponibles_sullana">-</div>
							Disponibles
						</a>
						<div class="item">
							
							<div class="three ui buttons">
								<button class="ui teal labeled icon button  btnLiberarTarjetas" data-loc="3">
									<i class="check icon"></i>
									Liberar
								</button>
								<button class="ui red button btnEliminarTarjetas" data-loc="3">Eliminar</button>
								<button class="ui blue right labeled icon button btnGenerarTarjetas" data-loc="3">
									<i class="sync icon"></i>
									Generar
								</button>
							</div>
							
						</div>
					</div>
				</div>
			</div>
			
			<div class="ui card">
				<div class="content">
					<div class="ui small fluid vertical menu">
						<a class="item">
							<div class="ui label" id="label_total_chalacala">-</div>
							<h5><b>Chalacala</b></h5>
						</a>
						<a class="item">
							<div class="ui green label looping pulsating transition" id="label_activos_chalacala">-</div>
							Activos
						</a>
						<a class="item">
							<div class="ui red label looping pulsating transition" id="label_eliminados_chalacala">-</div>
							Eliminados
						</a>
						<a class="item">
							<div class="ui teal label looping pulsating transition" id="label_en_uso_chalacala">-</div>
							En Uso
						</a>
						<a class="item">
							<div class="ui blue label looping pulsating transition" id="label_disponibles_chalacala">-</div>
							Disponibles
						</a>
						<div class="item">
							
							<div class="three ui buttons">
								<button class="ui teal labeled icon button  btnLiberarTarjetas" data-loc="4">
									<i class="check icon"></i>
									Liberar
								</button>
								<button class="ui red button btnEliminarTarjetas" data-loc="4">Eliminar</button>
								<button class="ui blue right labeled icon button btnGenerarTarjetasLima" data-loc="4">
									<i class="sync icon"></i>
									Generar
								</button>
							</div>
							
						</div>
					</div>
				</div>
			</div>
		
		</div>
		
	</div>
</div>

<script type="text/javascript" charset="utf-8">
    kendo.culture("es-PE");

    var mainDataSourceListadoPersona = new kendo.data.DataSource({
        transport: {
            read: {
                url: 'personas/wsg/procesos-listado-persona/listado-persona',
                dataType: 'jsonp',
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
                //id: 'persona_id'
                fields: {
                    persona_id: {type: "number"},
                    nombres: {type: "string"},
                    apellido_paterno: {type: "string"},
                    apellido_materno: {type: "string"},
                    documento_identidad: {type: "string"},
                    f_registro: {type: "date"},
                    h_registro: {type: "date"},
                    estado: {type: "enums"},
                    empresa: {type: 'enums'},
                    cargo: {type: 'enums'},
                    tipo_personal: {type: 'enums'}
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

    var grid = $("#gridListadoPersona").kendoGrid({
        toolbar: kendo.template($("#tplTools").html()),
        dataSource: mainDataSourceListadoPersona,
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
                }
            }
        },
        sortable: {
            mode: "multiple",
            allowUnsort: true
        },
        scrollable: true,
        pageable: {
            refresh: true,
            buttonCount: 5,
            messages: {
                display: "Listando {0}-{1} de {2} registros"
            }
        },
        autoBind: true,
        columns: [
            { field: "", width: "60px", template: "#= tool #", sortable: false },
            {
                field: "",
                title: 'Foto',
                template: "#= foto #",
                width: '80px',
                sortable: false,
                filterable: false
            },
            { field: "nombres", title: 'Nombre', width: '150px' },
            { field: "apellido_paterno", title: 'A. paterno', width: '150px' },
            { field: "apellido_materno", title: 'A. materno', width: '150px' },
            { field: "documento_identidad", title: 'DNI', width: '150px' },
            { field: "estado", title: 'Estado',width:'150px', template: "#= tpl_estado #", filterable:{ui: estadoFiltro}},      
            { field: "tipo_personal", title: 'T. Personal', width: '150px', filterable:{ui: tipoPersonaFiltro}},
            { field: "cargo", title: 'Cargo', width: '200px', filterable:{ui: cargoFiltro}},
            { field: "empresa", title: 'Empresa', width: '150px', filterable: false },
            { field: "localidad", title: 'Localidad', width: '150px', filterable: false },
            { field: "f_registro", title: 'F. Registro',width:'150px',format: "{0:dd/MM/yyyy}"},
            { field: "h_registro", title: 'H. Registro',width:'150px',format:"{0:t}", filterable: false}
        ],
        dataBound: function() {
            UpdateMDL();

            $('.LU_lnkBloquearPersona').click(function(e) {
                e.preventDefault();
                var _urlPost = $(this).attr('href');
                var _idPersona = $(this).data('idpersona');

                MainDialog({
                    tipo: 'confirm',
                    titulo: 'Advertencia!',
                    contenido: 'Esta por bloquear este colaborador. Lo que le negará el acceso al sistema. ¿Desea proceder con la acción?',
                    idDialog: '#BP_DialogConfirm',
                    botones: {
                        aceptar: {
                            idAceptar: '#BP_btnDialogConfirmar',
                            visible: true,
                            click: function() {
                                $.ajax({
                                        method: 'POST',
                                        url: _urlPost,
                                        data: {idPersona: _idPersona}
                                    })
                                    .done(function(jsn) {
                                        mainDataSourceListadoPersona.read();
                                    });
                            }
                        },
                        cancelar: {
                            idCancelar: '#BP_btnDialogCancelar'
                        }
                    }
                });
            });

            $('.LU_lnkActivarPersona').click(function(e) {
                e.preventDefault();
                var _urlPost = $(this).attr('href');
                var _idPersona = $(this).data('idpersona');

                MainDialog({
                    tipo: 'confirm',
                    titulo: 'Advertencia!',
                    contenido: 'Esta por activar este colaborador. Lo que le dará el acceso al sistema. ¿Desea proceder con la acción?',
                    idDialog: '#BP_DialogConfirm',
                    botones: {
                        aceptar: {
                            idAceptar: '#BP_btnDialogConfirmar',
                            visible: true,
                            click: function() {
                                $.ajax({
                                        method: 'POST',
                                        url: _urlPost,
                                        data: {idPersona: _idPersona}
                                    })
                                    .done(function(jsn) {
                                        mainDataSourceListadoPersona.read();
                                    });
                            }
                        },
                        cancelar: {
                            idCancelar: '#BP_btnDialogCancelar'
                        }
                    }
                });
            });

            $('.LU_lnkVerFotocheck').click(function(e) {
                e.preventDefault();
                var _idPersona = $(this).data('idpersona');

                MainDialog({
                    tipo: 'prompt',
                    titulo: 'Ver Fotocheck',
                    tipoContenido: 'ajax',
                    idDialog: '#BP_DialogPromptMedium',
                    contenido: {
                        url: '/personas/wsg/procesos-listado-persona/ver-fotocheck',
                        datos: {idPersona: _idPersona},
                        success: function() {
                            UpdateMDL();
                        }
                    },
                    botones: {
                        aceptar: {
                            idAceptar: '#BP_btnDialogPromptMediumActualizar',
                            visible: false
                        },
                        cancelar: {
                            idCancelar: '#BP_btnDialogPromptMediumCancelar'
                        }
                    }
                });
            });

            $('.LU_lnkEliminarPersona').click(function(e) {
                e.preventDefault();
                var _urlPost = $(this).attr('href');
                var _idPersona = $(this).data('idpersona');

                MainDialog({
                    tipo: 'confirm',
                    titulo: 'Advertencia!',
                    contenido: 'Esta por eliminar este colaborador. ¿Desea proceder con la acción?',
                    idDialog: '#BP_DialogConfirm',
                    botones: {
                        aceptar: {
                            idAceptar: '#BP_btnDialogConfirmar',
                            visible: true,
                            click: function() {
                                $.ajax({
                                        method: 'POST',
                                        url: _urlPost,
                                        data: {idPersona: _idPersona}
                                    })
                                    .done(function(jsn) {
                                        mainDataSourceListadoPersona.read();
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
    }).data('kendoGrid');

    function estadoFiltro(element) {
        element.kendoDropDownList({
            dataSource: {
                transport: {
                    read: {
                        dataType: "json",
                        url: "/personas/wsg/procesos-listado-persona/json-estados/"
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
                        url: "/personas/wsg/procesos-listado-persona/json-empresas/"
                    }
                }
            },
            dataTextField: "name",
            dataValueField: "id",
            optionLabel: "-- Seleccione --"
        });
    }

    function cargoFiltro(element) {
        element.kendoDropDownList({
            filter: "startswith",
            dataSource: {
                transport: {
                    read: {
                        dataType: "json",
                        url: "/personas/wsg/procesos-listado-persona/json-empresas-cargos/"
                    }
                }
            },
            dataTextField: "name",
            dataValueField: "id",
            optionLabel: "-- Seleccione --"
        });
    }

    function tipoPersonaFiltro(element) {
        element.kendoDropDownList({
            filter: "startswith",
            dataSource: {
                transport: {
                    read: {
                        dataType: "json",
                        url: "/personas/wsg/procesos-listado-persona/json-tipo-persona/"
                    }
                }
            },
            dataTextField: "name",
            dataValueField: "id",
            optionLabel: "-- Seleccione --"
        });
    }

    var startPage = function() {
        mainDataSourceListadoPersona.read();
        
         $(".btnGenerarTarjetas").on('dblclick',function(e){
        	e.preventDefault();
        	
        	GenerarTarjetas($(this));
        		
        });
        
        $(".btnLiberarTarjetas").on('dblclick',function(e){
        	e.preventDefault();
        	
        	LiberarTarjetas($(this));
        	
        });
        
        $(".btnEliminarTarjetas").on('dblclick', function(e){
        	e.preventDefault();
        	
        	EliminarTarjetas($(this));
        	
        });
        
        
        $("#btnGestorTarjetas").click(function(e){
        	e.preventDefault();
        	
        	$("#modalGestorTarjetas").modal({
        		autofocus: false,
        		onShow: function(){
        			
        			ObtenerDatosTarjetas();
        			
        		}
        	}).modal('show');
        	
        });

        $('#LU_btnFotocheck').click(function(e) {
            e.preventDefault();

            MainDialog({
                tipo: 'prompt',
                titulo: 'Generar Fotochecks',
                tipoContenido: 'ajax',
                idDialog: '#BP_DialogPromptXlarge',
                contenido: {
                    url: '/personas/wsg/procesos-listado-persona/previo-generar-fotocheck',
                    success: function() {
                        UpdateMDL();

                        var dataSourceListaPersonas = new kendo.data.DataSource({
                            transport: {
                                read: {
                                    url: "/personas/wsg/procesos-listado-persona/lista-previa-personas-fotocheck/",
                                    dataType: "jsonp",
                                    type: 'post'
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
                                    id: "id_persona",
                                    fields: {
                                        nombre: {type: "string", editable: false},
                                        apellido_paterno: {type: "string", editable: false},
                                        apellido_materno: {type: "string", editable: false},
                                        dni: {type: "string", editable: false}
                                    }
                                }
                            }
                        });

                        var gridPersonas = $("#gridListadoPersonasFiltrado").kendoGrid({
                            dataSource: dataSourceListaPersonas,
                            height: 280,
                            sortable: true,
                            pageable: {
                                refresh: true,
                                buttonCount: 5
                            },
                            persistSelection: true,
                            change: onChange,
                            columns: [
                                { selectable: true, width: "50px" },
                                { field: "dni", title: 'DNI', width: '80px' },
                                {
                                    field: "nombre",
                                    title: 'Nombres',
                                    width: '120px'
                                },
                                {
                                    field: "apellido_paterno",
                                    title: 'Apellido paterno',
                                    width: '120px'
                                },
                                {
                                    field: "apellido_materno",
                                    title: 'Apellido materno	',
                                    width: '120px'
                                }
                            ],
                            dataBound: function() {
                                UpdateMDL();
                            }
                        }).data("kendoGrid");

                        function onChange(arg) {
                            $('#LP_iptIdsPersonas').val(this.selectedKeyNames().join(","));
                        }

                        $('#LP_btnFiltarPersonas').click(function(e) {
                            e.preventDefault();

                            $('#LP_iptIdsPersonas').val('');

                            var idEmpresa = $('#LP_iptEmpresa').val();
                            var idLocalidad = $('#LP_iptLocalidad').val();

                            dataSourceListaPersonas.transport.options.read.url =
                                "/personas/wsg/procesos-listado-persona/lista-previa-personas-fotocheck/" +
                                idEmpresa + "/" + idLocalidad + "/";
                            dataSourceListaPersonas.read();
                        });

                        $('#LP_btnGenerarPDF').click(function(e) {
                            e.preventDefault();

                            $('#LP_cntLinkHtml').html(
                                '<div class="mdl-spinner mdl-js-spinner is-active"></div>'
                            );

                            UpdateMDL();

                            var _idEmpresa = $('#LP_iptEmpresa').val();
                            var _idLocalidad = $('#LP_iptLocalidad').val();
                            var _idsPersonas = $('#LP_iptIdsPersonas').val();

                            $.ajax({
                                method: 'POST',
                                url: '/personas/wsg/procesos-listado-persona/generar-html-lista-fotocheck',
                                data: {
                                    idEmpresa: _idEmpresa,
                                    idLocalidad: _idLocalidad,
                                    idsPersonas: _idsPersonas
                                }
                            }).done(function(jsn) {
                                if (jsn.status == 2) {
                                    if (jsn.data != '') {
                                        $("#LP_cntLinkHtml").load(
                                            "/personas/wsg/procesos-listado-persona/ver-link-html-fotocheck", {
                                                file: jsn.data
                                            },
                                            function(response, status,
                                                xhr) {

                                            });
                                    }
                                }
                            });
                        });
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

        $('#LU_btnTarjetaAsistencia').click(function(e) {
            e.preventDefault();

            MainDialog({
                tipo: 'prompt',
                titulo: 'Lista tarjeta asistencia',
                tipoContenido: 'ajax',
                idDialog: '#BP_DialogPromptMedium',
                contenido: {
                    url: '/personas/wsg/procesos-listado-persona/previo-lista-tarjeta-asistencia',
                    success: function() {
                        UpdateMDL();

                        $('#LP_btnGenerarListaHtml').click(function(e) {
                            e.preventDefault();

                            $('#LP_cntLinkHtml').html(
                                '<div class="mdl-spinner mdl-js-spinner is-active"></div>'
                            );

                            UpdateMDL();

                            var _idLocalidad = $('#LP_iptLocalidad').val();
                            var _idTipo = $('#LP_iptTipo').val();

                            $.ajax({
                                method: 'POST',
                                url: '/personas/wsg/procesos-listado-persona/generar-html-lista-tarjeta-asistencia',
                                data: {idLocalidad: _idLocalidad, idTipo: _idTipo}
                            }).done(function(jsn) {
                                if (jsn.status == 2) {
                                    if (jsn.data != '') {

                                        $("#LP_cntLinkHtml").load(
                                            "/personas/wsg/procesos-listado-persona/ver-link-html-tarjeta-asistencia", {
                                                file: jsn.data
                                            },
                                            function(response, status,
                                                xhr) {

                                            });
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
                        idCancelar: '#BP_btnDialogPromptMediumCancelar'
                    }
                }
            });
        	
        });
    	
    }
    
    function ObtenerDatosTarjetas(){
    	
    	$.ajax({
			method: 'POST',
			url: '/personas/wsg/procesos-listado-persona/obtener-datos-tarjetas',
			data: {}
		}).done(function(jsn) {
			
			$("#label_total_lima").text(jsn.TotalLima);
			$("#label_activos_lima").text(jsn.TotalLimaActivos);
			$("#label_eliminados_lima").text(jsn.TotalLimaEliminados);
			$("#label_en_uso_lima").text(jsn.TotalLimaEnUso);
			$("#label_disponibles_lima").text(jsn.TotalLimaDisponibles);
			
			$("#label_total_paita").text(jsn.TotalPaita);
			$("#label_activos_paita").text(jsn.TotalPaitaActivos);
			$("#label_eliminados_paita").text(jsn.TotalPaitaEliminados);
			$("#label_en_uso_paita").text(jsn.TotalPaitaEnUso);
			$("#label_disponibles_paita").text(jsn.TotalPaitaDisponibles);
			
			$("#label_total_sullana").text(jsn.TotalSullana);
			$("#label_activos_sullana").text(jsn.TotalSullanaActivos);
			$("#label_eliminados_sullana").text(jsn.TotalSullanaEliminados);
			$("#label_en_uso_sullana").text(jsn.TotalSullanaEnUso);
			$("#label_disponibles_sullana").text(jsn.TotalSullanaDisponibles);
			
			$("#label_total_chalacala").text(jsn.TotalChalacala);
			$("#label_activos_chalacala").text(jsn.TotalChalacalaActivos);
			$("#label_eliminados_chalacala").text(jsn.TotalChalacalaEliminados);
			$("#label_en_uso_chalacala").text(jsn.TotalChalacalaEnUso);
			$("#label_disponibles_chalacala").text(jsn.TotalChalacalaDisponibles);
			
		});
    }
    
    function GenerarTarjetas(input){
    	
    	input.parent().parent().parent().parent().parent().addClass('loading');
    	
    	$.ajax({
    		method: 'POST',
    		url: '/personas/wsg/procesos-listado-persona/generar-nuevas-tarjetas',
    		data: {_loc : input.data('loc')}
    		
    	}).done(function(jsn) {
    		
    		if(jsn.status == 1){
    			$.toast({
    				class: 'error',
    				message: jsn.error
    			});
    		}
    		
    		if(jsn.status == 2){
    			
    			ObtenerDatosTarjetas();
    			
    			input.parent().parent().parent().parent().parent().removeClass('loading');
    			
    			$.toast({
    				class: 'success',
    				message: jsn.success
    			});
    		}
    		
    	});
    	
    }
    
    function LiberarTarjetas(input){
    	
    	input.parent().parent().parent().parent().parent().addClass('loading');
    	
    	$.ajax({
    		method: 'POST',
    		url: '/personas/wsg/procesos-listado-persona/liberar-tarjetas',
    		data: {_loc : input.data('loc')}
    		
    	}).done(function(jsn) {
    		
    		if(jsn.status == 1){
    			$.toast({
    				class: 'error',
    				message: jsn.error
    			});
    		}
    		
    		if(jsn.status == 2){
    			
    			ObtenerDatosTarjetas();
    			
    			input.parent().parent().parent().parent().parent().removeClass('loading');
    			
    			$.toast({
    				class: 'success',
    				message: jsn.success
    			});
    		}
    		
    	});
    	
    }
    
    function EliminarTarjetas(input){
    	
    	input.parent().parent().parent().parent().parent().addClass('loading');
    	
    	$.ajax({
    		method: 'POST',
    		url: '/tareas/wsg/procesos-transporte/eliminar-tarjetas',
    		data: {_loc : input.data('loc')}
    		
    	}).done(function(jsn) {
    		
    		if(jsn.status == 1){
    			$.toast({
    				class: 'error',
    				message: jsn.error
    			});
    		}
    		
    		if(jsn.status == 2){
    			
    			ObtenerDatosTarjetas();
    			
    			input.parent().parent().parent().parent().parent().removeClass('loading');
    			
    			$.toast({
    				class: 'success',
    				message: jsn.success
    			});
    		}
    		
    	});
    	
    }
</script>

<style>
		.modal {
		left: auto;
		right: auto;
	}
</style>