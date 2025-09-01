<form class="mdl-grid" name="LF_frmDesaprobarFondo" id="LF_frmDesaprobarFondo" action="/fondos/wsg/procesos-listado-fondos/desaprobar-fondo" method="POST">
	
	<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
    	<input type="hidden" name="LF_idFondo" id="LF_idFondo" value="{{ idFondo }}" />
      <textarea class="mdl-textfield__input" type="text" rows= "3"  name="LF_motivo" id="LF_motivo" ></textarea>
      <label class="mdl-textfield__label" for="LF_motivo">Motivo</label>
      <span class="mdl-textfield__error">Ingrese el motivo</span>
    </div>
  </div>

</form>