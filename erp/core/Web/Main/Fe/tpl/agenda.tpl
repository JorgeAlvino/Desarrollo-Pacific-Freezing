	<div class="mdl-grid">
	 <div class="mdl-cell mdl-cell--12-col">   
    <h4>Agenda</h4>
  </div>
  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-card__minimal-height-_ext mdl-shadow--2dp">
   	<div class="mdl-grid">
     	
      <div id="scheduler"></div>
    </div>
  </div>
</div>

<script type="text/x-kendo-template" id="tplBlockAsistencia">
  <div class="item-calendario">  
    <small>#: title #</small>
  </div>
</script>

<script type="text/javascript" charset="utf-8">

	kendo.culture("es-PE");

  var mainDataSourceListadoAgenda = new kendo.data.SchedulerDataSource({
    batch: true,
    transport: {
      read: {
        //url: "http://demos.telerik.com/kendo-ui/service/tasks",
        url: "/main/wsg/procesos-listado-agenda/listado-calendario-agenda/",
        dataType: "jsonp",
        type: 'post'
      },
      parameterMap: function (options, operation) {
        
        var params = '';

        if(operation === 'read')
        {
          var scheduler = $('#scheduler').data('kendoScheduler');

          var result = {
            start: scheduler.view().startDate(),
            end: scheduler.view().endDate()
          }

          params = JSON.stringify($.makeArray(result));
        }
        else
        {
          params = JSON.stringify($.makeArray(options));          
        }

        var object = {};
        
        object.params = params;
        
        return object;
      }
      /*parameterMap: function (options, operation) {
        if(operation === 'read')
        {
          var scheduler = $('#scheduler').data('kendoScheduler');

          var result = {
            start: scheduler.view().startDate(),
            end: scheduler.view().endDate()
          }

          return JSON.stringify(result);
        }

        return JSON.stringify(options);
      }*/
      /*parameterMap: function(options, operation)
      {
        if (operation !== "read" && options.models) {
          return {models: kendo.stringify(options.models)};
        }
      }*/
    },
    serverPaging: true,
    serverSorting: true,
    serverFiltering: true,
    serverGrouping: true,
    serverAggregates: true,
    schema: {
      model: {
        id: "id",
        fields: {
          id: { type: "number" },
          title: { field: "titulo", defaultValue: "No title"},
          start: { type: "date", field: "inicio" },
          end: { type: "date", field: "fin" },
          tipo: { from: "tipo", defaultValue: 1 },
          isAllDay: { type: "boolean", field:"todo_dia" }
        }
      }
    }
  });


  $("#scheduler").kendoScheduler({
    date: new Date("{{ fechaHoyFormat }}"), // The current date of the scheduler
    startTime: new Date("{{ fechaHoyFormat }} 06:00"),
    endTime: new Date("{{ fechaHoyFormat }} 23:59"),
    majorTimeHeaderTemplate: kendo.template("#=kendo.toString(date, 'H')#:00"),
    height: 760,
    dataSource: mainDataSourceListadoAgenda,
    editable: {
	    move: false,
	    resize: false
	  },
    //editable: true,
    footer: false,
    //eventTemplate: $("#AE_tmpItemAgenda").html(),
    timezone: 'America/Lima',
    messages: {    
      today: "Hoy",
      allDay: "Todo el día"
    },
    views: [
      {
        type: "month",
        title: "Mes",
        selected: true,
        eventHeight: 17,
        eventTemplate: $("#AE_tmpItemAgenda").html(),
      }, // the "week" view will appear as initially selected
      //'week'
      {
        type: "week",
        title: "Semana",
        eventHeight: 25,
        selectedDateFormat: "{0:d MMMM yyyy} - {1:d MMMM yyyy}",
        allDayEventTemplate: $("#AE_tmpItemAgenda").html(),
        eventTemplate: $("#AE_tmpItemAgenda").html(),
        //allDaySlot: false
      },
      {
        type: "day",
        title: "Día",
        allDayEventTemplate: $("#AE_tmpItemAgenda").html(),
        eventTemplate: $("#AE_tmpItemAgenda").html(),
        //allDaySlot: false
      }/*,
      {
      	type: "agenda",
      	title: "Agenda"
      }*/
    ],
    navigate: function(e)
    {
      /*if(e.view == 'day')
      {
        e.preventDefault();
        alert(e.view);
      }*/
    },
    /*resources: [
      {
        field: "tipo",
        dataColorField: "key",
        dataSource: [
          { text: "Evento propio", value: 1, key: "#0b032d"},
          { text: "Evento invitado", value:2, key: "#843b62"},
          { text: "Evento público", value:3, key: "#f67e7d"},
          { text: "Tarea propia", value: 4, key: "#1d5464" },
          { text: "Tarea invitada", value: 5, key: "#207e82" }
        ]
      }
    ],*/
    add: function(e) {
	    e.preventDefault();

	    dateStart = e.event.start;
	    dateEnd = e.event.end;

	    var _f_inicio = kendo.toString(new Date(dateStart.getFullYear(), dateStart.getMonth(), dateStart.getDate(), dateStart.getHours(), dateStart.getMinutes()), "dd/MM/yyyy HH:mm"); //-> 2000-11-06 00:00:00;
	    var _f_fin = kendo.toString(new Date(dateEnd.getFullYear(), dateEnd.getMonth(), dateEnd.getDate(), dateEnd.getHours(), dateEnd.getMinutes()), "dd/MM/yyyy HH:mm"); //-> 2000-11-06 00:00:00;

	    MainDialog({
        tipo: 'prompt',
        titulo: 'Registro de evento',
        tipoContenido: 'ajax',
        idDialog: '#BP_DialogPromptXlarge',
        contenido: {
          url: '/main/wsg/procesos-listado-agenda/contenido-nuevo-evento',
          datos: {f_inicio: _f_inicio, f_fin: _f_fin},
          frmAjx:{
            idFrm: '#AE_frmNuevoEvento',
            success: function (data){
            	//console.log(data);
              if (data.status == 1)
              { console.log(data.error);
                if(data.error.AE_iptTitulo !== undefined && data.error.AE_iptTitulo != '')
			          {
			            SetErrMDL('#AE_iptTitulo', false);
			          }
                if(data.error.AE_iptDescripcion !== undefined && data.error.AE_iptDescripcion != '')
			          {
			            SetErrMDL('#AE_iptDescripcion', false);
			          }
                if(data.error.AE_iptFechaFin !== undefined && data.error.AE_iptFechaFin != '')
			          {
			          	$('.AE_iptFechaFin').html(data.error.AE_iptFechaFin);
			            SetErrMDL('#AE_iptFechaFin', true, true);
			          }
			          if(data.error.AE_iptFechaRecordatorioComienzo !== undefined && data.error.AE_iptFechaRecordatorioComienzo != '')
			          {
			          	$('.AE_iptFechaRecordatorioComienzo').html(data.error.AE_iptFechaRecordatorioComienzo);
			          	SetErrMDL('#AE_iptFechaRecordatorioComienzo', true, true);
			          }
			          if(data.error.AE_iptHoraRecordatorio !== undefined && data.error.AE_iptHoraRecordatorio != '')
			          {
			          	$('.AE_iptHoraRecordatorio').html(data.error.AE_iptHoraRecordatorio);
			          	SetErrMDL('#AE_iptHoraRecordatorio', true, true);
			          }
			          if(data.error.AE_iptTarea !== undefined && data.error.AE_iptTarea != '')
			          {
			          	//$('.AE_iptTarea').html(data.error.AE_iptTarea);
			          	SetErrMDL('#AE_iptTarea', false, false);
			          }
			          if(data.error.AE_iptInvitados !== undefined && data.error.AE_iptInvitados != '')
			          {
			          	$('.AE_iptInvitados').html(data.error.AE_iptInvitados);
			          	//SetErrMDL('#AE_iptTarea', false, false);
			          }
              }
              else if(data.status == 2)
              {
              		mainDataSourceListadoAgenda.read();
              }
            }
          },
          success: function(){
          	UpdateMDL();

          	$('#AE_cntIptTarea').fadeOut();
          	$('#AE_cntBtnAddTare').fadeOut();
          	$('#AE_cntTareas').fadeOut();

          	$('#AE_iptTipoAccion').change(function(e){
          		var _idTipoAccion = $(this).val();
          		console.log(_idTipoAccion);

          		if(_idTipoAccion == 1)
          		{
          			$('#AE_cntIptTarea').fadeOut();
          			$('#AE_cntBtnAddTare').fadeOut();
          			$('#AE_cntTareas').fadeOut();
          			$('#AE_iptTitulo').next().html('Título del evento');
          			$('#AE_cntIptDescripcion').fadeIn();
          		}
          		else if(_idTipoAccion == 2)
          		{
          			$('#AE_cntIptTarea').fadeIn();
          			$('#AE_cntBtnAddTare').fadeIn();
          			$('#AE_cntTareas').fadeIn();
          			$('#AE_iptTitulo').next().html('Título de la tarea');
          			$('#AE_cntIptDescripcion').fadeOut();
          		}
          	});

          	$('#AE_iptFechaInicio').kendoDateTimePicker({
              culture: "es-PE",
              format: "dd/MM/yyyy HH:mm",
              timeFormat: "HH:mm",
              //min: new Date(),
              change: function(){                   
                SetKdDtMDL('#AE_iptFechaInicio');
                ClsErrMDL('#AE_iptFechaInicio');
              },
              open: function(e) {
                //e.preventDefault(); //prevent popup opening
                ClsErrMDL('#AE_iptFechaInicio', true, true);
              }
            });

            var _fechaInicio = $('#AE_iptFechaInicio').data('kendoDateTimePicker');

            $('#AE_iptFechaFin').kendoDateTimePicker({
              culture: "es-PE",
              format: "dd/MM/yyyy HH:mm",
              timeFormat: "HH:mm",
              //min: new Date(),
              change: function(){                   
                SetKdDtMDL('#AE_iptFechaFin');
                ClsErrMDL('#AE_iptFechaFin');
              },
              open: function(e) {
                //e.preventDefault(); //prevent popup opening
                ClsErrMDL('#AE_iptFechaFin', true, true);
              }
            });

            var _fechaFin = $('#AE_iptFechaFin').data('kendoDateTimePicker');

            $("#AE_iptAdjunto").kendoUpload({
				      async: {
				        saveUrl: "/main/wsg/procesos-listado-agenda/cargar-adjunto/",
				        autoUpload: true                    
				      },
				      multiple: false,
				      localization: {
				        select: "Adjuntar archivo"
				      },
				      select: function(e){				        
				      },
				      success: function (e){
                if(e.XMLHttpRequest['response'] != '')
                {
                  jsnFileName = JSON.parse(e.XMLHttpRequest['responseText']);
                  //console.log(jsnFileName);
                  $('#AE_iptArchivoNombreUpload').val(jsnFileName['nombre']);
                  $('#AE_iptArchivoExtUpload').val(jsnFileName['extencion']);
                  $('#AE_iptArchivoTmp').val(jsnFileName['file']);
                }
				        
                //$('#cntFotoCargada').load('/personas/wsg/procesos-nueva-persona/recargar-foto-tmp', {fotoNombreRandom: '{{ fotoNombreRandom }}'});
				      }
				    });

				    $("#AE_iptColorEventoContenido").kendoColorPicker({
		          value: "#2e86c1",
		          buttons: false,
		          select: function(e) {							    
							  $('#AE_iptColorEvento').val(e.value);
							}
		        });

				    $("#AE_iptTodoElDia").click(function(e){
				    	if($(this).prop('checked'))
				    	{
				    		_fechaInicio.setOptions({
				    			format: "dd/MM/yyyy",
              		timeFormat: ""
				    		});
				    		_fechaFin.setOptions({
				    			format: "dd/MM/yyyy",
              		timeFormat: ""
				    		});
				    	}
				    	else
				    	{
				    		_fechaInicio.setOptions({
				    			format: "dd/MM/yyyy HH:mm",
              		timeFormat: "HH:mm"
				    		});
				    		_fechaFin.setOptions({
				    			format: "dd/MM/yyyy HH:mm",
              		timeFormat: "HH:mm"
				    		});
				    	}
				    });

				    $('#AE_btnAddTarea').click(function(e){
				    	e.preventDefault();
				    	
				    	var _AE_iptTarea = $('#AE_iptTarea').val();

				    	if(_AE_iptTarea == '')
				    	{
				    		console.log('entro aqui');

				    		SetErrMDL('#AE_iptTarea', false, false);

				    		return false;
				    	}
				    	else
				    	{
				    		var _itemTarea = {id: Math.random().toString(36).substr(2, 5), titulo_tarea: _AE_iptTarea};
					    	var _tmpItemTarea = kendo.template($("#AE_tmpItemTarea").html())
								var _htmlItemTarea = _tmpItemTarea(_itemTarea);
								$('#AE_cntTareasItems').append(_htmlItemTarea);
								RtrMDL('#AE_iptTarea', false);
				    	}
				    });

				    $('input[name="AE_iptTipoEvento"]').click(function(e){
				    	$('.AE_iptInvitados').html('');
				    	if($(this).val() == 1)
				    	{
				    		ClsDsblMDL('#AE_iptTodosInvitados', false, false);
				    		//ClsDsblMDL('#AE_iptUsuario', true, false);
				    		dropdownlist.enable(true);
				    	}
				    	else
				    	{
				    		SetDsblMDL('#AE_iptTodosInvitados', false, false);
				    		//SetDsblMDL('#AE_iptUsuario', true, false);
				    		dropdownlist.enable(false);
				    	}
				    });
				    
				    $('#AE_iptTodosInvitados').click(function(e){
				    	$('.AE_iptInvitados').html('');
				    	if($(this).prop('checked'))
				    	{
				    		dropdownlist.enable(false);
				    	}
				    	else
				    	{
				    		dropdownlist.enable(true);
				    	}
				    });

				    //
				    $("#AE_iptUsuario").kendoDropDownList({
            	dataTextField: "nombres",
              dataValueField: "id",
              filter: "startswith",
              headerTemplate: '<div class="dropdown-header k-widget k-header">' +
                                '<span>Foto</span>' +
                                '<span>Colaborador</span>' +
                            '</div>',
              footerTemplate: 'Total #: instance.dataSource.total() # items found',
              valueTemplate: 'Invitar a:',
              template: '<div class="mdl-list__item"><span class="mdl-list__item-primary-content">#= data.foto #' +
                        '<span>#: data.nombres # <br /><small>#: data.cargo #</small></span></span></div>',
              dataSource: {
                transport: {
                	read: {
                  	dataType: "jsonp",
                    //url: "https://demos.telerik.com/kendo-ui/service/Customers",
                    url: "/main/wsg/procesos-listado-agenda/listado-usuarios/",
                  }
                }
              },
              height: 300,
              select: function(e) {
						    var item = e.dataItem;

						    if($('#AE_chipItemInvitado_'+item.id).length == 0){
								  var _tmpItemInvitado = kendo.template($("#AE_tmpItemInvitado").html())
							    var _htmlItemInvitado = _tmpItemInvitado(item);
							    $('#AE_cntListaInvitados').append(_htmlItemInvitado);
							    $('.AE_iptInvitados').html('');
								}
								/*else
								{
									MainDialog({
						        tipo: 'alert',
						        titulo: 'Aviso!',
						        contenido: 'El colaborador ya esta agregado a la lista',
						        idDialog: '#BP_DialogConfirm',
						        botones: {
						          aceptar: {
						            idAceptar: '#BP_btnDialogConfirmar',
						          },
						          cancelar: {
						            idCancelar: '#BP_btnDialogCancelar'
						          }
						        }
						      });
								}*/

						  }
            });

            var dropdownlist = $("#AE_iptUsuario").data("kendoDropDownList");

            $("#AE_iptFechaRecordatorioComienzo").kendoDatePicker({
            	culture: "es-PE",
              format: "dd/MM/yyyy",
              min: new Date(),
              change: function(){                   
                //SetKdDtMDL('#AE_iptFechaInicio');
                //ClsErrMDL('#AE_iptFechaInicio');
              },
              open: function(e) {
                //e.preventDefault(); //prevent popup opening
                //ClsErrMDL('#AE_iptFechaInicio', true, true);
              }
            });

            var _fechaRecordatorioComienzo = $('#AE_iptFechaRecordatorioComienzo').data('kendoDatePicker');

            $("#AE_iptHoraRecordatorio").kendoTimePicker({
            	format: "HH:mm"
            });

            var _horaRecordatorio = $("#AE_iptHoraRecordatorio").data('kendoTimePicker');

            $("#AE_iptRecordatorio").click(function(e){
            	if($(this).prop('checked'))
				    	{
				    		_fechaRecordatorioComienzo.enable(true);
				    		ClsDsblMDL('#AE_iptFechaRecordatorioComienzo', true, true);

				    		_horaRecordatorio.enable(true);
				    		ClsDsblMDL('#AE_iptHoraRecordatorio', true, true);

				    		ClsDsblMDL('#AE_iptRecordatorioFrecuencia-1', false, false);
				    		ClsDsblMDL('#AE_iptRecordatorioFrecuencia-2', false, false);
				    		ClsDsblMDL('#AE_iptRecordatorioFrecuencia-3', false, false);
				    		ClsDsblMDL('#AE_iptRecordatorioFrecuencia-4', false, false);
				    		ClsDsblMDL('#AE_iptRecordatorioFrecuencia-5', false, false);
				    	}
				    	else
				    	{
				    		_fechaRecordatorioComienzo.enable(false);
				    		SetDsblMDL('#AE_iptFechaRecordatorioComienzo', true, true);

				    		_horaRecordatorio.enable(false);
				    		SetDsblMDL('#AE_iptHoraRecordatorio', true, true);

				    		SetDsblMDL('#AE_iptRecordatorioFrecuencia-1', false, false);
				    		SetDsblMDL('#AE_iptRecordatorioFrecuencia-2', false, false);
				    		SetDsblMDL('#AE_iptRecordatorioFrecuencia-3', false, false);
				    		SetDsblMDL('#AE_iptRecordatorioFrecuencia-4', false, false);
				    		SetDsblMDL('#AE_iptRecordatorioFrecuencia-5', false, false);
				    	}
            });

            $(document).on('click', '.AE_btnItemInvitadoEliminar', function(e){
            	e.preventDefault();
            	var _idInvitado = $(this).data('idinvitado');
            	MainDialog({
				        tipo: 'confirm',
				        titulo: '¡Confirmar!',
				        contenido: 'Esta por quitar a este invitado. ¿Desea procesar la acción?',
				        idDialog: '#BP_DialogConfirm',
				        botones: {
				          aceptar: {
				            idAceptar: '#BP_btnDialogConfirmar',
				            click: function(){
				            	$('#AE_chipItemInvitado_'+_idInvitado).remove();
				            }
				          },
				          cancelar: {
				            idCancelar: '#BP_btnDialogCancelar'
				          }
				        }
				      });
						});

            $(document).on('click', '.AE_btnEliminarItemLista', function(e){
            	e.preventDefault();
            	var _idItemTarea = $(this).data('iditemtarea');
            	MainDialog({
				        tipo: 'confirm',
				        titulo: '¡Confirmar!',
				        contenido: 'Esta por quitar este item. ¿Desea procesar la acción?',
				        idDialog: '#BP_DialogConfirm',
				        botones: {
				          aceptar: {
				            idAceptar: '#BP_btnDialogConfirmar',
				            click: function(){
				            	$('#'+_idItemTarea).remove();
				            }
				          },
				          cancelar: {
				            idCancelar: '#BP_btnDialogCancelar'
				          }
				        }
				      });
						});
          }
        },
        botones: {
          aceptar: {
            idAceptar: '#BP_btnDialogPromptXlargeActualizar',
            visible: true,
            texto: 'Registrar'
          },
          cancelar: {
            idCancelar: '#BP_btnDialogPromptXlargeCancelar',
            texto: 'Cerrar'            
          }
        }
      });
	  },
	  edit: function(e) {
	  	e.preventDefault();
	    var _idEvento = e.event.id;
	    //var _esPropietario = false;

	    $.ajax({
		    method: 'POST',
		    url: '/main/wsg/procesos-listado-agenda/validar-propietario/',
		    data: {idEvento: _idEvento}
		  })
		  .done(function(data){
		  	var _esPropietario = data.propietario;
		  	
		  	var _tituloDialog = '';

		  	/*if(_esPropietario)
		  	{
		  		var _tituloDialog = 'Editar evento';
		  	}
		  	else
		  	{
		  		var _tituloDialog = '';
		  	}*/

		  	MainDialog({
		    	tipo: 'prompt',
		    	titulo: _tituloDialog,
		    	tipoContenido: 'ajax',
		    	idDialog: '#BP_DialogPromptXlarge',
		    	contenido: {
		    		url: '/main/wsg/procesos-listado-agenda/contenido-ver-evento',
	          datos: {idEvento: _idEvento},
	          success: function(){
	          	UpdateMDL();

	          	$('#BP_DialogPromptXlarge .aui-dialog2-header-main').html($('#AE_iptVerTitulo').val());

	          	var _porcentajeInicial = $('#AE_iptTareaPorcentaje').val();

	          	var pbTareas = $("#AE_pbrTareas").kendoProgressBar({
                type: "percent",
                value: _porcentajeInicial,
                animation: {
                  duration: 600
                }
            	}).data("kendoProgressBar");

            	$('.AE_iptItemTarea').click(function(e){
            		if($(this).prop('checked'))
            		{
            			var _estadoTarea = 2;
            		}
            		else
            		{
            			var _estadoTarea = 1;
            		}

            		var _idItemTarea = $(this).val();

            		$.ajax({
	                method: 'POST',
	                url: '/main/wsg/procesos-listado-agenda/calificar-item-tarea/',
	                data: {idEvento: _idEvento, itemTarea: _idItemTarea, estado: _estadoTarea}
	              })
	              .done(function(data){
	              	//console.log(data);
	              	if(data.status == 2)
	              	{
	              		$("#AE_pbrTareas").data("kendoProgressBar").value(data.data.item_porcentaje_realizado);
	              	}
									//cargar la lista
									//$('#AE_cntTareasEdit').load('/main/wsg/procesos-listado-agenda/get-lista-tareas/', {idEvento: _idEvento}, function(response, status, xhr){});
								});

            	})
          		
	          }
		    	},
		    	botones: {
		    		aceptar: {
		    			idAceptar: '#BP_btnDialogPromptXlargeActualizar',
		    			texto: 'Editar',
		    			visible: _esPropietario,
		    			click: function(){
		    				//editarEvento(_idEvento);
		    				setTimeout(function(){editarEvento(_idEvento)},100);
		    			}
		    		},
		    		cancelar: {
		    			idCancelar: '#BP_btnDialogPromptXlargeCancelar',
		    			texto: 'Cerrar'
		    		}
		    	}
		    });
		  });
	  },	  
	  dataBound: function(e){
	  	var _scheduler = e.sender;

	  	$(".k-event-_ext").each(function(){
	  		if($(this).data('bg_color') != '')
	  		{
	  			$(this).parent().css('background-color', $(this).data('bgcolor'));
	  			$(this).parent().css('border-color', $(this).data('bgcolor'));
	  		}
	  	});


	  	$(".k-event").each(function () {
        var uid = $(this).data("uid");
       	if (uid) {
          var event = _scheduler.occurrenceByUid(uid);
          if (event) {
          	if(event.id_creador == event.id_veedor)
          	{
          		$(this).find(".k-event-delete").click(function(e){
          			e.preventDefault();
          			e.stopPropagation();
          			MainDialog({
					        tipo: 'confirm',
					        titulo: '¡Confirmar!',
					        contenido: 'Esta por quitar este evento. ¿Desea procesar la acción?',
					        idDialog: '#BP_DialogConfirm',
					        botones: {
					          aceptar: {
					            idAceptar: '#BP_btnDialogConfirmar',
					            click: function(){					            	
					            	$.ajax({
			                    method: 'POST',
			                    url: '/main/wsg/procesos-listado-agenda/eliminar-evento/',
			                    data: {idEvento: event.id}
			                  })
			                  .done(function() {
											    mainDataSourceListadoAgenda.read();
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
          	else
          	{
          		$(this).find(".k-event-delete").hide();          		
          	}
            /*$(this).find(".k-event-delete").click(function (clc) {
          		console.log(event);
              // TODO: replace with nicer modal
              if (confirm('Do you want to delete ' + event.title + ' ?'))
              {
                _scheduler.removeEvent(uid);
              }
              clc.preventDefault();
              clc.stopPropagation();
            });*/
          }
        }
      });
	  }
  });

  //var scheduler = $("#scheduler").data("kendoScheduler");


	var startPage = function() {

		{% if verEvento %}

			MainDialog({
		    	tipo: 'prompt',
		    	titulo: '',
		    	tipoContenido: 'ajax',
		    	idDialog: '#BP_DialogPromptXlarge',
		    	contenido: {
		    		url: '/main/wsg/procesos-listado-agenda/contenido-ver-evento',
	          datos: {idEvento: {{ idEvento }}},
	          frmAjx:{
	          	idFrm: '#AE_frmEditarEvento',
	            success: function (data){	            	
	              //mainDataSourceListadoAgenda.read();
	            }
	          },
	          success: function(){
	          	UpdateMDL();	          	
	          }
		    	},
		    	botones: {
		    		aceptar: {
		    			idAceptar: '#BP_btnDialogPromptXlargeActualizar',
		    			texto: 'Actualizar',
		    			visible: false
		    		},
		    		cancelar: {
		    			idCancelar: '#BP_btnDialogPromptXlargeCancelar',
		    			texto: 'Cerrar'
		    		}
		    	}
		    });
		{% endif %}
	}



		function editarEvento(idEvento)
		{
			var _idEvento = idEvento;

		  	MainDialog({
		    	tipo: 'prompt',
		    	titulo: 'Editar evento',
		    	tipoContenido: 'ajax',
		    	idDialog: '#BP_DialogPromptXlarge',
		    	contenido: {
		    		url: '/main/wsg/procesos-listado-agenda/contenido-editar-evento',
	          datos: {idEvento: _idEvento},
	          frmAjx:{
	          	idFrm: '#AE_frmEditarEvento',
	            success: function (data){
	            	if (data.status == 1)
	              {
	                if(data.error.AE_iptTituloEdit !== undefined && data.error.AE_iptTituloEdit != '')
				          {
				            SetErrMDL('#AE_iptTituloEdit', false);
				          }
	                if(data.error.AE_iptDescripcionEdit !== undefined && data.error.AE_iptDescripcionEdit != '')
				          {
				            SetErrMDL('#AE_iptDescripcionEdit', false);
				          }
	                if(data.error.AE_iptFechaFinEdit !== undefined && data.error.AE_iptFechaFinEdit != '')
				          {
				          	$('.AE_iptFechaFinEdit').html(data.error.AE_iptFechaFinEdit);
				            SetErrMDL('#AE_iptFechaFinEdit', true, true);
				          }
	              }
	              else if(data.status == 2)
	              {
	              	mainDataSourceListadoAgenda.read();
	              }
	            }
	          },
	          success: function(){
	          	UpdateMDL();        		
          		
	          	$('#AE_iptFechaInicioEdit').kendoDateTimePicker({
	              culture: "es-PE",
	              format: "dd/MM/yyyy HH:mm",
	              timeFormat: "HH:mm",
	              //min: new Date(),
	              change: function(){                   
	                SetKdDtMDL('#AE_iptFechaInicioEdit');
	                ClsErrMDL('#AE_iptFechaInicioEdit');
	              },
	              open: function(e) {
	                //e.preventDefault(); //prevent popup opening
	                ClsErrMDL('#AE_iptFechaInicioEdit', true, true);
	              }
	            });

	            var _fechaInicio = $('#AE_iptFechaInicioEdit').data('kendoDateTimePicker');

	            $('#AE_iptFechaFinEdit').kendoDateTimePicker({
	              culture: "es-PE",
	              format: "dd/MM/yyyy HH:mm",
	              timeFormat: "HH:mm",
	              //min: new Date(),
	              change: function(){                   
	                SetKdDtMDL('#AE_iptFechaFinEdit');
	                ClsErrMDL('#AE_iptFechaFinEdit');
	              },
	              open: function(e) {
	                //e.preventDefault(); //prevent popup opening
	                ClsErrMDL('#AE_iptFechaFinEdit', true, true);
	              }
	            });

	            var _fechaFin = $('#AE_iptFechaFinEdit').data('kendoDateTimePicker');

	            $("#AE_iptAdjuntoEdit").kendoUpload({
					      async: {
					        saveUrl: "/main/wsg/procesos-listado-agenda/cargar-adjunto-edicion/" + _idEvento + "/",
					        autoUpload: true                    
					      },
					      multiple: false,
					      localization: {
					        select: "Seleccione archivo"
					      },
					      select: function(e){				        
					      },
					      success: function (e){
	                if(e.XMLHttpRequest['response'] != '')
	                {
	                  jsnRes = JSON.parse(e.XMLHttpRequest['responseText']);
	                  
	                  if(jsnRes.status == 2)
	                  {
	                  	$('#AE_cntListaAdjunto').load('/main/wsg/procesos-listado-agenda/get-lista-adjunto/', {idEvento: _idEvento}, function(response, status, xhr){});
	                  }
	                  //console.log(jsnFileName);
	                  /*$('#AE_iptArchivoNombreUpload').val(jsnFileName['nombre']);
	                  $('#AE_iptArchivoExtUpload').val(jsnFileName['extencion']);
	                  $('#AE_iptArchivoTmp').val(jsnFileName['file']);*/
	                }
					        
	                //$('#cntFotoCargada').load('/personas/wsg/procesos-nueva-persona/recargar-foto-tmp', {fotoNombreRandom: '{{ fotoNombreRandom }}'});
					      }
					    });

							$("#AE_iptColorEventoContenidoEdit").kendoColorPicker({
		            value: $('#AE_iptColorEventoEdit').val(),
		            buttons: false,
		            select: function(e) {							    
							    $('#AE_iptColorEventoEdit').val(e.value);
							  }
		        	});

					    $("#AE_iptTodoElDiaEdit").click(function(e){
					    	if($(this).prop('checked'))
					    	{
					    		_fechaInicio.setOptions({
					    			format: "dd/MM/yyyy",
	              		timeFormat: ""
					    		});
					    		_fechaFin.setOptions({
					    			format: "dd/MM/yyyy",
	              		timeFormat: ""
					    		});
					    	}
					    	else
					    	{
					    		_fechaInicio.setOptions({
					    			format: "dd/MM/yyyy HH:mm",
	              		timeFormat: "HH:mm"
					    		});
					    		_fechaFin.setOptions({
					    			format: "dd/MM/yyyy HH:mm",
	              		timeFormat: "HH:mm"
					    		});
					    	}
					    });

					    $('#AE_btnAddTareaEdit').click(function(e){
					    	e.preventDefault();
					    	
					    	var _AE_iptTareaEdit = $('#AE_iptTareaEdit').val();

					    	if(_AE_iptTareaEdit == '')
					    	{
					    		SetErrMDL('#AE_iptTareaEdit', false, false);

					    		return false;
					    	}
					    	else
					    	{					    		
									RtrMDL('#AE_iptTareaEdit', false);
									$.ajax({
	                  method: 'POST',
	                  url: '/main/wsg/procesos-listado-agenda/agregar-item-tarea/',
	                  data: {idEvento: _idEvento, itemTarea: _AE_iptTareaEdit}
	                })
	                .done(function() {
										//cargar la lista
										$('#AE_cntTareasEdit').load('/main/wsg/procesos-listado-agenda/get-lista-tareas/', {idEvento: _idEvento}, function(response, status, xhr){});
									});
					    	}
					    });

					    $('input[name="AE_iptTipoEventoEdit"]').click(function(e){
					    	if($(this).val() == 1)
					    	{
					    		ClsDsblMDL('#AE_iptTodosInvitadosEdit', false, false);
					    		//ClsDsblMDL('#AE_iptUsuario', true, false);
					    		dropdownlist.enable(true);

					    	}
					    	else
					    	{
					    		SetDsblMDL('#AE_iptTodosInvitadosEdit', false, false);
					    		//SetDsblMDL('#AE_iptUsuario', true, false);
					    		dropdownlist.enable(false);
					    	}
					    });

					    $('#AE_iptTodosInvitadosEdit').click(function(e){
					    	if($(this).prop('checked'))
					    	{
					    		dropdownlist.enable(false);
					    	}
					    	else
					    	{
					    		dropdownlist.enable(true);
					    	}
					    });
					    
					    //
					    $("#AE_iptUsuarioEdit").kendoDropDownList({
	            	dataTextField: "nombres",
	              dataValueField: "id",
	              filter: "startswith",
	              headerTemplate: '<div class="dropdown-header k-widget k-header">' +
	                                '<span>Foto</span>' +
	                                '<span>Colaborador</span>' +
	                            '</div>',
	              footerTemplate: 'Total #: instance.dataSource.total() # items found',
	              valueTemplate: 'Invitar a:',
	              template: '<div class="mdl-list__item"><span class="mdl-list__item-primary-content">#= data.foto #' +
	                        '<span>#: data.nombres # <br /><small>#: data.cargo #</small></span></span></div>',
	              dataSource: {
	                transport: {
	                	read: {
	                  	dataType: "jsonp",
	                    //url: "https://demos.telerik.com/kendo-ui/service/Customers",
	                    url: "/main/wsg/procesos-listado-agenda/listado-usuarios/",
	                  }
	                }
	              },
	              height: 300,
	              select: function(e) {
							    var item = e.dataItem;

							    if($('#AE_chipItemInvitadoEdit_'+item.id).length == 0){
									  var _tmpItemInvitado = kendo.template($("#AE_tmpItemInvitadoEdit").html())
								    var _htmlItemInvitado = _tmpItemInvitado(item);
								    $('#AE_cntListaInvitadosEdit').append(_htmlItemInvitado);
								    $.ajax({
	                    method: 'POST',
	                    url: '/main/wsg/procesos-listado-agenda/agregar-invitado/',
	                    data: {idEvento: _idEvento, idInvitado: item.id}
	                  });
									}
							  }
	            });

	            var dropdownlist = $("#AE_iptUsuarioEdit").data("kendoDropDownList");

	            $("#AE_iptFechaRecordatorioComienzoEdit").kendoDatePicker({
	            	culture: "es-PE",
	              format: "dd/MM/yyyy",
	              min: new Date(),
	              change: function(){                   
	                //SetKdDtMDL('#AE_iptFechaInicio');
	                //ClsErrMDL('#AE_iptFechaInicio');
	              },
	              open: function(e) {
	                //e.preventDefault(); //prevent popup opening
	                //ClsErrMDL('#AE_iptFechaInicio', true, true);
	              }
	            });

	            var _fechaRecordatorioComienzoEdit = $('#AE_iptFechaRecordatorioComienzoEdit').data('kendoDatePicker');

	            $("#AE_iptHoraRecordatorioEdit").kendoTimePicker({
	            	format: "HH:mm"
	            });

	            var _horaRecordatorioEdit = $("#AE_iptHoraRecordatorioEdit").data('kendoTimePicker');

	            $("#AE_iptRecordatorioEdit").click(function(e){
	            	if($(this).prop('checked'))
					    	{
					    		_fechaRecordatorioComienzoEdit.enable(true);
					    		ClsDsblMDL('#AE_iptFechaRecordatorioComienzoEdit', true, true);

					    		_horaRecordatorioEdit.enable(true);
					    		ClsDsblMDL('#AE_iptHoraRecordatorioEdit', true, true);

					    		ClsDsblMDL('#AE_iptRecordatorioFrecuenciaEdit-1', false, false);
					    		ClsDsblMDL('#AE_iptRecordatorioFrecuenciaEdit-2', false, false);
					    		ClsDsblMDL('#AE_iptRecordatorioFrecuenciaEdit-3', false, false);
					    		ClsDsblMDL('#AE_iptRecordatorioFrecuenciaEdit-4', false, false);
					    	}
					    	else
					    	{
					    		_fechaRecordatorioComienzoEdit.enable(false);
					    		SetDsblMDL('#AE_iptFechaRecordatorioComienzoEdit', true, true);

					    		_horaRecordatorioEdit.enable(false);
					    		SetDsblMDL('#AE_iptHoraRecordatorioEdit', true, true);

					    		SetDsblMDL('#AE_iptRecordatorioFrecuenciaEdit-1', false, false);
					    		SetDsblMDL('#AE_iptRecordatorioFrecuenciaEdit-2', false, false);
					    		SetDsblMDL('#AE_iptRecordatorioFrecuenciaEdit-3', false, false);
					    		SetDsblMDL('#AE_iptRecordatorioFrecuenciaEdit-4', false, false);
					    	}
	            });

	            $(document).on('click', '.AE_btnItemInvitadoEliminarEdit', function(e){
	            	e.preventDefault();
	            	var _idInvitado = $(this).data('idinvitado');
	            	MainDialog({
					        tipo: 'confirm',
					        titulo: '¡Confirmar!',
					        contenido: 'Esta por quitar a este invitado. ¿Desea procesar la acción?',
					        idDialog: '#BP_DialogConfirm',
					        botones: {
					          aceptar: {
					            idAceptar: '#BP_btnDialogConfirmar',
					            click: function(){
					            	$('#AE_chipItemInvitadoEdit_'+_idInvitado).remove();
					            	$.ajax({
			                    method: 'POST',
			                    url: '/main/wsg/procesos-listado-agenda/quitar-invitado/',
			                    data: {idEvento: _idEvento, idInvitado: _idInvitado}
			                  });
					            }
					          },
					          cancelar: {
					            idCancelar: '#BP_btnDialogCancelar'
					          }
					        }
					      });
							});

							$(document).on('click', '.AE_btnEliminarAdjuntoEdit', function(e){
								e.preventDefault();
								var _idEvento = $(this).data('idevento');
								MainDialog({
					        tipo: 'confirm',
					        titulo: '¡Confirmar!',
					        contenido: 'Esta por quitar a este archivo adjunto. ¿Desea procesar la acción?',
					        idDialog: '#BP_DialogConfirm',
					        botones: {
					          aceptar: {
					            idAceptar: '#BP_btnDialogConfirmar',
					            click: function(){					            	
					            	$.ajax({
			                    method: 'POST',
			                    url: '/main/wsg/procesos-listado-agenda/quitar-adjunto/',
			                    data: {idEvento: _idEvento}
			                  })
			                  .done(function() {
											    $('#AE_cntListaAdjunto').load('/main/wsg/procesos-listado-agenda/get-lista-adjunto/', {idEvento: _idEvento}, function(response, status, xhr){});
											  });
					            }
					          },
					          cancelar: {
					            idCancelar: '#BP_btnDialogCancelar'
					          }
					        }
					      });
							});

							$(document).on('click', '.AE_btnEliminarItemListaEdit', function(e){
								e.preventDefault();
								var _idItemTarea = $(this).data('iditemtarea');

								MainDialog({
					        tipo: 'confirm',
					        titulo: '¡Confirmar!',
					        contenido: 'Esta por quitar a esta tarea. ¿Desea procesar la acción?',
					        idDialog: '#BP_DialogConfirm',
					        botones: {
					          aceptar: {
					            idAceptar: '#BP_btnDialogConfirmar',
					            click: function(){					            	
					            	$.ajax({
			                    method: 'POST',
			                    url: '/main/wsg/procesos-listado-agenda/quitar-item-tarea/',
			                    data: {idEvento: _idEvento, idItemTarea: _idItemTarea}
			                  })
			                  .done(function() {
											    $('#AE_cntTareasEdit').load('/main/wsg/procesos-listado-agenda/get-lista-tareas/', {idEvento: _idEvento}, function(response, status, xhr){});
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
		    	},
		    	botones: {
		    		aceptar: {
		    			idAceptar: '#BP_btnDialogPromptXlargeActualizar',
		    			texto: 'Actualizar',
		    			visible: true
		    		},
		    		cancelar: {
		    			idCancelar: '#BP_btnDialogPromptXlargeCancelar',
		    			texto: 'Cerrar'
		    		}
		    	}
		    });
		}
</script>
<script id="AE_tmpItemAgenda" type="text/x-kendo-template">
  <div data-idevento="#: id #" data-bgcolor="#: bg_color #" class="k-event-_ext">#: title #</div>
</script>

<script id="AE_tmpItemInvitado" type="text/x-kendo-template">
	<span class="mdl-chip mdl-chip--contact mdl-chip--deletable" id="AE_chipItemInvitado_#: id #">
	  #= foto_min #
	  <span class="mdl-chip__text">#: nombres #</span>
	  <a href="\\#" class="mdl-chip__action AE_btnItemInvitadoEliminar" data-idinvitado="#: id #"><i class="material-icons">cancel</i></a>
	  <input type="hidden" name="AE_iptInvitados[]" value="#: id #" />
	</span>
</script>

<script id="AE_tmpItemTarea" type="text/x-kendo-template">
	<tr id="#: id #">
	  <td class="mdl-data-table__cell--non-numeric">#: titulo_tarea #</td>
	  <td class=""><button class="mdl-button mdl-js-button mdl-button--icon AE_btnEliminarItemLista" data-iditemtarea="#: id #"><i class="material-icons">cancel</i></button></td>
	  <input type="hidden" name="AE_iptTituloTarea[]" value="#: titulo_tarea #" />
	</tr>
</script>

<script id="AE_tmpItemInvitadoEdit" type="text/x-kendo-template">
	<span class="mdl-chip mdl-chip--contact mdl-chip--deletable" id="AE_chipItemInvitadoEdit_#: id #">
	  #= foto_min #
	  <span class="mdl-chip__text">#: nombres #</span>
	  <a href="\\#" class="mdl-chip__action AE_btnItemInvitadoEliminarEdit" data-idinvitado="#: id #"><i class="material-icons">cancel</i></a>
	  <input type="hidden" name="AE_iptInvitadosEdit[]" value="#: id #" />
	</span>
</script>

<script id="AE_tmpItemTareaEdit" type="text/x-kendo-template">
	<tr id="#: id #">
	  <td class="mdl-data-table__cell--non-numeric">#: titulo_tarea #</td>
	  <td class=""><button class="mdl-button mdl-js-button mdl-button--icon AE_btnEliminarItemListaEdit" data-iditemtarea="#: id #"><i class="material-icons">cancel</i></button></td>
	  <input type="hidden" name="AE_iptTituloTareaEdit[]" value="#: titulo_tarea #" />
	</tr>
</script>

<style>
  .k-event .k-event-delete{
    /*
    float: left;
    padding: 2px 0px;
    font-size: 9.6px;*/
    color: #FFF;
  }
</style>