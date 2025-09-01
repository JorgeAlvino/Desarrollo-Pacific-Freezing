<form class="mdl-grid" name="LP_frmCambiarProgramacionPago" id="LP_frmCambiarProgramacionPago" action="/programacion/wsg/procesos-listado-programacion-detalle/cambiar-programacion-pago" method="post">
	
	<input type="hidden" name="LP_iptIdProgramacionItem" id="LP_iptIdProgramacionItem" value="{{ rsPrpProgramacionDetalle['pgd_id'] }}" />

	<div class="mdl-cell mdl-cell--12-col">
  	<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">            
			<textarea class="mdl-textfield__input" type="text" rows= "4"  name="LP_iptMotivo" id="LP_iptMotivo" ></textarea>
			<label class="mdl-textfield__label" for="LP_iptMotivo">Motivo de reprogramación</label>
			<span class="mdl-textfield__error">Ingrese motivo de la reprogramación</span>
		</div>
	</div>

	<div class="mdl-cell mdl-cell--8-col">
		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
		  <select class="mdl-textfield__input" name="LP_iptPeriodoSemana" id="LP_iptPeriodoSemana">
			 	<option value="0">Seleccione...</option>
			{% for itemSemanaPosteriores in rsSemanaPosteriores %}
			  <option value="{{ itemSemanaPosteriores['pdi_id'] }}" {% if rsPrpProgramacionDetalle['pgd_pdi_id'] == itemSemanaPosteriores['pdi_id'] %} style="color: red;" title="Semana de programación" {% endif %}>Semana {{ itemSemanaPosteriores['pdi_numero'] }} ({{ itemSemanaPosteriores['pdi_fecha_inicio_format'] }} - {{ itemSemanaPosteriores['pdi_fecha_fin_format'] }})</option>
			{% endfor %}
		  </select>
		  <label class="mdl-textfield__label" for="LP_iptPeriodoSemana">Semana de programación</label>
		  <span class="mdl-textfield__error">Seleccione una opción</span>
		</div>
	</div>
  
</form>