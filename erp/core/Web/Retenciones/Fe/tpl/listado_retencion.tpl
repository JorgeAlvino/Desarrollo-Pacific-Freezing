<div class="mdl-grid mdl-grid--no-spacing">
  <div class="mdl-cell mdl-cell--12-col">   
  <div class="mdl-cell mdl-cell--12-col">   
    <h4>Listado de Retención</h4>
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
    <button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent" id="LR_btnListaEnvios"> <i class="material-icons">list</i> Lista Envios</button>
    <button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent" id="LR_btnNuevaRetencion"> <i class="material-icons">add</i> Nueva Retención</button>
  </div>
</script>

<script type="text/javascript" charset="utf-8">

  kendo.culture("es-PE");

  var mainDataSourceListadoRetencion = new kendo.data.DataSource({
    transport: {
      read: {
        url: "/retenciones/wsg/procesos-listado-retencion/listado-retencion/",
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
        id: "retencion_id",
        fields: {
          retencion_id: {editable: false},
          serie: {type:"string", editable: false},
          numero: {type:"string", editable: false},
          fecha_emision: {type:"date", editable: false},
          ruc: {type:"string", editable: false},
          razon_social: {type:"string", editable: false},
          tasa_retencion: {type:"nunber", editable: false},
          regimen: {type:"number", editable: false},
          importe_total_retenido: {type:"decimal", editable: false},
          importe_total_pagado: {type:"decimal", editable: false},
          tipo_moneda: {type:"enums", editable: false},
          fecha_registro: {type:"date", editable: false},
          hora_registro: {type:"date", editable: false},
          retencion_estado: {type:"enums", editable: false}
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
    //toolbar: kendo.template($("#tplTools").html()),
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
      { field: "serie", title: 'Serie CR', width:'100px'},
      { field: "numero", title: 'Número CR', width:'120px'},
      { field: "fecha_emision", title: 'F. Emisión CR', width:'100px', format:"{0:dd/MM/yyyy}"},
      { field: "ruc", title: 'RUC', width:'120px'},
      { field: "razon_social", title: 'Razon Social', width:'300px'},
      { field: "tasa_retencion", title: 'Tasa Retención', width:'100px'},
      { field: "regimen", title: 'Regimen', width:'120px'},
      { field: "importe_total_retenido", title: 'Total Retenido Soles', width:'120px'},
      { field: "importe_total_pagado", title: 'Total Pagado Soles', width:'100px'},
      { field: "tipo_moneda", title: 'Tipo moneda', width:'120px'},
      { field: "retencion_estado", title: 'Estado', width:'100px'},
      { field: "fecha_registro", title: 'Fecha registro.', width:'120px', format:"{0:dd/MM/yyyy}"},
      { field: "hora_registro", title: 'Hora registro', width:'100px', format:"{0:t}", filterable: false}
    ],
    editable: false,
    dataBound: function () {
      UpdateMDL();

      $('.LR_lnkIngresarRetencion').click(function(e){
        e.preventDefault();
        _urlPost = $(this).attr('href');
        _idRetencion = $(this).data('idretencion');
        _dataPost = {idRetencion: _idRetencion};
        MainDialog({
          tipo: 'confirm',
          titulo: 'Precaución!',
          contenido: 'Esta por Ingresar y notificar de la retención. ¿Desea continuar?',
          idDialog: '#BP_DialogConfirm',
          botones:{
            aceptar: {
              idAceptar: '#BP_btnDialogConfirmar',
              visible: true,
              click: function(){
                $.ajax({
                  method: 'POST',
                  url: _urlPost,
                  data: _dataPost
                })
                .done(function(jsn){
                  mainDataSourceListadoRetencion.read();                      
                });
              }
            },
            cancelar: {
              idCancelar: '#BP_btnDialogCancelar'
            }
          }
        });
      });

      $('.LR_lnkEliminarRetencion').click(function(e){
        e.preventDefault();
        _urlPost = $(this).attr('href');
        _idRetencion = $(this).data('idretencion');
        _dataPost = {idRetencion: _idRetencion};        
        MainDialog({
          tipo: 'confirm',
          titulo: 'Advertencia!',
          contenido: '¿Desea eliminar la retención?.',
          idDialog: '#BP_DialogConfirm',
          botones: {
            aceptar: {
              idAceptar: '#BP_btnDialogConfirmar',
              visible: true,
              click: function(){
                $.ajax({
                  method: 'POST',
                  url: _urlPost,
                  data: _dataPost
                })
                .done(function(jsn){
                  mainDataSourceListadoRetencion.read();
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
  
  function estadoFiltro(element) {
    element.kendoDropDownList({      
      dataSource:{
        transport: {
          read: {
            dataType: "json",
            url: "/facturacion/wsg/procesos-listado-documento/json-estados/"
          }
        }
      },
      dataTextField: "name",
      dataValueField: "id",
      optionLabel: "-- Seleccione --"
    });
  }
  
  function documentoFiltro(element) {
    element.kendoDropDownList({      
      dataSource:{
        transport: {
          read: {
            dataType: "json",
            url: "/facturacion/wsg/procesos-listado-documento/json-documentos/"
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


  function detailDocumentoDetalle(e){
    
    detailDataSourceListadoDocumentoDetalle = new kendo.data.DataSource({
      transport: {
        read: {
          url: "/facturacion/wsg/procesos-listado-documento/listado-documento-detalle/",
          dataType: "jsonp",
          type:'post',
          data:{idDocumento: e.data.doc_id}
        }
      },
      pageSize: 40,
      schema: {
        data: 'data'
      }
    });
          
    $("<div/>").appendTo(e.detailCell).kendoGrid({
      dataSource: detailDataSourceListadoDocumentoDetalle,
      scrollable: false,
      autoBind: true,
      columns: [
        { field: "producto", title: 'Producto/Servicio', width: "200px"},
        { field: "unidad_medida", title: 'Und. Med.'},
        { field: "afectacion", title: 'Afec. IGV'},
        { field: "cantidad", title: 'Cantidad'},
        { field: "val_unitario", title: 'Val. Unit.'},
        { field: "sub_total", title: 'Sub Total'},
        { field: "total", title: 'Total'}
      ],
      dataBound: function(){
        UpdateMDL();
      }
    });
  }

  var startPage = function() {

    //mainDataSourceListadoRetencion.read();
    
    $('#LR_btnNuevaRetencion').click(function(e){
      e.preventDefault();
      location.href = '/#facturacion/registro-retencion';
    });
    $('#LR_btnListaEnvios').click(function(e){
      e.preventDefault();
      location.href = '/#facturacion/listado-envios-retenciones';
    });

  }
</script>