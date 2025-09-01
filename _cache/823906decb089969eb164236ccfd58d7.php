<div style="width: 100%; background: white; height: 100%;" id="ContenedorPrincipalTransporte">
	<div class="ui top attached tabular menu" id="menuTotal">
		<?php if ($tipoUsuario == 1 || $tipoUsuario == 2 || $tipoUsuario == 3) { ?>
		<a class="item violet loading" data-tab="gestion"><i class="chalkboard icon"></i> Registros</a>
		<?php } ?>
		<?php if ($tipoUsuario == 2 || $tipoUsuario == 3) { ?>
		<a class="item teal" data-tab="registro"><i class="save icon"></i> Gestiones</a>
		<?php } ?>
		<a class="item right violet disabled" data-tab="duda"><i class="question circle outline icon"></i>&nbsp;Dudas</a>
	</div>
	<div class="ui bottom attached tab segment" data-tab="registro" style="height: calc(100% - 46px);">
        
        <div class="ui stackable menu segment raised grid mobile only" id="btn_submenu_registros" style="margin-top: 0;">
            <a class="browse item">
                <b> Panel Gestiones &nbsp;&nbsp; <i class="bars icon"></i> </b>
            </a>
        </div>
        
        <div class="ui popup bottom left transition hidden mobile only" id="popup_submenu_registros">
            <div class="ui stackable menu" id="submenu_registros">
                <a class="item teal" data-tab="Conductores">Conductores&nbsp;&nbsp;&nbsp;<i class="users icon"></i></a>
                <a class="item teal" data-tab="Unidades">Unidades&nbsp;&nbsp;&nbsp;<i class="truck icon"></i></a>
                <a class="item teal" data-tab="Marcas">Marcas&nbsp;&nbsp;&nbsp;<i class="registered icon"></i></a>
                <a class="item teal" data-tab="Rutas">Rutas&nbsp;&nbsp;&nbsp;<i class="map marker alternate icon"></i></a>
                <a class="item teal" data-tab="Actividades">Actividades&nbsp;&nbsp;&nbsp;<i class="clipboard outline icon"></i></a>
                <a class="item teal" data-tab="Tipos">Tipos&nbsp;&nbsp;&nbsp;<i class="stream icon"></i></a>
                <a class="item teal" data-tab="Grupos">Grupos de Rutas&nbsp;&nbsp;&nbsp;<i class="route icon"></i></a>
            </div>
        </div>
        
        <div class="ui stackable segment raised menu grid computer only tablet only" id="submenu_registros" style="margin-top: 0;">
            <div class="item "> <b>Panel Gestiones <i class="bars icon"></i></b></div>
			<a class="item teal" data-tab="Conductores">Conductores&nbsp;&nbsp;&nbsp;<i class="users icon"></i></a>
			<a class="item teal" data-tab="Unidades">Unidades&nbsp;&nbsp;&nbsp;<i class="truck icon"></i></a>
			<a class="item teal" data-tab="Marcas">Marcas&nbsp;&nbsp;&nbsp;<i class="registered icon"></i></a>
			<a class="item teal" data-tab="Rutas">Rutas&nbsp;&nbsp;&nbsp;<i class="map marker alternate icon"></i></a>
			<a class="item teal" data-tab="Actividades">Actividades&nbsp;&nbsp;&nbsp;<i class="clipboard outline icon"></i></a>
			<a class="item teal" data-tab="Tipos">Tipos&nbsp;&nbsp;&nbsp;<i class="stream icon"></i></a>
			<a class="item teal" data-tab="Grupos">Grupos de Rutas&nbsp;&nbsp;&nbsp;<i class="route icon"></i></a>
		</div>
		
		<div class="ui basic bottom attached tab fluid segment" data-tab="Unidades" style="height: calc(100% - 45px - 82px - 48px); padding: 0;">
			<h4 class="ui header">
				<i class="truck icon"></i>
				<div class="content">
					Unidades
					<div class="sub header">Listado de Unidades</div>
				</div>
			</h4>
			<div id="ListadoUnidades" class=""></div>
		</div>
		<div class="ui basic bottom attached tab fluid segment" data-tab="Conductores" style="height: calc(100% - 45px - 82px - 48px); padding: 0;">
			<h4 class="ui header">
				<i class="users icon"></i>
				<div class="content">
					Conductores
					<div class="sub header">Listado de Conductores</div>
				</div>
			</h4>
			<div id="ListadoConductores" class=""></div>
		</div>
		<div class="ui basic bottom attached tab fluid segment" data-tab="Rutas" style="height: calc(100% - 45px - 82px - 48px); padding: 0;">
			<h4 class="ui header">
				<i class="map marked alternate icon"></i>
				<div class="content">
					Rutas
					<div class="sub header">Listado de Rutas</div>
				</div>
			</h4>
			<div id="ListadoRutas" class=""></div>
		</div>
		<div class="ui basic bottom attached tab segment" data-tab="Actividades" style="height: calc(100% - 45px - 82px - 48px); padding: 0;">
			<h4 class="ui header">
				<i class="clipboard outline icon"></i>
				<div class="content">
					Actividades
					<div class="sub header">Listado de Actividades</div>
				</div>
			</h4>
			<div id="ListadoActividades" class=""></div>
		</div>
		<div class="ui basic bottom attached tab segment" data-tab="Marcas" style="height: calc(100% - 45px - 82px - 48px); padding: 0;">
			<h4 class="ui header">
				<i class="registered icon"></i>
				<div class="content">
					Marcas
					<div class="sub header">Listado de Marcas</div>
				</div>
			</h4>
			<div id="ListadoMarcas" class=""></div>
		</div>
		<div class="ui basic bottom attached tab segment" data-tab="Tipos" style="height: calc(100% - 45px - 82px - 48px); padding: 0;">
			<h4 class="ui header">
				<i class="stream icon"></i>
				<div class="content">
					Tipos
					<div class="sub header">Listado de Tipos</div>
				</div>
			</h4>
			<div id="ListadoTipos" class=""></div>
		</div>
		<div class="ui basic bottom attached tab segment" data-tab="Grupos" style="height: calc(100% - 45px - 82px - 48px); padding: 0;">
			<h4 class="ui header">
				<i class="route icon"></i>
				<div class="content">
					Grupo de Rutas
					<div class="sub header">Listado Grupo de Rutas</div>
				</div>
			</h4>
			<div id="ListadoGrupos" class=""></div>
		</div>
	</div>
	<div class="ui bottom attached tab segment" data-tab="gestion" style="height: calc(100% - 46px);">
        
        <div class="ui stackable menu segment raised grid mobile only tablet only" id="btn_submenu_gestion" style="margin-top: 0;">
            <a class="browse item">
                <b> Panel Registros &nbsp;&nbsp; <i class="bars icon"></i> </b>
            </a>
        </div>
        
        <div class="ui popup bottom left transition hidden mobile only tablet only" id="popup_submenu_gestion">
            <div class="ui stackable menu" id="submenu_gestion">
            	<?php if ($tipoUsuario == 1 || $tipoUsuario == 2 || $tipoUsuario == 3) { ?>
                <a class="item violet" data-tab="Gestiones">Movimientos&nbsp;&nbsp;&nbsp;<i class="chalkboard icon"></i></a>
                <?php } ?>
                <?php if ($tipoUsuario == 2 || $tipoUsuario == 3) { ?>
                <!--<a class="item violet" data-tab="Asistencias">Asistencias&nbsp;&nbsp;&nbsp;<i class="calendar check outline icon"></i></a>-->
                <a class="item violet" data-tab="Abastecimientos">Abastecimiento&nbsp;&nbsp;&nbsp;<i class="gas pump icon"></i></a>
                <a class="item violet" data-tab="Requerimientos">Requerimientos&nbsp;&nbsp;&nbsp;<i class="car side icon"></i></a>
                <a class="item right violet" data-tab="Tarjetas">Tarjetas&nbsp;&nbsp;&nbsp;<i class="address book outline icon"></i></a>
                <?php } ?>
            </div>
        </div>
		
		<div class="ui stackable segment raised menu grid computer only" id="submenu_gestion" style="margin-top: 0;">
		    <div class="item "> <b>Panel Registros <i class="bars icon"></i></b></div>
		    <?php if ($tipoUsuario == 1 || $tipoUsuario == 2 || $tipoUsuario == 3) { ?>
			<a class="item violet" data-tab="Gestiones">Movimientos&nbsp;&nbsp;&nbsp;<i class="chalkboard icon"></i></a>
			<?php } ?>
			<?php if ($tipoUsuario == 2 || $tipoUsuario == 3) { ?>
			<!--<a class="item violet" data-tab="Asistencias">Asistencias&nbsp;&nbsp;&nbsp;<i class="calendar check outline icon"></i></a>-->
			<a class="item violet" data-tab="Abastecimientos">Abastecimiento&nbsp;&nbsp;&nbsp;<i class="gas pump icon"></i></a>
			<a class="item violet" data-tab="Requerimientos">Requerimientos&nbsp;&nbsp;&nbsp;<i class="car side icon"></i></a>
			<a class="item right violet" data-tab="Tarjetas">Tarjetas&nbsp;&nbsp;&nbsp;<i class="address book outline icon"></i></a>
			<?php } ?>
		</div>
			
		<div class="ui basic tab segment" data-tab="Gestiones" style="height: calc(100% - 45px - 46px - 48px); padding: 0;" >

            <h4 class="ui header">
                <i class="chalkboard icon"></i>
                <div class="content">
                    Movimiento Vehicular
                    <div class="sub header">Listado de Movimientos</div>
                </div>
            </h4>
            
            <div id="ListadoGestiones" class=""></div>
		</div>
		<div class="ui basic bottom attached tab segment" data-tab="Asistencias" style="height: calc(100% - 45px - 46px - 48px); padding: 0;">
			<h4 class="ui header">
				<i class="calendar check outline icon"></i>
				<div class="content">
					Asistencias
					<div class="sub header">Listado de Asistencia</div>
				</div>
			</h4>
			<div id="ListadoAsistencias" class=""></div>
		</div>
		<div class="ui basic bottom attached tab segment" data-tab="Abastecimientos" style="height: calc(100% - 45px - 46px - 48px); padding: 0;">
			<h4 class="ui header">
				<i class="gas pump icon"></i>
				<div class="content">
					Abastecimiento de Combustible
					<div class="sub header">Listado Abastecimiento de Combustible</div>
				</div>
			</h4>
			<div id="ListadoAbastecimientos" class=""></div>
		</div>
		<div class="ui basic bottom attached tab segment" data-tab="Requerimientos" style="height: calc(100% - 45px - 46px - 48px); padding: 0;">
			<h4 class="ui header">
				<i class="car side icon"></i>
				<div class="content">
					Requerimiento de Unidad
					<div class="sub header">Listado de Requerimientos</div>
				</div>
			</h4>
			<div id="ListadoRequerimientos" class=""></div>
		</div>
		<div class="ui basic bottom attached tab segment" data-tab="Tarjetas" style="height: calc(100% - 45px - 46px - 48px); padding: 0;">
			<h4 class="ui header">
				<i class="stream icon"></i>
				<div class="content">
					Tarjetas
					<div class="sub header">Listado de Tarjetas</div>
				</div>
			</h4>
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

<div class="ui basic inverted modal" id="modalVideoVerificacion">
	<div class="ui dimmer">
		<div class="ui active blue elastic text loader">Cargando...</div>
	</div>
	<i class="close icon"></i>
	<div class="header"><small>Capturar bien la tarjeta para un mejor escaneo.</small></div>
	<div class="content">
		<div id="camara"></div>
	</div>
</div>

<!-- ____________________________Modal personalizado para registro de las gestiones ____________________________ -->

<div class="ui large modal" id="modalVerificacion" style="max-height: 100%;">
	<h2 class="ui header">
		<i class="save icon"></i>
		<div class="content">
			Verificación Gestión
		</div>
	</h2>
	<div class="scrolling content" style="scrollbar-gutter: stable; max-width: none;">
		
		<input type="hidden" name="tran_gest_id" id="identificador" value="">
		
		<div class="ui two stackable cards">
			<div class="ui teal link card" >
				<div class="content">
					<div class="description">
						
						<div class="ui basic segment">
							<div class="ui fluid steps">
								<div class="step">
									<i class="user icon"></i>
									<div class="content center aligned">
										<div class="title" id="tran_con_nombres">---</div>
										<div class="description" id="tran_con_num_licencia"></div>
									</div>
								</div>
							</div>
						</div>
						
					</div>
				</div>
				<div class="extra content">
					<div class="center aligned author status">
						<span class="ui teal text"><i class="chevron up icon"></i> Detalles del Conductor  </span>
					</div>
				</div>
			</div>
			
			<div class="ui teal link card">
				<div class="content">
					<div class="description">
						
						<div class="ui basic segment">
							<div class="ui fluid steps">
								<div class="step">
									<i class="truck icon"></i>
									<div class="content center aligned">
										<div class="title" id="tran_uni_placa">---</div>
										<div class="description" id="tran_tip_name"></div>
									</div>
								</div>
							</div>
						</div>
						
					</div>
				</div>
				<div class="extra content">
					<div class="center aligned author status">
						<span class="ui teal text"><i class="chevron up icon"></i> Detalles del Unidad </span>
					</div>
				</div>
			</div>
		</div>
		
		<div class="ui stackable cards">
			
			<div class="ui fluid teal link card" >
				<div class="content">
					<div class="description">
						
						<div class="ui basic segment">
							<div class="ui fluid steps">
								<div class="step">
									<i class="clipboard outline icon"></i>
									<div class="content center aligned">
										<div class="title" id="tran_act_name">---</div>
										<div class="description"></div>
									</div>
								</div>
							</div>
						</div>
						
					</div>
				</div>
				<div class="extra content">
					<div class="center aligned author">
						<span class="ui teal text"><i class="chevron up icon"></i> Detalles de la Actividad </span>
					</div>
				</div>
			</div>
			
		</div>
		
		<h4 class="ui horizontal divider header">
			<i class="list icon"></i>
			Verificación
		</h4>

		<div class="ui two stackable cards">
			<div class="ui teal link card" >
				<div class="content">
					<div class="description">
						
						<div class="ui basic segment">
							<div class="ui fluid steps">
								<div class="step">
									<i class="tachometer alternate icon"></i>
									<div class="content center aligned" style="width: 80%;">
										<div class="title">
											<div class="ui tiny fluid icon input field">
												<i class="tachometer alternate icon"></i>
												<input type="number" class="Obligatorio" name="tran_gest_kilometraje_inicial" placeholder="Kilometraje" data-error="Ingrese el Kilometraje">
											</div>
										</div>
										<div class="description"></div>
									</div>
								</div>
							</div>
						</div>
							
					</div>
				</div>
				<div class="extra content">
					<div class="center aligned author">
						<span class="ui teal text"><i class="chevron up icon"></i> Ingrese el kilometraje de la unidad </span>
					</div>
				</div>
			</div>
			<div class="ui teal link card">
				<div class="content">
					<div class="description">
						
						<div class="ui basic fitted segment">
							<div class="ui fluid steps">
								<div class="ui inverted dimmer">
									<div class="ui active blue elastic loader"></div>
								</div>
										
								<div class="link step field" onclick="AbrirCamara($(this));" id="stepLector">
									<i class="ticket alternate icon"></i>
									<div class="content center aligned">
										<div class="title"></div>
										<div class="description"><span class="ui teal text">Click aqui para escanear la tarjeta <i class="hand point up outline icon"></i></span></div>
										<input type="hidden" class="Obligatorio" name="tran_gest__tar_tan_codigo" data-error="Ingrese la Tarjeta">
									</div>
								</div>
							</div>
								
						</div>
						
					</div>
				</div>
				<div class="extra content">
					<div class="center aligned author">
						<span class="ui teal text"><i class="chevron up icon"></i> Ingresar la Tarjeta </span>
					</div>
				</div>
			</div>
	
		</div>
		
		<h4 class="ui horizontal divider header">
			<i class="images icon"></i>
			Revisión
		</h4>
		
		<div class="ui fluid teal card">
			<div class="content">
				<div class="description" id="idMapeoImagenes">
					
				</div>
			</div>
			<div class="extra content">
				<div class="center aligned author">
					<span class="ui teal text"><i class="chevron up icon"></i> Revisión de Imagenes </span>
				</div>
			</div>
		</div>
		
		<div class="ui teal link horizontal fluid card" >
				<div class="content">
					<div class="description">
						
						<div class="ui basic segment">
							<div class="ui fluid steps">
								<div class="step">
									<div class="content center aligned" style="width: 100%;">
										<div class="title">
											<div class="ui tiny fluid icon input field">
												<input type="text" class="noObligatorio" name="tran_gest_observacion" placeholder="Observación" data-error="Ingrese Observación">
											</div>
										</div>
										<div class="description"></div>
									</div>
								</div>
							</div>
						</div>
							
					</div>
				</div>
				<div class="extra content">
					<div class="center aligned author">
						<span class="ui teal text"><i class="chevron up icon"></i> Ingrese Observación </span>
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

