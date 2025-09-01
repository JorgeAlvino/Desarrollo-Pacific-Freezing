
<!-- Nuevas practicas de diseño en la interfaz usando la libreria de fomantic (semantic), con algunas funciones de kendo.js -->

<!-- Menu de la cebecera de la pagina -->
<div class="ui attached stackable menu">
  <div class="ui container red">
    <a class=" active item">
      <i class="home icon"></i> Panel de Información
    </a>
    <a class="item" id="btnComponentes">
      <i class="grid layout icon" ></i> Componentes
    </a>
    <a class="item disabled"  id="btnCompras">
      <i class="money bill wave icon"></i> ---
    </a>
    <a class="item disabled" >
      <i class="tools icon"></i> Reparaciones
    </a>
    <a class="item disabled">
      <i class="thumbtack icon"></i>Asignaciones
    </a>
    <a class="item disabled">
     <i class="folder open icon"></i> Historial
    </a>
    
    <div class="right item">
      <div class="ui input"><input type="text" placeholder="Buscar..."></div>
    </div>
  </div>
</div>

<!-- Tabla del kendo.js reutilizando aun la libreria de kendo -->

<div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-shadow--2dp">
	<div class="mdl-grid">
		<div class="mdl-cell mdl-cell--12-col">
			<div  class="k-grid-resizable-_ext" id="TablaPrincipal"></div>
		</div>
	</div>
</div>
<!--  Final del uso de la libreria de kendo  -->

<!-- Sidebar de las empresas, muestra el listado de las empresas al momento de registrar un nuevos activo -->
<div class="ui active sidebar inverted bottom " id="SidebarListadoEmpresas">
	<div class="ui teal inverted tag labels" id="listadoEmpresasActivos" style="padding: 1.5rem;">
		<!-- Aqui se muestran las empresas en una lista hecho por javascript con la funcion que se llama ListadoEmpresasActivos() -->
	</div>
</div>

<!-- Sidebar de las localidades, muestra el listado de las localidad al momento deregistrar un nuevo activo -->
<div class="ui active sidebar inverted bottom " id="SidebarListadoLocalidad">
	<div class="ui teal inverted tag labels" id="listadoLocalidadActivos" style="padding: 1.5rem;">
		<!-- Aqui se muestran las localidad en una lista hecho por javascript con la funcion que se llama ListadoLocalidadesActivos() -->
	</div>
</div>

<!-- Modal de la seccion Crear Registro-->
<div class="ui fullscreen modal" id="ModalPrincipalRegistro" style="max-height: 100%;">
	
	<!-- Cabecera del modal donde se muestra el titulo -->
	<i class="close icon"></i>
	<div class="ui header">
		<i class="settings icon"></i>
		<div class="content">
			Registro de Activo
			<div class="sub header">Configuración de componentes</div>
		</div>
	</div>
	
	<div class="scrolling content" id="contenidomodal" style="scrollbar-gutter: stable; max-width: none;">
		
		<!-- Pantalla de carga al momento de abrir el modal para el registro de activos-->
		<div class="ui inverted dimmer">
			<div class="ui text loader">Cargando...</div>
		</div>
		
		<!-- Formulario principal para el registro del activo -->
		<form class="ui form" id="FormularioRegistroActivo" action="/tareas/wsg/procesos-listado-componente/registrar-activo" method="POST">
			
			<input type="hidden" class="input_registro" name="cmpt_act_id" id="cmpt_act_id" readonly="">
			
			<!-- Container principal de cuerpo del modal, es el componente que brinda el padding de todos los componentes dentro del modal-->
			<div class="ui fluid container">
				
				<!-- Componente para la busqueda del componente a registrar -->
				<div class="ui menu" >
					<div class="ui category  search item" id="CrearComponente">
						<div class="ui transparent icon input" id="field_IdElementSeleccion">
							<input class="prompt" type="text" id="Componente" name="componente" placeholder="Buscar componente...">
							<i class="search link icon"></i>
						</div>
						<div class="results"></div>
					</div>
					<div style="width: 100%;" class="ui looping pulsating transition" id="pulse">
						<div class="ui segment input transparent fluid">
							<input type="text" placeholder="Seleccione un componente" name="elementSeleccion" id="ElementSeleccion" readonly="" >
							<input type="hidden" class="input_registro" name="cmpt_act_cmpt_id" id="IdElementSeleccion" readonly="" data-error="Seleccionar Componente."><!-- Aqui se muestra el componente seleccionado -->
						</div>
					</div>
				</div>
				
				<!-- Divider para presentar las caracteristicas principales del componente a registrar -->
				<h5 class="ui horizontal left aligned divider header">
					<i class="clipboard list icon" style="visibility: visible;"></i>
					Caracteristicas
				</h5>
				
				<!-- Listado de cards que representan a las caracteristicas de los componentes -->
				<div class="ui four doubling centered fluid cards" id="listaCaracteristicas">
					
					<!-- Estos 3 cards son de las caracteristicas principales que vienen por defecto en todos los componentes -->
					
					<!-- N° 1 Marca-->
					<div class="ui teal link card caracteristica">
						<div class="content">
							
							<div class="header"></div>
							<div class="description">
								<div class="required field" id="field_marca">
									<i class="right floated minus thumbtack icon teal"></i>
									<label>Marca</label>
									<input type="text" class="input_registro" placeholder="Marca" id="marca" name="cmpt_act_marca" data-error="Ingresar la Marca.">
								</div>
							</div>
						</div>
					</div>
					<!-- N° 2 Modelo -->
					<div class="ui teal link card caracteristica">
						<div class="content">
							<div class="header"></div>
							<div class="description">
								<div class="required field" id="field_modelo">
									<i class="right floated minus thumbtack icon teal"></i>
									<label>Modelo</label>
									<input type="text" class="input_registro" placeholder="Modelo" id="modelo" name="cmpt_act_modelo" data-error="Ingresar el Modelo.">
								</div>
							</div>
						</div>
					</div>
					<!-- N° 3 Serie -->
					<div class="ui teal link card caracteristica">
						<div class="content">
							<div class="header"></div>
							<div class="description">
								<div class="required field" id="field_serie">
									<i class="right floated minus thumbtack icon teal"></i>
									<label>Serie</label>
									<input type="text" class="input_registro" placeholder="Serie" id="serie" name="cmpt_act_serie" data-error="Ingresar la Serie.">
								</div>
							</div>
						</div>
					</div>
					
					<!-- Aqui se agregan las nuevas caracteristicas que tenga el componente a registrar -->
					
					<!-- *******************************************************************************-->
					
					<!-- Card que permite agregar nuevas caracteristicas que no vienen por defecto, lo cual aparece en la parte de arriba como una card nueva. -->
					<div class="ui green link card" id="cardNuevaCaracteristica">
						<div class="content">
							<i class="right floated plus square outline icon looping pulsating transition" id="agregarCaracteristica"></i>
							<div class="header"></div>
							<div class="description">
								<div class="ui  field">
									<div class="ui small transparent left icon input">
										<input type="text" placeholder="Nueva caracteristica..." id="nuevaCaracteristica" style="font-weight: bold;">
										<i class="thumbtack icon" style="visibility: visible;"></i>
									</div>
								</div>
								<div class="ui  field">
									<div class="ui input">
										<input type="text" placeholder="Valor..." id="valorNuevaCaracteristica">
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				
				<!-- Divider que representa a que Empresa y Localidad representa el componente registrado -->
				
				<h5 class="ui horizontal left aligned divider header">
					<i class="clipboard list icon" style="visibility: visible;"></i>
					Origen
				</h5>
				
				<!-- Listado de card que reciben los datos de la empresa y localidad -->
				<div class="ui two stackable cards">
					<div class="ui teal link card">
						<div class="content">
							<div class="header"></div>
							<div class="description">
								<div class="required field" id="field_CodigoProveedor">
									<label>RUC Proveedor</label>
									<div class="ui input">
										<div class="ui left icon input">
											<input type="text" name="cmpt_act_prov_ruc" class="input_registro" id="CodigoProveedor" placeholder="Buscar proveedor..." data-error="Ingresar el Ruc del Proveedor.">
											<i class="users icon"></i>
										</div>
										<div class="ui teal icon button" id="btnBuscarProveedor">
											 <i class="search icon"></i>
										</div>
									</div>
								</div>
								<div class="required field" id="field_NombreProveedor">
									<label>Nombre / Empresa - Proveedor</label>
									<div class="ui input">
										<input type="text" class="input_registro" placeholder="Nombre / Empresa - Proveedor" name="cmpt_act_prov_nombre" id="NombreProveedor" readonly="" data-error="Ingresar el Nombre / Empresa del Proveedor.">
									</div>
								</div>
								<div class="required field" id="field_DireccionProveedor">
									<label>Direccion Nombre / Empresa - Proveedor</label>
									<div class="ui input">
										<input type="text" class="input_registro" placeholder="Direccion Nombre / Empresa - Proveedor" name="cmpt_act_prov_direccion" id="DireccionProveedor" readonly="" data-error="Ingresar la Direccion del Proveedor.">
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="ui teal link card" >
						<div class="content">
							<div class="header"></div>
							<div class="description">
								<div class="required field" id="field_Estado">
									<label>Estado</label>
									<div class="ui two column center aligned stackable divided grid">
										  <div class="column">
										    <div class="ui test slider checkbox">
										      <input type="radio" class="input_registro" id="Estado" name="cmpt_act_estado" value="0" checked>
										      <label>En uso</label>
										    </div>
										  </div>
										  <div class="column">
										    <div class="ui test slider checkbox">
										      <input type="radio" class="input_registro" id="Estado" name="cmpt_act_estado" value="1">
										      <label>Nuevo</label>
										    </div>
										  </div>
									</div>
								</div>
								<div class="field" id="field_NI_fileAdjunto_File">
									<label>Factura</label>
									<label for="NI_fileAdjunto" class="ui teal icon button">
										<i class="file icon"></i>
										Subir factura
									</label>
									<input type="file" id="NI_fileAdjunto" name="NI_fileAdjunto" class="ui invisible error file input" >
									<input type="hidden" name="cmpt_act_file_temp" id="NI_fileAdjunto_File" value="" class="input_registro" data-error="Ingresar la factura del activo."/>
									<input type="hidden" name="cmpt_act_file_nombre" id="NI_fileAdjunto_Name" value="" class="input_registro" />
									<input type="hidden" name="cmpt_act_file_extencion" id="NI_fileAdjunto_Ext"  value="" class="input_registro" />
									
									
									<div class="ui relaxed divided list" id="listArchivosAdjuntosActivo">
										
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				
				<h5 class="ui horizontal left aligned divider header">
					<i class="clipboard list icon" style="visibility: visible;"></i>
					Asignación
				</h5>
				
				<!-- Listado de card que reciben los datos de la empresa y localidad -->
				<div class="ui two stackable cards">
					<div class="ui teal link card" >
						<div class="content">
							<div class="header"></div>
							<div class="description">
								<div class="required field" id="field_CodigoEmpresaSeleccionado">
									<label>Empresa</label>
									<div class="ui input">
										<input type="text" id="NombreEmpresaSeleccionado" name="nombreEmpresaSeleccionado" placeholder="Seleccionar..." readonly="" >
										<input type="hidden" id="CodigoEmpresaSeleccionado" name="cmpt_act_emp_id" placeholder="Seleccionar..." class="input_registro" data-error="Seleccionar la Empresa.">
										<div class="ui teal icon button" id="btnSeleccionarEmpresa">
											<i class="hand pointer outline icon"></i>
										</div>
									</div>
								</div>
								<div class="required field" id="field_CodigoLocalidadSeleccionado">
									<label>Localidad</label>
									<div class="ui input">
										<input type="text"  id="NombreLocalidadSeleccionado" name="nombreLocalidadSeleccionado" placeholder="Seleccionar..." readonly="" >
										<input type="hidden" id="CodigoLocalidadSeleccionado" name="cmpt_act_loc_id" placeholder="Seleccionar..." class="input_registro" data-error="Seleccionar la Localidad.">
										<div class="ui teal icon button" id="btnSeleccionarLocalidad">
											<i class="hand pointer outline icon"></i>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="ui teal link card">
						<div class="content">
							<div class="header"></div>
							<div class="description">
								<div class="required field" id="field_CodigoAreaSeleccionado">
									<label>Area</label>
									<div class="ui input category search item">
										<div class="ui left icon input">
											<input type="text" name="nombreAreaSeleccionado" id="NombreAreaSeleccionado"  placeholder="Buscar Area..." readonly="" >
											<input type="hidden" name="cmpt_act_area_id" id="CodigoAreaSeleccionado" readonly="" class="input_registro" data-error="Seleccionar el Area.">
											<i class="user outline icon"></i>
										</div>
										<div class="ui teal icon button" id="btnBuscarArea">
											 <i class="search icon"></i>
										</div>
										<div class="results"></div>
									</div>
								</div>
								<div class="required field" id="field_CodigoPersonaSeleccionado">
									<label>Persona - Usuario</label>
									<div class="ui input category search item">
										<div class="ui left icon input">
											<input type="text" name="nombrePersonaSeleccionado" id="NombrePersonaSeleccionado"  placeholder="Buscar Persona - Usuario..." readonly="" >
											<input type="hidden" name="cmpt_act_prs_id" id="CodigoPersonaSeleccionado" readonly="" class="input_registro" data-error="Seleccionar a la Persona.">
			
											<i class="user outline icon"></i>
										</div>
										<div class="ui teal icon button" id="btnBuscarPersona">
											 <i class="search icon"></i>
										</div>
										<div class="results"></div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				
				<h5 class="ui horizontal left aligned divider header">
					<i class="clipboard list icon" style="visibility: visible;"></i>
					Imagenes
				</h5>
				
				<div class="ui teal link fluid card">
					<div class="content" style="max-width: 100%;">
						<div class="header"></div>
						<div class="description" >
							<div class="field fluid" id="field_NI_fileImageAdjunto_File">
								<label for="NI_fileImageAdjunto" class="ui teal icon button">
									<i class="image icon"></i>
									Subir Imagenes
								</label>
								<input type="file" id="NI_fileImageAdjunto" name="NI_fileImageAdjunto" class="ui invisible error file input " data-error="Subir almenos 1 imagen en formato jpg, jpeg, png.">
								
								<input type="hidden" name="cmpt_act_image_temp" id="NI_fileImageAdjunto_File" class="input_registro"  value="" data-error="Subir almenos 1 imagen en formato jpg, jpeg, png." />
								<input type="hidden" name="cmpt_act_image_nombre" id="NI_fileImageAdjunto_Name" class="input_registro" value=""  data-error="Subir almenos 1 imagen en formato jpg, jpeg, png."/>
								<input type="hidden" name="cmpt_act_image_extencion" id="NI_fileImageAdjunto_Ext" class="input_registro" value="" data-error="Subir almenos 1 imagen en formato jpg, jpeg, png." />
								<br>
								<div class="ui four doubling centered fluid cards" id="listaImagenes">
									
								</div>
								
							</div>
						</div>
					</div>
				</div>
				
			</div>
		</form>
		
	</div>
	<div class="actions" id="actiondimmer">
		<button class="ui black deny button">
			Cancelar
		</button>
		<button class="ui positive right labeled icon button">
			Registrar
			<i class="checkmark icon"></i>
		</button>
	</div>
