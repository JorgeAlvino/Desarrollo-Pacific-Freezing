<div class="mdl-grid mdl-grid--no-spacing">
	<div class="mdl-cell mdl-cell--6-col">
		<div class="mdl-cell mdl-cell--12-col">
			<h4 class="mdl-typography--text-left">
				Listado de noticias
			</h4>
		</div>
	</div>

	<div class="mdl-cell mdl-cell--6-col">
		<div class="mdl-cell mdl-cell--12-col">
			<h4 class="mdl-typography--text-right">
				Rol: <?= $tipoUsuarioFormat['ust_nombre'] ?>
			</h4>
		</div>
	</div>

	<div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-shadow--2dp">
		<div class="mdl-grid">
			<div class="mdl-cell mdl-cell--12-col">
				<div id="gridListadoNoticias" class="k-grid-resizable-_ext"></div>
			</div>
		</div>
	</div>
</div>

<script type="text/x-kendo-template" id="tplTools">
	<div class="toolbar" style="float : left;">
		<button type="button" id="LN_btnRegistrarNoticia" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"><i class="material-icons">add_circle</i> NUEVA NOTICIA</button>  
	</div>  
	<div class="toolbar" style="float:right;">
	</div>
</script>

<script type="text/javascript" charset="utf-8">

	kendo.culture("es-PE");

	var mainDataSourceListadoNoticias = new kendo.data.DataSource({
		transport: {
			read: {
				url: "/noticias/wsg/procesos-listado-noticias/listado-noticias/",
				dataType: "jsonp",
				type:'post'
			},
			parameterMap: function (options) {
				var object = {};
				object.params = JSON.stringify($.makeArray(options));        
				_parameterMap = object;
				return object;
			}
		},
		pageSize: 100,
		serverPaging: true,
		serverFiltering: true,
		serverSorting: true,
		schema: {
			data: 'data',
			total: 'count',
			model: {
				id: "idnoticia",
				fields: {
					noticia_titulo: {type: "string", editable: false},
					noticia_descripcion: {type: "string", editable: false},
					estado: {type: "enums", editable: false},
					f_registro: {type: "date", editable: false},
					h_registro: {type: "date", editable: false}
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

	var grid = $("#gridListadoNoticias").kendoGrid({
		toolbar: kendo.template($("#tplTools").html()),
		dataSource: mainDataSourceListadoNoticias,
		height: 550,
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
			{ field: "", width: "50px", template: "#= tool #"},
			{ field: "", title: "Estado", width: "80px", template: "#= tpl_estado #", filterable: true},
			{ field: "noticia_titulo", title: 'Título', width:'150px', filterable: true},
			{ field: "noticia_descripcion", title: 'Descripción', width:'250px', filterable: true},
			{ field: "f_registro", title: 'F. Registro', width:'80px', format:"{0:dd/MM/yyyy}", filterable: true},
			{ field: "h_registro", title: 'H. Registro', width:'60px', format:"{0:t}", filterable: false}
		],
		editable: false,
		dataBound: function (e) {
			UpdateMDL();

			$('.LN_linkActivar').click(function(e){
				e.preventDefault();
				var _idNoticia = $(this).data('idnoticia');

				MainDialog({
					tipo: 'confirm',
					titulo: 'Precaución!',
					contenido: 'Esta por activar la noticia. ¿Desea continuar?',
					idDialog: '#BP_DialogConfirm',
					botones:{
						aceptar: {
							idAceptar: '#BP_btnDialogConfirmar',
							visible: true,
							click: function(){
								$.ajax({
									method: 'POST',
									url: '/noticias/wsg/procesos-listado-noticias/activar-noticia',
									data: {idNoticia: _idNoticia}
								})
								.done(function(jsn){
									mainDataSourceListadoNoticias.read();
								});
							}
						},
						cancelar: {
							idCancelar: '#BP_btnDialogCancelar'
						}
					}
				});
			});

			$('.LN_linkTerminar').click(function(e){
				e.preventDefault();
				var _idNoticia = $(this).data('idnoticia');

				MainDialog({
					tipo: 'confirm',
					titulo: 'Precaución!',
					contenido: 'Esta por terminar la noticia. Luego de esto la noticia ya no se mostrará ¿Desea continuar?',
					idDialog: '#BP_DialogConfirm',
					botones:{
						aceptar: {
							idAceptar: '#BP_btnDialogConfirmar',
							visible: true,
							click: function(){
								$.ajax({
									method: 'POST',
									url: '/noticias/wsg/procesos-listado-noticias/terminar-noticia',
									data: {idNoticia: _idNoticia}
								})
								.done(function(jsn){
									mainDataSourceListadoNoticias.read();
								});
							}
						},
						cancelar: {
							idCancelar: '#BP_btnDialogCancelar'
						}
					}
				});
			});
		}
	}).data("kendoGrid");

	var startPage = function() { 

		$('#LN_btnRegistrarNoticia').click(function(e){
			e.preventDefault();
			location.href = '/#noticias/registro-noticia';
		});
	}
</script>