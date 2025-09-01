<form class="mdl-grid" name="MF_frmModificarFondoCancelarItem" id="MF_frmModificarFondoCancelarItem" action="/fondos/wsg/procesos-modificar-fondo/cancelar-item-fondo" method="POST">
	
	<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
    	<input type="hidden" name="MF_idItemFondo" id="MF_idItemFondo" value="{{ idItemFondo }}" />
      <textarea class="mdl-textfield__input" type="text" rows= "3"  name="MF_iptMotivoCancelacion" id="MF_iptMotivoCancelacion" ></textarea>
      <label class="mdl-textfield__label" for="MF_iptMotivoCancelacion">Motivo</label>
      <span class="mdl-textfield__error">Ingrese el motivo</span>
    </div>
  </div>

</form>