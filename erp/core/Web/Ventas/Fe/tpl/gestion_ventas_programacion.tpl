<div style="width: 100%; background: white; height: 100%" id="ContenedorPrincipalVentasProgramacion">

	<div class="ui stackable segment basic raised menu grid computer only" id="menuGeneralProgramacion"  style="margin: 0;">
		<div class="item header active"><i class="laptop icon"></i> Modulo Programación | Administrador</div>
		<!--<a class="item teal" data-tab="Inicio"><i class="home icon"></i> Inicio</a>-->
		<a class="item green" data-tab="Programacion"><i class="file excel icon"></i> Programación</a>
	</div>
  
	<div class="ui bottom attached tab basic segment" data-tab="Programacion" style="width: 100%; height: calc(100% - 53.84px);">
		
		<div id="ListadoProgramacion" class=""></div>
		
	</div>

</div>




<script id="eventTemplate" type="text/x-kendo-template">

	<div class="ui circular steps k-card-header" style="margin: 0;">
		<div class="link step">
			<div class="content">
				<div class="title">
					# if(data.ven_prog_acc__ven_prog_ord_prod_prodc_id){ # 
						Orden Producción Producto
					# } else if(data.ven_prog_acc__ven_prog_ord_prod_id){ # 
						Orden Producción
					# } else if(data.ven_prog_acc__ven_prog_id){ # 
						Programación
					# } #
					: <span class="ui #=data.edo_color# text">#=data.edo_nombre #</span>
				</div>
				<div class="description">Realizado por: #= data.prs_nombres # #= data.prs_apellido_paterno # </div>
			</div>
		</div>
	</div>

	<div class="ui vertical steps k-card-body">
		# if(data.ven_prog_acc__ven_prog_ord_prod_prodc_id){ # 

			<div class="disabled step">
				<i class="times icon"></i>
				<div class="content">
					<div class="title">Producto Antes</div>
					<div class="description">
						<div class="ui list">
							<div class="item">
								<i class="bullseye icon"></i>
								<div class="content"> Cantidad: # if(data.ven_prog_acc_json_data_out && data.ven_prog_acc_json_data_out.ven_prog_ord_prod_prodc_cantidad) { #  #: data.ven_prog_acc_json_data_out.ven_prog_ord_prod_prodc_cantidad # # } #</div>
							</div>
							<div class="item">
								<i class="bullseye icon"></i>
								<div class="content"> Bulto: # if(data.ven_prog_acc_json_data_out && data.ven_prog_acc_json_data_out.ven_prog_ord_prod_prodc_bulto) { #  #: data.ven_prog_acc_json_data_out.ven_prog_ord_prod_prodc_bulto # # } #</div>
							</div>
							<div class="item">
								<i class="bullseye icon"></i>
								<div class="content"> Divider: # if(data.ven_prog_acc_json_data_out && data.ven_prog_acc_json_data_out.ven_prog_ord_prod_prodc_divider) { #  #: data.ven_prog_acc_json_data_out.ven_prog_ord_prod_prodc_divider # # } #</div>
							</div>
							<div class="item">
								<i class="bullseye icon"></i>
								<div class="content"> Peso Bruto: # if(data.ven_prog_acc_json_data_out && data.ven_prog_acc_json_data_out.ven_prog_ord_prod_prodc_peso_bruto) { #  #: data.ven_prog_acc_json_data_out.ven_prog_ord_prod_prodc_peso_bruto # # } #</div>
							</div>
							<div class="item">
								<i class="bullseye icon"></i>
								<div class="content"> Observación: # if(data.ven_prog_acc_json_data_out && data.ven_prog_acc_json_data_out.ven_prog_ord_prod_prodc_observacion) { # #: data.ven_prog_acc_json_data_out.ven_prog_ord_prod_prodc_observacion # # } #</div>
							</div>
							<div class="item">
								<i class="bullseye icon"></i>
								<div class="content"> Excel: # if(data.ven_prog_acc_json_data_out) { #  

									# if(data.ven_prog_acc_json_data_out.ven_prog_ord_prod_prodc_excel == 1) { #
										Considerar
									# } else { #
										No Considerar
									# } #
								
								# } #</div>
							</div>
							<div class="item">
								<i class="bullseye icon"></i>
								<div class="content"> Estado: # if(data.ven_prog_acc_json_data_out) { #  #: data.ven_prog_acc_json_data_out.ven_prog_ord_prod_prodc_estado # # } #</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="completed step">
				<i class="check icon"></i>
				<div class="content">
					<div class="title">Producto Ahora</div>
					<div class="description">
						<div class="ui list">
							<div class="item">
								<i class="bullseye icon"></i>
								<div class="content"> Cantidad: <span # if(!data.ven_prog_acc_json_data_out || data.ven_prog_acc_json_data_out.ven_prog_ord_prod_prodc_cantidad != data.ven_prog_acc_json_data.ven_prog_ord_prod_prodc_cantidad ) { # class="ui text green" # } #> #: data.ven_prog_acc_json_data.ven_prog_ord_prod_prodc_cantidad # </span></div>
							</div>
							<div class="item">
								<i class="bullseye icon"></i>
								<div class="content"> Bulto: <span # if(!data.ven_prog_acc_json_data_out || data.ven_prog_acc_json_data_out.ven_prog_ord_prod_prodc_bulto != data.ven_prog_acc_json_data.ven_prog_ord_prod_prodc_bulto ) { #  class="ui text green" # } #> # if(data.ven_prog_acc_json_data.ven_prog_ord_prod_prodc_bulto) { # #: data.ven_prog_acc_json_data.ven_prog_ord_prod_prodc_bulto # # } # </span></div>
							</div>
							<div class="item">
								<i class="bullseye icon"></i>
								<div class="content"> Divider: <span # if(!data.ven_prog_acc_json_data_out || data.ven_prog_acc_json_data_out.ven_prog_ord_prod_prodc_divider != data.ven_prog_acc_json_data.ven_prog_ord_prod_prodc_divider ) { #  class="ui text green" # } #> #if(data.ven_prog_acc_json_data.ven_prog_ord_prod_prodc_divider) { # #: data.ven_prog_acc_json_data.ven_prog_ord_prod_prodc_divider # # } # </span></div>
							</div>
							<div class="item">
								<i class="bullseye icon"></i>
								<div class="content"> Peso Bruto: <span # if(!data.ven_prog_acc_json_data_out || data.ven_prog_acc_json_data_out.ven_prog_ord_prod_prodc_peso_bruto != data.ven_prog_acc_json_data.ven_prog_ord_prod_prodc_peso_bruto ) { #  class="ui text green" # } #> # if(data.ven_prog_acc_json_data.ven_prog_ord_prod_prodc_peso_bruto) { # #: data.ven_prog_acc_json_data.ven_prog_ord_prod_prodc_peso_bruto # # } # </span></div>
							</div>
							<div class="item">
								<i class="bullseye icon"></i>
								<div class="content"> Observación: <span # if(!data.ven_prog_acc_json_data_out || data.ven_prog_acc_json_data_out.ven_prog_ord_prod_prodc_observacion != data.ven_prog_acc_json_data.ven_prog_ord_prod_prodc_observacion ) { #  class="ui text green" # } #> # if(data.ven_prog_acc_json_data.ven_prog_ord_prod_prodc_observacion) { #  #: data.ven_prog_acc_json_data.ven_prog_ord_prod_prodc_observacion # # } # </span></div>
							</div>
							<div class="item">
								<i class="bullseye icon"></i>
								<div class="content"> Excel: <span # if(!data.ven_prog_acc_json_data_out || data.ven_prog_acc_json_data_out.ven_prog_ord_prod_prodc_excel != data.ven_prog_acc_json_data.ven_prog_ord_prod_prodc_excel ) { #  class="ui text green" # } #> 

									# if(data.ven_prog_acc_json_data.ven_prog_ord_prod_prodc_excel == 1) { #
										Considerar
									# } else { #
										No Considerar
									# } #

								</span></div>
							</div>
							<div class="item">
								<i class="bullseye icon"></i>
								<div class="content"> Estado: <span # if(!data.ven_prog_acc_json_data_out || data.ven_prog_acc_json_data_out.ven_prog_ord_prod_prodc_estado != data.ven_prog_acc_json_data.ven_prog_ord_prod_prodc_estado ) { #  class="ui text green" # } #> #: data.ven_prog_acc_json_data.ven_prog_ord_prod_prodc_estado # </span></div>
							</div>
						</div>
					</div>
				</div>
			</div>
			
		# } else if(data.ven_prog_acc__ven_prog_ord_prod_id){ # 

			<div class="disabled step">
				<i class="times icon"></i>
				<div class="content">
					<div class="title">Orden Producción Antes</div>
					<div class="description">
						<div class="ui list">
							<div class="item">
								<i class="bullseye icon"></i>
								<div class="content"> Contenedor: # if(data.ven_prog_acc_json_data_out) { #  #: data.ven_prog_acc_json_data_out.ven_prog_ord_prod_contenedor # # } #</div>
							</div>
							<div class="item">
								<i class="bullseye icon"></i>
								<div class="content"> Localidad: # if(data.ven_prog_acc_json_data_out) { #  

									# if(data.ven_prog_acc_json_data_out.ven_prog_ord_prod__loc_id == 1) { #
										Lima
									# } #
									# if(data.ven_prog_acc_json_data_out.ven_prog_ord_prod__loc_id == 2) { #
										Paita
									# } #
									# if(data.ven_prog_acc_json_data_out.ven_prog_ord_prod__loc_id == 3) { #
										Sullana
									# } #
									# if(data.ven_prog_acc_json_data_out.ven_prog_ord_prod__loc_id == 4) { #
										Chalacala
									# } #
								# } #</div>
							</div>
							<div class="item">
								<i class="bullseye icon"></i>
								<div class="content"> Estado: # if(data.ven_prog_acc_json_data_out) { #  #: data.ven_prog_acc_json_data_out.ven_prog_ord_prod_estado # # } #</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="completed step">
				<i class="check icon"></i>
				<div class="content">
					<div class="title">Orden Producción Ahora</div>
					<div class="description">
						<div class="ui list">
							<div class="item">
								<i class="bullseye icon"></i>
								<div class="content"> Contenedor: <span # if(!data.ven_prog_acc_json_data_out || data.ven_prog_acc_json_data_out.ven_prog_ord_prod_contenedor != data.ven_prog_acc_json_data.ven_prog_ord_prod_contenedor ) { #  class="ui text green" # } #> #: data.ven_prog_acc_json_data.ven_prog_ord_prod_contenedor # </span></div>
							</div>
							<div class="item">
								<i class="bullseye icon"></i>
								<div class="content"> Localidad: <span # if(!data.ven_prog_acc_json_data_out || data.ven_prog_acc_json_data_out.ven_prog_ord_prod__loc_id != data.ven_prog_acc_json_data.ven_prog_ord_prod__loc_id ) { #  class="ui text green" # } #> 

									# if(data.ven_prog_acc_json_data.ven_prog_ord_prod__loc_id == 1) { #
										Lima
									# } #
									# if(data.ven_prog_acc_json_data.ven_prog_ord_prod__loc_id == 2) { #
										Paita
									# } #
									# if(data.ven_prog_acc_json_data.ven_prog_ord_prod__loc_id == 3) { #
										Sullana
									# } #
									# if(data.ven_prog_acc_json_data.ven_prog_ord_prod__loc_id == 4) { #
										Chalacala
									# } #
								
								 </span></div>
							</div>
							<div class="item">
								<i class="bullseye icon"></i>
								<div class="content"> Estado: <span # if(!data.ven_prog_acc_json_data_out || data.ven_prog_acc_json_data_out.ven_prog_ord_prod_estado != data.ven_prog_acc_json_data.ven_prog_ord_prod_estado ) { #  class="ui text green" # } #> #: data.ven_prog_acc_json_data.ven_prog_ord_prod_estado # </span></div>
							</div>
						</div>
					</div>
				</div>
			</div>
			
		# } else if(data.ven_prog_acc__ven_prog_id){ # 

			<div class="disabled step">
				<i class="times icon"></i>
				<div class="content">
					<div class="title">Programación Antes</div>
					<div class="description">
						<div class="ui list">
							<div class="item">
								<i class="bullseye icon"></i>
								<div class="content"> Fecha: # if(data.ven_prog_acc_json_data_out) { #  #: data.ven_prog_acc_json_data_out.ven_prog_fecha # # } #</div>
							</div>
							<div class="item">
								<i class="bullseye icon"></i>
								<div class="content"> Semana: # if(data.ven_prog_acc_json_data_out) { #  #: data.ven_prog_acc_json_data_out.ven_prog_semana # # } #</div>
							</div>
							<div class="item">
								<i class="bullseye icon"></i>
								<div class="content"> Fecha Inicio: # if(data.ven_prog_acc_json_data_out) { #  #: data.ven_prog_acc_json_data_out.ven_prog_semana_inicio # # } #</div>
							</div>
							<div class="item">
								<i class="bullseye icon"></i>
								<div class="content"> Fecha Final: # if(data.ven_prog_acc_json_data_out) { #  #: data.ven_prog_acc_json_data_out.ven_prog_semana_final # # } #</div>
							</div>
							<div class="item">
								<i class="bullseye icon"></i>
								<div class="content"> Estado: # if(data.ven_prog_acc_json_data_out) { #  #: data.ven_prog_acc_json_data_out.ven_prog_estado # # } #</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="completed step">
				<i class="check icon"></i>
				<div class="content">
					<div class="title">Programación Ahora</div>
					<div class="description">
						<div class="ui list">
							<div class="item">
								<i class="bullseye icon"></i>
								<div class="content"> Fecha: <span # if(!data.ven_prog_acc_json_data_out || data.ven_prog_acc_json_data_out.ven_prog_fecha != data.ven_prog_acc_json_data.ven_prog_fecha ) { #  class="ui text green" # } #> #: data.ven_prog_acc_json_data.ven_prog_fecha # </span></div>
							</div>
							<div class="item">
								<i class="bullseye icon"></i>
								<div class="content"> Semana: <span # if(!data.ven_prog_acc_json_data_out || data.ven_prog_acc_json_data_out.ven_prog_semana != data.ven_prog_acc_json_data.ven_prog_semana ) { #  class="ui text green" # } #> #: data.ven_prog_acc_json_data.ven_prog_semana # </span></div>
							</div>
							<div class="item">
								<i class="bullseye icon"></i>
								<div class="content"> Fecha Inicio: <span # if(!data.ven_prog_acc_json_data_out || data.ven_prog_acc_json_data_out.ven_prog_semana_inicio != data.ven_prog_acc_json_data.ven_prog_semana_inicio ) { #  class="ui text green" # } #> #: data.ven_prog_acc_json_data.ven_prog_semana_inicio # </span></div>
							</div>
							<div class="item">
								<i class="bullseye icon"></i>
								<div class="content"> Fecha Final: <span # if(!data.ven_prog_acc_json_data_out || data.ven_prog_acc_json_data_out.ven_prog_semana_final != data.ven_prog_acc_json_data.ven_prog_semana_final ) { #  class="ui text green" # } #> #: data.ven_prog_acc_json_data.ven_prog_semana_final # </span></div>
							</div>
							<div class="item">
								<i class="bullseye icon"></i>
								<div class="content"> Estado: <span # if(!data.ven_prog_acc_json_data_out || data.ven_prog_acc_json_data_out.ven_prog_estado != data.ven_prog_acc_json_data.ven_prog_estado ) { #  class="ui text green" # } #> #: data.ven_prog_acc_json_data.ven_prog_estado # </span></div>
							</div>
						</div>
					</div>
				</div>
			</div>
			
		# } #
		
	</div>

