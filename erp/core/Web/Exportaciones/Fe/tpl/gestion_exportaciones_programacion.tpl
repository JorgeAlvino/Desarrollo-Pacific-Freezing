<div style="width: 100%; background: white; height: 100%" id="ContenedorPrincipalExportacionesProgramacion">

	<div class="ui stackable segment basic raised menu grid computer only" id="menuGeneralProgramacion"  style="margin: 0;">
		<div class="item header active"><i class="laptop icon"></i> Modulo Programación | Administrador</div>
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

						TableKendo({
							variable: tabPath,
							input: $("#Listado" + tabPath),
							height: "calc(100%)",
							url: '/ventas/wsg/procesos-venta/listado-datos',
							template: '<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabPath +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>'+
									  '<a class="ui looping pulsating transition blue icon label" onclick="modalAccionesProgramacion();"><i class="eye icon"></i> Movimientos</a>',
							parameterMap: function(options){
								
								let params = JSON.stringify($.makeArray(options));
								
								options = {};
								options.params = params;
								options.table = 'Programacion';
								
								return options;
							},
							fields: {
								id: 'ven_prog_id',
								fields: {
									ven_prog_semana: { type: 'string', editable: false },
									ven_prog_semana_inicio: { type:  'date', editable: false },
									ven_prog_semana_final: { type: 'date', editable: false }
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
											template: '<a class="ui blue icon label" data-content="Editar" data-variation="tiny blue" data-position="left center" onclick="modalProgramacion(#= ven_prog_id #);"><i class="edit outline icon"></i></a>',
											hidden: false, sortable: false, filterable: false
										}
									]
								},
								{
									title: "Listado Programación",
									headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Programación</div>',
									headerAttributes: { style: "background: white; text-align: center; color: blue;"},
									//sticky: true, stickable: true,
									columns: [
										{
											field: "ven_prog_semana", title: 'Semana', width: 150, attributes:{ style: "text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Semana</div>',
											hidden: false, sortable: false, filterable: true
										},
										{
											field: "ven_prog_semana_inicio", title: 'Destino', width: 300, attributes:{ style: "text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Fecha Semana Inicio</div>',
											hidden: false, sortable: false, filterable: true, format: "{0:D}"
										},
										{
											field: "ven_prog_semana_final", title: 'Destino', width: 300, attributes:{ style: "text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Fecha Semana Final</div>',
											hidden: false, sortable: false, filterable: true, format: "{0:D}"
										},
										{
											field: "", title: 'Revisión', width: 150, attributes:{ style: "text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Revisión</div>',
											//template: '<div class="ui label small # if(ven_prog_v_orden.split(",").at(-1) == 0) { # orange "> Original # } else {  # green"> Revisión #= ven_prog_v_orden.split(",").at(-1) # # } # </div>',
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
										options.table = 'ProgramacionOrdenProduccion';
										options.programacion = e.data.ven_prog_id;
										
										return options;
									},
									fields: {
										id: 'ven_prog_ord_prod_id',
										fields: {
										}
									},
									columns: [
										{
											title: "",
											headerTemplate: '<div class="ui fluid violet top attached label" style="height: 100%;">Ordenes de Producción Programados - Semana: '+e.data.ven_prog_semana+'</div>',
											headerAttributes: { style: "background: white; text-align: center; color: blue;"},
											columns: [
												{
													field: "ven_arc_numero", title: 'Estado', width: 150, attributes:{ style: "text-align: center;" },
													headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid violet basic top attached label" style="height: 100%;">Número</div>',
													hidden: false, sortable: false, filterable: true
												},
												{
													field: "ven_prog_ord_prod_contenedor", title: 'Version', width: 300, attributes:{ style: "text-align: center;" },
													headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid violet basic top attached label" style="height: 100%;">Contenedores</div>',
													hidden: false, sortable: false, filterable: true
												},
												{
													field: "ven_ord_prod_cliente", title: 'Estado', width: 300, attributes:{ style: "text-align: center;" },
													headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid violet basic top attached label" style="height: 100%;">Cliente</div>',
													hidden: false, sortable: false, filterable: true
												},
												{
													field: "ven_ord_prod_destino", title: 'Estado', width: 300, attributes:{ style: "text-align: center;" },
													headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid violet basic top attached label" style="height: 100%;">Destino</div>',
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
												options.table = 'ProgramacionOrdenProduccionProducto';
												options.programacionOrdenProduccion = e.data.ven_prog_ord_prod_id;
												options.excel = 1;
												
												return options;
											},
											fields: {
												id: 'ven_prog_ord_prod_prodc_id',
												fields: {
												}
											},
											columns: [
												{
													title: "",
													headerTemplate: '<div class="ui fluid olive top attached label" style="height: 100%;">Productos Programados - Orden Producción: '+e.data.ven_arc_numero+'</div>',
													headerAttributes: { style: "background: white; text-align: center; color: blue;"},
													columns: [
														{
															field: "ven_ord_prod_prodc_titulo", title: 'Título', width: 150, attributes:{ style: "text-align: center;" },
															headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid olive basic top attached label" style="height: 100%;">Título</div>',
															hidden: false, sortable: false, filterable: true
														},
														{
															field: "art_codigo", title: 'Código', width: 300, attributes:{ style: "text-align: center;" },
															headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid olive basic top attached label" style="height: 100%;">Código</div>',
															hidden: false, sortable: false, filterable: true
														},
														{
															field: "ven_prog_ord_prod_prodc_cantidad", title: 'Cantidad', width: 300, attributes:{ style: "text-align: center;" },
															headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid olive basic top attached label" style="height: 100%;">Cantidad</div>',
															hidden: false, sortable: false, filterable: true
														},
														{
															field: "ven_prog_ord_prod_prodc_bulto", title: 'Bulto', width: 300, attributes:{ style: "text-align: center;" },
															headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid olive basic top attached label" style="height: 100%;">Destino</div>',
															hidden: false, sortable: false, filterable: true
														},
														{
															field: "ven_prog_ord_prod_prodc_peso_bruto", title: 'Peso Bruto', width: 300, attributes:{ style: "text-align: center;" },
															headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid olive basic top attached label" style="height: 100%;">Peso Bruto</div>',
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
										
									}
								});

							},
							dataBound: function (e) {
								UpdateMDL();

								$('.label.icon').popup();
								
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

										TableKendo({
											variable: tabRegistro,
											input: $("#Listado" + tabRegistro),
											height: "calc(100%)",
											url: '/exportaciones/wsg/procesos-exportaciones/listado-datos',
											template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroNave();"><i class="plus icon"></i> Nuevo Registro </a>'+
													'<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabRegistro +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>',
											parameterMap: function(options){
												
												let params = JSON.stringify($.makeArray(options));
												
												options = {};
												options.params = params;
												options.table = 'ExportacionesNave';
												
												return options;
											},
											fields: {
												id: 'exp_nav_id',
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
															field: "", title: "", width: 150, attributes:{ style: "text-align: center;"}, headerAttributes: { style: "text-align: center;" },
															headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Acciones</div>',
															template: '# if(edo_id != 7) { # '+ 
																		'<a class="ui blue icon label" data-content="Editar" data-variation="tiny blue" data-position="left center" onclick="modalRegistroNave(#= exp_nav_id #);"><i class="edit outline icon"></i></a>'+
																		'<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="modalEliminarNave(#= exp_nav_id #);"><i class="trash icon"></i></a>'+
																	  '# } #',
															hidden: false, sortable: false, filterable: false
														}
													]
												},
												{
													title: "",
													headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Nave</div>',
													headerAttributes: { style: "background: white; text-align: center; color: blue;"},
													columns: [
														{
															field: "edo_nombre", title: 'Nombre', width: 150, attributes:{ style: "text-align: center;" },
															headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
															template: '<div class="ui label #= edo_color #">#= edo_nombre #</div>',
															hidden: false, sortable: false, filterable: true
														},
														{
															field: "exp_nav_empresa", title: 'Empresa', width: 300, attributes:{ style: "text-align: center;" },
															headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Empresa</div>',
															hidden: false, sortable: false, filterable: true
														},
														{
															field: "exp_nav_barco", title: 'Barco', width: 300, attributes:{ style: "text-align: center;" },
															headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Barco</div>',
															hidden: false, sortable: false, filterable: true
														},
														{
															field: "exp_nav_numero", title: 'Número', width: 200, attributes:{ style: "text-align: center;" },
															headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Número</div>',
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

										break;
									case 'ST':
						
										TableKendo({
											variable: tabRegistro,
											input: $("#Listado" + tabRegistro),
											height: "calc(100%)",
											url: '/exportaciones/wsg/procesos-exportaciones/listado-datos',
											template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroST();"><i class="plus icon"></i> Nuevo Registro </a>'+
													'<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabRegistro +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>',
											parameterMap: function(options){
												
												let params = JSON.stringify($.makeArray(options));
												
												options = {};
												options.params = params;
												options.table = 'ExportacionesST';
												
												return options;
											},
											fields: {
												id: 'exp_st_id',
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
															field: "", title: "", width: 150, attributes:{ style: "text-align: center;"}, headerAttributes: { style: "text-align: center;" },
															headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Acciones</div>',
															template: '# if(edo_id != 7) { # '+ 
																		'<a class="ui blue icon label" data-content="Editar" data-variation="tiny blue" data-position="left center" onclick="modalRegistroST(#= exp_st_id #);"><i class="edit outline icon"></i></a>'+
																		'<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="modalEliminarST(#= exp_st_id #);"><i class="trash icon"></i></a>'+
																	  '# } #',
															hidden: false, sortable: false, filterable: false
														}
													]
												},
												{
													title: "",
													headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado ST</div>',
													headerAttributes: { style: "background: white; text-align: center; color: blue;"},
													columns: [
														{
															field: "edo_nombre", title: 'Estado', width: 150, attributes:{ style: " text-align: center;" },
															headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
															template: '<div class="ui label #= edo_color #">#= edo_nombre #</div>',
															hidden: false, sortable: false, filterable: true
														},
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
												
											}
											
										});
										
										break;
									case 'Agente':
										
										TableKendo({
											variable: tabRegistro,
											input: $("#Listado" + tabRegistro),
											height: "calc(100%)",
											url: '/exportaciones/wsg/procesos-exportaciones/listado-datos',
											template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroAgente();"><i class="plus icon"></i> Nuevo Producto </a>'+
													'<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabRegistro +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>',
											parameterMap: function(options){
												
												let params = JSON.stringify($.makeArray(options));
												
												options = {};
												options.params = params;
												options.table = 'ExportacionesAgente';
												
												return options;
											},
											fields: {
												id: 'exp_agn_id',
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
															field: "", title: "", width: 150, attributes:{ style: "text-align: center;"}, headerAttributes: { style: "text-align: center;" },
															headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Acciones</div>',
															template: '# if(edo_id != 7) { # '+ 
																		'<a class="ui blue icon label" data-content="Editar" data-variation="tiny blue" data-position="left center" onclick="modalRegistroAgente(#= exp_agn_id #);"><i class="edit outline icon"></i></a>'+
																		'<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="modalEliminarAgente(#= exp_agn_id #);"><i class="trash icon"></i></a>'+
																	  '# } #',
															hidden: false, sortable: false, filterable: false
														}
													]
												},
												{
													title: "",
													headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Agente</div>',
													headerAttributes: { style: "background: white; text-align: center; color: blue;"},
													columns: [
														{
															field: "edo_nombre", title: 'Estado', width: 150, attributes:{ style: "white-space:nowrap; overflow: hidden; text-overflow: ellipsis;"},
															headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
															template: '<div class="ui label #= edo_color #">#= edo_nombre #</div>',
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
												
											}
										});
										
										break;
									case 'CNTR':

										TableKendo({
											variable: tabRegistro,
											input: $("#Listado" + tabRegistro),
											height: "calc(100%)",
											url: '/exportaciones/wsg/procesos-exportaciones/listado-datos',
											template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroCNTR();"><i class="plus icon"></i> Nuevo Registro </a>'+
													'<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabRegistro +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>',
											parameterMap: function(options){
												
												let params = JSON.stringify($.makeArray(options));
												
												options = {};
												options.params = params;
												options.table = 'ExportacionesCNTR';
												
												return options;
											},
											fields: {
												id: 'exp_cntr_id',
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
															field: "", title: "", width: 150, attributes:{ style: "text-align: center;"}, headerAttributes: { style: "text-align: center;" },
															headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Acciones</div>',
															template: '# if(edo_id != 7) { # '+ 
																		'<a class="ui blue icon label" data-content="Editar" data-variation="tiny blue" data-position="left center" onclick="modalRegistroCNTR(#= exp_cntr_id #);"><i class="edit outline icon"></i></a>'+
																		'<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="modalEliminarCNTR(#= exp_cntr_id #);"><i class="trash icon"></i></a>'+
																	  '# } #',
															hidden: false, sortable: false, filterable: false
														}
													]
												},
												{
													title: "",
													headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado CNTR</div>',
													headerAttributes: { style: "background: white; text-align: center; color: blue;"},
													columns: [
														{
															field: "edo_nombre", title: 'Estado', width: 150, attributes:{ style: "text-align: center;" },
															headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
															template: '<div class="ui label #= edo_color #">#= edo_nombre #</div>',
															hidden: false, sortable: false, filterable: true
														},
														{
															field: "exp_cnt_descripcion", title: 'Descripción', width: 500, attributes:{ style: "text-align: center; white-space:nowrap; overflow: hidden; text-overflow: ellipsis;" },
															headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Descripción</div>',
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

										break;
									case 'Paquete':

										TableKendo({
											variable: tabRegistro,
											input: $("#Listado" + tabRegistro),
											height: "calc(100%)",
											url: '/exportaciones/wsg/procesos-exportaciones/listado-datos',
											template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroPaquete();"><i class="plus icon"></i> Nuevo Registro </a>'+
													'<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabRegistro +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>',
											parameterMap: function(options){
												
												let params = JSON.stringify($.makeArray(options));
												
												options = {};
												options.params = params;
												options.table = 'ExportacionesPaquete';
												
												return options;
											},
											fields: {
												id: 'exp_pqt_id',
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
															field: "", title: "", width: 150, attributes:{ style: "text-align: center;"}, headerAttributes: { style: "text-align: center;" },
															headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Acciones</div>',
															template: '# if(edo_id != 7) { # '+ 
																		'<a class="ui blue icon label" data-content="Editar" data-variation="tiny blue" data-position="left center" onclick="modalRegistroPaquete(#= exp_pqt_id #);"><i class="edit outline icon"></i></a>'+
																		'<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="modalEliminarPaquete(#= exp_pqt_id #);"><i class="trash icon"></i></a>'+
																	  '# } #',
															hidden: false, sortable: false, filterable: false
														}
													]
												},
												{
													title: "",
													headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Paquetes</div>',
													headerAttributes: { style: "background: white; text-align: center; color: blue;"},
													columns: [
														{
															field: "edo_nombre", title: 'Estado', width: 150, attributes:{ style: "text-align: center;" },
															headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
															template: '<div class="ui label #= edo_color #">#= edo_nombre #</div>',
															hidden: false, sortable: false, filterable: true
														},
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

    function modalProgramacion(id = ''){

		let modalProgramacion = $.modal({
			title: '<h4 class="ui header"><i class="settings icon"></i><div class="content">Programación<div class="sub header">Semana de Programación: 20 * 00/00/0000 - 00/00/0000</div></div></h4>',
			closable: false,
			closeIcon: true,
			autofocus: false,
			blurring: true,
			allowMultiple: true,
			class: 'longer fullscreen modalProgramacion',
			content:'<div id="expansionPanelLista">'+
                        '<div id="ListadoProgramacionOrdenesProduccion"></div>'+
					 '</div>'+
					'<div class="ui fluid teal segment raised dimmer_content"><div id="SpreadsheetProgramacionViewer"></div>',
			classContent: 'scrolling',
			onShow: function(){

				$(this).css('max-height', '100%');
				$(this).find('.content').css('max-height', 'calc(90vh - 10rem)');
				$(this).find('.content').css('max-width', 'unset');

				//$(this).find('.content').css('padding', 'unset');

				let dimmerProgramacion = $(this).dimmer({
					dimmerName: 'dimmerProgramacion',
					displayLoader: true,
					loaderVariation: 'slow orange medium elastic',
					loaderText: 'cargando...'
				}).dimmer('show');

                TableKendo({
                    variable: 'ProgramacionOrdenProduccion',
                    input: $(this).find("#ListadoProgramacionOrdenesProduccion"),
                    height: 500,
                    url: '/exportaciones/wsg/procesos-exportaciones/listado-datos',
                    parameterMap: function(options){
                        
                        let params = JSON.stringify($.makeArray(options));
                        
                        options = {};
                        options.params = params;
                        options.table = 'ProgramacionOrdenProduccion';
                        options.programacion = id;
                        
                        return options;
                    },
                    fields: {
                        id: 'ven_prog_ord_prod_id',
                        fields: {
                            //ven_prog_semana: { type: 'string', editable: false },
                            //ven_prog_semana_inicio: { type:  'date', editable: false },
                            //ven_prog_semana_final: { type: 'date', editable: false }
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
                                    template: '<a class="ui blue icon label" data-content="Editar" data-variation="tiny blue" data-position="top right" onclick="modalRegistroProgramacionOrdenProduccion(#= ven_prog_ord_prod_id #);"><i class="edit icon"></i></a>',
                                    hidden: false, sortable: false, filterable: false
                                }
                            ]
                        },
                        {
                            title: "Listado Programación Orden Producción",
                            headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Programación Orden Producción</div>',
                            headerAttributes: { style: "background: white; text-align: center; color: blue;"},
                            //sticky: true, stickable: true,
                            columns: [
                                {
                                    field: "", title: 'Estado', width: 150, attributes:{ style: "text-align: center;" },
                                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
                                    template: '# if(ven_prog_ord_prod_estado == "Registrado"){ # <div class="ui label">#= ven_prog_ord_prod_estado #</div> # } # ' +
                                                '# if(ven_prog_ord_prod_estado == "Ingresado"){ # <div class="ui teal label">#= ven_prog_ord_prod_estado #</div> # } # ' +
                                                '# if(ven_prog_ord_prod_estado == "Revisado"){ # <div class="ui olive label">#= ven_prog_ord_prod_estado #</div> # } # '+
                                                '# if(ven_prog_ord_prod_estado == "Anulado"){ # <div class="ui brown label">#= ven_prog_ord_prod_estado #</div> # } # '+
                                                '# if(ven_prog_ord_prod_estado == "Finalizado"){ # <div class="ui red label">#= ven_prog_ord_prod_estado #</div> # } # ',
                                    hidden: false, sortable: false, filterable: true
                                },
                                {
                                    field: "ven_prog_ord_prod_contenedor", title: 'Contenedor', width: 150, attributes:{ style: "text-align: center;" },
                                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Contenedor</div>',
                                    hidden: false, sortable: false, filterable: true, format: "{0:D}"
                                },
                                {
                                    field: "loc_nombre", title: 'Localidad Embarque', width: 300, attributes:{ style: "text-align: center;" },
                                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Localidad Embarque</div>',
                                    hidden: false, sortable: false, filterable: true, format: "{0:D}"
                                },
                            ]
                            
                        }
                    ],
                    dataBound: function (e) {
                        UpdateMDL();

                        $('.label.icon').popup();
                        
                    }
                    
                });

                $(this).find("#expansionPanelLista").kendoExpansionPanel({
					expanded: false,
					title: "Órdenes de Producción",
					subTitle: "Modificar",
				});

				$(this).find("#expansionPanelLista").data("kendoExpansionPanel").wrapper.addClass("ui fluid teal segment raised dimmer_content");

                KendoSpreadsheet({ input: $(this).find("#SpreadsheetProgramacionViewer")});

			},
			onVisible: function(){

				if(id == ''){
					modalProgramacion.dimmer('hide');
				}

				if(id != ''){

                    fetch("/ventas/wsg/procesos-venta/point-excel-viewer?programacion=" + id)  // Asegúrate de que devuelve el archivo correctamente
                    .then(response => response.blob())  // Convierte la respuesta en un Blob
                    .then(blob => {
                        let spreadsheet = modalProgramacion.find("#SpreadsheetProgramacionViewer").data("kendoSpreadsheet");
                            spreadsheet.fromFile(blob);
                            modalProgramacion.dimmer('hide');
                        })
                    .catch(error => console.error("Error al cargar el archivo:", error));
				
				}
			},
			onHide: function(){

				modalProgramacion.find("#ListadoProgramacionOrdenesProduccion").data('kendoGrid').destroy();
				modalProgramacion.find("#SpreadsheetProgramacionViewer").data("kendoSpreadsheet").destroy();

			},
			onHidden: function(){

				modalProgramacion.remove();

			}
		}).modal('show');

	}

	function modalRegistroProgramacionOrdenProduccion(id = ''){

		let modal = modalRegistro({
			modal: {
				title: {
					icon: 'settings',
					content: 'Registro Programación Orden Producción',
					subtitle: 'Detalles del Registro'
				},
				nombre: 'Programación Orden Producción',
				closable: false,
				blurring: true,
				class: 'large',
				classContent: 'scrolling',
				allowMultiple: true,
				content: [
					{
						type: 'form',
						id: 'formRegistroProgramacionOrdenProduccion',
						class: '',
						fields: [
							{
								type: 'hidden',
								name: 'ven_prog_ord_prod_id',
								validation: {
									optional: true,
									rules: [
										{ type: 'maxLength[10]' }
									]
								}
							},
							{
								type: 'fields',
								count: 'two',
								fields: [
									{
										type: 'select',
										name: 'ven_prog_ord_prod__exp_nav_id',
										label: 'Naviera',
										icon: 'building outline',
										select: {
											dataSource: {
												url: '/exportaciones/wsg/procesos-exportaciones/listado-datos',
												parameterMap: function(options){

													let params = JSON.stringify($.makeArray(options));

													options = {};
													options.params = params;
													options.table = 'ExportacionesNave';

													return options;

												}
											},
											text: 'exp_nav_numero',
											value: 'exp_nav_id',
											fields: {
												id: 'exp_nav_id',
												fields: {
													exp_nav_numero: { type: 'string' },
													exp_nav_empresa: { type:  'string'},
													exp_nav_barco: { type: 'string'}
												}
											},
											template: '#= exp_nav_empresa # - #= exp_nav_barco # - #= exp_nav_numero #',
											valueTemplate: '#= exp_nav_empresa # - #= exp_nav_barco # - #= exp_nav_numero #'
										},
										validation: {
											rules: [
												{ type: 'empty' }
											]
										}
									},
									{
										type: 'text',
										name: 'ven_prog_ord_prod_booking',
										label: 'Booking',
										icon: 'building outline',
										validation: {
											rules: [
												{ type: 'empty' },
												{ type: 'maxLength[200]'}
											]
										}
									},
								]
							},
							{
								type: 'fields',
								count: 'two',
								fields: [
									{
										type: 'text',
										name: 'nave',
										label: 'Nave',
										icon: 'building outline',
										validation: {
											rules: [
												{ type: 'empty' }
											]
										}
									},
									{
										type: 'text',
										name: 'numero_viaje',
										label: 'Numero de viaje',
										icon: 'building outline',
										validation: {
											rules: [
												{ type: 'empty' },
												{ type: 'maxLength[200]'}
											]
										}
									},
								]
							},
							{
								type: 'fields',
								count: 'two',
								fields: [
									{
										type: 'select',
										name: 'ven_prog_ord_prod__exp_st_id',
										label: 'ST',
										icon: 'building outline',
										select: {
											dataSource: {
												url: '/exportaciones/wsg/procesos-exportaciones/listado-datos',
												parameterMap: function(options){

													let params = JSON.stringify($.makeArray(options));
													options = {};
													options.params = params;
													options.table = 'ExportacionesST';

													return options;
												}
											},
											text: 'exp_st_descripcion',
											value: 'exp_st_id',
											fields: {
												id: 'exp_st_id',
												fields: {
													exp_st_descripcion: { type: 'string' }
												}
											},
										},
										validation: {
											rules: [
												{ type: 'empty' }
											]
										}
									},
									{
										type: 'date',
										name: 'ven_prog_ord_prod_plazo_cancelacion',
										label: 'Plazo Cancelación',
										icon: 'building outline',
										datetime: {
											format:  "dd/MM/yyyy",
											dateInput: false,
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
										name: 'ven_prog_ord_prod_cargar_desde',
										label: 'Cargar Desde',
										icon: 'building outline',
										datetime: {
											format:  "dd/MM/yyyy",
											dateInput: false
										},
										validation: {
											rules: [
												{ type: 'empty' }
											]
										}
									},
									{
										type: 'date',
										name: 'ven_prog_ord_prod_cargar_hasta',
										label: 'Cargar Hasta',
										icon: 'building outline',
										datetime: {
											format:  "dd/MM/yyyy",
											dateInput: false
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
										name: 'ven_prog_ord_prod_eta_paita',
										label: 'Eta Paita',
										icon: 'building outline',
										datetime: {
											format:  "dd/MM/yyyy",
											dateInput: false
										},
										validation: {
											rules: [
												{ type: 'empty' }
											]
										}
									},
									{
										type: 'date',
										name: 'ven_prog_ord_prod_eta_destino',
										label: 'Eta Destino',
										icon: 'building outline',
										datetime: {
											format:  "dd/MM/yyyy",
											dateInput: false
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
										type: 'select',
										name: 'ven_prog_ord_prod__exp_agn_id',
										label: 'Agente',
										icon: 'building outline',
										select: {
											dataSource: {
												url: '/exportaciones/wsg/procesos-exportaciones/listado-datos',
												parameterMap: function(options){

													let params = JSON.stringify($.makeArray(options));
													options = {};
													options.params = params;
													options.table = 'ExportacionesAgente';

													return options;
												}
											},
											text: 'exp_agn_descripcion',
											value: 'exp_agn_id',
											fields: {
												id: 'exp_agn_id',
												fields: {
													exp_agn_descripcion: { type: 'string' }
												}
											},
										},
										validation: {
											rules: [
												{ type: 'empty' }
											]
										}
									},
									{
										type: 'select',
										name: 'ven_prog_ord_prod_retiro__exp_cntr_id',
										label: 'Retiro CNTR',
										icon: 'building outline',
										select: {
											dataSource: {
												url: '/exportaciones/wsg/procesos-exportaciones/listado-datos',
												parameterMap: function(options){

													let params = JSON.stringify($.makeArray(options));
													options = {};
													options.params = params;
													options.table = 'ExportacionesCNTR';

													return options;
												}
											},
											text: 'exp_cnt_descripcion_r',
											value: 'exp_cntr_id_r',
											fields: {
												id: 'exp_cntr_id_r',
												fields: {
													exp_cnt_descripcion_r: { type: 'string' }
												}
											},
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
										type: 'select',
										name: 'ven_prog_ord_prod_ingreso__exp_cntr_id',
										label: 'Ingreso CNTR',
										icon: 'building outline',
										select: {
											dataSource: {
												url: '/exportaciones/wsg/procesos-exportaciones/listado-datos',
												parameterMap: function(options){

													let params = JSON.stringify($.makeArray(options));
													options = {};
													options.params = params;
													options.table = 'ExportacionesCNTR';

													return options;
												}
											},
											text: 'exp_cnt_descripcion_i',
											value: 'exp_cntr_id_i',
											fields: {
												id: 'exp_cntr_id_i',
												fields: {
													exp_cnt_descripcion_i: { type: 'string' }
												}
											},
										},
										validation: {
											rules: [
												{ type: 'empty' }
											]
										}
									},
									{
										type: 'select',
										name: 'ven_prog_ord_prod__exp_pqt_id',
										label: 'Paquete',
										icon: 'building outline',
										select: {
											dataSource: {
												url: '/exportaciones/wsg/procesos-exportaciones/listado-datos',
												parameterMap: function(options){

													let params = JSON.stringify($.makeArray(options));
													options = {};
													options.params = params;
													options.table = 'ExportacionesPaquete';

													return options;
												}
											},
											text: 'exp_pqt_descripcion',
											value: 'exp_pqt_id',
											fields: {
												id: 'exp_pqt_id',
												fields: {
													exp_pqt_descripcion: { type: 'string' }
												}
											},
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
								type: 'text',
								label: 'Observaciones',
								name: 'ven_prog_ord_prod_observacion_exportaciones',
								validation: {
									optional: true,
									rules: [
										{ type: 'maxLength[450]' }
									]
								}
							}
						],
						formValidation:{
							select: {
								id: id,
								ajax: {
									url:  '/exportaciones/wsg/procesos-exportaciones/seleccionar-datos',
									data: {
										table: 'ProgramacionOrdenProduccion', 
										id: id
									}
								}
							},
							closeModal: true,
							clearFields: true,
							ajax: {
								url: '/exportaciones/wsg/procesos-exportaciones/registro-datos',
								data: {
									table: 'ProgramacionOrdenProduccion'
								},
								success: function(jsn){

									fetch("/ventas/wsg/procesos-venta/point-excel-viewer?programacion=" + jsn.programacion)  // Asegúrate de que devuelve el archivo correctamente
									.then(response => response.blob())  // Convierte la respuesta en un Blob
									.then(blob => {
										let spreadsheet = $("#SpreadsheetProgramacionViewer").data("kendoSpreadsheet");
											spreadsheet.fromFile(blob);
											//modalProgramacion.find('.dimmer_content').dimmer('hide');
										})
									.catch(error => console.error("Error al cargar el archivo:", error));
									//console.log(jsn);
									//$("#ListadoNave").data('kendoGrid').dataSource.read();
								},
								fail: function(jsn){
									//console.log(jsn);
								}
							},
							onValid: function(jsn){
								//console.log(jsn);
							}
						}

					}
				],
				actions: [
					{
						text: 'Cerrar',
						class: 'red inverted cancel'
					}
				],
				onShow: function(){

					let dimmerRegistro = $(this).dimmer({
						dimmerName: 'dimmerRegistro',
						displayLoader: true,
						loaderVariation: 'slow orange medium elastic',
						loaderText: 'cargando...'
					}).dimmer('show');

				},
				onHide: function(){

					modal.find("#ven_prog_ord_prod__exp_nav_id").data("kendoDropDownList").destroy();
					modal.find("#ven_prog_ord_prod__exp_st_id").data("kendoDropDownList").destroy();
					modal.find("#ven_prog_ord_prod__exp_agn_id").data("kendoDropDownList").destroy();
					modal.find("#ven_prog_ord_prod_retiro__exp_cntr_id").data("kendoDropDownList").destroy();
					modal.find("#ven_prog_ord_prod_ingreso__exp_cntr_id").data("kendoDropDownList").destroy();
					modal.find("#ven_prog_ord_prod__exp_pqt_id").data("kendoDropDownList").destroy();

					modal.find("#ven_prog_ord_prod_plazo_cancelacion").calendar('destroy');
					modal.find("#ven_prog_ord_prod_cargar_desde").calendar('destroy');
					modal.find("#ven_prog_ord_prod_cargar_hasta").calendar('destroy');
					modal.find("#ven_prog_ord_prod_eta_paita").calendar('destroy');
					modal.find("#ven_prog_ord_prod_eta_destino").calendar('destroy');

				},
				onHidden: function(){

					modal.remove();

				},
				onVisible: function(){

					(id) || $(this).dimmer('hide');

				},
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
									template: '<a class="ui basic teal label icon" data-content="Ver Programación" data-variation="tiny teal basic" data-position="top right" onclick="modalProgramacion(#= ven_prog_id #);">#= ven_prog_semana #<div class="detail inverted"><i class="eye icon"></i>Ver</div></a>',
									hidden: false, sortable: false, filterable: true
								},
								{
									field: 'ven_arc_numero', title: 'Orden Programación', width: 150, attributes:{ style: "text-align: center;" },
									headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Orden Producción</div>',
									hidden: false, sortable: false, filterable: true
								},
								{
									field: 'ven_ord_prod_prodc_titulo', title: 'Orden Programación Producto', width: 200, attributes:{ style: "text-align: center;" },
									headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Orden Producción Producto</div>',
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

	//--------------------------------------------------------//

	function modalRegistroNave(id = ''){

		let modal = modalRegistro({
			modal: {
				title: {
					icon: 'settings',
					content: 'Registro Nave',
					subtitle: 'Detalles de registro'
				},
				nombre: 'Nave',
				closable: true,
				blurring: true,
				class: 'small',
				classContent: 'scrolling',
				content: [
					{
						type: 'form',
						id: 'formRegistroNave',
						class: '',
						fields: [
							{
								type: 'hidden',
								name: 'exp_nav_id',
								validation: {
									optional: true,
									rules: [
										{ type: 'maxLength[10]' }
									]
								}
							},
							{
								type: 'text',
								name: 'exp_nav_empresa',
								label: 'Nave Empresa',
								icon: 'building outline',
								validation: {
									rules: [
										{ type: 'empty' },
										{ type: 'maxLength[200]' }
									]
								}
							},
							{
								type: 'text',
								name: 'exp_nav_barco',
								label: 'Nave Barco',
								icon: 'ship',
								validation: {
									rules: [
										{ type: 'empty' },
										{ type: 'maxLength[200]' }
									]
								}
							},
							{
								type: 'text',
								name: 'exp_nav_numero',
								label: 'Nave Número',
								icon: 'file asignature',
								required: true,
								validation: {
									rules: [
										{ type: 'empty' },
										{ type: 'maxLength[50]' }
									]
								},
							}
						],
						formValidation:{
							select: {
								id: id,
								ajax: {
									url:  '/exportaciones/wsg/procesos-exportaciones/seleccionar-datos',
									data: {
										table: 'ExportacionesNave', 
										id: id
									}
								}
							},
							closeModal: true,
							clearFields: true,
							ajax: {
								url: '/exportaciones/wsg/procesos-exportaciones/registro-datos',
								data: {
									table: 'ExportacionesNave'
								},
								success: function(jsn){
									//console.log(jsn);
									$("#ListadoNave").data('kendoGrid').dataSource.read();
								},
								fail: function(jsn){
									//console.log(jsn);
								}
							},
							onValid: function(jsn){
								//console.log(jsn);
							}
						}

					}
				],
				onShow: function(){

					let dimmerRegistro = $(this).dimmer({
						dimmerName: 'dimmerRegistro',
						displayLoader: true,
						loaderVariation: 'slow orange medium elastic',
						loaderText: 'cargando...'
					}).dimmer('show');

				},
				onVisible: function(){

					(id) || $(this).dimmer('hide');
					
				},
			}

		});
		
	}

	function modalEliminarNave(id){

		ModalAcciones({ title: 'Eliminar nave, continuar?', url: '/exportaciones/wsg/procesos-exportaciones/actualizar-estado', data: { id: id, table: 'ExportacionesNave', estado: 7 }, kendo: $("#ListadoNave")});

	}

	function modalRegistroST(id = ''){

		let modal = modalRegistro({
			modal: {
				title: {
					icon: 'settings',
					content: 'Registro ST',
					subtitle: 'Detalles de registro'
				},
				nombre: 'ST',
				closable: true,
				blurring: true,
				class: 'small',
				classContent: 'scrolling',
				content: [
					{
						type: 'form',
						id: 'formRegistroST',
						class: '',
						fields: [
							{
								type: 'hidden',
								name: 'exp_st_id',
								validation: {
									optional: true,
									rules: [
										{ type: 'maxLength[10]' }
									]
								}
							},
							{
								type: 'text',
								name: 'exp_st_descripcion',
								label: 'ST Descripción',
								icon: 'edit outline',
								validation: {
									rules: [
										{ type: 'empty' },
										{ type: 'maxLength[200]' }
									]
								}
							}
						],
						formValidation:{
							select: {
								id: id,
								ajax: {
									url:  '/exportaciones/wsg/procesos-exportaciones/seleccionar-datos',
									data: {
										table: 'ExportacionesST', 
										id: id
									}
								}
							},
							closeModal: true,
							clearFields: true,
							ajax: {
								url: '/exportaciones/wsg/procesos-exportaciones/registro-datos',
								data: {
									table: 'ExportacionesST'
								},
								success: function(jsn){
									//console.log(jsn);
									$("#ListadoST").data('kendoGrid').dataSource.read();
								},
								fail: function(jsn){
									//console.log(jsn);
								}
							},
							onValid: function(jsn){
								//console.log(jsn);
							}
						}

					}
				],
				onShow: function(){

					let dimmerRegistro = $(this).dimmer({
						dimmerName: 'dimmerRegistro',
						displayLoader: true,
						loaderVariation: 'slow orange medium elastic',
						loaderText: 'cargando...'
					}).dimmer('show');

				},
				onVisible: function(){

					(id) || $(this).dimmer('hide');
					
				},
			}

		});

	}

	function modalEliminarST(id){

		ModalAcciones({ title: 'Eliminar ST, continuar?', url: '/exportaciones/wsg/procesos-exportaciones/actualizar-estado', data: { id: id, table: 'ExportacionesST', estado: 7 }, kendo: $("#ListadoST")});

	}

	function modalRegistroAgente(id = ''){

		let modal = modalRegistro({
			modal: {
				title: {
					icon: 'settings',
					content: 'Registro Agente',
					subtitle: 'Detalles de registro'
				},
				nombre: 'ST',
				closable: true,
				blurring: true,
				class: 'small',
				classContent: 'scrolling',
				content: [
					{
						type: 'form',
						id: 'formRegistroAgente',
						class: '',
						fields: [
							{
								type: 'hidden',
								name: 'exp_agn_id',
								validation: {
									optional: true,
									rules: [
										{ type: 'maxLength[10]' }
									]
								}
							},
							{
								type: 'text',
								name: 'exp_agn_descripcion',
								label: 'Agente Descripción',
								icon: 'edit outline',
								validation: {
									rules: [
										{ type: 'empty' },
										{ type: 'maxLength[200]' }
									]
								}
							}
						],
						formValidation:{
							select: {
								id: id,
								ajax: {
									url:  '/exportaciones/wsg/procesos-exportaciones/seleccionar-datos',
									data: {
										table: 'ExportacionesAgente', 
										id: id
									}
								}
							},
							closeModal: true,
							clearFields: true,
							ajax: {
								url: '/exportaciones/wsg/procesos-exportaciones/registro-datos',
								data: {
									table: 'ExportacionesAgente'
								},
								success: function(jsn){
									//console.log(jsn);
									$("#ListadoAgente").data('kendoGrid').dataSource.read();
								},
								fail: function(jsn){
									//console.log(jsn);
								}
							},
							onValid: function(jsn){
								//console.log(jsn);
							}
						}

					}
				],
				onShow: function(){

					let dimmerRegistro = $(this).dimmer({
						dimmerName: 'dimmerRegistro',
						displayLoader: true,
						loaderVariation: 'slow orange medium elastic',
						loaderText: 'cargando...'
					}).dimmer('show');

				},
				onVisible: function(){

					(id) || $(this).dimmer('hide');
					
				},
			}

		});

	}

	function modalEliminarAgente(id){

		ModalAcciones({ title: 'Eliminar Agente, continuar?', url: '/exportaciones/wsg/procesos-exportaciones/actualizar-estado', data: { id: id, table: 'ExportacionesAgente', estado: 7 }, kendo: $("#ListadoAgente")});

	}

	function modalRegistroCNTR(id = ''){

		let modal = modalRegistro({
			modal: {
				title: {
					icon: 'settings',
					content: 'Registro CNTR',
					subtitle: 'Detalles de registro'
				},
				nombre: 'ST',
				closable: true,
				blurring: true,
				class: 'small',
				classContent: 'scrolling',
				content: [
					{
						type: 'form',
						id: 'formRegistroCNTR',
						class: '',
						fields: [
							{
								type: 'hidden',
								name: 'exp_cntr_id',
								validation: {
									optional: true,
									rules: [
										{ type: 'maxLength[10]' }
									]
								}
							},
							{
								type: 'text',
								name: 'exp_cnt_descripcion',
								label: 'CNTR Descripción',
								icon: 'edit outline',
								validation: {
									rules: [
										{ type: 'empty' },
										{ type: 'maxLength[200]' }
									]
								}
							}
						],
						formValidation:{
							select: {
								id: id,
								ajax: {
									url:  '/exportaciones/wsg/procesos-exportaciones/seleccionar-datos',
									data: {
										table: 'ExportacionesCNTR', 
										id: id
									}
								}
							},
							closeModal: true,
							clearFields: true,
							ajax: {
								url: '/exportaciones/wsg/procesos-exportaciones/registro-datos',
								data: {
									table: 'ExportacionesCNTR'
								},
								success: function(jsn){
									//console.log(jsn);
									$("#ListadoCNTR").data('kendoGrid').dataSource.read();
								},
								fail: function(jsn){
									//console.log(jsn);
								}
							},
							onValid: function(jsn){
								//console.log(jsn);
							}
						}

					}
				],
				onShow: function(){

					let dimmerRegistro = $(this).dimmer({
						dimmerName: 'dimmerRegistro',
						displayLoader: true,
						loaderVariation: 'slow orange medium elastic',
						loaderText: 'cargando...'
					}).dimmer('show');

				},
				onVisible: function(){

					(id) || $(this).dimmer('hide');
					
				},
			}

		});

	}

	function modalEliminarCNTR(id){

		ModalAcciones({ title: 'Eliminar CNTR, continuar?', url: '/exportaciones/wsg/procesos-exportaciones/actualizar-estado', data: { id: id, table: 'ExportacionesCNTR', estado: 7 }, kendo: $("#ListadoCNTR")});

	}

	function modalRegistroPaquete(id = ''){

		let modal = modalRegistro({
			modal: {
				title: {
					icon: 'settings',
					content: 'Registro Paquete',
					subtitle: 'Detalles de registro'
				},
				nombre: 'ST',
				closable: true,
				blurring: true,
				class: 'small',
				classContent: 'scrolling',
				content: [
					{
						type: 'form',
						id: 'formRegistroPaquete',
						class: '',
						fields: [
							{
								type: 'hidden',
								name: 'exp_pqt_id',
								validation: {
									optional: true,
									rules: [
										{ type: 'maxLength[10]' }
									]
								}
							},
							{
								type: 'text',
								name: 'exp_pqt_descripcion',
								label: 'Paquete Descripción',
								icon: 'edit outline',
								validation: {
									rules: [
										{ type: 'empty' },
										{ type: 'maxLength[200]' }
									]
								}
							}
						],
						formValidation:{
							select: {
								id: id,
								ajax: {
									url:  '/exportaciones/wsg/procesos-exportaciones/seleccionar-datos',
									data: {
										table: 'ExportacionesPaquete', 
										id: id
									}
								}
							},
							closeModal: true,
							clearFields: true,
							ajax: {
								url: '/exportaciones/wsg/procesos-exportaciones/registro-datos',
								data: {
									table: 'ExportacionesPaquete'
								},
								success: function(jsn){
									//console.log(jsn);
									$("#ListadoPaquete").data('kendoGrid').dataSource.read();
								},
								fail: function(jsn){
									//console.log(jsn);
								}
							},
							onValid: function(jsn){
								//console.log(jsn);
							}
						}

					}
				],
				onShow: function(){

					let dimmerRegistro = $(this).dimmer({
						dimmerName: 'dimmerRegistro',
						displayLoader: true,
						loaderVariation: 'slow orange medium elastic',
						loaderText: 'cargando...'
					}).dimmer('show');

				},
				onVisible: function(){

					(id) || $(this).dimmer('hide');
					
				},
			}

		});

	}

	function modalEliminarPaquete(id){

		ModalAcciones({ title: 'Eliminar Paquete, continuar?', url: '/exportaciones/wsg/procesos-exportaciones/actualizar-estado', data: { id: id, table: 'ExportacionesPaquete', estado: 7 }, kendo: $("#ListadoPaquete")});

	}

	//--------------------------------------------------------//

	function modalRegistro(objeto){

		let modalRegistro = $.modal({
			title: '<h4 class="ui header"><i class="'+ ((objeto.modal.title.icon) || 'settings') +' icon"></i><div class="content">'+ ((objeto.modal.title.content) || 'Registro')+'<div class="sub header">Detalles de registro</div></div></h4>',
			closable: (objeto.modal.closable) || false,
			closeIcon: (objeto.modal.closeIcon) || false,
			autofocus: (objeto.modal.autofocus) || false,
			blurring: (objeto.modal.blurring) || false,
			allowMultiple: (objeto.modal.allowMultiple) || false,
			class: (objeto.modal.class) || '',
			classContent: (objeto.modal.classContent) || '',
			content: (objeto.modal.content) ? crearContenidoModal(objeto.modal.content) : '',
			onShow: objeto.modal.onShow,
			onVisible: objeto.modal.onVisible,
			onHide: objeto.modal.onHide,
			onHidden: objeto.modal.onHidden,
			actions: objeto.modal.actions
		}).modal('show');

		modalRegistro.css('max-height', '100%');
		modalRegistro.find('.content').css('max-height', 'calc(90vh - 10rem)');
		modalRegistro.find('.content').css('max-width', 'unset');

        validarComponenteModal(modalRegistro, objeto.modal.content);

		return modalRegistro;

	}

    function validarComponenteModal(modalRegistro, content){

        $.each(content, function(index, value){

            switch(value.type.toLowerCase()){
                case 'form':

                    let form = crearComponenteModal(modalRegistro, value);
                    validarFieldModal(modalRegistro, value.fields, form);

                    if(value.formValidation.select.id != ''){

                        obtenerDataForm(modalRegistro, value, form);

                    }

                    break;
                case 'expansion':
                    crearComponenteModal(modalRegistro, value);
                    validarFieldModal(modalRegistro, value.content);
                    break;
                default:

                    crearComponenteModal(modalRegistro, value);

                    break;
            }

        });

        return modalRegistro.dimmer('hide');

    }

    function obtenerDataForm(modal, value, form){

         $.ajax({
            method: 'post',
            url: value.formValidation.select.ajax.url,
            data: value.formValidation.select.ajax.data
        }).done(function(jsn){
            
            if(jsn.status == 1){

                modal.dimmer('hide');
                return false;

            }

            if(jsn.status == 2){

                $.each(value.fields, function(index, field){

                    switch(field.type){
                        case 'fields':

                            $.each(field.fields, function(index, _field){

                                insertDataModal(form, _field, jsn.datos);

                            });

                            break;
                        default:

                            insertDataModal(form, field, jsn.datos);

                            break;
                    }

                });

                modal.dimmer('hide');

            }

        });

    }

    function insertDataModal(form, field, jsn){

		if(!jsn[field.name]){

			return false;

		}

		switch(field.type){
			case 'select':
				let id = (field.id) || field.name;
				let select = form.find("#"+ id).data('kendoDropDownList');

				if(!select.dataSource.get(jsn[field.name])){

					let vals = {};

					vals[field.select.fields.id] = jsn[field.name];

					$.each(field.select.fields.fields, function(index, element){

						vals[index] = jsn[index];

					});

					select.dataSource.add(vals);
					select.value(jsn[field.name]);

				}
				break;
			case 'date':

				let idDatetime = (field.id) || field.name;

				let datetime = form.find("#"+ idDatetime ).data('kendoDatePicker');
				datetime.value(new Date(jsn[field.name]));

				break;
			default:

				form.form('set value', field.name, jsn[field.name]);
				
				break;

		}
		
	}

	function crearComponenteModal(modal, component){

        let kendo = '';

		switch(component.type.toLowerCase()){
			case 'select':

				kendoDropDownList({ 
					input: modal.find("#"+ ((component.id) || component.name)), 
					option: (component.option) || "-Seleccione-", 
					label: (component.label) || 'Desconocido',
					text: (component.select.text) || '', 
					value: (component.select.value) || '', 
					url: (component.select.dataSource.url) || '', 
					parameterMap: component.select.dataSource.parameterMap,
					fields: component.select.fields,
					template: component.select.template,
					valueTemplate: component.select.valueTemplate,
					fields: component.select.fields
				});
				break;
			case 'calendar':

				InputDateTime({ 
					input: modal.find('#'+ ((component.id) || component.name)),
					type: component.calendar.type,
					formarter: component.calendar.formarter,
					today: component.calendar.today,
				});

				break;
			case 'date':

				kendoDatePicker({
					input: modal.find('#'+ ((component.id) || component.name)),
					label: component.label,
					format: component.datetime.format,
					dateInput: component.datetime.dateInput
				});

				break;
            case 'grid':

                TableKendo({
                    variable: ((component.id) || component.name),
                    input: modal.find('#'+ ((component.id) || component.name)),
                    url: component.grid.dataSource.url,
                    parameterMap: component.grid.dataSource.parameterMap,
                    fields: component.grid.fields,
                    columns: component.grid.columns,
                    height: component.grid.height,
                    dataBound: component.grid.dataBound
                })
                break;
            case 'expansion':

                kendoExpansionPanel({
                    input: modal.find('#'+ ((component.id) || component.name)),
                    title: component.title,
                    subtitle: component.subtitle,
                    expanded: component.expanded
                });

                break;
            case 'form':

                kendo = FormValidation({ 
                    form:  modal.find('#'+ ((component.id) || component.name)),
                    modal: modal,
                    closeModal: (component.formValidation.closeModal) || false,
                    clearFields: (component.formValidation.clearFields) || false,
                    ajax: {
                        url: component.formValidation.ajax.url,
                        data: component.formValidation.ajax.data,
                        success: component.formValidation.ajax.success,
                        fail: component.formValidation.ajax.fail,
                    },
                    onValid: component.formValidation.onValid
                });

                break;
            case 'spreadsheet':

                KendoSpreadsheet({
                    input: modal.find('#'+ ((component.id) || component.name)),
                });

                break;

		}

        return kendo;

	}

    function validarFieldModal(modal, fields, form){

        $.each(fields, function(index, field){
            switch(field.type){
                case 'fields':

                    validarFieldModal(modal, field.fields, form);
                  
                    break;
                default:
                    if(field.validation){

                        let validation = {};

                        validation[field.name] = {
                            identifier: field.name,
                            optional: (field.validation.optional) || false,
                            rules: field.validation.rules
                        };

                        form.form('add fields', validation);

                    }

                    crearComponenteModal(modal, field);

                    break;
            }

        });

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

                    contenido += '<div class="field"><button class="ui fluid teal button icon"><i class="caret square down outline icon"></i> Enviar Datos</button></div>';

                    contenido += '</form>';

                    break;
                case 'expansion':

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
				html += '<input type="hidden" name="'+ field.name +'" placeholder="'+ field.placeholder +'">';
				break;
			case 'text':
				let icon = (field.icon) ? '<i class="'+field.icon+' icon"></i>' : '';
				
				html += '<div class="field"><label>'+ field.label +'</label><div class="ui icon input"><input type="text" name="'+ field.name +'" placeholder="'+ ((field.placeholder) || field.label) +'">'+ icon +'</div></div>';
				break;
			case 'select':

				html += '<div class="field"><select id="'+ ((field.id) || field.name) +'" class="ui tiny vertically fitted raised segment" name="'+field.name+'"></select></div>';

				break;
			case 'calendar':

				html += '<div class="field"><label>'+ field.label +'</label><div class="ui calendar" id="'+ ((field.id) || field.name) +'"><div class="ui fluid input left icon"><i class="calendar icon"></i><input type="text" name="'+field.name+'" placeholder="'+ ((field.placeholder) || field.label) +'" readonly></div></div></div>';

				break;
			case 'date':

				html += '<div class="field"><input id="'+ ((field.id) || field.name) +'" name="'+ field.name+'" /></div>';

				break;
            case 'grid':
            
                html += '<div class="field"><div id="'+ ((field.id) || field.name) +'"></div></div>';

                break;
            case 'expansion':
                   html += '<div id="'+ ((field.id) || field.name) +'">';
                break;
            case 'spreadsheet':
            
                html += '<div id="'+ ((field.id) || field.name) +'" class="'+field.class+'"></div>';

                break;
			default:
				html += '';
				break;
			
		}

		return html;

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
					
				}
			}),
			//detailInit: (data.detailInit) ? function(e){ detailInitTableKendo(e, data.detailInit)} : '',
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



	//--------- funciones para validar formularios de fomantic y semantic ui ------------//

	function FormValidation(data){

		return data.form.form({
			on: 'change',
			preventLeaving: true,
			inline: true,
			fields: data.fields,
			keyboardShortcuts: false,
			onSuccess: function(event, fields) {
				event.preventDefault(); // Prevenir el envío del formulario

				let loading = data.modal.dimmer({
					closable: true,
					displayLoader: true,
					loaderVariation: 'slow blue medium elastic',
					loaderText: 'Cargando...'
				}).dimmer('show');

				$.ajax({
					method: 'post',
					url: data.ajax.url,
					data: { datos: JSON.stringify(fields), ...data.ajax.data } 
				}).done(function(jsn){
					
					$.toast({
						class: (jsn.status == 1) ? 'error' : 'success',
						message: (jsn.status == 1) ? jsn.error : jsn.success,
						displayTime: 5000,
						showProgress: 'bottom',
						classProgress: 'black'
					});
					
					if(jsn.field){

						data.form.form('add prompt', jsn.field, 'El valor ingresado ya existe');
					}

					if(jsn.status == 1){

						(data.ajax.fail) ? data.ajax.fail(jsn) : '';
						
					}
					
					if(jsn.status == 2){

						(data.ajax.success) ? data.ajax.success(jsn) : '';
						(data.closeModal === true) ?  data.modal.modal('hide') : '';
						(data.clearFields === true) ? data.form.form('clear') : '';
						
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
					
					if(jsn.field){

						objeto.form.form('add prompt', jsn.field, 'El valor ingresado ya existe');
					}

					if(jsn.status == 1){

						(objeto.fail) ? objeto.fail(jsn) : '';
						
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

		
		
	} // fomantic Ui - semantic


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

</script>