{% if msjError != '' %}
	<div class="mdl-cell mdl-cell--12-col mdl-cell--84-col-tablet mdl-cell--4-col-phone">
		<p>{{ msjError }}</p>
	</div>
{% else %}
<form name="FE_frmDarBajaDocumento" id="FE_frmDarBajaDocumento" method="POST" action="/facturacion/wsg/procesos-listado-documento/dar-baja-documento">	
  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
  	<P>Esta por dar de baja este documento, esto comunicará a EFACT al termino de las 24 horas.</P>
  </div>
  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <textarea class="mdl-textfield__input" type="text" rows= "4" id="FE_iptMotivoBaja" name="FE_iptMotivoBaja"></textarea>
      <label class="mdl-textfield__label" for="FE_iptMotivoBaja">Motivo de baja</label>
      <span class="mdl-textfield__error">Ingrese el motivo</span>
    </div>
  </div>
  <input type="hidden" name="FE_iptIdDocumento" id="FE_iptIdDocumento" value="{{ rsFctDocumento['doc_id'] }}">
</form>

{% endif %}