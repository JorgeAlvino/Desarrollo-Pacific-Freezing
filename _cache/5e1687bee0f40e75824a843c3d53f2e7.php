<div class="mdl-grid mdl-grid--no-spacing">
    <div class="mdl-cell mdl-cell--12-col">
        <div class="mdl-cell mdl-cell--12-col">
            <h4>Listado programación</h4>
        </div>
    </div>

    <div
        class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-shadow--2dp">
        <div class="mdl-grid">
            <div class="mdl-cell mdl-cell--12-col">
                <div id="gridListadoProgramacion" class="k-grid-resizable-_ext"></div>
            </div>
        </div>
    </div>
</div>

<style>
    .por_completar {
        background-color: #2ECC71;
    }
</style>

<script type="text/javascript" charset="utf-8">
    kendo.culture("es-PE");

    var mainDataSourceListadoProgramacion = new kendo.data.DataSource({
        transport: {
            read: {
                url: "/programacion/wsg/procesos-listado-programacion/listado-programacion/",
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
                id: "id_programacion",
                fields: {
                    periodo: {type: "string", editable: false},          
                    semana: {type: "string", editable: false},
                    empresa: {type: "string", editable: false},
                    estado: {type: "enums", editable: false},
                    f_registro: {type: "date", editable: false},
                    h_registro: {type: "date", editable: false}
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

    var grid = $("#gridListadoProgramacion").kendoGrid({
        dataSource: mainDataSourceListadoProgramacion,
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
        columns: [
            { field: "", width: "100px", template: "#= tool #", sortable: false },
            { field: "id_programacion", title: 'Nro.', width: '150px', filterable: false, sortable: false },
            { field: "estado", title: 'Estado', width:'150px', template: "#= tpl_estado #", filterable: {ui: estadoFiltro}},
            { field: "periodo", title: 'Periodo', width: '150px' },
            { field: "semana", title: 'Semana', width: '150px' },
            { field: "empresa", title: 'Empresa', width: '150px' },
            {
                title: "Resumen de pagos",
                headerAttributes: { style: "text-align: center; color: #B89B53; font-weight: bold;" },
                columns: [{
                    field: "numero_total",
                    title: 'Total Pagos',
                    width: '150px',
                    filterable: false,
                    attributes: { style: 'color: darkblue;' }
                }, {
                    field: "numero_soles",
                    title: 'Pagos PEN',
                    width: '150px',
                    filterable: false,
                    attributes: { style: 'color: darkviolet;' }
                }, {
                    field: "numero_soles_pendientes",
                    title: 'Pendiente PEN',
                    width: '150px',
                    filterable: false,
                    attributes: { style: 'color: red;' }
                }, {
                    field: "numero_soles_pagados",
                    title: 'Pagado PEN',
                    width: '150px',
                    filterable: false,
                    attributes: { style: 'color: darkgreen;' }
                }, {
                    field: "numero_dolares",
                    title: 'Pagos USD',
                    width: '150px',
                    filterable: false,
                    attributes: { style: 'color: darkviolet;' }
                }, {
                    field: "numero_dolares_pendientes",
                    title: 'Pendiente UDS',
                    width: '150px',
                    filterable: false,
                    attributes: { style: 'color: red;' }
                }, {
                    field: "numero_dolares_pagados",
                    title: 'Pagado UDS',
                    width: '150px',
                    filterable: false,
                    attributes: { style: 'color: darkgreen;' }
                }]
            }
        ],
        editable: false,
        dataBound: function(e) {
            UpdateMDL();

            var _listadoProgramacionesPendientes = JSON.parse('<?= $listadoProgramacionesPendientes ?>');
            var dataView = this.dataSource.view();

            for (var i = 0; i < dataView.length; i++) {
                for (p_estado in _listadoProgramacionesPendientes) {
                    for (enumeracion in _listadoProgramacionesPendientes[p_estado]) {
                        if (p_estado == 'PROGRAMACIONES_POR_COMPLETAR') {

                            if (dataView[i].id_programacion == _listadoProgramacionesPendientes[p_estado][
                                    enumeracion
                                ]) {
                                var uid = dataView[i].uid;
                                $("#gridListadoProgramacion tbody").find("tr[data-uid=" + uid + "]")
                                    .removeClass("k-alt");
                                $("#gridListadoProgramacion tbody").find("tr[data-uid=" + uid + "]")
                                    .addClass("por_completar");
                            }
                        }
                    }
                }
            }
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

    var startPage = function() {}
</script>