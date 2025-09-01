<!--<tbody>	
	{%for archivo in rsFondoArchivo %}
        <tr>
            <td class="mdl-data-table__cell--non-numeric">
                <div>
                    <strong>
                        {{archivo['far_nombre'] }}.{{archivo['far_extension']}}
                    </strong>
                </div>
                <div>{{archivo['archivo_size_format']}} MB</div>
            </td>
            <td>
                <a class="mdl-button mdl-js-button mdl-button--icon" href="/svc/get-file/fondos-archivo_{{archivo['far_id']}}.{{archivo['far_extension']}}" data-nombrearchivo="{{archivo['far_nombre']}}" target="_blank">
                    <i class="material-icons">get_app</i>
                </a>
                <a class="mdl-button mdl-js-button mdl-button--icon RD_btnBorrarArchivo" data-idarchivo="{{archivo['far_id']}}">
                    <i class="material-icons">delete</i>
                </a>
            </td>
        </tr>
	{%endfor%}
</tbody>
-->
{%for archivo in rsFondoArchivo %}
<div class="item" id="{{archivo['far_id']}}">
	<div class="right floated content">
		<div class="right floated content">
			<div class="ui icon buttons">
				<div class="ui red inverted button RD_btnBorrarArchivo" data-idarchivo="{{archivo['far_id']}}">
					<i class="trash icon"></i>
				</div>
				<a class="ui blue inverted button" href="/svc/get-file/fondos-archivo_{{archivo['far_id']}}.{{archivo['far_extension']}}" data-nombrearchivo="{{archivo['far_nombre']}}" target="_blank">
					<i class="arrow circle down icon"></i>
				</a>
			</div>
		</div>
	</div>
	<i class="file {{archivo['far_extension']}} outline middle aligned icon"></i> 
	<div class="content">
		<a class="header">{{archivo['far_nombre'] }}</a>
		<div class="description">{{archivo['far_nombre'] }}</div>
	</div>
</div>
{%endfor%}
<hr>