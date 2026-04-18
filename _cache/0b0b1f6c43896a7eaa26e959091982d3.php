<div style="width: 100%; background: white; height: 100%" id="ContenedorPrincipalVentasControlEmbarque">

	<div class="ui stackable segment basic raised menu grid computer only" id="menuGeneralControlEmbarque"  style="margin: 0;">
		<div class="item header active"><i class="laptop icon"></i>Modulo Ventas | Control Embarque</div>
		<!--<a class="item teal" data-tab="Inicio"><i class="home icon"></i> Inicio</a>-->
		<a class="item green" data-tab="EstadoOrden"><i class="list excel icon"></i> Estado de Ordenes</a>
        <a class="item teal" data-tab="PagoComision"><i class="list icon"></i> Pagos y Comisiones</a>
	</div>
  
	<div class="ui bottom attached tab basic segment" data-tab="EstadoOrden" style="width: 100%; height: calc(100% - 53.84px);">
		
		<div id="ListadoEstadoOrden" class=""></div>
		
	</div>

    <div class="ui bottom attached tab basic segment" data-tab="PagoComision" style="width: 100%; height: calc(100% - 53.84px);">
		
		<div id="ListadoPagoComision" class=""></div>
		
	</div>

</div>

<script src="/be/kendouiErp/ErpDataSource.js"></script>
<script src="/be/kendouiErp/ErpGrid.js"></script>
<script src="/be/kendouiErp/ErpModal.js"></script>
<script src="/be/kendouiErp/ErpToolBar.js"></script>
<script src="/be/kendouiErp/ErpComponents.js"></script>

