<form class="mdl-grid" name="frm" id="RD_frmEditarItemRetencion" action="/retenciones/wsg/procesos-modificar-retencion/actualizar-item" method="POST">
  <input type="hidden" name="RR_iptIdRetencion" id="RR_iptIdRetencion" value="{{ rsFctRetencionDetalle['crd_cre_id'] }}" />  
  <input type="hidden" name="RR_iptIdItemEdit" id="RR_iptIdItemEdit" value="{{ rsFctRetencionDetalle['crd_id'] }}" />  
  <input type="hidden" name="RR_iptTipoMonedaEdit" id="RR_iptTipoMonedaEdit" value="" />
  <input type="hidden" name="RR_iptImporteCambioEdit" id="RR_iptImporteCambioEdit" value="" />

      <div class="mdl-cell mdl-cell--3-col mdl-cell--3-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="RR_iptTipoDocumentoRelacionadoEdit" id="RR_iptTipoDocumentoRelacionadoEdit">                                      
          {% for itemTipoDocumentos in listaTipoDocumentos %}
            <option value="{{ itemTipoDocumentos['tdd_id'] }}"{% if itemTipoDocumentos['tdd_codigo'] == rsFctRetencionDetalle['crd_tdd_id'] %} selected="selected"{% endif %}>{{ itemTipoDocumentos['tdd_nombre'] }}</option>
          {% endfor %}
          </select>
          <label class="mdl-textfield__label" for="RR_iptTipoDocumentoRelacionadoEdit">Tipo Documento</label>
          <span class="mdl-textfield__error">Seleccione un tipo</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--2-col mdl-cell--3-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RR_iptSerieDocumentoRelacionadoEdit" id="RR_iptSerieDocumentoRelacionadoEdit" type="text" value="{{ rsFctRetencionDetalle['crd_serie'] }}">
          <label class="mdl-textfield__label" for="RR_iptSerieDocumentoRelacionadoEdit">Serie Documento</label>
          <span class="mdl-textfield__error">Ingrese la serie</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--2-col mdl-cell--3-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RR_iptNumeroDocumentoRelacionadoEdit" id="RR_iptNumeroDocumentoRelacionadoEdit" type="text" value="{{ rsFctRetencionDetalle['crd_codigo'] }}">
          <label class="mdl-textfield__label" for="RR_iptNumeroDocumentoRelacionadoEdit">Número Documento</label>
          <span class="mdl-textfield__error">Ingrese el número</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input clsDateTimeEdit" name="RR_iptFechaEmisionDocumentoRelacionadoEdit" id="RR_iptFechaEmisionDocumentoRelacionadoEdit" type="text" value="{{ rsFctRetencionDetalle['crd_fecha_emision'] }}">
          <label class="mdl-textfield__label" for="RR_iptFechaEmisionDocumentoRelacionadoEdit">Fecha de Emisión</label>
          <span class="mdl-textfield__error">Seleccione la fecha</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RR_iptImporteTotalDocumentoRelacionadoEdit" id="RR_iptImporteTotalDocumentoRelacionadoEdit" type="text" value="{{ rsFctRetencionDetalle['crd_importe_total'] }}">
          <label class="mdl-textfield__label" for="RR_iptImporteTotalDocumentoRelacionadoEdit">Importe Total</label>
          <span class="mdl-textfield__error">Ingrese el importe</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input clsDateTimeEdit" name="RR_iptFechaPagoDocumentoRelacionadoEdit" id="RR_iptFechaPagoDocumentoRelacionadoEdit" type="text" value="{{ rsFctRetencionDetalle['crd_fecha_pago'] }}">
          <label class="mdl-textfield__label" for="RR_iptFechaPagoDocumentoRelacionadoEdit">Fecha de Pago</label>
          <span class="mdl-textfield__error">Seleccione la fecha</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="RR_iptNroPagoRelacionadoEdit" id="RR_iptNroPagoRelacionadoEdit">
            <option value="1" {% if rsFctRetencionDetalle['crd_numero_pago'] == 1 %}selected="selected"{% endif %}>1</option>
            <option value="2" {% if rsFctRetencionDetalle['crd_numero_pago'] == 2 %}selected="selected"{% endif %}>2</option>
            <option value="3" {% if rsFctRetencionDetalle['crd_numero_pago'] == 3 %}selected="selected"{% endif %}>3</option>
            <option value="4" {% if rsFctRetencionDetalle['crd_numero_pago'] == 4 %}selected="selected"{% endif %}>4</option>
            <option value="5" {% if rsFctRetencionDetalle['crd_numero_pago'] == 5 %}selected="selected"{% endif %}>5</option>
            <option value="6" {% if rsFctRetencionDetalle['crd_numero_pago'] == 6 %}selected="selected"{% endif %}>6</option>
          </select>
          <label class="mdl-textfield__label" for="RR_iptNroPagoRelacionadoEdit">Número de pago</label>
          <span class="mdl-textfield__error">Seleccione un número</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RR_iptImportePagoDocumentoRelacionadoEdit" id="RR_iptImportePagoDocumentoRelacionadoEdit" type="text" value="{{ rsFctRetencionDetalle['crd_importe_pago'] }}">
          <label class="mdl-textfield__label" for="RR_iptImportePagoDocumentoRelacionadoEdit">Importe Pago</label>
          <span class="mdl-textfield__error">Ingrese el importe</span>
        </div>
      </div>

</form>