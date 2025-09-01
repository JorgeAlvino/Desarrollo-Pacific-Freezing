<form class="mdl-grid mdl-grid--no-spacing" name="AE_frmEditarEvento" id="AE_frmEditarEvento" method="POST" action="/main/wsg/procesos-listado-agenda/actualizar-evento">
	<input type="hidden" name="AE_iptIdEventoEdit" id="AE_iptIdEventoEdit" value="{{ rsEvento['pgn_id'] }}" />
	<input type="hidden" name="AE_iptTipoAccionEdit" id="AE_iptTipoAccionEdit" value="{{ rsEvento['pgn_tipo_accion'] }}" />
	<div class="mdl-cell mdl-cell--6-col">
		<div class="mdl-grid">
			<div class="mdl-cell mdl-cell--12-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			    <input class="mdl-textfield__input" name="AE_iptTituloEdit" id="AE_iptTituloEdit" type="text" value="{{ rsEvento['pgn_titulo'] }}" />
			    {% if rsEvento['pgn_tipo_accion'] == 1 %}
			    <label class="mdl-textfield__label" for="AE_iptTituloEdit">Título del evento</label>
			    <span class="mdl-textfield__error AE_iptTituloEdit">Ingrese el título del evento</span>
			    {% else %}
			    <label class="mdl-textfield__label" for="AE_iptTituloEdit">Título de la tarea</label>
			    <span class="mdl-textfield__error AE_iptTituloEdit">Ingrese el título de la tarea</span>
			    {% endif %}
			  </div>
		  </div>
		  <div class="mdl-cell mdl-cell--12-col">
	      <label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="AE_iptTodoElDiaEdit">
				  <input type="checkbox" id="AE_iptTodoElDiaEdit" name="AE_iptTodoElDiaEdit" class="mdl-checkbox__input" value="1"{% if rsEvento['pgn_todo_dia'] == 1 %} checked{% endif %}>
				  <span class="mdl-checkbox__label AE_iptTodoElDiaEdit">El evento es todo el día</span>
				</label>
		  </div>
		  <div class="mdl-cell mdl-cell--6-col">
			  <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
			    <input class="mdl-textfield__input" name="AE_iptFechaInicioEdit" id="AE_iptFechaInicioEdit" type="text" value="{{ rsEvento['fecha_inicio_format'] }}">
			    <label class="mdl-textfield__label" for="AE_iptFechaInicioEdit">Fecha inicio</label>
			    <span class="mdl-textfield__error AE_iptFechaInicioEdit">Ingrese fecha inicio</span>
			  </div>
		  </div>
		  <div class="mdl-cell mdl-cell--6-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
			    <input class="mdl-textfield__input" name="AE_iptFechaFinEdit" id="AE_iptFechaFinEdit" type="text" value="{{ rsEvento['fecha_fin_format'] }}">
			    <label class="mdl-textfield__label" for="AE_iptFechaFinEdit">Fecha fin</label>
			    <span class="mdl-textfield__error AE_iptFechaFinEdit">Ingrese fecha fin</span>
			  </div>
		  </div>

		  {% if rsEvento['pgn_tipo_accion'] == 1 %}
		  <div class="mdl-cell mdl-cell--12-col">
			  <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">            
				  <textarea class="mdl-textfield__input" type="text" rows= "3"  name="AE_iptDescripcionEdit" id="AE_iptDescripcionEdit">{{ rsEvento['pgn_descripcion'] }}</textarea>
				  <label class="mdl-textfield__label" for="AE_iptDescripcionEdit">Descripción del evento</label>
					<span class="mdl-textfield__error AE_iptDescripcionEdit">Ingrese la descripción del evento</span>
				</div>
			</div>
			{% endif %}

			{% if rsEvento['pgn_tipo_accion'] == 2  %}
			<div class="mdl-cell mdl-cell--11-col" id="AE_cntIptTareaEdit">
			  <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">            
				  <input class="mdl-textfield__input" name="AE_iptTareaEdit" id="AE_iptTareaEdit" type="text" value="" />
				  <label class="mdl-textfield__label" for="AE_iptTareaEdit">Descripción de la tarea</label>
					<span class="mdl-textfield__error AE_iptTareaEdit">Ingrese la tarea</span>
				</div>
			</div>
			<div class="mdl-cell mdl-cell--1-col mdl-cell--2-col-tablet mdl-cell--1-col-phone mdl-typography--text-right mdl-cell--middle" id="AE_cntBtnAddTareaEdit">
        <button class="mdl-button mdl-js-button mdl-button--icon mdl-button--colored" id="AE_btnAddTareaEdit"><i class="material-icons">playlist_add</i></button>
      </div>
      <div class="mdl-cell mdl-cell--12-col" id="AE_cntTareasEdit">      	
				<table class="mdl-data-table mdl-js-data-table" width="100%">
				  <tbody id="AE_cntTareasItemsEdit">
				  {% for itemTarea in rsEvento['tareas'] %}
				  	<tr id="{{ itemTarea['pgt_id'] }}">
						  <td class="mdl-data-table__cell--non-numeric">{{ itemTarea['pgt_tarea'] }}</td>
						  <td class=""><button class="mdl-button mdl-js-button mdl-button--icon AE_btnEliminarItemListaEdit" data-iditemtarea="{{ itemTarea['pgt_id'] }}"><i class="material-icons">cancel</i></button></td>
						  <input type="hidden" name="AE_iptTituloTareaEdit[]" value="{{ itemTarea['pgt_tarea'] }}" />
						</tr>
				  {% endfor %}
				  </tbody>
				</table>
      </div>
			{% endif %}

		  <div class="mdl-cell mdl-cell--3-col">
		  	<label class="mdl-typography--caption">Color evento:</label>
			  <div id="AE_iptColorEventoContenidoEdit"></div>
			  <input type="hidden" name="AE_iptColorEventoEdit" id="AE_iptColorEventoEdit" value="{% if rsEvento['pgn_bg_color'] != ''%}{{ rsEvento['pgn_bg_color'] }}{% else %}#2e86c1{% endif %}" />
			</div>

		  <div class="mdl-cell mdl-cell--9-col">
			  <input name="AE_iptAdjuntoEdit" id="AE_iptAdjuntoEdit" type="file" />
			</div>
		  {% if rsEvento['pgn_adjunto_ext'] != '' AND rsEvento['adjunto_existe'] %}
		  <div class="mdl-cell mdl-cell--12-col" id="AE_cntListaAdjunto">		  	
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
					        <i class="material-icons">cancel</i>
					      </a>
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
			<div class="mdl-cell mdl-cell--5-col">
				<div class="mdl-textfield mdl-textfield-_ext mdl-content__anchor-_ext">            
			    <label for="AE_iptRecordatorioEdit" class="mdl-switch mdl-js-switch mdl-js-ripple-effect">
					  <input type="checkbox" name="AE_iptRecordatorioEdit" id="AE_iptRecordatorioEdit" class="mdl-switch__input" value="1" {% if rsEvento['pgn_recordatorio'] == 1 %} checked="checked"{% endif %}>
					  <span class="mdl-switch__label">Recordatorio</span>
					</label>
			  </div>
			</div>
			<div class="mdl-cell mdl-cell--4-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
			    <input class="mdl-textfield__input" name="AE_iptFechaRecordatorioComienzoEdit" id="AE_iptFechaRecordatorioComienzoEdit" type="text" value="{{ rsEvento['fecha_inicio_recordatorio_format'] }}" {% if rsEvento['pgn_recordatorio'] == 0 %} disabled="disabled"{% endif %}>
			    <label class="mdl-textfield__label" for="AE_iptFechaRecordatorioComienzoEdit">Fecha comienzo</label>
			    <span class="mdl-textfield__error AE_iptFechaRecordatorioComienzoEdit">Ingrese fecha comienzo</span>
			  </div>
			</div>
			<div class="mdl-cell mdl-cell--3-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
			    <input class="mdl-textfield__input" name="AE_iptHoraRecordatorioEdit" id="AE_iptHoraRecordatorioEdit" type="text" value="{{ rsEvento['hora_recordatorio_format'] }}" {% if rsEvento['pgn_recordatorio'] == 0 %} disabled="disabled"{% endif %}>
			    <label class="mdl-textfield__label" for="AE_iptHoraRecordatorioEdit">Hora a recordar</label>
			    <span class="mdl-textfield__error AE_iptHoraRecordatorioEdit">Ingrese la hora</span>
			  </div>
			</div>
			<div class="mdl-cell mdl-cell--12-col">
				<div class="mdl-textfield mdl-textfield-_ext mdl-content__anchor-_ext">            
			    <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="AE_iptRecordatorioFrecuenciaEdit-1">
			      <input type="radio" id="AE_iptRecordatorioFrecuenciaEdit-1" class="mdl-radio__button" name="AE_iptRecordatorioFrecuenciaEdit" value="1" {% if rsEvento['pgn_recordatorio'] == 0 %} disabled="disabled"{% endif %} {% if rsEvento['pgn_frecuencia_recordatorio'] == 1 %}checked="checked"{% endif %}>
			      <span class="mdl-radio__label">Diario</span>
			    </label>
			    <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="AE_iptRecordatorioFrecuenciaEdit-2">
			      <input type="radio" id="AE_iptRecordatorioFrecuenciaEdit-2" class="mdl-radio__button" name="AE_iptRecordatorioFrecuenciaEdit" value="2" {% if rsEvento['pgn_recordatorio'] == 0 %} disabled="disabled"{% endif %} {% if rsEvento['pgn_frecuencia_recordatorio'] == 2 %}checked="checked"{% endif %}>
			      <span class="mdl-radio__label">Interdiario</span>
			    </label>
			    <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="AE_iptRecordatorioFrecuenciaEdit-3">
			      <input type="radio" id="AE_iptRecordatorioFrecuenciaEdit-3" class="mdl-radio__button" name="AE_iptRecordatorioFrecuenciaEdit" value="3" {% if rsEvento['pgn_recordatorio'] == 0 %} disabled="disabled"{% endif %} {% if rsEvento['pgn_frecuencia_recordatorio'] == 3 %}checked="checked"{% endif %}>
			      <span class="mdl-radio__label">Semanal</span>
			    </label>
			    <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="AE_iptRecordatorioFrecuenciaEdit-4">
			      <input type="radio" id="AE_iptRecordatorioFrecuenciaEdit-4" class="mdl-radio__button" name="AE_iptRecordatorioFrecuenciaEdit" value="4" {% if rsEvento['pgn_recordatorio'] == 0 %} disabled="disabled"{% endif %} {% if rsEvento['pgn_frecuencia_recordatorio'] == 4 %}checked="checked"{% endif %}>
			      <span class="mdl-radio__label">Mensual</span>
			    </label>
			    <label class="mdl-textfield__label mdl-textfield__label-static-_ext" for="AE_iptRecordatorioFrecuenciaEdit">Frecuencia del recordatorio</label>
			    <span class="mdl-textfield__error AE_iptRecordatorioFrecuenciaEdit">Seleccione una općión!</span>          
			  </div>
			</div>
			<div class="mdl-cell mdl-cell--6-col">
				<div class="mdl-textfield mdl-textfield-_ext mdl-content__anchor-_ext">            
			    <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="AE_iptTipoEventoEdit-1">
			      <input type="radio" id="AE_iptTipoEventoEdit-1" class="mdl-radio__button" name="AE_iptTipoEventoEdit" value="1" {% if rsEvento['pgn_tipo'] == 1 %} checked{% endif %}>
			      <span class="mdl-radio__label">Público</span>
			    </label>
			    <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="AE_iptTipoEventoEdit-2">
			      <input type="radio" id="AE_iptTipoEventoEdit-2" class="mdl-radio__button" name="AE_iptTipoEventoEdit" value="2" {% if rsEvento['pgn_tipo'] == 2 %} checked{% endif %}>
			      <span class="mdl-radio__label">Privado</span>
			    </label>
			    <label class="mdl-textfield__label mdl-textfield__label-static-_ext" for="AE_iptTipoEventoEdit">Tipo de evento</label>
			    <span class="mdl-textfield__error AE_iptTipoEventoEdit">Seleccione una općión!</span>          
			  </div>
		  </div>
			<div class="mdl-cell mdl-cell--6-col mdl-cell--middle">
				<label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="AE_iptTodosInvitadosEdit">
				  <input type="checkbox" id="AE_iptTodosInvitadosEdit" name="AE_iptTodosInvitadosEdit" class="mdl-checkbox__input" value="1"{% if rsEvento['pgn_invitados_todos'] == 1 %} checked{% endif %}{% if rsEvento['pgn_tipo'] == 2 %} disabled="disabled"{% endif %}>
				  <span class="mdl-checkbox__label AE_iptTodosInvitadosEdit">Invitar a todos</span>
				</label>
		  </div>
			<div class="mdl-cell mdl-cell--12-col">
			  <input class="mdl-textfield__input" name="AE_iptUsuarioEdit" id="AE_iptUsuarioEdit" type="text" value="" {% if rsEvento['pgn_invitados_todos'] == 1 %} disabled="disabled"{% endif %}{% if rsEvento['pgn_tipo'] == 2 %} disabled="disabled"{% endif %}/>
		  </div>
			<div class="mdl-cell mdl-cell--12-col" id="AE_cntListaInvitadosEdit">
			{% if rsEvento['invitados'] != '' %}
				{% for invitado in rsEvento['invitados'] %}
					<span class="mdl-chip mdl-chip--contact mdl-chip--deletable" id="AE_chipItemInvitadoEdit_{{ invitado['id'] }}">
					  {{ invitado['foto_min'] }}
					  <span class="mdl-chip__text">{{ invitado['nombres'] }}</span>
					  <a href="#" class="mdl-chip__action AE_btnItemInvitadoEliminarEdit" data-idinvitado="{{ invitado['id'] }}"><i class="material-icons">cancel</i></a>					  
					</span>
				{% endfor %}
			{% endif %}
			</div>
		</div>
	</div>

	<input type="hidden" name="AE_iptArchivoNombreUpload" id="AE_iptArchivoNombreUpload" value="" />
  <input type="hidden" name="AE_iptArchivoExtUpload" id="AE_iptArchivoExtUpload" value="" />
  <input type="hidden" name="AE_iptArchivoTmp" id="AE_iptArchivoTmp" value="" />
</form>