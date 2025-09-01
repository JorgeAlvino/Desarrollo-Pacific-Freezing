<form class="mdl-grid" name="LD_frmDesaprobarAdmDocumentoNuevo" id="LD_frmDesaprobarAdmDocumentoNuevo" action="/documentos/wsg/procesos-listado-documento/desaprobar-adm-documento-nuevo" method="POST">
	
	<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
    	<input type="hidden" name="LD_idDocumento" id="LD_idDocumento" value="{{ idDocumento }}" />
      <textarea class="mdl-textfield__input" type="text" rows= "3"  name="LD_motivo" id="LD_motivo" ></textarea>
      <label class="mdl-textfield__label" for="LD_motivo">Motivo</label>
      <span class="mdl-textfield__error">Ingrese el motivo</span>
    </div>
  </div>

</form>