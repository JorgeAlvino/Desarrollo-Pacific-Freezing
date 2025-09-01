<div class="mdl-grid">
  <div class="mdl-cell mdl-cell--12-col">   
    <h4>Registro de requerimientos  <span>Semana: {{rsPeriodoSemanaActual['pds_numero']}} ({{rsPeriodoSemanaActual['pds_fecha_inicio_format']}} - {{rsPeriodoSemanaActual['pds_fecha_fin_format']}})</span></h4>
  </div>

  <div class="mdl-cell mdl-cell--12-col mdl-card mdl-shadow--2dp mdl-grid">
    <div id="gridRegistroRequerimiento"></div>
  </div>
</div>

<script type="text/javascript" charset="utf-8">

	var mainDataSourceRegistroRequerimiento = new kendo.data.DataSource({
		transport: {
			read: {
				url: 'requerimientos/wsg/procesos-registro-requerimientos/listado-registro-requerimiento',
				dataType: 'jsonp',
				type: 'post'
			}
		},
		pageSize: 30,
    group: {
      field: "empresa",
      aggregates: [{
        field: "empresa",
        aggregate: "count"
      }]
    },
		schema: {
			data: 'data'
		}
	});

	var grid = $("#gridRegistroRequerimiento").kendoGrid({
    dataSource: mainDataSourceRegistroRequerimiento,
    height: 550,
    sortable: true,
    scrollable:true,      
    pageable: {
      refresh: true,
      buttonCount: 5,
      messages: {
        display: "Listando {0}-{1} de {2} registros"
      }
    },
    autoBind: false,
    columns: [      
      { field: "", width: "45px", template: "#= tool #", sortable: false},
      { field: "colaborador", title: 'Área',width:'100px'},
      { field: "codigo", title: 'Código',width:'90px'},
      { field: "nombre", title: 'Artículo/Producto',width:'180px'},
      { field: "comentario", title: 'Comentario',width:'140px'},
      { field: "medida", title: 'U. Medida',width:'90px'},
      { field: "cantidad", title: 'Cantidad',width:'90px'},
      {field: "empresa", title: 'Empresa', groupHeaderTemplate: '<div class="mdl-list mdl-list--grid-_ext"><div class="mdl-list__item"><span class="mdl-list__item-primary-content"><i class="material-icons mdl-list__item-avatar">person</i><span>#= value #</span></span></div></div>', hidden:true} 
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