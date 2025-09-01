<div class="mdl-grid mdl-grid--no-spacing">
  <div class="mdl-cell mdl-cell--12-col">   
  <div class="mdl-cell mdl-cell--12-col">
    <h4>Repositorios de artículos en requerimiento</h4>
  </div>
  </div>

  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-shadow--2dp">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--12-col"> 
        <div id="gridRegistroRequerimiento" class="k-grid-resizable-_ext"></div>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript" charset="utf-8">

	var mainDataSourceRegistroRequerimiento = new kendo.data.DataSource({
		transport: {
			read: {
				url: '/requerimientos/wsg/procesos-repositorio-articulos/listado-repositorio-articulos',
				dataType: 'jsonp',
				type: 'post'
			}
		},
		pageSize: 30,
		schema: {
			data: 'data',
      total: 'count'
		}
	});

	var grid = $("#gridRegistroRequerimiento").kendoGrid({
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
    //autoBind: false,
    columns: [      
      { field: "", width: "45px", template: "#= tool #", sortable: false},
      { field: "colaborador", title: 'Área',width:'100px'},
      { field: "codigo", title: 'Código',width:'90px'},
      { field: "nombre", title: 'Artículo/Producto',width:'180px'},
      { field: "comentario", title: 'Comentario',width:'140px'},
      { field: "medida", title: 'U. Medida',width:'90px'},
      { field: "tipo_pedido", title: 'Tipo',width:'90px'},
      { field: "cantidad", title: 'Cantidad',width:'90px'}
    ],
    dataBound: function () {
      UpdateMDL();

      $('.LP_lnkVerPedido').click(function(e){
        e.preventDefault();
        var _idPedido = $(this).data('idpedido');
        var _idPedidoDetalle = $(this).data('idpedidodetalle');
        //var _urlPedido = $(this).attr('href');
        var _urlPedido = '/requerimientos/wsg/procesos-repositorio-articulos/ver-pedido';

        $('#BP_DialogMainXlarge').load(_urlPedido, {idPedido: _idPedido, idPedidoDetalle: _idPedidoDetalle}, function(response, status, xhr){
          if(status == 'success')
          {
            UpdateMDL();
          }
        });
        AJS.dialog2("#BP_DialogMainXlarge").show();
      });

      $('.LP_lnkProprizarItem').click(function(e){
        e.preventDefault();
        var _idPedido = $(this).data('idpedido');
        var _idPedidoDetalle = $(this).data('idpedidodetalle');

        MainDialog({
          tipo: 'prompt',
          titulo: 'Priorizar Item',
          tipoContenido: 'ajax',
          idDialog: '#BP_DialogPromptMedium',
          contenido: {
            url: '/requerimientos/wsg/procesos-repositorio-articulos/priorizar-item',
            datos: {idPedido: _idPedido, idPedidoDetalle: _idPedidoDetalle},
            frmAjx:{
              idFrm: '#RR_frmPriorizarItem',
              success: function (data){                
                if (data.status == 1){
                  if(data.error.RR_iptMotivoPrioridad !== undefined && data.error.RR_iptMotivoPrioridad != '')
                  {console.log(data.error);
                    SetErrMDL('#RR_iptMotivoPrioridad', false);
                  }
                }
                else if(data.status == 2)
                {
                  mainDataSourceRegistroRequerimiento.read();
                }
              }
            },
            success: function(){
              UpdateMDL();
              $('#RR_frmPriorizarItem').unbind('submit');
              $('#RR_frmPriorizarItem').submit(function(e){
                e.preventDefault();
                $.ajax({
                  type: 'POST',
                  url: $(this).attr('action'),
                  data: $(this).serialize()
                });
              });
            }
          },
          botones: {
            aceptar: {
              idAceptar: '#BP_btnDialogPromptMediumActualizar',
              texto: 'Proceder',
              click: function(){              
              },
              visible: true
            },
            cancelar: {
              idCancelar: '#BP_btnDialogPromptMediumCancelar',
              texto: 'Cancelar',
              click: function(){              
              }
            }
          }
        });

      });
    }
  }).data('kendoGrid');
	
	var startPage = function() {
		//mainDataSourceRegistroRequerimiento.read();
	}

</script>