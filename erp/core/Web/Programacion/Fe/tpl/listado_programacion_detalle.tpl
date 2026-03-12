{% if !verProgramacion %}
<div class="mdl-grid">
  <div class="mdl-cell mdl-cell--12-col mdl-cell--middle">
    <h4>El Documento no puede ser mostrado, consulte al administrador del sistema.</h4>
  </div> 
</div>  
<script type="text/javascript">
  var startPage = function(){}
</script>
{% else %}
<div class="mdl-grid mdl-grid--no-spacing">
  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-shadow--2dp">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--6-col">
      	<h4>Semana {{ rsPrpProgramacion['prg_semana'] }} ({{ rsPrpProgramacion['prg_fecha_inicio_semana_format'] }} al {{ rsPrpProgramacion['prg_fecha_fin_semana_format'] }})</h4>
      </div>
      <div class="mdl-cell mdl-cell--6-col mdl-typography--text-right">
      	<h4>{{ rsPrpProgramacion['emp_nombre'] }}</h4>
      </div>
      <div class="mdl-cell mdl-cell--12-col"> 
        <div id="gridListadoProgramacionDetalle" class="k-grid-resizable-_ext"></div>
      </div>
    </div>
  </div> 
</div>


<script type="text/x-kendo-template" id="tplTools">
  <div class="toolbar" style="float:left;">
  	<button type="button" id="DP_btnNuevaOrdenPago" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i class="material-icons">add</i> Generar orden de pago</button>
  </div>
  <div class="toolbar" style="float:right;">
  	<button type="button" id="DP_btnVolver" class="mdl-button mdl-js-button mdl-button--primary"><i class="material-icons">arrow_back</i> Retornar</button>
  </div>
</script>


