<div class="mdl-grid mdl-grid--no-spacing">
  <div class="mdl-cell mdl-cell--12-col">
	  <div class="mdl-cell mdl-cell--12-col">
	    <h4>Listado de Encuestas</h4>
	  </div>
  </div>

  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-shadow--2dp">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--12-col"> 
        <div id="gridListadoEncuestas" class="k-grid-resizable-_ext"></div>
      </div>
    </div>
  </div>
</div>

<script type="text/x-kendo-template" id="tplTools">
  <div class="toolbar" style="float : left;">
  </div>  
  <div class="toolbar" style="float:right;">
    <button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id="LE_btnDescargarEncuestas"> <i class="material-icons">file_download</i> EXPORTAR A EXCEL</button>
  </div>
</script>

<script type="text/javascript" charset="utf-8">

  kendo.culture("es-PE");

  var mainDataSourceListadoEncuestas = new kendo.data.DataSource({
    transport: {
      read: {
        url: "/encuestas/wsg/procesos-listado-encuestas/listado-encuestas/",
        dataType: "jsonp",
        type:'post'
      },
      parameterMap: function (options) {
        var object = {};
        object.params = JSON.stringify($.makeArray(options));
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
        id: "enc_id",
        fields: {
        	localidad: {type: "enums", editable: false},
        	enc_prs_doi_numero: {type: "string", editable: false},
        	colaborador: {type: "string", editable: false},
			f_registro: {type: "date", editable: false},
			h_registro: {type: "date", editable: false},
			enc_estado: {type: "enums", editable: false}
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

  var grid = $("#gridListadoEncuestas").kendoGrid({
  	toolbar: kendo.template($("#tplTools").html()),
    dataSource: mainDataSourceListadoEncuestas,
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
      { field: "", width: "50px", template: "#= tool #", sortable: false},
      { field: "enc_estado", title: 'Estado', width:'80px', template: "#= tpl_estado #", filterable: {ui: estadoFiltro}},
      { title: "Datos del encuestado", headerAttributes: { style: "text-align: center; color: #B89B53; font-weight: bold;"},
		columns:
		[
          { field: "enc_prs_doi_numero", title: 'N. Doc.', width:'70px', filterable: true},
          { field: "colaborador", title: 'Colaborador', width:'130px', filterable: true},
          { field: "localidad", title: 'Localidad', width:'70px', filterable: {ui: localidadFiltro}}
        ]
      },
      { title: "Preguntas de la encuesta", headerAttributes: { style: "text-align: center; color: #B89B53; font-weight: bold;"},
        columns:
        [
          { field: "enc_pregunta_1", title: 'preg.1', width:'50px', template: "#= tpl_pregunta_1 #", filterable: false, headerTemplate: '<span title="¿Cuál es tu temperatura corporal?">preg.1</span>'},
          { field: "enc_pregunta_2", title: 'preg.2', width:'50px', template: "#= tpl_pregunta_2 #", filterable: false, headerTemplate: '<span title="¿Tiene tos, estornudo o dificultad para respirar?">preg.2</span>'},
          { field: "enc_pregunta_3", title: 'preg.3', width:'50px', template: "#= tpl_pregunta_3 #", filterable: false, headerTemplate: '<span title="¿Tiene espectoracón o flema amarilla o verdosa?">preg.3</span>'},
          { field: "enc_pregunta_4", title: 'preg.4', width:'50px', template: "#= tpl_pregunta_4 #", filterable: false, headerTemplate: '<span title="¿Tiene dolor de cabeza?">preg.4</span>'},
          { field: "enc_pregunta_5", title: 'preg.5', width:'50px', template: "#= tpl_pregunta_5 #", filterable: false, headerTemplate: '<span title="¿Tiene congestión nasal?">preg.5</span>'},
          { field: "enc_pregunta_6", title: 'preg.6', width:'50px', template: "#= tpl_pregunta_6 #", filterable: false, headerTemplate: '<span title="¿Tiene dolores musculares?">preg.6</span>'},
          { field: "enc_pregunta_7", title: 'preg.7', width:'50px', template: "#= tpl_pregunta_7 #", filterable: false, headerTemplate: '<span title="¿Tiene dolor de garganta?">preg.7</span>'},
          { field: "enc_pregunta_8", title: 'preg.8', width:'50px', template: "#= tpl_pregunta_8 #", filterable: false, headerTemplate: '<span title="¿Tiene diarrea(heces líquidas)?">preg.8</span>'},
          { field: "enc_pregunta_9", title: 'preg.9', width:'50px', template: "#= tpl_pregunta_9 #", filterable: false, headerTemplate: '<span title="¿Tiene problemas con el gusto(sabores)?">preg.9</span>'},
          { field: "enc_pregunta_10", title: 'preg.10', width:'50px', template: "#= tpl_pregunta_10 #", filterable: false, headerTemplate: '<span title="¿Tiene problemas con el olfato(olores)?">preg.10</span>'},
          { field: "enc_pregunta_11", title: 'preg.11', width:'50px', template: "#= tpl_pregunta_11 #", filterable: false, headerTemplate: '<span title="¿Tiene malestar general?">preg.11</span>'},
          { field: "enc_pregunta_12", title: 'preg.12', width:'50px', template: "#= tpl_pregunta_12 #", filterable: false, headerTemplate: '<span title="¿Tiene náuseas o vómito?">preg.12</span>'},
          { field: "enc_pregunta_13", title: 'preg.13', width:'50px', template: "#= tpl_pregunta_13 #", filterable: false, headerTemplate: '<span title="¿Tiene sensación de mareo, desmayo o debilidad?">preg.13</span>'}
        ]
      },
      { title: "Registro", headerAttributes: { style: "text-align: center; color: #B89B53; font-weight: bold;"},
		columns:
		[
          { field: "f_registro", title: 'Fecha', width:'60px', format:"{0:dd/MM/yyyy}", filterable: true},
          { field: "h_registro", title: 'Hora',width:'60px', format:"{0:t}", filterable: false}
        ]
      }
    ],
    editable: false,
    dataBound: function () {
		UpdateMDL();

		$('.LE_linkEditarEncuesta').click(function(e){
			e.preventDefault();
			
			var _idEncuesta = $(this).data('idencuesta');

			MainDialog({
				tipo: 'prompt',
				titulo: 'Editar encuesta',
				tipoContenido: 'ajax',
				idDialog: '#BP_DialogPromptMedium',
				contenido:
				{
					url: '/encuestas/wsg/procesos-listado-encuestas/contenido-editar-encuesta/',
					datos: {idEncuesta: _idEncuesta},
					frmAjx:{
						idFrm: '#LE_frmEditarEncuesta',
						success: function (data)
						{
							if (data.status == 1)
							{
								if(data.error.LE_iptPregunta1Edit !== undefined && data.error.LE_iptPregunta1Edit != '')
								{
									SetErrMDL('#LE_iptPregunta1Edit', false);
								}
								if(data.error.error_valor_ingresado !== undefined && data.error.error_valor_ingresado != '')
								{
									alert(data.error.error_valor_ingresado);
								}
							}
							if(data.status == 2)
							{
								mainDataSourceListadoEncuestas.read();
							}
						}
					},
					success: function(){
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
    }
  }).data("kendoGrid");

  function estadoFiltro(element) {
    element.kendoDropDownList({
      dataSource:{
        transport: {
          read: {
            dataType: "json",
            url: "/encuestas/wsg/procesos-listado-encuestas/json-estados/"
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
      dataSource:{
        transport: {
          read: {
            dataType: "json",
            url: "/helpdesk/wsg/procesos-listado-incidencia/json-listado-localidad/"
          }
        }
      },
      dataTextField: "name",
      dataValueField: "id",
      optionLabel: "-- Seleccione --"
    });
  }

  var startPage = function() {
    
    $("#LE_btnDescargarEncuestas").click(function(e){
 	  e.preventDefault();

	  var _linkDescargaXls = '/encuestas/wsg/procesos-listado-encuestas/descargar-excel-encuestas/';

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