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


<script>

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
			
		});
		
	}

</script>