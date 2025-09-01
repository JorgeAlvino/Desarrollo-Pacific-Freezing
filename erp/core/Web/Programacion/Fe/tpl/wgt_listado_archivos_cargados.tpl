<tbody>
  {%for archivo in archivosOrdenPago%}
  <tr>
    <td class="mdl-data-table__cell--non-numeric"><small>{{archivo['nombre']}}.{{archivo['extension']}}</small></td>
    <td>
      <a class="mdl-button mdl-js-button mdl-button--icon" href="/svc/get-file/pagos-tmp-comprobantes-{{archivo['file']}}/{{archivo['nombre']}}.{{archivo['extension']}}" data-nombrearchivo="{{archivo['file']}}" target="_blank">
        <i class="material-icons">get_app</i>
      </a>
      <a class="mdl-button mdl-js-button mdl-button--icon LO_btnBorrarArchivo" data-nombrearchivo="{{archivo['file']}}">
        <i class="material-icons">delete</i>
      </a>
    </td>
  </tr>
  {%endfor%}
</tbody>