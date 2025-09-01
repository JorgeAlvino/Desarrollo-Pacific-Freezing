{% if rsTiposDocumento != '' %}
	<option value="0">Seleccione...</option>
	{% for itemTipo in rsTiposDocumento %}
		<option value="{{itemTipo['tdo_id']}}" {% if itemTipo['tdo_id'] == idTipo %} selected="selected" {% endif %}>{{ itemTipo['tdo_nombre'] }}</option>
	{% endfor %}
{% endif %}