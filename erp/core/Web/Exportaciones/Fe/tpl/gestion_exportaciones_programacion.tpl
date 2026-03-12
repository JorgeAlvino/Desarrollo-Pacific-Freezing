<link rel="stylesheet" href="https://kendo.cdn.telerik.com/2025.2.718/styles/kendo.common.min.css" />
<link rel="stylesheet" href="https://kendo.cdn.telerik.com/2025.2.718/styles/kendo.default.min.css" />
<link rel="stylesheet" href="https://kendo.cdn.telerik.com/2025.2.718/styles/kendo.default.mobile.min.css" />

<div style="width: 100%; background: white; height: 100%" id="ContenedorPrincipalExportacionesProgramacion">

	<div class="ui stackable segment basic raised menu grid computer only" id="menuGeneralProgramacion"  style="margin: 0;">
		<div class="item header active"><i class="laptop icon"></i> Modulo Exportaciones | Programación</div>
		<!--<a class="item teal" data-tab="Inicio"><i class="home icon"></i> Inicio</a>-->
		<a class="item green" data-tab="Programacion"><i class="file excel icon"></i> Programación</a>
        <a class="item borderless center" data-tab=""></a>

		<a class="item right orange" data-tab="Registro" style="margin-left: unset !important;"><i class="save icon"></i> Registros </a>
	</div>
  
	<div class="ui bottom attached tab basic segment" data-tab="Programacion" style="width: 100%; height: calc(100% - 53.84px);">

		<div id="ListadoProgramacion" class=""></div>
		
	</div>

    <div class="ui bottom attached tab basic segment" data-tab="Registro" style="width: 100%; height: calc(100% - 53.84px);">

		<div class="ui stackable segment basic raised menu grid computer only" id="menuGeneralRegistro" style="margin: 0;">
			<div class="item header"><i class="save icon"></i> Gestor Registros</div>
			<div class="item" id="btn_submenu_registros"><i class="list icon"></i></div>

			<div class="ui popup transition" id="popupItemRegistro">

				<div class="ui vertical menu">
					<div class="item">
						<div class="header">Exportaciones</div>
						<div class="menu">
							<a class="item inverted blue" data-tab="Nave" style="margin-left: unset !important;"><i class="money check icon"></i> Nave</a>
							<a class="item blue" data-tab="ST" style="margin-left: unset !important;"><i class="building outline icon"></i> ST</a>
							<a class="item blue" data-tab="Agente" style="margin-left: unset !important;"><i class="dolly flatbed icon"></i> Agente</a>
							<a class="item blue" data-tab="CNTR" style="margin-left: unset !important;"><i class="ship icon"></i>CNTR</a>
							<a class="item blue" data-tab="Paquete" style="margin-left: unset !important;"><i class="id badge outline icon"></i> Paquete</a>
						</div>
					</div>
				</div>

			</div>
			
		</div>

		<div class="ui bottom attached tab basic segment" data-tab="Nave" style="width: 100%; height: calc(100% - 53.84px);">
			
			<div id="ListadoNave" class=""></div>
			
		</div>
		
		<div class="ui bottom attached tab basic segment" data-tab="ST" style="width: 100%; height: calc(100% - 53.84px);">
			
			<div id="ListadoST" class=""></div>
			
		</div>
		
		<div class="ui bottom attached tab basic segment" data-tab="Agente" style="width: 100%; height: calc(100% - 53.84px);">
			
			<div id="ListadoAgente" class=""></div>
			
		</div>

		<div class="ui bottom attached tab basic segment" data-tab="CNTR" style="width: 100%; height: calc(100% - 53.84px);">
			
			<div id="ListadoCNTR" class=""></div>
			
		</div>

		<div class="ui bottom attached tab basic segment" data-tab="Paquete" style="width: 100%; height: calc(100% - 53.84px);">
			
			<div id="ListadoPaquete" class=""></div>
			
		</div>
		
	</div>

</div>


