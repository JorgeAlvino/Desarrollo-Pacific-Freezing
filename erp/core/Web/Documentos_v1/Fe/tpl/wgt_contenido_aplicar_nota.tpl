<form class="mdl-grid" name="AN_frmAplicarNota" id="AN_frmAplicarNota" action="/documentos/wsg/procesos-listado-documento/aplicar-nota" method="POST">
    <input type="hidden" name="AN_iptIdDocumento" value="{{ rsDcnDocumento['dcu_id'] }}">
    <input type="hidden" name="AN_iptIdDocumentoNota" value="{{ rsDcnDocumentoNota['dcu_id'] }}">

    {% if rsDcnDocumentoNota['dcu_tnc_id'] == 13 %}
        <input type="hidden" name="AN_iptRespuesta" value="13">
        <h5>Esta es una nota de crédito por corrección del monto neto pendiente de pago y/o la(s) fechas(s) de vencimiento
            del pago único o de las cuotas y/o los montos correspondientes a cada cuota, de ser el caso. </h5>
    {% elseif rsDcnDocumentoNota['dcu_tnc_id'] >= 4 or rsDcnDocumentoNota['dcu_tnd_id'] != '' %}
        <input type="hidden" name="AN_iptRespuesta" value="1">

        <div class="mdl-cell mdl-cell--6-col">
            <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                <input class="mdl-textfield__input" name="AN_iptImportePorAfectar" id="AN_iptImportePorAfectar" type="text" value="{{ rsDcnDocumento['dcu_importe'] }}" readonly>
                <label class="mdl-textfield__label" for="AN_iptImportePorAfectar">Importe por afectar</label>
                <span class="mdl-textfield__error">Ingrese el importe</span>
            </div>
        </div>

        <div class="mdl-cell mdl-cell--6-col">
            <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                <input class="mdl-textfield__input" name="AN_iptImporteTotalNota" id="AN_iptImporteTotalNota" type="text" value="{{ rsDcnDocumentoNota['dcu_importe'] }}" readonly>
                <label class="mdl-textfield__label" for="AN_iptImporteTotalNota">Importe total nota</label>
                <span class="mdl-textfield__error">Ingrese el importe</span>
            </div>
        </div>

        <div class="mdl-cell mdl-cell--6-col">
            <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                <input class="mdl-textfield__input" name="AN_iptMontoAplicable" id="AN_iptMontoAplicable" type="text" value="{{ rsDcnDocumentoNota['dcu_importe_aplicable'] }}" readonly>
                <label class="mdl-textfield__label" for="AN_iptMontoAplicable">Monto aplicable</label>
                <span class="mdl-textfield__error">Ingrese el importe</span>
            </div>
        </div>

        <div class="mdl-cell mdl-cell--6-col">
            <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                <input class="mdl-textfield__input" name="AN_iptMonto" id="AN_iptMonto" type="text">
                <label class="mdl-textfield__label" for="AN_iptMonto">Monto</label>
                <span class="mdl-textfield__error">Ingrese el importe</span>
            </div>
        </div>
    {% elseif rsDcnDocumentoNota['dcu_tnc_id'] == 1 or rsDcnDocumentoNota['dcu_tnc_id'] == 2 %}
        <input type="hidden" name="AN_iptRespuesta" value="1">

        <div class="mdl-cell mdl-cell--6-col">
            <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                <input class="mdl-textfield__input" name="AN_iptImportePorAfectar" id="AN_iptImportePorAfectar" type="text" value="{{ rsDcnDocumento['dcu_importe'] }}" readonly>
                <label class="mdl-textfield__label" for="AN_iptImportePorAfectar">Importe por afectar</label>
                <span class="mdl-textfield__error">Ingrese el importe</span>
            </div>
        </div>

        <div class="mdl-cell mdl-cell--6-col">
            <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                <input class="mdl-textfield__input" name="AN_iptImporteTotalNota" id="AN_iptImporteTotalNota" type="text" value="{{ rsDcnDocumentoNota['dcu_importe'] }}" readonly>
                <label class="mdl-textfield__label" for="AN_iptImporteTotalNota">Importe total nota</label>
                <span class="mdl-textfield__error">Ingrese el importe</span>
            </div>
        </div>

        <div class="mdl-cell mdl-cell--6-col">
            <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                <input class="mdl-textfield__input" name="AN_iptMontoAplicable" id="AN_iptMontoAplicable" type="text" value="{{ rsDcnDocumentoNota['dcu_importe_aplicable'] }}" readonly>
                <label class="mdl-textfield__label" for="AN_iptMontoAplicable">Monto aplicable</label>
                <span class="mdl-textfield__error">Ingrese el importe</span>
            </div>
        </div>

        <div class="mdl-cell mdl-cell--6-col">
            <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                <input class="mdl-textfield__input" name="AN_iptMonto" id="AN_iptMonto" type="text">
                <label class="mdl-textfield__label" for="AN_iptMonto">Monto</label>
                <span class="mdl-textfield__error">Ingrese el importe</span>
            </div>
        </div>
    {% elseif rsDcnDocumentoNota['dcu_tnc_id'] == 3 %}
        <input type="hidden" name="AN_iptRespuesta" value="3">
        <h5>Esta es una nota de crédito por corrección.</h5>
    {% endif %}
</form>