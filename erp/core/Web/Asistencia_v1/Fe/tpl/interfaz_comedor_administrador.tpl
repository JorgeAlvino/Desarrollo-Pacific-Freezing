<div class="ui small sticky segment" style="padding:0; margin: 0;">
	<div class="ui top attached small pointing menu">
		
		<a class="red inverted item " id="filtros"><i class="settings icon"></i></a>
		<a class="olive item" data-tab="todo"><i class="users icon" style="visibility: visible;"></i>Todo</a>
		<a class="violet item" data-tab="reservas" id="tabReservas"><i class="tasks icon"></i> Reservas del Dia <div class="ui small violet label countReservasDiarias">0</div></a>
		
		<div class="center menu">
			<h5 class="ui header item">
				<div class="content">
					<div class="ui primary looping pulsating transition labeled icon button" id="btnRegistroReserva"><i class="plus square outline icon"></i> Registrar reserva</div>
				</div>
			</h5>
		</div>
		
		<div class="right menu">
			<a class="olive item" id="resumen"><div class="ui olive labeled icon button"><i class="poll horizontal icon"></i>Resumen</div></a>
			<a class="red item" id="concesionario"><div class="ui red labeled icon button"><i class="store icon"></i>Concesionario</div></a>
			<a class="red item" id="excel"><div class="ui green labeled icon button"><i class="file excel outline icon"></i>Excel</div></a>
		</div>
		
	</div>
	
	<!--<div id="gridListadoComedor" class="mdl-grid ui bottom attached tab segment k-grid-resizable-_ext"  data-tab="todo"></div>-->
	
	<div class="ui bottom attached tab segment" data-tab="reservas">
		<h2 class="ui header">
			<i class="list icon"></i>
			<div class="content">
				Reservas del Dia
				<div class="sub header">Detalles de las reservas realizadas</div>
			</div>
		</h2>
		
		
		<div class="ui horizontal equal width basic segments">
			<div class="ui segment">
				<select id="LocalidadReservas" class="ui segment" data-placeholder="Todas las localidades."></select>
			</div>
			<div class="ui segment">
				<select id="TipoTrabajadorReservas" class="ui segment" multiple="multiple"  data-placeholder="Todas los tipos de trabajador." name="Evt_TipoTrabajador[]"></select>
			</div>
		</div>
		
		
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
						<a class="header">Enviar Reservas al Concesionario</a>
						<div class="ui list">
							<div class="item">
								<i class="tasks icon"></i>
								<div class="content">
									Cantidad total de reservas : <div class="ui small violet label countReservasDiarias"> 100</div>
								</div>
							</div>
						</div>
				<!--		<div>
						<select id="ConcesionarioReservas" class="ui segment" multiple="multiple" data-placeholder="Seleccione el concesionario."></select>
						</div>-->
						<button class="ui fluid teal right labeled icon button" id="btnAsignarReservasConcesionario">
							<i class="right arrow icon"></i>
							Enviar Datos al concesionario
						</button>
					</div>
				</div>
			</div>
			
		</div>
	</div>
</div>

<div class="ui sidebar inverted vertical menu">
	<a class="item">
		<div class="ui fluid form">
			<div class="two fields">
				<div class="field">
					<label>Fecha por Dia</label>
					<div class="ui calendar" id="flc_calendar_desde">
						<div class="ui input left icon">
							<i class="calendar icon"></i>
							<input type="text" placeholder="Dia">
						</div>
					</div>
				</div>
			</div>
		</div>
	</a>
	<a class="item">
		Filtros
	</a>
	<a class="item">
		Filtros
	</a>
	<a class="item" id="tres">
		Cerrar Filtro
	</a>
</div>

<div class="ui large modal" id="ListadoReservaFiltroFechas">
	<h2 class="ui header">
		<i class="settings icon"></i>
		<div class="content">
			Filtros Listado Reservas
			<div class="sub header">Componentes para filtros en el rango de fechas y estados de reservas</div>
		</div>
	</h2>
	<div class="content">
		
		<h4 class="ui horizontal divider header" style="background: transparent;">
			<i class="calendar alternate icon"></i>
			Rango de fecha
		</h4>
		
		<div class="ui form">
			<div class="two fields">
				<div class="field">
					<label>Desde</label>
					<div class="ui tiny calendar" id="ListResFechaDesde">
						<div class="ui input left icon">
							<i class="calendar icon"></i>
							<input type="text" placeholder="Desde" readonly>
						</div>
					</div>
				</div>
				<div class="field">
					<label>Hasta</label>
					<div class="ui calendar" id="ListResFechaHasta">
						<div class="ui input left icon">
							<i class="calendar icon"></i>
							<input type="text" placeholder="Hasta" readonly>
						</div>
					</div>
				</div>
			</div>
		</div>
		
		<h4 class="ui horizontal divider header" style="background: transparent;">
			<i class="toggle on icon"></i>
			Estado de reserva
		</h4>
		
		<div class="ui red three item menu" id="ListStatusReservaChecks">
			<a class="item">
				<div class="ui toggle checkbox" id="statusReservaAll">
					<input type="checkbox" >
					<label >Todo</label>
				</div>
			</a>
			<a class="item">
				<div class="ui toggle checkbox status" id="statusReservaReservado">
					<input type="checkbox" checked>
					<label >Reservado</label>
				</div>
			</a>
			<a class="item">
				<div class="ui toggle checkbox status" id="statusReservaNoReservado">
					<input type="checkbox" checked >
					<label >No Reservados</label>
				</div>
			</a>
		</div>
	<!--	
		<h4 class="ui horizontal divider header" style="background: transparent;">
			<i class="toggle on icon"></i>
			Filtros Seleccionables
		</h4>
		
		<div class="ListFiltersKendoChecks">
			<div class="ui red horizontal wrapping segments" id="ListStatusReservaChecks">
				<a class="ui segment">
					<div class="ui toggle checkbox" id="statusReservaAll">
						<input type="checkbox" >
						<label >Todo</label>
					</div>
				</a>
				<a class="ui segment">
					<div class="ui toggle checkbox status" id="statusReservaReservado">
						<input type="checkbox" checked>
						<label >Nombres</label>
					</div>
				</a>
				<a class="ui segment">
					<div class="ui toggle checkbox status" id="statusReservaNoReservado">
						<input type="checkbox" checked >
						<label >DNI</label>
					</div>
				</a>
			</div>
			<div class="ui red horizontal wrapping segments" id="ListStatusReservaChecks">
				<a class="ui segment">
					<div class="ui toggle checkbox status" id="statusReservaNoReservado">
						<input type="checkbox" checked >
						<label >Empresa</label>
					</div>
				</a>
				<a class="ui segment">
					<div class="ui toggle checkbox status" id="statusReservaNoReservado">
						<input type="checkbox" checked >
						<label >Localidad</label>
					</div>
				</a>
				<a class="ui segment">
					<div class="ui toggle checkbox status" id="statusReservaNoReservado">
						<input type="checkbox" checked >
						<label >Area</label>
					</div>
				</a>
				<a class="ui segment">
					<div class="ui toggle checkbox status" id="statusReservaNoReservado">
						<input type="checkbox" checked >
						<label >Tipo Trabajador</label>
					</div>
				</a>
			</div>
		</div>-->
		
		
	</div>
	<div class="actions">
		<div class="ui green ok inverted button">
			<i class="checkmark icon"></i>
			Filtrar
		</div>
		<div class="ui red cancel inverted button">
			<i class="remove icon"></i>
			Cancelar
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
												
														<!--<button class="ui labeled icon fluid inverted green button reservar" id="btnReservarAlmuerzo" data-tipo="1" ><i class="clipboard check icon" style="visibility: visible;"></i> Reservar</button>
														<button class="ui fluid inverted red button reservado" id="btnReservadoAlmuerzo" data-tipo="1" style="display: none;" ><i class="clipboard check icon" style="visibility: visible;"></i> Reservado</button>-->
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
														
														<!--<a class="ui fluid inverted green button reservar" id="btnReservarCena" data-tipo="2"  ><i class="clipboard check icon" style="visibility: visible;"></i> Reservar</a>
														<a class="ui fluid inverted red button reservado" id="btnReservadoCena" data-tipo="2" style="display: none;"  ><i class="clipboard check icon" style="visibility: visible;"></i> Reservado</a>-->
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
			
			<details class="ui accordion">
				<summary class="title">
					<h5 class="ui horizontal left aligned divider header" style="background: transparent;">
						<i class="clipboard list icon" style="visibility: visible;"></i>
						Filtros de Empleados
					</h5>	
				</summary>
				<div class="content">
					<div class="ui two stackable horizontal cards">
						<div class="card">
							<div class="content">
								<select id="Empresa" class="ui segment"  data-placeholder="Todas las empresas." name="Evt_Empresa"></select>
							</div>
						</div>
						<div class="card">
							<div class="content">
								<select id="Localidad" class="ui segment"  data-placeholder="Todas las localidades." name="Evt_Localidad"></select>
							</div>
						</div>
						<div class="card">
							<div class="content">
								<select id="TipoTrabajador" class="ui segment"  data-placeholder="Todas los tipos de trabajador." name="Evt_TipoTrabajador"></select>
							</div>
						</div>
						<div class="card">
							<div class="content">
								<select id="Area" class="ui segment"  data-placeholder="Todas las Areas." name="Evt_Arear"></select>
							</div>
						</div>
					</div>
				</div>
			</details>
			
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
						<i class="clipboard check icon" style="visibility: visible;"></i> Reservar Todo
					</a>
				</div>
			</div>
			
			<div class="ui card" style="width: 100%;">
				<div class="content" id="listView"></div>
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

