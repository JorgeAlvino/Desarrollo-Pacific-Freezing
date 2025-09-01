<div style="width: 100%; background: white; height: 100%;">
	<div class="ui top attached tabular menu" id="menuTotal">
		<a class="item violet" data-tab="gestiones"><i class="chalkboard icon"></i> Gestiones</a>
	  <a class="item teal" data-tab="registros"><i class="save icon"></i> Registros</a>
	  <a class="item right violet disabled" data-tab="duda"><i class="question circle outline icon"></i>&nbsp;Dudas</a>
	</div>
	<div class="ui bottom attached tab segment" data-tab="registros" style="height: calc(100% - 50px);">
		<h3 class="ui block header">
			Panel de Registros
		</h3>
		
		<div class="ui stackable menu" id="submenu">
			<a class="item teal" data-tab="conductores">Conductores&nbsp;&nbsp;&nbsp;<i class="users icon"></i></a>
			<a class="item teal" data-tab="unidades">Unidades&nbsp;&nbsp;&nbsp;<i class="truck icon"></i></a>
			<a class="item teal" data-tab="marcas">Marcas&nbsp;&nbsp;&nbsp;<i class="registered icon"></i></a>
			<a class="item teal" data-tab="rutas">Rutas&nbsp;&nbsp;&nbsp;<i class="map marked alternate icon"></i></a>
			<a class="item teal" data-tab="actividades">Actividades&nbsp;&nbsp;&nbsp;<i class="clipboard outline icon"></i></a>
			<a class="item teal" data-tab="tipos">Tipos&nbsp;&nbsp;&nbsp;<i class="stream icon"></i></a>
		</div>
		<div class="ui basic bottom attached tab fluid segment" data-tab="unidades" style="height: calc(60%);">
			<h3 class="ui header">
				<i class="truck icon"></i>
				<div class="content">
					Unidades
					<div class="sub header">Listado de Unidades</div>
				</div>
			</h3>
			<div id="ListadoUnidades" class=""></div>
		</div>
		<div class="ui basic bottom attached tab fluid segment" data-tab="conductores" style="height: calc(60%);">
			<h3 class="ui header">
				<i class="users icon"></i>
				<div class="content">
					Conductores
					<div class="sub header">Listado de Conductores</div>
				</div>
			</h3>
			<div id="ListadoConductores" class=""></div>
		</div>
		<div class="ui basic bottom attached tab fluid segment" data-tab="rutas" style="height: calc(60%);">
			<h3 class="ui header">
				<i class="map marked alternate icon"></i>
				<div class="content">
					Rutas
					<div class="sub header">Listado de Rutas</div>
				</div>
			</h3>
			<div id="ListadoRutas" class=""></div>
		</div>
		<div class="ui basic bottom attached tab segment" data-tab="actividades" style="height: calc(60%);">
			<h3 class="ui header">
				<i class="clipboard outline icon"></i>
				<div class="content">
					Actividades
					<div class="sub header">Listado de Actividades</div>
				</div>
			</h3>
			<div id="ListadoActividades" class=""></div>
		</div>
		<div class="ui basic bottom attached tab segment" data-tab="marcas" style="height: calc(60%);">
			<h3 class="ui header">
				<i class="registered icon"></i>
				<div class="content">
					Marcas
					<div class="sub header">Listado de Marcas</div>
				</div>
			</h3>
			<div id="ListadoMarcas" class=""></div>
		</div>
		<div class="ui basic bottom attached tab segment" data-tab="tipos" style="height: calc(60%);">
			<h3 class="ui header">
				<i class="stream icon"></i>
				<div class="content">
					Tipos
					<div class="sub header">Listado de Tipos</div>
				</div>
			</h3>
			<div id="ListadoTipos" class=""></div>
		</div>
	</div>
	<div class="ui bottom attached tab segment" data-tab="gestiones" style="height: calc(100% - 15%);">
		<h3 class="ui block header">
			Panel de Gestiones
		</h3>
		<div class="ui stackable menu" id="submenu_gestion">
			<a class="item teal" data-tab="gestion">Gestiones&nbsp;&nbsp;&nbsp;<i class="chalkboard icon"></i></a>
			<a class="item teal" data-tab="asistencias">Asistencias&nbsp;&nbsp;&nbsp;<i class="calendar check outline icon"></i></a>
			<a class="item right teal" data-tab="tarjetas">Tarjetas&nbsp;&nbsp;&nbsp;<i class="address book outline icon"></i></a>
		</div>
		<div class="ui basic bottom attached tab segment" data-tab="gestion" style="height: calc(60%);">
			<h3 class="ui header">
				<i class="chalkboard icon"></i>
				<div class="content">
					Gestiones
					<div class="sub header">Listado de Gestion</div>
				</div>
			</h3>
			<div id="ListadoGestiones" class=""></div>
		</div>
		<div class="ui basic bottom attached tab segment" data-tab="asistencias" style="height: calc(60%);">
			<h3 class="ui header">
				<i class="calendar check outline icon"></i>
				<div class="content">
					Asistencias
					<div class="sub header">Listado de Asistencia</div>
				</div>
			</h3>
		</div>
		<div class="ui basic bottom attached tab segment" data-tab="tarjetas" style="height: calc(60%);">
			<h3 class="ui header">
				<i class="stream icon"></i>
				<div class="content">
					Tarjetas
					<div class="sub header">Listado de Tarjetas</div>
				</div>
			</h3>
			<div id="ListadoTarjetas" class=""></div>
		</div>
	</div>
	<div class="ui bottom attached tab segment" data-tab="duda" style="height: calc(100% - 15%);">
	  <h1>Dudas</h1>
	</div>
	
</div>

<div class="ui modal" id="modalRegistro" style="max-height: 100%;">
	<div class="header">
		---
	</div>
	<div class="scrolling content" style="scrollbar-gutter: stable; max-width: none;">
		---
	</div>
	<div class="actions">
		<div class="ui green ok inverted button">
			<i class="save icon"></i>
			Guardar
		</div>
		<div class="ui red cancel inverted button">
			<i class="remove icon"></i>
			Cancelar
		</div>
	</div>
</div>

<div class="ui basic modal" id="ModalAccion" style="text-align: center;">
	<h2 class="ui icon header">
		<i class="exclamation triangle icon yellow"></i>
		<div class="content">
			---
		</div>
	</h2>
  <div class="actions">
    <div class="ui positive ok inverted button">
      <i class="checkmark icon"></i>
      Continuar
    </div>
    <div class="ui red cancel inverted button">
      <i class="times icon"></i>
      cancelar
    </div>
  </div>
</div>

<div class="ui basic inverted large modal" id="modalImagen">
	<i class="close icon"></i>
	<div class="header">---</div>
	<div class="image content">
		<img class="image" src="">
	</div>
</div>

<div class="ui basic inverted modal" id="modalVideo">
	<i class="close icon"></i>
	<div class="header"><small>Capturar bien la tarjeta para un mejor escaneo.</small></div>
	<div class="content">
		<div id="camara"></div>
	</div>
</div>

<!-- ____________________________Modal personalizado para registro de las gestiones ____________________________ -->

