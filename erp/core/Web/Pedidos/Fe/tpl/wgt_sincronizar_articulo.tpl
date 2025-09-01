<div class="mdl-grid">
	<div class="mdl-cell mdl-cell--5-col">

    <p><small><strong>Empresa:</strong></small></p>
    <p>{{ rsEmpresa['emp_nombre'] }}</p>

		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <input class="mdl-textfield__input" name="LA_iptCodigoArticulo" id="LA_iptCodigoArticulo" type="text" value="">
      <label class="mdl-textfield__label" for="LA_iptCodigoArticulo">Código artículo</label>
      <span class="mdl-textfield__error">Ingrese el código</span>
    </div>

    <p>&nbsp;</p>
    <button type="button" id="LA_btnSincronizarAhora" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i class="material-icons">find_replace</i> Sincronizar</button> 
    
	</div>
	<div class="mdl-cell mdl-cell--7-col" id="LA_cntInfoSincronizacion">
		
	</div>
</div>