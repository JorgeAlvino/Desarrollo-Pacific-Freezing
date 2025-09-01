<div class="mdl-grid mdl-grid--no-spacing">
  <div class="mdl-cell mdl-cell--12-col">   
	  <div class="mdl-cell mdl-cell--12-col">   
	    <h4>Listado de rendiciones</h4>
	  </div>
  </div>

  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-shadow--2dp">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--12-col"> 
        <div id="gridListadoRendiciones" class="k-grid-resizable-_ext"></div>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript" charset="utf-8">

  kendo.culture("es-PE");

  var mainDataSourceListadoRendiciones = new kendo.data.DataSource({
    transport: {
      read: {
        url: "/fondos/wsg/procesos-listado-rendiciones/listado-rendiciones/",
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
        id: "idsolicitud",
        fields: {
          empresa: {type: "string", editable: false},
          solicitud: {type: "string", editable: false},
          rendicion: {type: "string", editable: false},
          f_registro: {type: "date", editable: false},
          h_registro: {type: "date", editable: false},
          revisor: {type: "enums", editable: false},
          estado: {type: "enums", editable: false},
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

  var grid = $("#gridListadoRendiciones").kendoGrid({
  	//toolbar: kendo.template($("#tplTools").html()),
    dataSource: mainDataSourceListadoRendiciones,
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
      { field: "", width: "45px", template: "#= tool #", sortable: false},
      //{ field: "id_rendicion", title: '#',width:'50px', filterable: false},
      { field: "estado", title: 'Estado', width:'100px', template: "#= tpl_estado #"},
      { field: "codigo_rendicion", title: 'C. Rendición',width:'90px'},
      { field: "codigo_fondo", title: 'C. Fondo',width:'90px'},
      { field: "semana", title: 'Sem.',width:'60px'},
      { title: "Resumen de la rendición", headerAttributes: { style: "text-align: center; color: #B89B53; font-weight: bold;"},
        columns:
        [
          { field: "total_items", title: 'N. Items', width:'100px', filterable: false, attributes: { style: 'color: darkblue;' } },
          { field: "total_entregado", title: 'Total Entregado', width:'100px', filterable: false, attributes: { style: 'color: darkviolet;' } },
          { field: "total_rendido", title: 'Total Rendido', width:'100px', filterable: false, attributes: { style: 'color: darkgreen;' } },
          { field: "total_restante", title: 'Total Restante', width:'100px', filterable: false, attributes: { style: 'color: red;' } },
          { field: "total_devuelto", title: 'Total Devuelto', width:'100px', filterable: false, attributes: { style: 'color: brown;' } }
        ]
      },
      { field: "f_registro", title: 'F. Registro',width:'90px', format:"{0:dd/MM/yyyy}", filterable: true},
      { field: "h_registro", title: 'H. Registro',width:'90px', format:"{0:t}", filterable: true}
    ],
    editable: false,
    dataBound: function () {
      UpdateMDL();
      
      $('.RS_linkAtenderRendicion').click(function(e){
        e.preventDefault();
        _idSolicitud = $(this).data('idsolicitud');
        _dataPost = {idSolicitud: _idSolicitud};
        MainDialog({
          tipo: 'prompt',
          titulo: 'Atender Rendición',
          tipoContenido: 'ajax',
          idDialog: '#BP_DialogPromptXlarge',
          contenido: {
            url: '/solicitudes/wsg/procesos-listado-rendiciones/contenido-atender-rendicion/',
            datos: _dataPost,
            frmAjx:{
              idFrm: '#AR_frmAtenderRendicion',
              success: function (data){
                if (data.status == 1)
                {
                  $.each(data.error, function(i, val){
                    SetErrMDL('#' + i, false);
                    console.log(i);
                  });
                }

                if(data.status == 2)
                {
                  mainDataSourceListadoRendiciones.read();
                }
              }
            },
            success: function(){
              UpdateMDL();              
            }
          },
          botones:{
            aceptar: {
              idAceptar: '#BP_btnDialogPromptXlargeActualizar',
              visible: true,
              texto: 'Atender'              
            },
            cancelar: {
              idCancelar: '#BP_btnDialogPromptXlargeCancelar'
            }
          }
        });
      });

      $('.RS_linkVerRendicion').click(function(e){
      	e.preventDefault();
      	var _idSolicitud = $(this).data('idsolicitud');

      	MainDialog({
      		tipo: 'prompt',
      		titulo: 'Resumen de rendicion',
      		tipoContenido: 'ajax',
      		idDialog: '#BP_DialogPromptXlarge',
      		contenido:{
      			url: '/solicitudes/wsg/procesos-listado-rendiciones/contenido-ver-rendicion',
      			datos: {idSolicitud: _idSolicitud},
      			success: function(){
      				UpdateMDL();
      			}
      		},
      		botones:{
      			aceptar:{      				
      				idAceptar: '#BP_btnDialogPromptXlargeActualizar',
      				visible: false
      			},
      			cancelar:{
      				idCancelar: '#BP_btnDialogPromptXlargeCancelar',
      				texto: 'Cerrar'
      			}
      		}
      	});
      });
      
    }
  }).data("kendoGrid");

  var startPage = function() {
  }

</script>
