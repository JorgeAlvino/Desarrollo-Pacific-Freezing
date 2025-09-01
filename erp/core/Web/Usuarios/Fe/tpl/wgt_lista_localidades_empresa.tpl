{% if rsLocalidades != '' %}
<option value="0">Seleccione...</option>
{% for localidad in rsLocalidades %}
<option value="{{localidad['loc_id']}}">
    {{localidad['loc_nombre']}}
</option>
{% endfor %}
{% endif %}