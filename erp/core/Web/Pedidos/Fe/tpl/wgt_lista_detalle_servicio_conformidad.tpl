<form class="mdl-grid" name="AS_frmConformidadServicio" id="AS_frmConformidadServicio" method="POST" action="/pedidos/wsg/procesos-listado-servicios/dar-conformidad-servicio">
	<input type="hidden" name="AS_iptIdServicio" value="{{idServicio}}" />
  <div class="mdl-cell mdl-cell--12-col">
    <table class="mdl-data-table mdl-js-data-table" width="100%">
    	<thead>
      	<tr>
          <th class="mdl-data-table__cell--non-numeric">Servicio</th>
          <th class="mdl-data-table__cell--non-numeric" >C. Costo</th>         
          <th class="mdl-data-table__cell--non-numeric" nowrap>&nbsp;</th>
      	</tr>
      </thead>
      <tbody>
      {% for itemServicio in rsServicioDetalle %}
        <input name="AS_iptIdItem[]" value="{{ itemServicio['sed_id'] }}" type="hidden" />
        <tr>
          <td class="mdl-data-table__cell--non-numeric">
            {{ itemServicio['sed_itm_nombre'] }}
          </td>
          <td class="mdl-data-table__cell--non-numeric">{{ itemServicio['ecc_codigo'] }} - {{ itemServicio['ecc_descripcion'] }}</td>
          <td class="mdl-data-table__cell--non-numeric" nowrap width="40%">
          	<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
		          <textarea class="mdl-textfield__input" name="AS_iptObservacion[{{itemServicio['sed_id']}}]" type="text" rows= "2"></textarea>
		          <label class="mdl-textfield__label" for="AS_iptObservacion[{{itemServicio['sed_id']}}]">Observación</label>
		          <span class="mdl-textfield__error">Ingrese una observación</span>
		        </div>
          </td>
        </tr>
      {% endfor %}
      </tbody>
    </table>
  </div>
</form>