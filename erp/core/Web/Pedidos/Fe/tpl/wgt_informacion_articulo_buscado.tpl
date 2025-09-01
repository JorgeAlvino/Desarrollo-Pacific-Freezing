<table class="mdl-data-table mdl-data-table-w100p-_ext">
	<tr>
		<th class="mdl-data-table__cell--non-numeric">Empresa / Almacén</td>
		<!--<th class="mdl-data-table__cell--numeric">Stock</td>-->
		<th class="mdl-data-table__cell--numeric">Precio venta</td>
	</tr>
	{% for rsItem in rsArticulo %}
	<tr>
		<td class="mdl-data-table__cell--non-numeric">
			<b>{{ rsItem['codigo_nombre'] }}</b>
			<br />
			{{ rsItem['empresa'] }} / <small>{{ rsItem['almacen'] }}</small>
		</td>
		<!--<td class="mdl-data-table__cell--numeric">{{ rsItem['disponible'] }}</td>-->
		<td class="mdl-data-table__cell--numeric">
			<input type="hidden" name="LA_iptIdArticuloStock[]" value="{{ rsItem['id_stock'] }}">
      <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label" style="width:80px;">
		    <input class="mdl-textfield__input" name="LA_iptArticuloPrecioVenta{{ rsItem['id_stock'] }}" id="LA_iptArticuloPrecioVenta{{ rsItem['id_stock'] }}" type="text" value="{{ rsItem['precio'] }}">
		    <label class="mdl-textfield__label" for="LA_iptArticuloPrecioVenta{{ rsItem['id_stock'] }}">Precio venta</label>
		    <span class="mdl-textfield__error">Ingrese el código</span>
		  </div>
			
		</td>
	</tr>
	{% endfor %}
</table>

<p class="{% if status == 1%}mdl-color-error-_ext{% endif %}">{{ msj_status }}</p>