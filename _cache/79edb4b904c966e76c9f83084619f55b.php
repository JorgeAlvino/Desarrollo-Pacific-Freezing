<script type="text/javascript">
    var startPage = function() {}
</script>
<div class="mdl-grid">
    <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
        <h4 class="mdl-typography--text-left">
            <button type="button"
                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                id="VF_btnPrevious" <?php if ($previous == '') { ?> disabled <?php } ?>>
                <i class="material-icons">keyboard_arrow_left</i>
            </button>
            <button type="button"
                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                id="VF_btnNext" <?php if ($next == '') { ?> disabled <?php } ?>>
                <i class="material-icons">keyboard_arrow_right</i>
            </button>
            <?php if ($esFondoNuevo && $esReembolso && $liquidacionReembolso) { ?>
            <button type="button"
                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                id="VF_btnPDFLiquidacionReembolso">
                <i class="material-icons">picture_as_pdf</i>
                Liquidación
            </button>
            <?php } ?>
            <?php if ($formatearFondo) { ?>
            <button type="button" id="VF_btnFormatearFondo"
                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
                Formatear Fondo
            </button>
            <?php } ?>
            <?php if ($rsFondo['fon_estado'] == constant('FONDO_ESTADO_ID_REGISTRADA')) { ?>
				<?php if ($usuarioCreador) { ?>
					<button id="VF_btnEditarFondo" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
						<i class="material-icons">edit</i>Editar
					</button>
					<button id="VF_btnIngresarFondo" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
						<i class="material-icons">check_circle</i>Ingresar
					</button>
					<button id="VF_btnEliminarFondo" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
						<i class="material-icons">delete</i>Eliminar
					</button>
				<?php } ?>
			<?php } elseif ($rsFondo['fon_estado'] == constant('FONDO_ESTADO_ID_INGRESADO')) { ?>
				<?php if (!$esFondoNuevo) { ?>
					<?php if ($supervisorOperador) { ?>
						<button id="VF_btnEditarFondo" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
							<i class="material-icons">edit</i> Editar
						</button>
						<button id="VF_btnAprobarFondo" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
							<i class="material-icons">check_circle</i> Aprobar
						</button>
						<button id="VF_btnDesaprobarFondo" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
							<i class="material-icons">cancel</i> Desaprobar
						</button>
					<?php } ?>
				<?php } else { ?>
					<?php if ($usuarioCreador) { ?>
						<button id="VF_btnCancelarFondo" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
							<i class="material-icons">cancel</i> Eliminar
						</button>
					<?php } ?>
					
					<?php if ($supervisorOperador) { ?>
						<?php if ($editarFondoNuevo) { ?>
							<button id="VF_btnEditarFondo" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
								<i class="material-icons">edit</i> Editar
							</button>
						<?php } ?>
						<button id="VF_btnAprobarFondo" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored <?php if (!$aprobarFondoNuevo) { ?>mdl-button--disabled<?php } ?>">
							<i class="material-icons">check_circle</i> Aprobar
						</button>
						<button id="VF_btnDesaprobarFondo" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored <?php if (!$aprobarFondoNuevo) { ?>mdl-button--disabled<?php } ?>">
							<i class="material-icons">cancel</i> Desaprobar
						</button>
						
					<?php } ?>
				<?php } ?>
			<?php } elseif ($rsFondo['fon_estado'] == constant('FONDO_ESTADO_ID_APROBADO')) { ?>
				<?php if ($usuarioCreador) { ?>
					<?php if (!$esFondoNuevo) { ?>
						<button id="VF_btnEditarFondo" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
							<i class="material-icons">add_box</i>Sustentar
						</button>
					<?php } ?>
					<button id="VF_btnCancelarFondo" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
						<i class="material-icons">cancel</i> Eliminar
					</button>
				<?php } ?>
				<?php if ($tipoUsuario == constant('ID_USUARIO_FINANCIERO') || $tipoUsuario == constant('ID_USUARIO_ADMINISTRADOR')) { ?>
					<?php if ($rsPrpFormaPago['pfp_id'] == constant('ID_FORMA_PAGO_EFECTIVO')) { ?>
						<button id="VF_btnAtenderFondo" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
							<i class="material-icons">spellcheck</i> Atender
						</button>
						<?php if (!$esReembolso) { ?>
							<button id="VF_btnDesaprobarFondo" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
								<i class="material-icons">cancel</i>Desaprobar
							</button>
						<?php } ?>
					<?php } ?>
				<?php } ?>
			<?php } elseif ($rsFondo['fon_estado'] == constant('FONDO_ESTADO_ID_EN_PROCESO')) { ?>
				<?php if ($usuarioCreador) { ?>
					<?php if ($esFondoNuevo) { ?>
						<?php if (!$esReembolso) { ?>
							<?php if ($constanciaEntregaFondos['numero_items'] != 0 && $rsFondo['fon_sustento_terminado'] == 0) { ?>
								<button id="VF_btnEditarFondo" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
									<i class="material-icons">add_box</i> Sustentar
								</button>
							<?php } ?>
						<?php } ?>
					<?php } else { ?>
						<button id="VF_btnEditarFondo" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
							<i class="material-icons">add_box</i> Sustentar
						</button>
					<?php } ?>
					<?php if ($rsFondo['fon_sustento_terminado'] == 0) { ?>
						<button id="VF_btnCancelarFondo" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
							<i class="material-icons">cancel</i> Eliminar
						</button>
					<?php } ?>
				<?php } ?>
				<?php if ($tipoUsuario == constant('ID_USUARIO_FINANCIERO') || $tipoUsuario == constant('ID_USUARIO_ADMINISTRADOR')) { ?>
					<?php if ($rsPrpFormaPago['pfp_id'] == constant('ID_FORMA_PAGO_EFECTIVO')) { ?>
						<button id="VF_btnAtenderFondo" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
							<i class="material-icons">spellcheck</i> Atender
						</button>
					<?php } ?>
					<?php if ($esFondoNuevo) { ?>
						<?php if ($finalizarFondo) { ?>
							<?php if ($tipoUsuario == constant('ID_USUARIO_FINANCIERO') || $tipoUsuario == constant('ID_USUARIO_ADMINISTRADOR')) { ?>
								<button id="VF_btnSaldoFavor" type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
									<i class="material-icons">check_circle</i> Finalizar fondo
								</button>
							<?php } ?>
						<?php } ?>
					<?php } ?>
				<?php } ?>
			<?php } elseif ($rsFondo['fon_estado'] == constant('FONDO_ESTADO_ID_DESAPROBADO')) { ?>
				<?php if ($usuarioCreador) { ?>
					<button id="VF_btnIngresarFondo" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
						<i class="material-icons">check_circle</i>Ingresar
						</button>
					<button id="VF_btnEditarFondo" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
						<i class="material-icons">edit</i>Editar
					</button>
				<?php } ?>
			<?php } elseif ($rsFondo['fon_estado'] == 7) { ?> 
				<?php if ($supervisorOperador) { ?>
					<?php if ($finalizarFondo) { ?>
						<button style="display: none;" id="VF_btnFinalizarProcesoFondo" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
							<i class="material-icons">edit</i>Finalizar
						</button>
					<?php } ?>
				<?php } ?>
				<?php if ($finalizarFondo) { ?>
					<?php if ($tipoUsuario == constant('ID_USUARIO_FINANCIERO') || $tipoUsuario == constant('ID_USUARIO_ADMINISTRADOR')) { ?>
						&nbsp;&nbsp;
						<button id="VF_btnSaldoFavor" type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
							<i class="material-icons">check_circle</i>Finalizar fondo
						</button>
					<?php } ?>
				<?php } ?>
			<?php } ?>

        </h4>
    </div>

    <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
        <h4 class="mdl-typography--text-right">
            <button type="button" id="VF_btnVolverListado"
                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
                <i class="material-icons">undo</i>
                Volver
            </button>
        </h4>
    </div>

    <div class="mdl-cell mdl-cell--9-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
        <div class="mdl-grid">
            <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet">
                <h4>Solicitud de Fondo N°: <?= $rsFondo['fon_codigo'] ?></h4>
            </div>

            <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet">
                <h4 class="mdl-typography--text-right">
                    <span>Estado : <?= $rsFondo['fon_estado_format'] ?></span>
                </h4>
            </div>

            <?php if ($esFondoNuevo) { ?>
            <div class="mdl-cell mdl-cell--12-col">
                <h5 id="listenerInformacionGeneralFondo" style="cursor: pointer;">
                    + INFORMACIÓN GENERAL
                </h5>
            </div>
            <?php } ?>

            <div id="informacionGeneralFondo" class="mdl-grid">
                <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>Empresa:</strong></small></p>
                    <h6><?= $rsEmpresa['emp_nombre'] ?></h6>
                </div>

                <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>Localidad:</strong></small></p>
                    <h6><?= $rsLocalidad['loc_nombre'] ?></h6>
                </div>

                <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>Área:</strong></small></p>
                    <h6><?= $rsEmpresaArea['ema_area'] ?></h6>
                </div>

                <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>Tipo de solicitud:</strong></small></p>
                    <h6><?= $rsFondoTipo['fot_nombre'] ?></h6>
                </div>

                <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>Prioridad:</strong></small></p>
                    <h6>
                        <?php if ($rsFondo['fon_pri_id'] != '') { ?>
                        <?= $rsPrioridad['pri_nombre'] ?>
                        <?php } else { ?>
                        No contiene.
                        <?php } ?>
                    </h6>
                </div>

                <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p>
                        <small><strong>Motivo:</strong></small>
                    </p>
                    <?php if ($rsFondo['fon_motivo'] != '') { ?>
                    <div id="<?= $rsFondo['fon_motivo'] ?>" class="icon material-icons">mail</div>
                    <div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="<?= $rsFondo['fon_motivo'] ?>">
                        <?= $rsFondo['fon_motivo'] ?>
                    </div>
                    <?php } else { ?>
                    <h6>No contiene.</h6>
                    <?php } ?>
                </div>

                <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>Tipo pago:</strong></small></p>
                    <h6><?= $rsPrpTipoPago['ptp_nombre'] ?></h6>
                </div>

                <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>Forma pago:</strong></small></p>
                    <h6><?= $rsPrpFormaPago['pfp_nombre'] ?></h6>
                </div>

                <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>Tipo moneda:</strong></small></p>
                    <h6><?= $rsFctTipoMoneda['tim_descripcion'] ?></h6>
                </div>

                <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>Para semana:</strong></small></p>
                    <h6><?= $rsPeriodoSemanaIso['pdi_numero'] ?> (<?= $rsPeriodoSemanaIso['pdi_fecha_inicio_format'] ?> -
                        <?= $rsPeriodoSemanaIso['pdi_fecha_fin_format'] ?>)</h6>
                </div>

                <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>Número items:</strong></small></p>
                    <h6><?= $rsFondo['numero_items'] ?></h6>
                </div>

                <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>Monto solicitado:</strong></small></p>
                    <h6><?= $rsFctTipoMoneda['tim_simbolo'] ?> <?= $rsFondo['importe_sumado'] ?></h6>
                </div>

                <?php if ($esFondoNuevo) { ?>
                <?php if (!$esReembolso) { ?>
                <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>Total ingresos:</strong></small></p>
                    <h6><?= $rsFctTipoMoneda['tim_simbolo'] ?> <?= $totalIngresos ?></h6>
                </div>

                <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>Total egresos:</strong></small></p>
                    <h6><?= $rsFctTipoMoneda['tim_simbolo'] ?> <?= $totalEgresos ?></h6>
                </div>

                <?php if ($constanciaEntregaFondos['numero_items'] != 0) { ?>
                <?php if ($beneficioPerdida == '0') { ?>
                <?php } else { ?>
                <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <?= $beneficioPerdida ?>
                </div>
                <?php } ?>

                <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>Documentos sustentados:</strong></small></p>
                    <h6> <?= $cantidadDocumentosSustentados ?> </h6>
                </div>
                <?php } ?>
                <?php } else { ?>
                <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                    <p><small><strong>Monto validado:</strong></small></p>
                    <h6><?= $rsFctTipoMoneda['tim_simbolo'] ?> <?= $rsFondo['importe_validado'] ?></h6>
                </div>
                <?php } ?>
                <?php } ?>
            </div>

            <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <hr>
            </div>

            <?php if ($esFondoNuevo) { ?>
            <?php if ($constanciaEntregaFondos['numero_items'] != 0) { ?>
            <div class="mdl-cell mdl-cell--12-col">
                <h5 id="listenerConstanciaEntregaFondos" style="cursor: pointer;">
                    + CONSTANCIA DE ENTREGA DE FONDOS
                </h5>
            </div>

            <!-- Constancia de entrega de fondos -->
            <div id="constanciaEntregaFondos"
                class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <?php if (empty($constanciaEntregaFondos['items'])) { ?>
                <p style="color: red; font-weight: bold;">NO HAY ARCHIVOS</p>
                <?php } else { ?>
                <table width="100%">
                    <thead>
                        <tr>
                            <th class="mdl-data-table__cell--non-numeric"></th>
                            <th class="mdl-data-table__cell--non-numeric"></th>
                            <th class="mdl-data-table__cell--non-numeric" style="text-align: center; width: 23%;">
                                Fecha entrega
                            </th>
                            <th class="mdl-data-table__cell--non-numeric" style="text-align: center; width: 23%;">
                                Usuario
                            </th>
                            <th class="mdl-data-table__cell--non-numeric" style="text-align: center; width: 23%;">
                                Tipo archivo
                            </th>
                            <th class="mdl-data-table__cell--non-numeric" style="text-align: center; width: 23%;">
                                Monto
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($constanciaEntregaFondos['items'] as $constanciaEntregaFondo) { ?>
                        <tr>
                            <td style="text-align: center; width: 4%;">
                                <a href="/svc/get-file/rendiciones-<?= $rsEmpresa['emp_id'] ?>-adjunto-archivo_<?= $constanciaEntregaFondo['rar_id'] ?>.<?= $constanciaEntregaFondo['rar_extension'] ?>"
                                    target="_blank">
                                    <i class="material-icons">get_app</i>
                                </a>
                            </td>
                            <td style="text-align: center; width: 4%;">
                                <?php if ($constanciaEntregaFondo['rar_extension'] == 'png' || $constanciaEntregaFondo['rar_extension'] == 'jpg' || $constanciaEntregaFondo['rar_extension'] == 'pdf') { ?>
                                <a style="cursor: pointer;" class="VF_btnVerConstanciaEntregaFondo"
                                    data-idconstanciaentregafondo="<?= $constanciaEntregaFondo['rar_id'] ?>">
                                    <i class="material-icons">remove_red_eye</i>
                                </a>
                                <?php } ?>
                            </td>
                            <td class="mdl-data-table__cell--non-numeric" style="text-align: center">
                                <?= $constanciaEntregaFondo['rar_fecha_registro'] ?>
                            </td>
                            <td class="mdl-data-table__cell--non-numeric" style="text-align: center">
                                <?= $constanciaEntregaFondo['persona_creador'] ?>
                            </td>
                            <td class="mdl-data-table__cell--non-numeric" style="text-align: center">INGRESO</td>
                            <td class="mdl-data-table__cell--non-numeric" style="text-align: center">
                                <?= $rsFctTipoMoneda['tim_simbolo'] ?> <?= $constanciaEntregaFondo['rar_importe_entregado'] ?>
                            </td>
                        </tr>
                        <?php } ?>
                        <?php if (empty($rsFondoArchivosAdjuntos)) { ?>
                        <?php } else { ?>
                        <?php foreach ($rsFondoArchivosAdjuntos as $archivo) { ?> 
                        <?php if ($archivo['far_tipo'] == 2) { ?>
                        <tr>
                            <td style="text-align: center; width: 4%;">
                                <a href="/svc/get-file/fondos-archivo_<?= $archivo['far_id'] ?>.<?= $archivo['far_extension'] ?>"
                                    data-nombrearchivo="<?= $archivo['far_nombre'] ?>" target="_blank">
                                    <i class="material-icons">get_app</i>
                                </a>
                            </td>
                            <td style="text-align: center; width: 4%;">
                                <?php if ($archivo['far_extension'] == 'png' || $archivo['far_extension'] == 'jpg' || $archivo['far_extension'] == 'pdf') { ?>
                                <a style="cursor: pointer;" class="VF_btnVerArchivoAdjunto"
                                    data-idarchivo="<?= $archivo['far_id'] ?>">
                                    <i class="material-icons">remove_red_eye</i>
                                </a>
                                <?php } ?>
                            </td>
                            <td class="mdl-data-table__cell--non-numeric" style="text-align: center">
                                <?= $archivo['far_fecha_registro'] ?>
                            </td>
                            <td class="mdl-data-table__cell--non-numeric" style="text-align: center">
                                <?= $archivo['persona_creador'] ?>
                            </td>
                            <?php if ($totalIngresos > $totalEgresos) { ?>
                            <td class="mdl-data-table__cell--non-numeric" style="text-align: center">DEVOLUCIÓN</td>
                            <td class="mdl-data-table__cell--non-numeric" style="text-align: center">
                                <?= $rsFctTipoMoneda['tim_simbolo'] ?> <?= $totalIngresos - $totalEgresos ?>
                            </td>
                            <?php } elseif ($totalIngresos < $totalEgresos) { ?>
                            <td class="mdl-data-table__cell--non-numeric" style="text-align: center">REEMBOLSO</td>
                            <td class="mdl-data-table__cell--non-numeric" style="text-align: center">
                                <?= $rsFctTipoMoneda['tim_simbolo'] ?> <?= $totalEgresos - $totalIngresos ?>
                            </td>
                            <?php } ?>
                        </tr>
                        <?php } ?>
                        <?php } ?>
                        <?php } ?>
                    </tbody>
                </table>
                <form action="/main/wsg/vista-previa-imagen/contenido-ver-archivo/" method="POST" target="_blank"
                    id="formVistaPrevia">
                    <input type="hidden" name="idArchivo" id="idArchivo">
                </form>
                <?php } ?>
            </div>

            <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <hr>
            </div>
            <?php } ?>

            <div class="mdl-cell mdl-cell--12-col">
                <h5 id="listenerArchivosAdjuntos" style="cursor: pointer;">
                    + ARCHIVOS ADJUNTOS
                </h5>
            </div>

            <!-- Archivos de justificación -->
            <div id="archivosAdjuntos" class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <?php if (empty($rsFondoArchivosAdjuntos)) { ?>
                <p style="color: orange; font-weight: bold;"><?= $rsFondo['fon_comentario'] ?></p>
                <?php } else { ?>
                <table width="100%">
                    <tbody>
                        <?php foreach ($rsFondoArchivosAdjuntos as $archivo) { ?>
                        <?php if ($archivo['far_tipo'] != 2) { ?>
                        
                        <tr>
                            <td style="width: 2%;"></td>
                            <td style="text-align: center; width: 4%;">
                                <a href="/svc/get-file/fondos-archivo_<?= $archivo['far_id'] ?>.<?= $archivo['far_extension'] ?>"
                                    data-nombrearchivo="<?= $archivo['far_nombre'] ?>" target="_blank">
                                    <i class="material-icons">get_app</i>
                                </a>
                            </td>
                            <td style="text-align: center; width: 4%;">
                                <?php if ($archivo['far_extension'] == 'png' || $archivo['far_extension'] == 'jpg' || $archivo['far_extension'] == 'pdf') { ?>
                                <a style="cursor: pointer;" class="VF_btnVerArchivoAdjunto"
                                    data-idarchivo="<?= $archivo['far_id'] ?>">
                                    <i class="material-icons">remove_red_eye</i>
                                </a>
                                <?php } ?>
                            </td>
                            <td class="mdl-data-table__cell--non-numeric" style="text-align: center; width: 10%;">
                                <?= $archivo['far_fecha_registro'] ?>
                            </td>
                            <td class="mdl-data-table__cell--non-numeric">
                                <?= $archivo['far_nombre'] ?>.<?= $archivo['far_extension'] ?>
                            </td>
                        </tr>
                        <?php } ?>
                        <?php } ?>
                    </tbody>
                </table>
                <form action="/main/wsg/vista-previa-imagen/contenido-ver-archivo/" method="POST" target="_blank"
                    id="formVistaPrevia">
                    <input type="hidden" name="idArchivo" id="idArchivo">
                </form>
                <?php } ?>
            </div>

            <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <hr>
            </div>

            <?php if ($esReembolso) { ?>
            <div class="mdl-cell mdl-cell--10-col">
                <h5 id="listenerListadoSustentosFondoReembolso" style="cursor: pointer;">
                    + SUSTENTOS DEL FONDO
                </h5>
            </div>
            <div class="mdl-cell mdl-cell--2-col">
                <button type="button"
	                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored hidden"
	                id="BtnGuardarSustentosFondo" onclick="AprobadosSustentosFondo();">
	               Guardar
            	</button>
            </div>

            <div id="listadoSustentosFondoReembolso" class="mdl-cell mdl-cell--12-col">
                <table class="mdl-data-table mdl-js-data-table" width="100%">
                    <thead>
                        <tr>
                            <th class="mdl-data-table__cell--non-numeric" style="width: 5%; padding: 0px;">
                            </th>
                            <th class="mdl-data-table__cell--non-numeric" style="width: 15%; text-align: center;">
                                Estado Documento
                            </th>
                            <th class="mdl-data-table__cell--non-numeric" style="width: 15%; text-align: center;">
                                Emisor
                            </th>
                            <th class="mdl-data-table__cell--non-numeric">
                                Motivo
                            </th>
                            <th class="mdl-data-table__cell--non-numeric" style="width: 10%; text-align: center;">
                                Importe
                            </th>
                            <th class="mdl-data-table__cell--non-numeric" style="width: 15%; text-align: center;">
                                Tipo Documento
                            </th>
                            <th class="mdl-data-table__cell--non-numeric" style="width: 10%; text-align: center;">
                                Ver
                            </th>
                            <th class="mdl-data-table__cell--non-numeric" id="check_th" style="width: 10%; text-align: center;">
								<label class="mdl-checkbox mdl-js-checkbox  LabelSustentosFondo" for="CheckSustentosFondo" style="width: 100px" id="LabelSustentosFondo">
									<input type="checkbox" id="CheckSustentosFondo" class="mdl-checkbox__input CheckSustentosFondo" >
									<span class="mdl-checkbox__label" id="SpanSustentosFondo">Seleccion</span>
								</label>
                            </th>
                        </tr>
                    </thead>
                    <tbody id="SustentosFondos">
                        <?php foreach ($rsFondoDetalleReembolso as $itemFondo) { ?>
                        <tr>
                            <td style="padding: 0px; text-align: center;">
                                <a id="tool<?= $itemFondo['fod_id'] ?>" class="mdl-button mdl-js-button mdl-button--icon">
                                    <i class="material-icons">more_vert</i>
                                </a>
                                <ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext"
                                    for="tool<?= $itemFondo['fod_id'] ?>">
                                    <?php if ($itemFondo['dcu_estado'] == constant('DCN_DOCUMENTO_ESTADO_ID_REGISTRADO')) { ?>
	                                    <?php if ($rsFondo['fon_estado'] != constant('FONDO_ESTADO_ID_REGISTRADA')) { ?>
		                                    <?php if ($usuarioCreador == 1) { ?>
		                                    <li class="mdl-menu__item">
		                                        <a href="#documentos/modificar-documento/<?= $itemFondo['dcu_id'] ?>">
		                                            <i class="material-icons">mode_edit</i> <span>Editar documento</span>
		                                        </a>
		                                    </li>
		                                    <li class="mdl-menu__item">
		                                        <a href="#" class="VF_btnIngresarDocumento"
		                                            data-iddocumento="<?= $itemFondo['dcu_id'] ?>">
		                                            <i class="material-icons">check_circle</i> <span>Ingresar</span>
		                                        </a>
		                                    </li>
		                                    <?php } ?>
	                                    <?php } ?>
                                    <?php } elseif ($itemFondo['dcu_estado'] == constant('DCN_DOCUMENTO_ESTADO_ID_INGRESADO')) { ?>
	                                    <?php if ($supervisorOperador == 1) { ?>
	                                    <li class="mdl-menu__item">
	                                        <a href="#" class="VF_btnAprobarDocumento"
	                                            data-iddocumento="<?= $itemFondo['dcu_id'] ?>">
	                                            <i class="material-icons">check_circle</i> <span>Aprobar</span>
	                                        </a>
	                                    </li>
	                                    <li class="mdl-menu__item">
	                                        <a href="#" class="VF_btnDesaprobarDocumento"
	                                            data-iddocumento="<?= $itemFondo['dcu_id'] ?>">
	                                            <i class="material-icons">cancel</i> <span>Desaprobar</span>
	                                        </a>
	                                    </li>
	                                    <?php } ?>
                                    <?php } elseif ($itemFondo['dcu_estado'] == constant('DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO')) { ?>
	                                    <?php if ($rsFondo['fon_estado'] != 3) { ?>
		                                    <?php if ($usuarioCreador == 1) { ?>
		                                    <li class="mdl-menu__item">
		                                        <a href="#documentos/modificar-documento/<?= $itemFondo['dcu_id'] ?>">
		                                            <i class="material-icons">mode_edit</i> <span>Editar documento</span>
		                                        </a>
		                                    </li>
		                                    <li class="mdl-menu__item">
		                                        <a href="#" class="VF_btnIngresarDocumento"
		                                            data-iddocumento="<?= $itemFondo['dcu_id'] ?>">
		                                            <i class="material-icons">check_circle</i> <span>Ingresar</span>
		                                        </a>
		                                    </li>
		                                    <?php } ?>
	                                    <?php } ?>
                                    <?php } ?>
                                </ul>
                            </td>
                            <td class="mdl-data-table__cell--non-numeric">
                                <?= $itemFondo['dcu_estado_format'] ?>
                            </td>
                            <td class="mdl-data-table__cell--non-numeric" style="text-align: left;">
                                <?= $itemFondo['dcu_rte_nombre'] ?>
                            </td>
                            <td class="mdl-data-table__cell--non-numeric">
                                <?= $itemFondo['fod_motivo'] ?>
                            </td>
                            <td class="mdl-data-table__cell--non-numeric" style="text-align: center;">
                                <?= $itemFondo['dcu_importe'] ?>
                            </td>
                            <td class="mdl-data-table__cell--non-numeric" style="text-align: center;">
                                <?= $itemFondo['tdo_nombre'] ?>
                            </td>
                            <td class="mdl-data-table__cell--non-numeric" style="text-align: center;">
                                <a class="mdl-button mdl-js-button mdl-button--icon mdl-button--colored VF_btnVerArchivo"
                                    data-iddocumento="<?= $itemFondo['dcu_id'] ?>" <?php if ($itemFondo['dcu_id'] == '') { ?>
                                    disabled <?php } ?>>
                                    <i class="material-icons">remove_red_eye</i>
                                </a>
                                <?php if ($itemFondo['dcu_eliminado'] == 0) { ?>
                                <a href="#" target="popup"
                                    onclick="event.preventDefault();window.open('#documentos/ver-documento/<?= $itemFondo['dcu_id'] ?>','name','width=1280,height=720')"
                                    class="mdl-button mdl-js-button mdl-button--icon mdl-button--colored">
                                    <i class="material-icons">call_made</i>
                                </a>
                                <?php } ?>
                            </td>
                            <td class="mdl-data-table__cell--non-numeric" style="text-align: left;">
                             	
                             	 <?php if ($itemFondo['dcu_estado'] == constant('DCN_DOCUMENTO_ESTADO_ID_INGRESADO')) { ?>
	                                  <?php if ($supervisorOperador == 1) { ?>
	                                  
	                                	<label class="mdl-checkbox mdl-js-checkbox LabelAprobarSustentosFondo" for="CheckAprobarSustentosFondo<?= $itemFondo['dcu_id'] ?>" style="width: 100px" id="LabelAprobarSustentosFondo<?= $itemFondo['dcu_id'] ?>">
											<input type="checkbox" id="CheckAprobarSustentosFondo<?= $itemFondo['dcu_id'] ?>" class="mdl-checkbox__input CheckSustentosFondo_Th CheckAprobarSustentosFondo" value="<?= $itemFondo['dcu_id'] ?>" data-type="100" onchange="ValidCheckSustentosFondo(<?= $itemFondo['dcu_id'] ?>, 100, $(this).is(':checked'));">
											<span class="mdl-checkbox__label"><b>Aprobar</b></span>
										</label>
										
										<label class="mdl-checkbox mdl-js-checkbox LabelDesaprobarSustentosFondo" for="CheckDesaprobarSustentosFondo<?= $itemFondo['dcu_id'] ?>" style="width: 100px" id="LabelDesaprobarSustentosFondo<?= $itemFondo['dcu_id'] ?>">
											<input type="checkbox" id="CheckDesaprobarSustentosFondo<?= $itemFondo['dcu_id'] ?>" class="mdl-checkbox__input CheckSustentosFondo_Th CheckDesaprobarSustentosFondo" value="<?= $itemFondo['dcu_id'] ?>" data-type="200" onchange="ValidCheckSustentosFondo(<?= $itemFondo['dcu_id'] ?>, 200, $(this).is(':checked'));">
											<span class="mdl-checkbox__label"><b>Desaprobar</b></span>
										</label>
										
	                                   <!-- <input type="checkbox" class="check_hijo check_aprobar" id="aprueba<?= $itemFondo['dcu_id'] ?>" value="<?= $itemFondo['dcu_id'] ?>" data-type="100" onchange="validcheck(<?= $itemFondo['dcu_id'] ?>, 100, $(this).is(':checked'));">
	                                    <span for="check_hijo">Aprobar</span>
	                                    -
	                                    <span>Desaprobar</span>
	                                    <input type="checkbox" class="check_hijo check_desaprobar" id="desaprueba<?= $itemFondo['dcu_id'] ?>" value="<?= $itemFondo['dcu_id'] ?>" data-type="200" onchange="validcheck(<?= $itemFondo['dcu_id'] ?>, 200, $(this).is(':checked'));">-->
	                                  <?php } ?>
	                              <?php } ?>
                            </td>
                        </tr>
                        <?php } ?>
                        <tr></tr>
                        <tr></tr>
                    </tbody>
                </table>
            </div>
            <?php } else { ?>
            <div class="mdl-cell mdl-cell--12-col">
                <h5 id="listenerListadoItemsFondoNuevo" style="cursor: pointer;">
                    + LISTADO DE ÍTEMS
                </h5>
            </div>

            <div id="listadoItemsFondoNuevo" class="mdl-cell mdl-cell--12-col">
                <table class="mdl-data-table mdl-js-data-table" width="100%">
                    <thead>
                        <tr>
                            <th class="mdl-data-table__cell--non-numeric">Monto solicitado</th>
                            <th class="mdl-data-table__cell--non-numeric">Motivo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rsFondoDetalle as $itemFondo) { ?>
                        <tr>
                            <td class="mdl-data-table__cell--non-numeric"><?= $itemFondo['fod_monto_estimado'] ?></td>
                            <td class="mdl-data-table__cell--non-numeric"><?= $itemFondo['fod_motivo'] ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

            <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
                <hr>
            </div>

            <?php if ($rsFondo['fon_estado'] != 0 && $rsFondo['fon_estado'] != 1 && $rsFondo['fon_estado'] != 3) { ?>
            <?php if ($constanciaEntregaFondos['numero_items'] != 0) { ?>
            <div class="mdl-cell mdl-cell--12-col">
                <h5 id="listenerListadoDocumentosSustentadosFondoNuevo" style="cursor: pointer;">
                    + LISTADO DE DOCUMENTOS SUSTENTADOS
                </h5>
            </div>
             <div class="mdl-cell mdl-cell--2-col">
                <button type="button"
	                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored hidden"
	                id="BtnGuardarDocumentosSustentados" onclick="AprobadosDocumentosSustentados();">
	               Guardar
            	</button>
            </div>

            <div id="listadoDocumentosSustentadosFondoNuevo" class="mdl-cell mdl-cell--12-col">
                <table class="mdl-data-table mdl-js-data-table" width="100%">
                    <thead>
                        <tr>
                            <th class="mdl-data-table__cell--non-numeric" style="width: 5%; padding: 0px;">
                            </th>
                            <th class="mdl-data-table__cell--non-numeric" style="width: 15%; text-align: center;">
                                Estado Documento
                            </th>
                            <th class="mdl-data-table__cell--non-numeric" style="text-align: center;">
                                Emisor
                            </th>
                            <th class="mdl-data-table__cell--non-numeric" style="width: 15%; text-align: center;">
                                Documento
                            </th>
                            <th class="mdl-data-table__cell--non-numeric" style="width: 10%; text-align: center;">
                                Importe
                            </th>
                            <th class="mdl-data-table__cell--non-numeric" style="width: 15%; text-align: center;">
                                Tipo Documento
                            </th>
                            <th class="mdl-data-table__cell--non-numeric" style="width: 10%; text-align: center;">
                                Ver
                            </th>
                        	<th class="mdl-data-table__cell--non-numeric" id="check_th" style="width: 10%; text-align: center;">
								<label class="mdl-checkbox mdl-js-checkbox  LabelDocumentosSustentados" for="CheckDocumentosSustentados" style="width: 100px" id="LabelDocumentosSustentados">
									<input type="checkbox" id="CheckDocumentosSustentados" class="mdl-checkbox__input CheckDocumentosSustentados" >
									<span class="mdl-checkbox__label" id="SpanDocumentosSustentados">Seleccion</span>
								</label>
                            </th>
                        </tr>
                    </thead>
                    <tbody id="DocumentosSustentados">
                        <?php foreach ($rsFondoDocumentosSustento as $documentoSustento) { ?>
                        <tr>
                            <td>
                                <a id="tool<?= $documentoSustento['dcu_id'] ?>"
                                    class="mdl-button mdl-js-button mdl-button--icon">
                                    <i class="material-icons">more_vert</i>
                                </a>
                                <ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext"
                                    for="tool<?= $documentoSustento['dcu_id'] ?>">
                                    <?php if ($itemFondo['dcu_estado'] == -1) { ?>
                                    <?php } elseif ($documentoSustento['dcu_estado'] == constant('DCN_DOCUMENTO_ESTADO_ID_REGISTRADO')) { ?>
                                        <?php if ($usuarioCreador) { ?>
                                            <li class="mdl-menu__item">
                                                <a href="#documentos/modificar-documento/<?= $documentoSustento['dcu_id'] ?>"
                                                    data-iddocumento="<?= $documentoSustento['dcu_id'] ?>">
                                                    <i class="material-icons">mode_edit</i> <span>Editar documento</span></a>
                                                </a>
                                            </li>
                                        <?php } ?>
                                    <?php } elseif ($documentoSustento['dcu_estado'] == constant('DCN_DOCUMENTO_ESTADO_ID_INGRESADO')) { ?>
                                        <?php if ($supervisorOperador == 1) { ?>
                                            <li class="mdl-menu__item">
                                                <a href="#" class="VF_btnAprobarDocumento"
                                                    data-iddocumento="<?= $documentoSustento['dcu_id'] ?>">
                                                    <i class="material-icons">check_circle</i> <span>Aprobar</span>
                                                </a>
                                            </li>
                                            <li class="mdl-menu__item">
                                                <a href="#" class="VF_btnDesaprobarDocumento"
                                                    data-iddocumento="<?= $documentoSustento['dcu_id'] ?>">
                                                    <i class="material-icons">cancel</i> <span>Desaprobar</span>
                                                </a>
                                            </li>
                                        <?php } ?>
                                    <?php } elseif ($documentoSustento['dcu_estado'] == constant('DCN_DOCUMENTO_ESTADO_ID_APROBADO')) { ?>
                                        <?php if ($rsFondo['fon_loc_id'] == constant('ID_LOCALIDAD_LIMA')) { ?>
                                            <?php if ($tipoUsuario == constant('ID_USUARIO_FINANCIERO') || $tipoUsuario == constant('ID_USUARIO_ADMINISTRADOR')) { ?>
                                                <?php if ($documentoSustento['dcu_cdo_id'] == constant('ID_CLASIFICACION_INTERNO')) { ?>
                                                    <li class="mdl-menu__item">
                                                        <a href="#" class="VF_linkCompletarItem"
                                                            data-iddocumento="<?= $documentoSustento['dcu_id'] ?>">
                                                            <i class="material-icons">check_circle</i> <span> Completar</span>
                                                        </a>
                                                    </li>
                                                <?php } elseif ($documentoSustento['dcu_cdo_id'] == constant('ID_CLASIFICACION_SERVICIOS_PUBLICOS')) { ?>
                                                    <li class="mdl-menu__item">
                                                        <a href="#" class="VF_linkCompletarItem"
                                                            data-iddocumento="<?= $documentoSustento['dcu_id'] ?>">
                                                            <i class="material-icons">check_circle</i> <span> Completar</span>
                                                        </a>
                                                    </li>
                                                <?php } elseif ($documentoSustento['dcu_cdo_id'] == constant('ID_CLASIFICACION_OTROS')) { ?>
                                                    <?php if ($documentoSustento['dcu_tdo_id'] == constant('ID_TIPO_DOC_PLANILLA') || $documentoSustento['dcu_tdo_id'] == constant('ID_TIPO_DOC_TRIBUTO')) { ?>
                                                        <li class="mdl-menu__item">
                                                            <a href="#" class="VF_linkCompletarItem"
                                                                data-iddocumento="<?= $documentoSustento['dcu_id'] ?>">
                                                                <i class="material-icons">check_circle</i> <span> Completar</span>
                                                            </a>
                                                        </li>
                                                    <?php } ?>
                                                <?php } ?>
                                            <?php } ?>
                                        <?php } else { ?>
                                            <?php if ($tipoUsuarioDocumentos == constant('ID_USUARIO_ADMINISTRADOR_PLANTA')) { ?>
                                                <li class="mdl-menu__item">
                                                    <a href="#" class="VF_linkAprobarAdmDocumento"
                                                        data-iddocumento="<?= $documentoSustento['dcu_id'] ?>">
                                                        <i class="material-icons">check_circle</i> <span>Aprobar ADM</span>
                                                    </a>
                                                </li>
                                                <li class="mdl-menu__item">
                                                    <a href="#" class="VF_linkDesaprobarAdmDocumento"
                                                        data-iddocumento="<?= $documentoSustento['dcu_id'] ?>">
                                                        <i class="material-icons">cancel</i> <span>Desaprobar ADM</span>
                                                    </a>
                                                </li>
                                            <?php } ?>
                                        <?php } ?>
                                    <?php } elseif ($documentoSustento['dcu_estado'] == constant('DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM')) { ?>
                                        <?php if ($tipoUsuario == constant('ID_USUARIO_FINANCIERO') || $tipoUsuario == constant('ID_USUARIO_ADMINISTRADOR')) { ?>
                                            <?php if ($documentoSustento['dcu_cdo_id'] == constant('ID_CLASIFICACION_INTERNO')) { ?>
                                                <li class="mdl-menu__item">
                                                    <a href="#" class="VF_linkCompletarItem"
                                                        data-iddocumento="<?= $documentoSustento['dcu_id'] ?>">
                                                        <i class="material-icons">check_circle</i> <span> Completar</span>
                                                    </a>
                                                </li>
                                            <?php } elseif ($documentoSustento['dcu_cdo_id'] == constant('ID_CLASIFICACION_SERVICIOS_PUBLICOS')) { ?>
                                                <li class="mdl-menu__item">
                                                    <a href="#" class="VF_linkCompletarItem"
                                                        data-iddocumento="<?= $documentoSustento['dcu_id'] ?>">
                                                        <i class="material-icons">check_circle</i> <span> Completar</span>
                                                    </a>
                                                </li>
                                            <?php } elseif ($documentoSustento['dcu_cdo_id'] == constant('ID_CLASIFICACION_OTROS')) { ?>
                                                <?php if ($documentoSustento['dcu_tdo_id'] == constant('ID_TIPO_DOC_PLANILLA') || $documentoSustento['dcu_tdo_id'] == constant('ID_TIPO_DOC_TRIBUTO')) { ?>
                                                    <li class="mdl-menu__item">
                                                        <a href="#" class="VF_linkCompletarItem"
                                                            data-iddocumento="<?= $documentoSustento['dcu_id'] ?>">
                                                            <i class="material-icons">check_circle</i> <span> Completar</span>
                                                        </a>
                                                    </li>
                                                <?php } ?>
                                            <?php } ?>
                                        <?php } ?>
                                    <?php } elseif ($documentoSustento['dcu_estado'] == constant('DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO')) { ?>
                                        <?php if ($usuarioCreador == 1) { ?>
                                            
                                        <?php } ?>
                                    <?php } elseif ($documentoSustento['dcu_estado'] == constant('DCN_DOCUMENTO_ESTADO_ID_ANULADO')) { ?>
                                        <?php if ($supervisorOperador == 1) { ?>
                                            <li class="mdl-menu__item">
                                                <a href="#" class="VF_btnAprobarDocumento"
                                                    data-iddocumento="<?= $documentoSustento['dcu_id'] ?>">
                                                    <i class="material-icons">check_circle</i> <span>Aprobar</span>
                                                </a>
                                            </li>
                                            <li class="mdl-menu__item">
                                                <a href="#" class="VF_btnDesaprobarDocumento"
                                                    data-iddocumento="<?= $documentoSustento['dcu_id'] ?>">
                                                    <i class="material-icons">cancel</i> <span>Desaprobar</span>
                                                </a>
                                            </li>
                                        <?php } ?>
                                    <?php } elseif ($documentoSustento['dcu_estado'] == constant('DCN_DOCUMENTO_ESTADO_ID_VERIFICADO')) { ?>
                                    <?php if ($tipoUsuario == constant('ID_USUARIO_FINANCIERO') || $tipoUsuario == constant('ID_USUARIO_ADMINISTRADOR')) { ?>
                                    <li class="mdl-menu__item"><a href="#" class="VF_linkCompletarItem"
                                            data-iddocumento="<?= $documentoSustento['dcu_id'] ?>"><i
                                                class="material-icons">check_circle</i> <span> Completar</span></a></li>
                                    <?php } ?>
                                    <?php } ?>
                                </ul>
                            </td>
                            <td class="mdl-data-table__cell--non-numeric">
                                <?= $documentoSustento['dcu_estado_format'] ?>
                            </td>
                            <td class="mdl-data-table__cell--non-numeric">
                                <?= $documentoSustento['dcu_rte_nombre'] ?>
                            </td>
                            <td class="mdl-data-table__cell--non-numeric">
                                <?= $documentoSustento['dcu_serie_numero'] ?>
                            </td>
                            <td class="mdl-data-table__cell--non-numeric" style="text-align: center;">
                                <?= $documentoSustento['dcu_importe'] ?>
                            </td>
                            <td class="mdl-data-table__cell--non-numeric" style="text-align: center;">
                                <?= $documentoSustento['tdo_nombre'] ?>
                            </td>
                            <td class="mdl-data-table__cell--non-numeric" style="text-align: center;">
                                <a class="mdl-button mdl-js-button mdl-button--icon mdl-button--colored VF_btnVerArchivo"
                                    data-iddocumento="<?= $documentoSustento['dcu_id'] ?>"
                                    <?php if ($documentoSustento['dcu_id'] == '') { ?> disabled <?php } ?>>
                                    <i class="material-icons">remove_red_eye</i>
                                </a>
                                <a href="#" target="popup"
                                    onclick="event.preventDefault();window.open('#documentos/ver-documento/<?= $documentoSustento['dcu_id'] ?>','name','width=1280,height=720')"
                                    class="mdl-button mdl-js-button mdl-button--icon mdl-button--colored">
                                    <i class="material-icons">call_made</i>
                                </a>
                            </td>
                            <td class="mdl-data-table__cell--non-numeric" style="text-align: left;">
                             	
                             	 <?php if ($documentoSustento['dcu_estado'] == constant('DCN_DOCUMENTO_ESTADO_ID_INGRESADO')) { ?>
	                                  <?php if ($supervisorOperador == 1) { ?>
	                                  
	                                	<label class="mdl-checkbox mdl-js-checkbox LabelAprobarDocumentosSustentados" for="CheckAprobarDocumentosSustentados<?= $documentoSustento['dcu_id'] ?>" style="width: 100px" id="LabelAprobarDocumentosSustentados<?= $documentoSustento['dcu_id'] ?>">
											<input type="checkbox" id="CheckAprobarDocumentosSustentados<?= $documentoSustento['dcu_id'] ?>" class="mdl-checkbox__input CheckDocumentosSustentados_Th CheckAprobarDocumentosSustentados" value="<?= $documentoSustento['dcu_id'] ?>" data-type="100" onchange="ValidCheckDocumentosSustentados(<?= $documentoSustento['dcu_id'] ?>, 100, $(this).is(':checked'));">
											<span class="mdl-checkbox__label"><b>Aprobar</b></span>
										</label>
										
										<label class="mdl-checkbox mdl-js-checkbox LabelDesaprobarDocumentosSustentados" for="CheckDesaprobarDocumentosSustentados<?= $documentoSustento['dcu_id'] ?>" style="width: 100px" id="LabelDesaprobarDocumentosSustentados<?= $documentoSustento['dcu_id'] ?>">
											<input type="checkbox" id="CheckDesaprobarDocumentosSustentados<?= $documentoSustento['dcu_id'] ?>" class="mdl-checkbox__input CheckDocumentosSustentados_Th CheckDesaprobarDocumentosSustentados" value="<?= $documentoSustento['dcu_id'] ?>" data-type="200" onchange="ValidCheckDocumentosSustentados(<?= $documentoSustento['dcu_id'] ?>, 200, $(this).is(':checked'));">
											<span class="mdl-checkbox__label"><b>Desaprobar</b></span>
										</label>
	                                  <?php } ?>
	                              <?php } ?>
                            </td>
                        </tr>
                        <?php } ?>
                        <tr></tr>
                        <tr></tr>
                    </tbody>
                </table>
            </div>
            <?php } ?>
            <?php } ?>
            <?php } ?>
            <?php } ?>

            <?php if (!$esFondoNuevo) { ?>
            <table class="mdl-data-table mdl-js-data-table" width="100%">
                <thead>
                    <tr>
                        <th class="mdl-data-table__cell--non-numeric" nowrap>Motivo</th>
                        <th class="mdl-data-table__cell--non-numeric" nowrap>Monto estimado</th>
                        <th class="mdl-data-table__cell--non-numeric" nowrap>Monto real</th>
                        <th class="mdl-data-table__cell--non-numeric" nowrap>Tipo Documento</th>
                        <th class="mdl-data-table__cell--non-numeric" nowrap>Ver</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rsFondoDetalle as $itemFondo) { ?>
                    <tr>
                        <td class="mdl-data-table__cell--non-numeric"><?= $itemFondo['fod_motivo'] ?></td>
                        <td class="mdl-data-table__cell--non-numeric" nowrap><?= $itemFondo['fod_monto_estimado'] ?></td>
                        <td class="mdl-data-table__cell--non-numeric" nowrap><?= $itemFondo['dcu_importe'] ?></td>
                        <td class="mdl-data-table__cell--non-numeric"><?= $itemFondo['tdo_nombre'] ?></td>
                        <td class="mdl-data-table__cell--non-numeric" nowrap>
                            <a class="mdl-button mdl-js-button mdl-button--icon mdl-button--colored VF_btnVerArchivo"
                                data-iddocumento="<?= $itemFondo['dcu_id'] ?>" <?php if ($itemFondo['dcu_id'] == '') { ?> disabled
                                <?php } ?>><i class="material-icons">remove_red_eye</i></a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
            <?php } ?>
        </div>
    </div>

    <div class="mdl-cell mdl-cell--3-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
        <div class="mdl-grid mdl-grid--no-margin_ext">
            <div class="mdl-cell mdl-cell--12-col">
                <div class="mdl-list">
                    <div class="mdl-list__item mdl-list__item--three-line">
                        <span class="mdl-list__item-primary-content">
                            <?php if ($rsPersonaCreador['prs_foto_perfil'] == 1) { ?>
                            <i class="material-icons mdl-list__item-avatar"
                                style="background: url(/svc/img/x40/fotoperfil_foto-<?= $rsPersonaCreador['prs_id'] ?>.png) center center;"></i>
                            <?php } else { ?>
                            <i class="material-icons mdl-list__item-avatar">person</i>
                            <?php } ?>
                            <span><?= $rsPersonaCreador['prs_nombres_format'] ?>
                                <?= $rsPersonaCreador['prs_apellido_paterno_format'] ?>
                                <?= $rsPersonaCreador['prs_apellido_materno_format'] ?>
                                <span style="color: #087A9E">
                                    <?= $rsPersonaCreador['prs_cargo_format'] ?>
                                </span>
                            </span>
                            <span class="mdl-list__item-text-body">
                                <small><strong><?= $rsPersonaCreador['foa_tipo_registrado'] ?> el:</strong></small>
                                <?= $rsPersonaCreador['fon_fecha_registro_format'] ?>
                                <?= $rsPersonaCreador['fon_hora_registro_format'] ?>
                            </span>
                        </span>
                    </div>
                </div>

                <?php if (!empty($listaPersonaAcciones)) { ?>
                <?php foreach ($listaPersonaAcciones as $personaAccion) { ?>
                <div class="mdl-list">
                    <div class="mdl-list__item mdl-list__item--three-line">
                        <span class="mdl-list__item-primary-content">
                            <?php if ($personaAccion['prs_foto_perfil'] == 1) { ?>
                            <i class="material-icons mdl-list__item-avatar"
                                style="background: url(/svc/img/x40/fotoperfil_foto-<?= $personaAccion['prs_id'] ?>.png) center center;"></i>
                            <?php } else { ?>
                            <i class="material-icons mdl-list__item-avatar">person</i>
                            <?php } ?>
                            <span>
                                <?= $personaAccion['prs_nombres_format'] ?>
                                <?= $personaAccion['prs_apellido_paterno_format'] ?>
                                <?= $personaAccion['prs_apellido_materno_format'] ?>
                                <span style="color: #087A9E">
                                    <?= $personaAccion['prs_cargo_format'] ?>
                                </span>
                            </span>
                            <?php if ($personaAccion['foa_observacion'] != '') { ?>
                            <div id="<?= $personaAccion['foa_observacion'] ?>" class="icon material-icons">textsms</div>
                            <div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
                                for="<?= $personaAccion['foa_observacion'] ?>">
                                <?= $personaAccion['foa_observacion'] ?>
                            </div>
                            <?php } ?>
                            <span class="mdl-list__item-text-body">
                                <small><strong><?= $personaAccion['foa_tipo_format'] ?> el:</strong></small>
                                <?= $personaAccion['foa_fecha_registro_format'] ?> a las
                                <?= $personaAccion['foa_hora_registro_format'] ?>
                            </span>
                        </span>
                    </div>
                </div>
                <?php } ?>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    var _idFondo = <?= $rsFondo['fon_id'] ?>;
    
    function ValidCheckSustentosFondo(id,type,check){
    	
	   if(type == 100){
		   	if(check == true){
		   		$('#CheckDesaprobarSustentosFondo'+id).prop('disabled',true);
		   		$('#LabelDesaprobarSustentosFondo'+id).addClass('is-disabled');
		   	}else{
		   		$('#CheckDesaprobarSustentosFondo'+id).prop('disabled',false);
		   		$('#LabelDesaprobarSustentosFondo'+id).removeClass('is-disabled');
		   	}
		}
		
		if(type == 200){
		   	if(check == true){
		   		$('#CheckAprobarSustentosFondo'+id).prop('disabled',true);
		   		$('#LabelAprobarSustentosFondo'+id).addClass('is-disabled');
		   	}else{
		   		$('#CheckAprobarSustentosFondo'+id).prop('disabled',false);
		   		$('#LabelAprobarSustentosFondo'+id).removeClass('is-disabled');
		   	}
		}
	}
	
	function ValidCheckDocumentosSustentados(id,type,check){
    	
	   if(type == 100){
		   	if(check == true){
		   		$('#CheckDesaprobarDocumentosSustentados'+id).prop('disabled',true);
		   		$('#LabelDesaprobarDocumentosSustentados'+id).addClass('is-disabled');
		   	}else{
		   		$('#CheckDesaprobarDocumentosSustentados'+id).prop('disabled',false);
		   		$('#LabelDesaprobarDocumentosSustentados'+id).removeClass('is-disabled');
		   	}
		}
		
		if(type == 200){
		   	if(check == true){
		   		$('#CheckAprobarDocumentosSustentados'+id).prop('disabled',true);
		   		$('#LabelAprobarDocumentosSustentados'+id).addClass('is-disabled');
		   	}else{
		   		$('#CheckAprobarDocumentosSustentados'+id).prop('disabled',false);
		   		$('#LabelAprobarDocumentosSustentados'+id).removeClass('is-disabled');
		   	}
		}
	}
	
	function AprobadosSustentosFondo(){

		let valoresCheckAprobar = [];
		let valoresCheckDesaprobar = [];
		
		let listaValoresCheckAprobar = '';
		
		$("#SustentosFondos input[type=checkbox]:checked").each(function(){
			
			if($(this).data('type') == 100){
				valoresCheckAprobar.push(this.value);
				
				if(listaValoresCheckAprobar == ''){
					
					listaValoresCheckAprobar = '<li>'+this.value+'</li>';
					
				}else{
					
					listaValoresCheckAprobar = listaValoresCheckAprobar+'<li>'+this.value+'</li>';
				}
			}
			
			if($(this).data('type') == 200){
				valoresCheckDesaprobar.push(this.value);
			}
		    
		});
		
		if(valoresCheckAprobar.length > 0){
			MainDialog({
                tipo: 'confirm',
                titulo: 'Aviso!',
                contenido: 'Se procederá <b> APROBAR </b> los siguientes documentos seleccionados:</br> <b><ol>'+ listaValoresCheckAprobar +'</ol></b> ¿Desea continuar?',
                idDialog: '#BP_DialogConfirm',
                botones: {
                    aceptar: {
                        idAceptar: '#BP_btnDialogConfirmar',
                        visible: true,
                        click: function() {
                        		var y = 0;
								for( var x = 0; valoresCheckAprobar.length > x; x++){
									$.ajax({
										method: 'POST',
										url: '/documentos/wsg/procesos-listado-documento/aprobar-documento',
										data: { idDocumento: valoresCheckAprobar[x] }
									}).done(function(jsn) { 
										
										y++;
										
										if(valoresCheckAprobar.length == y){
											
											//console.log('se aprobo el documento'+valoresCheckAprobar[y - 1]);
											//console.log('completo');
											DesaprobadosSustentosFondo();	
											
										}else{
											//console.log('se aprobo el documento'+valoresCheckAprobar[y - 1]);
											
										}
										
									});
								}
                        }
                    },
                    cancelar: {
                        idCancelar: '#BP_btnDialogCancelar',
                        click: function() { DesaprobadosSustentosFondo();}
                    }
                }
            });
			
		}else{
			DesaprobadosSustentosFondo();
		}
	}
	
	function AprobadosDocumentosSustentados(){

		let valoresCheckAprobar = [];
		let valoresCheckDesaprobar = [];
		
		let listaValoresCheckAprobar = '';
		
		
		
		$("#DocumentosSustentados input[type=checkbox]:checked").each(function(){
			
			if($(this).data('type') == 100){
				valoresCheckAprobar.push(this.value);
				
				if(listaValoresCheckAprobar == ''){
					listaValoresCheckAprobar = '<li>'+this.value+'</li>';
				}else{
					listaValoresCheckAprobar = listaValoresCheckAprobar+'<li>'+this.value+'</li>';
				}
			}
			
			if($(this).data('type') == 200){
				valoresCheckDesaprobar.push(this.value);
			}
		    
		});
		
		
		if(valoresCheckAprobar.length > 0){
			MainDialog({
                tipo: 'confirm',
                titulo: 'Aviso!',
                contenido: 'Se procederá <b> APROBAR </b> los siguientes documentos seleccionados:</br> <b><ol>'+ listaValoresCheckAprobar +'</ol></b> ¿Desea continuar?',
                idDialog: '#BP_DialogConfirm',
                botones: {
                    aceptar: {
                        idAceptar: '#BP_btnDialogConfirmar',
                        visible: true,
                        click: function() {
                        		var y = 0;
								for( var x = 0; valoresCheckAprobar.length > x;x++){
									$.ajax({
										method: 'POST',
										url: '/documentos/wsg/procesos-listado-documento/aprobar-documento',
										data: { idDocumento: valoresCheckAprobar[x] }
									}).done(function(jsn) { 
										
										y++;
										
										if(valoresCheckAprobar.length == y){
											
											//console.log('se aprobo el documento'+valoresCheckAprobar[y - 1]);
											//console.log('completo');
											DesaprobadosDocumentosSustentados();	
											
										}else{
											//console.log('se aprobo el documento'+valoresCheckAprobar[y - 1]);
											
										}
									
									});
								}
                        }
                    },
                    cancelar: {
                        idCancelar: '#BP_btnDialogCancelar',
                        click: function() { DesaprobadosDocumentosSustentados();}
                    }
                }
            });
			
		}else{
			DesaprobadosDocumentosSustentados();
		}
	}
	
	
	function DesaprobadosSustentosFondo(){
		
		let valoresCheckAprobar = [];
		let valoresCheckDesaprobar = [];
		
		let listaValoresCheckDesaprobar = '';
		
		$("#SustentosFondos input[type=checkbox]:checked").each(function(){
			
			if($(this).data('type') == 100){
				valoresCheckAprobar.push(this.value);
			}
			
			if($(this).data('type') == 200){
				valoresCheckDesaprobar.push(this.value);
				
				if(listaValoresCheckDesaprobar == ''){
					listaValoresCheckDesaprobar = '<li>'+this.value+'</li>';
				}else{
					listaValoresCheckDesaprobar = listaValoresCheckDesaprobar+'<li>'+this.value+'</li>';
				}
				
			}
		    
		});
		
		if(valoresCheckDesaprobar.length > 0){
			MainDialog({
                tipo: 'confirm',
                titulo: 'Aviso!',
                contenido: 'Se procederá a <b> DESAPROBAR </b> los siguientes documentos: </br><b><ol>'+ listaValoresCheckDesaprobar +'</ol></b> ¿Desea continuar?',
                idDialog: '#BP_DialogConfirm',
                botones: {
                    aceptar: {
                        idAceptar: '#BP_btnDialogConfirmar',
                        visible: true,
                        click: function() {
                        		var y = 0;
								for( var x = 0; valoresCheckDesaprobar.length > x; x++){
									$.ajax({
										method: 'POST',
										url: '/documentos/wsg/procesos-listado-documento/desaprobar-documento',
										data: { idDocumento: valoresCheckDesaprobar[x] }
									}).done(function(jsn) {
										
										y++;
										
										if(valoresCheckDesaprobar.length == y){
											
											location.reload();
											
										}else{
											//console.log('se aprobo el documento'+valoresCheckDesaprobar[y - 1]);
											
										}
										
									});
								}
						
                        }
                    },
                    cancelar: {
                        idCancelar: '#BP_btnDialogCancelar',
                         click: function() { location.reload(); }
                    }
                }
            });
		}else{
			 location.reload();
		}
	}

	
	function DesaprobadosDocumentosSustentados(){
		
		let valoresCheckAprobar = [];
		let valoresCheckDesaprobar = [];
		
		let listaValoresCheckDesaprobar = '';
		
		$("#DocumentosSustentados input[type=checkbox]:checked").each(function(){
			
			if($(this).data('type') == 100){
				valoresCheckAprobar.push(this.value);
			}
			
			if($(this).data('type') == 200){
				valoresCheckDesaprobar.push(this.value);
				if(listaValoresCheckDesaprobar == ''){
					listaValoresCheckDesaprobar = '<li>'+this.value+'</li>';
				}else{
					listaValoresCheckDesaprobar = listaValoresCheckDesaprobar+'<li>'+this.value+'</li>';
				}
			}
		    
		});
		
		if(valoresCheckDesaprobar.length > 0){
			MainDialog({
                tipo: 'confirm',
                titulo: 'Aviso!',
                contenido: 'Se procederá a <b> DESAPROBAR </b> los siguientes documentos: </br> <b><ol>'+ listaValoresCheckDesaprobar +'</ol></b> ¿Desea continuar?',
                idDialog: '#BP_DialogConfirm',
                botones: {
                    aceptar: {
                        idAceptar: '#BP_btnDialogConfirmar',
                        visible: true,
                        click: function() {
                        		var y = 0;
								for( var x = 0; valoresCheckDesaprobar.length > x; x++){
									$.ajax({
										method: 'POST',
										url: '/documentos/wsg/procesos-listado-documento/desaprobar-documento',
										data: { idDocumento: valoresCheckDesaprobar[x] }
									}).done(function(jsn) { 
										
										y++;
										
										if(valoresCheckDesaprobar.length == y){
											
											//console.log('se aprobo el documento'+valoresCheckDesaprobar[y - 1]);
											//console.log('completo');
											location.reload();
											
										}else{
											//console.log('se aprobo el documento'+valoresCheckDesaprobar[y - 1]);
											
										}
										
									});
								}
                        }
                    },
                    cancelar: {
                        idCancelar: '#BP_btnDialogCancelar',
                         click: function() { location.reload(); }
                    }
                }
            });
		}else{
			 location.reload();
		}
	}
        

    var startPage = function() {
	
	 var check = $("#SustentosFondo input[type=checkbox]").length;
	 
	 if(check > 0){
	   	 $("#CheckSustentosFondo").removeClass("hidden");
	   	 $("#SpanSustentosFondo").removeClass("hidden");
	   	 $('#LabelSustentosFondo').removeClass('hidden');
	  }else{
	   	 $("#CheckSustentosFondo").addClass("hidden");
	   	 $("#SpanSustentosFondo").addClass("hidden");
	   	 $('#LabelSustentosFondo').addClass('hidden');
	  }
	
	$("#CheckSustentosFondo").change(function() {
	    if( $('#CheckSustentosFondo').is(':checked') ) 
	    {
	        $('.CheckAprobarSustentosFondo').prop('checked', true); 
	        $('.LabelAprobarSustentosFondo').addClass('is-checked'); 
	        
	        
	        $('.CheckDesaprobarSustentosFondo').prop('disabled', true);
	        $('.LabelDesaprobarSustentosFondo').addClass('is-disabled'); 
	      
	        
	        $("#BtnGuardarSustentosFondo").removeClass("hidden");
	        
	    } else 
	    {
	        $('.CheckSustentosFondo_Th').prop('checked', false);
	        $('.CheckSustentosFondo_Th').prop('disabled',false);
	        
	        $('.LabelAprobarSustentosFondo').removeClass('is-checked'); 
	        $('.LabelDesaprobarSustentosFondo').removeClass('is-checked');
	        
	        $('.LabelAprobarSustentosFondo').removeClass('is-disabled'); 
	        $('.LabelDesaprobarSustentosFondo').removeClass('is-disabled'); 
	        
	        $("#BtnGuardarSustentosFondo").addClass("hidden");
	    }
	});
	
	
	$(".CheckSustentosFondo_Th").change(function() {
		
	   var checked = $(".CheckSustentosFondo_Th:checked").length;
	   
	   if(checked > 0){
	   	
	   	$('#CheckSustentosFondo').prop('checked', true);  
	    $('#LabelSustentosFondo').addClass('is-checked'); 
	   	
	   	 $("#BtnGuardarSustentosFondo").removeClass("hidden");
	   	 
	   }else{
	   	$('#CheckSustentosFondo').prop('checked', false);  
	   	$('#LabelSustentosFondo').removeClass('is-checked'); 
	   	
	   	 $("#BtnGuardarSustentosFondo").addClass("hidden");
	   }
	   
	});


//--------------------------------------------------------------------------------------------------------------------------------

 var check = $("#DocumentosSustentados input[type=checkbox]").length;
	 
	 if(check > 0){
	   	 $("#CheckDocumentosSustentados").removeClass("hidden");
	   	 $("#SpanDocumentosSustentados").removeClass("hidden");
	   	 $('#LabelDocumentosSustentados').removeClass('hidden');
	  }else{
	   	 $("#CheckDocumentosSustentados").addClass("hidden");
	   	 $("#SpanDocumentosSustentados").addClass("hidden");
	   	 $('#LabelDocumentosSustentados').addClass('hidden');
	  }
	
	$("#CheckDocumentosSustentados").change(function() {
	    if( $('#CheckDocumentosSustentados').is(':checked') ) 
	    {
	        $('.CheckAprobarDocumentosSustentados').prop('checked', true); 
	        $('.LabelAprobarDocumentosSustentados').addClass('is-checked'); 
	        
	        
	        $('.CheckDesaprobarDocumentosSustentados').prop('disabled', true);
	        $('.LabelDesaprobarDocumentosSustentados').addClass('is-disabled'); 
	      
	        
	        $("#BtnGuardarDocumentosSustentados").removeClass("hidden");
	        
	    } else 
	    {
	        $('.CheckDocumentosSustentados_Th').prop('checked', false);
	        $('.CheckDocumentosSustentados_Th').prop('disabled',false);
	        
	        $('.LabelAprobarDocumentosSustentados').removeClass('is-checked'); 
	        $('.LabelDesaprobarDocumentosSustentados').removeClass('is-checked');
	        
	        $('.LabelAprobarDocumentosSustentados').removeClass('is-disabled'); 
	        $('.LabelDesaprobarDocumentosSustentados').removeClass('is-disabled'); 
	        
	        $("#BtnGuardarDocumentosSustentados").addClass("hidden");
	    }
	});
	
	
	$(".CheckDocumentosSustentados_Th").change(function() {
		
	   var checked = $(".CheckDocumentosSustentados_Th:checked").length;
	   
	   if(checked > 0){
	   	
	   	$('#CheckDocumentosSustentados').prop('checked', true);  
	    $('#LabelDocumentosSustentados').addClass('is-checked'); 
	   	
	   	 $("#BtnGuardarDocumentosSustentados").removeClass("hidden");
	   	 
	   }else{
	   	$('#CheckDocumentosSustentados').prop('checked', false);  
	   	$('#LabelDocumentosSustentados').removeClass('is-checked'); 
	   	
	   	 $("#BtnGuardarDocumentosSustentados").addClass("hidden");
	   }
	   
	});



//---------------------------------------------------------------------------------------------------------------------------------


    	
    	
    	
        $('#VF_btnVolverListado').click(function(e) {
            e.preventDefault();
            location.href = '/#fondos/listado-fondos';
        });

        $('#VF_btnPrevious').click(function(e) {
            e.preventDefault();
            location.href = '/#fondos/ver-fondo/<?= $previous ?>';
        });

        $('#VF_btnNext').click(function(e) {
            e.preventDefault();
            location.href = '/#fondos/ver-fondo/<?= $next ?>';
        });

        $('.MF_linkVistaPreviaXml').click(function(e) {
            e.preventDefault();
            var _idDocumento = $(this).data('iddocumento');

            MainDialog({
                tipo: 'prompt',
                titulo: 'Vista previa del documento',
                tipoContenido: 'ajax',
                idDialog: '#BP_DialogPromptXlarge',
                contenido: {
                    url: '/documentos/wsg/procesos-registro-documento/vista-previa-documento-guardado/',
                    datos: {
                        idDocumento: _idDocumento
                    },
                    success: function() {
                        UpdateMDL();
                    }
                },
                botones: {
                    aceptar: {
                        idAceptar: '#BP_btnDialogPromptXlargeActualizar',
                        visible: false
                    },
                    cancelar: {
                        idCancelar: '#BP_btnDialogPromptXlargeCancelar'
                    }
                }
            });
        });

        $('#VF_btnEditarFondo').click(function(e) {
            e.preventDefault();
            location.href = '/#fondos/modificar-fondo/' + _idFondo;
        });

        $('#VF_btnEliminarFondo').click(function(e) {
            e.preventDefault();

            MainDialog({
                tipo: 'confirm',
                titulo: 'Advertencia!',
                contenido: '¿Desea eliminar la solicitud de fondo junto a los items y/o sustentos que están en petición?.',
                idDialog: '#BP_DialogConfirm',
                botones: {
                    aceptar: {
                        idAceptar: '#BP_btnDialogConfirmar',
                        visible: true,
                        click: function() {
                            $.ajax({
                                method: 'POST',
                                url: '/fondos/wsg/procesos-listado-fondos/eliminar-fondo',
                                data: {
                                    idFondo: _idFondo
                                }
                            }).done(function(jsn) {
                                location.href = '/#fondos/listado-fondos';
                            });
                        }
                    },
                    cancelar: {
                        idCancelar: '#BP_btnDialogCancelar'
                    }
                }
            });
        });

        $('#VF_btnIngresarFondo').click(function(e) {
            e.preventDefault();

            MainDialog({
                tipo: 'confirm',
                titulo: 'Precaución!',
                contenido: 'Esta por ingresar la solicitud de fondo. ¿Desea continuar?',
                idDialog: '#BP_DialogConfirm',
                botones: {
                    aceptar: {
                        idAceptar: '#BP_btnDialogConfirmar',
                        visible: true,
                        click: function() {
                            $.ajax({
                                method: 'POST',
                                url: '/fondos/wsg/procesos-listado-fondos/ingresar-fondo',
                                data: {
                                    idFondo: _idFondo
                                }
                            }).done(function(jsn) {
                                location.reload();
                            });
                        }
                    },
                    cancelar: {
                        idCancelar: '#BP_btnDialogCancelar'
                    }
                }
            });
        });

        $('#VF_btnAprobarFondo').click(function(e) {
            e.preventDefault();
            <?php if (!$esFondoNuevo) { ?>
            	aprobarFondo();
            <?php } else { ?>
	            <?php if ($aprobarFondoNuevo) { ?>
	            	aprobarFondo();
	            <?php } else { ?>
	            	alert('Tiene que aprobar todos los documentos para realizar esta acción.');
	            <?php } ?>
            <?php } ?>
        });

        function aprobarFondo() {
            MainDialog({
                tipo: 'confirm',
                titulo: 'Precaución!',
                contenido: 'Esta por aprobar la solicitud de fondo. ¿Desea continuar?',
                idDialog: '#BP_DialogConfirm',
                botones: {
                    aceptar: {
                        idAceptar: '#BP_btnDialogConfirmar',
                        visible: true,
                        click: function() {
                            $.ajax({
                                method: 'POST',
                                url: '/fondos/wsg/procesos-listado-fondos/aprobar-fondo',
                                data: {
                                    idFondo: _idFondo
                                }
                            }).done(function(jsn) {
                                location.reload();
                            });
                        }
                    },
                    cancelar: {
                        idCancelar: '#BP_btnDialogCancelar'
                    }
                }
            });
        }

        $('#VF_btnDesaprobarFondo').click(function(e) {
            e.preventDefault();
            <?php if (!$esFondoNuevo) { ?>
            desaprobarFondo();
            <?php } else { ?>
            <?php if ($aprobarFondoNuevo) { ?>
            desaprobarFondo();
            <?php } else { ?>
            alert('Primero debe desaprobar todos los documentos que sustentan este fondo por reembolso.');
            <?php } ?>
            <?php } ?>
        });

        function desaprobarFondo() {
            MainDialog({
                tipo: 'prompt',
                titulo: 'Desaprobar solicitud de fondo',
                tipoContenido: 'ajax',
                idDialog: '#BP_DialogPromptMedium',
                contenido: {
                    url: '/fondos/wsg/procesos-listado-fondos/contenido-desaprobar-fondo',
                    datos: {
                        idFondo: _idFondo
                    },
                    frmAjx: {
                        idFrm: '#LF_frmDesaprobarFondo',
                        success: function(data) {
                            if (data.status == 1) {
                                if (data.error.LF_motivo !== undefined && data.error
                                    .LF_motivo != '') {
                                    SetErrMDL('#LF_motivo', false);
                                }
                            } else if (data.status == 2) {
                                location.reload();
                            }
                        }
                    },
                    success: function() {
                        UpdateMDL();
                    }
                },
                botones: {
                    aceptar: {
                        idAceptar: '#BP_btnDialogPromptMediumActualizar',
                        visible: true
                    },
                    cancelar: {
                        idCancelar: '#BP_btnDialogPromptMediumCancelar'
                    }
                }
            });
        }

        if (document.getElementById('VF_btnFormatearFondo') !== null &&
            document.getElementById('VF_btnFormatearFondo') !== 'undefined') {
            document.getElementById('VF_btnFormatearFondo').onclick = function(e) {
                e.preventDefault();
                MainDialog({
                    tipo: 'prompt',
                    titulo: 'Formatear Fondo',
                    tipoContenido: 'ajax',
                    idDialog: '#BP_DialogPromptSmall',
                    contenido: {
                        url: '/fondos/wsg/procesos-listado-fondos/contenido-formatear-fondo',
                        datos: {
                            idFondo: _idFondo
                        },
                        frmAjx: {
                            idFrm: '#LF_frmFormatearFondo',
                            success: function(data) {
                                if (data.status == 1) {} else if (data.status == 2) {
                                    location.reload();
                                }
                            }
                        },
                        success: function() {
                            UpdateMDL();
                        }
                    },
                    botones: {
                        aceptar: {
                            idAceptar: '#BP_btnDialogPromptSmallActualizar',
                            visible: true
                        },
                        cancelar: {
                            idCancelar: '#BP_btnDialogPromptSmallCancelar'
                        }
                    }
                });
            }
        }

        $('#VF_btnCancelarFondo').click(function(e) {
            e.preventDefault();

            MainDialog({
                tipo: 'prompt',
                titulo: 'Cancelar solicitud de fondo',
                tipoContenido: 'ajax',
                idDialog: '#BP_DialogPromptMedium',
                contenido: {
                    url: '/fondos/wsg/procesos-listado-fondos/contenido-cancelar-fondo',
                    datos: {
                        idFondo: _idFondo
                    },
                    frmAjx: {
                        idFrm: '#LF_frmCancelarFondo',
                        success: function(data) {
                            if (data.status == 1) {
                                if (data.error.LF_motivo !== undefined && data.error
                                    .LF_motivo != '') {
                                    SetErrMDL('#LF_motivo', false);
                                }
                                if (data.error.error_items_en_proceso !== undefined && data
                                    .error.error_items_en_proceso != '') {
                                    alert(data.error.error_items_en_proceso);
                                }
                            } else if (data.status == 2) {
                                location.reload();
                            }
                        }
                    },
                    success: function() {
                        UpdateMDL();
                    }
                },
                botones: {
                    aceptar: {
                        idAceptar: '#BP_btnDialogPromptMediumActualizar',
                        visible: true
                    },
                    cancelar: {
                        idCancelar: '#BP_btnDialogPromptMediumCancelar'
                    }
                }
            });
        });

        $('#VF_btnAtenderFondo').click(function(e) {
            e.preventDefault();
            location.href = '/#fondos/modificar-rendicion/<?= $rsFondoRendicion['fre_id'] ?>';
        });

        <?php if ($esFondoNuevo) { ?>
	        $('#listenerListadoItemsFondoNuevo').click(function(e) {
	            e.preventDefault();
	            if ($("#listadoItemsFondoNuevo").css("display") == "none") {
	                $("#listadoItemsFondoNuevo").show();
	            } else {
	                $("#listadoItemsFondoNuevo").hide();
	            }
	        });

	        <?php if ($constanciaEntregaFondos['numero_items'] != 0) { ?>
	        $('#listenerConstanciaEntregaFondos').click(function(e) {
	            e.preventDefault();
	            if ($("#constanciaEntregaFondos").css("display") == "none") {
	                $("#constanciaEntregaFondos").show();
	            } else {
	                $("#constanciaEntregaFondos").hide();
	            }
	        });
	
	        $('#listenerListadoDocumentosSustentadosFondoNuevo').click(function(e) {
	            e.preventDefault();
	            if ($("#listadoDocumentosSustentadosFondoNuevo").css("display") == "none") {
	                $("#listadoDocumentosSustentadosFondoNuevo").show();
	            } else {
	                $("#listadoDocumentosSustentadosFondoNuevo").hide();
	            }
	        });
	
	        $('.VF_btnVerConstanciaEntregaFondo').click(function(e) {
	            e.preventDefault();
	            var idconstanciaentregafondo = $(this).data('idconstanciaentregafondo');
	            $.ajax({
	                method: 'POST',
	                url: '/main/ws/copiar-archivo-public',
	                data: {
	                    modulo: 43, //Submódulo de rendiciones
	                    origen: 'rendiciones/<?= $rsEmpresa['emp_id'] ?>/adjunto',
	                    destino: 'rendiciones/<?= $rsEmpresa['emp_id'] ?>/adjunto',
	                    id: idconstanciaentregafondo,
	                },
	            }).done(function(jsn) {
	                console.log(jsn);
	                if (jsn.status == 2) {
	                    window.open(jsn.url, '_blank').focus();
	                } else {
	                    alert(jsn.error);
	                }
	            });
	        });
	        <?php } ?>

        $('#listenerInformacionGeneralFondo').click(function(e) {
            e.preventDefault();
            if ($("#informacionGeneralFondo").css("display") == "none") {
                $("#informacionGeneralFondo").show();
            } else {
                $("#informacionGeneralFondo").hide();
            }
        });

        $('#listenerArchivosAdjuntos').click(function(e) {
            e.preventDefault();
            if ($("#archivosAdjuntos").css("display") == "none") {
                $("#archivosAdjuntos").show();
            } else {
                $("#archivosAdjuntos").hide();
            }
        });

        $('#listenerListadoSustentosFondoReembolso').click(function(e) {
            e.preventDefault();
            if ($("#listadoSustentosFondoReembolso").css("display") == "none") {
                $("#listadoSustentosFondoReembolso").show();
            } else {
                $("#listadoSustentosFondoReembolso").hide();
            }
        });

        $('.VF_btnAprobarDocumento').click(function(e) {
            e.preventDefault();
            var _idDocumento = $(this).data('iddocumento');
            MainDialog({
                tipo: 'confirm',
                titulo: 'Precaución!',
                contenido: 'Esta por aprobar el documento. ¿Desea continuar?',
                idDialog: '#BP_DialogConfirm',
                botones: {
                    aceptar: {
                        idAceptar: '#BP_btnDialogConfirmar',
                        visible: true,
                        click: function() {
                            $.ajax({
                                method: 'POST',
                                url: '/documentos/wsg/procesos-listado-documento/aprobar-documento',
                                data: {
                                    idDocumento: _idDocumento
                                }
                            }).done(function(jsn) {
                                location.reload();
                            });
                        }
                    },
                    cancelar: {
                        idCancelar: '#BP_btnDialogCancelar'
                    }
                }
            });
        });

        $('.VF_btnAprobarDocumentoReposicion').click(function(e) {
            e.preventDefault();
            var _idDocumento = $(this).attr('data-iddocumento');
            MainDialog({
                tipo: 'confirm',
                titulo: 'Precaución!',
                contenido: 'Esta por aprobar el documento. ¿Desea continuar?',
                idDialog: '#BP_DialogConfirm',
                botones: {
                    aceptar: {
                        idAceptar: '#BP_btnDialogConfirmar',
                        visible: true,
                        click: function() {
                            $.ajax({
                                method: 'POST',
                                url: '/documentos/wsg/procesos-listado-documento/aprobar-documento-reposicion',
                                data: {
                                    idDocumento: _idDocumento
                                }
                            }).done(function(jsn) {
                                location.reload();
                            });
                        }
                    },
                    cancelar: {
                        idCancelar: '#BP_btnDialogCancelar'
                    }
                }
            });
        });

        $('.VF_linkAprobarAdmDocumento').click(function(e) {
            e.preventDefault();
            var _idDocumento = $(this).data('iddocumento');
            MainDialog({
                tipo: 'confirm',
                titulo: 'Precaución!',
                contenido: 'Esta por aprobar el documento. ¿Desea continuar?',
                idDialog: '#BP_DialogConfirm',
                botones: {
                    aceptar: {
                        idAceptar: '#BP_btnDialogConfirmar',
                        visible: true,
                        click: function() {
                            $.ajax({
                                method: 'POST',
                                url: '/documentos/wsg/procesos-listado-documento/aprobar-adm-documento',
                                data: {
                                    idDocumento: _idDocumento
                                }
                            }).done(function(jsn) {
                                location.reload();
                            });
                        }
                    },
                    cancelar: {
                        idCancelar: '#BP_btnDialogCancelar'
                    }
                }
            });
        });

        $('.VF_btnDesaprobarDocumento').click(function(e) {
            e.preventDefault();
            var _idDocumento = $(this).data('iddocumento');
            MainDialog({
                tipo: 'prompt',
                titulo: 'Desaprobar documento',
                tipoContenido: 'ajax',
                idDialog: '#BP_DialogPromptMedium',
                contenido: {
                    url: '/documentos/wsg/procesos-listado-documento/contenido-desaprobar-documento',
                    datos: {
                        idDocumento: _idDocumento
                    },
                    frmAjx: {
                        idFrm: '#LD_frmDesaprobarDocumento',
                        success: function(data) {
                            if (data.status == 1) {
                                if (data.error.LD_motivo !== undefined && data.error
                                    .LD_motivo != '') {
                                    SetErrMDL('#LD_motivo', false);
                                }
                            } else if (data.status == 2) {
                                location.reload();
                            }
                        }
                    },
                    success: function() {
                        UpdateMDL();
                    }
                },
                botones: {
                    aceptar: {
                        idAceptar: '#BP_btnDialogPromptMediumActualizar',
                        visible: true
                    },
                    cancelar: {
                        idCancelar: '#BP_btnDialogPromptMediumCancelar'
                    }
                }
            });

        });

        $('.VF_btnDesaprobarDocumentoReposicion').click(function(e) {
            e.preventDefault();
            var _idDocumento = $(this).attr('data-iddocumento');
            MainDialog({
                tipo: 'prompt',
                titulo: 'Desaprobar documento',
                tipoContenido: 'ajax',
                idDialog: '#BP_DialogPromptMedium',
                contenido: {
                    url: '/documentos/wsg/procesos-listado-documento/contenido-desaprobar-documento-reposicion',
                    datos: {
                        idDocumento: _idDocumento
                    },
                    frmAjx: {
                        idFrm: '#LF_frmDesaprobarDocumentoReposicion',
                        success: function(data) {
                            if (data.status == 1) {
                                if (data.error.LF_motivo !== undefined && data.error
                                    .LF_motivo != '') {
                                    SetErrMDL('#LF_motivo', false);
                                }
                            } else if (data.status == 2) {
                                location.reload();
                            }
                        }
                    },
                    success: function() {
                        UpdateMDL();
                    }
                },
                botones: {
                    aceptar: {
                        idAceptar: '#BP_btnDialogPromptMediumActualizar',
                        visible: true
                    },
                    cancelar: {
                        idCancelar: '#BP_btnDialogPromptMediumCancelar'
                    }
                }
            });
        });

        $('.VF_btnDesaprobarAdmDocumento').click(function(e) {
            e.preventDefault();
            var _idDocumento = $(this).data('iddocumento');
            MainDialog({
                tipo: 'prompt',
                titulo: 'Desaprobar documento',
                tipoContenido: 'ajax',
                idDialog: '#BP_DialogPromptMedium',
                contenido: {
                    url: '/documentos/wsg/procesos-listado-documento/contenido-desaprobar-documento',
                    datos: {
                        idDocumento: _idDocumento
                    },
                    frmAjx: {
                        idFrm: '#LD_frmDesaprobarDocumento',
                        success: function(data) {
                            if (data.status == 1) {
                                if (data.error.LD_motivo !== undefined && data.error
                                    .LD_motivo != '') {
                                    SetErrMDL('#LD_motivo', false);
                                }
                            } else if (data.status == 2) {
                                location.reload();
                            }
                        }
                    },
                    success: function() {
                        UpdateMDL();
                    }
                },
                botones: {
                    aceptar: {
                        idAceptar: '#BP_btnDialogPromptMediumActualizar',
                        visible: true
                    },
                    cancelar: {
                        idCancelar: '#BP_btnDialogPromptMediumCancelar'
                    }
                }
            });

        });

        $('.VF_btnIngresarDocumento').click(function(e) {
            e.preventDefault();
            var _idDocumento = $(this).data('iddocumento');
            MainDialog({
                tipo: 'confirm',
                titulo: 'Precaución!',
                contenido: 'Esta por ingresar el documento. ¿Desea continuar?',
                idDialog: '#BP_DialogConfirm',
                botones: {
                    aceptar: {
                        idAceptar: '#BP_btnDialogConfirmar',
                        visible: true,
                        click: function() {
                            $.ajax({
                                method: 'POST',
                                url: '/documentos/wsg/procesos-listado-documento/ingresar-documento',
                                data: {
                                    idDocumento: _idDocumento
                                }
                            }).done(function(jsn) {
                                location.reload();
                            });
                        }
                    },
                    cancelar: {
                        idCancelar: '#BP_btnDialogCancelar'
                    }
                }
            });
        });

        $('.VF_btnIngresarDocumentoReposicion').click(function(e) {
            e.preventDefault();
            var _idDocumento = $(this).attr('data-iddocumento');
            MainDialog({
                tipo: 'confirm',
                titulo: 'Precaución!',
                contenido: 'Esta por ingresar el documento. ¿Desea continuar?',
                idDialog: '#BP_DialogConfirm',
                botones: {
                    aceptar: {
                        idAceptar: '#BP_btnDialogConfirmar',
                        visible: true,
                        click: function() {
                            $.ajax({
                                method: 'POST',
                                url: '/documentos/wsg/procesos-listado-documento/ingresar-documento-reposicion',
                                data: {
                                    idDocumento: _idDocumento
                                }
                            }).done(function(jsn) {
                                location.reload();
                            });
                        }
                    },
                    cancelar: {
                        idCancelar: '#BP_btnDialogCancelar'
                    }
                }
            });
        });

        $('#VF_btnSaldoFavor').click(function(e) {
            e.preventDefault();
            MainDialog({
                tipo: 'prompt',
                titulo: 'Finalizar proceso del fondo',
                tipoContenido: 'ajax',
                idDialog: '#BP_DialogPromptMedium',
                contenido: {
                    url: '/fondos/wsg/procesos-ver-fondo/contenido-finalizar-fondo',
                    datos: {
                        idFondo: _idFondo,
                        <?php if ($entregarDinero) { ?>
                        entregarDinero: 1,
                        <?php } else { ?>
                        entregarDinero: 0,
                        <?php } ?>
                    },
                    frmAjx: {
                        idFrm: '#VF_frmFinalizarFondo',
                        success: function(data) {
                            if (data.status == 1) {
                                if (data.error.confirmacion !== undefined && data.error
                                    .confirmacion != '') {
                                    alert(data.error.confirmacion);
                                }
                                if (data.error.error_items_en_proceso !== undefined && data
                                    .error.error_items_en_proceso != '') {
                                    alert(data.error.error_items_en_proceso);
                                }
                            } else if (data.status == 2) {
                                location.reload();
                            }
                        }
                    },
                    success: function() {
                        UpdateMDL();
                    }
                },
                botones: {
                    aceptar: {
                        idAceptar: '#BP_btnDialogPromptMediumActualizar',
                        visible: true
                    },
                    cancelar: {
                        idCancelar: '#BP_btnDialogPromptMediumCancelar'
                    }
                }
            });
        });

        $('.VF_linkCompletarItem').click(function(e) {
            e.preventDefault();
            var _idDocumento = $(this).data('iddocumento');
            MainDialog({
                tipo: 'confirm',
                titulo: 'Precaución!',
                contenido: 'Está por dar la conformidad al documento como sustento. ¿Desea continuar?',
                idDialog: '#BP_DialogConfirm',
                botones: {
                    aceptar: {
                        idAceptar: '#BP_btnDialogConfirmar',
                        visible: true,
                        click: function() {
                            $.ajax({
                                method: 'POST',
                                url: '/documentos/wsg/procesos-listado-documento/completar-documento',
                                data: {
                                    idDocumento: _idDocumento
                                }
                            }).done(function(jsn) {
                                location.reload();
                            });
                        }
                    },
                    cancelar: {
                        idCancelar: '#BP_btnDialogCancelar'
                    }
                }
            });
        });

        $('.VF_btnVerArchivo').click(function(e) {
            e.preventDefault();
            var _idDocumento = $(this).data('iddocumento');
            MainDialog({
                tipo: 'prompt',
                titulo: 'Ver documento',
                tipoContenido: 'ajax',
                idDialog: '#BP_DialogPromptXlarge',
                contenido: {
                    url: '/documentos/wsg/procesos-listado-documento/contenido-ver-documento',
                    datos: {
                        idDocumento: _idDocumento
                    },
                    success: function() {
                        UpdateMDL();
                    }
                },
                botones: {
                    aceptar: {
                        idAceptar: '#BP_btnDialogPromptXlargeActualizar',
                        visible: false
                    },
                    cancelar: {
                        idCancelar: '#BP_btnDialogPromptXlargeCancelar',
                        texto: 'Cerrar'
                    }
                }
            });
        });

        $('#VF_btnFinalizarProcesoFondo').click(function(e) {
            e.preventDefault();
            MainDialog({
                tipo: 'confirm',
                titulo: 'Precaución!',
                contenido: 'Está por finalizar el proceso del fondo. ¿Desea continuar?',
                idDialog: '#BP_DialogConfirm',
                botones: {
                    aceptar: {
                        idAceptar: '#BP_btnDialogConfirmar',
                        visible: true,
                        click: function() {
                            $.ajax({
                                method: 'POST',
                                url: '/fondos/wsg/procesos-modificar-fondo/finalizar-fondo',
                                data: {
                                    idFondo: <?= $rsFondo['fon_id'] ?>
                                },
                            }).done(function(jsn) {
                                location.reload();
                            });
                        }
                    },
                    cancelar: {
                        idCancelar: '#BP_btnDialogCancelar'
                    }
                }
            });
        });

        $('.VF_btnVerArchivoAdjunto').click(function(e) {
            e.preventDefault();
            var idArchivo = $(this).data('idarchivo');
            $.ajax({
                method: 'POST',
                url: '/main/ws/copiar-archivo-public',
                data: {
                    modulo: 42, //Submódulo de fondos
                    origen: 'fondos',
                    destino: 'fondos',
                    id: idArchivo,
                },
            }).done(function(jsn) {
                console.log(jsn);
                if (jsn.status == 2) {
                    window.open(jsn.url, '_blank').focus();
                } else {
                    alert(json.error);
                }
            });
        });

        <?php if ($esReembolso) { ?>
	        $('#VF_btnPDFLiquidacionReembolso').click(function(e) {
	            e.preventDefault();
	            $.ajax({
	                method: 'POST',
	                url: '/fondos/wsg/procesos-listado-fondos/generar-pdf-liquidacion-reembolso',
	                data: {
	                    idFondo: _idFondo
	                }
	            }).done(function(jsn) {
	                if (jsn.status == 1) {
	                    alert('fallo!!');
	                } else if (jsn.status == 2) {
	                    _linkDescargaPdf = jsn.link_pdf;
	                    newWindow = window.open(_linkDescargaPdf, '_blank');
	                    if (newWindow == null || typeof(newWindow) == 'undefined') {
	                        MainDialog({
	                            tipo: 'alert',
	                            titulo: 'Advertencia!',
	                            contenido: 'Al parecer su navegador tiene bloqueado las ventanas emergentes.<br/><br/> Pruebe abriendo el siguiente link para la impresión: <a href="' +
	                                _linkDescargaPdf + '" target="_blank"></a>',
	                            idDialog: '#BP_DialogAlert',
	                            botones: {
	                                aceptar: {
	                                    idAceptar: '#BP_btnDialogAceptar'
	                                }
	                            }
	                        });
	                    } else {
	                        newWindow.focus();
	                    }
	                }
	            });
	        });
	        <?php } ?>
        <?php } ?>
    }
</script>