<div class="mdl-cell mdl-cell--12-col mdl-typography--text-center">
{% if rsPersona['foto_perfil'] == 1 %}
	<i class="material-icons mdl-avatar-_ext" style="background: url(/svc/img/x120/fotoperfil_foto-{{ rsPersona['id'] }}.png) center center;"></i>
{% else %}
	<i class="material-icons mdl-avatar-_ext">person</i>
{% endif %}
</div>
<div class="mdl-cell mdl-cell--12-col">
	<h5 class="mdl-typography--text-center">{{ rsPersona['nombres'] }} {{ rsPersona['apellido_paterno'] }} {{ rsPersona['apellido_materno'] }}</h5>
	<br/>
  {% if rsEmpresaPrincipal != '' %}
  <p class="mdl-typography--text-center">{{ rsEmpresaPrincipal['empresa'] }}</p>
  <p class="mdl-typography--text-center">{{ rsOrganizacionPrincipal['ema_area'] }} - {{ rsOrganizacionPrincipal['emc_cargo'] }}</p>
  {% endif %}
	<p><small>Tipo documento:</small> {{ rsPersona['tipo_di'] }}</p>
	<p><small>Nro documento:</small> {{ rsPersona['nro_di'] }}</p>
</div>
