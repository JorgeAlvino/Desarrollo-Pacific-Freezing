<form class="mdl-grid" name="PS_frmProcesamientoServicio" id="PS_frmProcesamientoServicio" method="POST" action="/pedidos/wsg/procesos-listado-servicios/procesar-servicio">
	<input type="hidden" name="PS_iptIdServicio" value="{{idServicio}}" />
  <div class="mdl-cell mdl-cell--12-col">
    <table class="mdl-data-table mdl-js-data-table" width="100%">
    	<thead>
      	<tr>
          <th class="mdl-data-table__cell--non-numeric">Servicio</th>
          <th class="mdl-data-table__cell--non-numeric" >C. Costo</th>   
          <th class="mdl-data-table__cell--non-numeric" nowrap>&nbsp;</th>
          <th class="mdl-data-table__cell--non-numeric" nowrap>&nbsp;</th>
      	</tr>
      </thead>
      <tbody>
      {% for itemServicio in rsServicioDetalle %}
        <input name="PS_iptIdItem[]" value="{{ itemServicio['sed_id'] }}" type="hidden" />
        <tr>
          <td class="mdl-data-table__cell--non-numeric" width="40%">
            {{ itemServicio['sed_itm_nombre'] }}
          </td>

          <td class="mdl-data-table__cell--non-numeric" width = "25%">{{ itemServicio['ecc_codigo'] }} - {{ itemServicio['ecc_descripcion'] }}</td>
          
          <td class="mdl-data-table__cell--non-numeric" width="15%">
          	<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
	            <select class="mdl-textfield__input" name="PS_iptTipoMoneda{{itemServicio['sed_id']}}" id="PS_iptTipoMoneda{{itemServicio['sed_id']}}">
	              <option value="0">Seleccione...</option>
	            {% for rsMoneda in rsFctTiposMoneda %}
	              <option value="{{ rsMoneda['tim_id'] }}">{{ rsMoneda['tim_descripcion'] }}</option>
	            {% endfor %}
	            </select>
	            <label class="mdl-textfield__label" for="PS_iptTipoMoneda{{itemServicio['sed_id']}}">Moneda</label>
	            <span class="mdl-textfield__error">Seleccione</span>
	          </div>
          </td>

          <td class="mdl-data-table__cell--non-numeric" width="20%">
          	<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
		          <input class="mdl-textfield__input" name="PS_iptCosto{{itemServicio['sed_id']}}" id="PS_iptCosto{{itemServicio['sed_id']}}" type="text">
		          <label class="mdl-textfield__label" for="PS_iptCosto{{itemServicio['sed_id']}}">Costo</label>
		          <span class="mdl-textfield__error">Ingrese un costo</span>
		        </div>
          </td>
          {#
          <td class="mdl-data-table__cell--non-numeric" nowrap width="20%">
          	<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
		          <textarea class="mdl-textfield__input" name="PS_iptObservacion[{{itemServicio['sed_id']}}]" type="text" rows= "2"></textarea>
		          <label class="mdl-textfield__label" for="PS_iptObservacion[{{itemServicio['sed_id']}}]">Observación</label>
		          <span class="mdl-textfield__error">Ingrese una observación</span>
		        </div>
          </td>
          #}
        </tr>
      {% endfor %}
      </tbody>
    </table>
  </div>
</form>
