{% if modificacion == 0 %}
  <table class="mdl-data-table mdl-js-data-table mdl-data-table-w100p-_ext">
    <thead>
      <tr>
        <th>&nbsp;</th>
        <th class="mdl-data-table__cell--non-numeric">Nro</th>
        <th class="mdl-data-table__cell--non-numeric">Producto - Servicio</th>
        <th class="mdl-data-table__cell--non-numeric">Und. Med.</th>
        <th class="mdl-data-table__cell--non-numeric">Afectación IGV</th>
        <th class="mdl-data-table__cell--non-numeric">Canitdad</th>
        <th class="mdl-data-table__cell--non-numeric">Val. Unit.</th>
        <th class="mdl-data-table__cell--non-numeric">Sub Total</th>
        <th class="mdl-data-table__cell--non-numeric">Total</th>
      </tr>
    </thead>
    <tbody>
    {% if listadoItems != '' %}
      {% for item in listadoItems %}
      <tr>
        <td><button class="mdl-button mdl-js-button mdl-button--icon mdl-button--colored RD_btnQuitarItem" data-item="{{ item['index'] }}"><i class="material-icons">clear</i></button></td>
        <td class="mdl-data-table__cell--non-numeric">{{ loop.index }}</td>
        <td class="mdl-data-table__cell--non-numeric">
          {{ item['item_producto_servicio'] }}
          {% if item['item_codigo_sunat'] != '' %}
          <br />
          <small>{{ item['item_codigo_sunat'] }}: {{ item['item_codigo_sunat_descripcion'] }}</small>
          {% endif %}
          {% if item['item_detalle_adicional'] != '' %}
            <br />
            <i>{{ item['item_detalle_adicional'] }}</i>
          {% endif %}
        </td>
        <td class="mdl-data-table__cell--non-numeric">{{ item['item_unidad_medida_descripcion'] }}</td>
        <td class="mdl-data-table__cell--non-numeric">{{ item['item_afectacion_igv_descripcion'] }}</td>
        <td>{{ item['item_cantidad'] }}</td>
        <td>{{ item['item_valor_unitario'] }}</td>
        <td>{{ item['item_sub_total'] }}</td>
        <td>{{ item['item_total'] }}</td>
      </tr>
      {% endfor %}
    {% else %}
      <tr>
        <td>---</td>
        <td>---</td>
        <td>---</td>
        <td>---</td>
        <td>---</td>
        <td>---</td>
        <td>---</td>
        <td>---</td>
        <td>---</td>
      </tr>
    {% endif %}
    </tbody>
  </table>
{% elseif modificacion == 1 %}
  <table class="mdl-data-table mdl-js-data-table mdl-data-table-w100p-_ext">
    <thead>
      <tr>
        <th>&nbsp;</th>
        <th class="mdl-data-table__cell--non-numeric">Nro</th>
        <th class="mdl-data-table__cell--non-numeric">Producto - Servicio</th>
        <th class="mdl-data-table__cell--non-numeric">Und. Med.</th>
        <th class="mdl-data-table__cell--non-numeric">Afectación IGV</th>
        <th class="mdl-data-table__cell--non-numeric">Canitdad</th>
        <th class="mdl-data-table__cell--non-numeric">Val. Unit.</th>
        <th class="mdl-data-table__cell--non-numeric">Sub Total</th>
        <th class="mdl-data-table__cell--non-numeric">Total</th>
      </tr>
    </thead>
    <tbody>
    {% if listadoItems != '' %}
      {% for item in listadoItems %}
      <tr>
        <td><button class="mdl-button mdl-js-button mdl-button--icon mdl-button--colored RD_btnEditarItem" data-item="{{ item['dod_id'] }}"><i class="material-icons">edit</i></button><button class="mdl-button mdl-js-button mdl-button--icon mdl-button--colored RD_btnQuitarItem" data-item="{{ item['dod_id'] }}"><i class="material-icons">clear</i></button></td>
        <td class="mdl-data-table__cell--non-numeric">{{ loop.index }}</td>
        <td class="mdl-data-table__cell--non-numeric">
          {{ item['dod_art_descripcion'] }}
          {% if item['item_codigo_sunat'] != '' %}
          <br />
          <small>{{ item['item_codigo_sunat'] }}: {{ item['item_codigo_sunat_descripcion'] }}</small>
          {% endif %}
          {% if item['dod_adicional'] != '' %}
            <br />
            <i>{{ item['dod_adicional'] }}</i>
          {% endif %}
        </td>
        <td class="mdl-data-table__cell--non-numeric">{{ item['tun_descripcion'] }}</td>
        <td class="mdl-data-table__cell--non-numeric">{{ item['tai_descripcion'] }}</td>
        <td>{{ item['dod_cantidad'] }}</td>
        <td>{{ item['dod_valor_unitario'] }}</td>
        <td>{{ item['dod_sub_total'] }}</td>
        <td>{{ item['dod_total'] }}</td>
      </tr>
      {% endfor %}
    {% else %}
      <tr>
        <td>---</td>
        <td>---</td>
        <td>---</td>
        <td>---</td>
        <td>---</td>
        <td>---</td>
        <td>---</td>
        <td>---</td>
        <td>---</td>
      </tr>
    {% endif %}
    </tbody>
  </table>
{% endif %}