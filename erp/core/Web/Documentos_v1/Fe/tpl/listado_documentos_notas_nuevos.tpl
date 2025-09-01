<div class="mdl-grid mdl-grid--no-spacing">
    <div class="mdl-cell mdl-cell--6-col">
        <div class="mdl-cell mdl-cell--12-col">
            <h4 class="mdl-typography--text-left">
                Listado de documentos - Notas Nuevos
            </h4>
        </div>
    </div>

    <div class="mdl-cell mdl-cell--6-col">
        <div class="mdl-cell mdl-cell--12-col">
            <h4 class="mdl-typography--text-right">
                Rol: {{ tipoUsuarioFormat['ust_nombre'] }}
            </h4>
        </div>
    </div>

    <div
        class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-shadow--2dp">
        <div class="mdl-grid">
            <div class="mdl-cell mdl-cell--12-col">
                <div id="gridListadoDocumentosNotas" class="k-grid-resizable-_ext"></div>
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

    .por_aprobar_adm {
        background-color: #7BD6E3;
    }

    .por_verificar {
        background-color: #B7950B;
    }

    .por_programar {
        background-color: #9B59B6;
    }

    .por_regularizar {
        background-color: #2ECC71;
    }
</style>

<script type="text/x-kendo-template" id="tplTools">

	<div class="ui stackable grid container" style="width:100%;">
		<div class="six wide tablet four wide computer column">
			{% if !inhabilitar %}
				{% if tipoUsuario == 1 or tipoUsuario == 2 or tipoUsuario == 3 or tipoUsuario == 4 or tipoUsuario == 7 or tipoUsuario == 8 %} {# Si es Recepcionista, Propietario, Contador, Gerencial, Administrador de planta o Administrador #}
					<button type="button" id="LD_btnNuevoDocumento" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"><i class="material-icons">create_new_folder</i> Nuevo documento</button>
				{% endif %}
			{% endif %}
			{% if tipoUsuario == 1 %} {# Si es Recepcionista #}
				<button type="button" id="LD_btnNuevoCargoDocumento" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"><i class="material-icons">mail</i> Nuevo Cargo</button>
			{% endif %}
		</div>
		<div class="six wide tablet four wide computer column">
			
		</div>
		<div class="six wide tablet four wide computer column">
			<label class="category-label" for="tipoLista">Listar por documentos:</label>
			<select id="tipoLista">
				<option value="1"{% if listaTipo == 1 %} selected="selected"{% endif %}>Financieros</option>
				<option value="2"{% if listaTipo == 2 %} selected="selected"{% endif %}>Internos</option>
				<option value="3"{% if listaTipo == 3 %} selected="selected"{% endif %}>Servicios públicos</option>
				<option value="4"{% if listaTipo == 4 %} selected="selected"{% endif %}>Otros</option>
				<option value="5"{% if listaTipo == 5 %} selected="selected"{% endif %}>Notas</option>
			</select>
		</div>
		<div class="six wide tablet four wide computer right aligned column">
			<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="LD_btnDescargarDocumentosNotas"> <i class="material-icons">file_download</i> EXPORTAR A EXCEL</button>
		</div>
	
	</div>
	
</script>

<script type="text/javascript" charset="utf-8">
    kendo.culture("es-PE");

    var mainDataSourceListadoDocumentosNotas = new kendo.data.DataSource({
        transport: {
            read: {
                url: "/documentos/wsg/procesos-listado-documento/listado-documentos-notas-nuevos/",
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
        pageSize: 50, //100
        serverPaging: true,
        serverFiltering: true,
        serverSorting: true,
        schema: {
            data: 'data',
            total: 'count',
            model: {
                id: "id_orden",
                fields: {
                    id_orden: {type: "enums", editable: false},
                    tipo_documento: {type: "string", editable: false},
                    estado: {type: "enums", editable: false},
                    estado_sunat: {type: "enums", editable: false},
                    ruc_dni: {type: "string", editable: false},
                    persona: {type: "string", editable: false},
                    serie: {type: "string", editable: false},
                    numero: {type: "string", editable: false},
                    f_emision: {type: "date", editable: false},
                    importe: {type: "enums", editable: false},
                    tipo_nota: {type: "enums", editable: false},
                    tipo_nota_debito: {type: "enums", editable: false},
                    empresa: {type: "enums", editable: false},
                    area: {type: "string", editable: false},
                    localidad: {type: "string", editable: false},
                    f_registro: {type: "date", editable: false},
                    h_registro: {type: "date", editable: false},
                    codigo_libro: {type: "string", editable: false},
                    correlativo: {type: "string", editable: false}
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

    var grid = $("#gridListadoDocumentosNotas").kendoGrid({
        toolbar: kendo.template($("#tplTools").html()),
        dataSource: mainDataSourceListadoDocumentosNotas,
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
        sortable: false,
        scrollable: true,
        pageable: {
            refresh: true,
            buttonCount: 5,
            messages: {
                display: "Listando {0}-{1} de {2} registros"
            }
        },
        autoBind: true,
        //detailInit: detailDocumentoCuota,
        columns: [
            { field: "", width: "100px", template: "#= tool #", sortable: false },
            { field: "id_orden", title: '#', width: '150px', filterable: false },
            { field: "estado", title: 'Estado Doc.', width:'150px', template: "#= tpl_estado #", filterable: {ui: estadoFiltro}},
            {
                field: "estado_sunat",
                title: 'Estado Sunat',
                width: '150px',
                template: "#= tpl_estado_sunat #",
                filterable: false
            },
            { field: "tipo_documento", title: 'Tipo Doc.',width:'200px', filterable: {ui: tipoDocumentoFiltro}},
            { field: "tipo_nota_credito", title: 'Tipo Nota C.', width: '150px', filterable: false },
            { field: "tipo_nota_debito", title: 'Tipo Nota D.', width: '150px', filterable: false },
            { field: "ruc_dni", title: 'RUC/DNI', width: '150px', filterable: true },
            { field: "persona", title: 'Nombre Remitente', width: '200px' },
            { field: "serie", title: 'Serie', width: '150px', filterable: true },
            { field: "numero", title: 'Número', width: '150px', filterable: true },
            { field: "f_emision", title: 'Emisión', width:'150px', format:"{0:dd/MM/yyyy}", filterable: true},
            { field: "importe", title: 'Importe', width: '150px', filterable: false },
            { field: "aplicable", title: 'Saldo Aplicable', width: '150px', filterable: false },
            { field: "factura", title: 'Factura', width: '150px', filterable: false },
            { field: "area", title: 'Área', width: '150px', filterable: true },
            { field: "localidad", title: 'Localidad', width: '150px', filterable: false },
            { field: "f_registro", title: 'F. Registro', width:'150px', format:"{0:dd/MM/yyyy}", filterable: true},
            { field: "h_registro", title: 'H. Registro', width:'150px', format:"{0:t}", filterable: false},
            { field: "codigo_libro", title: 'Cod. Libro', width: '150px', filterable: true },
            { field: "correlativo", title: 'Correlativo', width: '150px', filterable: true }
        ],
        editable: false,
        dataBound: function(e) {
            UpdateMDL();

            var _listadoDocumentosPendientes = JSON.parse('{{ listadoDocumentosPendientes }}');
            var dataView = this.dataSource.view();

            for (var i = 0; i < dataView.length; i++) {
                for (d_estado in _listadoDocumentosPendientes) {
                    for (enumeracion in _listadoDocumentosPendientes[d_estado]) {
                        if (d_estado == 'DOCUMENTOS_POR_INGRESAR') {
                            if (dataView[i].id_documento == _listadoDocumentosPendientes[d_estado][
                                    enumeracion
                                ]) {
                                var uid = dataView[i].uid;
                                $("#gridListadoDocumentosInternos tbody").find("tr[data-uid=" + uid + "]")
                                    .removeClass("k-alt");
                                $("#gridListadoDocumentosInternos tbody").find("tr[data-uid=" + uid + "]")
                                    .addClass("por_ingresar");
                            }
                        } else if (d_estado == 'DOCUMENTOS_POR_APROBAR' || d_estado ==
                            'DOCUMENTOS_PENDIENTES_POR_APROBAR') {
                            if (dataView[i].id_documento == _listadoDocumentosPendientes[d_estado][
                                    enumeracion
                                ]) {
                                var uid = dataView[i].uid;
                                $("#gridListadoDocumentosInternos tbody").find("tr[data-uid=" + uid + "]")
                                    .removeClass("k-alt");
                                $("#gridListadoDocumentosInternos tbody").find("tr[data-uid=" + uid + "]")
                                    .addClass("por_aprobar");
                            }
                        } else if (d_estado == 'DOCUMENTOS_POR_APROBAR_ADM' || d_estado ==
                            'DOCUMENTOS_PENDIENTES_POR_APROBAR_ADM') {
                            if (dataView[i].id_documento == _listadoDocumentosPendientes[d_estado][
                                    enumeracion
                                ]) {
                                var uid = dataView[i].uid;
                                $("#gridListadoDocumentosInternos tbody").find("tr[data-uid=" + uid + "]")
                                    .removeClass("k-alt");
                                $("#gridListadoDocumentosInternos tbody").find("tr[data-uid=" + uid + "]")
                                    .addClass("por_aprobar_adm");
                            }
                        } else if (d_estado == 'DOCUMENTOS_POR_VERIFICAR' || d_estado ==
                            'DOCUMENTOS_PENDIENTES_POR_VERIFICAR') {
                            if (dataView[i].id_documento == _listadoDocumentosPendientes[d_estado][
                                    enumeracion
                                ]) {
                                var uid = dataView[i].uid;
                                $("#gridListadoDocumentosFinancieros tbody").find("tr[data-uid=" + uid +
                                    "]").removeClass("k-alt");
                                $("#gridListadoDocumentosFinancieros tbody").find("tr[data-uid=" + uid +
                                    "]").addClass("por_verificar");
                            }
                        } else if (d_estado == 'DOCUMENTOS_POR_PROGRAMAR' || d_estado ==
                            'DOCUMENTOS_PENDIENTES_POR_PROGRAMAR') {
                            if (dataView[i].id_documento == _listadoDocumentosPendientes[d_estado][
                                    enumeracion
                                ]) {
                                var uid = dataView[i].uid;
                                $("#gridListadoDocumentosFinancieros tbody").find("tr[data-uid=" + uid +
                                    "]").removeClass("k-alt");
                                $("#gridListadoDocumentosFinancieros tbody").find("tr[data-uid=" + uid +
                                    "]").addClass("por_programar");
                            }
                        } else if (d_estado == 'DOCUMENTOS_POR_REGULARIZAR') {
                            if (dataView[i].id_documento == _listadoDocumentosPendientes[d_estado][
                                    enumeracion
                                ]) {
                                var uid = dataView[i].uid;
                                $("#gridListadoDocumentosFinancieros tbody").find("tr[data-uid=" + uid +
                                    "]").removeClass("k-alt");
                                $("#gridListadoDocumentosFinancieros tbody").find("tr[data-uid=" + uid +
                                    "]").addClass("por_regularizar");
                            }
                        }
                    }
                }
            }

            $('.LD_linkIngresarDocumentoNuevo').click(function(e) {
                e.preventDefault();
                var _idOrden = $(this).data('iddocumento');

                var _urlPost =
                    '/documentos/wsg/procesos-listado-documento/ingresar-documento-nuevo';
                var _dataPost = {idDocumento: _idOrden};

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
                                        url: _urlPost,
                                        data: _dataPost
                                    })
                                    .done(function(jsn) {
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

            $('.LD_linkAprobarDocumentoNuevo').click(function(e) {
                e.preventDefault();

                var _idOrden = $(this).data('iddocumento');
                var _urlPost = '/documentos/wsg/procesos-listado-documento/aprobar-documento-nuevo';
                var _dataPost = {idDocumento: _idOrden};

                MainDialog({
                    tipo: 'confirm',
                    titulo: 'Precaución!',
                    contenido: 'Esta por aprobar el documento. ¿Desea continuar?',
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
                                    })
                                    .done(function(jsn) {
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

            $('.LD_linkDesaprobarDocumentoNuevo').click(function(e) {
                e.preventDefault();
                var _idOrden = $(this).data('iddocumento');
                var _urlPost =
                    '/documentos/wsg/procesos-listado-documento/contenido-desaprobar-documento-nuevo';

                MainDialog({
                    tipo: 'prompt',
                    titulo: 'Desaprobar documento',
                    tipoContenido: 'ajax',
                    idDialog: '#BP_DialogPromptMedium',
                    contenido: {
                        url: _urlPost,
                        datos: {idDocumento: _idOrden},
                        frmAjx: {
                            idFrm: '#LD_frmDesaprobarDocumentoNuevo',
                            success: function(data) {
                                if (data.status == 1) {
                                    if (data.error.LD_motivo !== undefined && data.error
                                        .LD_motivo != '') {
                                        SetErrMDL('#LD_motivo', false);
                                    }
                                } else if (data.status == 2) {
                                    mainDataSourceListadoDocumentosFinancieros.read();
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

            $('.LD_linkEliminarDocumento').click(function(e) {
                e.preventDefault();
                var _idDocumento = $(this).data('iddocumento');

                MainDialog({
                    tipo: 'confirm',
                    titulo: 'Advertencia!',
                    contenido: '¿Desea eliminar este documento?.',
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
                                    })
                                    .done(function(jsn) {
                                        mainDataSourceListadoDocumentosFinancieros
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
    }).data("kendoGrid");

    function estadoFiltro(element) {
        element.kendoDropDownList({
            dataSource: {
                transport: {
                    read: {
                        dataType: "json",
                        url: "/documentos/wsg/procesos-listado-documento/json-estados/"
                    }
                }
            },
            dataTextField: "name",
            dataValueField: "id",
            optionLabel: "-- Seleccione --"
        });
    }

    function tipoDocumentoFiltro(element) {
        element.kendoDropDownList({
            dataSource: {
                transport: {
                    read: {
                        dataType: "json",
                        url: "/documentos/wsg/procesos-listado-documento/json-tipos-documento/"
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
		$("#Session_Permiso").text('{{ SessionPermiso }}');
		$("#Session_SubModulo").text('{{ SessionSubModulo }}');
		$("#Session_Modulo").text('{{ SessionModulo }}');

        $("#tipoLista").kendoDropDownList();

        $('#tipoLista').change(function(e) {
            var _idTipoLista = $(this).val();
            $.ajax({
                    method: 'POST',
                    url: '/documentos/wsg/procesos-listado-documento/asignar-tipo-listado-nuevo',
                    data:{idTipoLista: _idTipoLista}
                })
                .done(function(jsn) {
                    location.href = '#documentos/listado-documentos-nuevos/tipo-lista-' + _idTipoLista;
                });

        });

        $('#LD_btnNuevoDocumento').click(function(e) {
            e.preventDefault();
            location.href = '/#documentos/registro-documento/?key=nuevo';
        });

        $('#LD_btnNuevoCargoDocumento').click(function(e) {
            e.preventDefault();
            location.href = '/#documentos/registro-cargo-documento';
        });

        $("#LD_btnDescargarDocumentosNotas").click(function(e) {
            e.preventDefault();

            var _linkDescargaXls =
                '/documentos/wsg/procesos-listado-documento/descargar-excel-documentos-notas-nuevo/';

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