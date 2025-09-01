<div class="mdl-grid mdl-grid--no-spacing">
  <div class="mdl-cell mdl-cell--12-col">   
  <div class="mdl-cell mdl-cell--12-col">   
    <h4>Listado de servicios</h4>
  </div>
  </div>

  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-shadow--2dp">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--12-col"> 
        <div id="gridListadoSerivicios" class="k-grid-resizable-_ext"></div>
      </div>
    </div>
  </div>
</div>


<script type="text/x-kendo-template" id="tplTools">
  <div class="toolbar" style="float : left;">
    <button type="button" id="LS_btnNuevoServicio" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i class="material-icons">add</i> Nueva orden de servicio</button>  
  </div>
  <div class="toolbar" style="float:right;">
    <button type="button" id="LS_btnDescargarListaServicio" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i class="material-icons">file_download</i> EXPORTAR A EXCEL</button>
  </div>
</script>

<script type="text/javascript" charset="utf-8">

  kendo.culture("es-PE");

  var mainDataSourceListadoSerivicios = new kendo.data.DataSource({
    transport: {
      read: {
        url: "/pedidos/wsg/procesos-listado-servicios/listado-servicios/",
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
        id: "ser_id",
        fields: {
          codigo: {type: "string", editable: false},
          empresa: {type: "string", editable: false},
          localidad: {type: "string", editable: false},
          area: {type: "string", editable: false},
          creador: {type: "string", editable: false},
          estado: {type: "string", editable: false},
          semana: {type: "string", editable: false},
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

  var grid = $("#gridListadoSerivicios").kendoGrid({
    toolbar: kendo.template($("#tplTools").html()),
    dataSource: mainDataSourceListadoSerivicios,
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
                gte: "Fecha inicio", //gte: "Es después o igual a",
                //gt: "Es después",
                lte: "Fecha fin" //lte: "Es anterior o igual a",
                //lt: "Es anterior a"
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
    detailInit: detailServicioDetalle,
    columns: [
      { field: "", width: "60px", template: "#= tool #", sortable: false },
      { field: "ser_id", title: 'ID', width: '100px', filterable: true },   
      { field: "codigo", title: 'Código', width: '130px', filterable: true },      
      { field: "empresa", title: 'Empresa', width: '80px', filterable: false },
      { field: "localidad", title: 'Localidad', width: '90px', filterable: false },
      { field: "area", title: 'Área', width: '120px', filterable: true },
      { field: "creador", title: 'Hecho por', width: '200px', filterable: true },
      { field: "semana", title: 'Semana', width: '80px', filterable: false },
      { field: "f_registro", title: 'F. Registro', width: '100px', format:"{0:dd/MM/yyyy}", filterable: true },
      { field: "h_registro", title: 'H. Registro', width: '100px', format:"{0:t}", filterable: false },      
      { field: "estado", title: 'Estado', width: '120px', template: "#= tpl_estado #", filterable: true }
    ],
    editable: false,
    dataBound: function () {
      UpdateMDL();

      $('.LS_linkIngresarServicio').click(function(e){
        e.preventDefault();
        _idServicio = $(this).data('idservicio');
        _dataPost = {idServicio: _idServicio};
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

      $('.LS_lnkAprobarServicio').click(function(e){
        e.preventDefault();
        _idServicio = $(this).data('idservicio');
        _dataPost = {idServicio: _idServicio};
        MainDialog({
          tipo: 'confirm',
          titulo: 'Precaución!',
          contenido: 'Esta por aprobar el servicio. ¿Desea continuar?',
          idDialog: '#BP_DialogConfirm',
          botones:{
            aceptar: {
              idAceptar: '#BP_btnDialogConfirmar',
              visible: true,
              click: function(){
                $.ajax({
                  method: 'POST',
                  url: '/pedidos/wsg/procesos-listado-servicios/aprobar-servicio/',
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

      $('.LS_lnkProcesarServicio').click(function(e){
        e.preventDefault();
        _idServicio = $(this).data('idservicio');
        _dataPost = {idServicio: _idServicio};
        MainDialog({
          tipo: 'prompt',
          titulo: 'Procesamiento del servicio',
          tipoContenido: 'ajax',
          idDialog: '#BP_DialogPromptXlarge',
          contenido: {
            url: '/pedidos/wsg/procesos-listado-servicios/contenido-procesamiento-servicio/',
            datos: _dataPost,
            frmAjx:{
              idFrm: '#PS_frmProcesamientoServicio',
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
                  mainDataSourceListadoSerivicios.read();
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
              texto: 'Procesar'              
            },
            cancelar: {
              idCancelar: '#BP_btnDialogPromptXlargeCancelar'
            }
          }
        });
      });

      $('.LS_lnkDarConformidadServicio').click(function(e){
        e.preventDefault();
        _idServicio = $(this).data('idservicio');
        _dataPost = {idServicio: _idServicio};
        MainDialog({
          tipo: 'confirm',
          titulo: 'Precaución!',
          contenido: 'Esta por dar conformidad al servicio. ¿Desea continuar?',
          idDialog: '#BP_DialogConfirm',
          botones:{
            aceptar: {
              idAceptar: '#BP_btnDialogConfirmar',
              visible: true,
              click: function(){
                $.ajax({
                  method: 'POST',
                  url: '/pedidos/wsg/procesos-listado-servicios/dar-conformidad-servicio/',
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

      $('.LS_lnkEliminarServicio').click(function(e){
        e.preventDefault();
        _idServicio = $(this).data('idservicio');
        _dataPost = {idServicio: _idServicio};
        //MainDialogConfirm('Advertencia!', '¿Desea eliminar el Pedido junto a los artículos que estan en petición?.', _urlPost, _dataPost, mainDataSourceListadoPedido, 'grid');
        MainDialog({
          tipo: 'confirm',
          titulo: 'Advertencia!',
          contenido: '¿Desea eliminar la orden de servicio junto a los items que estan en petición?.',
          idDialog: '#BP_DialogConfirm',
          botones: {
            aceptar: {
              idAceptar: '#BP_btnDialogConfirmar',
              visible: true,
              click: function(){
                $.ajax({
                  method: 'POST',
                  url: '/pedidos/wsg/procesos-listado-servicios/eliminar-servicio',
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
    }
  }).data("kendoGrid");
	
	function detailServicioDetalle(e){

    detailDataSourceListadoServiciosDetalle = new kendo.data.DataSource({
      transport: {
        read: {
          url: "/pedidos/wsg/procesos-listado-servicios/listado-servicios-detalle/",
          dataType: "jsonp",
          type:'post',
          data:{idServicio: e.data.ser_id}
        }
      },
      pageSize: 40,
      schema: {
        data: 'data'
      }
    });
          
    $("<div/>").appendTo(e.detailCell).kendoGrid({
      dataSource: detailDataSourceListadoServiciosDetalle,
      scrollable: false,
      autoBind: true,
      columns: [        
        { field: 'tipo', title: 'Tipo Servicio', width: '80px'},
        { field: 'descripcion', title: 'Servicio', width: '150px'},
        { field: 'centrocosto', title: 'C. Costo', width: '100px'},
        { field: 'moneda', title: 'Moneda', width: '100px'},
        { field: 'importe', title: 'Importe', width: '100px'}
      ]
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

  function semanaFiltro(element) {
    element.kendoDropDownList({      
      dataSource:{
        transport: {
          read: {
            dataType: "json",
            url: "/pedidos/wsg/procesos-listado-servicios/json-semanas/"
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
            url: "/pedidos/wsg/procesos-listado-servicios/json-estados/"
          }
        }
      },
      dataTextField: "name",
      dataValueField: "id",
      optionLabel: "-- Seleccione --"
    });
  }

  var startPage = function() {
    
    $('#LS_btnNuevoServicio').click(function(e){
      e.preventDefault();
      location.href = '/#pedidos/registro-servicio';
    });

    $("#LS_btnDescargarListaServicio").click(function(e){
			e.preventDefault();

			var _linkDescargaXls = '/pedidos/wsg/procesos-listado-servicios/descargar-excel-servicios/';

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
