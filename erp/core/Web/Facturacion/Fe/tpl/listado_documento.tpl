<div class="mdl-grid mdl-grid--no-spacing">
	<div class="mdl-cell mdl-cell--12-col">   
		<div class="mdl-cell mdl-cell--12-col">   
    		<h4>Listado de Documentos Electrónicos</h4>
		</div>
	</div>

	<div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-shadow--2dp">
	    <div class="mdl-grid">
    		<div class="mdl-cell mdl-cell--12-col"> 
	    		<div id="gridListadoDocumento" class="k-grid-resizable-_ext"></div>
	    	</div>
    	</div>
	</div>
</div>

<script type="text/x-kendo-template" id="tplToolListaDocumento">
	{# botones de crear eliminados a pedido del sr yow, pues se encuentran desactualizados #}
	{#<div class="toolbar" style="float:left;">
		<button type="button" id="LD_btnRegistroFactura" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i class="material-icons">add</i> Reg. Factura</button>  
		<button type="button" id="LD_btnRegistroBoleta" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i class="material-icons">add</i> Reg. Boleta</button>  
		<button type="button" id="LD_btnRegistroNotaCredito" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i class="material-icons">add</i> Reg. Nota de crédito</button>  
		<button type="button" id="LD_btnRegistroNotaDebito" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i class="material-icons">add</i> Reg. Nota de dédito</button>  
	</div>#}
	<div class="toolbar" style="float:left;">
		<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent" id="LD_btnDescargarLista"> <i class="material-icons">file_download</i> Descargar Lista</button>
	</div>
</script>

<script type="text/javascript" charset="utf-8">

  kendo.culture("es-PE");

  var mainDataSourceListadoDocumento = new kendo.data.DataSource({
    transport: {
      read: {
        url: "/facturacion/wsg/procesos-listado-documento/listado-documento/",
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
        id: "doc_id",
        fields: {
          doc_id: {editable: false},
          empresa: {type:"enums", editable: false},
          documento: {type:"enums", editable: false},
          estado: {type:"enums", editable: false},
          estado_sunat: {type:"enums", editable: false},
          serie: {type:"string", editable: false},
          codigo: {type:"string", editable: false},
          razon_social: {type:"string", editable: false},
          f_emision: {type:"date", editable: false},
          h_emision: {type:"date", editable: false},
          moneda: {type:"enums", editable: false},
          total: {type:"number", editable: false},
          f_registro: {type:"date", editable: false},
          h_registro: {type:"date", editable: false},
          creador: {type: "string", editable: false}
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

  var grid = $("#gridListadoDocumento").kendoGrid({
    dataSource: mainDataSourceListadoDocumento,
    toolbar: kendo.template($("#tplToolListaDocumento").html()),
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
    //scrollable:true,    
    sortable: {
      mode: "multiple",
      allowUnsort: true
    },
    scrollable:true,
    /*scrollable: {
      virtual: true
    },*/
    pageable: {
      refresh: true,
      buttonCount: 5,
      messages: {
        display: "Listando {0}-{1} de {2} registros"
      }
    },
    autoBind: true,
    detailInit: detailDocumentoDetalle,
    columns: [
      { field: "", width: "100px", template: "#= tool #", sortable: false},
      { field: "doc_id", title: 'Nro',width:'150px'},
      { field: "empresa", title: 'Emisor',width:'150px', filterable: {ui: emisorFiltro}},
      { field: "documento", title: 'Documento',width:'150px', filterable: {ui: documentoFiltro}},
      { field: "estado", title: 'Estado', width:'150px', template: "#= tpl_estado #", filterable: {ui: estadoFiltro}},
      { field: "estado_sunat", title: 'Efact',width:'150px', template: "#= tpl_estado_sunat #", filterable: {ui: estadoSunatFiltro}},
      { field: "serie", title: 'Serie',width:'150px'},
      { field: "codigo", title: 'Código',width:'150px'},
      { field: "razon_social", title: 'Empresa/Persona',width:'250px'},
      { field: "f_emision", title: 'F. Emisión',width:'150px', format:"{0:dd/MM/yyyy}", filterable: {ui: registroFiltro}},
      { field: "h_emision", title: 'H. Emisión',width:'150px', format:"{0:t}", filterable: false},
      { field: "moneda", title: 'Moneda',width:'150px', filterable: {ui: monedaFiltro}},
      { field: "total", title: 'Total',width:'150px', format:"{0:n2}", filterable:{ui: totalFiltro}},
      { field: "f_registro", title: 'F. Registro',width:'150px', format:"{0:dd/MM/yyyy}", filterable: {ui: registroFiltro}},
      { field: "h_registro", title: 'H. Registro',width:'150px', format:"{0:t}", filterable: false},
      { field: "creador", title: 'Creado por', width: "320px", filterable: false}
    ],
    editable: false,
    dataBound: function () {
      UpdateMDL();

      //Ingresar Documento
      $('.LD_linkIngresarDocumento').click(function(e){
        e.preventDefault();
        _urlPost = $(this).attr('href');
        _idDocumento = $(this).data('iddocumento');
        _dataPost = {idDocumento: _idDocumento};
        MainDialog({
          tipo: 'confirm',
          titulo: 'Precaución!',
          contenido: 'Esta por ingresar el documento. ¿Desea continuar?',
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
                  mainDataSourceListadoDocumento.read();                      
                });
              }
            },
            cancelar: {
              idCancelar: '#BP_btnDialogCancelar'
            }
          }
        });
      });
      
      //Aprobacion Parcial Documento
      $('.LD_lnkAprobacionParcialDocumento').click(function(e){
        e.preventDefault();
        _urlPost = $(this).attr('href');
        _idDocumento = $(this).data('iddocumento');
        _dataPost = {idDocumento: _idDocumento};

        MainDialog({
        	tipo: 'prompt',
        	titulo: 'Aprobación de documento',
        	tipoContenido: 'ajax',
        	idDialog: '#BP_DialogPromptSmall',
        	contenido: {
        		url: 'facturacion/wsg/procesos-listado-documento/configuracion-aprobar-documento',
        		datos: _dataPost,
        		success: function(){
        			UpdateMDL();

        			//alert(_FechaEmisionFormatMin);

        			$('#FE_iptFechaEmision').kendoDatePicker({
					      format: "dd/MM/yyyy",
					      culture: "es-PE",
					      min: new Date('2018, Mar, 1'),
					      max: new Date(),
					      change: function(){
					        //SetValMDL('#NP_iptFechaNacimiento',this.value(),true);
					        SetKdDtMDL('#FE_iptFechaEmision');
					      },
					      open: function(e) {
					        //e.preventDefault(); //prevent popup opening
					      }
					    });

					    var _FechaEmisionFormatMin = "'" + $('#FE_iptFechaEmisionFormatMin').val() + "'";

					    var _RP_iptFechaEmision = $('#FE_iptFechaEmision').data("kendoDatePicker");

					    _RP_iptFechaEmision.setOptions({
                min: new Date(_FechaEmisionFormatMin)
              });
        		},
        		frmAjx: {
        			idFrm: '#FE_frmAprobarDocumento',
        			success: function (data){
        				if(data.status == 2)
        				{
        					mainDataSourceListadoDocumento.read();
        				}
        				if(data.status == 1)
        				{
        					SetErrMDL('#FE_iptFechaEmision', true, true);
        				}
        			}
        		}
        	},
        	botones: {
	          aceptar: {
	            idAceptar: '#BP_btnDialogPromptSmallActualizar',
	            texto: 'Aprobar',
	            visible: true
	          },
	          cancelar: {
	            idCancelar: '#BP_btnDialogPromptSmallCancelar',
	            texto: 'Cerrar'
	          }
	        }
        });
        /*MainDialog({
          tipo: 'confirm',
          titulo: 'Precaución!',
          contenido: 'Esta por aprobar el pedido. ¿Desea continuar?',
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
                  mainDataSourceListadoDocumento.read();                      
                });
              }
            },
            cancelar: {
              idCancelar: '#BP_btnDialogCancelar'
            }
          }
        });*/
      });
      
      //Aprobar Documento
      $('.LD_lnkAprobarDocumento').click(function(e){
        e.preventDefault();
        _urlPost = $(this).attr('href');
        _idDocumento = $(this).data('iddocumento');
        _dataPost = {idDocumento: _idDocumento};
        MainDialog({
          tipo: 'confirm',
          titulo: 'Precaución!',
          contenido: 'Esta por aprobar el pedido. Esta Acción asignará el correlativo y la fecha de emisión al documento. ¿Desea continuar?',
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
                  mainDataSourceListadoDocumento.read();
                });
              }
            },
            cancelar: {
              idCancelar: '#BP_btnDialogCancelar'
            }
          }
        });
      });

      //enviar Documento
      $('.LD_lnkEnviarDocumento').click(function(e){
        e.preventDefault();
        _idDocumento = $(this).data('iddocumento');

        MainDialog({
          tipo: 'prompt',
          titulo: 'Enviar Documento a Sunat',
          tipoContenido: 'ajax',
          idDialog: '#BP_DialogPromptMedium',
          contenido: {
            url: '/facturacion/ws/configuracion-enviar-documento',
            datos:{idDocumento: _idDocumento},
            success: function(){
              UpdateMDL();
            },
            frmAjx: {
              idFrm: '#LD_frmEnviarDocumento'
            }
          },
          botones: {
            aceptar: {
              idAceptar: '#BP_btnDialogPromptMediumActualizar',
              texto: 'Guardar',
              visible: false
            },
            cancelar: {
              idCancelar: '#BP_btnDialogPromptMediumCancelar',
              texto: 'Cerrar',
              click: function(){
              	mainDataSourceListadoDocumento.read();
              }
            }
          }
        });
      });

      //consultar Documento
      $('.LD_lnkConsultarDocumento').click(function(e){
        e.preventDefault();
        _idDocumento = $(this).data('iddocumento');

        MainDialog({
          tipo: 'prompt',
          titulo: 'Consultar Documento a Sunat',
          tipoContenido: 'ajax',
          idDialog: '#BP_DialogPromptMedium',
          contenido: {
            url: '/facturacion/ws/configuracion-consultar-documento',
            datos:{idDocumento: _idDocumento},
            success: function(){
              UpdateMDL();
            },
            frmAjx: {
              idFrm: '#LD_frmEnviarDocumento'
            }
          },
          botones: {
            aceptar: {
              idAceptar: '#BP_btnDialogPromptMediumActualizar',
              texto: 'Guardar',
              visible: false
            },
            cancelar: {
              idCancelar: '#BP_btnDialogPromptMediumCancelar',
              texto: 'Cerrar',
              click: function(){
              	mainDataSourceListadoDocumento.read();
              }
            }
          }
        });
      });

      //Dar de baja Documento
      $('.LD_lnkDarBajaDocumento').click(function(e){
        e.preventDefault();
        _urlPost = $(this).attr('href');
        _idDocumento = $(this).data('iddocumento');
        _dataPost = {idDocumento: _idDocumento};

        MainDialog({
        	tipo: 'prompt',
        	titulo: 'Comunicación de baja',
        	tipoContenido: 'ajax',
        	idDialog: '#BP_DialogPromptSmall',
        	contenido: {
        		url: 'facturacion/wsg/procesos-listado-documento/configuracion-dar-baja-documento',
        		datos: _dataPost,
        		success: function(){
        			UpdateMDL();
        			
        		},
        		frmAjx: {
        			idFrm: '#FE_frmDarBajaDocumento',
        			success: function (data){
        				if(data.status == 2)
        				{
        					mainDataSourceListadoDocumento.read();
        				}
        				if(data.status == 1)
        				{
        					SetErrMDL('#FE_iptMotivoBaja', false);
        				}
        			}
        		}
        	},
        	botones: {
	          aceptar: {
	            idAceptar: '#BP_btnDialogPromptSmallActualizar',
	            texto: 'Proceder',
	            visible: true
	          },
	          cancelar: {
	            idCancelar: '#BP_btnDialogPromptSmallCancelar',
	            texto: 'Cerrar'
	          }
	        }
        });
      });

      //eliminar Documento
      $('.LD_lnkEliminarDocumento').click(function(e){
        e.preventDefault();
        _urlPost = $(this).attr('href');
        _idDocumento = $(this).data('iddocumento');
        _dataPost = {idDocumento: _idDocumento};        
        MainDialog({
          tipo: 'confirm',
          titulo: 'Advertencia!',
          contenido: '¿Desea eliminar el documento junto a los items que estan listados?.',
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
                  mainDataSourceListadoDocumento.read();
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

  function estadoSunatFiltro(element) {
    element.kendoDropDownList({      
      dataSource:{
        transport: {
          read: {
            dataType: "json",
            url: "/facturacion/wsg/procesos-listado-documento/json-estados-sunat/"
          }
        }
      },
      dataTextField: "name",
      dataValueField: "id",
      optionLabel: "-- Seleccione --"
    });
  }

  function emisorFiltro(element) {
    element.kendoDropDownList({      
      dataSource:{
        transport: {
          read: {
            dataType: "json",
            url: "/facturacion/wsg/procesos-listado-documento/json-empresas/"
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
  
  function monedaFiltro(element) {
    element.kendoDropDownList({      
      dataSource:{
        transport: {
          read: {
            dataType: "json",
            url: "/facturacion/wsg/procesos-listado-documento/json-monedas/"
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

    mainDataSourceListadoDocumento.read();
    

    $('#LD_btnRegistroFactura').click(function(e){
      e.preventDefault();
      $.ajax({
        method: 'POST',
        url: '/facturacion/wsg/procesos-registro-documento/guardar-tipo-documento',
        data: {RD_iptTipoDocumento: 1} //de acuerdo a la db el id 1 es factura
      })
      .done(function(jsn){
        if(jsn.status == 2)
        {
          location.href = '/#facturacion/registro-documento';
        }
      });
    });
    
    $('#LD_btnRegistroBoleta').click(function(e){
      e.preventDefault();
      $.ajax({
        method: 'POST',
        url: '/facturacion/wsg/procesos-registro-documento/guardar-tipo-documento',
        data: {RD_iptTipoDocumento: 2} //de acuerdo a la db el id 2 es boleta
      })
      .done(function(jsn){
        if(jsn.status == 2)
        {
          location.href = '/#facturacion/registro-documento';
        }
      });
    });
    
    $('#LD_btnRegistroNotaCredito').click(function(e){
      e.preventDefault();
      $.ajax({
        method: 'POST',
        url: '/facturacion/wsg/procesos-registro-documento/guardar-tipo-documento',
        data: {RD_iptTipoDocumento: 3} //de acuerdo a la db el id 3 es nota crédito
      })
      .done(function(jsn){
        if(jsn.status == 2)
        {
          location.href = '/#facturacion/registro-documento';
        }
      });
    });
    
    $('#LD_btnRegistroNotaDebito').click(function(e){
      e.preventDefault();
      $.ajax({
        method: 'POST',
        url: '/facturacion/wsg/procesos-registro-documento/guardar-tipo-documento',
        data: {RD_iptTipoDocumento: 4} //de acuerdo a la db el id 4 es nota dédito
      })
      .done(function(jsn){
        if(jsn.status == 2)
        {
          location.href = '/#facturacion/registro-documento';
        }
      });
    });

    $("#LD_btnDescargarLista").click(function(e){
			e.preventDefault();

			var _linkDescargaXls = '/facturacion/wsg/procesos-listado-documento/descargar-excel-documentos/';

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