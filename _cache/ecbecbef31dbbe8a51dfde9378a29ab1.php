<div class="mdl-grid mdl-grid--no-spacing">
	<div class="mdl-cell mdl-cell--12-col">
		<div class="mdl-cell mdl-cell--12-col">
			<h4>Listado órdenes de pago</h4>
		</div>
	</div>

	<div
		class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-shadow--2dp">
		<div class="mdl-grid">
			<div class="mdl-cell mdl-cell--12-col">
				<div id="gridListadoOrdenesPago" class="k-grid-resizable-_ext"></div>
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
		<button type="button" id="OP_btnNuevaOrdenPago" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"><i class="material-icons">add</i> Nueva Orden de Pago</button>  
  	</div>
	<div class="toolbar" style="float:right;">
		<label class="category-label" for="tipoLista">LISTAR POR:</label>
		<select id="tipoLista">
<option value="1"<?php if ($listaTipo == 1) { ?> selected="selected"<?php } ?>>Cabecera</option>
<option value="2"<?php if ($listaTipo == 2) { ?> selected="selected"<?php } ?>>Detalle</option>
		</select>
	</div>
</script>

<script type="text/javascript" charset="utf-8">
	kendo.culture("es-PE");

	var mainDataSourceListadoOrdenesPago = new kendo.data.DataSource({
		transport: {
			read: {
				url: "/programacion/wsg/procesos-listado-ordenes-pago/listado-ordenes-pago/",
				dataType: "jsonp",
				type: "post"
			},
			parameterMap: function(options) {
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
					id_ordenpago: {type: "enums", editable: false},
					pop_codigo: {type: "string", editable: false},
					estado: {type: "enums", editable: false},
					codigo: {type: "string", editable: false},
					periodo: {type: "enums", editable: false},
					semana: {type: "enums", editable: false},
					localidad: {type: "enums", editable: false},
					tipo_pago: {type: "enums", editable: false},
					entidad_financiera: {type: "enums", editable: false},
					numero_pagos: {type: "enums", editable: false},
					importe_sumado: {type: "enums", editable: false},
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

	var grid = $("#gridListadoOrdenesPago").kendoGrid({
		toolbar: kendo.template($("#tplTools").html()),
		dataSource: mainDataSourceListadoOrdenesPago,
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
		scrollable: true,
		pageable: {
			refresh: true,
			buttonCount: 5,
			messages: {
				display: "Listando {0}-{1} de {2} registros"
			}
		},
		autoBind: true,
		detailInit: listadoOrdenPagoDetalle,
		columns: [
			{ field: "", width: "100px", template: "#= tool #", sortable: false },
			{ field: "id_ordenpago", title: '#', width: '150px', filterable: false },
			{ field: "estado", title: 'Estado', width:'150px', template: "#= tpl_estado #", filterable: {ui: estadoFiltro}},
			{ field: "codigo", title: 'Código', width: '150px', filterable: true },
			{ field: "periodo", title: 'Año', width: '150px', filterable: true },
			{ field: "semana", title: 'Sem.', width: '150px', filterable: true },
			//{ field: "empresa", title: 'Empresa',width:'70px', filterable: false},
			{ field: "localidad", title: 'Localidad', width: '150px', filterable: false },
			{ field: "tipo_pago", title: 'T. Pago', width: '150px', filterable: true },
			{ field: "forma_pago", title: 'F. Pago', width: '150px', filterable: true },
			{ field: "entidad_financiera", title: 'Banco',width:'150px', filterable: {ui: bancoFiltro}},
			//{ field: "moneda", title: 'Moneda',width:'60px', filterable: false},
			{ field: "numero_pagos", title: 'N. Pagos', width: '150px', filterable: false },
			{ field: "importe_sumado", title: 'Sumatoria', width: '150px', filterable: false },
			{ field: "f_registro", title: 'F. Registro',width:'150px', format:"{0:dd/MM/yyyy}", filterable: true},
			{ field: "h_registro", title: 'H. Registro',width:'150px', format:"{0:t}", filterable: false},
			{
				field: "",
				title: 'Constancia',
				width: "150px",
				template: "#= tpl_constancia #",
				sortable: false,
				filterable: false
			},
			{
				field: "",
				title: 'Voucher',
				width: "150px",
				template: "#= tpl_voucher #",
				sortable: false,
				filterable: false
			}
		],
		editable: false,
		dataBound: function(e) {
			UpdateMDL();

			var _listadoOrdenesPagoPendientes = JSON.parse('<?= $listadoOrdenesPagoPendientes ?>');
			var dataView = this.dataSource.view();

			for (var i = 0; i < dataView.length; i++) {
				for (o_estado in _listadoOrdenesPagoPendientes) {
					for (enumeracion in _listadoOrdenesPagoPendientes[o_estado]) {
						if (o_estado == 'ORDENES_PAGO_POR_INGRESAR') {
							if (dataView[i].id_ordenpago == _listadoOrdenesPagoPendientes[o_estado][
									enumeracion
								]) {
								var uid = dataView[i].uid;
								$("#gridListadoOrdenesPago tbody").find("tr[data-uid=" + uid + "]")
									.removeClass("k-alt");
								$("#gridListadoOrdenesPago tbody").find("tr[data-uid=" + uid + "]").addClass(
									"por_ingresar");
							}
						} else if (o_estado == 'ORDENES_PAGO_POR_APROBAR' || o_estado ==
							'ORDENES_PAGO_PENDIENTES_POR_APROBAR') {
							if (dataView[i].id_ordenpago == _listadoOrdenesPagoPendientes[o_estado][
									enumeracion
								]) {
								var uid = dataView[i].uid;
								$("#gridListadoOrdenesPago tbody").find("tr[data-uid=" + uid + "]")
									.removeClass("k-alt");
								$("#gridListadoOrdenesPago tbody").find("tr[data-uid=" + uid + "]").addClass(
									"por_aprobar");
							}
						}
					}
				}
			}

			$('.LO_linkIngresarOrdenPago').click(function(e) {
				e.preventDefault();

				var _idOrdenPago = $(this).data('idordenpago');

				MainDialog({
					tipo: 'confirm',
					titulo: 'Precaución!',
					contenido: 'Esta por ingresar la orden de pago. ¿Desea continuar?',
					idDialog: '#BP_DialogConfirm',
					botones: {
						aceptar: {
							idAceptar: '#BP_btnDialogConfirmar',
							visible: true,
							click: function() {
								$.ajax({
									method: 'POST',
									url: '/programacion/wsg/procesos-listado-ordenes-pago/ingresar-orden-pago',
									data: {idOrdenPago: _idOrdenPago}
								}).done(function(jsn) {
									mainDataSourceListadoOrdenesPago.read();
								});
							}
						},
						cancelar: {
							idCancelar: '#BP_btnDialogCancelar'
						}
					}
				});
			});

			$('.LO_linkAprobarOrdenPago').click(function(e) {
				e.preventDefault();

				var _idOrdenPago = $(this).data('idordenpago');

				MainDialog({
					tipo: 'confirm',
					titulo: 'Precaución!',
					contenido: 'Esta por aprobar la orden de pago. ¿Desea continuar?',
					idDialog: '#BP_DialogConfirm',
					botones: {
						aceptar: {
							idAceptar: '#BP_btnDialogConfirmar',
							visible: true,
							click: function() {
								$.ajax({
									method: 'POST',
									url: '/programacion/wsg/procesos-listado-ordenes-pago/aprobar-orden-pago',
									data: {idOrdenPago: _idOrdenPago}
								}).done(function(jsn) {
									mainDataSourceListadoOrdenesPago.read();
								});
							}
						},
						cancelar: {
							idCancelar: '#BP_btnDialogCancelar'
						}
					}
				});
			});

			$('.LO_linkDesaprobarOrdenPago').click(function(e) {
				e.preventDefault();

				var _idOrdenPago = $(this).data('idordenpago');

				MainDialog({
					tipo: 'prompt',
					titulo: 'Desaprobar orden de pago',
					tipoContenido: 'ajax',
					idDialog: '#BP_DialogPromptMedium',
					contenido: {
						url: '/programacion/wsg/procesos-listado-ordenes-pago/contenido-desaprobar-orden-pago',
						datos: {idOrdenPago: _idOrdenPago},
						frmAjx: {
							idFrm: '#LO_frmDesaprobarOrdenPago',
							success: function(data) {
								if (data.status == 1) {
									if (data.error.LO_motivo !== undefined && data.error
										.LO_motivo != '') {
										SetErrMDL('#LO_motivo', false);
									}
								} else if (data.status == 2) {
									mainDataSourceListadoOrdenesPago.read();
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

			$('.LO_linkGenerarTxtOrdenPago').click(function(e) {
				e.preventDefault();

				var _idOrdenPago = $(this).data('idordenpago');

				MainDialog({
					tipo: 'prompt',
					titulo: 'Generar archivo txt',
					tipoContenido: 'ajax',
					idDialog: '#BP_DialogPromptMedium',
					contenido: {
						url: '/programacion/wsg/procesos-listado-ordenes-pago/contenido-generar-txt-orden-pago',
						datos: {idOrdenPago: _idOrdenPago},
						success: function() {
							UpdateMDL();
						},
						frmAjx: {
							idFrm: '#LO_frmGenerarTxtOrdenPago'
						}
					},
					botones: {
						aceptar: {
							idAceptar: '#BP_btnDialogPromptMediumActualizar',
							texto: 'Actualizar',
							visible: false
						},
						cancelar: {
							idCancelar: '#BP_btnDialogPromptMediumCancelar',
							texto: 'Cerrar',
							click: function() {
								mainDataSourceListadoOrdenesPago.read();
							}
						}
					}
				});
			});

			$('.LO_linkEjecutarOrdenPago').click(function(e) {
				e.preventDefault();

				var _idOrdenPago = $(this).data('idordenpago');

				MainDialog({
					tipo: 'prompt',
					titulo: 'Ejecutar orden de pago',
					tipoContenido: 'ajax',
					idDialog: '#BP_DialogPromptSmall',
					contenido: {
						url: '/programacion/wsg/procesos-listado-ordenes-pago/contenido-ejecutar-orden-pago',
						datos: {idOrdenPago: _idOrdenPago},
						frmAjx: {
							idFrm: '#LO_frmEjecutarOrdenPago',
							success: function(data) {
								if (data.status == 1) {
									console.log('Error');
								} else if (data.status == 2) {
									mainDataSourceListadoOrdenesPago.read();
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

			$('.LO_linkPagarOrdenPago').click(function(e) {
				e.preventDefault();

				var _idOrdenPago = $(this).data('idordenpago');

				MainDialog({
					tipo: 'confirm',
					titulo: 'Precaución!',
					contenido: 'Esta por dar conformidad a la orden de pago. ¿Desea continuar?',
					idDialog: '#BP_DialogConfirm',
					botones: {
						aceptar: {
							idAceptar: '#BP_btnDialogConfirmar',
							visible: true,
							click: function() {
								$.ajax({
									method: 'POST',
									url: '/programacion/wsg/procesos-listado-ordenes-pago/pagar-orden-pago',
									data: {idOrdenPago: _idOrdenPago}
								}).done(function(jsn) {
									mainDataSourceListadoOrdenesPago.read();
								});
							}
						},
						cancelar: {
							idCancelar: '#BP_btnDialogCancelar'
						}
					}
				});
			});

			$('.LO_linkEliminarOrdenPago').click(function(e) {
				e.preventDefault();
				var _idOrdenPago = $(this).data('idordenpago');

				MainDialog({
					tipo: 'confirm',
					titulo: 'Advertencia!',
					contenido: '¿Desea eliminar la orden de pago?',
					idDialog: '#BP_DialogConfirm',
					botones: {
						aceptar: {
							idAceptar: '#BP_btnDialogConfirmar',
							visible: true,
							click: function() {
								$.ajax({
									method: 'POST',
									url: '/programacion/wsg/procesos-listado-ordenes-pago/eliminar-orden-pago',
									data: {idOrdenPago: _idOrdenPago}
								}).done(function(jsn) {
									mainDataSourceListadoOrdenesPago.read();
								});
							}
						},
						cancelar: {
							idCancelar: '#BP_btnDialogCancelar'
						}
					}
				});
			});

			$('.LO_linkEditarConstancia').click(function(e) {
				e.preventDefault();

				var _idArchivo = $(this).data('idarchivo');

				MainDialog({
					tipo: 'prompt',
					titulo: 'Editar voucher',
					tipoContenido: 'ajax',
					idDialog: '#BP_DialogPromptSmall',
					contenido: {
						url: '/programacion/wsg/procesos-listado-ordenes-pago/contenido-editar-constancia-pago',
						datos: {idArchivo: _idArchivo},
						frmAjx: {
							idFrm: '#LO_frmEditarConstanciaPago',
							success: function(data) {
								if (data.status == 1) {
									if (data.error.LO_iptIdVoucher !== undefined && data
										.error.LO_iptIdVoucher != '') {
										alert(data.error.LO_iptIdVoucher);
									}
								} else if (data.status == 2) {
									mainDataSourceListadoOrdenesPago.read();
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
							texto: 'Guardar cambios',
							visible: true
						},
						cancelar: {
							idCancelar: '#BP_btnDialogPromptSmallCancelar',
							texto: 'Cerrar'
						}
					}
				});
			});

			$('.LO_linkVerConstancia').click(function(e) {
				e.preventDefault();

				var _idArchivo = $(this).data('idarchivo');

				MainDialog({
					tipo: 'prompt',
					titulo: 'Ver constancia',
					tipoContenido: 'ajax',
					idDialog: '#BP_DialogPromptMedium',
					contenido: {
						url: '/programacion/wsg/procesos-ver-orden-pago/contenido-ver-constancia-pago/',
						datos: {idArchivo: _idArchivo},          
						success: function() {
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

			$('.LO_linkDescargarConstancia').click(function(e) {
				e.preventDefault();

				var _idOrdenPago = $(this).data('idordenpago');

				$.fileDownload('/programacion/wsg/procesos-listado-ordenes-pago/get-constancia-pago', {
					data:{idOrdenPago: _idOrdenPago},
					httpMethod: "POST"
				});
			});

			$('.LO_linkAdjuntarVoucher').click(function(e) {
				e.preventDefault();

				var _idOrdenPago = $(this).data('idordenpago');

				MainDialog({
					tipo: 'prompt',
					titulo: 'Agregar voucher',
					tipoContenido: 'ajax',
					idDialog: '#BP_DialogPromptSmall',
					contenido: {
						url: '/programacion/wsg/procesos-listado-ordenes-pago/contenido-agregar-voucher-orden-pago',
						datos: {idOrdenPago: _idOrdenPago},
						frmAjx: {
							idFrm: '#LO_frmAgregarVoucherOrdenPago',
							success: function(data) {
								if (data.status == 1) {
									if (data.error.LO_iptIdOrdenPago !== undefined && data
										.error.LO_iptIdOrdenPago != '') {
										alert(data.error.LO_iptIdOrdenPago);
									}
									if (data.error.LO_iptCodigoVoucher !== undefined &&
										data.error.LO_iptCodigoVoucher != '') {
										SetErrMDL('#LO_iptCodigoVoucher', false);
									}
									if (data.error.error_falta_archivo !== undefined &&
										data.error.error_falta_archivo != '') {
										alert(data.error.error_falta_archivo);
									}
								} else if (data.status == 2) {
									mainDataSourceListadoOrdenesPago.read();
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

			$('.LO_linkEditarVoucher').click(function(e) {
				e.preventDefault();

				var _idVoucher = $(this).data('idvoucher');

				MainDialog({
					tipo: 'prompt',
					titulo: 'Editar voucher',
					tipoContenido: 'ajax',
					idDialog: '#BP_DialogPromptSmall',
					contenido: {
						url: '/programacion/wsg/procesos-listado-ordenes-pago/contenido-editar-voucher-orden-pago',
						datos: {idVoucher: _idVoucher},
						frmAjx: {
							idFrm: '#LO_frmEditarVoucherOrdenPago',
							success: function(data) {
								if (data.status == 1) {
									if (data.error.LO_iptIdVoucher !== undefined && data
										.error.LO_iptIdVoucher != '') {
										alert(data.error.LO_iptIdVoucher);
									}
									if (data.error.LO_iptEditCodigoVoucher !== undefined &&
										data.error.LO_iptEditCodigoVoucher != '') {
										SetErrMDL('#LO_iptEditCodigoVoucher', false);
									}
								} else if (data.status == 2) {
									mainDataSourceListadoOrdenesPago.read();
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
							texto: 'Guardar cambios',
							visible: true
						},
						cancelar: {
							idCancelar: '#BP_btnDialogPromptSmallCancelar',
							texto: 'Cerrar'
						}
					}
				});
			});

			$('.LO_linkVerVoucher').click(function(e) {
				e.preventDefault();

				var _idVoucher = $(this).data('idvoucher');

				MainDialog({
					tipo: 'prompt',
					titulo: 'Ver voucher',
					tipoContenido: 'ajax',
					idDialog: '#BP_DialogPromptMedium',
					contenido: {
						url: '/programacion/wsg/procesos-listado-ordenes-pago/contenido-ver-voucher-orden-pago/',
						datos: {idVoucher: _idVoucher},          
						success: function() {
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

			$('.LO_linkDescargarVoucher').click(function(e) {
				e.preventDefault();

				var _idVoucher = $(this).data('idvoucher');

				$.fileDownload(
					'/programacion/wsg/procesos-listado-ordenes-pago/get-voucher-orden-pago', {
						data: {
							idVoucher: _idVoucher
						},
						httpMethod: "POST"
					}
				);
			});

			$('.LO_linkCambiarSemanaOrdenPago').click(function(e) {
				e.preventDefault();
				var _idordenpago = $(this).data('idordenpago');

				MainDialog({
					tipo: 'prompt',
					titulo: 'Cambiar semana',
					tipoContenido: 'ajax',
					idDialog: '#BP_DialogPromptSmall',
					contenido: {
						url: '/programacion/wsg/procesos-listado-ordenes-pago/contenido-cambiar-semana-orden-pago',
						datos: {
							idordenpago: _idordenpago,
						},
						frmAjx: {
							idFrm: '#LO_frmCambiarSemanaOrdenPago',
							success: function(data) {
								if (data.status == 1) {
									if (data.error.LO_iptPeriodoSemana !== undefined &&
										data
										.error.LO_iptPeriodoSemana != '') {
										SetErrMDL('#LO_iptPeriodoSemana', false);
									}
								} else if (data.status == 2) {
									mainDataSourceListadoOrdenesPago.read();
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
							texto: 'Aceptar',
							visible: true
						},
						cancelar: {
							idCancelar: '#BP_btnDialogPromptSmallCancelar',
							texto: 'Cerrar'
						}
					}
				});
			});
		}
	}).data("kendoGrid");

	function listadoOrdenPagoDetalle(e) {

		mainDataSourceListadoOrdenesPagoDetalle = new kendo.data.DataSource({
			transport: {
				read: {
					url: "/programacion/wsg/procesos-listado-ordenes-pago/listado-orden-pago-detalle/",
					dataType: "jsonp",
					type: 'post',
					data:{idOrdenPago: e.data.id_ordenpago}
				}
			},
			pageSize: 40,
			schema: {
				data: 'data'
			}
		});

		$("<div/>").appendTo(e.detailCell).kendoGrid({
			dataSource: mainDataSourceListadoOrdenesPagoDetalle,
			scrollable: false,
			autoBind: true,
			columns: [
				{ field: "id_pago", title: 'Id', width: '50px', filterable: false },
				{ field: "area", title: 'Área', width: '120px' },
				{ field: "localidad", title: 'Localidad', width: '120px' },
				{ field: "es_adelanto", title: 'Cuotas?', width: '80px' },
				{ field: "tipo_pago", title: 'Tipo pago', width: '120px' },
				{ field: "forma_pago", title: 'Forma pago', width: '130px' },
				{ field: "tipo_moneda", title: 'Moneda', width: '120px' },
				{ field: "importe", title: 'Importe', width: '100px' },
				{ field: "f_registro", title: 'F. Registro', width: '120px' },
				{ field: "h_registro", title: 'H. Registro', width: '120px' }
			]
		});
	}

	function estadoFiltro(element) {
		element.kendoDropDownList({
			dataSource: {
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
			dataSource: {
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

		// <?php if ($usuario != 1) { ?>

		// 	$('body').dimmer({
		// 		displayLoader: true,
		// 		loaderVariation: 'slow orange medium elastic',
		// 		loaderText: 'En mantenimiento...',
		// 		closable: false
		// 	})
		// 	.dimmer('show')
		// 	;
			
		// <?php } ?>


		$('#OP_btnNuevaOrdenPago').click(function(e) {
			e.preventDefault();
			location.href = '/#programacion/registro-orden-pago';
		});

		$("#tipoLista").kendoDropDownList();

		$('#tipoLista').change(function(e) {
			var _idTipoLista = $(this).val();
			$.ajax({
				method: 'POST',
				url: '/programacion/wsg/procesos-listado-ordenes-pago/asignar-tipo-listado',
				data:{idTipoLista: _idTipoLista}
			}).done(function(jsn) {
				location.href = '#programacion/listado-ordenes-pago/tipo-lista-' + _idTipoLista;
			});
		});
	}
</script>