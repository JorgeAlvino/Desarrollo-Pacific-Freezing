<tbody>
  {%for imagen in listaImagenes%}
  <tr>
    <td class="mdl-data-table__cell--non-numeric"><img src="/svc/img/60x30/pda_pda-{{imagen['pda_id']}}" alt="{{imagen['pda_nombre_antiguo']}}" /></td>
      <td>
        <a class="mdl-button mdl-js-button mdl-button--icon" href="/svc/img/full/pda_pda-{{imagen['pda_id']}}" data-imagen="{{imagen['nombre_a']}}" target="_blank">
          <i class="material-icons">zoom_in</i>
        </a>
        <a class="mdl-button mdl-js-button mdl-button--icon MO_btnBorrarImagen" data-iddatoadicional="{{imagen['pda_id']}}">
          <i class="material-icons">delete</i>
        </a>
      </td>
    </tr>
  {%endfor%}
</tbody>