<!-- INICIO - PARA NOTICIAS -->
<div id="pantalla_bloqueo"
	style="position: absolute; top: 0px; left: 0px; height:100%; width:100%; z-index: 50; opacity:0.35; background-color:#999;">
</div>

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

<button data-target="modal1" class="btn modal-trigger" id="noticia" style="display: none;">Modal</button>
<!-- Modal Structure -->
{% if rsNoticia != '' %}
<div id="modal1" class="modal modal-fixed-footer" style="z-index: 100;">
	<div class="modal-content">
		<center>
				<h4><b>ACTUALIZACIONES AL SISTEMA WEB-ERP</b></h4>
		</center>
		<br>

		<div>
			{% for item in rsNoticiaDetalle %}
			<div id="noticia_detalle_id_{{item['nod_id']}}" class="noticia-card" style=" border: double; border-color: black;">
				<div class="noticia-header" style="border-bottom: 1px solid black;">
					<i class="material-icons">keyboard_arrow_down</i>
					{{item['nod_titulo']}} | {{rsNoticia['not_titulo']}}
				</div>
				<div class="noticia-seen" >
					<div onclick="marcarLeidoNoticia({{item['nod_id']}})" class="mdl-color-text--primary">
						<i class="material-icons">done_all</i>
						Marcar como leído
					</div>
				</div>
				<div class="noticia-body" style="border-bottom: 1px solid black;">
					<p>
						{{item['nod_descripcion']}}
					</p>
				</div>
				{% if item['nda_id'] != '' %}
		        <p><small><strong>Adjunto:</strong></small></p>
		        <ul class="k-upload-files k-reset">
		          <li class="k-file">
		            <span class="k-file-extension-wrapper">
		              <span class="k-file-extension">{{item['nda_extencion']}}</span>
		              <span class="k-file-state"></span>
		            </span>
		            <span class="k-file-name-size-wrapper">
		              <span class="k-file-name" title="{{item['nda_nombre']}}.{{item['nda_extencion']}}"><b>{{item['nda_nombre']}}.{{item['nda_extencion']}}</b></span>
		            </span>
		            <strong class="k-upload-status">
		              <button class="mdl-button mdl-js-button  mdl-button--black" id="VI_btnDescargarAdjunto"  onclick="descargarAdjuntoItem({{item['nda_id']}});">
		              	<!--data-idadjunto="{{item['nda_id']}}"-->
		              	<b><i class="material-icons">file_download</i>Descargar</b></button>
		            </strong>
		          </li>
		        </ul>
		        {% endif %}
				
			</div>
			{% endfor %}
			<ul class="collapsible" data-collapsible="expandable" style="display:none;">
				{% for item in rsNoticiaDetalle %}
				<li>
					<div class="active collapsible-header">
						<i class="material-icons">keyboard_arrow_down</i>
					</div>
					<div class="collapsible-body">
						<p></p>
					</div>
				</li>
				{% endfor %}
			</ul>
		</div>
	</div>
	<div class="modal-footer">
		<a id="btnCerrarModal" href="#" class="modal-close waves-effect waves-green btn-flat">Cerrar</a>
	</div>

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

</div>
{% endif %}
<!-- FIN - PARA NOTICIAS -->