</div>
<!-- Final del Modal de la seccion Crear Registro-->

 <!--Modal de la seccion confirmar registro del activo-->
<div class="ui basic modal" id="ModalConfirmarRegistro" style="text-align: center;">
	<h2 class="ui icon header">
		<i class="save icon"></i>
		<div class="content">
			Datos verificados <br>
    		<div class="sub header"><span class="ui info text">Los datos fueron validados, proceder con el registro?</span>
    		</div>
		</div>
	</h2>

  <div class="content">
  </div>
  <div class="actions">
  	<div class="ui red deny inverted button">
      <i class="remove icon"></i>
      Aun no
    </div>
    <div class="ui green ok inverted button">
      <i class="checkmark icon"></i>
      Continuar registro
    </div>
  </div>
</div>

<!-- Final del Modal de la seccion confirmar registro del activo -->


 <!--Modal de la seccion eliminar-->
<div class="ui basic modal" id="ModalEliminar" style="text-align: center;">
	<h2 class="ui icon header">
		<i class="exclamation triangle icon yellow"></i>
		<div class="content">
			...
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

<!-- Final del Modal de la seccion eliminar -->


<!-- Modal para seleccionar el area asignado -->

<div class="ui mini modal" id="ModalAsignarArea" style="text-align: center; max-height: 100%;">
  <div class="ui icon header">
    <i class="users cog icon"></i>
    Areas
  </div>
  <div class="scrolling content">
  	<div class="ui category  search item fluid" id="BuscadorArea">
  		<div class="ui transparent icon input">
  			<input class="prompt" type="text" placeholder="Buscar Area...">
  			<i class="search link icon"></i>
  		</div>
  		<div class="results"></div>
  	</div>

    <div class="ui list" id="listaItemsArea">

	</div>
	
  </div>
  <div class="actions">
    <div class="ui red ok inverted button">
      <i class="times icon"></i>
      Cancelar
    </div>
  </div>
</div>

<!-- Final del Modal de la seleccion del area a asignar -->

<!-- Modal para seleccionar el usuario asignado -->

<div class="ui tiny modal" id="ModalAsignarPersona" style="text-align: center; max-height: 100%;">
  <div class="ui icon header">
    <i class="users icon"></i>
    Usuarios
  </div>
  <div class="scrolling content">
  	<div class="ui category  scrolling search item fluid" id="BuscadorUsuario">
  		<div class="ui transparent icon input">
  			<input class="prompt" type="text" placeholder="Buscar Usuario...">
  			<i class="search link icon"></i>
  		</div>
  		<div class="results"></div>
  	</div>

    <div class="ui list" id="listaItemsPersonas">

	</div>
	
  </div>
  <div class="actions">
    <div class="ui red ok inverted button">
      <i class="times icon"></i>
      Cancelar
    </div>
  </div>
</div>

<!-- Final del Modal de la seleccion usuario a asignar -->




<!-- Layout Listado de Componentes -->

<div class="ui flyout">
	<i class="close icon"></i>
	<div class="ui header">
		<i class="grid layout icon" ></i> 
		<div class="content">
			Componentes
		</div>
	</div>
	<div class="content"  style="overflow: scroll; max-height: 1px;">
		<div class="ui action left icon input search blue double" id="buscarComponente" style="width: 100%;">
			<i class="search icon"></i>
			<input type="text" class="prompt" placeholder="Search">
			<div class="looping pulsating transition">
			<div class="ui buttons">
				<a><div class="or" data-text="x" id="btnClearSearchComponent" style="cursor: pointer;"></div></a>
				<button class="ui teal button" id="btnNuevoElemento" data-tooltip="Nuevo Componente" data-position="bottom right" data-variation="tiny teal"><i class="plus icon"></i>Nuevo</button>
			</div>
			</div>
			<div class="results"></div>
		</div>
	
		<br><br>
		
		<div class="ui card" style="width: 100%;">
			<div class="content">
				<a class="header">Componentes</a>
				<div class="meta">
					<span class="date">Listado Componentes</span>
				</div>
				<div class="description">
					<div class="ui placeholder" id="placeholderComponentes">
						<div class="image header">
							<div class="full line"></div>
							<div class="medium line"></div>
						</div>
						<div class="image header">
							<div class="full line"></div>
							<div class="medium line"></div>
						</div>
						<div class="image header">
							<div class="full line"></div>
							<div class="medium line"></div>
						</div>
						<div class="image header">
							<div class="full line"></div>
							<div class="medium line"></div>
						</div>
					</div>
					<div class="ui relaxed divided list hidden" id="listaComponentes">
						<!-- Zona de gestion de los componentes-->
					</div>
				</div>
			</div>
			<div class="extra content">
				<a>
					<i class="sort amount up alternate icon" style="visibility: visible;"></i>
					<span id="cantidadComponentes"></span>
				</a>
			</div>
		</div>
	</div>

</div>

<!-- -->



		
 <!--Modal de la seccion historial del activo-->
<div class="ui modal" id="ModalReparaciones" style="max-height: 100%;">
  	<i class="close icon"></i>
	<div class="ui header">
		<i class="tools icon"></i>
		<div class="content">
			Historial del Activo
			<div class="sub header">Listado de cambios del Activo N° ---</div>
		</div>
	</div>
	
  	<div class="scrolling content" id="contentReparaciones" style="scrollbar-gutter: stable; max-width: none;">
  		
  		<div class="ui inverted dimmer">
  			<div class="ui text loader">Cargando...</div>
  		</div>
  		
  		<div class="ui divided items" id="listHistorialActivo">
  			
		</div>
  		
  		
  	</div>
  <div class="actions">
  	<div class="right actions">
	    <div class="ui red cancel inverted button">
	      <i class="times icon"></i>
	      Cerrar
	    </div>
	</div>
    <div class="left actions">
        <div class="ui blue ok inverted button">
        	<i class="plus icon"></i>
        	Nuevo
        </div>
    </div>
  </div>
</div>

<!-- Final del Modal de la seccion historial de activo -->



 <!--Modal de la seccion registro de acciones en el ciclo del activo-->
