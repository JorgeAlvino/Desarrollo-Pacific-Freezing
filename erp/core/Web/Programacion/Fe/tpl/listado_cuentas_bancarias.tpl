<div class="mdl-grid mdl-grid--no-spacing">
	<div class="mdl-cell mdl-cell--12-col">   
		<div class="mdl-cell mdl-cell--12-col">   
			<h4>Listado de cuentas bancarias</h4>
		</div>
	</div>

	<div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-shadow--2dp">
		<div class="mdl-grid">
			<div class="mdl-cell mdl-cell--12-col"> 
				<div id="gridListadoCuentasBancarias" class="k-grid-resizable-_ext"></div>
			</div>
		</div>
	</div>
</div>

<style>

.por_ingresar {
	background-color: #ADD7F3;
}

.por_aprobar {
	background-color: #4C9ACD;
}

</style>

<script type="text/x-kendo-template" id="tplTools">
	<div class="toolbar" style="float:left;">
		<button type="button" id="LC_btnNuevaCuentaBancaria" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"><i class="material-icons">add</i> Nueva cuenta bancaria</button>  
  	</div>
</script>

<script type="text/javascript" charset="utf-8">

  kendo.culture("es-PE");

  var mainDataSourceListadoCuentasBancarias = new kendo.data.DataSource({
		transport: {
			read: {
        url: "/programacion/wsg/procesos-listado-cuentas-bancarias/listado-cuentas-bancarias/",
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
				id: "id_cuenta",
				fields: {
					id_cuenta: {type: "enums", editable: false},
					proveedor_ruc: {type: "string", editable: false},
					numero_cuenta: {type: "string", editable: false},
					cci: {type: "string", editable: false},
					moneda: {type: "enums", editable: false},
					tipo_cuenta: {type: "enums", editable: false},
					banco: {type: "enums", editable: false},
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

	var grid = $("#gridListadoCuentasBancarias").kendoGrid({
		toolbar: kendo.template($("#tplTools").html()),
		dataSource: mainDataSourceListadoCuentasBancarias,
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
		sortable: false,
		scrollable:true,
		pageable: {
			refresh: true,
			buttonCount: 5,
			messages: {
        display: "Listando {0}-{1} de {2} registros"
			}
		},
		autoBind: true,
		//detailInit: listadoOrdenPagoDetalle,
		columns: [
			{ field: "", width: "50px", template: "#= tool #", sortable: false},
			{ field: "estado", title: 'Estado', width:'100px', template: "#= tpl_estado #", filterable: false},
			{ field: "proveedor_ruc", title: 'Proveedor RUC', width:'80px', filterable: true},
			{ field: "proveedor_nombre", title: 'Proveedor nombre', width:'150px', filterable: false},
			{ field: "nombre_cuenta", title: 'Nombre cuenta', width:'100px', filterable: false},
			{ field: "numero_cuenta", title: 'Nro. cuenta', width:'100px', filterable: true},
			{ field: "cci", title: 'CCI', width:'100px', filterable: true},
			{ field: "tipo_cuenta", title: 'Tipo cuenta', width:'100px', filterable: {ui: tipoCuentaFiltro}},
			{ field: "banco", title: 'Banco', width:'100px', filterable: {ui: bancoFiltro}},
			{ field: "moneda", title: 'Moneda', width:'60px', filterable: {ui: monedaFiltro}},
			{ title: 'Por defecto?', width:'60px', template: "#= tpl_por_defecto #", filterable: false}
		],
		editable: false,
		dataBound: function (e) {
			UpdateMDL();

			$('.LC_linkEditarCuenta').click(function(e){
				e.preventDefault();

				var _idCuenta = $(this).data('idcuenta');

				MainDialog({
					tipo: 'prompt',
					titulo: 'Editar cuenta bancaria',
					tipoContenido: 'ajax',
					idDialog: '#BP_DialogPromptMedium',
					contenido: {
						url: '/programacion/wsg/procesos-listado-cuentas-bancarias/contenido-editar-cuenta-bancaria/',
						datos: {idCuenta: _idCuenta},
						frmAjx:{
							idFrm: '#LC_frmEditarCuentaBancaria',
							success: function (data){
								if (data.status == 1)
								{
									if(data.error.LC_iptEntidadFinanciera !== undefined && data.error.LC_iptEntidadFinanciera != '')
									{
										SetErrMDL('#LC_iptEntidadFinanciera', false);
									}
									if(data.error.LC_iptEntidadFinanciera !== undefined && data.error.LC_iptEntidadFinanciera != '')
									{
										SetErrMDL('#LC_iptEntidadFinanciera', false);
									}
									if(data.error.LC_iptEntidadFinanciera !== undefined && data.error.LC_iptEntidadFinanciera != '')
									{
										SetErrMDL('#LC_iptEntidadFinanciera', false);
									}
									if(data.error.LC_iptTipoCuenta !== undefined && data.error.LC_iptTipoCuenta != '')
									{
										SetErrMDL('#LC_iptTipoCuenta', false);
									}
									if(data.error.LC_iptTipoMonenda !== undefined && data.error.LC_iptTipoMonenda != '')
									{
										SetErrMDL('#LC_iptTipoMonenda', false);
									}
									if(data.error.LC_iptNroCuenta !== undefined && data.error.LC_iptNroCuenta != '')
									{
										SetErrMDL('#LC_iptNroCuenta', false);
									}
								}
								else if(data.status == 2)
								{
									mainDataSourceListadoCuentasBancarias.read();
								}
							}
						},
						success: function(){
							UpdateMDL();
						}
					},
					botones: {
						aceptar: {
							idAceptar: '#BP_btnDialogPromptMediumActualizar',
							visible: true
						},
						cancelar: {
							idCancelar: '#BP_btnDialogPromptMediumCancelar'
						}
					}
				});
			});

			$('.LC_linkEliminarCuenta').click(function(e){
				e.preventDefault();

				var _idCuenta = $(this).data('idcuenta');

				MainDialog({
					tipo: 'confirm',
					titulo: 'Advertencia!',
					contenido: '¿Desea eliminar la cuenta bancaria?',
					idDialog: '#BP_DialogConfirm',
					botones: {
						aceptar: {
							idAceptar: '#BP_btnDialogConfirmar',
							visible: true,
							click: function(){
								$.ajax({
									method: 'POST',
									url: '/programacion/wsg/procesos-listado-cuentas-bancarias/eliminar-cuenta-bancaria',
									data: {idCuenta: _idCuenta}
								})
								.done(function(jsn){
									mainDataSourceListadoCuentasBancarias.read();                      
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

	function bancoFiltro(element) {
		element.kendoDropDownList({
			dataSource:{
				transport: {
					read: {
						dataType: "json",
						url: "/documentos/wsg/procesos-listado-documento/json-bancos/"
					}
				}
			},
			dataTextField: "name",
			dataValueField: "id",
			optionLabel: "-- Seleccione --"
		});
	}

	function monedaFiltro(element) {
		element.kendoDropDownList({
			dataSource:{
				transport: {
					read: {
						dataType: "json",
						url: "/programacion/wsg/procesos-registro-orden-pago/json-monedas/"
					}
				}
			},
			dataTextField: "name",
			dataValueField: "id",
			optionLabel: "-- Seleccione --"
		});
	}

	function tipoCuentaFiltro(element) {
		element.kendoDropDownList({
			dataSource:{
				transport: {
					read: {
						dataType: "json",
						url: "/programacion/wsg/procesos-listado-cuentas-bancarias/json-tipos-cuenta/"
					}
				}
			},
			dataTextField: "name",
			dataValueField: "id",
			optionLabel: "-- Seleccione --"
		});
	}

	var startPage = function() {

		$('#OP_btnNuevaOrdenPago').click(function(e){
			e.preventDefault();
			location.href = '/#programacion/registro-orden-pago';
		});

		$('#LC_btnNuevaCuentaBancaria').click(function(e){
			e.preventDefault();

			MainDialog({
				tipo: 'prompt',
				titulo: 'Agregar cuenta bancaria',
				tipoContenido: 'ajax',
				idDialog: '#BP_DialogPromptMedium',
				contenido: {
					url: '/programacion/wsg/procesos-listado-cuentas-bancarias/contenido-agregar-cuenta-bancaria-remitente/',
					//datos: {ruc: _ruc, idDocumento: _idDocumento},
					frmAjx:{
						idFrm: '#LC_frmAgregarCuentaBancaria',
						success: function (data){
							clearAllError();

							if (data.status == 1)
							{
								if(data.error.LC_iptRuc !== undefined && data.error.LC_iptRuc != '')
								{
									SetErrMDL('#LC_iptRuc', false);
								}
								if(data.error.LC_iptEntidadFinanciera !== undefined && data.error.LC_iptEntidadFinanciera != '')
								{
									SetErrMDL('#LC_iptEntidadFinanciera', false);
								}
								if(data.error.LC_iptNombreCuenta !== undefined && data.error.LC_iptNombreCuenta != '')
								{
									SetErrMDL('#LC_iptNombreCuenta', false);
								}
								if(data.error.LC_iptTipoCuenta !== undefined && data.error.LC_iptTipoCuenta != '')
								{
									SetErrMDL('#LC_iptTipoCuenta', false);
								}
								if(data.error.LC_iptTipoMonenda !== undefined && data.error.LC_iptTipoMonenda != '')
								{
									SetErrMDL('#LC_iptTipoMonenda', false);
								}
								if(data.error.LC_iptNroCuenta !== undefined && data.error.LC_iptNroCuenta != '')
								{
									SetErrMDL('#LC_iptNroCuenta', false);
								}
								if(data.error.LC_iptCodCtaInterbancaria !== undefined && data.error.LC_iptCodCtaInterbancaria != '')
								{
									SetErrMDL('#LC_iptCodCtaInterbancaria', false);
								}
								if(data.error.error_cuenta_por_defecto !== undefined && data.error.error_cuenta_por_defecto != '')
								{
									alert(data.error.error_cuenta_por_defecto);
								}
							}
							else if(data.status == 2)
							{
								mainDataSourceListadoCuentasBancarias.read();
							}
						}
					},
					success: function(){
						UpdateMDL();
					}
				},
				botones: {
					aceptar: {
						idAceptar: '#BP_btnDialogPromptMediumActualizar',
						visible: true
					},
					cancelar: {
						idCancelar: '#BP_btnDialogPromptMediumCancelar'
					}
				}
			});
		});
	}
</script>