<?php if ($rsDcnTipoMotivo != '') { ?>
	<option value="0">Seleccione...</option>
	<?php foreach ($rsDcnTipoMotivo as $itemTipo) { ?>
		<option value="<?= $itemTipo['dtm_id'] ?>"><?= $itemTipo['dtm_descripcion'] ?></option>
	<?php } ?>
<?php } ?>