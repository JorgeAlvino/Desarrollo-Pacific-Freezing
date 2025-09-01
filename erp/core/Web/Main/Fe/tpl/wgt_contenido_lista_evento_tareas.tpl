<table class="mdl-data-table mdl-js-data-table" width="100%">
  <tbody id="AE_cntTareasItems">
  {% for itemTarea in rsTareas %}
	  <tr id="{{ itemTarea['pgt_id'] }}">
		  <td class="mdl-data-table__cell--non-numeric">{{ itemTarea['pgt_tarea']  }}</td>
		  <td class=""><button class="mdl-button mdl-js-button mdl-button--icon AE_btnEliminarItemListaEdit" data-iditemtarea="{{ itemTarea['pgt_id'] }}"><i class="material-icons">cancel</i></button></td>		  
		</tr>
  {% endfor %}
  </tbody>
</table>