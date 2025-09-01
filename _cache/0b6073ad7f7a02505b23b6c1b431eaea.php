<html>
<link rel="stylesheet" href="/fotocheck/css/fotocheck.css?<?= $randomString ?>" />
<body>
<div style="width: 100%;">
	<?php foreach ($rsTarjetasAsistencia as $rsTarjeta) { ?>
	<div style="float:left; padding: 5px;">
		<?= $rsTarjeta['tarjeta_asistencia_html'] ?>
	</div>
	<?php } ?>
</div>
</body>
<html>