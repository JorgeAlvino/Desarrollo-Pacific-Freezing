<option value="0">Seleccione...</option>
{% for empresaOrganizacion in rsEmpresaOrganizaciones %}
	<option value="{{ empresaOrganizacion['id'] }}">{{ empresaOrganizacion['nombre'] }}</option>
{% endfor %}