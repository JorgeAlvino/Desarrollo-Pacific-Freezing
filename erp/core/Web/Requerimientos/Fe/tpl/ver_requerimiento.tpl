<div class="mdl-grid">
  <div class="mdl-cell mdl-cell--12-col">   
    <h4>Requerimiento Semana Nro: {{ rsRequerimiento['pds_numero_trabajo']}} (De {{rsRequerimiento['pds_fecha_inicio_trabajo_format']}} a {{rsRequerimiento['pds_fecha_fin_trabajo_format']}})</h4>
  </div>

  <div id="RR_cntMainRequerimiento" class="mdl-cell mdl-cell--12-col mdl-card mdl-shadow--2dp mdl-grid mdl-grid-scroll-_ext">
    <div class="mdl-cell mdl-cell--12-col mdl-typography--text-right mdl-cell--middle">
      <button id="PD_btnDescargarExcel" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i class="material-icons">file_download</i> Descargar listado</button>
    </div>
    <div class="mdl-cell mdl-cell--12-col">

    <table class="mdl-data-table mdl-js-data-table mdl-data-table-w100p-_ext">
          <thead>
            <tr>
              <th>&nbsp;</th>
              <th>&nbsp;</th>
              <th class="mdl-data-table__cell--non-numeric">Almacén</th>
              <th class="mdl-data-table__cell--non-numeric">Código</th>
              <th class="mdl-data-table__cell--non-numeric">Artículo</th>
              <th class="mdl-data-table__cell--non-numeric">U.Medida</th>
              <th class="mdl-data-table__cell--non-numeric">Moneda</th>
              <th>Precio</th>
              <th>Stock</th>
              <th>Requerido</th>
            </tr>
          </thead>
          <tbody>
          {% for itemDetalle in rsRequerimiento['requerimiento_detalle'] %}            
            <tr>
              <td class="td-cnt-button-_ext">
              	<button class="mdl-button mdl-js-button mdl-button--icon mdl-button--colored" id="RR_btnMore{{ itemDetalle['rqd_id'] }}"><i class="material-icons">more_vert</i></button>
              	<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="RR_btnMore{{ itemDetalle['rqd_id'] }}">								  
								  <li class="mdl-menu__item"><a class="RR_linkPosponerGrupo" data-idrequerimientodetalle="{{ itemDetalle['rqd_id'] }}" href="#"><i class="material-icons">reply_all</i><span>Posponer grupo</span></a></li>
								</ul>
              </td>
              <td class="td-cnt-button-_ext"><button class="mdl-button mdl-js-button mdl-button--icon RR_btnCollapse" data-iddetallerequerimiento="{{ itemDetalle['rqd_id'] }}"><i class="material-icons">expand_more</i></button></td>
              <td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['emo_organizacion'] }}</td>
            {% if itemDetalle['rqd_es_nuevo'] == 1 %}
              {% if itemDetalle['articulo_nuevo'] != '' %}                
                <td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['articulo_nuevo']['art_codigo'] }}</td>
                <td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['articulo_nuevo']['art_nombre'] }}<br/><i>"{{ itemDetalle['rqd_art_nombre'] }}"</i></td>
                <td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['articulo_nuevo']['unm_nombre'] }}</td>
                <td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['articulo_nuevo']['mon_nombre'] }}</td>
                <td>{{ itemDetalle['articulo_nuevo']['ars_precio'] }}</td>
                <td>{{ itemDetalle['articulo_nuevo']['ars_stock'] }}</td>
                <td>{{ itemDetalle['rqd_cantidad_estimada'] }}</td>
              {% else %}
              	<td class="mdl-data-table__cell--non-numeric">---</td>
                <td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['rqd_art_nombre'] }}</td>
                <td class="mdl-data-table__cell--non-numeric">---</td>
                <td class="mdl-data-table__cell--non-numeric">---</td>
                <td>---</td>
                <td>---</td>
                <td>{{ itemDetalle['rqd_cantidad_estimada'] }}</td>
              {% endif %}
            {% else %}
              <td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['art_codigo'] }}</td>
              <td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['art_nombre'] }}</td>
              <td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['unm_nombre'] }}</td>
              <td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['mon_nombre'] }}</td>
              <td>{{ itemDetalle['ars_precio'] }}</td>
              <td>{{ itemDetalle['ars_stock'] }}</td>
              <td>{{ itemDetalle['rqd_cantidad_estimada'] }}</td>
              
            {% endif %}
            </tr>
            {% if itemDetalle['pedido_detalle'] != '' %}
            <tr id="tr{{ itemDetalle['rqd_id'] }}">
            	<td>&nbsp;</td>
            	<td colspan="9">
            		<table class="mdl-data-table mdl-js-data-table mdl-data-table-w100p-_ext">
            			<thead>
				            <tr>
				            	<th>&nbsp;</th>
				              <th class="mdl-data-table__cell--non-numeric">Pedido</th>
				              <th class="mdl-data-table__cell--non-numeric">Área</th>
				              <th class="mdl-data-table__cell--non-numeric">Tipo</th>
				              <th class="mdl-data-table__cell--non-numeric">Centro Costo</th>
				              <th class="mdl-data-table__cell--non-numeric">realizado</th>
				              <th>Requerido</th>
				              <th>&nbsp;</th>
				            </tr>
				          </thead>
				          <tbody>
				          {% for item in itemDetalle['pedido_detalle'] %}
				          	<tr>
					          	<td class="td-cnt-button-_ext">
				              	<button class="mdl-button mdl-js-button mdl-button--icon mdl-button--colored btnReConfigurarDescuentos" id="RR_btnMoreSub{{ item['rdp_id'] }}"><i class="material-icons">more_vert</i></button>
				              	<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="RR_btnMoreSub{{ item['rdp_id'] }}">												  
                      {% if item['pdd_es_nuevo'] == 1 %}
                        {% if item['pdd_dato_adicional'] == 1 %}
                          <li class="mdl-menu__item"><a class="RR_linkVerPedido" data-idpedido="{{ item['ped_id'] }}" data-idpedidodetalle="{{ item['pdd_id'] }}" data-idrequerimientodetallepedidodetalle="{{ item['rdp_id'] }}" href="#"><i class="material-icons">assignment</i><span>Ver Pedido</span></a></li>
                          <li class="mdl-menu__item"><a class="RR_linkVerDatosAdicionales" data-idpedidodetalle="{{ item['pdd_id'] }}" data-idrequerimientodetallepedidodetalle="{{ item['rdp_id'] }}" href="#"><i class="material-icons">archive</i><span>Ver Datos adicionales</span></a></li>
                          <li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a class="RR_linkAsignarCodigo" data-idpedidodetalle="{{ item['pdd_id'] }}" data-idrequerimientodetalle="{{ itemDetalle['rqd_id'] }}" data-idrequerimientodetallepedidodetalle="{{ item['rdp_id'] }}" href="#"><i class="material-icons">assignment_turned_in</i><span>Asignar código</span></a></li>
                        {% else %}
                          <li class="mdl-menu__item"><a class="RR_linkVerPedido" data-idpedido="{{ item['ped_id'] }}" data-idpedidodetalle="{{ item['pdd_id'] }}" data-idrequerimientodetallepedidodetalle="{{ item['rdp_id'] }}" href="#"><i class="material-icons">assignment</i><span>Ver Pedido</span></a></li>
                          <li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a class="RR_linkAsignarCodigo" data-idpedidodetalle="{{ item['pdd_id'] }}" data-idrequerimientodetalle="{{ itemDetalle['rqd_id'] }}" data-idrequerimientodetallepedidodetalle="{{ item['rdp_id'] }}" href="#"><i class="material-icons">assignment_turned_in</i><span>Asignar código</span></a></li>
                        {% endif %}
                      {% else %}
                          <li class="mdl-menu__item"><a class="RR_linkVerPedido" data-idpedido="{{ item['ped_id'] }}" data-idpedidodetalle="{{ item['pdd_id'] }}" data-idrequerimientodetallepedidodetalle="{{ item['rdp_id'] }}" href="#"><i class="material-icons">assignment</i><span>Ver Pedido</span></a></li>
                          <li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a class="RR_linkVerOtrosAlmacenes" data-idpedidodetalle="{{ item['pdd_id'] }}" data-idpedido="{{ item['ped_id'] }}" data-idrequerimientodetallepedidodetalle="{{ item['rdp_id'] }}" href="#"><i class="material-icons">assignment</i><span>Ver otros almacenes</span></a></li>
                      {% endif %}

                      {# 
                          <li class="mdl-menu__item"><a class="RR_linkVerPedido" data-idpedido="{{ item['ped_id'] }}"  data-idrequerimientodetallepedidodetalle="{{ item['rdp_id'] }}" href="#"><i class="material-icons">assignment</i><span>Ver Pedido</span></a></li>
                        {% if item['pdd_dato_adicional'] == 1 %}
                          <li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a class="RR_linkVerDatosAdicionales" data-idpedidodetalle="{{ item['pdd_id'] }}" data-idrequerimientodetallepedidodetalle="{{ item['rdp_id'] }}" href="#"><i class="material-icons">archive</i><span>Ver Datos adicionales</span></a></li>
                        {% else %}
                          <li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a class="RR_linkVerOtrosAlmacenes" data-idpedidodetalle="{{ item['pdd_id'] }}" data-idpedido="{{ item['ped_id'] }}" data-idrequerimientodetallepedidodetalle="{{ item['rdp_id'] }}" href="#"><i class="material-icons">assignment</i><span>Ver otros almacenes</span></a></li>
                        {% endif %}
                      #}

												  <li class="mdl-menu__item"><a class="RR_linkPosponerItem" data-idrequerimientodetallepedidodetalle="{{ item['rdp_id'] }}" href="#"><i class="material-icons">reply</i><span>Posponer item</span></a></li>
												</ul>
				              </td>
				          		<td class="mdl-data-table__cell--non-numeric">{{ item['ped_codigo'] }}</td>
				              <td class="mdl-data-table__cell--non-numeric">{{ item['ema_area'] }}</td>
				              <td class="mdl-data-table__cell--non-numeric">{{ item['ped_tipo_format'] }}</td>
				              <td class="mdl-data-table__cell--non-numeric">{{ item['ecc_codigo'] }} - {{ item['ecc_descripcion'] }}</td>
				              <td class="mdl-data-table__cell--non-numeric">{{ item['ped_fecha_registro_format'] }} a las {{ item['ped_hora_registro'] }}</td>
				              <td>{{ item['rdp_cantidad_requerimiento'] }}</td>
              				<td> &nbsp; </td>
				          	</tr>
				          {% endfor %}
				          </tbody>
            		</table>
            	</td>
            </tr>
            {% endif %}
          {% endfor %}
          </tbody>
    </table>
  </div>
</div>

<script type="text/javascript" charset="utf-8">
	var startPage = function() {
		$('.RR_btnCollapse').click(function(e){
			$('#tr'+$(this).data('iddetallerequerimiento')).toggle('slow');
			if($(this).children().html() == 'expand_more')
			{
				$(this).children().html('chevron_right');
			}
			else
			{
				$(this).children().html('expand_more');
			}
		});

		$('#RR_cntMainRequerimiento').perfectScrollbar();

    $('.RR_linkVerPedido').click(function(e){
      e.preventDefault();
      var _idPedido = $(this).data('idpedido');
      var _idPedidoDetalle = $(this).data('idpedidodetalle');
      //var _urlPedido = $(this).attr('href');
      var _urlPedido = '/requerimientos/wsg/procesos-listado-requerimientos/ver-pedido';

      $('#BP_DialogMainXlarge').load(_urlPedido, {idPedido: _idPedido, idPedidoDetalle: _idPedidoDetalle}, function(response, status, xhr){
        if(status == 'success')
        {
          UpdateMDL();
        }
      });
      AJS.dialog2("#BP_DialogMainXlarge").show();
    });

    $('.RR_linkVerOtrosAlmacenes').click(function(e){
      e.preventDefault();
      
      var _idPedidoDetalle = $(this).data('idpedidodetalle');

      MainDialog({
        tipo: 'prompt',
        titulo: 'Stock empresa / almacén',
        tipoContenido: 'ajax',
        idDialog: '#BP_DialogPromptXlarge',
        contenido:{
          url: '/requerimientos/wsg/procesos-listado-requerimientos/ver-otros-almacenes/',
          datos: {idPedidoDetalle: _idPedidoDetalle},
        },
        botones:{
          aceptar: {
            idAceptar: '#BP_btnDialogPromptXlargeActualizar',
            visible: false
          },
          cancelar: {
            idCancelar: '#BP_btnDialogPromptXlargeCancelar',
            texto: 'Cerrar'
          }
        }
      });
    });

    $('.RR_linkVerDatosAdicionales').click(function(e){
      e.preventDefault();
      
      var _idPedidoDetalle = $(this).data('idpedidodetalle');

      MainDialog({
        tipo: 'prompt',
        titulo: 'Ver datos adicionales',
        tipoContenido: 'ajax',
        idDialog: '#BP_DialogPromptMedium',
        contenido:{
          url: '/requerimientos/wsg/procesos-listado-requerimientos/ver-datos-adicionales/',
          datos: {idPedidoDetalle: _idPedidoDetalle},
        },
        botones:{
          aceptar: {
            idAceptar: '#BP_btnDialogPromptMediumActualizar',
            visible: false
          },
          cancelar: {
            idCancelar: '#BP_btnDialogPromptMediumCancelar',
            texto: 'Cerrar'
          }
        }
      });
    });

    $('.RR_linkAsignarCodigo').click(function(e){
      e.preventDefault();

      var _idPedidoDetalle = $(this).data('idpedidodetalle');
      var _idRequerimientoDetalle = $(this).data('idrequerimientodetalle');
      var _idRequerimientoDetallePedidoDetalle = $(this).data('idrequerimientodetallepedidodetalle');

      MainDialog({
        tipo: 'prompt',
        titulo: 'Asignar código nuevo',
        tipoContenido: 'ajax',
        idDialog: '#BP_DialogPromptMedium',
        contenido:{
          url: '/requerimientos/wsg/procesos-listado-requerimientos/asignar-codigo/',
          datos: {idPedidoDetalle: _idPedidoDetalle, idRequerimientoDetalle: _idRequerimientoDetalle, idRequerimientoDetallePedidoDetalle: _idRequerimientoDetallePedidoDetalle},
          frmAjx:{
            idFrm: '#AC_frmAsignarCodigo',
            success: function (data){
              var jsn = JSON.parse(data);

              if(jsn.status == 1)
              {
                if(jsn.error.AC_iptIdArticulo !== undefined && jsn.error.AC_iptIdArticulo != '')
                {
                    SetErrMDL('#AC_iptCodigo', false);
                }
              }
              else if(jsn.status == 2)
              {
                location.reload();
              }
            }
          },
          success: function(){
            UpdateMDL();

            $('#AC_btnBuscarCodigo').click(function(e){
              e.preventDefault();
              
              var _idPedidoDetalle = $('#AC_iptIdPedidoDetalle').val();
              var _codigoProducto = $('#AC_iptCodigo').val();

              $.ajax({
                type: 'POST',
                url: '/requerimientos/wsg/procesos-listado-requerimientos/obtener-producto-codigo',
                data: {idPedidoDetalle: _idPedidoDetalle, codigoProducto: _codigoProducto}
              })
              .done(function (data){
                var jsn = JSON.parse(data);

                if(jsn.status == 1)
                {
                  if(jsn.error.codigoProducto !== undefined && jsn.error.codigoProducto != '')
                  {
                    SetErrMDL('#AC_iptCodigo', false);
                  }
                }
                else if(jsn.status == 2)
                {
                  $('#AC_cntInfoProducto').html(jsn.data);
                }
              });
            });
          }
        },
        botones:{
          aceptar: {
            idAceptar: '#BP_btnDialogPromptMediumActualizar',
            texto: 'Asignar',
            visible: true
          },
          cancelar: {
            idCancelar: '#BP_btnDialogPromptMediumCancelar',
            texto: 'Cerrar'
          }
        }
      });
    });

		$('.RR_linkPosponerGrupo').click(function(e){
			e.preventDefault();
			var _idRequerimientoDetalle = $(this).data('idrequerimientodetalle');
			/*var _urlPost = 'requerimientos/wsg/procesos-listado-requerimientos/posponer-grupo/';
      var _dataPost = {idRequerimientoDetalle: _idRequerimientoDetalle};*/

			MainDialog({
        tipo: 'prompt',
        titulo: 'Posponer grupo de items',
        tipoContenido: 'ajax',
        idDialog: '#BP_DialogPromptMedium',
        contenido: {
          url: '/requerimientos/wsg/procesos-listado-requerimientos/posponer-grupo-items',
          datos: {idRequerimientoDetalle: _idRequerimientoDetalle},
          frmAjx:{
            idFrm: '#RR_frmPosponerGrupoItems',
            success: function (data){                
              if (data.status == 1){
                if(data.error.RR_iptMotivoPosponer !== undefined && data.error.RR_iptMotivoPosponer != '')
                {
                  SetErrMDL('#RR_iptMotivoPosponer', false);
                }
              }
              else if(data.status == 2)
              {
                location.reload();
              }
            }
          },
          success: function(){
            UpdateMDL();
            $('#RR_frmPosponerGrupoItems').unbind('submit');
            $('#RR_frmPosponerGrupoItems').submit(function(e){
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
      /*MainDialog({
        tipo: 'confirm',
        titulo: 'Advertencia!',
        contenido: 'Se van ha posponer el procesamiento del grupo de artículos. ¿Desea proceder con la acción?.',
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
                //ojo
              });
            }
          },
          cancelar: {
            idCancelar: '#BP_btnDialogCancelar'
          }
        }
      });*/
		});

		$('.RR_linkPosponerItem').click(function(e){
			e.preventDefault();
			var _idRequerimientoDetallePedidoDetalle = $(this).data('idrequerimientodetallepedidodetalle');
			/*var _urlPost = 'requerimientos/wsg/procesos-listado-requerimientos/posponer-item';
      var _dataPost = {idRequerimientoDetallePedidoDetalle: _idRequerimientoDetallePedidoDetalle};*/

      MainDialog({
        tipo: 'prompt',
        titulo: 'Posponer Item',
        tipoContenido: 'ajax',
        idDialog: '#BP_DialogPromptMedium',
        contenido: {
          url: '/requerimientos/wsg/procesos-listado-requerimientos/posponer-item',
          datos: {idRequerimientoDetallePedidoDetalle: _idRequerimientoDetallePedidoDetalle},
          frmAjx:{
            idFrm: '#RR_frmPosponerItem',
            success: function (data){                
              if (data.status == 1){
                if(data.error.RR_iptMotivoPosponer !== undefined && data.error.RR_iptMotivoPosponer != '')
                {
                  SetErrMDL('#RR_iptMotivoPosponer', false);
                }
              }
              else if(data.status == 2)
              {
                location.reload();
              }
            }
          },
          success: function(){
            UpdateMDL();
            $('#RR_frmPosponerItem').unbind('submit');
            $('#RR_frmPosponerItem').submit(function(e){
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
			/*MainDialog({
        tipo: 'confirm',
        titulo: 'Advertencia!',
        contenido: 'Se van ha posponer el procesamiento de este artículo. ¿Desea proceder con la acción?.',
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
                //ojo
                location.reload();
              });
            }
          },
          cancelar: {
            idCancelar: '#BP_btnDialogCancelar'
          }
        }
      });*/
		});

    $('#PD_btnDescargarExcel').click(function (e){
      e.preventDefault();
      var _linkDescargaXls = '/requerimientos/wsg/procesos-listado-requerimientos/descargar-excel-requerimientos/' + {{ rsRequerimiento['req_id'] }};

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