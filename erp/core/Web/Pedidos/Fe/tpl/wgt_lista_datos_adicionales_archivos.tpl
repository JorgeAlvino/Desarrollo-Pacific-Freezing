<tbody>
  {%for archivo in datosProducto['archivos']%}
  <tr>
    <td class="mdl-data-table__cell--non-numeric"><small>{{archivo['nombre_a']}}.{{archivo['extension']}}</small></td>
    <td>
      <a class="mdl-button mdl-js-button mdl-button--icon" href="/svc/get-file/file-tmp-{{archivo['nombre_n']}}.{{archivo['extension']}}/{{archivo['nombre_a']}}" data-nombrearchivo="{{archivo['nombre_n']}}.{{archivo['extension']}}" target="_blank">
        <i class="material-icons">get_app</i>
      </a>
      <a class="mdl-button mdl-js-button mdl-button--icon OA_btnBorrarArchivo" data-nombrearchivo="{{archivo['nombre_n']}}.{{archivo['extension']}}" data-idproducto="{{archivo['idProducto']}}" data-idcolaborador="{{archivo['idColaborador']}}">
        <i class="material-icons">delete</i>
      </a>
    </td>
  </tr>
  {%endfor%}
</tbody>