<form class="mdl-grid" name="OP_frmRegistroOrdenPago" id="OP_frmRegistroOrdenPago"
	action="/programacion/wsg/procesos-registro-orden-pago/guardar-orden-pago" method="post">

	<div class="mdl-cell mdl-cell--6-col">
		<h4 class="mdl-typography--text-left">
			Registro orden de pago
		</h4>
	</div>

	<div class="mdl-cell mdl-cell--6-col">
		<h4 class="mdl-typography--text-right">
			<button type="button" id="OP_btnVolver" class="mdl-button mdl-js-button mdl-button--primary"><i
					class="material-icons">arrow_back</i> Volver</button>
			{{ rsEmpresaEntornoTrabajo }}
		</h4>
	</div>

	<div
		class="mdl-cell mdl-cell--4-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
		<div class="mdl-grid mdl-grid--no-margin_ext">

			<div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<span>Cuenta de débito:</span>
			</div>

			<div
				class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-typography--text-right">
				<input type="hidden" name="OP_iptIdCuentaBancaria" id="OP_iptIdCuentaBancaria" type="text">
				<button class="mdl-button mdl-js-button mdl-button--icon mdl-button--colored" id="OP_btnBuscarCuenta"><i
						class="material-icons">search</i></button>
				<button class="mdl-button mdl-js-button mdl-button--icon mdl-button--colored"
					id="OP_btnAgregarCuenta"><i class="material-icons">add</i></button>
			</div>

			<div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone"
				id="OP_contentCuentaDebito"></div>

		</div>
	</div>

	<div
		class="mdl-cell mdl-cell--4-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-shadow--2dp">
		<div class="mdl-grid mdl-grid--no-margin_ext">

			<input type="hidden" class="mdl-textfield__input" name="OP_iptIdEmpresaOrdenPago"
				id="OP_iptIdEmpresaOrdenPago" type="text" value="{{ idEmpresaEntornoTrabajo }}">
			<input type="hidden" class="mdl-textfield__input" name="OP_iptIdPeriodoOrdenPago"
				id="OP_iptIdPeriodoOrdenPago" type="text" value="{{ rsPeriodoActual['prd_id'] }}">

			<div class="mdl-cell mdl-cell--4-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
					<select class="mdl-textfield__input" name="OP_iptLocalidadOrdenPago" id="OP_iptLocalidadOrdenPago">
						<option value="0">Seleccione...</option>
						{% for item in rsLocalidad %}
						<option value="{{ item['loc_id'] }}">{{ item['loc_nombre'] }}</option>
						{% endfor %}
					</select>
					<label class="mdl-textfield__label" for="OP_iptLocalidadOrdenPago">Localidad</label>
					<span class="mdl-textfield__error">Seleccione una opción</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--4-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
					<select class="mdl-textfield__input" name="OP_iptSemanaOrdenPago" id="OP_iptSemanaOrdenPago">
						<option value="0">Seleccione...</option>
						{% for itemPeriodoSemana in rsPeriodoSemanaPosteriores %}
						<option value="{{ itemPeriodoSemana['pdi_id'] }}">Semana {{ itemPeriodoSemana['pdi_numero'] }}
							({{ itemPeriodoSemana['pdi_fecha_inicio_format'] }} -
							{{ itemPeriodoSemana['pdi_fecha_fin_format'] }})</option>
						{% endfor %}
					</select>
					<label class="mdl-textfield__label" for="OP_iptSemanaOrdenPago">Semana Orden</label>
					<span class="mdl-textfield__error">Seleccione una opción</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--4-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
					<select class="mdl-textfield__input" name="OP_iptTipoPago" id="OP_iptTipoPago">
						<option value="0">Seleccione...</option>
						{% for item in rsPrpTipoPago %}
						<option value="{{ item['ptp_id'] }}">{{ item['ptp_nombre'] }}</option>
						{% endfor %}
					</select>
					<label class="mdl-textfield__label" for="OP_iptTipoPago">Tipo Pago</label>
					<span class="mdl-textfield__error">Seleccione una opción</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--4-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
					<select class="mdl-textfield__input" name="OP_iptFormaPago" id="OP_iptFormaPago">
						<option value="0">Seleccione...</option>
						{% for item in rsPrpFormaPago %}
						<option value="{{ item['pfp_id'] }}">{{ item['pfp_nombre'] }}</option>
						{% endfor %}
					</select>
					<label class="mdl-textfield__label" for="OP_iptFormaPago">Forma Pago</label>
					<span class="mdl-textfield__error">Seleccione una opción</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--4-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
					<select class="mdl-textfield__input" name="OP_iptIdEntidadFinanciera" id="OP_iptIdEntidadFinanciera"
						title="Se selecciona automáticamente al escoger una cuenta de débito">
						<option value="0">Seleccione...</option>
						{% for item in rsEntidadFinanciera %}
						<option disabled value="{{ item['efi_id'] }}">{{ item['efi_nombre_comercial'] }}</option>
						{% endfor %}
					</select>
					<label class="mdl-textfield__label" for="OP_iptIdEntidadFinanciera">Entidad Financiera</label>
					<span class="mdl-textfield__error">Seleccione una opción</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--4-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
					<select class="mdl-textfield__input" name="OP_iptIdTipoMoneda" id="OP_iptIdTipoMoneda"
						title="Se selecciona automáticamente al escoger una cuenta de débito">
						<option value="0">Seleccione...</option>
						{% for item in rsFctTipoMoneda %}
						<option disabled value="{{ item['tim_id'] }}">{{ item['tim_descripcion'] }}</option>
						{% endfor %}
					</select>
					<label class="mdl-textfield__label" for="OP_iptIdTipoMoneda">Tipo Moneda</label>
					<span class="mdl-textfield__error">Seleccione una opción</span>
				</div>
			</div>

		</div>
	</div>

	<div
		class="mdl-cell mdl-cell--4-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
		<div class="mdl-grid mdl-grid--no-margin_ext">

			<div class="mdl-cell mdl-cell--4-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
					<select class="mdl-textfield__input" name="OP_iptTipoProceso" id="OP_iptTipoProceso" disabled>
						<option value="0">Seleccione...</option>
						{% for item in rsPrpTipoProceso %}
						<option value="{{ item['tip_id'] }}">{{ item['tip_abreviacion'] }} - {{ item['tip_nombre'] }}
						</option>
						{% endfor %}
					</select>
					<label class="mdl-textfield__label" for="OP_iptTipoProceso">Tipo de proceso</label>
					<span class="mdl-textfield__error">Seleccione una opción</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--4-col" style="padding: 0; margin: 0;">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label" style="padding:0;">
					<input class="" name="OP_iptFechaProceso" id="OP_iptFechaProceso" type="text"
						disabled>
					<span class="mdl-textfield__error">Ingrese la fecha</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--4-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
					<select class="mdl-textfield__input" name="OP_iptHoraProceso" id="OP_iptHoraProceso" disabled>
						<option value="A">Seleccione...</option>
						<option value="B">B / 11:00 a.m.</option>
						<option value="C">C / 03:00 P.m.</option>
						<option value="D">D / 07:00 P.m.</option>
					</select>
					<label class="mdl-textfield__label" for="OP_iptHoraProceso">Hora de proceso</label>
					<span class="mdl-textfield__error">Seleccione una opción</span>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--12-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
					<textarea class="mdl-textfield__input" type="text" rows="1" name="OP_iptComentario"
						id="OP_iptComentario"></textarea>
					<label class="mdl-textfield__label" for="OP_iptComentario">Comentario (opcional)</label>
					<span class="mdl-textfield__error">Ingrese la descripción</span>
				</div>
			</div>

		</div>
	</div>

	<div
		class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-shadow--2dp">
		<div class="mdl-grid mdl-grid--no-spacing">
			<div class="mdl-cell mdl-cell--12-col">
				<div id="gridPagosOrdenPago" class="k-grid-resizable-_ext"></div>
			</div>
		</div>
	</div>

