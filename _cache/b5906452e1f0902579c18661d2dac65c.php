<div class="mdl-cell mdl-cell--12-col">
	<div class="mdl-grid">

		<div class="mdl-cell mdl-cell--4-col">
      <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
        <select class="mdl-textfield__input" name="LP_iptEmpresa" id="LP_iptEmpresa">
          <option value="0">Seleccione...</option>
          <?php foreach ($rsEmpresas as $itmEmpresa) { ?>
            <option value="<?= $itmEmpresa['emp_id'] ?>"<?php if ($itmEmpresa['selected'] == 1) { ?> selected="selected"<?php } ?>><?= $itmEmpresa['emp_nombre'] ?></option>
          <?php } ?>
        </select>
        <label class="mdl-textfield__label" for="LP_iptEmpresa">Empresa</label>
        <span class="mdl-textfield__error">Seleccione una empresa</span>
      </div>
    </div>

    <div class="mdl-cell mdl-cell--4-col">
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
      	<select class="mdl-textfield__input" name="LP_iptLocalidad" id="LP_iptLocalidad">
          <option value="0">Seleccione...</option>
        	<?php foreach ($rsLocalidades as $itemLocalidad) { ?>
            <option value="<?= $itemLocalidad['loc_id'] ?>"<?php if ($itemLocalidad['selected'] == 1) { ?> selected="selected"<?php } ?>><?= $itemLocalidad['loc_nombre'] ?></option>
          <?php } ?>
        </select>
        <label class="mdl-textfield__label" for="LP_iptLocalidad">Localidad</label>
        <span class="mdl-textfield__error">Seleccione una localidad</span>
      </div>
    </div>

    <div class="mdl-cell mdl-cell--4-col mdl-typography--text-right mdl-cell--middle">
    	<button type="button" id="LP_btnFiltarPersonas" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i class="material-icons">filter_list</i> Filtrar</button>
    </div>

    <div class="mdl-cell mdl-cell--12-col">
    	<div class="mdl-grid">
		    <div id="gridListadoPersonasFiltrado" class="k-grid-resizable-_ext"></div>
		  </div>
	    <input type="hidden" name="LP_iptIdsPersonas" id="LP_iptIdsPersonas" value="" />
	  </div>

    <div class="mdl-cell mdl-cell--6-col">
      <button type="button" id="LP_btnGenerarPDF" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i class="material-icons">view_module</i> Generar lista</button>
    </div>

    <div class="mdl-cell mdl-cell--6-col" id="LP_cntLinkHtml"></div>

	</div>
</div>