<!-- Modal para ver los datos de la reserva en la tabla principal-->

<div class="ui large modal" id="ModalReservaVisitante" style="max-height: 100%;">
	<i class="close icon"></i>
	<div class="ui header">
		<i class="calendar check outline icon" style="visibility: visible;"></i>
		<div class="content">
			<div class="">Registro Invitado</div>
			<div class="sub header">Registro de Invitados para futuras reservas. </div>
		</div>
	</div>
	<div class="scrolling content" style="scrollbar-gutter: stable; max-width: none;">
		<div class="ui fluid container">
			<div class="ui card" id="" style="width: 100%;">
					<div class="content">
						<img class="right floated mini ui image" src="https://icons.veryicon.com/png/o/miscellaneous/two-color-icon-library/user-286.png">
						<div class="header">
							<div class="ui green ribbon label tipo">
								<i class="address book outline icon" style="visibility: visible;"></i> Invitado
							</div>
						</div>
						<div class="meta"></div>
						<div class="description">
							<div class="ui divided items">
								<div class="item">
									<div class="content" style="width: 100%;">
										<div class="header"  style="width: 100%;">
											<div class="ui fluid form">
												<div class="three fields">
													<div class="field">
														<label>Nombres</label>
														<div class="ui tiny icon input">
															<input type="text" placeholder="Nombres" id="NombresInvitado">
															<i class="caret right icon" style="visibility: visible;"></i>
														</div>
													</div>
													<div class="field">
														<label>Apellido Paterno</label>
														<div class="ui tiny icon input">
															<input type="text" placeholder="Apellido Paterno" id="ApellidoPaternoInvitado">
															<i class="caret right icon" style="visibility: visible;"></i>
														</div>
													</div>
													<div class="field">
														<label>Apellido Materno</label>
														<div class="ui tiny icon input">
															<input type="text" placeholder="Apellido Materno" id="ApellidoMaternoInvitado">
														</div>
													</div>
												</div>
											</div>
										
										</div>
										<div class="meta">
											<span class="cinema area"></span>
										</div>
										<div class="description">
											
											<div class="ui form">
												<div class="three fields">
													<div class="field">
														<label>DNI</label>
														<div class="ui tiny icon input">
															<input type="text" placeholder="DNI" id="DniInvitado">
															<i class="caret right icon" style="visibility: visible;"></i>
														</div>
													</div>
													<div class="field"></div>
													<div class="field">
														<div class="ui toggle checkbox">
															<input type="radio" tabindex="0" name="genero" id="GeneroHombreInvitado" checked>
															<label>Hombre</label>
														</div>
														<div class="ui toggle checkbox">
															<input type="radio" tabindex="0" name="genero" id="GeneroMujerInvitado">
															<label>Mujer</label>
														</div>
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
		
	
		</div>
	</div>
	<div class="actions">
		<div class="right actions">
			<div class="ui red cancel inverted button">
				<i class="checkmark icon"></i>Cerrar</div>
			</div>
			<div class="left actions">
				<div class="ui green ok inverted button">
				<i class="checkmark icon"></i>Registrar</div>
		</div>
	</div>
</div>

<!-- Final del modal para ver datos de la reserva en la tabla principal-->

<!-- Modal para la configuracion de los concesionarios-->

<div class="ui large modal" id="ModalConfiConcesionario" style="max-height: 100%;">
	<div class="ui page dimmer">
				<div class="content">
					<h2 class="ui icon inverted header">
						<i class="exclamation triangle icon"></i>
						<div class="content">
							Los datos son correctos?
							<div class="sub header">Favor de verificar los datos ingresados. Ya que se usarán en los vauchers del comedor.</div>
						</div>
					</h2>
					<div class="ui form">
						<div class="two fields">
							<div class="field">
								<button class="ui button teal" id="btnRegistroConcesionario">Continuar</button>
							</div>
							<div class="field">
								<button class="ui button red" id="btnCancelarConcesionario">Cancelar</button>
							</div>
						</div>
					</div>
					
				</div>
			</div>
	<i class="close icon"></i>
	<div class="ui header">
		<i class="calendar check outline icon" style="visibility: visible;"></i>
		<div class="content">
			<div class="">Concesionarios</div>
			<div class="sub header">Configuracion de los concesionarios sobre localidad y precios. </div>
		</div>
	</div>
	<div class="scrolling content" style="scrollbar-gutter: stable; max-width: none;">
			
		<div class="ui fluid container">
			
			<div class="ui form">
			  <div class="two fields">
			    <div class=" ten wide field">
			      <label>Nombre Completo</label>
			      <input type="text" placeholder="Nombre Completo" id="RC_nombre">
			    </div>
			    <div class=" six wide field">
			      <label>Dni</label>
			      <input type="text" placeholder="Dni" id="RC_dni">
			    </div>
			  </div>
			  <div class="three fields">
			  	<div class=" eight wide field">
			  		<label>N° Cuenta</label>
			  		<input type="text" placeholder="Cuenta" id="RC_cuenta">
			  	</div>
			  	<div class=" four wide field">
			  		<label>Precio Almuerzo</label>
			  		<input type="text" placeholder="Precio Almuerzo" id="RC_precio_almuerzo" onkeypress="return filterFloat(event,this);">
			  	</div>
			  	<div class="four wide field">
			  		<label>Precio Cena</label>
			  		<input type="text" placeholder="Precio Cena" id="RC_precio_cena" onkeypress="return filterFloat(event,this);">
			  	</div>
			  </div>
			  <div class="two fields">
			  	<div class=" eleven wide field">
				  	<div class="four fields" id="RC_localidad">
				  		<div class="field">
				  			<div class="ui toggle checkbox">
				  				<input type="radio" tabindex="0" name="localidad" value="1">
				  				<label>Lima</label>
				  			</div>
				  		</div>
				  		<div class="field">
				  			<div class="ui toggle checkbox">
				  				<input type="radio" tabindex="0" name="localidad" value="2">
				  				<label>Paita</label>
				  			</div>
				  		</div>
				  		<div class="field">
				  			<div class="ui toggle checkbox">
				  				<input type="radio" tabindex="0" name="localidad" value="3">
				  				<label>Sullana</label>
				  			</div>
				  		</div>
				  		<div class="field">
				  			<div class="ui toggle checkbox">
				  				<input type="radio" tabindex="0" name="localidad" value="4">
				  				<label>Chalacala</label>
				  			</div>
				  		</div>
				  	</div>
			  	</div>
			  	<div class="five wide field">
			  		<button class="ui button teal" id="btnValidConcesionario"><i class="icon plus"></i>Registrar Concesionario</button>
			  	</div>
			  </div>
			</div>
			
			<h5 class="ui horizontal divider header" style="background: transparent;">
				<i class="center align icon"></i>Listado Concesionarios
			</h5>
			
			<table class="ui collapsing celled definition table" style="width: 100%;">
			  <thead>
			    <tr>
			      <th></th>
			      <th>Concesionario</th>
			      <th>Localidad</th>
			      <th>Precios Almuerzo</th>
			      <th>Precios Cena</th>
			    </tr>
			  </thead>
			  <tbody id="contentTableConcesionario">
			  </tbody>
			</table>
		
		</div>
	</div>
	<div class="actions">
		<div class="right actions">
			<div class="ui red cancel inverted button">
				<i class="checkmark icon"></i>Cerrar
			</div>
		</div>
	</div>
</div>

<!-- Final del modal de la configuracion de los concesionarios  -->

<!-- Modal para registrar la reserva de los vicitantes -->

<div class="ui tiny modal" id="ModalReserva" style="max-height: 100%;">
	<i class="close icon"></i>
	<div class="ui header">
		<i class="calendar check outline icon" style="visibility: visible;"></i>
		<div class="content">
			<div class="FechaReserva">---</div>
			<div class="sub header DetalleReserva">---</div>
		</div>
	</div>
	<div class="scrolling content" style="scrollbar-gutter: stable; max-width: none;">
		<div class="ui fluid container">
			
			<div class="ui unstackable items ListaReserva"></div>
	
		</div>
	</div>
	<div class="actions">
		<div class="right actions">
			<div class="ui red cancel inverted button">
				<i class="checkmark icon"></i>Cerrar</div>
			</div>
			<div class="left actions">
				<div class="ui green ok inverted button">
				<i class="checkmark icon"></i>Vale</div>
		</div>
	</div>
</div>

<!-- Final del modal de las reservas de los vicitantes -->



<!-- Modal para los filtros de excel -->

