<div class="mdl-grid">
  <div class="mdl-cell mdl-cell--12-col">
		<h6>Solicitud de salida por comision N°: {{ rsComision['pac_id'] }}</h6>
	</div>
  <div class="mdl-cell mdl-cell--4-col">
		<p><small><strong>Estado:</strong></small><br /> {{ rsComision['pac_estado_format'] }}</p>
	</div>
  <div class="mdl-cell mdl-cell--4-col">
		<p><small><strong>Fecha:</strong></small><br /> {{ rsComision['pac_fecha_registro_format'] }}</p>
	</div>
  <div class="mdl-cell mdl-cell--4-col">
		<p><small><strong>¿Retornas a la oficina?:</strong></small><br> {% if rsComision['pac_retorno'] == 1 %}Si{% else %}No{% endif %}</p>
	</div>
	<div class="mdl-cell mdl-cell--4-col">
		<p><small><strong>Hora inicio:</strong></small><br /> {{ rsComision['pac_hora_inicio'] }}</p>
	</div>
	{% if rsComision['pac_tipo'] == 1 %}
	<div class="mdl-cell mdl-cell--4-col">
		<p><small><strong>Hora de retorno estimado:</strong></small><br> {{ rsComision['pac_hora_fin_estimado'] }}</p>
	</div>
	{% endif %}
	<div class="mdl-cell mdl-cell--4-col">
		<p><small><strong>Hora fin:</strong></small><br /> {{ rsComision['pac_hora_fin'] }}</p>
	</div>
  <div class="mdl-cell mdl-cell--12-col">
		<p><small><strong>Motivo:</strong></small></p>
		<p>{{ rsComision['pac_motivo']|nl2br }}</p>
	</div>
</div>