<div class="mdl-grid mdl-grid--no-margin_ext">
	{% if rsModulos != '' %}
	{%for rsModulo in rsModulos %}
	{% if rsModulo['mod_id'] == 32 %} {# DOCUMENTOS #}
	<div class="mdl-cell mdl-cell--6-col">
		<figure class="highcharts-figure">
			<div id="container_dashboard_documentos"></div>
		</figure>
	</div>
	{% elseif rsModulo['mod_id'] == 36 %} {# PAGOS #}
	{% for rsSubModulo in rsModulo['submodulos'] %}
	{% if rsSubModulo['mod_id'] == 44 %} {# LISTADO ORDENES DE PAGO #}
	<div class="mdl-cell mdl-cell--6-col">
		<figure class="highcharts-figure">
			<div id="container_dashboard_ordenes_pago"></div>
		</figure>
	</div>
	{% elseif rsSubModulo['mod_id'] == 39 %} {# LISTADO DE PROGRAMACIONES #}
	<div class="mdl-cell mdl-cell--6-col">
		<figure class="highcharts-figure">
			<div id="container_dashboard_programaciones"></div>
		</figure>
	</div>
	{% endif %}
	{% endfor %}
	{% elseif rsModulo['mod_id'] == 40 %} {# FONDOS #}
	<div class="mdl-cell mdl-cell--6-col">
		<figure class="highcharts-figure">
			<div id="container_dashboard_fondos"></div>
		</figure>
	</div>
	{% endif %}
	{% endfor %}
	{% endif %}
</div>

<script type="text/javascript" charset="utf-8">
	$(document).ready(function() {

		$("#pantalla_bloqueo").fadeOut();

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

	if ($('#container_dashboard_documentos').length) {
		/* INICIO - DASHBOARD DOCUMENTOS */
		var _documentosPendientes = JSON.parse('{{ documentosPendientes }}');

		var points = [],
			estadoP, estadoVal, estadoI = 0,
			estado, empresaP, empresaI, empresa, localidadP, localidadI, localidad, clasificacionP, clasificacionI,
			clasificacion,
			estadoName = {
				'DOCUMENTOS_POR_INGRESAR': 'DEBO INGRESAR',
				'DOCUMENTOS_PENDIENTE_POR_APROBAR': 'DEBEN APROBAR',
				'DOCUMENTOS_POR_APROBAR': 'DEBO APROBAR',
				'DOCUMENTOS_PENDIENTE_POR_APROBAR_ADM': 'DEBEN APROBAR-ADM',
				'DOCUMENTOS_POR_APROBAR_ADM': 'DEBO APROBAR-ADM',
				'DOCUMENTOS_PENDIENTE_POR_VERIFICAR': 'DEBEN VERIFICAR',
				'DOCUMENTOS_POR_VERIFICAR': 'DEBO VERIFICAR',
				'DOCUMENTOS_PENDIENTE_POR_PROGRAMAR': 'DEBEN PROGRAMAR',
				'DOCUMENTOS_POR_PROGRAMAR': 'DEBO PROGRAMAR',
				'DOCUMENTOS_POR_REGULARIZAR': 'DEBO REGULARIZAR'
			},
			empresaId = {'PACIFIC FREEZING COMPANY SAC': 20, 'MAI SHI GROUP SAC': 19, 'PACIFIC FARMS SAC': 11, 'PROVEEDORA DE SERVICIOS WAKA S.A.C': 31},
			localidadId = {'Lima': 1, 'Paita': 2, 'Sullana': 3, 'Chalacala': 4},
			clasificacionName = {'Financiero': 'FINANCIERO','Interno': 'INTERNO','Servicios publicos': 'SERVICIOS PUBLICOS','Otros': 'OTROS', 'Notas': 'NOTAS'},
			clasificacionId = {'Financiero': '1','Interno': '2','Servicios publicos': '3','Otros': '4', 'Notas': '5'},
			colors = {
				'DOCUMENTOS_POR_INGRESAR': '#ADD7F3',
				'DOCUMENTOS_PENDIENTE_POR_APROBAR': '#4C9ACD',
				'DOCUMENTOS_POR_APROBAR': '#4C9ACD',
				'DOCUMENTOS_PENDIENTE_POR_APROBAR_ADM': '#7BD6E3',
				'DOCUMENTOS_POR_APROBAR_ADM': '#7BD6E3',
				'DOCUMENTOS_PENDIENTE_POR_VERIFICAR': '#B7950B',
				'DOCUMENTOS_POR_VERIFICAR': '#B7950B',
				'DOCUMENTOS_PENDIENTE_POR_PROGRAMAR': '#9B59B6',
				'DOCUMENTOS_POR_PROGRAMAR': '#9B59B6',
				'DOCUMENTOS_POR_REGULARIZAR': '#2ECC71'
			};

		for (estado in _documentosPendientes) {
			if (_documentosPendientes.hasOwnProperty(estado)) {
				estadoP = {id: 'id_' + estadoI, name: estadoName[estado], color: colors[estado]};
				empresaI = 0;

				for (empresa in _documentosPendientes[estado]) {
					if (_documentosPendientes[estado].hasOwnProperty(empresa)) {
						var idEmpresa = empresaId[empresa];
						empresaP = {id: estadoP.id + '_' + empresaI, name: empresa, parent: estadoP.id};
						points.push(empresaP);
						localidadI = 0;

						for (localidad in _documentosPendientes[estado][empresa]) {
							if (_documentosPendientes[estado][empresa].hasOwnProperty(localidad)) {
								var idLocalidad = localidadId[localidad];
								localidadP = {id: empresaP.id + '_' + localidadI, name: localidad, parent: empresaP.id};
								points.push(localidadP);
								clasificacionI = 0;

								for (clasificacion in _documentosPendientes[estado][empresa][localidad]) {
									if (_documentosPendientes[estado][empresa][localidad].hasOwnProperty(clasificacion)) {
										var idTipoClasificacion = clasificacionId[clasificacion];
										clasificacionP = {id: localidadP.id + '_' + clasificacionI, name: '<a href="#" onclick="linkDocumentos('+idEmpresa+','+idLocalidad+','+idTipoClasificacion+')">' + clasificacionName[clasificacion] + '</a>' /*clasificacionName[clasificacion]*/, parent: localidadP.id, value: Math.round(+_documentosPendientes[estado][empresa][localidad][clasificacion])};
										points.push(clasificacionP);
										clasificacionI = clasificacionI + 1;
									}
								}
								localidadI = localidadI + 1;
							}
						}
						empresaI = empresaI + 1;
					}
				}
				points.push(estadoP);
				estadoI = estadoI + 1;
			}
		}

		Highcharts.chart('container_dashboard_documentos', {

			series: [{
				drillUpButton: {
					text: '<< Anterior'
				},
				type: 'treemap',
				layoutAlgorithm: 'squarified',
				allowDrillToNode: true,
				animationLimit: 1000,
				dataLabels: {
					enabled: false,
					style: {
						fontSize: '15px'
					},
					useHTML: true
				},
				levelIsConstant: false,
				levels: [{
					level: 1,
					dataLabels: {
						enabled: true
					},
					borderWidth: 3
				}],
				data: points
			}],
			title: {
				text: 'RESUMEN DE PENDIENTES EN EL MÓDULO DE DOCUMENTOS',
				style: {
					fontSize: '20px',
					fontWeight: 'bold'
				}
			},
			lang: {
				viewFullscreen: 'Ver en pantalla completa',
				//printChart: 'Imprimir',
				downloadPDF: 'Descargar PDF'
			},
			exporting: {
				buttons: {
					contextButton: {
						menuItems: ['viewFullscreen', /*'printChart',*/ 'downloadPDF']
					}
				}
			}
		});

		function linkDocumentos(idEmpresa, idLocalidad, idTipoClasificacion) {
			var idEmpresaOrganizacion;

			if (idEmpresa == 20) // PFZ
			{
				if (idLocalidad == 1) // Lima
				{
					idEmpresaOrganizacion = 90;
				} else if (idLocalidad == 2) // Paita
				{
					idEmpresaOrganizacion = 91;
				}
			} else if (idEmpresa == 19) // MSG
			{
				if (idLocalidad == 1) // Lima
				{
					idEmpresaOrganizacion = 87;
				} else if (idLocalidad == 3) // Sullana
				{
					idEmpresaOrganizacion = 89;
				}
			} else if (idEmpresa == 11) // PFM
			{
				if (idLocalidad == 1) // Lima
				{
					idEmpresaOrganizacion = 44;
				} else if (idLocalidad == 4) // Chalacala
				{
					idEmpresaOrganizacion = 45;
				}
			} else if (idEmpresa == 31) // PSW
			{
				if (idLocalidad == 1) // Lima
				{
					idEmpresaOrganizacion = 138;
				} else if (idLocalidad == 2) // Paita
				{
					idEmpresaOrganizacion = 139;
				} else if (idLocalidad == 3) // Sullana
				{
					idEmpresaOrganizacion = 140;
				}
			}

			$.ajax({
					method: 'POST',
					url: '/main/wsg/ws/guardar-entorno-trabajo',
					data:{BP_iptEmpresa: idEmpresa, BP_iptEmpresaOrganizacion: idEmpresaOrganizacion}
				})
				.done(function(jsn) {
					if (jsn.status == 2) {
						$.ajax({
								method: 'POST',
								url: '/documentos/wsg/procesos-listado-documento/asignar-tipo-listado',
								data:{idTipoLista: idTipoClasificacion}
							})
							.done(function(jsn) {
								_linkDocumentos = '#documentos/listado-documentos-nuevos/tipo-lista-' +
									idTipoClasificacion;
								newWindow = window.open(_linkDocumentos, '_blank');
							});
					}
				});
		}
		/* FIN - DASHBOARD DOCUMENTOS */
	}

	if ($('#container_dashboard_fondos').length) {
		/* INICIO - DASHBOARD FONDOS */
		var _fondosPendientes = JSON.parse('{{ fondosPendientes }}');

		var pointsF = [],
			f_estadoP, f_estadoVal, f_estadoI = 0,
			f_estado, f_empresaP, f_empresaI, f_empresa, f_localidadP, f_localidadI, f_localidad,
			f_estadoName = {'FONDOS_POR_INGRESAR': 'DEBO INGRESAR', 'FONDOS_PENDIENTES_POR_APROBAR': 'DEBEN APROBAR', 'FONDOS_POR_APROBAR': 'DEBO APROBAR', 'FONDOS_POR_SUSTENTAR': 'DEBO SUSTENTAR'},
			f_empresaId = {'PACIFIC FREEZING COMPANY SAC': 20, 'MAI SHI GROUP SAC': 19, 'PACIFIC FARMS SAC': 11, 'PROVEEDORA DE SERVICIOS WAKA S.A.C': 31},
			f_localidadId = {'Lima': 1, 'Paita': 2, 'Sullana': 3, 'Chalacala': 4},
			f_localidadName = {'Lima': 'LIMA', 'Paita': 'PAITA', 'Sullana': 'SULLANA', 'Chalacala': 'CHALACALA'},
			f_colors = {'FONDOS_POR_INGRESAR': '#ADD7F3', 'FONDOS_PENDIENTES_POR_APROBAR': '#4C9ACD', 'FONDOS_POR_APROBAR': '#4C9ACD', 'FONDOS_POR_SUSTENTAR': '#B2BABB'};

			for (f_estado in _fondosPendientes) {
				if (_fondosPendientes.hasOwnProperty(f_estado)) {
					f_estadoP = {id: 'id_' + f_estadoI, name: f_estadoName[f_estado], color: f_colors[f_estado]};
					f_empresaI = 0;

					for (f_empresa in _fondosPendientes[f_estado]) {
						if (_fondosPendientes[f_estado].hasOwnProperty(f_empresa)) {
							var f_idEmpresa = f_empresaId[f_empresa];
							f_empresaP = {id: f_estadoP.id + '_' + f_empresaI, name: f_empresa, parent: f_estadoP.id};
							pointsF.push(f_empresaP);
							f_localidadI = 0;

							for (f_localidad in _fondosPendientes[f_estado][f_empresa]) {
								if (_fondosPendientes[f_estado][f_empresa].hasOwnProperty(f_localidad)) {
									var f_idLocalidad = f_localidadId[f_localidad];
									f_localidadP = {id: f_empresaP.id + '_' + f_localidadI, name: '<a href="#" onclick="linkFondos('+f_idEmpresa+','+f_idLocalidad+')">' + f_localidadName[f_localidad] + '</a>', parent: f_empresaP.id, value: Math.round(+_fondosPendientes[f_estado][f_empresa][f_localidad])};
									pointsF.push(f_localidadP);
									f_localidadI = f_localidadI + 1;
								}
							}
							f_empresaI = f_empresaI + 1;
						}
					}
					pointsF.push(f_estadoP);
					f_estadoI = f_estadoI + 1;
				}
			}

		Highcharts.chart('container_dashboard_fondos', {

			series: [{
				drillUpButton: {
					text: '<< Anterior'
				},
				type: 'treemap',
				layoutAlgorithm: 'squarified',
				allowDrillToNode: true,
				animationLimit: 1000,
				dataLabels: {
					enabled: false,
					style: {
						fontSize: '15px'
					},
					useHTML: true
				},
				levelIsConstant: false,
				levels: [{
					level: 1,
					dataLabels: {
						enabled: true
					},
					borderWidth: 3
				}],
				data: pointsF
			}],
			title: {
				text: 'RESUMEN DE PENDIENTES EN EL MÓDULO DE FONDOS',
				style: {
					fontSize: '20px',
					fontWeight: 'bold'
				}
			},
			lang: {
				viewFullscreen: 'Ver en pantalla completa',
				//printChart: 'Imprimir',
				downloadPDF: 'Descargar PDF'
			},
			exporting: {
				buttons: {
					contextButton: {
						menuItems: ['viewFullscreen', /*'printChart',*/ 'downloadPDF']
					}
				}
			}
		});

		function linkFondos(idEmpresa, idLocalidad) {
			var idEmpresaOrganizacion;

			if (idEmpresa == 20) // PFZ
			{
				if (idLocalidad == 1) // Lima
				{
					idEmpresaOrganizacion = 90;
				} else if (idLocalidad == 2) // Paita
				{
					idEmpresaOrganizacion = 91;
				}
			} else if (idEmpresa == 19) // MSG
			{
				if (idLocalidad == 1) // Lima
				{
					idEmpresaOrganizacion = 87;
				} else if (idLocalidad == 3) // Sullana
				{
					idEmpresaOrganizacion = 89;
				}
			} else if (idEmpresa == 11) // PFM
			{
				if (idLocalidad == 1) // Lima
				{
					idEmpresaOrganizacion = 44;
				} else if (idLocalidad == 4) // Chalacala
				{
					idEmpresaOrganizacion = 45;
				}
			} else if (idEmpresa == 31) // PSW
			{
				if (idLocalidad == 1) // Lima
				{
					idEmpresaOrganizacion = 138;
				} else if (idLocalidad == 2) // Paita
				{
					idEmpresaOrganizacion = 139;
				} else if (idLocalidad == 3) // Sullana
				{
					idEmpresaOrganizacion = 140;
				}
			}

			$.ajax({
					method: 'POST',
					url: '/main/wsg/ws/guardar-entorno-trabajo',
					data:{BP_iptEmpresa: idEmpresa, BP_iptEmpresaOrganizacion: idEmpresaOrganizacion}
				})
				.done(function(jsn) {
					if (jsn.status == 2) {
						_linkFondos = '#fondos/listado-fondos';
						newWindow = window.open(_linkFondos, '_blank');
					}
				});
		}
		/* FIN - DASHBOARD FONDOS */
	}

	if ($('#container_dashboard_ordenes_pago').length) {
		/* INICIO - DASHBOARD ORDENES PAGO */
		var _ordenesPagoPendientes = JSON.parse('{{ ordenesPagoPendientes }}');

		var pointsO = [],
			o_estadoP, o_estadoI = 0,
			o_estado, o_empresaP, o_empresaI, o_empresa, o_localidadP, o_localidadI, o_localidad,
			o_estadoName = {'ORDENES_PAGO_POR_INGRESAR': 'DEBO INGRESAR', 'ORDENES_PAGO_PENDIENTES_POR_APROBAR': 'DEBEN APROBAR', 'ORDENES_PAGO_POR_APROBAR': 'DEBO APROBAR'},
			o_empresaId = {'PACIFIC FREEZING COMPANY SAC': 20, 'MAI SHI GROUP SAC': 19, 'PACIFIC FARMS SAC': 11, 'PROVEEDORA DE SERVICIOS WAKA S.A.C': 31},
			o_localidadId = {'Lima': 1, 'Paita': 2, 'Sullana': 3, 'Chalacala': 4},
			o_localidadName = {'Lima': 'LIMA', 'Paita': 'PAITA', 'Sullana': 'SULLANA', 'Chalacala': 'CHALACALA'},
			o_colors = {'ORDENES_PAGO_POR_INGRESAR': '#ADD7F3', 'ORDENES_PAGO_PENDIENTES_POR_APROBAR': '#4C9ACD', 'ORDENES_PAGO_POR_APROBAR': '#4C9ACD', 'FONDOS_POR_SUSTENTAR': '#B2BABB'};

			for (o_estado in _ordenesPagoPendientes) {
				if (_ordenesPagoPendientes.hasOwnProperty(o_estado)) {
					o_estadoP = {id: 'id_' + o_estadoI, name: o_estadoName[o_estado], color: o_colors[o_estado]};
					o_empresaI = 0;

					for (o_empresa in _ordenesPagoPendientes[o_estado]) {
						if (_ordenesPagoPendientes[o_estado].hasOwnProperty(o_empresa)) {
							var o_idEmpresa = o_empresaId[o_empresa];
							o_empresaP = {id: o_estadoP.id + '_' + o_empresaI, name: o_empresa, parent: o_estadoP.id};
							pointsO.push(o_empresaP);
							o_localidadI = 0;

							for (o_localidad in _ordenesPagoPendientes[o_estado][o_empresa]) {
								if (_ordenesPagoPendientes[o_estado][o_empresa].hasOwnProperty(o_localidad)) {
									var o_idLocalidad = o_localidadId[o_localidad];
									o_localidadP = {id: o_empresaP.id + '_' + o_localidadI, name: '<a href="#" onclick="linkOrdenesPago('+o_idEmpresa+','+o_idLocalidad+')">' + o_localidadName[o_localidad] + '</a>', parent: o_empresaP.id, value: Math.round(+_ordenesPagoPendientes[o_estado][o_empresa][o_localidad])};
									pointsO.push(o_localidadP);
									o_localidadI = o_localidadI + 1;
								}
							}
							o_empresaI = o_empresaI + 1;
						}
					}
					pointsO.push(o_estadoP);
					o_estadoI = o_estadoI + 1;
				}
			}

		Highcharts.chart('container_dashboard_ordenes_pago', {

			series: [{
				drillUpButton: {
					text: '<< Anterior'
				},
				type: 'treemap',
				layoutAlgorithm: 'squarified',
				allowDrillToNode: true,
				animationLimit: 1000,
				dataLabels: {
					enabled: false,
					style: {
						fontSize: '15px'
					},
					useHTML: true
				},
				levelIsConstant: false,
				levels: [{
					level: 1,
					dataLabels: {
						enabled: true
					},
					borderWidth: 3
				}],
				data: pointsO
			}],
			title: {
				text: 'RESUMEN DE PENDIENTES EN LAS ÓRDENES DE PAGO',
				style: {
					fontSize: '20px',
					fontWeight: 'bold'
				}
			},
			lang: {
				viewFullscreen: 'Ver en pantalla completa',
				//printChart: 'Imprimir',
				downloadPDF: 'Descargar PDF'
			},
			exporting: {
				buttons: {
					contextButton: {
						menuItems: ['viewFullscreen', /*'printChart',*/ 'downloadPDF']
					}
				}
			}
		});

		function linkOrdenesPago(idEmpresa, idLocalidad) {
			var idEmpresaOrganizacion;

			if (idEmpresa == 20) // PFZ
			{
				if (idLocalidad == 1) // Lima
				{
					idEmpresaOrganizacion = 90;
				} else if (idLocalidad == 2) // Paita
				{
					idEmpresaOrganizacion = 91;
				}
			} else if (idEmpresa == 19) // MSG
			{
				if (idLocalidad == 1) // Lima
				{
					idEmpresaOrganizacion = 87;
				} else if (idLocalidad == 3) // Sullana
				{
					idEmpresaOrganizacion = 89;
				}
			} else if (idEmpresa == 11) // PFM
			{
				if (idLocalidad == 1) // Lima
				{
					idEmpresaOrganizacion = 44;
				} else if (idLocalidad == 4) // Chalacala
				{
					idEmpresaOrganizacion = 45;
				}
			} else if (idEmpresa == 31) // PSW
			{
				if (idLocalidad == 1) // Lima
				{
					idEmpresaOrganizacion = 138;
				} else if (idLocalidad == 2) // Paita
				{
					idEmpresaOrganizacion = 139;
				} else if (idLocalidad == 3) // Sullana
				{
					idEmpresaOrganizacion = 140;
				}
			}

			$.ajax({
					method: 'POST',
					url: '/main/wsg/ws/guardar-entorno-trabajo',
					data:{BP_iptEmpresa: idEmpresa, BP_iptEmpresaOrganizacion: idEmpresaOrganizacion}
				})
				.done(function(jsn) {
					if (jsn.status == 2) {
						_linkOrdenesPago = '#programacion/listado-ordenes-pago';
						newWindow = window.open(_linkOrdenesPago, '_blank');
					}
				});
		}
		/* FIN - DASHBOARD ORDENES PAGO */
	}

	if ($('#container_dashboard_programaciones').length) {
		/* INICIO - DASHBOARD PROGRAMACION */
		var _programacionesPendientes = JSON.parse('{{ programacionesPendientes }}');

		var pointsP = [],
			p_estadoP, p_estadoVal, p_estadoI = 0,
			p_estado, p_empresaP, p_empresaI, p_empresa, p_localidadP, p_localidadI, p_localidad,
			p_estadoName = {'PROGRAMACIONES_POR_COMPLETAR': 'DEBO COMPLETAR', 'PROGRAMACIONES_PENDIENTES_POR_COMPLETAR': 'DEBEN COMPLETAR'},
			p_empresaId = {'PACIFIC FREEZING COMPANY SAC': 20, 'MAI SHI GROUP SAC': 19, 'PACIFIC FARMS SAC': 11, 'PROVEEDORA DE SERVICIOS WAKA S.A.C': 31},
			p_localidadId = {'Lima': 1, 'Paita': 2, 'Sullana': 3, 'Chalacala': 4},
			p_localidadName = {'Lima': 'LIMA', 'Paita': 'PAITA', 'Sullana': 'SULLANA', 'Chalacala': 'CHALACALA'},
			p_colors = {'PROGRAMACIONES_POR_COMPLETAR': '#2ECC71', 'PROGRAMACIONES_PENDIENTES_POR_COMPLETAR': '#2ECC71'};

			for (p_estado in _programacionesPendientes) {
				if (_programacionesPendientes.hasOwnProperty(p_estado)) {
					p_estadoP = {id: 'id_' + p_estadoI, name: p_estadoName[p_estado], color: p_colors[p_estado]};
					p_empresaI = 0;

					for (p_empresa in _programacionesPendientes[p_estado]) {
						if (_programacionesPendientes[p_estado].hasOwnProperty(p_empresa)) {
							var p_idEmpresa = p_empresaId[p_empresa];
							p_empresaP = {id: p_estadoP.id + '_' + p_empresaI, name: p_empresa, parent: p_estadoP.id};
							pointsP.push(p_empresaP);
							p_localidadI = 0;

							for (p_localidad in _programacionesPendientes[p_estado][p_empresa]) {
								if (_programacionesPendientes[p_estado][p_empresa].hasOwnProperty(p_localidad)) {
									var p_idLocalidad = p_localidadId[p_localidad];
									p_localidadP = {id: p_empresaP.id + '_' + p_localidadI, name: '<a href="#" onclick="linkProgramacion('+p_idEmpresa+','+p_idLocalidad+')">' + p_localidadName[p_localidad] + '</a>', parent: p_empresaP.id, value: Math.round(+_programacionesPendientes[p_estado][p_empresa][p_localidad])};
									pointsP.push(p_localidadP);
									p_localidadI = p_localidadI + 1;
								}
							}
							p_empresaI = p_empresaI + 1;
						}
					}
					pointsP.push(p_estadoP);
					p_estadoI = p_estadoI + 1;
				}
			}

		Highcharts.chart('container_dashboard_programaciones', {

			series: [{
				drillUpButton: {
					text: '<< Anterior'
				},
				type: 'treemap',
				layoutAlgorithm: 'squarified',
				allowDrillToNode: true,
				animationLimit: 1000,
				dataLabels: {
					enabled: false,
					style: {
						fontSize: '15px'
					},
					useHTML: true
				},
				levelIsConstant: false,
				levels: [{
					level: 1,
					dataLabels: {
						enabled: true
					},
					borderWidth: 3
				}],
				data: pointsP
			}],
			title: {
				text: 'RESUMEN DE PROGRAMACIONES PENDIENTES',
				style: {
					fontSize: '20px',
					fontWeight: 'bold'
				}
			},
			lang: {
				viewFullscreen: 'Ver en pantalla completa',
				//printChart: 'Imprimir',
				downloadPDF: 'Descargar PDF'
			},
			exporting: {
				buttons: {
					contextButton: {
						menuItems: ['viewFullscreen', /*'printChart',*/ 'downloadPDF']
					}
				}
			}
		});

		function linkProgramacion(idEmpresa, idLocalidad) {
			var idEmpresaOrganizacion;

			if (idEmpresa == 20) // PFZ
			{
				if (idLocalidad == 1) // Lima
				{
					idEmpresaOrganizacion = 90;
				} else if (idLocalidad == 2) // Paita
				{
					idEmpresaOrganizacion = 91;
				}
			} else if (idEmpresa == 19) // MSG
			{
				if (idLocalidad == 1) // Lima
				{
					idEmpresaOrganizacion = 87;
				} else if (idLocalidad == 3) // Sullana
				{
					idEmpresaOrganizacion = 89;
				}
			} else if (idEmpresa == 11) // PFM
			{
				if (idLocalidad == 1) // Lima
				{
					idEmpresaOrganizacion = 44;
				} else if (idLocalidad == 4) // Chalacala
				{
					idEmpresaOrganizacion = 45;
				}
			} else if (idEmpresa == 31) // PSW
			{
				if (idLocalidad == 1) // Lima
				{
					idEmpresaOrganizacion = 138;
				} else if (idLocalidad == 2) // Paita
				{
					idEmpresaOrganizacion = 139;
				} else if (idLocalidad == 3) // Sullana
				{
					idEmpresaOrganizacion = 140;
				}
			}

			$.ajax({
					method: 'POST',
					url: '/main/wsg/ws/guardar-entorno-trabajo',
					data:{BP_iptEmpresa: idEmpresa, BP_iptEmpresaOrganizacion: idEmpresaOrganizacion}
				})
				.done(function(jsn) {
					if (jsn.status == 2) {
						_linkProgramaciones = '#programacion/listado-programacion';
						newWindow = window.open(_linkProgramaciones, '_blank');
					}
				});
		}
		/* FIN - DASHBOARD PROGRAMACION */
	}
	
		//-----------------------------------------------------------------------------------------------------------------------------
	
	function descargarAdjuntoItem(id){

			$.fileDownload('/noticias/wsg/procesos-registro-noticia/descargar-adjunto-item',{
				data:{idAdjunto: id},
				httpMethod: 'POST'
			});
	}
	
	
	//-----------------------------------------------------------------------------------------------------------------------------

	var startPage = function() {
		$("#noticia").trigger('click');
	}
</script>