<!-- ____________________________Modal personalizado para el grupo de rutas___________________________________  -->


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

<div class="ui basic modal" id="modalAlert">
	<h1 class="ui huge icon header">
		<i class="check icon green" style="font-size: 500px;"></i>
		<br>
		<div class="content titulo" style="font-size: 40px; font-stretch: expanded;">
			---
		</div>
	</h1>
	<div class="content aligned center detalles">
		<p>...</p>
	</div>
</div>

<div class="ui modal" id="modalVerRutas">
	<h2 class="ui header">
		<i class="map marked alternate icon"></i>
		<div class="content">
			Rutas
			<div class="sub header">Detalles de las Rutas</div>
		</div>
	</h2>
	<div class="content aligned center detalles">
		
		<div class="ui active slow green double inline fast text loader">Cargando...</div>
	
		<div class="ui stackable top attached mini steps">
		
		</div>
		
	</div>
</div>

<div class="ui large modal" id="modalVerSeguimiento">
	<h2 class="ui header">
		<i class="map marked alternate icon"></i>
		<div class="content">
			Seguimiento GPS
			<div class="sub header">Seguimiento de la ruta en tiempo real</div>
		</div>
	</h2>
	<div class="content aligned center detalles">
		
		<!--<div class="ui active slow green double inline fast text loader">Cargando...</div>-->
		 <!--<input id="searchInput" type="text" placeholder="Buscar dirección...">-->
		
		<div id="mapGps" style="height: 500px;"></div>
		
	</div>
</div>

<script type="x-kendo/template" id="tplToolsPermisos">

	<button class="ui looping pulsating transition teal right labeled icon button" onclick="ModalRegistro();">
		<i class="plus icon"></i>
		Nuevo Permiso
	</button>
	
</script>

<script src="/be/js/pictarea.js"></script>

<div class="ui modal" id="modalCompletarRuta">
	<h2 class="ui header">
		<i class="map marked alternate icon"></i>
		<div class="content">
			Ruta
			<div class="sub header">Completar la Ruta</div>
		</div>
	</h2>
	<div class="content aligned center detalles">
		<div class="ui basic segment">
								
								<div class="ui fluid steps">
										
									<div class="step">
										<i class="tachometer alternate icon"></i>
										<div class="content center aligned" style="width: 90%;">
											<div class="title">
												<div class="ui mini fluid icon input">
													<i class="tachometer alternate icon"></i>
													<input type="text" class="Obligatorio" name="tran_asis_kilometraje_final" placeholder="Kilometraje" data-error="Ingrese el Kilometraje">
												</div>
											</div>
											<div class="description"><span class="ui teal text">Ingrese el kilometraje de la unidad <i class="caret square up outline icon"></i></span></div>
										</div>
									</div>
								</div>
								
							</div>
	</div>
	<div class="actions">
		<div class="ui green ok inverted button">
			<i class="save icon"></i>
			Completar
		</div>
		<div class="ui red cancel inverted button">
			<i class="remove icon"></i>
			Cancelar
		</div>
	</div>
</div>


<div class="ui modal" id="ModalHistorial" style="max-height: 100%;">
  	<i class="close icon"></i>
	<div class="ui header">
		<i class="tasks icon"></i>
		<div class="content">
			Detalles de la Gestión
			<div class="sub header">Lista de detalles de la Gestión</div>
		</div>
	</div>
	
  	<div class="scrolling content" id="contentHistorial" style="scrollbar-gutter: stable; max-width: none;">
  		
  		<div class="ui inverted dimmer">
  			<div class="ui text loader">Cargando...</div>
  		</div>
  		<div class="ui card fluid horizontal">
  			<div class="content">
  				<div class="header">
  					Registrar Observación
  				</div>
  				<div class="description">
  					<div class="ui fluid action input">
  						<input type="hidden" id="IdGestion">
  						<input type="text" placeholder="Ingresar Observacion" id="ContenidoObservacion">
  						<button class="ui teal button" onclick="RegistroObservacion();">Guardar</button>
  					</div>
  				</div>
  			</div>
  		</div>
  		
  		<h4 class="ui horizontal divider header">
  			<i class="center align icon"></i>
  			Historial
  		</h4>
  		
  		<div class="ui relaxed divided list" id="listHistorialGestion">

  		</div>
  		
  	</div>
  <div class="actions">
  	<div class="right actions">
	    <div class="ui red cancel inverted button">
	      <i class="times icon"></i>
	      Cerrar
	    </div>
	</div>
  </div>
</div>


