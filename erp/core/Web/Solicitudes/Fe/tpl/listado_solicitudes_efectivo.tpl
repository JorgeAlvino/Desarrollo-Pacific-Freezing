<div class="mdl-grid mdl-grid--no-spacing">
  <div class="mdl-cell mdl-cell--12-col">   
  <div class="mdl-cell mdl-cell--12-col">   
    <h4>Listado de solicitudes efectivo</h4>
  </div>
  </div>

  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-shadow--2dp">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--12-col"> 
        <div id="gridListadoSolicitudesEfectivo" class="k-grid-resizable-_ext"></div>
      </div>
    </div>
  </div>
</div>

<script type="text/x-kendo-template" id="tplTools">
  <div class="toolbar" style="float : left;">
    <button type="button" id="SE_btnSolicitudEfectivo" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i class="material-icons">monetization_on</i> SOLICITUD DE EFECTIVO</button>  
  </div>  
  <div class="toolbar" style="float:right;">
  </div>
</script>

<script type="text/javascript" charset="utf-8">

  kendo.culture("es-PE");

  var mainDataSourceListadoSolicitudesEfectivo = new kendo.data.DataSource({
    transport: {
      read: {
        url: "/solicitudes/wsg/procesos-listado-solicitudes-efectivo/listado-solicitudes-efectivo/",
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
          periodo: {type: "string", editable: false},          
          semana: {type: "string", editable: false},
          empresa: {type: "enums", editable: false},
          area: {type: "enums", editable: false},
          localidad: {type: "enums", editable: false},
          f_registro: {type: "date", editable: false},
          h_registro: {type: "date", editable: false},
          creador: {type: "enums", editable: false},
          estado: {type: "enums", editable: false},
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

  var grid = $("#gridListadoSolicitudesEfectivo").kendoGrid({
  	toolbar: kendo.template($("#tplTools").html()),
    dataSource: mainDataSourceListadoSolicitudesEfectivo,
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
      { field: "periodo", title: 'Periodo',width:'100px', filterable: true},
      { field: "semana", title: 'Semana',width:'80px', filterable: true},
      { field: "empresa", title: 'Empresa',width:'180px', filterable: false},
      { field: "area", title: 'Área',width:'120px', filterable: true},
      { field: "localidad", title: 'Localidad',width:'120px', filterable: false},
      { field: "f_registro", title: 'F. Registro',width:'100px', format:"{0:dd/MM/yyyy}", filterable: true},
      { field: "h_registro", title: 'H. Registro',width:'100px', format:"{0:t}", filterable: false},
      { field: "creador", title: 'Creador',width:'120px', filterable: true},
      { field: "estado", title: 'Estado', width:'120px', template: "#= tpl_estado #"}
    ],
    editable: false,
    dataBound: function () {
      UpdateMDL();

      $('.SE_linkIngresarSolicitud').click(function(e){
        e.preventDefault();
        _idSolicitud = $(this).data('idsolicitud');
        _dataPost = {idSolicitud: _idSolicitud};
        MainDialog({
          tipo: 'confirm',
          titulo: 'Precaución!',
          contenido: 'Está por ingresar la solicitud de efectivo. ¿Desea continuar?',
          idDialog: '#BP_DialogConfirm',
          botones:{
            aceptar: {
              idAceptar: '#BP_btnDialogConfirmar',
              visible: true,
              click: function(){
                $.ajax({
                  method: 'POST',
                  url: '/solicitudes/wsg/procesos-listado-solicitudes-efectivo/ingresar-solicitud-efectivo',
                  data: _dataPost
                })
                .done(function(jsn){
                  mainDataSourceListadoSolicitudesEfectivo.read();
                });
              }
            },
            cancelar: {
              idCancelar: '#BP_btnDialogCancelar'
            }
          }
        });
      });

      $('.SE_linkAprobarSolicitud').click(function(e){
        e.preventDefault();
        _idSolicitud = $(this).data('idsolicitud');
        _dataPost = {idSolicitud: _idSolicitud};
        MainDialog({
          tipo: 'confirm',
          titulo: 'Precaución!',
          contenido: 'Está por aprobar la solicitud de efectivo. ¿Desea continuar?',
          idDialog: '#BP_DialogConfirm',
          botones:{
            aceptar: {
              idAceptar: '#BP_btnDialogConfirmar',
              visible: true,
              click: function(){
                $.ajax({
                  method: 'POST',
                  url: '/solicitudes/wsg/procesos-listado-solicitudes-efectivo/aprobar-solicitud-efectivo',
                  data: _dataPost
                })
                .done(function(jsn){
                  mainDataSourceListadoSolicitudesEfectivo.read();
                });
              }
            },
            cancelar: {
              idCancelar: '#BP_btnDialogCancelar'
            }
          }
        });
      });

     	$('.SE_linkEntregarSolicitud').click(function(e){
        e.preventDefault();
        _idSolicitud = $(this).data('idsolicitud');
        _dataPost = {idSolicitud: _idSolicitud};
        MainDialog({
          tipo: 'confirm',
          titulo: 'Precaución!',
          contenido: 'Está por hacer la entrega del efectivo. ¿Desea continuar?',
          idDialog: '#BP_DialogConfirm',
          botones:{
            aceptar: {
              idAceptar: '#BP_btnDialogConfirmar',
              visible: true,
              click: function(){
                $.ajax({
                  method: 'POST',
                  url: '/solicitudes/wsg/procesos-listado-solicitudes-efectivo/entregar-solicitud-efectivo',
                  data: _dataPost
                })
                .done(function(jsn){
                  mainDataSourceListadoSolicitudesEfectivo.read();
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

  var startPage = function() { 

  	$('#SE_btnSolicitudEfectivo').click(function(e){
      e.preventDefault();
      location.href = '/#solicitudes/registro-solicitud-efectivo';
    });

  }

</script>
