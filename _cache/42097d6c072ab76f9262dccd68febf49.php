<div style="width: 100%; background: white; height: 100%;" id="ContenedorPrincipalComedor">
	<div class="ui borderless stackable segment basic raised menu grid tablet mobile only" id="btn_menuGeneral">
		<a class="browse item">
			<b> Menu &nbsp;&nbsp; <i class="bars icon"></i> </b>
		</a>
	</div>
	
	<div class="ui popup borderless bottom segment stackable menu left transition hidden tablet mobile only" id="menuGeneral">
		<?php if ($tipoUser == 2 || $tipoUser == 3) { ?> 
		<a class="item violet" data-tab="Listado"><i class="users icon"></i> Listado</a>
		<?php } ?>
		
		<?php if ($tipoUser == 2 || $tipoUser == 3) { ?> 
		<a class="item teal" data-tab="Reserva"><i class="tasks icon"></i> Reservas del Dia</a>	
		<?php } ?>
		
		<?php if ($tipoUser == 2 || $tipoUser == 3) { ?> 
		<a class="item teal" data-tab="Invitado"><i class="user tie icon"></i> Invitados</a>
		<a class="item violet" data-tab="Reporte"><i class="file excel icon"></i>&nbsp;Reportes</a>
		<?php } ?>
		
		<div class="item center violet" data-tab="Registro"><div class="ui large fluid basic blue label looping pulsating transition" ><i class="save icon"></i> Registro Reserva</div></div>
		
		<?php if ($tipoUser == 3) { ?> 
		<a class="item right violet" data-tab="Concesionario" style="margin-left: unset !important;"><i class="user icon"></i>&nbsp;Concesionario</a>
		<?php } ?>
		
		<?php if ($idUser == 1) { ?>
		<a class="item right violet" data-tab="Horario" style="margin-left: unset !important;"><i class="clock icon"></i>&nbsp;Horarios</a>
		<!--<a class="item violet" data-tab="Resumen" ><i class="tasks icon"></i>&nbsp;Resumen</a>
		<a class="item violet" data-tab="Excel" ><i class="file excel icon"></i>&nbsp;Excel</a>-->
		<?php } ?>
		<a class="item right violet" data-tab="Duda" style="margin-left: unset !important;"><i class="question circle outline icon"></i>&nbsp;Dudas</a>
	</div>
	
	<div class="ui borderless stackable segment basic raised menu grid computer only" id="menuGeneral" style="margin: 0;">
		<?php if ($tipoUser == 2 || $tipoUser == 3) { ?> 
		<a class="item violet" data-tab="Listado"><i class="users icon"></i> Listado</a>
		<?php } ?>
		
		<?php if ($tipoUser == 2 || $tipoUser == 3) { ?> 
		<a class="item teal" data-tab="Reserva"><i class="tasks icon"></i> Reservas del Dia</a>	
		<?php } ?>
		
		<?php if ($tipoUser == 2 || $tipoUser == 3) { ?> 
		<a class="item teal" data-tab="Invitado"><i class="user tie icon"></i> Invitados</a>	
		<a class="item violet" data-tab="Reporte"><i class="file excel icon"></i>&nbsp;Reportes</a>
		<?php } ?>
		
		<div class="item center violet" data-tab="Registro"><div class="ui large fluid basic blue label looping pulsating transition" ><i class="save icon"></i> Registro Reserva</div></div>
		
		<?php if ($tipoUser == 3) { ?> 
		<a class="item right violet" data-tab="Concesionario" style="margin-left: unset !important;"><i class="user icon"></i>&nbsp;Concesionario</a>
		<?php } ?>
		
		<?php if ($idUser == 1) { ?>
		<a class="item right violet" data-tab="Horario" style="margin-left: unset !important;"><i class="clock icon"></i>&nbsp;Horarios</a>
		<!--<a class="item right violet disabled" data-tab="Resumen" style="margin-left: unset !important;"><i class="tasks icon"></i>&nbsp;Resumen</a>
		<a class="item right violet disabled" data-tab="Excel" style="margin-left: unset !important;"><i class="file excel icon"></i>&nbsp;Excel</a>-->
		<?php } ?>
		<a class="item right violet" data-tab="Duda" style="margin-left: unset !important;"><i class="question circle outline icon"></i>&nbsp;Dudas</a>
	</div>

	<div class="ui bottom attached tab basic segment" data-tab="Listado" style="width: 100%; height: calc(100% - 53.84px);">
		
		<div class="ui tiny borderless teal stackable segment basic raised menu grid computer only">
			<div class="item violet"><b><i class="settings icon"></i>Filtros</b></div>
			<div class="item violet" onclick="FiltrosPersonalizados();">
				<div class="ui relaxed divided list">
					<div class="item">
						<i class="calendar alternate outline icon"></i>
						<div class="content">
							<a class="header" id="ListadoRangoFechas">00/00/0000 - 00/00/0000</a>
							<div class="description" id="ListadoTipoRangoFecha">Semanal</div>
						</div>
					</div>
				</div>
			</div>
			<div class="item">
				<div class="ui toggle checkbox status" id="checkboxAtendido">
					<input type="checkbox">
					<label >Atendidos</label>
				</div>
			</div>
			<div class="item">
				<div class="ui toggle checkbox status" id="checkboxNoAtendido">
					<input type="checkbox">
					<label >No Atendidos</label>
				</div>
			</div>
			<div class="item center violet">
				<div class="ui toggle checkbox status" id="checkSoloInvitadosListado">
					<input type="checkbox">
					<label >Solo Invitados</label>
				</div>
			</div>
			<div class="item right violet" style="margin-left: unset !important;">
				<div class="ui toggle checkbox status" id="CheckboxReservado">
					<input type="checkbox" checked>
					<label >Reservado</label>
				</div>
			</div>
			<div class="item right violet" style="margin-left: unset !important;">
				<div class="ui toggle checkbox status" id="CheckboxNoReservado">
					<input type="checkbox" checked>
					<label >No Reservado</label>
				</div>
			</div>
		</div>
		
		<div class="ui borderless teal stackable segment basic raised menu grid tablet mobile only" id="btn_menuFiltros">
			<a class="browse item">
				<b> <i class="settings icon"></i> Filtros </b>
			</a>
		</div>
		
		<div class="ui mini popup borderless compact stackable segment raised menu left transition hidden grid tablet mobile only" id="menuFiltros">
			<div class="item violet">
				<div class="ui calendar CalendarFechaDesde" id="Mobile_CalendarFechaDesde">
					<div class="ui left icon input right labeled">
						<i class="calendar icon"></i>
						<input type="text" placeholder="Fecha Inicio" readonly>
						  <div class="ui blue basic label">Fecha Inicio</div>
					</div>
				</div>
			</div>
			<div class="item violet">
				<div class="ui calendar CalendarFechaHasta" id="Mobile_CalendarFechaHasta">
					<div class="ui left icon input right labeled">
						<i class="calendar icon"></i>
						<input type="text" placeholder="Fecha Final" readonly>
						  <div class="ui blue basic label">Fecha Final</div>
					</div>
				</div>
			</div>
			<div class="item violet">
				<div class="ui relaxed divided list">
					<div class="item">
						<i class="calendar alternate outline icon"></i>
						<div class="content">
							<a class="header">00/00/0000 - 00/00/0000</a>
							<div class="description">Semanal</div>
						</div>
					</div>
				</div>
			</div>
			
			<div class="item violet">
				<div class="ui toggle checkbox status" id="">
					<input type="checkbox" checked>
					<label >Reservado</label>
				</div>
			</div>
			<div class="item violet">
				<div class="ui toggle checkbox status" id="">
					<input type="checkbox" checked>
					<label >No Reservado</label>
				</div>
			</div>
		</div>
			
		<div id="ListadoListado" class=""></div>
		
	</div>
	
	<div class="ui bottom attached tab basic segment" data-tab="Reserva" style="width: 100%; height: calc(100% - 53.84px);">
		
		<div class="ui mini teal borderless stackable segment basic raised menu grid">
			<div class="item violet">
				<div class="ui calendar" id="CalendarFechaReservas">
					<div class="ui left icon input right labeled">
						<i class="calendar icon"></i>
						<input type="text" placeholder="Fecha Actual" readonly>
						<div class="ui blue basic label">Fecha Actual</div>
					</div>
				</div>
			</div>
			<div class="item violet">
				Total Reservas: <div class="ui blue label" id="TotalReservasDiarias"> - </div>
			</div>
			<div class="item">
				<div class="ui toggle checkbox status" id="checkSoloInvitadosReserva">
					<input type="checkbox">
					<label >Solo Invitados</label>
				</div>
			</div>
			<div class="item center ">
			</div>
			<div class="item right violet" style="margin-left: unset !important;">
				<a class="ui violet label" onclick="AsignarReserva();"> <i class="sign in alternate icon"></i> Asignar todo</a>
			</div>
			<div class="item right violet" style="margin-left: unset !important;">
				<a class="ui teal label" onclick="RemoverAsignarReserva();"> <i class="sign out alternate icon"></i> Remover todo</a>
			</div>
			
		</div>
		
		<div id="ListadoReserva" class=""></div>

	</div>
	
	<div class="ui bottom attached tab basic segment" data-tab="Registro" style="width: 100%; height: calc(100% - 53.84px);">
		
		<div class="ui teal tiny borderless stackable segment basic raised menu grid">
			<div class="item violet"><b>Reservas</b></div>
			<div class="item violet">
				Total Trabajadores: <div class="ui blue label" id="TotalTrabajadores"> - </div>
			</div>
			<div class="item center violet">
				
			</div>
			<div class="item right violet" style="margin-left: unset !important;">
				<div class="ui toggle checkbox status" id="CheckboxSinAsistencia">
					<input type="checkbox">
					<label >Sin Asistencia</label>
				</div>
			</div>
			<div class="item right violet disabled" style="margin-left: unset !important;">
				<a class="ui blue right icon medium label disabled" id="HistorialReservas">Historial <i class="arrow alternate circle right outline icon"></i></a>
				
			</div>
		</div>
		<div id="ListadoRegistro" class=""></div>
		
	</div>
	
	<div class="ui bottom attached tab basic segment" data-tab="Invitado" style="width: 100%; height: calc(100% - 53.84px);">
		
		<div class="ui teal tiny stackable segment basic raised menu grid">
			<div class="item violet"><b>Invitados</b></div>
			<div class="item violet">
				Total Invitados: <div class="ui blue label" id="TotalInvitados"> - </div>
			</div>
			<!--<div class="item right violet">
				Historial
			</div>-->
		</div>
		
		<div id="ListadoInvitado" class=""></div>
		
	</div>
	
	<div class="ui bottom attached tab basic segment" data-tab="Concesionario" style="width: 100%; height: calc(100% - 53.84px);">
		
		<div class="ui teal tiny stackable segment basic raised menu grid">
			<div class="item violet"><b>Concesionarios</b></div>
			<div class="item violet">
				Total Concesionarios: <div class="ui blue label" id="TotalConcesionarios"> - </div>
			</div>
		</div>
		
		<div id="ListadoConcesionario" class=""></div>
		
	</div>
	
	<div class="ui bottom attached tab basic segment" data-tab="Duda" style="width: 100%; height: calc(100% - 53.84px);">
		
		<h4 class="ui header">
			<i class="list icon"></i>
			<div class="content">
				Dudas
				<div class="sub header">Detalles sobre Modulo Comedor</div>
			</div>
		</h4>
		
		<div class="ui raised teal segments">
			<div class="ui segment">
				<b>Colores representativos:</b>
				<div class="ui grey label">Sin Reserva</div>
				<div class="ui teal label">Reservado</div>
				<div class="ui violet label">Asignado</div>
				<div class="ui green label">Atendido</div>
				<div class="ui red label">No atendido</div>
			</div>
		</div>
		
		<div class="ui raised teal segments">
			<div class="ui segment">
				<b>Documentación V01:</b>
				<a class="ui red looping pulsating transition label" onclick="descargarDocumentacion();"><i class="cloud download alternate icon"></i>Descargar PDF</a>
			</div>
		</div>
	  
	</div>
	
	<div class="ui bottom attached tab basic segment" data-tab="Reporte" style="width: 100%; height: calc(100% - 53.84px);">
		
		<div class="ui mini borderless teal stackable segment basic raised menu grid computer only">
			<div class="item violet"><b><i class="settings icon"></i>Semanas</b></div>
			<div class="item violet">
				<div class="ui calendar CalendarFechaDesde disabled" id="CalendarSemanas">
					<div class="ui left icon input right labeled">
						<i class="calendar icon"></i>
						<input type="text" placeholder="Semanas" readonly>
						<div class="ui blue basic label">Semanas</div>
					</div>
				</div>
			</div>
		</div>
		
		<div id="ListadoReporte"></div>
	  
	</div>
	
	<div class="ui bottom attached tab basic segment" data-tab="Horario" style="width: 100%; height: calc(100% - 53.84px);">
		
		<div class="ui teal tiny stackable segment basic raised menu grid">
			<div class="item violet"><b>Horarios</b></div>
		</div>
		
		<div class="two column stackable ui grid" style="height: calc(100% - 50px);">
			<div class="column">
				<div id="ListadoHorarioSupervisor"></div>
			</div>
			<div class="column">
				<div id="ListadoHorarioConcesionario"></div>
			</div>
		</div>
		
	</div>

</div>

<div class="ui card olive modal" id="ModalRegistroReserva">
	<div class="ui inverted dimmer">
		<div class="ui text loader">Cargando...</div>
	</div>
	<div class="content">
		<div class="description">
			<div class="ui divided items">
				<div class="item">
					<div class="image genero">
						<img src="https://www.publiregal.es/images/subcategoria/2501.png">
						<h5 class="ui header">
							<span id="NombreTrabajador"> --- </span>
							<div class="sub header" id="AreaTrabajador"> --- </div>
						</h5>
					</div>
					<div class="content" style="width: 100%; padding: 0;">
						<div class="description">
							<input type="hidden" id="IdTrabajador">
							<div class="ui tiny borderless stackable segment basic menu grid">
								<div class="item violet">
									Tipo: <div class="ui blue label" id="TipoTrabajador"> --- </div>
								</div>
								<div class="item violet">
									Localidad: <div class="ui blue label" id="LocalidadTrabajador"> --- </div>
								</div>
								<div class="item right violet">
									<div class="ui tiny calendar" id="CalendarReserva">
										<div class="ui left icon input right labeled">
											<i class="calendar icon"></i>
											<input type="text" placeholder="Fecha" readonly>
											<div class="ui blue label">Calendario</div>
										</div>
									</div>
									
								</div>
							</div>
							
							<div class="ui basic segments">
								<div class="ui horizontal basic equal width segments">
									<div class="ui basic segment">
										<select id="ListadoLocalidad" class="ui tiny vertically fitted raised segment" data-error="Seleccione la Localidad"></select>
									</div>
									<div class="ui basic segment">
										<select id="ListadoTipo" class="ui tiny vertically fitted raised segment" data-error="Seleccione el tipo"></select>
									</div>
								</div>
								<div class="ui horizontal basic equal width segments">
									<div class="ui basic segment">
										<div class="ui active labeled button" tabindex="0" style="width: 100%; cursor: default;">
											<div class="ui active blue fluid button" id="" data-tooltip="Cantidad de Reservas" style="cursor: default;">
												<i class="clone outline icon"></i>
											</div>
											<div class="ui grey basic left pointing label">
												<div class="ui blue large rating" id="CantidadReserva" data-icon="circle" data-rating="1" data-max-rating="10"></div>
											</div>
										</div>
									</div>
									<div class="ui basic segment">
										<div class="ui active left labeled button" tabindex="0" style="width: 100%; cursor: default;">
											<div class="ui grey basic right label">
												<div class="ui mini toggle checkbox" id="checkBoxDescuentoReserva">
													<input type="checkbox" name="" data-tipo="1">
													<label>Descuento</label>
												</div>
											</div>
											
											<button class="ui fluid blue button looping pulsating transition" id="btnRegistrarReserva">
												Reservar
											</button>
										</div>
									</div>
								</div>
							</div>
							<div class="extra">
								
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="ui blue fluid card">
				<div class="content">
					<h4 class="ui header">
						<i class="settings icon"></i>
						<div class="content">
							Reservas Registradas
							<div class="sub header">Fecha: 00/00/0000</div>
						</div>
					</h4>
				</div>
				<div class="content">
					<div class="ui divided items" id="ListadoReservaRegistradas">
						
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<!--<div class="ui card olive modal" id="">
	<div class="ui inverted dimmer">
		<div class="ui text loader">Cargando...</div>
	</div>
	<div class="content">
		<div class="description">
			<div class="ui divided items">
				<div class="item">
					<div class="image genero">
						<img src="https://www.publiregal.es/images/subcategoria/2501.png">
						<h5 class="ui header">
							<span id="NombreTrabajador"> --- </span>
							<div class="sub header" id="AreaTrabajador"> --- </div>
						</h5>
					</div>
					<div class="content" style="width: 100%; padding: 0;">
						<div class="description">
							<input type="hidden" id="IdTrabajador">
							<div class="ui tiny borderless stackable segment basic menu grid">
								<div class="item violet">
									Tipo: <div class="ui blue label" id="TipoTrabajador"> --- </div>
								</div>
								<div class="item violet">
									Localidad: <div class="ui blue label" id="LocalidadTrabajador"> --- </div>
								</div>
								<div class="item right violet">
									
									<div class="ui tiny calendar" id="CalendarReserva">
										<div class="ui left icon input right labeled">
											<i class="calendar icon"></i>
											<input type="text" placeholder="Fecha" readonly>
											<div class="ui blue label">Calendario</div>
										</div>
									</div>
									
								</div>
							</div>
							
							<div class="ui basic segments">
								<div class="ui horizontal basic equal width segments">
									<div class="ui basic segment">
										<select id="LocalidadAlmuerzo" class="ui tiny vertically fitted raised segment" data-tipo="1" data-error="Seleccione la Localidad"></select>
									</div>
									<div class="ui basic segment">
										<select id="LocalidadCena" class="ui tiny vertically fitted raised segment" data-tipo="2" data-error="Seleccione la Localidad"></select>
									</div>
								</div>
								<div class="ui horizontal basic equal width segments">
									<div class="ui basic segment">
										Cantidad: <div class="ui blue rating" data-icon="clipboard check" data-rating="0" data-max-rating="5"></div>
									</div>
									<div class="ui basic segment">
										Cantidad: <div class="ui blue rating" data-icon="clipboard check" data-rating="3" data-max-rating="5"></div>
									</div>
								</div>
								<div class="ui horizontal basic equal width segments">
									<div class="ui basic segment">
										<div class="ui active left labeled button" tabindex="0" style="width: 100%; cursor: default;">
											<div class="ui grey basic right pointing label">
												<div class="ui mini toggle checkbox" id="DescuentoAlmuerzo">
													<input type="checkbox" name="" data-tipo="1">
													<label>Descuento</label>
												</div>
											</div>
											
											<div class="ui active fluid grey button" id="ReservaAlmuerzo" style="cursor: default;">
												Sin Reserva
											</div>
										</div>
									</div>
									<div class="ui basic segment">
										<div class="ui left labeled button" tabindex="0" style="width: 100%; cursor: default;">
											<div class="ui grey basic right pointing label">
												<div class="ui mini toggle checkbox" id="DescuentoCena">
													<input type="checkbox" name="" data-tipo="2">
													<label>Descuento</label>
												</div>
											</div>
											<div class="ui active fluid grey button" id="ReservaCena" style="cursor: default;">
												Sin Reserva
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="extra">
								<h4 class="ui horizontal divider mini header"><i class="center align icon"></i>Detalles</h4>
								<div class="ui relaxed divided list">
									<div class="item">
								    <i class="large github middle aligned icon"></i>
								    <div class="content">
								      <a class="header">fomantic/Fomantic-UI</a>
								      <div class="description">Updated 10 mins ago</div>
								    </div>
								  </div>
								  <div class="item">
								    <i class="large github middle aligned icon"></i>
								    <div class="content">
								      <a class="header">fomantic/Fomantic-UI-Docs</a>
								      <div class="description">Updated 22 mins ago</div>
								    </div>
								  </div>
								  <div class="item">
								    <i class="large github middle aligned icon"></i>
								    <div class="content">
								      <a class="header">fomantic/Fomantic-UI-LESS</a>
								      <div class="description">Updated 34 mins ago</div>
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
</div>-->