<div class="ui large modal" id="modalRegistroGestiones" style="max-height: 100%;">
	<h2 class="ui header">
		<i class="save icon"></i>
		<div class="content">
			Registro Gestión
		</div>
	</h2>
	<div class="scrolling content" style="scrollbar-gutter: stable; max-width: none;">
		
		<div class="ui two stackable cards">
			<div class="ui teal link card" >
				<div class="content">
					<h5 class="ui header">
						<i class="user icon"></i>
						<div class="content">
							Conductor
						</div>
					</h5>
					<div class="description">
						
						<div class="field">
							<select id="ListConductor" class="ui tiny segment" name="" data-type="" data-error=""></select>
						</div>
						
					</div>
				</div>
				<div class="extra content">
					<div class="center aligned author status">
						<i class="check square icon" style="visibility: visible;"></i> Estatus
					</div>
				</div>
			</div>
			
			<div class="ui teal link card">
				<div class="content">
					<h5 class="ui header">
						<i class="truck icon"></i>
						<div class="content">
							Unidad
						</div>
					</h5>
					<div class="description">
						
						<div class="field">
							<select id="ListUnidad" class="ui tiny segment" name="" data-type="" data-error=""></select>
						
						</div>
						
					</div>
				</div>
				<div class="extra content">
					<div class="center aligned author">
						<i class="check square icon" style="visibility: visible;"></i> Estatus
					</div>
				</div>
			</div>
		</div>
		
		<div class="ui two stackable cards">
			<div class="ui teal link card" >
				<div class="content">
					<h5 class="ui header">
						<i class="clipboard outline icon"></i>
						<div class="content">
							Actividad
						</div>
					</h5>
					<div class="description">
						
						<div class="field">
							<select id="ListActividad" class="ui tiny segment" name="" data-type="" data-error=""></select>
						
						</div>
						
					</div>
				</div>
				<div class="extra content">
					<div class="center aligned author">
						<i class="check square icon" style="visibility: visible;"></i> Estatus
					</div>
				</div>
			</div>
			
			<div class="ui teal link card">
				<div class="content">
					<h5 class="ui header">
						<i class="map marked icon"></i>
						<div class="content">
							Origen
						</div>
					</h5>
					<div class="description">
						
						<div class="field">
							<select id="ListOrigen" class="ui tiny segment" name="" data-type="" data-error=""></select>
						
						</div>
						
					</div>
				</div>
				<div class="extra content">
					<div class="center aligned author">
						<i class="check square icon" style="visibility: visible;"></i> Estatus
					</div>
				</div>
			</div>
		</div>
		
		<div class="ui fluid teal link card" >
			<div class="content">
				<h5 class="ui header">
					<i class="map marked alternate icon"></i>
					<div class="content">
						Destinos
					</div>
				</h5>
				<div class="description">
					<div class="field">
						<select id="ListDestino" class="ui tiny segment" name="" data-type="" data-error=""></select>
					</div>
				</div>
			</div>
			<div class="extra content">
				<div class="ui three top attached mini steps">
					<div class="completed step link">
						 <i class="truck icon"></i>
						<div class="content">
							<div class="title">Destino 1</div>
							<div class="description">Choose your shipping options</div>
						</div>
					</div>
					<div class="completed step link">
						<i class="truck icon"></i>
						<div class="content">
							<div class="title">Destino 2</div>
							<div class="description">Choose your shipping options</div>
						</div>
					</div>
					<div class="completed step link">
						<i class="truck icon"></i>
						<div class="content">
							<div class="title">destino 3</div>
							<div class="description">Choose your shipping options</div>
						</div>
					</div>
					<div class="step link">
						<div class="content">
							<div class="title">Destino 4</div>
							<div class="description">Choose your shipping options</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		
		<h4 class="ui horizontal divider header">
			<i class="list icon"></i>
			Revisión
		</h4>

		<div class="ui two stackable cards">
			<div class="ui teal link card" >
				<div class="content">
					<h5 class="ui header">
						<i class="tachometer alternate icon"></i>
						<div class="content">
							Kilometraje Inicial
						</div>
					</h5>
					<div class="description">
						
						<div class="ui fluid icon input">
							<input type="text" placeholder="Kilometraje Inicial">
						</div>
							
					</div>
				</div>
				<div class="extra content">
					<div class="center aligned author">
						<i class="check square icon" style="visibility: visible;"></i> Estatus
					</div>
				</div>
			</div>
			
			<div class="ui teal link card">
				<div class="content">
					<h5 class="ui header">
						<i class="gas pump icon"></i>
						<div class="content">
							Nivel de Combustible
						</div>
					</h5>
					<div class="description">
						
						<div class="ui basic center aligned  segments">
						 
						  <div class="ui horizontal equal width segments">
						    <div class="ui segment">
						      <div class="ui test slider checkbox">
									<input type="radio" class="" name="tipo_accion_activo" value="1">
									<label><b>Reserva</b></label>
								</div>
						    </div>
						    <div class="ui segment">
						      <div class="ui test slider checkbox">
									<input type="radio" class="" name="tipo_accion_activo" value="1">
									<label><b>1/4</b></label>
								</div>
						    </div>
						  </div>
						  <div class="ui horizontal equal width segments">
						    <div class="ui segment">
						      <div class="ui test slider checkbox">
									<input type="radio" class="" name="tipo_accion_activo" value="1">
									<label><b>1/2</b></label>
								</div>
						    </div>
						    <div class="ui segment">
						      <div class="ui test slider checkbox">
									<input type="radio" class="" name="tipo_accion_activo" value="1">
									<label><b>3/4</b></label>
								</div>
						    </div>
						  </div>
						  <div class="ui basic segment">
						    <div class="ui test slider checkbox">
									<input type="radio" class="" name="tipo_accion_activo" value="1">
									<label><b>Full</b></label>
								</div>
						  </div>
						</div>
						
					</div>
				</div>
				<div class="extra content">
					<div class="center aligned author">
						<i class="check square icon" style="visibility: visible;"></i> Estatus
					</div>
				</div>
			</div>
		</div>
		
		<div class="ui two stackable cards">
			<div class="ui teal link card" >
				<div class="content">
					<h5 class="ui header">
						<i class="user icon"></i>
						<div class="content">
							Conos
						</div>
					</h5>
					<div class="description">
						
						<div class="ui basic center aligned  segments">
						 
						  <div class="ui horizontal equal width segments">
						    <div class="ui segment">
						      <div class="ui test slider checkbox">
									<input type="radio" class="" name="tipo_accion_activo" value="1">
									<label><b>0</b></label>
								</div>
						    </div>
						    <div class="ui segment">
						      <div class="ui test slider checkbox">
									<input type="radio" class="" name="tipo_accion_activo" value="1">
									<label><b>1</b></label>
								</div>
						    </div>
						    <div class="ui segment">
						      <div class="ui test slider checkbox">
									<input type="radio" class="" name="tipo_accion_activo" value="1">
									<label><b>2</b></label>
								</div>
						    </div>
						  </div>
						</div>
						
					</div>
				</div>
				<div class="extra content">
					<div class="center aligned author">
						<i class="check square icon" style="visibility: visible;"></i> Estatus
					</div>
				</div>
			</div>
			
			<div class="ui teal link card">
				<div class="content">
					<h5 class="ui header">
						<i class="truck icon"></i>
						<div class="content">
							Tacos
						</div>
					</h5>
					<div class="description">
						
						<div class="ui basic center aligned  segments">
						 
						  <div class="ui horizontal equal width segments">
						    <div class="ui segment">
						      <div class="ui test slider checkbox">
									<input type="radio" class="" name="tipo_accion_activo" value="1">
									<label><b>0</b></label>
								</div>
						    </div>
						    <div class="ui segment">
						      <div class="ui test slider checkbox">
									<input type="radio" class="" name="tipo_accion_activo" value="1">
									<label><b>1</b></label>
								</div>
						    </div>
						    <div class="ui segment">
						      <div class="ui test slider checkbox">
									<input type="radio" class="" name="tipo_accion_activo" value="1">
									<label><b>2</b></label>
								</div>
						    </div>
						  </div>
						</div>
						
					</div>
				</div>
				<div class="extra content">
					<div class="center aligned author">
						<i class="check square icon" style="visibility: visible;"></i> Estatus
					</div>
				</div>
			</div>
		</div>
		
		<div class="ui two stackable cards">
			<div class="ui teal link card" >
				<div class="content">
					<h5 class="ui header">
						<i class="user icon"></i>
						<div class="content">
							Gata
						</div>
					</h5>
					<div class="description">
						
						<div class="ui basic center aligned  segments">
						 
						  <div class="ui horizontal equal width segments">
						    <div class="ui segment">
						      <div class="ui test slider checkbox">
									<input type="radio" class="" name="tipo_accion_activo" value="1">
									<label><b>Si</b></label>
								</div>
						    </div>
						    <div class="ui segment">
						      <div class="ui test slider checkbox">
									<input type="radio" class="" name="tipo_accion_activo" value="1">
									<label><b>No</b></label>
								</div>
						    </div>
						  </div>
						</div>
						
					</div>
				</div>
				<div class="extra content">
					<div class="center aligned author">
						<i class="check square icon" style="visibility: visible;"></i> Estatus
					</div>
				</div>
			</div>
			
			<div class="ui teal link card">
				<div class="content">
					<h5 class="ui header">
						<i class="truck icon"></i>
						<div class="content">
							Llave de Ruedas
						</div>
					</h5>
					<div class="description">
						
						<div class="ui basic center aligned  segments">
						 
						  <div class="ui horizontal equal width segments">
						    <div class="ui segment">
						      <div class="ui test slider checkbox">
									<input type="radio" class="" name="tipo_accion_activo" value="1">
									<label><b>Si</b></label>
								</div>
						    </div>
						    <div class="ui segment">
						      <div class="ui test slider checkbox">
									<input type="radio" class="" name="tipo_accion_activo" value="1">
									<label><b>No</b></label>
								</div>
						    </div>
						  </div>
						</div>
						
					</div>
				</div>
				<div class="extra content">
					<div class="center aligned author">
						<i class="check square icon" style="visibility: visible;"></i> Estatus
					</div>
				</div>
			</div>
		</div>
		
		<div class="ui two stackable cards">
			<div class="ui teal link card" >
				<div class="content">
					<h5 class="ui header">
						<i class="user icon"></i>
						<div class="content">
							Botiquin 
						</div>
					</h5>
					<div class="description">
						
						<div class="ui basic center aligned  segments">
						 
						  <div class="ui horizontal equal width segments">
						    <div class="ui segment">
						      <div class="ui test slider checkbox">
									<input type="radio" class="" name="tipo_accion_activo" value="1">
									<label><b>Vigente</b></label>
								</div>
						    </div>
						    <div class="ui segment">
						      <div class="ui test slider checkbox">
									<input type="radio" class="" name="tipo_accion_activo" value="1">
									<label><b>Vencido</b></label>
								</div>
						    </div>
						  </div>
						</div>
						
					</div>
				</div>
				<div class="extra content">
					<div class="center aligned author">
						<i class="check square icon" style="visibility: visible;"></i> Estatus
					</div>
				</div>
			</div>
			
			<div class="ui teal link card">
				<div class="content">
					<h5 class="ui header">
						<i class="truck icon"></i>
						<div class="content">
							Triangulo de Seguridad
						</div>
					</h5>
					<div class="description">
						
						<div class="ui basic center aligned  segments">
						 
						  <div class="ui horizontal equal width segments">
						    <div class="ui segment">
						      <div class="ui test slider checkbox">
									<input type="radio" class="" name="tipo_accion_activo" value="1">
									<label><b>Si</b></label>
								</div>
						    </div>
						    <div class="ui segment">
						      <div class="ui test slider checkbox">
									<input type="radio" class="" name="tipo_accion_activo" value="1">
									<label><b>No</b></label>
								</div>
						    </div>
						  </div>
						</div>
						
					</div>
				</div>
				<div class="extra content">
					<div class="center aligned author">
						<i class="check square icon" style="visibility: visible;"></i> Estatus
					</div>
				</div>
			</div>
		</div>
		
		<div class="ui two stackable cards">
			<div class="ui teal link card" >
				<div class="content">
					<h5 class="ui header">
						<i class="user icon"></i>
						<div class="content">
							Extintor 
						</div>
					</h5>
					<div class="description">
						
						<div class="ui basic center aligned  segments">
							<div class="ui segment">
						      <div class="ui fluid icon input">
								  <input type="text" placeholder="Codigo">
								  <i class="search icon"></i>
								</div>
						    </div>
						 
						  <div class="ui horizontal equal width segments">
						    <div class="ui segment">
						      <div class="ui test slider checkbox">
									<input type="radio" class="" name="tipo_accion_activo" value="1">
									<label><b>Vigente</b></label>
								</div>
						    </div>
						    <div class="ui segment">
						      <div class="ui test slider checkbox">
									<input type="radio" class="" name="tipo_accion_activo" value="1">
									<label><b>Vencido</b></label>
								</div>
						    </div>
						  </div>
						</div>
						
					</div>
				</div>
				<div class="extra content">
					<div class="center aligned author">
						<i class="check square icon" style="visibility: visible;"></i> Estatus
					</div>
				</div>
			</div>
			
			<div class="ui teal link card">
				<div class="content">
					<h5 class="ui header">
						<i class="truck icon"></i>
						<div class="content">
							Llante de Repuesto
						</div>
					</h5>
					<div class="description">
						
						<div class="ui basic center aligned  segments">
						 
						  <div class="ui horizontal equal width segments">
						    <div class="ui segment">
						      <div class="ui test slider checkbox">
									<input type="radio" class="" name="tipo_accion_activo" value="1">
									<label><b>Si</b></label>
								</div>
						    </div>
						    <div class="ui segment">
						      <div class="ui test slider checkbox">
									<input type="radio" class="" name="tipo_accion_activo" value="1">
									<label><b>No</b></label>
								</div>
						    </div>
						  </div>
						</div>
						
					</div>
				</div>
				<div class="extra content">
					<div class="center aligned author">
						<i class="check square icon" style="visibility: visible;"></i> Estatus
					</div>
				</div>
			</div>
		</div>
		
		<div class="ui two stackable cards">
			<div class="ui teal link card" >
				<div class="content">
					<h5 class="ui header">
						<i class="user icon"></i>
						<div class="content">
							Tarjeta de Propiedad 
						</div>
					</h5>
					<div class="description">
						
						  <div class="ui basic horizontal equal width segments">
						    <div class="ui basic segment">
						      <div class="ui test slider checkbox">
									<input type="radio" class="" name="tipo_accion_activo" value="1">
									<label><b>Si</b></label>
								</div>
						    </div>
						    <div class="ui basic segment">
						      <div class="ui test slider checkbox">
									<input type="radio" class="" name="tipo_accion_activo" value="1">
									<label><b>No</b></label>
								</div>
						    </div>
						  </div>
						</div>
						
					</div>

				<div class="extra content">
					<div class="center aligned author">
						<i class="check square icon" style="visibility: visible;"></i> Estatus
					</div>
				</div>
			</div>
			
			<div class="ui teal link card">
				<div class="content">
					<h5 class="ui header">
						<i class="truck icon"></i>
						<div class="content">
							Soat
						</div>
					</h5>
					<div class="description">
						
						<div class="ui basic center aligned  segments">
						 
						  <div class="ui horizontal equal width segments">
						    <div class="ui segment">
						      <div class="ui test slider checkbox">
									<input type="radio" class="" name="tipo_accion_activo" value="1">
									<label><b>Vigente</b></label>
								</div>
						    </div>
						    <div class="ui segment">
						      <div class="ui test slider checkbox">
									<input type="radio" class="" name="tipo_accion_activo" value="1">
									<label><b>Vencido</b></label>
								</div>
						    </div>
						  </div>
						</div>
						
					</div>
				</div>
				<div class="extra content">
					<div class="center aligned author">
						<i class="check square icon" style="visibility: visible;"></i> Estatus
					</div>
				</div>
			</div>
		</div>
		
		<div class="ui two stackable cards">
			<div class="ui teal link card" >
				<div class="content">
					<h5 class="ui header">
						<i class="user icon"></i>
						<div class="content">
							Revisión Tecnica
						</div>
					</h5>
					<div class="description">
						
						  <div class="ui basic horizontal equal width segments">
						    <div class="ui basic segment">
						      <div class="ui test slider checkbox">
									<input type="radio" class="" name="tipo_accion_activo" value="1">
									<label><b>Vigente</b></label>
								</div>
						    </div>
						    <div class="ui basic segment">
						      <div class="ui test slider checkbox">
									<input type="radio" class="" name="tipo_accion_activo" value="1">
									<label><b>Vencido</b></label>
								</div>
						    </div>
						  </div>
						</div>
						
					</div>

				<div class="extra content">
					<div class="center aligned author">
						<i class="check square icon" style="visibility: visible;"></i> Estatus
					</div>
				</div>
			</div>
			
			<div class="ui teal link card">
				<div class="content">
					<h5 class="ui header">
						<i class="truck icon"></i>
						<div class="content">
							Espejos
						</div>
					</h5>
					<div class="description">
						
						<div class="ui basic center aligned  segments">
						 
						  <div class="ui basic horizontal equal width segments">
						    <div class="ui basic segment">
						      <div class="ui test slider checkbox">
									<input type="radio" class="" name="tipo_accion_activo" value="1">
									<label><b>Operativo</b></label>
								</div>
						    </div>
						    <div class="ui basic segment">
						      <div class="ui fluid icon input">
								  <input type="text" placeholder="Cuantos">
								  <i class="search icon"></i>
								</div>
						    </div>
						  </div>
						  <div class="ui basic horizontal equal width segments">
						    <div class="ui basic segment">
						      <div class="ui test slider checkbox">
									<input type="radio" class="" name="tipo_accion_activo" value="1">
									<label><b>Inoperativo</b></label>
								</div>
						    </div>
						    <div class="ui basic segment">
						      <div class="ui fluid icon input">
								  <input type="text" placeholder="Cuantos">
								  <i class="search icon"></i>
								</div>
						    </div>
						  </div>
						</div>
						
					</div>
				</div>
				<div class="extra content">
					<div class="center aligned author">
						<i class="check square icon" style="visibility: visible;"></i> Estatus
					</div>
				</div>
			</div>
		</div>
		
		<div class="ui two stackable cards">
			<div class="ui teal link card" >
				<div class="content">
					<h5 class="ui header">
						<i class="user icon"></i>
						<div class="content">
							Luces
						</div>
					</h5>
					<div class="description">
						
						  <div class="ui basic horizontal wrapping segments">
						    <div class="ui basic segment">
						      <div class="ui test slider checkbox">
									<input type="radio" class="" name="tipo_accion_activo" value="1">
									<label><b>Operativos</b></label>
								</div>
						    </div>
						    <div class="ui basic segment">
						      <div class="ui test slider checkbox">
									<input type="radio" class="" name="tipo_accion_activo" value="1">
									<label><b>Inoperativos</b></label>
								</div>
						    </div>
						  </div>
						</div>
						
					</div>

				<div class="extra content">
					<div class="center aligned author">
						<i class="check square icon" style="visibility: visible;"></i> Estatus
					</div>
				</div>
			</div>
			
		</div>
		
		
	</div>
	<div class="actions">
		<div class="ui green ok inverted button">
			<i class="save icon"></i>
			Guardar
		</div>
		<div class="ui red cancel inverted button">
			<i class="remove icon"></i>
			Cancelar
		</div>
	</div>
