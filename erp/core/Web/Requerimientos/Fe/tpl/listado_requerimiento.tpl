<div class="mdl-grid mdl-grid--no-spacing">
  <div class="mdl-cell mdl-cell--12-col"> 
  <div class="mdl-cell mdl-cell--12-col">   
    {#<h4>listado de requerimientos  <span>Semana: {{rsPeriodoSemanaActual['pds_numero']}} ({{rsPeriodoSemanaActual['pds_fecha_inicio_format']}} - {{rsPeriodoSemanaActual['pds_fecha_fin_format']}})</span></h4>#}
    <h4>Listado de requerimientos </h4>
  </div>
  </div>

  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-shadow--2dp">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--12-col"> 
        <div id="gridListadoRequerimiento" class="k-grid-resizable-_ext"></div>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript" charset="utf-8">

	var mainDataSourceRegistroRequerimiento = new kendo.data.DataSource({
		transport: {
			read: {
				url: 'requerimientos/wsg/procesos-listado-requerimientos/listado-requerimiento',
				dataType: 'jsonp',
				type: 'POST'
			}
		},
		pageSize: 30,
		schema: {
			data: 'data',
      total: 'count'
		}
	});

	var grid = $("#gridListadoRequerimiento").kendoGrid({
    dataSource: mainDataSourceRegistroRequerimiento,
    height: 550,
    sortable: true,
    //scrollable:true,      
    pageable: {
      refresh: true,
      buttonCount: 5,
      messages: {
        display: "Listando {0}-{1} de {2} registros"
      }
    },
    autoBind: false,
    columns: [      
      { field: "", width: "60px", template: "#= tool #", sortable: false},
      { field: "semana_trabajo", title: 'Semana trabajo'},
      { field: "semana_inicio", title: 'Semana inicia'},
      { field: "semana_fin", title: 'Semana termina'},
      { field: "semana", title: 'Semana repositorio'},
      { field: "fecha_registro_format", title: 'F. Registro'},
      { field: "estado", title: 'Estado'}
    ],
    dataBound: function () {
      UpdateMDL();

      $('.LP_lnkVerPedido').click(function(e){
        e.preventDefault();
        var _idPedido = $(this).data('idpedido');
        var _urlPedido = $(this).attr('href');

        $('#BP_DialogMainXlarge').load(_urlPedido, {idPedido: _idPedido});
        AJS.dialog2("#BP_DialogMainXlarge").show();
      });
    }
  }).data('kendoGrid');
	
	var startPage = function() {
		mainDataSourceRegistroRequerimiento.read();
	}

</script>