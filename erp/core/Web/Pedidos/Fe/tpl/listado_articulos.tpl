<div class="mdl-grid mdl-grid--no-spacing">
  <div class="mdl-cell mdl-cell--12-col">   
  <div class="mdl-cell mdl-cell--12-col">   
    <h4>Listado de articulos</h4>
  </div>
  </div>

  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-shadow--2dp">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--12-col"> 
        <div id="gridListadoArticulo" class="k-grid-resizable-_ext"></div>
      </div>
    </div>
  </div>

</div>

<script type="text/x-kendo-template" id="tplToolListaArticulo">
  <div class="toolbar" style="float:right;">
	{% if accesoPrecio == 1 %}
    	<button type="button" id="LA_btnPrecioVenta" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i class="material-icons">attach_money</i> Asignar precio venta</button>  
    {% endif %}
    <button type="button" id="LA_btnSincronizar" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i class="material-icons">autorenew</i> Sincronizar artículo</button>  
    
  </div>
</script>
<script type="text/javascript" charset="utf-8">

  kendo.culture("es-PE");

  var mainDataSourceListadoArticulo = new kendo.data.DataSource({
    transport: {
      read: {
        url: "/pedidos/wsg/procesos-listado-articulo/listado-articulos/",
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
        id: "art_id",
        fields: {
          codigo: {editable: false, type: "string"},
          nombre: {editable: false, type: "string"},
          unidad_medida: {editable: false, type: "string"},
          stock: {editable: false, type: "number"},
          precio: {type: "number", editable: false},
          f_registro: {type: "date", editable: false},
          h_registro: {type: "date", editable: false},
          estado: {type: "enums", editable: false}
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
    /*,
    filter:{
      logic: 'or',
      filters: [
        {field:"tipo", operator:"eq", value:"1"}
      ]
    }*/
  });

  var grid = $("#gridListadoArticulo").kendoGrid({
    dataSource: mainDataSourceListadoArticulo,
    toolbar: kendo.template($("#tplToolListaArticulo").html()),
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
    /*scrollable: {
      virtual: true
    }, */    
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
      { field: "", width: "45px", template: "#= tool #", sortable: false},
      { field: "codigo", title: 'Código',width:'120px'},
      { field: "nombre", title: 'Artículo',width:'400px'},
      { field: "unidad_media", title: 'U. medida',width:'120px'},
      { field: "stock", title: 'Stock',width:'120px'},
      { field: "precio", title: 'Precio',width:'120px'},
      { field: "estado", title: 'Estado',width:'100px'}       
    ],
    editable: true,
    dataBound: function () {
      UpdateMDL();
    }
  }).data("kendoGrid");

  var startPage = function() {

    $('#LA_btnSincronizar').click(function(e){
      e.preventDefault();

      MainDialog({
        tipo: 'prompt',
        titulo: 'Sincronizar artículo',
        tipoContenido: 'ajax',
        idDialog: '#BP_DialogPromptXlarge',
        contenido: {
          url: '/pedidos/wsg/procesos-listado-articulo/contenido-sincronizacion',
          success: function(){
            UpdateMDL();

            $('#LA_btnSincronizarAhora').click(function(e){
              e.preventDefault();

              var _codigoArticulo = $('#LA_iptCodigoArticulo').val();

              if(_codigoArticulo == '')
              {
                SetErrMDL('#LA_iptCodigoArticulo', false);
              }
              else
              {
                $('#LA_cntInfoSincronizacion').html('<div class="mdl-spinner mdl-js-spinner is-active"></div>');
                
                UpdateMDL();

                $.ajax({
                  method: 'POST',
                  url: '/pedidos/wsg/procesos-listado-articulo/sincronizar-articulo',
                  data: {codigoArticulo: _codigoArticulo}
                })
                .done(function(jsn){
                    $('#LA_cntInfoSincronizacion').html(jsn.html);
                  /*if(jsn.status == 2)
                  {
                  }*/
                });
                
              }

            });
          }
        },
        botones: {
          aceptar: {
            idAceptar: '#BP_btnDialogPromptXlargeActualizar',
            visible: false,
            texto: 'Cincronizar'
          },
          cancelar: {
            idCancelar: '#BP_btnDialogPromptXlargeCancelar',
            texto: 'Cerrar'
          }
        }
      });
    });

    $('#LA_btnPrecioVenta').click(function(e){
      e.preventDefault();

      MainDialog({
        tipo: 'prompt',
        titulo: 'Asignar precio de venta al artículo',
        tipoContenido: 'ajax',
        idDialog: '#BP_DialogPromptXlarge',
        contenido: {
          url: '/pedidos/wsg/procesos-listado-articulo/contenido-asingar-precio',          
          frmAjx: {
            idFrm: '#LA_frmActualizarPrecioVenta',
            success: function (data){            	
              if(data.status == 1)
              {
              	$('#LA_btnBuscarCodigo').prop({disabled: false});
              }
              else if(data.status == 2)
              {
              	$('#LA_btnBuscarCodigo').prop({disabled: true});
              }
            }
          },
          success: function(){
            UpdateMDL();

            $('#LA_btnBuscarCodigo').click(function(e){
              e.preventDefault();

              var _codigoArticulo = $('#LA_iptCodigoArticuloBuscar').val();

              if(_codigoArticulo == '')
              {
                SetErrMDL('#LA_iptCodigoArticuloBuscar', false);
              }
              else
              {
                $('#LA_cntInfoAlmacenes').html('<div class="mdl-spinner mdl-js-spinner is-active"></div>');
                
                UpdateMDL();

                $.ajax({
                  method: 'POST',
                  url: '/pedidos/wsg/procesos-listado-articulo/buscar-articulo',
                  data: {codigoArticulo: _codigoArticulo}
                })
                .done(function(jsn){
                  $('#LA_cntInfoAlmacenes').html(jsn.html);
                	UpdateMDL();
                  if(jsn.status == 2)
                  {
                  	$('#BP_btnDialogPromptXlargeActualizar').removeClass('mdl-hide-_ext');
                  }
                  else
                  {
                  	$('#BP_btnDialogPromptXlargeActualizar').addClass('mdl-hide-_ext');	
                  }
                });
              }

            });
          }
        },
        botones: {
          aceptar: {
            idAceptar: '#BP_btnDialogPromptXlargeActualizar',
            visible: false,
            texto: 'Actualizar',
            click: function(data){

            }
          },
          cancelar: {
            idCancelar: '#BP_btnDialogPromptXlargeCancelar																																																																',
            texto: 'Cerrar'
          }
        }
      });
    });

  }
</script>