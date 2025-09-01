    <div class="card" style="padding: 2rem;">
        <div class="ui grid">
            <div class="six wide column">
                <input  type="radio" value="option1">
                <label style="color: #82C1F7;">División personalizada</label>
            </div>
            <div class="four wide column">
                <input  type="radio" value="option2">
                <label style="color: #82C1F7;">División automática</label>
            </div>
        </div>
        <div class="ui grid">
            <div class="seven wide column">
                <div>Importe total: S/ {{ rsDcnDocumento['dcu_importe'] }}</div>
                <div>Detracción:  S/{{ rsDcnDocumento['dcu_importe'] - rsDcnDocumento['dcu_importe_neto'] }} ( {{ detraccion }} %)</div>
                <div>Retenciones totales:  S/0.00</div>
            </div>
            <div class="four wide column">
                <div>Importe total a pagar: S/ {{ rsDcnDocumento['dcu_importe_neto'] }}</div>
            </div>
        </div>

        <div class="ui grid">
            <div class="four wide column">
            	<label for="RR_iptVencimiento">Vencimiento</label><br>
            	<div class="ui input">
	                <input name="RR_iptVencimiento" id="RR_iptVencimiento" type="date">
	                <span class="mdl-textfield__error">Ingrese la fecha de vencimiento</span>
            	</div>
            </div>
            <div class="six wide column">
            	<label for="RR_iptInmporte">Importe</label><br>
            	<div class="ui fluid input">
	                <input type="number" name="RR_iptInmporte" id="RR_iptInmporte">
	                 <span class="mdl-textfield__error">Ingrese el importe</span>
            	</div>
            </div>
            <div class="two wide column"><br>
                <button type="submit" class="ui button" id="LD_btnAgregarOrden">Agregar</button>
            </div>
        </div><br>

        <div class="" style="border-top: 1px solid #0E30B3; border-bottom: 1px solid #0E30B3;">
        	<div id="gridListadoDocumentoOrdenes" style="display: block;"></div>
            <div id="gridListadoDocumentoOrdenesPrevio" style=" display: none;"></div>
        </div><br>
        
        <div class="ui grid">
            <div class="five wide column">
                <div>Saldo a pagar:   <strong>S/{{ saldo }}</strong></div>
             	<div>Saldo a fraccionar: <strong>S/0.00</strong></div>
            </div>
            <div class="seven wide column"></div>
            <div class="four wide column"><br>
                <button type="submit" class="ui button" id="LD_btnGuardarOrden" >Guardar Cambios</button>
            </div>
        </div>
    </div>
    
