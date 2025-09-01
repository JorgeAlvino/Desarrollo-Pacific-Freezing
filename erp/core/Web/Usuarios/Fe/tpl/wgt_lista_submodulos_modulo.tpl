{% if rsSubmodulos != '' %}
<option value="0">Seleccione...</option>
{% for submodulo in rsSubmodulos %}
<option value="{{submodulo['mod_id']}}">
    {{submodulo['mod_nombre']}}
</option>
{% endfor %}
{% endif %}