<script defer type="text/javascript" charset="utf-8">

    var startPage = function() { 

        $("#menuGeneralControlEmbarque .item").tab({
			//ignoreFirstLoad: true,
			onFirstLoad: function(tabPath, parameterArray, historyEvent){

				switch(tabPath){
					case 'EstadoOrden':

                       var ListadoEstadoOrden = ERP.Grid.init(
                            {
                                input: $("#ListadoEstadoOrden"),
                            },
                            {
                                height: '100%',
                                size: 'medium',
                                dataSource: {
                                    transport: {
                                        read: {
                                            url: '/ventas/wsg/procesos-venta-nuevo/listado-datos'
                                        },
                                        parameterMap: function(options){
                                            let params = JSON.stringify($.makeArray(options));
                                            
                                            options = {};
                                            options.params = params;
                                            options.table = 'OrdenProduccion';
                                            options.joins = JSON.stringify({ 
                                                orden_produccion_producto: {
                                                    programacion_orden_produccion_producto_concat: true,
                                                    archivo_producto: true,
                                                    producto: true
                                                },
                                                archivo: {
                                                    puerto_destino: true,
                                                    empresa_comprador: true
                                                }
                                            });
                                            
                                            return options;
                                        }
                                    },
                                    serverFiltering: true,
                                    serverPaging: true,
                                    serverSorting: true,
                                    serverGrouping: true,
                                    sort: { field: 'ven_ord_prod_id', dir: "desc"},
                                    filter: [
                                        { field: 'ven_ord_prod_prodc__edo_id', operator: 'neq', value: <?= constant('ESTADO_ELIMINADO') ?> }, // estado orden produccion producto
                                        { field: 'ven_prog_ord_prod__edo_id', operator: 'neq', value: <?= constant('ESTADO_ELIMINADO') ?> }, // estado programacion rden produccion
                                        { field: 'ven_prog_ord_prod_prodc__edo_id', operator: 'neq', value: <?= constant('ESTADO_ELIMINADO') ?> }, // estado programacion rden produccion producto
                                        {
                                            logic: 'and',
                                            filters: [
                                                { field: "ven_ord_prod__edo_id", operator: "neq", value: <?= constant('ESTADO_REGISTRADO') ?> }, // estado archivo
                                                { field: "ven_ord_prod__edo_id", operator: "neq", value: <?= constant('ESTADO_ELIMINADO') ?> }, // estado orden produccion
                                            ]
                                        },
                                        { field: "ven_ord_prod__emp_id", operator: "eq", value: <?= $idEmpresa ?> }, // empresa orden produccion
                                        { field: "ven_ord_prod__loc_id", operator: "eq", value: <?= $idLocalidad ?> }, // localidad orden produccion
                                        {
                                            logic: 'or',
                                            filters: [
                                                { field: "ven_ord_prod_fecha", operator: "gte", value: new Date(new Date().getFullYear(), 0, 1) }, // registros desde el 1 de enero de este año
                                                { field: "ven_arc_fecha_archivo", operator: "gte", value: new Date(new Date().getFullYear(), 0, 1) } // registros desde el 1 de enero de este año
                                            ]
                                        }
                                        
                                    ],
                                    schema: {
                                        model: {
                                            id: 'ven_ord_prod_id',
                                            fields: {
                                                ven_ord_prod_id: { type: 'number' },
                                                ven_arc_fecha_archivo: { type: 'date' },
                                                ven_ord_prod_fecha: { type: 'date' },
                                                ven_arc_prod_cantidad: { type: 'number' }
                                                
                                            }
                                        }
                                    }
                                },
                                columns: [
                                    {
										title: "Listado de Ordenes Anual",
										headerTemplate: '<div class="ui fluid black top attached label" style="height: 100%;">Estado de Ordenes Anual</div>',
										headerAttributes: { style: "background: white; text-align: center; color: blue;"},
                                        sticky: false,
										columns: [
                                            {
												field: "ven_ord_prod_prodc_id", title: 'ID', width: 150, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic attached label" style="height: 100%;">ID</div>',
												hidden: true, sortable: false, filterable: false
											},
                                            {
												field: "ven_arc_numero", title: 'OP', width: 150, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">OP</div>',
                                                template: function(dataItem){

                                                    return dataItem.ven_arc_numero + '-' + dataItem.ven_arc_contenedor;

                                                },
												hidden: false, sortable: false, filterable: true, 
											},
                                            {
												field: "ven_arc_fecha_archivo", title: 'Fecha', width: 150, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic attached label" style="height: 100%;">Fecha</div>',
												hidden: false, sortable: false, filterable: true, format: "{0:dd/MM/yyyy}"
											},
                                            {
												field: "ven_prt_nombre_destino", title: 'Destino', width: 150, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic attached label" style="height: 100%;">Destino</div>',
                                                template: function(dataItem){

                                                    return dataItem.ven_prt_nombre_od || dataItem.ven_prt_nombre_destino || '---';

                                                },
												hidden: false, sortable: false, filterable: false
											},
                                            {
												field: "ven_ord_prod_cliente_abreviatura", title: 'Cliente', width: 150, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic attached label" style="height: 100%;">Cliente</div>',
                                                template: function(dataItem){

                                                    let estado = dataItem.ven_arc__edo_id == <?= constant('ESTADO_ANULADO') ?> || dataItem.ven_ord_prod__edo_id == <?= constant('ESTADO_ANULADO') ?> || false;

                                                    let color = estado ? 'red' : 'blue';

                                                    let abreviatura = dataItem.ven_ord_prod_cliente_abreviatura ||  dataItem.ven_emp_abreviatura_comprador || '---';

                                                    return  '<span class="ui text '+ color +'"><b>' + abreviatura +'</b></span>';

                                                },
												hidden: false, sortable: false, filterable: false
											},
                                            {
												field: "ven_ord_prod_prodc_unidad", title: 'Producto', width: 200, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic attached label" style="height: 100%;">Producto</div>',
                                                template: function(dataItem){

                                                    return dataItem.ven_ord_prod_prodc_unidad || dataItem.ven_prod_codigo_op || '---';

                                                },
												hidden: false, sortable: false, filterable: false
											},
                                            {
												field: "ven_arc_prod_precio", title: 'Precio Unitario USD/TM', width: 150, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic attached label" style="height: 100%;">Precio Unitario <br> USD/TM</div>',
                                                template: function(dataItem){

                                                    return Number(dataItem.ven_arc_prod_precio).toFixed(3) || '---';

                                                },
												hidden: false, sortable: false, filterable: false, columnMenu: false
											},
                                            {
												field: "", title: 'Obs.', width: 150, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic attached label" style="height: 100%;">Obs.</div>',
                                                template: function(dataItem){

                                                    let estado = dataItem.ven_arc__edo_id == <?= constant('ESTADO_ANULADO') ?> || dataItem.ven_ord_prod__edo_id == <?= constant('ESTADO_ANULADO') ?> || false;

                                                    return estado == true ? '<span class="ui text red"><b>Anulado</b></span>' : '---';

                                                },
												hidden: true, sortable: false, filterable: false
											}
                                        ]
                                    },
                                    {
										title: "Semanas",
										headerTemplate: '<div class="ui fluid grey top attached label" style="height: 100%;">Semanas</div>',
										headerAttributes: { style: "background: white; text-align: center;"},
										columns: [
                                            <?php foreach ($semanas as $semana) { ?>

                                                {
                                                    field: "<?= $semana['semana'] ?>", title: "<?= $semana['semana'] ?>", width: 100, attributes:{ style: "text-align: center;" },
                                                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid <?php if ($semana['actual']) { ?> blue <?php } else { ?> teal <?php } ?>basic attached label" style="height: 100%;"><?= $semana['semana'] ?></div>',
                                                    template: function(dataItem){

                                                        let estado = dataItem.ven_arc__edo_id == <?= constant('ESTADO_ANULADO') ?> || dataItem.ven_ord_prod__edo_id == <?= constant('ESTADO_ANULADO') ?> || false;

                                                        if(estado){
                                                            return '';
                                                        }

                                                        let cantidadContenedor = dataItem.ven_ord_prod_total_cantidad_producto / dataItem.ven_arc_contenedor;
                                                        let semanaRow = <?= $semana['semana'] ?>;


                                                        let bloques = dataItem.cantidad_programada.split("|");

                                                        for (let i = 0; i < bloques.length; i++) {
                
                                                            let partes = bloques[i].split(":");

                                                            if (partes.length === 2) {
                                                                let semana = parseInt(partes[0].trim(), 10);
                                                                let cantidad = parseInt(partes[1].trim(), 10);

                                                                let medidaContenedor = cantidad / cantidadContenedor;

                                                                if(semanaRow == semana){
                                                                    return Number.isInteger(medidaContenedor) ? medidaContenedor : medidaContenedor.toFixed(2);
                                                                }

                                                            }
                                                        }

                                                        return '';

                                                    },
                                                    hidden: true, sortable: false, filterable: false, columnMenu: false
                                                },

                                            <?php } ?>
                                        ]
                                    },
                                    {
										title: "Listado de Ordenes Anual",
										headerTemplate: '<div class="ui fluid black top attached label" style="height: 100%;"></div>',
										headerAttributes: { style: "background: white; text-align: center;"},
										columns: [
                                            {
                                                field: "ven_arc_fecha_envio", title: 'Fecha Max Embarque', width: 150, attributes:{ style: "text-align: center;" },
                                                headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic attached label" style="height: 100%;">Fecha Max <br> Embarque</div>',
                                                hidden: false, sortable: false, filterable: false
                                            },
                                            {
                                                field: "", title: 'Cantidad FCL', width: 150, attributes:{ style: "text-align: center;" },
                                                headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic attached label" style="height: 100%;">Cantidad FCL</div>',
                                                template: function(dataItem){

                                                    let estado = dataItem.ven_arc__edo_id == <?= constant('ESTADO_ANULADO') ?> || dataItem.ven_ord_prod__edo_id == <?= constant('ESTADO_ANULADO') ?> || false;

                                                    if(estado){
                                                        return '---';
                                                    }

                                                    let cantidadContenedor = dataItem.ven_ord_prod_total_cantidad_producto / dataItem.ven_arc_contenedor;

                                                    let cantidad = dataItem.ven_ord_prod_prodc_cantidad || dataItem.ven_arc_prod_cantidad || 0;

                                                    let medidaContenedor = cantidad / cantidadContenedor;

                                                    return Number.isInteger(medidaContenedor) ? medidaContenedor : medidaContenedor.toFixed(2);

                                                },
                                                hidden: false, sortable: false, filterable: false
                                            },
                                            {
                                                field: "", title: 'Embarcado FCL', width: 150, attributes:{ style: "text-align: center;" },
                                                headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic attached label" style="height: 100%;">Embarcado FCL</div>',
                                                template: function(dataItem){

                                                    let estado = dataItem.ven_arc__edo_id == <?= constant('ESTADO_ANULADO') ?> || dataItem.ven_ord_prod__edo_id == <?= constant('ESTADO_ANULADO') ?> || false;

                                                    if(estado){
                                                        return 0;
                                                    }

                                                    let cantidadContenedor = dataItem.ven_ord_prod_total_cantidad_producto / dataItem.ven_arc_contenedor;

                                                    let cantidadProgramada = 0;

                                                    let bloques = dataItem.cantidad_programada.split("|");

                                                    for (let i = 0; i < bloques.length; i++) {
            
                                                        let partes = bloques[i].split(":");
                                                        
                                                        if (partes.length === 2) {
                                                            let semana = parseInt(partes[0].trim(), 10);
                                                            let cantidad = parseInt(partes[1].trim(), 10);

                                                            let medidaContenedor = cantidad / cantidadContenedor;

                                                            cantidadProgramada += medidaContenedor;

                                                        }
                                                    }

                                                    return  Number.isInteger(cantidadProgramada) ? cantidadProgramada : cantidadProgramada.toFixed(2);;

                                                },
                                                hidden: false, sortable: false, filterable: false
                                            },
                                            {
                                                field: "", title: 'Saldo FCL', width: 150, attributes:{ style: "text-align: center;" },
                                                headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic attached label" style="height: 100%;">Saldo FCL</div>',
                                                template: function(dataItem){

                                                    let estado = dataItem.ven_arc__edo_id == <?= constant('ESTADO_ANULADO') ?> || dataItem.ven_ord_prod__edo_id == <?= constant('ESTADO_ANULADO') ?> || false;

                                                    if(estado){
                                                        return '---';
                                                    }

                                                    let cantidadContenedor = dataItem.ven_ord_prod_total_cantidad_producto / dataItem.ven_arc_contenedor;

                                                    let cantidadProgramada = 0;

                                                    let bloques = dataItem.cantidad_programada.split("|");

                                                    for (let i = 0; i < bloques.length; i++) {
            
                                                        let partes = bloques[i].split(":");
                                                        
                                                        if (partes.length === 2) {
                                                            let semana = parseInt(partes[0].trim(), 10);
                                                            let cantidad = parseInt(partes[1].trim(), 10);

                                                            let medidaContenedor = cantidad / cantidadContenedor;

                                                            cantidadProgramada += medidaContenedor;

                                                        }
                                                    }

                                                    let cantidadTotal = dataItem.ven_ord_prod_prodc_cantidad || dataItem.ven_arc_prod_cantidad || 0;

                                                    let medidaContenedor = cantidadTotal / cantidadContenedor;

                                                    let saldo = medidaContenedor - cantidadProgramada;

                                                    let number = Number.isInteger(saldo) ? saldo : saldo.toFixed(2);

                                                    if(saldo <= 0){

                                                        return '<div class="ui label grey">'+ number +'</div>';

                                                    } else{

                                                        return '<div class="ui label yellow">'+ number +'</div>';

                                                    }

                                                },
                                                hidden: false, sortable: false, filterable: false
                                            },
                                            {
                                                field: "", title: 'Dias Restantes', width: 150, attributes:{ style: "text-align: center;" },
                                                headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic attached label" style="height: 100%;">Dias Restantes</div>',
                                                template: function(dataItem){

                                                    if (!dataItem.ven_arc_fecha_envio) return '---';
                                                    let fechaEnvio = new Date(dataItem.ven_arc_fecha_envio);
                                                    let hoy = new Date();
                                                    let diferencia = Math.ceil((fechaEnvio - hoy) / (1000 * 60 * 60 * 24));
                                                    
                                                    return diferencia; 
                                                },
                                                hidden: false, sortable: false, filterable: false
                                            }
                                        ]
                                    }
                                ],
                                dataBound: function(e){
                                    var grid = this;
                                    var items = grid.items(); 

                                    items.each(function(index, rowHtml) {

                                        var dataItem = grid.dataItem(rowHtml);
                                        let estado = dataItem.ven_arc__edo_id == <?= constant('ESTADO_ANULADO') ?> || dataItem.ven_ord_prod__edo_id == <?= constant('ESTADO_ANULADO') ?> || false;
                                        
                                        if (estado === true) {
                                            $(rowHtml).css("color", 'red'); 
                                        } 
                                    });
                                }
                            }
                        );
                                   
						break;
                    case 'PagoComision':

                        var ListadoPagoComision = ERP.Grid.init(
                            {
                                input: $("#ListadoPagoComision"),
                            },
                            {
                                height: '100%',
                                size: 'medium',
                                dataSource: {
                                    transport: {
                                        read: {
                                            url: '/ventas/wsg/procesos-venta/listado-datos'
                                        },
                                        parameterMap: function(options){
                                            let params = JSON.stringify($.makeArray(options));
                                            
                                            options = {};
                                            options.params = params;
                                            options.table = 'ProgramacionOrdenProduccionProducto';
                                            options.joins = JSON.stringify({ 
                                                programacion: true, 
                                                programacion_orden_produccion: true,
                                                orden_produccion: true,
                                                orden_produccion_destino: true,
                                                orden_produccion_producto: true,
                                                archivo: true,
                                                archivo_producto: true,
                                                archivo_puerto_descarga: true,
                                                archivo_empresa_comprador: true,
                                                producto: true
                                            });
                                            
                                            return options;
                                        }
                                    },
                                    serverFiltering: true,
                                    serverPaging: true,
                                    serverSorting: true,
                                    sort: { field: 'ven_prog_ord_prod_prodc_id', dir: "asc"},
                                    filter: [
                                        { field: "ven_prog_ord_prod_prodc__edo_id", operator: "neq", value: <?= constant('ESTADO_ELIMINADO') ?> }, // estado programacion orden produccion producto
                                        { field: "ven_prog_ord_prod__edo_id", operator: "neq", value: <?= constant('ESTADO_ELIMINADO') ?> }, // estado programacion orden produccion
                                        { field: "ven_prog__edo_id", operator: "neq", value: <?= constant('ESTADO_ELIMINADO') ?> }, // estado programacion
                                        { field: "ven_prog__emp_id", operator: "eq", value: <?= $idEmpresa ?> }, // empresa programacion
                                        { field: "ven_prog_fecha", operator: "gte", value: new Date(new Date().getFullYear(), 0, 1) }, // registros desde el 1 de enero de este año
                                    ],
                                    schema: {
                                            model: {
                                                id: 'ven_prog_ord_prod_id',
                                                fields: {
                                                    ven_arc_numero: { type: 'string' },
                                                    ven_arc_contenedor: { type: 'number'},
                                                    ven_arc_fecha_archivo: { type: 'date' },
                                                    ven_prog_ord_prod_eta_destino: { type: 'date' },
                                                    ven_prog_ord_prod_eta_paita: { type: 'date' },
                                                    
                                                }
                                            }
                                        }
                                },
                                columns: [
                                    {
                                        field: "ven_prog_semana", title: 'WEEK', width: 150, attributes:{ style: "text-align: center;" },
                                        headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic attached label" style="height: 100%;">WEEK</div>',
                                        hidden: false, sortable: false, filterable: false
                                    },
                                    {
                                        field: "ven_arc_fecha_archivo", title: 'MONTH', width: 150, attributes:{ style: "text-align: center;" },
                                        headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic attached label" style="height: 100%;">MONTH</div>',
                                        hidden: false, sortable: false, filterable: false, format: "{0:MM}"
                                    },
                                    {
                                        field: "ven_arc_numero", title: 'OP', width: 150, attributes:{ style: "text-align: center;" },
                                        headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic attached label" style="height: 100%;">OP</div>',
                                        template: function(dataItem){

                                            return dataItem.ven_arc_numero + '-'+ dataItem.ven_arc_contenedor;

                                        },
                                        hidden: false, sortable: false, filterable: false
                                    },
                                    {
                                        field: "ven_arc_contenedor", title: 'FCL', width: 100, attributes:{ style: "text-align: center;" },
                                        headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic attached label" style="height: 100%;">FCL</div>',
                                        hidden: false, sortable: false, filterable: false, columnMenu: false
                                    },
                                    {
                                        field: "ven_emp_abreviatura_c", title: 'CLIENTE', width: 150, attributes:{ style: "text-align: center;" },
                                        headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic attached label" style="height: 100%;">CLIENTE</div>',
                                        hidden: false, sortable: false, filterable: false
                                    },
                                    {
                                        field: "ven_prt_nombre_od", title: 'PUERTO', width: 150, attributes:{ style: "text-align: center;" },
                                        headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic attached label" style="height: 100%;">PUERTO</div>',
                                        template: function(dataItem){

                                            return dataItem.ven_prt_nombre_od || dataItem.ven_prt_nombre_d || '---';

                                        },
                                        hidden: false, sortable: false, filterable: false
                                    },
                                    {
                                        field: "ven_prt_pais_od", title: 'PAIS', width: 150, attributes:{ style: "text-align: center;" },
                                        headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic attached label" style="height: 100%;">PAIS</div>',
                                        template: function(dataItem){

                                            return dataItem.ven_prt_pais_od || dataItem.ven_prt_pais_d || '---';

                                        },
                                        hidden: false, sortable: false, filterable: false
                                    },
                                    {
                                        field: "", title: 'PAYMENT TERMS', width: 150, attributes:{ style: "text-align: center;" },
                                        headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic attached label" style="height: 100%;">PAYMENT <br> TERMS</div>',
                                        hidden: false, sortable: false, filterable: false
                                    },
                                    {
                                        field: "", title: 'BALANCE', width: 150, attributes:{ style: "text-align: center;" },
                                        headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic attached label" style="height: 100%;">BALANCE</div>',
                                        hidden: false, sortable: false, filterable: false
                                    },
                                    {
                                        field: "", title: 'PAID (USD)', width: 150, attributes:{ style: "text-align: center;" },
                                        headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic attached label" style="height: 100%;">PAID (USD)</div>',
                                        hidden: false, sortable: false, filterable: false
                                    },
                                    {
                                        field: "", title: 'TOTAL AMOUNT (USD)', width: 150, attributes:{ style: "text-align: center;" },
                                        headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic attached label" style="height: 100%;">TOTAL AMOUNT <br> (USD)</div>',
                                        hidden: false, sortable: false, filterable: false
                                    },
                                    {
                                        field: "", title: 'FLETE', width: 150, attributes:{ style: "text-align: center;" },
                                        headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic attached label" style="height: 100%;">FLETE</div>',
                                        hidden: false, sortable: false, filterable: false
                                    },
                                    {
                                        field: "", title: 'FOB AMOUNT', width: 150, attributes:{ style: "text-align: center;" },
                                        headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic attached label" style="height: 100%;">FOB AMOUNT</div>',
                                        hidden: false, sortable: false, filterable: false
                                    },
                                    {
                                        field: "", title: 'TM', width: 150, attributes:{ style: "text-align: center;" },
                                        headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic attached label" style="height: 100%;">TM</div>',
                                        hidden: false, sortable: false, filterable: false
                                    },
                                    {
                                        field: "", title: 'INVOICE', width: 150, attributes:{ style: "text-align: center;" },
                                        headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic attached label" style="height: 100%;">INVOICE</div>',
                                        hidden: false, sortable: false, filterable: false
                                    },
                                    {
                                        field: "ven_prog_ord_prod_eta_destino", title: 'ETD', width: 150, attributes:{ style: "text-align: center;" },
                                        headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic attached label" style="height: 100%;">ETD</div>',
                                        hidden: false, sortable: false, filterable: false, format: "{0:dd-MMM-yyyy}"
                                    },
                                    {
                                        field: "ven_prog_ord_prod_eta_paita", title: 'ETA', width: 150, attributes:{ style: "text-align: center;" },
                                        headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic attached label" style="height: 100%;">ETA</div>',
                                        hidden: false, sortable: false, filterable: false, format: "{0:dd-MMM-yyyy}"
                                    },
                                    {
                                        field: "", title: 'BROKER / CONTACT', width: 150, attributes:{ style: "text-align: center;" },
                                        headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic attached label" style="height: 100%;">BROKER / <br> CONTACT</div>',
                                        hidden: false, sortable: false, filterable: false
                                    },
                                    {
                                        field: "", title: 'COMISION', width: 150, attributes:{ style: "text-align: center;" },
                                        headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic attached label" style="height: 100%;">COMISION</div>',
                                        hidden: false, sortable: false, filterable: false
                                    },
                                    {
                                        field: "", title: 'TOTAL USD', width: 150, attributes:{ style: "text-align: center;" },
                                        headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic attached label" style="height: 100%;">TOTAL USD</div>',
                                        hidden: false, sortable: false, filterable: false
                                    },
                                    {
                                        field: "", title: 'INVOICE', width: 150, attributes:{ style: "text-align: center;" },
                                        headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic attached label" style="height: 100%;">INVOICE</div>',
                                        hidden: false, sortable: false, filterable: false
                                    },
                                    {
                                        field: "", title: 'OBSERVACION', width: 150, attributes:{ style: "text-align: center;" },
                                        headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic attached label" style="height: 100%;">OBSERVACION</div>',
                                        hidden: false, sortable: false, filterable: false
                                    },
                                ]

                            }
                        );

                        break;
				}

            }
        });

    }

</script>