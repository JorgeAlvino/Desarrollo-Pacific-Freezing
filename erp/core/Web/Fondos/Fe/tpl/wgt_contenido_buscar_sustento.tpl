<div class="mdl-grid">
		<div class="mdl-cell mdl-cell--12-col">
			<div id="gridListadoDocumentos" class="k-grid-resizable-_ext"></div>
		</div>
	</div>

<script type="text/javascript" charset="utf-8">

	kendo.culture("es-PE");

	var _idTipoMonedaFondo = '{{ rsFondo["fon_tim_id"] }}';
	var _idTipoPagoFondo =  '{{ rsFondo["fon_ptp_id"] }}';
	var _idFormaPagoFondo = '{{ rsFondo["fon_pfp_id"] }}';

	var dataSourceListadoDocumentos = new kendo.data.DataSource({
		transport: {
			read: {
				url: "/fondos/wsg/procesos-modificar-fondo/listado-documentos",
				data: {idTipoMonedaFondo: _idTipoMonedaFondo, idTipoPagoFondo: _idTipoPagoFondo, idFormaPagoFondo: _idFormaPagoFondo},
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
				id: "id_documento",
				fields: {
					f_emision: {type: "date", editable: false},
					serie: {type: "string", editable: false},
					numero: {type: "string", editable: false},
					persona: {type: "string", editable: false},
					f_registro: {type: "date", editable: false},
					//h_registro: {type: "date", editable: false}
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

	var gridPagos = $("#gridListadoDocumentos").kendoGrid({
		dataSource: dataSourceListadoDocumentos,
		height: 600,
		filterable:
		{
			messages: 
			{
				info: "Filtrar Lista:",
				filter: "Filtrar",
				clear: "Limpiar",
				isTrue: "custom is true",
				isFalse: "custom is false",
				and: "Y",
				or: "O"
			},
			operators:
			{
				string:
				{
					eq: "Igual a",
					neq: "No es igual a",
					startswith: "Empieza con",
					contains: "Contiene",
					endswith: "Termina con"
				},
				number:
				{
					eq: "Igual a",
					neq: "No es igual a",
					gte: "Es mayor o igual a",
					gt: "Es mayor que",
					lte: "Es menor o igual que",
					lt: "Es menor que"
				},
				date:
				{
					eq: "Es igual a",
					neq: "No es igual a",
					gte: "Es después o igual a",
					gt: "Es después",
					lte: "Es anterior o igual a",
					lt: "Es anterior a"
				},
				enums:
				{
					eq: "Es igual a",
					neq: "No es igual a"
				}
			}
		},
		resizable: true,
		scrollable:true,    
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
			{ field: "", title: 'Opciones', width: "80px", template: "#= tpl_opciones #", sortable: false, filterable: false},
			{ field: "id_documento", title: '#',width:'70px', filterable: false},
			//{ field: "estado", title: 'Estado Doc.', width:'170px', template: "#= tpl_estado #", filterable: false/*{ui: estadoFiltro}*/},
			{ field: "tipo_documento", title: 'Tipo D.',width:'100px', filterable: {ui: tipoDocumentoFiltro}},
			{ field: "persona", title: 'Nombre Remitente', width:'200px', filterable: true},
			{ field: "serie", title: 'Serie', width:'90px', filterable: true},
			{ field: "numero", title: 'Número', width:'100px', filterable: true},
			{ field: "f_emision", title: 'Emisión', width:'110px', format:"{0:dd/MM/yyyy}", filterable: false},
			{ field: "importe", title: 'Importe', width:'100px', filterable: false},
			{ field: "semana", title: 'Sem.',width:'90px', filterable: false},
			{ field: "f_registro", title: 'F. Registro', width:'120px', format:"{0:dd/MM/yyyy}", filterable: false}
			//{ field: "h_registro", title: 'H. Registro', width:'100px', format:"{0:t}", filterable: false}
		],
		dataBound: function () {
			UpdateMDL();

			$('.MF_linkVerDocumento').click(function(e){
				e.preventDefault();

				var _idDocumento = $(this).data('iddocumento');

				MainDialog({
					tipo: 'prompt',
					titulo: 'Gestionar sustento',
					tipoContenido: 'ajax',
					idDialog: '#BP_DialogPromptMedium',
					contenido:{
						url: '/documentos/wsg/procesos-listado-documento/contenido-ver-documento',
						datos: {idDocumento: _idDocumento},
						success: function(){
							UpdateMDL();
						}
					},
					botones:{
						aceptar:{
							idAceptar: '#BP_btnDialogPromptMediumActualizar',
							visible: false
						},
						cancelar:{
							idCancelar: '#BP_btnDialogPromptMediumCancelar',
							texto: 'Cerrar'
						}
					}
				});
			});

			$('.MF_linkSeleccionarDocumento').click(function(e){
				e.preventDefault();

				var _idFondoDetalle = '{{ idFondoDetalle }}';
				var _idDocumento = $(this).data('iddocumento');

				$.ajax({
					method: 'POST',
					url: '/fondos/wsg/procesos-modificar-fondo/asignar-documento',
					data: {idDocumento: _idDocumento, idFondoDetalle: _idFondoDetalle}
				})
				.done(function(jsn){
					if (jsn.status == 2)
					{
						AJS.dialog2("#BP_DialogPromptXlarge").hide();
						dataSourceListadoFondoDetalle.read();
					}
					else if(jsn.status == 1)
					{
						alert(jsn.error);
					}
				});
			});
		}
	}).data("kendoGrid");

	function tipoDocumentoFiltro(element) {
		element.kendoDropDownList({
			dataSource:{
				transport: {
					read: {
						dataType: "json",
						url: "/documentos/wsg/procesos-listado-documento/json-tipos-documento/"
					}
				}
			},
			dataTextField: "name",
			dataValueField: "id",
			optionLabel: "-- Seleccione --"
		});
	}

	var startPage = function(){
	}

</script>