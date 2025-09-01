<form class="mdl-grid" name="frm" id="MS_frmDatosAdicionales" action="/pedidos/wsg/procesos-modificar-orden-servicio/guardar-servicio-item-datos-adicionales" method="POST">
  <input type="hidden" name="MS_iptIdItem" value="{{idItem}}">	
  <div class="mdl-cell mdl-cell--6-col" id="MS_cntImagenes">
  	<input name="MS_iptImagen" id="MS_iptImagen" type="file" />
  </div>
  <div class="mdl-cell mdl-cell--6-col">
    <table class="mdl-data-table mdl-js-data-table" width="100%" id="cntTableListaImagenes">
      <tbody>
      {%for imagen in rsImagenes %}
        <tr>
          <td class="mdl-data-table__cell--non-numeric"><img src="/svc/img/60x30/sda_sda-{{imagen['sda_id']}}.{{imagen['sda_extension']}}" alt="" /></td>
          <td>
            <a class="mdl-button mdl-js-button mdl-button--icon" href="/svc/img/full/sda_sda-{{imagen['sda_id']}}.{{imagen['sda_extension']}}" data-imagen="{{imagen['sda_nombre_antiguo']}}.{{imagen['sda_extension']}}" target="_blank">
              <i class="material-icons">zoom_in</i>
            </a>
            <a class="mdl-button mdl-js-button mdl-button--icon MS_btnBorrarImagen" data-nombreimagen="{{imagen['sda_id']}}.{{imagen['sda_extension']}}" data-id="{{imagen['sda_id']}}">
              <i class="material-icons">delete</i>
            </a>
          </td>
        </tr>
        {%endfor%}
      </tbody>
    </table>
  </div>
</form>