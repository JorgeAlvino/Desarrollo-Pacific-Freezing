<form class="mdl-grid mdl-form-_ext" name="frm" id="RF_frmRegistroFondoEditarItem" action="/fondos/wsg/procesos-registro-fondo/editar-item-fondo-registro-fondo" method="post">    
    <input type="hidden" name="RF_iptIdItemEdit" value="{{ idItem }}">  

    <div class="mdl-cell mdl-cell--8-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="RF_iptMotivoEdit" id="RF_iptMotivoEdit" type="text" value="{{ itemFondo['motivo'] }}">
            <label class="mdl-textfield__label" for="RF_iptMotivoEdit">Motivo</label>
            <span class="mdl-textfield__error">Ingrese el motivo</span>
        </div>
    </div>

    <div class="mdl-cell mdl-cell--4-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="RF_iptMontoEdit" id="RF_iptMontoEdit" type="text"  value="{{ itemFondo['monto'] }}">
            <label class="mdl-textfield__label" for="RF_iptMontoEdit">Monto</label>
            <span class="mdl-textfield__error">Ingrese el monto</span>
        </div>
    </div>

</form>