<div class="ui modal" id="ModalRegistroHistorial" style="max-height: 100%;">
  	<i class="close icon"></i>
	<div class="ui header">
		<i class="tools icon"></i>
		<div class="content">
			Acciones del activo
			<div class="sub header">Registro de accion sobre el activo N°---</div>
		</div>
	</div>
	
  	<div class="scrolling content" id="contentRegistroHistorial" style="scrollbar-gutter: stable; max-width: none;">
  		
  		<div class="ui inverted dimmer">
  			<div class="ui text loader">Cargando...</div>
  		</div>
  		
  		<input type="hidden" class="" name="" id="IdActivoHistorialSeleccionado" readonly="">
  		
  		<div class="ui fluid container">
  			
				<!-- seccion para la busqueda del activo a registrar las acciones-->
				<div class="ui menu" >
					<div class="ui category  search item" id="BuscarActivo">
						<div class="ui transparent icon input" id="field_IdActivoSeleccionado">
							<input class="prompt" type="text" id="Activo" name="activo" placeholder="Buscar activo...">
							<i class="search link icon"></i>
						</div>
						<div class="results"></div>
					</div>
					<div style="width: 100%;" class="ui looping pulsating transition" id="pulse">
						<div class="ui segment input transparent fluid">
							<input type="text" placeholder="Seleccione un activo" name="activoSeleccionado" id="ActivoSeleccionado" readonly="" >
							<input type="hidden" class="" name="" id="IdActivoSeleccionado" readonly="" data-error="Seleccionar Activo."><!-- Aqui se muestra el componente seleccionado -->
						</div>
					</div>
				</div>
				
				<h5 class="ui horizontal left aligned divider header">
				<i class="hand pointer icon"></i>
					Accion
				</h5>
				
					<div class="ui fluid card">
						<div class="content">
							<div class="center aligned header"></div>
							<div class="center aligned description">
								<div class="required field" id="field_Estado">
									<div class="ui three column center aligned stackable divided grid">
										<div class="column">
											<div class="ui test toggle checkbox">
												<input type="radio" class="" name="tipo_accion_activo" value="1" checked>
												<label>Reparacion</label>
											</div>
										</div>
										<div class="column">
											<div class="ui test toggle checkbox">
												<input type="radio" class="" name="tipo_accion_activo" value="2">
												<label>Reemplazo</label>
											</div>
										</div>
										<div class="column">
											<div class="ui test toggle checkbox">
												<input type="radio" class="" name="tipo_accion_activo" value="3">
												<label>Finalizar ciclo</label>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="extra content">
							<div class="center aligned author">
								<i class="check square icon" style="visibility: visible;"></i> Seleccionar que accion registrará en este activo.
							</div>
						</div>
					</div>
					
					<h5 class="ui horizontal left aligned divider header">
						<i class="info circle icon"></i>
						Detalles
					</h5>
					
					<div class="ui fluid card">
					  <div class="content">
					    <div class="center aligned header"></div>
					    <div class="description">
					    	<div class="ui input" style="width: 100%;">
					    		<textarea placeholder="..." style="width: 100%;" rows="5" id="detalles_accion_activo"></textarea>
					    	</div>
					    </div>
					  </div>
					  <div class="extra content">
					    <div class="center aligned author">
					      <i class="info circle icon"></i> Ingrese las observaciones por la cual se llevo esta accion.
					    </div>
					  </div>
					</div>
					
					<h5 class="ui horizontal left aligned divider header">
						<i class="file archive icon"></i>
						Archivos Adjuntos
					</h5>
					
					<div class="ui fluid card">
					  <div class="content">
					    <div class="center aligned header"></div>
					    <div class="center aligned description">
					      <div class="field fluid" id="field_UploadFilesTemp">
								<label for="UploadFilesTemp" class="ui teal fluid icon button">
									<i class="file icon"></i>
										Subir Archivos
								</label>
								<input type="file" id="UploadFilesTemp" name="UploadFilesTemp" class="ui invisible error file input">
								<input type="hidden" name="cmpt_act_file_temp" id="UploadFilesTemp_File" value="" class="" data-error="Ingresar la factura del activo."/>
								<input type="hidden" name="cmpt_act_file_nombre" id="UploadFilesTemp_Name" value="" class="" />
								<input type="hidden" name="cmpt_act_file_extencion" id="UploadFilesTemp_Ext"  value="" class="" />
								
								<div class="ui relaxed divided list" id="listArchivosAdjuntosActivo">
										
								</div>
							</div>
					    </div>
					  </div>
					  <div class="extra content">
					    <div class="center aligned author">
					      <i class="file archive icon"></i> Aqui se puede subir archivos que validen la accion.
					    </div>
					  </div>
					</div>
					
					<h5 class="ui horizontal left aligned divider header">
						<i class="photo video icon"></i>
						Imagenes Adjuntos
					</h5>
					
					<div class="ui fluid card">
					  <div class="content">
					    <div class="center aligned header"></div>
					    <div class="center aligned description">
					      <div class="field fluid" id="field_UploadImagesTemp">
								<label for="UploadImagesTemp" class="ui teal fluid icon button">
									<i class="file image icon"></i>
										Subir Imagenes
									</label>
								<input type="file" id="UploadImagesTemp" name="UploadImagesTemp" class="ui invisible error file input" >
								<input type="hidden" name="cmpt_act_file_temp" id="UploadImagesTemp_File" value="" class="" data-error="Ingresar la factura del activo."/>
								<input type="hidden" name="cmpt_act_file_nombre" id="UploadImagesTemp_Name" value="" class="" />
								<input type="hidden" name="cmpt_act_file_extencion" id="UploadImagesTemp_Ext"  value="" class="" />
								<br>
								<div class="ui four doubling centered fluid cards" id="listaImagenes">
									
								</div>
							</div>
					    </div>
					  </div>
					  <div class="extra content">
					    <div class="center aligned author">
					      <i class="photo video icon"></i> Aqui se puede subir las imagenes que validen la accion.
					    </div>
					  </div>
					</div>
					
				</div>
  	</div>
  <div class="actions">
  	<div class="right actions">
	    <div class="ui positive ok inverted button">
	      <i class="checkmark icon"></i>
	      Registrar
	    </div>
	</div>
    <div class="left actions">
        <div class="ui blue cancel inverted button" id="btnHistorial">
        	<i class="arrow left icon"></i>
        	Historial
        </div>
    </div>
  </div>
</div>

<!-- Final del Modal de la seccion registro de acciones del activo -->

<div class="ui basic inverted large modal" id="modalImagen">
	<i class="close icon"></i>
	<div class="header">---</div>
	<div class="image content">
		<img class="image" src="">
	</div>
</div>


 <!-- Script que compone la cabecera de la tabla del kendo-->
<script type="text/x-kendo-template" id="headerTareas">

	<div class="right floated column">
	    <div class="ui basic buttons">
		  <div class="tiny ui button active" id="btnNuevoRegistro">Agregar Registro</div>
		  <div class="tiny ui button disabled" id="btnEliminarRegistro">Eliminar</div>
		  <div class="tiny ui button disabled">Cerrar</div>
		  <div class="tiny ui button disabled" id="btnActivar">Activar</div>
		</div>
	</div>

</script>

<!-- Final de la cabercera del kendo -->

<script>

$('.cardimagen .image').dimmer({
// As hover is not working on mobile, you might use click on those devices as fallback
  on: 'ontouchstart' in document.documentElement ? 'click' : 'hover'
});


    var mainDataSourceListadoTareas = new kendo.data.DataSource({
        transport: {
            read: {
                url: "/helpdesk/wsg/procesos-listado-activos/listado-activos/",
                dataType: "jsonp",
                type: 'post',
            },
            parameterMap: function(options) {
            	
                var object = {	
                };
                
                object.params = JSON.stringify($.makeArray(options));
                return object;
                
            }
        },
        pageSize: 'count',
        serverPaging: true,
        serverFiltering: true,
        serverSorting: true,
        schema: {
            data: 'data',
            total: 'count',
            model: {
                id: "cmpt_act_id",
                fields: {
                	modulo: {type: "string", editable: false},
                	empresa: {type: "string", editable:false},
                	cmpt_act_fecha_created_: {type: "date", editable:false},
                	cmpt_act_fecha_updated_: {type: "date", editable: false},
                }
            }
        },
        <?php if ($params != '') { ?>
        <?php if ($params['page'] != '') { ?>
        page: <?= $params['page'] ?>,
        <?php } ?>
        <?php if ($params['sort'] != '') { ?>
        sort: <?= $params['sort'] ?>,
        <?php } ?>
        <?php if ($params['filter'] != '') { ?>
        filter: <?= $params['filter'] ?>,
        <?php } ?>
        <?php } ?>
    });

    var grid = $("#TablaPrincipal").kendoGrid({
        toolbar: kendo.template($("#headerTareas").html()),
        dataSource: mainDataSourceListadoTareas,
        height: 500,
        filterable: {
            messages: {
                info: "Filtrar Lista:",
                filter: "Filtrar",
                clear: "Limpiar",
                isTrue: "custom is true",
                isFalse: "custom is false",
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
                  /*  eq: "Es igual a",
                    neq: "No es igual a",*/
                    gte: "Es después o igual a",
                    gt: "Es después",
                    lte: "Es anterior o igual a",
                    lt: "Es anterior a"
                },
                enums: {
                    eq: "Es igual a",
                    neq: "No es igual a"
                },
            }
        },
        scrollable: true,
        sortable: false,
        pageable: {
            refresh: true,
            buttonCount: 5,
            messages: {
                display: "Listando {0}-{1} de {2} registros"
            }
        },
        autoBind: true,
        columns: [
            //{ field: "", width: "50px", template: "#= tool #", sortable: false },
            {
                title: "Datos del Activo",
                headerAttributes: { style: "text-align: center; color: #B89B53; font-weight: bold;" },
                columns: [
                	{ field: "cmpt_descripcion",title: 'Componente',filterable: true,attributes: { style: 'color: darkblue; text-align: center;' }},
                	{ field: "cmpt_act_marca",title: 'Marca',filterable: true,attributes: { style: 'color: darkviolet; text-align: center;' }},
                	{ field: "cmpt_act_modelo",title: 'Modelo',filterable: true,attributes: { style: 'color: red; text-align: center;' }},
                	{ field: "cmpt_act_serie",title: 'Serie',filterable: true,attributes: { style: 'color: green; text-align: center;' }},
                ]
            },
            {
                title: "Empresa - Localidad",
                headerAttributes: { style: "text-align: center; color: #B89B53; font-weight: bold;" },
                columns: [
                	{ field: "cmpt_act_emp_id",title: 'Empresa',filterable: {ui: EmpresasPersonaFiltro} ,attributes: { style: 'color: black; text-align: center;' }},
                	{ field: "cmpt_act_loc_id",title: 'Localidad',attributes: { style: 'color: black; text-align: center;' }, 
                	filterable:{
                		ui: function(element){
                			element.kendoDropDownList({
                				dataSource: [{ value: 1, text: "Lima" }, { value: 2, text: "Paita" },{ value: 3, text: "Sullana"}, {value: 4 , text:"chalacala"}],
                				optionLabel: "--Select--",
                				dataTextField: "text",
                				dataValueField: "value"
                			});
            			}
            		}},
                ]
            },
            {
                title: "Proovedor",
                headerAttributes: { style: "text-align: center; color: #B89B53; font-weight: bold;" },
                columns: [
                	{ field: "cmpt_act_prov_ruc",title: 'RUC proveedor',filterable: true,attributes: { style: 'color: blue; text-align: center;' }},
                ]
            },
            {
                title: "Area asignado",
                headerAttributes: { style: "text-align: center; color: #B89B53; font-weight: bold;" },
                columns: [
                	{ field: "cmpt_act_area_id",title: 'Area',filterable: true,attributes: { style: 'color: black; text-align: center;' }},
                	{ field: "cmpt_act_prs_id",title: 'Persona',filterable: true,attributes: { style: 'color: black; text-align: center;' }},
                ]
            },
            {
                title: "Estado",
                headerAttributes: { style: "text-align: center; color: #B89B53; font-weight: bold;" },
                columns: [
                	{ field: "cmpt_act_estado",title: 'Estado',filterable: true,attributes: { style: 'color: blue; text-align: center;' }},
                ]
            },
           {
                title: "Opciones",
                headerAttributes: { style: "text-align: center; color: #B89B53; font-weight: bold;" },
                columns: [
                	{ field: "",title: '',template:"#= cmpt_act_detalle #",filterable: true,attributes: { style: 'color: blue;' }},
                ]
            },
            
            //{ field: "cmpt_act_fecha_created_", title: 'Fecha creación',  format:"{0:dd/MM/yyyy HH:mm:ss tt}", filterable: true },
            //{ field: "cmpt_act_fecha_updated_", title: 'Fecha Vencimiento', format:"{0:dd/MM/yyyy}", filterable: true},
        ],
        editable: false,
        dataBound: function(e) {
            UpdateMDL();
            
            $('.label.icon').popup();
            
            // Modal Reparaciones del Activo
			$('.btnReparacionesActivo').click(function(e) {
				e.preventDefault();
				
				var id = $(this).data('activo');
				var name = $(this).data('name');
				
				$("#ModalReparaciones #listHistorialActivo").empty();
				
				$('#ModalReparaciones').modal({
					closable  : false,
					allowMultiple: true,
					blurring: false,
					onVisible : function() {
						
						listHistorialActivo(id);
						
						
					},
					onShow : function() {
						
						$("#ModalReparaciones .sub").text('Listado de cambios del Activo   "'+ name+'"');
					},
					onApprove : function() {
						
						$("#ModalRegistroHistorial #contentRegistroHistorial").dimmer('show');
						
						$('#ModalRegistroHistorial').modal({
							closable  : false,
							allowMultiple: true,
							blurring: false,
							autofocus: false,
							onShow : function() {
								
								$("#ActivoSeleccionado").val(name);
								$("#IdActivoSeleccionado").val(id);
								
								$("#ModalRegistroHistorial .sub").text('Registro de accion sobre el activo   "' + name +'"');
								
								
							},
							onVisible : function() {
								$("#ModalRegistroHistorial #contentRegistroHistorial").dimmer('hide');
							},
							onApprove: function(){
								
								registroActivoAccion({
									activo : $("#IdActivoSeleccionado").val(),
									accion: $("input[name=tipo_accion_activo]:checked").val(),
									detalle : $("#detalles_accion_activo").val(),
									file_name: $("#UploadFilesTemp_Name").val(),
									file_ext: $("#UploadFilesTemp_Ext").val(),
									file_file: $("#UploadFilesTemp_File").val(),
									img_name: $("#UploadImagesTemp_Name").val(),
									img_ext: $("#UploadImagesTemp_Ext").val(),
									img_file: $("#UploadImagesTemp_File").val(),
								});
								
							
								//return false;
										
							},
							onDeny: function(){
										
							}
						}).modal('show');
						
						return false;
					},
					onDeny: function(){
					
					}
				}).modal('show');
			});
			
			$(".btnActivo").click(function(e){
				e.preventDefault();
				
				VerActivo($(this).data('activo'));
			});
			
			$(".btnEliminarActivo").click(function(e){
				e.preventDefault();
				
				eliminarActivo($(this));
			});
          
        }
    }).data("kendoGrid");
    
    $('.ui.dropdown').dropdown();

