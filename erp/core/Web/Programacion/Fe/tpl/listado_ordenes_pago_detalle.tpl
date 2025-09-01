<div class="mdl-grid mdl-grid--no-spacing">
	<div class="mdl-cell mdl-cell--12-col">   
		<div class="mdl-cell mdl-cell--12-col">   
			<h4>Listado órdenes de pago detalle</h4>
		</div>
	</div>

	<div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-shadow--2dp">
		<div class="mdl-grid">
			<div class="mdl-cell mdl-cell--12-col"> 
				<div id="gridListadoOrdenesPagoDetalle" class="k-grid-resizable-_ext"></div>
			</div>
		</div>
	</div>
</div>

<style>

.por_ingresar {
	background-color: #b3d4fc;
}

.por_aprobar {
	background-color: #1F618D;
}

</style>

<script type="text/x-kendo-template" id="tplTools">
	<div class="toolbar" style="float:left;">
		<button type="button" id="OP_btnNuevaOrdenPago" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"><i class="material-icons">add</i> Nueva Orden de Pago</button>  
  	</div>
	<div class="toolbar" style="float:right;">
		<label class="category-label" for="tipoLista">LISTAR POR:</label>
		<select id="tipoLista">
			<option value="1"{% if listaTipo == 1 %} selected="selected"{% endif %}>Cabecera</option>
			<option value="2"{% if listaTipo == 2 %} selected="selected"{% endif %}>Detalle</option>
		</select>
	</div>
</script>

