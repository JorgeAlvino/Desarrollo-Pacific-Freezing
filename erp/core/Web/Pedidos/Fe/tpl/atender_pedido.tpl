<div class="mdl-grid">
  <div class="mdl-cell mdl-cell--12-col">  	
  	<h4>
  		Atencion de pedido N° {{ rsPedido['ped_codigo'] }}
  		<div class="mdl-float-right-_ext mdl-typography--text-right">
  			<span class="{{ rsPedido['ped_tipo_class'] }}">{{ rsPedido['ped_tipo_format'] }}</span>: <span>{{ rsPedido['ped_estado_format'] }}</span>
  		</div>
  	</h4>
  </div>
	<div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
	  <div class="mdl-grid">
	  	<div class="mdl-cell mdl-cell--6-col">
	      <small><strong>Desde:</strong></small>
	      <h5>{{ rsEmpresaOrigen['emp_nombre'] }}</h5>
	      <h6>{{ rsEmpresaOrganizacionOrigen['emo_organizacion'] }}</h6>
	      <!--<br />        
	      <div class"mdl-list">
	        <div class="mdl-list__item mdl-list__item--three-line">
	          <span class="mdl-list__item-primary-content">
	            <i class="material-icons mdl-list__item-avatar">person</i>
	            <span>{{ rsUsuarioPersona['prs_nombres'] }} {{ rsUsuarioPersona['prs_apellido_paterno'] }} {{ rsUsuarioPersona['prs_apellido_materno'] }}</span>
	            <span class="mdl-list__item-text-body">
	              Supervisor
	            </span>
	          </span>
	        </div>
	      </div>-->
	    </div>
	    <div class="mdl-cell mdl-cell--6-col">
	      <small><strong>Hacia:</strong></small>
	      <h5>{{ rsEmpresaDestino['emp_nombre'] }}</h5>
	      <h6>{{ rsEmpresaOrganizacionDestino['emo_organizacion'] }}</h6>
	    </div>
	    
	    <div class="mdl-cell mdl-cell--6-col">
	      <p><small><strong>Realizado el:</strong></small></p>
	      <p>{{ rsPedido['ped_fecha_registro_format'] }} a las {{ rsPedido['ped_hora_registro_format'] }}</p>
	    </div>

	    <div class="mdl-cell mdl-cell--6-col">
	      <p><small><strong>Motivo:</strong></small></p>
	      <p>{{ rsPedido['ped_motivo'] }}</p>
	    </div>

	    <div class="mdl-cell mdl-cell--12-col">
      <table class="mdl-data-table mdl-js-data-table" width="100%">
        <thead>
          <tr>
            <th class="mdl-data-table__cell--non-numeric">Códido</th>
            <th class="mdl-data-table__cell--non-numeric">Producto</th>
            <th class="mdl-data-table__cell--non-numeric">Centro Costo</th>
            <th>Cantidad</th>
            <th class="mdl-data-table__cell--non-numeric">U. Med.</th>
            <th class="mdl-data-table__cell--non-numeric">Descontar</th>
            <th>Cuota</th>
            <th class="mdl-data-table__cell--non-numeric">En stock</th>
            <th>Atender</th>
            <th>&nbsp;</th>
          </tr>
        </thead>
        <tbody>
        {% for itemDetalleAgrupado in rsPedidoDetalleAgrupado %}
          <tr>
            <td class="mdl-data-table__cell--non-numeric" colspan="10">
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
          <tr>
            <td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['articulo_codigo'] }}</td>
            <td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['articulo_nombre'] }}</td>
            <td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['det_cc_codigo'] }}</td>
            <td>{{ itemDetalle['det_cantidad'] }}</td>
            <td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['articulo_medida'] }}</td>
            <td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['det_descontar_format'] }}</td>
            <td>{{ itemDetalle['det_nro_cuota'] }}</td>
            <td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['articulo_disponible'] }}</td>
            <td class="mdl-data-table__cell--non-numeric">
            	<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label" style="width:80px;">
						    <input {% if itemDetalle['articulo_disponible'] == 0 %}disabled{% endif %} class="mdl-textfield__input" type="text" id="itemPedido{{ itemDetalle['det_id'] }}" value="{{ itemDetalle['det_atender'] }}">
						    <label class="mdl-textfield__label" for="itemPedido{{ itemDetalle['det_id'] }}">Atender</label>
						  </div>
            </td>
            <td class="mdl-data-table__cell--non-numeric">
            	<button {% if itemDetalle['articulo_disponible'] == 0 %}disabled{% endif %} type="button" id="" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">Atender</button>
            </td>
          </tr>
          {% endfor %}
        {% endfor %}
        </tbody>
      </table>
    </div>
	  </div>
	</div>
</div>


<script type="text/javascript" charset="utf-8">
	var startPage = function() {

	}
</script>