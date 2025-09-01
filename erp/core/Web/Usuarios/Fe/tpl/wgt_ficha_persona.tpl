<div class="mdl-cell mdl-cell--12-col mdl-typography--text-center">
	<i class="material-icons mdl-avatar-_ext">person</i>
</div>
<div class="mdl-cell mdl-cell--12-col">
	<h5 class="mdl-typography--text-center">{{ rsPersona['nombres'] }} {{ rsPersona['apellido_paterno'] }} {{ rsPersona['apellido_materno'] }}</h5>
	<br/>
	<p><small>Tipo documento:</small> {{ rsPersona['tipo_di'] }}</p>
	<p><small>Nro documento:</small> {{ rsPersona['nro_di'] }}</p>
	<p><small>Genero:</small> {{ rsPersona['genero'] }}</p>
	<p><small>Estado civil:</small> {{ rsPersona['estado_civil'] }}</p>
	<p><small>Fecha nacimiento: </small>{{ rsPersona['fecha_nacimiento'] }}</p>
</div>
<div class="mdl-cell mdl-cell--12-col">
  {% if rsEmpresaPrincipal != '' %}
  <ul class="demo-list-three mdl-list">
    <li class="mdl-list__item mdl-list__item--three-line">
	    <span class="mdl-list__item-primary-content">       
      	<span>{{ rsEmpresaPrincipal['empresa'] }}</span>
        <span class="mdl-list__item-text-body">
          <p>{{ rsOrganizacionPrincipal['ema_area'] }} - {{ rsOrganizacionPrincipal['emc_cargo'] }}</p>
        </span>
      </span>
    </li>
  </ul>
  {% endif %}
</div>