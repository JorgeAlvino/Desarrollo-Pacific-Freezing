<div class="mdl-grid mdl-grid--no-spacing">
    <div class="mdl-cell mdl-cell--12-col">
        <div class="mdl-cell mdl-cell--12-col">
            <h4>Listado Cambios de Precios</h4>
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


<script type="text/javascript" charset="utf-8">

    kendo.culture("es-PE");
    var mainDataSourceListadoUsuario = new kendo.data.DataSource({
        transport: {
            read: {
                url: 'tareas/wsg/procesos-listado-cambio-precio/listado-cambio-precios',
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
                id: 'artcp_id',
                fields: {
                    loc_nombre: {type: "enums", editable: false},
                    artcp_fecha_created_: {type: "date", editable: false},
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
        /*toolbar: kendo.template($("#tplTools").html()),*/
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
        columns: [
        	{ field: "art_codigo", title: 'Codigo', width: '100px' },
            { field: "art_nombre", title: 'Articulo', width: '150px' },
            { field: "prs_nombres", title: 'Persona', width: '150px' },
            { field: "artcp_precio_antiguo", title: 'Precio Antiguo', width: '100px', filterable:false ,  attributes: { style: 'color: darkblue;' }},
            { field: "artcp_precio_nuevo", title: 'Precio Nuevo', width: '100px', filterable: false ,  attributes: { style: 'color: darkviolet;' }},
            { field: "emp_nombre", title: 'Empresa', width: '100px' },
            { field: "loc_nombre", title: 'Localidad', width: '100px',filterable:{
            	ui: function(element){
            		element.kendoDropDownList({
            			dataSource: [{ value: 1, text: "Lima" }, { value: 2, text: "Paita" },{ value: 3, text: "Sullana"}, {value: 4 , text:"chalacala"}],
            			optionLabel: "--Select--",
            			dataTextField: "text",
            			dataValueField: "value"
            		});
            	}
            } },
            { field: "artcp_fecha_created_", title: 'Fecha del cambio', width: '100px', format:"{0:dd MMM - h:mm:ss tt}", filterable: {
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
        dataBound: function() {
            UpdateMDL();

        }
    }).data('kendoGrid');

    var startPage = function() {
        mainDataSourceListadoUsuario.read();

    }
</script>