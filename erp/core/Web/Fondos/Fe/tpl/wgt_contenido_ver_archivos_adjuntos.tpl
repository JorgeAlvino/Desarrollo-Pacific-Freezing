<table class="mdl-data-table mdl-js-data-table" width="100%">
	<tbody>	
		{%for archivo in rsFondoRendicionArchivo %}
		<tr>
			<td class="mdl-data-table__cell--non-numeric">
				<small>
						{{ archivo['tia_nombre'] }}: <strong>{{ archivo['rar_codigo'] }}</strong>
						{% if  archivo['rar_observacion'] != '' %}
						<div id="tt{{ archivo['rar_id'] }}" class="icon material-icons">sms</div>
						<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="tt{{ archivo['rar_id'] }}">{{ archivo['rar_observacion'] }}</div>
						{% endif %}
				</small>
			</td>
			<td class="mdl-data-table__cell--non-numeric"><small>{{ archivo['rar_nombre'] }}.{{ archivo['rar_extension'] }}</small></td>
			<td>
				{#<a class="mdl-button mdl-js-button mdl-button--icon" href="/svc/get-file/rendiciones-{{ rsFondoRendicion['fre_emp_id'] }}-adjunto-archivo_{{ archivo['rar_id'] }}.{{ archivo['rar_extension'] }}" data-nombrearchivo="{{ archivo['file'] }}" target="_blank">#}
				<a class="mdl-button mdl-js-button mdl-button--icon" href="/svc/get-file/rendiciones-{{rsFondoRendicion['fre_emp_id']}}-adjunto-archivo_{{ archivo['rar_id'] }}.{{ archivo['rar_extension'] }}" target="_blank">
					<i class="material-icons">get_app</i>
				</a>
				<a class="mdl-button mdl-js-button mdl-button--icon VA_btnVerArchivo" data-idarchivo="{{ archivo['rar_id'] }}">
					<i class="material-icons">remove_red_eye</i>
				</a>
				{#<a class="mdl-button mdl-js-button mdl-button--icon MR_btnBorrarArchivo" data-idarchivo="{{ archivo['rar_id'] }}">
					<i class="material-icons">delete</i>
				</a>#}
			</td>
		</tr>
		{%endfor%}
	</tbody>
</table>