</form>

<style>
	.por_ingresar {
		background-color: #b3d4fc;
	}

	.por_aprobar {
		background-color: #1F618D;
	}

	.por_aprobar_adm {
		background-color: #558CE5;
	}

	.por_verificar {
		background-color: #B7950B;
	}

	.por_programar {
		background-color: #9B59B6;
	}

	.por_regularizar {
		background-color: #2ECC71;
	}
</style>

<script type="text/x-kendo-template" id="tplTools">

	<div class="ui stackable grid container" style="width:100%;">
		<div class="six wide tablet five wide computer column">
			<button type="button" id="OP_btnAgregarPagos" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i class="material-icons">add</i> Agregar Pago</button>
		</div>
		<div class="six wide tablet five wide computer center aligned column">
			<span style="color: darkblue;">
  				TIPO CUENTA: CC(CUENTA CORRIENTE) / CA(CUENTA AHORROS) / CM(CUENTA MAESTRA) / CR(CUENTA RECAUDADORA)
  			</span>
		</div>
		<div class="six wide tablet six wide computer right aligned column">
			<button type="submit" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i class="material-icons">save</i> Guardar Orden Pago</button>
		</div>
	</div>
</script>

<script type="text/javascript" charset="utf-8">
	kendo.culture("es-PE");

	var dataSourceListadoPagosOrdenPago = new kendo.data.DataSource({
		transport: {
			read: {
				url: "/programacion/wsg/procesos-registro-orden-pago/lista-pagos-orden-pago-prepare/",
				dataType: "jsonp",
				type: 'post'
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
				id: "id_pago",
				fields: {
					id_or_pago: {type: "string", editable: false},
					f_vencimiento: {type: "date", editable: false},
					semana: {type: "enums", editable: false},
					nombre_proveedor: {type: "string", editable: false},
					codigo_proveedor: {type: "string", editable: false},
					serie_documento: {type: "string", editable: false},
					numero_documento: {type: "string", editable: false},					
					tipo_pago: {type: "string", editable: false},
					forma_pago: {type: "string", editable: false},
					tipo_moneda: {type: "string", editable: false},
					banco: {type: "string", editable: false},
					area: {type: "string", editable: false},
					localidad: {type: "string", editable: false},
					es_adelanto: {type: "string", editable: false},
					importe: {type: "enums", editable: false},
					//f_registro: {type: "date", editable: false},
					//h_registro: {type: "date", editable: false}
				}
			}
		}
	});

	var grid = $("#gridPagosOrdenPago").kendoGrid({
		toolbar: kendo.template($("#tplTools").html()),
		dataSource: dataSourceListadoPagosOrdenPago,
		height: 200,
		sortable: false,
		pageable: {
			refresh: true,
			buttonCount: 5
		},
		columns: [
			{ field: "", width: "45px", template: "#= tool #", sortable: false },
			//{ field: "id_pago", title: 'Id', width: '50px', filterable: false},
			{ field: "tipo_documento", title: 'Tipo Doc.', width: '105px', filterable: false },
			{ field: "id_or_pago", title: 'O. Pago', width: '80px', filterable: false },
			//{ field: "fondo_codigo", title: 'Fondo', width: '120px', filterable: false},
			{ field: "f_vencimiento", title: 'Vencimiento', width: '110px', format:"{0:dd/MM/yyyy}", filterable: false},
			{ field: "semana", title: 'S.', width: '60px', filterable: false },
			{ field: "nombre_proveedor", title: 'Nombre Remitente', width: '180px', filterable: false },
			{ field: "codigo_proveedor", title: 'RUC/DNI', width: '130px', filterable: false },
			{ field: "serie_documento", title: 'Serie', width: '70px', filterable: false },
			{ field: "numero_documento", title: 'Número', width: '95px', filterable: false },
			{ field: "numero_cuota", title: 'Cuota', width: '65px', filterable: false },
			{ field: "tipo_pago", title: 'T.P.', width: '90px', filterable: false },
			{ field: "forma_pago", title: 'F.P.', width: '125px', filterable: false },
			//{ field: "tipo_moneda", title: 'Moneda', width: '90px', filterable: false/*{ ui: monedaFiltro }*/ },
			{ field: "importe", title: 'Importe', width: '110px', filterable: false },
			{ field: "banco", title: 'Banco', width: '75px', filterable: false /*{ ui: bancoFiltro }*/ },
			{ field: "tipo_cuenta", title: 'T.C.', width: '60px', filterable: false },
			{ field: "area", title: 'Área', width: '120px', filterable: false },
			{ field: "localidad", title: 'Localidad', width: '120px', filterable: false },
			//{ field: "f_registro", title: 'F. Registro', width: '120px', format: "{0:dd/MM/yyyy}", filterable: false}
			//{ field: "h_registro", title: 'H. Registro',width:'100px', format:"{0:t}", filterable: false}
		],
		dataBound: function() {
			UpdateMDL();

			$('.OP_linkQuitarPago').click(function(e) {
				e.preventDefault();
				var _idPago = $(this).data('idpago');

				MainDialog({
					tipo: 'confirm',
					titulo: 'Precaución!',
					contenido: 'Esta por quitar el pago. ¿Desea continuar?',
					idDialog: '#BP_DialogConfirm',
					botones: {
						aceptar: {
							idAceptar: '#BP_btnDialogConfirmar',
							visible: true,
							click: function() {
								$.ajax({
									method: 'POST',
									url: '/programacion/wsg/procesos-registro-orden-pago/quitar-pago-orden-pago',
									data: {idPago: _idPago}
								}).done(function(jsn) {
									dataSourceListadoPagosOrdenPago.read();
								});
							}
						},
						cancelar: {
							idCancelar: '#BP_btnDialogCancelar'
						}
					}
				});
			});

			$('.OP_linkVistaItemOrdenPago').click(function(e) {
				e.preventDefault();

				var _idProgramacionItem = $(this).data('idpago');

				MainDialog({
					tipo: 'prompt',
					titulo: 'Resumen de pago',
					tipoContenido: 'ajax',
					idDialog: '#BP_DialogPromptXlarge',
					contenido: {
						url: '/programacion/wsg/procesos-listado-programacion-detalle/ver-programacion-item',
						datos: {idProgramacionItem: _idProgramacionItem},
						success: function() {
							UpdateMDL();
						}
					},
					botones: {
						aceptar: {
							idAceptar: '#BP_btnDialogPromptXlargeActualizar',
							visible: false
						},
						cancelar: {
							idCancelar: '#BP_btnDialogPromptXlargeCancelar',
							texto: 'Cerrar'
						}
					}
				});
			});

		}
	}).data("kendoGrid");

	var startPage = function() {

		$('#OP_frmRegistroOrdenPago').ajaxForm({
			dataType: 'json',
			success: function(data) {
				if (data.status == 1) {
					if (data.error.OP_iptSemanaOrdenPago !== undefined && data.error
						.OP_iptSemanaOrdenPago != '') {
						SetErrMDL('#OP_iptSemanaOrdenPago', false);
					}
					if (data.error.OP_iptLocalidadOrdenPago !== undefined && data.error
						.OP_iptLocalidadOrdenPago != '') {
						SetErrMDL('#OP_iptLocalidadOrdenPago', false);
					}
					if (data.error.OP_iptTipoPago !== undefined && data.error.OP_iptTipoPago != '') {
						SetErrMDL('#OP_iptTipoPago', false);
					}
					if (data.error.OP_iptFormaPago !== undefined && data.error.OP_iptFormaPago != '') {
						SetErrMDL('#OP_iptFormaPago', false);
					}

					if (data.error.OP_iptIdEntidadFinanciera !== undefined && data.error
						.OP_iptIdEntidadFinanciera != '') {
						SetErrMDL('#OP_iptIdEntidadFinanciera', false);
					} else {
						ClsErrMDL('#OP_iptIdEntidadFinanciera', false);

						if (data.error.OP_iptTipoProceso !== undefined && data.error.OP_iptTipoProceso !=
							'') {
							SetErrMDL('#OP_iptTipoProceso', false);
						}
						if (data.error.OP_iptHoraProceso !== undefined && data.error.OP_iptHoraProceso !=
							'') {
							SetErrMDL('#OP_iptHoraProceso', false);
						}
						if (data.error.OP_iptFechaProceso !== undefined && data.error.OP_iptFechaProceso !=
							'') {
							SetErrMDL('#OP_iptFechaProceso', false);
						}
					}

					if (data.error.OP_iptIdTipoMoneda !== undefined && data.error.OP_iptIdTipoMoneda !=
						'') {
						SetErrMDL('#OP_iptIdTipoMoneda', false);
					} else {
						ClsErrMDL('#OP_iptIdTipoMoneda', false);
					}
				}
				if (data.status == 2) {
					location.href = '/#programacion/listado-ordenes-pago';
				}
			}
		});

		$('#OP_iptTipoProceso').change(function() {

			var _idTipoProceso = $(this).val();

			if (_idTipoProceso == 1) // Si es Inmediato
			{
				RtrMDL('#OP_iptHoraProceso');
				RtrMDL('#OP_iptFechaProceso');

				SetDsblMDL('#OP_iptHoraProceso', false);
				SetDsblMDL('#OP_iptFechaProceso', false);
				_OP_iptFechaProceso.enable(false);
			} else if (_idTipoProceso == 2) // Si es hora
			{
				RtrMDL('#OP_iptHoraProceso');
				RtrMDL('#OP_iptFechaProceso');

				ClsDsblMDL('#OP_iptHoraProceso', false);
				SetDsblMDL('#OP_iptFechaProceso', false);
				_OP_iptFechaProceso.enable(false);
			} else if (_idTipoProceso == 3) // Si es fecha
			{
				RtrMDL('#OP_iptHoraProceso');
				RtrMDL('#OP_iptFechaProceso');

				SetDsblMDL('#OP_iptHoraProceso', false);
				ClsDsblMDL('#OP_iptFechaProceso', false);
				_OP_iptFechaProceso.enable(true);
			} else // Si es seleccione
			{
				RtrMDL('#OP_iptHoraProceso');
				RtrMDL('#OP_iptFechaProceso');

				SetDsblMDL('#OP_iptHoraProceso', false);
				SetDsblMDL('#OP_iptFechaProceso', false);
				_OP_iptFechaProceso.enable(false);
			}
		});

		$('#OP_iptFechaProceso').kendoDatePicker({
			culture: "es-PE",
			format: "dd/MM/yyyy",
			timeFormat: "HH:mm",
			label: {
                content: "Fecha Proceso",
                floating: true
            },
			change: function() {
				SetKdDtMDL('#OP_iptFechaProceso');
				ClsErrMDL('#OP_iptFechaProceso');
			},
			open: function(e) {
				ClsErrMDL('#OP_iptFechaProceso', true, true);
			}
		});

		var _OP_iptFechaProceso = $("#OP_iptFechaProceso").data("kendoDatePicker");

		$('#OP_btnAgregarPagos').click(function(e) {
			e.preventDefault();

			MainDialog({
				tipo: 'prompt',
				titulo: 'Lista de pagos pendientes',
				tipoContenido: 'ajax',
				idDialog: '#BP_DialogPromptXlarge',
				contenido: {
					url: '/programacion/wsg/procesos-registro-orden-pago/listado-pagos-registrados/',
					data: {},
					frmAjx: {
						idFrm: '#OP_frmAgregarPagosOrdenPago',
						success: function(data) {
							if (data.status == 1) {
								/*
								if(data.error.OA_iptCantidadEdit !== undefined && data.error.OA_iptCantidadEdit != '')
								{
									SetErrMDL('#OA_iptCantidadEdit', false);
								}
								*/
								console.log('hola');
							} else if (data.status == 2) {
								dataSourceListadoPagosOrdenPago.read();
							}
						}
					},
					success: function() {
						UpdateMDL();
						
						$("#BP_DialogPromptXlarge").css('width', '100%');

						var dataSourceListaPagos = new kendo.data.DataSource({
							transport: {
								read: {
									url: "/programacion/wsg/procesos-registro-orden-pago/lista-pagos-pendientes/",
									dataType: "jsonp",
									type: 'post'
								},
								parameterMap: function(options) {
									var object = {};
									object.params = JSON.stringify($.makeArray(
										options));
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
									id: "id_pago",
									fields: {
										id_or_pago: {type: "string", editable: false},
										f_vencimiento: {type: "date", editable: false},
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
										//f_registro: {type: "date", editable: false},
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

						var gridPagos = $("#gridListadoPagosParaOrdenPago").kendoGrid({
							dataSource: dataSourceListaPagos,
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
							resizable: true,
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
							persistSelection: true,
							change: onChange,
							columns: [
								
								{ title: '', width: "50px",selectable: true},
								{
									field: "tipo_documento",
									title: 'Tipo Doc.',
									width: '105px',
									filterable: false
								},
								{
									field: "id_or_pago",
									title: 'O. Pago',
									width: '80px',
									filterable: false
								},
								{ field: "f_vencimiento", title: 'Vencimiento', width: '110px', format:"{0:dd/MM/yyyy}", filterable: false},
								{
									field: "semana",
									title: 'S.',
									width: '60px',
									filterable: true
								},
								{
									field: "nombre_proveedor",
									title: 'Nombre Remitente',
									width: '180px',
									filterable: true
								},
								{
									field: "codigo_proveedor",
									title: 'RUC/DNI',
									width: '130px',
									filterable: true
								},
								{
									field: "serie_documento",
									title: 'Serie',
									width: '70px',
									filterable: false
								},
								{
									field: "numero_documento",
									title: 'Número',
									width: '95px',
									filterable: false
								},
								{
									field: "numero_cuota",
									title: 'Cuota',
									width: '65px',
									filterable: false
								},
								{
									field: "tipo_pago",
									title: 'T.P.',
									width: '90px',
									filterable: { ui: tipoPagoFiltro }
								},
								{
									field: "forma_pago",
									title: 'F.P.',
									width: '125px',
									filterable: { ui: formaPagoFiltro }
								},
								//{ field: "tipo_moneda", title: 'Moneda', width: '90px', filterable: false/*{ ui: monedaFiltro }*/ },
								{
									field: "importe",
									title: 'Importe',
									width: '110px',
									filterable: false
								},
								{
									field: "importe_nc",
									title: 'NC',
									width: '100px',
									template: "#= importe_nc #",
									filterable: false
								},
								{
									field: "banco",
									title: 'Banco',
									width: '200px',
									template: "#= tpl_banco #",
									filterable: false /*{ ui: bancoFiltro }*/
								},
								{
									field: "tipo_cuenta",
									title: 'T.C.',
									width: '60px',
									filterable: false
								},
								{
									field: "area",
									title: 'Área',
									width: '120px',
									filterable: true
								},
								{
									field: "localidad",
									title: 'Localidad',
									width: '120px',
									filterable: { ui: localidadFiltro }
								}
							],
							dataBound: function(e) {
								UpdateMDL();

								$("[aria-label='Select all rows']").attr('disabled',
									'disabled');

								var dataView = this.dataSource.view();

								for (var i = 0; i < dataView.length; i++) {
									var uid = dataView[i].uid;
									
									if (dataView[i].banco == '- - -') {
									

										$("#gridListadoPagosParaOrdenPago tbody").find(
												"tr[data-uid=" + uid + "]")
											.removeClass("k-state-selected");
										$("#gridListadoPagosParaOrdenPago tbody").find(
											"tr[data-uid=" + uid + "]").addClass(
											"k-state-disabled");
										$("#gridListadoPagosParaOrdenPago tbody").find(
												"tr[data-uid=" + uid + "] .k-checkbox")
											.attr('disabled', 'disabled');
									}
									//-----------------------------------------------------------------------------------------------------------------------------
									if(dataView[i].doc_bloqueo == 1){
										
										var check =	$("#gridListadoPagosParaOrdenPago tbody").find("tr[data-uid=" + uid + "] .k-checkbox");
										//var label = $("#gridListadoPagosParaOrdenPago tbody").find("tr[data-uid=" + uid + "] .k-checkbox-label");
										
										check[0].remove();
										//label[0].remove();
										
										var block = $("#gridListadoPagosParaOrdenPago tbody").find("tr[data-uid=" + uid + "] td" );
										
										block[0].innerHTML = "<i class='material-icons'>lock_outline</i> ";
										
									}
									//-----------------------------------------------------------------------------------------------------------------------------
								}

								$('.ROP_btnEditarCuenta').click(function(e) {
									e.preventDefault();
									var _idDocumento = $(this).data('id');

									MainDialog({
										tipo: 'prompt',
										titulo: 'Editar banco asignado',
										tipoContenido: 'ajax',
										idDialog: '#BP_DialogPromptMediumDos',
										contenido: {
											url: '/documentos/wsg/procesos-datos-adicionales-documento/contenido-editar-banco-asignado/',
											datos: {
												idDocumento: _idDocumento
											},
											frmAjx: {
												idFrm: '#OP_frmEditarBancoAsignado',
												success: function(
													data) {}
											},
											success: function() {
												UpdateMDL();
											}
										},
										botones: {
											aceptar: {
												idAceptar: '#BP_btnDialogPromptMediumDosActualizar',
												visible: false,
											},
											cancelar: {
												idCancelar: '#BP_btnDialogPromptMediumDosCancelar',
												click: function() {
													dataSourceListaPagos
														.read();
												}
											}
										}
									});

								});

							}
						}).data("kendoGrid");
					}
				},
				botones: {
					aceptar: {
						idAceptar: '#BP_btnDialogPromptXlargeActualizar',
						visible: true,
						texto: 'Agregar',
						click: function() {
							console.log('click en agregar');
						}
					},
					cancelar: {
						idCancelar: '#BP_btnDialogPromptXlargeCancelar'
					}
				}
			});

		});

		function onChange(arg) {
			$('#OP_iptIdsPagos').val(this.selectedKeyNames().join(","));
		}

		function bancoFiltro(element) {
			element.kendoDropDownList({
				dataSource: {
					transport: {
						read: {
							dataType: "json",
							url: "/programacion/wsg/procesos-listado-programacion-detalle/json-bancos/"
						}
					}
				},
				dataTextField: "name",
				dataValueField: "id",
				optionLabel: "-- Seleccione --"
			});
		}

		function localidadFiltro(element) {
			element.kendoDropDownList({
				dataSource: {
					transport: {
						read: {
							dataType: "json",
							url: "/programacion/wsg/procesos-registro-orden-pago/json-localidades/"
						}
					}
				},
				dataTextField: "name",
				dataValueField: "id",
				optionLabel: "-- Seleccione --"
			});
		}

		function tipoPagoFiltro(element) {
			element.kendoDropDownList({
				dataSource: {
					transport: {
						read: {
							dataType: "json",
							url: "/programacion/wsg/procesos-registro-orden-pago/json-tipos-pago/"
						}
					}
				},
				dataTextField: "name",
				dataValueField: "id",
				optionLabel: "-- Seleccione --"
			});
		}

		function formaPagoFiltro(element) {
			element.kendoDropDownList({
				dataSource: {
					transport: {
						read: {
							dataType: "json",
							url: "/programacion/wsg/procesos-registro-orden-pago/json-formas-pago/"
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
				dataSource: {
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

		$('#OP_btnVolver').click(function(e) {
			e.preventDefault();
			location.href = '/#programacion/listado-ordenes-pago';
		});

		var _idEmpresa = '{{ idEmpresaEntornoTrabajo }}';
		var _fechaProcesoFormat = '{{ fechaProcesoFormat }}';

		$('#OP_btnBuscarCuenta').click(function(e) {
			e.preventDefault();

			MainDialog({
				tipo: 'prompt',
				titulo: 'Buscar cuenta de débito bancaria',
				tipoContenido: 'ajax',
				idDialog: '#BP_DialogPromptMedium',
				contenido: {
					url: '/programacion/wsg/procesos-registro-orden-pago/contenido-buscar-cuenta-bancaria/',
					datos: {idEmpresa: _idEmpresa},
					success: function() {
						UpdateMDL();

						$('.OP_btnAdicionarCuenta').click(function(e) {
							e.preventDefault();

							var _idCuenta = $(this).data('idcuenta');
							var _idTipoMoneda = $(this).data('idtipomoneda');
							var _idEntidadFinanciera = $(this).data('identidadfinanciera');

							SetValMDL('#OP_iptIdCuentaBancaria', _idCuenta);
							SetValMDL('#OP_iptIdTipoMoneda', _idTipoMoneda);
							SetValMDL('#OP_iptIdEntidadFinanciera', _idEntidadFinanciera);

							if (_idEntidadFinanciera == 2) // Si es BCP
							{
								// Resetear valores
								RtrMDL('#OP_iptTipoProceso');
								RtrMDL('#OP_iptFechaProceso');
								RtrMDL('#OP_iptHoraProceso');

								// Asignar valores
								SetValMDL('#OP_iptTipoProceso', 3); // Fecha
								SetValMDL('#OP_iptFechaProceso', _fechaProcesoFormat,
									true);

								// Desactivar propiedad "Disabled"
								ClsDsblMDL('#OP_iptTipoProceso', false);
								ClsDsblMDL('#OP_iptFechaProceso', false);
								_OP_iptFechaProceso.enable(true);

								// Activar propiedad "Disabled" para el combo box OP_iptHoraProceso
								SetDsblMDL('#OP_iptHoraProceso', false);

								// Activar propiedad "Disabled" para opciones del combo box
								$('#OP_iptTipoProceso option[value="' + 1 + '"]').attr(
									"disabled", true); // Inmediato
								$('#OP_iptTipoProceso option[value="' + 2 + '"]').attr(
									"disabled", true); // Hora
							} else if (_idEntidadFinanciera == 5) // Si es BBVA
							{
								RtrMDL('#OP_iptTipoProceso');
								RtrMDL('#OP_iptFechaProceso');
								RtrMDL('#OP_iptHoraProceso');

								ClsDsblMDL('#OP_iptTipoProceso', false);
								SetDsblMDL('#OP_iptFechaProceso', false);
								_OP_iptFechaProceso.enable(false);

								// Desactivar propiedad "Disabled" para opciones del combo box
								$('#OP_iptTipoProceso option[value="' + 1 + '"]').attr(
									"disabled", false); // Inmediato
								$('#OP_iptTipoProceso option[value="' + 2 + '"]').attr(
									"disabled", false); // Hora
							} else if (_idEntidadFinanciera == 7) // Si es Interbank
							{
								RtrMDL('#OP_iptTipoProceso');
								RtrMDL('#OP_iptFechaProceso');
								RtrMDL('#OP_iptHoraProceso');

								SetDsblMDL('#OP_iptTipoProceso', false);
								SetDsblMDL('#OP_iptFechaProceso', false);
								SetDsblMDL('#OP_iptHoraProceso', false);
								_OP_iptFechaProceso.enable(false);
							} else if (_idEntidadFinanciera == 9) // Si es Scotiabank
							{
								RtrMDL('#OP_iptTipoProceso');
								RtrMDL('#OP_iptFechaProceso');
								RtrMDL('#OP_iptHoraProceso');

								SetDsblMDL('#OP_iptTipoProceso', false);
								SetDsblMDL('#OP_iptFechaProceso', false);
								SetDsblMDL('#OP_iptHoraProceso', false);
								_OP_iptFechaProceso.enable(false);
							} else // Si es seleccione
							{
								console.log('error');
							}

							$('#OP_contentCuentaDebito').load('/programacion/wsg/procesos-registro-orden-pago/listado-cuenta-bancaria-asignada',{idCuenta: _idCuenta});
							AJS.dialog2("#BP_DialogPromptMedium").hide();
						});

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

		$('#OP_btnAgregarCuenta').click(function(e) {
			e.preventDefault();

			MainDialog({
				tipo: 'prompt',
				titulo: 'Agregar cuenta de débito bancaria',
				tipoContenido: 'ajax',
				idDialog: '#BP_DialogPromptMedium',
				contenido: {
					url: '/programacion/wsg/procesos-registro-orden-pago/contenido-agregar-cuenta-bancaria/',
					data: {idEmpresa: _idEmpresa},
					frmAjx: {
						idFrm: '#OP_frmAgregarCuentaBancaria',
						success: function(data) {
							if (data.status == 1) {
								if (data.error.OP_iptLocalidad !== undefined && data.error
									.OP_iptLocalidad != '') {
									SetErrMDL('#OP_iptLocalidad', false);
								}
								if (data.error.OP_iptEntidadFinanciera !== undefined && data.error
									.OP_iptEntidadFinanciera != '') {
									SetErrMDL('#OP_iptEntidadFinanciera', false);
								}
								if (data.error.OP_iptTipoCuenta !== undefined && data.error
									.OP_iptTipoCuenta != '') {
									SetErrMDL('#OP_iptTipoCuenta', false);
								}
								if (data.error.OP_iptTipoMoneda !== undefined && data.error
									.OP_iptTipoMoneda != '') {
									SetErrMDL('#OP_iptTipoMoneda', false);
								}
								if (data.error.OP_iptNumeroCuenta !== undefined && data.error
									.OP_iptNumeroCuenta != '') {
									SetErrMDL('#OP_iptNumeroCuenta', false);
								}
							} else if (data.status == 2) {
								// dataSourceDetallePedido.read();
							}
						}
					},
					success: function() {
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