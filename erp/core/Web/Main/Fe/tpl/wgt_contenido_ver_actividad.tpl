<form class="mdl-grid mdl-grid--no-spacing" name="GA_frmVerActividad" id="GA_frmVerActividad" method="POST" action="/main/wsg/procesos-listado-actividad/actualizar-progreso-actividad">
	<input type="hidden" name="GA_iptIdActividad" value="{{ rsActividad['pac_id'] }}" />
	<input type="hidden" name="GA_iptIdPadre" value="{{ rsActividad['pac_padre'] }}" />
	<div class="mdl-cell mdl-cell--6-col">
		<div class="mdl-grid">			
		  <div class="mdl-cell mdl-cell--12-col">
		  	<p><strong>Fecha de inicio</strong>: {{ rsActividad['fecha_inicio_format'] }}</p>			  
		  </div>
		  <div class="mdl-cell mdl-cell--12-col">
		  	<p><strong>Fecha final</strong>: {{ rsActividad['fecha_fin_format'] }}</p>
		  </div>
		  <div class="mdl-cell mdl-cell--4-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			    <input class="mdl-textfield__input" name="GA_iptCompletadoEdit" id="GA_iptCompletadoEdit" type="double" value="{{ rsActividad['pac_completado'] }}" phacehorlder="0%"/>
			    <label class="mdl-textfield__label" for="GA_iptCompletadoEdit">Completado en %</label>
			    <span class="mdl-textfield__error GA_iptCompletadoEdit">Ingrese el porcentaje</span>
			  </div>
		  </div>
		  <div class="mdl-cell mdl-cell--12-col">
		  	<div id="GA_pbrActividad" style="width: 100%; margin-bottom: 10px;"></div>
		  </div>
		</div>
	</div>
	<div class="mdl-cell mdl-cell--6-col">
		<div class="mdl-grid">
			<div class="mdl-cell mdl-cell--12-col" id="GA_cntListaInvitadosEdit">
				<p><small><strong>Usuarios asignados:</strong></small></p>
				{% if rsActividad['asignados'] != '' %}
				{% for asignado in rsActividad['asignados'] %}
					<span class="mdl-chip mdl-chip--contact" id="GA_chipItemInvitadoEdit_{{ asignado['id'] }}">
					  {{ asignado['foto_min'] }}
					  <span class="mdl-chip__text">{{ asignado['nombres'] }}</span>					  
					</span>
				{% endfor %}
			{% endif %}
			</div>
		</div>
	</div>
</form>