<script defer type="text/javascript" charset="utf-8">

    var startPage = function() { 

        $("#menuGeneralProgramacion .item").tab({
			ignoreFirstLoad: true,
			onFirstLoad: function(tabPath, parameterArray, historyEvent){

				switch(tabPath){
					case 'Programacion':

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
											options.table = 'Programacion';
											options.joins = JSON.stringify({ programacion_version: true});
											
											return options;
										}
									},
									serverFiltering: true,
									filter: [ 
										{
											logic: 'and',
											filters: [
												{ field: "ven_prog__edo_id", operator: "neq", value: {{ constant("ESTADO_REGISTRADO") }} },
												{ field: "ven_prog__edo_id", operator: "neq", value: {{ constant("ESTADO_ELIMINADO") }} },

											]

										}
									],
									schema: {
										model: {
											id: 'ven_prog_id',
											fields: {
												estado: { type: 'enums', editable: false },
												ven_prog__edo_id: { type: 'enums', editable: false },
												ven_prog_semana: { type: 'string', editable: false },
												ven_prog_semana_inicio: { type:  'date', editable: false },
												ven_prog_semana_final: { type: 'date', editable: false }
											}
										}
									}
								},
								toolbar: [
									{
										template: '<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabPath +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>'+
												  '<a class="ui looping pulsating transition blue icon label" onclick="modalAccionesProgramacion();"><i class="eye icon"></i> Movimientos</a>'
									}
								],
								columns: [
									{
										title: "",
										headerTemplate: '<div class="ui fluid grey top attached label" style="height: 100%;"></div>',
										headerAttributes: { style: "text-align: center;"},
										sticky: true, stickable: true,
										columns: [
											{
												field: "", title: "", width: 100, attributes:{ style: "text-align: center;"}, headerAttributes: { style: "text-align: center;" },
												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;"><i class="cogs icon"></i></div>',
												hidden: false, sortable: false, filterable: false, 
												command: [{
													name: 'details',
													template: '<a class="ui icon large label k-grid-details"><i class="cog icon"></i></a>',
													click: function(e) {
														e.preventDefault();

														let target = $(e.currentTarget);
														
														target.removeClass('k-grid-details');
														target.find('i').addClass('loading');

														const row = target.closest("tr");
														const dataItem = this.dataItem(row);

														let acciones = new kendo.data.DataSource({
															transport: {
																read: {
																	url: '/ventas/wsg/procesos-venta/listado-datos', // URL para obtener los datos
																	dataType: "jsonp", // Tipo de datos esperado
																	type: 'post' // Método HTTP para la solicitud
																},
																parameterMap: function(options){
																	let params = JSON.stringify($.makeArray(options));
																			
																	options = {};
																	options.params = params;
																	options.table = 'FlujoAccion';
																	options.joins = JSON.stringify({ accion: true,  estado_siguiente: true });
																	
																	return options;
																}
															},
															serverFiltering: true,
															filter: [
																{ field: "estado_actual", operator: "eq", value: dataItem.ven_prog__edo_id},
																{ field: "modulo", operator: "eq", value: {{ constant("MOD_SUB_EXPORTACIONES_PROGRAMACION") }} }
															],
															schema: {
																data: 'data', // Datos del ListView
																total: 'count', // Total de registros
															}
														});

														acciones.fetch( async function(){

															let items = this.data();

															let actions = [
																{ template: '<span class="k-fab-item-text">Bitacora</span> <a class="ui grey icon label"><i class="list icon"></i></a>', click: function(){ modalBitacora(dataItem.ven_prog_id) } }
															];

															await new Promise( resolve => {

																if(items.length === 0){

																	resolve();

																}

																$.each(items, function(index, element){

																	switch(element.flu_acc__acc_id){
																		case '1':
																		case '2':
																			//actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){ modalProgramacion(dataItem.ven_prog_id) } });
																			actions.push({ template: '<span class="k-fab-item-text">Ver</span> <a class="ui violet icon label"><i class="eye icon"></i></a>', click: function(){ modalProgramacion(dataItem.ven_prog_id) } });
																			break;
																		default:
																			actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																				
																				modalActualizarEstado({
																					data: { id: dataItem.ven_prog_id, table: 'Programacion', estado: element.flu_acc_sig__edo_id},
																					estado: { nombre: element.sig_edo_nombre, color: element.sig_edo_color},
																					kendogrid: $("#ListadoProgramacion").data('kendoGrid')
																					}) 
																				} 
																			});
																			break;

																	}

																});			

																resolve();

															});

															target.find('i').removeClass('loading');

															kendoFloatingActionButton({
																input: target.addClass('green'),
																floatingActionButton: {
																	alignOffset: {
																		y: 'calc(50% - 16px)'
																	},
																	size: 'small',
																	positionMode: 'absolute',
																	align: 'top center',
																	items: actions
																}
															});

														});

													}
												}]
											}
										]
									},
									{
										title: "Listado Programación",
										headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Programación</div>',
										headerAttributes: { style: "background: white; text-align: center; color: blue;"},
										columns: [
											{
												field: "estado", title: 'Estado', width: 150, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
												template: '<div class="ui #= edo_color # label">#= edo_nombre #</div>',
												hidden: false, sortable: false, filterable: { ui: listadoEstados }
											},
											{
												field: "", title: 'Revisión', width: 150, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Revisión</div>',
												template: '<div class="ui label small # if(ven_prog_v_orden == 0) { # orange "> Original # } else {  # green"> Revisión #= ven_prog_v_orden # # } # </div>',
												hidden: false, sortable: false, filterable: true
											},
											{
												field: "ven_prog_semana", title: 'Semana', width: 150, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Semana</div>',
												hidden: false, sortable: false, filterable: false, columnMenu: false
											},
											{
												field: "ven_prog_semana_inicio", title: 'Destino', width: 300, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Fecha Semana Inicio</div>',
												hidden: false, sortable: false, filterable: true, format: "{0:dd 'de' MMMM 'del' yyyy}"
											},
											{
												field: "ven_prog_semana_final", title: 'Destino', width: 300, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Fecha Semana Final</div>',
												hidden: false, sortable: false, filterable: true, format: "{0:dd 'de' MMMM 'del' yyyy}"
											}
											
										]
										
									}
								],
								detailInit: function(e){
								
									detailInitTableKendo(e, 
									{
										url: '/ventas/wsg/procesos-venta/listado-datos',
										parameterMap: function(options){
										
											let params = JSON.stringify($.makeArray(options));
											
											options = {};
											options.params = params;
											options.table = 'ProgramacionOrdenProduccion';
											options.joins =  JSON.stringify({ archivo: true, orden_produccion: true, archivo: true, archivo_empresa_comprador: true, localidad_llenado: true, exportaciones_main: true});
											//options.joins =  JSON.stringify({ archivo: true, orden_produccion: true, archivo: true, localidad_llenado: true, exportaciones_main: true});
											
											return options;
										},
										serverFiltering: true,
										filter: [
											{ field: "ven_prog_ord_prod__ven_prog_id", operator: "eq", value: e.data.ven_prog_id},
											{ field: "ven_prog_ord_prod__edo_id", operator: "neq", value: {{ constant("ESTADO_ELIMINADO") }} },
										],
										fields: {
											id: 'ven_prog_ord_prod_id',
											fields: {
												programacion: { type: 'number', editable: false },
												ven_arc_tipo: { type: 'enums', editable: false },
												ven_arc_numero: { type: 'string', editable: false },
												loc_nombre: { type: 'enums', editable: false }
											}
										},
										columns: [
											{
												title: "",
												headerTemplate: '<div class="ui fluid grey top attached label" style="height: 100%;"></div>',
												headerAttributes: { style: "text-align: center;"},
												sticky: true, stickable: true,
												columns: [
													{
														field: "", title: "", width: 50, attributes:{ style: "text-align: center; position: relative; padding: unset;"}, headerAttributes: { style: "text-align: center;" },
														headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;"><i class="cogs icon"></i></div>',
														hidden: false, sortable: false, filterable: false, columnMenu: false,
														command: [{
															name: 'details',
															template: '<a class="ui icon large label k-grid-details"><i class="cog icon"></i></a>',
															click: function(e) {
																e.preventDefault();

																let target = $(e.currentTarget);
																
																target.removeClass('k-grid-details');
																target.find('i').addClass('loading');

																const row = target.closest("tr");
																const dataItem = this.dataItem(row);

																let acciones = new kendo.data.DataSource({
																	transport: {
																		read: {
																			url: '/ventas/wsg/procesos-venta/listado-datos', // URL para obtener los datos
																			dataType: "jsonp", // Tipo de datos esperado
																			type: 'post' // Método HTTP para la solicitud
																		},
																		parameterMap: function(options){
																			let params = JSON.stringify($.makeArray(options));
																					
																			options = {};
																			options.params = params;
																			options.table = 'FlujoAccion';
																			options.joins = JSON.stringify({ accion: true,  estado_siguiente: true });
																			
																			return options;
																		}
																	},
																	serverFiltering: true,
																	filter: [
																		{ field: "estado_actual", operator: "eq", value: dataItem.ven_prog_ord_prod__edo_id},
																		{ field: "modulo", operator: "eq", value: {{ constant("MOD_SUB_EXPORTACIONES_PROGRAMACION") }} }
																	],
																	schema: {
																		data: 'data', // Datos del ListView
																		total: 'count', // Total de registros
																	}
																});

																acciones.fetch( async function(){

																	let items = this.data();

																	let actions = [
																		{ template: '<span class="k-fab-item-text">Instrucción de Embarque</span> <a class="ui olive icon label"><i class="file excel icon"></i></a>', click: function(){ modalRegistroInstruccionEmbarque(dataItem.ven_prog_ord_prod_id); } },
																		{ template: '<span class="k-fab-item-text">Main</span> <a class="ui violet icon label"><i class="file excel icon"></i></a>', click: function(){ modalRegistroProgramacionOrdenProduccionMain(dataItem.exp_prog_ord_prod_m_id); } }
																	];

																	await new Promise( resolve => {

																		if(items.length === 0){

																			resolve();

																		}

																		$.each(items, function(index, element){

																			switch(element.flu_acc__acc_id){
																				case '1':
																				case '2':
																					actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){ modalRegistroProgramacionOrdenProduccion(dataItem.ven_prog_ord_prod_id); } });
																					break;
																				default:
																					actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																						
																						modalActualizarEstado({
																							data: { id: dataItem.ven_prog_ord_prod_id, table: 'ProgramacionOrdenProduccion', estado: element.flu_acc_sig__edo_id},
																							estado: { nombre: element.sig_edo_nombre, color: element.sig_edo_color},
																							kendogrid: $("#gridProgramacionOrdenProduccion").data('kendoGrid')
																							}) 
																						} 
																					});
																					break;

																			}

																		});			

																		resolve();

																	});

																	target.find('i').removeClass('loading');

																	kendoFloatingActionButton({
																		input: target.addClass('green'),
																		floatingActionButton: {
																			alignOffset: {
																				y: 'calc(50% - 16px)'
																			},
																			size: 'small',
																			positionMode: 'absolute',
																			align: 'top center',
																			items: actions
																		}
																	});

																});

															}
														}]
													}
												]
											},
											{
												title: "",
												headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Orden Producción Agregados</div>',
												headerAttributes: { style: "background: white; text-align: center; color: blue;"},
												columns: [
													{
														field: "ven_arc_tipo", title: 'Tipo', width: 200, attributes:{ style: "text-align: center;" },
														headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Tipo</div>',
														hidden: true, sortable: false, filterable: {
															ui: function(element){
																element.kendoDropDownList({
																	dataSource: [{ value: "Contrato", text: "Contrato" }, { value: "Proforma", text: "Proforma" }, { value: "Harina", text: "Contrato de Harina" }],
																	optionLabel: "-- Seleccione --",
																	optionLabelTemplate: "-- Seleccione --",
																	dataTextField: "text",
																	dataValueField: "value"
																});
															}
														}
													},
													{
														field: "ven_arc_numero", title: 'Número', width: 200, attributes:{ style: "text-align: center;" },
														headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Número</div>',
														template: function(dataItem){

															let numero = dataItem.ven_arc_numero + '-' + dataItem.ven_arc_contenedor;

															return numero;

														},
														hidden: false, sortable: false, filterable: true, columnMenu: true
													},
													{
														field: "ven_prog_ord_prod_contenedor", title: 'Contenedor Programado', width: 200, attributes:{ style: "text-align: center;" },
														headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Contenedor Programado</div>',
														hidden: false, sortable: false, filterable: false, columnMenu: false
													},
													{
														field: "ven_ord_prod_cliente", title: 'Cliente', width: 300, attributes:{ style: "text-align: center; white-space:nowrap; overflow: hidden; text-overflow: ellipsis;" },
														headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Cliente</div>',
														template: function(dataItem){

															let cliente = dataItem.ven_ord_prod_cliente || dataItem.ven_arc_comprador_nombre || dataItem.ven_emp_nombre_c || '---------';

															return cliente;

														},
														hidden: false, sortable: false, filterable: true
													},
													{
														field: "loc_nombre", title: 'Localidad Llenado', width: 200, attributes:{ style: "text-align: center;" },
														headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Localidad Llenado</div>',
														hidden: false, sortable: false, filterable: {
															ui: function(element){
																element.kendoDropDownList({
																	dataSource: {
																		transport: {
																			read: {
																				dataType: "jsonp",
																				url: "/ventas/wsg/procesos-venta/listado-datos"
																			},
																			parameterMap: function(options){
																				let params = JSON.stringify($.makeArray(options));
																				
																				options = {};
																				options.params = params;
																				options.table = 'Localidad';
																				
																				return options;
																			}
																		},
																		schema: {
																			data: 'data',
																			total: 'count',
																			model: {
																				id: 'loc_id',
																				fields: {
																					loc_nombre: { type: 'string', editable: false }
																				}
																			}
																		}
																	},
																	optionLabel: "-- Seleccione --",
																	optionLabelTemplate: "-- Seleccione --",
																	dataTextField: "loc_nombre",
																	dataValueField: "loc_id"
																});
															}
														}
													}
												]
											}
										],
										dataBound: function (e) {
											UpdateMDL();

											$('.label.icon').popup();
											
										}
									});

								},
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
                    case 'Registro':

                        $('#btn_submenu_registros').popup({
							context: '#popupItemRegistro',
							position: 'bottom left',
							on  : 'click'
						});

                        $('#menuGeneralRegistro .item').tab({
							autoTabActivation: 'Nave',
							onBeforeChange: function(tabRegistro){
								
								$("#menuGeneralRegistro .item").removeClass('active');

							},
							onLoad: function(tabRegistro){

								$("#menuGeneralRegistro .item.header").html($('#menuGeneralRegistro .item.active').html());

							},
							onFirstLoad: function(tabRegistro, parameterArray2, historyEvent2){
								
								switch(tabRegistro){
									case 'Nave':

										kendoGridNuevo({
											input: $("#Listado" + tabRegistro),
											grid: {
												height: "calc(100%)",
												dataSource: {
													transport: {
														read: {
															url: '/exportaciones/wsg/procesos-exportaciones/listado-datos',
														},
														parameterMap: function(options){
															let params = JSON.stringify($.makeArray(options));
															
															options = {};
															options.params = params;
															options.table = 'ExportacionesNave';
															
															return options;
														}
													},
													serverFiltering: true,
													filter: { field: "exp_nav__edo_id", operator: "neq", value: {{ constant("ESTADO_ELIMINADO") }} },
													schema: {
														model: {
															id: 'exp_nav_id',
															fields: {
																exp_nav_empresa: { type: "string", editable: false },
																exp_nav_barco: { type: "string", editable: false },
																exp_nav_numero: { type: "string", editable: false },
															}
														}
													}
												},
												toolbar: [
													{
														template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroNave();"><i class="plus icon"></i> Nuevo Registro </a>'+
																  '<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabRegistro +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>',
													}
												],
												columns: [
													{
														title: "",
														headerTemplate: '<div class="ui fluid grey top attached label" style="height: 100%;"></div>',
														headerAttributes: { style: "text-align: center;"},
														sticky: true, stickable: true,
														columns: [
															{
																field: "", title: "", width: 100, attributes:{ style: "text-align: center;"}, headerAttributes: { style: "text-align: center;" },
																headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;"><i class="cogs icon"></i></div>',
																hidden: false, sortable: false, filterable: false, 
																command: [{
																	name: 'details',
																	template: '<a class="ui icon large label k-grid-details"><i class="cog icon"></i></a>',
																	click: function(e) {
																		e.preventDefault();

																		let target = $(e.currentTarget);
																		
																		target.removeClass('k-grid-details');
																		target.find('i').addClass('loading');

																		const row = target.closest("tr");
																		const dataItem = this.dataItem(row);

																		let acciones = new kendo.data.DataSource({
																			transport: {
																				read: {
																					url: '/ventas/wsg/procesos-venta/listado-datos', // URL para obtener los datos
																					dataType: "jsonp", // Tipo de datos esperado
																					type: 'post' // Método HTTP para la solicitud
																				},
																				parameterMap: function(options){
																					let params = JSON.stringify($.makeArray(options));
																							
																					options = {};
																					options.params = params;
																					options.table = 'FlujoAccion';
																					options.joins = JSON.stringify({ accion: true,  estado_siguiente: true });
																					
																					return options;
																				}
																			},
																			serverFiltering: true,
																			filter:[
																				{ field: "estado_actual", operator: "eq", value: dataItem.exp_nav__edo_id},
																				{ field: "modulo", operator: "eq", value: {{ constant("MOD_SUB_EXPORTACIONES_PROGRAMACION") }} },
																				{
																					logic: 'or',
																					filters: [
																						{ field: "accion", operator: "contains", value: 2},
																						{ field: "accion", operator: "contains", value: 3},

																					]

																				}	
																			],
																			schema: {
																				data: 'data', 
																				total: 'count', // Total de registros
																			}
																		});

																		acciones.fetch( async function(){

																			let items = this.data();

																			let actions = [];

																			await new Promise( resolve => {

																				if(items.length === 0){

																					resolve();

																				}

																				$.each(items, function(index, element){

																					switch(element.flu_acc__acc_id){
																						case '1':
																						case '2':
																							actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){ modalRegistroNave(dataItem.exp_nav_id) } });
																							break;
																						default:
																							actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																								
																								modalActualizarEstado({
																									data: { id: dataItem.exp_nav_id, table: 'ExportacionesNave', estado: element.flu_acc_sig__edo_id},
																									estado: { nombre: element.sig_edo_nombre, color: element.sig_edo_color},
																									kendogrid: $("#ListadoNave").data('kendoGrid')
																									}) 
																								} 
																							});
																							break;

																					}

																				});			

																				resolve();

																			});

																			target.find('i').removeClass('loading');

																			kendoFloatingActionButton({
																				input: target.addClass('green'),
																				floatingActionButton: {
																					alignOffset: {
																						y: 'calc(50% - 16px)'
																					},
																					size: 'small',
																					positionMode: 'absolute',
																					align: 'top center',
																					items: actions
																				}
																			});

																		});

																	}
																}]
															}
														]
													},
													{
														title: "",
														headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Nave</div>',
														headerAttributes: { style: "background: white; text-align: center; color: blue;"},
														columns: [
															{
																field: "exp_nav_empresa", title: 'Naviera - Empresa', width: 300, attributes:{ style: "text-align: center;" },
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Naviera - Empresa</div>',
																hidden: false, sortable: false, filterable: true
															},
															{
																field: "exp_nav_barco", title: 'Nave - Barco', width: 300, attributes:{ style: "text-align: center;" },
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Nave - Barco</div>',
																hidden: false, sortable: false, filterable: true
															}
														]
														
													}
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
									case 'ST':

										kendoGridNuevo({
											input: $("#Listado" + tabRegistro),
											grid: {
												height: "calc(100%)",
												dataSource: {
													transport: {
														read: {
															url: '/exportaciones/wsg/procesos-exportaciones/listado-datos',
														},
														parameterMap: function(options){
															let params = JSON.stringify($.makeArray(options));
															
															options = {};
															options.params = params;
															options.table = 'ExportacionesST';
															
															return options;
														}
													},
													serverFiltering: true,
													filter: { field: "exp_st__edo_id", operator: "neq", value: {{ constant("ESTADO_ELIMINADO") }} },
													schema: {
														model: {
															id: 'exp_st_id',
															fields: {
																exp_st_descripcion: { type: "string", editable: false }
															}
														}
													}
												},
												toolbar: [
													{
														template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroST();"><i class="plus icon"></i> Nuevo Registro </a>'+
																  '<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabRegistro +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>',
													}
												],
												columns: [
													{
														title: "",
														headerTemplate: '<div class="ui fluid grey top attached label" style="height: 100%;"></div>',
														headerAttributes: { style: "text-align: center;"},
														sticky: true, stickable: true,
														columns: [
															{
																field: "", title: "", width: 100, attributes:{ style: "text-align: center;"}, headerAttributes: { style: "text-align: center;" },
																headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;"><i class="cogs icon"></i></div>',
																hidden: false, sortable: false, filterable: false, 
																command: [{
																	name: 'details',
																	template: '<a class="ui icon large label k-grid-details"><i class="cog icon"></i></a>',
																	click: function(e) {
																		e.preventDefault();

																		let target = $(e.currentTarget);
																		
																		target.removeClass('k-grid-details');
																		target.find('i').addClass('loading');

																		const row = target.closest("tr");
																		const dataItem = this.dataItem(row);

																		let acciones = new kendo.data.DataSource({
																			transport: {
																				read: {
																					url: '/ventas/wsg/procesos-venta/listado-datos', // URL para obtener los datos
																					dataType: "jsonp", // Tipo de datos esperado
																					type: 'post' // Método HTTP para la solicitud
																				},
																				parameterMap: function(options){
																					let params = JSON.stringify($.makeArray(options));
																							
																					options = {};
																					options.params = params;
																					options.table = 'FlujoAccion';
																					options.joins = JSON.stringify({ accion: true,  estado_siguiente: true });
																					
																					return options;
																				}
																			},
																			serverFiltering: true,
																			filter: [
																				{ field: "estado_actual", operator: "eq", value: dataItem.exp_st__edo_id},
																				{ field: "modulo", operator: "eq", value: {{ constant("MOD_SUB_EXPORTACIONES_PROGRAMACION") }} },
																				{
																					logic: 'or',
																					filters: [
																						{ field: "accion", operator: "contains", value: 2},
																						{ field: "accion", operator: "contains", value: 3},

																					]

																				}	
																			],
																			schema: {
																				data: 'data', // Datos del ListView
																				total: 'count', // Total de registros
																			}
																		});

																		acciones.fetch( async function(){

																			let items = this.data();

																			let actions = [];

																			await new Promise( resolve => {

																				if(items.length === 0){

																					resolve();

																				}

																				$.each(items, function(index, element){

																					switch(element.flu_acc__acc_id){
																						case '1':
																						case '2':
																							actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){ modalRegistroST(dataItem.exp_st_id) } });
																							break;
																						default:
																							actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																								
																								modalActualizarEstado({
																									data: { id: dataItem.exp_st_id, table: 'ExportacionesST', estado: element.flu_acc_sig__edo_id},
																									estado: { nombre: element.sig_edo_nombre, color: element.sig_edo_color},
																									kendogrid: $("#ListadoST").data('kendoGrid')
																									}) 
																								} 
																							});
																							break;

																					}

																				});			

																				resolve();

																			});

																			target.find('i').removeClass('loading');

																			kendoFloatingActionButton({
																				input: target.addClass('green'),
																				floatingActionButton: {
																					alignOffset: {
																						y: 'calc(50% - 16px)'
																					},
																					size: 'small',
																					positionMode: 'absolute',
																					align: 'top center',
																					items: actions
																				}
																			});

																		});

																	}
																}]
															}
														]
													},
													{
														title: "",
														headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado ST</div>',
														headerAttributes: { style: "background: white; text-align: center; color: blue;"},
														columns: [
															{
																field: "exp_st_descripcion", title: 'Descripción', width: 500, attributes:{ style: " text-align: center;" },
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Descripción</div>',
																hidden: false, sortable: false, filterable: true
															}
														]
														
													}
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
									case 'Agente':

										kendoGridNuevo({
											input: $("#Listado" + tabRegistro),
											grid: {
												height: "calc(100%)",
												dataSource: {
													transport: {
														read: {
															url: '/exportaciones/wsg/procesos-exportaciones/listado-datos',
														},
														parameterMap: function(options){
															let params = JSON.stringify($.makeArray(options));
															
															options = {};
															options.params = params;
															options.table = 'ExportacionesAgente';
															
															return options;
														}
													},
													serverFiltering: true,
													filter: { field: "exp_agn__edo_id", operator: "neq", value: {{ constant("ESTADO_ELIMINADO") }} },
													schema: {
														model: {
															id: 'exp_agn_id',
															fields: {
																exp_agn_nombre: { type: "string", editable: false },
																exp_agn_descripcion: { type: "string", editable: false }
															}
														}
													}
												},
												toolbar: [
													{
														template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroAgente();"><i class="plus icon"></i> Nuevo Registro </a>'+
																  '<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabRegistro +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>',
													}
												],
												columns: [
													{
														title: "",
														headerTemplate: '<div class="ui fluid grey top attached label" style="height: 100%;"></div>',
														headerAttributes: { style: "text-align: center;"},
														sticky: true, stickable: true,
														columns: [
															{
																field: "", title: "", width: 100, attributes:{ style: "text-align: center;"}, headerAttributes: { style: "text-align: center;" },
																headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;"><i class="cogs icon"></i></div>',
																hidden: false, sortable: false, filterable: false, 
																command: [{
																	name: 'details',
																	template: '<a class="ui icon large label k-grid-details"><i class="cog icon"></i></a>',
																	click: function(e) {
																		e.preventDefault();

																		let target = $(e.currentTarget);
																		
																		target.removeClass('k-grid-details');
																		target.find('i').addClass('loading');

																		const row = target.closest("tr");
																		const dataItem = this.dataItem(row);

																		let acciones = new kendo.data.DataSource({
																			transport: {
																				read: {
																					url: '/ventas/wsg/procesos-venta/listado-datos', // URL para obtener los datos
																					dataType: "jsonp", // Tipo de datos esperado
																					type: 'post' // Método HTTP para la solicitud
																				},
																				parameterMap: function(options){
																					let params = JSON.stringify($.makeArray(options));
																							
																					options = {};
																					options.params = params;
																					options.table = 'FlujoAccion';
																					options.joins = JSON.stringify({ accion: true,  estado_siguiente: true });
																					
																					return options;
																				}
																			},
																			serverFiltering: true,
																			filter: [
																				{ field: "estado_actual", operator: "eq", value: dataItem.exp_agn__edo_id},
																				{ field: "modulo", operator: "eq", value: {{ constant("MOD_SUB_EXPORTACIONES_PROGRAMACION") }} },
																				{
																					logic: 'or',
																					filters: [
																						{ field: "accion", operator: "contains", value: 2},
																						{ field: "accion", operator: "contains", value: 3},

																					]

																				}	
																			],
																			schema: {
																				data: 'data', // Datos del ListView
																				total: 'count', // Total de registros
																			}
																		});

																		acciones.fetch( async function(){

																			let items = this.data();

																			let actions = [];

																			await new Promise( resolve => {

																				if(items.length === 0){

																					resolve();

																				}

																				$.each(items, function(index, element){

																					switch(element.flu_acc__acc_id){
																						case '1':
																						case '2':
																							actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){ modalRegistroAgente(dataItem.exp_agn_id) } });
																							break;
																						default:
																							actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																								
																								modalActualizarEstado({
																									data: { id: dataItem.exp_agn_id, table: 'ExportacionesAgente', estado: element.flu_acc_sig__edo_id},
																									estado: { nombre: element.sig_edo_nombre, color: element.sig_edo_color},
																									kendogrid: $("#ListadoAgente").data('kendoGrid')
																									}) 
																								} 
																							});
																							break;

																					}

																				});			

																				resolve();

																			});

																			target.find('i').removeClass('loading');

																			kendoFloatingActionButton({
																				input: target.addClass('green'),
																				floatingActionButton: {
																					alignOffset: {
																						y: 'calc(50% - 16px)'
																					},
																					size: 'small',
																					positionMode: 'absolute',
																					align: 'top center',
																					items: actions
																				}
																			});

																		});

																	}
																}]
															}
														]
													},
													{
														title: "",
														headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Agente</div>',
														headerAttributes: { style: "background: white; text-align: center; color: blue;"},
														columns: [
															{
																field: "exp_agn_nombre", title: 'Nombre', width: 500, attributes:{ style: "white-space:nowrap; overflow: hidden; text-overflow: ellipsis;"},
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Nombre</div>',
																hidden: false, sortable: false, filterable: true
															},
															{
																field: "exp_agn_descripcion", title: 'Descripción', width: 500, attributes:{ style: "white-space:nowrap; overflow: hidden; text-overflow: ellipsis;"},
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Descripción</div>',
																hidden: false, sortable: false, filterable: true
															}
														]
														
													}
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
									case 'CNTR':

										kendoGridNuevo({
											input: $("#Listado" + tabRegistro),
											grid: {
												height: "calc(100%)",
												dataSource: {
													transport: {
														read: {
															url: '/exportaciones/wsg/procesos-exportaciones/listado-datos',
														},
														parameterMap: function(options){
															let params = JSON.stringify($.makeArray(options));
															
															options = {};
															options.params = params;
															options.table = 'ExportacionesCNTR';
															
															return options;
														}
													},
													serverFiltering: true,
													filter: { field: "exp_cntr__edo_id", operator: "neq", value: 7},
													schema: {
														model: {
															id: 'exp_cntr_id',
															fields: {
																exp_cntr_descripcion: { type: "string", editable: false }
															}
														}
													}
												},
												toolbar: [
													{
														template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroCNTR();"><i class="plus icon"></i> Nuevo Registro </a>'+
																  '<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabRegistro +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>',
													}
												],
												columns: [
													{
														title: "",
														headerTemplate: '<div class="ui fluid grey top attached label" style="height: 100%;"></div>',
														headerAttributes: { style: "text-align: center;"},
														sticky: true, stickable: true,
														columns: [
															{
																field: "", title: "", width: 100, attributes:{ style: "text-align: center;"}, headerAttributes: { style: "text-align: center;" },
																headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;"><i class="cogs icon"></i></div>',
																hidden: false, sortable: false, filterable: false, 
																command: [{
																	name: 'details',
																	template: '<a class="ui icon large label k-grid-details"><i class="cog icon"></i></a>',
																	click: function(e) {
																		e.preventDefault();

																		let target = $(e.currentTarget);
																		
																		target.removeClass('k-grid-details');
																		target.find('i').addClass('loading');

																		const row = target.closest("tr");
																		const dataItem = this.dataItem(row);

																		let acciones = new kendo.data.DataSource({
																			transport: {
																				read: {
																					url: '/ventas/wsg/procesos-venta/listado-datos', // URL para obtener los datos
																					dataType: "jsonp", // Tipo de datos esperado
																					type: 'post' // Método HTTP para la solicitud
																				},
																				parameterMap: function(options){
																					let params = JSON.stringify($.makeArray(options));
																							
																					options = {};
																					options.params = params;
																					options.table = 'FlujoAccion';
																					options.joins = JSON.stringify({ accion: true,  estado_siguiente: true });
																					
																					return options;
																				}
																			},
																			serverFiltering: true,
																			filter: [
																				{ field: "estado_actual", operator: "eq", value: dataItem.exp_cntr__edo_id},
																				{ field: "modulo", operator: "eq", value: {{ constant("MOD_SUB_EXPORTACIONES_PROGRAMACION") }} },
																				{
																					logic: 'or',
																					filters: [
																						{ field: "accion", operator: "contains", value: 2},
																						{ field: "accion", operator: "contains", value: 3},

																					]

																				}	
																			],
																			schema: {
																				data: 'data', // Datos del ListView
																				total: 'count', // Total de registros
																			}
																		});

																		acciones.fetch( async function(){

																			let items = this.data();

																			let actions = [];

																			await new Promise( resolve => {

																				if(items.length === 0){

																					resolve();

																				}

																				$.each(items, function(index, element){

																					switch(element.flu_acc__acc_id){
																						case '1':
																						case '2':
																							actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){ modalRegistroCNTR(dataItem.exp_cntr_id) } });
																							break;
																						default:
																							actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																								
																								modalActualizarEstado({
																									data: { id: dataItem.exp_cntr_id, table: 'ExportacionesCNTR', estado: element.flu_acc_sig__edo_id},
																									estado: { nombre: element.sig_edo_nombre, color: element.sig_edo_color},
																									kendogrid: $("#ListadoCNTR").data('kendoGrid')
																									}) 
																								} 
																							});
																							break;

																					}

																				});			

																				resolve();

																			});

																			target.find('i').removeClass('loading');

																			kendoFloatingActionButton({
																				input: target.addClass('green'),
																				floatingActionButton: {
																					alignOffset: {
																						y: 'calc(50% - 16px)'
																					},
																					size: 'small',
																					positionMode: 'absolute',
																					align: 'top center',
																					items: actions
																				}
																			});

																		});

																	}
																}]
															}
														]
													},
													{
														title: "",
														headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado CNTR</div>',
														headerAttributes: { style: "background: white; text-align: center; color: blue;"},
														columns: [
															{
																field: "exp_cntr_descripcion", title: 'Descripción', width: 500, attributes:{ style: "text-align: center; white-space:nowrap; overflow: hidden; text-overflow: ellipsis;" },
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Descripción</div>',
																hidden: false, sortable: false, filterable: true
															}
														]
														
													}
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
									case 'Paquete':

										kendoGridNuevo({
											input: $("#Listado" + tabRegistro),
											grid: {
												height: "calc(100%)",
												dataSource: {
													transport: {
														read: {
															url: '/exportaciones/wsg/procesos-exportaciones/listado-datos',
														},
														parameterMap: function(options){
															let params = JSON.stringify($.makeArray(options));
															
															options = {};
															options.params = params;
															options.table = 'ExportacionesPaquete';
															
															return options;
														}
													},
													serverFiltering: true,
													filter: { field: "exp_pqt__edo_id", operator: "neq", value: {{ constant("ESTADO_ELIMINADO") }} },
													schema: {
														model: {
															id: 'exp_pqt_id',
															fields: {
																exp_pqt_descripcion: { type: "string", editable: false }
															}
														}
													}
												},
												toolbar: [
													{
														template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroPaquete();"><i class="plus icon"></i> Nuevo Registro </a>'+
																  '<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabRegistro +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>',
													}
												],
												columns: [
													{
														title: "",
														headerTemplate: '<div class="ui fluid grey top attached label" style="height: 100%;"></div>',
														headerAttributes: { style: "text-align: center;"},
														sticky: true, stickable: true,
														columns: [
															{
																field: "", title: "", width: 100, attributes:{ style: "text-align: center;"}, headerAttributes: { style: "text-align: center;" },
																headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;"><i class="cogs icon"></i></div>',
																hidden: false, sortable: false, filterable: false, 
																command: [{
																	name: 'details',
																	template: '<a class="ui icon large label k-grid-details"><i class="cog icon"></i></a>',
																	click: function(e) {
																		e.preventDefault();

																		let target = $(e.currentTarget);
																		
																		target.removeClass('k-grid-details');
																		target.find('i').addClass('loading');

																		const row = target.closest("tr");
																		const dataItem = this.dataItem(row);

																		let acciones = new kendo.data.DataSource({
																			transport: {
																				read: {
																					url: '/ventas/wsg/procesos-venta/listado-datos', // URL para obtener los datos
																					dataType: "jsonp", // Tipo de datos esperado
																					type: 'post' // Método HTTP para la solicitud
																				},
																				parameterMap: function(options){
																					let params = JSON.stringify($.makeArray(options));
																							
																					options = {};
																					options.params = params;
																					options.table = 'FlujoAccion';
																					options.joins = JSON.stringify({ accion: true,  estado_siguiente: true });
																					
																					return options;
																				}
																			},
																			serverFiltering: true,
																			filter: [
																				{ field: "estado_actual", operator: "eq", value: dataItem.exp_pqt__edo_id},
																				{
																					logic: 'or',
																					filters: [
																						{ field: "accion", operator: "contains", value: 2},
																						{ field: "accion", operator: "contains", value: 3},

																					]

																				}	
																			],
																			schema: {
																				data: 'data', // Datos del ListView
																				total: 'count', // Total de registros
																			}
																		});

																		acciones.fetch( async function(){

																			let items = this.data();

																			let actions = [];

																			await new Promise( resolve => {

																				if(items.length === 0){

																					resolve();

																				}

																				$.each(items, function(index, element){

																					switch(element.flu_acc__acc_id){
																						case '1':
																						case '2':
																							actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){ modalRegistroPaquete(dataItem.exp_pqt_id) } });
																							break;
																						default:
																							actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																								
																								modalActualizarEstado({
																									data: { id: dataItem.exp_pqt_id, table: 'ExportacionesPaquete', estado: element.flu_acc_sig__edo_id},
																									estado: { nombre: element.sig_edo_nombre, color: element.sig_edo_color},
																									kendogrid: $("#ListadoPaquete").data('kendoGrid')
																									}) 
																								} 
																							});
																							break;

																					}

																				});			

																				resolve();

																			});

																			target.find('i').removeClass('loading');

																			kendoFloatingActionButton({
																				input: target.addClass('green'),
																				floatingActionButton: {
																					alignOffset: {
																						y: 'calc(50% - 16px)'
																					},
																					size: 'small',
																					positionMode: 'absolute',
																					align: 'top center',
																					items: actions
																				}
																			});

																		});

																	}
																}]
															}
														]
													},
													{
														title: "",
														headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Paquetes</div>',
														headerAttributes: { style: "background: white; text-align: center; color: blue;"},
														columns: [
															{
																field: "exp_pqt_descripcion", title: 'Descripción', width: 500, attributes:{ style: "text-align: center;" },
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Descripción</div>',
																hidden: false, sortable: false, filterable: true
															}
														]
														
													}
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
								}

							}
						});

                        break;

				}

            }
        });

    }

	function listadoEstados(element){

		element.kendoDropDownList({
			dataSource: {
				transport: {
					read: {
						dataType: "jsonp",
						url: "/ventas/wsg/procesos-venta/listado-datos",
					},
					parameterMap: function(options){
						let params = JSON.stringify($.makeArray(options));
						
						options = {};
						//options.params = params;
						options.table = 'EstadoModulo';
						options.modulo = 70; // Modulo Ventas ws_modulo
						
						return options;
					}
				},
				schema: {
					data: 'data',
					total: 'count',
					model: {
						id: 'edo_mod_id',
						fields: {
							edo_nombre: { type: 'string', editable: false }
						}
					}
				}
			},
			dataTextField: "edo_nombre",
			dataValueField: "edo_id",
			optionLabel: "-- Seleccione --",
			optionLabelTemplate: "-- Seleccione --",
			filter: "contains",
			height: 400
		});
	}

	function modalProgramacion(id){

		let ModalProgramacion = modalRegistro({
            modal: {
				id: 'ModalProgramacion',
                title: {
                    icon: 'file excel',
                    content: 'Registro Programación'
                },
				blurring: true,
				closable: false,
				detachable: false,
				closeIcon: true,
				context: $("#ContenedorPrincipalExportacionesProgramacion").parent().parent().parent(),
				class: 'fullscreen',
				classContent: 'scrolling',
				allowMultiple: true,
				styles: function(modal){

					modal.css('height', '90%');
					modal.find('.content').css('height', 'calc(100% - 75px)');
					modal.find('.content').css('max-height', '100%');

				},
                content: [
					{
                        type: 'expansion',
                        id: 'expansionOrdenProduccion',
						expansion: {
							disabled: (id) ? false : true,
							subtitle: 'Ver',
							title: 'Ordenes de Producción',
						},
                        content: [
                            {
								type: 'grid',
								id: 'gridProgramacionOrdenProduccion',
								grid: {
									autoBind: (id) ? true : false,
									height: 400,
									dataSource: {
										transport: {
											read: {
												url: '/ventas/wsg/procesos-venta/listado-datos'
											},
											parameterMap: function(options){
												let params = JSON.stringify($.makeArray(options));
												
												options = {};
												options.params = params;
												options.table = 'ProgramacionOrdenProduccion';
												options.joins =  JSON.stringify({ orden_produccion: true, archivo: true, localidad_llenado: true, archivo_empresa_comprador: true, exportaciones_main: true});
												
												return options;
											}
										},
										serverFiltering: true,
										filter: [
											{ field: "ven_prog_ord_prod__ven_prog_id", operator: "eq", value: id},
											{ field: "ven_prog_ord_prod__edo_id", operator: "neq", value: {{ constant("ESTADO_ELIMINADO") }} },
										],
										schema: {
											model: {
												id: 'ven_prog_ord_prod_id',
												fields: {
													programacion: { type: 'number'}
												}
											}
										}
									},
									columns: [
										{
											title: "",
											headerTemplate: '<div class="ui fluid grey top attached label" style="height: 100%;"></div>',
											headerAttributes: { style: "text-align: center;"},
											sticky: true, stickable: true,
											columns: [
												{
													field: "", title: "", width: 50, attributes:{ style: "text-align: center; position: relative; padding: unset;"}, headerAttributes: { style: "text-align: center;" },
													headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;"><i class="cogs icon"></i></div>',
													hidden: false, sortable: false, filterable: false, columnMenu: false,
													command: [{
														name: 'details',
														template: '<a class="ui icon large label k-grid-details"><i class="cog icon"></i></a>',
														click: function(e) {
															e.preventDefault();

															let target = $(e.currentTarget);
															
															target.removeClass('k-grid-details');
															target.find('i').addClass('loading');

															const row = target.closest("tr");
															const dataItem = this.dataItem(row);

															let acciones = new kendo.data.DataSource({
																transport: {
																	read: {
																		url: '/ventas/wsg/procesos-venta/listado-datos', // URL para obtener los datos
																		dataType: "jsonp", // Tipo de datos esperado
																		type: 'post' // Método HTTP para la solicitud
																	},
																	parameterMap: function(options){
																		let params = JSON.stringify($.makeArray(options));
																				
																		options = {};
																		options.params = params;
																		options.table = 'FlujoAccion';
																		options.joins = JSON.stringify({ accion: true,  estado_siguiente: true });
																		
																		return options;
																	}
																},
																serverFiltering: true,
																filter: [
																	{ field: "estado_actual", operator: "eq", value: dataItem.ven_prog_ord_prod__edo_id},
																	{ field: "modulo", operator: "eq", value: {{ constant("MOD_SUB_EXPORTACIONES_PROGRAMACION") }} }
																],
																schema: {
																	data: 'data', // Datos del ListView
																	total: 'count', // Total de registros
																}
															});

															acciones.fetch( async function(){

																let items = this.data();

																let actions = [
																	{ template: '<span class="k-fab-item-text">Instrucción de Embarque</span> <a class="ui olive icon label"><i class="file excel icon"></i></a>', click: function(){ modalRegistroInstruccionEmbarque(dataItem.ven_prog_ord_prod_id); } },
																	{ template: '<span class="k-fab-item-text">Main</span> <a class="ui violet icon label"><i class="file excel icon"></i></a>', click: function(){ modalRegistroProgramacionOrdenProduccionMain(dataItem.exp_prog_ord_prod_m_id); } }
																];

																await new Promise( resolve => {

																	if(items.length === 0){

																		resolve();

																	}

																	$.each(items, function(index, element){

																		switch(element.flu_acc__acc_id){
																			case '1':
																			case '2':
																				actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){ modalRegistroProgramacionOrdenProduccion(dataItem.ven_prog_ord_prod_id); } });
																				break;
																			default:
																				actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																					
																					modalActualizarEstado({
																						data: { id: dataItem.ven_prog_ord_prod_id, table: 'ProgramacionOrdenProduccion', estado: element.flu_acc_sig__edo_id},
																						estado: { nombre: element.sig_edo_nombre, color: element.sig_edo_color},
																						kendogrid: $("#gridProgramacionOrdenProduccion").data('kendoGrid')
																						}) 
																					} 
																				});
																				break;

																		}

																	});			

																	resolve();

																});

																target.find('i').removeClass('loading');

																kendoFloatingActionButton({
																	input: target.addClass('green'),
																	floatingActionButton: {
																		alignOffset: {
																			y: 'calc(50% - 16px)'
																		},
																		size: 'small',
																		positionMode: 'absolute',
																		align: 'top center',
																		items: actions
																	}
																});

															});

														}
													}]
												}
											]
										},
										{
											title: "",
											headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Orden Producción Agregados</div>',
											headerAttributes: { style: "background: white; text-align: center; color: blue;"},
											columns: [
												{
													field: "ven_arc_tipo", title: 'Tipo', width: 200, attributes:{ style: "text-align: center;" },
													headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Tipo</div>',
													hidden: true, sortable: false, filterable: false, columnMenu: false
												},
												{
													field: "ven_arc_numero", title: 'Número', width: 200, attributes:{ style: "text-align: center;" },
													headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Número</div>',
													template: function(dataItem){
														
														let numero = dataItem.ven_arc_numero + '-' + dataItem.ven_arc_contenedor;

														return numero;
													},
													hidden: false, sortable: false, filterable: true, columnMenu: true
												},
												{
													field: "ven_prog_ord_prod_contenedor", title: 'Contenedor Programado', width: 200, attributes:{ style: "text-align: center;" },
													headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Contenedor Programado</div>',
													hidden: false, sortable: false, filterable: false, columnMenu: false
												},
												{
													field: "ven_ord_prod_cliente", title: 'Cliente', width: 300, attributes:{ style: "text-align: center; white-space:nowrap; overflow: hidden; text-overflow: ellipsis;" },
													headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Cliente</div>',
													template: function(dataItem){

														let cliente = dataItem.ven_ord_prod_cliente || dataItem.ven_arc_comprador_nombre || dataItem.ven_emp_nombre_c || '---------';

														return cliente;

													},
													hidden: false, sortable: false, filterable: true
												},
												{
													field: "loc_nombre", title: 'Localidad Llenado', width: 200, attributes:{ style: "text-align: center;" },
													headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Localidad Llenado</div>',
													hidden: false, sortable: false, filterable: {
															ui: function(element){
																element.kendoDropDownList({
																	dataSource: {
																		transport: {
																			read: {
																				dataType: "jsonp",
																				url: "/ventas/wsg/procesos-venta/listado-datos"
																			},
																			parameterMap: function(options){
																				let params = JSON.stringify($.makeArray(options));
																				
																				options = {};
																				options.params = params;
																				options.table = 'Localidad';
																				
																				return options;
																			}
																		},
																		schema: {
																			data: 'data',
																			total: 'count',
																			model: {
																				id: 'loc_id',
																				fields: {
																					loc_nombre: { type: 'string', editable: false }
																				}
																			}
																		}
																	},
																	optionLabel: "-- Seleccione --",
																	optionLabelTemplate: "-- Seleccione --",
																	dataTextField: "loc_nombre",
																	dataValueField: "loc_id"
																});
															}
														}
												}
											]
										}
									],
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
							}
                        ]
                    },
					{
						type: 'segment',
						class: 'blue '+ ((!id) ? 'disabled' : ''),
						style: 'height: 700px;',
						content: [
							{
								type: 'spreadsheet',
								id: 'spreadsheetProgramacion',
								spreadsheet: {
									sheetsbar: false,
									excel: {
										fileName: 'excelProgramacion.xlsx',
										// forceProxy: true,
										// proxyURL: "/save"
									},
									toolbar: {
										home: [
											'exportAs',
											{
												type: "button",
												showText: "both",
												icon: "list-unordered-square",
												click: function() {

													modalBitacora(id);

												}
											},
											{
												type: "button",
												icon: "arrow-rotate-cw",
												click: function(){

													let uiModal = $("#ModalProgramacion");

													fetch("/ventas/wsg/procesos-venta/point-excel-viewer?Programacion=" + id)  // Asegúrate de que devuelve el archivo correctamente
													.then(response => response.blob())  // Convierte la respuesta en un Blob
													.then(blob => {
														let spreadsheet = uiModal.find("#spreadsheetProgramacion").data("kendoSpreadsheet");
															spreadsheet.fromFile(blob);
															//modalProgramacion.find('.segment').dimmer('hide');
														})
													.catch(error => console.error("Error al cargar el archivo:", error));

												}
											}
										],
										insert: false,
										data: false
									}
								}
							}
						]
					}
                ],
				onShow: function(){

					let dimmerProgramacion = $(this).dimmer({
						dimmerName: 'dimmerProgramacion',
						displayLoader: true,
						loaderVariation: 'slow orange medium elastic',
						loaderText: 'cargando...'
					}).dimmer('show');

				},
				onVisible: function(){

					if(!id){

						$(this).dimmer('hide');

						return;

					}

					let uiModal = $("#ModalProgramacion");

					fetch("/ventas/wsg/procesos-venta/point-excel-viewer?Programacion=" + id)  // Asegúrate de que devuelve el archivo correctamente
					.then(response => response.blob())  // Convierte la respuesta en un Blob
					.then(blob => {
						let spreadsheet = uiModal.find("#spreadsheetProgramacion").data("kendoSpreadsheet");
							spreadsheet.fromFile(blob);
						})
					.catch(error => console.error("Error al cargar el archivo:", error));


				},
				onHide: function(){

					$(this).find("#gridProgramacionOrdenProduccion").data('kendoGrid').destroy();
					$(this).find("#expansionOrdenProduccion").data('kendoExpansionPanel').destroy();
					$(this).find("#spreadsheetProgramacion").data('kendoSpreadsheet').destroy();

				},
				onHidden: function(){

					$(this).remove();

				}
            },
			data:{
				identificador: id,
				ajax: {
					url: '/ventas/wsg/procesos-venta/seleccionar-datos',
					data: { table: 'Programacion', id : id},
					success: function(jsn){

					}
				}
			}
        });

	}

	function modalRegistroProgramacionOrdenProduccion(id){

		let modalProgramacionOrdenProduccion = modalRegistro({
            modal: {
				id: 'modalProgramacionOrdenProduccion',
                title: {
                    icon: 'ship',
                    content: 'Registro Programación Orden Producción'
                },
				blurring: true,
				closable: true,
				class: 'large',
				classContent: 'scrolling',
				allowMultiple: true,
                content: [
                    {
                        type: 'form',
                        id: 'formRegistroProgramacionOrdenProduccion',
                        fields: [
                            {
                                type: 'hidden',
                                name: 'ven_prog_ord_prod_id',
                                validation: {
                                    optional: true,
                                    rules: [
                                        { type: 'integer' }
                                    ]
                                }
                            },
							{
								type: 'fields',
								count: 'two',
								fields: [
									{
										type: 'select',
										id: 'selectNave',
										name: 'ven_prog_ord_prod__exp_nav_id',
										select: {
											label: {
												content : 'Nave'
											},
											autoBind: false,
											dataTextField: 'exp_nav_barco',
											dataValueField: 'exp_nav_id',
											template: '#= exp_nav_empresa # / #= exp_nav_barco #',
											valueTemplate: '#= exp_nav_empresa # / #= exp_nav_barco #',
											dataSource: {
												transport: {
													read: {
														url: '/exportaciones/wsg/procesos-exportaciones/listado-datos'
													},
													parameterMap: function(options){
														let params = JSON.stringify($.makeArray(options));
														
														options = {};
														options.params = params;
														options.table = 'ExportacionesNave';
														
														return options;
													}
												},
												filter: { field: "exp_nav__edo_id", operator: "neq", value: {{ constant("ESTADO_ELIMINADO")}} },
												pageSize: 20,
												schema: {
													model: {
														id: 'exp_nav_id',
														fields: {
															exp_nav_numero: { type: 'string' },
															exp_nav_empresa: { type:  'string'},
															exp_nav_barco: { type: 'string'}
														}
													}
												}
											},
											filter: 'contains',
											fillMode: 'flat',
											rounded: 'large'
										},
										validation: {
											rules: [
												// { type: 'empty' }
											]
										}
									},
									{
										type: 'textbox',
										name: 'ven_prog_ord_prod_booking',
										textbox: {
											fillMode: 'outline',
											label: {
												content: 'Booking'
											},
											placeholder: 'Booking',
										},
										validation: {
											rules: [
												// { type: 'empty' },
												{ type: 'maxLength[200]' }
											]
										}

									}
								]

							},
							{
								type: 'fields',
								count: 'three',
								fields: [
									{
										type: 'textbox',
										name: 'ven_prog_ord_prod_numero_viaje',
										textbox: {
											fillMode: 'outline',
											label: {
												content: 'Número Viaje'
											},
											placeholder: 'Número Viaje',
										},
										validation: {
											rules: [
												// { type: 'empty' },
												{ type: 'maxLength[200]' }
											]
										}

									},
									{
										type: 'date',
										name: 'ven_prog_ord_prod_plazo_cancelacion',
										id: 'datePlazoCancelacion',
										label: 'Plazo Cancelación',
										date: {
											label: {
												content: 'Plazo Cancelación'
											},
											componentType: 'modern',
											fillMode: 'outline',
											format: '{0:d}',
											dateInput: false,
											autoFill: true
										},
										validation: {
											rules: [
												// { type: 'empty' },
												// {
												// 	type: 'regExp',
												// 	value: /^(0?[1-9]|[12][0-9]|3[01])\/(0?[1-9]|1[0-2])\/\d{4}$/,
												// 	prompt: 'Formato inválido (DD/MM/YYYY)'
												// }
											]
										}
									},
									{
										type: 'checkboxgroup',
										name: 'ven_prog_ord_prod_plazo_cancelacion_vencido',
										label: 'Vencido Plazo Cancelación',
										checkboxgroup: {
											inputName: 'ven_prog_ord_prod_plazo_cancelacion_vencido',
											layout: "horizontal",
											items: [
												{ value: 1, label: 'Vencido' }
											],
											change: function(e){

												// let uiModal = $("#modalProgramacionOrdenProduccion");

												// uiModal.dimmer('show');

												// if(e.target[0].defaultValue == 1){

												// 	$.ajax({
												// 		method: 'post',
												// 		url: '/ventas/wsg/procesos-venta/registro-datos',
												// 		data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc_vendedor_ignore: e.target[0].checked })}
												// 	}).done(function(jsn){

												// 		uiModal.dimmer('hide');

												// 		uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

												// 	});

												// }

												// if(e.target[0].defaultValue == 2){

												// 	$.ajax({
												// 		method: 'post',
												// 		url: '/ventas/wsg/procesos-venta/registro-datos',
												// 		data: { table: 'Archivo', datos: JSON.stringify({ 
												// 			ven_arc_id: id, 
												// 			ven_arc_vendedor_nombre: null, 
												// 			ven_arc_vendedor_tipo_identificacion: null,
												// 			ven_arc_vendedor_numero_identificacion: null,
												// 			ven_arc_vendedor_direccion: null,
												// 			ven_arc_vendedor_telefono: null,
												// 			ven_arc_vendedor_contacto: null,
												// 			ven_arc_vendedor_correo: null,
												// 			ven_arc_vendedor_segundo_contacto: null,
												// 			ven_arc_vendedor_segundo_correo: null,
												// 			ven_arc_vendedor_po_uc: null,
												// 			ven_arc_vendedor_codigo_postal: null
												// 		})}
												// 	}).done(function(jsn){

												// 		e.target[0].checked = false;

												// 		uiModal.dimmer('hide');

												// 		uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

												// 	});

												// }

											}
										}
									}
								]
							},
							{
								type: 'fields',
								count: 'three',
								fields: [
									{
										type: 'select',
										id: 'selectST',
										name: 'ven_prog_ord_prod__exp_st_id',
										select: {
											label: {
												content : 'ST'
											},
											autoBind: false,
											dataTextField: 'exp_st_descripcion',
											dataValueField: 'exp_st_id',
											dataSource: {
												transport: {
													read: {
														url: '/exportaciones/wsg/procesos-exportaciones/listado-datos'
													},
													parameterMap: function(options){
														let params = JSON.stringify($.makeArray(options));
														
														options = {};
														options.params = params;
														options.table = 'ExportacionesST';
														
														return options;
													}
												},
												filter: { field: "exp_st__edo_id", operator: "neq", value: {{ constant("ESTADO_ELIMINADO")}} },
												pageSize: 20,
												schema: {
													model: {
														id: 'exp_st_id',
														fields: {
															exp_st_descripcion: { type: 'string' }
														}
													}
												}
											},
											filter: 'contains',
											fillMode: 'flat',
											rounded: 'large'
										},
										validation: {
											rules: [
												// { type: 'empty' }
											]
										}
									},
									{
										type: 'date',
										name: 'ven_prog_ord_prod_cargar_desde',
										id: 'dateCargarDesde',
										label: 'Cargar Desde',
										date: {
											label: {
												content: 'Cargar Desde'
											},
											componentType: 'modern',
											fillMode: 'outline',
											format: '{0:d}',
											dateInput: false,
											autoFill: true
										},
										validation: {
											rules: [
												// { type: 'empty' },
												// {
												// 	type: 'regExp',
												// 	value: /^(0?[1-9]|[12][0-9]|3[01])\/(0?[1-9]|1[0-2])\/\d{4}$/,
												// 	prompt: 'Formato inválido (DD/MM/YYYY)'
												// }
											]
										}
									},
									{
										type: 'date',
										name: 'ven_prog_ord_prod_cargar_hasta',
										id: 'dateCargarHasta',
										label: 'Cargar Hasta',
										date: {
											label: {
												content: 'Cargar Hasta'
											},
											componentType: 'modern',
											fillMode: 'outline',
											format: '{0:d}',
											dateInput: false,
											autoFill: true
										},
										validation: {
											rules: [
												// { type: 'empty' },
												// {
												// 	type: 'regExp',
												// 	value: /^(0?[1-9]|[12][0-9]|3[01])\/(0?[1-9]|1[0-2])\/\d{4}$/,
												// 	prompt: 'Formato inválido (DD/MM/YYYY)'
												// }
											]
										}
									}
								]

							},
							{
								type: 'fields',
								count: 'three',
								fields: [
									{
										type: 'date',
										name: 'ven_prog_ord_prod_eta_paita',
										id: 'dateEtaPaita',
										label: 'Eta Paita',
										date: {
											label: {
												content: 'Eta Paita'
											},
											componentType: 'modern',
											fillMode: 'outline',
											format: '{0:d}',
											dateInput: false,
											autoFill: true
										},
										validation: {
											rules: [
												// { type: 'empty' },
												// {
												// 	type: 'regExp',
												// 	value: /^(0?[1-9]|[12][0-9]|3[01])\/(0?[1-9]|1[0-2])\/\d{4}$/,
												// 	prompt: 'Formato inválido (DD/MM/YYYY)'
												// }
											]
										}
									},
									{
										type: 'date',
										name: 'ven_prog_ord_prod_eta_destino',
										id: 'dateEtaDestino',
										label: 'Eta Destino',
										date: {
											label: {
												content: 'Eta Destino'
											},
											componentType: 'modern',
											fillMode: 'outline',
											format: '{0:d}',
											dateInput: false,
											autoFill: true
										},
										validation: {
											rules: [
												// { type: 'empty' },
												// {
												// 	type: 'regExp',
												// 	value: /^(0?[1-9]|[12][0-9]|3[01])\/(0?[1-9]|1[0-2])\/\d{4}$/,
												// 	prompt: 'Formato inválido (DD/MM/YYYY)'
												// }
											]
										}
									},
									{
										type: 'select',
										id: 'selectAgente',
										name: 'ven_prog_ord_prod__exp_agn_id',
										select: {
											label: {
												content : 'Agente'
											},
											autoBind: false,
											dataTextField: 'exp_agn_descripcion',
											dataValueField: 'exp_agn_id',
											dataSource: {
												transport: {
													read: {
														url: '/exportaciones/wsg/procesos-exportaciones/listado-datos'
													},
													parameterMap: function(options){
														let params = JSON.stringify($.makeArray(options));
														
														options = {};
														options.params = params;
														options.table = 'ExportacionesAgente';
														
														return options;
													}
												},
												filter: { field: "exp_agn__edo_id", operator: "neq", value: {{ constant("ESTADO_ELIMINADO")}} },
												pageSize: 20,
												schema: {
													model: {
														id: 'exp_agn_id',
														fields: {
															exp_agn_descripcion: { type: 'string' }
														}
													}
												}
											},
											filter: 'contains',
											fillMode: 'flat',
											rounded: 'large'
										},
										validation: {
											rules: [
												// { type: 'empty' }
											]
										}
									}
								]

							},
							{
								type: 'fields',
								count: 'three',
								fields: [
									{
										type: 'select',
										id: 'selectRetiroCNTR',
										name: 'ven_prog_ord_prod_retiro__exp_cntr_id',
										select: {
											label: {
												content : 'Retiro CNTR'
											},
											autoBind: false,
											dataTextField: 'exp_cntr_descripcion_r',
											dataValueField: 'exp_cntr_id_r',
											dataSource: {
												transport: {
													read: {
														url: '/exportaciones/wsg/procesos-exportaciones/listado-datos'
													},
													parameterMap: function(options){
														let params = JSON.stringify($.makeArray(options));
														
														options = {};
														options.params = params;
														options.table = 'ExportacionesCNTR';
														
														return options;
													}
												},
												filter: { field: "exp_cntr__edo_id", operator: "neq", value: {{ constant("ESTADO_ELIMINADO")}} },
												pageSize: 20,
												schema: {
													model: {
														id: 'exp_cntr_id_r',
														fields: {
															exp_cntr_descripcion_r: { type: 'string' }
														}
													}
												}
											},
											filter: 'contains',
											fillMode: 'flat',
											rounded: 'large'
										},
										validation: {
											rules: [
												// { type: 'empty' }
											]
										}
									},
									{
										type: 'select',
										id: 'selectIngresoCNTR',
										name: 'ven_prog_ord_prod_ingreso__exp_cntr_id',
										select: {
											label: {
												content : 'Ingreso CNTR'
											},
											autoBind: false,
											dataTextField: 'exp_cntr_descripcion_i',
											dataValueField: 'exp_cntr_id_i',
											dataSource: {
												transport: {
													read: {
														url: '/exportaciones/wsg/procesos-exportaciones/listado-datos'
													},
													parameterMap: function(options){
														let params = JSON.stringify($.makeArray(options));
														
														options = {};
														options.params = params;
														options.table = 'ExportacionesCNTR';
														
														return options;
													}
												},
												filter: { field: "exp_cntr__edo_id", operator: "neq", value: {{ constant("ESTADO_ELIMINADO")}} },
												pageSize: 20,
												schema: {
													model: {
														id: 'exp_cntr_id_i',
														fields: {
															exp_cntr_descripcion_i: { type: 'string' }
														}
													}
												}
											},
											filter: 'contains',
											fillMode: 'flat',
											rounded: 'large'
										},
										validation: {
											rules: [
												// { type: 'empty' }
											]
										}
									},
									{
										type: 'select',
										id: 'selectPaquete',
										name: 'ven_prog_ord_prod__exp_pqt_id',
										select: {
											label: {
												content : 'Paquete'
											},
											autoBind: false,
											dataTextField: 'exp_pqt_descripcion',
											dataValueField: 'exp_pqt_id',
											dataSource: {
												transport: {
													read: {
														url: '/exportaciones/wsg/procesos-exportaciones/listado-datos'
													},
													parameterMap: function(options){
														let params = JSON.stringify($.makeArray(options));
														
														options = {};
														options.params = params;
														options.table = 'ExportacionesPaquete';
														
														return options;
													}
												},
												filter: { field: "exp_pqt__edo_id", operator: "neq", value: {{ constant("ESTADO_ELIMINADO")}} },
												pageSize: 20,
												schema: {
													model: {
														id: 'exp_pqt_id',
														fields: {
															exp_pqt__edo_id: { type: 'enums' },
															exp_pqt_descripcion: { type: 'string' }
														}
													}
												}
											},
											filter: 'contains',
											fillMode: 'flat',
											rounded: 'large'
										},
										validation: {
											rules: [
												// { type: 'empty' }
											]
										}
									}
								]

							},
							{
								type: 'editor',
								id: 'editorObservacionExportacion',
								label: 'Observación - Exportación',
								name: 'ven_prog_ord_prod_observacion_exportacion',
								editor: {
									tools: [
										[ "undo", "redo"],
									],
									placeholder: 'Observación - Exportación'
								},
								validation: {
									optional: true,
									rules: []
								}
							}
                        ],
                        formValidation:{
                            closeModal: true,
							clearFields: true,
                            ajax:{
                                url:  '/exportaciones/wsg/procesos-exportaciones/registro-datos',
                                data: { table: 'ProgramacionOrdenProduccion' },
								success: function(jsn){

									let listado = $("#ListadoProgramacion").data('kendoGrid');

									let dataItem = listado.dataSource.get(jsn.programacion);

									let grid = listado.tbody.find("tr[data-uid='" + dataItem.uid + "']");

									let detailRow = grid.next("tr.k-detail-row");
									let detailGrid = detailRow.find(".k-grid").data("kendoGrid");
									
									if (detailGrid) {
										detailGrid.dataSource.read();
									}


									let spreadsheet = $("#spreadsheetProgramacion").data("kendoSpreadsheet");

									if(!spreadsheet){

										return false;

									}

									fetch("/ventas/wsg/procesos-venta/point-excel-viewer?Programacion=" + jsn.programacion)  // Asegúrate de que devuelve el archivo correctamente
									.then(response => response.blob())  // Convierte la respuesta en un Blob
									.then(blob => { spreadsheet.fromFile(blob); })
									.catch(error => console.error("Error al cargar el archivo:", error));

								}
                            }
                        }
                    }
                ],
				onShow: function(){

					let dimmerProgramacionOrdenProduccion = $(this).dimmer({
						dimmerName: 'dimmerProgramacionOrdenProduccion',
						displayLoader: true,
						loaderVariation: 'slow orange medium elastic',
						loaderText: 'cargando...'
					}).dimmer('show');

				},
				onVisible: function(){

					if(!id){

						$(this).dimmer('hide');

						return;

					}

				},
				onHide: function(){

					$(this).find("#selectNave").data('kendoDropDownList').destroy();
					$(this).find("#selectST").data('kendoDropDownList').destroy();

					$(this).find("#datePlazoCancelacion").data('kendoDatePicker').destroy();
					$(this).find("#dateCargarDesde").data('kendoDatePicker').destroy();
					$(this).find("#dateCargarHasta").data('kendoDatePicker').destroy();
					$(this).find("#dateEtaPaita").data('kendoDatePicker').destroy();
					$(this).find("#dateEtaDestino").data('kendoDatePicker').destroy();

					$(this).find("#selectAgente").data('kendoDropDownList').destroy();
					$(this).find("#selectRetiroCNTR").data('kendoDropDownList').destroy();
					$(this).find("#selectIngresoCNTR").data('kendoDropDownList').destroy();
					$(this).find("#selectPaquete").data('kendoDropDownList').destroy();
					

				},
				onHidden: function(){

					$(this).remove();

				}
            },
			data:{
				identificador: id,
				ajax: {
					url:  '/exportaciones/wsg/procesos-exportaciones/seleccionar-datos',
					data: { table: 'ProgramacionOrdenProduccion', id : id, joins: JSON.stringify({
						 exportaciones_nave: true,
						 exportaciones_st: true,
						 exportaciones_agente: true,
						 exportaciones_cntr_r: true,
						 exportaciones_cntr_i: true,
						 exportaciones_paquete: true
						 })}
				}
			}
        });

	}

	function modalRegistroInstruccionEmbarque(id){	

		let modalInstruccionEmbarque = modalRegistro({
            modal: {
				id: 'modalInstruccionEmbarque',
                title: {
                    icon: 'file excel',
                    content: 'Registro Instrucción Embarque'
                },
				blurring: true,
				closable: true,
				class: 'fullscreen',
				classContent: 'scrolling',
				allowMultiple: true,
				styles: function(modal){

					modal.css('height', '80%');
					modal.find('.content').css('height', 'calc(100% - 75px)');
					modal.find('.content').css('max-height', '100%');

				},
                content: [
					{
						type: 'segments',
						class: 'horizontal equal width vertically fitted basic',
						id: 'segmentContentModal',
						style: 'height: 100%; margin: unset;',
						content: [
							{
								type: 'segment',
								class: 'vertically fitted raised blue scrolling',
								style: 'height: 100%; min-height: 100%;',
								content: [
									{
										type: 'form',
										id: 'formRegistroInstruccionEmbarque',
										fields: [
											{
												type: 'hidden',
												name: 'ven_prog_ord_prod_id',
												validation: {
													optional: true,
													rules: [
														{ type: 'integer' }
													]
												}
											},
											{
												type: 'divider',
												class: 'horizontal tiny',
												title: 'Información Inportante'
											},
											{
												type: 'textarea',
												id: 'textareaInformacion',
												name: 'ven_prog_ord_prod_informacion',
												textarea: {
													placeholder: 'Texto aqui',
													rows: 3,
													fillMode: 'outline',
													label: {
														content: 'Instrucción Embarque - Descripción'
													}
												},
												validation: {
													optional: true,
													rules: [
														{ type: 'maxLength[450]' }
													]
												}
											},
											{
												type: 'divider',
												class: 'horizontal tiny',
												title: 'Instrucciones Adicionales'
											},
											{
												type: 'textarea',
												id: 'textareaPesoNeto',
												name: 'ven_prog_ord_prod_peso_neto',
												textarea: {
													placeholder: 'Texto aqui',
													rows: 3,
													fillMode: 'outline',
													label: {
														content: 'Instrucción Embarque - Peso Neto'
													}
												},
												validation: {
													optional: true,
													rules: [
														{ type: 'maxLength[450]' }
													]
												}
											},
											{
												type: 'textarea',
												id: 'textareaCongelado',
												name: 'ven_prog_ord_prod_congelado',
												textarea: {
													placeholder: 'Texto aqui',
													rows: 3,
													fillMode: 'outline',
													label: {
														content: 'Instrucción Embarque - Congelado'
													}
												},
												validation: {
													optional: true,
													rules: [
														{ type: 'maxLength[450]' }
													]
												}
											},
											{
												type: 'textarea',
												id: 'textareaConsumoHumano',
												name: 'ven_prog_ord_prod_consumo_humano',
												textarea: {
													placeholder: 'Texto aqui',
													rows: 3,
													fillMode: 'outline',
													label: {
														content: 'Instrucción Embarque - Consumo Humano'
													}
												},
												validation: {
													optional: true,
													rules: [
														{ type: 'maxLength[450]' }
													]
												}
											}
										],
										formValidation:{
											closeModal: false,
											clearFields: false,
											ajax:{
												url:  '/exportaciones/wsg/procesos-exportaciones/registro-datos',
												data: { table: 'ProgramacionOrdenProduccion' },
												success: function(jsn){

													let uiModal = $("#modalInstruccionEmbarque");

													fetch("/exportaciones/wsg/procesos-exportaciones/point-excel-viewer?ProgramacionOrdenProduccion=" + jsn.id)  // Asegúrate de que devuelve el archivo correctamente
													.then(response => response.blob())  // Convierte la respuesta en un Blob
													.then(blob => {
														let spreadsheet = uiModal.find("#spreadsheetInstruccionEmbarque").data("kendoSpreadsheet");
															spreadsheet.fromFile(blob);
														})
													.catch(error => console.error("Error al cargar el archivo:", error));

													uiModal.dimmer('hide');

													//$("#ListadoST").data("kendoGrid").dataSource.read();

												}
											}
										}
									}
								]
							},
							{
								type: 'segment',
								class: 'vertically fitted',
								content: [
									{
										type: 'spreadsheet',
										id: 'spreadsheetInstruccionEmbarque',
										spreadsheet: {
											activeSheet: 'A2',
											sheetsbar: false,
											toolbar: {
												home: [
													'exportAs', 
													{
														type: "button",
														icon: "arrow-rotate-cw",
														click: function(){

															let uiModal = $("#modalInstruccionEmbarque");

															fetch("/exportaciones/wsg/procesos-exportaciones/point-excel-viewer?ProgramacionOrdenProduccion=" + id)  // Asegúrate de que devuelve el archivo correctamente
															.then(response => {

																if(response.status == 404){
																	return false;
																}

																return response.blob()
															})  // Convierte la respuesta en un Blob
															.then(blob => {

																let spreadsheet = $(this).find("#spreadsheetInstruccionEmbarque").data("kendoSpreadsheet");
																	spreadsheet.fromFile(blob);
																})
															.catch(error => console.error("Error al cargar el archivo:", error));

														}
													},
													{
														type: "separator"
													},
													// {
													// 	type: "button",
													// 	showText: "both",
													// 	icon: "list-unordered-square",
													// 	click: function() {

													// 		modalBitacora(id);

													// 	}
													// }
												],
												insert: false,
												data: false
											}
										}
									}
								]
							}
						]
					}
                   
                ],
				onShow: function(){

					let dimmerInstruccionEmbarque = $(this).dimmer({
						dimmerName: 'dimmerInstruccionEmbarque',
						displayLoader: true,
						loaderVariation: 'slow orange medium elastic',
						loaderText: 'cargando...'
					}).dimmer('show');

				},
				onVisible: function(){

					if(!id){

						$(this).dimmer('hide');

						return;

					}

					fetch("/exportaciones/wsg/procesos-exportaciones/point-excel-viewer?ProgramacionOrdenProduccion=" + id)  // Asegúrate de que devuelve el archivo correctamente
					.then(response => {

						if(response.status == 404){
							return false;
						}

						return response.blob()
					})  // Convierte la respuesta en un Blob
					.then(blob => {

						let spreadsheet = $(this).find("#spreadsheetInstruccionEmbarque").data("kendoSpreadsheet");
							spreadsheet.fromFile(blob);
						})
					.catch(error => console.error("Error al cargar el archivo:", error));

				},
				onHide: function(){

				},
				onHidden: function(){

					$(this).remove();

				}
            },
			data:{
				identificador: id,
				ajax: {
					url:  '/exportaciones/wsg/procesos-exportaciones/seleccionar-datos',
					data: { table: 'ProgramacionOrdenProduccion', id : id}
				}
			}
        });

	}

	function modalRegistroProgramacionOrdenProduccionMain(id){

		let datosDB = {};

		let ModalProgramacionOrdenProduccionMain = modalRegistro({
            modal: {
				id: 'ModalProgramacionOrdenProduccionMain',
				title: false,
				blurring: true,
				closable: false,
				detachable: false,
				closeIcon: true,
				class: 'fullscreen',
				context: $("#ContenedorPrincipalExportacionesProgramacion").parent().parent().parent(),
				classContent: 'scrolling',
				allowMultiple: true,
				styles: function(modal){

					modal.css('height', '90%');
					modal.find('.content').css('height', 'calc(100% - 75px)');
					modal.find('.content').css('min-height', '100%');

				},
                content: [
					{
						type: 'toolBar',
						id: 'toolbarGuia',
						toolBar: {
							items: [
								{
									template: '<h5 class="ui header"><i class="file excel icon"></i><div class="content">Programación Orden Producción Main<div class="sub header">Detalles de registro</div></div</h5>'
								},
								{ type: "separator" }
							],
							size: 'small'
						}
					},
					{
						type: 'segments',
						class: 'horizontal equal width fitted basic',
						id: 'segmentContentModal',
						content: [
							{
								type: 'segment',
								class: 'fitted ' + ((!id) ? 'disabled': ''),
								content: [
									{
										type: 'expansion',
										id: 'expansionGuiaOrdenProduccion',
										expansion: {
											disabled: (id) ? false : true,
											subtitle: 'Modificar',
											title: 'Modificar Datos del Main',
										},
										content: [
											{
												type: 'multiselect',
												id: 'selectCamposEditar',
												name: '',
												multiselect: {
													label: {
														content : 'Elegir Campos a Editar'
													},
													autoBind: false,
													dataTextField: 'name',
													dataValueField: 'id',
													dataSource: {
														data: [
															{ id: 1, name: 'Shipper', field:  'exp_prog_ord_prod_m_shipper' },
															{ id: 2, name: 'Customer', field: 'exp_prog_ord_prod_m_customer' },
															{ id: 3, name: 'Sales Contract No.', field: 'exp_prog_ord_prod_m_numero_contrato'  },
															{ id: 4, name: 'Orden de Embarque', field: 'exp_prog_ord_prod_m_orden_embarque' },
															{ id: 5, name: 'Shipping Line', field: 'exp_prog_ord_prod_m_shipping_line'},
															{ id: 6, name: 'Booking No.', field: 'exp_prog_ord_prod_m_booking' },
															{ id: 7, name: 'Name of Vessel', field: 'exp_prog_ord_prod_m_vessel'},
															{ id: 8, name: 'Voyage No.', field: 'exp_prog_ord_prod_m_voyage'},
															{ id: 9, name: 'Date of Shipment', field: 'exp_prog_ord_prod_m_date_shipment', editor: 'DatePicker' },
															{ id: 10, name: 'Port of Discharge', field: 'exp_prog_ord_prod_m_port_discharge' },
															{ id: 11, name: 'ETA Destino', field: 'exp_prog_ord_prod_m_eta_destino', editor: 'DatePicker' },
															{ id: 12, name: 'AWB/OBL Number', field: 'exp_prog_ord_prod_m_AWB_OBL'},
															{ id: 13, name: 'Invoice No.', field: 'exp_prog_ord_prod_m_numero_invoice' },
															{ id: 14, name: 'Invoice Date', field: 'exp_prog_ord_prod_m_date_invoice', editor: 'DatePicker' },
															{ id: 15, name: 'Price Terms', field: 'exp_prog_ord_prod_m_price_terms'},
															{ id: 16, name: 'Payment Terms', field: 'exp_prog_ord_prod_m_payment_terms'},
															{ id: 17, name: 'Type of Packaging', field: 'exp_prog_ord_prod_m_type_packaging'}
														],
													},
													filter: 'contains',
													fillMode: 'flat',
													rounded: 'large',
													select: function(e){

														let item = e.dataItem;

														let modal = $("#ModalProgramacionOrdenProduccionMain");

														let form = modal.find("#formGuiaOrdenProduccion").getKendoForm();

														let items = form.options.items;

														let data = form.options.formData;

														let field = {
															field: item.field,
															label: item.name,
															editor: item.editor
														};

														switch(item.editor){
															case 'TextBox':

																field.editorOptions = {
																		fillMode: 'outline',
																		placeholder: item.name
																	};

																break;
															case 'DatePicker':

																field.editorOptions = {
																		fillMode: 'outline',
																		componentType: 'modern',
																		format: 'dd/MM/yyyy',
																		dateInput: true,
																		culture: 'es-ES',
																		autoFill: true
																	};

																field.validation = {
																		date: { message: 'Es una fecha Invalida'}
																	};

																break;
															default:

																field.editorOptions = {
																		fillMode: 'outline',
																		placeholder: item.name
																	};

																break;
														}

														items.push(field);

														form.setOptions({
															buttonsTemplate: items.length <= 0 ? '' : null,
															items: items,
															formData: items.length <= 0 ? {} : { ...form.options.formData, ...{ [item.field]: datosDB[item.field] }}
														});
														
														
													},
													deselect: function(e){

														let item = e.dataItem;

														let modal = $("#ModalProgramacionOrdenProduccionMain");

														let form = modal.find("#formGuiaOrdenProduccion").getKendoForm();

														let items = form.options.items;

														delete form.options.formData[item.field];

														items = items.filter(i => i.field !== item.field);

														form.setOptions({
															buttonsTemplate: items.length <= 0 ? '' : null,
															items: items,
															formData: items.length <= 0 ? {} : form.options.formData
														});
													}
												},
												validation: {
													rules: [
														{ type: 'empty' }
													]
												}
											},
											{
												type: 'divider',
												class: 'horizontal tiny',
											},
											{
												type: 'kendoForm',
												id: 'formGuiaOrdenProduccion',
												kendoForm: {
													formData: datosDB,
													buttonsTemplate: '',
													submit: function(e){
														e.preventDefault();
													
														let uiModal = $("#ModalProgramacionOrdenProduccionMain");

														uiModal.dimmer('show');

														$.ajax({
															method: 'post',
															url: 'exportaciones/wsg/procesos-exportaciones/registro-datos',
															data: {table: 'ExportacionesProgramacionOrdenProduccionMain' , datos: JSON.stringify({ ...{ exp_prog_ord_prod_m_id: datosDB['exp_prog_ord_prod_m_id'] },...e.model}) } 
														}).done(function(jsn){

															uiModal.dimmer('hide');
															
															$.toast({
																class: (jsn.status == 1) ? 'error' : 'success',
																message: (jsn.status == 1) ? jsn.error : jsn.success,
																displayTime: 5000,
																showProgress: 'bottom',
																classProgress: 'black'
															});

															if(jsn.status == 2){

																datosDB = { ...datosDB, ...e.model };

																let select = uiModal.find("#selectCamposEditar").data('kendoMultiSelect');

																select.value([]);

																e.sender.setOptions({
																	items: [],
																	formData: {},
																	buttonsTemplate: ''
																});

																fetch("/exportaciones/wsg/procesos-exportaciones/point-excel-viewer?ProgramacionOrdenProduccionMain=" + jsn.id)  // Asegúrate de que devuelve el archivo correctamente
																.then(response => {

																	if(response.status == 404){
																		return false;
																	}

																	return response.blob()
																})  // Convierte la respuesta en un Blob
																.then(blob => {

																	let spreadsheet = uiModal.find("#spreadsheetProgramacionOrdenProduccionMain").data("kendoSpreadsheet");
																		spreadsheet.fromFile(blob);
																	})
																.catch(error => console.error("Error al cargar el archivo:", error));

															}
															
														});
					
													}

												}
											}
										]
									}

								]
							},
							{
								type: 'segment',
								class: 'fitted ' + ((!id) ? 'disabled': ''),
								content: [
									{
										type: 'expansion',
										id: 'expansionGuiaOrdenProduccionProducto',
										expansion: {
											disabled: (id) ? false : true,
											subtitle: 'Modificar',
											title: 'Modificar Datos de los Productos del Main',
										},
										content: [
											{
												type: 'select',
												id: 'selectProductosMain',
												name: '',
												select: {
													label: {
														content : 'Elegir Producto'
													},
													autoBind: false,
													dataTextField: 'ven_ord_prod_prodc_titulo',
													dataValueField: 'exp_prog_ord_prod_m_prodc_id',
													template: '<strong>#= art_codigo #</strong>: <span>#= ven_prod_titulo # # if(ven_prod_talla){ # - #= ven_prod_talla # # } #</span>',
													valueTemplate: '<strong>#= art_codigo #</strong>: <span>#= ven_prod_titulo # # if(ven_prod_talla){ # - #= ven_prod_talla # # } #</span>',
													dataSource: {
														transport: {
															read: {
																url: '/exportaciones/wsg/procesos-exportaciones/listado-datos'
															},
															parameterMap: function(options){
																let params = JSON.stringify($.makeArray(options));
																
																options = {};
																options.params = params;
																options.table = 'ExportacionesProgramacionOrdenProduccionMainProducto';
																options.joins = JSON.stringify({ programacion_orden_produccion_producto: true, orden_produccion_producto: true, archivo_producto: true, producto: true, articulo: true })
																
																return options;
															}
														},
														filter: [
															{ field: "ven_prog_ord_prod_prodc__edo_id", operator: "neq", value: {{ constant("ESTADO_ELIMINADO")}} }
														],
														pageSize: 20,
														schema: {
															model: {
																id: 'exp_prog_ord_prod_m_prodc_id',
																fields: {
																	ven_prog_ord_prod_prodc_id: { type: 'number', editable: false},
																	ven_prog_ord_prod_prodc__edo_id: { type: 'number' , editable: false },
																	ven_prog_ord_prod_prodc_cantidad: { type: 'string' },
																	art_codigo: { type: 'string' },
																	ven_prod_titulo: { type: 'string' },
																	ven_prod_talla: { type: 'string' },
																}
															}
														}
													},
													filter: 'contains',
													fillMode: 'flat',
													rounded: 'large',
													select: function(e){

														let modal = $("#ModalProgramacionOrdenProduccionMain");
														let form = modal.find("#formGuiaOrdenProduccionProducto").getKendoForm();

														let item = e.dataItem;

														if(item.exp_prog_ord_prod_m_prodc_id == ''){

															modal.find("#selectProductosMainCamposEditar").data("kendoMultiSelect").value([]);

															form.setOptions({
																buttonsTemplate: '',
																items: [],
																formData: {}
															});

															return false;

														}

														let data = form.options.formData;

														if(data.exp_prog_ord_prod_m_prodc_product_name) { data.exp_prog_ord_prod_m_prodc_product_name = item.exp_prog_ord_prod_m_prodc_product_name || item.ven_ord_prod_prodc_titulo || item.ven_prod_titulo_op; }
														if(data.exp_prog_ord_prod_m_prodc_secondary_description){ data.exp_prog_ord_prod_m_prodc_secondary_description = item.exp_prog_ord_prod_m_prodc_secondary_description || item.ven_ord_prod_prodc_descripcion || item.ven_prod_descripcion_op; }
														if(data.exp_prog_ord_prod_m_prodc_measure_unit){ data.exp_prog_ord_prod_m_prodc_measure_unit = item.exp_prog_ord_prod_m_prodc_measure_unit || item.ven_ord_prod_prodc_unidad_cantidad; }
														if(data.exp_prog_ord_prod_m_prodc_container_nro){ data.exp_prog_ord_prod_m_prodc_container_nro = item.exp_prog_ord_prod_m_prodc_container_nro || item.prod_prog_ord_prod_gui_fcl_xml; }
														if(data.exp_prog_ord_prod_m_prodc_seal_number){ data.exp_prog_ord_prod_m_prodc_seal_number = item.exp_prog_ord_prod_m_prodc_seal_number || item.prod_prog_ord_prod_gui_linea_xml; }
														if(data.exp_prog_ord_prod_m_prodc_qty_count){ data.exp_prog_ord_prod_m_prodc_qty_count = item.exp_prog_ord_prod_m_prodc_qty_count || item.prod_prog_ord_prod_gui_prodc_bultos_codigo; }
														if(data.exp_prog_ord_prod_m_prodc_net_weight){ data.exp_prog_ord_prod_m_prodc_net_weight = item.exp_prog_ord_prod_m_prodc_net_weight || item.prod_prog_ord_prod_gui_prodc_peso_codigo; }
														if(data.exp_prog_ord_prod_m_prodc_gross_weight){ data.exp_prog_ord_prod_m_prodc_gross_weight = item.exp_prog_ord_prod_m_prodc_gross_weight || item.prod_prog_ord_prod_gui_peso_bruto_xml; }
														if(data.exp_prog_ord_prod_m_prodc_unit_price){ data.exp_prog_ord_prod_m_prodc_unit_price = item.exp_prog_ord_prod_m_prodc_unit_price || item.ven_arc_prod_precio; }

														form.setOptions({
															formData: data
														});
														
													},
													deselect: function(e){

													}
												}
											},
											{
												type: 'divider',
												class: 'horizontal tiny',
											},
											{
												type: 'multiselect',
												id: 'selectProductosMainCamposEditar',
												name: '',
												multiselect: {
													label: {
														content : 'Elegir Campos a Editar del Producto Seleccionado'
													},
													autoBind: false,
													dataTextField: 'name',
													dataValueField: 'id',
													dataSource: {
														data: [
															{ id: 1, name: 'Product Name', field:  'exp_prog_ord_prod_m_prodc_product_name'},
															{ id: 2, name: 'Secondary Description', field: 'exp_prog_ord_prod_m_prodc_secondary_description', editor: 'Editor'},
															{ id: 3, name: 'Measure Unit', field: 'exp_prog_ord_prod_m_prodc_measure_unit'  },
															{ id: 4, name: 'Container No.', field: 'exp_prog_ord_prod_m_prodc_container_nro' },
															{ id: 5, name: 'Seal Number', field: 'exp_prog_ord_prod_m_prodc_seal_number'},
															{ id: 6, name: 'Qty Count', field: 'exp_prog_ord_prod_m_prodc_qty_count', editor: 'NumericTextBox'},
															{ id: 7, name: 'Net Weight', field: 'exp_prog_ord_prod_m_prodc_net_weight', editor: 'NumericTextBox'},
															{ id: 8, name: 'Gross Weight', field: 'exp_prog_ord_prod_m_prodc_gross_weight', editor: 'NumericTextBox'},
															{ id: 9, name: 'Unit Price', field: 'exp_prog_ord_prod_m_prodc_unit_price', editor: 'NumericTextBox'},
															{ id: 10, name: 'Amount', field: 'exp_prog_ord_prod_m_prodc_amount', editor: 'NumericTextBox'}
														],
													},
													filter: 'contains',
													fillMode: 'flat',
													rounded: 'large',
													select: function(e){

														let modal = $("#ModalProgramacionOrdenProduccionMain");

														let selectProducto = modal.find("#selectProductosMain").data("kendoDropDownList");

														if(!selectProducto.value()){

															e.preventDefault();

															console.log('Seleccionar el Producto');

															return false;
															
														}

														let datos = selectProducto.dataItem();

														datos.exp_prog_ord_prod_m_prodc_product_name = datos.exp_prog_ord_prod_m_prodc_product_name || datos.ven_ord_prod_prodc_titulo || datos.ven_prod_titulo_op;
														datos.exp_prog_ord_prod_m_prodc_secondary_description = datos.exp_prog_ord_prod_m_prodc_secondary_description || datos.ven_ord_prod_prodc_descripcion || datos.ven_prod_descripcion_op;
														datos.exp_prog_ord_prod_m_prodc_measure_unit = datos.exp_prog_ord_prod_m_prodc_measure_unit || datos.ven_ord_prod_prodc_unidad_cantidad;
														datos.exp_prog_ord_prod_m_prodc_container_nro = datos.exp_prog_ord_prod_m_prodc_container_nro || datos.prod_prog_ord_prod_gui_fcl_xml;
														datos.exp_prog_ord_prod_m_prodc_seal_number = datos.exp_prog_ord_prod_m_prodc_seal_number || datos.prod_prog_ord_prod_gui_linea_xml;
														datos.exp_prog_ord_prod_m_prodc_qty_count = datos.exp_prog_ord_prod_m_prodc_qty_count || datos.prod_prog_ord_prod_gui_prodc_bultos_codigo;
														datos.exp_prog_ord_prod_m_prodc_net_weight = datos.exp_prog_ord_prod_m_prodc_net_weight || datos.prod_prog_ord_prod_gui_prodc_peso_codigo;
														datos.exp_prog_ord_prod_m_prodc_gross_weight = datos.exp_prog_ord_prod_m_prodc_gross_weight || datos.prod_prog_ord_prod_gui_peso_bruto_xml;
														datos.exp_prog_ord_prod_m_prodc_unit_price = datos.exp_prog_ord_prod_m_prodc_unit_price || datos.ven_arc_prod_precio;

														let item = e.dataItem;

														let form = modal.find("#formGuiaOrdenProduccionProducto").getKendoForm();

														let items = form.options.items;

														let data = form.options.formData;

														let field = {
															field: item.field,
															label: item.name,
															editor: item.editor
														};

														switch(item.editor){
															case 'NumericTextBox':

																field.editorOptions = {
																		fillMode: 'outline',
																		placeholder: item.name
																	};

																break;
															case 'Editor':

																field.editorOptions = {
																		tools: [
																			[ "undo", "redo"],
																		],
																		placeholder: item.name
																	};

																break;
															default:

																field.editorOptions = {
																		fillMode: 'outline',
																		placeholder: item.name
																	};

																break;
														}

														items.push(field);

														form.setOptions({
															buttonsTemplate: items.length <= 0 ? '' : null,
															items: items,
															formData: items.length <= 0 ? {} : { ...form.options.formData, ...{ [item.field]: datos[item.field] }}
														});
														
													},
													deselect: function(e){

														let item = e.dataItem;

														let modal = $("#ModalProgramacionOrdenProduccionMain");

														let form = modal.find("#formGuiaOrdenProduccionProducto").getKendoForm();

														let items = form.options.items;

														delete form.options.formData[item.field];

														items = items.filter(i => i.field !== item.field);

														form.setOptions({
															buttonsTemplate: items.length <= 0 ? '' : null,
															items: items,
															formData: items.length <= 0 ? {} : form.options.formData
														});

													}
												}
											},
											{
												type: 'divider',
												class: 'horizontal tiny',
											},
											{
												type: 'kendoForm',
												id: 'formGuiaOrdenProduccionProducto',
												kendoForm: {
													//formData: datosDB,
													buttonsTemplate: '',
													submit: function(e){
														e.preventDefault();
													
														let uiModal = $("#ModalProgramacionOrdenProduccionMain");

														let selectProducto = uiModal.find("#selectProductosMain").data("kendoDropDownList");

														let selectValue = selectProducto.value();

														console.log(selectValue);

														if(!selectValue){

															console.log('Seleccionar el Producto');

															return false;
															
														}

														selectProducto.enable(false);

														uiModal.dimmer('show');

														$.ajax({
															method: 'post',
															url: 'exportaciones/wsg/procesos-exportaciones/registro-datos',
															data: {table: 'ExportacionesProgramacionOrdenProduccionMainProducto' , datos: JSON.stringify({ ...{ exp_prog_ord_prod_m_prodc_id: selectValue },...e.model}) } 
														}).done(function(jsn){

															uiModal.dimmer('hide');
															
															$.toast({
																class: (jsn.status == 1) ? 'error' : 'success',
																message: (jsn.status == 1) ? jsn.error : jsn.success,
																displayTime: 5000,
																showProgress: 'bottom',
																classProgress: 'black'
															});

															if(jsn.status == 2){

																let multiselect = uiModal.find("#selectProductosMainCamposEditar").data('kendoMultiSelect');

																selectProducto.select(null);

																multiselect.value([]);

																e.sender.setOptions({
																	items: [],
																	formData: {},
																	buttonsTemplate: ''
																});

																fetch("/exportaciones/wsg/procesos-exportaciones/point-excel-viewer?ProgramacionOrdenProduccionMain=" + jsn.exportacionesProgramacionOrdenProduccionMain)  // Asegúrate de que devuelve el archivo correctamente
																.then(response => {

																	if(response.status == 404){
																		return false;
																	}

																	return response.blob()
																})  // Convierte la respuesta en un Blob
																.then(blob => {

																	let spreadsheet = uiModal.find("#spreadsheetProgramacionOrdenProduccionMain").data("kendoSpreadsheet");
																		spreadsheet.fromFile(blob);
																	})
																.catch(error => console.error("Error al cargar el archivo:", error));

																selectProducto.dataSource.read().then(function(){

																	selectProducto.enable(true);
																
																});


															}
															
														});
					
													}

												}
											}
										]
									}
								]
							}
						]
					},
					{
						type: 'segment',
						class: 'blue '+ ((!id) ? 'disabled' : ''),
						style: 'height: calc(100% - 160px);',
						content: [
							{
								type: 'spreadsheet',
								id: 'spreadsheetProgramacionOrdenProduccionMain',
								spreadsheet: {
									sheetsbar: false,
									toolbar: {
										home: [
											'exportAs', 
											{
												type: "button",
												showText: "both",
												icon: "list-unordered-square",
												click: function() {

													modalBitacora(id);

												}
											},
											{
												type: "button",
												icon: "arrow-rotate-cw",
												click: function(){

													let uiModal = $("#ModalProgramacionOrdenProduccionMain");

													fetch("/exportaciones/wsg/procesos-exportaciones/point-excel-viewer?ProgramacionOrdenProduccionMain=" + id)  // Asegúrate de que devuelve el archivo correctamente
													.then(response => {

														if(response.status == 404){
															return false;
														}

														return response.blob()
													})  // Convierte la respuesta en un Blob
													.then(blob => {

														let spreadsheet = uiModal.find("#spreadsheetProgramacionOrdenProduccionMain").data("kendoSpreadsheet");
															spreadsheet.fromFile(blob);
														})
													.catch(error => console.error("Error al cargar el archivo:", error));													

												}
											},
										],
										insert: false,
										data: false
									}
								}
							}
						]
					}
                ],
				onShow: function(){

					let dimmerProgramacionOrdenProduccionMain = $(this).dimmer({
						dimmerName: 'dimmerProgramacionOrdenProduccionMain',
						displayLoader: true,
						loaderVariation: 'slow orange medium elastic',
						loaderText: 'cargando...'
					}).dimmer('show');

				},
				onVisible: function(){

					if(!id){

						$(this).dimmer('hide');

						let modalEstado = $.modal({
							autofocus: false,
							closable: true,
							blurring: true,
							inverted: true,
							allowMultiple: true,
							title: '<h1 class="ui icon huge header"><i class="yellow exclamation triangle icon"></i><div class="content">Main no Disponible<div class="sub header"><cite>El Área de Producción necesita finalizar el registro de las Guías para generar el Excel Maín.</cite></div></div</h1>',
							class: 'basic',
							classTitle: 'center aligned',
							classActions: 'center aligned',
							actions: [{
								text: 'Entendido',
								class: 'teal',
								icon: 'check',
							}],
							onHidden: function(){

								modalEstado.remove();

							}
							
						}).modal('show');

						return;

					}

					let uiModal = $("#ModalProgramacionOrdenProduccionMain");

					fetch("/exportaciones/wsg/procesos-exportaciones/point-excel-viewer?ProgramacionOrdenProduccionMain=" + id)  // Asegúrate de que devuelve el archivo correctamente
					.then(response => {

						if(response.status == 404){
							return false;
						}

						return response.blob()
					})  // Convierte la respuesta en un Blob
					.then(blob => {

						let spreadsheet = uiModal.find("#spreadsheetProgramacionOrdenProduccionMain").data("kendoSpreadsheet");
							spreadsheet.fromFile(blob);
						})
					.catch(error => console.error("Error al cargar el archivo:", error));

					let selectProductosMain = uiModal.find("#selectProductosMain").data("kendoDropDownList").dataSource._filter.filters = [
						{ field: "ven_prog_ord_prod_prodc__ven_prog_ord_prod_id", operator: "eq", value: datosDB.exp_prog_ord_prod_m__ven_prog_ord_prod_id},
						{ field: "ven_prog_ord_prod_prodc__edo_id", operator: "neq", value: {{ constant("ESTADO_ELIMINADO") }} },
					];

					let toolBar = uiModal.find('#toolbarGuia').data('kendoToolBar');

					toolBar.add(
						{
							type: "button", 
							id: 'btnFinalizar',
							text: "Finalizar", 
							hidden: !datosDB.exp_prog_ord_prod_m__edo_id || datosDB.exp_prog_ord_prod_m__edo_id == 6 ? true : false,
							click: function(){

								modalActualizarEstado({
									data: { id: datosDB.exp_prog_ord_prod_m_id, table: 'ExportacionesProgramacionOrdenProduccionMain', estado: 6},
									estado: { nombre: 'Finalizado', color: 'red'},
									success: function(jsn){

										toolBar.hide($("#btnFinalizar"));
										toolBar.show($("#btnRevisar"));

									}
								});

							}
						}
					);

					toolBar.add({ 
						type: "button", 
						id: 'btnRevisar',
						text: "Revisar", 
						hidden: !datosDB.exp_prog_ord_prod_m__edo_id || datosDB.exp_prog_ord_prod_m__edo_id == 1 ? true : false,
						click: function(){

							modalActualizarEstado({
								data: { id: datosDB.exp_prog_ord_prod_m_id, table: 'ExportacionesProgramacionOrdenProduccionMain', estado: 1},
								estado: { nombre: 'Revisado', color: 'olive'},
								success: function(jsn){

									toolBar.hide($("#btnRevisar"));
									toolBar.show($("#btnFinalizar"));

								}
							});

						}
					});

				},
				onHide: function(){

					$(this).find("#spreadsheetProgramacionOrdenProduccionMain").data('kendoSpreadsheet').destroy();

				},
				onHidden: function(){

					$(this).remove();

				}
            },
			data:{
				identificador: id,
				ajax: {
					url:  '/exportaciones/wsg/procesos-exportaciones/seleccionar-datos',
					data: { table: 'ExportacionesProgramacionOrdenProduccionMain', id : id, joins:JSON.stringify({ 
						programacion_orden_produccion: true,
						orden_produccion: true,
						archivo: true,
						incotermino: true,
						archivo_detalle: true,
						archivo_puerto_origen: true,
						archivo_puerto_descarga: true,
						archivo_empresa_comprador: true,
						exportaciones_agente: true,
						exportaciones_nave: true,
						exportaciones_paquete: true
						}) 
					},
					success: function(jsn){

						datosDB = {
							exp_prog_ord_prod_m_id: jsn.datos.exp_prog_ord_prod_m_id,
							exp_prog_ord_prod_m__ven_prog_ord_prod_id: jsn.datos.exp_prog_ord_prod_m__ven_prog_ord_prod_id,
							exp_prog_ord_prod_m__edo_id: jsn.datos.exp_prog_ord_prod_m__edo_id,
							exp_prog_ord_prod_m_shipper: jsn.datos.exp_prog_ord_prod_m_shipper || jsn.datos.ven_ord_prod_productor || jsn.datos.ven_arc_vendedor_nombre,
							exp_prog_ord_prod_m_customer: jsn.datos.exp_prog_ord_prod_m_customer || jsn.datos.ven_ord_prod_cliente || jsn.datos.ven_arc_comprador_nombre,
							exp_prog_ord_prod_m_numero_contrato: jsn.datos.exp_prog_ord_prod_m_numero_contrato || jsn.datos.ven_arc_numero + '-' + jsn.datos.ven_arc_contenedor,
							exp_prog_ord_prod_m_orden_embarque: jsn.datos.exp_prog_ord_prod_m_orden_embarque || jsn.datos.ven_arc_numero + '-' + jsn.datos.ven_arc_contenedor + ' / ' + (jsn.datos.ven_ord_prod_cliente || jsn.datos.ven_arc_comprador_nombre || jsn.datos.ven_emp_nombre_c || '----'),
							exp_prog_ord_prod_m_shipping_line: jsn.datos.exp_prog_ord_prod_m_shipping_line || jsn.datos.exp_nav_empresa,
							exp_prog_ord_prod_m_booking: jsn.datos.exp_prog_ord_prod_m_booking || jsn.datos.ven_prog_ord_prod_booking,
							exp_prog_ord_prod_m_vessel: jsn.datos.exp_prog_ord_prod_m_vessel || jsn.datos.exp_nav_barco,
							exp_prog_ord_prod_m_voyage: jsn.datos.exp_prog_ord_prod_m_voyage || jsn.datos.ven_prog_ord_prod_numero_viaje,
							exp_prog_ord_prod_m_date_shipment: jsn.datos.exp_prog_ord_prod_m_date_shipment || jsn.datos.ven_arc_fecha_envio,
							exp_prog_ord_prod_m_port_discharge: jsn.datos.exp_prog_ord_prod_m_port_discharge || jsn.datos.ven_prt_nombre_d + ', ' + jsn.datos.ven_prt_pais_d,
							exp_prog_ord_prod_m_eta_destino: jsn.datos.exp_prog_ord_prod_m_eta_destino || jsn.datos.ven_prog_ord_prod_eta_destino,
							exp_prog_ord_prod_m_AWB_OBL: jsn.datos.exp_prog_ord_prod_m_AWB_OBL,
							exp_prog_ord_prod_m_numero_invoice: jsn.datos.exp_prog_ord_prod_m_numero_invoice,
							exp_prog_ord_prod_m_date_invoice: jsn.datos.exp_prog_ord_prod_m_date_invoice || jsn.datos.ven_arc_fecha_archivo,
							exp_prog_ord_prod_m_price_terms: jsn.datos.exp_prog_ord_prod_m_price_terms || jsn.datos.ven_inc_descripcion,
							exp_prog_ord_prod_m_payment_terms: jsn.datos.exp_prog_ord_prod_m_payment_terms || jsn.datos.ven_det_descripcion,
							exp_prog_ord_prod_m_type_packaging: jsn.datos.exp_prog_ord_prod_m_type_packaging || jsn.datos.exp_pqt_descripcion
						}

						//console.log(datosDB);

					}
				}
			}
        });



	}

	function modalAccionesProgramacion(id){

		var toast = $.toast();

		let modalAccionesProgramacion = $.modal({
			title: '<h4 class="ui header"><i class="settings icon"></i><div class="content">Movimientos Programación<div class="sub header">Detalles de las acciones realizadas en el Módulo de Programación</div></div></h4>',
			closable: false,
			closeIcon: true,
			autofocus: false,
			blurring: true,
			allowMultiple: false,
			class: 'fullscreen',
			content: '<div id="ListadoAccionProgramacion" class=""></div>',
			context: $("#ContenedorPrincipalExportacionesProgramacion").parent().parent(),
			classContent: 'scrolling',
			onShow: function(){

				$(this).css('max-height', '100%');
				$(this).find('.content').css('max-height', 'calc(90vh - 10rem)');
				$(this).find('.content.scrolling').css('height', 'calc(90vh - 10rem)');
				$(this).find('.content').css('max-width', 'unset');

				let dimmerAccionesProgramacion = $(this).dimmer({
					dimmerName: 'dimmerAccionesProgramacion',
					displayLoader: true,
					loaderVariation: 'slow orange medium elastic',
					loaderText: 'cargando...'
				}).dimmer('show');

				TableKendo({
					variable: 'ProgramacionAccion',
					input: $(this).find("#ListadoAccionProgramacion"),
					height: "calc(100%)",
					url: '/ventas/wsg/procesos-venta/listado-datos',
					template: '<div class="ui toggle checkbox"><input type="checkbox" id="checkAuto"><label>Automatico</label></div>',
					parameterMap: function(options){
						
						let params = JSON.stringify($.makeArray(options));
						
						options = {};
						options.params = params;
						options.table = 'ProgramacionAccion';
						options.joins = JSON.stringify({
							persona: true,
							empresa: true,
							localidad: true,
							programacion: true,
							programacion_orden_produccion: true,
							orden_produccion: true,
							archivo: true,
							programacion_orden_produccion_producto: true,
							orden_produccion_producto: true,
							producto: true

						});
						
						return options;
					},
					fields: {
						id: 'ven_prog_acc_id',
						fields: {
							// ven_prog_semana: { type: 'number', editable: false },
							// ven_prog_semana_inicio: { type:  'date', editable: false },
							// ven_prog_semana_final: { type: 'date', editable: false }
						}
					},
					columns: [
						{
							title: "Listado Acción Programación",
							headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Acción Programación</div>',
							headerAttributes: { style: "background: white; text-align: center; color: blue;"},
							//sticky: true, stickable: true,
							columns: [
								{
									field: 'prs_nombres', title: 'Usuario', width: 150, attributes:{ style: "text-align: center;" },
									headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Usuario</div>',
									hidden: false, sortable: false, filterable: true
								},
								{
									field: 'loc_nombre', title: 'Localidad', width: 100, attributes:{ style: "text-align: center;" },
									headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Localidad</div>',
									hidden: false, sortable: false, filterable: true
								},
								{
									field: 'emp_nombre', title: 'Empresa', width: 150, attributes:{ style: "text-align: center;" },
									headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Empresa</div>',
									hidden: false, sortable: false, filterable: true
								},
								{
									field: 'ven_prog_semana', title: 'Programación', width: 200, attributes:{ style: "text-align: center;" },
									headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Semana | Programación</div>',
									//template: '<div class="ui teal basic icon label" ><i class="eye icon"></i>Ver</div>',
									template: '<a class="ui basic teal label icon" data-content="Ver Programación" data-variation="tiny teal basic" data-position="top right" onclick="modalProgramacion(#= ven_prog_acc__ven_prog_id #);">#= ven_prog_semana #<div class="detail inverted"><i class="eye icon"></i>Ver</div></a>',
									hidden: false, sortable: false, filterable: true
								},
								{
									field: 'ven_arc_numero', title: 'Orden Programación', width: 150, attributes:{ style: "text-align: center;" },
									headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Orden Producción</div>',
									template: function(dataItem){

										let numero = (dataItem.ven_arc_numero) ? dataItem.ven_arc_numero + '-' + dataItem.ven_arc_contenedor : '';

										return numero;

									},
									hidden: false, sortable: false, filterable: true
								},
								{
									field: '', title: 'Orden Programación Producto', width: 200, attributes:{ style: "text-align: center;" },
									headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Orden Producción Producto</div>',
									template: function(dataItem){

										let title = dataItem.ven_ord_prod_prodc_titulo || dataItem.ven_prod_titulo || '';

										return title;

									},
									hidden: false, sortable: false, filterable: true
								},
								{
									field: "", title: 'Accion', width: 100, attributes:{ style: "text-align: center;" },
									headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Acción</div>',
									template: '<div class="ui #= edo_color # label">#= edo_nombre #</div>',
									hidden: false, sortable: false, filterable: true
								},
								// {
								// 	field: "ven_prog_semana_inicio", title: 'Destino', width: 300, attributes:{ style: "text-align: center;" },
								// 	headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Fecha Semana Inicio</div>',
								// 	hidden: false, sortable: false, filterable: true, format: "{0:D}"
								// },
								// {
								// 	field: "ven_prog_semana_final", title: 'Destino', width: 300, attributes:{ style: "text-align: center;" },
								// 	headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Fecha Semana Final</div>',
								// 	hidden: false, sortable: false, filterable: true, format: "{0:D}"
								// },
								// {
								// 	field: "", title: 'Revisión', width: 150, attributes:{ style: "text-align: center;" },
								// 	headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Revisión</div>',
								// 	template: '<div class="ui label small # if(ven_prog_v_orden.split(",").at(-1) == 0) { # orange "> Original # } else {  # green"> Revisión #= ven_prog_v_orden.split(",").at(-1) # # } # </div>',
								// 	hidden: false, sortable: false, filterable: true
								// },
								
							]
							
						}
					],
					dataBound: function (e) {
						UpdateMDL();

						$('.label.icon').popup();
						
					}
					
				});

				var interval = false;

				function toastMensaje(){

					if(interval == false){
						return false;
					}

					toast = $.toast({
						position: 'top attached',
						message: '<div>',
						opacity: 0,
						progressUp: true,
						showProgress: 'top',
						classProgress: 'olive',
						displayTime: 60000,
						pauseOnHover: false,
						closeOnClick: false,
						transition: {
							showMethod   : 'fade',
							showDuration : 0,
							hideMethod   : 'scale',
							hideDuration : 50,
							closeEasing  : 'easeOutCubic',
							closeDuration: 50,
						},
						onHidden: function(){

							modalAccionesProgramacion.find("#ListadoAccionProgramacion").data('kendoGrid').dataSource.read().then(function(){

								toastMensaje();

							});

						}
					});

				}

				$(this).find("#checkAuto").off('input').on("input", function (){

					if($(this).is(':checked')){

						interval = true;

						toastMensaje();

					}else{
						
						interval = false;

						toast.toast('close');
					}

				});

			},
			onVisible: function(){

				modalAccionesProgramacion.dimmer('hide');

			},
			onHide: function(){

				toast.toast('destroy');
				modalAccionesProgramacion.find("#ListadoAccionProgramacion").data('kendoGrid').destroy();

			},
			onHidden: function(){

				modalAccionesProgramacion.remove();

			}
		}).modal('show');

	}

	function modalBitacora(id){

		$.flyout({
			debug: false,
			verbose: true,
			autoShow: true,
			title: 'Bitacora',
			class: 'wide',
			closeIcon: true,
			classContent: 'scrolling',
			content: '<div id="TimelineExportaciones"></div>',
			onShow: function(){

				kendoTimelineNuevo({
					input: $(this).find("#TimelineExportaciones"),
					timeline: {
						dataSource: {
							transport: {
								read: {
									url: '/ventas/wsg/procesos-venta/listado-datos'
								},
								parameterMap: function(options){
									let params = JSON.stringify($.makeArray(options));
									
									options = {};
									options.table = 'ProgramacionAccion';
									options.joins =  JSON.stringify({ persona: true, programacion_accion: true});
									options.programacion = id;
									
									return options;
								}
							},
							schema: {
								model: {
									id: 'ven_prog_acc_id',
									fields: {
										ven_prog_acc_fecha_created_: { type: "date" }
									}
								}
							}
						},
						dataTitleField: "ven_prog_acc_id",
						dataDateField: "ven_prog_acc_fecha_created_",
						eventTemplate: function(e){

							let dataItem = e.data;

							let title = '';
							let campos = [];

							if(dataItem.ven_prog_acc__ven_prog_id){
								
								title = 'Programación'; 
								campos = ['Fecha', 'Semana','Fecha Inicio', 'Fecha Final', 'Estado'];

							}

							if(dataItem.ven_prog_acc__ven_prog_ord_prod_id){
								title = 'Orden Producción';
								campos = ['Contenedor', 'Localidad Llenado', 'Peso Bruto', 'Observacion Venta', 'Estado', // Ventas
										  'Nave', 'Booking', 'Numero Viaje', 'ST', 'Plazo Cancelacion', 'Cargar Desde', 'Cargar Hasta', 'ETA Paita', 'ETA Destino', 'Agente', 'Retiro CNTR', 'Ingreso CNTR', 'Paquete', 'Observacion Exportacion', 'Instrucción Embarque', 'Descripción', 'Peso Neto', 'Congelado', 'Consumo Humano']; // Exportaciones
							}

							if(dataItem.ven_prog_acc__ven_prog_ord_prod_prodc_id){
								title = 'Orden Producción Producto';
								campos = ['Cantidad', 'Precio Unitario', 'Divider', 'Bulto', 'Estado'];
							}

							let header = '<div class="ui small circular steps k-card-header" style="margin: 0;"><div class="link step" style="width: 100%; text-align: center;"><div class="content"><div class="title">';
							
							header += title + '<span class="ui '+ dataItem.edo_color+' text"> '+ dataItem.edo_nombre+'</span>';

							header += '</div><div class="description">Realizado por: '+ dataItem.prs_nombres+' '+ dataItem.prs_apellido_paterno+'</div></div></div></div>';

							let body = '<div class="k-card-body"><ol class="ui list">';

							$.each(dataItem.ven_prog_acc_json_data, function(key, value){

								if (campos.includes(key)) {

									if(!dataItem.ven_prog_acc_json_data_out  || value != dataItem.ven_prog_acc_json_data_out[key]){

										body += ' <li value="*">'+ key +' : <span class="ui green text">'+ (value || '----') +'</span></li>';
									}else{

										body += ' <li value="*">'+ key +' : '+ (value || '----') +'</li>';

									}

								}

							});

							body += '</div></div>';
	
							return header + body;
						},
						orientation: "vertical",
						groupDateFormat: "MMMM yyyy",
						dateFormat: "dd/MMMM H:mm:ss",
						collapsibleEvents: true,
						eventWidth: '100%',
						dataBound: function(e){
						
							e.sender._eventsList.find('li').first().find('span').text('Movimientos');
							
						}

					}
				})

			},
			onHide: function(){

				$(this).find("#TimelineExportaciones").data('kendoTimeline').destroy();

			},
			onHidden: function(){
				
				$(this).remove();
			}
		});

	}


	//---------------------------------------------------------------

	// function modalRootPane(){

	// 	let ModalRoot = modalRegistro({
    //         modal: {
	// 			id: 'ModalRoot',
    //             title: {
    //                 icon: 'file excel',
    //                 content: 'Prueba de Root'
    //             },
	// 			blurring: true,
	// 			closable: true,
	// 			detachable: false,
	// 			closeIcon: false,
	// 			class: 'fullscreen',
	// 			//context: $("#ContenedorPrincipalExportacionesProgramacion").parent().parent().parent(),
	// 			classContent: 'scrolling',
	// 			allowMultiple: true,
	// 			styles: function(modal){

	// 				// modal.css('height', '90%');
	// 				// modal.find('.content').css('height', 'calc(100% - 75px)');
	// 				// modal.find('.content').css('max-height', '100%');

	// 			},
    //             content: [
	// 				{
	// 					type: 'DockManager',
	// 					id: 'DockManagerPrueba',
	// 					dockManager: {
	// 						rootPane: {
	// 							type: 'split',
	// 							id: "rootPaneId",
	// 							panes: [
	// 								{
	// 									type: 'content',
	// 									title: 'Contenido 1',
	// 									content: 'Descripción del contenido Numero 1'
	// 								},
	// 								{
	// 									type: 'content',
	// 									title: 'Contenido 2',
	// 									content: 'Descripción del contenido Numero 2'
	// 								}

	// 							]
	// 						}
	// 					}
	// 				}
    //             ],
	// 			onShow: function(){

	// 				let dimeRoot = $(this).dimmer({
	// 					dimmerName: 'dimeRoot',
	// 					displayLoader: true,
	// 					loaderVariation: 'slow orange medium elastic',
	// 					loaderText: 'cargando...'
	// 				}).dimmer('show');

	// 			},
	// 			onVisible: function(){

	// 				if(!id){

	// 					$(this).dimmer('hide');

	// 					return;

	// 				}


	// 			},
	// 			onHide: function(){

	// 			},
	// 			onHidden: function(){

	// 				$(this).remove();

	// 			}
    //         }
    //     });

	// }

	//---------------------------------------------------------------
	

	//--------------------------------------------------------//

	function modalRegistroNave(id){

		let modalNave = modalRegistro({
            modal: {
				id: 'modalNave',
                title: {
                    icon: 'ship',
                    content: 'Registro Nave'
                },
				blurring: true,
				closable: true,
				classContent: 'scrolling',
                content: [
                    {
                        type: 'form',
                        id: 'formRegistroNave',
                        fields: [
                            {
                                type: 'hidden',
                                name: 'exp_nav_id',
                                validation: {
                                    optional: true,
                                    rules: [
                                        { type: 'integer' }
                                    ]
                                }
                            },
							{
								type: 'fields',
								count: 'two',
								fields: [
									{
										type: 'textbox',
										name: 'exp_nav_empresa',
										textbox: {
											fillMode: 'outline',
											label: {
												content: 'Naviera - Empresa'
											},
											placeholder: 'Naviera - Empresa',
										},
										validation: {
											rules: [
												{ type: 'empty' },
												{ type: 'maxLength[200]' }
											]
										}

									},
									{
										type: 'textbox',
										name: 'exp_nav_barco',
										textbox: {
											fillMode: 'outline',
											label: {
												content: 'Nave - Barco'
											},
											placeholder: 'Nave - Barco',
										},
										validation: {
											rules: [
												{ type: 'empty' },
												{ type: 'maxLength[200]' }
											]
										}

									}
								]
							}
                        ],
                        formValidation:{
                            closeModal: true,
							clearFields: true,
                            ajax:{
                                url:  '/exportaciones/wsg/procesos-exportaciones/registro-datos',
                                data: { table: 'ExportacionesNave' },
								success: function(){

									$("#ListadoNave").data("kendoGrid").dataSource.read();

								}
                            }
                        }
                    }
                ],
				onShow: function(){

					let dimmerNave = $(this).dimmer({
						dimmerName: 'dimmerNave',
						displayLoader: true,
						loaderVariation: 'slow orange medium elastic',
						loaderText: 'cargando...'
					}).dimmer('show');

				},
				onVisible: function(){

					if(!id){

						$(this).dimmer('hide');

						return;

					}

				},
				onHide: function(){

				},
				onHidden: function(){

					$(this).remove();

				}
            },
			data:{
				identificador: id,
				ajax: {
					url:  '/exportaciones/wsg/procesos-exportaciones/seleccionar-datos',
					data: { table: 'ExportacionesNave', id : id}
				}
			}
        });

	}

	function modalRegistroST(id){

		let modalST = modalRegistro({
            modal: {
				id: 'modalST',
                title: {
                    icon: 'ship',
                    content: 'Registro ST'
                },
				blurring: true,
				closable: true,
				classContent: 'scrolling',
                content: [
                    {
                        type: 'form',
                        id: 'formRegistroST',
                        fields: [
                            {
                                type: 'hidden',
                                name: 'exp_st_id',
                                validation: {
                                    optional: true,
                                    rules: [
                                        { type: 'integer' }
                                    ]
                                }
                            },
							{
								type: 'textbox',
								name: 'exp_st_descripcion',
								textbox: {
									fillMode: 'outline',
									label: {
										content: 'ST - Descripción'
									},
									placeholder: 'ST - Descripción',
								},
								validation: {
									rules: [
										{ type: 'empty' },
										{ type: 'maxLength[200]' }
									]
								}

							}
                        ],
                        formValidation:{
                            closeModal: true,
							clearFields: true,
                            ajax:{
                                url:  '/exportaciones/wsg/procesos-exportaciones/registro-datos',
                                data: { table: 'ExportacionesST' },
								success: function(){

									$("#ListadoST").data("kendoGrid").dataSource.read();

								}
                            }
                        }
                    }
                ],
				onShow: function(){

					let dimmerST = $(this).dimmer({
						dimmerName: 'dimmerST',
						displayLoader: true,
						loaderVariation: 'slow orange medium elastic',
						loaderText: 'cargando...'
					}).dimmer('show');

				},
				onVisible: function(){

					if(!id){

						$(this).dimmer('hide');

						return;

					}

				},
				onHide: function(){

				},
				onHidden: function(){

					$(this).remove();

				}
            },
			data:{
				identificador: id,
				ajax: {
					url:  '/exportaciones/wsg/procesos-exportaciones/seleccionar-datos',
					data: { table: 'ExportacionesST', id : id}
				}
			}
        });

	}

	function modalRegistroAgente(id){

		let modalAgente = modalRegistro({
            modal: {
				id: 'modalAgente',
                title: {
                    icon: 'ship',
                    content: 'Registro Agente'
                },
				blurring: true,
				closable: true,
				classContent: 'scrolling',
                content: [
                    {
                        type: 'form',
                        id: 'formRegistroAgente',
                        fields: [
                            {
                                type: 'hidden',
                                name: 'exp_agn_id',
                                validation: {
                                    optional: true,
                                    rules: [
                                        { type: 'integer' }
                                    ]
                                }
                            },
							{
								type: 'fields',
								count: 'two',
								fields: [
									{
										type: 'textbox',
										name: 'exp_agn_nombre',
										textbox: {
											fillMode: 'outline',
											label: {
												content: 'Agente - Nombre'
											},
											placeholder: 'Agente - Nombre',
										},
										validation: {
											rules: [
												{ type: 'empty' },
												{ type: 'maxLength[200]' }
											]
										}

									},
									{
										type: 'textbox',
										name: 'exp_agn_descripcion',
										textbox: {
											fillMode: 'outline',
											label: {
												content: 'Agente - Descripción'
											},
											placeholder: 'Agente - Descripción',
										},
										validation: {
											rules: [
												{ type: 'empty' },
												{ type: 'maxLength[200]' }
											]
										}
									}
								]
							}
                        ],
                        formValidation:{
                            closeModal: true,
							clearFields: true,
                            ajax:{
                                url:  '/exportaciones/wsg/procesos-exportaciones/registro-datos',
                                data: { table: 'ExportacionesAgente' },
								success: function(){

									$("#ListadoAgente").data("kendoGrid").dataSource.read();

								}
                            }
                        }
                    }
                ],
				onShow: function(){

					let dimmerAgente = $(this).dimmer({
						dimmerName: 'dimmerAgente',
						displayLoader: true,
						loaderVariation: 'slow orange medium elastic',
						loaderText: 'cargando...'
					}).dimmer('show');

				},
				onVisible: function(){

					if(!id){

						$(this).dimmer('hide');

						return;

					}

				},
				onHide: function(){

				},
				onHidden: function(){

					$(this).remove();

				}
            },
			data:{
				identificador: id,
				ajax: {
					url:  '/exportaciones/wsg/procesos-exportaciones/seleccionar-datos',
					data: { table: 'ExportacionesAgente', id : id}
				}
			}
        });

	}

	function modalRegistroCNTR(id){

		let modalCNTR = modalRegistro({
            modal: {
				id: 'modalCNTR',
                title: {
                    icon: 'ship',
                    content: 'Registro CNTR'
                },
				blurring: true,
				closable: true,
				classContent: 'scrolling',
                content: [
                    {
                        type: 'form',
                        id: 'formRegistroCNTR',
                        fields: [
                            {
                                type: 'hidden',
                                name: 'exp_cntr_id',
                                validation: {
                                    optional: true,
                                    rules: [
                                        { type: 'integer' }
                                    ]
                                }
                            },
							{
								type: 'textbox',
								name: 'exp_cntr_descripcion',
								textbox: {
									fillMode: 'outline',
									label: {
										content: 'CNTR - Descripción'
									},
									placeholder: 'CNTR - Descripción',
								},
								validation: {
									rules: [
										{ type: 'empty' },
										{ type: 'maxLength[200]' }
									]
								}

							}
                        ],
                        formValidation:{
                            closeModal: true,
							clearFields: true,
                            ajax:{
                                url:  '/exportaciones/wsg/procesos-exportaciones/registro-datos',
                                data: { table: 'ExportacionesCNTR' },
								success: function(){

									$("#ListadoCNTR").data("kendoGrid").dataSource.read();

								}
                            }
                        }
                    }
                ],
				onShow: function(){

					let dimmerCNTR = $(this).dimmer({
						dimmerName: 'dimmerCNTR',
						displayLoader: true,
						loaderVariation: 'slow orange medium elastic',
						loaderText: 'cargando...'
					}).dimmer('show');

				},
				onVisible: function(){

					if(!id){

						$(this).dimmer('hide');

						return;

					}

				},
				onHide: function(){

				},
				onHidden: function(){

					$(this).remove();

				}
            },
			data:{
				identificador: id,
				ajax: {
					url:  '/exportaciones/wsg/procesos-exportaciones/seleccionar-datos',
					data: { table: 'ExportacionesCNTR', id : id}
				}
			}
        });

	}

	function modalRegistroPaquete(id){

		let modalPaquete = modalRegistro({
            modal: {
				id: 'modalPaquete',
                title: {
                    icon: 'ship',
                    content: 'Registro Paquete'
                },
				blurring: true,
				closable: true,
				classContent: 'scrolling',
                content: [
                    {
                        type: 'form',
                        id: 'formRegistroPaquete',
                        fields: [
                            {
                                type: 'hidden',
                                name: 'exp_pqt_id',
                                validation: {
                                    optional: true,
                                    rules: [
                                        { type: 'integer' }
                                    ]
                                }
                            },
							{
								type: 'textbox',
								name: 'exp_pqt_descripcion',
								textbox: {
									fillMode: 'outline',
									label: {
										content: 'Paquete - Descripción'
									},
									placeholder: 'Paquete - Descripción',
								},
								validation: {
									rules: [
										{ type: 'empty' },
										{ type: 'maxLength[200]' }
									]
								}

							}
                        ],
                        formValidation:{
                            closeModal: true,
							clearFields: true,
                            ajax:{
                                url:  '/exportaciones/wsg/procesos-exportaciones/registro-datos',
                                data: { table: 'ExportacionesPaquete' },
								success: function(){

									$("#ListadoPaquete").data("kendoGrid").dataSource.read();

								}
                            }
                        }
                    }
                ],
				onShow: function(){

					let dimmerPaquete = $(this).dimmer({
						dimmerName: 'dimmerPaquete',
						displayLoader: true,
						loaderVariation: 'slow orange medium elastic',
						loaderText: 'cargando...'
					}).dimmer('show');

				},
				onVisible: function(){

					if(!id){

						$(this).dimmer('hide');

						return;

					}

				},
				onHide: function(){

				},
				onHidden: function(){

					$(this).remove();

				}
            },
			data:{
				identificador: id,
				ajax: {
					url:  '/exportaciones/wsg/procesos-exportaciones/seleccionar-datos',
					data: { table: 'ExportacionesPaquete', id : id}
				}
			}
        });

	}

	//--------------------------------------------------------//

    //--------- funciones para generar componentes de fomantic y kendo jquery ------------//
	
	function ExcelKendoGrid(variable){
		
		$("#Listado"+variable).data("kendoGrid").saveAsExcel();
		
	} // Kendo Ui - Jquery
	
	function TableKendo(data){
		
		if ($("#Listado"+data.variable).data("kendoGrid")) {
			console.log('Ya existe el Kendo Grid '+ data.variable);
			return false;
			
		}
		
		kendo.culture("es-PE");
		
		data.input.kendoGrid({
			autoBind: (data.autoBind !== '') ? data.autoBind : true,
			toolbar: (data.template) ? [{ template: data.template }] : '',
			excel: {
				allPages: true,
				filterable: true,
				filename: "Name.xlsx" 
				
			},
			excelExport: function(e) {
				var sheet = e.workbook.sheets[0];
				sheet.title = 'Registros '+data.variable;
				
			},
			dataSource: new kendo.data.DataSource({
				transport: {
					read: {
						url: data.url,
						dataType: "jsonp",
						type:'post'
						
					},
					parameterMap: data.parameterMap
				},
				pageSize: 50,//100
				serverPaging: true,
				serverFiltering: true,
				serverSorting: true,
				schema: {
					data: 'data',
					total: 'count',
					model: data.fields
				},
			}),
			detailInit: (data.detailInit) ? data.detailInit : '',
			columns: data.columns,
			height: data.height,
			filterable: {
				messages: {
					info: "Filtrar Lista:", // sets the text on top of the Filter menu
					filter: "Filtrar", // sets the text for the "Filter" button
					clear: "Limpiar", // sets the text for the "Clear" button
					isTrue: "custom is true", // sets the text for "isTrue" radio button
					isFalse: "custom is false", // sets the text for "isFalse" radio button
					and: "Y",
					or: "O"
					
				},
				operators: {
					string: {
						eq: "Igual a",
						neq: "No es igual a",
						startswith: "Empieza con",
						contains: "Contiene",
						endswith: "Termina con",
						isempty: "Vacio",
						isnotempty: "No Vacio"
						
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
			groupable: (data.groupable) ? { messages: { empty: "Arrastre o Seleccione" } } : false,
			scrollable: {
				endless: true
			},
			sortable: {
				mode: "multiple",
				allowUnsort: true
			},
			pageable: {
				refresh: true,
				previousNext: false,
				numeric: false,
				messages: {
					//display: '<div class="ui basic teal label">Listando {0}-{1} de {2} registros</div>',
                    display: '<div class="ui basic teal label">Listando {1} registros</div>',
					empty: '<div class="ui basic red label">No se encontraron registros</div>'	
				},
                responsive: false
			},
			columnMenu: {
				autoSize: true,
				componentType: "modern",
				messages: {
					columns: "Elegir Columnas",
					filter: "Filtros",
					apply: "Aplicar",
					reset: "Limpiar",
					sortAscending: "Orden Ascendente (asc)",
					sortDescending: "Orden Descendente (desc)",
					and: "Y",
					or: "O"
					
				}
				
			},
			reorderable: (data.reorderable) ?  { rows : { clickMoveClick: true } } : false,
			rowReorder: function(e) {

				$.toast({
					message: 'Reordenaste una fila',
					class : 'teal',
					className: {
						toast: 'ui message'
					}
				});
			
			},
			dataBound: data.dataBound
			
		}).data("kendoGrid");
		
		data.input.find('table').css('min-width', '100%');
		data.input.find('.k-toolbar-item').css('width', '100%');
		
	} // Kendo Ui - Jquery

	function detailInitTableKendo(e, data){

		$("<div/>").appendTo(e.detailCell).kendoGrid({
			toolbar: (data.template) ? [{ template: data.template }] : '',
			dataSource: new kendo.data.DataSource({
				transport: {
					read: {
						url: data.url,
						dataType: "jsonp",
						type:'post'
						
					},
					parameterMap: data.parameterMap
				},
				pageSize: 50,//100
				serverPaging: true,
				serverFiltering: true,
				serverSorting: true,
				filter: data.filter,
				schema: {
					data: 'data',
					total: 'count',
					model: data.fields
					
				}
			}),
			//detailInit: (data.detailInit) ? function(e){ detailInitTableKendo(e, data.detailInit)} : '',
			filterable: true,
			detailInit: (data.detailInit) ? data.detailInit : '',
			scrollable: {
				endless: true
			},
			sortable: {
				mode: "multiple",
				allowUnsort: true
			},
			columnMenu: {
				autoSize: true,
				componentType: "modern",
				messages: {
					columns: "Elegir Columnas",
					filter: "Filtros",
					apply: "Aplicar",
					reset: "Limpiar",
					sortAscending: "Orden Ascendente (asc)",
					sortDescending: "Orden Descendente (desc)",
					and: "Y",
					or: "O"
				}
			},
			autoBind: true,
			pageable: {
				refresh: true,
				previousNext: false,
				numeric: false,
				messages: {
					display: '<div class="ui basic teal label">Listando {0}-{1} de {2} registros</div>',
					empty: '<div class="ui basic red label">No se encontraron registros</div>'
					
				}
			},
			height: (data.height) ? data.height : 500,
			columns: data.columns,
			dataBound: data.dataBound,
			dataBinding: data.dataBinding
		});

		//console.log(e.detailCell.find('table'));

		e.detailCell.find('table').css('min-width', '100%');
		e.detailCell.find('.k-toolbar-item').css('width', '100%');
	} // Kendo Ui - Jquery

    function KendoSpreadsheet(data){

		if ($("#Listado"+data.variable).data("kendoGrid")) {
			console.log('Ya existe el Kendo Spreadsheet '+ data.variable);
			return false;
			
		}

		data.input.kendoSpreadsheet({
			sheetsbar: false,
			columnWidth: 150,
			toolbar: {
				home: ['exportAs'],
				insert: false,
				data: false
			},
			tools: [
				{name: 'Export', tooltip: 'Descargar' }
			]
		}).data("kendoSpreadsheet");

		data.input.css('width', '100%');
		data.input.find('.k-spreadsheet-quick-access-toolbar').css('display', 'none');
		data.input.find('.k-tabstrip .k-tabstrip-items-wrapper .k-tabstrip-items.k-reset').css('display', 'none');

		//data.input.find('table').css('min-width', '100%');
		//data.input.find('.k-spreadsheet').css('width', '100%');

	} // Kendo Ui - Jquery

	function kendoDropDownList(objeto){
		
		if (objeto.input.data("kendoDropDownList")) {
			console.log('Ya existe el kendoDropDownList '+ objeto.input.attr('id'));
			return false;
		}
		
		objeto.input.kendoDropDownList({
			autoClose: false,
			enable: (objeto.enable) ? objeto.enable : true ,
			filter: "contains",
			fillMode: "flat",
			rounded: "large",
            autoBind: (objeto.autoBind) ? objeto.autoBind : false,
            noDataTemplate: '<div class="ui mini basic red label center aligned">Sin Datos</div>',
			optionLabelTemplate: '<div class="ui mini basic blue label fluid center aligned">'+objeto.option+'</div>',
			dataTextField: objeto.text,
			dataValueField: objeto.value,
			height: 400,
			template: (objeto.template) ? objeto.template : '',
			valueTemplate: (objeto.valueTemplate) ? objeto.valueTemplate : '',
            value: (objeto.val) ? objeto.val : 0,
			index: (objeto.index) ? objeto.index : 0,
			dataSource: 
			(objeto.dataSource) ? 
				objeto.dataSource 
			: 
			{ transport: 
				{ read: { 
					url: objeto.url, 
					dataType: "jsonp",
					type:'post'
                    }, 
					parameterMap: objeto.parameterMap
				}, 
				pageSize: 20, 
				serverPaging: true,
				serverFiltering: true,
				serverSorting: true,
                schema: {
					data: 'data',
					total: 'count',
					model: objeto.fields
				}
			},
			label: (objeto.label) ? { content: objeto.label } : false,
			change: objeto.change,
			optionLabel: objeto.option,
			select: objeto.select,
			deselect: objeto.deselect,
			close: objeto.close
		});
		
		objeto.input.data("kendoDropDownList").wrapper.css('margin', 0);
	} // Kendo Ui - Jquery

	function InputDateTime(data){
		
		data.input.calendar({
			initialDate: data.setDate,
			today: (data.today) ? data.today : false,
			context: (data.context) ? data.context : false,
			on: (data.on) ? data.on : "click",
			formatter: {
				date: data.formarter
			},
			text: {
				days: ['D', 'L', 'M', 'M', 'J', 'V', 'S'],
				dayNamesShort: ['Dom', 'Lun', 'Mar', 'Mie', 'Jue', 'Vie', 'Sab'],
				dayNames: ['Domingo', 'Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado'],
				months: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
				monthsShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
				today: 'Today',
				now: 'Now',
				am: 'AM',
				pm: 'PM',
				today: 'Hoy'
			},
			minDate: data.date,
			endCalendar: data.endCalendar,
			startCalendar: data.startCalendar,
			popupOptions: {
				position: 'left center',
				lastResort: 'left center',
				prefer: 'opposite',
				//hideOnScroll: false
			},
			type: data.type,
			onSelect: data.onSelect,
			onChange: data.onChange,
			onShow: data.onShow,
			onVisible: data.onVisible,
			onHide: data.onHide,
			onHidden: data.onHidden,
			onBeforeChange: data.onBeforeChange,
			eventDates: data.eventDates,
			eventClass: data.eventClass,
			multiMonth: (data.multiMonth) ? data.multiMonth : 1
		});
	} // Fomantic Ui - Semantic

	function kendoDatePicker(objeto){

		if (objeto.input.data("kendoDatePicker")) {
			console.log('Ya existe el kendoDatePicker '+ objeto.input.attr('id'));
			return false;
		}

		objeto.input.kendoDatePicker({
			 fillMode: "flat",
			 componentType: "modern",
			 label: (objeto.label) ? { content: objeto.label } : false,
			 dateInput: (objeto.dateInput) || false,
			 format: (objeto.format) || '',
			 parseFormats: [objeto.format],
			 messages: {
				today: 'hoy',
				dateInput:{
					year: "año",
					month: "mes",
					day: "día",
					weekday: "día de la semana",
					hour: "horas",
					minute: "minutos",
					second: "segundos",
					dayperiod: "AM/PM"
				}
			 }
		});


	}


    //------------- //

	function ModalAcciones(data){
		let modal = $.modal({
			autofocus: false,
			closable: false,
			title: '<h2 class="ui icon inverted header"><i class="yellow exclamation triangle massive icon bounce transition"></i><div class="content">'+ ((data.title) || '') +'<div class="sub header">'+ ((data.description) || '') +'</div></div></h2>',
			blurring: true,
			class: 'basic',
			classTitle: 'center aligned',
			classActions: 'center aligned',
			actions: [{
				text: 'Continuar',
				class: 'green',
				icon: 'check',
				click: function(){
					
					$.ajax({
						method: 'post',
						url: data.url,
						data: data.data
					}).done(function(jsn){
							
						if(jsn.status == 1){
							
							$.toast({
								position: 'bottom attached',
								class: 'error',
								message: jsn.error,
								showProgress: 'bottom',
								classProgress: 'black'
							});
						}
							
						if(jsn.status == 2){
								
							$.toast({
								class: 'success',
								message: jsn.success,
								showProgress: 'bottom',
								classProgress: 'black'
							});
						}
						
						let tableKendo = data.kendo.data("kendoGrid");
						tableKendo.dataSource.read();
						
						modal.modal('hide');
						
					});
						
					return false;
				}
			},
			{
				text: 'Cancelar',
				class: 'inverted red',
				icon: 'times'
			}]
			
		}).modal('show');
		
	}




	//--------------------------------------------------------//
	//--------------------------------------------------------//
	//--------------------------------------------------------//
	//--------------------------------------------------------//



	function modalRegistro(objeto){

		let dimmerBody = $("#ContenedorPrincipalVentas").dimmer({
			dimmerName: 'dimmerBody',
			displayLoader: true,
			loaderVariation: 'slow orange medium elastic',
			loaderText: 'cargando...'
		}).dimmer('show');

		if(!objeto.data?.identificador){

			dimmerBody.dimmer('hide');

			return modalRegistroObjeto(objeto.modal);

		}

		$.ajax({
            method: 'post',
            url: objeto.data.ajax?.url,
            data: objeto.data.ajax?.data
        }).done(function(jsn){

			if(jsn.status == 1){

				(objeto.data.ajax?.fail) ? objeto.data.ajax?.fail(jsn) : '';

                dimmerBody.dimmer('hide');
                return false;

            }

			(objeto.data.ajax?.success) ? objeto.data.ajax?.success(jsn) : '';

			dimmerBody.dimmer('hide');

			return modalRegistroObjeto(objeto.modal, jsn.datos);

		});

	}

	function modalRegistroObjeto(modal, datos){

		let modalRegistro = $.modal({
			title: (modal.title === false ) ? '' : '<h4 class="ui header"><i class="'+ ((modal.title?.icon) || 'settings') +' icon"></i><div class="content">'+ ((modal.title?.content) || 'Registro')+'<div class="sub header">Detalles de registro</div></div></h4>',
			classTitle: modal.classTitle ?? '',
			closable: modal.closable ?? false,
			closeIcon: modal.closeIcon ?? false,
			autofocus: modal.autofocus ?? false,
			blurring: modal.blurring ?? false,
			allowMultiple: modal.allowMultiple ?? false,
			context: modal.context ?? 'body',
			class: modal.class ?? '',
			classContent: modal.classContent ?? '',
			classActions: modal.classActions ?? '',
			content: (modal.content) ? crearContenidoModal(modal.content) : '',
			onShow: modal.onShow,
			onVisible: modal.onVisible,
			onHide: modal.onHide,
			onHidden: modal.onHidden,
			actions: modal.actions,
		}).modal('show');

		modalRegistro.attr('id', (modal.id ?? 'ModalRegistro'));
		modalRegistro.css('max-height', '100%');
		modalRegistro.find('.content').css('max-height', 'calc(90vh - 10rem)');
		modalRegistro.find('.content').css('max-width', 'unset');

		(modal.styles) ? modal.styles(modalRegistro) : '' ;

		validarComponenteModal(modalRegistro, modal.content, datos);
		
		return modalRegistro;
		
	}
	
	function validarComponenteModal(modalRegistro, content, datos, form){

		const items = Array.isArray(content) ? content : [content];

		$.each(items, function(index, component) {
			if (!component || !component.type) {
				console.warn('Elemento sin tipo:', component);
				return;
			}
			
			const type = component.type.toLowerCase();

			switch (type) {
				case 'segments':
				case 'segment':
				case 'expansion':
					crearComponenteModal(modalRegistro, component, datos);
					validarComponenteModal(modalRegistro, component.content, datos);
					break;
				case 'form':

					let frm = crearComponenteModal(modalRegistro, component, datos);
					validarComponenteModal(modalRegistro, component.fields, datos, frm);

					break;
				case 'fields':
					crearComponenteModal(modalRegistro, component, datos);
					validarComponenteModal(modalRegistro, component.fields, datos, form);
					break;
				default:
					crearComponenteModal(modalRegistro, component, datos, form);
					break;
			}
		});

        return modalRegistro.dimmer('hide');
	}

	function crearComponenteModal(modal, component, datos, form = ''){

        let ComponentKendo = '';

		switch(component.type.toLowerCase()){
			case 'select':

				let select = kendoDropDownListNuevo({ 
					input: modal.find("#"+ ((component.id) || component.name)), 
					select: component.select,
				});

				if(form != '' && component.validation){
					
					form.form('add fields', {  [component.name] : { identifier: component.name, ...component.validation } });

				}

				if(!datos || !datos[component.name]){
					return select;
				}
				
				if(!select.dataSource.get(datos[component.name])){

					let vals = {};

					vals[component.select.dataSource.schema.model.id] = datos[component.name];

					$.each(component.select.dataSource.schema.model.fields, function(index, element){

						vals[index] = datos[index];

					});

					select.dataSource.add(vals);
					select.value(datos[component.name]);

				}

				break;
			case 'multiselect':

				let multiselect = kendoMultiSelectNuevo({ 
					input: modal.find("#"+ ((component.id) || component.name)), 
					multiselect: component.multiselect,
				});

				if(form != '' && component.validation){
					
					form.form('add fields', {  [component.name] : { identifier: component.name, ...component.validation } });

				}

				if(!datos || !datos[component.name]){
					return multiselect;
				}
				
				if(!multiselect.dataSource.get(datos[component.name])){

					let vals = {};

					vals[component.multiselect.dataSource.schema.model.id] = datos[component.name];

					$.each(component.multiselect.dataSource.schema.model.fields, function(index, element){

						vals[index] = datos[index];

					});

					multiselect.dataSource.add(vals);
					multiselect.value(datos[component.name]);

				}

				break;
			case 'date':

				let date = kendoDatePickerNuevo({
					input: modal.find('#'+ ((component.id) || component.name)),
					date: component.date
				});

				if(form != ''){

					form.form('add fields', {  [component.name] : { identifier: component.name, ...component.validation } });

				}

				if(!datos || !datos[component.name]){
					return date;
				}

				date.value(datos[component.name]);

				break;
			case 'radiogroup':

				let radiogroup = kendoRadioGroupNuevo({
					input: modal.find('#'+ ((component.id) || component.name)),
					radiogroup: component.radiogroup
				});

				if(form != ''){

					form.form('add fields', {  [component.name] : { identifier: component.name, ...component.validation } });

				}

				if(!datos || !datos[component.name]){
					return radiogroup;
				}

				radiogroup.value(datos[component.name]);

				break;
			case 'checkboxgroup':

				let checkboxgroup = kendoCheckBoxGroupNuevo({
					input: modal.find('#'+ ((component.id) || component.name)),
					checkboxgroup: component.checkboxgroup
				});

				if(form != ''){

					form.form('add fields', {  [component.name] : { identifier: component.name, ...component.validation } });

				}


				if(!datos || !datos[component.name]){
					return checkboxgroup;
				}

				checkboxgroup.value(datos[component.name]);

				break;
			case 'form':

                let frm = FormValidation({ 
                    form:  modal.find('#'+ ((component.id) || component.name)),
                    modal: modal,
                    closeModal: (component.formValidation?.closeModal) || false,
                    clearFields: (component.formValidation?.clearFields) || false,
                    ajax: {
                        url: component.formValidation?.ajax?.url,
                        data: component.formValidation?.ajax?.data,
                        success: component.formValidation?.ajax?.success,
                        fail: component.formValidation?.ajax?.fail,
                    },
                    onValid: component.formValidation?.onValid
                });

				return frm;

                break;
			case 'pdfviewer':
			
				let pdfviewer = kendoPdfViewerNuevo({
					input: modal.find('#'+ ((component.id) || component.name)),
					pdfviewer: component.pdfviewer
				});

				if(!datos || !datos[component.name]){
					return pdfviewer;
				}

				break;
			case 'textbox':
				let textbox = kendoTextBoxNuevo({
					input: modal.find('#'+ ((component.id) || component.name)),
					textbox: component.textbox
				});				

				if(form != ''){

					form.form('add fields', {  [component.name] : { identifier: component.name, ...component.validation } });

				}

				if(!datos || !datos[component.name]){
					return textbox;
				}

				textbox.value(datos[component.name]);

				break;
			case 'textarea':

				let textarea = kendoTextAreaNuevo({
					input: modal.find('#'+ ((component.id) || component.name)),
					textarea: component.textarea
				});

				if(form != ''){

					form.form('add fields', {  [component.name] : { identifier: component.name, ...component.validation } });

				}

				if(!datos || !datos[component.name]){
					return textarea;
				}

				textarea.value(datos[component.name]);

				break;
			case 'editor':

				let editor = KendoEditorNuevo({
					input: modal.find('#'+ ((component.id) || component.name)),
					editor: component.editor
				});

				if(form != ''){

					form.form('add fields', {  [component.name] : { identifier: component.name, ...component.validation } });

				}

				if(!datos || !datos[component.name]){
					return editor;
				}

				editor.value(datos[component.name]);

				break;
			case 'text':
			case 'hidden':

				if(form != ''){

					form.form('add fields', {  [component.name] : { identifier: component.name, ...component.validation } });

				}

				if(!datos || !datos[component.name]){
					return;
				}

				form.form('set value', component.name, datos[component.name]);

				//modal.find('#'+ ((component.id) || component.name)).val(datos[component.name]);

				break;
            case 'grid':

                kendoGridNuevo({
                    input: modal.find('#'+ ((component.id) || component.name)),
					grid: component.grid
                });

                break;
            case 'listview':
                kendoListViewNuevo({
                    variable: ((component.id) || component.name),
                    input: modal.find('#'+ ((component.id) || component.name)),
					listview: component.listview
                });

                break;
            case 'expansion':

                kendoExpansionPanelNuevo({
                    input: modal.find('#'+ ((component.id) || component.name)),
					expansion: component.expansion
                });

                break;
			case 'upload':

				kendoUploadNuevo({
					input: modal.find('#'+ ((component.id) || component.name)),
					upload: component.upload
				});

				break;
			case 'button': 
				let button = modal.find('#'+ ((component.id) || component.name));

				if(component.button.onclick){

					button.off('click').on('click', function(e){
						e.preventDefault();
						
						component.button.onclick();
						
					});

				}
				break;
			
			case 'splitter':

				kendoSplitterNuevo({
					input: modal.find('#'+ ((component.id) || component.name)),
					splitter: component.splitter
				});

				break;
			case 'spreadsheet':
				KendoSpreadsheetNuevo({
					input: modal.find('#'+ ((component.id) || component.name)),
					spreadsheet: component.spreadsheet
				});

				break;
			case 'kendoform':

				KendoFormNuevo({
					input: modal.find('#'+ ((component.id) || component.name)),
					kendoForm: component.kendoForm
				});

				break;
			case 'toolbar':

				kendoToolBarNuevo({
					input: modal.find('#'+ ((component.id) || component.name)),
					toolBar: component.toolBar
				});

				break;
			case 'dockmanager':

				console.log(component);

				kendoDockManagerNuevo({
					input: modal.find('#'+ ((component.id) || component.name)),
					dockManager: component.dockManager
				});

				console.log('manager');

				break;
			case 'dropdowntree':

				kendoDropDownTreeNuevo({
					input: modal.find('#'+ ((component.id) || component.name)),
					dropDownTree: component.dropDownTree
				});

				break;
		}

        //return ComponentKendo;
	}

	function crearContenidoModal(content){

		if (!Array.isArray(content)) {

			console.log('Necesita recibir un array de objetos');

			return false;

		}

		if(content.length == 0){

			console.log('No se recibieron datos para crear el contenido');

			return false;

		}

		let contenido = '';

		$.each(content, function(index, value){

            switch(value.type.toLowerCase()){
                case 'form':

                    contenido += '<form id="'+ value.id +'" class="ui form '+ ((value.class) || '') +'">';

                    $.each(value.fields, function(index, field){

                        switch(field.type.toLowerCase()){
                            case 'fields':

                                contenido += '<div class="fields '+field.count+'">';

                                $.each(field.fields, function(index, _field){

                                    contenido += creatHtmlContenido(_field);

                                });

                                contenido += '</div>';

                                break;
                            default:
                                contenido += creatHtmlContenido(field);
                                break;
                        }

                    });

                    contenido += (value.submit === false) ? '' : '<div class="field"><button type="submit" class="ui fluid teal button icon"><i class="caret square down outline icon"></i> Enviar Datos</button></div>';

                    contenido += '</form>';

                    break;
                case 'expansion':

                    contenido += creatHtmlContenido(value);

                    contenido += crearContenidoModal(value.content);

                    contenido += '</div>';

                    break;
				case 'segments':
				case 'segment':

				 	contenido += creatHtmlContenido(value);

					contenido += crearContenidoModal(value.content);

					contenido += '</div>';

					break;
				case 'pan':
					contenido += creatHtmlContenido(value);

					contenido += crearContenidoModal(value.content);

					contenido += '</div>';
					break;
                default:
                    contenido += creatHtmlContenido(value);
                    break;
            }

		});

		return contenido;
	}

	function creatHtmlContenido(field){

		let html = '';

		switch(field.type.toLowerCase()){
			case 'hidden':
				html += '<input type="hidden" name="'+ field.name +'" placeholder="'+ field.placeholder +'" value="'+ ((field.value) || '') +'">';
				break;
			case 'text':
				let icon = (field.icon) ? '<i class="'+field.icon+' icon"></i>' : '';
				
				html += '<div class="field '+ ((field.field?.wide) ? field.field.wide + ' wide' : '') +'"><label>'+ ((field.label) || '&nbsp;') +'</label><div class="ui icon input '+ ((field.class) || '')  +'"><input type="text" class="'+ ((field.classInput) || '')  +'" name="'+ field.name +'" value="'+ ((field.value) || '') +'" placeholder="'+ ((field.placeholder) || field.label) +'" '+ ((field.readonly) ? 'readonly' : '')+' >'+ icon +'</div></div>';
				break;
			case 'textbox':
				html += '<div class="field '+ ((field.field?.wide) ? field.field.wide + ' wide' : '') +'"><input id="'+ ((field.id) || field.name) +'" name="'+ field.name+'" placeholder="'+ ((field.label) || '')+'" /></div>';
				break;
			case 'select':

				html += '<div class="field '+ ((field.field?.wide) ? field.field.wide + ' wide' : '') +'"><select id="'+ ((field.id) || field.name) +'" class="ui vertically fitted segment" name="'+field.name+'"></select></div>';

				break;
			case 'multiselect':

				html += '<div class="field '+ ((field.field?.wide) ? field.field.wide + ' wide' : '') +'"><select id="'+ ((field.id) || field.name) +'" class="ui vertically fitted segment" multiple="multiple" name="'+field.name+'"></select></div>';

				break;
			case 'calendar':

				html += '<div class="field '+ ((field.field?.wide) ? field.field.wide + ' wide' : '') +'"><label>'+ ((field.label) || '&nbsp;') +'</label><div class="ui calendar" id="'+ ((field.id) || field.name) +'"><div class="ui fluid input left icon"><i class="calendar icon"></i><input type="text" name="'+field.name+'" placeholder="'+ ((field.placeholder) || field.label) +'" readonly></div></div></div>';

				break;
			case 'date':

				html += '<div class="field '+ ((field.field?.wide) ? field.field.wide + ' wide' : '') +'"><input id="'+ ((field.id) || field.name) +'" name="'+ field.name+'" placeholder="'+ ((field.label) || '')+'" /></div>';

				break;
            case 'grid':
            
                html += '<div class="field '+ ((field.field?.wide) ? field.field.wide + ' wide' : '') +'"><div id="'+ ((field.id) || field.name) +'"></div></div>';

                break;
            case 'listview':
            
                html += '<div class="field '+ ((field.field?.wide) ? field.field.wide + ' wide' : '') +'"><div id="'+ ((field.id) || field.name) +'"></div></div>';

                break;
            case 'expansion':
                   html += '<div id="'+ ((field.id) || field.name) +'">';
                break;
            case 'spreadsheet':
            
                html += '<div id="'+ ((field.id) || field.name) +'" class="'+field.class+'"></div>';

                break;
            case 'divider':
            
                html += '<div class="ui '+ ((field.class) || '') +' divider">'+ ((field.icon) ? '<i class="'+field.icon+' icon"></i> ' : '' ) + ((field.title) || '') +'</div>';

                break;
			case 'upload':

				html += '<div class="field '+ ((field.field?.wide) ? field.field.wide + ' wide' : '') +'"><div class="ui fluid labeled"><label for="'+((field.id) || field.name)+'" class="ui fluid '+((field.class) || '') +' icon button"><i class="'+((field.icon) || '')+' icon"></i> '+ ((field.title) || '')+'</label></div><input type="file" id="'+ ((field.id) || field.name) +'" name="'+ field.name +'"></div>';

				break;
			case 'button':

				html += '<div class="field '+ ((field.field?.wide) ? field.field.wide + ' wide' : '') +'"> '+ ((field.label) ? '<label>'+ ( field.label.content ??  '&nbsp;') +'</label>' : '') +'<a id="'+ ((field.id) || field.name) +'" class="ui fluid '+ ((field.class) || '') +' button icon"><i class="'+ ((field.icon) || 'sync') +' icon"></i> '+ ((field.title) || '')+'</a></div>';

				break;
			case 'textarea':

				//html += '<div class="field '+ ((field.field?.wide) ? field.field.wide + ' wide' : '') +'"><label>'+ ((field.label) || '&nbsp;') +'</label><div class="ui icon input"><textarea name="'+ field.name +'" placeholder="'+ ((field.placeholder) || field.label) +'"></textarea></div></div>';
				html += '<div class="field '+ ((field.field?.wide) ? field.field.wide + ' wide' : '') +'"><textarea id="'+ ((field.id) || field.name) +'" name="'+ field.name +'"></textarea></div>';

				break;
			case 'hr':
			
				html += '<hr class="'+ ((field.class) || '') +'">';
				break;
			case 'editor':

				html += '<div class="field '+ ((field.field?.wide) ? field.field.wide + ' wide' : '') +'"><label>'+ ((field.label) || '&nbsp;') +'</label><textarea id="'+ ((field.id) || field.name) +'" name="'+ field.name +'" placeholder="'+ ((field.placeholder) || field.label) +'"></textarea></div>';

				break;
			case 'pdfviewer':

				html += '<div id="'+ ((field.id) || field.name) +'" class="'+ ((field.class) || '') +'"></div>';

				break;
			case 'segments':

				html += '<div id="'+ ((field.id) || '') +'" class="ui segments '+ ((field.class) || '') +'" style="'+ ((field.style) || '') +'" >';

				break;
			case 'segment':

				html += '<div id="'+ ((field.id) || '') +'" class="ui segment '+ ((field.class) || '') +'" style="'+ ((field.style) || '') +'">';

				break;
			case 'splitter':
				html += '<div id="'+ ((field.id) || '') +'">';
				break;
			case 'dockmanager':

				html += '<div id="'+ ((field.id) || '') +'">';

				break;
			case 'radiogroup':

				html += '<div class="field '+ ((field.field?.wide) ? field.field.wide + ' wide' : '') +'"><label>'+ ((field.label) || '&nbsp;') +'</label><div id="'+ ((field.id) || field.name) +'" class="'+ ((field.class) || '') +'"></div></div>';

				break;
			case 'checkboxgroup':

				html += '<div class="field '+ ((field.field?.wide) ? field.field.wide + ' wide' : '') +'"><label>'+ ((field.label) || '&nbsp;') +'</label><div id="'+ ((field.id) || field.name) +'" class="'+ ((field.class) || '') +'"></div></div>';

			break;
			case 'checkbox':

				html += '<div class="field '+ ((field.field?.wide) ? field.field.wide + ' wide' : '') +'"><input id="'+ ((field.id) || field.name) +'" class="'+ ((field.class) || '') +'"></div>';

				break;
			case 'spreadsheet':

				html += '<div id="'+ ((field.id) || '') +'">';

				break;
			case 'kendoform':

				html += '<form id="'+ ((field.id) || '') +'"></form>';

				break;
			case 'toolbar':

				html += '<div id="'+ ((field.id) || '') +'" class="ui segment raised"></div>';

				break;
			case 'dropdowntree':

				html += '<div class="field '+ ((field.field?.wide) ? field.field.wide + ' wide' : '') +'"><div id="'+ ((field.id) || field.name) +'" class="ui vertically fitted segment"></div></div>';

				break;
			default:
				html += '';
				break;
			
		}

		return html;

	}

	function modalActualizarEstado(objeto){

		let modalEstado = $.modal({
			autofocus: false,
			closable: true,
			blurring: true,
			inverted: true,
			allowMultiple: true,
			title: '<h1 class="ui icon huge header"><i class="yellow exclamation triangle icon"></i><div class="content">Actualizar Estado <span class="ui '+ objeto.estado.color +' text">'+ objeto.estado.nombre +'</span><div class="sub header"><cite>Esta modificación quedará registrada como hecha por tu usuario, Continuar la actualización a estado: <span class="ui '+ objeto.estado.color +' text">'+ objeto.estado.nombre +'</span> </cite></div></div</h1>',
			class: 'basic',
			classTitle: 'center aligned',
			classActions: 'center aligned',
			actions: [{
				text: 'Continuar',
				class: 'green',
				icon: 'check',
				click: function(){

					let dimmerEstado = modalEstado.dimmer({
						dimmerName: 'dimmerEstado',
						displayLoader: true,
						loaderVariation: 'slow orange medium elastic',
						loaderText: 'cargando...',
						variation: 'inverted'
					}).dimmer('show');


					$.ajax({
						method: 'post',
						url: '/exportaciones/wsg/procesos-exportaciones/actualizar-estado',
						data: objeto.data,
						success: function(response, textStatus, xhr) {
							
							//console.log('Éxito:', response);
							dimmerEstado.dimmer('hide');
							$.toast({ class: 'success', message: response.success, position: 'bottom right', showIcon: true });
							modalEstado.modal('hide');

							objeto.kendogrid?.dataSource.read();

							(objeto.success) ? objeto.success(response) : '';
						},
						error: function(xhr, textStatus, errorThrown) {
							
							dimmerEstado.dimmer('hide');
							$.toast({ class: 'error', message: xhr.responseJSON.error, position: 'bottom right', showIcon: true });

							(objeto.error) ? objeto.error(xhr) : '';

						}
					});
	
					return false;
				}
			},
			{
				text: 'Cancelar',
				class: 'inverted red',
				icon: 'times'
			}],
			onHidden: function(){

				modalEstado.remove();

			}
			
		}).modal('show');

	}

	//--------------------------------------------------------//

	function FormValidation(data){

		let form =  data.form.form({
			on: 'change',
			preventLeaving: true,
			inline: true,
			fields: data.fields,
			keyboardShortcuts: false,
			dateHandling: 'formatter',
			onSuccess: function(event, fields) {
				event.preventDefault(); // Prevenir el envío del formulario

				data.modal.dimmer('show');
	
				$.ajax({
					method: 'post',
					url: data.ajax.url,
					data: {...data.ajax.data, datos: JSON.stringify({...fields, ...data.ajax.data.datos}) } 
				}).done(function(jsn){
					
					$.toast({
						class: (jsn.status == 1) ? 'error' : 'success',
						message: (jsn.status == 1) ? jsn.error : jsn.success,
						displayTime: 5000,
						showProgress: 'bottom',
						classProgress: 'black'
					});
					
					if(jsn.field){

						data.form.form('add prompt', jsn.field, jsn.error ?? 'El valor ingresado ya existe');
					}

					if(jsn.details){

						$.toast({
							class: (jsn.status == 1) ? 'error' : 'success',
							message: jsn.details,
							displayTime: 5000,
							showProgress: 'bottom',
							classProgress: 'black',
							newestOnTop: true,
							position: 'bottom attached',
						});

					}

					if(jsn.status == 1){

						(data.ajax.fail) ? data.ajax.fail(jsn) : '';
						
					}
					
					if(jsn.status == 2){

						(data.ajax.success) ? data.ajax.success(jsn) : '';
						(data.closeModal === true) ?  data.modal.modal('hide') : '';
						(data.clearFields === true) ? data.form.form('clear') : '';
						
					}
					
					data.modal.dimmer('hide');
					
				});
				
			},
			onFailure: function(formErrors, fields) {
				
				$.toast({
					class: 'warning',
					message: 'Error de datos',
					displayTime: 5000,
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
				return false; // Prevenir el envío del formulario
			},
			onValid: data.onValid,
			text: {
				and: 'y'
			},
			prompt: {
			  range                : '{name} debe estar en un rango de {min} a {max}',
			  maxValue             : '{name} debe tener un valor máximo de {ruleValue}',
			  minValue             : '{name} debe tener un valor mínimo de {ruleValue}',
			  empty                : '{name} debe tener un valor',
			  checked              : '{name} debe ser comprobado',
			  email                : '{name} debe ser un correo electrónico válido',
			  url                  : '{name} debe ser una url válida',
			  regExp               : '{name} no está formateado correctamente',
			  integer              : '{name} debe ser un número entero',
			  decimal              : '{name} debe ser un número decimal',
			  number               : '{name} debe ser un número',
			  is                   : '{name} debe ser \'{ruleValue}\'',
			  isExactly            : '{name} debe ser exactamente \'{ruleValue}\'',
			  not                  : '{name} no se puede establecer en \'{ruleValue}\'',
			  notExactly           : '{name} no puede ser exactamente igual a \'{ruleValue}\'',
			  contain              : '{name} no puede contener \'{ruleValue}\'',
			  containExactly       : '{name} no puede contener exactamente \'{ruleValue}\'',
			  doesntContain        : '{name} debe contener \'{ruleValue}\'',
			  doesntContainExactly : '{name} debe contener exactamente \'{ruleValue}\'',
			  minLength            : '{name} debe tener al menos {ruleValue} caracteres',
			  exactLength          : '{name} debe tener exactamente {ruleValue} caracteres',
			  maxLength            : '{name} no puede tener más de {ruleValue} caracteres',
			  size                 : '{name} debe tener una longitud entre {min} y {max} caracteres',
			  match                : '{name} debe coincidir con el campo {ruleValue}',
			  different            : '{name} debe tener un valor diferente al campo {ruleValue}',
			  creditCard           : '{name} debe ser un número de tarjeta de crédito válido',
			  minCount             : '{name} debe tener al menos {ruleValue} opciones',
			  exactCount           : '{name} debe tener exactamente {ruleValue} opciones',
			  maxCount             : '{name} debe tener {ruleValue} o menos opciones',
			  addErrors            : '{name}: {error}'
			}
		});

		data.form.on('keydown', 'input', function (event) {
			if (event.key === 'Enter') {
				event.preventDefault(); // Evita el envío del formulario
				
			}
		});

		return form;

	}

	function kendoDataSourceNuevo(objeto){

		return new kendo.data.DataSource({
			aggregate: objeto.aggregate, // Configuración de agregados
			autoSync: objeto.autoSync ?? false, // Sincronización automática
			batch: objeto.batch ?? false, // Procesamiento en lotes
			data: objeto.data, // Datos iniciales
			filter: objeto.filter, // Filtros aplicados
			group: objeto.group, // Agrupación de datos
			groupPaging: objeto.groupPaging ?? false, // Paginación por grupos
			inPlaceSort: objeto.inPlaceSort ?? false, // Ordenamiento en el lugar
			offlineStorage: objeto.offlineStorage, // Almacenamiento offline
			page: objeto.page, // Página inicial
			pageSize: objeto.pageSize, // Tamaño de página
			schema: objeto.schema, // Esquema de datos
			serverAggregates: objeto.serverAggregates ?? false, // Agregados en el servidor
			serverFiltering: objeto.serverFiltering ?? false, // Filtrado en el servidor
			serverGrouping: objeto.serverGrouping ?? false, // Agrupación en el servidor
			serverPaging: objeto.serverPaging ?? false, // Paginación en el servidor
			serverSorting: objeto.serverSorting ?? false, // Ordenamiento en el servidor
			sort: objeto.sort, // Ordenamiento de datos
			transport: objeto.transport, // Transporte de datos
			type: objeto.type, // Tipo de fuente de datos
			change: objeto.change, // Evento de cambio
			error: objeto.error, // Evento de error
			push: objeto.push, // Evento de inserción
			requestEnd: objeto.requestEnd, // Evento al finalizar la solicitud
			requestStart: objeto.requestStart, // Evento al iniciar la solicitud
			sync: objeto.sync // Evento de sincronización
		});

		//return dataSource;
		
	}
	
	function kendoExpansionPanelNuevo(objeto){

        if (objeto.input.data("kendoExpansionPanel")) {
			console.log('Ya existe el kendoExpansionPanel '+ objeto.input.attr('id'));
			return false;
		}

        let expansion = objeto.input.kendoExpansionPanel({
			collapseIconClass: objeto.expansion.collapseIconClass ?? 'chevron-up', // Icono de colapso
			disabled: objeto.expansion.disabled ?? false, // Deshabilitar el panel
           	expanded: objeto.expansion.expanded ?? false, // Expansión inicial
			expandIconClass: objeto.expansion.expandIconClass ?? 'chevron-down', // Icono de expansión
			height: objeto.expansion.height ?? '', // Altura del panel
			subTitle: objeto.expansion.subTitle ?? '', // Subtítulo del panel
            title: objeto.expansion.title ?? '', // Título del panel
			toggleable: objeto.expansion.toggleable ?? true, // Permitir alternar la expansión
			expand: objeto.expansion.expand, // Evento de expansión
			collapse: objeto.expansion.collapse, // Evento de colapso
			complete: objeto.expansion.complete // Evento de finalización
        }).data('kendoExpansionPanel');

        objeto.input.data("kendoExpansionPanel").wrapper.addClass("ui fluid blue fitted segment raised");

		return expansion;

    }

	function kendoUploadNuevo(objeto){

		 if (objeto.input.data("kendoUpload")) {
			console.log('Ya existe el kendoUpload '+ objeto.input.attr('id'));
			return false;
		}

		objeto.input.kendoUpload({
			async: {
				saveUrl: objeto.upload.async?.saveUrl ?? '', // Ruta donde se procesa y se carga el archivo
				removeUrl: objeto.upload.async?.removeUrl ?? '', // Ruta donde se remueve el archivo
				autoUpload: objeto.upload.async?.autoUpload ?? true, // Activar la carga automática
				batch: objeto.upload.async?.batch ?? false, // Activar la carga por lotes
				chunkSize: objeto.upload.async?.chunkSize ?? '', // Tamaño del archivo
				concurrent: objeto.upload.async?.concurrent ?? false, // Activar la carga concurrente
				autoRetryAfter: objeto.upload.async?.autoRetryAfter ?? '', // Tiempo de espera para reintentar la carga
				maxAutoRetries: objeto.upload.async?.maxAutoRetries ?? 1, // Número máximo de reintentos
				removeField: objeto.upload.async?.removeField ?? 'fileNames', // Campo para eliminar el archivo
				removeVerb: objeto.upload.async?.removeVerb ?? 'POST', // Método HTTP para eliminar el archivo
				saveField: objeto.upload.async?.saveField ?? '', // Campo para guardar el archivo
				useArrayBuffer: objeto.upload.async?.useArrayBuffer ?? false, // Usar ArrayBuffer
				withCredentials: objeto.upload.async?.withCredentials ?? true, // Usar credenciales
			},
			directory: objeto.upload.directory ?? false, // Permitir la carga de directorios
			directoryDrop: objeto.upload.directoryDrop ?? false, // Permitir la carga de directorios arrastrando
			dropZone: objeto.upload.dropZone ?? objeto.input.closest('.field'), // Zona de arrastre
			enabled: objeto.upload.enabled ?? true, // Activar el componente
			files: objeto.upload.files ?? [], // Archivos cargados
			localization: {
				cancel: objeto.upload.localization?.cancel || "Cancelar", // Botón para cancelar la acción
				clearSelectedFiles: objeto.upload.localization?.clearSelectedFiles || "Limpiar Selección", // Botón para limpiar la selección de archivos
				dropFilesHere: objeto.upload.localization?.dropFilesHere || "Arrastra o dale click para seleccionar una imagen", // Mensaje para arrastrar o seleccionar archivos
				headerStatusPaused: objeto.upload.localization?.headerStatusPaused || "Pausado", // Estado de carga pausado
				headerStatusUploaded: objeto.upload.localization?.headerStatusUploaded || "Subido", // Estado de carga completada
				headerStatusUploading: objeto.upload.localization?.headerStatusUploading || "Subiendo", // Estado de carga en progreso
				uploadSuccess: objeto.upload.localization?.uploadSuccess || "Se cargó con exito.", // Mensaje de carga exitosa
				uploadFail: objeto.upload.localization?.uploadFail || "Error, No se pudo subir el archivo. Intente de nuevo.", // Mensaje de error al subir archivo
				invalidFileExtension: objeto.upload.localization?.invalidFileExtension || "Error, Subir archivos con las siguientes extensiones: "+ objeto.upload.validation?.allowedExtensions, // Mensaje de error por extensión no válida
				invalidFiles: objeto.upload.localization?.invalidFiles || "Error, Subir archivos con las siguientes extensiones: "+ objeto.upload.validation?.allowedExtensions, // Mensaje de error por archivos no válidos
				invalidMaxFileSize: objeto.upload.localization?.invalidMaxFileSize || "Error, El tamaño máximo del archivo es de " + (objeto.upload.validation?.maxFileSize ?? 10485760) + " MB.", // Mensaje de error por tamaño máximo excedido
				invalidMinFileSize: objeto.upload.localization?.invalidMinFileSize || "Error, El tamaño mínimo del archivo es de " + (objeto.upload.validation?.minFileSize ?? 0) + " MB.", // Mensaje de error por tamaño mínimo no alcanzado
				remove: objeto.upload.localization?.remove || "Eliminar", // Botón para eliminar archivo
				retry: objeto.upload.localization?.retry || "Reintentar", // Botón para reintentar la carga
				select: objeto.upload.localization?.select || "Seleccione o arrastre aquí el archivo a actualizar.", // Mensaje para seleccionar o arrastrar archivo
				statusFailed: objeto.upload.localization?.statusFailed || "Error, No se pudo subir el archivo. Intente de nuevo.", // Estado de carga fallida
				statusUploaded: objeto.upload.localization?.statusUploaded || "Subido", // Estado de carga completada
				statusUploading: objeto.upload.localization?.statusUploading || "Subiendo", // Estado de carga en progreso
				uploadSelectedFiles: objeto.upload.localization?.uploadSelectedFiles || "Subir Archivos Seleccionados" // Botón para subir archivos seleccionados
			},
			multiple: objeto.upload.multiple ?? true, // Permitir la carga de múltiples archivos
			showFileList: objeto.upload.showFileList ?? true, // Mostrar la lista de archivos
			template: objeto.upload.template ?? '', // Plantilla para mostrar los archivos
			validation: {
                allowedExtensions: objeto.upload.validation?.allowedExtensions ?? [], // Extensiones permitidas segun el valor de la variable "type"
                maxFileSize: objeto.upload.validation?.maxFileSize ?? 10485760, // Tamaño máximo del archivo
                minFileSize: objeto.upload.validation?.minFileSize ?? 0 // Tamaño mínimo del archivo
            },
			cancel: objeto.upload.cancel, // Evento de cancelación
			clear: objeto.upload.clear, // Evento de limpieza
			complete: objeto.upload.complete, // Evento de finalización
			error: objeto.upload.error, // Evento de error
			pause: objeto.upload.pause, // Evento de pausa
			progress: objeto.upload.progress, // Evento de progreso
			resume: objeto.upload.resume, // Evento de reanudación
			remove: objeto.upload.remove, // Evento de eliminación
			select: objeto.upload.select, // Evento de selección
			success: objeto.upload.success, // Evento de éxito
			upload: objeto.upload.upload, // Evento de carga
        });

		objeto.input.closest(".k-dropzone").hide(); 
        
    }

	function kendoListViewNuevo(objeto){

		if ($("#ListadoView"+objeto.variable).data("kendoListView")) {
			console.log('Ya existe el Kendo List View '+ objeto.variable);
			return false;
			
		}

		kendo.culture("es-PE");

		objeto.input.kendoListView({
			ariaLabel: objeto.listview.ariaLabel ?? null, // Etiqueta ARIA para accesibilidad
			autoBind: objeto.listview.autoBind ?? true, // Activar la carga automática
			bordered: objeto.listview.bordered ?? true, // Bordes del ListView
			borders: objeto.listview.borders ?? '', // Bordes del ListView
			contentElement: objeto.listview.contentElement ?? 'div', // Elemento de contenido del ListView
			dataSource: new kendo.data.DataSource({
				transport: {
					read: {
						url: objeto.listview.dataSource.transport.read.url ?? '', // URL para obtener los datos
						dataType: objeto.listview.dataSource.transport.read.dataType ?? "jsonp", // Tipo de datos esperado
						type: objeto.listview.dataSource.transport.read.type ?? 'post' // Método HTTP para la solicitud
					},
					parameterMap: objeto.listview.dataSource.transport.parameterMap // Mapeo de parámetros para la solicitud
				},
				pageSize: objeto.listview.dataSource.pageSize ?? 50, // Tamaño de página
				serverPaging: objeto.listview.dataSource.serverPaging ?? true, // Paginación del servidor
				serverFiltering: objeto.listview.dataSource.serverFiltering ?? true, // Filtrado del servidor
				serverSorting: objeto.listview.dataSource.serverSorting ?? true, // Ordenamiento del servidor
				schema: {
					data: objeto.listview.dataSource.schema?.data ?? 'data', // Datos del ListView
					total: objeto.listview.dataSource.schema?.total ?? 'count', // Total de registros
					model: objeto.listview.dataSource.schema?.model
				},
			}),
			editTemplate: objeto.listview.editTemplate ?? '', // Plantilla de edición del ListView
			height: objeto.listview.height ?? 300, // Altura del ListView
			layout: objeto.listview.layout ?? '', // Diseño del ListView
			flex: {
				direction: objeto.listview.flex?.direction ?? 'row', // Dirección del flex
				wrap: objeto.listview.flex?.wrap ?? 'nowrap', // Ajuste del flex
			},
			grid: {
				cols: objeto.listview.grid?.cols ?? '', // Número de columnas en el diseño de cuadrícula
				rows: objeto.listview.grid?.rows ?? '', // Número de filas en el diseño de cuadrícula
				gutter: objeto.listview.grid?.gutter ?? '' // Espacio entre elementos en el diseño de cuadrícula
			},
			scrollable: objeto.listview.scrollable ?? "endless", // Desplazamiento del ListView
			pageable: {
				buttonCount: objeto.listview.pageable?.buttonCount ?? 10, // Número de botones de página
				info: objeto.listview.pageable?.info ?? true, // Mostrar información de paginación
				input: objeto.listview.pageable?.input ?? false, // Mostrar campo de entrada para la página
				adaptiveMode: objeto.listview.pageable?.adaptiveMode ?? 'none', // Modo adaptable de paginación
				messages: {
					display: objeto.listview.pageable?.messages?.display ?? '<div class="ui basic teal label">Listando {0}-{1} de {2} registros</div>', // Mensaje de paginación
					empty: objeto.listview.pageable?.messages?.empty ?? '<div class="ui basic red label">No se encontraron registros</div>', // Mensaje cuando no hay registros
					page: objeto.listview.pageable?.messages?.page ?? 'Página', // Mensaje de página
					of: objeto.listview.pageable?.messages?.of ?? 'de {0}', // Mensaje de total de páginas
					itemsPerPage: objeto.listview.pageable?.messages?.itemsPerPage ?? 'Registros por página', // Mensaje de registros por página
					first: objeto.listview.pageable?.messages?.first ?? 'Primera', // Mensaje del primer botón de página
					last: objeto.listview.pageable?.messages?.last ?? 'Última', // Mensaje del último botón de página
					next: objeto.listview.pageable?.messages?.next ?? 'Siguiente', // Mensaje del botón de página siguiente
					previous: objeto.listview.pageable?.messages?.previous ?? 'Anterior', // Mensaje del botón de página anterior
					refresh: objeto.listview.pageable?.messages?.refresh ?? 'Actualizar', // Mensaje del botón de actualización
					morePages: objeto.listview.pageable?.messages?.morePages ?? 'Más páginas' // Mensaje de más páginas
				},
				numeric: objeto.listview.pageable?.numeric ?? true, // Mostrar paginación numérica
				pageSize: (objeto.listview.dataSource) ? objeto.listview.pageable?.pageSize :  '', // Tamaño de página
				pageSizes: objeto.listview.pageable?.pageSizes ?? false, // Tamaños de página disponibles
				position: objeto.listview.pageable?.position ?? 'bottom', // Posición de la paginación
				previousNext: objeto.listview.pageable?.previousNext ?? true, // Mostrar botones de página anterior y siguiente
				refresh: objeto.listview.pageable?.refresh ?? false, // Mostrar botón de actualización
				responsive: objeto.listview.pageable?.responsive ?? true, // Hacer que la paginación sea receptiva
			},
			navigatable: objeto.listview.navigatable ?? false, // Hacer que el ListView sea navegable
			selectable: objeto.listview.selectable ?? false, // Hacer que el ListView sea seleccionable
			template: objeto.listview.template ?? 'Agregar Template al View', // Plantilla del ListView
			altTemplate: objeto.listview.altTemplate ?? '', // Plantilla alternativa del ListView
			cancel: objeto.listview.cancel, // Evento de cancelación
			change: objeto.listview.change, // Evento de cambio
			dataBound: objeto.listview.dataBound, // Evento de enlace de datos
			dataBinding: objeto.listview.dataBinding, // Evento de enlace de datos
			edit: objeto.listview.edit, // Evento de edición
			remove: objeto.listview.remove, // Evento de eliminación
			save: objeto.listview.save, // Evento de guardado
		}).data("kendoListView");


	}

	function kendoDropDownListNuevo(objeto){
		
		if (objeto.input.data("kendoDropDownList")) {
			console.log('Ya existe el kendoDropDownList '+ objeto.input.attr('id'));
			return false;
		}

		let select = objeto.input.kendoDropDownList({
			adaptiveMode: objeto.select.adaptiveMode ?? 'none', // Modo adaptable
			adaptiveTitle: objeto.select.adaptiveTitle ?? '', // Título adaptable
			adaptiveSubtitle: objeto.select.adaptiveSubtitle ?? '', // Subtítulo adaptable
			animation:{
				close: {
					effects: objeto.select.animation?.close?.effects, // Efectos de la animación de cierre
					duration: objeto.select.animation?.close?.duration ?? 100 // Duración de la animación de cierre
				},
				open: {
					effects: objeto.select.animation?.open?.effects, // Efectos de la animación de apertura
					duration: objeto.select.animation?.open?.duration ?? 200 // Duración de la animación de apertura
				}
			},
			autoBind: objeto.select.autoBind ?? true, // Activar la carga automática
			autoWidth: objeto.select.autoWidth ?? false, // Ajustar automáticamente el ancho del componente
			cascadeFrom: objeto.select.cascadeFrom ?? '', // Campo del que se cascadeará el valor
			cascadeFromField: objeto.select.cascadeFromField ?? '', // Campo del que se cascadeará el valor
			cascadeFromParentField: objeto.select.cascadeFromParentField ?? '', // Campo del padre del que se cascadeará el valor
			dataSource: new kendo.data.DataSource(
				objeto.select.dataSource?.data ? { data: objeto.select.dataSource?.data } : {
				transport: {
					read: {
						url: objeto.select.dataSource?.transport?.read.url ?? '', // URL para leer los datos
						dataType: objeto.select.dataSource?.transport?.read.dataType ?? "jsonp", // Tipo de datos de respuesta
						type: objeto.select.dataSource?.transport?.read.type ?? 'post' // Método HTTP para la solicitud
					},
					parameterMap: objeto.select.dataSource?.transport?.parameterMap // Mapeo de parámetros para la solicitud
				},
				pageSize: objeto.select.dataSource?.pageSize ?? 50, // Tamaño de página
				serverPaging: objeto.select.dataSource?.serverPaging ?? true, // Paginación del servidor
				serverFiltering: objeto.select.dataSource?.serverFiltering ?? true, // Filtrado del servidor
				serverSorting: objeto.select.dataSource?.serverSorting ?? true, // Ordenamiento del servidor
				filter: objeto.select.dataSource?.filter,
				schema: {
					data: objeto.select.dataSource?.schema?.data ?? 'data', // Datos del select
					total: objeto.select.dataSource?.schema?.total ?? 'count', // Total de registros
					model: objeto.select.dataSource?.schema?.model
				},
			}),
			dataTextField: objeto.select.dataTextField ?? '', // Campo de texto para mostrar en el componente
			dataValueField: objeto.select.dataValueField ?? '', // Campo de valor para el componente
			delay: objeto.select.delay ?? 200, // Retraso en milisegundos para la búsqueda
			enable: objeto.select.enable ?? true, // Habilitar el componente
			enforceMinLength: objeto.select.enforceMinLength ?? false, // Forzar la longitud mínima de caracteres
			fillMode: objeto.select.fillMode ?? 'solid', // Modo de relleno del componente
			filter: objeto.select.filter ?? 'startswith', // Filtro para la búsqueda
			filterTitle: objeto.select.filterTitle ?? '', // Título del filtro
			fixedGroupTemplate: objeto.select.fixedGroupTemplate ?? '', // Plantilla para grupos fijos
			footerTemplate: objeto.select.footerTemplate ?? '', // Plantilla para el pie de página
			label: objeto.select.label ?? {
				content: objeto.select.label?.content ?? '', // Contenido de la etiqueta
				floating: objeto.select.label?.floating ?? false, // Etiqueta flotante
			},
			groupTemplate: objeto.select.groupTemplate ?? '', // Plantilla para grupos
			height: objeto.select.height ?? 300, // Altura del componente
			ignoreCase: objeto.select.ignoreCase ?? false, // Ignorar mayúsculas y minúsculas en la búsqueda
			index: objeto.select.index ?? 0, // Índice del elemento seleccionado
			messages: {
				noData: objeto.select.messages?.noData ?? 'No hay datos disponibles', // Mensaje cuando no hay datos
			},
			minLength: objeto.select.minLength ?? 1, // Longitud mínima de caracteres para activar la búsqueda
			noDataTemplate: objeto.select.noDataTemplate ?? '<div class="ui mini basic red label center aligned">Sin Datos</div>', // Plantilla para cuando no hay datos
			popup: {
				appendTo: objeto.select.popup?.appendTo ?? document.body, // Elemento al que se adjunta el menú desplegable
				origin: objeto.select.popup?.origin ?? 'bottom left', // Origen del menú desplegable
				position: objeto.select.popup?.position ?? 'top left"', // Posición del menú desplegable
			},
			optionLabel: objeto.select.optionLabel ?? '- seleccione -', // Etiqueta de opción para el componente
			optionLabelTemplate: '<div class="ui mini basic label fluid center aligned"> -seleccione- </div>', // Plantilla para la etiqueta de opción
			rounded: objeto.select.rounded ?? 'medium', // Bordes redondeados del componente
			size: objeto.select.size ?? 'large', // Tamaño del componente
			headerTemplate: objeto.select.headerTemplate ?? '', // Plantilla para el encabezado del menú desplegable
			template: objeto.select.template ?? '', // Plantilla para los elementos del menú desplegable
			valueTemplate: objeto.select.valueTemplate ?? '', // Plantilla para el valor seleccionado
			text: objeto.select.text ?? '', // Texto del componente
			value: objeto.select.value ?? '', // Valor inicial del componente
			valuePrimitive: objeto.select.valuePrimitive ?? false, // Usar valores primitivos
			virtual: objeto.select.virtual ?? false, // Habilitar la virtualización
			change: objeto.select.change, // Evento de cambio
			close: objeto.select.close, // Evento de cierre
			dataBound: objeto.select.dataBound, // Evento de enlace de datos
			filtering: objeto.select.filtering, // Evento de filtrado
			open: objeto.select.open, // Evento de apertura
			select: objeto.select.select, // Evento de selección
			cascade: objeto.select.cascade, // Evento de cascada
		}).data('kendoDropDownList');
		
		objeto.input.data("kendoDropDownList").wrapper.css('margin', 0);

		return select;
	}

	function kendoMultiSelectNuevo(objeto){
		
		if (objeto.input.data("kendoMultiSelect")) {
			console.log('Ya existe el kendoMultiSelect '+ objeto.input.attr('id'));
			return false;
		}
	
		let multiselect = objeto.input.kendoMultiSelect({
			adaptiveMode: objeto.multiselect.adaptiveMode ?? 'none', // Modo adaptable
			adaptiveTitle: objeto.multiselect.adaptiveTitle ?? '', // Título adaptable
			adaptiveSubtitle: objeto.multiselect.adaptiveSubtitle ?? '', // Subtítulo adaptable
			animation:{
				close: {
					effects: objeto.multiselect.animation?.close?.effects, // Efectos de la animación de cierre
					duration: objeto.multiselect.animation?.close?.duration ?? 300 // Duración de la animación de cierre
				},
				open: {
					effects: objeto.multiselect.animation?.open?.effects, // Efectos de la animación de apertura
					duration: objeto.multiselect.animation?.open?.duration ?? 300 // Duración de la animación de apertura
				}
			},
			autoBind: objeto.multiselect.autoBind ?? true, // Activar la carga automática
			autoClose: objeto.multiselect.autoClose ?? true, // Cerrar automáticamente el menú desplegable
			autoWidth: objeto.multiselect.autoWidth ?? false, // Ajustar automáticamente el ancho del componente
			clearButton: objeto.multiselect.clearButton ?? true, // Mostrar botón de limpieza
			dataSource: new kendo.data.DataSource(
				objeto.multiselect.dataSource?.data ? { data: objeto.multiselect.dataSource?.data } : {
				transport: {
					read: {
						url: objeto.multiselect.dataSource.transport.read.url, // URL para leer los datos
						dataType: objeto.multiselect.dataSource.transport.read.dataType ?? "jsonp", // Tipo de datos a recibir
						type: objeto.multiselect.dataSource.transport.read.type ?? 'post' // Método HTTP para la solicitud
					},
					parameterMap: objeto.multiselect.dataSource.transport.parameterMap // Mapeo de parámetros para la solicitud
				},
				pageSize: objeto.multiselect.dataSource.pageSize ?? 50, // Tamaño de página
				serverPaging: objeto.multiselect.dataSource.serverPaging ?? true, // Paginación del servidor
				serverFiltering: objeto.multiselect.dataSource.serverFiltering ?? true, // Filtrado del servidor
				serverSorting: objeto.multiselect.dataSource.serverSorting ?? true, // Ordenamiento del servidor
				schema: {
					data: objeto.multiselect.dataSource.schema?.data ?? 'data', // Datos del multiselect
					total: objeto.multiselect.dataSource.schema?.total ?? 'count', // Total de registros
					model: objeto.multiselect.dataSource.schema?.model
				},
			}),
			dataTextField: objeto.multiselect.dataTextField ?? '', // Campo de texto para mostrar en el componente
			dataValueField: objeto.multiselect.dataValueField ?? '', // Campo de valor para el componente
			delay: objeto.multiselect.delay ?? 200, // Retraso en milisegundos para la búsqueda
			downArrow: objeto.multiselect.downArrow ?? false, // Mostrar flecha hacia abajo
			enable: objeto.multiselect.enable ?? true, // Habilitar el componente
			enforceMinLength: objeto.multiselect.enforceMinLength ?? false, // Forzar la longitud mínima de caracteres
			fillMode: objeto.multiselect.fillMode ?? 'solid', // Modo de relleno del componente
			filter: objeto.multiselect.filter ?? 'startswith', // Filtro para la búsqueda
			fixedGroupTemplate: objeto.multiselect.fixedGroupTemplate ?? '', // Plantilla para grupos fijos
			footerTemplate: objeto.multiselect.footerTemplate ?? '', // Plantilla para el pie de página
			inputMode: objeto.multiselect.inputMode ?? 'text', // Modo de entrada del componente
			label: objeto.multiselect.label ?? {
				content: objeto.multiselect.label?.content ?? '', // Contenido de la etiqueta
				floating: objeto.multiselect.label?.floating ?? false, // Etiqueta flotante
			},
			groupTemplate: objeto.multiselect.groupTemplate ?? '', // Plantilla para grupos
			height: objeto.multiselect.height ?? 200, // Altura del componente
			highlightFirst: objeto.multiselect.highlightFirst ?? true, // Resaltar el primer elemento
			ignoreCase: objeto.multiselect.ignoreCase ?? true, // Ignorar mayúsculas y minúsculas en la búsqueda
			messages: {
				clear: objeto.multiselect.messages?.clear ?? 'Limpiar selección', // Mensaje para limpiar la selección
				deleteTag: objeto.multiselect.messages?.deleteTag ?? 'Eliminar etiqueta', // Mensaje para eliminar una etiqueta
				downArrow: objeto.multiselect.messages?.downArrow ?? 'Flecha hacia abajo', // Mensaje para la flecha hacia abajo
				noData: objeto.multiselect.messages?.noData ?? 'No hay datos disponibles', // Mensaje cuando no hay datos
				singleTag: objeto.multiselect.messages?.singleTag ?? 'Etiqueta única', // Mensaje para una etiqueta única
			},
			minLength: objeto.multiselect.minLength ?? 1, // Longitud mínima de caracteres para activar la búsqueda
			maxmultiselectedItems: objeto.multiselect.maxmultiselectedItems ?? null, // Número máximo de elementos seleccionados
			noDataTemplate: objeto.multiselect.noDataTemplate ?? '<div class="ui mini basic red label center aligned">Sin Datos</div>', // Plantilla para cuando no hay datos
			placeholder: objeto.multiselect.placeholder ?? '', // Marcador de posición del componente
			popup: {
				appendTo: objeto.multiselect.popup?.appendTo ?? document.body, // Elemento al que se adjunta el menú desplegable
				origin: objeto.multiselect.popup?.origin ?? 'bottom left', // Origen del menú desplegable
				position: objeto.multiselect.popup?.position ?? 'top left"', // Posición del menú desplegable
			},
			headerTemplate: objeto.multiselect.headerTemplate ?? '', // Plantilla para el encabezado del menú desplegable
			itemTemplate: objeto.multiselect.itemTemplate ?? '', // Plantilla para los elementos del menú desplegable
			prefixOptions: {
				icon: objeto.multiselect.prefixOptions?.icon ?? '', // Icono del prefijo
				template: objeto.multiselect.prefixOptions?.template ?? '', // Plantilla del prefijo
				separator: objeto.multiselect.prefixOptions?.separator ?? '', // Separador del prefijo
			},
			suffixOptions: {
				icon: objeto.multiselect.suffixOptions?.icon ?? '', // Icono del sufijo
				template: objeto.multiselect.suffixOptions?.template ?? '', // Plantilla del sufijo
				separator: objeto.multiselect.suffixOptions?.separator ?? '', // Separador del sufijo
			},
			tagTemplate: objeto.multiselect.tagTemplate ?? '', // Plantilla para las etiquetas
			tagMode: objeto.multiselect.tagMode ?? 'multiple', // Modo de etiquetas (múltiple o único)
			value: objeto.multiselect.value ?? [], // Valor inicial del componente
			valuePrimitive: objeto.multiselect.valuePrimitive ?? true, // Usar valores primitivos
			virtual: objeto.multiselect.virtual ?? false, // Habilitar la virtualización
			rounded: objeto.multiselect.rounded ?? 'medium', // Bordes redondeados del componente
			size: objeto.multiselect.size ?? 'medium', // Tamaño del componente
			change: objeto.multiselect.change, // Evento de cambio
			close: objeto.multiselect.close, // Evento de cierre
			dataBound: objeto.multiselect.dataBound, // Evento de enlace de datos
			filtering: objeto.multiselect.filtering, // Evento de filtrado
			open: objeto.multiselect.open, // Evento de apertura
			select: objeto.multiselect.select, // Evento de selección
			deselect: objeto.multiselect.deselect, // Evento de deselección
		}).data('kendoMultiSelect');

		objeto.input.data("kendoMultiSelect").wrapper.css('margin', 0);

		return multiselect;
		
	}

	function KendoEditorNuevo(objeto){
		
		if (objeto.input.data("kendoEditor")) {
			console.log('Ya existe el kendoEditor '+ objeto.input.attr('id'));
			return false;
		}
		
		let editor = objeto.input.kendoEditor({
			ai: objeto.editor.ai ?? false, // Habilitar o deshabilitar inteligencia artificial
			deserialization: {
				custom: objeto.editor.deserialization?.custom // Configuración personalizada de deserialización
			},
			domain: objeto.editor.domain, // Dominio del editor
			encoded: objeto.editor.encoded ?? true, // Habilitar o deshabilitar codificación
			immutables: objeto.editor.immutables ?? false, // Habilitar o deshabilitar elementos inmutables
			inlineHeight: objeto.editor.inlineHeight, // Altura en línea del editor
			messages: {
				accessibilityTab: objeto.editor.messages?.accessibilityTab ?? 'Avanzada', // Pestaña de accesibilidad
				addColumnLeft: objeto.editor.messages?.addColumnLeft ?? 'Agregar columna a la izquierda', // Agregar columna a la izquierda
				addColumnRight: objeto.editor.messages?.addColumnRight ?? 'Agregar columna a la derecha', // Agregar columna a la derecha
				addRowAbove: objeto.editor.messages?.addRowAbove ?? 'Agregar fila arriba', // Agregar fila arriba
				addRowBelow: objeto.editor.messages?.addRowBelow ?? 'Agregar fila abajo', // Agregar fila abajo
				alignCenter: objeto.editor.messages?.alignCenter ?? 'Alinear al centro', // Alinear al centro
				alignCenterBottom: objeto.editor.messages?.alignCenterBottom ?? 'Alinear al centro inferior', // Alinear al centro inferior
				alignCenterMiddle: objeto.editor.messages?.alignCenterMiddle ?? 'Alinear al centro medio', // Alinear al centro medio
				alignCenterTop: objeto.editor.messages?.alignCenterTop ?? 'Alinear al centro superior', // Alinear al centro superior
				alignLeft: objeto.editor.messages?.alignLeft ?? 'Alinear a la izquierda', // Alinear a la izquierda
				alignLeftBottom: objeto.editor.messages?.alignLeftBottom ?? 'Alinear a la izquierda inferior', // Alinear a la izquierda inferior
				alignLeftMiddle: objeto.editor.messages?.alignLeftMiddle ?? 'Alinear a la izquierda medio', // Alinear a la izquierda medio
				alignLeftTop: objeto.editor.messages?.alignLeftTop ?? 'Alinear a la izquierda superior', // Alinear a la izquierda superior
				alignRemove: objeto.editor.messages?.alignRemove ?? 'Eliminar alineación', // Eliminar alineación
				alignRight: objeto.editor.messages?.alignRight ?? 'Alinear a la derecha', // Alinear a la derecha
				alignRightBottom: objeto.editor.messages?.alignRightBottom ?? 'Alinear a la derecha inferior', // Alinear a la derecha inferior
				alignRightMiddle: objeto.editor.messages?.alignRightMiddle ?? 'Alinear a la derecha medio', // Alinear a la derecha medio
				alignRightTop: objeto.editor.messages?.alignRightTop ?? 'Alinear a la derecha superior', // Alinear a la derecha superior
				autoComplete: objeto.editor.messages?.autoComplete ?? 'Autocompletar', // Autocompletar
				tableAlignLeft: objeto.editor.messages?.tableAlignLeft ?? 'Alinear tabla a la izquierda', // Alinear tabla a la izquierda
				tableAlignCenter: objeto.editor.messages?.tableAlignCenter ?? 'Alinear tabla al centro', // Alinear tabla al centro
				tableAlignRight: objeto.editor.messages?.tableAlignRight ?? 'Alinear tabla a la derecha', // Alinear tabla a la derecha
				alignment: objeto.editor.messages?.alignment ?? 'Alineación', // Alineación
				applyFormat: objeto.editor.messages?.applyFormat ?? 'Aplicar formato', // Aplicar formato
				applyToColumn: objeto.editor.messages?.applyToColumn ?? 'Aplicar a la columna', // Aplicar a la columna
				applyToRow: objeto.editor.messages?.applyToRow ?? 'Aplicar a la fila', // Aplicar a la fila
				associateCellsWithHeaders: objeto.editor.messages?.associateCellsWithHeaders ?? 'Asociar celdas con encabezados', // Asociar celdas con encabezados
				backColor: objeto.editor.messages?.backColor ?? 'Color de fondo', // Color de fondo
				backgroundColor: objeto.editor.messages?.backgroundColor ?? 'Color de fondo', // Color de fondo
				bold: objeto.editor.messages?.bold ?? 'Negrita', // Negrita
				border: objeto.editor.messages?.border ?? 'Borde', // Borde
				borderColor: objeto.editor.messages?.borderColor ?? 'Color del borde', // Color del borde
				borderWidth: objeto.editor.messages?.borderWidth ?? 'Ancho del borde', // Ancho del borde
				styles: objeto.editor.messages?.styles ?? 'Estilos', // Estilos
				caption: objeto.editor.messages?.caption ?? 'Título', // Título
				captionAlignment: objeto.editor.messages?.captionAlignment ?? 'Alineación del título', // Alineación del título
				cellMargin: objeto.editor.messages?.cellMargin ?? 'Margen de celda', // Margen de celda
				cellPadding: objeto.editor.messages?.cellPadding ?? 'Relleno de celda', // Relleno de celda
				cellSpacing: objeto.editor.messages?.cellSpacing ?? 'Espaciado de celda', // Espaciado de celda
				cellTab: objeto.editor.messages?.cellTab ?? 'Celda', // Pestaña de celda
				cleanFormatting: objeto.editor.messages?.cleanFormatting ?? 'Limpiar formato', // Limpiar formato
				collapseBorders: objeto.editor.messages?.collapseBorders ?? 'Colapsar bordes', // Colapsar bordes
				columns: objeto.editor.messages?.columns ?? 'Columnas', // Columnas
				copyFormat: objeto.editor.messages?.copyFormat ?? 'Copiar formato', // Copiar formato
				createLink: objeto.editor.messages?.createLink ?? 'Crear enlace', // Crear enlace
				createTable: objeto.editor.messages?.createTable ?? 'Crear tabla', // Crear tabla
				createTableHint: objeto.editor.messages?.createTableHint ?? 'Seleccione el número de filas y columnas para crear una tabla', // Sugerencia para crear tabla
				cssClass: objeto.editor.messages?.cssClass ?? 'Clase CSS', // Clase CSS
				deleteColumn: objeto.editor.messages?.deleteColumn ?? 'Eliminar columna', // Eliminar columna
				deleteRow: objeto.editor.messages?.deleteRow ?? 'Eliminar fila', // Eliminar fila
				dialogCancel: objeto.editor.messages?.dialogCancel ?? 'Cancelar', // Cancelar diálogo
				dialogInsert: objeto.editor.messages?.dialogInsert ?? 'Insertar', // Insertar diálogo
				dialogOk: objeto.editor.messages?.dialogOk ?? 'Aceptar', // Aceptar diálogo
				dialogUpdate: objeto.editor.messages?.dialogUpdate ?? 'Actualizar', // Actualizar diálogo
				editAreaTitle: objeto.editor.messages?.editAreaTitle ?? 'Editar área', // Título del área de edición
				fileTitle: objeto.editor.messages?.fileTitle ?? 'Título del archivo', // Título del archivo
				fileWebAddress: objeto.editor.messages?.fileWebAddress ?? 'Dirección web del archivo', // Dirección web del archivo
				fitToCell: objeto.editor.messages?.fitToCell ?? 'Ajustar al tamaño de la celda', // Ajustar al tamaño de la celda
				fontName: objeto.editor.messages?.fontName ?? 'Fuente', // Fuente
				fontNameInherit: objeto.editor.messages?.fontNameInherit ?? 'Hereda fuente del documento', // Hereda fuente del documento
				fontSize: objeto.editor.messages?.fontSize ?? 'Tamaño de fuente', // Tamaño de fuente
				fontSizeInherit: objeto.editor.messages?.fontSizeInherit ?? 'Hereda tamaño de fuente del documento', // Hereda tamaño de fuente del documento
				foreColor: objeto.editor.messages?.foreColor ?? 'Color de texto', // Color de texto
				formatBlock: objeto.editor.messages?.formatBlock ?? 'Bloque de formato', // Bloque de formato
				formatting: objeto.editor.messages?.formatting ?? 'Formateo', // Formateo
				height: objeto.editor.messages?.height ?? 'Altura', // Altura
				id: objeto.editor.messages?.id ?? 'ID', // ID
				imageAltText: objeto.editor.messages?.imageAltText ?? 'Texto alternativo de la imagen', // Texto alternativo de la imagen
				imageHeight: objeto.editor.messages?.imageHeight ?? 'Altura de la imagen', // Altura de la imagen
				imageWebAddress: objeto.editor.messages?.imageWebAddress ?? 'Dirección web de la imagen', // Dirección web de la imagen
				imageWidth: objeto.editor.messages?.imageWidth ?? 'Ancho de la imagen', // Ancho de la imagen
				indent: objeto.editor.messages?.indent ?? 'Sangría', // Sangría
				insertFile: objeto.editor.messages?.insertFile ?? 'Insertar archivo', // Insertar archivo
				insertHtml: objeto.editor.messages?.insertHtml ?? 'Insertar HTML', // Insertar HTML
				insertImage: objeto.editor.messages?.insertImage ?? 'Insertar imagen', // Insertar imagen
				insertOrderedList: objeto.editor.messages?.insertOrderedList ?? 'Insertar lista ordenada', // Insertar lista ordenada
				insertUnorderedList: objeto.editor.messages?.insertUnorderedList ?? 'Insertar lista desordenada', // Insertar lista desordenada
				insertUpperRomanList: objeto.editor.messages?.insertUpperRomanList ?? 'Insertar lista romana superior', // Insertar lista romana superior
				insertLowerRomanList: objeto.editor.messages?.insertLowerRomanList ?? 'Insertar lista romana inferior', // Insertar lista romana inferior
				italic: objeto.editor.messages?.italic ?? 'Cursiva', // Cursiva
				overflowAnchor: objeto.editor.messages?.overflowAnchor ?? 'Ancla de desbordamiento', // Ancla de desbordamiento
				justifyCenter: objeto.editor.messages?.justifyCenter ?? 'Justificar al centro', // Justificar al centro
				justifyFull: objeto.editor.messages?.justifyFull ?? 'Justificar completamente', // Justificar completamente
				justifyLeft: objeto.editor.messages?.justifyLeft ?? 'Justificar a la izquierda', // Justificar a la izquierda
				justifyRight: objeto.editor.messages?.justifyRight ?? 'Justificar a la derecha', // Justificar a la derecha
				linkOpenInNewWindow: objeto.editor.messages?.linkOpenInNewWindow ?? 'Abrir enlace en una nueva ventana', // Abrir enlace en una nueva ventana
				linkText: objeto.editor.messages?.linkText ?? 'Texto del enlace', // Texto del enlace
				linkToolTip: objeto.editor.messages?.linkToolTip ?? 'Información sobre herramientas del enlace', // Información sobre herramientas del enlace
				linkWebAddress: objeto.editor.messages?.linkWebAddress ?? 'Dirección web del enlace', // Dirección web del enlace
				outdent: objeto.editor.messages?.outdent ?? 'Reducir sangría', // Reducir sangría
				print: objeto.editor.messages?.print ?? 'Imprimir', // Imprimir
				redo: objeto.editor.messages?.redo ?? 'Rehacer', // Rehacer
				rows: objeto.editor.messages?.rows ?? 'Filas', // Filas
				selectAllCells: objeto.editor.messages?.selectAllCells ?? 'Seleccionar todas las celdas', // Seleccionar todas las celdas
				strikethrough: objeto.editor.messages?.strikethrough ?? 'Tachado', // Tachado
				subscript: objeto.editor.messages?.subscript ?? 'Subíndice', // Subíndice
				summary: objeto.editor.messages?.summary ?? 'Resumen', // Resumen
				superscript: objeto.editor.messages?.superscript ?? 'Superíndice', // Superíndice
				tableBackgroundColor: objeto.editor.messages?.tableBackgroundColor ?? 'Color de fondo de la tabla', // Color de fondo de la tabla
				tableCellProperties: objeto.editor.messages?.tableCellProperties ?? 'Propiedades de la celda de la tabla', // Propiedades de la celda de la tabla
				tableProperties: objeto.editor.messages?.tableProperties ?? 'Propiedades de la tabla', // Propiedades de la tabla
				tableTab: objeto.editor.messages?.tableTab ?? 'Tabla', // Pestaña de tabla
				tableWizard: objeto.editor.messages?.tableWizard ?? 'Asistente de tabla', // Asistente de tabla
				underline: objeto.editor.messages?.underline ?? 'Subrayado', // Subrayado
				undo: objeto.editor.messages?.undo ?? 'Deshacer', // Deshacer
				units: objeto.editor.messages?.units ?? 'Unidades', // Unidades
				unlink: objeto.editor.messages?.unlink ?? 'Eliminar enlace', // Eliminar enlace
				viewHtml: objeto.editor.messages?.viewHtml ?? 'Ver HTML', // Ver HTML
				width: objeto.editor.messages?.width ?? 'Ancho', // Ancho
				wrapText: objeto.editor.messages?.wrapText ?? 'Ajustar texto', // Ajustar texto
			},
			nonce: objeto.editor.nonce ?? '', // Nonce para seguridad de contenido
			navigateOnTab: objeto.editor.navigateOnTab ?? false, // Navegar con la tecla Tab
			nonSplittableTagsOnPaste: objeto.editor.nonSplittableTagsOnPaste ?? [], // Etiquetas no divisibles al pegar
			placeholder: objeto.editor.placeholder ?? 'Escribir aquí...', // Marcador de posición del editor
			resizable: objeto.editor.resizable ?? false, // Hacer que el editor sea redimensionable
			serialization: objeto.editor.serialization, // Configuración de serialización
			stylesheets: objeto.editor.stylesheets, // Hojas de estilo personalizadas
			tools: objeto.editor.tools ?? [], // Herramientas del editor
		}).data("kendoEditor");

		return editor;

	}

	function kendoPdfViewerNuevo(objeto){
		
		if (objeto.input.data("kendoPDFViewer")) {
			console.log('Ya existe el kendoPDFViewer '+ objeto.input.attr('id'));
			return false;
		}
		
		objeto.input.kendoPDFViewer({
			pdfjsProcessing: {
				renderForms: objeto.pdfviewer.pdfjsProcessing?.renderForms ?? false, // Procesar formularios PDF
				file: objeto.pdfviewer.pdfjsProcessing?.file ?? '', // Archivo PDF a procesar
			},
			dplProcessing: objeto.pdfviewer.dplProcessing, // Procesamiento de DPL
			width: objeto.pdfviewer.width ?? 1000, // Ancho del visor PDF
			height: objeto.pdfviewer.height ?? 1200, // Altura del visor PDF
			defaultPageSize: {
				width: objeto.pdfviewer.defaultPageSize?.width ?? 794, // Ancho de la página por defecto
				height: objeto.pdfviewer.defaultPageSize?.height ?? 1123, // Altura de la página por defecto
			},
			page: objeto.pdfviewer.page ?? 1, // Página inicial a mostrar
			scale: objeto.pdfviewer.scale, // Escala inicial del PDF
			zoomMin: objeto.pdfviewer.zoomMin ?? 0.5, // Zoom mínimo permitido
			zoomMax: objeto.pdfviewer.zoomMax ?? 4, // Zoom máximo permitido
			zoomRate: objeto.pdfviewer.zoomRate ?? 0.25, // Tasa de zoom
			view: {
				type: objeto.pdfviewer.view?.type ?? 'canvas', // Tipo de vista del PDF
			},
			toolbar: {
				contextMenu: false, // Deshabilitar menú contextual
				items: objeto.pdfviewer.toolbar?.items ?? [] // Elementos de la barra de herramientas
			},
			messages: {
				defaultFileName: objeto.pdfviewer.messages?.defaultFileName ?? 'Documento PDF', // Nombre de archivo por defecto
				toolbar: {
					contextMenu: objeto.pdfviewer.messages?.toolbar?.contextMenu ?? 'Menú', // Menú contextual de la barra de herramientas
					open: objeto.pdfviewer.messages?.toolbar?.open ?? 'Abrir', // Abrir archivo PDF
					exportAs: objeto.pdfviewer.messages?.toolbar?.exportAs ?? 'Exportar como', // Exportar como
					download: objeto.pdfviewer.messages?.toolbar?.download ?? 'Descargar', // Descargar archivo PDF
					pager: {
						first: objeto.pdfviewer.messages?.toolbar?.pager?.first ?? 'Primera página', // Ir a la primera página
						previous: objeto.pdfviewer.messages?.toolbar?.pager?.previous ?? 'Página anterior', // Ir a la página anterior
						next: objeto.pdfviewer.messages?.toolbar?.pager?.next ?? 'Página siguiente', // Ir a la página siguiente
						last: objeto.pdfviewer.messages?.toolbar?.pager?.last ?? 'Última página', // Ir a la última página
						of: objeto.pdfviewer.messages?.toolbar?.pager?.of ?? 'de', // Texto "de" en el paginador
						page: objeto.pdfviewer.messages?.toolbar?.pager?.page ?? 'Página', // Texto "Página" en el paginador
						pages: objeto.pdfviewer.messages?.toolbar?.pager?.pages ?? 'Páginas', // Texto "Páginas" en el paginador
					},
					print: objeto.pdfviewer.messages?.toolbar?.print ?? 'Imprimir', // Imprimir documento PDF
					toggleSelection: objeto.pdfviewer.messages?.toolbar?.toggleSelection ?? 'Alternar selección', // Alternar selección de texto
					togglePan: objeto.pdfviewer.messages?.toolbar?.togglePan ?? 'Alternar desplazamiento', // Alternar modo de desplazamiento
					search: objeto.pdfviewer.messages?.toolbar?.search ?? 'Buscar', // Buscar texto en el PDF
					zoom: {
						actualWidth: objeto.pdfviewer.messages?.toolbar?.zoom?.actualWidth ?? 'Anchura actual', // Zoom a la anchura actual
						autoWidth: objeto.pdfviewer.messages?.toolbar?.zoom?.autoWidth ?? 'Anchura automática', // Zoom a la anchura automática
						fitToWidth: objeto.pdfviewer.messages?.toolbar?.zoom?.fitToWidth ?? 'Ajustar a la anchura', // Ajustar a la anchura del PDF
						fitToPage: objeto.pdfviewer.messages?.toolbar?.zoom?.fitToPage ?? 'Ajustar a la página', // Ajustar a la página completa
						zoomIn: objeto.pdfviewer.messages?.toolbar?.zoom?.zoomIn ?? 'Acercar', // Acercar zoom
						zoomLevel: objeto.pdfviewer.messages?.toolbar?.zoom?.zoomLevel ?? 'Nivel de zoom', // Nivel de zoom actual
						zoomOut: objeto.pdfviewer.messages?.toolbar?.zoom?.zoomOut ?? 'Alejar', // Alejar zoom
					}	
				},
				errorMessages: {
					notSupported: objeto.pdfviewer.messages?.errorMessages?.notSupported ?? 'El visor PDF no es compatible con este navegador', // Mensaje de error si el visor no es compatible
					parseError: objeto.pdfviewer.messages?.errorMessages?.parseError ?? 'Error al analizar el archivo PDF', // Mensaje de error al analizar el PDF
					notFound: objeto.pdfviewer.messages?.errorMessages?.notFound ?? 'No se encontró el documento PDF solicitado', // Mensaje de error si el PDF no se encuentra
					popupBlocked: objeto.pdfviewer.messages?.errorMessages?.popupBlocked ?? 'El visor PDF no pudo abrir el archivo porque el navegador bloqueó la ventana emergente', // Mensaje de error si la ventana emergente está bloqueada
				},
				dialogs:{
					exportAsDialog: {
						title: objeto.pdfviewer.messages?.dialogs?.exportAsDialog?.title ?? 'Exportar como', // Título del diálogo de exportación
						defaultFileName: objeto.pdfviewer.messages?.dialogs?.exportAsDialog?.defaultFileName ?? 'Documento PDF', // Nombre de archivo por defecto en el diálogo de exportación
						pdf: objeto.pdfviewer.messages?.dialogs?.exportAsDialog?.pdf ?? 'Formato de documento portátil (.pdf)', // Opción de exportación a PDF
						png: objeto.pdfviewer.messages?.dialogs?.exportAsDialog?.png ?? 'Gráficos de red portátiles (.png)', // Opción de exportación a PNG
						svg: objeto.pdfviewer.messages?.dialogs?.exportAsDialog?.svg ?? 'Gráficos vectoriales escalables (.svg)', // Opción de exportación a SVG
						labels: {
							fileName: objeto.pdfviewer.messages?.dialogs?.exportAsDialog?.labels?.fileName ?? 'Nombre del archivo', // Etiqueta para el nombre del archivo
							saveAsType: objeto.pdfviewer.messages?.dialogs?.exportAsDialog?.labels?.saveAsType ?? 'Guardar como tipo', // Etiqueta para el tipo de guardado
							page: objeto.pdfviewer.messages?.dialogs?.exportAsDialog?.labels?.page ?? 'Página', // Etiqueta para la página
						}
					},
					okText: objeto.pdfviewer.messages?.dialogs?.okText ?? 'Aceptar', // Texto del botón Aceptar en los diálogos
					save: objeto.pdfviewer.messages?.dialogs?.save ?? 'Guardar', // Texto del botón Guardar en los diálogos
					cancel: objeto.pdfviewer.messages?.dialogs?.cancel ?? 'Cancelar', // Texto del botón Cancelar en los diálogos
					search: {
						close: objeto.pdfviewer.messages?.dialogs?.search?.close ?? 'Cerrar', // Texto del botón Cerrar en el diálogo de búsqueda
						dragHandle: objeto.pdfviewer.messages?.dialogs?.search?.dragHandle ?? 'Arrastrar', // Texto para el controlador de arrastre en el diálogo de búsqueda
						inputLabel: objeto.pdfviewer.messages?.dialogs?.search?.inputLabel ?? 'Texto a buscar', // Etiqueta para el campo de entrada de búsqueda
						matchCase: objeto.pdfviewer.messages?.dialogs?.search?.matchCase ?? 'Coincidir mayúsculas y minúsculas', // Opción para coincidir mayúsculas y minúsculas
						next: objeto.pdfviewer.messages?.dialogs?.search?.next ?? 'Siguiente', // Texto del botón Siguiente en el diálogo de búsqueda
						previous: objeto.pdfviewer.messages?.dialogs?.search?.previous ?? 'Anterior', // Texto del botón Anterior en el diálogo de búsqueda
						of: objeto.pdfviewer.messages?.dialogs?.search?.of ?? 'de', // Texto "de" en el diálogo de búsqueda
					}
				}
			},
			render: objeto.pdfviewer.render, // Renderizado del visor PDF
			open: objeto.pdfviewer.open, // Evento al abrir el visor PDF
			error: objeto.pdfviewer.error, // Evento de error en el visor PDF
		});
		
	}

	function kendoSplitterNuevo(objeto){
		
		if (objeto.input.data("kendoSplitter")) {
			console.log('Ya existe el kendoSplitter '+ objeto.input.attr('id'));
			return false;
		}
		
		objeto.input.kendoSplitter({
			clickMoveClick: true, // Habilitar el movimiento al hacer clic
			orientation: objeto.splitter.orientation ?? 'horizontal', // Orientación del splitter
			panes: objeto.splitter.panes ?? [], // Configuración de los paneles
			collapse: objeto.splitter.collapse, // Evento de colapso
			contentLoad: objeto.splitter.contentLoad, // Evento de carga de contenido
			error: objeto.splitter.error, // Evento de error
			expand: objeto.splitter.expand, // Evento de expansión
			layoutChange: objeto.splitter.layoutChange, // Evento de cambio de diseño
			resize: objeto.splitter.resize, // Evento de redimensionamiento
		});

		objeto.input.css('height', '100%'); // Establecer altura al 100%
		
	}

	function kendoRadioGroupNuevo(objeto){

		if (objeto.input.data("kendoRadioGroup")) {
			console.log('Ya existe el kendoRadioGroup '+ objeto.input.attr('id'));
			return false;
		}

		let radiogroup = objeto.input.kendoRadioGroup({
			enabled: objeto.radiogroup.enabled ?? true, // Habilitar o deshabilitar el grupo de radio
			inputName: objeto.radiogroup.inputName ?? '', // Atributo name para los inputs de radio
			inputSize: objeto.radiogroup.inputSize ?? 'medium', // Tamaño de los inputs de radio
			items: objeto.radiogroup.items ?? [], // Arreglo de elementos de botones de radio
			labelPosition: objeto.radiogroup.labelPosition ?? 'after', // Posición de la etiqueta relativa al botón de radio
			layout: objeto.radiogroup.layout ?? 'vertical', // Diseño del grupo de radio (vertical u horizontal)
			value: objeto.radiogroup.value ?? '', // Valor seleccionado por defecto
			change: objeto.radiogroup.change, // Manejador de evento para cambio de valor
			focus: objeto.radiogroup.focus, // Manejador de evento para enfoque
			select: objeto.radiogroup.select // Manejador de evento para selección
		}).data('kendoRadioGroup');

		return radiogroup;
	}

	function kendoCheckBoxNuevo(objeto){

		if (objeto.input.data("kendoCheckBox")) {
			console.log('Ya existe el kendoCheckBox '+ objeto.input.attr('id'));
			return false;
		}

		objeto.input.kendoCheckBox({
			checked: objeto.checkbox.checked ?? false, // Indica si el checkbox está marcado por defecto
			enabled: objeto.checkbox.enabled ?? true, // Habilita o deshabilita el checkbox
			encoded: objeto.checkbox.encoded ?? true, // Codifica el contenido del checkbox
			label: objeto.checkbox.label ?? '', // Etiqueta asociada al checkbox
			rounded: objeto.checkbox.rounded ?? 'medium', // Define el estilo de bordes redondeados
			size: objeto.checkbox.size ?? 'medium', // Tamaño del checkbox
			change: objeto.checkbox.change // Evento que se dispara al cambiar el estado del checkbox
		});
	}

	function kendoCheckBoxGroupNuevo(objeto){

		if (objeto.input.data("kendoCheckBoxGroup")) {
			console.log('Ya existe el kendoCheckBoxGroup '+ objeto.input.attr('id'));
			return false;
		}

		let checkboxgroup = objeto.input.kendoCheckBoxGroup({
			enabled: objeto.checkboxgroup.enabled ?? true,
			inputName: objeto.checkboxgroup.inputName ?? '',
			inputRounded: objeto.checkboxgroup.inputRounded ?? 'medium',
			inputSize: objeto.checkboxgroup.inputSize ?? 'medium',
			items: objeto.checkboxgroup.items ?? [],
			labelPosition: objeto.checkboxgroup.labelPosition ?? 'after',
			layout: objeto.checkboxgroup.layout ?? 'vertical',
			value: objeto.checkboxgroup.value ?? '',
			change: objeto.checkboxgroup.change,
			focus: objeto.checkboxgroup.focus,
			select: objeto.checkboxgroup.select
		}).data('kendoCheckBoxGroup');

		return checkboxgroup;
	}

	function kendoDatePickerNuevo(objeto){

		if (objeto.input.data("kendoDatePicker")) {
			console.log('Ya existe el kendoDatePicker '+ objeto.input.attr('id'));
			return false;
		}

		let date = objeto.input.kendoDatePicker({
			adaptiveMode: objeto.date.adaptiveMode ?? 'none', // Modo adaptable del selector de fecha
			adaptiveTitle: objeto.date.adaptiveTitle, // Título adaptable
			adaptiveSubtitle: objeto.date.adaptiveSubtitle, // Subtítulo adaptable
			animation:{
				close: {
					effects: objeto.date.animation?.close?.effects, // Efectos de la animación de cierre
					duration: objeto.date.animation?.close?.duration ?? 100 // Duración de la animación de cierre
				},
				open: {
					effects: objeto.date.animation?.open?.effects, // Efectos de la animación de apertura
					duration: objeto.date.animation?.open?.duration ?? 200 // Duración de la animación de apertura
				}
			},
			autoAdjust: objeto.date.autoAdjust ?? true, // Ajuste automático de la fecha
			autoCorrectParts: objeto.date.autoCorrectParts ?? true, // Corrección automática de partes de la fecha
			autoFill: objeto.date.autoFill ?? false, // Relleno automático
			componentType: objeto.date.componentType ?? 'classic', // Tipo de componente
			culture: objeto.date.culture ?? 'es-ES', // Configuración regional
			dateInput: objeto.date.dateInput ?? false, // Entrada de fecha habilitada
			dates: objeto.date.dates, // Fechas específicas
			depth: objeto.date.depth, // Profundidad de navegación
			disableDates: objeto.date.disableDates ?? 'null', // Fechas deshabilitadas
			footer: objeto.date.footer, // Pie de página del selector
			fillMode: objeto.date.fillMode ?? 'solid', // Modo de relleno
			format: objeto.date.format ?? 'M/d/yyyy', // Formato de fecha
			inputMode: objeto.date.inputMode ?? 'text', // Modo de entrada
			label: {
				content: objeto.date.label?.content ?? '', // Contenido de la etiqueta
				floating: objeto.date.label?.floating ?? false // Etiqueta flotante
			},
			max: objeto.date.max, // Fecha máxima permitida
			messages: {
				weekColumnHeader: objeto.date.messages?.weekColumnHeader ?? 'Do', // Encabezado de columna de semana
				today: objeto.date.messages?.today ?? 'hoy', // Texto para "hoy"
				dateInput:{
					year: objeto.date.messages?.dateInput?.year ?? 'año', // Texto para "año"
					month: objeto.date.messages?.dateInput?.month ?? 'mes', // Texto para "mes"
					day: objeto.date.messages?.dateInput?.day ?? 'día', // Texto para "día"
					weekday: objeto.date.messages?.dateInput?.weekday ?? 'día de la semana', // Texto para "día de la semana"
					hour: objeto.date.messages?.dateInput?.hour ?? 'horas', // Texto para "horas"
					minute: objeto.date.messages?.dateInput?.minute ?? 'minutos', // Texto para "minutos"
					second: objeto.date.messages?.dateInput?.second ?? 'segundos', // Texto para "segundos"
					dayperiod: objeto.date.messages?.dateInput?.dayperiod ?? 'AM/PM' // Texto para "AM/PM"
				}
			},
			min: objeto.date.min, // Fecha mínima permitida
			month: objeto.date.month, // Configuración del mes
			popup: {
				appendTo: objeto.date.popup?.appendTo, // Elemento al que se adjunta el popup
				origin: objeto.date.popup?.origin, // Origen del popup
				position: objeto.date.popup?.position // Posición del popup
			},
			weekNumber: objeto.date.weekNumber ?? false, // Mostrar número de semana
			parseFormats: objeto.date.parseFormats, // Formatos de análisis
			rounded: objeto.date.rounded ?? 'medium', // Bordes redondeados
			size: objeto.date.size ?? 'small', // Tamaño del componente
			start: objeto.date.start ?? 'month', // Vista inicial del selector
			value: objeto.date.value ?? null, // Valor inicial
			change: objeto.date.change, // Evento de cambio
			close: objeto.date.close, // Evento de cierre
			open: objeto.date.open // Evento de apertura
		}).data("kendoDatePicker");;

		return date;
	}

	function kendoTextBoxNuevo(objeto){

		if (objeto.input.data("kendoTextBox")) {
			console.log('Ya existe el kendoTextBox '+ objeto.input.attr('id'));
			return false;
		}

		let textbox = objeto.input.kendoTextBox({
			clearButton: objeto.textbox.clearButton ?? false, // Botón para limpiar el texto
			enable: objeto.textbox.enable ?? true, // Habilitar o deshabilitar el componente
			fillMode: objeto.textbox.enable ?? 'solid', // Modo de relleno del componente
			inputMode: objeto.textbox.inputMode ?? 'text', // Modo de entrada del texto
			label: {
				content: objeto.textbox.label?.content ?? '', // Contenido de la etiqueta
				floating: objeto.textbox.label?.floating ?? false // Etiqueta flotante
			},
			placeholder: objeto.textbox.placeholder ?? '', // Texto de marcador de posición
			prefixOptions: objeto.textbox.prefixOptions, // Opciones de prefijo
			readonly: objeto.textbox.readonly ?? false, // Hacer el componente de solo lectura
			rounded: objeto.textbox.rounded ?? 'medium', // Bordes redondeados del componente
			suffixOptions: objeto.textbox.suffixOptions, // Opciones de sufijo
			value: objeto.textbox.value ?? '', // Valor inicial del componente
			size: objeto.textbox.size ?? 'medium', // Tamaño del componente
			change: objeto.textbox.change // Evento que se dispara al cambiar el valor
		}).data('kendoTextBox');

		return textbox;
	}

	function kendoTextAreaNuevo(objeto){

		if (objeto.input.data("kendoTextArea")) {
			console.log('Ya existe el kendoTextArea '+ objeto.input.attr('id'));
			return false;
		}

		let textarea = objeto.input.kendoTextArea({
			enable: objeto.textarea.enable ?? true, // Habilitar o deshabilitar el componente
			fillMode: objeto.textarea.fillMode ?? 'solid', // Modo de relleno del componente
			inputMode: objeto.textarea.inputMode ?? 'text', // Modo de entrada del texto
			layoutFlow: objeto.textarea.layoutFlow ?? 'vertical', // Flujo de diseño del área de texto
			label: (objeto.textarea.label) ? {
				content: objeto.textarea.label?.content ?? '', // Contenido de la etiqueta
				floating: objeto.textarea.label?.floating ?? false // Etiqueta flotante
			} : null,
			maxLength: objeto.textarea.maxLength ?? null, // Longitud máxima permitida
			overflow: objeto.textarea.overflow ?? 'auto', // Comportamiento de desbordamiento
			placeholder: objeto.textarea.placeholder ?? '', // Texto de marcador de posición
			prefixOptions: objeto.textarea.prefixOptions, // Opciones de prefijo
			readonly: objeto.textarea.readonly ?? false, // Hacer el componente de solo lectura
			resize: objeto.textarea.resize ?? 'none', // Permitir redimensionar el área de texto
			rows: objeto.textarea.rows ?? 1, // Número de filas visibles
			rounded: objeto.textarea.rounded ?? 'medium', // Bordes redondeados del componente
			suffixOptions: objeto.textarea.suffixOptions, // Opciones de sufijo
			value: objeto.textarea.value ?? '', // Valor inicial del componente
			size: objeto.textarea.size ?? 'medium', // Tamaño del componente
			change: objeto.textarea.change // Evento que se dispara al cambiar el valor
		}).data('kendoTextArea');

		objeto.input.css('top',0);

		return textarea;
	}

	function kendoFloatingActionButton(objeto){

		if (objeto.input.getKendoFloatingActionButton()) {
			console.log('Ya existe el kendoFloatingActionButton '+ objeto.input.attr('id'));
			return false;
		}

		let floatingActionButton = objeto.input.kendoFloatingActionButton({
			align: objeto.floatingActionButton?.align ?? 'bottom end',
			alignOffset: {
				x: objeto.floatingActionButton?.alignOffset?.x ?? 16,
				y: objeto.floatingActionButton?.alignOffset?.y ?? 16
			},
			enabled: objeto.floatingActionButton?.enabled ?? true,
			fillMode: objeto.floatingActionButton?.fillMode ?? 'solid',
			icon: objeto.floatingActionButton?.icon ?? '',
			items: objeto.floatingActionButton?.items ?? [],
			positionMode: objeto.floatingActionButton?.positionMode ?? 'fixed',
			rounded: objeto.floatingActionButton?.rounded ?? 'full',
			size: objeto.floatingActionButton?.size ?? 'medium',
			text: objeto.floatingActionButton?.text ?? '',
			themeColor: objeto.floatingActionButton?.themeColor ?? 'secondary',
			visible: objeto.floatingActionButton?.visible ?? true,
			click: objeto.floatingActionButton?.click,
			collapse: objeto.floatingActionButton?.collapse,
			expand: objeto.floatingActionButton?.expand
		}).getKendoFloatingActionButton();

		floatingActionButton._popup?.element.css('box-shadow','none');

		return floatingActionButton;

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
		
	} // Kendo Ui - Jquery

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
			pdf: objeto.spreadsheet.pdf,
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
		objeto.input.css('height', '100%');
		objeto.input.find('.k-spreadsheet-quick-access-toolbar').css('display', 'none');
		objeto.input.find('.k-tabstrip .k-tabstrip-items-wrapper .k-tabstrip-items.k-reset').css('display', 'none');

		//objeto.input.find('table').css('min-width', '100%');
		//objeto.input.find('.k-spreadsheet').css('width', '100%');

		return spreadsheet;

	} // Kendo Ui - Jquery

	function kendoDrawerNuevo(objeto){
		
		if (objeto.input.data("kendoDrawer")) {
			console.log('Ya existe el kendoDrawer '+ objeto.input.attr('id'));
			return false;
		}

		console.log(objeto);

		let drawer = objeto.input.kendoDrawer({
			 expanded: true,
			mode: "overlay",
			template: 'Mensaje de prueba',
			position: 'left',
			width: 100
		}).data("kendoDrawer");

		console.log(drawer);
	}

	function kendoTimelineNuevo(objeto){

		if (objeto.input.data("kendoTimeline")) {
			console.log('Ya existe el kendoTimeline '+ objeto.input.attr('id'));
			return false;
		}

		let timeline = objeto.input.kendoTimeline({
			autoBind: objeto.timeline.autoBind ?? true, // Activar carga automática
			alternatingMode: objeto.timeline.alternatingMode ?? false, // Modo alternado
			orientation: objeto.timeline.orientation ?? 'vertical', // Orientación del timeline
			collapsibleEvents: objeto.timeline.collapsibleEvents ?? false, // Permitir colapsar eventos
			dataActionsField: objeto.timeline.dataActionsField ?? 'actions', // Campo de acciones
			dataDescriptionField: objeto.timeline.dataDescriptionField ?? 'description', // Campo de descripción
			dataDateField: objeto.timeline.dataDateField ?? 'date', // Campo de fecha
			dataImagesAltField: objeto.timeline.dataImagesAltField ?? 'altField', // Campo alternativo de imágenes
			dataImagesAltFields: objeto.timeline.dataImagesAltFields ?? 'altField', // Campo alternativo de imágenes (plural)
			dataSubtitleField: objeto.timeline.dataSubtitleField ?? 'subtitle', // Campo de subtítulo
			dataTitleField: objeto.timeline.dataTitleField ?? 'title', // Campo de título
			dataSource: new kendo.data.DataSource({
				transport: {
					read: {
						url: objeto.timeline.dataSource?.transport?.read.url ?? '', // URL para leer los datos
						dataType: objeto.timeline.dataSource?.transport?.read.dataType ?? "jsonp", // Tipo de datos de respuesta
						type: objeto.timeline.dataSource?.transport?.read.type ?? 'post' // Método HTTP para la solicitud
					},
					parameterMap: objeto.timeline.dataSource?.transport?.parameterMap, // Mapeo de parámetros para la solicitud
					requestEnd: objeto.timeline.dataSource?.transport?.requestEnd // Evento al finalizar una solicitud en el dataSource
				},
				pageSize: objeto.timeline.dataSource?.pageSize ?? 50, // Tamaño de página
				serverPaging: objeto.timeline.dataSource?.serverPaging ?? true, // Paginación en el servidor
				serverFiltering: objeto.timeline.dataSource?.serverFiltering ?? true, // Filtrado en el servidor
				serverSorting: objeto.timeline.dataSource?.serverSorting ?? true, // Ordenamiento en el servidor
				sort: objeto.timeline.dataSource?.sort, // Ordenamiento inicial
				filter: objeto.timeline.dataSource?.filter, // Filtros iniciales
				schema: {
					data: objeto.timeline.dataSource?.schema?.data ?? 'data', // Datos del timeline
					total: objeto.timeline.dataSource?.schema?.total ?? 'count', // Total de registros
					model: objeto.timeline.dataSource?.schema?.model // Modelo de datos
				},
			}),
			eventTemplate: objeto.timeline.eventTemplate, // Plantilla para eventos
			dateFormat: objeto.timeline.dateFormat ?? 'MMM d, yyyy', // Formato de fecha
			eventHeight: objeto.timeline.eventHeight ?? 600, // Altura de los eventos
			eventWidth: objeto.timeline.eventWidth ?? 400, // Ancho de los eventos
			navigatable: objeto.timeline.navigatable ?? false, // Habilitar navegación
			showDateLabels: objeto.timeline.showDateLabels ?? true, // Mostrar etiquetas de fecha
			change: objeto.timeline.change, // Evento de cambio
			dataBound: objeto.timeline.dataBound, // Evento al enlazar datos
			expand: objeto.timeline.expand, // Evento al expandir
			collapse: objeto.timeline.collapse, // Evento al colapsar
			actionClick: objeto.timeline.actionClick, // Evento al hacer clic en una acción
			navigate: objeto.timeline.navigate // Evento de navegación
		}).data("kendoTimeline");

		return timeline;

	} // Kendo Ui - Jquery

	function KendoFormNuevo(objeto){

		// if (objeto.input.getKendoForm()) {
		// 	console.log('Ya existe el kendoForm '+ objeto.input.attr('id'));
		// 	return false;
		// }

		console.log('kendoForm');

		let form = objeto.input.kendoForm({
			buttonsTemplate: objeto.kendoForm.buttonsTemplate,
			clearButton: objeto.kendoForm.clearButton ?? true,
			focusFirst: objeto.kendoForm.focusFirst ?? false,
			formatLabel: objeto.kendoForm.formatLabel,
			formData: objeto.kendoForm.formData ?? {},
			items: objeto.kendoForm.items ?? [],
			orientation: objeto.kendoForm.orientation,
			messages: {
				submit: objeto.kendoForm.messages?.submit ?? 'Enviar',
				clear: objeto.kendoForm.messages?.clear ?? 'Limpiar',
				optional: objeto.kendoForm.messages?.optional ?? '(Opcional)'
			},
			validatable: {
				validateOnBlur: objeto.kendoForm.validatable?.validateOnBlur ?? true,
				validationSummary: objeto.kendoForm.validatable?.validationSummary ?? false,
				errorTemplate: objeto.kendoForm.validatable?.errorTemplate
			},
			layout: objeto.kendoForm.layout,
			grid: objeto.kendoForm.grid,
			size: objeto.kendoForm.size ?? 'medium',
			validate: objeto.kendoForm.validate,
			validateField: objeto.kendoForm.validateField,
			change: objeto.kendoForm.change,
			submit: objeto.kendoForm.submit,
			clear: objeto.kendoForm.clear
		});

		return form;


	}

	function kendoToolBarNuevo(objeto){

		let toolBar = objeto.input.kendoToolBar({
			resizable: objeto.toolBar.resizable ?? true,
			items: objeto.toolBar.items,
			navigateOnTab: objeto.toolBar.navigateOnTab ?? false,
			overflow: objeto.toolBar.overflow ?? false,
			size: objeto.toolBar.size ?? 'medium',
			click: objeto.toolBar.click,
			close: objeto.toolBar.close,
			open: objeto.toolBar.open,
			toggle: objeto.toolBar.toggle,
			overflowClose: objeto.toolBar.overflowClose,
			overflowOpen: objeto.toolBar.overflowOpen
		});

		return toolBar;
	}

	function kendoDropDownTreeNuevo(objeto){

		if (objeto.input.data("kendoDropDownTree")) {
			console.log('Ya existe el kendoDropDownTree '+ objeto.input.attr('id'));
			return false;
		}

		console.log(objeto);

		let dropDownTree = objeto.input.kendoDropDownTree({
			adaptiveMode: objeto.dropDownTree.adaptiveMode ?? 'none',
			adaptiveTitle: objeto.dropDownTree.adaptiveTitle,
			adaptiveSubtitle: objeto.dropDownTree.adaptiveSubtitle,
			animation: objeto.dropDownTree.animation,
			autoBind: objeto.dropDownTree.autoBind ?? true,
			autoClose: objeto.dropDownTree.autoClose ?? true,
			autoWidth: objeto.dropDownTree.autoWidth,
			checkAll: objeto.dropDownTree.checkAll ?? false,
			checkAllTemplate: objeto.dropDownTree.checkAllTemplate,
			checkboxes: objeto.dropDownTree.checkboxes,
			clearButton: objeto.dropDownTree.clearButton ?? true,
			dataImageUrlField: objeto.dropDownTree.dataImageUrlField,
			dataSpriteCssClassField: objeto.dropDownTree.dataSpriteCssClassField,
			dataTextField: objeto.dropDownTree.dataTextField,
			dataUrlField: objeto.dropDownTree.dataUrlField,
			dataValueField: objeto.dropDownTree.dataValueField,
			dataSource: new kendo.data.HierarchicalDataSource(
				objeto.dropDownTree.dataSource?.data ? { data: objeto.dropDownTree.dataSource?.data } : {
				transport: {
					read: {
						url: objeto.dropDownTree.dataSource.transport.read.url, // URL para leer los datos
						dataType: objeto.dropDownTree.dataSource.transport.read.dataType ?? "jsonp", // Tipo de datos a recibir
						type: objeto.dropDownTree.dataSource.transport.read.type ?? 'post' // Método HTTP para la solicitud
					},
					parameterMap: objeto.dropDownTree.dataSource.transport.parameterMap // Mapeo de parámetros para la solicitud
				},
				pageSize: objeto.dropDownTree.dataSource.pageSize ?? 50, // Tamaño de página
				serverPaging: objeto.dropDownTree.dataSource.serverPaging ?? false, // Paginación del servidor
				serverFiltering: objeto.dropDownTree.dataSource.serverFiltering ?? true, // Filtrado del servidor
				serverSorting: objeto.dropDownTree.dataSource.serverSorting ?? false, // Ordenamiento del servidor
				filter: objeto.dropDownTree.dataSource.filter,
				schema: {
					data: objeto.dropDownTree.dataSource.schema?.data ?? 'data', // Datos del dropDownTree
					total: objeto.dropDownTree.dataSource.schema?.total ?? 'count', // Total de registros
					model: objeto.dropDownTree.dataSource.schema?.model
				},
				requestEnd: objeto.dropDownTree.dataSource.requestEnd,
				requestStart: objeto.dropDownTree.dataSource.requestStart
			}),
			delay: objeto.dropDownTree.delay ?? 200,
			enable: objeto.dropDownTree.enable ?? true,
			enforceMinLength: objeto.dropDownTree.enforceMinLength ?? false,
			filter: objeto.dropDownTree.filter ?? "none",
			filterLabel: objeto.dropDownTree.filterLabel,
			fillMode: objeto.dropDownTree.fillMode ?? 'solid',
			footerTemplate: objeto.dropDownTree.footerTemplate,
			label: {
				content: objeto.dropDownTree.label?.content ?? '',
				floating: objeto.dropDownTree.label?.floating ?? false
			},
			height: objeto.dropDownTree.height ?? 200,
			ignoreCase: objeto.dropDownTree.ignoreCase ?? false,
			loadOnDemand: objeto.dropDownTree.loadOnDemand ?? false,
			messages: {
				clear: 'Limpiar!',
				deleteTag: 'Eliminar!',
				noData: 'Sin Datos',
				singleTag: 'Item(s) Seleccionados',
				filterInputPlaceholder: 'Marcador de posición para filtrar'
			},
			minLength: objeto.dropDownTree.minLength,
			noDataTemplate: objeto.dropDownTree.noDataTemplate ?? true,
			placeholder: objeto.dropDownTree.placeholder ?? '',
			popup: objeto.dropDownTree.popup,
			headerTemplate: objeto.dropDownTree.headerTemplate,
			valueTemplate: objeto.dropDownTree.valueTemplate,
			tagMode: objeto.dropDownTree.tagMode ?? 'multiple',
			template: objeto.dropDownTree.template,
			text: objeto.dropDownTree.text ?? '',
			value: objeto.dropDownTree.value,
			valuePrimitive: objeto.dropDownTree.valuePrimitive ?? false,
			rounded: objeto.dropDownTree.rounded ?? 'medium',
			size: objeto.dropDownTree.size ?? 'medium',
			change: objeto.dropDownTree.change,
			close: objeto.dropDownTree.close,
			dataBound: objeto.dropDownTree.dataBound,
			filtering: objeto.dropDownTree.filtering,
			open: objeto.dropDownTree.open,
			select: objeto.dropDownTree.select
		}).data('kendoDropDownTree');

		return dropDownTree;

	}



	//------------------------------------------------------------------------

	// function kendoDockManagerNuevo(objeto){

	// 	console.log(objeto);
	// 	console.log('----');

	// 	let dockManager = $("#DockManagerPrueba").kendoDockManager();

	

	// 	console.log(dockManager);
	// 		return false;

	// 	//return dockManager;

	// }


</script>

</script>

<style>
	.divider {
		background: transparent;
	}
	
	.k-grid {
    	width: 100%;
    	height: 100%;
	}
</style>