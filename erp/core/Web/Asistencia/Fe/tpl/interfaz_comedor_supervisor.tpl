<div class="ui small sticky segment" style="padding:0; margin: 0;">
	<div class="ui top attached small pointing menu">
		
		<a class="violet item" data-tab="reservas" id="tabReservas"><i class="tasks icon"></i> Reservas del Dia <div class="ui small violet label countReservasDiarias">0</div></a>
		
		<div class="center menu">
			<h5 class="ui header item">
				<div class="content">
					<div class="ui primary looping pulsating transition labeled icon button" id="btnRegistroReserva"><i class="plus square outline icon"></i> Registrar reserva</div>
				</div>
			</h5>
		</div>
		
	</div>
	
	
	<div class="ui bottom attached tab segment" data-tab="reservas">
		<h2 class="ui header">
			<i class="list icon"></i>
			<div class="content">
				Reservas del Dia
				<div class="sub header">Detalles de las reservas realizadas</div>
			</div>
		</h2>
		
		<div class="ui grid">
			<div class="ten wide column">
				<div class="ui fluid teal card" id="listReservasPorDia">
					<a class="ui teal right corner label" id="refreshListReservaPorDia">
						<i class="sync icon"></i>
					</a>
					<div class="content">
						<a class="header">Listado Reservas</a>
						<div id="listViewReservasDelDia"></div>
					</div>
				</div>
			</div>
			<div class="six wide column">
				<div class="ui fluid teal card" id="cardDatosReservasPorDia">
					<div class="content">
						<a class="header">Reservas registradas</a>
						<div class="ui list">
							<div class="item">
								<i class="tasks icon"></i>
								<div class="content">
									Cantidad total de reservas : <div class="ui small violet label countReservasDiarias">0</div>
								</div>
							</div>
						</div>
						
						<button class="ui fluid teal right labeled icon button">
							Se envian automaticamente a administración
							<div class="ui tiny active inline fast loader"></div>
						</button>
					</div>
				</div>
			</div>

		</div>
	</div>
</div>

<!-- Modal para registro de reserva -->

