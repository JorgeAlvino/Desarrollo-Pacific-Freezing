<div class="mdl-cell mdl-cell--12-col">
	<div class="mdl-grid">
		<div class="mdl-cell mdl-cell--6-col">
      <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label hidden">
        <select class="mdl-textfield__input" name="LP_iptLocalidad" id="LP_iptLocalidad">              
          <option value="0">Seleccione...</option>
          <?php foreach ($rsLocalidades as $itemLocalidad) { ?>
            <option value="<?= $itemLocalidad['loc_id'] ?>"<?php if ($itemLocalidad['selected'] == 1) { ?> selected="selected"<?php } ?>><?= $itemLocalidad['loc_nombre'] ?></option>
          <?php } ?>
        </select>
        <label class="mdl-textfield__label" for="LP_iptLocalidad">Localidad</label>
        <span class="mdl-textfield__error">Seleccione una localidad</span>
      </div>
			<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
      	<select class="mdl-textfield__input" name="LP_iptTipo" id="LP_iptTipo">              
          <option value="0">Seleccione...</option>
        	<?php foreach ($tipos as $itemTipo) { ?>
            <option value="<?= $itemTipo['id'] ?>"<?php if ($itemTipo['selected'] == 1) { ?> selected="selected"<?php } ?>><?= $itemTipo['nombre'] ?></option>
          <?php } ?>
        </select>
        <label class="mdl-textfield__label" for="LP_iptTipo">Tipo</label>
        <span class="mdl-textfield__error">Seleccione un tipo</span>
      </div>

      <button type="button" id="LP_btnGenerarListaHtml" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i class="material-icons">view_module</i> Generar lista</button>
    </div>
    <div class="mdl-cell mdl-cell--6-col" id="LP_cntLinkHtml">

		</div>
	</div>
</div>

