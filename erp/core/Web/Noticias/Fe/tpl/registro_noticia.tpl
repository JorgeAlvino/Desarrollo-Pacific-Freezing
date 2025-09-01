<form class="mdl-grid" name="frm" id="RN_frmRegistroNoticia" action="/noticias/wsg/procesos-registro-noticia/guardar-noticia" method="post">
	
	<div class="mdl-cell mdl-cell--6-col">
		<h4 class="mdl-typography--text-left">Registro de noticia</h4>
	</div>

	<div class="mdl-cell mdl-cell--6-col">
		<h4 class="mdl-typography--text-right">    	
			<button type="button" id="RN_btnVolverListadoNoticias" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"> <i class="material-icons">arrow_back</i>Volver</button>
		</h4>
	</div>

	<div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
		<div class="mdl-grid mdl-grid--no-margin_ext">
  
			<div class="mdl-cell mdl-cell--12-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">            
					<textarea class="mdl-textfield__input" type="text" rows= "2"  name="RN_iptTituloCabecera" id="RN_iptTituloCabecera"></textarea>
					<label class="mdl-textfield__label" for="RN_iptTituloCabecera">Título de la noticia</label>
					<span class="mdl-textfield__error">Ingrese el titulo</span>
				</div>
			</div>
		</div>
	</div>

	<div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
		<div class="mdl-grid mdl-grid--no-margin_ext">
  
			<div class="mdl-cell mdl-cell--12-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">            
					<textarea class="mdl-textfield__input" type="text" rows= "4"  name="RN_iptDescripcionCabecera" id="RN_iptDescripcionCabecera"></textarea>
					<label class="mdl-textfield__label" for="RN_iptDescripcionCabecera">Descripción de la noticia</label>
					<span class="mdl-textfield__error">Ingrese la descripcion</span>
				</div>
			</div>
		</div>
	</div>
    
	<div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card  mdl-card-_ext mdl-shadow--2dp mdl-grid">
		<div class="mdl-grid">

			<div class="mdl-cell mdl-cell--6-col mdl-typography--text-left mdl-cell--middle">
				<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="RN_btnAgregarItem"><i class="material-icons">add_box</i> Agregar Item</button>
			</div>

			<div class="mdl-cell mdl-cell--6-col mdl-typography--text-right mdl-cell--middle">
				<button type="submit" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"><i class="material-icons">save</i> Guardar noticia</button>
			</div>

			<div id="gridListadoNoticiaDetalle"></div>
		</div>
	</div>
</form>

<script type="text/javascript" charset="utf-8">

	kendo.culture("es-PE");

	var dataSourceListadoNoticiaDetalle = new kendo.data.DataSource({
		transport: {
			read: {
				url: "/noticias/wsg/procesos-registro-noticia/lista-noticia-detalle/",
				dataType: "jsonp",
				type:'post'
			}
		},
		pageSize: 40,
		schema: {
			data: 'data',
			total: 'count',
			model: {
				id: "id",
				fields: 
				{
					motivo: {type: "string", editable: false},
					monto: {type: "enums", editable: false}
				}
			}
		}
	});

	var grid = $("#gridListadoNoticiaDetalle").kendoGrid({
		dataSource: dataSourceListadoNoticiaDetalle,
		height: 590,
		sortable: false,
		pageable: {
			refresh: true,
			buttonCount: 5
		},
		columns: [
			{ field: "&nbsp;", width: "50px", template: "#= tool #"},
			{ field: "noticia_tipo_nombre", title: 'Tipo noticia', width: '80px'},
			{ field: "noticia_titulo", title: 'Titulo', width: '200px'},
			{ field: "noticia_descripcion", title: 'Descripción', width: '650px'}      
		],
		dataBound: function () {
			UpdateMDL();
		}
	}).data("kendoGrid");

	var startPage = function() {

		$('#RN_btnAgregarItem').click(function(e){
			e.preventDefault();
			//_idItem = $(this).data('iditem');

			MainDialog({
				tipo: 'prompt',
				titulo: 'Registrar item',
				tipoContenido: 'ajax',
				idDialog: '#BP_DialogPromptMedium',
				contenido: {
					url: '/noticias/wsg/procesos-registro-noticia/contenido-registro-item/',
					//datos: {idItem: _idItem},
					frmAjx:{
						idFrm: '#RN_frmContenidoRegistroItem',
						success: function (data)
						{
							if (data.status == 1)
							{
								if(data.error.LN_iptTituloNoticia !== undefined && data.error.LN_iptTituloNoticia != '')
								{
									SetErrMDL('#LN_iptTituloNoticia', false);
								}
								if(data.error.LN_iptDescripcionNoticia !== undefined && data.error.LN_iptDescripcionNoticia != '')
								{
									SetErrMDL('#LN_iptDescripcionNoticia', false);
								}
							}
							else if(data.status == 2)
							{
								dataSourceListadoNoticiaDetalle.read();
							}
						}
					},
					success: function()
					{
						UpdateMDL();
					}
				},
				botones:
				{
					aceptar:
					{
						idAceptar: '#BP_btnDialogPromptMediumActualizar',
						visible: true
					},
					cancelar:
					{
						idCancelar: '#BP_btnDialogPromptMediumCancelar'
					}
				}
			});
		});

		$('#RN_frmRegistroNoticia').ajaxForm({
			dataType: 'json',
			success: function (data){
				if(data.status == 1)
				{
					if(data.error.RN_iptTituloCabecera !== undefined && data.error.RN_iptTituloCabecera != '')
					{
						SetErrMDL('#RN_iptTituloCabecera', false);
					}          
					if(data.error.RN_iptDescripcionCabecera !== undefined && data.error.RN_iptDescripcionCabecera != '')
					{
						SetErrMDL('#RN_iptDescripcionCabecera', false);
					}
				}
				else if (data.status == 2)
				{
					location.href = '/#noticias/listado-noticias';
				}
			}
		});
			
		$('#RN_btnVolverListadoNoticias').click(function(e){
			e.preventDefault();
			location.href = '/#noticias/listado-noticias';
		});
	}
</script>