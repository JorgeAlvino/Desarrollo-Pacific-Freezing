<header class="aui-dialog2-header">
  <h4 class="aui-dialog2-header-main">
    Ficha de Pedido N°: {{ rsPedido['ped_codigo'] }} 
    <div class="mdl-float-right-_ext mdl-typography--text-right">
      <span class="{{ rsPedido['ped_tipo_class'] }}">{{ rsPedido['ped_tipo_format'] }}</span>: <span>{{ rsPedido['ped_estado_format'] }}</span>
    </div>
  </h4>
</header>

<div class="aui-dialog2-content mdl-grid" id="LP_dialogContentPedidoDetallado">

    <div class="mdl-cell mdl-cell--6-col">
      <small><strong>Desde:</strong></small>
      <h5>{{ rsEmpresaOrigen['emp_nombre'] }}</h5>
      <h6>{{ rsEmpresaAreaOrigen['ema_area'] }}</h6>
      <br />
      <small><strong>Hecho por:</strong></small>
      <div class"mdl-list">
        <div class="mdl-list__item mdl-list__item--three-line">
          <span class="mdl-list__item-primary-content">
            <i class="material-icons mdl-list__item-avatar">person</i>
            <span>{{ rsUsuarioPersona['prs_nombres'] }} {{ rsUsuarioPersona['prs_apellido_paterno'] }} {{ rsUsuarioPersona['prs_apellido_materno'] }}</span>
            <span class="mdl-list__item-text-body">
              {{rsUsuarioPersona['ema_area']}} - {{rsUsuarioPersona['emc_cargo']}}
            </span>
          </span>
        </div>
      </div>      
    </div>
    <div class="mdl-cell mdl-cell--6-col">
      <small><strong>Hacia:</strong></small>
      <h5>{{ rsEmpresaDestino['emp_nombre'] }}</h5>
      <h6>{{ rsEmpresaOrganizacionDestino['emo_organizacion'] }}</h6>
      <br />
      <small><strong>Aprobado por:</strong></small>
      <div class"mdl-list">
      {%if rsPedido['ped_estado'] >= 2 %}
      {%for personaSub in rsPersonasSup %}
        <div class"mdl-list">
          <div class="mdl-list__item mdl-list__item--three-line">
            <span class="mdl-list__item-primary-content">
              <i class="material-icons mdl-list__item-avatar">person</i>
              <span>{{ personaSub['prs_nombres'] }} {{ personaSub['prs_apellido_paterno'] }} {{ personaSub['prs_apellido_materno'] }}</span>
              <span class="mdl-list__item-text-body">
                {{personaSub['ema_area']}} - {{personaSub['emc_cargo']}}
                <br/>
                <small><strong>Aprobado el:</strong></small>
                {{personaSub['aprobacion_fecha_format']}} {{personaSub['aprobacion_hora_format']}}
              </span>
            </span>
          </div>
        </div>  
      {%endfor%}
      {%endif%}
      </div>
    </div>
    
    <div class="mdl-cell mdl-cell--6-col">
      <p><small><strong>Realizado el:</strong></small></p>
      <p>{{ rsPedido['ped_fecha_registro_format'] }} a las {{ rsPedido['ped_hora_registro_format'] }}</p>
    {% if rsPedido['ped_pds_id'] > 0 %}
      <br />
      <p><small><strong>Semana de entrega del pedido</strong></small></p>
      <p>Semana N°: {{ rsPeriodoSemana['pds_numero'] }} (De {{ rsPeriodoSemana['pds_fecha_inicio_format'] }} al {{ rsPeriodoSemana['pds_fecha_fin_format'] }})</p>
    {% endif %}
    </div>

    <div class="mdl-cell mdl-cell--6-col">
    {% if rsPedido['ped_motivo'] != '' %}
      <p><small><strong>Motivo:</strong></small></p>
      <p>{{ rsPedido['ped_motivo'] }}</p>
    {% endif %}
    {% if rsPedido['ped_comentario'] != '' %}
      <p><small><strong>Comentario:</strong></small></p>
      <p>{{ rsPedido['ped_comentario'] }}</p>
    {% endif %}
    </div>

    {% if rsPedido['ped_prs_id_supervisor'] != 0 %}
    <div class="mdl-cell mdl-cell--6-col">
      <small><strong>Supervisor encargado:</strong></small>
      <div class"mdl-list">
        <div class="mdl-list__item mdl-list__item--three-line">
          <span class="mdl-list__item-primary-content">
            <i class="material-icons mdl-list__item-avatar">person</i>
            <span>{{ rsPersonaEncargado['prs_apellido_paterno'] }} {{ rsPersonaEncargado['prs_apellido_materno'] }} {{ rsPersonaEncargado['prs_nombres'] }}</span>
            <span class="mdl-list__item-text-body">
              {{rsPersonaEncargado['ema_area']}} - {{rsPersonaEncargado['emc_cargo']}}
            </span>
          </span>
        </div>
      </div>      
    </div>
    {% endif %}

    {% if rsPedido['ped_equipo_emergencia'] == 1 %}      
    <div class="mdl-cell mdl-cell--6-col mdl-cell--middle">
      <h5>El pedido contiene equipos de protección o emergencia</h5>
    </div>
    {% endif %}

    <div class="mdl-cell mdl-cell--12-col">
      <table class="mdl-data-table mdl-js-data-table" width="100%">
        <thead>
          <tr>
            <th class="mdl-data-table__cell--non-numeric">Código</th>
            <th class="mdl-data-table__cell--non-numeric">Producto</th>
            <th class="mdl-data-table__cell--non-numeric">U.Medida</th>
            <th class="mdl-data-table__cell--non-numeric">C.Costo</th>
            <th class="mdl-data-table__cell--non-numeric">Solicitado</th>
            {#<th class="mdl-data-table__cell--non-numeric">Descontar</th>
            <th>Cuota</th>#}
            <th class="mdl-data-table__cell--non-numeric">Atentido</th>
            <th class="mdl-data-table__cell--non-numeric">Stock</th>
          </tr>
        </thead>
        <tbody>
        {% for itemDetalleAgrupado in rsPedidoDetalleAgrupado %}
          <tr>
            <td class="mdl-data-table__cell--non-numeric" colspan="7">
              <div class="mdl-list mdl-list--grid-_ext">
                <div class="mdl-list__item">
                  <span class="mdl-list__item-primary-content">
                    <i class="material-icons mdl-list__item-avatar">person</i>
                    <span>{{ itemDetalleAgrupado['colaborador'] }}</span>
                  </span>
                </div>
              </div>
            </td>
          </tr>
          {% for itemDetalle in itemDetalleAgrupado['pedidos'] %}
          {% if idPedioDetalle == itemDetalle['det_id'] %}
          <tr class="tr-highlight-_ext">
          {%else%}
          <tr>
          {% endif %}
          {% if itemDetalle['det_format_nuevo'] != '' %}
            <td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['det_format_nuevo']['articulo_codigo'] }}</td>
            <td class="mdl-data-table__cell--non-numeric">
              {{ itemDetalle['det_format_nuevo']['articulo_nombre'] }}<br /><i>{{ itemDetalle['articulo_nombre'] }}</i>
              {% if itemDetalle['det_comentario'] != '' %}
              <div id="tt{{itemDetalle['det_id']}}" class="icon material-icons">textsms</div>
              <div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="tt{{itemDetalle['det_id']}}">
                {{ itemDetalle['det_comentario'] }}
              </div>
              {% endif %}
              {% if itemDetalle['det_dato_adicional'] %}                  
                <div class="icon material-icons mdl-button--flat-_ext VP_btnVerDatosAdicionales" data-idpedidodetalle="{{itemDetalle['det_id']}}">archive</div>
              {% endif %}
            </td>
            <td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['det_format_nuevo']['articulo_medida'] }}</td>
            <td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['det_format_nuevo']['det_cc_codigo'] }}</td>
            <td>{{ itemDetalle['det_format_nuevo']['det_cantidad'] }}</td>
            {#<td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['det_descontar_format'] }}</td>
            <td>{{ itemDetalle['det_nro_cuota'] }}</td>#}
            <td>{{ itemDetalle['det_format_nuevo']['det_atendido'] }}</td>
            <td>{{ itemDetalle['det_format_nuevo']['articulo_disponible'] }}</td>
          {% else %}
            <td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['articulo_codigo'] }}</td>
            <td class="mdl-data-table__cell--non-numeric">
              {{ itemDetalle['articulo_nombre'] }}
              {% if itemDetalle['det_comentario'] != '' %}
              <div id="tt{{itemDetalle['det_id']}}" class="icon material-icons">textsms</div>
              <div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="tt{{itemDetalle['det_id']}}">
                {{ itemDetalle['det_comentario'] }}
              </div>
              {% endif %}
              {% if itemDetalle['det_dato_adicional'] %}                  
                <div class="icon material-icons mdl-button--flat-_ext VP_btnVerDatosAdicionales" data-idpedidodetalle="{{itemDetalle['det_id']}}">archive</div>
              {% endif %}
            </td>
            <td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['articulo_medida'] }}</td>
            <td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['det_cc_codigo'] }}</td>
            <td>{{ itemDetalle['det_cantidad'] }}</td>
            {#<td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['det_descontar_format'] }}</td>
            <td>{{ itemDetalle['det_nro_cuota'] }}</td>#}
            <td>{{ itemDetalle['det_atendido'] }}</td>
            <td>{{ itemDetalle['articulo_disponible'] }}</td>
          {% endif %}
          </tr>
          {% endfor %}
        {% endfor %}
        </tbody>
      </table>
    </div>
</div>

<footer class="aui-dialog2-footer">
  <div class="aui-dialog2-footer-actions">
    {% if rsPedido['ped_estado'] == 1 %}
    {# <button class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"><i class="material-icons">print</i> Imprimir</button> #}
    {% endif %}
    <button type="button" id="LP_btnCerrarDialogPedidoDetallado" class="mdl-button mdl-js-button mdl-js-ripple-effect">Cerrar</button>
  </div>
</footer>
<script type="text/javascript">
	$(document).ready(function(){

      $('#LP_btnCerrarDialogPedidoDetallado').click(function(e){
        e.preventDefault();
           
        AJS.dialog2("#BP_DialogMainXlarge").hide();
            
      });

      $('.VP_btnVerDatosAdicionales').click(function(e){
      e.preventDefault();
      
      var _idPedidoDetalle = $(this).data('idpedidodetalle');

      MainDialog({
        tipo: 'prompt',
        titulo: 'Ver datos adicionales',
        tipoContenido: 'ajax',
        idDialog: '#BP_DialogPromptMedium',
        contenido:{
          url: '/pedidos/wsg/procesos-listado-pedido/ver-datos-adicionales/',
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
		});
  </script>