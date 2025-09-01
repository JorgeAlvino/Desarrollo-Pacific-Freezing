{% if rsDcnTipoMotivo != '' %}
	<option value="0">Seleccione...</option>
	{% for itemTipo in rsDcnTipoMotivo %}
		<option value="{{ itemTipo['dtm_id'] }}">{{ itemTipo['dtm_descripcion'] }}</option>
	{% endfor %}
{% endif %}