function EmpresasPersonaFiltro(element) {
	element.kendoDropDownList({
		dataSource: {
			transport: {
				read: {
					dataType: "json",
					url: "/documentos/wsg/procesos-listado-documento/json-empresas/"
				}
			}
		},
		dataTextField: "name",
		dataValueField: "id",
		optionLabel: "-- Seleccione --"
	});
}
// Modal Registro
$('#btnNuevoRegistro').click(function(e) {
	e.preventDefault();
	$('#ModalPrincipalRegistro').modal({
		autofocus: false,
		transition: 'fly up',
		closable: false,
		allowMultiple: true,
		onVisible: function(){
			
		
			
		},
		onApprove: function(e){
			
			ValidarDatosRegistro();
			
			return false;
		}
	}).modal('show');
});

$("#btnBuscarArea").click(function(e){
	e.preventDefault();
	
	if($("#CodigoEmpresaSeleccionado").val() == ''){
		
		$("#field_CodigoEmpresaSeleccionado").removeClass('success');
		$("#field_CodigoEmpresaSeleccionado").addClass('error');
		
		$("#field_CodigoEmpresaSeleccionado").transition({
			animation: 'flash',
			allowRepeats: true
		});
		
		$.toast({
			class: 'error',
			message: $("#CodigoEmpresaSeleccionado").data("error"),
			showProgress: 'bottom',
			classProgress: 'black'
		});
			
		return false;
	}
	
	if($("#CodigoLocalidadSeleccionado").val() == ''){
		
		$("#field_CodigoLocalidadSeleccionado").removeClass('success');
		$("#field_CodigoLocalidadSeleccionado").addClass('error');
		
		$("#field_CodigoLocalidadSeleccionado").transition({
			animation: 'flash',
			allowRepeats: true
		});
		
		$.toast({
			class: 'error',
			message: $("#CodigoLocalidadSeleccionado").data("error"),
			showProgress: 'bottom',
			classProgress: 'black'
		});
			
		return false;
	}
	
	$("#btnBuscarArea").addClass('loading');
	
	$('#ModalAsignarArea').modal({
		closable  : false,
		blurring: false,
		allowMultiple: true,
		inverted: true,
		onApprove : function() {
			
		},
		onHidden: function(){
			$("#btnBuscarArea").removeClass('loading');
		},
		onHide: function(){
			
		},
		onVisible: function(){
			
		},
		onShow: function(){
			ListadoAreas();
		}
	}).modal('show');
	
});


$("#btnBuscarPersona").click(function(e){
	e.preventDefault();
	
	if($("#CodigoEmpresaSeleccionado").val() == ''){
		
		$("#field_CodigoEmpresaSeleccionado").removeClass('success');
		$("#field_CodigoEmpresaSeleccionado").addClass('error');
		
		$("#field_CodigoEmpresaSeleccionado").transition({
			animation: 'flash',
			allowRepeats: true
		});
		
		$.toast({
			class: 'error',
			message: $("#CodigoEmpresaSeleccionado").data("error"),
			showProgress: 'bottom',
			classProgress: 'black'
		});
			
		return false;
	}
	
	if($("#CodigoLocalidadSeleccionado").val() == ''){
		
		$("#field_CodigoLocalidadSeleccionado").removeClass('success');
		$("#field_CodigoLocalidadSeleccionado").addClass('error');
		
		$("#field_CodigoLocalidadSeleccionado").transition({
			animation: 'flash',
			allowRepeats: true
		});
		
		$.toast({
			class: 'error',
			message: $("#CodigoLocalidadSeleccionado").data("error"),
			showProgress: 'bottom',
			classProgress: 'black'
		});
			
		return false;
	}
	
	$("#btnBuscarPersona").addClass('loading');
	
	$('#ModalAsignarPersona').modal({
		closable  : false,
		blurring: false,
		allowMultiple: true,
		inverted: true,
		onApprove : function() {
			
		},
		onHidden: function(){
			$("#btnBuscarPersona").removeClass('loading');
		},
		onHide: function(){
			
		},
		onVisible: function(){
			
		},
		onShow: function(){
			ListadoUsuarios();
		}
	}).modal('show');
	
});

//-----------------------

// Modal Eliminar