<div class="ui large modal" id="ModalFiltroExcel" style="max-height: 100%;">
	<i class="close icon"></i>
	<div class="ui header">
		
		<i class="calendar check outline icon" style="visibility: visible;"></i>
		<div class="content">
			<div>Filtros para Excel</div>
			<div class="sub header"> Componentes para el filtradod de datos en excel </div>
		</div>
	</div>
	<div class="scrolling content" style="scrollbar-gutter: stable; max-width: none;">
		<div class="ui fluid container">
			
			<div class="ui red three item menu">
				<a class="item">
					<div class="ui toggle checkbox">
						<input type="checkbox" id="FiltroKendoXlsx">
						<label >Formato kendo</label>
					</div>
				</a>
				<a class=" disabled item">
					<p></p>
				</a>
				<a class="item">
					<div class="ui toggle checkbox" id="AllCheckBoxsMaster">
						<input type="checkbox" id="AllCheckBoxs">
						<label >Generar todos los excels</label>
					</div>
				</a>
			</div>
			
			<div class="ui red five item menu" id="listCheckBoxsReserva">
				<a class="item">
					<div class="ui toggle checkbox">
						<input type="checkbox" id="ReportDiarioXlsx">
						<label >Reporte Diaria</label>
					</div>
				</a>
				<a class="item">
					<div class="ui toggle checkbox">
						<input type="checkbox" id="ReportConsolidadoXlsx">
						<label >Consolidado</label>
					</div>
				</a>
				<a class="item">
					<div class="ui toggle checkbox">
						<input type="checkbox" id="ReportConsumoXlsx">
						<label >Consumo</label>
					</div>
				</a>
				<a class="item">
					<div class="ui toggle checkbox">
						<input type="checkbox" id="ReportAlmuerzoCenaXlsx">
						<label >Almuerzo y Cena</label>
					</div>
				</a>
				<a class="item">
					<div class="ui toggle checkbox">
						<input type="checkbox" id="ReportResumenXlsx">
						<label >Resumen</label>
					</div>
				</a>
			</div>
			
			<div class="ui mini horizontal divider" style="background: transparent;">Precios Concesionario<i class="caret down icon"></i></div>
			<div class="ui one stackable horizontal cards">
				<div class="card">
					<div class="content">
						<select id="ConcesionarioXlsx" class="ui segment" multiple="multiple" data-placeholder="Seleccione el concesionario."></select>
					</div>
				</div>
			</div>
			
			<div class="ui fluid card" id="CardFiltroXlsx">
				<div class="content">
					<div class="description">
						<div class="ui mini horizontal divider" style="background: transparent;">Rango Fechas<i class="caret down icon"></i></div>
						<div class="ui form">
							<div class="two fields">
								<div class="field">
									<label>Desde</label>
									<div class="ui calendar" id="calendario_rango_desde">
										<div class="ui input left icon">
											<i class="calendar icon"></i>
											<input type="text" placeholder="Desde">
										</div>
									</div>
								</div>
								<div class="field">
									<label>Hasta</label>
									<div class="ui calendar" id="calendario_rango_hasta">
										<div class="ui input left icon">
											<i class="calendar icon"></i>
											<input type="text" placeholder="Hasta" readonly>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="ui mini horizontal left aligned divider" style="background: transparent;">
							<div class="ui toggle checkbox">
								<input type="checkbox" id="checkInvitadoXlsx" checked>
								<label>Incluir Invitados</label>
							</div>
						</div>
						<div class="ui mini horizontal left aligned divider" style="background: transparent;">
							<div class="ui toggle checkbox">
								<input type="checkbox" id="checkTrabajadorXlsx" checked>
								<label>Incluir Trabajadores</label>
							</div>
							<i class="caret down icon"></i>
						</div>
						<div class="ui two stackable horizontal cards" id="filterTrabajadorCard">
							<div class="card">
								<div class="content">
									<select id="EmpresaXlsx" class="ui segment" multiple="multiple" data-placeholder="Todas las empresas." name="EmpresaXlsx[]"></select>
								</div>
							</div>
							<div class="card">
								<div class="content">
									<select id="LocalidadXlsx" class="ui segment LocalidadXlsx" multiple="multiple" data-placeholder="Todas las localidades." name="LocalidadXlsx[]"></select>
								</div>
							</div>
							<div class="card">
								<div class="content">
									<select id="TipoTrabajadorXlsx" class="ui segment" multiple="multiple" data-placeholder="Todas los tipos de trabajador." name="TipoTrabajadorXlsx[]"></select>
								</div>
							</div>
							<div class="card">
								<div class="content">
									<select id="AreaXlsx" class="ui segment" multiple="multiple" data-placeholder="Todas las Areas." name="AreaXlsx[]"></select>
								</div>
							</div>
						</div>
						
						<div class="ui mini horizontal divider" style="background: transparent;">Estado Reserva<i class="caret down icon"></i></div>
						<div class="ui red three item menu" id="ListStatusReservaXlsx">
							<a class="item">
								<div class="ui toggle checkbox" id="StatusReservaXlsx">
									<input type="checkbox" checked>
									<label >Todo</label>
								</div>
							</a>
							<a class="item">
								<div class="ui toggle checkbox status" >
									<input type="checkbox" id="statusReservadoXlsx" checked>
									<label >Reservado</label>
								</div>
							</a>
							<a class="item">
								<div class="ui toggle checkbox status" >
									<input type="checkbox" id="StatusNoReservadoXlsx" checked >
									<label >No Reservados</label>
								</div>
							</a>
						</div>
					</div>
				</div>
			</div>
			<div class="ui raised segment">
					<p>Al presionar descargar, solo debe esperar a que termine la pantalla de carga.</p>
				</div>
		</div>
	</div>
	<div class="actions">
		<div class="right actions">
			<div class="ui red cancel inverted button">
				<i class="checkmark icon"></i>Cerrar</div>
			</div>
			<div class="left actions">
				<div class="ui green ok inverted button">
				<i class="checkmark icon"></i>Descargar</div>
		</div>
	</div>
</div>

<!-- Modal para confirmar la asignación de reservas -->

<div class="ui basic modal" id="modalConfirmarAsignacion">
	<div class="ui icon header">
		<i class="exclamation triangle yellow icon"></i>
		Esta conforme con todas las reservas realizadas en la localidad de <span class="ui teal text" id="localidadaAsignarReserva">---</span>?
	</div>
	<div class="actions">
		<div class="ui red basic cancel inverted button">
			<i class="remove icon"></i>
			No
		</div>
		<div class="ui green ok inverted button">
			<i class="checkmark icon"></i>
			Si, Asignar Reservas
		</div>
	</div>
</div>

<!-- Modal para confirmar reserba de un usuario no registrado en el sistema de asistencia-->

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

<!--      -->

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

<div class="ui basic fullscreen modal" id="modalGestorTarjetas">
	
	<h3 class="ui icon header">
		<i class="settings icon"></i>
		<div class="content">
			Resumen Reservas del Dia
		</div>
	</h3>
	
	
	<div class="content">
		
		<div class="ui horizontal two doubling cards">
		
			<div class="ui card">
				<div class="content">
					<div class="ui small fluid vertical menu">
						<a class="item">
							<h5><b>Lima</b></h5>
						</a>
						<a class="item">
							<div class="ui green label looping pulsating transition" id="label_asistencia_lima">-</div>
							Ingreso Asistencia
						</a>
						<a class="item">
							<div class="ui teal label looping pulsating transition" id="label_reservas_registradas_lima">-</div>
							Reservas Registradas
						</a>
						<a class="item">
							<div class="ui red label looping pulsating transition" id="label_reservas_no_registradas_lima">-</div>
							Sin Reservas Registradas
						</a>
						<a class="item">
							<div class="ui olive label looping pulsating transition" id="label_reservas_atendidas_lima">-</div>
							Reservas Atendidas
						</a>
						<a class="item">
							<div class="ui grey label looping pulsating transition" id="label_reservas_no_atendidas_lima">-</div>
							Reservas No Atendidas
						</a>
				
					</div>
				</div>
			</div>
			
			<div class="ui card">
				<div class="content">
					<div class="ui small fluid vertical menu">
						<a class="item">
							<h5><b>Paita</b></h5>
						</a>
						<a class="item">
							<div class="ui green label looping pulsating transition" id="label_asistencia_paita">-</div>
							Ingreso Asistencia
						</a>
						<a class="item">
							<div class="ui teal label looping pulsating transition" id="label_reservas_registradas_paita">-</div>
							Reservas Registradas
						</a>
						<a class="item">
							<div class="ui red label looping pulsating transition" id="label_reservas_no_registradas_paita">-</div>
							Sin Reservas Registradas
						</a>
						<a class="item">
							<div class="ui olive label looping pulsating transition" id="label_reservas_atendidas_paita">-</div>
							Reservas Atendidas
						</a>
						<a class="item">
							<div class="ui grey label looping pulsating transition" id="label_reservas_no_atendidas_paita">-</div>
							Reservas No Atendidas
						</a>
			
					</div>
				</div>
			</div>
			
			<div class="ui card">
				<div class="content">
					<div class="ui small fluid vertical menu">
						<a class="item">
							<h5><b>Sullana</b></h5>
						</a>
						<a class="item">
							<div class="ui green label looping pulsating transition" id="label_asistencia_sullana">-</div>
							Ingreso Asistencia
						</a>
						<a class="item">
							<div class="ui teal label looping pulsating transition" id="label_reservas_registradas_sullana">-</div>
							Reservas Registradas
						</a>
						<a class="item">
							<div class="ui red label looping pulsating transition" id="label_reservas_no_registradas_sullana">-</div>
							Sin Reservas Registradas
						</a>
						<a class="item">
							<div class="ui olive label looping pulsating transition" id="label_reservas_atendidas_sullana">-</div>
							Reservas Atendidas
						</a>
						<a class="item">
							<div class="ui grey label looping pulsating transition" id="label_reservas_no_atendidas_sullana">-</div>
							Reservas No Atendidas
						</a>
					</div>
				</div>
			</div>
			
			<div class="ui card">
				<div class="content">
					<div class="ui small fluid vertical menu">
						<a class="item">
							<h5><b>Chalacala</b></h5>
						</a>
						<a class="item">
							<div class="ui green label looping pulsating transition" id="label_asistencia_chalacala">-</div>
							Ingreso Asistencia
						</a>
						<a class="item">
							<div class="ui teal label looping pulsating transition" id="label_reservas_registradas_chalacala">-</div>
							Reservas Registradas
						</a>
						<a class="item">
							<div class="ui red label looping pulsating transition" id="label_reservas_no_registradas_chalacala">-</div>
							Sin Reservas Registradas
						</a>
						<a class="item">
							<div class="ui olive label looping pulsating transition" id="label_reservas_atendidas_chalacala">-</div>
							Reservas Atendidas
						</a>
						<a class="item">
							<div class="ui grey label looping pulsating transition" id="label_reservas_no_atendidas_chalacala">-</div>
							Reservas No Atendidas
						</a>
						
					</div>
				</div>
			</div>
		
		</div>
		
	</div>
