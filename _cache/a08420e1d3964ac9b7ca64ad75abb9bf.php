<!-- INICIO - PARA NOTICIAS -->
<!--<div id="pantalla_bloqueo"
	style="position: absolute; top: 0px; left: 0px; height:100%; width:100%; z-index: 50; opacity:0.35; background-color:#999;">
</div>-->

<style>
	.noticia-card {
		border-top: 1px solid #ddd;
		border-right: 1px solid #ddd;
		border-left: 1px solid #ddd;
		margin: 0.5rem 0 2rem 0;
	}

	.noticia-header {
		display: block;
		cursor: pointer;
		min-height: 3rem;
		line-height: 3rem;
		padding: 0 1rem;
		background-color: #fff;
		border-bottom: 1px solid #ddd;
	}

	.noticia-header>i {
		width: 2rem;
		font-size: 1.6rem;
		line-height: 3rem;
		display: block;
		float: left;
		text-align: center;
		margin-right: 1rem;
	}

	.noticia-body {
		border-bottom: 1px solid #ddd;
		box-sizing: border-box;
		text-align: justify;
	}

	.noticia-body>p {
		margin: 0;
		padding: 2rem;
	}

	.noticia-seen {
		display: block;
		min-height: 3rem;
		line-height: 3rem;
		background-color: #fff;
		text-align: right;
	}

	.noticia-seen>div>i {
		width: 2rem;
		font-size: 1.6rem;
		line-height: 3rem;
		display: block;
		float: left;
		text-align: center;
	}

	.noticia-seen>div {
		display: inline-block;
		cursor: pointer;
		margin-right: 1rem;
	}
</style>


<?php if ($rsNoticiaDetalle) { ?>
<div class="ui large modal" id="ModalNoticias" style="max-height: 100%; left: auto; right: auto;">
	
	<div class="ui inverted dimmer">
		<div class="ui text loader">Cargando...</div>
	</div>
	

	<i class="close icon"></i>
	<div class="ui header">
		<h3 class="ui center aligned icon header">
			<i class="newspaper outline icon"></i>
			<div class="content">
				Actualizaciones al Sistema ERP
				<div class="sub header">Detalles sobre los cambios e integraciones dentro del sistema erp.</div>
			</div>
		</h3>
	</div>
	
	<div class="scrolling content" style="scrollbar-gutter: stable; max-width: none;">
		<?php foreach ($rsNoticiaDetalle as $item) { ?>
		<div class="ui horizontal teal card" style="width: 100%;">
			<!--<div class="image">
				<img src="https://cdn-icons-png.flaticon.com/512/1053/1053244.png">
			</div>-->
			<div class="content">
				<a onclick="marcarLeidoNoticia(<?= $item['nod_id'] ?>)" class="right floated"><i class="check double icon" style="visibility: visible;"></i>Marcar como Leído</a>
				<div class="header"><?= $item['nod_titulo'] ?> | <?= $rsNoticia['not_titulo'] ?></div>
				<div class="meta">
					<span class="category">Fecha Publicación: <?= $item['nod_fecha_publicacion'] ?></span>
				</div>
				<div class="description">
					<p><?= $item['nod_descripcion'] ?></p>
				</div>
			</div>
			<?php if ($item['nda_id'] != '') { ?>
			<div class="extra content">
				<div class="left aligned author">
					Archivos Adjuntos:
					<a class="ui basic tag label" onclick="descargarAdjuntoItem(<?= $item['nda_id'] ?>);"><i class="file <?= $item['nda_extencion'] ?> outline icon" style="visibility: visible;" ></i><?= $item['nda_nombre'] ?>.<?= $item['nda_extencion'] ?></a>
				</div>
			</div>
			<?php } ?>
		</div>
		<?php } ?>
	</div>
</div>

<?php } ?>


<!--<button data-target="modal1" class="btn modal-trigger" id="noticia" style="display: none;">Modal</button>

<?php if ($rsNoticia != '') { ?>
<div id="modal1" class="modal modal-fixed-footer" style="z-index: 100;">
	<div class="modal-content">
		<center>
				<h4><b>ACTUALIZACIONES AL SISTEMA WEB-ERP</b></h4>
		</center>
		<br>

		<div>
			<?php foreach ($rsNoticiaDetalle as $item) { ?>
			<div id="noticia_detalle_id_<?= $item['nod_id'] ?>" class="noticia-card" style=" border: double; border-color: black;">
				<div class="noticia-header" style="border-bottom: 1px solid black;">
					<i class="material-icons">keyboard_arrow_down</i>
					<?= $item['nod_titulo'] ?> | <?= $rsNoticia['not_titulo'] ?>
					 <p><strong><b>Fecha Publicación: <?= $item['nod_fecha_publicacion'] ?></b></strong></p>
				</div>
				<div class="noticia-seen" >
					
					<div onclick="marcarLeidoNoticia(<?= $item['nod_id'] ?>)" class="mdl-color-text--primary">
						<i class="material-icons">done_all</i>
						Marcar como leído
					</div>
				</div>
				<div class="noticia-body" style="border-bottom: 1px solid black;">
					<p>
						<?= $item['nod_descripcion'] ?>
					</p>
				</div>
				<?php if ($item['nda_id'] != '') { ?>
		        <p><small><strong>Adjunto:</strong></small></p>
		        <ul class="k-upload-files k-reset">
		          <li class="k-file">
		            <span class="k-file-extension-wrapper">
		              <span class="k-file-extension"><?= $item['nda_extencion'] ?></span>
		              <span class="k-file-state"></span>
		            </span>
		            <span class="k-file-name-size-wrapper">
		              <span class="k-file-name" title="<?= $item['nda_nombre'] ?>.<?= $item['nda_extencion'] ?>"><b><?= $item['nda_nombre'] ?>.<?= $item['nda_extencion'] ?></b></span>
		            </span>
		            <strong class="k-upload-status">
		             <button class="mdl-button mdl-js-button  mdl-button--black" id="VI_btnDescargarAdjunto"  onclick="descargarAdjuntoItem(<?= $item['nda_id'] ?>);">
		              	data-idadjunto="<?= $item['nda_id'] ?>"
		              	<b><i class="material-icons">file_download</i>Descargar</b></button>
		            </strong>
		          </li>
		        </ul>
		        <?php } ?>
				
			</div>
			<?php } ?>
			<ul class="collapsible" data-collapsible="expandable" style="display:none;">
				<?php foreach ($rsNoticiaDetalle as $item) { ?>
				<li>
					<div class="active collapsible-header">
						<i class="material-icons">keyboard_arrow_down</i>
					</div>
					<div class="collapsible-body">
						<p></p>
					</div>
				</li>
				<?php } ?>
			</ul>
		</div>
	</div>
	<div class="modal-footer">
		<a id="btnCerrarModal" href="#" class="modal-close waves-effect waves-green btn-flat">Cerrar</a>
	</div>
-->
	<script>
		function marcarLeidoNoticia(idNoticiaDetalle) {
			$.ajax({
				method: 'POST',
				url: '/noticias/wsg/procesos-listado-noticias/marcar-noticia-leida-usuario',
				data: {
					idNoticiaDetalle: idNoticiaDetalle,
				}
			}).done(function(data) {
				if (data.status == 1) {
					alert(data.error);
				} else if (data.status == 2) {
					$('#noticia_detalle_id_' + idNoticiaDetalle).hide();
				}
			});

		}
	</script>


<!--<?php } ?>-->
<!-- FIN - PARA NOTICIAS -->
<div class="mdl-grid mdl-grid--no-spacing">
    <div class="mdl-cell mdl-cell--12-col">
        <div class="mdl-cell mdl-cell--12-col">
           <!-- <h4>Listado de Tareas</h4>-->
        </div>
    </div>

   <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext" style="background: transparent; border: solid 1px transparent;"> 
        <div class="mdl-grid" style="justify-content: center; ">
            <div class="mdl-cell mdl-cell--12-col graybox" style="box-shadow: 0px 5px 5px 10px lightblue; border: double 5px white;">
                <div id="gridListadoTareasPersonales" class="k-grid-resizable-_ext"></div>
            </div>
        </div>
    </div>

