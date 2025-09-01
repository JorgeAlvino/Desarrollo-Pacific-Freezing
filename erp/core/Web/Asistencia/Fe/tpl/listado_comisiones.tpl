<div class="mdl-grid mdl-grid--no-spacing">
  <div class="mdl-cell mdl-cell--12-col">   
	  <div class="mdl-cell mdl-cell--12-col">  
	    <h4>Listado de Comisiones</h4>
	  </div>
  </div>

  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-shadow--2dp">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--12-col">
        <div id="gridListadoComisiones" class="k-grid-resizable-_ext"></div>
      </div>
    </div>
  </div>

</div>

<script type="text/x-kendo-template" id="tplTools">
  <div class="toolbar" style="float:right;">
    <button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent" id="LC_btnDescargarLista"> <i class="material-icons">file_download</i> Descargar Lista</button>
  </div>
  
  <div id="loading" class="mdl-progress mdl-js-progress mdl-progress__indeterminate" style="width:100%; margin-top:-5px;"></div>
</script>

<script type="text/javascript" charset="utf-8">
	kendo.culture("es-PE");

	var _parameterMap = '';

	var mainDataSourceListadoComision = new kendo.data.DataSource({
		transport: {
			read: {
				url: '/asistencia/wsg/procesos-listado-comisiones/listado-comision',
				dataType: 'jsonp',
				type: 'post'
			},
      parameterMap: function (options) {
      	
      	$("#loading").addClass('mdl-progress');	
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
				id: 'comision_id',
        fields:{
          comision_id: {type: "number"},
          documento_identidad: {type: "string"},
          apellido_paterno: {type: "string"},
          apellido_materno: {type: "string"},
          nombres: {type: "string"},
          motivo: {type: "string"},
          f_registro: {type: "date"},
          h_ingreso: {type: "date"},
          h_salida: {type: "date"},
          estado: {type: "enums"},
          localidad: {type:"string"}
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

	var grid = $("#gridListadoComisiones").kendoGrid({
		toolbar: kendo.template($("#tplTools").html()),
    dataSource: mainDataSourceListadoComision,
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
    //sortable: true,
    //scrollable:true,
    sortable: {
      mode: "multiple",
      allowUnsort: true
    },
    scrollable:true,
    /*scrollable: {
      virtual: true
    },*/
    pageable: {
      refresh: true,
      buttonCount: 5,
      messages: {
        display: "Listando {0}-{1} de {2} registros"
      }
    },
    autoBind: true,
    columns: [
      { field: "", width: "60px", template: "#= tool #", sortable: false},
      { field: "comision_id", title: 'Nro',width:'150px'},
      { field: "nombres", title: 'Nombre',width:'150px'},      
      { field: "apellido_paterno", title: 'A. Paterno',width:'150px'},
      { field: "apellido_materno", title: 'A. Materno',width:'150px'},
      { field: "documento_identidad", title: 'DNI',width:'150px'},
      { field: "motivo", title: 'Motivo',width:'280px'},
      { field: "f_registro", title: 'Fecha registro',width:'150px', format:"{0:dd/MM/yyyy}"},
      { field: "h_inicio", title: 'H. salida',width:'150px', format:"{0:t}", filterable: false},
      { field: "h_fin", title: 'H. regreso',width:'150px', format:"{0:t}", filterable: false},
      { field: "estado", title: 'Estado', width: '150px', filterable: {ui: estadoFiltro}},
      { field: "localidad", title:'Localidad', width: '150px', filterable: {ui: localidadFiltro}}
    ],
    dataBound: function () {
      UpdateMDL();
	$("#loading").removeClass('mdl-progress');	
	
      $('.AC_lnkVerComision').click(function(e){
        e.preventDefault();
        var _idComision = $(this).data('idcomision');
        MainDialog({
          tipo: 'prompt',
          titulo: 'Datos de la comisión',
          tipoContenido: 'ajax',
          idDialog: '#BP_DialogPromptMedium',
          contenido: {
            url: '/asistencia/wsg/procesos-listado-comisiones/contenido-ver-comision/',
            datos: {idComision: _idComision},
            success: function(){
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

      $('.AC_lnkAprobarComision').click(function(e){
        e.preventDefault();
        var _idComision = $(this).data('idcomision');
        MainDialog({
          tipo: 'confirm',
          titulo: 'Advertencia!',
          contenido: '¿Desea aprobar la comisión?.',
          idDialog: '#BP_DialogConfirm',
          botones: {
            aceptar: {
              idAceptar: '#BP_btnDialogConfirmar',
              visible: true,
              click: function(){
                $.ajax({
                  method: 'POST',
                  url:  '/asistencia/wsg/procesos-listado-comisiones/aprobar-comision',
                  data: {idComision: _idComision}
                })
                .done(function(jsn){
                  mainDataSourceListadoComision.read();                      
                });
              }
            },
            cancelar: {
              idCancelar: '#BP_btnDialogCancelar'
            }
          }
        });
      });

      $('.PC_lnkRechazarComision').click(function(e){
        e.preventDefault();
        var _idComision = $(this).data('idcomision');
        MainDialog({
          tipo: 'confirm',
          titulo: 'Advertencia!',
          contenido: '¿Desea rechazar la comisión?.',
          idDialog: '#BP_DialogConfirm',
          botones: {
            aceptar: {
              idAceptar: '#BP_btnDialogConfirmar',
              visible: true,
              click: function(){
                $.ajax({
                  method: 'POST',
                  url:  '/asistencia/wsg/procesos-listado-comisiones/rechazar-comision',
                  data: {idComision: _idComision}
                })
                .done(function(jsn){
                  mainDataSourceListadoComision.read();                      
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
  }).data('kendoGrid');
  
  function estadoFiltro(element) {
    element.kendoDropDownList({      
      dataSource:{
        transport: {
          read: {
            dataType: "json",
            url: "/asistencia/ws/json-listado-empresas/"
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
            url: "/main/ws/json-listado-localidades/"
          }
        }
      },
      dataTextField: "name",
      dataValueField: "id",
      optionLabel: "-- Seleccione --"
    });
  }
	
	var startPage = function(){
		
		// -------------- Datos Session - Modulo ---------------------- //
  		$("#Session_Permiso").text('{{ SessionPermiso }}');
  		$("#Session_SubModulo").text('{{ SessionSubModulo }}');
  		$("#Session_Modulo").text('{{ SessionModulo }}');

    {% if verVentanaAccion %}
      MainDialog({
          tipo: 'prompt',
          titulo: 'Datos de la comisión',
          tipoContenido: 'ajax',
          idDialog: '#BP_DialogPromptMedium',
          contenido: {
            url: '/asistencia/wsg/procesos-listado-comisiones/contenido-ver-comision/',
            datos: {idComision: {{ idComision }}},
            success: function(){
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
    {% endif %}

    $("#LC_btnDescargarLista").click(function(e){
			e.preventDefault();

			var _linkDescargaXls = '/asistencia/wsg/procesos-listado-comisiones/descargar-excel-comisiones/';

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
