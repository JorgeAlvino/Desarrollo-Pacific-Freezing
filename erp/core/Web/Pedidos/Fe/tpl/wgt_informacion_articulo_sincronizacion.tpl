{% if status == 2 %}
	<table class="mdl-data-table mdl-data-table-w100p-_ext">
		<tr>
			<td class="mdl-data-table__cell--non-numeric" colspan="2">
				<strong><small>Código - artículo: </small></strong>
				<br/>
				{{rsArticulo[0]['codigo_nombre']}}
			</td>
		</tr>
		{% for rsItem in rsArticulo %}
			<tr>
				<td class="mdl-data-table__cell--non-numeric">{{ rsItem['empresa'] }} <br/><small>Stock disponible:</small><br/> {{ rsItem['almacen'] }}:</td>
				<td class="mdl-data-table__cell--non-numeric">{{ rsItem['disponible'] }}</td>
			</tr>
		{% endfor %}
	</table>
{% endif %}

<p class="{% if status == 1%}mdl-color-error-_ext{% endif %}">{{ msj_status }}</p>