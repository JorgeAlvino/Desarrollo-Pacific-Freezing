<tbody>
  {%for archivo in listaArchivos%}
  <tr>
    <td class="mdl-data-table__cell--non-numeric"><small>{{ archivo['pda_nombre_antiguo']}}.{{archivo['pda_extension']}}</small></td>
      <td>
        <a class="mdl-button mdl-js-button mdl-button--icon" href="/svc/get-file/file-pda-pda_{{archivo['pda_id']}}.{{archivo['pda_extension']}}/{{ archivo['pda_nombre_antiguo']}}" data-imagen="{{archivo['pda_nombre_antiguo']}}.{{archivo['pda_extension']}}" target="_blank">
          <i class="material-icons">zoom_in</i>
        </a>
        <a class="mdl-button mdl-js-button mdl-button--icon MO_btnBorrarArchivo" data-iddatoadicional="{{archivo['pda_id']}}">
          <i class="material-icons">delete</i>
        </a>
      </td>
    </tr>
  {%endfor%}
</tbody>