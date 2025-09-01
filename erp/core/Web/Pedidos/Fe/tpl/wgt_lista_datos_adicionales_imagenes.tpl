<tbody>
  {%for imagen in datosProducto['imagenes']%}
  <tr>
    <td class="mdl-data-table__cell--non-numeric"><img src="/svc/img/60x30/tmp_{{imagen['nombre_n']}}.{{imagen['extension']}}" alt="" /></td>
    <td>
      <a class="mdl-button mdl-js-button mdl-button--icon" href="/svc/img/full/tmp_{{imagen['nombre_n']}}.{{imagen['extension']}}" data-imagen="{{imagen['nombre_n']}}.{{imagen['extension']}}" target="_blank">
        <i class="material-icons">zoom_in</i>
      </a>
      <a class="mdl-button mdl-js-button mdl-button--icon OA_btnBorrarImagen" data-nombreimagen="{{imagen['nombre_a']}}.{{imagen['extension']}}" data-idproducto="{{imagen['idProducto']}}" data-idcolaborador="{{imagen['idColaborador']}}">
        <i class="material-icons">delete</i>
      </a>
    </td>
  </tr>
  {%endfor%}
</tbody>