<div class="ui large modal" id="ModalRegistroInvitado" style="max-height: 100%;">
	<div class="ui inverted dimmer">
		<div class="ui text loader">Cargando...</div>
	</div>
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
					<div class="header">
						<div class="ui green ribbon label tipo">
							<i class="address book outline icon" style="visibility: visible;"></i> Invitado
						</div>
					</div>
					<div class="meta"></div>
					<div class="description">
						<input type="hidden" name="prs_id">
						<div class="ui divided items">
							<div class="item">
								<div class="content" style="width: 100%;">
									<div class="header"  style="width: 100%;">
										<div class="ui fluid form">
											<div class="three fields">
												<div class="field">
													<label>DNI / Carnet Extranjeria</label>
													<div class="ui tiny icon input">
														<input type="text" class="Obligatorio" id="searchInvitado" placeholder="DNI / Carnet Extranjeria" name="prs_doi_numero" data-error="Ingrese DNI">
														<i class="search icon" style="visibility: visible;"></i>
													</div>
												</div>
												<div class="field"></div>
												<div class="field">
													<div class="ui toggle checkbox">
														<input type="radio" tabindex="0" value="1" name="prs_gro_id" data-error="Seleccione Genero">
														<label>Hombre</label>
													</div>
													<div class="ui toggle checkbox">
														<input type="radio" tabindex="0" value="2" name="prs_gro_id" data-error="Seleccione Genero">
														<label>Mujer</label>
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
													<label>Nombres</label>
													<div class="ui tiny icon input">
														<input type="text" class="Obligatorio" placeholder="Nombres" name="prs_nombres" data-error="Ingrese el Nombre">
														<i class="caret right icon" style="visibility: visible;"></i>
													</div>
												</div>
												<div class="field">
													<label>Apellido Paterno</label>
													<div class="ui tiny icon input">
														<input type="text" class="Obligatorio" placeholder="Apellido Paterno" name="prs_apellido_paterno" data-error="Ingrese Apellido Paterno">
														<i class="caret right icon" style="visibility: visible;"></i>
													</div>
												</div>
												<div class="field">
													<label>Apellido Materno</label>
													<div class="ui tiny icon input">
														<input type="text" class="Obligatorio" placeholder="Apellido Materno" name="prs_apellido_materno" data-error="Ingrese Apellido Materno">
													</div>
												</div>
											</div>
											
											<h4 class="ui horizontal divider mini header"><i class="center align icon"></i>Detalles</h4>
											<div class="three fields">
												<div class="field">
													<label>Empresa del Visitante</label>
													<div class="ui tiny icon input">
														<input type="text" placeholder="Empresa" name="prs_invitado_empresa" data-error="Error">
														<i class="caret right icon" style="visibility: visible;"></i>
													</div>
												</div>
												<div class="field">
													<label>Cargo del Visitante</label>
													<div class="ui tiny icon input">
														<input type="text" placeholder="Cargo" name="prs_invitado_cargo" data-error="Error">
														<i class="caret right icon" style="visibility: visible;"></i>
													</div>
												</div>
												<div class="field">
													<select id="ListadoArea" class="ui mini vertically fitted raised segment" name="prs_invitado__ema_id" data-tipo="1" data-error="Seleccione el Area"></select>
												</div>
											</div>
											<div class="field">
												<label>Observaciones</label>
													<div class="ui tiny icon input">
														<input type="text" placeholder="Observaciones" name="prs_invitado_observacion" data-error="Error">
														<i class="caret right icon" style="visibility: visible;"></i>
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
			<div class="ui green ok inverted button">
				<i class="save icon"></i>Registrar
			</div>
		</div>
		<div class="left actions">
			<div class="ui red cancel inverted button">
				<i class="times icon"></i>Cerrar
			</div>
		</div>
	</div>
</div>

<div class="ui large modal" id="ModalRegistroConcesionario" style="max-height: 100%;">
	<div class="ui inverted dimmer">
		<div class="ui text loader">Cargando...</div>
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
		<input type="hidden" name="prscn_id">
		<div class="ui fluid container">
			<div class="ui form">
				<div class="two fields">
					<div class=" ten wide field">
						<label>Nombre Completo</label>
						<input type="text" placeholder="Nombre Completo" name="prscn_nombre" data-error="Ingrese el Nombre">
					</div>
					<div class=" six wide field">
						<label>DNI / Carnet Extranjeria </label>
						<input type="text" placeholder="DNI / Carnet Extranjeria" name="prscn_dni" data-error="Ingrese el DNI">
					</div>
				</div>
				
				<div class="field">
					<label>N° Cuenta</label>
					<input type="text" placeholder="Cuenta" name="prscn_cuenta" data-error="Ingrese la Cuenta">
				</div>
				<h5 class="ui dividing header"> Configuracion Empleados</h5>
				<div class="ui segment raised">
					<h5 class="ui dividing header">Precios Empleado</h5>
					<div class="two fields">
						<div class="field">
							<label>Precio Almuerzo</label>
							<input type="text" placeholder="Precio Almuerzo Empleado" name="prscn_precio_almuerzo_empleado" onkeypress="return filterFloat(event,this);" data-error="Ingrese Precio Almuerzo">
						</div>
						<div class="field">
							<label>Precio Cena</label>
							<input type="text" placeholder="Precio Cena Empleado" name="prscn_precio_cena_empleado" onkeypress="return filterFloat(event,this);" data-error="Ingrese Precio Cena">
						</div>
					</div>
					<div class="ui tiny horizontal divider">Horario Reservas Empleado</div>
					<div class="two fields">
						<div class="field">
							<label>Hora Inicio</label>
							<div class="ui calendar" id="time_inicio_empleado">
								<div class="ui input left icon">
									<input type="text" placeholder="Hora Inicio Empleado" name="prscn_hora_inicio_empleado" data-error="Hora Inicio" readonly>
									<i class="time icon"></i>
								</div>
							</div>
						</div>
						<div class="field">
							<label>Hora Final</label>
							<div class="ui calendar" id="time_final_empleado">
								<div class="ui input left icon">
									<input type="text" placeholder="Hora Final Empleado" name="prscn_hora_final_empleado" data-error="Hora Final" readonly>
									<i class="time icon"></i>
								</div>
							</div>
						</div>
					</div>
				</div>
				<h5 class="ui dividing header"> Configuracion Obreros</h5>
				<div class="ui segment raised">
					<h5 class="ui dividing header">Precios Obrero</h5>
					<div class="two fields">
						<div class="field">
							<label>Precio Almuerzo</label>
							<input type="text" placeholder="Precio Almuerzo Obrero" name="prscn_precio_almuerzo_obrero" onkeypress="return filterFloat(event,this);" data-error="Ingrese Precio Almuerzo">
						</div>
						<div class="field">
							<label>Precio Cena</label>
							<input type="text" placeholder="Precio Cena Obrero" name="prscn_precio_cena_obrero" onkeypress="return filterFloat(event,this);" data-error="Ingrese Precio Cena">
						</div>
					</div>
					<div class="ui tiny horizontal divider">Horario Reservas Obrero</div>
					<div class="two fields">
						<div class="field">
							<label>Hora Inicio</label>
							<div class="ui calendar" id="time_inicio_obrero">
								<div class="ui input left icon">
									<input type="text" placeholder="Hora Inicio Obrero" name="prscn_hora_inicio_obrero" data-error="Hora Inicio" readonly>
									<i class="time icon"></i>
								</div>
							</div>
						</div>
						<div class="field">
							<label>Hora Final</label>
							<div class="ui calendar" id="time_final_obrero">
								<div class="ui input left icon">
									<input type="text" placeholder="Hora Final Obrero" name="prscn_hora_final_obrero"  data-error="Hora Final" readonly>
									<i class="time icon"></i>
								</div>
							</div>
						</div>
					</div>
				</div>
				<h5 class="ui dividing header">Localidad</h5>
				<div class="two fields">
					<div class="sixteen wide field">
						<div class="field">
							<div class="ui stackeable horizontal aligned center segments basic ">
								<div class=" ui basic segment">
									<div class="ui toggle checkbox">
										<input type="radio" tabindex="0" name="prscn_id_localidad" value="1" data-error="Seleccione Localidad">
										<label>Lima</label>
									</div>
								</div>
								<div class="ui basic segment">
									<div class="ui toggle checkbox">
										<input type="radio" tabindex="0" name="prscn_id_localidad" value="2" data-error="Seleccione Localidad">
										<label>Paita</label>
									</div>
								</div>
								<div class="ui basic segment">
									<div class="ui toggle checkbox">
										<input type="radio" tabindex="0" name="prscn_id_localidad" value="3" data-error="Seleccione Localidad">
										<label>Sullana</label>
									</div>
								</div>
								<div class="ui basic segment">
									<div class="ui toggle checkbox">
										<input type="radio" tabindex="0" name="prscn_id_localidad" value="4" data-error="Seleccione Localidad">
										<label>Chalacala</label>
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
		<div class="actions">
			<div class="right actions">
				<div class="ui green ok inverted button">
					<i class="save icon"></i>Registrar
				</div>
			</div>
			<div class="left actions">
				<div class="ui red cancel inverted button">
					<i class="times icon"></i>Cerrar
				</div>
			</div>
		</div>
	</div>
</div>

<div class="ui tiny modal" id="ModalReservas" style="max-height: 100%;">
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
				<i class="times icon"></i>Cerrar
			</div>
		</div>
	</div>
</div>

<div class="ui tiny card blue modal" id="ModalReserva">
	<div class="ui inverted dimmer">
		<div class="ui text loader">Cargando...</div>
	</div>
	<div class="content">
		<div class="ui label green right floated">---</div>
		<div class="header">
			---
		</div>
		<div class="meta">Detalles de la reserva</div>
		<div class="description">
			<input type="hidden" id="IdReserva">
			<div class="ui basic segment">
				<select id="LocalidadReserva" class="ui tiny vertically fitted raised segment" data-error="Seleccione la Localidad"></select>
			</div>
			<div class="ui basic segment">
				<div class="ui active left labeled button" tabindex="0" style="width: 100%; cursor: default;">
					<div class="ui grey basic right pointing label">
						<div class="ui mini toggle checkbox" id="DescuentoReserva">
							<input type="checkbox" name="">
							<label>Descuento</label>
						</div>
					</div>
					<a class="ui active fluid red button" id="EliminarReserva">
						<i class="trash icon"></i> Eliminar
					</a>
				</div>
			</div>
		</div>
	</div>
	<div class="actions">
		<div class="right actions">
			<div class="ui red cancel inverted button">
				<i class="times icon"></i>Cerrar
			</div>
		</div>
	</div>
</div>

<div class="ui large modal" id="ModalTiposExcels">
	<div class="ui icon header">
		Procesar Formatos Excel
	</div>
	<div class="content">
		
		<h5 class="ui mini horizontal left aligned divider header">
			Titulo del Reporte
		</h5>
		
		<div class="ui segment compact fitted raised" style="width: 100%;">
			<div class="ui left icon input" style="min-width: 100%;">
				<input type="text" placeholder="Titulo del Reporte" id="ExcelTituloReporte">
				<i class="file excel outline icon"></i>
			</div>
		</div>
		
		<h5 class="ui mini horizontal left aligned divider header">
			Tipos de Formatos
		</h5>
		
		<div class="ui segments horizontal center aligned raised">
			<div class="ui segment">
				<div class="ui toggle checkbox status" id="ExcelTipoDiario">
					<input type="checkbox">
					<label >Reporte Diaria</label>
				</div>
			</div>
			<div class="ui segment">
				<div class="ui toggle checkbox status" id="ExcelTipoConsolidado">
					<input type="checkbox">
					<label >Consolidado</label>
				</div>
			</div>
			<div class="ui segment">
				<div class="ui toggle checkbox status" id="ExcelTipoConsumo">
					<input type="checkbox">
					<label >Consumo</label>
				</div>
			</div>
			<div class="ui segment">
				<div class="ui toggle checkbox status" id="ExcelTipoAlmuerzoCena">
					<input type="checkbox">
					<label >Almuerzo y Cena</label>
				</div>
			</div>
			<div class="ui segment">
				<div class="ui toggle checkbox status" id="ExcelTipoResumen">
					<input type="checkbox">
					<label >Resumen</label>
				</div>
			</div>
		</div>
		
	</div>
	<div class="actions">
		<div class="ui green ok button">
			<i class="checkmark icon"></i>
			Procesar
		</div>
		<div class="ui red cancel inverted button">
			<i class="remove icon"></i>
			Cancelar
		</div>
	</div>
</div>

<div class="ui flyout" id="flyoutCalendarios">
	<i class="close icon"></i>
	<div class="ui header">
		<i class="calendar alternate outline icon"></i>
		<div class="content">
			Calendarios
		</div>
	</div>
	<div class="scrolling content">
		
		<h5 class="ui mini horizontal left aligned divider header">
			<i class="caret square down outline icon"></i>
			Diario
		</h5>
		
		<div class="ui calendar segment compact fitted raised" style="width: 100%;" id="CalendarFechaDiario">
			<div class="ui left icon input" style="min-width: 100%;">
				<i class="calendar icon"></i>
				<input type="text" placeholder="Diario" readonly>
			</div>
		</div>
		
		<h5 class="ui mini horizontal left aligned divider header">
			<i class="caret square down outline icon"></i>
			Semanal
		</h5>
		
		<div class="ui calendar segment compact fitted raised" style="width: 100%;" id="CalendarFechaSemanal">
			<div class="ui left icon input" style="min-width: 100%;">
				<i class="calendar icon"></i>
				<input type="text" placeholder="Semanal" readonly>
			</div>
		</div>
		
		<h5 class="ui mini horizontal left aligned divider header">
			<i class="caret square down outline icon"></i>
			Rango
		</h5>
		
		<div class="ui calendar segment compact fitted raised" style="width: 100%;" id="CalendarFechaRangoInicio">
			<div class="ui left icon input" style="min-width: 100%;">
				<i class="calendar icon"></i>
				<input type="text" placeholder="Inicio" readonly>
			</div>
		</div>
		
		<div class="ui calendar segment compact fitted raised" style="width: 100%;" id="CalendarFechaRangoFinal">
			<div class="ui left icon input" style="min-width: 100%;">
				<i class="calendar icon"></i>
				<input type="text" placeholder="Final" readonly>
			</div>
		</div>
		
		<h5 class="ui mini horizontal left aligned divider header">
			<i class="caret square down outline icon"></i>
			Mensual
		</h5>
		
		<div class="ui calendar segment compact fitted raised" style="width: 100%;" id="CalendarFechaMensual">
			<div class="ui left icon input" style="min-width: 100%;">
				<i class="calendar icon"></i>
				<input type="text" placeholder="Mensual" readonly>
			</div>
		</div>
		
		<h5 class="ui mini horizontal left aligned divider header">
			<i class="caret square down outline icon"></i>
			Anual
		</h5>
		
		<div class="ui disabled calendar segment compact fitted raised" style="width: 100%;" id="CalendarFechaAnual">
			<div class="ui left icon input" style="min-width: 100%;">
				<i class="calendar icon"></i>
				<input type="text" placeholder="Anual" readonly>
			</div>
		</div>
		
	</div>
</div>

