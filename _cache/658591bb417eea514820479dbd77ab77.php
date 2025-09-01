<?php if ($rsRemitenteCuentas != '') { ?>
<table class="mdl-data-table mdl-js-data-table mdl-data-table-w100p-_ext">
	<thead>
		<tr>
			<th class="mdl-data-table__cell--non-numeric" nowrap>BANCO</th>
			<th class="mdl-data-table__cell--non-numeric" nowrap>NOMBRE CUENTA</th>
			<th class="mdl-data-table__cell--non-numeric" nowrap>TIPO CUENTA</th>
			<th class="mdl-data-table__cell--non-numeric" nowrap>MONEDA</th>
			<th class="mdl-data-table__cell--non-numeric" nowrap>NUMERO DE CUENTA / CCI</th>
			<th class="mdl-data-table__cell--non-numeric">&nbsp;</th>
		</tr>
	</thead>

	<tbody>
	<?php foreach ($rsRemitenteCuentas as $itemCuenta) { ?>
		<?php if ($itemCuenta['drc_por_defecto'] == 1) { ?>
		<tr class="tr-highlight-_ext">
		<?php } else { ?>
		<tr>
		<?php } ?>
			<td class="mdl-data-table__cell--non-numeric">
				<img class="img-space" src="<?= $itemCuenta['efi_url_imagen'] ?>" alt="" width="50">
			</td>

			<td class="mdl-data-table__cell--non-numeric">
				<span><?= $itemCuenta['drc_nombre_cuenta'] ?></span>
			</td>

			<td class="mdl-data-table__cell--non-numeric">
				<span><?= $itemCuenta['tcu_nombre'] ?></span>
			</td>

			<td class="mdl-data-table__cell--non-numeric">
				<span><?= $itemCuenta['tim_codigo'] ?></span>
			</td>

			<td class="mdl-data-table__cell--non-numeric">
				<span>
					<div class="mdl-textfield mdl-textfield-_ext mdl-content__anchor-_ext">
						<label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="AD_iptTipoCuenta<?= $itemCuenta['drc_id'] ?>-1">
							<input type="radio" id="AD_iptTipoCuenta<?= $itemCuenta['drc_id'] ?>-1" class="mdl-radio__button" name="AD_iptTipoCuenta<?= $itemCuenta['drc_id'] ?>" value="1" checked>
							<P class="mdl-radio__label"><?php if ($itemCuenta['drc_numero_cuenta'] == '') { ?> No tiene número de cuenta <?php } else { ?> <?= $itemCuenta['drc_numero_cuenta'] ?> <?php } ?></P>
						</label>
						<br>
						<?php if ($itemCuenta['drc_codigo_cuenta_interbancaria'] != '') { ?>
						<label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="AD_iptTipoCuenta<?= $itemCuenta['drc_id'] ?>-2">
							<input type="radio" id="AD_iptTipoCuenta<?= $itemCuenta['drc_id'] ?>-2" class="mdl-radio__button" name="AD_iptTipoCuenta<?= $itemCuenta['drc_id'] ?>" value="2">
							<P class="mdl-radio__label"><?= $itemCuenta['drc_codigo_cuenta_interbancaria'] ?></P>
						</label>
						<?php } ?>
					</div>
				</span>
			</td>

			<td class="mdl-data-table__cell--non-numeric">
				<span class="mdl-list__item-secondary-content">
					<?php if ($itemCuenta['drc_observacion'] != '') { ?>
					<div id="tt<?= $itemCuenta['drc_observacion'] ?>" class="icon material-icons">remove_red_eye</div>
					<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="tt<?= $itemCuenta['drc_observacion'] ?>"><?= $itemCuenta['drc_observacion'] ?></div>
					<?php } ?>
					<a class="mdl-list__item-secondary-action AD_btnAdicionarOtraCuenta" data-id="<?= $itemCuenta['drc_id'] ?>" href="#"><i class="material-icons">add_circle_outline</i></a>
				</span>
			</td>
		</tr>
	<?php } ?>
	</tbody>
</table>
<?php } else { ?>
	<p>No hay cuentas registradas para el tipo de moneda del documento.</p>
<?php } ?>