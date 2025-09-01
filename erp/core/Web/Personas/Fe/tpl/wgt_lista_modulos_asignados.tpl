<table class="mdl-data-table mdl-data-table-w100p-_ext">
<tbody>
{%for rsModulo in rsPersonaPersonaModulos %}
<tr id="cntDependenciaModulo{{ rsModulo['ppm_id'] }}">
	<td class="mdl-data-table__cell--non-numeric">{{ rsModulo['mod_nombre'] }}</td>
	<td><a class="mdl-list__item-secondary-action AD_btnCancelarDependencia" href="#" data-iddependencia="{{ rsModulo['ppm_php_id'] }}" data-iddependenciamodulo="{{ rsModulo['ppm_id'] }}"><i class="material-icons">cancel</i></a></td>
</tr>
{%endfor %}
</tbody>
</table>