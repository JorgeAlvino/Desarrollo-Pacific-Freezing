<div class="mdl-grid mdl-grid--no-spacing">
  <div class="mdl-cell mdl-cell--12-col">   
  <div class="mdl-cell mdl-cell--12-col">   
    <h4>Listado de pedidos: lista por Items</h4>
  </div>
  </div>

  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-shadow--2dp">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--12-col"> 
        <div id="gridListadoPedido" class="k-grid-resizable-_ext"></div>
      </div>
    </div>
  </div>

</div>

<script type="text/x-kendo-template" id="tplToolListaPedido">
  <div class="toolbar" style="float:left;">
    <button type="button" id="LP_btnRegistroPedido" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i class="material-icons">add</i> Registro pedido</button>  
  </div>
  <div class="toolbar" style="float:right;">
    <label class="category-label" for="tipoLista">Tipo de listado:</label>
    <select id="tipoLista">
      <option value="1"{% if listaTipo == 1 %} selected="selected"{% endif %}>Listar por Pedidos</option>
      <option value="2"{% if listaTipo == 2 %} selected="selected"{% endif %}>Listar por Items</option>
    </select>
  	<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent" id="LP_btnDescargarLista"> <i class="material-icons">file_download</i> Descargar Lista</button>
  </div>
</script>
<script type="text/javascript" charset="utf-8">

  kendo.culture("es-PE");

  var mainDataSourceListadoPedido = new kendo.data.DataSource({
    transport: {
      read: {
        url: "/pedidos/wsg/procesos-listado-pedido/listado-pedido-items/",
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
        id: "ped_id",
        fields: {
          codigo: {editable: false, type: "string"},
          nombre: {type: "string", editable: false},
          ecc_codigo: {type: "string", editable: false},
          cantidad: {type: "string", editable: false},
          reposicion: {type: "string", editable: false},
          estado: {type: "enums", editable: false},
          f_registro: {type: "date", editable: false},
          pedido_codigo: {type: "string", editable: false},
          pedido_estado: {type: "enums", editable: false},
          empresa: {type: "enums", editable: false},
          area: {type: "string", editable: false},
          persona: {type: "string", editable: false}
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

  var grid = $("#gridListadoPedido").kendoGrid({
    dataSource: mainDataSourceListadoPedido,
    toolbar: kendo.template($("#tplToolListaPedido").html()),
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
    sortable: {
      mode: "multiple",
      allowUnsort: true
    },
    resizable: true,
    scrollable:true,    
    pageable: {
      refresh: true,
      buttonCount: 5,
      messages: {
        display: "Listando {0}-{1} de {2} registros"
      }
    },
    autoBind: true,
    columns: [
    	{ field: "&nbsp;", width: "50px", template: "#= tool #", sortable: false, filterable: false },
    	{ field: "estado", title: 'Estado', width: "160px", template: "#= tpl_estado #", filterable: {ui: estadoFiltro}},
      { field: "codigo", title: 'Código', width: "140px", filterable: true},
      { field: "nombre", title: 'Producto', width: "260px", filterable: true},
      //{ field: "ecc_codigo", title: 'C. Costo', width: "100px"},
      { field: "cantidad", title: 'Cantidad', width: "100px", filterable: false},
      { field: "reposicion", title: 'Reposición', width: "100px", filterable: false},      
      { field: "pedido_codigo", title: 'Cod. Pedido', width: "130px"},
      { field: "empresa", title: 'Empresa',width:'80px', filterable: false},
      { field: "area", title: 'Área',width:'150px'},
      { field: "persona", title: 'Hecho por',width:'150px'},
      { field: "f_registro", title: 'F. Registro',width:'100px', format:"{0:dd/MM/yyyy}"},
    ],
    editable: false,
    dataBound: function () {
      UpdateMDL();      
    }
  }).data("kendoGrid");  
  
  function estadoFiltro(element) {
    element.kendoDropDownList({      
      dataSource:{
        transport: {
          read: {
            dataType: "json",
            url: "/pedidos/wsg/procesos-listado-pedido/json-estados/"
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
            url: "/pedidos/wsg/procesos-listado-pedido/json-empresas/"
          }
        }
      },
      dataTextField: "name",
      dataValueField: "id",
      optionLabel: "-- Seleccione --"
    });
  }
  
  var startPage = function() {
    
    $("#tipoLista").kendoDropDownList();

    $('#tipoLista').change(function(e){
      var _idTipoLista = $(this).val();
      $.ajax({
        method: 'POST',
        url: '/pedidos/wsg/procesos-listado-pedido/asignar-tipo-listado',
        data:{idTipoLista: _idTipoLista}
      })
      .done(function(jsn){
        location.href = '#pedidos/listado-pedido/tipo-lista-' + _idTipoLista;
      });

    });

    $('#LP_btnRegistroPedido').click(function(e){
      e.preventDefault();
      location.href = '#pedidos/registro-pedido';
    });

    $("#LP_btnDescargarLista").click(function(e){
			e.preventDefault();

			var _linkDescargaXls = '/pedidos/wsg/procesos-listado-pedido/descargar-excel-items/';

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