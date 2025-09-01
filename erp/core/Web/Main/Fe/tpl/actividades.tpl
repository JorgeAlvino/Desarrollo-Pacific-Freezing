	<div class="mdl-grid">
	 <div class="mdl-cell mdl-cell--12-col">   
    <h4>Diagrama de actividades</h4>
  </div>
  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-card__minimal-height-_ext mdl-shadow--2dp">
   	<div class="mdl-grid mdl-grid--no-margin_ext">
     	<div class="mdl-cell mdl-cell--12-col">
	      <div id="gantt" style="width: 100%;"></div>
	    </div>
    </div>
  </div>
</div>

<script type="text/javascript" charset="utf-8">

	kendo.culture("es-PE");

	//var serviceRoot = "https://demos.telerik.com/kendo-ui/service";

	var _uidDepSctd = '';

  var tasksDataSource = new kendo.data.GanttDataSource({
  	transport: {
      read: {
        url: '/main/wsg/procesos-listado-actividad/listado-actividades/',
        dataType: "jsonp"
      },
      update: {
        url: '/main/wsg/procesos-listado-actividad/actualizacion-rapida-actividad/',
        dataType: "jsonp"
      },
      destroy: {
        url: '/main/wsg/procesos-listado-actividad/eliminar-actividad/',
        dataType: "jsonp"
      },
      create: {
        url: '/main/wsg/procesos-listado-actividad/crear-actividad/',
        dataType: "jsonp"
      },
      parameterMap: function(options, operation) {
        if (operation !== "read") {
          return { models: kendo.stringify(options.models || [options]) };
        }
      }
    },
    schema: {
      model: {
        id: "id",
        fields: {
          id: { from: "ID", type: "number" },
          orderId: { from: "OrderID", type: "number", validation: { required: true } },
          parentId: { from: "ParentID", type: "number", defaultValue: null, validation: { required: true } },
          start: { from: "Start", type: "date" },
          end: { from: "End", type: "date" },
          title: { from: "Title", defaultValue: "", type: "string" },
          percentComplete: { from: "PercentComplete", type: "number" },
          summary: { from: "Summary", type: "boolean" },
          expanded: { from: "Expanded", type: "boolean", defaultValue: true },
          clase: { from: "clase", type: "string" }
        }
      }
    }
  });

  var dependenciesDataSource = new kendo.data.GanttDependencyDataSource({
    transport: {
      read: {
        //url: serviceRoot + "/GanttDependencies",
        url: 'main/wsg/procesos-listado-actividad/listado-dependencias/',
          dataType: "jsonp"
        },
      update: {
        //url: serviceRoot + "/GanttDependencies/Update",
        url: 'main/wsg/proceso-listado-.actividad/actulizar-dependencia/',
        dataType: "jsonp"
      },
      destroy: {
        //url: serviceRoot + "/GanttDependencies/Destroy",
        url: 'main/wsg/procesos-listado-actividad/elimiar-dependencia/',
        dataType: "jsonp"
      },
      create: {
        //url: serviceRoot + "/GanttDependencies/Create",
        url: '/main/wsg/procesos-listado-actividad/crear-dependencia/',
        dataType: "jsonp"
      },
      parameterMap: function(options, operation) {
      	if (operation !== "read") {
        	return { models: kendo.stringify(options.models || [options])};
        }
      }
    },
    schema: {
      model: {
        id: "id",
        fields: {
          id: { from: "ID", type: "number" },
          predecessorId: { from: "PredecessorID", type: "number" },
          successorId: { from: "SuccessorID", type: "number" },
          type: { from: "Type", type: "number" }
        }
      }
    }
  });

  var gantt = $("#gantt").kendoGantt({
    dataSource: tasksDataSource,
    dependencies: dependenciesDataSource,  	
    tooltip: {
	    visible: true,
	    template: '<div class="k-task-details"><strong>#= task.title #</strong><div class="k-task-pct">#= (100 * parseFloat(task.percentComplete))  #%</div><ul class="k-reset"><li>Inicia: #= kendo.toString(kendo.parseDate(task.start), "dd/MM/yyyy - HH:mm") #</li><li>Finaliza: #= kendo.toString(kendo.parseDate(task.end), "dd/MM/yyyy - HH:mm") #</li></ul></div>'
	  },
    toolbar: [
	    {name: "append", template: '<button type="button" id="" data-action="add" class="k-gantt-create mdl-button mdl-js-button mdl-button--raised mdl-button--colored mdl-js-ripple-effect"><i class="material-icons">add</i> Agregar actividad</button> <button class="mdl-button mdl-js-button mdl-button--raised mdl-button--colored mdl-js-ripple-effect" id="GA_btnSelectorFechaRango"><i class="material-icons">today</i> Seleccionar rango</button>'}
	    //{name: "append", text:"Nueva activiad"}
	  ],
    views: [
      {type: "day", title: "Día", date: new Date(), dayHeaderTemplate: kendo.template("#=kendo.toString(start, 'D')#"), slotSize: 90},
      {type: "week", title: "Semana", selected: true, date: new Date(), dayHeaderTemplate: kendo.template("#=kendo.toString(start, 'dd/MM')#"), weekHeaderTemplate: "#=kendo.toString(start, 'dd/MM')# - #=kendo.toString(kendo.date.addDays(end, -1), 'dd/MM')#", slotSize: 70},
      {type: "month", title: "Mes", date: new Date(), weekHeaderTemplate: "#=kendo.toString(start, 'dd/MM')# - #=kendo.toString(kendo.date.addDays(end, -1), 'dd/MM')#", monthHeaderTemplate: "#=kendo.toString(start, 'MMMM, yyyy')#", slotSize: 110}
    ],
    columns: [
      //{ field: "id", title: "ID", width: 60 },
      { field: "title", title: "Actividad", editable: true, sortable: true }
      //{ field: "start", title: "Inicio", format: "{0:MM/dd/yyyy}", width: 120, editable: true, sortable: true },
      //{ field: "end", title: "Fin", format: "{0:MM/dd/yyyy}", width: 120, editable: true, sortable: true }
    ],
    messages: {
	    actions: {
	      insertBefore: "Agregar activiad arriba",
	      insertAfter: "Agregar activiad debajo",
	      addChild: "Agregar sub-actividad"
	    }
	  },
	  editable:{
	  	move: false,
	  	resize: false,
	  	reorder: true/*,
	  	destroy: false*/
	  },
    height: 600,
    showWorkHours: false,
    showWorkDays: false,
    snap: false,
    footer: false,
    taskTemplate: $("#GA_tmpActividad").html(),
    add: function(e){
    	e.preventDefault();
    	//console.log(e);
    	if(e.dependency !== null)
    	{
    		//console.log(e.dependency);
    		$.ajax({
    			method: 'POST',
    			url: '/main/wsg/procesos-listado-actividad/agregar-dependencia/',
    			data:{dependencia: JSON.stringify(e.dependency)}
    		})
    		.done(function(){
    			//tasksDataSource.read();
    			dependenciesDataSource.read();
    		});
    	}

    	if(e.task !== null)
    	{
	    	dateStart = e.task.start;
		    dateEnd = e.task.end;

		    var _f_inicio = kendo.toString(new Date(dateStart.getFullYear(), dateStart.getMonth(), dateStart.getDate(), dateStart.getHours(), dateStart.getMinutes()), "dd/MM/yyyy HH:mm"); //-> 2000-11-06 00:00:00;
		    var _f_fin = kendo.toString(new Date(dateEnd.getFullYear(), dateEnd.getMonth(), dateEnd.getDate(), dateEnd.getHours(), dateEnd.getMinutes()), "dd/MM/yyyy HH:mm"); //-> 2000-11-06 00:00:00;
		    var _actividad = JSON.stringify(e.task);

		    var _tituloPrompt = 'Agregar Actividad';

		    if(typeof e.task.parentId === 'number')
		    {
		    	_tituloPrompt = 'Agregar Sub-Actividad';
		    }

	    	MainDialog({
			    tipo: 'prompt',
			    titulo: _tituloPrompt,
			    tipoContenido: 'ajax',
			    idDialog: '#BP_DialogPromptXlarge',
			    contenido: {
			    	url: '/main/wsg/procesos-listado-actividad/contenido-nueva-actividad',
		        datos: {f_inicio: _f_inicio, f_fin: _f_fin, actividad: _actividad},
		        frmAjx:{
		          idFrm: '#GA_frmNuevaActividad',
		          success: function (data){
		          	//console.log(data);
		            if (data.status == 1)
		            {
		              if(data.error.GA_iptTitulo !== undefined && data.error.GA_iptTitulo != '')
					        {
					          SetErrMDL('#GA_iptTitulo', false);
					        }
		              if(data.error.GA_iptFechaFin !== undefined && data.error.GA_iptFechaFin != '')
					        {
					        	$('.GA_iptFechaFin').html(data.error.GA_iptFechaFin);
					          SetErrMDL('#GA_iptFechaFin', true, true);
					        }
					        if(data.error.AE_iptInvitados !== undefined && data.error.AE_iptInvitados != '')
					        {
					        	$('.AE_iptInvitados').html(data.error.AE_iptInvitados);
					        	//SetErrMDL('#AE_iptTarea', false, false);
					        }
		            }
		            else if(data.status == 2)
		            {
		            	tasksDataSource.read();
		            	//gantt.refresh();
		            }
		          }
		        },
		        success: function(){
		        	UpdateMDL();

		         	$('#GA_iptFechaInicio').kendoDateTimePicker({
		            culture: "es-PE",
		            format: "dd/MM/yyyy HH:mm",
		            timeFormat: "HH:mm",
		            //min: new Date(),
		            change: function(){                   
		              SetKdDtMDL('#GA_iptFechaInicio');
		              ClsErrMDL('#GA_iptFechaInicio');
		            },
		            open: function(e) {
		              //e.preventDefault(); //prevent popup opening
		              ClsErrMDL('#GA_iptFechaInicio', true, true);
		            }
		          });

		          var _fechaInicio = $('#GA_iptFechaInicio').data('kendoDateTimePicker');

		          $('#GA_iptFechaFin').kendoDateTimePicker({
		            culture: "es-PE",
		            format: "dd/MM/yyyy HH:mm",
		            timeFormat: "HH:mm",
		            //min: new Date(),
		            change: function(){
		              SetKdDtMDL('#GA_iptFechaFin');
		              ClsErrMDL('#GA_iptFechaFin');
		            },
		            open: function(e) {
		              //e.preventDefault(); //prevent popup opening
		              ClsErrMDL('#GA_iptFechaFin', true, true);
		            }
		          });

		          var _fechaFin = $('#GA_iptFechaFin').data('kendoDateTimePicker');

		          $("#GA_iptUsuario").kendoDropDownList({
		          	dataTextField: "nombres",
		            dataValueField: "id",
		            filter: "startswith",
		            headerTemplate: '<div class="dropdown-header k-widget k-header">' +
		                                '<span>Foto</span>' +
		                                '<span>Colaborador</span>' +
		                            '</div>',
		            footerTemplate: 'Total #: instance.dataSource.total() # items encontrado(s)',
		            valueTemplate: 'Asignar a:',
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

								  if($('#GA_chipItemInvitado_'+item.id).length == 0){
									  var _tmpItemInvitado = kendo.template($("#GA_tmpItemInvitado").html())
								    var _htmlItemInvitado = _tmpItemInvitado(item);
								    $('#GA_cntListaInvitados').append(_htmlItemInvitado);
								    $('.GA_iptInvitados').html('');
									}
								}
		          });

		          var dropdownlist = $("#AE_iptUsuario").data("kendoDropDownList");

		          $(document).on('click', '.GA_btnItemInvitadoEliminar', function(e){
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
					            	$('#GA_chipItemInvitado_'+_idInvitado).remove();
					            }
					          },
					          cancelar: {
					            idCancelar: '#BP_btnDialogCancelar'
					          }
					        }
					      });
							});

							$("#GA_iptColorActividadContenido").kendoColorPicker({
		            value: "#2e86c1",
		            buttons: false,
		            select: function(e) {							    
							    $('#GA_iptColorActividad').val(e.value);
							  }
		        	});
		        }
			   	},
			    botones: {
			    	aceptar: {
			    		idAceptar: '#BP_btnDialogPromptXlargeActualizar',
			    		texto: 'Guardar',
			    		visible: true
			    	},
			    	cancelar: {
			    		idCancelar: '#BP_btnDialogPromptXlargeCancelar',
			    		texto: 'Cerrar'
			    	}
			    }
			  });    		
    	}
    },
    edit: function(e){
    	e.preventDefault();
    	
    	var _actividad = e.task;

    	if(_actividad.id_creador == _actividad.id_veedor)
    	{
	    	MainDialog({
			    tipo: 'prompt',
			    titulo: 'Modificar Actividad',
			    tipoContenido: 'ajax',
			    idDialog: '#BP_DialogPromptXlarge',
			    contenido: {
			    	url: '/main/wsg/procesos-listado-actividad/contenido-editar-actividad',
		        datos: {idActividad: _actividad.id},
		        frmAjx:{
		          idFrm: '#GA_frmEditarActividad',
		          success: function (data){
		          	//console.log(data);
		            if (data.status == 1)
		            {
		              if(data.error.GA_iptTituloEdit !== undefined && data.error.GA_iptTituloEdit != '')
					        {
					          SetErrMDL('#GA_iptTituloEdit', false);
					        }
		              if(data.error.GA_iptFechaFinEdit !== undefined && data.error.GA_iptFechaFinEdit != '')
					        {
					        	$('.GA_iptFechaFinEdit').html(data.error.GA_iptFechaFinEdit);
					          SetErrMDL('#GA_iptFechaFinEdit', true, true);
					        }
					        if(data.error.AE_iptInvitadosEdit !== undefined && data.error.AE_iptInvitadosEdit != '')
					        {
					        	$('.AE_iptInvitados').html(data.error.AE_iptInvitadosEdit);
					        	//SetErrMDL('#AE_iptTarea', false, false);
					        }
		            }
		            else if(data.status == 2)
		            {
		            	tasksDataSource.read();
		            	//gantt.refresh();
		            }
		          }
		        },
		        success: function(){
		        	UpdateMDL();

		         	$('#GA_iptFechaInicioEdit').kendoDateTimePicker({
		            culture: "es-PE",
		            format: "dd/MM/yyyy HH:mm",
		            timeFormat: "HH:mm",
		            //min: new Date(),
		            change: function(){                   
		              SetKdDtMDL('#GA_iptFechaInicioEdit');
		              ClsErrMDL('#GA_iptFechaInicioEdit');
		            },
		            open: function(e) {
		              //e.preventDefault(); //prevent popup opening
		              ClsErrMDL('#GA_iptFechaInicioEdit', true, true);
		            }
		          });

		          var _fechaInicio = $('#GA_iptFechaInicioEdit').data('kendoDateTimePicker');

		          $('#GA_iptFechaFinEdit').kendoDateTimePicker({
		            culture: "es-PE",
		            format: "dd/MM/yyyy HH:mm",
		            timeFormat: "HH:mm",
		            //min: new Date(),
		            change: function(){
		              SetKdDtMDL('#GA_iptFechaFinEdit');
		              ClsErrMDL('#GA_iptFechaFinEdit');
		            },
		            open: function(e) {
		              //e.preventDefault(); //prevent popup opening
		              ClsErrMDL('#GA_iptFechaFinEdit', true, true);
		            }
		          });

		          var _fechaFin = $('#GA_iptFechaFinEdit').data('kendoDateTimePicker');

		          $("#GA_iptUsuarioEdit").kendoDropDownList({
		          	dataTextField: "nombres",
		            dataValueField: "id",
		            filter: "startswith",
		            headerTemplate: '<div class="dropdown-header k-widget k-header">' +
		                                '<span>Foto</span>' +
		                                '<span>Colaborador</span>' +
		                            '</div>',
		            footerTemplate: 'Total #: instance.dataSource.total() # items encontrado(s)',
		            valueTemplate: 'Asignar a:',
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

								  if($('#GA_chipItemInvitadoEdit_'+item.id).length == 0){
									  var _tmpItemInvitado = kendo.template($("#GA_tmpItemInvitadoEdit").html())
								    var _htmlItemInvitado = _tmpItemInvitado(item);
								    $('#GA_cntListaInvitadosEdit').append(_htmlItemInvitado);
								    $.ajax({
	                    method: 'POST',
	                    url: '/main/wsg/procesos-listado-actividad/agregar-asignado/',
	                    data: {idActividad: _actividad.id, idAsignado: item.id}
	                  });
									}
								}
		          });

		          var dropdownlist = $("#GA_iptUsuarioEdit").data("kendoDropDownList");

		          $(document).on('click', '.GA_btnItemInvitadoEliminarEdit', function(e){
	            	e.preventDefault();
	            	var _idAsignado = $(this).data('idinvitado');
	            	MainDialog({
					        tipo: 'confirm',
					        titulo: '¡Confirmar!',
					        contenido: 'Esta por quitar a este asignado. ¿Desea procesar la acción?',
					        idDialog: '#BP_DialogConfirm',
					        botones: {
					          aceptar: {
					            idAceptar: '#BP_btnDialogConfirmar',
					            click: function(){
					            	$('#GA_chipItemInvitadoEdit_'+_idAsignado).remove();
					            	$.ajax({
			                    method: 'POST',
			                    url: '/main/wsg/procesos-listado-actividad/quitar-asignado/',
			                    data: {idActividad: _actividad.id, idAsignado: _idAsignado}
			                  });
					            }
					          },
					          cancelar: {
					            idCancelar: '#BP_btnDialogCancelar'
					          }
					        }
					      });
							});

							$("#GA_iptColorActividadContenidoEdit").kendoColorPicker({
		            value: $('#GA_iptColorActividadEdit').val(),
		            buttons: false,
		            select: function(e) {							    
							    $('#GA_iptColorActividadEdit').val(e.value);
							  }
		        	});
		        }
			   	},
			    botones: {
			    	aceptar: {
			    		idAceptar: '#BP_btnDialogPromptXlargeActualizar',
			    		texto: 'Guardar',
			    		visible: true
			    	},
			    	cancelar: {
			    		idCancelar: '#BP_btnDialogPromptXlargeCancelar',
			    		texto: 'Cerrar'
			    	}
			    }
			  });
    	}
    	else
    	{    		
    		MainDialog({
    			tipo: 'prompt',
    			titulo: _actividad.title,
    			tipoContenido: 'ajax',
    			idDialog: '#BP_DialogPromptXlarge',
    			contenido: {
    				url: '/main/wsg/procesos-listado-actividad/contenido-ver-actividad',
    				datos: {idActividad: _actividad.id},
    				frmAjx: {
    					idFrm: '#GA_frmVerActividad',
    					success: function (data){
    						if (data.status == 1)
		            {
		              if(data.error.GA_iptTituloEdit !== undefined && data.error.GA_iptTituloEdit != '')
					        {
					          SetErrMDL('#GA_iptTituloEdit', false);
					        }
		            }
		            else if(data.status == 2)
		            {
		            	tasksDataSource.read();
		            }
    					}
    				},
    				success: function(){    					
		        	UpdateMDL();

		        	var pbTareas = $("#GA_pbrActividad").kendoProgressBar({
                type: "percent",
                value: _actividad.Porcentaje,
                animation: {
                  duration: 600
                }
            	}).data("kendoProgressBar");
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
    		})
    	}
    },
    save: function(e){
    	//tasksDataSource.read();
    	//dependenciesDataSource.read();
    },
    dataBound: function(e){

    	$('.k-task-delete').unbind('click');
    	$('#GA_btnRefrescarGantt').unbind('click');
    	$('.k-line').unbind('click');
    	$('div.k-timeline.k-grid.k-widget').unbind('keydown');
    	$('.k-grid-content > table').unbind('keydown');
    	$('#GA_btnSelectorFechaRango').unbind('click');
    	
    	$("li[data-action='insert-before']").hide();
    	$("li[data-action='insert-after']").hide();

    	$('.k-gantt-actions').each(function(index, element){
    		if(index == 1)
    		{
    			$(this).html('<button class="mdl-button mdl-js-button mdl-button--icon" id="GA_btnRefrescarGantt"><i class="material-icons">refresh</i></button>');

    			$('#GA_btnRefrescarGantt').click(function(e){
    				e.preventDefault();
    				tasksDataSource.read();
    				dependenciesDataSource.read();
    			});
    		}
    	});

    	$('#GA_btnSelectorFechaRango').click(function(e){
    		var _GA_iptFechaRangoInicio = '';
    		var _GA_iptFechaRangoFin = '';
    		var _GA_iptFechaRangoPrincipal = '';

    		MainDialog({
    			tipo: 'prompt',
    			titulo: 'Seleccione el rango de fechas',
    			tipoContenido: 'ajax',
    			idDialog: '#BP_DialogPromptMedium',
    			contenido:{
    				url: '/main/wsg/procesos-listado-actividad/contenido-rango-fechas',
    				datos: {},
    				frmAjx:{
    					idFrm: '#GA_frmRangoFechas',
    					success: function (data){
    						if (data.status == 1)
		            {
		              if(data.error.GA_iptTituloEdit !== undefined && data.error.GA_iptTituloEdit != '')
					        {
					          SetErrMDL('#GA_iptTituloEdit', false);
					        }
		            }
		            else if(data.status == 2)
		            {
		            	var range = gantt.range();
                  
                  range.start = _GA_iptFechaRangoInicio.value();
                  range.end = _GA_iptFechaRangoFin.value();
                  
                  gantt.range(range);

                  gantt.date(_GA_iptFechaRangoPrincipal.value());
		            }
    					}
    				},
    				success: function(){
    					UpdateMDL();

    					$('#GA_iptFechaRangoInicio').kendoDatePicker({
		            culture: "es-PE",
		            format: "dd/MM/yyyy",
		            change: function(){                   
		              SetKdDtMDL('#GA_iptFechaRangoInicio');
		              ClsErrMDL('#GA_iptFechaRangoInicio');

		              _GA_iptFechaRangoFin.setOptions({
		              	min: new Date(_GA_iptFechaRangoInicio.value())
		              });
		              _GA_iptFechaRangoPrincipal.setOptions({
		              	min: new Date(_GA_iptFechaRangoInicio.value())
		              });
		            },
		            open: function(e) {		              
		              ClsErrMDL('#GA_iptFechaRangoInicio', true, true);
		              e.sender.setOptions(e.sender.options);
		            }
		          });
		          
		           _GA_iptFechaRangoInicio = $('#GA_iptFechaRangoInicio').data('kendoDatePicker');

    					$('#GA_iptFechaRangoFin').kendoDatePicker({
		            culture: "es-PE",
		            format: "dd/MM/yyyy",
		            change: function(){                   
		              SetKdDtMDL('#GA_iptFechaRangoFin');
		              ClsErrMDL('#GA_iptFechaRangoFin');

		              _GA_iptFechaRangoPrincipal.setOptions({
		              	max: new Date(_GA_iptFechaRangoFin.value())
		              });
		            },
		            open: function(e) {		              
		              ClsErrMDL('#GA_iptFechaRangoFin', true, true);
		              e.sender.setOptions(e.sender.options);
		            }
		          });

		           _GA_iptFechaRangoFin = $('#GA_iptFechaRangoFin').data('kendoDatePicker');

    					$('#GA_iptFechaRangoPrincipal').kendoDatePicker({
		            culture: "es-PE",
		            format: "dd/MM/yyyy",
		            change: function(){                   
		              SetKdDtMDL('#GA_iptFechaRangoPrincipal');
		              ClsErrMDL('#GA_iptFechaRangoPrincipal');
		            },
		            open: function(e) {
		              ClsErrMDL('#GA_iptFechaRangoPrincipal', true, true);
		              e.sender.setOptions(e.sender.options);
		            }
		          });

		           _GA_iptFechaRangoPrincipal = $('#GA_iptFechaRangoPrincipal').data('kendoDatePicker');
    				}
    			},
			    botones: {
			    	aceptar: {
			    		idAceptar: '#BP_btnDialogPromptMediumActualizar',
			    		texto: 'Asginar',
			    		visible: true
			    	},
			    	cancelar: {
			    		idCancelar: '#BP_btnDialogPromptMediumCancelar',
			    		texto: 'Cerrar'
			    	}
			    }
    		});
    	});

    	$(".k-task").each(function () {

    		var _uidTask = $(this).data('uid');    		
    		var _cntTituloActividad = $(this).find(".ga-cnt-titulo-actividad");

    		var _cntParentActividad = _cntTituloActividad.parent().parent().parent();    		

    		if(_cntTituloActividad.data('idcreador') == _cntTituloActividad.data('idveedor'))
    		{
    			if(_cntTituloActividad.data('bgcolor') != '')
    			{
    				_cntParentActividad.css('background-color', _cntTituloActividad.data('bgcolor'));
    			}
    			else
    			{
    				$("div[data-uid='" + _uidTask + "']").addClass('ga-cnt-propietario');    				
    			}
    		}
    		else
    		{
    			if(_cntTituloActividad.data('bgcolor') != '')
    			{
    				_cntParentActividad.css('background-color', _cntTituloActividad.data('bgcolor'));
    			}
    			else
    			{
    				$("div[data-uid='" + _uidTask + "']").addClass('ga-cnt-asignado');    			
    			}
    		}

    		_cntTituloActividad.parent().next().find(".k-task-delete").click(function(e){    			
    			e.preventDefault();
    			e.stopPropagation();
    			if(_cntTituloActividad.data('idcreador') == _cntTituloActividad.data('idveedor'))
    			{
	    			MainDialog({
						  tipo: 'confirm',
						  titulo: '¡Confirmar!',
						  contenido: 'Esta por quitar esta actividad. ¿Desea procesar la acción?',
						  idDialog: '#BP_DialogConfirm',
						  botones: {
						    aceptar: {
						      idAceptar: '#BP_btnDialogConfirmar',
						      click: function(){					            	
						        $.ajax({
				              method: 'POST',
				              url: '/main/wsg/procesos-listado-actividad/eliminar-actividad/',
				              data: {idActividad: _cntTituloActividad.data('idactividad')}
				            })
				            .done(function() {
										  tasksDataSource.read();
										});
						      }
						    },
						    cancelar: {
						    	idCancelar: '#BP_btnDialogCancelar'
						    }
						  }
						});
    			}
    			else
    			{
    				MainDialog({
						  tipo: 'confirm',
						  titulo: '¡Avertencia!',
						  contenido: 'No puedes eliminar esta actividad, ya que no eres el creador de la misma',
						  idDialog: '#BP_DialogConfirm',
						  botones: {
						    aceptar: {
						      idAceptar: '#BP_btnDialogConfirmar',
						      visible: false						      
						    },
						    cancelar: {
						    	idCancelar: '#BP_btnDialogCancelar',
						    	texto: 'Aceptar'
						    }
						  }
						});
    			}
    		});

    	});

    	$(".k-line").each(function() {
    		$(this).click(function(e){
    			_uidDepSctd = $(this).data('uid');
    		});
    	});


		  //gantt.refresh();
    },
    navigate: function(e)
    {
    }
  }).data("kendoGantt");

  $(document).bind("kendo:skinChange", function() {
    gantt.refresh();
  });

  /*$(document.body).keydown(function(e) {
  	e.preventDefault();
  	e.stopPropagation();
  });
  $(document.body).keypress(function(e) {
  	e.preventDefault();
  	e.stopPropagation();
  });
  $(document.body).keyup(function(e) {
  	e.preventDefault();
  	e.stopPropagation();  	
  });*/

  $(document.body).keydown(function(e) {
  	if(e.keyCode == 46)
  	{
  		e.preventDefault();
    	e.stopPropagation();

  		var _divTask = $('#gantt').find("div.k-state-selected");
  		
  		if(_divTask.length == 1)
  		{
  			var _actividadSelected = gantt.dataItem('.k-state-selected');
  			
  			if(_actividadSelected !== undefined)
  			{
  				MainDialog({
					  tipo: 'confirm',
					  titulo: '¡Confirmar!',
					  contenido: 'Esta por quitar esta actividad. ¿Desea procesar la acción?',
					  idDialog: '#BP_DialogConfirm',
					  botones: {
					    aceptar: {
					      idAceptar: '#BP_btnDialogConfirmar',
					      click: function(){					            	
					        $.ajax({
			              method: 'POST',
			              url: '/main/wsg/procesos-listado-actividad/eliminar-actividad/',
			              data: {idActividad: _actividadSelected.id}
			            })
			            .done(function() {
									  tasksDataSource.read();
									});
					      }
					    },
					    cancelar: {
					    	idCancelar: '#BP_btnDialogCancelar'
					    }
					  }
					});
  			}

  		}
  		else
  		{
  			var _dependenciaSelected = dependenciesDataSource.getByUid(_uidDepSctd);
  			
  			if(_dependenciaSelected !== undefined)
  			{
  				MainDialog({
					  tipo: 'confirm',
					  titulo: '¡Confirmar!',
					  contenido: 'Esta por quitar esta dependencia. ¿Desea procesar la acción?',
					  idDialog: '#BP_DialogConfirm',
					  botones: {
					    aceptar: {
					      idAceptar: '#BP_btnDialogConfirmar',
					      click: function(){					            	
					        $.ajax({
			              method: 'POST',
			              url: '/main/wsg/procesos-listado-actividad/eliminar-dependencia/',
			              data: {idDependencia: _dependenciaSelected.id}
			            })
			            .done(function() {
									  tasksDataSource.read();
									  dependenciesDataSource.read();
									});
					      }
					    },
					    cancelar: {
					    	idCancelar: '#BP_btnDialogCancelar'
					    }
					  }
					});
  			}

  		}

  		//console.log(gantt.dataItem('.k-state-selected'));
  	}
  });

	var startPage = function() {

		{% if verActividad %}
			MainDialog({
    			tipo: 'prompt',
    			titulo: '{{ rsActividadVer['pac_titulo'] }}',
    			tipoContenido: 'ajax',
    			idDialog: '#BP_DialogPromptXlarge',
    			contenido: {
    				url: '/main/wsg/procesos-listado-actividad/contenido-ver-actividad',
    				datos: {idActividad: {{ rsActividadVer['pac_id'] }} },
    				frmAjx: {
    					idFrm: '#GA_frmVerActividad',
    					success: function (data){
    						if (data.status == 1)
		            {
		              if(data.error.GA_iptTituloEdit !== undefined && data.error.GA_iptTituloEdit != '')
					        {
					          SetErrMDL('#GA_iptTituloEdit', false);
					        }
		            }
		            else if(data.status == 2)
		            {
		            	tasksDataSource.read();
		            }
    					}
    				},
    				success: function(){    					
		        	UpdateMDL();

		        	var pbTareas = $("#GA_pbrActividad").kendoProgressBar({
                type: "percent",
                value: {{ rsActividadVer['pac_completado'] }},
                animation: {
                  duration: 600
                }
            	}).data("kendoProgressBar");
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

		{% endif %}
		
	}

</script>

<script id="GA_tmpActividadToolTip" type="text/x-kendo-template">
	
</script>

<script id="GA_tmpItemInvitado" type="text/x-kendo-template">
	<span class="mdl-chip mdl-chip--contact mdl-chip--deletable" id="GA_chipItemInvitado_#: id #">
	  #= foto_min #
	  <span class="mdl-chip__text">#: nombres #</span>
	  <a href="\\#" class="mdl-chip__action GA_btnItemInvitadoEliminar" data-idinvitado="#: id #"><i class="material-icons">cancel</i></a>
	  <input type="hidden" name="GA_iptInvitados[]" value="#: id #" />
	</span>
</script>

<script id="GA_tmpItemInvitadoEdit" type="text/x-kendo-template">
	<span class="mdl-chip mdl-chip--contact mdl-chip--deletable" id="GA_chipItemInvitadoEdit_#: id #">
	  #= foto_min #
	  <span class="mdl-chip__text">#: nombres #</span>
	  <a href="\\#" class="mdl-chip__action GA_btnItemInvitadoEliminarEdit" data-idinvitado="#: id #"><i class="material-icons">cancel</i></a>
	  <input type="hidden" name="GA_iptInvitadosEdit[]" value="#: id #" />
	</span>
</script>

<script id="GA_tmpActividad" type="text/x-kendo-template">
  <div class="ga-cnt-titulo-actividad" data-idactividad="#: id #" data-idcreador="#: id_creador #" data-idveedor="#: id_veedor #" data-bgcolor="#: bg_color #"> #= title # </div>
  <div class="progress" style="width:#= (100 * parseFloat(percentComplete)) #%"> </div>
</script>

<style>
  .item-calendario small{
    /*
    float: left;
    padding: 2px 0px;
    font-size: 9.6px;*/
    color: #FFF;
  }
  .progress{
    position: absolute;
    left: 0;
    bottom: 0;
    width: 0%;
    height: 5px;
    background: rgba(0, 0, 0, .3);
  }  
  .ga-cnt-propietario{
  	background-color: #2e86c1;
  }
  .ga-cnt-asignado{
  	background-color: #48c9b0;
  }
  .k-grid .k-icon {
    color: #FFF !important;
	}
</style>