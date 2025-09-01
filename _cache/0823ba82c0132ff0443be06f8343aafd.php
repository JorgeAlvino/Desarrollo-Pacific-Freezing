<?php if ($rsTiposDocumento != '') { ?>
	<option value="0">Seleccione...</option>
	<?php foreach ($rsTiposDocumento as $itemTipo) { ?>
		<option value="<?= $itemTipo['tdo_id'] ?>" <?php if ($itemTipo['tdo_id'] == $idTipo) { ?> selected="selected" <?php } ?>><?= $itemTipo['tdo_nombre'] ?></option>
	<?php } ?>
<?php } ?>