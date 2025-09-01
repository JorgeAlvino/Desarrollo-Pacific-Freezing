<form class="mdl-grid" name="LO_frmDesaprobarOrdenPago" id="LO_frmDesaprobarOrdenPago" action="/programacion/wsg/procesos-listado-ordenes-pago/desaprobar-orden-pago" method="POST">
	
	<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
    	<input type="hidden" name="LO_idOrdenPago" id="LO_idOrdenPago" value="{{ idOrdenPago }}" />
      <textarea class="mdl-textfield__input" type="text" rows= "3"  name="LO_motivo" id="LO_motivo" ></textarea>
      <label class="mdl-textfield__label" for="LO_motivo">Motivo de desaprobación</label>
      <span class="mdl-textfield__error">Ingrese el motivo</span>
    </div>
  </div>

</form>