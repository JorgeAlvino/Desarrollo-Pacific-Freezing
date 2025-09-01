<form class="mdl-grid mdl-form-_ext" name="frm" id="RD_frmRegistroDocumentoEditarItem" action="/documentos/wsg/procesos-registro-documento/editar-item-documento" method="post">    
  <input type="hidden" name="RD_iptIdItemEdit" value="{{ idItem }}">  

  <div class="mdl-cell mdl-cell--8-col">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <input class="mdl-textfield__input" name="RD_iptMovilidadDestinoEdit" id="RD_iptMovilidadDestinoEdit" type="text" value="{{ itemDocumento['destino'] }}">
      <label class="mdl-textfield__label" for="RD_iptMovilidadDestinoEdit">Destino</label>
      <span class="mdl-textfield__error">Ingrese el destino</span>
    </div>
  </div>

  <div class="mdl-cell mdl-cell--8-col">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <input class="mdl-textfield__input" name="RD_iptMovilidadMotivoEdit" id="RD_iptMovilidadMotivoEdit" type="text" value="{{ itemDocumento['motivo_desplazamiento'] }}">
      <label class="mdl-textfield__label" for="RD_iptMovilidadMotivoEdit">Motivo de desplazamiento</label>
      <span class="mdl-textfield__error">Ingrese el motivo</span>
    </div>
  </div>

  <div class="mdl-cell mdl-cell--8-col">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <input class="mdl-textfield__input" name="RD_iptMovilidadImporteEdit" id="RD_iptMovilidadImporteEdit" type="text" value="{{ itemDocumento['importe_gastado'] }}">
      <label class="mdl-textfield__label" for="RD_iptMovilidadImporteEdit">Importe</label>
      <span class="mdl-textfield__error">Ingrese el importe</span>
    </div>
  </div>

</form>