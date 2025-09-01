<div class="mdl-grid">
  <div class="mdl-cell mdl-cell--12-col">
    <strong><small>Artículo / Producto / Insumo</small></strong>
    <h5>{{ rsPedidoDetalle['codigo'] }} - {{ rsPedidoDetalle['articulo'] }}</h5>
  </div>
  <div class="mdl-cell mdl-cell--12-col">
    <table class="mdl-data-table mdl-js-data-table mdl-data-table-w100p-_ext">
      <thead>
        <tr>
          <th class="mdl-data-table__cell--non-numeric">Empresa</th>
          <th class="mdl-data-table__cell--non-numeric">Almacén</th>
          <th class="mdl-data-table__cell--non-numeric">U.Medida</th>          
          <th>Precio</th>
          <th>Stock</th>
        </tr>
      </thead>
      <tbody>
      {% for itemStock in rsPedidoDetalle['almacen_actual'] %}
        <tr>
          <td class="mdl-data-table__cell--non-numeric">{{ itemStock['empresa'] }}</td>
          <td class="mdl-data-table__cell--non-numeric">{{ itemStock['organizacion'] }}</td>
          <td class="mdl-data-table__cell--non-numeric">{{ itemStock['unidad_medida'] }}</td>
          <td>{{ itemStock['precio'] }}</td>
          <td>{{ itemStock['stock'] }}</td>
        </tr>
        <tr>
          <td class="mdl-data-table__cell--non-numeric" colspan="5"><strong>Otros almacenes:</strong></td>
        </tr>
      {% endfor %}
      {% for itemStock in rsPedidoDetalle['almacenes'] %}
        <tr>
          <td class="mdl-data-table__cell--non-numeric">{{ itemStock['empresa'] }}</td>
          <td class="mdl-data-table__cell--non-numeric">{{ itemStock['organizacion'] }}</td>
          <td class="mdl-data-table__cell--non-numeric">{{ itemStock['unidad_medida'] }}</td>
          <td>{{ itemStock['precio'] }}</td>
          <td>{{ itemStock['stock'] }}</td>
        </tr>
      {% endfor %}
      </tbody>
    </table>
  </div>
</div>