<div class="ui large modal" id="ModalRegistroReserva" style="max-height: 100%;">
	
	<div class="ui inverted dimmer">
		<div class="ui text loader">Cargando...</div>
	</div>
	

	<i class="close icon"></i>
	<div class="ui header" id="headerRegistroReserva">
		<i class="address book outline icon" style="visibility: visible;"></i>
		<div class="content">
			Registro Reservas
			<div class="sub header">Registro de las reservas para el dia de Hoy</div>
		</div>

	</div>
	
	<div class="scrolling content" style="scrollbar-gutter: stable; max-width: none;" id="contentModalRegistroReserva">
		
		<div class="ui dimmer">
			<div class="content">
				<h2 class="ui inverted icon header">
					<i class="heart icon"></i>
					Dimmed Message!
				</h2>
			</div>
		</div>
		
		<div class="ui grid">
			
			<div class="ui wide column fluid container" id="contentRegistroReserva">
				<a class="ui top right attached teal right icon label" id="labelHistorial"> Historial Reservas <i class="arrow right icon"></i></a>
				<div class="ui menu" >
					<div class="ui category  search item" id="BuscarEmpleado">
						<div class="ui transparent icon input" id="field_IdActivoSeleccionado">
							<input class="prompt" type="text" id="Activo" name="activo" placeholder="Buscar empleado...">
							<i class="search link icon"></i>
						</div>
						<div class="results"></div>
					</div>
					<div style="width: 100%;" class="ui looping pulsating transition" id="pulse">
						<div class="ui segment input transparent fluid">
							<input type="text" placeholder="Seleccione Empleado" name="activoSeleccionado" id="ActivoSeleccionado" readonly="" >
							<input type="hidden" class="" name="" id="IdActivoSeleccionado" readonly="" data-error="Seleccionar Activo."><!-- Aqui se muestra el componente seleccionado -->
						</div>
					</div>
				</div>
			
				<div class="ui card disabled" id="statusReservaCard" style="width: 100%;">
					<div class="content">
						
						<i class="gray right floated big user circle icon" id="iconIngreso"></i>
						<div class="header">
							<div class="ui green ribbon label tipo">
								<i class="address book outline icon" style="visibility: visible;"></i> ---
							</div>
						</div>
						<div class="meta"></div>
						<div class="description">
							<div class="ui divided items">
								<div class="item">
									<div class="image genero">
										<img src="https://www.publiregal.es/images/subcategoria/2501.png">
									</div>
									<div class="content" style="width: 100%;">
										<a class="header name">---</a>
										<div class="meta">
											<span class="cinema area">---</span>
										</div>
										<div class="description">
											
											<div class="ui basic segments">
												
												<div class="ui horizontal wrapping segments basic center aligned">
													<div class="ui segment">
														<b>Dni: </b>
														<span class="dni">---</span>
													</div>
													<div class="ui segment">
														<b>Empresa: </b>
														<small class="empresa">---</small>
													</div>
													<div class="ui segment">
														<b>Localidad: </b>
														<small class="localidad">---</small>
													</div>
												</div>
												
												<div class="ui  horizontal basic equal width segments">
													<div class="ui segment">
														<select id="LocalidadAlmuerzo" class="ui segment"  data-placeholder="Todas las localidades."></select>
													</div>
													<div class="ui segment">
														<select id="LocalidadCena" class="ui segment"  data-placeholder="Todas las localidades."></select>
													</div>
												</div>
												<div class="ui  horizontal basic equal width segments">
													<div class="ui segment">
														<div class="ui left labeled button" tabindex="0" style="width: 100%">
															<div class="ui green basic right pointing label">
																<div class="ui mini toggle checkbox">
																	<input type="checkbox" name="">
																	<label>Descuento</label>
																</div>
															</div>
															<button class="ui fluid inverted green button reservar" id="btnReservarAlmuerzo" data-tipo="1">
																<i class="clipboard check icon" style="visibility: visible;"></i> Reservar
															</button>
														</div>
														<button class="ui fluid inverted red button reservado" id="btnReservadoAlmuerzo" data-tipo="1" style="display: none;" ><i class="clipboard check icon" style="visibility: visible;"></i> Reservado</button>
												
													</div>
													<div class="ui segment">
														<div class="ui left labeled button" tabindex="0" style="width: 100%">
															<div class="ui green basic right pointing label">
																<div class="ui mini toggle checkbox">
																	<input type="checkbox" name="">
																	<label>Descuento</label>
																</div>
															</div>
															<button class="ui fluid inverted green button reservar" id="btnReservarCena" data-tipo="2">
																<i class="clipboard check icon" style="visibility: visible;"></i> Reservar
															</button>
														</div>
														<button class="ui fluid inverted red button reservado" id="btnReservadoCena" data-tipo="2" style="display: none;"  ><i class="clipboard check icon" style="visibility: visible;"></i> Reservado</button>
														
													</div>
												</div>
											</div>
											
											<div class="extra">
												 	<div class="ui  left floated green label">Estado</div>
												</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
			</div>

			
			<div class="ui horizontal basic equal width segments">
			    <div class="ui small segment">
			        <h4 class="ui header">
			        	<i class="users icon" style="visibility: visible;"></i>
			        	<div class="content">EMPLEADOS <div class="ui small teal label" id="countEmpleadosTotal">0</div></div>
			        </h4>
			    </div>
			    <div class="ui small center aligned segment">
			         <h4 class="ui center aligned header">
			        
			        	<div class="content">	<i class="map icon" style="visibility: visible;"></i> LOCALIDAD</div>
			        </h4>
			    </div>
			    <div class="ui small right aligned segment">
			        <a class="ui labeled teal icon button reservarAll">
    				<i class="clipboard check icon" style="visibility: visible;"></i> Reservar Todo</a>
			    </div>
			  </div>
			  
			<div class="ui card" style="width: 100%;">
				<div class="content" id="listView">
				
				</div>
			</div>
		</div>
		
			<div class="ui wide column fluid container" id="contentReservasHistorial" style="display: none;">
				<a class="ui top left attached green left icon label" id="labelRegistroReserva"><i class="arrow left icon"></i> Registro Reservas</a>
		
				<div class="ui fluid teal card" id="cardReservasHistorial">
					<button class="fluid ui violet inverted button" id="btnRegistroReservaAutomatico">Realizar las mismas reservas automático</button>
					<div class="content">
						<div id="listViewReservasHistorial"></div>
					</div>
					
				</div>
			
			</div>
		
		</div>
		
	</div>
	<div class="actions">
		<div class="right actions">
			<div class="ui red cancel inverted button">
				<i class="checkmark icon"></i>Cerrar</div>
			</div>
			<div class="left actions">
		</div>
	</div>
</div>
<!-- Final del modal para registro de reserva -->

<div class="ui basic modal" id="confirmarReserva">
	<h2 class="ui icon header">
		<i class="exclamation triangle yellow icon"></i>
		<div class="content">
			El trabajador no tiene ingreso en el sistema de asistencia, Continuar con el registro?
		</div>
	</h2>
	<div class="actions">
		<div class="ui red basic cancel inverted button">
			<i class="remove icon"></i>
			No
		</div>
		<div class="ui green ok inverted button">
			<i class="checkmark icon"></i>
			Si, continuar
		</div>
	</div>
</div>

