<form class="mdl-grid mdl-form-_ext" name="frm" id="MD_frmModificarDocumentoEditarItem" action="/documentos/wsg/procesos-modificar-documento/editar-item-modificar-documento" method="post">    
  <input type="hidden" name="MD_iptIdItemEdit" value="{{ idItem }}">  

  <div class="mdl-cell mdl-cell--12-col">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <input class="mdl-textfield__input" name="MD_iptMovilidadDestinoEdit" id="MD_iptMovilidadDestinoEdit" type="text" value="{{ itemDocumento['ddd_movilidad_destino'] }}">
      <label class="mdl-textfield__label" for="MD_iptMovilidadDestinoEdit">Destino</label>
      <span class="mdl-textfield__error">Ingrese el destino</span>
    </div>
  </div>

  <div class="mdl-cell mdl-cell--12-col">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <input class="mdl-textfield__input" name="MD_iptMovilidadMotivoEdit" id="MD_iptMovilidadMotivoEdit" type="text" value="{{ itemDocumento['ddd_movilidad_motivo_desplazamiento'] }}">
      <label class="mdl-textfield__label" for="MD_iptMovilidadMotivoEdit">Motivo de desplazamiento</label>
      <span class="mdl-textfield__error">Ingrese el motivo</span>
    </div>
  </div>

  <div class="mdl-cell mdl-cell--6-col">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <input class="mdl-textfield__input" name="MD_iptMovilidadImporteEdit" id="MD_iptMovilidadImporteEdit" type="text" value="{{ itemDocumento['ddd_movilidad_importe_gastado'] }}">
      <label class="mdl-textfield__label" for="MD_iptMovilidadImporteEdit">Importe</label>
      <span class="mdl-textfield__error">Ingrese el importe</span>
    </div>
  </div>

</form>