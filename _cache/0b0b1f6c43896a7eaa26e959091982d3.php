<div style="width: 100%; background: white; height: 100%;" id="ContenedorPrincipalVentasControlEmbarque">

	<div class="ui stackable segment basic raised menu grid computer only" id="menuGeneral"  style="margin: 0;">
		<div class="item header active"><i class="laptop icon"></i> Modulo Ventas | Control de Embarques</div>
		<a class="item blue" data-tab="Ordenes"><i class="file invoice icon"></i> Estado Ordenes</a>
        <a class="item green" data-tab="BD"><i class="file invoice icon"></i> BD</a>
	
	</div>

	<div class="ui bottom attached tab basic segment" data-tab="Ordenes" style="width: 100%; height: calc(100% - 53.84px);">
		
        <div id="ListadoOrdenes"></div>
		
	</div>
    <div class="ui bottom attached tab basic segment" data-tab="BD" style="width: 100%; height: calc(100% - 53.84px);">

	    <div id="spreadsheetProgramacion"></div>
		
	</div>
</div>

<script defer type="text/javascript" charset="utf-8">
	
	var startPage = function() {
	
		// <?php if ($idUser != 1) { ?>
		
		// 	$('#ContenedorPrincipalVentas').dimmer({
		// 		displayLoader: true,
		// 		closable: false,
		// 		loaderVariation: 'slow orange medium elastic',
		// 		loaderText: 'En Cambios...'
		// 	}).dimmer('show');
		
		// <?php } ?>
		
		$("#menuGeneral .item").tab({
			ignoreFirstLoad: true,
			onFirstLoad: function(tabPath, parameterArray, historyEvent){

				switch(tabPath){
					case 'Ordenes':

						kendoGridNuevo({
							input: $("#Listado" + tabPath),
							grid: {
								height: "calc(100%)",
								dataSource: {
									transport: {
										read: {
											url: '/ventas/wsg/procesos-venta/listado-datos',
										},
										parameterMap: function(options){
											let params = JSON.stringify($.makeArray(options));
											
											options = {};
											options.params = params;
											options.table = 'ProgramacionOrdenProduccion';
                                            options.joins = JSON.stringify({
												programacion: true,
                                                orden_produccion: true,
                                                orden_produccion_destino: true,
                                                archivo: true,
                                                archivo_puerto_descarga: true,
                                                archivo_empresa_comprador: true,
                                                programacion_orden_produccion_producto: true,
                                                orden_produccion_producto: true,
                                                archivo_producto: true,
                                                producto: true
											});
											
											return options;
										}
									},
									serverFiltering: true,
                                    filter: [
                                        // { field: "ven_prog_ord_prod__ven_prog_id", operator: "eq", value: e.data.ven_prog_id},
                                        { field: "ven_prog_ord_prod__edo_id", operator: "neq", value: <?= constant('ESTADO_ELIMINADO') ?> }
                                    ],
                                    fields: {
                                        id: 'ven_prog_ord_prod_id',
                                        fields: {
                                            ven_arc_numero: { type: 'string', editable: false },
                                            ven_arc_fecha_archivo: { type: 'date', editable: false},
                                            loc_nombre: { type: 'enums', editable: false }
                                        }
                                    },
								},
                                size: "small",
								// toolbar: [
								// 	{
								// 		template: '<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabPath +"'" + ');"><i class="plus icon"></i> Excel Listado</a>'
								// 	}
								// ],
								columns: [
									{
										title: "Listado Ordenes",
										headerTemplate: '<div class="ui fluid blue top attached label">Listado Ordenes</div>',
										headerAttributes: { style: "background: white; text-align: center; color: blue; height: 10px;"},
										columns: [
											{
												field: "ven_arc_numero", title: 'OP', width: 150, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">OP</div>',
                                                template: "#= ven_arc_numero #-#= ven_arc_contenedor #",
												hidden: false, sortable: false, filterable: false
											},
                                            {
												field: "ven_arc_fecha_archivo", title: 'Fecha', width: 150, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Fecha</div>',
												hidden: false, sortable: false, filterable: true, format: "{0:dd 'de' MMMM 'del' yyyy}"
											},
                                            {
												field: "ven_prt_nombre_od", title: 'Destino', width: 150, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Destino</div>',
                                                template: function(dataItem){

                                                    let destino = dataItem.ven_prt_nombre_od || dataItem.ven_prt_nombre_d || '---';

                                                    return destino;
                                                },
												hidden: false, sortable: false, filterable: true
											},
                                            {
												field: "ven_ord_prod_cliente", title: 'Cliente', width: 150,  attributes:{ style: "text-align: center; white-space:nowrap; overflow: hidden; text-overflow: ellipsis;"},
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Cliente</div>',
                                                template: function(dataItem){

                                                    let cliente = dataItem.ven_ord_prod_cliente || dataItem.ven_arc_comprador_nombre || dataItem.ven_emp_nombre_c || '---';

                                                    return cliente;

                                                },
												hidden: false, sortable: false, filterable: true
											},
                                             {
												field: "ven_ord_prod_prodc_titulo", title: 'Producto', width: 300,  attributes:{ style: "text-align: center; white-space:nowrap; overflow: hidden; text-overflow: ellipsis;"},
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Producto</div>',
                                                template: function(dataItem){

                                                    let producto = dataItem.ven_ord_prod_prodc_titulo || dataItem.ven_prod_codigo_op || '---';

                                                    return producto;

                                                },
												hidden: false, sortable: false, filterable: true
											},
                                            {
												field: "ven_arc_prod_precio", title: 'Unit Price USD/TM', width: 150, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label small" style="height: 100%;">Unit Price <br> USD/TM</div>',
												hidden: false, sortable: false, filterable: true
											},
                                            {
												field: "OBS", title: 'OBS', width: 150, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">OBS</div>',
												hidden: true, sortable: false, filterable: true, columnMenu: true
											}
										]
										
									},
                                    {
										title: "Semanas",
										headerTemplate: '<div class="ui fluid black top attached label" style="height: 100%;">Semanas</div>',
										headerAttributes: { style: "background: white; text-align: center; color: white;"},
										columns: [
                                            <?php foreach ($semanas as $semana) { ?>

                                                {
                                                    field: '<?= $semana['semana'] ?>', title: '<?= $semana['semana'] ?>', width: 50, attributes:{ style: "text-align: center;" },
                                                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;"><?= $semana['semana'] ?></div>',
                                                    hidden: '<?= $semana['hidden'] ?>', sortable: false, filterable: false, columnMenu: false
                                                },

                                            <?php } ?>
										]
									},
                                    {
										title: "",
										headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;"></div>',
										headerAttributes: { style: "background: white; text-align: center; color: blue;"},
										columns: [
											{
												field: "", title: 'Fecha Max Embarque', width: 150, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Fecha Max Embarque</div>',
												hidden: false, sortable: false, filterable: false
											},
											{
												field: "", title: 'Cantidad FCL', width: 150, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Cantidad FCL</div>',
												hidden: false, sortable: false, filterable: true
											},
                                            {
												field: "", title: 'Embarcado FCL', width: 150, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Embarcado FCL</div>',
												hidden: false, sortable: false, filterable: true
											},
                                            {
												field: "", title: 'Saldo FCL', width: 150, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Saldo FCL</div>',
												hidden: false, sortable: false, filterable: true
											},
                                            {
												field: "", title: 'Dias Restantes', width: 150, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Dias Restantes</div>',
												hidden: false, sortable: false, filterable: true
											}
										]
										
									},
                                    {
										title: "",
										headerTemplate: '<div class="ui fluid grey top attached label" style="height: 100%;"></div>',
										headerAttributes: { style: "background: white; text-align: center; color: blue;"},
										columns: [
											{
												field: "", title: 'Total BPD', width: 150, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Total BPD</div>',
												hidden: false, sortable: false, filterable: false
											},
											{
												field: "", title: 'Total BPDG', width: 150, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Total BPDG</div>',
												hidden: false, sortable: false, filterable: true
											},
                                            {
												field: "", title: 'Total GSS', width: 150, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Total GSS</div>',
												hidden: false, sortable: false, filterable: true
											},
                                            {
												field: "", title: 'Total T+W', width: 150, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Total T+W</div>',
												hidden: false, sortable: false, filterable: true
											},
                                            {
												field: "", title: 'Total ACC/ACP', width: 150, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Total ACC/ACP</div>',
												hidden: false, sortable: false, filterable: true
											},
                                            {
												field: "", title: 'Total RBC', width: 150, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Total RBC</div>',
												hidden: false, sortable: false, filterable: true
											},
                                            {
												field: "", title: 'Total RB/RSEC', width: 150, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Total RB/RSEC</div>',
												hidden: false, sortable: false, filterable: true
											},
                                            {
												field: "", title: 'Total SL', width: 150, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Total SL</div>',
												hidden: false, sortable: false, filterable: true
											},
                                            {
												field: "", title: 'Total BPM', width: 150, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Total BPM</div>',
												hidden: false, sortable: false, filterable: true
											},
                                            {
												field: "", title: 'Total BPG', width: 150, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Total BPG</div>',
												hidden: false, sortable: false, filterable: true
											},
                                            {
												field: "", title: 'Total NP', width: 150, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Total NP</div>',
												hidden: false, sortable: false, filterable: true
											},
                                            {
												field: "", title: 'Total LM/MG', width: 150, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Total LM/MG</div>',
												hidden: false, sortable: false, filterable: true
											},
                                            {
												field: "", title: 'Total MTO/FP', width: 150, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Total MTO/FP</div>',
												hidden: false, sortable: false, filterable: true
											}
										]
										
									},
								],
								dataBound: function (e) {
									UpdateMDL();
									
									$('.label.icon').popup();
									
								},
								scrollable: {
									endless :true
								},
								columnMenu: {
									autoSize: true,
									componentType: 'modern',
									adaptiveMode: 'auto',
									filterable: true
								},
								pageable: {
									refresh: true,
									previousNext: false,
									numeric: false,
									messages: {
										display: '<div class="ui basic teal label">Listando {0}-{1} de {2} registros</div>',
										empty: '<div class="ui basic red label">No se encontraron registros</div>'	
									}
								},
								sortable: {
									mode: 'multiple'
								}
							}
						});
                        break;
					case 'BD':

						KendoSpreadsheetNuevo({
							type: 'spreadsheet',
							input: $("#spreadsheetProgramacion"),
							spreadsheet: {
								sheetsbar: false,
								toolbar: {
									home: [
										'open'
									],
									insert: true,
									data: true
								}
							}
						});

					break;
                }
			}
		});

	}

    function ExcelKendoGrid(variable){
		
		$("#Listado"+variable).data("kendoGrid").saveAsExcel();
		
	}

	function kendoGridNuevo(objeto){
	
		if (objeto.input.data("kendoGrid")) {
			console.log('Ya existe el kendoGrid '+ objeto.input.attr('id'));
			return false;
		}

		kendo.culture("es-PE");
		
		let grid = objeto.input.kendoGrid({
			adaptiveMode: objeto.grid.adaptiveMode ?? 'auto', // Modo adaptable del grid
			allowCopy: objeto.grid.allowCopy ?? false, // Permitir copiar contenido
			allowPaste: objeto.grid.allowPaste ?? false, // Permitir pegar contenido
			altRowTemplate: objeto.grid.altRowTemplate, // Plantilla para filas alternas
			autoBind: objeto.grid.autoBind ?? true, // Activar carga automática
			columnResizeHandleWidth: objeto.grid.columnResizeHandleWidth ?? 3, // Ancho del manejador de redimensionamiento de columnas
			columns: objeto.grid.columns ?? [], // Configuración de columnas
			columnMenu: {
				adaptiveMode: objeto.grid.columnMenu?.adaptiveMode ?? 'none', // Modo adaptable del menú de columnas
				autoSize: objeto.grid.columnMenu?.autoSize ?? false, // Ajustar automáticamente el tamaño de las columnas
				columns: {
					sort: objeto.grid.columnMenu?.columns?.sort ?? null, // Ordenamiento de columnas
					groups: objeto.grid.columnMenu?.columns?.groups ?? [] // Grupos de columnas
				},
				filterable: objeto.grid.columnMenu?.filterable ?? false, // Activar filtros en el menú de columnas
				componentType: objeto.grid.columnMenu?.componentType ?? 'clasic', // Tipo de componente del menú de columnas
				clearAllFilters: objeto.grid.columnMenu?.clearAllFilters ?? false, // Limpiar todos los filtros
				sortable: objeto.grid.columnMenu?.sortable ?? true, // Activar ordenamiento en el menú de columnas
				messages: {
					apply: objeto.grid.columnMenu?.messages?.apply ?? 'Aplicar', // Mensaje para aplicar cambios
					autoSizeColumn: objeto.grid.columnMenu?.messages?.autoSizeColumn ?? 'Ajustar automaticamente esta Columna', // Mensaje para ajustar automáticamente una columna
					autoSizeAllColumns: objeto.grid.columnMenu?.messages?.autoSizeAllColumns ?? 'Ajustar automaticamente todas las columnas', // Mensaje para ajustar automáticamente todas las columnas
					buttonTitle: objeto.grid.columnMenu?.messages?.buttonTitle ?? '{0} Editar la configuración de la columna', // Título del botón para editar configuración
					clear: objeto.grid.columnMenu?.messages?.clear ?? 'Limpiar', // Mensaje para limpiar configuración
					clearAllFilters: objeto.grid.columnMenu?.messages?.clearAllFilters ?? 'Borrar todos los filtros', // Mensaje para borrar todos los filtros
					column: objeto.grid.columnMenu?.messages?.column ?? 'Columna', // Mensaje para columna
					columns: objeto.grid.columnMenu?.messages?.columns ?? 'Columnas', // Mensaje para columnas
					columnVisibility: objeto.grid.columnMenu?.messages?.columnVisibility ?? 'Visibilidad de columna', // Mensaje para visibilidad de columna
					filter: objeto.grid.columnMenu?.messages?.filter ?? 'Filtro', // Mensaje para filtro
					lock: objeto.grid.columnMenu?.messages?.lock ?? 'Bloquear Columna', // Mensaje para bloquear columna
					moveNext: objeto.grid.columnMenu?.messages?.moveNext ?? 'Sigue adelante', // Mensaje para mover siguiente
					movePrev: objeto.grid.columnMenu?.messages?.movePrev ?? 'Mover anterior', // Mensaje para mover anterior
					groupColumn: objeto.grid.columnMenu?.messages?.groupColumn ?? 'Agrupar Columna', // Mensaje para agrupar columna
					ungroupColumn: objeto.grid.columnMenu?.messages?.ungroupColumn ?? 'Desagrupar columna', // Mensaje para desagrupar columna
					reset: objeto.grid.columnMenu?.messages?.reset ?? 'Limpiar', // Mensaje para restablecer configuración
					sortAscending: objeto.grid.columnMenu?.messages?.sortAscending ?? 'Ordenar de forma ascendente', // Mensaje para ordenar ascendente
					sortDescending: objeto.grid.columnMenu?.messages?.sortDescending ?? 'Ordenar de forma descendente', // Mensaje para ordenar descendente
					setColumnPosition: objeto.grid.columnMenu?.messages?.setColumnPosition ?? 'Establecer posición de columna', // Mensaje para establecer posición de columna
					settings: objeto.grid.columnMenu?.messages?.settings ?? 'Configuración de columna', // Mensaje para configuración de columna
					stick: objeto.grid.columnMenu?.messages?.stick ?? 'Pegar Columna', // Mensaje para pegar columna
					unstick: objeto.grid.columnMenu?.messages?.unstick ?? 'Despegar columna', // Mensaje para despegar columna
					unlock: objeto.grid.columnMenu?.messages?.unlock ?? 'Desbloquear columna', // Mensaje para desbloquear columna
				}
			},
			contextMenu: objeto.grid.contextMenu, // Menú contextual del grid
			dataSource: new kendo.data.DataSource({
				transport: {
					read: {
						url: objeto.grid.dataSource?.transport?.read.url ?? '', // URL para leer los datos
						dataType: objeto.grid.dataSource?.transport?.read.dataType ?? "jsonp", // Tipo de datos de respuesta
						type: objeto.grid.dataSource?.transport?.read.type ?? 'post' // Método HTTP para la solicitud
					},
					parameterMap: objeto.grid.dataSource?.transport?.parameterMap, // Mapeo de parámetros para la solicitud
					requestEnd: objeto.grid.dataSource?.transport?.requestEnd //  Evento que se dispara al finalizar una solicitud en el dataSource del grid.
				},
				pageSize: objeto.grid.dataSource?.pageSize ?? 50, // Tamaño de página
				serverPaging: objeto.grid.dataSource?.serverPaging ?? true, // Paginación del servidor
				serverFiltering: objeto.grid.dataSource?.serverFiltering ?? true, // Filtrado del servidor
				serverSorting: objeto.grid.dataSource?.serverSorting ?? true, // Ordenamiento del servidor
				sort: objeto.grid.dataSource?.sort,
				filter: objeto.grid.dataSource?.filter,
				schema: {
					data: objeto.grid.dataSource?.schema?.data ?? 'data', // Datos del grid
					total: objeto.grid.dataSource?.schema?.total ?? 'count', // Total de registros
					model: objeto.grid.dataSource?.schema?.model
				},
			}),
			detailTemplate: objeto.grid.detailTemplate, // Plantilla de detalle
			editable: objeto.grid.editable ?? false, // Habilitar edición
			encodeTitles: objeto.grid.encodeTitle ?? false, // Codificar títulos
			excel: {
				allPages: objeto.grid.excel?.allPages ?? false, // Exportar todas las páginas
				fileName: objeto.grid.excel?.fileName ?? 'Export.xlsx', // Nombre del archivo exportado
				filterable: objeto.grid.excel?.filterable ?? false, // Habilitar filtros en exportación
				collapsible: objeto.grid.excel?.collapsible ?? false, // Habilitar colapsado en exportación
				forceProxy: objeto.grid.excel?.forceProxy ?? false, // Forzar uso de proxy
				proxyURL: objeto.grid.excel?.proxyURL ?? null // URL del proxy
			},
			filterable: {
				extra: objeto.grid.filterable?.extra ?? true, // Mostrar filtros adicionales
				messages: {
					and: objeto.grid.filterable?.messages?.and ?? 'y', // Mensaje para "y"
					buttonTitle: objeto.grid.filterable?.messages?.buttonTitle ?? '{0} Configuración de la columna de filtro', // Título del botón de filtro
					clear: objeto.grid.filterable?.messages?.clear ?? 'Limpiar', // Mensaje para limpiar filtro
					filter: objeto.grid.filterable?.messages?.filter ?? 'Filtro', // Mensaje para aplicar filtro
					info: objeto.grid.filterable?.messages?.info ?? 'Mostrar elementos con valor que:', // Información del filtro
					title: objeto.grid.filterable?.messages?.title ?? 'Mostrar elementos con valor que:', // Título del filtro
					isFalse: objeto.grid.filterable?.messages?.isFalse ?? 'Es falso', // Mensaje para falso
					isTrue: objeto.grid.filterable?.messages?.isTrue ?? 'Es verdadero', // Mensaje para verdadero
					or: objeto.grid.filterable?.messages?.or ?? 'o', // Mensaje para "o"
					search: objeto.grid.filterable?.messages?.search ?? 'Buscar', // Mensaje para buscar
					selectValue: objeto.grid.filterable?.messages?.selectValue ?? '-Seleccionar Valor-', // Mensaje para seleccionar valor
					selectedItemsFormat: objeto.grid.filterable?.messages?.selectedItemsFormat ?? '{0} Items Seleccionados', // Formato de elementos seleccionados
					operator: objeto.grid.filterable?.messages?.operator ?? 'Operador', // Mensaje para operador
					additionalOperator: objeto.grid.filterable?.messages?.additionalOperator ?? 'Operador adicional', // Mensaje para operador adicional
					value: objeto.grid.filterable?.messages?.value ?? 'Valor', // Mensaje para valor
					additionalValue: objeto.grid.filterable?.messages?.additionalValue ?? 'Valor Adicional', // Mensaje para valor adicional
					logic: objeto.grid.filterable?.messages?.logic ?? 'Lógico', // Mensaje para lógica
					checkAll: objeto.grid.filterable?.messages?.checkAll ?? 'Seleccionar Todo' // Mensaje para seleccionar todo
				},
				mode: objeto.grid.filterable?.mode ?? 'menu', // Modo de filtro
				operators: {
					string: {
						eq: objeto.grid.filterable?.operators?.string?.eq ?? 'Es igual a', // Operador "igual a" para cadenas
						neq: objeto.grid.filterable?.operators?.string?.neq ?? 'No es igual a', // Operador "no igual a" para cadenas
						isnull: objeto.grid.filterable?.operators?.string?.isnull ?? 'Es null', // Operador "es null" para cadenas
						isnotnull: objeto.grid.filterable?.operators?.string?.isnotnull ?? 'No es null', // Operador "no es null" para cadenas
						isempty: objeto.grid.filterable?.operators?.string?.isempty ?? 'Está vacío', // Operador "está vacío" para cadenas
						isnotempty: objeto.grid.filterable?.operators?.string?.isnotempty ?? 'No está vacío', // Operador "no está vacío" para cadenas
						isnullorempty: objeto.grid.filterable?.operators?.string?.isnullorempty ?? 'No tiene valor', // Operador "no tiene valor" para cadenas
						isnotnullorempty: objeto.grid.filterable?.operators?.string?.isnotnullorempty ?? 'Tiene valor', // Operador "tiene valor" para cadenas
						startswith: objeto.grid.filterable?.operators?.string?.startswith ?? 'Comienza con', // Operador "comienza con" para cadenas
						doesnotstartwith: objeto.grid.filterable?.operators?.string?.doesnotstartwith ?? 'No empieza con', // Operador "no empieza con" para cadenas
						contains: objeto.grid.filterable?.operators?.string?.contains ?? 'Contiene', // Operador "contiene" para cadenas
						doesnotcontain: objeto.grid.filterable?.operators?.string?.doesnotcontain ?? 'No contiene', // Operador "no contiene" para cadenas
						endswith: objeto.grid.filterable?.operators?.string?.endswith ?? 'Termina con', // Operador "termina con" para cadenas
						doesnotendwith: objeto.grid.filterable?.operators?.string?.doesnotendwith ?? 'No termina con' // Operador "no termina con" para cadenas
					},
					number: {
						eq: objeto.grid.filterable?.operators?.number?.eq ?? 'Es igual a', // Operador "igual a" para números
						neq: objeto.grid.filterable?.operators?.number?.neq ?? 'No es igual a', // Operador "no igual a" para números
						isnull: objeto.grid.filterable?.operators?.number?.isnull ?? 'Es null', // Operador "es null" para números
						isnotnull: objeto.grid.filterable?.operators?.number?.isnotnull ?? 'No es null', // Operador "no es null" para números
						gte: objeto.grid.filterable?.operators?.number?.gte ?? 'Es mayor o igual a', // Operador "mayor o igual a" para números
						gt: objeto.grid.filterable?.operators?.number?.gt ?? 'Es mayor que', // Operador "mayor que" para números
						lte: objeto.grid.filterable?.operators?.number?.lte ?? 'Es menor o igual a', // Operador "menor o igual a" para números
						lt: objeto.grid.filterable?.operators?.number?.lt ?? 'Es menor que' // Operador "menor que" para números
					},
					date: {
						eq: objeto.grid.filterable?.operators?.date?.eq ?? 'Es igual a', // Operador "igual a" para fechas
						neq: objeto.grid.filterable?.operators?.date?.neq ?? 'No es igual a', // Operador "no igual a" para fechas
						isnull: objeto.grid.filterable?.operators?.date?.isnull ?? 'Es null', // Operador "es null" para fechas
						isnotnull: objeto.grid.filterable?.operators?.date?.isnotnull ?? 'No es null', // Operador "no es null" para fechas
						gte: objeto.grid.filterable?.operators?.date?.gte ?? 'Es posterior o igual a', // Operador "posterior o igual a" para fechas
						gt: objeto.grid.filterable?.operators?.date?.gt ?? 'Es después', // Operador "después" para fechas
						lte: objeto.grid.filterable?.operators?.date?.lte ?? 'Es anterior o igual a', // Operador "anterior o igual a" para fechas
						lt: objeto.grid.filterable?.operators?.date?.lt ?? 'Es antes' // Operador "antes" para fechas
					},
					enums: {
						eq: objeto.grid.filterable?.operators?.enums?.eq ?? 'Es igual a', // Operador "igual a" para enumeraciones
						neq: objeto.grid.filterable?.operators?.enums?.neq ?? 'No es igual a', // Operador "no igual a" para enumeraciones
						isnull: objeto.grid.filterable?.operators?.enums?.isnull ?? 'Es null', // Operador "es null" para enumeraciones
						isnotnull: objeto.grid.filterable?.operators?.enums?.isnotnull ?? 'No es null' // Operador "no es null" para enumeraciones
					}
				}
			},
			groupable: (objeto.grid.groupable) ? { 
				enabled: objeto.grid.groupable?.enabled ?? true, // Habilitar agrupación
				showFooter: objeto.grid.groupable?.showFooter ?? false, // Mostrar pie de grupo
				sort: {
					compare: objeto.grid.groupable?.sort?.compare, // Comparador de ordenamiento
					dir: objeto.grid.groupable?.sort?.dir ?? 'asc' // Dirección de ordenamiento
				},
				messages: { 
					empty: objeto.grid.groupable?.messages?.empty ?? 'Arrastre el encabezado de una columna y suéltelo aquí para agruparlo por esa columna' // Mensaje para agrupación vacía
				} 
			} : false,
			height: objeto.grid.height, // Altura del grid
			loaderType: objeto.grid.loaderType ?? 'loadingPanel', // Tipo de cargador
			messages: {
				commands: {
					cancel: objeto.grid.messages?.commands?.cancel ?? 'Cancelar', // Comando para cancelar
					canceledit: objeto.grid.messages?.commands?.canceledit ?? 'Cancelar Edición', // Comando para cancelar edición
					create: objeto.grid.messages?.commands?.create ?? 'Crear', // Comando para crear
					destroy: objeto.grid.messages?.commands?.destroy ?? 'Destruir', // Comando para destruir
					edit: objeto.grid.messages?.commands?.edit ?? 'Editar', // Comando para editar
					excel: objeto.grid.messages?.commands?.excel ?? 'Excel', // Comando para exportar a Excel
					save: objeto.grid.messages?.commands?.save ?? 'Guardar', // Comando para guardar
					search: objeto.grid.messages?.commands?.search ?? 'Buscar', // Comando para buscar
					update: objeto.grid.messages?.commands?.update ?? 'Actualizar' // Comando para actualizar
				},
				noRecords: objeto.grid.messages?.noRecords ?? 'Sin Registros', // Mensaje cuando no hay registros
				expandCollapseColumnHeader: objeto.grid.messages?.expandCollapseColumnHeader ?? '', // Encabezado para expandir/colapsar columna
				filterCellTitle: objeto.grid.messages?.filterCellTitle ?? 'Celda de filtro', // Título de celda de filtro
				groupingHeaderLabel: objeto.grid.messages?.groupingHeaderLabel ?? 'Encabezado de agrupación de cuadrícula', // Etiqueta de encabezado de agrupación
				toolbarLabel: objeto.grid.messages?.toolbarLabel ?? 'barra de herramientas de cuadrícula' // Etiqueta de barra de herramientas
			},
			mobile: objeto.grid.mobile ?? false, // Configuración para dispositivos móviles
			navigatable: objeto.grid.navigatable ?? false, // Habilitar navegación
			noRecords: objeto.grid.noRecords ?? false, // Mostrar mensaje cuando no hay registros
			pageable: (objeto.grid.pageable) ? {
				alwaysVisible: objeto.grid.pageable?.alwaysVisible ?? true, // Siempre visible
				adaptiveMode: objeto.grid.pageable?.adaptiveMode ?? 'none', // Modo adaptable
				buttonCount: objeto.grid.pageable?.buttonCount ?? 10, // Número de botones
				info: objeto.grid.pageable?.info ?? true, // Mostrar información
				input: objeto.grid.pageable?.input ?? false, // Habilitar entrada de página
				messages: {
					display: objeto.grid.pageable?.messages?.display ?? '{0} - {1} de {2} items', // Mensaje de visualización
					empty: objeto.grid.pageable?.messages?.empty ?? 'No hay elementos para mostrar', // Mensaje cuando no hay elementos
					page: objeto.grid.pageable?.messages?.page ?? 'Página', // Mensaje de página
					of: objeto.grid.pageable?.messages?.of ?? 'de {0}', // Mensaje de "de"
					itemsPerPage: objeto.grid.pageable?.messages?.itemsPerPage ?? 'Items por página', // Mensaje de elementos por página
					first: objeto.grid.pageable?.messsages?.first ?? 'Ir a la primera página', // Mensaje para ir a la primera página
					last: objeto.grid.pageable?.messages?.last ?? 'Ir a la última página', // Mensaje para ir a la última página
					next: objeto.grid.pageable?.messages?.next ?? 'Ir a la página siguiente', // Mensaje para ir a la página siguiente
					previous: objeto.grid.pageable?.messages?.previous ?? 'Ir a la página anterior', // Mensaje para ir a la página anterior
					refresh: objeto.grid.pageable?.messages?.refresh ?? 'Refrescar', // Mensaje para refrescar
					morePages: objeto.grid.pageable?.messages?.morePages ?? 'Más Páginas' // Mensaje para más páginas
				},
				numeric: objeto.grid.pageable?.numeric ?? true, // Habilitar paginación numérica
				pageSize: objeto.grid.pageable?.pageSize, // Tamaño de página
				pageSizes: objeto.grid.pageable?.pageSizes ?? false, // Mostrar opciones de tamaño de página
				position: objeto.grid.pageable?.pageSize ?? 'bottom', // Posición de paginación
				previousNext: objeto.grid.pageable?.previousNext ?? true, // Mostrar botones anterior/siguiente
				refresh: objeto.grid.pageable?.refresh ?? false, // Habilitar botón de refrescar
				responsive: objeto.grid.pageable?.responsive ?? true // Habilitar diseño responsivo
			} : false,
			persistSelection: objeto.grid.persistSelection ?? false, // Mantener selección persistente
			reorderable: (objeto.grid.reorderable) ? {
				rows: (objeto.grid.reorderable?.rows) ? {
					clickMoveClick: objeto.grid.reorderable?.rows?.clickMoveClick ?? true // Habilitar reordenamiento de filas
				} : false
			} : false,
			resizable: (objeto.grid.resizable) ? {
				columns: objeto.grid.resizable?.columns ?? false, // Habilitar redimensionamiento de columnas
				rows: objeto.grid.resizable?.rows ?? false // Habilitar redimensionamiento de filas
			} : false,
			rowTemplate: objeto.grid.rowTemplate, // Plantilla para filas
			scrollable: (objeto.grid.scrollable) ? {
				virtual: objeto.grid.scrollable?.virtual ?? false, // Habilitar desplazamiento virtual
				endless: objeto.grid.sortable?.endless ?? false // Habilitar desplazamiento infinito
			} : false,
			search: objeto.grid.search, // Configuración de búsqueda
			selectable: (objeto.grid.selectable) ? {
				cellAggregates: objeto.grid.selectable?.cellAggregates, // Agregados de celda
				checkboxSelection: objeto.grid.selectable?.checkboxSelection ?? false, // Selección con casillas
				dragToSelect: objeto.grid.selectable?.dragToSelect ?? true, // Selección arrastrando
				mode: objeto.grid.selectable?.mode, // Modo de selección
				ignoreOverlapped: objeto.grid.selectable?.ignoreOverlapped // Ignorar elementos superpuestos
			} : false,
			size: objeto.grid.size ?? 'medium', // Tamaño del grid
			sortable: (objeto.grid.sortable) ? {
				allowUnsort: objeto.grid.sortable?.allowUnsort ?? true, // Permitir desordenar
				showIndexes: objeto.grid.sortable?.showIndexes ?? true, // Mostrar índices
				initialDirection: objeto.grid.sortable?.initialDirection ?? 'asc', // Dirección inicial de ordenamiento
				mode: objeto.grid.sortable?.mode ?? 'single' // Modo de ordenamiento
			} : false, // Configuración de ordenamiento
			statusBarTemplate: objeto.grid.statusBarTemplate, // Plantilla de barra de estado
			toolbar: objeto.grid.toolbar, // Barra de herramientas
			width: objeto.grid.width, // Ancho del grid
			beforeEdit: objeto.grid.beforeEdit, // Antes de editar
			cancel: objeto.grid.cancel, // Cancelar edición
			cellClose: objeto.grid.cellClose, // Cerrar celda
			change: objeto.grid.change, // Cambio de datos
			changing: objeto.grid.changing, // Cambiando datos
			columnHide: objeto.grid.columnHide, // Ocultar columna
			columnLock: objeto.grid.columnLock, // Bloquear columna
			columnMenuInit: objeto.grid.columnMenuInit, // Inicializar menú de columna
			columnMenuOpen: objeto.grid.columnMenuOpen, // Abrir menú de columna
			columnReorder: objeto.grid.columnReorder, // Reordenar columna
			columnResize: objeto.grid.columnResize, // Redimensionar columna
			columnShow: objeto.grid.columnShow, // Mostrar columna
			columnStick: objeto.grid.columnStick, // Fijar columna
			columnUnlock: objeto.grid.columnUnlock, // Desbloquear columna
			columnUnstick: objeto.grid.columnUnstick, // Desfijar columna
			dataBinding: objeto.grid.dataBinding, // Enlace de datos
			dataBound: objeto.grid.dataBound, // Datos enlazados
			detailCollapse: objeto.grid.detailCollapse, // Colapsar detalle
			detailExpand: objeto.grid.detailExpand, // Expandir detalle
			detailInit: objeto.grid.detailInit, // Inicializar detalle
			edit: objeto.grid.edit, // Editar datos
			excelExport: objeto.grid.excelExport, // Exportar a Excel
			filter: objeto.grid.filter, // Filtrar datos
			filterMenuInit: objeto.grid.filterMenuInit, // Inicializar menú de filtro
			filterMenuOpen: objeto.grid.filterMenuOpen, // Abrir menú de filtro
			group: objeto.grid.group, // Agrupar datos
			groupCollapse: objeto.grid.groupCollapse, // Colapsar grupo
			groupExpand: objeto.grid.groupExpand, // Expandir grupo
			navigate: objeto.grid.navigate, // Navegar en el grid
			page: objeto.grid.page, // Cambiar página
			paste: objeto.grid.paste, // Pegar datos
			pdfExport: objeto.grid.pdfExport, // Exportar a PDF
			remove: objeto.grid.remove, // Eliminar datos
			rowReorder: objeto.grid.rowReorder, // Reordenar filas
			rowResize: objeto.grid.rowResize, // Redimensionar filas
			save: objeto.grid.save, // Guardar datos
			saveChanges: objeto.grid.saveChanges, // Guardar cambios
			sort: objeto.grid.sort // Ordenar datos
			
		}).data("kendoGrid");
		
		objeto.input.find('table').css('min-width', '100%');
		objeto.input.find('.k-toolbar-item').css('width', '100%');
	}

	function KendoSpreadsheetNuevo(objeto){

		if (objeto.input.data("kendoSpreadsheet")) {
			console.log('Ya existe el kendoSpreadsheet '+ objeto.input.attr('id'));
			return false;
		}

		let spreadsheet = objeto.input.kendoSpreadsheet({
			activeSheet: objeto.spreadsheet.activeSheet,
			columnWidth: objeto.spreadsheet.columnWidth ?? 64,
			columns: objeto.spreadsheet.columns ?? 50,
			defaultCellStyle: objeto.spreadsheet.defaultCellStyle,
			headerHeight: objeto.spreadsheet.headerHeight ?? 30,
			headerWidth: objeto.spreadsheet.headerWidth ?? 32,
			excel: objeto.spreadsheet.excel ?? {
				fileName: objeto.spreadsheet.excel?.fileName ?? 'Spreadsheet.xlsx',
				forceProxy: objeto.spreadsheet.excel?.forceProxy ?? false,
				proxyURL: objeto.spreadsheet.excel?.proxyURL ?? null
			},
			images: objeto.spreadsheet.images ?? null,
			//pdf: objeto.spreadsheet.pdf,
			pdf: {
				fileName: "Reporte.pdf",
				//proxyURL: "/save", // si usas proxy
				allPages: true,
				paperSize: "A4",
				landscape: true,
				avoidLinks: true,
				forceProxy: false,
				margin: {
					top: "1cm",
					bottom: "1cm",
					left: "1cm",
					right: "1cm"
				}
			},
			rowHeight: objeto.spreadsheet.rowHeight ?? 30,
			rows: objeto.spreadsheet.rows ?? 200,
			sheets: objeto.spreadsheet.sheets,
			sheetsbar: objeto.spreadsheet.sheetsbar ?? true,
			toolbar: objeto.spreadsheet.toolbar ?? true,
			useCultureDecimals: objeto.spreadsheet.useCultureDecimals ?? false,
			insertSheet: objeto.spreadsheet.insertSheet,
			removeSheet: objeto.spreadsheet.removeSheet,
			renameSheet: objeto.spreadsheet.renameSheet,
			selectSheet: objeto.spreadsheet.selectSheet,
			unhideColumn: objeto.spreadsheet.unhideColumn,
			unhideRow: objeto.spreadsheet.unhideRow,
			hideColumn: objeto.spreadsheet.hideColumn,
			hideRow: objeto.spreadsheet.hideRow,
			deleteColumn: objeto.spreadsheet.deleteColumn,
			deleteRow: objeto.spreadsheet.deleteRow,
			insertColumn: objeto.spreadsheet.insertColumn,
			insertRow: objeto.spreadsheet.insertRow,
			select: objeto.spreadsheet.select,
			changeFormat: objeto.spreadsheet.changeFormat,
			changing: objeto.spreadsheet.changing,
			change: objeto.spreadsheet.change,
			render: objeto.spreadsheet.render,
			excelExport: objeto.spreadsheet.excelExport,
			excelImport: objeto.spreadsheet.excelImport,
			pdfExport: objeto.spreadsheet.pdfExport,
			copy: objeto.spreadsheet.copy,
			cut: objeto.spreadsheet.cut,
			paste: objeto.spreadsheet.paste,
			dataBinding: objeto.spreadsheet.dataBinding,
			dataBound: objeto.spreadsheet.dataBound
		});


		objeto.input.css('width', '100%');
		objeto.input.find('.k-spreadsheet-quick-access-toolbar').css('display', 'none');
		objeto.input.find('.k-tabstrip .k-tabstrip-items-wrapper .k-tabstrip-items.k-reset').css('display', 'none');

		//objeto.input.find('table').css('min-width', '100%');
		//objeto.input.find('.k-spreadsheet').css('width', '100%');

		return spreadsheet;

	} // Kendo Ui - Jquery


</script>