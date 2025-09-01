<div class="mdl-grid">
	<input type="hidden" id="AE_iptVerTitulo" value="{{ rsEvento['pgn_titulo'] }}">
	<div class="mdl-cell mdl-cell--6-col">
		<div class="mdl-grid">
			<div class="mdl-cell mdl-cell--6-col">
				<p><strong>Fecha inicio</strong>: {{ rsEvento['fecha_inicio_format']}}</p>
			</div>
			<div class="mdl-cell mdl-cell--6-col">
				<p><strong>Fecha fin</strong>: {{ rsEvento['fecha_fin_format']}}</p>
			</div>
			{% if rsEvento['pgn_todo_dia'] == 1 %}
			<div class="mdl-cell mdl-cell--12-col">
				{% if rsEvento['pgn_tipo_accion'] == 1 %}
				<strong>El evento es todo el día</strong>
				{% else %}
				<strong>El listado de tareas es todo el día</strong>
				{% endif %}
			</div>
			{% endif %}
			<div class="mdl-cell mdl-cell--12-col">				
				<p>{{ rsEvento['pgn_descripcion'] }}</p>
			</div>
			{% if rsEvento['pgn_tipo_accion'] == 2 %}
			<input type="hidden" id="AE_iptTareaPorcentaje" value="{{ rsEvento['porcentaje_realizado'] }}" />
      <div class="mdl-cell mdl-cell--12-col">
      	<div id="AE_pbrTareas" style="width: 100%; margin-bottom: 10px;"></div>

				<p><small><strong>Lista de tareas:</strong></small></p>

				<table class="mdl-data-table mdl-js-data-table" width="100%">
				  <tbody>
				  {% for itemTarea in rsEvento['tareas'] %}
				  	<tr id="{{ itemTarea['pgt_id'] }}">
						  <td class="mdl-data-table__cell--non-numeric">{{ itemTarea['pgt_tarea'] }}</td>
						  <td class="">
						  	<label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="AE_iptItemTarea{{ itemTarea['pgt_id'] }}">
								  <input type="checkbox" id="AE_iptItemTarea{{ itemTarea['pgt_id'] }}" name="AE_iptItemTarea{{ itemTarea['pgt_id'] }}" class="mdl-checkbox__input AE_iptItemTarea" value="{{ itemTarea['pgt_id'] }}"{% if itemTarea['pgt_estado'] == 1 %} checked="checked"{% endif %}>								  
								</label>
						  </td>
						</tr>
				  {% endfor %}
				  </tbody>
				</table>
      </div>
			{% endif %}
			{% if rsEvento['pgn_adjunto_ext'] != '' AND rsEvento['adjunto_existe'] %}
			<div class="mdl-cell mdl-cell--12-col">
				<p><small><strong>Datos adjuntos:</strong></small></p>
				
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
				      </td>					      
				    </tr>
				  </tbody>
				</table>					
			</div>			
			{% endif %}
		</div>
	</div>
	<div class="mdl-cell mdl-cell--6-col">
		<div class="mdl-grid">
			<div class="mdl-cell mdl-cell--12-col">
			{% if rsEvento['pgn_tipo'] == 1 %}
				<p>El evento es <strong>público</strong></p>
			{% else %}
				<p>El evento es <strong>privado</strong></p>
			{% endif %}
			</div>
			<div class="mdl-cell mdl-cell--12-col">
			{% if rsEvento['pgn_recordatorio'] == 1 %}
				<p>El recordatorio esta programado 
				{% if rsEvento['pgn_frecuencia_recordatorio'] == 1 %}
					<strong>diaramente</strong>
				{% elseif rsEvento['pgn_frecuencia_recordatorio'] == 2 %}
					<strong>para días alternos</strong>
				{% elseif rsEvento['pgn_frecuencia_recordatorio'] == 3 %}
					<strong>semanalmente</strong>
				{% elseif rsEvento['pgn_frecuencia_recordatorio'] == 4 %}
					<strong>mensualmente</strong>
				{% endif %}
				<br /> a partir del <strong>{{ rsEvento['fecha_inicio_recordatorio_format'] }} a las {{ rsEvento['hora_inicio_recordatorio_format'] }}</strong></p>
			{% else %}
				<p>El recordatorio esta <strong>deshabilitado</strong></p>
			{% endif %}
			</div>
			<div class="mdl-cell mdl-cell--12-col">
			{% if rsEvento['pgn_tipo'] == 1 %}
				<p><small><strong>Lista de invitados:</strong></small></p>
				{% if rsEvento['pgn_invitados_todos'] == 1 %}
					<p><strong>Todos están invitados</strong></p>
				{% else %}
					{% if rsEvento['invitados'] != '' %}
						{% for invitado in rsEvento['invitados'] %}
							<span class="mdl-chip mdl-chip--contact" id="AE_chipItemInvitadoEdit_{{ invitado['id'] }}">
							  {{ invitado['foto_min'] }}
							  <span class="mdl-chip__text">{{ invitado['nombres'] }}</span>
							</span>
						{% endfor %}
					{% endif %}
				{% endif %}
			{% endif %}				
			</div>
		</div>
	</div>
</div>