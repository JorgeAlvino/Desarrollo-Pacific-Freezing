{% if rsTiposPermisoSubmodulo != '' %}
<option value="0">Seleccione...</option>
{% for permiso in rsTiposPermisoSubmodulo %}
<option value="{{permiso['permiso_id']}}">
    {{permiso['permiso_nombre']}}
</option>
{% endfor %}
{% endif %}