<form class="mdl-form-_ext" name="frm" id="LP_frmActualizarTipoPedido" action="/pedidos/wsg/procesos-listado-pedido/actualizar-tipo-pedido" method="post">    
  <input type="hidden" name="LP_iptTipoPedido" value="{{ tipoPedido }}">
  <input type="hidden" name="LP_iptIdPedido" value="{{ idPedido }}">
  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-grid">
    <div class="mdl-cell mdl-cell--12-col">Esta por cambiar el tipo de atención del pedido. ¿Desea proceder con la acción?.</div>
  {% if tipoPedido != 1 %}  
    <div class="mdl-cell mdl-cell--12-col">
      <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
        <textarea class="mdl-textfield__input" name="LP_iptMotivoPedido" id="LP_iptMotivoPedido" rows=>{{ motivoPedido }}</textarea>
        <label class="mdl-textfield__label" for="LP_iptMotivoPedido">Motivo de pedido</label>
        <span class="mdl-textfield__error">Ingrese el motivo del pedido</span>
      </div>
    </div>
  {% endif %}
  </div>
</form>