$('#btnEliminarRegistro').click(function(e) {
	e.preventDefault();
	$('#ModalEliminar').modal({
		closable  : true,
		blurring: false,
		onApprove : function() {
			$.toast({message:'Seleccione items para eliminar'});
		}
	}).modal('show');
});



	$("#btnComponentes").click(function(e) {
		e.preventDefault();
		
		Componentes();
		
	});
	
	
	$("#btnClearSearchComponent").click(function(e){
		e.preventDefault();
		
		$("#buscarComponente").removeClass('error');
		$(".prompt").val('');
		
		$('#listaComponentes').transition({
			animation: 'scale',
			duration: 1
		});
		$('#listaComponentes').transition('scale');
		
		ListadoComponentes();
		
	});
	
	
	$("#btnNuevoElemento").click(function(e){
		e.preventDefault();
		
		if($(".prompt").val() == ''){
			
			$("#buscarComponente").addClass('error');
			
			$.toast({
				class: 'error',
				message: `No se permite datos vacios.`,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
		}else{
			var element = $(".prompt").val();
			
			NuevoComponente(element);
		}
		
	});
	
	$("#btnSeleccionarEmpresa").click(function(e){
		e.preventDefault();
		
		$("#btnSeleccionarEmpresa").addClass('loading');
		
		$('#SidebarListadoEmpresas').sidebar({context: $('.modals'),
		transition: 'push',
		blurring: true,
		exclusive: true,
			onShow: function(){
				ListadoEmpresasActivos();

			},
			onHide: function(){
				$("#btnSeleccionarEmpresa").removeClass('loading');
			}
		}).sidebar('toggle');
		
	});
	
	$("#btnSeleccionarLocalidad").click(function(e){
		e.preventDefault();
		
		$("#btnSeleccionarLocalidad").addClass('loading');
		
		$('#SidebarListadoLocalidad').sidebar({context: $('.modals'),
		transition: 'push',
		blurring: true,
		exclusive: true,
			onShow: function(){
				ListadoLocalidadActivos();
					
			},
			onHide: function(){
				$("#btnSeleccionarLocalidad").removeClass('loading');
			}
		}).sidebar('toggle');
		
	});
	
	$("#agregarCaracteristica").click(function(e){
		e.preventDefault();
		// Validar si el campo  caracteristica esta vacio  //
		
		if($("#nuevaCaracteristica").val() != ''){
			
			$("#nuevaCaracteristica").parent().parent().removeClass('error');
			
			var names = [];
		
			$(".caracteristica input").each(function(){
				
				//datos[$(this).attr("name")] = $(this).val();
				$("#field_"+$(this).attr('id')).removeClass('info');
				names.push($(this).attr("id"));
				
			});
			
			var _nuevaCaracteristica =  $("#nuevaCaracteristica").val().replace(/[^a-zA-Z0-9]/g, '').toLowerCase();
			
			if( names.includes(_nuevaCaracteristica) != false ){
				
				$("#nuevaCaracteristica").parent().parent().removeClass('success');
				$("#nuevaCaracteristica").parent().parent().addClass('error');
			
				$.toast({
					class: 'error',
					message: `El dato ingresado ya existe.`,
					showProgress: 'bottom',
					classProgress: 'black'
				});
			
				$("#field_"+_nuevaCaracteristica).addClass('info');
			
				$("#field_"+_nuevaCaracteristica).transition({
					animation: 'shake',
					allowRepeats: true
				});
			
				return false;
			}
		
			$("#nuevaCaracteristica").parent().parent().addClass('success');
			
			
		}else{
			$("#nuevaCaracteristica").parent().parent().removeClass('success');
			$("#nuevaCaracteristica").parent().parent().addClass('error');
			
			$.toast({
				class: 'error',
				message: `El campo caracteristica esta vacio.`,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			$("#nuevaCaracteristica").parent().parent().transition({
				animation: 'shake',
				allowRepeats: true
			});
			
			$("#nuevaCaracteristica").focus();
			
			return false;
		}
		
		
		
		
		// validar si el campo valor esta vacio //
		
		if($("#valorNuevaCaracteristica").val() != ''){
			
			$("#valorNuevaCaracteristica").parent().parent().removeClass('error');
			
			var values = [];
		
			$(".caracteristica input").each(function(){
				
				//datos[$(this).attr("name")] = $(this).val();
				$("#field_"+$(this).attr('id')).removeClass('info');
				values.push($(this).val().replace(/\s+/g, '').toLowerCase());
				
			});
			
			var _valorNuevaCaracteristica = $("#valorNuevaCaracteristica").val().replace(/\s+/g, '').toLowerCase();
			
			if( values.includes(_valorNuevaCaracteristica) != false ){
				
				
				var indice = values.indexOf(_valorNuevaCaracteristica);
				
				$("#valorNuevaCaracteristica").parent().parent().removeClass('success');
				$("#valorNuevaCaracteristica").parent().parent().addClass('error');
			
				$.toast({
					class: 'error',
					message: `El valor ingresado ya existe.`,
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
				
				$("#field_"+names[indice]).addClass('info');
			
				$("#field_"+names[indice]).transition({
					animation: 'shake',
					allowRepeats: true
				});
			
				return false;
			}
			
			$("#valorNuevaCaracteristica").parent().parent().addClass('success');
			
		}else{
			
			$("#valorNuevaCaracteristica").parent().parent().removeClass('success');
			$("#valorNuevaCaracteristica").parent().parent().addClass('error');
			$.toast({
				class: 'error',
				message: `El campo valor esta vacio.`,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			$("#valorNuevaCaracteristica").parent().parent().transition({
				animation: 'shake',
				allowRepeats: true
			});
			$("#valorNuevaCaracteristica").focus();
			return false;
		}
		
		$('#contenidomodal').dimmer('show');
		// procesos 
		
		$('#cardNuevaCaracteristica').transition({
			animation: 'fly up',
			onComplete: function(){
				
				$("#cardNuevaCaracteristica").before('<div class="ui teal link card caracteristica hidden new_caracteristica"><div class="content"><div class="header"></div><div class="description"><div class="required field" id="field_'+_nuevaCaracteristica+'"><i class="right floated minus square outline icon red" onclick="removerCaracteristica($(this));"></i><label>'+$("#nuevaCaracteristica").val()+'</label><input type="text" class="new_caracteristica" placeholder="'+_nuevaCaracteristica+'" id="'+_nuevaCaracteristica+'" name="'+_nuevaCaracteristica+'" value="'+$("#valorNuevaCaracteristica").val()+'"></div></div></div></div>');
				$("#nuevaCaracteristica").val('');
				$("#nuevaCaracteristica").parent().parent().removeClass('error');
				$("#nuevaCaracteristica").parent().parent().removeClass('success');
				
				$("#valorNuevaCaracteristica").val('');
				$("#valorNuevaCaracteristica").parent().parent().removeClass('error');
				$("#valorNuevaCaracteristica").parent().parent().removeClass('success');
				
				$('#listaCaracteristicas .caracteristica:last').transition({
					animation : 'fly up',
					onComplete: function(){
							$.toast({
								class: 'success',
								message: `Listo`,
								showProgress: 'bottom',
								classProgress: 'black'
								
							});
							
						$('#cardNuevaCaracteristica').transition({
							animation: 'fly up',
							onComplete: function(){
								$('#contenidomodal').dimmer('hide');
							}
						});
					}
					
				});
				
			}
		});
		
		
		
		
		
	});

  //--------------------------


  
  var startPage = function() {
  	
  	//-------------------- Input de archivos en el modal de registro ------------------ //
  	SubirArchivosTemporales($("#NI_fileAdjunto"), 2);		// Filtros -> 0: sin filtro, 1 : filtro de imagenes, 2: filtro de archivos
	SubirArchivosTemporales($("#NI_fileImageAdjunto"), 1, $("#NI_fileImageAdjunto").parent().parent().parent().parent().find('#listaImagenes'));	// Filtros -> 0: sin filtro, 1 : filtro de imagenes, 2: filtro de archivos
	
	//-------------------- Input de archivos en el modal de registros de acciones  ------------------ //
	
	SubirArchivosTemporales($("#UploadFilesTemp"), 2);		// Filtros -> 0: sin filtro, 1 : filtro de imagenes, 2: filtro de archivos
	SubirArchivosTemporales($("#UploadImagesTemp"), 1, $("#UploadImagesTemp").parent().parent().parent().parent().find('#listaImagenes'));		// Filtros -> 0: sin filtro, 1 : filtro de imagenes, 2: filtro de archivos
			
  	
  	mainDataSourceListadoTareas.read();
  	
  	$('.ui.checkbox').checkbox();
  	
  	$('#BuscadorArea').search({
  		apiSettings: {
  			url: '/helpdesk/wsg/procesos-listado-activos/listado-areas-activos?q={query}'
  		},
  		fields: {
  			results : 'areas',
			title   : 'ema_area',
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
  		onSelect: function(result, response) {
  			
  			seleccionarItemArea(result.ema_id,result.ema_area,);
  			return false;
	
  		},
  		error : {
			source          : 'Cannot search. No source used, and Semantic API module was not included',
			noResultsHeader : 'Sin resultados',
			noResults       : 'No se encuentra registros con estos datos.',
			noTemplate      : 'A valid template name was not specified.',
			oldSearchSyntax : 'searchFullText setting has been renamed fullTextSearch for consistency, please adjust your settings.',
			serverError     : 'There was an issue with querying the server.',
			maxResults      : 'Results must be an array to use maxResults setting',
			method          : 'The method you called is not defined.',
			noNormalize     : '"ignoreDiacritics" setting will be ignored. Browser does not support String().normalize(). You may consider including <https: cdn.jsdelivr.net="" npm="" unorm@1.4.1="" lib="" unorm.min.js=""> as a polyfill.'
		}
  		
  	});
  	
  	
  	$('#BuscadorUsuario').search({
  		apiSettings: {
  			url: '/helpdesk/wsg/procesos-listado-activos/listado-usuarios-activos?q={query}'
  		},
  		fields: {
  			results : 'personas',
			title   : 'prs_nombres',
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
  		onSelect: function(result, response) {
  			
  			SeleccionarItemPersona(result.personas,result.prs_nombres,);
  			return false;
	
  		},
  		error : {
			source          : 'Cannot search. No source used, and Semantic API module was not included',
			noResultsHeader : 'Sin resultados',
			noResults       : 'No se encuentran registros con estos datos.',
			noTemplate      : 'A valid template name was not specified.',
			oldSearchSyntax : 'searchFullText setting has been renamed fullTextSearch for consistency, please adjust your settings.',
			serverError     : 'There was an issue with querying the server.',
			maxResults      : 'Results must be an array to use maxResults setting',
			method          : 'The method you called is not defined.',
			noNormalize     : '"ignoreDiacritics" setting will be ignored. Browser does not support String().normalize(). You may consider including <https: cdn.jsdelivr.net="" npm="" unorm@1.4.1="" lib="" unorm.min.js=""> as a polyfill.'
		}
  		
  	});
  	
  	
  	$('#BuscarActivo').search({
  		apiSettings: {
  			url: '/helpdesk/wsg/procesos-listado-activos/listado-activos-get?q={query}'
  		},
  		fields: {
  			results : 'componentes',
			title   : 'cmpt_act_nombre',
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
  		onSelect: function(result, response) {
  			
  			$("#ActivoSeleccionado").val(result.cmpt_act_nombre);
  			$("#IdActivoSeleccionado").val(result.cmpt_act_id);
  			
  			$.toast({
  				position: 'bottom right',
  				message:result.cmpt_act_nombre
  			});
  			$("#field_IdActivoSeleccionado").addClass('success');
  			$(".prompt").val('');
  			//SeleccionarItemPersona(result.personas,result.prs_nombres,);
  			return true;
	
  		},
  		error : {
			source          : 'Cannot search. No source used, and Semantic API module was not included',
			noResultsHeader : 'Sin resultados',
			noResults       : 'No se encuentran registros con estos datos.',
			noTemplate      : 'A valid template name was not specified.',
			oldSearchSyntax : 'searchFullText setting has been renamed fullTextSearch for consistency, please adjust your settings.',
			serverError     : 'There was an issue with querying the server.',
			maxResults      : 'Results must be an array to use maxResults setting',
			method          : 'The method you called is not defined.',
			noNormalize     : '"ignoreDiacritics" setting will be ignored. Browser does not support String().normalize(). You may consider including <https: cdn.jsdelivr.net="" npm="" unorm@1.4.1="" lib="" unorm.min.js=""> as a polyfill.'
		}
  		
  	});
  	
  	$('#CrearComponente').search({
  		apiSettings: {
  			url: '/helpdesk/wsg/procesos-listado-activos/listado-componentes?q={query}'
  		},
  		fields: {
  			results : 'componentes',
			title   : 'cmpt_descripcion',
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
  		onSelect: function(result, response) {
  			
  			$("#ElementSeleccion").val(result.cmpt_descripcion);
  			$("#IdElementSeleccion").val(result.cmpt_id);
  			$.toast({
  				position: 'bottom right',
  				message:result.cmpt_descripcion
  			});
  			$("#field_IdElementSeleccion").addClass('success');
  			$(".prompt").val('');
  			return true;
  		},
  		error : {
			source          : 'Cannot search. No source used, and Semantic API module was not included',
			noResultsHeader : 'Sin resultados',
			noResults       : 'Puedes crear uno nuevo. <a class="ui teal tag label" onclick="Componentes();">Crear</a>',
			noTemplate      : 'A valid template name was not specified.',
			oldSearchSyntax : 'searchFullText setting has been renamed fullTextSearch for consistency, please adjust your settings.',
			serverError     : 'There was an issue with querying the server.',
			maxResults      : 'Results must be an array to use maxResults setting',
			method          : 'The method you called is not defined.',
			noNormalize     : '"ignoreDiacritics" setting will be ignored. Browser does not support String().normalize(). You may consider including <https: cdn.jsdelivr.net="" npm="" unorm@1.4.1="" lib="" unorm.min.js=""> as a polyfill.'
		}
  		
  	});


	$('#buscarComponente').search({
		apiSettings: {
			url: '/helpdesk/wsg/procesos-listado-activos/listado-componentes?q={query}'
		},
		fields: {
			results : 'componentes',
			title   : 'cmpt_descripcion',
		},
		
		minCharacters : 1,
		transition: 'browse right',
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
		onSelect: function(result, response) {
			
			$('#listaComponentes').transition('scale');
			
			
			var select = '<div class="item"><div class="right floated content"><div class="ui mini toggle checkbox"><input type="checkbox" onchange="ActualizarComponente('+result.cmpt_id+',$(this));" tabindex="0" class="hidden"';
			
			if(result.cmpt_estado != 0){
				select += 'checked="checked"';
			}
			
			select += '><label></label></div></div><i class="large database middle aligned icon"></i><div class="content"><a class="header" >'+result.cmpt_descripcion+'</a><div class="description">'+result.cmpt_codigo+'</div></div></div>';
			$("#listaComponentes").empty();
			$("#listaComponentes").append(select);
			
			$("#cantidadComponentes").text('1');
			$('.ui.checkbox').checkbox();
			
			$('#listaComponentes').transition('scale');
		},
		onResultsOpen: function(){
			//----
		},
		onResultsClose: function(){
			//-----
		},
		onResults: function(response){
		},
		error : {
			source          : 'Cannot search. No source used, and Semantic API module was not included',
			noResultsHeader : 'Sin resultados',
			noResults       : 'Puedes crear uno nuevo.',
			noTemplate      : 'A valid template name was not specified.',
			oldSearchSyntax : 'searchFullText setting has been renamed fullTextSearch for consistency, please adjust your settings.',
			serverError     : 'There was an issue with querying the server.',
			maxResults      : 'Results must be an array to use maxResults setting',
			method          : 'The method you called is not defined.',
			noNormalize     : '"ignoreDiacritics" setting will be ignored. Browser does not support String().normalize(). You may consider including <https: cdn.jsdelivr.net="" npm="" unorm@1.4.1="" lib="" unorm.min.js=""> as a polyfill.'
		}
	});
     
  	
  }
  
function ListadoComponentes(){
	
	$.ajax({
		method: 'POST',
		url: '/helpdesk/wsg/procesos-listado-activos/listado-componentes',
		data: {}
	}).done(function(data) {
		
		if(data.status == 2){
			$("#listaComponentes").empty();
			$.each(data.componentes, function(index, value){
				var content='<div class="item"><div class="right floated content"><div class="ui mini toggle checkbox"><input type="checkbox" onchange="ActualizarComponente('+value.cmpt_id+',$(this));" tabindex="0" class="hidden"';
			
				if(value.cmpt_estado != 0){
					content += 'checked="checked"';
				}
			
				content +='><label></label></div></div><i class="large database middle aligned icon"></i><div class="content"><a class="header" >'+value.cmpt_descripcion+'</a><div class="description">'+value.cmpt_codigo+'</div></div></div>';
				$("#listaComponentes").append(content);
			
			});
		
			$("#cantidadComponentes").text(data.count);
		
			$('.ui.checkbox').checkbox();
			
			$("#placeholderComponentes").addClass('hidden');
		
			//$('#placeholderComponentes').transition('scale');
		}
	});
}

function NuevoComponente(element){
	
	$.ajax({
		method: 'POST',
		url: '/helpdesk/wsg/procesos-listado-activos/nuevo-componente',
		data: {_element : element}
	}).done(function(data) {

		if(data.status == 2){
			
			$(".prompt").val('');
			
			$.toast({
				class: 'success',
				message: `Registro exitoso !`,
				showProgress: 'bottom',
				classProgress: 'white'
			});
			
			$('#listaComponentes').transition('scale');
			$('#listaComponentes').transition('scale');
			ListadoComponentes();
		}else{
			$("#buscarComponente").addClass('error');
			$.toast({
				class: 'error',
				message: `El registro ya existe!`,
				showProgress: 'bottom',
				classProgress: 'white'
			});

		}
		
	});
}

function ActualizarComponente(id, estado){
	
	$.ajax({
		method: 'POST',
		url: '/helpdesk/wsg/procesos-listado-activos/actualizar-componente',
		data: {_id : id, _estado : estado.is(":checked")}
	}).done(function(data) {

		if(data.status == 2){
			
			$.toast({
				class: 'success',
				message: `Se actualizó!`,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
		}else{
			console.log('error');
		}
		
	});
}


function Componentes(){
	
	$('#ModalPrincipalRegistro').modal('hide');
	
	ListadoComponentes();
	
	$('#listaComponentes').transition('scale');
	
	$('.ui.flyout').flyout({
		closable: true,
		verbose: true,
		autoShow: true,
		autofocus: false,
		onHide: function(){
			
			$("#buscarComponente").removeClass('error');
			$('#listaComponentes').transition('scale');
			
		}
	});
}


function removerCaracteristica(caracteristica){
	
	caracteristica.parent().parent().parent().parent().transition({
		animation: 'fly up',
		onComplete: function(){
			caracteristica.parent().parent().parent().parent().remove();
		}
	
	});
	
}

function ListadoEmpresasActivos(){
	
	$.ajax({
		method: 'POST',
		url: '/helpdesk/wsg/procesos-listado-activos/listado-empresas-activos',
		data: {}
	}).done(function(data) {
		
		if(data.status == 2){
			
			
			$("#listadoEmpresasActivos").empty();
			
			$.each(data.empresas, function(index, value){
				
				$("#listadoEmpresasActivos").append('<a class="ui label" onclick="SeleccionarEmpresa('+value.emp_id+',$(this));">'+value.emp_nombre+'</a>');
			
			});
			
		}
	});
}

function SeleccionarEmpresa(id, name){
	
	$("#NombreEmpresaSeleccionado").val(name.text());
	$("#CodigoEmpresaSeleccionado").val(id);
	
	$.toast({
		class: 'success',
		message: name.text(),
		showProgress: 'bottom',
		classProgress: 'black'
	});
	
	$("#NombreEmpresaSeleccionado").parent().parent().addClass('success');
	$("#NombreEmpresaSeleccionado").parent().transition({
		animation: 'flash',
		allowRepeats: true
	});
	
	$('#SidebarListadoEmpresas').sidebar({context: $('.modals')}).sidebar('hide');
	
	$("#btnSeleccionarEmpresa").removeClass('loading');
		
}

function ListadoLocalidadActivos(){
	
	$.ajax({
		method: 'POST',
		url: '/helpdesk/wsg/procesos-listado-activos/listado-localidades-activos',
		data: {}
	}).done(function(data) {
		
		if(data.status == 2){
			
			
			$("#listadoLocalidadActivos").empty();
			
			$.each(data.localidades, function(index, value){
				
				$("#listadoLocalidadActivos").append('<a class="ui label" onclick="SeleccionarLocalidad('+value.loc_id+',$(this));">'+value.loc_nombre+'</a>');
			
			});

		}
	});
}

function SeleccionarLocalidad(id, name){
	
	$("#NombreLocalidadSeleccionado").val(name.text());
	$("#CodigoLocalidadSeleccionado").val(id);
	
	$.toast({
		class: 'success',
		message: name.text(),
		showProgress: 'bottom',
		classProgress: 'black'
	});
	
	$("#NombreLocalidadSeleccionado").parent().parent().addClass('success');
	$("#NombreLocalidadSeleccionado").parent().transition({
		animation: 'flash',
		allowRepeats: true
	});
	
	$('#SidebarListadoLocalidad').sidebar({context: $('.modals')}).sidebar('hide');
	
	$("#btnSeleccionarLocalidad").removeClass('loading');
}



$("#btnBuscarProveedor").click(function(e){
	e.preventDefault();
	
	$("#btnBuscarProveedor").addClass('loading');
	
	BuscarRucProveedor();
});


$('#CodigoProveedor').on('keydown', function(e) {
	if (e.which == 13) {
		$("#btnBuscarProveedor").addClass('loading');
		BuscarRucProveedor();
	}
	
	if (e.which == 8 || e.which == 46) {
		$("#btnBuscarProveedor").addClass('loading');
		LimpiarRucProveedor();
	}
});
  

		
function BuscarRucProveedor() {
	
	var _ruc = $('#CodigoProveedor').val();
	
	$.ajax({
		method: 'POST',
		url: '/helpdesk/wsg/procesos-listado-activos/verificar-empresa',
		data: {ruc: _ruc}
	}).done(function(jsn) {
		if(jsn.status == 1){
			LimpiarRucProveedor();
			$("#CodigoProveedor").parent().parent().parent().addClass('error');
			
			$.toast({
				class: 'error',
				message: jsn.error,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			$("#CodigoProveedor").parent().parent().transition({
				animation: 'shake',
				allowRepeats: true
			});
			
			
			
		}
		
		if(jsn.status == 2){
			
			$("#NombreProveedor").val(jsn.data.razon_social);
			$("#DireccionProveedor").val(jsn.data.direccion);
			
			$.toast({
				class: 'success',
				message: 'Encontrado',
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			$("#CodigoProveedor").parent().parent().parent().addClass('success');
			$("#NombreProveedor").parent().parent().addClass('success');
			$("#NombreProveedor").parent().transition({
				animation: 'flash',
				allowRepeats: true
			});
			$("#DireccionProveedor").parent().parent().addClass('success');
			$("#DireccionProveedor").parent().transition({
				animation: 'flash',
				allowRepeats: true
			});
			
			$("#CodigoProveedor").parent().parent().parent().removeClass('error');
		}
		
		$("#btnBuscarProveedor").removeClass('loading');
	});
}

function LimpiarRucProveedor(){
	
	$("#NombreProveedor").val('');
	$("#DireccionProveedor").val('');
	
	$("#CodigoProveedor").parent().parent().parent().removeClass('success');
	$("#NombreProveedor").parent().parent().removeClass('success');
	$("#DireccionProveedor").parent().parent().removeClass('success');
	
	$("#CodigoProveedor").parent().parent().parent().removeClass('error');
			
	$("#btnBuscarProveedor").removeClass('loading');
}
  
  
  
function ListadoAreas(){
	
	$.ajax({
		method: 'POST',
		url: '/helpdesk/wsg/procesos-listado-activos/listado-areas-activos',
		data: {}
	}).done(function(data) {
		
		if(data.status == 2){
			
			$("#listaItemsArea").empty();
			
			$.each(data.areas, function(index, value){
				
				$("#listaItemsArea").append('<div class="item"><a class="ui teal fluid basic label" onclick="DatosSeleccionArea('+value.ema_id+',$(this));">'+value.ema_area+'</a></div>');
			
			});

			
		}
	});
}


function DatosSeleccionArea(id, select){
	
	seleccionarItemArea(id,select.text());
}


function seleccionarItemArea(id, name){


	$("#NombreAreaSeleccionado").val(name);
	$("#CodigoAreaSeleccionado").val(id);
	
	$('#ModalAsignarArea').modal('hide');
	
	$("#NombreAreaSeleccionado").parent().parent().parent().addClass('success');
	
	$.toast({
		class: 'success',
		message: name,
		showProgress: 'bottom',
		classProgress: 'black'
	});
	
	$("#NombreAreaSeleccionado").parent().transition({
		animation: 'flash',
		allowRepeats: true
	});
	
	
}


function ListadoUsuarios(){
	
	$.ajax({
		method: 'POST',
		url: '/helpdesk/wsg/procesos-listado-activos/listado-usuarios-activos',
		data: {_emp: $("#CodigoEmpresaSeleccionado").val(), _loc: $("#CodigoLocalidadSeleccionado").val() }
	}).done(function(data) {
		
		if(data.status == 2){
			
			$("#listaItemsPersonas").empty();
			
			$.each(data.personas, function(index, value){
				
				$("#listaItemsPersonas").append('<div class="item"><a class="ui teal fluid basic label" onclick="DatosSeleccionPersona('+value.prs_id+',$(this));">'+value.prs_nombres+'</a></div>');
				
			});
		}
	});
}

function DatosSeleccionPersona(id, select){
	
	SeleccionarItemPersona(id, select.text());
}


function SeleccionarItemPersona(id, name){
	
	$("#NombrePersonaSeleccionado").val(name);
	$("#CodigoPersonaSeleccionado").val(id);
	
	$('#ModalAsignarPersona').modal('hide');
	
	$("#NombrePersonaSeleccionado").parent().parent().parent().addClass('success');
	
	$.toast({
		class: 'success',
		message: name,
		showProgress: 'bottom',
		classProgress: 'black'
	});
	
	$("#NombrePersonaSeleccionado").parent().transition({
		animation: 'flash',
		allowRepeats: true
	});
}



//------------------------- Funcion del registro ----------------------------------------//

function ValidarDatosRegistro(edit){
	
	var datos = [];
	
	let errores = 0;
	
	$("#ModalPrincipalRegistro input.input_registro").each(function(index){

		if($(this).val() == '' && $(this).attr('id') != 'cmpt_act_id'){
			
			if(edit == 'edit'){
				
				if($(this).attr('id') == 'NI_fileAdjunto_File' || $(this).attr('id') == 'NI_fileAdjunto_Name' || $(this).attr('id') == 'NI_fileAdjunto_Ext' || $(this).attr('id') == 'NI_fileImageAdjunto_File' || $(this).attr('id') == 'NI_fileImageAdjunto_Name' || $(this).attr('id') == 'NI_fileImageAdjunto_Ext'){
					
				}else{
					
					$("#field_"+$(this).attr("id")).removeClass('success');
					$("#field_"+$(this).attr("id")).addClass('error');
					
					$("#field_"+$(this).attr('id')).transition({
						animation: 'flash',
						allowRepeats: true
					});
					
					$.toast({
						class: 'error',
						message: $(this).data("error"),
						showProgress: 'bottom',
						classProgress: 'black'
					});
					
					errores++;
					
					return false;
					
				}
				
				
			}else{
				
				$("#field_"+$(this).attr("id")).removeClass('success');
				$("#field_"+$(this).attr("id")).addClass('error');
				
				$("#field_"+$(this).attr('id')).transition({
					animation: 'flash',
					allowRepeats: true
				});
				
				$.toast({
					class: 'error',
					message: $(this).data("error"),
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
				errores++;
				
				return false;
				
			}
			
		}else{
			
			$("#field_"+$(this).attr("id")).removeClass('error');
			$("#field_"+$(this).attr("id")).addClass('success');
			
			if($(this).attr('type') == 'radio'){
				
				datos[$(this).attr("name")] = $("input[name="+$(this).attr("name")+"]:checked").val();
				
			}else{
				
				datos[$(this).attr("name")] = $(this).val();	
				
			}
		}
		
	});
	
	return (errores == 0) ? ValidarNuevosDatos(datos) : false;
	
}

function ValidarNuevosDatos(datos){
	
	var nuevos = [];
	
	let errores = 0;
	
	$("#ModalPrincipalRegistro input.new_caracteristica").each(function(index){
		
		if($(this).val() == ''){
			
			$("#field_"+$(this).attr("id")).removeClass('success');
			$("#field_"+$(this).attr("id")).addClass('error');
			
			$("#field_"+$(this).attr('id')).transition({
				animation: 'flash',
				allowRepeats: true
			});
			
			$.toast({
				class: 'error',
				message: $(this).data("error"),
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			errores++;
			
			return false;
			
		}else{
			
			$("#field_"+$(this).attr("id")).removeClass('error');
			$("#field_"+$(this).attr("id")).addClass('success');

			nuevos[$(this).attr("name")] = $(this).val();	
				
		}
		
	});
	
	return (errores == 0) ? RegistrarActivo(datos, nuevos) : false;
	
}


function RegistrarActivo(datos, nuevos){
	
	const _data = { ...datos }
	const _new = { ...nuevos }
	
	$('#ModalConfirmarRegistro').modal({
		closable  : true,
		blurring: false,
		onApprove : function() {
			$.toast({message:'Registrando...'});
			
			$.ajax({
				method: 'POST',
				url: '/helpdesk/wsg/procesos-listado-activos/registrar-activo',
				data:  {'data': JSON.stringify(_data), 'new': JSON.stringify(_new) },
			}).done(function(jsn) {
		
				if(jsn.status == 2){
					
					registroActivoAccion({activo: jsn.activo, accion: 0, detalle: 'Registro del Activo realizado por el Sistema Erp.'});
					
					mainDataSourceListadoTareas.read();
					$('#ModalPrincipalRegistro').modal('hide');
					$.toast({message:'Registro completo.'});
					LimpiarInputRegistro();
				}else{
					$.toast({message:'!Ops! Al parecer hubo un error, no se completo el registro.'});
				}

			});
		},
		onDeny: function(){
			$('#ModalPrincipalRegistro').modal('show');
		}
		
	}).modal('show');
	
}

function LimpiarInputRegistro(){
	
	$("#ModalPrincipalRegistro input").each(function(index){
		
		if($(this).attr('type') != 'radio'){
				
			$(this).val('');
			$("#field_"+$(this).attr("id")).removeClass('success');
			$("#field_"+$(this).attr("id")).removeClass('error');
			$("#field_"+$(this).attr("id")).removeClass('info');
				
		}
		
	});
	
	$("#ModalPrincipalRegistro input.new_caracteristica").each(function(index){
		
			$(this).parent().parent().parent().parent().remove();
		
	});
	
	$("#ModalPrincipalRegistro #listArchivosAdjuntosActivo").empty();
	$("#ModalPrincipalRegistro #listaImagenes").empty();
	
	$("#ModalPrincipalRegistro .actions .positive").html('Registrar <i class="checkmark icon"></i>');
	
	let upload = $("#NI_fileAdjunto").data("kendoUpload");
	
	let image = $("#NI_fileImageAdjunto").data("kendoUpload");
		
    upload.clearAllFiles();
    image.clearAllFiles();
}


function VerActivo(id){
	
	$("#ModalPrincipalRegistro #contenidomodal").dimmer('show');
	
	$('#ModalPrincipalRegistro').modal({
		autofocus: false,
		transition: 'fly up',
		closable: false,
		allowMultiple: true,
		onShow: function(){
		
			LimpiarInputRegistro();
			
			$.ajax({
				method: 'POST',
				url: '/helpdesk/wsg/procesos-listado-activos/select-activo',
				data: {id:id}
				
			}).done(function(data) {
				
				$("#cmpt_act_id").val(data.activo.cmpt_act_id);
				$("#ElementSeleccion").val(data.componente.cmpt_descripcion);
				$("#NombreEmpresaSeleccionado").val(data.empresa.emp_nombre);
				$("#NombreLocalidadSeleccionado").val(data.localidad.loc_nombre);
				$("#NombreAreaSeleccionado").val(data.area.ema_area);
				$("#NombrePersonaSeleccionado").val(data.persona.prs_nombres+' '+data.persona.prs_apellido_paterno+' '+data.persona.prs_apellido_materno);
				
				$.each(data.activo, function(key, element) { 
					
					if(key == 'cmpt_act_estado'){
						
						$("#ModalPrincipalRegistro input[name="+key+"][value="+ element +"]").prop('checked',true);
						
					}else{
						
						$("#ModalPrincipalRegistro input[name="+key+"]").val(element);
						
					}
				
				});
				
				$("#ModalPrincipalRegistro #listArchivosAdjuntosActivo").empty();
				
				$.each(data.activo_file, function(key, element) { 
					
					$("#ModalPrincipalRegistro #listArchivosAdjuntosActivo").append('<div class="item" id="activo_file_'+element.cmpt_act_file_id+'"><div class="right floated content"><div class="right floated content"><div class="ui icon buttons"><div class="ui green inverted button" data-tooltip="Mirar el Archivo" data-variation="green"><i class="eye icon"></i></div><div class="ui red inverted button" data-tooltip="Eliminar Archivo" data-variation="red" onclick="RemoverArchivoActivo('+"'"+element.cmpt_act_file_id+"'"+',1)"><i class="trash icon"></i></div><div class="ui blue inverted button" data-tooltip="Descargar Archivo" data-variation="blue" data-position="top right"><i class="arrow circle down icon"></i></div></div></div></div><i class="file '+element.cmpt_act_file_extencion +' outline middle aligned icon"></i> <div class="content"><a class="header">'+ element.cmpt_act_file_nombre+' / '+ element.cmpt_act_file_extencion+' </a><div class="description"> Fecha Registrado: '+ element.cmpt_act_file_fecha_created_  +'</div></div></div>');
					
				});
				
				$("#ModalPrincipalRegistro #listaImagenes").empty();
				
				$.each(data.activo_image, function(key, element) { 
					
					$("#ModalPrincipalRegistro #listaImagenes").append('<div class="ui teal link fluid card cardimagen" id="activo_image_'+element.cmpt_act_image_id+'"><div class="blurring dimmable image"><div class="ui inverted dimmer"><div class="content"><h4>'+element.cmpt_act_image_nombre+'</h4><br><div class="center"><div class="ui icon buttons"><div class="ui green button" data-tooltip="Mirar el Archivo" data-variation="green" onclick="abrirImagen('+"'"+"/svc/get-file/activos-activo_image-cmpt_act_image_"+element.cmpt_act_image_id+"."+element.cmpt_act_image_extencion+"'"+','+"'"+element.cmpt_act_image_nombre+"'"+')"><i class="eye icon"></i></div><div class="ui red button" data-tooltip="Eliminar Archivo" data-variation="red" onclick="RemoverArchivoActivo('+"'"+element.cmpt_act_image_id+"'"+',2)"><i class="trash icon"></i></div><div class="ui blue button" data-tooltip="Descargar Archivo" data-variation="blue" data-position="top right"><i class="arrow circle down icon"></i></div></div></div></div></div>'+
					'<img src="/svc/get-file/activos-activo_image-cmpt_act_image_'+element.cmpt_act_image_id+'.'+element.cmpt_act_image_extencion+'"></div></div>');
						
					$('.cardimagen .image').dimmer({
						on: 'ontouchstart' in document.documentElement ? 'click' : 'hover'
					});
					
				});
				
				let caracteristicas = JSON.parse(data.activo.cmpt_act_caracteristicas);
				
				$.each(caracteristicas, function(key, element) { 
					
					$("#cardNuevaCaracteristica").before('<div class="ui teal link card caracteristica new_caracteristica"><div class="content"><div class="header"></div><div class="description"><div class="required field" id="field_'+key+'"><i class="right floated minus square outline icon red" onclick="removerCaracteristica($(this));"></i><label>'+key+'</label><input type="text" class="new_caracteristica" placeholder="'+key+'" id="'+key+'" name="'+key+'" value="'+element+'"></div></div></div></div>');
					$("#nuevaCaracteristica").val('');
					$("#nuevaCaracteristica").parent().parent().removeClass('error');
					$("#nuevaCaracteristica").parent().parent().removeClass('success');
					
					$("#valorNuevaCaracteristica").val('');
					$("#valorNuevaCaracteristica").parent().parent().removeClass('error');
					$("#valorNuevaCaracteristica").parent().parent().removeClass('success');
					
				});
				
				$("#ModalPrincipalRegistro .actions .positive").html('Editar <i class="checkmark icon"></i>');
				$("#ModalPrincipalRegistro #contenidomodal").dimmer('hide');
				
			});
			
		},
		onVisible: function(){
			
		},
		onHide: function(e){
			
		
		},
		onHidden: function(e){
			LimpiarInputRegistro();
		},
		onApprove: function(e){
			
			ValidarDatosRegistro('edit');
			
			return false;
		
		},
		onDeny: function(e){
			
		
		}
		
	}).modal('show');
	
	
	
}




//--------------------------------------- Seccion Sobre el Historial del Activo ---------------------------------------------------------//


function registroActivoAccion(data){
	
	$.ajax({
		method: 'POST',
		url: '/helpdesk/wsg/procesos-listado-activos/registrar-accion-activo',
		data: {
			_id: data.id,
			_activo : data.activo,
			_accion: data.accion,
			_detalle : data.detalle,
			_file_Name: data.file_name,
			_file_Ext: data.file_ext,
			_file_File: data.file_file,
			_img_Name: data.img_name,
			_img_Ext: data.img_ext,
			_img_File: data.img_file,
			
		}
		
	}).done(function(jsn) {
		
		if(jsn.status == 2){
			
			if(data.accion != 0){
				listHistorialActivo(data.activo);
			}
			
			$.toast({
				class: 'success',
				showIcon: 'check',
				message: jsn.success,
				showProgress: 'bottom',
				classProgress: 'black'
			});
		}
		
		if(jsn.status == 1){
			
			$.toast({
				class: 'error',
				showIcon: 'times',
				message: jsn.error,
				showProgress: 'bottom',
				classProgress: 'black'
			});
		}
		
	});

}


function listHistorialActivo(id){
	
	$("#ModalReparaciones #contentReparaciones").dimmer('show');
	
	$("#ModalReparaciones #listHistorialActivo").empty();
	
	let acciones = ['Registro', 'Reparación', 'Reemplazo', 'Final de Ciclo'];
	
	$.ajax({
		method: 'POST',
		url: '/helpdesk/wsg/procesos-listado-activos/historial-activo',
		data: {
			_activo : id,
		}
		
	}).done(function(jsn) {
		
		$.each(jsn.acciones, function(key, element) { 
			
			if(element.cmpt_act_hst_tipo == 0){
				
				$("#ModalReparaciones #listHistorialActivo").append('<div class="item hidden"><div class="image"><img src="/svc/get-file/activos-activo_image-cmpt_act_image_'+element.img_activo.cmpt_act_image_id+'.'+element.img_activo.cmpt_act_image_extencion+'"></div><div class="content"><a class="header">'+acciones[element.cmpt_act_hst_tipo]+' del activo N° '+element.cmpt_act_hst__cmpt_act_id+'</a><div class="meta"><span class="cinema">Fecha de registro: '+element.cmpt_act_hst_fecha_created_+'</span></div><div class="description"><p>Inicio del ciclo de vida del activo, Asignado a el usuario: '+jsn.activo.cmpt_act_prs_id+'</p><p>Evento registrado por el siguiente usuario: root root</p></div><div class="extra">'+
				'<div class="ui teal label">'+jsn.activo.cmpt_act_marca+'</div><div class="ui teal label">'+jsn.activo.cmpt_act_modelo+'</div><div class="ui teal label">'+jsn.activo.cmpt_act_serie+'</div><div class="ui green right floated label">'+jsn.empresa.emp_nombre+'</div><div class="ui green right floated label">'+jsn.localidad.loc_nombre+'</div></div></div></div>');
				
			}else{
				
				$("#ModalReparaciones #listHistorialActivo").append('<div class="item hidden"><div class="image"><img src="/svc/get-file/activos-activo_historial_image-cmpt_act_hist_image_'+element.img_historial.cmpt_act_hst_img_id+'.'+element.img_historial.cmpt_act_hst_img_extencion+'"></div><div class="content"><a class="header">'+acciones[element.cmpt_act_hst_tipo]+' del activo N° '+element.cmpt_act_hst__cmpt_act_id+'</a><div class="meta"><span class="cinema">Fecha de reparacion: '+element.cmpt_act_hst_fecha_created_+'</span></div><div class="description">Se realizo una reparacion del activo.</p></div><div class="extra">'+
				'<div class="ui teal label">'+jsn.activo.cmpt_act_marca+'</div><div class="ui teal label">'+jsn.activo.cmpt_act_modelo+'</div><div class="ui teal label">'+jsn.activo.cmpt_act_serie+'</div><div class="ui green right floated label">'+jsn.empresa.emp_nombre+'</div><div class="ui green right floated label">'+jsn.localidad.loc_nombre+'</div><br><div class="ui fluid primary button" onclick="verActivoHistorial($(this))" data-id="'+element.cmpt_act_hst_id+'">Ver Detalles...<i class="right chevron icon"></i></div></div></div></div>');
				
			}
			
			$('#ModalReparaciones #listHistorialActivo .item:last').transition({
				animation : 'fly up',
			});
		});
		
		$("#ModalReparaciones #contentReparaciones").dimmer('hide');

	});
}

function verActivoHistorial(button){
	
	LimpiarInputRegistroActivoHistorial();
	
	$("#ModalRegistroHistorial #contentRegistroHistorial").dimmer('show');
	
	$('#ModalRegistroHistorial').modal({
		closable  : true,
		allowMultiple: true,
		blurring: false,
		autofocus: false,
		onShow : function() {
			
			$.ajax({
				method: 'POST',
				url: '/helpdesk/wsg/procesos-listado-activos/select-activo-historial',
				data: { _activoHistorial : button.data('id')}
				
			}).done(function(jsn) {
				
				$("#ModalRegistroHistorial #field_IdActivoSeleccionado").addClass('disabled');
				
				$("#ModalRegistroHistorial input[name=tipo_accion_activo]").parent().addClass('disabled');
				
				$("#ModalRegistroHistorial #IdActivoHistorialSeleccionado").val(jsn.activoHistorial.cmpt_act_hst_id);
				
				$("#ModalRegistroHistorial #IdActivoSeleccionado").val(jsn.activo.cmpt_act_id);
				$("#ModalRegistroHistorial #ActivoSeleccionado").val(jsn.activo.cmpt_act_marca+' - '+jsn.activo.cmpt_act_modelo+' - '+jsn.activo.cmpt_act_serie);
				
				$("#ModalRegistroHistorial input[name=tipo_accion_activo][value="+ jsn.activoHistorial.cmpt_act_hst_tipo +"]").prop('checked',true);
				
				$("#ModalRegistroHistorial #detalles_accion_activo").val(jsn.activoHistorial.cmpt_act_hst_observacion);
				
				
				$("#ModalRegistroHistorial #listArchivosAdjuntosActivo").empty();
				
				$.each(jsn.activoHistorialFile, function(key, element) { 
					
					$("#ModalRegistroHistorial #listArchivosAdjuntosActivo").append('<div class="item" id="activo_historial_file_'+element.cmpt_act_hst_file_id+'"><div class="right floated content"><div class="right floated content"><div class="ui icon buttons"><div class="ui green inverted button" data-tooltip="Mirar el Archivo" data-variation="green"><i class="eye icon"></i></div><div class="ui red inverted button" data-tooltip="Eliminar Archivo" data-variation="red" onclick="RemoverArchivoActivoHistorial('+"'"+element.cmpt_act_hst_file_id+"'"+',1)"><i class="trash icon"></i></div><div class="ui blue inverted button" data-tooltip="Descargar Archivo" data-variation="blue" data-position="top right"><i class="arrow circle down icon"></i></div></div></div></div><i class="file '+element.cmpt_act_hst_file_extencion +' outline middle aligned icon"></i> <div class="content"><a class="header">'+ element.cmpt_act_hst_file_nombre+' / '+ element.cmpt_act_hst_file_extencion+' </a><div class="description"> Fecha Registrado: '+ element.cmpt_act_hst_file_fecha_created_  +'</div></div></div>');
				
				});
				
				$("#ModalRegistroHistorial #listaImagenes").empty();
				
				$.each(jsn.activoHistorialImage, function(key, element) { 
					
					$("#ModalRegistroHistorial #listaImagenes").append('<div class="ui teal link fluid card cardimagen" id="activo_historial_image_'+element.cmpt_act_hst_img_id+'"><div class="blurring dimmable image"><div class="ui inverted dimmer"><div class="content"><h4>'+element.cmpt_act_hst_img_nombre+'</h4><br><div class="center"><div class="ui icon buttons"><div class="ui green button" data-tooltip="Mirar el Archivo" data-variation="green" onclick="abrirImagen('+"'"+"/svc/get-file/activos-activo_historial_image-cmpt_act_hist_image_"+element.cmpt_act_hst_img_id+"."+element.cmpt_act_hst_img_extencion+"'"+','+"'"+element.cmpt_act_hst_img_nombre+"'"+')"><i class="eye icon"></i></div><div class="ui red button" data-tooltip="Eliminar Archivo" data-variation="red" onclick="RemoverArchivoActivoHistorial('+"'"+element.cmpt_act_hst_img_id+"'"+',2)"><i class="trash icon"></i></div><div class="ui blue button" data-tooltip="Descargar Archivo" data-variation="blue" data-position="top right"><i class="arrow circle down icon"></i></div></div></div></div></div>'+
					'<img src="/svc/get-file/activos-activo_historial_image-cmpt_act_hist_image_'+element.cmpt_act_hst_img_id+'.'+element.cmpt_act_hst_img_extencion+'"></div></div>');
					
					$('.cardimagen .image').dimmer({
						on: 'ontouchstart' in document.documentElement ? 'click' : 'hover'
					});
					
				});
				
				$("#ModalRegistroHistorial .actions .positive").html('<i class="checkmark icon"></i> Editar ');
				
				$("#ModalRegistroHistorial #contentRegistroHistorial").dimmer('hide');
				
			});
			
		},
		onVisible : function() {
			
		},
		onHidden: function(e){
			LimpiarInputRegistroActivoHistorial();
		},
		onApprove: function(){
			registroActivoAccion({
				id: $("#ModalRegistroHistorial #IdActivoHistorialSeleccionado").val(),
				activo : $("#ModalRegistroHistorial #IdActivoSeleccionado").val(),
				accion: $("#ModalRegistroHistorial input[name=tipo_accion_activo]:checked").val(),
				detalle : $("#ModalRegistroHistorial #detalles_accion_activo").val(),
				file_name: $("#ModalRegistroHistorial #UploadFilesTemp_Name").val(),
				file_ext: $("#ModalRegistroHistorial #UploadFilesTemp_Ext").val(),
				file_file: $("#ModalRegistroHistorial #UploadFilesTemp_File").val(),
				img_name: $("#ModalRegistroHistorial #UploadImagesTemp_Name").val(),
				img_ext: $("#ModalRegistroHistorial #UploadImagesTemp_Ext").val(),
				img_file: $("#ModalRegistroHistorial #UploadImagesTemp_File").val(),
			});
			
			//return false;
		},
		onDeny: function(){
			
		}
		
	}).modal('show');
	
	
}

function LimpiarInputRegistroActivoHistorial(){
	
	$("#ModalRegistroHistorial #field_IdActivoSeleccionado").removeClass('disabled');
				
	$("#ModalRegistroHistorial input[name=tipo_accion_activo]").parent().removeClass('disabled');
	
	$("#ModalRegistroHistorial input[name=tipo_accion_activo][value=1]").prop('checked',true);
				
	$("#ModalRegistroHistorial #ActivoSeleccionado").val('');
	$("#ModalRegistroHistorial #IdActivoSeleccionado").val('');
	
	$("#ModalRegistroHistorial #detalles_accion_activo").val('');
	
	$("#ModalRegistroHistorial #IdActivoHistorialSeleccionado").val('');
	
	$("#ModalRegistroHistorial #UploadFilesTemp_File").val('');
	$("#ModalRegistroHistorial #UploadFilesTemp_Name").val('');
	$("#ModalRegistroHistorial #UploadFilesTemp_Ext").val('');
	
	$("#ModalRegistroHistorial #UploadImagesTemp_File").val('');
	$("#ModalRegistroHistorial #UploadImagesTemp_Name").val('');
	$("#ModalRegistroHistorial #UploadImagesTemp_Ext").val('');
	
	$("#ModalRegistroHistorial #listArchivosAdjuntosActivo").empty();
	$("#ModalRegistroHistorial #listaImagenes").empty();
	
	$("#ModalRegistroHistorial .actions .positive").html('<i class="checkmark icon"></i> Registrar');
	
	let upload = $("#UploadFilesTemp").data("kendoUpload");
	
	let image = $("#UploadImagesTemp").data("kendoUpload");
		
    upload.clearAllFiles();
    image.clearAllFiles();
	
	
}


function eliminarActivo(button){
	
	$("#ModalEliminar").modal({
		onShow: function(e){
			$(this).find('.content').text('Seguro quieres eliminar el activo '+button.data('name'));
		},
		onHide: function(e){
			$(this).find('.content').text('...');
		},
		onApprove: function(e){
			
			$.ajax({
				method: 'POST',
				url: '/helpdesk/wsg/procesos-listado-activos/eliminar-activo',
				data: { _activo : button.data('activo')}
				
			}).done(function(jsn) {
				
				if(jsn.status == 2){
					
					$.toast({
						class: 'success',
						showIcon: 'check',
						message: jsn.success,
						showProgress: 'bottom',
						classProgress: 'black'
						
					});
					
					mainDataSourceListadoTareas.read();
				}
				
				if(jsn.status == 1){
					
					$.toast({
						class: 'error',
						showIcon: 'times',
						message: jsn.error,
						showProgress: 'bottom',
						classProgress: 'black'
						
					});
					
				}
			});
			
		}
	}).modal('show');
	
}


//---------------------------------------------------------------------------------------------------------------------------------------//

function abrirImagen(img, name){
	
	$("#modalImagen img").attr('src', img);
	$("#modalImagen .header").text(name);
	
	$("#modalImagen").modal({
		closable: false,
		allowMultiple: true
	}).modal('show');
}

function RemoverArchivoActivo(id, type){ // 1: file  |  2: image
	
	$.ajax({
		method: 'POST',
		url: '/helpdesk/wsg/procesos-listado-activos/eliminar-archivo-activo',
		data: {_id: id, _type: type}
		
	}).done(function(jsn) {
		
		if(jsn.status == 2){
			
			$.toast({
				class: 'warning',
				showIcon: 'trash',
				message: jsn.file,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(type == 1){
				
				$("#activo_file_"+id).transition({
					animation: 'browse',
					onComplete: () => {
						$("#activo_file_"+id).remove();

					}
					
				});
			}
			
			if(type == 2){
				
				$("#activo_image_"+id).transition({
					animation: 'browse right',
					onComplete: () => {
						$("#activo_image_"+id).remove();
					}
				});
				
			}
			
		}
		
	});
	
}

function DescargarArchivo(){
	
}

//--------------------------------------- Seccion Sobre gestion de archivos ---------------------------------------------------------//


function SubirArchivosTemporales(input, type, list){   // Recibe el input file y las filtraciones de archivo
	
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
		multiple: true,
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
				
				if(type == 1){	
					
					let imagen = '/svc/get-file/tmp-'+jsnFileName['file']+'.'+jsnFileName['extencion'];
					
					list.append('<div class="ui teal link fluid card cardimagen" id="'+e.files[0].uid+'"><div class="blurring dimmable image"><div class="ui inverted dimmer"><div class="content"><h4>'+jsnFileName['nombre']+'</h4><br><div class="center"><div class="ui icon buttons"><div class="ui green button" data-tooltip="Mirar el Archivo" data-variation="green" onclick="abrirImagen('+"'"+imagen+"'"+','+"'"+jsnFileName['nombre']+"'"+')"><i class="eye icon"></i></div><div class="ui red button" data-tooltip="Eliminar Archivo" data-variation="red" onclick="RemoverArchivoTemporal('+"'"+e.files[0].uid+"'"+","+"'"+jsnFileName['file']+"'"+","+"'"+id+"'"+',1)"><i class="trash icon"></i></div><div class="ui blue button" data-tooltip="Descargar Archivo" data-variation="blue" data-position="top right" onclick="DescargarArchivoTemporal('+"'"+jsnFileName['file']+"'"+","+"'"+id+"'"+')"><i class="arrow circle down icon"></i></div></div></div></div></div>'+
					'<img src="'+imagen+'"></div></div>');
						
					$('.cardimagen .image').dimmer({
						on: 'ontouchstart' in document.documentElement ? 'click' : 'hover'
					});
					
				}
				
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


function RemoverArchivoActivoHistorial(id, type){ // 1: file  |  2: image
	
	$.ajax({
		method: 'POST',
		url: '/helpdesk/wsg/procesos-listado-activos/eliminar-archivo-activo-historial',
		data: {_id: id, _type: type}
		
	}).done(function(jsn) {
		
		if(jsn.status == 2){
			
			$.toast({
				class: 'warning',
				showIcon: 'trash',
				message: jsn.file,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(type == 1){
				
				$("#activo_historial_file_"+id).transition({
					animation: 'browse',
					onComplete: () => {
						$("#activo_file_"+id).remove();

					}
					
				});
			}
			
			if(type == 2){
				
				$("#activo_historial_image_"+id).transition({
					animation: 'browse right',
					onComplete: () => {
						$("#activo_image_"+id).remove();
					}
				});
				
			}
			
		}
		
	});
	
}

</script>

<style>

	.modal {
		left: auto;
		right: auto;
	}
	
	.divider {
		background-color: transparent;
	}
</style>

