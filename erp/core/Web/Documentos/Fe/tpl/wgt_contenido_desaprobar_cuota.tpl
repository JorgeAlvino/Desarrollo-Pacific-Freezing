<form class="mdl-grid" name="LC_frmDesaprobarCuota" id="LC_frmDesaprobarCuota" action="/documentos/wsg/procesos-listado-documento-cuota/desaprobar-cuota" method="POST">
	
	<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
    	<input type="hidden" name="LC_idCuota" id="LC_idCuota" value="{{ idCuota }}" />
      <textarea class="mdl-textfield__input" type="text" rows= "3"  name="LC_motivo" id="LC_motivo" ></textarea>
      <label class="mdl-textfield__label" for="LC_motivo">Motivo</label>
      <span class="mdl-textfield__error">Ingrese el motivo</span>
    </div>
  </div>

</form>