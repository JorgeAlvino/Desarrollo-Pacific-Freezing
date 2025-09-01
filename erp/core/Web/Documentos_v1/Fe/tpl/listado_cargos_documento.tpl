<div class="mdl-grid mdl-grid--no-spacing">
  <div class="mdl-cell mdl-cell--12-col">   
  <div class="mdl-cell mdl-cell--12-col">   
    <h4>Listado de cargos documento</h4>
  </div>
  </div>

  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-shadow--2dp">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--12-col"> 
        <div id="gridListadoCargos" class="k-grid-resizable-_ext"></div>
      </div>
    </div>
  </div>
</div>


<script type="text/x-kendo-template" id="tplTools">
  <div class="toolbar">    
    {% if tipoUsuario == 1 %} {# Si es Recepcionista #}
    <button type="button" id="LS_btnNuevoCargoDocumento" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i class="material-icons">add</i> Nuevo Cargo</button>  
  	{% endif %}  
  </div>
</script>

<script type="text/javascript" charset="utf-8">

  kendo.culture("es-PE");

  var mainDataSourceListadoCargos = new kendo.data.DataSource({
    transport: {
      read: {
        url: "/documentos/wsg/procesos-listado-cargo-documento/listado-cargos/",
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
        id: "id_cargo",
        fields: {
          codigo: {type: "string", editable: false},          
          persona: {type: "string", editable: false},
          estado: {type: "enums", editable: false},
          f_registro: {type: "date", editable: false},
          h_registro: {type: "date", editable: false}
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

  var grid = $("#gridListadoCargos").kendoGrid({
    toolbar: kendo.template($("#tplTools").html()),
    dataSource: mainDataSourceListadoCargos,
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
    resizable: true,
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
      { field: "", width: "50px", template: "#= tool #", sortable: false},
      { field: "codigo", title: 'Código',width:'100px'},
      { field: "persona_de", title: 'De:',width:'180px'},
      { field: "persona", title: 'Para',width:'180px'},
      { field: "f_registro", title: 'F. Registro',width:'100px', format:"{0:dd/MM/yyyy}"},
      { field: "h_registro", title: 'H. Registro',width:'100px', format:"{0:t}", filterable: false},      
      { field: "estado", title: 'Estado', width:'150px', template: "#= tpl_estado #", filterable: {ui: estadoFiltro}}
    ],
    editable: false,
    dataBound: function () {
      UpdateMDL();

      $('.LDs_lnkVerDocumento').click(function(e){
        e.preventDefault();
        var _idDocumento = $(this).data('iddocumento');
        _dataPost = {idDocumento: _idDocumento};
        MainDialog({
          tipo: 'confirm',
          titulo: 'Precaución!',
          contenido: 'Esta por ingresar el servicio. ¿Desea continuar?',
          idDialog: '#BP_DialogConfirm',
          botones:{
            aceptar: {
              idAceptar: '#BP_btnDialogConfirmar',
              visible: true,
              click: function(){
                $.ajax({
                  method: 'POST',
                  url: '/pedidos/wsg/procesos-listado-servicios/ingresar-servicio',
                  data: _dataPost
                })
                .done(function(jsn){
                  mainDataSourceListadoSerivicios.read();                      
                });
              }
            },
            cancelar: {
              idCancelar: '#BP_btnDialogCancelar'
            }
          }
        });
      });

      $('.LC_lnkEnviarCargo').click(function(e){
      	e.preventDefault();
      	var _idCargo = $(this).data('idcargo');
      	MainDialog({
          tipo: 'confirm',
          titulo: 'Precaución!',
          contenido: 'Esta por enviar el cargo con un grupo de documentos. ¿Desea continuar?',
          idDialog: '#BP_DialogConfirm',
          botones:{
            aceptar: {
              idAceptar: '#BP_btnDialogConfirmar',
              visible: true,
              click: function(){
                $.ajax({
                  method: 'POST',
                  url: '/documentos/wsg/procesos-listado-cargo-documento/enviar-cargo-documento',
                  data: {idCargo: _idCargo}
                })
                .done(function(jsn){
                  mainDataSourceListadoCargos.read();                      
                });
              }
            },
            cancelar: {
              idCancelar: '#BP_btnDialogCancelar'
            }
          }
        });
      });

      $('.LC_lnkRecepcionarCargo').click(function(e){
      	e.preventDefault();
      	var _idCargo = $(this).data('idcargo');
      	MainDialog({
          tipo: 'confirm',
          titulo: 'Precaución!',
          contenido: 'Esta por aceptar el cargo y los documentos que en ella estan adjuntas. ¿Desea continuar?',
          idDialog: '#BP_DialogConfirm',
          botones:{
            aceptar: {
              idAceptar: '#BP_btnDialogConfirmar',
              visible: true,
              click: function(){
                $.ajax({
                  method: 'POST',
                  url: '/documentos/wsg/procesos-listado-cargo-documento/recepcionar-cargo-documento',
                  data: {idCargo: _idCargo}
                })
                .done(function(jsn){
                  mainDataSourceListadoCargos.read();                      
                });
              }
            },
            cancelar: {
              idCancelar: '#BP_btnDialogCancelar'
            }
          }
        });
      });

      $('.LC_lnkRechazarCargo').click(function(e){
      	e.preventDefault();
      	var _idCargo = $(this).data('idcargo');
      	MainDialog({
          tipo: 'confirm',
          titulo: 'Precaución!',
          contenido: 'Esta por rechazar el cargo y los documentos que en ella estan adjuntas. ¿Desea continuar?',
          idDialog: '#BP_DialogConfirm',
          botones:{
            aceptar: {
              idAceptar: '#BP_btnDialogConfirmar',
              visible: true,
              click: function(){
                $.ajax({
                  method: 'POST',
                  url: '/documentos/wsg/procesos-listado-cargo-documento/rechazar-cargo-documento',
                  data: {idCargo: _idCargo}
                })
                .done(function(jsn){
                  mainDataSourceListadoCargos.read();                      
                });
              }
            },
            cancelar: {
              idCancelar: '#BP_btnDialogCancelar'
            }
          }
        });
      });

      $('.LC_lnkCancelarCargo').click(function(e){
      	e.preventDefault();
      	var _idCargo = $(this).data('idcargo');
      	MainDialog({
          tipo: 'confirm',
          titulo: 'Precaución!',
          contenido: 'Esta por cancelar el cargo. ¿Desea continuar?',
          idDialog: '#BP_DialogConfirm',
          botones:{
            aceptar: {
              idAceptar: '#BP_btnDialogConfirmar',
              visible: true,
              click: function(){
                $.ajax({
                  method: 'POST',
                  url: '/documentos/wsg/procesos-listado-cargo-documento/cancelar-cargo-documento',
                  data: {idCargo: _idCargo}
                })
                .done(function(jsn){
                  mainDataSourceListadoCargos.read();                      
                });
              }
            },
            cancelar: {
              idCancelar: '#BP_btnDialogCancelar'
            }
          }
        });
      });

      $('.LC_lnkEliminarCargo').click(function(e){
      	e.preventDefault();
      	var _idCargo = $(this).data('idcargo');
      	MainDialog({
          tipo: 'confirm',
          titulo: 'Precaución!',
          contenido: 'Esta por eliminar el cargo. ¿Desea continuar?',
          idDialog: '#BP_DialogConfirm',
          botones:{
            aceptar: {
              idAceptar: '#BP_btnDialogConfirmar',
              visible: true,
              click: function(){
                $.ajax({
                  method: 'POST',
                  url: '/documentos/wsg/procesos-listado-cargo-documento/eliminar-cargo-documento',
                  data: {idCargo: _idCargo}
                })
                .done(function(jsn){
                  mainDataSourceListadoCargos.read();                      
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
  
  function empresaFiltro(element) {
    element.kendoDropDownList({      
      dataSource:{
        transport: {
          read: {
            dataType: "json",
            url: "/documentos/wsg/procesos-listado-documento/json-empresas/"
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
            url: "/documentos/wsg/procesos-listado-documento/json-estados/"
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
    
    $('#LS_btnNuevoCargoDocumento').click(function(e){
      e.preventDefault();
      location.href = '/#documentos/registro-cargo-documento';
    });

  }

</script>
