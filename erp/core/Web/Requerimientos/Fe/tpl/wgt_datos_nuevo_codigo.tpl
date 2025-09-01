<input type="hidden" name="AC_iptIdArticulo" id="AC_iptIdArticulo" value="{{ rsArticulo['art_id'] }}" />
<table class="mdl-data-table mdl-js-data-table" width="100%">
  <thead>
    <tr>
      <th class="mdl-data-table__cell--non-numeric">Código</th>
      <th class="mdl-data-table__cell--non-numeric">Producto</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td class="mdl-data-table__cell--non-numeric">{{ rsArticulo['art_codigo'] }}</td>
    {% if rsArticulo['are_alias'] != '' %}
      <td class="mdl-data-table__cell--non-numeric">{{ rsArticulo['are_alias'] }}</td>
    {% else %}
      <td class="mdl-data-table__cell--non-numeric">{{ rsArticulo['art_nombre'] }}</td>
    {% endif %}
    </tr>
  </tbody>
</table>