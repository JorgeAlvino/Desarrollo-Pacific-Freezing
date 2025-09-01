	<div class="mdl-grid">
	 <div class="mdl-cell mdl-cell--12-col">   
    <h4>Asistencia</h4>
  </div>
  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-card__minimal-height-_ext mdl-shadow--2dp">
   	<div class="mdl-grid">
     	<div class="mdl-cell mdl-cell--6-col mdl-cell--4	-col-tablet mdl-cell--4-col-phone">
     		<h5>Cuadro de asistencia</h5>
      </div>
     	<div class="mdl-cell mdl-cell--6-col mdl-cell--4	-col-tablet mdl-cell--4-col-phone mdl-typography--text-right">
     		<button id="btnAsistencia" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" id=""><i class="material-icons">timer</i> Marcar asistencia</button>
      </div>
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

  var mainDataSourceListadoAsistencia = new kendo.data.SchedulerDataSource({
    batch: true,
    transport: {
      read: {
        //url: "http://demos.telerik.com/kendo-ui/service/tasks",
        url: "/main/wsg/procesos-listado-asistencia/listado-calendario-asistencia/",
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
        id: "ID",
        fields: {
          ID: { type: "number" },
          title: { field: "titulo", defaultValue: "No title"},
          start: { type: "date", field: "inicio" },
          end: { type: "date", field: "fin" },
          tipo: { from: "tipo", defaultValue: 1 },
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
    dataSource: mainDataSourceListadoAsistencia,
    editable: false,
    footer: false,
    eventTemplate: $("#tplBlockAsistencia").html(),
    timezone: 'America/Lima',
    messages: {    
      today: "Hoy",
      allDay: "Día"
    },
    views: [
      {
        type: "month",
        title: "Mes",
        selected: true,
        eventHeight: 17
      }, // the "week" view will appear as initially selected
      //'week'
      {
        type: "week",
        title: "semana",
        eventHeight: 25,
        selectedDateFormat: "{0:d MMMM yyyy} - {1:d MMMM yyyy}",        
        //allDaySlot: false
      },
      {
        type: "day",
        title: "día",
        //allDaySlot: false
      }
    ],
    navigate: function(e)
    {
      /*if(e.view == 'day')
      {
        e.preventDefault();
        alert(e.view);
      }*/
    },
    resources: [
      {
        field: "tipo",
        dataColorField: "key",
        dataSource: [
          { text: "Ingreso", value: 1, key: "#26537b" },
          { text: "Inicio Almuerzo", value:2, key: "#29B499"},
          { text: "Fin Almuerzo", value:3, key: "#48c9b0"},
          { text: "Comisión", value:4, key: "#f5b041"},
          { text: "Salida", value: 5, key: "#2e86c1" },
          { text: "Permiso", value: 6, key: "#af7ac5" }
        ]
      }
    ]
  });


	var startPage = function() {

		$('#btnAsistencia').click(function(e){
			
			e.preventDefault();

			MainDialog({
        tipo: 'prompt',
        titulo: 'Registro de asistencia',
        tipoContenido: 'ajax',
        idDialog: '#BP_DialogPromptMedium',
        contenido: {
          url: '/main/wsg/procesos-registro-asistencia/obtener-contenido-asistencia',
          frmAjx:{
            idFrm: '#RA_frmRegistroAsistencia',
            success: function (data){
            	//console.log(data);
              if (data.status == 1)
              {
                if(data.error.RA_iptJustificacion !== undefined && data.error.RA_iptJustificacion != '')
			          {
			            SetErrMDL('#RA_iptJustificacion', false);
			          }
                if(data.error.errorGeneral !== undefined && data.error.errorGeneral != '')
			          {
			            $('#RA_errorGeneral').html(data.error.errorGeneral);
			          }
              }
              else if(data.status == 2)
              {
              	mainDataSourceListadoAsistencia.read();
              }
            }
          },
          success: function(){
          	UpdateMDL();
          	var _urlJsonFechaHoraActual = '/main/ws/get-fecha-hora-actual-json';      
    				iniClock(_urlJsonFechaHoraActual);
          }
        },
        botones: {
          aceptar: {
            idAceptar: '#BP_btnDialogPromptMediumActualizar',
            visible: true,
            texto: 'Registrar'
          },
          cancelar: {
            idCancelar: '#BP_btnDialogPromptMediumCancelar',
            texto: 'Cerrar'            
          }
        }
      });
		});

	}
</script>

<style>
  .item-calendario small{
    float: left;
    padding: 2px 0px;
    font-size: 9.6px;
    color: #FFF;
  }
</style>