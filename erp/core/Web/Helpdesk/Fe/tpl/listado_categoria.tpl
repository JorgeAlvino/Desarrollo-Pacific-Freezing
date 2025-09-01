<div class="mdl-grid mdl-grid--no-spacing">
  <div class="mdl-cell mdl-cell--12-col">
    <div class="mdl-cell mdl-cell--12-col">   
      <h4>Helpdesk: Listado incidencia</h4>
    </div>
  </div>
  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-shadow--2dp">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--12-col">
        <div id="gridListadoCategorias" class="k-grid-resizable-_ext"></div>
      </div>
    </div>
  </div>
</div>

<script type="text/x-kendo-template" id="tplToolsCategorias">
  <div class="toolbar" style="">
    <button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent" id="LI_btnIngresarCategoria"> <i class="material-icons">add</i> Nueva categoria</button>
  </div>
</script>

<script type="text/javascript" charset="utf-8">

  kendo.culture("es-PE");

  var mainDataSourceListadoCategorias = new kendo.data.DataSource({
    transport: {
      read: {
        url: "/helpdesk/wsg/procesos-listado-categoria/listado-categoria/",
        dataType: "jsonp",
        type:'post'
      },
      parameterMap: function (options) {
        var object = {};
        object.params = JSON.stringify($.makeArray(options));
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
        id: "categoria_id",
        fields: {
          categoria_id: {editable: false},
          categoria: {type:"enums", editable: false},
          padre: {type:"enums", editable: false},
          f_registro: {type:"date", editable: false},
          hora_registro: {type:"date", editable: false},
          estado_format: {type:"enums", editable: false}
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
  
  var grid = $("#gridListadoCategorias").kendoGrid({
    toolbar: kendo.template($("#tplToolsCategorias").html()),
    dataSource: mainDataSourceListadoCategorias,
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
      { field: "categoria", title: 'Categoría', width:'200px'},
      { field: "padre", title: 'Padre', width:'120px', filterable: {ui: categoriaFiltro}},
      { field: "f_registro", title: 'F. Registro', width:'100px', format:"{0:dd/MM/yyyy}"},
      { field: "hora_registro", title: 'H. Registro', width:'100px', format:"{0:t}", filterable: false},
      { field: "estado_format", title: 'Estado', width:'100px', filterable: {ui: estadoFiltro}}
    ],
    editable: false,
    dataBound: function () {
      UpdateMDL();
      
      $('.LI_lnkEditarCategoria').click(function(e){
        e.preventDefault();
        var _idCategoria = $(this).data('idcategoria');
        MainDialog({
          tipo: 'prompt',
          titulo: 'Modificar categoría',
          tipoContenido: 'ajax',
          idDialog: '#BP_DialogPromptMedium',
          contenido: {
              url: '/helpdesk/wsg/procesos-listado-categoria/contenido-editar-categoria/',
              datos: {idCategoria: _idCategoria},
              frmAjx:{
                idFrm: '#HC_frmEditarCategoria',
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
                    mainDataSourceListadoCategorias.read();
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
                texto: 'Actualizar'
              },
              cancelar: {
                idCancelar: '#BP_btnDialogPromptMediumCancelar'
              }
            }
          });
      });

      $('.LI_lnkBloquearCategoria').click(function(e){
        e.preventDefault();
        var _idCategoria = $(this).data('idcategoria');
        MainDialog({
          tipo: 'confirm',
          titulo: 'Advertencia!',
          contenido: '¿Desea bloquear la categoría?.',
          idDialog: '#BP_DialogConfirm',
          botones: {
            aceptar: {
              idAceptar: '#BP_btnDialogConfirmar',
              visible: true,
              click: function(){
                $.ajax({
                  method: 'POST',
                  url:  '/helpdesk/wsg/procesos-listado-categoria/bloquear-categoria',
                  data: {idCategoria: _idCategoria}
                })
                .done(function(jsn){
                  mainDataSourceListadoCategorias.read();                      
                });
              }
            },
            cancelar: {
              idCancelar: '#BP_btnDialogCancelar'
            }
          }
        });
      });

      $('.LI_lnkActivarCategoria').click(function(e){
        e.preventDefault();
        var _idCategoria = $(this).data('idcategoria');
        MainDialog({
          tipo: 'confirm',
          titulo: 'Advertencia!',
          contenido: '¿Desea activar la categoría?.',
          idDialog: '#BP_DialogConfirm',
          botones: {
            aceptar: {
              idAceptar: '#BP_btnDialogConfirmar',
              visible: true,
              click: function(){
                $.ajax({
                  method: 'POST',
                  url:  '/helpdesk/wsg/procesos-listado-categoria/activar-categoria',
                  data: {idCategoria: _idCategoria}
                })
                .done(function(jsn){
                  mainDataSourceListadoCategorias.read();                      
                });
              }
            },
            cancelar: {
              idCancelar: '#BP_btnDialogCancelar'
            }
          }
        });
      });

      $('.LI_lnkEliminarCategoria').click(function(e){
        e.preventDefault();
        var _idCategoria = $(this).data('idcategoria');
        MainDialog({
          tipo: 'confirm',
          titulo: 'Advertencia!',
          contenido: '¿Desea eliminar la categoría?.',
          idDialog: '#BP_DialogConfirm',
          botones: {
            aceptar: {
              idAceptar: '#BP_btnDialogConfirmar',
              visible: true,
              click: function(){
                $.ajax({
                  method: 'POST',
                  url:  '/helpdesk/wsg/procesos-listado-categoria/eliminar-categoria',
                  data: {idCategoria: _idCategoria}
                })
                .done(function(jsn){
                  mainDataSourceListadoCategorias.read();                      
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
            url: "/helpdesk/wsg/procesos-listado-categoria/json-listado-categoria-padre/"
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
            url: "/helpdesk/wsg/procesos-listado-categoria/json-listado-estado/"
          }
        }
      },
      dataTextField: "name",
      dataValueField: "id",
      optionLabel: "-- Seleccione --"
    });
  }

  var startPage = function() {

    $('#LI_btnIngresarCategoria').click(function(e){
      MainDialog({
        tipo: 'prompt',
        titulo: 'Registro de categoría',
        tipoContenido: 'ajax',
        idDialog: '#BP_DialogPromptMedium',
        contenido: {
          url: '/helpdesk/wsg/procesos-listado-categoria/contenido-nueva-categoria/',
          datos: {},
          frmAjx:{
            idFrm: '#HC_frmNuevaCategoria',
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
                mainDataSourceListadoCategorias.read();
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
                
                //$('#cntFotoCargada').load('/personas/wsg/procesos-nueva-persona/recargar-foto-tmp', {fotoNombreRandom: '{{ fotoNombreRandom }}'});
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