<tbody>
  {% for voucher in vouchers %}
  <tr>
    <td class="mdl-data-table__cell--non-numeric"><small>{{ voucher['nombre'] }}.{{ voucher['extension'] }}</small></td>
    <td>
      <a class="mdl-button mdl-js-button mdl-button--icon" href="/svc/get-file/pagos-tmp-vouchers-{{voucher['file']}}/{{ voucher['nombre'] }}.{{ voucher['extension'] }}" data-nombrearchivo="{{voucher['file']}}" target="_blank">
        <i class="material-icons">get_app</i>
      </a>
      <a class="mdl-button mdl-js-button mdl-button--icon VO_btnBorrarArchivo" data-nombrearchivo="{{voucher['file']}}">
        <i class="material-icons">delete</i>
      </a>
    </td>
  </tr>
  {%endfor%}
</tbody>