<div class="mdl-grid">
    <input type="hidden" name="AP_iptIdUsuario" id="AP_iptIdUsuario" value="{{rsUsuario['usu_id']}}">
    <div class="mdl-cell mdl-cell--12-col">
        <h4>Configurar Usuario</h4>
    </div>
    <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
        <div class="mdl-grid">
            <div class="mdl-cell mdl-cell--12-col">
                <h5>Datos del usuario</h5>
            </div>
            <div class="mdl-cell mdl-cell--12-col">
                &nbsp;
            </div>
            <div class="mdl-cell mdl-cell--12-col mdl-typography--text-center">
                <i class="material-icons mdl-avatar-_ext">person</i>
            </div>
            <div class="mdl-cell mdl-cell--12-col">
                <h5 class="mdl-typography--text-center">( {{ rsUsuario['usu_usuario'] }} )</h5>
                <br>
                <h5 class="mdl-typography--text-center">
                    {{ rsPersona['nombres'] }} {{ rsPersona['apellido_paterno'] }} {{ rsPersona['apellido_materno'] }}
                </h5>
                <br>
                <p><small>Tipo documento:</small> {{ rsPersona['tipo_di'] }}</p>
                <p><small>Nro documento:</small> {{ rsPersona['nro_di'] }}</p>
                <p><small>Genero:</small> {{ rsPersona['genero'] }}</p>
                <p><small>Estado civil:</small> {{ rsPersona['estado_civil'] }}</p>
                <p><small>Fecha nacimiento: </small>{{ rsPersona['fecha_nacimiento'] }}</p>
            </div>
        </div>
    </div>
    <div class="mdl-cell mdl-cell--8-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
        <div
            class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-shadow--2dp">
            <div class="mdl-grid">
                <div class="mdl-cell mdl-cell--12-col">
                    <div id="gridListadoConfiguracionUsuario" class="k-grid-resizable-_ext"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/x-kendo-template" id="tplTools">
    <div class="toolbar" style="float: left;">
{% if nuevoPermiso %}
        <button type="button" id="LCU_btnDeshabilitarPermiso" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" style="margin-right: 30px">Deshabilitar cambio</button>
{% else %}
        <button type="button" id="LCU_btnHabilitarPermiso" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" style="margin-right: 30px">Habilitar cambio</button>
{% endif %}
        <button type="button" id="LCU_btnCrearPermiso" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" style="margin-right: 30px">Crear permiso</button>
    </div>
</script>

<script type="text/javascript" charset="utf-8">
    kendo.culture("es-PE");

    var mainDataSourceListadoConfiguracionUsuario = new kendo.data.DataSource({
        transport: {
            read: {
                url: "/usuarios/wsg/procesos-configurar-usuario/listado-permisos-usuario/",
                data: {
                    idUsuario: $('#AP_iptIdUsuario').val(),
                },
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
        pageSize: 20,
        serverPaging: true,
        serverFiltering: true,
        serverSorting: true,
        schema: {
            data: 'data',
            total: 'count',
            model: {
                //id: "id_orden",
                fields: {
                	empresa: {type: "enums", editable: false},
                	localidad: {type: "enums", editable: false},
                	modulo: {type: "string", editable: false},
                	permiso: {type: "string", editable: false},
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

    var grid = $("#gridListadoConfiguracionUsuario").kendoGrid({
        toolbar: kendo.template($("#tplTools").html()),
        dataSource: mainDataSourceListadoConfiguracionUsuario,
        height: 300,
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
        columns: [
            //{ field: "", width: "50px", sortable: false },
            { field: "empresa", title: 'Empresa', filterable: {ui: EmpresasPersonaFiltro}},
            { field: "localidad", title: "Localidad", filterable:{
            	ui: function(element){
            		element.kendoDropDownList({
            			dataSource: [{ value: 1, text: "Lima" }, { value: 2, text: "Paita" },{ value: 3, text: "Sullana"}, {value: 4 , text:"chalacala"}],
            			optionLabel: "--Select--",
            			dataTextField: "text",
            			dataValueField: "value"
            		});
            	}
            }},
            { field: "modulo", title: "Módulo", filterable: true},
            { field: "permiso", title: "Permiso", filterable: true },

        ],
        editable: false,
        dataBound: function(e) {
            UpdateMDL();
            this.autoFitColumn(0);
            this.autoFitColumn(1);
            this.autoFitColumn(2);
            this.autoFitColumn(3);
        }
    }).data("kendoGrid");

    var startPage = function() {
        $('#LCU_btnCrearPermiso').click(function(e) {
            MainDialog({
                tipo: 'prompt',
                titulo: 'Crear permiso',
                tipoContenido: 'ajax',
                idDialog: '#BP_DialogPromptMedium',
                contenido: {
                    url: '/usuarios/wsg/procesos-configurar-usuario/contenido-crear-permiso/',
                    datos: {
                        idUsuario: $('#AP_iptIdUsuario').val(),
                    },
                    frmAjx: {
                        idFrm: '#CU_frmCrearPermiso',
                        success: function(data) {
                            if (data.status == 1) {
                                Object.entries(data.error).forEach(([key, value]) => {
                                    SetErrMsgMDL('#' + key, value);
                                    SetErrMDL('#' + key, false);
                                });
                            } else if (data.status == 2) {
                                mainDataSourceListadoConfiguracionUsuario.read();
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
                        texto: 'Registrar',
                        visible: true
                    },
                    cancelar: {
                        idCancelar: '#BP_btnDialogPromptMediumCancelar',
                        texto: 'Cerrar'
                    }
                }
            });
        });

        $('#LCU_btnHabilitarPermiso').click(function(e) {
            $.ajax({
                type: 'POST',
                url: '/usuarios/wsg/procesos-configurar-usuario/habilitar-permiso',
                data: {
                    idUsuario: $('#AP_iptIdUsuario').val(),
                },
                dataType: 'json',
                success: function(response) {
                    location.reload();
                },
            });
        });

        $('#LCU_btnDeshabilitarPermiso').click(function(e) {
            $.ajax({
                type: 'POST',
                url: '/usuarios/wsg/procesos-configurar-usuario/deshabilitar-permiso',
                data: {
                    idUsuario: $('#AP_iptIdUsuario').val(),
                },
                dataType: 'json',
                success: function(response) {
                    location.reload();
                },
            });
        });
        
        
    }
    
    function EmpresasPersonaFiltro(element) {
        element.kendoDropDownList({
            dataSource: {
                transport: {
                    read: {
                        dataType: "json",
                        url: "/documentos/wsg/procesos-listado-documento/json-empresas/"
                    }
                }
            },
            dataTextField: "name",
            dataValueField: "id",
            optionLabel: "-- Seleccione --"
        });
    }
</script>