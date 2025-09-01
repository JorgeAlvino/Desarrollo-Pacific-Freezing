<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored LD_btnAgregarCuota" data-iddocumento="{{ idDocumento }}" {% if esPropietario == 0 or rsDcnDocumento['dcu_importe_aplicable'] == 0 %} disabled {% endif %}><i class="material-icons">add</i>Agregar cuota</button>
<hr>

<div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-shadow--2dp">
	<div class="mdl-grid">
		<div class="mdl-cell mdl-cell--12-col">
			<div id="gridListadoDocumentoCuotas" class="k-grid-resizable-_ext"></div>
		</div>
	</div>
</div>

<script type="text/javascript" charset="utf-8">

	kendo.culture("es-PE");

	var dataSourceListadoDocumentoCuotas = new kendo.data.DataSource({
		transport: {
			read: {
				url: "/documentos/wsg/procesos-listado-documento-cuota/listado-documento-cuotas/{{ idDocumento }}",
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
				id: "id_cuota",
				fields: {
					//f_vencimiento: {type: "date", editable: false},
					//semana: {type: "enums", editable: false},
					//nombre_proveedor: {type: "string", editable: false},
					//importe: {type: "enums", editable: false},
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

	var gridPagos = $("#gridListadoDocumentoCuotas").kendoGrid({
		dataSource: dataSourceListadoDocumentoCuotas,
		height: 450,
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
			{ field: "", width: "30px", template: "#= tool #", sortable: false},
			{ field: "estado", title: 'Estado', width:'60px', template: "#= tpl_estado_cuota #", filterable: false},
			{ field: "numero_cuota", title: 'Número', width: "30px", sortable: false, filterable: false},
			{ field: "semana_cuota", title: 'Semana pago', width: "50px", sortable: false, filterable: false},
			{ field: "forma_cuota", title: 'Forma', width: "50px", sortable: false, filterable: false},
			{ field: "monto_porcentaje", title: 'Monto %', width: "50px", sortable: false, filterable: false},
			{ field: "monto_cuota", title: 'M. cuota', width: "40px", sortable: false, filterable: false},
			{ field: "retencion", title: 'Retencion', width: "40px", sortable: false, filterable: false},
			{ field: "monto_neto_cuota", title: 'Neto cuota', width: "40px", sortable: false, filterable: false},
			{ field: "", title: 'Banco', width: "35px", template: "#= cuenta_pago #", sortable: false},
			{ field: "", title: 'Constancia', width: "40px", template: "#= tpl_constancia #", sortable: false, filterable: false},
			{ field: "", title: 'Voucher', width: "40px", template: "#= tpl_voucher #", sortable: false, filterable: false}
		],
		dataBound: function () {
			UpdateMDL();

			$('.LC_linkEliminarCuota').click(function(e){
				e.preventDefault();
				var _idCuota = $(this).data('idcuota');

				MainDialog({
					tipo: 'confirm',
					titulo: 'Advertencia!',
					contenido: '¿Desea eliminar esta cuota?',
					idDialog: '#BP_DialogConfirm',
					botones: {
						aceptar: {
							idAceptar: '#BP_btnDialogConfirmar',
							visible: true,
							click: function(){
								$.ajax({
									method: 'POST',
									url: '/documentos/wsg/procesos-listado-documento-cuota/eliminar-cuota',
									data: {idCuota: _idCuota}
								})
								.done(function(jsn){
									//dataSourceListadoDocumentoCuotas.read();
									location.reload();
								});
							}
						},
						cancelar: {
							idCancelar: '#BP_btnDialogCancelar'
						}
					}
				});
			});

			$('.LC_linkIngresarCuota').click(function(e){
				e.preventDefault();
				var _idCuota = $(this).data('idcuota');

				MainDialog({
					tipo: 'confirm',
					titulo: 'Precaución!',
					contenido: 'Esta por ingresar esta cuota. ¿Desea continuar?',
					idDialog: '#BP_DialogConfirm',
					botones:{
						aceptar: {
							idAceptar: '#BP_btnDialogConfirmar',
							visible: true,
							click: function(){
								$.ajax({
									method: 'POST',
									url: '/documentos/wsg/procesos-listado-documento-cuota/ingresar-cuota',
									data: {idCuota: _idCuota}
								})
								.done(function(jsn){
									dataSourceListadoDocumentoCuotas.read();
								});
							}
						},
						cancelar: {
							idCancelar: '#BP_btnDialogCancelar'
						}
					}
				});
			});

			$('.LC_linkAprobarCuota').click(function(e){
				e.preventDefault();
				var _idCuota = $(this).data('idcuota');

				MainDialog({
					tipo: 'confirm',
					titulo: 'Precaución!',
					contenido: 'Esta por aprobar la cuota. ¿Desea continuar?',
					idDialog: '#BP_DialogConfirm',
					botones:{
						aceptar: {
							idAceptar: '#BP_btnDialogConfirmar',
							visible: true,
							click: function(){
								$.ajax({
									method: 'POST',
									url: '/documentos/wsg/procesos-listado-documento-cuota/aprobar-cuota',
									data: {idCuota: _idCuota}
								})
								.done(function(jsn){
									dataSourceListadoDocumentoCuotas.read();
								});
							}
						},
						cancelar: {
							idCancelar: '#BP_btnDialogCancelar'
						}
					}
				});
			});

			$('.LC_linkDesaprobarCuota').click(function(e){
				e.preventDefault();
				var _idCuota = $(this).data('idcuota');

				MainDialog({
					tipo: 'prompt',
					titulo: 'Desaprobar cuota',
					tipoContenido: 'ajax',
					idDialog: '#BP_DialogPromptSmall',
					contenido: {
						url: '/documentos/wsg/procesos-listado-documento-cuota/contenido-desaprobar-cuota',
						datos: {idCuota: _idCuota},
						frmAjx:{
							idFrm: '#LC_frmDesaprobarCuota',
							success: function (data){
								if(data.status == 1)
								{
									if(data.error.LC_motivo !== undefined && data.error.LC_motivo != '')
									{
										SetErrMDL('#LC_motivo', false);
									}
								}
								else if(data.status == 2)
								{
									dataSourceListadoDocumentoCuotas.read();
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
							visible: true
						},
						cancelar: {
							idCancelar: '#BP_btnDialogPromptSmallCancelar'
						}
					}
				});
			});

			$('.LC_linkAprobarAdmCuota').click(function(e){
				e.preventDefault();
				var _idCuota = $(this).data('idcuota');

				MainDialog({
					tipo: 'confirm',
					titulo: 'Precaución!',
					contenido: 'Esta por aprobar-adm la cuota. ¿Desea continuar?',
					idDialog: '#BP_DialogConfirm',
					botones:{
						aceptar: {
							idAceptar: '#BP_btnDialogConfirmar',
							visible: true,
							click: function(){
								$.ajax({
									method: 'POST',
									url: '/documentos/wsg/procesos-listado-documento-cuota/aprobar-adm-cuota',
									data: {idCuota: _idCuota}
								})
								.done(function(jsn){
									dataSourceListadoDocumentoCuotas.read();
								});
							}
						},
						cancelar: {
							idCancelar: '#BP_btnDialogCancelar'
						}
					}
				});
			});

			$('.LC_linkDesaprobarAdmCuota').click(function(e){
				e.preventDefault();
				var _idCuota = $(this).data('idcuota');

				MainDialog({
					tipo: 'prompt',
					titulo: 'Desaprobar-adm cuota',
					tipoContenido: 'ajax',
					idDialog: '#BP_DialogPromptSmall',
					contenido: {
						url: '/documentos/wsg/procesos-listado-documento-cuota/contenido-desaprobar-adm-cuota',
						datos: {idCuota: _idCuota},
						frmAjx:{
							idFrm: '#LC_frmDesaprobarAdmCuota',
							success: function (data){
								if(data.status == 1)
								{
									if(data.error.LC_motivo !== undefined && data.error.LC_motivo != '')
									{
										SetErrMDL('#LC_motivo', false);
									}
								}
								else if(data.status == 2)
								{
									dataSourceListadoDocumentoCuotas.read();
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
							visible: true
						},
						cancelar: {
							idCancelar: '#BP_btnDialogPromptSmallCancelar'
						}
					}
				});
			});

			$('.LC_linkVerificarCuota').click(function(e){
				e.preventDefault();
				var _idCuota = $(this).data('idcuota');

				MainDialog({
					tipo: 'confirm',
					titulo: 'Precaución!',
					contenido: 'Esta por verificar la cuota. ¿Desea continuar?',
					idDialog: '#BP_DialogConfirm',
					botones:{
						aceptar: {
							idAceptar: '#BP_btnDialogConfirmar',
							visible: true,
							click: function(){
								$.ajax({
									method: 'POST',
									url: '/documentos/wsg/procesos-listado-documento-cuota/verificar-cuota',
									data: {idCuota: _idCuota}
								})
								.done(function(jsn){
									dataSourceListadoDocumentoCuotas.read();
								});
							}
						},
						cancelar: {
							idCancelar: '#BP_btnDialogCancelar'
						}
					}
				});
			});

			$('.LC_linkAnularCuota').click(function(e){
				e.preventDefault();
				var _idCuota = $(this).data('idcuota');

				MainDialog({
					tipo: 'prompt',
					titulo: 'Anular cuota',
					tipoContenido: 'ajax',
					idDialog: '#BP_DialogPromptSmall',
					contenido: {
						url: '/documentos/wsg/procesos-listado-documento-cuota/contenido-anular-cuota',
						datos: {idCuota: _idCuota},
						frmAjx:{
							idFrm: '#LC_frmAnularCuota',
							success: function (data){
								if(data.status == 1)
								{
									if(data.error.LC_motivo !== undefined && data.error.LC_motivo != '')
									{
										SetErrMDL('#LC_motivo', false);
									}
								}
								else if(data.status == 2)
								{
									dataSourceListadoDocumentoCuotas.read();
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
							visible: true
						},
						cancelar: {
							idCancelar: '#BP_btnDialogPromptSmallCancelar'
						}
					}
				});
			});

			$('.LC_linkProgramarCuota').click(function(e){
				e.preventDefault();
				var _idCuota = $(this).data('idcuota');
				var _token = $(this).data('token');

				MainDialog({
					tipo: 'confirm',
					titulo: 'Precaución!',
					contenido: 'Esta por programar la cuota. ¿Desea continuar?',
					idDialog: '#BP_DialogConfirm',
					botones:{
						aceptar: {
							idAceptar: '#BP_btnDialogConfirmar',
							visible: true,
							click: function(){
								$.ajax({
									method: 'POST',
									url: '/documentos/wsg/procesos-listado-documento-cuota/programar-cuota',
									data: {idCuota: _idCuota, token: _token}
								})
								.done(function(jsn){
									dataSourceListadoDocumentoCuotas.read();
								});
							}
						},
						cancelar: {
							idCancelar: '#BP_btnDialogCancelar'
						}
					}
				});
			});

			$('.LC_linkCancelarCuota').click(function(e){
				e.preventDefault();
				var _idCuota = $(this).data('idcuota');

				MainDialog({
					tipo: 'prompt',
					titulo: 'Cancelar cuota',
					tipoContenido: 'ajax',
					idDialog: '#BP_DialogPromptSmall',
					contenido: {
						url: '/documentos/wsg/procesos-listado-documento-cuota/contenido-cancelar-cuota',
						datos: {idCuota: _idCuota},
						frmAjx:{
							idFrm: '#LC_frmCancelarCuota',
							success: function (data){
								if(data.status == 1)
								{
									if(data.error.LC_motivo !== undefined && data.error.LC_motivo != '')
									{
										SetErrMDL('#LC_motivo', false);
									}
								}
								else if(data.status == 2)
								{
									dataSourceListadoDocumentoCuotas.read();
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
							visible: true
						},
						cancelar: {
							idCancelar: '#BP_btnDialogPromptSmallCancelar'
						}
					}
				});
			});

			$('.LC_linkVerDetalleCuota').click(function(e){
				e.preventDefault();
				var _idCuota = $(this).data('idcuota');

				MainDialog({
					tipo: 'prompt',
					titulo: 'Detalle cuota',
					tipoContenido: 'ajax',
					idDialog: '#BP_DialogPromptMedium',
					contenido: {
						url: '/documentos/wsg/procesos-listado-documento-cuota/contenido-detalle-cuota',
						datos: {idCuota: _idCuota},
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

			$('.LC_linkAplicarRetencion').click(function(e){
				e.preventDefault();
				var _idCuota = $(this).data('idcuota');

				MainDialog({
					tipo: 'prompt',
					titulo: 'Aplicar retención a la cuota',
					tipoContenido: 'ajax',
					idDialog: '#BP_DialogPromptMedium',
					contenido: {
						url: '/documentos/wsg/procesos-listado-documento-cuota/contenido-aplicar-retencion-cuota',
						datos: {idCuota: _idCuota},
						frmAjx:{
							idFrm: '#LC_frmAplicarRetencionCuota',
							success: function (data){
								if(data.status == 1)
								{
									if(data.error.LC_iptIdCuota !== undefined && data.error.LC_iptIdCuota != '')
									{
										alert(data.error.LC_iptIdCuota);
									}
								}
								else if (data.status == 2)
								{
									dataSourceListadoDocumentoCuotas.read();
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

			$('.LC_linkBuscarCuentaBancaria').click(function(e){
				e.preventDefault();

				var _ruc = $(this).data('ruc');
				var _idCuota = $(this).data('idcuota');
				var _idDocumento = $(this).data('iddocumento');

				MainDialog({
					tipo: 'prompt',
					titulo: 'Buscar cuenta bancaria',
					tipoContenido: 'ajax',
					idDialog: '#BP_DialogPromptMedium',
					contenido: {
						url: '/documentos/wsg/procesos-datos-adicionales-documento/contenido-buscar-cuenta-bancaria/',
						datos: {ruc: _ruc, idCuota: _idCuota},          
						success: function(){
							UpdateMDL();
	
							$('.AD_btnAdicionarCuenta').click(function(e){
								e.preventDefault();
	
								var _idCuenta = $(this).data('id');
								var _tipoCuenta = $('input[name="AD_iptTipoCuenta'+_idCuenta+'"]:checked').val();
	
								$.ajax({
									method: 'POST',
									url: '/documentos/wsg/procesos-datos-adicionales-documento/asignar-cuenta-documento',
									data: {idDocumento: _idDocumento, idCuota: _idCuota, idCuenta: _idCuenta, tipoCuenta: _tipoCuenta}
								})
								.done(function(data){
									if(data.status == 1)
									{
										alert('Ya esta asignado la cuenta');
									}
									if(data.status == 2)
									{
										//$('#DA_contentListaCuentasBancarias').load('/documentos/wsg/procesos-datos-adicionales-documento/listado-cuenta-bancaria-asignadas',{idDocumento: _idDocumento});
										AJS.dialog2("#BP_DialogPromptMedium").hide();            			
									}
								});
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

			$('.LC_linkVerConstancia').click(function(e){
				e.preventDefault();

				var _idArchivo = $(this).data('idarchivo');
    	
				MainDialog({
					tipo: 'prompt',
					titulo: 'Ver constancia',
					tipoContenido: 'ajax',
					idDialog: '#BP_DialogPromptMedium',
					contenido:
					{
						url: '/programacion/wsg/procesos-ver-orden-pago/contenido-ver-constancia-pago/',
						datos: {idArchivo: _idArchivo},          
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

			$('.LC_linkDescargarConstancia').click(function(e){
				e.preventDefault();

				var _idCuota = $(this).data('idcuota');

				$.fileDownload('/programacion/wsg/procesos-listado-ordenes-pago/get-constancia-pago',{
					data:{idCuota: _idCuota},
					httpMethod: "POST"
				});
			});

			$('.LC_linkVerVoucher').click(function(e){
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

			$('.LC_linkDescargarVoucher').click(function(e){
				e.preventDefault();

				var _idVoucher = $(this).data('idvoucher');

				$.fileDownload('/programacion/wsg/procesos-ver-orden-pago/get-voucher',{
					data:{idVoucher: _idVoucher},
					httpMethod: "POST"
				});
			});
		}
	}).data("kendoGrid");

	$('.LD_btnAgregarCuota').click(function(e){
		e.preventDefault();

		var _idDocumento = $(this).data('iddocumento');

		MainDialog({
			tipo: 'prompt',
			titulo: 'Agregar cuota',
			tipoContenido: 'ajax',
			idDialog: '#BP_DialogPromptSmall',
			contenido: {
				url: '/documentos/wsg/procesos-listado-documento/contenido-agregar-cuota',
				datos: {idDocumento: _idDocumento},
					frmAjx:{
					idFrm: '#AC_frmAgregarCuota',
					success: function (data){
						if(data.status == 1)
						{
							if(data.error !== undefined && data.error != '')
							{
								if(data.error.AC_iptIdDocumento !== undefined && data.error.AC_iptIdDocumento != '')
								{
									alert(data.error.AC_iptIdDocumento);
								}
								if(data.error.AC_iptNumeroCuota !== undefined && data.error.AC_iptNumeroCuota != '')
								{
									SetErrMDL('#AC_iptNumeroCuota', false);
								}
								if(data.error.error_numero_cuota_numerica !== undefined && data.error.error_numero_cuota_numerica != '')
								{
									alert(data.error.error_numero_cuota_numerica);
								}
								if(data.error.error_numero_cuota_existente !== undefined && data.error.error_numero_cuota_existente != '')
								{
									alert(data.error.error_numero_cuota_existente);
								}
								if(data.error.RD_iptPeriodoSemana !== undefined && data.error.RD_iptPeriodoSemana != '')
								{
									SetErrMDL('#RD_iptPeriodoSemana', false);
								}
								if(data.error.AC_iptTipoFraccionamiento !== undefined && data.error.AC_iptTipoFraccionamiento != '')
								{
									alert(data.error.AC_iptTipoFraccionamiento);
								}
								if(data.error.AC_iptPorcentaje !== undefined && data.error.AC_iptPorcentaje != '')
								{
									SetErrMDL('#AC_iptPorcentaje', false);
								}
								if(data.error.AC_iptMontoCuota !== undefined && data.error.AC_iptMontoCuota != '')
								{
									SetErrMDL('#AC_iptMontoCuota', false);
								}
							}
						}
						else if(data.status == 2)
						{
							location.reload();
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
					visible: true
				},
				cancelar: {
					idCancelar: '#BP_btnDialogPromptSmallCancelar',
					texto: 'Cerrar'
				}
			}
		});
	});

	var startPage = function(){
	}

</script>