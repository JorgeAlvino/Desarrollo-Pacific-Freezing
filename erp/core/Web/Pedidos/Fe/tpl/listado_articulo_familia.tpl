<div class="mdl-grid mdl-grid--no-spacing">
    <div class="mdl-cell mdl-cell--12-col">
        <div class="mdl-cell mdl-cell--12-col">
            <h4>Listado de Familia de artículos</h4>
        </div>
    </div>

    <div
        class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-shadow--2dp">
        <div class="mdl-grid">
            <div class="mdl-cell mdl-cell--12-col">
                <div id="gridListadoArticuloFamilia" class="k-grid-resizable-_ext"></div>
            </div>
        </div>
    </div>

</div>

<script type="text/x-kendo-template" id="tplToolListaArticuloFamilia">
    <div class="toolbar" style="float:right;">
        <button type="button" id="LF_btnSincronizar" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i class="material-icons">autorenew</i> Sincronizar Familias</button>
    </div>
</script>

<script type="text/javascript" charset="utf-8">
    kendo.culture("es-PE");

    var mainDataSourceListadoArticuloFamilia = new kendo.data.DataSource({
        transport: {
            read: {
                url: "/pedidos/wsg/procesos-listado-articulo/listado-articulo-familia/",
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
                id: "afe_id",
                fields: {
                    afe_id: {editable: false, type: "string"},
                    codigo: {editable: false, type: "string"},
                    nombre: {editable: false, type: "string"},
                    empresa: {editable: false, type: "string"},
                    alias: {editable: false, type: "string"},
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

    var grid = $("#gridListadoArticuloFamilia").kendoGrid({
        toolbar: kendo.template($("#tplToolListaArticuloFamilia").html()),
        dataSource: mainDataSourceListadoArticuloFamilia,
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
                    endswith: "Termina con",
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
        resizable: true,
        scrollable: true,
        sortable: {
            mode: "multiple",
            allowUnsort: true
        },
        pageable: {
            refresh: true,
            buttonCount: 5,
            messages: {
                display: "Listando {0}-{1} de {2} registros"
            }
        },
        autoBind: true,
        columns: [{
            width: "100px",
            field: "afe_id",
            title: '#',
            filterable: false,
        }, {
            field: "codigo",
            title: 'Código',
        }, {
            field: "nombre",
            title: 'Familia',
        }, {
            field: "empresa",
            title: 'Empresa',
            filterable: {
                ui: empresaFiltro
            }
        }, {
            field: "alias",
            title: 'Alias',
        }],
        editable: true,
        dataBound: function() {
            UpdateMDL();
        }
    }).data("kendoGrid");

    function empresaFiltro(element) {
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

    var startPage = function() {
        $('#LF_btnSincronizar').click(function(e) {
            e.preventDefault();
            MainDialog({
                tipo: 'confirm',
                titulo: 'Precaución!',
                contenido: 'Está por sincronizar las familias en todas las empresas. ¿Desea continuar?',
                idDialog: '#BP_DialogConfirm',
                botones: {
                    aceptar: {
                        idAceptar: '#BP_btnDialogConfirmar',
                        visible: true,
                        click: function() {
                            $.ajax({
                                method: 'POST',
                                url: '/pedidos/wsg/procesos-listado-articulo/sincronizar-articulo-familia',
                                data: {}
                            }).done(function(jsn) {
                                mainDataSourceListadoArticuloFamilia.read();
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
</script>