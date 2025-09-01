<form class="mdl-grid mdl-grid--no-spacing" name="GA_frmEditarActividad" id="GA_frmEditarActividad" method="POST" action="/main/wsg/procesos-listado-actividad/actualizar-actividad">
	<input type="hidden" name="GA_iptIdActividad" value="{{ rsActividad['pac_id'] }}" />
	<input type="hidden" name="GA_iptIdPadre" value="{{ rsActividad['pac_padre'] }}" />
	<div class="mdl-cell mdl-cell--6-col">
		<div class="mdl-grid">
			<div class="mdl-cell mdl-cell--12-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			    <input class="mdl-textfield__input" name="GA_iptTituloEdit" id="GA_iptTituloEdit" type="text" value="{{ rsActividad['pac_titulo'] }}" />
			    <label class="mdl-textfield__label" for="GA_iptTituloEdit">Actividad</label>
			    <span class="mdl-textfield__error GA_iptTituloEdit">Ingrese el la actividad</span>
			  </div>
		  </div>
		  <div class="mdl-cell mdl-cell--6-col">
			  <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
			    <input class="mdl-textfield__input" name="GA_iptFechaInicioEdit" id="GA_iptFechaInicioEdit" type="text" value="{{ rsActividad['fecha_inicio_format'] }}">
			    <label class="mdl-textfield__label" for="GA_iptFechaInicioEdit">Fecha inicio</label>
			    <span class="mdl-textfield__error GA_iptFechaInicioEdit">Ingrese fecha inicio</span>
			  </div>
		  </div>
		  <div class="mdl-cell mdl-cell--6-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
			    <input class="mdl-textfield__input" name="GA_iptFechaFinEdit" id="GA_iptFechaFinEdit" type="text" value="{{ rsActividad['fecha_fin_format'] }}">
			    <label class="mdl-textfield__label" for="GA_iptFechaFinEdit">Fecha fin</label>
			    <span class="mdl-textfield__error GA_iptFechaFinEdit">Ingrese fecha fin</span>
			  </div>
		  </div>
		  <div class="mdl-cell mdl-cell-6-col">		  	
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			    <input class="mdl-textfield__input" name="GA_iptCompletadoEdit" id="GA_iptCompletadoEdit" type="double" value="{{ rsActividad['pac_completado'] }}" phacehorlder="00.00"/>
			    <label class="mdl-textfield__label" for="GA_iptCompletadoEdit">Completado en %</label>
			    <span class="mdl-textfield__error GA_iptCompletadoEdit">Ingrese el porcentaje</span>
			  </div>
		  </div>
		  <div class="mdl-cell mdl-cell--6-col mdl-cell--middle">
		  	<label class="mdl-typography--caption">Color representativo:</label>
			  <div id="GA_iptColorActividadContenidoEdit"></div>
			  <input type="hidden" name="GA_iptColorActividadEdit" id="GA_iptColorActividadEdit" value="{% if rsActividad['pac_color_hex'] != '' %}{{ rsActividad['pac_color_hex'] }}{% else %}#2e86c1{% endif %}" />
		  </div>
		</div>
	</div>
	<div class="mdl-cell mdl-cell--6-col">
		<div class="mdl-grid">			
			<div class="mdl-cell mdl-cell--12-col">
			  <input class="mdl-textfield__input" name="GA_iptUsuarioEdit" id="GA_iptUsuarioEdit" type="text" value="" />
		  </div>
			<div class="mdl-cell mdl-cell--12-col" id="GA_cntListaInvitadosEdit">
				{% if rsActividad['asignados'] != '' %}
				{% for asignado in rsActividad['asignados'] %}
					<span class="mdl-chip mdl-chip--contact mdl-chip--deletable" id="GA_chipItemInvitadoEdit_{{ asignado['id'] }}">
					  {{ asignado['foto_min'] }}
					  <span class="mdl-chip__text">{{ asignado['nombres'] }}</span>
					  <a href="#" class="mdl-chip__action GA_btnItemInvitadoEliminarEdit" data-idinvitado="{{ asignado['id'] }}"><i class="material-icons">cancel</i></a>					  
					</span>
				{% endfor %}
			{% endif %}
			</div>
		</div>
	</div>
</form>