</div>

<div class="ui sidebar inverted vertical menu" id="SideBar_FiltrosDashBoard">
	<div class="ui fluid container" id="listFiltrosDashboard">
		<h3 class="ui inverted icon header">
			<i class="settings icon"></i>
			<div class="content">
				Filtros
				<div class="sub header">Opciones de filtro para el dashboard</div>
			</div>
		</h3>
		<div class="ui mini horizontal divider inverted">Tipos</div>
		<div class="item">
			<div class="ui inverted toggle checkbox">
				<input type="checkbox" id="switch-documento-nuevo" onchange="mainDataSourceListadoTareasPersonales.read();" <?php if ($filters->_checkDocumentoNuevo != false) { ?> checked <?php } ?>>
				<label>Documentos Nuevos</label>
			</div>
		</div>
		<div class="item">
			<div class="ui inverted toggle checkbox">
				<input type="checkbox" id="switch-documento" onchange="mainDataSourceListadoTareasPersonales.read();" <?php if ($filters->_checkDocumento != false) { ?> checked <?php } ?>>
				<label>Documentos</label>
			</div>
		</div>
		<div class="item">
			<div class="ui inverted toggle checkbox">
				<input type="checkbox" id="switch-fondo" onchange="mainDataSourceListadoTareasPersonales.read();" <?php if ($filters->_checkFondo != false) { ?> checked <?php } ?>>
				<label>Fondos</label>
			</div>
		</div>
		<div class="item">
			<div class="ui inverted toggle checkbox">
				<input type="checkbox" id="switch-orden-pago" onchange="mainDataSourceListadoTareasPersonales.read();" <?php if ($filters->_checkOrdenPago != false) { ?> checked <?php } ?>>
				<label>Pagos</label>
			</div>
		</div>
		<div class="item">
			<div class="ui inverted toggle checkbox">
				<input type="checkbox" id="switch-pedido" onchange="mainDataSourceListadoTareasPersonales.read();" <?php if ($filters->_checkPedido != false) { ?> checked <?php } ?>>
				<label>Pedidos</label>
			</div>
		</div>
		<div class="item">
			<div class="ui inverted toggle checkbox">
				<input type="checkbox" id="switch-aviso" onchange="mainDataSourceListadoTareasPersonales.read();" <?php if ($filters->_checkAviso != false) { ?> checked <?php } ?>>
				<label>Avisos</label>
			</div>
		</div>
		<div class="ui mini horizontal divider inverted">Estados</div>
		<div class="item">
			<div class="ui inverted toggle checkbox">
				<input type="checkbox" id="switch-pendiente" onchange="mainDataSourceListadoTareasPersonales.read();" <?php if ($filters->_checkPendiente != false) { ?> checked <?php } ?>>
				<label>Pendientes</label>
			</div>
		</div>
		<div class="item">
			<div class="ui inverted toggle checkbox">
				<input type="checkbox" id="switch-completo" onchange="mainDataSourceListadoTareasPersonales.read();" <?php if ($filters->_checkCompleto != false) { ?> checked <?php } ?>>
				<label>Completos</label>
			</div>
		</div>
		<div class="ui mini horizontal divider inverted">Extra</div>
		<div class="item">
			<div class="ui inverted toggle checkbox">
				<input type="checkbox" id="switch-importante" onchange="mainDataSourceListadoTareasPersonales.read();" <?php if ($filters->_checkImportante != false) { ?> checked <?php } ?>>
				<label>Importantes</label>
			</div>
		</div>
		<div class="item">
			<div class="ui inverted toggle checkbox">
				<input type="checkbox" id="switch-eliminado" onchange="mainDataSourceListadoTareasPersonales.read();" <?php if ($filters->_checkEliminado != false) { ?> checked <?php } ?>>
				<label>Eliminados</label>
			</div>
		</div>
		<div class="ui mini horizontal divider inverted">Tags</div>
		 <?php foreach ($rsTags as $tag) { ?>
		<div class="item">
			<div class="ui slider inverted checkbox">
				<input type="radio" id="switch-<?= $tag['tart_id'] ?>" name="tag" value="<?= $tag['tart_id'] ?>" onchange="mainDataSourceListadoTareasPersonales.read();" onclick="tags($(this));" <?php if ($filters->_checkTag == $tag['tart_id']) { ?> checked <?php } ?>>
				<label><?= $tag['tart_descripcion'] ?></label>
			</div>
		</div>
		 <?php } ?>
	</div>
	
	
</div>


