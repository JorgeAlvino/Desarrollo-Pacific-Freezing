<form class="mdl-grid" name="frm" id="RD_frmCambiarTipoDocumento" action="/facturacion/wsg/procesos-registro-documento/guardar-tipo-documento" method="POST">
  <div class="mdl-cell mdl-cell--12-col">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <select class="mdl-textfield__input" name="RD_iptTipoDocumento" id="RD_iptTipoDocumento">                                  
      {% for tipoDocumento in rsFctTipoDocumento %}
        <option value="{{ tipoDocumento['tdd_id'] }}"{%if idTipoDocumento == tipoDocumento['tdd_id']%} selected="selected"{%endif%}>{{ tipoDocumento['tdd_nombre'] }}</option>
      {% endfor %}
      </select>
      <label class="mdl-textfield__label" for="RD_iptTipoDocumento">Tipo documento electrónico</label>
      <span class="mdl-textfield__error">Seleccione el tipo documento electrónico</span>
    </div>
  </div>
</form>