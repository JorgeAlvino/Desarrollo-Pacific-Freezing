{% if rsDestinatarioCuenta != '' %}
	<ul class="demo-list-two mdl-list">
		<li class="mdl-list__item mdl-list__item--three-line">
	    <span class="mdl-list__item-primary-content">
	    	<div>
	      	{% if rsEntidadFinanciera['efi_id'] == 2 %}
					<i class="material-icons mdl-list__item-avatar" style="background: url({{ constant('BASE_WEB_ROOT') }}/img/bcp.ico) center center;"></i>
					{% elseif rsEntidadFinanciera['efi_id'] == 5 %}
					<i class="material-icons mdl-list__item-avatar" style="background: url({{ constant('BASE_WEB_ROOT') }}/img/bbva.ico) center center;"></i>
					{% elseif rsEntidadFinanciera['efi_id'] == 7 %}
					<i class="material-icons mdl-list__item-avatar" style="background: url({{ constant('BASE_WEB_ROOT') }}/img/interbank.ico) center center;"></i>
					{% elseif rsEntidadFinanciera['efi_id'] == 9 %}
					<i class="material-icons mdl-list__item-avatar" style="background: url({{ constant('BASE_WEB_ROOT') }}/img/scotiabank.ico) center center;"></i>
					{% endif %}
	      	<small>{{ rsEntidadFinanciera['efi_nombre_comercial'] }} ({{ rsTipoCuenta['tcu_nombre'] }} - {{ rsFctTipoMoneda['tim_codigo'] }}) / <strong>{{ rsLocalidad['loc_nombre'] }}</strong></small>
		    </div>

	    	<span class="mdl-list__item-text-body">
		    	<strong>Nro. Cuenta</strong>: {{ rsDestinatarioCuenta['ddc_numero_cuenta'] }}
		    	<br>
		    	{% if rsDestinatarioCuenta['ddc_observacion'] != '' %}
		      <small><i>{{ rsDestinatarioCuenta['ddc_observacion'] }}</i></small>
		      {% endif %}
		    </span>

			</span>
			<span class="mdl-list__item-secondary-content"></span>
	  </li>
	</ul>
{% else %}
	<p>No hay cuentas agregadas al documento:</p>
{% endif %}