<script type="text/x-kendo-template" id="tplTools">

	<div class="ui fluid card">
		<div class="content" style="max-width: 100%;">
			<a id="filter_icon" class="left floated" data-tooltip="Filtros de Usuario" data-position="right center" data-variation="tiny basic teal"><h5><i class=" cog icon"></i></h5></a>
			<a id="switch-automatico" class="right floated disabled" data-tooltip="Dashboard Automatico - Carga datos cada 10 segundos" data-position="left center" data-variation="tiny basic teal"><div class="mdl-spinner mdl-js-spinner" id="loading-automatico"></div><i class="sync icon disabled"></i></a>
			<div class="header"><h3>Listado de tareas | Avisos </h3></div>
			<div class="description">
				Seguimientos, tareas, procesos del sistema ERP
			</div>
		</div>
		<div class="extra content">
			<div class="ui center aligned grid">
				<div class="one wide mobile one wide tablet one wide computer column">
					<label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" style="width: 20px" for="check_" id="label_check_">
						<input type="checkbox" id="check_" class="mdl-checkbox__input check_" onclick="checkSeleccion($(this));" disabled>
						<span class="mdl-checkbox__label"></span>
					</label>
				</div>
				<div class="one wide mobile one wide tablet one wide computer column">
					<label class="mdl-icon-toggle mdl-js-icon-toggle mdl-js-ripple-effect hidden" for="star_add" id="label_star_add">
						<input type="checkbox" id="star_add" class="mdl-icon-toggle__input" onclick="addStar($(this));">
						<i class="mdl-icon-toggle__label material-icons" id="icon_star_add">star_outline</i>
					</label>
				</div>
				<div class="one wide mobile one wide tablet one wide computer column">
					<label class="mdl-icon-toggle mdl-js-icon-toggle mdl-js-ripple-effect hidden" for="star_delete" id="label_star_delete">
						<input type="checkbox" id="star_delete" class="mdl-icon-toggle__input" onclick="deleteStar($(this));">
						<i class="mdl-icon-toggle__label material-icons" id="icon_star_delete">star_half</i>
					</label>
				</div>
				<div class="one wide mobile one wide tablet one wide computer column">
					<label class="mdl-icon-toggle mdl-js-icon-toggle mdl-js-ripple-effect hidden" for="delete" id="label_delete">
						<input type="checkbox" id="delete" class="mdl-icon-toggle__input" onclick="deleteTarea($(this));">
						<i class="mdl-icon-toggle__label material-icons" id="icon_delete">delete_outline</i>
					</label>
				</div>
				<div class="one wide mobile one wide tablet one wide computer column">
					<button id="listTags" class="mdl-button mdl-js-button mdl-button--icon hidden">
						<i class="material-icons">bookmarks</i>
					</button>
				</div>
				<div class=" right aligned eleven wide mobile eleven wide tablet eleven wide computer column">
					<button class="mdl-button mdl-js-button mdl-button--raised mdl-button--colored" id="btn_CrearNuevaTarea">
						<i class="material-icons">add</i> Nuevo Aviso
					</button>
				
				</div>
				
			</div>
		</div>
	</div>
    
    
    <div id="loading" class="mdl-progress mdl-js-progress mdl-progress__indeterminate" style="width:100%; margin-bottom:-5px;"></div>
    
</script>

<div class="ui modal" id="ModalTags" style="max-height: 100%;">
	
	<div class="ui inverted dimmer">
		<div class="ui text loader">Cargando...</div>
	</div>
	

	<i class="close icon"></i>
	<div class="ui header">
		<h3 class="ui header">
			<i class="tags icon"></i>
			<div class="content">
				Tags
				<div class="sub header">Listado de tags</div>
			</div>
		</h3>
	</div>
	
	<div class="scrolling content" style="scrollbar-gutter: stable; max-width: none;">
		
		<div class="ui fluid buttons">
			<button class="ui positive button" id="btn_CrearNuevoTag">Nuevo Tag</button>
			<div class="or" data-text="-"></div>
			<button class="ui negative button" id="btn_EliminarTag">Eliminar Tags</button>
		</div>
		
		<h4 class="ui horizontal divider header">
			<i class="center align icon"></i>Listado de Tags
		</h4>
		
		<div class="ui relaxed divided list" id="ulTags">
			<?php foreach ($rsTags as $tag) { ?>
			<div class="item">
				<div class="right floated content">
					<button class="ui teal button" data-id="<?= $tag['tart_id'] ?>"  onclick="addTag($(this));">Seleccionar</button>
				</div>
				<i class="tag icon"  id="tag<?= $tag['tart_id'] ?>"></i>
				<div class="content">
					<a class="header"><?= $tag['tart_descripcion'] ?></a>
					<div class="description">Fecha de creación: <?= $tag['tart_fecha_created_'] ?></div>
				</div>
			</div>
			<?php } ?>
		</div>
	
	</div>
</div>

<script type="text/javascript" charset="utf-8">

	$(document).ready(function() {

		//$("#pantalla_bloqueo").fadeOut();

		$('.modal-trigger').leanModal();
		$('.collapsible').collapsible();

		$("#btnCerrarModal").click(function() {
			$("#pantalla_bloqueo").fadeOut();
		});

		var elem = $("#btnCerrarModal")[0];

		$(document).on('keydown', function(e) {
			if (e.keyCode === 27) {
				$("#pantalla_bloqueo").fadeOut();
			}
		});
	});

	var auto = 1;
	var filter = 0;
	var valtag = '<?= $filters->_checkTag ?>';

//------------------------------------------------------------------------------------------------------------------//