<script type="text/javascript" charset="utf-8">

	kendo.culture("es-PE");

	var dataSourceListadoDocumentoOrdenes = new kendo.data.DataSource({
		transport: {
			read: {
				url: "/documentos/wsg/procesos-listado-documento-cuota/listado-documento-nuevo/{{ idDocumento }}",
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
		pageSize: 100,
		serverPaging: true,
		serverFiltering: true,
		serverSorting: true,
		schema: {
			data: 'data',
			total: 'count',
			model: {
				id: "id_cuota",
				fields: {
					//f_vencimiento: {type: "date", editable: false},
					//semana: {type: "enums", editable: false},
					//nombre_proveedor: {type: "string", editable: false},
					//importe: {type: "enums", editable: false},
					//f_registro: {type: "date", editable: false},
					//h_registro: {type: "date", editable: false}
				}
			}
		},

	});
	
    var dataSourceListadoDocumentoOrdenesPrevio = new kendo.data.DataSource({
		transport: {
			read: {
				url: "/documentos/wsg/procesos-listado-documento-cuota/listado-documento-previo/{{ idDocumento }}",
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
		pageSize: 100,
		serverPaging: true,
		serverFiltering: true,
		serverSorting: true,
		schema: {
			data: 'data',
			total: 'count',
			model: {
				id: "id_cuota",
				fields: {
					//f_vencimiento: {type: "date", editable: false},
					//semana: {type: "enums", editable: false},
					//nombre_proveedor: {type: "string", editable: false},
					//importe: {type: "enums", editable: false},
					//f_registro: {type: "date", editable: false},
					//h_registro: {type: "date", editable: false}
				}
			}
		},

	});

	var gridPagos = $("#gridListadoDocumentoOrdenes").kendoGrid({
		dataSource: dataSourceListadoDocumentoOrdenes,
		height: 300,
		filterable: false,
		resizable: true,
		scrollable:true,    
		sortable: false,
		pageable: {
			refresh: true,
			buttonCount: 1,
			messages: {
				display: "Listando {0}-{1} de {2} registros"
			}
		},
		autoBind: true,
		columns: [
			{ field: "", width: "15px", template: "#= tool #", sortable: false},
			{ field: "documento", title: 'Documento', width:'60px', sortable: false, filterable: false},
			{ field: "orden_pago", title: 'Orden de pago', width: "45px", sortable: false, filterable: false},
			{ field: "importe", title: 'Importe', width: "40px", sortable: false, filterable: false},
			{ field: "vencimiento", title: 'Vencimiento', width: "50px", sortable: false, filterable: false},
			{ field: "estado", title: 'Estado', width: "40px", template: "#= tpl_estado #", filterable: false},
			{ field: "", width: "15px", template: "#= tool_icon #", sortable: false},
		],
		dataBound: function () {
			UpdateMDL();
			
	        $('.LD_linkAnularDocumentoNuevo').click(function(e){
      	        e.preventDefault();
      	        var _idOrden = $(this).data('idorden');

      	        MainDialog({
                  tipo: 'confirm',
                  titulo: 'Precaución!',
                  contenido: 'Esta por anular el documento. ¿Desea continuar?',
                  idDialog: '#BP_DialogConfirm',
                  botones:{
                   aceptar: {
                      idAceptar: '#BP_btnDialogConfirmar',
                      visible: true,
                      click: function(){
                        $.ajax({
                          method: 'POST',
                          url: '/documentos/wsg/procesos-listado-documento-cuota/anular-documento-nuevo',
                          data: {idOrden: _idOrden}
                        })
                        .done(function(jsn){
                          $('#gridListadoDocumentoOrdenes').fadeOut();
        				  $('#gridListadoDocumentoOrdenesPrevio').fadeIn();
                          dataSourceListadoDocumentoOrdenesPrevio.read();
                        });
                      }
                    },
                    cancelar: {
                      idCancelar: '#BP_btnDialogCancelar'
                    }
                  }
                });
            });
            
            $('.LD_linkPagarDocumentoNuevo').click(function(e){
      	        e.preventDefault();
      	        var _idOrden = $(this).data('idorden');

      	        MainDialog({
                  tipo: 'confirm',
                  titulo: 'Precaución!',
                  contenido: 'Esta por pagar la orden. ¿Desea continuar?',
                  idDialog: '#BP_DialogConfirm',
                  botones:{
                   aceptar: {
                      idAceptar: '#BP_btnDialogConfirmar',
                      visible: true,
                      click: function(){
                        $.ajax({
                          method: 'POST',
                          url: '/documentos/wsg/procesos-listado-documento-cuota/pagar-documento-nuevo',
                          data: {idOrden: _idOrden}
                        })
                        .done(function(jsn){
                          dataSourceListadoDocumentoOrdenes.read();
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
	
	var gridPagosPrevio = $("#gridListadoDocumentoOrdenesPrevio").kendoGrid({
		dataSource: dataSourceListadoDocumentoOrdenesPrevio,
		height: 300,
		filterable: false,
		resizable: true,
		scrollable:true,    
		sortable: false,
		pageable: {
			refresh: true,
			buttonCount: 1,
			messages: {
				display: "Listando {0}-{1} de {2} registros"
			}
		},
		autoBind: true,
		columns: [
			{ field: "", width: "15px", template: "#= tool #", sortable: false},
			{ field: "documento", title: 'Documento', width:'60px', sortable: false, filterable: false},
			{ field: "orden_pago", title: 'Orden de pago', width: "45px", sortable: false, filterable: false},
			{ field: "importe", title: 'Importe', width: "40px", sortable: false, filterable: false},
			{ field: "vencimiento", title: 'Vencimiento', width: "50px", sortable: false, filterable: false},
			{ field: "estado", title: 'Estado', width: "40px", template: "#= tpl_estado #", filterable: false},
			{ field: "", width: "15px", template: "#= tool_icon #", sortable: false},
		],
		dataBound: function () {
			UpdateMDL();
			
            $('.LD_linkQuitarDocumentoNuevo').click(function(e){
      	        e.preventDefault();
      	        var _idKey = $(this).data('idkey');

      	        MainDialog({
                  tipo: 'confirm',
                  titulo: 'Precaución!',
                  contenido: 'Esta por quitar la orden. ¿Desea continuar?',
                  idDialog: '#BP_DialogConfirm',
                  botones:{
                   aceptar: {
                      idAceptar: '#BP_btnDialogConfirmar',
                      visible: true,
                      click: function(){
                        $.ajax({
                          method: 'POST',
                          url: '/documentos/wsg/procesos-listado-documento-cuota/quitar-documento-nuevo/{{ idDocumento }}',
                          data: {idKey: _idKey}
                        })
                        .done(function(jsn){
                          /*$('#gridListadoDocumentoOrdenes').fadeOut();
                          $('#gridListadoDocumentoOrdenesPrevio').fadeIn();*/
                          dataSourceListadoDocumentoOrdenesPrevio.read();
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
	

    
    $('#LD_btnGuardarOrden').click(function(e){
      e.preventDefault();
      
      $.ajax({
        method: 'POST',
        url: '/documentos/wsg/procesos-listado-documento-cuota/guardar-documento-nuevo/{{ idDocumento }}',
        data: {
          RR_iptVencimiento: $('#RR_iptVencimiento').val(),
          RR_iptInmporte: $('#RR_iptInmporte').val(),
        }
      })
      .done(function(jsn){
      	//var rsp = $.parseJSON(jsn);
        if(jsn.status == 1)
        {
          if(jsn.error.error_guardar !== undefined && jsn.error.error_guardar != '')
          {
            alert(jsn.error.error_guardar);
          }
        }
        else if(jsn.status == 2)
        {
        var dataMsjAgregar = {message: 'Se guardo correctamente!'};            
          var mainSnackBarContainer = document.querySelector('#BP_MainSnackBar');

          mainSnackBarContainer.MaterialSnackbar.showSnackbar(dataMsjAgregar);
          
          RtrMDL('#RR_iptVencimiento', false);
          RtrMDL('#RR_iptInmporte', false);
          $('#gridListadoDocumentoOrdenes').fadeIn();
          $('#gridListadoDocumentoOrdenesPrevio').fadeOut();
          dataSourceListadoDocumentoOrdenes.read();
          
          
        }
      });
    });
    
    $('#LD_btnAgregarOrden').click(function(e){
      e.preventDefault();
      
      $.ajax({
        method: 'POST',
        url: '/documentos/wsg/procesos-listado-documento-cuota/agregar-documento-nuevo/{{ idDocumento }}',
        data: {
          RR_iptVencimiento: $('#RR_iptVencimiento').val(),
          RR_iptInmporte: $('#RR_iptInmporte').val(),
        }
      })
      .done(function(jsn){
      	//var rsp = $.parseJSON(jsn);
        if(jsn.status == 1)
        {
          if(jsn.error.error_valor_ingresado !== undefined && jsn.error.error_valor_ingresado != '')
          {
            alert(jsn.error.error_valor_ingresado);
          }
        }
        else if(jsn.status == 2)
        {
        var dataMsjAgregar = {message: 'Se agrego correctamente!'};            
          var mainSnackBarContainer = document.querySelector('#BP_MainSnackBar');

          mainSnackBarContainer.MaterialSnackbar.showSnackbar(dataMsjAgregar);
          
          RtrMDL('#RR_iptVencimiento', false);
          RtrMDL('#RR_iptInmporte', false);
          $('#gridListadoDocumentoOrdenes').fadeOut();
          $('#gridListadoDocumentoOrdenesPrevio').fadeIn();
          dataSourceListadoDocumentoOrdenesPrevio.read();
          
          
        }
      });
    });
    



	var startPage = function(){
	}
	
	function refreshPage(){
	    window.location.reload();
	} 

</script>