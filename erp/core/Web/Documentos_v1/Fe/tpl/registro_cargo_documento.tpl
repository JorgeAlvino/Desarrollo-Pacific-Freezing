<form class="mdl-grid" name="frm" id="CD_frmCargoDocumento" action="/documentos/wsg/procesos-registro-cargo/guardar-cargo-documento" method="post">

	<div class="mdl-cell mdl-cell--6-col">
		<h4 class="mdl-typography--text-left">
			Registro de cargo
		</h4>
	</div>

	<div class="mdl-cell mdl-cell--6-col">
		<h4 class="mdl-typography--text-right">
			<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="CD_btnVolver"> <i class="material-icons">undo</i>Volver</button>
		</h4>
	</div>

	<div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
		<div class="mdl-grid mdl-grid--no-margin_ext">    	
			<div class="mdl-cell mdl-cell--12-col mdl-list">
				<div class="mdl-list__item mdl-list__item--two-line">
					<span class="mdl-list__item-primary-content" id="CD_infoColaborador">
						<i class="material-icons mdl-list__item-avatar">person</i>
						<span>Seleccione un colaborador</span>
						<span class="mdl-list__item-sub-title">-----</span>
					</span>
					<span class="mdl-list__item-secondary-content">
						<button class="mdl-button mdl-js-button mdl-button--icon mdl-button--mini-fab mdl-button--colored" id="CD_btnDialogSelectTrabajador"><i class="material-icons">search</i></button>	    	    
					</span>
				</div>
				<input type="hidden" name="CD_iptIdColaborador" id="CD_iptIdColaborador">
				<p class="mdl-color-error-_ext" id="CD_msgIdColaborador"></p>
			</div>    	
		</div>
	</div>

	<div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
		<div class="mdl-grid mdl-grid--no-margin_ext">    	
			<div class="mdl-cell mdl-cell--12-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
					<textarea class="mdl-textfield__input" type="text" rows= "4"  name="CD_iptComentarioCargo" id="CD_iptComentarioCargo" ></textarea>
					<label class="mdl-textfield__label" for="CD_iptComentarioCargo">Comentario</label>
					<span class="mdl-textfield__error">Ingrese el comentario</span>	
				</div>
			</div>
		</div>
	</div>

	<div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card  mdl-card-_ext mdl-shadow--2dp mdl-grid">
		<div class="mdl-grid">
			<div class="mdl-cell mdl-cell--6-col">
				<h4 class="mdl-typography--text-left">
					<button type="button" id="CD_btnListaAgregarDocumentos" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"> <i class="material-icons">add_box</i>Agregar documentos</button>
				</h4>
			</div>

			<div class="mdl-cell mdl-cell--6-col">
				<h4 class="mdl-typography--text-right">
					<button type="submit" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"><i class="material-icons">save</i> Guardar cargo</button> 
				</h4>
			</div>

			<div id="gridDetalleCargo"></div>
		</div>
	</div>
</form>

