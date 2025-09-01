{% if !verPedido %}
<div class="mdl-grid">
  <div class="mdl-cell mdl-cell--12-col mdl-cell--middle">
    <h4>El Pedido no puede ser mostrado, porque no corresponde a su empresa.</h4>
  </div> 
</div>  
<script type="text/javascript">
  var startPage = function(){}
</script>
{% else %}

<div class="ui small borderless stackable menu">
	<div class="item">
		<div class="ui small buttons">
			{% if prevPedido[0] %}
			<a class="ui icon labeled button mdl-button--raised mdl-button--colored" data-tooltip="{{ prevPedido[1] }}" data-position="bottom left" data-variation="small" href="#pedidos/ver-pedido/{{ prevPedido[0] }}">
				<i class="left chevron icon"></i>
				Anterior
			</a>
			{% endif %}
			<div class="or" data-text=" "></div>
			{% if nextPedido[0] %}
			<a class="ui  right labeled small icon button mdl-button--raised mdl-button--colored" data-tooltip="{{ nextPedido[1] }}" data-position="bottom left" data-variation="small" href="#pedidos/ver-pedido/{{ nextPedido[0] }}">
				<i class="right chevron icon"></i>
				Siguiente
			</a>
			{% endif %}
		</div>
	</div>
	<div class="center item">
		<div class="ui left icon input" style="display: none;">
			<input type="text" placeholder="{{ rsPedido['ped_codigo'] }}" >
			 <i class="search icon"></i>
		</div>
	</div>
	<div class="right item">
		<button class="ui labeled icon button mdl-button--raised mdl-button--colored" onclick="location.href = '/#pedidos/listado-pedido';">
			<i class="left chevron icon"></i>
			Volver
		</button>
	</div>
</div>

