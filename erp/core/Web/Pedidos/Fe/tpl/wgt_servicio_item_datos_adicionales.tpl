<form class="mdl-grid" name="frm" id="OA_frmDatosAdicionales" action="/pedidos/wsg/procesos-orden-servicio/guardar-servicio-item-datos-adicionales" method="POST">
  <input type="hidden" name="idProducto" value="{{idProducto}}">	
  <div class="mdl-cell mdl-cell--6-col" id="OS_cntImagenes">
  	<input name="OS_iptImagen" id="OS_iptImagen" type="file" />
  </div>
  <div class="mdl-cell mdl-cell--6-col">
    <table class="mdl-data-table mdl-js-data-table" width="100%" id="cntTableListaImagenes">
      <tbody>
      {%for imagen in listaImagenes %}
        <tr>
          <td class="mdl-data-table__cell--non-numeric"><img src="/svc/img/60x30/tmp_{{imagen['nombre_n']}}.{{imagen['extension']}}" alt="" /></td>
          <td>
            <a class="mdl-button mdl-js-button mdl-button--icon" href="/svc/img/full/tmp_{{imagen['nombre_n']}}.{{imagen['extension']}}" data-imagen="{{imagen['nombre_n']}}.{{imagen['extension']}}" target="_blank">
              <i class="material-icons">zoom_in</i>
            </a>
            <a class="mdl-button mdl-js-button mdl-button--icon OS_btnBorrarImagen" data-nombreimagen="{{imagen['nombre_n']}}.{{imagen['extension']}}">
              <i class="material-icons">delete</i>
            </a>
          </td>
        </tr>
        {%endfor%}
      </tbody>
    </table>
  </div>
</form>