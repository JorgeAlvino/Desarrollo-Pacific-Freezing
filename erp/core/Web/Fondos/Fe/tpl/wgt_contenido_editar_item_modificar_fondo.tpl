<form class="mdl-grid mdl-form-_ext" name="frm" id="MF_frmModificarFondoEditarItem" action="/fondos/wsg/procesos-modificar-fondo/editar-item-fondo-modificar-fondo" method="post">
  <input type="hidden" name="MF_iptIdItemEdit" value="{{ idItem }}">
 
  <div class="mdl-cell mdl-cell--8-col">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <input class="mdl-textfield__input" name="MF_iptMotivoEdit" id="MF_iptMotivoEdit" type="text" value="{{ itemFondo['fod_motivo'] }}">
      <label class="mdl-textfield__label" for="MF_iptMotivoEdit">Motivo de la solicitud</label>
      <span class="mdl-textfield__error">Ingrese el motivo</span>
    </div>
  </div>

  <div class="mdl-cell mdl-cell--4-col">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <input class="mdl-textfield__input" name="MF_iptMontoEstimadoEdit" id="MF_iptMontoEstimadoEdit" type="text" value="{{ itemFondo['fod_monto_estimado'] }}">
      <label class="mdl-textfield__label" for="MF_iptMontoEstimadoEdit">Monto de la solicitud</label>
      <span class="mdl-textfield__error">Ingrese el monto</span>
    </div>
  </div>

</form>
