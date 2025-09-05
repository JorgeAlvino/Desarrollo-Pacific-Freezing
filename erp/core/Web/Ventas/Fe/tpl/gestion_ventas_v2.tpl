<div style="width: 100%; background: white; height: 100%;" id="ContenedorPrincipalVentas">

	<div class="ui stackable segment basic raised menu grid computer only" id="menuGeneral"  style="margin: 0;">
		<div class="item header active"><i class="laptop icon"></i> Modulo Ventas v2 | Administrador</div>
		<a class="item teal" data-tab="Archivo"><i class="home icon"></i> Inicio</a>
		<a class="item violet" data-tab="Contrato"><i class="file contract icon"></i> Contratos</a>
		<a class="item olive" data-tab="Proforma"><i class="file invoice icon"></i> Proformas</a>
		<a class="item purple" data-tab="Harina"><i class="file contract icon"></i> Contratos Harina</a>
		<a class="item blue" data-tab="OrdenProduccion"><i class="file invoice icon"></i> Orden de Producción</a>
		
		<a class="item borderless center" data-tab=""></a>

		<a class="item right orange" data-tab="Registro" style="margin-left: unset !important;"><i class="save icon"></i> Registros </a>
	
	</div>

	<div class="ui bottom attached tab basic segment" data-tab="Archivo" style="width: 100%; height: calc(100% - 53.84px);">
	
		<h2 class="ui header">
			<i class="home icon"></i>
			<div class="content">
				Listado de Archivos
				<div class="sub header">Detalles de cada archivo</div>
			</div>
		</h2>

		<div id="ListadoArchivo" class=""></div>
		
	</div>
  
	<div class="ui bottom attached tab basic segment" data-tab="Contrato" style="width: 100%; height: calc(100% - 53.84px);">
		
		<div id="ListadoContrato" class=""></div>
		
	</div>

	<div class="ui bottom attached tab basic segment" data-tab="Proforma" style="width: 100%; height: calc(100% - 53.84px);">
		
		<div id="ListadoProforma" class=""></div>
		
	</div>

	<div class="ui bottom attached tab basic segment" data-tab="Harina" style="width: 100%; height: calc(100% - 53.84px);">
		
		<div id="ListadoHarina" class=""></div>
		
	</div>

	<div class="ui bottom attached tab basic segment" data-tab="OrdenProduccion" style="width: 100%; height: calc(100% - 53.84px);">
		
		<div id="ListadoOrdenProduccion" class=""></div>
		
	</div>

	<div class="ui bottom attached tab basic segment" data-tab="Registro" style="width: 100%; height: calc(100% - 53.84px);">

		<div class="ui stackable segment basic raised menu grid computer only" id="menuGeneralRegistro" style="margin: 0;">
			<div class="item header"><i class="save icon"></i> Gestor Registros</div>
			<div class="item" id="btn_submenu_registros"><i class="list icon"></i></div>

			<div class="ui popup transition" id="popupItemRegistro">

				<div class="ui vertical menu">
					<div class="item">
						<div class="header">Contrato/Proforma</div>
						<div class="menu">
							<a class="item inverted blue" data-tab="Cuenta" style="margin-left: unset !important;"><i class="money check icon"></i> Cuentas</a>
							<a class="item blue" data-tab="Empresa" style="margin-left: unset !important;"><i class="building outline icon"></i> Empresas</a>
							<a class="item blue" data-tab="Producto" style="margin-left: unset !important;"><i class="dolly flatbed icon"></i> Productos</a>
							<a class="item blue" data-tab="Puerto" style="margin-left: unset !important;"><i class="ship icon"></i> Puertos</a>
							<a class="item blue" data-tab="Unidad" style="margin-left: unset !important;"><i class="pencil ruler icon"></i> Unidades</a>
							<a class="item blue" data-tab="Identificacion" style="margin-left: unset !important;"><i class="id badge outline icon"></i> Tipo de Indentificación</a>
							<a class="item blue" data-tab="Incotermino" style="margin-left: unset !important;"><i class="terminal icon"></i> Incoterminos</a>
							<a class="item blue" data-tab="CondicionAdicional" style="margin-left: unset !important;"><i class="tasks icon"></i> Condiciones Adicionales</a>
							<a class="item blue" data-tab="CondicionEspecial" style="margin-left: unset !important;"><i class="tasks icon"></i> Condiciones Especiales</a>
							<a class="item blue" data-tab="Documento" style="margin-left: unset !important;"><i class="file alternate outline icon"></i> Documentos</a>
							<a class="item blue" data-tab="Detalle" style="margin-left: unset !important;"><i class="info icon"></i> Forma de Pago</a>
						</div>
					</div>
					<div class="item">
						<div class="header">Contrato Harina</div>
						<div class="menu">
							<a class="item blue" data-tab="Direccion" style="margin-left: unset !important;"><i class="location arrow icon"></i> Dirección</a>
							<a class="item blue" data-tab="Empaque" style="margin-left: unset !important;"><i class="truck packing icon"></i> Empaque</a>
						</div>
					</div>
					<div class="item">
						<div class="header">Orden Producción</div>
						<div class="menu">
							<a class="item blue" data-tab="Responsable" style="margin-left: unset !important;"><i class="people arrows icon"></i> Responsables</a>
							<a class="item blue" data-tab="Indicacion" style="margin-left: unset !important;"><i class="stream icon"></i> Indicaciones</a>
							<a class="item blue" data-tab="Comentario" style="margin-left: unset !important;"><i class="comment alternate outline icon"></i> Comentarios</a>
						</div>
					</div>
				</div>

			</div>
			
		</div>

		<div class="ui bottom attached tab basic segment" data-tab="Cuenta" style="width: 100%; height: calc(100% - 53.84px);">
			
			<div id="ListadoCuenta" class=""></div>
			
		</div>
		
		<div class="ui bottom attached tab basic segment" data-tab="Empresa" style="width: 100%; height: calc(100% - 53.84px);">
			
			<div id="ListadoEmpresa" class=""></div>
			
		</div>
		
		<div class="ui bottom attached tab basic segment" data-tab="Producto" style="width: 100%; height: calc(100% - 53.84px);">
			
			<div id="ListadoProducto" class=""></div>
			
		</div>

		<div class="ui bottom attached tab basic segment" data-tab="Puerto" style="width: 100%; height: calc(100% - 53.84px);">
			
			<div id="ListadoPuerto" class=""></div>
			
		</div>

		<div class="ui bottom attached tab basic segment" data-tab="Unidad" style="width: 100%; height: calc(100% - 53.84px);">
			
			<div id="ListadoUnidad" class=""></div>
			
		</div>

		<div class="ui bottom attached tab basic segment" data-tab="Identificacion" style="width: 100%; height: calc(100% - 53.84px);">
			
			<div id="ListadoIdentificacion" class=""></div>
			
		</div>

		<div class="ui bottom attached tab basic segment" data-tab="Incotermino" style="width: 100%; height: calc(100% - 53.84px);">
			
			<div id="ListadoIncotermino" class=""></div>
			
		</div>

		<div class="ui bottom attached tab basic segment" data-tab="CondicionAdicional" style="width: 100%; height: calc(100% - 53.84px);">
			
			<div id="ListadoCondicionAdicional" class=""></div>
			
		</div>

		<div class="ui bottom attached tab basic segment" data-tab="CondicionEspecial" style="width: 100%; height: calc(100% - 53.84px);">
			
			<div id="ListadoCondicionEspecial" class=""></div>
			
		</div>

		<div class="ui bottom attached tab basic segment" data-tab="Documento" style="width: 100%; height: calc(100% - 53.84px);">
			
			<div id="ListadoDocumento" class=""></div>
			
		</div>

		<div class="ui bottom attached tab basic segment" data-tab="Direccion" style="width: 100%; height: calc(100% - 53.84px);">
			
			<div id="ListadoDireccion" class=""></div>
			
		</div>

		<div class="ui bottom attached tab basic segment" data-tab="Empaque" style="width: 100%; height: calc(100% - 53.84px);">
			
			<div id="ListadoEmpaque" class=""></div>
			
		</div>

		<div class="ui bottom attached tab basic segment" data-tab="Responsable" style="width: 100%; height: calc(100% - 53.84px);">
			
			<div id="ListadoResponsable" class=""></div>
			
		</div>

		<div class="ui bottom attached tab basic segment" data-tab="Detalle" style="width: 100%; height: calc(100% - 53.84px);">
			
			<div id="ListadoDetalle" class=""></div>
			
		</div>

		<div class="ui bottom attached tab basic segment" data-tab="Indicacion" style="width: 100%; height: calc(100% - 53.84px);">
			
			<div id="ListadoIndicacion" class=""></div>
			
		</div>

		<div class="ui bottom attached tab basic segment" data-tab="Comentario" style="width: 100%; height: calc(100% - 53.84px);">
			
			<div id="ListadoComentario" class=""></div>
			
		</div>
		
	</div>

</div>

<script src="/be/pdf_v2.2.2/pdf.js"></script>
<!--<script src="/be/pdf_v2.2.2/pdf.worker.js"></script>-->

<script defer>
    window.pdfjsLib.GlobalWorkerOptions.workerSrc = '/be/pdf_v2.2.2/pdf.worker.js';
</script>

<script defer type="text/javascript" charset="utf-8">
	
	var startPage = function() {
	
		// {% if idUser != 1 %}
		
		// 	$('#ContenedorPrincipalVentas').dimmer({
		// 		displayLoader: true,
		// 		closable: false,
		// 		loaderVariation: 'slow orange medium elastic',
		// 		loaderText: 'En Cambios...'
		// 	}).dimmer('show');
		
		// {% endif %}
		
		$("#menuGeneral .item").tab({
			ignoreFirstLoad: true,
			onFirstLoad: function(tabPath, parameterArray, historyEvent){
				
				switch(tabPath){
					case 'Archivo':

						kendoGridNuevo({
							input: $("#Listado" + tabPath),
							grid: {
								height: "calc(100% - 53.84px)",
								dataSource: {
									transport: {
										read: {
											url: '/ventas/wsg/procesos-venta/listado-datos',
										},
										parameterMap: function(options){
											let params = JSON.stringify($.makeArray(options));
											
											options = {};
											options.params = params;
											options.table = 'Archivo';
											options.joins = JSON.stringify({empresa_comprador: true, archivo_version: true});
											
											return options;
										}
									},
									serverFiltering: true,
									filter: { field: "ven_arc__edo_id", operator: "neq", value: 7},
									schema: {
										model: {
											id: 'ven_arc_id',
											fields: {
												estado: { type: 'enums', editable: false },
												ven_arc__edo_id: { type: 'enums', editable: false },
												ven_arc_numero: { type: 'string', editable: false },
												ven_arc_comprador_nombre: { type: 'string', editable: false },
											}
										}
									}
								},
								toolbar: [
									{
										template: '<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabPath +"'" + ');"><i class="plus icon"></i> Excel Listado</a>'
									}
								],
								columns: [
									{
										title: "Listado Archivos",
										headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Archivos</div>',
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
												template: '<div class="ui label # if(ven_arc_v_orden == 0) { # orange"> Original # } else { # green"> Revisión #= ven_arc_v_orden # # } # </div>',
												hidden: false, sortable: false, filterable: true
											},
											{
												field: "ven_arc_numero", title: 'Numero', width: 150, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Número</div>',
												template: function(dataItem){

													let numero = dataItem.ven_arc_numero + '-' + dataItem.ven_arc_contenedor;

													return numero;

												},
												hidden: false, sortable: false, filterable: true
											},
											{
												field: "ven_arc_comprador_nombre", title: 'Comprador', width: 500, attributes:{ style: "text-align: center; white-space:nowrap; overflow: hidden; text-overflow: ellipsis;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Comprador</div>',
												template: function(dataItem){

													let comprador = dataItem.ven_arc_comprador_nombre || dataItem.ven_emp_nombre_c || '-'.repeat(10);

													return comprador;

												},
												hidden: false, sortable: false, filterable: true
											},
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
											options.table = 'ArchivoVersion';
											options.archivo = e.data.ven_arc_id;
											
											return options;
										},
										fields: {
											id: 'ven_arc_v_id',
											fields: {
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
														field: "", title: "", width: 200, attributes:{ style: "text-align: center;"}, headerAttributes: { style: "text-align: center;" },
														headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Acciones</div>',
														template: '<a class="ui red icon label" data-content="PDF" data-variation="tiny red" data-position="top right" onclick="modalVerPdfArchivo(#= ven_arc_v_id #, '+"'ArchivoVersion'"+');"><i class="file pdf icon"></i></a>',
														hidden: false, sortable: false, filterable: false
													}
												]
											},
											{
												title: "",
												headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">'+e.data.ven_arc_numero+'</div>',
												headerAttributes: { style: "background: white; text-align: center; color: blue;"},
												columns: [
													{
														field: "", title: 'Version', width: 300, attributes:{ style: "text-align: center;" },
														headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Versión</div>',
														template: '<div class="ui label # if(ven_arc_v_orden == 0) { # orange"> Original # } else { # green"> Revisión #= ven_arc_v_orden # # } # </div>',
														hidden: false, sortable: false, filterable: true
													},
													{
														field: "", title: 'Estado', width: 150, attributes:{ style: "text-align: center;" },
														headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
														template: '<div class="ui #= edo_color # label">#= edo_nombre #</div>',
														hidden: false, sortable: false, filterable: true
													},
													{
														field: "ven_arc_v_nombre", title: 'Version', width: 300, attributes:{ style: "text-align: center;" },
														headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Nombre</div>',
														hidden: false, sortable: false, filterable: true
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
					case 'Contrato':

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
											options.table = 'Archivo';
											options.joins = JSON.stringify({puerto_destino: true, empresa_comprador: true, archivo_version: true, orden_produccion: true});
											
											return options;
										}
									},
									serverFiltering: true,
									filter: [ 
										{ field: "ven_arc_tipo", operator: "eq", value: 'Contrato'},
										{ field: "ven_arc__edo_id", operator: "neq", value: 7}
									],
									schema: {
										model: {
											id: 'ven_arc_id',
											fields: {
												estado: { type: 'enums', editable: false },
												ven_arc__edo_id: { type: 'enums', editable: false },
												ven_arc_numero: { type: 'string', editable: false },
												ven_arc_fecha_archivo: { type: 'date', editable: false },
												ven_arc_comprador_nombre: { type: 'string', editable: false },
												ven_arc_descarga__ven_prt_id: { type: 'enums', editable: false }
											}
										}
									}
								},
								toolbar: [
									{
										template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroContratoNuevo('+ "'" +'Contrato'+"'"+');"><i class="plus icon"></i> Nuevo Contrato</a>'+
									  			  '<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabPath +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>'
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
																	
																	return options;
																}
															},
															serverFiltering: true,
															filter: [
																{ field: "estado_actual", operator: "eq", value: dataItem.ven_arc__edo_id},
																{ field: "modulo", operator: "eq", value: {{ constant('MOD_VENTAS') }} }
															],
															schema: {
																data: 'data', // Datos del ListView
																total: 'count', // Total de registros
																model: {
																	id: 'flu_acc_id',
																	fields: {
																		estado_actual: { type: 'number' }
																	}
																}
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
																			actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){ modalRegistroContratoNuevo('',dataItem.ven_arc_id) } });
																			break;
																		default:
																			actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																				
																				modalActualizarEstado({
																					data: { id: dataItem.ven_arc_id, table: 'Archivo', estado: element.flu_acc_sig__edo_id},
																					kendogrid: $("#ListadoContrato").data('kendoGrid'),
																					success: function(){

																						if($("#ListadoOrdenProduccion").data('kendoGrid')){

																							$("#ListadoOrdenProduccion").data('kendoGrid').dataSource.read();

																						}
																					}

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
										title: "Listado Contratos",
										headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Contratos</div>',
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
												template: '<div class="ui label # if(ven_arc_v_orden == 0) { # orange"> Original # } else { # green"> Revisión #= ven_arc_v_orden # # } # </div>',
												hidden: false, sortable: false, filterable: true
											},
											{
												field: "ven_arc_numero", title: 'Numero', width: 150, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Número</div>',
												template: function(dataItem){

													let numero = dataItem.ven_arc_numero + '-' + dataItem.ven_arc_contenedor;

													return numero;

												},
												hidden: false, sortable: false, filterable: true
											},
											{
												field: "ven_arc_fecha_archivo", title: 'Fecha Contrato', width: 200, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Fecha Contrato</div>',
												hidden: false, sortable: false, filterable: true, format: "{0:MMMM dd, yyyy}"
											},
											{
												field: "ven_arc_comprador_nombre", title: 'Comprador', width: 300, attributes:{ style: "text-align: center; white-space:nowrap; overflow: hidden; text-overflow: ellipsis;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Comprador</div>',
												template: function(dataItem){

													let comprador = dataItem.ven_arc_comprador_nombre || dataItem.ven_emp_nombre_c || '-'.repeat(10);

													return comprador;

												},
												hidden: false, sortable: false, filterable: true
											},
											{
												field: "ven_arc_descarga__ven_prt_id", title: 'Puerto Descarga', width: 300, attributes:{ style: "text-align: center; white-space:nowrap; overflow: hidden; text-overflow: ellipsis;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Puerto Descarga</div>',
												template: function(dataItem){

													let descarga = dataItem.ven_arc_descarga || dataItem.ven_prt_nombre_d + ', ' + dataItem.ven_prt_pais_d;

													return descarga;

												},
												hidden: false, sortable: false, filterable: { ui: listadoPuertos }
											},
											{
												field: "", title: 'Orden Producción', width: 150, attributes:{ style: "text-align: center; white-space:nowrap; overflow: hidden; text-overflow: ellipsis;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Orden Producción</div>',
												//template: '# if(ven_ord_prod_id) { # <a onclick="modalVerPdfArchivo(#= ven_ord_prod_id #, '+"'OrdenProduccion'"+');" class="ui icon red label" data-content="Ver" data-variation="tiny red" data-position="top right"><i class="file pdf icon"></i></a> # } else { # <a class="ui icon teal label" data-content="Generar" data-variation="tiny teal" data-position="top right" onclick="crearOrdenProduccionAuto('+"'"+'#= ven_arc_id #'+"'"+')"><i class="clone outline icon"></i></a> # } # ',
												template: function(dataItem){

													if(dataItem.ven_ord_prod_id){

														return '<a onclick="modalVerPdfArchivo('+ dataItem.ven_ord_prod_id +', '+"'OrdenProduccion'"+');" class="ui icon red label" data-content="Ver" data-variation="tiny red" data-position="top right"><i class="file pdf icon"></i></a>';

													}

													if(dataItem.ven_arc__edo_id == {{ constant('ESTADO_FINALIZADO') }} || dataItem.ven_arc__edo_id == {{ constant('ESTADO_ANULADO')}} ){

														return '';

													}

													return '<a class="ui icon teal label" data-content="Generar" data-variation="tiny teal" data-position="top right" onclick="crearOrdenProduccionAuto('+"'"+dataItem.ven_arc_id +"'"+')"><i class="clone outline icon"></i></a>';

												},
												hidden: false, sortable: false, filterable: true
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
											options.table = 'ArchivoVersion';
											options.archivo = e.data.ven_arc_id;
											
											return options;
										},
										fields: {
											id: 'ven_arc_v_id',
											fields: {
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
														field: "", title: "", width: 200, attributes:{ style: "text-align: center;"}, headerAttributes: { style: "text-align: center;" },
														headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Acciones</div>',
														template: '<a class="ui red icon label" data-content="PDF" data-variation="tiny red" data-position="top right" onclick="modalVerPdfArchivo(#= ven_arc_v_id #, '+"'ArchivoVersion'"+');"><i class="file pdf icon"></i></a>',
														hidden: false, sortable: false, filterable: false
													}
												]
											},
											{
												title: "",
												headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">'+e.data.ven_arc_numero+'</div>',
												headerAttributes: { style: "background: white; text-align: center; color: blue;"},
												columns: [
													{
														field: "", title: 'Version', width: 300, attributes:{ style: "text-align: center;" },
														headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Versión</div>',
														template: '<div class="ui label # if(ven_arc_v_orden == 0) { # orange"> Original # } else { # green"> Revisión #= ven_arc_v_orden # # } # </div>',
														hidden: false, sortable: false, filterable: true
													},
													{
														field: "", title: 'Estado', width: 150, attributes:{ style: "text-align: center;" },
														headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
														template: '<div class="ui #= edo_color # label">#= edo_nombre #</div>',
														hidden: false, sortable: false, filterable: true
													},
													{
														field: "ven_arc_v_nombre", title: 'Version', width: 300, attributes:{ style: "text-align: center;" },
														headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Nombre</div>',
														hidden: false, sortable: false, filterable: true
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
					case 'Proforma':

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
											options.table = 'Archivo';
											options.joins = JSON.stringify({puerto_destino: true, empresa_comprador: true, archivo_version: true, orden_produccion: true});
											
											return options;
										}
									},
									serverFiltering: true,
									filter: [ 
										{ field: "ven_arc_tipo", operator: "eq", value: 'Proforma'},
										{ field: "ven_arc__edo_id", operator: "neq", value: 7}
									],
									schema: {
										model: {
											id: 'ven_arc_id',
											fields: {
												estado: { type: 'enums', editable: false },
												ven_arc_numero: { type: 'string', editable: false },
												ven_arc_fecha_archivo: { type: 'date', editable: false },
												ven_arc_comprador_nombre: { type: 'string', editable: false },
												ven_arc_descarga__ven_prt_id: { type: 'enums', editable: false }
											}
										}
									}
								},
								toolbar: [
									{
										template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroProformaNuevo('+ "'" +'Proforma'+"'"+');"><i class="plus icon"></i> Nueva Proforma </a>'+
									  			  '<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabPath +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>',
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
																	
																	return options;
																}
															},
															serverFiltering: true,
															filter: [
																{ field: "estado_actual", operator: "eq", value: dataItem.ven_arc__edo_id},
																{ field: "modulo", operator: "eq", value: {{ constant('MOD_VENTAS') }} }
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
																			actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){ modalRegistroProformaNuevo('',dataItem.ven_arc_id) } });
																			break;
																		default:
																			actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																				
																				modalActualizarEstado({
																					data: { id: dataItem.ven_arc_id, table: 'Archivo', estado: element.flu_acc_sig__edo_id},
																					kendogrid: $("#ListadoProforma").data('kendoGrid'),
																					success: function(){

																						if($("#ListadoOrdenProduccion").data('kendoGrid')){

																							$("#ListadoOrdenProduccion").data('kendoGrid').dataSource.read();

																						}
																					}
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
										title: "Listado Proformas",
										headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Proformas</div>',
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
												template: '<div class="ui label # if(ven_arc_v_orden == 0) { # orange"> Original # } else { # green"> Revisión #= ven_arc_v_orden # # } # </div>',
												hidden: false, sortable: false, filterable: true
											},
											{
												field: "ven_arc_numero", title: 'Numero', width: 150, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Número</div>',
												template: function(dataItem){

													let numero = dataItem.ven_arc_numero + '-' + dataItem.ven_arc_contenedor;

													return numero;

												},
												hidden: false, sortable: false, filterable: true
											},
											{
												field: "ven_arc_fecha_archivo", title: 'Fecha Contrato', width: 200, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Fecha Contrato</div>',
												hidden: false, sortable: false, filterable: true, format: "{0:MMMM dd, yyyy}"
											},
											{
												field: "ven_arc_comprador_nombre", title: 'Comprador', width: 300, attributes:{ style: "text-align: center; white-space:nowrap; overflow: hidden; text-overflow: ellipsis;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Comprador</div>',
												template: function(dataItem){

													let comprador = dataItem.ven_arc_comprador_nombre || dataItem.ven_emp_nombre_c || '-'.repeat(10);

													return comprador;

												},
												hidden: false, sortable: false, filterable: true
											},
											{
												field: "ven_arc_descarga__ven_prt_id", title: 'Puerto Descarga', width: 300, attributes:{ style: "text-align: center; white-space:nowrap; overflow: hidden; text-overflow: ellipsis;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Puerto Descarga</div>',
												template: function(dataItem){

													let descarga = dataItem.ven_arc_descarga || dataItem.ven_prt_nombre_d + ', ' + dataItem.ven_prt_pais_d;

													return descarga;

												},
												hidden: false, sortable: false, filterable: { ui: listadoPuertos }
											},
											{
												field: "", title: 'Orden Producción', width: 150, attributes:{ style: "text-align: center; white-space:nowrap; overflow: hidden; text-overflow: ellipsis;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Orden Producción</div>',
												//template: '# if(ven_ord_prod_id) { # <a onclick="modalVerPdfArchivo(#= ven_ord_prod_id #, '+"'OrdenProduccion'"+');" class="ui icon red label" data-content="Ver" data-variation="tiny red" data-position="top right"><i class="file pdf icon"></i></a> # } else { # <a class="ui icon teal label" data-content="Generar" data-variation="tiny teal" data-position="top right" onclick="crearOrdenProduccionAuto('+"'"+'#= ven_arc_id #'+"'"+')"><i class="clone outline icon"></i></a> # } # ',
												template: function(dataItem){

													if(dataItem.ven_ord_prod_id){

														return '<a onclick="modalVerPdfArchivo('+ dataItem.ven_ord_prod_id +', '+"'OrdenProduccion'"+');" class="ui icon red label" data-content="Ver" data-variation="tiny red" data-position="top right"><i class="file pdf icon"></i></a>';

													}

													if(dataItem.ven_arc__edo_id == {{ constant('ESTADO_FINALIZADO') }} || dataItem.ven_arc__edo_id == {{ constant('ESTADO_ANULADO')}} ){

														return '';

													}

													return '<a class="ui icon teal label" data-content="Generar" data-variation="tiny teal" data-position="top right" onclick="crearOrdenProduccionAuto('+"'"+dataItem.ven_arc_id +"'"+')"><i class="clone outline icon"></i></a>';

												},
												hidden: false, sortable: false, filterable: true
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
											options.table = 'ArchivoVersion';
											options.archivo = e.data.ven_arc_id;
											
											return options;
										},
										fields: {
											id: 'ven_arc_v_id',
											fields: {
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
														field: "", title: "", width: 200, attributes:{ style: "text-align: center;"}, headerAttributes: { style: "text-align: center;" },
														headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Acciones</div>',
														template: '<a class="ui red icon label" data-content="PDF" data-variation="tiny red" data-position="top right" onclick="modalVerPdfArchivo(#= ven_arc_v_id #, '+"'ArchivoVersion'"+');"><i class="file pdf icon"></i></a>',
														hidden: false, sortable: false, filterable: false
													}
												]
											},
											{
												title: "",
												headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">'+e.data.ven_arc_numero+'</div>',
												headerAttributes: { style: "background: white; text-align: center; color: blue;"},
												columns: [
													{
														field: "", title: 'Version', width: 300, attributes:{ style: "text-align: center;" },
														headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Versión</div>',
														template: '<div class="ui label # if(ven_arc_v_orden == 0) { # orange"> Original # } else { # green"> Revisión #= ven_arc_v_orden # # } # </div>',
														hidden: false, sortable: false, filterable: true
													},
													{
														field: "", title: 'Estado', width: 150, attributes:{ style: "text-align: center;" },
														headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
														template: '<div class="ui #= edo_color # label">#= edo_nombre #</div>',
														hidden: false, sortable: false, filterable: true
													},
													{
														field: "ven_arc_v_nombre", title: 'Version', width: 300, attributes:{ style: "text-align: center;" },
														headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Nombre</div>',
														hidden: false, sortable: false, filterable: true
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
					case 'Harina':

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
											options.table = 'Archivo';
											options.joins = JSON.stringify({puerto_destino: true, empresa_comprador: true, archivo_version: true, orden_produccion: true});
											
											return options;
										}
									},
									serverFiltering: true,
									filter: [ 
										{ field: "ven_arc_tipo", operator: "eq", value: 'Harina'},
										{ field: "ven_arc__edo_id", operator: "neq", value: 7}
									],
									schema: {
										model: {
											id: 'ven_arc_id',
											fields: {
												estado: { type: 'enums', editable: false },
												ven_arc_numero: { type: 'string', editable: false },
												ven_arc_fecha_archivo: { type: 'date', editable: false },
												ven_arc_comprador_nombre: { type: 'string', editable: false },
												ven_arc_descarga__ven_prt_id: { type: 'enums', editable: false }
											}
										}
									}
								},
								toolbar: [
									{
										template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroHarinaNuevo('+ "'" +'Harina'+"'"+');"><i class="plus icon"></i> Nueva Contrato Harina </a>'+
									  			  '<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabPath +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>',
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
																	
																	return options;
																}
															},
															serverFiltering: true,
															filter: [
																{ field: "estado_actual", operator: "eq", value: dataItem.ven_arc__edo_id},
																{ field: "modulo", operator: "eq", value: {{ constant('MOD_VENTAS') }} }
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
																			actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){ modalRegistroHarinaNuevo('',dataItem.ven_arc_id) } });
																			break;
																		default:
																			actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																				
																				modalActualizarEstado({
																					data: { id: dataItem.ven_arc_id, table: 'Archivo', estado: element.flu_acc_sig__edo_id},
																					kendogrid: $("#ListadoHarina").data('kendoGrid'),
																					success: function(){

																						if($("#ListadoOrdenProduccion").data('kendoGrid')){

																							$("#ListadoOrdenProduccion").data('kendoGrid').dataSource.read();

																						}
																					}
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
										title: "Listado Proformas",
										headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Contrato Harina</div>',
										headerAttributes: { style: "background: white; text-align: center; color: blue;"},
										columns: [
											{
												field: "estado", title: 'Estado', width: 150, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
												template: '<div class="ui #= edo_color # label">#= edo_nombre #</div>',
												hidden: false, sortable: false,  filterable: { ui: listadoEstados}
											},
											{
												field: "", title: 'Revisión', width: 150, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Revisión</div>',
												template: '<div class="ui label # if(ven_arc_v_orden == 0) { # orange"> Original # } else { # green"> Revisión #= ven_arc_v_orden # # } # </div>',
												hidden: false, sortable: false, filterable: true
											},
											{
												field: "ven_arc_numero", title: 'Numero', width: 150, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Número</div>',
												template: function(dataItem){

													let numero = dataItem.ven_arc_numero + '-' + dataItem.ven_arc_contenedor;

													return numero;

												},
												hidden: false, sortable: false, filterable: true
											},
											{
												field: "ven_arc_fecha_archivo", title: 'Fecha Contrato Harina', width: 200, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Fecha Contrato Harina</div>',
												hidden: false, sortable: false, filterable: true, format: "{0:MMMM dd, yyyy}"
											},
											{
												field: "ven_arc_comprador_nombre", title: 'Comprador', width: 300, attributes:{ style: "text-align: center; white-space:nowrap; overflow: hidden; text-overflow: ellipsis;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Comprador</div>',
												template: function(dataItem){

													let comprador = dataItem.ven_arc_comprador_nombre || dataItem.ven_emp_nombre_c || '-'.repeat(10);

													return comprador;

												},
												hidden: false, sortable: false, filterable: true
											},
											{
												field: "ven_arc_descarga__ven_prt_id", title: 'Puerto Descarga', width: 300, attributes:{ style: "text-align: center; white-space:nowrap; overflow: hidden; text-overflow: ellipsis;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Puerto Descarga</div>',
												template: function(dataItem){

													let descarga = dataItem.ven_arc_descarga || dataItem.ven_prt_nombre_d + ', ' + dataItem.ven_prt_pais_d;

													return descarga;

												},
												hidden: false, sortable: false, filterable: { ui: listadoPuertos }
											},
											{
												field: "", title: 'Orden Producción', width: 150, attributes:{ style: "text-align: center; white-space:nowrap; overflow: hidden; text-overflow: ellipsis;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Orden Producción</div>',
												//template: '# if(ven_ord_prod_id) { # <a onclick="modalVerPdfArchivo(#= ven_ord_prod_id #, '+"'OrdenProduccion'"+');" class="ui icon red label" data-content="Ver" data-variation="tiny red" data-position="top right"><i class="file pdf icon"></i></a> # } else { # <a class="ui icon teal label" data-content="Generar" data-variation="tiny teal" data-position="top right" onclick="crearOrdenProduccionAuto('+"'"+'#= ven_arc_id #'+"'"+')"><i class="clone outline icon"></i></a> # } # ',
												template: function(dataItem){

													if(dataItem.ven_ord_prod_id){

														return '<a onclick="modalVerPdfArchivo('+ dataItem.ven_ord_prod_id +', '+"'OrdenProduccion'"+');" class="ui icon red label" data-content="Ver" data-variation="tiny red" data-position="top right"><i class="file pdf icon"></i></a>';

													}

													if(dataItem.ven_arc__edo_id == {{ constant('ESTADO_FINALIZADO') }} || dataItem.ven_arc__edo_id == {{ constant('ESTADO_ANULADO')}} ){

														return '';

													}

													return '<a class="ui icon teal label" data-content="Generar" data-variation="tiny teal" data-position="top right" onclick="crearOrdenProduccionAuto('+"'"+dataItem.ven_arc_id +"'"+')"><i class="clone outline icon"></i></a>';

												},
												hidden: false, sortable: false, filterable: true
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
											options.table = 'ArchivoVersion';
											options.archivo = e.data.ven_arc_id;
											
											return options;
										},
										fields: {
											id: 'ven_arc_v_id',
											fields: {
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
														field: "", title: "", width: 200, attributes:{ style: "text-align: center;"}, headerAttributes: { style: "text-align: center;" },
														headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Acciones</div>',
														template: '<a class="ui red icon label" data-content="PDF" data-variation="tiny red" data-position="top right" onclick="modalVerPdfArchivo(#= ven_arc_v_id #, '+"'ArchivoVersion'"+');"><i class="file pdf icon"></i></a>',
														hidden: false, sortable: false, filterable: false
													}
												]
											},
											{
												title: "",
												headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">'+e.data.ven_arc_numero+'</div>',
												headerAttributes: { style: "background: white; text-align: center; color: blue;"},
												columns: [
													{
														field: "", title: 'Version', width: 300, attributes:{ style: "text-align: center;" },
														headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Versión</div>',
														template: '<div class="ui label # if(ven_arc_v_orden == 0) { # orange"> Original # } else { # green"> Revisión #= ven_arc_v_orden # # } # </div>',
														hidden: false, sortable: false, filterable: true
													},
													{
														field: "", title: 'Estado', width: 150, attributes:{ style: "text-align: center;" },
														headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
														template: '<div class="ui #= edo_color # label">#= edo_nombre #</div>',
														hidden: false, sortable: false, filterable: true
													},
													{
														field: "ven_arc_v_nombre", title: 'Version', width: 300, attributes:{ style: "text-align: center;" },
														headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Nombre</div>',
														hidden: false, sortable: false, filterable: true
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
					
					case 'OrdenProduccion':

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
											options.table = 'OrdenProduccion';
											options.joins = JSON.stringify({
												archivo: true,
												archivo_empresa_comprador: true,
												archivo_puerto_descarga: true,
												orden_produccion_destino: true,
												orden_produccion_version: true
											});
											
											return options;
										}
									},
									serverFiltering: true,
									filter: [ 
										{ field: "ven_ord_prod__edo_id", operator: "neq", value: 7}
									],
									schema: {
										model: {
											id: 'ven_ord_prod_id',
											fields: {
												estado: { type: 'enums', editable: false },
												ven_ord_prod_numero: { type: 'string', editable: false },
												ven_ord_prod_fecha: { type: 'date', editable: false },
												ven_arc_fecha_archivo: { type: 'date', editable: false },
												ven_ord_prod_cliente: { type: 'string', editable: false },
												ven_ord_prod_productor: { type: 'string', editable: false },
												ven_ord_prod_embarcador: { type: 'string', editable: false },
												ven_ord_prod_destino__ven_prt_id: { type: 'enums', editable: false },
												ven_ord_prod_puerto_embarque: { type: 'string', editable: false }
											}
										}
									}
								},
								toolbar: [
									{
										template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroOrdenProduccion();"><i class="plus icon"></i> Nueva Orden Producción </a>'+
									  			  '<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabPath +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>',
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
																	
																	return options;
																}
															},
															serverFiltering: true,
															filter: [
																{ field: "estado_actual", operator: "eq", value: dataItem.ven_ord_prod__edo_id},
																{ field: "modulo", operator: "eq", value: {{ constant('MOD_VENTAS') }} }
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
																			actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){ modalRegistroOrdenProduccion(dataItem.ven_ord_prod_id) } });
																			break;
																		default:
																			actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																				
																				modalActualizarEstado({
																					data: { id: dataItem.ven_ord_prod_id, table: 'OrdenProduccion', estado: element.flu_acc_sig__edo_id},
																					kendogrid: $("#ListadoOrdenProduccion").data('kendoGrid')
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
										title: "Listado Orden Producción",
										headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Orden Producción</div>',
										headerAttributes: { style: "background: white; text-align: center; color: blue;"},
										columns: [
											{
												field: "estado", title: 'Estado', width: 150, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
												template: '<div class="ui #= edo_color # label">#= edo_nombre #</div>',
												hidden: false, sortable: false, filterable: { ui: listadoEstados}
											},
											{
												field: "", title: 'Revisión', width: 150, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Revisión</div>',
												template: '<div class="ui label # if(ven_ord_prod_v_orden == 0) { # orange"> Original # } else { # green"> Revisión #= ven_ord_prod_v_orden # # } # </div>',
												hidden: false, sortable: false, filterable: true
											},
											{
												field: "ven_arc_numero", title: 'Numero', width: 200, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Numero</div>',
												template: function(dataItem){

													let numero = dataItem.ven_arc_numero + '-' + dataItem.ven_arc_contenedor;

													return numero;

												},
												hidden: false, sortable: false, filterable: true
											},
											{
												field: "", title: 'Fecha Orden Producción', width: 200, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Fecha Orden Producción</div>',
												template: function(dataItem) {
													let fecha = dataItem.ven_ord_prod_fecha || dataItem.ven_arc_fecha_archivo;
													return  kendo.toString(new Date(fecha), "dd 'de' MMMM 'del' yyyy");
												},
												hidden: false, sortable: false, filterable: true, format: "{0:dd 'de' MMMM 'del' yyyy}"
											},
											{
												field: "ven_ord_prod_cliente", title: 'Cliente', width: 300, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Cliente</div>',
												template: function(dataItem){

													let cliente = dataItem.ven_ord_prod_cliente || dataItem.ven_arc_comprador_nombre || dataItem.ven_emp_nombre_c || '---------';

													return cliente;

												},
												hidden: false, sortable: false, filterable: true
											},
											{
												field: "ven_ord_prod_destino__ven_prt_id", title: 'Destino', width: 200, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Destino</div>',
												template: function(dataItem){

													let destino = (dataItem.ven_ord_prod_destino__ven_prt_id) ? dataItem.ven_prt_nombre_od + ', ' + dataItem.ven_prt_pais_od : dataItem.ven_arc_descarga || dataItem.ven_prt_nombre_d + ', ' + dataItem.ven_prt_pais_d;

													return destino;

												},
												hidden: false, sortable: false, filterable: { ui: listadoPuertos }
											},
											{
												field: "ven_ord_prod__ven_arc_tipo", title: 'Archivo', width: 200, attributes:{ style: "text-align: center;" },
												headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Archivo</div>',
												template: '<a onclick="modalVerPdfArchivo(#= ven_arc_id #, '+"'Archivo'"+');" class="ui icon # if(ven_arc_tipo == "Contrato") { # violet # } # # if(ven_arc_tipo == "Proforma") { # olive # } # # if(ven_arc_tipo == "Harina") { # purple # } # label"><i class="file pdf icon"></i> #= ven_arc_tipo #</a>',
												hidden: false, sortable: false, filterable: false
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
											options.table = 'OrdenProduccionVersion';
											options.ordenProduccion = e.data.ven_ord_prod_id;
											
											return options;
										},
										fields: {
											id: 'ven_ord_prod_id',
											fields: {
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
														field: "", title: "", width: 200, attributes:{ style: "text-align: center;"}, headerAttributes: { style: "text-align: center;" },
														headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Acciones</div>',
														template: '<a class="ui red icon label" data-content="PDF" data-variation="tiny red" data-position="top right" onclick="modalVerPdfArchivo(#= ven_ord_prod_v_id #, '+"'OrdenProduccionVersion'"+');"><i class="file pdf icon"></i></a>',
														hidden: false, sortable: false, filterable: false
													}
												]
											},
											{
												title: "",
												headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">'+e.data.ven_arc_numero+'</div>',
												headerAttributes: { style: "background: white; text-align: center; color: blue;"},
												columns: [
													{
														field: "", title: 'Version', width: 300, attributes:{ style: "text-align: center;" },
														headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Versión</div>',
														template: '<div class="ui label # if(ven_ord_prod_v_orden == 0) { # orange"> Original # } else { # green"> Revisión #= ven_ord_prod_v_orden # # } # </div>',
														hidden: false, sortable: false, filterable: true
													},
													{
														field: "", title: 'Estado', width: 150, attributes:{ style: "text-align: center;" },
														headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
														template: '<div class="ui #= edo_color # label">#= edo_nombre #</div>',
														hidden: false, sortable: false, filterable: true
													},
													{
														field: "ven_ord_prod_v_nombre", title: 'Version', width: 300, attributes:{ style: "text-align: center;" },
														headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Nombre</div>',
														hidden: false, sortable: false, filterable: true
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
							autoTabActivation: 'Cuenta',
							onBeforeChange: function(tabRegistro){
								
								$("#menuGeneralRegistro .item").removeClass('active');

							},
							onLoad: function(tabRegistro){

								$("#menuGeneralRegistro .item.header").html($('#menuGeneralRegistro .item.active').html());

							},
							onFirstLoad: function(tabRegistro, parameterArray2, historyEvent2){
								
								switch(tabRegistro){
									case 'Cuenta':

										kendoGridNuevo({
											input: $("#Listado" + tabRegistro),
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
															options.table = 'Cuenta';
															
															return options;
														}
													},
													serverFiltering: true,
													filter: { field: "ven_cuent__edo_id", operator: "neq", value: 7},
													schema: {
														model: {
															id: 'ven_cuent_id',
															fields: {
																ven_cuent_nombre: { type: "string", editable: false },
																ven_cuent_numero: { type: "string", editable: false },
																ven_cuent_code_swift: { type: "string", editable: false },
																ven_cuent_banco_nombre: { type: "string", editable: false }
															}
														}
													}
												},
												toolbar: [
													{
														template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroCuenta();"><i class="plus icon"></i> Nueva Cuenta </a>'+
																  '<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabRegistro +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>'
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
																					
																					return options;
																				}
																			},
																			serverFiltering: true,
																			filter: [
																				{ field: "estado_actual", operator: "eq", value: dataItem.ven_cuent__edo_id},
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
																							actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){ modalRegistroCuenta(dataItem.ven_cuent_id) } });
																							break;
																						default:
																							actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																								
																								modalActualizarEstado({
																									data: { id: dataItem.ven_cuent_id, table: 'Cuenta', estado: element.flu_acc_sig__edo_id},
																									kendogrid: $("#ListadoCuenta").data('kendoGrid')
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
														headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Cuentas</div>',
														headerAttributes: { style: "background: white; text-align: center; color: blue;"},
														columns: [
															{
																field: "", title: 'Estado', width: 150, attributes:{ style: "text-align: center;" },
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
																template: '<div class="ui #= edo_color # label">#= edo_nombre #</div>',
																hidden: true, sortable: false, filterable: true
															},
															{
																field: "ven_cuent_nombre", title: 'Nombre', width: 300, attributes:{ style: "text-align: center;" },
																headerAttributes: { style: "text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Nombre</div>',
																hidden: false, sortable: true, filterable: true
															},
															{
																field: "ven_cuent_numero", title: 'Numero', width: 300, attributes:{ style: "text-align: center;" },
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Número</div>',
																hidden: false, sortable: false, filterable: true
															},
															{
																field: "ven_cuent_code_swift", title: 'SwiftCode', width: 300, attributes:{ style: "text-align: center;" },
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Swift Code</div>',
																hidden: false, sortable: false, filterable: true
															},
															{
																field: "ven_cuent_banco_nombre", title: 'Nombre Banco', width: 200, attributes:{ style: "text-align: center;" },
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Nombre Banco</div>',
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
									case 'Empresa':

										kendoGridNuevo({
											input: $("#Listado" + tabRegistro),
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
															options.table = 'Empresa';
															
															return options;
														}
													},
													serverFiltering: true,
													filter: { field: "ven_emp__edo_id", operator: "neq", value: 7},
													sort: { field: "ven_emp_nombre", dir: "asc" },
													schema: {
														model: {
															id: 'ven_emp_id',
															fields: {
																ven_emp_nombre: { type: "string", editable: false },
																ven_emp_numero_identificacion: { type: "string", editable: false },
																ven_emp_pais: { type: "string", editable: false }
															}
														}
													}
												},
												toolbar: [
													{
														template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroEmpresa();"><i class="plus icon"></i> Nueva Empresa </a>'+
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
																					
																					return options;
																				}
																			},
																			serverFiltering: true,
																			filter: [
																				{ field: "estado_actual", operator: "eq", value: dataItem.ven_emp__edo_id},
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
																							actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){ modalRegistroEmpresa(dataItem.ven_emp_id) } });
																							break;
																						default:
																							actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																								
																								modalActualizarEstado({
																									data: { id: dataItem.ven_emp_id, table: 'Empresa', estado: element.flu_acc_sig__edo_id},
																									kendogrid: $("#ListadoEmpresa").data('kendoGrid')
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
														headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Empresas</div>',
														headerAttributes: { style: "background: white; text-align: center; color: blue;"},
														columns: [
															{
																field: "", title: 'Estado', width: 150, attributes:{ style: "text-align: center;" },
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
																template: '<div class="ui #= edo_color # label">#= edo_nombre #</div>',
																hidden: true, sortable: false, filterable: true
															},
															{
																field: "ven_emp_nombre", title: 'Nombre', width: 300, attributes:{ style: " text-align: left;" },
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Nombre</div>',
																hidden: false, sortable: true, filterable: true
															},
															{
																field: "ven_emp_numero_identificacion", title: 'Identificación', width: 300, attributes:{ style: " text-align: left;" },
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Identificación</div>',
																hidden: false, sortable: false, filterable: true
															},
															{
																field: "ven_emp_pais", title: 'Pais', width: 300, attributes:{ style: " text-align: center;" },
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Pais</div>',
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
									case 'Producto':

										kendoGridNuevo({
											input: $("#Listado" + tabRegistro),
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
															options.table = 'Producto';
															options.joins =  JSON.stringify({ articulo: true });
															
															return options;
														}
													},
													sort: [
														{ field: "ven_prod_titulo", dir: "asc" },
														{ field: "ven_prod_talla", dir: "asc" }
													],
													serverFiltering: true,
													filter: { field: "ven_prod__edo_id", operator: "neq", value: 7},
													schema: {
														model: {
															id: 'ven_prod_id',
															fields: {
																ven_prod_titulo: { type: "string", editable: false },
																ven_prod_nombre: { type: "string", editable: false },
																ven_prod_talla: { type: "string", editable: false },
																art_codigo: { type:"number", editable: false },
																ven_prod_descripcion: { type: "string", editable: false },
															}
														}
													}
												},
												toolbar: [
													{
														template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroProducto();"><i class="plus icon"></i> Nuevo Producto </a>'+
																  '<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabRegistro +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>'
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
																					
																					return options;
																				}
																			},
																			serverFiltering: true,
																			filter: [
																				{ field: "estado_actual", operator: "eq", value: dataItem.ven_prod__edo_id},
																				{
																					logic: 'or',
																					filters: [
																						{ field: "accion", operator: "contains", value: 2}, // editar
																						{ field: "accion", operator: "contains", value: 3}, // eliminar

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
																							actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){ modalRegistroProducto(dataItem.ven_prod_id) } });
																							break;
																						default:
																							actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																								
																								modalActualizarEstado({
																									data: { id: dataItem.ven_prod_id, table: 'Producto', estado: element.flu_acc_sig__edo_id},
																									kendogrid: $("#ListadoProducto").data('kendoGrid')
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
														headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Productos</div>',
														headerAttributes: { style: "background: white; text-align: center; color: blue;"},
														columns: [
															{
																field: "", title: 'Estado', width: 150, attributes:{ style: "text-align: center;" },
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
																template: '<div class="ui #= edo_color # label">#= edo_nombre #</div>',
																hidden: true, sortable: false, filterable: true
															},
															{
																field: "ven_prod_titulo", title: 'Título', width: 300, attributes:{ style: "white-space:nowrap; overflow: hidden; text-overflow: ellipsis;"},
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Título</div>',
																hidden: false, sortable: true, filterable: true
															},
															{
																field: "ven_prod_nombre", title: 'Nombre', width: 200, attributes:{ style: "white-space:nowrap; overflow: hidden; text-overflow: ellipsis;"},
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Nombre</div>',
																hidden: false, sortable: false, filterable: true
															},
															{
																field: "ven_prod_talla", title: 'Talla', width: 150, attributes:{ style: "white-space:nowrap; overflow: hidden; text-overflow: ellipsis;"},
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Talla</div>',
																hidden: false, sortable: true, filterable: true
															},
															{
																field: "art_codigo", title: 'Código', width: 200, attributes:{ style: "text-align: center; white-space:nowrap; overflow: hidden; text-overflow: ellipsis;" },
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Código</div>',
																hidden: false, sortable: false, filterable: true
															},
															{
																field: "ven_prod_descripcion", title: 'Descripción', width: 500, attributes:{ style: "text-align: center; white-space:nowrap; overflow: hidden; text-overflow: ellipsis;" },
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
									case 'Puerto':

										kendoGridNuevo({
											input: $("#Listado" + tabRegistro),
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
															options.table = 'Puerto';
															
															return options;
														}
													},
													serverFiltering: true,
													filter: { field: "ven_prt__edo_id", operator: "neq", value: 7},
													schema: {
														model: {
															id: 'ven_prt_id',
															fields: {
																ven_prt_nombre: { type: "string", editable: false },
																ven_prt_pais: { type: "string", editable: false },
															}
														}
													}
												},
												toolbar: [
													{
														template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroPuerto();"><i class="plus icon"></i> Nuevo Puerto </a>'+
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
																					
																					return options;
																				}
																			},
																			serverFiltering: true,
																			filter: [
																				{ field: "estado_actual", operator: "eq", value: dataItem.ven_prt__edo_id},
																				{
																					logic: 'or',
																					filters: [
																						{ field: "accion", operator: "contains", value: 2}, // editar
																						{ field: "accion", operator: "contains", value: 3}, // eliminar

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
																							actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){ modalRegistroPuerto(dataItem.ven_prt_id) } });
																							break;
																						default:
																							actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																								
																								modalActualizarEstado({
																									data: { id: dataItem.ven_prt_id, table: 'Puerto', estado: element.flu_acc_sig__edo_id},
																									kendogrid: $("#ListadoPuerto").data('kendoGrid')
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
														headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Puertos</div>',
														headerAttributes: { style: "background: white; text-align: center; color: blue;"},
														columns: [
															{
																field: "", title: 'Estado', width: 150, attributes:{ style: "text-align: center;" },
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
																template: '<div class="ui #= edo_color # label">#= edo_nombre #</div>',
																hidden: true, sortable: false, filterable: true
															},
															{
																field: "ven_prt_nombre", title: 'Nombre', width: 300, attributes:{ style: "text-align: center;" },
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Nombre</div>',
																hidden: false, sortable: true, filterable: true
															},
															{
																field: "ven_prt_pais", title: 'Pais', width: 500, attributes:{ style: "text-align: center; white-space:nowrap; overflow: hidden; text-overflow: ellipsis;" },
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Pais</div>',
																hidden: false, sortable: true, filterable: true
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
									case 'Unidad':

										kendoGridNuevo({
											input: $("#Listado" + tabRegistro),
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
															options.table = 'Unidad';
															
															return options;
														}
													},
													serverFiltering: true,
													filter: { field: "ven_uni__edo_id", operator: "neq", value: 7},
													schema: {
														model: {
															id: 'ven_uni_id',
															fields: {
																ven_uni_descripcion: { type: "string", editable: false }
															}
														}
													}
												},
												toolbar: [
													{
														template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroUnidad();"><i class="plus icon"></i> Nueva Unidad </a>'+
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
																					
																					return options;
																				}
																			},
																			serverFiltering: true,
																			filter: [
																				{ field: "estado_actual", operator: "eq", value: dataItem.ven_uni__edo_id},
																				{
																					logic: 'or',
																					filters: [
																						{ field: "accion", operator: "contains", value: 2}, // editar
																						{ field: "accion", operator: "contains", value: 3}, // eliminar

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
																							actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){ modalRegistroUnidad(dataItem.ven_uni_id) } });
																							break;
																						default:
																							actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																								
																								modalActualizarEstado({
																									data: { id: dataItem.ven_uni_id, table: 'Unidad', estado: element.flu_acc_sig__edo_id},
																									kendogrid: $("#ListadoUnidad").data('kendoGrid')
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
														headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Unidades</div>',
														headerAttributes: { style: "background: white; text-align: center; color: blue;"},
														columns: [
															{
																field: "", title: 'Estado', width: 150, attributes:{ style: "text-align: center;" },
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
																template: '<div class="ui #= edo_color # label">#= edo_nombre #</div>',
																hidden: true, sortable: false, filterable: true
															},
															{
																field: "ven_uni_descripcion", title: 'Nombre', width: 300, attributes:{ style: "text-align: center;" },
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Descripción</div>',
																hidden: false, sortable: true, filterable: true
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
									case 'Identificacion':

										kendoGridNuevo({
											input: $("#Listado" + tabRegistro),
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
															options.table = 'Identificacion';
															
															return options;
														}
													},
													serverFiltering: true,
													filter: { field: "ven_ide__edo_id", operator: "neq", value: 7},
													schema: {
														model: {
															id: 'ven_ide_id',
															fields: {
																ven_ide_descripcion: { type: "string", editable: false }
															}
														}
													}
												},
												toolbar: [
													{
														template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroIdentificacion();"><i class="plus icon"></i> Nuevo Tipo Identificación </a>'+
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
																					
																					return options;
																				}
																			},
																			serverFiltering: true,
																			filter: [
																				{ field: "estado_actual", operator: "eq", value: dataItem.ven_ide__edo_id},
																				{
																					logic: 'or',
																					filters: [
																						{ field: "accion", operator: "contains", value: 2}, // editar
																						{ field: "accion", operator: "contains", value: 3}, // eliminar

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
																							actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){ modalRegistroIdentificacion(dataItem.ven_ide_id) } });
																							break;
																						default:
																							actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																								
																								modalActualizarEstado({
																									data: { id: dataItem.ven_ide_id, table: 'Identificacion', estado: element.flu_acc_sig__edo_id},
																									kendogrid: $("#ListadoIdentificacion").data('kendoGrid')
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
														headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Tipos de Identificación</div>',
														headerAttributes: { style: "background: white; text-align: center; color: blue;"},
														columns: [
															{
																field: "", title: 'Estado', width: 150, attributes:{ style: "text-align: center;" },
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
																template: '<div class="ui #= edo_color # label">#= edo_nombre #</div>',
																hidden: true, sortable: false, filterable: true
															},
															{
																field: "ven_ide_descripcion", title: 'Nombre', width: 300, attributes:{ style: "text-align: center;" },
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Descripción</div>',
																hidden: false, sortable: true, filterable: true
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
									case 'Incotermino':

										kendoGridNuevo({
											input: $("#Listado" + tabRegistro),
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
															options.table = 'Incotermino';
															
															return options;
														}
													},
													serverFiltering: true,
													filter: { field: "ven_inc__edo_id", operator: "neq", value: 7},
													schema: {
														model: {
															id: 'ven_inc_id',
															fields: {
																ven_inc_descripcion: { type: "string", editable: false }
															}
														}
													}
												},
												toolbar: [
													{
														template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroIncotermino();"><i class="plus icon"></i> Nuevo Incoterm </a>'+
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
																					
																					return options;
																				}
																			},
																			serverFiltering: true,
																			filter: [
																				{ field: "estado_actual", operator: "eq", value: dataItem.ven_inc__edo_id},
																				{
																					logic: 'or',
																					filters: [
																						{ field: "accion", operator: "contains", value: 2}, // editar
																						{ field: "accion", operator: "contains", value: 3}, // eliminar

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
																							actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){ modalRegistroIncotermino(dataItem.ven_inc_id) } });
																							break;
																						default:
																							actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																								
																								modalActualizarEstado({
																									data: { id: dataItem.ven_inc_id, table: 'Incotermino', estado: element.flu_acc_sig__edo_id},
																									kendogrid: $("#ListadoIncotermino").data('kendoGrid')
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
														headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Incoterminos</div>',
														headerAttributes: { style: "background: white; text-align: center; color: blue;"},
														columns: [
															{
																field: "", title: 'Estado', width: 150, attributes:{ style: "text-align: center;" },
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
																template: '<div class="ui #= edo_color # label">#= edo_nombre #</div>',
																hidden: true, sortable: false, filterable: true
															},
															{
																field: "ven_inc_descripcion", title: 'Descripcion', width: 300, attributes:{ style: "text-align: center;" },
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Descripción</div>',
																hidden: false, sortable: true, filterable: true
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
									case 'CondicionAdicional':

										kendoGridNuevo({
											input: $("#Listado" + tabRegistro),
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
															options.table = 'CondicionAdicional';
															
															return options;
														}
													},
													serverFiltering: true,
													filter: { field: "ven_cond_adc__edo_id", operator: "neq", value: 7},
													schema: {
														model: {
															id: 'ven_cond_adc_id',
															fields: {
																ven_cond_adc_descripcion: { type: "string", editable: false }
															}
														}
													}
												},
												toolbar: [
													{
														template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroCondicionAdicional();"><i class="plus icon"></i> Nueva Condicion Adicional </a>'+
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
																					
																					return options;
																				}
																			},
																			serverFiltering: true,
																			filter: [
																				{ field: "estado_actual", operator: "eq", value: dataItem.ven_cond_adc__edo_id},
																				{
																					logic: 'or',
																					filters: [
																						{ field: "accion", operator: "contains", value: 2}, // editar
																						{ field: "accion", operator: "contains", value: 3}, // eliminar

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
																							actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){ modalRegistroCondicionAdicional(dataItem.ven_cond_adc_id) } });
																							break;
																						default:
																							actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																								
																								modalActualizarEstado({
																									data: { id: dataItem.ven_cond_adc_id, table: 'CondicionAdicional', estado: element.flu_acc_sig__edo_id},
																									kendogrid: $("#ListadoCondicionAdicional").data('kendoGrid')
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
														headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Condiciones Adicionales</div>',
														headerAttributes: { style: "background: white; text-align: center; color: blue;"},
														columns: [
															{
																field: "", title: 'Estado', width: 150, attributes:{ style: "text-align: center;" },
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
																template: '<div class="ui #= edo_color # label">#= edo_nombre #</div>',
																hidden: true, sortable: false, filterable: true
															},
															{
																field: "ven_cond_adc_descripcion", title: 'Descripcion', width: 300, attributes:{ style: "white-space:nowrap; overflow: hidden; text-overflow: ellipsis;"},
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Descripción</div>',
																hidden: false, sortable: true, filterable: true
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
									case 'CondicionEspecial':

										kendoGridNuevo({
											input: $("#Listado" + tabRegistro),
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
															options.table = 'CondicionEspecial';
															
															return options;
														}
													},
													serverFiltering: true,
													filter: { field: "ven_cond_esp__edo_id", operator: "neq", value: 7},
													schema: {
														model: {
															id: 'ven_cond_esp_id',
															fields: {
																ven_cond_esp_descripcion: { type: "string", editable: false }
															}
														}
													}
												},
												toolbar: [
													{
														template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroCondicionEspecial();"><i class="plus icon"></i> Nueva Condicion Especial </a>'+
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
																					
																					return options;
																				}
																			},
																			serverFiltering: true,
																			filter: [
																				{ field: "estado_actual", operator: "eq", value: dataItem.ven_cond_esp__edo_id},
																				{
																					logic: 'or',
																					filters: [
																						{ field: "accion", operator: "contains", value: 2}, // editar
																						{ field: "accion", operator: "contains", value: 3}, // eliminar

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
																							actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){ modalRegistroCondicionEspecial(dataItem.ven_cond_esp_id) } });
																							break;
																						default:
																							actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																								
																								modalActualizarEstado({
																									data: { id: dataItem.ven_cond_esp_id, table: 'CondicionEspecial', estado: element.flu_acc_sig__edo_id},
																									kendogrid: $("#ListadoCondicionEspecial").data('kendoGrid')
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
														headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Condiciones Especiales</div>',
														headerAttributes: { style: "background: white; text-align: center; color: blue;"},
														columns: [
															{
																field: "", title: 'Estado', width: 150, attributes:{ style: "text-align: center;" },
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
																template: '<div class="ui #= edo_color # label">#= edo_nombre #</div>',
																hidden: true, sortable: false, filterable: true
															},
															{
																field: "ven_cond_esp_descripcion", title: 'Descripcion', width: 300, attributes:{ style: "white-space:nowrap; overflow: hidden; text-overflow: ellipsis;"},
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Descripción</div>',
																hidden: false, sortable: true, filterable: true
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
									case 'Documento':

										kendoGridNuevo({
											input: $("#Listado" + tabRegistro),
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
															options.table = 'Documento';
															
															return options;
														}
													},
													serverFiltering: true,
													filter: { field: "ven_doc__edo_id", operator: "neq", value: 7},
													schema: {
														model: {
															id: 'ven_doc_id',
															fields: {
																ven_doc_descripcion: { type: "string", editable: false }
															}
														}
													}
												},
												toolbar: [
													{
														template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroDocumento();"><i class="plus icon"></i> Nuevo Documento </a>'+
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
																					
																					return options;
																				}
																			},
																			serverFiltering: true,
																			filter: [
																				{ field: "estado_actual", operator: "eq", value: dataItem.ven_doc__edo_id},
																				{
																					logic: 'or',
																					filters: [
																						{ field: "accion", operator: "contains", value: 2}, // editar
																						{ field: "accion", operator: "contains", value: 3}, // eliminar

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
																							actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){ modalRegistroDocumento(dataItem.ven_doc_id) } });
																							break;
																						default:
																							actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																								
																								modalActualizarEstado({
																									data: { id: dataItem.ven_doc_id, table: 'Documento', estado: element.flu_acc_sig__edo_id},
																									kendogrid: $("#ListadoDocumento").data('kendoGrid')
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
														headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Documentos</div>',
														headerAttributes: { style: "background: white; text-align: center; color: blue;"},
														columns: [
															{
																field: "", title: 'Estado', width: 150, attributes:{ style: "text-align: center;" },
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
																template: '<div class="ui #= edo_color # label">#= edo_nombre #</div>',
																hidden: true, sortable: false, filterable: true
															},
															{
																field: "ven_doc_descripcion", title: 'Descripcion', width: 300, attributes:{ style: "white-space:nowrap; overflow: hidden; text-overflow: ellipsis;"},
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Descripción</div>',
																hidden: false, sortable: true, filterable: true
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
									case 'Detalle':

										kendoGridNuevo({
											input: $("#Listado" + tabRegistro),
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
															options.table = 'Detalle';
															
															return options;
														}
													},
													serverFiltering: true,
													filter: { field: "ven_det__edo_id", operator: "neq", value: 7},
													schema: {
														model: {
															id: 'ven_det_id',
															fields: {
																ven_det_descripcion: { type: "string", editable: false }
															}
														}
													}
												},
												toolbar: [
													{
														template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroDetalle();"><i class="plus icon"></i> Nueva Forma de Pago </a>'+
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
																					
																					return options;
																				}
																			},
																			serverFiltering: true,
																			filter: [
																				{ field: "estado_actual", operator: "eq", value: dataItem.ven_det__edo_id},
																				{
																					logic: 'or',
																					filters: [
																						{ field: "accion", operator: "contains", value: 2}, // editar
																						{ field: "accion", operator: "contains", value: 3}, // eliminar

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
																							actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){ modalRegistroDetalle(dataItem.ven_det_id) } });
																							break;
																						default:
																							actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																								
																								modalActualizarEstado({
																									data: { id: dataItem.ven_det_id, table: 'Detalle', estado: element.flu_acc_sig__edo_id},
																									kendogrid: $("#ListadoDetalle").data('kendoGrid')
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
														headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Forma de Pago</div>',
														headerAttributes: { style: "background: white; text-align: center; color: blue;"},
														columns: [
															{
																field: "", title: 'Estado', width: 150, attributes:{ style: "text-align: center;" },
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
																template: '<div class="ui #= edo_color # label">#= edo_nombre #</div>',
																hidden: true, sortable: false, filterable: true
															},
															{
																field: "ven_det_descripcion", title: 'Nombre', width: 300, attributes:{ style: "text-align: center;" },
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Descripción</div>',
																hidden: false, sortable: true, filterable: true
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
									case 'Direccion':

										kendoGridNuevo({
											input: $("#Listado" + tabRegistro),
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
															options.table = 'Direccion';
															
															return options;
														}
													},
													serverFiltering: true,
													filter: { field: "ven_dir__edo_id", operator: "neq", value: 7},
													schema: {
														model: {
															id: 'ven_dir_id',
															fields: {
																ven_dir_descripcion: { type: "string", editable: false }
															}
														}
													}
												},
												toolbar: [
													{
														template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroDireccion();"><i class="plus icon"></i> Nueva Dirección </a>'+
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
																					
																					return options;
																				}
																			},
																			serverFiltering: true,
																			filter: [
																				{ field: "estado_actual", operator: "eq", value: dataItem.ven_dir__edo_id},
																				{
																					logic: 'or',
																					filters: [
																						{ field: "accion", operator: "contains", value: 2}, // editar
																						{ field: "accion", operator: "contains", value: 3}, // eliminar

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
																							actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){ modalRegistroDireccion(dataItem.ven_dir_id) } });
																							break;
																						default:
																							actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																								
																								modalActualizarEstado({
																									data: { id: dataItem.ven_dir_id, table: 'Direccion', estado: element.flu_acc_sig__edo_id},
																									kendogrid: $("#ListadoDireccion").data('kendoGrid')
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
														headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Dirección</div>',
														headerAttributes: { style: "background: white; text-align: center; color: blue;"},
														columns: [
															{
																field: "", title: 'Estado', width: 150, attributes:{ style: "text-align: center;" },
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
																template: '<div class="ui #= edo_color # label">#= edo_nombre #</div>',
																hidden: true, sortable: false, filterable: true
															},
															{
																field: "ven_dir_descripcion", title: 'Descripcion', width: 300, attributes:{ style: "text-align: center;" },
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Descripción</div>',
																hidden: false, sortable: true, filterable: true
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
									case 'Empaque':

										kendoGridNuevo({
											input: $("#Listado" + tabRegistro),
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
															options.table = 'Empaque';
															
															return options;
														}
													},
													serverFiltering: true,
													filter: { field: "ven_epq__edo_id", operator: "neq", value: 7},
													schema: {
														model: {
															id: 'ven_epq_id',
															fields: {
																ven_epq_descripcion: { type: "string", editable: false }
															}
														}
													}
												},
												toolbar: [
													{
														template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroEmpaque();"><i class="plus icon"></i> Nuevo Empaque </a>'+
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
																					
																					return options;
																				}
																			},
																			serverFiltering: true,
																			filter: [
																				{ field: "estado_actual", operator: "eq", value: dataItem.ven_epq__edo_id},
																				{
																					logic: 'or',
																					filters: [
																						{ field: "accion", operator: "contains", value: 2}, // editar
																						{ field: "accion", operator: "contains", value: 3}, // eliminar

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
																							actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){ modalRegistroEmpaque(dataItem.ven_epq_id) } });
																							break;
																						default:
																							actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																								
																								modalActualizarEstado({
																									data: { id: dataItem.ven_epq_id, table: 'Empaque', estado: element.flu_acc_sig__edo_id},
																									kendogrid: $("#ListadoEmpaque").data('kendoGrid')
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
														headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Empaque</div>',
														headerAttributes: { style: "background: white; text-align: center; color: blue;"},
														columns: [
															{
																field: "", title: 'Estado', width: 150, attributes:{ style: "text-align: center;" },
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
																template: '<div class="ui #= edo_color # label">#= edo_nombre #</div>',
																hidden: true, sortable: false, filterable: true
															},
															{
																field: "ven_epq_descripcion", title: 'Descripcion', width: 300, attributes:{ style: "text-align: center;" },
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Descripción</div>',
																hidden: false, sortable: true, filterable: true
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
									case 'Responsable':

										kendoGridNuevo({
											input: $("#Listado" + tabRegistro),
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
															options.table = 'Responsable';
															
															return options;
														}
													},
													serverFiltering: true,
													filter: { field: "ven_resp__edo_id", operator: "neq", value: 7},
													schema: {
														model: {
															id: 'ven_resp_id',
															fields: {
																ven_resp_descripcion: { type: "string", editable: false },
																ven_resp_area: { type: 'string', editable: false}
															}
														}
													}
												},
												toolbar: [
													{
														template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroResponsable();"><i class="plus icon"></i> Nuevo Responsable </a>'+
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
																					
																					return options;
																				}
																			},
																			serverFiltering: true,
																			filter: [
																				{ field: "estado_actual", operator: "eq", value: dataItem.ven_resp__edo_id},
																				{
																					logic: 'or',
																					filters: [
																						{ field: "accion", operator: "contains", value: 2}, // editar
																						{ field: "accion", operator: "contains", value: 3}, // eliminar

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
																							actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){ modalRegistroResponsable(dataItem.ven_resp_id) } });
																							break;
																						default:
																							actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																								
																								modalActualizarEstado({
																									data: { id: dataItem.ven_resp_id, table: 'Responsable', estado: element.flu_acc_sig__edo_id},
																									kendogrid: $("#ListadoResponsable").data('kendoGrid')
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
																						y: 5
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
														headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Responsables</div>',
														headerAttributes: { style: "background: white; text-align: center; color: blue;"},
														columns: [
															{
																field: "", title: 'Estado', width: 150, attributes:{ style: "text-align: center;" },
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
																template: '<div class="ui #= edo_color # label">#= edo_nombre #</div>',
																hidden: true, sortable: false, filterable: true
															},
															{
																field: "ven_resp_descripcion", title: 'Descripcion', width: 300, attributes:{ style: "text-align: center;" },
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Nombre</div>',
																hidden: false, sortable: true, filterable: true
															},
															{
																field: "ven_resp_area", title: 'Área', width: 300, attributes:{ style: "text-align: center;" },
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Área</div>',
																hidden: false, sortable: false, filterable: true // filterable: { ui: listadoEmpresaAreas }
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
									case 'Indicacion':

										kendoGridNuevo({
											input: $("#Listado" + tabRegistro),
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
															options.table = 'Indicacion';
															
															return options;
														}
													},
													serverFiltering: true,
													filter: { field: "ven_ind__edo_id", operator: "neq", value: 7},
													schema: {
														model: {
															id: 'ven_ind_id',
															fields: {
																ven_ind_descripcion: { type: "string", editable: false }
															}
														}
													}
												},
												toolbar: [
													{
														template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroIndicacion();"><i class="plus icon"></i> Nueva Indicacion </a>'+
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
																					
																					return options;
																				}
																			},
																			serverFiltering: true,
																			filter: [
																				{ field: "estado_actual", operator: "eq", value: dataItem.ven_ind__edo_id},
																				{
																					logic: 'or',
																					filters: [
																						{ field: "accion", operator: "contains", value: 2}, // editar
																						{ field: "accion", operator: "contains", value: 3}, // eliminar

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
																							actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){ modalRegistroIndicacion(dataItem.ven_ind_id) } });
																							break;
																						default:
																							actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																								
																								modalActualizarEstado({
																									data: { id: dataItem.ven_ind_id, table: 'Indicacion', estado: element.flu_acc_sig__edo_id},
																									kendogrid: $("#ListadoIndicacion").data('kendoGrid')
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
														headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Indicaciones</div>',
														headerAttributes: { style: "background: white; text-align: center; color: blue;"},
														columns: [
															{
																field: "", title: 'Estado', width: 150, attributes:{ style: "text-align: center;" },
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
																template: '<div class="ui #= edo_color # label">#= edo_nombre #</div>',
																hidden: true, sortable: false, filterable: true
															},
															{
																field: "ven_ind_descripcion", title: 'Descripcion', width: 300, attributes:{ style: "white-space:nowrap; overflow: hidden; text-overflow: ellipsis;"}, 
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Descripción</div>',
																hidden: false, sortable: false, filterable: true, encoded: false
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
									case 'Comentario':

										kendoGridNuevo({
											input: $("#Listado" + tabRegistro),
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
															options.table = 'Comentario';
															
															return options;
														}
													},
													serverFiltering: true,
													filter: { field: "ven_com__edo_id", operator: "neq", value: 7},
													schema: {
														model: {
															id: 'ven_com_id',
															fields: {
																ven_com_descripcion: { type: "string", editable: false }
															}
														}
													}
												},
												toolbar: [
													{
														template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroComentario();"><i class="plus icon"></i> Nuevo Comentario </a>'+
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
																					
																					return options;
																				}
																			},
																			serverFiltering: true,
																			filter: [
																				{ field: "estado_actual", operator: "eq", value: dataItem.ven_com__edo_id},
																				{
																					logic: 'or',
																					filters: [
																						{ field: "accion", operator: "contains", value: 2}, // editar
																						{ field: "accion", operator: "contains", value: 3}, // eliminar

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
																							actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){ modalRegistroComentario(dataItem.ven_com_id) } });
																							break;
																						default:
																							actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																								
																								modalActualizarEstado({
																									data: { id: dataItem.ven_com_id, table: 'Comentario', estado: element.flu_acc_sig__edo_id},
																									kendogrid: $("#ListadoComentario").data('kendoGrid')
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
														headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Comentarios</div>',
														headerAttributes: { style: "background: white; text-align: center; color: blue;"},
														columns: [
															{
																field: "", title: 'Estado', width: 150, attributes:{ style: "text-align: center;" },
																headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
																template: '<div class="ui #= edo_color # label">#= edo_nombre #</div>',
																hidden: true, sortable: false, filterable: true
															},
															{
																field: "ven_com_descripcion", title: 'Descripcion', width: 300, headerAttributes: { style: " text-align: center;" }, 
																headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Descripción</div>',
																hidden: false, sortable: false, filterable: true, encoded: false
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

	function listadoPuertos(element){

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
						options.table = 'Puerto';
						
						return options;
					}
				},
				schema: {
					data: 'data',
					total: 'count',
					model: {
						id: 'ven_prt_id',
						fields: {
							ven_prt_nombre: { type: 'string', editable: false },
							ven_prt_pais: { type: 'string', editable: false }
						}
					}
				}
			},
			template: "#= ven_prt_nombre #, #= ven_prt_pais #",
			valueTemplate: "#= ven_prt_nombre #, #= ven_prt_pais #",
			dataTextField: "ven_prt_nombre",
			dataValueField: "ven_prt_id",
			optionLabel: "-- Seleccione --",
			optionLabelTemplate: "-- Seleccione --",
			filter: "contains",
			height: 400
		});

	}

	function listadoEmpresaAreas(element){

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
						options.table = 'EmpresaArea';
						
						return options;
					}
				},
				schema: {
					data: 'data',
					total: 'count',
					model: {
						id: 'ema_id',
						fields: {
							ema_area: { type: 'string', editable: false }
						}
					}
				}
			},
			dataTextField: "ema_area",
			dataValueField: "ema_id",
			optionLabel: "-- Seleccione --",
			optionLabelTemplate: "-- Seleccione --",
			filter: "contains",
			height: 400
		});

	}

	function modalVerPdfArchivo(id = '', table = ''){


		let modalVerPdf = modalRegistro({
            modal: {
				id: 'modalPdf',
				classTitle: 'hidden',
				blurring: true,
				closable: true,
				classContent: 'scrolling',
				styles: function(modal){

					modal.css('height', '80%');
					modal.find('.content').css('height', '100%');
					modal.find('.content').css('max-height', '100%');
					modal.find('.content').css('padding', 'unset');

				},
                content: [
                    {
						type: 'pdfviewer',
						id: 'viewerPdfArchivo',
						pdfviewer: {
							toolbar: {
								items: ["spacer", { type: "button", icon: 'download', click: function () {

										let uiModal = $("#modalPdf");
									
										toastDescarga(id, table, uiModal);

									}
								}]
							},
							width: '100%',
							height: '100%'
						}
					}
                ],
				onShow: function(){

					let dimmerVerPdfArchivo = $(this).dimmer({
						dimmerName: 'dimmerVerPdfArchivo',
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

					$(this).find("#viewerPdfArchivo").data("kendoPDFViewer").fromFile('/ventas/wsg/procesos-venta/point-pdf-viewer?'+ table +'='+id);

				},
				onHide: function(){

				},
				onHidden: function(){

					$(this).remove();

				}
            }
        });
		
	}

	function toastDescarga(id, table, modal){

		if(id == undefined || id == null || id == '') return;

		let loading = modal.dimmer({
			dimmerName: 'dimmerDescargarArchivo',
			closable: false,
			displayLoader: true,
			loaderVariation: 'slow blue medium elastic',
			loaderText: 'Preparando Archivo...'
		}).dimmer('show');

		$.ajax({
			method: 'post',
			url: '/ventas/wsg/procesos-venta/seleccionar-datos',
			data: { id: id, table: table, joins: JSON.stringify({
				 archivo: true,
				 empresa_comprador: true,
				 archivo_empresa_comprador: true, 
				 archivo_version: true,
				 orden_produccion: true,
				 orden_produccion_version: true
				 }) 
			},
		}).done(function(jsn){

			let nombreArchivo = '';

			(table == 'Archivo') ? nombreArchivo =  jsn.datos.ven_arc_numero + '-' + jsn.datos.ven_arc_contenedor + '-' + (jsn.datos.ven_arc_comprador_nombre || jsn.datos.ven_emp_nombre_c) + ((jsn.datos.ven_arc_v_orden != 0) ? ' (Rev '+ jsn.datos.ven_arc_v_orden +')' : '') + '.pdf' : '';
			(table == 'OrdenProduccion') ? nombreArchivo =  'OP-'+jsn.datos.ven_arc_numero + '-' + jsn.datos.ven_arc_contenedor + '-' + (jsn.datos.ven_ord_prod_cliente || jsn.datos.ven_arc_comprador_nombre || jsn.datos.ven_emp_nombre_c) + ((jsn.datos.ven_ord_prod_v_orden != 0) ? ' (Rev '+ jsn.datos.ven_ord_prod_v_orden +')' : '') + '.pdf' : '';

			(table == 'ArchivoVersion') ? nombreArchivo =  jsn.datos.ven_arc_numero + '-' + jsn.datos.ven_arc_contenedor  + '-' +  (jsn.datos.ven_arc_comprador_nombre || jsn.datos.ven_emp_nombre_c) + ((jsn.datos.ven_arc_v_orden != 0) ? ' (Rev '+ jsn.datos.ven_arc_v_orden +')' : '') + '.pdf' : '';
			(table == 'OrdenProduccionVersion') ? nombreArchivo =  'OP-'+jsn.datos.ven_arc_numero + '-' + jsn.datos.ven_arc_contenedor + '-' + (jsn.datos.ven_ord_prod_cliente || jsn.datos.ven_arc_comprador_nombre || jsn.datos.ven_emp_nombre_c) + ((jsn.datos.ven_ord_prod_v_orden != 0) ? ' (Rev '+ jsn.datos.ven_ord_prod_v_orden +')' : '') + '.pdf' : '';

			$.toast({
				message:'<label>Nombre del Archivo</label><div class="ui fluid input"><input type="text" value="' + nombreArchivo + '" placeholder="Automatico"></div>',
				displayTime: 0,
				position: 'top attached',
				context: modal,
				class: '',
				classActions: 'bottom attached',
				showProgress: 'bottom',
				classProgress: 'teal',		
				actions: [
					{
						text: 'Descargar',
						class: 'green',
						icon: 'file pdf outline',
						click: function(){

							$.fileDownload('/ventas/wsg/procesos-venta/descargar-pdf',{
								data:{ idFile: id, table: table, nameFile: $(this).find('input').val() },
								httpMethod: 'POST'
							});

							$.toast({
								class: 'success',
								message: 'Descarga en Proceso',
								displayTime: 5000,
								showProgress: 'bottom',
								classProgress: 'black'
							});

						}
					},
					{
						text: 'Cancelar',
						class: 'red',
						icon: 'times',
						click: function(){
							
						}
					}
				],
				onHide: function(){
					loading.dimmer('hide');
				}
			});

		});

		

	}

    /*           Funciones para gestion de los datos a usar           */
	//--------------------- Funciones Cuenta -------------------------//
	
	function modalRegistroCuenta(id){
        
        let modalCuenta = modalRegistro({
            modal: {
				id: 'modalCuenta',
                title: {
                    icon: 'money check',
                    content: 'Registro Cuenta'
                },
				blurring: true,
				closable: true,
				classContent: 'scrolling',
                content: [
                    {
                        type: 'form',
                        id: 'formRegistroCuenta',
                        fields: [
                            {
                                type: 'hidden',
                                name: 'ven_cuent_id',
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
                                        type: 'text',
                                        name: 'ven_cuent_banco_nombre',
                                        label: 'Banco - Nombre',
                                        validation: {
											rules: [
												{ type: 'empty' }
											]
										}
                                    },
                                    {
                                        type: 'text',
                                        name: 'ven_cuent_banco_direccion',
                                        label: 'Banco - Dirección',
                                        validation: {
                                            rules: [
                                                { type: 'empty' }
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
                                        type: 'text',
                                        name: 'ven_cuent_banco_pais',
                                        label: 'Banco - País',
                                        validation: {
											rules: [
												{ type: 'empty' }
											]
										}
                                    },
                                    {
                                        type: 'text',
                                        name: 'ven_cuent_banco_ciudad',
                                        label: 'Banco - Ciudad',
                                        validation: {
                                            optional: true,
											rules: [
												{ type: 'empty' }
											]
										}
                                    },
                                    {
                                        type: 'text',
                                        name: 'ven_cuent_banco_codigo_postal',
                                        label: 'Banco - Código Postal',
                                        validation: {
                                            optional: true,
                                            rules: [
                                                { type: 'empty' }
                                            ]
                                        }
                                    }
                                ]
                            },
                            {
                                type: 'fields',
                                count: 'two',
                                fields: [
                                    {
                                        type: 'text',
                                        name: 'ven_cuent_code_swift',
                                        label: 'Banco - Code Swift',
                                        validation: {
											rules: [
												{ type: 'empty' }
											]
										}
                                    },
                                    {
                                        type: 'text',
                                        name: 'ven_cuent_banco_telefono',
                                        label: 'Banco - Teléfono',
                                        validation: {
                                            optional: true,
                                            rules: [
                                                { type: 'empty' }
                                            ]
                                        }
                                    }
                                ]
                            },
                            {
                                type: 'fields',
                                count: 'two',
                                fields: [
                                    {
                                        type: 'text',
                                        name: 'ven_cuent_nombre',
                                        label: 'Cuenta - Beneficiario',
                                        validation: {
											rules: [
												{ type: 'empty' }
											]
										}
                                    },
                                    {
                                        type: 'text',
                                        name: 'ven_cuent_numero',
                                        label: 'Cuenta - Número',
                                        validation: {
                                            rules: [
                                                { type: 'empty' }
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
                                url:'/ventas/wsg/procesos-venta/registro-datos',
                                data: { table: 'Cuenta' },
								success: function(){

									$("#ListadoCuenta").data("kendoGrid").dataSource.read();

								}
                            }
                        }
                    }
                ],
				onShow: function(){

					let dimmerCuenta = $(this).dimmer({
						dimmerName: 'dimmerCuenta',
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
					url: '/ventas/wsg/procesos-venta/seleccionar-datos',
					data: { table: 'Cuenta', id : id}
				}
			}
        });
    }

    //----------------------------------------------------------------//
    //--------------------- Funciones Empresa ------------------------//
	
	function modalRegistroEmpresa(id){

        let modalEmpresa = modalRegistro({
            modal: {
				id: 'modalEmpresa',
                title: {
                    icon: 'building outline',
                    content: 'Registro Empresa'
                },
				blurring: true,
				closable: true,
                class: 'large',
                classContent: 'scrolling',
                content: [
                    {
                        type: 'form',
                        id: 'formRegistroEmpresa',
                        fields: [
                            {
                                type: 'hidden',
                                name: 'ven_emp_id',
                                validation: {
                                    optional: true,
                                    rules: [
                                        { type: 'empty' }
                                    ]
                                }
                            },
                            {
                                type: 'text',
                                name: 'ven_emp_nombre',
                                label: 'Nombre',
                                validation: {
                                    rules: [
                                        { type: 'empty' },
                                        { type: 'maxLength[200]'}
                                    ]
                                }
                            },
                            {
                                type: 'fields',
                                count: 'two',
                                fields: [
                                    {
                                        type: 'text',
                                        name: 'ven_emp_tipo_identificacion',
                                        label: 'Tipo de Identificación',
                                        validation: {
                                            rules: [
                                                { type: 'empty' },
                                                { type: 'maxLength[50]'}
                                            ]
                                        }
                                    },
                                    {
                                        type: 'text',
                                        name: 'ven_emp_numero_identificacion',
                                        label: 'Número de Identificación',
                                        validation: {
                                            rules: [
                                                { type: 'empty' },
                                                { type: 'maxLength[50]'}
                                            ]
                                        }
                                    }
                                ]
                            },
                            {
                                type: 'divider'
                            },
                            {
                                type: 'fields',
                                count: 'two',
                                fields: [
                                    {
                                        type: 'text',
                                        name: 'ven_emp_direccion',
                                        label: 'Dirección',
                                        validation: {
                                            rules: [
                                                { type: 'empty' },
                                                { type: 'maxLength[250]'}
                                            ]
                                        }
                                    },
                                    {
                                        type: 'text',
                                        name: 'ven_emp_codigo_postal',
                                        label: 'Código Postal',
                                        validation: {
                                            optional: true,
                                            rules: [
                                                { type: 'empty' },
                                                { type: 'maxLength[50]'}
                                            ]
                                        }
                                    }
                                ]
                            },
                            {
                                type:'fields',
                                count:'two',
                                fields:[
                                    {
                                        type:'text',
                                        name:'ven_emp_departamento',
                                        label:'Departamento',
                                        validation: {
                                            rules: [
                                                { type: 'empty' },
                                                { type: 'maxLength[50]'}
                                            ]
                                        }
                                    },
                                    {
                                        type:'text',
                                        name:'ven_emp_distrito',
                                        label:'Distrito',
                                        validation: {
                                            optional: true,
                                            rules: [
                                                { type: 'empty' },
                                                { type: 'maxLength[50]'}
                                            ]
                                        }
                                    }
                                ]
                            },
                            {
                                type:'fields',
                                count:'two',
                                fields:[
                                    {
                                        type:'text',
                                        name:'ven_emp_pais',
                                        label:'Pais',
                                        validation: {
                                            rules: [
                                                { type: 'empty' },
                                                { type: 'maxLength[50]'}
                                            ]
                                        }
                                    },
                                    {
                                        type:'text',
                                        name:'ven_emp_telefono',
                                        label:'Teléfono',
                                        validation: {
                                            optional: true,
                                            rules: [
                                                { type: 'empty' },
                                                { type: 'maxLength[50]'}
                                            ]
                                        }
                                    }
                                ]
                            },
                            {
                                type:'fields',
                                count:'two',
                                fields:[
                                    {
                                        type:'text',
                                        name:'ven_emp_contacto_nombre',
                                        label:'Nombre de Contacto',
                                        validation: {
                                            rules: [
                                                { type: 'empty' },
                                                { type: 'maxLength[200]'}
                                            ]
                                        }
                                    },
                                    {
                                        type:'text',
                                        name:'ven_emp_contacto_correo',
                                        label:'Correo de Contacto',
                                        validation: {
                                            rules: [
                                                { type: 'empty' },
                                                { type: 'maxLength[200]'}
                                            ]
                                        }
                                    }
                                ]
                            },
                            {
                                type: 'divider',
                                title: 'Segundo Contacto (Opcional)',
                                class: 'horizontal mini'
                            },
                            {
                                type:'fields',
                                count:'two',
                                fields:[
                                    {
                                        type:'text',
                                        name:'ven_emp_contacto_nombre_segundo',
                                        label:'Segundo Nombre de Contacto',
                                        validation: {
                                            optional: true,
                                            rules: [
                                                { type: 'empty' },
                                                { type: 'maxLength[200]'}
                                            ]
                                        }
                                    },
                                    {
                                        type:'text',
                                        name:'ven_emp_contacto_correo_segundo',
                                        label:'Segundo Correo de Contacto',
                                        validation: {
                                            optional: true,
                                            rules: [
                                                { type: 'empty' },
                                                { type: 'maxLength[200]'}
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
                                url:'/ventas/wsg/procesos-venta/registro-datos',
                                data: { table: 'Empresa' },
								success: function(){

									$("#ListadoEmpresa").data("kendoGrid").dataSource.read();

								}
                            }
                        }
                    },
                    {
                        type: 'divider'
                    },
                    {
                        type: 'expansion',
                        id: 'expansionFirmasEmpresa',
						expansion: {
							disabled: (id) ? false : true,
							subtitle: 'Ver',
							title: 'Firmas de la Empresa',
						},
                        content: [
							{
								type: 'upload',
								id: 'uploadFirmaEmpresa',
								name: 'file',
								title: 'Subir Imagen',
								class: 'olive',
								icon: 'file',
								upload: {
									async: {
										saveUrl: '/ventas/wsg/procesos-venta/registro-datos',
										removeUrl: '/ventas/wsg/procesos-venta/eliminar-datos',
										autoUpload: true
									},
									multiple: true,
									enabled: (id) ? true : false,
									upload: function(e){

										 e.data = {
											table: 'EmpresaFirma',
											datos: JSON.stringify({ven_emp_firm_img__ven_emp_id: id})
										};

									},
									success: function(e){

										let uiModal = $("#modalEmpresa");

										uiModal.find('#ListadoViewEmpresaFirmaImagen').data('kendoListView').dataSource.read();

									},
									remove: function(e){

										console.log(e);

									},
									validation: {
										allowedExtensions: ['.png', '.jpg', '.jpeg'],
									},
									localization: {
										select: 'Subir Imagen',
									}
								}
							},
							{
								type: 'divider'
							},
                            {
                                type: 'listview',
                                id: 'ListadoViewEmpresaFirmaImagen',
                                title: 'Firma de la Empresa',
                                listview: {
									height: 300,
									autoBind: false,
									template: '<div class="" class="ui medium image" ><img style="border: 1px # if(ven_emp_firm_img_principal == 1){ # double blue;" class="ui looping pulsating blue transition" # } else { # dotted gray;" # } #  data-id="#= ven_emp_firm_img_id #" class="ui image" src="/svc/get-file/#= ven_emp_firm_img_directorio #.#= ven_emp_firm_img_extension #"></div>',
                                    dataSource: {
                                        transport: {
											read: {
												url: '/ventas/wsg/procesos-venta/listado-datos'
											},
											parameterMap: function(options){
												let params = JSON.stringify($.makeArray(options));
												
												options = {};
												options.params = params;
												options.table = 'EmpresaFirma';
												
												return options;
											}
										},
										pageSize: 10,
                                    },
									layout: "grid",
									grid: {
										cols: 5,
										rows: 3,
										gutter: 10
									},
									pageable: {
										responsive: false,
										refresh: true,
										previousNext: false,
										numeric: false
									}
                                }
                            }
                        ]
                    },
                    {
                        type: 'divider'
                    },
                    {
                        type: 'expansion',
                        id: 'expansionSelloEmpresa',
						expansion: {
							disabled: (id) ? false : true,
							subtitle: 'Ver',
							title: 'Sellos de la Empresa',
						},
                        content: [
							{
								type: 'upload',
								id: 'uploadSelloEmpresa',
								name: 'file',
								title: 'Subir Imagen',
								class: 'olive',
								icon: 'file',
								upload: {
									async: {
										saveUrl: '/ventas/wsg/procesos-venta/registro-datos',
										removeUrl: '/ventas/wsg/procesos-venta/eliminar-datos',
										autoUpload: true
									},
									multiple: true,
									enabled: (id) ? true : false,
									upload: function(e){

										 e.data = {
											table: 'EmpresaSello',
											datos: JSON.stringify({ven_emp_sell_img__ven_emp_id: id})
										};

									},
									success: function(e){

										let uiModal = $("#modalEmpresa");

										uiModal.find('#ListadoViewEmpresaSelloImagen').data('kendoListView').dataSource.read();

									},
									remove: function(e){

										console.log(e);

									},
									validation: {
										allowedExtensions: ['.png', '.jpg', '.jpeg'],
									},
									localization: {
										select: 'Subir Imagen',
									}
								}
							},
							{
								type: 'divider'
							},
                            {
                                type: 'listview',
                                id: 'ListadoViewEmpresaSelloImagen',
                                title: 'Sellos de la Empresa',
                                listview: {
									height: 300,
									autoBind: false,
									template: '<div class="" class="ui medium image" ><img style="border: 1px # if(ven_emp_sell_img_principal == 1){ # double blue;" class="ui looping pulsating blue transition" # } else { # dotted gray;" # } #  data-id="#= ven_emp_sell_img_id #" class="ui image" src="/svc/get-file/#= ven_emp_sell_img_directorio #.#= ven_emp_sell_img_extension #"></div>',
                                    dataSource: {
                                        transport: {
											read: {
												url: '/ventas/wsg/procesos-venta/listado-datos'
											},
											parameterMap: function(options){
												let params = JSON.stringify($.makeArray(options));
												
												options = {};
												options.params = params;
												options.table = 'EmpresaSello';
												
												return options;
											}
										},
										pageSize: 10,
                                    },
									layout: "grid",
									grid: {
										cols: 5,
										rows: 3,
										gutter: 10
									},
									pageable: {
										responsive: false,
										refresh: true,
										previousNext: false,
										numeric: false
									}
                                }
                            }
                        ]
                    }
                ],
				onShow: function(){

					let dimmerEmpresa = $(this).dimmer({
						dimmerName: 'dimmerEmpresa',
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

					// Cargar datos de la empresa si existe el id

					$(this).find('#ListadoViewEmpresaFirmaImagen').data('kendoListView').dataSource.transport.parameterMap = function(options){ 
						
						let params = JSON.stringify($.makeArray(options));
						
						options = {};
						options.params = params;
						options.table = 'EmpresaFirma';
						options.empresa = id;
						
						return options;
						
					};

					$(this).find('#ListadoViewEmpresaFirmaImagen').data('kendoListView').dataSource.read();

					$(this).find('#ListadoViewEmpresaSelloImagen').data('kendoListView').dataSource.transport.parameterMap = function(options){ 
						
						let params = JSON.stringify($.makeArray(options));
						
						options = {};
						options.params = params;
						options.table = 'EmpresaSello';
						options.empresa = id;
						
						return options;
						
					};

					$(this).find('#ListadoViewEmpresaSelloImagen').data('kendoListView').dataSource.read();

				},
				onHide: function(){

					$(this).find("#uploadFirmaEmpresa").data("kendoUpload").destroy();
					$(this).find("#uploadSelloEmpresa").data("kendoUpload").destroy();

					$(this).find("#ListadoViewEmpresaFirmaImagen").data("kendoListView").destroy();
					$(this).find("#ListadoViewEmpresaSelloImagen").data("kendoListView").destroy();

				},
				onHidden: function(){

					$(this).remove();

				}
            },
			data:{
				identificador: id,
				ajax: {
					url: '/ventas/wsg/procesos-venta/seleccionar-datos',
					data: { table: 'Empresa', id : id}
				}
			}
        });

    }

    //----------------------------------------------------------------//
	//--------------------- Funciones Producto -----------------------//
	
	function modalRegistroProducto(id){

		let modalProducto = modalRegistro({
            modal: {
				id: 'modalProducto',
                title: {
                    icon: 'dolly flatbed',
                    content: 'Registro Producto'
                },
				class: 'large',
				classContent: 'scrolling',
				closable: true,
				closeIcon: true,
				blurring: true,
                content: [
                    {
                        type: 'form',
                        id: 'formRegistroProducto',
                        fields: [
                            {
                                type: 'hidden',
                                name: 'ven_prod_id',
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
								title: 'Contrato | Proforma | Contrato de Harina'
							},
                            {
                                type: 'fields',
                                count: 'two',
                                fields: [
                                    {
                                        type: 'text',
                                        name: 'ven_prod_titulo',
                                        label: 'Producto - Título',
                                        validation: {
											rules: [
												{ type: 'empty' }
											]
										}
                                    },
                                    {
                                        type: 'text',
                                        name: 'ven_prod_nombre',
                                        label: 'Producto - Código',
                                        validation: {
                                            rules: [
                                                { type: 'empty' }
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
                                        type: 'text',
                                        name: 'ven_prod_talla',
                                        label: 'Producto - Talla',
										field: {
											wide: 'four',
											required: true
										}
                                    },
                                    {
                                        type: 'select',
                                        name: 'ven_prod__art_id',
										id: 'ListadoProductoStarsoft',
                                        label: 'Producto - Nombre Cientifico',
										field: {
											wide: 'eleven',
											required: true
										},
										select: {
											label: {
												content : 'Seleccionar Producto Starsoft'
											},
											autoBind: false,
											dataTextField: 'art_nombre',
											dataValueField: 'art_id',
											dataSource: {
												transport: {
													read: {
														url: '/ventas/wsg/procesos-venta/listado-datos'
													},
													parameterMap: function(options){
														let params = JSON.stringify($.makeArray(options));
														
														options = {};
														options.params = params;
														options.table = 'ArticuloEmpresa';
														
														return options;
													}
												},
												pageSize: 20,
												schema: {
													model: {
														id: 'art_id',
														fields: {
															art_nombre: { type: 'string' }
														}
													}
												}
											},
											filter: 'contains',
											fillMode: 'flat',
											rounded: 'large'
										}
                                    },
									{
										type: 'button',
										name: 'btnSincronizarStarsoft',
										label: 'Sincronizar Starsoft',
										field: {
											wide: 'one'
										},
										button: {
											onclick: function(){

												let uiModal = $("#modalProducto");

												let listadoProductoStarsoft = uiModal.find("#ListadoProductoStarsoft").data('kendoDropDownList');
												
												let codigo = listadoProductoStarsoft.filterInput.val();

												if(!codigo){

													$.toast({
														class: 'error',
														message: 'No se encontro código ingresado',
														displayTime: 5000,
														showProgress: 'bottom',
														classProgress: 'black'
													});

													return false;
												}

												$.toast({
													class: 'info',
													message: 'Sincronizando: '+	codigo,
													displayTime: 5000,
													showProgress: 'bottom',
													classProgress: 'black'
												});

												$.ajax({
													method: 'POST',
													url: '/ventas/wsg/procesos-venta/sincronizar-articulo-starsoft',
													data: {codigo: codigo}
												})
												.done(function(jsn){

													$.toast({
														class: (jsn.status == 1) ? 'error' : 'success',
														message: (jsn.status == 1) ? jsn.error : jsn.success,
														displayTime: 5000,
														showProgress: 'bottom',
														classProgress: 'black'
													});

													listadoProductoStarsoft.dataSource.read();

												});

											},
										}
									}
                                ]
                            },
							{
								type: 'textarea',
								id: 'textareaDescripcion',
								name: 'ven_prod_descripcion',
								textarea: {
									placeholder: 'Texto aqui',
									rows: 5,
									fillMode: 'outline',
									label: {
										content: 'Producto - Descripción'
									}
								},
								validation: {
									rules: [
										{ type: 'empty' }
									]
								}
							},
							{
								type: 'hr'
							},
							{
								type: 'divider',
								class: 'horizontal tiny',
								title: 'Orden Produccion'
							},
							{
                                type: 'fields',
                                count: 'two',
                                fields: [
                                    {
                                        type: 'text',
                                        name: 'ven_prod_titulo_op',
                                        label: 'Producto - Título',
                                        validation: {
											rules: [
												{ type: 'empty' }
											]
										}
                                    },
                                    {
                                        type: 'text',
                                        name: 'ven_prod_codigo_op',
                                        label: 'Producto - Código',
                                        validation: {
                                            rules: [
                                                { type: 'empty' }
                                            ]
                                        }
                                    }
                                ]
                            },
							{
								type: 'editor',
								id: 'editorDescripcionOP',
								label: 'Producto - Descripción',
								name: 'ven_prod_descripcion_op',
								editor: {
									tools: [
										[ "undo", "redo", "bold", "italic", "underline", "strikethrough"],
										[ "createLink", "unlink" ],
										[ "foreColor"],
										[ "backColor"]
									],
									placeholder: 'Producto - Descripción'
								},
								validation: {
									rules: [
										{ type: 'empty' }
									]
								}
							},
							// {
							// 	type: 'textarea',
							// 	id: 'textareaDescripcionOP',
							// 	name: 'ven_prod_descripcion_op',
							// 	textarea: {
							// 		placeholder: 'Texto aqui',
							// 		rows: 5,
							// 		fillMode: 'outline',
							// 		label: {
							// 			content: 'Producto - Descripción'
							// 		}
							// 	},
							// 	validation: {
							// 		rules: [
							// 			{ type: 'empty' }
							// 		]
							// 	}
							// }
                        ],
                        formValidation:{
                            closeModal: true,
							clearFields: true,
                            ajax:{
                                url:'/ventas/wsg/procesos-venta/registro-datos',
                                data: { table: 'Producto' },
								success: function(){

									$("#ListadoProducto").data("kendoGrid").dataSource.read();

								}
                            }
                        }
                    }
                ],
				onShow: function(){

					let dimmerProducto = $(this).dimmer({
						dimmerName: 'dimmerProducto',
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

					$(this).find("#ListadoProductoStarsoft").data("kendoDropDownList").destroy();

				},
				onHidden: function(){

					$(this).remove();

				}

            },
			data:{
				identificador: id,
				ajax: {
					url: '/ventas/wsg/procesos-venta/seleccionar-datos',
					data: { table: 'Producto', id : id, joins: JSON.stringify({ articulo: true})}
				}
			}
        });

	}

	//----------------------------------------------------------------//
	//----------------------- Funciones Puerto -----------------------//
	
	function modalRegistroPuerto(id){

		let modalPuerto = modalRegistro({
            modal: {
				id: 'modalPuerto',
                title: {
                    icon: 'ship',
                    content: 'Registro Puerto'
                },
				blurring: true,
				closable: true,
				classContent: 'scrolling',
                content: [
                    {
                        type: 'form',
                        id: 'formRegistroPuerto',
                        fields: [
                            {
                                type: 'hidden',
                                name: 'ven_prt_id',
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
                                        type: 'text',
                                        name: 'ven_prt_nombre',
                                        label: 'Puerto - Nombre',
                                        validation: {
											rules: [
												{ type: 'empty' }
											]
										}
                                    },
                                    {
                                        type: 'text',
                                        name: 'ven_prt_pais',
                                        label: 'Puerto - Pais',
                                        validation: {
                                            rules: [
                                                { type: 'empty' }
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
                                url:'/ventas/wsg/procesos-venta/registro-datos',
                                data: { table: 'Puerto' },
								success: function(){

									$("#ListadoPuerto").data("kendoGrid").dataSource.read();

								}
                            }
                        }
                    }
                ],
				onShow: function(){

					let dimmerPuerto = $(this).dimmer({
						dimmerName: 'dimmerPuerto',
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
					url: '/ventas/wsg/procesos-venta/seleccionar-datos',
					data: { table: 'Puerto', id : id}
				}
			}
        });

	}

	//----------------------------------------------------------------//
	//--------------------- Funciones Unidad -------------------------//
	
	function modalRegistroUnidad(id){

		let modalUnidad = modalRegistro({
            modal: {
				id: 'modalUnidad',
                title: {
                    icon: 'pencil ruler',
                    content: 'Registro Unidad'
                },
				blurring: true,
				closable: true,
				classContent: 'scrolling',
                content: [
                    {
                        type: 'form',
                        id: 'formRegistroUnidad',
                        fields: [
                            {
                                type: 'hidden',
                                name: 'ven_uni_id',
                                validation: {
                                    optional: true,
                                    rules: [
                                        { type: 'integer' }
                                    ]
                                }
                            },
							{
								type: 'text',
								name: 'ven_uni_descripcion',
								label: 'Unidad - Descripción',
								validation: {
									rules: [
										{ type: 'empty' }
									]
								}
							}
                        ],
                        formValidation:{
                            closeModal: true,
							clearFields: true,
                            ajax:{
                                url:'/ventas/wsg/procesos-venta/registro-datos',
                                data: { table: 'Unidad' },
								success: function(){

									$("#ListadoUnidad").data("kendoGrid").dataSource.read();

								}
                            }
                        }
                    }
                ],
				onShow: function(){

					let dimmerUnidad = $(this).dimmer({
						dimmerName: 'dimmerUnidad',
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
					url: '/ventas/wsg/procesos-venta/seleccionar-datos',
					data: { table: 'Unidad', id : id}
				}
			}
        });

	}

	//----------------------------------------------------------------//
	//------------------- Funciones Identificación --------------------//
	
	function modalRegistroIdentificacion(id){

		let modalIdentificacion = modalRegistro({
            modal: {
				id: 'modalIdentificacion',
                title: {
                    icon: 'id badge outline',
                    content: 'Registro Tipo Identificación'
                },
				blurring: true,
				closable: true,
				classContent: 'scrolling',
                content: [
                    {
                        type: 'form',
                        id: 'formRegistroIdentificacion',
                        fields: [
                            {
                                type: 'hidden',
                                name: 'ven_ide_id',
                                validation: {
                                    optional: true,
                                    rules: [
                                        { type: 'integer' }
                                    ]
                                }
                            },
							{
								type: 'text',
								name: 'ven_ide_descripcion',
								label: 'Tipo Identificación - Descripción',
								validation: {
									rules: [
										{ type: 'empty' }
									]
								}
							}
                        ],
                        formValidation:{
                            closeModal: true,
							clearFields: true,
                            ajax:{
                                url:'/ventas/wsg/procesos-venta/registro-datos',
                                data: { table: 'Identificacion' },
								success: function(){

									$("#ListadoIdentificacion").data("kendoGrid").dataSource.read();

								}
                            }
                        }
                    }
                ],
				onShow: function(){

					let dimmerIdentificacion = $(this).dimmer({
						dimmerName: 'dimmerIdentificacion',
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
					url: '/ventas/wsg/procesos-venta/seleccionar-datos',
					data: { table: 'Identificacion', id : id}
				}
			}
        });

	}

	//----------------------------------------------------------------//
	//------------------- Funciones Incotermino ----------------------//
	
	function modalRegistroIncotermino(id){

		let modalIncotermino = modalRegistro({
            modal: {
				id: 'modalIncotermino',
                title: {
                    icon: 'terminal',
                    content: 'Registro Incotermino'
                },
				blurring: true,
				closable: true,
				classContent: 'scrolling',
                content: [
                    {
                        type: 'form',
                        id: 'formRegistroIncotermino',
                        fields: [
                            {
                                type: 'hidden',
                                name: 'ven_inc_id',
                                validation: {
                                    optional: true,
                                    rules: [
                                        { type: 'integer' }
                                    ]
                                }
                            },
							{
								type: 'text',
								name: 'ven_inc_descripcion',
								label: 'Incotermino - Descripción',
								validation: {
									rules: [
										{ type: 'empty' }
									]
								}
							}
                        ],
                        formValidation:{
                            closeModal: true,
							clearFields: true,
                            ajax:{
                                url:'/ventas/wsg/procesos-venta/registro-datos',
                                data: { table: 'Incotermino' },
								success: function(){

									$("#ListadoIncotermino").data("kendoGrid").dataSource.read();

								}
                            }
                        }
                    }
                ],
				onShow: function(){

					let dimmerIncotermino = $(this).dimmer({
						dimmerName: 'dimmerIncotermino',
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
					url: '/ventas/wsg/procesos-venta/seleccionar-datos',
					data: { table: 'Incotermino', id : id}
				}
			}
        });
		
	}
	//----------------------------------------------------------------//

	//-------------- Funciones Condicion Adicional -------------------//
	
	function modalRegistroCondicionAdicional(id){

		let modalCondicionAdicional = modalRegistro({
            modal: {
				id: 'modalCondicionAdicional',
                title: {
                    icon: 'tasks',
                    content: 'Registro Condición Adicional'
                },
				blurring: true,
				closable: true,
				classContent: 'scrolling',
                content: [
                    {
                        type: 'form',
                        id: 'formRegistroCondicionAdicional',
                        fields: [
                            {
                                type: 'hidden',
                                name: 'ven_cond_adc_id',
                                validation: {
                                    optional: true,
                                    rules: [
                                        { type: 'integer' }
                                    ]
                                }
                            },
							{
								type: 'textarea',
								id: 'textareaDescripcion',
								name: 'ven_cond_adc_descripcion',
								textarea: {
									placeholder: 'Texto aqui',
									rows: 10,
									fillMode: 'outline',
									label: {
										content: 'Condición Adicional - Descripción'
									}
								},
								validation: {
									rules: [
										{ type: 'empty' }
									]
								}
							}
                        ],
                        formValidation:{
                            closeModal: true,
							clearFields: true,
                            ajax:{
                                url:'/ventas/wsg/procesos-venta/registro-datos',
                                data: { table: 'CondicionAdicional' },
								success: function(){

									$("#ListadoCondicionAdicional").data("kendoGrid").dataSource.read();

								}
                            }
                        }
                    }
                ],
				onShow: function(){

					let dimmerCondicionAdicional = $(this).dimmer({
						dimmerName: 'dimmerCondicionAdicional',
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
					url: '/ventas/wsg/procesos-venta/seleccionar-datos',
					data: { table: 'CondicionAdicional', id : id}
				}
			}
        });


	}

	//----------------------------------------------------------------//
	//---------------- Funciones Condicion Especial ------------------//
	
	function modalRegistroCondicionEspecial(id){

		let modalCondicionEspecial = modalRegistro({
            modal: {
				id: 'modalCondicionEspecial',
                title: {
                    icon: 'tasks',
                    content: 'Registro Condición Especial'
                },
				blurring: true,
				closable: true,
				classContent: 'scrolling',
                content: [
                    {
                        type: 'form',
                        id: 'formRegistroCondicionEspecial',
                        fields: [
                            {
                                type: 'hidden',
                                name: 'ven_cond_esp_id',
                                validation: {
                                    optional: true,
                                    rules: [
                                        { type: 'empty' }
                                    ]
                                }
                            },
							{
								type: 'textarea',
								id: 'textareaDescripcion',
								name: 'ven_cond_esp_descripcion',
								textarea: {
									placeholder: 'Texto aqui',
									rows: 10,
									fillMode: 'outline',
									label: {
										content: 'Condición Especial - Descripción'
									}
								},
								validation: {
									rules: [
										{ type: 'empty' }
									]
								}
							}
                        ],
                        formValidation:{
                            select: {
								id: id,
								ajax: {
									url:  '/ventas/wsg/procesos-venta/seleccionar-datos',
									data: {
										table: 'CondicionEspecial', 
										id: id
									}
								}
							},
                            closeModal: true,
							clearFields: true,
                            ajax:{
                                url:'/ventas/wsg/procesos-venta/registro-datos',
                                data: { table: 'CondicionEspecial' },
								success: function(){

									$("#ListadoCondicionEspecial").data("kendoGrid").dataSource.read();

								}
                            }
                        }
                    }
                ],
				onShow: function(){

					let dimmerCondicionEspecial = $(this).dimmer({
						dimmerName: 'dimmerCondicionEspecial',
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
					url: '/ventas/wsg/procesos-venta/seleccionar-datos',
					data: { table: 'CondicionEspecial', id : id}
				}
			}
        });

	}
	//----------------------------------------------------------------//
	//-------------------- Funciones Documentos ----------------------//
	
	function modalRegistroDocumento(id){

		let modalDocumento = modalRegistro({
            modal: {
				id: 'modalDocumento',
                title: {
                    icon: 'file alternate outline',
                    content: 'Registro Documento'
                },
				blurring: true,
				closable: true,
				classContent: 'scrolling',
                content: [
                    {
                        type: 'form',
                        id: 'formRegistroDocumento',
                        fields: [
                            {
                                type: 'hidden',
                                name: 'ven_doc_id',
                                validation: {
                                    optional: true,
                                    rules: [
                                        { type: 'integer' }
                                    ]
                                }
                            },
							{
								type: 'textarea',
								id: 'textareaDocumento',
								name: 'ven_doc_descripcion',
								textarea: {
									placeholder: 'Texto aqui',
									rows: 10,
									fillMode: 'outline',
									label: {
										content: 'Documento - Descripción'
									}
								},
								validation: {
									rules: [
										{ type: 'empty' }
									]
								}
							}
                        ],
                        formValidation:{
                            closeModal: true,
							clearFields: true,
                            ajax:{
                                url:'/ventas/wsg/procesos-venta/registro-datos',
                                data: { table: 'Documento' },
								success: function(){

									$("#ListadoDocumento").data("kendoGrid").dataSource.read();

								}
                            }
                        }
                    }
                ],
				onShow: function(){

					let dimmerDocumento = $(this).dimmer({
						dimmerName: 'dimmerDocumento',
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
					url: '/ventas/wsg/procesos-venta/seleccionar-datos',
					data: { table: 'Documento', id : id}
				}
			}
        });


	}

	//----------------------------------------------------------------//
	//------------ Funciones Detalle (Forma de Pago) -----------------//
	
	function modalRegistroDetalle(id){

		let modalDetalle = modalRegistro({
            modal: {
				id: 'modalDetalle',
                title: {
                    icon: 'info',
                    content: 'Registro Forma de Pago'
                },
				blurring: true,
				closable: true,
				classContent: 'scrolling',
                content: [
                    {
                        type: 'form',
                        id: 'formRegistroDetalle',
                        fields: [
                            {
                                type: 'hidden',
                                name: 'ven_det_id',
                                validation: {
                                    optional: true,
                                    rules: [
                                        { type: 'empty' }
                                    ]
                                }
                            },
							{
								type: 'text',
								name: 'ven_det_descripcion',
								label: 'Forma de Pago - Descripción',
								validation: {
									rules: [
										{ type: 'empty' }
									]
								}
							}
                        ],
                        formValidation:{
                            closeModal: true,
							clearFields: true,
                            ajax:{
                                url:'/ventas/wsg/procesos-venta/registro-datos',
                                data: { table: 'Detalle' },
								success: function(){

									$("#ListadoDetalle").data("kendoGrid").dataSource.read();

								}
                            }
                        }
                    }
                ],
				onShow: function(){

					let dimmerDetalle = $(this).dimmer({
						dimmerName: 'dimmerDetalle',
						displayLoader: true,
						loaderVariation: 'slow orange medium elastic',
						loaderText: 'cargando...'
					}).dimmer('show');

				},
				onVisible: function(){

					if(id == ''){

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
					url: '/ventas/wsg/procesos-venta/seleccionar-datos',
					data: { table: 'Detalle', id : id}
				}
			}
        });

	}

	//----------------------------------------------------------------//
	//--------------------- Funciones Direccion ----------------------//
	
	function modalRegistroDireccion(id){

		let modalDireccion = modalRegistro({
            modal: {
				id: 'modalDireccion',
                title: {
                    icon: 'location arrow',
                    content: 'Registro Direccion'
                },
				blurring: true,
				closable: true,
				classContent: 'scrolling',
                content: [
                    {
                        type: 'form',
                        id: 'formRegistroDireccion',
                        fields: [
                            {
                                type: 'hidden',
                                name: 'ven_dir_id',
                                validation: {
                                    optional: true,
                                    rules: [
                                        { type: 'empty' }
                                    ]
                                }
                            },
							{
								type: 'text',
								name: 'ven_dir_descripcion',
								label: 'Direccion - Descripción',
								validation: {
									rules: [
										{ type: 'empty' }
									]
								}
							}
                        ],
                        formValidation:{
                            closeModal: true,
							clearFields: true,
                            ajax:{
                                url:'/ventas/wsg/procesos-venta/registro-datos',
                                data: { table: 'Direccion' },
								success: function(){

									$("#ListadoDireccion").data("kendoGrid").dataSource.read();

								}
                            }
                        }
                    }
                ],
				onShow: function(){

					let dimmerDireccion = $(this).dimmer({
						dimmerName: 'dimmerDireccion',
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
					url: '/ventas/wsg/procesos-venta/seleccionar-datos',
					data: { table: 'Direccion', id : id}
				}
			}
        });


	}

	//----------------------------------------------------------------//
	//---------------------- Funciones Empaque -----------------------//
	
	function modalRegistroEmpaque(id){

		let modalEmpaque = modalRegistro({
            modal: {
				id: 'modalEmpaque',
                title: {
                    icon: 'truck packing',
                    content: 'Registro Empaque'
                },
				blurring: true,
				closable: true,
				classContent: 'scrolling',
                content: [
                    {
                        type: 'form',
                        id: 'formRegistroEmpaque',
                        fields: [
                            {
                                type: 'hidden',
                                name: 'ven_epq_id',
                                validation: {
                                    optional: true,
                                    rules: [
                                        { type: 'empty' }
                                    ]
                                }
                            },
							{
								type: 'text',
								name: 'ven_epq_descripcion',
								label: 'Empaque - Descripción',
								validation: {
									rules: [
										{ type: 'empty' }
									]
								}
							}
                        ],
                        formValidation:{
                            closeModal: true,
							clearFields: true,
                            ajax:{
                                url:'/ventas/wsg/procesos-venta/registro-datos',
                                data: { table: 'Empaque' },
								success: function(){

									$("#ListadoEmpaque").data("kendoGrid").dataSource.read();

								}
                            }
                        }
                    }
                ],
				onShow: function(){

					let dimmerEmpaque = $(this).dimmer({
						dimmerName: 'dimmerEmpaque',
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
					url: '/ventas/wsg/procesos-venta/seleccionar-datos',
					data: { table: 'Empaque', id : id}
				}
			}
        });

	}

	//----------------------------------------------------------------//
	//------------------- Funciones Responsable ----------------------//
	
	function modalRegistroResponsable(id){

		let modalResponsable = modalRegistro({
            modal: {
				id: 'modalReponsable',
                title: {
                    icon: 'people arrows',
                    content: 'Registro Responsable'
                },
				blurring: true,
				closable: true,
				class: 'large',
				classContent: 'scrolling',
                content: [
                    {
                        type: 'form',
                        id: 'formRegistroResponsable',
                        fields: [
                            {
                                type: 'hidden',
                                name: 'ven_resp_id',
                                validation: {
                                    optional: true,
                                    rules: [
                                        { type: 'integer' }
                                    ]
                                }
                            },
							{
								type: 'select',
								name: 'ven_resp__phe_id',
								id: 'ListadoPersonaResponsable',
								select: {
									label: {
										content : 'Responsable - Persona',
									},
									autoBind: false,
									height: 400,
									dataTextField: 'prs_nombre_completo',
									dataValueField: 'phe_id',
									dataSource: {
										transport: {
											read: {
												url: '/ventas/wsg/procesos-venta/listado-datos'
											},
											parameterMap: function(options){
												let params = JSON.stringify($.makeArray(options));
												
												options = {};
												options.params = params;
												options.table = 'Persona';
												
												return options;
											}
										},
										pageSize: 20,
										schema: {
											model: {
												id: 'phe_id',
												fields: {
													prs_nombres: { type: 'string' },
													ema_area: { type: 'string' },
													prs_apellido_paterno: { type: 'string' },
													prs_apellido_materno: { type: 'string' },
													prs_apellido_paterno: { type: 'string' },
													prs_nombre_completo: { type: 'string' }
												}
											}
										}
									},
									filter: 'contains',
									fillMode: 'flat',
									rounded: 'large',
									select: function(e){

										uiModal = $("#modalReponsable");

										uiModal.find("#formRegistroResponsable").form('set values', {
											ven_resp_nombre: e.dataItem.prs_nombres,
											ven_resp_area: e.dataItem.ema_area,
											ven_resp_apellido_paterno: e.dataItem.prs_apellido_paterno,
											ven_resp_apellido_materno: e.dataItem.prs_apellido_materno,
											ven_resp_descripcion: ((e.dataItem.prs_apellido_paterno) ? 'ING. '+ e.dataItem.prs_apellido_paterno : '')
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
								type: 'text',
								name: 'ven_resp_nombre',
								label: 'Responsable - Nombre',
								validation: {
									rules: [
										{ type: 'empty' }
									]
								}

							},
							{
								type: 'fields',
								count: 'two',
								fields: [
									{
										type: 'text',
										name: 'ven_resp_apellido_paterno',
										label: 'Responsable - Apellido Paterno',
										validation: {
											rules: [
												{ type: 'empty' }
											]
										}
									},
									{
										type: 'text',
										name: 'ven_resp_apellido_materno',
										label: 'Responsable - Apellido Materno',
										validation: {
											rules: [
												{ type: 'empty' }
											]
										}
									}
								]
							},
							{
								type: 'fields',
								count: 'two',
								fields: [
									{
										type: 'text',
										name: 'ven_resp_area',
										label: 'Responsable - Area',
										validation: {
											rules: [
												{ type: 'empty' }
											]
										}
									},
									{
										type: 'text',
										name: 'ven_resp_descripcion',
										label: 'Responsable - Descripción',
										validation: {
											rules: [
												{ type: 'empty' }
											]
										}
									}
								]
							}

                        ],
                        formValidation:{
                            select: {
								id: id,
								ajax: {
									url:  '/ventas/wsg/procesos-venta/seleccionar-datos',
									data: {
										table: 'Responsable', 
										id: id
									}
								}
							},
                            closeModal: true,
							clearFields: true,
                            ajax:{
                                url:'/ventas/wsg/procesos-venta/registro-datos',
                                data: { table: 'Responsable' },
								success: function(){

									$("#ListadoResponsable").data("kendoGrid").dataSource.read();

								}
                            }
                        }
                    }
                ],
				onShow: function(){

					let dimmerResponsable = $(this).dimmer({
						dimmerName: 'dimmerResponsable',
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

					$(this).find("#ListadoPersonaResponsable").data("kendoDropDownList").destroy();

				},
				onHidden: function(){

					$(this).remove();

				}
            },
			data:{
				identificador: id,
				ajax: {
					url: '/ventas/wsg/procesos-venta/seleccionar-datos',
					data: { table: 'Responsable', id : id, joins: JSON.stringify({ persona_empresa: true, persona: true, empresa_area: true})}
				}
			}
        });

	}

	//----------------------------------------------------------------//
	//--------------------- Funciones Indicacion ---------------------//
	
	function modalRegistroIndicacion(id){

		let modalIndicacion = modalRegistro({
            modal: {
				id: 'modalIndicacion',
                title: {
                    icon: 'stream',
                    content: 'Registro Indicación'
                },
				blurring: true,
				closable: true,
				classContent: 'scrolling',
                content: [
                    {
                        type: 'form',
                        id: 'formRegistroIndicacion',
                        fields: [
                            {
                                type: 'hidden',
                                name: 'ven_ind_id',
                                validation: {
                                    optional: true,
                                    rules: [
                                        { type: 'empty' }
                                    ]
                                }
                            },
							{
								type: 'editor',
								name: 'ven_ind_descripcion',
								id: 'editorIndicacion',
								label: 'Indicación - Descripción',
								editor: {
									placeholder: 'Ingrese la descripción de la indicación',
									tools: [ 'undo','redo','bold','italic','underline','strikethrough','createLink','unlink','foreColor','backColor']
								},
								validation: {
									rules: [
										{ type: 'empty' }
									]
								}
							}
                        ],
                        formValidation:{
                            closeModal: true,
							clearFields: true,
                            ajax:{
                                url:'/ventas/wsg/procesos-venta/registro-datos',
                                data: { table: 'Indicacion' },
								success: function(){

									$("#ListadoIndicacion").data("kendoGrid").dataSource.read();

								}
                            }
                        }
                    }
                ],
				onShow: function(){

					let dimmerIndicacion = $(this).dimmer({
						dimmerName: 'dimmerIndicacion',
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

					$(this).find("#editorIndicacion").data("kendoEditor").destroy();

				},
				onHidden: function(){

					$(this).remove();

				}
            },
			data:{
				identificador: id,
				ajax: {
					url: '/ventas/wsg/procesos-venta/seleccionar-datos',
					data: { table: 'Indicacion', id : id}
				}
			}
        });

	}

	//----------------------------------------------------------------//
	//--------------------- Funciones Comentario ---------------------//
	
	function modalRegistroComentario(id){

		let modalComentario = modalRegistro({
            modal: {
				id: 'modalComentario',
                title: {
                    icon: 'comment alternate outline',
                    content: 'Registro Comentario'
                },
				blurring: true,
				closable: true,
				classContent: 'scrolling',
                content: [
                    {
                        type: 'form',
                        id: 'formRegistroComentario',
                        fields: [
                            {
                                type: 'hidden',
                                name: 'ven_com_id',
                                validation: {
                                    optional: true,
                                    rules: [
                                        { type: 'empty' }
                                    ]
                                }
                            },
							{
								type: 'editor',
								name: 'ven_com_descripcion',
								id: 'editorComentario',
								label: 'Comentario - Descripción',
								editor: {
									placeholder: 'Ingrese la descripción del Comentario',
									tools: [ 'undo','redo','bold','italic','underline','strikethrough','createLink','unlink','foreColor','backColor']
								},
								validation: {
									rules: [
										{ type: 'empty' }
									]
								}
							}
                        ],
                        formValidation:{
                            closeModal: true,
							clearFields: true,
                            ajax:{
                                url:'/ventas/wsg/procesos-venta/registro-datos',
                                data: { table: 'Comentario' },
								success: function(){

									$("#ListadoComentario").data("kendoGrid").dataSource.read();

								}
                            }
                        }
                    }
                ],
				onShow: function(){

					let dimmerComentario = $(this).dimmer({
						dimmerName: 'dimmerComentario',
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

					$(this).find("#editorComentario").data("kendoEditor").destroy();

				},
				onHidden: function(){

					$(this).remove();

				}
            },
			data:{
				identificador: id,
				ajax: {
					url: '/ventas/wsg/procesos-venta/seleccionar-datos',
					data: { table: 'Comentario', id : id}
				}
			}
        });

	}
	//----------------------------------------------------------------//


    //---------------------------------------------------------------------------------------//

	function modalRegistroContratoNuevo(tipo, id){

		let modalArchivo = modalRegistro({
            modal: {
				id: 'ModalArchivo',
                title: {
                    icon: 'file pdf',
                    content: 'Registro Contrato'
                },
				blurring: true,
				closable: true,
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
						type: 'segments',
						class: 'horizontal equal width fitted basic',
						id: 'segmentContentModal',
						style: 'height: 100%; margin: unset;',
						content: [
							{
								type: 'segment',
								class: 'vertically fitted basic scrolling',
								style: 'height: 100%; min-height: 100%;',
								content: [
									{
										type: 'form',
										id: 'formRegistroPrincipal',
										class: 'ui segment',
										fields: [
											{
												type: 'hidden',
												name: 'ven_arc_id',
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
														type: 'date',
														name: 'ven_arc_fecha_archivo',
														id: 'dateFechaArchivo',
														label: 'Fecha Archivo',
														date: {
															label: {
																content: 'Fecha Archivo'
															},
															componentType: 'modern',
															fillMode: 'outline',
															format: 'dd/MM/yyyy',
															dateInput: true,
															autoFill: true,
															value: new Date()
														},
														validation: {
															rules: [
																{ type: 'empty' },
																{
																	type: 'regExp',
																	value: /^(0?[1-9]|[12][0-9]|3[01])\/(0?[1-9]|1[0-2])\/\d{4}$/,
																	prompt: 'Formato inválido (DD/MM/YYYY)'
																}
															]
														}
													},
													{
														type: 'radiogroup',
														id: 'radioGroupIdioma',
														name: 'ven_arc_idioma',
														label: 'Idioma Archivo',
														radiogroup: {
															items: [{ label: "Español (ES)", value: 'Español' }, { label: "Ingles (EN)", value: 'Ingles'}],
															inputName: 'ven_arc_idioma',
															layout: 'horizontal',
															change: function(e){

																let uiModal = $("#ModalArchivo");

																if(id){

																	uiModal.find('#formRegistroPrincipal').submit();

																	return;

																}

																uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?tipo=Contrato&idioma=" + e.newValue);
																
																
															}
														},
														validation: {
															rules: [
																{ type: 'empty' }
															]
														}
													}
												]
											},
											{
												type: 'divider',
												class: 'horizontal mini',
												title: 'Detalles'
											},
											{
												type: 'fields',
												count: 'two',
												fields: [
													{
														type: 'textbox',
														name: 'ven_arc_numero',
														textbox: {
															fillMode: 'outline',
															label: {
																content: 'Número de Archivo'
															},
															placeholder: 'Autogenerado',
															readonly: true
														},
														validation: {
															optional: true,
															rules: [
																{ type: 'empty' }
															]
														}

													},
													{
														type: 'textbox',
														name: 'ven_arc_contenedor',
														textbox: {
															fillMode: 'outline',
															label: {
																content: 'Número de Contenedor'
															},
															placeholder: 'Número de Contenedor',
														},
														validation: {
															rules: [
																{ type: 'empty' },
																{ type: 'integer' }
															]
														}

													}
												]
											},
											{
												type: 'fields',
												count: 'two',
												fields: [
													{
														type: 'select',
														id: 'selectPuertoOrigen',
														name: 'ven_arc_origen__ven_prt_id',
														select: {
															label: {
																content : 'Puerto de Origen'
															},
															autoBind: false,
															dataTextField: 'ven_prt_nombre_o',
															dataValueField: 'ven_prt_id_o',
															template: '#=  ven_prt_nombre_o #, #= ven_prt_pais_o #',
															valueTemplate: '#=  ven_prt_nombre_o #, #= ven_prt_pais_o #',
															dataSource: {
																transport: {
																	read: {
																		url: '/ventas/wsg/procesos-venta/listado-datos'
																	},
																	parameterMap: function(options){
																		let params = JSON.stringify($.makeArray(options));
																		
																		options = {};
																		options.params = params;
																		options.table = 'Puerto';
																		
																		return options;
																	}
																},
																serverFiltering: true,
																filter: { field: "ven_prt__edo_id_o", operator: "neq", value: 7},
																pageSize: 20,
																schema: {
																	model: {
																		id: 'ven_prt_id_o',
																		fields: {
																			ven_prt_nombre_o: { type: 'string' },
																			ven_prt_pais_o : { type: 'string' }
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
																{ type: 'empty' }
															]
														}
													},
													{
														type: 'select',
														id: 'selectPuertoDescarga',
														name: 'ven_arc_descarga__ven_prt_id',
														select: {
															label: {
																content : 'Puerto de Descarga'
															},
															autoBind: false,
															dataTextField: 'ven_prt_nombre_d',
															dataValueField: 'ven_prt_id_d',
															template: '#=  ven_prt_nombre_d #, #= ven_prt_pais_d #',
															valueTemplate: '#=  ven_prt_nombre_d #, #= ven_prt_pais_d #',
															dataSource: {
																transport: {
																	read: {
																		url: '/ventas/wsg/procesos-venta/listado-datos'
																	},
																	parameterMap: function(options){
																		let params = JSON.stringify($.makeArray(options));
																		
																		options = {};
																		options.params = params;
																		options.table = 'Puerto';
																		
																		return options;
																	}
																},
																serverFiltering: true,
																filter: { field: "ven_prt__edo_id_d", operator: "neq", value: 7},
																pageSize: 20,
																schema: {
																	model: {
																		id: 'ven_prt_id_d',
																		fields: {
																			ven_prt_nombre_d: { type: 'string' },
																			ven_prt_pais_d: { type: 'string' }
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
																{ type: 'empty' }
															]
														}
													}

												]
											},
											{
												type: 'fields',
												count: 'two',
												fields: [
													{
														type: 'date',
														name: 'ven_arc_fecha_envio',
														id: 'dateFechaEnvio',
														placeholder: 'Fecha Envío',
														date: {
															label: {
																content: 'Última fecha de envío'
															},
															componentType: 'modern',
															fillMode: 'outline',
															format: 'dd/MM/yyyy',
															dateInput: true,
															autoFill: true
														},
														validation: {
															rules: [
																{ type: 'empty' },
																{
																	type: 'regExp',
																	value: /^(0?[1-9]|[12][0-9]|3[01])\/(0?[1-9]|1[0-2])\/\d{4}$/,
																	prompt: 'Formato inválido (DD/MM/YYYY)'
																}
															]
														}
													},
													{
														type: 'select',
														id: 'selectCondicionEmbarque',
														name: 'ven_arc__ven_inc_id',
														select: {
															label: {
																content : 'Condición de Embarque (INCOTERM)'
															},
															autoBind: false,
															dataTextField: 'ven_inc_descripcion',
															dataValueField: 'ven_inc_id',
															dataSource: {
																transport: {
																	read: {
																		url: '/ventas/wsg/procesos-venta/listado-datos'
																	},
																	parameterMap: function(options){
																		let params = JSON.stringify($.makeArray(options));
																		
																		options = {};
																		options.params = params;
																		options.table = 'Incotermino';
																		
																		return options;
																	}
																},
																serverFiltering: true,
																filter: { field: "ven_inc__edo_id", operator: "neq", value: 7},
																pageSize: 20,
																schema: {
																	model: {
																		id: 'ven_inc_id',
																		fields: {
																			ven_inc_descripcion: { type: 'string' }
																		}
																	}
																}
															},
															filter: 'contains',
															fillMode: 'flat',
															rounded: 'large',
															dataBound: function(e) {
																console.log('dataBound');
															}
														},
														validation: {
															optional: true,
															rules: [
																{ type: 'empty' }
															]
														}
													}

												]
											}
											
										],
										formValidation:{
											closeModal: false,
											clearFields: false,
											ajax:{
												url:'/ventas/wsg/procesos-venta/registro-datos',
												data: { table: 'Archivo', datos: { ven_arc_tipo: 'Contrato' }},
												success: function(jsn){

													id = jsn.id;

													let uiModal = $("#ModalArchivo");

													uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

													uiModal.find('#formRegistroPrincipal').form('set values', {
														ven_arc_id: jsn.id,
														ven_arc_numero: jsn.numero
													});

													uiModal.find("#formInspeccion").form('set values', {
														ven_arc_id: jsn.id
													});

													uiModal.find("#gridProductos").data('kendoGrid').dataSource._filter.filters = [
														{ field: "ven_arc_prod__ven_arc_id", operator: "eq", value: jsn.id},
														{ field: "ven_arc_prod__edo_id", operator: "neq", value: 7},
													];

													uiModal.find("#gridDocumentos").data('kendoGrid').dataSource._filter.filters = [
														{ field: "ven_arc_doc__ven_arc_id", operator: "eq", value: jsn.id},
														{ field: "ven_arc_doc__edo_id", operator: "neq", value: 7}
													];

													uiModal.find("#gridCondicionAdicional").data('kendoGrid').dataSource._filter.filters = [
														{ field: "ven_arc_cond_adc__ven_arc_id", operator: "eq", value: jsn.id},
														{ field: "ven_arc_cond_adc__edo_id", operator: "neq", value: 7}
													];

													uiModal.find("#gridCondicionEspecial").data('kendoGrid').dataSource._filter.filters = [
														{ field: "ven_arc_cond_esp__ven_arc_id", operator: "eq", value: jsn.id},
														{ field: "ven_arc_cond_esp__edo_id", operator: "neq", value: 7},
													];

													uiModal.find('.segment').removeClass('disabled');

													$("#ListadoContrato").data("kendoGrid").dataSource.read();

												}
											}
										}
									},
									{
										type: 'segment', //Vendedor
										class: 'raised blue ' + ((!id) ? 'disabled': ''),
										content: [
											{
												type: 'form',
												submit: false,
												fields: [
													{
														type: 'divider',
														class: 'horizontal mini',
														title: 'Vendedor',
														icon: 'user'
													},
													{
														type: 'fields',
														count: 'two',
														fields: [
															{
																type: 'select',
																id: 'selectVendedor',
																name: 'ven_arc_vendedor__ven_emp_id',
																field: {
																	wide: 'fourteen'
																},
																select: {
																	autoBind: false,
																	label: false,
																	dataTextField: 'ven_emp_nombre_v',
																	dataValueField: 'ven_emp_id_v',
																	dataSource: {
																		transport: {
																			read: {
																				url: '/ventas/wsg/procesos-venta/listado-datos'
																			},
																			parameterMap: function(options){
																				let params = JSON.stringify($.makeArray(options));
																				
																				options = {};
																				options.params = params;
																				options.table = 'Empresa';
																				
																				return options;
																			}
																		},
																		serverFiltering: true,
																		filter: { field: "ven_emp__edo_id_v", operator: "neq", value: 7},
																		pageSize: 20,
																		schema: {
																			model: {
																				id: 'ven_emp_id_v',
																				fields: {
																					ven_emp_nombre_v: { type: 'string' }
																				}
																			}
																		}
																	},
																	filter: 'contains',
																	fillMode: 'flat',
																	rounded: 'large',
																	change: function(e){

																		let uiModal = $("#ModalArchivo")

																		uiModal.dimmer('show');

																		let value = (this.value()) ? this.value() : null;

																		$.ajax({
																			method: 'post',
																			url: '/ventas/wsg/procesos-venta/registro-datos',
																			data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc_vendedor__ven_emp_id: value })}
																		}).done(function(jsn){

																			uiModal.dimmer('hide');

																			uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

																		});
																		
																	}
																}
															},
															{
																type: 'button',
																icon: 'edit',
																class: 'teal',
																id: 'btnEditarVendedor',
																field: {
																	wide: 'two'
																},
																button: {
																	onclick: function(e){

																		modalRegistroArchivoVendedor(id);
																		console.log('edit Vendedor');
																	}
																}
															}

														]
													},
													{
														type: 'divider'
													},
													{
														type: 'checkboxgroup',
														name: 'ven_arc_vendedor_ignore',
														checkboxgroup: {
															inputName: 'ven_arc_vendedor_ignore',
															items: [
																{ value: 1, label: 'Ocultar Vendedor' }
															],
															change: function(e){

																let uiModal = $("#ModalArchivo");

																uiModal.dimmer('show');

																$.ajax({
																	method: 'post',
																	url: '/ventas/wsg/procesos-venta/registro-datos',
																	data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc_vendedor_ignore: e.target[0].checked })}
																}).done(function(jsn){

																	uiModal.dimmer('hide');

																	uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

																});

															}
														}
													}
												]
												
											}
										]
									},
									{
										type: 'segment', // Comprador
										class: 'raised blue ' + ((!id) ? 'disabled': ''),
										content: [
											{
												type: 'form',
												submit: false,
												fields: [
													{
														type: 'divider',
														class: 'horizontal tiny',
														title: 'Comprador',
														icon: 'user'
													},
													{
														type: 'fields',
														count: 'two',
														fields: [
															{
																type: 'select',
																id: 'selectComprador',
																name: 'ven_arc_comprador__ven_emp_id',
																field: {
																	wide: 'fourteen'
																},
																select: {
																	autoBind: false,
																	label:false,
																	dataTextField: 'ven_emp_nombre_c',
																	dataValueField: 'ven_emp_id_c',
																	dataSource: {
																		transport: {
																			read: {
																				url: '/ventas/wsg/procesos-venta/listado-datos'
																			},
																			parameterMap: function(options){
																				let params = JSON.stringify($.makeArray(options));
																				
																				options = {};
																				options.params = params;
																				options.table = 'Empresa';
																				
																				return options;
																			}
																		},
																		serverFiltering: true,
																		filter: { field: "ven_emp__edo_id_c", operator: "neq", value: 7},
																		pageSize: 20,
																		schema: {
																			model: {
																				id: 'ven_emp_id_c',
																				fields: {
																					ven_emp_nombre_c: { type: 'string' }
																				}
																			}
																		}
																	},
																	filter: 'contains',
																	fillMode: 'flat',
																	rounded: 'large',
																	change: function(e){

																		let uiModal = $("#ModalArchivo");

																		uiModal.dimmer('show');

																		let value = (this.value()) ? this.value() : null;

																		$.ajax({
																			method: 'post',
																			url: '/ventas/wsg/procesos-venta/registro-datos',
																			data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc_comprador__ven_emp_id: value })}
																		}).done(function(jsn){

																			uiModal.dimmer('hide');

																			uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

																		});
																		
																	}
																}
															},
															{
																type: 'button',
																id: 'btnEditarComprador',
																class: 'teal',
																icon: 'edit',
																field: {
																	wide: 'two'
																},
																button: {
																	onclick: function(e){

																		modalRegistroArchivoComprador(id);
																		console.log('editar Comprador');
																	}

																}

															}
															
														]
													},
													{
														type: 'divider'
													},
													{
														type: 'checkboxgroup',
														name: 'ven_arc_comprador_ignore',
														checkboxgroup: {
															inputName: 'ven_arc_comprador_ignore',
															enabled: false,
															items: [
																{ value: 1, label: 'Ocultar Comprador' }
															],
															change: function(e){

																let uiModal = $("#ModalArchivo");

																uiModal.dimmer('show');

																$.ajax({
																	method: 'post',
																	url: '/ventas/wsg/procesos-venta/registro-datos',
																	data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc_comprador_ignore: e.target[0].checked })}
																}).done(function(jsn){

																	uiModal.dimmer('hide');

																	uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

																});

															}
														}
													}
												]
											}
										]
									},
									{
										type: 'segment', // productos
										class: 'raised blue ' + ((!id) ? 'disabled': ''),
										content: [
											{
												type: 'divider',
												class: 'horizontal tiny',
												title: 'Productos',
												icon: 'dolly flatbed'
											},
											{
												type: 'form',
												submit: false,
												fields: [
													{
														type: 'select',
														id: 'selectProducto',
														name: 'ven_arc_prod__ven_prod_id',
														select: {
															autoBind: false,
															label:false,
															dataTextField: 'ven_prod_titulo',
															dataValueField: 'ven_prod_id',
															dataSource: {
																transport: {
																	read: {
																		url: '/ventas/wsg/procesos-venta/listado-datos'
																	},
																	parameterMap: function(options){
																		let params = JSON.stringify($.makeArray(options));
																		
																		options = {};
																		options.params = params;
																		options.table = 'Producto';
																		options.joins =  JSON.stringify({ articulo: true });
																		
																		return options;
																	}
																},
																serverFiltering: true,
																filter: { field: "ven_prod__edo_id", operator: "neq", value: 7},
																pageSize: 20,
																schema: {
																	model: {
																		id: 'ven_prod_id',
																		fields: {
																			ven_prod_titulo: { type: 'string' },
																			art_codigo: { type: 'string' },
																			ven_prod_talla: { type: 'string' }
																		}
																	}
																}
															},
															//template: "<b>#= art_codigo#</b> - #= ven_prod_titulo #",
															template: '<strong>#= art_codigo #</strong>: <span>#= ven_prod_titulo # # if(ven_prod_talla){ # - #= ven_prod_talla # # } #</span>',
															//valueTemplate: "<b>#= art_codigo#</b> - #= ven_prod_titulo #",
															valueTemplate: '<strong>#= art_codigo #</strong>: <span>#= ven_prod_titulo # # if(ven_prod_talla){ # - #= ven_prod_talla # # } #</span>',
															filter: 'contains',
															fillMode: 'flat',
															rounded: 'large',
															change: function(e){

																let uiModal = $("#ModalArchivo");
																let thisSelect = this;

																uiModal.dimmer('show');

																let value = (thisSelect.value()) ? thisSelect.value() : null;

																$.ajax({
																	method: 'post',
																	url: '/ventas/wsg/procesos-venta/registro-datos',
																	data: { table: 'ArchivoProducto', datos: JSON.stringify({ ven_arc_prod__ven_arc_id: id, ven_arc_prod__ven_prod_id: value })}
																}).done(function(jsn){

																	uiModal.dimmer('hide');

																	uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.archivo);
																	uiModal.find("#gridProductos").data("kendoGrid").dataSource.read();

																	thisSelect.value(-1);

																});
																
															}
														}
													},
													{
														type: 'divider'
													},
													{
														type: 'checkboxgroup',
														name: 'ven_arc_monto_aprox_ignore',
														checkboxgroup: {
															inputName: 'ven_arc_monto_aprox_ignore',
															items: [
																{ value: 1, label: 'Ocultar Monto Aprox.' }
															],
															change: function(e){

																let uiModal = $("#ModalArchivo");

																uiModal.dimmer('show');

																$.ajax({
																	method: 'post',
																	url: '/ventas/wsg/procesos-venta/registro-datos',
																	data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc_monto_aprox_ignore: e.target[0].checked })}
																}).done(function(jsn){

																	uiModal.dimmer('hide');

																	uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

																});

															}
														}
													}
												]
											},
											{
												type: 'divider'
											},
											{
												type: 'grid',
												id: 'gridProductos',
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
																options.table = 'ArchivoProducto';
																options.joins =  JSON.stringify({ producto: true});
																
																return options;
															}
														},
														serverFiltering: true,
														filter: [
															{ field: "ven_arc_prod__ven_arc_id", operator: "eq", value: id},
															{ field: "ven_arc_prod__edo_id", operator: "neq", value: 7},
														],
														schema: {
															model: {
																id: 'ven_arc_prod_id',
																fields: {
																	archivo: { type: 'number'}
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
																						
																						return options;
																					}
																				},
																				serverFiltering: true,
																				filter: [
																					{ field: "estado_actual", operator: "eq", value: dataItem.ven_arc_prod__edo_id},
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

																				let actions = [
																					{ template: '<span class="k-fab-item-text">Unir Arriba</span> <a class="ui '+ ( (dataItem.ven_arc_prod_unir == 1) ? 'purple' : 'grey') +' icon label"><i class="arrow up icon"></i></a>', click: function(){ UnirProductos(dataItem.ven_arc_prod_id, 1); } },
																					{ template: '<span class="k-fab-item-text">Sin Unir</span> <a class="ui '+ ( (dataItem.ven_arc_prod_unir == 0) ? 'purple' : 'grey') +' icon label"><i class="arrows alternate horizontal icon"></i></i></a>', click: function(){ UnirProductos(dataItem.ven_arc_prod_id, 0); } },
																					{ template: '<span class="k-fab-item-text">Unir Abajo</span> <a class="ui '+ ( (dataItem.ven_arc_prod_unir == 2) ? 'purple' : 'grey') +' icon label"><i class="arrow down icon"></i></i></a>', click: function(){ UnirProductos(dataItem.ven_arc_prod_id, 2); } }
																				];

																				await new Promise( resolve => {

																					if(items.length === 0){

																						resolve();

																					}

																					$.each(items, function(index, element){

																						switch(element.flu_acc__acc_id){
																							case '1':
																							case '2':
																								actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){ modalRegistroArchivoProducto(dataItem.ven_arc_prod_id) } });
																								break;
																							default:
																								actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																									
																									modalActualizarEstado({
																										data: { id: dataItem.ven_arc_prod_id, table: 'ArchivoProducto', estado: element.flu_acc_sig__edo_id},
																										kendogrid: $("#gridProductos").data('kendoGrid'),
																										success: function(response){

																											let uiModal = $("#ModalArchivo");

																											uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + id);
																										}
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

																			function UnirProductos(id, value){

																				let uiModal = $("#ModalArchivo");

																				uiModal.dimmer('show');

																				$.ajax({
																					method: 'post',
																					url: '/ventas/wsg/procesos-venta/registro-datos/',
																					data: { table: 'ArchivoProducto', datos: JSON.stringify({ ven_arc_prod_id: id, ven_arc_prod_unir: value })}
																				}).done(function(jsn){

																					uiModal.dimmer('hide');

																					uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.archivo);

																					uiModal.find("#gridProductos").data("kendoGrid").dataSource.read();

																				});
																			}

																		}
																	}]
																}
															]
														},
														{
															title: "",
															headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Productos Agregados</div>',
															headerAttributes: { style: "background: white; text-align: center; color: blue;"},
															columns: [
																{
																	field: "", title: 'Producto', width: 200, attributes:{ style: "text-align: center;" },
																	headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Producto</div>',
																	template: function(dataItem) {
																		
																		let titulo = dataItem.ven_arc_prod_titulo || dataItem.ven_prod_titulo || '';
																		let nombre = dataItem.ven_arc_prod_nombre || dataItem.ven_prod_nombre || '';
																		return titulo + '<br>' + nombre;
																	},
																	hidden: false, sortable: false, filterable: false, columnMenu: false
																},
																{
																	field: "", title: 'Precio', width: 100, attributes:{ style: "text-align: center;" },
																	headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Precio</div>',
																	template: function(dataItem) {
																		let unidad = dataItem.ven_arc_prod_unidad_precio || '';
																		let precio = dataItem.ven_arc_prod_precio || 0;

																		return unidad + '<br>' + precio;
																	},
																	hidden: false, sortable: false, filterable: false, columnMenu: false
																},
																{
																	field: "", title: 'Cantidad', width: 100, attributes:{ style: "text-align: center;" },
																	headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Cantidad</div>',
																	template: function(dataItem){
																		let unidad = dataItem.ven_arc_prod_unidad_cantidad || '';
																		let cantidad = dataItem.ven_arc_prod_cantidad || 0;
																		let detalle = dataItem.ven_arc_prod_detalle_cantidad || '';

																		return unidad + '<br>' + cantidad + '<br>' + detalle;
																	},
																	hidden: false, sortable: false, filterable: false, columnMenu: false
																},
																{
																	field: "ven_arc_prod_monto", title: 'Monto', width: 100, attributes:{ style: "text-align: center;" },
																	headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Monto</div>',
																	template: function(dataItem){
																		let unidad = dataItem.ven_arc_prod_unidad_monto || '';
																		let monto = dataItem.ven_arc_prod_monto || 0;

																		return unidad + '<br>' + monto;
																	},
																	hidden: false, sortable: false, filterable: false, columnMenu: false
																}
															]
															
														}
													],
													scrollable: {
														endless :true
													}
												}
											},
										]
									},
									{
										type: 'segment', // cuenta
										class: 'raised blue ' + ((!id) ? 'disabled': ''),
										content: [
											{
												type: 'divider',
												class: 'horizontal tiny',
												title: 'Condiciones de Pago',
												icon: 'money check'
											},
											{
												type: 'form',
												submit: false,
												fields: [
													{
														type: 'fields',
														count: 'two',
														fields: [
															{
																type: 'select',
																id: 'selectDetalle',
																name: 'ven_arc__ven_det_id',
																field: {
																	wide: 'fourteen'
																},
																select: {
																	autoBind: false,
																	label:{
																		content: 'Detalle'
																	},
																	dataTextField: 'ven_det_descripcion',
																	dataValueField: 'ven_det_id',
																	dataSource: {
																		transport: {
																			read: {
																				url: '/ventas/wsg/procesos-venta/listado-datos'
																			},
																			parameterMap: function(options){
																				let params = JSON.stringify($.makeArray(options));
																				
																				options = {};
																				options.params = params;
																				options.table = 'Detalle';
																				
																				return options;
																			}
																		},
																		serverFiltering: true,
																		filter: { field: "ven_det__edo_id", operator: "neq", value: 7},
																		pageSize: 20,
																		schema: {
																			model: {
																				id: 'ven_det_id',
																				fields: {
																					ven_det_descripcion: { type: 'string' }
																				}
																			}
																		}
																	},
																	filter: 'contains',
																	fillMode: 'flat',
																	rounded: 'large',
																	change: function(e){

																		let uiModal = $("#ModalArchivo");
																		let thisSelect = this;

																		uiModal.dimmer('show');

																		let value = (thisSelect.value()) ? thisSelect.value() : null;

																		$.ajax({
																			method: 'post',
																			url: '/ventas/wsg/procesos-venta/registro-datos',
																			data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc__ven_det_id: value })}
																		}).done(function(jsn){

																			uiModal.dimmer('hide');

																			uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

																		});
																		
																	}
																}
															},
															{
																type: 'button',
																id: 'btnEditarDetalle',
																class: 'teal',
																label: true,
																icon: 'edit',
																field: {
																	wide: 'two'
																},
																button: {
																	onclick: function(e){

																		modalRegistroArchivoDetalle(id);

																	}

																}
																
															}

														]
													},
													{
														type: 'divider'
													},
													{
														type: 'fields',
														count: 'two',
														fields: [
															{
																type: 'select',
																id: 'selectCuenta',
																name: 'ven_arc__ven_cuent_id',
																field: {
																	wide: 'fourteen'
																},
																select: {
																	autoBind: false,
																	label:{
																		content: 'Cuenta'
																	},
																	//enable: (id) ? true : false,
																	dataTextField: 'ven_cuent_banco_nombre',
																	dataValueField: 'ven_cuent_id',
																	dataSource: {
																		transport: {
																			read: {
																				url: '/ventas/wsg/procesos-venta/listado-datos'
																			},
																			parameterMap: function(options){
																				let params = JSON.stringify($.makeArray(options));
																				
																				options = {};
																				options.params = params;
																				options.table = 'Cuenta';
																				
																				return options;
																			}
																		},
																		serverFiltering: true,
																		filter: { field: "ven_cuent__edo_id", operator: "neq", value: 7},
																		pageSize: 20,
																		schema: {
																			model: {
																				id: 'ven_cuent_id',
																				fields: {
																					ven_cuent_banco_nombre: { type: 'string' }
																				}
																			}
																		}
																	},
																	filter: 'contains',
																	fillMode: 'flat',
																	rounded: 'large',
																	change: function(e){

																		let uiModal = $("#ModalArchivo");
																		let thisSelect = this;

																		uiModal.dimmer('show');

																		let value = (thisSelect.value()) ? thisSelect.value() : null;

																		$.ajax({
																			method: 'post',
																			url: '/ventas/wsg/procesos-venta/registro-datos',
																			data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc__ven_cuent_id: value })}
																		}).done(function(jsn){

																			uiModal.dimmer('hide');

																			uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

																		});
																		
																	}
																}
															},
															{
																type: 'button',
																id: 'btnEditarCuenta',
																class: 'teal',
																icon: 'edit',
																label: true,
																field: {
																	wide: 'two'
																},
																button: {
																	onclick: function(e){

																		modalRegistroArchivoCuenta(id);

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
										type: 'segment', // documentos
										class: 'raised blue ' + ((!id) ? 'disabled': ''),
										content: [
											{
												type: 'divider',
												class: 'horizontal tiny',
												title: 'Documentos',
												icon: 'file alternate outline'
											},
											{
												type: 'form',
												submit: false,
												fields: [
													{
														type: 'select',
														id: 'selectDocumentos',
														name: 'ven_arc_doc_id',
														select: {
															autoBind: false,
															label: false,
															dataTextField: 'ven_doc_descripcion',
															dataValueField: 'ven_doc_id',
															dataSource: {
																transport: {
																	read: {
																		url: '/ventas/wsg/procesos-venta/listado-datos'
																	},
																	parameterMap: function(options){
																		let params = JSON.stringify($.makeArray(options));
																		
																		options = {};
																		options.params = params;
																		options.table = 'Documento';
																		
																		return options;
																	}
																},
																serverFiltering: true,
																filter: { field: "ven_doc__edo_id", operator: "neq", value: 7},
																pageSize: 20,
																schema: {
																	model: {
																		id: 'ven_doc_id',
																		fields: {
																			ven_doc_descripcion: { type: 'string' }
																		}
																	}
																}
															},
															filter: 'contains',
															fillMode: 'flat',
															rounded: 'large',
															change: function(e){

																let uiModal = $("#ModalArchivo");
																let thisSelect = this;

																uiModal.dimmer('show');

																let value = (thisSelect.value()) ? thisSelect.value() : null;

																$.ajax({
																	method: 'post',
																	url: '/ventas/wsg/procesos-venta/registro-datos',
																	data: { table: 'ArchivoDocumento', datos: JSON.stringify({ ven_arc_doc__ven_arc_id: id, ven_arc_doc__ven_doc_id: value })}
																}).done(function(jsn){

																	uiModal.dimmer('hide');

																	uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.archivo);
																	uiModal.find("#gridDocumentos").data("kendoGrid").dataSource.read();

																	thisSelect.value(-1);

																});
																
															}
														}
													}
												]
											},
											{
												type: 'divider'
											},
											{
												type: 'grid',
												id: 'gridDocumentos',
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
																options.table = 'ArchivoDocumento';
																options.joins = JSON.stringify({ documento: true });
																
																return options;
															}
														},
														serverFiltering: true,
														filter: [
															{ field: "ven_arc_doc__ven_arc_id", operator: "eq", value: id},
															{ field: "ven_arc_doc__edo_id", operator: "neq", value: 7}
														],
														pageSize: 50,
														schema: {
															model: {
																id: 'ven_arc_doc_id',
																fields: {}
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
																						
																						return options;
																					}
																				},
																				serverFiltering: true,
																				filter: [
																					{ field: "estado_actual", operator: "eq", value: dataItem.ven_arc_doc__edo_id},
																					{ field: "accion", operator: "contains", value: 3}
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
																							default:
																								actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																									
																									modalActualizarEstado({
																										data: { id: dataItem.ven_arc_doc_id, table: 'ArchivoDocumento', estado: element.flu_acc_sig__edo_id},
																										kendogrid: $("#gridDocumentos").data('kendoGrid'),
																										success: function(response){

																											let uiModal = $("#ModalArchivo");

																											uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + id);
																										}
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
															headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Documentos Agregados</div>',
															headerAttributes: { style: "background: white; text-align: center; color: blue;"},
															columns: [
																{
																	field: "ven_arc_doc_descripcion", title: 'Documento', width: 300, attributes:{ style: "white-space:nowrap; overflow: hidden; text-overflow: ellipsis;"},
																	headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Documento</div>',
																	template: function(dataItem){
																		let documento = dataItem.ven_arc_doc_descripcion || dataItem.ven_doc_descripcion || '------------';

																		return documento;

																	},
																	hidden: false, sortable: false, filterable: false, columnMenu: false
																}
															]
															
														}
													],
													scrollable: {
														endless: true
													}
													
												}
											},
										]
									},
									{
										type: 'segment', // inspección
										class: 'raised blue ' + ((!id) ? 'disabled': ''),
										content: [
											{
												type: 'divider',
												class: 'horizontal tiny',
												title: 'Inspección',
												icon: 'clone outline'
											},
											{
												type: 'checkboxgroup',
												name: 'ven_arc_inspeccion_ignore',
												checkboxgroup: {
													inputName: 'ven_arc_inspeccion_ignore',
													items: [
														{ value: 1, label: 'Ocultar Inspección' }
													],
													change: function(e){

														let uiModal = $("#ModalArchivo");

														uiModal.dimmer('show');

														$.ajax({
															method: 'post',
															url: '/ventas/wsg/procesos-venta/registro-datos',
															data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc_inspeccion_ignore: e.target[0].checked })}
														}).done(function(jsn){

															uiModal.dimmer('hide');

															uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

														});

													}
												}
											},
											{
												type: 'divider',
											},
											{
												type: 'form',
												id: 'formInspeccion',
												fields: [
													{
														type: 'hidden',
														name: 'ven_arc_id',
														validation: {
															rules: [
																{ type: 'integer' }
															]
														}
													},
													{
														type: 'textarea',
														id: 'textareaInspeccion',
														name: 'ven_arc_inspeccion',
														textarea: {
															placeholder: 'Texto aqui',
															rows: 5,
															fillMode: 'outline',
															label: {
																content: 'Inspección - Descripción'
															}
														},
														validation: {
															rules: [
																{ type: 'empty' }
															]
														}
													}
												],
												formValidation:{
													closeModal: false,
													clearFields: false,
													ajax:{
														url:'/ventas/wsg/procesos-venta/registro-datos',
														data: { table: 'Archivo' },
														success: function(jsn){

															let uiModal = $("#ModalArchivo");

															uiModal.dimmer('hide');

															uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

														}
													}
												}
											}
										]
									},
									{
										type: 'segment', // condicion adicional
										class: 'raised blue ' + ((!id) ? 'disabled': ''),
										content: [
											{
												type: 'divider',
												class: 'horizontal tiny',
												title: 'Condición Adicional',
												icon: 'tasks	'
											},
											{
												type: 'form',
												submit: false,
												fields: [
													{
														type: 'select',
														id: 'selectCondicionAdicional',
														name: 'ven_arc_cond_adc_id',
														select: {
															autoBind: false,
															label: false,
															dataTextField: 'ven_cond_adc_descripcion_truncado',
															dataValueField: 'ven_cond_adc_id',
															dataSource: {
																transport: {
																	read: {
																		url: '/ventas/wsg/procesos-venta/listado-datos'
																	},
																	parameterMap: function(options){
																		let params = JSON.stringify($.makeArray(options));
																		
																		options = {};
																		options.params = params;
																		options.table = 'CondicionAdicional';
																		
																		return options;
																	}
																},
																serverFiltering: true,
																filter: { field: "ven_cond_adc__edo_id", operator: "neq", value: 7},
																pageSize: 20,
																schema: {
																	model: {
																		id: 'ven_cond_adc_id',
																		fields: {
																			ven_cond_adc_descripcion_truncado: { type: 'string' }
																		}
																	}
																}
															},
															filter: 'contains',
															fillMode: 'flat',
															rounded: 'large',
															change: function(e){

																let uiModal = $("#ModalArchivo");
																let thisSelect = this;

																uiModal.dimmer('show');

																let value = (thisSelect.value()) ? thisSelect.value() : null;

																$.ajax({
																	method: 'post',
																	url: '/ventas/wsg/procesos-venta/registro-datos',
																	data: { table: 'ArchivoCondicionAdicional', datos: JSON.stringify({ ven_arc_cond_adc__ven_arc_id: id, ven_arc_cond_adc__ven_cond_adc_id: value })}
																}).done(function(jsn){

																	uiModal.dimmer('hide');

																	uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.archivo);
																	uiModal.find("#gridCondicionAdicional").data("kendoGrid").dataSource.read();

																	thisSelect.value(-1);

																});
															}
														}
													}
												]
											},
											{
												type: 'divider'
											},
											{
												type: 'grid',
												id: 'gridCondicionAdicional',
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
																options.table = 'ArchivoCondicionAdicional';
																options.joins = JSON.stringify({ condicion_adicional : true });
																
																return options;
															}
														},
														serverFiltering: true,
														filter: [
															{ field: "ven_arc_cond_adc__ven_arc_id", operator: "eq", value: id},
															{ field: "ven_arc_cond_adc__edo_id", operator: "neq", value: 7}
														],
														pageSize: 50,
														schema: {
															model: {
																id: 'ven_arc_cond_adc_id',
																fields: {}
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
																						
																						return options;
																					}
																				},
																				serverFiltering: true,
																				filter: [
																					{ field: "estado_actual", operator: "eq", value: dataItem.ven_arc_cond_adc__edo_id},
																					{ field: "accion", operator: "contains", value: 3}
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
																							default:
																								actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																									
																									modalActualizarEstado({
																										data: { id: dataItem.ven_arc_cond_adc_id, table: 'ArchivoCondicionAdicional', estado: element.flu_acc_sig__edo_id},
																										kendogrid: $("#gridCondicionAdicional").data('kendoGrid'),
																										success: function(response){

																											let uiModal = $("#ModalArchivo");

																											uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + id);
																										}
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
															headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Condiciones Adicionales Agregados</div>',
															headerAttributes: { style: "background: white; text-align: center; color: blue;"},
															columns: [
																{
																	field: "ven_arc_cond_adc_descripcion", title: 'Condición Adicional', width: 300, attributes:{ style: "white-space:nowrap; overflow: hidden; text-overflow: ellipsis;"},
																	headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Condición Adicional</div>',
																	template: function(dataItem){
																		let condicionAdicional = dataItem.ven_arc_cond_adc_descripcion || dataItem.ven_cond_adc_descripcion || '------------';

																		return condicionAdicional;

																	},
																	hidden: false, sortable: false, filterable: false, columnMenu: false
																}
															]
															
														}
													],
													scrollable: {
														endless: true
													}
													
												}
											},
										]
									},
									{
										type: 'segment', // condicion especial
										class: 'raised blue ' + ((!id) ? 'disabled': ''),
										content: [
											{
												type: 'divider',
												class: 'horizontal tiny',
												title: 'Condición Especial',
												icon: 'tasks'
											},
											{
												type: 'form',
												submit: false,
												fields: [
													{
														type: 'select',
														id: 'selectCondicionEspecial',
														name: 'ven_arc_cond_esp_id',
														select: {
															autoBind: false,
															label: false,
															dataTextField: 'ven_cond_esp_descripcion_truncado',
															dataValueField: 'ven_cond_esp_id',
															dataSource: {
																transport: {
																	read: {
																		url: '/ventas/wsg/procesos-venta/listado-datos'
																	},
																	parameterMap: function(options){
																		let params = JSON.stringify($.makeArray(options));
																		
																		options = {};
																		options.params = params;
																		options.table = 'CondicionEspecial';
																		
																		return options;
																	}
																},
																serverFiltering: true,
																filter: { field: "ven_cond_esp__edo_id", operator: "neq", value: 7},
																pageSize: 20,
																schema: {
																	model: {
																		id: 'ven_cond_esp_id',
																		fields: {
																			ven_cond_esp_descripcion_truncado: { type: 'string' }
																		}
																	}
																}
															},
															filter: 'contains',
															fillMode: 'flat',
															rounded: 'large',
															change: function(e){

																let uiModal = $("#ModalArchivo");
																let thisSelect = this;

																uiModal.dimmer('show');

																let value = (thisSelect.value()) ? thisSelect.value() : null;

																$.ajax({
																	method: 'post',
																	url: '/ventas/wsg/procesos-venta/registro-datos',
																	data: { table: 'ArchivoCondicionEspecial', datos: JSON.stringify({ ven_arc_cond_esp__ven_arc_id: id, ven_arc_cond_esp__ven_cond_esp_id: value })}
																}).done(function(jsn){

																	uiModal.dimmer('hide');

																	uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.archivo);
																	uiModal.find("#gridCondicionEspecial").data("kendoGrid").dataSource.read();

																	thisSelect.value(-1);

																});
																
															}
														}
													}
												]
											},
											{
												type: 'divider'
											},
											{
												type: 'checkboxgroup',
												name: 'ven_arc_condicion_especial_ignore',
												checkboxgroup: {
													inputName: 'ven_arc_condicion_especial_ignore',
													items: [
														{ value: 1, label: 'Ocultar Condición Especial' }
													],
													change: function(e){

														let uiModal = $("#ModalArchivo");

														uiModal.dimmer('show');

														$.ajax({
															method: 'post',
															url: '/ventas/wsg/procesos-venta/registro-datos',
															data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc_condicion_especial_ignore: e.target[0].checked })}
														}).done(function(jsn){

															uiModal.dimmer('hide');

															uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

														});

													}
												}
											},
											{
												type: 'divider'
											},
											{
												type: 'grid',
												id: 'gridCondicionEspecial',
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
																options.table = 'ArchivoCondicionEspecial';
																options.joins = JSON.stringify({ condicion_especial: true });
																
																return options;
															}
														},
														serverFiltering: true,
														filter: [
															{ field: "ven_arc_cond_esp__ven_arc_id", operator: "eq", value: id},
															{ field: "ven_arc_cond_esp__edo_id", operator: "neq", value: 7},
														],
														pageSize: 50,
														schema: {
															model: {
																id: 'ven_arc_cond_esp_id',
																fields: {}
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
																						
																						return options;
																					}
																				},
																				serverFiltering: true,
																				filter: [
																					{ field: "estado_actual", operator: "eq", value: dataItem.ven_arc_cond_esp__edo_id},
																					{ field: "accion", operator: "contains", value: 3}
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
																							default:
																								actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																									
																									modalActualizarEstado({
																										data: { id: dataItem.ven_arc_cond_esp_id, table: 'ArchivoCondicionEspecial', estado: element.flu_acc_sig__edo_id},
																										kendogrid: $("#gridCondicionEspecial").data('kendoGrid'),
																										success: function(response){

																											let uiModal = $("#ModalArchivo");

																											uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + id);
																										}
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
															headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Condiciones Especiales Agregados</div>',
															headerAttributes: { style: "background: white; text-align: center; color: blue;"},
															columns: [
																{
																	field: "ven_arc_cond_esp_descripcion", title: 'Condición Especial', width: 300, attributes:{ style: "white-space:nowrap; overflow: hidden; text-overflow: ellipsis;"},
																	headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Condición Especial</div>',
																	template: function(dataItem){
																		let condicionEspecial = dataItem.ven_arc_cond_esp_descripcion || dataItem.ven_cond_esp_descripcion || '------------';

																		return condicionEspecial;

																	},
																	hidden: false, sortable: false, filterable: false, columnMenu: false
																}
															]
															
														}
													]
													,scrollable: {
														endless: true
													}
												}
											},
										]
									},

								]
							},
							{
								type: 'segment',
								class: 'vertically fitted ' + ((!id) ? 'disabled': ''),
								content: [
									{
										type: 'pdfviewer',
										id: 'viewerPdfView',
										pdfviewer: {
											toolbar: {
												items: [
													{
														type: "button",
														icon: "arrow-rotate-cw",
														click: function(){

															let uiModal = $("#ModalArchivo");

															uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + id);

														}
													},
													"spacer",
													{
														type: "button", 
														icon: 'download', 
														click: function () {
													
															let uiModal = $("#ModalArchivo");

															toastDescarga(id, 'Archivo', uiModal); 

														}
													}
												]
											},
											width: '100%',
											height: '100%'
										}
									}

								]
							}

						]
					}

                ],
				onShow: function(){

					let dimmerArchivo = $(this).dimmer({
						dimmerName: 'dimmerArchivo',
						variation: 'inverted',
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

					$(this).find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + id);

				},
				onHide: function(){

					$(this).find("#dateFechaArchivo").data('kendoDatePicker').destroy();
					$(this).find("#radioGroupIdioma").data('kendoRadioGroup').destroy();
					$(this).find("#selectPuertoOrigen").data('kendoDropDownList').destroy();
					$(this).find("#selectPuertoDescarga").data('kendoDropDownList').destroy();
					$(this).find("#dateFechaEnvio").data('kendoDatePicker').destroy();
					$(this).find("#selectCondicionEmbarque").data('kendoDropDownList').destroy();

					$(this).find("#selectVendedor").data('kendoDropDownList').destroy();

					$(this).find("#selectComprador").data('kendoDropDownList').destroy();

					$(this).find("#selectProducto").data('kendoDropDownList').destroy();
					$(this).find("#gridProductos").data('kendoGrid').destroy();

					$(this).find("#selectDetalle").data('kendoDropDownList').destroy();
					$(this).find("#selectCuenta").data('kendoDropDownList').destroy();

					$(this).find("#selectDocumentos").data('kendoDropDownList').destroy();
					$(this).find("#gridDocumentos").data('kendoGrid').destroy();

					$(this).find("#textareaInspeccion").data('kendoTextArea').destroy();

					$(this).find("#selectCondicionAdicional").data('kendoDropDownList').destroy();
					$(this).find("#gridCondicionAdicional").data('kendoGrid').destroy();

					$(this).find("#selectCondicionEspecial").data('kendoDropDownList').destroy();
					$(this).find("#gridCondicionEspecial").data('kendoGrid').destroy();

					$(this).find("#viewerPdfView").data("kendoPDFViewer").destroy();

				},
				onHidden: function(){

					$(this).remove();

				}
            },
			data:{
				identificador: id,
				ajax: {
					url: '/ventas/wsg/procesos-venta/seleccionar-datos',
					data: { 
						table: 'Archivo', 
						id : id, 
						joins: JSON.stringify({
							cuenta: true, 
							detalle: true, 
							puerto_origen: true, 
							puerto_destino: true, 
							incotermino: true, 
							empresa_vendedor: true, 
							empresa_comprador: true,
							direccion: true,
							empaque: true
						})
					}
				}
			}
        });


	}

	function modalRegistroProformaNuevo(tipo, id){

		let modalArchivo = modalRegistro({
            modal: {
				id: 'ModalArchivo',
                title: {
                    icon: 'file pdf',
                    content: 'Registro Proforma'
                },
				blurring: true,
				closable: true,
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
						type: 'segments',
						class: 'horizontal equal width fitted basic',
						id: 'segmentContentModal',
						style: 'height: 100%; margin: unset;',
						content: [
							{
								type: 'segment',
								class: 'vertically fitted basic scrolling',
								style: 'height: 100%; min-height: 100%;',
								content: [
									{
										type: 'form',
										id: 'formRegistroPrincipal',
										class: 'ui segment',
										fields: [
											{
												type: 'hidden',
												name: 'ven_arc_id',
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
														type: 'date',
														name: 'ven_arc_fecha_archivo',
														id: 'dateFechaArchivo',
														label: 'Fecha Archivo',
														date: {
															label: {
																content: 'Fecha Archivo'
															},
															componentType: 'modern',
															fillMode: 'outline',
															format: 'dd/MM/yyyy',
															dateInput: true,
															autoFill: true,
															value: new Date()
														},
														validation: {
															rules: [
																{ type: 'empty' },
																{
																	type: 'regExp',
																	value: /^(0?[1-9]|[12][0-9]|3[01])\/(0?[1-9]|1[0-2])\/\d{4}$/,
																	prompt: 'Formato inválido (DD/MM/YYYY)'
																}
															]
														}
													},
													{
														type: 'radiogroup',
														id: 'radioGroupIdioma',
														name: 'ven_arc_idioma',
														label: 'Idioma Archivo',
														radiogroup: {
															items: [{ label: "Español (ES)", value: 'Español' }, { label: "Ingles (EN)", value: 'Ingles'}],
															inputName: 'ven_arc_idioma',
															layout: 'horizontal',
															change: function(e){

																let uiModal = $("#ModalArchivo");

																if(id){

																	uiModal.find('#formRegistroPrincipal').submit();

																	return;

																}
																
																uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?tipo=Proforma&idioma=" + e.newValue);
																
																
															}
														},
														validation: {
															rules: [
																{ type: 'empty' }
															]
														}
													}
												]
											},
											{
												type: 'divider',
												class: 'horizontal mini',
												title: 'Detalles'
											},
											{
												type: 'fields',
												count: 'two',
												fields: [
													{
														type: 'textbox',
														name: 'ven_arc_numero',
														textbox: {
															fillMode: 'outline',
															label: {
																content: 'Número de Archivo'
															},
															placeholder: 'Autogenerado',
															readonly: true
														},
														validation: {
															optional: true,
															rules: [
																{ type: 'empty' }
															]
														}

													},
													{
														type: 'textbox',
														name: 'ven_arc_contenedor',
														textbox: {
															fillMode: 'outline',
															label: {
																content: 'Número de Contenedor'
															},
															placeholder: 'Número de Contenedor',
														},
														validation: {
															rules: [
																{ type: 'empty' },
																{ type: 'integer' }
															]
														}

													}
												]
											},
											{
												type: 'fields',
												count: 'two',
												fields: [
													{
														type: 'select',
														id: 'selectPuertoOrigen',
														name: 'ven_arc_origen__ven_prt_id',
														select: {
															label: {
																content : 'Puerto de Origen'
															},
															autoBind: false,
															dataTextField: 'ven_prt_nombre_o',
															dataValueField: 'ven_prt_id_o',
															template: '#=  ven_prt_nombre_o #, #= ven_prt_pais_o #',
															valueTemplate: '#=  ven_prt_nombre_o #, #= ven_prt_pais_o #',
															dataSource: {
																transport: {
																	read: {
																		url: '/ventas/wsg/procesos-venta/listado-datos'
																	},
																	parameterMap: function(options){
																		let params = JSON.stringify($.makeArray(options));
																		
																		options = {};
																		options.params = params;
																		options.table = 'Puerto';
																		
																		return options;
																	}
																},
																serverFiltering: true,
																filter: { field: "ven_prt__edo_id_o", operator: "neq", value: 7},
																pageSize: 20,
																schema: {
																	model: {
																		id: 'ven_prt_id_o',
																		fields: {
																			ven_prt_nombre_o: { type: 'string' },
																			ven_prt_pais_o : { type: 'string' }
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
																{ type: 'empty' }
															]
														}
													},
													{
														type: 'select',
														id: 'selectPuertoDescarga',
														name: 'ven_arc_descarga__ven_prt_id',
														select: {
															label: {
																content : 'Puerto de Descarga'
															},
															autoBind: false,
															dataTextField: 'ven_prt_nombre_d',
															dataValueField: 'ven_prt_id_d',
															template: '#=  ven_prt_nombre_d #, #= ven_prt_pais_d #',
															valueTemplate: '#=  ven_prt_nombre_d #, #= ven_prt_pais_d #',
															dataSource: {
																transport: {
																	read: {
																		url: '/ventas/wsg/procesos-venta/listado-datos'
																	},
																	parameterMap: function(options){
																		let params = JSON.stringify($.makeArray(options));
																		
																		options = {};
																		options.params = params;
																		options.table = 'Puerto';
																		
																		return options;
																	}
																},
																serverFiltering: true,
																filter: { field: "ven_prt__edo_id_d", operator: "neq", value: 7},
																pageSize: 20,
																schema: {
																	model: {
																		id: 'ven_prt_id_d',
																		fields: {
																			ven_prt_nombre_d: { type: 'string' },
																			ven_prt_pais_d: { type: 'string' }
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
																{ type: 'empty' }
															]
														}
													}

												]
											},
											{
												type: 'fields',
												count: 'two',
												fields: [
													{
														type: 'date',
														name: 'ven_arc_fecha_envio',
														id: 'dateFechaEnvio',
														placeholder: 'Fecha Envío',
														date: {
															label: {
																content: 'Última fecha de envío'
															},
															componentType: 'modern',
															fillMode: 'outline',
															format: 'dd/MM/yyyy',
															dateInput: true,
															autoFill: true
														},
														validation: {
															rules: [
																{ type: 'empty' },
																{
																	type: 'regExp',
																	value: /^(0?[1-9]|[12][0-9]|3[01])\/(0?[1-9]|1[0-2])\/\d{4}$/,
																	prompt: 'Formato inválido (DD/MM/YYYY)'
																}
															]
														}
													},
													{
														type: 'select',
														id: 'selectCondicionEmbarque',
														name: 'ven_arc__ven_inc_id',
														select: {
															label: {
																content : 'Condición de Embarque (INCOTERM)'
															},
															autoBind: false,
															dataTextField: 'ven_inc_descripcion',
															dataValueField: 'ven_inc_id',
															dataSource: {
																transport: {
																	read: {
																		url: '/ventas/wsg/procesos-venta/listado-datos'
																	},
																	parameterMap: function(options){
																		let params = JSON.stringify($.makeArray(options));
																		
																		options = {};
																		options.params = params;
																		options.table = 'Incotermino';
																		
																		return options;
																	}
																},
																serverFiltering: true,
																filter: { field: "ven_inc__edo_id", operator: "neq", value: 7},
																pageSize: 20,
																schema: {
																	model: {
																		id: 'ven_inc_id',
																		fields: {
																			ven_inc_descripcion: { type: 'string' }
																		}
																	}
																}
															},
															filter: 'contains',
															fillMode: 'flat',
															rounded: 'large',
															dataBound: function(e) {
																console.log('dataBound');
															}
														},
														validation: {
															optional: true,
															rules: [
																{ type: 'empty' }
															]
														}
													}

												]
											}
											
										],
										formValidation:{
											closeModal: false,
											clearFields: false,
											ajax:{
												url:'/ventas/wsg/procesos-venta/registro-datos',
												data: { table: 'Archivo', datos: { ven_arc_tipo: 'Proforma' }},
												success: function(jsn){

													id = jsn.id;

													let uiModal = $("#ModalArchivo");

													uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

													uiModal.find('#formRegistroPrincipal').form('set values', {
														ven_arc_id: jsn.id,
														ven_arc_numero: jsn.numero
													});

													uiModal.find("#gridProductos").data('kendoGrid').dataSource._filter.filters = [
														{ field: "ven_arc_prod__ven_arc_id", operator: "eq", value: jsn.id},
														{ field: "ven_arc_prod__edo_id", operator: "neq", value: 7},
													];

													uiModal.find("#gridDocumentos").data('kendoGrid').dataSource._filter.filters = [
														{ field: "ven_arc_doc__ven_arc_id", operator: "eq", value: jsn.id},
														{ field: "ven_arc_doc__edo_id", operator: "neq", value: 7}
													];

													uiModal.find("#gridCondicionAdicional").data('kendoGrid').dataSource._filter.filters = [
														{ field: "ven_arc_cond_adc__ven_arc_id", operator: "eq", value: jsn.id},
														{ field: "ven_arc_cond_adc__edo_id", operator: "neq", value: 7}
													];
													uiModal.find('.segment').removeClass('disabled');

													$("#ListadoProforma").data("kendoGrid").dataSource.read();

												}
											}
										}
									},
									{
										type: 'segment', //Vendedor
										class: 'raised blue ' + ((!id) ? 'disabled': ''),
										content: [
											{
												type: 'form',
												submit: false,
												fields: [
													{
														type: 'divider',
														class: 'horizontal mini',
														title: 'Vendedor',
														icon: 'user'
													},
													{
														type: 'fields',
														count: 'two',
														fields: [
															{
																type: 'select',
																id: 'selectVendedor',
																name: 'ven_arc_vendedor__ven_emp_id',
																field: {
																	wide: 'fourteen'
																},
																select: {
																	autoBind: false,
																	label: false,
																	dataTextField: 'ven_emp_nombre_v',
																	dataValueField: 'ven_emp_id_v',
																	dataSource: {
																		transport: {
																			read: {
																				url: '/ventas/wsg/procesos-venta/listado-datos'
																			},
																			parameterMap: function(options){
																				let params = JSON.stringify($.makeArray(options));
																				
																				options = {};
																				options.params = params;
																				options.table = 'Empresa';
																				
																				return options;
																			}
																		},
																		serverFiltering: true,
																		filter: { field: "ven_emp__edo_id_v", operator: "neq", value: 7},
																		pageSize: 20,
																		schema: {
																			model: {
																				id: 'ven_emp_id_v',
																				fields: {
																					ven_emp_nombre_v: { type: 'string' }
																				}
																			}
																		}
																	},
																	filter: 'contains',
																	fillMode: 'flat',
																	rounded: 'large',
																	change: function(e){

																		let uiModal = $("#ModalArchivo")

																		uiModal.dimmer('show');

																		let value = (this.value()) ? this.value() : null;

																		$.ajax({
																			method: 'post',
																			url: '/ventas/wsg/procesos-venta/registro-datos',
																			data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc_vendedor__ven_emp_id: value })}
																		}).done(function(jsn){

																			uiModal.dimmer('hide');

																			uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

																		});
																		
																	}
																}
															},
															{
																type: 'button',
																icon: 'edit',
																class: 'teal',
																id: 'btnEditarVendedor',
																field: {
																	wide: 'two'
																},
																button: {
																	onclick: function(e){

																		modalRegistroArchivoVendedor(id);
																		console.log('edit Vendedor');
																	}
																}
															}

														]
													},
													{
														type: 'divider'
													},
													{
														type: 'checkboxgroup',
														name: 'ven_arc_vendedor_ignore',
														checkboxgroup: {
															inputName: 'ven_arc_vendedor_ignore',
															items: [
																{ value: 1, label: 'Ocultar Vendedor' }
															],
															change: function(e){

																let uiModal = $("#ModalArchivo");

																uiModal.dimmer('show');

																$.ajax({
																	method: 'post',
																	url: '/ventas/wsg/procesos-venta/registro-datos',
																	data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc_vendedor_ignore: e.target[0].checked })}
																}).done(function(jsn){

																	uiModal.dimmer('hide');

																	uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

																});

															}
														}
													}
												]
												
											}
										]
									},
									{
										type: 'segment', // Comprador
										class: 'raised blue ' + ((!id) ? 'disabled': ''),
										content: [
											{
												type: 'form',
												submit: false,
												fields: [
													{
														type: 'divider',
														class: 'horizontal tiny',
														title: 'Comprador',
														icon: 'user'
													},
													{
														type: 'fields',
														count: 'two',
														fields: [
															{
																type: 'select',
																id: 'selectComprador',
																name: 'ven_arc_comprador__ven_emp_id',
																field: {
																	wide: 'fourteen'
																},
																select: {
																	autoBind: false,
																	label:false,
																	dataTextField: 'ven_emp_nombre_c',
																	dataValueField: 'ven_emp_id_c',
																	dataSource: {
																		transport: {
																			read: {
																				url: '/ventas/wsg/procesos-venta/listado-datos'
																			},
																			parameterMap: function(options){
																				let params = JSON.stringify($.makeArray(options));
																				
																				options = {};
																				options.params = params;
																				options.table = 'Empresa';
																				
																				return options;
																			}
																		},
																		serverFiltering: true,
																		filter: { field: "ven_emp__edo_id_c", operator: "neq", value: 7},
																		pageSize: 20,
																		schema: {
																			model: {
																				id: 'ven_emp_id_c',
																				fields: {
																					ven_emp_nombre_c: { type: 'string' }
																				}
																			}
																		}
																	},
																	filter: 'contains',
																	fillMode: 'flat',
																	rounded: 'large',
																	change: function(e){

																		let uiModal = $("#ModalArchivo");

																		uiModal.dimmer('show');

																		let value = (this.value()) ? this.value() : null;

																		$.ajax({
																			method: 'post',
																			url: '/ventas/wsg/procesos-venta/registro-datos',
																			data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc_comprador__ven_emp_id: value })}
																		}).done(function(jsn){

																			uiModal.dimmer('hide');

																			uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

																		});
																		
																	}
																}
															},
															{
																type: 'button',
																id: 'btnEditarComprador',
																class: 'teal',
																icon: 'edit',
																field: {
																	wide: 'two'
																},
																button: {
																	onclick: function(e){

																		modalRegistroArchivoComprador(id);
																		console.log('editar Comprador');
																	}

																}

															}
															
														]
													},
													{
														type: 'divider'
													},
													{
														type: 'checkboxgroup',
														name: 'ven_arc_comprador_ignore',
														checkboxgroup: {
															inputName: 'ven_arc_comprador_ignore',
															enabled: false,
															items: [
																{ value: 1, label: 'Ocultar Comprador' }
															],
															change: function(e){

																let uiModal = $("#ModalArchivo");

																uiModal.dimmer('show');

																$.ajax({
																	method: 'post',
																	url: '/ventas/wsg/procesos-venta/registro-datos',
																	data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc_comprador_ignore: e.target[0].checked })}
																}).done(function(jsn){

																	uiModal.dimmer('hide');

																	uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

																});

															}
														}
													}
												]
											}
										]
									},
									{
										type: 'segment', // productos
										class: 'raised blue ' + ((!id) ? 'disabled': ''),
										content: [
											{
												type: 'divider',
												class: 'horizontal tiny',
												title: 'Productos',
												icon: 'dolly flatbed'
											},
											{
												type: 'form',
												submit: false,
												fields: [
													{
														type: 'select',
														id: 'selectProducto',
														name: 'ven_arc_prod__ven_prod_id',
														select: {
															autoBind: false,
															label:false,
															dataTextField: 'ven_prod_titulo',
															dataValueField: 'ven_prod_id',
															dataSource: {
																transport: {
																	read: {
																		url: '/ventas/wsg/procesos-venta/listado-datos'
																	},
																	parameterMap: function(options){
																		let params = JSON.stringify($.makeArray(options));
																		
																		options = {};
																		options.params = params;
																		options.table = 'Producto';
																		options.joins =  JSON.stringify({ articulo: true });
																		
																		return options;
																	}
																},
																serverFiltering: true,
																filter: { field: "ven_prod__edo_id", operator: "neq", value: 7},
																pageSize: 20,
																schema: {
																	model: {
																		id: 'ven_prod_id',
																		fields: {
																			ven_prod_titulo: { type: 'string' },
																			art_codigo: { type: 'string' },
																			ven_prod_talla: { type: 'string' }
																		}
																	}
																}
															},
															//template: "<b>#= art_codigo#</b> - #= ven_prod_titulo #",
															template: '<strong>#= art_codigo #</strong>: <span>#= ven_prod_titulo # # if(ven_prod_talla){ # - #= ven_prod_talla # # } #</span>',
															//valueTemplate: "<b>#= art_codigo#</b> - #= ven_prod_titulo #",
															valueTemplate: '<strong>#= art_codigo #</strong>: <span>#= ven_prod_titulo # # if(ven_prod_talla){ # - #= ven_prod_talla # # } #</span>',
															filter: 'contains',
															fillMode: 'flat',
															rounded: 'large',
															change: function(e){

																let uiModal = $("#ModalArchivo");
																let thisSelect = this;

																uiModal.dimmer('show');

																let value = (thisSelect.value()) ? thisSelect.value() : null;

																$.ajax({
																	method: 'post',
																	url: '/ventas/wsg/procesos-venta/registro-datos',
																	data: { table: 'ArchivoProducto', datos: JSON.stringify({ ven_arc_prod__ven_arc_id: id, ven_arc_prod__ven_prod_id: value })}
																}).done(function(jsn){

																	uiModal.dimmer('hide');

																	uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.archivo);
																	uiModal.find("#gridProductos").data("kendoGrid").dataSource.read();

																	thisSelect.value(-1);

																});
																
															}
														}
													},
													{
														type: 'divider'
													},
													{
														type: 'checkboxgroup',
														name: 'ven_arc_monto_aprox_ignore',
														checkboxgroup: {
															inputName: 'ven_arc_monto_aprox_ignore',
															items: [
																{ value: 1, label: 'Ocultar Monto Aprox.' }
															],
															change: function(e){

																let uiModal = $("#ModalArchivo");

																uiModal.dimmer('show');

																$.ajax({
																	method: 'post',
																	url: '/ventas/wsg/procesos-venta/registro-datos',
																	data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc_monto_aprox_ignore: e.target[0].checked })}
																}).done(function(jsn){

																	uiModal.dimmer('hide');

																	uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

																});

															}
														}
													}
												]
											},
											{
												type: 'divider'
											},
											{
												type: 'grid',
												id: 'gridProductos',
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
																options.table = 'ArchivoProducto';
																options.joins =  JSON.stringify({ producto: true});
																
																return options;
															}
														},
														serverFiltering: true,
														filter: [
															{ field: "ven_arc_prod__ven_arc_id", operator: "eq", value: id},
															{ field: "ven_arc_prod__edo_id", operator: "neq", value: 7},
														],
														schema: {
															model: {
																id: 'ven_arc_prod_id',
																fields: {
																	archivo: { type: 'number'}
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
																						
																						return options;
																					}
																				},
																				serverFiltering: true,
																				filter: [
																					{ field: "estado_actual", operator: "eq", value: dataItem.ven_arc_prod__edo_id},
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

																				let actions = [
																					{ template: '<span class="k-fab-item-text">Unir Arriba</span> <a class="ui '+ ( (dataItem.ven_arc_prod_unir == 1) ? 'purple' : 'grey') +' icon label"><i class="arrow up icon"></i></a>', click: function(){ UnirProductos(dataItem.ven_arc_prod_id, 1); } },
																					{ template: '<span class="k-fab-item-text">Sin Unir</span> <a class="ui '+ ( (dataItem.ven_arc_prod_unir == 0) ? 'purple' : 'grey') +' icon label"><i class="arrows alternate horizontal icon"></i></i></a>', click: function(){ UnirProductos(dataItem.ven_arc_prod_id, 0); } },
																					{ template: '<span class="k-fab-item-text">Unir Abajo</span> <a class="ui '+ ( (dataItem.ven_arc_prod_unir == 2) ? 'purple' : 'grey') +' icon label"><i class="arrow down icon"></i></i></a>', click: function(){ UnirProductos(dataItem.ven_arc_prod_id, 2); } }
																				];

																				await new Promise( resolve => {

																					if(items.length === 0){

																						resolve();

																					}

																					$.each(items, function(index, element){

																						switch(element.flu_acc__acc_id){
																							case '1':
																							case '2':
																								actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){ modalRegistroArchivoProducto(dataItem.ven_arc_prod_id) } });
																								break;
																							default:
																								actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																									
																									modalActualizarEstado({
																										data: { id: dataItem.ven_arc_prod_id, table: 'ArchivoProducto', estado: element.flu_acc_sig__edo_id},
																										kendogrid: $("#gridProductos").data('kendoGrid'),
																										success: function(response){

																											let uiModal = $("#ModalArchivo");

																											uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + id);
																										}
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

																			function UnirProductos(id, value){

																				let uiModal = $("#ModalArchivo");

																				uiModal.dimmer('show');

																				$.ajax({
																					method: 'post',
																					url: '/ventas/wsg/procesos-venta/registro-datos/',
																					data: { table: 'ArchivoProducto', datos: JSON.stringify({ ven_arc_prod_id: id, ven_arc_prod_unir: value })}
																				}).done(function(jsn){

																					uiModal.dimmer('hide');

																					uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.archivo);

																					uiModal.find("#gridProductos").data("kendoGrid").dataSource.read();

																				});
																			}

																		}
																	}]
																}
															]
														},
														{
															title: "",
															headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Productos Agregados</div>',
															headerAttributes: { style: "background: white; text-align: center; color: blue;"},
															columns: [
																{
																	field: "", title: 'Producto', width: 200, attributes:{ style: "text-align: center;" },
																	headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Producto</div>',
																	template: function(dataItem) {
																		
																		let titulo = dataItem.ven_arc_prod_titulo || dataItem.ven_prod_titulo || '';
																		let nombre = dataItem.ven_arc_prod_nombre || dataItem.ven_prod_nombre || '';
																		return titulo + '<br>' + nombre;
																	},
																	hidden: false, sortable: false, filterable: false, columnMenu: false
																},
																{
																	field: "", title: 'Precio', width: 100, attributes:{ style: "text-align: center;" },
																	headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Precio</div>',
																	template: function(dataItem) {
																		let unidad = dataItem.ven_arc_prod_unidad_precio || '';
																		let precio = dataItem.ven_arc_prod_precio || 0;

																		return unidad + '<br>' + precio;
																	},
																	hidden: false, sortable: false, filterable: false, columnMenu: false
																},
																{
																	field: "", title: 'Cantidad', width: 100, attributes:{ style: "text-align: center;" },
																	headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Cantidad</div>',
																	template: function(dataItem){
																		let unidad = dataItem.ven_arc_prod_unidad_cantidad || '';
																		let cantidad = dataItem.ven_arc_prod_cantidad || 0;
																		let detalle = dataItem.ven_arc_prod_detalle_cantidad || '';

																		return unidad + '<br>' + cantidad + '<br>' + detalle;
																	},
																	hidden: false, sortable: false, filterable: false, columnMenu: false
																},
																{
																	field: "ven_arc_prod_monto", title: 'Monto', width: 100, attributes:{ style: "text-align: center;" },
																	headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Monto</div>',
																	template: function(dataItem){
																		let unidad = dataItem.ven_arc_prod_unidad_monto || '';
																		let monto = dataItem.ven_arc_prod_monto || 0;

																		return unidad + '<br>' + monto;
																	},
																	hidden: false, sortable: false, filterable: false, columnMenu: false
																}
															]
															
														}
													],
													scrollable: {
														endless :true
													}
												}
											},
										]
									},
									{
										type: 'segment', // cuenta
										class: 'raised blue ' + ((!id) ? 'disabled': ''),
										content: [
											{
												type: 'divider',
												class: 'horizontal tiny',
												title: 'Condiciones de Pago',
												icon: 'money check'
											},
											{
												type: 'form',
												submit: false,
												fields: [
													{
														type: 'fields',
														count: 'two',
														fields: [
															{
																type: 'select',
																id: 'selectDetalle',
																name: 'ven_arc__ven_det_id',
																field: {
																	wide: 'fourteen'
																},
																select: {
																	autoBind: false,
																	label:{
																		content: 'Detalle'
																	},
																	dataTextField: 'ven_det_descripcion',
																	dataValueField: 'ven_det_id',
																	dataSource: {
																		transport: {
																			read: {
																				url: '/ventas/wsg/procesos-venta/listado-datos'
																			},
																			parameterMap: function(options){
																				let params = JSON.stringify($.makeArray(options));
																				
																				options = {};
																				options.params = params;
																				options.table = 'Detalle';
																				
																				return options;
																			}
																		},
																		serverFiltering: true,
																		filter: { field: "ven_det__edo_id", operator: "neq", value: 7},
																		pageSize: 20,
																		schema: {
																			model: {
																				id: 'ven_det_id',
																				fields: {
																					ven_det_descripcion: { type: 'string' }
																				}
																			}
																		}
																	},
																	filter: 'contains',
																	fillMode: 'flat',
																	rounded: 'large',
																	change: function(e){

																		let uiModal = $("#ModalArchivo");
																		let thisSelect = this;

																		uiModal.dimmer('show');

																		let value = (thisSelect.value()) ? thisSelect.value() : null;

																		$.ajax({
																			method: 'post',
																			url: '/ventas/wsg/procesos-venta/registro-datos',
																			data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc__ven_det_id: value })}
																		}).done(function(jsn){

																			uiModal.dimmer('hide');

																			uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

																		});
																		
																	}
																}
															},
															{
																type: 'button',
																id: 'btnEditarDetalle',
																class: 'teal',
																label: true,
																icon: 'edit',
																field: {
																	wide: 'two'
																},
																button: {
																	onclick: function(e){

																		modalRegistroArchivoDetalle(id);

																	}

																}
																
															}

														]
													},
													{
														type: 'divider'
													},
													{
														type: 'fields',
														count: 'two',
														fields: [
															{
																type: 'select',
																id: 'selectCuenta',
																name: 'ven_arc__ven_cuent_id',
																field: {
																	wide: 'fourteen'
																},
																select: {
																	autoBind: false,
																	label:{
																		content: 'Cuenta'
																	},
																	//enable: (id) ? true : false,
																	dataTextField: 'ven_cuent_banco_nombre',
																	dataValueField: 'ven_cuent_id',
																	dataSource: {
																		transport: {
																			read: {
																				url: '/ventas/wsg/procesos-venta/listado-datos'
																			},
																			parameterMap: function(options){
																				let params = JSON.stringify($.makeArray(options));
																				
																				options = {};
																				options.params = params;
																				options.table = 'Cuenta';
																				
																				return options;
																			}
																		},
																		serverFiltering: true,
																		filter: { field: "ven_cuent__edo_id", operator: "neq", value: 7},
																		pageSize: 20,
																		schema: {
																			model: {
																				id: 'ven_cuent_id',
																				fields: {
																					ven_cuent_banco_nombre: { type: 'string' }
																				}
																			}
																		}
																	},
																	filter: 'contains',
																	fillMode: 'flat',
																	rounded: 'large',
																	change: function(e){

																		let uiModal = $("#ModalArchivo");
																		let thisSelect = this;

																		uiModal.dimmer('show');

																		let value = (thisSelect.value()) ? thisSelect.value() : null;

																		$.ajax({
																			method: 'post',
																			url: '/ventas/wsg/procesos-venta/registro-datos',
																			data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc__ven_cuent_id: value })}
																		}).done(function(jsn){

																			uiModal.dimmer('hide');

																			uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

																		});
																		
																	}
																}
															},
															{
																type: 'button',
																id: 'btnEditarCuenta',
																class: 'teal',
																icon: 'edit',
																label: true,
																field: {
																	wide: 'two'
																},
																button: {
																	onclick: function(e){

																		modalRegistroArchivoCuenta(id);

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
										type: 'segment', // documentos
										class: 'raised blue ' + ((!id) ? 'disabled': ''),
										content: [
											{
												type: 'divider',
												class: 'horizontal tiny',
												title: 'Documentos',
												icon: 'file alternate outline'
											},
											{
												type: 'form',
												submit: false,
												fields: [
													{
														type: 'select',
														id: 'selectDocumentos',
														name: 'ven_arc_doc_id',
														select: {
															autoBind: false,
															label: false,
															dataTextField: 'ven_doc_descripcion',
															dataValueField: 'ven_doc_id',
															dataSource: {
																transport: {
																	read: {
																		url: '/ventas/wsg/procesos-venta/listado-datos'
																	},
																	parameterMap: function(options){
																		let params = JSON.stringify($.makeArray(options));
																		
																		options = {};
																		options.params = params;
																		options.table = 'Documento';
																		
																		return options;
																	}
																},
																serverFiltering: true,
																filter: { field: "ven_doc__edo_id", operator: "neq", value: 7},
																pageSize: 20,
																schema: {
																	model: {
																		id: 'ven_doc_id',
																		fields: {
																			ven_doc_descripcion: { type: 'string' }
																		}
																	}
																}
															},
															filter: 'contains',
															fillMode: 'flat',
															rounded: 'large',
															change: function(e){

																let uiModal = $("#ModalArchivo");
																let thisSelect = this;

																uiModal.dimmer('show');

																let value = (thisSelect.value()) ? thisSelect.value() : null;

																$.ajax({
																	method: 'post',
																	url: '/ventas/wsg/procesos-venta/registro-datos',
																	data: { table: 'ArchivoDocumento', datos: JSON.stringify({ ven_arc_doc__ven_arc_id: id, ven_arc_doc__ven_doc_id: value })}
																}).done(function(jsn){

																	uiModal.dimmer('hide');

																	uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.archivo);
																	uiModal.find("#gridDocumentos").data("kendoGrid").dataSource.read();

																	thisSelect.value(-1);

																});
																
															}
														}
													}
												]
											},
											{
												type: 'divider'
											},
											{
												type: 'grid',
												id: 'gridDocumentos',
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
																options.table = 'ArchivoDocumento';
																options.joins = JSON.stringify({ documento: true });
																
																return options;
															}
														},
														serverFiltering: true,
														filter: [
															{ field: "ven_arc_doc__ven_arc_id", operator: "eq", value: id},
															{ field: "ven_arc_doc__edo_id", operator: "neq", value: 7}
														],
														pageSize: 50,
														schema: {
															model: {
																id: 'ven_arc_doc_id',
																fields: {}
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
																						
																						return options;
																					}
																				},
																				serverFiltering: true,
																				filter: [
																					{ field: "estado_actual", operator: "eq", value: dataItem.ven_arc_doc__edo_id},
																					{ field: "accion", operator: "contains", value: 3}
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
																							default:
																								actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																									
																									modalActualizarEstado({
																										data: { id: dataItem.ven_arc_doc_id, table: 'ArchivoDocumento', estado: element.flu_acc_sig__edo_id},
																										kendogrid: $("#gridDocumentos").data('kendoGrid'),
																										success: function(response){

																											let uiModal = $("#ModalArchivo");

																											uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + id);
																										}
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
															headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Documentos Agregados</div>',
															headerAttributes: { style: "background: white; text-align: center; color: blue;"},
															columns: [
																{
																	field: "ven_arc_doc_descripcion", title: 'Documento', width: 300, attributes:{ style: "white-space:nowrap; overflow: hidden; text-overflow: ellipsis;"},
																	headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Documento</div>',
																	template: function(dataItem){
																		let documento = dataItem.ven_arc_doc_descripcion || dataItem.ven_doc_descripcion || '------------';

																		return documento;

																	},
																	hidden: false, sortable: false, filterable: false, columnMenu: false
																}
															]
															
														}
													],
													scrollable: {
														endless: true
													}
													
												}
											},
										]
									},
									{
										type: 'segment', // condicion adicional
										class: 'raised blue ' + ((!id) ? 'disabled': ''),
										content: [
											{
												type: 'divider',
												class: 'horizontal tiny',
												title: 'Condición Adicional',
												icon: 'tasks	'
											},
											{
												type: 'form',
												submit: false,
												fields: [
													{
														type: 'select',
														id: 'selectCondicionAdicional',
														name: 'ven_arc_cond_adc_id',
														select: {
															autoBind: false,
															label: false,
															dataTextField: 'ven_cond_adc_descripcion_truncado',
															dataValueField: 'ven_cond_adc_id',
															dataSource: {
																transport: {
																	read: {
																		url: '/ventas/wsg/procesos-venta/listado-datos'
																	},
																	parameterMap: function(options){
																		let params = JSON.stringify($.makeArray(options));
																		
																		options = {};
																		options.params = params;
																		options.table = 'CondicionAdicional';
																		
																		return options;
																	}
																},
																serverFiltering: true,
																filter: { field: "ven_cond_adc__edo_id", operator: "neq", value: 7},
																pageSize: 20,
																schema: {
																	model: {
																		id: 'ven_cond_adc_id',
																		fields: {
																			ven_cond_adc_descripcion_truncado: { type: 'string' }
																		}
																	}
																}
															},
															filter: 'contains',
															fillMode: 'flat',
															rounded: 'large',
															change: function(e){

																let uiModal = $("#ModalArchivo");
																let thisSelect = this;

																uiModal.dimmer('show');

																let value = (thisSelect.value()) ? thisSelect.value() : null;

																$.ajax({
																	method: 'post',
																	url: '/ventas/wsg/procesos-venta/registro-datos',
																	data: { table: 'ArchivoCondicionAdicional', datos: JSON.stringify({ ven_arc_cond_adc__ven_arc_id: id, ven_arc_cond_adc__ven_cond_adc_id: value })}
																}).done(function(jsn){

																	uiModal.dimmer('hide');

																	uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.archivo);
																	uiModal.find("#gridCondicionAdicional").data("kendoGrid").dataSource.read();

																	thisSelect.value(-1);

																});
															}
														}
													}
												]
											},
											{
												type: 'divider'
											},
											{
												type: 'grid',
												id: 'gridCondicionAdicional',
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
																options.table = 'ArchivoCondicionAdicional';
																options.joins = JSON.stringify({ condicion_adicional : true });
																
																return options;
															}
														},
														serverFiltering: true,
														filter: [
															{ field: "ven_arc_cond_adc__ven_arc_id", operator: "eq", value: id},
															{ field: "ven_arc_cond_adc__edo_id", operator: "neq", value: 7}
														],
														pageSize: 50,
														schema: {
															model: {
																id: 'ven_arc_cond_adc_id',
																fields: {}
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
																						
																						return options;
																					}
																				},
																				serverFiltering: true,
																				filter: [
																					{ field: "estado_actual", operator: "eq", value: dataItem.ven_arc_cond_adc__edo_id},
																					{ field: "accion", operator: "contains", value: 3}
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
																							default:
																								actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																									
																									modalActualizarEstado({
																										data: { id: dataItem.ven_arc_cond_adc_id, table: 'ArchivoCondicionAdicional', estado: element.flu_acc_sig__edo_id},
																										kendogrid: $("#gridCondicionAdicional").data('kendoGrid'),
																										success: function(response){

																											let uiModal = $("#ModalArchivo");

																											uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + id);
																										}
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
															headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Condiciones Adicionales Agregados</div>',
															headerAttributes: { style: "background: white; text-align: center; color: blue;"},
															columns: [
																{
																	field: "ven_arc_cond_adc_descripcion", title: 'Condición Adicional', width: 300, attributes:{ style: "white-space:nowrap; overflow: hidden; text-overflow: ellipsis;"},
																	headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Condición Adicional</div>',
																	template: function(dataItem){
																		let condicionAdicional = dataItem.ven_arc_cond_adc_descripcion || dataItem.ven_cond_adc_descripcion || '------------';

																		return condicionAdicional;

																	},
																	hidden: false, sortable: false, filterable: false, columnMenu: false
																}
															]
															
														}
													],
													scrollable: {
														endless: true
													}
													
												}
											},
										]
									}

								]
							},
							{
								type: 'segment',
								class: 'vertically fitted ' + ((!id) ? 'disabled': ''),
								content: [
									{
										type: 'pdfviewer',
										id: 'viewerPdfView',
										pdfviewer: {
											toolbar: {
												items: [
													{
														type: "button",
														icon: "arrow-rotate-cw",
														click: function(){

															let uiModal = $("#ModalArchivo");

															uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + id);

														}
													},
													"spacer",
													{
														type: "button", 
														icon: 'download', 
														click: function () {
													
															let uiModal = $("#ModalArchivo");

															toastDescarga(id, 'Archivo', uiModal); 

														}
													}
												]
											},
											width: '100%',
											height: '100%'
										}
									}

								]
							}

						]
					}

                ],
				onShow: function(){

					let dimmerArchivo = $(this).dimmer({
						dimmerName: 'dimmerArchivo',
						variation: 'inverted',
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

					$(this).find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + id);

				},
				onHide: function(){

					$(this).find("#dateFechaArchivo").data('kendoDatePicker').destroy();
					$(this).find("#radioGroupIdioma").data('kendoRadioGroup').destroy();
					$(this).find("#selectPuertoOrigen").data('kendoDropDownList').destroy();
					$(this).find("#selectPuertoDescarga").data('kendoDropDownList').destroy();
					$(this).find("#dateFechaEnvio").data('kendoDatePicker').destroy();
					$(this).find("#selectCondicionEmbarque").data('kendoDropDownList').destroy();

					$(this).find("#selectVendedor").data('kendoDropDownList').destroy();

					$(this).find("#selectComprador").data('kendoDropDownList').destroy();

					$(this).find("#selectProducto").data('kendoDropDownList').destroy();
					$(this).find("#gridProductos").data('kendoGrid').destroy();

					$(this).find("#selectDetalle").data('kendoDropDownList').destroy();
					$(this).find("#selectCuenta").data('kendoDropDownList').destroy();

					$(this).find("#selectDocumentos").data('kendoDropDownList').destroy();
					$(this).find("#gridDocumentos").data('kendoGrid').destroy();

					$(this).find("#selectCondicionAdicional").data('kendoDropDownList').destroy();
					$(this).find("#gridCondicionAdicional").data('kendoGrid').destroy();

					$(this).find("#viewerPdfView").data("kendoPDFViewer").destroy();

				},
				onHidden: function(){

					$(this).remove();

				}
            },
			data:{
				identificador: id,
				ajax: {
					url: '/ventas/wsg/procesos-venta/seleccionar-datos',
					data: { 
						table: 'Archivo', 
						id : id, 
						joins: JSON.stringify({
							cuenta: true, 
							detalle: true, 
							puerto_origen: true, 
							puerto_destino: true, 
							incotermino: true, 
							empresa_vendedor: true, 
							empresa_comprador: true,
							direccion: true,
							empaque: true
						})
					}
				}
			}
        });


	}

	function modalRegistroHarinaNuevo(tipo, id){

		let modalArchivo = modalRegistro({
            modal: {
				id: 'ModalArchivo',
                title: {
                    icon: 'file pdf',
                    content: 'Registro Contrato de Harina'
                },
				blurring: true,
				closable: true,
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
						type: 'segments',
						class: 'horizontal equal width fitted basic',
						id: 'segmentContentModal',
						style: 'height: 100%; margin: unset;',
						content: [
							{
								type: 'segment',
								class: 'vertically fitted basic scrolling',
								style: 'height: 100%; min-height: 100%;',
								content: [
									{
										type: 'form',
										id: 'formRegistroPrincipal',
										class: 'ui segment',
										fields: [
											{
												type: 'hidden',
												name: 'ven_arc_id',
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
														type: 'date',
														name: 'ven_arc_fecha_archivo',
														id: 'dateFechaArchivo',
														label: 'Fecha Archivo',
														date: {
															label: {
																content: 'Fecha Archivo'
															},
															componentType: 'modern',
															fillMode: 'outline',
															format: 'dd/MM/yyyy',
															dateInput: true,
															autoFill: true,
															value: new Date()
														},
														validation: {
															rules: [
																{ type: 'empty' },
																{
																	type: 'regExp',
																	value: /^(0?[1-9]|[12][0-9]|3[01])\/(0?[1-9]|1[0-2])\/\d{4}$/,
																	prompt: 'Formato inválido (DD/MM/YYYY)'
																}
															]
														}
													},
													{
														type: 'radiogroup',
														id: 'radioGroupIdioma',
														name: 'ven_arc_idioma',
														label: 'Idioma Archivo',
														radiogroup: {
															items: [{ label: "Español (ES)", value: 'Español' }, { label: "Ingles (EN)", value: 'Ingles'}],
															inputName: 'ven_arc_idioma',
															layout: 'horizontal',
															change: function(e){

																let uiModal = $("#ModalArchivo");

																if(id){

																	uiModal.find('#formRegistroPrincipal').submit();

																	return;

																}
																
																uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?tipo=Harina&idioma=" + e.newValue);
																
															}
														},
														validation: {
															rules: [
																{ type: 'empty' }
															]
														}
													}
												]
											},
											{
												type: 'divider',
												class: 'horizontal mini',
												title: 'Detalles'
											},
											{
												type: 'fields',
												count: 'two',
												fields: [
													{
														type: 'textbox',
														name: 'ven_arc_numero',
														textbox: {
															fillMode: 'outline',
															label: {
																content: 'Número de Archivo'
															},
															placeholder: 'Autogenerado',
															readonly: true
														},
														validation: {
															optional: true,
															rules: [
																{ type: 'empty' }
															]
														}

													},
													{
														type: 'textbox',
														name: 'ven_arc_contenedor',
														textbox: {
															fillMode: 'outline',
															label: {
																content: 'Número de Contenedor'
															},
															placeholder: 'Número de Contenedor',
														},
														validation: {
															rules: [
																{ type: 'empty' },
																{ type: 'integer' }
															]
														}

													}
												]
											},
											{
												type: 'fields',
												count: 'two',
												fields: [
													{
														type: 'select',
														id: 'selectPuertoOrigen',
														name: 'ven_arc_origen__ven_prt_id',
														select: {
															label: {
																content : 'Puerto de Origen'
															},
															autoBind: false,
															dataTextField: 'ven_prt_nombre_o',
															dataValueField: 'ven_prt_id_o',
															template: '#=  ven_prt_nombre_o #, #= ven_prt_pais_o #',
															valueTemplate: '#=  ven_prt_nombre_o #, #= ven_prt_pais_o #',
															dataSource: {
																transport: {
																	read: {
																		url: '/ventas/wsg/procesos-venta/listado-datos'
																	},
																	parameterMap: function(options){
																		let params = JSON.stringify($.makeArray(options));
																		
																		options = {};
																		options.params = params;
																		options.table = 'Puerto';
																		
																		return options;
																	}
																},
																serverFiltering: true,
																filter: { field: "ven_prt__edo_id_o", operator: "neq", value: 7},
																pageSize: 20,
																schema: {
																	model: {
																		id: 'ven_prt_id_o',
																		fields: {
																			ven_prt_nombre_o: { type: 'string' },
																			ven_prt_pais_o : { type: 'string' }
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
																{ type: 'empty' }
															]
														}
													},
													{
														type: 'select',
														id: 'selectPuertoDescarga',
														name: 'ven_arc_descarga__ven_prt_id',
														select: {
															label: {
																content : 'Puerto de Descarga'
															},
															autoBind: false,
															dataTextField: 'ven_prt_nombre_d',
															dataValueField: 'ven_prt_id_d',
															template: '#=  ven_prt_nombre_d #, #= ven_prt_pais_d #',
															valueTemplate: '#=  ven_prt_nombre_d #, #= ven_prt_pais_d #',
															dataSource: {
																transport: {
																	read: {
																		url: '/ventas/wsg/procesos-venta/listado-datos'
																	},
																	parameterMap: function(options){
																		let params = JSON.stringify($.makeArray(options));
																		
																		options = {};
																		options.params = params;
																		options.table = 'Puerto';
																		
																		return options;
																	}
																},
																serverFiltering: true,
																filter: { field: "ven_prt__edo_id_d", operator: "neq", value: 7},
																pageSize: 20,
																schema: {
																	model: {
																		id: 'ven_prt_id_d',
																		fields: {
																			ven_prt_nombre_d: { type: 'string' },
																			ven_prt_pais_d: { type: 'string' }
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
																{ type: 'empty' }
															]
														}
													}

												]
											},
											{
												type: 'fields',
												count: 'two',
												fields: [
													{
														type: 'date',
														name: 'ven_arc_fecha_envio',
														id: 'dateFechaEnvio',
														placeholder: 'Fecha Envío',
														date: {
															label: {
																content: 'Última fecha de envío'
															},
															componentType: 'modern',
															fillMode: 'outline',
															format: 'dd/MM/yyyy',
															dateInput: true,
															autoFill: true
														},
														validation: {
															rules: [
																{ type: 'empty' },
																{
																	type: 'regExp',
																	value: /^(0?[1-9]|[12][0-9]|3[01])\/(0?[1-9]|1[0-2])\/\d{4}$/,
																	prompt: 'Formato inválido (DD/MM/YYYY)'
																}
															]
														}
													},
													{
														type: 'select',
														id: 'selectCondicionEmbarque',
														name: 'ven_arc__ven_inc_id',
														select: {
															label: {
																content : 'Condición de Embarque (INCOTERM)'
															},
															autoBind: false,
															dataTextField: 'ven_inc_descripcion',
															dataValueField: 'ven_inc_id',
															dataSource: {
																transport: {
																	read: {
																		url: '/ventas/wsg/procesos-venta/listado-datos'
																	},
																	parameterMap: function(options){
																		let params = JSON.stringify($.makeArray(options));
																		
																		options = {};
																		options.params = params;
																		options.table = 'Incotermino';
																		
																		return options;
																	}
																},
																serverFiltering: true,
																filter: { field: "ven_inc__edo_id", operator: "neq", value: 7},
																pageSize: 20,
																schema: {
																	model: {
																		id: 'ven_inc_id',
																		fields: {
																			ven_inc_descripcion: { type: 'string' }
																		}
																	}
																}
															},
															filter: 'contains',
															fillMode: 'flat',
															rounded: 'large',
															dataBound: function(e) {
																console.log('dataBound');
															}
														},
														validation: {
															optional: true,
															rules: [
																{ type: 'empty' }
															]
														}
													}

												]
											}
											
										],
										formValidation:{
											closeModal: false,
											clearFields: false,
											ajax:{
												url:'/ventas/wsg/procesos-venta/registro-datos',
												data: { table: 'Archivo', datos: { ven_arc_tipo: 'Harina' }},
												success: function(jsn){

													id = jsn.id;

													let uiModal = $("#ModalArchivo");

													uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

													uiModal.find('#formRegistroPrincipal').form('set values', {
														ven_arc_id: jsn.id,
														ven_arc_numero: jsn.numero
													});

													uiModal.find("#formCalidadPeso").form('set values', {
														ven_arc_id: jsn.id
													});

													uiModal.find("#formDocumentoObservacion").form('set values', {
														ven_arc_id: jsn.id
													});

													uiModal.find("#formPagoObservacion").form('set values', {
														ven_arc_id: jsn.id
													});

													uiModal.find("#gridProductos").data('kendoGrid').dataSource._filter.filters = [
														{ field: "ven_arc_prod__ven_arc_id", operator: "eq", value: jsn.id},
														{ field: "ven_arc_prod__edo_id", operator: "neq", value: 7},
													];

													uiModal.find("#gridDocumentos").data('kendoGrid').dataSource._filter.filters = [
														{ field: "ven_arc_doc__ven_arc_id", operator: "eq", value: jsn.id},
														{ field: "ven_arc_doc__edo_id", operator: "neq", value: 7}
													];

													uiModal.find("#gridCondicionAdicional").data('kendoGrid').dataSource._filter.filters = [
														{ field: "ven_arc_cond_adc__ven_arc_id", operator: "eq", value: jsn.id},
														{ field: "ven_arc_cond_adc__edo_id", operator: "neq", value: 7}
													];

													uiModal.find('.segment').removeClass('disabled');

													$("#ListadoHarina").data("kendoGrid").dataSource.read();

												}
											}
										}
									},
									{
										type: 'segment', //Titulo
										class: 'raised blue ' + ((!id) ? 'disabled': ''),
										content: [
											{
												type: 'form',
												submit: false,
												fields: [
													{
														type: 'divider',
														class: 'horizontal mini',
														title: 'Titulo (Contrato de Harina)',
														icon: 'indent'
													},
													{
														type: 'radiogroup',
														id: 'radioGroupTitulo',
														name: 'ven_arc_titulo',
														label: 'Titulo Archivo (Contrato Harina)',
														radiogroup: {
															items: [{ label: "Fish Meal", value: 'Fish' }, { label: "Squid Meal", value: 'Squid'}],
															inputName: 'ven_arc_titulo',
															layout: 'horizontal',
															change: function(e){

																let uiModal = $("#ModalArchivo");

																uiModal.dimmer('show');

																$.ajax({
																	method: 'post',
																	url: '/ventas/wsg/procesos-venta/registro-datos',
																	data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc_titulo: e.newValue })}
																}).done(function(jsn){

																	uiModal.dimmer('hide');

																	uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

																});

															}
														}
													},
													{
														type: 'divider'
													},
													{
														type: 'checkboxgroup',
														name: 'ven_arc_titulo_ignore',
														checkboxgroup: {
															inputName: 'ven_arc_titulo_ignore',
															items: [
																{ value: 1, label: 'Ocultar Titulo (Contrato de Harina)' }
															],
															change: function(e){

																let uiModal = $("#ModalArchivo");

																uiModal.dimmer('show');

																let datos = { ven_arc_id: id,  ven_arc_titulo_ignore: e.target[0].checked };

																if(e.target[0].checked == true){

																	datos.ven_arc_titulo = 'Error';

																}

																$.ajax({
																	method: 'post',
																	url: '/ventas/wsg/procesos-venta/registro-datos',
																	data: { table: 'Archivo', datos: JSON.stringify(datos)}
																}).done(function(jsn){

																	uiModal.dimmer('hide');

																	if(e.target[0].checked == true){

																		uiModal.find("#radioGroupTitulo").getKendoRadioGroup().value(null);

																	}

																	uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

																});

															}
														}
													}
												]
												
											}
										]
									},
									{
										type: 'segment', //Vendedor
										class: 'raised blue ' + ((!id) ? 'disabled': ''),
										content: [
											{
												type: 'form',
												submit: false,
												fields: [
													{
														type: 'divider',
														class: 'horizontal mini',
														title: 'Vendedor',
														icon: 'user'
													},
													{
														type: 'fields',
														count: 'two',
														fields: [
															{
																type: 'select',
																id: 'selectVendedor',
																name: 'ven_arc_vendedor__ven_emp_id',
																field: {
																	wide: 'fourteen'
																},
																select: {
																	autoBind: false,
																	label: false,
																	dataTextField: 'ven_emp_nombre_v',
																	dataValueField: 'ven_emp_id_v',
																	dataSource: {
																		transport: {
																			read: {
																				url: '/ventas/wsg/procesos-venta/listado-datos'
																			},
																			parameterMap: function(options){
																				let params = JSON.stringify($.makeArray(options));
																				
																				options = {};
																				options.params = params;
																				options.table = 'Empresa';
																				
																				return options;
																			}
																		},
																		serverFiltering: true,
																		filter: { field: "ven_emp__edo_id_v", operator: "neq", value: 7},
																		pageSize: 20,
																		schema: {
																			model: {
																				id: 'ven_emp_id_v',
																				fields: {
																					ven_emp_nombre_v: { type: 'string' }
																				}
																			}
																		}
																	},
																	filter: 'contains',
																	fillMode: 'flat',
																	rounded: 'large',
																	change: function(e){

																		let uiModal = $("#ModalArchivo")

																		uiModal.dimmer('show');

																		let value = (this.value()) ? this.value() : null;

																		$.ajax({
																			method: 'post',
																			url: '/ventas/wsg/procesos-venta/registro-datos',
																			data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc_vendedor__ven_emp_id: value })}
																		}).done(function(jsn){

																			uiModal.dimmer('hide');

																			uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

																		});
																		
																	}
																}
															},
															{
																type: 'button',
																icon: 'edit',
																class: 'teal',
																id: 'btnEditarVendedor',
																field: {
																	wide: 'two'
																},
																button: {
																	onclick: function(e){

																		modalRegistroArchivoVendedor(id);
																		console.log('edit Vendedor');
																	}
																}
															}

														]
													},
													{
														type: 'divider'
													},
													{
														type: 'checkboxgroup',
														name: 'ven_arc_vendedor_ignore',
														checkboxgroup: {
															inputName: 'ven_arc_vendedor_ignore',
															items: [
																{ value: 1, label: 'Ocultar Vendedor' }
															],
															change: function(e){

																let uiModal = $("#ModalArchivo");

																uiModal.dimmer('show');

																$.ajax({
																	method: 'post',
																	url: '/ventas/wsg/procesos-venta/registro-datos',
																	data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc_vendedor_ignore: e.target[0].checked })}
																}).done(function(jsn){

																	uiModal.dimmer('hide');

																	uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

																});

															}
														}
													}
												]
												
											}
										]
									},
									{
										type: 'segment', // Comprador
										class: 'raised blue ' + ((!id) ? 'disabled': ''),
										content: [
											{
												type: 'form',
												submit: false,
												fields: [
													{
														type: 'divider',
														class: 'horizontal tiny',
														title: 'Comprador',
														icon: 'user'
													},
													{
														type: 'fields',
														count: 'two',
														fields: [
															{
																type: 'select',
																id: 'selectComprador',
																name: 'ven_arc_comprador__ven_emp_id',
																field: {
																	wide: 'fourteen'
																},
																select: {
																	autoBind: false,
																	label:false,
																	dataTextField: 'ven_emp_nombre_c',
																	dataValueField: 'ven_emp_id_c',
																	dataSource: {
																		transport: {
																			read: {
																				url: '/ventas/wsg/procesos-venta/listado-datos'
																			},
																			parameterMap: function(options){
																				let params = JSON.stringify($.makeArray(options));
																				
																				options = {};
																				options.params = params;
																				options.table = 'Empresa';
																				
																				return options;
																			}
																		},
																		serverFiltering: true,
																		filter: { field: "ven_emp__edo_id_c", operator: "neq", value: 7},
																		pageSize: 20,
																		schema: {
																			model: {
																				id: 'ven_emp_id_c',
																				fields: {
																					ven_emp_nombre_c: { type: 'string' }
																				}
																			}
																		}
																	},
																	filter: 'contains',
																	fillMode: 'flat',
																	rounded: 'large',
																	change: function(e){

																		let uiModal = $("#ModalArchivo");

																		uiModal.dimmer('show');

																		let value = (this.value()) ? this.value() : null;

																		$.ajax({
																			method: 'post',
																			url: '/ventas/wsg/procesos-venta/registro-datos',
																			data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc_comprador__ven_emp_id: value })}
																		}).done(function(jsn){

																			uiModal.dimmer('hide');

																			uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

																		});
																		
																	}
																}
															},
															{
																type: 'button',
																id: 'btnEditarComprador',
																class: 'teal',
																icon: 'edit',
																field: {
																	wide: 'two'
																},
																button: {
																	onclick: function(e){

																		modalRegistroArchivoComprador(id);
																		console.log('editar Comprador');
																	}

																}

															}
															
														]
													},
													{
														type: 'divider'
													},
													{
														type: 'checkboxgroup',
														name: 'ven_arc_comprador_ignore',
														checkboxgroup: {
															inputName: 'ven_arc_comprador_ignore',
															enabled: false,
															items: [
																{ value: 1, label: 'Ocultar Comprador' }
															],
															change: function(e){

																let uiModal = $("#ModalArchivo");

																uiModal.dimmer('show');

																$.ajax({
																	method: 'post',
																	url: '/ventas/wsg/procesos-venta/registro-datos',
																	data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc_comprador_ignore: e.target[0].checked })}
																}).done(function(jsn){

																	uiModal.dimmer('hide');

																	uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

																});

															}
														}
													}
												]
											}
										]
									},
									{
										type: 'segment', // productos
										class: 'raised blue ' + ((!id) ? 'disabled': ''),
										content: [
											{
												type: 'divider',
												class: 'horizontal tiny',
												title: 'Productos',
												icon: 'dolly flatbed'
											},
											{
												type: 'form',
												submit: false,
												fields: [
													{
														type: 'select',
														id: 'selectProducto',
														name: 'ven_arc_prod__ven_prod_id',
														select: {
															autoBind: false,
															label:false,
															dataTextField: 'ven_prod_titulo',
															dataValueField: 'ven_prod_id',
															dataSource: {
																transport: {
																	read: {
																		url: '/ventas/wsg/procesos-venta/listado-datos'
																	},
																	parameterMap: function(options){
																		let params = JSON.stringify($.makeArray(options));
																		
																		options = {};
																		options.params = params;
																		options.table = 'Producto';
																		options.joins =  JSON.stringify({ articulo: true });
																		
																		return options;
																	}
																},
																serverFiltering: true,
																filter: { field: "ven_prod__edo_id", operator: "neq", value: 7},
																pageSize: 20,
																schema: {
																	model: {
																		id: 'ven_prod_id',
																		fields: {
																			ven_prod_titulo: { type: 'string' },
																			art_codigo: { type: 'string' },
																			ven_prod_talla: { type: 'string' }
																		}
																	}
																}
															},
															//template: "<b>#= art_codigo#</b> - #= ven_prod_titulo #",
															template: '<strong>#= art_codigo #</strong>: <span>#= ven_prod_titulo # # if(ven_prod_talla){ # - #= ven_prod_talla # # } #</span>',
															//valueTemplate: "<b>#= art_codigo#</b> - #= ven_prod_titulo #",
															valueTemplate: '<strong>#= art_codigo #</strong>: <span>#= ven_prod_titulo # # if(ven_prod_talla){ # - #= ven_prod_talla # # } #</span>',
															filter: 'contains',
															fillMode: 'flat',
															rounded: 'large',
															change: function(e){

																let uiModal = $("#ModalArchivo");
																let thisSelect = this;

																uiModal.dimmer('show');

																let value = (thisSelect.value()) ? thisSelect.value() : null;

																$.ajax({
																	method: 'post',
																	url: '/ventas/wsg/procesos-venta/registro-datos',
																	data: { table: 'ArchivoProducto', datos: JSON.stringify({ ven_arc_prod__ven_arc_id: id, ven_arc_prod__ven_prod_id: value })}
																}).done(function(jsn){

																	uiModal.dimmer('hide');

																	uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.archivo);
																	uiModal.find("#gridProductos").data("kendoGrid").dataSource.read();

																	thisSelect.value(-1);

																});
																
															}
														}
													},
													{
														type: 'divider'
													},
													{
														type: 'checkboxgroup',
														name: 'ven_arc_monto_aprox_ignore',
														checkboxgroup: {
															inputName: 'ven_arc_monto_aprox_ignore',
															items: [
																{ value: 1, label: 'Ocultar Monto Aprox.' }
															],
															change: function(e){

																let uiModal = $("#ModalArchivo");

																uiModal.dimmer('show');

																$.ajax({
																	method: 'post',
																	url: '/ventas/wsg/procesos-venta/registro-datos',
																	data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc_monto_aprox_ignore: e.target[0].checked })}
																}).done(function(jsn){

																	uiModal.dimmer('hide');

																	uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

																});

															}
														}
													}
												]
											},
											{
												type: 'divider'
											},
											{
												type: 'grid',
												id: 'gridProductos',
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
																options.table = 'ArchivoProducto';
																options.joins =  JSON.stringify({ producto: true});
																
																return options;
															}
														},
														serverFiltering: true,
														filter: [
															{ field: "ven_arc_prod__ven_arc_id", operator: "eq", value: id},
															{ field: "ven_arc_prod__edo_id", operator: "neq", value: 7},
														],
														schema: {
															model: {
																id: 'ven_arc_prod_id',
																fields: {
																	archivo: { type: 'number'}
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
																						
																						return options;
																					}
																				},
																				serverFiltering: true,
																				filter: [
																					{ field: "estado_actual", operator: "eq", value: dataItem.ven_arc_prod__edo_id},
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

																				let actions = [
																					{ template: '<span class="k-fab-item-text">Unir Arriba</span> <a class="ui '+ ( (dataItem.ven_arc_prod_unir == 1) ? 'purple' : 'grey') +' icon label"><i class="arrow up icon"></i></a>', click: function(){ UnirProductos(dataItem.ven_arc_prod_id, 1); } },
																					{ template: '<span class="k-fab-item-text">Sin Unir</span> <a class="ui '+ ( (dataItem.ven_arc_prod_unir == 0) ? 'purple' : 'grey') +' icon label"><i class="arrows alternate horizontal icon"></i></i></a>', click: function(){ UnirProductos(dataItem.ven_arc_prod_id, 0); } },
																					{ template: '<span class="k-fab-item-text">Unir Abajo</span> <a class="ui '+ ( (dataItem.ven_arc_prod_unir == 2) ? 'purple' : 'grey') +' icon label"><i class="arrow down icon"></i></i></a>', click: function(){ UnirProductos(dataItem.ven_arc_prod_id, 2); } }
																				];

																				await new Promise( resolve => {

																					if(items.length === 0){

																						resolve();

																					}

																					$.each(items, function(index, element){

																						switch(element.flu_acc__acc_id){
																							case '1':
																							case '2':
																								actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){ modalRegistroArchivoProducto(dataItem.ven_arc_prod_id) } });
																								break;
																							default:
																								actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																									
																									modalActualizarEstado({
																										data: { id: dataItem.ven_arc_prod_id, table: 'ArchivoProducto', estado: element.flu_acc_sig__edo_id},
																										kendogrid: $("#gridProductos").data('kendoGrid'),
																										success: function(response){

																											let uiModal = $("#ModalArchivo");

																											uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + id);
																										}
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

																			function UnirProductos(id, value){

																				let uiModal = $("#ModalArchivo");

																				uiModal.dimmer('show');

																				$.ajax({
																					method: 'post',
																					url: '/ventas/wsg/procesos-venta/registro-datos/',
																					data: { table: 'ArchivoProducto', datos: JSON.stringify({ ven_arc_prod_id: id, ven_arc_prod_unir: value })}
																				}).done(function(jsn){

																					uiModal.dimmer('hide');

																					uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.archivo);

																					uiModal.find("#gridProductos").data("kendoGrid").dataSource.read();

																				});
																			}

																		}
																	}]
																}
															]
														},
														{
															title: "",
															headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Productos Agregados</div>',
															headerAttributes: { style: "background: white; text-align: center; color: blue;"},
															columns: [
																{
																	field: "", title: 'Producto', width: 200, attributes:{ style: "text-align: center;" },
																	headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Producto</div>',
																	template: function(dataItem) {
																		
																		let titulo = dataItem.ven_arc_prod_titulo || dataItem.ven_prod_titulo || '';
																		let nombre = dataItem.ven_arc_prod_nombre || dataItem.ven_prod_nombre || '';
																		return titulo + '<br>' + nombre;
																	},
																	hidden: false, sortable: false, filterable: false, columnMenu: false
																},
																{
																	field: "", title: 'Precio', width: 100, attributes:{ style: "text-align: center;" },
																	headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Precio</div>',
																	template: function(dataItem) {
																		let unidad = dataItem.ven_arc_prod_unidad_precio || '';
																		let precio = dataItem.ven_arc_prod_precio || 0;

																		return unidad + '<br>' + precio;
																	},
																	hidden: false, sortable: false, filterable: false, columnMenu: false
																},
																{
																	field: "", title: 'Cantidad', width: 100, attributes:{ style: "text-align: center;" },
																	headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Cantidad</div>',
																	template: function(dataItem){
																		let unidad = dataItem.ven_arc_prod_unidad_cantidad || '';
																		let cantidad = dataItem.ven_arc_prod_cantidad || 0;
																		let detalle = dataItem.ven_arc_prod_detalle_cantidad || '';

																		return unidad + '<br>' + cantidad + '<br>' + detalle;
																	},
																	hidden: false, sortable: false, filterable: false, columnMenu: false
																},
																{
																	field: "ven_arc_prod_monto", title: 'Monto', width: 100, attributes:{ style: "text-align: center;" },
																	headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Monto</div>',
																	template: function(dataItem){
																		let unidad = dataItem.ven_arc_prod_unidad_monto || '';
																		let monto = dataItem.ven_arc_prod_monto || 0;

																		return unidad + '<br>' + monto;
																	},
																	hidden: false, sortable: false, filterable: false, columnMenu: false
																}
															]
															
														}
													],
													scrollable: {
														endless :true
													}
												}
											},
										]
									},
									{
										type: 'segment', // dirección
										class: 'raised blue ' + ((!id) ? 'disabled': ''),
										content: [
											{
												type: 'form',
												submit: false,
												fields: [
													{
														type: 'divider',
														class: 'horizontal tiny',
														title: 'Dirección Recojo',
														icon: 'location arrow'
													},
													{
														type: 'fields',
														count: 'two',
														fields: [
															{
																type: 'select',
																id: 'selectDireccion',
																name: 'ven_arc__ven_dir_id',
																field: {
																	wide: 'fourteen'
																},
																select: {
																	autoBind: false,
																	label:false,
																	dataTextField: 'ven_dir_descripcion',
																	dataValueField: 'ven_dir_id',
																	dataSource: {
																		transport: {
																			read: {
																				url: '/ventas/wsg/procesos-venta/listado-datos'
																			},
																			parameterMap: function(options){
																				let params = JSON.stringify($.makeArray(options));
																				
																				options = {};
																				options.params = params;
																				options.table = 'Direccion';
																				
																				return options;
																			}
																		},
																		serverFiltering: true,
																		filter: { field: "ven_dir__edo_id", operator: "neq", value: 7},
																		pageSize: 20,
																		schema: {
																			model: {
																				id: 'ven_dir_id',
																				fields: {
																					ven_dir_descripcion: { type: 'string' }
																				}
																			}
																		}
																	},
																	filter: 'contains',
																	fillMode: 'flat',
																	rounded: 'large',
																	change: function(e){

																		let uiModal = $("#ModalArchivo");

																		uiModal.dimmer('show');

																		let value = (this.value()) ? this.value() : null;

																		$.ajax({
																			method: 'post',
																			url: '/ventas/wsg/procesos-venta/registro-datos',
																			data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc__ven_dir_id: value })}
																		}).done(function(jsn){

																			uiModal.dimmer('hide');

																			uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

																		});
																		
																	}
																}
															},
															{
																type: 'button',
																id: 'btnEditarDireccion',
																class: 'teal',
																icon: 'edit',
																field: {
																	wide: 'two'
																},
																button: {
																	onclick: function(e){

																		modalRegistroArchivoDireccion(id);

																	}

																}

															}
															
														]
													},
													{
														type: 'divider'
													},
													{
														type: 'checkboxgroup',
														name: 'ven_arc_direccion_recojo_ignore',
														checkboxgroup: {
															inputName: 'ven_arc_direccion_recojo_ignore',
															items: [
																{ value: 1, label: 'Ocultar Dirección Recojo' }
															],
															change: function(e){

																let uiModal = $("#ModalArchivo");

																uiModal.dimmer('show');

																$.ajax({
																	method: 'post',
																	url: '/ventas/wsg/procesos-venta/registro-datos',
																	data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc_direccion_recojo_ignore: e.target[0].checked })}
																}).done(function(jsn){

																	uiModal.dimmer('hide');

																	uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

																});

															}
														}
													}
												]
											}
										]
									},
									{
										type: 'segment', // empaque
										class: 'raised blue ' + ((!id) ? 'disabled': ''),
										content: [
											{
												type: 'form',
												submit: false,
												fields: [
													{
														type: 'divider',
														class: 'horizontal tiny',
														title: 'Empaque',
														icon: 'truck packing'
													},
													{
														type: 'fields',
														count: 'two',
														fields: [
															{
																type: 'select',
																id: 'selectEmpaque',
																name: 'ven_arc__ven_epq_id',
																field: {
																	wide: 'fourteen'
																},
																select: {
																	autoBind: false,
																	label:false,
																	dataTextField: 'ven_epq_descripcion',
																	dataValueField: 'ven_epq_id',
																	dataSource: {
																		transport: {
																			read: {
																				url: '/ventas/wsg/procesos-venta/listado-datos'
																			},
																			parameterMap: function(options){
																				let params = JSON.stringify($.makeArray(options));
																				
																				options = {};
																				options.params = params;
																				options.table = 'Empaque';
																				
																				return options;
																			}
																		},
																		serverFiltering: true,
																		filter: { field: "ven_epq__edo_id", operator: "neq", value: 7},
																		pageSize: 20,
																		schema: {
																			model: {
																				id: 'ven_epq_id',
																				fields: {
																					ven_epq_descripcion: { type: 'string' }
																				}
																			}
																		}
																	},
																	filter: 'contains',
																	fillMode: 'flat',
																	rounded: 'large',
																	change: function(e){

																		let uiModal = $("#ModalArchivo");

																		uiModal.dimmer('show');

																		let value = (this.value()) ? this.value() : null;

																		$.ajax({
																			method: 'post',
																			url: '/ventas/wsg/procesos-venta/registro-datos',
																			data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc__ven_epq_id: value })}
																		}).done(function(jsn){

																			uiModal.dimmer('hide');

																			uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

																		});
																		
																	}
																}
															},
															{
																type: 'button',
																id: 'btnEditarEmpaque',
																class: 'teal',
																icon: 'edit',
																field: {
																	wide: 'two'
																},
																button: {
																	onclick: function(e){

																		modalRegistroArchivoEmpaque(id);
																		
																	}

																}

															}
															
														]
													},
													{
														type: 'divider'
													},
													{
														type: 'checkboxgroup',
														name: 'ven_arc_empaque_ignore',
														checkboxgroup: {
															inputName: 'ven_arc_empaque_ignore',
															items: [
																{ value: 1, label: 'Ocultar Empaque' }
															],
															change: function(e){

																let uiModal = $("#ModalArchivo");

																uiModal.dimmer('show');

																$.ajax({
																	method: 'post',
																	url: '/ventas/wsg/procesos-venta/registro-datos',
																	data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc_empaque_ignore: e.target[0].checked })}
																}).done(function(jsn){

																	uiModal.dimmer('hide');

																	uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

																});

															}
														}
													}
												]
											}
										]
									},
									{
										type: 'segment', // calidad y peso
										class: 'raised blue ' + ((!id) ? 'disabled': ''),
										content: [
											{
												type: 'divider',
												class: 'horizontal tiny',
												title: 'Calidad y Peso',
												icon: 'balance scale'
											},
											{
												type: 'checkboxgroup',
												name: 'ven_arc_calidad_peso_ignore',
												checkboxgroup: {
													inputName: 'ven_arc_calidad_peso_ignore',
													items: [
														{ value: 1, label: 'Ocultar Calidad y Peso' }
													],
													change: function(e){

														let uiModal = $("#ModalArchivo");

														uiModal.dimmer('show');

														$.ajax({
															method: 'post',
															url: '/ventas/wsg/procesos-venta/registro-datos',
															data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc_calidad_peso_ignore: e.target[0].checked })}
														}).done(function(jsn){

															uiModal.dimmer('hide');

															uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

														});

													}
												}
											},
											{
												type: 'divider',
											},
											{
												type: 'form',
												id: 'formCalidadPeso',
												fields: [
													{
														type: 'hidden',
														name: 'ven_arc_id',
														validation: {
															rules: [
																{ type: 'integer' }
															]
														}
													},
													{
														type: 'textarea',
														id: 'textareaCalidadPeso',
														name: 'ven_arc_calidad_peso',
														textarea: {
															placeholder: 'Texto aqui',
															rows: 5,
															fillMode: 'outline',
															label: {
																content: 'Calidad y Peso - Descripción'
															}
														},
														validation: {
															optional: true,
															rules: [
																{ type: 'empty' }
															]
														}
													}
												],
												formValidation:{
													closeModal: false,
													clearFields: false,
													ajax:{
														url:'/ventas/wsg/procesos-venta/registro-datos',
														data: { table: 'Archivo' },
														success: function(jsn){

															let uiModal = $("#ModalArchivo");

															uiModal.dimmer('hide');

															uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

														}
													}
												}
											}
										]
									},
									{
										type: 'segment', // cuenta
										class: 'raised blue ' + ((!id) ? 'disabled': ''),
										content: [
											{
												type: 'divider',
												class: 'horizontal tiny',
												title: 'Condiciones de Pago',
												icon: 'money check'
											},
											{
												type: 'form',
												submit: false,
												fields: [
													{
														type: 'fields',
														count: 'two',
														fields: [
															{
																type: 'select',
																id: 'selectDetalle',
																name: 'ven_arc__ven_det_id',
																field: {
																	wide: 'fourteen'
																},
																select: {
																	autoBind: false,
																	label:{
																		content: 'Detalle'
																	},
																	dataTextField: 'ven_det_descripcion',
																	dataValueField: 'ven_det_id',
																	dataSource: {
																		transport: {
																			read: {
																				url: '/ventas/wsg/procesos-venta/listado-datos'
																			},
																			parameterMap: function(options){
																				let params = JSON.stringify($.makeArray(options));
																				
																				options = {};
																				options.params = params;
																				options.table = 'Detalle';
																				
																				return options;
																			}
																		},
																		serverFiltering: true,
																		filter: { field: "ven_det__edo_id", operator: "neq", value: 7},
																		pageSize: 20,
																		schema: {
																			model: {
																				id: 'ven_det_id',
																				fields: {
																					ven_det_descripcion: { type: 'string' }
																				}
																			}
																		}
																	},
																	filter: 'contains',
																	fillMode: 'flat',
																	rounded: 'large',
																	change: function(e){

																		let uiModal = $("#ModalArchivo");
																		let thisSelect = this;

																		uiModal.dimmer('show');

																		let value = (thisSelect.value()) ? thisSelect.value() : null;

																		$.ajax({
																			method: 'post',
																			url: '/ventas/wsg/procesos-venta/registro-datos',
																			data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc__ven_det_id: value })}
																		}).done(function(jsn){

																			uiModal.dimmer('hide');

																			uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

																		});
																		
																	}
																}
															},
															{
																type: 'button',
																id: 'btnEditarDetalle',
																class: 'teal',
																label: true,
																icon: 'edit',
																field: {
																	wide: 'two'
																},
																button: {
																	onclick: function(e){

																		modalRegistroArchivoDetalle(id);

																	}

																}
																
															}

														]
													},
													{
														type: 'divider'
													},
													{
														type: 'fields',
														count: 'two',
														fields: [
															{
																type: 'select',
																id: 'selectCuenta',
																name: 'ven_arc__ven_cuent_id',
																field: {
																	wide: 'fourteen'
																},
																select: {
																	autoBind: false,
																	label:{
																		content: 'Cuenta'
																	},
																	//enable: (id) ? true : false,
																	dataTextField: 'ven_cuent_banco_nombre',
																	dataValueField: 'ven_cuent_id',
																	dataSource: {
																		transport: {
																			read: {
																				url: '/ventas/wsg/procesos-venta/listado-datos'
																			},
																			parameterMap: function(options){
																				let params = JSON.stringify($.makeArray(options));
																				
																				options = {};
																				options.params = params;
																				options.table = 'Cuenta';
																				
																				return options;
																			}
																		},
																		serverFiltering: true,
																		filter: { field: "ven_cuent__edo_id", operator: "neq", value: 7},
																		pageSize: 20,
																		schema: {
																			model: {
																				id: 'ven_cuent_id',
																				fields: {
																					ven_cuent_banco_nombre: { type: 'string' }
																				}
																			}
																		}
																	},
																	filter: 'contains',
																	fillMode: 'flat',
																	rounded: 'large',
																	change: function(e){

																		let uiModal = $("#ModalArchivo");
																		let thisSelect = this;

																		uiModal.dimmer('show');

																		let value = (thisSelect.value()) ? thisSelect.value() : null;

																		$.ajax({
																			method: 'post',
																			url: '/ventas/wsg/procesos-venta/registro-datos',
																			data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc__ven_cuent_id: value })}
																		}).done(function(jsn){

																			uiModal.dimmer('hide');

																			uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

																		});
																		
																	}
																}
															},
															{
																type: 'button',
																id: 'btnEditarCuenta',
																class: 'teal',
																icon: 'edit',
																label: true,
																field: {
																	wide: 'two'
																},
																button: {
																	onclick: function(e){

																		modalRegistroArchivoCuenta(id);

																	}
																}
															}

														]
													}
												]
											},
											{
												type: 'divider',
												class: 'horizontal mini',
												title: 'Observación'
											},
											{
												type: 'checkboxgroup',
												name: 'ven_arc_pago_observacion_ignore',
												checkboxgroup: {
													inputName: 'ven_arc_pago_observacion_ignore',
													items: [
														{ value: 1, label: 'Ocultar Observación' }
													],
													change: function(e){

														let uiModal = $("#ModalArchivo");

														uiModal.dimmer('show');

														$.ajax({
															method: 'post',
															url: '/ventas/wsg/procesos-venta/registro-datos',
															data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc_pago_observacion_ignore: e.target[0].checked })}
														}).done(function(jsn){

															uiModal.dimmer('hide');

															uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

														});

													}
												}
											},
											{
												type: 'divider',
											},
											{
												type: 'form',
												id: 'formPagoObservacion',
												fields: [
													{
														type: 'hidden',
														name: 'ven_arc_id',
														validation: {
															rules: [
																{ type: 'integer' }
															]
														}
													},
													{
														type: 'textarea',
														id: 'textareaPagoObservacion',
														name: 'ven_arc_pago_observacion',
														textarea: {
															placeholder: 'Texto aqui',
															rows: 3,
															fillMode: 'outline',
															label: {
																content: 'Observación'
															}
														},
														validation: {
															optional: true,
															rules: [
																{ type: 'empty' }
															]
														}
													}
												],
												formValidation:{
													closeModal: false,
													clearFields: false,
													ajax:{
														url:'/ventas/wsg/procesos-venta/registro-datos',
														data: { table: 'Archivo' },
														success: function(jsn){

															let uiModal = $("#ModalArchivo");

															uiModal.dimmer('hide');

															uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

														}
													}
												}
											}
										]
									},
									{
										type: 'segment', // documentos
										class: 'raised blue ' + ((!id) ? 'disabled': ''),
										content: [
											{
												type: 'divider',
												class: 'horizontal tiny',
												title: 'Documentos',
												icon: 'file alternate outline'
											},
											{
												type: 'form',
												submit: false,
												fields: [
													{
														type: 'select',
														id: 'selectDocumentos',
														name: 'ven_arc_doc_id',
														select: {
															autoBind: false,
															label: false,
															dataTextField: 'ven_doc_descripcion',
															dataValueField: 'ven_doc_id',
															dataSource: {
																transport: {
																	read: {
																		url: '/ventas/wsg/procesos-venta/listado-datos'
																	},
																	parameterMap: function(options){
																		let params = JSON.stringify($.makeArray(options));
																		
																		options = {};
																		options.params = params;
																		options.table = 'Documento';
																		
																		return options;
																	}
																},
																serverFiltering: true,
																filter: { field: "ven_doc__edo_id", operator: "neq", value: 7},
																pageSize: 20,
																schema: {
																	model: {
																		id: 'ven_doc_id',
																		fields: {
																			ven_doc_descripcion: { type: 'string' }
																		}
																	}
																}
															},
															filter: 'contains',
															fillMode: 'flat',
															rounded: 'large',
															change: function(e){

																let uiModal = $("#ModalArchivo");
																let thisSelect = this;

																uiModal.dimmer('show');

																let value = (thisSelect.value()) ? thisSelect.value() : null;

																$.ajax({
																	method: 'post',
																	url: '/ventas/wsg/procesos-venta/registro-datos',
																	data: { table: 'ArchivoDocumento', datos: JSON.stringify({ ven_arc_doc__ven_arc_id: id, ven_arc_doc__ven_doc_id: value })}
																}).done(function(jsn){

																	uiModal.dimmer('hide');

																	uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.archivo);
																	uiModal.find("#gridDocumentos").data("kendoGrid").dataSource.read();

																	thisSelect.value(-1);

																});
																
															}
														}
													}
												]
											},
											{
												type: 'divider'
											},
											{
												type: 'grid',
												id: 'gridDocumentos',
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
																options.table = 'ArchivoDocumento';
																options.joins = JSON.stringify({ documento: true });
																
																return options;
															}
														},
														serverFiltering: true,
														filter: [
															{ field: "ven_arc_doc__ven_arc_id", operator: "eq", value: id},
															{ field: "ven_arc_doc__edo_id", operator: "neq", value: 7}
														],
														pageSize: 50,
														schema: {
															model: {
																id: 'ven_arc_doc_id',
																fields: {}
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
																						
																						return options;
																					}
																				},
																				serverFiltering: true,
																				filter: [
																					{ field: "estado_actual", operator: "eq", value: dataItem.ven_arc_doc__edo_id},
																					{ field: "accion", operator: "contains", value: 3}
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
																							default:
																								actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																									
																									modalActualizarEstado({
																										data: { id: dataItem.ven_arc_doc_id, table: 'ArchivoDocumento', estado: element.flu_acc_sig__edo_id},
																										kendogrid: $("#gridDocumentos").data('kendoGrid'),
																										success: function(response){

																											let uiModal = $("#ModalArchivo");

																											uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + id);
																										}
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
															headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Documentos Agregados</div>',
															headerAttributes: { style: "background: white; text-align: center; color: blue;"},
															columns: [
																{
																	field: "ven_arc_doc_descripcion", title: 'Documento', width: 300, attributes:{ style: "white-space:nowrap; overflow: hidden; text-overflow: ellipsis;"},
																	headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Documento</div>',
																	template: function(dataItem){
																		let documento = dataItem.ven_arc_doc_descripcion || dataItem.ven_doc_descripcion || '------------';

																		return documento;

																	},
																	hidden: false, sortable: false, filterable: false, columnMenu: false
																}
															]
															
														}
													],
													scrollable: {
														endless: true
													}
													
												}
											},
										]
									},
									{
										type: 'segment', // documentos observacion
										class: 'raised blue ' + ((!id) ? 'disabled': ''),
										content: [
											{
												type: 'divider',
												class: 'horizontal tiny',
												title: 'Documentos Observación',
												icon: 'list alternate outline'
											},
											{
												type: 'checkboxgroup',
												name: 'ven_arc_documento_observacion_ignore',
												checkboxgroup: {
													inputName: 'ven_arc_documento_observacion_ignore',
													items: [
														{ value: 1, label: 'Ocultar Documentos Observacion' }
													],
													change: function(e){

														let uiModal = $("#ModalArchivo");

														uiModal.dimmer('show');

														$.ajax({
															method: 'post',
															url: '/ventas/wsg/procesos-venta/registro-datos',
															data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc_documento_observacion_ignore: e.target[0].checked })}
														}).done(function(jsn){

															uiModal.dimmer('hide');

															uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

														});

													}
												}
											},
											{
												type: 'divider',
											},
											{
												type: 'form',
												id: 'formDocumentoObservacion',
												fields: [
													{
														type: 'hidden',
														name: 'ven_arc_id',
														validation: {
															rules: [
																{ type: 'integer' }
															]
														}
													},
													{
														type: 'textarea',
														id: 'textareaDocumentoObservacion',
														name: 'ven_arc_documento_observacion',
														textarea: {
															placeholder: 'Texto aqui',
															rows: 5,
															fillMode: 'outline',
															label: {
																content: 'Documento Observación - Descripción'
															}
														},
														validation: {
															optional: true,
															rules: [
																{ type: 'empty' }
															]
														}
													}
												],
												formValidation:{
													closeModal: false,
													clearFields: false,
													ajax:{
														url:'/ventas/wsg/procesos-venta/registro-datos',
														data: { table: 'Archivo' },
														success: function(jsn){

															let uiModal = $("#ModalArchivo");

															uiModal.dimmer('hide');

															uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

														}
													}
												}
											}
										]
									},
									{
										type: 'segment', // condicion adicional
										class: 'raised blue ' + ((!id) ? 'disabled': ''),
										content: [
											{
												type: 'divider',
												class: 'horizontal tiny',
												title: 'Condición Adicional',
												icon: 'tasks	'
											},
											{
												type: 'form',
												submit: false,
												fields: [
													{
														type: 'select',
														id: 'selectCondicionAdicional',
														name: 'ven_arc_cond_adc_id',
														select: {
															autoBind: false,
															label: false,
															dataTextField: 'ven_cond_adc_descripcion_truncado',
															dataValueField: 'ven_cond_adc_id',
															dataSource: {
																transport: {
																	read: {
																		url: '/ventas/wsg/procesos-venta/listado-datos'
																	},
																	parameterMap: function(options){
																		let params = JSON.stringify($.makeArray(options));
																		
																		options = {};
																		options.params = params;
																		options.table = 'CondicionAdicional';
																		
																		return options;
																	}
																},
																serverFiltering: true,
																filter: { field: "ven_cond_adc__edo_id", operator: "neq", value: 7},
																pageSize: 20,
																schema: {
																	model: {
																		id: 'ven_cond_adc_id',
																		fields: {
																			ven_cond_adc_descripcion_truncado: { type: 'string' }
																		}
																	}
																}
															},
															filter: 'contains',
															fillMode: 'flat',
															rounded: 'large',
															change: function(e){

																let uiModal = $("#ModalArchivo");
																let thisSelect = this;

																uiModal.dimmer('show');

																let value = (thisSelect.value()) ? thisSelect.value() : null;

																$.ajax({
																	method: 'post',
																	url: '/ventas/wsg/procesos-venta/registro-datos',
																	data: { table: 'ArchivoCondicionAdicional', datos: JSON.stringify({ ven_arc_cond_adc__ven_arc_id: id, ven_arc_cond_adc__ven_cond_adc_id: value })}
																}).done(function(jsn){

																	uiModal.dimmer('hide');

																	uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.archivo);
																	uiModal.find("#gridCondicionAdicional").data("kendoGrid").dataSource.read();

																	thisSelect.value(-1);

																});
															}
														}
													}
												]
											},
											{
												type: 'divider'
											},
											{
												type: 'grid',
												id: 'gridCondicionAdicional',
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
																options.table = 'ArchivoCondicionAdicional';
																options.joins = JSON.stringify({ condicion_adicional : true });
																
																return options;
															}
														},
														serverFiltering: true,
														filter: [
															{ field: "ven_arc_cond_adc__ven_arc_id", operator: "eq", value: id},
															{ field: "ven_arc_cond_adc__edo_id", operator: "neq", value: 7}
														],
														pageSize: 50,
														schema: {
															model: {
																id: 'ven_arc_cond_adc_id',
																fields: {}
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
																						
																						return options;
																					}
																				},
																				serverFiltering: true,
																				filter: [
																					{ field: "estado_actual", operator: "eq", value: dataItem.ven_arc_cond_adc__edo_id},
																					{ field: "accion", operator: "contains", value: 3}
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
																							default:
																								actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																									
																									modalActualizarEstado({
																										data: { id: dataItem.ven_arc_cond_adc_id, table: 'ArchivoCondicionAdicional', estado: element.flu_acc_sig__edo_id},
																										kendogrid: $("#gridCondicionAdicional").data('kendoGrid'),
																										success: function(response){

																											let uiModal = $("#ModalArchivo");

																											uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + id);
																										}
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
															headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Condiciones Adicionales Agregados</div>',
															headerAttributes: { style: "background: white; text-align: center; color: blue;"},
															columns: [
																{
																	field: "ven_arc_cond_adc_descripcion", title: 'Condición Adicional', width: 300, attributes:{ style: "white-space:nowrap; overflow: hidden; text-overflow: ellipsis;"},
																	headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Condición Adicional</div>',
																	template: function(dataItem){
																		let condicionAdicional = dataItem.ven_arc_cond_adc_descripcion || dataItem.ven_cond_adc_descripcion || '------------';

																		return condicionAdicional;

																	},
																	hidden: false, sortable: false, filterable: false, columnMenu: false
																}
															]
															
														}
													],
													scrollable: {
														endless: true
													}
													
												}
											},
										]
									}

								]
							},
							{
								type: 'segment',
								class: 'vertically fitted ' + ((!id) ? 'disabled': ''),
								content: [
									{
										type: 'pdfviewer',
										id: 'viewerPdfView',
										pdfviewer: {
											toolbar: {
												items: [
													{
														type: "button",
														icon: "arrow-rotate-cw",
														click: function(){

															let uiModal = $("#ModalArchivo");

															uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + id);

														}
													},
													"spacer",
													{
														type: "button", 
														icon: 'download', 
														click: function () {
													
															let uiModal = $("#ModalArchivo");

															toastDescarga(id, 'Archivo', uiModal); 

														}
													}
												]
											},
											width: '100%',
											height: '100%'
										}
									}

								]
							}

						]
					}

                ],
				onShow: function(){

					let dimmerArchivo = $(this).dimmer({
						dimmerName: 'dimmerArchivo',
						variation: 'inverted',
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

					$(this).find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + id);

				},
				onHide: function(){

					$(this).find("#dateFechaArchivo").data('kendoDatePicker').destroy();
					$(this).find("#radioGroupIdioma").data('kendoRadioGroup').destroy();
					$(this).find("#selectPuertoOrigen").data('kendoDropDownList').destroy();
					$(this).find("#selectPuertoDescarga").data('kendoDropDownList').destroy();
					$(this).find("#dateFechaEnvio").data('kendoDatePicker').destroy();
					$(this).find("#selectCondicionEmbarque").data('kendoDropDownList').destroy();

					$(this).find("#selectVendedor").data('kendoDropDownList').destroy();

					$(this).find("#selectComprador").data('kendoDropDownList').destroy();

					$(this).find("#selectDireccion").data('kendoDropDownList').destroy();

					$(this).find("#selectEmpaque").data('kendoDropDownList').destroy();

					$(this).find("#selectProducto").data('kendoDropDownList').destroy();
					$(this).find("#gridProductos").data('kendoGrid').destroy();

					$(this).find("#selectDetalle").data('kendoDropDownList').destroy();
					$(this).find("#selectCuenta").data('kendoDropDownList').destroy();

					$(this).find("#selectDocumentos").data('kendoDropDownList').destroy();
					$(this).find("#gridDocumentos").data('kendoGrid').destroy();

					$(this).find("#textareaDocumentoObservacion").data('kendoTextArea').destroy();

					$(this).find("#selectCondicionAdicional").data('kendoDropDownList').destroy();
					$(this).find("#gridCondicionAdicional").data('kendoGrid').destroy();

					$(this).find("#viewerPdfView").data("kendoPDFViewer").destroy();

				},
				onHidden: function(){

					$(this).remove();

				}
            },
			data:{
				identificador: id,
				ajax: {
					url: '/ventas/wsg/procesos-venta/seleccionar-datos',
					data: { 
						table: 'Archivo', 
						id : id, 
						joins: JSON.stringify({
							cuenta: true, 
							detalle: true, 
							puerto_origen: true, 
							puerto_destino: true, 
							incotermino: true, 
							empresa_vendedor: true, 
							empresa_comprador: true,
							direccion: true,
							empaque: true
						})
					}
				}
			}
        });


	}
	
	function modalRegistroArchivoNuevo(tipo, id){

		let modalArchivo = modalRegistro({
            modal: {
				id: 'ModalArchivo',
                title: {
                    icon: 'file pdf',
                    content: 'Registro Archivo'
                },
				blurring: true,
				closable: true,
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
						type: 'segments',
						class: 'horizontal equal width fitted basic',
						id: 'segmentContentModal',
						style: 'height: 100%; margin: unset;',
						content: [
							{
								type: 'segment',
								class: 'vertically fitted basic scrolling',
								style: 'height: 100%; min-height: 100%;',
								content: [
									{
										type: 'form',
										id: 'formRegistroPrincipal',
										class: 'ui segment',
										fields: [
											{
												type: 'hidden',
												name: 'ven_arc_id',
												validation: {
													optional: true,
													rules: [
														{ type: 'integer' }
													]
												}
											},
											{
												type: 'radiogroup',
												id: 'radioGroupTipoArchivo',
												name: 'ven_arc_tipo',
												label: 'Tipo Archivo',
												radiogroup: {
													items: [{ label: 'Contrato', value: 'Contrato' }, { label: 'Proforma', value: 'Proforma'}, { label: 'Contrato de Harina', value: 'Harina' }],
													inputName: 'ven_arc_tipo',
													layout: 'horizontal',
													value: tipo,
													enabled: (id) ? false: true,
													change: function(e){

														let uiModal = $("#ModalArchivo");

														if(id){

															uiModal.find('#formRegistroPrincipal').submit();

															return;

														}

														let IdiomaArchivo = uiModal.find("#radioGroupIdioma").getKendoRadioGroup().value();

														if(IdiomaArchivo){
															uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?tipo="+e.newValue+"&idioma=" + IdiomaArchivo);
														}
														
													}
												},
												validation: {
													rules: [
														{ type: 'empty' }
													]
												}
											},
											{
												type: 'fields',
												count: 'two',
												fields: [
													{
														type: 'date',
														name: 'ven_arc_fecha_archivo',
														id: 'dateFechaArchivo',
														label: 'Fecha Archivo',
														date: {
															label: {
																content: 'Fecha Archivo'
															},
															componentType: 'modern',
															fillMode: 'outline',
															format: 'dd/MM/yyyy',
															dateInput: true,
															autoFill: true,
															value: new Date()
														},
														validation: {
															rules: [
																{ type: 'empty' },
																{
																	type: 'regExp',
																	value: /^(0?[1-9]|[12][0-9]|3[01])\/(0?[1-9]|1[0-2])\/\d{4}$/,
																	prompt: 'Formato inválido (DD/MM/YYYY)'
																}
															]
														}
													},
													{
														type: 'radiogroup',
														id: 'radioGroupIdioma',
														name: 'ven_arc_idioma',
														label: 'Idioma Archivo',
														radiogroup: {
															items: [{ label: "Español (ES)", value: 'Español' }, { label: "Ingles (EN)", value: 'Ingles'}],
															inputName: 'ven_arc_idioma',
															layout: 'horizontal',
															change: function(e){

																let uiModal = $("#ModalArchivo");

																if(id){

																	uiModal.find('#formRegistroPrincipal').submit();

																	return;

																}

																let TipoArchivo = uiModal.find("#radioGroupTipoArchivo").getKendoRadioGroup().value();

																if(TipoArchivo){
																	uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?tipo="+TipoArchivo+"&idioma=" + e.newValue);
																}
																
															}
														},
														validation: {
															rules: [
																{ type: 'empty' }
															]
														}
													}
												]
											},
											{
												type: 'divider',
												class: 'horizontal mini',
												title: 'Detalles'
											},
											{
												type: 'fields',
												count: 'two',
												fields: [
													{
														type: 'textbox',
														name: 'ven_arc_numero',
														textbox: {
															fillMode: 'outline',
															label: {
																content: 'Número de Archivo'
															},
															placeholder: 'Autogenerado',
															readonly: true
														},
														validation: {
															optional: true,
															rules: [
																{ type: 'empty' }
															]
														}

													},
													{
														type: 'textbox',
														name: 'ven_arc_contenedor',
														textbox: {
															fillMode: 'outline',
															label: {
																content: 'Número de Contenedor'
															},
															placeholder: 'Número de Contenedor',
														},
														validation: {
															rules: [
																{ type: 'empty' },
																{ type: 'integer' }
															]
														}

													}
												]
											},
											{
												type: 'fields',
												count: 'two',
												fields: [
													{
														type: 'select',
														id: 'selectPuertoOrigen',
														name: 'ven_arc_origen__ven_prt_id',
														select: {
															label: {
																content : 'Puerto de Origen'
															},
															autoBind: false,
															dataTextField: 'ven_prt_nombre_o',
															dataValueField: 'ven_prt_id_o',
															template: '#=  ven_prt_nombre_o #, #= ven_prt_pais_o #',
															valueTemplate: '#=  ven_prt_nombre_o #, #= ven_prt_pais_o #',
															dataSource: {
																transport: {
																	read: {
																		url: '/ventas/wsg/procesos-venta/listado-datos'
																	},
																	parameterMap: function(options){
																		let params = JSON.stringify($.makeArray(options));
																		
																		options = {};
																		options.params = params;
																		options.table = 'Puerto';
																		
																		return options;
																	}
																},
																serverFiltering: true,
																filter: { field: "ven_prt__edo_id_o", operator: "neq", value: 7},
																pageSize: 20,
																schema: {
																	model: {
																		id: 'ven_prt_id_o',
																		fields: {
																			ven_prt_nombre_o: { type: 'string' },
																			ven_prt_pais_o : { type: 'string' }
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
																{ type: 'empty' }
															]
														}
													},
													{
														type: 'select',
														id: 'selectPuertoDescarga',
														name: 'ven_arc_descarga__ven_prt_id',
														select: {
															label: {
																content : 'Puerto de Descarga'
															},
															autoBind: false,
															dataTextField: 'ven_prt_nombre_d',
															dataValueField: 'ven_prt_id_d',
															template: '#=  ven_prt_nombre_d #, #= ven_prt_pais_d #',
															valueTemplate: '#=  ven_prt_nombre_d #, #= ven_prt_pais_d #',
															dataSource: {
																transport: {
																	read: {
																		url: '/ventas/wsg/procesos-venta/listado-datos'
																	},
																	parameterMap: function(options){
																		let params = JSON.stringify($.makeArray(options));
																		
																		options = {};
																		options.params = params;
																		options.table = 'Puerto';
																		
																		return options;
																	}
																},
																serverFiltering: true,
																filter: { field: "ven_prt__edo_id_d", operator: "neq", value: 7},
																pageSize: 20,
																schema: {
																	model: {
																		id: 'ven_prt_id_d',
																		fields: {
																			ven_prt_nombre_d: { type: 'string' },
																			ven_prt_pais_d: { type: 'string' }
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
																{ type: 'empty' }
															]
														}
													}

												]
											},
											{
												type: 'fields',
												count: 'two',
												fields: [
													{
														type: 'date',
														name: 'ven_arc_fecha_envio',
														id: 'dateFechaEnvio',
														placeholder: 'Fecha Envío',
														date: {
															label: {
																content: 'Última fecha de envío'
															},
															componentType: 'modern',
															fillMode: 'outline',
															format: 'dd/MM/yyyy',
															dateInput: true,
															autoFill: true
														},
														validation: {
															rules: [
																{ type: 'empty' },
																{
																	type: 'regExp',
																	value: /^(0?[1-9]|[12][0-9]|3[01])\/(0?[1-9]|1[0-2])\/\d{4}$/,
																	prompt: 'Formato inválido (DD/MM/YYYY)'
																}
															]
														}
													},
													{
														type: 'select',
														id: 'selectCondicionEmbarque',
														name: 'ven_arc__ven_inc_id',
														select: {
															label: {
																content : 'Condición de Embarque (INCOTERM)'
															},
															autoBind: false,
															dataTextField: 'ven_inc_descripcion',
															dataValueField: 'ven_inc_id',
															dataSource: {
																transport: {
																	read: {
																		url: '/ventas/wsg/procesos-venta/listado-datos'
																	},
																	parameterMap: function(options){
																		let params = JSON.stringify($.makeArray(options));
																		
																		options = {};
																		options.params = params;
																		options.table = 'Incotermino';
																		
																		return options;
																	}
																},
																serverFiltering: true,
																filter: { field: "ven_inc__edo_id", operator: "neq", value: 7},
																pageSize: 20,
																schema: {
																	model: {
																		id: 'ven_inc_id',
																		fields: {
																			ven_inc_descripcion: { type: 'string' }
																		}
																	}
																}
															},
															filter: 'contains',
															fillMode: 'flat',
															rounded: 'large',
															dataBound: function(e) {
																console.log('dataBound');
															}
														},
														validation: {
															optional: true,
															rules: [
																{ type: 'empty' }
															]
														}
													}

												]
											}
											
										],
										formValidation:{
											closeModal: false,
											clearFields: false,
											ajax:{
												url:'/ventas/wsg/procesos-venta/registro-datos',
												data: { table: 'Archivo' },
												success: function(jsn){

													id = jsn.id;

													let uiModal = $("#ModalArchivo");

													uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

													uiModal.find('#formRegistroPrincipal').form('set values', {
														ven_arc_id: jsn.id,
														ven_arc_numero: jsn.numero
													});

													uiModal.find("#formInspeccion").form('set values', {
														ven_arc_id: jsn.id
													});

													uiModal.find("#formCalidadPeso").form('set values', {
														ven_arc_id: jsn.id
													});

													uiModal.find("#formDocumentoObservacion").form('set values', {
														ven_arc_id: jsn.id
													});

													uiModal.find("#formPagoObservacion").form('set values', {
														ven_arc_id: jsn.id
													});

													uiModal.find("#gridProductos").data('kendoGrid').dataSource._filter.filters = [
														{ field: "ven_arc_prod__ven_arc_id", operator: "eq", value: jsn.id},
														{ field: "ven_arc_prod__edo_id", operator: "neq", value: 7},
													];

													uiModal.find("#gridDocumentos").data('kendoGrid').dataSource._filter.filters = [
														{ field: "ven_arc_doc__ven_arc_id", operator: "eq", value: jsn.id},
														{ field: "ven_arc_doc__edo_id", operator: "neq", value: 7}
													];

													uiModal.find("#gridCondicionAdicional").data('kendoGrid').dataSource._filter.filters = [
														{ field: "ven_arc_cond_adc__ven_arc_id", operator: "eq", value: jsn.id},
														{ field: "ven_arc_cond_adc__edo_id", operator: "neq", value: 7}
													];

													uiModal.find("#gridCondicionEspecial").data('kendoGrid').dataSource._filter.filters = [
														{ field: "ven_arc_cond_esp__ven_arc_id", operator: "eq", value: jsn.id},
														{ field: "ven_arc_cond_esp__edo_id", operator: "neq", value: 7},
													];

													let uiTipoArchivo = uiModal.find("#radioGroupTipoArchivo").getKendoRadioGroup();

													uiTipoArchivo.enable(false);

													if(uiTipoArchivo.value() == 'Contrato'){

														uiModal.find("#ven_arc_direccion_recojo_ignore").getKendoCheckBoxGroup().value([1]);
														uiModal.find("#ven_arc_empaque_ignore").getKendoCheckBoxGroup().value([1]);
														uiModal.find("#ven_arc_calidad_peso_ignore").getKendoCheckBoxGroup().value([1]);
														uiModal.find("#ven_arc_documento_observacion_ignore").getKendoCheckBoxGroup().value([1]);
														uiModal.find("#ven_arc_titulo_ignore").getKendoCheckBoxGroup().value([1]);

													}

													if(uiTipoArchivo.value() == 'Proforma'){

														uiModal.find("#ven_arc_vendedor_ignore").getKendoCheckBoxGroup().value([1]);
														uiModal.find("#ven_arc_direccion_recojo_ignore").getKendoCheckBoxGroup().value([1]);
														uiModal.find("#ven_arc_empaque_ignore").getKendoCheckBoxGroup().value([1]);
														uiModal.find("#ven_arc_calidad_peso_ignore").getKendoCheckBoxGroup().value([1]);
														uiModal.find("#ven_arc_documento_observacion_ignore").getKendoCheckBoxGroup().value([1]);
														uiModal.find("#ven_arc_inspeccion_ignore").getKendoCheckBoxGroup().value([1]);
														uiModal.find("#ven_arc_condicion_especial_ignore").getKendoCheckBoxGroup().value([1]);
														uiModal.find("#ven_arc_titulo_ignore").getKendoCheckBoxGroup().value([1]);

													}

													if(uiTipoArchivo.value() == 'Harina'){

														uiModal.find("#ven_arc_inspeccion_ignore").getKendoCheckBoxGroup().value([1]);
														uiModal.find("#ven_arc_condicion_especial_ignore").getKendoCheckBoxGroup().value([1]);

													}

													uiModal.find('.segment').removeClass('disabled');

													$("#Listado"+uiTipoArchivo.value()).data("kendoGrid").dataSource.read();

												}
											}
										}
									},
									{
										type: 'segment', //Titulo
										class: 'raised blue ' + ((!id) ? 'disabled': ''),
										content: [
											{
												type: 'form',
												submit: false,
												fields: [
													{
														type: 'divider',
														class: 'horizontal mini',
														title: 'Titulo (Contrato de Harina)',
														icon: 'indent'
													},
													{
														type: 'radiogroup',
														id: 'radioGroupTitulo',
														name: 'ven_arc_titulo',
														label: 'Titulo Archivo (Contrato Harina)',
														radiogroup: {
															items: [{ label: "Fish Meal", value: 'Fish' }, { label: "Squid Meal", value: 'Squid'}],
															inputName: 'ven_arc_titulo',
															layout: 'horizontal',
															change: function(e){

																let uiModal = $("#ModalArchivo");

																uiModal.dimmer('show');

																$.ajax({
																	method: 'post',
																	url: '/ventas/wsg/procesos-venta/registro-datos',
																	data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc_titulo: e.newValue })}
																}).done(function(jsn){

																	uiModal.dimmer('hide');

																	uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

																});

															}
														}
													},
													{
														type: 'divider'
													},
													{
														type: 'checkboxgroup',
														name: 'ven_arc_titulo_ignore',
														checkboxgroup: {
															inputName: 'ven_arc_titulo_ignore',
															items: [
																{ value: 1, label: 'Ocultar Titulo (Contrato de Harina)' }
															],
															change: function(e){

																let uiModal = $("#ModalArchivo");

																uiModal.dimmer('show');

																let datos = { ven_arc_id: id,  ven_arc_titulo_ignore: e.target[0].checked };

																if(e.target[0].checked == true){

																	datos.ven_arc_titulo = 'Error';

																}

																$.ajax({
																	method: 'post',
																	url: '/ventas/wsg/procesos-venta/registro-datos',
																	data: { table: 'Archivo', datos: JSON.stringify(datos)}
																}).done(function(jsn){

																	uiModal.dimmer('hide');

																	if(e.target[0].checked == true){

																		uiModal.find("#radioGroupTitulo").getKendoRadioGroup().value(null);

																	}

																	uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

																});

															}
														}
													}
												]
												
											}
										]
									},
									{
										type: 'segment', //Vendedor
										class: 'raised blue ' + ((!id) ? 'disabled': ''),
										content: [
											{
												type: 'form',
												submit: false,
												fields: [
													{
														type: 'divider',
														class: 'horizontal mini',
														title: 'Vendedor',
														icon: 'user'
													},
													{
														type: 'fields',
														count: 'two',
														fields: [
															{
																type: 'select',
																id: 'selectVendedor',
																name: 'ven_arc_vendedor__ven_emp_id',
																field: {
																	wide: 'fourteen'
																},
																select: {
																	autoBind: false,
																	label: false,
																	dataTextField: 'ven_emp_nombre_v',
																	dataValueField: 'ven_emp_id_v',
																	dataSource: {
																		transport: {
																			read: {
																				url: '/ventas/wsg/procesos-venta/listado-datos'
																			},
																			parameterMap: function(options){
																				let params = JSON.stringify($.makeArray(options));
																				
																				options = {};
																				options.params = params;
																				options.table = 'Empresa';
																				
																				return options;
																			}
																		},
																		serverFiltering: true,
																		filter: { field: "ven_emp__edo_id_v", operator: "neq", value: 7},
																		pageSize: 20,
																		schema: {
																			model: {
																				id: 'ven_emp_id_v',
																				fields: {
																					ven_emp_nombre_v: { type: 'string' }
																				}
																			}
																		}
																	},
																	filter: 'contains',
																	fillMode: 'flat',
																	rounded: 'large',
																	change: function(e){

																		let uiModal = $("#ModalArchivo")

																		uiModal.dimmer('show');

																		let value = (this.value()) ? this.value() : null;

																		$.ajax({
																			method: 'post',
																			url: '/ventas/wsg/procesos-venta/registro-datos',
																			data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc_vendedor__ven_emp_id: value })}
																		}).done(function(jsn){

																			uiModal.dimmer('hide');

																			uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

																		});
																		
																	}
																}
															},
															{
																type: 'button',
																icon: 'edit',
																class: 'teal',
																id: 'btnEditarVendedor',
																field: {
																	wide: 'two'
																},
																button: {
																	onclick: function(e){

																		modalRegistroArchivoVendedor(id);
																		console.log('edit Vendedor');
																	}
																}
															}

														]
													},
													{
														type: 'divider'
													},
													{
														type: 'checkboxgroup',
														name: 'ven_arc_vendedor_ignore',
														checkboxgroup: {
															inputName: 'ven_arc_vendedor_ignore',
															items: [
																{ value: 1, label: 'Ocultar Vendedor' }
															],
															change: function(e){

																let uiModal = $("#ModalArchivo");

																uiModal.dimmer('show');

																$.ajax({
																	method: 'post',
																	url: '/ventas/wsg/procesos-venta/registro-datos',
																	data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc_vendedor_ignore: e.target[0].checked })}
																}).done(function(jsn){

																	uiModal.dimmer('hide');

																	uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

																});

															}
														}
													}
												]
												
											}
										]
									},
									{
										type: 'segment', // Comprador
										class: 'raised blue ' + ((!id) ? 'disabled': ''),
										content: [
											{
												type: 'form',
												submit: false,
												fields: [
													{
														type: 'divider',
														class: 'horizontal tiny',
														title: 'Comprador',
														icon: 'user'
													},
													{
														type: 'fields',
														count: 'two',
														fields: [
															{
																type: 'select',
																id: 'selectComprador',
																name: 'ven_arc_comprador__ven_emp_id',
																field: {
																	wide: 'fourteen'
																},
																select: {
																	autoBind: false,
																	label:false,
																	dataTextField: 'ven_emp_nombre_c',
																	dataValueField: 'ven_emp_id_c',
																	dataSource: {
																		transport: {
																			read: {
																				url: '/ventas/wsg/procesos-venta/listado-datos'
																			},
																			parameterMap: function(options){
																				let params = JSON.stringify($.makeArray(options));
																				
																				options = {};
																				options.params = params;
																				options.table = 'Empresa';
																				
																				return options;
																			}
																		},
																		serverFiltering: true,
																		filter: { field: "ven_emp__edo_id_c", operator: "neq", value: 7},
																		pageSize: 20,
																		schema: {
																			model: {
																				id: 'ven_emp_id_c',
																				fields: {
																					ven_emp_nombre_c: { type: 'string' }
																				}
																			}
																		}
																	},
																	filter: 'contains',
																	fillMode: 'flat',
																	rounded: 'large',
																	change: function(e){

																		let uiModal = $("#ModalArchivo");

																		uiModal.dimmer('show');

																		let value = (this.value()) ? this.value() : null;

																		$.ajax({
																			method: 'post',
																			url: '/ventas/wsg/procesos-venta/registro-datos',
																			data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc_comprador__ven_emp_id: value })}
																		}).done(function(jsn){

																			uiModal.dimmer('hide');

																			uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

																		});
																		
																	}
																}
															},
															{
																type: 'button',
																id: 'btnEditarComprador',
																class: 'teal',
																icon: 'edit',
																field: {
																	wide: 'two'
																},
																button: {
																	onclick: function(e){

																		modalRegistroArchivoComprador(id);
																		console.log('editar Comprador');
																	}

																}

															}
															
														]
													},
													{
														type: 'divider'
													},
													{
														type: 'checkboxgroup',
														name: 'ven_arc_comprador_ignore',
														checkboxgroup: {
															inputName: 'ven_arc_comprador_ignore',
															enabled: false,
															items: [
																{ value: 1, label: 'Ocultar Comprador' }
															],
															change: function(e){

																let uiModal = $("#ModalArchivo");

																uiModal.dimmer('show');

																$.ajax({
																	method: 'post',
																	url: '/ventas/wsg/procesos-venta/registro-datos',
																	data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc_comprador_ignore: e.target[0].checked })}
																}).done(function(jsn){

																	uiModal.dimmer('hide');

																	uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

																});

															}
														}
													}
												]
											}
										]
									},
									{
										type: 'segment', // productos
										class: 'raised blue ' + ((!id) ? 'disabled': ''),
										content: [
											{
												type: 'divider',
												class: 'horizontal tiny',
												title: 'Productos',
												icon: 'dolly flatbed'
											},
											{
												type: 'form',
												submit: false,
												fields: [
													{
														type: 'select',
														id: 'selectProducto',
														name: 'ven_arc_prod__ven_prod_id',
														select: {
															autoBind: false,
															label:false,
															dataTextField: 'ven_prod_titulo',
															dataValueField: 'ven_prod_id',
															dataSource: {
																transport: {
																	read: {
																		url: '/ventas/wsg/procesos-venta/listado-datos'
																	},
																	parameterMap: function(options){
																		let params = JSON.stringify($.makeArray(options));
																		
																		options = {};
																		options.params = params;
																		options.table = 'Producto';
																		options.joins =  JSON.stringify({ articulo: true });
																		
																		return options;
																	}
																},
																serverFiltering: true,
																filter: { field: "ven_prod__edo_id", operator: "neq", value: 7},
																pageSize: 20,
																schema: {
																	model: {
																		id: 'ven_prod_id',
																		fields: {
																			ven_prod_titulo: { type: 'string' },
																			art_codigo: { type: 'string' },
																			ven_prod_talla: { type: 'string' }
																		}
																	}
																}
															},
															//template: "<b>#= art_codigo#</b> - #= ven_prod_titulo #",
															template: '<strong>#= art_codigo #</strong>: <span>#= ven_prod_titulo # # if(ven_prod_talla){ # - #= ven_prod_talla # # } #</span>',
															//valueTemplate: "<b>#= art_codigo#</b> - #= ven_prod_titulo #",
															valueTemplate: '<strong>#= art_codigo #</strong>: <span>#= ven_prod_titulo # # if(ven_prod_talla){ # - #= ven_prod_talla # # } #</span>',
															filter: 'contains',
															fillMode: 'flat',
															rounded: 'large',
															change: function(e){

																let uiModal = $("#ModalArchivo");
																let thisSelect = this;

																uiModal.dimmer('show');

																let value = (thisSelect.value()) ? thisSelect.value() : null;

																$.ajax({
																	method: 'post',
																	url: '/ventas/wsg/procesos-venta/registro-datos',
																	data: { table: 'ArchivoProducto', datos: JSON.stringify({ ven_arc_prod__ven_arc_id: id, ven_arc_prod__ven_prod_id: value })}
																}).done(function(jsn){

																	uiModal.dimmer('hide');

																	uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.archivo);
																	uiModal.find("#gridProductos").data("kendoGrid").dataSource.read();

																	thisSelect.value(-1);

																});
																
															}
														}
													},
													{
														type: 'divider'
													},
													{
														type: 'checkboxgroup',
														name: 'ven_arc_monto_aprox_ignore',
														checkboxgroup: {
															inputName: 'ven_arc_monto_aprox_ignore',
															items: [
																{ value: 1, label: 'Ocultar Monto Aprox.' }
															],
															change: function(e){

																let uiModal = $("#ModalArchivo");

																uiModal.dimmer('show');

																$.ajax({
																	method: 'post',
																	url: '/ventas/wsg/procesos-venta/registro-datos',
																	data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc_monto_aprox_ignore: e.target[0].checked })}
																}).done(function(jsn){

																	uiModal.dimmer('hide');

																	uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

																});

															}
														}
													}
												]
											},
											{
												type: 'divider'
											},
											{
												type: 'grid',
												id: 'gridProductos',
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
																options.table = 'ArchivoProducto';
																options.joins =  JSON.stringify({ producto: true});
																
																return options;
															}
														},
														serverFiltering: true,
														filter: [
															{ field: "ven_arc_prod__ven_arc_id", operator: "eq", value: id},
															{ field: "ven_arc_prod__edo_id", operator: "neq", value: 7},
														],
														schema: {
															model: {
																id: 'ven_arc_prod_id',
																fields: {
																	archivo: { type: 'number'}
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
																						
																						return options;
																					}
																				},
																				serverFiltering: true,
																				filter: [
																					{ field: "estado_actual", operator: "eq", value: dataItem.ven_arc_prod__edo_id},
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

																				let actions = [
																					{ template: '<span class="k-fab-item-text">Unir Arriba</span> <a class="ui '+ ( (dataItem.ven_arc_prod_unir == 1) ? 'purple' : 'grey') +' icon label"><i class="arrow up icon"></i></a>', click: function(){ UnirProductos(dataItem.ven_arc_prod_id, 1); } },
																					{ template: '<span class="k-fab-item-text">Sin Unir</span> <a class="ui '+ ( (dataItem.ven_arc_prod_unir == 0) ? 'purple' : 'grey') +' icon label"><i class="arrows alternate horizontal icon"></i></i></a>', click: function(){ UnirProductos(dataItem.ven_arc_prod_id, 0); } },
																					{ template: '<span class="k-fab-item-text">Unir Abajo</span> <a class="ui '+ ( (dataItem.ven_arc_prod_unir == 2) ? 'purple' : 'grey') +' icon label"><i class="arrow down icon"></i></i></a>', click: function(){ UnirProductos(dataItem.ven_arc_prod_id, 2); } }
																				];

																				await new Promise( resolve => {

																					if(items.length === 0){

																						resolve();

																					}

																					$.each(items, function(index, element){

																						switch(element.flu_acc__acc_id){
																							case '1':
																							case '2':
																								actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){ modalRegistroArchivoProducto(dataItem.ven_arc_prod_id) } });
																								break;
																							default:
																								actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																									
																									modalActualizarEstado({
																										data: { id: dataItem.ven_arc_prod_id, table: 'ArchivoProducto', estado: element.flu_acc_sig__edo_id},
																										kendogrid: $("#gridProductos").data('kendoGrid'),
																										success: function(response){

																											let uiModal = $("#ModalArchivo");

																											uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + id);
																										}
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

																			function UnirProductos(id, value){

																				let uiModal = $("#ModalArchivo");

																				uiModal.dimmer('show');

																				$.ajax({
																					method: 'post',
																					url: '/ventas/wsg/procesos-venta/registro-datos/',
																					data: { table: 'ArchivoProducto', datos: JSON.stringify({ ven_arc_prod_id: id, ven_arc_prod_unir: value })}
																				}).done(function(jsn){

																					uiModal.dimmer('hide');

																					uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.archivo);

																					uiModal.find("#gridProductos").data("kendoGrid").dataSource.read();

																				});
																			}

																		}
																	}]
																}
															]
														},
														{
															title: "",
															headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Productos Agregados</div>',
															headerAttributes: { style: "background: white; text-align: center; color: blue;"},
															columns: [
																{
																	field: "", title: 'Producto', width: 200, attributes:{ style: "text-align: center;" },
																	headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Producto</div>',
																	template: function(dataItem) {
																		
																		let titulo = dataItem.ven_arc_prod_titulo || dataItem.ven_prod_titulo || '';
																		let nombre = dataItem.ven_arc_prod_nombre || dataItem.ven_prod_nombre || '';
																		return titulo + '<br>' + nombre;
																	},
																	hidden: false, sortable: false, filterable: false, columnMenu: false
																},
																{
																	field: "", title: 'Precio', width: 100, attributes:{ style: "text-align: center;" },
																	headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Precio</div>',
																	template: function(dataItem) {
																		let unidad = dataItem.ven_arc_prod_unidad_precio || '';
																		let precio = dataItem.ven_arc_prod_precio || 0;

																		return unidad + '<br>' + precio;
																	},
																	hidden: false, sortable: false, filterable: false, columnMenu: false
																},
																{
																	field: "", title: 'Cantidad', width: 100, attributes:{ style: "text-align: center;" },
																	headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Cantidad</div>',
																	template: function(dataItem){
																		let unidad = dataItem.ven_arc_prod_unidad_cantidad || '';
																		let cantidad = dataItem.ven_arc_prod_cantidad || 0;
																		let detalle = dataItem.ven_arc_prod_detalle_cantidad || '';

																		return unidad + '<br>' + cantidad + '<br>' + detalle;
																	},
																	hidden: false, sortable: false, filterable: false, columnMenu: false
																},
																{
																	field: "ven_arc_prod_monto", title: 'Monto', width: 100, attributes:{ style: "text-align: center;" },
																	headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Monto</div>',
																	template: function(dataItem){
																		let unidad = dataItem.ven_arc_prod_unidad_monto || '';
																		let monto = dataItem.ven_arc_prod_monto || 0;

																		return unidad + '<br>' + monto;
																	},
																	hidden: false, sortable: false, filterable: false, columnMenu: false
																}
															]
															
														}
													],
													scrollable: {
														endless :true
													}
												}
											},
										]
									},
									{
										type: 'segment', // dirección
										class: 'raised blue ' + ((!id) ? 'disabled': ''),
										content: [
											{
												type: 'form',
												submit: false,
												fields: [
													{
														type: 'divider',
														class: 'horizontal tiny',
														title: 'Dirección Recojo',
														icon: 'location arrow'
													},
													{
														type: 'fields',
														count: 'two',
														fields: [
															{
																type: 'select',
																id: 'selectDireccion',
																name: 'ven_arc__ven_dir_id',
																field: {
																	wide: 'fourteen'
																},
																select: {
																	autoBind: false,
																	label:false,
																	dataTextField: 'ven_dir_descripcion',
																	dataValueField: 'ven_dir_id',
																	dataSource: {
																		transport: {
																			read: {
																				url: '/ventas/wsg/procesos-venta/listado-datos'
																			},
																			parameterMap: function(options){
																				let params = JSON.stringify($.makeArray(options));
																				
																				options = {};
																				options.params = params;
																				options.table = 'Direccion';
																				
																				return options;
																			}
																		},
																		serverFiltering: true,
																		filter: { field: "ven_dir__edo_id", operator: "neq", value: 7},
																		pageSize: 20,
																		schema: {
																			model: {
																				id: 'ven_dir_id',
																				fields: {
																					ven_dir_descripcion: { type: 'string' }
																				}
																			}
																		}
																	},
																	filter: 'contains',
																	fillMode: 'flat',
																	rounded: 'large',
																	change: function(e){

																		let uiModal = $("#ModalArchivo");

																		uiModal.dimmer('show');

																		let value = (this.value()) ? this.value() : null;

																		$.ajax({
																			method: 'post',
																			url: '/ventas/wsg/procesos-venta/registro-datos',
																			data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc__ven_dir_id: value })}
																		}).done(function(jsn){

																			uiModal.dimmer('hide');

																			uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

																		});
																		
																	}
																}
															},
															{
																type: 'button',
																id: 'btnEditarDireccion',
																class: 'teal',
																icon: 'edit',
																field: {
																	wide: 'two'
																},
																button: {
																	onclick: function(e){

																		modalRegistroArchivoDireccion(id);

																	}

																}

															}
															
														]
													},
													{
														type: 'divider'
													},
													{
														type: 'checkboxgroup',
														name: 'ven_arc_direccion_recojo_ignore',
														checkboxgroup: {
															inputName: 'ven_arc_direccion_recojo_ignore',
															items: [
																{ value: 1, label: 'Ocultar Dirección Recojo' }
															],
															change: function(e){

																let uiModal = $("#ModalArchivo");

																uiModal.dimmer('show');

																$.ajax({
																	method: 'post',
																	url: '/ventas/wsg/procesos-venta/registro-datos',
																	data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc_direccion_recojo_ignore: e.target[0].checked })}
																}).done(function(jsn){

																	uiModal.dimmer('hide');

																	uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

																});

															}
														}
													}
												]
											}
										]
									},
									{
										type: 'segment', // empaque
										class: 'raised blue ' + ((!id) ? 'disabled': ''),
										content: [
											{
												type: 'form',
												submit: false,
												fields: [
													{
														type: 'divider',
														class: 'horizontal tiny',
														title: 'Empaque',
														icon: 'truck packing'
													},
													{
														type: 'fields',
														count: 'two',
														fields: [
															{
																type: 'select',
																id: 'selectEmpaque',
																name: 'ven_arc__ven_epq_id',
																field: {
																	wide: 'fourteen'
																},
																select: {
																	autoBind: false,
																	label:false,
																	dataTextField: 'ven_epq_descripcion',
																	dataValueField: 'ven_epq_id',
																	dataSource: {
																		transport: {
																			read: {
																				url: '/ventas/wsg/procesos-venta/listado-datos'
																			},
																			parameterMap: function(options){
																				let params = JSON.stringify($.makeArray(options));
																				
																				options = {};
																				options.params = params;
																				options.table = 'Empaque';
																				
																				return options;
																			}
																		},
																		serverFiltering: true,
																		filter: { field: "ven_epq__edo_id", operator: "neq", value: 7},
																		pageSize: 20,
																		schema: {
																			model: {
																				id: 'ven_epq_id',
																				fields: {
																					ven_epq_descripcion: { type: 'string' }
																				}
																			}
																		}
																	},
																	filter: 'contains',
																	fillMode: 'flat',
																	rounded: 'large',
																	change: function(e){

																		let uiModal = $("#ModalArchivo");

																		uiModal.dimmer('show');

																		let value = (this.value()) ? this.value() : null;

																		$.ajax({
																			method: 'post',
																			url: '/ventas/wsg/procesos-venta/registro-datos',
																			data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc__ven_epq_id: value })}
																		}).done(function(jsn){

																			uiModal.dimmer('hide');

																			uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

																		});
																		
																	}
																}
															},
															{
																type: 'button',
																id: 'btnEditarEmpaque',
																class: 'teal',
																icon: 'edit',
																field: {
																	wide: 'two'
																},
																button: {
																	onclick: function(e){

																		modalRegistroArchivoEmpaque(id);
																		
																	}

																}

															}
															
														]
													},
													{
														type: 'divider'
													},
													{
														type: 'checkboxgroup',
														name: 'ven_arc_empaque_ignore',
														checkboxgroup: {
															inputName: 'ven_arc_empaque_ignore',
															items: [
																{ value: 1, label: 'Ocultar Empaque' }
															],
															change: function(e){

																let uiModal = $("#ModalArchivo");

																uiModal.dimmer('show');

																$.ajax({
																	method: 'post',
																	url: '/ventas/wsg/procesos-venta/registro-datos',
																	data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc_empaque_ignore: e.target[0].checked })}
																}).done(function(jsn){

																	uiModal.dimmer('hide');

																	uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

																});

															}
														}
													}
												]
											}
										]
									},
									{
										type: 'segment', // calidad y peso
										class: 'raised blue ' + ((!id) ? 'disabled': ''),
										content: [
											{
												type: 'divider',
												class: 'horizontal tiny',
												title: 'Calidad y Peso',
												icon: 'balance scale'
											},
											{
												type: 'checkboxgroup',
												name: 'ven_arc_calidad_peso_ignore',
												checkboxgroup: {
													inputName: 'ven_arc_calidad_peso_ignore',
													items: [
														{ value: 1, label: 'Ocultar Calidad y Peso' }
													],
													change: function(e){

														let uiModal = $("#ModalArchivo");

														uiModal.dimmer('show');

														$.ajax({
															method: 'post',
															url: '/ventas/wsg/procesos-venta/registro-datos',
															data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc_calidad_peso_ignore: e.target[0].checked })}
														}).done(function(jsn){

															uiModal.dimmer('hide');

															uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

														});

													}
												}
											},
											{
												type: 'divider',
											},
											{
												type: 'form',
												id: 'formCalidadPeso',
												fields: [
													{
														type: 'hidden',
														name: 'ven_arc_id',
														validation: {
															rules: [
																{ type: 'integer' }
															]
														}
													},
													{
														type: 'textarea',
														id: 'textareaCalidadPeso',
														name: 'ven_arc_calidad_peso',
														textarea: {
															placeholder: 'Texto aqui',
															rows: 5,
															fillMode: 'outline',
															label: {
																content: 'Calidad y Peso - Descripción'
															}
														},
														validation: {
															optional: true,
															rules: [
																{ type: 'empty' }
															]
														}
													}
												],
												formValidation:{
													closeModal: false,
													clearFields: false,
													ajax:{
														url:'/ventas/wsg/procesos-venta/registro-datos',
														data: { table: 'Archivo' },
														success: function(jsn){

															let uiModal = $("#ModalArchivo");

															uiModal.dimmer('hide');

															uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

														}
													}
												}
											}
										]
									},
									{
										type: 'segment', // cuenta
										class: 'raised blue ' + ((!id) ? 'disabled': ''),
										content: [
											{
												type: 'divider',
												class: 'horizontal tiny',
												title: 'Condiciones de Pago',
												icon: 'money check'
											},
											{
												type: 'form',
												submit: false,
												fields: [
													{
														type: 'fields',
														count: 'two',
														fields: [
															{
																type: 'select',
																id: 'selectDetalle',
																name: 'ven_arc__ven_det_id',
																field: {
																	wide: 'fourteen'
																},
																select: {
																	autoBind: false,
																	label:{
																		content: 'Detalle'
																	},
																	dataTextField: 'ven_det_descripcion',
																	dataValueField: 'ven_det_id',
																	dataSource: {
																		transport: {
																			read: {
																				url: '/ventas/wsg/procesos-venta/listado-datos'
																			},
																			parameterMap: function(options){
																				let params = JSON.stringify($.makeArray(options));
																				
																				options = {};
																				options.params = params;
																				options.table = 'Detalle';
																				
																				return options;
																			}
																		},
																		serverFiltering: true,
																		filter: { field: "ven_det__edo_id", operator: "neq", value: 7},
																		pageSize: 20,
																		schema: {
																			model: {
																				id: 'ven_det_id',
																				fields: {
																					ven_det_descripcion: { type: 'string' }
																				}
																			}
																		}
																	},
																	filter: 'contains',
																	fillMode: 'flat',
																	rounded: 'large',
																	change: function(e){

																		let uiModal = $("#ModalArchivo");
																		let thisSelect = this;

																		uiModal.dimmer('show');

																		let value = (thisSelect.value()) ? thisSelect.value() : null;

																		$.ajax({
																			method: 'post',
																			url: '/ventas/wsg/procesos-venta/registro-datos',
																			data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc__ven_det_id: value })}
																		}).done(function(jsn){

																			uiModal.dimmer('hide');

																			uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

																		});
																		
																	}
																}
															},
															{
																type: 'button',
																id: 'btnEditarDetalle',
																class: 'teal',
																label: true,
																icon: 'edit',
																field: {
																	wide: 'two'
																},
																button: {
																	onclick: function(e){

																		modalRegistroArchivoDetalle(id);

																	}

																}
																
															}

														]
													},
													{
														type: 'divider'
													},
													{
														type: 'fields',
														count: 'two',
														fields: [
															{
																type: 'select',
																id: 'selectCuenta',
																name: 'ven_arc__ven_cuent_id',
																field: {
																	wide: 'fourteen'
																},
																select: {
																	autoBind: false,
																	label:{
																		content: 'Cuenta'
																	},
																	enable: (id) ? true : false,
																	dataTextField: 'ven_cuent_banco_nombre',
																	dataValueField: 'ven_cuent_id',
																	dataSource: {
																		transport: {
																			read: {
																				url: '/ventas/wsg/procesos-venta/listado-datos'
																			},
																			parameterMap: function(options){
																				let params = JSON.stringify($.makeArray(options));
																				
																				options = {};
																				options.params = params;
																				options.table = 'Cuenta';
																				
																				return options;
																			}
																		},
																		serverFiltering: true,
																		filter: { field: "ven_cuent__edo_id", operator: "neq", value: 7},
																		pageSize: 20,
																		schema: {
																			model: {
																				id: 'ven_cuent_id',
																				fields: {
																					ven_cuent_banco_nombre: { type: 'string' }
																				}
																			}
																		}
																	},
																	filter: 'contains',
																	fillMode: 'flat',
																	rounded: 'large',
																	change: function(e){

																		let uiModal = $("#ModalArchivo");
																		let thisSelect = this;

																		uiModal.dimmer('show');

																		let value = (thisSelect.value()) ? thisSelect.value() : null;

																		$.ajax({
																			method: 'post',
																			url: '/ventas/wsg/procesos-venta/registro-datos',
																			data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc__ven_cuent_id: value })}
																		}).done(function(jsn){

																			uiModal.dimmer('hide');

																			uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

																		});
																		
																	}
																}
															},
															{
																type: 'button',
																id: 'btnEditarCuenta',
																class: 'teal',
																icon: 'edit',
																label: true,
																field: {
																	wide: 'two'
																},
																button: {
																	onclick: function(e){

																		modalRegistroArchivoCuenta(id);

																	}
																}
															}

														]
													}
												]
											},
											{
												type: 'divider',
												class: 'horizontal mini',
												title: 'Observación'
											},
											{
												type: 'checkboxgroup',
												name: 'ven_arc_pago_observacion_ignore',
												checkboxgroup: {
													inputName: 'ven_arc_pago_observacion_ignore',
													items: [
														{ value: 1, label: 'Ocultar Observación' }
													],
													change: function(e){

														let uiModal = $("#ModalArchivo");

														uiModal.dimmer('show');

														$.ajax({
															method: 'post',
															url: '/ventas/wsg/procesos-venta/registro-datos',
															data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc_pago_observacion_ignore: e.target[0].checked })}
														}).done(function(jsn){

															uiModal.dimmer('hide');

															uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

														});

													}
												}
											},
											{
												type: 'divider',
											},
											{
												type: 'form',
												id: 'formPagoObservacion',
												fields: [
													{
														type: 'hidden',
														name: 'ven_arc_id',
														validation: {
															rules: [
																{ type: 'integer' }
															]
														}
													},
													{
														type: 'textarea',
														id: 'textareaPagoObservacion',
														name: 'ven_arc_pago_observacion',
														textarea: {
															placeholder: 'Texto aqui',
															rows: 3,
															fillMode: 'outline',
															label: {
																content: 'Observación'
															}
														},
														validation: {
															optional: true,
															rules: [
																{ type: 'empty' }
															]
														}
													}
												],
												formValidation:{
													closeModal: false,
													clearFields: false,
													ajax:{
														url:'/ventas/wsg/procesos-venta/registro-datos',
														data: { table: 'Archivo' },
														success: function(jsn){

															let uiModal = $("#ModalArchivo");

															uiModal.dimmer('hide');

															uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

														}
													}
												}
											}
										]
									},
									{
										type: 'segment', // documentos
										class: 'raised blue ' + ((!id) ? 'disabled': ''),
										content: [
											{
												type: 'divider',
												class: 'horizontal tiny',
												title: 'Documentos',
												icon: 'file alternate outline'
											},
											{
												type: 'form',
												submit: false,
												fields: [
													{
														type: 'select',
														id: 'selectDocumentos',
														name: 'ven_arc_doc_id',
														select: {
															autoBind: false,
															label: false,
															dataTextField: 'ven_doc_descripcion',
															dataValueField: 'ven_doc_id',
															dataSource: {
																transport: {
																	read: {
																		url: '/ventas/wsg/procesos-venta/listado-datos'
																	},
																	parameterMap: function(options){
																		let params = JSON.stringify($.makeArray(options));
																		
																		options = {};
																		options.params = params;
																		options.table = 'Documento';
																		
																		return options;
																	}
																},
																serverFiltering: true,
																filter: { field: "ven_doc__edo_id", operator: "neq", value: 7},
																pageSize: 20,
																schema: {
																	model: {
																		id: 'ven_doc_id',
																		fields: {
																			ven_doc_descripcion: { type: 'string' }
																		}
																	}
																}
															},
															filter: 'contains',
															fillMode: 'flat',
															rounded: 'large',
															change: function(e){

																let uiModal = $("#ModalArchivo");
																let thisSelect = this;

																uiModal.dimmer('show');

																let value = (thisSelect.value()) ? thisSelect.value() : null;

																$.ajax({
																	method: 'post',
																	url: '/ventas/wsg/procesos-venta/registro-datos',
																	data: { table: 'ArchivoDocumento', datos: JSON.stringify({ ven_arc_doc__ven_arc_id: id, ven_arc_doc__ven_doc_id: value })}
																}).done(function(jsn){

																	uiModal.dimmer('hide');

																	uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.archivo);
																	uiModal.find("#gridDocumentos").data("kendoGrid").dataSource.read();

																	thisSelect.value(-1);

																});
																
															}
														}
													}
												]
											},
											{
												type: 'divider'
											},
											{
												type: 'grid',
												id: 'gridDocumentos',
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
																options.table = 'ArchivoDocumento';
																options.joins = JSON.stringify({ documento: true });
																
																return options;
															}
														},
														serverFiltering: true,
														filter: [
															{ field: "ven_arc_doc__ven_arc_id", operator: "eq", value: id},
															{ field: "ven_arc_doc__edo_id", operator: "neq", value: 7}
														],
														pageSize: 50,
														schema: {
															model: {
																id: 'ven_arc_doc_id',
																fields: {}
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
																						
																						return options;
																					}
																				},
																				serverFiltering: true,
																				filter: [
																					{ field: "estado_actual", operator: "eq", value: dataItem.ven_arc_doc__edo_id},
																					{ field: "accion", operator: "contains", value: 3}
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
																							default:
																								actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																									
																									modalActualizarEstado({
																										data: { id: dataItem.ven_arc_doc_id, table: 'ArchivoDocumento', estado: element.flu_acc_sig__edo_id},
																										kendogrid: $("#gridDocumentos").data('kendoGrid'),
																										success: function(response){

																											let uiModal = $("#ModalArchivo");

																											uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + id);
																										}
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
															headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Documentos Agregados</div>',
															headerAttributes: { style: "background: white; text-align: center; color: blue;"},
															columns: [
																{
																	field: "ven_arc_doc_descripcion", title: 'Documento', width: 300, attributes:{ style: "white-space:nowrap; overflow: hidden; text-overflow: ellipsis;"},
																	headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Documento</div>',
																	template: function(dataItem){
																		let documento = dataItem.ven_arc_doc_descripcion || dataItem.ven_doc_descripcion || '------------';

																		return documento;

																	},
																	hidden: false, sortable: false, filterable: false, columnMenu: false
																}
															]
															
														}
													],
													scrollable: {
														endless: true
													}
													
												}
											},
										]
									},
									{
										type: 'segment', // documentos observacion
										class: 'raised blue ' + ((!id) ? 'disabled': ''),
										content: [
											{
												type: 'divider',
												class: 'horizontal tiny',
												title: 'Documentos Observación',
												icon: 'list alternate outline'
											},
											{
												type: 'checkboxgroup',
												name: 'ven_arc_documento_observacion_ignore',
												checkboxgroup: {
													inputName: 'ven_arc_documento_observacion_ignore',
													items: [
														{ value: 1, label: 'Ocultar Documentos Observacion' }
													],
													change: function(e){

														let uiModal = $("#ModalArchivo");

														uiModal.dimmer('show');

														$.ajax({
															method: 'post',
															url: '/ventas/wsg/procesos-venta/registro-datos',
															data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc_documento_observacion_ignore: e.target[0].checked })}
														}).done(function(jsn){

															uiModal.dimmer('hide');

															uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

														});

													}
												}
											},
											{
												type: 'divider',
											},
											{
												type: 'form',
												id: 'formDocumentoObservacion',
												fields: [
													{
														type: 'hidden',
														name: 'ven_arc_id',
														validation: {
															rules: [
																{ type: 'integer' }
															]
														}
													},
													{
														type: 'textarea',
														id: 'textareaDocumentoObservacion',
														name: 'ven_arc_documento_observacion',
														textarea: {
															placeholder: 'Texto aqui',
															rows: 5,
															fillMode: 'outline',
															label: {
																content: 'Documento Observación - Descripción'
															}
														},
														validation: {
															optional: true,
															rules: [
																{ type: 'empty' }
															]
														}
													}
												],
												formValidation:{
													closeModal: false,
													clearFields: false,
													ajax:{
														url:'/ventas/wsg/procesos-venta/registro-datos',
														data: { table: 'Archivo' },
														success: function(jsn){

															let uiModal = $("#ModalArchivo");

															uiModal.dimmer('hide');

															uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

														}
													}
												}
											}
										]
									},
									{
										type: 'segment', // inspección
										class: 'raised blue ' + ((!id) ? 'disabled': ''),
										content: [
											{
												type: 'divider',
												class: 'horizontal tiny',
												title: 'Inspección',
												icon: 'clone outline'
											},
											{
												type: 'checkboxgroup',
												name: 'ven_arc_inspeccion_ignore',
												checkboxgroup: {
													inputName: 'ven_arc_inspeccion_ignore',
													items: [
														{ value: 1, label: 'Ocultar Inspección' }
													],
													change: function(e){

														let uiModal = $("#ModalArchivo");

														uiModal.dimmer('show');

														$.ajax({
															method: 'post',
															url: '/ventas/wsg/procesos-venta/registro-datos',
															data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc_inspeccion_ignore: e.target[0].checked })}
														}).done(function(jsn){

															uiModal.dimmer('hide');

															uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

														});

													}
												}
											},
											{
												type: 'divider',
											},
											{
												type: 'form',
												id: 'formInspeccion',
												fields: [
													{
														type: 'hidden',
														name: 'ven_arc_id',
														validation: {
															rules: [
																{ type: 'integer' }
															]
														}
													},
													{
														type: 'textarea',
														id: 'textareaInspeccion',
														name: 'ven_arc_inspeccion',
														textarea: {
															placeholder: 'Texto aqui',
															rows: 5,
															fillMode: 'outline',
															label: {
																content: 'Inspección - Descripción'
															}
														},
														validation: {
															rules: [
																{ type: 'empty' }
															]
														}
													}
												],
												formValidation:{
													closeModal: false,
													clearFields: false,
													ajax:{
														url:'/ventas/wsg/procesos-venta/registro-datos',
														data: { table: 'Archivo' },
														success: function(jsn){

															let uiModal = $("#ModalArchivo");

															uiModal.dimmer('hide');

															uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

														}
													}
												}
											}
										]
									},
									{
										type: 'segment', // condicion adicional
										class: 'raised blue ' + ((!id) ? 'disabled': ''),
										content: [
											{
												type: 'divider',
												class: 'horizontal tiny',
												title: 'Condición Adicional',
												icon: 'tasks	'
											},
											{
												type: 'form',
												submit: false,
												fields: [
													{
														type: 'select',
														id: 'selectCondicionAdicional',
														name: 'ven_arc_cond_adc_id',
														select: {
															autoBind: false,
															label: false,
															dataTextField: 'ven_cond_adc_descripcion_truncado',
															dataValueField: 'ven_cond_adc_id',
															dataSource: {
																transport: {
																	read: {
																		url: '/ventas/wsg/procesos-venta/listado-datos'
																	},
																	parameterMap: function(options){
																		let params = JSON.stringify($.makeArray(options));
																		
																		options = {};
																		options.params = params;
																		options.table = 'CondicionAdicional';
																		
																		return options;
																	}
																},
																serverFiltering: true,
																filter: { field: "ven_cond_adc__edo_id", operator: "neq", value: 7},
																pageSize: 20,
																schema: {
																	model: {
																		id: 'ven_cond_adc_id',
																		fields: {
																			ven_cond_adc_descripcion_truncado: { type: 'string' }
																		}
																	}
																}
															},
															filter: 'contains',
															fillMode: 'flat',
															rounded: 'large',
															change: function(e){

																let uiModal = $("#ModalArchivo");
																let thisSelect = this;

																uiModal.dimmer('show');

																let value = (thisSelect.value()) ? thisSelect.value() : null;

																$.ajax({
																	method: 'post',
																	url: '/ventas/wsg/procesos-venta/registro-datos',
																	data: { table: 'ArchivoCondicionAdicional', datos: JSON.stringify({ ven_arc_cond_adc__ven_arc_id: id, ven_arc_cond_adc__ven_cond_adc_id: value })}
																}).done(function(jsn){

																	uiModal.dimmer('hide');

																	uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.archivo);
																	uiModal.find("#gridCondicionAdicional").data("kendoGrid").dataSource.read();

																	thisSelect.value(-1);

																});
															}
														}
													}
												]
											},
											{
												type: 'divider'
											},
											{
												type: 'grid',
												id: 'gridCondicionAdicional',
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
																options.table = 'ArchivoCondicionAdicional';
																options.joins = JSON.stringify({ condicion_adicional : true });
																
																return options;
															}
														},
														serverFiltering: true,
														filter: [
															{ field: "ven_arc_cond_adc__ven_arc_id", operator: "eq", value: id},
															{ field: "ven_arc_cond_adc__edo_id", operator: "neq", value: 7}
														],
														pageSize: 50,
														schema: {
															model: {
																id: 'ven_arc_cond_adc_id',
																fields: {}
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
																						
																						return options;
																					}
																				},
																				serverFiltering: true,
																				filter: [
																					{ field: "estado_actual", operator: "eq", value: dataItem.ven_arc_cond_adc__edo_id},
																					{ field: "accion", operator: "contains", value: 3}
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
																							default:
																								actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																									
																									modalActualizarEstado({
																										data: { id: dataItem.ven_arc_cond_adc_id, table: 'ArchivoCondicionAdicional', estado: element.flu_acc_sig__edo_id},
																										kendogrid: $("#gridCondicionAdicional").data('kendoGrid'),
																										success: function(response){

																											let uiModal = $("#ModalArchivo");

																											uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + id);
																										}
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
															headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Condiciones Adicionales Agregados</div>',
															headerAttributes: { style: "background: white; text-align: center; color: blue;"},
															columns: [
																{
																	field: "ven_arc_cond_adc_descripcion", title: 'Condición Adicional', width: 300, attributes:{ style: "white-space:nowrap; overflow: hidden; text-overflow: ellipsis;"},
																	headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Condición Adicional</div>',
																	template: function(dataItem){
																		let condicionAdicional = dataItem.ven_arc_cond_adc_descripcion || dataItem.ven_cond_adc_descripcion || '------------';

																		return condicionAdicional;

																	},
																	hidden: false, sortable: false, filterable: false, columnMenu: false
																}
															]
															
														}
													],
													scrollable: {
														endless: true
													}
													
												}
											},
										]
									},
									{
										type: 'segment', // condicion especial
										class: 'raised blue ' + ((!id) ? 'disabled': ''),
										content: [
											{
												type: 'divider',
												class: 'horizontal tiny',
												title: 'Condición Especial',
												icon: 'tasks'
											},
											{
												type: 'form',
												submit: false,
												fields: [
													{
														type: 'select',
														id: 'selectCondicionEspecial',
														name: 'ven_arc_cond_esp_id',
														select: {
															autoBind: false,
															label: false,
															dataTextField: 'ven_cond_esp_descripcion_truncado',
															dataValueField: 'ven_cond_esp_id',
															dataSource: {
																transport: {
																	read: {
																		url: '/ventas/wsg/procesos-venta/listado-datos'
																	},
																	parameterMap: function(options){
																		let params = JSON.stringify($.makeArray(options));
																		
																		options = {};
																		options.params = params;
																		options.table = 'CondicionEspecial';
																		
																		return options;
																	}
																},
																serverFiltering: true,
																filter: { field: "ven_cond_esp__edo_id", operator: "neq", value: 7},
																pageSize: 20,
																schema: {
																	model: {
																		id: 'ven_cond_esp_id',
																		fields: {
																			ven_cond_esp_descripcion_truncado: { type: 'string' }
																		}
																	}
																}
															},
															filter: 'contains',
															fillMode: 'flat',
															rounded: 'large',
															change: function(e){

																let uiModal = $("#ModalArchivo");
																let thisSelect = this;

																uiModal.dimmer('show');

																let value = (thisSelect.value()) ? thisSelect.value() : null;

																$.ajax({
																	method: 'post',
																	url: '/ventas/wsg/procesos-venta/registro-datos',
																	data: { table: 'ArchivoCondicionEspecial', datos: JSON.stringify({ ven_arc_cond_esp__ven_arc_id: id, ven_arc_cond_esp__ven_cond_esp_id: value })}
																}).done(function(jsn){

																	uiModal.dimmer('hide');

																	uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.archivo);
																	uiModal.find("#gridCondicionEspecial").data("kendoGrid").dataSource.read();

																	thisSelect.value(-1);

																});
																
															}
														}
													}
												]
											},
											{
												type: 'divider'
											},
											{
												type: 'checkboxgroup',
												name: 'ven_arc_condicion_especial_ignore',
												checkboxgroup: {
													inputName: 'ven_arc_condicion_especial_ignore',
													items: [
														{ value: 1, label: 'Ocultar Condición Especial' }
													],
													change: function(e){

														let uiModal = $("#ModalArchivo");

														uiModal.dimmer('show');

														$.ajax({
															method: 'post',
															url: '/ventas/wsg/procesos-venta/registro-datos',
															data: { table: 'Archivo', datos: JSON.stringify({ ven_arc_id: id, ven_arc_condicion_especial_ignore: e.target[0].checked })}
														}).done(function(jsn){

															uiModal.dimmer('hide');

															uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

														});

													}
												}
											},
											{
												type: 'divider'
											},
											{
												type: 'grid',
												id: 'gridCondicionEspecial',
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
																options.table = 'ArchivoCondicionEspecial';
																options.joins = JSON.stringify({ condicion_especial: true });
																
																return options;
															}
														},
														serverFiltering: true,
														filter: [
															{ field: "ven_arc_cond_esp__ven_arc_id", operator: "eq", value: id},
															{ field: "ven_arc_cond_esp__edo_id", operator: "neq", value: 7},
														],
														pageSize: 50,
														schema: {
															model: {
																id: 'ven_arc_cond_esp_id',
																fields: {}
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
																						
																						return options;
																					}
																				},
																				serverFiltering: true,
																				filter: [
																					{ field: "estado_actual", operator: "eq", value: dataItem.ven_arc_cond_esp__edo_id},
																					{ field: "accion", operator: "contains", value: 3}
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
																							default:
																								actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																									
																									modalActualizarEstado({
																										data: { id: dataItem.ven_arc_cond_esp_id, table: 'ArchivoCondicionEspecial', estado: element.flu_acc_sig__edo_id},
																										kendogrid: $("#gridCondicionEspecial").data('kendoGrid'),
																										success: function(response){

																											let uiModal = $("#ModalArchivo");

																											uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + id);
																										}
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
															headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Condiciones Especiales Agregados</div>',
															headerAttributes: { style: "background: white; text-align: center; color: blue;"},
															columns: [
																{
																	field: "ven_arc_cond_esp_descripcion", title: 'Condición Especial', width: 300, attributes:{ style: "white-space:nowrap; overflow: hidden; text-overflow: ellipsis;"},
																	headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Condición Especial</div>',
																	template: function(dataItem){
																		let condicionEspecial = dataItem.ven_arc_cond_esp_descripcion || dataItem.ven_cond_esp_descripcion || '------------';

																		return condicionEspecial;

																	},
																	hidden: false, sortable: false, filterable: false, columnMenu: false
																}
															]
															
														}
													]
													,scrollable: {
														endless: true
													}
												}
											},
										]
									},

								]
							},
							{
								type: 'segment',
								class: 'vertically fitted ' + ((!id) ? 'disabled': ''),
								content: [
									{
										type: 'pdfviewer',
										id: 'viewerPdfView',
										pdfviewer: {
											toolbar: {
												items: ["spacer", { type: "button", icon: 'download', click: function () {
													
													let uiModal = $("#ModalArchivo");

													toastDescarga(id, 'Archivo', uiModal); 

													}
												}]
											},
											width: '100%',
											height: '100%'
										}
									}

								]
							}

						]
					}

                ],
				onShow: function(){

					let dimmerArchivo = $(this).dimmer({
						dimmerName: 'dimmerArchivo',
						variation: 'inverted',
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

					$(this).find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + id);

				},
				onHide: function(){

					$(this).find("#dateFechaArchivo").data('kendoDatePicker').destroy();
					$(this).find("#radioGroupIdioma").data('kendoRadioGroup').destroy();
					$(this).find("#selectPuertoOrigen").data('kendoDropDownList').destroy();
					$(this).find("#selectPuertoDescarga").data('kendoDropDownList').destroy();
					$(this).find("#dateFechaEnvio").data('kendoDatePicker').destroy();
					$(this).find("#selectCondicionEmbarque").data('kendoDropDownList').destroy();

					$(this).find("#selectVendedor").data('kendoDropDownList').destroy();

					$(this).find("#selectComprador").data('kendoDropDownList').destroy();

					$(this).find("#selectDireccion").data('kendoDropDownList').destroy();

					$(this).find("#selectEmpaque").data('kendoDropDownList').destroy();

					$(this).find("#selectProducto").data('kendoDropDownList').destroy();
					$(this).find("#gridProductos").data('kendoGrid').destroy();

					$(this).find("#selectDetalle").data('kendoDropDownList').destroy();
					$(this).find("#selectCuenta").data('kendoDropDownList').destroy();

					$(this).find("#selectDocumentos").data('kendoDropDownList').destroy();
					$(this).find("#gridDocumentos").data('kendoGrid').destroy();

					$(this).find("#textareaDocumentoObservacion").data('kendoTextArea').destroy();

					$(this).find("#textareaInspeccion").data('kendoTextArea').destroy();

					$(this).find("#selectCondicionAdicional").data('kendoDropDownList').destroy();
					$(this).find("#gridCondicionAdicional").data('kendoGrid').destroy();

					$(this).find("#selectCondicionEspecial").data('kendoDropDownList').destroy();
					$(this).find("#gridCondicionEspecial").data('kendoGrid').destroy();

					$(this).find("#viewerPdfView").data("kendoPDFViewer").destroy();

				},
				onHidden: function(){

					$(this).remove();

				}
            },
			data:{
				identificador: id,
				ajax: {
					url: '/ventas/wsg/procesos-venta/seleccionar-datos',
					data: { 
						table: 'Archivo', 
						id : id, 
						joins: JSON.stringify({
							cuenta: true, 
							detalle: true, 
							puerto_origen: true, 
							puerto_destino: true, 
							incotermino: true, 
							empresa_vendedor: true, 
							empresa_comprador: true,
							direccion: true,
							empaque: true
						})
					}
				}
			}
        });


	}

	function modalRegistroArchivoVendedor(id){

		let modalArchivoVendedor = modalRegistro({
            modal: {
				id: 'modalArchivoVendedor',
                title: {
                    icon: 'user',
                    content: 'Registro Vendedor'
                },
				blurring: true,
				closable: true,
				classContent: 'scrolling',
				allowMultiple: true,
                content: [
                    {
						type: 'form',
						id: 'formRegistroArchivoVendedor',
						fields: [
							{
								type: 'hidden',
								name: 'ven_arc_id',
								validation: {
									optional: true,
									rules: [
										{ type: 'integer' }
									]
								}
							},
							{
								type: 'text',
								label: 'Vendedor - Nombre',
								name: 'ven_arc_vendedor_nombre',
								validation: {
									optional: true,
									rules: [
										{ type: 'empty' }
									]
								}

							},
							{
								type: 'fields',
								count: 'two',
								fields: [
									{
										type: 'text',
										label: 'Vendedor - Tipo Identificación',
										name: 'ven_arc_vendedor_tipo_identificacion',
										validation: {
											optional: true,
											rules: [
												{ type: 'empty' }
											]
										}

									},
									{
										type: 'text',
										label: 'Vendedor - Número Identificación',
										name: 'ven_arc_vendedor_numero_identificacion',
										validation: {
											optional: true,
											rules: [
												{ type: 'empty' }
											]
										}

									}
								]
							},
							{
								type: 'fields',
								count: 'two',
								fields: [
									{
										type: 'text',
										label: 'Vendedor - Dirección',
										name: 'ven_arc_vendedor_direccion',
										validation: {
											optional: true,
											rules: [
												{ type: 'empty' }
											]
										}

									},
									{
										type: 'text',
										label: 'Vendedor - Telefono',
										name: 'ven_arc_vendedor_telefono',
										validation: {
											optional: true,
											rules: [
												{ type: 'empty' }
											]
										}

									}
								]
							},
							{
								type: 'text',
								label: 'Vendedor - Correo',
								name: 'ven_arc_vendedor_correo',
								validation: {
									optional: true,
									rules: [
										{ type: 'empty' },
										{ type: 'email' }
									]
								}

							},
							{
								type: 'fields',
								count: 'two',
								fields: [
									{
										type: 'text',
										label: 'Vendedor - Segundo Contacto',
										name: 'ven_arc_vendedor_segundo_contacto',
										validation: {
											optional: true,
											rules: [
												{ type: 'empty' }
											]
										}

									},
									{
										type: 'text',
										label: 'Vendedor - Segundo Correo',
										name: 'ven_arc_vendedor_segundo_correo',
										validation: {
											optional: true,
											rules: [
												{ type: 'empty' },
												{ type: 'email' }
											]
										}

									}
								]
							},
							{
								type: 'fields',
								count: 'two',
								fields: [
									{
										type: 'text',
										label: 'Vendedor - PO-UC',
										name: 'ven_arc_vendedor_po_uc',
										validation: {
											optional: true,
											rules: [
												{ type: 'empty' }
											]
										}

									},
									{
										type: 'text',
										label: 'Vendedor - Código Postal',
										name: 'ven_arc_vendedor_codigo_postal',
										validation: {
											optional: true,
											rules: [
												{ type: 'empty' }
											]
										}

									}
								]
							}
						],
						formValidation:{
							closeModal: true,
							clearFields: false,
							ajax:{
								url:'/ventas/wsg/procesos-venta/registro-datos',
								data: { table: 'Archivo' },
								success: function(jsn){

									let uiModal = $("#ModalArchivo");

									uiModal.dimmer('hide');

									uiModal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

								}
							}
						},
					}
                ],
				onShow: function(){

					let dimmerArchivoVendedor = $(this).dimmer({
						dimmerName: 'dimmerArchivoVendedor',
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
					url: '/ventas/wsg/procesos-venta/seleccionar-datos',
					data: { table: 'Archivo', id : id, joins: JSON.stringify({ empresa_vendedor: true })},
					success: function(jsn){

						jsn.datos.ven_arc_vendedor_nombre = jsn.datos.ven_arc_vendedor_nombre || jsn.datos.ven_emp_nombre_v;
						jsn.datos.ven_arc_vendedor_tipo_identificacion = jsn.datos.ven_arc_vendedor_tipo_identificacion || jsn.datos.ven_emp_tipo_identificacion_v;
						jsn.datos.ven_arc_vendedor_numero_identificacion = jsn.datos.ven_arc_vendedor_numero_identificacion || jsn.datos.ven_emp_numero_identificacion_v;
						jsn.datos.ven_arc_vendedor_direccion = jsn.datos.ven_arc_vendedor_direccion || jsn.datos.ven_emp_direccion_v + ((jsn.datos.ven_emp_distrito_v) ? ', ' + jsn.datos.ven_emp_distrito_v: '' ) + ', ' + jsn.datos.ven_emp_departamento_v + ', ' + jsn.datos.ven_emp_pais_v;
						jsn.datos.ven_arc_vendedor_telefono = jsn.datos.ven_arc_vendedor_telefono || jsn.datos.ven_emp_telefono_v;
						jsn.datos.ven_arc_vendedor_contacto = jsn.datos.ven_arc_vendedor_contacto || jsn.datos.ven_emp_contacto_nombre_v;
						jsn.datos.ven_arc_vendedor_correo = jsn.datos.ven_arc_vendedor_correo || jsn.datos.ven_emp_contacto_correo_v;
						jsn.datos.ven_arc_vendedor_segundo_contacto = jsn.datos.ven_arc_vendedor_segundo_contacto || jsn.datos.ven_emp_contacto_nombre_segundo_v;
						jsn.datos.ven_arc_vendedor_segundo_correo = jsn.datos.ven_arc_vendedor_segundo_correo || jsn.datos.ven_emp_contacto_correo_segundo_v;
						jsn.datos.ven_arc_vendedor_codigo_postal = jsn.datos.ven_arc_vendedor_codigo_postal || jsn.datos.ven_emp_codigo_postal_v;

					}
				}
			}
        });

	}

	function modalRegistroArchivoComprador(id){

		let modalArchivoComprador = modalRegistro({
            modal: {
				id: 'modalArchivoComprador',
                title: {
                    icon: 'user',
                    content: 'Registro Comprador'
                },
				blurring: true,
				closable: true,
				classContent: 'scrolling',
				allowMultiple: true,
                content: [
                  {
					type: 'form',
					id: 'formRegistroComprador',
					fields: [
						{
							type: 'hidden',
							name: 'ven_arc_id',
							validation: {
								optional: true,
								rules: [
									{ type: 'integer' }
								]
							}
						},
						{
							type: 'text',
							label: 'Comprador - Nombre',
							name: 'ven_arc_comprador_nombre',
							validation: {
								optional: true,
								rules: [
									{ type: 'empty' }
								]
							}

						},
						{
							type: 'fields',
							count: 'two',
							fields: [
								{
									type: 'text',
									label: 'Comprador - Tipo Identificación',
									name: 'ven_arc_comprador_tipo_identificacion',
									validation: {
										optional: true,
										rules: [
											{ type: 'empty' }
										]
									}

								},
								{
									type: 'text',
									label: 'Comprador - Número Identificación',
									name: 'ven_arc_comprador_numero_identificacion',
									validation: {
										optional: true,
										rules: [
											{ type: 'empty' }
										]
									}

								}
							]
						},
						{
							type: 'fields',
							count: 'two',
							fields: [
								{
									type: 'text',
									label: 'Comprador - Dirección',
									name: 'ven_arc_comprador_direccion',
									validation: {
										optional: true,
										rules: [
											{ type: 'empty' }
										]
									}

								},
								{
									type: 'text',
									label: 'Comprador - Telefono',
									name: 'ven_arc_comprador_telefono',
									validation: {
										optional: true,
										rules: [
											{ type: 'empty' }
										]
									}

								}
							]
						},
						{
							type: 'fields',
							count: 'two',
							fields: [
								{
									type: 'text',
									label: 'Comprador - Contacto',
									name: 'ven_arc_comprador_contacto',
									validation: {
										optional: true,
										rules: [
											{ type: 'empty' }
										]
									}

								},
								{
									type: 'text',
									label: 'Comprador - Correo',
									name: 'ven_arc_comprador_correo',
									validation: {
										optional: true,
										rules: [
											{ type: 'empty' },
											{ type: 'email' }
										]
									}

								}
							]
						},
						{
							type: 'fields',
							count: 'two',
							fields: [
								{
									type: 'text',
									label: 'Comprador - Segundo Contacto',
									name: 'ven_arc_comprador_segundo_contacto',
									validation: {
										optional: true,
										rules: [
											{ type: 'empty' }
										]
									}

								},
								{
									type: 'text',
									label: 'Comprador - Segundo Correo',
									name: 'ven_arc_comprador_segundo_correo',
									validation: {
										optional: true,
										rules: [
											{ type: 'empty' },
											{ type: 'email' }
										]
									}

								}
							]
						},
						{
							type: 'fields',
							count: 'two',
							fields: [
								{
									type: 'text',
									label: 'Comprador - PO-UC',
									name: 'ven_arc_comprador_po_uc',
									validation: {
										optional: true,
										rules: [
											{ type: 'empty' }
										]
									}

								},
								{
									type: 'text',
									label: 'Comprador - Código Postal',
									name: 'ven_arc_comprador_codigo_postal',
									validation: {
										optional: true,
										rules: [
											{ type: 'empty' }
										]
									}

								}
							]
						}
					],
					formValidation:{
						closeModal: true,
						clearFields: false,
						ajax:{
							url:'/ventas/wsg/procesos-venta/registro-datos',
							data: { table: 'Archivo' },
							success: function(jsn){

								let uimodal = $("#ModalArchivo");

								uimodal.dimmer('hide');

								uimodal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

							}
						}
					},
				}
                ],
				onShow: function(){

					let dimmerArchivoComprador = $(this).dimmer({
						dimmerName: 'dimmerArchivoComprador',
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
					url: '/ventas/wsg/procesos-venta/seleccionar-datos',
					data: { table: 'Archivo', id : id, joins: JSON.stringify({ empresa_comprador: true })},
					success: function(jsn){

						jsn.datos.ven_arc_comprador_nombre = jsn.datos.ven_arc_comprador_nombre || jsn.datos.ven_emp_nombre_c;
						jsn.datos.ven_arc_comprador_tipo_identificacion = jsn.datos.ven_arc_comprador_tipo_identificacion || jsn.datos.ven_emp_tipo_identificacion_c;
						jsn.datos.ven_arc_comprador_numero_identificacion = jsn.datos.ven_arc_comprador_numero_identificacion || jsn.datos.ven_emp_numero_identificacion_c;
						jsn.datos.ven_arc_comprador_direccion = jsn.datos.ven_arc_comprador_direccion || jsn.datos.ven_emp_direccion_c + ((jsn.datos.ven_emp_distrito_c) ? ', ' + jsn.datos.ven_emp_distrito_c: '' ) + ', ' + jsn.datos.ven_emp_departamento_c + ', ' + jsn.datos.ven_emp_pais_c;
						jsn.datos.ven_arc_comprador_telefono = jsn.datos.ven_arc_comprador_telefono || jsn.datos.ven_emp_telefono_c;
						jsn.datos.ven_arc_comprador_contacto = jsn.datos.ven_arc_comprador_contacto || jsn.datos.ven_emp_contacto_nombre_c;
						jsn.datos.ven_arc_comprador_correo = jsn.datos.ven_arc_comprador_correo || jsn.datos.ven_emp_contacto_correo_c;
						jsn.datos.ven_arc_comprador_segundo_contacto = jsn.datos.ven_arc_comprador_segundo_contacto || jsn.datos.ven_emp_contacto_nombre_segundo_c;
						jsn.datos.ven_arc_comprador_segundo_correo = jsn.datos.ven_arc_comprador_segundo_correo || jsn.datos.ven_emp_contacto_correo_segundo_c;
						jsn.datos.ven_arc_comprador_codigo_postal = jsn.datos.ven_arc_comprador_codigo_postal || jsn.datos.ven_emp_codigo_postal_c;

					}
				}
			}
        });

	}

	function modalRegistroArchivoProducto(id){

		let modalArchivoProducto = modalRegistro({
            modal: {
				id: 'modalArchivoProducto',
                title: {
                    icon: 'dolly flatbed',
                    content: 'Registro Producto'
                },
				blurring: true,
				closable: true,
				classContent: 'scrolling',
				allowMultiple: true,
                content: [
					{
						type: 'form',
						id: 'formRegistroArchivoProducto',
						fields: [
							{
								type: 'hidden',
								name: 'ven_arc_prod_id',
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
										type: 'text',
										label: 'Producto - Titulo',
										name: 'ven_arc_prod_titulo',
										validation: {
											optional: true,
											rules: [
												{ type: 'empty' }
											]
										}

									},
									{
										type: 'text',
										label: 'Producto - Nombre Cientifico',
										name: 'ven_arc_prod_nombre',
										validation: {
											optional: true,
											rules: [
												{ type: 'empty' }
											]
										}

									}
								]
							},
							{
								type: 'editor',
								id: 'editorProducto',
								label: 'Producto - Descripción',
								name: 'ven_arc_prod_descripcion',
								editor: {
									tools: [
										[ "undo", "redo", "bold", "italic", "underline", "strikethrough"],
										[ "createLink", "unlink" ],
										[ "foreColor"],
										[ "backColor"]
									],
									placeholder: 'Producto - Descripción'
								},
								validation: {
									optional: true,
									rules: [
										{ type: 'empty' }
									]
								}
							},
							{
								type: 'text',
								label: 'Producto - Ruma <span class="ui tiny info label"><em>Contrato de Harina</em></span>',
								name: 'ven_arc_prod_ruma',
								placeholder: 'Producto - Ruma',
								validation: {
									optional: true,
									rules: [
										{ type: 'empty' }
									]
								}
							},	
							{
								type: 'divider'
							},
							{
								type: 'fields',
								count: 'three',
								fields: [
									{
										type: 'text',
										label: 'Producto - Unidad Precio',
										name: 'ven_arc_prod_unidad_precio',
										validation: {
											optional: true,
											rules: [
												{ type: 'empty' }
											]
										}

									},
									{
										type: 'text',
										label: 'Producto - Precio',
										name: 'ven_arc_prod_precio',
										validation: {
											optional: true,
											rules: [
												{ type: 'empty' },
												{ type: 'decimal'}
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
										type: 'text',
										label: 'Producto - Unidad Cantidad',
										name: 'ven_arc_prod_unidad_cantidad',
										validation: {
											optional: true,
											rules: [
												{ type: 'empty' }
											]
										}

									},
									{
										type: 'text',
										label: 'Producto - Cantidad',
										name: 'ven_arc_prod_cantidad',
										validation: {
											optional: true,
											rules: [
												{ type: 'empty' },
												{ type: 'integer' }
											]
										}

									},
									{
										type: 'text',
										label: 'Producto - Detalle Cantidad',
										name: 'ven_arc_prod_detalle_cantidad',
										validation: {
											optional: true,
											rules: [
												{ type: 'empty' }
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
										type: 'text',
										label: 'Producto - Unidad Monto',
										name: 'ven_arc_prod_unidad_monto',
										value: 'USD',
										validation: {
											optional: true,
											rules: [
												{ type: 'empty' }
											]
										}

									},
									{
										type: 'text',
										label: 'Producto - Monto',
										name: 'ven_arc_prod_monto',
										validation: {
											optional: true,
											rules: [
												{ type: 'empty' },
												{ type: 'decimal'}
											]
										}

									}
								]
							},
							
						],
						formValidation:{
							closeModal: true,
							clearFields: false,
							ajax:{
								url:'/ventas/wsg/procesos-venta/registro-datos',
								data: { table: 'ArchivoProducto' },
								success: function(jsn){

									let uimodal = $("#ModalArchivo");

									uimodal.dimmer('hide');

									uimodal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.archivo);

									$("#gridProductos").data("kendoGrid").dataSource.read();

								}
							},
							onValid: function(e){
								
								let uiModalArchivo = $("#modalArchivoProducto");
								let uiForm = uiModalArchivo.find("#formRegistroArchivoProducto");

								if($(this).attr('name') == 'ven_arc_prod_precio'){

									let suma = Number(uiForm.find("input[name='ven_arc_prod_cantidad']").val()) * Number($(this).val());

									uiForm.form('set value', 'ven_arc_prod_monto', suma.toFixed(2));

								}

								if($(this).attr('name') == 'ven_arc_prod_cantidad'){

									let suma = Number(uiForm.find("input[name='ven_arc_prod_precio']").val()) * Number($(this).val());

									uiForm.form('set value', 'ven_arc_prod_monto', suma.toFixed(2));

								}

							}
						},
					}
                ],
				onShow: function(){

					let dimmerArchivoProducto = $(this).dimmer({
						dimmerName: 'dimmerArchivoProducto',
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

					$(this).find("#editorProducto").data('kendoEditor').destroy();

				},
				onHidden: function(){

					$(this).remove();

				}
            },
			data:{
				identificador: id,
				ajax: {
					url: '/ventas/wsg/procesos-venta/seleccionar-datos',
					data: { table: 'ArchivoProducto', id : id, joins: JSON.stringify({ producto: true, archivo: true})},
					success: function(jsn){

						jsn.datos.ven_arc_prod_titulo = jsn.datos.ven_arc_prod_titulo || jsn.datos.ven_prod_titulo;
						jsn.datos.ven_arc_prod_nombre = jsn.datos.ven_arc_prod_nombre || jsn.datos.ven_prod_nombre;
						jsn.datos.ven_arc_prod_descripcion = jsn.datos.ven_arc_prod_descripcion || '<p><br><strong>' + jsn.datos.ven_prod_titulo + '</strong><br><em>' + jsn.datos.ven_prod_nombre + '</em><br>' + jsn.datos.ven_prod_descripcion + ((jsn.datos.ven_prod_talla) ? '<br><strong> '+ (( jsn.datos.ven_arc_idioma === 'Español') ? 'Talla:' : 'Size:') +' </strong>' + jsn.datos.ven_prod_talla + '</p>' : '</p>');

					}
				}
			}
        });

	}

	function modalRegistroArchivoDetalle(id){

		let modalArchivoDetalle = modalRegistro({
            modal: {
				id: 'modalArchivoDetalle',
                title: {
                    icon: 'info',
                    content: 'Registro Detalle'
                },
				blurring: true,
				closable: true,
				classContent: 'scrolling',
				allowMultiple: true,
                content: [
                    {
                        type: 'form',
                        id: 'formRegistroDetalle',
                        fields: [
                            {
                                type: 'hidden',
                                name: 'ven_arc_id',
                                validation: {
                                    optional: true,
                                    rules: [
                                        { type: 'integer' }
                                    ]
                                }
                            },
							{
								type: 'text',
								name: 'ven_arc_detalle',
								label: 'Detalle - Descripción',
								validation: {
									optional: true,
									rules: [
										{ type: 'empty' }
									]
								}
							}
                        ],
                        formValidation:{
                            closeModal: true,
							clearFields: true,
                            ajax:{
                                url:'/ventas/wsg/procesos-venta/registro-datos',
                                data: { table: 'Archivo' },
								success: function(jsn){

									let uimodal = $("#ModalArchivo");

									uimodal.dimmer('hide');

									uimodal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

								}
                            }
                        }
                    }
                ],
				onShow: function(){

					let dimmerDetalle = $(this).dimmer({
						dimmerName: 'dimmerDetalle',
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
					url: '/ventas/wsg/procesos-venta/seleccionar-datos',
					data: { table: 'Archivo', id : id, joins: JSON.stringify({ detalle: true })},
					success: function(jsn){

						jsn.datos.ven_arc_detalle = jsn.datos.ven_arc_detalle || jsn.datos.ven_det_descripcion;
					}
				}
			}
        });

	}

	function modalRegistroArchivoCuenta(id){

		let modalArchivoCuenta = modalRegistro({
            modal: {
				id: 'modalArchivoCuenta',
                title: {
                    icon: 'money check',
                    content: 'Registro Cuenta'
                },
				blurring: true,
				closable: true,
				classContent: 'scrolling',
				allowMultiple: true,
                content: [
                    {
                        type: 'form',
                        id: 'formRegistroCuenta',
                        fields: [
                            {
                                type: 'hidden',
                                name: 'ven_arc_id',
                                validation: {
                                    optional: true,
                                    rules: [
                                        { type: 'integer' }
                                    ]
                                }
                            },
							{
								type: 'text',
								name: 'ven_arc_nombre_banco',
								label: 'Cuenta - Nombre Banco',
								validation: {
									optional: true,
									rules: [
										{ type: 'empty' }
									]
								}
							},
							{
								type: 'text',
								name: 'ven_arc_direccion_banco',
								label: 'Cuenta - Dirección Banco',
								validation: {
									optional: true,
									rules: [
										{ type: 'empty' }
									]
								}
							},
							{
								type: 'text',
								name: 'ven_arc_codigo_swift',
								label: 'Cuenta - Código SWIFT',
								validation: {
									optional: true,
									rules: [
										{ type: 'empty' }
									]
								}
							},
							{
								type: 'text',
								name: 'ven_arc_nombre_cuenta',
								label: 'Cuenta - Beneficiario',
								validation: {
									optional: true,
									rules: [
										{ type: 'empty' }
									]
								}
							},
							{
								type: 'text',
								name: 'ven_arc_numero_cuenta',
								label: 'Cuenta - Número de Cuenta',
								validation: {
									optional: true,
									rules: [
										{ type: 'empty' }
									]
								}
							}
                        ],
                        formValidation:{
                            closeModal: true,
							clearFields: true,
                            ajax:{
                                url:'/ventas/wsg/procesos-venta/registro-datos',
                                data: { table: 'Archivo' },
								success: function(jsn){

									let uimodal = $("#ModalArchivo");

									uimodal.dimmer('hide');

									uimodal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

								}
                            }
                        }
                    }
                ],
				onShow: function(){

					let dimmerCuenta = $(this).dimmer({
						dimmerName: 'dimmerCuenta',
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
					url: '/ventas/wsg/procesos-venta/seleccionar-datos',
					data: { table: 'Archivo', id : id, joins: JSON.stringify({ cuenta: true })},
					success: function(jsn){

						jsn.datos.ven_arc_nombre_banco = jsn.datos.ven_arc_nombre_banco || jsn.datos.ven_cuent_banco_nombre;
						jsn.datos.ven_arc_direccion_banco = jsn.datos.ven_arc_direccion_banco || ((jsn.datos.ven_cuent_banco_direccion) ? jsn.datos.ven_cuent_banco_direccion : '' ) + ((jsn.datos.ven_cuent_banco_ciudad) ? ', ' + jsn.datos.ven_cuent_banco_ciudad : '' ) + ((jsn.datos.ven_cuent_banco_pais) ? ', ' + jsn.datos.ven_cuent_banco_pais : '' ) + ((jsn.datos.ven_cuent_banco_direccion) ? '.' : '' ) + ((jsn.datos.ven_cuent_banco_telefono) ? ' Tel: ' + jsn.datos.ven_cuent_banco_telefono : '' ) ;
						jsn.datos.ven_arc_codigo_swift = jsn.datos.ven_arc_codigo_swift || jsn.datos.ven_cuent_code_swift;
						jsn.datos.ven_arc_nombre_cuenta = jsn.datos.ven_arc_nombre_cuenta || jsn.datos.ven_cuent_nombre;
						jsn.datos.ven_arc_numero_cuenta = jsn.datos.ven_arc_numero_cuenta || jsn.datos.ven_cuent_numero;

					}
				}
			}
        });

	}

	function modalRegistroArchivoDireccion(id){

		let modalArchivoDireccion = modalRegistro({
            modal: {
				id: 'modalArchivoDireccion',
                title: {
                    icon: 'location arrow',
                    content: 'Registro Direccion'
                },
				blurring: true,
				closable: true,
				classContent: 'scrolling',
				allowMultiple: true,
                content: [
                    {
                        type: 'form',
                        id: 'formRegistroDireccion',
                        fields: [
                            {
                                type: 'hidden',
                                name: 'ven_arc_id',
                                validation: {
                                    optional: true,
                                    rules: [
                                        { type: 'empty' }
                                    ]
                                }
                            },
							{
								type: 'text',
								name: 'ven_arc_direccion',
								label: 'Direccion - Descripción',
								validation: {
									rules: [
										{ type: 'empty' }
									]
								}
							}
                        ],
                        formValidation:{
                            closeModal: true,
							clearFields: true,
                            ajax:{
                                url:'/ventas/wsg/procesos-venta/registro-datos',
                                data: { table: 'Archivo' },
								success: function(){

									let uimodal = $("#ModalArchivo");

									uimodal.dimmer('hide');

									uimodal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

								}
                            }
                        }
                    }
                ],
				onShow: function(){

					let dimmerArchivoDireccion = $(this).dimmer({
						dimmerName: 'dimmerArchivoDireccion',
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
					url: '/ventas/wsg/procesos-venta/seleccionar-datos',
					data: { table: 'Archivo', id : id, joins: JSON.stringify({ direccion: true })},
					success: function(jsn){

						jsn.datos.ven_arc_direccion = jsn.datos.ven_arc_direccion || jsn.datos.ven_dir_descripcion;

					}
				}
			}
        });


	}

	function modalRegistroArchivoEmpaque(id){

		let modalArchivoEmpaque = modalRegistro({
            modal: {
				id: 'modalArchivoEmpaque',
                title: {
                    icon: 'truck packing',
                    content: 'Registro Empaque'
                },
				blurring: true,
				closable: true,
				classContent: 'scrolling',
				allowMultiple: true,
                content: [
                    {
                        type: 'form',
                        id: 'formRegistroEmpaque',
                        fields: [
                            {
                                type: 'hidden',
                                name: 'ven_arc_id',
                                validation: {
                                    optional: true,
                                    rules: [
                                        { type: 'empty' }
                                    ]
                                }
                            },
							{
								type: 'text',
								name: 'ven_arc_empaque',
								label: 'Empaque - Descripción',
								validation: {
									rules: [
										{ type: 'empty' }
									]
								}
							}
                        ],
                        formValidation:{
                            closeModal: true,
							clearFields: true,
                            ajax:{
                                url:'/ventas/wsg/procesos-venta/registro-datos',
                                data: { table: 'Archivo' },
								success: function(){

									let uimodal = $("#ModalArchivo");

									uimodal.dimmer('hide');

									uimodal.find("#viewerPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.id);

								}
                            }
                        }
                    }
                ],
				onShow: function(){

					let dimmerArchivoEmpaque = $(this).dimmer({
						dimmerName: 'dimmerArchivoEmpaque',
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
					url: '/ventas/wsg/procesos-venta/seleccionar-datos',
					data: { table: 'Archivo', id : id, joins: JSON.stringify({ empaque: true })},
					success: function(jsn){

						jsn.datos.ven_arc_empaque = jsn.datos.ven_arc_empaque || jsn.datos.ven_epq_descripcion;

					}
				}
			}
        });

	}
	
	//---------------------------------------------//

	function modalRegistroOrdenProduccion(id){

		
		let ModalOrdenProduccion = modalRegistro({
            modal: {
				id: 'ModalOrdenProduccion',
                title: {
                    icon: 'file pdf',
                    content: 'Registro Orden Producción'
                },
				blurring: true,
				closable: true,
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
						type: 'segments',
						class: 'horizontal equal width fitted basic',
						id: 'segmentContentModal',
						style: 'height: 100%; margin: unset;',
						content: [
							{
								type: 'segment',
								class: 'vertically fitted basic scrolling',
								style: 'height: 100%; min-height: 100%;',
								content: [
									{
										type: 'segment', //Archivo
										class: 'raised blue',
										content: [
											{
												type: 'form',
												submit: false,
												fields: [
													{
														type: 'divider',
														class: 'horizontal mini',
														title: 'Contrato | Proforma | Contrato de Harina',
														icon: 'file pdf'
													},
													{
														type: 'fields',
														count: 'two',
														fields: [
															{
																type: 'select',
																id: 'selectArchivo',
																name: 'ven_ord_prod__ven_arc_id',
																field: {
																	wide: 'fourteen'
																},
																select: {
																	autoBind: false,
																	label: false,
																	enable: (id) ? false : true,
																	dataTextField: 'ven_arc_numero',
																	dataValueField: 'ven_arc_id',
																	dataSource: {
																		transport: {
																			read: {
																				url: '/ventas/wsg/procesos-venta/listado-datos'
																			},
																			parameterMap: function(options){
																				let params = JSON.stringify($.makeArray(options));
																				
																				options = {};
																				options.params = params;
																				options.table = 'Archivo';
																				options.joins = JSON.stringify({ orden_produccion: true });
																				
																				return options;
																			}
																		},
																		serverFiltering: true,
																		filter: {
																			logic: 'and',
																			filters: [
																				{ field: "ven_ord_prod_id", operator: "isnull"},
																				{
																					logic: 'or',
																					filters: [
																						{ field: "ven_arc__edo_id", operator: "contains", value: 1},
																						{ field: "ven_arc__edo_id", operator: "contains", value: 2}

																					]

																				}
																			]
																		},
																		pageSize: 20,
																		schema: {
																			model: {
																				id: 'ven_arc_id',
																				fields: {
																					ven_arc_numero: { type: 'string' },
																					ven_arc_tipo: { type: 'string' }
																				}
																			}
																		}
																	},
																	template: '<b>#= ven_arc_tipo #</b> - #= ven_arc_numero #',
																	valueTemplate: '<b>#= ven_arc_tipo #</b> - #= ven_arc_numero #',
																	filter: 'contains',
																	fillMode: 'flat',
																	rounded: 'large',
																	change: function(e){

																		let uiModal = $("#ModalOrdenProduccion")

																		uiModal.dimmer('show');

																		let thisSelect = this;
																		let value = (this.value()) ? this.value() : null;
																		let text = this.text();

																		$.toast({
																			title: 'Registrar Orden de Producción',
																			message: 'Con el archivo: ' + text,
																			displayTime: 0,
																			classActions: 'bottom attached',
																			position: 'top attached',
																			context: uiModal,
																			actions:[
																				{
																					text: 'Si, Continuar',
																					class: 'green',
																					click: function() {
																						$.toast({position: 'bottom right', message:'Registrando...'});

																						$.ajax({
																							method: 'post',
																							url: '/ventas/wsg/procesos-venta/registro-datos',
																							data: { table: 'OrdenProduccion', datos: JSON.stringify({ ven_ord_prod_id: id, ven_ord_prod__ven_arc_id: value })}
																						}).done(function(jsn){

																							uiModal.dimmer('hide');

																							id = jsn.id;

																							thisSelect.enable(false);

																							uiModal.find("#gridResponsables").data('kendoGrid').dataSource._filter.filters = [
																								{ field: "ven_ord_prod_resp__ven_ord_prod_id", operator: "eq", value: jsn.id},
																								{ field: "ven_ord_prod_resp__edo_id", operator: "neq", value: 7}
																							];

																							uiModal.find("#gridOrdenProduccionProductos").data('kendoGrid').dataSource.filter([
																								{ field: "ven_ord_prod_prodc__ven_ord_prod_id", operator: "eq", value: jsn.id},
																								{ field: "ven_ord_prod_prodc__edo_id", operator: "neq", value: 7}
																							]);

																							uiModal.find("#gridIndicaciones").data('kendoGrid').dataSource._filter.filters = [
																								{ field: "ven_ord_prod_ind__ven_ord_prod_id", operator: "eq", value: jsn.id},
																								{ field: "ven_ord_prod_ind__edo_id", operator: "neq", value: 7}
																							];

																							uiModal.find("#gridComentarios").data('kendoGrid').dataSource._filter.filters = [
																								{ field: "ven_ord_prod_com__ven_ord_prod_id", operator: "eq", value: jsn.id},
																								{ field: "ven_ord_prod_com__edo_id", operator: "neq", value: 7}
																							];

																							uiModal.find("#selectArchivoProducto").data('kendoDropDownList').dataSource._filter.filters = [
																								{ field: "ven_arc_prod__ven_arc_id", operator: "eq", value: jsn.archivo},
																								{ field: "ven_arc_prod__edo_id", operator: "neq", value: 7}
																							];

																							uiModal.find('.segment').removeClass('disabled');

																							uiModal.find("#btnEditarOrdenProduccion").removeClass('disabled');

																							uiModal.find("#viewerOrdenProduccionPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?OrdenProduccion=" + jsn.id);

																							$("#ListadoOrdenProduccion").data('kendoGrid').dataSource.read();

																						});
																						
																					}
																				},
																				{
																					text: 'Cancelar',
																					class: 'red',
																					click: function() {

																						thisSelect.value(-1);
																						uiModal.dimmer('hide');
																					}
																				}
																			]
																		});
																		
																	}
																}
															},
															{
																type: 'button',
																icon: 'edit',
																class: 'teal '+ ((!id) ? 'disabled' : ''),
																id: 'btnEditarOrdenProduccion',
																field: {
																	wide: 'two'
																},
																button: {
																	onclick: function(e){

																		modalRegistroOrdenProduccionArchivo(id);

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
										type: 'segment', // responsables
										class: 'raised blue ' + ((!id) ? 'disabled': ''),
										content: [
											{
												type: 'divider',
												class: 'horizontal tiny',
												title: 'Responsables',
												icon: 'people arrows'
											},
											{
												type: 'form',
												submit: false,
												fields: [
													{
														type: 'select',
														id: 'selectResponsables',
														name: 'ven_ord_prod_resp_id',
														select: {
															autoBind: false,
															label: false,
															dataTextField: 'ven_resp_descripcion',
															dataValueField: 'ven_resp_id',
															dataSource: {
																transport: {
																	read: {
																		url: '/ventas/wsg/procesos-venta/listado-datos'
																	},
																	parameterMap: function(options){
																		let params = JSON.stringify($.makeArray(options));
																		
																		options = {};
																		options.params = params;
																		options.table = 'Responsable';
																		
																		return options;
																	}
																},
																serverFiltering: true,
																filter: { field: "ven_resp__edo_id", operator: "neq", value: 7},
																pageSize: 20,
																schema: {
																	model: {
																		id: 'ven_resp_id',
																		fields: {
																			ven_resp_descripcion: { type: 'string' }
																		}
																	}
																}
															},
															filter: 'contains',
															fillMode: 'flat',
															rounded: 'large',
															change: function(e){

																let uiModal = $("#ModalOrdenProduccion");
																let thisSelect = this;

																uiModal.dimmer('show');

																let value = (thisSelect.value()) ? thisSelect.value() : null;

																$.ajax({
																	method: 'post',
																	url: '/ventas/wsg/procesos-venta/registro-datos',
																	data: { table: 'OrdenProduccionResponsable', datos: JSON.stringify({ ven_ord_prod_resp__ven_ord_prod_id: id, ven_ord_prod_resp__ven_resp_id: value })}
																}).done(function(jsn){

																	uiModal.dimmer('hide');

																	uiModal.find("#viewerOrdenProduccionPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?OrdenProduccion=" + jsn.ordenProduccion);

																	uiModal.find("#gridResponsables").data("kendoGrid").dataSource.read();

																	thisSelect.value(-1);

																});
																
															}
														}
													}
												]
											},
											{
												type: 'divider'
											},
											{
												type: 'grid',
												id: 'gridResponsables',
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
																options.table = 'OrdenProduccionResponsable';
																options.joins = JSON.stringify({ responsable: true });
																
																return options;
															}
														},
														serverFiltering: true,
														filter: [
															{ field: "ven_ord_prod_resp__ven_ord_prod_id", operator: "eq", value: id},
															{ field: "ven_ord_prod_resp__edo_id", operator: "neq", value: 7}
														],
														pageSize: 50,
														schema: {
															model: {
																id: 'ven_ord_prod_resp_id',
																fields: {}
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
																						
																						return options;
																					}
																				},
																				serverFiltering: true,
																				filter: [
																					{ field: "estado_actual", operator: "eq", value: dataItem.ven_ord_prod_resp__edo_id},
																					{ field: "accion", operator: "contains", value: 3}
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
																							default:
																								actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																									
																									modalActualizarEstado({
																										data: { id: dataItem.ven_ord_prod_resp_id, table: 'OrdenProduccionResponsable', estado: element.flu_acc_sig__edo_id},
																										kendogrid: $("#gridResponsables").data('kendoGrid'),
																										success: function(response){
																											let uiModal = $("#ModalOrdenProduccion");
																											uiModal.find("#viewerOrdenProduccionPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?OrdenProduccion=" + id);
																										}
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
															headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Responsables Agregados</div>',
															headerAttributes: { style: "background: white; text-align: center; color: blue;"},
															columns: [
																{
																	field: "ven_ord_prod_resp_descripcion", title: 'Responsable', width: 300, attributes:{ style: "white-space:nowrap; overflow: hidden; text-overflow: ellipsis;"},
																	headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Responsable</div>',
																	template: function(dataItem){
																		let responsable = dataItem.ven_ord_prod_resp_descripcion || dataItem.ven_resp_descripcion || '------------';

																		return responsable;

																	},
																	hidden: false, sortable: false, filterable: false, columnMenu: false
																}
															]
															
														}
													],
													scrollable: {
														endless: true
													}
													
												}
											},
										]
									},
									{
										type: 'segment', // productos
										class: 'raised blue ' + ((!id) ? 'disabled': ''),
										content: [
											{
												type: 'divider',
												class: 'horizontal tiny',
												title: 'Archivo Productos',
												icon: 'dolly flatbed'
											},
											{
												type: 'form',
												submit: false,
												fields: [
													{
														type: 'select',
														id: 'selectArchivoProducto',
														name: 'ven_ord_prod_prodc__ven_arc_prod_id',
														select: {
															autoBind: false,
															label:false,
															dataTextField: 'ven_prod_titulo_op',
															dataValueField: 'ven_arc_prod_id',
															dataSource: {
																transport: {
																	read: {
																		url: '/ventas/wsg/procesos-venta/listado-datos'
																	},
																	parameterMap: function(options){
																		let params = JSON.stringify($.makeArray(options));
																		
																		options = {};
																		options.params = params;
																		options.table = 'ArchivoProducto';
																		options.joins =  JSON.stringify({ producto: true, articulo: true });
																		
																		return options;
																	}
																},
																serverFiltering: true,
																filter: [
																	{ field: "ven_arc_prod__edo_id", operator: "neq", value: 7}
																],
																pageSize: 20,
																schema: {
																	model: {
																		id: 'ven_arc_prod_id',
																		fields: {
																			ven_prod_titulo_op: { type: 'string' },
																			art_codigo: { type: 'string' }
																		}
																	}
																}
															},
															template: "<b>#= art_codigo#</b> - #= ven_prod_titulo_op #",
															valueTemplate: "<b>#= art_codigo#</b> - #= ven_prod_titulo_op #",
															filter: 'contains',
															fillMode: 'flat',
															rounded: 'large',
															change: function(e){

																let uiModal = $("#ModalOrdenProduccion");
																let thisSelect = this;

																uiModal.dimmer('show');

																let value = (thisSelect.value()) ? thisSelect.value() : null;

																$.ajax({
																	method: 'post',
																	url: '/ventas/wsg/procesos-venta/registro-datos',
																	data: { table: 'OrdenProduccionProducto', datos: JSON.stringify({ ven_ord_prod_prodc__ven_ord_prod_id: id, ven_ord_prod_prodc__ven_arc_prod_id: value})}
																}).done(function(jsn){

																	uiModal.dimmer('hide');

																	uiModal.find("#viewerOrdenProduccionPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?OrdenProduccion=" + jsn.ordenProduccion);

																	uiModal.find("#gridOrdenProduccionProductos").data("kendoGrid").dataSource.read();

																	console.log(thisSelect);

																	thisSelect.select(-1);

																});
																
															}
														}
													}
												]
											},
											{
												type: 'divider'
											},
											{
												type: 'grid',
												id: 'gridOrdenProduccionProductos',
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
																options.table = 'OrdenProduccionProducto';
																options.joins =  JSON.stringify({archivo_producto: true, producto: true, articulo: true});
																
																return options;
															}
														},
														serverFiltering: true,
														filter: [
															{ field: "ven_ord_prod_prodc__ven_ord_prod_id", operator: "eq", value: id},
															{ field: "ven_ord_prod_prodc__edo_id", operator: "neq", value: 7}
														],
														schema: {
															model: {
																id: 'ven_ord_prod_prodc_id',
																fields: {
																	orden_produccion: { type: 'number'}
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
																						
																						return options;
																					}
																				},
																				serverFiltering: true,
																				filter: [
																					{ field: "estado_actual", operator: "eq", value: dataItem.ven_ord_prod_prodc__edo_id},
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

																				let actions = [
																					{ template: '<span class="k-fab-item-text">Unir Arriba</span> <a class="ui '+ ( (dataItem.ven_ord_prod_prodc_unir == 1) ? 'purple' : 'grey') +' icon label"><i class="arrow up icon"></i></a>', click: function(){ UnirProductos(dataItem.ven_ord_prod_prodc_id, 1); } },
																					{ template: '<span class="k-fab-item-text">Sin Unir</span> <a class="ui '+ ( (dataItem.ven_ord_prod_prodc_unir == 0) ? 'purple' : 'grey') +' icon label"><i class="arrows alternate horizontal icon"></i></i></a>', click: function(){ UnirProductos(dataItem.ven_ord_prod_prodc_id, 0); } },
																					{ template: '<span class="k-fab-item-text">Unir Abajo</span> <a class="ui '+ ( (dataItem.ven_ord_prod_prodc_unir == 2) ? 'purple' : 'grey') +' icon label"><i class="arrow down icon"></i></i></a>', click: function(){ UnirProductos(dataItem.ven_ord_prod_prodc_id, 2); } }
																				];

																				await new Promise( resolve => {

																					if(items.length === 0){

																						resolve();

																					}

																					$.each(items, function(index, element){

																						switch(element.flu_acc__acc_id){
																							case '1':
																							case '2':
																								actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){ modalRegistroOrdenProduccionProducto(dataItem.ven_ord_prod_prodc_id); } });
																								break;
																							default:
																								actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																									
																									modalActualizarEstado({
																										data: { id: dataItem.ven_ord_prod_prodc_id, table: 'OrdenProduccionProducto', estado: element.flu_acc_sig__edo_id},
																										kendogrid: $("#gridOrdenProduccionProductos").data('kendoGrid'),
																										success: function(response){
																											let uiModal = $("#ModalOrdenProduccion");
																											uiModal.find("#viewerOrdenProduccionPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?OrdenProduccion=" + id);
																										}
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

																			function UnirProductos(id, value){

																				let uiModal = $("#ModalOrdenProduccion");

																				uiModal.dimmer('show');

																				$.ajax({
																					method: 'post',
																					url: '/ventas/wsg/procesos-venta/registro-datos/',
																					data: { table: 'OrdenProduccionProducto', datos: JSON.stringify({ ven_ord_prod_prodc_id: id, ven_ord_prod_prodc_unir: value })}
																				}).done(function(jsn){

																					uiModal.dimmer('hide');

																					uiModal.find("#viewerOrdenProduccionPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?OrdenProduccion=" + jsn.ordenProduccion);

																					uiModal.find("#gridOrdenProduccionProductos").data("kendoGrid").dataSource.read();

																				});
																			}

																		}
																	}]
																}
															]
														},
														{
															title: "",
															headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Productos Agregados</div>',
															headerAttributes: { style: "background: white; text-align: center; color: blue;"},
															columns: [
																{
																	field: "", title: 'Producto', width: 200, attributes:{ style: "text-align: center;" },
																	headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Producto</div>',
																	template: function(dataItem) {
																		
																		let titulo = dataItem.ven_ord_prod_prodc_titulo || dataItem.ven_prod_titulo_op || '';
																		let nombre = dataItem.ven_ord_prod_prodc_codigo || dataItem.ven_prod_codigo_op || '';
																		return titulo + '<br>' + nombre;
																	},
																	hidden: false, sortable: false, filterable: false, columnMenu: false
																},
																{
																	field: "", title: 'Cantidad', width: 100, attributes:{ style: "text-align: center;" },
																	headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Cantidad</div>',
																	template: function(dataItem){
																		let unidad = dataItem.ven_ord_prod_prodc_unidad_cantidad ||dataItem.ven_arc_prod_unidad_cantidad || '';
																		let cantidad = dataItem.ven_ord_prod_prodc_cantidad || dataItem.ven_arc_prod_cantidad || 0;
																		let detalle = dataItem.ven_ord_prod_prodc_detalle_cantidad || dataItem.ven_arc_prod_detalle_cantidad || '';

																		return unidad + '<br>' + cantidad + '<br>' + detalle;
																	},
																	hidden: false, sortable: false, filterable: false, columnMenu: false
																}
															]
															
														}
													],
													scrollable: {
														endless :true
													}
												}
											},
										]
									},
									{
										type: 'segment', // indicaciones
										class: 'raised blue ' + ((!id) ? 'disabled': ''),
										content: [
											{
												type: 'divider',
												class: 'horizontal tiny',
												title: 'Indicaciones',
												icon: 'stream'
											},
											{
												type: 'form',
												submit: false,
												fields: [
													{
														type: 'select',
														id: 'selectIndicaciones',
														name: 'ven_ord_prod_ind_id',
														select: {
															autoBind: false,
															label: false,
															dataTextField: 'ven_ind_descripcion',
															dataValueField: 'ven_ind_id',
															template: '<code>#= ven_ind_descripcion #</code>',
															valueTemplate: '<code>#= ven_ind_descripcion #</code>',
															dataSource: {
																transport: {
																	read: {
																		url: '/ventas/wsg/procesos-venta/listado-datos'
																	},
																	parameterMap: function(options){
																		let params = JSON.stringify($.makeArray(options));
																		
																		options = {};
																		options.params = params;
																		options.table = 'Indicacion';
																		
																		return options;
																	}
																},
																serverFiltering: true,
																filter: { field: "ven_ind__edo_id", operator: "neq", value: 7},
																pageSize: 20,
																schema: {
																	model: {
																		id: 'ven_ind_id',
																		fields: {
																			ven_ind_descripcion: { type: 'string' }
																		}
																	}
																}
															},
															filter: 'contains',
															fillMode: 'flat',
															rounded: 'large',
															change: function(e){

																let uiModal = $("#ModalOrdenProduccion");
																let thisSelect = this;

																uiModal.dimmer('show');

																let value = (thisSelect.value()) ? thisSelect.value() : null;

																$.ajax({
																	method: 'post',
																	url: '/ventas/wsg/procesos-venta/registro-datos',
																	data: { table: 'OrdenProduccionIndicacion', datos: JSON.stringify({ ven_ord_prod_ind__ven_ord_prod_id: id, ven_ord_prod_ind__ven_ind_id: value })}
																}).done(function(jsn){

																	uiModal.dimmer('hide');

																	uiModal.find("#viewerOrdenProduccionPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?OrdenProduccion=" + jsn.ordenProduccion);

																	uiModal.find("#gridIndicaciones").data("kendoGrid").dataSource.read();

																	thisSelect.value(-1);

																});
																
															}
														}
													}
												]
											},
											{
												type: 'divider'
											},
											{
												type: 'grid',
												id: 'gridIndicaciones',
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
																options.table = 'OrdenProduccionIndicacion';
																options.joins = JSON.stringify({ indicacion: true });
																
																return options;
															}
														},
														serverFiltering: true,
														filter: [
															{ field: "ven_ord_prod_ind__ven_ord_prod_id", operator: "eq", value: id},
															{ field: "ven_ord_prod_ind__edo_id", operator: "neq", value: 7}
														],
														pageSize: 50,
														schema: {
															model: {
																id: 'ven_ord_prod_ind_id',
																fields: {}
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
																						
																						return options;
																					}
																				},
																				serverFiltering: true,
																				filter: [
																					{ field: "estado_actual", operator: "eq", value: dataItem.ven_ord_prod_ind__edo_id},
																					{ field: "accion", operator: "contains", value: 3}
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
																							default:
																								actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																									
																									modalActualizarEstado({
																										data: { id: dataItem.ven_ord_prod_ind_id, table: 'OrdenProduccionIndicacion', estado: element.flu_acc_sig__edo_id},
																										kendogrid: $("#gridIndicaciones").data('kendoGrid'),
																										success: function(response){
																											let uiModal = $("#ModalOrdenProduccion");
																											uiModal.find("#viewerOrdenProduccionPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?OrdenProduccion=" + id);
																										}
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
															headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Indicaciones Agregados</div>',
															headerAttributes: { style: "background: white; text-align: center; color: blue;"},
															columns: [
																{
																	field: "ven_ord_prod_ind_descripcion", title: 'Indicacion', width: 300, attributes:{ style: "white-space:nowrap; overflow: hidden; text-overflow: ellipsis;"},
																	headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Indicación</div>',
																	template: function(dataItem){
																		let indicacion = dataItem.ven_ord_prod_ind_descripcion || dataItem.ven_ind_descripcion || '------------';

																		return indicacion;

																	},
																	hidden: false, sortable: false, filterable: false, columnMenu: false
																}
															]
															
														}
													],
													scrollable: {
														endless: true
													}
													
												}
											},
										]
									},
									{
										type: 'segment', // comentarios
										class: 'raised blue ' + ((!id) ? 'disabled': ''),
										content: [
											{
												type: 'divider',
												class: 'horizontal tiny',
												title: 'Comentarios',
												icon: 'comment alternate outline'
											},
											{
												type: 'form',
												submit: false,
												fields: [
													{
														type: 'select',
														id: 'selectComentarios',
														name: 'ven_ord_prod_com_id',
														select: {
															autoBind: false,
															label: false,
															dataTextField: 'ven_com_descripcion',
															dataValueField: 'ven_com_id',
															template: '<code>#= ven_com_descripcion #</code>',
															valueTemplate: '<code>#= ven_com_descripcion #</code>',
															dataSource: {
																transport: {
																	read: {
																		url: '/ventas/wsg/procesos-venta/listado-datos'
																	},
																	parameterMap: function(options){
																		let params = JSON.stringify($.makeArray(options));
																		
																		options = {};
																		options.params = params;
																		options.table = 'Comentario';
																		
																		return options;
																	}
																},
																serverFiltering: true,
																filter: { field: "ven_com__edo_id", operator: "neq", value: 7},
																pageSize: 20,
																schema: {
																	model: {
																		id: 'ven_com_id',
																		fields: {
																			ven_com_descripcion: { type: 'string' }
																		}
																	}
																}
															},
															filter: 'contains',
															fillMode: 'flat',
															rounded: 'large',
															change: function(e){

																let uiModal = $("#ModalOrdenProduccion");
																let thisSelect = this;

																uiModal.dimmer('show');

																let value = (thisSelect.value()) ? thisSelect.value() : null;

																$.ajax({
																	method: 'post',
																	url: '/ventas/wsg/procesos-venta/registro-datos',
																	data: { table: 'OrdenProduccionComentario', datos: JSON.stringify({ ven_ord_prod_com__ven_ord_prod_id: id, ven_ord_prod_com__ven_com_id: value })}
																}).done(function(jsn){

																	uiModal.dimmer('hide');

																	uiModal.find("#viewerOrdenProduccionPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?OrdenProduccion=" + jsn.ordenProduccion);

																	uiModal.find("#gridComentarios").data("kendoGrid").dataSource.read();

																	thisSelect.value(-1);

																});
																
															}
														}
													}
												]
											},
											{
												type: 'divider'
											},
											{
												type: 'grid',
												id: 'gridComentarios',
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
																options.table = 'OrdenProduccionComentario';
																options.joins = JSON.stringify({ comentario: true });
																
																return options;
															}
														},
														serverFiltering: true,
														filter: [
															{ field: "ven_ord_prod_com__ven_ord_prod_id", operator: "eq", value: id},
															{ field: "ven_ord_prod_com__edo_id", operator: "neq", value: 7}
														],
														pageSize: 50,
														schema: {
															model: {
																id: 'ven_ord_prod_com_id',
																fields: {}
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
																						
																						return options;
																					}
																				},
																				serverFiltering: true,
																				filter: [
																					{ field: "estado_actual", operator: "eq", value: dataItem.ven_ord_prod_com__edo_id},
																					{ field: "accion", operator: "contains", value: 3}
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
																							default:
																								actions.push({ template: '<span class="k-fab-item-text">'+ element.acc_nombre +'</span> <a class="ui '+ element.acc_color +' icon label"><i class="'+ ( element.acc_icon || 'hand point up outline') +' icon"></i></a>', click: function(){
																									
																									modalActualizarEstado({
																										data: { id: dataItem.ven_ord_prod_com_id, table: 'OrdenProduccionComentario', estado: element.flu_acc_sig__edo_id},
																										kendogrid: $("#gridComentarios").data('kendoGrid'),
																										success: function(response){
																											let uiModal = $("#ModalOrdenProduccion");
																											uiModal.find("#viewerOrdenProduccionPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?OrdenProduccion=" + id);
																										}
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
															headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Comentarios Agregados</div>',
															headerAttributes: { style: "background: white; text-align: center; color: blue;"},
															columns: [
																{
																	field: "ven_ord_prod_com_descripcion", title: 'Comentario', width: 300, attributes:{ style: "white-space:nowrap; overflow: hidden; text-overflow: ellipsis;"},
																	headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Comentario</div>',
																	template: function(dataItem){
																		let comentario = dataItem.ven_ord_prod_com_descripcion || dataItem.ven_com_descripcion || '------------';

																		return comentario;

																	},
																	hidden: false, sortable: false, filterable: false, columnMenu: false
																}
															]
															
														}
													],
													scrollable: {
														endless: true
													}
													
												}
											},
										]
									},

								]
							},
							{
								type: 'segment',
								class: 'vertically fitted ' + ((!id) ? 'disabled': ''),
								content: [
									{
										type: 'pdfviewer',
										id: 'viewerOrdenProduccionPdfView',
										pdfviewer: {
											toolbar: {
												items: [
													{
														type: "button",
														icon: "arrow-rotate-cw",
														click: function(){

															let uiModal = $("#ModalOrdenProduccion");

															uiModal.find("#viewerOrdenProduccionPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?OrdenProduccion=" + id);

														}
													},
													"spacer",
													{
														type: "button", 
														icon: 'download', 
														click: function () {
													
															let uiModal = $("#ModalOrdenProduccion");

															toastDescarga(id, 'OrdenProduccion', uiModal); 

														}
													}
												]
											},
											width: '100%',
											height: '100%'
										}
									}

								]
							}

						]
					}

                ],
				onShow: function(){

					let dimmerOrdenProduccion = $(this).dimmer({
						dimmerName: 'dimmerOrdenProduccion',
						variation: 'inverted',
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

					$(this).find("#viewerOrdenProduccionPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?OrdenProduccion=" + id);

				},
				onHide: function(){

					$(this).find("#viewerOrdenProduccionPdfView").data("kendoPDFViewer").destroy();

				},
				onHidden: function(){

					$(this).remove();

				}
            },
			data:{
				identificador: id,
				ajax: {
					url: '/ventas/wsg/procesos-venta/seleccionar-datos',
					data: { 
						table: 'OrdenProduccion', 
						id : id, 
						joins: JSON.stringify({
							archivo: true,
						})
					},
					load: function(jsn){

						let uiModal = $("#ModalOrdenProduccion");

						uiModal.find("#selectArchivoProducto").data('kendoDropDownList').dataSource._filter.filters = [
							{ field: "ven_arc_prod__ven_arc_id", operator: "eq", value: jsn.datos.ven_arc_id},
							{ field: "ven_arc_prod__edo_id", operator: "neq", value: 7}
						];

					}
				}
			}
        });

	}

	function modalRegistroOrdenProduccionArchivo(id){

		let modalOrdenProduccionArchivo = modalRegistro({
            modal: {
				id: 'modalOrdenProduccionArchivo',
                title: {
                    icon: 'file pdf',
                    content: 'Registro Archivo'
                },
				blurring: true,
				closable: true,
				classContent: 'scrolling',
				allowMultiple: true,
                content: [
                    {
                        type: 'form',
                        id: 'formRegistroOrdenProduccion',
                        fields: [
                            {
                                type: 'hidden',
                                name: 'ven_ord_prod_id',
                                validation: {
                                    optional: true,
                                    rules: [
                                        { type: 'integer' }
                                    ]
                                }
                            },
							{
								type: 'date',
								name: 'ven_ord_prod_fecha',
								id: 'dateFechaOrdenProduccion',
								label: 'Fecha Orden Producción',
								date: {
									label: {
										content: 'Fecha Orden Producción'
									},
									componentType: 'modern',
									fillMode: 'outline',
									format:  "dd/MM/yyyy",
									dateInput: true,
									autoFill: true
								},
								validation: {
									optional: true,
									rules: [
										{ type: 'empty' }
									]
								}
							},
							{
								type: 'fields',
								count: 'two',
								fields: [
									{
										type: 'text',
										name: 'ven_ord_prod_cliente',
										label: 'Orden Producción - Cliente',
										validation: {
											optional: true,
											rules: [
												{ type: 'empty' }
											]
										}
									},
									{
										type: 'text',
										name: 'ven_ord_prod_productor',
										label: 'Orden Producción - Productor',
										validation: {
											optional: true,
											rules: [
												{ type: 'empty' }
											]
										}
									}
								]
							},
							{
								type: 'fields',
								count: 'two',
								fields: [
									{
										type: 'text',
										name: 'ven_ord_prod_embarcador',
										label: 'Orden Producción - Embarcador',
										validation: {
											optional: true,
											rules: [
												{ type: 'empty' }
											]
										}
									},
									{
										type: 'select',
										id: 'selectDestino',
										name: 'ven_ord_prod_destino__ven_prt_id',
										select: {
											label: {
												content : 'Orden Producción - Destino'
											},
											autoBind: false,
											dataTextField: 'ven_prt_nombre_d',
											dataValueField: 'ven_prt_id_d',
											template: '#=  ven_prt_nombre_d #, #= ven_prt_pais_d #',
											valueTemplate: '#=  ven_prt_nombre_d #, #= ven_prt_pais_d #',
											dataSource: {
												transport: {
													read: {
														url: '/ventas/wsg/procesos-venta/listado-datos'
													},
													parameterMap: function(options){
														let params = JSON.stringify($.makeArray(options));
														
														options = {};
														options.params = params;
														options.table = 'Puerto';
														
														return options;
													}
												},
												pageSize: 20,
												schema: {
													model: {
														id: 'ven_prt_id_d',
														fields: {
															ven_prt_nombre_d: { type: 'string' },
															ven_prt_pais_d: { type: 'string' }
														}
													}
												}
											},
											optionLabel: {
												ven_prt_nombre_d: '-seleccione-',
												ven_prt_id_d: 0
											},
											filter: 'contains',
											fillMode: 'flat',
											rounded: 'large'
										},
										validation: {
											optional: true,
											rules: [
												{ type: 'empty' }
											]
										}
									}
								]
							},
							{
								type: 'fields',
								count: 'two',
								fields: [
									{
										type: 'select',
										id: 'selectEmbarque',
										name: 'ven_ord_prod_embarque_ven_prt_id',
										select: {
											label: {
												content : 'Orden Producción - Puerto de Embarque'
											},
											autoBind: false,
											dataTextField: 'ven_prt_nombre_o',
											dataValueField: 'ven_prt_id_o',
											template: '#=  ven_prt_nombre_o #, #= ven_prt_pais_o #',
											valueTemplate: '#=  ven_prt_nombre_o #, #= ven_prt_pais_o #',
											dataSource: {
												transport: {
													read: {
														url: '/ventas/wsg/procesos-venta/listado-datos'
													},
													parameterMap: function(options){
														let params = JSON.stringify($.makeArray(options));
														
														options = {};
														options.params = params;
														options.table = 'Puerto';
														
														return options;
													}
												},
												pageSize: 20,
												schema: {
													model: {
														id: 'ven_prt_id_o',
														fields: {
															ven_prt_nombre_o: { type: 'string' },
															ven_prt_pais_o : { type: 'string' }
														}
													}
												}
											},
											optionLabel: {
												ven_prt_nombre_o: '-seleccione-',
												ven_prt_id_o: 0
											},
											filter: 'contains',
											fillMode: 'flat',
											rounded: 'large'
										},
										validation: {
											optional: true,
											rules: [
												{ type: 'empty' }
											]
										}
									},
									{
										type: 'date',
										name: 'ven_ord_prod_fecha_embarque',
										id: 'dateFechaEmbarque',
										label: 'Orden Producción - Fecha de Embarque',
										date: {
											label: {
												content: 'Orden Producción - Fecha de Embarque'
											},
											componentType: 'modern',
											fillMode: 'outline',
											format:  "dd/MM/yyyy",
											dateInput: true,
											autoFill: true
										},
										validation: {
											optional: true,
											rules: [
												{ type: 'empty' }
											]
										}
									},

								]
							}
							
                        ],
                        formValidation:{
                            closeModal: true,
							clearFields: true,
                            ajax:{
                                url:'/ventas/wsg/procesos-venta/registro-datos',
                                data: { table: 'OrdenProduccion' },
								success: function(jsn){

									let uiModal = $("#modalOrdenProduccionArchivo");

									uiModal.dimmer('hide');

									$("#viewerOrdenProduccionPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?OrdenProduccion=" + id);

									if($("#ListadoOrdenProduccion").data('kendoGrid')){

										$("#ListadoOrdenProduccion").data('kendoGrid').dataSource.read();

									}

								}
                            }
                        }
                    }
                ],
				onShow: function(){

					let dimmerOrdenProduccionArchivo = $(this).dimmer({
						dimmerName: 'dimmerOrdenProduccionArchivo',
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
					url: '/ventas/wsg/procesos-venta/seleccionar-datos',
					data: { table: 'OrdenProduccion', id : id, joins: JSON.stringify({
						orden_produccion_destino: true,
						orden_produccion_embarque: true,
						archivo: true, 
						archivo_puerto_origen: true,
						archivo_puerto_descarga: true,
						archivo_empresa_vendedor: true,
						archivo_empresa_comprador: true
					})},
					success: function(jsn){

						jsn.datos.ven_ord_prod_fecha = jsn.datos.ven_ord_prod_fecha || jsn.datos.ven_arc_fecha_archivo;
						jsn.datos.ven_ord_prod_cliente = jsn.datos.ven_ord_prod_cliente || jsn.datos.ven_arc_comprador_nombre || jsn.datos.ven_emp_nombre_c;
						jsn.datos.ven_ord_prod_productor = jsn.datos.ven_ord_prod_productor || jsn.datos.ven_arc_vendedor_nombre || jsn.datos.ven_emp_nombre_v;
						jsn.datos.ven_ord_prod_embarcador = jsn.datos.ven_ord_prod_embarcador || jsn.datos.ven_arc_vendedor_nombre || jsn.datos.ven_emp_nombre_v;
						jsn.datos.ven_ord_prod_destino__ven_prt_id = jsn.datos.ven_ord_prod_destino__ven_prt_id || jsn.datos.ven_arc_descarga__ven_prt_id;
						jsn.datos.ven_prt_id_d = jsn.datos.ven_prt_id_od || jsn.datos.ven_prt_id_d;
						jsn.datos.ven_prt_nombre_d = jsn.datos.ven_prt_nombre_od || jsn.datos.ven_prt_nombre_d;
						jsn.datos.ven_prt_pais_d = jsn.datos.ven_prt_pais_od || jsn.datos.ven_prt_pais_d;
						jsn.datos.ven_ord_prod_embarque_ven_prt_id = jsn.datos.ven_ord_prod_embarque_ven_prt_id || jsn.datos.ven_arc_origen__ven_prt_id;
						jsn.datos.ven_prt_id_o = jsn.datos.ven_prt_id_oe || jsn.datos.ven_prt_id_o;
						jsn.datos.ven_prt_nombre_o = jsn.datos.ven_prt_nombre_oe || jsn.datos.ven_prt_nombre_o;
						jsn.datos.ven_prt_pais_o = jsn.datos.ven_prt_pais_oe || jsn.datos.ven_prt_pais_o;
						jsn.datos.ven_ord_prod_fecha_embarque = jsn.datos.ven_ord_prod_fecha_embarque || jsn.datos.ven_arc_fecha_envio;

					}
				}
			}
        });
	}

	function modalRegistroOrdenProduccionProducto(id){

		let modalOrdenProduccionProducto = modalRegistro({
            modal: {
				id: 'modalOrdenProduccionProducto',
                title: {
                    icon: 'user',
                    content: 'Registro Producto'
                },
				blurring: true,
				closable: true,
				classContent: 'scrolling',
				allowMultiple: true,
                content: [
					{
						type: 'form',
						id: 'formRegistroOrdenProduccionProducto',
						fields: [
							{
								type: 'hidden',
								name: 'ven_ord_prod_prodc_id',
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
										type: 'text',
										label: 'Producto - Titulo',
										name: 'ven_ord_prod_prodc_titulo',
										validation: {
											optional: true,
											rules: [
												{ type: 'empty' }
											]
										}

									},
									{
										type: 'text',
										label: 'Producto - Código',
										name: 'ven_ord_prod_prodc_codigo',
										validation: {
											optional: true,
											rules: [
												{ type: 'empty' }
											]
										}

									}
								]
							},
							{
								type: 'editor',
								id: 'editorOrdenProduccionProducto',
								label: 'Producto - Descripción',
								name: 'ven_ord_prod_prodc_descripcion',
								editor: {
									tools: [
										[ "undo", "redo", "bold", "italic", "underline", "strikethrough"],
										[ "createLink", "unlink" ],
										[ "foreColor"],
										[ "backColor"]
									],
									placeholder: 'Producto - Descripción'
								},
								validation: {
									optional: true,
									rules: [
										{ type: 'empty' }
									]
								}
							},
							{
								type: 'divider'
							},
							{
								type: 'fields',
								count: 'three',
								fields: [
									{
										type: 'text',
										label: 'Producto - Unidad Cantidad',
										name: 'ven_ord_prod_prodc_unidad_cantidad',
										validation: {
											optional: true,
											rules: [
												{ type: 'empty' }
											]
										}

									},
									{
										type: 'numerictextbox',
										name: 'ven_ord_prod_prodc_cantidad',
										label: 'Producto - Cantidad',
										numerictextbox: {
											label: 'Producto - Cantidad',
											placeholder: 'Producto - Cantidad',
											decimals: 3,
											restrictDecimals: true,
											format: '#.00',
											fillMode: 'outline',
											spinners: false,
											max: 999999999,
											min: 0
										},
										validation: {
											optional: true,
											rules: [
												{ type: 'empty' },
												{ type: 'number' }
											]
										}

									},
									{
										type: 'text',
										label: 'Producto - Detalle Cantidad',
										name: 'ven_ord_prod_prodc_detalle_cantidad',
										validation: {
											optional: true,
											rules: [
												{ type: 'empty' }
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
								url:'/ventas/wsg/procesos-venta/registro-datos',
								data: { table: 'OrdenProduccionProducto' },
								success: function(jsn){

									let uimodal = $("#modalOrdenProduccionProducto");

									uimodal.dimmer('hide');

									$("#viewerOrdenProduccionPdfView").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?OrdenProduccion=" + jsn.ordenProduccion);

								}
							}
						},
					}
                ],
				onShow: function(){

					let dimmerOrdenProduccionProducto = $(this).dimmer({
						dimmerName: 'dimmerOrdenProduccionProducto',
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

					$(this).find("#editorOrdenProduccionProducto").data('kendoEditor').destroy();

				},
				onHidden: function(){

					$(this).remove();

				}
            },
			data:{
				identificador: id,
				ajax: {
					url: '/ventas/wsg/procesos-venta/seleccionar-datos',
					data: { table: 'OrdenProduccionProducto', id : id, joins: JSON.stringify({archivo_producto: true, producto: true})},
					success: function(jsn){

						jsn.datos.ven_ord_prod_prodc_titulo = jsn.datos.ven_ord_prod_prodc_titulo || jsn.datos.ven_prod_titulo_op;
						jsn.datos.ven_ord_prod_prodc_codigo = jsn.datos.ven_ord_prod_prodc_codigo || jsn.datos.ven_prod_codigo_op;
						jsn.datos.ven_ord_prod_prodc_descripcion = jsn.datos.ven_ord_prod_prodc_descripcion || jsn.datos.ven_prod_descripcion_op;
						jsn.datos.ven_ord_prod_prodc_unidad_cantidad = jsn.datos.ven_ord_prod_prodc_unidad_cantidad || jsn.datos.ven_arc_prod_unidad_cantidad;
						jsn.datos.ven_ord_prod_prodc_cantidad = jsn.datos.ven_ord_prod_prodc_cantidad || jsn.datos.ven_arc_prod_cantidad;
						jsn.datos.ven_ord_prod_prodc_detalle_cantidad = jsn.datos.ven_ord_prod_prodc_detalle_cantidad || jsn.datos.ven_arc_prod_detalle_cantidad;

					}
				}
			}
        });

	}

	function crearOrdenProduccionAuto(id){

		$('#ContenedorPrincipalVentas').dimmer({
			dimmerName: 'dimmerBody',
			displayLoader: true,
			loaderVariation: 'slow orange medium elastic',
			loaderText: 'Cargando...',
			onVisible: function(){

				$.ajax({
					method: 'POST',
					url: '/ventas/wsg/procesos-venta/seleccionar-datos',
					data: {
						table: 'Archivo',
						id: id,
						joins: JSON.stringify({ orden_produccion: true })
					}
				}).done(function(jsn){

					$.toast({
						class: (jsn.status == 1) ? 'error' : 'success',
						message: (jsn.status == 1) ? jsn.error : jsn.success,
						displayTime: 3000,
						position: 'bottom right',
						showProgress: 'bottom',
						classProgress: 'blue'
					});

					if(jsn.status == 1){
						
					}

					if(jsn.status == 2){

						if(jsn.datos.ven_ord_prod_id){

							$.toast({ position: 'bottom right', message:'Ya existe la orden de producción...'});

							return false;

						}

						$.toast({
							title: 'Registrar Orden de Producción',
							message: 'Con el archivo: ' + jsn.datos.ven_arc_tipo + ' - ' + jsn.datos.ven_arc_numero,
							displayTime: 5000,
							classActions: 'bottom attached',
							position: 'top attached',
							showProgress: 'bottom',
							classProgress: 'blue',
							actions:[
								{
									text: 'Si, Continuar',
									class: 'green',
									click: function() {
										$.toast({  position: 'bottom right', message:'Registrando...'});

										$.ajax({
											method: 'post',
											url: '/ventas/wsg/procesos-venta/registro-datos',
											data: { table: 'OrdenProduccion', datos: JSON.stringify({ven_ord_prod__ven_arc_id: jsn.datos.ven_arc_id })}
										}).done(function(response){

											$('#ContenedorPrincipalVentas').dimmer('hide');

											$("#Listado"+jsn.datos.ven_arc_tipo).data('kendoGrid').dataSource.read();

											if($("#ListadoOrdenProduccion").data('kendoGrid')){

												$("#ListadoOrdenProduccion").data('kendoGrid').dataSource.read();

											}

											modalRegistroOrdenProduccion(response.id);

										});
										
									}
								},
								{
									text: 'Cancelar',
									class: 'red',
									click: function() {

										$('#ContenedorPrincipalVentas').dimmer('hide');
										$.toast({position: 'bottom right', message:'Cancelado.'});

									}
								}
							]
						});

					}

				});

			}
		}).dimmer('show');

	}
	
	/* **************************************************************** */


	//---------------------- function de generar plantillas -------------------------//
	
	function GenerarContrato(){
		
		$.ajax({
			method: "POST",
			url: '/ventas/wsg/procesos-pdf-viewer/generar-pdf-contrato',
			data:{}
		}).done(function(jsn){
			
			$("#pdfViewerContrato").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-pdf-viewer/point");
			
		});
	}

	function GenerarProforma(){

		$.ajax({
			method: "POST",
			url: '/ventas/wsg/procesos-pdf-viewer/generar-pdf-proforma',
			data:{}
		}).done(function(jsn){
			
			$("#pdfViewerProforma").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-pdf-viewer/point-proforma");
			
		});

	}

	function GenerarOrdenProduccion(){

		$.ajax({
			method: "POST",
			url: '/ventas/wsg/procesos-pdf-viewer/generar-pdf-orden-produccion',
			data:{}
		}).done(function(jsn){
			
			$("#pdfViewerOrdenProducción").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-pdf-viewer/point-orden-produccion");
			
		});

	}

	function GenerarHarina(){

		$.ajax({
			method: "POST",
			url: '/ventas/wsg/procesos-pdf-viewer/generar-pdf-harina',
			data:{}
		}).done(function(jsn){
			
			$("#pdfViewerHarina").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-pdf-viewer/point-harina");
			
		});

	}
	
	
	//--------- funciones para generar componentes de fomantic y kendo jquery ------------//
	
	function ExcelKendoGrid(variable){
		
		$("#Listado"+variable).data("kendoGrid").saveAsExcel();
		
	}
	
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
					display: '<div class="ui basic teal label">Listando {0}-{1} de {2} registros</div>',
					empty: '<div class="ui basic red label">No se encontraron registros</div>'	
				}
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
			detailInit: (data.detailInit) ? function(e){ detailInitTableKendo(e, data.detailInit)} : '',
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
			height: (data.height) ? data.height : 300,
			columns: data.columns,
			dataBound: data.dataBound,
			dataBinding: data.dataBinding
		});
	}
	
	function InputDateTime(data){
		
		data.input.calendar({
			initialDate: data.setDate,
			today: (data.today) ? data.today : false,
			context: 'body',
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
    			forcePosition:true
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
            autoBind: false,
            noDataTemplate: '<div class="ui mini basic red label center aligned">Sin Datos</div>',
			optionLabelTemplate: '<div class="ui mini basic blue label fluid center aligned">'+objeto.option+'</div>',
			dataTextField: objeto.text,
			dataValueField: objeto.value,
			height: 400,
			template: (objeto.template) ? objeto.template : '',
			valueTemplate: (objeto.valueTemplate) ? objeto.valueTemplate : '',
            value: 0,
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
					parameterMap: function(options){
						
						let params = JSON.stringify($.makeArray(options));
						options = {};
						options.params = params;
                        options.table = objeto.table;
						
						return options;
					} 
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
	}

    function kendoMultiSelect(objeto){
		
		if (objeto.input.data("kendoMultiSelect")) {
			console.log('Ya existe el kendoMultiSelect '+ objeto.input.attr('id'));
			return false;
		}
	
		objeto.input.kendoMultiSelect({
			autoClose: false,
			enable: (objeto.enable) ? objeto.enable : true ,
			filter: "contains",
			fillMode: "flat",
            rounded: "large",
			autoBind: false,
            noDataTemplate: '<div class="ui mini basic red label center aligned">Sin Datos</div>',
            optionLabelTemplate: '<div class="ui mini basic blue label fluid center aligned">'+objeto.option+'</div>',
			dataTextField: objeto.text,
			dataValueField: objeto.value,
			height: 300,
			placeholder: objeto.placeholder,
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
					parameterMap: function(options){
						
						let params = JSON.stringify($.makeArray(options));
						options = {};
						options.params = params;
                        options.table = objeto.table;
						
						return options;
					} 
				}, 
				pageSize: 20, 
				serverPaging: true,
				serverFiltering: true,
				serverSorting: true,
                schema: {
					data: 'data',
					total: 'count'
				}
			},
			label: (objeto.label) ? { content: objeto.label } : false,
			change: objeto.change,
			optionLabel: objeto.option,
			select: objeto.select,
			deselect: objeto.deselect,
			close: objeto.close
		});

		objeto.input.data("kendoMultiSelect").wrapper.css('margin', 0);
		
	} // kendo Ui - Jquery
	
	function KendoEditor(objeto){
		
		if (objeto.input.data("kendoEditor")) {
			console.log('Ya existe el kendoEditor '+ objeto.input.attr('id'));
			return false;
		}
		
		objeto.input.kendoEditor({
			height: 500,
			placeholder: "Escribir Aquí...",
			tools: [
				{ name: "undo" , tooltip: "Atras" },
				{ name: "redo" , tooltip: "Adelante" },
				{ name: "bold" , tooltip: "Negrita" },
				{ name: "italic", tooltip: "Cursiva" },
				{ name: "underline", tooltip: "Subrayado" },
				{ name: "strikethrough", tooltip: "Tachado" },
				//{ name: "subscript", tooltip:"Subíndice" },
				//{ name: "superscript", tooltip: "Superíndice" },
				//{ name: "justifyLeft", tooltip: "Alinear Izquierda" },
				//{ name: "justifyCenter", tooltip: "Alinear Centro" },
				//{ name: "justifyRight", tooltip: "Alinear Derecha" },
				//{ name: "justifyFull", tooltip: "Justifica Texto" },
				//{ name: "insertUnorderedList", tooltip: "Lista Desordenada"},
				//{ name: "insertOrderedList", tooltip: "Lista Ordenada" },
				//{ name: "outdent", tooltip: "Reducir Sangria" },
				//{ name: "indent", tooltip: "Aumentar Sangria" },
				{ name: "createLink", tooltip: "Crear Enlace" },
				{ name: "unlink", tooltip:"Eliminar Enlace" },
				//{ name: "insertImage", tooltip: "Insertar Imagen" },
				//{ name: "insertFile", tooltip: "Insertar Archivo" },
				// { name: "tableProperties", tooltip: "Propiedades Tabla" },
				// { name: "tableCellProperties", tooltip: "Propiedades Celda" },
				// { name: "createTable", tooltip: "Insertar Tabla" },
				// { name: "addRowAbove", tooltip: "Agregar Fila Arriba" },
				// { name: "addRowBelow", tooltip: "Agregar Fila Abajo" },
				// { name: "addColumnLeft", tooltip: "Agregar Columna Izquierda" },
				// { name: "addColumnRight", tooltip: "Agregar Columna Derecha" },
				// { name: "deleteRow", tooltip:"Eliminar Fila" },
				// { name: "deleteColumn", tooltip: "Eliminar Columna" },
				// { name: "mergeCellsHorizontally", tooltip: "Combina Celdas Horizontales" },
				// { name: "mergeCellsVertically", tooltip: "Combina Celdas Verticales" },
				// { name: "splitCellHorizontally", tooltip: "Divide Celdas Horizontales" },
				// { name: "splitCellVertically", tooltip: "Divide Celdas Verticales" },
				// { name: "tableAlignLeft", tooltip: "Alinear Izquierda Tabla" },
				// { name: "tableAlignCenter", tooltip: "Alinear Centro Tabla" },
				// { name: "tableAlignRight", tooltip: "Alinear Derecha Tabla" },
				// { name: "viewHtml", tooltip: "Ver Html" },
				//{ name: "fontName", tooltip: "Cambiar Fuente" },
				//{ name: "fontSize", tooltip: "Cambiar Tamaño" },
				{ name: "foreColor", tooltip: "Color Texto" },
				{ name: "backColor", tooltip: "Color Fondo" },
				// { name: "print", tooltip: "Imprimir" },
				// { name: "pdf", tooltip: "Exportar Pdf" },
				// { name: "formatting", tooltip: "Formatos" },
				// { name: "cleanFormatting", tooltip: "Limpiar Formato" },
				// { name: "copyFormat", tooltip: "Copiar Formato" },
				// { name: "applyFormat", tooltip: "Aplicar Formato" },
				// { name: "insertHtml", tooltip: "Insertar Html" }
			]
		});
		
		//objeto.input.data("kendoEditor").wrapper.find('.k-editable-area').parent().css('max-width', '720px');
		//objeto.input.data("kendoEditor").wrapper.find('.k-editable-area').parent().css('height', '100%');
		

	} // kendo Ui - Jquery
	
	function kendoPdfViewer(objeto){

		console.log(objeto);
		
		if (objeto.input.data("kendoPDFViewer")) {
			console.log('Ya existe el kendoPDFViewer '+ objeto.input.attr('id'));
			return false;
		}
		
		objeto.input.kendoPDFViewer({
			pdfjsProcessing: {
				file: (objeto.file) ? objeto.file : '',
			},
			height: '100%',
			width: '100%',
			escale: objeto.scale,
			zoomMin: 1,
        	zoomMax: 1,
			toolbar: {
				items: (objeto.items) ? objeto.items : '',
			},
			messages: {
				defaultFileName: 'Documento',
				toolbar: {
					zoom: {
						actualWidth: "Anchura Actual",
						autoWidth: "Anchura Auto",
						fitToWidth: "Anchura total",
						fitToPage: "Anchura de Pagina",
						zoomIn: "Zoom Personalizado",
						zoomLevel: "Zoom nivel",
						zoomOut: "Alejamiento"
					},
					pager: {
						page: "Página",
						pages: "Páginas",
						first: "Primera Página",
						previous: "Página Anterior",
						next: "Página Siguiente",
						last: "Ultima Página",
						of: "de"
					},
					search: "Buscar"
				},
				dialogs: {
					search: {
						close: "Cerrar",
						dragHandle: "Mover",
						inputLabel: "Texto a Buscar",
						matchCase: "Match",
						next: "Siguiente",
						previous: "Anterior",
						of: "de"
					}
				},
				errorMessages: {
					notFound: "No se encontró el documento solicitado"
				}
			}
		});
		
	} // kendo Ui - Jquery
	
	function InputSearch(objeto){ // Fomantic Ui - Semantic
		
		objeto.input.search({
			preserveHTML : objeto.preserveHTML || false,
			//type: (objeto.category) ? objeto.category : 'standard',
			apiSettings: {
				url: objeto.url,
				data: { params: JSON.stringify([{"take":5,"skip":0,"page":1,"pageSize":5}]) }
			},
			fields:{
				results: 'data',
				title: (objeto.title) ? objeto.title : 'title',
				description: (objeto.description) ? objeto.description : 'description',
			},
			cache: objeto.cache || false,
			minCharacters : objeto.minCharacters || 0,
			maxResults: objeto.maxResults || 5,
			searchOnFocus: objeto.searchOnFocus || false,
			automatic: objeto.automatic || false,
			transition: 'drop',
			className: {
				animating : 'animating',
				active    : 'active',
				category  : 'category',
				empty     : 'empty',
				focus     : 'focus',
				hidden    : 'hidden',
				loading   : 'loading',
				results   : 'results',
				pressed   : 'down'
			},
			duration: 500,
			onSelect: objeto.onSelect,
			onResultsOpen: objeto.onResultsOpen,
			onResultsClose: objeto.onResultsClose,
			onResults: objeto.onResults,
			onResultsAdd: objeto.onResultsAdd,
			error : {
				source          : (objeto.error && objeto.error.source) || 'No se puede buscar. No se utilizó ninguna fuente y no se incluyó el módulo API semántica.',
				noResultsHeader : (objeto.error && objeto.error.noResultsHeader) || 'Sin resultados',
				noResults       : (objeto.error && objeto.error.noResults) || 'No se encontraron datos.',
				noTemplate      : (objeto.error && objeto.error.noTemplate) || 'No se especificó un nombre de plantilla válido.',
				oldSearchSyntax : (objeto.error && objeto.error.oldSearchSyntax) || 'La configuración de búsqueda de texto completo ha cambiado de nombre a Búsqueda de texto completo para mantener la coherencia; ajuste su configuración.',
				serverError     : (objeto.error && objeto.error.serverError) || 'Hubo un problema al consultar el servidor.',
				maxResults      : (objeto.error && objeto.error.maxResults) || 'Los resultados deben ser una matriz para usar la configuración maxResults.',
				method          : (objeto.error && objeto.error.method) || 'El método que llamaste no está definido.',
				noNormalize     : (objeto.error && objeto.error.noNormalize) || '"ignoreDiacritics" setting will be ignored. Browser does not support String().normalize(). You may consider including <https: cdn.jsdelivr.net="" npm="" unorm@1.4.1="" lib="" unorm.min.js=""> as a polyfill.'
			}
		});
    	
    }  // fomantic Ui - semantic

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
    
    function FormValidation2(objeto){  // fomantic Ui - semantic
		
		objeto.form.form({
			on: 'change',
			preventLeaving: true,
			inline: true,
			fields: objeto.rules,
			keyboardShortcuts: false,
			onSuccess: function(event, fields) {
				event.preventDefault(); // Prevenir el envío del formulario

				let loading = objeto.modal.dimmer({
					closable: true,
					displayLoader: true,
					loaderVariation: 'slow blue medium elastic',
					loaderText: 'Cargando...'
				}).dimmer('show');
				
				$.ajax({
					method: 'post',
					url: objeto.url,
					data: { datos: JSON.stringify(fields), table: objeto.table } 
				}).done(function(jsn){
					
					$.toast({
						class: (jsn.status == 1) ? 'error' : 'success',
						message: (jsn.status == 1) ? jsn.error : jsn.success,
						displayTime: 5000,
						showProgress: 'bottom',
						classProgress: 'black'
					});
					
					if(jsn.status == 1){

						objeto.form.form('add prompt', jsn.field, 'El valor ingresado ya existe');
					}
					
					if(jsn.status == 2){
						
						(!objeto.closeModal && objeto.closeModal != false) ?  objeto.modal.modal('hide') : '';
						(objeto.grid && objeto.grid.data('kendoGrid')) ? objeto.grid.data('kendoGrid').dataSource.read() : ''; 
						(objeto.view && objeto.view.data('kendoListView')) ? objeto.view.data('kendoListView').dataSource.read() : ''; 
						(!objeto.clear && objeto.clear != false) ? objeto.form.form('clear') : '';

						(objeto.success) ? objeto.success(jsn) : '';
						
					}
					
					loading.dimmer('hide');
					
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
			onValid: objeto.onValid,
			text: {
				and				   : 'y'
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
		
		let formValues = objeto.form.serializeArray(); // obtiene todos inputs y values que tengan asignado un name
		
		$.each(formValues, function(index, element){
			
			let validation = objeto.form.find('[name="'+element.name+'"]').data('validation'); // recibir las validaciones asignadas en data-validation
			
			(validation) ? objeto.form.form('add rule', element.name, validation.replace(/\s+/g, "").split(',')) : ''; // asignar las validaciones al form
			
			let optional = objeto.form.find('[name="'+element.name+'"]').data('optional'); // verificar si tiene el data-optional
			
			(optional) ? objeto.form.form('add rule', element.name, { optional: true }) : ''; // asignar el atributo optional dentro del form validation
			
		});

		objeto.form.on('keydown', 'input', function (event) {
			if (event.key === 'Enter') {
				event.preventDefault(); // Evita el envío del formulario
				
			}
		});

		
		
	}

	function SubirArchivosTemporales(input, type, dropZone){   // Recibe el input file y las filtraciones de archivo
	
		var extensions = [
			[],									// Valor "0" Sin filtros que acepte cualquier tipo de archivos
			[".jpg",".png", ".jpeg"],			// Valor "1" Filtro Extensiones Imagenes
			[".pdf", ".xml", ".doc", ".xlsx"]	// Valor "2" Filtro Extensiones Archivos
		];
		
		const id = input.attr('id');
		
		input.kendoUpload({
			async: {
				saveUrl: "/main/wsg/procesos-subir-archivos/cargar-archivos/",				// Ruta donde se procesa y se carga el archivo
				removeUrl: "/main/wsg/procesos-subir-archivos/remover-archivos/",				// Ruta donde se remueve el archivo
				autoUpload: true                    
			},
			validation: {
				allowedExtensions: type,	// Extensiones permitidos segun el valor de la variable "type"
			},
			multiple: false,
			dropZone: (dropZone) ? dropZone : input.parent(),
			localization: {
				select: "Seleccione o arrastre aquí el archivo a actualizar.",
				uploadFail: "Error, No se pudo subir el archivo. Intente de nuevo.",
				invalidFileExtension: "Error, Subir archivos con las siguientes extensiones: "+ type,
				uploadSuccess: "Se cargó con exito."
			},
			clear: function(e){
				console.log('clear');
			},
			error: function(e){
				console.log('error');
			},
			select: function(e){
				console.log('select');
			},
			remove: function(e){

				let _fileArchivoNombreUpload = $('#'+id+'_Name').val().split(',');
				let _fileArchivoExtUpload = $('#'+id+'_Ext').val().split(',');
				let _fileArchivoTmp = $('#'+id+'_File').val().split(',');
				
				let indice = _fileArchivoNombreUpload.indexOf(e.files[0].name);
				
				RemoverArchivoTemporal(e.files[0].uid,_fileArchivoTmp[indice], id);
				
				_fileArchivoNombreUpload.splice(indice, 1);
				_fileArchivoExtUpload.splice(indice, 1);
				_fileArchivoTmp.splice(indice, 1);
				
				$('#'+id+'_Name').val(_fileArchivoNombreUpload);
				$('#'+id+'_Ext').val(_fileArchivoExtUpload);
				$('#'+id+'_File').val(_fileArchivoTmp);
				
				
				console.log('remove');
				
			},
			upload: function(e){
				console.log('upload');
			},
			pause: function(e){
				console.log('pause');
			},
			complete: function(e){
				console.log('complete');
			},
			success: function (e){
				
				if(e.operation === 'upload'){
					
					let jsnFileName = JSON.parse(e.XMLHttpRequest['responseText']);

					//-------------------------------------------------Nombres----------------------------------------------------------------------------------//
					
					var _fileArchivoNombreUpload = 	$('#'+id+'_Name').val().split(',');
					
					(_fileArchivoNombreUpload != '') ? _fileArchivoNombreUpload.push(jsnFileName['nombre']) : _fileArchivoNombreUpload = jsnFileName['nombre'];
					
					$('#'+id+'_Name').val(_fileArchivoNombreUpload);
					
					//-------------------------------------------------Extensiones-------------------------------------------------------------------------------//
					
					var _fileArchivoExtUpload = $('#'+id+'_Ext').val().split(',');
					
					(_fileArchivoExtUpload != '') ? _fileArchivoExtUpload.push(jsnFileName['extencion']) : _fileArchivoExtUpload = jsnFileName['extencion'];
					
					$('#'+id+'_Ext').val(_fileArchivoExtUpload);
					
					//--------------------------------------------------Archivos--------------------------------------------------------------------------------//
					
					var _fileArchivoTmp = $('#'+id+'_File').val().split(',');
					
					(_fileArchivoTmp != '') ? _fileArchivoTmp.push(jsnFileName['file']) : _fileArchivoTmp = jsnFileName['file'];
					
					$('#'+id+'_File').val(_fileArchivoTmp);
					
					//------------------------------------------------------------------------------------------------------------------------------------------//
					
					$.toast({
						class: 'success',
						showIcon: 'check',
						message: e.files[0].name,
						showProgress: 'bottom',
						classProgress: 'black'
					});
				}
				
				if(e.operation === 'remove'){
					
					$.toast({
						class: 'warning',
						showIcon: 'trash',
						message: e.files[0].name,
						showProgress: 'bottom',
						classProgress: 'black'
					});
					
				}
				
				console.log('success');
				
			}
		});
		
		$(".k-dropzone").hide(); // ocultar la dropzone donde se sube los archivos, esto se usa cuando tenemos el diseño de semantic.
	}

	function RemoverArchivoTemporal(uid,tmp, id, kendo){
	
		let _fileArchivoTmp = $('#'+id+'_File').val().split(',');
		
		let _fileArchivoExtUpload = $('#'+id+'_Ext').val().split(',');
		
		let _fileArchivoNombreUpload = 	$('#'+id+'_Name').val().split(',');
		
		let index;
		
		$.each( _fileArchivoTmp, function( key, value ) {
			
			(value == tmp) ? index = key : '';
			
		});
		
		$.ajax({
			method: 'POST',
			url: '/main/wsg/procesos-subir-archivos/borrar-archivo',
			data: {archivo: _fileArchivoTmp[index] +'|'+_fileArchivoExtUpload[index] + '|' + _fileArchivoNombreUpload[index]}
			
		}).done(function(jsn) {
			
			if(jsn.status == 2){
				
				_fileArchivoTmp.splice(index, 1);
				_fileArchivoExtUpload.splice(index, 1);
				_fileArchivoNombreUpload.splice(index, 1);
				$('#'+id+'_File').val(_fileArchivoTmp);
				$('#'+id+'_Ext').val(_fileArchivoExtUpload);
				$('#'+id+'_Name').val(_fileArchivoNombreUpload);
				
				if(kendo){
					
					let source = $("#"+id).data("kendoUpload");
					source.removeFileByUid(uid);
				}
				
				$("#"+uid).transition({
					animation: 'browse right',
					onComplete: () => {
						$("#"+uid).remove();
					}
				});
				
			}
			
		});
		
	}

	function DescargarArchivoTemporal(tmp,id){
	
		let _fileArchivoTmp = $('#'+id+'_File').val().split(',');
		
		let _fileArchivoExtUpload = $('#'+id+'_Ext').val().split(',');
		
		let _fileArchivoNombreUpload = 	$('#'+id+'_Name').val().split(',');
		
		let index;
		
		$.each( _fileArchivoTmp, function( key, value ) {
			
			(value == tmp) ? index = key : '';
			
		});
		
		$.fileDownload('/main/wsg/procesos-subir-archivos/descargar-archivo-temporal',{
			data:{archivo: _fileArchivoTmp[index] +'|'+_fileArchivoExtUpload[index] + '|' + _fileArchivoNombreUpload[index]},
			httpMethod: 'POST'
		});
		
	}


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
	
	//----------------------------------------------------------------------//
	
	function ModalAcciones(data){
		let modal = $.modal({
			autofocus: false,
			closable: false,
			title: data.title,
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
    
    //----------------- Funciones de Validaciones --------------------------//
    
    function ValidacionInput(objeto){
    	
    	objeto.input.on('input', function() {
			// Obtener el valor del input
			let valor = $(this).val();
			// Limitar el número máximo de caracteres
			let maxLength = objeto.max; // Cambiar al máximo de caracteres deseado
			
			if (valor.length > maxLength) {
				// Si el valor excede el máximo de caracteres, truncarlo
				valor = valor.slice(0, maxLength);
				
				objeto.input.closest('.field').transition({
					animation: 'shake',
					queue: false
				});
				
			}
			
			// Validar si el valor contiene solo números
			if(objeto.type == 1){
				if (/[^A-Za-z\sáéíóúÁÉÍÓÚ]/.test(valor)) {
					// Si contiene caracteres no permitidos, eliminarlos del valor
					valor = valor.replace(/[^A-Za-z\sáéíóúÁÉÍÓÚ]/g, '');
					
					objeto.input.closest('.field').transition({
						animation: 'shake',
						queue: false
					});
				}
			}
			
			// Validar si el valor contiene solo letras mayúsculas, minúsculas, espacios y tildes
			if(objeto.type == 2){  
				if (/[^0-9]/.test(valor)) {
					// Si contiene caracteres no numéricos, eliminarlos del valor
					valor = valor.replace(/[^0-9]/g, '');
					
					objeto.input.transition({
						animation: 'shake',
						queue: false
					});
				}
			}
			
			// Actualizar el valor del input
			$(this).val(valor);
		
		});
    	
    }
    
    function ValidacionNumerico(objeto){
		objeto.input.on('input', function() {
			// Obtener el valor del input
			var valor = $(this).val();
			// Limitar el número máximo de caracteres
			var maxLength = objeto.max; // Cambiar al máximo de caracteres deseado
			
			if (valor.length > maxLength) {
				// Si el valor excede el máximo de caracteres, truncarlo
				valor = valor.slice(0, maxLength);
				
				objeto.input.transition({
					animation: 'shake',
					queue: false
				});
				
			}
			// Validar si el valor contiene solo números
			if (/[^0-9]/.test(valor)) {
				// Si contiene caracteres no numéricos, eliminarlos del valor
				valor = valor.replace(/[^0-9]/g, '');
				objeto.input.transition({
					animation: 'shake',
					queue: false
				});
				
			}
			// Actualizar el valor del input
			$(this).val(valor);
		
		});
		
	}
	
	function ValidacionTexto(objeto){
		
		objeto.input.on('input', function() {
			// Obtener el valor del input
			var valor = $(this).val();
			// Limitar el número máximo de caracteres
			var maxLength = objeto.max; // Cambiar al máximo de caracteres deseado
			
			if (valor.length > maxLength) {
				// Si el valor excede el máximo de caracteres, truncarlo
				valor = valor.slice(0, maxLength);
				
				objeto.input.closest('.field').transition({
					animation: 'shake',
					queue: false
				});
			}
			
			// Validar si el valor contiene solo letras mayúsculas, minúsculas, espacios y tildes
			if (/[^A-Za-z\sáéíóúÁÉÍÓÚ]/.test(valor)) {
				// Si contiene caracteres no permitidos, eliminarlos del valor
				valor = valor.replace(/[^A-Za-z\sáéíóúÁÉÍÓÚ]/g, '');
				
				objeto.input.closest('.field').transition({
					animation: 'shake',
					queue: false
				});
				
			}
			// Actualizar el valor del input
			$(this).val(valor);
			
		});
		
	}
	
	function filterFloat(evt,input){
		// Obtener el valor del input
		var valor = $(input).val();
		// Limitar el número máximo de caracteres
		var maxLength = 10; // Cambiar al máximo de caracteres deseado
		if (valor.length > maxLength) {
			// Si el valor excede el máximo de caracteres, truncarlo
			valor = valor.slice(0, maxLength);
			$(input).closest('.field').transition({
				animation: 'shake',
				queue: false
			});
			return false;
		}

		// Backspace = 8, Enter = 13, ‘0′ = 48, ‘9′ = 57, ‘.’ = 46, ‘-’ = 43
		var key = window.Event ? evt.which : evt.keyCode;    
		var chark = String.fromCharCode(key);
		var tempValue = input.value+chark;
		if(key >= 48 && key <= 57){
			if(filter(tempValue)=== false){
				return false;
			}else{       
				return true;
				
			}
			
		}else{
			if(key == 8 || key == 13 || key == 0) {     
				return true;              
				
			}else if(key == 46){
				if(filter(tempValue)=== false){
					return false;
					
				}else{       
					return true;
					
				}
				
			}else{
				return false;
				
			}
			
		}
		
	}
	
	function filter(__val__){
		var preg = /^([0-9]+\.?[0-9]{0,2})$/; 
		if(preg.test(__val__) === true){
			return true;
			
		}else{
			return false;
			
		}
		
	}
	
	function htmlEntityDecode(str) {
		let txt = document.createElement("textarea");
		txt.innerHTML = str;
		return txt.value;
	}






     //--------------------------------------------------------//

	// function ContenidoModal(content, depth = 0) {
		
	// 	if (!content || typeof content !== 'object') {
	// 		console.warn('Contenido no es iterable:', content);
	// 		return;
	// 	}
		
	// 	const MAX_DEPTH = 10;
	// 	if (depth > MAX_DEPTH) {
	// 		console.error('Profundidad máxima de recursión alcanzada');
	// 		return;
	// 	}
		
	// 	const items = Array.isArray(content) ? content : [content];
	// 	let html = '';

	// 	$.each(items, function(index, element) {
	// 		if (!element || !element.type) {
	// 			console.warn('Elemento sin tipo:', element);
	// 			return;
	// 		}
			
	// 		const type = element.type.toLowerCase();
		
	// 		switch (type) {
    //         	case 'segments':
    //         	case 'segment':
    //         	case 'expansion':
    //             	if (element.content) {
    //                 	renderElementHtml(element);
    //             	}
    //             	break;
	// 			case 'form':
	// 			case 'fields':
    //             	if (element.fields) {
    //                 	//ContenidoModal(element.fields, depth + 1);
    //             	}
    //             	break;
	// 			default:
    //             	//console.log('Elemento no manejado:', type);
    //             	break;
	// 		}
	// 	});
	// }

	// function renderElementHtml(element){

	// 	let attrs = '';

	// 	if(element.attributes){

	// 		let attrs = Object.entries(element.atributos)
	// 			.filter(([_, value]) => value !== undefined && value !== '')
	// 			.map(([key, value]) => `${key}="${value}"`)
	// 			.join(' ');

	// 	}


	// 	let html = '';

	// 	const type = element.type.toLowerCase();

	// 	switch(type){
	// 		case 'segments':
	// 		case 'segment':
	// 		case 'fields':
	// 			html += '<div '+ attrs +'>'+ ((element.content) ? ContenidoModal(element.content) : '') +'</div>';
	// 			break;
	// 		case 'form':
	// 			html += '<form '+ attrs +'>'+ ((element.fields) ? ContenidoModal(element.fields) : '') +'</form>'
	// 			break;
	// 		case 'text':
	// 			html += '<input '+ attrs +'">';
	// 			html += '<div class="ui icon input '+ ((field.class) || '')  +'"><input type="text" class="'+ ((field.classInput) || '')  +'" name="'+ field.name +'" value="'+ ((field.value) || '') +'" placeholder="'+ ((field.placeholder) || field.label) +'" '+ ((field.readonly) ? 'readonly' : '')+' >'+ icon +'</div></div>';
	// 			break;
	// 		case 'select':
	// 			html += '<select '+ attrs +'></select>';
	// 			break;


	// 	}

	// 	return html;

	// }

	// function generateFieldHTML(element, parentIsForm = false, depth = 0) {
	// 	const type = element.type.toLowerCase();

	// 	switch (type) {
	// 		// Caso 1: Formularios
	// 		case 'form':
	// 			const formAttrs = getAttributes(element.formAttrs || {});
	// 			return `
	// 				<form ${formAttrs}>
	// 					${ContenidoModal(element.fields, depth + 1, true)}
	// 				</form>
	// 			`;

	// 		// Caso 2: Estructuras anidadas
	// 		case 'segments':
	// 		case 'segment':
	// 		case 'expansion':
	// 			return `
	// 				<div class="${type}">
	// 					${ContenidoModal(element.content, depth + 1, parentIsForm)}
	// 				</div>
	// 			`;

	// 		// Caso 3: Grupos de campos
	// 		case 'fields':
	// 			return ContenidoModal(element.fields, depth + 1, parentIsForm);

	// 		// Caso 4: Campos de formulario (text, hidden, etc.)
	// 		case 'text':
	// 		case 'hidden':
	// 		case 'password':
	// 		case 'email':
	// 			const icon = element.icon ? `<i class="${element.icon} icon"></i>` : '';
	// 			const inputAttrs = getAttributes({
	// 				type: element.type,
	// 				class: element.classInput,
	// 				name: element.name,
	// 				value: element.value,
	// 				placeholder: element.placeholder || element.label,
	// 				readonly: element.readonly ? 'readonly' : undefined
	// 			});

	// 			const inputHTML = `
	// 				<div class="ui icon input ${element.class || ''}">
	// 					<input ${inputAttrs}>
	// 					${icon}
	// 				</div>
	// 			`;

	// 			// Render condicional de label y contenedor
	// 			if (!parentIsForm) return inputHTML;

	// 			const label = (element.label || element.placeholder) 
	// 				? `<label>${element.label || element.placeholder}</label>` 
	// 				: '';
				
	// 			const wideClass = element.field?.wide ? `${element.field.wide} wide` : '';
	// 			return wideClass || element.class
	// 				? `<div class="field ${wideClass}">${label}${inputHTML}</div>`
	// 				: `${label}${inputHTML}`;

	// 		// Añade más tipos aquí (select, button, etc.)
	// 		default:
	// 			console.warn(`Tipo no manejado: ${type}`);
	// 			return '';
	// 	}
	// }
	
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

			let modal = modalRegistroObjeto(objeto.modal, jsn.datos);

			(objeto.data.ajax?.load) ? objeto.data.ajax?.load(jsn) : '';

			return modal;

		});

	}

	function modalRegistroObjeto(modal, datos){

		let modalRegistro = $.modal({
			title: '<h4 class="ui header"><i class="'+ ((modal.title?.icon) || 'settings') +' icon"></i><div class="content">'+ ((modal.title?.content) || 'Registro')+'<div class="sub header">Detalles de registro</div></div></h4>',
			classTitle: modal.classTitle ?? '',
			closable: modal.closable ?? false,
			closeIcon: modal.closeIcon ?? false,
			autofocus: modal.autofocus ?? false,
			blurring: modal.blurring ?? false,
			allowMultiple: modal.allowMultiple ?? false,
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

		return [modalRegistro, datos];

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
			case 'numerictextbox':
				let numerictextbox = kendoNumericTextBox({
						input: modal.find('#'+ ((component.id) || component.name)),
						numerictextbox: component.numerictextbox
					});				

					if(form != ''){

						form.form('add fields', {  [component.name] : { identifier: component.name, ...component.validation } });

					}

					if(!datos || !datos[component.name]){
						return numerictextbox;
					}

					numerictextbox.value(datos[component.name]);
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
            case 'spreadsheet':

                KendoSpreadsheet({
                    input: modal.find('#'+ ((component.id) || component.name)),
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
				html += '<div class="field '+ ((field.field?.wide) ? field.field.wide + ' wide' : '') +'"><input id="'+ ((field.id) || field.name) +'" name="'+ field.name+'"/></div>';
				break;
			case 'numerictextbox':
				html += '<div class="field '+ ((field.field?.wide) ? field.field.wide + ' wide' : '') +'"><input id="'+ ((field.id) || field.name) +'" name="'+ field.name+'"/></div>';
				break;
			case 'select':

				html += '<div class="field '+ ((field.field?.wide) ? field.field.wide + ' wide' : '') +'"><select id="'+ ((field.id) || field.name) +'" class="ui vertically fitted segment" name="'+field.name+'"></select></div>';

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
			case 'pan':

				html += '<div id="'+ ((field.labelId) || '') +'">';

				break;
			case 'radiogroup':

				html += '<div class="field '+ ((field.field?.wide) ? field.field.wide + ' wide' : '') +'"><label>'+ ((field.label) || '&nbsp;') +'</label><div id="'+ ((field.id) || field.name) +'" class="'+ ((field.class) || '') +'"></div></div>';

				break;
			case 'checkboxgroup':

				html += '<div class="field '+ ((field.field?.wide) ? field.field.wide + ' wide' : '') +'"><div id="'+ ((field.id) || field.name) +'" class="'+ ((field.class) || '') +'"></div></div>';

			break;
			case 'checkbox':

				html += '<div class="field '+ ((field.field?.wide) ? field.field.wide + ' wide' : '') +'"><input id="'+ ((field.id) || field.name) +'" class="'+ ((field.class) || '') +'"></div>';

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
			title: '<h1 class="ui icon huge header"><i class="yellow exclamation triangle icon"></i><div class="content">Actualizar Estado<div class="sub header"><cite>Esta modificación quedará registrada como hecha por tu usuario, Continuar la actualización a estado: <span class="ui text">'+ 'Estado' +'</span> </cite></div></div</h1>',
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
						url: '/ventas/wsg/procesos-venta/actualizar-estado',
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

        objeto.input.data("kendoExpansionPanel").wrapper.addClass("ui fluid teal fitted segment raised");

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
			dataSource: new kendo.data.DataSource({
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
	
		objeto.input.kendoMultiSelect({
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
			dataSource: new kendo.data.DataSource({
				transport: {
					read: {
						url: objeto.multiselect.dataSource.transport.read.url ?? '', // URL para leer los datos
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
			label: objeto.multiselect.label ?? null, // Etiqueta del componente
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
				appendTo: objeto.select.popup?.appendTo ?? document.body, // Elemento al que se adjunta el menú desplegable
				origin: objeto.select.popup?.origin ?? 'bottom left', // Origen del menú desplegable
				position: objeto.select.popup?.position ?? 'top left"', // Posición del menú desplegable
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
		});

		objeto.input.data("kendoMultiSelect").wrapper.css('margin', 0);
		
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
			fillMode: objeto.textbox.fillMode ?? 'solid', // Modo de relleno del componente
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

	function kendoNumericTextBox(objeto){

		if (objeto.input.data("kendoNumericTextBox")) {
			console.log('Ya existe el kendoNumericTextBox '+ objeto.input.attr('id'));
			return false;
		}

		let numerictextbox = objeto.input.kendoNumericTextBox({
			autoAdjust: objeto.numerictextbox.autoAdjust ?? true, // Ajuste automático del valor
			culture: objeto.numerictextbox.culture ?? 'es-ES', // Configuración regional
			decimals: objeto.numerictextbox.decimals ?? null, // Número de decimales permitidos
			downArrowText: objeto.numerictextbox.downArrowText ?? 'Disminuir valor', // Texto para el botón de disminuir
			factor: objeto.numerictextbox.factor ?? '1', // Factor de multiplicación
			fillMode: objeto.numerictextbox.fillMode ?? 'solid', // Modo de relleno del componente
			format: objeto.numerictextbox.format ?? 'n', // Formato del número
			inputMode: objeto.numerictextbox.inputMode ?? 'text', // Modo de entrada
			label: objeto.numerictextbox.label ?? { // Configuración de la etiqueta
				content: objeto.numerictextbox.label?.content ?? '', // Contenido de la etiqueta
				floating: objeto.numerictextbox.label?.floating ?? false // Etiqueta flotante
			},
			max: objeto.numerictextbox.max ?? null, // Valor máximo permitido
			min: objeto.numerictextbox.min ?? null, // Valor mínimo permitido
			placeholder: objeto.numerictextbox.placeholder ?? '', // Texto de marcador de posición
			prefixOptions: objeto.numerictextbox.prefixOptions, // Opciones de prefijo
			round: objeto.numerictextbox.round ?? true, // Redondear el valor
			rounded: objeto.numerictextbox.rounded ?? 'medium', // Bordes redondeados
			selectOnFocus: objeto.numerictextbox.selectOnFocus ?? false, // Seleccionar texto al enfocar
			size: objeto.numerictextbox.size ?? 'medium', // Tamaño del componente
			spinners: objeto.numerictextbox.spinners ?? true, // Mostrar botones de incremento/decremento
			step: objeto.numerictextbox.step ?? 1, // Incremento/decremento por paso
			suffixOptions: objeto.numerictextbox.suffixOptions, // Opciones de sufijo
			upArrowText: objeto.numerictextbox.upArrowText ?? 'Incrementar valor', // Texto para el botón de incrementar
			value: objeto.numerictextbox.value ?? null, // Valor inicial
			change: objeto.numerictextbox.change, // Evento al cambiar el valor
			spin: objeto.numerictextbox.spin // Evento al usar los botones de incremento/decremento
		}).data('kendoNumericTextBox');

		return numerictextbox;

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
				endless: objeto.grid.scrollable?.endless ?? false // Habilitar desplazamiento infinito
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

			














		// 	autoBind: (data.autoBind !== '') ? data.autoBind : true,
		// 	toolbar: (data.template) ? [{ template: data.template }] : '',
		// 	excel: {
		// 		allPages: true,
		// 		filterable: true,
		// 		filename: "Name.xlsx" 
				
		// 	},
		// 	excelExport: function(e) {
		// 		var sheet = e.workbook.sheets[0];
		// 		sheet.title = 'Registros '+data.variable;
				
		// 	},
		// 	dataSource: new kendo.data.DataSource({
		// 		transport: {
		// 			read: {
		// 				url: data.url,
		// 				dataType: "jsonp",
		// 				type:'post'
						
		// 			},
		// 			parameterMap: data.parameterMap
		// 		},
		// 		pageSize: 50,//100
		// 		serverPaging: true,
		// 		serverFiltering: true,
		// 		serverSorting: true,
		// 		schema: {
		// 			data: 'data',
		// 			total: 'count',
		// 			model: data.fields
		// 		},
		// 	}),
		// 	detailInit: (data.detailInit) ? data.detailInit : '',
		// 	columns: data.columns,
		// 	height: data.height,
		// 	filterable: {
		// 		messages: {
		// 			info: "Filtrar Lista:", // sets the text on top of the Filter menu
		// 			filter: "Filtrar", // sets the text for the "Filter" button
		// 			clear: "Limpiar", // sets the text for the "Clear" button
		// 			isTrue: "custom is true", // sets the text for "isTrue" radio button
		// 			isFalse: "custom is false", // sets the text for "isFalse" radio button
		// 			and: "Y",
		// 			or: "O"
					
		// 		},
		// 		operators: {
		// 			string: {
		// 				eq: "Igual a",
		// 				neq: "No es igual a",
		// 				startswith: "Empieza con",
		// 				contains: "Contiene",
		// 				endswith: "Termina con"
						
		// 			},
		// 			number: {
		// 				eq: "Igual a",
		// 				neq: "No es igual a",
		// 				gte: "Es mayor o igual a",
		// 				gt: "Es mayor que",
		// 				lte: "Es menor o igual que",
		// 				lt: "Es menor que"
						
		// 			},
		// 			date: {
		// 				eq: "Es igual a",
		// 				neq: "No es igual a",
		// 				gte: "Es después o igual a",
		// 				gt: "Es después",
		// 				lte: "Es anterior o igual a",
		// 				lt: "Es anterior a"
						
		// 			},
		// 			enums: {
		// 				eq: "Es igual a",
		// 				neq: "No es igual a"
						
		// 			}
					
		// 		}
				
		// 	},
		// 	groupable: (data.groupable) ? { messages: { empty: "Arrastre o Seleccione" } } : false,
		// 	scrollable: {
		// 		endless: true
		// 	},
		// 	sortable: {
		// 		mode: "multiple",
		// 		allowUnsort: true
		// 	},
		// 	pageable: {
		// 		refresh: true,
		// 		previousNext: false,
		// 		numeric: false,
		// 		messages: {
		// 			display: '<div class="ui basic teal label">Listando {0}-{1} de {2} registros</div>',
		// 			empty: '<div class="ui basic red label">No se encontraron registros</div>'	
		// 		}
		// 	},
		// 	columnMenu: {
		// 		autoSize: true,
		// 		componentType: "modern",
		// 		messages: {
		// 			columns: "Elegir Columnas",
		// 			filter: "Filtros",
		// 			apply: "Aplicar",
		// 			reset: "Limpiar",
		// 			sortAscending: "Orden Ascendente (asc)",
		// 			sortDescending: "Orden Descendente (desc)",
		// 			and: "Y",
		// 			or: "O"
					
		// 		}
				
		// 	},
		// 	reorderable: (data.reorderable) ?  { rows : { clickMoveClick: true } } : false,
		// 	rowReorder: function(e) {

		// 		$.toast({
		// 			message: 'Reordenaste una fila',
		// 			class : 'teal',
		// 			className: {
		// 				toast: 'ui message'
		// 			}
		// 		});
			
		// 	},
		// 	dataBound: data.dataBound
			
		}).data("kendoGrid");
		
		objeto.input.find('table').css('min-width', '100%');
		objeto.input.find('.k-toolbar-item').css('width', '100%');
		
	} // Kendo Ui - Jquery

	function kendoDataSourceNuevo(objeto){

		return new kendo.data.DataSource({
			aggregate: objeto.aggregate, // Configuración de agregados
			autoSync: objeto.autoSync ?? false, // Sincronización automática
			batch: objeto.batch ?? false, // Procesamiento en lotes
			data: objeto.data ?? [], // Datos iniciales
			filter: objeto.filter, // Filtros aplicados
			group: objeto.group, // Agrupación de datos
			groupPaging: objeto.groupPaging ?? false, // Paginación por grupos
			inPlaceSort: objeto.inPlaceSort ?? false, // Ordenamiento en el lugar
			offlineStorage: objeto.offlineStorage, // Almacenamiento offline
			page: objeto.page, // Página inicial
			pageSize: objeto.pageSize, // Tamaño de página
			schema: {
				type: objeto.schema?.type ?? 'json', // Tipo de esquema
				total: objeto.schema?.total ?? 'total', // Total de registros
				parse: objeto.schema?.parse, // Función de parseo
				model: objeto.schema?.model, // Modelo de datos
				groups: objeto.schema?.groups, // Grupos en el esquema
				errors: objeto.schema?.errors ?? 'errors', // Manejo de errores
				data: objeto.schema?.data ?? 'data', // Datos en el esquema
				aggregates: objeto.schema?.aggregates ?? 'aggregates' // Agregados en el esquema
			},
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
		
	}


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