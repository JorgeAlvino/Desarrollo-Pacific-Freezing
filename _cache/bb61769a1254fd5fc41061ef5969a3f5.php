<?php if ($nombreArchivo != '') { ?>
<p><strong>Datos archvio generado:</strong></p>
<table class="mdl-data-table mdl-data-table-w100p-_ext">
	<tbody>
		<tr>
			<td class="mdl-data-table__cell--non-numeric"><?= $nombreArchivo ?></td>
			<td>
				HTML <a class="mdl-button mdl-js-button mdl-button--icon mdl-button--colored" href="/svc/get-file/img-fotocheck-descargas-<?= $nombreArchivo ?>/lista-fotochecks/inline" target="_blank"><i class="material-icons">search</i></a>
			</td>
		</tr>
	</tbody>
</table>
<?php } ?>