<div class="mdl-grid mdl-grid--no-spacing">
  <div class="mdl-cell mdl-cell--12-col">   
	  <div class="mdl-cell mdl-cell--12-col">  
	    <h4>Listado de permisos</h4>
	  </div>
  </div>

  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-shadow--2dp">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--12-col">
        <div id="gridListadoPermisos" class="k-grid-resizable-_ext"></div>
      </div>
    </div>
  </div>

</div>

<script type="text/x-kendo-template" id="tplTools">
  <div class="toolbar" style="float:right;">
    <button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent" id="LA_btnDescargarListaPermiso"> <i class="material-icons">file_download</i> Descargar Lista</button>
  </div>
  
  <div id="loading" class="mdl-progress mdl-js-progress mdl-progress__indeterminate" style="width:100%; margin-top:-5px;"></div>
</script>

<script type="text/javascript" charset="utf-8">
	kendo.culture("es-PE");

	var _parameterMap = '';

	var mainDataSourceListadoPermisos = new kendo.data.DataSource({
		transport: {
			read: {
				url: '/asistencia/wsg/procesos-listado-permisos/listado-permiso',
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
        id: "permiso_id",
        fields: {
          permiso_id: {editable: false},
          nombre: {type:"string", editable: false},
          apellido_paterno: {type:"string", editable: false},
          apellido_materno: {type:"string", editable: false},
          dni: {type:"string", editable: false},
          permiso_tipo: {type:"enums", editable: false},
          fecha_inicio: {type:"date", editable: false},
          hora_inicio: {type:"date", editable: false},
          fecha_fin: {type:"date", editable: false},
          hora_fin: {type:"date", editable: false},
          permiso_estado: {type:"enums", editable: false},
          localidad: {type:"string", editable: false}
        }
      }
		}
	});

	var grid = $("#gridListadoPermisos").kendoGrid({
    toolbar: kendo.template($("#tplTools").html()),
    dataSource: mainDataSourceListadoPermisos,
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
      /*{ field: "guia_id", title: 'ID',width: '100px' },*/
      { field: "", width: "60px", template: "#= tool #", sortable: false},
      { field: "permiso_id", title: 'Nro.', width:'150px'},
      { field: "nombre", title: 'Nombre', width:'160px'},
      { field: "apellido_paterno", title: 'A. Paterno', width:'150px'},
      { field: "apellido_materno", title: 'A. Materno', width:'150px'},      
      { field: "dni", title: 'DNI', width:'150px'},
      { field: "permiso_tipo", title: 'Tipo', width:'180px', filterable: {ui: tiposFiltro}},
      { field: "fecha_inicio", title: 'F. Inicio', width:'150px', format:"{0:dd/MM/yyyy}"},
      { field: "hora_inicio", title: 'H. Inicio', width:'150px', format:"{0:t}", filterable: false},
      { field: "fecha_fin", title: 'F. Fin', width:'150px', format:"{0:dd/MM/yyyy}"},
      { field: "hora_fin", title: 'H. fin', width:'150px', format:"{0:t}", filterable: false},
      { field: "permiso_estado", title: 'Estado', width:'150px', filterable: {ui: estadoFiltro}},
      { field: "localidad", title:'Localidad', width: '150px', filterable: {ui: localidadFiltro}}
    ],
    editable: false,
    dataBound: function () {
      UpdateMDL();
	
		$("#loading").removeClass('mdl-progress');	
		
      $('.PP_lnkVerItem').click(function(e){
        e.preventDefault();
        var _idPermiso = $(this).data('idpermiso');
        MainDialog({
          tipo: 'prompt',
          titulo: 'Datos del permiso',
          tipoContenido: 'ajax',
          idDialog: '#BP_DialogPromptMedium',
          contenido: {
            url: '/asistencia/wsg/procesos-listado-permisos/contenido-ver-permiso/',
            datos: {idPermiso: _idPermiso},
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

      $('.PP_lnkAccionesItem').click(function(e){
        e.preventDefault();
        var _idPermiso = $(this).data('idpermiso');        
        MainDialog({
          tipo: 'prompt',
          titulo: 'Acciones para el permiso',
          tipoContenido: 'ajax',
          idDialog: '#BP_DialogPromptMedium',
          contenido: {
              url: '/asistencia/wsg/procesos-listado-permisos/contenido-acciones-permiso/',
              datos: {idPermiso: _idPermiso},
              frmAjx:{
                idFrm: '#PP_frmAccionesPermiso',
                success: function (data){
                  
                  if (data.status == 1){
                    if(data.error.RP_iptAccion !== undefined && data.error.RP_iptAccion != '')
                    {
                      $('.RP_iptAccion').html(data.error.RP_iptAccion);

                      SetErrMDL('#RP_iptAccion-1', false);
                    }                    
                  }

                  if(data.status == 2)
                  {
                    mainDataSourceListadoPermisos.read();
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
                visible: true,
                texto: 'Procesar'
              },
              cancelar: {
                idCancelar: '#BP_btnDialogPromptMediumCancelar'
              }
            }
          });
      });

      $('.PP_lnkAnularItem').click(function(e){
        e.preventDefault();
        var _idPermiso = $(this).data('idpermiso');
        MainDialog({
          tipo: 'confirm',
          titulo: 'Advertencia!',
          contenido: '¿Desea Anular el permiso?.',
          idDialog: '#BP_DialogConfirm',
          botones: {
            aceptar: {
              idAceptar: '#BP_btnDialogConfirmar',
              visible: true,
              click: function(){
                $.ajax({
                  method: 'POST',
                  url:  '/asistencia/wsg/procesos-listado-permisos/anular-permiso',
                  data: {idPermiso: _idPermiso}
                })
                .done(function(jsn){
                  mainDataSourceListadoPermisos.read();                      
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
            url: "/main/wsg/procesos-listado-permisos/json-estados/"
          }
        }
      },
      dataTextField: "name",
      dataValueField: "id",
      optionLabel: "-- Seleccione --"
    });
  }

  function tiposFiltro(element) {
    element.kendoDropDownList({      
      dataSource:{
        transport: {
          read: {
            dataType: "json",
            url: "/main/wsg/procesos-listado-permisos/json-tipos/"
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
  		
  		
		//mainDataSourceListadoComedor.read();

		{% if verVentanaAccion %}
      MainDialog({
        tipo: 'prompt',
        titulo: 'Acciones para el permiso',
        tipoContenido: 'ajax',
        idDialog: '#BP_DialogPromptMedium',
        contenido: {
          url: '/asistencia/wsg/procesos-listado-permisos/contenido-acciones-permiso/',
          datos: {idPermiso: {{ idPermiso }}},
          frmAjx:{
            idFrm: '#PP_frmAccionesPermiso',
            success: function (data){
                
              if (data.status == 1){
                if(data.error.RP_iptAccion !== undefined && data.error.RP_iptAccion != '')
                {
                  $('.RP_iptAccion').html(data.error.RP_iptAccion);

                  SetErrMDL('#RP_iptAccion-1', false);
                }                    
              }

              if(data.status == 2)
              {
                mainDataSourceListadoPermisos.read();
                getNotificaciones();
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
            visible: true,
            texto: 'Procesar'
          },
          cancelar: {
            idCancelar: '#BP_btnDialogPromptMediumCancelar'
          }
        }
      });
    {% endif %}



		$("#LA_btnDescargarListaPermiso").click(function(e){
			e.preventDefault();

			var _linkDescargaXls = '/asistencia/wsg/procesos-listado-permisos/descargar-excel-permisos/';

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

<style>
		.modal {
		left: auto;
		right: auto;
	}

</style>