<script type="text/x-kendo-tmpl" id="template">
	
	<div class="ui  horizontal basic equal width segments">
		<div class="ui small segment"><i class="user outline big # if (prs_ingreso == 1) { # green # } else { # grey # } # icon" style="visibility: visible;"></i> #:prs_nombres# </div>
		<div class="ui small center aligned segment"><i class="map marked icon" style="visibility: visible;"></i> #:loc_nombre# </div>
		<div class="ui small right aligned segment"> 
		
			<div class="ui buttons">
				<button class="ui teal button listKendo editar" data-id="#:prs_id#" >Editar</button>
					<div class="or" data-text="-"></div>
					
				# if (prs_reserva_almuerzo) { #
				
				<button class="ui green button listKendo reservado" data-id="#:prs_id#" data-tipo="1" data-loc="#:loc_id#" data-ingreso="#:prs_ingreso#" >Reservado</button>
				
				# } else { #
				
				<button class="ui gray button listKendo reservar" data-id="#:prs_id#" data-tipo="1" data-loc="#:loc_id#" data-ingreso="#:prs_ingreso#" >Sin Reserva</button>
				
				# } #
				
			</div>
				
    	</div>
    	
	</div>


</script>

<script type="text/x-kendo-tmpl" id="templateStatusReservas">
	<div class="ui divider" style="background: transparent;"></div>
	<div class="ui middle aligned divided list">
	
		<div class="item # if (prc_asignado_concesionario == 1) { # asignado" # } else { # " onclick="verReserva(#: prc_prs_id #) # } #">
			# if (prc_asignado_concesionario == 1) { # <div class="ui blurring inverted dimmer"> <h2 class="ui header"><i class="check green icon"></i><div class="content">Asignado</div></h2> </div> # } #
			<div class="right floated content">
			
			 # for (var i = 0; i < _prc_tipo_reserva.split(',').length; i++) { #
			 
				<div class="ui labeled button" tabindex="0">
				  <div class="ui # if (_prc_atendido.split(',')[i] > 0) { # red # } else { # teal # } # mini button">
				    <i class="address book icon"></i> #: _prc_tipo_reserva.split(',')[i] #
				  </div>
				  <a class="ui basic left pointing blue label">
					# if (_prc_atendido.split(',')[i] > 0) { # #: _prc_localidad_ingreso.split(',')[i] # # } else { # #: _prc_localidad_reserva.split(',')[i] # # } #
				    
				  </a>
				</div>
				
			# } #
			</div>
			<i class="user icon"></i>
			<div class="content">
				<a class="header"> #: prs_nombres # #: prs_apellido_paterno # #: prs_apellido_materno # <div class="ui tiny teal label">#: etr_descripcion #</div> </a>
				<div class="description">Ultimo cambio en el registro:  #: _prc_registro_ingreso.split(',')[_prc_registro_ingreso.split(',').length - 1] # </div>
			</div>
		</div>
		
	</div>
</script>

<script type="text/javascript" charset="utf-8">

	kendo.culture("es-PE");
	
	
	$("#contentRegistroReserva #labelHistorial").click(function(e){
		e.preventDefault();
		
		$("#contentRegistroReserva").transition({
			animation: 'fly right',
			onComplete: function(){
				$("#headerRegistroReserva .content").empty();
				$("#headerRegistroReserva .content").append('Reservas Historial <div class="sub header">Listado de las reservas que hiciste el ultimo dia</div>');
				$("#contentReservasHistorial").transition('fly left');
			}
		});
		
	});
	
	$("#contentReservasHistorial  #labelRegistroReserva").click(function(e){
		e.preventDefault();
		
		$("#contentReservasHistorial").transition({
			animation: 'fly right',
			onComplete: function(){
				$("#headerRegistroReserva .content").empty();
				$("#headerRegistroReserva .content").append('Registro Reservas <div class="sub header">Registro de las reservas para el dia de Hoy</div>');
				$("#contentRegistroReserva").transition('fly left');
			}
		});
		
	});

	
	
	// --------------------------------------------------------------- Reservas Diarias ------------------------------------------------------------------------------------//
	