</div>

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
	
	
	
	var _parameterMap = '';
	var intervalcontEmpleados;
	var intervalcontObreros;
	
	var inicio = '{{ f_inicio }}';
	var final = '{{ f_final }}';
	
	var lr_desde = new Date();
	var lr_hasta = new Date();
	
	var f_inicioXlsx = new Date();
	var f_finalXlsx = new Date();

	var mainDataSourceListadoComedor = new kendo.data.DataSource({
		transport: {
			read: {
				url: '/asistencia/wsg/procesos-listado-reserva/listado-reservas',
				dataType: 'jsonp',
				type: 'post'
			},
			parameterMap: function (options) {
				
				var object = {};
				
				//options.f_inicio = inicio;
				//options.f_final = final;
				//options._noReservado = $("#statusReservaNoReservado input").prop('checked');
				//options._reservado = $("#statusReservaReservado input").prop('checked');
				
				object.params = JSON.stringify($.makeArray(options));
				_parameterMap = object;
				return object;
				
				
			}
		},
		pageSize: 50,
		serverPaging: true,
		serverFiltering: true,
		serverSorting: true,
		schema: {
			data: 'data.reg',
			total: 'data.count',
			model: {
				id: 'prs_id',
				fields:{
					//prs_name: {type: "string"},
					ema_area: {type: "enums", editable:false},
					loc_nombre: {type: "enums", editable: false},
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
	

	var grid = $("#gridListadoComedor").kendoGrid({
		//toolbar: kendo.template($("#templateHeaderListReservas").html()),
		dataSource: mainDataSourceListadoComedor,
		filterable: {
			messages: {
            info: "Filtrar Lista:", // sets the text on top of the Filter menu
            clear: "Limpiar", // sets the text for the "Clear" button
            filter: "Filtrar", // sets the text for the "Filter" button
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
    sortable: true,
    //scrollable:true,
    sortable: {
      mode: "multiple",
      allowUnsort: true
    },
    scrollable:true,
    resizable: {
    	columns: true
    },
    pageable: {
    	refresh: true,
    	buttonCount: 5,
    	messages: {
    		display: "Listando {0}-{1} de {2} registros",
    		empty: "Sin datos",
    	},
    	/*pageSizes: [10, 20, 30, 40, 50,"all"],*/
    	
    },
    autoBind: true,
    columnMenu: {
    	 autoSize: true,
    	 componentType: "tabbed"
    },
    columns: [
    	{
    		title: "Personal",
    		headerTemplate: '<div class="ui fluid blue basic basic top attached label" style="height: 100%;">Personal</div>',
    		headerAttributes: { style: "background: white; text-align: center; color: blue;"},
    		sticky: true, stickable: true,
    		columns: [
    			{ field: "prs_name", width: '300px', hidden: false, sortable: false, filterable: true, attributes:{ style: "white-space:nowrap; overflow: hidden; text-overflow: ellipsis;"}, headerAttributes: { style: " text-align: center;" },
    			 	title: 'Nombres',
    			 	headerTemplate: '<div class="ui teal basic fluid top attached label" height: 100%;>Nombres</div>'
    			 },
    			{ field: "ema_area", title: "Area", minResizableWidth: '200px', width: '200px', hidden: true, sortable: false, filterable: true, headerAttributes: { style: " text-align: center;" }, filterable: {ui: listaAreaFiltroKendo},
    			 	
    			 	headerTemplate: '<div class="ui teal basic fluid top attached label" height: 100%;>Area</div>'
    			 },
    			 { field: "loc_nombre", title: "Localidad", minResizableWidth: '150px', width: '150px', hidden: true, sortable: false, filterable: true, headerAttributes: { style: " text-align: center;" }, filterable: {ui: listaLocalidadFiltroKendo},
    			 	
    			 	headerTemplate: '<div class="ui teal basic fluid top attached label" height: 100%;>Localidad</div>'
    			 }
    		]
    	},
    	
    	{
    		headerTemplate: '<div class="ui fluid basic top attached label" style="height: 100%;">Dias</div>',
    		headerAttributes: { style: "text-align: center; color: #B89B53; font-weight: bold;" },
    		columns: [
    					{% for key,value in dias %}
    	
    					{ field: "",width: "50px", sortable: false, filterable: false, headerAttributes: { style: "text-align: center;" },
    						headerTemplate: '<div class="ui basic blue fluid top attached label" style="height: 100%;">{{ value }}</div>',
    						attributes: {style: "text-align: center; padding:0; margin:0;"},
    						template: '# if ({{ key }}.count > 0) { # <a class="ui basic  # if(loc_re_id != prl_loc_id && {{ key }} == '+formatoFecha(new Date())+') { # red looping pulsating transition # } else { # green # } # icon label ModalReserv" data-id="#= prs_id #" data-date="{{ key }}"><i class="green check double icon" style="visibility: visible;"></i></a> # } else { #  # } #'
    					},
    		
    					{% endfor %}
    				]
    	}
    ] ,
    dataBound: function () {
    	UpdateMDL();
      
	    $(".ModalReserv").on('dblclick',function(e){
	      	e.preventDefault();
	      	
	      	$.ajax({
	      		method: 'POST',
	      		url: '/asistencia/wsg/procesos-listado-reserva/ver-reserva',
	      		data: {_id: $(this).attr('data-id'), _date: $(this).attr('data-date')}
	      	}).done(function(jsn) {
	      		
	      		if(jsn.status == 2){
	      			
	      			$("#ModalReserva .ListaReserva").empty();	      			
	      			$.each(jsn.reservas, function(index, value){
	      				$("#ModalReserva .FechaReserva").text('Reserva(s) del dia - '+value.prc_date);
	      				$("#ModalReserva .DetalleReserva").text('Lista de reservas de la persona '+ value.prs_nombres);
	      				$("#ModalReserva .ListaReserva").append('<div class="item"> <div class="content"><a class="header"><small>Reserva N° '+ (index + 1) +' realizado por: '+value.prs_nombres_supervisor+'</small></a><div class="meta"><span class="cinema">'+ value.prc_tipo_reserva_nombre +'</span></div><div class="description"><div class="ui relaxed divided list"><div class="item"><div class="right floated content"><div class="ui teal label right ">'+value.loc_registro+'</div></div><i class="save icon"></i><div class="content"><a class="header">registro de la reserva</a><div class="description">Hora: '+value.prc_time_rsv+'</div></div></div><div class="item"><div class="ui teal label right ">'+value.loc_ingreso+'</div><i class="minus square outline icon" style="visibility: visible;"></i><div class="content"><a class="header">Ingreso a Comedor</a><div class="description">Hora: '+value.prc_time_ing+'</div></div></div></div></div></div></div><div class="ui mini horizontal divider" style="background: transparent;"><i class="chevron circle down icon" style="visibility: visible;"></i></div>');
	      				
	      			});
	      			
	      			$('#ModalReserva').modal({
	      				autofocus: false,
	      			}).modal('show');
	      			
	      			$.toast({
	      				class: 'success',
	      				message: 'Reserva Encontrada',
	      				showProgress: 'bottom',
	      				classProgress: 'black'
	      			});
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
	      	
	      });
	    	
	    }
		
	}).data('kendoGrid');
	
	
	// --------------------------------------------------------------- Reservas Diarias ------------------------------------------------------------------------------------//
	
	
	kendoDropDownList({ input: $("#ConcesionarioReservas"), text: "prscn_concesario", value: "prscn_id", url: "/asistencia/wsg/procesos-listado-reserva/listado-buscar-concesionario", option: "-Seleccione Concesionario-", label: "Concesionario"});
	kendoMultiSelect({ input: $("#TipoTrabajadorReservas"), text: "etr_descripcion", value: "etr_codigo", url: "/asistencia/wsg/procesos-listado-reserva/listado-buscar-tipo-trabajador", change: listReservasDelDia, option:  "-Todos los Tipos de Trabajador-", label: "Tipo Trabajador"});
	kendoDropDownList({ input: $("#LocalidadReservas"), text: "loc_nombre", value: "loc_id", url: "/asistencia/wsg/procesos-listado-reserva/listado-buscar-localidad", change: listReservasDelDia, label: "Localidad"});
	
	$("#LocalidadReservas").data("kendoDropDownList").value({{ idLocalidadSession }});
	
	function verReserva(id){
		
		selectEmpleado(id);
		
		$("#ModalRegistroReserva").modal({
			autofocus: false
		}).modal('show');
		
	}
	
	
	
	$("#btnAsignarReservasConcesionario").click(function(e){
		e.preventDefault();
		
		$(this).addClass('loading');
		
		$("#modalConfirmarAsignacion").modal({
			onShow: () => {
				$("#localidadaAsignarReserva").text($('#LocalidadReservas option:selected').text());
			},
			onHide: () => {
				$(this).removeClass('loading');
			},
			onApprove: () => {
				
				$.ajax({
					method: 'POST',
					url: '/asistencia/wsg/procesos-listado-reserva/asignar-reservas-concesionario',
					data: {_loc: $("#LocalidadReservas").val()}
				}).done(function(jsn) {
					
					if(jsn.status == 2){
						
							$.toast({
								class: 'success',
								displayTime: 5000,
								message: 'Se asigno las reservas exitosamente',
								showProgress: 'bottom',
								classProgress: 'black'
								
							});
							
							listReservasDelDia();
						
					}
					
					if(jsn.status == 1){
						
					}
				});
				
			}
		}).modal('show');


	});
	
	// ------------------------------------------------------------------------------------------------------------------------------------------------------------------------//
	
	
	// -------------------------------------------------------- Modal Registros de reserva ------------------------------------------------------------------------------------ //
	
	kendoDropDownList({ input: $("#LocalidadCena"), text: 'loc_nombre', value: 'loc_id', url: "/asistencia/wsg/procesos-listado-reserva/listado-buscar-localidad", change: () => { $("#btnReservadoCena").hide(); $("#btnReservarCena").show(); }, option: "-Seleccione Localidad-", label: "Reserva Cena" });
	kendoDropDownList({ input: $("#LocalidadAlmuerzo"), text: 'loc_nombre', value: 'loc_id', url: "/asistencia/wsg/procesos-listado-reserva/listado-buscar-localidad", change: () => { $("#btnReservarAlmuerzo").show(); $("#btnReservadoAlmuerzo").hide(); }, option: "-seleccione Localidad-", label: "Reserva Almuerzo" });
	
	kendoDropDownList({ input: $("#Empresa"), text: 'emp_nombre', value: 'emp_id', url: "/asistencia/wsg/procesos-listado-reserva/listado-buscar-empresa", change: listadoPersonas, option: "-Todas las Empresas-", label: "Empresa" });
	kendoDropDownList({ input: $("#Localidad"), text: 'loc_nombre', value: 'loc_id', url: "/asistencia/wsg/procesos-listado-reserva/listado-buscar-localidad", change: listadoPersonas, option: "-Todas las Localidades-", label: "Localidad"});
	kendoDropDownList({ input: $("#TipoTrabajador"), text: 'etr_descripcion', value: 'etr_codigo', url: "/asistencia/wsg/procesos-listado-reserva/listado-buscar-tipo-trabajador", change: listadoPersonas, option: "-Todos los Tipos de Trabajador-", label: "Tipo Trabajador" });
	kendoDropDownList({ input: $("#Area"), text: 'ema_area', value: 'ema_cod_interno', url: "/asistencia/wsg/procesos-listado-reserva/listado-buscar-area", change: listadoPersonas, option: "-Todos las Areas-", label: "Area"});
	
	// --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------   //
	
	$("#btnRegistroReservaAutomatico").click(function(e){
		e.preventDefault();
		
		$.ajax({
			method: 'POST',
			url: '/asistencia/wsg/procesos-listado-reserva/registro-reservas-automatico',
			data: {}
		}).done(function(jsn) {
			
			if(jsn.status == 2){
				
			
			}
			
			if(jsn.status == 1){
				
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
		
		$("#resumen").click(function(e){
        	e.preventDefault();
        	
        	$("#modalGestorTarjetas").modal({
        		autofocus: false,
        		onShow: function(){
        			
        			ObtenerDatosResumenReservas();
        			
        		}
        	}).modal('show');
        	
        });
		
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
  				$("#btnReservarCena").hide();
  				
  				
    			ListLocalidadCena.value(result.prs_loc_reserva_cena);
  				
  			}else{
  				
  				$("#btnReservadoCena").hide();
  				$("#btnReservarCena").show();
  				
  				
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
		
		
		$("#filtros").click(function(e){
			e.preventDefault();
			
			
		/*	var xd = new Date();
			console.log(xd.toLocaleString('default', { month: 'long' }));*/
			
							
			$('#ListadoReservaFiltroFechas').modal({
				autofocus: false,
				onApprove: function(e){
					
					
					if(lr_desde == ''){
						$("#ListResFechaDesde").parent().addClass('error');
						return false;
					}else{
						$("#ListResFechaDesde").parent().removeClass('error');
					}
					
					if(lr_hasta == ''){
						$("#ListResFechaHasta").parent().addClass('error');
						return false;
					}else{
						$("#ListResFechaHasta").parent().removeClass('error');
					}
					
					//location.replace("/#asistencia/listado-comedor/?f_inicio="+inicio+"&f_final="+final);
					
			
					
					var d_inicio = new Date(lr_desde);
					var d_fin = new Date(lr_hasta);
					
					final = d_inicio.getFullYear()+'-'+ (d_inicio.getMonth() + 1).toString().padStart(2, '0') +'-'+d_inicio.getDate().toString().padStart(2, '0');
					inicio = d_fin.getFullYear()+'-'+ (d_fin.getMonth() + 1).toString().padStart(2, '0') +'-'+d_fin.getDate().toString().padStart(2, '0');
					
					var unDia = 24 * 60 * 60 * 1000; 
					
					
					var columnsDias = [];
					
					while (d_inicio <= d_fin) {
					    
					    columnsDias.push( 
					    	{ field: "", width: "50px", sortable: false, filterable: false, headerAttributes: { style: "text-align: center;" },
					    	headerTemplate: '<div class="ui basic fluid top attached label" style="height: 100%;">'+d_inicio.getDate().toString().padStart(2, '0')+'</div>',
					    	attributes: {style: "text-align: center; padding:0; margin:0;"},
					    	template: '# if ('+formatoFecha(d_inicio)+'.count > 0) { # <a class="ui basic # if(loc_re_id != prl_loc_id  ) { # red looping pulsating transition # } else { # green # } # icon label ModalReserv" data-id="#= prs_id #" data-date="'+formatoFecha(d_inicio)+'"><i class="green check double icon" style="visibility: visible;"></i></a> # } else { #  # } #'
					    	
					    	},
					    );
					    
					    d_inicio.setTime(d_inicio.getTime() + unDia);
					}
					
					var NuevasColumnas = [
						{
							//title: "Personal",
							headerTemplate: '<div class="ui fluid blue basic basic top attached label" style="height: 100%;">Personal</div>',
							headerAttributes: { style: "background: white; text-align: center; padding:0; margin: 0;"},
							sticky: true, 
							stickable: true,
							columns: [
								{ field: "prs_name", title:"Nombres", width: "300px", sortable: false, filterable: true, attributes:{ style: "white-space:nowrap; overflow: hidden; text-overflow: ellipsis;"}, headerAttributes: { style: " text-align: center;" },
								headerTemplate: '<div class="ui teal basic fluid top attached label" height: 100%;>Nombres</div>'
								},
								{ field: "ema_area", title:"Area", width: "200px", sortable: false, filterable: true, headerAttributes: { style: " text-align: center;" }, filterable: {ui: listaAreaFiltroKendo},
								headerTemplate: '<div class="ui teal basic fluid top attached label" height: 100%;>Area</div>'
								},
								{ field: "loc_nombre", title: "Localidad", width: "200px", sortable: false, filterable: true, headerAttributes: { style: " text-align: center;" }, filterable: {ui: listaLocalidadFiltroKendo},
								headerTemplate: '<div class="ui teal basic fluid top attached label" height: 100%;>Localidad</div>'
								}
								]
						},
						{
							headerTemplate: '<div class="ui fluid basic top attached label" style="height: 100%;">Dias</div>',
							headerAttributes: { style: "text-align: center; color: #B89B53; font-weight: bold;" },
							columns: columnsDias
						}
					];
					
					grid.setOptions({
						columns: NuevasColumnas
					});
					
					grid.resize();
						  
					mainDataSourceListadoComedor.read();
					
					return true;
					
				},
				onShow: function() {
					
				}
			}).modal('show');
			
		});
		
		$("#tres").click(function(e){
			e.preventDefault();
			
			console.log('filtro');
			$('.ui.sidebar').sidebar('toggle');
		});
		
		
		$("#filtrofecha").click(function(e){
			e.preventDefault();
			
			
		});

		
		$('.pointing.menu .item').tab();
		
		$('.tabular.menu .item').tab({
			onBeforeChange: function(tabPath){
				
				$("#calendario_rango_desde input").val('');
				$("#calendario_rango_hasta input").val('');
				$("#calendario_dia input").val('');
				$("#calendario_mes input").val('');
				
				inicio = '';
				final = '';
			
			}
		});
			
		//mainDataSourceListadoComedor.read();

	}
	
	function listadoPersonas(e){  // Funcion donde se pinta toda la lista de empleados en el Doom
		
		var data = new kendo.data.DataSource({
			transport: {
				read: {
					url: '/asistencia/wsg/procesos-listado-reserva/listado-buscar-persona',
					dataType: 'jsonp',
					type: 'post'
				},
				parameterMap: function (options) {
					options.empresa = $("#Empresa").val();
					options.localidad = $("#Localidad").val();
					options.tipo_trabajador = $("#TipoTrabajador").val();
					options.area = $("#Area").val();
					
					return options;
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
      		
      		console.log(jsn);
      		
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
      				
      			}
      			
      			mainDataSourceListadoComedor.read();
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
      			
      			mainDataSourceListadoComedor.read();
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
					options.loc = $("#LocalidadReservas").val();
					options.tipo = $("#TipoTrabajadorReservas").val().join();// 1: Empleado  |  2: Obrero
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
	
	listReservasHistorial();
	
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
      		
      		console.log(jsn);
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
  				$("#btnReservarCena").hide();
  				
    			ListLocalidadCena.value(result.prs_loc_reserva_cena);
  				
  			}else{
  				
  				$("#btnReservadoCena").hide();
  				$("#btnReservarCena").show();
  				
  				
  				ListLocalidadCena.value(result.loc_id);
  			}
  			
  			$.toast({
  				position: 'bottom right',
  				message:result.prs_nombres
  			});
  			
  			$("#statusReservaCard").removeClass('loading');
  			
      		
      	});
      	
      	
		
	}
	
	function mueveReloj(){
		var date = new Date();
		
		$("#reloj").text(date.getHours() + ":" + date.getMinutes() + ":" + date.getSeconds());
		//setTimeout("mueveReloj()",1000);
	}
	
	
	function listaAreaFiltroKendo(element) {
        element.kendoDropDownList({
            dataSource: {
                transport: {
                    read: {
                        dataType: "jsonp",
                        url: "/asistencia/wsg/procesos-listado-reserva/listado-buscar-area"
                    }
                }
            },
            dataTextField: "ema_area",
            dataValueField: "ema_cod_interno",
            optionLabel: "-- Seleccione --",
            filter: "contains",
            height: 400
        });
    }
    
    function listaLocalidadFiltroKendo(element) {
        element.kendoDropDownList({
            dataSource: {
                transport: {
                    read: {
                        dataType: "jsonp",
                        url: "/asistencia/wsg/procesos-listado-reserva/listado-buscar-localidad"
                    }
                }
            },
            dataTextField: "loc_nombre",
            dataValueField: "loc_id",
            optionLabel: "-- Seleccione --",
            filter: "contains",
            height: 400
        });
    }

    
  //------------------------------------------------------------------------------------------//  
  
  
$('#statusReservaAll').checkbox({
  	onChecked: function() {
  		
  		var $childCheckbox  = $("#ListStatusReservaChecks").find('.status');
  		$childCheckbox.checkbox('check');
  	},
  	onUnchecked: function() {
  		
  		var $childCheckbox  = $("#ListStatusReservaChecks").find('.status');
  		$childCheckbox.checkbox('uncheck');

    }
});
    
    $('#ListStatusReservaChecks .status').checkbox({
    	fireOnInit : true,
    	onChange : function() {
    		var allChecked = true, allUnchecked = true;
    		
    		$('#ListStatusReservaChecks .status').each(function() {
    			
    			($(this).checkbox('is checked')) ? 	allUnchecked = false : allChecked = false;
    	
    		});
    		
    		(allChecked) ? $('#statusReservaAll').checkbox('set checked'): (allUnchecked) ? $('#statusReservaAll').checkbox('set unchecked') : $('#statusReservaAll').checkbox('set indeterminate');
    		
    	}
    	
    });
    
    
    $('#AllCheckBoxsMaster').checkbox({
    	onChecked: function() {
    		var $childCheckbox  = $("#listCheckBoxsReserva").find('.checkbox');
    		
    		$childCheckbox.checkbox('check');
    	},
    	onUnchecked: function() {
    		var $childCheckbox  = $("#listCheckBoxsReserva").find('.checkbox');
    		$childCheckbox.checkbox('uncheck');
    	}
    });
    
    $('#listCheckBoxsReserva .checkbox').checkbox({
    	fireOnInit : true,
    	onChange   : function() {
    		var allChecked = true, allUnchecked = true;
    		
    		$('#listCheckBoxsReserva .checkbox').each(function() {
    			
    			($(this).checkbox('is checked')) ? 	allUnchecked = false : allChecked = false;
    	
    		});
    		
    		(allChecked) ? $('#AllCheckBoxsMaster').checkbox('set checked'): (allUnchecked) ? 	$('#AllCheckBoxsMaster').checkbox('set unchecked') : $('#AllCheckBoxsMaster').checkbox('set indeterminate');
    		
    	}
    	
    });
    

	$('#ListResFechaDesde').calendar({
		type: 'date',
		touchReadonly: true,
		formatter: {
			date: 'dddd DD "de" MMMM "del" YYYY'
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
			pm: 'PM'
		},
		maxDate: new Date(),
		endCalendar: $('#ListResFechaHasta'),
		onChange: function(date, text, mode){
			$('#ListResFechaHasta').calendar({
				type: 'date',
				formatter: {
					date: 'dddd DD "de" MMMM "del" YYYY'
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
					pm: 'PM'
				},
				minDate: new Date(lr_desde.getFullYear(), lr_desde.getMonth(), lr_desde.getDate()),
				maxDate: new Date(lr_desde.getFullYear(), lr_desde.getMonth(), lr_desde.getDate() + 30),
				onShow: function(){
					return true;
				},
				onSelect: function(date, mode){
					lr_hasta = new Date(date);
				},
				onHide: function(){
					$('#ListResFechaHasta').calendar({
						onShow: function(){
							return false;
						},
						type: 'date',
						formatter: {
							date: 'dddd DD "de" MMMM "del" YYYY'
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
							pm: 'PM'
						},
					});
				}
			});
		},
		onSelect: function(date, mode){
			lr_desde = new Date(date);
		},
	});
	
	$('#ListResFechaHasta').calendar({
		type: 'date',
		touchReadonly: true,
		formatter: {
			date: 'dddd DD "de" MMMM "del" YYYY'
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
			pm: 'PM'
		},
		startCalendar: $('#ListResFechaDesde'),
		onShow: function(){
			return false;
		}
	});
	
	
	function obtenerMesesEnRango(fechaInicio, fechaFin) {
		var meses = [];
		var fechaActual = new Date(fechaInicio);
		
		while (fechaActual <= fechaFin) {
			var mesActual = fechaActual.getMonth();
			
			if (meses.indexOf(mesActual) === -1) {
				meses.push(mesActual);
			}
			
			fechaActual.setMonth(mesActual + 1);
		}
		return meses;
	}
			

//-------- Seccion sobre reservas de los visitantes ---//

	function ModalReservaVisitante(){
		
		//$("#ModalRegistroReserva").modal('hide');
		
		$("#NombresInvitado").keyup(function(){
			let string = $(this).val();
			$(this).val(string.replace(/[^A-Za-z ]/g, ""));
		});
		
		$("#ApellidoPaternoInvitado").keyup(function(){
			let string = $(this).val();
			$(this).val(string.replace(/[^A-Za-z ]/g, ""));
		});
		
		$("#ApellidoMaternoInvitado").keyup(function(){
			let string = $(this).val();
			$(this).val(string.replace(/[^A-Za-z ]/g, ""));
		});
		
		$("#DniInvitado").keyup(function(){
			let string = $(this).val();
			$(this).val(string.replace(/[^0-9]/g, ""));
		});
		
		$("#ModalReservaVisitante").modal({
			onApprove: function(){
				let datos = {
					_nombres: $("#NombresInvitado").val(),
					_apellidoPaterno: $("#ApellidoPaternoInvitado").val(),
					_apellidoMaterno: $("#ApellidoMaternoInvitado").val(),
					_dni: $("#DniInvitado").val(),
					_generoHombre: $("#GeneroHombreInvitado").prop('checked'),
					_generoMujer: $("#GeneroMujerInvitado").prop('checked'),
				};
				
				$.ajax({
					method: 'POST',
					url: '/asistencia/wsg/procesos-listado-reserva/registro-invitado',
					data: datos
					
				}).done(function(jsn) {
					
					if(jsn.status == 1){
						
						$.each(jsn.success, function(index, value){
							$("#"+index).parent().parent().removeClass('error');
							$("#"+index).parent().parent().addClass('success');
							
						});
						
						$.each(jsn.error, function(index, value){
							$("#"+index).parent().parent().removeClass('success');
							$("#"+index).parent().parent().addClass('error');
							$("#"+index).parent().transition('flash');
							
							$.toast({
								class: 'error',
								message: value
							});
							
						});
						
						return false;
					}
					
					if(jsn.status == 2){
						
						$.toast({
							class: 'success',
							message: jsn.success
						});
						
						$('#ModalRegistroReserva').modal({
							autofocus: false,
							onVisible: function(){
								$(".prompt").val('');
								selectEmpleado(jsn.id);
							}
						}).modal('show');
						
						return true;
					}
				});
				
				return false;
			},
			onDeny: function(){
				
				$('#ModalRegistroReserva').modal('show');
			}
		}).modal('show');
	}
	
	
//------------------ Seccion sobre los concesionarios -------------------------//

var ventana = '';

$("#concesionario").click(function(e){
	e.preventDefault();
	
	$("#ModalConfiConcesionario").modal({
		autofocus: false,
		onShow: function(){
			clearInputsConcesionario();	
		},
		onVisible: function(){
		
			listadoConcesionario();
		}
	}).modal('show');
	
	$("#NombresInvitado").keyup(function(){
		let string = $(this).val();
		$(this).val(string.replace(/[^A-Za-z ]/g, ""));
	});
	
	$("#RC_dni").keyup(function(){
		let string = $(this).val();
		$(this).val(string.replace(/[^0-9]/g, ""));
	});
	
	$("#RC_cuenta").keyup(function(){
		let string = $(this).val();
		$(this).val(string.replace(/[^0-9]/g, ""));
	});
	
	$("#RC_precio_almuerzo").keyup(function(){
		let string = $(this).val();
		$(this).val(string.replace(/[^0-9.]/g, ""));
	});

	
});

$("#btnValidConcesionario").click(function(e){
	e.preventDefault();
	
	$("#ModalConfiConcesionario").dimmer({
		closable: false
	}).dimmer('show');
	
	
});

$("#btnCancelarConcesionario").click(function(e){
	
	$("#ModalConfiConcesionario").dimmer('hide');
	
});

$("#btnRegistroConcesionario").click(function(e){
	e.preventDefault();
	
	
	let datos = {
		_id : $("#btnValidConcesionario").attr('data-id'),
		_nombre: $("#RC_nombre").val(),
		_dni: $("#RC_dni").val(),
		_cuenta: $("#RC_cuenta").val(),
		_precioAlmuerzo: $("#RC_precio_almuerzo").val(),
		_precioCena: $("#RC_precio_cena").val(),
		_localidad: $('input[type=radio]:checked', '#RC_localidad').val()
	};
	
	$.ajax({
		method: 'POST',
		url: '/asistencia/wsg/procesos-listado-reserva/registro-concesionario',
		data: datos
	}).done(function(jsn) {
		
		if(jsn.status == 1){
			$.each(jsn.success, function(index, value){
				$("#"+index).parent().removeClass('error');
				$("#"+index).parent().addClass('success');
			});
			
			$.each(jsn.error, function(index, value){
				$("#"+index).parent().removeClass('success');
				$("#"+index).parent().addClass('error');
				$("#"+index).parent().transition('flash');
				
				$.toast({
					class: 'error',
					message: value
				});
				
			});
			
			$("#ModalConfiConcesionario").dimmer('hide');
		
		}
		
		if(jsn.status == 2){
			
			$.toast({
				class: 'success',
				message: jsn.success
			});
			
			$("#ModalConfiConcesionario").dimmer('hide');
			
			clearInputsConcesionario();
			listadoConcesionario();
			
		}
		
	});
	
});

function editConcesionario(button){
	
	$.ajax({
		method: 'POST',
		url: '/asistencia/wsg/procesos-listado-reserva/listado-concesionario',
		data:{id: button.attr('data-id')}
	}).done(function(jsn) {
		
		if(jsn.status == 2){
			
			clearInputsConcesionario();
			
			$("#btnValidConcesionario").attr('data-id',jsn.concesionarios.prscn_id);
			$("#RC_nombre").val(jsn.concesionarios.prscn_nombre);
			$("#RC_dni").val(jsn.concesionarios.prscn_dni);
			$("#RC_cuenta").val(jsn.concesionarios.prscn_cuenta);
			$("#RC_precio_almuerzo").val(jsn.concesionarios.prscn_precio_almuerzo);
			$("#RC_precio_cena").val(jsn.concesionarios.prscn_precio_cena);
			$('input[type=radio]', '#RC_localidad' ).val([jsn.concesionarios.prscn_id_localidad]);
			
			
			
			
		}
		
	});
	
	
}

function listadoConcesionario(){
	
	$.ajax({
		method: 'POST',
		url: '/asistencia/wsg/procesos-listado-reserva/listado-concesionario',
		data:{}
	}).done(function(jsn) {
		
		if(jsn.status == 2){
			
			$("#contentTableConcesionario").empty();
			
			$.each(jsn.concesionarios, function(index, value){
				
				$("#contentTableConcesionario").append('<tr><td class="collapsing"><div class="ui fitted slider checkbox"><button class="ui label teal" onclick="editConcesionario($(this));" data-id="'+value.prscn_id+'"><i class="edit icon"></i></button></div></td><td>'+value.prscn_nombre+'</td><td>'+value.prscn_id_localidad+'</td><td>'+value.prscn_precio_almuerzo+'</td><td>'+value.prscn_precio_cena+'</td></tr>');
				
			});
			
		}
		
	});
}

function clearInputsConcesionario(){
	
	$("#RC_nombre").val('');
	$("#RC_nombre").parent().removeClass('error');
	$("#RC_nombre").parent().removeClass('success');
	$("#RC_dni").val('');
	$("#RC_dni").parent().removeClass('error');
	$("#RC_dni").parent().removeClass('success');
	$("#RC_cuenta").val('');
	$("#RC_cuenta").parent().removeClass('error');
	$("#RC_cuenta").parent().removeClass('success');
	$("#RC_precio_almuerzo").val('');
	$("#RC_precio_almuerzo").parent().removeClass('error');
	$("#RC_precio_almuerzo").parent().removeClass('success');
	$("#RC_precio_cena").val('');
	$("#RC_precio_cena").parent().removeClass('error');
	$("#RC_precio_cena").parent().removeClass('success');
	$('input[type=radio]', '#RC_localidad' ).val([]);
	$("#RC_localidad").parent().removeClass('error');
	$("#RC_localidad").parent().removeClass('success');
	$("#btnValidConcesionario").removeAttr('data-id');
	
}


//------- Seccion sobre filtros y descargas de excel ---------//


$("#FiltroKendoXlsx").change(function() {
	
	if($(this).is(':checked')) {
		
		$("#CardFiltroXlsx").addClass('disabled');

	}else{
		$("#CardFiltroXlsx").removeClass('disabled');
	}
	
});

$("#checkTrabajadorXlsx").change(function(){
	
	$("#filterTrabajadorCard").transition('slide down');
	
});

$('#StatusReservaXlsx').checkbox({
	onChecked: function() {
		var $childCheckbox  = $("#ListStatusReservaXlsx").find('.checkbox');
		$childCheckbox.checkbox('check');
	},
	onUnchecked: function() {
		var $childCheckbox  = $("#ListStatusReservaXlsx").find('.checkbox');
		$childCheckbox.checkbox('uncheck');
	}
});

$('#ListStatusReservaXlsx .status').checkbox({
	fireOnInit : true,
	onChange   : function() {
		var allChecked = true, allUnchecked = true;
		
		$('#ListStatusReservaXlsx .status').each(function() {
			($(this).checkbox('is checked')) ? 	allUnchecked = false : allChecked = false;
		});
		
		(allChecked) ? $('#StatusReservaXlsx').checkbox('set checked'): (allUnchecked) ? 	$('#StatusReservaXlsx').checkbox('set unchecked') : $('#StatusReservaXlsx').checkbox('set indeterminate');
	}
});


$("#excel").click(function(e){
	e.preventDefault();
	
	$('#ModalFiltroExcel').modal({
		autofocus: false,
		onApprove: function(e){
			
			let unchecked = true;
    		
    		$('#listCheckBoxsReserva .checkbox').each(function() {
    			
    			($(this).checkbox('is checked')) ? 	unchecked = false : '';
    	
    		});
    		
    		if(unchecked){
    			$.toast({
    				class: 'error',
    				message: 'Seleccione el tipo de formato en el excel.'
    			});
    			return false;
    		}
			
			if($("#ConcesionarioXlsx").val() == ''){
				$.toast({
    				class: 'error',
    				message: 'Seleccione el concesionario.'
    			});
				return false;
			}
		
		let xlsx = {};
		
		xlsx._filtroKendo = $("#FiltroKendoXlsx").prop('checked');
		xlsx._reportDiario = $("#ReportDiarioXlsx").prop('checked');
		xlsx._reportConsolidado = $("#ReportConsolidadoXlsx").prop('checked');
		xlsx._reportConsumo = $("#ReportConsumoXlsx").prop('checked');
		xlsx._reportAlmuerzoCena = $("#ReportAlmuerzoCenaXlsx").prop('checked');
		xlsx._reportResumen = $("#ReportResumenXlsx").prop('checked');
		
		_parameterMap._xlsx = JSON.stringify($.makeArray(xlsx));
		
		if($("#FiltroKendoXlsx").is(':checked')){
			
			
			_linkDescargaXls = '/asistencia/wsg/procesos-listado-reserva/descargar-excel-reservas/?params='+_parameterMap['params']+'&xlsx='+_parameterMap['_xlsx'];
			
		}else{
			
			let filtros = {};
			
			
			filtros.f_inicio = f_inicioXlsx.getFullYear()+'-'+ (f_inicioXlsx.getMonth() + 1).toString().padStart(2, '0') +'-'+f_inicioXlsx.getDate().toString().padStart(2, '0');
			filtros.f_final = f_finalXlsx.getFullYear()+'-'+ (f_finalXlsx.getMonth() + 1).toString().padStart(2, '0') +'-'+f_finalXlsx.getDate().toString().padStart(2, '0');
			
			if($("#checkTrabajadorXlsx").is(':checked')){
				
			filtros._empresas = $("#EmpresaXlsx").val();
			filtros._localidades = $("#LocalidadXlsx").val();
			filtros._tiposTrabajadores = $("#TipoTrabajadorXlsx").val();
			filtros._areas = $("#AreaXlsx").val();
			filtros._concesionario = $("#ConcesionarioXlsx").val();
				
			}
			
			filtros._trabajador = $("#checkTrabajadorXlsx").prop('checked');
			filtros._invitado = $("#checkInvitadoXlsx").prop('checked');
			
			filtros._reservado = $("#statusReservadoXlsx").prop('checked');
			filtros._noReservado = $("#StatusNoReservadoXlsx").prop('checked');
			
			_parameterMap._filtros = JSON.stringify($.makeArray(filtros));
			
			_linkDescargaXls = '/asistencia/wsg/procesos-listado-reserva/descargar-excel-reservas/?params='+_parameterMap['_filtros']+'&xlsx='+_parameterMap['_xlsx'];
		}
		
		  open(_linkDescargaXls,'_parent');
		
		return false;
		}
	}).modal('show');
	
	$('#calendario_rango_desde').calendar({
		type: 'date',
		touchReadonly: true,
		formatter: {
			date: 'dddd DD "de" MMMM "del" YYYY'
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
			pm: 'PM'
		},
		maxDate: new Date(),
		initialDate: f_finalXlsx,
		endCalendar: $('#calendario_rango_hasta'),
		onChange: function(date, text, mode){
			$('#calendario_rango_hasta').calendar({
				type: 'date',
				formatter: {
					date: 'dddd DD "de" MMMM "del" YYYY'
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
					pm: 'PM'
				},
				minDate: new Date(f_finalXlsx.getFullYear(), f_finalXlsx.getMonth(), f_finalXlsx.getDate()),
				maxDate: new Date(f_finalXlsx.getFullYear(), f_finalXlsx.getMonth(), f_finalXlsx.getDate() + 7),
				onShow: function(){
					return true;
				},
				onSelect: function(date, mode){
					f_inicioXlsx = new Date(date);
				},
				onHide: function(){
					$('#calendario_rango_hasta').calendar({
						onShow: function(){
							return false;
						},
						type: 'date',
						formatter: {
							date: 'dddd DD "de" MMMM "del" YYYY'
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
							pm: 'PM'
						},
					});
				}
			});
		},
		onSelect: function(date, mode){
			f_finalXlsx = new Date(date);
		},
	});
	
	$('#calendario_rango_hasta').calendar({
		type: 'date',
		touchReadonly: true,
		formatter: {
			date: 'dddd DD "de" MMMM "del" YYYY'
		},
		initialDate: f_inicioXlsx,
		text: {
			days: ['D', 'L', 'M', 'M', 'J', 'V', 'S'],
			dayNamesShort: ['Dom', 'Lun', 'Mar', 'Mie', 'Jue', 'Vie', 'Sab'],
			dayNames: ['Domingo', 'Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado'],
			months: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
			monthsShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
			today: 'Today',
			now: 'Now',
			am: 'AM',
			pm: 'PM'
		},
		startCalendar: $('#calendario_rango_desde'),
		onShow: function(){
			return false;
		}
	});
	
	
  
});


kendoDropDownList({ input: $("#ConcesionarioXlsx"), text: "prscn_concesario", value: "prscn_id", url: "/asistencia/wsg/procesos-listado-reserva/listado-buscar-concesionario", option: "-Seleccione Concesionario-", label: "Concesionario" });

kendoMultiSelect({ input: $("#EmpresaXlsx"), text: "emp_nombre", value: "emp_id", url: "/asistencia/wsg/procesos-listado-reserva/listado-buscar-empresa", option: "-Todas las Empresas-", label: "Empresa" });
kendoMultiSelect({ input: $("#LocalidadXlsx"), text: "loc_nombre", value: "loc_id", url: "/asistencia/wsg/procesos-listado-reserva/listado-buscar-localidad", option: "-Todas las Localidades-", label: "Localidad" });
kendoMultiSelect({ input: $("#TipoTrabajadorXlsx"), text: "etr_descripcion", value: "etr_codigo", url: "/asistencia/wsg/procesos-listado-reserva/listado-buscar-tipo-trabajador", option: "-Todos los Tipos de Trabajador-", label: "Tipo Trabajador" });
kendoMultiSelect({ input: $("#AreaXlsx"), text: "ema_area", value: "ema_cod_interno", url: "/asistencia/wsg/procesos-listado-reserva/listado-buscar-area", option: "-Todos las Areas-", label: "Area" });

// ------------------------------------------ Funciones de kendo que se repiten mucho ------------------------------------------------------------------------------------ //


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


function ObtenerDatosResumenReservas(){
	
	$.ajax({
		method: 'POST',
		url: '/asistencia/wsg/procesos-listado-reserva/datos-resumen-reservas',
		data: {}
	}).done(function(jsn) {
		
		(jsn.cantidadAsistenciaLima) ?	$("#label_asistencia_lima").text(jsn.cantidadAsistenciaLima) : '';
		(jsn.cantidadAsistenciaPaita) ?	$("#label_asistencia_paita").text(jsn.cantidadAsistenciaPaita) : '';
		(jsn.cantidadAsistenciaSullana) ?	$("#label_asistencia_sullana").text(jsn.cantidadAsistenciaSullana) : '';
		(jsn.cantidadAsistenciaChalacala) ?	$("#label_asistencia_chalacala").text(jsn.cantidadAsistenciaChalacala) : '';
		
		(jsn.reservasRegistradasLima) ?	$("#label_reservas_registradas_lima").text(jsn.reservasRegistradasLima) : '';
		(jsn.reservasRegistradasPaita) ? $("#label_reservas_registradas_paita").text(jsn.reservasRegistradasPaita) : '';
		(jsn.reservasRegistradasSullana) ?	$("#label_reservas_registradas_sullana").text(jsn.reservasRegistradasSullana) : '';
		(jsn.reservasRegistradasChalacala) ?	$("#label_reservas_registradas_chalacala").text(jsn.reservasRegistradasChalacala) : '';
		
		(jsn.reservasNoRegistradasLima) ? $("#label_reservas_no_registradas_lima").text(jsn.reservasNoRegistradasLima) : '';
		(jsn.reservasNoRegistradasPaita) ? $("#label_reservas_no_registradas_paita").text(jsn.reservasNoRegistradasPaita) : '';
		(jsn.reservasNoRegistradasSullana) ? $("#label_reservas_no_registradas_sullana").text(jsn.reservasNoRegistradasSullana) : '';
		(jsn.reservasNoRegistradasChalacala) ? $("#label_reservas_no_registradas_chalacala").text(jsn.reservasNoRegistradasChalacala) : '';
		
		(jsn.reservasAtendidasLima) ? $("#label_reservas_atendidas_lima").text(jsn.reservasAtendidasLima) : ''; 
		(jsn.reservasAtendidasPaita) ? $("#label_reservas_atendidas_paita").text(jsn.reservasAtendidasPaita) : ''; 
		(jsn.reservasAtendidasSullana) ? $("#label_reservas_atendidas_sullana").text(jsn.reservasAtendidasSullana) : ''; 
		(jsn.reservasAtendidasChalacala) ? $("#label_reservas_atendidas_chalacala").text(jsn.reservasAtendidasChalacala) : ''; 
		
		(jsn.reservasNoAtendidasLima) ? $("#label_reservas_no_atendidas_lima").text(jsn.reservasNoAtendidasLima) : '';
		(jsn.reservasNoAtendidasPaita) ? $("#label_reservas_no_atendidas_paita").text(jsn.reservasNoAtendidasPaita) : '';
		(jsn.reservasNoAtendidasSullana) ? $("#label_reservas_no_atendidas_sullana").text(jsn.reservasNoAtendidasSullana) : '';
		(jsn.reservasNoAtendidasChalacala) ? $("#label_reservas_no_atendidas_chalacala").text(jsn.reservasNoAtendidasChalacala) : '';
		
	});

}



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
