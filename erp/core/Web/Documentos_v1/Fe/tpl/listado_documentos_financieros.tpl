<div class="mdl-grid mdl-grid--no-spacing">
	<div class="mdl-cell mdl-cell--6-col">
		<div class="mdl-cell mdl-cell--12-col">
			<h4 class="mdl-typography--text-left">
				Listado de documentos - Financieros
			</h4>
		</div>
	</div>

	<div class="mdl-cell mdl-cell--6-col">
		<div class="mdl-cell mdl-cell--12-col">
			<h4 class="mdl-typography--text-right">
				Rol: {{ tipoUsuarioFormat['ust_nombre'] }}
			</h4>
		</div>
	</div>

	<div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-shadow--2dp">
		<div class="mdl-grid">
			<div class="mdl-cell mdl-cell--12-col">
				<div id="gridListadoDocumentosFinancieros" class="k-grid-resizable-_ext"></div>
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

.por_aprobar_adm {
	background-color: #7BD6E3;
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
		<div class="six wide tablet four wide computer column">
			{% if !inhabilitar %}
				{% if tipoUsuario == 1 or tipoUsuario == 2 or tipoUsuario == 3 or tipoUsuario == 4 or tipoUsuario == 7 or tipoUsuario == 8 %} {# Si es Recepcionista, Propietario, Contador, Gerencial, Administrador de planta o Administrador #}
					<button type="button" id="LD_btnNuevoDocumento" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"><i class="material-icons">create_new_folder</i> Nuevo documento</button>
				{% endif %}
			{% endif %}
			{% if tipoUsuario == 1 %} {# Si es Recepcionista #}
				<button type="button" id="LD_btnNuevoCargoDocumento" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"><i class="material-icons">mail</i> Nuevo Cargo</button>
			{% endif %}
		</div>
		<div class="six wide tablet four wide computer column">
		</div>
		<div class="six wide tablet four wide computer column">
			<label class="category-label" for="tipoLista">Listar por documentos:</label>
			<select id="tipoLista">
				<option value="1"{% if listaTipo == 1 %} selected="selected"{% endif %}>Financieros</option>
				<option value="2"{% if listaTipo == 2 %} selected="selected"{% endif %}>Internos</option>
				<option value="3"{% if listaTipo == 3 %} selected="selected"{% endif %}>Servicios públicos</option>
				<option value="4"{% if listaTipo == 4 %} selected="selected"{% endif %}>Otros</option>
				<option value="5"{% if listaTipo == 5 %} selected="selected"{% endif %}>Notas</option>
			</select>
		</div>
		<div class="six wide tablet four wide computer right aligned column">
			<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="LD_btnDescargarDocumentosFinancieros"> <i class="material-icons">file_download</i> EXPORTAR A EXCEL</button>
		</div>
	</div>
  
</script>

<script type="text/javascript" charset="utf-8">

  kendo.culture("es-PE");

  var mainDataSourceListadoDocumentosFinancieros = new kendo.data.DataSource({
    transport: {
      read: {
        url: "/documentos/wsg/procesos-listado-documento/listado-documentos-financieros/",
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
    pageSize: 100,//100
    serverPaging: true,
    serverFiltering: true,
    serverSorting: true,
    schema: {
      data: 'data',
      total: 'count',
      model: {
        id: "id_documento",
        fields: {
        	id_documento: {type: "enums", editable: false},
        	tipo_documento: {type: "string", editable: false},
        	fondo_codigo: {type: "string", editable: false},
        	contiene: {type: "enums", editable: false},
        	estado: {type: "enums", editable: false},
        	estado_sunat: {type: "enums", editable: false},
        	ruc_dni: {type: "string", editable: false},
        	persona: {type: "string", editable: false},
        	serie: {type: "string", editable: false},
        	numero: {type: "string", editable: false},
        	f_emision: {type: "date", editable: false},
        	importe: {type: "enums", editable: false},
        	empresa: {type: "enums", editable: false},
        	area: {type: "string", editable: false},
        	localidad: {type: "string", editable: false},
        	semana: {type: "string", editable: false},
        	banco: {type: "string", editable: false},
        	detraccion: {type: "enums", editable: false},
        	retencion: {type: "enums", editable: false},
        	codigo_libro: {type: "string", editable: false},
        	correlativo: {type: "string", editable: false},
        	f_registro: {type: "date", editable: false},
        	h_registro: {type: "date", editable: false},
        	tipo_pago: {type: "string", editable: false},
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

  var grid = $("#gridListadoDocumentosFinancieros").kendoGrid({
    toolbar: kendo.template($("#tplTools").html()),
    dataSource: mainDataSourceListadoDocumentosFinancieros,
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
    /*sortable: {
      mode: "multiple",
      allowUnsort: true
    },*/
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
    //detailInit: detailDocumentoCuota,
    columns: [
      { field: "", width: "100px", template: "#= tool #", sortable: false},
      { field: "id_documento", title: '#',width:'100px', filterable: true},
      { field: "estado", title: 'Estado Doc.', width:'170px', template: "#= tpl_estado #", filterable: {ui: estadoFiltro}},
      { field: "estado_sunat", title: 'Estado Sunat', width:'120px', template: "#= tpl_estado_sunat #", filterable: false},
      { title: 'Notas', width:'80px', template: "#= tpl_estado_notas #", filterable: false},
      { field: "tipo_documento", title: 'Tipo D.',width:'200px', filterable: {ui: tipoDocumentoFiltro}},
      { field: "fondo_codigo", title: 'Fondo',width:'120px', filterable: true},
      { field: "tipo_pago", title: 'Tipo Pago', width:'150px', filterable: {ui: pagoFiltro}},
      { field: "ruc_dni", title: 'RUC/DNI',width:'150px', filterable: true},
      { field: "persona", title: 'Nombre Remitente', width:'200px'},
      { field: "serie", title: 'Serie', width:'150px', filterable: true},
      { field: "numero", title: 'Número', width:'150px', filterable: true},
      { field: "f_emision", title: 'Emisión', width:'150px', format:"{0:dd/MM/yyyy}", filterable: true},
      { field: "importe", title: 'Importe', width:'150px', filterable: false},
      { field: "detraccion", title: 'Detracción', width:'150px', filterable: false},
      { field: "retencion", title: 'Retención', width:'150px', filterable: false},
      { field: "importe_neto", title: 'Neteado', width:'150px', filterable: false},
      { field: "contiene", title: 'Es',width:'150px', filterable: {ui: contieneFiltro}},
      { field: "area", title: 'Área', width:'150px', filterable: true},
      { field: "localidad", title: 'Localidad',width:'150px', filterable: false},
      { field: "semana", title: 'Sem.',width:'150px', filterable: true},
      { field: "banco", title: 'Banco',width:'150px', filterable: {ui: bancoFiltro}},
      { field: "f_registro", title: 'F. Registro', width:'150px', format:"{0:dd/MM/yyyy}", filterable: true},
      { field: "h_registro", title: 'H. Registro', width:'150px', format:"{0:t}", filterable: false},
      { field: "codigo_libro", title: 'Cod. Libro', width:'150px', filterable: true},
      { field: "correlativo", title: 'Correlativo', width:'150px', filterable: true}
    ],
    editable: false,
    dataBound: function (e) {
      UpdateMDL();

		var _listadoDocumentosPendientes = JSON.parse('{{ listadoDocumentosPendientes }}');
		var dataView = this.dataSource.view();

		for (var i = 0; i < dataView.length; i++)
		{
			for (d_estado in _listadoDocumentosPendientes)
			{
				for (enumeracion in _listadoDocumentosPendientes[d_estado])
				{
					if(d_estado == 'DOCUMENTOS_POR_INGRESAR')
					{
						if(dataView[i].id_documento == _listadoDocumentosPendientes[d_estado][enumeracion])
						{
							var uid = dataView[i].uid;
							$("#gridListadoDocumentosFinancieros tbody").find("tr[data-uid=" + uid + "]").removeClass("k-alt");
							$("#gridListadoDocumentosFinancieros tbody").find("tr[data-uid=" + uid + "]").addClass("por_ingresar");
						}
					}
					else if(d_estado == 'DOCUMENTOS_POR_APROBAR' || d_estado == 'DOCUMENTOS_PENDIENTES_POR_APROBAR')
					{
						if(dataView[i].id_documento == _listadoDocumentosPendientes[d_estado][enumeracion])
						{
							var uid = dataView[i].uid;
							$("#gridListadoDocumentosFinancieros tbody").find("tr[data-uid=" + uid + "]").removeClass("k-alt");
							$("#gridListadoDocumentosFinancieros tbody").find("tr[data-uid=" + uid + "]").addClass("por_aprobar");
						}
					}
					else if(d_estado == 'DOCUMENTOS_POR_APROBAR_ADM' || d_estado == 'DOCUMENTOS_PENDIENTES_POR_APROBAR_ADM')
					{
						if(dataView[i].id_documento == _listadoDocumentosPendientes[d_estado][enumeracion])
						{
							var uid = dataView[i].uid;
							$("#gridListadoDocumentosFinancieros tbody").find("tr[data-uid=" + uid + "]").removeClass("k-alt");
							$("#gridListadoDocumentosFinancieros tbody").find("tr[data-uid=" + uid + "]").addClass("por_aprobar_adm");
						}
					}
					else if(d_estado == 'DOCUMENTOS_POR_VERIFICAR' || d_estado == 'DOCUMENTOS_PENDIENTES_POR_VERIFICAR')
					{
						if(dataView[i].id_documento == _listadoDocumentosPendientes[d_estado][enumeracion])
						{
							var uid = dataView[i].uid;
							$("#gridListadoDocumentosFinancieros tbody").find("tr[data-uid=" + uid + "]").removeClass("k-alt");
							$("#gridListadoDocumentosFinancieros tbody").find("tr[data-uid=" + uid + "]").addClass("por_verificar");
						}
					}
					else if(d_estado == 'DOCUMENTOS_POR_PROGRAMAR' || d_estado == 'DOCUMENTOS_PENDIENTES_POR_PROGRAMAR')
					{
						if(dataView[i].id_documento == _listadoDocumentosPendientes[d_estado][enumeracion])
						{
							var uid = dataView[i].uid;
							$("#gridListadoDocumentosFinancieros tbody").find("tr[data-uid=" + uid + "]").removeClass("k-alt");
							$("#gridListadoDocumentosFinancieros tbody").find("tr[data-uid=" + uid + "]").addClass("por_programar");
						}
					}
					else if(d_estado == 'DOCUMENTOS_POR_REGULARIZAR')
					{
						if(dataView[i].id_documento == _listadoDocumentosPendientes[d_estado][enumeracion])
						{
							var uid = dataView[i].uid;
							$("#gridListadoDocumentosFinancieros tbody").find("tr[data-uid=" + uid + "]").removeClass("k-alt");
							$("#gridListadoDocumentosFinancieros tbody").find("tr[data-uid=" + uid + "]").addClass("por_regularizar");
						}
					}
				}
			}
		}

      $('.LD_linkIngresarDocumento').click(function(e){
      	e.preventDefault();
      	var _idDocumento = $(this).data('iddocumento');

      	MainDialog({
          tipo: 'confirm',
          titulo: 'Precaución!',
          contenido: 'Esta por ingresar el documento. ¿Desea continuar?',
          idDialog: '#BP_DialogConfirm',
          botones:{
            aceptar: {
              idAceptar: '#BP_btnDialogConfirmar',
              visible: true,
              click: function(){
                $.ajax({
                  method: 'POST',
                  url: '/documentos/wsg/procesos-listado-documento/ingresar-documento',
                  data: {idDocumento: _idDocumento}
                })
                .done(function(jsn){
                  mainDataSourceListadoDocumentosFinancieros.read();
                });
              }
            },
            cancelar: {
              idCancelar: '#BP_btnDialogCancelar'
            }
          }
        });
      });

      $('.LD_linkAprobarDocumento').click(function(e){
      	e.preventDefault();
      	var _idDocumento = $(this).data('iddocumento');

      	MainDialog({
          tipo: 'confirm',
          titulo: 'Precaución!',
          contenido: 'Esta por aprobar el documento. ¿Desea continuar?',
          idDialog: '#BP_DialogConfirm',
          botones:{
            aceptar: {
              idAceptar: '#BP_btnDialogConfirmar',
              visible: true,
              click: function(){
                $.ajax({
                  method: 'POST',
                  url: '/documentos/wsg/procesos-listado-documento/aprobar-documento',
                  data: {idDocumento: _idDocumento}
                })
                .done(function(jsn){
                  mainDataSourceListadoDocumentosFinancieros.read();
                });
              }
            },
            cancelar: {
              idCancelar: '#BP_btnDialogCancelar'
            }
          }
        });
      });

      $('.LD_linkDesaprobarDocumento').click(function(e){
      	e.preventDefault();
      	var _idDocumento = $(this).data('iddocumento');

      	MainDialog({
          tipo: 'prompt',
          titulo: 'Desaprobar documento',
          tipoContenido: 'ajax',
          idDialog: '#BP_DialogPromptMedium',
          contenido: {
            url: '/documentos/wsg/procesos-listado-documento/contenido-desaprobar-documento',
            datos: {idDocumento: _idDocumento},
            frmAjx:{
              idFrm: '#LD_frmDesaprobarDocumento',
              success: function (data){
	              if(data.status == 1)
	              {
	                if(data.error.LD_motivo !== undefined && data.error.LD_motivo != '')
	                {
	                  SetErrMDL('#LD_motivo', false);
	                }
	              }
	              else if(data.status == 2)
	              {
	                mainDataSourceListadoDocumentosFinancieros.read();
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
      
      $('.LD_linkAprobarAdmDocumento').click(function(e){
      	e.preventDefault();
      	var _idDocumento = $(this).data('iddocumento');

      	MainDialog({
          tipo: 'confirm',
          titulo: 'Precaución!',
          contenido: 'Esta por aprobar el documento. ¿Desea continuar?',
          idDialog: '#BP_DialogConfirm',
          botones:{
            aceptar: {
              idAceptar: '#BP_btnDialogConfirmar',
              visible: true,
              click: function(){
                $.ajax({
                  method: 'POST',
                  url: '/documentos/wsg/procesos-listado-documento/aprobar-adm-documento',
                  data: {idDocumento: _idDocumento}
                })
                .done(function(jsn){
                  mainDataSourceListadoDocumentosFinancieros.read();
                });
              }
            },
            cancelar: {
              idCancelar: '#BP_btnDialogCancelar'
            }
          }
        });
      });
      
      $('.LD_linkDesaprobarAdmDocumento').click(function(e){
      	e.preventDefault();
      	var _idDocumento = $(this).data('iddocumento');

      	MainDialog({
          tipo: 'prompt',
          titulo: 'Desaprobar documento',
          tipoContenido: 'ajax',
          idDialog: '#BP_DialogPromptMedium',
          contenido: {
            url: '/documentos/wsg/procesos-listado-documento/contenido-desaprobar-adm-documento',
            datos: {idDocumento: _idDocumento},
            frmAjx:{
              idFrm: '#LD_frmDesaprobarAdmDocumento',
              success: function (data){
	              if(data.status == 1)
	              {
	                if(data.error.LD_motivo !== undefined && data.error.LD_motivo != '')
	                {
	                  SetErrMDL('#LD_motivo', false);
	                }
	              }
	              else if(data.status == 2)
	              {
	                mainDataSourceListadoDocumentosFinancieros.read();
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

      $('.LD_linkVerificarDocumento').click(function(e){
      	e.preventDefault();
      	var _idDocumento = $(this).data('iddocumento');

      	MainDialog({
          tipo: 'confirm',
          titulo: 'Precaución!',
          contenido: 'Esta por verificar el documento. Recuerde que tiene que realizar los cálculos de detracción, retención o percepción en caso de que lo amerite. ¿Desea continuar?',
          idDialog: '#BP_DialogConfirm',
          botones:{
            aceptar: {
              idAceptar: '#BP_btnDialogConfirmar',
              visible: true,
              click: function(){
                $.ajax({
                  method: 'POST',
                  url: '/documentos/wsg/procesos-listado-documento/verificar-documento',
                  data: {idDocumento: _idDocumento}
                })
                .done(function(jsn){
                  mainDataSourceListadoDocumentosFinancieros.read();
                });
              }
            },
            cancelar: {
              idCancelar: '#BP_btnDialogCancelar'
            }
          }
        });
      });

      $('.LD_linkAnularDocumento').click(function(e){
      	e.preventDefault();
      	var _idDocumento = $(this).data('iddocumento');

      	MainDialog({
          tipo: 'prompt',
          titulo: 'Anular documento',
          tipoContenido: 'ajax',
          idDialog: '#BP_DialogPromptMedium',
          contenido: {
            url: '/documentos/wsg/procesos-listado-documento/contenido-anular-documento',
            datos: {idDocumento: _idDocumento},
            frmAjx:{
              idFrm: '#LD_frmAnularDocumento',
              success: function (data){
	              if(data.status == 1)
	              {
	                if(data.error.LD_motivo !== undefined && data.error.LD_motivo != '')
	                {
	                  SetErrMDL('#LD_motivo', false);
	                }
	              }
	              else if(data.status == 2)
	              {
	                mainDataSourceListadoDocumentosFinancieros.read();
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

      $('.LD_linkProgramarDocumento').click(function(e){
      	e.preventDefault();
      	var _idDocumento = $(this).data('iddocumento');

      	MainDialog({
          tipo: 'confirm',
          titulo: 'Precaución!',
          contenido: 'Esta por programar el documento. ¿Desea continuar?',
          idDialog: '#BP_DialogConfirm',
          botones:{
            aceptar: {
              idAceptar: '#BP_btnDialogConfirmar',
              visible: true,
              click: function(){
                $.ajax({
                  method: 'POST',
                  url: '/documentos/wsg/procesos-listado-documento/programar-documento',
                  data: {idDocumento: _idDocumento}
                })
                .done(function(jsn){
                  mainDataSourceListadoDocumentosFinancieros.read();
                });
              }
            },
            cancelar: {
              idCancelar: '#BP_btnDialogCancelar'
            }
          }
        });
      });

      $('.LD_linkCancelarDocumento').click(function(e){
      	e.preventDefault();
      	var _idDocumento = $(this).data('iddocumento');

      	MainDialog({
          tipo: 'prompt',
          titulo: 'Cancelar documento',
          tipoContenido: 'ajax',
          idDialog: '#BP_DialogPromptMedium',
          contenido: {
            url: '/documentos/wsg/procesos-listado-documento/contenido-cancelar-documento',
            datos: {idDocumento: _idDocumento},
            frmAjx:{
              idFrm: '#LD_frmCancelarDocumento',
              success: function (data){
	              if(data.status == 1)
	              {
	                if(data.error.LD_motivo !== undefined && data.error.LD_motivo != '')
	                {
	                  SetErrMDL('#LD_motivo', false);
	                }
	              }
	              else if(data.status == 2)
	              {
	                mainDataSourceListadoDocumentosFinancieros.read();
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

      $('.LD_linkEliminarDocumento').click(function(e){
        e.preventDefault();
        var _idDocumento = $(this).data('iddocumento');

        MainDialog({
          tipo: 'confirm',
          titulo: 'Advertencia!',
          contenido: '¿Desea eliminar la orden de servicio junto a los items que estan en petición?.',
          idDialog: '#BP_DialogConfirm',
          botones: {
            aceptar: {
              idAceptar: '#BP_btnDialogConfirmar',
              visible: true,
              click: function(){
                $.ajax({
                  method: 'POST',
                  url: '/documentos/wsg/procesos-listado-documento/eliminar-documento',
                  data: {idDocumento: _idDocumento}
                })
                .done(function(jsn){
                  mainDataSourceListadoDocumentosFinancieros.read();
                });
              }
            },
            cancelar: {
              idCancelar: '#BP_btnDialogCancelar'
            }
          }
        });
      });

      $('.LD_linkRegularizarDocumento').click(function(e){
      	e.preventDefault();

      	var _idDocumento = $(this).data('iddocumento');

      	MainDialog({
          tipo: 'prompt',
          titulo: 'Regularizar documento',
          tipoContenido: 'ajax',
          idDialog: '#BP_DialogPromptXlarge',
          contenido: {
            url: '/documentos/wsg/procesos-listado-documento/contenido-regularizar-documento/',
            datos: {idDocumento: _idDocumento},
            frmAjx:{
              idFrm: '#MD_frmRegularizarDocumento',
              success: function (data){
              	if(data.status == 1)
              	{
					if(data.error.RD_iptTipoDocumento !== undefined && data.error.RD_iptTipoDocumento != '')
					{
						SetErrMDL('#RD_iptTipoDocumento', false);
					}
					if(data.error.error_tipo_documento !== undefined && data.error.error_tipo_documento != '')
					{
						alert(data.error.error_tipo_documento);
					}
					if(data.error.RD_iptSerieDocumento !== undefined && data.error.RD_iptSerieDocumento != '')
					{
						SetErrMDL('#RD_iptSerieDocumento', false);
					}
					if(data.error.RD_iptNumeroDocumento !== undefined && data.error.RD_iptNumeroDocumento != '')
					{
						SetErrMDL('#RD_iptNumeroDocumento', false);
					}
					if(data.error.RD_iptFechaEmision !== undefined && data.error.RD_iptFechaEmision != '')
					{
						SetErrMDL('#RD_iptFechaEmision', true, true);
					}
					if(data.error.RD_iptFechaVencimiento !== undefined && data.error.RD_iptFechaVencimiento != '')
					{
						SetErrMDL('#RD_iptFechaVencimiento', true, true);
					}
					if(data.error.RD_iptEstadoDocumento !== undefined && data.error.RD_iptEstadoDocumento != '')
					{
						SetErrMDL('#RD_iptEstadoDocumento', false);
					}
					if(data.error.RD_iptContiene !== undefined && data.error.RD_iptContiene != '')
					{
						SetErrMDL('#RD_iptContiene', false);
					}
              	}
	              else if(data.status == 2)
	              {
	                mainDataSourceListadoDocumentosFinancieros.read();
	              }
              }
            },
            success: function(){
              UpdateMDL();
            }
          },
          botones:{
      			aceptar:{
      				idAceptar: '#BP_btnDialogPromptXlargeActualizar',
      				texto: 'Registrar',
      				visible: true
      			},
      			cancelar:{
      				idCancelar: '#BP_btnDialogPromptXlargeCancelar',
      				texto: 'Cerrar'
      			}
      		}
        });
      });
      
		$('.LD_linkAdjuntarNotas').click(function(e){
			
			var _idDocumento = $(this).data('iddocumento');
			var _ruc = $(this).data('ruc');
			
			e.preventDefault();

			MainDialog({
				tipo: 'prompt',
				titulo: 'Buscar notas crédito / débito',
				tipoContenido: 'ajax',
				idDialog: '#BP_DialogPromptMedium',
				contenido:
				{
					url: '/documentos/wsg/procesos-listado-documento/contenido-buscar-notas/',
					datos: {idDocumento: _idDocumento, ruc: _ruc},          
					success: function(){
						UpdateMDL();

						$('.LD_btnVerDocumento').click(function(e){
							e.preventDefault();
							
							var _idDocumento = $(this).data('idnota');

							MainDialog({
								tipo: 'prompt',
								titulo: 'Ver documento',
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
						
						$('.LD_btnAsignarNota').click(function(e){
							e.preventDefault();

							var _idNota = $(this).data('idnota');
							var _idDocumento = $(this).data('iddocumento');

							MainDialog({
								tipo: 'prompt',
								titulo: 'Aplicar nota crédito / débito',
								tipoContenido: 'ajax',
								idDialog: '#BP_DialogPromptSmall',
								contenido: {
									url: '/documentos/wsg/procesos-listado-documento/contenido-aplicar-nota',
									datos: {idDocumento: _idDocumento, idNota: _idNota},
									frmAjx:{
										idFrm: '#AN_frmAplicarNota',
										success: function (data){
											if(data.status == 1)
											{
												if(data.error !== undefined && data.error != '')
												{
													alert(data.error);
												}
											}
											else if(data.status == 2)
											{
												mainDataSourceListadoDocumentosFinancieros.read();
												AJS.dialog2("#BP_DialogPromptMedium").hide();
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
						
						$('.LD_btnQuitarNota').click(function(e){
							e.preventDefault();

							var _idNota = $(this).data('idnota');
							var _idDocumento = $(this).data('iddocumento');

							MainDialog({
								tipo: 'prompt',
								titulo: 'Quitar nota crédito / débito',
								tipoContenido: 'ajax',
								idDialog: '#BP_DialogPromptSmall',
								contenido: {
									url: '/documentos/wsg/procesos-listado-documento/contenido-quitar-nota',
									datos: {idDocumento: _idDocumento, idNota: _idNota},
									frmAjx:{
										idFrm: '#QN_frmQuitarNota',
										success: function (data){
											if(data.status == 1)
											{
												if(data.error !== undefined && data.error != '')
												{
													alert(data.error);
												}
											}
											else if(data.status == 2)
											{
												mainDataSourceListadoDocumentosFinancieros.read();
												AJS.dialog2("#BP_DialogPromptMedium").hide();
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
					}
				},
				botones: 
				{
					aceptar:
					{
						idAceptar: '#BP_btnDialogPromptMediumActualizar',
						visible: false
					},
					cancelar:
					{
						idCancelar: '#BP_btnDialogPromptMediumCancelar'
					}
				}
			});
		});
    }
  }).data("kendoGrid");

	function detailDocumentoCuota(e){

    detailDataSourceListadoDocumentoCuota = new kendo.data.DataSource({
      transport: {
        read: {
          url: "/documentos/wsg/procesos-listado-documento-cuota/listado-documento-cuota/",
          dataType: "jsonp",
          type:'post',
          data:{idDocumento: e.data.id_documento}
        }
      },
      pageSize: 40,
      schema: {
        data: 'data'
      }
    });

    $("<div/>").appendTo(e.detailCell).kendoGrid({
      dataSource: detailDataSourceListadoDocumentoCuota,
      scrollable: false,
      autoBind: true,
      columns: [
      	{ field: "", width: "50px", template: "#= tool_cuota #", sortable: false},
      	{ field: 'numero', title: 'Número Cuota', width: '80px'},
        { field: 'forma', title: 'Forma Cuota', width: '80px'},
        { field: 'monto_actual', title: 'Monto Actual', width: '80px'},
        { field: 'porcentaje', title: 'Porcentaje', width: '80px'},
        { field: 'monto', title: 'Monto Cuota', width: '80px'},
        { field: 'monto_restante', title: 'Monto Restante', width: '80px'},
        { field: 'semana', title: 'Semana Programada', width: '100px'},
        { field: 'estado', title: 'Estado', template: "#= tpl_estado_cuota #", width: '100px'}
      ],
      dataBound: function(){
        UpdateMDL();

        $('.LC_linkEditarCuota').click(function(e){
          e.preventDefault();

          _idDocumento = $(this).data('iddocumento');
          _idDocumentoCuota = $(this).data('iddocumentocuota');

          MainDialog({
            tipo: 'prompt',
            titulo: 'Editar cuota de pago',
            tipoContenido: 'ajax',
            idDialog: '#BP_DialogPromptMedium',
            contenido: {
              url: '/documentos/wsg/procesos-listado-documento-cuota/contenido-editar-cuota/',
              datos: {idDocumento: _idDocumento, idDocumentoCuota: _idDocumentoCuota},
              frmAjx:{
	              idFrm: '#LC_frmEditarCuota',
	              success: function (data){
	                if (data.status == 1)
	                {
	                  $.each(data.error, function(i, val){
	                    SetErrMDL('#' + i, false);
	                    console.log(i);
	                  });
	                }

	                if(data.status == 2)
	                {
	                  detailDataSourceListadoDocumentoCuota.read();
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

    });
  }

  function estadoFiltro(element) {
    element.kendoDropDownList({
      dataSource:{
        transport: {
          read: {
            dataType: "json",
            url: "/documentos/wsg/procesos-listado-documento/json-estados/"
          }
        }
      },
      dataTextField: "name",
      dataValueField: "id",
      optionLabel: "-- Seleccione --"
    });
  }
  
  function pagoFiltro(element) {
    element.kendoDropDownList({
      dataSource:{
        transport: {
          read: {
            dataType: "json",
            url: "/documentos/wsg/procesos-listado-documento/json-pagos/"
          }
        }
      },
      dataTextField: "name",
      dataValueField: "id",
      optionLabel: "-- Seleccione --"
    });
  }

  function contieneFiltro(element) {
    element.kendoDropDownList({
      dataSource:{
        transport: {
          read: {
            dataType: "json",
            url: "/documentos/wsg/procesos-listado-documento/json-contiene/"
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
            url: "/documentos/wsg/procesos-listado-documento/json-bancos/"
          }
        }
      },
      dataTextField: "name",
      dataValueField: "id",
      optionLabel: "-- Seleccione --"
    });
  }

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

  var startPage = function() {
  	
  	// -------------- Datos Session - Modulo ---------------------- //
		$("#Session_Permiso").text('{{ SessionPermiso }}');
		$("#Session_SubModulo").text('{{ SessionSubModulo }}');
		$("#Session_Modulo").text('{{ SessionModulo }}');

	$("#tipoLista").kendoDropDownList();

    $('#tipoLista').change(function(e){
      var _idTipoLista = $(this).val();
      $.ajax({
        method: 'POST',
        url: '/documentos/wsg/procesos-listado-documento/asignar-tipo-listado',
        data:{idTipoLista: _idTipoLista}
      })
      .done(function(jsn){
        location.href = '#documentos/listado-documentos/tipo-lista-' + _idTipoLista;
      });

    });

    $('#LD_btnNuevoDocumento').click(function(e){
      e.preventDefault();
      location.href = '/#documentos/registro-documento';
    });

    $('#LD_btnNuevoCargoDocumento').click(function(e){
      e.preventDefault();
      location.href = '/#documentos/registro-cargo-documento';
    });

	$("#LD_btnDescargarDocumentosFinancieros").click(function(e){
 	  e.preventDefault();

	  var _linkDescargaXls = '/documentos/wsg/procesos-listado-documento/descargar-excel-documentos-financieros/';

	  if(_linkDescargaXls !== undefined || _linkDescargaXls != '')
	  {
	    newWindow = window.open(_linkDescargaXls, '_blank');

	    if (newWindow == null || typeof(newWindow)=='undefined') {
	      MainDialog({
	   	    tipo: 'alert',
	        titulo: 'Advertencia!',
	        contenido: 'Al parecer su navegador tiene bloqueado las ventanas emergentes.<br/><br/> Pruebe abriendo el siguiente link para la descarga: <a href="'+_linkDescargaXls+'" target="_blank"></a>',
	        idDialog: '#BP_DialogAlert',
	        botones: {
	      	  aceptar: {
	            idAceptar: '#BP_btnDialogAceptar'
	          }
	        }
	      });
	    }
	    else
	    {
	  	  newWindow.focus();
	    }
	  }
	});
  }

</script>