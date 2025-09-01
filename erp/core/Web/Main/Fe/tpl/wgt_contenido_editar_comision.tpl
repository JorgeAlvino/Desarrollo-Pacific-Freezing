<form class="mdl-grid" name="PA_frmEditarComision" id="PA_frmEditarComision" method="POST" action="/main/wsg/procesos-listado-comisiones/actualizar-comision">
	<input type="hidden" name="PA_iptIdComision" id="PA_iptIdComision" value="{{ rsComision['pac_id'] }}" />
	<div class="mdl-cell mdl-cell--4-col">
		<p><small><strong>Fecha de comisión:</strong></small><br> {{ rsComision['pac_fecha_registro_format'] }}</p>
	</div>
	<div class="mdl-cell mdl-cell--4-col">
		<p><small><strong>¿Retornas a la oficina?:</strong></small><br> {% if rsComision['pac_retorno'] == 1 %}Si{% else %}No{% endif %}</p>		
	</div>
	{% if rsComision['pac_tipo'] == 1 %}
	<div class="mdl-cell mdl-cell--4-col">
		<p><small><strong>Hora de retorno estimado:</strong></small><br> {{ rsComision['pac_hora_fin_estimado'] }}</p>		
	</div>
	{% endif %}
	<div class="mdl-cell mdl-cell--12-col">
	  <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">            
	    <textarea class="mdl-textfield__input" type="text" rows= "4"  name="PA_iptContenidoComision" id="PA_iptContenidoComision" >{{ rsComision['pac_motivo'] }}</textarea>
	    <label class="mdl-textfield__label" for="PA_iptContenidoComision">Motivo de salida</label>
		  <span class="mdl-textfield__error">Ingrese el motivo</span>
	  </div>
	</div>
	<div class="mdl-cell mdl-cell--12-col">
		<p class="mdl-color-error-_ext" id="PA_msjErrorGeneral"></p>
	</div>
</form>