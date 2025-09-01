<form class="mdl-grid mdl-grid--no-spacing" name="GA_frmNuevaActividad" id="GA_frmNuevaActividad" method="POST" action="/main/wsg/procesos-listado-actividad/guardar-actividad">
{% if rsActividadPadre != '' %}
	<div class="mdl-cell mdl-cell--12-col">
		<div class="mdl-grid">		
			<div class="mdl-cell mdl-cell--12-col">
				<h4>Actividad Padre: <i>"{{ rsActividadPadre['pac_titulo'] }}"</i></h4>
				<input type="hidden" name="GA_iptIdPadre" id="GA_iptIdPadre" value="{{ rsActividadPadre['pac_id'] }}" />
  		</div>
  	</div>
  </div>
{% endif %}
	<div class="mdl-cell mdl-cell--6-col">
		<div class="mdl-grid">		
			<div class="mdl-cell mdl-cell--12-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			    <input class="mdl-textfield__input" name="GA_iptTitulo" id="GA_iptTitulo" type="text" value="" />
			    <label class="mdl-textfield__label" for="GA_iptTitulo">Actividad</label>
			    <span class="mdl-textfield__error GA_iptTitulo">Ingrese el la actividad</span>
			  </div>
		  </div>
		  <div class="mdl-cell mdl-cell--6-col">
			  <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
			    <input class="mdl-textfield__input" name="GA_iptFechaInicio" id="GA_iptFechaInicio" type="text" value="{{ fechaInicio }}">
			    <label class="mdl-textfield__label" for="GA_iptFechaInicio">Fecha inicio</label>
			    <span class="mdl-textfield__error GA_iptFechaInicio">Ingrese fecha inicio</span>
			  </div>
		  </div>
		  <div class="mdl-cell mdl-cell--6-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
			    <input class="mdl-textfield__input" name="GA_iptFechaFin" id="GA_iptFechaFin" type="text" value="{{ fechaFin }}">
			    <label class="mdl-textfield__label" for="GA_iptFechaFin">Fecha fin</label>
			    <span class="mdl-textfield__error GA_iptFechaFin">Ingrese fecha fin</span>
			  </div>
		  </div>
		  <div class="mdl-cell mdl-cell--6-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			    <input class="mdl-textfield__input" name="GA_iptCompletado" id="GA_iptCompletado" type="number" value="" phacehorlder="00.00"/>
			    <label class="mdl-textfield__label" for="GA_iptCompletado">Completado en %</label>
			    <span class="mdl-textfield__error GA_iptCompletado">Ingrese el porcentaje</span>
			  </div>
		  </div>
		  <div class="mdl-cell mdl-cell--6-col mdl-cell--middle">
		  	<label class="mdl-typography--caption">Color representativo:</label>
			  <div id="GA_iptColorActividadContenido"></div>
			  <input type="hidden" name="GA_iptColorActividad" id="GA_iptColorActividad" value="#2e86c1" />
		  </div>
		</div>
	</div>
	<div class="mdl-cell mdl-cell--6-col">
		<div class="mdl-grid">			
			<div class="mdl-cell mdl-cell--12-col">
			  <input class="mdl-textfield__input" name="GA_iptUsuario" id="GA_iptUsuario" type="text" value="" />
		  </div>
			<div class="mdl-cell mdl-cell--12-col" id="GA_cntListaInvitados">
				<p class="mdl-color-emergencia-_ext GA_iptInvitados"></p>
			</div>
		</div>
	</div>
</form>