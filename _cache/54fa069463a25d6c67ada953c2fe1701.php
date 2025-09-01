<option value="0">Seleccione...</option>
<?php foreach ($rsEmpresaOrganizaciones as $empresaOrganizacion) { ?>
	<option value="<?= $empresaOrganizacion['emo_id'] ?>"><?= $empresaOrganizacion['emo_organizacion'] ?></option>
<?php } ?>