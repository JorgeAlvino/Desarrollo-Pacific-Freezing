{% if rsFormaPago != '' %}
	<option value="0">Seleccione...</option>
	{% for itemForma in rsFormaPago %}
		<option value="{{itemForma['dfp_id']}}" {% if itemForma['dfp_id'] == idTipo %} selected="selected" {% endif %}>{{ itemForma['dfp_nombre'] }}</option>
	{% endfor %}
{% endif %}