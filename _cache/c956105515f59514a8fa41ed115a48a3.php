<div class="mdl-grid mdl-grid--no-spacing">
  <div class="mdl-cell mdl-cell--12-col">
  	<div class="mdl-cell mdl-cell--12-col">   
      <h4>Helpdesk: Listado de incidencia</h4>
    </div>
  </div>
  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-shadow--2dp">
   	<div class="mdl-grid">
      <div class="mdl-cell mdl-cell--12-col">
        <div id="gridListadoIncidencias" class="k-grid-resizable-_ext"></div>
      </div>
    </div>
  </div>
</div>

<script type="text/x-kendo-template" id="tplTools">
  <div class="toolbar" style="float:right;">
    <button type="button" id="LI_btnDescargarListaIncidencias" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i class="material-icons">file_download</i> EXPORTAR A EXCEL</button>
  </div>
</script>

<script type="text/javascript" charset="utf-8">

	kendo.culture("es-PE");

	var mainDataSourceListadoIncidencias = new kendo.data.DataSource({
    transport: {
      read: {
        url: "/helpdesk/wsg/procesos-listado-incidencia/listado-incidencia/",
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
        id: "incidencia_id",
        fields: {
          incidencia_id: {type:"number", editable: false},
          categoria: {type:"enums", editable: false},
          tipo: {type:"enums", editable: false},
          colaborador: {type:"string", editable: false},
          localidad: {type:"enums", editable: false},
          ip: {type:"string", editable: false},
          descripcion: {type:"string", editable: false},
          f_registro: {type:"date", editable: false},
          hora_registro: {type:"date", editable: false},
          estado_format: {type:"enums", editable: false}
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
	
	var grid = $("#gridListadoIncidencias").kendoGrid({
		toolbar: kendo.template($("#tplTools").html()),
    dataSource: mainDataSourceListadoIncidencias,
    height: 480,
    //filterable: true,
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
    scrollable:true,    
    sortable: {
      mode: "multiple",
      allowUnsort: true
    },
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
      { field: "", width: "50px", template: "#= tool #", sortable: false},
      { field: "incidencia_id", title: 'Nro.', width:'80px'},
      { field: "estado_format", title: 'Estado', width:'130px', template: "#= tpl_estado #", filterable:{ui: estadoFiltro}},
      { field: "categoria", title: 'Categoría', width:'150px', filterable:{ui: categoriaFiltro}},
      { field: "tipo", title: 'Prioridad', width:'110px', filterable:{ui: tipoFiltro}},
      { field: "colaborador", title: 'Colaborador', width:'180px'},
      { field: "localidad", title: 'Localidad', width:'110px', filterable:{ui: localidadFiltro}},
      { field: "ip", title: 'IP Pc', width:'110px'},
      { field: "descripcion", title: 'Descripción', width:'300px'},
      { field: "f_registro", title: 'F. Registro', width:'100px', format:"{0:dd/MM/yyyy}"},
      { field: "hora_registro", title: 'H. Registro', width:'100px', format:"{0:t}", filterable: false}
    ],
    editable: false,
    dataBound: function () {
      UpdateMDL();
      
      $('.LI_lnkEditarIncidencia').click(function(e){
        e.preventDefault();
        var _idIncidencia = $(this).data('idincidencia');
        MainDialog({
          tipo: 'prompt',
          titulo: 'Modificar incidencia',
          tipoContenido: 'ajax',
          idDialog: '#BP_DialogPromptMedium',
          contenido: {
              url: '/main/wsg/procesos-listado-helpdesk/contenido-editar-incidencia/',
              datos: {idIncidencia: _idIncidencia},
              frmAjx:{
                idFrm: '#HI_frmEditarIncidencia',
                success: function (data){
                  
                  if (data.status == 1){
                    $.each( data.error, function( key, val ){
                      //console.log('k:' + key + ' - val:' + val);
                      $('.' + key).html(val);
                      SetErrMDL('#' + key, false);
                    });
                  }

                  if(data.status == 2)
                  {
                    mainDataSourceListadoIncidencias.read();
                  }
                }
              },
              success: function(){
                UpdateMDL();
                $("#HI_iptAdjunto").kendoUpload({
                  async: {
                    saveUrl: "/main/wsg/procesos-listado-helpdesk/cargar-adjunto/",
                    removeUrl: "/main/wsg/procesos-listado-helpdesk/eliminar-adjunto/",
                    autoUpload: true                    
                  },
                  multiple: false,
                  localization: {
                    select: "Seleccione archivo"
                  },
                  select: function(e){                
                  },
                  success: function (e){
                    if(e.XMLHttpRequest['response'] != '')
                    {
                      jsnFileName = JSON.parse(e.XMLHttpRequest['responseText']);
                      //console.log(jsnFileName);
                      $('#HI_iptArchivoNombreUpload').val(jsnFileName['nombre']);
                      $('#HI_iptArchivoExtUpload').val(jsnFileName['extencion']);
                      $('#HI_iptArchivoTmp').val(jsnFileName['file']);
                    }
                    
                    //$('#cntFotoCargada').load('/personas/wsg/procesos-nueva-persona/recargar-foto-tmp', {fotoNombreRandom: '<?= $fotoNombreRandom ?>'});
                  }
                });

                $("#HI_btnEliminarAdjunto").click(function(e){
                  e.preventDefault();

                  var _idAdjunto = $(this).data('idadjunto');

                  MainDialog({
                    tipo: 'confirm',
                    titulo: 'Advertencia!',
                    contenido: '¿Desea eliminar la archivo adjunto?.',
                    idDialog: '#BP_DialogConfirm',
                    botones: {
                      aceptar: {
                        idAceptar: '#BP_btnDialogConfirmar',
                        visible: true,
                        click: function(){
                          $.ajax({
                            method: 'POST',
                            url:  '/main/wsg/procesos-listado-helpdesk/eliminar-incidencia-archivo-adjunto',
                            data: {idAdjunto: _idAdjunto}
                          })
                          .done(function(jsn){
                            if(jsn.status == 2)
                            {
                              $('#HI_cntListaArchivoAdjunto').html('');
                            }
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
            },
            botones: {
              aceptar: {
                idAceptar: '#BP_btnDialogPromptMediumActualizar',
                visible: true,
                texto: 'Actualizar'
              },
              cancelar: {
                idCancelar: '#BP_btnDialogPromptMediumCancelar'
              }
            }
          });
      });

      $('.LI_lnkEliminarIncidencia').click(function(e){
        e.preventDefault();
        var _idIncidencia = $(this).data('idincidencia');
        MainDialog({
          tipo: 'confirm',
          titulo: 'Advertencia!',
          contenido: '¿Desea eliminar la incidencia?.',
          idDialog: '#BP_DialogConfirm',
          botones: {
            aceptar: {
              idAceptar: '#BP_btnDialogConfirmar',
              visible: true,
              click: function(){
                $.ajax({
                  method: 'POST',
                  url:  '/main/wsg/procesos-listado-helpdesk/eliminar-incidencia',
                  data: {idIncidencia: _idIncidencia}
                })
                .done(function(jsn){
                  mainDataSourceListadoIncidencias.read();                      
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
  
  function categoriaFiltro(element) {
    element.kendoDropDownList({      
      dataSource:{
        transport: {
          read: {
            dataType: "json",
            url: "/helpdesk/wsg/procesos-listado-incidencia/json-listado-categoria/"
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
  
  function tipoFiltro(element) {
    element.kendoDropDownList({      
      dataSource:{
        transport: {
          read: {
            dataType: "json",
            url: "/helpdesk/wsg/procesos-listado-incidencia/json-listado-tipo/"
          }
        }
      },
      dataTextField: "name",
      dataValueField: "id",
      optionLabel: "-- Seleccione --"
    });
  }
  
  function estadoFiltro(element) {
    element.kendoDropDownList({      
      dataSource:{
        transport: {
          read: {
            dataType: "json",
            url: "/helpdesk/wsg/procesos-listado-incidencia/json-listado-estado/"
          }
        }
      },
      dataTextField: "name",
      dataValueField: "id",
      optionLabel: "-- Seleccione --"
    });
  }

	var startPage = function() {

		$("#LI_btnDescargarListaIncidencias").click(function(e){
			e.preventDefault();

			var _linkDescargaXls = '/helpdesk/wsg/procesos-listado-incidencia/descargar-excel-incidencias/';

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

		$('#LI_btnIngresarInsidencia').click(function(e){
			MainDialog({
        tipo: 'prompt',
        titulo: 'Registro de incidencia',
        tipoContenido: 'ajax',
        idDialog: '#BP_DialogPromptMedium',
        contenido: {
          url: '/main/wsg/procesos-listado-helpdesk/contenido-nueva-incidencia/',
          datos: {},
          frmAjx:{
            idFrm: '#HI_frmNuevaIncidencia',
            success: function (data){
              if (data.status == 1){
                $.each( data.error, function( key, val ){
								  $('.' + key).html(val);
                  SetErrMDL('#' + key, false);
								});
              }

              if(data.status == 2)
              {
                mainDataSourceListadoIncidencias.read();
              }
            }
          },
          success: function(){
            UpdateMDL();
            $("#HI_iptAdjunto").kendoUpload({
				      async: {
				        saveUrl: "/main/wsg/procesos-listado-helpdesk/cargar-adjunto/",
				        autoUpload: true                    
				      },
				      multiple: false,
				      localization: {
				        select: "Seleccione archivo"
				      },
				      select: function(e){				        
				      },
				      success: function (e){
                if(e.XMLHttpRequest['response'] != '')
                {
                  jsnFileName = JSON.parse(e.XMLHttpRequest['responseText']);
                  //console.log(jsnFileName);
                  $('#HI_iptArchivoNombreUpload').val(jsnFileName['nombre']);
                  $('#HI_iptArchivoExtUpload').val(jsnFileName['extencion']);
                  $('#HI_iptArchivoTmp').val(jsnFileName['file']);
                }				        
                //$('#cntFotoCargada').load('/personas/wsg/procesos-nueva-persona/recargar-foto-tmp', {fotoNombreRandom: '<?= $fotoNombreRandom ?>'});
				      }
				    });
          }
        },
        botones: {
          aceptar: {
            idAceptar: '#BP_btnDialogPromptMediumActualizar',
            visible: true,
            texto: 'Enviar'
          },
          cancelar: {
            idCancelar: '#BP_btnDialogPromptMediumCancelar'
          }
        }
      });
		});
	}
</script>