<div class="mdl-grid mdl-grid--no-spacing">
    <div class="mdl-cell mdl-cell--12-col">
        <div class="mdl-cell mdl-cell--12-col">
            <h4>Listado de usuarios</h4>
        </div>
    </div>

    <div
        class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-shadow--2dp">
        <div class="mdl-grid">
            <div class="mdl-cell mdl-cell--12-col">
                <div id="gridListadoUsuario" class="k-grid-resizable-_ext"></div>
            </div>
        </div>
    </div>
</div>

<script type="text/x-kendo-template" id="tplTools">
    <div class="toolbar">
		<button type="button" id="LU_btnNuevoUsuario" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i class="material-icons">person_add</i> Nuevo usuario</button>  
	</div>
</script>

<script type="text/javascript" charset="utf-8">
    kendo.culture("es-PE");

    var mainDataSourceListadoUsuario = new kendo.data.DataSource({
        transport: {
            read: {
                url: 'usuarios/wsg/procesos-listado-usuario/listado-usuario',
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
                id: 'id_usuario',
                fields: {
                    usuario: {type: "string"},
                    documento_identidad: {type: "string"},
                    nombres: {type: "string"},
                    apellido_paterno: {type: "string"},
                    apellido_materno: {type: "string"},
                    f_registro: {type: "date"},
                    h_registro: {type: "date"},
                    estado: {type: "enums"},
                    empresas: {type: "string"},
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

    var grid = $("#gridListadoUsuario").kendoGrid({
        toolbar: kendo.template($("#tplTools").html()),
        dataSource: mainDataSourceListadoUsuario,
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
        filter: function(e) {
            if (e.field == "empresas" && e.filter) {
                valorIdEmpresa = "";
                e.filter.filters.forEach(function(f) {
                    f.operator = "contains";
                    valorIdEmpresa += f.value + "%";
                });
                valorIdEmpresa = valorIdEmpresa.slice(0, -1);
                e.filter.filters = [{
                    value: valorIdEmpresa,
                    operator: "contains",
                    field: "empresas",
                }];
                e.filter.logic = 'and';
            }
        },
        filterMenuOpen: function(e) {
            if (e.sender.dataSource.filter()) {
                e.sender.dataSource.filter().filters.forEach(function(f) {
                    if (f.field == "empresas") {
                        idEmpresas = f.value;
                        idEmpresas = idEmpresas.split("%");
                        idEmpresas.forEach(function(id) {
                            var checkbox = e.container.find("input[value='" + id + "']");
                            if (checkbox[0] !== undefined) {
                                if (!checkbox[0].checked) {
                                    e.container.find("input[value='" + id + "']").click()
                                }
                            }

                        });
                    }
                })
            }
        },
        scrollable: true,
        sortable: false,
        resizable: true,
        pageable: {
            refresh: true,
            buttonCount: 5,
            messages: {
                display: "Listando {0}-{1} de {2} registros"
            }
        },
        autoBind: false,
        detailTemplate: 'Dependientes: <div class="grid"></div>',
        detailInit: listaUsuariosDependientes,
        columns: [
            { field: "", width: "45px", template: "#= tool #", sortable: false },
            { field: "estado", title: 'Estado',width:'100px', template: "#= tpl_estado #", filterable: {ui: estadoFiltro}},
            { field: "usuario", title: 'Usuario', width: '140px' },
            {
                field: "documento_identidad",
                title: 'Doc. Identidad',
                width: '140px',
                headerAttributes: { style: "text-align: center" },
                attributes: { style: "text-align: center" }
            },
            { field: "nombres", title: 'Nombre', width: '140px' },
            { field: "apellido_paterno", title: 'Apellido paterno', width: '140px' },
            { field: "apellido_materno", title: 'Apellido materno', width: '140px' },
            { field: "f_registro", title: 'F. Registro',width:'100px',format: "{0:dd/MM/yyyy}"},
            { field: "h_registro", title: 'H. Registro',width:'100px',format:"{0:t}", filterable: false},
            {
                field: "empresas",
                width: 250,
                filterable: {
                    multi: true,
                    dataSource: [
                        { empresas: 11, abreviatura: "PFM 2021" },
                        { empresas: 19, abreviatura: "MSG" },
                        { empresas: 20, abreviatura: "PFZ" },
                        { empresas: 31, abreviatura: "PSW" },
                        { empresas: 39, abreviatura: "MCP 2021" },
                        { empresas: 42, abreviatura: "MCP" },
                        { empresas: 43, abreviatura: "PFM" },
                    ],
                    itemTemplate: function(e) {
                        return "<li class='k-item'>" +
                            "<label class='k-label'>" +
                            "<input type='checkbox' class='' value='#= data.empresas #'>#= data.abreviatura || data.all #" +
                            "</label>" +
                            "</li>";

                        //https://dojo.telerik.com/oXaGamAd

                        //"<input type='checkbox' class='k-check-all' value='#= data.empresas #'>#= data.abreviatura || data.all #" +

                        /* if (e.field == "all") {
                            //handle the check-all checkbox template
                            return "<div><label><strong><input type='checkbox' />#= all#</strong></label></div>";
                        } else {
                            //handle the other checkboxes
                            return "<span><label><input type='checkbox' name='" + e.field +
                                "' value='#=Country#'/><span>#= Country #</span></label></span>"
                        } */
                    }
                }
            },

        ],
        dataBound: function() {
            UpdateMDL();

            $('.LU_lnkCambiarClave').click(function(e) {
                e.preventDefault();
                var _idUsuario = $(this).data('idusuario');

                MainDialog({
                    tipo: 'prompt',
                    titulo: 'Cambiar contaseña',
                    tipoContenido: 'ajax',
                    idDialog: '#BP_DialogPromptSmall',
                    contenido: {
                        url: '/usuarios/wsg/procesos-listado-usuario/cambiar-clave',
                        datos: {idUsuario: _idUsuario},
                        frmAjx: {
                            idFrm: '#NU_frmCambiarClave',
                            success: function(data) {
                                if (data.status == 1) {
                                    if (data.error.NU_iptPassword !== undefined && data
                                        .error.NU_iptPassword != '') {
                                        SetErrMDL('#NU_iptPassword', false);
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
                            idAceptar: '#BP_btnDialogPromptSmallActualizar',
                            visible: true,
                            texto: 'Cambiar',
                            click: function(data) {}
                        },
                        cancelar: {
                            idCancelar: '#BP_btnDialogPromptSmallCancelar'
                        }
                    }
                });
            });

            $('.LU_lnkCambiarPerfil').click(function(e) {
                e.preventDefault();
                var _idUsuario = $(this).data('idusuario');

                MainDialog({
                    tipo: 'prompt',
                    titulo: 'Cambiar perfil',
                    tipoContenido: 'ajax',
                    idDialog: '#BP_DialogPromptSmall',
                    contenido: {
                        url: '/usuarios/wsg/procesos-listado-usuario/cambiar-perfil',
                        datos: {idUsuario: _idUsuario},
                        frmAjx: {
                            idFrm: '#NU_frmCambiarPerfil',
                            success: function(data) {
                                if (data.status == 1) {
                                    if (data.error.NP_iptPerfil !== undefined && data
                                        .error.NP_iptPerfil != '') {
                                        SetErrMDL('#NP_iptPerfil', false);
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
                            idAceptar: '#BP_btnDialogPromptSmallActualizar',
                            visible: true,
                            texto: 'Cambiar',
                            click: function(data) {}
                        },
                        cancelar: {
                            idCancelar: '#BP_btnDialogPromptSmallCancelar'
                        }
                    }
                });
            });

            $('.LU_lnkAsignarEmpresaAlmacen').click(function(e) {
                e.preventDefault();
                var _idUsuario = $(this).data('idusuario');
                var _idPersona = $(this).data('idpersona');

                MainDialog({
                    tipo: 'prompt',
                    titulo: 'Asignar empresa / almacén',
                    tipoContenido: 'ajax',
                    idDialog: '#BP_DialogPromptMedium',
                    contenido: {
                        url: '/usuarios/wsg/procesos-listado-usuario/asignar-empresa-almacen',
                        datos: {idUsuario: _idUsuario, idPersona: _idPersona},
                        frmAjx: {
                            idFrm: '#NU_frmAsignarEmpresaAlmacen',
                            success: function(data) {
                                if (data.status == 1) {
                                    if (data.error.NU_iptPassword !== undefined && data
                                        .error.NU_iptPassword != '') {
                                        SetErrMDL('#NU_iptPassword', false);
                                    }
                                }
                            }
                        },
                        success: function() {
                            UpdateMDL();
                            $("#arbolEmpresaOrganizacion").kendoTreeView();

                            $('.list-checkbox').change(function() {
                                var idParent = $(this).val();

                                if ($(this).is(':checked')) {
                                    var listChild = $('[data-idparent="' +
                                        idParent + '"]');
                                    listChild.each(function(index) {
                                        SetValMDL('#' + $(this).attr(
                                            'id'), '', false);
                                    });
                                } else {
                                    var listChild = $('[data-idparent="' +
                                        idParent + '"]');
                                    listChild.each(function(index) {
                                        RtrMDL('#' + $(this).attr('id'),
                                            '', false);
                                    });
                                }
                            });
                        }
                    },
                    botones: {
                        aceptar: {
                            idAceptar: '#BP_btnDialogPromptMediumActualizar',
                            visible: true,
                            texto: 'Cambiar',
                            click: function(data) {}
                        },
                        cancelar: {
                            idCancelar: '#BP_btnDialogPromptMediumCancelar'
                        }
                    }
                });

            });

            $('.LU_lnkBloquearUsuario').click(function(e) {
                e.preventDefault();
                var _urlPost = $(this).attr('href');
                var _idUsuario = $(this).data('idusuario');

                MainDialog({
                    tipo: 'confirm',
                    titulo: 'Advertencia!',
                    contenido: 'Esta por bloquear este usuario. Lo que le negará el acceso al sistema. ¿Desea proceder con la acción?',
                    idDialog: '#BP_DialogConfirm',
                    botones: {
                        aceptar: {
                            idAceptar: '#BP_btnDialogConfirmar',
                            visible: true,
                            click: function() {
                                $.ajax({
                                    method: 'POST',
                                    url: _urlPost,
                                    data: {idUsuario: _idUsuario}
                                }).done(function(jsn) {
                                    mainDataSourceListadoUsuario.read();
                                });
                            }
                        },
                        cancelar: {
                            idCancelar: '#BP_btnDialogCancelar'
                        }
                    }
                });
            });

            $('.LU_lnkActivarUsuario').click(function(e) {
                e.preventDefault();
                var _urlPost = $(this).attr('href');
                var _idUsuario = $(this).data('idusuario');

                MainDialog({
                    tipo: 'confirm',
                    titulo: 'Advertencia!',
                    contenido: 'Esta por activar este usuario. Lo que le dará el acceso al sistema. ¿Desea proceder con la acción?',
                    idDialog: '#BP_DialogConfirm',
                    botones: {
                        aceptar: {
                            idAceptar: '#BP_btnDialogConfirmar',
                            visible: true,
                            click: function() {
                                $.ajax({
                                    method: 'POST',
                                    url: _urlPost,
                                    data: {idUsuario: _idUsuario}
                                }).done(function(jsn) {
                                    mainDataSourceListadoUsuario.read();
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

    function listaUsuariosDependientes(e) {
        mainDataSourceUsuariosDependientes = new kendo.data.DataSource({
            transport: {
                read: {
                    url: "/usuarios/wsg/procesos-listado-usuario/listado-usuario-dependientes/",
                    dataType: "jsonp",
                    type: 'post',
                    data: {
                        idUsuario: e.data.id_usuario,
                    }
                }
            },
            pageSize: 100,
            schema: {
                data: 'data',
                total: 'count',
            }
        });

        $("<div/>").appendTo(e.detailCell).kendoGrid({
            dataSource: mainDataSourceUsuariosDependientes,
            sortable: false,
            scrollable: false,
            autoBind: true,
            columns: [
                { field: "prs_doi_numero", width: "15%", title: "Doc. Identidad" },
                { field: "usu_usuario", width: "15%", title: "Usuario" },
                { field: "persona", width: "25%", title: "Persona" },
                { field: "modulos", width: "25%", title: "Módulos" },
            ],
        });
    }

    function estadoFiltro(element) {
        element.kendoDropDownList({
            dataSource: {
                transport: {
                    read: {
                        dataType: "json",
                        url: "/usuarios/wsg/procesos-listado-usuario/json-estados/"
                    }
                }
            },
            dataTextField: "name",
            dataValueField: "id",
            optionLabel: "-- Seleccione --"
        });
    }

    var startPage = function() {
        mainDataSourceListadoUsuario.read();

        $('#LU_btnNuevoUsuario').click(function(e) {
            e.preventDefault();
            location.href = '/#usuarios/nuevo-usuario';
        });
    }
</script>