kendo.culture("es-PE");

    var mainDataSourceListadoTareasPersonales = new kendo.data.DataSource({
        transport: {
            read: {
                url: "/tareas/wsg/procesos-listado-tareas/listado-tareas/",
                dataType: "jsonp",
                type: 'post'
            },
            parameterMap: function(options) {
            	if(auto != 0){
					$("#loading").addClass('mdl-progress');	
				}
				
				$("#check_").prop('checked',false);
    			$("#label_check_").removeClass('is-checked');
    			$("#label_star_add").addClass("hidden");
    			$("#label_star_delete").addClass("hidden");
	   			$("#label_delete").addClass("hidden");
	   			$("#listTags").addClass("hidden");
				
				var object = {};
				
				options._checkDocumentoNuevo = $('#switch-documento-nuevo').prop('checked');
				options._checkDocumento = $('#switch-documento').prop('checked');
                options._checkFondo =  $('#switch-fondo').prop('checked');
                options._checkOrdenPago = $('#switch-orden-pago').prop('checked');
                options._checkPedido = $('#switch-pedido').prop('checked');
                options._checkAviso = $("#switch-aviso").prop('checked');
                options._checkTag = $('input:radio[name=tag]:checked').val();
                options._checkPendiente = $('#switch-pendiente').prop('checked');
                options._checkCompleto = $('#switch-completo').prop('checked');
                options._checkImportante = $('#switch-importante').prop('checked');
                options._checkEliminado = $('#switch-eliminado').prop('checked');
                
                if(filter == 0){
	                	object.params = JSON.stringify($.makeArray(<?= $filterstring ?>)); 
	                	filter = 1;
                }else{
                	
                	object.params = JSON.stringify($.makeArray(options));
                
                }
                return object;
                
            }
        },
        pageSize: 50,
        serverPaging: true,
        serverFiltering: true,
        serverSorting: true,
        schema: {
            data: 'data',
            total: 'count',
            model: {
                id: "idtarea",
                fields: {
                    estado: {type: "enums", editable: false},
                    periodo: {type: "enums", editable: false},
                    semana: {type: "string", editable: false},
                    codigo: {type: "string", editable: false},
                    empresa: {type: "enums", editable: false},
                    localidad: {type: "enums", editable: false},
                    area: {type: "string", editable: false},
                    tipo_pago: {type: "enums", editable: false},
                    forma_pago: {type: "enums", editable: false},
                    tipo_moneda: {type: "enums", editable: false},
                    f_registro: {type: "date", editable: false},
                    f_completo: {type: "string", editable: false},
                    f_vencido: {type: "date", editable: false},
                    f_creacion: {type: "date", editable: false},
                    h_registro: {type: "date", editable: false},
                    motivo_fondo: {type: "string", editable: false},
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

    var grid2 = $("#gridListadoTareasPersonales").kendoGrid({
        toolbar: kendo.template($("#tplTools").html()),
        dataSource: mainDataSourceListadoTareasPersonales,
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
                    /*eq: "Es igual a",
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
			{ field: "", template: "#= seleccion #", width:"50px", sortable: false, attributes: "text-align: center; padding:0; margin:0;", headerAttributes: {style: "background: white; text-align: center;"}},
			{ field: "", template: "#= importante #", width:"50px", sortable: false, attributes: "text-align: center; padding:0; margin:0;"},
			{
                title: "Codigo",
                headerAttributes: { style: "text-align: center; color: #B89B53; font-weight: bold; background: white;" },
                columns: [{
                        field: "idTareaItem",
                        title: 'Codigo',
                        width: '100px',
                        filterable: true,
                        attributes: { style: 'color: darkblue;' },
                        headerAttributes: {style: "background: white; text-align: center;"}
                    },
                    {
                        field: "idTareaSubItem",
                        title: 'Sub Codigo',
                        width: '100px',
                        filterable: true,
                        attributes: { style: 'color: darkviolet; ' },
                        headerAttributes: {style: "background: white; text-align: center;"}
                    },
                ]
            },
            { field: "", title:'Creador', template: "#= creador #", width: '250px', filterable: true , headerAttributes: {style: "background: white; text-align: center;"}},
            { field: "", title: 'Tags / Detalle', template: "#= detalle #", sortable: false , headerAttributes: {style: "background: white; text-align: center;"}},
            { field: "f_creacion", title: 'Registro', format:"{0:dd MMM - h:mm:ss tt}",width:"200px", headerAttributes: {style: "background: white; text-align: center;"}, filterable: {
            	ui:function(element){
            		element.kendoDateTimePicker({
            			culture: "es-PE",
						format: "dd/MM/yyyy hh:mm:ss tt",
						timeFormat: "hh:mm:ss tt",
						size: "lg"
            		})
            	}
            } /*, headerTemplate: () => "<i class='material-icons' style='color: blue;'>add_circle_outline</i>"*/}, 
            { field: "empresa", title: 'Empresa', template: "#= empresa #" , width:"200px", headerAttributes: {style: "background: white; text-align: center;"}, sortable: true, filterable: {ui: EmpresasPersonaFiltro}/*,headerTemplate: () => "<i class='material-icons' style='color:transparent;'>add_circle_outline</i>"*/},
            { field: "localidad", title: "Localidad", width: '150px',headerAttributes: {style: "background: white; text-align: center;"},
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
            { field: "", title: 'Estado', template: "#= accion #", width:"300px", sortable: false , attributes: { style: "padding: 0; margin: 0;"}, headerAttributes: {style: "background: white; text-align: center;"}},
            { field: "", title: 'Pendiente / Completo', template: "#= f_completo #", width:"200px", headerAttributes: {style: "background: white; text-align: center;"}, sortable: false /*, headerTemplate: () => "<i class='material-icons' style='color: green;'>check_circle_outline</i>"*/},
            /*{ field: "f_completo", title: ' ', format:"{0:dd MMM - h:mm:ss tt}",width:"150px", filterable: {
            	ui:function(element){
            		element.kendoDateTimePicker({
            			culture: "es-PE",
						format: "dd/MM/yyyy hh:mm:ss tt",
						timeFormat: "hh:mm:ss tt"
            		})
            	}
            } , headerTemplate: () => "<i class='material-icons' style='color: green;'>check_circle_outline</i>"},*/
            //{ field: "res", title: ' ',width:"150px", headerTemplate: () => "<i class='material-icons' style='color: red;'>error_outline</i>"},
            

        ],
        editable: false,
        dataBound: function(e) {
            UpdateMDL();
            
            //$('body').dimmer('hide');
            
            if(auto != 0){
				$("#loading").removeClass('mdl-progress');	
			}
			
			$("#check_").prop('disabled',false);
    		$("#label_check_").removeClass('is-disabled');
    		$("#listTags").prop('disabled',false);
    		$("#star_add").prop('disabled',false);
    		$("#label_star_add").removeClass('is-disabled');
    		$("#star_delete").prop('disabled',false);
    		$("#label_star_delete").removeClass('is-disabled');
    		$("#delete").prop('disabled',false);
    		$("#label_delete").removeClass('is-disabled');
    		
    		$("#label_switch-automatico").removeClass('is-disabled');
	        $("#switch-automatico").prop('disabled',false);
    	
            
        }
    }).data("kendoGrid");
    
    
    function val(data){
		
		var color = data.data('color');
		
		if(data.val() == '0'){
			data.val('1');
		}else{
			data.val('0');
		}
		
		if(data.hasClass('mdl-color-'+color+'-box')){
			
			data.removeClass('mdl-color-'+color+'-box');
			data[0].getElementsByClassName('mdl-chip__text')[0].classList.remove('mdl-text-status-box');
			
			
		}else{
			
			data.addClass('mdl-color-'+color+'-box');
			data[0].getElementsByClassName('mdl-chip__text')[0].classList.add('mdl-text-status-box');
			
		}
		
		$("#loading").addClass('mdl-progress');
		$(".bar1").css("background-color", "#"+data.data('loading'));
		
	}
	
	function tags(radio){
		
		if(radio.val() == valtag){
			radio.removeAttr('checked');
	    	$(".label_switch-"+radio.val()).removeClass('is-checked'); 
	    	valtag = 0;
		}else{
			$("#switch-"+valtag).removeAttr('checked');
			$(".label_switch-"+valtag).removeClass('is-checked');
			valtag = radio.val();
			$(".label_switch-"+radio.val()).addClass('is-checked'); 
		}
		
		if(auto != 0){
			$("#loading").addClass('mdl-progress');	
		}
		mainDataSourceListadoTareasPersonales.read();
		
	}
    
    function modal(documento){
    	
    	if(auto != 0){
			$("#loading").addClass('mdl-progress');	
		}
    	
    	var _idTarea = documento.data('idtarea');
    	var _item = documento.data('item');
    	var _subitem = documento.data('subitem');
    	var mod_ = documento.data('modulo');
    	var invalid = documento.data('invalid');
		
		var _titulo = '';
		var _button = '';
		var _url = '';
		
		
		
		switch(mod_){
    		case 34:
    			//_titulo = 'Detalle del Documento - Tarea '+_idTarea;
    			_titulo = 'Detalle del Documento';
    			_button = 'Ver Documento';
    			_url = '#documentos/ver-documento/'+_item;
    		break;
    		case 51:
    			//_titulo = 'Detalle del Documento - Tarea '+_idTarea;
    			_titulo = 'Detalle del Documento';
    			_button = 'Ver Documento Nuevo';
    			_url = '#documentos/ver-documento/'+_item+'-'+_subitem;
    		break;
    		case 42:
    			/*_titulo = 'Detalle del Fondo - Tarea '+_idTarea;*/
    			_titulo = 'Detalle del Fondo';
    			_button = 'Ver Fondo';
    			_url = '#fondos/ver-fondo/'+_item;
    		break;
    		case 44:
    			/*_titulo = 'Detalle del Orden Pago - Tarea'+_idTarea;*/
    			_titulo = 'Detalle del Orden Pago';
    			_button = 'Ver Orden Pago';
    			_url = '#programacion/ver-orden-pago/'+_item;
    		break;
    		case 8:
    			/*_titulo = 'Detalle del Orden Pago - Tarea'+_idTarea;*/
    			_titulo = 'Detalle del Pedido';
    			_button = 'Ver Pedido';
    			_url = '#pedidos/ver-pedido/'+_item;
    		break;
		}
		
		if(invalid == 1){
			_button = 'Para ver documento cambiar area de trabajo';
		}
		
    	MainDialog({
    		tipo: 'prompt',
    		titulo: _titulo,
    		tipoContenido: 'ajax',
    		idDialog: '#BP_DialogPromptMedium',
    		contenido: {
    			url: '/tareas/wsg/procesos-listado-tareas/contenido-ver-tarea/',
    			datos: { 
    				idTarea: _idTarea
    			},
    			success: function() {}
    		},
    		botones: {
    			aceptar: {
    				idAceptar: '#BP_btnDialogPromptMediumActualizar',
    				texto: _button,
    				visible: true,
    				click: function() {
    					if(auto != 0){
							$("#loading").removeClass('mdl-progress');	
						}
						
						if(invalid != 1){
							window.open(_url);	
						}
    					
    				}
    			},
    			cancelar: {
    				idCancelar: '#BP_btnDialogPromptMediumCancelar',
    				texto: 'Cerrar',
    				click: function(){
    					if(auto != 0){
							$("#loading").removeClass('mdl-progress');	
						}
    				}
    			}
    		}
    	});
    }
    
    
    
    function aviso(aviso){
    	
    	if(auto != 0){
			$("#loading").addClass('mdl-progress');	
		}
    	
    	var _idTarea = aviso.data('idtarea');
  
    	MainDialog({
    		tipo: 'prompt',
    		titulo: 'Aviso',
    		tipoContenido: 'ajax',
    		idDialog: '#BP_DialogPromptXlarge',
    		contenido: {
    			url: '/tareas/wsg/procesos-listado-tareas/contenido-ver-aviso/',
    			datos: { 
    				idTarea: _idTarea
    			},
    			success: function() {}
    		},
    		botones: {
    			aceptar: {
    				idAceptar: '#BP_btnDialogPromptXlargeActualizar',
    				texto: 'Leido',
    				visible: false,
    				click: function() {
    					if(auto != 0){
							$("#loading").removeClass('mdl-progress');	
						}
    				}
    			},
    			cancelar: {
    				idCancelar: '#BP_btnDialogPromptXlargeCancelar',
    				texto: 'Cerrar',
    				click: function(){
    					if(auto != 0){
							$("#loading").removeClass('mdl-progress');	
						}
    				}
    			}
    		}
    	});
    }
    
    function check(check, icon){
    	
    	
		    if (check.prop("checked")) {
		    	
		    	switch(icon){
		    		case 0:
		    			$('#icon_'+check.attr('id')).text('check_box');
		    		break;
		    		case 1:
		    			$('#icon_'+check.attr('id')).text('star');
		    		break;
		    		case 2:
		    			$('#icon_'+check.attr('id')).text('delete');
		    		break;
		    	}
		        
		        
		    }else{
		    	
		    	switch(icon){
		    		case 0:
		    			$('#icon_'+check.attr('id')).text('check_box_outline_blank');
		    		break;
		    		case 1:
		    			$('#icon_'+check.attr('id')).text('star_outline');
		    		break;
		    		case 2:
		    			$('#icon_'+check.attr('id')).text('delete_outline');
		    		break;
		    	}
		    }
    }
    
    function star(check){
    	
    	 if (check.prop("checked")) {
    	 	
    	 	$('#icon_'+check.attr('id')).text('star');
    	 	
    	 	$.ajax({
    			method: 'POST',
    			url: '/tareas/wsg/proceso-registro-tarea/add-star-tarea',
    			data: { idTarea: check.data('tarea')}
    		}).done(function(jsn) { 
    			
    			if(jsn.status == 2){
    					mainDataSourceListadoTareasPersonales.read();
    			}
    			
    		});
    	 	
    	 }else{
    	 	$('#icon_'+check.attr('id')).text('star_outline');
    	 	
    	 	$.ajax({
    			method: 'POST',
    			url: '/tareas/wsg/proceso-registro-tarea/delete-star-tarea',
    			data: { idTarea: check.data('tarea')}
    		}).done(function(jsn) { 
    			
    			if(jsn.status == 2){
    					mainDataSourceListadoTareasPersonales.read();
    			}
    			
    		});
    	 }
    	
    }
    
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
    
    
    
    function addTag(tag){
    	
    	var checks = $(".check_tarea:checked").length;
    	
    	$("#check_").prop('disabled',true);
    	$("#label_check_").addClass('is-disabled');
    	$("#star_add").prop('disabled',true);
    	$("#label_star_add").addClass('is-disabled');
    	$("#star_delete").prop('disabled',true);
    	$("#label_star_delete").addClass('is-disabled');
    	$("#listTags").prop('disabled',true);
    	
    	if(auto != 0){
			$("#loading").addClass('mdl-progress');	
		}
    	
    	var check_select = [];
    	
    	$("#gridListadoTareasPersonales .check_tarea:checked").each(function(){
    		
    		check_select.push($(this).data('tarea'));
		    
		});
		
		
		if(check_select.length > 0){
			
			var y = 0;
			for( var x = 0; check_select.length > x;x++){
				$.ajax({
					method: 'POST',
					url: '/tareas/wsg/procesos-registro-tag/asignar-tag',
					data: { idTarea: check_select[x], idTag: tag.data('id')}
				}).done(function(jsn) { 
					y++;
					if(check_select.length == y){
						mainDataSourceListadoTareasPersonales.read();	
					}
				});
			}
		}else{
			mainDataSourceListadoTareasPersonales.read();	
		}
		
		$("#ModalTags").modal('hide');

	}
	
	function deleteTagTarea(tag,tarea){
		
		$("#check_").prop('disabled',true);
    	$("#label_check_").addClass('is-disabled');
    	$("#listTags").prop('disabled',true);
    	
		
			$.ajax({
    			method: 'POST',
    			url: '/tareas/wsg/procesos-registro-tag/eliminar-tag-tarea',
    			data: { idTarea: tarea, idTag: tag}
    		}).done(function(jsn) { 
    			
    			if(jsn.status == 2){
    				
    					mainDataSourceListadoTareasPersonales.read();
    			}
    			
    		});
    		
    
	}
	
	
	function addStar(star){
    	
    	$('#icon_'+star.attr('id')).text('star');
   
    	$("#check_").prop('disabled',true);
    	$("#label_check_").addClass('is-disabled');
    	$("#star_add").prop('disabled',true);
    	$("#label_star_add").addClass('is-disabled');
    	$("#star_delete").prop('disabled',true);
    	$("#label_star_delete").addClass('is-disabled');
    	$("#listTags").prop('disabled',true);
    	$("#delete").prop('disabled',true);
    	$("#label_delete").addClass('is-disabled');
    	
    	if(auto != 0){
			$("#loading").addClass('mdl-progress');	
		}
    	
    	var check_select = [];
    	
    	$("#gridListadoTareasPersonales .check_tarea:checked").each(function(){
    		
    		if($(this).data('star') == 0){
    			
    			check_select.push($(this).data('tarea'));
    		}
    		
		});
		
		if(check_select.length > 0){
			
			var y = 0;
			for( var x = 0; check_select.length > x;x++){
				$.ajax({
					method: 'POST',
					url: '/tareas/wsg/proceso-registro-tarea/add-star-tarea',
					data: { idTarea: check_select[x] }
				}).done(function(jsn) { 
					y++;
					if(check_select.length == y){
						mainDataSourceListadoTareasPersonales.read();	
					}
				});
			}
		}else{
			mainDataSourceListadoTareasPersonales.read();	
		}

		
		
		$('#icon_'+star.attr('id')).text('star_outline');
		star.prop('checked',false);
	}
	
	
	function deleteStar(star){
    	
    	$("#check_").prop('disabled',true);
    	$("#label_check_").addClass('is-disabled');
    	$("#star_add").prop('disabled',true);
    	$("#label_star_add").addClass('is-disabled');
    	$("#star_delete").prop('disabled',true);
    	$("#label_star_delete").addClass('is-disabled');
    	$("#listTags").prop('disabled',true);
    	$("#delete").prop('disabled',true);
    	$("#label_delete").addClass('is-disabled');
    	
    	if(auto != 0){
			$("#loading").addClass('mdl-progress');	
		}
    	
    	var check_select = [];
    		
    	$("#gridListadoTareasPersonales .check_tarea:checked").each(function(){
    		
    		if($(this).data('star') == 1){
    			
    			check_select.push($(this).data('tarea'));
    		}
		});
		
		if(check_select.length > 0){
			
			var y = 0;
			for( var x = 0; check_select.length > x;x++){
				$.ajax({
					method: 'POST',
					url: '/tareas/wsg/proceso-registro-tarea/delete-star-tarea',
					data: { idTarea: check_select[x] }
				}).done(function(jsn) { 
					y++;
					if(check_select.length == y){
						mainDataSourceListadoTareasPersonales.read();	
					}
				});
			}
		}else{
			mainDataSourceListadoTareasPersonales.read();	
		}
		
		
		
		star.prop('checked',false);
	}
	
	function deleteTarea(check_delete){
		
		$("#check_").prop('disabled',true);
    	$("#label_check_").addClass('is-disabled');
    	$("#star_add").prop('disabled',true);
    	$("#label_star_add").addClass('is-disabled');
    	$("#star_delete").prop('disabled',true);
    	$("#label_star_delete").addClass('is-disabled');
    	$("#listTags").prop('disabled',true);
    	$("#delete").prop('disabled',true);
    	$("#label_delete").addClass('is-disabled');
    	
    	var check_select = [];
    	
    	if(auto != 0){
			$("#loading").addClass('mdl-progress');	
		}
    		
    	$("#gridListadoTareasPersonales .check_tarea:checked").each(function(){
    			check_select.push($(this).data('tarea'));
		});
		
		if(check_select.length > 0){
			
			var y = 0;
			for( var x = 0; check_select.length > x;x++){
				$.ajax({
					method: 'POST',
					url: '/tareas/wsg/proceso-registro-tarea/delete-tarea',
					data: { idTarea: check_select[x] }
				}).done(function(jsn) { 
					y++;
					if(check_select.length == y){
						mainDataSourceListadoTareasPersonales.read();	
					}
				});
			}
		}else{
				mainDataSourceListadoTareasPersonales.read();	
		}
		
		
		
		check_delete.prop('checked',false);
		
	}
	
	function checkTarea(){
		
		var checked = $(".check_tarea:checked").length;

	   $('#label_star_delete').addClass("hidden");
	   $('#label_star_add').addClass("hidden");
	   
	   if(checked > 0){
	   	
	   	 //$("#label_star_add").removeClass("hidden");
	   	 $("#label_delete").removeClass("hidden");
	   	 $("#listTags").removeClass("hidden");
	   	 
	   	 $("#label_switch-automatico").addClass('is-disabled');
	   	 $("#switch-automatico").prop('disabled',true);
	   	 
	   }else{
	   	
		//$("#label_star_add").addClass("hidden");
	   	$("#label_delete").addClass("hidden");
	   	$("#listTags").addClass("hidden");
	   	
	   	
	   	$("#label_switch-automatico").removeClass('is-disabled');
	   	$("#switch-automatico").prop('disabled',false);
	   	 
	   }
	   
	   clearInterval(intervalcont);
	   $("#switch-automatico").prop('checked',false);
	   $("#label_switch-automatico").removeClass('is-checked');
		$("#loading-automatico").removeClass('is-active');
		
				
		
		$("#gridListadoTareasPersonales .check_tarea:checked").each(function(){
    		
    		if($(this).data('star') == 1){
    			$('#label_star_delete').removeClass("hidden");
    		}else{
    				$('#label_star_add').removeClass("hidden");
    		}
    
		});
	}
	
	function checkSeleccion(check){
		
			
    	$('#label_star_delete').addClass("hidden");
		$('#label_star_add').addClass("hidden");
		
		 if( check.is(':checked') ) 
	    {
	    	
	       $('.check_tarea').attr('checked', true);
	       $('.label_check_tarea').addClass('is-checked'); 
	       
	    	$("#label_star_add").removeClass("hidden");
	    	$('#label_star_delete').removeClass("hidden");
	   		$("#label_delete").removeClass("hidden");
	   		$("#listTags").removeClass("hidden");
	   		
	   		
	        $("#label_switch-automatico").addClass('is-disabled');
	        $("#switch-automatico").prop('disabled',true);
	    } else 
	    {
	        $('.check_tarea').attr('checked', false);
	        $('.label_check_tarea').removeClass('is-checked'); 
	        
	        $("#label_star_add").addClass("hidden");
	        $('#label_star_delete').addClass("hidden");
	   		$("#label_delete").addClass("hidden");
	   		$("#listTags").addClass("hidden");
	   		
	   		$("#label_switch-automatico").removeClass('is-disabled');
	   		$("#switch-automatico").prop('disabled',false);

	    }
	    
	    clearInterval(intervalcont);
	    $("#switch-automatico").prop('checked',false);
		$("#label_switch-automatico").removeClass('is-checked');
		$("#loading-automatico").removeClass('is-active');
		
		
		$("#gridListadoTareasPersonales .check_tarea:checked").each(function(){
    		
    		if($(this).data('star') == 1){
    			$('#label_star_delete').removeClass("hidden");
    		}
    		
    		if($(this).data('star') == 0 ){
    			$('#label_star_add').removeClass("hidden");
    		}
    
		});
		
	}
	
		
	function descargarAdjuntoItem(id){

			$.fileDownload('/noticias/wsg/procesos-registro-noticia/descargar-adjunto-item',{
				data:{idAdjunto: id},
				httpMethod: 'POST'
			});
	}
	
    
    
//------------------------------------------------------------------------------------------------------------------------------------------------//    

	var intervalcont;

    var startPage = function() {
    	
    	// -------------- Datos Session - Modulo ---------------------- //
  		$("#Session_Permiso").text('<?= $SessionPermiso ?>');
  		$("#Session_SubModulo").text('<?= $SessionSubModulo ?>');
  		$("#Session_Modulo").text('<?= $SessionModulo ?>');
    	
    	//$('body').dimmer('show');

    	
    	verNoticiaDashboard();
    	
    	//$("#noticia").trigger("click");
    	
    	//document.getElementById("noticia").trigger('click');
   
    	//$("#filter_icon").find('.material-icons').text('settings');
    	
    	$("#filter_icon").click(function(e){
    		e.preventDefault();
    		
    		$('#SideBar_FiltrosDashBoard').sidebar('setting', 'transition', 'scale down').sidebar('toggle');
    	});

		
		$("#switch-automatico").change(function() {
			
			if($(this).is(':checked')){
				
				$("#loading-automatico").addClass('is-active');
				
				intervalcont = setInterval(function () {
		    		mainDataSourceListadoTareasPersonales.read();
				}, 10000); 
				
			}else{
				
				clearInterval(intervalcont);
				
				$("#loading-automatico").removeClass('is-active');

			}
		});
		
		$("#listTags").click(function(e){
			e.preventDefault();
			
			$("#ModalTags").modal('show');
		});
		
     $('#btn_CrearNuevaTarea').click(function(e) {
                e.preventDefault();

                MainDialog({
                    tipo: 'prompt',
                    titulo: 'Nueva Tarea',
                    tipoContenido: 'ajax',
                    idDialog: '#BP_DialogPromptXlarge',
                    contenido: {
                        url: '/tareas/wsg/procesos-listado-tareas/crear-nueva-tarea',
                        datos: {},
                        frmAjx: {
                            idFrm: '#Evt_FormRegistroEvento',
                            success: function(data) {
                            	var error = data.error;
                            	
                            	if(data.status == 1){
                            	
                            		$.each(error, function(index, value){
                            		
                            			$("#error-"+index).text(value);
                            			SetErrMDL('#'+index, false);
                            		});
                            	}
                            }
                        },
                        success: function() {
                            UpdateMDL();
                            
                            console.log($("#NI_fileAdjunto"));
                        }
                    },
                    botones: {
                        aceptar: {
                            idAceptar: '#BP_btnDialogPromptXlargeActualizar',
                            visible: true,
                            texto: 'Enviar',
                            click: function(data) {
                            		mainDataSourceListadoTareasPersonales.read();
                            }
                        },
                        cancelar: {
                            idCancelar: '#BP_btnDialogPromptXlargeCancelar'
                        }
                    }
                });
            });
            
            
            $('#btn_CrearNuevoTag').click(function(e) {
                e.preventDefault();
                //var _idUsuario = $(this).data('idusuario');

                MainDialog({
                    tipo: 'prompt',
                    titulo: 'Crear Nuevo Tag',
                    tipoContenido: 'ajax',
                    idDialog: '#BP_DialogPromptSmall',
                    contenido: {
                        url: '/tareas/wsg/procesos-listado-tareas/crear-nuevo-tag',
                        datos: {},
                        frmAjx: {
                            idFrm: '#Evt_FormRegistroTag',
                            success: function(data) {
                            	
                            	var error = data.error;
                            	
                                if(data.status == 1){
                            	
                            		$.each(error, function(index, value){
                            		
                            			$("#error-"+index).text(value);
                            			SetErrMDL('#'+index, false);
                            		});
                            	}
                            }
                        },
                        success: function() {
                            UpdateMDL();
                            
                            $("#Evt_TagDescripcion").keyup(function(){
                            
                            	let string = $(this).val();
                            	$(this).val(string.replace(/[^A-Za-z0-9]/g, ""));
                            	
                            });
                            
                        }
                    },
                    botones: {
                        aceptar: {
                            idAceptar: '#BP_btnDialogPromptSmallActualizar',
                            visible: true,
                            texto: 'Crear',
                            click: function(data) {
                            	$("#ulTags").append('<div class="item"><div class="right floated content"><button class="ui teal button" data-id="'+data.tag.tart_id+'"  onclick="addTag($(this));">Seleccionar</button></div><i class="tag icon"  id="tag'+data.tag.tart_id+'" style="color:'+data.tag.tart_color+'; text-shadow: -1px -1px #000;"></i><div class="content"><a class="header">'+data.tag.tart_descripcion+'</a><div class="description">Fecha de creación: '+data.tag.tart_fecha_created_+' </div></div></div>');
                            	$("#listFiltrosDashboard").append('<div class="item"><div class="ui slider inverted checkbox"><input type="radio" id="switch-'+data.tag.tart_id+'" name="tag" value="'+data.tag.tart_id+'" onchange="mainDataSourceListadoTareasPersonales.read();" onclick="tags($(this));"><label>'+data.tag.tart_descripcion+'</label></div></div>');
                            }
                        },
                        cancelar: {
                            idCancelar: '#BP_btnDialogPromptSmallCancelar'
                        }
                    }
                });
            });
            
            
            
            $('#btn_EliminarTag').click(function(e) {
                e.preventDefault();
                

                MainDialog({
                    tipo: 'prompt',
                    titulo: 'Eliminar Tag',
                    tipoContenido: 'ajax',
                    idDialog: '#BP_DialogPromptSmall',
                    contenido: {
                        url: '/tareas/wsg/procesos-listado-tareas/eliminar-tag',
                        datos: {},
                        frmAjx: {
                            idFrm: '#Evt_FormEliminarTag',
                            success: function(data) {
                            	
                            	console.log(data.tags);
                            	
                            	if(data.status == 2){
                            		
                            		var id_radio = $('input:radio[name=tag]:checked').val();
                            		
                            		valtag = 0;
                            		
                            		$(".label_switch-"+id_radio).removeClass('is-checked');
                            		$("#switch-"+id_radio).removeAttr('checked');
                            		
                            		for( var x = 0; data.tags.length > x;x++){
                            			
                            			//$("#div_label_switch-"+data.tags[x]).addClass('hidden');
                            			$("#switch-"+data.tags[x]).parent().parent().remove();
                            			$("#tag"+data.tags[x]).parent().remove();
                            			
                            		}
       
									mainDataSourceListadoTareasPersonales.read();
                            			
                            	}
                            }
                        },
                        success: function() {
                            UpdateMDL();
                            
                        }
                    },
                    botones: {
                        aceptar: {
                            idAceptar: '#BP_btnDialogPromptSmallActualizar',
                            visible: true,
                            texto: 'Eliminar',
                            click: function(data) {
                            	
                            
                            }
                        },
                        cancelar: {
                            idCancelar: '#BP_btnDialogPromptSmallCancelar'
                        }
                    }
                });
            });
            
            
            
            
    }
    
    
    function verNoticiaDashboard(){
    	
        $("#ModalNoticias").modal({
        	transition:{
        		showMethod   : 'fly right',
    			showDuration : 1000,
    			hideMethod   : 'fly left',
    			hideDuration : 1000,
    		}
    	}).modal('show');
    	
    }
    

</script>
<style>

	<?php foreach ($rsTags as $tag) { ?>
	
	#tag<?= $tag['tart_id'] ?> {
		color: <?= $tag['tart_color'] ?>;
		text-shadow: -1px -1px #000;
	}
	
	<?php } ?>

	
     .k-grid-header .k-header {
        padding: 0;
      }

      .k-grid tbody tr {
      	height: 40px;
      }

      .k-grid tbody td {
        padding: 5px;
      }
       .k-grid tbody tr td #label_star i{
       	
       }
       
      .k-grid tbody tr:hover td #label_star i{
      	
      	color: blue;
      	
      }
      #filter_icon .mdl-layout__drawer-button{
      	color: black;
      }
      
      .k-grid-toolbar:first-child, .k-grouping-header+.k-grid-toolbar{
      	border-width: 0, 0 ,0px;
      }
      .graybox{
      	z-index:1;
      }
      
      .modal {
		left: auto;
		right: auto;
      }
      
      .divider{
      	background: transparent;
      }
	
    </style>