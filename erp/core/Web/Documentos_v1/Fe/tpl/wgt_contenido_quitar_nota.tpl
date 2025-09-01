<form class="mdl-grid" name="QN_frmQuitarNota" id="QN_frmQuitarNota" action="/documentos/wsg/procesos-listado-documento/quitar-nota" method="POST">
    <input type="hidden" name="QN_iptIdDocumento" value="{{ rsDcnDocumento['dcu_id'] }}">
    <input type="hidden" name="QN_iptIdDocumentoNota" value="{{ rsDcnDocumentoNota['dcu_id'] }}">

    {% if rsDcnDocumentoNota['dcu_tnc_id'] == 13 %}
        <input type="hidden" name="QN_iptRespuesta" value="13">
        <h5>Está por quitar una nota de crédito por corrección del monto neto pendiente de pago y/o la(s) fechas(s) de vencimiento del pago 
            único o de las cuotas y/o los montos correspondientes a cada cuota. Luego de quitarlo, el documento afectado
            mantendrá su estado actual y la nota de crédito estará en estado <strong>APROBADO</strong>. </h5>
    {% elseif rsDcnDocumentoNota['dcu_tnc_id'] >= 4 or rsDcnDocumentoNota['dcu_tnd_id'] != '' %}
        <input type="hidden" name="QN_iptRespuesta" value="1">

        <div class="mdl-cell mdl-cell--6-col">
            <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                <input class="mdl-textfield__input" name="QN_iptImportePorAfectar" id="QN_iptImportePorAfectar" type="text" value="{{ rsDcnDocumento['dcu_importe'] }}" readonly>
                <label class="mdl-textfield__label" for="QN_iptImportePorAfectar">Importe por afectar</label>
                <span class="mdl-textfield__error">Ingrese el importe</span>
            </div>
        </div>

        <div class="mdl-cell mdl-cell--6-col">
            <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                <input class="mdl-textfield__input" name="QN_iptImporteTotalNota" id="QN_iptImporteTotalNota" type="text" value="{{ rsDcnDocumentoNota['dcu_importe'] }}" readonly>
                <label class="mdl-textfield__label" for="QN_iptImporteTotalNota">Importe total nota</label>
                <span class="mdl-textfield__error">Ingrese el importe</span>
            </div>
        </div>

        <div class="mdl-cell mdl-cell--6-col">
            <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                <input class="mdl-textfield__input" name="QN_iptMontoAplicado" id="QN_iptMontoAplicado" type="text" value="{{ rsDcnDocumentoNota['dcu_importe_aplicado'] }}" readonly>
                <label class="mdl-textfield__label" for="QN_iptMontoAplicado">Monto aplicado</label>
                <span class="mdl-textfield__error">Ingrese el importe</span>
            </div>
        </div>
    {% elseif rsDcnDocumentoNota['dcu_tnc_id'] == 1 or rsDcnDocumentoNota['dcu_tnc_id'] == 2 %}
        <input type="hidden" name="QN_iptRespuesta" value="1">

        <div class="mdl-cell mdl-cell--6-col">
            <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                <input class="mdl-textfield__input" name="QN_iptImportePorAfectar" id="QN_iptImportePorAfectar" type="text" value="{{ rsDcnDocumento['dcu_importe'] }}" readonly>
                <label class="mdl-textfield__label" for="QN_iptImportePorAfectar">Importe por afectar</label>
                <span class="mdl-textfield__error">Ingrese el importe</span>
            </div>
        </div>

        <div class="mdl-cell mdl-cell--6-col">
            <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                <input class="mdl-textfield__input" name="QN_iptImporteTotalNota" id="QN_iptImporteTotalNota" type="text" value="{{ rsDcnDocumentoNota['dcu_importe'] }}" readonly>
                <label class="mdl-textfield__label" for="QN_iptImporteTotalNota">Importe total nota</label>
                <span class="mdl-textfield__error">Ingrese el importe</span>
            </div>
        </div>

        <div class="mdl-cell mdl-cell--6-col">
            <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                <input class="mdl-textfield__input" name="QN_iptMontoAplicado" id="QN_iptMontoAplicado" type="text" value="{{ rsDcnDocumentoNota['dcu_importe_aplicado'] }}" readonly>
                <label class="mdl-textfield__label" for="QN_iptMontoAplicado">Monto aplicado</label>
                <span class="mdl-textfield__error">Ingrese el importe</span>
            </div>
        </div>
    {% elseif rsDcnDocumentoNota['dcu_tnc_id'] == 3 %}
        <input type="hidden" name="QN_iptRespuesta" value="3">
        <h5>Está por quitar una nota de crédito por corrección en la descripción. Luego de quitarlo, el documento afectado
            mantendrá su estado actual y la nota de crédito estará en estado <strong>APROBADO</strong>. </h5>
    {% endif %}
</form>