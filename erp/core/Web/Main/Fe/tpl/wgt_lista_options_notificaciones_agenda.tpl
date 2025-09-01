{% if listaNotificaciones != '' %}
	{% for item in listaNotificaciones %}
		<li class="mdl-menu__item-notificacion-_ext mdl-menu__item-notificacion-_ext--full-bleed-divider" id="BP_cntNotificacion{{ item['id'] }}">
			<div class="icon-_ext">
				<i class="material-icons material-icons-40-_ext">{{ item['icono'] }}</i>
			</div>
			<div class="content-_ext">
				<a href="{{ item['url'] }}" data-idnotificacion="{{ item['id'] }}" {% if item['tipo'] == 1 %}class="BP_linkActualizarNotificacionAgenda"{% elseif item['tipo'] == 2 %}class="BP_linkVerificarActualizarNotificacionAgenda"{% endif %}>
					{{ item['accion'] }}
					<br />
					{{ item['actor'] }}
					<br />
					{{ item['adicional'] }}
				</a>
				{% if item['btn_cierre'] %}
				<a class="content-btn-close-_ext BP_linkCerrarNotificacionAgenda" data-idnotificacion="{{ item['id'] }}" href="#">
					<i class="material-icons">cancel</i>
				</a>
				{% endif %}
			</div>
		</li>
	{% endfor %}
{% else %}
	<li class="mdl-menu__item">No hay Notificaciones</li>
{% endif %}