</script>

<script defer type="text/javascript" charset="utf-8">

    var startPage = function() { 

        $("#menuGeneralProgramacion .item").tab({
			ignoreFirstLoad: true,
			onFirstLoad: function(tabPath, parameterArray, historyEvent){

				switch(tabPath){
					case 'Programacion':

						InputDateTime({ input: $('#modalRegistroProgramacion #CalendarProgramacionRegistro'), type: 'date', formarter: 'DD "de" MMMM"," YYYY', today: true });

						TableKendo({
							variable: tabPath,
							input: $("#Listado" + tabPath),
							height: "calc(100%)",
							url: '/ventas/wsg/procesos-venta/listado-datos',
							template: '<a class="ui looping pulsating transition teal icon label" onclick="modalProgramacion();"><i class="plus icon"></i> Nueva Programación</a>'+
									  '<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabPath +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>'+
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
											template: '<a class="ui grey inverted icon label" data-content="Bitácora" data-variation="tiny grey inverted" data-position="top right" onclick="modalBitacoraProgramacion(#= ven_prog_id #);"><i class="history icon"></i></a>'+
													  '# if(ven_prog_estado != "Finalizado") { # '+
														'<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="modalEliminarProgramacion(#= ven_prog_id #);"><i class="trash icon"></i></a>'+
													  '# } #'+	
													  '# if(ven_prog_estado == "Registrado" || ven_prog_estado == "Revisado") { # '+
													  	'<a class="ui blue icon label" data-content="Editar" data-variation="tiny blue" data-position="left center" onclick="modalProgramacion(#= ven_prog_id #);"><i class="edit outline icon"></i></a>'+
													  	'<a class="ui teal icon label" data-content="Ingresar" data-variation="tiny teal" data-position="top right" onclick="modalIngresarProgramacion(#= ven_prog_id #);"><i class="sign out alternate icon"></i></a>'+
													  '# } #'+
													  '# if(ven_prog_estado == "Ingresado") { # '+
													 	 '<a class="ui olive icon label" data-content="Revisión" data-variation="tiny olive" data-position="top right" onclick="modalRevisarProgramacion(#= ven_prog_id #);"><i class="searchengin icon"></i></a>'+
														 '<a class="ui brown icon label" data-content="Anular" data-variation="tiny brown" data-position="top right" onclick="modalAnularProgramacion(#= ven_prog_id #);"><i class="ban icon"></i></a>'+
														 '<a class="ui red icon label" data-content="Finalizar" data-variation="tiny red" data-position="top right" onclick="modalFinalizarProgramacion(#= ven_prog_id #);"><i class="archive icon"></i></a>'+
													  '# } #',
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
											field: "", title: 'Estado', width: 150, attributes:{ style: "text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
											template: '# if(ven_prog_estado == "Registrado"){ # <div class="ui label">#= ven_prog_estado #</div> # } # ' +
													  '# if(ven_prog_estado == "Ingresado"){ # <div class="ui teal label">#= ven_prog_estado #</div> # } # ' +
													  '# if(ven_prog_estado == "Revisado"){ # <div class="ui olive label">#= ven_prog_estado #</div> # } # '+
													  '# if(ven_prog_estado == "Anulado"){ # <div class="ui brown label">#= ven_prog_estado #</div> # } # '+
													  '# if(ven_prog_estado == "Finalizado"){ # <div class="ui red label">#= ven_prog_estado #</div> # } # ',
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
											template: '<div class="ui label small # if(ven_prog_v_orden.split(",").at(-1) == 0) { # orange "> Original # } else {  # green"> Revisión #= ven_prog_v_orden.split(",").at(-1) # # } # </div>',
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

				}

            }
        });

    }

	//-------------------- funciones programacion --------------------//

	function modalProgramacion(id = ''){

		let modalProgramacion = $.modal({
			title: '<h4 class="ui header"><i class="settings icon"></i><div class="content">Registro Programación<div class="sub header">Semana de Programación</div></div></h4>',
			closable: false,
			closeIcon: true,
			autofocus: false,
			blurring: true,
			allowMultiple: true,
			class: 'longer fullscreen',
			content: '<div class="ui fluid teal segment raised">'+
					 '<form class="ui form" id="formRegistroProgramacion"><div class="two fields">'+
					 '<input type="hidden" name="ven_prog_id" data-validation="maxLength[50]" data-optional="true" placeholder="Identificador de la Programación...">'+
					 '<div class="field required"><label>Fecha Programación</label><div class="ui calendar" id="CalendarProgramacionRegistro"><div class="ui fluid input left icon"><i class="calendar icon"></i><input type="text" name="ven_prog_fecha" data-validation="empty" placeholder="Fecha Programación..." readonly></div></div></div>'+
					 '<div class="required field"><label>Semana <div class="ui mini basic circular icon red label" data-position="top left" data-tooltip="Dato generado por el sistema considerando el valor de Fecha Programación." data-variation="red mini"><i class="attention icon"></i></div></label><div class="ui icon input"><input type="text" class="ui grey label" name="ven_prog_semana" data-validation="empty" value="Auto Generado" placeholder="Auto Generado..." readonly><i class="minus icon"></i></div></div></div>'+
					 '<div class="field"><button class="ui fluid violet button icon"><i class="caret square down outline icon"></i> Registrar Programación</button></div></form></div>'+
					 '<div id="expansionPanel">'+
					 '<form class="ui form"><div class="field"><select id="ListadoOrdenProduccion" class="ui tiny vertically fitted raised segment"></select></div><div class="field ui segment"><label>Detalles de las Ordenes de Producción</label><div id="taskBoard"></div></div></form>'+
					 '</div>'+
					 '<div class="ui fluid teal segment raised dimmer_content"><div id="SpreadsheetProgramacionViewer"></div></div>',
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
				
				FormValidation({ form: $(this).find('#formRegistroProgramacion'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'Programacion', modal: $(this), closeModal: false, grid: $("#ListadoProgramacion"), 
					success: function(jsn){
						
						modalProgramacion.find(".dimmerProgramacion").dimmer('hide');
						
						
						modalProgramacion.find("#formRegistroProgramacion input[name='ven_prog_id']").val(jsn.id);
						modalProgramacion.find("#formRegistroProgramacion input[name='ven_prog_semana']").val(jsn.semana);
						
						fetch("/ventas/wsg/procesos-venta/point-excel-viewer?programacion=" + jsn.id)  // Asegúrate de que devuelve el archivo correctamente
						.then(response => response.blob())  // Convierte la respuesta en un Blob
						.then(blob => {
							let spreadsheet = modalProgramacion.find("#SpreadsheetProgramacionViewer").data("kendoSpreadsheet");
								spreadsheet.fromFile(blob);
								modalProgramacion.find('.dimmer_content').dimmer('hide');
							})
						.catch(error => console.error("Error al cargar el archivo:", error));
					}
				, clear: false });

				kendoMultiSelect({ input: $(this).find("#ListadoOrdenProduccion"), text: 'ven_arc_numero', value: 'ven_ord_prod_id', url: '/ventas/wsg/procesos-venta/listado-datos', table: 'OrdenProduccion', option: "-Seleccione-", label: "Órden Producción", 
					parameterMap: function(options){
							
						let params = JSON.stringify($.makeArray(options));
						options = {};
						options.params = params;
						options.table = 'OrdenProduccion';
						//options.estado = 'Ingresado';
						
						return options;
					},
					change: function(e){

					},
					select: function(e){

						this.close()

						modalProgramacion.find(".dimmerProgramacion").dimmer('show');

						let multiSelect = this;
						let dataItems = this.dataItems();
						let dataValues = this.value();

						dataItems.push(e.dataItem)

						e.preventDefault();

						// registrar la orden de produccion en la programacion

						let programacionOrdenProduccion = {
							ven_prog_ord_prod__ven_prog_id: modalProgramacion.find("input[name='ven_prog_id']").val(),
							ven_prog_ord_prod__ven_ord_prod_id:  e.dataItem.ven_ord_prod_id,
							ven_prog_ord_prod_contenedor: e.dataItem.ven_arc_contenedor
						};

						$.ajax({
							method: 'post',
							url: '/ventas/wsg/procesos-venta/registro-datos',
							data: {table: 'ProgramacionOrdenProduccion', datos: JSON.stringify(programacionOrdenProduccion)}
						}).done(function(jsn){

							if(jsn.status == 1){

								$.toast({
									class: 'error',
									message: jsn.error,
									displayTime: 5000,
									showProgress: 'bottom attached',
									classProgress: 'black',
									position: 'bottom attached',
									newestOnTop: true
								});
								
								modalProgramacion.find(".dimmerProgramacion").dimmer('hide');
								return false;
							}

							if(jsn.status == 2){

								let values = [...dataValues, e.dataItem.ven_ord_prod_id];

								$.each(dataItems, function(index, value){

									if(!multiSelect.dataSource.get(value.ven_ord_prod_id)){

										multiSelect.dataSource.add({ ven_arc_numero: value.ven_arc_numero, ven_ord_prod_id: value.ven_ord_prod_id, ven_arc_contenedor: value.ven_arc_contenedor });
										
									}	

									multiSelect.value(values);

								});

								let taskBoard = modalProgramacion.find("#taskBoard").data("kendoTaskBoard");

								taskBoard.addColumn({ ven_arc_numero: e.dataItem.ven_arc_numero, ven_ord_prod_id: e.dataItem.ven_ord_prod_id, ven_prog_ord_prod_contenedor: jsn.contenedor, ven_prog_ord_prod_id: jsn.id, ven_prog_ord_prod_estado: 'Registrado', ven_prog_ord_prod__loc_id: jsn.localidad, ven_prog_ord_prod_observacion: ''});
								taskBoard.saveColumn();

								taskBoard.dataSource.transport.parameterMap = function(options){ 

									let params = JSON.stringify($.makeArray(options));
									
									options = {};
									//options.params = params;
									options.table = 'ProgramacionOrdenProduccionProducto';
									options.ordenProducciones = values.join(",");
									options.programacion = modalProgramacion.find("#formRegistroProgramacion input[name='ven_prog_id']").val();
									
									return options;
									
								};

								taskBoard.dataSource.read().then(function(){

									fetch("/ventas/wsg/procesos-venta/point-excel-viewer?programacion=" + modalProgramacion.find("#formRegistroProgramacion input[name='ven_prog_id']").val())  // Asegúrate de que devuelve el archivo correctamente
									.then(response => response.blob())  // Convierte la respuesta en un Blob
									.then(blob => {
										let spreadsheet = modalProgramacion.find("#SpreadsheetProgramacionViewer").data("kendoSpreadsheet");
										spreadsheet.fromFile(blob);
										modalProgramacion.find(".dimmerProgramacion").dimmer('hide');
									})
									.catch(error => console.error("Error al cargar el archivo:", error));

								});

							}

						});						

					},
					deselect: function(e){

						modalProgramacion.find(".dimmerProgramacion").dimmer('show');

						let taskBoard = modalProgramacion.find("#taskBoard").data("kendoTaskBoard"); // instancia del objeto taskboard

						let column = taskBoard.columnByStatus(e.dataItem.ven_ord_prod_id); // obtener la columna referenciando el id de la orden de produccion

						let programacion = taskBoard.columnDataItem(column).get('ven_prog_ord_prod_id'); // obtener la id de la programacion orden produccion de la columna para su eliminacion de la BD

						$.ajax({
							method: 'post',
							url: '/ventas/wsg/procesos-venta/eliminar-datos',
							data: {table: 'ProgramacionOrdenProduccion', id: programacion}
						}).done(function(jsn){

							if(jsn.status == 1){
								console.log('No se encontró la Programación');
								modalProgramacion.find(".dimmerProgramacion").dimmer('hide');
								return false;
							}

							if(jsn.status == 2){

								taskBoard.deleteColumn(column); // eliminar la columna del taskboard
								taskBoard.saveColumn(); // actualizar las columnas

								taskBoard.dataSource.transport.parameterMap = function(options){ 

									let params = JSON.stringify($.makeArray(options));
									
									options = {};
									//options.params = params;
									options.table = 'ProgramacionOrdenProduccionProducto';
									options.ordenProducciones =  modalProgramacion.find("#ListadoOrdenProduccion").data("kendoMultiSelect").value().join(",");
									options.programacion = modalProgramacion.find("#formRegistroProgramacion input[name='ven_prog_id']").val();
									
									return options;
									
								};

								taskBoard.dataSource.read().then(function(){

									fetch("/ventas/wsg/procesos-venta/point-excel-viewer?programacion=" + modalProgramacion.find("#formRegistroProgramacion input[name='ven_prog_id']").val())  // Asegúrate de que devuelve el archivo correctamente
									.then(response => response.blob())  // Convierte la respuesta en un Blob
									.then(blob => {
										let spreadsheet = modalProgramacion.find("#SpreadsheetProgramacionViewer").data("kendoSpreadsheet");
										spreadsheet.fromFile(blob);
										modalProgramacion.find(".dimmerProgramacion").dimmer('hide');
									})
									.catch(error => console.error("Error al cargar el archivo:", error));

								});

								
							}


						});

					}
				, fields: { id: 'ven_ord_prod_id' } });

				$(this).find("#expansionPanel").kendoExpansionPanel({
					expanded: false,
					title: "Órdenes de Producción",
					subTitle: "Asignar",
				});

				$(this).find("#expansionPanel").data("kendoExpansionPanel").wrapper.addClass("ui fluid teal segment raised dimmer_content");

				$(this).find('.dimmer_content').dimmer({
					closable: false,
					displayLoader: false,
					variation: 'inverted',
				}).dimmer('show');

				kendoTaskBoard({ input: $(this).find("#taskBoard"), 
					requestStart: function(e){

						// if (e.type === "update") {
						// 	modalProgramacion.dimmer('show');
						// }

					},
					requestEnd: function(e) {
					
						// if (e.type === "update") {

						// 	if(e.response.status == 1){

						// 		const data = e.sender.data();

						// 		let item = e.sender.get(e.response.id);
						// 		let index =  e.sender.data().indexOf(item);

						// 		let taskBoard = modalProgramacion.find("#taskBoard").data("kendoTaskBoard");
								
						// 		setTimeout(function(){

						// 			taskBoard.executeCommand({command: "ClosePaneCommand"});
									
						// 			taskBoard.editCard(taskBoard.items().eq(index));

								
						// 		})	

						// 		$.toast({
						// 			class: 'error',
						// 			message: e.response.details,
						// 			displayTime: 5000,
						// 			showProgress: 'bottom attached',
						// 			classProgress: 'black',
						// 			position: 'bottom attached',
						// 			newestOnTop: true
						// 		});
								
						// 		modalProgramacion.dimmer('hide');
						// 		return false;
						// 	}

						// 	if(e.response.status == 2){

						// 		$.toast({
						// 			class: 'success',
						// 			message: e.response.success,
						// 			displayTime: 5000,
						// 			showProgress: 'bottom',
						// 			classProgress: 'black'
						// 		});

						// 		fetch("/ventas/wsg/procesos-venta/point-excel-viewer?programacion=" + e.response.programacion)  // Asegúrate de que devuelve el archivo correctamente
						// 		.then(response => response.blob())  // Convierte la respuesta en un Blob
						// 		.then(blob => {
						// 			let spreadsheet = modalProgramacion.find("#SpreadsheetProgramacionViewer").data("kendoSpreadsheet");
						// 			spreadsheet.fromFile(blob);
						// 			modalProgramacion.dimmer('hide');
						// 		})
						// 		.catch(error => console.error("Error al cargar el archivo:", error));

						// 	}

						// }
					},
					editColumn: function(e){

						let modalEditarColumna = $.modal({
							context: modalProgramacion,
							title: '<h4 class="ui header"><i class="settings icon"></i><div class="content">Orden Producción: '+ e.column.ven_arc_numero +'<div class="sub header">Editar cantidad del contenedor a programar</div></div></h4>',
							autofocus: false,
							blurring: true,
							class: 'small',
							closeIcon: true,
							content: '<form class="ui form">'+
									 '<input type="hidden" name="ven_prog_ord_prod_id" data-validation="maxLength[50], empty" value="'+e.column.ven_prog_ord_prod_id+'" placeholder="Identificador de la Programación Orden Producción...">'+
									 '<input type="hidden" name="ven_prog_ord_prod__ven_ord_prod_id" data-validation="maxLength[50], empty" value="'+e.column.ven_ord_prod_id+'" placeholder="Identificador de la Orden Producción...">'+
									 '<div class="required field"><label>Cantidad Contenedor</label><div class="ui icon input"><input type="text" class="ui label" name="ven_prog_ord_prod_contenedor" data-validation="empty, integer" value="'+e.column.ven_prog_ord_prod_contenedor+'" placeholder="Contenedor..."><i class="minus icon"></i></div></div></div>'+
									 '<div class="required field"><select id="SelectLocalidad" class="ui tiny vertically fitted raised segment" name="ven_prog_ord_prod__loc_id" data-validation="empty" data-error="Localidad Embarque"></select></div>'+
									 '<div class="field"><label>Observación</label><div class="ui icon input"><input type="text" class="ui label" name="ven_prog_ord_prod_observacion" value="'+((e.column.ven_prog_ord_prod_observacion) ? e.column.ven_prog_ord_prod_observacion: '')+'" data-validation="" data-optional="true" placeholder="Observación..."><i class="minus icon"></i></div></div>'+
									 '</form>',
							onShow: function(){

								kendoDropDownList({ input: $(this).find("#SelectLocalidad"), text: 'loc_nombre', value: 'loc_id', url: '/ventas/wsg/procesos-venta/listado-datos', option: "-Seleccione-", label: "Localidad de Embarque",
									parameterMap: function(options){
							
										let params = JSON.stringify($.makeArray(options));
										options = {};
										options.params = params;
										options.table = 'Localidad';
										
										return options;
									}, val: e.column.ven_prog_ord_prod__loc_id, autoBind: true
								});

								//$(this).find("#SelectLocalidad").data("kendoDropDownList").select(1);

								FormValidation({ form: $(this).find('form'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'ProgramacionOrdenProduccion', modal: $(this), closeModal: true, 
									success: function(jsn){

										e.sender.columnDataItem(e.sender.columnByStatus(jsn.ordenProduccion)).ven_prog_ord_prod_contenedor = jsn.contenedor;
										e.sender.columnDataItem(e.sender.columnByStatus(jsn.ordenProduccion)).ven_prog_ord_prod_observacion = jsn.observacion;
										e.sender.load();

										fetch("/ventas/wsg/procesos-venta/point-excel-viewer?programacion=" + jsn.programacion)  // Asegúrate de que devuelve el archivo correctamente
										.then(response => response.blob())  // Convierte la respuesta en un Blob
										.then(blob => {
											let spreadsheet = modalProgramacion.find("#SpreadsheetProgramacionViewer").data("kendoSpreadsheet");
												spreadsheet.fromFile(blob);
												modalEditarColumna.dimmer('hide');
												modalEditarColumna.modal('hide');
											})
										.catch(error => console.error("Error al cargar el archivo:", error));

									},
									fail: function(jsn){

										$.toast({
											class: 'error',
											message: jsn.details,
											displayTime: 5000,
											showProgress: 'bottom attached',
											classProgress: 'black',
											position: 'bottom attached',
											newestOnTop: true
										});

									},
									rules: {
										localidad: {
											identifier  : 'ven_prog_ord_prod__loc_id',
											rules: [ {
												type   : 'empty'
											}]
										},
									}
								});

							},
							actions: [
								{
									text: 'Cambiar',
									class: 'green',
									click: function(){

										modalEditarColumna.find('form').submit();

										return false;
									}
								},
								{
									text: 'Cancelar',
									class: 'red basic'
								}
							],
						}).modal('show');

						e.preventDefault();

					},
					editCard: function(e){

						console.log(e);

						e.preventDefault();

						let modalEditarCard = $.modal({
							context: modalProgramacion,
							//title: '<h4 class="ui header"><i class="settings icon"></i><div class="content">Producto: '+ jsn.datosProgramacionOrdenProduccionProducto.ven_ord_prod_prodc_titulo +'<div class="sub header">'+jsn.datosProgramacionOrdenProduccionProducto.art_codigo+'</div></div></h4>',
							title: '<h4 class="ui header"><i class="settings icon"></i><div class="content">Producto: '+ e.card.ven_ord_prod_prodc_titulo +'<div class="sub header">'+e.card.art_codigo+'</div></div></h4>',
							autofocus: false,
							blurring: true,
							class: '',
							closeIcon: true,
							content: '<form class="ui form">'+
										'<input type="hidden" name="ven_prog_ord_prod_prodc_id" data-validation="maxLength[50], empty"  placeholder="Identificador de la Programación Orden Producción Producto...">'+
										'<input type="hidden" name="ven_prog_ord_prod_prodc__ven_ord_prod_prodc_id" data-validation="maxLength[50], empty" placeholder="Identificador de la Orden Producción Producto...">'+
										'<div class="three fields">'+
										'<div class="required field"><label>Cantidad Programada</label><div class="ui icon input"><input type="text" class="ui label" name="ven_prog_ord_prod_prodc_cantidad" data-validation="empty, decimal[0.0001..999999999.9999]"  placeholder="Cantidad Programada..."><i class="minus icon"></i></div></div>'+
										'<div class="required field"><label>Divider</label><div class="ui icon input"><input type="text" class="ui label" name="ven_prog_ord_prod_prodc_divider" data-validation="empty, decimal[0.0001..999999999.9999]" placeholder="Divider..."><i class="minus icon"></i></div></div>'+
										'<div class="required field"><label>Bulto</label><div class="ui icon input"><input type="text" class="ui label" name="ven_prog_ord_prod_prodc_bulto" data-validation="empty, decimal[0.0001..999999999.9999]" placeholder="Bulto..."><i class="minus icon"></i></div></div>'+
										'</div>'+
										'<div class="two fields">'+
										'<div class="field"><label>Peso Bruto</label><div class="ui icon input"><input type="text" class="ui label" name="ven_prog_ord_prod_prodc_peso_bruto" data-validation="" data-optional="true" placeholder="Peso Bruto..."><i class="minus icon"></i></div></div>'+
										'<div class="required field"><select id="SelectExcel" class="ui tiny vertically fitted raised segment" name="ven_prog_ord_prod_prodc_excel" data-validation="empty" data-error="Considerar Excel"></select></div>'+
										'</div>'+
										'</form>',
							onShow: function(){

								let dimmerCard = $(this).dimmer({
									dimmerName: 'dimmerProgramacion',
									displayLoader: true,
									loaderVariation: 'slow orange medium elastic',
									loaderText: 'cargando...'
								}).dimmer('show');

								kendoDropDownList({ input: $(this).find("#SelectExcel"), text: 'text', value: 'value', dataSource: [{ value: 1, text: 'Considerar' }, { value: 2, text: 'No Considerar' }], option: "-Seleccione-", label: "Considerar Excel" });

								FormValidation({ form: $(this).find('form'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'ProgramacionOrdenProduccionProducto', modal: $(this), closeModal: true, 
									success: function(jsn){

										let taskBoard = modalProgramacion.find("#taskBoard").data("kendoTaskBoard");

										taskBoard.dataSource.read().then(function(){

											fetch("/ventas/wsg/procesos-venta/point-excel-viewer?programacion=" + jsn.programacion)  // Asegúrate de que devuelve el archivo correctamente
											.then(response => response.blob())  // Convierte la respuesta en un Blob
											.then(blob => {
												let spreadsheet = modalProgramacion.find("#SpreadsheetProgramacionViewer").data("kendoSpreadsheet");
													spreadsheet.fromFile(blob);
													modalEditarCard.dimmer('hide');
													modalEditarCard.modal('hide');
												})
											.catch(error => console.error("Error al cargar el archivo:", error));

										});

									},
									fail: function(jsn){

										$.toast({
											class: 'error',
											message: jsn.details,
											displayTime: 5000,
											showProgress: 'bottom attached',
											classProgress: 'black',
											position: 'bottom attached',
											newestOnTop: true
										});

									},
										onValid: function(){

										if($(this).attr('name') == 'ven_prog_ord_prod_prodc_cantidad'){

											let suma = Number($(this).val()) / Number(modalEditarCard.find("input[name='ven_prog_ord_prod_prodc_divider']").val());

											modalEditarCard.find("input[name='ven_prog_ord_prod_prodc_bulto']").val(suma.toFixed(2));
										}

										if($(this).attr('name') == 'ven_prog_ord_prod_prodc_divider'){

											let suma = Number(modalEditarCard.find("input[name='ven_prog_ord_prod_prodc_cantidad']").val()) / Number($(this).val());

											modalEditarCard.find("input[name='ven_prog_ord_prod_prodc_bulto']").val(suma.toFixed(2));
										}

									},
									rules: {
										excel: {
											identifier  : 'ven_prog_ord_prod_prodc_excel',
											rules: [ {
												type   : 'empty'
											}]
										},
									}
								});

							},
							onVisible: function(){

								if(e.card.ven_prog_ord_prod_prodc_id == ''){
									modalEditarCard.dimmer('hide');
								}

								if(e.card.ven_prog_ord_prod_prodc_id != ''){

									$.ajax({
										method: 'post',
										url: '/ventas/wsg/procesos-venta/seleccionar-datos',
										data: {table: 'ProgramacionOrdenProduccionProducto', id: e.card.ven_prog_ord_prod_prodc_id}
									}).done(function(jsn){

										modalEditarCard.dimmer('hide');
										

										if(jsn.status == 1){

											$.toast({
												class: 'error',
												message: jsn.error,
												displayTime: 5000,
												classProgress: 'black',
												preserveHTML: false
											});

										}

										if(jsn.status == 2){

											$.toast({
												class: 'success', 	
												message: jsn.success,
												displayTime: 5000,
												classProgress: 'black',
												preserveHTML: false
											});

											let form = modalEditarCard.find('form');

											let formNamesProgramacionOrdenProduccionProducto = form.serializeArray(); // obtiene todos inputs y values que tengan asignado un name

											$.each(formNamesProgramacionOrdenProduccionProducto, function(index, element){
								
												form.form('set value', element.name, jsn.datosProgramacionOrdenProduccionProducto[element.name]);

											});

											modalEditarCard.find("#SelectExcel").data("kendoDropDownList").value(jsn.datosProgramacionOrdenProduccionProducto.ven_prog_ord_prod_prodc_excel);
											

										}

									})


								}

							},
							actions: [
								{
									text: 'Cambiar',
									class: 'green',
									click: function(){

										modalEditarCard.find('form').submit();

										return false;
									}
								},
								{
									text: 'Cancelar',
									class: 'red basic'
								}
							],
							onHide: function(){
								modalEditarCard.find("#SelectExcel").data('kendoDropDownList').destroy();
							}
						}).modal('show');
						
						return false;

					},
					execute: function(e){
						console.log(e);

						if(e.command == 'AddCardCommand'){

							e.preventDefault();

							let modalEditarCard = $.modal({
								context: modalProgramacion,
								title: '<h4 class="ui header"><i class="settings icon"></i><div class="content">Producto Nuevo<div class="sub header">Detalles del Nuevo Producto</div></div></h4>',
								autofocus: false,
								blurring: true,
								class: '',
								closeIcon: true,
								content: '<form class="ui form">'+
											'<input type="hidden" name="ven_prog_ord_prod_prodc__ven_prog_ord_prod_id" data-validation="maxLength[50], empty" value="'+e.options.column.ven_prog_ord_prod_id+'"  placeholder="Identificador de la Programación Orden Producción Producto...">'+
											'<div class="required field"><select id="SelectProducto" class="ui tiny vertically fitted raised segment" name="ven_prog_ord_prod_prodc__ven_ord_prod_prodc_id" data-validation="empty" data-error="Seleccionar Producto"></select></div>'+
											'<div class="three fields">'+
											'<div class="required field"><label>Cantidad Programada</label><div class="ui icon input"><input type="text" class="ui label" name="ven_prog_ord_prod_prodc_cantidad" data-validation="empty, decimal[0.0001..999999999.9999]"  placeholder="Cantidad Programada..."><i class="minus icon"></i></div></div>'+
											'<div class="required field"><label>Divider</label><div class="ui icon input"><input type="text" class="ui label" name="ven_prog_ord_prod_prodc_divider" data-validation="empty, decimal[0.0001..999999999.9999]" placeholder="Divider..."><i class="minus icon"></i></div></div>'+
											'<div class="required field"><label>Bulto</label><div class="ui icon input"><input type="text" class="ui label" name="ven_prog_ord_prod_prodc_bulto" data-validation="empty, decimal[0.0001..999999999.9999]" placeholder="Bulto..."><i class="minus icon"></i></div></div>'+
											'</div>'+
											'<div class="two fields">'+
											'<div class="field"><label>Peso Bruto</label><div class="ui icon input"><input type="text" class="ui label" name="ven_prog_ord_prod_prodc_peso_bruto" data-validation="" data-optional="true" placeholder="Peso Bruto..."><i class="minus icon"></i></div></div>'+
											'<div class="required field"><select id="SelectExcel" class="ui tiny vertically fitted raised segment" name="ven_prog_ord_prod_prodc_excel" data-validation="empty" data-error="Considerar Excel"></select></div>'+
											'</div>'+
											'</form>',
								onShow: function(){

									let dimmerCard = $(this).dimmer({
										dimmerName: 'dimmerCard',
										displayLoader: true,
										loaderVariation: 'slow orange medium elastic',
										loaderText: 'cargando...'
									}).dimmer('show');

									kendoDropDownList({ input: $(this).find("#SelectExcel"), text: 'text', value: 'value', dataSource: [{ value: 1, text: 'Considerar' }, { value: 2, text: 'No Considerar' }], option: "-Seleccione-", label: "Considerar Excel" });

									kendoDropDownList({ input: $(this).find("#SelectProducto"), text: 'ven_prod_titulo', value: 'ven_prod_id', url: '/ventas/wsg/procesos-venta/listado-datos', option: "-Seleccione-", label: "Producto",
										parameterMap: function(options){
								
											let params = JSON.stringify($.makeArray(options));
											options = {};
											options.params = params;
											options.table = 'Producto';
											
											return options;
										}, fields: { id: 'ven_prod_id' }, template: '<strong>#= ven_prod_titulo # # if(ven_prod_talla){ # - #= ven_prod_talla # # } # </strong><br><em>#= art_codigo #</em>', valueTemplate: '<strong>#= art_codigo #</strong>: <span>#= ven_prod_titulo # # if(ven_prod_talla){ # - #= ven_prod_talla # # } #</span>'
									 });

									FormValidation({ form: $(this).find('form'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'ProgramacionOrdenProduccionProducto', modal: $(this), closeModal: true, 
										success: function(jsn){

											let taskBoard = modalProgramacion.find("#taskBoard").data("kendoTaskBoard");

											taskBoard.dataSource.read().then(function(){

												fetch("/ventas/wsg/procesos-venta/point-excel-viewer?programacion=" + jsn.programacion)  // Asegúrate de que devuelve el archivo correctamente
												.then(response => response.blob())  // Convierte la respuesta en un Blob
												.then(blob => {
													let spreadsheet = modalProgramacion.find("#SpreadsheetProgramacionViewer").data("kendoSpreadsheet");
														spreadsheet.fromFile(blob);
														modalEditarCard.dimmer('hide');
														modalEditarCard.modal('hide');
													})
												.catch(error => console.error("Error al cargar el archivo:", error));

											});

										},
										fail: function(jsn){

											$.toast({
												class: 'error',
												message: jsn.details,
												displayTime: 5000,
												showProgress: 'bottom attached',
												classProgress: 'black',
												position: 'bottom attached',
												newestOnTop: true
											});

										},
										onValid: function(){

											if($(this).attr('name') == 'ven_prog_ord_prod_prodc_cantidad'){

												let suma = Number($(this).val()) / Number(modalEditarCard.find("input[name='ven_prog_ord_prod_prodc_divider']").val());

												modalEditarCard.find("input[name='ven_prog_ord_prod_prodc_bulto']").val(suma.toFixed(2));
											}

											if($(this).attr('name') == 'ven_prog_ord_prod_prodc_divider'){

												let suma = Number(modalEditarCard.find("input[name='ven_prog_ord_prod_prodc_cantidad']").val()) / Number($(this).val());

												modalEditarCard.find("input[name='ven_prog_ord_prod_prodc_bulto']").val(suma.toFixed(2));
											}

										},
										rules: {
											excel: {
												identifier  : 'ven_prog_ord_prod_prodc_excel',
												rules: [ {
													type   : 'empty'
												}]
											},
										}
									});

								},
								onVisible: function(){
									
									modalEditarCard.dimmer('hide');

								},
								actions: [
									{
										text: 'Cambiar',
										class: 'green',
										click: function(){

											modalEditarCard.find('form').submit();

											return false;
										}
									},
									{
										text: 'Cancelar',
										class: 'red basic'
									}
								],
								onHide: function(){
									modalEditarCard.find("#SelectExcel").data('kendoDropDownList').destroy();
								}
							}).modal('show');

							return false;

						}
					},
					
				});

				KendoSpreadsheet({ input: $(this).find("#SpreadsheetProgramacionViewer")});

			},
			onVisible: function(){
				
				InputDateTime({ input: $(this).find('#CalendarProgramacionRegistro'), type: 'date', formarter: 'DD "de" MMMM"," YYYY', today: true });

				if(id == ''){
					modalProgramacion.dimmer('hide');
				}

				if(id != ''){

					$.ajax({
						method: 'post',
						url: '/ventas/wsg/procesos-venta/seleccionar-datos',
						data: {
							table: 'Programacion',
							id: id
						}
					}).done(function(jsn){

						if(jsn.status == 1){

							modalProgramacion.dimmer('hide');
							return false;

						}

						modalProgramacion.find("#formRegistroProgramacion input[name='ven_prog_id']").val(jsn.datosProgramacion.ven_prog_id);
						modalProgramacion.find("#formRegistroProgramacion input[name='ven_prog_semana']").val(jsn.datosProgramacion.ven_prog_semana);
						modalProgramacion.find("#formRegistroProgramacion input[name='ven_prog_fecha']").val(jsn.datosProgramacion.ven_prog_fecha);

						fetch("/ventas/wsg/procesos-venta/point-excel-viewer?programacion=" + jsn.datosProgramacion.ven_prog_id)  // Asegúrate de que devuelve el archivo correctamente
						.then(response => response.blob())  // Convierte la respuesta en un Blob
						.then(blob => {
							let spreadsheet = modalProgramacion.find("#SpreadsheetProgramacionViewer").data("kendoSpreadsheet");
								spreadsheet.fromFile(blob);
							})
						.catch(error => console.error("Error al cargar el archivo:", error));

						let ProgramacionOrdenProduccion = new kendo.data.DataSource({
							transport: {
								read:  {
									url: '/ventas/wsg/procesos-venta/listado-datos',
									dataType: "jsonp",
									type:'post'
								},
								parameterMap: function(options){ 

									let params = JSON.stringify($.makeArray(options));
									
									options = {};
									options.params = params;
									options.table = 'ProgramacionOrdenProduccion';
									options.programacion = jsn.datosProgramacion.ven_prog_id;
									
									return options;
									
								}
							},
							serverPaging: true,
							serverSorting: true,
							serverFiltering: true,
							schema: {
								data: 'data',
								total: 'count'
							}
						});

						ProgramacionOrdenProduccion.fetch(function(){

							modalProgramacion.find('.dimmer_content').dimmer('hide');

							if(ProgramacionOrdenProduccion.total() == 0){

								modalProgramacion.dimmer('hide');
								return false;

							}

							let multiSelect = modalProgramacion.find("#ListadoOrdenProduccion").data("kendoMultiSelect");

							let taskBoard = modalProgramacion.find("#taskBoard").data("kendoTaskBoard");
							let valuesProgramacionOrdenProduccion = [];
							let valuesOrdenProduccion = [];

							$.each(ProgramacionOrdenProduccion.data(), function(index, value){

								taskBoard.addColumn({ ven_arc_numero: value.ven_arc_numero, ven_ord_prod_id: value.ven_ord_prod_id, ven_prog_ord_prod_contenedor: value.ven_prog_ord_prod_contenedor, ven_prog_ord_prod_id : value.ven_prog_ord_prod_id, ven_prog_ord_prod_estado: value.ven_prog_ord_prod_estado, ven_prog_ord_prod__loc_id: value.ven_prog_ord_prod__loc_id, ven_prog_ord_prod_observacion: value.ven_prog_ord_prod_observacion});
								taskBoard.saveColumn();

								valuesProgramacionOrdenProduccion.push(value.ven_prog_ord_prod_id);
								valuesOrdenProduccion.push(value.ven_ord_prod_id);

								if(!multiSelect.dataSource.get(value.ven_ord_prod_id)){

									multiSelect.dataSource.add({ ven_arc_numero: value.ven_arc_numero, ven_ord_prod_id: value.ven_ord_prod_id, ven_arc_contenedor: value.ven_arc_contenedor});

								}

								multiSelect.value(valuesOrdenProduccion);

							});

							taskBoard.dataSource.transport.parameterMap = function(options){ 

								let params = JSON.stringify($.makeArray(options));
								
								options = {};
								options.params = params;
								options.table = 'ProgramacionOrdenProduccionProducto';
								options.programacionOrdenProducciones = valuesProgramacionOrdenProduccion.join(",");
								
								return options;
								
							};

							taskBoard.dataSource.read();

							modalProgramacion.dimmer('hide');

						});

					});

				}
			},
			onHide: function(){

				modalProgramacion.find("#taskBoard").data('kendoTaskBoard').destroy();
				modalProgramacion.find("#ListadoOrdenProduccion").data('kendoMultiSelect').destroy();
				modalProgramacion.find("#SpreadsheetProgramacionViewer").data("kendoSpreadsheet").destroy();

			},
			onHidden: function(){

				modalProgramacion.remove();

			}
		}).modal('show');

	}

	function modalEliminarProgramacion(id){

		ModalAcciones({ title: 'Confirmar Eliminar Programación?', url: '/ventas/wsg/procesos-venta/eliminar-datos', data: { id: id, table: 'Programacion' }, kendo: $("#ListadoProgramacion")});
		
	}

	function modalIngresarProgramacion(id){

		ModalAcciones({ title: 'Confirmar Ingresar Programación?', url: '/ventas/wsg/procesos-venta/ingresar-programacion', data: { id: id, table: 'Programacion' }, kendo: $("#ListadoProgramacion")});
		
	}

	function modalRevisarProgramacion(id){

		ModalAcciones({ title: 'Confirmar Revisar Programación?', url: '/ventas/wsg/procesos-venta/revisar-programacion', data: { id: id, table: 'Programacion' }, kendo: $("#ListadoProgramacion")});
		
	}

	function modalFinalizarProgramacion(id){

		ModalAcciones({ title: 'Confirmar Finalizar Programación?', url: '/ventas/wsg/procesos-venta/finalizar-programacion', data: { id: id, table: 'Programacion' }, kendo: $("#ListadoProgramacion")});
		
	}

	function modalAnularProgramacion(id){

		ModalAcciones({ title: 'Confirmar Anular Programación?', url: '/ventas/wsg/procesos-venta/anular-programacion', data: { id: id, table: 'Programacion' }, kendo: $("#ListadoProgramacion")});
		
	}

	function modalBitacoraProgramacion(id){

		let modalBitacoraProgramacion = $.modal({
			title: '<h4 class="ui header"><i class="settings icon"></i><div class="content">Bitácora Programación<div class="sub header">Detalles de las acciones realizadas en la programación</div></div></h4>',
			closable: true,
			closeIcon: true,
			autofocus: false,
			blurring: true,
			class: '',
			content: '<div class="ui fluid teal segment raised"><div id="Timeline"></div></div>',
			classContent: 'scrolling',
			onShow: function(){

				$(this).css('max-height', '100%');
				$(this).find('.content').css('max-height', 'calc(90vh - 10rem)');
				$(this).find('.content').css('max-width', 'unset');

				//$(this).find('.content').css('padding', 'unset');

				let dimmerBitacoraProgramacion = $(this).dimmer({
					dimmerName: 'dimmerBitacoraProgramacion',
					displayLoader: true,
					loaderVariation: 'slow orange medium elastic',
					loaderText: 'cargando...'
				}).dimmer('show');

				kendoTimeline({ input: $(this).find("#Timeline"), url: '/ventas/wsg/procesos-venta/listado-datos', 
					parameterMap: function(options){
							
						let params = JSON.stringify($.makeArray(options));

						options = {};
						options.params = params;
						options.table = 'ProgramacionAccion';
						options.programacion = id;
						
						return options;
					},
					dataBound: function(e){
						
						e.sender._eventsList.find('li').first().find('span').text('Movimientos');
						
					}
				});

			},
			onVisible: function(){

				modalBitacoraProgramacion.dimmer('hide');

			},
			onHide: function(){

			},
			onHidden: function(){

				modalBitacoraProgramacion.remove();

			}
		}).modal('show');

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
	} // fomantic Ui - semantic

	function FormValidation(objeto){  // fomantic Ui - semantic
		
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

		
		
	} // fomantic Ui - semantic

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
					parameterMap: objeto.parameterMap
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

	function kendoTaskBoard(objeto){

		if (objeto.input.data("kendoTaskBoard")) {
			console.log('Ya existe el kendoTaskBoard '+ objeto.input.attr('id'));
			return false;
		}

		objeto.input.kendoTaskBoard({
			reorderable: false,
			autobind: false,
			dataTitleField: "ven_ord_prod_prodc_titulo",
			dataCategoryField: "ven_prog_ord_prod_prodc_excel",
			dataDescriptionField: "art_codigo",
			dataStatusField: "ven_ord_prod_id",
			dataOrderField: "",
			dataSource: { 
				transport: { 
					read: { 
						url: '/ventas/wsg/procesos-venta/listado-datos',
						dataType: "jsonp",
						type:'post'
					},
					update: { 
						url: '/ventas/wsg/procesos-venta/registro-datos',
						dataType: "json",
						type:'post'
					}
				},
				requestStart: objeto.requestStart,
				requestEnd: objeto.requestEnd,
				pageSize: 20, 
				serverPaging: true,
				serverFiltering: true,
				serverSorting: true,
				schema: {
					data: 'data',
					total: 'count',
					model: {
						id: 'ven_prog_ord_prod_prodc_id',
						fields: {
							ven_prog_ord_prod_prodc_id: { type: "number" },
							ven_ord_prod_prodc_titulo: { type: "string" },
							art_codigo: { type: "string" },
							ven_ord_prod_prodc__ven_ord_prod_id: { type: "string" },
							ven_prog_ord_prod_prodc_cantidad: { type: "number", validation: { required: { message: 'Ingrese la cantidad a programar.' } }},
							ven_prog_ord_prod_prodc_divider: { type: "number", validation: { required: { message: 'El campo Divider necesita un valor' } } },
							ven_prog_ord_prod_prodc_bulto: { type: "number",  validation: { required: { message: 'El campo Bulto necesita un valor' } } },
							ven_prog_ord_prod_prodc_peso_bruto: { type: "number" },
						}
					}
				}	
			},
			deleteColumn: objeto.deleteColumn,
			editColumn: objeto.editColumn,
			saveColumn: objeto.saveColumn,
			editCard: objeto.editCard,
			saveCard: objeto.saveCard,
			addCard: function(e){

				console.log('add card');

				e.preventDefault();

			},
			select: function(e){

				e.preventDefault();

			},
			columns: [],
			resources: [{
				field: "ven_prog_ord_prod_prodc_excel",
				dataColorField: "Color",
				dataTextField: "Text",
				dataValueField: "Value",
				dataSource: [
					{ Value: 1, Text: "Considerar", Color: "green" },
					{ Value: 2, Text: "No Considerar", Color: "red" },
				]
			}],
			columnSettings: {
				dataStatusField: "ven_ord_prod_id",
				dataTextField: "ven_prog_ord_prod_contenedor",
				dataOrderField: "",
				buttons: ['editColumn', 'addCard'],
				template: '#= ven_arc_numero# <span class="k-spacer"></span> <span>Contenedor:</span> #= ven_prog_ord_prod_contenedor# <span class="k-spacer"></span> #if(ven_prog_ord_prod_estado == "Registrado") { #  #=buttons# # } #'
			},
			cardMenu: ['editCard'],
			toolbar: ['search'],
			execute: objeto.execute,
			// previewPane: {
			// 	template: '<p>Codigo: #:art_codigo #</p><p>Disponible: #:ven_prog_ord_prod_prodc_cantidad#</p><p></p><p>Programado: #if(ven_prog_ord_prod_prodc_cantidad){ # #:ven_prog_ord_prod_prodc_cantidad# # } else { # 0 # } #</p><p></p><p>Bulto: #if(ven_prog_ord_prod_prodc_bulto){ # #:ven_prog_ord_prod_prodc_bulto# # } else { # 0 # } #</p><p></p><p>Excel: #if(ven_prog_ord_prod_prodc_excel == 1){ # Si # } else { # No # } # </p>',
			// },
			previewPane: false,
			editable: {
				headerTemplate: '<span>Editar:<span>&nbsp;  <strong> #= ven_ord_prod_prodc_titulo #</strong>',
				buttons: ['saveChanges', 'cancel'],
				form: {
					buttonsTemplate: "",
					items: [{
						field: "ven_prog_ord_prod_prodc_id",
						label: "Identificador:",
						editor: "hidden"
					}, 
					{
						field: "cantidad_disponible",
						label: "Cantidad Disponible:",
						editorOptions: {
							readonly: true
						}
					},
					{
						field: "ven_prog_ord_prod_prodc_cantidad",
						label: "Cantidad Programación:",
						hint: 'Cantidad a Programar.'
					},
					{
						field: "ven_prog_ord_prod_prodc_divider",
						label: "Divider:",
						hint: 'Valor que se procesará para obtener el Bulto.'
					},
					{
						field: "ven_prog_ord_prod_prodc_bulto",
						label: "Bulto:",
						hint: 'Cantidad del Bulto.'
					},
					{
						field: "ven_prog_ord_prod_prodc_excel",
						label: "Excel:",
						editor: "DropDownList",
						editorOptions: {
							dataTextField: "text",
							dataValueField: "value",
							dataSource: [
								{ value: "1", text: "Considerar" },
								{ value: "0", text: "No Considerar"},
							]
						}
					}],
					validateField: function(ev){

					},
					change: function(ev) {

						var form = ev.sender.wrapper.getKendoForm();

						if(ev.field == 'ven_prog_ord_prod_prodc_cantidad'){

							let cantidadDisponible = objeto.input.find("[name='cantidad_disponible']").val();

							// if(ev.value > cantidadDisponible){

							// 	$.toast({
							// 		class: 'error',
							// 		message: 'El monto mayor programable es ' + cantidadDisponible,
							// 		displayTime: 5000,
							// 		showProgress: 'bottom attached',
							// 		classProgress: 'black',
							// 		position: 'bottom attached',
							// 		newestOnTop: true
							// 	});

							// 	objeto.input.find("[name='ven_prog_ord_prod_prodc_cantidad']").val(cantidadDisponible);
							// 	form.editable.options.model.set("ven_prog_ord_prod_prodc_cantidad", cantidadDisponible);

							// 	return false;
							// }	

							let cantidad = ev.value;
							let divider = (objeto.input.find("[name='ven_prog_ord_prod_prodc_divider']").val()) ? objeto.input.find("[name='ven_prog_ord_prod_prodc_divider']").val() : 0;

							if(divider <= 0 || cantidad <= 0){

								objeto.input.find("[name='ven_prog_ord_prod_prodc_bulto']").val(0);
								form.editable.options.model.set("ven_prog_ord_prod_prodc_bulto", 0);
								
								return false;

							}

							objeto.input.find("[name='ven_prog_ord_prod_prodc_bulto']").val(cantidad / divider);
							form.editable.options.model.set("ven_prog_ord_prod_prodc_bulto", cantidad / divider);

						}

						if(ev.field == 'ven_prog_ord_prod_prodc_divider'){

							let cantidad = (objeto.input.find("[name='ven_prog_ord_prod_prodc_cantidad']").val()) ? objeto.input.find("[name='ven_prog_ord_prod_prodc_cantidad']").val() : 0;
							let divider = ev.value;
							
							if(cantidad <= 0 || divider <= 0){

								objeto.input.find("[name='ven_prog_ord_prod_prodc_bulto']").val(0);
								form.editable.options.model.set("ven_prog_ord_prod_prodc_bulto", 0);

								return false;

							}

							objeto.input.find("[name='ven_prog_ord_prod_prodc_bulto']").val(cantidad / divider);
							form.editable.options.model.set("ven_prog_ord_prod_prodc_bulto", cantidad / divider);


						}

					}
				}
			},
			messages: {
				edit: 'Editar',
				createNewCard: 'Crear Nueva Tarjeta',
				create: 'Crear',
				search: 'Buscar',
				previewCard: 'Previsualizar Producto',
				addCard: 'Agregar Producto', //
				editCard: 'Editar Producto', //
				deleteCard: 'Eliminar Producto',
				addColumn: 'Agregar Columna',
				editColumn: 'Editar Contenedor',
				deleteColumn: 'Eliminar Columna',
				close: 'Cerrar',
				cancel: 'Cancelar',
				delete: 'Eliminar',
				saveChanges: 'Guardar',
				title: 'Titulo',
				description: 'Descripción',
				newColumn: 'Nueva Columna',
				deleteColumnConfirm: 'Deseas Eliminar la Orden de Producción?',
				deleteCardConfirm: 'Deseas Eliminar este Producto?',	

			}
		});
	}

	function kendoTimeline(objeto){
		
		if (objeto.input.data("kendoTimeline")) {
			console.log('Ya existe el kendoTimeline '+ objeto.input.attr('id'));
			return false;
		}

		objeto.input.kendoTimeline({
			dataSource: { 
				transport: { 
					read: { 
						url: objeto.url,
						dataType: "jsonp",
						type:'post'
					}, 
					parameterMap: objeto.parameterMap
				},
				sort: [
					{ field: "ven_prog_acc_fecha_created_", dir: "desc"},
					{ field: "ven_prog_acc_id", dir: "desc"}
				],
				requestStart: objeto.requestStart,
				requestEnd: objeto.requestEnd,
				pageSize: 20, 
				serverPaging: true,
				serverFiltering: true,
				serverSorting: true,
				schema: {
					data: 'data',
					total: 'count',
					model: {
						id: 'ven_prog_acc_id',
						fields: {
							ven_prog_acc_fecha_created_: { type: "date" },
							ven_prog_acc_estado: { type: "enum" },
						}
					}
				}	
			},
			dataTitleField: "ven_prog_acc_estado",
			dataDateField: "ven_prog_acc_fecha_created_",
			dateFormat: "dd/MMMM H:mm:ss",
			collapsibleEvents: true,
			orientation: "vertical",
			groupDateFormat: "MMMM yyyy",
			eventTemplate: kendo.template($("#eventTemplate").html()),
			dataBound: objeto.dataBound
		});

	}

	//------------- //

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

</script>