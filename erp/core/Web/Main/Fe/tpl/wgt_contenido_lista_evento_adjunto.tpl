{% if rsEvento['pgn_adjunto_ext'] != '' AND rsEvento['adjunto_existe'] %}
	<table class="mdl-data-table" width="100%">
	  <tbody>
	    <tr>
	      <td class="mdl-data-table__cell--non-numeric">
		    {% if rsEvento['adjunto_es_imagen'] %}
		     	<img src="/svc/img/60x30/agenda_{{ rsEvento['pgn_id'] }}.{{ rsEvento['pgn_adjunto_ext'] }}" alt="{{ rsEvento['pgn_adjunto_nombre'] }}.{{ rsEvento['pgn_adjunto_ext'] }}" />
		    {% else %}
		     	{{ rsEvento['pgn_adjunto_nombre'] }}.{{ rsEvento['pgn_adjunto_ext'] }}
		    {% endif %}
		    </td>
		    <td>
		    {% if rsEvento['adjunto_es_imagen'] %}
					<a class="mdl-button mdl-js-button mdl-button--icon" href="/svc/img/full/agenda_{{ rsEvento['pgn_id'] }}.{{ rsEvento['pgn_adjunto_ext'] }}" target="_blank">
		        <i class="material-icons">image_search</i>
		      </a>
				{% else %}
					<a class="mdl-button mdl-js-button mdl-button--icon" href="/svc/get-file/file-agenda-{{ rsEvento['pgn_id'] }}.{{ rsEvento['pgn_adjunto_ext'] }}/{{ rsEvento['pgn_adjunto_nombre'] }}" target="_blank">
		        <i class="material-icons">get_app</i>
		      </a>
				{% endif %}
				<a class="mdl-button mdl-js-button mdl-button--icon AE_btnEliminarAdjuntoEdit" href="#" data-idevento="{{ rsEvento['pgn_id'] }}">
		      <i class="material-icons">remove_circle</i>
		    </a>
		  	</td>					      
			</tr>
		</tbody>
	</table>
{% endif %}