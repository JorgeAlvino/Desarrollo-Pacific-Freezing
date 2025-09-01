<tbody>	
	{%for archivo in rsDcnDocumentoArchivo %}
        <tr>
            <td class="mdl-data-table__cell--non-numeric">
                <small>
                    {{ archivo['tia_nombre'] }}: <strong>{{ archivo['dca_codigo'] }}</strong>
                    {% if  archivo['dca_observacion'] != '' %}
                        <div id="tt{{ archivo['dca_id'] }}" class="icon material-icons">sms</div>
                        <div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="tt{{ archivo['dca_id'] }}">{{ archivo['dca_observacion'] }}</div>
                    {% endif %}
                </small>
            </td>
            <td class="mdl-data-table__cell--non-numeric"><small>{{ archivo['dca_nombre'] }}.{{ archivo['dca_extension'] }}</small></td>
            <td>
                {#<a class="mdl-button mdl-js-button mdl-button--icon" href="/svc/get-file/documentos-{{ rsDcnDocumento['dcu_emp_id'] }}-adjunto-archivo_{{ archivo['dca_id'] }}.{{ archivo['dca_extension'] }}" data-nombrearchivo="{{ archivo['file'] }}" target="_blank">#}
                <a class="mdl-button mdl-js-button mdl-button--icon" href="/svc/get-file/documentos-{{ rsDcnDocumento['dcu_emp_id'] }}-adjunto-archivo_{{ archivo['dca_id'] }}.{{ archivo['dca_extension'] }}" target="_blank">
                    <i class="material-icons">get_app</i>
                </a>
                {% if rsCondicionEditor != true %}
                    <a class="mdl-button mdl-js-button mdl-button--icon MD_btnBorrarArchivo" data-idarchivo="{{ archivo['dca_id'] }}">
                        <i class="material-icons">delete</i>
                    </a>
                {% else %}
                    {% if (archivo['dca_cambio_xml'] == 1) %}
                        <a class="mdl-button mdl-js-button mdl-button--icon MD_btnBorrarArchivo" data-idarchivo="{{ archivo['dca_id'] }}">
                            <i class="material-icons">delete</i>
                        </a>
                    {% endif %}
                {% endif %}
            </td>
        </tr>
	{%endfor%}
</tbody>