<script type="text/javascript">
  kendo.culture("es-PE");

  var mainDataSourceListadoProgramacionDetalle = new kendo.data.DataSource({
    transport: {
      read: {
        url: "/programacion/wsg/procesos-listado-programacion-detalle/listado-documentos-programados/",
        dataType: "jsonp",
        type:'post',
        data:{idProgramacion: {{rsPrpProgramacion['prg_id']}}}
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
        id: "id_item",
        fields: {
        	f_vencimiento: {type: "date", editable: false},
        	nombre_proveedor: {type: "string", editable: false},
        	codigo_proveedor: {type: "string", editable: false},
        	tipo_documento: {type: "string", editable: false},
        	serie_documento: {type: "string", editable: false},
        	numero_documento: {type: "string", editable: false},
          //area: {type: "string", editable: false},
          //localidad: {type: "string", editable: false},
          tipo_pago: {type: "string", editable: false},
          forma_pago: {type: "string", editable: false},
          tipo_moneda: {type: "string", editable: false},
          banco: {type: "string", editable: false},
          es_adelanto: {type: "string", editable: false},
          importe: {type: "enums", editable: false},
          f_registro: {type: "date", editable: false}
          //h_registro: {type: "date", editable: false}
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

  var grid = $("#gridListadoProgramacionDetalle").kendoGrid({    
    toolbar: kendo.template($("#tplTools").html()),
    dataSource: mainDataSourceListadoProgramacionDetalle,    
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
      { field: "", width: "100px", template: "#= tool #", sortable: false},
      { field: "estado", title: 'Estado', width: '150px', template: "#= tpl_estado #", filterable: {ui: estadoFiltro}},
      { field: "f_vencimiento", title: 'F. Venci.', width: '150px', format:"{0:dd/MM/yyyy}", filterable: true},
      { field: "nombre_proveedor", title: 'Nombre Remitente', width: '180px', filterable: true},
      { field: "codigo_proveedor", title: 'RUC/DNI', width: '150px', filterable: true},
      { field: "tipo_documento", title: 'Tipo Doc.', width: '150px', filterable: {ui: tipoDocumentoFiltro}},
      { field: "serie_documento", title: 'Serie', width: '150px', filterable: true},
      { field: "numero_documento", title: 'Número', width: '150px', filterable: true},
      //{ field: "area", title: 'Área',width:'150px', filterable: true},
      //{ field: "localidad", title: 'Localidad', width:'100px', filterable: true},
      //{ field: "es_letra", title: 'Letra',width:'80px', filterable: false},
      { field: "contiene", title: 'Es',width:'150px', filterable: false},
      { field: "numero_cuota", title: 'Cuota',width:'150px', filterable: false},
      { field: "tipo_pago", title: 'Tipo pago', width:'150px', filterable: {ui: tipoPagoFiltro}},
      { field: "forma_pago", title: 'Forma pago', width:'150px', filterable: {ui: formaPagoFiltro}},
      { field: "tipo_moneda", title: 'Moneda', width: '150px', filterable: {ui: monedaFiltro}},
      { field: "importe", title: 'Importe', width: '150px', filterable: false},
      { field: "detraccion", title: 'Detracción', width:'150px', filterable: false},
      { field: "retencion", title: 'Retención', width:'150px', filterable: false},
      { field: "importe_nc", title: 'NC', width:'100px', template: '#= importe_nc #', filterable: false},
      { field: "banco", title: 'Banco', width:'200px', filterable: {ui: bancoFiltro}},
      //{ field: "observaciones", title: 'Observación', width:'80px', filterable: false},
      { field: "f_registro", title: 'F. Registro', width: '150px', format:"{0:dd/MM/yyyy}", filterable: true}
      //{ field: "h_registro", title: 'H. Registro', width: '100px', format:"{0:t}", filterable: false}
    ],
    editable: false,
    dataBound: function () {
      UpdateMDL();

      $('.LP_linkVerProgramacionItem').click(function(e){
      	e.preventDefault();

      	var _idProgramacionItem = $(this).data('idprogramacionitem');

      	MainDialog({
      		tipo: 'prompt',
      		titulo: 'Resumen de pago',
      		tipoContenido: 'ajax',
      		idDialog: '#BP_DialogPromptXlarge',
      		contenido:{
      			url: '/programacion/wsg/procesos-listado-programacion-detalle/ver-programacion-item',
      			datos: {idProgramacionItem: _idProgramacionItem},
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

      $('.LP_linkCambiarProgramacion').click(function(e){
        e.preventDefault();

        var _idProgramacionItem = $(this).data('idprogramacionitem');

        MainDialog({
          tipo: 'prompt',
          titulo: 'Cambiar programación de pago',
          tipoContenido: 'ajax',
          idDialog: '#BP_DialogPromptMedium',
          contenido: {
            url: '/programacion/wsg/procesos-listado-programacion-detalle/contenido-cambiar-programacion-pago',
            datos: {idProgramacionItem: _idProgramacionItem},
            frmAjx:{
              idFrm: '#LP_frmCambiarProgramacionPago',
              success: function (data){
	              if(data.status == 1)
	              {
	                console.log('Error');
	              }
	              else if(data.status == 2)
	              {
	                mainDataSourceListadoProgramacionDetalle.read();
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
              texto: 'Cambiar',
              visible: true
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
  
  function bancoFiltro(element) {
    element.kendoDropDownList({      
      dataSource:{
        transport: {
          read: {
            dataType: "json",
            url: "/programacion/wsg/procesos-listado-programacion-detalle/json-bancos/"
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
            url: "/programacion/wsg/procesos-listado-programacion-detalle/json-estados/"
          }
        }
      },
      dataTextField: "name",
      dataValueField: "id",
      optionLabel: "-- Seleccione --"
    });
  }

  function tipoDocumentoFiltro(element) {
	  element.kendoDropDownList({      
	    dataSource:{
	      transport: {
	        read: {
	          dataType: "json",
	          url: "/programacion/wsg/procesos-listado-programacion-detalle/json-tipos-documento/"
	        }
	      }
	    },
	    dataTextField: "name",
	    dataValueField: "id",
	    optionLabel: "-- Seleccione --"
	  });
	}

  function tipoPagoFiltro(element) {
	    element.kendoDropDownList({      
	      dataSource:{
	        transport: {
	          read: {
	            dataType: "json",
	            url: "/programacion/wsg/procesos-registro-orden-pago/json-tipos-pago/"
	          }
	        }
	      },
	      dataTextField: "name",
	      dataValueField: "id",
	      optionLabel: "-- Seleccione --"
	    });
	  }

	function formaPagoFiltro(element) {
	  element.kendoDropDownList({      
	    dataSource:{
	      transport: {
	        read: {
	          dataType: "json",
	          url: "/programacion/wsg/procesos-registro-orden-pago/json-formas-pago/"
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
	          url: "/programacion/wsg/procesos-registro-orden-pago/json-monedas/"
	        }
	      }
	    },
	    dataTextField: "name",
	    dataValueField: "id",
	    optionLabel: "-- Seleccione --"
	  });
	}

  var startPage = function() {

  	$('#DP_btnNuevaOrdenPago').click(function(e){
      e.preventDefault();
      location.href = '/#programacion/registro-orden-pago';
    });

  	$('#DP_btnVolver').click(function(e){
      e.preventDefault();
      location.href = '/#programacion/listado-programacion';
    });

  	var _idProgramacion = {{ rsPrpProgramacion['prg_id'] }};

	  $('#DP_btnImportarListaPago').click(function(e){
	  	e.preventDefault();

	  	MainDialog({
	  		tipo: 'prompt',
	  		titulo: 'Importación de pagos',
	  		tipoContenido: 'ajax',
	  		idDialog: '#BP_DialogPromptXlarge',
	  		contenido: {
	  			url: '/programacion/wsg/procesos-listado-programacion-detalle/preparar-importacion-pagos',
	  			datos: {idProgramacion: _idProgramacion},
	  			success: function(){	  				
            UpdateMDL();

            var _IP_iptTipoListadoPago = $("input[name='IP_iptTipoListadoPago']").val();

            $('#BP_btnDialogPromptXlargeActualizar').prop('disabled', true);

            $("#IP_iptDocumentoXls").kendoUpload({
				      async: {
				        saveUrl: "/programacion/wsg/procesos-listado-programacion-detalle/cargar-archivo-pagos/" + _IP_iptTipoListadoPago,
				        removeUrl: "/programacion/wsg/procesos-listado-programacion-detalle/remover-archivo-pagos/",
				        autoUpload: true
				      },
				      multiple: false,
				      showFileList: true,
				      localization: {
				        select: "Seleccione archivo excel"
				      },
				      select: function(e){
				        $.each(e.files, function(index,value){
				          if(value.extension != '.xls' && value.extension != '.xlsx')
				          {
				            MainDialog({
				              tipo: 'alert',
				              titulo: 'Advertencia!',
				              contenido: 'Solo se pueden adjuntar imagenes con extensión .xls o .xlsx',
				              idDialog: '#BP_DialogAlert',
				              botones: {
				                aceptar: {
				                  idAceptar: '#BP_btnDialogAceptar',
				                  click: function(){
				                    console.log('hizo click en aceptar');
				                  }            
				                } 
				              }
				            });
				            e.preventDefault();
				            return false;
				          }
				        });
				      },
				      success: function (e){
				        
				        if(e.operation == 'upload')
				        {
				        	$.ajax({
				        		method: 'POST',
				        		url: '/programacion/wsg/procesos-listado-programacion-detalle/validar-archivo-pagos/'
				        	})
				        	.done(function(jsn){
				        		
				        		if(jsn.status == 2) // Cuando esta sin observaciones
				        		{
				        			$('#IP_iptNombreXlsTmp').val(jsn.archivo_tmp);

				        			$('#BP_btnDialogPromptXlargeActualizar').prop('disabled', false);

				        			if(jsn.contadorDeValidos 	> 0)
				        			{
				        				$('#cntInfoPreviaImportacion').append('<p><strong>Líneas válidos:</strong> '+jsn.contadorDeValidos+'</p>');
				        			}

				        		}
				        		else if(jsn.status == 3) // Cuando esta con observaciones
				        		{

				        			$('#IP_iptNombreXlsTmp').val(jsn.archivo_tmp);
				        			
				        			$('#BP_btnDialogPromptXlargeActualizar').prop('disabled', false);

				        			if(jsn.nro_validos 	> 0)
				        			{
				        				$('#cntInfoPreviaImportacion').append('<p><strong>Líneas válidos:</strong> '+jsn.nro_validos+'</p>');				        				
				        			}
				        			if(jsn.nro_observaciones > 0)
				        			{				        				
				        				$('#cntInfoPreviaImportacion').append('<p><strong>Líneas con observaciones:</strong> '+jsn.nro_observaciones+'</p>');
				        			}
				        			if(jsn.nro_errores > 0)
				        			{				        				
				        				$('#cntInfoPreviaImportacion').append('<p><strong>Líneas con errores:</strong> '+jsn.nro_errores+'</p>');
				        			}

				        			if(jsn.nro_observaciones > 0)
				        			{
				        				$('#cntInfoPreviaImportacion').append('<p><hr /></p>');
				        				$('#cntInfoPreviaImportacion').append('<p><strong>Listado de observaciones:</strong></p>');

				        				$.each(jsn.observaciones, function(key, value){

				        					var _cntObservacion = '';

				        					if(value['area'] !== undefined && value['area'] != '')
				        					{
				        						_cntObservacion += value['area'];
				        					}

				        					if(value['lugar_medio_pago'] !== undefined && value['lugar_medio_pago'] != '')
				        					{
				        						_cntObservacion += ' | ' + value['lugar_medio_pago'];
				        					}

				        					if(value['moneda'] !== undefined && value['moneda'] != '')
				        					{
				        						_cntObservacion += ' | ' + value['moneda'];
				        					}

				        					if(value['importe'] !== undefined && value['importe'] != '')
				        					{
				        						_cntObservacion += ' | ' + value['importe'];
				        					}


				        					if(value['neto_pagar'] !== undefined && value['neto_pagar'] != '')
				        					{
				        						_cntObservacion += ' | ' + value['neto_pagar'];
				        					}

				        					$('#cntInfoPreviaImportacion').append('<p><strong>Línea: '+key+' :</strong> '+_cntObservacion+'</p>');
				        				});
				        			}
				        		}
				        		else //cuando contiene errores
				        		{
				        			$('#cntInfoPreviaImportacion').append('<p><strong>Error:</strong> '+jsn.error+'</p>');
				        		}
				        	});
				        }
				        else if(e.operation == 'remove')
				        {
				        	$('#BP_btnDialogPromptXlargeActualizar').prop('disabled', true);

					       	$('#cntInfoPreviaImportacion').html('');
				        }
				      }
				    });

						var _IP_iptDocumentoXls = $('#IP_iptDocumentoXls').data('kendoUpload');

						$("input[name='IP_iptTipoListadoPago']").click(function(e){
            	_IP_iptDocumentoXls.options.async.saveUrl = "/programacion/wsg/procesos-listado-programacion-detalle/cargar-archivo-pagos/" + $(this).val();
            });
	  			},
	  			frmAjx:{
            idFrm: '#IP_frmImportacionPagos',
            success: function (data){
              
            }
          }
	  		},	  		
        botones: {
          aceptar: {
            idAceptar: '#BP_btnDialogPromptXlargeActualizar',
            texto: 'Procesar'
          },
          cancelar: {
            idCancelar: '#BP_btnDialogPromptXlargeCancelar',
            texto: 'Cerrar',
            click: function(){
            	//mainDataSourceListadoDocumento.read();
            }
          }
        }
	  	});
	  });
  }
</script>

{% endif %}