<script type="text/javascript" charset="utf-8">

	kendo.culture("es-PE");

	var mainDataSourceListadoOrdenesPagoDetalle = new kendo.data.DataSource({
		transport: {
			read: {
				url: "/programacion/wsg/procesos-listado-ordenes-pago/listado-ordenes-pago-items/",
				dataType: "jsonp",
				type: "post"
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
				id: "id_ordenpago",
				fields: {
					estado: {type: "string", editable: false},
					codigo_orden: {type: "string", editable: false},
					semana: {type: "enums", editable: false},
					nombre_proveedor: {type: "string", editable: false},
					codigo_proveedor: {type: "string", editable: false},
					area: {type: "string", editable: false},
					localidad: {type: "string", editable: false},
					tipo_pago: {type: "string", editable: false},
					forma_pago: {type: "string", editable: false},
					tipo_moneda: {type: "string", editable: false},
					banco: {type: "string", editable: false},
					es_adelanto: {type: "string", editable: false},
					importe: {type: "enums", editable: false},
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

	var grid = $("#gridListadoOrdenesPagoDetalle").kendoGrid({
		toolbar: kendo.template($("#tplTools").html()),
		dataSource: mainDataSourceListadoOrdenesPagoDetalle,
		height: 550,
		filterable: {
			messages: {
				info: "Filtrar Lista:", // sets the text on top of the Filter menu
				filter: "Filtrar", // sets the text for the "Filter" button
				clear: "Limpiar", // sets the text for the "Clear" button

				// when filtering boolean numbers
				isTrue: "custom is true", // sets the text for "isTrue" radio button
				isFalse: "custom is false", // sets the text for "isFalse" radio button

				//changes the text of the "And" and "Or" of the Filter menu
				and: "Y",
				or: "O"
			},
			operators: {
				//filter menu for "string" type columns
				string: {
					eq: "Igual a",
					neq: "No es igual a",
					startswith: "Empieza con",
					contains: "Contiene",
					endswith: "Termina con"
				},
				//filter menu for "number" type columns
				number: {
					eq: "Igual a",
					neq: "No es igual a",
					gte: "Es mayor o igual a",
					gt: "Es mayor que",
					lte: "Es menor o igual que",
					lt: "Es menor que"
				},
				//filter menu for "date" type columns
				date: {
					eq: "Es igual a",
					neq: "No es igual a",
					gte: "Es después o igual a",
					gt: "Es después",
					lte: "Es anterior o igual a",
					lt: "Es anterior a"
				},
				//filter menu for foreign key values
				enums: {
					eq: "Es igual a",
					neq: "No es igual a"
				}
			}
		},
		//resizable: true,
		sortable: {
			mode: "multiple",
			allowUnsort: true
		},
		scrollable:true,
		pageable: {
			refresh: true,
			buttonCount: 5,
			messages: {
        display: "Listando {0}-{1} de {2} registros"
			}
		},
		autoBind: true,
		columns: [
			{ title: "INFORMACIÓN DEL PAGO", headerAttributes: { style: "background-color: #90D5C3; text-align: center; color: white; font-weight: bold;"},
				columns:
				[
					//{ field: "id_pago", title: 'Id', width: '50px', filterable: false},
					{ field: "", width: "55px", template: "#= tool #", sortable: false },
					{ field: "estado", title: 'Estado Doc.', width:'120px', template: "#= tpl_estado #", filterable: {ui: estadoFiltro} },
					{ field: "codigo_orden", title: 'Cod. Orden', width:'100px', filterable: true},
					{ field: "tipo_documento", title: 'Tipo Doc.', width: '85px', filterable: false },
					//{ field: "f_vencimiento", title: 'Vencimiento', width: '110px', format:"{0:dd/MM/yyyy}", filterable: false },
					{ field: "semana", title: 'S.', width:'50px', filterable: true},
					{ field: "nombre_proveedor", title: 'Nombre Remitente', width: '160px', filterable: true },
					//{ field: "codigo_proveedor", title: 'RUC/DNI', width: '130px', filterable: false },
					{ field: "serie_documento", title: 'Serie', width: '60px', filterable: false },
					{ field: "numero_documento", title: 'Número', width: '80px', filterable: false },
					{ field: "numero_cuota", title: 'Cuota', width: '60px', filterable: false },
					{ field: "tipo_pago", title: 'T.P.', width: '70px', filterable: false },
					{ field: "forma_pago", title: 'F.P.', width:'100px', filterable: false },
					//{ field: "tipo_moneda", title: 'Moneda', width: '90px', filterable: false },
					{ field: "importe", title: 'Importe', width:'90px', filterable: false },
					{ field: "banco", title: 'Banco', width:'60px', filterable: false },
					{ field: "tipo_cuenta", title: 'T.C.', width:'50px', filterable: false },
					{ field: "area", title: 'Área',width: '80px', filterable: false },
					{ field: "localidad", title: 'Localidad', width: '70px', filterable: false }
				]
			},
			{ title: "INFORMACIÓN DEL VOUCHER", headerAttributes: { style: "background-color: #82D9F3; text-align: center; color: white; font-weight: bold;"},
				columns:
				[
					{ field: "codigo_voucher", title: 'Codigo', width:'85px', filterable: false },
					{ field: "", title: 'Obs.', width:'55px', template: "#= tpl_observacion #", filterable: false },
					{ field: "", title: 'Opciones', width: "85px", template: "#= tpl_voucher #", sortable: false }
				]
			}
		],
		editable: false,
		dataBound: function (e) {
			UpdateMDL();

			$('.VO_linkAgregarVoucher').click(function(e){
				e.preventDefault();

				var _idOrdenPagoItem = $(this).data('idordenpagoitem');

				MainDialog({
					tipo: 'prompt',
					titulo: 'Agregar voucher',
					tipoContenido: 'ajax',
					idDialog: '#BP_DialogPromptSmall',
					contenido: {
						url: '/programacion/wsg/procesos-ver-orden-pago/contenido-agregar-voucher',
						datos: {idOrdenPagoItem: _idOrdenPagoItem},
						frmAjx:{
							idFrm: '#VO_frmAgregarVoucher',
							success: function (data){
								if(data.status == 1)
								{
									if(data.error.VO_iptIdOrdenPagoItem !== undefined && data.error.VO_iptIdOrdenPagoItem != '')
									{
										alert(data.error.VO_iptIdOrdenPagoItem);
									}
									if(data.error.VO_iptCodigoVoucher !== undefined && data.error.VO_iptCodigoVoucher != '')
									{
										SetErrMDL('#VO_iptCodigoVoucher', false);
									}
									if(data.error.error_falta_archivo !== undefined && data.error.error_falta_archivo != '')
									{
										alert(data.error.error_falta_archivo);
									}
								}
								else if(data.status == 2)
								{
									dataSourceListadoOrdenPagoDetalle.read();
								}
							}
						},
						success: function(){
							UpdateMDL();
						}
					},
					botones: {
						aceptar: {
							idAceptar: '#BP_btnDialogPromptSmallActualizar',
							texto: 'Ejecutar',
							visible: true
						},
						cancelar: {
							idCancelar: '#BP_btnDialogPromptSmallCancelar',
							texto: 'Cerrar'
						}
					}
				});
			});

			$('.VO_linkEditarVoucher').click(function(e){
				e.preventDefault();

				var _idVoucher = $(this).data('idvoucher');

				MainDialog({
					tipo: 'prompt',
					titulo: 'Editar voucher',
					tipoContenido: 'ajax',
					idDialog: '#BP_DialogPromptSmall',
					contenido: {
						url: '/programacion/wsg/procesos-ver-orden-pago/contenido-editar-voucher',
						datos: {idVoucher: _idVoucher},
						frmAjx:{
							idFrm: '#VO_frmEditarVoucher',
							success: function (data){
								if(data.status == 1)
								{
									if(data.error.VO_iptIdVoucher !== undefined && data.error.VO_iptIdVoucher != '')
									{
										alert(data.error.VO_iptIdVoucher);
									}
									if(data.error.VO_iptEditCodigoVoucher !== undefined && data.error.VO_iptEditCodigoVoucher != '')
									{
										SetErrMDL('#VO_iptEditCodigoVoucher', false);
									}
								}
								else if(data.status == 2)
								{
									dataSourceListadoOrdenPagoDetalle.read();
								}
							}
						},
						success: function(){
							UpdateMDL();
						}
					},
					botones: {
						aceptar: {
							idAceptar: '#BP_btnDialogPromptSmallActualizar',
							texto: 'Ejecutar',
							visible: true
						},
						cancelar: {
							idCancelar: '#BP_btnDialogPromptSmallCancelar',
							texto: 'Cerrar'
						}
					}
				});
			});

			$('.VO_linkVerVoucher').click(function(e){
				e.preventDefault();

				var _idVoucher = $(this).data('idvoucher');
    	
				MainDialog({
					tipo: 'prompt',
					titulo: 'Ver voucher',
					tipoContenido: 'ajax',
					idDialog: '#BP_DialogPromptMedium',
					contenido:
					{
						url: '/programacion/wsg/procesos-ver-orden-pago/contenido-ver-voucher/',
						datos: {idVoucher: _idVoucher},          
						success: function(){
							UpdateMDL();
						}
					},
					botones: {
						aceptar: {
							idAceptar: '#BP_btnDialogPromptMediumActualizar',
							visible: false
						},
						cancelar: {
							idCancelar: '#BP_btnDialogPromptMediumCancelar'
						}
					}
				});
			});

			$('.VO_linkDescargarVoucher').click(function(e){
				e.preventDefault();

				var _idVoucher = $(this).data('idvoucher');

				$.fileDownload('/programacion/wsg/procesos-ver-orden-pago/get-voucher',{
					data:{idVoucher: _idVoucher},
					httpMethod: "POST"
				});
			});
		}
	}).data("kendoGrid");

	function estadoFiltro(element) {
		element.kendoDropDownList({      
			dataSource:{
				transport: {
					read: {
						dataType: "json",
						url: "/programacion/wsg/procesos-listado-ordenes-pago/json-estados/"
					}
				}
			},
			dataTextField: "name",
			dataValueField: "id",
			optionLabel: "-- Seleccione --"
		});
	}

	function bancoFiltro(element) {
		element.kendoDropDownList({      
			dataSource:{
				transport: {
					read: {
						dataType: "json",
						url: "/programacion/wsg/procesos-listado-ordenes-pago/json-bancos/"
					}
				}
			},
			dataTextField: "name",
			dataValueField: "id",
			optionLabel: "-- Seleccione --"
		});
	}

	var startPage = function() {

		$("#tipoLista").kendoDropDownList();

		$('#tipoLista').change(function(e){
			var _idTipoLista = $(this).val();
			$.ajax({
				method: 'POST',
				url: '/programacion/wsg/procesos-listado-ordenes-pago/asignar-tipo-listado',
				data:{idTipoLista: _idTipoLista}
			})
			.done(function(jsn){
				location.href = '#programacion/listado-ordenes-pago/tipo-lista-' + _idTipoLista;
			});
		});
	}
</script>