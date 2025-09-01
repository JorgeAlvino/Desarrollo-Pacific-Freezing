<option value="0">Seleccione...</option>
{% for empresaOrganizacion in rsEmpresaOrganizaciones %}
	<option value="{{ empresaOrganizacion['emo_id'] }}">{{ empresaOrganizacion['emo_organizacion'] }}</option>
{% endfor %}