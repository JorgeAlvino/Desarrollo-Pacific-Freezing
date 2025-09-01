{% if msjError != '' %}
	<div class="mdl-cell mdl-cell--12-col mdl-cell--84-col-tablet mdl-cell--4-col-phone">
		<p>{{ msjError }}</p>
	</div>
{% else %}
<form name="FE_frmAprobarDocumento" id="FE_frmAprobarDocumento" method="POST" action="/facturacion/wsg/procesos-listado-documento/aprobar-documento">	
  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
  	<P>Seleccione la fecha con la cual saldrá la "<strong>fecha de emisión</strong>" del documento.</P>
  </div>
  <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <input class="mdl-textfield__input" name="FE_iptFechaEmision" id="FE_iptFechaEmision" type="text" value="{{ fechaEmision }}">
      <label class="mdl-textfield__label" for="FE_iptFechaEmision">Fecha del Emision</label>
      <span class="mdl-textfield__error">Seleccione la fecha de la orden</span>
    </div>
  </div>
  <input type="hidden" name="FE_iptFechaEmisionFormatMin" id="FE_iptFechaEmisionFormatMin" value="{{ fechaEmisionFormatMin }}">
  <input type="hidden" name="FE_iptIdDocumento" id="FE_iptIdDocumento" value="{{ rsFctDocumento['doc_id'] }}">
</form>

{% endif %}