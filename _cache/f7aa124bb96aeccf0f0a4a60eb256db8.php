<tbody>
	<?php foreach ($archivosDocumento as $archivo) { ?>
        <tr>
            <td class="mdl-data-table__cell--non-numeric">
                <div>
                    <strong>
                        <?= $archivo['archivo_nombre'] ?>.<?= $archivo['archivo_extension'] ?>
                    </strong>
                </div>
                <div><?= $archivo['archivo_size_format'] ?> MB</div>
            </td>
            <td>
                <a class="mdl-button mdl-js-button mdl-button--icon" href="/svc/get-file/tmp-<?= $archivo['archivo_file'] ?>/<?= $archivo['archivo_nombre'] ?>.<?= $archivo['archivo_extension'] ?>" data-nombrearchivo="<?= $archivo['archivo_file'] ?>" target="_blank">
                    <i class="material-icons">get_app</i>
                </a>
                <a class="mdl-button mdl-js-button mdl-button--icon RD_btnBorrarArchivo" data-nombrearchivo="<?= $archivo['archivo_file'] ?>">
                    <i class="material-icons">delete</i>
                </a>
            </td>
        </tr>
	<?php } ?>
</tbody>