<div class="mdl-grid">
  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--6-col">
        <h4>Ficha de Pedido N°: {{ rsPedido['ped_codigo'] }} </h4>
      </div>
      <div class="mdl-cell mdl-cell--6-col">
        <h4 class="mdl-typography--text-right">
          <span class="{{ rsPedido['ped_tipo_class'] }}">{{ rsPedido['ped_tipo_format'] }}</span>: <span>{{ rsPedido['ped_estado_format'] }}</span>
        </h4>
      </div>

      <div class="mdl-cell mdl-cell--6-col">
        <small><strong>Desde:</strong></small>
        <h5>{{ rsEmpresaOrigen['emp_nombre'] }}</h5>
        {% if rsPedido['ped_equipo_emergencia'] == 1 %}
          <h6>{{ rsEmpresaAreaOrigen['ema_area'] }}</h6>            
        {% else %}            
          {% if rsPedido['ped_tipo_asignacion'] == 2 %}
            <h6>{{ rsEmpresaAreaOrigen['ema_area'] }}</h6>
          {% endif %}
        {% endif %}
        
        <br />
        <small><strong>Hecho por:</strong></small>
        <div class="mdl-list">
          <div class="mdl-list__item mdl-list__item--three-line">
            <span class="mdl-list__item-primary-content">
            {% if rsUsuarioPersona['prs_foto_perfil'] == 1 %}
            	<i class="material-icons mdl-list__item-avatar" style="background: url(/svc/img/x40/fotoperfil_foto-{{ rsUsuarioPersona['prs_id'] }}.png) center center;"></i>
            {% else %}
              <i class="material-icons mdl-list__item-avatar">person</i>
            {% endif %}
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
        <div class="mdl-list">
        {%if rsPedido['ped_estado'] >= 2 %}
        {%for personaSub in rsPersonasSup %}
          <div class="mdl-list">
            <div class="mdl-list__item mdl-list__item--three-line">
              <span class="mdl-list__item-primary-content">
                {% if personaSub['prs_foto_perfil'] == 1 %}
		            	<i class="material-icons mdl-list__item-avatar" style="background: url(/svc/img/x40/fotoperfil_foto-{{ personaSub['prs_id'] }}.png) center center;"></i>
		            {% else %}
		              <i class="material-icons mdl-list__item-avatar">person</i>
		            {% endif %}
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
        <p>{{ rsPedido['ped_motivo']|nl2br }}</p>
      {% endif %}
      {% if rsPedido['ped_comentario'] != '' %}
        <p><small><strong>Comentario:</strong></small></p>
        <p>{{ rsPedido['ped_comentario']|nl2br }}</p>
      {% endif %}
      </div>

      {% if rsPedido['ped_prs_id_supervisor'] != 0 %}
      <div class="mdl-cell mdl-cell--6-col">
        <small><strong>Supervisor encargado:</strong></small>
        <div class"mdl-list">
          <div class="mdl-list__item mdl-list__item--three-line">
            <span class="mdl-list__item-primary-content">
            {% if rsPersonaEncargado['prs_foto_perfil'] == 1 %}
            	<i class="material-icons mdl-list__item-avatar" style="background: url(/svc/img/x40/fotoperfil_foto-{{ rsPersonaEncargado['prs_id'] }}.png) center center;"></i>
            {% else %}
              <i class="material-icons mdl-list__item-avatar">person</i>
            {% endif %}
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
            <th class="mdl-data-table__cell--non-numeric"></th>
            <th class="mdl-data-table__cell--non-numeric">Código</th>
            <th class="mdl-data-table__cell--non-numeric">Producto</th>
            <th class="mdl-data-table__cell--non-numeric">U.Medida</th>
            <th class="mdl-data-table__cell--non-numeric">C.Costo</th>
            <th class="mdl-data-table__cell--non-numeric">Solicitado</th>
            {#<th class="mdl-data-table__cell--non-numeric">Descontar</th>
            <th>Cuota</th>#}
            <th class="mdl-data-table__cell--non-numeric">Atentido</th>
            <th class="mdl-data-table__cell--non-numeric">Stock</th>
            <th class="mdl-data-table__cell--non-numeric">Reposición</th>
            <th class="mdl-data-table__cell--non-numeric">Para</th>
          </tr>
          </thead>
          <tbody>
          {% for itemDetalleAgrupado in rsPedidoDetalleAgrupado %}
            <tr>
              <td class="mdl-data-table__cell--non-numeric" colspan="8">
                <div class="mdl-list mdl-list--grid-_ext">
                  <div class="mdl-list__item">
                    <span class="mdl-list__item-primary-content">
                    {% if itemDetalleAgrupado['foto_colaborador'] != '' %}
                    	<i class="material-icons mdl-list__item-avatar" style="background: url(/svc/img/x40/fotoperfil_foto-{{ itemDetalleAgrupado['id_colaborador'] }}.png) center center;"></i>
                    {% else %}
                      <i class="material-icons mdl-list__item-avatar">person</i>
                    {% endif %}
                      <span>{{ itemDetalleAgrupado['colaborador'] }}</span>
                    </span>
                  </div>
                </div>
              </td>
            </tr>
            {% for itemDetalle in itemDetalleAgrupado['pedidos'] %}
            	{% if itemDetalle['det_format_nuevo'] != '' %}
            		<tr>
            			<td></td>
            			<td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['det_format_nuevo']['articulo_codigo'] }}</td>
            			<td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['det_format_nuevo']['articulo_nombre'] }} <br /> <i>{{ itemDetalle['articulo_nombre'] }}</i>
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
            			<td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['det_format_nuevo']['det_cantidad'] }}</td>
            			{#<td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['det_descontar_format'] }}</td>
            			<td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['det_format_nuevo']['det_nro_cuota'] }}</td>#}
            			<td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['det_format_nuevo']['det_atendido'] }}</td>
            			<td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['det_format_nuevo']['articulo_disponible'] }}</td>
            			<td class="mdl-data-table__cell--non-numeric">{% if itemDetalle['det_es_reposicion'] == 1 %} SI{% else %}{% endif %}</td>
            			<td class="mdl-data-table__cell--non-numeric">{% if itemDetalle['det_tipo_item'] != '' %}  {% if itemDetalle['det_tipo_item'] == 1 %} Consumo {% else %} Compra {% endif %} {% else %} --- {% endif %}</td>
            		</tr>
            	{%else %}
            		<tr>
            			 
            			<td class="td-cnt-button-_ext">
            				{% if itemDetalle['articulo_codigo'] == '---' %} 
            				<button class="mdl-button mdl-js-button mdl-button--icon mdl-button--colored RR_linkAsignarCodigo" id="asi{{itemDetalle['det_id']}}" data-idpedidodetalle="{{itemDetalle['det_id']}}"><i class="material-icons">assignment</i></button>
            				<div class="mdl-tooltip" for="asi{{itemDetalle['det_id']}}">
                			Asignar Codigo	
                			</div>
                			{% endif %}
            			</td>
            			<td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['articulo_codigo'] }}</td>
            			<td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['articulo_nombre'] }}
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
            			<td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['det_cantidad'] }}</td>
            			{#<td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['det_descontar_format'] }}</td>
            			<td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['det_nro_cuota'] }}</td>#}
            			<td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['det_atendido'] }}</td>
            			<td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['articulo_disponible'] }}</td>
            			<td class="mdl-data-table__cell--non-numeric">{% if itemDetalle['det_es_reposicion'] == 1 %} SI{% else %}{% endif %}</td>
            			<td class="mdl-data-table__cell--non-numeric">{% if itemDetalle['det_tipo_item'] != '' %}  {% if itemDetalle['det_tipo_item'] == 1 %} Consumo {% else %} Compra {% endif %} {% else %} --- {% endif %}</td>
            		</tr>
				{% endif %}
			{% endfor %}
		{% endfor %}
		</tbody>
	</table>
