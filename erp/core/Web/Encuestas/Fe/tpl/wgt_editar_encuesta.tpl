<form class="mdl-grid mdl-form-_ext" name="frm" id="LE_frmEditarEncuesta" action="/encuestas/wsg/procesos-listado-encuestas/editar-encuesta" method="post">    
  <input type="hidden" name="LE_iptIdEncuestaEdit" value="{{ rsEncuesta['enc_id'] }}">  

  <div class="mdl-cell mdl-cell--12-col">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <input class="mdl-textfield__input" name="LE_iptPregunta1Edit" id="LE_iptPregunta1Edit" type="text" value="{{ rsEncuesta['enc_pregunta_1'] }}">
      <label class="mdl-textfield__label" for="LE_iptPregunta1Edit">¿Cuál es tu temperatura corporal?</label>
      <span class="mdl-textfield__error">Ingrese la temperatura</span>
    </div>
  </div>

</form>