</div>


<!-- __________________________________________________________________________________________________________ -->

<div class="ui basic fullscreen modal" id="modalTarjetasTransporte">
	
	<h3 class="ui icon header">
		<i class="settings icon"></i>
		<div class="content">
			Gestor de Tarjetas
		</div>
	</h3>
	
	<div class="content">
		
		<div class="ui horizontal two doubling cards">
		
			<div class="ui card">
				<div class="content">
					<div class="ui small fluid vertical menu">
						<a class="item">
							<div class="ui label" id="label_total_lima">-</div>
							<h5><b>Lima</b></h5>
						</a>
						<a class="item">
							<div class="ui green label looping pulsating transition" id="label_activos_lima">-</div>
							Activos
						</a>
						<a class="item">
							<div class="ui red label looping pulsating transition" id="label_eliminados_lima">-</div>
							Eliminados
						</a>
						<a class="item">
							<div class="ui teal label looping pulsating transition" id="label_en_uso_lima">-</div>
							En Uso
						</a>
						<a class="item">
							<div class="ui blue label looping pulsating transition" id="label_disponibles_lima">-</div>
							Disponible
						</a>
						<div class="item">
							
							<div class="two ui buttons">
								<button class="ui teal labeled icon button btnLiberarTarjetas" data-loc="1">
									<i class="check icon"></i>
									Liberar
								</button>
								<button class="ui red right labeled icon button" onclick="EliminarTarjetas($(this));" data-loc="1">
									<i class="times icon"></i>
									Eliminar
									</button>
							</div>
							
							<div class="two ui buttons">
								<button class="ui blue labeled icon button" onclick="GenerarTarjetas($(this));" data-loc="1">
									<i class="sync icon"></i>
									Generar
								</button>
								<button class="ui green right labeled icon button" onclick="ImprimirTarjetas($(this));" data-loc="1">
									<i class="print icon"></i>
									Imprimir
								</button>
							</div>
							
						</div>
					</div>
				</div>
			</div>
			
			<div class="ui card">
				<div class="content">
					<div class="ui small fluid vertical menu">
						<a class="item">
							<div class="ui label" id="label_total_paita">-</div>
							<h5><b>Paita</b></h5>
						</a>
						<a class="item">
							<div class="ui green label looping pulsating transition" id="label_activos_paita">-</div>
							Activos
						</a>
						<a class="item">
							<div class="ui red label looping pulsating transition" id="label_eliminados_paita">-</div>
							Eliminados
						</a>
						<a class="item">
							<div class="ui teal label looping pulsating transition" id="label_en_uso_paita">-</div>
							En Uso
						</a>
						<a class="item">
							<div class="ui blue label looping pulsating transition" id="label_disponibles_paita">-</div>
							Disponibles
						</a>
						<div class="item">
							
							<div class="two ui buttons">
								<button class="ui teal labeled icon button btnLiberarTarjetas" data-loc="2">
									<i class="check icon"></i>
									Liberar
								</button>
								<button class="ui red right labeled icon button" onclick="EliminarTarjetas($(this));" data-loc="2">
									<i class="times icon"></i>
									Eliminar
									</button>
							</div>
							
							<div class="two ui buttons">
								<button class="ui blue labeled icon button" onclick="GenerarTarjetas($(this));" data-loc="2">
									<i class="sync icon"></i>
									Generar
								</button>
								<button class="ui green right labeled icon button" onclick="ImprimirTarjetas($(this));" data-loc="2">
									<i class="print icon"></i>
									Imprimir
								</button>
							</div>
							
						</div>
					</div>
				</div>
			</div>
			
			<div class="ui card">
				<div class="content">
					<div class="ui small fluid vertical menu">
						<a class="item">
							<div class="ui label" id="label_total_sullana">-</div>
							<h5><b>Sullana</b></h5>
						</a>
						<a class="item">
							<div class="ui green label looping pulsating transition" id="label_activos_sullana">-</div>
							Activos
						</a>
						<a class="item">
							<div class="ui red label looping pulsating transition" id="label_eliminados_sullana">-</div>
							Eliminados
						</a>
						<a class="item">
							<div class="ui teal label looping pulsating transition" id="label_en_uso_sullana">-</div>
							En Uso
						</a>
						<a class="item">
							<div class="ui blue label looping pulsating transition" id="label_disponibles_sullana">-</div>
							Disponibles
						</a>
						<div class="item">
							
							<div class="two ui buttons">
								<button class="ui teal labeled icon button btnLiberarTarjetas" data-loc="3">
									<i class="check icon"></i>
									Liberar
								</button>
								<button class="ui red right labeled icon button" onclick="EliminarTarjetas($(this));" data-loc="3">
									<i class="times icon"></i>
									Eliminar
									</button>
							</div>
							
							<div class="two ui buttons">
								<button class="ui blue labeled icon button" onclick="GenerarTarjetas($(this));" data-loc="3">
									<i class="sync icon"></i>
									Generar
								</button>
								<button class="ui green right labeled icon button" onclick="ImprimirTarjetas($(this));" data-loc="3">
									<i class="print icon"></i>
									Imprimir
								</button>
							</div>
							
						</div>
					</div>
				</div>
			</div>
			
			<div class="ui card">
				<div class="content">
					<div class="ui small fluid vertical menu">
						<a class="item">
							<div class="ui label" id="label_total_chalacala">-</div>
							<h5><b>Chalacala</b></h5>
						</a>
						<a class="item">
							<div class="ui green label looping pulsating transition" id="label_activos_chalacala">-</div>
							Activos
						</a>
						<a class="item">
							<div class="ui red label looping pulsating transition" id="label_eliminados_chalacala">-</div>
							Eliminados
						</a>
						<a class="item">
							<div class="ui teal label looping pulsating transition" id="label_en_uso_chalacala">-</div>
							En Uso
						</a>
						<a class="item">
							<div class="ui blue label looping pulsating transition" id="label_disponibles_chalacala">-</div>
							Disponibles
						</a>
						<div class="item">
							
							<div class="two ui buttons">
								<button class="ui teal labeled icon button btnLiberarTarjetas" data-loc="4">
									<i class="check icon"></i>
									Liberar
								</button>
								<button class="ui red right labeled icon button" onclick="EliminarTarjetas($(this));" data-loc="4">
									<i class="times icon"></i>
									Eliminar
									</button>
							</div>
							
							<div class="two ui buttons">
								<button class="ui blue labeled icon button" onclick="GenerarTarjetas($(this));" data-loc="4">
									<i class="sync icon"></i>
									Generar
								</button>
								<button class="ui green right labeled icon button" onclick="ImprimirTarjetas($(this));" data-loc="4">
									<i class="print icon"></i>
									Imprimir
								</button>
							</div>
							
						</div>
					</div>
				</div>
			</div>
		
		</div>
		
	</div>
</div>

<script type="x-kendo/template" id="tplToolsPermisos">

	<button class="ui looping pulsating transition teal right labeled icon button" onclick="ModalRegistro();">
		<i class="plus icon"></i>
		Nuevo Permiso
	</button>
	
</script>

<script src="https://cdn.jsdelivr.net/npm/quagga/dist/quagga.min.js"></script>

