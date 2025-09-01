<form name="CD_frmRecepcionarDocumentosCargo" id="CD_frmRecepcionarDocumentosCargo" method="POST" action="/documentos/wsg/procesos-listado-cargo-documento/recepcionar-cargo-documento/">

	<div class="mdl-cell mdl-cell--12-col"> 
		<div id="gridListadoDocumentosDelCargo" class="k-grid-resizable-_ext"></div>
	  <input type="hidden" name="CD_iptIdsDocumentos" id="CD_iptIdsDocumentos" value="" />
	  {% if idDocumentoCargo != '' %}
	  <input type="hidden" name="CD_iptIdDocumentoCargo" id="CD_iptIdDocumentoCargo" value="{{ idDocumentoCargo }}" />
	  {% endif %}
	</div>

</form>
