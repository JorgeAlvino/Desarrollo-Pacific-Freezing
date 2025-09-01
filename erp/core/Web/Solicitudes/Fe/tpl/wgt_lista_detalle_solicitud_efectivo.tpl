<form class="mdl-grid" name="SE_frmSolicitudEfectivo" id="SE_frmSolicitudEfectivo" method="POST" action="/compras/wsg/procesos-listado-compras/solicitar-efectivo">
	<div class="mdl-cell mdl-cell--12-col">
    <table class="mdl-data-table mdl-js-data-table" width="100%">
    	<thead>
      	<tr>
          <th class="mdl-data-table__cell--non-numeric">Motivo</th>
          <th class="mdl-data-table__cell--non-numeric">Monto</th>
      	</tr>
      </thead>
      <tbody>
	      <tr>
	        <td class="mdl-data-table__cell--non-numeric" nowrap width="40%">
	         	<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
			        <textarea class="mdl-textfield__input" name="SE_iptMotivo" id="SE_iptMotivo" type="text" rows= "4" placeholder="Motivo"></textarea>
			        <span class="mdl-textfield__error">Ingrese un motivo</span>
			      </div>
	        </td>

	        <td class="mdl-data-table__cell--non-numeric" nowrap width="20%">
          	<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
		          <input class="mdl-textfield__input" name="SE_iptMonto" type="text" placeholder="Monto">		          
		          <span class="mdl-textfield__error">Ingrese un monto</span>
		        </div>
          </td>
	      </tr>
      </tbody>
    </table>
  </div>
</form>