<script type="text/javascript" charset="utf-8">

	kendo.culture("es-PE");
	
	
	function LimpiarModalVerificacion(){
		
		$("#modalVerificacion").find('input, select').each(function(index){
			
			if($(this).val() == '' && $(this)[0].classList.contains('Obligatorio') == true ){
				
				$(this).closest('.card').transition({
					animation: 'glow',
					 duration  : 5000,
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
			
				return false;
				
			}
			
		});
		
	}
	
	
	function modalVerificacion(_id){
		
		$("#modalVerificacion").modal({
			autofocus : false,
			allowMultiple: true,
			onShow: function(){
				$("#modalVerificacion .card").addClass('loading');
			},
			onVisible: function(){
				//mapMarker();
				
				BuscarGestion(_id);
				
			},
			onApprove: function(){
				
				ValidarDatos({
					tableKendo: 'ListadoGestiones',
					size: 'large',
					input: $("#modalVerificacion"),
					title: 'Nuevo registro',
					approve: {
						table: 'Gestiones'
					}
				});
				return false;
				
			},
			onHidden: function(){
				
				LimpiarModalVerificacion();
				
			}
		}).modal('show');
	}
	
	function ValidarGestion(){
		
		let _datos = {};
		
		let errores = 0;
		
		$("#modalVerificacion").find('.image').each(function(index){
			
			console.log($(this));
			console.log($(this).attr('id'));
			
			console.log($("#"+$(this).attr('id')).data('pictarea').value);
			
		});
		
		$("#modalVerificacion").find('input, select').each(function(index){
			
			if($(this).val() == '' && $(this)[0].classList.contains('Obligatorio') == true ){
				
				$(this).closest('.card').transition({
					animation: 'glow',
					 duration  : 5000,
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
			
				return false;
				
			}
			
			_datos[$(this).attr("name")] = $(this).val();		
			
		});
		
		return false;
		
		//return (errores == 0) ? RegistroGestion(_datos) : false;
	}
	
	function RegistroGestion(_datos){
		
		$.ajax({
			method: 'POST',
			url: '/transportes/wsg/procesos-transporte/registrar-gestion',
			data: {datos: JSON.stringify(_datos)}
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
					position: 'bottom attached',
					class: 'success',
					message: jsn.success,
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
				let tableKendo = $("#ListadoGestiones").data("kendoGrid");
				tableKendo.dataSource.read();
				
				LimpiarRegistroGestion();
				
				$("#modalRegistroGestiones").modal('hide');
					
			}
			
		});
		
	}
	
	function LimpiarModalVerificacion(){
		
		$("#modalVerificacion").find('input, select').each(function(index){
			
			$(this).val('');
			
			$(this).closest('.field').removeClass('error');
			$(this).closest('.field').removeClass('info');
			
			
		});
		
		$("#modalVerificacion #stepLector .title").text('');
		$("#modalVerificacion #stepLector").removeClass('completed');
		
	}
	
	function BuscarGestion(_id){
		
		let listGestion = new kendo.data.DataSource({
			transport: {
				read: {
					url: "/transportes/wsg/procesos-transporte/list-gestiones",
					dataType: "jsonp",
					type: 'post'
				},
				parameterMap: function (options) {
					var object = {};
					options.tran_gest_id = _id;
					options.map = true;
					object.params = JSON.stringify($.makeArray(options));
					return object;
				}
			},
			schema: {
				data: 'data',
			}
		});
				
		listGestion.fetch(function() {
			
			$.each(listGestion.data()[0], function(key, element){
				
				if(typeof listGestion.data()[0][key] == 'string'){
					
					$("#modalVerificacion").find('input[name="'+key+'"]').val(element);
					$("#modalVerificacion").find('#'+key).text(element);
				}
				
			});
					
			//GenerarListaRuta(listGestion.data()[0].tran_grup__rut_id_origen, JSON.parse(listGestion.data()[0].tran_grup__ruta)[0], true, $("#modalVerificacion .content")); // (Id origen, array de los destinos, booleano si es lectura o editar)
			
			CargarImagenMapa($("#modalVerificacion"), listGestion.data()[0]._unidad_files_id, listGestion.data()[0]._unidad_files_extencion, listGestion.data()[0]._unidad_files_nombre, listGestion.data()[0].mapeo);
			
			ValidacionNumerico({ input: $("#modalVerificacion input[name='tran_gest_kilometraje_inicial']"), max: 7 });
					
			$("#modalVerificacion .card").removeClass('loading');
		});
		
	}
	
	function IngresarGestion(_id, _table){
		
		
		ModalAcciones({ title: 'Desea Ingresar la Gestion, continuar?', url: '/transportes/wsg/procesos-transporte/cambiar-registro-especifico', data: { id: _id, table: _table, column: 'estado', value: 1 }, kendo: $("#ListadoGestiones")});	
		
		//ModalAcciones({input: $("#ModalAccion"), url: '/transportes/wsg/procesos-transporte/cambiar-registro-especifico', id: _id, table: _table, column: 'estado', value: 1, accion: 'Confirme la acción, Ingresar Gestion...'});
		
	}
	
	function CargarImagenMapa(contenedor, id, ext, name, map){
		
		contenedor.find('#idMapeoImagenes').empty();
		
		contenedor.find("#idMapeoImagenes").append('<input type="hidden" class="noObligatorio" name="tran_gest_map_revision" id="map_image_value" value="">');
		
		let ids = id.split(',');
		let exts = ext.split(',');
		let names = name.split(',');
		
		$.each(ids,function(index, element){
		
			
			contenedor.find('#idMapeoImagenes').append('<h4 class="ui mini horizontal left aligned divider header"><i class="image outline icon"></i>'+names[index]+'</h4>');
			
			contenedor.find('#idMapeoImagenes').append('<img id="unidad-'+element+'" class="ui fluid image" style="border: solid 1px black" src="/svc/get-file/transportes-unidades-unidades_'+element+'.'+exts[index]+'" usemap="#map-'+element+'" alt="'+names[index]+'">');
			
			contenedor.find('#idMapeoImagenes').append('<map id="map-'+element+'" name="map-'+element+'"></map>');
			
			$.each(map['unidades_'+element], function(key, area){
				
				contenedor.find('#map-'+element).append('<area target="'+area.tran_map_area_id+'" alt="'+area.tran_map_area_name+'" title="'+area.tran_map_area_name+'" coords="'+area.tran_map_area_coords+'" shape="'+area.tran_map_area_shape+'">');
				
			});
			
			$('#unidad-'+element).pictarea({
				rescaleOnResize: true,
				maxSelections: 1000
			});
			
			
			//$('#unidad-' + element).data('pictarea').$initialMap = contenedor.find('map#bd');
			//$('#unidad-' + element).data('pictarea').scheduleRedraw();
			//$('#unidad-' + element).data('pictarea').drawCanvas();
			
		});
	
		
		
		// return (procesado == ids.length) ? cargarImagenMapeo(ids) : '';
	
		
		/*contenedor.find('#map_image_value').val('');
		contenedor.find('.pictarea-img').attr('src', imagen);
		
		let map_image = contenedor.find('#map');
		let map_areas = contenedor.find('map');
		
		map_image.attr('src', imagen);
		map_areas.empty();
		
		$.each(areas, function(key, element){
			
			map_areas.append('<area target="'+element.tran_map_area_id+'" alt="'+element.tran_map_area_name+'" title="'+element.tran_map_area_name+'" coords="'+element.tran_map_area_coords+'" shape="'+element.tran_map_area_shape+'">');
			
		});
		
		map_image.data('pictarea').$initialMap = contenedor.find('map#bd');
		map_image.data('pictarea').scheduleRedraw();
		map_image.data('pictarea').drawCanvas();*/
		
	}

	
	var mark = false;
	
	function mapMarker(){
		
		if(mark != true){
			
			$('#map').pictarea({
				rescaleOnResize: true,
				maxSelections: 1000,
				
			}).on('selectArea.pictarea',function(evt) {
				
				let selects = $("#map_image_value").val().split(',');
				
				if (selects.includes(evt.area.target)) {
					
					selects.splice(selects.indexOf(evt.area.target), 1);
					
				}else{
					
					(selects != '') ? selects.push(evt.area.target) : selects = evt.area.target;
					
				}
				
				$("#map_image_value").val(selects);
				
				$.toast({
					//position: 'bottom attached',
					class: 'warning',
					message: 'Seleccion: '+evt.area.title,
					displayTime: 5000,
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
			});
			
			mark = true;
			
		}
		
	}
	
	
	function AbrirCamara(input){
		
		input.parent().dimmer('show');
		input.removeClass('completed');
		
		$("#modalVideoVerificacion").modal({
			closable: false,
			allowMultiple: true,
			onShow: function(){
				
			CargarLectorVerificacion(input);
				
			Quagga.onDetected(function (result) {
				let code = result.codeResult.code;
				
				input.find('.title').text(code);
				input.addClass('completed');
				input.find('input').val(code);
				
				$('#modalVideoVerificacion').modal('hide');
				
			});
				
			},
			onHidden: function(){
				Quagga.stop();
				input.parent().dimmer('hide');
				$("#modalVideoVerificacion").dimmer('hide');
			}
		}).modal('show');
		
	}
	
	function CargarLectorVerificacion(input){
		
		$("#modalVideoVerificacion").dimmer('show');
		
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
					
					$('#modalVideoVerificacion').modal('hide');
					
					console.error('Error al iniciar Lector:', err);
					return;
				}
				
				$("#modalVideoVerificacion").dimmer('hide');
				Quagga.start(); // Iniciar el escaneo
				console.log('Quagga iniciado correctamente');
				
			});
		

	}
	
	function InputsAbastecimiento(){
		
		ModalRegistro({
			modal: {
				tableKendo: 'ListadoAbastecimientos',
				size: 'large',
				input: $("#modalRegistro"),
				title: 'Nuevo registro',
				approve: {
					table: 'Abastecimientos'
				}
			},
			campos: {
				uno: {
					cantidad: 'two',
					inputs: {
						Unidad: {
							id: 'Unidad',
							name: 'tran_abas__tran_uni_id',
							type: 'select',
							format: 'select',
							sync: {
								url: '/transportes/wsg/procesos-transporte/list-unidades',
								text: 'tran_uni_placa',
								value: 'tran_uni_id',
								label: 'Unidad',
								change: SeleccionarUnidad,
								option: '-- Seleccione --'
							},
							error: 'Seleccione la Unidad'
						},
						Kilometraje: {
							id: 'Kilometraje',
							name: 'tran_abas__tran_uni_kilometraje',
							type: 'text',
							label: 'Kilometraje de la Unidad',
							error: 'Ingrese el Kilometraje'
						}
					}
				},
				dos: {
					cantidad: 'two',
					inputs: {
						Cantidad: {
							id: 'Cantidad',
							name: 'tran_abas_cantidad',
							type: 'text',
							label: 'Cantidad',
							error: 'Ingrese la Cantidad'
						},
						Rendimiento: {
							id: 'Rendimiento',
							name: 'tran_abas_rendimiento',
							type: 'text',
							label: 'Rendimiento',
							error: 'Ingrese el Rendimiento'
						}
					}
				},
				
			}
			
		});
		
	}
	
	function InputsGestion(idGrupoRuta){
		
		ModalRegistro({
			modal: {
				tableKendo: 'ListadoGestiones',
				size: 'large',
				input: $("#modalRegistro"),
				title: 'Nuevo registro',
				approve: {
					table: 'Gestiones'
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
								url: '/transportes/wsg/procesos-transporte/list-conductores',
								text: 'tran_con_nombres',
								value: 'tran_con_id',
								label: 'Conductor',
								option: '-- Seleccione --',
								parameterMap: function(options) {
									
									let object = {};
									
									object.params = JSON.stringify($.makeArray(options));
									object.valid = true;
									
									return object;
									
								}
							},
							error: 'Seleccione el Conductor'
						},
						Unidad: {
							id: 'Unidad',
							name: 'tran_gest__tran_uni_id',
							type: 'select',
							format: 'select',
							sync: {
								url: '/transportes/wsg/procesos-transporte/list-unidades',
								text: 'tran_uni_placa',
								value: 'tran_uni_id',
								label: 'Unidad',
								option: '-- Seleccione --',
								parameterMap: function(options) {
									
									let object = {};
									
									object.params = JSON.stringify($.makeArray(options));
									object.valid = true;
									
									return object;
									
								}
							},
							error: 'Seleccione la Unidad'
						}
					}
				},
				dos: {
					cantidad: 'two',
					inputs: {
						Actividad: {
							id: 'Actividad',
							name: 'tran_gest__tran_act_id',
							type: 'select',
							format: 'select',
							sync: {
								url: '/transportes/wsg/procesos-transporte/list-actividades',
								text: 'tran_act_name',
								value: 'tran_act_id',
								label: 'Actividad',
								option: '-- Seleccione --'
							},
							error: 'Seleccione la Actividad'
						},
						GrupoRuta: {
							id: 'GrupoRuta',
							name: 'tran_gest__tran_grup_id',
							type: 'select',
							format: 'select',
							sync: {
								url: '/transportes/wsg/procesos-transporte/list-grupos',
								text: 'tran_grup_name',
								value: 'tran_grup_id',
								label: 'Ruta',
								option: '-- Seleccione --',
								select: function(e){
									console.log(e);
									
									//MapGestion(e.dataItem.tran_grup_id);
									GenerarListaRuta(e.dataItem.tran_grup__rut_id_origen, JSON.parse(e.dataItem.tran_grup__ruta)[0], true); // (Id origen, array de los destinos, booleano si es lectura o editar)
								
								}
							},
							error: 'Seleccione la Ruta'
						}
					}
				},
				Comments: {
					id: 'Comments',
					type: 'template',
					template: '<div class="ui fluid teal link card"><div class="content"><div class="header"><i class="map marked alternate icon"></i>Ruta</div></div><div class="content">'+
							  '<div class="description"><div class="ui threaded comments" style="max-width: 100%;"></div></div></div><div class="extra content"><div class="center aligned author"><i class="minus square outline icon" style="visibility: visible;"></i> Guia de los destinos de la Ruta</div></div></div>'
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
					table: 'Unidades'
				},
				size: 'large'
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
								url:'/transportes/wsg/procesos-transporte/list-tipos',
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
								url: '/transportes/wsg/procesos-transporte/list-marcas',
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
				},
				hr: {
					divider: true,
					title: 'Revisión',
					icon: 'list'
				},
				siete: {
					type: 'template',
					template: '<div class="ui two stackable cards"><div class="ui teal link card" ><div class="content"><h5 class="ui header"><i class="clone outline icon"></i><div class="content">Conos</div></h5><div class="description">'+
							  '<div class="ui basic center aligned  segments"><div class="ui horizontal equal width segments">'+
							  '<div class="ui basic segment"><div class="ui test slider checkbox"><input type="radio" class="Obligatorio" name="tran_uni_conos" value="0" data-type="radio" data-error="Seleccione la cantidad de Conos"><label><b>0</b></label></div></div>'+
							  '<div class="ui basic segment"><div class="ui test slider checkbox"><input type="radio" class="Obligatorio" name="tran_uni_conos" value="1" data-type="radio"><label><b>1</b></label></div></div>'+
							  '<div class="ui basic segment"><div class="ui test slider checkbox"><input type="radio" class="Obligatorio" name="tran_uni_conos" value="2" data-type="radio"><label><b>2</b></label></div></div>'+
							  '</div></div></div></div><div class="extra content"><div class="center aligned author"><i class="minus square outline icon" style="visibility: visible;"></i> Cantidad de Conos en la Unidad</div></div></div>'+
							  '<div class="ui teal link card"><div class="content"><h5 class="ui header"><i class="clone outline icon"></i><div class="content">Tacos</div></h5><div class="description">'+
							  '<div class="ui basic center aligned  segments"><div class="ui horizontal stackable segments">'+
							  '<div class="ui basic segment"><div class="ui test slider checkbox"><input type="radio" class="Obligatorio" name="tran_uni_tacos" value="0" data-type="radio" data-error="Seleccione la cantidad de Tacos"><label><b>0</b></label></div></div>'+
							  '<div class="ui basic segment"><div class="ui test slider checkbox"><input type="radio" class="Obligatorio" name="tran_uni_tacos" value="1" data-type="radio"><label><b>1</b></label></div></div>'+
							  '<div class="ui basic segment"><div class="ui test slider checkbox"><input type="radio" class="Obligatorio" name="tran_uni_tacos" value="2" data-type="radio"><label><b>2</b></label></div></div>'+
							  '</div></div></div></div><div class="extra content"><div class="center aligned author"><i class="minus square outline icon" style="visibility: visible;"></i> Cantidad de Tacos en la Unidad</div></div></div></div>'
				},
				ocho: {
					type: 'template',
					template: '<div class="ui two stackable cards"><div class="ui teal link card" ><div class="content"><h5 class="ui header"><i class="clone outline icon"></i><div class="content">Gata</div></h5><div class="description">'+
							  '<div class="ui basic center aligned  segments"><div class="ui horizontal stackable segments">'+
							  '<div class="ui basic segment"><div class="ui test slider checkbox"><input type="radio" class="Obligatorio" name="tran_uni_gata" value="1" data-type="radio" data-error="Seleccione disponibilidad de Gata"><label><b>Si</b></label></div></div>'+
							  '<div class="ui basic segment"><div class="ui test slider checkbox"><input type="radio" class="Obligatorio" name="tran_uni_gata" value="0" data-type="radio"><label><b>No</b></label></div></div>'+
							  '</div></div></div></div><div class="extra content"><div class="center aligned author"><i class="minus square outline icon" style="visibility: visible;"></i> Disponibilidad de Gata en la Unidad</div></div></div>'+
							  '<div class="ui teal link card"><div class="content"><h5 class="ui header"><i class="clone outline icon"></i><div class="content">Llave de Ruedas</div></h5><div class="description">'+
							  '<div class="ui basic center aligned  segments"><div class="ui horizontal stackable segments">'+
							  '<div class="ui basic segment"><div class="ui test slider checkbox"><input type="radio" class="Obligatorio" name="tran_uni_llave_ruedas" value="1" data-type="radio" data-error="Seleccione disponibilidad de Llave de Ruedas"><label><b>Si</b></label></div></div>'+
							  '<div class="ui basic segment"><div class="ui test slider checkbox"><input type="radio" class="Obligatorio" name="tran_uni_llave_ruedas" value="0" data-type="radio"><label><b>No</b></label></div></div>'+
							  '</div></div></div></div><div class="extra content"><div class="center aligned author"><i class="minus square outline icon" style="visibility: visible;"></i> Disponiblidad de Llave de Ruedas en la Unidad</div></div></div></div>'
				},
				nueve: {
					type: 'template',
					template: '<div class="ui two stackable cards"><div class="ui teal link card" ><div class="content"><h5 class="ui header"><i class="first aid icon"></i><div class="content">Botiquin </div></h5><div class="description">'+
							  '<div class="ui basic center aligned  segments"><div class="ui horizontal stackable segments">'+
							  '<div class="ui basic segment"><div class="ui test slider checkbox"><input type="radio" class="Obligatorio" name="tran_uni_botiquin" value="2" data-type="radio" data-error="Seleccione disponibilidad de Botiquin"><label><b>Vigente</b></label></div></div>'+
							  '<div class="ui basic segment"><div class="ui test slider checkbox"><input type="radio" class="Obligatorio" name="tran_uni_botiquin" value="1" data-type="radio"><label><b>Vencido</b></label></div></div>'+
							  '<div class="ui basic segment"><div class="ui test slider checkbox"><input type="radio" class="Obligatorio" name="tran_uni_botiquin" value="0" data-type="radio"><label><b>No Tiene</b></label></div></div>'+
							  '</div></div></div></div><div class="extra content"><div class="center aligned author"><i class="minus square outline icon" style="visibility: visible;"></i> Disponibilidad del Botiquin en la Unidad</div></div></div>'+
							  '<div class="ui teal link card"><div class="content"><h5 class="ui header"><i class="exclamation triangle icon"></i><div class="content">Triangulo de Seguridad</div></h5><div class="description">'+
							  '<div class="ui basic center aligned  segments"><div class="ui horizontal stackable segments">'+
							  '<div class="ui basic segment"><div class="ui test slider checkbox"><input type="radio" class="Obligatorio" name="tran_uni_triangulo_seguridad" value="1" data-type="radio" data-error="Seleccione Disponibilidad Triangulo de Seguridad"><label><b>Si</b></label></div></div>'+
							  '<div class="ui basic segment"><div class="ui test slider checkbox"><input type="radio" class="Obligatorio" name="tran_uni_triangulo_seguridad" value="0" data-type="radio"><label><b>No</b></label></div></div>'+
							  '</div></div></div></div><div class="extra content"><div class="center aligned author"><i class="minus square outline icon" style="visibility: visible;"></i> Disponibilidad de Triangulo de Seguridad en la Unidad</div></div></div></div>'
				},
				diez: {
					type: 'template',
					template: '<div class="ui two stackable cards"><div class="ui teal link card" ><div class="content"><h5 class="ui header"><i class="fire extinguisher icon"></i><div class="content">Extintor </div></h5><div class="description">'+
							  '<div class="ui basic center aligned  segments"><div class="ui horizontal stackable segments">'+
							  '<div class="ui basic segment"><div class="ui test slider checkbox"><input type="radio" class="Obligatorio" name="tran_uni_extintor" value="2" data-type="radio" data-error="Seleccione Disponibilidad de Extintor"><label><b>Vigente</b></label></div></div>'+
							  '<div class="ui basic segment"><div class="ui test slider checkbox"><input type="radio" class="Obligatorio" name="tran_uni_extintor" value="1" data-type="radio"><label><b>Vencido</b></label></div></div>'+
							  '<div class="ui basic segment"><div class="ui test slider checkbox"><input type="radio" class="Obligatorio" name="tran_uni_extintor" value="0" data-type="radio"><label><b>No Tiene</b></label></div></div>'+
							  '</div></div></div></div><div class="extra content"><div class="center aligned author"><i class="minus square outline icon" style="visibility: visible;"></i> Disponibilidad de Extinror en la Unidad</div></div></div>'+
							  '<div class="ui teal link card"><div class="content"><h5 class="ui header"><i class="clone outline icon"></i><div class="content">Llanta de Repuesto</div></h5><div class="description">'+
							  '<div class="ui basic center aligned  segments"><div class="ui horizontal stackable segments">'+
							  '<div class="ui basic segment"><div class="ui test slider checkbox"><input type="radio" class="Obligatorio" name="tran_uni_llanta_repuesto" value="1" data-type="radio" data-error="Seleccione Disponibilidad Llanta de Repuesto"><label><b>Si</b></label></div></div>'+
							  '<div class="ui basic segment"><div class="ui test slider checkbox"><input type="radio" class="Obligatorio" name="tran_uni_llanta_repuesto" value="0" data-type="radio"><label><b>No</b></label></div></div>'+
							  '</div></div></div></div><div class="extra content"><div class="center aligned author"><i class="minus square outline icon" style="visibility: visible;"></i> Disponibilidad Llanta de Repuesto en la Unidad</div></div></div></div>'
				},
				once: {
					type: 'template',
					template: '<div class="ui two stackable cards"><div class="ui teal link card"><div class="content"><h5 class="ui header"><i class="calendar alternate outline icon"></i><div class="content">Tarjeta de Propiedad</div></h5><div class="description">'+
							  '<div class="ui basic center aligned  segments"><div class="ui horizontal stackable segments">'+
							  '<div class="ui basic segment"><div class="ui test slider checkbox"><input type="radio" class="Obligatorio" name="tran_uni_tarjeta_propiedad" value="1" data-type="radio" data-error="Seleccione Disponibilidad Tarjeta de Propiedad"><label><b>Si</b></label></div></div>'+
							  '<div class="ui basic segment"><div class="ui test slider checkbox"><input type="radio" class="Obligatorio" name="tran_uni_tarjeta_propiedad" value="0" data-type="radio"><label><b>No</b></label></div></div>'+
							  '</div></div></div></div><div class="extra content"><div class="center aligned author"><i class="minus square outline icon" style="visibility: visible;"></i> Disponibilidad de Tarjeta de Propiedad en la Unidad</div></div></div>'+
							  '<div class="ui teal link card"><div class="content"><h5 class="ui header"><i class="braille icon"></i><div class="content">Espejos</div></h5><div class="description">'+
							  '<div class="ui basic center aligned  segments"><div class="ui basic horizontal stackable segments">'+
							  '<div class="ui basic segment"><div class="ui test slider checkbox"><input type="radio" class="Obligatorio" name="tran_uni_espejo_operativo" value="1" data-type="radio" data-error="Marque La opcion Operativo"><label><b>Operativo</b></label></div></div>'+
							  '<div class="ui basic segment"><div class="ui fluid icon input"><input type="text" class="Obligatorio" placeholder="Cuantos" name="tran_uni_espejo_operativo_cantidad" data-type="text" data-error="Ingrese la Cantidad de luces Operativos"><i class="caret left icon"></i></div></div></div>'+
							  '<div class="ui basic horizontal stackable segments"><div class="ui basic segment"><div class="ui test slider checkbox"><input type="radio" class="Obligatorio" name="tran_uni_espejo_inoperativo" value="1" data-type="radio" data-error="Marque la opcion Inoperativo"><label><b>Inoperativo</b></label></div></div>'+
							  '<div class="ui basic segment"><div class="ui fluid icon input"><input type="text" class="Obligatorio" placeholder="Cuantos" name="tran_uni_espejo_inoperativo_cantidad" data-type="text" data-error="Ingrese la Cantidad de luces Inoperativos"><i class="caret left icon"></i></div></div>'+
							  '</div></div></div></div><div class="extra content"><div class="center aligned author"><i class="minus square outline icon" style="visibility: visible;"></i> Disponibilidad de Espejos en la Unidad</div></div></div></div>'
				},
				doce: {
					type: 'template',
					template: '<div class="ui two stackable cards"><div class="ui teal link card"><div class="content"><h5 class="ui header"><i class="lightbulb icon"></i><div class="content">Luces Delanteras</div></h5><div class="description">'+
					'<div class="ui basic center aligned  segments"><div class="ui horizontal stackable segments">'+
					'<div class="ui basic segment"><div class="ui test slider checkbox"><input type="radio" class="Obligatorio" name="tran_uni_luces_delanteras" value="1" data-type="radio" data-error="seleccione Disponibilidad de Luces Delanteras"><label><b>Operativos</b></label></div></div>'+
					'<div class="ui basic segment"><div class="ui test slider checkbox"><input type="radio" class="Obligatorio" name="tran_uni_luces_delanteras" value="0" data-type="radio"><label><b>Inoperativos</b></label></div></div>'+
					'</div></div></div></div><div class="extra content"><div class="center aligned author"><i class="minus square outline icon" style="visibility: visible;"></i> Disponibilidad de Luces Delanteras en la Unidad </div></div></div>'+
					'<div class="ui teal link card"><div class="content"><h5 class="ui header"><i class="lightbulb icon"></i><div class="content">Luces de Freno</div></h5><div class="description">'+
					'<div class="ui basic center aligned  segments"><div class="ui horizontal stackable segments">'+
					'<div class="ui basic segment"><div class="ui test slider checkbox"><input type="radio" class="Obligatorio" name="tran_uni_luces_freno" value="1" data-type="radio" data-error="Seleccione Disponibilidad Luces de Freno"><label><b>Operativos</b></label></div></div>'+
					'<div class="ui basic segment"><div class="ui test slider checkbox"><input type="radio" class="Obligatorio" name="tran_uni_luces_freno" value="0" data-type="radio"><label><b>Inoperativos</b></label></div></div>'+
					'</div></div></div></div><div class="extra content"><div class="center aligned author"><i class="minus square outline icon" style="visibility: visible;"></i> Disponibilidad Luces de Freno en la Unidad </div></div></div></div>'
				},
				trece: {
					type: 'template',
					template: '<div class="ui two stackable cards"><div class="ui teal link card"><div class="content"><h5 class="ui header"><i class="lightbulb icon"></i><div class="content">Luces de Retroceso</div></h5><div class="description">'+
					'<div class="ui basic center aligned  segments"><div class="ui horizontal stackable segments">'+
					'<div class="ui basic segment"><div class="ui test slider checkbox"><input type="radio" class="Obligatorio" name="tran_uni_luces_retroceso" value="1" data-type="radio" data-error="Seleccione Disponibilidad Luces de Retroceso"><label><b>Operativos</b></label></div></div>'+
					'<div class="ui basic segment"><div class="ui test slider checkbox"><input type="radio" class="Obligatorio" name="tran_uni_luces_retroceso" value="0" data-type="radio"><label><b>Inoperativos</b></label></div></div>'+
					'</div></div></div></div><div class="extra content"><div class="center aligned author"><i class="minus square outline icon" style="visibility: visible;"></i> Disponibilidad Luces de Retroceso en la Unidad </div></div></div>'+
					'<div class="ui teal link card"><div class="content"><h5 class="ui header"><i class="gas pump icon"></i><div class="content">Nivel de Combustible</div></h5><div class="description">'+
					'<div class="ui basic center aligned  segments"><div class="ui horizontal stackable segments">'+
					'<div class="ui basic segment"><div class="ui test slider checkbox"><input type="radio" class="Obligatorio" name="tran_uni_nivel_combustible" value="0" data-type="radio" data-error="Seleccione Nivel de Combustible"><label><b>Reserva</b></label></div></div>'+
					'<div class="ui basic segment"><div class="ui test slider checkbox"><input type="radio" class="Obligatorio" name="tran_uni_nivel_combustible" value="1" data-type="radio"data-error="Seleccione Nivel de Combustible"><label><b>1/4</b></label></div></div>'+
					'<div class="ui basic segment"><div class="ui test slider checkbox"><input type="radio" class="Obligatorio" name="tran_uni_nivel_combustible" value="2" data-type="radio" data-error="Seleccione Nivel de Combustible"><label><b>1/2</b></label></div></div>'+
					'<div class="ui basic segment"><div class="ui test slider checkbox"><input type="radio" class="Obligatorio" name="tran_uni_nivel_combustible" value="3" data-type="radio"><label><b>3/4</b></label></div></div>'+
					'<div class="ui basic segment"><div class="ui test slider checkbox"><input type="radio" class="Obligatorio" name="tran_uni_nivel_combustible" value="4" data-type="radio"><label><b>Full</b></label></div></div>'+
					'</div></div></div></div><div class="extra content"><div class="center aligned author"><i class="minus square outline icon" style="visibility: visible;"></i> Nivel de Combustible de la Unidad</div></div></div></div>'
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
					table: 'Conductores'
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
					table: 'Actividades'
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
					table: 'Marcas'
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
	
	function InputsRuta(coords = '-12.0831185,-76.9819688'){
		
		ModalRegistro({
			modal: {
				tableKendo: 'ListadoRutas',
				input: $("#modalRegistro"),
				title: 'Registro de Ruta',
				approve: {
					table: 'Rutas'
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
					table: 'Tipos',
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
	
	function InputsGrupoRuta(datosMapa){
		
		ModalRegistro({
			modal: {
				tableKendo: 'ListadoGrupos',
				input: $("#modalRegistro"),
				title: 'Registro del Grupo de Rutas',
				size: 'large',
				allowMultiple: true,
				approve: {
					table: 'Grupos',
				}
			},
			campos: {
				uno: {
					cantidad: 'two',
					inputs: {
						Nombre: {
							id: 'Nombre',
							name: 'tran_grup_name',
							type: 'text',
							label: 'Nombre del Grupo',
							icon: 'info circle',
							error: 'Ingrese el Nombre del Grupo'
						},
						Origen: {
							id:'Origen',
							name: 'tran_grup__rut_id_origen',
							type: 'select',
							format: 'select',
							sync: {
								url: '/transportes/wsg/procesos-transporte/list-rutas',
								text: 'tran_rut_name',
								value: 'tran_rut_id',
								label: 'Origen',
								option: '-- Seleccione --',
								select: AsignarOrigen,
								deselect: RemoverOrigen
							},
							error: 'Seleccione el Origen'
						}
					}
				},
				Destino: {
					id: 'Destino',
					name: 'tran_grup__rut_id_destino',
					type: 'select',
					format: 'select',
					required: false,
					sync: {
						url: '/transportes/wsg/procesos-transporte/list-rutas',
						text: 'tran_rut_name',
						value: 'tran_rut_id',
						label: 'Destinos',
						option: '-- Seleccione --',
						select: AsignarDestino,
						deselect: RemoverDestino,
						close: function(e){
							
							console.log('close');
							
						}
					},
					error: 'Seleccione la Ruta'
				},
				Comments: {
					id: 'Comments',
					type: 'template',
					template: '<div class="ui fluid teal link card"><div class="content"><div class="header"><i class="map marked alternate icon"></i>Ruta</div></div><div class="content">'+
							  '<div class="description"><div class="ui threaded comments" style="max-width: 100%;"></div></div></div><div class="extra content"><div class="center aligned author"><i class="minus square outline icon" style="visibility: visible;"></i> Guia de los destinos de la Ruta</div></div></div>'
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
			allowMultiple: (data.modal.allowMultiple) ? data.modal.allowMultiple : false,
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
						sync[key+'_'+element.type] = { id: element.id, tipo: element.type,  text: element.sync.text, value: element.sync.value, url: element.sync.url, option: element.sync.option, label: element.sync.label, change: element.sync.change , select: element.sync.select, close: element.sync.close, parameterMap: element.sync.parameterMap };
					}
					
					if(element.type == 'multiple'){
						
						input += inputMultiple(element);
						sync[key+'_'+element.type] = { id: element.id, tipo: element.type,  text: element.sync.text, value: element.sync.value, url: element.sync.url, option: element.sync.option, label: element.sync.label, change: element.sync.change, select: element.sync.select , deselect: element.sync.deselect, close: element.sync.close , parameterMap: element.sync.parameterMap };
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
					
					if(element.sticky == true){
						
						sync[key+'_'+element.id] = { id: element.id, sticky: element.sticky};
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
					sync[key+'_'+element.type] = { id: element.id, tipo: element.type,  text: element.sync.text, value: element.sync.value, url: element.sync.url, option: element.sync.option, label: element.sync.label, change: element.sync.change , select: element.sync.select , close: element.sync.close , parameterMap: element.sync.parameterMap};
				}
				
				if(element.type == 'multiple'){
						
					input += inputMultiple(element);
					sync[key+'_'+element.type] = { id: element.id, tipo: element.type,  text: element.sync.text, value: element.sync.value, url: element.sync.url, option: element.sync.option, label: element.sync.label, change: element.sync.change , select: element.sync.select , deselect: element.sync.deselect , close: element.sync.close , parameterMap: element.sync.parameterMap};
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
				
				
				if(element.sticky == true){
						
					sync[key+'_'+element.id] = { id: element.id, sticky: element.sticky};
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
						kendoDropDownList({ input: $("#"+element.id), text: element.text , value: element.value , url: element.url , option: element.option , label: element.label, change: element.change , select: element.select , close: element.close , parameterMap: element.parameterMap});
						break;
					case 'multiple':
						kendoMultiSelect({ input: $("#"+element.id), text: element.text , value: element.value , url: element.url , option: element.option , label: element.label, change: element.change , select: element.select , deselect: element.deselect , close: element.close });
						break;
					case 'file':
						SubirArchivosTemporales($("#"+element.id), element.typeFile, element.multiple);
						break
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
				
				switch(element.sticky){
					
					case true:
						$("#"+element.id).closest('.ui.sticky').sticky({
							context: '#modalRegistro'
						});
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
		
		let sticky = (data.sticky == true) ? 'ui sticky' : '';
		
		input += '<div class="field '+sticky+'">';
		
		input += '<select id="'+data.id+'" class="ui tiny segment '+clases+'" name="'+data.name+'" data-type="'+data.format+'" data-error="'+data.error+'"></select>'
		
		input += '</div>';
		
		return input;
	}
	
	function inputMultiple(data){
		
		let input = '';
		
		let clases = (data.class) ? data.class : '';
		
		clases += (data.required == false) ? ' noObligatorio' : ' Obligatorio';
		
		input += '<div class="field">';
		
		input += '<select id="'+data.id+'" class="ui tiny segment '+clases+'" multiple="multiple" name="'+data.name+'" data-type="'+data.format+'" data-error="'+data.error+'"></select>'
		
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
		let valores = {};
		
		let errores = 0;
		
		data.input.find('input, select').each(function(index){
			
			if($(this).val() == '' && $(this)[0].classList.contains('Obligatorio') == true ){
				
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
				
			}else{
				
				if($(this).attr('type') == 'radio' && !$("input[name="+$(this).attr("name")+"]:checked").val()){
					
					$(this).closest('.card').transition({
						animation: 'glow',
						 duration  : 5000,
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
					
					return false;
					
				}
				
			}
			
			$(this).closest('.field').removeClass('error');
			$(this).closest('.field').addClass('info');
			
			if($(this)[0].classList.contains('Obligatorio') == true || $(this)[0].classList.contains('noObligatorio') == true ){
				
				if($(this).attr('type') == 'radio'){
					
					_datos[$(this).attr("name")] = $("input[name="+$(this).attr("name")+"]:checked").val();	
					
				}else{
					
					_datos[$(this).attr("name")] = $(this).val();		
					
				}
				
				if(_datos.tran_grup__rut_id_destino){
					
					switch($(this).attr('name')){
						case 'kilometraje':
							valores[$(this).closest('.step').attr('id')] = {...valores[$(this).closest('.step').attr('id')], ...{ kilometraje : $(this).val()}};	
							break;
						case 'tiempo':
							valores[$(this).closest('.step').attr('id')] = {...valores[$(this).closest('.step').attr('id')], ...{ tiempo : $(this).val()}};
							break;
					}
					
					_datos['tran_grup__ruta'] = JSON.stringify($.makeArray(valores));
					
				}
				
			}
			
			if($(this).attr("name") == 'tran_gest_map_revision'){
				
				let value = [];
				
				$("#modalVerificacion").find('img.image').each(function(index){
					
					($(this).data('pictarea').value) ? value.push(...$(this).data('pictarea').value) : '';
					_datos['tran_gest_map_revision'] = value.join(',');
			
				});
				
			}
			
		});
		
		return (errores == 0) ? RegistrarDatos(data.approve.table, _datos, data.tableKendo, data.input) : false;
		
	}
	
	function RegistrarDatos(_type, _datos, table, modal){
		
		$.ajax({
			method: 'POST',
			url:  '/transportes/wsg/procesos-transporte/registrar-datos/',
			data: {datos: JSON.stringify(_datos), type: _type, id: modal.find("#identificador").val()}
		}).done(function(jsn){
			
			if(jsn.status == 1){
				
				if(jsn.input){
					
					$("input[name='"+jsn.input+"']").closest('.field').removeClass('info');
					$("input[name='"+jsn.input+"']").closest('.field').addClass('error');
				
				}
				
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
				
				modal.modal('hide');
				
				let tableKendo = $("#"+table).data("kendoGrid");
				tableKendo.dataSource.read();
				
			}
		});
		
	}
  
  var startPage = function() {
  	
	// -------------- Datos Session - Modulo ---------------------- //
  	$("#Session_Permiso").text('<?= $SessionPermiso ?>');
  	$("#Session_SubModulo").text('<?= $SessionSubModulo ?>');
  	$("#Session_Modulo").text('<?= $SessionModulo ?>');
  	
  	//CargarLectorVerificacion($("#stepLector"));
  	
  	$('#menuTotal .item').tab({
  	    cache: true,
  		onFirstLoad: function(tabPath, parameterArray, historyEvent){
  			switch (tabPath) {
  				case 'registro':
  				    
  				    $('#btn_submenu_registros').popup({
  				        context: '#popup_submenu_registros',
  				        inline: true,
  				        position: 'bottom left',
  				        hoverable  : true,
  				    });
  				    
  					$('#submenu_registros .item').tab({
  						onFirstLoad: function(tabPath, parameterArray, historyEvent){
  							let table = tabPath;
  							switch (tabPath) {
  								case 'Unidades': 
  									TableKendo({ 
  										variable: 'Unidades', 
  										input: $("#ListadoUnidades"), 
  										template: '<button class="ui looping pulsating transition teal right labeled icon button" onclick="InputsUnidad();"><i class="plus icon"></i>Registro Nuevo</button>'+
  												  '<button class="ui looping pulsating transition green right labeled icon button" onclick="ExcelKendoGrid('+ "'"+tabPath +"'" + ');"><i class="file excel outline icon"></i>Excel Listado</button>',
  										url: '/transportes/wsg/procesos-transporte/list-unidades',
  										fields: {
  											id: 'tran_uni_id',
  											fields: {
  												tran_uni_id: { type: 'number' },
  												tran_uni_placa: { type: 'string' },
  												tran_marc_name: { type: 'enums' },
  												tran_tip_name: { type: 'enums' },
  												tran_uni_modelo: { type: 'string' },
  												tran_uni_vto_seguro_vehicular: { type: 'date' },
  												tran_uni_vto_seguro_vehicular_estado: { type: 'enums' },
  												tran_uni_vto_soat: { type: 'date'},
  												tran_uni_vto_soat_estado: { type: 'enums' },
  												tran_uni_vto_revision_tecnica: { type: 'date' },
  												tran_uni_vto_revision_tecnica_estado: { type: 'enums' },
  												
  											}
  										},
  										columns: [
  											{ 
  											    width: 200,
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: 200,
  												attributes: { style: 'text-align: center'},
  												template: '<div class="ui teal fitted toggle checkbox" onclick="CambiarEstado($(this),#= tran_uni_id #,'+"'"+tabPath+"'"+');"><input type="checkbox" # if (tran_uni_estado != 0) { # checked # } # ><label></label></div>'
  											},
  											{ 
  												field: "tran_uni_id", title: "ID", width: 200,
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">ID</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: 200,
  												attributes: { style: 'text-align: center'},
  												hidden: true
  											},
  											{ 
  												field: "tran_uni_placa", title: "Placa", width: 200,
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Placa</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												sortable: false 
  											},
  											{ 
  												field: "tran_marc_name", title: "Marca", width: 200,
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Marca</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												filterable: { 
  													ui: function(element){
  														element.kendoDropDownList({
  															dataSource: {
  																transport: {
  																	read: {
  																		url: "/transportes/wsg/procesos-transporte/list-marcas/",
  																		dataType: "jsonp"
  																	},
  																},
  																schema: {
  																	data: 'data',
  																	total: 'count'
  																}
  															},
  															dataTextField: "tran_marc_name",
  															dataValueField: "tran_marc_id",
  															optionLabel: "-- Seleccione --"
  														}) 
  													}
  												},
  												sortable: false
  											},
  											{ 
  												field: "tran_tip_name", title: "Tipo", width: 200,
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Tipo</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												filterable: { 
  													ui: function(element){
  														element.kendoDropDownList({
  															dataSource: {
  																transport: {
  																	read: {
  																		url: "/transportes/wsg/procesos-transporte/list-tipos/",
  																		dataType: "jsonp"
  																	},
  																},
  																schema: {
  																	data: 'data',
  																	total: 'count'
  																}
  															},
  															dataTextField: "tran_tip_name",
  															dataValueField: "tran_tip_id",
  															optionLabel: "-- Seleccione --"
  														}) 
  													}
  												},
  												sortable: false
  											},
  											{ 
  												field: "tran_uni_modelo", title: "Modelo", width: 200,
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Modelo</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												sortable: false
  											},
  											{ 
  												field: "tran_uni_vto_seguro_vehicular", title: "Fecha Seguro Vehicular", width: 200,
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Fecha Seguro Vehicular</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												hidden: true,
  												format: "{0:D}"
  											},
  											{ 
  												field: "tran_uni_vto_seguro_vehicular_estado", title: "Vigencia Seguro Vehicular", width: 200,
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Vigencia Seguro Vehicular</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												template: '<div class="ui fluid looping pulsating transition # if (tran_uni_vto_seguro_vehicular_estado == "Vencido") { # red # } else { # green # } # label">#= tran_uni_vto_seguro_vehicular_estado #</div>',
  												filterable:{
  													ui: function(element){
  														element.kendoDropDownList({
  															dataSource: [{ value: "Vigente", text: "Vigente" }, { value: "Vencido", text: "Vencido" }],
  															optionLabel: "--Select--",
  															dataTextField: "text",
  															dataValueField: "value"
  														});
  													}
  												},
  												sortable: false
  											},
  											{ 
  												field: "tran_uni_vto_soat", title: "Fecha Soat", width: 200,
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Fecha Soat</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												hidden: true,
  												format: "{0:D}"
  											},
  											{ 
  												field: "tran_uni_vto_soat_estado", title: "Vigencia Soat", width: 200,
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Vigencia Soat</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												template: '<div class="ui fluid looping pulsating transition # if (tran_uni_vto_soat_estado == "Vencido") { # red # } else { # green # } # label">#= tran_uni_vto_soat_estado #</div>',
  												filterable:{
  													ui: function(element){
  														element.kendoDropDownList({
  															dataSource: [{ value: "Vigente", text: "Vigente" }, { value: "Vencido", text: "Vencido" }],
  															optionLabel: "--Select--",
  															dataTextField: "text",
  															dataValueField: "value"
  														});
  													}
  												},
  												sortable: false
  											},
  											{ 
  												field: "tran_uni_vto_revision_tecnica", title: "Fecha Revision Tecnica", width: 200,
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Fecha Revisión Tecnica</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												hidden: true,
  												format: "{0:D}"
  											},
  											{ 
  												field: "tran_uni_vto_revision_tecnica_estado", title: "Vigencia Revision Tecnica", width: 200,
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Vigencia Revisión Tecnica</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												template: '<div class="ui fluid looping pulsating transition # if (tran_uni_vto_revision_tecnica_estado == "Vencido") { # red # } else { # green # } # label">#= tran_uni_vto_revision_tecnica_estado #</div>',
  												filterable:{
  													ui: function(element){
  														element.kendoDropDownList({
  															dataSource: [{ value: "Vigente", text: "Vigente" }, { value: "Vencido", text: "Vencido" }],
  															optionLabel: "--Select--",
  															dataTextField: "text",
  															dataValueField: "value"
  														});
  													}
  												},
  												sortable: false
  											},
  											{
  												title: 'Acciones',
  												width: 200,
  												attributes: { style: 'text-align: center'},
  												headerTemplate: '<div class="ui fluid blue basic top attached label" style="height: 100%;">Acciones</div>',
  												headerAttributes: { style: "text-align: center;" },
  												template: '<a class="ui teal basic label icon" data-content="Editar" data-variation="teal small" data-position="left center" onclick="EditarRegistro(#= tran_uni_id #,'+"'"+tabPath+"'"+')"><i class="edit icon"></i></a>'+
  														  '<a class="ui red basic label icon" data-content="Eliminar" data-variation="red small" data-position="left center" onclick="EliminarRegistro(#= tran_uni_id #,'+"'"+tabPath+"'"+');"><i class="trash icon"></i></a>'
  											}
  										]
  									});
  									break;
  								case 'Conductores':
  									TableKendo({ 
  										variable: 'Conductores', 
  										input: $("#ListadoConductores"), 
  										template: '<button class="ui looping pulsating transition teal right labeled icon button" onclick="InputsConductor();"><i class="plus icon"></i>Registro Nuevo</button>'+
  												  '<button class="ui looping pulsating transition green right labeled icon button" onclick="ExcelKendoGrid('+ "'"+tabPath +"'" + ');"><i class="file excel outline icon"></i>Excel Listado</button>',
  										url: '/transportes/wsg/procesos-transporte/list-conductores',
  										fields: {
  											id: 'tran_con_id',
  											fields: {
  												tran_con_id: { type: 'number' },
  												tran_con_nombres: { type: 'string' },
  												tran_con_dni: { type: 'number' },
  												tran_con_num_licencia: { type: 'string' },
  												tran_con_revalidacion_licencia: { type: 'date' },
  												tran_con_revalidacion_licencia_estado: { type: 'enums' }
  											}
  										},
  										columns: [
  											{ 
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '150px',
  												minScreenWidth: 1000,
  												attributes: { style: 'text-align: center'},
  												template: '<div class="ui teal fitted toggle checkbox" onclick="CambiarEstado($(this),#= tran_con_id #,'+"'"+tabPath+"'"+');"><input type="checkbox" # if (tran_con_estado != 0) { # checked # } # ><label></label></div>'
  											},
  											{ 
  												field: "tran_con_id", title: "ID",
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">ID</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												hidden: true
  											},
  											{ 
  												field: "tran_con_nombres", title: "Nombres",
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Conductor</div>',
  												headerAttributes: { style: "text-align: center; min-width: 100px;" },
  												attributes: { style: 'text-align: center'},
  												minResizableWidth: '200px',
  												sortable: false
  											},
  											{ 
  												field: "tran_con_dni", title: "DNI",
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">DNI</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												sortable: false
  											},
  											{ 
  												field: "tran_con_num_licencia", title: "Licencia",
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Licencia</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												sortable: false
  											},
  											{ 
  												field: "tran_con_revalidacion_licencia", title: "Fecha Licencia",
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Fecha Licencia</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												hidden: true,
  												format: "{0:D}"
  											},
  											{ 
  												field: "tran_con_revalidacion_licencia_estado", title: "Vigencia Licencia",
  												minScreenWidth: 800,
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Vigencia Licencia</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												template: '<div class="ui fluid looping pulsating transition # if (tran_con_revalidacion_licencia_estado == "Vencido") { # red # } else { # green # } # label" >#= tran_con_revalidacion_licencia_estado #</div>',
  												filterable:{
  													ui: function(element){
  														element.kendoDropDownList({
  															dataSource: [{ value: "Vigente", text: "Vigente" }, { value: "Vencido", text: "Vencido" }],
  															optionLabel: "--Select--",
  															dataTextField: "text",
  															dataValueField: "value"
  														});
  													}
  												},
  												sortable: false
  											},
  											{
  												title: 'Acciones',
  												minResizableWidth: '200px',
  												minScreenWidth: 1000,
  												attributes: { style: 'text-align: center'},
  												headerTemplate: '<div class="ui fluid blue basic top attached label" style="height: 100%;">Acciones</div>',
  												headerAttributes: { style: "text-align: center;" },
  												template: '<a class="ui teal basic label icon" data-content="Editar" data-variation="teal small" data-position="left center" onclick="EditarRegistro(#= tran_con_id #,'+"'"+tabPath+"'"+')"><i class="edit icon"></i></a>'+
  														  '<a class="ui red basic label icon" data-content="Eliminar" data-variation="red small" data-position="left center" onclick="EliminarRegistro(#= tran_con_id #,'+"'"+tabPath+"'"+')"><i class="trash icon"></i></a>'
  											}
  										]
  									});
  									break;
  								case 'Rutas':
  									TableKendo({ 
  										variable: 'Rutas', 
  										input: $("#ListadoRutas"), 
  										template: '<button class="ui looping pulsating transition teal right labeled icon button" onclick="InputsRuta();"><i class="plus icon"></i>Registro Nuevo</button>'+
  												  '<button class="ui looping pulsating transition green right labeled icon button" onclick="ExcelKendoGrid('+ "'"+tabPath +"'" + ');"><i class="file excel outline icon"></i>Excel Listado</button>',
  										url: '/transportes/wsg/procesos-transporte/list-rutas',
  										fields: {
  											id: 'tran_rut_id',
  											fields: {
  												tran_rut_id: { type: 'number' },
  												tran_rut_name: { type: 'string' },
  											}
  										},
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
  								case 'Actividades':
  									TableKendo({ 
  										variable: 'Actividades', 
  										input: $("#ListadoActividades"), 
  										template: '<button class="ui looping pulsating transition teal right labeled icon button" onclick="InputsActividad();"><i class="plus icon"></i>Registro Nuevo</button>'+
  												  '<button class="ui looping pulsating transition green right labeled icon button" onclick="ExcelKendoGrid('+ "'"+tabPath +"'" + ');"><i class="file excel outline icon"></i>Excel Listado</button>',
  										url: '/transportes/wsg/procesos-transporte/list-actividades',
  										fields: {
  											id: 'tran_act_id',
  											fields: {
  												tran_act_id: { type: 'number' },
  												tran_act_name: { type: 'string' },
  											}
  										},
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
  								case 'Marcas':
  									TableKendo({ 
  										variable: 'Marcas', 
  										input: $("#ListadoMarcas"), 
  										template: '<button class="ui looping pulsating transition teal right labeled icon button" onclick="InputsMarca();"><i class="plus icon"></i>Registro Nuevo</button>'+
  												  '<button class="ui looping pulsating transition green right labeled icon button" onclick="ExcelKendoGrid('+ "'"+tabPath +"'" + ');"><i class="file excel outline icon"></i>Excel Listado</button>',
  										url: '/transportes/wsg/procesos-transporte/list-marcas',
  										fields: {
  											id: 'tran_marc_id',
  											fields: {
  												tran_marc_id: { type: 'number' },
  												tran_marc_name: { type: 'string' },
  											}
  										},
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
  								case 'Tipos':
  									TableKendo({ 
  										variable: 'Tipos', 
  										input: $("#ListadoTipos"), 
  										template: '<button class="ui looping pulsating transition teal right labeled icon button" onclick="InputsTipo();"><i class="plus icon"></i>Registro Nuevo</button>'+
  												  '<button class="ui looping pulsating transition green right labeled icon button" onclick="ExcelKendoGrid('+ "'"+tabPath +"'" + ');"><i class="file excel outline icon"></i>Excel Listado</button>',
  										url: '/transportes/wsg/procesos-transporte/list-tipos',
  										fields: {
  											id: 'tran_tip_id',
  											fields: {
  												tran_tip_id: { type: 'number' },
  												tran_tip_name: { type: 'string' },
  											}
  										},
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
  								case 'Grupos':
  									TableKendo({
  										variable: 'Grupos',
  										input: $("#ListadoGrupos"),
  										template: '<button class="ui looping pulsating transition teal right labeled icon button" onclick="InputsGrupoRuta();"><i class="plus icon"></i>Registro Nuevo</button>'+
  												  '<button class="ui looping pulsating transition green right labeled icon button" onclick="ExcelKendoGrid('+ "'"+tabPath +"'" + ');"><i class="file excel outline icon"></i>Excel Listado</button>',
  										url: '/transportes/wsg/procesos-transporte/list-grupos',
  										fields: {
  											id: 'tran_grup_id',
  											fields: {
  												tran_grup_id: { type: 'number' },
  												tran_grup_name: { type: 'string' },
  											}
  										},
  										columns: [
  											{ 
  												width:'150px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
  												headerAttributes: { style: "text-align: center;" },
  												attributes: { style: 'text-align: center'},
  												template: '<div class="ui teal fitted toggle checkbox" onclick="CambiarEstado($(this),#= tran_grup_id #,'+"'"+tabPath+"'"+');"><input type="checkbox" # if (tran_grup_estado == 1) { # checked # } # ><label></label></div>'
  											},
  											{ 
  												field: "tran_grup_id", title: "ID", width: '200px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">ID</div>',
  												headerAttributes: { style: "text-align: center;" },
  												attributes: { style: 'text-align: center'},
  												hidden: true
  											},
  											{ 
  												field: 'tran_grup_name',
  												title: "Nombre", width: '200px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Nombre del Grupo</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'}
  											},
  											{ 
  												field: 'tran_grup_tiempo_total',
  												title: "Tiempo Total", width: '200px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Tiempo Total</div>',
  												headerAttributes: { style: "text-align: center;" },
  												attributes: { style: 'text-align: center'}
  											},
  											{ 
  												field: 'tran_grup_km_total',
  												title: "Kilometraje Total", width: '200px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Kilometraje Total</div>',
  												headerAttributes: { style: "text-align: center;" },
  												template: '#= tran_grup_km_total# Km',
  												attributes: { style: 'text-align: center'}
  											},
  											{
  												title: 'Acciones',
  												width: '200px',
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												headerTemplate: '<div class="ui fluid blue basic top attached label" style="height: 100%;">Acciones</div>',
  												headerAttributes: { style: "text-align: center;" },
  												template: '<a class="ui teal basic label icon" data-content="Editar" data-variation="teal small" data-position="left center" onclick="EditarRegistro(#= tran_grup_id #,'+"'"+tabPath+"'"+')"><i class="edit icon"></i></a>'+
  														  '<a class="ui red basic label icon" data-content="Eliminar" data-variation="red small" data-position="left center" onclick="EliminarRegistro(#= tran_grup_id #,'+"'"+tabPath+"'"+')"><i class="trash icon"></i></a>'
  											}
  										]
  									});
  									break;
  							}
  						}
  					});
  					break;
  				case 'gestion':
  				    
  				    $('#btn_submenu_gestion').popup({
  				        context: '#popup_submenu_gestion',
  				        inline: true,
  				        position: 'bottom left',
  				        hoverable  : true,
  				    });
  				    
  					$("#submenu_gestion .item").tab({
  						onFirstLoad: function(tabPath, parameterArray, historyEvent){
  							console.log(tabPath);
  							switch(tabPath){
  								case 'Gestiones':
  									
  									TableKendo({ 
  										variable: 'Gestiones', 
  										input: $("#ListadoGestiones"), 
  										<?php if ($tipoUsuario == 2 || $tipoUsuario == 3) { ?>
  										template: '<button class="ui looping pulsating transition teal right labeled icon button" onclick="InputsGestion();"><i class="plus icon"></i>Nuevo Registro</button>'+
  												  '<button class="ui looping pulsating transition green right labeled icon button" onclick="ExcelKendoGrid('+ "'"+tabPath +"'" + ');"><i class="file excel outline icon"></i>Excel Listado</button>',
  										<?php } else { ?>
  										template: '<div></div>',
  										<?php } ?>
  										url: '/transportes/wsg/procesos-transporte/list-gestiones',
  										<?php if ($tipoUsuario == 2 || $tipoUsuario == 3) { ?>
  										details: detailPedidoDetalle,
  										<?php } ?>
  										fields: {
  											id: 'tran_gest_id',
  											fields: {
  												tran_gest_id: { type: 'number' },
  												tran_uni_placa: { type: 'string' },
  												tran_con_nombres: { type: 'string' },
  												tran_act_name: { type: 'string' },
  												tran_gest_estado: { type: 'number' },
  												tran_gest__tar_tan_codigo: { type: 'number' }
  											}
  										},
  										columns: [
  											{ 
  												field: "tran_gest_id", title: "ID", width: 100,
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">ID</div>',
  												headerAttributes: { style: "text-align: center;" },
  												//minScreenWidth: 500,
  												attributes: { style: 'text-align: center'},
  												hidden: true
  											},
  											{
  												field: 'tran_uni_placa',
  												width: '200px',
  												title: 'Unidad',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Unidad</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												
  											},
  											{
  												field: 'tran_con_nombres',
  												width: '200px',
  												title: 'Conductor',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Conductor</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												minScreenWidth: 500,
  												attributes: { style: 'text-align: center'},
  												
  											},
  											{
  												field: 'tran_act_name',
  												width: '300px',
  												title: 'Actividad',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Actividad</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '300px',
  												minScreenWidth: 500,
  												attributes: { style: 'text-align: center'},
  												
  											},
  										/*	{
  												width: '200px',
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Ruta</div>',
  												headerAttributes: { style: "text-align: center;" },
  												template: '<a class="ui violet basic label icon" data-content="Ver Rutas" data-variation="violet small" data-position="left center" onclick="VerRutas(#= tran_gest_id #);"><i class="map marked alternate icon"></i></a>'
  											},*/
  											{ 
  												width:'150px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '100px',
  												minScreenWidth: 500,
  												attributes: { style: 'text-align: center'},
  												template: '<div class="ui basic # if (tran_gest_estado == 0) { # label"> Registrado  # } # # if (tran_gest_estado == 1) { # grey label"> Ingresado # } # # if (tran_gest_estado == 2) { # orange label"> Verificado # } # # if (tran_gest_estado == 3) { # blue label"> En ruta # } # # if (tran_gest_estado == 4) { # green label"> Completo # } # # if (tran_gest_estado == 5) { # red label"> Eliminado # } # </div>'
  											},
  											{
  												title: 'Acciones',
  												width: '200px',
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												headerTemplate: '<div class="ui fluid blue basic top attached label" style="height: 100%;">Acciones</div>',
  												headerAttributes: { style: "text-align: center;" },
  												template: '# if (tran_gest_estado == 0) { # '+
  															'<a class="ui teal basic label icon" data-content="Editar" data-variation="teal small" data-position="left center" onclick="EditarRegistro(#= tran_gest_id #,'+"'"+tabPath+"'"+')"><i class="edit icon"></i></a>'+
  															'<a class="ui red basic label icon" data-content="Eliminar" data-variation="red small" data-position="left center" onclick="EliminarRegistro(#= tran_gest_id #,'+"'"+tabPath+"'"+')"><i class="trash icon"></i></a>'+
  															'<a class="ui orange basic label icon" data-content="Ingresar" data-variation="orange small" data-position="left center" onclick="IngresarGestion(#= tran_gest_id #,'+"'"+tabPath+"'"+')"><i class="sign in alternate icon"></i></a>'+
  														  '# } #'+
  														  '# if (tran_gest_estado == 1) { # '+
  															'<a class="ui green basic label icon" data-content="Verificación" data-variation="green small" data-position="left center" onclick="modalVerificacion(#= tran_gest_id #);"><i class="sign out alternate icon"></i></a>'+
  														  '# } #'+
  														  '# if (tran_gest_estado == 3 || tran_gest_estado == 4 ) { # '+
  															'<a class="ui violet basic label icon" data-content="Historial" data-variation="violet small" data-position="left center" onclick="HistorialGestion(#= tran_gest_id #);"><i class="tasks icon"></i></a>'+
  															//'<a class="ui olive basic label icon" data-content="Completar" data-variation="olive small" data-position="left center" onclick="CompletarRuta(#= tran_gest_id #,'+"'"+tabPath+"'"+')"><i class="check icon"></i></a>'+
  														  '# } #'
  											}
  										]
  									});
  									break;
  								case 'Tarjetas':
  									TableKendo({ 
  										variable: 'Tarjetas', 
  										input: $("#ListadoTarjetas"), 
  										template: '<button class="ui looping pulsating transition teal right labeled icon button" onclick="ModalTarjetas();"><i class="plus icon"></i>Gestion</button>'+
  												  '<button class="ui looping pulsating transition green right labeled icon button" onclick="ExcelKendoGrid('+ "'"+tabPath +"'" + ');"><i class="file excel outline icon"></i>Excel Listado</button>',
  										url: '/transportes/wsg/procesos-transporte/list-tarjetas',
  										fields: {
  											id: 'tar_tan_id',
  											fields: {
  												tar_tan_id: { type: 'number' },
  												tar_tan_codigo: { type: 'number' },
  												loc_nombre: { type: 'string' }
  											}
  										},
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
  												field: "tar_tan_id", title: "ID", width: '200px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">ID</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												hidden: true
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
  												field: 'loc_nombre',
  												width: '200px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Localidad Tarjeta</div>',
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
  								case 'Abastecimientos':
  									TableKendo({
  										variable: 'Abastecimientos',
  										input: $("#ListadoAbastecimientos"),
  										//template: '<button class="ui looping pulsating transition teal right labeled icon button" onclick="InputsAbastecimiento();"><i class="plus icon"></i>Nuevo Abastecimiento</button>',
  										template: '<button class="ui looping pulsating transition green right labeled icon button" onclick="ExcelKendoGrid('+ "'"+tabPath +"'" + ');"><i class="file excel outline icon"></i>Excel Listado</button>'+
  												  '<button class="ui looping pulsating transition green right labeled icon button" onclick="ExcelKendoGridProcesado('+ "'"+ tabPath +"'" + ');"><i class="file excel outline icon"></i>Excel Procesado</button>',
  										url: '/transportes/wsg/procesos-transporte/list-abastecimiento',
  										fields: {
  											id: 'tran_abas_id',
  											fields: {
  												tran_abas_id: { type: 'number' },
  												tran_abas_placa_unidad: { type: 'string' },
  												tran_abas_fecha_abastecimiento: { type: 'date' }
  											}
  										},
  										columns: [
  											{ 
  												field: "tran_abas_id", title: "ID", 
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">ID</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '300px',
  												attributes: { style: 'text-align: center'},
  												hidden: true
  											},
  											{
  												field: 'tran_abas_placa_unidad',
  												title: 'Placa',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Placa</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: 500,
  												attributes: { style: 'text-align: center'},
  												
  											},
  											{
  												field: 'tran_abas_fecha_abastecimiento',
  												title: 'Fecha Abastecimiento',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Fecha Abastecimiento</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												format: "{0:D}"
  												
  											},
  											{
  												field: 'tran_abas_kilometraje_unidad_text',
  												title: 'Kilometraje',
  												minScreenWidth: 1000,
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Kilometraje</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												
  											},
  											{
  												field: 'tran_abas_cantidad_text',
  												title: 'Cantidad',
  												minScreenWidth: 1000,
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Cantidad</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												
  											},
  											{
  												field: 'ped_codigo',
  												title: 'Pedido',
  												minScreenWidth: 1000,
  												template : '<a class="ui basic label" onclick="AbrirPedido(#= tran_abas__ped_id #);"> #= ped_codigo # </a>',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Pedido</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												
  											},
  											{
  												field: 'ped_estado_text',
  												title: 'Estado',
  												minScreenWidth: 1000,
  												template : '<div class="ui basic label # if(ped_estado == 0) { # gray  # } # # if(ped_estado == 1) { # blue  # } # # if(ped_estado == 2) { # violet  # } # # if(ped_estado == 3) { # olive  # } # # if(ped_estado == 4) { # green  # } # "> #= ped_estado_text # </div>',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Pedido Estado</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												
  											},
  											
  										
  										]
  										
  									});
  									break;
  								case 'Asistencias':
  									TableKendo({
  										variable: 'Asistencias',
  										input: $("#ListadoAsistencias"),
  										template: '<button class="ui looping pulsating transition green right labeled icon button" onclick="ExcelKendoGrid('+ "'"+tabPath +"'" + ');"><i class="file excel outline icon"></i>Excel Listado</button>',
  										url: '/transportes/wsg/procesos-transporte/list-asistencias',
  										fields: {
  											id: 'tran_asis_id',
  											fields: {
  												tran_asis_id: { type: 'number' },
  												tran_con_nombres: { type: 'string' },
  												tran_uni_placa: { type: 'string' },
  												tran_rut_name_origen: { type: 'string' },
  												tran_rut_name_destino: { type: 'string' }
  											}
  										},
  										columns:[
  											{
  												field: 'tran_con_nombres',
  												width: '200px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Conductor</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												
  											},
  											{
  												field: 'tran_uni_placa',
  												width: '200px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Unidad</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												
  											},
  											{
  												field: 'tran_rut_name_origen',
  												width: '200px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Origen</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												
  											},
  											{
  												field: 'tran_asis_kilometraje_inicial',
  												width: '200px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Kilometraje Inicial</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												
  											},
  											{
  												field: 'tran_asis_fecha_updated_',
  												width: '200px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Fecha | Hora de Salida </div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												
  											},
  											{
  												field: 'tran_rut_name_destino',
  												width: '200px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Destino</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												
  											},
  											{
  												field: 'tran_asis__tar_tan_codigo',
  												width: '200px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Tarjeta</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												
  											},
  											{
  												width: '200px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												template: '<a class="ui basic green looping pulsating transition label"> En ruta <i class="shipping fast icon"></i> <div class="ui mini active inline loader"></div> </a>'
  											}
  										]
  										
  									});
  									break;
  								case 'Requerimientos':
  									TableKendo({
  										variable: 'Requerimientos',
  										input: $("#ListadoRequerimientos"),
  										//template: '<button class="ui looping pulsating transition green right labeled icon button" onclick="ExcelKendoGrid('+ "'"+tabPath +"'" + ');"><i class="file excel outline icon"></i>Excel Listado</button>',
  										template: '<div></div>',
  										url: '/transportes/wsg/procesos-transporte/list-requerimientos',
  										fields: {
  											id: 'tran_req_id',
  											fields: {
  											}
  										},
  										columns:[
  											{
  												field: 'tran_req_id', width: 200,
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Id</div>',
  												headerAttributes: { style: "text-align: center;" },
  												attributes: { style: 'text-align: center'},
  												
  											},
  											{
  												field: 'tran_uni_placa',
  												width: '200px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Placa</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												
  											},
  											{
  												field: 'tran_req_titulo',
  												width: '200px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Titulo</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												
  											},
  											{
  												field: 'tran_req_estado',
  												width: '200px',
  												headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
  												headerAttributes: { style: "text-align: center;" },
  												minResizableWidth: '200px',
  												attributes: { style: 'text-align: center'},
  												
  											}
  										]
  										
  									});
  									
  									break;
  							}
  						},
  						cache: true
  					});
  					break;
  			}
  		},
  		
  	});
  }
  
  function HistorialGestion(id){
  	
  	$("#ModalHistorial").dimmer('show');
  	
  	$("#ModalHistorial").modal({
  		autofocus: false
  	}).modal('show');
  	
  	ListaHistorialGestion(id);
  	
  }
  
  function ListaHistorialGestion(id){
  	
  	$.ajax({
  		method: 'post',
  		url: "/transportes/wsg/procesos-transporte/listado-historial-gestion",
  		data: {gest: id}
  	}).done(function(jsn){
  		
  		$("#ModalHistorial").dimmer('hide');
  		
  		$("#IdGestion").val(id);
  		
  		$("#listHistorialGestion").empty();
  		
  		$.each(jsn.historial, function(index, element){
  			
  			$("#listHistorialGestion").append('<div class="item"><i class="user icon"></i><div class="content"><a class="header">'+element.prs_nombres+' '+element.prs_apellido_paterno+' '+ element.prs_apellido_materno +'</a><div class="description">'+element.tran_gest_hist_observacion+'</div></div></div>');
  			
  		});
  		
  	});
  }
  
  function RegistroObservacion(){
  	
  	$("#ModalHistorial").dimmer('show');
  	
  	if($("#ContenidoObservacion").val() == ' '){
  		
  		$("#ContenidoObservacion").parent().addClass('error');
  		
  		$.toast({
  			class: 'error',
  			message: 'Ingrese la obsservación',
  			showProgress: 'bottom',
  			classProgress: 'black'
  		});
  		
  		$("#ModalHistorial").dimmer('hide');
  		
  		return false;
  	}else{
  		
  		$.ajax({
  			method: 'post',
  			url: '/transportes/wsg/procesos-transporte/registro-listado-historial',
  			data: { contenido: $("#ContenidoObservacion").val(), gest: $("#IdGestion").val()}
  		}).done(function(jsn){
  			
  			$("#ModalHistorial").dimmer('hide');
  			
  			$("#ContenidoObservacion").val('');
  			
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
  				
  				ListaHistorialGestion($("#IdGestion").val());
  			}
  			
  		});
  		
  	}
  	
  }
  
  function AbrirPedido(id){
  	
  	window.open("#pedidos/ver-pedido/"+ id, "_blank");
  	
  }
  
  function CompletarRuta(_id){
  	
  		$.ajax({
  			method: 'POST',
  			url: '/transportes/wsg/procesos-transporte/completar-ruta',
  			data: {id: _id}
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
	  			
	  			let grid = $("#ListadoGestiones").data('kendoGrid');
	  			grid.dataSource.read();
	  			
	  			 if ($("#ListadoAsistencias").data("kendoGrid")) {
         
			        let asis = $("#ListadoAsistencias").data('kendoGrid');
	  				asis.dataSource.read();
			         
    			}
	  			
	  		}
  			
  		});
  	
  }
  
  /*-----------------------------------------Funciones del CRUD---------------------------------------------------*/
  
  function CambiarEstado(_checkbox, _id,  _table){
  	
  	let loading = $('#ContenedorPrincipalTransporte').dimmer({
  		closable: false,
  		displayLoader: true,
  		loaderVariation: 'slow blue medium elastic',
  		loaderText: 'Cargando...'
  	}).dimmer('show');
  	
  	$.ajax({
  		method: 'POST',
  		url: '/transportes/wsg/procesos-transporte/cambiar-registro-especifico',
  		data: {id: _id , table: _table, column: 'estado', value : (_checkbox.find('input').is(':checked') ? 1 : 0)}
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
  		
  		$('#ContenedorPrincipalTransporte').dimmer('hide');
  		
  	});
  	
  }
  
  function EliminarRegistro(_id, _table){
  	
  	
  	ModalAcciones({ title: 'Desea Eliminar la Gestion, continuar?', url: '/transportes/wsg/procesos-transporte/eliminar-gestion', data: { id: _id }, kendo: $("#ListadoGestiones")});	
  	
  	//ModalAcciones({input: $("#ModalAccion"), url: '/transportes/wsg/procesos-transporte/cambiar-registro-especifico', id: _id, table: _table, column: 'eliminado', value: 1 , accion: 'Confirme la acción, Eliminar Registro...'});
  	
  	
  }
  
  function EditarRegistro(_id, _table){
  	
  	let loading = $('#ContenedorPrincipalTransporte').dimmer({
  		closable: false,
  		displayLoader: true,
  		loaderVariation: 'slow blue medium elastic',
  		loaderText: 'Cargando...'
  	}).dimmer('show');
		
		$.ajax({
			method: 'POST',
			url:  '/transportes/wsg/procesos-transporte/editar-registro',
			data: {id: _id, table: _table }
		}).done(function(jsn){
			
			$('#ContenedorPrincipalTransporte').dimmer('hide');
			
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
					case 'Unidades':
						InputsUnidad();
						identificador = 'tran_uni_id';
						dir = 'unidades';
						break;
					case 'Conductores':
						InputsConductor();
						identificador = 'tran_con_id';
						 dir = 'conductores';
						break;
					case 'Rutas':
						InputsRuta(jsn.datos.tran_rut_localizacion);
						identificador = 'tran_rut_id';
						break;
					case 'Actividades':
						InputsActividad();
						identificador = 'tran_act_id';
						break;
					case 'Marcas':
						InputsMarca();
						identificador = 'tran_marc_id';
						break;
					case 'Tipos':
						InputsTipo();
						identificador = 'tran_tip_id';
						break;
					case 'Gestiones':
						InputsGestion(jsn.datos.tran_gest__tran_grup_id);
						identificador = 'tran_gest_id';
						break;
					case 'Abastecimientos':
						InputsAbastecimiento();
						identificador = 'tran_abas_id';
						break;
					case 'Grupos':
						InputsGrupoRuta(jsn.datos.tran_grup__ruta);
						identificador = 'tran_grup_id';
						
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
						case 'multiple':
							let multiselect = input.data("kendoMultiSelect");
							multiselect.value(element.split(','));
							
							multiselect.bind("dataBound", () => {
								
								let steps = input.closest('.modal').find('.steps');
								
								$.each(multiselect.dataItems(), function(key, element){
									
									steps.append('<div class="step link step_'+element.tran_rut_name.replace(/\s/g, '')+' hidden"><i class="location arrow icon"></i><div class="content"><div class="title">'+element.tran_rut_name+'</div><div class="description">Nuevo Destino</div></div></div>');
									
								});
								
								$('.step').transition({
									animation : 'fly left',
									duration  : 500,
									interval  : 200
									
								});
								
								
							});
							
							break;
						case 'radio':
							$('input[name="'+index+'"][value="'+element+'"]').prop('checked', true);
							break;
					}
					
					if(index == 'tran_con_name_foto_perfil' || index == 'tran_con_extencion_foto_perfil' || index == 'tran_con_id' && element != ' '){
						perfil[index] = element;
						input_perfil = input;
					}
					
					if(index == 'tran_con_extencion_foto_perfil' && perfil['tran_con_extencion_foto_perfil'] != ''){
					    
					    let imagen = '/svc/get-file/transportes-'+dir+'-'+dir+'_perfil_'+perfil.tran_con_id+'.'+perfil.tran_con_extencion_foto_perfil;
					    input_perfil.parent().find('#list_file').append('<div class="item" id="'+_table+'_perfil_'+perfil.tran_con_id+'"><div class="right floated content"><div class="right floated content"><div class="ui icon buttons"><div class="ui green inverted button" data-tooltip="Mirar el Archivo" data-variation="green" onclick="abrirImagen('+"'"+imagen+"'"+','+"'"+perfil.tran_con_name_foto_perfil+"'"+')"><i class="eye icon"></i></div><div class="ui red inverted button" data-tooltip="Eliminar Archivo" data-variation="red" onclick="RemoverArchivoPerfil('+"'"+perfil.tran_con_id+"'"+','+"'"+_table+"'"+')"><i class="trash icon"></i></div><div class="ui blue inverted button disabled" data-tooltip="Descargar Archivo" data-variation="blue" data-position="top right"><i class="arrow circle down icon"></i></div></div></div></div><i class="file '+perfil.tran_con_extencion_foto_perfil +' outline middle aligned icon"></i> <div class="content"><a class="header">'+ perfil.tran_con_name_foto_perfil +' / '+ perfil.tran_con_extencion_foto_perfil +' </a><div class="description"> Fecha Registrado: '+ '---'  +'</div></div></div>');	
					    
					}
					
					if(index == 'tran_grup__ruta'){
						
						GenerarListaRuta(jsn.datos.tran_grup__rut_id_origen, JSON.parse(element)[0], false); // (Id origen, array de los destinos, booleano si es lectura o editar)
						
					}
					
					if(index == 'tran_gest__tran_grup_id'){
						
						let listGrupos = new kendo.data.DataSource({
							transport: {
								read: {
									url: "/transportes/wsg/procesos-transporte/list-grupos",
									dataType: "jsonp",
									type: 'post'
								},
								parameterMap: function (options) {
									var object = {};
									options.tran_grup_id = element;
									object.params = JSON.stringify($.makeArray(options));
									return object;
								}
							},
							schema: {
								data: 'data',
							}
							
						});
						
						listGrupos.fetch(function() {
							
							GenerarListaRuta(listGrupos.data()[0].tran_grup__rut_id_origen, JSON.parse(listGrupos.data()[0].tran_grup__ruta)[0], true); // (Id origen, array de los destinos, booleano si es lectura o editar)
							
						});
						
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
	
	function GenerarListaRuta(origen, destinos, readonly, input){  // origen : id que representa al origen de la ruta, destinos: el array que representa toda la lista de puntos, readonly: Booleano si es verdadero los campos seran solo para lectura con el atributo ReadOnly  de lo contrario si es falso tendran la opcion de modificar esos campos
	
	let comments = (input) ? input.find('.ui.comments') : $('#modalRegistro .content').find('.ui.comments');
	
	comments.empty();
	
	let listRutas = new kendo.data.DataSource({
		transport: {
			read: {
				url: "/transportes/wsg/procesos-transporte/list-rutas",
				dataType: "jsonp",
				type: 'post'
			},
			parameterMap: function (options) {
				
				var object = {};
				
				options.tran_rut_id = origen;
				object.params = JSON.stringify($.makeArray(options));
				
				return object;
				
			}
			
		},
		schema: {
			data: 'data',
		}
		
	});
	
	listRutas.fetch(function() {
		
		comments.find('.comment').first().before('<div class="comment hidden" id="RutaOrigen"><div class="content"><div class="ui fluid steps"><div class="fluid active step"><i class="map marker icon"></i><div class="content"><div class="title">'+listRutas.data()[0].tran_rut_name+'</div><div class="description">Punto Inicial</div></div></div></div></div></div>');
		
		comments.find('.comment#RutaOrigen').transition({
			animation : 'fade up',
			duration  : 1000,
			interval  : 200
		});
		
		
	});
	
	let read = (!readonly) ? ['<a class="ui mini red top right attached label looping pulsating transition icon"><i class="times icon"></i></a>', ''] : ['','readonly'];
	
	let obligatorio = (!readonly) ? 'Obligatorio' : '';
	
	$.each(destinos, function(key, element){
		
		let split = key.split('_');
		
		comments.append('<div class="comment hidden" id="'+key+'" style="position: unset;">'+
						'<div class="comments" style="box-shadow: -3px 0 0 rgba(0, 156, 255, 1)">'+
						'<div class="comment"><div class="content"><div class="ui fluid steps"><div class="step" id="'+key+'"><i class="clock outline icon"></i><div class="content" style="width: 90%;"><div class="description">'+
						'<form class="ui form"><div class="field"><div class="ui icon input"><input type="text" class="'+obligatorio+'" value="'+element.kilometraje+'" name="kilometraje" placeholder="Kilometros" data-error="Ingrese Kilometraje Promedio" '+ read[1] +'><i class="tachometer alternate icon"></i></div></div>'+
						'<div class="field"><div class="ui calendar"><div class="ui input icon"><i class="time icon"></i><input class="'+obligatorio+'" value="'+element.tiempo+'" name="tiempo" type="text" placeholder="Tiempo" data-error="Ingrese Tiempo Promedio" readonly></div></div></div></form>'+
						'</div></div></div></div></div></div></div>'+
						'<div class="content"><div class="ui fluid steps"><div class="step">'+read[0]+'<i class="map marker alternate icon"></i><div class="content"><div class="title">'+split[1]+'</div><div class="description">Nuevo Destino</div></div></div></div></div></div>');
						
		if(!readonly){
			
			ValidacionNumerico({ input: comments.find('#'+key+' input[name = "kilometraje"]'), max: 10 });	
			
			comments.find('#'+key+' .ui.calendar').calendar({ type: 'time', context: 'body', formatter: { time: 'H "horas" - mm "min"', cellTime: 'H:mm' } });
			
			comments.find('.comment#'+key+' a').click(function(e){
			e.preventDefault();
			
				comments.find('.comment#'+key).transition({ animation : 'fade up', duration  : 500, interval  : 200, onComplete: function(){ $(this).remove(); } });
				
			});	
			
		}
		
		comments.find('.comment#'+key).transition({
			animation : 'fade up',
			duration  : 1000,
			interval  : 200
		});
		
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
			url: '/transportes/wsg/procesos-transporte/remover-file-perfil',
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
	
	function RemoverArchivo(_id, _table){ 
	
		$.ajax({
			method: 'POST',
			url: '/transportes/wsg/procesos-transporte/cambiar-registro-especifico',
			data: {id: _id, table: _table+'Files', column: 'eliminado', value: 1}
			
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
				
				$("#"+_table+'_'+_id).transition({
					animation: 'browse',
					onComplete: () => {
						$("#"+_table+'_'+_id).remove();

					}
				});
				
			}
			
		});
		
	}
	
	
	function DescargarArchivo(_name,_temp,_ext,_table, _id){
	
		$.fileDownload('/transportes/wsg/procesos-transporte/descargar-file',{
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
	
	
	
	
  
  function ModalAcciones2(data){
		
		data.input.find('.content').text(data.accion);
		
		data.input.modal({
			onApprove: function(){
				
				$.ajax({
					method: 'POST',
					url:  data.url,
					data: {id: data.id, table: data.table, column: data.column, value: data.value}
					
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
						
						$("#Listado"+data.table).data("kendoGrid").dataSource.read();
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
			url: '/transportes/wsg/procesos-transporte/obtener-datos-tarjetas',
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
    		url: '/transportes/wsg/procesos-transporte/generar-nuevas-tarjetas',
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
    		url: '/transportes/wsg/procesos-transporte/eliminar-tarjetas',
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
    	
    	$.fileDownload('/transportes/wsg/procesos-transporte/html-tarjetas',
    	{
			data:{_loc: input.data('loc')},
			httpMethod: 'POST'
		});
    	
    }
  
 /*------------------------------------------Contenido sobre la table de Kendo Ui-----------------------------------------------*/
 
 function ExcelKendoGridProcesado(variable){
 	
 	_linkDescargaXls = '/transportes/wsg/procesos-transporte/excel-procesado?table='+variable+'&params='+JSON.stringify($.makeArray($("#Listado"+variable).data("kendoGrid").dataSource.filter()));
 	open(_linkDescargaXls,'_blank');
 
 }
 
 function ExcelKendoGrid(variable){
 	
    $("#Listado"+variable).data("kendoGrid").saveAsExcel();
    
 }
 
 function TableKendo(data){
     
     
     if ($("#Listado"+data.variable).data("kendoGrid")) {
         
         console.log('Ya existe el Kendo Grid '+ data.variable);
         return false;
         
     }
     
     data.input.kendoGrid({
  		toolbar: [{ template: data.template }],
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
  				parameterMap: function(options) {
  					
  					let object = {};
  					
  					object.params = JSON.stringify($.makeArray(options));
  					
  					_parameterMap = object;
  					
  					return object;
	            }
  			},
  			pageSize: 100,//100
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
  		height: "100%",
  		resizable: true,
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
  		groupable: {
  			messages: {
  				empty: "Arrastre o Seleccione"
  			}
  		},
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
  	
  	data.input.find('table').css('min-width', '100%');
	data.input.find('.k-toolbar-item').css('width', '100%');

 }
 
 function detailPedidoDetalle(e) {
 	
 	$("<div/>").appendTo(e.detailCell).kendoGrid({
 	/*	toolbar: [{ name: "excel"}],
 		excel: {
  			allPages: true,
  			filterable: true,
  			filename: "Name.xlsx" 
  		},*/
 		dataSource: new kendo.data.DataSource({
 			transport: {
 				read: {
 					url: "/transportes/wsg/procesos-transporte/listado-detalle-transporte/",
 					dataType: "jsonp",
 					type:'post',
 					data: { id: e.data.tran_gest_id }
 				}
 			},
	  		pageSize: 100,//100
	  		serverPaging: true,
	  		serverFiltering: true,
	  		serverSorting: true,
 		}),
 		scrollable: false,
 		autoBind: true,
 		pageable: {
            refresh: true,
            buttonCount: 5,
            messages: {
                display: "Listando {0}-{1} de {2} registros",
                empty: 'No se encuentran resultados'
            }
        },
 		columns: [
            	/*{ 
            		width:'150px',
            		headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
            		headerAttributes: { style: "text-align: center;" },
            		minResizableWidth: '100px',
            		attributes: { style: 'text-align: center'},
            		template: '<div class="ui basic # if (tran_asis_estado == 0) { # label"> En Espera  # } # # if (tran_asis_estado == 1) { # green label"> En ruta # } # # if (tran_asis_estado == 2) { # orange label"> Completo # } # </div>'
            	},*/
            	{ 
            		field: "tran_asis__tran_rut_id__origen",
            		width:'150px',
            		headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Origen</div>',
            		headerAttributes: { style: "text-align: center;" },
            		minResizableWidth: '100px',
            		attributes: { style: 'text-align: center'},
            	},
            	/*{ 
            		field: "tran_asis_kilometraje_inicial",
            		width:'150px',
            		headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Kilometraje Inicial</div>',
            		headerAttributes: { style: "text-align: center;" },
            		minResizableWidth: '100px',
            		attributes: { style: 'text-align: center'}
            	},
            	{ 
            		field: 'tran_asis_fecha_inicial',
            		width:'150px',
            		headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Fecha | Hora Origen</div>',
            		headerAttributes: { style: "text-align: center;" },
            		minResizableWidth: '100px',
            		attributes: { style: 'text-align: center'},
            	},*/
            	{ 
            		field: 'tran_asis__tran_rut_id__destino',
            		width:'150px',
            		headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Destino</div>',
            		headerAttributes: { style: "text-align: center;" },
            		minResizableWidth: '100px',
            		attributes: { style: 'text-align: center'},
            	},
            	/*{ 
            		field: "tran_asis_kilometraje_final",
            		width:'150px',
            		headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Kilometraje Final</div>',
            		headerAttributes: { style: "text-align: center;" },
            		minResizableWidth: '100px',
            		attributes: { style: 'text-align: center'},
            	},
            	{ 
            		field: 'tran_asis_fecha_final',
            		width:'150px',
            		headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Fecha | Hora Destino</div>',
            		headerAttributes: { style: "text-align: center;" },
            		minResizableWidth: '100px',
            		attributes: { style: 'text-align: center'},
            	},
            	{ 
            		field: 'tran_asis_diferencia',
            		width:'150px',
            		headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Tiempo Transcurrido</div>',
            		headerAttributes: { style: "text-align: center;" },
            		minResizableWidth: '100px',
            		attributes: { style: 'text-align: center'},
            	},
            	{
            		title: 'Acciones',
            		width: '200px',
            		minResizableWidth: '200px',
            		attributes: { style: 'text-align: center'},
            		headerTemplate: '<div class="ui fluid blue basic top attached label" style="height: 100%;">Acciones</div>',
            		headerAttributes: { style: "text-align: center;" },
            		template: '# if (tran_asis_estado == 1) { # '+
            				'<a class="ui olive basic label icon" data-content="Completar" data-variation="olive small" data-position="left center" onclick="CompletarRuta(#= tran_asis_id #)"><i class="check icon"></i></a>'+
            			'# } #'
            	}*/
            ],
            dataBound: function() {
                UpdateMDL();
               
            }
        });
    }
 
 
 
 
	
	
	
	function EstatusConductor(e){
		
		e.sender.element.closest('.card').find('.steps .icon').removeClass('red');
		e.sender.element.closest('.card').find('.steps .icon').removeClass('green');
		
		$.ajax({
			method: 'POST',
			url: '/transportes/wsg/procesos-transporte/estatus-conductor',
			data: {id: e.sender.element.val()}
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
				
				modalAlert({type: 2, msg: jsn.error});	
				e.sender.element.closest('.card').find('.steps .icon').addClass('red');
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
				
				e.sender.element.closest('.card').find('.steps .icon').addClass('green');
				//modalAlert({type: 3, msg: jsn.success});	
			}
			
			e.sender.element.closest('.card').find('.steps .title').text(jsn.conductor.tran_con_num_licencia);
			e.sender.element.closest('.card').find('.steps .description').text('Fecha de Revalidación: '+jsn.conductor.tran_con_revalidacion_licencia);
			
		});
		
		
	}
	
	
	function AsignarDestino(e){
		
		if(e.dataItem.tran_rut_id != ''){
			
			let comments = e.sender.element.closest('.modal').find('.ui.comments');
			
			let fechaActual = new Date();
			
			let id = 'step_'+e.item.text().replace(/\s/g, '')+'_'+fechaActual.getTime()+'_'+e.dataItem.tran_rut_id
			
			
			comments.append('<div class="comment hidden" id="'+id+'" style="position: unset;">'+
						  '<div class="comments" style="box-shadow: -3px 0 0 rgba(0, 156, 255, 1)">'+
						  '<div class="comment"><div class="content"><div class="ui fluid steps"><div class="step" id="'+id+'"><i class="clock outline icon"></i><div class="content" style="width: 90%;"><div class="description">'+
						  '<form class="ui form"><div class="field"><div class="ui icon input"><input type="text" class="Obligatorio" name="kilometraje" placeholder="Kilometros" data-error="Ingrese Kilometraje Promedio"><i class="tachometer alternate icon"></i></div></div>'+
						  '<div class="field"><div class="ui calendar"><div class="ui input icon"><i class="time icon"></i><input class="Obligatorio" name="tiempo" type="text" placeholder="Tiempo" data-error="Ingrese Tiempo Promedio" readonly></div></div></div></form>'+
						  '</div></div></div></div></div></div></div>'+
						  
						  '<div class="content"><div class="ui fluid steps"><div class="step"><a class="ui mini red top right attached label looping pulsating transition icon"><i class="times icon"></i></a><i class="map marker icon"></i><div class="content"><div class="title">'+e.item.text()+'</div><div class="description">Nuevo Destino</div></div></div></div></div></div>');
			
			//steps.append('<div class="step hidden" id="'+id+'"><a class="ui mini red top right attached label icon"><i class="times icon"></i></a><i class="map marker alternate icon"></i><div class="content"><div class="title">'+e.item.text()+'</div><div class="description"><div class="ui left icon input field"><input type="text" class="Obligatorio" name="kilometraje" placeholder="Kilometros" data-error="Ingrese Kilometraje Promedio"><i class="tachometer alternate icon"></i></div><div class="ui calendar field"><div class="ui input left icon"><i class="time icon"></i><input class="Obligatorio" name="tiempo" type="text" placeholder="Time" data-error="Ingrese Tiempo Promedio" readonly></div></div></div></div></div>');
			
			ValidacionNumerico({ input: comments.find('#'+id+' input[name = "kilometraje"]'), max: 10 });
			
			comments.find('#'+id+' .ui.calendar').calendar({
				type: 'time',
				context: 'body',
				formatter: {
					time: 'H "horas" - mm "min"',
					cellTime: 'H:mm'
				}
			});
			
			comments.find('.comment#'+id+' a').click(function(e){
				e.preventDefault();
				
				comments.find('.comment#'+id).transition({
					animation : 'fade up',
					duration  : 500,
					interval  : 200,
					onComplete: function(){
						$(this).remove();
					}
				});
				
			});
			
			comments.find('.comment#'+id).transition({
				animation : 'fade up',
				duration  : 500,
				interval  : 200
			});
			
		}
		
	}
	
	function RemoverDestino(e){
		
		$('.step_'+e.item.text().replace(/\s/g, '')).transition({
			animation : 'fly left',
			duration  : 500,
			interval  : 200,
			onComplete: function(){
				e.sender.element.closest('.modal').find('.step_'+e.item.text().replace(/\s/g, '')).remove();		
			}
		});
		
	}
	
	function AsignarOrigen(e){
		
		let comments = e.sender.element.closest('.modal').find('.ui.comments');
		
		if(e.dataItem.tran_rut_id != ''){
			
			if(comments.find('.comment').length == 0){
				
				comments.append('<div class="comment hidden" id="RutaOrigen"><div class="content"><div class="ui fluid steps"><div class="fluid active step"><i class="map marker alternate icon"></i><div class="content"><div class="title">'+e.item.text()+'</div><div class="description">Punto Inicial</div></div></div></div></div></div>');
				
				comments.find('.comment#RutaOrigen').transition({
					animation : 'fade up',
					duration  : 500,
					interval  : 200
				});
			}else{
				
				if(comments.find('.comment#RutaOrigen').length != 0){
				
					comments.find('.comment#RutaOrigen .title').text(e.item.text());
					
					comments.find('.comment#RutaOrigen').transition({
						animation : 'flash',
						duration  : 500,
						interval  : 200
					});
				
				}else{
					
					comments.find('.comment').first().before('<div class="comment hidden" id="RutaOrigen"><div class="content"><div class="ui fluid steps"><div class="fluid active step"><i class="map marker alternate icon"></i><div class="content"><div class="title">'+e.item.text()+'</div><div class="description">Punto Inicial</div></div></div></div></div></div>');
					
					comments.find('.comment#RutaOrigen').transition({
						animation : 'fade up',
						duration  : 500,
						interval  : 200
					});
					
				}
				
			}
			
			
			
		}else{
			
			if(comments.find('.comment').length != 0){
				
				comments.find('.comment#RutaOrigen').transition({
					animation : 'fade up',
					duration  : 500,
					interval  : 200,
					onComplete: function(){
						comments.find('.comment#RutaOrigen')[0].remove();
					}
				});
				
			}
			
		}
		
		
	}
	
	function RemoverOrigen(e){
		
		
	}
	
	function SeleccionarUnidad(e){
		
		$.ajax({
			method: 'POST',
			url: '/transportes/wsg/procesos-transporte/seleccionar-unidad',
			data: {id: e.sender.element.val()}
		}).done(function(jsn){
			
			if(jsn.status == 1){
				
				$.toast({
					position: 'bottom attached',
					class: 'error',
					message: jsn.error,
					displayTime: 4000,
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
				
				$("#modalRegistro #Kilometraje").val(jsn.unidad.tran_uni_kilometraje);
			}
			
			
		});
		
	}
	
	function VerRutaGestion(e){
		
		GenerarListaRuta(e.dataItem.tran_grup__rut_id_origen, JSON.parse(e.dataItem.tran_grup__ruta)[0], true); // (Id origen, array de los destinos, booleano si es lectura o editar)
		
	}
	
	function VerRutas(_id){
		
		$("#modalVerRutas .steps").empty();
		
		$("#modalVerRutas .loader").show();
		
		$.ajax({
			method: 'POST',
			url: '/transportes/wsg/procesos-transporte/ver-rutas',
			data:{id: _id}
		}).done(function(jsn){
			
			if(jsn.status == 1){
				
				$.toast({
					position: 'bottom attached',
					class: 'error',
					message: jsn.error,
					displayTime: 4000,
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
			}
			
			if(jsn.status == 2){
				
				$.toast({
					position: 'bottom attached',
					class: 'success',
					message: jsn.success,
					displayTime: 4000,
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
				$("#modalVerRutas").modal({
					transition:{
						showMethod   : 'browse',
						showDuration : 500,
						hideMethod   : 'slide down',
						hideDuration : 1000
					}
				}).modal('show');
				
				$("#modalVerRutas .loader").hide();
				
				$.each(jsn.rutas, function(key, element){
					
					$("#modalVerRutas .steps").append('<div class="step link"><i class="map marker alternate icon"></i><div class="content"><div class="title">'+element.tran_rut_name+'</div><div class="description">Destino '+(key + 1)+'</div></div></div>');
					
				});
				
			}
			
		});
		
		$("#modalVerRutas").modal('show');
	}
	
	function VerGrupoRutas(_id){
		
		$("#modalVerRutas .steps").empty();
		
		$("#modalVerRutas .loader").show();
		
		$.ajax({
			method: 'POST',
			url: '/transportes/wsg/procesos-transporte/ver-guia-ruta',
			data:{id: _id}
		}).done(function(jsn){
			
			if(jsn.status == 1){
				
				$.toast({
					position: 'bottom attached',
					class: 'error',
					message: jsn.error,
					displayTime: 4000,
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
			}
			
			if(jsn.status == 2){
				
				$.toast({
					position: 'bottom attached',
					class: 'success',
					message: jsn.success,
					displayTime: 4000,
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
				$("#modalVerRutas").modal({
					transition:{
						showMethod   : 'browse',
						showDuration : 500,
						hideMethod   : 'slide down',
						hideDuration : 1000
					}
				}).modal('show');
				
				$("#modalVerRutas .loader").hide();
				
				$.each(jsn.rutas, function(key, element){
					
					$("#modalVerRutas .steps").append('<div class="step link"><i class="map marker alternate icon"></i><div class="content"><div class="title">'+element.tran_rut_name+'</div><div class="description">Destino '+(key + 1)+'</div></div></div>');
					
				});
				
			}
			
		});
		
		$("#modalVerRutas").modal('show');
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
						dataType: "jsonp",
						type:'post'
					},
					parameterMap: objeto.parameterMap
				},
				schema: {
					data: 'data',
					total: 'count'
				}
			},
			label: { content: objeto.label },
			change: objeto.change,
			optionLabel: objeto.option,
			select: objeto.select,
			deselect: objeto.deselect,
			close: objeto.close
		});
		
	}
	
	
	
	function kendoMultiSelect(objeto){
		
		objeto.input.kendoMultiSelect({
			autoClose: true,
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
				},
				schema: {
					data: 'data',
					total: 'count'
				}
			},
			label: { content: objeto.label },
			change: objeto.change,
			optionLabel: objeto.option,
			select: objeto.select,
			deselect: objeto.deselect,
			close: objeto.close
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
	
	function modalAlert(data){
    	
    	$("#modalAlert i").removeClass();
    	
    	(data.type == 1) ? $("#modalAlert i").addClass(' yellow exclamation triangle icon') : '';   // Alerta
    	(data.type == 2) ? $("#modalAlert i").addClass(' red times icon') : ''; // Error
    	(data.type == 3) ? $("#modalAlert i").addClass('green check icon') : ''; // Exito
    	
    	$("#modalAlert .titulo").text(data.msg);
    	$("#modalAlert .detalles p").empty();
    	$("#modalAlert .detalles p").append(data.details);
                
        $('#modalAlert').modal({
        	autofocus: false,
        	closable: false,
        	allowMultiple: false
        }).modal('show');
        $("#modalAlert i").transition({
        	animation: 'tada',
        	duration: 3000,
        	onComplete : function() {
        		$('#modalAlert').modal({
        			onHide: function(){
        				modalRegistroGestiones();
        			}
        		}).modal('hide');
        	}
        });
        
    }
    
    function convertDurationValueAsString(durationValue) {
	    if (!durationValue) {
	      return '';
	    }
	    if (durationValue < 60) {
	      return '<1 min';
	    }
	    
	    const hours = Math.floor(durationValue / 3600);
	    const minutes = Math.floor(durationValue % 3600 / 60);
	    const hoursString = hours > 0 ? hours + ' h' : '';
	    const minutesString = minutes > 0 ? minutes + ' min' : '';
	    const spacer = hoursString && minutesString ? ' ' : '';
	    return hoursString + spacer + minutesString;
	  }
	
</script>

<style>
	.divider{
		background: transparent;
	}
	
	.k-grid.k-grid-md .ui.toggle.checkbox input:checked~label::before{
		background-color: rgb(37, 184, 37);
	}
	
	#camara video{
		width: 100%;
	}
	
	#camara canvas {
		display: none;
	}
	
	.pictarea-img, canvas {
		inset: unset !important;
	}

</style>