1
	
	function verReserva(id){
		
		selectEmpleado(id);
		
		$("#ModalRegistroReserva").modal({
			autofocus: false
		}).modal('show');
		
	}
	
	
	// ------------------------------------------------------------------------------------------------------------------------------------------------------------------------//
	
	
	// -------------------------------------------------------- Modal Registros de reserva ------------------------------------------------------------------------------------ //
	
	kendoDropDownList({ input: $("#LocalidadCena"), text: 'loc_nombre', value: 'loc_id', url: "/asistencia/wsg/procesos-listado-reserva/listado-buscar-localidad", change: () => { $("#btnReservadoCena").hide(); $("#btnReservarCena").show(); }, option: "-Seleccione Localidad-", label: "Reserva Cena" });
	kendoDropDownList({ input: $("#LocalidadAlmuerzo"), text: 'loc_nombre', value: 'loc_id', url: "/asistencia/wsg/procesos-listado-reserva/listado-buscar-localidad", change: () => { $("#btnReservarAlmuerzo").show(); $("#btnReservadoAlmuerzo").hide(); }, option: "-seleccione Localidad-", label: "Reserva Almuerzo" });
	
	// --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------   //
	
	$("#btnRegistroReservaAutomatico").click(function(e){
		e.preventDefault();
		
		$(this).addClass('loading disabled');
		
		$.ajax({
			method: 'POST',
			url: '/asistencia/wsg/procesos-listado-reserva/registro-reservas-automatico',
			data: {}
		}).done(function(jsn) {
			
			if(jsn.status == 2){
				
				$.toast({
					class: 'success',
					displayTime: 5000,
					message: jsn.success,
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
				$("#btnRegistroReservaAutomatico").removeClass('loading disabled');
				
				listadoPersonas();
				listReservasDelDia();
				
			}
			
			if(jsn.status == 1){
				
				$.toast({
					class: 'error',
					displayTime: 5000,
					message: jsn.error,
					showProgress: 'bottom',
					classProgress: 'black'
				});
			
				$("#btnRegistroReservaAutomatico").removeClass('loading disabled');
			}
			
		});
		
	});
	

	$("#listView").kendoListView({
		height: 500,
		scrollable: "endless",
      	template: kendo.template($("#template").html()),
      	dataBound: function () {
      		
      		$('#ModalRegistroReserva').dimmer('hide');
      		
      		$(".listKendo.reservar").click(function(e){
		   		e.preventDefault();
		   		
		   		var input = $(this);
		   		
		   		if(input.data('ingreso') == 0){
		   			
		   			$("#confirmarReserva").modal({
		   				allowMultiple: false,
		   				onHide: function(){
		   					$("#ModalRegistroReserva").modal('show');
		   				},
		   				onApprove: function(){
		   					reservaComedor(input);		
		   				}
		   			}).modal('show');
		   			
		   		}else{
		   			
		   			reservaComedor($(this));		
		   		}
		   		
		   });
		   
		   $(".listKendo.reservado").click(function(e){
		   		e.preventDefault();
		   		
		   		reservadoComedor($(this));
		  
		   });
		   
		   $(".listKendo.editar").click(function(e){
		   		e.preventDefault();
		   		
		   		selectEmpleado($(this).attr('data-id'));
		  
		   });
      	}
	}).data("kendoListView");
   
   
   $(".reservarAll").click(function(e){
   		e.preventDefault();
   		
   		$('#ModalRegistroReserva').dimmer({
   			closable: false,
   			transition: {
			    showMethod   : 'scale',
			    showDuration : 200,
			    hideMethod   : 'zoom',
			    hideDuration : 500,
			}
   		}).dimmer('toggle');
   		
   		$.ajax({
      		method: 'POST',
      		url: '/asistencia/wsg/procesos-listado-reserva/reserva-comedor-todo',
      		data: { empresa: $("#Empresa").val(), localidad: $("#Localidad").val(), tipo_trabajador: $("#TipoTrabajador").val(), area: $("#Area").val()}
      	}).done(function(jsn) {
      		
      		if(jsn.status == 2){
      			
      			$(this).removeClass('disabled');
      			$('#ModalRegistroReserva').dimmer('hide');
      			listadoPersonas();
      			
      			$.toast({
	      				class: 'success',
	      				displayTime: 5000,
	      				message: 'Se completo el proceso',
	      				showProgress: 'bottom',
	      				classProgress: 'black'
	      			});
	  			
	  			if(jsn.asistencia > 0){
	  				$.toast({
	      				class: 'error',
	      				displayTime: 5000,
	      				message: 'No se registro a '+jsn.asistencia+' Trabajadores. <br> No Tienen registrado su ingreso.',
	      				showProgress: 'bottom',
	      				classProgress: 'black'
	      			});
	  			}
	  			
	  			if(jsn.reserva > 0){
	  				$.toast({
	      				class: 'error',
	      				displayTime: 5000,
	      				message: 'No se registro a '+jsn.reserva+' Trabajadores. <br> Ya tienen registrado una reserva.',
	      				showProgress: 'bottom',
	      				classProgress: 'black'
	      			});
	  			}
      			
      		}
      		
      		
      		
      	});
   		
   		
   		//$('#contentModalRegistroReserva ').dimmer('show');
   			
   });
   
   
    $("#listViewReservasDelDia").kendoListView({
    	height: 500,
   		scrollable: "endless",
   		bordered: false,
      	template: kendo.template($("#templateStatusReservas").html()),
      	dataBound: function(){
      		
      		$("#listViewReservasDelDia .asignado").dimmer({
      			closable: false
      		}).dimmer('show');
      	}
		
	}).data("kendoListView");
	
	
	$("#listViewReservasHistorial").kendoListView({
		height: 500,
		scrollable: "endless",
		bordered: false,
		template: kendo.template($("#templateStatusReservas").html()),
	}).data("kendoListView");
	
	
	
	var startPage = function(){	
		
		listReservasHistorial();
		listReservasDelDia();
		
   		
   	$(".reservar").click(function(e){
   		e.preventDefault();
   		
   		var input = $(this);
   		
   		if(input.data('ingreso') == 0){
   			
   			$("#confirmarReserva").modal({
   				closable: false,
   				onHide: function(){
   				},
   				onApprove: function(){
   					reservaComedor(input);		
   					$("#ModalRegistroReserva").modal('show');
   				},
   				onDeny: function(e){
   					console.log('deny');
   					$("#ModalRegistroReserva").modal('show');
   				}
   			}).modal('show');
   		}else{
   			reservaComedor($(this));		
   		}
   	});
   	
   	$(".reservado").click(function(e){
   		e.preventDefault();
   		
   		reservadoComedor($(this));
   		
   	});
	
		
	$("#statusReservaAll input").change(function() {
		mainDataSourceListadoComedor.read();
	});
	
	$("#statusReservaReservado input").change(function() {
		mainDataSourceListadoComedor.read();
	});
	
	$("#statusReservaNoReservado input").change(function() {
		mainDataSourceListadoComedor.read();
	});
     
	// Buscador de Empleados //	
		
	$('#BuscarEmpleado').search({
  		apiSettings: {
  			url: '/asistencia/wsg/procesos-listado-reserva/listado-buscar-persona?q={query}'
  		},
  		fields: {
  			results : 'personas',
			title   : 'prs_select',
  		},
  		minCharacters : 1,
  		transition: 'browse right',
  		preserveHTML: true,
  		className: {
  			animating : 'animating',
  			active    : 'active',
  			category  : 'category',
  			empty     : 'empty',
  			focus     : '',
  			hidden    : 'hidden',
  			loading   : 'loading',
  			results   : 'results',
  			pressed   : 'down'
  			
  		},
  		duration: 500,
  		onResultsOpen: function(){
  			$("#statusReservaCard").addClass('loading');
  		},
  		onResultsClose: function(){
  			$("#statusReservaCard").removeClass('loading');
  		},
  		onSelect: function(result, response) {
  			
  			console.log(result);
  			
  			let ListLocalidadAlmuerzo = $("#LocalidadAlmuerzo").data("kendoDropDownList");
  			
  			let ListLocalidadCena = $("#LocalidadCena").data("kendoDropDownList");
  			
  			$("#statusReservaCard").removeClass('disabled');
  			
  			if(result.etr_descripcion != null){
  				$("#statusReservaCard .tipo").html('<i class="address book outline icon" style="visibility: visible;"></i>'+ result.etr_descripcion);
  			}else{
  				$("#statusReservaCard .tipo").html('<i class="address book outline icon" style="visibility: visible;"></i>'+ 'invitado');
  			}
  			
  			if(result.prs_ingreso != 0){
  				
  				$("#iconIngreso").removeClass('grey');
  				$("#iconIngreso").addClass('looping pulsating transition green');
  				
  			}else{
  				
  				$("#iconIngreso").removeClass('looping pulsating transition green');
  				$("#iconIngreso").addClass('grey');
  				
  			}
  			
  			$("#statusReservaCard .name").text(result.prs_nombres);
  			
  			$("#statusReservaCard .area").text(result.ema_area);
  			$("#statusReservaCard .dni").text(result.prs_doi_numero);
  			$("#statusReservaCard .empresa").text(result.emp_nombre);
  			$("#statusReservaCard .localidad").text(result.loc_nombre);
  			$("#statusReservaCard .genero").html((result.prs_gro_id == 1) ?  '<img src="https://www.publiregal.es/images/subcategoria/2501.png">' : '<img src="https://www.publiregal.es/images/subcategoria/2502.png">');
  			$("#ActivoSeleccionado").val(result.prs_nombres);
  			$("#IdActivoSeleccionado").val(result.prs_id);
  			
  			$("#btnReservadoAlmuerzo").attr('data-id', result.prs_id);
  			$("#btnReservarAlmuerzo").attr('data-id', result.prs_id);
  			$("#btnReservadoCena").attr('data-id', result.prs_id);
  			$("#btnReservarCena").attr('data-id', result.prs_id);
  			
  			$("#btnReservadoAlmuerzo").attr('data-ingreso', result.prs_ingreso);
  			$("#btnReservarAlmuerzo").attr('data-ingreso', result.prs_ingreso);
  			$("#btnReservadoCena").attr('data-ingreso', result.prs_ingreso);
  			$("#btnReservarCena").attr('data-ingreso', result.prs_ingreso);
	  		
  			if(result.prs_reserva_almuerzo){
  				
  				$("#btnReservarAlmuerzo").parent().hide();
  				$("#btnReservadoAlmuerzo").show();
  				
  				
    			ListLocalidadAlmuerzo.value(result.prs_loc_reserva_almuerzo);
  			}else{
  				
  				$("#btnReservarAlmuerzo").parent().show();
  				$("#btnReservadoAlmuerzo").hide();
  				
  				
  				ListLocalidadAlmuerzo.value(result.loc_id);
  				
  			}
  			
  			if(result.prs_reserva_cena){
  				
  				$("#btnReservadoCena").show();
  				$("#btnReservarCena").parent().hide();
  				
  				
    			ListLocalidadCena.value(result.prs_loc_reserva_cena);
  				
  			}else{
  				
  				$("#btnReservadoCena").hide();
  				$("#btnReservarCena").parent().show();
  				
  				
  				ListLocalidadCena.value(result.loc_id);
  			}
  			
  			$.toast({
  				position: 'bottom right',
  				message:result.prs_nombres
  			});
  			
  			
  			$(".prompt").val('');
  			return true;
	
  		},
  		error : {
			source          : 'Cannot search. No source used, and Semantic API module was not included',
			noResultsHeader : 'Sin resultados',
			{% if tipoUser == 1 %}
			noResults       : 'Puedes registrarlo como visitante. <a class="ui teal tag label" onclick="ModalReservaVisitante();">Crear</a>',
			{% else %}
			noResults       : 'No se encuentra ningun registro.',
			{% endif %}
			noTemplate      : 'A valid template name was not specified.',
			oldSearchSyntax : 'searchFullText setting has been renamed fullTextSearch for consistency, please adjust your settings.',
			serverError     : 'Hubo un problema al consultar el servidor.',
			maxResults      : 'Results must be an array to use maxResults setting',
			method          : 'The method you called is not defined.',
			noNormalize     : '"ignoreDiacritics" setting will be ignored. Browser does not support String().normalize(). You may consider including <https: cdn.jsdelivr.net="" npm="" unorm@1.4.1="" lib="" unorm.min.js=""> as a polyfill.'
		}
  		
  	});
		
		// ----- Botones de la interfaz -- //
		
		$("#btnRegistroReserva").click(function(e){
			e.preventDefault();
			
			$('#ModalRegistroReserva').dimmer({
	   			closable: false,
	   			transition: {
				    showMethod   : 'scale',
				    showDuration : 200,
				    hideMethod   : 'zoom',
				    hideDuration : 500,
				}
	   		}).dimmer('toggle');
			
			$('#ModalRegistroReserva').modal({
				autofocus: false,
				allowMultiple: true,
			}).modal('show');
			
			if($("#IdActivoSeleccionado").val() != ''){
					selectEmpleado($("#IdActivoSeleccionado").val());
			}
			
			listadoPersonas();
			
		});
		
		$("#refreshListReservaPorDia").click(function(e){
			e.preventDefault();
			
			
			$("#listViewReservasDelDia .k-listview-content").empty();
			
			listReservasDelDia();
			
		});
		
		$("#tabReservas").click(function(e){
			e.preventDefault();
			
			$("#listReservasPorDia").addClass('loading');
			
			listReservasDelDia();
			

		});
		

		
		$('.pointing.menu .item').tab();
		
	

	}
	
	function listadoPersonas(e){  // Funcion donde se pinta toda la lista de empleados en el Doom
		
		var data = new kendo.data.DataSource({
			transport: {
				read: {
					url: '/asistencia/wsg/procesos-listado-reserva/listado-reservas',
					dataType: 'jsonp',
					type: 'post'
				},
				parameterMap: function (options) {
					var object = {};
					
					options._noReservado = true
					options._reservado = true;
					object.params = JSON.stringify($.makeArray(options));
					
					return object;
				}
			},
			requestStart: function(e) {
				
				$('#ModalRegistroReserva').dimmer({
					closable: false,
					transition: {
				    	showMethod   : 'scale',
				    	showDuration : 200,
				    	hideMethod   : 'zoom',
				    	hideDuration : 500,
					}
	   			}).dimmer('toggle');
			},
			pageSize: 100
		});
		
		data.fetch(function() {
			$("#countEmpleadosTotal").text(data.total());
			
			console.log(data.total());
		});
		
		var listView = $("#listView").data("kendoListView");
		listView.setDataSource(data);
		
	}
	
	function reservaComedor(input){
		
		let id = input.attr('data-id');
		let tipo = input.attr('data-tipo');
		let loc = (input.attr('data-loc')) ? input.attr('data-loc') : (input.attr('data-tipo') == 1) ? $("#LocalidadAlmuerzo").val() : $("#LocalidadCena").val();
		
		let desc = input.parent().find('input').is(':checked');

      	$.ajax({
      		method: 'POST',
      		url: '/asistencia/wsg/procesos-listado-reserva/reserva-comedor',
      		data: {_id: id , _tipo: tipo, _loc : loc, _desc : desc}
      	}).done(function(jsn) {
      		
      		if(jsn.status == 2){
      			
      			$.toast({
      				class: 'success',
      				message: 'Se reservo el comedor con exito',
      				showProgress: 'bottom',
      				classProgress: 'black'
      			});
      			
      			
      			
      			if(!input.data('loc')){
      				
      				selectEmpleado(jsn.id);
      			}else{
      				
      				let uid = input.parent().parent().parent();
      				let listView = $("#listView").data("kendoListView");
      				let item = listView.dataItem(uid);
      				item.prs_reserva_almuerzo = true;
      				listView.refresh();
			
      				//selectEmpleado(jsn.id);
      			}
      			
      			listReservasDelDia();
      			
      		}
      		
      		if(jsn.status == 1){
      			
      			$.toast({
      				class: 'error',
      				message: jsn.error,
      				showProgress: 'bottom',
      				classProgress: 'black'
      			});
      			
      		}
      		
      	});
	}
	
	function reservadoComedor(input){
		
		let id = input.data('id');
		let tipo = input.data('tipo');
		let loc = (input.data('loc')) ? input.data('loc') : (input.data('tipo') == 1) ? $("#LocalidadAlmuerzo").val() : $("#LocalidadCena").val();
		
		$.ajax({
      		method: 'POST',
      		url: '/asistencia/wsg/procesos-listado-reserva/reservado-comedor',
      		data: {_id: id , _tipo: tipo, _loc : loc}
      	}).done(function(jsn) {
      		
      		console.log(jsn);
      		if(jsn.status == 2){
      			
      			$.toast({
      				class: 'success',
      				message: jsn.success,
      				showProgress: 'bottom',
      				classProgress: 'black'
      			});
      			
      		
      			
      			if(!input.data('loc')){
      				
      				selectEmpleado(jsn.id);
      			}else{
      				
      				let uid = input.parent().parent().parent();
      				let listView = $("#listView").data("kendoListView");
      				let item = listView.dataItem(uid);
      				item.prs_reserva_almuerzo = false;
      				listView.refresh();
      			}
      			
      			
      		}
      		
      		if(jsn.status == 1){
      			
      			$.toast({
      				class: 'error',
      				message: jsn.error,
      				showProgress: 'bottom',
      				classProgress: 'black'
      			});
      			
      		}
      		
      	});
		
	}
	
	function listReservasDelDia(e){
		
		var data = new kendo.data.DataSource({
			transport: {
				read: {
					url: '/asistencia/wsg/procesos-listado-reserva/listado-status-reservas',
					dataType: 'jsonp',
					type: 'post'
				},
				parameterMap: function (options) {
					options.tipoUser = '{{ tipoUser }}';				// 1: Reservas No atendidas | 2: Reservas Atendidas
					return options;
					
				}
				
			},
			pageSize: 10,
			schema: {
				data: 'data',
			}
			
		});
		
		data.fetch(function() {
			
			$(".countReservasDiarias").text(data.total());
			$("#listReservasPorDia").removeClass('loading');
		});
		
		var listView = $("#listViewReservasDelDia").data("kendoListView");
		listView.setDataSource(data);
			
	}
	
	function listReservasHistorial(e){
		
		var data = new kendo.data.DataSource({
			transport: {
				read: {
					url: '/asistencia/wsg/procesos-listado-reserva/listado-reservas-historial',
					dataType: 'jsonp',
					type: 'post'
				},
				parameterMap: function (options) {
					return options;
				}
				
			},
			pageSize: 10,
			schema: {
				data: 'data',
			}
			
		});
		
		data.fetch(function() {
			if(data.total() == 0){
				$("#contentRegistroReserva #labelHistorial").hide();
			}else{
				$("#contentRegistroReserva #labelHistorial").show();
			}
		});
		
		
		var listView = $("#listViewReservasHistorial").data("kendoListView");
		listView.setDataSource(data);
			
	}
	
	function selectEmpleado(id){
		
		$("#statusReservaCard").addClass('loading');
		
		let ListLocalidadAlmuerzo = $("#LocalidadAlmuerzo").data("kendoDropDownList");
		
		let ListLocalidadCena = $("#LocalidadCena").data("kendoDropDownList");
		
		$.ajax({
      		method: 'POST',
      		url: '/asistencia/wsg/procesos-listado-reserva/listado-buscar-persona',
      		data: {_id: id}
      	}).done(function(jsn) {
      		
      		var result = jsn.personas[0];
      		
      		$("#statusReservaCard").removeClass('disabled');
      		
      		if(result.etr_descripcion != null){
      			$("#statusReservaCard .tipo").html('<i class="address book outline icon" style="visibility: visible;"></i>'+ result.etr_descripcion);
      		}else{
      			$("#statusReservaCard .tipo").html('<i class="address book outline icon" style="visibility: visible;"></i> Invitado');
      		}
      		
      		if(result.prs_ingreso != 0){
  				
  				$("#iconIngreso").removeClass('grey');
  				$("#iconIngreso").addClass('looping pulsating transition green');
  				
  			}else{
  				
  				$("#iconIngreso").removeClass('looping pulsating transition green');
  				$("#iconIngreso").addClass('grey');
  				
  			}
  			
  			$("#statusReservaCard .name").text(result.prs_nombres);
  			
  			$("#statusReservaCard .area").text(result.ema_area);
  			$("#statusReservaCard .dni").text(result.prs_doi_numero);
  			$("#statusReservaCard .empresa").text(result.emp_nombre);
  			$("#statusReservaCard .localidad").text(result.loc_nombre);
  			$("#statusReservaCard .genero").html((result.prs_gro_id == 1) ?  '<img src="https://www.publiregal.es/images/subcategoria/2501.png">' : '<img src="https://www.publiregal.es/images/subcategoria/2502.png">');
  			$("#ActivoSeleccionado").val(result.prs_nombres);
  			$("#IdActivoSeleccionado").val(result.prs_id);
  			
  			$("#btnReservadoAlmuerzo").attr('data-id', result.prs_id);
  			$("#btnReservarAlmuerzo").attr('data-id', result.prs_id);
  			$("#btnReservadoCena").attr('data-id', result.prs_id);
  			$("#btnReservarCena").attr('data-id', result.prs_id);
  			
  			$("#btnReservadoAlmuerzo").attr('data-ingreso', result.prs_ingreso);
  			$("#btnReservarAlmuerzo").attr('data-ingreso', result.prs_ingreso);
  			$("#btnReservadoCena").attr('data-ingreso', result.prs_ingreso);
  			$("#btnReservarCena").attr('data-ingreso', result.prs_ingreso);
  			
  			if(result.prs_reserva_almuerzo){
  				
  				$("#btnReservarAlmuerzo").parent().hide();
  				$("#btnReservadoAlmuerzo").show();
  				
    			ListLocalidadAlmuerzo.value(result.prs_loc_reserva_almuerzo);
  			}else{
  				
  				$("#btnReservarAlmuerzo").parent().show();
  				$("#btnReservadoAlmuerzo").hide();
  				
  				ListLocalidadAlmuerzo.value(result.loc_id);
  				
  			}
  			
  			if(result.prs_reserva_cena){
  				
  				$("#btnReservadoCena").show();
  				$("#btnReservarCena").parent().hide();
  				
    			ListLocalidadCena.value(result.prs_loc_reserva_cena);
  				
  			}else{
  				
  				$("#btnReservadoCena").hide();
  				$("#btnReservarCena").parent().show();
  				
  				
  				ListLocalidadCena.value(result.loc_id);
  			}
  			
  			$.toast({
  				position: 'bottom right',
  				message:result.prs_nombres
  			});
  			
  			$("#statusReservaCard").removeClass('loading');
  			
      		
      	});
      	
      	
		
	}
	

    
  //------------------------------------------------------------------------------------------//  
  

function kendoMultiSelect(objeto){
	
	objeto.input.kendoMultiSelect({
		autoClose: false,
		filter: "contains",
		fillMode: "flat",
		dataTextField: objeto.text,
		dataValueField: objeto.value,
		height: 300,
		dataSource: {
			transport: {
				read: {
					url: objeto.url,
					dataType: "jsonp"
				}
			}
		},
		label: { content: objeto.label },
		change: objeto.change,
		optionLabel: objeto.option
	});
	
}


function kendoDropDownList(objeto){
	
	objeto.input.kendoDropDownList({
		autoClose: false,
		filter: "contains",
		fillMode: "flat",
		dataTextField: objeto.text,
		dataValueField: objeto.value,
		height: 300,
		dataSource: {
			transport: {
				read: {
					url: objeto.url,
					dataType: "jsonp"
				}
			}
		},
		label: { content: objeto.label },
		change: objeto.change,
		optionLabel: objeto.option
	});
	
}

// ------------------------------------------------------------------------------------------------------------------------------------------------------------------------//

//----------------------------------Funciones de formatos ------------------------------------------------------------------------------------------------------------------------------------------------------------------//




function formatoFecha(date) {
	var dia = date.getDate().toString().padStart(2, '0');
	var mes = (date.getMonth() + 1).toString().padStart(2, '0'); // ¡Atención! El mes en JavaScript es de 0 a 11.
	var año = date.getFullYear();
	return '_'+año + mes + dia;
}

function filterFloat(evt,input){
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
	
    
</script>

<style>

	.modal {
		left: auto;
		right: auto;
	}

</style>
