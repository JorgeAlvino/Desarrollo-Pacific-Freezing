<div class="mdl-grid mdl-grid--no-spacing">
  <div class="mdl-cell mdl-cell--12-col">   
  <div class="mdl-cell mdl-cell--12-col">   
    <h4>Listado de Envio de Retenciones</h4>
  </div>
  </div>

  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-shadow--2dp">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--12-col"> 
        <div id="gridListadoRetencion" class="k-grid-resizable-_ext"></div>
      </div>
    </div>
  </div>
</div>


<script type="text/x-kendo-template" id="tplTools">
  <div class="toolbar" style="">
    <button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent" id="LR_btnNuevoEnvioRetenciones"> <i class="material-icons">add</i> Nuevo Envio</button>    
    <!--<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-typography--text-right" id="LR_btnVolver" style="float:right;"> <i class="material-icons">keyboard_return</i> Retornar</button>-->
  </div>
</script>

<script type="text/javascript" charset="utf-8">

  kendo.culture("es-PE");

  var mainDataSourceListadoRetencion = new kendo.data.DataSource({
    transport: {
      read: {
        url: "/retenciones/wsg/procesos-listado-envio-retencion/listado-envio-retencion/",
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
        id: "envio_id",
        fields: {
          envio_id: {editable: false},
          empresa: {type:"enums", editable: false},
          fecha_envio: {type:"date", editable: false},
          nombre_envio: {type:"string", editable: false},
          estado: {type:"enums", editable: false},
          fecha_registro: {type:"date", editable: false},
          hora_registro: {type:"date", editable: false}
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

  var grid = $("#gridListadoRetencion").kendoGrid({
    toolbar: kendo.template($("#tplTools").html()),
    dataSource: mainDataSourceListadoRetencion,
    height: 550,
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
      { field: "empresa", title: 'Empresa', width:'200px', filterable: {ui: empresaFiltro}},
      { field: "fecha_envio", title: 'Fecha Envio', width:'120px', format:"{0:dd/MM/yyyy}"},
      { field: "nombre_envio", title: 'Nombre Archivo', width:'180px'},
      { field: "estado", title: 'Estado', width:'100px'},
      { field: "fecha_registro", title: 'Fecha Reg.', width:'100px', format:"{0:dd/MM/yyyy}"},
      { field: "hora_registro", title: 'Hora Reg.', width:'80px', format:"{0:t}"}
    ],
    editable: false,
    dataBound: function () {
      UpdateMDL();

      $('.ER_btnVerEnvio').click(function(e){
        e.preventDefault();

        var _idItem = $(this).data('iditem');

        MainDialog({
          tipo: 'prompt',
          titulo: 'Datos de Envio de la Retención',
          tipoContenido: 'ajax',
          idDialog: '#BP_DialogPromptMedium',
          contenido: {
            url: '/retenciones/wsg/procesos-listado-envio-retencion/ver-datos-envio',
            datos: {RR_iptIdItem: _idItem},
            success: function(){
              UpdateMDL();
            }
          },
          botones: {
            aceptar: {
              idAceptar: '#BP_btnDialogPromptMediumActualizar',
              texto: 'Actualizar',
              visible: false,
              click: function(data){
                
              }
            },
            cancelar: {
              idCancelar: '#BP_btnDialogPromptMediumCancelar',
              texto: 'Cerrar'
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
            url: "/retenciones/wsg/procesos-listado-envio-retencion/json-estados/"
          }
        }
      },
      dataTextField: "name",
      dataValueField: "id",
      optionLabel: "-- Seleccione --"
    });
  }
  
  function empresaFiltro(element) {
    element.kendoDropDownList({      
      dataSource:{
        transport: {
          read: {
            dataType: "json",
            url: "/retenciones/wsg/procesos-listado-envio-retencion/json-empresas/"
          }
        }
      },
      dataTextField: "name",
      dataValueField: "id",
      optionLabel: "-- Seleccione --"
    });
  }
  
  function totalFiltro(element) {
    element.kendoNumericTextBox();
  }

  function registroFiltro(element) {
    element.kendoDatePicker({
      format: 'dd/MM/yyyy'
    });
  }

  var startPage = function() {

    //mainDataSourceListadoRetencion.read();
    
    $('#LR_btnNuevoEnvioRetenciones').click(function(e){
      e.preventDefault();
      location.href = '/#retenciones/registro-envio-retencion';
    });
    $('#LR_btnVolver').click(function(e){
      e.preventDefault();
      location.href = '/#retenciones/listado-retencion';
    });

  }
</script>