<script type="text/javascript" charset="utf-8">

	kendo.culture("es-PE");
	
	function modalRegistroGestiones(){
		
		$("#modalRegistroGestiones").modal({
			autofocus : false,
		}).modal('show');
	}
	
	
	function AbrirCamara(input){
		
		$("#modalVideo").modal({
			closable: false,
			allowMultiple: true,
			onShow: function(){
				
				Quagga.init({
				    inputStream: {
				        name: "Live",
				        type: "LiveStream",
				        target: document.querySelector('#camara'), // Elemento de video donde se mostrará la vista previa de la cámara
				        constraints: {
				            facingMode: "environment", // Utilizar cámara trasera
				        },
				    },
				    decoder: {
				        readers: ["code_128_reader"] // Tipos de códigos de barras a detectar
				    }
				}, function (err) {
				    if (err) {
				        console.error('Error al iniciar Quagga:', err);
				        return;
				    }
				    console.log('Quagga iniciado correctamente');
				    Quagga.start(); // Iniciar el escaneo
				});
				
			}
		}).modal('show');
		
		
		
		Quagga.onDetected(function (result) {
	    	var code = result.codeResult.code;
	    	
	    	input.parent().find('input').val(code);
	    	Quagga.stop();
	    	
	    	$('#modalVideo').modal('hide');
	    	
		});
	}
	
	
	
	function InputsGestion(){
		
		console.log('modal');
		
		ModalRegistro({
			modal: {
				tableKendo: 'ListadoGestiones',
				size: 'large',
				input: $("#modalRegistro"),
				title: 'Nuevo registro',
				approve: {
					table: 'gestion'
				}
			},
			campos: {
				uno: {
					cantidad: 'two',
					inputs: {
						Conductor: {
							id: 'Conductor',
							name: 'tran_gest__tran_con_id',
							type: 'select',
							format: 'select',
							sync: {
								url: '/tareas/wsg/procesos-transporte/list-conductores',
								text: 'tran_con_nombres',
								value: 'tran_con_id',
								label: 'Conductor',
								option: '-- Seleccione --'
							},
							error: 'Seleccione el Conductor'
						},
						Unidad: {
							id: 'Unidad',
							name: 'tran_gest__tran_uni_id',
							type: 'select',
							format: 'select',
							sync: {
								url: '/tareas/wsg/procesos-transporte/list-unidades',
								text: 'tran_uni_placa',
								value: 'tran_uni_id',
								label: 'Unidad',
								option: '-- Seleccione --'
							},
							error: 'Seleccione la Unidad'
						}
					}
				},
				dos: {
					id: 'Actividad',
					name: 'tran_gest__tran_act_id',
					type: 'select',
					format: 'select',
					sync: {
						url: '/tareas/wsg/procesos-transporte/list-actividades',
						text: 'tran_act_name',
						value: 'tran_act_id',
						label: 'Actividad',
						option: '-- Seleccione --'
					},
					error: 'Seleccione la Actividad'
				},
				tres:{
					cantidad: 'two',
					inputs: {
						Origen: {
							id:'Origen',
							name: 'tran_gest__tran_rut_id__origen',
							type: 'select',
							format: 'select',
							sync: {
								url: '/tareas/wsg/procesos-transporte/list-rutas',
								text: 'tran_rut_name',
								value: 'tran_rut_id',
								label: 'Origen',
								option: '-- Seleccione --'
							},
							error: 'Seleccione el Origen'
						},
						Destino: {
							id: 'Destino',
							name: 'tran_gest__tran_rut_id__destino',
							type: 'select',
							format: 'select',
							sync:{
								url: '/tareas/wsg/procesos-transporte/list-rutas',
								text: 'tran_rut_name',
								value: 'tran_rut_id',
								label: 'Destino',
								option: '-- Seleccione --'
							},
							error: 'Seleccione el Destino'
						}
					}
				},
				hr: {
					divider: true,
					title: 'Los detalles de la Revisión vehicular'
				},
				cinco: {
					type: 'template',
					template: '<label><b>Verificación</b></label><div class="ui four column center aligned stackable divided grid segment">'+
								'<div class="column"><div class="ui test toggle checkbox"><input type="checkbox" name="extintor"><label>Extintor</label></div></div>'+
								'<div class="column"><div class="ui test toggle checkbox"><input type="checkbox" name="cono"><label>Cono</label></div></div>'+
								'<div class="column"><div class="ui test toggle checkbox"><input type="checkbox" name="triangulo"><label>Triangulo</label></div></div>'+
								'<div class="column"><div class="ui test toggle checkbox"><input type="checkbox" name="botiquin"><label>Botiquin</label></div></div></div>'
				},
				cuatro:{
					cantidad: 'two',
					inputs:{
						Tarjeta: {
							type: 'template',
							template: '<div class="field"><label>Tarjeta Transporte</label><div class="ui action fluid input"><input type="text" placeholder="Tarjeta Transporte" data-error="Escanee la Tarjeta"><button class="ui teal right labeled icon button" onclick="AbrirCamara($(this));"><i class="barcode icon"></i>Camara</button></div></div>'
						},
						Kilometraje: {
							id: 'Kilometraje',
							name: 'kilometraje',
							type: 'text',
							format: 'text',
							label: 'Kilometraje de Salida',
							error: 'Ingrese el Kilometraje de salida',
							validation: 'numerico',
							max: 10
						}
					}
				}
			}
		});
	}
	
	function InputsUnidad(){
		
		ModalRegistro({
			modal: {
				tableKendo: 'ListadoUnidades',
				input: $("#modalRegistro"),
				title: 'Registro de la Unidad',
				approve: {
					table: 'unidad'
				}
			},
			campos: {
				uno: {
					cantidad: 'two',
					inputs: {
						Placa: {
							id: 'Placa',
							name: 'tran_uni_placa',
							type: 'text',
							label: 'Placa de la Unidad',
							error: 'Ingrese la Placa'
						},
						Modelo: {
							id: 'Modelo',
							name: 'tran_uni_modelo',
							type: 'text',
							label: 'Modelo de la Unidad',
							error: 'Ingrese el Modelo'
						}
					}
				},
				dos: {
					cantidad : 'two',
					inputs: {
						Color: {
							id: 'Color',
							name: 'tran_uni_color',
							type: 'text',
							label: 'Color de la Unidad',
							error: 'Ingrese el Color'
						},
						Año: {
							id: 'Año',
							name: 'tran_uni_año',
							type: 'date',
							label: 'Año de la Unidad',
							format: 'year',
							error: 'Seleccione el Año'
						}
					}
				},
				tres: {
					cantidad: 'two',
					inputs: {
						Tipo: {
							id: 'Tipo',
							name: 'tran_uni_tipo_id',
							type: 'select',
							format: 'select',
							sync: {
								url:'/tareas/wsg/procesos-transporte/list-tipos',
								text: 'tran_tip_name',
								value: 'tran_tip_id',
								label: 'Tipo de la Unidad',
								option: '-- Seleccione --',
							},
							error: 'Seleccione el Tipo'
						},
						Marca: {
							id: 'Marca',
							name: 'tran_uni_marca_id',
							type: 'select',
							format: 'select',
							sync: {
								url: '/tareas/wsg/procesos-transporte/list-marcas',
								text: 'tran_marc_name',
								value: 'tran_marc_id',
								label: 'Marca de la Unidad',
								option: '-- Seleccione --'
							},
							error: 'Seleccione la Marca'
						},
					}
				},
				cuatro: {
					cantidad: 'two',
					inputs: {
						NumeroSoat: {
							id: 'NumeroSoat',
							name: 'tran_uni_num_soat',
							type: 'text',
							label: 'Numero Soat',
							error: 'Ingrese el Numero Soat',
							validation: 'numerico',
							max: 10
						},
						VencimientoSoat: {
							id: 'VencimientoSoat',
							name: 'tran_uni_vto_soat',
							type: 'date',
							label: 'Vencimiento Soat',
							format: 'date',
							error: 'Ingrese el vencimiento Soat'
						}
					}
				},
				cinco: {
					cantidad: 'two',
					inputs: {
						VencimientoSeguroVehicular: {
							id: 'VencimientoSeguroVehicular',
							name: 'tran_uni_vto_seguro_vehicular',
							type: 'date',
							label: 'Vencimiento Seguro Vehicular',
							format: 'date',
							error: 'Ingrese el Vencimiento Seguro Vehicular'
						},
						VencimientoRevisioinTecnica: {
							id: 'VencimientoRevisionTecnica',
							name: 'tran_uni_vto_revision_tecnica',
							type: 'date',
							label: 'Vencimiento Revisión Tecnica',
							format: 'date',
							error: 'Ingrese el Vencimiento Revisión Tecnica'
						}
					}
				},
				seis:{
					id: 'ImagenUnidad',
					name: 'imagen_unidad',
					nameFile: 'tran_uni_file_temp',
					nameName: 'tran_uni_file_nombre',
					nameExt: 'tran_uni_file_extencion',
					required: false,
					type: 'file',
					format: 'file',
					label: 'Imagenes de la Unidad',
					error: 'Subir Imagenes de la Unidad',
					sync: {
						typeFile: 1
					}
				}
			}
		});
	}
	
	function InputsConductor(){
		
		ModalRegistro({
			modal: {
				tableKendo: 'ListadoConductores',
				size: 'large',
				input: $("#modalRegistro"),
				title: 'Registro del Conductor',
				approve: {
					table: 'conductor'
				}
			},
			campos: { 
				uno: {
					cantidad: 'two',
					inputs: {
						Nombres:{
							id: 'Nombres',
							name: 'tran_con_nombres',
							type: 'text',
							label: 'Nombres del Conductor',
							icon: 'user',
							error: 'Ingrese el Nombre',
							validation: 'texto',
							max: 200
						},
						Paterno:{
							id: 'Paterno',
							name: 'tran_con_apellido_paterno',
							type: 'text',
							label: 'Apellido Paterno del Conductor',
							icon: 'user',
							error: 'Ingrese el Apellido Paterno',
							validation: 'texto',
							max : 200
						},
					}
				},
				dos: {
					cantidad: 'two',
					inputs: {
						Materno: {
							id: 'Materno',
							name: 'tran_con_apellido_materno',
							type: 'text',
							label: 'Apellido Materno del Conductor',
							icon: 'user',
							error: 'Ingrese el Apellido Materno',
							validation: 'texto',
							max : 200
						},
						Dni:{
							id: 'DNI',
							name: 'tran_con_dni',
							type: 'text',
							label: 'Dni del Conductor',
							icon: 'money check',
							error: 'Ingrese el DNI',
							validation: 'numerico',
							max: 8
						}
					}
				},
				tres: {
					cantidad: 'two',
					inputs: {
						Direccion: {
							id: 'Direccion',
							name: 'tran_con_direccion',
							type: 'text',
							label: 'Direccion',
							error: 'ingrese la Direccion'
						},
						Celular: {
							id: 'Celular',
							name: 'tran_con_celular',
							label: 'Celular',
							type: 'text',
							error:' Ingrese el Celular',
							validation: 'numerico',
							max: 9
						}
					}
				},
				hr: {
					divider: true,
					title: 'Licencia',
					icon: 'money check'
				},
				cuatro: {
					cantidad: 'three',
					inputs: {
						Licencia: {
							id: 'Licencia',
							name: 'tran_con_num_licencia',
							type: 'text',
							label: 'N° de Licencia',
							error: 'Ingrese la licencia',
							validation: 'numericotexto',
							max: 10
						},
						Clase: {
							id: 'Clase',
							name: 'tran_con_clase_licencia',
							type: 'text',
							label: 'Clase',
							error: 'Ingrese la Clase de la Licencia',
							validation: 'texto',
							max: 1
						},
						Categoria:{
							id: 'Categoria',
							name: 'tran_con_categoria_licencia',
							type: 'text',
							label: 'Categoria',
							error: 'Ingrese la Categoria de la licencia',
							validation: 'texto',
							max: 10
						}
					}
				},
				cinco: {
					cantidad: 'two',
					inputs: {
						FechaExpedicion: {
							id: 'FechaExpedicion',
							name: 'tran_con_expedicion_licencia',
							type: 'date',
							label: 'Fecha Expedición',
							error: 'Ingrese la fecha de Expedición',
							format: 'date',
							formarter: 'DD/MM/YYYY'
						},
						FechaRevalidacion: {
							id: 'FechaRevalidacion',
							name: 'tran_con_revalidacion_licencia',
							type: 'date',
							label: 'Fecha Revalidación',
							error: 'Ingrese la Fecha de Revalidación',
							format: 'date',
							formarter: 'DD/MM/YYYY'
						}
					}
				},
				hr2: {
					divider: true,
					title: 'Imagenes',
					icon: 'photo video'
				},
				seis: {
					cantidad: 'two',
					inputs: {
						LicenciaConductor: {
							id: 'LicenciaConductor',
							name: 'licencia',
							nameFile: 'tran_con_file_temp',
							nameName: 'tran_con_file_nombre',
							nameExt: 'tran_con_file_extencion',
							required: false,
							type: 'file',
							format: 'file',
							label: 'Imagenes de Licencia',
							error: 'Subir Imagenes de la Licencia',
							sync: {
								typeFile: 1,
								multiple: true
							}
						},
						ImagenConductor: {
							id: 'ImagenConductor',
							name: 'imagen_conductor',
							nameFile: 'tran_con_temp_foto_perfil',
							nameName: 'tran_con_name_foto_perfil',
							nameExt: 'tran_con_extencion_foto_perfil',
							required: false,
							type: 'file',
							format: 'image',
							label: 'Imagenes del Conductor',
							error: 'Subir Imagenes del Conductor',
							sync: {
								typeFile: 1,
								multiple: false
							}
						}
					}
					
				}
			}
			
		});
		
	}
	
	function InputsActividad(){
		
		ModalRegistro({
			modal: {
				tableKendo: 'ListadoActividades',
				input: $("#modalRegistro"),
				title: 'Registro de Actividad',
				approve: {
					table: 'actividad'
				}
			},
			campos:{
				uno: {
					id: 'Actividad',
					name: 'tran_act_name',
					type: 'text',
					label: 'Nombre de la Actividad',
					icon: 'info circle',
					error: 'Ingrese la Actividad'
				}
			}
		});
	}
	
	function InputsMarca(){
		
		ModalRegistro({
			modal: {
				tableKendo: 'ListadoMarcas',
				input: $("#modalRegistro"),
				title: 'Registro de Marca',
				approve: {
					table: 'marca'
				}
			},
			campos: {
				uno: {
					id: 'Marca',
					name: 'tran_marc_name',
					type: 'text',
					label: 'Nombre de la Marca',
					icon: 'info circle',
					error: 'Ingrese la Marca'
				}
			}
		});
	}
	
	function InputsRuta(){
		
		ModalRegistro({
			modal: {
				tableKendo: 'ListadoRutas',
				input: $("#modalRegistro"),
				title: 'Registro de Ruta',
				approve: {
					table: 'ruta'
				}
			},
			campos: {
				uno: {
					id: 'Ruta',
					name: 'tran_rut_name',
					type: 'text',
					label: 'Nombre de la Ruta',
					icon: 'info circle',
					error: 'Ingrese la Ruta'
				}
			}
		});
	}
	
	function InputsTipo(){
		
		ModalRegistro({
			modal: {
				tableKendo: 'ListadoTipos',
				input: $("#modalRegistro"),
				title: 'Registro del Tipo',
				approve: {
					table: 'tipo',
				}
			},
			campos: {
				uno: {
					id: 'Tipo',
					name: 'tran_tip_name',
					type: 'text',
					label: 'Nombre del Tipo',
					icon: 'info circle',
					error: 'Ingrese el Tipo'
				}
			}
		});
	}
	
	
	function ModalRegistro(data){
		
		let sync = {};
		
		data.modal.input.removeClass();
		
		data.modal.input.addClass('ui modal');
		
		if(data.modal.size){
			
			data.modal.input.addClass(data.modal.size);
	
		}
		
		data.modal.input.modal({
			autofocus: false,
			closable: false,
			onApprove: function(){
				
				ValidarDatos(data.modal);
				
				return false;
				
			}
		}).modal('show');
		
		data.modal.input.find('.header').text(data.modal.title);
		
		data.modal.input.find('.content').empty();
		
		let input = '<div class="ui form">';
		
		$.each(data.campos, function(key, element) { 
			
			if(element.cantidad){
				
				input += '<div class="'+element.cantidad+' fields">';
				
				$.each(element.inputs, function(key, element) { 
					
					(element.type == 'text') ? 	input += inputText(element) : '';
					if(element.type == 'date'){
						
						input += inputDate(element);
						sync[key+'_'+element.type] = { id: element.id, tipo: element.type , format: element.format, formarter: element.formarter };
						
					}
					
					if(element.type == 'select'){
						
						input += inputSelect(element);
						sync[key+'_'+element.type] = { id: element.id, tipo: element.type,  text: element.sync.text, value: element.sync.value, url: element.sync.url, option: element.sync.option, label: element.sync.label };
					}
					
					if(element.type == 'file'){
						input += inputFile(element);
						sync[key+'_'+element.type] = { id: element.id, tipo: element.type, typeFile: element.sync.typeFile, multiple: element.sync.multiple };
					}
					
					if(element.type == 'template'){
						input += element.template;
					}
					
					//----------//
					
					if(element.validation == 'numerico'){
						sync[key+'_'+element.validation] = { id: element.id, validation: element.validation, max: element.max };
					}
					
					if(element.validation == 'texto'){
						sync[key+'_'+element.validation] = { id: element.id, validation: element.validation, max: element.max };
					}
					
					if(element.validation == 'numericotexto'){
						sync[key+'_'+element.validation] = { id: element.id, validation: element.validation, max: element.max};
					}
					
				});
				
				input += '</div>';
			}else{
				
				(element.type == 'text') ? 	input += inputText(element) : '';
				if(element.type == 'date'){
					input += inputDate(element);
					sync[key+'_'+element.type] = { id: element.id, tipo: element.type , format: element.format, formarter: element.formarter};
				}
				
				if(element.type == 'select'){
					
					input += inputSelect(element);
					sync[key+'_'+element.type] = { id: element.id, tipo: element.type,  text: element.sync.text, value: element.sync.value, url: element.sync.url, option: element.sync.option, label: element.sync.label };
				}
				
				if(element.type == 'file'){
					input += inputFile(element);
					sync[key+'_'+element.type] = { id: element.id, tipo: element.type, typeFile: element.sync.typeFile, multiple: element.sync.multiple};
				}
				
				if(element.type == 'template'){
					input += element.template;
				}
				
				//----------------//
				
				if(element.validation == 'numerico'){
					sync[key+'_'+element.validation] = { id: element.id, validation: element.validation, max: element.max };
				}
				if(element.validation == 'texto'){
					sync[key+'_'+element.validation] = { id: element.id, validation: element.validation, max: element.max};
				}
				
				if(element.validation == 'numericotexto'){
					sync[key+'_'+element.validation] = { id: element.id, validation: element.validation, max: element.max};
				}
				
			}
			
			if(element.divider == true){
				
				input += '<h4 class="ui horizontal divider header"><i class="'+element.icon+' icon"></i>'+element.title+'</h4>';
				
			}
		});
		
		input += '</div>';
			
		data.modal.input.find('.content').append(input); 
		
		if(sync != ''){
			
			$.each(sync, function(key, element) { 
				
				switch(element.tipo){
					case 'date':
						InputDateTime({ input: $("#"+element.id), type: element.format, formarter: element.formarter });
						break;
					case 'select':
						kendoDropDownList({ input: $("#"+element.id), text: element.text , value: element.value , url: element.url , option: element.option , label: element.label });
						break;
					case 'file':
						SubirArchivosTemporales($("#"+element.id), element.typeFile, element.multiple);
						break;
				}
				
				switch(element.validation){
					case 'numerico':
						ValidacionNumerico({ input: $("#"+element.id), max: element.max });
						break;
					case 'texto':
						ValidacionTexto({ input: $("#"+element.id), max: element.max });
						break;
					case 'numericotexto':
						ValidacionNumericoTexto({ input: $("#"+element.id), max: element.max });
						break;
				}
				
			});
			
		}
		
	}
	
	function inputText(data){
		
		let input = '';
		
		let clases = (data.class) ? data.class : '';
		
		 clases += (data.required == false) ? ' noObligatorio' : ' Obligatorio';
		
		input += '<div class="field"><label>'+data.label+'</label>';
		
		(data.icon) ? input += '<div class="ui fluid left icon input"> <i class="'+data.icon+' icon"></i>' : input += '<div class="ui fluid input">';
		
		input += '<input type="text" placeholder="'+data.label+'" id="'+data.id+'" name="'+data.name+'" class="'+clases+'" data-type="text" data-error="'+data.error+'"></div></div>';
	
		return input;
		
	}
	
	function inputDate(data){
		
		let input = '';
		
		let clases = (data.class) ? data.class : '';
		
		 clases += (data.required == false) ? ' noObligatorio' : ' Obligatorio';
		
		input += '<div class="field"><label>'+data.label+'</label>';
		
		input += '<div class="ui calendar" id="'+data.id+'">';
		
		input += '<div class="ui input left icon"><i class="calendar icon"></i>';
		
		input += '<input type="text" placeholder="'+data.label+'" readonly  class="" data-error="'+data.error+'">';
		
		input += '</div>';
		input += '</div>';
		input += '<input type="hidden" id="format_'+data.id+'" readonly name="'+data.name+'" class="'+clases+'" data-type="'+data.format+'" data-error="'+data.error+'">';
		input += '</div>';
		
		return input;
		
	}
	
	function inputSelect(data){
		
		let input = '';
		
		let clases = (data.class) ? data.class : '';
		
		 clases += (data.required == false) ? ' noObligatorio' : ' Obligatorio';
		
		input += '<div class="field">';
		
		input += '<select id="'+data.id+'" class="ui tiny segment '+clases+'" name="'+data.name+'" data-type="'+data.format+'" data-error="'+data.error+'"></select>'
		
		input += '</div>';
		
		return input;
	}
	
	function inputFile(data){
		
		let input = '';
		
		let clases = (data.class) ? data.class : '';
		
		clases += (data.required == false) ? ' noObligatorio' : ' Obligatorio';
		
		input += '<div class="field"><label>'+data.label+'</label>';
		
		input += '<label for="'+data.id+'" class="ui teal icon button"><i class="file icon"></i>Subir Archivos</label>';
		
		input += '<input type="file" id="'+data.id+'" name="'+data.name+'" class="ui invisible error file input" data-error="'+data.error+'" >';
		
		input += '<input type="hidden" name="'+data.nameFile+'" id="'+data.id+'_File" class="'+clases+'" data-type="'+data.format+'" data-error="'+data.error+'"/>';
		input += '<input type="hidden" name="'+data.nameName+'" id="'+data.id+'_Name" class="'+clases+'" data-error="'+data.error+'"/>';
		input += '<input type="hidden" name="'+data.nameExt+'" id="'+data.id+'_Ext" class="'+clases+'" data-error="'+data.error+'"/>';
		
		input += '<div class="ui relaxed divided list" id="list_file"></div>'
		
		input += '</div>';

		
		return input;
	}
	
	function inputImagen(data){
		
		let input = '';
		
		let clases = (data.class) ? data.class : '';
		clases += (data.required == false) ? ' noObligatorio' : ' Obligatorio';
		
		input += '<div class="field">';
		
		input += '<div class="ui centered card">';
		input += (data.imagen) ? '<a class="image"><img src="'+data.imagen+'"></a>' : '<a class="image"><img src="/images/avatar2/large/elyse.png"></a>';
		
		input += '<div class="content">';
		
		input += '<label for="'+data.id+'" class="ui teal fluid icon button"><i class="file icon"></i>Subir Imagen</label>';
		
		input += '<input type="file" id="'+data.id+'" name="'+data.name+'" class="ui invisible error file input" data-error="'+data.error+'" >';
		
		input += '<input type="hidden" name="'+data.nameFile+'" id="'+data.id+'_File" class="'+clases+'" data-error="'+data.error+'"/>';
		input += '<input type="hidden" name="'+data.nameName+'" id="'+data.id+'_Name" class="'+clases+'" data-error="'+data.error+'"/>';
		input += '<input type="hidden" name="'+data.nameExt+'" id="'+data.id+'_Ext" class="'+clases+'" data-error="'+data.error+'"/>';
		
		input += '</div>';
		input += '</div>';
		input += '</div>';
		
		return input;

	}
	
	function ValidarDatos(data){
		
		let _datos = {};
		
		let errores = 0;
		
		data.input.find('input, select').each(function(index){
			
			if($(this).val().trim() == '' && $(this)[0].classList.contains('Obligatorio') == true ){
				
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
			
				return false;
				
			}
			
			$(this).closest('.field').removeClass('error');
			$(this).closest('.field').addClass('info');
			
			if($(this)[0].classList.contains('Obligatorio') == true || $(this)[0].classList.contains('noObligatorio') == true ){
				_datos[$(this).attr("name")] = $(this).val();	
			}
			
		});
		
		return (errores == 0) ? RegistrarDatos(data.approve.table, _datos, data.tableKendo) : false;
		
	}
	
	function RegistrarDatos(_type, _datos, table){
		
		$.ajax({
			method: 'POST',
			url:  '/tareas/wsg/procesos-transporte/registrar-datos/',
			data: {datos: JSON.stringify(_datos), type: _type, id: $("#identificador").val()}
		}).done(function(jsn){
			
			if(jsn.status == 1){
				
				$.toast({
					position: 'bottom attached',
					class: 'error',
					message: jsn.error,
					displayTime: 5000,
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
				if(jsn.campo){
					
					let input = $('#modalRegistro .content').find('input[name="'+jsn.campo+'"]');
					
					input.closest('.field').removeClass('info');
					input.closest('.field').addClass('error');
			
					input.closest('.field').transition({
						animation: 'flash',
						allowRepeats: true
					});
					
				}
				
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
				
				$("#modalRegistro").modal('hide');
				
				let tableKendo = $("#"+table).data("kendoGrid");
				tableKendo.dataSource.read();
				
			}
		});
		
	}
	
	
/*
	
	function estadoFiltro(element) {
    element.kendoDropDownList({      
      dataSource:{
        transport: {
          read: {
            dataType: "json",
            url: "/main/wsg/procesos-listado-permisos/json-estados/"
          }
        }
      },
      dataTextField: "name",
      dataValueField: "id",
      optionLabel: "-- Seleccione --"
    });
  }

  function tiposFiltro(element) {
    element.kendoDropDownList({      
      dataSource:{
        transport: {
          read: {
            dataType: "json",
            url: "/main/wsg/procesos-listado-permisos/json-tipos/"
          }
        }
      },
      dataTextField: "name",
      dataValueField: "id",
      optionLabel: "-- Seleccione --"
    });
  }*/
  
  
  
  var startPage = function() {
  	
  	$('#menuTotal .item').tab({
  		onFirstLoad: function(tabPath, parameterArray, historyEvent){
  			switch (tabPath) {
  				case 'registros':
  					$('#submenu .item').tab({
  						onFirstLoad: function(tabPath, parameterArray, historyEvent){
  							let table = tabPath;
  							switch (tabPath) {
  								case 'unidades': 
  									TableKendo({ 
  										variable: 'unidades', 
  										input: $("#ListadoUnidades"), 
  										template: '<button class="ui looping pulsating transition teal right labeled icon button" onclick="InputsUnidad();"><i class="plus icon"></i>Registro Nuevo</button>',
  										url: '/tareas/wsg/procesos-transporte/list-unidades',
  										columns: [
  											{ 
  												width:'150px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '150px',
  												attributes: { style: 'text-align: center'},
  												template: '<div class="ui teal fitted toggle checkbox" onclick="CambiarEstado($(this),#= tran_uni_id #,'+"'"+tabPath+"'"+');"><input type="checkbox" # if (tran_uni_estado == 1) { # checked # } # ><label></label></div>'
  											},
  											{ 
  												field: "tran_uni_id", title: "ID", width:'200px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">ID</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												hidden: true
  											},
  											{ 
  												field: "tran_uni_marca_id", title: "Marca", width:'200px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Marca</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'}
  											},
  											{ 
  												field: "tran_uni_tipo_id", title: "Tipo", width:'200px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Tipo</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'}
  											},
  											{ 
  												field: "tran_uni_placa", title: "Placa", width:'200px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Placa</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'}
  											},
  											{ 
  												field: "tran_uni_modelo", title: "Modelo", width:'200px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Modelo</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'}
  											},
  											{ 
  												field: "tran_uni_color", title: "Color", width:'200px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Color</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'}
  											},
  											{ 
  												field: "tran_uni_año", title: "Año", width:'200px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Año</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'}
  											},
  											{
  												title: 'Acciones',
  												width: '200px',
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												headerTemplate: '<div class="ui fluid blue basic top attached label" style="height: 100%;">Acciones</div>',
  												headerAttributes: { style: "text-align: center;" },
  												template: '<a class="ui teal basic label icon" data-content="Editar" data-variation="teal small" data-position="left center" onclick="EditarRegistro(#= tran_uni_id #,'+"'"+tabPath+"'"+')"><i class="edit icon"></i></a>'+
  														  '<a class="ui red basic label icon" data-content="Eliminar" data-variation="red small" data-position="left center" onclick="EliminarRegistro(#= tran_uni_id #,'+"'"+tabPath+"'"+');"><i class="trash icon"></i></a>'
  											}
  										]
  									});
  									break;
  								case 'conductores':
  									TableKendo({ 
  										variable: 'conductores', 
  										input: $("#ListadoConductores"), 
  										template: '<button class="ui looping pulsating transition teal right labeled icon button" onclick="InputsConductor();"><i class="plus icon"></i>Registro Nuevo</button>',
  										url: '/tareas/wsg/procesos-transporte/list-conductores',
  										columns: [
  											{ 
  												width:'150px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '150px',
  												attributes: { style: 'text-align: center'},
  												template: '<div class="ui teal fitted toggle checkbox" onclick="CambiarEstado($(this),#= tran_con_id #,'+"'"+tabPath+"'"+');"><input type="checkbox" # if (tran_con_estado == 1) { # checked # } # ><label></label></div>'
  											},
  											{ 
  												field: "tran_con_id", title: "ID", width:'200px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">ID</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												hidden: true
  											},
  											{ 
  												field: "tran_con_nombres", title: "Nombres", width:'200px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Nombres</div>',
  												headerAttributes: { style: "text-align: center; min-width: 100px;" },
  												attributes: { style: 'text-align: center'},
  												minResizableWidth: '200px',
  											},
  											{ 
  												field: "tran_con_apellido_paterno", title: "Apellido Paterno", width:'200px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Apellido Paterno</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'}
  											},
  											{ 
  												field: "tran_con_apellido_materno", title: "Apellido Materno", width:'200px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Apellido Materno</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'}
  											},
  											{ 
  												field: "tran_con_dni", title: "DNI", width:'200px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">DNI</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'}
  											},
  											{ 
  												field: "tran_con_num_licencia", title: "Licencia", width:'200px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Licencia</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'}
  											},
  											{
  												title: 'Acciones',
  												width: '200px',
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												headerTemplate: '<div class="ui fluid blue basic top attached label" style="height: 100%;">Acciones</div>',
  												headerAttributes: { style: "text-align: center;" },
  												template: '<a class="ui teal basic label icon" data-content="Editar" data-variation="teal small" data-position="left center" onclick="EditarRegistro(#= tran_con_id #,'+"'"+tabPath+"'"+')"><i class="edit icon"></i></a>'+
  														  '<a class="ui red basic label icon" data-content="Eliminar" data-variation="red small" data-position="left center" onclick="EliminarRegistro(#= tran_con_id #,'+"'"+tabPath+"'"+')"><i class="trash icon"></i></a>'
  											}
  										]
  									});
  									break;
  								case 'rutas':
  									TableKendo({ 
  										variable: 'rutas', 
  										input: $("#ListadoRutas"), 
  										template: '<button class="ui looping pulsating transition teal right labeled icon button" onclick="InputsRuta();"><i class="plus icon"></i>Registro Nuevo</button>',
  										url: '/tareas/wsg/procesos-transporte/list-rutas',
  										columns: [
  											{ 
  												width:'150px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '150px',
  												attributes: { style: 'text-align: center'},
  												template: '<div class="ui teal fitted toggle checkbox" onclick="CambiarEstado($(this),#= tran_rut_id #,'+"'"+tabPath+"'"+');"><input type="checkbox" # if (tran_rut_estado == 1) { # checked # } # ><label></label></div>'
  											},
  											{ 
  												field: "tran_rut_id", title: "ID", width: '200px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">ID</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												hidden: true
  											},
  											{ 
  												field: "tran_rut_name", title: "Rutas", width: '300px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Rutas</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '300px',
  												attributes: { style: 'text-align: center;'},
  												/*attributes: { "class": "k-state-disabled" }*/
  											},
  											{
  												title: 'Acciones',
  												width: '200px',
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												headerTemplate: '<div class="ui fluid blue basic top attached label" style="height: 100%;">Acciones</div>',
  												headerAttributes: { style: "text-align: center;" },
  												template: '<a class="ui teal basic label icon" data-content="Editar" data-variation="teal small" data-position="left center" onclick="EditarRegistro(#= tran_rut_id #,'+"'"+tabPath+"'"+')"><i class="edit icon"></i></a>'+
  														  '<a class="ui red basic label icon" data-content="Eliminar" data-variation="red small" data-position="left center" onclick="EliminarRegistro(#= tran_rut_id #,'+"'"+tabPath+"'"+')"><i class="trash icon"></i></a>'
  											}
  										]
  									});
  									
  									break;
  								case 'actividades':
  									TableKendo({ 
  										variable: 'actividades', 
  										input: $("#ListadoActividades"), 
  										template: '<button class="ui looping pulsating transition teal right labeled icon button" onclick="InputsActividad();"><i class="plus icon"></i>Registro Nuevo</button>',
  										url: '/tareas/wsg/procesos-transporte/list-actividades',
  										columns: [
  											{ 
  												width:'150px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '150px',
  												attributes: { style: 'text-align: center'},
  												template: '<div class="ui teal fitted toggle checkbox" onclick="CambiarEstado($(this),#= tran_act_id #,'+"'"+tabPath+"'"+');"><input type="checkbox" # if (tran_act_estado == 1) { # checked # } # ><label></label></div>'
  											},
  											{ 
  												field: "tran_act_id", title: "ID", width: '200px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">ID</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												hidden: true
  											},
  											{ 
  												field: "tran_act_name", title: "Actividades", width: '300px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Actividades</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '300px',
  												attributes: { style: 'text-align: center'}
  											},
  											{
  												title: 'Acciones',
  												width: '200px',
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												headerTemplate: '<div class="ui fluid blue basic top attached label" style="height: 100%;">Acciones</div>',
  												headerAttributes: { style: "text-align: center;" },
  												template: '<a class="ui teal basic label icon" data-content="Editar" data-variation="teal small" data-position="left center" onclick="EditarRegistro(#= tran_act_id #,'+"'"+tabPath+"'"+')"><i class="edit icon"></i></a>'+
  														  '<a class="ui red basic label icon" data-content="Eliminar" data-variation="red small" data-position="left center" onclick="EliminarRegistro(#= tran_act_id #,'+"'"+tabPath+"'"+')"><i class="trash icon"></i></a>'
  											}
  										]
  									});
  									break;
  								case 'marcas':
  									TableKendo({ 
  										variable: 'marcas', 
  										input: $("#ListadoMarcas"), 
  										template: '<button class="ui looping pulsating transition teal right labeled icon button" onclick="InputsMarca();"><i class="plus icon"></i>Registro Nuevo</button>',
  										url: '/tareas/wsg/procesos-transporte/list-marcas',
  										columns: [
  											{ 
  												width:'150px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '100px',
  												attributes: { style: 'text-align: center'},
  												template: '<div class="ui teal fitted toggle checkbox" onclick="CambiarEstado($(this),#= tran_marc_id #,'+"'"+tabPath+"'"+');"><input type="checkbox" # if (tran_marc_estado == 1) { # checked # } # ><label></label></div>'
  											},
  											{ 
  												field: "tran_marc_id", title: "ID", width: '200px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">ID</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												hidden: true
  											},
  											{ 
  												field: "tran_marc_name", title: "Marcas", width: '300px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Marcas</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '300px',
  												attributes: { style: 'text-align: center'}
  											},
  											{
  												title: 'Acciones',
  												width: '200px',
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												headerTemplate: '<div class="ui fluid blue basic top attached label" style="height: 100%;">Acciones</div>',
  												headerAttributes: { style: "text-align: center;" },
  												template: '<a class="ui teal basic label icon" data-content="Editar" data-variation="teal small" data-position="left center" onclick="EditarRegistro(#= tran_marc_id #,'+"'"+tabPath+"'"+')"><i class="edit icon"></i></a>'+
  														  '<a class="ui red basic label icon" data-content="Eliminar" data-variation="red small" data-position="left center" onclick="EliminarRegistro(#= tran_marc_id #,'+"'"+tabPath+"'"+')"><i class="trash icon"></i></a>'
  											}
  										]
  									});
  									break;
  								case 'tipos':
  									TableKendo({ 
  										variable: 'tipos', 
  										input: $("#ListadoTipos"), 
  										template: '<button class="ui looping pulsating transition teal right labeled icon button" onclick="InputsTipo($(this));"><i class="plus icon"></i>Registro Nuevo</button>',
  										url: '/tareas/wsg/procesos-transporte/list-tipos',
  										columns: [
  											{ 
  												width:'150px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '100px',
  												attributes: { style: 'text-align: center'},
  												template: '<div class="ui teal fitted toggle checkbox" onclick="CambiarEstado($(this),#= tran_tip_id #,'+"'"+tabPath+"'"+');"><input type="checkbox" # if (tran_tip_estado == 1) { # checked # } # ><label></label></div>'
  											},
  											{ 
  												field: "tran_tip_id", title: "ID", width: '200px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">ID</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												hidden: true
  											},
  											{ 
  												field: "tran_tip_name", title: "Tipos", width: '200px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Tipos</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'}
  											},
  											{
  												title: 'Acciones',
  												width: '200px',
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												headerTemplate: '<div class="ui fluid blue basic top attached label" style="height: 100%;">Acciones</div>',
  												headerAttributes: { style: "text-align: center;" },
  												template: '<a class="ui teal basic label icon" data-content="Editar" data-variation="teal small" data-position="left center" onclick="EditarRegistro(#= tran_tip_id #,'+"'"+tabPath+"'"+')"><i class="edit icon"></i></a>'+
  														  '<a class="ui red basic label icon" data-content="Eliminar" data-variation="red small" data-position="left center" onclick="EliminarRegistro(#= tran_tip_id #,'+"'"+tabPath+"'"+')"><i class="trash icon"></i></a>'
  											}
  										]
  									});
  									break;
  							}
  						}
  					});
  					break;
  				case 'gestiones':
  					$("#submenu_gestion .item").tab({
  						onFirstLoad: function(tabPath, parameterArray, historyEvent){
  							console.log(tabPath);
  							switch(tabPath){
  								case 'gestion':
  									kendoDropDownList({ input: $("#ListConductor"), text: 'tran_con_nombres' , value: 'tran_con_id' , url: '/tareas/wsg/procesos-transporte/list-conductores' , option: '-- Seleccione --', change: estatusConductor });
  									kendoDropDownList({ input: $("#ListUnidad"), text: 'tran_uni_placa' , value: 'tran_uni_id' , url: '/tareas/wsg/procesos-transporte/list-unidades' , option: '-- Seleccione --' });
  									kendoDropDownList({ input: $("#ListActividad"), text: 'tran_act_name' , value: 'tran_act_id' , url: '/tareas/wsg/procesos-transporte/list-actividades' , option: '-- Seleccione --'});
  									kendoDropDownList({ input: $("#ListOrigen"), text: 'tran_rut_name' , value: 'tran_rut_id' , url: '/tareas/wsg/procesos-transporte/list-rutas' , option: '-- Seleccione --' });
  									kendoDropDownList({ input: $("#ListDestino"), text: 'tran_rut_name' , value: 'tran_rut_id' , url: '/tareas/wsg/procesos-transporte/list-rutas' , option: '-- Seleccione --' });
  									TableKendo({ 
  										variable: 'gestion', 
  										input: $("#ListadoGestiones"), 
  										template: '<button class="ui looping pulsating transition teal right labeled icon button" onclick="modalRegistroGestiones();"><i class="plus icon"></i>Registro Nuevo</button>',
  										url: '/tareas/wsg/procesos-transporte/list-gestiones',
  										columns: [
  											{
  												field: 'tran_uni_placa',
  												width: '200px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Unidad</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												
  											},
  											{
  												field: 'tran_con_nombres',
  												width: '200px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Conductor</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												
  											},
  											{
  												field: 'tran_act_name',
  												width: '300px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Actividad</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '300px',
  												attributes: { style: 'text-align: center'},
  												
  											},
  											{
  												field: 'tran_rut_name_origen',
  												width: '200px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Origen - Salida</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												
  											},
  											{
  												field: 'tran_gest_fecha_origen',
  												width: '200px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Horario de la Salida</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												
  											},
  											{
  												field: 'tran_rut_name_destino',
  												width: '200px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Destino - Llegada</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												
  											},
  											{
  												field: 'tran_gest_fecha_destino',
  												width: '200px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Horario de Llegada</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												
  											},
  											{ 
  												width:'150px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '100px',
  												attributes: { style: 'text-align: center'},
  												template: '<div class="ui basic # if (tran_gest_estado == 0) { # label"> Registrado  # } # # if (tran_gest_estado == 1) { # orange label"> En Camino # } # # if (tran_gest_estado == 2) { # green label"> Completo # } # # if (tran_gest_estado == 3) { # red label"> Eliminado # } # </div>'
  											},
  											{
  												title: 'Acciones',
  												width: '200px',
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												headerTemplate: '<div class="ui fluid blue basic top attached label" style="height: 100%;">Acciones</div>',
  												headerAttributes: { style: "text-align: center;" },
  												template: '<a class="ui teal basic label icon" data-content="Editar" data-variation="teal small" data-position="left center" onclick="EditarRegistro(#= tran_gest_id #,'+"'"+tabPath+"'"+')"><i class="edit icon"></i></a>'+
  														  '<a class="ui red basic label icon" data-content="Eliminar" data-variation="red small" data-position="left center" onclick="EliminarRegistro(#= tran_gest_id #,'+"'"+tabPath+"'"+')"><i class="trash icon"></i></a>'
  											}
  										]
  									});
  									break;
  								case 'tarjetas':
  									TableKendo({ 
  										variable: 'tarjetas', 
  										input: $("#ListadoTarjetas"), 
  										template: '<button class="ui looping pulsating transition teal right labeled icon button" onclick="ModalTarjetas();"><i class="plus icon"></i>Gestion</button>',
  										url: '/tareas/wsg/procesos-transporte/list-tarjetas',
  										columns: [
  											{ 
  												width:'150px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '100px',
  												attributes: { style: 'text-align: center'},
  												template: '<div class="ui teal fitted toggle checkbox" onclick="CambiarEstado($(this),#= tar_tan_id #,'+"'"+tabPath+"'"+');"><input type="checkbox" # if (tar_tan_estado == 1) { # checked # } # ><label></label></div>'
  											},
  											{
  												field: 'tar_tan_codigo',
  												width: '200px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Codigo Tarjeta</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												
  											},
  											{ 
  												width:'150px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '100px',
  												attributes: { style: 'text-align: center'},
  												template: '<div class="ui basic # if (tar_tan_uso == 0) { # label"> Disponible  # } # # if (tar_tan_uso == 1) { # green label"> En uso # } # </div>'
  											}
  										]
  									});
  									
  									break;
  							}
  						}
  					});
  					break;
  			}
  		},
  		cache: true
  	});
  }
  
  /*-----------------------------------------Funciones del CRUD---------------------------------------------------*/
  
  function CambiarEstado(_checkbox, _id,  _table){
  	
  	$.ajax({
  		method: 'POST',
  		url: '/tareas/wsg/procesos-transporte/cambiar-estado',
  		data: {id: _id , table: _table, estado : (_checkbox.find('input').is(':checked') ? 1 : 0)}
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
  		
  	});
  	
  }
  
  function EliminarRegistro(_id, _table){
  	
  	ModalAcciones({input: $("#ModalAccion"), url: '/tareas/wsg/procesos-transporte/eliminar-registro', id: _id, table: _table , accion: 'Confirme la acción, Eliminar Registro...'});
  	
  }
  
  function EditarRegistro(_id, _table){
		
		$.ajax({
			method: 'POST',
			url:  '/tareas/wsg/procesos-transporte/editar-registro',
			data: {id: _id, table: _table }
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
				
				let identificador = '';
				let dir = '';
				$.toast({
					class: 'success',
					message: jsn.success,
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
				switch(_table){
					case 'unidades':
						InputsUnidad();
						identificador = 'tran_uni_id';
						dir = 'unidad';
						break;
					case 'conductores':
						InputsConductor();
						identificador = 'tran_con_id';
						 dir = 'conductor';
						break;
					case 'rutas':
						InputsRuta();
						identificador = 'tran_rut_id';
						break;
					case 'actividades':
						InputsActividad();
						identificador = 'tran_act_id';
						break;
					case 'marcas':
						InputsMarca();
						identificador = 'tran_marc_id';
						break;
					case 'tipos':
						InputsTipo();
						identificador = 'tran_tip_id';
						break;
					case 'gestion':
						InputsGestion();
						identificador = 'tran_gest_id';
						break;
				}
				
				let perfil = {};
				let input_perfil;
				
				$.each(jsn.datos, function(index, element){
					
					let input = $('#modalRegistro .content').find('input[name="'+index+'"], select[name="'+index+'"]');
					
					switch(input.data('type')){
						case 'text':
							input.val(element);
							break;
						case 'date':
							input.val(element);
							let date = new Date(element);
							date.setDate(date.getDate() + 1);
							InputDateTime({ input: input.parent().find('.ui.calendar'), type: "date",formarter: 'DD/MM/YYYY', setDate: new Date(date.getFullYear(), date.getMonth(), date.getDate())});
							break;
						case 'year':
							input.val(element);
							let year = new Date(element);
							year.setDate(year.getDate() + 1);
							InputDateTime({ input: input.parent().find('.ui.calendar'), type: "year", formarter: 'YYYY', setDate: new Date(year.getFullYear(), year.getMonth(), year.getDate())});
							break;
						case 'select':
							let dropdownlist = input.data("kendoDropDownList");
							dropdownlist.value(element);
							break;
					}
					
					if(index == 'tran_con_name_foto_perfil' || index == 'tran_con_extencion_foto_perfil' || index == 'tran_con_temp_foto_perfil' || index == 'tran_con_id' && index != ' '){
						perfil[index] = element;
						input_perfil = input;
					}
					
					if (index === Object.keys(jsn.datos).slice(-1)[0]) {
						
						if(Object.keys(perfil).length != 0){
							
							let imagen = '/svc/get-file/transportes-'+dir+'-'+dir+'_perfil_'+perfil.tran_con_id+'.'+perfil.tran_con_extencion_foto_perfil;
							
							input_perfil.parent().find('#list_file').append('<div class="item" id="'+_table+'_perfil_'+perfil.tran_con_id+'"><div class="right floated content"><div class="right floated content"><div class="ui icon buttons"><div class="ui green inverted button" data-tooltip="Mirar el Archivo" data-variation="green" onclick="abrirImagen('+"'"+imagen+"'"+','+"'"+perfil.tran_con_name_foto_perfil+"'"+')"><i class="eye icon"></i></div><div class="ui red inverted button" data-tooltip="Eliminar Archivo" data-variation="red" onclick="RemoverArchivoPerfil('+"'"+perfil.tran_con_id+"'"+','+"'"+_table+"'"+')"><i class="trash icon"></i></div><div class="ui blue inverted button disabled" data-tooltip="Descargar Archivo" data-variation="blue" data-position="top right"><i class="arrow circle down icon"></i></div></div></div></div><i class="file '+perfil.tran_con_extencion_foto_perfil +' outline middle aligned icon"></i> <div class="content"><a class="header">'+ perfil.tran_con_name_foto_perfil +' / '+ perfil.tran_con_extencion_foto_perfil +' </a><div class="description"> Fecha Registrado: '+ '---'  +'</div></div></div>');	
						}
						
					}
					
				});
				
				$.each(jsn.files, function(key, element) { 
					
					let temp = '';
					let ext = '';
					let name = '';
					let input = '';
					let created = '';
					let id = '';
					
					
					$.each(element, function(key_, element_){
						
						let split = key_.split('_');
						
						if(key_ == 'id'){
							id = element_;
						}
						
						switch(split[split.length - 1]){
							case 'temp':
								 temp = element_;
								 input = $('#modalRegistro .content input[name="'+key_+'"]');
								break;
							case 'extencion':
								 ext = element_;
								break;
							case 'nombre':
								 name = element_;
								break;
						}
						
						switch(split[split.length - 2]){
							case 'created':
								 created = element_;
								break;
						}
						
						if (key_ === Object.keys(element).slice(-1)[0]) {
							
							let imagen = '/svc/get-file/transportes-'+dir+'-'+dir+'_'+id+'.'+ext;
							
							input.parent().find('#list_file').append('<div class="item" id="'+_table+'_'+id+'"><div class="right floated content"><div class="right floated content"><div class="ui icon buttons"><div class="ui green inverted button" data-tooltip="Mirar el Archivo" data-variation="green" onclick="abrirImagen('+"'"+imagen+"'"+','+"'"+name+"'"+')"><i class="eye icon"></i></div><div class="ui red inverted button" data-tooltip="Eliminar Archivo" data-variation="red" onclick="RemoverArchivo('+"'"+id+"'"+','+"'"+_table+"'"+')"><i class="trash icon"></i></div><div class="ui blue inverted button" data-tooltip="Descargar Archivo" data-variation="blue" data-position="top right" onclick="DescargarArchivo('+"'"+name+"'"+","+"'"+temp+"'"+","+"'"+ext+"'"+","+"'"+_table+"'"+","+"'"+id+"'"+')"><i class="arrow circle down icon"></i></div></div></div></div><i class="file '+ext +' outline middle aligned icon"></i> <div class="content"><a class="header">'+ name +' / '+ ext +' </a><div class="description"> Fecha Registrado: '+ created  +'</div></div></div>');
						}
						
					});
					
		
					
				});
							
				
				$('#modalRegistro .content').append('<input type="hidden" id="identificador" value="'+_id+'" class="" readonly name="'+identificador+'" data-error="mensaje">');
				
			}
			
			
		});
		
	}
  
  
	function abrirImagen(img, name){
		
		$("#modalImagen img").attr('src', img);
		$("#modalImagen .header").text(name);
		
		$("#modalImagen").modal({
			closable: false,
			allowMultiple: true
		}).modal('show');
	}
	
	function RemoverArchivoPerfil(_id, _type){
		
		$.ajax({
			method: 'POST',
			url: '/tareas/wsg/procesos-transporte/remover-file-perfil',
			data: {id: _id, table: _type}
		}).done(function(jsn) {
			
			if(jsn.status == 1){
				
				$.toast({
					class: 'error',
					showIcon: 'times',
					message: jsn.error,
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
			}
			
			if(jsn.status == 2){
				
				$.toast({
					class: 'warning',
					showIcon: 'trash',
					message: jsn.success,
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
				$("#"+_type+'_perfil_'+_id).transition({
					animation: 'browse',
					onComplete: () => {
						$("#"+_type+'_'+_id).remove();

					}
				});
				
			}
			
		});
		
	}
	
	function RemoverArchivo(_id, _type){ 
	
		$.ajax({
			method: 'POST',
			url: '/tareas/wsg/procesos-transporte/remover-file',
			data: {id: _id, type: _type}
			
		}).done(function(jsn) {
			
			if(jsn.status == 1){
				
				$.toast({
					class: 'error',
					showIcon: 'times',
					message: jsn.error,
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
			}
			
			if(jsn.status == 2){
				
				$.toast({
					class: 'warning',
					showIcon: 'trash',
					message: jsn.success,
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
				$("#"+_type+'_'+_id).transition({
					animation: 'browse',
					onComplete: () => {
						$("#"+_type+'_'+_id).remove();

					}
				});
				
			}
			
		});
		
	}
	
	
	function DescargarArchivo(_name,_temp,_ext,_table, _id){
	
		$.fileDownload('/tareas/wsg/procesos-transporte/descargar-file',{
			data:{name: _name, temp: _temp, ext: _ext, table: _table, id: _id},
			httpMethod: 'POST'
		});
		
		$.toast({
			class: 'warning',
			showIcon: 'cloud download alternate',
			message: 'Descargando...',
			showProgress: 'bottom',
			classProgress: 'black'
		});
		
	}
  
  function ModalAcciones(data){
		
		data.input.find('.content').text(data.accion);
		
		data.input.modal({
			onApprove: function(){
				
				$.ajax({
					method: 'POST',
					url:  data.url,
					data: {_id: data.id, _table: data.table}
					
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
							position: 'bottom attached',
							class: 'success',
							message: jsn.success,
							displayTime: 5000,
							showProgress: 'bottom',
							classProgress: 'black'
						});
						
						window[data.table].dataSource.read();
					}
				});
			}
		}).modal('show');
	}
	
	
	function ModalTarjetas(){
		
		$("#modalTarjetasTransporte").modal({
			onShow: function(){
				
				ObtenerTarjetas();
				
			}
		}).modal('show');
	}
	
	function ObtenerTarjetas(){
		
		$.ajax({
			method: 'POST',
			url: '/tareas/wsg/procesos-transporte/obtener-datos-tarjetas',
			data: {}
		}).done(function(jsn) {
					
			$("#modalTarjetasTransporte #label_total_lima").text(jsn.TotalLima);
			$("#modalTarjetasTransporte #label_activos_lima").text(jsn.TotalLimaActivos);
			$("#modalTarjetasTransporte #label_eliminados_lima").text(jsn.TotalLimaEliminados);
			$("#modalTarjetasTransporte #label_en_uso_lima").text(jsn.TotalLimaEnUso);
			$("#modalTarjetasTransporte #label_disponibles_lima").text(jsn.TotalLimaDisponibles);
					
			$("#modalTarjetasTransporte #label_total_paita").text(jsn.TotalPaita);
			$("#modalTarjetasTransporte #label_activos_paita").text(jsn.TotalPaitaActivos);
			$("#modalTarjetasTransporte #label_eliminados_paita").text(jsn.TotalPaitaEliminados);
			$("#modalTarjetasTransporte #label_en_uso_paita").text(jsn.TotalPaitaEnUso);
			$("#modalTarjetasTransporte #label_disponibles_paita").text(jsn.TotalPaitaDisponibles);
					
			$("#modalTarjetasTransporte #label_total_sullana").text(jsn.TotalSullana);
			$("#modalTarjetasTransporte #label_activos_sullana").text(jsn.TotalSullanaActivos);
			$("#modalTarjetasTransporte #label_eliminados_sullana").text(jsn.TotalSullanaEliminados);
			$("#modalTarjetasTransporte #label_en_uso_sullana").text(jsn.TotalSullanaEnUso);
			$("#modalTarjetasTransporte #label_disponibles_sullana").text(jsn.TotalSullanaDisponibles);
					
			$("#modalTarjetasTransporte #label_total_chalacala").text(jsn.TotalChalacala);
			$("#modalTarjetasTransporte #label_activos_chalacala").text(jsn.TotalChalacalaActivos);
			$("#modalTarjetasTransporte #label_eliminados_chalacala").text(jsn.TotalChalacalaEliminados);
			$("#modalTarjetasTransporte #label_en_uso_chalacala").text(jsn.TotalChalacalaEnUso);
			$("#modalTarjetasTransporte #label_disponibles_chalacala").text(jsn.TotalChalacalaDisponibles);
			
		});
	}
	
	function GenerarTarjetas(input){
		
		input.closest('.ui.card').addClass('loading');
    	
    	$.ajax({
    		method: 'POST',
    		url: '/tareas/wsg/procesos-transporte/generar-nuevas-tarjetas',
    		data: {_loc : input.data('loc')}
    		
    	}).done(function(jsn) {
    		
    		if(jsn.status == 1){
    			$.toast({
					position: 'bottom attached',
					class: 'error',
					message: jsn.error,
					displayTime: 5000,
					showProgress: 'bottom',
					classProgress: 'black'
				});
    		}
    		
    		if(jsn.status == 2){
    			
    			ObtenerTarjetas();
    			
    			$.toast({
					position: 'bottom attached',
					class: 'success',
					message: jsn.success,
					displayTime: 5000,
					showProgress: 'bottom',
					classProgress: 'black'
				});
    		}
    		
    		input.closest('.ui.card').removeClass('loading');
    		
    	});
    	
    }
    
    function EliminarTarjetas(input){
    	
    	input.closest('.ui.card').addClass('loading');
    	
    	$.ajax({
    		method: 'POST',
    		url: '/tareas/wsg/procesos-transporte/eliminar-tarjetas',
    		data: {_loc : input.data('loc')}
    		
    	}).done(function(jsn) {
    		
    		if(jsn.status == 1){
    			$.toast({
					position: 'bottom attached',
					class: 'error',
					message: jsn.error,
					displayTime: 5000,
					showProgress: 'bottom',
					classProgress: 'black'
				});
    		}
    		
    		if(jsn.status == 2){
    			
    			ObtenerTarjetas();
    			
    			$.toast({
					position: 'bottom attached',
					class: 'success',
					message: jsn.success,
					displayTime: 5000,
					showProgress: 'bottom',
					classProgress: 'black'
				});
    		}
    		
    		input.closest('.ui.card').removeClass('loading');
    		
    	});
    	
    }
    
    function ImprimirTarjetas(input){
    	
    	$.toast({
    		class: 'success',
    		message: 'Generando archivo...',
    		showProgress: 'bottom',
    		classProgress: 'black'
    	});
    	
    	$.fileDownload('/tareas/wsg/procesos-transporte/html-tarjetas',
    	{
			data:{_loc: input.data('loc')},
			httpMethod: 'POST'
		});
    	
    }
    
    
    
    
    
    function estatusConductor(e){
    	
    	console.log('change');
    }
    
    
  
 /*------------------------------------------Contenido sobre la table de Kendo Ui-----------------------------------------------*/
 
 function TableKendo(data){
  		
  	window[data.variable] = data.input.kendoGrid({
  		toolbar: [{ template: data.template }],
  		dataSource: new kendo.data.DataSource({
  			transport: {
  				read: {
  					url: data.url,
  					dataType: "jsonp",
  					type:'post'
  				}
  			},
  			pageSize: 100,//100
  			serverPaging: true,
  			serverFiltering: true,
  			serverSorting: true,
  		}),
  		columns: data.columns,
  		height: "100%",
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
  		scrollable:{
  			virtual: 'rows'
  		},    
  		sortable: {
  			mode: "multiple",
  			allowUnsort: true
  		},
  		pageable: {
  			refresh: true,
  			buttonCount: 3,
  			messages: {
  				display: "Listando {0}-{1} de {2} registros",
  				empty: "No se encuentran datos"
  			}
  		},
  		autoBind: true,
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
  		dataBound: function () {
  			UpdateMDL();
  			$('.label.icon').popup();
  		}
  	}).data("kendoGrid");

 }
 
  
  
  /*-------------------------------Tipos de Inputs-------------------------------*/
  
  	function InputDateTime(data){
		
		data.input.calendar({
			initialDate: data.setDate,
			context: 'body',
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
				pm: 'PM'
			},
			minDate: data.date,
			popupOptions: {
    			forcePosition:true
			},
			type: data.type,
			onSelect: function(date, mode){
				
				if(mode == 'day'){
					let f = new Date(date);
					$("#format_"+data.input.attr('id')).val(f.getFullYear()+'-'+ (f.getMonth() + 1).toString().padStart(2, '0') +'-'+f.getDate().toString().padStart(2, '0'));
				}
				
				if(mode == 'year'){
					let f = new Date(date);
					$("#format_"+data.input.attr('id')).val(f.getFullYear());
				}
				
			}
		});
	}
  
  function kendoDropDownList(objeto){
  	
  		console.log(objeto);
		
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
			label: { content: objeto.label},
			change: objeto.change,
			optionLabel: objeto.option
		});
		
	}
	
	function SubirArchivosTemporales(input, type, multiple){   // Recibe el input file y las filtraciones de archivo
	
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
				allowedExtensions: extensions[type],	// Extensiones permitidos segun el valor de la variable "type"
			},
			multiple: multiple,
			dropZone: input.parent(),
			localization: {
				select: "Seleccione o arrastre aquí el archivo a actualizar.",
				uploadFail: "Error, No se pudo subir el archivo. Intente de nuevo.",
				invalidFileExtension: "Error, Subir archivos con las siguientes extensiones: "+ extensions[type],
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
					
					/*if(type == 1){
						
						input.parent().parent().parent().parent().find('#listaImagenes').append('<div class="ui teal link fluid card cardimagen"><div class="blurring dimmable image"><div class="ui inverted dimmer"><div class="content"><div class="center"><div class="ui red button">'+jsnFileName['nombre']+'</div></div></div></div>'+
						//'<img src="https://upload.wikimedia.org/wikipedia/commons/thumb/c/c1/Google_Homepage.svg/800px-Google_Homepage.svg.png"></div></div>');
						'<img src="/svc/img/x120/tmp/php3ppcBO-20240226165319.jpeg"></div></div>');
							
						$('.cardimagen .image').dimmer({
							on: 'ontouchstart' in document.documentElement ? 'click' : 'hover'
						});
						
					}*/
					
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
	
	
	function ValidacionNumerico(data){
		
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
		    // Validar si el valor contiene solo números
		    if (/[^0-9]/.test(valor)) {
		        // Si contiene caracteres no numéricos, eliminarlos del valor
		        valor = valor.replace(/[^0-9]/g, '');
		        data.input.closest('.field').transition({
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
	
	function ValidacionNumericoTexto(data){
		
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
		    // Validar si el valor contiene solo letras mayúsculas, minúsculas, números y espacios
		    if (/[^A-Za-z0-9\s]/.test(valor)) {
		        // Si contiene caracteres no permitidos, eliminarlos del valor
		        valor = valor.replace(/[^A-Za-z0-9\s]/g, '');
		        data.input.closest('.field').transition({
					animation: 'shake',
					queue: false
				});
		    }
		    // Actualizar el valor del input
		    $(this).val(valor);
		});

	}
	
</script>

<style>
	.divider{
		background: transparent;
	}
	
	.k-grid.k-grid-md .ui.toggle.checkbox input:checked~label::before{
		background-color: rgb(37, 184, 37);
	}
	
	video{
		width: 100%;
	}
</style>