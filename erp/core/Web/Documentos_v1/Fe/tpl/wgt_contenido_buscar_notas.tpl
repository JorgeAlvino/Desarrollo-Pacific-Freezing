{% if listaNotasDisponibles != '' %}
<table class="mdl-data-table mdl-js-data-table mdl-data-table-w100p-_ext">
  <thead>
    <tr>
      <th class="mdl-data-table__cell--non-numeric" nowrap>TIPO NOTA</th>
      <th class="mdl-data-table__cell--non-numeric" nowrap>CONCEPTO</th>
      <th class="mdl-data-table__cell--non-numeric" nowrap>NÚMERO NOTA</th>
      <th class="mdl-data-table__cell--non-numeric">MONTO</th>
      <th class="mdl-data-table__cell--non-numeric">OPCIONES</th>
    </tr>
  </thead>

  <tbody>
  {% for item in listaNotasDisponibles %}
	{% if item['muestra_boton'] == 1 %}
    <tr class="tr-highlight-_ext">
    {% else %}
    <tr>
    {% endif %}
      <td class="mdl-data-table__cell--non-numeric">
      	{% if item['tnc_id'] != '' %}
      	<span>Nota de crédito</span>
      	{% else %}
      	<span>Nota de débito</span>
      	{% endif %}
      </td>
      
      <td class="mdl-data-table__cell--non-numeric">
      	<span>{{ item['concepto'] }}</span>
      </td>
      
      <td class="mdl-data-table__cell--non-numeric">
        <span>{{ item['dcu_serie_numero'] }}</span>
      </td>

      <td class="mdl-data-table__cell--non-numeric">
        <span>{{ item['tim_simbolo'] }} {{ item['dcu_importe'] }}</span>
      </td>
	  
      <td class="mdl-data-table__cell--non-numeric">
      	<span class="mdl-list__item-secondary-content">
      	  <a class="mdl-list__item-secondary-action LD_btnVerDocumento" style="margin: 10px;" data-idnota="{{ item['dcu_id'] }}" href="#" title="Ver detalle"><i class="material-icons" style="border-radius: 8px; background-color: #2ECC71; color: white;">assignment</i></a>
		  {% if esPropietario == 1 %}
		  <a class="mdl-list__item-secondary-action LD_btnAsignarNota" {% if item['muestra_boton'] == 1 %} style="display: none;" {% endif %} style="margin: 10px;" data-idnota="{{ item['dcu_id'] }}" data-iddocumento="{{ idDocumento }}" href="#" title="Aplicar nota"><i class="material-icons" style="border-radius: 8px; background-color: #2ECC71; color: white;">check</i></a>
		  <a class="mdl-list__item-secondary-action LD_btnQuitarNota" {% if item['muestra_boton'] != 1 %} style="display: none;" {% endif %} style="margin: 10px;" data-idnota="{{ item['dcu_id'] }}" data-iddocumento="{{ idDocumento }}" href="#" title="Quitar nota"><i class="material-icons" style="border-radius: 8px; background-color: #E74C3C; color: white;">close</i></a>
		  {% endif %}
		</span>
      </td>
    </tr>
  {% endfor %}
  </tbody>
</table>
{% else %}
	<p>No hay notas registradas para el ruc:</p>
{% endif %}