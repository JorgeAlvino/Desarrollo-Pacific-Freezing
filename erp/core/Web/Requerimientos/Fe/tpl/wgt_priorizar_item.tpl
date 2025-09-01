<form class="mdl-grid" name="frm" id="RR_frmPriorizarItem" action="/requerimientos/wsg/procesos-repositorio-articulos/priorizar-item-asignar" method="POST">
	<input type="hidden" name="RR_iptIdPeriodo" value="{{ rsPeriodoSemana['pds_id'] }}" />
	<input type="hidden" name="RR_iptIdPedido" value="{{ idPedido }}" />
	<input type="hidden" name="RR_iptIdPedidoDetalle" value="{{ idPedidoDetalle }}" />
	<div class="mdl-cell mdl-cell--12-col">
		{#<h5>Asignar a la semana {{ rsPeriodoSemana['pds_numero'] }}	({{rsPeriodoSemana['pds_fecha_inicio_format']}} - {{rsPeriodoSemana['pds_fecha_fin_format']}})</h5>#}
		<h5>Asignar a la semana {{ rsPeriodoSemanaTrabajo['pds_numero'] }}	({{rsPeriodoSemanaTrabajo['pds_fecha_inicio_format']}} - {{rsPeriodoSemanaTrabajo['pds_fecha_fin_format']}})</h5>
	</div>
	<div class="mdl-cell mdl-cell--12-col">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">            
      <textarea class="mdl-textfield__input" type="text" rows= "3"  name="RR_iptMotivoPrioridad" id="RR_iptMotivoPrioridad" ></textarea>
      <label class="mdl-textfield__label" for="RR_iptMotivoPrioridad">Motivo por el cual da prioridad al item</label>
  	  <span class="mdl-textfield__error">Ingrese el motivo</span>
    </div>
  </div>
</form>