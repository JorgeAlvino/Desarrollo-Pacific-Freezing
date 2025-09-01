<div style="width: 100%; background: white; height: 100%;" id="ContenedorPrincipalVentas">

	<div class="ui stackable segment basic raised menu grid computer only" id="menuGeneral"  style="margin: 0;">
		<div class="item header active"><i class="laptop icon"></i> Modulo Ventas | Administrador</div>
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



<div class="ui fullscreen modal" id="modalRegistroContrato" style="max-height: 100%; height: 90%;">

	<div class="ui inverted dimmer">
		<div class="ui text loader">Cargando...</div>
	</div>
	
	<div class="scrolling content" style="scrollbar-gutter: stable; max-width: none; height: 100%; min-height: calc(100%); padding: 0;">
	
		<div class="ui  stackable pointing basic raised menu grid" id="menuRegistro" style="margin: 0;">
			<div class="item active" data-tab="RegistroContrato"><b>Registro Contrato</b> </div>
			<div class="item center green"><button onclick="modalLimpiarContrato();" class="ui mini button" data-tooltip="Limpiar y registrar nuevo contrato" data-position="bottom right" data-variation="grey tiny">Limpiar Campos</button></div>
			<div class="item right red" style="margin-left: unset !important;"><a class="ui mini button icon red" onclick="$('#modalRegistroContrato').modal('hide');" data-tooltip="Cerrar Modal" data-position="bottom right" data-variation="red tiny"><i class="close icon"></i></a></div>
		</div>
		
		<div class="ui horizontal equal width basic segments" style="width: 100%; height: calc(100% - 50px); min-height: calc(100% - 50px); margin: 0;" >
			 <div class="ui segment basic">
				<div class="ui bottom attached tab raised scrolling segment" data-tab="RegistroContrato" style="width: 100%; height: 100%; min-height: 100%;">
					
					<form class="ui form" id="formRegistroContratoPrincipal">

						<input type="hidden" name="ven_arc_id" data-validation="maxLength[50]" data-optional="true" placeholder="Identificador del Contrato...">
						
						<div class="ui fluid teal segment raised card">
							<div class="content">
								<div class="field">
									<input type="text" class="ui teal label align center" name="ven_arc_tipo" data-validation="is[Contrato]" value="Contrato" placeholder="Tipo Archivo" readonly>
								</div>
								<div class="two fields">
									<div class="required field">
										<label>Fecha Contrato</label>
										<div class="ui calendar" id="CalendarContratoRegistro">
											<div class="ui fluid input left icon">
												<i class="calendar icon"></i>
												<input type="text" name="ven_arc_fecha_archivo" data-validation="empty" placeholder="Fecha Contrato..." readonly>
											</div>
										</div>
									</div>
									<div class="required field">
										<label>Idioma Contrato</label>

										<div class="inline fields">

											<div class="field">
												<div class="ui slider checkbox">
													<input type="radio" id="CheckContratoEspañol" name="ven_arc_idioma" data-validation="" value="Español" tabindex="0">
													<label>Español (ES)</label>
												</div>
											</div>
											<div class="field">
												<div class="ui slider checkbox">
													<input type="radio" id="CheckContratoIngles" name="ven_arc_idioma" data-validation="" value="Ingles" tabindex="0">
													<label>Ingles (EN)</label>
												</div>
											</div>
										</div>
										
									</div>
								</div>
							</div>
						</div>
	
						<div class="ui fluid teal segment raised card">

							<div class="content">

								<h4 class="ui header">
									<i class="settings icon"></i>
									<div class="content">
										Vendedor
										<div class="sub header">Datos del Vendedor <em>(Buscador)</em></div>
									</div>
								</h4>
								
								<div class="required field">
									<label>Vendedor / Nombre</label>
									<div class="ui blue double search" id="searchContratoVendedor">
										<div class="ui icon input">
											<input class="prompt" type="text" name="ven_arc_vendedor_nombre" data-validation="empty, minLength[3]" placeholder="Vendedor / Nombre...">
											<i class="search icon"></i>
										</div>
										<div class="results"></div>
									</div>
								</div>
								<div class="two fields">
									<div class="required field">
										<label>Vendedor / Tipo Identificación</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_vendedor_tipo_identificacion" data-validation="empty" placeholder="Vendedor / Tipo Identificación...">
										</div>
									</div>
									<div class="required field">
										<label>Vendedor / Número Identificación</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_vendedor_numero_identificacion" data-validation="empty" placeholder="Vendedor / Número Identificación...">
										</div>
									</div>
								</div>

								<div class="two fields">
									<div class="required field">
										<label>Vendedor / Dirección</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_vendedor_direccion" data-validation="empty" placeholder="Vendedor / Dirección...">
										</div>
									</div>
									<div class="field">
										<label>Vendedor / Telefono</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_vendedor_telefono" data-validation="" data-optional="true" placeholder="Vendedor / Telefono...">
										</div>
									</div>
								</div>
								<div class="required field">
									<label>Vendedor / Correo</label>
									<div class="ui fluid input">
										<input type="text" name="ven_arc_vendedor_correo" data-validation="empty, email" placeholder="Vendedor / Correo...">
									</div>
								</div>
								<div class="two fields">
									<div class="field">
										<label>Vendedor / Segundo Contacto </label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_vendedor_segundo_contacto" data-validation="" data-optional="true" placeholder="Vendedor / Segundo Contacto...">
										</div>
									</div>
									<div class="field">
										<label>Vendedor / Segundo Correo</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_vendedor_segundo_correo" placeholder="Vendedor / Segundo Correo...">
										</div>
									</div>
								</div>
								<div class="two fields">
									<div class="field">
										<label>Vendedor / PO - UC</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_vendedor_po_uc" data-validation="maxLength[45]" data-optional="true" placeholder="Vendedor / PO - UC...">
										</div>
									</div>
									<div class="field">
										<label>Vendedor / Código Postal</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_vendedor_codigo_postal" data-validation="maxLength[45]" data-optional="true" placeholder="Vendedor / Código Postal...">
										</div>
									</div>
								</div>

							</div>
						</div>

						<div class="ui fluid teal segment raised card">
							<div class="content">
								
								<h4 class="ui header">
									<i class="settings icon"></i>
									<div class="content">
										Comprador
										<div class="sub header">Datos del Comprador <em>(Buscador)</em></div>
									</div>
								</h4>
								
								<div class="required field">
									<label>Comprador / Nombre</label>
									<div class="ui blue double search" id="searchContratoComprador">
										<div class="ui icon input">
											<input class="prompt" type="text" name="ven_arc_comprador_nombre" data-validation="empty, minLength[3]" placeholder="Comprador / Nombre...">
											<i class="search icon"></i>
										</div>
										<div class="results"></div>
									</div>
								</div>
								<div class="two fields">
									<div class="required field">
										<label>Comprador / Tipo Identificación</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_comprador_tipo_identificacion" data-validation="empty" placeholder="Comprador / Tipo Identificación...">
										</div>
									</div>
									<div class="required field">
										<label>Comprador / Número Identificación</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_comprador_numero_identificacion" data-validation="empty" placeholder="Comprador / Número Identificación...">
										</div>
									</div>
								</div>
								<div class="two fields">
									<div class="required field">
										<label>Comprador / Dirección</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_comprador_direccion" data-validation="empty" placeholder="Comprador / Dirección...">
										</div>
									</div>
									<div class="field">
										<label>Comprador / Telefono</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_comprador_telefono" data-validation="" data-optional="true" placeholder="Comprador / Telefono...">
										</div>
									</div>
								</div>
								<div class="two fields">
									<div class="required field">
										<label>Comprador / Contacto </label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_comprador_contacto" data-validation="empty" placeholder="Comprador / Contacto...">
										</div>
									</div>
									<div class="required field">
										<label>Comprador / Correo</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_comprador_correo" data-validation="empty" placeholder="Comprador / Correo...">
										</div>
									</div>
								</div>
								<div class="two fields">
									<div class="field">
										<label>Comprador / Segundo Contacto </label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_comprador_segundo_contacto" data-validation="" data-optional="true" placeholder="Comprador / Segundo Contacto...">
										</div>
									</div>
									<div class="field">
										<label>Comprador / Segundo Correo</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_comprador_segundo_correo"  placeholder="Comprador / Segundo Correo...">
										</div>
									</div>
								</div>
								<div class="two fields">
									<div class="field">
										<label>Comprador / PO - UC</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_comprador_po_uc" data-validation="maxLength[45]" data-optional="true" placeholder="Comprador / PO - UC...">
										</div>
									</div>
									<div class="field">
										<label>Comprador / Código Postal</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_comprador_codigo_postal" data-validation="maxLength[45]" data-optional="true" placeholder="Comprador / Código Postal...">
										</div>
									</div>
								</div>
								
							</div>
						</div>
						
						<div class="ui fluid teal segment raised">
							<div class="content">

								<h4 class="ui header">
									<i class="settings icon"></i>
									<div class="content">
										Detalles
										<div class="sub header">Datos de los detalles</div>
									</div>
								</h4>

								<div class="two fields">
									<div class="required field">
										<label>Número de Contrato <div class="ui mini basic circular icon red label" data-position="top left" data-tooltip="Dato generado por el sistema." data-variation="red mini"><i class="attention icon"></i></div></label>
										<div class="ui icon input">
											<input type="text" class="ui grey label" name="ven_arc_numero" data-validation="empty" value="Auto Generado" placeholder="Número Generado..." readonly>
											<i class="minus icon"></i>
										</div>
									</div>
									<div class="required field">
										<label>Número de Contenedor</label>
										<div class="ui input">
											<input type="text" name="ven_arc_contenedor" data-validation="empty" placeholder="Número Contenedor...">
										</div>
									</div>
								</div>

								<div class="field">
									<div class="ui checkbox">
										<input type="checkbox" name="ven_arc_inicial_vendedor">
										<label><span class="ui grey small text">Incluir la inicial del <b>Vendedor</b> en el Número del Contrato.</span></label>
									</div>
								</div>
								
								<div class="two fields">
									<div class="required field">
										<label>Puerto de Origen</label>
										<div class="ui blue double search" id="searchContratoOrigen">
											<div class="ui icon input">
												<input class="prompt" type="text" name="ven_arc_origen" data-validation="empty, minLength[3]" placeholder="Puerto de Origen...">
												<i class="search icon"></i>
											</div>
											<div class="results"></div>
										</div>
									</div>
									<div class="required field">
										<label>Puerto de Descarga</label>
										<div class="ui blue double search" id="searchContratoDescarga">
											<div class="ui icon input">
												<input class="prompt" type="text" name="ven_arc_descarga" data-validation="empty, minLength[3]" placeholder="Puerto de Descarga...">
												<i class="search icon"></i>
											</div>
											<div class="results"></div>
										</div>
									</div>
								</div>
								<div class="two fields">
									<div class="required field">
										<label>Última fecha de envío</label>
										<div class="ui calendar" id="CalendarContratoEnvio">
											<div class="ui fluid input left icon">
												<i class="calendar icon"></i>
												<input type="text" name="ven_arc_fecha_envio" data-validation="empty" placeholder="Fecha Envio..." readonly>
											</div>
										</div>
									</div>
									<div class="required field">
										<label>Condición de Embarque (INCOTERM)</label>
										<div class="ui blue double search" id="searchContratoIncoterm">
											<div class="ui icon input">
												<input class="prompt" type="text" name="ven_arc_terminos" data-validation="empty, minLength[1]" placeholder="Términos de envío (INCOTERM)...">
												<i class="search icon"></i>
											</div>
											<div class="results"></div>
										</div>
										
									</div>
								</div>

							</div>
						</div>
	
						<div class="field">
							<button class="ui fluid teal button icon"><i class="caret square down outline icon"></i> Agregar Datos</button>
						</div>

					</form>

					<div class="ui fluid violet segment raised card">
						<div class="ui active inverted dimmer">
							<h2 class="ui center aligned icon header">
								<i class="edit outline icon"></i>
								Complete la Primera parte del Contrato
							</h2>
						</div>
						<div class="content">

							<h4 class="ui header">
								<div class="ui grey top right attached label">
									<div class="ui inverted checkbox">
										<input type="checkbox" id="checkContratoMontoAprox" name="ven_arc_monto_aprox_ignore">
										<label>Ignorar Monto Aprox.</label>
									</div>
								</div>
								<i class="settings icon"></i>
								<div class="content">
									Productos
									<div class="sub header">Datos del producto <em>(Buscador)<em></div>
								</div>
							</h4>

							<form class="ui form" id="formRegistroContratoProducto">

								<input type="hidden" name="ven_arc_prod_id" data-validation="maxLength[50]" data-optional="true" placeholder="Identificador del Producto...">
								<input type="hidden" name="ven_arc_prod__ven_arc_id" data-validation="empty" placeholder="Identificador del Archivo...">

								<div class="two fields">
									<div class="required fourteen wide field">
										<select id="ListadoContratoProducto" class="ui tiny vertically fitted raised segment" name="ven_arc_prod__ven_prod_id" data-validation="empty" data-error="Seleccione Producto"></select>
									</div>
									<div class="two wide field">
										<label>Unificar</label>
										<div class="ui toggle checkbox">
											<input type="checkbox" id="" name="ven_arc_prod_unir" tabindex="0">
											<label></label>
										</div>
									</div>
								</div>

								<div class="two fields">
									<div class="field">
										<label>Titulo del Producto</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_prod_titulo" data-validation="empty" data-optional="true" placeholder="Titulo del Producto...">
										</div>
									</div>
									<div class="field">
										<label>Nombre Científico</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_prod_nombre" data-validation="empty" data-optional="true" placeholder="Nombre Científico...">
										</div>
									</div>
								</div>

								<div class="field">
									<label>Descripción</label>
									<textarea id="editorContratoProductoDescripcion" name="ven_arc_prod_descripcion" data-validation="empty" placeholder="Descripción del Producto..."></textarea>
								</div>

								<div class="three fields">
									<div class="field">
										<label>Unidad precio</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_prod_unidad_precio" data-validation="empty" placeholder="Unidad precio...">
										</div>
									</div>
									<div class="field">
										<label>Precio</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_prod_precio" data-validation="empty, decimal[0.1..999999999.9999]" placeholder="Precio...">
										</div>
									</div>
								</div>
								<div class="three fields">
									<div class="field">
										<label>Unidad Cantidad</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_prod_unidad_cantidad" data-validation="empty" placeholder="Unidad Cantidad...">
										</div>
									</div>
									<div class="field">
										<label>Cantidad</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_prod_cantidad" data-validation="decimal[0.0..999999999.9999]" data-optional="true" placeholder="Cantidad...">
										</div>
									</div>
									<div class="field">
										<label>Detalle</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_prod_detalle_cantidad" data-validation="maxLength[10]" data-optional="true" placeholder="Detalle...">
										</div>
									</div>
								</div>
								<div class="three fields">
									<div class="field">
										<label>Unidad Monto</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_prod_unidad_monto" data-validation="empty" placeholder="Unidad Monto...">
										</div>
									</div>
									<div class="field">
										<label>Monto</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_prod_monto" data-validation="empty, decimal[0.0..999999999.9999]" placeholder="Monto...">
										</div>
									</div>
								</div>

								<div class="field">
									<button class="ui fluid violet button icon"><i class="caret square down outline icon"></i> Agregar Producto</button>
								</div>

								<div class="field">

									<div id="ListadoContratoProductos" class=""></div>
									
								</div>

							</form>
						</div>
					</div>
					
					<div class="ui blurring fluid teal segment raised card">
						<div class="ui active inverted dimmer">
							<h2 class="ui center aligned icon header">
								<i class="edit outline icon"></i>
								Complete la Primera parte del Contrato
							</h2>
						</div>
						<div class="content">

							<h4 class="ui header">
								<i class="settings icon"></i>
								<div class="content">
									Condiciones de Pago
									<div class="sub header">Datos de las condiciones de pago</div>
								</div>
							</h4>

							<form class="ui form" id="formRegistroContratoCondiciones">

								<input type="hidden" name="ven_arc_id" data-validation="empty, maxLength[50]" placeholder="Identificador del Contrato...">
								
								<div class="field">
									<label>Detalle</label>
									<div class="ui blue double search" id="searchContratoDetalle">
										<div class="ui icon input">
											<input class="prompt" type="text" name="ven_arc_detalle" data-validation="empty, minLength[1]" placeholder="Detalle...">
											<i class="search icon"></i>
										</div>
										<div class="results"></div>
									</div>
								</div>
								<div class="field">
									<label>Nombre de Banco</label>
									<div class="ui blue double search" id="searchContratoNombreBanco">
										<div class="ui icon input">
											<input class="prompt" type="text" name="ven_arc_nombre_banco" data-validation="empty, minLength[3]" placeholder="Número de Banco...">
											<i class="search icon"></i>
										</div>
										<div class="results"></div>
									</div>
								</div>
								<div class="field">
									<label>Dirección de Banco</label>
									<div class="ui fluid input">
										<input type="text" name="ven_arc_direccion_banco" data-validation="empty" placeholder="Dirección de Banco...">
									</div>
								</div>
								<div class="field">
									<label>Código SWIFT</label>
									<div class="ui fluid input">
										<input type="text" name="ven_arc_codigo_swift" data-validation="empty" placeholder="Código SWIFT...">
									</div>
								</div>
								<div class="field">
									<label>Beneficiario</label>
									<div class="ui fluid input">
										<input type="text" name="ven_arc_nombre_cuenta" data-validation="empty" placeholder="Beneficiario...">
									</div>
								</div>
								<div class="field">
									<label>Número de Cuenta</label>
									<div class="ui fluid input">
										<input type="text" name="ven_arc_numero_cuenta" data-validation="empty" placeholder="Número de Cuenta...">
									</div>
								</div>
								
								<div class="field">
									<button class="ui fluid teal button icon"><i class="caret square down outline icon"></i> Agregar Datos</button>
								</div>

							</form>
						</div>
					</div>

					<div class="ui blurring fluid violet segment raised card">
						<div class="ui active inverted dimmer">
							<h2 class="ui center aligned icon header">
								<i class="edit outline icon"></i>
								Complete la Primera parte del Contrato
							</h2>
						</div>
						<div class="content">

							<h4 class="ui header">
								<i class="settings icon"></i>
								<div class="content">
									Documentos
									<div class="sub header">Datos de los documentos</div>
								</div>
							</h4>

							<form class="ui form" id="formRegistroContratoDocumento">

								<input type="hidden" name="ven_arc_doc_id" data-validation="maxLength[50]" data-optional="true" placeholder="Identificador del Documento...">
								<input type="hidden" name="ven_arc_doc__ven_arc_id" data-validation="empty" placeholder="Identificador del Contrato...">

								<div class="required field">
									<select id="ListadoDocumento" class="ui tiny vertically fitted raised segment" name="ven_arc_doc_descripcion" data-validation="empty" data-error="Seleccione Documento"></select>
								</div>

								<div class="field">

									<div id="ListadoContratoDocumento" class=""></div>
										
								</div>

							</form>

						</div>
					</div>

					<div class="ui blurring fluid teal segment raised card">
						<div class="ui active inverted dimmer">
							<h2 class="ui center aligned icon header">
								<i class="edit outline icon"></i>
								Complete la Primera parte del Contrato
							</h2>
						</div>
						<div class="content">

							<form class="ui form" id="formRegistroContratoInspeccion">
								<h4 class="ui header">
									<div class="ui grey top right attached label">
										<div class="ui inverted checkbox">
											<input type="checkbox" id="checkContratoInspeccion" name="ven_arc_inspeccion_ignore">
											<label>Ignorar</label>
										</div>
									</div>
									<i class="settings icon"></i>
									<div class="content">
										Inspección
										<div class="sub header">Datos de Inspección</div>
									</div>
								</h4>

								<input type="hidden" name="ven_arc_id" data-validation="empty" placeholder="Identificador del Contrato...">

								<div class="field">
									<label>Inspección</label>
									<div class="ui fluid input">
										<textarea name="ven_arc_inspeccion" data-validation="empty,maxLength[500]" placeholder="Inspección..."></textarea>
									</div>
								</div>
								<div class="field">
									<button class="ui fluid teal button icon"><i class="caret square down outline icon"></i> Agregar Datos</button>
								</div>

							</form>

						</div>
					</div>

					<div class="ui blurring fluid violet segment raised card">
						<div class="ui active inverted dimmer">
							<h2 class="ui center aligned icon header">
								<i class="edit outline icon"></i>
								Complete la Primera parte del Contrato
							</h2>
						</div>
						<div class="content">

							<h4 class="ui header">
								<i class="settings icon"></i>
								<div class="content">
									Condiciones Adicionales
									<div class="sub header">Datos de las Condiciones Adicionales</div>
								</div>
							</h4>

							<form class="ui form" id="formRegistroContratoCondicionAdicional">

								<input type="hidden" name="ven_arc_cond_adc_id" data-validation="maxLength[50]" data-optional="true" placeholder="Identificador de la Condicion...">
								<input type="hidden" name="ven_arc_cond_adc__ven_arc_id" data-validation="empty" placeholder="Identificador del Contrato...">

								<div class="required field">
									<select id="ListadoCondicionAdicional" class="ui tiny vertically fitted raised segment" name="ven_arc_cond_adc_descripcion" data-validation="empty" data-error="Seleccione Condición Adicional"></select>
								</div>
								
								<div class="field">

									<div id="ListadoContratoCondicionAdicional" class=""></div>
										
								</div>

							</form>

						</div>
					</div>

					<div class="ui blurring fluid violet segment raised card">
						<div class="ui active inverted dimmer">
							<h2 class="ui center aligned icon header">
								<i class="edit outline icon"></i>
								Complete la Primera parte del Contrato
							</h2>
						</div>
						<div class="content">

							<h4 class="ui header">
								<i class="settings icon"></i>
								<div class="content">
									Condiciones Especiales
									<div class="sub header">Datos de las Condiciones Especiales</div>
								</div>
							</h4>

							<form class="ui form" id="formRegistroContratoCondicionEspecial">

								<input type="hidden" name="ven_arc_cond_esp_id" data-validation="maxLength[50]" data-optional="true" placeholder="Identificador de la Condicion...">
								<input type="hidden" name="ven_arc_cond_esp__ven_arc_id" data-validation="empty" placeholder="Identificador del Contrato...">

								<!--<div class="field">
									<label>Buscador Condicion Especial</label>
									<div class="ui blue double search" id="searchContratoCondicionEspecial">
										<div class="ui icon input">
											<input class="prompt" type="text" name="" placeholder="Buscador Condicion Especial...">
											<i class="search icon"></i>
										</div>
										<div class="results"></div>
									</div>
								</div>

								<div class="field">
									<label>Condición Especial</label>
									<div class="ui fluid input">
									 	<textarea name="ven_arc_cond_esp_descripcion" data-validation="empty,maxLength[9999999]" placeholder="Condición Especial..."></textarea>
									</div>
								</div>
								<div class="field">
									<button class="ui fluid violet button icon"><i class="caret square down outline icon"></i> Agregar Condicion Especial</button>
								</div>-->
								<div class="required field">
									<select id="ListadoCondicionEspecial" class="ui tiny vertically fitted raised segment" name="ven_arc_cond_esp_descripcion" data-validation="empty" data-error="Seleccione Condición Especial"></select>
								</div>
								<div class="field">

									<div id="ListadoContratoCondicionEspecial" class=""></div>
										
								</div>

							</form>

						</div>
					</div>

				</div>
				
			 </div>
			 <div class="ui segment basic" style="height: 100%;">
			 	<div id="pdfViewerContrato">
					<div class="ui active inverted very light dimmer">
						<h2 class="ui center aligned icon header">
							<i class="file pdf outline icon"></i>
							Seleccione el idioma
						</h2>
					</div>
				</div>
			 </div>
		</div>
		
	</div>
</div>

<div class="ui fullscreen modal" id="modalRegistroProforma" style="max-height: 100%; height: 90%;">

	<div class="ui inverted dimmer">
		<div class="ui text loader">Cargando...</div>
	</div>
	
	<div class="scrolling content" style="scrollbar-gutter: stable; max-width: none; height: 100%; min-height: calc(100%); padding: 0;">
	
		<div class="ui  stackable pointing basic raised menu grid" id="menuRegistro" style="margin: 0;">
			<div class="item active" data-tab="RegistroProforma"><b>Registro Proforma</b> </div>
			<div class="item center green"><button onclick="modalLimpiarProforma();" class="ui mini button" data-tooltip="Limpiar y registrar nueva proforma" data-position="bottom right" data-variation="grey tiny">Limpiar Campos</button></div>
			<div class="item right red" style="margin-left: unset !important;"><a class="ui mini button icon red" onclick="$('#modalRegistroProforma').modal('hide');" data-tooltip="Cerrar Modal" data-position="bottom right" data-variation="red tiny"><i class="close icon"></i></a></div>
		</div>
		
		<div class="ui horizontal equal width basic segments" style="width: 100%; height: calc(100% - 50px); min-height: calc(100% - 50px); margin: 0;" >
			 <div class="ui segment basic" style="">
				<div class="ui bottom attached tab raised scrolling segment" data-tab="RegistroProforma" style="width: 100%; height: 100%; min-height: 100%;">
					
					<form class="ui form" id="formRegistroProformaPrincipal">

						<input type="hidden" name="ven_arc_id" data-validation="maxLength[50]" data-optional="true" placeholder="Identificador de la Proforma...">
						
						<div class="ui fluid teal segment raised card">
							<div class="content">
								<div class="field">
									<input type="text" class="ui teal label align center" name="ven_arc_tipo" data-validation="is[Proforma]" value="Proforma" placeholder="Tipo Archivo" readonly>
								</div>
								<div class="two fields">
									<div class="required field">
										<label>Fecha Proforma</label>
										<div class="ui calendar" id="CalendarProformaRegistro">
											<div class="ui fluid input left icon">
												<i class="calendar icon"></i>
												<input type="text" name="ven_arc_fecha_archivo" data-validation="empty" placeholder="Fecha Proforma..." readonly>
											</div>
										</div>
									</div>
									<div class="required field">
										<label>Idioma Proforma</label>

										<div class="inline fields">

											<div class="field">
												<div class="ui slider checkbox">
													<input type="radio" id="CheckProformaEspañol" name="ven_arc_idioma" data-validation="" value="Español" tabindex="0">
													<label>Español (ES)</label>
												</div>
											</div>
											<div class="field">
												<div class="ui slider checkbox">
													<input type="radio" id="CheckProformaIngles" name="ven_arc_idioma" data-validation="" value="Ingles" tabindex="0">
													<label>Ingles (EN)</label>
												</div>
											</div>
										</div>
										
									</div>
								</div>
							</div>
						</div>

						<div class="ui fluid teal segment raised card">
							<div class="content">
								
								<h4 class="ui header">
									<i class="settings icon"></i>
									<div class="content">
										Vendedor
										<div class="sub header">Datos del Vendedor <em>(Buscador)</em></div>
									</div>
								</h4>
								
								<div class="required field">
									<label>Vendedor / Nombre</label>
									<div class="ui blue double search" id="searchProformaVendedor">
										<div class="ui icon input">
											<input class="prompt" type="text" name="ven_arc_vendedor_nombre" data-validation="empty, minLength[3]" placeholder="Vendedor / Nombre...">
											<i class="search icon"></i>
										</div>
										<div class="results"></div>
									</div>
								</div>

								<div class="two fields">
									<div class="required field">
										<label>Vendedor / Tipo Identificación</label>
										<div class="ui blue double search">
											<div class="ui icon input">
												<input class="prompt" type="text" name="ven_arc_vendedor_tipo_identificacion" data-validation="empty, minLength[1]" placeholder="Tipo Identificación...">
												<i class="search icon"></i>
											</div>
											<div class="results"></div>
										</div>
									</div>
									<div class="required field">
										<label>Vendedor / Número Identificación</label>
										<div class="ui icon fluid input">
											<input type="text" name="ven_arc_vendedor_numero_identificacion" data-validation="empty" placeholder="Número Identificación...">
											<i class="caret left icon"></i>
										</div>
									</div>
								</div>
								
								<div class="two fields">
									<div class="required field">
										<label>Vendedor / Dirección</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_vendedor_direccion" data-validation="empty" placeholder="Vendedor / Dirección...">
										</div>
									</div>
									<div class="field">
										<label>Vendedor / Telefono</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_vendedor_telefono" data-validation="" data-optional="true" placeholder="Vendedor / Telefono...">
										</div>
									</div>
								</div>
								<div class="two fields">
									<div class="required field">
										<label>Vendedor / Contacto </label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_vendedor_contacto" data-validation="empty" placeholder="Vendedor / Contacto...">
										</div>
									</div>
									<div class="required field">
										<label>Vendedor / Correo</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_vendedor_correo" data-validation="empty, email" placeholder="Vendedor / Correo...">
										</div>
									</div>
								</div>
								<div class="two fields">
									<div class="field">
										<label>Vendedor / Segundo Contacto </label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_vendedor_segundo_contacto" data-validation="" data-optional="true" placeholder="Vendedor / Segundo Contacto...">
										</div>
									</div>
									<div class="field">
										<label>Vendedor / Segundo Correo</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_vendedor_segundo_correo" placeholder="Vendedor / Segundo Correo...">
										</div>
									</div>
								</div>
								<div class="two fields">
									<div class="field">
										<label>Vendedor / PO - UC</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_vendedor_po_uc" data-validation="maxLength[45]" data-optional="true" placeholder="Vendedor / PO - UC...">
										</div>
									</div>
									<div class="field">
										<label>Vendedor / Código Postal</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_vendedor_codigo_postal" data-validation="maxLength[45]" data-optional="true" placeholder="Vendedor / Código Postal...">
										</div>
									</div>
								</div>
								
							</div>
						</div>

						<div class="ui fluid teal segment raised card">
							<div class="content">
								
								<h4 class="ui header">
									<i class="settings icon"></i>
									<div class="content">
										Comprador
										<div class="sub header">Datos del Comprador <em>(Buscador)</em></div>
									</div>
								</h4>
								
								<div class="required field">
									<label>Comprador / Nombre</label>
									<div class="ui blue double search" id="searchProformaComprador">
										<div class="ui icon input">
											<input class="prompt" type="text" name="ven_arc_comprador_nombre" data-validation="empty, minLength[3]" placeholder="Comprador / Nombre...">
											<i class="search icon"></i>
										</div>
										<div class="results"></div>
									</div>
								</div>
								<div class="two fields">
									<div class="required field">
										<label>Comprador / Tipo Identificación</label>
										<div class="ui blue double search">
											<div class="ui icon input">
												<input class="prompt" type="text" name="ven_arc_comprador_tipo_identificacion" data-validation="empty, minLength[1]" placeholder="Tipo Identificación...">
												<i class="search icon"></i>
											</div>
											<div class="results"></div>
										</div>
									</div>
									<div class="required field">
										<label>Comprador / Número Identificación</label>
										<div class="ui icon fluid input">
											<input type="text" name="ven_arc_comprador_numero_identificacion" data-validation="empty" placeholder="Número Identificación...">
											<i class="caret left icon"></i>
										</div>
									</div>
								</div>
								
								<div class="two fields">
									<div class="required field">
										<label>Comprador / Dirección</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_comprador_direccion" data-validation="empty" placeholder="Comprador / Dirección...">
										</div>
									</div>
									<div class="field">
										<label>Comprador / Telefono</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_comprador_telefono" data-validation="" data-optional="true" placeholder="Comprador / Telefono...">
										</div>
									</div>
								</div>
								<div class="two fields">
									<div class="required field">
										<label>Comprador / Contacto </label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_comprador_contacto" data-validation="empty" placeholder="Comprador / Contacto...">
										</div>
									</div>
									<div class="required field">
										<label>Comprador / Correo</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_comprador_correo" data-validation="empty" placeholder="Comprador / Correo...">
										</div>
									</div>
								</div>
								<div class="two fields">
									<div class="field">
										<label>Comprador / Segundo Contacto </label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_comprador_segundo_contacto" data-validation="" data-optional="true" placeholder="Comprador / Segundo Contacto...">
										</div>
									</div>
									<div class="field">
										<label>Comprador / Segundo Correo</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_comprador_segundo_correo"  placeholder="Comprador / Segundo Correo...">
										</div>
									</div>
								</div>
								<div class="two fields">
									<div class="field">
										<label>Comprador / PO - UC</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_comprador_po_uc" data-validation="maxLength[45]" data-optional="true" placeholder="Comprador / PO - UC...">
										</div>
									</div>
									<div class="field">
										<label>Comprador / Código Postal</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_comprador_codigo_postal" data-validation="maxLength[45]" data-optional="true" placeholder="Comprador / Código Postal...">
										</div>
									</div>
								</div>
							</div>
						</div>
						
						<div class="ui fluid teal segment raised">
							<div class="content">

								<h4 class="ui header">
									<i class="settings icon"></i>
									<div class="content">
										Detalles
										<div class="sub header">Datos de los detalles</div>
									</div>
								</h4>
								
								<div class="two fields">
									<div class="required field">
										<label>Número de Proforma <div class="ui mini basic circular icon red label" data-position="top left" data-tooltip="Dato generado por el sistema." data-variation="red mini"><i class="attention icon"></i></div></label>
										<div class="ui icon input">
											<input type="text" class="ui grey label" name="ven_arc_numero" data-validation="empty" value="Auto Generado" placeholder="Número Generado..." readonly>
											<i class="minus icon"></i>
										</div>
									</div>
									<div class="required field">
										<label>Número de Contenedor</label>
										<div class="ui input">
											<input type="text" name="ven_arc_contenedor" data-validation="empty" placeholder="Número Contenedor...">
										</div>
									</div>
								</div>
								<div class="field">
									<div class="ui checkbox">
										<input type="checkbox" name="ven_arc_inicial_vendedor">
										<label><span class="ui grey small text">Incluir la inicial del <b>Vendedor</b> en el Número de Proforma.</span></label>
									</div>
								</div>
								
								<div class="two fields">
									<div class="required field">
										<label>Puerto de Origen</label>
										<div class="ui blue double search" id="searchProformaOrigen">
											<div class="ui icon input">
												<input class="prompt" type="text" name="ven_arc_origen" data-validation="empty, minLength[3]" placeholder="Puerto de Origen...">
												<i class="search icon"></i>
											</div>
											<div class="results"></div>
										</div>
									</div>
									<div class="required field">
										<label>Puerto de Descarga</label>
										<div class="ui blue double search" id="searchProformaDescarga">
											<div class="ui icon input">
												<input class="prompt" type="text" name="ven_arc_descarga" data-validation="empty, minLength[3]" placeholder="Puerto de Descarga...">
												<i class="search icon"></i>
											</div>
											<div class="results"></div>
										</div>
									</div>
								</div>
								<div class="two fields">
									<div class="required field">
										<label>Última fecha de envío</label>
										<div class="ui calendar" id="CalendarProformaEnvio">
											<div class="ui fluid input left icon">
												<i class="calendar icon"></i>
												<input type="text" name="ven_arc_fecha_envio" data-validation="empty" placeholder="Fecha Envio..." readonly>
											</div>
										</div>
									</div>
									<div class="required field">
										<label>Condición de Embarque (INCOTERM)</label>
										<div class="ui blue double search" id="searchProformaIncoterm">
											<div class="ui icon input">
												<input class="prompt" type="text" name="ven_arc_terminos" data-validation="empty, minLength[1]" placeholder="Términos de envío (INCOTERM)...">
												<i class="search icon"></i>
											</div>
											<div class="results"></div>
										</div>
									</div>
								</div>

							</div>
						</div>

						<div class="field">
							<button class="ui fluid teal button icon"><i class="caret square down outline icon"></i> Agregar Datos</button>
						</div>

					</form>

					<div class="ui fluid violet segment raised card">
						<div class="ui active inverted dimmer">
							<h2 class="ui center aligned icon header">
								<i class="edit outline icon"></i>
								Complete la Primera parte del Contrato
							</h2>
						</div>
						<div class="content">

							<h4 class="ui header">
								<div class="ui grey top right attached label">
									<div class="ui inverted checkbox">
										<input type="checkbox" id="checkProformaMontoAprox" name="ven_arc_monto_aprox_ignore">
										<label>Ignorar Monto Aprox.</label>
									</div>
								</div>
								<i class="settings icon"></i>
								<div class="content">
									Productos
									<div class="sub header">Datos del producto <em>(Buscador)<em></div>
								</div>
							</h4>

							<form class="ui form" id="formRegistroProformaProducto">

								<input type="hidden" name="ven_arc_prod_id" data-validation="maxLength[50]" data-optional="true" placeholder="Identificador del Producto...">
								<input type="hidden" name="ven_arc_prod__ven_arc_id" data-validation="empty" placeholder="Identificador del Archivo...">

								<div class="two fields">
									<div class="required fourteen wide field">
										<select id="ListadoProformaProducto" class="ui tiny vertically fitted raised segment" name="ven_arc_prod__ven_prod_id" data-validation="empty" data-error="Seleccione Producto"></select>
									</div>
									<div class="two wide field">
										<label>Unificar</label>
										<div class="ui toggle checkbox">
											<input type="checkbox" id="" name="ven_arc_prod_unir" tabindex="0">
											<label></label>
										</div>
									</div>
								</div>
								
								<div class="two fields">
									<div class="field">
										<label>Titulo del Producto</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_prod_titulo" data-validation="empty" data-optional="true" placeholder="Titulo del Producto...">
										</div>
									</div>
									<div class="field">
										<label>Nombre Científico</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_prod_nombre" data-validation="empty" data-optional="true" placeholder="Nombre Científico...">
										</div>
									</div>
								</div>

								<div class="field">
									<label>Descripción</label>
									<textarea id="editorProformaProductoDescripcion" name="ven_arc_prod_descripcion" data-validation="empty" placeholder="Descripción del Producto..."></textarea>
								</div>

								<div class="three fields">
									<div class="field">
										<label>Unidad precio</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_prod_unidad_precio" data-validation="empty" placeholder="Unidad precio...">
										</div>
									</div>
									<div class="field">
										<label>Precio</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_prod_precio" data-validation="empty, decimal[0.1..999999999.9999]" placeholder="Precio...">
										</div>
									</div>
								</div>
								<div class="three fields">
									<div class="field">
										<label>Unidad Cantidad</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_prod_unidad_cantidad" data-validation="empty" placeholder="Unidad Cantidad...">
										</div>
									</div>
									<div class="field">
										<label>Cantidad</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_prod_cantidad" data-validation="decimal[0.0..999999999.9999]" data-optional="true" placeholder="Cantidad...">
										</div>
									</div>
									<div class="field">
										<label>Detalle</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_prod_detalle_cantidad" data-validation="maxLength[10]" data-optional="true" placeholder="Detalle...">
										</div>
									</div>
								</div>
								<div class="three fields">
									<div class="field">
										<label>Unidad Monto</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_prod_unidad_monto" data-validation="empty" placeholder="Unidad Monto...">
										</div>
									</div>
									<div class="field">
										<label>Monto</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_prod_monto" data-validation="empty, decimal[0.0..999999999.9999]" placeholder="Monto...">
										</div>
									</div>
								</div>

								<div class="field">
									<button class="ui fluid violet button icon"><i class="caret square down outline icon"></i> Agregar Producto</button>
								</div>

								<div class="field">

									<div id="ListadoProformaProductos" class=""></div>
									
								</div>

							</form>
						</div>
					</div>
					
					<div class="ui blurring fluid teal segment raised card">
						<div class="ui active inverted dimmer">
							<h2 class="ui center aligned icon header">
								<i class="edit outline icon"></i>
								Complete la Primera parte del Contrato
							</h2>
						</div>
						<div class="content">

							<h4 class="ui header">
								<i class="settings icon"></i>
								<div class="content">
									Condiciones de Pago
									<div class="sub header">Datos de las condiciones de pago</div>
								</div>
							</h4>

							<form class="ui form" id="formRegistroProformaCondiciones">

								<input type="hidden" name="ven_arc_id" data-validation="empty, maxLength[50]" placeholder="Identificador de la Proforma...">
								
								<div class="field">
									<label>Detalle</label>
									<div class="ui blue double search" id="searchProformaDetalle">
										<div class="ui icon input">
											<input class="prompt" type="text" name="ven_arc_detalle" data-validation="empty, minLength[1]" placeholder="Detalle...">
											<i class="search icon"></i>
										</div>
										<div class="results"></div>
									</div>
								</div>
								<div class="field">
									<label>Nombre de Banco</label>
									<div class="ui blue double search" id="searchProformaNombreBanco">
										<div class="ui icon input">
											<input class="prompt" type="text" name="ven_arc_nombre_banco" data-validation="empty, minLength[3]" placeholder="Número de Banco...">
											<i class="search icon"></i>
										</div>
										<div class="results"></div>
									</div>
								</div>
								<div class="field">
									<label>Dirección de Banco</label>
									<div class="ui fluid input">
										<input type="text" name="ven_arc_direccion_banco" data-validation="empty" placeholder="Dirección de Banco...">
									</div>
								</div>
								<div class="field">
									<label>Código SWIFT</label>
									<div class="ui fluid input">
										<input type="text" name="ven_arc_codigo_swift" data-validation="empty" placeholder="Código SWIFT...">
									</div>
								</div>
								<div class="field">
									<label>Beneficiario</label>
									<div class="ui fluid input">
										<input type="text" name="ven_arc_nombre_cuenta" data-validation="empty" placeholder="Beneficiario...">
									</div>
								</div>
								<div class="field">
									<label>Número de Cuenta</label>
									<div class="ui fluid input">
										<input type="text" name="ven_arc_numero_cuenta" data-validation="empty" placeholder="Número de Cuenta...">
									</div>
								</div>
								
								<div class="field">
									<button class="ui fluid teal button icon"><i class="caret square down outline icon"></i> Agregar Datos</button>
								</div>

							</form>
						</div>
					</div>

					<div class="ui blurring fluid violet segment raised card">
						<div class="ui active inverted dimmer">
							<h2 class="ui center aligned icon header">
								<i class="edit outline icon"></i>
								Complete la Primera parte del Contrato
							</h2>
						</div>
						<div class="content">

							<h4 class="ui header">
								<i class="settings icon"></i>
								<div class="content">
									Documentos
									<div class="sub header">Datos de los documentos</div>
								</div>
							</h4>

							<form class="ui form" id="formRegistroProformaDocumento">

								<input type="hidden" name="ven_arc_doc_id" data-validation="maxLength[50]" data-optional="true" placeholder="Identificador del Contrato...">
								<input type="hidden" name="ven_arc_doc__ven_arc_id" data-validation="empty" placeholder="Identificador del Documento...">

								<div class="required field">
									<select id="ListadoDocumento" class="ui tiny vertically fitted raised segment" name="ven_arc_doc_descripcion" data-validation="empty" data-error="Seleccione Documento"></select>
								</div>

								<div class="field">

									<div id="ListadoProformaDocumento" class=""></div>
										
								</div>

							</form>

						</div>
					</div>

					<div class="ui blurring fluid violet segment raised card">
						<div class="ui active inverted dimmer">
							<h2 class="ui center aligned icon header">
								<i class="edit outline icon"></i>
								Complete la Primera parte del Contrato
							</h2>
						</div>
						<div class="content">

							<h4 class="ui header">
								<i class="settings icon"></i>
								<div class="content">
									Condiciones Adicionales
									<div class="sub header">Datos de las Condiciones Adicionales</div>
								</div>
							</h4>

							<form class="ui form" id="formRegistroProformaCondicionAdicional">

								<input type="hidden" name="ven_arc_cond_adc_id" data-validation="maxLength[50]" data-optional="true" placeholder="Identificador de la Condicion...">
								<input type="hidden" name="ven_arc_cond_adc__ven_arc_id" data-validation="empty" placeholder="Identificador del Contrato...">

								<div class="required field">
									<select id="ListadoCondicionAdicional" class="ui tiny vertically fitted raised segment" name="ven_arc_cond_adc_descripcion" data-validation="empty" data-error="Seleccione Condición Adicional"></select>
								</div>

								<div class="field">
									<div id="ListadoProformaCondicionAdicional" class=""></div>
								</div>

							</form>

						</div>
					</div>

				</div>
				
			 </div>
			 <div class="ui segment basic" style="height: 100%;">
			 	<div id="pdfViewerProforma">
					<div class="ui active inverted very light dimmer">
						<h2 class="ui center aligned icon header">
							<i class="file pdf outline icon"></i>
							Seleccione el idioma
						</h2>
					</div>
				</div>
			 </div>
		</div>
		
	</div>
</div>

<div class="ui fullscreen modal" id="modalRegistroHarina" style="max-height: 100%; height: 90%;">

	<div class="ui inverted dimmer">
		<div class="ui text loader">Cargando...</div>
	</div>
	
	<div class="scrolling content" style="scrollbar-gutter: stable; max-width: none; height: 100%; min-height: calc(100%); padding: 0;">
	
		<div class="ui  stackable pointing basic raised menu grid" id="menuRegistro" style="margin: 0;">
			<div class="item active" data-tab="RegistroHarina"><b>Registro Contrato Harina</b> </div>
			<div class="item center green"><button onclick="modalLimpiarHarina();" class="ui mini button" data-tooltip="Limpiar y registrar nuevo Contrato de Harina" data-position="bottom right" data-variation="grey tiny">Limpiar Campos</button></div>
			<div class="item right red" style="margin-left: unset !important;"><a class="ui mini button icon red" onclick="$('#modalRegistroHarina').modal('hide');" data-tooltip="Cerrar Modal" data-position="bottom right" data-variation="red tiny"><i class="close icon"></i></a></div>
		</div>
		
		<div class="ui horizontal equal width basic segments" style="width: 100%; height: calc(100% - 50px); min-height: calc(100% - 50px); margin: 0;" >
			 <div class="ui segment basic" style="">
				<div class="ui bottom attached tab raised scrolling segment" data-tab="RegistroHarina" style="width: 100%; height: 100%; min-height: 100%;">
					
					<form class="ui form" id="formRegistroHarinaPrincipal">

						<input type="hidden" name="ven_arc_id" data-validation="maxLength[50]" data-optional="true" placeholder="Identificador del Contrato de Harina...">
						
						<div class="ui fluid teal segment raised card">
							<div class="content">
								<div class="field">
									<input type="text" class="ui teal label align center" name="ven_arc_tipo" data-validation="is[Harina]" value="Harina" placeholder="Tipo Archivo" readonly>
								</div>
								<div class="two fields">
									<div class="required field">
										<label>Fecha Contrato Harina</label>
										<div class="ui calendar" id="CalendarHarinaRegistro">
											<div class="ui fluid input left icon">
												<i class="calendar icon"></i>
												<input type="text" name="ven_arc_fecha_archivo" data-validation="empty" placeholder="Fecha Contrato Harina..." readonly>
											</div>
										</div>
									</div>
									<div class="required field">
										<label>Idioma Contrato Harina</label>

										<div class="inline fields">

											<div class="field">
												<div class="ui slider checkbox">
													<input type="radio" id="CheckHarinaEspañol" name="ven_arc_idioma" data-validation="" value="Español" tabindex="0">
													<label>Español (ES)</label>
												</div>
											</div>
											<div class="field">
												<div class="ui slider checkbox">
													<input type="radio" id="CheckHarinaIngles" name="ven_arc_idioma" data-validation="" value="Ingles" tabindex="0">
													<label>Ingles (EN)</label>
												</div>
											</div>
										</div>
										
									</div>
								</div>
								<div class="two fields">
									<div class="required field">
										<label>Titulo Contrato Harina</label>

										<div class="inline fields">

											<div class="field">
												<div class="ui slider checkbox">
													<input type="radio" id="CheckHarinaFishMeal" name="ven_arc_titulo" data-validation="" value="Fish" tabindex="0">
													<label>Fish Meal</label>
												</div>
											</div>
											<div class="field">
												<div class="ui slider checkbox">
													<input type="radio" id="CheckHarinaSquidMeal" name="ven_arc_titulo" data-validation="" value="Squid" tabindex="0">
													<label>Squid Meal</label>
												</div>
											</div>
										</div>
										
									</div>
								</div>
							</div>
						</div>

						<div class="ui fluid teal segment raised card">
							<div class="content">
								
								<h4 class="ui header">
									<i class="settings icon"></i>
									<div class="content">
										Vendedor
										<div class="sub header">Datos del Vendedor <em>(Buscador)</em></div>
									</div>
								</h4>
								
								<div class="required field">
									<label>Vendedor / Nombre</label>
									<div class="ui blue double search" id="searchHarinaVendedor">
										<div class="ui icon input">
											<input class="prompt" type="text" name="ven_arc_vendedor_nombre" data-validation="empty, minLength[3]" placeholder="Vendedor / Nombre...">
											<i class="search icon"></i>
										</div>
										<div class="results"></div>
									</div>
								</div>

								<div class="two fields">
									<div class="required field">
										<label>Vendedor / Tipo Identificación</label>
										<div class="ui blue double search">
											<div class="ui icon input">
												<input class="prompt" type="text" name="ven_arc_vendedor_tipo_identificacion" data-validation="empty, minLength[1]" placeholder="Tipo Identificación...">
												<i class="search icon"></i>
											</div>
											<div class="results"></div>
										</div>
									</div>
									<div class="required field">
										<label>Vendedor / Número Identificación</label>
										<div class="ui icon fluid input">
											<input type="text" name="ven_arc_vendedor_numero_identificacion" data-validation="empty" placeholder="Número Identificación...">
											<i class="caret left icon"></i>
										</div>
									</div>
								</div>
								
								<div class="two fields">
									<div class="required field">
										<label>Vendedor / Dirección</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_vendedor_direccion" data-validation="empty" placeholder="Vendedor / Dirección...">
										</div>
									</div>
									<div class="field">
										<label>Vendedor / Telefono</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_vendedor_telefono" data-validation="" data-optional="true" placeholder="Vendedor / Telefono...">
										</div>
									</div>
								</div>
								<div class="two fields">
									<div class="required field">
										<label>Vendedor / Contacto </label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_vendedor_contacto" data-validation="empty" placeholder="Vendedor / Contacto...">
										</div>
									</div>
									<div class="required field">
										<label>Vendedor / Correo</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_vendedor_correo" data-validation="empty, email" placeholder="Vendedor / Correo...">
										</div>
									</div>
								</div>
								<div class="two fields">
									<div class="field">
										<label>Vendedor / Segundo Contacto </label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_vendedor_segundo_contacto" data-validation="" data-optional="true" placeholder="Vendedor / Segundo Contacto...">
										</div>
									</div>
									<div class="field">
										<label>Vendedor / Segundo Correo</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_vendedor_segundo_correo" placeholder="Vendedor / Segundo Correo...">
										</div>
									</div>
								</div>
								<div class="two fields">
								<div class="field">
									<label>Vendedor / PO - UC</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_vendedor_po_uc" data-validation="maxLength[45]" data-optional="true" placeholder="Vendedor / PO - UC...">
										</div>
									</div>
									<div class="field">
										<label>Vendedor / Código Postal</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_vendedor_codigo_postal" data-validation="maxLength[45]" data-optional="true" placeholder="Vendedor / Código Postal...">
										</div>
									</div>
								</div>
								
							</div>
						</div>

						<div class="ui fluid teal segment raised card">
							<div class="content">
								
								<h4 class="ui header">
									<i class="settings icon"></i>
									<div class="content">
										Comprador
										<div class="sub header">Datos del Comprador <em>(Buscador)</em></div>
									</div>
								</h4>
								
								<div class="required field">
									<label>Comprador / Nombre</label>
									<div class="ui blue double search" id="searchHarinaComprador">
										<div class="ui icon input">
											<input class="prompt" type="text" name="ven_arc_comprador_nombre" data-validation="empty, minLength[3]" placeholder="Comprador / Nombre...">
											<i class="search icon"></i>
										</div>
										<div class="results"></div>
									</div>
								</div>
								<div class="two fields">
									<div class="required field">
										<label>Comprador / Tipo Identificación</label>
										<div class="ui blue double search">
											<div class="ui icon input">
												<input class="prompt" type="text" name="ven_arc_comprador_tipo_identificacion" data-validation="empty, minLength[1]" placeholder="Tipo Identificación...">
												<i class="search icon"></i>
											</div>
											<div class="results"></div>
										</div>
									</div>
									<div class="required field">
										<label>Comprador / Número Identificación</label>
										<div class="ui icon fluid input">
											<input type="text" name="ven_arc_comprador_numero_identificacion" data-validation="empty" placeholder="Número Identificación...">
											<i class="caret left icon"></i>
										</div>
									</div>
								</div>
								
								<div class="two fields">
									<div class="required field">
										<label>Comprador / Dirección</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_comprador_direccion" data-validation="empty" placeholder="Comprador / Dirección...">
										</div>
									</div>
									<div class="field">
										<label>Comprador / Telefono</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_comprador_telefono" data-validation="" data-optional="true" placeholder="Comprador / Telefono...">
										</div>
									</div>
								</div>
								<div class="two fields">
									<div class="required field">
										<label>Comprador / Contacto </label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_comprador_contacto" data-validation="empty" placeholder="Comprador / Contacto...">
										</div>
									</div>
									<div class="required field">
										<label>Comprador / Correo</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_comprador_correo" data-validation="empty" placeholder="Comprador / Correo...">
										</div>
									</div>
								</div>
								<div class="two fields">
									<div class="field">
										<label>Comprador / Segundo Contacto </label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_comprador_segundo_contacto" data-validation="" data-optional="true" placeholder="Comprador / Segundo Contacto...">
										</div>
									</div>
									<div class="field">
										<label>Comprador / Segundo Correo</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_comprador_segundo_correo"  placeholder="Comprador / Segundo Correo...">
										</div>
									</div>
								</div>
								<div class="two fields">
									<div class="field">
										<label>Comprador / PO - UC</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_comprador_po_uc" data-validation="maxLength[45]" data-optional="true" placeholder="Comprador / PO - UC...">
										</div>
									</div>
									<div class="field">
										<label>Comprador / Código Postal</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_comprador_codigo_postal" data-validation="maxLength[45]" data-optional="true" placeholder="Comprador / Código Postal...">
										</div>
									</div>
								</div>
							</div>
						</div>
						
						<div class="ui fluid teal segment raised">
							<div class="content">

								<h4 class="ui header">
									<i class="settings icon"></i>
									<div class="content">
										Detalles
										<div class="sub header">Datos de los detalles</div>
									</div>
								</h4>
								
								<div class="two fields">
									<div class="required field">
										<label>Número del Contrato de Harina <div class="ui mini basic circular icon red label" data-position="top left" data-tooltip="Dato generado por el sistema." data-variation="red mini"><i class="attention icon"></i></div></label>
										<div class="ui icon input">
											<input type="text" class="ui grey label" name="ven_arc_numero" data-validation="empty" value="Auto Generado" placeholder="Número Generado..." readonly>
											<i class="minus icon"></i>
										</div>
									</div>
									<div class="required field">
										<label>Número de Contenedor</label>
										<div class="ui input">
											<input type="text" name="ven_arc_contenedor" data-validation="empty" placeholder="Número Contenedor...">
										</div>
									</div>
								</div>
								<div class="field">
									<div class="ui checkbox">
										<input type="checkbox" name="ven_arc_inicial_vendedor">
										<label><span class="ui grey small text">Incluir la inicial del <b>Vendedor</b> en el Número del Contrato de Harina.</span></label>
									</div>
								</div>
								
								<div class="two fields">
									<div class="required field">
										<label>Puerto de Origen</label>
										<div class="ui blue double search" id="searchHarinaOrigen">
											<div class="ui icon input">
												<input class="prompt" type="text" name="ven_arc_origen" data-validation="empty, minLength[3]" placeholder="Puerto de Origen...">
												<i class="search icon"></i>
											</div>
											<div class="results"></div>
										</div>
									</div>
									<div class="required field">
										<label>Puerto de Descarga</label>
										<div class="ui blue double search" id="searchHarinaDescarga">
											<div class="ui icon input">
												<input class="prompt" type="text" name="ven_arc_descarga" data-validation="empty, minLength[3]" placeholder="Puerto de Descarga...">
												<i class="search icon"></i>
											</div>
											<div class="results"></div>
										</div>
									</div>
								</div>
								<div class="two fields">
									<div class="required field">
										<label>Última fecha de envío</label>
										<div class="ui calendar" id="CalendarHarinaEnvio">
											<div class="ui fluid input left icon">
												<i class="calendar icon"></i>
												<input type="text" name="ven_arc_fecha_envio" data-validation="empty" placeholder="Fecha Envio..." readonly>
											</div>
										</div>
									</div>
									<div class="required field">
										<label>Condición de Embarque (INCOTERM)</label>
										<div class="ui blue double search" id="searchHarinaIncoterm">
											<div class="ui icon input">
												<input class="prompt" type="text" name="ven_arc_terminos" data-validation="empty, minLength[1]" placeholder="Términos de envío (INCOTERM)...">
												<i class="search icon"></i>
											</div>
											<div class="results"></div>
										</div>
									</div>
								</div>

							</div>
						</div>

						<div class="field">
							<button class="ui fluid teal button icon"><i class="caret square down outline icon"></i> Agregar Datos</button>
						</div>

					</form>

					<div class="ui fluid violet segment raised card">
						<div class="ui active inverted dimmer">
							<h2 class="ui center aligned icon header">
								<i class="edit outline icon"></i>
								Complete la Primera parte del Contrato
							</h2>
						</div>
						<div class="content">

							<h4 class="ui header">
								<div class="ui grey top right attached label">
									<div class="ui inverted checkbox">
										<input type="checkbox" id="checkHarinaMontoAprox" name="ven_arc_monto_aprox_ignore">
										<label>Ignorar Monto Aprox.</label>
									</div>
								</div>
								<i class="settings icon"></i>
								<div class="content">
									Productos
									<div class="sub header">Datos del producto <em>(Buscador)<em></div>
								</div>
							</h4>

							<form class="ui form" id="formRegistroHarinaProducto">

								<input type="hidden" name="ven_arc_prod_id" data-validation="maxLength[50]" data-optional="true" placeholder="Identificador del Producto...">
								<input type="hidden" name="ven_arc_prod__ven_arc_id" data-validation="empty" placeholder="Identificador del Archivo...">

								<div class="two fields">
									<div class="required fourteen wide field">
										<select id="ListadoHarinaProducto" class="ui tiny vertically fitted raised segment" name="ven_arc_prod__ven_prod_id" data-validation="empty" data-error="Seleccione Producto"></select>
									</div>
									<div class="two wide field">
										<label>Unificar</label>
										<div class="ui toggle checkbox">
											<input type="checkbox" id="" name="ven_arc_prod_unir" tabindex="0">
											<label></label>
										</div>
									</div>
								</div>
								
								<div class="two fields">
									<div class="field">
										<label>Titulo del Producto</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_prod_titulo" data-validation="empty" data-optional="true" placeholder="Titulo del Producto...">
										</div>
									</div>
									<div class="field">
										<label>Nombre Científico</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_prod_nombre" data-validation="empty" data-optional="true" placeholder="Nombre Científico...">
										</div>
									</div>
								</div>

								<div class="required field">
									<label>Descripción del Producto</label>
									<textarea id="editorHarinaProductoDescripcion" name="ven_arc_prod_descripcion" data-validation="empty" placeholder="Descripción del Producto..."></textarea>
								</div>
								<div class="field">
									<label>Ruma</label>
									<div class="ui fluid input">
										<input type="text" name="ven_arc_prod_ruma" data-validation="maxLength[200]" data-optional="true" placeholder="Ruma...">
									</div>
								</div>
								<div class="ui divider"></div>

								<div class="three fields">
									<div class="field">
										<label>Unidad precio</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_prod_unidad_precio" data-validation="empty" placeholder="Unidad precio...">
										</div>
									</div>
									<div class="field">
										<label>Precio</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_prod_precio" data-validation="empty, decimal[0.1..999999999.9999]" placeholder="Precio...">
										</div>
									</div>
								</div>
								<div class="three fields">
									<div class="field">
										<label>Unidad Cantidad</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_prod_unidad_cantidad" data-validation="empty" placeholder="Unidad Cantidad...">
										</div>
									</div>
									<div class="field">
										<label>Cantidad</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_prod_cantidad" data-validation="decimal[0.0..999999999.9999]" data-optional="true" placeholder="Cantidad...">
										</div>
									</div>
									<div class="field">
										<label>Detalle</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_prod_detalle_cantidad" data-validation="maxLength[10]" data-optional="true" placeholder="Detalle...">
										</div>
									</div>
								</div>
								<div class="three fields">
									<div class="field">
										<label>Unidad Monto</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_prod_unidad_monto" data-validation="empty" placeholder="Unidad Monto...">
										</div>
									</div>
									<div class="field">
										<label>Monto</label>
										<div class="ui fluid input">
											<input type="text" name="ven_arc_prod_monto" data-validation="empty, decimal[0.0..999999999.9999]" placeholder="Monto...">
										</div>
									</div>
								</div>

								<div class="field">
									<button class="ui fluid violet button icon"><i class="caret square down outline icon"></i> Agregar Producto</button>
								</div>

								<div class="field">

									<div id="ListadoHarinaProductos" class=""></div>
									
								</div>

							</form>
						</div>
					</div>

					<div class="ui blurring fluid teal segment raised card">
						<div class="ui active inverted dimmer">
							<h2 class="ui center aligned icon header">
								<i class="edit outline icon"></i>
								Complete la Primera parte del Contrato
							</h2>
						</div>
						<div class="content">

							<h4 class="ui header">
								<div class="ui grey top right attached label">
									<div class="ui inverted checkbox">
										<input type="checkbox" id="checkHarinaDireccionRecojo" name="ven_arc_direccion_recojo_ignore">
										<label>Ignorar</label>
									</div>
								</div>
								<i class="settings icon"></i>
								<div class="content">
									Dirección Recojo
									<div class="sub header">Datos de Direccion Recojo</div>
								</div>
							</h4>
								
							<form class="ui form" id="formRegistroHarinaDireccionRecojo">

								<input type="hidden" name="ven_arc_id" data-validation="empty" placeholder="Identificador del Archivo...">

								<div class="required field">
									<select id="ListadoDireccion" class="ui tiny vertically fitted raised segment" name="ven_arc__ven_dir_id" data-validation="empty" data-error="Seleccione Dirección"></select>
								</div>

							</form>

						</div>
					</div>

					<div class="ui blurring fluid teal segment raised card">
						<div class="ui active inverted dimmer">
							<h2 class="ui center aligned icon header">
								<i class="edit outline icon"></i>
								Complete la Primera parte del Contrato
							</h2>
						</div>
						<div class="content">
							
							<h4 class="ui header">
								<div class="ui grey top right attached label">
									<div class="ui inverted checkbox">
										<input type="checkbox" id="checkHarinaEmpaque" name="ven_arc_empaque_ignore">
										<label>Ignorar</label>
									</div>
								</div>
								<i class="settings icon"></i>
								<div class="content">
									Empaque
									<div class="sub header">Datos de Empaque</div>
								</div>
							</h4>

							<form class="ui form" id="formRegistroHarinaEmpaque">

								<input type="hidden" name="ven_arc_id" data-validation="empty" placeholder="Identificador del Archivo...">

								<div class="required field">
									<select id="ListadoEmpaque" class="ui tiny vertically fitted raised segment" name="ven_arc__ven_epq_id" data-validation="empty" data-error="Seleccione Empaque"></select>
								</div>

							</form>

						</div>
					</div>

					<div class="ui blurring fluid teal segment raised card">
						<div class="ui active inverted dimmer">
							<h2 class="ui center aligned icon header">
								<i class="edit outline icon"></i>
								Complete la Primera parte del Contrato
							</h2>
						</div>
						<div class="content">

							<form class="ui form" id="formRegistroHarinaCalidadPeso">
								<h4 class="ui header">
									<div class="ui grey top right attached label">
										<div class="ui inverted checkbox">
											<input type="checkbox" id="checkHarinaCalidadPeso" name="ven_arc_calidad_peso_ignore">
											<label>Ignorar</label>
										</div>
									</div>
									<i class="settings icon"></i>
									<div class="content">
										Calidad y Peso
										<div class="sub header">Datos de Calidad y Peso</div>
									</div>
								</h4>

								<input type="hidden" name="ven_arc_id" data-validation="empty" placeholder="Identificador del Archivo...">

								<div class="field">
									<label>Calidad y Peso</label>
									<div class="ui fluid input">
										<textarea name="ven_arc_calidad_peso" data-validation="empty,maxLength[500]" placeholder="Calidad y Peso..."></textarea>
									</div>
								</div>
								<div class="field">
									<button class="ui fluid teal button icon"><i class="caret square down outline icon"></i> Agregar Datos</button>
								</div>

							</form>

						</div>
					</div>
					
					<div class="ui blurring fluid teal segment raised card">
						<div class="ui active inverted dimmer">
							<h2 class="ui center aligned icon header">
								<i class="edit outline icon"></i>
								Complete la Primera parte del Contrato
							</h2>
						</div>
						<div class="content">

							<h4 class="ui header">
								<i class="settings icon"></i>
								<div class="content">
									Condiciones de Pago
									<div class="sub header">Datos de las condiciones de pago</div>
								</div>
							</h4>

							<form class="ui form" id="formRegistroHarinaCondiciones">

								<input type="hidden" name="ven_arc_id" data-validation="empty, maxLength[50]" placeholder="Identificador de la Proforma...">
								
								<div class="field">
									<label>Detalle</label>
									<div class="ui blue double search" id="searchHarinaDetalle">
										<div class="ui icon input">
											<input class="prompt" type="text" name="ven_arc_detalle" data-validation="empty, minLength[1]" placeholder="Detalle...">
											<i class="search icon"></i>
										</div>
										<div class="results"></div>
									</div>
								</div>
								<div class="field">
									<label>Nombre de Banco</label>
									<div class="ui blue double search" id="searchHarinaNombreBanco">
										<div class="ui icon input">
											<input class="prompt" type="text" name="ven_arc_nombre_banco" data-validation="empty, minLength[3]" placeholder="Número de Banco...">
											<i class="search icon"></i>
										</div>
										<div class="results"></div>
									</div>
								</div>
								<div class="field">
									<label>Dirección de Banco</label>
									<div class="ui fluid input">
										<input type="text" name="ven_arc_direccion_banco" data-validation="empty" placeholder="Dirección de Banco...">
									</div>
								</div>
								<div class="field">
									<label>Código SWIFT</label>
									<div class="ui fluid input">
										<input type="text" name="ven_arc_codigo_swift" data-validation="empty" placeholder="Código SWIFT...">
									</div>
								</div>
								<div class="field">
									<label>Beneficiario</label>
									<div class="ui fluid input">
										<input type="text" name="ven_arc_nombre_cuenta" data-validation="empty" placeholder="Beneficiario...">
									</div>
								</div>
								<div class="field">
									<label>Número de Cuenta</label>
									<div class="ui fluid input">
										<input type="text" name="ven_arc_numero_cuenta" data-validation="empty" placeholder="Número de Cuenta...">
									</div>
								</div>

								<div class="ui divider"></div>

								<div class="field">
									<label>Observación (**)</label>
									<div class="ui fluid input">
										<input type="text" name="ven_arc_pago_observacion" data-validation="" data-optional="true" placeholder="Observación (**)...">
									</div>
								</div>
								
								<div class="field">
									<button class="ui fluid teal button icon"><i class="caret square down outline icon"></i> Agregar Datos</button>
								</div>

							</form>
						</div>
					</div>

					<div class="ui blurring fluid violet segment raised card">
						<div class="ui active inverted dimmer">
							<h2 class="ui center aligned icon header">
								<i class="edit outline icon"></i>
								Complete la Primera parte del Contrato
							</h2>
						</div>
						<div class="content">

							<h4 class="ui header">
								<i class="settings icon"></i>
								<div class="content">
									Documentos
									<div class="sub header">Datos de los documentos</div>
								</div>
							</h4>

							<form class="ui form" id="formRegistroHarinaDocumento">

								<input type="hidden" name="ven_arc_doc_id" data-validation="maxLength[50]" data-optional="true" placeholder="Identificador del Documento...">
								<input type="hidden" name="ven_arc_doc__ven_arc_id" data-validation="empty" placeholder="Identificador del Archivo...">

								<div class="required field">
									<select id="ListadoDocumento" class="ui tiny vertically fitted raised segment" name="ven_arc_doc_descripcion" data-validation="empty" data-error="Seleccione Documento"></select>
								</div>

								<div class="field">

									<div id="ListadoHarinaDocumento" class=""></div>
										
								</div>

							</form>

						</div>
					</div>

					<div class="ui blurring fluid teal segment raised card">
						<div class="ui active inverted dimmer">
							<h2 class="ui center aligned icon header">
								<i class="edit outline icon"></i>
								Complete la Primera parte del Contrato
							</h2>
						</div>
						<div class="content">

							<form class="ui form" id="formRegistroHarinaDocumentoObservacion">
								<h4 class="ui header">
									<div class="ui grey top right attached label">
										<div class="ui inverted checkbox">
											<input type="checkbox" id="checkHarinaDocumentoObservacion" name="ven_arc_documento_observacion_ignore">
											<label>Ignorar</label>
										</div>
									</div>
									<i class="settings icon"></i>
									<div class="content">
										Documentos Observación
										<div class="sub header">Datos de Documentos Observación</div>
									</div>
								</h4>

								<input type="hidden" name="ven_arc_id" data-validation="empty" placeholder="Identificador del Archivo...">

								<div class="field">
									<label>Documento Observación</label>
									<div class="ui fluid input">
										<textarea name="ven_arc_documento_observacion" data-validation="empty,maxLength[500]" placeholder="Empaque..."></textarea>
									</div>
								</div>
								<div class="field">
									<button class="ui fluid teal button icon"><i class="caret square down outline icon"></i> Agregar Datos</button>
								</div>

							</form>

						</div>
					</div>

					<div class="ui blurring fluid violet segment raised card">
						<div class="ui active inverted dimmer">
							<h2 class="ui center aligned icon header">
								<i class="edit outline icon"></i>
								Complete la Primera parte del Contrato
							</h2>
						</div>
						<div class="content">

							<h4 class="ui header">
								<i class="settings icon"></i>
								<div class="content">
									Condiciones Adicionales
									<div class="sub header">Datos de las Condiciones Adicionales</div>
								</div>
							</h4>

							<form class="ui form" id="formRegistroHarinaCondicionAdicional">

								<input type="hidden" name="ven_arc_cond_adc_id" data-validation="maxLength[50]" data-optional="true" placeholder="Identificador de la Condicion...">
								<input type="hidden" name="ven_arc_cond_adc__ven_arc_id" data-validation="empty" placeholder="Identificador del Archivo...">

								<div class="required field">
									<select id="ListadoCondicionAdicional" class="ui tiny vertically fitted raised segment" name="ven_arc_cond_adc_descripcion" data-validation="empty" data-error="Seleccione Condición Adicional"></select>
								</div>

								<div class="field">
									<div id="ListadoHarinaCondicionAdicional" class=""></div>
								</div>

							</form>

						</div>
					</div>

				</div>
				
			 </div>
			 <div class="ui segment basic" style="height: 100%;">
			 	<div id="pdfViewerHarina">
					<div class="ui active inverted very light dimmer">
						<h2 class="ui center aligned icon header">
							<i class="file pdf outline icon"></i>
							Seleccione el idioma
						</h2>
					</div>
				</div>
			 </div>
		</div>
		
	</div>
</div>

<div class="ui fullscreen modal" id="modalRegistroOrdenProduccion" style="max-height: 100%; height: 90%;">

	<div class="ui inverted dimmer">
		<div class="ui text loader">Cargando...</div>
	</div>
	
	<div class="scrolling content" style="scrollbar-gutter: stable; max-width: none; height: 100%; min-height: calc(100%); padding: 0;">
	
		<div class="ui  stackable pointing basic raised menu grid" id="menuRegistro" style="margin: 0;">
			<div class="item active" data-tab="RegistroOrdenProduccion"><b>Registro Orden Producción</b> </div>
			<div class="item center green"><button onclick="modalLimpiarOrdenProduccion();" class="ui mini button" data-tooltip="Limpiar y registrar nueva orden de produccion" data-position="bottom right" data-variation="grey tiny">Limpiar Campos</button></div>
			<div class="item right red" style="margin-left: unset !important;"><a class="ui mini button icon red" onclick="$('#modalRegistroOrdenProduccion').modal('hide');" data-tooltip="Cerrar Modal" data-position="bottom right" data-variation="red tiny"><i class="close icon"></i></a></div>
		</div>
		
		<div class="ui horizontal equal width basic segments" style="width: 100%; height: calc(100% - 50px); min-height: calc(100% - 50px); margin: 0;" >
			 <div class="ui segment basic" style="">
				<div class="ui bottom attached tab raised scrolling segment" data-tab="RegistroOrdenProduccion" style="width: 100%; height: 100%; min-height: 100%;">
					
					<form class="ui form" id="formRegistroOrdenProduccionPrincipal">

						<input type="hidden" name="ven_ord_prod_id" data-validation="maxLength[50]" data-optional="true" placeholder="Identificador del Archivo...">
						
						<div class="ui fluid teal segment raised">
							
							<!--<div class="two fields">
								<div class="field">
									<label>Número Contrato/Proforma</label>
									<div class="ui blue  very short double search" id="searchOrdenProduccionNumero">
										<div class="ui icon input">
											<input class="prompt" type="text" placeholder="Buscar Número...">
											<i class="search icon"></i>
										</div>
										<div class="results"></div>
									</div>
								</div>
								<div class="field">
									<label>Idioma Orden Producción</label>
									<div class="inline fields right aligned">
										<div class="field">
											<div class="ui slider checkbox">
												<input type="radio" id="CheckOrdenProduccionEspañol" name="ven_ord_prod_idioma" data-validation="checked" value="Español" tabindex="0">
												<label>Español (ES)</label>
											</div>
										</div>
										<div class="field">
											<div class="ui slider checkbox">
												<input type="radio" id="CheckOrdenProduccionIngles" name="ven_ord_prod_idioma" data-validation="checked" value="Ingles" tabindex="0">
												<label>Ingles (EN)</label>
											</div>
										</div>
									</div>
								</div>
							</div>
							-->
							<div class="required field">
								<select id="ListadoOrdenProduccionArchivo" class="ui tiny vertically fitted raised segment" name="ven_ord_prod__ven_arc_id" data-validation="empty" data-error="Seleccione Archivo"></select>
							</div>
						</div>
						


						<div class="ui fluid teal segment raised card">
							<div class="content">
								
								<h4 class="ui header">
									<i class="settings icon"></i>
									<div class="content">
										Detalles
										<div class="sub header">Datos de los Detalles </div>
									</div>
								</h4>

								<div class="field">
									<label>Fecha</label>
									<div class="ui calendar" id="CalendarOrdenProduccionRegistro">
										<div class="ui fluid input left icon">
											<i class="calendar icon"></i>
											<input type="text" name="ven_ord_prod_fecha" data-validation="empty" placeholder="Fecha Registro..." readonly>
										</div>
									</div>
								</div>
								<div class="field"></div>
								<div class="two fields">
									<div class="field">
										<label>Cliente</label>
										<div class="ui fluid input">
											<input type="text" name="ven_ord_prod_cliente" data-validation="empty, maxLength[200]" placeholder="Cliente...">
										</div>
									</div>
									<div class="field">
										<label>Cliente Identificacion</label>
										<div class="ui fluid input">
											<input type="text" name="ven_ord_prod_cliente_identificacion" data-validation="empty, maxLength[50]" placeholder="Cliente Identificación...">
										</div>
									</div>
								</div>

								<div class="two fields">
									<div class="field">
										<label>Productor</label>
										<div class="ui fluid input">
											<input type="text" name="ven_ord_prod_productor" data-validation="empty, maxLength[200]" placeholder="Productor...">
										</div>
									</div>
									<div class="field">
										<label>Productor Identificacion</label>
										<div class="ui fluid input">
											<input type="text" name="ven_ord_prod_productor_identificacion" data-validation="empty, maxLength[50]" placeholder="Productor Identificación...">
										</div>
									</div>
								</div>
								
								<div class="field">
									<label>Embarcador</label>
									<div class="ui fluid input">
										<input type="text" name="ven_ord_prod_embarcador" data-validation="empty, maxLength[200]" placeholder="Embarcador...">
									</div>
								</div>
								<div class="two fields">
									<div class="field">
										<label>Destino</label>
										<div class="ui fluid input">
											<input type="text" name="ven_ord_prod_destino" data-validation="empty, maxLength[200]" placeholder="Destino...">
										</div>
									</div>
									<div class="field">
										<label>Puerto Embarque</label>
										<div class="ui fluid input">
											<input type="text" name="ven_ord_prod_puerto_embarque" data-validation="empty, maxLength[200]" placeholder="Puerto Embarque...">
										</div>
									</div>
								</div>

								<div class="field">
									<label>Fecha Embarque</label>
									<div class="ui calendar" id="CalendarOrdenProduccionEmbarque">
										<div class="ui fluid input left icon">
											<i class="calendar icon"></i>
											<input type="text" name="ven_ord_prod_fecha_embarque" data-validation="empty" placeholder="Fecha Embarque..." readonly>
										</div>
									</div>
								</div>
								<div class="field">
								</div>

								<div class="field">
									<button class="ui fluid teal button icon"><i class="plus square outline icon"></i> Generar Orden de Producción</button>
								</div>
							
							</div>
						</div>
					</form>

					<div class="ui blurring fluid violet segment raised card">
						<div class="ui active inverted dimmer">
							<h2 class="ui center aligned icon header">
								<i class="edit outline icon"></i>
								Complete la Primera parte de la Orden de Producción
							</h2>
						</div>
						<div class="content">

							<h4 class="ui header">
								<i class="settings icon"></i>
								<div class="content">
									Responsables
									<div class="sub header">Datos de Responsable</div>
								</div>
							</h4>

							<form class="ui form" id="formRegistroOrdenProduccionResponsable">

								<input type="hidden" name="ven_ord_prod_resp_id" data-validation="maxLength[50]" data-optional="true" placeholder="Identificador del comentario...">
								<input type="hidden" name="ven_ord_prod_resp__ven_ord_prod_id" data-validation="empty" placeholder="Identificador de la orden de producción...">

								<div class="field">
									<label>Buscador Responsable</label>
									<div class="ui blue  very short double search" id="searchOrdenProduccionResponsable">
										<div class="ui icon input">
											<input class="prompt" type="text" placeholder="Buscar Responsable...">
											<i class="search icon"></i>
										</div>
										<div class="results"></div>
									</div>
								</div>

								<div class="field">
									<label>Descripción</label>
									<div class="ui fluid input">
										<input type="text" name="ven_ord_prod_resp_descripcion" data-validation="empty, maxLength[200]" data-optional="true" placeholder="Detalle...">
									</div>
								</div>
								<div class="field">
									<button class="ui fluid violet button icon"><i class="caret square down outline icon"></i> Agregar Responsable</button>
								</div>
								<div class="field">

									<div id="ListadoOrdenProduccionResponsable" class=""></div>
										
								</div>

							</form>

						</div>
					</div>

					<div class="ui fluid violet segment raised card">
						<div class="ui active inverted dimmer">
							<h2 class="ui center aligned icon header">
								<i class="edit outline icon"></i>
								Complete la primera parte de la Orden de Producción
							</h2>
						</div>
						<div class="content">

							<h4 class="ui header">
								<i class="settings icon"></i>
								<div class="content">
									Productos
									<div class="sub header">Datos del producto <em>(Buscador)<em></div>
								</div>
							</h4>

							<form class="ui form" id="formRegistroOrdenProduccionProducto">

								<input type="hidden" name="ven_ord_prod_prodc_id" data-validation="maxLength[50]" data-optional="true" placeholder="Identificador del Producto...">
								<input type="hidden" name="ven_ord_prod_prodc__ven_ord_prod_id" data-validation="empty" placeholder="Identificador de la orden de produccion...">
								<input type="hidden" name="ven_ord_prod_prodc__ven_prod_id" data-validation="empty" placeholder="Identificador del producto...">

								<div class="two fields">
									<div class="required fourteen wide field">
										<select id="ListadoOrdenProduccionProducto" class="ui tiny vertically fitted raised segment" name="ven_ord_prod_prodc__ven_arc_prod_id" data-validation="empty" data-error="Seleccione Producto"></select>
									</div>
									<div class="two wide field">
										<label>Unificar</label>
										<div class="ui toggle checkbox">
											<input type="checkbox" id="" name="ven_ord_prod_prodc_unir" tabindex="0">
											<label></label>
										</div>
									</div>
								</div>
								
								<div class="two fields">
									<div class="required field">
										<label>Titulo del Producto</label>
										<div class="ui fluid input">
											<input type="text" name="ven_ord_prod_prodc_titulo" data-validation="empty, minLength[3]" data-optional="true" placeholder="Titulo del Producto...">
										</div>
									</div>
									<div class="field">
										<label>Código del Producto</label>
										<div class="ui fluid input">
											<input type="text" name="ven_ord_prod_prodc_unidad" data-validation="maxLength[45]" data-optional="true" placeholder="Código del Producto...">
										</div>
									</div>
								</div>
								<div class="field">
									<label>Descripción del Producto</label>
									<textarea id="editorOrdenProduccionProductoDescripcion" name="ven_ord_prod_prodc_descripcion" data-validation="empty" placeholder="Descripción del Producto..."></textarea>
								</div>
								<div class="three fields">
									<div class="required field">
										<label>Unidad Cantidad</label>
										<div class="ui fluid input">
											<input type="text" name="ven_ord_prod_prodc_unidad_cantidad" data-validation="empty" placeholder="Unidad Cantidad...">
										</div>
									</div>
									<div class="required field">
										<label>Cantidad</label>
										<div class="ui fluid input">
											<input type="text" name="ven_ord_prod_prodc_cantidad" data-validation="empty, decimal[0.1..999999999.9999]" placeholder="Cantidad...">
										</div>
									</div>
									<div class="field">
										<label>Detalle</label>
										<div class="ui fluid input">
											<input type="text" name="ven_ord_prod_prodc_detalle_cantidad" data-validation="maxLength[10]" data-optional="true" placeholder="Detalle...">
										</div>
									</div>
								</div>
								
								<div class="field">
									<button class="ui fluid violet button icon"><i class="caret square down outline icon"></i> Agregar Producto</button>
								</div>

								<div class="field">

									<div id="ListadoOrdenProduccionProductos" class=""></div>
										
								</div>

							</form>
						</div>
					</div>
			
					<div class="ui blurring fluid violet segment raised card">
						<div class="ui active inverted dimmer">
							<h2 class="ui center aligned icon header">
								<i class="edit outline icon"></i>
								Complete la Primera parte de la Orden de Producción
							</h2>
						</div>
						<div class="content">

							<h4 class="ui header">
								<i class="settings icon"></i>
								<div class="content">
									Indicaciones
									<div class="sub header">Datos de las Indicaciones</div>
								</div>
							</h4>

							<form class="ui form" id="formRegistroOrdenProduccionIndicacion">

								<input type="hidden" name="ven_ord_prod_ind_id" data-validation="maxLength[50]" data-optional="true" placeholder="Identificador de la indicacion...">
								<input type="hidden" name="ven_ord_prod_ind__ven_ord_prod_id" data-validation="empty" placeholder="Identificador de la orden de producción...">

								<!--<div class="field">
									<label>Buscador Indicacion</label>
									<div class="ui blue  very short double search" id="searchOrdenProduccionIndicacion">
										<div class="ui icon input">
											<input class="prompt" type="text" placeholder="Buscar Indicacion...">
											<i class="search icon"></i>
										</div>
										<div class="results"></div>
									</div>
								</div>

								<div class="field">
									<label>Descripción</label>
									<textarea id="editorOrdenProduccionIndicacionDescripcion" name="ven_ord_prod_ind_descripcion" data-validation="empty" placeholder="Descripción del Comentario..."></textarea>
								</div>
								<div class="field">
									<button class="ui fluid violet button icon"><i class="caret square down outline icon"></i> Agregar Indicacion</button>
								</div>-->
								<div class="required field">
									<select id="ListadoIndicacion" class="ui tiny vertically fitted raised segment" name="ven_ord_prod_ind__ven_ind_id" data-validation="empty" data-error="Descripción de la Indicación..."></select>
								</div>
								<div class="field">

									<div id="ListadoOrdenProduccionIndicacion" class=""></div>
										
								</div>

							</form>

						</div>
					</div>

					<div class="ui blurring fluid violet segment raised card">
						<div class="ui active inverted dimmer">
							<h2 class="ui center aligned icon header">
								<i class="edit outline icon"></i>
								Complete la Primera parte de la Orden de Producción
							</h2>
						</div>
						<div class="content">

							<h4 class="ui header">
								<i class="settings icon"></i>
								<div class="content">
									Comentarios
									<div class="sub header">Datos de los Comentarios</div>
								</div>
							</h4>

							<form class="ui form" id="formRegistroOrdenProduccionComentario">

								<input type="hidden" name="ven_ord_prod_com_id" data-validation="maxLength[50]" data-optional="true" placeholder="Identificador del comentario...">
								<input type="hidden" name="ven_ord_prod_com__ven_ord_prod_id" data-validation="empty" placeholder="Identificador de la orden de producción...">

								<!--<div class="field">
									<label>Buscador Comentario</label>
									<div class="ui blue  very short double search" id="searchOrdenProduccionComentario">
										<div class="ui icon input">
											<input class="prompt" type="text" placeholder="Buscar Comentario...">
											<i class="search icon"></i>
										</div>
										<div class="results"></div>
									</div>
								</div>

								<div class="field">
									<label>Comentario</label>
									<textarea id="editorOrdenProduccionComentarioDescripcion" name="ven_ord_prod_com_descripcion" data-validation="empty" placeholder="Descripción del Comentario..."></textarea>
								</div>
								<div class="field">
									<button class="ui fluid violet button icon"><i class="caret square down outline icon"></i> Agregar Comentario</button>
								</div>-->
								<div class="required field">
									<select id="ListadoComentario" class="ui tiny vertically fitted raised segment" name="ven_ord_prod_com__ven_com_id" data-validation="empty" data-error="Descripción del Comentario..."></select>
								</div>
								<div class="field">

									<div id="ListadoOrdenProduccionComentario" class=""></div>
										
								</div>

							</form>

						</div>
					</div>

				</div>
				
			 </div>
			 <div class="ui segment basic" style="height: 100%;">
			 	<div id="pdfViewerOrdenProducción">
					<div class="ui inverted very light dimmer">
						<h2 class="ui center aligned icon header">
							<i class="file pdf outline icon"></i>
							Seleccione el idioma
						</h2>
					</div>
				</div>
			 </div>
		</div>
		
	</div>
</div>


<!-- --------------Modales para Registros----------------  -->

<div class="ui large modal" id="modalRegistroCuenta" style="max-height: 100%;">
	<i class="close icon"></i>
	<div class="ui inverted dimmer">
		<div class="ui text loader">Cargando...</div>
	</div>
	<div class="scrolling content" style="scrollbar-gutter: stable; max-width: none; padding-top: 0;">

		<div class="ui stackable secondary pointing basic raised menu grid" id="menuRegistro" >
			<div class="item teal center" data-tab="RegistroCuenta">
				<h4 class="ui teal header">
					<i class="save icon"></i>
					<div class="content">
						Registro Cuenta
					</div>
				</h4>
			</div>
		</div>

		<div class="ui bottom attached tab basic raised segment" data-tab="RegistroCuenta" style="width: 100%; height: calc(100%);">

			<h5 class="ui dividing header">Datos de Banco</h5>

			<form class="ui form" id="formRegistroCuenta">
			
				<input type="hidden" name="ven_cuent_id" placeholder="Id..." data-optional="true" data-validation="maxLength[10]">
				
				<div class="two fields">
					<div class="required field">
						<label>Nombre - Banco</label>
						<div class="ui icon fluid input">
							<input type="text" name="ven_cuent_banco_nombre" data-validation="empty, maxLength[250]" placeholder="Nombre - Banco..." >
							<i class="caret right icon"></i>
						</div>
					</div>
					<div class="required field">
						<label>Dirección - Banco</label>
						<div class="ui icon fluid input">
							<input type="text" name="ven_cuent_banco_direccion" data-validation="empty, maxLength[250]" placeholder="Dirección - Banco...">
							<i class="caret right icon"></i>
						</div>
					</div>
				</div>

				<div class="two fields">
					<div class="field">
						<label>Ciudad - Banco</label>
						<div class="ui icon fluid input">
							<input type="text" name="ven_cuent_banco_ciudad" data-validation="maxLength[50]" data-optional="true"  placeholder="Ciudad - Banco..." >
							<i class="caret right icon"></i>
						</div>
					</div>
					<div class="field">
						<label>Codigo Postal - Banco</label>
						<div class="ui icon fluid input">
							<input type="text" name="ven_cuent_banco_codigo_postal" data-validation="maxLength[50]" data-optional="true" placeholder="Codigo Postal - Banco...">
							<i class="caret right icon"></i>
						</div>
					</div>
				</div>

				<div class="two fields">
					<div class="required field">
						<label>Pais - Banco</label>
						<div class="ui icon fluid input">
							<input type="text" name="ven_cuent_banco_pais" data-validation="empty, maxLength[50]" placeholder="Pais - Banco..." >
							<i class="caret right icon"></i>
						</div>
					</div>
					<div class="required field">
					</div>
				</div>

				<div class="two fields">
					<div class="required field">
						<label>Code Swift - Banco</label>
						<div class="ui icon fluid input">
							<input type="text" name="ven_cuent_code_swift" data-validation="empty, maxLength[20]" placeholder="Code Swift - Banco...">
							<i class="caret right icon"></i>
						</div>
					</div>
					<div class="field">
						<label>Telefono - Banco</label>
						<div class="ui icon fluid input">
							<input type="text" name="ven_cuent_banco_telefono" data-validation="maxLength[25]" data-optional="true" placeholder="Telefono - Banco..." >
							<i class="caret right icon"></i>
						</div>
					</div>
				</div>

				<h5 class="ui dividing header">Datos de Cuenta</h5>
				
				<div class="required field">
					<label>Beneficiario - Cuenta</label>
					<div class="ui blue  very short double search" id="searchEmpresa">
						<div class="ui icon input">
							<input class="prompt" name="ven_cuent_nombre" type="text" data-validation="empty, minLength[3],  maxLength[200]" placeholder="Buscar Empresa...">
							<i class="search icon"></i>
						</div>
						<div class="results"></div>
					</div>
				</div>

				<div class="field"></div>

				<div class="required field">
					<label>Número - Cuenta</label>
					<div class="ui icon fluid input">
						<input type="text" name="ven_cuent_numero" data-validation="empty, maxLength[50]" placeholder="Número - Cuenta...">
						<i class="caret right icon"></i>
					</div>
				</div>
			
			</form>

		</div>

	</div>
	<div class="actions">
		<div class="right actions">
			<div class="ui green ok button">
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

<div class="ui large modal" id="modalRegistroEmpresa" style="max-height: 100%;">
	<i class="close icon"></i>
	<div class="ui inverted dimmer">
		<div class="ui text loader">Cargando...</div>
	</div>
	<div class="scrolling content" style="scrollbar-gutter: stable; max-width: none; padding-top: 0;">

		<div class="ui stackable secondary pointing basic raised menu grid" id="menuRegistro" >
			<div class="item teal center" data-tab="RegistroEmpresa">
				<h4 class="ui teal header">
					<i class="save icon"></i>
					<div class="content">
						Registro Empresa
					</div>
				</h4>
			</div>
		</div>

		<div class="ui bottom attached tab basic raised segment" data-tab="RegistroEmpresa" style="width: 100%; height: calc(100%);">
		
			<form class="ui form" id="formRegistroEmpresa">
				
				<input type="hidden" name="ven_emp_id" placeholder="Id..." data-optional="true" data-validation="maxLength[50]">

				<div class="required field">
					<label>Nombre</label>
					<div class="ui icon fluid input">
						<input type="text" name="ven_emp_nombre" placeholder="Nombre..." data-validation="empty, maxLength[200]">
						<i class="caret left icon"></i>
					</div>
				</div>
	
				<div class="two fields">
					<div class="required field">
						<label>Tipo Identificación</label>
						<div class="ui blue double search" id="searchEmpresaTipoIdentificacion">
							<div class="ui icon input">
								<input class="prompt" type="text" name="ven_emp_tipo_identificacion" data-validation="empty, minLength[1]" placeholder="Tipo Identificación...">
								<i class="search icon"></i>
							</div>
							<div class="results"></div>
						</div>
					</div>
					<div class="required field">
						<label>Número Identificación</label>
						<div class="ui icon fluid input">
							<input type="text" name="ven_emp_numero_identificacion" data-validation="empty" placeholder="Número Identificación...">
							<i class="caret left icon"></i>
						</div>
					</div>
				</div>

				<div class="ui divider"></div>
				<div class="two fields">
					<div class="required field">
						<label>Dirección</label>
						<div class="ui icon fluid input">
							<input type="text" name="ven_emp_direccion" data-validation="empty, maxLength[200]" placeholder="Dirección...">
							<i class="caret left icon"></i>
						</div>
					</div>
					<div class="required field">
						<label>Código Postal</label>
						<div class="ui icon fluid input">
							<input type="text" name="ven_emp_codigo_postal" data-validation="maxLength[9]" data-optional="true" placeholder="Código Postal...">
							<i class="caret left icon"></i>
						</div>
					</div>
				</div>
				
				<div class="two fields">
					<div class="required field">
						<label>Departamento</label>
						<div class="ui icon fluid input">
							<input type="text" name="ven_emp_departamento" data-validation="empty,  maxLength[50]" placeholder="Departamento...">
							<i class="caret left icon"></i>
						</div>
					</div>
					<div class="required field">
						<label>Distrito</label>
						<div class="ui icon fluid input">
							<input type="text" name="ven_emp_distrito" data-validation="maxLength[50]" data-optional="true" placeholder="Distrito...">
							<i class="caret left icon"></i>
						</div>
					</div>
				</div>
				<div class="two fields">
					<div class="required field">
						<label>Pais</label>
						<div class="ui icon fluid input">
							<input type="text" name="ven_emp_pais" data-validation="empty,  maxLength[50]" placeholder="Pais...">
							<i class="caret left icon"></i>
						</div>
					</div>
					<div class="field">
						<label>Telefono</label>
						<div class="ui icon fluid input">
							<input type="text" name="ven_emp_telefono" data-validation="maxLength[20]" data-optional="true" placeholder="Telefono...">
							<i class="caret left icon"></i>
						</div>
					</div>
				</div>
				<div class="two fields">
					<div class="required field">
						<label>Nombre Contacto</label>
						<div class="ui icon fluid input">
							<input type="text" name="ven_emp_contacto_nombre" data-validation="empty" placeholder="Nombre...">
							<i class="caret left icon"></i>
						</div>
					</div>
					<div class="required field">
						<label>Correo Contacto</label>
						<div class="ui icon fluid input">
							<input type="email" name="ven_emp_contacto_correo" data-validation="empty, email" placeholder="Correo...">
							<i class="caret left icon"></i>
						</div>
					</div>
				</div>
				<div class="ui mini horizontal divider">Segundo contacto | Opcional</div>
				<div class="two fields">
					<div class="field">
						<label>Segundo Nombre Contacto</label>
						<div class="ui icon fluid input">
							<input type="text" name="ven_emp_contacto_nombre_segundo" data-validation="" data-optional="true" placeholder="Segundo Nombre...">
							<i class="caret left icon"></i>
						</div>
					</div>
					<div class="field">
						<label>Segundo Correo Contacto</label>
						<div class="ui icon fluid input">
							<input type="email" name="ven_emp_contacto_correo_segundo"  placeholder="Segundo Correo...">
							<i class="caret left icon"></i>
						</div>
					</div>
				</div>
				
			</form>

			<h5 class="ui dividing header">Imagenes</h5>

			<div class="ui fluid teal segment raised">
			
				<h4 class="ui header">
					<i class="file signature icon"></i>
					<div class="content">
						Firma Empresa
					</div>
				</h4>

				<div class="content">
					<form class="ui form" id="formRegistroEmpresaFirmaImagen">

						<input type="hidden" name="ven_emp_firm_img__ven_emp_id" data-validation="empty, maxLength[10]" placeholder="Identificador de la Empresa...">

						<div class="field">

							<div class="ui fluid labeled button" tabindex="0">
								<label for="NI_fileImageFirmaEmpresa"class="ui fluid basic teal icon button">
									<i class="file signature icon"></i>
									Subir Firma
								</label>
								<button class="ui icon green left label">
									<i class="save icon"></i>
								</button>
							</div>

							<input type="file" id="NI_fileImageFirmaEmpresa" name="NI_fileImageFirmaEmpresa" data-option="true" class="ui invisible error file input ">
							
							<input type="hidden" name="ven_emp_firm_img_temp" data-validation="empty" id="NI_fileImageFirmaEmpresa_File" />
							<input type="hidden" name="ven_emp_firm_img_nombre" data-validation="empty" id="NI_fileImageFirmaEmpresa_Name" />
							<input type="hidden" name="ven_emp_firm_img_extension" data-validation="empty" id="NI_fileImageFirmaEmpresa_Ext" />

						</div>
						<div class="field" style="height: 300px;">
							<div id="ListadoViewEmpresaFirmaImagen"></div>
						</div>

					</form>
				</div>
			</div>

			<div class="ui fluid violet segment raised" >

				<h4 class="ui header">
					<i class="file signature icon"></i>
					<div class="content">
						Sello Empresa
					</div>
				</h4>

				<div class="content">
					<form class="ui form" id="formRegistroEmpresaSelloImagen">

						<input type="hidden" name="ven_emp_sell_img__ven_emp_id" data-validation="empty, maxLength[10]" placeholder="Identificador de la Empresa...">

						<div class="field">
					
							<div class="ui fluid labeled button" tabindex="0">
								<label for="NI_fileImageSelloEmpresa"class="ui fluid basic violet icon button">
									<i class="stamp icon"></i>
									Subir Sello
								</label>
								<button class="ui icon green left label">
									<i class="save icon"></i>
								</button>
							</div>
							
							<input type="file" id="NI_fileImageSelloEmpresa" name="NI_fileImageSelloEmpresa" data-option="true" class="ui invisible error file input ">
							
							<input type="hidden" name="ven_emp_sell_img_temp" data-validation="empty" id="NI_fileImageSelloEmpresa_File" />
							<input type="hidden" name="ven_emp_sell_img_nombre" data-validation="empty" id="NI_fileImageSelloEmpresa_Name" />
							<input type="hidden" name="ven_emp_sell_img_extension" data-validation="empty" id="NI_fileImageSelloEmpresa_Ext" />
							<br>
							<div class="ui four doubling centered fluid cards" id="listaImagenes"></div>
						</div>

						<div class="field" style="height: 300px;">
							<div id="ListadoViewEmpresaSelloImagen"></div>
						</div>

					</form>
				</div>
			</div>

		</div>

	</div>
	<div class="actions">
		<div class="right actions">
			<div class="ui green ok button">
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

<div class="ui large modal" id="modalRegistroProducto" style="max-height: 100%;">
	<i class="close icon"></i>
	<div class="ui inverted dimmer">
		<div class="ui text loader">Cargando...</div>
	</div>
	<div class="header"><i class="save outline icon"></i>Registro Producto</div>
	<div class="scrolling content" style="scrollbar-gutter: stable; max-width: none;">
		
		<form class="ui form" id="formRegistroProducto">
			
			<input type="hidden" name="ven_prod_id" placeholder="Id..." data-optional="true" data-validation="maxLength[10]">

			<h5 class="ui horizontal divider header"><i class="caret square down outline icon"></i>Contrato | Proforma | Contrato de Harina</h5>

			<div class="two fields">
				<div class="required field">
					<label>Título Producto</label>
					<div class="ui icon fluid input">
						<input type="text" name="ven_prod_titulo" data-validation="empty, maxLength[200]" placeholder="Título Producto...">
						<i class="caret left icon"></i>
					</div>
				</div>
				<div class="required field">
					<label>Nombre Científico</label>
					<div class="ui icon fluid input">
						<input type="text" name="ven_prod_nombre" data-validation="empty, maxLength[200]" placeholder="Nombre Científico...">
						<i class="caret left icon"></i>
					</div>
				</div>
			</div>

			<div class="three fields">
				<div class="four wide field">
					<label>Talla</label>
					<div class="ui icon fluid input">
						<input type="text" name="ven_prod_talla" data-validation="maxLength[200]" data-optional="true" placeholder="Talla...">
						<i class="caret left icon"></i>
					</div>
				</div>
				<div class="required eleven wide field">
					<select id="ListadoProductoStarsoft" class="ui tiny vertically fitted raised segment" name="ven_prod__art_id" data-validation="empty" data-error="Seleccione Producto"></select>
				</div>
				<div class="one wide field">
					<label>&nbsp;</label>
					<a class="ui fluid blue icon button" onclick="SincronizarCodigoStarsoft();" data-tooltip="Sincronizará el codigo ingresado con el sistema Starsoft" data-position="bottom right" data-variation="blue">
						<i class="sync icon"></i>
					</a>
					
				</div>
			</div>

			<div class="required field">
				<label>Descripción Producto</label>
				 <div class="ui input">
					<textarea name="ven_prod_descripcion" data-validation="empty,maxLength[500]" placeholder="Descripción Producto..."></textarea>
				</div>
			</div>
			<div class="field"></div>

			<h5 class="ui horizontal divider header"><i class="caret square down outline icon"></i>Orden de Producción</h5>

			<div class="two fields">
				<div class="required field">
					<label>Título Producto</label>
					<div class="ui icon fluid input">
						<input type="text" name="ven_prod_titulo_op" data-validation="empty, maxLength[200]" placeholder="Título Producto...">
						<i class="caret left icon"></i>
					</div>
				</div>
				<div class="required field">
					<label>Código Producto</label>
					<div class="ui icon fluid input">
						<input type="text" name="ven_prod_codigo_op" data-validation="empty, maxLength[50]" placeholder="Código Producto..." >
						<i class="caret left icon"></i>
					</div>
				</div>
			</div>
			<div class="required field">
				<label>Descripción Producto</label>
				 <div class="ui input">
					<textarea name="ven_prod_descripcion_op" data-validation="empty,maxLength[500]" placeholder="Descripción Producto..."></textarea>
				</div>
			</div>
			<div class="field"></div>
		
		</form>
		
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

<div class="ui large modal" id="modalRegistroPuerto" style="max-height: 100%;">
	<i class="close icon"></i>
	<div class="ui inverted dimmer">
		<div class="ui text loader">Cargando...</div>
	</div>
	<div class="header"><i class="save outline icon"></i>Registro Puerto</div>
	<div class="scrolling content" style="scrollbar-gutter: stable; max-width: none;">
		
		<form class="ui form" id="formRegistroPuerto">
			
			<input type="hidden" name="ven_prt_id" placeholder="Id..." data-optional="true" data-validation="maxLength[10]">

			<div class="two fields">
				<div class="field">
					<label>Nombre</label>
					<div class="ui icon fluid input">
						<input type="text" name="ven_prt_nombre" data-validation="empty, maxLength[200]" placeholder="Nombre..." >
						<i class="caret left icon"></i>
					</div>
				</div>
				<div class="field">
					<label>Pais</label>
					<div class="ui icon fluid input">
						<input type="text" name="ven_prt_pais" data-validation="empty, maxLength[50]" placeholder="Pais...">
						<i class="caret left icon"></i>
					</div>
				</div>
			</div>

		</form>
		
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

<div class="ui large modal" id="modalRegistroIdentificacion" style="max-height: 100%;">
	<i class="close icon"></i>
	<div class="ui inverted dimmer">
		<div class="ui text loader">Cargando...</div>
	</div>
	<div class="header"><i class="save outline icon"></i>Registro Tipo Identificacion</div>
	<div class="scrolling content" style="scrollbar-gutter: stable; max-width: none;">
		
		<form class="ui form" id="formRegistroIdentificacion">
			
			<input type="hidden" name="ven_ide_id" placeholder="Id..." data-optional="true" data-validation="maxLength[10]">

			<div class="field">
					<label>Tipo Identificación</label>
					<div class="ui icon fluid input">
						<input type="text" name="ven_ide_descripcion" data-validation="empty, maxLength[45]" placeholder="Tipo Identificación..." >
						<i class="id badge outline icon"></i>
					</div>
				</div>

		</form>
		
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

<div class="ui modal" id="modalRegistroIncotermino" style="max-height: 100%;">
	<i class="close icon"></i>
	<div class="ui inverted dimmer">
		<div class="ui text loader">Cargando...</div>
	</div>
	<div class="scrolling content" style="scrollbar-gutter: stable; max-width: none; padding-top: 0;">

		<div class="ui stackable secondary pointing basic raised menu grid" id="menuRegistro" >
			<div class="item teal center" data-tab="RegistroIncotermino">
				<h4 class="ui teal header">
					<i class="save icon"></i>
					<div class="content">
						Registro Incotermino
					</div>
				</h4>
			</div>
		</div>

		<div class="ui bottom attached tab basic raised segment" data-tab="RegistroIncotermino" style="width: 100%; height: calc(100%);">

			<form class="ui form" id="formRegistroIncotermino">
			
				<input type="hidden" name="ven_inc_id" placeholder="Id..." data-optional="true" data-validation="maxLength[10]">

				<h5 class="ui dividing header">Datos de Incoterm</h5>

				<div class="required field">
					<label>Descripción</label>
					<div class="ui icon fluid input">
						<input type="text" name="ven_inc_descripcion" data-validation="empty, maxLength[200]" placeholder="Descripción..." >
						<i class="caret left icon"></i>
					</div>
				</div>
		
			</form>

		</div>

	</div>
	<div class="actions">
		<div class="right actions">
			<div class="ui green ok button">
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

<div class="ui modal" id="modalRegistroCondicionAdicional" style="max-height: 100%;">
	<i class="close icon"></i>
	<div class="ui inverted dimmer">
		<div class="ui text loader">Cargando...</div>
	</div>
	<div class="scrolling content" style="scrollbar-gutter: stable; max-width: none; padding-top: 0;">

		<div class="ui stackable secondary pointing basic raised menu grid" id="menuRegistro" >
			<div class="item teal center" data-tab="RegistroCondicionAdicional">
				<h4 class="ui teal header">
					<i class="save icon"></i>
					<div class="content">
						Registro Condicion Adicional
					</div>
				</h4>
			</div>
		</div>

		<div class="ui bottom attached tab basic raised segment" data-tab="RegistroCondicionAdicional" style="width: 100%; height: calc(100%);">

			<form class="ui form" id="formRegistroCondicionAdicional">
			
				<input type="hidden" name="ven_cond_adc_id" placeholder="Id..." data-optional="true" data-validation="maxLength[10]">

				<h5 class="ui dividing header">Datos de la Condición Adicional</h5>

				<div class="required field">
					<label>Descripción</label>
					<div class="ui icon fluid input">
						<textarea name="ven_cond_adc_descripcion" data-validation="empty,maxLength[500]" placeholder="Descripción..."></textarea>
					</div>
				</div>
		
			</form>

		</div>

	</div>
	<div class="actions">
		<div class="right actions">
			<div class="ui green ok button">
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

<div class="ui modal" id="modalRegistroCondicionEspecial" style="max-height: 100%;">
	<i class="close icon"></i>
	<div class="ui inverted dimmer">
		<div class="ui text loader">Cargando...</div>
	</div>
	<div class="scrolling content" style="scrollbar-gutter: stable; max-width: none; padding-top: 0;">

		<div class="ui stackable secondary pointing basic raised menu grid" id="menuRegistro" >
			<div class="item teal center" data-tab="RegistroCondicionEspecial">
				<h4 class="ui teal header">
					<i class="save icon"></i>
					<div class="content">
						Registro Condicion Especial
					</div>
				</h4>
			</div>
		</div>

		<div class="ui bottom attached tab basic raised segment" data-tab="RegistroCondicionEspecial" style="width: 100%; height: calc(100%);">

			<form class="ui form" id="formRegistroCondicionEspecial">
			
				<input type="hidden" name="ven_cond_esp_id" placeholder="Id..." data-optional="true" data-validation="maxLength[10]">

				<h5 class="ui dividing header">Datos de la Condición Especial</h5>

				<div class="required field">
					<label>Descripción</label>
					<div class="ui fluid input">
						<textarea name="ven_cond_esp_descripcion" data-validation="empty,maxLength[999999]" placeholder="Descripción..."></textarea>
					</div>
				</div>
		
			</form>

		</div>

	</div>
	<div class="actions">
		<div class="right actions">
			<div class="ui green ok button">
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

<div class="ui modal" id="modalRegistroDocumento" style="max-height: 100%;">
	<i class="close icon"></i>
	<div class="ui inverted dimmer">
		<div class="ui text loader">Cargando...</div>
	</div>
	<div class="scrolling content" style="scrollbar-gutter: stable; max-width: none; padding-top: 0;">

		<div class="ui stackable secondary pointing basic raised menu grid" id="menuRegistro" >
			<div class="item teal center" data-tab="RegistroDocumento">
				<h4 class="ui teal header">
					<i class="save icon"></i>
					<div class="content">
						Registro Documento
					</div>
				</h4>
			</div>
		</div>

		<div class="ui bottom attached tab basic raised segment" data-tab="RegistroDocumento" style="width: 100%; height: calc(100%);">

			<form class="ui form" id="formRegistroDocumento">
			
				<input type="hidden" name="ven_doc_id" placeholder="Id..." data-optional="true" data-validation="maxLength[10]">

				<h5 class="ui dividing header">Datos del Documento</h5>

				<div class="required field">
					<label>Descripción</label>
					<div class="ui fluid input">
						<textarea name="ven_doc_descripcion" data-validation="empty,maxLength[500]" placeholder="Descripción..."></textarea>
					</div>
				</div>
		
			</form>

		</div>

	</div>
	<div class="actions">
		<div class="right actions">
			<div class="ui green ok button">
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

<div class="ui modal" id="modalRegistroResponsable" style="max-height: 100%;">
	<i class="close icon"></i>
	<div class="ui inverted dimmer">
		<div class="ui text loader">Cargando...</div>
	</div>
	<div class="scrolling content" style="scrollbar-gutter: stable; max-width: none; padding-top: 0;">

		<div class="ui stackable secondary pointing basic raised menu grid" id="menuRegistro" >
			<div class="item teal center" data-tab="RegistroResponsable">
				<h4 class="ui teal header">
					<i class="save icon"></i>
					<div class="content">
						Registro Responsable
					</div>
				</h4>
			</div>
		</div>

		<div class="ui bottom attached tab basic raised segment" data-tab="RegistroResponsable" style="width: 100%; height: calc(100%);">

			<form class="ui form" id="formRegistroResponsable">
			
				<input type="hidden" name="ven_resp_id" placeholder="Id..." data-optional="true" data-validation="maxLength[10]">

				<h5 class="ui dividing header">Datos del Responsable</h5>

				<div class="required field">
					<label>Buscador ERP / Responsable</label>
					<div class="ui scrolling very short blue double search" id="searchResponsableErp">
						<div class="ui icon input">
							<input class="prompt" type="text" name="" data-validation="empty, minLength[3]" placeholder="(Buscador por Dni o Nombres)...">
							<i class="search icon"></i>
						</div>
						<div class="results"></div>
					</div>
				</div>

				<div class="required field">
					<label>Nombre</label>
					<div class="ui icon fluid input">
						<input type="text" name="ven_resp_nombre" data-validation="empty, maxLength[200]" placeholder="Nombre..." >
						<i class="caret left icon"></i>
					</div>
				</div>

				<div class="two fields">
					<div class="required field">
						<label>Apellido Paterno</label>
						<div class="ui fluid input">
							<input type="text" name="ven_resp_apellido_paterno" data-validation="empty" placeholder="Apellido Paterno...">
						</div>
					</div>
					<div class="required field">
						<label>Apellido Materno</label>
						<div class="ui fluid input">
							<input type="text" name="ven_resp_apellido_materno" data-validation="empty" placeholder="Apellido Materno...">
						</div>
					</div>
				</div>

				<div class="required field">
					<label>Área</label>
					<div class="ui icon fluid input">
						<input type="text" name="ven_resp_area" data-validation="empty, maxLength[200]" placeholder="Área..." >
						<i class="caret left icon"></i>
					</div>
				</div>

				<div class="required field">
					<label>Descripción Responsable</label>
					<div class="ui icon fluid input">
						<input type="text" name="ven_resp_descripcion" data-validation="empty, maxLength[200]" placeholder="Descripción..." >
						<i class="caret left icon"></i>
					</div>
				</div>
		
			</form>

		</div>

	</div>
	<div class="actions">
		<div class="right actions">
			<div class="ui green ok button">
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

<div class="ui modal" id="modalRegistroUnidad" style="max-height: 100%;">
	<i class="close icon"></i>
	<div class="ui inverted dimmer">
		<div class="ui text loader">Cargando...</div>
	</div>
	<div class="scrolling content" style="scrollbar-gutter: stable; max-width: none; padding-top: 0;">

		<div class="ui stackable secondary pointing basic raised menu grid" id="menuRegistro" >
			<div class="item teal center" data-tab="RegistroUnidad">
				<h4 class="ui teal header">
					<i class="save icon"></i>
					<div class="content">
						Registro Unidad
					</div>
				</h4>
			</div>
		</div>

		<div class="ui bottom attached tab basic raised segment" data-tab="RegistroUnidad" style="width: 100%; height: calc(100%);">

			<form class="ui form" id="formRegistroUnidad">
			
				<input type="hidden" name="ven_uni_id" placeholder="Id..." data-optional="true" data-validation="maxLength[10]">

				<h5 class="ui dividing header">Datos de la Unidad</h5>

				<div class="required field">
					<label>Descripción</label>
					<div class="ui icon fluid input">
						<input type="text" name="ven_uni_descripcion" data-validation="empty, maxLength[45]" placeholder="Descripción..." >
						<i class="caret left icon"></i>
					</div>
				</div>
		
			</form>

		</div>

	</div>
	<div class="actions">
		<div class="right actions">
			<div class="ui green ok button">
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

<div class="ui modal" id="modalRegistroDetalle" style="max-height: 100%;">
	<i class="close icon"></i>
	<div class="ui inverted dimmer">
		<div class="ui text loader">Cargando...</div>
	</div>
	<div class="scrolling content" style="scrollbar-gutter: stable; max-width: none; padding-top: 0;">

		<div class="ui stackable secondary pointing basic raised menu grid" id="menuRegistro" >
			<div class="item teal center" data-tab="RegistroDetalle">
				<h4 class="ui teal header">
					<i class="save icon"></i>
					<div class="content">
						Registro Forma de Pago
					</div>
				</h4>
			</div>
		</div>

		<div class="ui bottom attached tab basic raised segment" data-tab="RegistroDetalle" style="width: 100%; height: calc(100%);">

			<form class="ui form" id="formRegistroDetalle">
			
				<input type="hidden" name="ven_det_id" placeholder="Id..." data-optional="true" data-validation="maxLength[10]">

				<h5 class="ui dividing header">Datos de la Forma de Pago</h5>

				<div class="required field">
					<label>Descripción</label>
					<div class="ui icon fluid input">
						<input type="text" name="ven_det_descripcion" data-validation="empty, maxLength[450]" placeholder="Descripción..." >
						<i class="caret left icon"></i>
					</div>
				</div>
		
			</form>

		</div>

	</div>
	<div class="actions">
		<div class="right actions">
			<div class="ui green ok button">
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

<div class="ui modal" id="modalRegistroIndicación" style="max-height: 100%;">
	<i class="close icon"></i>
	<div class="ui inverted dimmer">
		<div class="ui text loader">Cargando...</div>
	</div>
	<div class="scrolling content" style="scrollbar-gutter: stable; max-width: none; padding-top: 0;">

		<div class="ui stackable secondary pointing basic raised menu grid" id="menuRegistro" >
			<div class="item teal center" data-tab="RegistroIndicacion">
				<h4 class="ui teal header">
					<i class="save icon"></i>
					<div class="content">
						Registro Indicación
					</div>
				</h4>
			</div>
		</div>

		<div class="ui bottom attached tab basic raised segment" data-tab="RegistroIndicacion" style="width: 100%; height: calc(100%);">

			<form class="ui form" id="formRegistroIndicacion">
			
				<input type="hidden" name="ven_ind_id" placeholder="Id..." data-optional="true" data-validation="maxLength[10]">

				<h5 class="ui dividing header">Datos de la Indicación</h5>

				<!--<div class="required field">
					<label>Codigo <div class="ui mini basic circular icon red label" data-position="top left" data-tooltip="Se usará para busqueda más rapida." data-variation="red mini"><i class="attention icon"></i></div></label>
					<div class="ui fluid input">
						<input type="text" name="ve_ind_codigo" data-validation="empty, maxLength[200]" placeholder="Código...">
					</div>
				</div>-->

				<div class="required field">
					<label>Descripción</label>
					<textarea id="editorIndicacion" name="ven_ind_descripcion" data-validation="empty" placeholder="Descripción de la Indicación..."></textarea>
				</div>
		
			</form>

		</div>

	</div>
	<div class="actions">
		<div class="right actions">
			<div class="ui green ok button">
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

<div class="ui modal" id="modalRegistroComentario" style="max-height: 100%;">
	<i class="close icon"></i>
	<div class="ui inverted dimmer">
		<div class="ui text loader">Cargando...</div>
	</div>
	<div class="scrolling content" style="scrollbar-gutter: stable; max-width: none; padding-top: 0;">

		<div class="ui stackable secondary pointing basic raised menu grid" id="menuRegistro" >
			<div class="item teal center" data-tab="RegistroComentario">
				<h4 class="ui teal header">
					<i class="save icon"></i>
					<div class="content">
						Registro Comentario
					</div>
				</h4>
			</div>
		</div>

		<div class="ui bottom attached tab basic raised segment" data-tab="RegistroComentario" style="width: 100%; height: calc(100%);">

			<form class="ui form" id="formRegistroComentario">
			
				<input type="hidden" name="ven_com_id" placeholder="Id..." data-optional="true" data-validation="maxLength[10]">

				<h5 class="ui dividing header">Datos del Comentario</h5>

				<!--<div class="required field">
					<label>Codigo <div class="ui mini basic circular icon red label" data-position="top left" data-tooltip="Se usará para busqueda más rapida." data-variation="red mini"><i class="attention icon"></i></div></label>
					<div class="ui fluid input">
						<input type="text" name="ven_com_codigo" data-validation="empty, maxLength[200]" placeholder="Código...">
					</div>
				</div>-->

				<div class="required field">
					<label>Descripción</label>
					<textarea id="editorComentario" name="ven_com_descripcion" data-validation="empty" placeholder="Descripción del Comentario..."></textarea>
				</div>
		
			</form>

		</div>

	</div>
	<div class="actions">
		<div class="right actions">
			<div class="ui green ok button">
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

<div class="ui modal" id="modalRegistroDireccion" style="max-height: 100%;">
	<i class="close icon"></i>
	<div class="ui inverted dimmer">
		<div class="ui text loader">Cargando...</div>
	</div>
	<div class="scrolling content" style="scrollbar-gutter: stable; max-width: none; padding-top: 0;">

		<div class="ui stackable secondary pointing basic raised menu grid" id="menuRegistro" >
			<div class="item teal center" data-tab="RegistroDireccion">
				<h4 class="ui teal header">
					<i class="save icon"></i>
					<div class="content">
						Registro Dirección
					</div>
				</h4>
			</div>
		</div>

		<div class="ui bottom attached tab basic raised segment" data-tab="RegistroDireccion" style="width: 100%; height: calc(100%);">

			<form class="ui form" id="formRegistroDireccion">
			
				<input type="hidden" name="ven_dir_id" placeholder="Id..." data-optional="true" data-validation="maxLength[10]">

				<h5 class="ui dividing header">Datos de la Dirección</h5>

				<div class="required field">
					<label>Descripción</label>
					<div class="ui icon fluid input">
						<input type="text" name="ven_dir_descripcion" data-validation="empty, maxLength[400]" placeholder="Descripción..." >
						<i class="caret left icon"></i>
					</div>
				</div>
		
			</form>

		</div>

	</div>
	<div class="actions">
		<div class="right actions">
			<div class="ui green ok button">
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

<div class="ui modal" id="modalRegistroEmpaque" style="max-height: 100%;">
	<i class="close icon"></i>
	<div class="ui inverted dimmer">
		<div class="ui text loader">Cargando...</div>
	</div>
	<div class="scrolling content" style="scrollbar-gutter: stable; max-width: none; padding-top: 0;">

		<div class="ui stackable secondary pointing basic raised menu grid" id="menuRegistro" >
			<div class="item teal center" data-tab="RegistroEmpaque">
				<h4 class="ui teal header">
					<i class="save icon"></i>
					<div class="content">
						Registro Empaque
					</div>
				</h4>
			</div>
		</div>

		<div class="ui bottom attached tab basic raised segment" data-tab="RegistroEmpaque" style="width: 100%; height: calc(100%);">

			<form class="ui form" id="formRegistroEmpaque">
			
				<input type="hidden" name="ven_epq_id" placeholder="Id..." data-optional="true" data-validation="maxLength[10]">

				<h5 class="ui dividing header">Datos del Empaque</h5>

				<div class="required field">
					<label>Descripción</label>
					<div class="ui icon fluid input">
						<input type="text" name="ven_epq_descripcion" data-validation="empty, maxLength[400]" placeholder="Descripción..." >
						<i class="caret left icon"></i>
					</div>
				</div>
		
			</form>

		</div>

	</div>
	<div class="actions">
		<div class="right actions">
			<div class="ui green ok button">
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

<script src="/be/pdf_v2.2.2/pdf.js"></script>
<script src="/be/pdf_v2.2.2/pdf.worker.js"></script>

<script>
    window.pdfjsLib.GlobalWorkerOptions.workerSrc = '/be/pdf_v2.2.2/pdf.worker.js';
</script>

<script defer type="text/javascript" charset="utf-8">
	
	var startPage = function() {
	
		// <?php if ($idUser != 1) { ?>
		
		// 	$('#ContenedorPrincipalVentas').dimmer({
		// 		displayLoader: true,
		// 		closable: false,
		// 		loaderVariation: 'slow orange medium elastic',
		// 		loaderText: 'En Cambios...'
		// 	}).dimmer('show');
		
		// <?php } ?>
		
		$("#menuGeneral .item").tab({
			ignoreFirstLoad: true,
			onFirstLoad: function(tabPath, parameterArray, historyEvent){
				
				switch(tabPath){
					case 'Archivo':

						TableKendo({
							variable: tabPath,
							input: $("#Listado" + tabPath),
							height: "calc(100% - 57px)",
							url: '/ventas/wsg/procesos-venta/listado-datos',
							template: '<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabPath +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>',
							parameterMap: function(options){
								
								let params = JSON.stringify($.makeArray(options));
								
								options = {};
								options.params = params;
								options.table = 'Archivo';
								
								return options;
							},
							fields: {
								id: 'ven_arc_id',
								fields: {
								}
							},
							columns: [
								{
									title: "Listado Archivos",
									headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Archivos</div>',
									headerAttributes: { style: "background: white; text-align: center; color: blue;"},
									//sticky: true, stickable: true,
									columns: [
										{
											field: "ven_arc_numero", title: 'Numero', width: 150, attributes:{ style: "text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Número</div>',
											hidden: false, sortable: false, filterable: true
										},
										{
											field: "", title: 'Estado', width: 300, attributes:{ style: "text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
											template: '# if(ven_arc_estado == "Registrado"){ # <div class="ui label">#= ven_arc_estado #</div> # } # ' +
													  '# if(ven_arc_estado == "Ingresado"){ # <div class="ui teal label">#= ven_arc_estado #</div> # } # ' +
													  '# if(ven_arc_estado == "Revisado"){ # <div class="ui olive label">#= ven_arc_estado #</div> # } # '+
													  '# if(ven_arc_estado == "Anulado"){ # <div class="ui violet label">#= ven_arc_estado #</div> # } # '+
													  '# if(ven_arc_estado == "Eliminado"){ # <div class="ui red label">#= ven_arc_estado #</div> # } # '+
													  '# if(ven_arc_estado == "Finalizado"){ # <div class="ui red label">#= ven_arc_estado #</div> # } # ',
											hidden: false, sortable: false, filterable: true
										},
										{
											field: "", title: 'Revisión', width: 150, attributes:{ style: "text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Revisión</div>',
											template: '<div class="ui label small # if(ven_arc_v_orden.split(",").at(-1) == 0) { # orange"> Original # } else { # green"> Revisión #= ven_arc_v_orden.split(",").at(-1) # # } # </div>',
											hidden: false, sortable: false, filterable: true
										},
										{
											field: "ven_arc_comprador_nombre", title: 'Cliente', width: 300, attributes:{ style: "text-align: center; white-space:nowrap; overflow: hidden; text-overflow: ellipsis;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Cliente</div>',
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
													template: '<a class="ui red icon label" data-content="PDF" data-variation="tiny red" data-position="top right" onclick="modalVerPdf(#= ven_arc_v_id #, '+"'ArchivoVersion'"+');"><i class="file pdf icon"></i></a>',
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
													template: '<div class="ui label">Versión # if(ven_arc_v_orden == 0){ # Original # } else { # #= ven_arc_v_orden # # } # </div>',
													hidden: false, sortable: false, filterable: true
												},
												{
													field: "ven_arc_v_estado", title: 'Estado', width: 300, attributes:{ style: "text-align: center;" },
													headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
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
								
							}
							
						});
						break;
					case 'Contrato':

						InputDateTime({ input: $('#modalRegistroContrato #CalendarContratoRegistro'), type: 'date', formarter: 'DD "de" MMMM"," YYYY', today: true });
						InputDateTime({ input: $('#modalRegistroContrato #CalendarContratoEnvio'), type: 'date', formarter: 'DD "de" MMMM"," YYYY', today: true });

						TableKendo({
							variable: tabPath,
							input: $("#Listado" + tabPath),
							height: "calc(100%)",
							url: '/ventas/wsg/procesos-venta/listado-datos',
							template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroContrato();"><i class="plus icon"></i> Nuevo Contrato</a>'+
									  '<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabPath +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>',
							parameterMap: function(options){
								
								let params = JSON.stringify($.makeArray(options));
								
								options = {};
								options.params = params;
								options.table = 'Archivo';
								options.tipo = 'Contrato';
								
								return options;
							},
							fields: {
								id: 'ven_arc_id',
								fields: {
									ven_arc_numero: { type: 'string', editable: false },
									ven_arc_fecha_archivo: { type: 'date', editable: false },
									ven_arc_comprador_nombre: { type: 'string', editable: false },
									ven_arc_descarga: { type: 'string', editable: false }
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
											template: '<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="modalEliminarContrato(#= ven_arc_id #);"><i class="trash icon"></i></a>'+
													  '# if(ven_arc_estado == "Registrado" || ven_arc_estado == "Revisado") { # '+
													  	'<a class="ui blue icon label" data-content="Editar" data-variation="tiny blue" data-position="left center" onclick="modalEditarContrato(#= ven_arc_id #);"><i class="edit outline icon"></i></a>'+
													  	'<a class="ui teal icon label" data-content="Ingresar" data-variation="tiny teal" data-position="top right" onclick="ingresarContrato(#= ven_arc_id #);"><i class="sign out alternate icon"></i></a>'+
													  '# } #'+
													  '# if(ven_arc_estado == "Ingresado") { # '+
													 	 '<a class="ui olive icon label" data-content="Revisión" data-variation="tiny olive" data-position="top right" onclick="revisarContrato(#= ven_arc_id #);"><i class="searchengin icon"></i></a>'+
													  '# } #',
											hidden: false, sortable: false, filterable: false
										}
									]
								},
								{
									title: "Listado Contratos",
									headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Contratos</div>',
									headerAttributes: { style: "background: white; text-align: center; color: blue;"},
									columns: [
										{
											field: "", title: 'Numero', width: 150, attributes:{ style: "text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
											template: '# if(ven_arc_estado == "Registrado"){ # <div class="ui label">#= ven_arc_estado #</div> # } # ' +
													  '# if(ven_arc_estado == "Ingresado"){ # <div class="ui teal label">#= ven_arc_estado #</div> # } # ' +
													  '# if(ven_arc_estado == "Revisado"){ # <div class="ui olive label">#= ven_arc_estado #</div> # } # '+
													  '# if(ven_arc_estado == "Anulado"){ # <div class="ui violet label">#= ven_arc_estado #</div> # } # '+
													  '# if(ven_arc_estado == "Finalizado"){ # <div class="ui red label">#= ven_arc_estado #</div> # } # ',
											hidden: false, sortable: false, filterable: true
										},
										{
											field: "", title: 'Revisión', width: 150, attributes:{ style: "text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Revisión</div>',
											template: '<div class="ui label small # if(ven_arc_v_orden.split(",").at(-1) == 0) { # orange"> Original # } else { # green"> Revisión #= ven_arc_v_orden.split(",").at(-1) # # } # </div>',
											hidden: false, sortable: false, filterable: true
										},
										{
											field: "ven_arc_numero", title: 'Numero', width: 150, attributes:{ style: "text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Número</div>',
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
											hidden: false, sortable: false, filterable: true
										},
										{
											field: "ven_arc_descarga", title: 'Puerto Descarga', width: 300, attributes:{ style: "text-align: center; white-space:nowrap; overflow: hidden; text-overflow: ellipsis;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Puerto Descarga</div>',
											hidden: false, sortable: false, filterable: true
										},
										{
											field: "", title: 'Orden Producción', width: 150, attributes:{ style: "text-align: center; white-space:nowrap; overflow: hidden; text-overflow: ellipsis;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Orden Producción</div>',
											template: '# if(ven_ord_prod_id) { # <a onclick="modalVerPdf(#= ven_ord_prod_id #, '+"'OrdenProduccion'"+');" class="ui icon red label" data-content="Ver" data-variation="tiny red" data-position="top right"><i class="file pdf icon"></i></a> # } else { # <a class="ui icon teal label" data-content="Generar" data-variation="tiny teal" data-position="top right" onclick="crearOrdenProduccionAuto('+"'"+'#= ven_arc_id #'+"'"+')"><i class="clone outline icon"></i></a> # } # ',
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
													template: '<a class="ui red icon label" data-content="PDF" data-variation="tiny red" data-position="top right" onclick="modalVerPdf(#= ven_arc_v_id #, '+"'ArchivoVersion'"+');"><i class="file pdf icon"></i></a>',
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
													template: '<div class="ui label"> # if(ven_arc_v_orden == 0){ # Versión Original # } else { # Revisión #= ven_arc_v_orden # # } # </div>',
													hidden: false, sortable: false, filterable: true
												},
												{
													field: "ven_arc_v_estado", title: 'Estado', width: 300, attributes:{ style: "text-align: center;" },
													headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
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
								
							}
							
						});
						break;
					case 'Proforma':

						InputDateTime({ input: $('#modalRegistroProforma #CalendarProformaRegistro'), type: 'date', formarter: 'DD "de" MMMM"," YYYY', today: true });
						InputDateTime({ input: $('#modalRegistroProforma #CalendarProformaEnvio'), type: 'date', formarter: 'DD "de" MMMM"," YYYY', today: true });

						TableKendo({
							variable: tabPath,
							input: $("#Listado" + tabPath),
							height: "calc(100%)",
							url: '/ventas/wsg/procesos-venta/listado-datos',
							template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroProforma();"><i class="plus icon"></i> Nueva Proforma </a>'+
									  '<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabPath +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>',
							parameterMap: function(options){
								
								let params = JSON.stringify($.makeArray(options));
								
								options = {};
								options.params = params;
								options.table = 'Archivo';
								options.tipo = 'Proforma';
								
								return options;
							},
							fields: {
								id: 'ven_arc_id',
								fields: {
									ven_arc_numero: { type: 'string', editable: false },
									ven_arc_fecha_archivo: { type: 'date', editable: false },
									ven_arc_comprador_nombre: { type: 'string', editable: false },
									ven_arc_descarga: { type: 'string', editable: false }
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
											template: '<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="modalEliminarProforma(#= ven_arc_id #);"><i class="trash icon"></i></a>'+
													  '# if(ven_arc_estado == "Registrado" || ven_arc_estado == "Revisado") { # '+
													  	'<a class="ui blue icon label" data-content="Editar" data-variation="tiny blue" data-position="left center" onclick="modalEditarProforma(#= ven_arc_id #);"><i class="edit outline icon"></i></a>'+
													  	'<a class="ui teal icon label" data-content="Ingresar" data-variation="tiny teal" data-position="top right" onclick="ingresarProforma(#= ven_arc_id #);"><i class="sign out alternate icon"></i></a>'+
													  '# } #'+
													  '# if(ven_arc_estado == "Ingresado") { # '+
													 	 '<a class="ui olive icon label" data-content="Revisión" data-variation="tiny olive" data-position="top right" onclick="revisarProforma(#= ven_arc_id #);"><i class="searchengin icon"></i></a>'+
													  '# } #',
											hidden: false, sortable: false, filterable: false
										}
									]
								},
								{
									title: "Listado Proformas",
									headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Proformas</div>',
									headerAttributes: { style: "background: white; text-align: center; color: blue;"},
									columns: [
										{
											field: "", title: 'Numero', width: 150, attributes:{ style: "text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
											template: '# if(ven_arc_estado == "Registrado"){ # <div class="ui label">#= ven_arc_estado #</div> # } # ' +
													  '# if(ven_arc_estado == "Ingresado"){ # <div class="ui teal label">#= ven_arc_estado #</div> # } # ' +
													  '# if(ven_arc_estado == "Revisado"){ # <div class="ui olive label">#= ven_arc_estado #</div> # } # '+
													  '# if(ven_arc_estado == "Anulado"){ # <div class="ui violet label">#= ven_arc_estado #</div> # } # '+
													  '# if(ven_arc_estado == "Finalizado"){ # <div class="ui red label">#= ven_arc_estado #</div> # } # ',
											hidden: false, sortable: false, filterable: true
										},
										{
											field: "", title: 'Revisión', width: 150, attributes:{ style: "text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Revisión</div>',
											template: '<div class="ui label small # if(ven_arc_v_orden.split(",").at(-1) == 0) { # orange"> Original # } else { # green"> Revisión #= ven_arc_v_orden.split(",").at(-1) # # } # </div>',
											hidden: false, sortable: false, filterable: true
										},
										{
											field: "ven_arc_numero", title: 'Numero', width: 150, attributes:{ style: "text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Número</div>',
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
											hidden: false, sortable: false, filterable: true
										},
										{
											field: "ven_arc_descarga", title: 'Puerto Descarga', width: 300, attributes:{ style: "text-align: center; white-space:nowrap; overflow: hidden; text-overflow: ellipsis;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Puerto Descarga</div>',
											hidden: false, sortable: false, filterable: true
										},
										{
											field: "", title: 'Orden Producción', width: 150, attributes:{ style: "text-align: center; white-space:nowrap; overflow: hidden; text-overflow: ellipsis;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Orden Producción</div>',
											template: '# if(ven_ord_prod_id) { # <a onclick="modalVerPdf(#= ven_ord_prod_id #, '+"'OrdenProduccion'"+');" class="ui icon red label" data-content="Ver" data-variation="tiny red" data-position="top right"><i class="file pdf icon"></i></a> # } else { # <a class="ui icon teal label" data-content="Generar" data-variation="tiny teal" data-position="top right" onclick="crearOrdenProduccionAuto('+"'"+'#= ven_arc_id #'+"'"+')"><i class="clone outline icon"></i></a> # } # ',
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
													template: '<a class="ui red icon label" data-content="PDF" data-variation="tiny red" data-position="top right" onclick="modalVerPdf(#= ven_arc_v_id #, '+"'ArchivoVersion'"+');"><i class="file pdf icon"></i></a>',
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
													template: '<div class="ui label"> # if(ven_arc_v_orden == 0){ # Versión Original # } else { # Revisión #= ven_arc_v_orden # # } # </div>',
													hidden: false, sortable: false, filterable: true
												},
												{
													field: "ven_arc_v_estado", title: 'Estado', width: 300, attributes:{ style: "text-align: center;" },
													headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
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
								
							}
							
						});
						break;
					case 'Harina':

						InputDateTime({ input: $('#modalRegistroHarina #CalendarHarinaRegistro'), type: 'date', formarter: 'DD "de" MMMM"," YYYY', today: true });
						InputDateTime({ input: $('#modalRegistroHarina #CalendarHarinaEnvio'), type: 'date', formarter: 'DD "de" MMMM"," YYYY', today: true });

						TableKendo({
							variable: tabPath,
							input: $("#Listado" + tabPath),
							height: "calc(100%)",
							url: '/ventas/wsg/procesos-venta/listado-datos',
							template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroHarina();"><i class="plus icon"></i> Nueva Contrato Harina </a>'+
									  '<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabPath +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>',
							parameterMap: function(options){
								
								let params = JSON.stringify($.makeArray(options));
								
								options = {};
								options.params = params;
								options.table = 'Archivo';
								options.tipo = 'Harina';
								
								return options;
							},
							fields: {
								id: 'ven_arc_id',
								fields: {
									ven_arc_numero: { type: 'string', editable: false },
									ven_arc_fecha_archivo: { type: 'date', editable: false },
									ven_arc_comprador_nombre: { type: 'string', editable: false },
									ven_arc_descarga: { type: 'string', editable: false }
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
											template: '<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="modalEliminarHarina(#= ven_arc_id #);"><i class="trash icon"></i></a>'+
													  '# if(ven_arc_estado == "Registrado" || ven_arc_estado == "Revisado") { # '+
													  	'<a class="ui blue icon label" data-content="Editar" data-variation="tiny blue" data-position="left center" onclick="modalEditarHarina(#= ven_arc_id #);"><i class="edit outline icon"></i></a>'+
													  	'<a class="ui teal icon label" data-content="Ingresar" data-variation="tiny teal" data-position="top right" onclick="ingresarHarina(#= ven_arc_id #);"><i class="sign out alternate icon"></i></a>'+
													  '# } #'+
													  '# if(ven_arc_estado == "Ingresado") { # '+
													 	 '<a class="ui olive icon label" data-content="Revisión" data-variation="tiny olive" data-position="top right" onclick="revisarHarina(#= ven_arc_id #);"><i class="searchengin icon"></i></a>'+
													  '# } #',
											hidden: false, sortable: false, filterable: false
										}
									]
								},
								{
									title: "Listado Proformas",
									headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Contrato Harina</div>',
									headerAttributes: { style: "background: white; text-align: center; color: blue;"},
									columns: [
										{
											field: "", title: 'Numero', width: 150, attributes:{ style: "text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
											template: '# if(ven_arc_estado == "Registrado"){ # <div class="ui label">#= ven_arc_estado #</div> # } # ' +
													  '# if(ven_arc_estado == "Ingresado"){ # <div class="ui teal label">#= ven_arc_estado #</div> # } # ' +
													  '# if(ven_arc_estado == "Revisado"){ # <div class="ui olive label">#= ven_arc_estado #</div> # } # '+
													  '# if(ven_arc_estado == "Anulado"){ # <div class="ui violet label">#= ven_arc_estado #</div> # } # '+
													  '# if(ven_arc_estado == "Finalizado"){ # <div class="ui red label">#= ven_arc_estado #</div> # } # ',
											hidden: false, sortable: false, filterable: true
										},
										{
											field: "", title: 'Revisión', width: 150, attributes:{ style: "text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Revisión</div>',
											template: '<div class="ui label small # if(ven_arc_v_orden.split(",").at(-1) == 0) { # orange"> Original # } else { # green"> Revisión #= ven_arc_v_orden.split(",").at(-1) # # } # </div>',
											hidden: false, sortable: false, filterable: true
										},
										{
											field: "ven_arc_numero", title: 'Numero', width: 150, attributes:{ style: "text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Número</div>',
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
											hidden: false, sortable: false, filterable: true
										},
										{
											field: "ven_arc_descarga", title: 'Descarga', width: 300, attributes:{ style: "text-align: center; white-space:nowrap; overflow: hidden; text-overflow: ellipsis;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Descarga</div>',
											hidden: false, sortable: false, filterable: true
										},
										{
											field: "", title: 'Orden Producción', width: 150, attributes:{ style: "text-align: center; white-space:nowrap; overflow: hidden; text-overflow: ellipsis;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Orden Producción</div>',
											template: '# if(ven_ord_prod_id) { # <a onclick="modalVerPdf(#= ven_ord_prod_id #, '+"'OrdenProduccion'"+');" class="ui icon red label" data-content="Ver" data-variation="tiny red" data-position="top right"><i class="file pdf icon"></i></a> # } else { # <a class="ui icon teal label" data-content="Generar" data-variation="tiny teal" data-position="top right" onclick="crearOrdenProduccionAuto('+"'"+'#= ven_arc_id #'+"'"+')"><i class="clone outline icon"></i></a> # } # ',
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
													template: '<a class="ui red icon label" data-content="PDF" data-variation="tiny red" data-position="top right" onclick="modalVerPdf(#= ven_arc_v_id #, '+"'ArchivoVersion'"+');"><i class="file pdf icon"></i></a>',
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
													template: '<div class="ui label"> # if(ven_arc_v_orden == 0){ # Versión Original # } else { # Revisión #= ven_arc_v_orden # # } # </div>',
													hidden: false, sortable: false, filterable: true
												},
												{
													field: "ven_arc_v_estado", title: 'Estado', width: 300, attributes:{ style: "text-align: center;" },
													headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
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
								
							}
							
						});
						break;
					
					case 'OrdenProduccion':

						InputDateTime({ input: $('#modalRegistroOrdenProduccion #CalendarOrdenProduccionRegistro'), type: 'date', formarter: 'DD "de" MMMM "del" YYYY', today: true });
						InputDateTime({ input: $('#modalRegistroOrdenProduccion #CalendarOrdenProduccionEmbarque'), type: 'date', formarter: '"Antes del "DD "de" MMMM "del" YYYY', today: true });

						TableKendo({
							variable: tabPath,
							input: $("#Listado" + tabPath),
							height: "calc(100%)",
							url: '/ventas/wsg/procesos-venta/listado-datos',
							template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroOrdenProduccion();"><i class="plus icon"></i> Nueva Orden Producción </a>'+
									  '<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabPath +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>',
							parameterMap: function(options){
								
								let params = JSON.stringify($.makeArray(options));
								
								options = {};
								options.params = params;
								options.table = 'OrdenProduccion';
								
								return options;
							},
							fields: {
								id: 'ven_ord_prod_id',
								fields: {
									ven_ord_prod_numero: { type: 'string', editable: false },
									ven_ord_prod_fecha: { type: 'date', editable: false },
									ven_ord_prod_cliente: { type: 'string', editable: false },
									ven_ord_prod_productor: { type: 'string', editable: false },
									ven_ord_prod_embarcador: { type: 'string', editable: false },
									ven_ord_prod_destino: { type: 'string', editable: false },
									ven_ord_prod_puerto_embarque: { type: 'string', editable: false }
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
											template: '<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="modalEliminarOrdenProduccion(#= ven_ord_prod_id #);"><i class="trash icon"></i></a>'+
													  '# if(ven_ord_prod_estado == "Registrado" || ven_ord_prod_estado == "Revisado") { # '+
													  	'<a class="ui blue icon label" data-content="Editar" data-variation="tiny blue" data-position="left center" onclick="modalEditarOrdenProduccion(#= ven_ord_prod_id #);"><i class="edit outline icon"></i></a>'+
													  	'<a class="ui teal icon label" data-content="Ingresar" data-variation="tiny teal" data-position="top right" onclick="ingresarOrdenProduccion(#= ven_ord_prod_id #);"><i class="sign out alternate icon"></i></a>'+
													  '# } #'+
													  '# if(ven_ord_prod_estado == "Ingresado") { # '+
													 	 '<a class="ui olive icon label" data-content="Revisión" data-variation="tiny olive" data-position="top right" onclick="revisarOrdenProduccion(#= ven_ord_prod_id #);"><i class="searchengin icon"></i></a>'+
													  '# } #',
											hidden: false, sortable: false, filterable: false
										}
									]
								},
								{
									title: "Listado Orden Producción",
									headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Orden Producción</div>',
									headerAttributes: { style: "background: white; text-align: center; color: blue;"},
									columns: [
										{
											field: "", title: 'Estado', width: 150, attributes:{ style: "text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
											template: '# if(ven_ord_prod_estado == "Registrado"){ # <div class="ui label">#= ven_ord_prod_estado #</div> # } # ' +
													  '# if(ven_ord_prod_estado == "Ingresado"){ # <div class="ui teal label">#= ven_ord_prod_estado #</div> # } # ' +
													  '# if(ven_ord_prod_estado == "Revisado"){ # <div class="ui olive label">#= ven_ord_prod_estado #</div> # } # '+
													  '# if(ven_ord_prod_estado == "Anulado"){ # <div class="ui violet label">#= ven_ord_prod_estado #</div> # } # '+
													  '# if(ven_ord_prod_estado == "Finalizado"){ # <div class="ui red label">#= ven_ord_prod_estado #</div> # } # ',
											hidden: false, sortable: false, filterable: true
										},
										{
											field: "", title: 'Revisión', width: 150, attributes:{ style: "text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Revisión</div>',
											template: '<div class="ui label small  # if(ven_ord_prod_v_orden.split(",").at(-1) == 0) { # orange"> Original # } else { # green"> Revisión #= ven_ord_prod_v_orden.split(",").at(-1) # # } # </div>',
											hidden: false, sortable: false, filterable: true
										},
										{
											field: "ven_arc_numero", title: 'Numero', width: 200, attributes:{ style: "text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Numero</div>',
											hidden: false, sortable: false, filterable: true
										},
										{
											field: "ven_ord_prod_fecha", title: 'Fecha Orden Producción', width: 200, attributes:{ style: "text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Fecha Orden Producción</div>',
											hidden: false, sortable: false, filterable: true, format: "{0:dd 'de' MMMM 'del' yyyy}"
										},
										{
											field: "ven_ord_prod_cliente", title: 'Cliente', width: 300, attributes:{ style: "text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Cliente</div>',
											hidden: false, sortable: false, filterable: true
										},
										{
											field: "ven_ord_prod_destino", title: 'Destino', width: 200, attributes:{ style: "text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Destino</div>',
											hidden: false, sortable: false, filterable: true
										},
										{
											field: "ven_ord_prod__ven_arc_tipo", title: 'Documento', width: 200, attributes:{ style: "text-align: center;" },
											headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Documento</div>',
											template: '<a onclick="modalVerPdf(#= ven_arc_id #, '+"'Archivo'"+');" class="ui icon # if(ven_arc_tipo == "Contrato") { # violet # } # # if(ven_arc_tipo == "Proforma") { # olive # } # # if(ven_arc_tipo == "Harina") { # purple # } # label"><i class="file pdf icon"></i> #= ven_arc_tipo #</a>',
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
													template: '<a class="ui red icon label" data-content="PDF" data-variation="tiny red" data-position="top right" onclick="modalVerPdf('+"'"+'directorio=#= ven_ord_prod_v_directorio #'+"'"+','+"'"+'OP-#= ven_arc_numero #-#= ven_ord_prod_cliente # # if(ven_ord_prod_v_orden != 0) { # (Rev #= ven_ord_prod_v_orden #) # } #'+"'"+');"><i class="file pdf icon"></i></a>',
													template: '<a class="ui red icon label" data-content="PDF" data-variation="tiny red" data-position="top right" onclick="modalVerPdf(#= ven_ord_prod_v_id #, '+"'OrdenProduccionVersion'"+');"><i class="file pdf icon"></i></a>',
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
													template: '<div class="ui label"> # if(ven_ord_prod_v_orden == 0){ # Versión Original # } else { # Revisión #= ven_ord_prod_v_orden # # } # </div>',
													hidden: false, sortable: false, filterable: true
												},
												{
													field: "ven_ord_prod_v_estado", title: 'Estado', width: 300, attributes:{ style: "text-align: center;" },
													headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Estado</div>',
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

										TableKendo({
											variable: tabRegistro,
											input: $("#Listado" + tabRegistro),
											height: "calc(100%)",
											url: '/ventas/wsg/procesos-venta/listado-datos',
											template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroCuenta();"><i class="plus icon"></i> Nueva Cuenta </a>'+
													'<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabRegistro +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>',
											parameterMap: function(options){
												
												let params = JSON.stringify($.makeArray(options));
												
												options = {};
												options.params = params;
												options.table = 'Cuenta';
												
												return options;
											},
											fields: {
												id: 'ven_cuent_id',
												fields: {
													ven_cuent_nombre: { type: "string", editable: false },
													ven_cuent_numero: { type: "string", editable: false },
													ven_cuent_code_swift: { type: "string", editable: false },
													ven_cuent_banco_nombre: { type: "string", editable: false }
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
															template: '<a class="ui blue icon label" data-content="Editar" data-variation="tiny blue" data-position="left center" onclick="modalEditarCuenta(#= ven_cuent_id #);"><i class="edit outline icon"></i></a>'+
																	'<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="modalEliminarCuenta(#= ven_cuent_id #);"><i class="trash icon"></i></a>',
															hidden: false, sortable: false, filterable: false
														}
													]
												},
												{
													title: "",
													headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Cuentas</div>',
													headerAttributes: { style: "background: white; text-align: center; color: blue;"},
													columns: [
														{
															field: "ven_cuent_nombre", title: 'Nombre', width: 300, attributes:{ style: "text-align: center;" },
															headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Nombre</div>',
															hidden: false, sortable: false, filterable: true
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
												
											}
										});

										break;
									case 'Empresa':
						
										TableKendo({
											variable: tabRegistro,
											input: $("#Listado" + tabRegistro),
											height: "calc(100%)",
											url: '/ventas/wsg/procesos-venta/listado-datos',
											template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroEmpresa();"><i class="plus icon"></i> Nueva Empresa </a>'+
													'<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabRegistro +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>',
											parameterMap: function(options){
												
												let params = JSON.stringify($.makeArray(options));
												
												options = {};
												options.params = params;
												options.table = 'Empresa';
												
												return options;
											},
											fields: {
												id: 'ven_emp_id',
												fields: {
													ven_emp_nombre: { type: "string", editable: false },
													ven_emp_numero_identificacion: { type: "string", editable: false },
													ven_emp_pais: { type: "string", editable: false }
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
															template: '<a class="ui blue icon label" data-content="Editar" data-variation="tiny blue" data-position="left center" onclick="modalEditarEmpresa(#= ven_emp_id #);"><i class="edit outline icon"></i></a>'+
																	'<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="modalEliminarEmpresa(#= ven_emp_id #);"><i class="trash icon"></i></a>',
															hidden: false, sortable: false, filterable: false
														}
													]
												},
												{
													title: "",
													headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Empresas</div>',
													headerAttributes: { style: "background: white; text-align: center; color: blue;"},
													columns: [
														{
															field: "ven_emp_nombre", title: 'Nombre', width: 300, attributes:{ style: " text-align: center;" },
															headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Nombre</div>',
															hidden: false, sortable: false, filterable: true
														},
														{
															field: "ven_emp_numero_identificacion", title: 'Identificación', width: 300, attributes:{ style: " text-align: center;" },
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
												
											}
											
										});
										
										break;
									case 'Producto':
										
										TableKendo({
											variable: tabRegistro,
											input: $("#Listado" + tabRegistro),
											height: "calc(100%)",
											url: '/ventas/wsg/procesos-venta/listado-datos',
											template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroProducto();"><i class="plus icon"></i> Nuevo Producto </a>'+
													'<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabRegistro +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>',
											parameterMap: function(options){
												
												let params = JSON.stringify($.makeArray(options));
												
												options = {};
												options.params = params;
												options.table = 'Producto';
												
												return options;
											},
											fields: {
												id: 'ven_prod_id',
												fields: {
													ven_prod_titulo: { type: "string", editable: false },
													ven_prod_nombre: { type: "string", editable: false },
													ven_prod_descripcion: { type: "string", editable: false }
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
															template: '<a class="ui blue icon label" data-content="Editar" data-variation="tiny blue" data-position="left center" onclick="modalEditarProducto(#= ven_prod_id #);"><i class="edit outline icon"></i></a>'+
																	'<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="modalEliminarProducto(#= ven_prod_id #);"><i class="trash icon"></i></a>',
															hidden: false, sortable: false, filterable: false
														}
													]
												},
												{
													title: "",
													headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Productos</div>',
													headerAttributes: { style: "background: white; text-align: center; color: blue;"},
													columns: [
														{
															field: "ven_prod_titulo", title: 'Título', width: 300, attributes:{ style: "white-space:nowrap; overflow: hidden; text-overflow: ellipsis;"},
															headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Título</div>',
															hidden: false, sortable: false, filterable: true
														},
														{
															field: "ven_prod_nombre", title: 'Nombre', width: 300, attributes:{ style: "white-space:nowrap; overflow: hidden; text-overflow: ellipsis;"},
															headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Nombre</div>',
															hidden: false, sortable: false, filterable: true
														},
														{
															field: "ven_prod_talla", title: 'Talla', width: 200, attributes:{ style: "white-space:nowrap; overflow: hidden; text-overflow: ellipsis;"},
															headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Talla</div>',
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
												
											}
										});
										
										break;
									case 'Puerto':

										TableKendo({
											variable: tabRegistro,
											input: $("#Listado" + tabRegistro),
											height: "calc(100%)",
											url: '/ventas/wsg/procesos-venta/listado-datos',
											template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroPuerto();"><i class="plus icon"></i> Nuevo Puerto </a>'+
													'<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabRegistro +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>',
											parameterMap: function(options){
												
												let params = JSON.stringify($.makeArray(options));
												
												options = {};
												options.params = params;
												options.table = 'Puerto';
												
												return options;
											},
											fields: {
												id: 'ven_prt_id',
												fields: {
													ven_prt_nombre: { type: "string", editable: false },
													ven_prt_ciudad: { type: "string", editable: false },
													ven_prt_pais: { type: "string", editable: false },
													ven_prt_pais_code: { type: "string", editable: false }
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
															template: '<a class="ui blue icon label" data-content="Editar" data-variation="tiny blue" data-position="left center" onclick="modalEditarPuerto(#= ven_prt_id #);"><i class="edit outline icon"></i></a>'+
																	'<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="modalEliminarPuerto(#= ven_prt_id #);"><i class="trash icon"></i></a>',
															hidden: false, sortable: false, filterable: false
														}
													]
												},
												{
													title: "",
													headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Puertos</div>',
													headerAttributes: { style: "background: white; text-align: center; color: blue;"},
													columns: [
														{
															field: "ven_prt_nombre", title: 'Nombre', width: 300, attributes:{ style: "text-align: center;" },
															headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Nombre</div>',
															hidden: false, sortable: false, filterable: true
														},
														{
															field: "ven_prt_pais", title: 'Pais', width: 500, attributes:{ style: "text-align: center; white-space:nowrap; overflow: hidden; text-overflow: ellipsis;" },
															headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Pais</div>',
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
									case 'Unidad':

										TableKendo({
											variable: tabRegistro,
											input: $("#Listado" + tabRegistro),
											height: "calc(100%)",
											url: '/ventas/wsg/procesos-venta/listado-datos',
											template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroUnidad();"><i class="plus icon"></i> Nueva Unidad </a>'+
													'<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabRegistro +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>',
											parameterMap: function(options){
												
												let params = JSON.stringify($.makeArray(options));
												
												options = {};
												options.params = params;
												options.table = 'Unidad';
												
												return options;
											},
											fields: {
												id: 'ven_uni_id',
												fields: {
													ven_uni_descripcion: { type: "string", editable: false }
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
															template: '<a class="ui blue icon label" data-content="Editar" data-variation="tiny blue" data-position="left center" onclick="modalEditarUnidad(#= ven_uni_id #);"><i class="edit outline icon"></i></a>'+
																	'<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="modalEliminarUnidad(#= ven_uni_id #);"><i class="trash icon"></i></a>',
															hidden: false, sortable: false, filterable: false
														}
													]
												},
												{
													title: "",
													headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Unidades</div>',
													headerAttributes: { style: "background: white; text-align: center; color: blue;"},
													columns: [
														{
															field: "ven_uni_descripcion", title: 'Nombre', width: 300, attributes:{ style: "text-align: center;" },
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
									case 'Identificacion':

										TableKendo({
											variable: tabRegistro,
											input: $("#Listado" + tabRegistro),
											height: "calc(100%)",
											url: '/ventas/wsg/procesos-venta/listado-datos',
											template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroIdentificacion();"><i class="plus icon"></i> Nuevo Tipo Identificación </a>'+
													'<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabRegistro +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>',
											parameterMap: function(options){
												
												let params = JSON.stringify($.makeArray(options));
												
												options = {};
												options.params = params;
												options.table = 'Identificacion';
												
												return options;
											},
											fields: {
												id: 'ven_ide_id',
												fields: {
													ven_ide_descripcion: { type: "string", editable: false }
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
															template: '<a class="ui blue icon label" data-content="Editar" data-variation="tiny blue" data-position="left center" onclick="modalEditarIdentificacion(#= ven_ide_id #);"><i class="edit outline icon"></i></a>'+
																	'<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="modalEliminarIdentificacion(#= ven_ide_id #);"><i class="trash icon"></i></a>',
															hidden: false, sortable: false, filterable: false
														}
													]
												},
												{
													title: "",
													headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Tipos de Identificación</div>',
													headerAttributes: { style: "background: white; text-align: center; color: blue;"},
													columns: [
														{
															field: "ven_ide_descripcion", title: 'Nombre', width: 300, attributes:{ style: "text-align: center;" },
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
									case 'Incotermino':

										TableKendo({
											variable: tabRegistro,
											input: $("#Listado" + tabRegistro),
											height: "calc(100%)",
											url: '/ventas/wsg/procesos-venta/listado-datos',
											template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroIncotermino();"><i class="plus icon"></i> Nuevo Incoterm </a>'+
													'<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabRegistro +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>',
											parameterMap: function(options){
												
												let params = JSON.stringify($.makeArray(options));
												
												options = {};
												options.params = params;
												options.table = 'Incotermino';
												
												return options;
											},
											fields: {
												id: 'ven_inc_id',
												fields: {
													ven_inc_descripcion: { type: "string", editable: false }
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
															template: '<a class="ui blue icon label" data-content="Editar" data-variation="tiny blue" data-position="left center" onclick="modalEditarIncotermino(#= ven_inc_id #);"><i class="edit outline icon"></i></a>'+
																	'<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="modalEliminarIncotermino(#= ven_inc_id #);"><i class="trash icon"></i></a>',
															hidden: false, sortable: false, filterable: false
														}
													]
												},
												{
													title: "",
													headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Incoterminos</div>',
													headerAttributes: { style: "background: white; text-align: center; color: blue;"},
													columns: [
														{
															field: "ven_inc_descripcion", title: 'Descripcion', width: 300, attributes:{ style: "text-align: center;" },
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
									case 'CondicionAdicional':

										TableKendo({
											variable: tabRegistro,
											input: $("#Listado" + tabRegistro),
											height: "calc(100%)",
											url: '/ventas/wsg/procesos-venta/listado-datos',
											template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroCondicionAdicional();"><i class="plus icon"></i> Nueva Condicion Adicional </a>'+
													'<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabRegistro +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>',
											parameterMap: function(options){
												
												let params = JSON.stringify($.makeArray(options));
												
												options = {};
												options.params = params;
												options.table = 'CondicionAdicional';
												
												return options;
											},
											fields: {
												id: 'ven_cond_adc_id',
												fields: {
													ven_cond_adc_descripcion: { type: "string", editable: false }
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
															template: '<a class="ui blue icon label" data-content="Editar" data-variation="tiny blue" data-position="left center" onclick="modalEditarCondicionAdicional(#= ven_cond_adc_id #);"><i class="edit outline icon"></i></a>'+
																	'<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="modalEliminarCondicionAdicional(#= ven_cond_adc_id #);"><i class="trash icon"></i></a>',
															hidden: false, sortable: false, filterable: false
														}
													]
												},
												{
													title: "",
													headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Condiciones Adicionales</div>',
													headerAttributes: { style: "background: white; text-align: center; color: blue;"},
													columns: [
														{
															field: "ven_cond_adc_descripcion", title: 'Descripcion', width: 300, attributes:{ style: "text-align: center;" },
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
									case 'CondicionEspecial':

										TableKendo({
											variable: tabRegistro,
											input: $("#Listado" + tabRegistro),
											height: "calc(100%)",
											url: '/ventas/wsg/procesos-venta/listado-datos',
											template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroCondicionEspecial();"><i class="plus icon"></i> Nueva Condicion Especial </a>'+
													'<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabRegistro +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>',
											parameterMap: function(options){
												
												let params = JSON.stringify($.makeArray(options));
												
												options = {};
												options.params = params;
												options.table = 'CondicionEspecial';
												
												return options;
											},
											fields: {
												id: 'ven_cond_esp_id',
												fields: {
													ven_cond_esp_descripcion: { type: "string", editable: false }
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
															template: '<a class="ui blue icon label" data-content="Editar" data-variation="tiny blue" data-position="left center" onclick="modalEditarCondicionEspecial(#= ven_cond_esp_id #);"><i class="edit outline icon"></i></a>'+
																	'<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="modalEliminarCondicionEspecial(#= ven_cond_esp_id #);"><i class="trash icon"></i></a>',
															hidden: false, sortable: false, filterable: false
														}
													]
												},
												{
													title: "",
													headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Condiciones Especiales</div>',
													headerAttributes: { style: "background: white; text-align: center; color: blue;"},
													columns: [
														{
															field: "ven_cond_esp_descripcion", title: 'Descripcion', width: 300, attributes:{ style: "white-space:nowrap; overflow: hidden; text-overflow: ellipsis;"},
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
									case 'Direccion':

										TableKendo({
											variable: tabRegistro,
											input: $("#Listado" + tabRegistro),
											height: "calc(100%)",
											url: '/ventas/wsg/procesos-venta/listado-datos',
											template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroDireccion();"><i class="plus icon"></i> Nueva Dirección </a>'+
													'<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabRegistro +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>',
											parameterMap: function(options){
												
												let params = JSON.stringify($.makeArray(options));
												
												options = {};
												options.params = params;
												options.table = 'Direccion';
												
												return options;
											},
											fields: {
												id: 'ven_dir_id',
												fields: {
													ven_dir_descripcion: { type: "string", editable: false }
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
															template: '<a class="ui blue icon label" data-content="Editar" data-variation="tiny blue" data-position="left center" onclick="modalEditarDireccion(#= ven_dir_id #);"><i class="edit outline icon"></i></a>'+
																	'<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="modalEliminarDireccion(#= ven_dir_id #);"><i class="trash icon"></i></a>',
															hidden: false, sortable: false, filterable: false
														}
													]
												},
												{
													title: "",
													headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Dirección</div>',
													headerAttributes: { style: "background: white; text-align: center; color: blue;"},
													columns: [
														{
															field: "ven_dir_descripcion", title: 'Descripcion', width: 300, attributes:{ style: "text-align: center;" },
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
									case 'Empaque':

										TableKendo({
											variable: tabRegistro,
											input: $("#Listado" + tabRegistro),
											height: "calc(100%)",
											url: '/ventas/wsg/procesos-venta/listado-datos',
											template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroEmpaque();"><i class="plus icon"></i> Nuevo Empaque </a>'+
													'<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabRegistro +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>',
											parameterMap: function(options){
												
												let params = JSON.stringify($.makeArray(options));
												
												options = {};
												options.params = params;
												options.table = 'Empaque';
												
												return options;
											},
											fields: {
												id: 'ven_epq_id',
												fields: {
													ven_epq_descripcion: { type: "string", editable: false }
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
															template: '<a class="ui blue icon label" data-content="Editar" data-variation="tiny blue" data-position="left center" onclick="modalEditarEmpaque(#= ven_epq_id #);"><i class="edit outline icon"></i></a>'+
																	'<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="modalEliminarEmpaque(#= ven_epq_id #);"><i class="trash icon"></i></a>',
															hidden: false, sortable: false, filterable: false
														}
													]
												},
												{
													title: "",
													headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Empaque</div>',
													headerAttributes: { style: "background: white; text-align: center; color: blue;"},
													columns: [
														{
															field: "ven_epq_descripcion", title: 'Descripcion', width: 300, attributes:{ style: "text-align: center;" },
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
									case 'Incotermino':

										TableKendo({
											variable: tabRegistro,
											input: $("#Listado" + tabRegistro),
											height: "calc(100%)",
											url: '/ventas/wsg/procesos-venta/listado-datos',
											template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroIncotermino();"><i class="plus icon"></i> Nuevo Incoterm </a>'+
													'<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabRegistro +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>',
											parameterMap: function(options){
												
												let params = JSON.stringify($.makeArray(options));
												
												options = {};
												options.params = params;
												options.table = 'Incotermino';
												
												return options;
											},
											fields: {
												id: 'ven_inc_id',
												fields: {
													ven_inc_descripcion: { type: "string", editable: false }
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
															template: '<a class="ui blue icon label" data-content="Editar" data-variation="tiny blue" data-position="left center" onclick="modalEditarIncotermino(#= ven_inc_id #);"><i class="edit outline icon"></i></a>'+
																	'<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="modalEliminarIncotermino(#= ven_inc_id #);"><i class="trash icon"></i></a>',
															hidden: false, sortable: false, filterable: false
														}
													]
												},
												{
													title: "",
													headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Incoterminos</div>',
													headerAttributes: { style: "background: white; text-align: center; color: blue;"},
													columns: [
														{
															field: "ven_inc_descripcion", title: 'Descripcion', width: 300, attributes:{ style: "text-align: center;" },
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
									case 'Responsable':

										TableKendo({
											variable: tabRegistro,
											input: $("#Listado" + tabRegistro),
											height: "calc(100%)",
											url: '/ventas/wsg/procesos-venta/listado-datos',
											template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroResponsable();"><i class="plus icon"></i> Nuevo Responsable </a>'+
													'<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabRegistro +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>',
											parameterMap: function(options){
												
												let params = JSON.stringify($.makeArray(options));
												
												options = {};
												options.params = params;
												options.table = 'Responsable';
												
												return options;
											},
											fields: {
												id: 'ven_resp_id',
												fields: {
													ven_resp_descripcion: { type: "string", editable: false }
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
															template: '<a class="ui blue icon label" data-content="Editar" data-variation="tiny blue" data-position="left center" onclick="modalEditarResponsable(#= ven_resp_id #);"><i class="edit outline icon"></i></a>'+
																	'<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="modalEliminarResponsable(#= ven_resp_id #);"><i class="trash icon"></i></a>',
															hidden: false, sortable: false, filterable: false
														}
													]
												},
												{
													title: "",
													headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Responsables</div>',
													headerAttributes: { style: "background: white; text-align: center; color: blue;"},
													columns: [
														{
															field: "ven_resp_descripcion", title: 'Descripcion', width: 300, attributes:{ style: "text-align: center;" },
															headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Nombre</div>',
															hidden: false, sortable: false, filterable: true
														},
														{
															field: "ven_resp_area", title: 'Área', width: 300, attributes:{ style: "text-align: center;" },
															headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Área</div>',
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
									case 'Documento':

										TableKendo({
											variable: tabRegistro,
											input: $("#Listado" + tabRegistro),
											height: "calc(100%)",
											url: '/ventas/wsg/procesos-venta/listado-datos',
											template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroDocumento();"><i class="plus icon"></i> Nuevo Documento </a>'+
													'<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabRegistro +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>',
											parameterMap: function(options){
												
												let params = JSON.stringify($.makeArray(options));
												
												options = {};
												options.params = params;
												options.table = 'Documento';
												
												return options;
											},
											fields: {
												id: 'ven_doc_id',
												fields: {
													ven_doc_descripcion: { type: "string", editable: false }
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
															template: '<a class="ui blue icon label" data-content="Editar" data-variation="tiny blue" data-position="left center" onclick="modalEditarDocumento(#= ven_doc_id #);"><i class="edit outline icon"></i></a>'+
																	'<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="modalEliminarDocumento(#= ven_doc_id #);"><i class="trash icon"></i></a>',
															hidden: false, sortable: false, filterable: false
														}
													]
												},
												{
													title: "",
													headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Documentos</div>',
													headerAttributes: { style: "background: white; text-align: center; color: blue;"},
													columns: [
														{
															field: "ven_doc_descripcion", title: 'Descripcion', width: 300, attributes:{ style: "text-align: center;" },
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
									case 'Detalle':

										TableKendo({
											variable: tabRegistro,
											input: $("#Listado" + tabRegistro),
											height: "calc(100%)",
											url: '/ventas/wsg/procesos-venta/listado-datos',
											template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroDetalle();"><i class="plus icon"></i> Nueva Forma de Pago </a>'+
													'<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabRegistro +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>',
											parameterMap: function(options){
												
												let params = JSON.stringify($.makeArray(options));
												
												options = {};
												options.params = params;
												options.table = 'Detalle';
												
												return options;
											},
											fields: {
												id: 'ven_det_id',
												fields: {
													ven_det_descripcion: { type: "string", editable: false }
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
															template: '<a class="ui blue icon label" data-content="Editar" data-variation="tiny blue" data-position="left center" onclick="modalEditarDetalle(#= ven_det_id #);"><i class="edit outline icon"></i></a>'+
																	'<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="modalEliminarDetalle(#= ven_det_id #);"><i class="trash icon"></i></a>',
															hidden: false, sortable: false, filterable: false
														}
													]
												},
												{
													title: "",
													headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Forma de Pago</div>',
													headerAttributes: { style: "background: white; text-align: center; color: blue;"},
													columns: [
														{
															field: "ven_det_descripcion", title: 'Nombre', width: 300, attributes:{ style: "text-align: center;" },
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
									case 'Indicacion':

										TableKendo({
											variable: tabRegistro,
											input: $("#Listado" + tabRegistro),
											height: "calc(100%)",
											url: '/ventas/wsg/procesos-venta/listado-datos',
											template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroIndicacion();"><i class="plus icon"></i> Nueva Indicacion </a>'+
													'<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabRegistro +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>',
											parameterMap: function(options){
												
												let params = JSON.stringify($.makeArray(options));
												
												options = {};
												options.params = params;
												options.table = 'Indicacion';
												
												return options;
											},
											fields: {
												id: 'ven_ind_id',
												fields: {
													ve_ind_codigo: { type: "string", editable: false },
													ven_ind_descripcion: { type: "string", editable: false }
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
															template: '<a class="ui blue icon label" data-content="Editar" data-variation="tiny blue" data-position="left center" onclick="modalEditarIndicacion(#= ven_ind_id #);"><i class="edit outline icon"></i></a>'+
																	'<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="modalEliminarIndicacion(#= ven_ind_id #);"><i class="trash icon"></i></a>',
															hidden: false, sortable: false, filterable: false
														}
													]
												},
												{
													title: "",
													headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Indicaciones</div>',
													headerAttributes: { style: "background: white; text-align: center; color: blue;"},
													columns: [
														{
															field: "", title: 'Descripcion', width: 300,
															headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Descripción</div>',
															template: '<code>#= ven_ind_descripcion #</code>',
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
									case 'Comentario':

										TableKendo({
											variable: tabRegistro,
											input: $("#Listado" + tabRegistro),
											height: "calc(100%)",
											url: '/ventas/wsg/procesos-venta/listado-datos',
											template: '<a class="ui looping pulsating transition teal icon label" onclick="modalRegistroComentario();"><i class="plus icon"></i> Nuevo Comentario </a>'+
													'<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabRegistro +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>',
											parameterMap: function(options){
												
												let params = JSON.stringify($.makeArray(options));
												
												options = {};
												options.params = params;
												options.table = 'Comentario';
												
												return options;
											},
											fields: {
												id: 'ven_com_id',
												fields: {
													ven_com_codigo: { type: "string", editable: false },
													ven_com_descripcion: { type: "string", editable: false }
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
															template: '<a class="ui blue icon label" data-content="Editar" data-variation="tiny blue" data-position="left center" onclick="modalEditarComentario(#= ven_com_id #);"><i class="edit outline icon"></i></a>'+
																	'<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="modalEliminarComentario(#= ven_com_id #);"><i class="trash icon"></i></a>',
															hidden: false, sortable: false, filterable: false
														}
													]
												},
												{
													title: "",
													headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Comentarios</div>',
													headerAttributes: { style: "background: white; text-align: center; color: blue;"},
													columns: [
														{
															field: "", title: 'Descripcion', width: 300,
															headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Descripción</div>',
															template: '<code>#= ven_com_descripcion #</code>',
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

								}

							}
						});

						break;
				}
			}
		});
		
	}

	function toastDescarga(id, table, modal){

		if(id == undefined || id == null || id == '') return;

		let loading = modal.dimmer({
			closable: false,
			displayLoader: true,
			loaderVariation: 'slow blue medium elastic',
			loaderText: 'Preparando Archivo...'
		}).dimmer('show');

		$.ajax({
			method: 'post',
			url: '/ventas/wsg/procesos-venta/seleccionar-datos',
			data: { id: id, table: table }
		}).done(function(jsn){

			let nombreArchivo = '';

			(table == 'Archivo') ? nombreArchivo =  jsn.datosArchivo.ven_arc_numero + '-' + jsn.datosArchivo.ven_arc_comprador_nombre + ((jsn.datosArchivo.ven_arc_v_orden.split(",").at(-1) != 0) ? ' (Rev '+ jsn.datosArchivo.ven_arc_v_orden.split(",").at(-1) +')' : '') + '.pdf' : '';
			(table == 'OrdenProduccion') ? nombreArchivo =  'OP-'+jsn.datosOrdenProduccion.ven_arc_numero + '-' + jsn.datosOrdenProduccion.ven_ord_prod_cliente + ((jsn.datosOrdenProduccion.ven_ord_prod_v_orden.split(",").at(-1) != 0) ? ' (Rev '+ jsn.datosOrdenProduccion.ven_ord_prod_v_orden.split(",").at(-1) +')' : '') + '.pdf' : '';

			(table == 'ArchivoVersion') ? nombreArchivo =  jsn.datosArchivoVersion.ven_arc_numero + '-' + jsn.datosArchivoVersion.ven_arc_comprador_nombre + ((jsn.datosArchivoVersion.ven_arc_v_orden != 0) ? ' (Rev '+ jsn.datosArchivoVersion.ven_arc_v_orden +')' : '') + '.pdf' : '';
			(table == 'OrdenProduccionVersion') ? nombreArchivo =  'OP-'+jsn.datosOrdenProduccionVersion.ven_arc_numero + '-' + jsn.datosOrdenProduccionVersion.ven_ord_prod_cliente + ((jsn.datosOrdenProduccionVersion.ven_ord_prod_v_orden != 0) ? ' (Rev '+ jsn.datosOrdenProduccionVersion.ven_ord_prod_v_orden +')' : '') + '.pdf' : '';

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

	function modalVerPdf(id, table){

		let modalPdf = $.modal({
			closable: false,
			closeIcon: true,
			content: '<div id="generalPdfViewer"></div>',
			classContent: 'scrolling',
			onShow: function(){

				$(this).css('max-height', '100%');
				$(this).css('height', '90%');
				$(this).find('.content').css('height', '100%');
				$(this).find('.content').css('max-height', 'calc(100% - 70px)');
				$(this).find('.content').css('padding', 'unset');

				kendoPdfViewer({ input: $(this).find("#generalPdfViewer"), items: ["search","spacer", { type: "button", icon: 'download', click: function () { toastDescarga(id, table, modalPdf) } },  "spacer", { type: "button", text: 'x', click: function () { modalPdf.modal('hide') } }], scale: 100 });

				let pdfviewer = $(this).find("#generalPdfViewer").data("kendoPDFViewer");

		 		pdfviewer.fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?"+ table +"="+id);

			},
			onHidden: function(){

				$(this).find("#generalPdfViewer").data("kendoPDFViewer").destroy();
				$(this).find("#generalPdfViewer").remove();

			}
		}).modal('show');

	}


	/*           Funciones para gestion de los datos a usar           */
	//--------------------- Funciones Cuenta -------------------------//

	function modalFuncionalidadCuenta(){

		$("#modalRegistroCuenta #menuRegistro .item").tab({
			ignoreFirstLoad: true,
			onFirstLoad: function(tabPath, parameterArray, historyEvent){

				switch(tabPath){
					case 'RegistroCuenta':

						FormValidation({ form: $(this).find('#formRegistroCuenta'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'Cuenta', modal: $("#modalRegistroCuenta"), grid: $("#ListadoCuenta") });

						InputSearch({ input: $("#modalRegistroCuenta #searchEmpresa"), url: "/ventas/wsg/procesos-venta/listado-datos?q={query}&table=Empresa", title: "ven_emp_nombre", onSelect: function(result, response){

						}, preserveHTML: true, cache: true, automatic: true, minCharacters: 3 });

					break;
					
				}
			}
		});


	}

	function modalRegistroCuenta(){

		$("#modalRegistroCuenta").dimmer('show');
		
		$("#modalRegistroCuenta").modal({
			autofocus: false,
			closable: true,
			onShow: function(){

				modalFuncionalidadCuenta();
				
			},
			onVisible: function(){

				$(this).dimmer('hide');

			},
			onApprove: function(e){
				
				$(this).find('#formRegistroCuenta').submit();
				return false;
			}
		}).modal('show');
		
	}

	function modalEditarCuenta(id){
		
		let loading = $('#ContenedorPrincipalVentas').dimmer({
			closable: true,
			displayLoader: true,
			loaderVariation: 'slow blue medium elastic',
			loaderText: 'Cargando...'
		}).dimmer('show');
		
		$.ajax({
			method: 'post',
			url: '/ventas/wsg/procesos-venta/seleccionar-datos',
			data: { id: id, table: 'Cuenta' }
		}).done(function(jsn){
			
			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}
			
			if(jsn.status == 2){
				
				$("#modalRegistroCuenta").modal({
					autofocus: false,
					closable: true,
					onShow: function(){

						modalFuncionalidadCuenta();
						
						FormValidation({ form: $(this).find('#formRegistroCuenta'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'Cuenta', modal: $(this), grid: $("#ListadoCuenta") });

						$(this).find('#formRegistroCuenta').form('clear');

						let formNames = $(this).find('#formRegistroCuenta').serializeArray(); // obtiene todos inputs y values que tengan asignado un name

						$.each(formNames, function(index, element){
			
							$('#modalRegistroCuenta #formRegistroCuenta').form('set value', element.name, jsn.datosCuenta[element.name]);

						});
						
					},
					onHide: function(){
						
						$(this).find('#formRegistroCuenta').form('clear');
						
					},
					onApprove: function(e){
						
						$(this).find('#formRegistroCuenta').submit();
						return false;
					}
				}).modal('show');
				
			}
			
			loading.dimmer('hide');
			
		});
		
	}

	function modalEliminarCuenta(id){

		ModalAcciones({ title: 'Confirmar Eliminar Cuenta', url: '/ventas/wsg/procesos-venta/eliminar-datos', data: { id: id, table: 'Cuenta' }, kendo: $("#ListadoCuenta")});
		
	}

	//-----------------------------------------------------------------// 

	//---------------------- funciones Empresa ------------------------//

	function modalFuncionalidaEmpresa(){

		$("#modalRegistroEmpresa #menuRegistro .item").tab({
			ignoreFirstLoad: true,
			onFirstLoad: function(tabPath, parameterArray, historyEvent){

				switch(tabPath){
					case 'RegistroEmpresa':

						

						SubirArchivosTemporales($("#modalRegistroEmpresa #NI_fileImageFirmaEmpresa"), ['.png','jpg','jpeg'], $("#modalRegistroEmpresa #formRegistroEmpresaFirmaImagen"));
						SubirArchivosTemporales($("#modalRegistroEmpresa #NI_fileImageSelloEmpresa"), ['.png','jpg','jpeg'], $("#modalRegistroEmpresa #formRegistroEmpresaSelloImagen"));

						//Form Empresa

						FormValidation({ form: $('#modalRegistroEmpresa #formRegistroEmpresa'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'Empresa', modal: $("#modalRegistroEmpresa"), grid: $("#ListadoEmpresa"), 
						rules:{ 
							correo: {
								identifier : 'ven_emp_contacto_correo_segundo',
								optional   : true,
								rules: [
									{
										type   : 'email'
									}
								]
							}
						}});

						//Form Empresa Firma Imagen

						FormValidation({ form: $('#modalRegistroEmpresa #formRegistroEmpresaFirmaImagen'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'EmpresaFirma', modal: $("#modalRegistroEmpresa"), closeModal: false, success: function(jsn){
							
							$("#modalRegistroEmpresa #formRegistroEmpresaFirmaImagen input[name='ven_emp_firm_img__ven_emp_id']").val(jsn.empresa);
							
							$("#modalRegistroEmpresa #ListadoViewEmpresaFirmaImagen").data('kendoListView').dataSource.transport.parameterMap = function(options){ 
								
								let params = JSON.stringify($.makeArray(options));
								
								options = {};
								options.params = params;
								options.table = 'EmpresaFirma';
								options.empresa = jsn.empresa;
								
								return options;
								
							};
							
							$("#modalRegistroEmpresa #ListadoViewEmpresaFirmaImagen").data('kendoListView').dataSource.read();
							$("#modalRegistroEmpresa #NI_fileImageFirmaEmpresa").data("kendoUpload").clearAllFiles();

						}});

						InputSearch({ input: $("#modalRegistroEmpresa #searchEmpresaTipoIdentificacion"), url: "/ventas/wsg/procesos-venta/listado-datos?q={query}&table=Identificacion", title: "ven_ide_descripcion", preserveHTML: true, cache: true, automatic: true, minCharacters: 1 });

						kendoListView({ 
							variable: 'EmpresaFirmaImagen',
							input: $("#modalRegistroEmpresa #ListadoViewEmpresaFirmaImagen"), 
							url: '/ventas/wsg/procesos-venta/listado-datos',
							height: 'calc(100% - 50px)',
							autoBind: false,
							template: '<div class="EmpresaFirmaImagen" class="ui medium image" ><img style="border: 1px # if(ven_emp_firm_img_principal == 1){ # double blue;" class="ui looping pulsating blue transition" # } else { # dotted gray;" # } #  data-id="#= ven_emp_firm_img_id #" class="ui image" src="/svc/get-file/#= ven_emp_firm_img_temp #"></div>',
							parameterMap: function(options){
								let params = JSON.stringify($.makeArray(options));
								
								options = {};
								options.params = params;
								options.table = 'EmpresaFirma';
								return options;
							},
							dataBound: function(){

								$(".EmpresaFirmaImagen img").off('click').on('click', function(){

									let src = $(this).attr('src');
									let dataId = $(this).data('id');

									$.toast({
										showProgress: 'top',
										progressUp: true,
										message: '<img src="' + src + '">',
										displayTime: 3000,
										class: 'white',
										classActions: 'top attached',
										actions:	[{
											text: 'Eliminar',
											icon: 'trash',
											class: 'red',
											click: function() {

												$.ajax({
													method: 'post',
													url: '/ventas/wsg/procesos-venta/eliminar-datos',
													data: { id: dataId, table: 'EmpresaFirma' }
												}).done(function(jsn){
													
													$.toast({
														class: (jsn.status == 1) ? 'error' : 'success',
														message: (jsn.status == 1) ? jsn.error : jsn.success,
														displayTime: 5000,
														showProgress: 'bottom',
														classProgress: 'black'
													});
													
													if(jsn.status == 2){
														
														$("#modalRegistroEmpresa #ListadoViewEmpresaFirmaImagen").data('kendoListView').dataSource.read();
														
													}

												});
												
											}
										},
										{
											text: 'Principal',
											icon: 'star',
											class: 'yellow',
											click: function() {

												$.ajax({
													method: 'post',
													url: '/ventas/wsg/procesos-venta/registro-datos',
													data: { datos: JSON.stringify({'ven_emp_firm_img_id': dataId, 'ven_emp_firm_img_principal': 1}), table: 'EmpresaFirma' }
												}).done(function(jsn){
													
													$.toast({
														class: (jsn.status == 1) ? 'error' : 'success',
														message: (jsn.status == 1) ? jsn.error : jsn.success,
														displayTime: 3000,
														showProgress: 'bottom',
														classProgress: 'black'
													});
													
													if(jsn.status == 2){
														
														$("#modalRegistroEmpresa #ListadoViewEmpresaFirmaImagen").data('kendoListView').dataSource.read();
														
													}

												});

											}
										}]
									});
								});
							}
						});

						//Form Empresa Sello Imagen

						FormValidation({ form: $('#modalRegistroEmpresa #formRegistroEmpresaSelloImagen'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'EmpresaSello', modal: $("#modalRegistroEmpresa"), closeModal: false, success: function(jsn){
							
							$("#modalRegistroEmpresa #formRegistroEmpresaSelloImagen input[name='ven_emp_sell_img__ven_emp_id']").val(jsn.empresa);
							
							$("#modalRegistroEmpresa #ListadoViewEmpresaSelloImagen").data('kendoListView').dataSource.transport.parameterMap = function(options){ 
								
								let params = JSON.stringify($.makeArray(options));
								
								options = {};
								options.params = params;
								options.table = 'EmpresaSello';
								options.empresa = jsn.empresa;
								
								return options;
							};
							
							$("#modalRegistroEmpresa #ListadoViewEmpresaSelloImagen").data('kendoListView').dataSource.read();
							$("#modalRegistroEmpresa #NI_fileImageSelloEmpresa").data("kendoUpload").clearAllFiles();

						}});

						kendoListView({ 
							variable: 'EmpresaSelloImagen',
							input: $("#modalRegistroEmpresa #ListadoViewEmpresaSelloImagen"), 
							url: '/ventas/wsg/procesos-venta/listado-datos',
							height: 'calc(100% - 40px)',
							autoBind: false,
							template: '<div class="EmpresaSelloImagen" class="ui medium image" ><img style="border: 1px # if(ven_emp_sell_img_principal == 1){ # double blue;" class="ui looping pulsating blue transition" # } else { # dotted gray;" # } #  data-id="#= ven_emp_sell_img_id #"  class="ui image" src="/svc/get-file/#= ven_emp_sell_img_temp #"></div>',
							parameterMap: function(options){
								let params = JSON.stringify($.makeArray(options));
								
								options = {};
								options.params = params;
								options.table = 'EmpresaSello';
								
								return options;
							},
							dataBound: function(){

								$(".EmpresaSelloImagen img").off('click').on('click', function(){

									let src = $(this).attr('src');
									let dataId = $(this).data('id');

									$.toast({
										showProgress: 'top',
										progressUp: true,
										message: '<img src="' + src + '">',
										displayTime: 3000,
										class: 'white',
										classActions: 'top attached',
										actions:	[{
											text: 'Eliminar',
											icon: 'trash',
											class: 'red',
											click: function() {

												$.ajax({
													method: 'post',
													url: '/ventas/wsg/procesos-venta/eliminar-datos',
													data: { id: dataId, table: 'EmpresaSello' }
												}).done(function(jsn){
													
													$.toast({
														class: (jsn.status == 1) ? 'error' : 'success',
														message: (jsn.status == 1) ? jsn.error : jsn.success,
														displayTime: 5000,
														showProgress: 'bottom',
														classProgress: 'black'
													});
													
													if(jsn.status == 2){
														
														$("#modalRegistroEmpresa #ListadoViewEmpresaSelloImagen").data('kendoListView').dataSource.read();
														
													}

												});
												
											}
										},
										{
											text: 'Principal',
											icon: 'star',
											class: 'yellow',
											click: function() {

												$.ajax({
													method: 'post',
													url: '/ventas/wsg/procesos-venta/registro-datos',
													data: { datos: JSON.stringify({'ven_emp_sell_img_id': dataId, 'ven_emp_sell_img_principal': 1}), table: 'EmpresaSello' }
												}).done(function(jsn){
													
													$.toast({
														class: (jsn.status == 1) ? 'error' : 'success',
														message: (jsn.status == 1) ? jsn.error : jsn.success,
														displayTime: 3000,
														showProgress: 'bottom',
														classProgress: 'black'
													});
													
													if(jsn.status == 2){
														
														$("#modalRegistroEmpresa #ListadoViewEmpresaSelloImagen").data('kendoListView').dataSource.read();
														
													}

												});

											}
										}]
									});
								});
							}
						});	

						break;
				}

			}

		});

	}
	
	function modalRegistroEmpresa(){

		$("#modalRegistroEmpresa").dimmer('show');
		
		$("#modalRegistroEmpresa").modal({
			autofocus: false,
			closable: true,
			onShow: function(){

				modalFuncionalidaEmpresa();
			},
			onVisible: function(){

				$(this).dimmer('hide');
				// form: formulario, url: envio de datos para el registro, modal: si es desde un modal, grid: si existe el grid que se actualize
			},
			onApprove: function(e){
				
				$(this).find('#formRegistroEmpresa').submit();
				return false;
			}
		}).modal('show');
		
	}
	
	function modalEditarEmpresa(id){
		
		let loading = $('#ContenedorPrincipalVentas').dimmer({
			closable: true,
			displayLoader: true,
			loaderVariation: 'slow blue medium elastic',
			loaderText: 'Cargando...'
		}).dimmer('show');
		
		$.ajax({
			method: 'post',
			url: '/ventas/wsg/procesos-venta/seleccionar-datos',
			data: { id: id, table: 'Empresa' }
		}).done(function(jsn){
			
			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}
			
			if(jsn.status == 2){
				
				$("#modalRegistroEmpresa").modal({
					autofocus: false,
					closable: true,
					onShow: function(){

						modalFuncionalidaEmpresa();

						$("#modalRegistroEmpresa").dimmer('show');

						// Primera parte formulario principal de la empresa

						$(this).find('#formRegistroEmpresa').form('clear');

						let formNames = $(this).find('#formRegistroEmpresa').serializeArray(); // obtiene todos inputs y values que tengan asignado un name

						$.each(formNames, function(index, element){
			
							$('#modalRegistroEmpresa #formRegistroEmpresa').form('set value', element.name, jsn.datosEmpresa[element.name]);

						});

						// parte imagenes de firmas de la empresa

						$("#modalRegistroEmpresa #formRegistroEmpresaFirmaImagen input[name='ven_emp_firm_img__ven_emp_id']").val(jsn.datosEmpresa.ven_emp_id);

						$("#modalRegistroEmpresa #ListadoViewEmpresaFirmaImagen").data('kendoListView').dataSource.transport.parameterMap = function(options){ 

							let params = JSON.stringify($.makeArray(options));
								
							options = {};
							options.params = params;
							options.table = 'EmpresaFirma';
							options.empresa = jsn.datosEmpresa.ven_emp_id;
							
							return options;
								
						};

						$("#modalRegistroEmpresa #ListadoViewEmpresaFirmaImagen").data('kendoListView').dataSource.read();

					

						// parte imagenes de sellos de la empresa

						$("#modalRegistroEmpresa #formRegistroEmpresaSelloImagen input[name='ven_emp_sell_img__ven_emp_id']").val(jsn.datosEmpresa.ven_emp_id);

						$("#modalRegistroEmpresa #ListadoViewEmpresaSelloImagen").data('kendoListView').dataSource.transport.parameterMap = function(options){ 

							let params = JSON.stringify($.makeArray(options));
								
							options = {};
							options.params = params;
							options.table = 'EmpresaSello';
							options.empresa = jsn.datosEmpresa.ven_emp_id;
								
							return options;
								
						};

						$("#modalRegistroEmpresa #ListadoViewEmpresaSelloImagen").data('kendoListView').dataSource.read();

					},
					onVisible: function(){

						$("#modalRegistroEmpresa").dimmer('hide');

					},
					onHide: function(){
						
						$("#modalRegistroEmpresa").dimmer('show');

					},
					onHidden: function(){

						$("#modalRegistroEmpresa").dimmer('hide');

						$(this).find('#formRegistroEmpresa').form('clear');
						$(this).find('#formRegistroEmpresa').form('set as clean');

						$(this).find('#formRegistroEmpresaFirmaImagen').form('clear');
						$(this).find('#formRegistroEmpresaFirmaImagen').form('set as clean');

						$("#modalRegistroEmpresa #ListadoViewEmpresaFirmaImagen").data('kendoListView').dataSource.data([]);

						$(this).find("#NI_fileImageFirmaEmpresa").data("kendoUpload").clearAllFiles();

						$(this).find('#formRegistroEmpresaSelloImagen').form('clear');
						$(this).find('#formRegistroEmpresaSelloImagen').form('set as clean');

						$("#modalRegistroEmpresa #ListadoViewEmpresaSelloImagen").data('kendoListView').dataSource.data([]);

						$(this).find("#NI_fileImageSelloEmpresa").data("kendoUpload").clearAllFiles();
						
					},
					onApprove: function(e){
						
						$(this).find('#formRegistroEmpresa').submit();
						return false;
					}
				}).modal('show');
				
			}
			
			loading.dimmer('hide');
			
		});
		
	}

	function modalEliminarEmpresa(id){

		ModalAcciones({ title: 'Confirmar Eliminar Empresa', url: '/ventas/wsg/procesos-venta/eliminar-datos', data: { id: id, table: 'Empresa' }, kendo: $("#ListadoEmpresa")});

	}

	//----------------------------------------------------------------//

	//--------------------- Funciones Producto -----------------------//

	function modalfuncionalidadProducto(){

		FormValidation({ form: $('#modalRegistroProducto #formRegistroProducto'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'Producto', modal: $("#modalRegistroProducto"), grid: $("#ListadoProducto") , success: function(jsn){
			
			$("#modalRegistroProducto #formRegistroProducto #ListadoProductoStarsoft").data('kendoDropDownList').value(-1);
			
		}});

		kendoDropDownList({ input: $("#modalRegistroProducto #formRegistroProducto #ListadoProductoStarsoft"), text: 'art_nombre', value: 'art_id', url: '/ventas/wsg/procesos-venta/listado-datos', table: 'ArticuloEmpresa', option: "-Seleccione-", label: "Seleccionar Producto Starsoft", fields: { id: 'art_id'}});

	}
	
	function modalRegistroProducto(){
		
		$("#modalRegistroProducto").modal({
			autofocus: false,
			closable: true,
			onShow: function(){

				modalfuncionalidadProducto();
				// form: formulario, url: envio de datos para el registro, modal: si es desde un modal, grid: si existe el grid que se actualize
			},
			onApprove: function(e){
				
				$(this).find('#formRegistroProducto').submit();
				return false;
			}
		}).modal('show');
		
	}
	
	function modalEditarProducto(id){
		
		let loading = $('#ContenedorPrincipalVentas').dimmer({
			closable: true,
			displayLoader: true,
			loaderVariation: 'slow blue medium elastic',
			loaderText: 'Cargando...'
		}).dimmer('show');
		
		$.ajax({
			method: 'post',
			url: '/ventas/wsg/procesos-venta/seleccionar-datos',
			data: { id: id, table: 'Producto' }
		}).done(function(jsn){
			
			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}
			
			if(jsn.status == 2){
				
				$("#modalRegistroProducto").modal({
					autofocus: false,
					closable: true,
					onShow: function(){
						
						modalfuncionalidadProducto();

						$(this).find('#formRegistroProducto').form('clear');

						let formNames = $(this).find('#formRegistroProducto').serializeArray(); // obtiene todos inputs y values que tengan asignado un name

						$.each(formNames, function(index, element){
			
							$('#modalRegistroProducto #formRegistroProducto').form('set value', element.name, jsn.datosProducto[element.name]);

						});

						let productoStarsoft = $('#modalRegistroProducto #formRegistroProducto select[name="ven_prod__art_id"]').data("kendoDropDownList");

						if(!productoStarsoft.dataSource.get(jsn.datosProducto['ven_prod__art_id'])){

							productoStarsoft.readonly();

							productoStarsoft.dataSource.read().then(function() {

								productoStarsoft.dataSource.add({ art_nombre: jsn.datosProducto['art_nombre'], art_id: jsn.datosProducto['art_id']});
								productoStarsoft.value(jsn.datosProducto['art_id']);
								productoStarsoft.readonly(false);

							});							

						}

						productoStarsoft.value(jsn.datosProducto['art_id']);
						
					},
					onHide: function(){
						
						$(this).find('#formRegistroProducto').form('clear');
						
					},
					onHidden: function(){

						$("#modalRegistroProducto #formRegistroProducto #ListadoProductoStarsoft").data('kendoDropDownList').value(-1);

					},
					onApprove: function(e){
						
						$(this).find('#formRegistroProducto').submit();
						return false;
					}
				}).modal('show');
				
			}
			
			loading.dimmer('hide');
			
		});
		
	}
	
	function modalEliminarProducto(id){

		ModalAcciones({ title: 'Confirmar Eliminar Producto', url: '/ventas/wsg/procesos-venta/eliminar-datos', data: { id: id, table: 'Producto' }, kendo: $("#ListadoProducto")});
		
	}

	function SincronizarCodigoStarsoft(){

		let codigo = $("#modalRegistroProducto #formRegistroProducto #ListadoProductoStarsoft").data('kendoDropDownList').filterInput.val();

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

			$("#modalRegistroProducto #formRegistroProducto #ListadoProductoStarsoft").data('kendoDropDownList').dataSource.read();

		});

	}

	//----------------------------------------------------------------//

	//----------------------- Funciones Puerto -----------------------//

	function modalRegistroPuerto(){
		
		$("#modalRegistroPuerto").modal({
			autofocus: false,
			closable: true,
			onShow: function(){
				
				FormValidation({ form: $(this).find('#formRegistroPuerto'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'Puerto', modal: $(this), grid: $("#ListadoPuerto") });
				// form: formulario, url: envio de datos para el registro, modal: si es desde un modal, grid: si existe el grid que se actualize
			},
			onApprove: function(e){
				
				$(this).find('#formRegistroPuerto').submit();
				return false;
			}
		}).modal('show');
		
	}
	
	function modalEditarPuerto(id){
		
		let loading = $('#ContenedorPrincipalVentas').dimmer({
			closable: true,
			displayLoader: true,
			loaderVariation: 'slow blue medium elastic',
			loaderText: 'Cargando...'
		}).dimmer('show');
		
		$.ajax({
			method: 'post',
			url: '/ventas/wsg/procesos-venta/seleccionar-datos',
			data: { id: id, table: 'Puerto'}
		}).done(function(jsn){
			
			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}
			
			if(jsn.status == 2){
				
				$("#modalRegistroPuerto").modal({
					autofocus: false,
					closable: true,
					onShow: function(){

						console.log(jsn);
						
						FormValidation({ form: $(this).find('#formRegistroPuerto'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'Puerto', modal: $(this), grid: $("#ListadoPuerto") });
						// form: formulario, url: envio de datos para el registro, table: nombre de la tabla, modal: si es desde un modal, grid: si existe el grid que se actualize

						$(this).find('#formRegistroPuerto').form('clear');

						let formNames = $(this).find('#formRegistroPuerto').serializeArray(); // obtiene todos inputs y values que tengan asignado un name

						$.each(formNames, function(index, element){
			
							$('#modalRegistroPuerto #formRegistroPuerto').form('set value', element.name, jsn.datosPuerto[element.name]);

						});
						
					},
					onHide: function(){
						
						$(this).find('#formRegistroPuerto').form('clear');
						
					},
					onApprove: function(e){
						
						$(this).find('#formRegistroPuerto').submit();
						return false;
					}
				}).modal('show');
				
			}
			
			loading.dimmer('hide');
			
		});
		
	}
	
	function modalEliminarPuerto(id){

		ModalAcciones({ title: 'Confirmar Eliminar Puerto', url: '/ventas/wsg/procesos-venta/eliminar-datos', data: { id: id, table: 'Puerto' }, kendo: $("#ListadoPuerto")});
		
	}

	//----------------------------------------------------------------//

	//----------------------- Funciones Identificación -----------------------//

	function modalRegistroIdentificacion(){
		
		$("#modalRegistroIdentificacion").modal({
			autofocus: false,
			closable: true,
			onShow: function(){
				
				FormValidation({ form: $(this).find('#formRegistroIdentificacion'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'Identificacion', modal: $(this), grid: $("#ListadoIdentificacion") });
				// form: formulario, url: envio de datos para el registro, modal: si es desde un modal, grid: si existe el grid que se actualize
			},
			onApprove: function(e){
				
				$(this).find('#formRegistroIdentificacion').submit();
				return false;
			}
		}).modal('show');
		
	}
	
	function modalEditarIdentificacion(id){
		
		let loading = $('#ContenedorPrincipalVentas').dimmer({
			closable: true,
			displayLoader: true,
			loaderVariation: 'slow blue medium elastic',
			loaderText: 'Cargando...'
		}).dimmer('show');
		
		$.ajax({
			method: 'post',
			url: '/ventas/wsg/procesos-venta/seleccionar-datos',
			data: { id: id, table: 'Identificacion'}
		}).done(function(jsn){
			
			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}
			
			if(jsn.status == 2){
				
				$("#modalRegistroIdentificacion").modal({
					autofocus: false,
					closable: true,
					onShow: function(){

						console.log(jsn);
						
						FormValidation({ form: $(this).find('#formRegistroIdentificacion'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'Identificacion', modal: $(this), grid: $("#ListadoIdentificacion") });
						// form: formulario, url: envio de datos para el registro, table: nombre de la tabla, modal: si es desde un modal, grid: si existe el grid que se actualize

						$(this).find('#formRegistroIdentificacion').form('clear');

						let formNames = $(this).find('#formRegistroIdentificacion').serializeArray(); // obtiene todos inputs y values que tengan asignado un name

						$.each(formNames, function(index, element){
			
							$('#modalRegistroIdentificacion #formRegistroIdentificacion').form('set value', element.name, jsn.datosIdentificacion[element.name]);

						});
						
					},
					onHide: function(){
						
						$(this).find('#formRegistroIdentificacion').form('clear');
						
					},
					onApprove: function(e){
						
						$(this).find('#formRegistroIdentificacion').submit();
						return false;
					}
				}).modal('show');
				
			}
			
			loading.dimmer('hide');
			
		});
		
	}
	
	function modalEliminarIdentificacion(id){

		ModalAcciones({ title: 'Confirmar Eliminar Identificacion', url: '/ventas/wsg/procesos-venta/eliminar-datos', data: { id: id, table: 'Identificacion' }, kendo: $("#ListadoIdentificacion")});
		
	}

	//----------------------------------------------------------------//

	//------------------- Funciones Incotermino ----------------------//

	function modalFuncionalidadIncotermino(){

		$("#modalRegistroIncotermino #menuRegistro .item").tab({
			ignoreFirstLoad: true,
			onFirstLoad: function(tabPath, parameterArray, historyEvent){

				switch(tabPath){
					case 'RegistroIncotermino':

						FormValidation({ form: $(this).find('#formRegistroIncotermino'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'Incotermino', modal: $("#modalRegistroIncotermino"), grid: $("#ListadoIncotermino") });

					break;
					
				}
			}
		});


	}

	function modalRegistroIncotermino(){

		$("#modalRegistroIncotermino").dimmer('show');
		
		$("#modalRegistroIncotermino").modal({
			autofocus: false,
			closable: true,
			onShow: function(){

				modalFuncionalidadIncotermino();
				
			},
			onVisible: function(){

				$(this).dimmer('hide');

			},
			onApprove: function(e){
				
				$(this).find('#formRegistroIncotermino').submit();
				return false;
			}
		}).modal('show');
		
	}

	function modalEditarIncotermino(id){
		
		let loading = $('#ContenedorPrincipalVentas').dimmer({
			closable: true,
			displayLoader: true,
			loaderVariation: 'slow blue medium elastic',
			loaderText: 'Cargando...'
		}).dimmer('show');
		
		$.ajax({
			method: 'post',
			url: '/ventas/wsg/procesos-venta/seleccionar-datos',
			data: { id: id, table: 'Incotermino' }
		}).done(function(jsn){
			
			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}
			
			if(jsn.status == 2){
				
				$("#modalRegistroIncotermino").modal({
					autofocus: false,
					closable: true,
					onShow: function(){

						modalFuncionalidadIncotermino();
						
						FormValidation({ form: $(this).find('#formRegistroIncotermino'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'Incotermino', modal: $(this), grid: $("#ListadoIncotermino") });

						$(this).find('#formRegistroIncotermino').form('clear');

						let formNames = $(this).find('#formRegistroIncotermino').serializeArray(); // obtiene todos inputs y values que tengan asignado un name

						$.each(formNames, function(index, element){
			
							$('#modalRegistroIncotermino #formRegistroIncotermino').form('set value', element.name, jsn.datosIncotermino[element.name]);

						});
						
					},
					onHide: function(){
						
						$(this).find('#formRegistroIncotermino').form('clear');
						
					},
					onApprove: function(e){
						
						$(this).find('#formRegistroIncotermino').submit();
						return false;
					}
				}).modal('show');
				
			}
			
			loading.dimmer('hide');
			
		});
		
	}

	function modalEliminarIncotermino(id){

		ModalAcciones({ title: 'Confirmar Eliminar Incotermino', url: '/ventas/wsg/procesos-venta/eliminar-datos', data: { id: id, table: 'Incotermino' }, kendo: $("#ListadoIncotermino")});
		
	}

	//----------------------------------------------------------------//

	//-------------- Funciones Condicion Adicional -------------------//

	function modalFuncionalidadCondicionAdicional(){

		$("#modalRegistroCondicionAdicional #menuRegistro .item").tab({
			ignoreFirstLoad: true,
			onFirstLoad: function(tabPath, parameterArray, historyEvent){

				switch(tabPath){
					case 'RegistroCondicionAdicional':

						FormValidation({ form: $(this).find('#formRegistroCondicionAdicional'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'CondicionAdicional', modal: $("#modalRegistroCondicionAdicional"), grid: $("#ListadoCondicionAdicional") });

					break;
					
				}
			}
		});


	}

	function modalRegistroCondicionAdicional(){

		$("#modalRegistroCondicionAdicional").dimmer('show');
		
		$("#modalRegistroCondicionAdicional").modal({
			autofocus: false,
			closable: true,
			onShow: function(){

				modalFuncionalidadCondicionAdicional();
				
			},
			onVisible: function(){

				$(this).dimmer('hide');

			},
			onApprove: function(e){
				
				$(this).find('#formRegistroCondicionAdicional').submit();
				return false;
			}
		}).modal('show');
		
	}

	function modalEditarCondicionAdicional(id){
		
		let loading = $('#ContenedorPrincipalVentas').dimmer({
			closable: true,
			displayLoader: true,
			loaderVariation: 'slow blue medium elastic',
			loaderText: 'Cargando...'
		}).dimmer('show');
		
		$.ajax({
			method: 'post',
			url: '/ventas/wsg/procesos-venta/seleccionar-datos',
			data: { id: id, table: 'CondicionAdicional' }
		}).done(function(jsn){
			
			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}
			
			if(jsn.status == 2){
				
				$("#modalRegistroCondicionAdicional").modal({
					autofocus: false,
					closable: true,
					onShow: function(){

						modalFuncionalidadCondicionAdicional();
						
						FormValidation({ form: $(this).find('#formRegistroCondicionAdicional'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'CondicionAdicional', modal: $(this), grid: $("#ListadoCondicionAdicional") });

						$(this).find('#formRegistroCondicionAdicional').form('clear');

						let formNames = $(this).find('#formRegistroCondicionAdicional').serializeArray(); // obtiene todos inputs y values que tengan asignado un name

						$.each(formNames, function(index, element){
			
							$('#modalRegistroCondicionAdicional #formRegistroCondicionAdicional').form('set value', element.name, jsn.datosCondicionAdicional[element.name]);

						});
						
					},
					onHide: function(){
						
						$(this).find('#formRegistroCondicionAdicional').form('clear');
						
					},
					onApprove: function(e){
						
						$(this).find('#formRegistroCondicionAdicional').submit();
						return false;
					}
				}).modal('show');
				
			}
			
			loading.dimmer('hide');
			
		});
		
	}

	function modalEliminarCondicionAdicional(id){

		ModalAcciones({ title: 'Confirmar Eliminar Condicion Adicional', url: '/ventas/wsg/procesos-venta/eliminar-datos', data: { id: id, table: 'CondicionAdicional' }, kendo: $("#ListadoCondicionAdicional")});
		
	}

	//----------------------------------------------------------------//

	//---------------- Funciones Condicion Especial ------------------//

	function modalFuncionalidadCondicionEspecial(){

		$("#modalRegistroCondicionEspecial #menuRegistro .item").tab({
			ignoreFirstLoad: true,
			onFirstLoad: function(tabPath, parameterArray, historyEvent){

				switch(tabPath){
					case 'RegistroCondicionEspecial':

						FormValidation({ form: $(this).find('#formRegistroCondicionEspecial'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'CondicionEspecial', modal: $("#modalRegistroCondicionEspecial"), grid: $("#ListadoCondicionEspecial") });

					break;
					
				}
			}
		});


	}

	function modalRegistroCondicionEspecial(){

		$("#modalRegistroCondicionEspecial").dimmer('show');
		
		$("#modalRegistroCondicionEspecial").modal({
			autofocus: false,
			closable: true,
			onShow: function(){

				modalFuncionalidadCondicionEspecial();
				
			},
			onVisible: function(){

				$(this).dimmer('hide');

			},
			onApprove: function(e){
				
				$(this).find('#formRegistroCondicionEspecial').submit();
				return false;
			}
		}).modal('show');
		
	}

	function modalEditarCondicionEspecial(id){
		
		let loading = $('#ContenedorPrincipalVentas').dimmer({
			closable: true,
			displayLoader: true,
			loaderVariation: 'slow blue medium elastic',
			loaderText: 'Cargando...'
		}).dimmer('show');
		
		$.ajax({
			method: 'post',
			url: '/ventas/wsg/procesos-venta/seleccionar-datos',
			data: { id: id, table: 'CondicionEspecial' }
		}).done(function(jsn){
			
			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}
			
			if(jsn.status == 2){
				
				$("#modalRegistroCondicionEspecial").modal({
					autofocus: false,
					closable: true,
					onShow: function(){

						modalFuncionalidadCondicionEspecial();
						
						FormValidation({ form: $(this).find('#formRegistroCondicionEspecial'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'CondicionEspecial', modal: $(this), grid: $("#ListadoCondicionEspecial") });

						$(this).find('#formRegistroCondicionEspecial').form('clear');

						let formNames = $(this).find('#formRegistroCondicionEspecial').serializeArray(); // obtiene todos inputs y values que tengan asignado un name

						$.each(formNames, function(index, element){
			
							$('#modalRegistroCondicionEspecial #formRegistroCondicionEspecial').form('set value', element.name, jsn.datosCondicionEspecial[element.name]);

						});
						
					},
					onHide: function(){
						
						$(this).find('#formRegistroCondicionEspecial').form('clear');
						
					},
					onApprove: function(e){
						
						$(this).find('#formRegistroCondicionEspecial').submit();
						return false;
					}
				}).modal('show');
				
			}
			
			loading.dimmer('hide');
			
		});
		
	}

	function modalEliminarCondicionEspecial(id){

		ModalAcciones({ title: 'Confirmar Eliminar Condicion Especial', url: '/ventas/wsg/procesos-venta/eliminar-datos', data: { id: id, table: 'CondicionEspecial' }, kendo: $("#ListadoCondicionEspecial")});
		
	}

	//---------------------------------------------------------------//

	//-------------------- Funciones Documentos ---------------------//

	function modalFuncionalidadDocumento(){

		$("#modalRegistroDocumento #menuRegistro .item").tab({
			ignoreFirstLoad: true,
			onFirstLoad: function(tabPath, parameterArray, historyEvent){

				switch(tabPath){
					case 'RegistroDocumento':

						FormValidation({ form: $(this).find('#formRegistroDocumento'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'Documento', modal: $("#modalRegistroDocumento"), grid: $("#ListadoDocumento") });

					break;
					
				}
			}
		});


	}

	function modalRegistroDocumento(){

		$("#modalRegistroDocumento").dimmer('show');
		
		$("#modalRegistroDocumento").modal({
			autofocus: false,
			closable: true,
			onShow: function(){

				modalFuncionalidadDocumento();
				
			},
			onVisible: function(){

				$(this).dimmer('hide');

			},
			onApprove: function(e){
				
				$(this).find('#formRegistroDocumento').submit();
				return false;
			}
		}).modal('show');
		
	}

	function modalEditarDocumento(id){
		
		let loading = $('#ContenedorPrincipalVentas').dimmer({
			closable: true,
			displayLoader: true,
			loaderVariation: 'slow blue medium elastic',
			loaderText: 'Cargando...'
		}).dimmer('show');
		
		$.ajax({
			method: 'post',
			url: '/ventas/wsg/procesos-venta/seleccionar-datos',
			data: { id: id, table: 'Documento' }
		}).done(function(jsn){
			
			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}
			
			if(jsn.status == 2){
				
				$("#modalRegistroDocumento").modal({
					autofocus: false,
					closable: true,
					onShow: function(){

						modalFuncionalidadDocumento();
						
						FormValidation({ form: $(this).find('#formRegistroDocumento'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'Documento', modal: $(this), grid: $("#ListadoDocumento") });

						$(this).find('#formRegistroDocumento').form('clear');

						let formNames = $(this).find('#formRegistroDocumento').serializeArray(); // obtiene todos inputs y values que tengan asignado un name

						$.each(formNames, function(index, element){
			
							$('#modalRegistroDocumento #formRegistroDocumento').form('set value', element.name, jsn.datosDocumento[element.name]);

						});
						
					},
					onHide: function(){
						
						$(this).find('#formRegistroDocumento').form('clear');
						
					},
					onApprove: function(e){
						
						$(this).find('#formRegistroDocumento').submit();
						return false;
					}
				}).modal('show');
				
			}
			
			loading.dimmer('hide');
			
		});
		
	}

	function modalEliminarDocumento(id){

		ModalAcciones({ title: 'Confirmar Eliminar Documento', url: '/ventas/wsg/procesos-venta/eliminar-datos', data: { id: id, table: 'Documento' }, kendo: $("#ListadoDocumento")});
		
	}

	//---------------------------------------------------------------//

	//------------------- Funciones Direccion ----------------------//

	function modalFuncionalidadDireccion(){

		$("#modalRegistroDireccion #menuRegistro .item").tab({
			ignoreFirstLoad: true,
			onFirstLoad: function(tabPath, parameterArray, historyEvent){

				switch(tabPath){
					case 'RegistroDireccion':

						FormValidation({ form: $(this).find('#formRegistroDireccion'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'Direccion', modal: $("#modalRegistroDireccion"), grid: $("#ListadoDireccion") });

					break;
					
				}
			}
		});


	}

	function modalRegistroDireccion(){

		$("#modalRegistroDireccion").dimmer('show');
		
		$("#modalRegistroDireccion").modal({
			autofocus: false,
			closable: true,
			onShow: function(){

				modalFuncionalidadDireccion();
				
			},
			onVisible: function(){

				$(this).dimmer('hide');

			},
			onApprove: function(e){
				
				$(this).find('#formRegistroDireccion').submit();
				return false;
			}
		}).modal('show');
		
	}

	function modalEditarDireccion(id){
		
		let loading = $('#ContenedorPrincipalVentas').dimmer({
			closable: true,
			displayLoader: true,
			loaderVariation: 'slow blue medium elastic',
			loaderText: 'Cargando...'
		}).dimmer('show');
		
		$.ajax({
			method: 'post',
			url: '/ventas/wsg/procesos-venta/seleccionar-datos',
			data: { id: id, table: 'Direccion' }
		}).done(function(jsn){
			
			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}
			
			if(jsn.status == 2){
				
				$("#modalRegistroDireccion").modal({
					autofocus: false,
					closable: true,
					onShow: function(){

						modalFuncionalidadDireccion();
						
						FormValidation({ form: $(this).find('#formRegistroDireccion'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'Direccion', modal: $(this), grid: $("#ListadoDireccion") });

						$(this).find('#formRegistroDireccion').form('clear');

						let formNames = $(this).find('#formRegistroDireccion').serializeArray(); // obtiene todos inputs y values que tengan asignado un name

						$.each(formNames, function(index, element){
			
							$('#modalRegistroDireccion #formRegistroDireccion').form('set value', element.name, jsn.datosDireccion[element.name]);

						});
						
					},
					onHide: function(){
						
						$(this).find('#formRegistroDireccion').form('clear');
						
					},
					onApprove: function(e){
						
						$(this).find('#formRegistroDireccion').submit();
						return false;
					}
				}).modal('show');
				
			}
			
			loading.dimmer('hide');
			
		});
		
	}

	function modalEliminarDireccion(id){

		ModalAcciones({ title: 'Confirmar Eliminar Direccion', url: '/ventas/wsg/procesos-venta/eliminar-datos', data: { id: id, table: 'Direccion' }, kendo: $("#ListadoDireccion")});
		
	}

	//----------------------------------------------------------------//

	//------------------- Funciones Empaque ----------------------//

	function modalFuncionalidadEmpaque(){

		$("#modalRegistroEmpaque #menuRegistro .item").tab({
			ignoreFirstLoad: true,
			onFirstLoad: function(tabPath, parameterArray, historyEvent){

				switch(tabPath){
					case 'RegistroEmpaque':

						FormValidation({ form: $(this).find('#formRegistroEmpaque'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'Empaque', modal: $("#modalRegistroEmpaque"), grid: $("#ListadoEmpaque") });

					break;
					
				}
			}
		});


	}

	function modalRegistroEmpaque(){

		$("#modalRegistroEmpaque").dimmer('show');
		
		$("#modalRegistroEmpaque").modal({
			autofocus: false,
			closable: true,
			onShow: function(){

				modalFuncionalidadEmpaque();
				
			},
			onVisible: function(){

				$(this).dimmer('hide');

			},
			onApprove: function(e){
				
				$(this).find('#formRegistroEmpaque').submit();
				return false;
			}
		}).modal('show');
		
	}

	function modalEditarEmpaque(id){
		
		let loading = $('#ContenedorPrincipalVentas').dimmer({
			closable: true,
			displayLoader: true,
			loaderVariation: 'slow blue medium elastic',
			loaderText: 'Cargando...'
		}).dimmer('show');
		
		$.ajax({
			method: 'post',
			url: '/ventas/wsg/procesos-venta/seleccionar-datos',
			data: { id: id, table: 'Empaque' }
		}).done(function(jsn){
			
			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}
			
			if(jsn.status == 2){
				
				$("#modalRegistroEmpaque").modal({
					autofocus: false,
					closable: true,
					onShow: function(){

						modalFuncionalidadEmpaque();
						
						FormValidation({ form: $(this).find('#formRegistroEmpaque'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'Empaque', modal: $(this), grid: $("#ListadoEmpaque") });

						$(this).find('#formRegistroEmpaque').form('clear');

						let formNames = $(this).find('#formRegistroEmpaque').serializeArray(); // obtiene todos inputs y values que tengan asignado un name

						$.each(formNames, function(index, element){
			
							$('#modalRegistroEmpaque #formRegistroEmpaque').form('set value', element.name, jsn.datosEmpaque[element.name]);

						});
						
					},
					onHide: function(){
						
						$(this).find('#formRegistroEmpaque').form('clear');
						
					},
					onApprove: function(e){
						
						$(this).find('#formRegistroEmpaque').submit();
						return false;
					}
				}).modal('show');
				
			}
			
			loading.dimmer('hide');
			
		});
		
	}

	function modalEliminarEmpaque(id){

		ModalAcciones({ title: 'Confirmar Eliminar Empaque', url: '/ventas/wsg/procesos-venta/eliminar-datos', data: { id: id, table: 'Empaque' }, kendo: $("#ListadoEmpaque")});
		
	}

	//----------------------------------------------------------------//

	//------------------ Funciones Responsable ----------------------//

	function modalFuncionalidadResponsable(){

		$("#modalRegistroResponsable #menuRegistro .item").tab({
			ignoreFirstLoad: true,
			onFirstLoad: function(tabPath, parameterArray, historyEvent){

				switch(tabPath){
					case 'RegistroResponsable':

						FormValidation({ form: $(this).find('#formRegistroResponsable'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'Responsable', modal: $("#modalRegistroResponsable"), grid: $("#ListadoResponsable") });

						InputSearch({ input: $("#modalRegistroResponsable #searchResponsableErp"), url: "/ventas/wsg/procesos-venta/listado-datos?q={query}&table=Persona", title: "prs_nombre_completo", onSelect: function(result, response){

							$(this).find('input').val('');

							$("#modalRegistroResponsable #formRegistroResponsable input[name='ven_resp_nombre']").val(result.prs_nombres);
							$("#modalRegistroResponsable #formRegistroResponsable input[name='ven_resp_area']").val(result.ema_area);
							$("#modalRegistroResponsable #formRegistroResponsable input[name='ven_resp_apellido_paterno']").val(result.prs_apellido_paterno);
							$("#modalRegistroResponsable #formRegistroResponsable input[name='ven_resp_apellido_materno']").val(result.prs_apellido_materno);
							$("#modalRegistroResponsable #formRegistroResponsable input[name='ven_resp_descripcion']").val('ING. '+ result.prs_apellido_paterno);

							return false;

						}, preserveHTML: true, cache: true, automatic: true, minCharacters: 3 });

					break;
					
				}
			}
		});


	}

	function modalRegistroResponsable(){

		$("#modalRegistroResponsable").dimmer('show');
		
		$("#modalRegistroResponsable").modal({
			autofocus: false,
			closable: true,
			onShow: function(){

				modalFuncionalidadResponsable();
				
			},
			onVisible: function(){

				$(this).dimmer('hide');

			},
			onApprove: function(e){
				
				$(this).find('#formRegistroResponsable').submit();
				return false;
			}
		}).modal('show');
		
	}

	function modalEditarResponsable(id){
		
		let loading = $('#ContenedorPrincipalVentas').dimmer({
			closable: true,
			displayLoader: true,
			loaderVariation: 'slow blue medium elastic',
			loaderText: 'Cargando...'
		}).dimmer('show');
		
		$.ajax({
			method: 'post',
			url: '/ventas/wsg/procesos-venta/seleccionar-datos',
			data: { id: id, table: 'Responsable' }
		}).done(function(jsn){
			
			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}
			
			if(jsn.status == 2){
				
				$("#modalRegistroResponsable").modal({
					autofocus: false,
					closable: true,
					onShow: function(){

						modalFuncionalidadResponsable();
						
						FormValidation({ form: $(this).find('#formRegistroResponsable'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'Responsable', modal: $(this), grid: $("#ListadoResponsable") });

						$(this).find('#formRegistroResponsable').form('clear');

						let formNames = $(this).find('#formRegistroResponsable').serializeArray(); // obtiene todos inputs y values que tengan asignado un name

						$.each(formNames, function(index, element){
			
							$('#modalRegistroResponsable #formRegistroResponsable').form('set value', element.name, jsn.datosResponsable[element.name]);

						});
						
					},
					onHide: function(){
						
						$(this).find('#formRegistroResponsable').form('clear');
						
					},
					onApprove: function(e){
						
						$(this).find('#formRegistroResponsable').submit();
						return false;
					}
				}).modal('show');
				
			}
			
			loading.dimmer('hide');
			
		});
		
	}

	function modalEliminarResponsable(id){

		ModalAcciones({ title: 'Confirmar Eliminar Responsable', url: '/ventas/wsg/procesos-venta/eliminar-datos', data: { id: id, table: 'Responsable' }, kendo: $("#ListadoResponsable")});
		
	}

	//----------------------------------------------------------------//

	//--------------------- Funciones Unidad -------------------------//

	function modalFuncionalidadUnidad(){

		$("#modalRegistroUnidad #menuRegistro .item").tab({
			ignoreFirstLoad: true,
			onFirstLoad: function(tabPath, parameterArray, historyEvent){

				switch(tabPath){
					case 'RegistroUnidad':

						FormValidation({ form: $(this).find('#formRegistroUnidad'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'Unidad', modal: $("#modalRegistroUnidad"), grid: $("#ListadoUnidad") });

					break;
					
				}
			}
		});


	}

	function modalRegistroUnidad(){

		$("#modalRegistroUnidad").dimmer('show');
		
		$("#modalRegistroUnidad").modal({
			autofocus: false,
			closable: true,
			onShow: function(){

				modalFuncionalidadUnidad();
				
			},
			onVisible: function(){

				$(this).dimmer('hide');

			},
			onApprove: function(e){
				
				$(this).find('#formRegistroUnidad').submit();
				return false;
			}
		}).modal('show');
		
	}

	function modalEditarUnidad(id){
		
		let loading = $('#ContenedorPrincipalVentas').dimmer({
			closable: true,
			displayLoader: true,
			loaderVariation: 'slow blue medium elastic',
			loaderText: 'Cargando...'
		}).dimmer('show');
		
		$.ajax({
			method: 'post',
			url: '/ventas/wsg/procesos-venta/seleccionar-datos',
			data: { id: id, table: 'Unidad' }
		}).done(function(jsn){
			
			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}
			
			if(jsn.status == 2){
				
				$("#modalRegistroUnidad").modal({
					autofocus: false,
					closable: true,
					onShow: function(){

						modalFuncionalidadUnidad();
						
						FormValidation({ form: $(this).find('#formRegistroUnidad'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'Unidad', modal: $(this), grid: $("#ListadoUnidad") });

						$(this).find('#formRegistroUnidad').form('clear');

						let formNames = $(this).find('#formRegistroUnidad').serializeArray(); // obtiene todos inputs y values que tengan asignado un name

						$.each(formNames, function(index, element){
			
							$('#modalRegistroUnidad #formRegistroUnidad').form('set value', element.name, jsn.datosUnidad[element.name]);

						});
						
					},
					onHide: function(){
						
						$(this).find('#formRegistroUnidad').form('clear');
						
					},
					onApprove: function(e){
						
						$(this).find('#formRegistroUnidad').submit();
						return false;
					}
				}).modal('show');
				
			}
			
			loading.dimmer('hide');
			
		});
		
	}

	function modalEliminarUnidad(id){

		ModalAcciones({ title: 'Confirmar Eliminar Unidad', url: '/ventas/wsg/procesos-venta/eliminar-datos', data: { id: id, table: 'Unidad' }, kendo: $("#ListadoUnidad")});
		
	}

	//----------------------------------------------------------------//

	//--------------------- Funciones Detalle -------------------------//

	function modalFuncionalidadDetalle(){

		$("#modalRegistroDetalle #menuRegistro .item").tab({
			ignoreFirstLoad: true,
			onFirstLoad: function(tabPath, parameterArray, historyEvent){

				switch(tabPath){
					case 'RegistroDetalle':

						FormValidation({ form: $(this).find('#formRegistroDetalle'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'Detalle', modal: $("#modalRegistroDetalle"), grid: $("#ListadoDetalle") });

					break;
					
				}
			}
		});

	}

	function modalRegistroDetalle(){

		$("#modalRegistroDetalle").dimmer('show');
		
		$("#modalRegistroDetalle").modal({
			autofocus: false,
			closable: true,
			onShow: function(){

				modalFuncionalidadDetalle();
				
			},
			onVisible: function(){

				$(this).dimmer('hide');

			},
			onApprove: function(e){
				
				$(this).find('#formRegistroDetalle').submit();
				return false;
			}
		}).modal('show');
		
	}

	function modalEditarDetalle(id){
		
		let loading = $('#ContenedorPrincipalVentas').dimmer({
			closable: true,
			displayLoader: true,
			loaderVariation: 'slow blue medium elastic',
			loaderText: 'Cargando...'
		}).dimmer('show');
		
		$.ajax({
			method: 'post',
			url: '/ventas/wsg/procesos-venta/seleccionar-datos',
			data: { id: id, table: 'Detalle' }
		}).done(function(jsn){
			
			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}
			
			if(jsn.status == 2){
				
				$("#modalRegistroDetalle").modal({
					autofocus: false,
					closable: true,
					onShow: function(){

						modalFuncionalidadDetalle();
						
						FormValidation({ form: $(this).find('#formRegistroDetalle'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'Detalle', modal: $(this), grid: $("#ListadoDetalle") });

						$(this).find('#formRegistroDetalle').form('clear');

						let formNames = $(this).find('#formRegistroDetalle').serializeArray(); // obtiene todos inputs y values que tengan asignado un name

						$.each(formNames, function(index, element){
			
							$('#modalRegistroDetalle #formRegistroDetalle').form('set value', element.name, jsn.datosDetalle[element.name]);

						});
						
					},
					onHide: function(){
						
						$(this).find('#formRegistroDetalle').form('clear');
						
					},
					onApprove: function(e){
						
						$(this).find('#formRegistroDetalle').submit();
						return false;
					}
				}).modal('show');
				
			}
			
			loading.dimmer('hide');
			
		});
		
	}

	function modalEliminarDetalle(id){

		ModalAcciones({ title: 'Confirmar Eliminar Detalle', url: '/ventas/wsg/procesos-venta/eliminar-datos', data: { id: id, table: 'Detalle' }, kendo: $("#ListadoDetalle")});
		
	}

	//----------------------------------------------------------------//

	//--------------------- Funciones Indicacion ---------------------//

	function modalFuncionalidadIndicacion(){

		$("#modalRegistroIndicación #menuRegistro .item").tab({
			ignoreFirstLoad: true,
			onFirstLoad: function(tabPath, parameterArray, historyEvent){

				switch(tabPath){
					case 'RegistroIndicacion':

						FormValidation({ form: $(this).find('#formRegistroIndicacion'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'Indicacion', modal: $("#modalRegistroIndicación"), grid: $("#ListadoIndicacion"), success: function(jsn){
							
							$("#modalRegistroIndicación #editorIndicacion").data("kendoEditor").value('');

						}});

						KendoEditor({ input: $("#modalRegistroIndicación #editorIndicacion")});

					break;
					
				}
			}
		});

	}

	function modalRegistroIndicacion(){

		$("#modalRegistroIndicación").dimmer('show');
		
		$("#modalRegistroIndicación").modal({
			autofocus: false,
			closable: true,
			onShow: function(){

				modalFuncionalidadIndicacion();
				
			},
			onVisible: function(){

				$(this).dimmer('hide');

			},
			onApprove: function(e){
				
				$(this).find('#formRegistroIndicacion').submit();
				return false;
			}
		}).modal('show');
		
	}

	function modalEditarIndicacion(id){
		
		let loading = $('#ContenedorPrincipalVentas').dimmer({
			closable: true,
			displayLoader: true,
			loaderVariation: 'slow blue medium elastic',
			loaderText: 'Cargando...'
		}).dimmer('show');
		
		$.ajax({
			method: 'post',
			url: '/ventas/wsg/procesos-venta/seleccionar-datos',
			data: { id: id, table: 'Indicacion' }
		}).done(function(jsn){
			
			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}
			
			if(jsn.status == 2){
				
				$("#modalRegistroIndicación").modal({
					autofocus: false,
					closable: true,
					onShow: function(){

						modalFuncionalidadIndicacion();

						$(this).find('#formRegistroIndicacion').form('clear');

						let formNames = $(this).find('#formRegistroIndicacion').serializeArray(); // obtiene todos inputs y values que tengan asignado un name

						$.each(formNames, function(index, element){
			
							$('#modalRegistroIndicación #formRegistroIndicacion').form('set value', element.name, jsn.datosIndicacion[element.name]);

						});

						$("#modalRegistroIndicación #editorIndicacion").data("kendoEditor").value(htmlEntityDecode(jsn.datosIndicacion.ven_ind_descripcion));
						
					},
					onHide: function(){
						
						$(this).find('#formRegistroIndicacion').form('clear');
						$(this).find("#editorIndicacion").data("kendoEditor").value('');
						
					},
					onApprove: function(e){
						
						$(this).find('#formRegistroIndicacion').submit();
						return false;
					}
				}).modal('show');
				
			}
			
			loading.dimmer('hide');
			
		});
		
	}

	function modalEliminarIndicacion(id){

		ModalAcciones({ title: 'Confirmar Eliminar Indicación', url: '/ventas/wsg/procesos-venta/eliminar-datos', data: { id: id, table: 'Indicacion' }, kendo: $("#ListadoIndicacion")});
		
	}

	//----------------------------------------------------------------//

	//--------------------- Funciones Comentario ---------------------//

	function modalFuncionalidadComentario(){

		$("#modalRegistroComentario #menuRegistro .item").tab({
			ignoreFirstLoad: true,
			onFirstLoad: function(tabPath, parameterArray, historyEvent){

				switch(tabPath){
					case 'RegistroComentario':

						FormValidation({ form: $(this).find('#formRegistroComentario'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'Comentario', modal: $("#modalRegistroComentario"), grid: $("#ListadoComentario"), success: function(jsn){
							
							$("#modalRegistroComentario #editorComentario").data("kendoEditor").value('');

						}});

						KendoEditor({ input: $("#modalRegistroComentario #editorComentario")});

					break;
					
				}
			}
		});

	}

	function modalRegistroComentario(){

		$("#modalRegistroComentario").dimmer('show');
		
		$("#modalRegistroComentario").modal({
			autofocus: false,
			closable: true,
			onShow: function(){

				modalFuncionalidadComentario();
				
			},
			onVisible: function(){

				$(this).dimmer('hide');

			},
			onApprove: function(e){
				
				$(this).find('#formRegistroComentario').submit();
				return false;
			}
		}).modal('show');
		
	}

	function modalEditarComentario(id){
		
		let loading = $('#ContenedorPrincipalVentas').dimmer({
			closable: true,
			displayLoader: true,
			loaderVariation: 'slow blue medium elastic',
			loaderText: 'Cargando...'
		}).dimmer('show');
		
		$.ajax({
			method: 'post',
			url: '/ventas/wsg/procesos-venta/seleccionar-datos',
			data: { id: id, table: 'Comentario' }
		}).done(function(jsn){
			
			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}
			
			if(jsn.status == 2){
				
				$("#modalRegistroComentario").modal({
					autofocus: false,
					closable: true,
					onShow: function(){

						modalFuncionalidadComentario();

						$(this).find('#formRegistroComentario').form('clear');

						let formNames = $(this).find('#formRegistroComentario').serializeArray(); // obtiene todos inputs y values que tengan asignado un name

						$.each(formNames, function(index, element){
			
							$('#modalRegistroComentario #formRegistroComentario').form('set value', element.name, jsn.datosComentario[element.name]);

						});

						$("#modalRegistroComentario #editorComentario").data("kendoEditor").value(htmlEntityDecode(jsn.datosComentario.ven_com_descripcion));
						
					},
					onHide: function(){
						
						$(this).find('#formRegistroComentario').form('clear');
						$(this).find("#editorComentario").data("kendoEditor").value('');
						
					},
					onApprove: function(e){
						
						$(this).find('#formRegistroComentario').submit();
						return false;
					}
				}).modal('show');
				
			}
			
			loading.dimmer('hide');
			
		});
		
	}

	function modalEliminarComentario(id){

		ModalAcciones({ title: 'Confirmar Eliminar Comentario', url: '/ventas/wsg/procesos-venta/eliminar-datos', data: { id: id, table: 'Comentario' }, kendo: $("#ListadoComentario")});
		
	}

	//----------------------------------------------------------------//

	/* ************************************************************** */
	
	
	/* ------------ funciones especificas para registros ------------- */

	// --------------------- funciones Contrato ----------------------//

	function modalFuncionalidaContrato(){

		$("#modalRegistroContrato #menuRegistro .item").tab({
			ignoreFirstLoad: false,
			onFirstLoad: function(tabPath, parameterArray, historyEvent){
				
				switch(tabPath){
					case 'RegistroContrato':

					//Validacion de formulario de la primera parte del contrato

					FormValidation({ form: $('#modalRegistroContrato #formRegistroContratoPrincipal'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'Archivo', modal: $("#modalRegistroContrato"), closeModal: false, grid: $("#ListadoContrato"), success: function(jsn){

						$.toast({
							class: 'info',
							message: 'Cargando Vista Previa...',
							icon: 'file pdf',
							displayTime: 5000,
							showProgress: 'bottom',
							classProgress: 'black'
						});
						
						$("#modalRegistroContrato #pdfViewerContrato").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.archivo);
						$("#modalRegistroContrato .dimmer").removeClass('active');

						$("#modalRegistroContrato #formRegistroContratoPrincipal input[name='ven_arc_id']").val(jsn.id);
						$("#modalRegistroContrato #formRegistroContratoPrincipal input[name='ven_arc_numero']").val(jsn.numero);

						$("#modalRegistroContrato #formRegistroContratoProducto input[name='ven_arc_prod__ven_arc_id']").val(jsn.id);
						$("#modalRegistroContrato #formRegistroContratoCondiciones input[name='ven_arc_id']").val(jsn.id);
						$("#modalRegistroContrato #formRegistroContratoDocumento input[name='ven_arc_doc__ven_arc_id']").val(jsn.id);
						$("#modalRegistroContrato #formRegistroContratoInspeccion input[name='ven_arc_id']").val(jsn.id);
						$("#modalRegistroContrato #formRegistroContratoCondicionAdicional input[name='ven_arc_cond_adc__ven_arc_id']").val(jsn.id);
						$("#modalRegistroContrato #formRegistroContratoCondicionEspecial input[name='ven_arc_cond_esp__ven_arc_id']").val(jsn.id);
					
						}, clear: false, 
							rules: 
							{ 
								idioma: 
									{ 
										identifier  : 'ven_arc_idioma', 
										rules: [ 
											{ type   : 'regExp[^(Español|Ingles)$]', prompt : 'Seleccionar Idioma' }
										] 
									}, 
								correoVendedor: 
									{
										identifier : 'ven_arc_vendedor_segundo_correo',
										optional   : true,
										rules: [
											{ type   : 'email' }
										]
									},
								correoComprador: 
									{
										identifier : 'ven_arc_comprador_segundo_correo',
										optional   : true,
										rules: [
											{ type   : 'email' }
										]
									} 
							}
					
					});

					kendoPdfViewer({ input: $("#modalRegistroContrato #pdfViewerContrato"), items: ["pager","spacer","zoom","spacer","search", { type: "button", icon: 'download', click: function () { toastDescarga( $("#modalRegistroContrato #formRegistroContratoPrincipal input[name='ven_arc_id']").val(), 'Archivo', $("#modalRegistroContrato") ) } }], scale: 100 });

					$("#modalRegistroContrato #CheckContratoEspañol, #modalRegistroContrato #CheckContratoIngles").on("input", function (){

						if($("#modalRegistroContrato input[name='ven_arc_id']").val() != ''){

							$('#modalRegistroContrato #formRegistroContratoPrincipal').submit();

						}else{

							$.toast({
								class: 'info',
								message: 'Cargando Vista Previa...',
								icon: 'file pdf',
								displayTime: 5000,
								showProgress: 'bottom',
								classProgress: 'black'
							});
							
							$("#modalRegistroContrato #pdfViewerContrato").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?tipo=Contrato&idioma=" + $(this).val());
							//$("#modalRegistroContrato #pdfViewerContrato").data("kendoPDFViewer").setOptions({ messages: { defaultFileName: 'Documento' }});
							$("#modalRegistroContrato #pdfViewerContrato .dimmer").removeClass('active');

						}

					});

					InputSearch({ input: $("#modalRegistroContrato #searchContratoVendedor"), url: "/ventas/wsg/procesos-venta/listado-datos?q={query}&table=Empresa", title: "ven_emp_nombre", onSelect: function(result, response){

						$("#modalRegistroContrato input[name='ven_arc_vendedor_tipo_identificacion']").val(result.ven_emp_tipo_identificacion);
						$("#modalRegistroContrato input[name='ven_arc_vendedor_numero_identificacion']").val(result.ven_emp_numero_identificacion);
						$("#modalRegistroContrato input[name='ven_arc_vendedor_direccion']").val(result.ven_emp_direccion + ((result.ven_emp_distrito) ? ', ' + result.ven_emp_distrito : '' ) + ', ' + result.ven_emp_departamento + ', ' + result.ven_emp_pais);
						$("#modalRegistroContrato input[name='ven_arc_vendedor_telefono']").val(result.ven_emp_telefono);
						$("#modalRegistroContrato input[name='ven_arc_vendedor_contacto']").val(result.ven_emp_contacto_nombre);
						$("#modalRegistroContrato input[name='ven_arc_vendedor_correo']").val(result.ven_emp_contacto_correo);
						$("#modalRegistroContrato input[name='ven_arc_vendedor_segundo_contacto']").val(result.ven_emp_contacto_nombre_segundo);
						$("#modalRegistroContrato input[name='ven_arc_vendedor_segundo_correo']").val(result.ven_emp_contacto_correo_segundo);
						$("#modalRegistroContrato input[name='ven_arc_vendedor_codigo_postal']").val(result.ven_emp_codigo_postal);

					}, preserveHTML: true, cache: true, automatic: true, minCharacters: 3 });

					InputSearch({ input: $("#modalRegistroContrato #searchContratoComprador"), url: "/ventas/wsg/procesos-venta/listado-datos?q={query}&table=Empresa", title: "ven_emp_nombre", onSelect: function(result, response){

						$("#modalRegistroContrato input[name='ven_arc_comprador_tipo_identificacion']").val(result.ven_emp_tipo_identificacion);
						$("#modalRegistroContrato input[name='ven_arc_comprador_numero_identificacion']").val(result.ven_emp_numero_identificacion);
						$("#modalRegistroContrato input[name='ven_arc_comprador_direccion']").val(result.ven_emp_direccion + ((result.ven_emp_distrito) ? ', ' + result.ven_emp_distrito : '' ) + ', ' + result.ven_emp_departamento + ', ' + result.ven_emp_pais);
						$("#modalRegistroContrato input[name='ven_arc_comprador_telefono']").val(result.ven_emp_telefono);
						$("#modalRegistroContrato input[name='ven_arc_comprador_contacto']").val(result.ven_emp_contacto_nombre);
						$("#modalRegistroContrato input[name='ven_arc_comprador_correo']").val(result.ven_emp_contacto_correo);
						$("#modalRegistroContrato input[name='ven_arc_comprador_segundo_contacto']").val(result.ven_emp_contacto_nombre_segundo);
						$("#modalRegistroContrato input[name='ven_arc_comprador_segundo_correo']").val(result.ven_emp_contacto_correo_segundo);
						$("#modalRegistroContrato input[name='ven_arc_comprador_codigo_postal']").val(result.ven_emp_codigo_postal);

					}, preserveHTML: true, cache: true, automatic: true, minCharacters: 3 });
					

					InputSearch({ input: $("#modalRegistroContrato #searchContratoOrigen"), url: "/ventas/wsg/procesos-venta/listado-datos?q={query}&table=Puerto", title: "ven_prt_nombre", onSelect: function(result, response){

						$("#modalRegistroContrato input[name='ven_arc_origen']").val(result.ven_prt_nombre + ', ' + result.ven_prt_pais);

					}, preserveHTML: true, cache: true, automatic: true, minCharacters: 3 });

					InputSearch({ input: $("#modalRegistroContrato #searchContratoDescarga"), url: "/ventas/wsg/procesos-venta/listado-datos?q={query}&table=Puerto", title: "ven_prt_nombre", onSelect: function(result, response){

						$("#modalRegistroContrato input[name='ven_arc_descarga']").val(result.ven_prt_nombre + ', ' + result.ven_prt_pais);

					}, preserveHTML: true, cache: true, automatic: true, minCharacters: 3 });

					InputSearch({ input: $("#modalRegistroContrato #searchContratoIncoterm"), url: "/ventas/wsg/procesos-venta/listado-datos?q={query}&table=Incotermino", title: "ven_inc_descripcion", preserveHTML: true, cache: true, automatic: true, minCharacters: 1 });


					//Validacion de formulario de los productos del contrato

					FormValidation({ form: $('#modalRegistroContrato #formRegistroContratoProducto'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'ArchivoProducto', modal: $("#modalRegistroContrato"), closeModal: false, success: function(jsn){

						$.toast({
							class: 'info',
							message: 'Cargando Vista Previa...',
							icon: 'file pdf',
							displayTime: 5000,
							showProgress: 'bottom',
							classProgress: 'black'
						});
						
						$("#modalRegistroContrato #pdfViewerContrato").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.archivo);
						$("#modalRegistroContrato .dimmer").removeClass('active');

						$("#modalRegistroContrato #formRegistroContratoProducto #ListadoContratoProducto").data('kendoDropDownList').value(-1);
						$("#modalRegistroContrato #formRegistroContratoProducto #ListadoContratoProducto").data('kendoDropDownList').readonly(false);

						$("#modalRegistroContrato #formRegistroContratoProducto input[name='ven_arc_prod__ven_arc_id']").val(jsn.id);

						$("#modalRegistroContrato #ListadoContratoProductos").data('kendoGrid').dataSource.transport.parameterMap = function(options){ 

							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.table = 'ArchivoProducto';
							options.archivo = jsn.id;
							
							return options;
							
						 };

						$("#modalRegistroContrato #ListadoContratoProductos").data('kendoGrid').dataSource.read();

						$("#modalRegistroContrato #editorContratoProductoDescripcion").data("kendoEditor").value("");
					
					}, onValid: function(){

						if($(this).attr('name') == 'ven_arc_prod_precio'){

							let suma = Number($("#modalRegistroContrato input[name='ven_arc_prod_cantidad']").val()) * Number($(this).val());

							$("#modalRegistroContrato input[name='ven_arc_prod_monto']").val(suma.toFixed(2));
						}

						if($(this).attr('name') == 'ven_arc_prod_cantidad'){

							let suma = Number($("#modalRegistroContrato input[name='ven_arc_prod_precio']").val()) * Number($(this).val());

							$("#modalRegistroContrato input[name='ven_arc_prod_monto']").val(suma.toFixed(2));
						}

					 }, rules: { producto: { identifier  : 'ven_arc_prod__ven_prod_id', rules: [ { type   : 'empty', prompt : 'Seleccionar Producto' } ] }}});

					kendoDropDownList({ input: $("#modalRegistroContrato #formRegistroContratoProducto #ListadoContratoProducto"), text: 'ven_prod_titulo', value: 'ven_prod_id', url: '/ventas/wsg/procesos-venta/listado-datos', table: 'Producto', option: "-Seleccione-", label: "Producto", 
						select: function(e){

							$("#modalRegistroContrato input[name='ven_arc_prod_titulo']").val(e.dataItem.ven_prod_titulo);
							$("#modalRegistroContrato input[name='ven_arc_prod_nombre']").val(e.dataItem.ven_prod_nombre);
							$("#modalRegistroContrato textarea[name='ven_arc_prod_descripcion']").data('kendoEditor').value('<p><br><strong>' + e.dataItem.ven_prod_titulo + '</strong><br><em>' + e.dataItem.ven_prod_nombre + '</em><br>' + e.dataItem.ven_prod_descripcion + ((e.dataItem.ven_prod_talla) ? '<br><strong> '+ (($("#modalRegistroContrato input[name='ven_arc_idioma']:checked").val() == 'Español') ? 'Talla:' : 'Size:') +' </strong>' + e.dataItem.ven_prod_talla + '</p>' : '</p>'));
							$("#modalRegistroContrato input[name='ven_arc_prod_unidad_monto']").val('USD');

						}
					, fields: { id: 'ven_prod_id' }, template: '<strong>#= ven_prod_titulo # # if(ven_prod_talla){ # - #= ven_prod_talla # # } # </strong><br><em>#= art_codigo #</em>', valueTemplate: '<strong>#= art_codigo #</strong>: <span>#= ven_prod_titulo # # if(ven_prod_talla){ # - #= ven_prod_talla # # } #</span>'});

					KendoEditor({ input: $("#modalRegistroContrato #editorContratoProductoDescripcion")});

					$("#modalRegistroContrato #checkContratoMontoAprox").on("input", function (){

						$("#modalRegistroContrato #formRegistroContratoProducto").closest('.ui.card').addClass('loading');

						let _datos = {};

						_datos[$(this).attr("name")] = $(this).prop('checked');
						_datos['ven_arc_id'] = $('#modalRegistroContrato #formRegistroContratoProducto input[name="ven_arc_prod__ven_arc_id"]').val();

						$.ajax({
							method: 'post',
							url: '/ventas/wsg/procesos-venta/registro-datos',
							data: { datos: JSON.stringify(_datos), table: 'Archivo'}
						}).done(function(jsn){

							$.toast({
								class: 'info',
								message: 'Cargando Vista Previa...',
								icon: 'file pdf',
								displayTime: 5000,
								showProgress: 'bottom',
								classProgress: 'black'
							});
						
							$("#modalRegistroContrato #pdfViewerContrato").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.archivo);

							$("#modalRegistroContrato #formRegistroContratoProducto").closest('.ui.card').removeClass('loading');

						});
						
					});

					TableKendo({
						variable: 'ContratoProducto',
						input: $("#modalRegistroContrato #ListadoContratoProductos"),
						height: "500",
						url: '/ventas/wsg/procesos-venta/listado-datos',
						autoBind: false,
						reorderable: true,
						parameterMap: function(options){
							
							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.table = 'ArchivoProducto';
							
							return options;
						},
						fields: {
							id: 'ven_arc_prod_id',
							fields: {}
						},
						columns: [
							{
								title: "",
								headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Productos Agregados</div>',
								headerAttributes: { style: "background: white; text-align: center; color: blue;"},
								//sticky: true, stickable: true,
								columns: [
									{ draggable: true, headerTemplate: '<a class="ui fluid violet top attached label" style="height: 100%;" onclick="reordenarContratoProducto($(this));"><i class="save icon"></i></a>', width: "35px" },
									{
										field: "", title: "", width: 160, attributes:{ style: "text-align: center;"}, headerAttributes: { style: "text-align: center;" },
										headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Acciones</div>',
										template: ' # if(ven_arc_prod_unir == 1) { # <div class="ui green icon label" data-content="Unificar" data-variation="tiny green" data-position="left center"><i class="compress alternate icon"></i></div> # } else { # <div class="ui basic icon label"><i class="compress alternate icon"></i></div> # } #'+ 
												  '<a class="ui blue icon label" data-content="Editar" data-variation="tiny blue" data-position="left center" onclick="editarContratoProducto(#= ven_arc_prod_id #);"><i class="edit outline icon"></i></a>'+
												  '<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="eliminarContratoProducto(#= ven_arc_prod_id #);"><i class="trash icon"></i></a>',
										hidden: false, sortable: false, filterable: false, sticky: true, stickable: true
									},
									{
										field: "", title: 'Producto', width: 200, attributes:{ style: "text-align: center;" },
										headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Producto</div>',
										template: '#= ven_arc_prod_titulo #<br>#= ven_arc_prod_nombre #',
										hidden: false, sortable: false, filterable: true
									},
									{
										field: "", title: 'Precio', width: 100, attributes:{ style: "text-align: center;" },
										headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Precio</div>',
										template: '#= ven_arc_prod_unidad_precio # </br> #= ven_arc_prod_precio #',
										hidden: false, sortable: false, filterable: true
									},
									{
										field: "", title: 'Cantidad', width: 100, attributes:{ style: "text-align: center;" },
										headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Cantidad</div>',
										template: '#= ven_arc_prod_unidad_cantidad # </br> #= ven_arc_prod_cantidad # # if(ven_arc_prod_detalle_cantidad) { # </br> #= ven_arc_prod_detalle_cantidad # # } #',
										hidden: false, sortable: false, filterable: true
									},
									{
										field: "", title: 'Monto', width: 100, attributes:{ style: "text-align: center;" },
										headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Monto</div>',
										template: '#= ven_arc_prod_unidad_monto #</br> #= ven_arc_prod_monto #',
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

					//Validacion de formulario de las condiciones del contrato

					FormValidation({ form: $('#modalRegistroContrato #formRegistroContratoCondiciones'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'Archivo', modal: $("#modalRegistroContrato"), closeModal: false, success: function(jsn){

						$.toast({
							class: 'info',
							message: 'Cargando Vista Previa...',
							icon: 'file pdf',
							displayTime: 5000,
							showProgress: 'bottom',
							classProgress: 'black'
						});
						
						$("#modalRegistroContrato #pdfViewerContrato").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.archivo);
						$("#modalRegistroContrato .dimmer").removeClass('active');
					
					}, clear: false });

					InputSearch({ input: $("#modalRegistroContrato #searchContratoDetalle"), url: "/ventas/wsg/procesos-venta/listado-datos?q={query}&table=Detalle", title: "ven_det_descripcion", preserveHTML: true, cache: true, automatic: true, minCharacters: 1 });

					InputSearch({ input: $("#modalRegistroContrato #searchContratoNombreBanco"), url: "/ventas/wsg/procesos-venta/listado-datos?q={query}&table=Cuenta", title: "ven_cuent_banco_nombre", onSelect: function(result, response){

						$("#modalRegistroContrato input[name='ven_arc_direccion_banco']").val(result.ven_cuent_banco_direccion + ', ' + result.ven_cuent_banco_ciudad + ', ' + result.ven_cuent_banco_pais + '. ' + ((result.ven_cuent_banco_telefono) ? 'Tel: ' + result.ven_cuent_banco_telefono : '' ));
						$("#modalRegistroContrato input[name='ven_arc_codigo_swift']").val(result.ven_cuent_code_swift);
						$("#modalRegistroContrato input[name='ven_arc_nombre_cuenta']").val(result.ven_cuent_nombre);
						$("#modalRegistroContrato input[name='ven_arc_numero_cuenta']").val(result.ven_cuent_numero);
						
					}, preserveHTML: true, cache: true, automatic: true, minCharacters: 3 });

					//Validacion de formulario de los documentos

					FormValidation({ form: $('#modalRegistroContrato #formRegistroContratoDocumento'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'ArchivoDocumento', modal: $("#modalRegistroContrato"), closeModal: false, success: function(jsn){

						$.toast({
							class: 'info',
							message: 'Cargando Vista Previa...',
							icon: 'file pdf',
							displayTime: 5000,
							showProgress: 'bottom',
							classProgress: 'black'
						});
						
						$("#modalRegistroContrato #pdfViewerContrato").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.archivo);
						$("#modalRegistroContrato .dimmer").removeClass('active');

						$("#modalRegistroContrato #formRegistroContratoDocumento input[name='ven_arc_doc__ven_arc_id']").val(jsn.id);

						$("#modalRegistroContrato #ListadoContratoDocumento").data('kendoGrid').dataSource.transport.parameterMap = function(options){ 

							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.table = 'ArchivoDocumento',
							options.archivo = jsn.id;
							
							return options;
							
						 };

						$("#modalRegistroContrato #ListadoContratoDocumento").data('kendoGrid').dataSource.read();
					
					}});

					kendoDropDownList({ input: $("#modalRegistroContrato #formRegistroContratoDocumento #ListadoDocumento"), text: 'ven_doc_descripcion', value: 'ven_doc_descripcion', url: '/ventas/wsg/procesos-venta/listado-datos', table: 'Documento', option: "-Seleccione-", label: "Seleccionar Documento", 
						change: function(e){

							if($("#modalRegistroContrato #formRegistroContratoDocumento #ListadoDocumento").data('kendoDropDownList').value()){

								$("#modalRegistroContrato #formRegistroContratoDocumento").form('submit');
								$("#modalRegistroContrato #formRegistroContratoDocumento #ListadoDocumento").data('kendoDropDownList').value(-1);

							}

						}
					});


					TableKendo({
						variable: 'ContratoDocumento',
						input: $("#modalRegistroContrato #ListadoContratoDocumento"),
						height: "500",
						url: '/ventas/wsg/procesos-venta/listado-datos',
						autoBind: false,
						parameterMap: function(options){
							
							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.table = 'ArchivoDocumento';
							
							return options;
						},
						fields: {
							id: 'ven_arc_doc_id',
							fields: {}
						},
						columns: [
							{
								title: "",
								headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Documentos Agregados</div>',
								headerAttributes: { style: "background: white; text-align: center; color: blue;"},
								//sticky: true, stickable: true,
								columns: [
									{
										field: "", title: "", width: 150, attributes:{ style: "text-align: center;"}, headerAttributes: { style: "text-align: center;" },
										headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Acciones</div>',
										template: '<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="eliminarContratoDocumento(#= ven_arc_doc_id #);"><i class="trash icon"></i></a>',
										// template: '<a class="ui blue icon label" data-content="Editar" data-variation="tiny blue" data-position="left center" onclick="editarContratoDocumento(#= ven_arc_doc_id #);"><i class="edit outline icon"></i></a>'+
										// 		  '<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="eliminarContratoDocumento(#= ven_arc_doc_id #);"><i class="trash icon"></i></a>',
										hidden: false, sortable: false, filterable: false, sticky: true, stickable: true
									},
									{
										field: "ven_arc_doc_descripcion", title: 'Documento', width: 300, attributes:{ style: "text-align: center;" },
										headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Documento</div>',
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

					//validacion de formulario de la Inspección

					FormValidation({ form: $('#modalRegistroContrato #formRegistroContratoInspeccion'), url: '/ventas/wsg/procesos-venta/registro-datos', table:'Archivo', modal: $("#modalRegistroContrato"), closeModal: false, success: function(jsn){

						$.toast({
							class: 'info',
							message: 'Cargando Vista Previa...',
							icon: 'file pdf',
							displayTime: 5000,
							showProgress: 'bottom',
							classProgress: 'black'
						});
						
						$("#modalRegistroContrato #pdfViewerContrato").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.archivo);
						$("#modalRegistroContrato .dimmer").removeClass('active');
					
					}, clear: false });

					$("#modalRegistroContrato #checkContratoInspeccion").on("input", function (){

						$("#modalRegistroContrato #formRegistroContratoInspeccion").closest('.ui.card').addClass('loading');

						let _datos = {};

						_datos[$(this).attr("name")] = $(this).prop('checked');
						_datos['ven_arc_id'] = $('#modalRegistroContrato #formRegistroContratoInspeccion input[name="ven_arc_id"]').val();

						$.ajax({
							method: 'post',
							url: '/ventas/wsg/procesos-venta/registro-datos',
							data: { datos: JSON.stringify(_datos), table: 'Archivo'}
						}).done(function(jsn){

							$.toast({
								class: 'info',
								message: 'Cargando Vista Previa...',
								icon: 'file pdf',
								displayTime: 5000,
								showProgress: 'bottom',
								classProgress: 'black'
							});
						
							$("#modalRegistroContrato #pdfViewerContrato").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.archivo);

							$("#modalRegistroContrato #formRegistroContratoInspeccion").closest('.ui.card').removeClass('loading');

						});
						
					});

					//validacion de formulario de la condicion adicional

					FormValidation({ form: $('#modalRegistroContrato #formRegistroContratoCondicionAdicional'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'ArchivoCondicionAdicional', modal: $("#modalRegistroContrato"), closeModal: false, success: function(jsn){

						$.toast({
							class: 'info',
							message: 'Cargando Vista Previa...',
							icon: 'file pdf',
							displayTime: 5000,
							showProgress: 'bottom',
							classProgress: 'black'
						});
						
						$("#modalRegistroContrato #pdfViewerContrato").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.archivo);
						$("#modalRegistroContrato .dimmer").removeClass('active');

						$("#modalRegistroContrato #formRegistroContratoCondicionAdicional input[name='ven_arc_cond_adc__ven_arc_id']").val(jsn.id);

						$("#modalRegistroContrato #ListadoContratoCondicionAdicional").data('kendoGrid').dataSource.transport.parameterMap = function(options){ 

							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.table = 'ArchivoCondicionAdicional';
							options.archivo = jsn.id;
							
							return options;
							
						 };

						$("#modalRegistroContrato #ListadoContratoCondicionAdicional").data('kendoGrid').dataSource.read();
					
					}});

					kendoDropDownList({ input: $("#modalRegistroContrato #formRegistroContratoCondicionAdicional #ListadoCondicionAdicional"), text: 'ven_cond_adc_descripcion_truncado', value: 'ven_cond_adc_descripcion', url: '/ventas/wsg/procesos-venta/listado-datos', table: 'CondicionAdicional', option: "-Seleccione-", label: "Seleccionar Condición Adicional", 
						change: function(e){

							if($("#modalRegistroContrato #formRegistroContratoCondicionAdicional #ListadoCondicionAdicional").data('kendoDropDownList').value()){

								$("#modalRegistroContrato #formRegistroContratoCondicionAdicional").form('submit');
								$("#modalRegistroContrato #formRegistroContratoCondicionAdicional #ListadoCondicionAdicional").data('kendoDropDownList').value(-1);

							}

						}
					});


					TableKendo({
						variable: 'ContratoCondicionAdicional',
						input: $("#modalRegistroContrato #ListadoContratoCondicionAdicional"),
						height: "500",
						url: '/ventas/wsg/procesos-venta/listado-datos',
						autoBind: false,
						parameterMap: function(options){
							
							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.table = 'ArchivoCondicionAdicional';
							
							return options;
						},
						fields: {
							id: 'ven_arc_cond_adc_id',
							fields: {}
						},
						columns: [
							{
								title: "",
								headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Condiciones Adicionales Agregados</div>',
								headerAttributes: { style: "background: white; text-align: center; color: blue;"},
								//sticky: true, stickable: true,
								columns: [
									{
										field: "", title: "", width: 150, attributes:{ style: "text-align: center;"}, headerAttributes: { style: "text-align: center;" },
										headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Acciones</div>',
										template: '<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="eliminarContratoCondicionAdicional(#= ven_arc_cond_adc_id #);"><i class="trash icon"></i></a>',
										// template: '<a class="ui blue icon label" data-content="Editar" data-variation="tiny blue" data-position="left center" onclick="editarContratoCondicionAdicional(#= ven_arc_cond_adc_id #);"><i class="edit outline icon"></i></a>'+
										// 		  '<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="eliminarContratoCondicionAdicional(#= ven_arc_cond_adc_id #);"><i class="trash icon"></i></a>',
										hidden: false, sortable: false, filterable: false, sticky: true, stickable: true
									},
									{
										field: "ven_arc_cond_adc_descripcion", title: 'Condición Adicional', width: 300, attributes:{ style: "white-space:nowrap; overflow: hidden; text-overflow: ellipsis;"},
										headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Condición Adicional</div>',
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

					//validacion de formulario de la condicion especial

					FormValidation({ form: $('#modalRegistroContrato #formRegistroContratoCondicionEspecial'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'ArchivoCondicionEspecial', modal: $("#modalRegistroContrato"), closeModal: false, success: function(jsn){

						$.toast({
							class: 'info',
							message: 'Cargando Vista Previa...',
							icon: 'file pdf',
							displayTime: 5000,
							showProgress: 'bottom',
							classProgress: 'black'
						});
						
						$("#modalRegistroContrato #pdfViewerContrato").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.archivo);
						$("#modalRegistroContrato .dimmer").removeClass('active');

						$("#modalRegistroContrato #formRegistroContratoCondicionEspecial input[name='ven_arc_cond_esp__ven_arc_id']").val(jsn.id);

						$("#modalRegistroContrato #ListadoContratoCondicionEspecial").data('kendoGrid').dataSource.transport.parameterMap = function(options){ 

							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.table = 'ArchivoCondicionEspecial';
							options.archivo = jsn.id;
							
							return options;
							
						 };

						$("#modalRegistroContrato #ListadoContratoCondicionEspecial").data('kendoGrid').dataSource.read();
					
					}});

					kendoDropDownList({ input: $("#modalRegistroContrato #formRegistroContratoCondicionEspecial #ListadoCondicionEspecial"), text: 'ven_cond_esp_descripcion_truncado', value: 'ven_cond_esp_descripcion', url: '/ventas/wsg/procesos-venta/listado-datos', table: 'CondicionEspecial', option: "-Seleccione-", label: "Seleccionar Condición Especial", 
						change: function(e){

							if($("#modalRegistroContrato #formRegistroContratoCondicionEspecial #ListadoCondicionEspecial").data('kendoDropDownList').value()){

								$("#modalRegistroContrato #formRegistroContratoCondicionEspecial").form('submit');
								$("#modalRegistroContrato #formRegistroContratoCondicionEspecial #ListadoCondicionEspecial").data('kendoDropDownList').value(-1);

							}

						}
					});


					TableKendo({
						variable: 'ContratoCondicionEspecial',
						input: $("#modalRegistroContrato #ListadoContratoCondicionEspecial"),
						height: "500",
						url: '/ventas/wsg/procesos-venta/listado-datos',
						autoBind: false,
						parameterMap: function(options){
							
							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.table = 'ArchivoCondicionEspecial';
							
							return options;
						},
						fields: {
							id: 'ven_arc_cond_esp_id',
							fields: {}
						},
						columns: [
							{
								title: "",
								headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Condiciones Especiales Agregados</div>',
								headerAttributes: { style: "background: white; text-align: center; color: blue;"},
								//sticky: true, stickable: true,
								columns: [
									{
										field: "", title: "", width: 150, attributes:{ style: "text-align: center;"}, headerAttributes: { style: "text-align: center;" },
										headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Acciones</div>',
										template: '<a class="ui blue icon label" data-content="Editar" data-variation="tiny blue" data-position="left center" onclick="editarContratoCondicionEspecial(#= ven_arc_cond_esp_id #);"><i class="edit outline icon"></i></a>'+
												  '<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="eliminarContratoCondicionEspecial(#= ven_arc_cond_esp_id #);"><i class="trash icon"></i></a>',
										hidden: false, sortable: false, filterable: false, sticky: true, stickable: true
									},
									{
										field: "ven_arc_cond_esp_descripcion", title: 'Condición Especial', width: 300, attributes:{ style: "white-space:nowrap; overflow: hidden; text-overflow: ellipsis;"},
										headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Condición Especial</div>',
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
				}
			}
		});			

	}
	
	function modalRegistroContrato(){
		
		$("#modalRegistroContrato").dimmer('show');
		
		$("#modalRegistroContrato").modal({
			autofocus: false,
			closable: false,
			onShow: function(){
				
				modalFuncionalidaContrato();		

			},
			onVisible: function(){
				
				$("#modalRegistroContrato").dimmer('hide');
				
			},
			onApprove: function(){

				return false;

			}
			
		}).modal('show');
		
	}

	function modalEditarContrato(id){

		let loading = $('#ContenedorPrincipalVentas').dimmer({
			closable: true,
			displayLoader: true,
			loaderVariation: 'slow blue medium elastic',
			loaderText: 'Cargando...'
		}).dimmer('show');
		
		$.ajax({
			method: 'post',
			url: '/ventas/wsg/procesos-venta/seleccionar-datos',
			data: { id: id, table: 'Archivo' }
		}).done(function(jsn){
			
			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}
			
			if(jsn.status == 2){
				
				$("#modalRegistroContrato").modal({
					autofocus: false,
					closable: false,
					onShow: function(){

						$("#modalRegistroContrato").dimmer('show');

						modalFuncionalidaContrato();

						//------ Form Principal del contrato -----//

						$(this).find('#formRegistroContratoPrincipal').form('clear');

						let formNamesPrincipal = $(this).find('#formRegistroContratoPrincipal').serializeArray(); // obtiene todos inputs y values que tengan asignado un name

						$.each(formNamesPrincipal, function(index, element){
			
							$('#modalRegistroContrato #formRegistroContratoPrincipal').form('set value', element.name, jsn.datosArchivo[element.name]);

						});

						$(this).find("#formRegistroContratoPrincipal input[name='ven_arc_idioma'][value='"+jsn.datosArchivo.ven_arc_idioma+"']").prop("checked", true);
						$(this).find("#formRegistroContratoPrincipal input[name='ven_arc_inicial_vendedor']").prop("checked", jsn.datosArchivo.ven_arc_inicial_vendedor);
						

						$(this).find(".dimmer").removeClass('active');

						$("#modalRegistroContrato #pdfViewerContrato").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.datosArchivo.ven_arc_id);

						//------ form productos del contrato ----//

						$(this).find("#formRegistroContratoProducto input[name='ven_arc_prod__ven_arc_id']").val(jsn.datosArchivo.ven_arc_id);

						$(this).find("#ListadoContratoProductos").data('kendoGrid').dataSource.transport.parameterMap = function(options){ 

							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.table = 'ArchivoProducto';
							options.archivo = jsn.datosArchivo.ven_arc_id;
							
							return options;
							
						 };
						$(this).find("#ListadoContratoProductos").data('kendoGrid').dataSource.read();

						//------- form condiciones del contrato ----//

						$(this).find('#formRegistroContratoCondiciones').form('clear');

						let formNamesCondiciones = $(this).find('#formRegistroContratoCondiciones').serializeArray(); // obtiene todos inputs y values que tengan asignado un name
		
						$.each(formNamesCondiciones, function(index, element){
			
							$('#modalRegistroContrato #formRegistroContratoCondiciones').form('set value', element.name, jsn.datosArchivo[element.name]);

						});

						//------------ form documentos del contrato --------//

						$(this).find("#formRegistroContratoDocumento input[name='ven_arc_doc__ven_arc_id']").val(jsn.datosArchivo.ven_arc_id);

						$(this).find("#ListadoContratoDocumento").data('kendoGrid').dataSource.transport.parameterMap = function(options){ 

							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.table = 'ArchivoDocumento';
							options.archivo = jsn.datosArchivo.ven_arc_id;
							
							return options;
							
						 };
						$(this).find("#ListadoContratoDocumento").data('kendoGrid').dataSource.read();

						//------- form inspeccion del contrato ----//

						$(this).find('#formRegistroContratoInspeccion').form('clear');

						let formNamesInspeccion = $(this).find('#formRegistroContratoInspeccion').serializeArray(); // obtiene todos inputs y values que tengan asignado un name
		
						$.each(formNamesInspeccion, function(index, element){
			
							$('#modalRegistroContrato #formRegistroContratoInspeccion').form('set value', element.name, jsn.datosArchivo[element.name]);

						});

						$(this).find("#formRegistroContratoInspeccion input[name='ven_arc_inspeccion_ignore']").prop("checked", jsn.datosArchivo.ven_arc_inspeccion_ignore);

						//------------ form condicion adicional del contrato --------//

						$(this).find("#formRegistroContratoCondicionAdicional input[name='ven_arc_cond_adc__ven_arc_id']").val(jsn.datosArchivo.ven_arc_id);

						$(this).find("#ListadoContratoCondicionAdicional").data('kendoGrid').dataSource.transport.parameterMap = function(options){ 

							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.table = 'ArchivoCondicionAdicional';
							options.archivo = jsn.datosArchivo.ven_arc_id;
							
							return options;
							
						 };
						$(this).find("#ListadoContratoCondicionAdicional").data('kendoGrid').dataSource.read();

						//------------ form condicion especial del contrato --------//

						$(this).find("#formRegistroContratoCondicionEspecial input[name='ven_arc_cond_esp__ven_arc_id']").val(jsn.datosArchivo.ven_arc_id);

						$(this).find("#ListadoContratoCondicionEspecial").data('kendoGrid').dataSource.transport.parameterMap = function(options){ 

							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.table = 'ArchivoCondicionEspecial';
							options.archivo = jsn.datosArchivo.ven_arc_id;
							
							return options;
							
						 };
						$(this).find("#ListadoContratoCondicionEspecial").data('kendoGrid').dataSource.read();


					},
					onVisible: function(){

						$("#modalRegistroContrato").dimmer('hide');
					},
					onHide: function(){
						
						$("#modalRegistroContrato").dimmer('show');

					},
					onHidden: function(){

						modalLimpiarContrato();

					},
					onApprove: function(e){
						
						return false;
					}
				}).modal('show');
				
			}
			
			loading.dimmer('hide');
			
		});
		
	}

	function modalLimpiarContrato(){

		$("#modalRegistroContrato").dimmer('hide');

		//----- form principal del contrato ----//
		
		$('#modalRegistroContrato #formRegistroContratoPrincipal').form('clear');
		$('#modalRegistroContrato #formRegistroContratoPrincipal').form('set as clean');

		$('#modalRegistroContrato #formRegistroContratoPrincipal input[name="ven_arc_tipo"]').val('Contrato');
		$('#modalRegistroContrato #formRegistroContratoPrincipal input[name="ven_arc_numero"]').val('Auto Generado');

		$("#modalRegistroContrato .dimmer").addClass('active');

		$("#modalRegistroContrato #pdfViewerContrato").data("kendoPDFViewer").fromFile(null);

		//----- form de productos del contrato ----//

		$('#modalRegistroContrato #formRegistroContratoProducto').form('clear');
		$('#modalRegistroContrato #formRegistroContratoProducto').form('set as clean');
		
		$("#modalRegistroContrato #formRegistroContratoProducto #ListadoContratoProducto").data('kendoDropDownList').value(-1);
		$("#modalRegistroContrato #formRegistroContratoProducto #ListadoContratoProducto").data('kendoDropDownList').readonly(false);
		$("#modalRegistroContrato #editorContratoProductoDescripcion").data('kendoEditor').value('');
		$("#modalRegistroContrato #ListadoContratoProductos").data('kendoGrid').dataSource.data([]);

		//------ form de condiciones del contrato -----//

		$('#modalRegistroContrato #formRegistroContratoCondiciones').form('clear');
		$('#modalRegistroContrato #formRegistroContratoCondiciones').form('set as clean');

		//----- form de documentos del contrato ----//

		$('#modalRegistroContrato #formRegistroContratoDocumento').form('clear');
		$('#modalRegistroContrato #formRegistroContratoDocumento').form('set as clean');

		$("#modalRegistroContrato #ListadoContratoDocumento").data('kendoGrid').dataSource.data([]);

		//------ form de inspeccion del contrato -----//

		$('#modalRegistroContrato #formRegistroContratoInspeccion').form('clear');
		$('#modalRegistroContrato #formRegistroContratoInspeccion').form('set as clean');

		//----- form de condicion adicional del contrato ----//

		$('#modalRegistroContrato #formRegistroContratoCondicionAdicional').form('clear');
		$('#modalRegistroContrato #formRegistroContratoCondicionAdicional').form('set as clean');

		$("#modalRegistroContrato #ListadoContratoCondicionAdicional").data('kendoGrid').dataSource.data([]);

		//----- form de condicion especial del contrato ----//

		$('#modalRegistroContrato #formRegistroContratoCondicionEspecial').form('clear');
		$('#modalRegistroContrato #formRegistroContratoCondicionEspecial').form('set as clean');

		$("#modalRegistroContrato #ListadoContratoCondicionEspecial").data('kendoGrid').dataSource.data([]);

	}

	function modalEliminarContrato(id){

		ModalAcciones({ title: 'Confirmar Eliminar Contrato', url: '/ventas/wsg/procesos-venta/eliminar-datos', data: { id: id, table: 'Archivo' }, kendo: $("#ListadoContrato")});

	}

	function ingresarContrato(id){

		$.ajax({
			method: 'POST',
			url: '/ventas/wsg/procesos-venta/ingresar-archivo',
			data: { id: id }
		}).done(function(jsn){
			
			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});

			$("#ListadoContrato").data('kendoGrid').dataSource.read();
		})

	}

	function revisarContrato(id){

		ModalAcciones({
			title: 'Generar nueva revisión al Contrato?',
			url: '/ventas/wsg/procesos-venta/revisar-archivo',
			data: { id: id},
			kendo: $("#ListadoContrato")
		});

	}

	//------------------- funciones Contrato Producto ------------------//

	function editarContratoProducto(id){

		$("#modalRegistroContrato #formRegistroContratoProducto").closest('.ui.card').addClass('loading');

		$.ajax({
			method: 'POST',
			url: '/ventas/wsg/procesos-venta/seleccionar-datos',
			data: { id: id, table: 'ArchivoProducto' }
		}).done(function(jsn){

			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}

			if(jsn.status == 2){

				$('#modalRegistroContrato #formRegistroContratoProducto').form('clear');

				let formNamesContratoProducto = $('#modalRegistroContrato #formRegistroContratoProducto').serializeArray(); // obtiene todos inputs y values que tengan asignado un name

				$.each(formNamesContratoProducto, function(index, element){
	
					$('#modalRegistroContrato #formRegistroContratoProducto').form('set value', element.name, jsn.datosArchivoProducto[element.name]);

				});

				let selectContratoProducto = $('#modalRegistroContrato #formRegistroContratoProducto select[name="ven_arc_prod__ven_prod_id"]').data("kendoDropDownList");

				//selectContratoProducto.readonly();

				if(!selectContratoProducto.dataSource.get(jsn.datosArchivoProducto['ven_arc_prod__ven_prod_id'])){

					//selectContratoProducto.readonly();

					selectContratoProducto.dataSource.read().then(function() {

						selectContratoProducto.dataSource.add({ ven_prod_titulo: jsn.datosArchivoProducto['ven_prod_titulo'], ven_prod_id: jsn.datosArchivoProducto['ven_prod_id'], art_codigo: jsn.datosArchivoProducto['art_codigo'], ven_prod_talla: jsn.datosArchivoProducto['ven_prod_talla'] });
						selectContratoProducto.value(jsn.datosArchivoProducto['ven_prod_id']);
						//selectContratoProducto.readonly(false);

					});	

				}

				selectContratoProducto.value(jsn.datosArchivoProducto['ven_prod_id']);

				$("#modalRegistroContrato #formRegistroContratoProducto input[name='ven_arc_prod_unir']").prop("checked", jsn.datosArchivoProducto.ven_arc_prod_unir);

				$("#modalRegistroContrato #editorContratoProductoDescripcion").data("kendoEditor").value(htmlEntityDecode(jsn.datosArchivoProducto.ven_arc_prod_descripcion));
				
			}

			$("#modalRegistroContrato #formRegistroContratoProducto").closest('.ui.card').removeClass('loading');

		});

	}

	function eliminarContratoProducto(id){

		$("#modalRegistroContrato #formRegistroContratoProducto").closest('.ui.card').addClass('loading');

		$.ajax({
			method: 'POST',
			url: '/ventas/wsg/procesos-venta/eliminar-datos',
			data: { id: id, table: 'ArchivoProducto' }
		}).done(function(jsn){

			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}

			if(jsn.status == 2){

				$.toast({
					class: 'info',
					message: 'Cargando Vista Previa...',
					icon: 'file pdf',
					displayTime: 5000,
					showProgress: 'bottom',
					classProgress: 'black'
				});

				$("#modalRegistroContrato #pdfViewerContrato").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.archivo);

				$("#modalRegistroContrato #ListadoContratoProductos").data('kendoGrid').dataSource.read();
				
			}

			$("#modalRegistroContrato #formRegistroContratoProducto").closest('.ui.card').removeClass('loading');

		});
		
	}

	function reordenarContratoProducto(this_){

		this_.closest('.ui.segment').addClass('loading');

		$.ajax({
			method: 'post',
			url: '/ventas/wsg/procesos-venta/reordenar-venta-archivo-producto',
			data: { datos: JSON.stringify($("#modalRegistroContrato #ListadoContratoProductos").data("kendoGrid").dataSource.data())}
		}).done(function(jsn){

			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});

			$.toast({
				class: 'info',
				message: 'Cargando Vista Previa...',
				icon: 'file pdf',
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});

			$("#modalRegistroContrato #pdfViewerContrato").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.archivo);
			
			this_.closest('.ui.segment').removeClass('loading');
		
		});

	}

	//------------------------------------------------------------------//

	//------------------ funciones contrato documento ------------------//

	function editarContratoDocumento(id){

		$("#modalRegistroContrato #formRegistroContratoDocumento").closest('.ui.card').addClass('loading');

		$.ajax({
			method: 'POST',
			url: '/ventas/wsg/procesos-venta/seleccionar-datos',
			data: { id: id, table: 'ArchivoDocumento' }
		}).done(function(jsn){

			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}

			if(jsn.status == 2){

				$('#modalRegistroContrato #formRegistroContratoDocumento').form('clear');

				let formNamesCondicionAdicional = $('#modalRegistroContrato #formRegistroContratoDocumento').serializeArray(); // obtiene todos inputs y values que tengan asignado un name

				$.each(formNamesCondicionAdicional, function(index, element){
	
					$('#modalRegistroContrato #formRegistroContratoDocumento').form('set value', element.name, jsn.datosArchivoDocumento[element.name]);

				});
				
			}

			$("#modalRegistroContrato #formRegistroContratoDocumento").closest('.ui.card').removeClass('loading');

		});

	}

	function eliminarContratoDocumento(id){

		$("#modalRegistroContrato #formRegistroContratoDocumento").closest('.ui.card').addClass('loading');

		$.ajax({
			method: 'POST',
			url: '/ventas/wsg/procesos-venta/eliminar-datos',
			data: { id: id, table: 'ArchivoDocumento' }
		}).done(function(jsn){

			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}

			if(jsn.status == 2){

				$.toast({
					class: 'info',
					message: 'Cargando Vista Previa...',
					icon: 'file pdf',
					displayTime: 5000,
					showProgress: 'bottom',
					classProgress: 'black'
				});

				$("#modalRegistroContrato #pdfViewerContrato").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.archivo);

				$("#modalRegistroContrato #ListadoContratoDocumento").data('kendoGrid').dataSource.read();
				
			}

			$("#modalRegistroContrato #formRegistroContratoDocumento").closest('.ui.card').removeClass('loading');

		});
		
	}

	//------------------------------------------------------------------//

	//---------- funciones contrato condicion adicional ----------------//

	function editarContratoCondicionAdicional(id){

		$("#modalRegistroContrato #formRegistroContratoCondicionAdicional").closest('.ui.card').addClass('loading');

		$.ajax({
			method: 'POST',
			url: '/ventas/wsg/procesos-venta/seleccionar-datos',
			data: { id: id, table: 'ArchivoCondicionAdicional' }
		}).done(function(jsn){

			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}

			if(jsn.status == 2){

				$('#modalRegistroContrato #formRegistroContratoCondicionAdicional').form('clear');

				let formNamesCondicionAdicional = $('#modalRegistroContrato #formRegistroContratoCondicionAdicional').serializeArray(); // obtiene todos inputs y values que tengan asignado un name

				$.each(formNamesCondicionAdicional, function(index, element){
	
					$('#modalRegistroContrato #formRegistroContratoCondicionAdicional').form('set value', element.name, jsn.datosArchivoCondicionAdicional[element.name]);

				});
				
			}

			$("#modalRegistroContrato #formRegistroContratoCondicionAdicional").closest('.ui.card').removeClass('loading');

		});

	}

	function eliminarContratoCondicionAdicional(id){

		$("#modalRegistroContrato #formRegistroContratoCondicionAdicional").closest('.ui.card').addClass('loading');

		$.ajax({
			method: 'POST',
			url: '/ventas/wsg/procesos-venta/eliminar-datos',
			data: { id: id, table: 'ArchivoCondicionAdicional' }
		}).done(function(jsn){

			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}

			if(jsn.status == 2){

				$.toast({
					class: 'info',
					message: 'Cargando Vista Previa...',
					icon: 'file pdf',
					displayTime: 5000,
					showProgress: 'bottom',
					classProgress: 'black'
				});

				$("#modalRegistroContrato #pdfViewerContrato").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.archivo);

				$("#modalRegistroContrato #ListadoContratoCondicionAdicional").data('kendoGrid').dataSource.read();
				
			}

			$("#modalRegistroContrato #formRegistroContratoCondicionAdicional").closest('.ui.card').removeClass('loading');

		});
		
	}

	//------------------------------------------------------------------//

	//---------- funciones contrato condicion adicional ----------------//

	function editarContratoCondicionEspecial(id){

		$("#modalRegistroContrato #formRegistroContratoCondicionEspecial").closest('.ui.card').addClass('loading');

		$.ajax({
			method: 'POST',
			url: '/ventas/wsg/procesos-venta/seleccionar-datos',
			data: { id: id, table: 'ArchivoCondicionEspecial' }
		}).done(function(jsn){

			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}

			if(jsn.status == 2){

				$('#modalRegistroContrato #formRegistroContratoCondicionEspecial').form('clear');

				let formNamesCondicionAdicional = $('#modalRegistroContrato #formRegistroContratoCondicionEspecial').serializeArray(); // obtiene todos inputs y values que tengan asignado un name

				$.each(formNamesCondicionAdicional, function(index, element){
	
					$('#modalRegistroContrato #formRegistroContratoCondicionEspecial').form('set value', element.name, jsn.datosArchivoCondicionEspecial[element.name]);

				});
				
			}

			$("#modalRegistroContrato #formRegistroContratoCondicionEspecial").closest('.ui.card').removeClass('loading');

		});

	}

	function eliminarContratoCondicionEspecial(id){

		$("#modalRegistroContrato #formRegistroContratoCondicionEspecial").closest('.ui.card').addClass('loading');

		$.ajax({
			method: 'POST',
			url: '/ventas/wsg/procesos-venta/eliminar-datos',
			data: { id: id, table: 'ArchivoCondicionEspecial' }
		}).done(function(jsn){

			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}

			if(jsn.status == 2){

				$.toast({
					class: 'info',
					message: 'Cargando Vista Previa...',
					icon: 'file pdf',
					displayTime: 5000,
					showProgress: 'bottom',
					classProgress: 'black'
				});

				$("#modalRegistroContrato #pdfViewerContrato").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.archivo);

				$("#modalRegistroContrato #ListadoContratoCondicionEspecial").data('kendoGrid').dataSource.read();
				
			}

			$("#modalRegistroContrato #formRegistroContratoCondicionEspecial").closest('.ui.card').removeClass('loading');

		});
		
	}

	//------------------------------------------------------------------//
	
	/* **************************************************************** */
	
	//--------------- funciones Proforma ---------------------//

	function modalFuncionalidaProforma(){

		$("#modalRegistroProforma #menuRegistro .item").tab({
			ignoreFirstLoad: true,
			onFirstLoad: function(tabPath, parameterArray, historyEvent){
				
				switch(tabPath){
					case 'RegistroProforma':

					//Validacion de formulario de la primera parte del contrato

					FormValidation({ form: $('#modalRegistroProforma #formRegistroProformaPrincipal'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'Archivo', modal: $("#modalRegistroProforma"), closeModal: false, grid: $("#ListadoProforma"), success: function(jsn){

						$.toast({
							class: 'info',
							message: 'Cargando Vista Previa...',
							icon: 'file pdf',
							displayTime: 5000,
							showProgress: 'bottom',
							classProgress: 'black'
						});
						
						$("#modalRegistroProforma #pdfViewerProforma").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.archivo);
						//$("#modalRegistroProforma #pdfViewerProforma").data("kendoPDFViewer").setOptions({ messages: { defaultFileName: jsn.fileName}});
						$("#modalRegistroProforma .dimmer").removeClass('active');

						$("#modalRegistroProforma #formRegistroProformaPrincipal input[name='ven_arc_id']").val(jsn.id);
						$("#modalRegistroProforma #formRegistroProformaPrincipal input[name='ven_arc_numero']").val(jsn.numero);

						$("#modalRegistroProforma #formRegistroProformaProducto input[name='ven_arc_prod__ven_arc_id']").val(jsn.id);

						$("#modalRegistroProforma #formRegistroProformaCondiciones input[name='ven_arc_id']").val(jsn.id);
						$("#modalRegistroProforma #formRegistroProformaDocumento input[name='ven_arc_doc__ven_arc_id']").val(jsn.id);
						$("#modalRegistroProforma #formRegistroProformaCondicionAdicional input[name='ven_arc_cond_adc__ven_arc_id']").val(jsn.id);
					
						}, clear: false, 
						rules: 
							{ 
							idioma: 
								{ 
									identifier  : 'ven_arc_idioma', 
									rules: [ 
										{ type   : 'regExp[^(Español|Ingles)$]', prompt : 'Seleccionar Idioma' }
									] 
								}, 
							correoVendedor: 
								{
									identifier : 'ven_arc_vendedor_segundo_correo',
									optional   : true,
									rules: [
										{ type   : 'email' }
									]
								},
							correoComprador: 
								{
									identifier : 'ven_arc_comprador_segundo_correo',
									optional   : true,
									rules: [
										{ type   : 'email' }
									]
								} 
						}
					});

					kendoPdfViewer({ input: $("#modalRegistroProforma #pdfViewerProforma"), items: ["pager","spacer","zoom","spacer","search", { type: "button", icon: 'download', click: function () { toastDescarga( $("#modalRegistroProforma #formRegistroProformaPrincipal input[name='ven_arc_id']").val(), 'Archivo', $("#modalRegistroProforma") ) } }], scale: 100 });

					$("#modalRegistroProforma #CheckProformaEspañol, #modalRegistroProforma #CheckProformaIngles").on("input", function (){

						if($("#modalRegistroProforma input[name='ven_arc_id']").val() != ''){

							$('#modalRegistroProforma #formRegistroProformaPrincipal').submit();

						}else{

							$.toast({
								class: 'info',
								message: 'Cargando Vista Previa...',
								icon: 'file pdf',
								displayTime: 5000,
								showProgress: 'bottom',
								classProgress: 'black'
							});
							
							$("#modalRegistroProforma #pdfViewerProforma").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?tipo=Proforma&idioma=" + $(this).val());
							$("#modalRegistroProforma #pdfViewerProforma").data("kendoPDFViewer").setOptions({ messages: { defaultFileName: 'Documento' }});
							$("#modalRegistroProforma #pdfViewerProforma .dimmer").removeClass('active');

						}

					});

					InputSearch({ input: $("#modalRegistroProforma #searchProformaVendedor"), url: "/ventas/wsg/procesos-venta/listado-datos?q={query}&table=Empresa", title: "ven_emp_nombre", onSelect: function(result, response){

						$("#modalRegistroProforma input[name='ven_arc_vendedor_tipo_identificacion']").val(result.ven_emp_tipo_identificacion);
						$("#modalRegistroProforma input[name='ven_arc_vendedor_numero_identificacion']").val(result.ven_emp_numero_identificacion);
						$("#modalRegistroProforma input[name='ven_arc_vendedor_direccion']").val(result.ven_emp_direccion + ((result.ven_emp_distrito) ? ', ' + result.ven_emp_distrito : '' ) + ', ' + result.ven_emp_departamento + ', ' + result.ven_emp_pais);
						$("#modalRegistroProforma input[name='ven_arc_vendedor_telefono']").val(result.ven_emp_telefono);
						$("#modalRegistroProforma input[name='ven_arc_vendedor_contacto']").val(result.ven_emp_contacto_nombre);
						$("#modalRegistroProforma input[name='ven_arc_vendedor_correo']").val(result.ven_emp_contacto_correo);
						$("#modalRegistroProforma input[name='ven_arc_vendedor_segundo_contacto']").val(result.ven_emp_contacto_nombre_segundo);
						$("#modalRegistroProforma input[name='ven_arc_vendedor_segundo_correo']").val(result.ven_emp_contacto_correo_segundo);
						$("#modalRegistroProforma input[name='ven_arc_vendedor_codigo_postal']").val(result.ven_emp_codigo_postal);

					}, preserveHTML: true, cache: true, automatic: true, minCharacters: 3 });

					InputSearch({ input: $("#modalRegistroProforma #searchProformaComprador"), url: "/ventas/wsg/procesos-venta/listado-datos?q={query}&table=Empresa", title: "ven_emp_nombre", onSelect: function(result, response){

						$("#modalRegistroProforma input[name='ven_arc_comprador_tipo_identificacion']").val(result.ven_emp_tipo_identificacion);
						$("#modalRegistroProforma input[name='ven_arc_comprador_numero_identificacion']").val(result.ven_emp_numero_identificacion);
						$("#modalRegistroProforma input[name='ven_arc_comprador_direccion']").val(result.ven_emp_direccion + ((result.ven_emp_distrito) ? ', ' + result.ven_emp_distrito : '' ) + ', ' + result.ven_emp_departamento + ', ' + result.ven_emp_pais);
						$("#modalRegistroProforma input[name='ven_arc_comprador_telefono']").val(result.ven_emp_telefono);
						$("#modalRegistroProforma input[name='ven_arc_comprador_contacto']").val(result.ven_emp_contacto_nombre);
						$("#modalRegistroProforma input[name='ven_arc_comprador_correo']").val(result.ven_emp_contacto_correo);
						$("#modalRegistroProforma input[name='ven_arc_comprador_segundo_contacto']").val(result.ven_emp_contacto_nombre_segundo);
						$("#modalRegistroProforma input[name='ven_arc_comprador_segundo_correo']").val(result.ven_emp_contacto_correo_segundo);
						$("#modalRegistroProforma input[name='ven_arc_comprador_codigo_postal']").val(result.ven_emp_codigo_postal);

					}, preserveHTML: true, cache: true, automatic: true, minCharacters: 3 });

					InputSearch({ input: $("#modalRegistroProforma #searchProformaOrigen"), url: "/ventas/wsg/procesos-venta/listado-datos?q={query}&table=Puerto", title: "ven_prt_nombre", onSelect: function(result, response){

						$("#modalRegistroProforma input[name='ven_arc_origen']").val(result.ven_prt_nombre + ', ' + result.ven_prt_pais);

					}, preserveHTML: true, cache: true, automatic: true, minCharacters: 3 });

					InputSearch({ input: $("#modalRegistroProforma #searchProformaDescarga"), url: "/ventas/wsg/procesos-venta/listado-datos?q={query}&table=Puerto", title: "ven_prt_nombre", onSelect: function(result, response){

						$("#modalRegistroProforma input[name='ven_arc_descarga']").val(result.ven_prt_nombre + ', ' + result.ven_prt_pais);

					}, preserveHTML: true, cache: true, automatic: true, minCharacters: 3 });

					InputSearch({ input: $("#modalRegistroProforma #searchProformaIncoterm"), url: "/ventas/wsg/procesos-venta/listado-datos?q={query}&table=Incotermino", title: "ven_inc_descripcion", preserveHTML: true, cache: true, automatic: true, minCharacters: 1 });


					//Validacion de formulario de los productos del contrato

					FormValidation({ form: $('#modalRegistroProforma #formRegistroProformaProducto'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'ArchivoProducto', modal: $("#modalRegistroProforma"), closeModal: false, success: function(jsn){

						$.toast({
							class: 'info',
							message: 'Cargando Vista Previa...',
							icon: 'file pdf',
							displayTime: 5000,
							showProgress: 'bottom',
							classProgress: 'black'
						});
						
						$("#modalRegistroProforma #pdfViewerProforma").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.archivo);
						$("#modalRegistroProforma .dimmer").removeClass('active');

						$("#modalRegistroProforma #formRegistroProformaProducto #ListadoProformaProducto").data('kendoDropDownList').value(-1);
						$("#modalRegistroProforma #formRegistroProformaProducto #ListadoProformaProducto").data('kendoDropDownList').readonly(false);

						$("#modalRegistroProforma #formRegistroProformaProducto input[name='ven_arc_prod__ven_arc_id']").val(jsn.id);

						$("#modalRegistroProforma #ListadoProformaProductos").data('kendoGrid').dataSource.transport.parameterMap = function(options){ 

							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.table= 'ArchivoProducto';
							options.archivo = jsn.id;
							
							return options;
							
						 };

						$("#modalRegistroProforma #ListadoProformaProductos").data('kendoGrid').dataSource.read();

						$("#modalRegistroProforma #editorProformaProductoDescripcion").data("kendoEditor").value("");
					
					}, onValid: function(){

						if($(this).attr('name') == 'ven_arc_prod_precio'){

							let suma = Number($("#modalRegistroProforma input[name='ven_arc_prod_cantidad']").val()) * Number($(this).val());

							$("#modalRegistroProforma input[name='ven_arc_prod_monto']").val(suma.toFixed(2));
						}

						if($(this).attr('name') == 'ven_arc_prod_cantidad'){

							let suma = Number($("#modalRegistroProforma input[name='ven_arc_prod_precio']").val()) * Number($(this).val());

							$("#modalRegistroProforma input[name='ven_arc_prod_monto']").val(suma.toFixed(2));
						}

					 } });

					 kendoDropDownList({ input: $("#modalRegistroProforma #formRegistroProformaProducto #ListadoProformaProducto"), text: 'ven_prod_titulo', value: 'ven_prod_id', url: '/ventas/wsg/procesos-venta/listado-datos', table: 'Producto', option: "-Seleccione-", label: "Producto", 
						select: function(e){

							$("#modalRegistroProforma input[name='ven_arc_prod_titulo']").val(e.dataItem.ven_prod_titulo);
							$("#modalRegistroProforma input[name='ven_arc_prod_nombre']").val(e.dataItem.ven_prod_nombre);
							$("#modalRegistroProforma textarea[name='ven_arc_prod_descripcion']").data('kendoEditor').value('<p><br><strong>' + e.dataItem.ven_prod_titulo + '</strong><br><em>' + e.dataItem.ven_prod_nombre + '</em><br>' + e.dataItem.ven_prod_descripcion + ((e.dataItem.ven_prod_talla) ? '<br><strong> '+ (($("#modalRegistroProforma input[name='ven_arc_idioma']:checked").val() == 'Español') ? 'Talla:' : 'Size:') +' </strong>' + e.dataItem.ven_prod_talla + '</p>' : '</p>'));
							$("#modalRegistroProforma input[name='ven_arc_prod_unidad_monto']").val('USD');

						}
					, fields: { id: 'ven_prod_id' }, template: '<strong>#= ven_prod_titulo # # if(ven_prod_talla){ # - #= ven_prod_talla # # } # </strong><br><em>#= art_codigo #</em>', valueTemplate: '<strong>#= art_codigo #</strong>: <span>#= ven_prod_titulo # # if(ven_prod_talla){ # - #= ven_prod_talla # # } #</span>'});

					KendoEditor({ input: $("#modalRegistroProforma #editorProformaProductoDescripcion")});

					$("#modalRegistroProforma #checkProformaMontoAprox").on("input", function (){

						$("#modalRegistroProforma #formRegistroProformaProducto").closest('.ui.card').addClass('loading');

						let _datos = {};

						_datos[$(this).attr("name")] = $(this).prop('checked');
						_datos['ven_arc_id'] = $('#modalRegistroProforma #formRegistroProformaProducto input[name="ven_arc_prod__ven_arc_id"]').val();

						$.ajax({
							method: 'post',
							url: '/ventas/wsg/procesos-venta/registro-datos',
							data: { datos: JSON.stringify(_datos), table: 'Archivo'}
						}).done(function(jsn){

							$.toast({
								class: 'info',
								message: 'Cargando Vista Previa...',
								icon: 'file pdf',
								displayTime: 5000,
								showProgress: 'bottom',
								classProgress: 'black'
							});
						
							$("#modalRegistroProforma #pdfViewerProforma").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.archivo);

							$("#modalRegistroProforma #formRegistroProformaProducto").closest('.ui.card').removeClass('loading');

						});
						
					});

					TableKendo({
						variable: 'ProformaProducto',
						input: $("#modalRegistroProforma #ListadoProformaProductos"),
						height: "500",
						url: '/ventas/wsg/procesos-venta/listado-datos',
						autoBind: false,
						reorderable: true,
						parameterMap: function(options){
							
							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.table = 'ArchivoProducto';
							
							return options;
						},
						fields: {
							id: 'ven_arc_prod_id',
							fields: {}
						},
						columns: [
							{
								title: "",
								headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Productos Agregados</div>',
								headerAttributes: { style: "background: white; text-align: center; color: blue;"},
								columns: [
									{ draggable: true, headerTemplate: '<a class="ui fluid violet top attached label" style="height: 100%;" onclick="reordenarProformaProducto($(this));"><i class="save icon"></i></a>', width: "40px" },
									{
										field: "", title: "", width: 160, attributes:{ style: "text-align: center;"}, headerAttributes: { style: "text-align: center;" },
										headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Acciones</div>',
										template: ' # if(ven_arc_prod_unir == 1) { # <div class="ui green icon label" data-content="Unificar" data-variation="tiny green" data-position="left center"><i class="compress alternate icon"></i></div> # } else { # <div class="ui basic icon label"><i class="compress alternate icon"></i></div> # } #'+ 
												  '<a class="ui blue icon label" data-content="Editar" data-variation="tiny blue" data-position="left center" onclick="editarProformaProducto(#= ven_arc_prod_id #);"><i class="edit outline icon"></i></a>'+
												  '<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="eliminarProformaProducto(#= ven_arc_prod_id #);"><i class="trash icon"></i></a>',
										hidden: false, sortable: false, filterable: false, sticky: true, stickable: true
									},
									{
										field: "", title: 'Producto', width: 200, attributes:{ style: "text-align: center;" },
										headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Producto</div>',
										template: '#= ven_arc_prod_titulo #<br>#= ven_arc_prod_nombre #',
										hidden: false, sortable: false, filterable: true
									},
									{
										field: "", title: 'Precio', width: 100, attributes:{ style: "text-align: center;" },
										headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Precio</div>',
										template: '#= ven_arc_prod_unidad_precio # <br> #= ven_arc_prod_precio #',
										hidden: false, sortable: false, filterable: true
									},
									{
										field: "", title: 'Cantidad', width: 100, attributes:{ style: "text-align: center;" },
										headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Cantidad</div>',
										template: '#= ven_arc_prod_unidad_cantidad # <br> #= ven_arc_prod_cantidad # # if(ven_arc_prod_detalle_cantidad) { # <br> #= ven_arc_prod_detalle_cantidad #  # } #',
										hidden: false, sortable: false, filterable: true
									},
									{
										field: "", title: 'Monto', width: 100, attributes:{ style: "text-align: center;" },
										headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Monto</div>',
										template: '#= ven_arc_prod_unidad_monto # <br> #= ven_arc_prod_monto #',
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

					//Validacion de formulario de las condiciones del contrato

					FormValidation({ form: $('#modalRegistroProforma #formRegistroProformaCondiciones'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'Archivo', modal: $("#modalRegistroProforma"), closeModal: false, success: function(jsn){

						$.toast({
							class: 'info',
							message: 'Cargando Vista Previa...',
							icon: 'file pdf',
							displayTime: 5000,
							showProgress: 'bottom',
							classProgress: 'black'
						});
						
						$("#modalRegistroProforma #pdfViewerProforma").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.archivo);
						$("#modalRegistroProforma .dimmer").removeClass('active');
					
					}, clear: false });

					InputSearch({ input: $("#modalRegistroProforma #searchProformaDetalle"), url: "/ventas/wsg/procesos-venta/listado-datos?q={query}&table=Detalle", title: "ven_det_descripcion", preserveHTML: true, cache: true, automatic: true, minCharacters: 1 });

					InputSearch({ input: $("#modalRegistroProforma #searchProformaNombreBanco"), url: "/ventas/wsg/procesos-venta/listado-datos?q={query}&table=Cuenta", title: "ven_cuent_banco_nombre", onSelect: function(result, response){

						$("#modalRegistroProforma input[name='ven_arc_direccion_banco']").val(result.ven_cuent_banco_direccion + ', ' + result.ven_cuent_banco_ciudad + ', ' + result.ven_cuent_banco_pais + '. ' + ((result.ven_cuent_banco_telefono) ? 'Tel: ' + result.ven_cuent_banco_telefono : '' ));
						$("#modalRegistroProforma input[name='ven_arc_codigo_swift']").val(result.ven_cuent_code_swift);
						$("#modalRegistroProforma input[name='ven_arc_nombre_cuenta']").val(result.ven_cuent_nombre);
						$("#modalRegistroProforma input[name='ven_arc_numero_cuenta']").val(result.ven_cuent_numero);
						
					}, preserveHTML: true, cache: true, automatic: true, minCharacters: 3 });

					//Validacion de formulario de los documentos

					FormValidation({ form: $('#modalRegistroProforma #formRegistroProformaDocumento'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'ArchivoDocumento', modal: $("#modalRegistroProforma"), closeModal: false, success: function(jsn){

						$.toast({
							class: 'info',
							message: 'Cargando Vista Previa...',
							icon: 'file pdf',
							displayTime: 5000,
							showProgress: 'bottom',
							classProgress: 'black'
						});
						
						$("#modalRegistroProforma #pdfViewerProforma").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.archivo);
						$("#modalRegistroProforma .dimmer").removeClass('active');

						$("#modalRegistroProforma #formRegistroProformaDocumento input[name='ven_arc_doc__ven_arc_id']").val(jsn.id);

						$("#modalRegistroProforma #ListadoProformaDocumento").data('kendoGrid').dataSource.transport.parameterMap = function(options){ 

							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.table = 'ArchivoDocumento';
							options.archivo = jsn.id;
							
							return options;
							
						 };

						$("#modalRegistroProforma #ListadoProformaDocumento").data('kendoGrid').dataSource.read();
					
					}});

					kendoDropDownList({ input: $("#modalRegistroProforma #formRegistroProformaDocumento #ListadoDocumento"), text: 'ven_doc_descripcion', value: 'ven_doc_descripcion', url: '/ventas/wsg/procesos-venta/listado-datos', table: 'Documento', option: "-Seleccione-", label: "Seleccionar Documento", 
						change: function(e){

							if($("#modalRegistroProforma #formRegistroProformaDocumento #ListadoDocumento").data('kendoDropDownList').value()){

								$("#modalRegistroProforma #formRegistroProformaDocumento").form('submit');
								$("#modalRegistroProforma #formRegistroProformaDocumento #ListadoDocumento").data('kendoDropDownList').value(-1);

							}

						}
					});

					TableKendo({
						variable: 'ProformaDocumento',
						input: $("#modalRegistroProforma #ListadoProformaDocumento"),
						height: "500",
						url: '/ventas/wsg/procesos-venta/listado-datos',
						autoBind: false,
						parameterMap: function(options){
							
							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.table = 'ArchivoDocumento';
							
							return options;
						},
						fields: {
							id: 'ven_arc_doc_id',
							fields: {}
						},
						columns: [
							{
								title: "",
								headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Documentos Agregados</div>',
								headerAttributes: { style: "background: white; text-align: center; color: blue;"},
								//sticky: true, stickable: true,
								columns: [
									{
										field: "", title: "", width: 150, attributes:{ style: "text-align: center;"}, headerAttributes: { style: "text-align: center;" },
										headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Acciones</div>',
										template: '<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="eliminarProformaDocumento(#= ven_arc_doc_id #);"><i class="trash icon"></i></a>',
										hidden: false, sortable: false, filterable: false, sticky: true, stickable: true
									},
									{
										field: "ven_arc_doc_descripcion", title: 'Documento', width: 300, attributes:{ style: "text-align: center;" },
										headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Documento</div>',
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

					//validacion de formulario de la condicion adicional

					FormValidation({ form: $('#modalRegistroProforma #formRegistroProformaCondicionAdicional'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'ArchivoCondicionAdicional', modal: $("#modalRegistroProforma"), closeModal: false, success: function(jsn){

						$.toast({
							class: 'info',
							message: 'Cargando Vista Previa...',
							icon: 'file pdf',
							displayTime: 5000,
							showProgress: 'bottom',
							classProgress: 'black'
						});
						
						$("#modalRegistroProforma #pdfViewerProforma").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.archivo);
						$("#modalRegistroProforma .dimmer").removeClass('active');

						$("#modalRegistroProforma #formRegistroProformaCondicionAdicional input[name='ven_arc_cond_adc__ven_arc_id']").val(jsn.id);

						$("#modalRegistroProforma #ListadoProformaCondicionAdicional").data('kendoGrid').dataSource.transport.parameterMap = function(options){ 

							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.table = 'ArchivoCondicionAdicional';
							options.archivo = jsn.id;
							
							return options;
							
						 };

						$("#modalRegistroProforma #ListadoProformaCondicionAdicional").data('kendoGrid').dataSource.read();
					
					}});

					kendoDropDownList({ input: $("#modalRegistroProforma #formRegistroProformaCondicionAdicional #ListadoCondicionAdicional"), text: 'ven_cond_adc_descripcion', value: 'ven_cond_adc_descripcion', url: '/ventas/wsg/procesos-venta/listado-datos', table: 'CondicionAdicional', option: "-Seleccione-", label: "Seleccionar Condición Adicional", 
						change: function(e){

							if($("#modalRegistroProforma #formRegistroProformaCondicionAdicional #ListadoCondicionAdicional").data('kendoDropDownList').value()){

								$("#modalRegistroProforma #formRegistroProformaCondicionAdicional").form('submit');
								$("#modalRegistroProforma #formRegistroProformaCondicionAdicional #ListadoCondicionAdicional").data('kendoDropDownList').value(-1);

							}

						}
					});

					TableKendo({
						variable: 'ProformaCondicionAdicional',
						input: $("#modalRegistroProforma #ListadoProformaCondicionAdicional"),
						height: "500",
						url: '/ventas/wsg/procesos-venta/listado-datos',
						autoBind: false,
						parameterMap: function(options){
							
							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.table = 'ArchivoCondicionAdicional';
							
							return options;
						},
						fields: {
							id: 'ven_arc_cond_adc_id',
							fields: {}
						},
						columns: [
							{
								title: "",
								headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Condiciones Adicionales Agregados</div>',
								headerAttributes: { style: "background: white; text-align: center; color: blue;"},
								//sticky: true, stickable: true,
								columns: [
									{
										field: "", title: "", width: 150, attributes:{ style: "text-align: center;"}, headerAttributes: { style: "text-align: center;" },
										headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Acciones</div>',
										template: '<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="eliminarProformaCondicionAdicional(#= ven_arc_cond_adc_id #);"><i class="trash icon"></i></a>',
										hidden: false, sortable: false, filterable: false, sticky: true, stickable: true
									},
									{
										field: "ven_arc_cond_adc_descripcion", title: 'Condición Adicional', width: 300, attributes:{ style: "text-align: center;" },
										headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Condición Adicional</div>',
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
				}
			}
		});			

	}

	function modalRegistroProforma(){
		
		$("#modalRegistroProforma").dimmer('show');
		
		$("#modalRegistroProforma").modal({
			autofocus: false,
			closable: false,
			onShow: function(){
				
				modalFuncionalidaProforma();		

			},
			onVisible: function(){
				
				$("#modalRegistroProforma").dimmer('hide');
				
			},
			onApprove: function(){

				return false;

			}
			
		}).modal('show');
		
	}

	function modalEditarProforma(id){
		
		let loading = $('#ContenedorPrincipalVentas').dimmer({
			closable: true,
			displayLoader: true,
			loaderVariation: 'slow blue medium elastic',
			loaderText: 'Cargando...'
		}).dimmer('show');
		
		$.ajax({
			method: 'post',
			url: '/ventas/wsg/procesos-venta/seleccionar-datos',
			data: { id: id, table: 'Archivo' }
		}).done(function(jsn){
			
			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}
			
			if(jsn.status == 2){
				
				$("#modalRegistroProforma").modal({
					autofocus: false,
					closable: false,
					onShow: function(){

						$("#modalRegistroProforma").dimmer('show');

						modalFuncionalidaProforma();

						//------ Form Principal de la proforma -----//

						$(this).find('#formRegistroProformaPrincipal').form('clear');

						let formNamesPrincipal = $(this).find('#formRegistroProformaPrincipal').serializeArray(); // obtiene todos inputs y values que tengan asignado un name

						$.each(formNamesPrincipal, function(index, element){
			
							$('#modalRegistroProforma #formRegistroProformaPrincipal').form('set value', element.name, jsn.datosArchivo[element.name]);

						});

						$(this).find("#formRegistroProformaPrincipal input[name='ven_arc_idioma'][value='"+jsn.datosArchivo.ven_arc_idioma+"']").prop("checked", true);
						$(this).find("#formRegistroProformaPrincipal input[name='ven_arc_inicial_vendedor']").prop("checked", jsn.datosArchivo.ven_arc_inicial_vendedor);

						$(this).find(".dimmer").removeClass('active');

						$("#modalRegistroProforma #pdfViewerProforma").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.datosArchivo.ven_arc_id);

						//------ form productos de la proforma ----//

						$(this).find("#formRegistroProformaProducto input[name='ven_arc_prod__ven_arc_id']").val(jsn.datosArchivo.ven_arc_id);

						$(this).find("#ListadoProformaProductos").data('kendoGrid').dataSource.transport.parameterMap = function(options){ 

							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.table = 'ArchivoProducto';
							options.archivo = jsn.datosArchivo.ven_arc_id;
							
							return options;
							
						 };
						$(this).find("#ListadoProformaProductos").data('kendoGrid').dataSource.read();

						//------- form condiciones de la proforma ----//

						$(this).find('#formRegistroProformaCondiciones').form('clear');

						let formNamesCondiciones = $(this).find('#formRegistroProformaCondiciones').serializeArray(); // obtiene todos inputs y values que tengan asignado un name
		
						$.each(formNamesCondiciones, function(index, element){
			
							$('#modalRegistroProforma #formRegistroProformaCondiciones').form('set value', element.name, jsn.datosArchivo[element.name]);

						});


						//------------ form documentos de la proforma --------//

						$(this).find("#formRegistroProformaDocumento input[name='ven_arc_doc__ven_arc_id']").val(jsn.datosArchivo.ven_arc_id);

						$(this).find("#ListadoProformaDocumento").data('kendoGrid').dataSource.transport.parameterMap = function(options){ 

							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.table = 'ArchivoDocumento';
							options.archivo = jsn.datosArchivo.ven_arc_id;
							
							return options;
							
						 };
						$(this).find("#ListadoProformaDocumento").data('kendoGrid').dataSource.read();

						//------------ form condicion adicional de la proforma --------//

						$(this).find("#formRegistroProformaCondicionAdicional input[name='ven_arc_cond_adc__ven_arc_id']").val(jsn.datosArchivo.ven_arc_id);

						$(this).find("#ListadoProformaCondicionAdicional").data('kendoGrid').dataSource.transport.parameterMap = function(options){ 

							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.table = 'ArchivoCondicionAdicional';
							options.archivo = jsn.datosArchivo.ven_arc_id;
							
							return options;
							
						 };
						$(this).find("#ListadoProformaCondicionAdicional").data('kendoGrid').dataSource.read();

					},
					onVisible: function(){

						$("#modalRegistroProforma").dimmer('hide');
					},
					onHide: function(){
						
						$("#modalRegistroProforma").dimmer('show');

					},
					onHidden: function(){

						modalLimpiarProforma();

					},
					onApprove: function(e){
						
						return false;
					}
				}).modal('show');
				
			}
			
			loading.dimmer('hide');
			
		});
		
	}

	function modalLimpiarProforma(){

		$("#modalRegistroProforma").dimmer('hide');

		//----- form principal de la proforma ----//
		
		$('#modalRegistroProforma #formRegistroProformaPrincipal').form('clear');
		$('#modalRegistroProforma #formRegistroProformaPrincipal').form('set as clean');

		$('#modalRegistroProforma #formRegistroProformaPrincipal input[name="ven_arc_tipo"]').val('Proforma');
		$('#modalRegistroProforma #formRegistroProformaPrincipal input[name="ven_arc_numero"]').val('Auto Generado');

		$("#modalRegistroProforma .dimmer").addClass('active');

		$("#modalRegistroProforma #pdfViewerProforma").data("kendoPDFViewer").fromFile(null);

		//----- form de productos de la proforma ----//

		$('#modalRegistroProforma #formRegistroProformaProducto').form('clear');
		$('#modalRegistroProforma #formRegistroProformaProducto').form('set as clean');

		$("#modalRegistroProforma #formRegistroProformaProducto #ListadoProformaProducto").data('kendoDropDownList').value(-1);
		$("#modalRegistroProforma #formRegistroProformaProducto #ListadoProformaProducto").data('kendoDropDownList').readonly(false);
		$("#modalRegistroProforma #ListadoProformaProductos").data('kendoGrid').dataSource.data([]);
		$("#modalRegistroProforma #editorProformaProductoDescripcion").data('kendoEditor').value('');

		//------ form de condiciones de la proforma -----//

		$('#modalRegistroProforma #formRegistroProformaCondiciones').form('clear');
		$('#modalRegistroProforma #formRegistroProformaCondiciones').form('set as clean');

		//----- form de documentos de la proforma ----//

		$('#modalRegistroProforma #formRegistroProformaDocumento').form('clear');
		$('#modalRegistroProforma #formRegistroProformaDocumento').form('set as clean');

		$("#modalRegistroProforma #ListadoProformaDocumento").data('kendoGrid').dataSource.data([]);

		//----- form de condicion adicional de la proforma ----//

		$('#modalRegistroProforma #formRegistroProformaCondicionAdicional').form('clear');
		$('#modalRegistroProforma #formRegistroProformaCondicionAdicional').form('set as clean');

		$("#modalRegistroProforma #ListadoProformaCondicionAdicional").data('kendoGrid').dataSource.data([]);

	}

	function modalEliminarProforma(id){

		ModalAcciones({ title: 'Confirmar Eliminar Proforma', url: '/ventas/wsg/procesos-venta/eliminar-datos', data: { id: id, table: 'Archivo' }, kendo: $("#ListadoProforma")});
		
	}

	function ingresarProforma(id){

		$.ajax({
			method: 'POST',
			url: '/ventas/wsg/procesos-venta/ingresar-archivo',
			data: { id: id }
		}).done(function(jsn){
			
			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});

			$("#ListadoProforma").data('kendoGrid').dataSource.read();
		})

	}

	function revisarProforma(id){

		ModalAcciones({
			title: 'Generar nueva revisión al Contrato?',
			url: '/ventas/wsg/procesos-venta/revisar-archivo',
			data: { id: id},
			kendo: $("#ListadoProforma")
		});

	}

	//----------------------------------------------------------//

	//------------ funciones proforma Producto ------------------//

	function editarProformaProducto(id){

		$("#modalRegistroProforma #formRegistroProformaProducto").closest('.ui.card').addClass('loading');

		$.ajax({
			method: 'POST',
			url: '/ventas/wsg/procesos-venta/seleccionar-datos',
			data: { id: id, table: 'ArchivoProducto' }
		}).done(function(jsn){

			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}

			if(jsn.status == 2){

				$('#modalRegistroProforma #formRegistroProformaProducto').form('clear');

				let formNamesCondicionAdicional = $('#modalRegistroProforma #formRegistroProformaProducto').serializeArray(); // obtiene todos inputs y values que tengan asignado un name

				$.each(formNamesCondicionAdicional, function(index, element){
	
					$('#modalRegistroProforma #formRegistroProformaProducto').form('set value', element.name, jsn.datosArchivoProducto[element.name]);

				});

				let selectProformaProducto = $('#modalRegistroProforma #formRegistroProformaProducto select[name="ven_arc_prod__ven_prod_id"]').data("kendoDropDownList");

				//selectProformaProducto.readonly();


				if(!selectProformaProducto.dataSource.get(jsn.datosArchivoProducto['ven_arc_prod__ven_prod_id'])){

					//selectProformaProducto.readonly();

					selectProformaProducto.dataSource.read().then(function() {

						selectProformaProducto.dataSource.add({ ven_prod_titulo: jsn.datosArchivoProducto['ven_prod_titulo'], ven_prod_id: jsn.datosArchivoProducto['ven_prod_id'], art_codigo: jsn.datosArchivoProducto['art_codigo'], ven_prod_talla: jsn.datosArchivoProducto['ven_prod_talla'] });
						selectProformaProducto.value(jsn.datosArchivoProducto['ven_prod_id']);
						//selectProformaProducto.readonly(false);

					});	

				}

				selectProformaProducto.value(jsn.datosArchivoProducto['ven_prod_id']);

				$("#modalRegistroProforma #formRegistroProformaProducto input[name='ven_arc_prod_unir']").prop("checked", jsn.datosArchivoProducto.ven_arc_prod_unir);

				$("#modalRegistroProforma #editorProformaProductoDescripcion").data("kendoEditor").value(htmlEntityDecode(jsn.datosArchivoProducto.ven_arc_prod_descripcion));
				
			}

			$("#modalRegistroProforma #formRegistroProformaProducto").closest('.ui.card').removeClass('loading');

		});

	}

	function eliminarProformaProducto(id){

		$("#modalRegistroProforma #formRegistroProformaProducto").closest('.ui.card').addClass('loading');

		$.ajax({
			method: 'POST',
			url: '/ventas/wsg/procesos-venta/eliminar-datos',
			data: { id: id, table: 'ArchivoProducto' }
		}).done(function(jsn){

			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}

			if(jsn.status == 2){

				$.toast({
					class: 'info',
					message: 'Cargando Vista Previa...',
					icon: 'file pdf',
					displayTime: 5000,
					showProgress: 'bottom',
					classProgress: 'black'
				});

				$("#modalRegistroProforma #pdfViewerProforma").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.archivo);

				$("#modalRegistroProforma #ListadoProformaProductos").data('kendoGrid').dataSource.read();
				
			}

			$("#modalRegistroProforma #formRegistroProformaProducto").closest('.ui.card').removeClass('loading');

		});
		
	}

	function reordenarProformaProducto(this_){

		this_.closest('.ui.segment').addClass('loading');

		$.ajax({
			method: 'post',
			url: '/ventas/wsg/procesos-venta/reordenar-venta-archivo-producto',
			data: { datos: JSON.stringify($("#modalRegistroProforma #ListadoProformaProductos").data("kendoGrid").dataSource.data())}
		}).done(function(jsn){

			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});

			$.toast({
				class: 'info',
				message: 'Cargando Vista Previa...',
				icon: 'file pdf',
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});

			$("#modalRegistroProforma #pdfViewerProforma").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.archivo);
			
			this_.closest('.ui.segment').removeClass('loading');
		
		});

	}

	//------------------------------------------------------------//

	//--------------- funciones proforma documento ---------------//

	function editarProformaDocumento(id){

		$("#modalRegistroProforma #formRegistroProformaDocumento").closest('.ui.card').addClass('loading');

		$.ajax({
			method: 'POST',
			url: '/ventas/wsg/procesos-venta/seleccionar-datos',
			data: { id: id, table: 'ArchivoDocumento' }
		}).done(function(jsn){

			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}

			if(jsn.status == 2){

				$('#modalRegistroProforma #formRegistroProformaDocumento').form('clear');

				let formNamesCondicionAdicional = $('#modalRegistroProforma #formRegistroProformaDocumento').serializeArray(); // obtiene todos inputs y values que tengan asignado un name

				$.each(formNamesCondicionAdicional, function(index, element){
	
					$('#modalRegistroProforma #formRegistroProformaDocumento').form('set value', element.name, jsn.datosArchivoDocumento[element.name]);

				});
				
			}

			$("#modalRegistroProforma #formRegistroProformaDocumento").closest('.ui.card').removeClass('loading');

		});

	}

	function eliminarProformaDocumento(id){

		$("#modalRegistroProforma #formRegistroProformaDocumento").closest('.ui.card').addClass('loading');

		$.ajax({
			method: 'POST',
			url: '/ventas/wsg/procesos-venta/eliminar-datos',
			data: { id: id, table: 'ArchivoDocumento' }
		}).done(function(jsn){

			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}

			if(jsn.status == 2){

				$.toast({
					class: 'info',
					message: 'Cargando Vista Previa...',
					icon: 'file pdf',
					displayTime: 5000,
					showProgress: 'bottom',
					classProgress: 'black'
				});

				$("#modalRegistroProforma #pdfViewerProforma").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.archivo);

				$("#modalRegistroProforma #ListadoProformaDocumento").data('kendoGrid').dataSource.read();
				
			}

			$("#modalRegistroProforma #formRegistroProformaDocumento").closest('.ui.card').removeClass('loading');

		});
		
	}

	//------------------------------------------------------------//

	//---------- funciones proforma condicion adicional ----------//

	function editarProformaCondicionAdicional(id){

		$("#modalRegistroProforma #formRegistroProformaCondicionAdicional").closest('.ui.card').addClass('loading');

		$.ajax({
			method: 'POST',
			url: '/ventas/wsg/procesos-venta/seleccionar-datos',
			data: { id: id, table: 'ArchivoCondicionAdicional'}
		}).done(function(jsn){

			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}

			if(jsn.status == 2){

				$('#modalRegistroProforma #formRegistroProformaCondicionAdicional').form('clear');

				let formNamesCondicionAdicional = $('#modalRegistroProforma #formRegistroProformaCondicionAdicional').serializeArray(); // obtiene todos inputs y values que tengan asignado un name

				$.each(formNamesCondicionAdicional, function(index, element){
	
					$('#modalRegistroProforma #formRegistroProformaCondicionAdicional').form('set value', element.name, jsn.datosArchivoCondicionAdicional[element.name]);

				});
				
			}

			$("#modalRegistroProforma #formRegistroProformaCondicionAdicional").closest('.ui.card').removeClass('loading');

		});

	}

	function eliminarProformaCondicionAdicional(id){

		$("#modalRegistroProforma #formRegistroProformaCondicionAdicional").closest('.ui.card').addClass('loading');

		$.ajax({
			method: 'POST',
			url: '/ventas/wsg/procesos-venta/eliminar-datos',
			data: { id: id, table: 'ArchivoCondicionAdicional' }
		}).done(function(jsn){

			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}

			if(jsn.status == 2){

				$.toast({
					class: 'info',
					message: 'Cargando Vista Previa...',
					icon: 'file pdf',
					displayTime: 5000,
					showProgress: 'bottom',
					classProgress: 'black'
				});

				$("#modalRegistroProforma #pdfViewerProforma").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.archivo);

				$("#modalRegistroProforma #ListadoProformaCondicionAdicional").data('kendoGrid').dataSource.read();
				
			}

			$("#modalRegistroProforma #formRegistroProformaCondicionAdicional").closest('.ui.card').removeClass('loading');

		});
		
	}

	//-----------------------------------------------------------------//

	//--------------- funciones Harina ---------------------//

	function modalFuncionalidaHarina(){

		$("#modalRegistroHarina #menuRegistro .item").tab({
			ignoreFirstLoad: true,
			onFirstLoad: function(tabPath, parameterArray, historyEvent){
				
				switch(tabPath){
					case 'RegistroHarina':

					//Validacion de formulario de la primera parte del contrato

					FormValidation({ form: $('#modalRegistroHarina #formRegistroHarinaPrincipal'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'Archivo', modal: $("#modalRegistroHarina"), closeModal: false, grid: $("#ListadoHarina"), success: function(jsn){

						$.toast({
							class: 'info',
							message: 'Cargando Vista Previa...',
							icon: 'file pdf',
							displayTime: 5000,
							showProgress: 'bottom',
							classProgress: 'black'
						});
						
						$("#modalRegistroHarina #pdfViewerHarina").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.archivo);
						$("#modalRegistroHarina .dimmer").removeClass('active');

						$("#modalRegistroHarina #formRegistroHarinaPrincipal input[name='ven_arc_id']").val(jsn.id);
						$("#modalRegistroHarina #formRegistroHarinaPrincipal input[name='ven_arc_numero']").val(jsn.numero);

						$("#modalRegistroHarina #formRegistroHarinaProducto input[name='ven_arc_prod__ven_arc_id']").val(jsn.id);

						$("#modalRegistroHarina #formRegistroHarinaCondiciones input[name='ven_arc_id']").val(jsn.id);
						$("#modalRegistroHarina #formRegistroHarinaDocumento input[name='ven_arc_doc__ven_arc_id']").val(jsn.id);
						$("#modalRegistroHarina #formRegistroHarinaCondicionAdicional input[name='ven_arc_cond_adc__ven_arc_id']").val(jsn.id);
					
						}, clear: false, 
						rules: 
							{ 
							idioma: 
								{ 
									identifier  : 'ven_arc_idioma', 
									rules: [ 
										{ type   : 'regExp[^(Español|Ingles)$]', prompt : 'Seleccionar Idioma' }
									] 
								}, 
							titulo: 
								{ 
									identifier  : 'ven_arc_titulo', 
									rules: [ 
										{ type   : 'regExp[^(Fish|Squid)$]', prompt : 'Seleccionar Titulo' }
									] 
								}, 
							correoVendedor: 
								{
									identifier : 'ven_arc_vendedor_segundo_correo',
									optional   : true,
									rules: [
										{ type   : 'email' }
									]
								},
							correoComprador: 
								{
									identifier : 'ven_arc_comprador_segundo_correo',
									optional   : true,
									rules: [
										{ type   : 'email' }
									]
								} 
						}
					});

					kendoPdfViewer({ input: $("#modalRegistroHarina #pdfViewerHarina"), items: ["pager","spacer","zoom","spacer","search", { type: "button", icon: 'download', click: function () { toastDescarga( $("#modalRegistroHarina #formRegistroHarinaPrincipal input[name='ven_arc_id']").val(), 'Archivo', $("#modalRegistroHarina") ) } }], scale: 100 });

					$("#modalRegistroHarina #CheckHarinaEspañol, #modalRegistroHarina #CheckHarinaIngles").on("input", function (){

						if($("#modalRegistroHarina input[name='ven_arc_id']").val() != ''){

							$('#modalRegistroHarina #formRegistroHarinaPrincipal').submit();

						}else{

							$.toast({
								class: 'info',
								message: 'Cargando Vista Previa...',
								icon: 'file pdf',
								displayTime: 5000,
								showProgress: 'bottom',
								classProgress: 'black'
							});
							
							$("#modalRegistroHarina #pdfViewerHarina").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?tipo=Harina&idioma=" + $(this).val());
							$("#modalRegistroHarina #pdfViewerHarina").data("kendoPDFViewer").setOptions({ messages: { defaultFileName: 'Documento' }});
							$("#modalRegistroHarina #pdfViewerHarina .dimmer").removeClass('active');

						}

					});

					InputSearch({ input: $("#modalRegistroHarina #searchHarinaVendedor"), url: "/ventas/wsg/procesos-venta/listado-datos?q={query}&table=Empresa", title: "ven_emp_nombre", onSelect: function(result, response){

						$("#modalRegistroHarina input[name='ven_arc_vendedor_tipo_identificacion']").val(result.ven_emp_tipo_identificacion);
						$("#modalRegistroHarina input[name='ven_arc_vendedor_numero_identificacion']").val(result.ven_emp_numero_identificacion);
						$("#modalRegistroHarina input[name='ven_arc_vendedor_direccion']").val(result.ven_emp_direccion + ((result.ven_emp_distrito) ? ', ' + result.ven_emp_distrito : '' ) + ', ' + result.ven_emp_departamento + ', ' + result.ven_emp_pais);
						$("#modalRegistroHarina input[name='ven_arc_vendedor_telefono']").val(result.ven_emp_telefono);
						$("#modalRegistroHarina input[name='ven_arc_vendedor_contacto']").val(result.ven_emp_contacto_nombre);
						$("#modalRegistroHarina input[name='ven_arc_vendedor_correo']").val(result.ven_emp_contacto_correo);
						$("#modalRegistroHarina input[name='ven_arc_vendedor_segundo_contacto']").val(result.ven_emp_contacto_nombre_segundo);
						$("#modalRegistroHarina input[name='ven_arc_vendedor_segundo_correo']").val(result.ven_emp_contacto_correo_segundo);
						$("#modalRegistroHarina input[name='ven_arc_vendedor_codigo_postal']").val(result.ven_emp_codigo_postal);

					}, preserveHTML: true, cache: true, automatic: true, minCharacters: 3 });

					InputSearch({ input: $("#modalRegistroHarina #searchHarinaComprador"), url: "/ventas/wsg/procesos-venta/listado-datos?q={query}&table=Empresa", title: "ven_emp_nombre", onSelect: function(result, response){

						$("#modalRegistroHarina input[name='ven_arc_comprador_tipo_identificacion']").val(result.ven_emp_tipo_identificacion);
						$("#modalRegistroHarina input[name='ven_arc_comprador_numero_identificacion']").val(result.ven_emp_numero_identificacion);
						$("#modalRegistroHarina input[name='ven_arc_comprador_direccion']").val(result.ven_emp_direccion + ((result.ven_emp_distrito) ? ', ' + result.ven_emp_distrito : '' ) + ', ' + result.ven_emp_departamento + ', ' + result.ven_emp_pais);
						$("#modalRegistroHarina input[name='ven_arc_comprador_telefono']").val(result.ven_emp_telefono);
						$("#modalRegistroHarina input[name='ven_arc_comprador_contacto']").val(result.ven_emp_contacto_nombre);
						$("#modalRegistroHarina input[name='ven_arc_comprador_correo']").val(result.ven_emp_contacto_correo);
						$("#modalRegistroHarina input[name='ven_arc_comprador_segundo_contacto']").val(result.ven_emp_contacto_nombre_segundo);
						$("#modalRegistroHarina input[name='ven_arc_comprador_segundo_correo']").val(result.ven_emp_contacto_correo_segundo);
						$("#modalRegistroHarina input[name='ven_arc_comprador_codigo_postal']").val(result.ven_emp_codigo_postal);

					}, preserveHTML: true, cache: true, automatic: true, minCharacters: 3 });

					InputSearch({ input: $("#modalRegistroHarina #searchHarinaOrigen"), url: "/ventas/wsg/procesos-venta/listado-datos?q={query}&table=Puerto", title: "ven_prt_nombre", onSelect: function(result, response){

						$("#modalRegistroHarina input[name='ven_arc_origen']").val(result.ven_prt_nombre + ', ' + result.ven_prt_pais);

					}, preserveHTML: true, cache: true, automatic: true, minCharacters: 3 });

					InputSearch({ input: $("#modalRegistroHarina #searchHarinaDescarga"), url: "/ventas/wsg/procesos-venta/listado-datos?q={query}&table=Puerto", title: "ven_prt_nombre", onSelect: function(result, response){

						$("#modalRegistroHarina input[name='ven_arc_descarga']").val(result.ven_prt_nombre + ', ' + result.ven_prt_pais);

					}, preserveHTML: true, cache: true, automatic: true, minCharacters: 3 });

					InputSearch({ input: $("#modalRegistroHarina #searchHarinaIncoterm"), url: "/ventas/wsg/procesos-venta/listado-datos?q={query}&table=Incotermino", title: "ven_inc_descripcion", preserveHTML: true, cache: true, automatic: true, minCharacters: 1 });


					//Validacion de formulario de los productos del contrato

					FormValidation({ form: $('#modalRegistroHarina #formRegistroHarinaProducto'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'ArchivoProducto', modal: $("#modalRegistroHarina"), closeModal: false, success: function(jsn){

						$.toast({
							class: 'info',
							message: 'Cargando Vista Previa...',
							icon: 'file pdf',
							displayTime: 5000,
							showProgress: 'bottom',
							classProgress: 'black'
						});
						
						$("#modalRegistroHarina #pdfViewerHarina").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.archivo);
						$("#modalRegistroHarina .dimmer").removeClass('active');

						$("#modalRegistroHarina #formRegistroHarinaProducto #ListadoHarinaProducto").data('kendoDropDownList').value(-1);
						$("#modalRegistroHarina #formRegistroHarinaProducto #ListadoHarinaProducto").data('kendoDropDownList').readonly(false);

						$("#modalRegistroHarina #formRegistroHarinaProducto input[name='ven_arc_prod__ven_arc_id']").val(jsn.id);

						$("#modalRegistroHarina #ListadoHarinaProductos").data('kendoGrid').dataSource.transport.parameterMap = function(options){ 

							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.table= 'ArchivoProducto';
							options.archivo = jsn.id;
							
							return options;
							
						 };

						$("#modalRegistroHarina #ListadoHarinaProductos").data('kendoGrid').dataSource.read();

						$("#modalRegistroHarina #editorHarinaProductoDescripcion").data("kendoEditor").value("");
					
					}, onValid: function(){

						if($(this).attr('name') == 'ven_arc_prod_precio'){

							let suma = Number($("#modalRegistroHarina input[name='ven_arc_prod_cantidad']").val()) * Number($(this).val());

							$("#modalRegistroHarina input[name='ven_arc_prod_monto']").val(suma.toFixed(2));
						}

						if($(this).attr('name') == 'ven_arc_prod_cantidad'){

							let suma = Number($("#modalRegistroHarina input[name='ven_arc_prod_precio']").val()) * Number($(this).val());

							$("#modalRegistroHarina input[name='ven_arc_prod_monto']").val(suma.toFixed(2));
						}

					 } });

					KendoEditor({ input: $("#modalRegistroHarina #editorHarinaProductoDescripcion")});

					kendoDropDownList({ input: $("#modalRegistroHarina #formRegistroHarinaProducto #ListadoHarinaProducto"), text: 'ven_prod_titulo', value: 'ven_prod_id', url: '/ventas/wsg/procesos-venta/listado-datos', table: 'Producto', option: "-Seleccione-", label: "Producto", 
						select: function(e){

							$("#modalRegistroHarina input[name='ven_arc_prod_titulo']").val(e.dataItem.ven_prod_titulo);
							$("#modalRegistroHarina input[name='ven_arc_prod_nombre']").val(e.dataItem.ven_prod_nombre);
							$("#modalRegistroHarina textarea[name='ven_arc_prod_descripcion']").data('kendoEditor').value('<p><br><strong>' + e.dataItem.ven_prod_titulo + '</strong><br><em>' + e.dataItem.ven_prod_nombre + '</em><br>' + e.dataItem.ven_prod_descripcion + ((e.dataItem.ven_prod_talla) ? '<br><strong> '+ (($("#modalRegistroHarina input[name='ven_arc_idioma']:checked").val() == 'Español') ? 'Talla:' : 'Size:') +' </strong>' + e.dataItem.ven_prod_talla + '</p>' : '</p>'));
							$("#modalRegistroHarina input[name='ven_arc_prod_unidad_monto']").val('USD');

						}
					, fields: { id: 'ven_prod_id' }, template: '<strong>#= ven_prod_titulo # # if(ven_prod_talla){ # - #= ven_prod_talla # # } # </strong><br><em>#= art_codigo #</em>', valueTemplate: '<strong>#= art_codigo #</strong>: <span>#= ven_prod_titulo # # if(ven_prod_talla){ # - #= ven_prod_talla # # } #</span>'});

					$("#modalRegistroHarina #checkHarinaMontoAprox").on("input", function (){

						$("#modalRegistroHarina #formRegistroHarinaProducto").closest('.ui.card').addClass('loading');

						let _datos = {};

						_datos[$(this).attr("name")] = $(this).prop('checked');
						_datos['ven_arc_id'] = $('#modalRegistroHarina #formRegistroHarinaProducto input[name="ven_arc_prod__ven_arc_id"]').val();

						$.ajax({
							method: 'post',
							url: '/ventas/wsg/procesos-venta/registro-datos',
							data: { datos: JSON.stringify(_datos), table: 'Archivo'}
						}).done(function(jsn){

							$.toast({
								class: 'info',
								message: 'Cargando Vista Previa...',
								icon: 'file pdf',
								displayTime: 5000,
								showProgress: 'bottom',
								classProgress: 'black'
							});
						
							$("#modalRegistroHarina #pdfViewerHarina").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.archivo);

							$("#modalRegistroHarina #formRegistroHarinaProducto").closest('.ui.card').removeClass('loading');

						});
						
					});

					TableKendo({
						variable: 'HarinaProducto',
						input: $("#modalRegistroHarina #ListadoHarinaProductos"),
						height: "500",
						url: '/ventas/wsg/procesos-venta/listado-datos',
						autoBind: false,
						reorderable: true,
						parameterMap: function(options){
							
							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.table = 'ArchivoProducto';
							
							return options;
						},
						fields: {
							id: 'ven_arc_prod_id',
							fields: {}
						},
						columns: [
							{
								title: "",
								headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Productos Agregados</div>',
								headerAttributes: { style: "background: white; text-align: center; color: blue;"},
								columns: [
									{ draggable: true, headerTemplate: '<a class="ui fluid violet top attached label" style="height: 100%;" onclick="reordenarHarinaProducto($(this));"><i class="save icon"></i></a>', width: "40px" },
									{
										field: "", title: "", width: 150, attributes:{ style: "text-align: center;"}, headerAttributes: { style: "text-align: center;" },
										headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Acciones</div>',
										template: ' # if(ven_arc_prod_unir == 1) { # <div class="ui green icon label" data-content="Unificar" data-variation="tiny green" data-position="left center"><i class="compress alternate icon"></i></div> # } else { # <div class="ui basic icon label"><i class="compress alternate icon"></i></div> # } #'+ 
												  '<a class="ui blue icon label" data-content="Editar" data-variation="tiny blue" data-position="left center" onclick="editarHarinaProducto(#= ven_arc_prod_id #);"><i class="edit outline icon"></i></a>'+
												  '<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="eliminarHarinaProducto(#= ven_arc_prod_id #);"><i class="trash icon"></i></a>',
										hidden: false, sortable: false, filterable: false, sticky: true, stickable: true
									},
									{
										field: "", title: 'Producto', width: 200, attributes:{ style: "text-align: center;" },
										headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Producto</div>',
										template: '#= ven_arc_prod_titulo #<br>#= ven_arc_prod_nombre #',
										hidden: false, sortable: false, filterable: true
									},
									{
										field: "", title: 'Precio', width: 100, attributes:{ style: "text-align: center;" },
										headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Precio</div>',
										template: '#= ven_arc_prod_unidad_precio # <br> #= ven_arc_prod_precio #',
										hidden: false, sortable: false, filterable: true
									},
									{
										field: "", title: 'Cantidad', width: 100, attributes:{ style: "text-align: center;" },
										headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Cantidad</div>',
										template: '#= ven_arc_prod_unidad_cantidad # <br> #= ven_arc_prod_cantidad # # if(ven_arc_prod_detalle_cantidad) { # <br> #= ven_arc_prod_detalle_cantidad #  # } #',
										hidden: false, sortable: false, filterable: true
									},
									{
										field: "", title: 'Monto', width: 100, attributes:{ style: "text-align: center;" },
										headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Monto</div>',
										template: '#= ven_arc_prod_unidad_monto # <br> #= ven_arc_prod_monto #',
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

					//validacion de formulario de la Dirección

					FormValidation({ form: $('#modalRegistroHarina #formRegistroHarinaDireccionRecojo'), url: '/ventas/wsg/procesos-venta/registro-datos', table:'Archivo', modal: $("#modalRegistroHarina"), closeModal: false, success: function(jsn){

						$.toast({
							class: 'info',
							message: 'Cargando Vista Previa...',
							icon: 'file pdf',
							displayTime: 5000,
							showProgress: 'bottom',
							classProgress: 'black'
						});
						
						$("#modalRegistroHarina #pdfViewerHarina").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.archivo);
						$("#modalRegistroHarina .dimmer").removeClass('active');
					
					}, clear: false });

					$("#modalRegistroHarina #checkHarinaDireccionRecojo").on("input", function (){

						$("#modalRegistroHarina #formRegistroHarinaDireccionRecojo").closest('.ui.card').addClass('loading');

						let _datos = {};

						_datos[$(this).attr("name")] = $(this).prop('checked');
						_datos['ven_arc_id'] = $('#modalRegistroHarina #formRegistroHarinaDireccionRecojo input[name="ven_arc_id"]').val();

						$.ajax({
							method: 'post',
							url: '/ventas/wsg/procesos-venta/registro-datos',
							data: { datos: JSON.stringify(_datos), table: 'Archivo'}
						}).done(function(jsn){

							$.toast({
								class: 'info',
								message: 'Cargando Vista Previa...',
								icon: 'file pdf',
								displayTime: 5000,
								showProgress: 'bottom',
								classProgress: 'black'
							});
						
							$("#modalRegistroHarina #pdfViewerHarina").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.archivo);

							$("#modalRegistroHarina #formRegistroHarinaDireccionRecojo").closest('.ui.card').removeClass('loading');

						});
						
					});

					kendoDropDownList({ input: $("#modalRegistroHarina #formRegistroHarinaDireccionRecojo #ListadoDireccion"), text: 'ven_dir_descripcion', value: 'ven_dir_id', url: '/ventas/wsg/procesos-venta/listado-datos', table: 'Direccion', option: "-Seleccione-", label: "Seleccionar Dirección", 
						change: function(e){

							$("#modalRegistroHarina #formRegistroHarinaDireccionRecojo").form('submit');

						}
					});

					//validacion de formulario de Empaque

					FormValidation({ form: $('#modalRegistroHarina #formRegistroHarinaEmpaque'), url: '/ventas/wsg/procesos-venta/registro-datos', table:'Archivo', modal: $("#modalRegistroHarina"), closeModal: false, success: function(jsn){

						$.toast({
							class: 'info',
							message: 'Cargando Vista Previa...',
							icon: 'file pdf',
							displayTime: 5000,
							showProgress: 'bottom',
							classProgress: 'black'
						});
						
						$("#modalRegistroHarina #pdfViewerHarina").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.archivo);
						$("#modalRegistroHarina .dimmer").removeClass('active');
					
					}, clear: false });

					$("#modalRegistroHarina #checkHarinaEmpaque").on("input", function (){

						$("#modalRegistroHarina #formRegistroHarinaEmpaque").closest('.ui.card').addClass('loading');

						let _datos = {};

						_datos[$(this).attr("name")] = $(this).prop('checked');
						_datos['ven_arc_id'] = $('#modalRegistroHarina #formRegistroHarinaEmpaque input[name="ven_arc_id"]').val();

						$.ajax({
							method: 'post',
							url: '/ventas/wsg/procesos-venta/registro-datos',
							data: { datos: JSON.stringify(_datos), table: 'Archivo'}
						}).done(function(jsn){

							$.toast({
								class: 'info',
								message: 'Cargando Vista Previa...',
								icon: 'file pdf',
								displayTime: 5000,
								showProgress: 'bottom',
								classProgress: 'black'
							});
						
							$("#modalRegistroHarina #pdfViewerHarina").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.archivo);

							$("#modalRegistroHarina #formRegistroHarinaEmpaque").closest('.ui.card').removeClass('loading');

						});
						
					});

					kendoDropDownList({ input: $("#modalRegistroHarina #formRegistroHarinaEmpaque #ListadoEmpaque"), text: 'ven_epq_descripcion', value: 'ven_epq_id', url: '/ventas/wsg/procesos-venta/listado-datos', table: 'Empaque', option: "-Seleccione-", label: "Seleccionar Empaque", 
						change: function(e){
							
							$("#modalRegistroHarina #formRegistroHarinaEmpaque").form('submit');

						}
					});

					//validacion de formulario de Calidad & Peso

					FormValidation({ form: $('#modalRegistroHarina #formRegistroHarinaCalidadPeso'), url: '/ventas/wsg/procesos-venta/registro-datos', table:'Archivo', modal: $("#modalRegistroHarina"), closeModal: false, success: function(jsn){

						$.toast({
							class: 'info',
							message: 'Cargando Vista Previa...',
							icon: 'file pdf',
							displayTime: 5000,
							showProgress: 'bottom',
							classProgress: 'black'
						});
						
						$("#modalRegistroHarina #pdfViewerHarina").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.archivo);
						$("#modalRegistroHarina .dimmer").removeClass('active');
					
					}, clear: false });

					$("#modalRegistroHarina #checkHarinaCalidadPeso").on("input", function (){

						$("#modalRegistroHarina #formRegistroHarinaCalidadPeso").closest('.ui.card').addClass('loading');

						let _datos = {};

						_datos[$(this).attr("name")] = $(this).prop('checked');
						_datos['ven_arc_id'] = $('#modalRegistroHarina #formRegistroHarinaCalidadPeso input[name="ven_arc_id"]').val();

						$.ajax({
							method: 'post',
							url: '/ventas/wsg/procesos-venta/registro-datos',
							data: { datos: JSON.stringify(_datos), table: 'Archivo'}
						}).done(function(jsn){

							$.toast({
								class: 'info',
								message: 'Cargando Vista Previa...',
								icon: 'file pdf',
								displayTime: 5000,
								showProgress: 'bottom',
								classProgress: 'black'
							});
						
							$("#modalRegistroHarina #pdfViewerHarina").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.archivo);

							$("#modalRegistroHarina #formRegistroHarinaCalidadPeso").closest('.ui.card').removeClass('loading');

						});
						
					});

					//Validacion de formulario de las condiciones del Harina

					FormValidation({ form: $('#modalRegistroHarina #formRegistroHarinaCondiciones'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'Archivo', modal: $("#modalRegistroHarina"), closeModal: false, success: function(jsn){

						$.toast({
							class: 'info',
							message: 'Cargando Vista Previa...',
							icon: 'file pdf',
							displayTime: 5000,
							showProgress: 'bottom',
							classProgress: 'black'
						});
						
						$("#modalRegistroHarina #pdfViewerHarina").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.archivo);
						$("#modalRegistroHarina .dimmer").removeClass('active');
					
					}, clear: false });

					InputSearch({ input: $("#modalRegistroHarina #searchHarinaDetalle"), url: "/ventas/wsg/procesos-venta/listado-datos?q={query}&table=Detalle", title: "ven_det_descripcion", preserveHTML: true, cache: true, automatic: true, minCharacters: 1 });

					InputSearch({ input: $("#modalRegistroHarina #searchHarinaNombreBanco"), url: "/ventas/wsg/procesos-venta/listado-datos?q={query}&table=Cuenta", title: "ven_cuent_banco_nombre", onSelect: function(result, response){

						$("#modalRegistroHarina input[name='ven_arc_direccion_banco']").val(result.ven_cuent_banco_direccion + ', ' + result.ven_cuent_banco_ciudad + ', ' + result.ven_cuent_banco_pais + '. ' + ((result.ven_cuent_banco_telefono) ? 'Tel: ' + result.ven_cuent_banco_telefono : '' ));
						$("#modalRegistroHarina input[name='ven_arc_codigo_swift']").val(result.ven_cuent_code_swift);
						$("#modalRegistroHarina input[name='ven_arc_nombre_cuenta']").val(result.ven_cuent_nombre);
						$("#modalRegistroHarina input[name='ven_arc_numero_cuenta']").val(result.ven_cuent_numero);
						
					}, preserveHTML: true, cache: true, automatic: true, minCharacters: 3 });

					//Validacion de formulario de los documentos

					FormValidation({ form: $('#modalRegistroHarina #formRegistroHarinaDocumento'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'ArchivoDocumento', modal: $("#modalRegistroHarina"), closeModal: false, success: function(jsn){

						$.toast({
							class: 'info',
							message: 'Cargando Vista Previa...',
							icon: 'file pdf',
							displayTime: 5000,
							showProgress: 'bottom',
							classProgress: 'black'
						});
						
						$("#modalRegistroHarina #pdfViewerHarina").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.archivo);
						$("#modalRegistroHarina .dimmer").removeClass('active');

						$("#modalRegistroHarina #formRegistroHarinaDocumento input[name='ven_arc_doc__ven_arc_id']").val(jsn.id);

						$("#modalRegistroHarina #ListadoHarinaDocumento").data('kendoGrid').dataSource.transport.parameterMap = function(options){ 

							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.table = 'ArchivoDocumento';
							options.archivo = jsn.id;
							
							return options;
							
						 };

						$("#modalRegistroHarina #ListadoHarinaDocumento").data('kendoGrid').dataSource.read();
					
					}});

					kendoDropDownList({ input: $("#modalRegistroHarina #formRegistroHarinaDocumento #ListadoDocumento"), text: 'ven_doc_descripcion', value: 'ven_doc_descripcion', url: '/ventas/wsg/procesos-venta/listado-datos', table: 'Documento', option: "-Seleccione-", label: "Seleccionar Documento", 
						change: function(e){

							if($("#modalRegistroHarina #formRegistroHarinaDocumento #ListadoDocumento").data('kendoDropDownList').value()){

								$("#modalRegistroHarina #formRegistroHarinaDocumento").form('submit');
								$("#modalRegistroHarina #formRegistroHarinaDocumento #ListadoDocumento").data('kendoDropDownList').value(-1);

							}

						}
					});

					TableKendo({
						variable: 'HarinaDocumento',
						input: $("#modalRegistroHarina #ListadoHarinaDocumento"),
						height: "500",
						url: '/ventas/wsg/procesos-venta/listado-datos',
						autoBind: false,
						parameterMap: function(options){
							
							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.table = 'ArchivoDocumento';
							
							return options;
						},
						fields: {
							id: 'ven_arc_doc_id',
							fields: {}
						},
						columns: [
							{
								title: "",
								headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Documentos Agregados</div>',
								headerAttributes: { style: "background: white; text-align: center; color: blue;"},
								//sticky: true, stickable: true,
								columns: [
									{
										field: "", title: "", width: 150, attributes:{ style: "text-align: center;"}, headerAttributes: { style: "text-align: center;" },
										headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Acciones</div>',
										template: '<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="eliminarHarinaDocumento(#= ven_arc_doc_id #);"><i class="trash icon"></i></a>',
										hidden: false, sortable: false, filterable: false, sticky: true, stickable: true
									},
									{
										field: "ven_arc_doc_descripcion", title: 'Documento', width: 300, attributes:{ style: "text-align: center;" },
										headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Documento</div>',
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

					//validacion de formulario de Documento Observación

					FormValidation({ form: $('#modalRegistroHarina #formRegistroHarinaDocumentoObservacion'), url: '/ventas/wsg/procesos-venta/registro-datos', table:'Archivo', modal: $("#modalRegistroHarina"), closeModal: false, success: function(jsn){

						$.toast({
							class: 'info',
							message: 'Cargando Vista Previa...',
							icon: 'file pdf',
							displayTime: 5000,
							showProgress: 'bottom',
							classProgress: 'black'
						});
						
						$("#modalRegistroHarina #pdfViewerHarina").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.archivo);
						$("#modalRegistroHarina .dimmer").removeClass('active');
					
					}, clear: false });

					$("#modalRegistroHarina #checkHarinaDocumentoObservacion").on("input", function (){

						$("#modalRegistroHarina #formRegistroHarinaDocumentoObservacion").closest('.ui.card').addClass('loading');

						let _datos = {};

						_datos[$(this).attr("name")] = $(this).prop('checked');
						_datos['ven_arc_id'] = $('#modalRegistroHarina #formRegistroHarinaDocumentoObservacion input[name="ven_arc_id"]').val();

						$.ajax({
							method: 'post',
							url: '/ventas/wsg/procesos-venta/registro-datos',
							data: { datos: JSON.stringify(_datos), table: 'Archivo'}
						}).done(function(jsn){

							$.toast({
								class: 'info',
								message: 'Cargando Vista Previa...',
								icon: 'file pdf',
								displayTime: 5000,
								showProgress: 'bottom',
								classProgress: 'black'
							});
						
							$("#modalRegistroHarina #pdfViewerHarina").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.archivo);

							$("#modalRegistroHarina #formRegistroHarinaDocumentoObservacion").closest('.ui.card').removeClass('loading');

						});
						
					});

					//validacion de formulario de la condicion adicional

					FormValidation({ form: $('#modalRegistroHarina #formRegistroHarinaCondicionAdicional'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'ArchivoCondicionAdicional', modal: $("#modalRegistroHarina"), closeModal: false, success: function(jsn){

						$.toast({
							class: 'info',
							message: 'Cargando Vista Previa...',
							icon: 'file pdf',
							displayTime: 5000,
							showProgress: 'bottom',
							classProgress: 'black'
						});
						
						$("#modalRegistroHarina #pdfViewerHarina").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.archivo);
						$("#modalRegistroHarina .dimmer").removeClass('active');

						$("#modalRegistroHarina #formRegistroHarinaCondicionAdicional input[name='ven_arc_cond_adc__ven_arc_id']").val(jsn.id);

						$("#modalRegistroHarina #ListadoHarinaCondicionAdicional").data('kendoGrid').dataSource.transport.parameterMap = function(options){ 

							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.table = 'ArchivoCondicionAdicional';
							options.archivo = jsn.id;
							
							return options;
							
						 };

						$("#modalRegistroHarina #ListadoHarinaCondicionAdicional").data('kendoGrid').dataSource.read();
					
					}});

					kendoDropDownList({ input: $("#modalRegistroHarina #formRegistroHarinaCondicionAdicional #ListadoCondicionAdicional"), text: 'ven_cond_adc_descripcion', value: 'ven_cond_adc_descripcion', url: '/ventas/wsg/procesos-venta/listado-datos', table: 'CondicionAdicional', option: "-Seleccione-", label: "Seleccionar Condición Adicional", 
						change: function(e){

							if($("#modalRegistroHarina #formRegistroHarinaCondicionAdicional #ListadoCondicionAdicional").data('kendoDropDownList').value()){

								$("#modalRegistroHarina #formRegistroHarinaCondicionAdicional").form('submit');
								$("#modalRegistroHarina #formRegistroHarinaCondicionAdicional #ListadoCondicionAdicional").data('kendoDropDownList').value(-1);

							}

						}
					});

					TableKendo({
						variable: 'HarinaCondicionAdicional',
						input: $("#modalRegistroHarina #ListadoHarinaCondicionAdicional"),
						height: "500",
						url: '/ventas/wsg/procesos-venta/listado-datos',
						autoBind: false,
						parameterMap: function(options){
							
							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.table = 'ArchivoCondicionAdicional';
							
							return options;
						},
						fields: {
							id: 'ven_arc_cond_adc_id',
							fields: {}
						},
						columns: [
							{
								title: "",
								headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Condiciones Adicionales Agregados</div>',
								headerAttributes: { style: "background: white; text-align: center; color: blue;"},
								//sticky: true, stickable: true,
								columns: [
									{
										field: "", title: "", width: 150, attributes:{ style: "text-align: center;"}, headerAttributes: { style: "text-align: center;" },
										headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Acciones</div>',
										template: '<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="eliminarHarinaCondicionAdicional(#= ven_arc_cond_adc_id #);"><i class="trash icon"></i></a>',
										hidden: false, sortable: false, filterable: false, sticky: true, stickable: true
									},
									{
										field: "ven_arc_cond_adc_descripcion", title: 'Condición Adicional', width: 300, attributes:{ style: "text-align: center;" },
										headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Condición Adicional</div>',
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
				}
			}
		});			

	}

	function modalRegistroHarina(){
		
		$("#modalRegistroHarina").dimmer('show');
		
		$("#modalRegistroHarina").modal({
			autofocus: false,
			closable: false,
			onShow: function(){
				
				modalFuncionalidaHarina();		

			},
			onVisible: function(){
				
				$("#modalRegistroHarina").dimmer('hide');
				
			},
			onApprove: function(){

				return false;

			}
			
		}).modal('show');
		
	}

	function modalEditarHarina(id){

		let loading = $('#ContenedorPrincipalVentas').dimmer({
			closable: true,
			displayLoader: true,
			loaderVariation: 'slow blue medium elastic',
			loaderText: 'Cargando...'
		}).dimmer('show');
		
		$.ajax({
			method: 'post',
			url: '/ventas/wsg/procesos-venta/seleccionar-datos',
			data: { id: id, table: 'Archivo' }
		}).done(function(jsn){
			
			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}
			
			if(jsn.status == 2){
				
				$("#modalRegistroHarina").modal({
					autofocus: false,
					closable: false,
					onShow: function(){

						$("#modalRegistroHarina").dimmer('show');

						modalFuncionalidaHarina();

						//------ Form Principal del Harina -----//

						$(this).find('#formRegistroHarinaPrincipal').form('clear');

						let formNamesPrincipal = $(this).find('#formRegistroHarinaPrincipal').serializeArray(); // obtiene todos inputs y values que tengan asignado un name

						$.each(formNamesPrincipal, function(index, element){
			
							$('#modalRegistroHarina #formRegistroHarinaPrincipal').form('set value', element.name, jsn.datosArchivo[element.name]);

						});

						$(this).find("#formRegistroHarinaPrincipal input[name='ven_arc_idioma'][value='"+jsn.datosArchivo.ven_arc_idioma+"']").prop("checked", true);
						$(this).find("#formRegistroHarinaPrincipal input[name='ven_arc_titulo'][value='"+jsn.datosArchivo.ven_arc_titulo+"']").prop("checked", true);
						$(this).find("#formRegistroHarinaPrincipal input[name='ven_arc_inicial_vendedor']").prop("checked", jsn.datosArchivo.ven_arc_inicial_vendedor);
						

						$(this).find(".dimmer").removeClass('active');

						$("#modalRegistroHarina #pdfViewerHarina").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?Archivo=" + jsn.datosArchivo.ven_arc_id);

						//------ form productos del Harina ----//

						$(this).find("#formRegistroHarinaProducto input[name='ven_arc_prod__ven_arc_id']").val(jsn.datosArchivo.ven_arc_id);

						$(this).find("#ListadoHarinaProductos").data('kendoGrid').dataSource.transport.parameterMap = function(options){ 

							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.table = 'ArchivoProducto';
							options.archivo = jsn.datosArchivo.ven_arc_id;
							
							return options;
							
						};

						$(this).find("#ListadoHarinaProductos").data('kendoGrid').dataSource.read();

						//------- form condiciones del Harina ----//

						$(this).find('#formRegistroHarinaCondiciones').form('clear');

						let formNamesCondiciones = $(this).find('#formRegistroHarinaCondiciones').serializeArray(); // obtiene todos inputs y values que tengan asignado un name
		
						$.each(formNamesCondiciones, function(index, element){
			
							$('#modalRegistroHarina #formRegistroHarinaCondiciones').form('set value', element.name, jsn.datosArchivo[element.name]);

						});


						//------- form inspeccion de la Dirección ----//

						$(this).find('#formRegistroHarinaDireccionRecojo').form('clear');

						let formNamesDireccion = $(this).find('#formRegistroHarinaDireccionRecojo').serializeArray(); // obtiene todos inputs y values que tengan asignado un name
		
						$.each(formNamesDireccion, function(index, element){
			
							$('#modalRegistroHarina #formRegistroHarinaDireccionRecojo').form('set value', element.name, jsn.datosArchivo[element.name]);

						});

						$(this).find("#formRegistroHarinaDireccionRecojo input[name='ven_arc_direccion_recojo_ignore']").prop("checked", jsn.datosArchivo.ven_arc_direccion_recojo_ignore);

						if(jsn.datosArchivo['ven_arc__ven_dir_id']){

							let direccion = $('#modalRegistroHarina #formRegistroHarinaDireccionRecojo select[name="ven_arc__ven_dir_id"]').data("kendoDropDownList");

							if(!direccion.dataSource.data().some(item => item.value === jsn.datosArchivo['ven_arc__ven_dir_id'])){

								direccion.dataSource.add({ ven_dir_descripcion: jsn.datosArchivo['ven_dir_descripcion'], ven_dir_id: jsn.datosArchivo['ven_dir_id']});
								direccion.value(jsn.datosArchivo['ven_dir_id']);

							}  

						}

						//------- form inspeccion del Empaque ----//

						$(this).find('#formRegistroHarinaEmpaque').form('clear');

						let formNamesEmpaque = $(this).find('#formRegistroHarinaEmpaque').serializeArray(); // obtiene todos inputs y values que tengan asignado un name
		
						$.each(formNamesEmpaque, function(index, element){
			
							$('#modalRegistroHarina #formRegistroHarinaEmpaque').form('set value', element.name, jsn.datosArchivo[element.name]);

						});

						$(this).find("#formRegistroHarinaEmpaque input[name='ven_arc_empaque_ignore']").prop("checked", jsn.datosArchivo.ven_arc_empaque_ignore);

						if(jsn.datosArchivo['ven_arc__ven_epq_id']){

							let empaque = $('#modalRegistroHarina #formRegistroHarinaEmpaque select[name="ven_arc__ven_epq_id"]').data("kendoDropDownList");

							if(!empaque.dataSource.data().some(item => item.value === jsn.datosArchivo['ven_arc__ven_epq_id'])){

								empaque.dataSource.add({ ven_epq_descripcion: jsn.datosArchivo['ven_epq_descripcion'], ven_epq_id: jsn.datosArchivo['ven_epq_id']});
								empaque.value(jsn.datosArchivo['ven_epq_id']);

							}  

						}

						//------- form inspeccion del Calidad & Peso ----//

						$(this).find('#formRegistroHarinaCalidadPeso').form('clear');

						let formNamesCalidadPeso = $(this).find('#formRegistroHarinaCalidadPeso').serializeArray(); // obtiene todos inputs y values que tengan asignado un name
		
						$.each(formNamesCalidadPeso, function(index, element){
			
							$('#modalRegistroHarina #formRegistroHarinaCalidadPeso').form('set value', element.name, jsn.datosArchivo[element.name]);

						});

						$(this).find("#formRegistroHarinaCalidadPeso input[name='ven_arc_calidad_peso_ignore']").prop("checked", jsn.datosArchivo.ven_arc_calidad_peso_ignore);

						//------------ form documentos del Harina --------//

						$(this).find("#formRegistroHarinaDocumento input[name='ven_arc_doc__ven_arc_id']").val(jsn.datosArchivo.ven_arc_id);

						$(this).find("#ListadoHarinaDocumento").data('kendoGrid').dataSource.transport.parameterMap = function(options){ 

							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.table = 'ArchivoDocumento';
							options.archivo = jsn.datosArchivo.ven_arc_id;
							
							return options;
							
						};

						$(this).find("#ListadoHarinaDocumento").data('kendoGrid').dataSource.read();

						//------- form inspeccion de Documento Observacion ----//

						$(this).find('#formRegistroHarinaDocumentoObservacion').form('clear');

						let formNamesDocumentoObservacion = $(this).find('#formRegistroHarinaDocumentoObservacion').serializeArray(); // obtiene todos inputs y values que tengan asignado un name
		
						$.each(formNamesDocumentoObservacion, function(index, element){
			
							$('#modalRegistroHarina #formRegistroHarinaDocumentoObservacion').form('set value', element.name, jsn.datosArchivo[element.name]);

						});

						$(this).find("#formRegistroHarinaDocumentoObservacion input[name='ven_arc_documento_observacion_ignore']").prop("checked", jsn.datosArchivo.ven_arc_documento_observacion_ignore);

						//------------ form condicion adicional del Harina --------//

						$(this).find("#formRegistroHarinaCondicionAdicional input[name='ven_arc_cond_adc__ven_arc_id']").val(jsn.datosArchivo.ven_arc_id);

						$(this).find("#ListadoHarinaCondicionAdicional").data('kendoGrid').dataSource.transport.parameterMap = function(options){ 

							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.table = 'ArchivoCondicionAdicional';
							options.archivo = jsn.datosArchivo.ven_arc_id;
							
							return options;
							
						};
						
						$(this).find("#ListadoHarinaCondicionAdicional").data('kendoGrid').dataSource.read();

					},
					onVisible: function(){

						$("#modalRegistroHarina").dimmer('hide');
					},
					onHide: function(){
						
						$("#modalRegistroHarina").dimmer('show');

					},
					onHidden: function(){

						modalLimpiarHarina();

					},
					onApprove: function(e){
						
						return false;
					}
				}).modal('show');
				
			}
			
			loading.dimmer('hide');
			
		});
		
	}

	function modalLimpiarHarina(){

		$("#modalRegistroHarina").dimmer('hide');

		//----- form principal del Harina ----//
		
		$('#modalRegistroHarina #formRegistroHarinaPrincipal').form('clear');
		$('#modalRegistroHarina #formRegistroHarinaPrincipal').form('set as clean');

		$('#modalRegistroHarina #formRegistroHarinaPrincipal input[name="ven_arc_tipo"]').val('Harina');
		$('#modalRegistroHarina #formRegistroHarinaPrincipal input[name="ven_arc_numero"]').val('Auto Generado');

		$("#modalRegistroHarina .dimmer").addClass('active');

		$("#modalRegistroHarina #pdfViewerHarina").data("kendoPDFViewer").fromFile(null);

		//----- form de productos del Harina ----//

		$('#modalRegistroHarina #formRegistroHarinaProducto').form('clear');
		$('#modalRegistroHarina #formRegistroHarinaProducto').form('set as clean');
		
		$("#modalRegistroHarina #formRegistroHarinaProducto #ListadoHarinaProducto").data('kendoDropDownList').value(-1);
		$("#modalRegistroHarina #formRegistroHarinaProducto #ListadoHarinaProducto").data('kendoDropDownList').readonly(false);
		$("#modalRegistroHarina #ListadoHarinaProductos").data('kendoGrid').dataSource.data([]);
		$("#modalRegistroHarina #editorHarinaProductoDescripcion").data('kendoEditor').value('');

		//------ form de Direccion del Harina -----//

		$('#modalRegistroHarina #formRegistroHarinaDireccionRecojo').form('clear');
		$('#modalRegistroHarina #formRegistroHarinaDireccionRecojo').form('set as clean');

		$("#modalRegistroHarina #formRegistroHarinaDireccionRecojo #ListadoDireccion").data('kendoDropDownList').value(-1);

		//------ form de Empaque del Harina -----//

		$('#modalRegistroHarina #formRegistroHarinaEmpaque').form('clear');
		$('#modalRegistroHarina #formRegistroHarinaEmpaque').form('set as clean');

		$("#modalRegistroHarina #formRegistroHarinaEmpaque #ListadoEmpaque").data('kendoDropDownList').value(-1);

		//------ form de Calidad & Peso de Harina -----//

		$('#modalRegistroHarina #formRegistroHarinaCalidadPeso').form('clear');
		$('#modalRegistroHarina #formRegistroHarinaCalidadPeso').form('set as clean');

		//------ form de condiciones del Harina -----//

		$('#modalRegistroHarina #formRegistroHarinaCondiciones').form('clear');
		$('#modalRegistroHarina #formRegistroHarinaCondiciones').form('set as clean');

		//----- form de documentos del Harina ----//

		$('#modalRegistroHarina #formRegistroHarinaDocumento').form('clear');
		$('#modalRegistroHarina #formRegistroHarinaDocumento').form('set as clean');

		$("#modalRegistroHarina #ListadoHarinaDocumento").data('kendoGrid').dataSource.data([]);

		//------ form de Documento Observacion del Harina -----//

		$('#modalRegistroHarina #formRegistroHarinaDocumentoObservacion').form('clear');
		$('#modalRegistroHarina #formRegistroHarinaDocumentoObservacion').form('set as clean');

		//----- form de condicion adicional del Harina ----//

		$('#modalRegistroHarina #formRegistroHarinaCondicionAdicional').form('clear');
		$('#modalRegistroHarina #formRegistroHarinaCondicionAdicional').form('set as clean');

		$("#modalRegistroHarina #ListadoHarinaCondicionAdicional").data('kendoGrid').dataSource.data([]);

	}

	function modalEliminarHarina(id){

		ModalAcciones({ title: 'Confirmar Eliminar Contrato de Harina', url: '/ventas/wsg/procesos-venta/eliminar-datos', data: { id: id, table: 'Archivo' }, kendo: $("#ListadoHarina")});

	}

	function ingresarHarina(id){

		$.ajax({
			method: 'POST',
			url: '/ventas/wsg/procesos-venta/ingresar-archivo',
			data: { id: id }
		}).done(function(jsn){
			
			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});

			$("#ListadoHarina").data('kendoGrid').dataSource.read();
		})

	}

	function revisarHarina(id){

		ModalAcciones({
			title: 'Generar nueva revisión al Harina?',
			url: '/ventas/wsg/procesos-venta/revisar-archivo',
			data: { id: id},
			kendo: $("#ListadoHarina")
		});

	}

	//----------------------------------------------------------//

	//------------------- funciones Harina Producto ------------------//

	function editarHarinaProducto(id){

		$("#modalRegistroHarina #formRegistroHarinaProducto").closest('.ui.card').addClass('loading');

		$.ajax({
			method: 'POST',
			url: '/ventas/wsg/procesos-venta/seleccionar-datos',
			data: { id: id, table: 'ArchivoProducto' }
		}).done(function(jsn){

			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}

			if(jsn.status == 2){

				$('#modalRegistroHarina #formRegistroHarinaProducto').form('clear');

				let formNamesCondicionAdicional = $('#modalRegistroHarina #formRegistroHarinaProducto').serializeArray(); // obtiene todos inputs y values que tengan asignado un name

				$.each(formNamesCondicionAdicional, function(index, element){
	
					$('#modalRegistroHarina #formRegistroHarinaProducto').form('set value', element.name, jsn.datosArchivoProducto[element.name]);

				});

				let selectHarinaProducto = $('#modalRegistroHarina #formRegistroHarinaProducto select[name="ven_arc_prod__ven_prod_id"]').data("kendoDropDownList");

				//selectHarinaProducto.readonly();

				if(!selectHarinaProducto.dataSource.get(jsn.datosArchivoProducto['ven_arc_prod__ven_prod_id'])){

					//selectHarinaProducto.readonly();

					selectHarinaProducto.dataSource.read().then(function() {

						selectHarinaProducto.dataSource.add({ ven_prod_titulo: jsn.datosArchivoProducto['ven_prod_titulo'], ven_prod_id: jsn.datosArchivoProducto['ven_prod_id'], art_codigo: jsn.datosArchivoProducto['art_codigo'], ven_prod_talla: jsn.datosArchivoProducto['ven_prod_talla'] });
						selectHarinaProducto.value(jsn.datosArchivoProducto['ven_prod_id']);
						//selectHarinaProducto.readonly(false);

					});	

				}

				selectHarinaProducto.value(jsn.datosArchivoProducto['ven_prod_id']);

				$("#modalRegistroHarina #formRegistroHarinaProducto input[name='ven_arc_prod_unir']").prop("checked", jsn.datosArchivoProducto.ven_arc_prod_unir);

				$("#modalRegistroHarina #editorHarinaProductoDescripcion").data("kendoEditor").value(htmlEntityDecode(jsn.datosArchivoProducto.ven_arc_prod_descripcion));
				
			}

			$("#modalRegistroHarina #formRegistroHarinaProducto").closest('.ui.card').removeClass('loading');

		});

	}

	function eliminarHarinaProducto(id){

		$("#modalRegistroHarina #formRegistroHarinaProducto").closest('.ui.card').addClass('loading');

		$.ajax({
			method: 'POST',
			url: '/ventas/wsg/procesos-venta/eliminar-datos',
			data: { id: id, table: 'ArchivoProducto' }
		}).done(function(jsn){

			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}

			if(jsn.status == 2){

				$.toast({
					class: 'info',
					message: 'Cargando Vista Previa...',
					icon: 'file pdf',
					displayTime: 5000,
					showProgress: 'bottom',
					classProgress: 'black'
				});

				$("#modalRegistroHarina #pdfViewerHarina").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.archivo);

				$("#modalRegistroHarina #ListadoHarinaProductos").data('kendoGrid').dataSource.read();
				
			}

			$("#modalRegistroHarina #formRegistroHarinaProducto").closest('.ui.card').removeClass('loading');

		});
		
	}

	function reordenarHarinaProducto(this_){

		this_.closest('.ui.segment').addClass('loading');

		$.ajax({
			method: 'post',
			url: '/ventas/wsg/procesos-venta/reordenar-venta-archivo-producto',
			data: { datos: JSON.stringify($("#modalRegistroHarina #ListadoHarinaProductos").data("kendoGrid").dataSource.data())}
		}).done(function(jsn){

			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});

			$.toast({
				class: 'info',
				message: 'Cargando Vista Previa...',
				icon: 'file pdf',
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});

			$("#modalRegistroHarina #pdfViewerHarina").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.archivo);
			
			this_.closest('.ui.segment').removeClass('loading');
		
		});

	}

	//------------------------------------------------------------------//

	//------------------ funciones contrato documento ------------------//

	function editarHarinaDocumento(id){

		$("#modalRegistroHarina #formRegistroHarinaDocumento").closest('.ui.card').addClass('loading');

		$.ajax({
			method: 'POST',
			url: '/ventas/wsg/procesos-venta/seleccionar-datos',
			data: { id: id, table: 'ArchivoDocumento' }
		}).done(function(jsn){

			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}

			if(jsn.status == 2){

				$('#modalRegistroHarina #formRegistroHarinaDocumento').form('clear');

				let formNamesCondicionAdicional = $('#modalRegistroHarina #formRegistroHarinaDocumento').serializeArray(); // obtiene todos inputs y values que tengan asignado un name

				$.each(formNamesCondicionAdicional, function(index, element){
	
					$('#modalRegistroHarina #formRegistroHarinaDocumento').form('set value', element.name, jsn.datosArchivoDocumento[element.name]);

				});
				
			}

			$("#modalRegistroHarina #formRegistroHarinaDocumento").closest('.ui.card').removeClass('loading');

		});

	}

	function eliminarHarinaDocumento(id){

		$("#modalRegistroHarina #formRegistroHarinaDocumento").closest('.ui.card').addClass('loading');

		$.ajax({
			method: 'POST',
			url: '/ventas/wsg/procesos-venta/eliminar-datos',
			data: { id: id, table: 'ArchivoDocumento' }
		}).done(function(jsn){

			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}

			if(jsn.status == 2){

				$.toast({
					class: 'info',
					message: 'Cargando Vista Previa...',
					icon: 'file pdf',
					displayTime: 5000,
					showProgress: 'bottom',
					classProgress: 'black'
				});

				$("#modalRegistroHarina #pdfViewerHarina").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.archivo);

				$("#modalRegistroHarina #ListadoHarinaDocumento").data('kendoGrid').dataSource.read();
				
			}

			$("#modalRegistroHarina #formRegistroHarinaDocumento").closest('.ui.card').removeClass('loading');

		});
		
	}

	//------------------------------------------------------------------//

	//---------- funciones Harina condicion adicional ----------------//

	function editarHarinaCondicionAdicional(id){

		$("#modalRegistroHarina #formRegistroHarinaCondicionAdicional").closest('.ui.card').addClass('loading');

		$.ajax({
			method: 'POST',
			url: '/ventas/wsg/procesos-venta/seleccionar-datos',
			data: { id: id, table: 'ArchivoCondicionAdicional' }
		}).done(function(jsn){

			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}

			if(jsn.status == 2){

				$('#modalRegistroHarina #formRegistroHarinaCondicionAdicional').form('clear');

				let formNamesCondicionAdicional = $('#modalRegistroHarina #formRegistroHarinaCondicionAdicional').serializeArray(); // obtiene todos inputs y values que tengan asignado un name

				$.each(formNamesCondicionAdicional, function(index, element){
	
					$('#modalRegistroHarina #formRegistroHarinaCondicionAdicional').form('set value', element.name, jsn.datosArchivoCondicionAdicional[element.name]);

				});
				
			}

			$("#modalRegistroHarina #formRegistroHarinaCondicionAdicional").closest('.ui.card').removeClass('loading');

		});

	}

	function eliminarHarinaCondicionAdicional(id){

		$("#modalRegistroHarina #formRegistroHarinaCondicionAdicional").closest('.ui.card').addClass('loading');

		$.ajax({
			method: 'POST',
			url: '/ventas/wsg/procesos-venta/eliminar-datos',
			data: { id: id, table: 'ArchivoCondicionAdicional' }
		}).done(function(jsn){

			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}

			if(jsn.status == 2){

				$.toast({
					class: 'info',
					message: 'Cargando Vista Previa...',
					icon: 'file pdf',
					displayTime: 5000,
					showProgress: 'bottom',
					classProgress: 'black'
				});

				$("#modalRegistroHarina #pdfViewerHarina").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.archivo);

				$("#modalRegistroHarina #ListadoHarinaCondicionAdicional").data('kendoGrid').dataSource.read();
				
			}

			$("#modalRegistroHarina #formRegistroHarinaCondicionAdicional").closest('.ui.card').removeClass('loading');

		});
		
	}

	//------------------------------------------------------------------//

	//------------- functiones orden produccion --------------------//
	function crearOrdenProduccionAuto(id){

		$('#ContenedorPrincipalVentas').dimmer({
			displayLoader: true,
			loaderVariation: 'slow orange medium elastic',
			loaderText: 'Cargando...',
			onVisible: function(){

				$('#menuGeneral .item[data-tab="OrdenProduccion"]').click();

				modalRegistroOrdenProduccion();
				modalLimpiarOrdenProduccion();

				$.ajax({
					method: 'POST',
					url: '/ventas/wsg/procesos-venta/seleccionar-datos',
					data: {
						table: 'Archivo',
						id: id
					}
				}).done(function(jsn){

					$.toast({
						class: (jsn.status == 1) ? 'error' : 'success',
						message: (jsn.status == 1) ? jsn.error : jsn.success,
						displayTime: 5000,
						showProgress: 'bottom',
						classProgress: 'black'
					});

					if(jsn.status == 1){
						
					}

					if(jsn.status == 2){

						let selectArchivo = $('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionPrincipal select[name="ven_ord_prod__ven_arc_id"]').data("kendoDropDownList");

						if(!selectArchivo.dataSource.get(jsn.datosArchivo['ven_arc_id'])){
							
							selectArchivo.dataSource.read();

							selectArchivo.dataSource.add({ ven_arc_numero: jsn.datosArchivo['ven_arc_numero'], ven_arc_id: jsn.datosArchivo['ven_arc_id'], ven_arc_tipo: jsn.datosArchivo['ven_arc_tipo'] });

						}

						selectArchivo.value(jsn.datosArchivo['ven_arc_id']);

						$('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionPrincipal').form('set value', 'ven_ord_prod_fecha', jsn.datosArchivo.ven_arc_fecha_archivo);
						$('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionPrincipal').form('set value', 'ven_ord_prod_cliente', jsn.datosArchivo.ven_arc_comprador_nombre);
						$('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionPrincipal').form('set value', 'ven_ord_prod_cliente_identificacion', jsn.datosArchivo.ven_arc_comprador_numero_identificacion);
						$('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionPrincipal').form('set value', 'ven_ord_prod_productor', jsn.datosArchivo.ven_arc_vendedor_nombre);
						$('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionPrincipal').form('set value', 'ven_ord_prod_productor_identificacion', jsn.datosArchivo.ven_arc_vendedor_numero_identificacion);
						$('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionPrincipal').form('set value', 'ven_ord_prod_embarcador', jsn.datosArchivo.ven_arc_vendedor_nombre);
						$('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionPrincipal').form('set value', 'ven_ord_prod_destino', jsn.datosArchivo.ven_arc_descarga);
						$('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionPrincipal').form('set value', 'ven_ord_prod_puerto_embarque', jsn.datosArchivo.ven_arc_origen);
						$('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionPrincipal').form('set value', 'ven_ord_prod_fecha_embarque', jsn.datosArchivo.ven_arc_fecha_envio);

					}

					$('#ContenedorPrincipalVentas').dimmer('hide');

				});

			}
		}).dimmer('show');

	}

	function modalFuncionalidaOrdenProduccion(){

		$("#modalRegistroOrdenProduccion #menuRegistro .item").tab({
			ignoreFirstLoad: true,
			onFirstLoad: function(tabPath, parameterArray, historyEvent){
				
				switch(tabPath){
					case 'RegistroOrdenProduccion':

					//Validacion de formulario de la primera parte del contrato

					FormValidation({ form: $('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionPrincipal'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'OrdenProduccion', modal: $("#modalRegistroOrdenProduccion"), closeModal: false, grid: $("#ListadoOrdenProduccion"), success: function(jsn){

						$.toast({
							class: 'info',
							message: 'Cargando Vista Previa...',
							icon: 'file pdf',
							displayTime: 5000,
							showProgress: 'bottom',
							classProgress: 'black'
						});
						
						$("#modalRegistroOrdenProduccion #pdfViewerOrdenProducción").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.ordenProduccion);
						$("#modalRegistroOrdenProduccion .dimmer").removeClass('active');

						$("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionPrincipal input[name='ven_ord_prod_id']").val(jsn.id);
						$("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionResponsable input[name='ven_ord_prod_resp__ven_ord_prod_id']").val(jsn.id);
						$("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionProducto input[name='ven_ord_prod_prodc__ven_ord_prod_id']").val(jsn.id);
						$("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionIndicacion input[name='ven_ord_prod_ind__ven_ord_prod_id']").val(jsn.id);
						$("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionComentario input[name='ven_ord_prod_com__ven_ord_prod_id']").val(jsn.id);

						$("#modalRegistroOrdenProduccion #ListadoOrdenProduccionProductos").data('kendoGrid').dataSource.transport.parameterMap = function(options){ 

							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.ordenProduccion = jsn.id;
							options.table = 'OrdenProduccionProducto';
							
							return options;
							
						 };

						 $("#modalRegistroOrdenProduccion #ListadoOrdenProduccionProductos").data('kendoGrid').dataSource.read();

						 $("#modalRegistroOrdenProduccion #ListadoOrdenProduccionProducto").data('kendoDropDownList').dataSource.transport.parameterMap = function(options){ 

							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.archivo = jsn.archivo;
							options.table = 'ArchivoProducto';
							
							return options;
							
						 };

						 $("#modalRegistroOrdenProduccion #ListadoOrdenProduccionProducto").data('kendoDropDownList').dataSource.read();
					
						}, clear: false, rules: {
							tipo: {
								identifier  : 'ven_ord_prod__ven_arc_id',
								rules: [ {
									type   : 'empty'
								}]
							},
						}
					});

					kendoPdfViewer({ input: $("#modalRegistroOrdenProduccion #pdfViewerOrdenProducción"), items: ["pager","spacer","zoom","spacer","search", { type: "button", icon: 'download', click: function () { toastDescarga( $("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionPrincipal input[name='ven_ord_prod_id']").val(), 'OrdenProduccion', $("#modalRegistroOrdenProduccion") ) } }], scale: 100 });

					kendoDropDownList({ input: $("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionPrincipal #ListadoOrdenProduccionArchivo"), text: 'ven_arc_numero', value: 'ven_arc_id', url: '/ventas/wsg/procesos-venta/listado-datos', table: 'Archivo', option: "-Seleccione-", label: "Contrato | Proforma | Contrato de Harina", 
						select: function(e){

							$('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionPrincipal').form('set value', 'ven_ord_prod_fecha', e.dataItem.ven_arc_fecha_archivo);
							$('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionPrincipal').form('set value', 'ven_ord_prod_cliente', e.dataItem.ven_arc_comprador_nombre);
							$('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionPrincipal').form('set value', 'ven_ord_prod_cliente_identificacion', e.dataItem.ven_arc_comprador_numero_identificacion);
							$('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionPrincipal').form('set value', 'ven_ord_prod_productor', e.dataItem.ven_arc_vendedor_nombre);
							$('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionPrincipal').form('set value', 'ven_ord_prod_productor_identificacion', e.dataItem.ven_arc_vendedor_numero_identificacion);
							$('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionPrincipal').form('set value', 'ven_ord_prod_embarcador', e.dataItem.ven_arc_vendedor_nombre);
							$('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionPrincipal').form('set value', 'ven_ord_prod_destino', e.dataItem.ven_arc_descarga);
							$('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionPrincipal').form('set value', 'ven_ord_prod_puerto_embarque', e.dataItem.ven_arc_origen);
							$('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionPrincipal').form('set value', 'ven_ord_prod_fecha_embarque', e.dataItem.ven_arc_fecha_envio);

						}
						, fields: { id: 'ven_arc_id' } , template: '<strong>#= ven_arc_numero #</strong><br><em>#= ven_arc_tipo #</em>', valueTemplate: '<strong>#= ven_arc_tipo #</strong>: <span>#= ven_arc_numero #</span>'
					});

					FormValidation({ form: $('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionResponsable'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'OrdenProduccionResponsable', modal: $("#modalRegistroOrdenProduccion"), closeModal: false, success: function(jsn){

						$.toast({
							class: 'info',
							message: 'Cargando Vista Previa...',
							icon: 'file pdf',
							displayTime: 5000,
							showProgress: 'bottom',
							classProgress: 'black'
						});
						
						$("#modalRegistroOrdenProduccion #pdfViewerOrdenProducción").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.ordenProduccion);
						$("#modalRegistroOrdenProduccion .dimmer").removeClass('active');

						$("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionResponsable input[name='ven_ord_prod_resp__ven_ord_prod_id']").val(jsn.id);

						$("#modalRegistroOrdenProduccion #ListadoOrdenProduccionResponsable").data('kendoGrid').dataSource.transport.parameterMap = function(options){ 

							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.ordenProduccion = jsn.id;
							options.table = 'OrdenProduccionResponsable';
							
							return options;
							
						 };

						$("#modalRegistroOrdenProduccion #ListadoOrdenProduccionResponsable").data('kendoGrid').dataSource.read();
					
					}});

					InputSearch({ input: $("#modalRegistroOrdenProduccion #searchOrdenProduccionResponsable"), url: "/ventas/wsg/procesos-venta/listado-datos?q={query}&table=Responsable", title:'ven_resp_nombre_completo', description: 'ven_resp_descripcion', onSelect: function(result, response){

						$(this).find('input').val('');

						$("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionResponsable input[name='ven_ord_prod_resp_descripcion']").val(result.ven_resp_descripcion);

						return false;
						
					}, preserveHTML: true, cache: true, automatic: true, minCharacters: 2 });

					TableKendo({
						variable: 'OrdenProduccionResponsable',
						input: $("#modalRegistroOrdenProduccion #ListadoOrdenProduccionResponsable"),
						height: "500",
						url: '/ventas/wsg/procesos-venta/listado-datos',
						autoBind: false,
						reorderable: true,
						parameterMap: function(options){
							
							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.table = 'OrdenProduccionResponsable';
							
							return options;
						},
						fields: {
							id: 'ven_ord_prod_resp_id',
							fields: {}
						},
						columns: [
							{
								title: "",
								headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Responsables Agregados</div>',
								headerAttributes: { style: "background: white; text-align: center; color: blue;"},
								//sticky: true, stickable: true,
								columns: [
									{ draggable: true, headerTemplate: '<a class="ui fluid violet top attached label" style="height: 100%;" onclick="reordenarOrdenProduccionResponsable($(this));"><i class="save icon"></i></a>', width: "25px" },
									{
										field: "", title: "", width: 100, attributes:{ style: "text-align: center;"}, headerAttributes: { style: "text-align: center;" },
										headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Acciones</div>',
										template: '<a class="ui blue icon label" data-content="Editar" data-variation="tiny blue" data-position="left center" onclick="editarOrdenProduccionResponsable(#= ven_ord_prod_resp_id #);"><i class="edit outline icon"></i></a>'+
												  '<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="eliminarOrdenProduccionResponsable(#= ven_ord_prod_resp_id #);"><i class="trash icon"></i></a>',
										hidden: false, sortable: false, filterable: false, sticky: true, stickable: true
									},
									{
										field: "ven_ord_prod_resp_descripcion", title: 'Descripcion', width: 300, attributes:{ style: "text-align: center;" },
										headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Descripción</div>',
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
					
					//Validacion de formulario de los productos de la orden de produccion

					KendoEditor({ input: $("#modalRegistroOrdenProduccion #editorOrdenProduccionProductoDescripcion")});

					FormValidation({ form: $('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionProducto'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'OrdenProduccionProducto', modal: $("#modalRegistroOrdenProduccion"), closeModal: false, success: function(jsn){

						$.toast({
							class: 'info',
							message: 'Cargando Vista Previa...',
							icon: 'file pdf',
							displayTime: 5000,
							showProgress: 'bottom',
							classProgress: 'black'
						});
						
						$("#modalRegistroOrdenProduccion #pdfViewerOrdenProducción").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.ordenProduccion);
						$("#modalRegistroOrdenProduccion .dimmer").removeClass('active');

						$("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionProducto #ListadoOrdenProduccionProducto").data('kendoDropDownList').value(-1);
						$("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionProducto #ListadoOrdenProduccionProducto").data('kendoDropDownList').readonly(false);

						$("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionProducto input[name='ven_ord_prod_prodc__ven_ord_prod_id']").val(jsn.id);

						$("#modalRegistroOrdenProduccion #ListadoOrdenProduccionProductos").data('kendoGrid').dataSource.transport.parameterMap = function(options){ 

							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.ordenProduccion = jsn.id;
							options.table = 'OrdenProduccionProducto';
							
							return options;
							
						 };

						$("#modalRegistroOrdenProduccion #ListadoOrdenProduccionProductos").data('kendoGrid').dataSource.read();

						$("#modalRegistroOrdenProduccion #editorOrdenProduccionProductoDescripcion").data("kendoEditor").value("");
					
					}});

					kendoDropDownList({ input: $("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionProducto #ListadoOrdenProduccionProducto"), text: 'ven_prod_titulo_op', value: 'ven_arc_prod_id', url: '/ventas/wsg/procesos-venta/listado-datos', table: 'ArchivoProducto', option: "-Seleccione-", label: "Producto (Contrato | Proforma | Contrato de Harina) ", 
						select: function(e){

							$('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionProducto').form('set value', 'ven_ord_prod_prodc__ven_prod_id', e.dataItem.ven_arc_prod__ven_prod_id);
							$('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionProducto').form('set value', 'ven_ord_prod_prodc_titulo', e.dataItem.ven_prod_titulo_op);
							$('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionProducto').form('set value', 'ven_ord_prod_prodc_unidad', e.dataItem.ven_prod_codigo_op);
							$("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionProducto #editorOrdenProduccionProductoDescripcion").data("kendoEditor").value(htmlEntityDecode(e.dataItem.ven_prod_descripcion_op + ((e.dataItem.ven_arc_prod_ruma) ? "<br><br><strong>Ruma:</strong> " + e.dataItem.ven_arc_prod_ruma : "")));
							$('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionProducto').form('set value', 'ven_ord_prod_prodc_unidad_cantidad', e.dataItem.ven_arc_prod_unidad_cantidad);
							$('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionProducto').form('set value', 'ven_ord_prod_prodc_cantidad', e.dataItem.ven_arc_prod_cantidad);
							$('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionProducto').form('set value', 'ven_ord_prod_prodc_detalle_cantidad', e.dataItem.ven_arc_prod_detalle_cantidad);

						}
						, fields: { id: 'ven_arc_prod_id' } , template: '<strong>#= ven_prod_titulo_op #</strong><br><em>#= art_codigo #</em>', valueTemplate: '<strong>#= art_codigo #</strong>: <span>#= ven_prod_titulo_op #</span>'
					});

					TableKendo({
						variable: 'OrdenProduccionProducto',
						input: $("#modalRegistroOrdenProduccion #ListadoOrdenProduccionProductos"),
						height: "500",
						url: '/ventas/wsg/procesos-venta/listado-datos',
						autoBind: false,
						reorderable: true,
						parameterMap: function(options){
							
							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.table = 'OrdenProduccionProducto';
							
							return options;
						},
						fields: {
							id: 'ven_ord_prod_prodc_id',
							fields: {}
						},
						columns: [
							{
								title: "",
								headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Productos Agregados</div>',
								headerAttributes: { style: "background: white; text-align: center; color: blue;"},
								columns: [
									{ draggable: true, headerTemplate: '<a class="ui fluid violet top attached label" style="height: 100%;" onclick="reordenarOrdenProduccionProducto($(this));"><i class="save icon"></i></a>', width: "30px" },
									{
										field: "", title: "", width: 150, attributes:{ style: "text-align: center;"}, headerAttributes: { style: "text-align: center;" },
										headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Acciones</div>',
										template: ' # if(ven_ord_prod_prodc_unir == 1) { # <div class="ui green icon label" data-content="Unificar" data-variation="tiny green" data-position="left center"><i class="compress alternate icon"></i></div> # } else { # <div class="ui basic icon label"><i class="compress alternate icon"></i></div> # } #'+ 
												  '<a class="ui blue icon label" data-content="Editar" data-variation="tiny blue" data-position="left center" onclick="editarOrdenProduccionProducto(#= ven_ord_prod_prodc_id #);"><i class="edit outline icon"></i></a>'+
												  '<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="eliminarOrdenProduccionProducto(#= ven_ord_prod_prodc_id #);"><i class="trash icon"></i></a>',
										hidden: false, sortable: false, filterable: false, sticky: true, stickable: true
									},
									{
										field: "", title: 'Titulo', width: 300, attributes:{ style: "text-align: center;" },
										headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Titulo</div>',
										template: '#= ven_ord_prod_prodc_titulo # # if(ven_ord_prod_prodc_unidad){ # (#= ven_ord_prod_prodc_unidad #) # } #',
										hidden: false, sortable: false, filterable: true
									},
									{
										field: "", title: 'Cantidad', width: 100, attributes:{ style: "text-align: center;" },
										headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Cantidad</div>',
										template: '#= ven_ord_prod_prodc_cantidad # #= ven_ord_prod_prodc_unidad_cantidad # # if(ven_ord_prod_prodc_detalle_cantidad){ # <br> #=ven_ord_prod_prodc_detalle_cantidad# # } #',
										hidden: false, sortable: false, filterable: true
									},
									// {
									// 	field: "", title: 'Descripcion', width: 300, attributes:{ style: "white-space:nowrap; overflow: hidden; text-overflow: ellipsis;"}, 
									// 	headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Descripcion</div>',
									// 	template: ' # if (ven_ord_prod_prodc_descripcion) { #  <code>#= ven_ord_prod_prodc_descripcion #</code> # } #',
									// 	//template: htmlEntityDecode('#= ven_ord_prod_prodc_descripcion #')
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

					//Validacion de formulario de las indicaciones de la orden de produccion

					FormValidation({ form: $('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionIndicacion'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'OrdenProduccionIndicacion', modal: $("#modalRegistroOrdenProduccion"), closeModal: false, success: function(jsn){

						$.toast({
							class: 'info',
							message: 'Cargando Vista Previa...',
							icon: 'file pdf',
							displayTime: 5000,
							showProgress: 'bottom',
							classProgress: 'black'
						});
						
						$("#modalRegistroOrdenProduccion #pdfViewerOrdenProducción").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.ordenProduccion);
						$("#modalRegistroOrdenProduccion .dimmer").removeClass('active');

						$("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionIndicacion input[name='ven_ord_prod_ind__ven_ord_prod_id']").val(jsn.id);

						$("#modalRegistroOrdenProduccion #ListadoOrdenProduccionIndicacion").data('kendoGrid').dataSource.transport.parameterMap = function(options){ 

							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.ordenProduccion = jsn.id;
							options.table = 'OrdenProduccionIndicacion';
							
							return options;
							
						 };

						$("#modalRegistroOrdenProduccion #ListadoOrdenProduccionIndicacion").data('kendoGrid').dataSource.read();

						//$("#modalRegistroOrdenProduccion #editorOrdenProduccionIndicacionDescripcion").data("kendoEditor").value("");
					
					}});

					kendoDropDownList({ input: $("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionIndicacion #ListadoIndicacion"), text: 'ven_ind_descripcion', value: 'ven_ind_id', url: '/ventas/wsg/procesos-venta/listado-datos', table: 'Indicacion', option: "-Seleccione-", label: "Seleccionar Indicación", 
						template: '<code>#= ven_ind_descripcion # </code>',
						change: function(e){

							if($("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionIndicacion #ListadoIndicacion").data('kendoDropDownList').value()){

								$("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionIndicacion").form('submit');
								$("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionIndicacion #ListadoIndicacion").data('kendoDropDownList').value(-1);

							}

						}
					});

					TableKendo({
						variable: 'OrdenProduccionIndicacion',
						input: $("#modalRegistroOrdenProduccion #ListadoOrdenProduccionIndicacion"),
						height: "500",
						url: '/ventas/wsg/procesos-venta/listado-datos',
						autoBind: false,
						reorderable: true,
						parameterMap: function(options){
							
							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.table = 'OrdenProduccionIndicacion';
							
							return options;
						},
						fields: {
							id: 'ven_ord_prod_ind_id',
							fields: {}
						},
						columns: [
							{
								title: "",
								headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Indicaciones Agregados</div>',
								headerAttributes: { style: "background: white; text-align: center; color: blue;"},
								//sticky: true, stickable: true,
								columns: [
									{ draggable: true, headerTemplate: '<a class="ui fluid violet top attached label" style="height: 100%;" onclick="reordenarOrdenProduccionIndicacion($(this));"><i class="save icon"></i></a>', width: "25px" },
									{
										field: "", title: "", width: 150, attributes:{ style: "text-align: center;"}, headerAttributes: { style: "text-align: center;" },
										headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Acciones</div>',
										// template: '<a class="ui blue icon label" data-content="Editar" data-variation="tiny blue" data-position="left center" onclick="editarOrdenProduccionIndicacion(#= ven_ord_prod_ind_id #);"><i class="edit outline icon"></i></a>'+
										// 		  '<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="eliminarOrdenProduccionIndicacion(#= ven_ord_prod_ind_id #);"><i class="trash icon"></i></a>',
										template: '<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="eliminarOrdenProduccionIndicacion(#= ven_ord_prod_ind_id #);"><i class="trash icon"></i></a>',
										hidden: false, sortable: false, filterable: false, sticky: true, stickable: true
									},
									{
										field: "", title: 'Indicación', width: 300, attributes:{ style: "text-align: center;" },
										headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Indicación</div>',
										template: '<code>#= ven_ind_descripcion # </code>',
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

					//Validacion de formulario de los comentarios de la orden de produccion

					FormValidation({ form: $('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionComentario'), url: '/ventas/wsg/procesos-venta/registro-datos', table: 'OrdenProduccionComentario', modal: $("#modalRegistroOrdenProduccion"), closeModal: false, success: function(jsn){

						$.toast({
							class: 'info',
							message: 'Cargando Vista Previa...',
							icon: 'file pdf',
							displayTime: 5000,
							showProgress: 'bottom',
							classProgress: 'black'
						});
						
						$("#modalRegistroOrdenProduccion #pdfViewerOrdenProducción").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.ordenProduccion);
						$("#modalRegistroOrdenProduccion .dimmer").removeClass('active');

						$("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionComentario input[name='ven_ord_prod_com__ven_ord_prod_id']").val(jsn.id);

						$("#modalRegistroOrdenProduccion #ListadoOrdenProduccionComentario").data('kendoGrid').dataSource.transport.parameterMap = function(options){ 

							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.ordenProduccion = jsn.id;
							options.table = 'OrdenProduccionComentario';
							
							return options;
							
						 };

						$("#modalRegistroOrdenProduccion #ListadoOrdenProduccionComentario").data('kendoGrid').dataSource.read();

						//$("#modalRegistroOrdenProduccion #editorOrdenProduccionComentarioDescripcion").data("kendoEditor").value("");
					
					}});

					kendoDropDownList({ input: $("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionComentario #ListadoComentario"), text: 'ven_com_descripcion', value: 'ven_com_id', url: '/ventas/wsg/procesos-venta/listado-datos', table: 'Comentario', option: "-Seleccione-", label: "Seleccionar Comentario", 
						template: '<code>#= ven_com_descripcion # </code>',
						change: function(e){
			
							if($("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionComentario #ListadoComentario").data('kendoDropDownList').value()){

								$("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionComentario").form('submit');
								$("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionComentario #ListadoComentario").data('kendoDropDownList').value(-1);

							}
							
						}
					});

					TableKendo({
						variable: 'OrdenProduccionComentario',
						input: $("#modalRegistroOrdenProduccion #ListadoOrdenProduccionComentario"),
						height: "500",
						url: '/ventas/wsg/procesos-venta/listado-datos',
						autoBind: false,
						reorderable: true,
						parameterMap: function(options){
							
							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.table = 'OrdenProduccionComentario';
							
							return options;
						},
						fields: {
							id: 'ven_ord_prod_com_id',
							fields: {}
						},
						columns: [
							{
								title: "",
								headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Comentarios Agregados</div>',
								headerAttributes: { style: "background: white; text-align: center; color: blue;"},
								//sticky: true, stickable: true,
								columns: [
									{ draggable: true, headerTemplate: '<a class="ui fluid violet top attached label" style="height: 100%;" onclick="reordenarOrdenProduccionComentario($(this));"><i class="save icon"></i></a>', width: "25px" },
									{
										field: "", title: "", width: 150, attributes:{ style: "text-align: center;"}, headerAttributes: { style: "text-align: center;" },
										headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Acciones</div>',
										template: '<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="eliminarOrdenProduccionComentario(#= ven_ord_prod_com_id #);"><i class="trash icon"></i></a>',
										// template: '<a class="ui blue icon label" data-content="Editar" data-variation="tiny blue" data-position="left center" onclick="editarOrdenProduccionComentario(#= ven_ord_prod_com_id #);"><i class="edit outline icon"></i></a>'+
										// 		  '<a class="ui red icon label" data-content="Eliminar" data-variation="tiny red" data-position="top right" onclick="eliminarOrdenProduccionComentario(#= ven_ord_prod_com_id #);"><i class="trash icon"></i></a>',
										hidden: false, sortable: false, filterable: false, sticky: true, stickable: true
									},
									{
										field: "", title: 'Comentario', width: 300, attributes:{ style: "text-align: center;" },
										headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Comentario</div>',
										template: '<code>#= ven_com_descripcion # </code>',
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
				}
			}
		});			

	}

	function modalRegistroOrdenProduccion(){
		
		$("#modalRegistroOrdenProduccion").dimmer('show');
		
		$("#modalRegistroOrdenProduccion").modal({
			autofocus: false,
			closable: false,
			keyboardShortcuts: false,
			onShow: function(){
				
				modalFuncionalidaOrdenProduccion();		

			},
			onVisible: function(){
				
				$("#modalRegistroOrdenProduccion").dimmer('hide');
				
			},
			onApprove: function(){

				console.log('approve');

				return false;

			}
			
		}).modal('show');
		
	}

	function modalEditarOrdenProduccion(id){
		
		let loading = $('#ContenedorPrincipalVentas').dimmer({
			closable: true,
			displayLoader: true,
			loaderVariation: 'slow blue medium elastic',
			loaderText: 'Cargando...'
		}).dimmer('show');
		
		$.ajax({
			method: 'post',
			url: '/ventas/wsg/procesos-venta/seleccionar-datos',
			data: { id: id, table: 'OrdenProduccion' }
		}).done(function(jsn){
			
			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}
			
			if(jsn.status == 2){
				
				$("#modalRegistroOrdenProduccion").modal({
					autofocus: false,
					closable: false,
					onShow: function(){

						$("#modalRegistroOrdenProduccion").dimmer('show');

						modalFuncionalidaOrdenProduccion();
						

						//------ Form Principal de la orden de produccion -----//

						$(this).find('#formRegistroOrdenProduccionPrincipal').form('clear');

						let formNamesPrincipal = $(this).find('#formRegistroOrdenProduccionPrincipal').serializeArray(); // obtiene todos inputs y values que tengan asignado un name

						$.each(formNamesPrincipal, function(index, element){
			
							$('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionPrincipal').form('set value', element.name, jsn.datosOrdenProduccion[element.name]);

						});

						$("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionPrincipal #ListadoOrdenProduccionArchivo").data('kendoDropDownList').readonly();

						let ordenProduccionArchivo = $('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionPrincipal #ListadoOrdenProduccionArchivo').data("kendoDropDownList");

						if(!ordenProduccionArchivo.dataSource.get(jsn.datosOrdenProduccion['ven_arc_id'])){
							
							ordenProduccionArchivo.dataSource.read().then(function(){

								ordenProduccionArchivo.dataSource.add({ ven_arc_numero: jsn.datosOrdenProduccion['ven_arc_numero'], ven_arc_id: jsn.datosOrdenProduccion['ven_arc_id'], ven_arc_tipo: jsn.datosOrdenProduccion['ven_arc_tipo'] });
								ordenProduccionArchivo.value(jsn.datosOrdenProduccion['ven_arc_id']);

							});

						}

						ordenProduccionArchivo.value(jsn.datosOrdenProduccion['ven_arc_id']);

						$(this).find(".dimmer").removeClass('active');

						$(this).find("#pdfViewerOrdenProducción").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?OrdenProduccion=" + jsn.datosOrdenProduccion.ven_ord_prod_id);

						//------- form responsable de la orden de produccion responsables ----//

						$(this).find("#formRegistroOrdenProduccionResponsable input[name='ven_ord_prod_resp__ven_ord_prod_id']").val(jsn.datosOrdenProduccion.ven_ord_prod_id);

						$(this).find("#ListadoOrdenProduccionResponsable").data('kendoGrid').dataSource.transport.parameterMap = function(options){ 

							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.ordenProduccion = jsn.datosOrdenProduccion.ven_ord_prod_id;
							options.table = 'OrdenProduccionResponsable';
							
							return options;
							
						 };

						 $(this).find("#ListadoOrdenProduccionResponsable").data('kendoGrid').dataSource.read();

						//------ form productos de la orden de produccion productos ----//

						$(this).find("#formRegistroOrdenProduccionProducto input[name='ven_ord_prod_prodc__ven_ord_prod_id']").val(jsn.datosOrdenProduccion.ven_ord_prod_id);

						$(this).find("#ListadoOrdenProduccionProducto").data('kendoDropDownList').dataSource.transport.parameterMap = function(options){ 

							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.table = 'ArchivoProducto';
							options.archivo = jsn.datosOrdenProduccion.ven_ord_prod__ven_arc_id;
							
							return options;
							
						 };

						$(this).find("#ListadoOrdenProduccionProducto").data('kendoDropDownList').dataSource.read();

						$(this).find("#ListadoOrdenProduccionProductos").data('kendoGrid').dataSource.transport.parameterMap = function(options){ 

							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.ordenProduccion = jsn.datosOrdenProduccion.ven_ord_prod_id;
							options.table = 'OrdenProduccionProducto';
							
							return options;
							
						 };

						$(this).find("#ListadoOrdenProduccionProductos").data('kendoGrid').dataSource.read();

						//------ form productos de la orden de produccion indicaciones ----//

						$(this).find("#formRegistroOrdenProduccionIndicacion input[name='ven_ord_prod_ind__ven_ord_prod_id']").val(jsn.datosOrdenProduccion.ven_ord_prod_id);

						$(this).find("#ListadoOrdenProduccionIndicacion").data('kendoGrid').dataSource.transport.parameterMap = function(options){ 

							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.ordenProduccion = jsn.datosOrdenProduccion.ven_ord_prod_id;
							options.table = 'OrdenProduccionIndicacion';
							
							return options;
							
						 };

						$(this).find("#ListadoOrdenProduccionIndicacion").data('kendoGrid').dataSource.read();

						//------ form productos de la orden de produccion comentarios ----//

						$(this).find("#formRegistroOrdenProduccionComentario input[name='ven_ord_prod_com__ven_ord_prod_id']").val(jsn.datosOrdenProduccion.ven_ord_prod_id);

						$(this).find("#ListadoOrdenProduccionComentario").data('kendoGrid').dataSource.transport.parameterMap = function(options){ 

							let params = JSON.stringify($.makeArray(options));
							
							options = {};
							options.params = params;
							options.ordenProduccion = jsn.datosOrdenProduccion.ven_ord_prod_id;
							options.table = 'OrdenProduccionComentario';
							
							return options;
							
						 };

						$(this).find("#ListadoOrdenProduccionComentario").data('kendoGrid').dataSource.read();


					},
					onVisible: function(){

						$(this).dimmer('hide');
					},
					onHide: function(){
						
						$(this).dimmer('show');

					},
					onHidden: function(){

						modalLimpiarOrdenProduccion();

					},
					onApprove: function(e){
						
						return false;
					}
				}).modal('show');
				
			}
			
			loading.dimmer('hide');
			
		});
		
	}

	function modalLimpiarOrdenProduccion(){

		$("#modalRegistroOrdenProduccion").dimmer('hide');

		//----- form principal de la orden de produccion ----//
						
		$('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionPrincipal').form('clear');
		$('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionPrincipal').form('set as clean');

		$("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionPrincipal #ListadoOrdenProduccionArchivo").data('kendoDropDownList').value(-1);
		$("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionPrincipal #ListadoOrdenProduccionArchivo").data('kendoDropDownList').readonly(false);

		$("#modalRegistroOrdenProduccion .dimmer").addClass('active');

		$("#modalRegistroOrdenProduccion #pdfViewerOrdenProducción").data("kendoPDFViewer").fromFile(null);

		//----- form de responsables de la orden de produccion responsable ---//

		$('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionResponsable').form('clear');
		$('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionResponsable').form('set as clean');

		$("#modalRegistroOrdenProduccion #ListadoOrdenProduccionResponsable").data('kendoGrid').dataSource.data([]);

		//----- form de productos de la orden de produccion producto ----//

		$('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionProducto').form('clear');
		$('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionProducto').form('set as clean');

		$("#modalRegistroOrdenProduccion #ListadoOrdenProduccionProducto").data('kendoDropDownList').value(-1);
		$("#modalRegistroOrdenProduccion #ListadoOrdenProduccionProducto").data('kendoDropDownList').readonly(false);
		$("#modalRegistroOrdenProduccion #ListadoOrdenProduccionProductos").data('kendoGrid').dataSource.data([]);
		$("#modalRegistroOrdenProduccion #editorOrdenProduccionProductoDescripcion").data("kendoEditor").value('');

		//----- form de productos de la orden de produccion indicacion ----//

		$('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionIndicacion').form('clear');
		$('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionIndicacion').form('set as clean');

		$("#modalRegistroOrdenProduccion #ListadoOrdenProduccionIndicacion").data('kendoGrid').dataSource.data([]);

		//$("#modalRegistroOrdenProduccion #editorOrdenProduccionIndicacionDescripcion").data("kendoEditor").value('');

		//----- form de productos de la orden de produccion comentario ----//

		$('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionComentario').form('clear');
		$('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionComentario').form('set as clean');

		$("#modalRegistroOrdenProduccion #ListadoOrdenProduccionComentario").data('kendoGrid').dataSource.data([]);

		//$("#modalRegistroOrdenProduccion #editorOrdenProduccionComentarioDescripcion").data("kendoEditor").value('');

	}

	function modalEliminarOrdenProduccion(id){

		ModalAcciones({ title: 'Confirmar Eliminar Orden de Produccion', url: '/ventas/wsg/procesos-venta/eliminar-datos', data: { id: id, table: 'OrdenProduccion' }, kendo: $("#ListadoOrdenProduccion")});
		
	}
	
	function ingresarOrdenProduccion(id){

		$.ajax({
			method: 'POST',
			url: '/ventas/wsg/procesos-venta/ingresar-orden-produccion',
			data: { id: id }
		}).done(function(jsn){
			
			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});

			$("#ListadoOrdenProduccion").data('kendoGrid').dataSource.read();
		})

	}

	function revisarOrdenProduccion(id){

		ModalAcciones({
			title: 'Generar nueva revisión a la Orden de Producción?',
			url: '/ventas/wsg/procesos-venta/revisar-orden-produccion',
			data: { id: id},
			kendo: $("#ListadoOrdenProduccion")
		});

	}

	//---------------------------------------------------------------//

	//------------ funciones orden produccion responsable -----------//

	function editarOrdenProduccionResponsable(id){

		$("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionResponsable").closest('.ui.card').addClass('loading');

		$.ajax({
			method: 'POST',
			url: '/ventas/wsg/procesos-venta/seleccionar-datos',
			data: { id: id, table: 'OrdenProduccionResponsable' }
		}).done(function(jsn){

			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}

			if(jsn.status == 2){

				$('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionResponsable').form('clear');

				let formNamesOrdenProduccionResponsable= $('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionResponsable').serializeArray(); // obtiene todos inputs y values que tengan asignado un name

				$.each(formNamesOrdenProduccionResponsable, function(index, element){
	
					$('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionResponsable').form('set value', element.name, jsn.datosOrdenProduccionResponsable[element.name]);

				});
				
			}

			$("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionResponsable").closest('.ui.card').removeClass('loading');

		});

	}

	function eliminarOrdenProduccionResponsable(id){

		$("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionProducto").closest('.ui.card').addClass('loading');

		$.ajax({
			method: 'POST',
			url: '/ventas/wsg/procesos-venta/eliminar-datos',
			data: { id: id, table: 'OrdenProduccionResponsable' }
		}).done(function(jsn){

			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}

			if(jsn.status == 2){

				$.toast({
					class: 'info',
					message: 'Cargando Vista Previa...',
					icon: 'file pdf',
					displayTime: 5000,
					showProgress: 'bottom',
					classProgress: 'black'
				});

				$("#modalRegistroOrdenProduccion #pdfViewerOrdenProducción").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.ordenProduccion);

				$("#modalRegistroOrdenProduccion #ListadoOrdenProduccionResponsable").data('kendoGrid').dataSource.read();
				
			}

			$("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionResponsable").closest('.ui.card').removeClass('loading');

		});
		
	}

	function reordenarOrdenProduccionResponsable(this_){

		this_.closest('.ui.segment').addClass('loading');

		$.ajax({
			method: 'post',
			url: '/ventas/wsg/procesos-venta/reordenar-venta-orden-produccion-responsable',
			data: { datos: JSON.stringify($("#modalRegistroOrdenProduccion #ListadoOrdenProduccionResponsable").data("kendoGrid").dataSource.data())}
		}).done(function(jsn){

			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});

			$.toast({
				class: 'info',
				message: 'Cargando Vista Previa...',
				icon: 'file pdf',
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});

			$("#modalRegistroOrdenProduccion #pdfViewerOrdenProducción").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.ordenProduccion);
			
			this_.closest('.ui.segment').removeClass('loading');
		
		});

	}

	//------------ funciones orden produccion Producto ------------------//

	function editarOrdenProduccionProducto(id){

		$("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionProducto").closest('.ui.card').addClass('loading');

		$.ajax({
			method: 'POST',
			url: '/ventas/wsg/procesos-venta/seleccionar-datos',
			data: { id: id, table: 'OrdenProduccionProducto' }
		}).done(function(jsn){

			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}

			if(jsn.status == 2){

				$('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionProducto').form('clear');

				let formNamesOrdenProduccionProducto = $('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionProducto').serializeArray(); // obtiene todos inputs y values que tengan asignado un name

				$.each(formNamesOrdenProduccionProducto, function(index, element){
	
					$('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionProducto').form('set value', element.name, jsn.datosOrdenProduccionProducto[element.name]);

				});

				let selectArchivoProducto = $('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionProducto select[name="ven_ord_prod_prodc__ven_arc_prod_id"]').data("kendoDropDownList");

				//selectArchivoProducto.readonly();

				if(!selectArchivoProducto.dataSource.get(jsn.datosOrdenProduccionProducto['ven_ord_prod_prodc__ven_arc_prod_id'])){

					//selectArchivoProducto.readonly();

					selectArchivoProducto.dataSource.read().then(function() {

						selectArchivoProducto.dataSource.add({ ven_prod_titulo_op: jsn.datosOrdenProduccionProducto['ven_ord_prod_prodc_titulo'], ven_arc_prod_id: jsn.datosOrdenProduccionProducto['ven_arc_prod_id'], art_codigo: jsn.datosOrdenProduccionProducto['art_codigo'] });
						selectArchivoProducto.value(jsn.datosOrdenProduccionProducto['ven_arc_prod_id']);
						//selectArchivoProducto.readonly(false);

					});	

				}

				selectArchivoProducto.value(jsn.datosOrdenProduccionProducto['ven_arc_prod_id']);

				$("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionProducto input[name='ven_ord_prod_prodc_unir']").prop("checked", jsn.datosOrdenProduccionProducto.ven_ord_prod_prodc_unir);

				$("#modalRegistroOrdenProduccion #editorOrdenProduccionProductoDescripcion").data("kendoEditor").value(htmlEntityDecode(jsn.datosOrdenProduccionProducto.ven_ord_prod_prodc_descripcion));
				
			}

			$("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionProducto").closest('.ui.card').removeClass('loading');

		});

	}

	function eliminarOrdenProduccionProducto(id){

		$("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionProducto").closest('.ui.card').addClass('loading');

		$.ajax({
			method: 'POST',
			url: '/ventas/wsg/procesos-venta/eliminar-datos',
			data: { id: id, table: 'OrdenProduccionProducto' }
		}).done(function(jsn){

			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}

			if(jsn.status == 2){

				$.toast({
					class: 'info',
					message: 'Cargando Vista Previa...',
					icon: 'file pdf',
					displayTime: 5000,
					showProgress: 'bottom',
					classProgress: 'black'
				});

				$("#modalRegistroOrdenProduccion #pdfViewerOrdenProducción").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.ordenProduccion);

				$("#modalRegistroOrdenProduccion #ListadoOrdenProduccionProductos").data('kendoGrid').dataSource.read();
				
			}

			$("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionProducto").closest('.ui.card').removeClass('loading');

		});
		
	}

	function reordenarOrdenProduccionProducto(this_){

		this_.closest('.ui.segment').addClass('loading');

		$.ajax({
			method: 'post',
			url: '/ventas/wsg/procesos-venta/reordenar-venta-orden-produccion-producto',
			data: { datos: JSON.stringify($("#modalRegistroOrdenProduccion #ListadoOrdenProduccionProductos").data("kendoGrid").dataSource.data())}
		}).done(function(jsn){

			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});

			$.toast({
				class: 'info',
				message: 'Cargando Vista Previa...',
				icon: 'file pdf',
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});

			$("#modalRegistroOrdenProduccion #pdfViewerOrdenProducción").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.ordenProduccion);
			
			this_.closest('.ui.segment').removeClass('loading');
		
		});

	}

	//------------------------------------------------------------//

	//------------ funciones orden produccion Indicacion ------------------//

	function editarOrdenProduccionIndicacion(id){

		$("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionIndicacion").closest('.ui.card').addClass('loading');

		$.ajax({
			method: 'POST',
			url: '/ventas/wsg/procesos-venta/seleccionar-datos',
			data: { id: id, table: 'OrdenProduccionIndicacion' }
		}).done(function(jsn){

			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}

			if(jsn.status == 2){

				$('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionIndicacion').form('clear');

				let formNamesOrdenProduccionIndicacion = $('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionIndicacion').serializeArray(); // obtiene todos inputs y values que tengan asignado un name

				$.each(formNamesOrdenProduccionIndicacion, function(index, element){
	
					$('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionIndicacion').form('set value', element.name, jsn.datosOrdenProduccionIndicacion[element.name]);

				});

				$("#modalRegistroOrdenProduccion #editorOrdenProduccionIndicacionDescripcion").data("kendoEditor").value(htmlEntityDecode(jsn.datosOrdenProduccionIndicacion.ven_ord_prod_ind_descripcion));
				
			}

			$("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionIndicacion").closest('.ui.card').removeClass('loading');

		});

	}

	function eliminarOrdenProduccionIndicacion(id){

		$("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionIndicacion").closest('.ui.card').addClass('loading');

		$.ajax({
			method: 'POST',
			url: '/ventas/wsg/procesos-venta/eliminar-datos',
			data: { id: id, table: 'OrdenProduccionIndicacion' }
		}).done(function(jsn){

			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}

			if(jsn.status == 2){

				$.toast({
					class: 'info',
					message: 'Cargando Vista Previa...',
					icon: 'file pdf',
					displayTime: 5000,
					showProgress: 'bottom',
					classProgress: 'black'
				});

				$("#modalRegistroOrdenProduccion #pdfViewerOrdenProducción").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.ordenProduccion);

				$("#modalRegistroOrdenProduccion #ListadoOrdenProduccionIndicacion").data('kendoGrid').dataSource.read();
				
			}

			$("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionIndicacion").closest('.ui.card').removeClass('loading');

		});
		
	}

	function reordenarOrdenProduccionIndicacion(this_){

		this_.closest('.ui.segment').addClass('loading');

		$.ajax({
			method: 'post',
			url: '/ventas/wsg/procesos-venta/reordenar-venta-orden-produccion-indicacion',
			data: { datos: JSON.stringify($("#modalRegistroOrdenProduccion #ListadoOrdenProduccionIndicacion").data("kendoGrid").dataSource.data())}
		}).done(function(jsn){

			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});

			$.toast({
				class: 'info',
				message: 'Cargando Vista Previa...',
				icon: 'file pdf',
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});

			$("#modalRegistroOrdenProduccion #pdfViewerOrdenProducción").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.ordenProduccion);
			
			this_.closest('.ui.segment').removeClass('loading');
		
		});

	}

	//------------------------------------------------------------//

	//------------ funciones orden produccion Comentario ------------------//

	function editarOrdenProduccionComentario(id){

		$("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionComentario").closest('.ui.card').addClass('loading');

		$.ajax({
			method: 'POST',
			url: '/ventas/wsg/procesos-venta/seleccionar-datos',
			data: { id: id, table: 'OrdenProduccionComentario' }
		}).done(function(jsn){

			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}

			if(jsn.status == 2){

				$('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionComentario').form('clear');

				let formNamesOrdenProduccionComentario = $('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionComentario').serializeArray(); // obtiene todos inputs y values que tengan asignado un name

				$.each(formNamesOrdenProduccionComentario, function(index, element){
	
					$('#modalRegistroOrdenProduccion #formRegistroOrdenProduccionComentario').form('set value', element.name, jsn.datosOrdenProduccionComentario[element.name]);

				});

				$("#modalRegistroOrdenProduccion #editorOrdenProduccionComentarioDescripcion").data("kendoEditor").value(htmlEntityDecode(jsn.datosOrdenProduccionComentario.ven_ord_prod_com_descripcion));
				
			}

			$("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionComentario").closest('.ui.card').removeClass('loading');

		});

	}

	function eliminarOrdenProduccionComentario(id){

		$("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionComentario").closest('.ui.card').addClass('loading');

		$.ajax({
			method: 'POST',
			url: '/ventas/wsg/procesos-venta/eliminar-datos',
			data: { id: id, table: 'OrdenProduccionComentario' }
		}).done(function(jsn){

			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			if(jsn.status == 1){
				
			}

			if(jsn.status == 2){

				$.toast({
					class: 'info',
					message: 'Cargando Vista Previa...',
					icon: 'file pdf',
					displayTime: 5000,
					showProgress: 'bottom',
					classProgress: 'black'
				});

				$("#modalRegistroOrdenProduccion #pdfViewerOrdenProducción").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.ordenProduccion);

				$("#modalRegistroOrdenProduccion #ListadoOrdenProduccionComentario").data('kendoGrid').dataSource.read();
				
			}

			$("#modalRegistroOrdenProduccion #formRegistroOrdenProduccionComentario").closest('.ui.card').removeClass('loading');

		});
		
	}

	function reordenarOrdenProduccionComentario(this_){

		this_.closest('.ui.segment').addClass('loading');

		$.ajax({
			method: 'post',
			url: '/ventas/wsg/procesos-venta/reordenar-venta-orden-produccion-comentario',
			data: { datos: JSON.stringify($("#modalRegistroOrdenProduccion #ListadoOrdenProduccionComentario").data("kendoGrid").dataSource.data())}
		}).done(function(jsn){

			$.toast({
				class: (jsn.status == 1) ? 'error' : 'success',
				message: (jsn.status == 1) ? jsn.error : jsn.success,
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});

			$.toast({
				class: 'info',
				message: 'Cargando Vista Previa...',
				icon: 'file pdf',
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});

			$("#modalRegistroOrdenProduccion #pdfViewerOrdenProducción").data("kendoPDFViewer").fromFile("/ventas/wsg/procesos-venta/point-pdf-viewer?directorio=" + jsn.ordenProduccion);
			
			this_.closest('.ui.segment').removeClass('loading');
		
		});

	}

	//------------------------------------------------------------//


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

	function kendoListView(objeto){

		if ($("#ListadoView"+objeto.variable).data("kendoListView")) {
			console.log('Ya existe el Kendo List View '+ objeto.variable);
			return false;
			
		}

		kendo.culture("es-PE");

		objeto.input.kendoListView({
			height: (objeto.height) ? objeto.height : '100%',
			autoBind: (objeto.autoBind !== '') ? objeto.autoBind :  true,
			bordered: (objeto.bordered) ? objeto.bordered : true,
			scrollable: "endless",
			dataSource: new kendo.data.DataSource({
				transport: {
					read: {
						type: 'POST',
						url: objeto.url,
						dataType: "jsonp"

					},
					parameterMap: objeto.parameterMap
				},
				pageSize: 10,//100
				schema: {
					data: 'data',
					total: 'count'
				}
			}),
			layout: "grid",
			grid: {
				cols: 5,
				rows: 3,
				gutter: 10
			},
			template: (objeto.template) ? objeto.template : 'Agregar Template al View',
			dataBound: objeto.dataBound,
			//navigatable: true,
			pageable: {
				responsive: false,
				refresh: true,
				previousNext: false,
				numeric: false,
				messages: {
					display: '<div class="ui basic teal label">Listando {0}-{1} de {2} registros</div>',
					empty: '<div class="ui basic red label">No se encontraron registros</div>'
				}
			}
		}).data("kendoListView");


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