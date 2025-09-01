<form class="mdl-grid" name="frm" id="RR_frmPosponerItem" action="/requerimientos/wsg/procesos-listado-requerimientos/posponer-item-procesar" method="POST">
	<input type="hidden" name="RR_iptIdRequerimientoDetallePedidoDetalle" value="{{ idRequerimientoDetallePedidoDetalle }}" />
	<div class="mdl-cell mdl-cell--12-col">
		<p>Se van ha posponer el procesamiento de este artículo. ¿Desea proceder con la acción?.</p>
	</div>
	<div class="mdl-cell mdl-cell--12-col">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">            
      <textarea class="mdl-textfield__input" type="text" rows= "3"  name="RR_iptMotivoPosponer" id="RR_iptMotivoPosponer" ></textarea>
      <label class="mdl-textfield__label" for="RR_iptMotivoPosponer">Motivo por el cual pospone el item</label>
  	  <span class="mdl-textfield__error">Ingrese el motivo</span>
    </div>
  </div>
</form>