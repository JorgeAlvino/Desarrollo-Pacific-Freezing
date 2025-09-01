<tbody>
	<?php foreach ($archivosDocumento as $archivo) { ?>
	<tr>
		<td class="mdl-data-table__cell--non-numeric">
			<small>
					<?= $archivo['tipo_archivo_nombre'] ?>: <strong><?= $archivo['valor'] ?></strong>
					<?php if ($archivo['comentario'] != '') { ?>
					<div id="tt<?= $archivo['numero_random'] ?>" class="icon material-icons">sms</div>
					<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="tt<?= $archivo['numero_random'] ?>"><?= $archivo['comentario'] ?></div>
					<?php } ?>
			</small>
		</td>
		<td class="mdl-data-table__cell--non-numeric"><small><?= $archivo['archivo_nombre'] ?>.<?= $archivo['archivo_extension'] ?></small></td>
		<td>
			<a class="mdl-button mdl-js-button mdl-button--icon" href="/svc/get-file/documentos-tmp-<?= $archivo['archivo_file'] ?>/<?= $archivo['archivo_nombre'] ?>.<?= $archivo['archivo_extension'] ?>" data-nombrearchivo="<?= $archivo['archivo_file'] ?>" target="_blank">
				<i class="material-icons">get_app</i>
			</a>
			<a class="mdl-button mdl-js-button mdl-button--icon RD_btnBorrarArchivo" data-nombrearchivo="<?= $archivo['archivo_file'] ?>">
				<i class="material-icons">delete</i>
			</a>
		</td>
	</tr>
	<?php } ?>
</tbody>