<script type="text/javascript" charset="utf-8">

	kendo.culture("es-PE");

	var dataSourceDetalleCargo = new kendo.data.DataSource({
		transport: {
			read: {
				url: "/documentos/wsg/procesos-registro-cargo/lista-detalle-cargo-prepare/",
				dataType: "jsonp",
				type:'post'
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
					serie: {type: "string", editable: false},
					codigo: {type: "string", editable: false},
					ruc_dni: {type: "string", editable: false},
					persona: {type: "string", editable: false},
					importe: {type: "enums", editable: false},
					empresa: {type: "enums", editable: false},
					area: {type: "string", editable: false},
					localidad: {type: "string", editable: false},
					estado: {type: "enums", editable: false},
					f_registro: {type: "date", editable: false},
					h_registro: {type: "date", editable: false}
				}
			}
		}
	});

	var grid = $("#gridDetalleCargo").kendoGrid({
		dataSource: dataSourceDetalleCargo,
		height: 590,
		sortable: false,
		pageable: {
			refresh: true,
			buttonCount: 5
		},
		columns: [
			{ field: "", width: "50px", template: "#= tool #", sortable: false},
			{ field: "id_documento", title: '#', width:'60px'},
			{ field: "estado", title: 'Estado', width:'120px', template: "#= tpl_estado #", filterable: false},
			{ field: "tipo_documento", title: 'Tipo D.',width:'120px', filterable: false},
			{ field: "serie", title: 'Serie', width:'80px', filterable: false},
			{ field: "codigo", title: 'Código	', width:'120px', filterable: false},
			{ field: "ruc_dni", title: 'RUC/DNI', width:'120px', filterable: false},
			{ field: "persona", title: 'Empresa/Persona', width:'250px', filterable: false},
			{ field: "importe", title: 'Importe', width:'100px', filterable: false},
			{ field: "area", title: 'Área', width:'100px', filterable: false},
			{ field: "f_registro", title: 'F. Registro', width:'120px', format:"{0:dd/MM/yyyy}", filterable: true},
		],
		dataBound: function () {
			UpdateMDL();

			$('.CD_lnkVistaDocumento').click(function(e){
				e.preventDefault();
				var _idDocumento = $(this).data('iddocumento');

				MainDialog({
					tipo: 'prompt',
					titulo: 'Vista documento',
					tipoContenido: 'ajax',
					idDialog: '#BP_DialogPromptXlarge',
					contenido:{
						url: '/documentos/wsg/procesos-listado-documento/contenido-ver-documento',
						datos: {idDocumento: _idDocumento},
						success: function(){
							UpdateMDL();
						}
					},
					botones:{
						aceptar:{
							idAceptar: '#BP_btnDialogPromptXlargeActualizar',
							visible: false
						},
						cancelar:{
							idCancelar: '#BP_btnDialogPromptXlargeCancelar',
							texto: 'Cerrar'
						}
					}
				});
			});

			$('.CD_lnkQuitarDocumento').click(function(e){
				e.preventDefault();
				var _idDocumento = $(this).data('iddocumento');

				MainDialog({
					tipo: 'confirm',
					titulo: 'Precaución!',
					contenido: 'Esta por quitar el documento. ¿Desea continuar?',
					idDialog: '#BP_DialogConfirm',
					botones:{
						aceptar: {
							idAceptar: '#BP_btnDialogConfirmar',
							visible: true,
							click: function(){
								$.ajax({
									method: 'POST',
									url: '/documentos/wsg/procesos-registro-cargo/quitar-documento-cargo',
									data: {idDocumento: _idDocumento}
								})
								.done(function(jsn){
									dataSourceDetalleCargo.read();                      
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
		
		// -------------- Datos Session - Modulo ---------------------- //
		$("#Session_Permiso").text('{{ SessionPermiso }}');
		$("#Session_SubModulo").text('{{ SessionSubModulo }}');
		$("#Session_Modulo").text('{{ SessionModulo }}');
  
		$('#CD_btnListaAgregarDocumentos').click(function(e){
			e.preventDefault();

			MainDialog({
				tipo: 'prompt',
				titulo: 'Seleccione documentos para el cargo',
				tipoContenido: 'ajax',
				idDialog: '#BP_DialogPromptXlarge',
				contenido: {
					url: '/documentos/wsg/procesos-registro-cargo/listado-documentos-registrados/',
					datos: {},
					frmAjx:{
						idFrm: '#CD_frmAgregarDocumentosCargo',
						success: function (data){
							if (data.status == 1)
							{
								if(data.error.OA_iptCantidadEdit !== undefined && data.error.OA_iptCantidadEdit != '')
								{
									SetErrMDL('#OA_iptCantidadEdit', false);
								}
								if(data.error.OA_iptNombreProductoEdit !== undefined && data.error.OA_iptNombreProductoEdit != '')
								{
									SetErrMDL('#OA_iptNombreProductoEdit', false);
								}
							}
							else if(data.status == 2)
							{
								dataSourceDetalleCargo.read();
							}
						}
					},
					success: function(){
						UpdateMDL();

						var dataSourceListaDocumentos = new kendo.data.DataSource({
							transport: {
								read:
								{
									url: "/documentos/wsg/procesos-registro-cargo/lista-documentos-propietario/",
									dataType: "jsonp",
									type:'post'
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
										serie: {type: "string", editable: false},
										codigo: {type: "string", editable: false},
										ruc_dni: {type: "string", editable: false},
										persona: {type: "string", editable: false},
										importe: {type: "enums", editable: false},
										empresa: {type: "enums", editable: false},
										area: {type: "string", editable: false},
										localidad: {type: "string", editable: false},
										estado: {type: "enums", editable: false},
										f_registro: {type: "date", editable: false},
										h_registro: {type: "date", editable: false}
									}
								}
							}
						});

						var gridDocumentos = $("#gridListadoDocumentosParaCargo").kendoGrid({
							dataSource: dataSourceListaDocumentos,
							height: 550,
							sortable: false,
							pageable: {
								refresh: true,
								buttonCount: 5
							},
							persistSelection: true,
							change: onChange,
							columns: [
								{ selectable: true, width: "50px" },
								{ field: "id_documento", title: '#', width:'60px'},
								{ field: "estado", title: 'Estado', width:'120px', template: "#= tpl_estado #", filterable: false},
								{ field: "tipo_documento", title: 'Tipo D.',width:'120px', filterable: false},
								{ field: "serie", title: 'Serie', width:'80px', filterable: false},
								{ field: "codigo", title: 'Código	', width:'120px', filterable: false},
								{ field: "ruc_dni", title: 'RUC/DNI', width:'120px', filterable: false},
								{ field: "persona", title: 'Empresa/Persona', width:'250px', filterable: false},
								{ field: "importe", title: 'Importe', width:'100px', filterable: false},
								{ field: "area", title: 'Área', width:'100px', filterable: false},
								{ field: "f_registro", title: 'F. Registro', width:'120px', format:"{0:dd/MM/yyyy}", filterable: true},
							],
							dataBound: function () {
								UpdateMDL();
							}
						}).data("kendoGrid");
					}
				},
				botones: {
					aceptar: {
						idAceptar: '#BP_btnDialogPromptXlargeActualizar',
						visible: true,
						texto: 'Agregar',
						click: function(){
							console.log('click en agregar');
						}
					},
					cancelar: {
						idCancelar: '#BP_btnDialogPromptXlargeCancelar'
					}
				}
			});
		});

		function onChange(arg) 
		{
			$('#CD_iptIdsDocumentos').val(this.selectedKeyNames().join(","));
		}

		$('#CD_btnDialogSelectTrabajador').click(function(e){
			e.preventDefault();

			MainDialog({
				tipo: 'prompt',
				titulo: 'Seleccione al colaborador',
				tipoContenido: 'ajax',
				idDialog: '#BP_DialogPromptMedium',
				contenido: {
					url: '/documentos/ws/lista-colaboradores/',
					datos: {tipo: 'SUPERVISOR_COLABORADOR'},
					success: function(){
						var options = {
							valueNames: [ 'nombre', 'dni' ]
						};

						var hackerList = new List('CD_dialogContentSelectColaborador', options);

						UpdateMDL();

						$('#CD_iptBuscarColaborador').focus();

						$('.CD_btnSelectColaborador').click(function(e){
							e.preventDefault();
							var _nombres = $(this).data('nombres');
							var _dni = $(this).data('dni');
							var _area = $(this).data('area');
							var _cargo = $(this).data('cargo');
							var _id = $(this).data('id');

							$('#CD_infoColaborador').html('<i class="material-icons mdl-list__item-avatar">person</i><span>'+_nombres+' <small>DNI: '+_dni+'</small></span><span class="mdl-list__item-sub-title">'+_area+' / '+_cargo+'</span>');
							AJS.dialog2("#BP_DialogPromptMedium").hide();
							$('#CD_iptIdColaborador').val(_id);
							$('#CD_msgIdColaborador').html('');              
						});
					}
				},
				botones: {
					aceptar: {
						idAceptar: '#BP_btnDialogPromptMediumActualizar',
						visible: false
					},
					cancelar: {
						idCancelar: '#BP_btnDialogPromptMediumCancelar',
						texto: 'Cerrar'
					}
				}
			});
		});

		$('#CD_btnVolver').click(function(e){
			e.preventDefault();
			location.href = '/#documentos/listado-cargos-documento';
		});

	    $('#CD_frmCargoDocumento').ajaxForm({
			dataType: 'json',
			success: function (data){
				if(data.status == 1)
				{
					if(data.error.detalle_cargo !== undefined && data.error.detalle_cargo != '')
					{
						alert(data.error.detalle_cargo);
					}
					if(data.error.CD_iptIdColaborador !== undefined && data.error.CD_iptIdColaborador != '')
					{
						alert(data.error.CD_iptIdColaborador);
					}
				}
				else if (data.status == 2){
					location.href = '/#documentos/listado-cargos-documento';
				}
			}
		});
	}
</script>