{% if tipo == 'nuevo' %}
	<form name="CD_frmAgregarDocumentosCargo" id="CD_frmAgregarDocumentosCargo" method="POST" action="/documentos/wsg/procesos-registro-cargo/agregar-documento-cargo/">
{% else %}
	<form name="CD_frmAgregarDocumentosCargo" id="CD_frmAgregarDocumentosCargo" method="POST" action="/documentos/wsg/procesos-modificar-cargo/agregar-documento-cargo/">
{% endif %}
	  <div class="mdl-cell mdl-cell--12-col"> 
	    <div id="gridListadoDocumentosParaCargo" class="k-grid-resizable-_ext"></div>
	    <input type="hidden" name="CD_iptIdsDocumentos" id="CD_iptIdsDocumentos" value="" />
	    {% if idDocumentoCargo != '' %}
	    <input type="hidden" name="CD_iptIdDocumentoCargo" id="CD_iptIdDocumentoCargo" value="{{ idDocumentoCargo }}" />
	    {% endif %}
	  </div>
	</form>
