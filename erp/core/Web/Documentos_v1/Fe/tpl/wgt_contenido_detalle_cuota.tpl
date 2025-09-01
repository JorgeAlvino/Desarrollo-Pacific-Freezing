<div class="mdl-grid mdl-grid--no-margin_ext">
	{% if listaPersonaAcciones is not empty %}
		{% for personaAccion in listaPersonaAcciones %}
		<div class="mdl-list__item mdl-list__item--three-line">
			<span class="mdl-list__item-primary-content">
				{% if personaAccion['prs_foto_perfil'] == 1 %}
				<i class="material-icons mdl-list__item-avatar" style="background: url(/svc/img/x40/fotoperfil_foto-{{ personaAccion['prs_id'] }}.png) center center;"></i>
				{% else %} 
				<i class="material-icons mdl-list__item-avatar">person</i>
				{% endif %}
				<span>{{ personaAccion['prs_nombres_format'] }} {{ personaAccion['prs_apellido_paterno_format'] }} {{ personaAccion['prs_apellido_materno_format'] }}</span>
				<span style="color: #087A9E">/ {{ personaAccion['prs_cargo_format'] }}</span>
				{% if personaAccion['duc_comentario'] != '' %}
				<div id="{{ personaAccion['duc_comentario'] }}" class="icon material-icons">textsms</div>
				<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="{{ personaAccion['duc_comentario'] }}">
					{{ personaAccion['duc_comentario'] }}
				</div>
				{% endif %}
				<span class="mdl-list__item-text-body">
					<small><strong>{{ personaAccion['duc_tipo_format'] }} el</strong></small>
					{{personaAccion['duc_fecha_registro_format']}} a las {{personaAccion['duc_hora_registro_format']}}
				</span>
			</span>
		</div>
		{% endfor %}
	{% endif %}
</div>