<form class="mdl-grid" name="frm" id="LA_frmActualizarPrecioVenta" action="/pedidos/wsg/procesos-listado-articulo/actualizar-precio-venta" method="POST">
	<div class="mdl-cell mdl-cell--12-col">
		<div class="mdl-grid">
			<div class="mdl-cell mdl-cell--6-col">
		    <p><small><strong>Empresa:</strong></small></p>
		    <p>{{ rsEmpresa['emp_nombre'] }}</p>
		  </div>
			<div class="mdl-cell mdl-cell--4-col">
				<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
		      <input class="mdl-textfield__input" name="LA_iptCodigoArticuloBuscar" id="LA_iptCodigoArticuloBuscar" type="text" value="">
		      <label class="mdl-textfield__label" for="LA_iptCodigoArticuloBuscar">Código artículo</label>
		      <span class="mdl-textfield__error">Ingrese el código</span>
		    </div>
			</div>
			<div class="mdl-cell mdl-cell--2-col mdl-cell--middle">
		    <button type="button" id="LA_btnBuscarCodigo" class="mdl-button mdl-js-button mdl-button--icon mdl-button--colored mdl-js-ripple-effect"><i class="material-icons">search</i></button> 
			</div>
		    
		</div>
	</div>
	<div class="mdl-cell mdl-cell--12-col" id="LA_cntInfoAlmacenes">
		
	</div>
</form>