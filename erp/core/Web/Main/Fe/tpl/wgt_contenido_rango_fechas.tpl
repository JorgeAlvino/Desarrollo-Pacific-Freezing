<form class="mdl-grid mdl-grid--no-spacing" name="GA_frmRangoFechas" id="GA_frmRangoFechas" method="POST" action="/main/wsg/procesos-listado-actividad/asignar-rango-fechas">		
	<div class="mdl-cell mdl-cell--4-col">
		<div class="mdl-grid">
			<div class="mdl-cell mdl-cell--12-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
					<input class="mdl-textfield__input" name="GA_iptFechaRangoInicio" id="GA_iptFechaRangoInicio" type="text" value="{{ rangoFechas['fecha_inicio'] }}">
					<label class="mdl-textfield__label" for="GA_iptFechaRangoInicio">Fecha de inicio</label>
				  <span class="mdl-textfield__error GA_iptFechaRangoInicio">Ingrese fecha inicio</span>
				</div>
			</div>
		</div>
	</div>
	<div class="mdl-cell mdl-cell--4-col">
		<div class="mdl-grid">
			<div class="mdl-cell mdl-cell--12-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
					<input class="mdl-textfield__input" name="GA_iptFechaRangoFin" id="GA_iptFechaRangoFin" type="text" value="{{ rangoFechas['fecha_fin'] }}">
					<label class="mdl-textfield__label" for="GA_iptFechaRangoFin">Fecha de fin</label>
				  <span class="mdl-textfield__error GA_iptFechaRangoFin">Ingrese fecha fin</span>
				</div>
			</div>
		</div>
	</div>
	<div class="mdl-cell mdl-cell--4-col">
		<div class="mdl-grid">
			<div class="mdl-cell mdl-cell--12-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
					<input class="mdl-textfield__input" name="GA_iptFechaRangoPrincipal" id="GA_iptFechaRangoPrincipal" type="text" value="{{ rangoFechas['fecha_principal'] }}">
					<label class="mdl-textfield__label" for="GA_iptFechaRangoPrincipal">Fecha principal</label>
				  <span class="mdl-textfield__error GA_iptFechaRangoPrincipal">Ingrese fecha principal</span>
				</div>
			</div>
		</div>
	</div>
</form>