<script type="text/javascript" charset="utf-8">

	var inicio = new Date();
	var final = new Date();
	
	var now = new Date();
	
	var startPage = function(){	
		
		$('#btn_menuGeneral').popup({
			context: '#menuGeneral',
			inline: true,
			position: 'bottom left',
			hoverable  : true,
		});
		
		$('#menuGeneral .item').tab({
			cache: true,
			onFirstLoad: function(tabPath, parameterArray, historyEvent){
				
				switch(tabPath){
					case 'Listado':
						
						InputDateTime({ input: $('#CalendarFechaDiario'), type: 'date', formarter: 'DD "de" MMMM"," YYYY' , onSelect: function(date, mode) { inicio = new Date(date); final = new Date(date); MostrarRangoFecha('Diario'); } , onChange: ActualizarFechas , today: true});
						
						let semanaSeleccionado = [];
						
						InputDateTime({ input: $('#CalendarFechaSemanal'), type: 'date', formarter: 'DD "de" MMMM"," YYYY' , onChange: SeleccionarSemana , eventDates: semanaSeleccionado , multiMonth: 2 , today: true });
						
						function SeleccionarSemana(date, text, mode){
							
							let _date = new Date(date);
							
							semanaSeleccionado = [];
							
							let DiasSemana = obtenerRangoSemana(date);
							
							inicio = new Date(DiasSemana[0]);
							final = new Date(DiasSemana[DiasSemana.length - 1]);
							
							MostrarRangoFecha('Semanal');
							
							DiasSemana.forEach(function(Dia) {
								
								semanaSeleccionado.push(	{
									date: new Date(Dia),
									message: 'Semana Seleccionada',
									class: 'inverted blue ui segment raised',   // cellclass
									variation: 'blue'         // tooltip variation
								});
									
							});
							
							$('#CalendarFechaSemanal').calendar('setting', 'eventDates', semanaSeleccionado);
							$('#CalendarFechaSemanal').calendar('set date', _date, false, false);
							
							ActualizarFechas();	
							
						}
						
						InputDateTime({ input: $('#CalendarFechaRangoInicio'), type: 'date', endCalendar: $('#CalendarFechaRangoFinal') ,formarter: 'DD "de" MMMM"," YYYY' , onSelect: function(date, mode){ inicio = new Date(date); } });
						InputDateTime({ input: $('#CalendarFechaRangoFinal'), type: 'date', startCalendar: $('#CalendarFechaRangoInicio') , formarter: 'DD "de" MMMM"," YYYY', onSelect: function(date, mode){ final = new Date(date); MostrarRangoFecha('Rango'); } , onChange: ActualizarFechas , ouchReadonly: true, on: "manual" });
						
						InputDateTime({ input: $('#CalendarFechaMensual'), type: 'month', formarter: 'MMMM', onSelect: function(date, mode){ inicio = new Date(date); final = new Date(date.getFullYear(), date.getMonth() + 1, 0, date.getHours(), date.getMinutes(), 0); MostrarRangoFecha('Mensual'); } , onChange: ActualizarFechas });
						InputDateTime({ input: $('#CalendarFechaAnual'), type: 'year', formarter: 'YYYY', onSelect: function(date, mode){ inicio = new Date(date.getFullYear(), 0, 1, date.getHours(), date.getMinutes(), 0); final = new Date(date.getFullYear(), 11, 31, date.getHours(), date.getMinutes(), 0); MostrarRangoFecha('Anual'); } , onChange: ActualizarFechas });
						
						function MostrarRangoFecha(tipo){
							
							$("#ListadoRangoFechas").text(inicio.getDate().toString().padStart(2, '0') + '/' + (inicio.getMonth() + 1).toString().padStart(2, '0') + '/' + inicio.getFullYear() + ' - ' + final.getDate().toString().padStart(2, '0') + '/' + (final.getMonth() + 1).toString().padStart(2, '0') + '/' + final.getFullYear());
							$("#ListadoTipoRangoFecha").text(tipo);
							
						}
						
						$("#CheckboxReservado input, #CheckboxNoReservado input, #checkSoloInvitadosListado input, #checkboxAtendido input, #checkboxNoAtendido input").off('change').change(function() {
							
							$('#ContenedorPrincipalComedor').dimmer({
								closable: false,
								displayLoader: true,
								loaderVariation: 'slow blue medium elastic',
								loaderText: 'Cargando...'
							}).dimmer('show');
							
							let grid = $("#ListadoListado").data("kendoGrid");
							grid.setOptions({
								columns: grid.getOptions().columns
							});

							grid.dataSource.read();
						
						});
						
						function ActualizarFechas(data,text,mode){
							
							$('#flyoutCalendarios').flyout('hide');
							
							let loading = $('#ContenedorPrincipalComedor').dimmer({
								closable: false,
								displayLoader: true,
								loaderVariation: 'slow blue medium elastic',
								loaderText: 'Cargando...'
							}).dimmer('show');
						    
							let listFechas = new kendo.data.DataSource({
								transport: {
									read: {
										url: "/asistencia/wsg/procesos-listado-reserva/procesar-fechas",
										dataType: "jsonp",
										type: 'post'
									},
									parameterMap: function (options) {
										options.inicio = inicio.getFullYear()+'-'+(inicio.getMonth() + 1)+ '-'+inicio.getDate();
										options.final = final.getFullYear()+'-'+(final.getMonth() + 1)+ '-'+final.getDate();
										return options;
										
									}
									
								},
								schema: {
									data: 'data',
									total: 'count',
								},
								requestEnd: function(e) {
									var response = e.response;
									
									let grid = $("#ListadoListado").data("kendoGrid");
									
									let columna = [grid.columns[0]];
									
									$.each(response.data[0], function(index, element){
										
										let subColumns = [];
										
										$.each(element, function(key, dia){
											
											subColumns.push(
												{
													width: 50, headerTemplate: '<div class="ui fluid basic top attached label" style="height: 100%;">'+dia+'</div>', headerAttributes: { style: "text-align: center;" },
													template: '# if ('+key+'.count > 0) { # <div class="ui basic green icon label ModalReserv" data-id="#= prs_id #" data-date="'+key+'" onclick="VerReservas($(this));"><i class="green check double icon" style="visibility: visible;"></i></div> # } else { #  # } #',
													attributes: { style: "text-align: center; padding:0; margin:0;" },
													sortable: false, filterable: false
												},
											);
											
										});
										
										
										columna.push(
											{
												headerTemplate: '<div class="ui fluid grey top attached label" style="height: 100%;">'+index+'</div>',
												headerAttributes: { style: "text-align: center; color: #B89B53; font-weight: bold;" },
												columns: subColumns
											},
										);
									
									});
									
									grid.setOptions({
										columns: columna
									});
									
									grid.dataSource.read();
									
									$("#ListadoListado").find('table').css('min-width', '100%');
									$("#ListadoListado").find('.k-toolbar-item').css('width', '100%');
									
								}
							});
							
							
							listFechas.read();
	
						}
						
						$('#btn_menuFiltros').popup({
							context: '#menuFiltros',
							inline: true,
							position: 'bottom left',
							hoverable  : true
						});
						
						if (!$("#ListadoListado").data("kendoGrid")) {
							
							//SeleccionarSemana(new Date());
							
						}
						
						TableKendo({
							variable: tabPath,
							input: $("#ListadoListado"),
							height: "calc(100% - 57px)",
							url: '/asistencia/wsg/procesos-listado-reserva/listado-reservas',
							autoBind : false,
							parameterMap: function(options){
								
								let params = JSON.stringify($.makeArray(options));
								
								options = {};
								options.params = params;
								options.inicio = inicio.getFullYear()+'-'+(inicio.getMonth() + 1)+ '-'+inicio.getDate();
								options.final = final.getFullYear()+'-'+(final.getMonth() + 1)+ '-'+final.getDate();
								options.reservado = $("#CheckboxReservado input").prop('checked');
								options.noReservado = $("#CheckboxNoReservado input").prop('checked');
								options.invitado = $("#checkSoloInvitadosListado input").prop('checked');
								options.atendido = $("#checkboxAtendido input").prop('checked');
								options.noAtendido = $("#checkboxNoAtendido input").prop('checked');
								
								return options;
							},
							datos:{
								inicio,
								final,
							},
							template: '<button class="ui looping pulsating transition green right labeled icon button" onclick="ModalTiposExcel();"><i class="file excel outline icon"></i>Excel Procesado</button>',
							fields: {
								id: 'prs_id',
								fields: {
									prs_name: { type: 'string', editable: false },
									ema_area: { type: 'enums', editable:false },
									loc_nombre: { type: 'enums', editable: false},
									prs_doi_numero: { type: 'string', editable: false }
								}
								
							},
							columns: [
								{
									title: "Personal",
									headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Personal</div>',
									headerAttributes: { style: "background: white; text-align: center; color: blue;"},
									//sticky: true, stickable: true,
									columns: [
										{
											field: "prs_name", width: 300, hidden: false, sortable: false, filterable: true, attributes:{ style: "white-space:nowrap; overflow: hidden; text-overflow: ellipsis;"}, 
											headerAttributes: { style: " text-align: center;" },title: 'Nombres', headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Nombres</div>',
											template: '#= prs_name #  # if (prs_invitado == 1) { # <div class="ui label orange">Invitado</div> # } #'
											
										},
										{
											field: "prs_doi_numero", width: 200, hidden: false, sortable: false, filterable: true, attributes:{ style: "text-align: center;" }, 
											headerAttributes: { style: "text-align: center;" },title: 'DNI', headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">DNI</div>'
											
										},
										{
											field: "ema_area", title: "Area", width: 200, hidden: true, sortable: false, filterable: true, headerAttributes: { style: " text-align: center;" }, filterable: {ui: listaAreaFiltroKendo},
											headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Area</div>'
										},
										{
											field: "loc_nombre", title: "Localidad", 
											minResizableWidth: '150px', width: 150, hidden: true, sortable: false, filterable: true, headerAttributes: { style: " text-align: center;" }, filterable: {ui: listaLocalidadFiltroKendo}, 
											headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Localidad</div>'
										}
									]
									
								}/*,
								
								<?php foreach ($fechas as $mes => $dias) { ?>
								
								{
									headerTemplate: '<div class="ui fluid grey top attached label" style="height: 100%;"><?= $mes ?></div>',
									headerAttributes: { style: "text-align: center; color: #B89B53; font-weight: bold;" },
									columns: [
										
										<?php foreach ($dias as $key => $dia) { ?>
										
										{
											width: 50, headerTemplate: '<div class="ui fluid basic top attached label" style="height: 100%;"><?= $dia ?></div>', headerAttributes: { style: "text-align: center;" },
											//template: '# if (<?= $key ?>.count > 0) { # <div class="ui basic  # if(loc_re_id != prl_loc_id && <?= $key ?> == '+formatoFecha(new Date())+') { # red looping pulsating transition # } else { # green # } # icon label ModalReserv" data-id="#= prs_id #" data-date="<?= $key ?>" onclick="VerReservas($(this));"><i class="green check double icon" style="visibility: visible;"></i></div> # } else { #  # } #',
											template: '# if (<?= $key ?>.count > 0) { # <div class="ui basic  # if(loc_re_id != prl_loc_id) { # red looping pulsating transition # } else { # green # } # icon label ModalReserv" data-id="#= prs_id #" data-date="<?= $key ?>" onclick="VerReservas($(this));"><i class="green check double icon" style="visibility: visible;"></i></div> # } else { #  # } #',
											attributes: { style: "text-align: center; padding:0; margin:0;" },
											sortable: false, filterable: false
										},
										
										<?php } ?>
										
									]
									
								},
								
								<?php } ?>*/
								
							],
							dataBound: function (e) {
								UpdateMDL();
								
								$('#ContenedorPrincipalComedor').dimmer('hide');
							}
							
						});
						
						break;
					case 'Reserva':
						
						InputDateTime({ input: $('#CalendarFechaReservas'), type: 'date', formarter: 'DD "de" MMMM"," YYYY', onSelect: function(date, mode){ now = new Date(date); }, setDate: now, onChange: ActualizarReservas, today: true});
						
						function ActualizarReservas(){
							
							let grid = $("#ListadoReserva").data('kendoGrid');
							grid.dataSource.read();
						}
						
						//kendoDropDownList({ input: $("#LocalidadAlmuerzo"), text: "loc_nombre", value: "loc_id", url: "/asistencia/wsg/procesos-listado-reserva/listado-buscar-localidad", change: FuncionReservas , option: '-- Seleccionar Localidad --', label: 'Almuerzo', enable: false });
						//kendoDropDownList({ input: $("#LocalidadCena"), text: "loc_nombre", value: "loc_id", url: "/asistencia/wsg/procesos-listado-reserva/listado-buscar-localidad",change: FuncionReservas, option: '-- Seleccionar Localidad --', label: 'Cena', enable: false });
						
						kendoDropDownList({ input: $("#LocalidadReserva"), text: "loc_nombre", value: "loc_id", url: "/asistencia/wsg/procesos-listado-reserva/listado-buscar-localidad", change: FuncionLocalidadReserva, option: '-- Sin Reserva --', label: 'Localidad', enable: false });
						
						function FuncionLocalidadReserva(e){
							
							if($("#IdReserva").val() != ''){
								
								$('#ModalReserva').dimmer({
									closable: false,
									transition: {
										showMethod   : 'scale',
										showDuration : 0,
										hideMethod   : 'zoom',
										hideDuration : 500,
									}
								}).dimmer('show');
								
								$.ajax({
									method: 'post',
									url: '/asistencia/wsg/procesos-listado-reserva/modificar-localidad-reserva',
									data:{id: $("#ModalReserva #IdReserva").val(), loc: e.sender.selectedIndex}
								}).done(function(jsn){
									
									if(jsn.status == 1){
										
										if(!jsn.delete){
											$.toast({
												position: 'bottom attached',
												newestOnTop: true,
												class: 'error',
												message: jsn.error,
												showProgress: 'bottom',
												classProgress: 'black'
											});
										}
										
									}
										
									if(jsn.status == 2){
										$.toast({
											class: 'success',
											message: jsn.success,
											showProgress: 'bottom',
											classProgress: 'black'
										});
										
									}
									
									BuscarReserva($("#ModalReserva #IdReserva").val());
									
									let grid = $("#Listado"+tabPath).data('kendoGrid');
									grid.dataSource.read();
									
								});
								
							}
							
						
							
						}
						
						$("#EliminarReserva").off('click').click(function(e){
							
							$('#ModalReserva').dimmer({
								closable: false,
								transition: {
									showMethod   : 'scale',
									showDuration : 0,
									hideMethod   : 'zoom',
									hideDuration : 500,
								}
							}).dimmer('show');
							
							$.ajax({
								method: 'post',
								url: '/asistencia/wsg/procesos-listado-reserva/eliminar-reserva',
								data: {id: $("#ModalReserva #IdReserva").val() }
							}).done(function(jsn){
								
								$('#ModalReserva').dimmer('hide');
								
								if(jsn.status == 1){
									$.toast({
										position: 'bottom attached',
										newestOnTop: true,
										class: 'error',
										message: jsn.error,
										showProgress: 'bottom',
										classProgress: 'black'
									});
									
									BuscarReserva($("#ModalReserva #IdReserva").val());
										
								}
									
								if(jsn.status == 2){
									$.toast({
										class: 'success',
										message: jsn.success,
										showProgress: 'bottom',
										classProgress: 'black'
									});
									
									$("#ModalReserva").modal('hide');
										
								}
								
								let grid = $("#ListadoReserva").data('kendoGrid');
								grid.dataSource.read();
								
							});
							
						});
						
						$("#DescuentoReserva input").off('change').change(function() {
							
							if($("#IdReserva").val() != ''){
								
								$('#ModalReserva').dimmer({
									closable: false,
									transition: {
										showMethod   : 'scale',
										showDuration : 0,
										hideMethod   : 'zoom',
										hideDuration : 500,
									}
								}).dimmer('show');
								
								$.ajax({
									method: 'post',
									url: '/asistencia/wsg/procesos-listado-reserva/modificar-descuento-reserva',
									data: {id: $("#ModalReserva #IdReserva").val(), check: $(this).prop('checked')}
								}).done(function(jsn){
									
									if(jsn.status == 1){
										
										if(!jsn.delete){
											$.toast({
												position: 'bottom attached',
												newestOnTop: true,
												class: 'error',
												message: jsn.error,
												showProgress: 'bottom',
												classProgress: 'black'
											});
											
										}else{
											
											let grid = $("#Listado"+tabPath).data('kendoGrid');
											grid.dataSource.read();
											
										}
										
										BuscarReserva($("#ModalReserva #IdReserva").val());	
										
									}
									
									if(jsn.status == 2){
										$.toast({
											class: 'success',
											message: jsn.success,
											showProgress: 'bottom',
											classProgress: 'black'
										});
										
										BuscarReserva($("#ModalReserva #IdReserva").val());
										
									}
									
								});
								
								
							}
							
						});
						
						$("#checkSoloInvitadosReserva input").off('change').change(function(){
							
							let grid = $("#ListadoReserva").data('kendoGrid');
							grid.dataSource.read();
							
						});
						
						TableKendo({
							variable: tabPath,
							input: $("#ListadoReserva"),
							height: "calc(100% - 60px)",
							url: '/asistencia/wsg/procesos-listado-reserva/listado-reservas',
							template: '<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabPath +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>'+
									  '<a class="ui looping pulsating transition green icon label" onclick="ExcelDiarioFormato();"><i class="file excel icon"></i> Excel Procesado</a>',
							parameterMap: function(options){
								let params = JSON.stringify($.makeArray(options));
								
								options = {};
								options.params = params;
								options.reservado = true;
								options.noReservado = false;
								options.inicio = now.getFullYear()+'-'+(now.getMonth() + 1)+ '-'+now.getDate();
								options.final = now.getFullYear()+'-'+(now.getMonth() + 1)+ '-'+now.getDate();
								options.invitado = $("#checkSoloInvitadosReserva input").prop('checked');
								
								return options;
							},
							fields: {
								id: 'prs_id',
								fields: {
									prs_name: { type: 'string', editable: false },
									ema_area: { type: 'enums', editable:false },
									loc_nombre: { type: 'enums', editable: false},
									prs_doi_numero: { type: 'string', editable: false }
								}
							},
							columns: [
								{
									title: "Personal",
									headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Reservas realizadas del dia</div>',
									headerAttributes: { style: "background: white; text-align: center; color: blue;"},
									//sticky: true, stickable: true,
									columns: [
										/*{
											field: "", title: 'Concesionario', width: 200, attributes: { style: " text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Concesionario</div>',
											template: ' # if (_prc_asignado_concesionario.includes("0")) { # <a class="ui grey looping pulsating transition label" onclick="AsignarReserva(#: prs_id #);"><i class="sign in alternate icon"></i> Por Asignar</a> # } else { # <div class="ui violet icon label"><i class="close icon" onclick="RemoverAsignarReserva(#: prs_id #);"></i> Asignado </div> # }#',
											hidden: false, sortable: false, filterable: true
										},*/
										{
											field: "prs_name", title: 'Trabajador', width: 300, attributes:{ style: "white-space:nowrap; overflow: hidden; text-overflow: ellipsis;"}, 
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Nombres</div>',
											hidden: false, sortable: false, filterable: true,
											template: '#= prs_name #  # if (prs_invitado == 1) { # <div class="ui label orange">Invitado</div> # } #'
										},
										{
											field: "prs_doi_numero", title: 'DNI', width: 300, attributes:{ style: "text-align: center;"}, 
											headerAttributes: { style: "text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">DNI</div>',
											hidden: false, sortable: false, filterable: true
										},
										{
											field: "loc_nombre", title: "Localidad", width: 200, headerAttributes: { style: " text-align: center;" },
											headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Localidad</div>', filterable: {ui: listaLocalidadFiltroKendo},
											hidden: true, sortable: false
										},
										{
											field: "etr_descripcion", title: "Tipo Trabajador", width: 200, headerAttributes: { style: " text-align: center;" },
											headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Tipo Trabajador</div>',
											hidden: true, sortable: false, filterable: true
										},
										{
											field: "ema_area", title: "Area", width: 200, headerAttributes: { style: " text-align: center;" },
											headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Area</div>', filterable: {ui: listaAreaFiltroKendo},
											hidden: true, sortable: false
										},
										{
											field: "", title: "Almuerzo", width: 250, attributes: { style: " text-align: left;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Almuerzo</div>',
											template: ' # for (var i = 0; i < _prc_tipo_reserva.split(",").length; i++) { # '+
														' # if (_prc_tipo_reserva.split(",")[i] == 1) { #'+
															'<div class="ui labels">'+
																'# if (_prc_estado.split(",")[i] == "Reservado") { #'+
																	'<a class="ui icon teal label" onclick="AsignarReserva(null,#: _prc_id.split(",")[i] #);"><i class="sign in alternate icon"></i></a>'+
																	'<a class="ui label looping pulsating transition teal" onclick="verReserva(#: _prc_id.split(",")[i] #,'+ "'" +tabPath+"'"+');"> Reservado <div class="detail"><i class="map marker alternate icon"></i>#: _prc_localidad_reserva.split(",")[i] #</div></a>'+
																' # } #'+
																'# if (_prc_estado.split(",")[i] == "Asignado") { #'+
																	'<a class="ui icon violet label" onclick="RemoverAsignarReserva(null,#: _prc_id.split(",")[i] #);"><i class="times icon"></i></a>'+
																	'<a class="ui label violet" onclick="verReserva(#: _prc_id.split(",")[i] #, '+ "'" +tabPath+"'"+');"> Asignado <div class="detail"><i class="map marker alternate icon"></i>#: _prc_localidad_reserva.split(",")[i] #</div></a>'+
																' # } #'+
																'# if (_prc_estado.split(",")[i] == "Atendido") { #'+
																	'<div class="ui icon green label" ><i class="calendar check icon"></i></div>'+
																	'<a class="ui label green" onclick="verReserva(#: _prc_id.split(",")[i] #, '+ "'" +tabPath+"'"+');"> Atendido <div class="detail"><i class="map marker alternate icon"></i>#: _prc_localidad_reserva.split(",")[i] #</div></a>'+
																' # } #'+
																'# if (_prc_estado.split(",")[i] == "NoAtendido") { #'+
																	'<div class="ui icon red label"><i class="exclamation circle icon"></i></div>'+
																	'<a class="ui label red" onclick="verReserva(#: _prc_id.split(",")[i] #, '+ "'" +tabPath+"'"+');"> No Atendido <div class="detail"><i class="map marker alternate icon"></i>#: _prc_localidad_reserva.split(",")[i] #</div></a>'+
																' # } #'+
															'</div>'+
														' # } #'+
													  '# } #',
											hidden: false, sortable: false, filterable: true
										},
										{
											field: "", title: "Cena", width: 250, attributes: { style: " text-align: left;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Cena</div>',
											template: ' # for (var i = 0; i < _prc_tipo_reserva.split(",").length; i++) { # '+
														' # if (_prc_tipo_reserva.split(",")[i] == 2) { #'+
															'<div class="ui labels">'+
																'# if (_prc_estado.split(",")[i] == "Reservado") { #'+
																	'<a class="ui icon teal label" onclick="AsignarReserva(null,#: _prc_id.split(",")[i] #);"><i class="sign in alternate icon"></i></a>'+
																	'<a class="ui label looping pulsating transition teal" onclick="verReserva(#: _prc_id.split(",")[i] #, '+ "'" +tabPath+"'"+');"> Reservado <div class="detail"><i class="map marker alternate icon"></i>#: _prc_localidad_reserva.split(",")[i] #</div></a>'+
																' # } #'+
																'# if (_prc_estado.split(",")[i] == "Asignado") { #'+
																	'<a class="ui icon violet label" onclick="RemoverAsignarReserva(null,#: _prc_id.split(",")[i] #);"><i class="times icon"></i></a>'+
																	'<a class="ui label violet" onclick="verReserva(#: _prc_id.split(",")[i] #, '+ "'" +tabPath+"'"+');"> Asignado <div class="detail"><i class="map marker alternate icon"></i>#: _prc_localidad_reserva.split(",")[i] #</div></a>'+
																' # } #'+
																'# if (_prc_estado.split(",")[i] == "Atendido") { #'+
																	'<div class="ui icon green label"><i class="calendar check icon"></i></div>'+
																	'<a class="ui label green" onclick="verReserva(#: _prc_id.split(",")[i] #, '+ "'" +tabPath+"'"+');"> Atendido <div class="detail"><i class="map marker alternate icon"></i>#: _prc_localidad_reserva.split(",")[i] #</div></a>'+
																' # } #'+
																'# if (_prc_estado.split(",")[i] == "NoAtendido") { #'+
																	'<div class="ui icon red label"><i class="exclamation circle icon"></i></div>'+
																	'<a class="ui label red" onclick="verReserva(#: _prc_id.split(",")[i] #, '+ "'" +tabPath+"'"+');"> No Atendido <div class="detail"><i class="map marker alternate icon"></i>#: _prc_localidad_reserva.split(",")[i] #</div></a>'+
																' # } #'+
															'</div>'+
														' # } #'+
													  '# } #',
											hidden: false, sortable: false, filterable: true
										}
									]
									
								}
							],
							dataBound: function (e) {
								UpdateMDL();
								
								$("#TotalReservasDiarias").text(e.sender.dataSource._total);
								
							}
						});
						
						break;
					case 'Registro':
						
						$("#HistorialReservas").off('click').click(function(e){
							
							ModalAcciones({ title: 'Repetir las mismas ultimas reservas que hiciste?', url: '/asistencia/wsg/procesos-listado-reserva/historial-reserva/', data: { }, kendo: $("#ListadoRegistro")});	
							
						});
						
						$('.ui.rating').rating({
							interactive: (<?= $idUser ?> == 69 || <?= $idUser ?> == 1) ? true : false
						});
						
						$("#btnRegistrarReserva").off('click').click(function(e){
							
							ValidarRegistroReserva();
								
						});
						
						
						$("#CheckboxSinAsistencia input").off('change').change(function(){
							
							$(this).parent().checkbox('set disabled');
							
							let grid = $("#ListadoRegistro").data('kendoGrid');
							grid.setOptions({
								columns: grid.getOptions().columns
							});
							
						});
						
						/*$("#DescuentoAlmuerzo input, #DescuentoCena input").off('change').change(function() {
							
							if($("#IdTrabajador").val() != ''){
								
								$('#ModalRegistroReserva').dimmer({
									closable: false,
									transition: {
										showMethod   : 'scale',
										showDuration : 0,
										hideMethod   : 'zoom',
										hideDuration : 500,
									}
								}).dimmer('show');
								
								CambiarDescuento($("#IdTrabajador").val(), $(this).data('tipo'), $(this));
								
							}
							
						});*/
						
						
						
						InputDateTime({ input: $('#CalendarReserva'), type: 'date', formarter: 'DD "de" MMMM"," YYYY', onChange: function(date, text, mode){ $('#ModalRegistroReserva').dimmer({ closable: false,transition: {showMethod   : 'scale',showDuration : 0,hideMethod   : 'zoom',hideDuration : 500}}).dimmer('show'); SeleccionarTrabajador($("#IdTrabajador").val(), date.getFullYear()+'-'+(date.getMonth() + 1)+ '-'+date.getDate()); } , setDate: new Date(), minDate: new Date() , today: true });
						
						//kendoDropDownList({ input: $("#LocalidadAlmuerzo"), text: "loc_nombre", value: "loc_id", url: "/asistencia/wsg/procesos-listado-reserva/listado-buscar-localidad", change: FuncionReservas , option: '-- Sin Reserva --', label: 'Almuerzo' });
						//kendoDropDownList({ input: $("#LocalidadCena"), text: "loc_nombre", value: "loc_id", url: "/asistencia/wsg/procesos-listado-reserva/listado-buscar-localidad",change: FuncionReservas, option: '-- Sin Reserva --', label: 'Cena' });
						
						kendoDropDownList({ input: $("#ListadoLocalidad"), text: "loc_nombre", value: "loc_id", url: "/asistencia/wsg/procesos-listado-reserva/listado-localidad" , option: '-- Seleccione Localidad --', label: 'Localidad Reserva' });
						kendoDropDownList({ input: $("#ListadoTipo"), text: "type_nombre", value: "type_id", url: "/asistencia/wsg/procesos-listado-reserva/listado-tipo", option: '-- Seleccione Tipo --', label: 'Tipo Reserva' });
						
						function FuncionReservas(e){
							
							if($("#IdTrabajador").val() != ''){
								
								$('#ModalRegistroReserva').dimmer({
									closable: false,
									transition: {
										showMethod   : 'scale',
										showDuration : 0,
										hideMethod   : 'zoom',
										hideDuration : 500,
									}
								}).dimmer('show');
								
								CambiarReserva($("#IdTrabajador").val(), $(this.element[0]).data('tipo'), e.sender.selectedIndex, tabPath, $('#CalendarReserva').calendar('get date'));
								
							}
							
						}
						
						TableKendo({
							variable: tabPath,
							input: $("#ListadoRegistro"),
							height: "calc(100% - 49px)",
							url: '/asistencia/wsg/procesos-listado-reserva/listado-reservas',
							//template: '<button class="ui looping pulsating transition green right labeled icon button" onclick="ExcelKendoGrid('+ "'"+tabPath +"'" + ');"><i class="file excel outline icon"></i>Excel Listado</button>',
							parameterMap: function(options){
								let params = JSON.stringify($.makeArray(options));
								
								options = {};
								options.params = params;
								options.asistencia = $("#CheckboxSinAsistencia input").prop('checked');
								
								
								return options;
							},
							fields: {
								id: 'prs_id',
								fields: {
									prs_name: { type: 'string', editable: false },
									ema_area: { type: 'enums', editable:false },
									loc_nombre: { type: 'enums', editable: false},
									prs_doi_numero: { type: 'string', editable: false }
								}
							},
							columns: [
								{
									title: "Personal",
									headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Trabajadores</div>',
									headerAttributes: { style: "background: white; text-align: center; color: blue;"},
									//sticky: true, stickable: true,
									columns: [
										{
											field: "", title: 'Asistencia', width: 200, attributes:{ style: " text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Asistencia</div>',
											template: '<i class="user outline big # if (prs_ingreso == 1) { # green # } else { # grey # } # icon" style="visibility: visible;"></i>',
											hidden: false, sortable: false, filterable: true
										},
										{
											field: "prs_name", title: 'Trabajador', width: 300, attributes:{ style: "white-space:nowrap; overflow: hidden; text-overflow: ellipsis;"}, 
											headerAttributes: { style: "text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Nombres</div>',
											hidden: false, sortable: false, filterable: true
										},
										{
											field: "prs_doi_numero", title: 'DNI', width: 300, attributes:{ style: "text-align: center;"}, 
											headerAttributes: { style: "text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">DNI</div>',
											hidden: false, sortable: false, filterable: true
										},
										{
											field: "loc_nombre", title: "Localidad", width: 200, attributes:{ style: "text-align: center;"},  headerAttributes: { style: "text-align: center;" },
											headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Localidad</div>', filterable: {ui: listaLocalidadFiltroKendo},
											hidden: false, sortable: false
										},
										{
											field: "etr_descripcion", title: "Tipo Trabajador", width: 200, attributes:{ style: "text-align: center;"}, headerAttributes: { style: " text-align: center;" },
											headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Tipo Trabajador</div>',
											hidden: true, sortable: false, filterable: true
										},
										{
											field: "ema_area", title: "Area", width: 200, attributes:{ style: "text-align: center;"}, headerAttributes: { style: "text-align: center;" },
											headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Area</div>', filterable: {ui: listaAreaFiltroKendo},
											hidden: true, sortable: false
										}
									]
									
								},
								{
									title: "Reservas",
									headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Reservas</div>',
									headerAttributes: { style: "background: white; text-align: center; color: blue;"},
									columns: [
										{
											field: "", title: "Cantidad", width: 200, attributes:{ style: "text-align: center;"}, headerAttributes: { style: "text-align: center;" },
											headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Cantidad</div>',
											template: '<div class="ui mini statistic"><div class="value"><i class="utensils icon"></i> #= _count #</div><div class="label">Reservas</div></div>',
											hidden: false, sortable: false, filterable: false
										},
										/*{
											field: "", title: "Almuerzo", width: 200, attributes:{ style: "text-align: center;"}, headerAttributes: { style: "text-align: center;" },
											headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Almuerzo</div>',
											template: ' # if (_prc_tipo_reserva && _prc_tipo_reserva.includes("1")) { # '+
															'# for (var i = 0; i < _prc_tipo_reserva.split(",").length; i++) { #'+
																' # if (_prc_tipo_reserva.split(",")[i] == 1) { #'+
																	'<div class="ui icon label # if (_prc_estado.split(",")[i] == "Asignado") { #  violet"> # } else { # teal" onclick="CambiarReserva(#: prs_id #, 1, 0, '+ "'"+tabPath +"'" + ');" ><i class="close icon"></i> # } #   Almuerzo </div>'+
																'# } #'+
															'# } #'+
													  '# } else { # <a class="ui grey icon label" onclick="CambiarReserva(#: prs_id #, 1, #: prl_loc_id #, '+ "'"+tabPath +"'" + ');"><i class="add disabled small icon"></i> Almuerzo </a> # } #',
											hidden: false, sortable: false, filterable: false
										},
										{
											field: "", title: "Cena", width: 200, attributes:{ style: "text-align: center;"}, headerAttributes: { style: "text-align: center;" },
											headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Cena</div>',
											template: ' # if (_prc_tipo_reserva && _prc_tipo_reserva.includes("2")) { # '+
															'# for (var i = 0; i < _prc_tipo_reserva.split(",").length; i++) { #'+
																' # if (_prc_tipo_reserva.split(",")[i] == 2) { #'+
																	'<div class="ui icon label # if (_prc_estado.split(",")[i] == "Asignado") { #  violet"> # } else { # teal" onclick="CambiarReserva(#: prs_id #, 2, 0, '+ "'"+tabPath +"'" + ');" ><i class="close icon"></i> # } #   Cena </div>'+
																'# } #'+
															'# } #'+
													  '# } else { # <a class="ui grey icon label" onclick="CambiarReserva(#: prs_id #, 2, #: prl_loc_id #, '+ "'"+tabPath +"'" + ');"><i class="add disabled small icon"></i> Cena </a> # } #',
											hidden: false, sortable: false, filterable: false
										},*/
										{
											field: "", title: "", width: 200, attributes:{ style: "text-align: center;"}, headerAttributes: { style: "text-align: center;" },
											headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Ajustes</div>',
											template: '<a class="ui blue icon label" onclick="AjustesReserva(#: prs_id #,'+ "'" +tabPath+"'"+');"><i class="edit outline icon"></i></a>'+
													  '<a class="ui olive icon label" onclick="ReservasProgramadas(#: prs_id #,'+ "'" +'#: prs_name #'+"'"+');"><i class="calendar alternate outline icon"></i></a>',
											hidden: false, sortable: false, filterable: false
										}
									
									]
								}
							],
							dataBound: function (e) {
								UpdateMDL();
								
								$("#CheckboxSinAsistencia").checkbox('set enabled');
								
								$("#TotalTrabajadores").text(e.sender.dataSource._total);
							}
						});
						
						break;
					case 'Invitado':
						
						ValidacionNumerico({ input: $("#ModalRegistroInvitado input[name='prs_doi_numero']"), max: 12});
						ValidacionTexto({ input: $("#ModalRegistroInvitado input[name='prs_nombres']"), max: 50 });
						ValidacionTexto({ input: $("#ModalRegistroInvitado input[name='prs_apellido_paterno']"), max: 50 });
						ValidacionTexto({ input: $("#ModalRegistroInvitado input[name='prs_apellido_materno']"), max: 50});
						
						$("#DescuentoAlmuerzo input, #DescuentoCena input").off('change').change(function() {
							
							if($("#IdTrabajador").val() != ''){
								
								$('#ModalRegistroReserva').dimmer({
									closable: false,
									transition: {
										showMethod   : 'scale',
										showDuration : 0,
										hideMethod   : 'zoom',
										hideDuration : 500,
									}
								}).dimmer('show');
								
								CambiarDescuento($("#IdTrabajador").val(), $(this).data('tipo'), $(this));
								
							}
							
						});
						
						$('#searchInvitado').on('input', function(e) {
							
							if($(this).val().length == 8 || $(this).val().length == 12) {
								
								EditarInvitado($(this).val(), true);
								
							}
							
						});
						
						$('.ui.rating').rating({
							interactive: (<?= $idUser ?> == 69 || <?= $idUser ?> == 1) ? true : false
						});
						
						$("#btnRegistrarReserva").off('click').click(function(e){
							
							ValidarRegistroReserva();
								
						});
						
						InputDateTime({ input: $('#CalendarReserva'), type: 'date', formarter: 'DD "de" MMMM"," YYYY', onChange: function(date, text, mode){ $('#ModalRegistroReserva').dimmer({ closable: false,transition: {showMethod   : 'scale',showDuration : 0,hideMethod   : 'zoom',hideDuration : 500}}).dimmer('show'); SeleccionarTrabajador($("#IdTrabajador").val(), date.getFullYear()+'-'+(date.getMonth() + 1)+ '-'+date.getDate()); } , setDate: new Date(), minDate: new Date() , today: true });
						
						//kendoDropDownList({ input: $("#LocalidadAlmuerzo"), text: "loc_nombre", value: "loc_id", url: "/asistencia/wsg/procesos-listado-reserva/listado-buscar-localidad", change: FuncionReservas , option: '-- Seleccionar Localidad --', label: 'Almuerzo' });
						//kendoDropDownList({ input: $("#LocalidadCena"), text: "loc_nombre", value: "loc_id", url: "/asistencia/wsg/procesos-listado-reserva/listado-buscar-localidad",change: FuncionReservas, option: '-- Seleccionar Localidad --', label: 'Cena' });
						kendoDropDownList({ input: $("#ListadoLocalidad"), text: "loc_nombre", value: "loc_id", url: "/asistencia/wsg/procesos-listado-reserva/listado-localidad" , option: '-- Seleccione Localidad --', label: 'Localidad Reserva' });
						kendoDropDownList({ input: $("#ListadoTipo"), text: "type_nombre", value: "type_id", url: "/asistencia/wsg/procesos-listado-reserva/listado-tipo", option: '-- Seleccione Tipo --', label: 'Tipo Reserva' });
						
						kendoDropDownList({ input: $("#ListadoArea"), text: "ema_area", value: "ema_cod_interno", url: "/asistencia/wsg/procesos-listado-reserva/listado-buscar-area" , option: '-- Area Visitada --', label: 'Area Visitada' });
						
						function FuncionReservas(e){
							
							if($("#IdTrabajador").val() != ''){
								
								$('#ModalRegistroReserva').dimmer({
									closable: false,
									transition: {
										showMethod   : 'scale',
										showDuration : 0,
										hideMethod   : 'zoom',
										hideDuration : 500,
									}
								}).dimmer('show');
								
								CambiarReserva($("#IdTrabajador").val(), $(this.element[0]).data('tipo'), e.sender.selectedIndex, tabPath, $('#CalendarReserva').calendar('get date'));
								
							}
							
						}
						
						TableKendo({
							variable: tabPath,
							input: $("#ListadoInvitado"),
							height: "calc(100% - 47px)",
							url: '/asistencia/wsg/procesos-listado-reserva/listado-reservas',
							template: '<a class="ui looping pulsating transition teal icon label" onclick="ModalInvitado();"><i class="plus icon"></i> Nuevo Invitado</a>',
							//template: '<button class="ui looping pulsating transition green right labeled icon button" onclick="ExcelKendoGrid('+ "'"+tabPath +"'" + ');"><i class="file excel outline icon"></i>Excel Listado</button>',
							parameterMap: function(options){
								let params = JSON.stringify($.makeArray(options));
								
								options = {};
								options.params = params;
								options.invitado = true;
								
								return options;
							},
							fields: {
								id: 'prs_id',
								fields: {
									prs_name: { type: 'string', editable: false },
									ema_area: { type: "enums", editable:false },
									loc_nombre: { type: "enums", editable: false},
								}
							},
							columns: [
								{
									title: "Personal",
									headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Invitados</div>',
									headerAttributes: { style: "background: white; text-align: center; color: blue;"},
									//sticky: true, stickable: true,
									columns: [
										/*{ 
											field: "", title: '',width: 150, attributes:{ style: " text-align: center;" },
											headerAttributes: { style: "text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
											template: '<div class="ui teal fitted toggle checkbox" onchange="CambiarEstadoInvitado($(this),#= prs_id #,'+"'"+tabPath+"'"+');"><input type="checkbox" # if (prs_estado == 1) { # checked # } # ><label></label></div>',
											hidden: false, sortable: false, filterable: false
										},*/
										{
											field: "", title: '', width: 100, attributes:{ style: " text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Editar</div>',
											template: '<a class="ui violet icon label" onclick="EditarInvitado(#: prs_id #);"><i class="edit outline icon"></i></a>',
											hidden: false, sortable: false, filterable: true
										},
										{
											field: "prs_name", title: 'Trabajador', width: 300, attributes:{ style: "white-space:nowrap; overflow: hidden; text-overflow: ellipsis;"}, 
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Nombres</div>',
											hidden: false, sortable: false, filterable: true
										},
										{
											field: "prs_doi_numero", title: 'DNI', width: 300, attributes:{ style: " text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">DNI / Carnet Extranjeria</div>',
											hidden: false, sortable: false, filterable: true
										}
										
									]
									
								},
								{
									title: "Reservas",
									headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Reservas</div>',
									headerAttributes: { style: "background: white; text-align: center; color: blue;"},
									columns: [
										{
											field: "", title: "Cantidad", width: 200, attributes:{ style: "text-align: center;"}, headerAttributes: { style: "text-align: center;" },
											headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Cantidad</div>',
											template: '<div class="ui mini statistic"><div class="value"><i class="utensils icon"></i> #= _count #</div><div class="label">Reservas</div></div>',
											hidden: false, sortable: false, filterable: false
										},
										/*{
											field: "", title: "Almuerzo", width: 200, attributes:{ style: "text-align: center;"}, headerAttributes: { style: "text-align: center;" },
											headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Almuerzo</div>',
											template: ' # if (_prc_tipo_reserva && _prc_tipo_reserva.includes("1")) { # '+
															'# for (var i = 0; i < _prc_tipo_reserva.split(",").length; i++) { #'+
																' # if (_prc_tipo_reserva.split(",")[i] == 1) { #'+
																	'<div class="ui icon label # if (_prc_estado.split(",")[i] == "Asignado") { #  violet"> # } else { # teal"> # } #   Almuerzo </div>'+
																'# } #'+
															'# } #'+
													  '# } else { # <a class="ui grey icon label"> Almuerzo </a> # } #',
											hidden: false, sortable: false, filterable: false
										},
										{
											field: "", title: "Cena", width: 200, attributes:{ style: "text-align: center;"}, headerAttributes: { style: "text-align: center;" },
											headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Cena</div>',
											template: ' # if (_prc_tipo_reserva && _prc_tipo_reserva.includes("2")) { # '+
															'# for (var i = 0; i < _prc_tipo_reserva.split(",").length; i++) { #'+
																' # if (_prc_tipo_reserva.split(",")[i] == 2) { #'+
																	'<div class="ui icon label # if (_prc_estado.split(",")[i] == "Asignado") { #  violet"> # } else { # teal" > # } #   Cena </div>'+
																'# } #'+
															'# } #'+
													  '# } else { # <a class="ui grey icon label"> Cena </a> # } #',
											hidden: false, sortable: false, filterable: false
										},*/
										{
											field: "", title: "", width: 200, attributes:{ style: "text-align: center;"}, headerAttributes: { style: "text-align: center;" },
											headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Ajustes</div>',
											template: '<a class="ui blue icon label" onclick="AjustesReserva(#: prs_id #,'+ "'" +tabPath+"'"+');"><i class="edit outline icon"></i></a>'+
													  '<a class="ui olive icon label" onclick="ReservasProgramadas(#: prs_id #,'+ "'" +'#: prs_name #'+"'"+');"><i class="calendar alternate outline icon"></i></a>',
											hidden: false, sortable: false, filterable: false
										},
									
									]
								
								}
							],
							dataBound: function (e) {
								UpdateMDL();
								
								$("#TotalInvitados").text(e.sender.dataSource._total);
							}
						});
						break;
					case 'Concesionario':

						InputDateTime({ input: $('#time_inicio_empleado'), type: 'time', endCalendar: $('#time_final_empleado') });
						InputDateTime({ input: $('#time_final_empleado'), type: 'time', startCalendar: $('#time_inicio_empleado') });
				
						InputDateTime({ input: $('#time_inicio_obrero'), type: 'time', endCalendar: $('#time_final_obrero') });
						InputDateTime({ input: $('#time_final_obrero'), type: 'time', startCalendar: $('#time_inicio_obrero') });
						
						ValidacionTexto({ input: $("#ModalRegistroConcesionario input[name='prscn_nombre']"), max: 50 });
						ValidacionNumerico({ input: $("#ModalRegistroConcesionario input[name='prscn_dni']"), max: 12 });
						ValidacionNumerico({ input: $("#ModalRegistroConcesionario input[name='prscn_cuenta']"), max: 20 });
						
						TableKendo({
							variable: tabPath,
							input: $("#ListadoConcesionario"),
							height: "calc(100% - 47px)",
							url: '/asistencia/wsg/procesos-listado-reserva/listado-concesionario',
							template: '<a class="ui looping pulsating transition teal icon label" onclick="ModalConcesionario();"><i class="plus icon"></i> Nuevo Concesionario</a>',
							//template: '<button class="ui looping pulsating transition green right labeled icon button" onclick="ExcelKendoGrid('+ "'"+tabPath +"'" + ');"><i class="file excel outline icon"></i>Excel Listado</button>',
							parameterMap: function(options){
								let params = JSON.stringify($.makeArray(options));
								
								options = {};
								options.params = params;
								
								return options;
							},
							fields: {
								id: 'prscn_id',
								fields: {
									prscn_nombre: { type: 'string', editable: false },
									prscn_dni: { type: "number", editable:false },
									prscn_cuenta: { type: "number", editable: false},
									loc_nombre: { type: 'enums', editable: false },
									prscn_precio_almuerzo_empleado: { type: 'number', editable: false },
									prscn_precio_cena_empleado: { type: 'number', editable: false },
									prscn_precio_almuerzo_obrero: { type: 'number', editable: false },
									prscn_precio_cena_obrero: { type: 'number', editable: false },
								}
							},
							columns: [
								{
									title: "",
									headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Concesionarios</div>',
									headerAttributes: { style: "background: white; text-align: center; color: blue;"},
									//sticky: true, stickable: true,
									columns: [
										{ 
											field: "", title: '',width: 100, attributes:{ style: " text-align: center;" },
											headerAttributes: { style: "text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
											template: '<div class="ui teal fitted toggle checkbox" onchange="CambiarEstadoConcesionario($(this),#= prscn_id #,'+"'"+tabPath+"'"+');"><input type="checkbox" # if (prscn_estado == 1) { # checked # } # ><label></label></div>',
											hidden: false, sortable: false, filterable: false
										},
										{
											field: "", title: '', width: 100, attributes:{ style: " text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Editar</div>',
											template: '<a class="ui violet icon label" onclick="EditarConcesionario(#: prscn_id #);"><i class="edit outline icon"></i></a>',
											hidden: false, sortable: false, filterable: false
										},
										{
											field: "prscn_nombre", title: 'Concesionario', width: 200, attributes:{ style: " text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Concesionario</div>',
											hidden: false, sortable: false, filterable: true
										},
										{
											field: "prscn_dni", title: 'DNI', width: 150, attributes:{ style: " text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">DNI</div>',
											hidden: false, sortable: false, filterable: true
										},
										{
											field: "prscn_cuenta", title: 'Cuenta', width: 300, attributes:{ style: " text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">N° Cuenta</div>',
											hidden: true, sortable: false, filterable: true
										},
										{
											field: "loc_nombre", title: 'Localidad', width: 150, attributes:{ style: " text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Localidad</div>',
											hidden: false, sortable: false, filterable: {ui: listaLocalidadFiltroKendo}
										}
									]
									
								},
								{
									title: "",
									headerTemplate: '<div class="ui fluid grey top attached label" style="height: 100%;">Precios Empleado</div>',
									headerAttributes: { style: "background: white; text-align: center; color: blue;"},
									columns: [
										{
											field: "prscn_precio_almuerzo_empleado", title: 'Precio Almuerzo', width: 200, attributes:{ style: " text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Precio Almuerzo</div>',
											hidden: false, sortable: false, filterable: false, format: "{0:c2}"
										},
										{
											field: "prscn_precio_cena_empleado", title: 'Precio Cena', width: 200, attributes:{ style: " text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Precio Cena</div>',
											hidden: false, sortable: false, filterable: false, format: "{0:c2}"
										},
									]
								},
								{
									title: "",
									headerTemplate: '<div class="ui fluid grey top attached label" style="height: 100%;">Precios Obrero</div>',
									headerAttributes: { style: "background: white; text-align: center; color: blue;"},
									columns: [
										{
											field: "prscn_precio_almuerzo_obrero", title: 'Precio Almuerzo Obrero', width: 200, attributes:{ style: " text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Precio Almuerzo</div>',
											hidden: false, sortable: false, filterable: false, format: "{0:c2}"
										},
										{
											field: "prscn_precio_cena_obrero", title: 'Precio Cena Obrero', width: 200, attributes:{ style: " text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Precio Cena</div>',
											hidden: false, sortable: false, filterable: false, format: "{0:c2}"
										}
									]
								}
							],
							dataBound: function (e) {
								UpdateMDL();
								
								$("#TotalConcesionarios").text(e.sender.dataSource._total);
							}
						});
						
						break;
					case 'Reporte':
						
						let semanaSeleccionado2 = [];
						
						InputDateTime({ input: $('#CalendarSemanas'), type: 'date', formarter: 'DD "de" MMMM"," YYYY' , onChange: SeleccionarSemana2, eventDates: semanaSeleccionado2 , today: true});
						
						//SeleccionarSemana(new Date());
						
						function SeleccionarSemana2(date, text, mode){
							
							let _date = new Date(date);
							
							semanaSeleccionado2 = [];
							
							let DiasSemana = obtenerRangoSemana(date);
							
							DiasSemana.forEach(function(Dia) {
								
								semanaSeleccionado2.push(	{
									date: new Date(Dia),
									message: 'Semana Seleccionada',
									class: 'inverted blue ui segment raised',   // cellclass
									variation: 'blue'         // tooltip variation
								});
									
							});
							
							$('#CalendarSemanas').calendar('setting', 'eventDates', semanaSeleccionado2);
							$('#CalendarSemanas').calendar('set date', _date, false, false);
				
						}
						
						TableKendo({
							variable: tabPath,
							input: $("#ListadoReporte"),
							height: "calc(100% - 60px)",
							url: '/asistencia/wsg/procesos-listado-reserva/listado-reporte',
							//template: '<a class="ui looping pulsating transition teal icon label" onclick=""><i class="plus icon"></i> Nuevo Concesionario</a>',
							//template: '<button class="ui looping pulsating transition green right labeled icon button" onclick="ExcelKendoGrid('+ "'"+tabPath +"'" + ');"><i class="file excel outline icon"></i>Excel Listado</button>',
							parameterMap: function(options){
								let params = JSON.stringify($.makeArray(options));
								
								options = {};
								options.params = params;
								
								return options;
							},
							fields: {
								id: 'per_res_com_rep_id',
								fields: {
									per_res_com_rep_estado: { type: 'enums', editable: false },
									per_res_com_rep_id: { type: 'number', editable: false },
									prs_nombres: { type: 'string', editable: false },
									loc_nombre: { type: 'enums', editable: false },
									emp_nombre: { type: 'enums', editable: false },
									per_res_com_rep_tipo_rango: { type: 'enums', editable: false },
									per_res_com_rep_titulo: { type: 'string', editable: false }
								}
							},
							columns: [
								{
									title: "",
									headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Reportes</div>',
									headerAttributes: { style: "background: white; text-align: center; color: blue;"},
									//sticky: true, stickable: true,
									columns: [
										{
											field: "per_res_com_rep_estado", title: 'Archivo Estado', width: 200, attributes:{ style: "text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Archivo Estado</div>',
											template: '# if(per_res_com_rep_estado == "Registrado"){ #'+
														'<div class="ui basic icon label">#= per_res_com_rep_estado #</div>'+
													  '# } #'+
													  '# if(per_res_com_rep_estado == "Ingresado"){ #'+
														'<div class="ui teal icon label">#= per_res_com_rep_estado #</div>'+
													  '# } #'+
													  '# if(per_res_com_rep_estado == "Aprobado"){ #'+
														'<div class="ui blue icon label">#= per_res_com_rep_estado #</div>'+
													  '# } #'+
													  '# if(per_res_com_rep_estado == "Desaprobado"){ #'+
														'<div class="ui red icon label">#= per_res_com_rep_estado #</div>'+
													  '# } #'+
													  '# if(per_res_com_rep_estado == "Eliminado"){ #'+
														'<div class="ui orange icon label">#= per_res_com_rep_estado #</div>'+
													  '# } #',
											hidden: false, sortable: false,
											filterable:{
												ui: function(element){
													element.kendoDropDownList({
														dataSource: [{ value: "Registrado", text: "Registrado" }, { value: "Ingresado", text: "Ingresado" }, { value: "Aprobado", text: "Aprobado" }, { value: "Desaprobado", text: "Desaprobado" }, { value: "Eliminado", text: "Eliminado" }],
														optionLabel: "--Select--",
														dataTextField: "text",
														dataValueField: "value"
													});
												}
											},
										},
										{
											field: "per_res_com_rep_id", title: 'ID', width: 150, attributes:{ style: "text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">ID</div>',
											hidden: true, sortable: false, filterable: false
										},
										{
											field: "prs_nombres", title: 'Supervisor', width: 200, attributes:{ style: "text-align: center; white-space:nowrap; overflow: hidden; text-overflow: ellipsis;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Supervisor</div>',
											hidden: false, sortable: false, filterable: false
										},
										{
											field: "loc_nombre", title: 'Localidad', width: 150, attributes:{ style: "text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Localidad</div>',
											hidden: false, sortable: false, filterable: {ui: listaLocalidadFiltroKendo}
										},
										{
											field: "emp_nombre", title: 'Empresa', width: 200, attributes:{ style: "text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Empresa</div>',
											hidden: true, sortable: false, filterable: false
										},
										{
											field: "per_res_com_rep_tipo_rango", title: 'Rango', width: 200, attributes:{ style: "text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Rango</div>',
											hidden: false, sortable: false, 
											filterable:{
												ui: function(element){
													element.kendoDropDownList({
														dataSource: [{ value: "Diario", text: "Diario" }, { value: "Semanal", text: "Semanal" }, { value: "Rango", text: "Rango" }, { value: "Mensual", text: "Mensual" }, { value: "Anual", text: "Anual" }],
														optionLabel: "--Select--",
														dataTextField: "text",
														dataValueField: "value"
													});
												}
											},
										},
										{
											field: "per_res_com_rep_fecha_inicial", title: 'Fecha Inicial', width: 200, attributes:{ style: "text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Fecha Inicial</div>',
											hidden: false, sortable: false, filterable: false
										},
										{
											field: "per_res_com_rep_fecha_final", title: 'Fecha Final', width: 200, attributes:{ style: "text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Fecha Final</div>',
											hidden: false, sortable: false, filterable: false
										},
										{
											field: "per_res_com_rep_titulo", title: 'Reporte', width: 200, attributes:{ style: "white-space:nowrap; overflow: hidden; text-overflow: ellipsis; text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Titulo Reporte</div>',
											hidden: false, sortable: false, filterable: false
										},
										{
											field: "per_res_com_rep_nombre", title: 'Archivo Reporte', width: 200, attributes:{ style: "text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Archivo Reporte</div>',
											template: '<a class="ui basic violet icon label disabled" data-content="Ver Listado Reporte" data-variation="violet small" data-position="left center" ><i class="eye icon"></i></a>'+
													  '<a class="ui basic green  icon label" data-content="Descargar Reporte Excel" data-variation="green small" data-position="left center" onclick="DescargarExcelProcesado('+"'"+'#= per_res_com_rep_url #'+"'"+','+"'"+'#= per_res_com_rep_nombre #'+"'"+');"><i class="cloud download alternate icon"></i></a>',
											hidden: false, sortable: false, filterable: false
										},
										{
											field: "", title: "", width: 200, attributes:{ style: "text-align: center;"}, headerAttributes: { style: "text-align: center;" },
											headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;"></div>',
											template: '# if(per_res_com_rep_estado == "Registrado"){ #'+
														'<a class="ui teal basic label icon" data-content="Ingresar Reporte" data-variation="teal small" data-position="left center" onclick="IngresarExcelProcesado(#= per_res_com_rep_id #);"><i class="sign in alternate icon"></i> </a>'+
														'# } #'+
													  '# if(per_res_com_rep_estado == "Ingresado"){ #'+
														'<a class="ui blue basic label icon" data-content="Aprobar Reporte" data-variation="blue small" data-position="left center" onclick="AprobarExcelProcesado(#= per_res_com_rep_id #);"><i class="check icon"></i></a>'+
														'<a class="ui red basic label icon" data-content="Desaprobar Reporte" data-variation="red small" data-position="left center" onclick="DesaprobarExcelProcesado(#= per_res_com_rep_id #);"><i class="times icon"></i></a>'+
													  '# } #'+
													'<a class="ui orange basic label icon" data-content="Eliminar Reporte" data-variation="orange small" data-position="left center" onclick="EliminarExcelProcesado(#= per_res_com_rep_id #);"><i class="trash icon"></i></a>',
											hidden: false, sortable: false, filterable: false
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
					case 'Horario':
						
						TableKendo({
							variable: 'HorarioSupervisor',
							input: $("#ListadoHorarioSupervisor"),
							height: "calc(100%)",
							url: '/asistencia/wsg/procesos-listado-reserva/listado-supervisores',
							parameterMap: function(options){
								
								let params = JSON.stringify($.makeArray(options));
								
								options = {};
								options.params = params;
								//options.entorno = true;
								options.permiso = 2;
								options.modulo = 20;
								
								return options;
							},
							fields: {
								id: 'prs_id',
								fields: {
								}
								
							},
							columns: [
								{
									title: "Supervisores",
									headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Supervisores</div>',
									headerAttributes: { style: "background: white; text-align: center; color: blue;"},
									//sticky: true, stickable: true,
									columns: [
										{
											field: "usu_usuario", width: 300, hidden: false, sortable: false, filterable: true, attributes:{ style: "white-space:nowrap; overflow: hidden; text-overflow: ellipsis;"}, 
											headerAttributes: { style: " text-align: center;" },title: 'Usuario', headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Usuario</div>'
											
										},
										{
											field: "uelmp_permiso", width: 200, hidden: false, sortable: false, filterable: true, attributes:{ style: "text-align: center;" }, 
											headerAttributes: { style: "text-align: center;" },title: 'Permiso', headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Permiso</div>'
											
										},
										{
											field: "", title: "Horario Almuerzo", width: 200, hidden: true, sortable: false, filterable: true, headerAttributes: { style: " text-align: center;" }, filterable: {ui: listaAreaFiltroKendo},
											headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Horario Almuerzo</div>'
										},
										{
											field: "", title: "Horario Cena", 
											minResizableWidth: '150px', width: 150, hidden: true, sortable: false, filterable: true, headerAttributes: { style: " text-align: center;" }, filterable: {ui: listaLocalidadFiltroKendo}, 
											headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Horario Cena</div>'
										}
									]
									
								}
								
							],
							dataBound: function (e) {
								UpdateMDL();
								
								
							}
							
						});
						
						TableKendo({
							variable: 'HorarioConcesionario',
							input: $("#ListadoHorarioConcesionario"),
							height: "calc(100%)",
							url: '/asistencia/wsg/procesos-listado-reserva/listado-concesionario',
							parameterMap: function(options){
								
								let params = JSON.stringify($.makeArray(options));
								
								options = {};
								options.params = params;
								
								return options;
							},
							fields: {
								id: 'prscn_id',
								fields: {
									prscn_nombre: { type: 'string', editable: false },
									prscn_dni: { type: "number", editable:false },
									prscn_cuenta: { type: "number", editable: false},
									loc_nombre: { type: 'enums', editable: false },
									prscn_precio_cena: { type: 'number', editable: false },
									prscn_precio_almuerzo: { type: 'number', editable: false }
								}
							},
							columns: [
								{
									title: "",
									headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Concesionarios</div>',
									headerAttributes: { style: "background: white; text-align: center; color: blue;"},
									//sticky: true, stickable: true,
									columns: [
										{
											field: "prscn_nombre", title: 'Concesionario', width: 300, attributes:{ style: " text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Concesionario</div>',
											hidden: false, sortable: false, filterable: true
										},
										{
											field: "prscn_dni", title: 'DNI', width: 300, attributes:{ style: " text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">DNI</div>',
											hidden: false, sortable: false, filterable: true
										},
										{
											field: "loc_nombre", title: 'Localidad', width: 300, attributes:{ style: " text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Localidad</div>',
											hidden: false, sortable: false, filterable: {ui: listaLocalidadFiltroKendo}
										}
									]
									
								}
								
							],
							dataBound: function (e) {
								UpdateMDL();
								
								
							}
							
						});
						
						break;
				}
			}
			/*onLoad: function(tabPath, parameterArray, historyEvent){
				
				let grid = $("#Listado"+tabPath).data('kendoGrid');
				grid.dataSource.read();
			}*/
		});
		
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
    
    //--------- Reservas ---------//
    
	function VerReservas(this_){ // Todas las reservas del dia
		let loading = $('#ContenedorPrincipalComedor').dimmer({
			closable: false,
			displayLoader: true,
			loaderVariation: 'slow blue medium elastic',
			loaderText: 'Cargando...'
		}).dimmer('show');
		
		let reservas = new kendo.data.DataSource({
			transport: {
				read: {
					url: '/asistencia/wsg/procesos-listado-reserva/listado-reservas-programadas',
					dataType: 'jsonp',
					type: 'post'
				},
				parameterMap: function (options) {
					
					options.persona = this_.attr('data-id');
					options.fecha = this_.attr('data-date');
					
					return options;
				}
			},
			schema: {
				data: 'data',
				total: 'count',
			},
			requestStart: function(e) {
				
			}
			
		});
		
		reservas.fetch(function(){
			
			console.log(reservas.total());
			if(reservas.total() == 0){
				
				this_.remove();
				
				$.toast({
					class: 'error',
					message: 'Sin Reservas',
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
				loading.dimmer('hide');
				
				return false;
			}
			
			$("#ModalReservas .ListaReserva").empty();	      			
			
			$.each(reservas.data(), function(index, value){
				$("#ModalReservas .FechaReserva").text('Reserva(s) del dia - '+value.prc_fecha_created_fecha);
				$("#ModalReservas .DetalleReserva").text('Lista de reservas de la persona '+ value.prs_name);
				$("#ModalReservas .ListaReserva").append('<div class="item"> <div class="content"><a class="header"><small>Reserva N° '+ (index + 1) +' realizado por: '+value.prs_name_encargado+'</small></a><div class="meta"><span class="cinema">'+ value.prc_tipo_reserva +'</span></div><div class="description"><div class="ui relaxed divided list"><div class="item"><div class="right floated content"><div class="ui teal label right ">'+value.loc_nombre_registro+'</div></div><i class="save icon"></i><div class="content"><a class="header">registro de la reserva</a><div class="description">Hora: '+value.prc_fecha_created_+'</div></div></div><div class="item"><div class="ui teal label right ">'+value.loc_nombre_ingreso+'</div><i class="minus square outline icon" style="visibility: visible;"></i><div class="content"><a class="header">Ingreso a Comedor</a><div class="description">Hora: '+value.prc_fecha_ingreso+'</div></div></div></div></div></div></div><div class="ui mini horizontal divider" style="background: transparent;"><i class="chevron circle down icon" style="visibility: visible;"></i></div>');
			});
				
			$('#ModalReservas').modal({
				autofocus: false,
			}).modal('show');
				
			$.toast({
				class: 'success',
				message: 'Reserva Encontrada',
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			loading.dimmer('hide');
			
		});
		
	}
    
	function verReserva(id, kendo){ // ver una reserva en especifico
	
		$("#ModalReserva").dimmer('show');
	
		$("#ModalReserva").modal({
			autofocus: false,
			onHidden: function(){
				
				let listLocalidadReserva = $("#LocalidadReserva").data("kendoDropDownList");
				listLocalidadReserva.value(-1);
				
				$("#ModalReserva #IdReserva").val('');
				$("#ModalReserva #DescuentoReserva").prop('checked', false);
				
				$("#ModalReserva .label.floated").text('---');
				$("#ModalReserva .header").text('---');
				
			}
		}).modal('show');
		
		BuscarReserva(id, kendo);
		
	}
	
	function BuscarReserva(id, kendo){
		
		$.ajax({
			method: 'POST',
			url: '/asistencia/wsg/procesos-listado-reserva/ver-reserva',
			data: { id: id }
		}).done(function(jsn){
			
			$("#ModalReserva").dimmer('hide');
			
			if(jsn.status == 2){
				
				$("#ModalReserva").modal({
					autofocus: false
				}).modal('show');
				
				$("#ModalReserva #IdReserva").val(jsn.reserva.prc_id);
				
				$("#ModalReserva .label.floated").text(jsn.reserva.prc_estado);
				$("#ModalReserva .header").text((jsn.reserva.prc_tipo_reserva == 1) ? 'Almuerzo' : 'Cena');
				
				let listLocalidadReserva = $("#LocalidadReserva").data("kendoDropDownList");
				
				let now = new Date();
				let fecha = new Date(jsn.reserva.prc_fecha_created_);
				
				let date_now = now.getDate().toString().padStart(2, '0') + '-' + (now.getMonth() + 1).toString().padStart(2, '0') + '-' + now.getFullYear();
				let date_fecha = fecha.getDate().toString().padStart(2, '0') + '-' + (fecha.getMonth() + 1).toString().padStart(2, '0') + '-' + fecha.getFullYear();
		
				if(jsn.reserva.prc_estado == 'Reservado' && date_now == date_fecha){
					listLocalidadReserva.enable(true);
				}else{
					listLocalidadReserva.enable(false);
				}
				
				listLocalidadReserva.value(jsn.reserva.prc_loc_id_reserva);
				
				if(jsn.reserva.prc_descuento == 1){
					
					$("#ModalReserva #DescuentoReserva input").prop('checked', true);
					
				}else{
					
					$("#ModalReserva #DescuentoReserva input").prop('checked', false);
				}
				
			}
			
			if(jsn.status == 1){
				
				$.toast({
					position: 'bottom attached',
					newestOnTop: true,
					class: 'error',
					message: jsn.error,
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
				$("#ModalReserva").modal('hide');
				
				let grid = $("#Listado"+kendo).data('kendoGrid');
				grid.dataSource.read();
				
			}
			
		});
		
	}
	
	function ReservasProgramadas(id, name){
		
		let flyout = $.flyout({
			debug: true,
			closable: true,
			verbose: true,
			autoShow: true,
			title: '<h3 class="ui header">Reservas Programadas<div class="sub header">Reservas del personal: <b>'+name+'</b></div></h3>',
			class: 'right wide',
			closeIcon: true,
			classContent: 'pruebax',
			content: '<div id="ListadoProgramado" class=""></div>',
			onShow: function(){
				TableKendo({
					variable: 'Programado',
					input: $("#ListadoProgramado"),
					height: "calc(100% - 70px)",
					//template: '<a class="ui teal icon label" onclick="ModalConcesionario();"><i class="plus icon"></i> Nueva Reserva Programada</a>',
					url: '/asistencia/wsg/procesos-listado-reserva/listado-reservas-programadas',
					parameterMap: function(options){
						let params = JSON.stringify($.makeArray(options));
						
						options = {};
						options.params = params;
						options.persona = id;
						options.eliminado = true;
						
						return options;
						
					},
					fields: {
						id: 'prc_id',
						fields: {
							prc_fecha_created_: { type: 'date', editable: false }
						}
						
					},
					columns: [
						{
							field: "prc_fecha_created_", width: 300, hidden: false, sortable: false, filterable: false, attributes:{ style: ""},
							headerAttributes: { style: "background: white; text-align: center; color: blue;" },title: 'Reserva', headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Reserva</div>',
							template: '<div class="ui divided items"> <div class="item"><div class="content"> <div class="header"> #= kendo.toString(prc_fecha_created_, "dd/MM/yyyy") # | #= prc_tipo_reserva #</div><div class="meta"><span class="cinema"><a class="ui right floated blue label icon looping pulsating transition disabled" data-tooltip="Ver Historial" data-position="left center" data-variation="blue"><i class="tasks icon"></i></a> Registrado por: #= prs_name_encargado # <br><br> A las: #= kendo.toString(prc_fecha_created_, "hh:mm:ss tt" ) # </span></div><div class="description"><p></p></div><div class="extra"><div class="ui basic label"><i class="map marker alternate icon"></i> #= loc_nombre_registro #</div> # if(prc_descuento == 1) { # <div class="ui orange label"> Con descuento </div> # } # '+
										'# if (prc_estado == "Reservado") { #'+
											'<div class="ui right floated teal label">#= prc_estado #</div>'+
										' # } #'+
										'# if (prc_estado == "Asignado") { #'+
											'<div class="ui right floated violet label">#= prc_estado #</div>'+
										' # } #'+
										'# if (prc_estado == "Atendido") { #'+
											'<div class="ui right floated green label">#= prc_estado #</div>'+
										' # } #'+
										'# if (prc_estado == "NoAtendido") { #'+
											'<div class="ui right floated red label">#= prc_estado #</div>'+
										' # } #'+
										'# if (prc_estado == "Eliminado") { #'+
											'<div class="ui right floated red label">#= prc_estado #</div>'+
										' # } #'+
										'</div></div></div></div>'
							
						}
					],
					dataBound: function (e) {
						UpdateMDL();
						
					}
					
				});
				
			}
		});
		
		flyout.find('.pruebax').css('height', '100%');
		
	}
	
	function ValidarRegistroReserva(){
		
		let error = 0;
		
		if($("#ListadoLocalidad").val() == ''){
			
			$.toast({
				class: 'error',
				message: 'Seleccione la Localidad'
			});
			
			$("#ListadoLocalidad").parent().transition('flash');
			
			error++;
			
			return false;
		}
		
		if($("#ListadoTipo").val() == ''){
			
			$.toast({
				class: 'error',
				message: 'Seleccione el Tipo'
			});
			
			$("#ListadoTipo").parent().transition('flash');
			
			error++;
			
			return false;
		}
		
		$("#ModalRegistroReserva").dimmer('show');
		
		RegistrarReserva($("#ModalRegistroReserva #IdTrabajador").val(), $("#ModalRegistroReserva #ListadoTipo").val(), $("#ModalRegistroReserva #ListadoLocalidad").val(), $("#ModalRegistroReserva #CantidadReserva").rating('get rating'), $("#checkBoxDescuentoReserva").checkbox('is checked'),  $('#menuGeneral').find('.item.active').data('tab'), $('#ModalRegistroReserva #CalendarReserva').calendar('get date'))
		
		
	}
	
	function RegistrarReserva(id, tipo, loc, cant, desc, kendo, day){
		
		$.ajax({
			method: 'POST',
			url: '/asistencia/wsg/procesos-listado-reserva/registrar-reserva',
			data: { id: id, tipo: tipo, loc: loc, cant: cant, desc: desc, day: day}
		}).done(function(jsn){
			
			if(jsn.status == 1){
				$.toast({
					position: 'bottom attached',
					newestOnTop: true,
					class: 'error',
					message: jsn.error,
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
				$("#ModalRegistroReserva").dimmer('hide');
				
			}
			
			if(jsn.status == 2){
				
				LimpiarRegistroReserva();
				
				$.toast({
					class: 'success',
					message: jsn.success,
					showProgress: 'bottom',
					classProgress: 'black'
					
				});
				
				let grid = $("#Listado"+kendo).data("kendoGrid");
				grid.dataSource.read();
			
				SeleccionarTrabajador(id, day.getDate().toString().padStart(2, '0') + '-' + (day.getMonth() + 1).toString().padStart(2, '0') + '-' + day.getFullYear(), kendo);
				
			}
			
		});
		
	}
	
	function LimpiarRegistroReserva(){
		
		$("#ModalRegistroReserva #IdTrabajador").val('');
		
		let ListLocalidad = $("#ModalRegistroReserva #ListadoLocalidad").data("kendoDropDownList");
		let ListTipo = $("#ModalRegistroReserva #ListadoTipo").data("kendoDropDownList");
		
		ListLocalidad.value(-1);
		ListTipo.value(-1);
		
		$("#ModalRegistroReserva #CantidadReserva").rating('set rating', 1);
		
		$("#checkBoxDescuentoReserva").checkbox('set unchecked');
		
		$("#ModalRegistroReserva #ListadoReservaRegistradas").empty();
		
		
	}
	
	function ListadoReservasRegistradas(persona, fecha, table){
		
		$("#ModalRegistroReserva #ListadoReservaRegistradas").closest('.card').addClass('loading');
		
		let reservas = new kendo.data.DataSource({
			transport: {
				read: {
					url: '/asistencia/wsg/procesos-listado-reserva/listado-reservas-programadas',
					dataType: 'jsonp',
					type: 'post'
				},
				parameterMap: function (options) {
					
					options.persona = persona;
					options.fecha = fecha;
					
					return options;
				}
			},
			schema: {
				data: 'data',
				total: 'count',
			},
			requestStart: function(e) {
				
			}
			
		});
		
		reservas.fetch(function(){
			
			$("#ModalRegistroReserva #ListadoReservaRegistradas").empty();
			
			$.each(reservas.data(), function(index, element){
				
				$("#ModalRegistroReserva #ListadoReservaRegistradas").append('<div class="item">'+
				'<div class="content"><div class="header">'+element.prc_tipo_reserva+' | '+ element.loc_nombre_registro +'</div>'+
				'<div class="meta"><span class="cinema"> Registrado por: '+element.prs_name_encargado+'</span></div>'+
				((element.prc_edit == 1) ? 
				'<div class="ui right floated active left labeled button" tabindex="0">'+
				'<div class="ui grey basic right label"><div class="ui mini toggle checkbox"><input type="checkbox" '+ ((element.prc_descuento == 1) ? 'checked' : '') +'  onchange="ModificarDescuento('+element.prc_id+', $(this), '+ "'"+ table +"'" +','+persona+','+ "'"+ fecha + "'"+');"><label>Descuento</label></div></div>'+
				'<button class="ui fluid red button looping pulsating transition" data-tooltip="Eliminar Reserva" data-position="top right" onclick="EliminarReserva('+element.prc_id+','+ "'"+ table +"'" +','+persona+','+ "'"+ fecha + "'" +');" >Eliminar</button></div>'
				: '')+
				'<div class="ui '+ ((element.prc_estado == "Reservado") ? 'teal' : '') + ((element.prc_estado == "Asignado") ? 'violet' : '')+ ((element.prc_estado == "Eliminado") ? 'red' : '')+ ((element.prc_estado == "Atendido") ? 'green' : '')+' label">'+element.prc_estado+'</div> '+ ((element.prc_descuento == 1) ? '<div class="ui orange label"> Con Descuento</div>' : '')+' </div></div></div>');
				
			});
			
			$("#ModalRegistroReserva #ListadoReservaRegistradas").closest('.card').removeClass('loading');
		});
		
		
	}
	
	function EliminarReserva(id, table, prs, date){
		
		$.ajax({
			method: 'POST',
			url: '/asistencia/wsg/procesos-listado-reserva/eliminar-reserva',
			data: { id: id }
		}).done(function(jsn){
			
			if(jsn.status == 1){
				$.toast({
					position: 'bottom attached',
					newestOnTop: true,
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
			
			ListadoReservasRegistradas(prs, date, table);
				
			let grid = $("#Listado"+table).data("kendoGrid");
			grid.dataSource.read();
			
			
		});
		
		
	}
	
	function modalprueba(){
		
		ModalAcciones({ title: 'Repetir las mismas ultimas reservas que hiciste?', url: '/asistencia/wsg/procesos-listado-reserva/historial-reserva/', data: { }, kendo: $("#ListadoRegistro")});	
	}
    
    //--------------------------------------------------//
    
    //----------------- Descuentos ----------------//
    
    function ModificarDescuento(id,check, table, persona, fecha){
    	
    	check.parent().checkbox('set disabled');
    	
    	$.ajax({
    		method: 'POST',
    		url: '/asistencia/wsg/procesos-listado-reserva/modificar-descuento-reserva/',
    		data: { id: id, check: check.prop('checked') }
    	}).done(function(jsn){
    		
    		if(jsn.status == 1){
				$.toast({
					position: 'bottom attached',
					newestOnTop: true,
					class: 'error',
					message: jsn.error,
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
				//check.prop('checked', !check.prop('checked'));
				check.parent().checkbox('set enabled');
			}
			
			if(jsn.status == 2){
				$.toast({
					class: 'success',
					message: jsn.success,
					showProgress: 'bottom',
					classProgress: 'black'
					
				});
				
				check.parent().checkbox('set enabled');
				
			}
    		
    		ListadoReservasRegistradas(persona, fecha, table);
    		
    	});
    }
    
    //----------------- Invitados ---------------//
    
	function ModalInvitado(){
		
		$("#ModalRegistroInvitado").modal({
			autofocus: false,
			onApprove: function(){
				
				$('#ModalRegistroInvitado').dimmer({
					closable: false,
					transition: {
						showMethod   : 'scale',
						showDuration : 0,
						hideMethod   : 'zoom',
						hideDuration : 500,
					}
				}).dimmer('show');
				
				ValidarInvitado({
					tableKendo: 'ListadoInvitado',
					modal: $("#ModalRegistroInvitado"),
				});
				
				return false;
				
			},
			onHidden: function(){
				LimpiarInvitado();
			}
			
		}).modal('show');
		
	}
    
    function ValidarInvitado(data){
		
		let _datos = {};
		let errores = 0;
		
		data.modal.find('input, select').each(function(index){
			
			if($(this).val() == '' && $(this)[0].classList.contains('Obligatorio') == true && $(this).attr('name') != 'prs_id'){
				
				$(this).closest('.field').removeClass('info');
				$(this).closest('.field').addClass('error');
			
				$(this).closest('.field').transition({
					animation: 'flash',
					allowRepeats: true
				});
			
				$.toast({
					class: 'error',
					message: $(this).data('error'),
					showProgress: 'bottom',
					classProgress: 'black'
				});
			
				errores++;
				
				$('#ModalRegistroInvitado').dimmer('hide');
			
				return false;
				
			}else{
				
				if($(this).attr('type') == 'radio' && !$("input[name="+$(this).attr("name")+"]:checked").val()){
					
					$(this).closest('.field').removeClass('info');
					$(this).closest('.field').addClass('error');
					
					$(this).closest('.field').transition({
						animation: 'flash',
						allowRepeats: true
					});
				
					$.toast({
						position: 'bottom attached',
						class: 'error',
						message: $(this).data('error'),
						showProgress: 'bottom',
						classProgress: 'black'
					});
					
					errores++;
					
					$('#ModalRegistroInvitado').dimmer('hide');
					
					return false;
					
				}
				
			}
			
			$(this).closest('.field').removeClass('error');
			$(this).closest('.field').addClass('info');
			
			if($(this).attr('type') == 'radio'){
				
				_datos[$(this).attr("name")] = $("input[name="+$(this).attr("name")+"]:checked").val();	
					
			}else{
					
				_datos[$(this).attr("name")] = $(this).val();		
					
			}
			
		});
		
		return (errores == 0) ? RegistrarInvitado(_datos, data.tableKendo, data.modal) : false;
		
	}
	
    function RegistrarInvitado(datos, table, modal){
		
		$.ajax({
			method: 'POST',
			url:  '/asistencia/wsg/procesos-listado-reserva/registrar-invitado',
			data: {datos: JSON.stringify(datos)}
		}).done(function(jsn){
			
			if(jsn.status == 1){
				
				$.toast({
					position: 'bottom attached',
					class: 'error',
					message: jsn.error.msg,
					displayTime: 5000,
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
				modal.find('input[name="'+jsn.error.input+'"]').closest('.field').removeClass('info');
				modal.find('input[name="'+jsn.error.input+'"]').closest('.field').addClass('error');
			
				modal.find('input[name="'+jsn.error.input+'"]').closest('.field').transition({
					animation: 'flash',
					allowRepeats: true
				});
				
			}
			
			if(jsn.status == 2){
				
				$.toast({
					position: 'bottom attached',
					class: 'success',
					message: jsn.success,
					displayTime: 5000,
					showProgress: 'bottom',
					classProgress: 'black'
					
				});
				
				modal.modal('hide');
				
				let grid = $("#"+table).data("kendoGrid");
				grid.dataSource.read();
				
			}
			
			$('#ModalRegistroInvitado').dimmer('hide');
		});
		
	}
	
	function EditarInvitado(id, search){
		
		$('#ModalRegistroInvitado').dimmer({
			closable: false,
			transition: {
				showMethod   : 'scale',
				showDuration : 0,
				hideMethod   : 'zoom',
				hideDuration : 500,
			}
		}).dimmer('show');
		
		$.ajax({
			method: 'post',
			url: '/asistencia/wsg/procesos-listado-reserva/editar-invitado',
			data: { id: id, search: search }
		}).done(function(jsn){
			
			if(jsn.status == 1){
				
				$.toast({
					class: 'error',
					message: jsn.error.msg,
					displayTime: 3000,
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
				LimpiarInvitado(search);
				
				$('#ModalRegistroInvitado').dimmer('hide');
				
			}
			
			if(jsn.status == 2){
				
				$.toast({
					class: 'success',
					message: jsn.success,
					displayTime: 3000,
					showProgress: 'bottom',
					classProgress: 'black'
					
				});
				
				ModalInvitado();
				
				$.each(jsn.invitado, function(index, element){
					
					let input = $('#ModalRegistroInvitado').find('[name="'+index+'"]');
					
					switch(input.attr('type')){
						case 'text':
						case 'hidden':
							input.val(element);
							break;
						case 'radio':
							$('#ModalRegistroInvitado input[name="'+index+'"][value="'+element+'"]').prop('checked', true);
							break;
						default: 
							input.data("kendoDropDownList").value(element);
					}
					
				});
				
				$('#ModalRegistroInvitado').dimmer('hide');
				
			}
			
		});
		
	}
	
	function LimpiarInvitado(search){
		
		$("#ModalRegistroInvitado").find('input, select').each(function(index){
			
			switch ($(this).attr('type')){
				case 'text':
				case 'hidden':
					
					if($(this).attr('name') == 'prs_doi_numero' && search){
							break;
					}
					$(this).val('');
					break;
				case 'radio':
					$(this).prop('checked', false);
					break;
				default: 
					$(this).data("kendoDropDownList").value(-1);
					
			}
			
			$(this).closest('.field').removeClass('info');
			$(this).closest('.field').removeClass('error');
			
		});
		
	}
	
	function CambiarEstadoInvitado(_checkbox, _id,  _table){
		
		_checkbox.checkbox('set disabled');
		
		$.ajax({
			method: 'POST',
			url: '/asistencia/wsg/procesos-listado-reserva/cambiar-estado-invitado',
			data: {id: _id , estado : _checkbox.find('input').prop('checked') }
			
		}).done(function(jsn){
			
			if(jsn.status == 1){
				
				$.toast({
					class: 'error',
					message: jsn.error,
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
				_checkbox.find('input').prop('checked', !_checkbox.find('input').prop('checked'));
				
			}
			
			if(jsn.status == 2){
				
				$.toast({
					class: 'success',
					message: jsn.success,
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
			}
			
			_checkbox.checkbox('set enabled');
			
		});
		
	}
    
    //---------------------- R--------------------//
    
    
	function LimpiarAjustes(){
		
		$("#IdTrabajador").val('');
		
		let ListLocalidad = $("#ListadoLocalidad").data("kendoDropDownList");
		let ListTipo = $("#ListadoTipo").data("kendoDropDownList");
		
		ListLocalidad.enable(true);
		ListTipo.enable(true);
		
		ListLocalidad.value(-1);
		ListTipo.value(-1);
		
		//$("#DescuentoAlmuerzo").checkbox('uncheck');
		//$("#DescuentoCena").checkbox('uncheck');
		
		//$("#ReservaCena").text('Sin Reserva');
		//$("#ReservaCena").removeClass('green violet').addClass('grey');
		
		//$("#ReservaAlmuerzo").text('sin Reserva');
		//$("#ReservaAlmuerzo").removeClass('green violet').addClass('grey');
		
	}
	
	function AjustesReserva(id, table){
		
		$('#ModalRegistroReserva').dimmer({
			closable: true,
			transition: {
				showMethod   : 'scale',
				showDuration : 0,
				hideMethod   : 'zoom',
				hideDuration : 500,
			}
		}).dimmer('show');
		
		$("#ModalRegistroReserva").modal({
			autofocus: false,
			onHidden: function(){
				LimpiarRegistroReserva();
			},
			onHide: function(){
				$('#CalendarReserva').calendar('set date', new Date(), true, false);
			}
		}).modal('show');
    	
    	SeleccionarTrabajador(id, $('#CalendarReserva').calendar('get date'),table);
    }
    
    function CambiarReserva(id, tipo, loc, cant, desc, kendo, day){
    	
		$.ajax({
			method: 'post',
			url: '/asistencia/wsg/procesos-listado-reserva/cambiar-reserva/',
			data: { id: id, tipo: tipo, loc: loc, cant: cant, desc: desc, day: day}
		}).done(function(jsn){
			
			if(jsn.status == 1){
				$.toast({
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
			
			let grid = $("#Listado"+kendo).data("kendoGrid");
			grid.dataSource.read();
			
			SeleccionarTrabajador(id, day.getDate().toString().padStart(2, '0') + '-' + (day.getMonth() + 1).toString().padStart(2, '0') + '-' + day.getFullYear());
			
		});
		
	}
	
	function CambiarDescuento(id, tipo, check){
		
		$.ajax({
			method: 'post',
			url: '/asistencia/wsg/procesos-listado-reserva/cambiar-descuento/',
			data: { id: id, tipo: tipo, check: check.prop('checked')}
		}).done(function(jsn){
			
			if(jsn.status == 1){
				$.toast({
					class: 'error',
					message: jsn.error,
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
				check.prop('checked', !check.prop('checked'));
				
			}
			
			if(jsn.status == 2){
				$.toast({
					class: 'success',
					message: jsn.success,
					showProgress: 'bottom',
					classProgress: 'black'
					
				});
				
			}
			
			SeleccionarTrabajador(id);
			
		});
		
	}
    
    function SeleccionarTrabajador(id, date, table){
    	
    	LimpiarAjustes();
	
		let trabajador = new kendo.data.DataSource({
			transport: {
				read: {
					url: '/asistencia/wsg/procesos-listado-reserva/listado-reservas',
					dataType: 'jsonp',
					type: 'post'
				},
				parameterMap: function (options) {
					options.id = id;
					options.enProceso = true;
					options.inicio = date;
					options.final = date;
					return options;
				}
			},
			schema: {
				data: 'data',
				total: 'count',
			},
			requestStart: function(e) {
				
			}
			
		});
		
		let ListLocalidadAlmuerzo = $("#ListadoLocalidad").data("kendoDropDownList");
		let ListLocalidadCena = $("#ListadoLocalidad").data("kendoDropDownList");
		
		trabajador.fetch(function() {
			
			let data = trabajador.data()[0];
			
			$("#NombreTrabajador").text(data.prs_name);
			$("#AreaTrabajador").text(data.ema_area);
			$("#TipoTrabajador").text(data.etr_descripcion);
			$("#LocalidadTrabajador").text(data.loc_nombre);
			
			(data.prs_gro_id == 1) ? $(".genero img").attr('src', 'https://www.publiregal.es/images/subcategoria/2501.png') : $(".genero img").attr('src', 'https://www.publiregal.es/images/subcategoria/2502.png');
			
			ListadoReservasRegistradas(id, date, table);
			
			/*if(data._prc_tipo_reserva != null){
				
				for (var i = 0; i < data._prc_tipo_reserva.split(",").length; i++){
					
					if (data._prc_tipo_reserva.split(",")[i] == 1){
						
						ListLocalidadAlmuerzo.value(data._prc_localidad_reserva_id.split(",")[i]);
						
						(data._prc_estado.split(",")[i] == "Asignado") ? ListLocalidadAlmuerzo.enable(false) : ListLocalidadCena.enable(true);
						
						(data._prc_estado.split(",")[i] == "Asignado") ? $("#ReservaAlmuerzo").removeClass('grey').addClass('violet') : $("#ReservaAlmuerzo").removeClass('grey').addClass('teal') ;
						
						$("#ReservaAlmuerzo").text(data._prc_estado.split(",")[i]);
						
						if(data._prc_descuento.split(",")[i] == 1){
							
							$("#DescuentoAlmuerzo").checkbox('check');
						}
						
					}
					
					if (data._prc_tipo_reserva.split(",")[i] == 2){
						
						ListLocalidadCena.value(data._prc_localidad_reserva_id.split(",")[i]);
						
						(data._prc_estado.split(",")[i] == "Asignado") ? ListLocalidadCena.enable(false) : ListLocalidadCena.enable(true);
						
						(data._prc_estado.split(",")[i] == "Asignado") ? $("#ReservaCena").removeClass('grey').addClass('violet') : $("#ReservaCena").removeClass('grey').addClass('teal') ;
						
						$("#ReservaCena").text(data._prc_estado.split(",")[i]);
						
						
						if(data._prc_descuento.split(",")[i] == 1){
							
							$("#DescuentoCena").checkbox('check');
						}
						
					}
					
				}
				
			}*/
			
			$("#IdTrabajador").val(data.prs_id);
			
			$('#ModalRegistroReserva').dimmer('hide');
			
		});
    	
    }
    
    //-------------------- Concesionario --------------------//
    
	function ModalConcesionario(){
		
		$("#ModalRegistroConcesionario").modal({
			autofocus: false,
			onApprove: function(){
				
				$('#ModalRegistroConcesionario').dimmer({
					closable: false,
					transition: {
						showMethod   : 'scale',
						showDuration : 0,
						hideMethod   : 'zoom',
						hideDuration : 500,
					}
				}).dimmer('show');
				
				ValidarConcesionario({
					tableKendo: 'ListadoConcesionario',
					modal: $("#ModalRegistroConcesionario"),
				});
				return false;
			},
			onHidden: function(){
				LimpiarConcesionario();
			}
		}).modal('show');
		
	}
	
	function ValidarConcesionario(data){
		
		let _datos = {};
		let errores = 0;
		
		data.modal.find('input, select').each(function(index){
			
			if($(this).val() == '' && $(this).attr('name') != 'prscn_id'){
				
				$(this).closest('.field').removeClass('info');
				$(this).closest('.field').addClass('error');
			
				$(this).closest('.field').transition({
					animation: 'flash',
					allowRepeats: true
				});
			
				$.toast({
					class: 'error',
					message: $(this).data('error'),
					showProgress: 'bottom',
					classProgress: 'black'
				});
			
				errores++;
				
				$('#ModalRegistroConcesionario').dimmer('hide');
			
				return false;
				
			}else{
				
				if($(this).attr('type') == 'radio' && !$("input[name="+$(this).attr("name")+"]:checked").val()){
					
					$(this).closest('.field').removeClass('info');
					$(this).closest('.field').addClass('error');
					
					$(this).closest('.field').transition({
						animation: 'flash',
						allowRepeats: true
					});
				
					$.toast({
						class: 'error',
						message: $(this).data('error'),
						showProgress: 'bottom',
						classProgress: 'black'
					});
					
					errores++;
					
					$('#ModalRegistroConcesionario').dimmer('hide');
					
					return false;
					
				}
				
			}
			
			$(this).closest('.field').removeClass('error');
			$(this).closest('.field').addClass('info');
			
			if($(this).attr('type') == 'radio'){
				
				_datos[$(this).attr("name")] = $("input[name="+$(this).attr("name")+"]:checked").val();	
					
			}else{
					
				_datos[$(this).attr("name")] = $(this).val();		
					
			}
			
		});
		
		return (errores == 0) ? RegistrarConcesionario(_datos, data.tableKendo, data.modal) : false;
		
	}
	
	function RegistrarConcesionario(datos, table, modal){
		
		$.ajax({
			method: 'POST',
			url:  '/asistencia/wsg/procesos-listado-reserva/registrar-concesionario',
			data: {datos: JSON.stringify(datos)}
		}).done(function(jsn){
			
			if(jsn.status == 1){
				
				$.toast({
					position: 'bottom attached',
					class: 'error',
					message: jsn.error.msg,
					displayTime: 5000,
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
				modal.find('input[name="'+jsn.error.input+'"]').closest('.field').removeClass('info');
				modal.find('input[name="'+jsn.error.input+'"]').closest('.field').addClass('error');
			
				modal.find('input[name="'+jsn.error.input+'"]').closest('.field').transition({
					animation: 'flash',
					allowRepeats: true
				});
				
			}
			
			if(jsn.status == 2){
				
				$.toast({
					position: 'bottom attached',
					class: 'success',
					message: jsn.success,
					displayTime: 5000,
					showProgress: 'bottom',
					classProgress: 'black'
					
				});
				
				modal.modal('hide');
				
				let grid = $("#"+table).data("kendoGrid");
				grid.dataSource.read();
				
			}
			
			modal.dimmer('hide');
		});
		
	}
	
	function EditarConcesionario(id){
		
		$('#ModalRegistroConcesionario').dimmer({
			closable: false,
			transition: {
				showMethod   : 'scale',
				showDuration : 0,
				hideMethod   : 'zoom',
				hideDuration : 500,
			}
		}).dimmer('show');
		
		$.ajax({
			method: 'post',
			url: '/asistencia/wsg/procesos-listado-reserva/editar-concesionario',
			data: { id: id}
		}).done(function(jsn){
			
			if(jsn.status == 1){
				
				$.toast({
					class: 'error',
					message: jsn.error.msg,
					displayTime: 3000,
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
			}
			
			if(jsn.status == 2){
				
				$.toast({
					class: 'success',
					message: jsn.success,
					displayTime: 3000,
					showProgress: 'bottom',
					classProgress: 'black'
					
				});
				
				ModalConcesionario();
				
				$.each(jsn.concesionario, function(index, element){
					
					let input = $('#ModalRegistroConcesionario').find('input[name="'+index+'"]');
					
					switch(input.attr('type')){
						case 'text':
						case 'hidden':
							input.val(element);
							break;
						case 'radio':
							$('#ModalRegistroConcesionario input[name="'+index+'"][value="'+element+'"]').prop('checked', true);
							break;
					}
					
				});

				if(jsn.concesionario.prscn_hora_inicio_empleado){

					let splitEmpleadoInicio = jsn.concesionario.prscn_hora_inicio_empleado.split(':');

					const HoraEmpleadoInicio = new Date();
					HoraEmpleadoInicio.setHours(splitEmpleadoInicio[0], splitEmpleadoInicio[1], 0);

					$('#time_inicio_empleado').calendar('set date', new Date(HoraEmpleadoInicio), true, false);

				}

				if(jsn.concesionario.prscn_hora_final_empleado){

					let splitEmpleadoFinal = jsn.concesionario.prscn_hora_final_empleado.split(':');

					const HoraEmpleadoFinal = new Date();
					HoraEmpleadoFinal.setHours(splitEmpleadoFinal[0], splitEmpleadoFinal[1], 0);

					$('#time_final_empleado').calendar('set date', new Date(HoraEmpleadoFinal), true, false);

				}

				if(jsn.concesionario.prscn_hora_inicio_obrero){

					let splitObreroInicio = jsn.concesionario.prscn_hora_inicio_obrero.split(':');

					const HoraObreroInicio = new Date();
					HoraObreroInicio.setHours(splitObreroInicio[0], splitObreroInicio[1], 0);

					$('#time_inicio_obrero').calendar('set date', new Date(HoraObreroInicio), true, false);


				}

				if(jsn.concesionario.prscn_hora_final_obrero){

					let splitObreroFinal = jsn.concesionario.prscn_hora_final_obrero.split(':');

					const HoraObreroFinal = new Date();
					HoraObreroFinal.setHours(splitObreroFinal[0], splitObreroFinal[1], 0);

					$('#time_final_obrero').calendar('set date', new Date(HoraObreroFinal), true, false);

				}
				
				$('#ModalRegistroConcesionario').dimmer('hide');
				
			}
			
		});
		
	}
	
	function LimpiarConcesionario(){
		
		$("#ModalRegistroConcesionario").find('input').each(function(index){
			
			switch ($(this).attr('type')){
				case 'text':
				case 'hidden':
					$(this).val('');
					break;
				case 'radio':
					$(this).prop('checked', false);
					break;
			}
			
			$(this).closest('.field').removeClass('info');
			$(this).closest('.field').removeClass('error');
			
		});
		
	}
	
	function CambiarEstadoConcesionario(_checkbox, _id,  _table){
		
		_checkbox.checkbox('set disabled');
		
		$.ajax({
			method: 'POST',
			url: '/asistencia/wsg/procesos-listado-reserva/cambiar-estado-concesionario',
			data: {id: _id , estado : _checkbox.find('input').prop('checked') }
			
		}).done(function(jsn){
			
			if(jsn.status == 1){
				
				$.toast({
					class: 'error',
					message: jsn.error,
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
				_checkbox.find('input').prop('checked', !_checkbox.find('input').prop('checked'));
				
			}
			
			if(jsn.status == 2){
				
				$.toast({
					class: 'success',
					message: jsn.success,
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
			}
			
			_checkbox.checkbox('set enabled');
			
			let grid = $("#Listado"+_table).data('kendoGrid');
			grid.dataSource.read();
			
		});
		
	}
	
	function AsignarReserva(id, prc){
		
		let title = (id || prc) ? 'Asignación de Reserva, Continuar?' : 'Asignación de Reservas Faltantes, Continuar? <br> <span class="ui teal medium text">Nota: Se asignaran las reservas que se muestren en el listado, se tomara en cuenta los filtros asignados.</span>';
		ModalAcciones({ title: title, url: '/asistencia/wsg/procesos-listado-reserva/asignar-reservas-concesionario/', data: { id: id, prc: prc, atendido: 1, reservado: true, inicio: now.getFullYear()+'-'+(now.getMonth() + 1)+ '-'+now.getDate(), final: now.getFullYear()+'-'+(now.getMonth() + 1)+ '-'+now.getDate(), noReservado: false, asignado: 0, params: JSON.stringify($.makeArray($("#ListadoReserva").data("kendoGrid").dataSource.filter())) }, kendo: $("#ListadoReserva")});	
		
	}
	
	function RemoverAsignarReserva(id, prc){
		
		ModalAcciones({ title: 'Remover la asignación de la reserva, Continuar?', url: '/asistencia/wsg/procesos-listado-reserva/remover-reservas-concesionario/', data: { id: id, prc: prc, atendido: 1, reservado: true, noReservado: false, asignado: 1, inicio:  now.getFullYear()+'-'+(now.getMonth() + 1)+ '-'+now.getDate(), final: now.getFullYear()+'-'+(now.getMonth() + 1)+ '-'+now.getDate(), params: JSON.stringify($.makeArray($("#ListadoReserva").data("kendoGrid").dataSource.filter())) }, kendo: $("#ListadoReserva")});	
		
	}
    
    //----------------------------------------------------------//
    
    //----------------------- Excels Procesados -----------------//
    
    function IngresarExcelProcesado(id){
    	
    	ModalAcciones({ title: 'Ingresar el reporte de excel, Continuar?', url: '/asistencia/wsg/procesos-listado-reserva/cambiar-estado-excel-procesado/', data: { id: id, estado: 'Ingresado' }, kendo: $("#ListadoReporte")});	
    }
    
    function AprobarExcelProcesado(id){
    	
    	ModalAcciones({ title: 'Aprobar el reporte de excel, Continuar?', url: '/asistencia/wsg/procesos-listado-reserva/cambiar-estado-excel-procesado/', data: { id: id, estado: 'Aprobado' }, kendo: $("#ListadoReporte")});	
    }
    
    function DesaprobarExcelProcesado(id){
    	
    	ModalAcciones({ title: 'Desaprobar el reporte de excel, Continuar?', url: '/asistencia/wsg/procesos-listado-reserva/cambiar-estado-excel-procesado/', data: { id: id, estado: 'Desaprobado' }, kendo: $("#ListadoReporte")});	
    }
    
    function EliminarExcelProcesado(id){
    	
    	ModalAcciones({ title: 'Eliminar el reporte de excel, Continuar?', url: '/asistencia/wsg/procesos-listado-reserva/cambiar-estado-excel-procesado/', data: { id: id, estado: 'Eliminado' }, kendo: $("#ListadoReporte")});	
    }
    
    //--------------------------------------------------------//
    
	function ExcelDiarioFormato(){
		
		let loading = $('#ContenedorPrincipalComedor').dimmer({
			closable: false,
			displayLoader: true,
			loaderVariation: 'slow blue medium elastic',
			loaderText: 'Cargando...'
		}).dimmer('show');
		
		
		_LinkFormatoDiario = '/asistencia/wsg/procesos-listado-reserva/excel-diario?params='+JSON.stringify($.makeArray($("#ListadoReserva").data("kendoGrid").dataSource.filter()))+'&inicio='+now.getFullYear()+'-'+(now.getMonth() + 1)+ '-'+now.getDate()+'&final='+now.getFullYear()+'-'+(now.getMonth() + 1)+ '-'+now.getDate()+'&reservado=true&noReservado=false';
		//open(_LinkFormatoDiario,'_blank');
		
		fetch(_LinkFormatoDiario)
		.then(response => {
            if (!response.ok) $.toast({ class: 'error', icon: 'times', message: 'No se proceso correctamente'});
            if (response.ok){ 
            	
            	$.toast({ class: 'success', icon: 'check', message: 'Procesando Excel...'});
            	
            }
            return response.blob();
        })
        .then(blob => {
        	
        	const link = document.createElement('a');
            link.href = window.URL.createObjectURL(blob);
            link.download = 'Reservas Diario.xlsx'; // Puedes darle el nombre que quieras al archivo
            document.body.appendChild(link);
            link.click();
            link.remove();
            
            loading.dimmer('hide');
        	
        })
        .catch(error => { 
        	console.error('Error:', error);
        });
		
	}
    
	function ModalTiposExcel(){
		$("#ModalTiposExcels").modal({
			autofocus: false,
			closable: false,
			onApprove: function(){
				
				if ($('#ModalTiposExcels #ExcelTituloReporte').val() == '') {
					
					$('#ModalTiposExcels #ExcelTituloReporte').closest('.segment').addClass('red');
					
					$('#ModalTiposExcels #ExcelTituloReporte').closest('.segment').transition({
						animation: 'flash',
						allowRepeats: true
					});
					
					$.toast({
						class: 'error',
						message: 'Ingrese el Titulo',
						showProgress: 'bottom',
						classProgress: 'black'
					});
					
					return false;
					
				}
				
				$('#ModalTiposExcels #ExcelTituloReporte').closest('.segment').removeClass('red');
				
				if ($('#ModalTiposExcels input[type="checkbox"]:checked').length == 0) {
					
					$("#ModalTiposExcels .segments .segment").addClass('red');
					
					$("#ModalTiposExcels .segments").transition({
						animation: 'flash',
						allowRepeats: true
					});
					
					$.toast({
						class: 'error',
						message: 'Seleccione un Formato',
						showProgress: 'bottom',
						classProgress: 'black'
					});
					
					return false;
					
				}
				
				$("#ModalTiposExcels .segments .segment").removeClass('red');
				
				let filtros = {};
				
				filtros.reportDiario = $("#ExcelTipoDiario").checkbox('is checked');
				filtros.reportConsolidado = $("#ExcelTipoConsolidado").checkbox('is checked');
				filtros.reportConsumo = $("#ExcelTipoConsumo").checkbox('is checked');
				filtros.reportAlmuerzoCena = $("#ExcelTipoAlmuerzoCena").checkbox('is checked');
				filtros.reportResumen = $("#ExcelTipoResumen").checkbox('is checked');
				filtros.tituloReporte = $("#ExcelTituloReporte").val();
				filtros.tipoRangoFecha = $("#ListadoTipoRangoFecha").text();
				
				ExcelKendoGridProcesado(filtros);
				
				return false;
				
			}
			
		}).modal('show');
		
	}
	
    
	function ExcelKendoGridProcesado(filtros){
		
		let loading = $('#ModalTiposExcels').dimmer({
			displayLoader: true,
			closable: false,
			variation: 'inverted',
			loaderVariation: 'slow blue medium elastic',
			loaderText: 'Procesando Datos, Registrando Archivo, Un Momento...'
			
		}).dimmer('show');
		
		_linkDescargaXls = '/asistencia/wsg/procesos-listado-reserva/excel-procesado?params='+JSON.stringify($.makeArray($("#ListadoListado").data("kendoGrid").dataSource.filter()))+'&inicio='+inicio.getFullYear()+'-'+(inicio.getMonth() + 1)+ '-'+inicio.getDate()+'&final='+final.getFullYear()+'-'+(final.getMonth() + 1)+ '-'+final.getDate()+'&reservado='+$("#CheckboxReservado input").prop('checked')+'&noReservado='+$("#CheckboxNoReservado input").prop('checked')+'&invitado='+$("#checkSoloInvitadosListado input").prop('checked')+'&atendido='+$("#checkboxAtendido input").prop('checked')+'&noAtendido='+$("#checkboxNoAtendido input").prop('checked')+'&filtros='+JSON.stringify($.makeArray(filtros));
		//open(_linkDescargaXls,'_blank');
		
		fetch(_linkDescargaXls)
		.then(response => {
            if (!response.ok) $.toast({ class: 'error', icon: 'times', message: 'No se proceso correctamente'});
            if (response.ok){ 
            	
            	$.toast({ class: 'success', icon: 'check', message: 'Proceso Completo'});
            	
            	$("#ExcelTipoDiario").checkbox('uncheck');
            	$("#ExcelTipoConsolidado").checkbox('uncheck');
            	$("#ExcelTipoConsumo").checkbox('uncheck');
            	$("#ExcelTipoAlmuerzoCena").checkbox('uncheck');
            	$("#ExcelTipoResumen").checkbox('uncheck');
            	
            	$("#ExcelTituloReporte").val('');
            	
            	$("#ModalTiposExcels").modal('hide');
            	
            	if ($("#ListadoReporte").data("kendoGrid")) {
            		let grid = $("#ListadoReporte").data('kendoGrid');
            		grid.dataSource.read();
            	}
            	
            	$("#menuGeneral .item[data-tab='Reporte']").click();
            	
            }
            return response.blob();
        })
        .then(blob => {
            //const link = document.createElement('a');
            //link.href = window.URL.createObjectURL(blob);
            //link.download = 'archivo.xlsx'; // Puedes darle el nombre que quieras al archivo
            //document.body.appendChild(link);
            //link.click();
            //link.remove();
            
            loading.dimmer('hide');
            
            
        })
        .catch(error => { 
        	loading.dimmer('hide'); 
        	console.error('Error:', error);
        });
		
	}
	
	function DescargarExcelProcesado(temp, name){
		
		$.toast({
			class: 'success',
			message: 'Descargando...',
			icon: 'cloud download alternate',
			showProgress: 'bottom',
			classProgress: 'black'
		});
		
		$.fileDownload('/asistencia/wsg/procesos-listado-reserva/descargar-excel-procesado',{
			data:{temp: temp, name: name},
			httpMethod: 'POST'
		});
		
	}
    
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
			detailInit: data.details,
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
				responsive: false,
				messages: {
					display: '<div class="ui basic teal label">Listando {0}-{1} de {2} registros</div>',
					empty: '<div class="ui basic red label">No se encontraron registros</div>'
					
				}
				
			},
			autoBind: (data.autoBind !== '') ? data.autoBind : true,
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
			dataBound: data.dataBound
			
		}).data("kendoGrid");
		
		data.input.find('table').css('min-width', '100%');
		data.input.find('.k-toolbar-item').css('width', '100%');
		
	}
	
	// ------- Funciones de uso ------ //
	
	function formatoFecha(date) {
		
		var dia = date.getDate().toString().padStart(2, '0');
		var mes = (date.getMonth() + 1).toString().padStart(2, '0'); // ¡Atención! El mes en JavaScript es de 0 a 11.
		var año = date.getFullYear();
		return '_'+año + mes + dia;
		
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
			minDate: data.minDate,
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
	}
	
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
			optionLabelTemplate: '<div class="ui mini basic blue label fluid center aligned">'+objeto.option+'</div>',
			dataTextField: objeto.text,
			dataValueField: objeto.value,
			height: 300,
			dataSource: {
				transport: {
					read: {
						url: objeto.url,
						dataType: "jsonp"
					},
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
	
	function ValidacionNumerico(data){
		data.input.on('input', function() {
			// Obtener el valor del input
			var valor = $(this).val();
			// Limitar el número máximo de caracteres
			var maxLength = data.max; // Cambiar al máximo de caracteres deseado
			if (valor.length > maxLength) {
				// Si el valor excede el máximo de caracteres, truncarlo
				valor = valor.slice(0, maxLength);
				
				data.input.transition({
					animation: 'shake',
					queue: false
				});
				
			}
			// Validar si el valor contiene solo números
			if (/[^0-9]/.test(valor)) {
				// Si contiene caracteres no numéricos, eliminarlos del valor
				valor = valor.replace(/[^0-9]/g, '');
				data.input.transition({
					animation: 'shake',
					queue: false
				});
				
			}
			// Actualizar el valor del input
			$(this).val(valor);
		
		});
		
	}
	
	function ValidacionTexto(data){
		
		data.input.on('input', function() {
			// Obtener el valor del input
			var valor = $(this).val();
			// Limitar el número máximo de caracteres
			var maxLength = data.max; // Cambiar al máximo de caracteres deseado
			if (valor.length > maxLength) {
				// Si el valor excede el máximo de caracteres, truncarlo
				valor = valor.slice(0, maxLength);
				data.input.closest('.field').transition({
					animation: 'shake',
					queue: false
				});
			}
			
			// Validar si el valor contiene solo letras mayúsculas, minúsculas, espacios y tildes
			if (/[^A-Za-z\sáéíóúÁÉÍÓÚ]/.test(valor)) {
				// Si contiene caracteres no permitidos, eliminarlos del valor
				valor = valor.replace(/[^A-Za-z\sáéíóúÁÉÍÓÚ]/g, '');
				data.input.closest('.field').transition({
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
	
	function obtenerRangoSemana(date) {
		
		let _select = new Date(date);
		
		let result = [];
		let dayOfWeek = date.getDay();
		let daysToThursday = (dayOfWeek >= 4) ? dayOfWeek - 4 : dayOfWeek + 3;
		date.setDate(date.getDate() - daysToThursday);
		
		let lastDayOfMonth = new Date(date.getFullYear(), date.getMonth() + 1, 0, date.getHours(), date.getMinutes(), 0);
		
		for (let i = 0; i < 7; i++) {
			let currentDate = new Date(date);
			if(_select > lastDayOfMonth && currentDate > lastDayOfMonth){
				result.push(currentDate);
			}
			
			if(_select <= lastDayOfMonth && currentDate <= lastDayOfMonth){
				
				result.push(currentDate);
				
				if (currentDate === lastDayOfMonth) {
					break;
				}
			}
			
			date.setDate(date.getDate() + 1);
			
		}
		
		return result;
		
	}
	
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
	
	
	//------------------------------------------------------------------------------------------------------------------------
	
	function FiltrosPersonalizados(){
		
		$('#flyoutCalendarios').flyout({
			autofocus: false
		}).flyout('toggle');

		
	}
	
	function descargarDocumentacion(){
		
		$.toast({
			class: 'success',
			message: 'Descargando...',
			icon: 'cloud download alternate',
			showProgress: 'bottom',
			classProgress: 'black'
		});
		
		$.fileDownload('/asistencia/wsg/procesos-listado-reserva/descargar-documentacion',{
			data:{},
			httpMethod: 'POST'
		});
		
	}
	
	
</script>

<style>
	.divider{
		background: transparent;
	}
	
	.k-grid {
    	width: 100%;
    	height: 100%;
	}

</style>