</div>


      <div class="mdl-cell mdl-cell--12-col">
    {% if rsPedido['ped_estado'] == 0 %}
      {% if rsPedido['ped_es_creador'] == 1 %}
        <button id="VP_btnEditarPedido" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"><i class="material-icons">mode_edit</i> Editar pedido</button>
        <button id="VP_btnEnAprobacionPedido" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"><i class="material-icons">assignment_turned_in</i> Ingresar</button>
        <button id="VP_btnEliminarPedido" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect"><i class="material-icons">delete</i> Eliminar</button>
      {% elseif rsPedido['ped_es_supervisor'] == 1 %}        
        <button id="VP_btnEditarPedido" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"><i class="material-icons">mode_edit</i> Editar pedido</button>
        <!--<button id="VP_btnAprobarPedido" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"><i class="material-icons">assignment_turned_in</i> Aprobar</button>-->
        <button id="VP_btnEliminarPedido" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect"><i class="material-icons">delete</i> Eliminar</button>
      {% endif %}
    {% elseif rsPedido['ped_estado'] == 1 %}
      {% if rsPedido['ped_es_creador'] == 1 %}
        <button id="VP_btnEditarPedido" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"><i class="material-icons">mode_edit</i> Editar pedido</button>
        {% if rsPedido['ped_es_supervisor'] == 1 %}
        <button id="VP_btnAprobarPedido" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"><i class="material-icons">assignment_turned_in</i> Aprobar</button>
        {% endif %}
        <button id="VP_btnEliminarPedido" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect"><i class="material-icons">delete</i> Eliminar</button>
      {% else %}
        {% if rsPedido['ped_es_supervisor'] == 1 %}        
        <button id="VP_btnEditarPedido" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"><i class="material-icons">mode_edit</i> Editar pedido</button>
        <button id="VP_btnAprobarPedido" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"><i class="material-icons">assignment_turned_in</i> Aprobar</button>
        <button id="VP_btnEliminarPedido" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect"><i class="material-icons">delete</i> Eliminar</button>
        {% endif %}
      {% endif %}
    {% elseif rsPedido['ped_estado'] == 2 %}
      {% if rsPedido['ped_es_creador'] == 1 %}
      	{#
      	<button id="VP_btnEditarPedido" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"><i class="material-icons">mode_edit</i> Editar pedido</button>
      	#}
        
        {% if rsPedido['ped_equipo_emergencia'] == 1 %}
        <button id="VP_btnImprimirCargoPedido" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"><i class="material-icons">print</i> Imprimir</button>
        <input type="hidden" name="AP_iptIdPedidoAtencion" id="AP_iptIdPedidoAtencion" value="">
        <input type="hidden" name="AP_iptlinkPdf" id="AP_iptlinkPdf" value="">
        {% endif %}
        {% if rsPedido['ped_es_supervisor'] == 1 %}
        {#
        <button id="VP_btnEliminarPedido" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect"><i class="material-icons">delete</i> Eliminar</button>
        #}
        {% endif %}
      {%else%}
        {% if rsPedido['ped_es_supervisor'] == 1 %}
        {#
        	<button id="VP_btnEditarPedido" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"><i class="material-icons">mode_edit</i> Editar pedido</button>
        	<button id="VP_btnEliminarPedido" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect"><i class="material-icons">delete</i> Eliminar</button>
        #}        
        {% endif %}
      {% endif %}
    {% elseif rsPedido['ped_estado'] >= 3  %}
      {% if rsPedido['ped_es_creador'] == 1 %}
        {% if rsPedido['ped_equipo_emergencia'] == 1 %}
        <button id="VP_btnImprimirCargoPedido" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"><i class="material-icons">print</i> Imprimir</button>
        <input type="hidden" name="AP_iptIdPedidoAtencion" id="AP_iptIdPedidoAtencion" value="">
        <input type="hidden" name="AP_iptlinkPdf" id="AP_iptlinkPdf" value="">
        {% endif %}
      {% endif %}
    {% endif %}
      </div>
    </div>
  </div>

</div>
<input type="hidden" name="AP_idPedido" id="AP_idPedido" value="{{rsPedido['ped_id']}}" />

<script type="text/javascript">
  var _idPedido = {{ rsPedido['ped_id']}};
  var startPage = function(){
    $('#VP_btnEditarPedido').click(function(e){
      e.preventDefault();
      location.href = '/#pedidos/modificar-orden-atencion/' + _idPedido;
    });

    $('#VP_btnEliminarPedido').click(function(e){
        e.preventDefault();
        _urlPost = '/pedidos/wsg/procesos-listado-pedido/eliminar-pedido';        
        _dataPost = {idPedido: _idPedido};        
        MainDialog({
          tipo: 'confirm',
          titulo: 'Advertencia!',
          contenido: '¿Desea eliminar el Pedido junto a los artículos que estan en petición?.',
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
                  location.reload();
                });
              }
            },
            cancelar: {
              idCancelar: '#BP_btnDialogCancelar'
            }
          }
        });
    });
      
    $('#VP_btnEnAprobacionPedido').click(function(e){
        e.preventDefault();
        _urlPost = '/pedidos/wsg/procesos-listado-pedido/en-aprobacion-pedido';
        _dataPost = {idPedido: _idPedido};
        MainDialog({
          tipo: 'confirm',
          titulo: 'Precaución!',
          contenido: 'Esta por autorizar el pedido. ¿Desea continuar?',
          idDialog: '#BP_DialogConfirm',
          botones:{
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
                  location.reload();
                });
              }
            },
            cancelar: {
              idCancelar: '#BP_btnDialogCancelar'
            }
          }
        });
    });
      
    $('#VP_btnAprobarPedido').click(function(e){
        e.preventDefault();
        _urlPost = '/pedidos/wsg/procesos-listado-pedido/aprobar-pedido';
        _dataPost = {idPedido: _idPedido};
        MainDialog({
          tipo: 'confirm',
          titulo: 'Precaución!',
          contenido: 'Esta por autorizar el pedido. ¿Desea continuar?',
          idDialog: '#BP_DialogConfirm',
          botones:{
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
                  location.reload();                     
                });
              }
            },
            cancelar: {
              idCancelar: '#BP_btnDialogCancelar'
            }
          }
        });
    });

    $('#VP_btnImprimirCargoPedido').click(function (e){
        e.preventDefault();
        var _idPedido = $('#AP_idPedido').val();
        $.ajax({
          method: 'POST',
          url: '/pedidos/ws/impresion-cargo-pedido',
          data: {idPedido: _idPedido}
        })
        .done(function(rsp){
          console.log(rsp.status);
          if(rsp.status == 2)
         {
            if(rsp.datos['file'] !== undefined && rsp.datos['file'] != '')
            {
              //$('#AP_btnImprimirAtencionPedido').prop('href', '/svc/get-file/file-orden_atencion-' + rsp.datos['file'] + '//inline');
              $('#AP_iptlinkPdf').val('/svc/get-file/file-cargo_pedido-' + rsp.datos['file'] + '//inline');                        
              $('#AP_iptIdPedidoAtencion').val(rsp.datos);

              var _linkDescargaPdf = $('#AP_iptlinkPdf').val();

              if(_linkDescargaPdf !== undefined || _linkDescargaPdf != '')
              {
                newWindow = window.open(_linkDescargaPdf, '_blank');

                if (newWindow == null || typeof(newWindow)=='undefined') {  
                  MainDialog({
                    tipo: 'alert',
                    titulo: 'Advertencia!',
                    contenido: 'Al parecer su navegador tiene bloqueado las ventanas emergentes.<br/><br/> Pruebe abriendo el siguiente link para la impresión: <a href="'+_linkDescargaPdf+'" target="_blank">Link de impresión</a>',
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
            }
            else
            {
              alert('ocurrio algo');
            }
          }
        });          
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
    
    
    $('.RR_linkAsignarCodigo').click(function(e){
      e.preventDefault();

      var _idPedidoDetalle = $(this).data('idpedidodetalle');
      
      console.log(_idPedidoDetalle);
      
      var _datos = '';
    		$.ajax({
    			method: 'POST',
    			url: '/pedidos/wsg/procesos-listado-pedido/asignar-codigo-pedido',
    			data: { idpedido: _idPedidoDetalle}
    		}).done(function(jsn) { 
    			
    			
    			if(jsn.status == 2){
    				
    				MainDialog({
			        tipo: 'prompt',
			        titulo: 'Asignar código nuevo',
			        tipoContenido: 'ajax',
			        idDialog: '#BP_DialogPromptMedium',
			        contenido:{
			          url: '/requerimientos/wsg/procesos-listado-requerimientos/asignar-codigo/',
			          datos: {idPedidoDetalle: jsn.data.rdp_pdd_id, idRequerimientoDetalle: jsn.data.rdp_rqd_id, idRequerimientoDetallePedidoDetalle: jsn.data.rdp_id},
			          frmAjx:{
			            idFrm: '#AC_frmAsignarCodigo',
				            success: function (data){
				              var jsn = JSON.parse(data);
				              
				              console.log(data);
				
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
    				
    			}
    			
    			if(jsn.status == 1){
    				alert('Aun no esta registrado el requerimiento del pedido.');
    			}
    			 
    			
    			
    		});

     
    });
    
    
  }
  </script>
{% endif %}